/**
 * Interpolation and Easing Functions
 *
 * Provides various easing functions for smooth animations
 */

import { EasingType, CustomEasingCurve } from "../types/animation-v2"

// ============================================================================
// Main Interpolation Function
// ============================================================================

/**
 * Apply easing function to a normalized progress value (0-1)
 */
export function applyEasing(progress: number, easingType: EasingType | CustomEasingCurve): number {
  // Clamp progress to 0-1
  progress = Math.max(0, Math.min(1, progress))

  if (typeof easingType === "object" && easingType.type === "custom") {
    return cubicBezier(progress, easingType.controlPoints)
  }

  switch (easingType) {
    case "linear":
      return progress

    case "smoothstep":
      return smoothstep(progress)

    // Quadratic
    case "easeIn":
    case "easeInQuad":
      return easeInQuad(progress)

    case "easeOut":
    case "easeOutQuad":
      return easeOutQuad(progress)

    case "easeInOut":
    case "easeInOutQuad":
      return easeInOutQuad(progress)

    // Cubic
    case "easeInCubic":
      return easeInCubic(progress)

    case "easeOutCubic":
      return easeOutCubic(progress)

    case "easeInOutCubic":
      return easeInOutCubic(progress)

    // Quartic
    case "easeInQuart":
      return easeInQuart(progress)

    case "easeOutQuart":
      return easeOutQuart(progress)

    case "easeInOutQuart":
      return easeInOutQuart(progress)

    // Special
    case "bounce":
      return easeBounce(progress)

    case "elastic":
      return easeElastic(progress)

    default:
      return progress
  }
}

// ============================================================================
// Easing Functions
// ============================================================================

/**
 * Smoothstep - Smooth acceleration and deceleration
 */
export function smoothstep(t: number): number {
  return t * t * (3 - 2 * t)
}

/**
 * Quadratic Easing
 */
export function easeInQuad(t: number): number {
  return t * t
}

export function easeOutQuad(t: number): number {
  return t * (2 - t)
}

export function easeInOutQuad(t: number): number {
  return t < 0.5 ? 2 * t * t : -1 + (4 - 2 * t) * t
}

/**
 * Cubic Easing
 */
export function easeInCubic(t: number): number {
  return t * t * t
}

export function easeOutCubic(t: number): number {
  return 1 - Math.pow(1 - t, 3)
}

export function easeInOutCubic(t: number): number {
  return t < 0.5
    ? 4 * t * t * t
    : 1 - Math.pow(-2 * t + 2, 3) / 2
}

/**
 * Quartic Easing
 */
export function easeInQuart(t: number): number {
  return t * t * t * t
}

export function easeOutQuart(t: number): number {
  return 1 - Math.pow(1 - t, 4)
}

export function easeInOutQuart(t: number): number {
  return t < 0.5
    ? 8 * t * t * t * t
    : 1 - Math.pow(-2 * t + 2, 4) / 2
}

/**
 * Bounce Easing - Bouncing effect at the end
 */
export function easeBounce(t: number): number {
  const n1 = 7.5625
  const d1 = 2.75

  if (t < 1 / d1) {
    return n1 * t * t
  } else if (t < 2 / d1) {
    return n1 * (t -= 1.5 / d1) * t + 0.75
  } else if (t < 2.5 / d1) {
    return n1 * (t -= 2.25 / d1) * t + 0.9375
  } else {
    return n1 * (t -= 2.625 / d1) * t + 0.984375
  }
}

/**
 * Elastic Easing - Elastic/spring effect
 */
export function easeElastic(t: number): number {
  const c4 = (2 * Math.PI) / 3

  return t === 0
    ? 0
    : t === 1
    ? 1
    : Math.pow(2, -10 * t) * Math.sin((t * 10 - 0.75) * c4) + 1
}

/**
 * Cubic Bezier - Custom easing curve
 */
export function cubicBezier(
  t: number,
  controlPoints: [number, number, number, number]
): number {
  const [x1, y1, x2, y2] = controlPoints

  // Simple cubic bezier approximation
  // For production, consider using a more accurate solver
  const cx = 3 * x1
  const bx = 3 * (x2 - x1) - cx
  const ax = 1 - cx - bx

  const cy = 3 * y1
  const by = 3 * (y2 - y1) - cy
  const ay = 1 - cy - by

  const sampleCurveX = (t: number) => ((ax * t + bx) * t + cx) * t
  const sampleCurveY = (t: number) => ((ay * t + by) * t + cy) * t

  // Find t for given x using Newton-Raphson
  let t2 = t
  for (let i = 0; i < 8; i++) {
    const x = sampleCurveX(t2) - t
    if (Math.abs(x) < 0.001) break
    const dx = (3 * ax * t2 + 2 * bx) * t2 + cx
    if (Math.abs(dx) < 0.001) break
    t2 = t2 - x / dx
  }

  return sampleCurveY(t2)
}

// ============================================================================
// Value Interpolation
// ============================================================================

/**
 * Interpolate between two numbers
 */
export function lerp(start: number, end: number, progress: number): number {
  return start + (end - start) * progress
}

/**
 * Interpolate between two vectors [x, y, z]
 */
export function lerpVector3(
  start: [number, number, number],
  end: [number, number, number],
  progress: number
): [number, number, number] {
  return [
    lerp(start[0], end[0], progress),
    lerp(start[1], end[1], progress),
    lerp(start[2], end[2], progress),
  ]
}

/**
 * Interpolate between two colors (hex format)
 */
export function lerpColor(startHex: string, endHex: string, progress: number): string {
  const start = hexToRgb(startHex)
  const end = hexToRgb(endHex)

  if (!start || !end) return startHex

  const r = Math.round(lerp(start.r, end.r, progress))
  const g = Math.round(lerp(start.g, end.g, progress))
  const b = Math.round(lerp(start.b, end.b, progress))

  return rgbToHex(r, g, b)
}

/**
 * Convert hex color to RGB
 */
function hexToRgb(hex: string): { r: number; g: number; b: number } | null {
  const result = /^#?([a-f\d]{2})([a-f\d]{2})([a-f\d]{2})$/i.exec(hex)
  return result
    ? {
        r: parseInt(result[1], 16),
        g: parseInt(result[2], 16),
        b: parseInt(result[3], 16),
      }
    : null
}

/**
 * Convert RGB to hex color
 */
function rgbToHex(r: number, g: number, b: number): string {
  return "#" + ((1 << 24) + (r << 16) + (g << 8) + b).toString(16).slice(1)
}

// ============================================================================
// Keyframe Interpolation
// ============================================================================

/**
 * Find two keyframes that surround the current progress
 */
export function findKeyframeBounds(
  keyframes: Array<{ progress: number }>,
  currentProgress: number
): { before: number; after: number } | null {
  if (keyframes.length === 0) return null
  if (keyframes.length === 1) return { before: 0, after: 0 }

  // Sort keyframes by progress
  const sorted = keyframes
    .map((kf, index) => ({ kf, index }))
    .sort((a, b) => a.kf.progress - b.kf.progress)

  // Find surrounding keyframes
  for (let i = 0; i < sorted.length - 1; i++) {
    if (
      currentProgress >= sorted[i].kf.progress &&
      currentProgress <= sorted[i + 1].kf.progress
    ) {
      return { before: sorted[i].index, after: sorted[i + 1].index }
    }
  }

  // Before first keyframe
  if (currentProgress < sorted[0].kf.progress) {
    return { before: sorted[0].index, after: sorted[0].index }
  }

  // After last keyframe
  return {
    before: sorted[sorted.length - 1].index,
    after: sorted[sorted.length - 1].index,
  }
}

/**
 * Calculate interpolation factor between two keyframes
 */
export function calculateInterpolationFactor(
  beforeProgress: number,
  afterProgress: number,
  currentProgress: number
): number {
  if (beforeProgress === afterProgress) return 0

  return (currentProgress - beforeProgress) / (afterProgress - beforeProgress)
}
