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

import { EventTriggerManager } from "./triggers/event-trigger"
import { TimelineTriggerManager } from "./triggers/timeline-trigger"
import { ConditionEvaluator } from "./conditions/condition-evaluator"
import { PriorityQueue, ConflictStrategy } from "./priority-queue"
import { AnimationPlaybackManager, PlaybackOptions } from "./playback-manager"
import { SequenceManager, Sequence, SequenceItem } from "./sequence-manager"
import { UpdateBatcher, BatchedUpdate } from "./update-batcher"
import { PerformanceMonitor, PerformanceMetrics, BottleneckInfo } from "./performance-monitor"

// ============================================================================
// Animation Engine
// ============================================================================

export class AnimationEngine {
  private config: AnimationConfigV2 | null = null
  private animations: Animation[] = []
  private activeAnimations: Map<string, AnimationState> = new Map()
  private rafId: number | null = null
  private scrollProgress: number = 0

  // Trigger managers
  private eventTriggerManager = new EventTriggerManager()
  private timelineTriggerManager = new TimelineTriggerManager()
  private conditionEvaluator = new ConditionEvaluator()
  private priorityQueue = new PriorityQueue()
  private playbackManager: AnimationPlaybackManager
  private sequenceManager!: SequenceManager

  // Performance systems
  private updateBatcher = new UpdateBatcher()
  private performanceMonitor = new PerformanceMonitor()
  private performanceEnabled = false

  // Callbacks for applying animation values
  private callbacks: EngineCallbacks = {
    onCamera3DUpdate: () => {},
    onProduct3DUpdate: () => {},
    onLight3DUpdate: () => {},
    onHTMLUpdate: () => {},
  }

  constructor() {
    // Initialize playback manager with callbacks
    this.playbackManager = new AnimationPlaybackManager({
      onPlay: (animation, loop, duration) => {
        // Delegate to existing playAnimation method
        this.playAnimation(animation, loop, duration)
      },
      onUpdate: (animation, progress) => {
        // Apply animation at specific progress
        this.applyAnimationAtProgress(animation, progress)
      },
    })
  }

  /**
   * Initialize the engine with a configuration
   */
  initialize(config: AnimationConfigV2, callbacks: EngineCallbacks) {
    this.config = config
    this.animations = config.animations.filter((anim) => anim.enabled)
    this.callbacks = callbacks

    // Initialize sequence manager
    this.sequenceManager = new SequenceManager(this.playbackManager, this.animations)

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
    this.conditionEvaluator.dispose()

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

    this.eventTriggerManager.setup({
      animation,
      trigger,
      onPlay: (animationId) => {
        // Calculate duration from animation keyframes or default to 1000ms
        const duration = this.calculateAnimationDuration(animation)
        this.playAnimation(animation, false, duration)
      },
    })
  }

  private setupTimelineTrigger(animation: Animation) {
    const trigger = animation.trigger as TimelineTrigger

    this.timelineTriggerManager.setup({
      animation,
      trigger,
      onPlay: (animationId, loop) => {
        this.playAnimation(animation, loop, trigger.duration)
      },
    })
  }

  private cleanupAllTriggers() {
    this.eventTriggerManager.cleanupAll()
    this.timelineTriggerManager.cleanupAll()
  }

  // ==========================================================================
  // Animation Playback
  // ==========================================================================

  /**
   * Play an animation (for event/timeline based)
   */
  private playAnimation(animation: Animation, loop: boolean = false, duration: number = 1000) {
    const state: AnimationState = {
      animation,
      startTime: performance.now(),
      currentProgress: 0,
      duration,
      loop,
      loopCount: 0,
    }

    this.activeAnimations.set(animation.id, state)

    console.log("[AnimationEngine] Playing animation:", animation.name, `(duration: ${duration}ms, loop: ${loop})`)
  }

  /**
   * Calculate animation duration from keyframes or use default
   */
  private calculateAnimationDuration(animation: Animation): number {
    // Default duration for event-based animations
    const DEFAULT_DURATION = 1000

    if (animation.trigger.type === "timeline") {
      return (animation.trigger as TimelineTrigger).duration
    }

    // For event-based, estimate from keyframe count (250ms per keyframe)
    return animation.keyframes.length * 250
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

    // Clear priority queue for this frame
    this.priorityQueue.clear()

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

      // Calculate progress based on duration
      let progress = Math.min(elapsed / state.duration, 1)

      if (progress >= 1) {
        if (state.loop) {
          // Loop animation - restart
          state.startTime = now
          state.loopCount++
          progress = 0
        } else {
          // Animation complete - apply final state and remove
          this.applyAnimationAtProgress(animation, 1)
          this.activeAnimations.delete(animId)
          return
        }
      }

      state.currentProgress = progress
      this.applyAnimationAtProgress(animation, progress)
    })

    // Update playback manager (handles manual play/pause/seek)
    this.playbackManager.update()

    // Flush priority queue - resolve conflicts and apply values
    this.flushPriorityQueue()
  }

  /**
   * Flush priority queue and apply resolved values
   */
  private flushPriorityQueue() {
    // Group all animations by target
    const targetValues: Map<Target, KeyframeValues> = new Map()

    // Collect all registered properties and resolve conflicts
    this.animations.forEach((animation) => {
      animation.targets.forEach((target) => {
        let values = targetValues.get(target)
        if (!values) {
          values = {}
          targetValues.set(target, values)
        }

        // Get all properties that might be animated for this target type
        const properties = this.getTargetProperties(target)

        properties.forEach((property) => {
          const resolved = this.priorityQueue.resolve(target, property)
          if (resolved !== undefined) {
            ;(values as any)[property] = resolved
          }
        })
      })
    })

    // Apply resolved values to targets
    targetValues.forEach((values, target) => {
      if (Object.keys(values).length > 0) {
        this.applyValuesToTarget(target, values)
      }
    })
  }

  /**
   * Get all possible properties for a target type
   */
  private getTargetProperties(target: Target): string[] {
    switch (target.type) {
      case "camera3d":
        return ["position", "lookAt", "fov", "rotation"]
      case "product3d":
        return ["position", "rotation", "scale", "visible"]
      case "light3d":
        return ["position", "intensity", "color", "visible"]
      case "html":
        return [
          "positionX",
          "positionY",
          "opacity",
          "scale",
          "rotation",
          "backgroundColor",
          "color",
          "borderColor",
        ]
      default:
        return []
    }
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

    // Register values with priority queue instead of directly applying
    animation.targets.forEach((target) => {
      this.registerValuesWithPriorityQueue(animation, target, interpolatedValues)
    })
  }

  /**
   * Register animation values with priority queue
   */
  private registerValuesWithPriorityQueue(
    animation: Animation,
    target: Target,
    values: KeyframeValues
  ) {
    // Register each property value
    Object.keys(values).forEach((property) => {
      const value = (values as any)[property]
      if (value !== undefined) {
        this.priorityQueue.register(animation, target, property, value)
      }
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
    return this.conditionEvaluator.evaluateAll(conditions)
  }

  /**
   * Observe element visibility (for element_visible conditions)
   */
  observeElement(selector: string): void {
    this.conditionEvaluator.observeElement(selector)
  }

  /**
   * Stop observing element visibility
   */
  unobserveElement(selector: string): void {
    this.conditionEvaluator.unobserveElement(selector)
  }

  /**
   * Get current scroll direction
   */
  getScrollDirection(): "up" | "down" | "none" {
    return this.conditionEvaluator.getScrollDirection()
  }

  // ==========================================================================
  // Priority Queue Configuration
  // ==========================================================================

  /**
   * Set conflict resolution strategy
   */
  setPriorityQueueStrategy(strategy: ConflictStrategy): void {
    this.priorityQueue.setStrategy(strategy)
  }

  /**
   * Enable animation blending
   */
  enableBlending(
    blendMode: "additive" | "average" | "weighted" = "weighted",
    maxAnimations: number = 3
  ): void {
    this.priorityQueue.setStrategy("blend")
    this.priorityQueue.configureBlending({
      enabled: true,
      maxAnimations,
      blendMode,
    })
  }

  /**
   * Disable animation blending
   */
  disableBlending(): void {
    this.priorityQueue.configureBlending({
      enabled: false,
      maxAnimations: 3,
      blendMode: "weighted",
    })
    this.priorityQueue.setStrategy("highest_priority")
  }

  /**
   * Get priority queue statistics
   */
  getPriorityQueueStats(): {
    totalEntries: number
    conflicts: number
    uniqueProperties: number
  } {
    return this.priorityQueue.getStats()
  }

  /**
   * Get all conflicting properties
   */
  getConflicts(): string[] {
    return this.priorityQueue.getConflicts()
  }

  // ==========================================================================
  // Animation Playback Controls
  // ==========================================================================

  /**
   * Manually play an animation (bypasses triggers)
   */
  playAnimationManually(animationId: string, options?: PlaybackOptions): void {
    const animation = this.animations.find((a) => a.id === animationId)
    if (!animation) {
      console.error(`[AnimationEngine] Animation not found: ${animationId}`)
      return
    }

    this.playbackManager.play(animation, options)
  }

  /**
   * Pause an animation
   */
  pauseAnimation(animationId: string): void {
    this.playbackManager.pause(animationId)
  }

  /**
   * Resume a paused animation
   */
  resumeAnimation(animationId: string): void {
    this.playbackManager.resume(animationId)
  }

  /**
   * Stop an animation
   */
  stopAnimation(animationId: string): void {
    this.playbackManager.stop(animationId)
  }

  /**
   * Restart an animation from the beginning
   */
  restartAnimation(animationId: string): void {
    this.playbackManager.restart(animationId)
  }

  /**
   * Seek animation to specific progress (0-1)
   */
  seekAnimation(animationId: string, progress: number): void {
    this.playbackManager.seek(animationId, progress)
  }

  /**
   * Set playback speed for an animation
   */
  setAnimationSpeed(animationId: string, speed: number): void {
    this.playbackManager.setSpeed(animationId, speed)
  }

  /**
   * Play multiple animations simultaneously
   */
  playMultipleAnimations(animationIds: string[], options?: PlaybackOptions): void {
    const animations = this.animations.filter((a) => animationIds.includes(a.id))
    this.playbackManager.playMultiple(animations, options)
  }

  /**
   * Stop all manually playing animations
   */
  stopAllAnimations(): void {
    this.playbackManager.stopAll()
  }

  /**
   * Pause all playing animations
   */
  pauseAllAnimations(): void {
    this.playbackManager.pauseAll()
  }

  /**
   * Resume all paused animations
   */
  resumeAllAnimations(): void {
    this.playbackManager.resumeAll()
  }

  /**
   * Set global playback speed for all animations
   */
  setGlobalSpeed(speed: number): void {
    this.playbackManager.setGlobalSpeed(speed)
  }

  /**
   * Get playback state for an animation
   */
  getPlaybackState(animationId: string): "playing" | "paused" | "stopped" | null {
    return this.playbackManager.getState(animationId)
  }

  /**
   * Get current playback progress for an animation
   */
  getPlaybackProgress(animationId: string): number | null {
    return this.playbackManager.getProgress(animationId)
  }

  /**
   * Check if animation is currently playing
   */
  isAnimationPlaying(animationId: string): boolean {
    return this.playbackManager.isPlaying(animationId)
  }

  /**
   * Get all currently playing animations
   */
  getPlayingAnimations(): Animation[] {
    return this.playbackManager.getPlayingAnimations()
  }

  /**
   * Get playback statistics
   */
  getPlaybackStats(): {
    total: number
    playing: number
    paused: number
    stopped: number
  } {
    return this.playbackManager.getStats()
  }

  // ==========================================================================
  // Playlist Controls
  // ==========================================================================

  /**
   * Create an animation playlist
   */
  createPlaylist(
    playlistId: string,
    items: Array<{
      animationId: string
      delay: number
      options?: PlaybackOptions
    }>
  ): void {
    this.playbackManager.createPlaylist(playlistId, items)
  }

  /**
   * Play a playlist
   */
  playPlaylist(playlistId: string): void {
    this.playbackManager.playPlaylist(playlistId, this.animations)
  }

  /**
   * Stop a playlist
   */
  stopPlaylist(playlistId: string): void {
    this.playbackManager.stopPlaylist(playlistId)
  }

  /**
   * Delete a playlist
   */
  deletePlaylist(playlistId: string): void {
    this.playbackManager.deletePlaylist(playlistId)
  }

  // ==========================================================================
  // Sequence Controls
  // ==========================================================================

  /**
   * Create an animation sequence
   */
  createSequence(sequence: Sequence): void {
    this.sequenceManager.createSequence(sequence)
  }

  /**
   * Play a sequence
   */
  async playSequence(sequenceId: string): Promise<void> {
    return this.sequenceManager.playSequence(sequenceId)
  }

  /**
   * Pause a sequence
   */
  pauseSequence(sequenceId: string): void {
    this.sequenceManager.pauseSequence(sequenceId)
  }

  /**
   * Resume a paused sequence
   */
  resumeSequence(sequenceId: string): void {
    this.sequenceManager.resumeSequence(sequenceId)
  }

  /**
   * Stop a sequence
   */
  stopSequence(sequenceId: string): void {
    this.sequenceManager.stopSequence(sequenceId)
  }

  /**
   * Stop all sequences
   */
  stopAllSequences(): void {
    this.sequenceManager.stopAllSequences()
  }

  /**
   * Check if a sequence is playing
   */
  isSequencePlaying(sequenceId: string): boolean {
    return this.sequenceManager.isSequencePlaying(sequenceId)
  }

  /**
   * Get sequence progress (0-1)
   */
  getSequenceProgress(sequenceId: string): number {
    return this.sequenceManager.getSequenceProgress(sequenceId)
  }

  /**
   * Get a sequence by ID
   */
  getSequence(sequenceId: string): Sequence | undefined {
    return this.sequenceManager.getSequence(sequenceId)
  }

  /**
   * Get all sequences
   */
  getAllSequences(): Sequence[] {
    return this.sequenceManager.getAllSequences()
  }

  /**
   * Delete a sequence
   */
  deleteSequence(sequenceId: string): void {
    this.sequenceManager.deleteSequence(sequenceId)
  }

  /**
   * Get sequence statistics
   */
  getSequenceStats(): {
    totalSequences: number
    activeSequences: number
    completedItems: number
    totalItems: number
  } {
    return this.sequenceManager.getStats()
  }

  // ==========================================================================
  // Performance Controls
  // ==========================================================================

  /**
   * Enable performance monitoring
   */
  enablePerformanceMonitoring(): void {
    this.performanceEnabled = true
    this.performanceMonitor.start()
    console.log("[AnimationEngine] Performance monitoring enabled")
  }

  /**
   * Disable performance monitoring
   */
  disablePerformanceMonitoring(): void {
    this.performanceEnabled = false
    this.performanceMonitor.stop()
    console.log("[AnimationEngine] Performance monitoring disabled")
  }

  /**
   * Get current performance metrics
   */
  getPerformanceMetrics(): PerformanceMetrics {
    const activeCount = this.getPlayingAnimations().length + this.activeAnimations.size
    const totalUpdates = this.updateBatcher.getStats().totalUpdates
    return this.performanceMonitor.getMetrics(activeCount, totalUpdates)
  }

  /**
   * Get performance bottlenecks
   */
  getPerformanceBottlenecks(): BottleneckInfo[] {
    const metrics = this.getPerformanceMetrics()
    return this.performanceMonitor.getBottlenecks(metrics)
  }

  /**
   * Get optimization suggestions
   */
  getOptimizationSuggestions(): string[] {
    const metrics = this.getPerformanceMetrics()
    return this.performanceMonitor.getOptimizationSuggestions(metrics)
  }

  /**
   * Export performance data
   */
  exportPerformanceData(): any {
    return this.performanceMonitor.exportData()
  }

  /**
   * Reset performance statistics
   */
  resetPerformanceStats(): void {
    this.performanceMonitor.reset()
    this.updateBatcher.resetStats()
  }

  /**
   * Get update batcher statistics
   */
  getBatcherStats() {
    return this.updateBatcher.getStats()
  }

  /**
   * Configure update batcher
   */
  configureBatcher(config: {
    maxBatchSize?: number
    batchTimeout?: number
    enableDirtyChecking?: boolean
    mergeDuplicates?: boolean
  }): void {
    this.updateBatcher.configure(config)
  }
}

// ============================================================================
// Types
// ============================================================================

interface AnimationState {
  animation: Animation
  startTime: number
  currentProgress: number
  duration: number
  loop: boolean
  loopCount: number
}

export interface EngineCallbacks {
  onCamera3DUpdate: (values: KeyframeValues) => void
  onProduct3DUpdate: (productId: string, values: KeyframeValues) => void
  onLight3DUpdate: (lightId: string, values: KeyframeValues) => void
  onHTMLUpdate: (selector: string, values: KeyframeValues) => void
}
