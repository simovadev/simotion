/**
 * TimelineTrigger - Manages timeline-based animation triggers
 *
 * Handles auto-play, delayed start, loops, and sequences
 */

import { Animation, TimelineTrigger } from "../../types/animation-v2"

export interface TimelineTriggerConfig {
  animation: Animation
  trigger: TimelineTrigger
  onPlay: (animationId: string, loop: boolean) => void
}

export class TimelineTriggerManager {
  private timeouts: Map<string, NodeJS.Timeout | number> = new Map()

  /**
   * Setup a timeline trigger for an animation
   */
  setup(config: TimelineTriggerConfig): void {
    const { animation, trigger, onPlay } = config

    if (!trigger.autoPlay) {
      // Manual play only
      return
    }

    // Auto-play after startTime delay
    const timeoutId = setTimeout(() => {
      onPlay(animation.id, trigger.loop || false)
      this.timeouts.delete(animation.id)
    }, trigger.startTime)

    this.timeouts.set(animation.id, timeoutId)

    console.log(
      `[TimelineTrigger] Setup auto-play for animation: ${animation.name} (delay: ${trigger.startTime}ms, duration: ${trigger.duration}ms, loop: ${trigger.loop || false})`
    )
  }

  /**
   * Manually play a timeline animation
   */
  play(animationId: string, config: TimelineTriggerConfig): void {
    const { trigger, onPlay } = config
    onPlay(animationId, trigger.loop || false)
  }

  /**
   * Cancel a pending timeline animation
   */
  cancel(animationId: string): void {
    const timeoutId = this.timeouts.get(animationId)
    if (timeoutId) {
      clearTimeout(timeoutId as any)
      this.timeouts.delete(animationId)
    }
  }

  /**
   * Cleanup a specific animation's timeline
   */
  cleanup(animationId: string): void {
    this.cancel(animationId)
  }

  /**
   * Cleanup all timeline triggers
   */
  cleanupAll(): void {
    this.timeouts.forEach((timeoutId) => {
      clearTimeout(timeoutId as any)
    })
    this.timeouts.clear()
  }
}
