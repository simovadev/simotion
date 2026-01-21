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
  positionX: number
  positionY: number
  width: number | 'auto'
  height: number | 'auto'
  opacity: number
  scale: number
  rotation2D: number
  transformOrigin: string
  zIndex: number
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
    const kf = sorted[0]
    return {
      positionX: kf.positionX,
      positionY: kf.positionY,
      width: kf.width,
      height: kf.height,
      opacity: kf.opacity,
      scale: kf.scale,
      rotation2D: kf.rotation2D,
      transformOrigin: kf.transformOrigin,
      zIndex: kf.zIndex ?? 5
    }
  }

  // After last keyframe
  if (progress >= sorted[sorted.length - 1].progress) {
    const kf = sorted[sorted.length - 1]
    return {
      positionX: kf.positionX,
      positionY: kf.positionY,
      width: kf.width,
      height: kf.height,
      opacity: kf.opacity,
      scale: kf.scale,
      rotation2D: kf.rotation2D,
      transformOrigin: kf.transformOrigin,
      zIndex: kf.zIndex ?? 5
    }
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

  // Interpolate numeric values
  const interpolateValue = (prev: number | 'auto', next: number | 'auto'): number | 'auto' => {
    if (prev === 'auto' || next === 'auto') return prev
    return lerp(prev, next, t)
  }

  return {
    positionX: lerp(prevKf.positionX, nextKf.positionX, t),
    positionY: lerp(prevKf.positionY, nextKf.positionY, t),
    width: interpolateValue(prevKf.width, nextKf.width),
    height: interpolateValue(prevKf.height, nextKf.height),
    opacity: lerp(prevKf.opacity, nextKf.opacity, t),
    scale: lerp(prevKf.scale, nextKf.scale, t),
    rotation2D: lerp(prevKf.rotation2D, nextKf.rotation2D, t),
    transformOrigin: prevKf.transformOrigin, // Use previous keyframe's origin
    zIndex: Math.round(lerp(prevKf.zIndex ?? 5, nextKf.zIndex ?? 5, t)) // Round to nearest integer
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

  // Apply styles
  element.style.transform = transforms.length > 0 ? transforms.join(' ') : ''
  element.style.transformOrigin = styles.transformOrigin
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

  // Apply styles on scroll progress change (for scroll/time/viewport/loop modes)
  useEffect(() => {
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
