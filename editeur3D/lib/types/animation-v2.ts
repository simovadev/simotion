/**
 * AnimationConfigV2 - Type definitions for the new unified animation system
 *
 * This system supports:
 * - Scroll-based animations (existing)
 * - Event-based animations (click, hover, load, custom)
 * - Timeline-based animations (auto-play, sequences, loops)
 */

// ============================================================================
// Main Configuration
// ============================================================================

export interface AnimationConfigV2 {
  version: 2
  projectId: string
  settings: ProjectSettings
  animations: Animation[]
}

export interface ProjectSettings {
  canvas: {
    backgroundColor: string
    environmentMap?: string
  }
  performance: {
    pixelRatio: number
    antialias: boolean
  }
}

// ============================================================================
// Animation
// ============================================================================

export interface Animation {
  id: string
  name: string
  type: "scroll" | "event" | "timeline"

  // Trigger system
  trigger: ScrollTrigger | EventTrigger | TimelineTrigger

  // Targets (can be multiple)
  targets: Target[]

  // Keyframes
  keyframes: Keyframe[]

  // Metadata
  enabled: boolean
  priority: number
  easing: EasingType
  conditions?: Condition[]
}

// ============================================================================
// Triggers
// ============================================================================

export interface ScrollTrigger {
  type: "scroll"
  scrollRange: [number, number]  // [0, 1] normalized scroll position
}

export interface EventTrigger {
  type: "event"
  eventType: "click" | "hover" | "mouseenter" | "mouseleave" | "load" | "custom"
  selector?: string  // CSS selector for HTML elements
  preventDefault?: boolean
  customEventName?: string  // For custom events
}

export interface TimelineTrigger {
  type: "timeline"
  autoPlay: boolean
  startTime: number  // milliseconds
  duration: number   // milliseconds
  loop?: boolean
  loopCount?: number  // undefined = infinite
}

// ============================================================================
// Targets
// ============================================================================

export type Target = Camera3DTarget | Product3DTarget | Light3DTarget | HTMLTarget

export interface Camera3DTarget {
  type: "camera3d"
  properties: Camera3DProperty[]
}

export type Camera3DProperty = "position" | "lookAt" | "fov" | "rotation"

export interface Product3DTarget {
  type: "product3d"
  productId: string
  properties: Product3DProperty[]
}

export type Product3DProperty = "position" | "rotation" | "scale" | "visible"

export interface Light3DTarget {
  type: "light3d"
  lightId: string
  properties: Light3DProperty[]
}

export type Light3DProperty = "position" | "intensity" | "color" | "visible"

export interface HTMLTarget {
  type: "html"
  selector: string  // CSS selector
  properties: HTMLProperty[]
}

export type HTMLProperty =
  | "positionX"
  | "positionY"
  | "opacity"
  | "scale"
  | "scaleX"
  | "scaleY"
  | "rotation"
  | "backgroundColor"
  | "color"
  | "width"
  | "height"

// ============================================================================
// Keyframes
// ============================================================================

export interface Keyframe {
  progress: number  // 0-1 for timeline/scroll, or timestamp for events
  values: KeyframeValues
  easing?: EasingType  // Override animation's global easing
}

export type KeyframeValues = {
  // Camera 3D
  position?: [number, number, number]
  lookAt?: [number, number, number]
  fov?: number
  rotation?: [number, number, number]

  // Product 3D / Light 3D
  scale?: number | [number, number, number]
  intensity?: number
  color?: string
  visible?: boolean

  // HTML
  positionX?: number
  positionY?: number
  opacity?: number
  scaleX?: number
  scaleY?: number
  backgroundColor?: string
  width?: number
  height?: number
}

// ============================================================================
// Easing
// ============================================================================

export type EasingType =
  | "linear"
  | "smoothstep"
  | "easeIn"
  | "easeOut"
  | "easeInOut"
  | "easeInQuad"
  | "easeOutQuad"
  | "easeInOutQuad"
  | "easeInCubic"
  | "easeOutCubic"
  | "easeInOutCubic"
  | "easeInQuart"
  | "easeOutQuart"
  | "easeInOutQuart"
  | "bounce"
  | "elastic"
  | "custom"

export interface CustomEasingCurve {
  type: "custom"
  controlPoints: [number, number, number, number]  // Cubic bezier
}

// ============================================================================
// Conditions
// ============================================================================

export type Condition = ViewportCondition | ScrollDirectionCondition | ElementVisibleCondition | CustomCondition

export interface ViewportCondition {
  type: "viewport"
  minWidth?: number
  maxWidth?: number
  minHeight?: number
  maxHeight?: number
}

export interface ScrollDirectionCondition {
  type: "scroll_direction"
  direction: "up" | "down"
}

export interface ElementVisibleCondition {
  type: "element_visible"
  elementSelector: string
  visibilityThreshold?: number  // 0-1, default 0.5
}

export interface CustomCondition {
  type: "custom"
  conditionFunction: string  // JavaScript function as string
}

// ============================================================================
// Legacy V1 Types (for migration)
// ============================================================================

export interface AnimationConfigV1 {
  version?: 1
  settings: {
    canvas: {
      backgroundColor: string
    }
  }
  camera: {
    keyframes: CameraKeyframeV1[]
  }
  products: ProductConfigV1[]
  lights: LightConfigV1[]
  htmlElements: HTMLElementConfigV1[]
}

export interface CameraKeyframeV1 {
  id: string
  scrollPosition: number
  position: [number, number, number]
  lookAt: [number, number, number]
  fov: number
}

export interface ProductConfigV1 {
  id: string
  modelPath: string
  keyframes: ProductKeyframeV1[]
}

export interface ProductKeyframeV1 {
  id: string
  scrollPosition: number
  position: [number, number, number]
  rotation: [number, number, number]
  scale: number
  visible: boolean
}

export interface LightConfigV1 {
  id: string
  type: "directional" | "ambient" | "point" | "spot"
  keyframes: LightKeyframeV1[]
}

export interface LightKeyframeV1 {
  id: string
  scrollPosition: number
  position: [number, number, number]
  intensity: number
  color: string
}

export interface HTMLElementConfigV1 {
  id: string
  selector: string
  keyframes: HTMLKeyframeV1[]
}

export interface HTMLKeyframeV1 {
  id: string
  scrollPosition: number
  positionX: number
  positionY: number
  opacity: number
  scale: number
}

// ============================================================================
// Helper Types
// ============================================================================

export type AnimationType = "scroll" | "event" | "timeline"
export type TriggerType = ScrollTrigger | EventTrigger | TimelineTrigger
export type TargetType = "camera3d" | "product3d" | "light3d" | "html"
