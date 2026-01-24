"use client"

import { useEffect, useRef, useCallback } from "react"
import type { HTMLElementConfig, HTMLElementKeyframe, HTMLElementAnimation, AnimationTriggerMode } from "../animation-editor"
import { migrateHTMLElementToV2 } from "../animation-editor"
import { reconnectElement } from "./dom-scanner"

interface HTMLElementRendererProps {
  elements: HTMLElementConfig[]
  scrollProgress: number
  enabled: boolean
  iframeRef?: React.RefObject<HTMLIFrameElement | null> // Iframe "derrière"
  iframeFrontRef?: React.RefObject<HTMLIFrameElement | null> // Iframe "devant"
  activeAnimationMode?: AnimationTriggerMode // Mode d'animation actif dans l'éditeur (si défini = mode éditeur)
  isEditor?: boolean // True si on est dans l'éditeur, false dans le viewer
}

interface InterpolatedStyles {
  // Position & Dimensions
  positionX: number
  positionY: number
  width: number | 'auto'
  height: number | 'auto'

  // Basic Transform
  opacity: number
  scale: number
  rotation2D: number
  transformOrigin: string
  zIndex: number

  // Advanced Transform
  skewX: number
  skewY: number

  // CSS Filters (only blur is useful for animations)
  blur: number

  // Colors
  backgroundColor: string | null
  borderColor: string | null
  textColor: string | null

  // Borders
  borderWidth: number
  borderRadius: number

  // Box Shadow
  boxShadowX: number
  boxShadowY: number
  boxShadowBlur: number
  boxShadowSpread: number
  boxShadowColor: string | null

  // Clip Path
  clipPath: string | null

  // Typography
  fontSize: number
  letterSpacing: number
  fontFamily: string | null
}

/**
 * Smoothstep interpolation function (same as 3D animations)
 * t * t * (3 - 2 * t)
 */
function smoothstep(t: number): number {
  return t * t * (3 - 2 * t)
}

/**
 * Linear interpolation
 */
function lerp(a: number, b: number, t: number): number {
  return a + (b - a) * t
}

/**
 * Helper to extract all style values from a keyframe with defaults
 */
function getKeyframeStyles(kf: HTMLElementKeyframe): InterpolatedStyles {
  return {
    // Position & Dimensions
    positionX: kf.positionX,
    positionY: kf.positionY,
    width: kf.width,
    height: kf.height,

    // Basic Transform
    opacity: kf.opacity,
    scale: kf.scale,
    rotation2D: kf.rotation2D,
    transformOrigin: kf.transformOrigin,
    zIndex: kf.zIndex ?? 5,

    // Advanced Transform
    skewX: kf.skewX ?? 0,
    skewY: kf.skewY ?? 0,

    // CSS Filters (only blur)
    blur: kf.blur ?? 0,

    // Colors
    backgroundColor: kf.backgroundColor ?? null,
    borderColor: kf.borderColor ?? null,
    textColor: kf.textColor ?? null,

    // Borders
    borderWidth: kf.borderWidth ?? 0,
    borderRadius: kf.borderRadius ?? 0,

    // Box Shadow
    boxShadowX: kf.boxShadowX ?? 0,
    boxShadowY: kf.boxShadowY ?? 0,
    boxShadowBlur: kf.boxShadowBlur ?? 0,
    boxShadowSpread: kf.boxShadowSpread ?? 0,
    boxShadowColor: kf.boxShadowColor ?? null,

    // Clip Path
    clipPath: kf.clipPath ?? null,

    // Typography
    fontSize: kf.fontSize ?? 0,
    letterSpacing: kf.letterSpacing ?? 0,
    fontFamily: kf.fontFamily ?? null,
  }
}

/**
 * Interpolates between two keyframes at given progress (0-1)
 */
function interpolateKeyframes(
  keyframes: HTMLElementKeyframe[],
  progress: number
): InterpolatedStyles | null {
  if (keyframes.length === 0) return null

  // Sort by progress
  const sorted = [...keyframes].sort((a, b) => a.progress - b.progress)

  // Before first keyframe
  if (progress <= sorted[0].progress) {
    return getKeyframeStyles(sorted[0])
  }

  // After last keyframe
  if (progress >= sorted[sorted.length - 1].progress) {
    return getKeyframeStyles(sorted[sorted.length - 1])
  }

  // Find surrounding keyframes
  let prevKf = sorted[0]
  let nextKf = sorted[sorted.length - 1]

  for (let i = 0; i < sorted.length - 1; i++) {
    if (progress >= sorted[i].progress &&
        progress <= sorted[i + 1].progress) {
      prevKf = sorted[i]
      nextKf = sorted[i + 1]
      break
    }
  }

  // Calculate interpolation factor
  const range = nextKf.progress - prevKf.progress
  const rawT = range > 0 ? (progress - prevKf.progress) / range : 0
  const t = smoothstep(rawT)

  // Get styles from both keyframes
  const prev = getKeyframeStyles(prevKf)
  const next = getKeyframeStyles(nextKf)

  // Interpolate numeric values
  const interpolateValue = (prevVal: number | 'auto', nextVal: number | 'auto'): number | 'auto' => {
    if (prevVal === 'auto' || nextVal === 'auto') return prevVal
    return lerp(prevVal, nextVal, t)
  }

  // Interpolate colors (simple linear interpolation of hex values)
  const interpolateColor = (prevColor: string | null, nextColor: string | null): string | null => {
    if (!prevColor || !nextColor) return prevColor || nextColor
    // For now, just switch at midpoint (proper color interpolation would be more complex)
    return t < 0.5 ? prevColor : nextColor
  }

  return {
    // Position & Dimensions
    positionX: lerp(prev.positionX, next.positionX, t),
    positionY: lerp(prev.positionY, next.positionY, t),
    width: interpolateValue(prev.width, next.width),
    height: interpolateValue(prev.height, next.height),

    // Basic Transform
    opacity: lerp(prev.opacity, next.opacity, t),
    scale: lerp(prev.scale, next.scale, t),
    rotation2D: lerp(prev.rotation2D, next.rotation2D, t),
    transformOrigin: prev.transformOrigin,
    zIndex: Math.round(lerp(prev.zIndex, next.zIndex, t)),

    // Advanced Transform
    skewX: lerp(prev.skewX, next.skewX, t),
    skewY: lerp(prev.skewY, next.skewY, t),

    // CSS Filters (only blur)
    blur: lerp(prev.blur, next.blur, t),

    // Colors
    backgroundColor: interpolateColor(prev.backgroundColor, next.backgroundColor),
    borderColor: interpolateColor(prev.borderColor, next.borderColor),
    textColor: interpolateColor(prev.textColor, next.textColor),

    // Borders
    borderWidth: lerp(prev.borderWidth, next.borderWidth, t),
    borderRadius: lerp(prev.borderRadius, next.borderRadius, t),

    // Box Shadow
    boxShadowX: lerp(prev.boxShadowX, next.boxShadowX, t),
    boxShadowY: lerp(prev.boxShadowY, next.boxShadowY, t),
    boxShadowBlur: lerp(prev.boxShadowBlur, next.boxShadowBlur, t),
    boxShadowSpread: lerp(prev.boxShadowSpread, next.boxShadowSpread, t),
    boxShadowColor: interpolateColor(prev.boxShadowColor, next.boxShadowColor),

    // Clip Path (switch at midpoint)
    clipPath: t < 0.5 ? prev.clipPath : next.clipPath,

    // Typography
    fontSize: lerp(prev.fontSize, next.fontSize, t),
    letterSpacing: lerp(prev.letterSpacing, next.letterSpacing, t),
    fontFamily: t < 0.5 ? prev.fontFamily : next.fontFamily, // Switch at midpoint for smooth transition
  }
}

/**
 * Applies interpolated styles to a DOM element
 */
function applyStylesToElement(
  element: HTMLElement,
  styles: InterpolatedStyles
): void {
  // Build transform string
  const transforms: string[] = []

  // Position using translate with vw/vh units (relative to viewport, not element)
  if (styles.positionX !== 0 || styles.positionY !== 0) {
    transforms.push(`translate(${styles.positionX}vw, ${styles.positionY}vh)`)
  }

  // Scale
  if (styles.scale !== 1) {
    transforms.push(`scale(${styles.scale})`)
  }

  // Rotation
  if (styles.rotation2D !== 0) {
    transforms.push(`rotate(${styles.rotation2D}deg)`)
  }

  // Skew
  if (styles.skewX !== 0) {
    transforms.push(`skewX(${styles.skewX}deg)`)
  }
  if (styles.skewY !== 0) {
    transforms.push(`skewY(${styles.skewY}deg)`)
  }

  // Apply transform
  element.style.transform = transforms.length > 0 ? transforms.join(' ') : ''
  element.style.transformOrigin = styles.transformOrigin

  // Basic styles
  element.style.opacity = styles.opacity.toString()
  element.style.zIndex = styles.zIndex.toString()
  element.style.position = 'relative' // Ensure z-index works

  // Width and height
  if (styles.width !== 'auto') {
    element.style.width = `${styles.width}px`
  }
  if (styles.height !== 'auto') {
    element.style.height = `${styles.height}px`
  }

  // Build CSS filter string (only blur is useful for animations)
  const filters: string[] = []
  if (styles.blur > 0) filters.push(`blur(${styles.blur}px)`)
  element.style.filter = filters.length > 0 ? filters.join(' ') : ''

  // Colors - use !important to override existing styles
  if (styles.backgroundColor) {
    element.style.setProperty('background-color', styles.backgroundColor, 'important')
  }
  if (styles.borderColor) {
    element.style.setProperty('border-color', styles.borderColor, 'important')
  }
  if (styles.textColor) {
    element.style.setProperty('color', styles.textColor, 'important')
  }

  // Borders - use border-box to prevent layout shift
  element.style.boxSizing = 'border-box'

  if (styles.borderWidth > 0) {
    element.style.borderWidth = `${styles.borderWidth}px`
    element.style.borderStyle = 'solid'
    // Force height auto when border is applied to prevent content clipping
    element.style.height = 'auto'
  } else {
    // Reset border when 0
    element.style.borderWidth = '0px'
    element.style.borderStyle = 'none'
  }

  if (styles.borderRadius > 0) {
    element.style.borderRadius = `${styles.borderRadius}px`
  }

  // Box Shadow
  if (styles.boxShadowBlur > 0 || styles.boxShadowX !== 0 || styles.boxShadowY !== 0) {
    const shadowColor = styles.boxShadowColor || 'rgba(0,0,0,0.3)'
    element.style.boxShadow = `${styles.boxShadowX}px ${styles.boxShadowY}px ${styles.boxShadowBlur}px ${styles.boxShadowSpread}px ${shadowColor}`
  }

  // Clip Path
  if (styles.clipPath) {
    element.style.clipPath = styles.clipPath
  }

  // Typography
  // Store original fontSize on first use to prevent infinite growth
  if (!element.dataset.originalFontSize) {
    const computed = getComputedStyle(element).fontSize
    element.dataset.originalFontSize = computed
  }

  const originalSize = parseFloat(element.dataset.originalFontSize) || 16

  if (styles.fontSize !== 0) {
    // fontSize is a relative adjustment in pixels from original
    element.style.fontSize = `${originalSize + styles.fontSize}px`

    // Auto-adjust height to prevent text from disappearing
    if (styles.height === 'auto') {
      element.style.height = 'auto'
      element.style.minHeight = `${originalSize + styles.fontSize + 10}px` // Add some breathing room
    }
  }

  if (styles.letterSpacing !== 0) {
    element.style.letterSpacing = `${styles.letterSpacing}px`
  }

  // Font family - use !important for smooth text style transitions
  // Store original fontFamily on first use
  if (!element.dataset.originalFontFamily) {
    element.dataset.originalFontFamily = getComputedStyle(element).fontFamily
  }

  if (styles.fontFamily) {
    element.style.setProperty('font-family', styles.fontFamily, 'important')
  } else {
    // Reset to original if no fontFamily is specified
    element.style.setProperty('font-family', element.dataset.originalFontFamily || '', 'important')
  }
}

/**
 * Resets element to original styles
 */
function resetElementStyles(
  element: HTMLElement,
  originalStyles: HTMLElementConfig['originalStyles']
): void {
  element.style.transform = originalStyles.transform
  element.style.opacity = originalStyles.opacity
  element.style.width = originalStyles.width
  element.style.height = originalStyles.height
  element.style.transformOrigin = ''

  // Reset new properties
  element.style.filter = ''
  element.style.backgroundColor = ''
  element.style.borderColor = ''
  element.style.color = ''
  element.style.borderWidth = ''
  element.style.borderRadius = ''
  element.style.boxShadow = ''
  element.style.clipPath = ''
  element.style.fontSize = originalStyles.fontSize
  element.style.fontFamily = originalStyles.fontFamily
  element.style.letterSpacing = ''

  // Clean up data attributes
  delete element.dataset.originalFontSize
  delete element.dataset.originalFontFamily
}

export function HTMLElementRenderer({
  elements,
  scrollProgress,
  enabled,
  iframeRef,
  iframeFrontRef,
  activeAnimationMode = 'scroll', // Default to scroll for non-editor contexts
  isEditor = false // Default to viewer mode
}: HTMLElementRendererProps) {
  // Cache of reconnected DOM elements for BOTH iframes
  const backElementCache = useRef<Map<string, HTMLElement | null>>(new Map())
  const frontElementCache = useRef<Map<string, HTMLElement | null>>(new Map())

  // Get element from back iframe
  const getBackElement = useCallback((config: HTMLElementConfig): HTMLElement | null => {
    if (backElementCache.current.has(config.id)) {
      const cached = backElementCache.current.get(config.id)
      if (cached && cached.ownerDocument?.contains(cached)) {
        return cached
      }
    }

    const element = reconnectElement(config.selector, iframeRef)
    backElementCache.current.set(config.id, element)
    return element
  }, [iframeRef])

  // Get element from front iframe
  const getFrontElement = useCallback((config: HTMLElementConfig): HTMLElement | null => {
    if (frontElementCache.current.has(config.id)) {
      const cached = frontElementCache.current.get(config.id)
      if (cached && cached.ownerDocument?.contains(cached)) {
        return cached
      }
    }

    const element = reconnectElement(config.selector, iframeFrontRef)
    frontElementCache.current.set(config.id, element)
    return element
  }, [iframeFrontRef])

  // FPS Debug for HTMLElementRenderer
  const renderCountRef = useRef(0)
  const lastRenderLogRef = useRef(Date.now())
  const renderTimesRef = useRef<number[]>([])

  // Apply styles on scroll progress change (for scroll/time/viewport/loop modes)
  useEffect(() => {
    const startTime = performance.now()

    if (!enabled) {
      // Reset all elements to original styles in BOTH iframes
      elements.forEach(config => {
        const backElement = getBackElement(config)
        const frontElement = getFrontElement(config)
        if (backElement) resetElementStyles(backElement, config.originalStyles)
        if (frontElement) resetElementStyles(frontElement, config.originalStyles)
      })
      return
    }

    // Apply interpolated styles to BOTH iframes based on active animation mode
    elements.forEach(config => {
      if (!config.visible) return

      // Migrate to V2 format if needed
      const migratedConfig = migrateHTMLElementToV2(config)

      // Get animation for the active mode
      const activeAnimation = migratedConfig.animations.find(anim => anim.trigger === activeAnimationMode)

      if (!activeAnimation || activeAnimation.keyframes.length === 0) return

      // Interpolate styles for the active animation
      const finalStyles = interpolateKeyframes(activeAnimation.keyframes, scrollProgress)

      if (!finalStyles) return

      // Apply to back iframe
      const backElement = getBackElement(config)
      if (backElement) {
        applyStylesToElement(backElement, finalStyles)
      }

      // Apply to front iframe
      const frontElement = getFrontElement(config)
      if (frontElement) {
        applyStylesToElement(frontElement, finalStyles)
      }
    })

    // FPS Debug logging
    const endTime = performance.now()
    renderTimesRef.current.push(endTime - startTime)
    renderCountRef.current++

    const now = Date.now()
    if (now - lastRenderLogRef.current >= 1000) {
      const avgTime = renderTimesRef.current.length > 0
        ? (renderTimesRef.current.reduce((a, b) => a + b, 0) / renderTimesRef.current.length).toFixed(2)
        : '0'
      console.log(`[FPS DEBUG] HTMLElementRenderer: ${renderCountRef.current} renders/sec | Avg time: ${avgTime}ms | Elements: ${elements.length}`)
      renderCountRef.current = 0
      lastRenderLogRef.current = now
      renderTimesRef.current = []
    }
  }, [elements, scrollProgress, enabled, getBackElement, getFrontElement, activeAnimationMode])

  // Handle hover and click animations with event listeners (VIEWER MODE ONLY)
  useEffect(() => {
    // Only attach event listeners in viewer mode (not in editor)
    if (!enabled || isEditor) {
      return
    }

    const eventListeners: Array<{ element: HTMLElement; type: string; handler: EventListener }> = []

    elements.forEach(config => {
      if (!config.visible) return

      const migratedConfig = migrateHTMLElementToV2(config)

      // Attach listeners for ALL hover and click animations in viewer mode
      migratedConfig.animations.forEach(animation => {
        if (animation.trigger !== 'hover' && animation.trigger !== 'click') return
        if (animation.keyframes.length === 0) return

        // Get both iframes elements
        const backElement = getBackElement(config)
        const frontElement = getFrontElement(config)

        const applyState = (progress: number) => {
          const styles = interpolateKeyframes(animation.keyframes, progress)
          if (!styles) return

          if (backElement) applyStylesToElement(backElement, styles)
          if (frontElement) applyStylesToElement(frontElement, styles)
        }

        // Apply initial state (before)
        applyState(0)

        // Attach event listeners
        const attachListeners = (element: HTMLElement) => {
          if (animation.trigger === 'hover') {
            const handleMouseEnter = () => applyState(1) // After state
            const handleMouseLeave = () => applyState(0) // Before state

            element.addEventListener('mouseenter', handleMouseEnter)
            element.addEventListener('mouseleave', handleMouseLeave)

            eventListeners.push(
              { element, type: 'mouseenter', handler: handleMouseEnter },
              { element, type: 'mouseleave', handler: handleMouseLeave }
            )
          } else if (animation.trigger === 'click') {
            let isAfterState = false
            const handleClick = () => {
              isAfterState = !isAfterState
              applyState(isAfterState ? 1 : 0)
            }

            element.addEventListener('click', handleClick)
            eventListeners.push({ element, type: 'click', handler: handleClick })
          }
        }

        if (backElement) attachListeners(backElement)
        if (frontElement) attachListeners(frontElement)
      })
    })

    // Cleanup event listeners
    return () => {
      eventListeners.forEach(({ element, type, handler }) => {
        element.removeEventListener(type, handler)
      })
    }
  }, [elements, enabled, isEditor, getBackElement, getFrontElement])

  // Note: We don't clear cache when elements change anymore
  // because elements changes on every keyframe update (causing cache thrashing).
  // Instead, we validate cached elements in getElement() using ownerDocument.contains()

  // Cleanup on unmount
  useEffect(() => {
    return () => {
      // Reset all elements on unmount in BOTH iframes
      elements.forEach(config => {
        const migratedConfig = migrateHTMLElementToV2(config)
        const backElement = reconnectElement(migratedConfig.selector, iframeRef)
        const frontElement = reconnectElement(migratedConfig.selector, iframeFrontRef)
        if (backElement) resetElementStyles(backElement, migratedConfig.originalStyles)
        if (frontElement) resetElementStyles(frontElement, migratedConfig.originalStyles)
      })
    }
  }, [elements, iframeRef, iframeFrontRef])

  // This component doesn't render anything visible
  return null
}

// Export interpolation function for use in other components
export { interpolateKeyframes, smoothstep, lerp }
export type { InterpolatedStyles }

export default HTMLElementRenderer
