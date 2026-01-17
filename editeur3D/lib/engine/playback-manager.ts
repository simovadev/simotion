/**
 * Animation Playback Manager
 *
 * Advanced controls for playing, pausing, seeking, and managing
 * multiple animations simultaneously.
 */

import { Animation } from "../types/animation-v2"

// ============================================================================
// Types
// ============================================================================

export type PlaybackState = "playing" | "paused" | "stopped"

export interface PlaybackOptions {
  loop?: boolean
  speed?: number // Playback speed multiplier (0.5 = half speed, 2 = double speed)
  delay?: number // Delay in ms before starting
  startProgress?: number // Start from specific progress (0-1)
  onStart?: (animationId: string) => void
  onComplete?: (animationId: string) => void
  onProgress?: (animationId: string, progress: number) => void
}

interface PlaybackInstance {
  animation: Animation
  state: PlaybackState
  progress: number
  speed: number
  startTime: number
  pauseTime?: number
  loop: boolean
  loopCount: number
  options: PlaybackOptions
}

export interface PlaylistItem {
  animationId: string
  delay: number // Delay before this animation starts (relative to previous)
  options?: PlaybackOptions
}

// ============================================================================
// Animation Playback Manager
// ============================================================================

export class AnimationPlaybackManager {
  private instances: Map<string, PlaybackInstance> = new Map()
  private playlists: Map<string, PlaylistItem[]> = new Map()
  private callbacks: PlaybackCallbacks = {
    onPlay: () => {},
    onUpdate: () => {},
  }

  constructor(callbacks: PlaybackCallbacks) {
    this.callbacks = callbacks
  }

  /**
   * Play an animation
   */
  play(animation: Animation, options: PlaybackOptions = {}): void {
    const delay = options.delay || 0

    if (delay > 0) {
      setTimeout(() => this.startPlayback(animation, options), delay)
    } else {
      this.startPlayback(animation, options)
    }
  }

  /**
   * Start animation playback immediately
   */
  private startPlayback(animation: Animation, options: PlaybackOptions): void {
    const instance: PlaybackInstance = {
      animation,
      state: "playing",
      progress: options.startProgress || 0,
      speed: options.speed || 1,
      startTime: performance.now(),
      loop: options.loop || false,
      loopCount: 0,
      options,
    }

    this.instances.set(animation.id, instance)

    if (options.onStart) {
      options.onStart(animation.id)
    }

    this.callbacks.onPlay(animation, options.loop || false, this.calculateDuration(animation))
  }

  /**
   * Pause an animation
   */
  pause(animationId: string): void {
    const instance = this.instances.get(animationId)
    if (!instance || instance.state !== "playing") return

    instance.state = "paused"
    instance.pauseTime = performance.now()
  }

  /**
   * Resume a paused animation
   */
  resume(animationId: string): void {
    const instance = this.instances.get(animationId)
    if (!instance || instance.state !== "paused") return

    const pauseDuration = performance.now() - (instance.pauseTime || 0)
    instance.startTime += pauseDuration
    instance.state = "playing"
    instance.pauseTime = undefined
  }

  /**
   * Stop an animation
   */
  stop(animationId: string): void {
    const instance = this.instances.get(animationId)
    if (!instance) return

    instance.state = "stopped"
    instance.progress = 0
    this.instances.delete(animationId)
  }

  /**
   * Stop all animations
   */
  stopAll(): void {
    this.instances.forEach((_, id) => this.stop(id))
  }

  /**
   * Restart an animation
   */
  restart(animationId: string): void {
    const instance = this.instances.get(animationId)
    if (!instance) return

    instance.progress = 0
    instance.startTime = performance.now()
    instance.state = "playing"
    instance.loopCount = 0
  }

  /**
   * Seek to specific progress (0-1)
   */
  seek(animationId: string, progress: number): void {
    const instance = this.instances.get(animationId)
    if (!instance) return

    progress = Math.max(0, Math.min(1, progress))
    instance.progress = progress

    const duration = this.calculateDuration(instance.animation)
    instance.startTime = performance.now() - progress * duration
  }

  /**
   * Set playback speed
   */
  setSpeed(animationId: string, speed: number): void {
    const instance = this.instances.get(animationId)
    if (!instance) return

    // Adjust start time to maintain current progress
    const elapsed = performance.now() - instance.startTime
    instance.speed = speed
    instance.startTime = performance.now() - elapsed
  }

  /**
   * Get current playback state
   */
  getState(animationId: string): PlaybackState | null {
    const instance = this.instances.get(animationId)
    return instance ? instance.state : null
  }

  /**
   * Get current progress (0-1)
   */
  getProgress(animationId: string): number | null {
    const instance = this.instances.get(animationId)
    return instance ? instance.progress : null
  }

  /**
   * Check if animation is playing
   */
  isPlaying(animationId: string): boolean {
    const instance = this.instances.get(animationId)
    return instance ? instance.state === "playing" : false
  }

  /**
   * Get all playing animations
   */
  getPlayingAnimations(): Animation[] {
    const playing: Animation[] = []
    this.instances.forEach((instance) => {
      if (instance.state === "playing") {
        playing.push(instance.animation)
      }
    })
    return playing
  }

  /**
   * Update all playing animations
   */
  update(): void {
    const now = performance.now()
    const toRemove: string[] = []

    this.instances.forEach((instance, animId) => {
      if (instance.state !== "playing") return

      const duration = this.calculateDuration(instance.animation)
      const elapsed = (now - instance.startTime) * instance.speed
      let progress = Math.min(elapsed / duration, 1)

      if (progress >= 1) {
        if (instance.loop) {
          // Loop - restart
          instance.startTime = now
          instance.loopCount++
          progress = 0
        } else {
          // Complete - notify and remove
          if (instance.options.onComplete) {
            instance.options.onComplete(animId)
          }
          toRemove.push(animId)
          return
        }
      }

      instance.progress = progress

      // Notify progress callback
      if (instance.options.onProgress) {
        instance.options.onProgress(animId, progress)
      }

      // Update via callback
      this.callbacks.onUpdate(instance.animation, progress)
    })

    // Remove completed animations
    toRemove.forEach((id) => this.instances.delete(id))
  }

  /**
   * Calculate animation duration from keyframes or default
   */
  private calculateDuration(animation: Animation): number {
    if (animation.trigger.type === "timeline") {
      return animation.trigger.duration
    }

    // Default duration based on keyframe count
    return animation.keyframes.length * 250
  }

  // ==========================================================================
  // Playlist Support
  // ==========================================================================

  /**
   * Create a playlist of animations
   */
  createPlaylist(playlistId: string, items: PlaylistItem[]): void {
    this.playlists.set(playlistId, items)
  }

  /**
   * Play a playlist
   */
  playPlaylist(playlistId: string, animations: Animation[]): void {
    const playlist = this.playlists.get(playlistId)
    if (!playlist) {
      console.error(`[PlaybackManager] Playlist not found: ${playlistId}`)
      return
    }

    let cumulativeDelay = 0

    playlist.forEach((item) => {
      cumulativeDelay += item.delay

      const animation = animations.find((a) => a.id === item.animationId)
      if (!animation) {
        console.warn(`[PlaybackManager] Animation not found in playlist: ${item.animationId}`)
        return
      }

      this.play(animation, {
        ...item.options,
        delay: cumulativeDelay,
      })
    })
  }

  /**
   * Stop a playlist
   */
  stopPlaylist(playlistId: string): void {
    const playlist = this.playlists.get(playlistId)
    if (!playlist) return

    playlist.forEach((item) => {
      this.stop(item.animationId)
    })
  }

  /**
   * Delete a playlist
   */
  deletePlaylist(playlistId: string): void {
    this.playlists.delete(playlistId)
  }

  // ==========================================================================
  // Batch Operations
  // ==========================================================================

  /**
   * Play multiple animations simultaneously
   */
  playMultiple(animations: Animation[], options: PlaybackOptions = {}): void {
    animations.forEach((animation) => {
      this.play(animation, options)
    })
  }

  /**
   * Pause all animations
   */
  pauseAll(): void {
    this.instances.forEach((_, id) => this.pause(id))
  }

  /**
   * Resume all paused animations
   */
  resumeAll(): void {
    this.instances.forEach((_, id) => this.resume(id))
  }

  /**
   * Set speed for all playing animations
   */
  setGlobalSpeed(speed: number): void {
    this.instances.forEach((_, id) => this.setSpeed(id, speed))
  }

  // ==========================================================================
  // Statistics
  // ==========================================================================

  /**
   * Get playback statistics
   */
  getStats(): {
    total: number
    playing: number
    paused: number
    stopped: number
  } {
    let playing = 0
    let paused = 0
    let stopped = 0

    this.instances.forEach((instance) => {
      switch (instance.state) {
        case "playing":
          playing++
          break
        case "paused":
          paused++
          break
        case "stopped":
          stopped++
          break
      }
    })

    return {
      total: this.instances.size,
      playing,
      paused,
      stopped,
    }
  }

  /**
   * Cleanup
   */
  dispose(): void {
    this.stopAll()
    this.instances.clear()
    this.playlists.clear()
  }
}

// ============================================================================
// Callbacks
// ============================================================================

export interface PlaybackCallbacks {
  onPlay: (animation: Animation, loop: boolean, duration: number) => void
  onUpdate: (animation: Animation, progress: number) => void
}

// ============================================================================
// Helper Functions
// ============================================================================

/**
 * Create a simple sequential playlist
 */
export function createSequentialPlaylist(animationIds: string[], delayBetween: number = 500): PlaylistItem[] {
  return animationIds.map((id) => ({
    animationId: id,
    delay: delayBetween,
  }))
}

/**
 * Create a staggered playlist (animations start with increasing delay)
 */
export function createStaggeredPlaylist(
  animationIds: string[],
  initialDelay: number = 0,
  staggerDelay: number = 100
): PlaylistItem[] {
  return animationIds.map((id, index) => ({
    animationId: id,
    delay: initialDelay + index * staggerDelay,
  }))
}

/**
 * Create a synchronized playlist (all animations start simultaneously)
 */
export function createSynchronizedPlaylist(animationIds: string[]): PlaylistItem[] {
  return animationIds.map((id, index) => ({
    animationId: id,
    delay: index === 0 ? 0 : 0, // All start at the same time
  }))
}
