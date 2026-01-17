/**
 * Performance Monitor
 *
 * Tracks animation system performance including FPS, update times,
 * memory usage, and bottleneck identification.
 */

// ============================================================================
// Types
// ============================================================================

export interface PerformanceMetrics {
  fps: number
  averageFPS: number
  minFPS: number
  maxFPS: number
  frameTime: number // ms
  averageFrameTime: number
  updateTime: number // ms
  renderTime: number // ms
  memoryUsage: number // MB
  activeAnimations: number
  totalUpdates: number
  droppedFrames: number
}

export interface PerformanceSample {
  timestamp: number
  fps: number
  frameTime: number
  updateTime: number
  renderTime: number
  memoryUsage: number
}

export interface BottleneckInfo {
  type: "update" | "render" | "memory" | "animations"
  severity: "low" | "medium" | "high" | "critical"
  message: string
  value: number
  threshold: number
}

// ============================================================================
// Performance Monitor
// ============================================================================

export class PerformanceMonitor {
  private isMonitoring: boolean = false
  private samples: PerformanceSample[] = []
  private maxSamples: number = 300 // 5 seconds at 60fps

  // Frame timing
  private lastFrameTime: number = 0
  private frameCount: number = 0
  private fpsHistory: number[] = []
  private frameTimeHistory: number[] = []

  // Update timing
  private updateStartTime: number = 0
  private updateEndTime: number = 0
  private updateTimes: number[] = []

  // Render timing
  private renderStartTime: number = 0
  private renderEndTime: number = 0
  private renderTimes: number[] = []

  // Dropped frames
  private droppedFrames: number = 0

  // Thresholds
  private thresholds = {
    targetFPS: 60,
    minAcceptableFPS: 30,
    maxFrameTime: 16.67, // 60 FPS
    maxUpdateTime: 8, // Half frame budget
    maxRenderTime: 8,
    maxMemory: 100, // MB
    maxActiveAnimations: 50,
  }

  /**
   * Start monitoring performance
   */
  start(): void {
    if (this.isMonitoring) return

    this.isMonitoring = true
    this.lastFrameTime = performance.now()

    console.log("[PerformanceMonitor] Monitoring started")
  }

  /**
   * Stop monitoring performance
   */
  stop(): void {
    this.isMonitoring = false
    console.log("[PerformanceMonitor] Monitoring stopped")
  }

  /**
   * Record start of update phase
   */
  startUpdate(): void {
    if (!this.isMonitoring) return
    this.updateStartTime = performance.now()
  }

  /**
   * Record end of update phase
   */
  endUpdate(): void {
    if (!this.isMonitoring || this.updateStartTime === 0) return

    this.updateEndTime = performance.now()
    const updateTime = this.updateEndTime - this.updateStartTime

    this.updateTimes.push(updateTime)
    if (this.updateTimes.length > this.maxSamples) {
      this.updateTimes.shift()
    }

    this.updateStartTime = 0
  }

  /**
   * Record start of render phase
   */
  startRender(): void {
    if (!this.isMonitoring) return
    this.renderStartTime = performance.now()
  }

  /**
   * Record end of render phase
   */
  endRender(): void {
    if (!this.isMonitoring || this.renderStartTime === 0) return

    this.renderEndTime = performance.now()
    const renderTime = this.renderEndTime - this.renderStartTime

    this.renderTimes.push(renderTime)
    if (this.renderTimes.length > this.maxSamples) {
      this.renderTimes.shift()
    }

    this.renderStartTime = 0
  }

  /**
   * Record a frame
   */
  recordFrame(activeAnimations: number = 0): void {
    if (!this.isMonitoring) return

    const now = performance.now()
    const frameTime = now - this.lastFrameTime

    // Calculate FPS
    const fps = frameTime > 0 ? 1000 / frameTime : 0

    // Record FPS
    this.fpsHistory.push(fps)
    if (this.fpsHistory.length > this.maxSamples) {
      this.fpsHistory.shift()
    }

    // Record frame time
    this.frameTimeHistory.push(frameTime)
    if (this.frameTimeHistory.length > this.maxSamples) {
      this.frameTimeHistory.shift()
    }

    // Detect dropped frames
    if (frameTime > this.thresholds.maxFrameTime * 1.5) {
      this.droppedFrames++
    }

    // Get memory usage (if available)
    const memoryUsage = this.getMemoryUsage()

    // Create sample
    const sample: PerformanceSample = {
      timestamp: now,
      fps,
      frameTime,
      updateTime: this.updateTimes[this.updateTimes.length - 1] || 0,
      renderTime: this.renderTimes[this.renderTimes.length - 1] || 0,
      memoryUsage,
    }

    this.samples.push(sample)
    if (this.samples.length > this.maxSamples) {
      this.samples.shift()
    }

    this.frameCount++
    this.lastFrameTime = now
  }

  /**
   * Get current memory usage in MB
   */
  private getMemoryUsage(): number {
    if (performance.memory) {
      return performance.memory.usedJSHeapSize / 1024 / 1024
    }
    return 0
  }

  /**
   * Get current performance metrics
   */
  getMetrics(activeAnimations: number = 0, totalUpdates: number = 0): PerformanceMetrics {
    const fps = this.fpsHistory.length > 0 ? this.fpsHistory[this.fpsHistory.length - 1] : 0
    const frameTime =
      this.frameTimeHistory.length > 0
        ? this.frameTimeHistory[this.frameTimeHistory.length - 1]
        : 0

    const avgFPS = this.average(this.fpsHistory)
    const minFPS = this.fpsHistory.length > 0 ? Math.min(...this.fpsHistory) : 0
    const maxFPS = this.fpsHistory.length > 0 ? Math.max(...this.fpsHistory) : 0

    const avgFrameTime = this.average(this.frameTimeHistory)
    const updateTime = this.updateTimes.length > 0 ? this.updateTimes[this.updateTimes.length - 1] : 0
    const renderTime = this.renderTimes.length > 0 ? this.renderTimes[this.renderTimes.length - 1] : 0

    return {
      fps: Math.round(fps),
      averageFPS: Math.round(avgFPS),
      minFPS: Math.round(minFPS),
      maxFPS: Math.round(maxFPS),
      frameTime: Math.round(frameTime * 100) / 100,
      averageFrameTime: Math.round(avgFrameTime * 100) / 100,
      updateTime: Math.round(updateTime * 100) / 100,
      renderTime: Math.round(renderTime * 100) / 100,
      memoryUsage: Math.round(this.getMemoryUsage() * 100) / 100,
      activeAnimations,
      totalUpdates,
      droppedFrames: this.droppedFrames,
    }
  }

  /**
   * Get performance samples
   */
  getSamples(): PerformanceSample[] {
    return [...this.samples]
  }

  /**
   * Identify performance bottlenecks
   */
  getBottlenecks(metrics: PerformanceMetrics): BottleneckInfo[] {
    const bottlenecks: BottleneckInfo[] = []

    // Check FPS
    if (metrics.averageFPS < this.thresholds.minAcceptableFPS) {
      bottlenecks.push({
        type: "render",
        severity: "critical",
        message: `FPS critically low (${metrics.averageFPS} < ${this.thresholds.minAcceptableFPS})`,
        value: metrics.averageFPS,
        threshold: this.thresholds.minAcceptableFPS,
      })
    } else if (metrics.averageFPS < this.thresholds.targetFPS * 0.8) {
      bottlenecks.push({
        type: "render",
        severity: "high",
        message: `FPS below target (${metrics.averageFPS} < ${this.thresholds.targetFPS})`,
        value: metrics.averageFPS,
        threshold: this.thresholds.targetFPS,
      })
    }

    // Check update time
    if (metrics.updateTime > this.thresholds.maxUpdateTime * 1.5) {
      bottlenecks.push({
        type: "update",
        severity: "critical",
        message: `Update time exceeds budget (${metrics.updateTime}ms > ${this.thresholds.maxUpdateTime}ms)`,
        value: metrics.updateTime,
        threshold: this.thresholds.maxUpdateTime,
      })
    } else if (metrics.updateTime > this.thresholds.maxUpdateTime) {
      bottlenecks.push({
        type: "update",
        severity: "high",
        message: `Update time high (${metrics.updateTime}ms > ${this.thresholds.maxUpdateTime}ms)`,
        value: metrics.updateTime,
        threshold: this.thresholds.maxUpdateTime,
      })
    }

    // Check render time
    if (metrics.renderTime > this.thresholds.maxRenderTime * 1.5) {
      bottlenecks.push({
        type: "render",
        severity: "critical",
        message: `Render time exceeds budget (${metrics.renderTime}ms > ${this.thresholds.maxRenderTime}ms)`,
        value: metrics.renderTime,
        threshold: this.thresholds.maxRenderTime,
      })
    } else if (metrics.renderTime > this.thresholds.maxRenderTime) {
      bottlenecks.push({
        type: "render",
        severity: "high",
        message: `Render time high (${metrics.renderTime}ms > ${this.thresholds.maxRenderTime}ms)`,
        value: metrics.renderTime,
        threshold: this.thresholds.maxRenderTime,
      })
    }

    // Check memory usage
    if (metrics.memoryUsage > this.thresholds.maxMemory) {
      bottlenecks.push({
        type: "memory",
        severity: metrics.memoryUsage > this.thresholds.maxMemory * 1.5 ? "critical" : "high",
        message: `Memory usage high (${metrics.memoryUsage}MB > ${this.thresholds.maxMemory}MB)`,
        value: metrics.memoryUsage,
        threshold: this.thresholds.maxMemory,
      })
    }

    // Check active animations
    if (metrics.activeAnimations > this.thresholds.maxActiveAnimations) {
      bottlenecks.push({
        type: "animations",
        severity: metrics.activeAnimations > this.thresholds.maxActiveAnimations * 2 ? "high" : "medium",
        message: `Too many active animations (${metrics.activeAnimations} > ${this.thresholds.maxActiveAnimations})`,
        value: metrics.activeAnimations,
        threshold: this.thresholds.maxActiveAnimations,
      })
    }

    // Check dropped frames
    const dropRate = this.frameCount > 0 ? (metrics.droppedFrames / this.frameCount) * 100 : 0
    if (dropRate > 10) {
      bottlenecks.push({
        type: "render",
        severity: dropRate > 25 ? "critical" : "high",
        message: `High dropped frame rate (${dropRate.toFixed(1)}%)`,
        value: dropRate,
        threshold: 10,
      })
    }

    return bottlenecks
  }

  /**
   * Get optimization suggestions based on current metrics
   */
  getOptimizationSuggestions(metrics: PerformanceMetrics): string[] {
    const suggestions: string[] = []
    const bottlenecks = this.getBottlenecks(metrics)

    for (const bottleneck of bottlenecks) {
      switch (bottleneck.type) {
        case "update":
          suggestions.push("Enable update batching to reduce update overhead")
          suggestions.push("Consider reducing animation complexity")
          suggestions.push("Use dirty checking to skip unchanged values")
          break

        case "render":
          suggestions.push("Reduce number of simultaneous animations")
          suggestions.push("Use CSS transforms instead of position for better performance")
          suggestions.push("Enable hardware acceleration with will-change CSS property")
          break

        case "memory":
          suggestions.push("Clear completed animations to free memory")
          suggestions.push("Use object pooling for frequently created objects")
          suggestions.push("Reduce animation keyframe count")
          break

        case "animations":
          suggestions.push("Use sequences to stagger animation starts")
          suggestions.push("Consider using CSS animations for simple effects")
          suggestions.push("Reduce overlap between animations")
          break
      }
    }

    return [...new Set(suggestions)] // Remove duplicates
  }

  /**
   * Calculate average of an array
   */
  private average(arr: number[]): number {
    if (arr.length === 0) return 0
    return arr.reduce((a, b) => a + b, 0) / arr.length
  }

  /**
   * Update thresholds
   */
  setThresholds(thresholds: Partial<typeof this.thresholds>): void {
    this.thresholds = { ...this.thresholds, ...thresholds }
  }

  /**
   * Reset all statistics
   */
  reset(): void {
    this.samples = []
    this.fpsHistory = []
    this.frameTimeHistory = []
    this.updateTimes = []
    this.renderTimes = []
    this.frameCount = 0
    this.droppedFrames = 0
    this.lastFrameTime = performance.now()
  }

  /**
   * Export performance data for analysis
   */
  exportData(): {
    metrics: PerformanceMetrics
    samples: PerformanceSample[]
    bottlenecks: BottleneckInfo[]
    suggestions: string[]
  } {
    const metrics = this.getMetrics()

    return {
      metrics,
      samples: this.getSamples(),
      bottlenecks: this.getBottlenecks(metrics),
      suggestions: this.getOptimizationSuggestions(metrics),
    }
  }
}
