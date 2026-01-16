"use client"

import { useEffect, useRef } from "react"
import type { HTMLElementConfig } from "../animation-editor"
import { reconnectElement } from "./dom-scanner"
import { interpolateKeyframes, type InterpolatedStyles } from "./html-element-renderer"

interface HTMLElementCloneRendererProps {
  elements: HTMLElementConfig[]
  scrollProgress: number
  enabled: boolean
  iframeRef?: React.RefObject<HTMLIFrameElement | null>
}

/**
 * Visual style properties that are safe to copy without affecting layout
 */
const VISUAL_STYLE_PROPERTIES = [
  // Font properties
  'font-family',
  'font-size',
  'font-weight',
  'font-style',
  'font-variant',
  'line-height',
  'letter-spacing',
  'word-spacing',
  'text-align',
  'text-decoration',
  'text-transform',
  'text-shadow',
  'white-space',

  // Color properties
  'color',
  'background-color',
  'background-image',
  'background-size',
  'background-repeat',
  'background-position',
  'background-clip',
  'background-origin',
  '-webkit-background-clip',  // For text gradients
  '-webkit-text-fill-color',  // For text gradients

  // Border properties
  'border-color',
  'border-style',
  'border-width',
  'border-radius',
  'border-top-left-radius',
  'border-top-right-radius',
  'border-bottom-left-radius',
  'border-bottom-right-radius',

  // Shadow and effects
  'box-shadow',
  'filter',
  'backdrop-filter',

  // Other visual properties
  'opacity',
  'cursor',
  'outline',
  'visibility'
]

/**
 * Copy only visual styles from computed styles to element
 * Only copies styles that are NOT already defined inline (to preserve inline styles)
 */
function copyVisualStyles(
  source: HTMLElement,
  target: HTMLElement,
  iframeWindow: Window
): void {
  const computed = iframeWindow.getComputedStyle(source)

  VISUAL_STYLE_PROPERTIES.forEach(prop => {
    try {
      // Skip if already defined inline (cloneNode preserved it)
      const inlineValue = target.style.getPropertyValue(prop)
      if (inlineValue) {
        return // Keep the inline style
      }

      // Copy from computed only if not inline
      const value = computed.getPropertyValue(prop)
      if (value) {
        // Always copy, even if 'none' or 'transparent' (important for gradients)
        target.style.setProperty(prop, value)
      }
    } catch (e) {
      // Skip properties that can't be set
    }
  })
}

/**
 * Recursively copy visual styles to clone and all descendants
 */
function copyVisualStylesRecursively(
  original: HTMLElement,
  clone: HTMLElement,
  iframeWindow: Window
): void {
  // Copy visual styles for this element
  copyVisualStyles(original, clone, iframeWindow)

  // Recursively copy for all children
  const originalChildren = Array.from(original.children) as HTMLElement[]
  const cloneChildren = Array.from(clone.children) as HTMLElement[]

  for (let i = 0; i < originalChildren.length; i++) {
    if (originalChildren[i] instanceof HTMLElement && cloneChildren[i] instanceof HTMLElement) {
      copyVisualStylesRecursively(
        originalChildren[i],
        cloneChildren[i],
        iframeWindow
      )
    }
  }
}

/**
 * Clone element with deep structure, preserving HTML and attributes
 */
function cloneElementWithStyles(
  original: HTMLElement,
  cloneId: string,
  iframeDoc: Document
): HTMLElement {
  const iframeWindow = iframeDoc.defaultView
  if (!iframeWindow) {
    throw new Error('[Simotion] Cannot access iframe window')
  }

  // Deep clone to preserve structure, inline styles, and attributes
  const clone = original.cloneNode(true) as HTMLElement
  clone.setAttribute('data-simotion-clone-id', cloneId)

  // Copy all visual styles recursively (fonts, colors, backgrounds, etc.)
  copyVisualStylesRecursively(original, clone, iframeWindow)

  // Override position to fixed for proper positioning
  clone.style.position = 'fixed'
  clone.style.margin = '0'
  clone.style.pointerEvents = 'none'
  clone.style.zIndex = '15'

  return clone
}

/**
 * Extract ::before and ::after pseudo-elements and inject as styles
 */
function extractPseudoElements(
  original: HTMLElement,
  cloneId: string,
  iframeDoc: Document
): HTMLStyleElement | null {
  const iframeWindow = iframeDoc.defaultView
  if (!iframeWindow) return null

  const before = iframeWindow.getComputedStyle(original, '::before')
  const after = iframeWindow.getComputedStyle(original, '::after')

  // Check if pseudo-elements have content
  const beforeContent = before.getPropertyValue('content')
  const afterContent = after.getPropertyValue('content')

  if (beforeContent === 'none' && afterContent === 'none') {
    return null // No pseudo-elements
  }

  // Create style element
  const style = document.createElement('style')
  style.setAttribute('data-simotion-pseudo-id', cloneId)

  let css = ''

  // ::before
  if (beforeContent !== 'none') {
    css += `[data-simotion-clone-id="${cloneId}"]::before {\n`
    for (let i = 0; i < before.length; i++) {
      const prop = before[i]
      const value = before.getPropertyValue(prop)
      css += `  ${prop}: ${value};\n`
    }
    css += '}\n'
  }

  // ::after
  if (afterContent !== 'none') {
    css += `[data-simotion-clone-id="${cloneId}"]::after {\n`
    for (let i = 0; i < after.length; i++) {
      const prop = after[i]
      const value = after.getPropertyValue(prop)
      css += `  ${prop}: ${value};\n`
    }
    css += '}\n'
  }

  style.textContent = css
  return style
}

/**
 * Inject all @font-face rules from iframe into main document
 */
function injectFonts(iframeDoc: Document): void {
  // Check if fonts already injected
  if (document.getElementById('simotion-fonts')) {
    return
  }

  const fontFaces: string[] = []

  try {
    // Extract all @font-face rules
    const styleSheets = iframeDoc.styleSheets
    for (let i = 0; i < styleSheets.length; i++) {
      try {
        const sheet = styleSheets[i]
        const rules = sheet.cssRules || sheet.rules
        if (!rules) continue

        for (let j = 0; j < rules.length; j++) {
          const rule = rules[j]
          if (rule instanceof CSSFontFaceRule) {
            fontFaces.push(rule.cssText)
          }
        }
      } catch (e) {
        // Skip sheets that can't be accessed (CORS)
        console.warn('[Simotion] Cannot access stylesheet:', e)
      }
    }

    if (fontFaces.length > 0) {
      const fontStyle = document.createElement('style')
      fontStyle.id = 'simotion-fonts'
      fontStyle.textContent = fontFaces.join('\n')
      document.head.appendChild(fontStyle)
      console.log(`[Simotion] Injected ${fontFaces.length} font faces`)
    }
  } catch (e) {
    console.error('[Simotion] Failed to inject fonts:', e)
  }
}

/**
 * Fix relative URLs in images and background-images
 */
function fixRelativeUrls(clone: HTMLElement, baseUrl: string): void {
  // Fix img src
  clone.querySelectorAll('img').forEach(img => {
    const src = img.getAttribute('src')
    if (src && !src.startsWith('http') && !src.startsWith('data:') && !src.startsWith('#')) {
      try {
        img.src = new URL(src, baseUrl).href
      } catch (e) {
        console.warn('[Simotion] Cannot fix image URL:', src, e)
      }
    }
  })

  // Fix background-image in inline styles
  const elementsWithBg = clone.querySelectorAll('[style*="background"]')
  elementsWithBg.forEach(el => {
    if (!(el instanceof HTMLElement)) return

    const bgImage = el.style.backgroundImage
    if (bgImage && bgImage.includes('url(')) {
      const fixed = bgImage.replace(/url\(['"]?([^'")]+)['"]?\)/g, (match, url) => {
        if (url.startsWith('http') || url.startsWith('data:') || url.startsWith('#')) {
          return match
        }
        try {
          return `url('${new URL(url, baseUrl).href}')`
        } catch (e) {
          return match
        }
      })
      el.style.backgroundImage = fixed
    }
  })
}

/**
 * Apply interpolated animation styles to the clone
 */
function applyStylesToClone(
  clone: HTMLElement,
  styles: InterpolatedStyles,
  originalRect: DOMRect
): void {
  // Position based on original element's position in iframe
  clone.style.left = `${originalRect.left}px`
  clone.style.top = `${originalRect.top}px`

  // Width/height
  if (styles.width !== 'auto') {
    clone.style.width = `${styles.width}px`
  } else {
    clone.style.width = `${originalRect.width}px`
  }

  if (styles.height !== 'auto') {
    clone.style.height = `${styles.height}px`
  } else {
    clone.style.height = `${originalRect.height}px`
  }

  // Build transform string
  const transforms: string[] = []

  if (styles.positionX !== 0 || styles.positionY !== 0) {
    transforms.push(`translate(${styles.positionX}%, ${styles.positionY}%)`)
  }

  if (styles.scale !== 1) {
    transforms.push(`scale(${styles.scale})`)
  }

  if (styles.rotation2D !== 0) {
    transforms.push(`rotate(${styles.rotation2D}deg)`)
  }

  clone.style.transform = transforms.length > 0 ? transforms.join(' ') : ''
  clone.style.transformOrigin = styles.transformOrigin
  clone.style.opacity = styles.opacity.toString()
}

/**
 * Component that manages clones of HTML elements that should appear in front of 3D
 */
export function HTMLElementCloneRenderer({
  elements,
  scrollProgress,
  enabled,
  iframeRef
}: HTMLElementCloneRendererProps) {
  const clonesContainerRef = useRef<HTMLDivElement | null>(null)
  const cloneMapRef = useRef<Map<string, HTMLElement>>(new Map())
  const pseudoStylesMapRef = useRef<Map<string, HTMLStyleElement>>(new Map())
  const fontsInjectedRef = useRef(false)

  // Create container for clones
  useEffect(() => {
    if (!clonesContainerRef.current) {
      const container = document.createElement('div')
      container.id = 'simotion-clones-container'
      container.style.position = 'fixed'
      container.style.inset = '0'
      container.style.pointerEvents = 'none'
      container.style.zIndex = '15' // In front of 3D
      container.style.overflow = 'hidden'
      document.body.appendChild(container)
      clonesContainerRef.current = container
      console.log('[Simotion] Clone container created')
    }

    return () => {
      if (clonesContainerRef.current) {
        clonesContainerRef.current.remove()
        clonesContainerRef.current = null
      }
      // Clean up fonts
      const fontStyle = document.getElementById('simotion-fonts')
      if (fontStyle) {
        fontStyle.remove()
      }
      fontsInjectedRef.current = false
    }
  }, [])

  // Manage clones
  useEffect(() => {
    if (!enabled || !clonesContainerRef.current || !iframeRef?.current) return

    const container = clonesContainerRef.current
    const iframe = iframeRef.current
    const iframeDoc = iframe.contentDocument || iframe.contentWindow?.document
    if (!iframeDoc) return

    // Inject fonts once
    if (!fontsInjectedRef.current) {
      injectFonts(iframeDoc)
      fontsInjectedRef.current = true
    }

    const currentClones = new Map(cloneMapRef.current)
    const baseUrl = iframeDoc.baseURI || iframeDoc.URL

    // Elements that should be in front
    const elementsThatShouldBeInFront = elements.filter(
      config => config.inFrontOf3D && config.visible
    )

    // Create/Update clones
    elementsThatShouldBeInFront.forEach(config => {
      const originalElement = reconnectElement(config.selector, iframeRef)
      if (!originalElement) {
        console.warn(`[Simotion] Cannot find element for cloning: ${config.selector}`)
        return
      }

      let clone = currentClones.get(config.id)

      // Create clone if it doesn't exist
      if (!clone) {
        console.log(`[Simotion] Creating clone for: ${config.selector}`)

        try {
          clone = cloneElementWithStyles(originalElement, config.id, iframeDoc)
          container.appendChild(clone)
          cloneMapRef.current.set(config.id, clone)

          // Fix URLs
          fixRelativeUrls(clone, baseUrl)

          // Extract and inject pseudo-elements
          const pseudoStyle = extractPseudoElements(originalElement, config.id, iframeDoc)
          if (pseudoStyle) {
            document.head.appendChild(pseudoStyle)
            pseudoStylesMapRef.current.set(config.id, pseudoStyle)
          }
        } catch (e) {
          console.error(`[Simotion] Failed to create clone for ${config.selector}:`, e)
          return
        }
      }

      // Hide original in iframe
      originalElement.style.visibility = 'hidden'

      // Get original position
      const originalRect = originalElement.getBoundingClientRect()

      // Interpolate styles
      const styles = interpolateKeyframes(config.keyframes, scrollProgress)
      if (styles) {
        applyStylesToClone(clone, styles, originalRect)
      }

      currentClones.delete(config.id)
    })

    // Remove clones that shouldn't exist anymore
    currentClones.forEach((clone, id) => {
      console.log(`[Simotion] Removing clone: ${id}`)

      // Show original again
      const config = elements.find(el => el.id === id)
      if (config) {
        const originalElement = reconnectElement(config.selector, iframeRef)
        if (originalElement) {
          originalElement.style.visibility = ''
        }
      }

      // Remove clone
      clone.remove()
      cloneMapRef.current.delete(id)

      // Remove pseudo-element styles
      const pseudoStyle = pseudoStylesMapRef.current.get(id)
      if (pseudoStyle) {
        pseudoStyle.remove()
        pseudoStylesMapRef.current.delete(id)
      }
    })

  }, [elements, scrollProgress, enabled, iframeRef])

  // Cleanup on unmount
  useEffect(() => {
    return () => {
      // Show all originals
      cloneMapRef.current.forEach((_, id) => {
        const config = elements.find(el => el.id === id)
        if (config && iframeRef?.current) {
          const originalElement = reconnectElement(config.selector, iframeRef)
          if (originalElement) {
            originalElement.style.visibility = ''
          }
        }
      })

      // Remove all pseudo-element styles
      pseudoStylesMapRef.current.forEach(style => style.remove())
      pseudoStylesMapRef.current.clear()
    }
  }, [elements, iframeRef])

  return null
}

export default HTMLElementCloneRenderer
