"use client"

import { useState, useEffect, useRef, Suspense } from "react"
import { Canvas, useThree, useFrame } from "@react-three/fiber"
import { OrbitControls, PerspectiveCamera, Line } from "@react-three/drei"
import * as THREE from "three"
import { Button } from "@/components/ui/button"
import {
  CameraPathManager,
  CameraPath,
  CameraState,
  createOrbitalPath,
  createFlythroughPath,
  PathPoint
} from "@/lib/engine/camera-path"

// Camera controller that follows the path
function PathCamera({ pathManager, isPlaying }: { pathManager: CameraPathManager, isPlaying: boolean }) {
  const { camera } = useThree()
  const cameraRef = useRef(camera)

  useFrame(() => {
    if (!isPlaying) return

    const state = pathManager.getActivePathState()
    if (!state) return

    const cameraState = pathManager.getCameraStateAtProgress(state.path, state.currentProgress)

    // Update camera position and orientation
    cameraRef.current.position.copy(cameraState.position)
    cameraRef.current.lookAt(cameraState.lookAt)
    cameraRef.current.up.copy(cameraState.up)

    if (cameraRef.current instanceof THREE.PerspectiveCamera) {
      cameraRef.current.fov = cameraState.fov
      cameraRef.current.updateProjectionMatrix()
    }
  })

  return null
}

// Path visualization
function PathVisualizer({ path }: { path: CameraPath }) {
  const pathManager = new CameraPathManager()
  const points = pathManager.generatePreviewPoints(path, 100)

  return (
    <>
      {/* Path line */}
      <Line
        points={points}
        color="#3b82f6"
        lineWidth={3}
      />

      {/* Control points */}
      {path.points.map((point, i) => (
        <group key={i}>
          {/* Position marker */}
          <mesh position={point.position}>
            <sphereGeometry args={[0.3, 16, 16]} />
            <meshStandardMaterial color="#3b82f6" />
          </mesh>

          {/* Look-at target */}
          {point.lookAt && (
            <>
              <mesh position={point.lookAt}>
                <sphereGeometry args={[0.15, 8, 8]} />
                <meshStandardMaterial color="#ef4444" />
              </mesh>
              <Line
                points={[point.position, point.lookAt]}
                color="#ef4444"
                lineWidth={1}
                dashed
                dashScale={50}
                dashSize={0.5}
                gapSize={0.5}
              />
            </>
          )}

          {/* Point label */}
          <mesh position={point.position.clone().add(new THREE.Vector3(0, 0.5, 0))}>
            <sprite>
              <spriteMaterial color="#ffffff" />
            </sprite>
          </mesh>
        </group>
      ))}
    </>
  )
}

// 3D Scene content
function SceneContent({ showPath, currentPath }: { showPath: boolean, currentPath: CameraPath | null }) {
  return (
    <>
      {/* Lighting */}
      <ambientLight intensity={0.5} />
      <directionalLight position={[10, 10, 5]} intensity={1} />
      <pointLight position={[-10, -10, -5]} intensity={0.5} />

      {/* Ground plane */}
      <mesh rotation={[-Math.PI / 2, 0, 0]} position={[0, -2, 0]} receiveShadow>
        <planeGeometry args={[50, 50]} />
        <meshStandardMaterial color="#1e293b" />
      </mesh>

      {/* Reference objects */}
      <mesh position={[0, 0, 0]} castShadow>
        <boxGeometry args={[2, 2, 2]} />
        <meshStandardMaterial color="#3b82f6" />
      </mesh>

      <mesh position={[5, 0, 5]} castShadow>
        <sphereGeometry args={[1, 32, 32]} />
        <meshStandardMaterial color="#ef4444" />
      </mesh>

      <mesh position={[-5, 0, 5]} castShadow>
        <coneGeometry args={[1, 2, 32]} />
        <meshStandardMaterial color="#10b981" />
      </mesh>

      <mesh position={[0, 0, -5]} castShadow>
        <torusGeometry args={[1, 0.4, 16, 100]} />
        <meshStandardMaterial color="#f59e0b" />
      </mesh>

      {/* Path visualization */}
      {showPath && currentPath && (
        <PathVisualizer path={currentPath} />
      )}
    </>
  )
}

export default function CameraPathsPage() {
  const [pathManager] = useState(() => new CameraPathManager())
  const [currentPathId, setCurrentPathId] = useState<string>("orbital")
  const [isPlaying, setIsPlaying] = useState(false)
  const [showPath, setShowPath] = useState(true)
  const [progress, setProgress] = useState(0)
  const [currentPath, setCurrentPath] = useState<CameraPath | null>(null)
  const cameraRef = useRef<THREE.Camera | null>(null)

  // Initialize paths
  useEffect(() => {
    // Orbital path
    const orbitalPath = createOrbitalPath(
      "orbital",
      "Orbital Path",
      new THREE.Vector3(0, 0, 0),
      10,
      5,
      12,
      10000
    )
    pathManager.createPath(orbitalPath)

    // Flythrough path
    const flythroughPath = createFlythroughPath(
      "flythrough",
      "Flythrough",
      [
        { position: new THREE.Vector3(-10, 5, -10), lookAt: new THREE.Vector3(0, 0, 0) },
        { position: new THREE.Vector3(-5, 3, 0), lookAt: new THREE.Vector3(0, 0, 0) },
        { position: new THREE.Vector3(0, 2, 5), lookAt: new THREE.Vector3(5, 0, 5), fov: 45 },
        { position: new THREE.Vector3(5, 4, 5), lookAt: new THREE.Vector3(-5, 0, 5) },
        { position: new THREE.Vector3(10, 6, 0), lookAt: new THREE.Vector3(0, 0, 0), fov: 90 },
      ],
      15000
    )
    pathManager.createPath(flythroughPath)

    // Cinematic path
    const cinematicPoints: PathPoint[] = [
      { position: new THREE.Vector3(0, 10, 15), lookAt: new THREE.Vector3(0, 0, 0), fov: 60 },
      { position: new THREE.Vector3(8, 8, 8), lookAt: new THREE.Vector3(5, 0, 5), fov: 45 },
      { position: new THREE.Vector3(12, 3, 0), lookAt: new THREE.Vector3(0, 0, -5), fov: 75 },
      { position: new THREE.Vector3(8, 2, -8), lookAt: new THREE.Vector3(-5, 0, 5), fov: 60 },
      { position: new THREE.Vector3(0, 5, -12), lookAt: new THREE.Vector3(0, 0, 0), fov: 50 },
      { position: new THREE.Vector3(-8, 7, -8), lookAt: new THREE.Vector3(0, 0, 0), fov: 70 },
      { position: new THREE.Vector3(-12, 4, 0), lookAt: new THREE.Vector3(5, 0, 5), fov: 55 },
      { position: new THREE.Vector3(-8, 6, 8), lookAt: new THREE.Vector3(0, 0, 0), fov: 65 },
    ]

    pathManager.createPath({
      id: "cinematic",
      name: "Cinematic",
      points: cinematicPoints,
      closed: true,
      tension: 0.6,
      duration: 20000,
      easing: "easeInOutCubic"
    })

    setCurrentPath(orbitalPath)
  }, [pathManager])

  // Update progress
  useEffect(() => {
    if (!isPlaying) return

    const interval = setInterval(() => {
      const currentProgress = pathManager.getCurrentProgress()
      setProgress(currentProgress)
    }, 16)

    return () => clearInterval(interval)
  }, [isPlaying, pathManager])

  const handlePlay = () => {
    if (!cameraRef.current) return

    const path = pathManager.getPath(currentPathId)
    if (!path) return

    setIsPlaying(true)

    pathManager.play(
      currentPathId,
      (state: CameraState) => {
        if (cameraRef.current) {
          cameraRef.current.position.copy(state.position)
          cameraRef.current.lookAt(state.lookAt)
          cameraRef.current.up.copy(state.up)

          if (cameraRef.current instanceof THREE.PerspectiveCamera) {
            cameraRef.current.fov = state.fov
            cameraRef.current.updateProjectionMatrix()
          }
        }
      },
      { loop: true }
    )
  }

  const handleStop = () => {
    pathManager.stop()
    setIsPlaying(false)
    setProgress(0)
  }

  const handlePathChange = (pathId: string) => {
    handleStop()
    setCurrentPathId(pathId)
    const path = pathManager.getPath(pathId)
    setCurrentPath(path || null)
  }

  return (
    <div className="h-screen flex flex-col bg-slate-900 text-white">
      {/* Header */}
      <div className="flex items-center justify-between p-4 border-b border-slate-700 bg-gradient-to-r from-slate-900 to-slate-800">
        <div>
          <h1 className="text-2xl font-bold bg-gradient-to-r from-blue-400 to-purple-400 bg-clip-text text-transparent">
            Week 3 Day 2: Camera Path Editor
          </h1>
          <p className="text-sm text-gray-400">
            Cinematic camera animations with Bezier curves and advanced controls
          </p>
        </div>
      </div>

      <div className="flex-1 flex overflow-hidden">
        {/* 3D Viewport */}
        <div className="flex-1 relative">
          <Canvas shadows camera={{ position: [15, 10, 15], fov: 75 }}>
            <Suspense fallback={null}>
              <SceneContent showPath={showPath} currentPath={currentPath} />
              {isPlaying && <PathCamera pathManager={pathManager} isPlaying={isPlaying} />}
              {!isPlaying && <OrbitControls makeDefault />}
            </Suspense>
          </Canvas>

          {/* Overlay controls */}
          <div className="absolute top-4 left-4 bg-slate-900/90 backdrop-blur-sm rounded-lg p-4 border border-slate-700">
            <div className="space-y-3">
              <div>
                <label className="text-xs text-gray-400 block mb-1">Camera Path</label>
                <select
                  value={currentPathId}
                  onChange={(e) => handlePathChange(e.target.value)}
                  disabled={isPlaying}
                  className="w-full px-3 py-2 bg-slate-800 border border-slate-700 rounded text-sm"
                >
                  <option value="orbital">Orbital Path</option>
                  <option value="flythrough">Flythrough</option>
                  <option value="cinematic">Cinematic</option>
                </select>
              </div>

              <div className="flex gap-2">
                {!isPlaying ? (
                  <Button onClick={handlePlay} size="sm" className="flex-1">
                    Play Path
                  </Button>
                ) : (
                  <Button onClick={handleStop} size="sm" variant="destructive" className="flex-1">
                    Stop
                  </Button>
                )}
              </div>

              <div>
                <label className="flex items-center gap-2 text-sm cursor-pointer">
                  <input
                    type="checkbox"
                    checked={showPath}
                    onChange={(e) => setShowPath(e.target.checked)}
                    className="w-4 h-4"
                  />
                  Show Path
                </label>
              </div>

              {isPlaying && (
                <div className="mt-2">
                  <div className="text-xs text-gray-400 mb-1">Progress</div>
                  <div className="w-full h-2 bg-slate-700 rounded-full overflow-hidden">
                    <div
                      className="h-full bg-blue-500 transition-all"
                      style={{ width: `${progress * 100}%` }}
                    />
                  </div>
                  <div className="text-xs text-gray-500 mt-1 text-center">
                    {Math.round(progress * 100)}%
                  </div>
                </div>
              )}
            </div>
          </div>
        </div>

        {/* Right Panel - Info */}
        <div className="w-80 border-l border-slate-700 overflow-y-auto p-4 bg-slate-900/50">
          <h3 className="text-lg font-semibold mb-4">Camera Path Features</h3>

          <div className="space-y-4">
            <div className="bg-slate-800/50 rounded-lg p-4 border border-slate-700">
              <h4 className="text-sm font-semibold mb-2 text-blue-400">Bezier Curves</h4>
              <p className="text-xs text-gray-300">
                Smooth camera paths using cubic Bezier interpolation with customizable control points.
              </p>
            </div>

            <div className="bg-slate-800/50 rounded-lg p-4 border border-slate-700">
              <h4 className="text-sm font-semibold mb-2 text-purple-400">Dynamic FOV</h4>
              <p className="text-xs text-gray-300">
                Field of view can change smoothly along the path for cinematic effects like dolly zoom.
              </p>
            </div>

            <div className="bg-slate-800/50 rounded-lg p-4 border border-slate-700">
              <h4 className="text-sm font-semibold mb-2 text-green-400">Look-At Targets</h4>
              <p className="text-xs text-gray-300">
                Define what the camera looks at each control point. Automatically interpolates orientation.
              </p>
            </div>

            <div className="bg-slate-800/50 rounded-lg p-4 border border-slate-700">
              <h4 className="text-sm font-semibold mb-2 text-yellow-400">Camera Roll</h4>
              <p className="text-xs text-gray-300">
                Add roll rotation for dutch angles and dynamic camera movements.
              </p>
            </div>
          </div>

          {currentPath && (
            <div className="mt-6 bg-slate-800/50 rounded-lg p-4 border border-slate-700">
              <h4 className="text-sm font-semibold mb-3">Path Details</h4>
              <div className="space-y-2 text-xs">
                <div className="flex justify-between">
                  <span className="text-gray-400">Name:</span>
                  <span>{currentPath.name}</span>
                </div>
                <div className="flex justify-between">
                  <span className="text-gray-400">Points:</span>
                  <span>{currentPath.points.length}</span>
                </div>
                <div className="flex justify-between">
                  <span className="text-gray-400">Duration:</span>
                  <span>{(currentPath.duration / 1000).toFixed(1)}s</span>
                </div>
                <div className="flex justify-between">
                  <span className="text-gray-400">Closed:</span>
                  <span>{currentPath.closed ? "Yes" : "No"}</span>
                </div>
                <div className="flex justify-between">
                  <span className="text-gray-400">Easing:</span>
                  <span>{currentPath.easing}</span>
                </div>
              </div>
            </div>
          )}

          <div className="mt-6 bg-slate-800/50 rounded-lg p-4 border border-slate-700">
            <h4 className="text-sm font-semibold mb-3">Path Types</h4>
            <div className="space-y-2 text-xs text-gray-300">
              <div>
                <strong className="text-blue-400">Orbital:</strong> Circular path around a target point
              </div>
              <div>
                <strong className="text-purple-400">Flythrough:</strong> Linear path through waypoints
              </div>
              <div>
                <strong className="text-green-400">Cinematic:</strong> Complex path with varying FOV
              </div>
            </div>
          </div>
        </div>
      </div>
    </div>
  )
}
