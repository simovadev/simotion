/**
 * Priority Queue - Manages conflicting animations
 *
 * When multiple animations try to control the same property of the same target,
 * the priority queue resolves conflicts by:
 * - Using the animation with highest priority
 * - Blending compatible animations
 * - Maintaining smooth transitions when priorities change
 */

import { Animation, Target, KeyframeValues } from "../types/animation-v2"

// ============================================================================
// Types
// ============================================================================

/**
 * Active animation entry in the queue
 */
interface ActiveAnimationEntry {
  animation: Animation
  target: Target
  property: string
  value: any
  priority: number
  timestamp: number
}

/**
 * Conflict resolution strategy
 */
export type ConflictStrategy = "highest_priority" | "blend" | "latest"

/**
 * Blending configuration
 */
interface BlendConfig {
  enabled: boolean
  maxAnimations: number // Maximum animations to blend (default: 3)
  blendMode: "additive" | "average" | "weighted"
}

// ============================================================================
// Priority Queue Manager
// ============================================================================

export class PriorityQueue {
  private activeEntries: Map<string, ActiveAnimationEntry[]> = new Map()
  private conflictStrategy: ConflictStrategy = "highest_priority"
  private blendConfig: BlendConfig = {
    enabled: false,
    maxAnimations: 3,
    blendMode: "weighted",
  }

  /**
   * Set conflict resolution strategy
   */
  setStrategy(strategy: ConflictStrategy): void {
    this.conflictStrategy = strategy
  }

  /**
   * Configure blending
   */
  configureBlending(config: Partial<BlendConfig>): void {
    this.blendConfig = { ...this.blendConfig, ...config }
  }

  /**
   * Register an animation update
   */
  register(
    animation: Animation,
    target: Target,
    property: string,
    value: any
  ): void {
    const key = this.getTargetPropertyKey(target, property)

    const entry: ActiveAnimationEntry = {
      animation,
      target,
      property,
      value,
      priority: animation.priority,
      timestamp: performance.now(),
    }

    // Get existing entries for this target+property
    const existing = this.activeEntries.get(key) || []

    // Add new entry
    existing.push(entry)

    // Sort by priority (highest first)
    existing.sort((a, b) => b.priority - a.priority)

    this.activeEntries.set(key, existing)
  }

  /**
   * Resolve conflicts and get the final value to apply
   */
  resolve(target: Target, property: string): any {
    const key = this.getTargetPropertyKey(target, property)
    const entries = this.activeEntries.get(key)

    if (!entries || entries.length === 0) {
      return undefined
    }

    // Clean up old entries (older than 100ms)
    this.cleanupOldEntries(key)

    const freshEntries = this.activeEntries.get(key) || []

    if (freshEntries.length === 0) {
      return undefined
    }

    // Single animation - no conflict
    if (freshEntries.length === 1) {
      return freshEntries[0].value
    }

    // Multiple animations - resolve conflict
    return this.resolveConflict(freshEntries)
  }

  /**
   * Resolve conflict between multiple animations
   */
  private resolveConflict(entries: ActiveAnimationEntry[]): any {
    switch (this.conflictStrategy) {
      case "highest_priority":
        return this.resolveByPriority(entries)

      case "blend":
        return this.resolveByBlending(entries)

      case "latest":
        return this.resolveByLatest(entries)

      default:
        return this.resolveByPriority(entries)
    }
  }

  /**
   * Resolve by choosing highest priority
   */
  private resolveByPriority(entries: ActiveAnimationEntry[]): any {
    // Entries are already sorted by priority
    return entries[0].value
  }

  /**
   * Resolve by blending multiple animations
   */
  private resolveByBlending(entries: ActiveAnimationEntry[]): any {
    if (!this.blendConfig.enabled) {
      return this.resolveByPriority(entries)
    }

    // Limit number of animations to blend
    const toBlend = entries.slice(0, this.blendConfig.maxAnimations)

    // Determine value type
    const firstValue = toBlend[0].value

    // Vector3 blending
    if (Array.isArray(firstValue) && firstValue.length === 3) {
      return this.blendVector3(toBlend)
    }

    // Number blending
    if (typeof firstValue === "number") {
      return this.blendNumbers(toBlend)
    }

    // Color blending
    if (typeof firstValue === "string" && firstValue.startsWith("#")) {
      return this.blendColors(toBlend)
    }

    // Boolean - use highest priority
    if (typeof firstValue === "boolean") {
      return firstValue
    }

    // Default - use highest priority
    return firstValue
  }

  /**
   * Resolve by choosing latest animation
   */
  private resolveByLatest(entries: ActiveAnimationEntry[]): any {
    // Sort by timestamp
    const sorted = [...entries].sort((a, b) => b.timestamp - a.timestamp)
    return sorted[0].value
  }

  /**
   * Blend Vector3 values
   */
  private blendVector3(entries: ActiveAnimationEntry[]): [number, number, number] {
    const vectors = entries.map((e) => e.value as [number, number, number])

    switch (this.blendConfig.blendMode) {
      case "additive":
        // Add all vectors together
        return vectors.reduce(
          (acc, v) => [acc[0] + v[0], acc[1] + v[1], acc[2] + v[2]],
          [0, 0, 0]
        )

      case "average":
        // Average all vectors
        const sum = vectors.reduce(
          (acc, v) => [acc[0] + v[0], acc[1] + v[1], acc[2] + v[2]],
          [0, 0, 0]
        )
        return [sum[0] / vectors.length, sum[1] / vectors.length, sum[2] / vectors.length]

      case "weighted":
        // Weighted average based on priority
        const totalPriority = entries.reduce((sum, e) => sum + e.priority, 0)
        const weighted = entries.reduce(
          (acc, e) => {
            const weight = e.priority / totalPriority
            const v = e.value as [number, number, number]
            return [acc[0] + v[0] * weight, acc[1] + v[1] * weight, acc[2] + v[2] * weight]
          },
          [0, 0, 0]
        )
        return weighted as [number, number, number]

      default:
        return vectors[0]
    }
  }

  /**
   * Blend number values
   */
  private blendNumbers(entries: ActiveAnimationEntry[]): number {
    const numbers = entries.map((e) => e.value as number)

    switch (this.blendConfig.blendMode) {
      case "additive":
        return numbers.reduce((sum, n) => sum + n, 0)

      case "average":
        return numbers.reduce((sum, n) => sum + n, 0) / numbers.length

      case "weighted":
        const totalPriority = entries.reduce((sum, e) => sum + e.priority, 0)
        return entries.reduce((sum, e) => {
          const weight = e.priority / totalPriority
          return sum + (e.value as number) * weight
        }, 0)

      default:
        return numbers[0]
    }
  }

  /**
   * Blend color values (#RRGGBB)
   */
  private blendColors(entries: ActiveAnimationEntry[]): string {
    const colors = entries.map((e) => e.value as string)

    // Parse colors to RGB
    const rgbs = colors.map((color) => {
      const r = parseInt(color.slice(1, 3), 16)
      const g = parseInt(color.slice(3, 5), 16)
      const b = parseInt(color.slice(5, 7), 16)
      return [r, g, b]
    })

    let blendedRgb: number[]

    switch (this.blendConfig.blendMode) {
      case "additive":
        blendedRgb = rgbs.reduce(
          (acc, rgb) => [
            Math.min(255, acc[0] + rgb[0]),
            Math.min(255, acc[1] + rgb[1]),
            Math.min(255, acc[2] + rgb[2]),
          ],
          [0, 0, 0]
        )
        break

      case "average":
        const sum = rgbs.reduce(
          (acc, rgb) => [acc[0] + rgb[0], acc[1] + rgb[1], acc[2] + rgb[2]],
          [0, 0, 0]
        )
        blendedRgb = [sum[0] / rgbs.length, sum[1] / rgbs.length, sum[2] / rgbs.length]
        break

      case "weighted":
        const totalPriority = entries.reduce((sum, e) => sum + e.priority, 0)
        blendedRgb = entries.reduce(
          (acc, e, i) => {
            const weight = e.priority / totalPriority
            const rgb = rgbs[i]
            return [acc[0] + rgb[0] * weight, acc[1] + rgb[1] * weight, acc[2] + rgb[2] * weight]
          },
          [0, 0, 0]
        )
        break

      default:
        blendedRgb = rgbs[0]
    }

    // Convert back to hex
    const r = Math.round(blendedRgb[0]).toString(16).padStart(2, "0")
    const g = Math.round(blendedRgb[1]).toString(16).padStart(2, "0")
    const b = Math.round(blendedRgb[2]).toString(16).padStart(2, "0")

    return `#${r}${g}${b}`
  }

  /**
   * Remove an animation from the queue
   */
  remove(animation: Animation): void {
    this.activeEntries.forEach((entries, key) => {
      const filtered = entries.filter((e) => e.animation.id !== animation.id)
      if (filtered.length === 0) {
        this.activeEntries.delete(key)
      } else {
        this.activeEntries.set(key, filtered)
      }
    })
  }

  /**
   * Clear all entries
   */
  clear(): void {
    this.activeEntries.clear()
  }

  /**
   * Get target+property unique key
   */
  private getTargetPropertyKey(target: Target, property: string): string {
    let targetId = ""

    switch (target.type) {
      case "camera3d":
        targetId = "camera3d"
        break
      case "product3d":
        targetId = `product3d:${target.productId}`
        break
      case "light3d":
        targetId = `light3d:${target.lightId}`
        break
      case "html":
        targetId = `html:${target.selector}`
        break
    }

    return `${targetId}:${property}`
  }

  /**
   * Clean up entries older than threshold
   */
  private cleanupOldEntries(key: string, threshold: number = 100): void {
    const entries = this.activeEntries.get(key)
    if (!entries) return

    const now = performance.now()
    const fresh = entries.filter((e) => now - e.timestamp < threshold)

    if (fresh.length === 0) {
      this.activeEntries.delete(key)
    } else {
      this.activeEntries.set(key, fresh)
    }
  }

  /**
   * Get statistics about current queue state
   */
  getStats(): {
    totalEntries: number
    conflicts: number
    uniqueProperties: number
  } {
    let totalEntries = 0
    let conflicts = 0

    this.activeEntries.forEach((entries) => {
      totalEntries += entries.length
      if (entries.length > 1) {
        conflicts++
      }
    })

    return {
      totalEntries,
      conflicts,
      uniqueProperties: this.activeEntries.size,
    }
  }

  /**
   * Get all conflicting properties
   */
  getConflicts(): string[] {
    const conflicts: string[] = []

    this.activeEntries.forEach((entries, key) => {
      if (entries.length > 1) {
        conflicts.push(key)
      }
    })

    return conflicts
  }
}

// ============================================================================
// Helper Functions
// ============================================================================

/**
 * Create a default priority queue
 */
export function createPriorityQueue(strategy: ConflictStrategy = "highest_priority"): PriorityQueue {
  const queue = new PriorityQueue()
  queue.setStrategy(strategy)
  return queue
}

/**
 * Create a priority queue with blending enabled
 */
export function createBlendingQueue(
  blendMode: "additive" | "average" | "weighted" = "weighted"
): PriorityQueue {
  const queue = new PriorityQueue()
  queue.setStrategy("blend")
  queue.configureBlending({
    enabled: true,
    maxAnimations: 3,
    blendMode,
  })
  return queue
}
