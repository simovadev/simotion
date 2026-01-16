"use client"

import { useEffect, useRef, useCallback } from "react"
import type { HTMLElementConfig, HTMLElementKeyframe } from "../animation-editor"
import { reconnectElement } from "./dom-scanner"

interface HTMLElementRendererProps {
  elements: HTMLElementConfig[]
  scrollProgress: number
  enabled: boolean
  iframeRef?: React.RefObject<HTMLIFrameElement | null> // Iframe "derrière"
  iframeFrontRef?: React.RefObject<HTMLIFrameElement | null> // Iframe "devant"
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
 * Interpolates between two keyframes at given scroll position
 */
function interpolateKeyframes(
  keyframes: HTMLElementKeyframe[],
  scrollProgress: number
): InterpolatedStyles | null {
  if (keyframes.length === 0) return null

  // Sort by scroll position
  const sorted = [...keyframes].sort((a, b) => a.scrollPosition - b.scrollPosition)

  // Before first keyframe
  if (scrollProgress <= sorted[0].scrollPosition) {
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
  if (scrollProgress >= sorted[sorted.length - 1].scrollPosition) {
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
    if (scrollProgress >= sorted[i].scrollPosition &&
        scrollProgress <= sorted[i + 1].scrollPosition) {
      prevKf = sorted[i]
      nextKf = sorted[i + 1]
      break
    }
  }

  // Calculate interpolation factor
  const range = nextKf.scrollPosition - prevKf.scrollPosition
  const rawT = range > 0 ? (scrollProgress - prevKf.scrollPosition) / range : 0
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
  iframeFrontRef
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

  // Apply styles on scroll progress change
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

    // Apply interpolated styles to BOTH iframes
    elements.forEach(config => {
      if (!config.visible) return

      const styles = interpolateKeyframes(config.keyframes, scrollProgress)
      if (!styles) return

      // Apply to back iframe
      const backElement = getBackElement(config)
      if (backElement) {
        applyStylesToElement(backElement, styles)
      }

      // Apply to front iframe
      const frontElement = getFrontElement(config)
      if (frontElement) {
        applyStylesToElement(frontElement, styles)
      }
    })
  }, [elements, scrollProgress, enabled, getBackElement, getFrontElement])

  // Note: We don't clear cache when elements change anymore
  // because elements changes on every keyframe update (causing cache thrashing).
  // Instead, we validate cached elements in getElement() using ownerDocument.contains()

  // Cleanup on unmount
  useEffect(() => {
    return () => {
      // Reset all elements on unmount in BOTH iframes
      elements.forEach(config => {
        const backElement = reconnectElement(config.selector, iframeRef)
        const frontElement = reconnectElement(config.selector, iframeFrontRef)
        if (backElement) resetElementStyles(backElement, config.originalStyles)
        if (frontElement) resetElementStyles(frontElement, config.originalStyles)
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
