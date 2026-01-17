/**
 * Update Batcher
 *
 * Batches DOM and 3D object updates to minimize reflows and improve performance.
 * Groups similar operations and applies them in a single frame.
 */

import { KeyframeValues } from "../types/animation-v2"

// ============================================================================
// Types
// ============================================================================

export type UpdateType = "dom" | "3d-transform" | "3d-material" | "3d-other"

export interface BatchedUpdate {
  type: UpdateType
  target: any // DOM element, THREE.Object3D, etc.
  targetId: string
  values: KeyframeValues
  priority: number
  timestamp: number
}

export interface BatchStats {
  totalUpdates: number
  batchedUpdates: number
  skippedUpdates: number
  averageBatchSize: number
  updatesByType: Record<UpdateType, number>
}

// ============================================================================
// Update Batcher
// ============================================================================

export class UpdateBatcher {
  private pendingUpdates: Map<string, BatchedUpdate> = new Map()
  private isScheduled: boolean = false
  private rafId: number | null = null

  // Statistics
  private stats = {
    totalUpdates: 0,
    batchedUpdates: 0,
    skippedUpdates: 0,
    batchSizes: [] as number[],
    updatesByType: {
      dom: 0,
      "3d-transform": 0,
      "3d-material": 0,
      "3d-other": 0,
    },
  }

  // Configuration
  private config = {
    maxBatchSize: 100, // Max updates per batch
    batchTimeout: 16, // Max wait time (1 frame at 60fps)
    enableDirtyChecking: true,
    mergeDuplicates: true,
  }

  /**
   * Schedule an update to be batched
   */
  scheduleUpdate(update: BatchedUpdate): void {
    const key = `${update.type}-${update.targetId}`

    // Merge with existing update if enabled
    if (this.config.mergeDuplicates && this.pendingUpdates.has(key)) {
      const existing = this.pendingUpdates.get(key)!

      // Only keep the latest update (higher timestamp)
      if (update.timestamp > existing.timestamp) {
        this.pendingUpdates.set(key, {
          ...existing,
          values: { ...existing.values, ...update.values },
          timestamp: update.timestamp,
        })
        this.stats.skippedUpdates++
      }
    } else {
      this.pendingUpdates.set(key, update)
    }

    this.stats.totalUpdates++
    this.stats.updatesByType[update.type]++

    // Schedule flush if not already scheduled
    if (!this.isScheduled) {
      this.scheduleFlush()
    }
  }

  /**
   * Schedule the batch flush
   */
  private scheduleFlush(): void {
    this.isScheduled = true

    this.rafId = requestAnimationFrame(() => {
      this.flush()
    })
  }

  /**
   * Flush all pending updates
   */
  flush(): void {
    if (this.pendingUpdates.size === 0) {
      this.isScheduled = false
      return
    }

    const updates = Array.from(this.pendingUpdates.values())

    // Sort by priority (higher first) then by timestamp (older first)
    updates.sort((a, b) => {
      if (a.priority !== b.priority) {
        return b.priority - a.priority
      }
      return a.timestamp - b.timestamp
    })

    // Track batch size
    this.stats.batchSizes.push(updates.length)
    this.stats.batchedUpdates += updates.length

    // Group updates by type for efficient processing
    const groupedUpdates = this.groupUpdatesByType(updates)

    // Process each group
    this.processDOMUpdates(groupedUpdates.dom || [])
    this.process3DTransformUpdates(groupedUpdates["3d-transform"] || [])
    this.process3DMaterialUpdates(groupedUpdates["3d-material"] || [])
    this.process3DOtherUpdates(groupedUpdates["3d-other"] || [])

    // Clear pending updates
    this.pendingUpdates.clear()
    this.isScheduled = false
  }

  /**
   * Group updates by type
   */
  private groupUpdatesByType(updates: BatchedUpdate[]): Record<UpdateType, BatchedUpdate[]> {
    const grouped: Record<string, BatchedUpdate[]> = {}

    for (const update of updates) {
      if (!grouped[update.type]) {
        grouped[update.type] = []
      }
      grouped[update.type].push(update)
    }

    return grouped as Record<UpdateType, BatchedUpdate[]>
  }

  /**
   * Process DOM updates in batch
   */
  private processDOMUpdates(updates: BatchedUpdate[]): void {
    if (updates.length === 0) return

    // Batch DOM reads first (to avoid layout thrashing)
    const reads: Array<{ element: HTMLElement; computedStyle?: CSSStyleDeclaration }> = []

    for (const update of updates) {
      const element = update.target as HTMLElement
      if (!element) continue

      if (this.config.enableDirtyChecking) {
        reads.push({
          element,
          computedStyle: window.getComputedStyle(element),
        })
      }
    }

    // Then batch DOM writes
    for (let i = 0; i < updates.length; i++) {
      const update = updates[i]
      const element = update.target as HTMLElement
      if (!element) continue

      const values = update.values as any

      // Apply all CSS changes at once using cssText for better performance
      const cssUpdates: string[] = []

      if (values.opacity !== undefined) {
        cssUpdates.push(`opacity: ${values.opacity}`)
      }

      if (values.positionX !== undefined || values.positionY !== undefined) {
        const x = values.positionX ?? 0
        const y = values.positionY ?? 0
        cssUpdates.push(`transform: translate(${x}px, ${y}px)`)
      }

      if (values.scale !== undefined) {
        if (typeof values.scale === "number") {
          cssUpdates.push(`transform: scale(${values.scale})`)
        } else if (values.scale.x !== undefined) {
          cssUpdates.push(`transform: scale(${values.scale.x}, ${values.scale.y})`)
        }
      }

      if (values.rotation !== undefined) {
        const rotation = typeof values.rotation === "number" ? values.rotation : values.rotation.z
        cssUpdates.push(`transform: rotate(${rotation}deg)`)
      }

      if (values.backgroundColor !== undefined) {
        cssUpdates.push(`background-color: ${values.backgroundColor}`)
      }

      if (values.color !== undefined) {
        cssUpdates.push(`color: ${values.color}`)
      }

      if (values.borderColor !== undefined) {
        cssUpdates.push(`border-color: ${values.borderColor}`)
      }

      // Apply all updates at once
      if (cssUpdates.length > 0) {
        element.style.cssText += cssUpdates.join("; ")
      }
    }
  }

  /**
   * Process 3D transform updates in batch
   */
  private process3DTransformUpdates(updates: BatchedUpdate[]): void {
    if (updates.length === 0) return

    for (const update of updates) {
      const object = update.target // THREE.Object3D
      if (!object) continue

      const values = update.values as any

      if (values.position) {
        object.position.set(values.position.x, values.position.y, values.position.z)
      }

      if (values.rotation) {
        // Convert degrees to radians
        object.rotation.set(
          (values.rotation.x * Math.PI) / 180,
          (values.rotation.y * Math.PI) / 180,
          (values.rotation.z * Math.PI) / 180
        )
      }

      if (values.scale) {
        if (typeof values.scale === "number") {
          object.scale.setScalar(values.scale)
        } else {
          object.scale.set(values.scale.x, values.scale.y, values.scale.z)
        }
      }

      if (values.visible !== undefined) {
        object.visible = values.visible
      }
    }
  }

  /**
   * Process 3D material updates in batch
   */
  private process3DMaterialUpdates(updates: BatchedUpdate[]): void {
    if (updates.length === 0) return

    for (const update of updates) {
      const object = update.target // THREE.Object3D with material
      if (!object || !object.material) continue

      const values = update.values as any
      const material = object.material

      if (values.opacity !== undefined) {
        material.opacity = values.opacity
        material.transparent = values.opacity < 1
      }

      if (values.color !== undefined) {
        material.color.set(values.color)
      }
    }
  }

  /**
   * Process other 3D updates in batch
   */
  private process3DOtherUpdates(updates: BatchedUpdate[]): void {
    if (updates.length === 0) return

    for (const update of updates) {
      const object = update.target
      if (!object) continue

      const values = update.values as any

      // Camera-specific updates
      if (object.isCamera) {
        if (values.fov !== undefined) {
          object.fov = values.fov
          object.updateProjectionMatrix()
        }

        if (values.lookAt) {
          object.lookAt(values.lookAt.x, values.lookAt.y, values.lookAt.z)
        }
      }

      // Light-specific updates
      if (object.isLight) {
        if (values.intensity !== undefined) {
          object.intensity = values.intensity
        }

        if (values.color !== undefined) {
          object.color.set(values.color)
        }
      }
    }
  }

  /**
   * Force immediate flush (for testing or critical updates)
   */
  forceFlush(): void {
    if (this.rafId !== null) {
      cancelAnimationFrame(this.rafId)
      this.rafId = null
    }

    this.flush()
  }

  /**
   * Get batching statistics
   */
  getStats(): BatchStats {
    const avgBatchSize =
      this.stats.batchSizes.length > 0
        ? this.stats.batchSizes.reduce((a, b) => a + b, 0) / this.stats.batchSizes.length
        : 0

    return {
      totalUpdates: this.stats.totalUpdates,
      batchedUpdates: this.stats.batchedUpdates,
      skippedUpdates: this.stats.skippedUpdates,
      averageBatchSize: avgBatchSize,
      updatesByType: { ...this.stats.updatesByType },
    }
  }

  /**
   * Reset statistics
   */
  resetStats(): void {
    this.stats = {
      totalUpdates: 0,
      batchedUpdates: 0,
      skippedUpdates: 0,
      batchSizes: [],
      updatesByType: {
        dom: 0,
        "3d-transform": 0,
        "3d-material": 0,
        "3d-other": 0,
      },
    }
  }

  /**
   * Update configuration
   */
  configure(config: Partial<typeof this.config>): void {
    this.config = { ...this.config, ...config }
  }

  /**
   * Clear all pending updates
   */
  clear(): void {
    if (this.rafId !== null) {
      cancelAnimationFrame(this.rafId)
      this.rafId = null
    }

    this.pendingUpdates.clear()
    this.isScheduled = false
  }

  /**
   * Dispose the batcher
   */
  dispose(): void {
    this.clear()
    this.resetStats()
  }
}
