/**
 * Animation Sequence Manager
 *
 * Build complex animation choreography with sequential, parallel,
 * staggered, and chained animations.
 */

import { Animation } from "../types/animation-v2"
import { AnimationPlaybackManager, PlaybackOptions } from "./playback-manager"

// ============================================================================
// Types
// ============================================================================

export type SequenceItemType = "animation" | "delay" | "parallel" | "callback" | "nested"

export interface SequenceItem {
  type: SequenceItemType
  animationId?: string
  delay?: number
  items?: SequenceItem[] // For parallel or nested sequences
  callback?: () => void
  options?: PlaybackOptions
}

export interface Sequence {
  id: string
  name: string
  items: SequenceItem[]
  loop?: boolean
  loopCount?: number
  onComplete?: () => void
  onStepComplete?: (stepIndex: number) => void
}

export interface SequenceState {
  sequence: Sequence
  currentStep: number
  isPlaying: boolean
  isPaused: boolean
  currentLoop: number
  startTime: number
}

// ============================================================================
// Sequence Manager
// ============================================================================

export class SequenceManager {
  private sequences: Map<string, Sequence> = new Map()
  private activeSequences: Map<string, SequenceState> = new Map()
  private playbackManager: AnimationPlaybackManager
  private animations: Animation[]

  constructor(playbackManager: AnimationPlaybackManager, animations: Animation[]) {
    this.playbackManager = playbackManager
    this.animations = animations
  }

  // ==========================================================================
  // Sequence Creation
  // ==========================================================================

  /**
   * Create a new sequence
   */
  createSequence(sequence: Sequence): void {
    this.sequences.set(sequence.id, sequence)
    console.log(`[SequenceManager] Created sequence: ${sequence.name}`)
  }

  /**
   * Delete a sequence
   */
  deleteSequence(sequenceId: string): void {
    this.sequences.delete(sequenceId)
    this.activeSequences.delete(sequenceId)
  }

  /**
   * Get a sequence by ID
   */
  getSequence(sequenceId: string): Sequence | undefined {
    return this.sequences.get(sequenceId)
  }

  /**
   * Get all sequences
   */
  getAllSequences(): Sequence[] {
    return Array.from(this.sequences.values())
  }

  // ==========================================================================
  // Sequence Playback
  // ==========================================================================

  /**
   * Play a sequence
   */
  async playSequence(sequenceId: string): Promise<void> {
    const sequence = this.sequences.get(sequenceId)
    if (!sequence) {
      console.error(`[SequenceManager] Sequence not found: ${sequenceId}`)
      return
    }

    const state: SequenceState = {
      sequence,
      currentStep: 0,
      isPlaying: true,
      isPaused: false,
      currentLoop: 0,
      startTime: performance.now(),
    }

    this.activeSequences.set(sequenceId, state)

    console.log(`[SequenceManager] Playing sequence: ${sequence.name}`)

    await this.executeSequence(state)
  }

  /**
   * Execute a sequence (recursive for nested sequences)
   */
  private async executeSequence(state: SequenceState): Promise<void> {
    const { sequence } = state

    while (state.currentStep < sequence.items.length && state.isPlaying && !state.isPaused) {
      const item = sequence.items[state.currentStep]

      await this.executeSequenceItem(item)

      if (sequence.onStepComplete) {
        sequence.onStepComplete(state.currentStep)
      }

      state.currentStep++
    }

    // Check if we should loop
    if (state.isPlaying && sequence.loop) {
      state.currentLoop++

      if (!sequence.loopCount || state.currentLoop < sequence.loopCount) {
        state.currentStep = 0
        console.log(`[SequenceManager] Looping sequence: ${sequence.name} (loop ${state.currentLoop})`)
        await this.executeSequence(state)
        return
      }
    }

    // Sequence complete
    if (state.isPlaying) {
      console.log(`[SequenceManager] Sequence complete: ${sequence.name}`)

      if (sequence.onComplete) {
        sequence.onComplete()
      }

      this.activeSequences.delete(sequence.id)
    }
  }

  /**
   * Execute a single sequence item
   */
  private async executeSequenceItem(item: SequenceItem): Promise<void> {
    switch (item.type) {
      case "animation":
        await this.executeAnimation(item)
        break

      case "delay":
        await this.executeDelay(item)
        break

      case "parallel":
        await this.executeParallel(item)
        break

      case "callback":
        await this.executeCallback(item)
        break

      case "nested":
        await this.executeNested(item)
        break
    }
  }

  /**
   * Execute an animation item
   */
  private executeAnimation(item: SequenceItem): Promise<void> {
    return new Promise((resolve) => {
      if (!item.animationId) {
        resolve()
        return
      }

      const animation = this.animations.find((a) => a.id === item.animationId)
      if (!animation) {
        console.warn(`[SequenceManager] Animation not found: ${item.animationId}`)
        resolve()
        return
      }

      const options: PlaybackOptions = {
        ...item.options,
        onComplete: () => {
          if (item.options?.onComplete) {
            item.options.onComplete(item.animationId!)
          }
          resolve()
        },
      }

      this.playbackManager.play(animation, options)
    })
  }

  /**
   * Execute a delay item
   */
  private executeDelay(item: SequenceItem): Promise<void> {
    return new Promise((resolve) => {
      setTimeout(resolve, item.delay || 0)
    })
  }

  /**
   * Execute parallel animations
   */
  private executeParallel(item: SequenceItem): Promise<void> {
    if (!item.items || item.items.length === 0) {
      return Promise.resolve()
    }

    const promises = item.items.map((subItem) => this.executeSequenceItem(subItem))

    return Promise.all(promises).then(() => {})
  }

  /**
   * Execute a callback item
   */
  private executeCallback(item: SequenceItem): Promise<void> {
    return new Promise((resolve) => {
      if (item.callback) {
        item.callback()
      }
      resolve()
    })
  }

  /**
   * Execute a nested sequence
   */
  private executeNested(item: SequenceItem): Promise<void> {
    if (!item.items || item.items.length === 0) {
      return Promise.resolve()
    }

    const nestedSequence: Sequence = {
      id: `nested-${Date.now()}`,
      name: "Nested Sequence",
      items: item.items,
    }

    const state: SequenceState = {
      sequence: nestedSequence,
      currentStep: 0,
      isPlaying: true,
      isPaused: false,
      currentLoop: 0,
      startTime: performance.now(),
    }

    return this.executeSequence(state)
  }

  /**
   * Pause a sequence
   */
  pauseSequence(sequenceId: string): void {
    const state = this.activeSequences.get(sequenceId)
    if (state) {
      state.isPaused = true
      console.log(`[SequenceManager] Paused sequence: ${state.sequence.name}`)
    }
  }

  /**
   * Resume a paused sequence
   */
  resumeSequence(sequenceId: string): void {
    const state = this.activeSequences.get(sequenceId)
    if (state && state.isPaused) {
      state.isPaused = false
      console.log(`[SequenceManager] Resumed sequence: ${state.sequence.name}`)
      this.executeSequence(state)
    }
  }

  /**
   * Stop a sequence
   */
  stopSequence(sequenceId: string): void {
    const state = this.activeSequences.get(sequenceId)
    if (state) {
      state.isPlaying = false
      this.activeSequences.delete(sequenceId)
      console.log(`[SequenceManager] Stopped sequence: ${state.sequence.name}`)
    }
  }

  /**
   * Stop all sequences
   */
  stopAllSequences(): void {
    this.activeSequences.forEach((_, id) => this.stopSequence(id))
  }

  /**
   * Check if a sequence is playing
   */
  isSequencePlaying(sequenceId: string): boolean {
    const state = this.activeSequences.get(sequenceId)
    return state ? state.isPlaying && !state.isPaused : false
  }

  /**
   * Get sequence progress (0-1)
   */
  getSequenceProgress(sequenceId: string): number {
    const state = this.activeSequences.get(sequenceId)
    if (!state) return 0

    return state.currentStep / state.sequence.items.length
  }

  // ==========================================================================
  // Sequence Builders (Helper Methods)
  // ==========================================================================

  /**
   * Build a sequential sequence (one after another)
   */
  static buildSequential(animationIds: string[], delayBetween: number = 0): SequenceItem[] {
    const items: SequenceItem[] = []

    animationIds.forEach((id, index) => {
      items.push({
        type: "animation",
        animationId: id,
      })

      // Add delay between animations (except after last)
      if (index < animationIds.length - 1 && delayBetween > 0) {
        items.push({
          type: "delay",
          delay: delayBetween,
        })
      }
    })

    return items
  }

  /**
   * Build a parallel sequence (all at once)
   */
  static buildParallel(animationIds: string[]): SequenceItem[] {
    return [
      {
        type: "parallel",
        items: animationIds.map((id) => ({
          type: "animation" as SequenceItemType,
          animationId: id,
        })),
      },
    ]
  }

  /**
   * Build a staggered sequence (incremental delays)
   */
  static buildStaggered(animationIds: string[], staggerDelay: number = 100): SequenceItem[] {
    return [
      {
        type: "parallel",
        items: animationIds.map((id, index) => ({
          type: "nested" as SequenceItemType,
          items: [
            {
              type: "delay" as SequenceItemType,
              delay: index * staggerDelay,
            },
            {
              type: "animation" as SequenceItemType,
              animationId: id,
            },
          ],
        })),
      },
    ]
  }

  /**
   * Build a waterfall sequence (each starts when previous ends)
   */
  static buildWaterfall(animationIds: string[], overlap: number = 0): SequenceItem[] {
    const items: SequenceItem[] = []
    let cumulativeDelay = 0

    animationIds.forEach((id, index) => {
      if (index === 0) {
        // First animation starts immediately
        items.push({
          type: "animation",
          animationId: id,
        })
      } else {
        // Subsequent animations start with overlap
        items.push({
          type: "parallel",
          items: [
            {
              type: "nested",
              items: [
                {
                  type: "delay",
                  delay: cumulativeDelay - overlap,
                },
                {
                  type: "animation",
                  animationId: id,
                },
              ],
            },
          ],
        })
      }

      // Estimate animation duration for next delay
      cumulativeDelay += 1000 // Default 1s, should be calculated from animation
    })

    return items
  }

  /**
   * Build a ping-pong sequence (forward then reverse)
   */
  static buildPingPong(animationIds: string[], delayBetween: number = 0): SequenceItem[] {
    const forward = SequenceManager.buildSequential(animationIds, delayBetween)
    const reverse = SequenceManager.buildSequential([...animationIds].reverse(), delayBetween)

    return [...forward, ...reverse]
  }

  /**
   * Build a chain sequence (animations trigger each other)
   */
  static buildChain(
    pairs: Array<{ trigger: string; target: string; delay?: number }>
  ): SequenceItem[] {
    const items: SequenceItem[] = []

    pairs.forEach((pair, index) => {
      if (index === 0) {
        // First trigger starts immediately
        items.push({
          type: "animation",
          animationId: pair.trigger,
        })
      }

      // Add delay if specified
      if (pair.delay) {
        items.push({
          type: "delay",
          delay: pair.delay,
        })
      }

      // Add target animation
      items.push({
        type: "animation",
        animationId: pair.target,
      })
    })

    return items
  }

  // ==========================================================================
  // Statistics
  // ==========================================================================

  /**
   * Get statistics about active sequences
   */
  getStats(): {
    totalSequences: number
    activeSequences: number
    completedItems: number
    totalItems: number
  } {
    let completedItems = 0
    let totalItems = 0

    this.activeSequences.forEach((state) => {
      completedItems += state.currentStep
      totalItems += state.sequence.items.length
    })

    return {
      totalSequences: this.sequences.size,
      activeSequences: this.activeSequences.size,
      completedItems,
      totalItems,
    }
  }

  /**
   * Cleanup
   */
  dispose(): void {
    this.stopAllSequences()
    this.sequences.clear()
    this.activeSequences.clear()
  }
}

// ============================================================================
// Helper Functions
// ============================================================================

/**
 * Create a simple sequential sequence
 */
export function createSequentialSequence(
  id: string,
  name: string,
  animationIds: string[],
  delayBetween: number = 500
): Sequence {
  return {
    id,
    name,
    items: SequenceManager.buildSequential(animationIds, delayBetween),
  }
}

/**
 * Create a parallel sequence
 */
export function createParallelSequence(
  id: string,
  name: string,
  animationIds: string[]
): Sequence {
  return {
    id,
    name,
    items: SequenceManager.buildParallel(animationIds),
  }
}

/**
 * Create a staggered sequence
 */
export function createStaggeredSequence(
  id: string,
  name: string,
  animationIds: string[],
  staggerDelay: number = 100
): Sequence {
  return {
    id,
    name,
    items: SequenceManager.buildStaggered(animationIds, staggerDelay),
  }
}

/**
 * Create a looping sequence
 */
export function createLoopingSequence(
  id: string,
  name: string,
  animationIds: string[],
  loopCount?: number
): Sequence {
  return {
    id,
    name,
    items: SequenceManager.buildSequential(animationIds),
    loop: true,
    loopCount,
  }
}
