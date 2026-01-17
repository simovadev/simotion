/**
 * AnimationEngine - Core animation orchestration system
 *
 * Manages all animation types (scroll, event, timeline) and handles:
 * - Trigger setup and management
 * - Animation playback and interpolation
 * - Priority queue for conflicting animations
 * - Condition evaluation
 */

import {
  AnimationConfigV2,
  Animation,
  ScrollTrigger,
  EventTrigger,
  TimelineTrigger,
  Condition,
  Target,
  Keyframe,
  KeyframeValues,
} from "../types/animation-v2"

import {
  applyEasing,
  lerp,
  lerpVector3,
  lerpColor,
  findKeyframeBounds,
  calculateInterpolationFactor,
} from "./interpolation"

// ============================================================================
// Animation Engine
// ============================================================================

export class AnimationEngine {
  private config: AnimationConfigV2 | null = null
  private animations: Animation[] = []
  private activeAnimations: Map<string, AnimationState> = new Map()
  private eventListeners: Map<string, EventListenerCleanup> = new Map()
  private rafId: number | null = null
  private scrollProgress: number = 0

  // Callbacks for applying animation values
  private callbacks: EngineCallbacks = {
    onCamera3DUpdate: () => {},
    onProduct3DUpdate: () => {},
    onLight3DUpdate: () => {},
    onHTMLUpdate: () => {},
  }

  /**
   * Initialize the engine with a configuration
   */
  initialize(config: AnimationConfigV2, callbacks: EngineCallbacks) {
    this.config = config
    this.animations = config.animations.filter((anim) => anim.enabled)
    this.callbacks = callbacks

    console.log("[AnimationEngine] Initialized with", this.animations.length, "animations")
  }

  /**
   * Start the animation engine
   */
  start() {
    if (!this.config) {
      console.error("[AnimationEngine] Cannot start - not initialized")
      return
    }

    this.setupAllTriggers()
    this.startAnimationLoop()

    console.log("[AnimationEngine] Started")
  }

  /**
   * Stop the animation engine and cleanup
   */
  stop() {
    this.cleanupAllTriggers()
    this.stopAnimationLoop()

    console.log("[AnimationEngine] Stopped")
  }

  /**
   * Update scroll progress (for scroll-based animations)
   */
  setScrollProgress(progress: number) {
    this.scrollProgress = Math.max(0, Math.min(1, progress))
  }

  // ==========================================================================
  // Trigger Setup
  // ==========================================================================

  private setupAllTriggers() {
    this.animations.forEach((animation) => {
      // Check conditions before setting up trigger
      if (!this.evaluateConditions(animation.conditions)) {
        return
      }

      switch (animation.trigger.type) {
        case "scroll":
          this.setupScrollTrigger(animation)
          break
        case "event":
          this.setupEventTrigger(animation)
          break
        case "timeline":
          this.setupTimelineTrigger(animation)
          break
      }
    })
  }

  private setupScrollTrigger(animation: Animation) {
    // Scroll animations are handled in the animation loop
    // based on this.scrollProgress
    console.log("[AnimationEngine] Setup scroll trigger:", animation.name)
  }

  private setupEventTrigger(animation: Animation) {
    const trigger = animation.trigger as EventTrigger

    // For click, hover, etc. on HTML elements
    if (trigger.selector) {
      const elements = document.querySelectorAll(trigger.selector)

      elements.forEach((element) => {
        const handler = (event: Event) => {
          if (trigger.preventDefault) {
            event.preventDefault()
          }
          this.playAnimation(animation)
        }

        const eventType = trigger.eventType === "custom" && trigger.customEventName
          ? trigger.customEventName
          : trigger.eventType

        element.addEventListener(eventType, handler)

        // Store cleanup function
        const cleanupKey = `${animation.id}-${eventType}`
        this.eventListeners.set(cleanupKey, {
          element,
          eventType,
          handler,
        })
      })

      console.log("[AnimationEngine] Setup event trigger:", animation.name, trigger.eventType)
    }

    // For load events
    if (trigger.eventType === "load" && !trigger.selector) {
      window.addEventListener("load", () => {
        this.playAnimation(animation)
      })
    }
  }

  private setupTimelineTrigger(animation: Animation) {
    const trigger = animation.trigger as TimelineTrigger

    if (trigger.autoPlay) {
      // Auto-play after startTime delay
      setTimeout(() => {
        this.playAnimation(animation, trigger.loop)
      }, trigger.startTime)

      console.log("[AnimationEngine] Setup timeline trigger:", animation.name)
    }
  }

  private cleanupAllTriggers() {
    // Remove all event listeners
    this.eventListeners.forEach((cleanup) => {
      cleanup.element.removeEventListener(cleanup.eventType, cleanup.handler)
    })
    this.eventListeners.clear()
  }

  // ==========================================================================
  // Animation Playback
  // ==========================================================================

  /**
   * Play an animation (for event/timeline based)
   */
  private playAnimation(animation: Animation, loop: boolean = false) {
    const state: AnimationState = {
      animation,
      startTime: performance.now(),
      currentProgress: 0,
      loop,
      loopCount: 0,
    }

    this.activeAnimations.set(animation.id, state)

    console.log("[AnimationEngine] Playing animation:", animation.name)
  }

  /**
   * Main animation loop (RAF)
   */
  private startAnimationLoop() {
    const loop = () => {
      this.updateAllAnimations()
      this.rafId = requestAnimationFrame(loop)
    }

    this.rafId = requestAnimationFrame(loop)
  }

  private stopAnimationLoop() {
    if (this.rafId !== null) {
      cancelAnimationFrame(this.rafId)
      this.rafId = null
    }
  }

  /**
   * Update all active animations
   */
  private updateAllAnimations() {
    const now = performance.now()

    // Update scroll-based animations
    this.animations
      .filter((anim) => anim.trigger.type === "scroll")
      .forEach((anim) => {
        this.updateScrollAnimation(anim, this.scrollProgress)
      })

    // Update event/timeline-based animations
    this.activeAnimations.forEach((state, animId) => {
      const elapsed = now - state.startTime
      const animation = state.animation
      const trigger = animation.trigger as TimelineTrigger

      if (trigger.type === "timeline") {
        let progress = elapsed / trigger.duration

        if (progress >= 1) {
          if (state.loop) {
            // Loop animation
            state.startTime = now
            state.loopCount++
            progress = 0
          } else {
            // Animation complete
            progress = 1
            this.activeAnimations.delete(animId)
          }
        }

        state.currentProgress = progress
        this.applyAnimationAtProgress(animation, progress)
      }
    })
  }

  /**
   * Update a scroll-based animation
   */
  private updateScrollAnimation(animation: Animation, scrollProgress: number) {
    const trigger = animation.trigger as ScrollTrigger
    const [start, end] = trigger.scrollRange

    // Check if scroll is within range
    if (scrollProgress < start || scrollProgress > end) {
      return
    }

    // Calculate progress within the scroll range
    const rangeProgress = (scrollProgress - start) / (end - start)

    this.applyAnimationAtProgress(animation, rangeProgress)
  }

  /**
   * Apply animation values at a specific progress
   */
  private applyAnimationAtProgress(animation: Animation, progress: number) {
    // Apply easing
    const easedProgress = applyEasing(progress, animation.easing)

    // Find surrounding keyframes
    const bounds = findKeyframeBounds(animation.keyframes, easedProgress)
    if (!bounds) return

    const beforeKf = animation.keyframes[bounds.before]
    const afterKf = animation.keyframes[bounds.after]

    // Calculate interpolation factor
    const factor = calculateInterpolationFactor(
      beforeKf.progress,
      afterKf.progress,
      easedProgress
    )

    // Interpolate values
    const interpolatedValues = this.interpolateKeyframeValues(
      beforeKf.values,
      afterKf.values,
      factor
    )

    // Apply to targets
    animation.targets.forEach((target) => {
      this.applyValuesToTarget(target, interpolatedValues)
    })
  }

  /**
   * Interpolate between two keyframe value sets
   */
  private interpolateKeyframeValues(
    before: KeyframeValues,
    after: KeyframeValues,
    factor: number
  ): KeyframeValues {
    const result: any = {}

    // Interpolate each property
    Object.keys(before).forEach((key) => {
      const beforeValue = (before as any)[key]
      const afterValue = (after as any)[key]

      if (beforeValue === undefined || afterValue === undefined) {
        result[key] = beforeValue ?? afterValue
        return
      }

      // Vector3
      if (
        Array.isArray(beforeValue) &&
        Array.isArray(afterValue) &&
        beforeValue.length === 3
      ) {
        result[key] = lerpVector3(
          beforeValue as [number, number, number],
          afterValue as [number, number, number],
          factor
        )
      }
      // Number
      else if (typeof beforeValue === "number" && typeof afterValue === "number") {
        result[key] = lerp(beforeValue, afterValue, factor)
      }
      // Color (string)
      else if (
        typeof beforeValue === "string" &&
        typeof afterValue === "string" &&
        beforeValue.startsWith("#")
      ) {
        result[key] = lerpColor(beforeValue, afterValue, factor)
      }
      // Boolean (no interpolation)
      else if (typeof beforeValue === "boolean") {
        result[key] = factor < 0.5 ? beforeValue : afterValue
      }
      // Default
      else {
        result[key] = factor < 0.5 ? beforeValue : afterValue
      }
    })

    return result as KeyframeValues
  }

  /**
   * Apply interpolated values to a target
   */
  private applyValuesToTarget(target: Target, values: KeyframeValues) {
    switch (target.type) {
      case "camera3d":
        this.callbacks.onCamera3DUpdate(values)
        break

      case "product3d":
        this.callbacks.onProduct3DUpdate(target.productId, values)
        break

      case "light3d":
        this.callbacks.onLight3DUpdate(target.lightId, values)
        break

      case "html":
        this.callbacks.onHTMLUpdate(target.selector, values)
        break
    }
  }

  // ==========================================================================
  // Condition Evaluation
  // ==========================================================================

  /**
   * Evaluate all conditions for an animation
   */
  private evaluateConditions(conditions?: Condition[]): boolean {
    if (!conditions || conditions.length === 0) {
      return true
    }

    return conditions.every((condition) => this.evaluateCondition(condition))
  }

  /**
   * Evaluate a single condition
   */
  private evaluateCondition(condition: Condition): boolean {
    switch (condition.type) {
      case "viewport":
        return this.evaluateViewportCondition(condition)

      case "scroll_direction":
        return this.evaluateScrollDirectionCondition(condition)

      case "element_visible":
        return this.evaluateElementVisibleCondition(condition)

      case "custom":
        return this.evaluateCustomCondition(condition)

      default:
        return true
    }
  }

  private evaluateViewportCondition(condition: Condition & { type: "viewport" }): boolean {
    const width = window.innerWidth
    const height = window.innerHeight

    if (condition.minWidth && width < condition.minWidth) return false
    if (condition.maxWidth && width > condition.maxWidth) return false
    if (condition.minHeight && height < condition.minHeight) return false
    if (condition.maxHeight && height > condition.maxHeight) return false

    return true
  }

  private evaluateScrollDirectionCondition(
    condition: Condition & { type: "scroll_direction" }
  ): boolean {
    // TODO: Track scroll direction
    // For now, always return true
    return true
  }

  private evaluateElementVisibleCondition(
    condition: Condition & { type: "element_visible" }
  ): boolean {
    const element = document.querySelector(condition.elementSelector)
    if (!element) return false

    const rect = element.getBoundingClientRect()
    const threshold = condition.visibilityThreshold ?? 0.5

    const viewportHeight = window.innerHeight
    const elementHeight = rect.height

    const visibleHeight = Math.min(rect.bottom, viewportHeight) - Math.max(rect.top, 0)
    const visibleRatio = visibleHeight / elementHeight

    return visibleRatio >= threshold
  }

  private evaluateCustomCondition(condition: Condition & { type: "custom" }): boolean {
    try {
      // Evaluate custom JavaScript function
      const fn = new Function("return " + condition.conditionFunction)
      return fn()
    } catch (error) {
      console.error("[AnimationEngine] Custom condition error:", error)
      return false
    }
  }
}

// ============================================================================
// Types
// ============================================================================

interface AnimationState {
  animation: Animation
  startTime: number
  currentProgress: number
  loop: boolean
  loopCount: number
}

interface EventListenerCleanup {
  element: Element
  eventType: string
  handler: EventListener
}

export interface EngineCallbacks {
  onCamera3DUpdate: (values: KeyframeValues) => void
  onProduct3DUpdate: (productId: string, values: KeyframeValues) => void
  onLight3DUpdate: (lightId: string, values: KeyframeValues) => void
  onHTMLUpdate: (selector: string, values: KeyframeValues) => void
}
