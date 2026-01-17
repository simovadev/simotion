/**
 * Camera Path System
 *
 * Advanced camera animation system with Bezier curve paths,
 * auto-orientation, and cinematic controls.
 */

import * as THREE from "three"

// ============================================================================
// Types
// ============================================================================

export interface PathPoint {
  position: THREE.Vector3
  handleIn?: THREE.Vector3 // Bezier control point (before)
  handleOut?: THREE.Vector3 // Bezier control point (after)
  lookAt?: THREE.Vector3
  fov?: number
  roll?: number // Camera roll in degrees
  speed?: number // Speed multiplier at this point (0-2)
}

export interface CameraPath {
  id: string
  name: string
  points: PathPoint[]
  closed: boolean // Whether path forms a loop
  tension: number // Curve tension (0-1)
  duration: number // Total duration in milliseconds
  easing: string
}

export interface CameraPathState {
  path: CameraPath
  currentProgress: number // 0-1
  isPlaying: boolean
  isPaused: boolean
  startTime: number
  loop: boolean
  loopCount: number
  currentLoop: number
}

export interface CameraState {
  position: THREE.Vector3
  lookAt: THREE.Vector3
  fov: number
  roll: number
  up: THREE.Vector3
}

// ============================================================================
// Camera Path Manager
// ============================================================================

export class CameraPathManager {
  private paths: Map<string, CameraPath> = new Map()
  private activePath: CameraPathState | null = null
  private rafId: number | null = null

  /**
   * Create a new camera path
   */
  createPath(path: CameraPath): void {
    this.paths.set(path.id, path)
    console.log(`[CameraPathManager] Created path: ${path.name}`)
  }

  /**
   * Delete a camera path
   */
  deletePath(pathId: string): void {
    this.paths.delete(pathId)
    if (this.activePath?.path.id === pathId) {
      this.stop()
    }
  }

  /**
   * Get a path by ID
   */
  getPath(pathId: string): CameraPath | undefined {
    return this.paths.get(pathId)
  }

  /**
   * Get all paths
   */
  getAllPaths(): CameraPath[] {
    return Array.from(this.paths.values())
  }

  /**
   * Play a camera path
   */
  play(
    pathId: string,
    onUpdate: (state: CameraState) => void,
    options?: {
      loop?: boolean
      loopCount?: number
      startProgress?: number
    }
  ): void {
    const path = this.paths.get(pathId)
    if (!path) {
      console.error(`[CameraPathManager] Path not found: ${pathId}`)
      return
    }

    // Stop existing playback
    this.stop()

    // Initialize state
    this.activePath = {
      path,
      currentProgress: options?.startProgress || 0,
      isPlaying: true,
      isPaused: false,
      startTime: performance.now() - (options?.startProgress || 0) * path.duration,
      loop: options?.loop || false,
      loopCount: options?.loopCount || Infinity,
      currentLoop: 0,
    }

    // Start animation loop
    const animate = () => {
      if (!this.activePath || !this.activePath.isPlaying) return

      const elapsed = performance.now() - this.activePath.startTime
      let progress = elapsed / this.activePath.path.duration

      // Handle looping
      if (progress >= 1) {
        if (this.activePath.loop) {
          this.activePath.currentLoop++

          if (this.activePath.currentLoop >= this.activePath.loopCount) {
            this.stop()
            return
          }

          this.activePath.startTime = performance.now()
          progress = 0
        } else {
          progress = 1
          this.activePath.isPlaying = false
        }
      }

      this.activePath.currentProgress = progress

      // Get camera state at current progress
      const cameraState = this.getCameraStateAtProgress(this.activePath.path, progress)
      onUpdate(cameraState)

      if (this.activePath.isPlaying) {
        this.rafId = requestAnimationFrame(animate)
      }
    }

    this.rafId = requestAnimationFrame(animate)
  }

  /**
   * Pause the active path
   */
  pause(): void {
    if (this.activePath) {
      this.activePath.isPaused = true
      this.activePath.isPlaying = false

      if (this.rafId !== null) {
        cancelAnimationFrame(this.rafId)
        this.rafId = null
      }
    }
  }

  /**
   * Resume the active path
   */
  resume(): void {
    if (this.activePath && this.activePath.isPaused) {
      this.activePath.isPaused = false
      this.activePath.isPlaying = true
      this.activePath.startTime = performance.now() - this.activePath.currentProgress * this.activePath.path.duration

      this.play(this.activePath.path.id, () => {}, {
        startProgress: this.activePath.currentProgress,
      })
    }
  }

  /**
   * Stop the active path
   */
  stop(): void {
    if (this.rafId !== null) {
      cancelAnimationFrame(this.rafId)
      this.rafId = null
    }
    this.activePath = null
  }

  /**
   * Seek to a specific progress (0-1)
   */
  seek(progress: number, onUpdate: (state: CameraState) => void): void {
    if (!this.activePath) return

    this.activePath.currentProgress = Math.max(0, Math.min(1, progress))
    this.activePath.startTime = performance.now() - this.activePath.currentProgress * this.activePath.path.duration

    const cameraState = this.getCameraStateAtProgress(this.activePath.path, this.activePath.currentProgress)
    onUpdate(cameraState)
  }

  /**
   * Get camera state at specific progress along path
   */
  getCameraStateAtProgress(path: CameraPath, progress: number): CameraState {
    if (path.points.length === 0) {
      return {
        position: new THREE.Vector3(0, 0, 10),
        lookAt: new THREE.Vector3(0, 0, 0),
        fov: 75,
        roll: 0,
        up: new THREE.Vector3(0, 1, 0),
      }
    }

    if (path.points.length === 1) {
      const point = path.points[0]
      return {
        position: point.position.clone(),
        lookAt: point.lookAt?.clone() || new THREE.Vector3(0, 0, 0),
        fov: point.fov || 75,
        roll: point.roll || 0,
        up: new THREE.Vector3(0, 1, 0),
      }
    }

    // Get position on Bezier curve
    const position = this.getPositionOnPath(path, progress)

    // Get look-at target
    const lookAt = this.getLookAtOnPath(path, progress)

    // Get FOV
    const fov = this.getFOVOnPath(path, progress)

    // Get roll
    const roll = this.getRollOnPath(path, progress)

    // Calculate up vector based on roll
    const up = this.calculateUpVector(position, lookAt, roll)

    return { position, lookAt, fov, roll, up }
  }

  /**
   * Get position on path using Bezier curve interpolation
   */
  private getPositionOnPath(path: CameraPath, progress: number): THREE.Vector3 {
    const points = path.points
    const numSegments = path.closed ? points.length : points.length - 1

    // Find which segment we're on
    const segmentProgress = progress * numSegments
    const segmentIndex = Math.floor(segmentProgress)
    const t = segmentProgress - segmentIndex

    // Get segment points
    const p0 = points[segmentIndex % points.length]
    const p1 = points[(segmentIndex + 1) % points.length]

    // Cubic Bezier interpolation
    const handleOut = p0.handleOut || p0.position.clone().add(new THREE.Vector3(1, 0, 0))
    const handleIn = p1.handleIn || p1.position.clone().add(new THREE.Vector3(-1, 0, 0))

    return this.cubicBezier(
      p0.position,
      handleOut,
      handleIn,
      p1.position,
      t
    )
  }

  /**
   * Get look-at target on path
   */
  private getLookAtOnPath(path: CameraPath, progress: number): THREE.Vector3 {
    const points = path.points
    const numSegments = path.closed ? points.length : points.length - 1

    const segmentProgress = progress * numSegments
    const segmentIndex = Math.floor(segmentProgress)
    const t = segmentProgress - segmentIndex

    const p0 = points[segmentIndex % points.length]
    const p1 = points[(segmentIndex + 1) % points.length]

    const lookAt0 = p0.lookAt || new THREE.Vector3(0, 0, 0)
    const lookAt1 = p1.lookAt || new THREE.Vector3(0, 0, 0)

    return new THREE.Vector3().lerpVectors(lookAt0, lookAt1, t)
  }

  /**
   * Get FOV on path
   */
  private getFOVOnPath(path: CameraPath, progress: number): number {
    const points = path.points
    const numSegments = path.closed ? points.length : points.length - 1

    const segmentProgress = progress * numSegments
    const segmentIndex = Math.floor(segmentProgress)
    const t = segmentProgress - segmentIndex

    const p0 = points[segmentIndex % points.length]
    const p1 = points[(segmentIndex + 1) % points.length]

    const fov0 = p0.fov || 75
    const fov1 = p1.fov || 75

    return fov0 + (fov1 - fov0) * t
  }

  /**
   * Get roll on path
   */
  private getRollOnPath(path: CameraPath, progress: number): number {
    const points = path.points
    const numSegments = path.closed ? points.length : points.length - 1

    const segmentProgress = progress * numSegments
    const segmentIndex = Math.floor(segmentProgress)
    const t = segmentProgress - segmentIndex

    const p0 = points[segmentIndex % points.length]
    const p1 = points[(segmentIndex + 1) % points.length]

    const roll0 = p0.roll || 0
    const roll1 = p1.roll || 0

    return roll0 + (roll1 - roll0) * t
  }

  /**
   * Calculate up vector based on roll
   */
  private calculateUpVector(position: THREE.Vector3, lookAt: THREE.Vector3, roll: number): THREE.Vector3 {
    // Default up vector
    const up = new THREE.Vector3(0, 1, 0)

    if (roll === 0) return up

    // Calculate camera's forward direction
    const forward = new THREE.Vector3().subVectors(lookAt, position).normalize()

    // Calculate right vector
    const right = new THREE.Vector3().crossVectors(up, forward).normalize()

    // Rotate up vector around forward axis by roll angle
    const rollRad = (roll * Math.PI) / 180
    const rotatedUp = new THREE.Vector3()
    rotatedUp.copy(up).multiplyScalar(Math.cos(rollRad))
    rotatedUp.addScaledVector(right, Math.sin(rollRad))

    return rotatedUp.normalize()
  }

  /**
   * Cubic Bezier interpolation
   */
  private cubicBezier(
    p0: THREE.Vector3,
    p1: THREE.Vector3,
    p2: THREE.Vector3,
    p3: THREE.Vector3,
    t: number
  ): THREE.Vector3 {
    const t2 = t * t
    const t3 = t2 * t
    const mt = 1 - t
    const mt2 = mt * mt
    const mt3 = mt2 * mt

    const result = new THREE.Vector3()

    result.x = mt3 * p0.x + 3 * mt2 * t * p1.x + 3 * mt * t2 * p2.x + t3 * p3.x
    result.y = mt3 * p0.y + 3 * mt2 * t * p1.y + 3 * mt * t2 * p2.y + t3 * p3.y
    result.z = mt3 * p0.z + 3 * mt2 * t * p1.z + 3 * mt * t2 * p2.z + t3 * p3.z

    return result
  }

  /**
   * Get active path state
   */
  getActivePathState(): CameraPathState | null {
    return this.activePath
  }

  /**
   * Check if a path is playing
   */
  isPlaying(): boolean {
    return this.activePath?.isPlaying || false
  }

  /**
   * Get current progress
   */
  getCurrentProgress(): number {
    return this.activePath?.currentProgress || 0
  }

  /**
   * Generate path preview points
   */
  generatePreviewPoints(path: CameraPath, numPoints: number = 100): THREE.Vector3[] {
    const points: THREE.Vector3[] = []

    for (let i = 0; i < numPoints; i++) {
      const progress = i / (numPoints - 1)
      points.push(this.getPositionOnPath(path, progress))
    }

    return points
  }

  /**
   * Calculate path length (approximate)
   */
  calculatePathLength(path: CameraPath, samples: number = 100): number {
    let length = 0
    let prevPoint = this.getPositionOnPath(path, 0)

    for (let i = 1; i < samples; i++) {
      const progress = i / (samples - 1)
      const currentPoint = this.getPositionOnPath(path, progress)
      length += prevPoint.distanceTo(currentPoint)
      prevPoint = currentPoint
    }

    return length
  }

  /**
   * Dispose the manager
   */
  dispose(): void {
    this.stop()
    this.paths.clear()
  }
}

// ============================================================================
// Helper Functions
// ============================================================================

/**
 * Create a simple camera path
 */
export function createSimplePath(
  id: string,
  name: string,
  positions: THREE.Vector3[],
  duration: number = 5000
): CameraPath {
  const points: PathPoint[] = positions.map((pos) => ({
    position: pos.clone(),
    lookAt: new THREE.Vector3(0, 0, 0),
    fov: 75,
  }))

  return {
    id,
    name,
    points,
    closed: false,
    tension: 0.5,
    duration,
    easing: "linear",
  }
}

/**
 * Create an orbital camera path around a target
 */
export function createOrbitalPath(
  id: string,
  name: string,
  target: THREE.Vector3,
  radius: number,
  height: number,
  numPoints: number = 8,
  duration: number = 10000
): CameraPath {
  const points: PathPoint[] = []

  for (let i = 0; i < numPoints; i++) {
    const angle = (i / numPoints) * Math.PI * 2

    const position = new THREE.Vector3(
      target.x + Math.cos(angle) * radius,
      target.y + height,
      target.z + Math.sin(angle) * radius
    )

    points.push({
      position,
      lookAt: target.clone(),
      fov: 75,
    })
  }

  return {
    id,
    name,
    points,
    closed: true,
    tension: 0.5,
    duration,
    easing: "linear",
  }
}

/**
 * Create a flythrough path
 */
export function createFlythroughPath(
  id: string,
  name: string,
  waypoints: Array<{ position: THREE.Vector3; lookAt: THREE.Vector3; fov?: number }>,
  duration: number = 10000
): CameraPath {
  const points: PathPoint[] = waypoints.map((wp) => ({
    position: wp.position.clone(),
    lookAt: wp.lookAt.clone(),
    fov: wp.fov || 75,
  }))

  return {
    id,
    name,
    points,
    closed: false,
    tension: 0.5,
    duration,
    easing: "easeInOutCubic",
  }
}
