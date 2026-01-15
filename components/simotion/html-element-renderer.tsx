"use client"

import { useEffect, useRef, useCallback } from "react"
import type { HTMLElementConfig, HTMLElementKeyframe } from "../animation-editor"
import { reconnectElement } from "./dom-scanner"

interface HTMLElementRendererProps {
  elements: HTMLElementConfig[]
  scrollProgress: number
  enabled: boolean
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
      transformOrigin: kf.transformOrigin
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
      transformOrigin: kf.transformOrigin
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
    transformOrigin: prevKf.transformOrigin // Use previous keyframe's origin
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

  // Position using translate
  if (styles.positionX !== 0 || styles.positionY !== 0) {
    transforms.push(`translate(${styles.positionX}%, ${styles.positionY}%)`)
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
  enabled
}: HTMLElementRendererProps) {
  // Cache of reconnected DOM elements
  const elementCache = useRef<Map<string, HTMLElement | null>>(new Map())

  // Reconnect to DOM elements
  const getElement = useCallback((config: HTMLElementConfig): HTMLElement | null => {
    if (elementCache.current.has(config.id)) {
      const cached = elementCache.current.get(config.id)
      // Verify element is still in DOM
      if (cached && document.contains(cached)) {
        return cached
      }
    }

    // Reconnect using selector
    const element = reconnectElement(config.selector)
    elementCache.current.set(config.id, element)
    return element
  }, [])

  // Apply styles on scroll progress change
  useEffect(() => {
    if (!enabled) {
      // Reset all elements to original styles
      elements.forEach(config => {
        const element = getElement(config)
        if (element) {
          resetElementStyles(element, config.originalStyles)
        }
      })
      return
    }

    // Apply interpolated styles
    elements.forEach(config => {
      if (!config.visible) return

      const element = getElement(config)
      if (!element) {
        console.warn(`[Simotion] Element not found: ${config.selector}`)
        return
      }

      const styles = interpolateKeyframes(config.keyframes, scrollProgress)
      if (styles) {
        applyStylesToElement(element, styles)
      }
    })
  }, [elements, scrollProgress, enabled, getElement])

  // Clear cache when elements change
  useEffect(() => {
    elementCache.current.clear()
  }, [elements])

  // Cleanup on unmount
  useEffect(() => {
    return () => {
      // Reset all elements on unmount
      elements.forEach(config => {
        const element = reconnectElement(config.selector)
        if (element) {
          resetElementStyles(element, config.originalStyles)
        }
      })
    }
  }, [elements])

  // This component doesn't render anything visible
  return null
}

// Export interpolation function for use in other components
export { interpolateKeyframes, smoothstep, lerp }
export type { InterpolatedStyles }

export default HTMLElementRenderer
