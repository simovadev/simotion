"use client"

import { useRef, useState, useEffect, useCallback, useMemo } from "react"
import { Canvas, useFrame, useThree, useLoader } from "@react-three/fiber"
import { Environment, ContactShadows, TransformControls, Html, Sparkles, Stars } from "@react-three/drei"
import {
  EffectComposer,
  DepthOfField,
  Bloom,
  Vignette,
  ChromaticAberration,
  Noise,
  ToneMapping,
  GodRays,
  SSAO
} from "@react-three/postprocessing"
import * as THREE from "three"
import { DynamicProductsScene } from "./dynamic-products-scene"
import {
  AnimationEditor,
  defaultConfig,
  migrateHTMLElementToV2,
  type AnimationConfig,
  type CameraKeyframe,
  type LightConfig,
  type LightKeyframe,
  type ScannedElement,
  type HTMLElementConfig,
  type HTMLElementKeyframe,
  type AnimationTriggerMode,
  type HTMLElementAnimation,
} from "./animation-editor"
import {
  useDOMScanner,
  HTMLElementOverlay,
  ContextualMenu,
  HTMLElementRenderer,
  HTMLElementGizmo,
} from "./simotion"

// Interpolate between camera keyframes
function interpolateCameraKeyframes(
  keyframes: CameraKeyframe[],
  scrollProgress: number,
): {
  position: THREE.Vector3
  lookAt: THREE.Vector3
  fov: number
  focusEnabled: boolean
  focusDistance: number
  aperture: number
  maxBlur: number
} {
  if (keyframes.length === 0) {
    return {
      position: new THREE.Vector3(0, 5, 50),
      lookAt: new THREE.Vector3(0, 0, 0),
      fov: 28,
      focusEnabled: false,
      focusDistance: 10,
      aperture: 0.025,
      maxBlur: 0.005,
    }
  }
  if (keyframes.length === 1) {
    const kf = keyframes[0]
    const pos = kf.position || { x: 0, y: 5, z: 50 }
    const look = kf.lookAt || { x: 0, y: 0, z: 0 }
    return {
      position: new THREE.Vector3(pos.x, pos.y, pos.z),
      lookAt: new THREE.Vector3(look.x, look.y, look.z),
      fov: kf.fov,
      focusEnabled: kf.focusEnabled ?? false,
      focusDistance: kf.focusDistance ?? 10,
      aperture: kf.aperture ?? 0.025,
      maxBlur: kf.maxBlur ?? 0.005,
    }
  }

  let prevIndex = 0
  for (let i = 0; i < keyframes.length; i++) {
    if (keyframes[i].progress <= scrollProgress) {
      prevIndex = i
    }
  }

  const nextIndex = Math.min(prevIndex + 1, keyframes.length - 1)
  const prev = keyframes[prevIndex]
  const next = keyframes[nextIndex]

  if (prevIndex === nextIndex) {
    const pos = prev.position || { x: 0, y: 5, z: 50 }
    const look = prev.lookAt || { x: 0, y: 0, z: 0 }
    return {
      position: new THREE.Vector3(pos.x, pos.y, pos.z),
      lookAt: new THREE.Vector3(look.x, look.y, look.z),
      fov: prev.fov,
      focusEnabled: prev.focusEnabled ?? false,
      focusDistance: prev.focusDistance ?? 10,
      aperture: prev.aperture ?? 0.025,
      maxBlur: prev.maxBlur ?? 0.005,
    }
  }

  const t = (scrollProgress - prev.progress) / (next.progress - prev.progress)
  const smoothT = t * t * (3 - 2 * t)

  const prevPos = prev.position || { x: 0, y: 5, z: 50 }
  const nextPos = next.position || { x: 0, y: 5, z: 50 }
  const prevLook = prev.lookAt || { x: 0, y: 0, z: 0 }
  const nextLook = next.lookAt || { x: 0, y: 0, z: 0 }

  // Interpolate focus parameters
  const prevFocusDistance = prev.focusDistance ?? 10
  const nextFocusDistance = next.focusDistance ?? 10
  const prevAperture = prev.aperture ?? 0.025
  const nextAperture = next.aperture ?? 0.025
  const prevMaxBlur = prev.maxBlur ?? 0.005
  const nextMaxBlur = next.maxBlur ?? 0.005

  return {
    position: new THREE.Vector3(
      prevPos.x + (nextPos.x - prevPos.x) * smoothT,
      prevPos.y + (nextPos.y - prevPos.y) * smoothT,
      prevPos.z + (nextPos.z - prevPos.z) * smoothT,
    ),
    lookAt: new THREE.Vector3(
      prevLook.x + (nextLook.x - prevLook.x) * smoothT,
      prevLook.y + (nextLook.y - prevLook.y) * smoothT,
      prevLook.z + (nextLook.z - prevLook.z) * smoothT,
    ),
    fov: prev.fov + (next.fov - prev.fov) * smoothT,
    focusEnabled: next.focusEnabled ?? false, // Use next keyframe's enabled state
    focusDistance: prevFocusDistance + (nextFocusDistance - prevFocusDistance) * smoothT,
    aperture: prevAperture + (nextAperture - prevAperture) * smoothT,
    maxBlur: prevMaxBlur + (nextMaxBlur - prevMaxBlur) * smoothT,
  }
}

function interpolateLightKeyframes(
  keyframes: LightKeyframe[],
  scrollProgress: number,
): {
  position: THREE.Vector3
  rotation: THREE.Vector3
  intensity: number
  color: string
  range: number
  decay: number
  angle: number
  penumbra: number
  castShadow: boolean
} {
  if (keyframes.length === 0) {
    return {
      position: new THREE.Vector3(0, 10, 0),
      rotation: new THREE.Vector3(0, 0, 0),
      intensity: 1,
      color: "#ffffff",
      range: 10,
      decay: 2,
      angle: 60,
      penumbra: 0,
      castShadow: false,
    }
  }
  if (keyframes.length === 1) {
    const pos = keyframes[0].position || { x: 0, y: 10, z: 0 }
    const rot = keyframes[0].rotation || { x: 0, y: 0, z: 0 }
    return {
      position: new THREE.Vector3(pos.x, pos.y, pos.z),
      rotation: new THREE.Vector3(rot.x, rot.y, rot.z),
      intensity: keyframes[0].intensity,
      color: keyframes[0].color,
      range: keyframes[0].range ?? 10,
      decay: keyframes[0].decay ?? 2,
      angle: keyframes[0].angle ?? 60,
      penumbra: keyframes[0].penumbra ?? 0,
      castShadow: keyframes[0].castShadow ?? false,
    }
  }

  let prevIndex = 0
  for (let i = 0; i < keyframes.length; i++) {
    if (keyframes[i].progress <= scrollProgress) {
      prevIndex = i
    }
  }

  const nextIndex = Math.min(prevIndex + 1, keyframes.length - 1)
  const prev = keyframes[prevIndex]
  const next = keyframes[nextIndex]

  if (prevIndex === nextIndex) {
    const pos = prev.position || { x: 0, y: 10, z: 0 }
    const rot = prev.rotation || { x: 0, y: 0, z: 0 }
    return {
      position: new THREE.Vector3(pos.x, pos.y, pos.z),
      rotation: new THREE.Vector3(rot.x, rot.y, rot.z),
      intensity: prev.intensity,
      color: prev.color,
      range: prev.range ?? 10,
      decay: prev.decay ?? 2,
      angle: prev.angle ?? 60,
      penumbra: prev.penumbra ?? 0,
      castShadow: prev.castShadow ?? false,
    }
  }

  const t = (scrollProgress - prev.progress) / (next.progress - prev.progress)
  const smoothT = t * t * (3 - 2 * t)

  const prevPos = prev.position || { x: 0, y: 10, z: 0 }
  const nextPos = next.position || { x: 0, y: 10, z: 0 }
  const prevRot = prev.rotation || { x: 0, y: 0, z: 0 }
  const nextRot = next.rotation || { x: 0, y: 0, z: 0 }

  return {
    position: new THREE.Vector3(
      prevPos.x + (nextPos.x - prevPos.x) * smoothT,
      prevPos.y + (nextPos.y - prevPos.y) * smoothT,
      prevPos.z + (nextPos.z - prevPos.z) * smoothT,
    ),
    rotation: new THREE.Vector3(
      prevRot.x + (nextRot.x - prevRot.x) * smoothT,
      prevRot.y + (nextRot.y - prevRot.y) * smoothT,
      prevRot.z + (nextRot.z - prevRot.z) * smoothT,
    ),
    intensity: prev.intensity + (next.intensity - prev.intensity) * smoothT,
    color: prev.color, // Use prev color (could interpolate colors if needed)
    range: (prev.range ?? 10) + ((next.range ?? 10) - (prev.range ?? 10)) * smoothT,
    decay: (prev.decay ?? 2) + ((next.decay ?? 2) - (prev.decay ?? 2)) * smoothT,
    angle: (prev.angle ?? 60) + ((next.angle ?? 60) - (prev.angle ?? 60)) * smoothT,
    penumbra: (prev.penumbra ?? 0) + ((next.penumbra ?? 0) - (prev.penumbra ?? 0)) * smoothT,
    castShadow: next.castShadow ?? prev.castShadow ?? false,
  }
}

// Contrôles caméra type Unity/Blender pour l'éditeur
function FreeCameraController({
  enabled,
}: {
  enabled: boolean
}) {
  const { camera, gl } = useThree()
  const moveSpeed = useRef(0.5)
  const lookSpeed = useRef(0.002)

  const keys = useRef({
    forward: false,
    backward: false,
    left: false,
    right: false,
    up: false,
    down: false,
  })

  const mouse = useRef({
    rightButton: false,
    lastX: 0,
    lastY: 0,
  })

  useEffect(() => {
    if (!enabled) return

    const handleKeyDown = (e: KeyboardEvent) => {
      switch (e.key.toLowerCase()) {
        case 'w':
        case 'arrowup':
          keys.current.forward = true
          break
        case 's':
        case 'arrowdown':
          keys.current.backward = true
          break
        case 'a':
        case 'arrowleft':
          keys.current.left = true
          break
        case 'd':
        case 'arrowright':
          keys.current.right = true
          break
        case 'e':
        case ' ':
          keys.current.up = true
          break
        case 'q':
        case 'shift':
          keys.current.down = true
          break
      }
    }

    const handleKeyUp = (e: KeyboardEvent) => {
      switch (e.key.toLowerCase()) {
        case 'w':
        case 'arrowup':
          keys.current.forward = false
          break
        case 's':
        case 'arrowdown':
          keys.current.backward = false
          break
        case 'a':
        case 'arrowleft':
          keys.current.left = false
          break
        case 'd':
        case 'arrowright':
          keys.current.right = false
          break
        case 'e':
        case ' ':
          keys.current.up = false
          break
        case 'q':
        case 'shift':
          keys.current.down = false
          break
      }
    }

    const handleMouseDown = (e: MouseEvent) => {
      if (e.button === 2) { // Right click
        mouse.current.rightButton = true
        mouse.current.lastX = e.clientX
        mouse.current.lastY = e.clientY
        gl.domElement.style.cursor = 'grabbing'
      }
    }

    const handleMouseUp = (e: MouseEvent) => {
      if (e.button === 2) {
        mouse.current.rightButton = false
        gl.domElement.style.cursor = 'default'
      }
    }

    const handleMouseMove = (e: MouseEvent) => {
      if (!mouse.current.rightButton) return

      const deltaX = e.clientX - mouse.current.lastX
      const deltaY = e.clientY - mouse.current.lastY

      mouse.current.lastX = e.clientX
      mouse.current.lastY = e.clientY

      // Rotation de la caméra (Euler angles)
      const euler = new THREE.Euler(0, 0, 0, 'YXZ')
      euler.setFromQuaternion(camera.quaternion)

      euler.y -= deltaX * lookSpeed.current
      euler.x -= deltaY * lookSpeed.current

      // Limiter la rotation verticale
      euler.x = Math.max(-Math.PI / 2, Math.min(Math.PI / 2, euler.x))

      camera.quaternion.setFromEuler(euler)
    }

    const handleContextMenu = (e: Event) => {
      e.preventDefault()
    }

    const handleWheel = (e: WheelEvent) => {
      e.preventDefault()
      // Adjust move speed with mouse wheel
      // deltaY > 0 = scroll down = slower
      // deltaY < 0 = scroll up = faster
      const delta = e.deltaY * 0.001
      moveSpeed.current = Math.max(0.05, Math.min(5, moveSpeed.current - delta))
      console.log('[FreeCameraController] Move speed:', moveSpeed.current.toFixed(2))
    }

    window.addEventListener('keydown', handleKeyDown)
    window.addEventListener('keyup', handleKeyUp)
    gl.domElement.addEventListener('mousedown', handleMouseDown)
    gl.domElement.addEventListener('mouseup', handleMouseUp)
    gl.domElement.addEventListener('mousemove', handleMouseMove)
    gl.domElement.addEventListener('contextmenu', handleContextMenu)
    gl.domElement.addEventListener('wheel', handleWheel, { passive: false })

    return () => {
      window.removeEventListener('keydown', handleKeyDown)
      window.removeEventListener('keyup', handleKeyUp)
      gl.domElement.removeEventListener('mousedown', handleMouseDown)
      gl.domElement.removeEventListener('mouseup', handleMouseUp)
      gl.domElement.removeEventListener('mousemove', handleMouseMove)
      gl.domElement.removeEventListener('contextmenu', handleContextMenu)
      gl.domElement.removeEventListener('wheel', handleWheel)
    }
  }, [enabled, camera, gl])

  useFrame(() => {
    if (!enabled) return

    const direction = new THREE.Vector3()
    const right = new THREE.Vector3()
    const up = new THREE.Vector3(0, 1, 0)

    camera.getWorldDirection(direction)
    right.crossVectors(direction, up).normalize()

    const movement = new THREE.Vector3()

    if (keys.current.forward) movement.add(direction.multiplyScalar(moveSpeed.current))
    if (keys.current.backward) movement.add(direction.multiplyScalar(-moveSpeed.current))
    if (keys.current.left) movement.add(right.multiplyScalar(-moveSpeed.current))
    if (keys.current.right) movement.add(right.multiplyScalar(moveSpeed.current))
    if (keys.current.up) movement.y += moveSpeed.current
    if (keys.current.down) movement.y -= moveSpeed.current

    camera.position.add(movement)
  })

  return null
}

function CameraController({
  scrollProgress,
  animationConfig,
  freeCameraMode,
  timelineFilter,
}: {
  scrollProgress: number
  animationConfig: AnimationConfig
  freeCameraMode: boolean
  timelineFilter: string
}) {
  const { camera } = useThree()

  const currentPosition = useRef(new THREE.Vector3(0, 8, 55))
  const currentLookAt = useRef(new THREE.Vector3(0, 0, 0))
  const wasFreeCameraMode = useRef(false)

  useFrame(() => {
    // Si on vient de désactiver le mode libre, sauvegarder la position actuelle
    if (wasFreeCameraMode.current && !freeCameraMode) {
      currentPosition.current.copy(camera.position)

      // Calculer le point lookAt basé sur la direction actuelle de la caméra
      const direction = new THREE.Vector3()
      camera.getWorldDirection(direction)
      currentLookAt.current.copy(camera.position).add(direction.multiplyScalar(10))
    }
    wasFreeCameraMode.current = freeCameraMode

    // Ne pas animer la caméra si le mode libre est actif
    if (freeCameraMode) return

    if (!animationConfig.camera?.keyframes || animationConfig.camera.keyframes.length === 0) return

    // Filter keyframes by current timeline mode
    const filteredKeyframes = animationConfig.camera.keyframes.filter(
      kf => kf.trigger === timelineFilter || !kf.trigger // Include legacy keyframes without trigger
    )

    const target = interpolateCameraKeyframes(filteredKeyframes, scrollProgress)
    const damping = animationConfig.camera.damping

    currentPosition.current.lerp(target.position, damping)
    currentLookAt.current.lerp(target.lookAt, damping)

    camera.position.copy(currentPosition.current)
    camera.lookAt(currentLookAt.current)

    if (camera instanceof THREE.PerspectiveCamera) {
      camera.fov = THREE.MathUtils.lerp(camera.fov, target.fov, damping)
      camera.updateProjectionMatrix()
    }

    // TODO: Apply Depth of Field effect based on target.focusEnabled, target.focusDistance, etc.
  })

  return null
}

// Helper component to expose camera ref outside Canvas
function CameraRefExposer({ cameraRef }: { cameraRef?: React.MutableRefObject<THREE.Camera | null> }) {
  const { camera } = useThree()

  useEffect(() => {
    if (cameraRef) {
      cameraRef.current = camera
    }
  }, [camera, cameraRef])

  return null
}

// Système de debug visuel des lumières avec gizmo fonctionnel AMÉLIORÉ
function LightDebugHelper({
  light,
  scrollProgress,
  lightGizmoMode,
  lightGizmoType,
  onLightGizmoChange,
  onLightRotationChange,
}: {
  light: LightConfig
  scrollProgress: number
  lightGizmoMode: string | null
  lightGizmoType: "translate" | "rotate"
  onLightGizmoChange?: (lightId: string, position: { x: number; y: number; z: number }) => void
  onLightRotationChange?: (lightId: string, rotation: { x: number; y: number; z: number }) => void
}) {
  const groupRef = useRef<THREE.Group>(null!)
  const sphereMeshRef = useRef<THREE.Mesh>(null!)
  const coneMeshRef = useRef<THREE.Mesh>(null!)

  // Obtenir la position et les propriétés interpolées (avant les conditions)
  const { position, rotation, color, range, intensity } = light?.keyframes && light.keyframes.length > 0
    ? interpolateLightKeyframes(light.keyframes, scrollProgress)
    : { position: { x: 0, y: 0, z: 0 }, rotation: { x: 0, y: 0, z: 0 }, color: "#ffffff", range: 10, intensity: 1 }

  // Calculer des tailles raisonnables et proportionnelles
  const sphereSize = 0.5
  const coneRadius = Math.max(1, range * 0.15)
  const coneHeight = Math.max(2, range * 0.4)

  // Mettre à jour les géométries en temps réel quand l'intensité change
  useEffect(() => {
    if (sphereMeshRef.current) {
      sphereMeshRef.current.geometry.dispose()
      sphereMeshRef.current.geometry = new THREE.SphereGeometry(sphereSize, 16, 16)
    }
    if (coneMeshRef.current) {
      coneMeshRef.current.geometry.dispose()
      coneMeshRef.current.geometry = new THREE.ConeGeometry(coneRadius, coneHeight, 16)
    }
  }, [sphereSize, coneRadius, coneHeight])

  // Ne pas afficher de helper pour les lumières ambiantes (après les hooks)
  if (light.type === "ambient") return null
  if (!light?.keyframes || light.keyframes.length === 0) return null

  // Vérifier si ce gizmo est actif
  const isActive = lightGizmoMode === light.id

  // Calculer la rotation en radians
  const rotRad = {
    x: THREE.MathUtils.degToRad(rotation.x),
    y: THREE.MathUtils.degToRad(rotation.y),
    z: THREE.MathUtils.degToRad(rotation.z),
  }

  return (
    <>
      <group ref={groupRef} position={[position.x, position.y, position.z]} rotation={[rotRad.x, rotRad.y, rotRad.z]}>
        {/* Sphère centrale simple */}
        <mesh ref={sphereMeshRef}>
          <sphereGeometry args={[sphereSize, 16, 16]} />
          <meshBasicMaterial
            color={isActive ? "#00ff00" : color}
            transparent
            opacity={0.9}
            depthTest={false}
          />
        </mesh>

        {/* DIRECTIONAL LIGHT: Flèche simple et claire */}
        {light.type === "directional" && (
          <>
            {/* Ligne de direction */}
            <mesh rotation={[-Math.PI / 2, 0, 0]}>
              <cylinderGeometry args={[0.1, 0.1, range, 8]} />
              <meshBasicMaterial color={color} transparent opacity={0.8} depthTest={false} />
            </mesh>
            {/* Flèche à la fin */}
            <mesh rotation={[-Math.PI / 2, 0, 0]} position={[0, -range * 0.5, 0]}>
              <coneGeometry args={[0.5, 1.5, 8]} />
              <meshBasicMaterial color={color} transparent opacity={0.9} depthTest={false} />
            </mesh>
          </>
        )}

        {/* POINT LIGHT: Sphère wireframe simple */}
        {light.type === "point" && (
          <mesh>
            <sphereGeometry args={[range * 0.5, 16, 16]} />
            <meshBasicMaterial color={color} wireframe transparent opacity={0.5} depthTest={false} />
          </mesh>
        )}

        {/* SPOT LIGHT: Cône wireframe simple */}
        {light.type === "spot" && (
          <>
            <mesh ref={coneMeshRef} rotation={[-Math.PI / 2, 0, 0]}>
              <coneGeometry args={[coneRadius, coneHeight, 16]} />
              <meshBasicMaterial color={color} wireframe transparent opacity={0.6} depthTest={false} />
            </mesh>
            {/* Ligne centrale pour montrer la direction */}
            <mesh rotation={[-Math.PI / 2, 0, 0]}>
              <cylinderGeometry args={[0.05, 0.05, coneHeight, 8]} />
              <meshBasicMaterial color={color} transparent opacity={0.9} depthTest={false} />
            </mesh>
          </>
        )}

        {/* Label simple et clair */}
        <Html position={[0, sphereSize + 1, 0]} center distanceFactor={10}>
          <div
            style={{
              background: isActive ? "rgba(0, 255, 0, 0.95)" : "rgba(0, 0, 0, 0.85)",
              color: "white",
              padding: "6px 12px",
              borderRadius: "8px",
              fontSize: "12px",
              fontWeight: "bold",
              whiteSpace: "nowrap",
              pointerEvents: "none",
              boxShadow: "0 2px 8px rgba(0, 0, 0, 0.3)",
              border: isActive ? "2px solid #00ff00" : "none",
            }}
          >
            {light.name}
            {isActive && ` - ${lightGizmoType === "translate" ? "Déplacement" : "Rotation"}`}
          </div>
        </Html>
      </group>

      {/* TransformControls SÉPARÉ du groupe pour éviter les conflits */}
      {isActive && groupRef.current && (
        <TransformControls
          object={groupRef.current}
          mode={lightGizmoType}
          size={1.2}
          enabled={isActive}
          onObjectChange={(e) => {
            if (!groupRef.current) return

            if (lightGizmoType === "translate" && onLightGizmoChange) {
              onLightGizmoChange(light.id, {
                x: groupRef.current.position.x,
                y: groupRef.current.position.y,
                z: groupRef.current.position.z,
              })
            } else if (lightGizmoType === "rotate" && onLightRotationChange) {
              onLightRotationChange(light.id, {
                x: THREE.MathUtils.radToDeg(groupRef.current.rotation.x),
                y: THREE.MathUtils.radToDeg(groupRef.current.rotation.y),
                z: THREE.MathUtils.radToDeg(groupRef.current.rotation.z),
              })
            }
          }}
        />
      )}
    </>
  )
}

function FloatingParticles({ count = 80 }: { count?: number }) {
  const mesh = useRef<THREE.InstancedMesh>(null)
  const particles = useRef<{ position: THREE.Vector3; speed: number; offset: number }[]>([])

  useEffect(() => {
    particles.current = Array.from({ length: count }, () => ({
      position: new THREE.Vector3((Math.random() - 0.5) * 100, (Math.random() - 0.5) * 50, (Math.random() - 0.5) * 100),
      speed: 0.002 + Math.random() * 0.005,
      offset: Math.random() * Math.PI * 2,
    }))
  }, [count])

  useFrame((state) => {
    if (!mesh.current) return
    const temp = new THREE.Object3D()

    particles.current.forEach((particle, i) => {
      particle.position.y += Math.sin(state.clock.elapsedTime * 0.5 + particle.offset) * 0.005

      temp.position.copy(particle.position)
      temp.updateMatrix()
      mesh.current!.setMatrixAt(i, temp.matrix)
    })

    mesh.current.instanceMatrix.needsUpdate = true
  })

  return (
    <instancedMesh ref={mesh} args={[undefined, undefined, count]}>
      <sphereGeometry args={[0.05, 8, 8]} />
      <meshStandardMaterial color="#d1d1d6" transparent opacity={0.6} />
    </instancedMesh>
  )
}

function HorizonPlane({ scrollProgress }: { scrollProgress: number }) {
  const opacity = scrollProgress < 0.3 ? 0.8 - scrollProgress * 1.5 : Math.max(0.2, 0.35 - (scrollProgress - 0.3) * 0.3)

  return (
    <mesh rotation={[-Math.PI / 2, 0, 0]} position={[0, -10, 0]}>
      <planeGeometry args={[300, 300]} />
      <meshStandardMaterial color="#f5f5f7" transparent opacity={opacity} metalness={0.05} roughness={0.95} />
    </mesh>
  )
}

interface GrabHelperProps {
  grabMode: "watch" | "iphone" | "macbook" | null
  onPositionChange: (product: "watch" | "iphone" | "macbook", position: { x: number; y: number; z: number }) => void
  animationConfig: AnimationConfig
  scrollProgress: number
}

function GrabHelper({ grabMode, onPositionChange, animationConfig, scrollProgress }: GrabHelperProps) {
  const { camera, gl, raycaster, pointer } = useThree()
  const planeRef = useRef(new THREE.Plane(new THREE.Vector3(0, 0, 1), 0))
  const intersectionPoint = useRef(new THREE.Vector3())
  const isDragging = useRef(false)
  const lastPosition = useRef(new THREE.Vector3())

  useEffect(() => {
    if (!grabMode) return

    const handlePointerDown = (e: PointerEvent) => {
      if (e.button !== 0) return
      isDragging.current = true

      // Update plane to face camera
      const cameraDirection = new THREE.Vector3()
      camera.getWorldDirection(cameraDirection)
      planeRef.current.setFromNormalAndCoplanarPoint(cameraDirection.negate(), new THREE.Vector3(0, 0, 0))

      // Get initial intersection
      raycaster.setFromCamera(pointer, camera)
      raycaster.ray.intersectPlane(planeRef.current, lastPosition.current)
    }

    const handlePointerMove = (e: PointerEvent) => {
      if (!isDragging.current || !grabMode) return

      // Convert pointer to normalized device coordinates
      const rect = gl.domElement.getBoundingClientRect()
      const x = ((e.clientX - rect.left) / rect.width) * 2 - 1
      const y = -((e.clientY - rect.top) / rect.height) * 2 + 1

      raycaster.setFromCamera(new THREE.Vector2(x, y), camera)

      if (raycaster.ray.intersectPlane(planeRef.current, intersectionPoint.current)) {
        const delta = intersectionPoint.current.clone().sub(lastPosition.current)

        // Get current product keyframe at this scroll position
        const product = animationConfig.products[grabMode]
        if (!product?.keyframes || product.keyframes.length === 0) return

        const keyframes = product.keyframes

        // Find current keyframe
        let currentKeyframeIndex = 0
        for (let i = 0; i < keyframes.length; i++) {
          if (keyframes[i].progress <= scrollProgress) {
            currentKeyframeIndex = i
          }
        }

        const currentKeyframe = keyframes[currentKeyframeIndex]
        if (currentKeyframe?.position) {
          const newPosition = {
            x: currentKeyframe.position.x + delta.x,
            y: currentKeyframe.position.y + delta.y,
            z: currentKeyframe.position.z + delta.z,
          }
          onPositionChange(grabMode, newPosition)
        }

        lastPosition.current.copy(intersectionPoint.current)
      }
    }

    const handlePointerUp = () => {
      isDragging.current = false
    }

    gl.domElement.addEventListener("pointerdown", handlePointerDown)
    window.addEventListener("pointermove", handlePointerMove)
    window.addEventListener("pointerup", handlePointerUp)

    return () => {
      gl.domElement.removeEventListener("pointerdown", handlePointerDown)
      window.removeEventListener("pointermove", handlePointerMove)
      window.removeEventListener("pointerup", handlePointerUp)
    }
  }, [grabMode, camera, gl, raycaster, pointer, animationConfig, scrollProgress, onPositionChange])

  return null
}

// Real-time camera keyframe updater
function CameraKeyframeLiveUpdater({
  enabled,
  selectedKeyframeIndex,
  onUpdateKeyframe,
}: {
  enabled: boolean
  selectedKeyframeIndex: number | null
  onUpdateKeyframe: (index: number, position: { x: number; y: number; z: number }, lookAt: { x: number; y: number; z: number }, fov: number) => void
}) {
  const { camera } = useThree()
  const throttleRef = useRef(0)

  useFrame(() => {
    // Only update if free camera mode is enabled AND a keyframe is selected
    if (!enabled || selectedKeyframeIndex === null) return

    // Throttle updates to 10fps to avoid performance issues
    throttleRef.current++
    if (throttleRef.current % 6 !== 0) return

    // Get current camera position
    const position = {
      x: camera.position.x,
      y: camera.position.y,
      z: camera.position.z
    }

    // Calculate lookAt point from camera direction
    const direction = new THREE.Vector3()
    camera.getWorldDirection(direction)
    const lookAtPoint = camera.position.clone().add(direction.multiplyScalar(10))

    const lookAt = {
      x: lookAtPoint.x,
      y: lookAtPoint.y,
      z: lookAtPoint.z
    }

    // Get FOV
    const fov = (camera as THREE.PerspectiveCamera).fov ?? 28

    // Update the keyframe
    onUpdateKeyframe(selectedKeyframeIndex, position, lookAt, fov)
  })

  return null
}

// Skybox custom image component
function SkyboxImage({ imageUrl }: { imageUrl: string }) {
  const { gl } = useThree()
  const texture = useLoader(THREE.TextureLoader, imageUrl)

  // Configure texture for high-quality spherical mapping
  useEffect(() => {
    if (texture) {
      texture.mapping = THREE.EquirectangularReflectionMapping

      // High-quality filtering (no mipmaps for maximum sharpness)
      texture.minFilter = THREE.LinearFilter
      texture.magFilter = THREE.LinearFilter

      // Disable mipmaps generation (prevents quality loss)
      texture.generateMipmaps = false

      // Use maximum anisotropy for sharper details
      texture.anisotropy = gl.capabilities.getMaxAnisotropy()

      // Correct color space for natural colors
      texture.colorSpace = THREE.SRGBColorSpace

      // Force texture update
      texture.needsUpdate = true
    }
  }, [texture, gl])

  return <primitive attach="background" object={texture} />
}

// PART 5: Post-Processing Manager - All visual effects
function PostProcessingManager({
  animationConfig,
}: {
  animationConfig: AnimationConfig
  scrollProgress?: number
  timelineFilter?: string
}) {
  const pp = animationConfig.postProcessing

  // Check if any post-processing effect is enabled
  const hasBloom = pp?.bloom?.enabled
  const hasVignette = pp?.vignette?.enabled
  const hasChromaticAberration = pp?.chromaticAberration?.enabled
  const hasDepthOfField = pp?.depthOfField?.enabled
  const hasNoise = pp?.noise?.enabled
  const hasSSAO = pp?.ssao?.enabled
  const hasGodRays = pp?.godRays?.enabled

  const hasAnyEffect = hasBloom || hasVignette || hasChromaticAberration || hasDepthOfField || hasNoise || hasSSAO || hasGodRays

  if (!hasAnyEffect) return null

  const effects = []

  // Add Bloom
  if (hasBloom && pp.bloom) {
    effects.push(
      <Bloom
        key="bloom"
        intensity={pp.bloom.intensity ?? 1}
        luminanceThreshold={pp.bloom.luminanceThreshold ?? 0.9}
        mipmapBlur
      />
    )
  }

  // Add Vignette
  if (hasVignette && pp.vignette) {
    effects.push(
      <Vignette
        key="vignette"
        darkness={pp.vignette.darkness ?? 0.5}
        offset={pp.vignette.offset ?? 0.5}
      />
    )
  }

  // Add Chromatic Aberration
  if (hasChromaticAberration && pp.chromaticAberration) {
    effects.push(
      <ChromaticAberration
        key="chromatic"
        offset={[pp.chromaticAberration.offset ?? 0.002, pp.chromaticAberration.offset ?? 0.002]}
      />
    )
  }

  // Add Depth of Field
  if (hasDepthOfField && pp.depthOfField) {
    effects.push(
      <DepthOfField
        key="dof"
        focusDistance={pp.depthOfField.focusDistance ?? 10}
        focalLength={0.02}
        bokehScale={pp.depthOfField.bokehScale ?? 2}
      />
    )
  }

  // Add Noise
  if (hasNoise && pp.noise) {
    effects.push(
      <Noise
        key="noise"
        opacity={pp.noise.opacity ?? 0.1}
      />
    )
  }

  // Add SSAO (Screen Space Ambient Occlusion)
  if (hasSSAO && pp.ssao) {
    effects.push(
      <SSAO
        key="ssao"
        radius={pp.ssao.radius ?? 5}
        intensity={pp.ssao.intensity ?? 1}
        samples={pp.ssao.samples ?? 16}
        rings={4}
        distanceThreshold={0.6}
        distanceFalloff={0.1}
        rangeThreshold={0.0005}
        rangeFalloff={0.001}
        luminanceInfluence={0.7}
        bias={0.035}
      />
    )
  }

  // Always add Tone Mapping
  effects.push(
    <ToneMapping
      key="tonemapping"
      exposure={1}
    />
  )

  return (
    <EffectComposer>
      {effects}
    </EffectComposer>
  )
}

// God Rays Effect Component - Renders sun mesh and god rays effect
function GodRaysEffect({
  animationConfig,
}: {
  animationConfig: AnimationConfig
  scrollProgress?: number
  timelineFilter?: string
}) {
  const sunRef = useRef<THREE.Mesh>(null)
  const pp = animationConfig.postProcessing

  if (!pp?.godRays?.enabled) return null

  const sunPosition = pp.godRays.sunPosition ?? { x: 100, y: 50, z: -100 }

  return (
    <>
      {/* Sun mesh - light source for god rays */}
      <mesh
        ref={sunRef}
        position={[sunPosition.x, sunPosition.y, sunPosition.z]}
      >
        <sphereGeometry args={[5, 32, 32]} />
        <meshBasicMaterial color="#ffffff" toneMapped={false} />
      </mesh>

      {/* God Rays post-processing effect */}
      {sunRef.current && (
        <EffectComposer>
          <GodRays
            sun={sunRef.current}
            density={pp.godRays.density ?? 0.96}
            weight={pp.godRays.weight ?? 0.4}
            decay={pp.godRays.decay ?? 0.9}
            samples={pp.godRays.samples ?? 60}
            clampMax={1}
          />
        </EffectComposer>
      )}
    </>
  )
}

// Rain Particle System
function RainParticles({ count = 1000, speed = 1 }: { count?: number; speed?: number }) {
  const particlesRef = useRef<THREE.Points>(null)

  useEffect(() => {
    if (!particlesRef.current) return

    const geometry = new THREE.BufferGeometry()
    const positions = new Float32Array(count * 3)
    const velocities = new Float32Array(count)

    for (let i = 0; i < count; i++) {
      positions[i * 3] = (Math.random() - 0.5) * 100
      positions[i * 3 + 1] = Math.random() * 100
      positions[i * 3 + 2] = (Math.random() - 0.5) * 100
      velocities[i] = Math.random() * 0.5 + 0.5
    }

    geometry.setAttribute('position', new THREE.BufferAttribute(positions, 3))
    geometry.setAttribute('velocity', new THREE.BufferAttribute(velocities, 1))
  }, [count])

  useFrame((state, delta) => {
    if (!particlesRef.current) return

    const positions = particlesRef.current.geometry.attributes.position.array as Float32Array
    const velocities = particlesRef.current.geometry.attributes.velocity?.array as Float32Array

    for (let i = 0; i < count; i++) {
      positions[i * 3 + 1] -= velocities[i] * speed * delta * 30

      if (positions[i * 3 + 1] < -10) {
        positions[i * 3 + 1] = 50
      }
    }

    particlesRef.current.geometry.attributes.position.needsUpdate = true
  })

  return (
    <points ref={particlesRef}>
      <bufferGeometry />
      <pointsMaterial size={0.1} color="#6bb6ff" transparent opacity={0.6} />
    </points>
  )
}

// Snow Particle System
function SnowParticles({ count = 500, speed = 0.5 }: { count?: number; speed?: number }) {
  const particlesRef = useRef<THREE.Points>(null)

  useEffect(() => {
    if (!particlesRef.current) return

    const geometry = new THREE.BufferGeometry()
    const positions = new Float32Array(count * 3)

    for (let i = 0; i < count; i++) {
      positions[i * 3] = (Math.random() - 0.5) * 100
      positions[i * 3 + 1] = Math.random() * 100
      positions[i * 3 + 2] = (Math.random() - 0.5) * 100
    }

    geometry.setAttribute('position', new THREE.BufferAttribute(positions, 3))
  }, [count])

  useFrame((state, delta) => {
    if (!particlesRef.current) return

    const positions = particlesRef.current.geometry.attributes.position.array as Float32Array

    for (let i = 0; i < count; i++) {
      positions[i * 3 + 1] -= speed * delta * 5
      positions[i * 3] += Math.sin(state.clock.elapsedTime + i) * delta * 0.5

      if (positions[i * 3 + 1] < -10) {
        positions[i * 3 + 1] = 50
      }
    }

    particlesRef.current.geometry.attributes.position.needsUpdate = true
  })

  return (
    <points ref={particlesRef}>
      <bufferGeometry />
      <pointsMaterial size={0.5} color="#ffffff" transparent opacity={0.8} />
    </points>
  )
}

// Fireflies Particle System
function FirefliesParticles({ count = 100, color = "#ffff00" }: { count?: number; color?: string }) {
  const particlesRef = useRef<THREE.Points>(null)

  useEffect(() => {
    if (!particlesRef.current) return

    const geometry = new THREE.BufferGeometry()
    const positions = new Float32Array(count * 3)

    for (let i = 0; i < count; i++) {
      positions[i * 3] = (Math.random() - 0.5) * 50
      positions[i * 3 + 1] = Math.random() * 20 + 2
      positions[i * 3 + 2] = (Math.random() - 0.5) * 50
    }

    geometry.setAttribute('position', new THREE.BufferAttribute(positions, 3))
  }, [count])

  useFrame((state) => {
    if (!particlesRef.current) return

    const positions = particlesRef.current.geometry.attributes.position.array as Float32Array
    const material = particlesRef.current.material as THREE.PointsMaterial

    for (let i = 0; i < count; i++) {
      positions[i * 3] += Math.sin(state.clock.elapsedTime * 0.5 + i) * 0.01
      positions[i * 3 + 1] += Math.cos(state.clock.elapsedTime * 0.3 + i) * 0.01
      positions[i * 3 + 2] += Math.sin(state.clock.elapsedTime * 0.4 + i) * 0.01
    }

    // Pulsing glow effect
    material.opacity = 0.5 + Math.sin(state.clock.elapsedTime * 2) * 0.3

    particlesRef.current.geometry.attributes.position.needsUpdate = true
  })

  return (
    <points ref={particlesRef}>
      <bufferGeometry />
      <pointsMaterial size={0.3} color={color} transparent opacity={0.8} />
    </points>
  )
}

// Confetti Particle System
function ConfettiParticles({ count = 200, speed = 1 }: { count?: number; speed?: number }) {
  const particlesRef = useRef<THREE.Points>(null)
  const colors = useMemo(() => ['#ff0000', '#00ff00', '#0000ff', '#ffff00', '#ff00ff', '#00ffff'], [])

  useEffect(() => {
    if (!particlesRef.current) return

    const geometry = new THREE.BufferGeometry()
    const positions = new Float32Array(count * 3)
    const colorsArray = new Float32Array(count * 3)
    const velocities = new Float32Array(count * 3)

    for (let i = 0; i < count; i++) {
      positions[i * 3] = (Math.random() - 0.5) * 50
      positions[i * 3 + 1] = Math.random() * 50 + 20
      positions[i * 3 + 2] = (Math.random() - 0.5) * 50

      velocities[i * 3] = (Math.random() - 0.5) * 2
      velocities[i * 3 + 1] = -Math.random() * 2 - 1
      velocities[i * 3 + 2] = (Math.random() - 0.5) * 2

      const color = new THREE.Color(colors[Math.floor(Math.random() * colors.length)])
      colorsArray[i * 3] = color.r
      colorsArray[i * 3 + 1] = color.g
      colorsArray[i * 3 + 2] = color.b
    }

    geometry.setAttribute('position', new THREE.BufferAttribute(positions, 3))
    geometry.setAttribute('color', new THREE.BufferAttribute(colorsArray, 3))
    geometry.setAttribute('velocity', new THREE.BufferAttribute(velocities, 3))
  }, [count, colors])

  useFrame((state, delta) => {
    if (!particlesRef.current) return

    const positions = particlesRef.current.geometry.attributes.position.array as Float32Array
    const velocities = particlesRef.current.geometry.attributes.velocity?.array as Float32Array

    for (let i = 0; i < count; i++) {
      positions[i * 3] += velocities[i * 3] * speed * delta * 5
      positions[i * 3 + 1] += velocities[i * 3 + 1] * speed * delta * 5
      positions[i * 3 + 2] += velocities[i * 3 + 2] * speed * delta * 5

      if (positions[i * 3 + 1] < -10) {
        positions[i * 3 + 1] = 50
      }
    }

    particlesRef.current.geometry.attributes.position.needsUpdate = true
  })

  return (
    <points ref={particlesRef}>
      <bufferGeometry />
      <pointsMaterial size={1} vertexColors transparent opacity={0.9} />
    </points>
  )
}

// Smoke Particle System
function SmokeParticles({ count = 50, color = "#888888" }: { count?: number; color?: string }) {
  const particlesRef = useRef<THREE.Points>(null)

  useEffect(() => {
    if (!particlesRef.current) return

    const geometry = new THREE.BufferGeometry()
    const positions = new Float32Array(count * 3)
    const scales = new Float32Array(count)

    for (let i = 0; i < count; i++) {
      positions[i * 3] = (Math.random() - 0.5) * 10
      positions[i * 3 + 1] = Math.random() * 5
      positions[i * 3 + 2] = (Math.random() - 0.5) * 10
      scales[i] = Math.random()
    }

    geometry.setAttribute('position', new THREE.BufferAttribute(positions, 3))
    geometry.setAttribute('scale', new THREE.BufferAttribute(scales, 1))
  }, [count])

  useFrame((state, delta) => {
    if (!particlesRef.current) return

    const positions = particlesRef.current.geometry.attributes.position.array as Float32Array
    const scales = particlesRef.current.geometry.attributes.scale?.array as Float32Array

    for (let i = 0; i < count; i++) {
      positions[i * 3 + 1] += delta * 2
      positions[i * 3] += Math.sin(state.clock.elapsedTime + i) * delta * 0.5
      positions[i * 3 + 2] += Math.cos(state.clock.elapsedTime + i) * delta * 0.5
      scales[i] += delta * 0.3

      if (positions[i * 3 + 1] > 30 || scales[i] > 3) {
        positions[i * 3 + 1] = 0
        scales[i] = 0.1
      }
    }

    particlesRef.current.geometry.attributes.position.needsUpdate = true
    if (particlesRef.current.geometry.attributes.scale) {
      particlesRef.current.geometry.attributes.scale.needsUpdate = true
    }
  })

  return (
    <points ref={particlesRef}>
      <bufferGeometry />
      <pointsMaterial size={2} color={color} transparent opacity={0.3} />
    </points>
  )
}

// Bubbles Particle System
function BubblesParticles({ count = 100, speed = 0.5 }: { count?: number; speed?: number }) {
  const particlesRef = useRef<THREE.Points>(null)

  useEffect(() => {
    if (!particlesRef.current) return

    const geometry = new THREE.BufferGeometry()
    const positions = new Float32Array(count * 3)

    for (let i = 0; i < count; i++) {
      positions[i * 3] = (Math.random() - 0.5) * 50
      positions[i * 3 + 1] = Math.random() * 20 - 10
      positions[i * 3 + 2] = (Math.random() - 0.5) * 50
    }

    geometry.setAttribute('position', new THREE.BufferAttribute(positions, 3))
  }, [count])

  useFrame((state, delta) => {
    if (!particlesRef.current) return

    const positions = particlesRef.current.geometry.attributes.position.array as Float32Array

    for (let i = 0; i < count; i++) {
      positions[i * 3 + 1] += speed * delta * 5
      positions[i * 3] += Math.sin(state.clock.elapsedTime * 2 + i) * delta * 0.5
      positions[i * 3 + 2] += Math.cos(state.clock.elapsedTime * 2 + i) * delta * 0.5

      if (positions[i * 3 + 1] > 30) {
        positions[i * 3 + 1] = -10
      }
    }

    particlesRef.current.geometry.attributes.position.needsUpdate = true
  })

  return (
    <points ref={particlesRef}>
      <bufferGeometry />
      <pointsMaterial size={0.8} color="#88ccff" transparent opacity={0.5} />
    </points>
  )
}

// Particle Effects Manager
function ParticleEffects({
  animationConfig,
}: {
  animationConfig: AnimationConfig
  scrollProgress?: number
  timelineFilter?: string
}) {
  const particles = animationConfig.particles

  // Check which particle systems are enabled
  const hasSparkles = particles?.sparkles?.enabled
  const hasStars = particles?.stars?.enabled
  const hasRain = particles?.rain?.enabled
  const hasSnow = particles?.snow?.enabled
  const hasFireflies = particles?.fireflies?.enabled
  const hasConfetti = particles?.confetti?.enabled
  const hasSmoke = particles?.smoke?.enabled
  const hasBubbles = particles?.bubbles?.enabled

  return (
    <>
      {/* Sparkles - Glittering particles */}
      {hasSparkles && particles.sparkles && (
        <Sparkles
          count={particles.sparkles.count ?? 100}
          size={particles.sparkles.size ?? 2}
          speed={particles.sparkles.speed ?? 0.3}
          color={particles.sparkles.color ?? "#ffffff"}
          scale={10}
        />
      )}

      {/* Stars - Starfield */}
      {hasStars && particles.stars && (
        <Stars
          count={particles.stars.count ?? 5000}
          radius={particles.stars.radius ?? 100}
          depth={50}
          factor={4}
          saturation={0}
          fade
        />
      )}

      {/* Rain */}
      {hasRain && particles.rain && (
        <RainParticles
          count={particles.rain.count ?? 1000}
          speed={particles.rain.speed ?? 1}
        />
      )}

      {/* Snow */}
      {hasSnow && particles.snow && (
        <SnowParticles
          count={particles.snow.count ?? 500}
          speed={particles.snow.speed ?? 0.5}
        />
      )}

      {/* Fireflies */}
      {hasFireflies && particles.fireflies && (
        <FirefliesParticles
          count={particles.fireflies.count ?? 100}
          color={particles.fireflies.color ?? "#ffff00"}
        />
      )}

      {/* Confetti */}
      {hasConfetti && particles.confetti && (
        <ConfettiParticles
          count={particles.confetti.count ?? 200}
          speed={particles.confetti.speed ?? 1}
        />
      )}

      {/* Smoke */}
      {hasSmoke && particles.smoke && (
        <SmokeParticles
          count={particles.smoke.count ?? 50}
          color={particles.smoke.color ?? "#888888"}
        />
      )}

      {/* Bubbles */}
      {hasBubbles && particles.bubbles && (
        <BubblesParticles
          count={particles.bubbles.count ?? 100}
          speed={particles.bubbles.speed ?? 0.5}
        />
      )}
    </>
  )
}

function Scene({
  scrollProgress,
  animationConfig,
  grabMode,
  onPositionChange,
  gizmoMode,
  gizmoType,
  onGizmoChange,
  lightGizmoMode,
  lightGizmoType,
  onLightGizmoChange,
  onLightRotationChange,
  freeCameraMode,
  showLightGizmos,
  selectedProductKeyframeIndex,
  selectedCameraKeyframeIndex,
  onUpdateCameraKeyframe,
  cameraRef,
  timelineFilter,
}: {
  scrollProgress: number
  animationConfig: AnimationConfig
  grabMode: string | null
  onPositionChange: (product: string, position: { x: number; y: number; z: number }) => void
  gizmoMode: string | null
  gizmoType: "translate" | "rotate"
  onGizmoChange: (productId: string, type: "position" | "rotation", value: { x: number; y: number; z: number }) => void
  lightGizmoMode: string | null
  lightGizmoType: "translate" | "rotate"
  onLightGizmoChange: (lightId: string, position: { x: number; y: number; z: number }) => void
  onLightRotationChange: (lightId: string, rotation: { x: number; y: number; z: number }) => void
  freeCameraMode: boolean
  showLightGizmos: boolean
  selectedProductKeyframeIndex?: { [productId: string]: number | null }
  selectedCameraKeyframeIndex?: number | null
  onUpdateCameraKeyframe?: (index: number, position: { x: number; y: number; z: number }, lookAt: { x: number; y: number; z: number }, fov: number) => void
  cameraRef?: React.MutableRefObject<THREE.Camera | null>
  timelineFilter: string
}) {
  return (
    <>
      <FreeCameraController enabled={freeCameraMode} />
      <CameraController scrollProgress={scrollProgress} animationConfig={animationConfig} freeCameraMode={freeCameraMode} timelineFilter={timelineFilter} />
      {cameraRef && <CameraRefExposer cameraRef={cameraRef} />}
      {onUpdateCameraKeyframe && (
        <CameraKeyframeLiveUpdater
          enabled={freeCameraMode}
          selectedKeyframeIndex={selectedCameraKeyframeIndex ?? null}
          onUpdateKeyframe={onUpdateCameraKeyframe}
        />
      )}

      {/* Dynamic lights from configuration */}
      {animationConfig.lights.map((light) => {
        if (!light.visible) return null

        const { position, rotation, intensity, color, range, decay, angle, penumbra, castShadow } = interpolateLightKeyframes(
          light.keyframes,
          scrollProgress,
        )

        // Convert rotation to direction vector for directional/spot lights
        const rotationRadians = {
          x: THREE.MathUtils.degToRad(rotation.x),
          y: THREE.MathUtils.degToRad(rotation.y),
          z: THREE.MathUtils.degToRad(rotation.z),
        }

        switch (light.type) {
          case "ambient":
            return <ambientLight key={light.id} intensity={intensity} color={color} />
          case "directional":
            return (
              <directionalLight
                key={light.id}
                position={[position.x, position.y, position.z]}
                intensity={intensity}
                color={color}
                castShadow={castShadow}
                shadow-mapSize-width={2048}
                shadow-mapSize-height={2048}
                shadow-camera-left={-50}
                shadow-camera-right={50}
                shadow-camera-top={50}
                shadow-camera-bottom={-50}
                shadow-camera-near={0.5}
                shadow-camera-far={500}
                shadow-bias={-0.0001}
                target-position={[
                  position.x + Math.sin(rotationRadians.y) * Math.cos(rotationRadians.x),
                  position.y - Math.sin(rotationRadians.x),
                  position.z + Math.cos(rotationRadians.y) * Math.cos(rotationRadians.x),
                ]}
              />
            )
          case "point":
            return (
              <pointLight
                key={light.id}
                position={[position.x, position.y, position.z]}
                intensity={intensity}
                color={color}
                distance={range}
                decay={decay}
              />
            )
          case "spot":
            return (
              <spotLight
                key={light.id}
                position={[position.x, position.y, position.z]}
                intensity={intensity}
                color={color}
                angle={THREE.MathUtils.degToRad(angle)}
                penumbra={penumbra}
                distance={range}
                decay={decay}
                target-position={[
                  position.x + Math.sin(rotationRadians.y) * Math.cos(rotationRadians.x),
                  position.y - Math.sin(rotationRadians.x),
                  position.z + Math.cos(rotationRadians.y) * Math.cos(rotationRadians.x),
                ]}
              />
            )
          default:
            return null
        }
      })}

      {/* Light debug helpers avec gizmo TransformControls */}
      {showLightGizmos && animationConfig.lights.map((light) => (
        <LightDebugHelper
          key={`helper-${light.id}`}
          light={light}
          scrollProgress={scrollProgress}
          lightGizmoMode={lightGizmoMode}
          lightGizmoType={lightGizmoType}
          onLightGizmoChange={onLightGizmoChange}
          onLightRotationChange={onLightRotationChange}
        />
      ))}

      <DynamicProductsScene
        scrollProgress={scrollProgress}
        animationConfig={animationConfig}
        gizmoMode={gizmoMode}
        gizmoType={gizmoType}
        onGizmoChange={onGizmoChange}
        selectedKeyframeIndex={selectedProductKeyframeIndex}
        timelineFilter={timelineFilter}
      />

      {/* Ground plane and shadows - controlled by project settings */}
      {(animationConfig.settings?.showGround ?? false) && (
        <>
          <HorizonPlane scrollProgress={scrollProgress} />
          <ContactShadows position={[0, -10, 0]} opacity={0.3} scale={100} blur={2.5} far={25} color="#000000" />
        </>
      )}

      {/* <FloatingParticles count={50} /> */}

      {/* Skybox custom image or environment lighting */}
      {animationConfig.settings?.skyboxImage ? (
        <SkyboxImage imageUrl={animationConfig.settings.skyboxImage} />
      ) : (animationConfig.settings?.useEnvironmentLighting ?? true) ? (
        <Environment preset="sunset" background={false} />
      ) : null}

      {/* Fallback lights - render if no custom lights are defined */}
      {(animationConfig.lights?.length === 0 || !animationConfig.lights) && (
        <>
          {/* Lumière hémisphérique forte pour simuler le ciel */}
          <hemisphereLight
            args={["#ffffff", "#888888", 3]}
            position={[0, 50, 0]}
          />
          {/* Front key light - main light source */}
          <directionalLight
            position={[0, 10, 10]}
            intensity={6}
            castShadow
            shadow-mapSize-width={2048}
            shadow-mapSize-height={2048}
            shadow-camera-left={-50}
            shadow-camera-right={50}
            shadow-camera-top={50}
            shadow-camera-bottom={-50}
            shadow-bias={-0.0001}
          />
          {/* Back fill lights - reduce harsh shadows */}
          <directionalLight
            position={[-5, 5, -5]}
            intensity={4}
            color="#b3d9ff"
          />
          <directionalLight
            position={[5, 5, -5]}
            intensity={3}
          />
        </>
      )}

    </>
  )
}

export function ScrollExperience() {
  const containerRef = useRef<HTMLDivElement>(null)
  const [scrollProgress, setScrollProgress] = useState(0)
  const [timeProgress, setTimeProgress] = useState(0) // For time-based animations
  const [animationProgress, setAnimationProgress] = useState(0) // Unified progress (scroll or time)
  const [animationConfig, setAnimationConfig] = useState<AnimationConfig>(() => {
    // Ensure all lights have keyframes on initial load
    const config = { ...defaultConfig }
    config.lights = config.lights.map((light) => {
      if (!light.keyframes || light.keyframes.length === 0) {
        return {
          ...light,
          keyframes: [
            {
              id: `lkf-${Date.now()}-${Math.random()}`,
              progress: 0,
              position: { x: 0, y: 10, z: 0 },
              intensity: 1,
              color: "#ffffff",
            },
          ],
        }
      }
      return light
    })

    // Migration: Set inFrontOf3D to false by default for existing HTML elements
    if (config.htmlElements) {
      config.htmlElements = config.htmlElements.map((element) => ({
        ...element,
        inFrontOf3D: element.inFrontOf3D !== undefined ? element.inFrontOf3D : false
      }))
    }

    return config
  })
  const [editorScroll, setEditorScroll] = useState(0)
  const [useEditorScroll, setUseEditorScroll] = useState(false)
  const [grabMode, setGrabMode] = useState<string | null>(null)
  const [gizmoMode, setGizmoMode] = useState<string | null>(null)
  const [gizmoType, setGizmoType] = useState<"translate" | "rotate">("translate")
  const [lightGizmoMode, setLightGizmoMode] = useState<string | null>(null)
  const [lightGizmoType, setLightGizmoType] = useState<"translate" | "rotate">("translate")
  const [freeCameraMode, setFreeCameraMode] = useState(false)
  const [showLightGizmos, setShowLightGizmos] = useState(true)
  const [selectedProductKeyframeIndex, setSelectedProductKeyframeIndex] = useState<{ [productId: string]: number | null }>({})
  const [selectedCameraKeyframeIndex, setSelectedCameraKeyframeIndex] = useState<number | null>(null)

  // Simotion - HTML Element Animation States
  const [simotionEnabled, setSimotionEnabled] = useState(false)
  const [selectedHTMLElement, setSelectedHTMLElement] = useState<ScannedElement | null>(null)
  const [hoveredHTMLElement, setHoveredHTMLElement] = useState<ScannedElement | null>(null)
  const [isGizmoDragging, setIsGizmoDragging] = useState(false)
  const [selectedHTMLKeyframeId, setSelectedHTMLKeyframeId] = useState<{ [elementId: string]: string | null }>({})
  const [timelineFilter, setTimelineFilter] = useState<AnimationTriggerMode>('scroll')
  const [isPlaying, setIsPlaying] = useState(false)
  const pausedTimeRef = useRef<number>(0) // Elapsed time when paused (in seconds)
  const preGizmoDragScrollRef = useRef<number>(0)

  // Preview iframe URL (for external sites)
  const [previewUrl, setPreviewUrl] = useState<string | null>(null)
  const [htmlLoadError, setHtmlLoadError] = useState<string | null>(null)
  const [siteCompatibility, setSiteCompatibility] = useState<{
    mode: 'direct' | 'hybrid' | 'fallback' | 'incompatible'
    cssCount: number
    cached: boolean
    warning?: string
  } | null>(null)
  const iframeRef = useRef<HTMLIFrameElement>(null) // Iframe "derrière" (z-index: 5)
  const iframeFrontRef = useRef<HTMLIFrameElement>(null) // Iframe "devant" (z-index: 15)
  const cameraRef = useRef<THREE.Camera | null>(null) // Reference to THREE.js camera

  // Use DOM scanner when Simotion is enabled
  const { elements: scannedElements, rescan: rescanDOM } = useDOMScanner({
    iframeRef: iframeRef,
    continuous: simotionEnabled,
  })

  // Injected HTML content (fetched via proxy for external sites)
  const [injectedHtml, setInjectedHtml] = useState<string | null>(null)
  const [injectedStyles, setInjectedStyles] = useState<string | null>(null)
  const [injectedStylesheets, setInjectedStylesheets] = useState<string>('') // <link> tags from proxy

  // Load HTML from widget bridge if in embedded mode
  useEffect(() => {
    const checkWidgetBridge = () => {
      if (typeof window !== 'undefined' && (window as any).__widgetBridge) {
        const bridge = (window as any).__widgetBridge
        if (bridge.isEmbedded && bridge.pageHTML) {
          console.log('[ScrollExperience] Loading HTML from widget bridge:', bridge.pageURL)

          // Parse the full HTML document
          const parser = new DOMParser()
          const doc = parser.parseFromString(bridge.pageHTML, 'text/html')

          // Extract styles
          const styles = Array.from(doc.querySelectorAll('style'))
            .map(s => s.textContent)
            .join('\n')

          // Extract link tags (CSS)
          const linkTags = Array.from(doc.querySelectorAll('link[rel="stylesheet"]'))
            .map(link => link.outerHTML)
            .join('\n')

          // Get body HTML
          const bodyHtml = doc.body.innerHTML

          setInjectedHtml(bodyHtml)
          setInjectedStyles(styles)
          setInjectedStylesheets(linkTags)

          console.log('[ScrollExperience] Loaded HTML from widget:', bodyHtml.length, 'chars')
        }
      }
    }

    // Check immediately
    checkWidgetBridge()

    // Check again after a delay (in case bridge loads later)
    const timeout = setTimeout(checkWidgetBridge, 100)

    return () => clearTimeout(timeout)
  }, [])

  // Animation trigger system - Manage different animation modes
  useEffect(() => {
    // Use timelineFilter instead of settings for editor mode
    const triggerMode = timelineFilter
    const duration = animationConfig.settings?.animationDuration || 10 // seconds
    const loop = animationConfig.settings?.animationLoop || false

    if (triggerMode === 'scroll') {
      // Scroll mode: use scroll position
      setAnimationProgress(scrollProgress)
      pausedTimeRef.current = 0 // Reset paused time when switching to scroll
    } else if (triggerMode === 'time' || triggerMode === 'loop') {
      // Time-based mode: animate based on elapsed time

      // Initialize to frame 0 if never started
      if (pausedTimeRef.current === 0 && !isPlaying) {
        setAnimationProgress(0)
        setTimeProgress(0)
      }

      if (!isPlaying) {
        // If not playing, just maintain current position
        // Don't reset - keep the paused frame visible
        return
      }

      // Start from paused time (or 0 if never started)
      const startTime = Date.now() - (pausedTimeRef.current * 1000)
      let animationId: number
      let lastElapsed = pausedTimeRef.current

      const animate = () => {
        const elapsed = (Date.now() - startTime) / 1000 // seconds
        lastElapsed = elapsed
        let progress = Math.min(elapsed / duration, 1)

        if (triggerMode === 'loop' || (triggerMode === 'time' && loop)) {
          // Loop mode: restart when reaching the end
          progress = (elapsed % duration) / duration
        }

        setTimeProgress(progress)
        setAnimationProgress(progress)

        // Continue animation if not at the end or if looping
        if (progress < 1 || triggerMode === 'loop' || loop) {
          animationId = requestAnimationFrame(animate)
        } else {
          // Animation finished, stop playing
          pausedTimeRef.current = lastElapsed
          setIsPlaying(false)
        }
      }

      animationId = requestAnimationFrame(animate)

      return () => {
        if (animationId) {
          cancelAnimationFrame(animationId)
          // Save elapsed time when pausing/unmounting
          pausedTimeRef.current = lastElapsed
        }
      }
    }
    // TODO: Implement hover, click, viewport modes
  }, [
    scrollProgress,
    timelineFilter,  // Use timelineFilter instead of settings
    animationConfig.settings?.animationDuration,
    animationConfig.settings?.animationLoop,
    isPlaying,  // Re-run when play/pause changes
  ])

  // Sync both iframes scroll with editor scroll
  useEffect(() => {
    if ((!iframeRef.current && !iframeFrontRef.current) || (!previewUrl && !injectedHtml)) return

    // Sync function for a single iframe
    const syncIframe = (iframe: HTMLIFrameElement | null) => {
      if (!iframe) return
      const iframeDoc = iframe.contentDocument || iframe.contentWindow?.document
      if (!iframeDoc || !iframeDoc.documentElement) return

      const iframeMaxScroll = iframeDoc.documentElement.scrollHeight - iframe.clientHeight
      const targetScrollTop = scrollProgress * iframeMaxScroll
      iframeDoc.documentElement.scrollTop = targetScrollTop
      iframeDoc.body.scrollTop = targetScrollTop
    }

    // Sync both iframes
    syncIframe(iframeRef.current)
    syncIframe(iframeFrontRef.current)

    return () => {}
  }, [scrollProgress, previewUrl, injectedHtml])

  // Send postMessage to iframes when htmlElements config changes
  useEffect(() => {
    if (!iframeRef.current && !iframeFrontRef.current) return

    // Notify both iframes to update visibility with new config
    const message = {
      type: 'UPDATE_VISIBILITY',
      config: animationConfig.htmlElements || []
    }

    console.log('[ScrollExperience] Sending postMessage to iframes:', message)
    console.log('[ScrollExperience] htmlElements:', animationConfig.htmlElements)

    if (iframeRef.current?.contentWindow) {
      console.log('[ScrollExperience] Sending to iframe BEHIND')
      iframeRef.current.contentWindow.postMessage(message, '*')
    }
    if (iframeFrontRef.current?.contentWindow) {
      console.log('[ScrollExperience] Sending to iframe FRONT')
      iframeFrontRef.current.contentWindow.postMessage(message, '*')
    }
  }, [animationConfig.htmlElements])

  // Load preview URL when backgroundPageUrl changes
  useEffect(() => {
    const url = animationConfig.settings?.backgroundPageUrl
    if (!url) {
      setPreviewUrl(null)
      setInjectedHtml(null)
      setInjectedStyles(null)
      setHtmlLoadError(null)
      return
    }

    console.log('[Simotion] Loading URL:', url)

    // Check if external URL (needs proxy) or local URL (can fetch directly)
    const isExternal = url.startsWith('http://') || url.startsWith('https://')

    // IMPORTANT: Always fetch and use srcDoc (not src)
    // Reason: We need to inject our visibility script into the iframe
    console.log('[Simotion] Fetching HTML:', isExternal ? 'via proxy' : 'directly')
    setPreviewUrl(null)
    setHtmlLoadError(null)

    const fetchHtml = async () => {
      try {
        // Use full reverse proxy endpoint
        const fetchUrl = isExternal
          ? `/api/simotion/proxy-full?url=${encodeURIComponent(url)}&path=/`
          : url
        console.log('[Simotion] Fetching via FULL reverse proxy:', fetchUrl)

        const response = await fetch(fetchUrl)

        // Read headers
        const cached = response.headers.get('X-Simotion-Cached') === 'hit'
        console.log('[Simotion] Response cached:', cached)

        // Update compatibility state (reverse proxy mode)
        setSiteCompatibility({
          mode: 'hybrid', // Full reverse proxy = hybrid mode
          cssCount: 0,
          cached,
          warning: undefined // No warnings with full proxy
        })

        if (!response.ok) {
          throw new Error(`HTTP ${response.status}`)
        }

        const html = await response.text()
        console.log('[Simotion] HTML loaded via reverse proxy, length:', html.length)

        // Parse the HTML to extract body and styles
        // The proxy already rewrote all URLs, we just need to extract the content
        const parser = new DOMParser()
        const doc = parser.parseFromString(html, 'text/html')

        // Extract all <style> tags (including those from <link> that were inlined)
        let styles = ''
        doc.querySelectorAll('style').forEach(style => {
          styles += style.innerHTML + '\n'
        })

        // Extract all <link rel="stylesheet"> tags - they're now rewritten to point to proxy
        let linkTags = ''
        doc.querySelectorAll('link[rel="stylesheet"]').forEach(link => {
          const href = link.getAttribute('href')
          if (href) {
            linkTags += `<link rel="stylesheet" href="${href}">\n`
            console.log('[Simotion] Found proxied stylesheet:', href)
          }
        })

        // Get body HTML - proxy already rewrote all src/href attributes
        const bodyHtml = doc.body.innerHTML

        setInjectedHtml(bodyHtml)
        setInjectedStyles(styles)
        setInjectedStylesheets(linkTags)

        console.log('[Simotion] Extracted:', styles.length, 'chars inline CSS,', linkTags.length, 'chars link tags,', bodyHtml.length, 'chars body')

      } catch (error) {
        console.error('[Simotion] Fetch failed:', error)
        setHtmlLoadError(error instanceof Error ? error.message : 'Erreur de chargement')
        setSiteCompatibility(null)
      }
    }

    fetchHtml()

    // Rescan DOM after iframe loads
    const handleIframeLoad = () => {
      console.log('[Simotion] Iframe loaded, rescanning DOM...')

      // Inject CSS to hide scrollbars in the iframe
      if (iframeRef.current) {
        try {
          const iframeDoc = iframeRef.current.contentDocument || iframeRef.current.contentWindow?.document
          if (iframeDoc) {
            const style = iframeDoc.createElement('style')
            style.textContent = `
              html, body {
                scrollbar-width: none !important; /* Firefox */
                -ms-overflow-style: none !important; /* IE/Edge */
              }
              html::-webkit-scrollbar,
              body::-webkit-scrollbar,
              *::-webkit-scrollbar {
                display: none !important;
              }
            `
            iframeDoc.head.appendChild(style)
          }
        } catch (error) {
          console.warn('[Simotion] Could not inject scrollbar styles:', error)
        }
      }

      setTimeout(() => {
        rescanDOM()
      }, 500)
    }

    if (iframeRef.current) {
      iframeRef.current.addEventListener('load', handleIframeLoad)
      return () => {
        iframeRef.current?.removeEventListener('load', handleIframeLoad)
      }
    }
  }, [animationConfig.settings?.backgroundPageUrl, rescanDOM])

  // Rescan when srcDoc content is injected
  useEffect(() => {
    if (!injectedHtml) return

    console.log('[Simotion] srcDoc content injected, waiting for iframe to be ready...')

    // Wait for iframe to be ready and scan multiple times
    const scanAttempts = [100, 300, 600, 1000, 2000]
    const timeouts: NodeJS.Timeout[] = []

    scanAttempts.forEach(delay => {
      const timeout = setTimeout(() => {
        if (iframeRef.current?.contentDocument?.body) {
          console.log('[Simotion] Rescanning srcDoc iframe after', delay, 'ms')
          rescanDOM()
        }
      }, delay)
      timeouts.push(timeout)
    })

    return () => {
      timeouts.forEach(t => clearTimeout(t))
    }
  }, [injectedHtml, rescanDOM])

  
  useEffect(() => {
    const handleScroll = () => {
      if (!containerRef.current || useEditorScroll) return
      const scrollTop = window.scrollY
      const scrollHeight = containerRef.current.scrollHeight - window.innerHeight
      const progress = Math.min(Math.max(scrollTop / scrollHeight, 0), 1)
      setScrollProgress(progress)
    }

    window.addEventListener("scroll", handleScroll, { passive: true })
    return () => window.removeEventListener("scroll", handleScroll)
  }, [useEditorScroll])

  const handleEditorScrollChange = (value: number) => {
    setEditorScroll(value)
    setUseEditorScroll(true)

    if (timelineFilter === 'scroll') {
      // Scroll mode: update scroll position
      setScrollProgress(value)
    } else if (timelineFilter === 'time' || timelineFilter === 'loop') {
      // Time/loop mode: update time progress and paused position
      const duration = animationConfig.settings?.animationDuration || 10
      setTimeProgress(value)
      setAnimationProgress(value)
      pausedTimeRef.current = value * duration // Save as elapsed time in seconds
    } else {
      // Other modes: just update animation progress
      setScrollProgress(value)
      setAnimationProgress(value)
    }
  }

  useEffect(() => {
    const handleWheel = () => {
      setUseEditorScroll(false)
    }
    window.addEventListener("wheel", handleWheel, { passive: true })
    return () => window.removeEventListener("wheel", handleWheel)
  }, [])

  // Déplacer la timeline vers la keyframe sélectionnée quand le gizmo est activé
  useEffect(() => {
    if (!gizmoMode) return

    const selectedIdx = selectedProductKeyframeIndex[gizmoMode]
    if (selectedIdx !== null && selectedIdx !== undefined) {
      const product = animationConfig.products[gizmoMode]
      if (product?.keyframes?.[selectedIdx]) {
        const keyframePosition = product.keyframes[selectedIdx].progress
        setScrollProgress(keyframePosition)
        setEditorScroll(keyframePosition)
        setUseEditorScroll(true)
      }
    }
  }, [gizmoMode, gizmoType, selectedProductKeyframeIndex, animationConfig.products])

  // Déplacer la timeline vers la keyframe HTML sélectionnée
  useEffect(() => {
    if (!selectedHTMLElement) return

    const elementConfig = animationConfig.htmlElements.find(el => el.selector === selectedHTMLElement.selector)
    if (!elementConfig) return

    // Migrate to V2 and get animation for current mode
    const migratedEl = migrateHTMLElementToV2(elementConfig)
    const currentAnimation = migratedEl.animations.find(a => a.trigger === timelineFilter)
    if (!currentAnimation) return

    const selectedKfId = selectedHTMLKeyframeId[elementConfig.id]
    if (!selectedKfId) return

    const keyframe = currentAnimation.keyframes.find(kf => kf.id === selectedKfId)
    if (!keyframe) return

    console.log('[Timeline Sync] Syncing scroll to HTML keyframe:', keyframe.progress)
    setScrollProgress(keyframe.progress)
    setEditorScroll(keyframe.progress)
    setUseEditorScroll(true)
  }, [selectedHTMLElement, selectedHTMLKeyframeId, animationConfig.htmlElements, timelineFilter])

  const handleGrabPositionChange = useCallback(
    (product: string, position: { x: number; y: number; z: number }) => {
      setAnimationConfig((prev) => {
        if (!prev.products[product]?.keyframes) return prev

        const keyframes = [...prev.products[product].keyframes]

        // Utiliser l'index de la keyframe sélectionnée si disponible
        let targetKeyframeIndex = selectedProductKeyframeIndex[product]

        if (targetKeyframeIndex === null || targetKeyframeIndex === undefined) {
          // Fallback: trouver la keyframe basée sur scrollProgress
          targetKeyframeIndex = 0
          for (let i = 0; i < keyframes.length; i++) {
            if (keyframes[i].progress <= scrollProgress) {
              targetKeyframeIndex = i
            }
          }
        }

        // Vérifier que l'index est valide
        if (targetKeyframeIndex < 0 || targetKeyframeIndex >= keyframes.length) {
          return prev
        }

        keyframes[targetKeyframeIndex] = {
          ...keyframes[targetKeyframeIndex],
          position,
        }

        return {
          ...prev,
          products: {
            ...prev.products,
            [product]: {
              ...prev.products[product],
              keyframes,
            },
          },
        }
      })
    },
    [scrollProgress, selectedProductKeyframeIndex],
  )

  const handleGizmoChange = useCallback(
    (productId: string, type: "position" | "rotation", value: { x: number; y: number; z: number }) => {
      setAnimationConfig((prev) => {
        const product = prev.products[productId]
        if (!product) return prev

        const keyframes = [...product.keyframes]

        // Utiliser l'index de la keyframe sélectionnée si disponible
        // Sinon, utiliser l'ancienne logique basée sur scrollProgress
        let targetKeyframeIndex = selectedProductKeyframeIndex[productId]

        if (targetKeyframeIndex === null || targetKeyframeIndex === undefined) {
          // Fallback: trouver la keyframe basée sur scrollProgress
          targetKeyframeIndex = 0
          for (let i = 0; i < keyframes.length; i++) {
            if (keyframes[i].progress <= scrollProgress) {
              targetKeyframeIndex = i
            }
          }
        }

        // Vérifier que l'index est valide
        if (targetKeyframeIndex < 0 || targetKeyframeIndex >= keyframes.length) {
          console.warn(`[Gizmo] Invalid keyframe index: ${targetKeyframeIndex}`)
          return prev
        }

        if (type === "position") {
          keyframes[targetKeyframeIndex] = {
            ...keyframes[targetKeyframeIndex],
            position: value,
          }
        } else {
          keyframes[targetKeyframeIndex] = {
            ...keyframes[targetKeyframeIndex],
            rotation: value,
          }
        }

        return {
          ...prev,
          products: {
            ...prev.products,
            [productId]: {
              ...product,
              keyframes,
            },
          },
        }
      })
    },
    [scrollProgress, selectedProductKeyframeIndex],
  )

  const handleLightGizmoChange = useCallback(
    (lightId: string, position: { x: number; y: number; z: number }) => {
      setAnimationConfig((prev) => {
        const newLights = prev.lights.map((light) => {
          if (light.id !== lightId) return light

          const keyframes = [...light.keyframes]
          let currentKeyframeIndex = 0
          for (let i = 0; i < keyframes.length; i++) {
            if (keyframes[i].progress <= scrollProgress) {
              currentKeyframeIndex = i
            }
          }

          keyframes[currentKeyframeIndex] = {
            ...keyframes[currentKeyframeIndex],
            position,
          }

          return {
            ...light,
            keyframes,
          }
        })

        return {
          ...prev,
          lights: newLights,
        }
      })
    },
    [scrollProgress],
  )

  const handleLightRotationChange = useCallback(
    (lightId: string, rotation: { x: number; y: number; z: number }) => {
      setAnimationConfig((prev) => {
        const newLights = prev.lights.map((light) => {
          if (light.id !== lightId) return light

          const keyframes = [...light.keyframes]
          let currentKeyframeIndex = 0
          for (let i = 0; i < keyframes.length; i++) {
            if (keyframes[i].progress <= scrollProgress) {
              currentKeyframeIndex = i
            }
          }

          keyframes[currentKeyframeIndex] = {
            ...keyframes[currentKeyframeIndex],
            rotation: rotation,
          }

          return {
            ...light,
            keyframes,
          }
        })

        return {
          ...prev,
          lights: newLights,
        }
      })
    },
    [scrollProgress],
  )

  // Camera keyframe live update handler
  const handleUpdateCameraKeyframe = useCallback(
    (index: number, position: { x: number; y: number; z: number }, lookAt: { x: number; y: number; z: number }, fov: number) => {
      setAnimationConfig((prev) => {
        const newKeyframes = [...prev.camera.keyframes]
        if (newKeyframes[index]) {
          newKeyframes[index] = {
            ...newKeyframes[index],
            position,
            lookAt,
            fov,
          }
        }

        return {
          ...prev,
          camera: {
            ...prev.camera,
            keyframes: newKeyframes,
          },
        }
      })
    },
    [],
  )

  // Capture free camera state into a keyframe
  const handleCaptureCameraState = useCallback(
    (keyframeIndex: number) => {
      if (!cameraRef.current) {
        console.warn('[ScrollExperience] Cannot capture camera state: camera ref not available')
        return
      }

      const camera = cameraRef.current as THREE.PerspectiveCamera

      // Get current direction to calculate lookAt
      const direction = new THREE.Vector3()
      camera.getWorldDirection(direction)

      // Calculate lookAt point (10 units forward from camera)
      const lookAtPoint = camera.position.clone().add(direction.multiplyScalar(10))

      // Update the keyframe at the specified index
      setAnimationConfig((prev) => {
        const newKeyframes = [...prev.camera.keyframes]
        if (newKeyframes[keyframeIndex]) {
          newKeyframes[keyframeIndex] = {
            ...newKeyframes[keyframeIndex],
            position: {
              x: camera.position.x,
              y: camera.position.y,
              z: camera.position.z,
            },
            lookAt: {
              x: lookAtPoint.x,
              y: lookAtPoint.y,
              z: lookAtPoint.z,
            },
            fov: camera.fov,
          }
        }

        return {
          ...prev,
          camera: {
            ...prev.camera,
            keyframes: newKeyframes.sort((a, b) => a.progress - b.progress),
          },
        }
      })

      console.log('[ScrollExperience] Captured camera state for keyframe', keyframeIndex)
    },
    [],
  )

  // Simotion handlers
  const handleHTMLElementSelect = (element: ScannedElement) => {
    setSelectedHTMLElement(element)
  }

  const handleHTMLElementHover = (element: ScannedElement | null) => {
    setHoveredHTMLElement(element)
  }

  const handleAddHTMLElement = (element: ScannedElement, name: string) => {
    const computedStyle = window.getComputedStyle(element.element)

    const newElement: HTMLElementConfig = {
      id: `html-${Date.now()}-${Math.random().toString(36).substring(2, 9)}`,
      name,
      selector: element.selector,
      originalStyles: {
        position: computedStyle.position,
        transform: computedStyle.transform,
        opacity: computedStyle.opacity,
        width: computedStyle.width,
        height: computedStyle.height,
      },
      visible: true,
      inFrontOf3D: false, // Par défaut derrière la 3D
      keyframes: [{
        id: `hkf-${Date.now()}`,
        progress: scrollProgress,
        positionX: 0,
        positionY: 0,
        width: 'auto',
        height: 'auto',
        opacity: 1,
        scale: 1,
        rotation2D: 0,
        transformOrigin: 'center center',
        zIndex: 5,
      }],
    }

    setAnimationConfig(prev => ({
      ...prev,
      htmlElements: [...prev.htmlElements, newElement],
    }))

    // Auto-select the first keyframe
    setSelectedHTMLKeyframeId(prev => ({
      ...prev,
      [newElement.id]: newElement.keyframes[0].id
    }))

    setSelectedHTMLElement(null)
  }

  const handleRemoveHTMLElement = (elementId: string) => {
    setAnimationConfig(prev => ({
      ...prev,
      htmlElements: prev.htmlElements.filter(el => el.id !== elementId),
    }))
    setSelectedHTMLElement(null)
  }

  const handleUpdateHTMLKeyframe = (elementId: string, keyframe: any) => {
    console.log('[ScrollExperience] handleUpdateHTMLKeyframe called:', {
      elementId,
      keyframe,
      keyframeId: keyframe.id,
      timelineFilter
    })

    setAnimationConfig(prev => {
      const updatedConfig = {
        ...prev,
        htmlElements: prev.htmlElements.map(el => {
          if (el.id === elementId) {
            // Migrate to V2 and find the animation for current timeline mode
            const migratedEl = migrateHTMLElementToV2(el)
            const animationIndex = migratedEl.animations.findIndex(a => a.trigger === timelineFilter)

            if (animationIndex === -1) {
              console.warn('[ScrollExperience] No animation found for mode:', timelineFilter)
              return el
            }

            // Update the keyframe in the correct animation
            const updatedAnimations = [...migratedEl.animations]
            updatedAnimations[animationIndex] = {
              ...updatedAnimations[animationIndex],
              keyframes: updatedAnimations[animationIndex].keyframes.map(kf =>
                kf.id === keyframe.id ? keyframe : kf
              ).sort((a, b) => a.progress - b.progress)
            }

            return {
              ...migratedEl,
              animations: updatedAnimations
            }
          }
          return el
        })
      }
      console.log('[ScrollExperience] New config:', updatedConfig)
      return updatedConfig
    })
  }

  const handleAddHTMLKeyframe = (elementId: string) => {
    // Find element config
    const elementConfig = animationConfig.htmlElements.find(el => el.id === elementId)
    if (!elementConfig) return

    // Migrate to V2 and find the animation for current timeline mode
    const migratedEl = migrateHTMLElementToV2(elementConfig)
    let currentAnimation = migratedEl.animations.find(a => a.trigger === timelineFilter)

    // Find the keyframe BEFORE current scroll position to copy its values
    let baseKeyframe: HTMLElementKeyframe | null = null
    if (currentAnimation && currentAnimation.keyframes.length > 0) {
      // Sort keyframes by progress
      const sortedKeyframes = [...currentAnimation.keyframes].sort((a, b) => a.progress - b.progress)

      // Find last keyframe before or at current progress position
      for (let i = sortedKeyframes.length - 1; i >= 0; i--) {
        if (sortedKeyframes[i].progress <= currentProgress) {
          baseKeyframe = sortedKeyframes[i]
          break
        }
      }

      // If no keyframe before, use the first one
      if (!baseKeyframe && sortedKeyframes.length > 0) {
        baseKeyframe = sortedKeyframes[0]
      }
    }

    // For click/hover modes, progress is either 0 (before) or 1 (after), not continuous
    let keyframeProgress = currentProgress
    if (timelineFilter === 'click' || timelineFilter === 'hover') {
      // If no keyframes exist yet, create "before" state (0)
      // If a keyframe at 0 exists, create "after" state (1)
      const hasBeforeState = currentAnimation?.keyframes.some(kf => kf.progress === 0)
      keyframeProgress = hasBeforeState ? 1 : 0
    }

    const newKeyframe: HTMLElementKeyframe = {
      id: `hkf-${Date.now()}-${Math.random().toString(36).substring(2, 9)}`,
      progress: keyframeProgress,
      // Copy values from previous keyframe if exists, otherwise use defaults
      positionX: baseKeyframe?.positionX ?? 0,
      positionY: baseKeyframe?.positionY ?? 0,
      width: baseKeyframe?.width ?? ('auto' as const),
      height: baseKeyframe?.height ?? ('auto' as const),
      opacity: baseKeyframe?.opacity ?? 1,
      scale: baseKeyframe?.scale ?? 1,
      rotation2D: baseKeyframe?.rotation2D ?? 0,
      transformOrigin: baseKeyframe?.transformOrigin ?? 'center center',
      zIndex: baseKeyframe?.zIndex ?? 5,
    }

    console.log('[AddKeyframe] Creating new keyframe at', currentProgress, 'for mode:', timelineFilter)

    setAnimationConfig(prev => ({
      ...prev,
      htmlElements: prev.htmlElements.map(el => {
        if (el.id === elementId) {
          const migratedEl = migrateHTMLElementToV2(el)
          let animationIndex = migratedEl.animations.findIndex(a => a.trigger === timelineFilter)

          // Create animation if it doesn't exist
          if (animationIndex === -1) {
            const newAnimation: HTMLElementAnimation = {
              id: crypto.randomUUID(),
              name: `Animation ${timelineFilter}`,
              trigger: timelineFilter,
              duration: timelineFilter === 'time' ? 10 : timelineFilter === 'loop' ? 2 : 0.3,
              delay: 0,
              easing: 'ease-in-out',
              loop: false,
              keyframes: [newKeyframe]
            }
            migratedEl.animations.push(newAnimation)
            return migratedEl
          }

          // Add keyframe to existing animation
          const updatedAnimations = [...migratedEl.animations]
          updatedAnimations[animationIndex] = {
            ...updatedAnimations[animationIndex],
            keyframes: [...updatedAnimations[animationIndex].keyframes, newKeyframe]
              .sort((a, b) => a.progress - b.progress)
          }

          return {
            ...migratedEl,
            animations: updatedAnimations
          }
        }
        return el
      }),
    }))

    // Auto-select the newly created keyframe
    setSelectedHTMLKeyframeId(prev => ({
      ...prev,
      [elementId]: newKeyframe.id
    }))
  }

  const handleDeleteHTMLKeyframe = (elementId: string, keyframeId: string) => {
    setAnimationConfig(prev => ({
      ...prev,
      htmlElements: prev.htmlElements.map(el => {
        if (el.id === elementId) {
          // Migrate to V2 and find the animation for current timeline mode
          const migratedEl = migrateHTMLElementToV2(el)
          const animationIndex = migratedEl.animations.findIndex(a => a.trigger === timelineFilter)

          if (animationIndex === -1) {
            console.warn('[DeleteKeyframe] No animation found for mode:', timelineFilter)
            return el
          }

          // Remove keyframe from the correct animation
          const updatedAnimations = [...migratedEl.animations]
          updatedAnimations[animationIndex] = {
            ...updatedAnimations[animationIndex],
            keyframes: updatedAnimations[animationIndex].keyframes.filter(kf => kf.id !== keyframeId)
          }

          return {
            ...migratedEl,
            animations: updatedAnimations
          }
        }
        return el
      }),
    }))
  }

  const handleToggleHTMLVisibility = (elementId: string) => {
    setAnimationConfig(prev => ({
      ...prev,
      htmlElements: prev.htmlElements.map(el =>
        el.id === elementId ? { ...el, visible: !el.visible } : el
      ),
    }))
  }

  const handleUpdateHTMLName = (elementId: string, name: string) => {
    setAnimationConfig(prev => ({
      ...prev,
      htmlElements: prev.htmlElements.map(el =>
        el.id === elementId ? { ...el, name } : el
      ),
    }))
  }

  const handleToggleInFrontOf3D = (elementId: string) => {
    setAnimationConfig(prev => ({
      ...prev,
      htmlElements: prev.htmlElements.map(el =>
        el.id === elementId ? { ...el, inFrontOf3D: !el.inFrontOf3D } : el
      )
    }))
  }

  // Gizmo handlers for HTML elements
  const handleGizmoTranslate = (deltaX: number, deltaY: number) => {
    if (!selectedElementConfig || !iframeRef.current) return

    // Migrate to V2 and get current animation
    const migratedConfig = migrateHTMLElementToV2(selectedElementConfig)
    const currentAnimation = migratedConfig.animations.find(a => a.trigger === timelineFilter)
    if (!currentAnimation || currentAnimation.keyframes.length === 0) return

    // Get selected keyframe ID (strict check)
    const selectedKfId = selectedHTMLKeyframeId[selectedElementConfig.id]

    // If NO explicit selection, use fallback (closest to current progress)
    let targetKeyframe: HTMLElementKeyframe | undefined
    if (!selectedKfId) {
      targetKeyframe = currentAnimation.keyframes.reduce((prev, curr) =>
        Math.abs(curr.progress - currentProgress) < Math.abs(prev.progress - currentProgress)
          ? curr
          : prev
      )
      // Auto-select for consistency
      setSelectedHTMLKeyframeId(prev => ({ ...prev, [selectedElementConfig.id]: targetKeyframe!.id }))
    } else {
      targetKeyframe = currentAnimation.keyframes.find(kf => kf.id === selectedKfId)
    }

    if (!targetKeyframe) {
      console.warn('[Gizmo] Target keyframe not found')
      return
    }

    // Get VIEWPORT dimensions from iframe
    const viewportWidth = iframeRef.current.clientWidth
    const viewportHeight = iframeRef.current.clientHeight

    // Convert pixels to vw/vh percentages
    const deltaXPercent = (deltaX / viewportWidth) * 100
    const deltaYPercent = (deltaY / viewportHeight) * 100

    setAnimationConfig(prev => ({
      ...prev,
      htmlElements: prev.htmlElements.map(el => {
        if (el.id === selectedElementConfig.id) {
          const migratedEl = migrateHTMLElementToV2(el)
          const animationIndex = migratedEl.animations.findIndex(a => a.trigger === timelineFilter)
          if (animationIndex === -1) return el

          const updatedAnimations = [...migratedEl.animations]
          updatedAnimations[animationIndex] = {
            ...updatedAnimations[animationIndex],
            keyframes: updatedAnimations[animationIndex].keyframes.map(kf =>
              kf.id === targetKeyframe!.id
                ? { ...kf, positionX: kf.positionX + deltaXPercent, positionY: kf.positionY + deltaYPercent }
                : kf
            )
          }

          return {
            ...migratedEl,
            animations: updatedAnimations
          }
        }
        return el
      }),
    }))
  }

  const handleGizmoRotate = (deltaAngle: number) => {
    if (!selectedElementConfig) return

    // Migrate to V2 and get current animation
    const migratedConfig = migrateHTMLElementToV2(selectedElementConfig)
    const currentAnimation = migratedConfig.animations.find(a => a.trigger === timelineFilter)
    if (!currentAnimation || currentAnimation.keyframes.length === 0) return

    // Get selected keyframe ID (strict check)
    const selectedKfId = selectedHTMLKeyframeId[selectedElementConfig.id]

    // If NO explicit selection, use fallback (closest to current progress)
    let targetKeyframe: HTMLElementKeyframe | undefined
    if (!selectedKfId) {
      targetKeyframe = currentAnimation.keyframes.reduce((prev, curr) =>
        Math.abs(curr.progress - currentProgress) < Math.abs(prev.progress - currentProgress)
          ? curr
          : prev
      )
      // Auto-select for consistency
      setSelectedHTMLKeyframeId(prev => ({ ...prev, [selectedElementConfig.id]: targetKeyframe!.id }))
    } else {
      targetKeyframe = currentAnimation.keyframes.find(kf => kf.id === selectedKfId)
    }

    if (!targetKeyframe) {
      console.warn('[Gizmo] Target keyframe not found')
      return
    }

    setAnimationConfig(prev => ({
      ...prev,
      htmlElements: prev.htmlElements.map(el => {
        if (el.id === selectedElementConfig.id) {
          const migratedEl = migrateHTMLElementToV2(el)
          const animationIndex = migratedEl.animations.findIndex(a => a.trigger === timelineFilter)
          if (animationIndex === -1) return el

          const updatedAnimations = [...migratedEl.animations]
          updatedAnimations[animationIndex] = {
            ...updatedAnimations[animationIndex],
            keyframes: updatedAnimations[animationIndex].keyframes.map(kf =>
              kf.id === targetKeyframe!.id ? { ...kf, rotation2D: kf.rotation2D + deltaAngle } : kf
            )
          }

          return {
            ...migratedEl,
            animations: updatedAnimations
          }
        }
        return el
      }),
    }))
  }

  // Handle gizmo drag start - force scroll to selected keyframe position
  const handleGizmoDragStart = () => {
    if (!selectedElementConfig) return

    // Migrate to V2 and get current animation
    const migratedEl = migrateHTMLElementToV2(selectedElementConfig)
    const currentAnimation = migratedEl.animations.find(a => a.trigger === timelineFilter)

    if (!currentAnimation || currentAnimation.keyframes.length === 0) {
      console.warn('[Gizmo] No animation or keyframes for current mode:', timelineFilter)
      return
    }

    // Get selected keyframe ID
    const selectedKfId = selectedHTMLKeyframeId[selectedElementConfig.id]

    let targetKeyframe: HTMLElementKeyframe | undefined

    if (selectedKfId) {
      // Use explicitly selected keyframe
      targetKeyframe = currentAnimation.keyframes.find(kf => kf.id === selectedKfId)
    } else if (currentAnimation.keyframes.length > 0) {
      // Fallback: use closest keyframe to current progress
      targetKeyframe = currentAnimation.keyframes.reduce((prev, curr) =>
        Math.abs(curr.progress - currentProgress) < Math.abs(prev.progress - currentProgress)
          ? curr
          : prev
      )
    }

    if (!targetKeyframe) {
      console.warn('[Gizmo] No keyframe to drag')
      return
    }

    console.log('[Gizmo] Drag START - Forcing progress to keyframe position:', targetKeyframe.progress)
    console.log('[Gizmo] Current progress:', currentProgress)

    // Save current progress position
    preGizmoDragScrollRef.current = currentProgress

    // Force progress to the selected keyframe position to disable interpolation
    // Set the appropriate progress variable based on animation mode
    switch (timelineFilter) {
      case 'scroll':
        setScrollProgress(targetKeyframe.progress)
        setEditorScroll(targetKeyframe.progress)
        setUseEditorScroll(true)
        break
      case 'time':
      case 'loop':
        setTimeProgress(targetKeyframe.progress)
        setAnimationProgress(targetKeyframe.progress)
        break
      case 'hover':
      case 'click':
      case 'viewport':
        setAnimationProgress(targetKeyframe.progress)
        break
    }
    setIsGizmoDragging(true)
  }

  // Handle gizmo drag end - restore original progress position
  const handleGizmoDragEnd = () => {
    console.log('[Gizmo] Drag END - Restoring progress to:', preGizmoDragScrollRef.current)

    // Restore original progress position based on animation mode
    switch (timelineFilter) {
      case 'scroll':
        setScrollProgress(preGizmoDragScrollRef.current)
        setEditorScroll(preGizmoDragScrollRef.current)
        setUseEditorScroll(true)
        break
      case 'time':
      case 'loop':
        setTimeProgress(preGizmoDragScrollRef.current)
        setAnimationProgress(preGizmoDragScrollRef.current)
        break
      case 'hover':
      case 'click':
      case 'viewport':
        setAnimationProgress(preGizmoDragScrollRef.current)
        break
    }
    setIsGizmoDragging(false)
  }

  // Get config for selected element
  const selectedElementConfig = selectedHTMLElement
    ? animationConfig.htmlElements.find(el => el.selector === selectedHTMLElement.selector)
    : null

  // Get selected keyframe for gizmo positioning (from current animation mode)
  const selectedKeyframe = useMemo(() => {
    if (!selectedElementConfig || !selectedHTMLKeyframeId[selectedElementConfig.id]) return null

    const migratedEl = migrateHTMLElementToV2(selectedElementConfig)
    const currentAnimation = migratedEl.animations.find(a => a.trigger === timelineFilter)
    if (!currentAnimation) return null

    return currentAnimation.keyframes.find(kf => kf.id === selectedHTMLKeyframeId[selectedElementConfig.id]) || null
  }, [selectedElementConfig, selectedHTMLKeyframeId, timelineFilter])

  // Generate iframe srcDoc with selective element visibility
  // This is a function declaration so it can be called by useMemo below
  function generateIframeSrcDoc(showFrontElements: boolean) {
    if (!injectedHtml) return ''

    // Generate script to hide/show elements based on inFrontOf3D
    const hideScript = `
      <script>
        // Store config globally so it can be updated via postMessage
        // IMPORTANT: Start with empty array, real config will be sent via postMessage
        window.simotionConfig = [];
        window.simotionMode = '${showFrontElements ? 'front' : 'behind'}';

        function applyVisibility() {
          const config = window.simotionConfig;
          const isFront = window.simotionMode === 'front';

          console.log('[Simotion Debug] applyVisibility called');
          console.log('[Simotion Debug] Mode:', isFront ? 'FRONT' : 'BEHIND');
          console.log('[Simotion Debug] Config:', config);

          if (isFront) {
            // IFRAME FRONT: Hide everything, show ONLY inFrontOf3D elements
            console.log('[Simotion Debug] IFRAME FRONT - Hiding everything first');

            // First, hide everything including body
            document.body.style.visibility = 'hidden';
            let hiddenCount = 0;
            document.querySelectorAll('body *').forEach(el => {
              el.style.visibility = 'hidden';
              hiddenCount++;
            });
            console.log('[Simotion Debug] Hidden', hiddenCount, 'elements');

            // Then show ONLY the target elements (no need to show parents!)
            let shownCount = 0;
            config.forEach(el => {
              console.log('[Simotion Debug] Checking element:', el.selector, 'inFrontOf3D:', el.inFrontOf3D);
              const element = document.querySelector(el.selector);
              if (element && el.inFrontOf3D) {
                console.log('[Simotion Debug] Found element to show:', el.selector, element);
                // Show the element itself
                element.style.visibility = 'visible';
                shownCount++;

                // Show all its children (if any)
                const children = element.querySelectorAll('*');
                console.log('[Simotion Debug] Showing', children.length, 'children of', el.selector);
                children.forEach(child => {
                  child.style.visibility = 'visible';
                });

                // DO NOT show parents - visibility:visible on child works even if parent is hidden!
              } else if (element) {
                console.log('[Simotion Debug] Element found but inFrontOf3D=false:', el.selector);
              } else {
                console.log('[Simotion Debug] Element NOT found:', el.selector);
              }
            });
            console.log('[Simotion Debug] Shown', shownCount, 'elements in FRONT iframe');
          } else {
            // IFRAME BEHIND: Show everything by default, hide only inFrontOf3D elements
            // Reset all elements first
            document.body.style.visibility = 'visible';
            document.querySelectorAll('*').forEach(el => {
              if (el.style.visibility === 'hidden') {
                el.style.visibility = 'visible';
              }
            });

            // Then hide only inFrontOf3D elements
            config.forEach(el => {
              const element = document.querySelector(el.selector);
              if (element && el.inFrontOf3D) {
                element.style.visibility = 'hidden';
              }
            });
          }
        }

        // Listen for config updates via postMessage (MUST be registered immediately, not in DOMContentLoaded!)
        console.log('[Simotion Debug] Script loaded - registering message listener');
        window.addEventListener('message', (event) => {
          console.log('[Simotion Debug] Received message:', event.data);
          if (event.data.type === 'UPDATE_VISIBILITY' && event.data.config) {
            console.log('[Simotion Debug] Updating config via postMessage');
            window.simotionConfig = event.data.config;
            applyVisibility();
          }
        });

        // Apply on load
        window.addEventListener('DOMContentLoaded', () => {
          console.log('[Simotion Debug] DOMContentLoaded - Initial applyVisibility');
          applyVisibility();
        });
      </script>
    `

    return `
      <!DOCTYPE html>
      <html>
      <head>
        <meta charset="UTF-8">
        <meta name="viewport" content="width=device-width, initial-scale=1.0">
        <base href="${animationConfig.settings?.backgroundPageUrl || ''}">

        ${injectedStylesheets || ''}
        <style>
          * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
            /* Force hide scrollbars on all elements */
            scrollbar-width: none !important; /* Firefox */
            -ms-overflow-style: none !important; /* IE/Edge */
            /* Force z-index low to stay behind 3D Canvas */
            z-index: 1 !important;
          }
          *::-webkit-scrollbar {
            display: none !important;
            width: 0 !important;
            height: 0 !important;
          }
          html, body {
            width: 100%;
            min-height: 100vh;
            overflow-y: auto !important; /* Allow vertical scroll */
            overflow-x: hidden !important; /* Hide horizontal scroll */
            ${showFrontElements ? 'background: transparent !important;' : ''}
            /* Force z-index even lower for html/body */
            z-index: 0 !important;
          }
          /* Injected inline styles */
          ${injectedStyles || ''}
        </style>
      </head>
      <body>
        ${injectedHtml}
        ${hideScript}
      </body>
      </html>
    `
  }

  // Memoize srcDoc to prevent iframe reload on every render
  // CRITICAL: Only regenerate when injectedHtml/injectedStyles/injectedStylesheets change, NOT when htmlElements change!
  // We use postMessage to update visibility dynamically, not srcDoc regeneration
  const srcDocBehind = useMemo(() => {
    console.log('[ScrollExperience] Regenerating srcDocBehind')
    return generateIframeSrcDoc(false)
  }, [injectedHtml, injectedStyles, injectedStylesheets])

  const srcDocFront = useMemo(() => {
    console.log('[ScrollExperience] Regenerating srcDocFront')
    return generateIframeSrcDoc(true)
  }, [injectedHtml, injectedStyles, injectedStylesheets])

  // Calculate progress based on active animation mode
  const currentProgress = useMemo(() => {
    switch (timelineFilter) {
      case 'scroll':
        return scrollProgress  // Use scrollProgress for scroll mode
      case 'time':
      case 'loop':
        return timeProgress    // Use timeProgress for time-based modes
      case 'viewport':
        return 0 // TODO: Implement viewport progress based on element visibility
      case 'hover':
      case 'click':
        return animationProgress // Use animationProgress for preview in editor
      default:
        return animationProgress
    }
  }, [timelineFilter, scrollProgress, timeProgress, animationProgress])

  return (
    <div ref={containerRef} className="h-[600vh] relative">
      {/* Simotion - HTML Element Renderer (anime dans les 2 iframes) */}
      <HTMLElementRenderer
        elements={animationConfig.htmlElements || []}
        scrollProgress={currentProgress}  // Use mode-specific progress
        enabled={true}
        iframeRef={iframeRef}
        iframeFrontRef={iframeFrontRef}
        activeAnimationMode={timelineFilter}
        isEditor={true}
      />

      {/* Simotion - Overlay for element selection */}
      <HTMLElementOverlay
        elements={scannedElements}
        configuredElements={animationConfig.htmlElements || []}
        onElementSelect={handleHTMLElementSelect}
        onElementHover={handleHTMLElementHover}
        enabled={simotionEnabled && !isGizmoDragging}
        selectedElement={selectedHTMLElement}
        iframeRef={iframeRef}
        iframeFrontRef={iframeFrontRef}
      />

      {/* Simotion - Contextual Menu */}
      <ContextualMenu
        element={selectedHTMLElement}
        config={selectedElementConfig || null}
        currentScrollPosition={currentProgress}  // Use mode-specific progress
        iframeRef={iframeRef}
        selectedKeyframeId={selectedElementConfig ? selectedHTMLKeyframeId[selectedElementConfig.id] : null}
        timelineFilter={timelineFilter}
        onSelectKeyframe={(elementId, keyframeId) => {
          console.log('[Menu] Selecting keyframe:', keyframeId, 'for element:', elementId)

          setSelectedHTMLKeyframeId(prev => ({
            ...prev,
            [elementId]: keyframeId
          }))

          // Lookup element and find keyframe in current animation mode
          const element = animationConfig.htmlElements.find(el => el.id === elementId)
          if (element) {
            const migratedEl = migrateHTMLElementToV2(element)
            const currentAnimation = migratedEl.animations.find(a => a.trigger === timelineFilter)
            const keyframe = currentAnimation?.keyframes.find(kf => kf.id === keyframeId)

            if (keyframe) {
              console.log('[Menu] Auto-scrolling to:', keyframe.progress)

              // Set progress based on active animation mode
              switch (timelineFilter) {
                case 'scroll':
                  setScrollProgress(keyframe.progress)
                  setEditorScroll(keyframe.progress)
                  setUseEditorScroll(true)
                  break
                case 'time':
                case 'loop':
                  setTimeProgress(keyframe.progress)
                  setAnimationProgress(keyframe.progress)
                  break
                case 'hover':
                case 'click':
                case 'viewport':
                  setAnimationProgress(keyframe.progress)
                  break
              }
            }
          }
        }}
        onClose={() => setSelectedHTMLElement(null)}
        onAddElement={handleAddHTMLElement}
        onRemoveElement={handleRemoveHTMLElement}
        onUpdateKeyframe={handleUpdateHTMLKeyframe}
        onAddKeyframe={handleAddHTMLKeyframe}
        onDeleteKeyframe={handleDeleteHTMLKeyframe}
        onToggleVisibility={handleToggleHTMLVisibility}
        onUpdateName={handleUpdateHTMLName}
        onToggleInFrontOf3D={handleToggleInFrontOf3D}
      />

      {/* Simotion - 2D Gizmo for HTML elements */}
      <HTMLElementGizmo
        element={selectedHTMLElement}
        iframeRef={iframeRef}
        selectedKeyframe={selectedKeyframe}
        elementConfig={selectedElementConfig}
        onTranslate={handleGizmoTranslate}
        onRotate={handleGizmoRotate}
        onDragStart={handleGizmoDragStart}
        onDragEnd={handleGizmoDragEnd}
        enabled={simotionEnabled && selectedElementConfig !== null}
      />

      {/* Dual iframe system for z-index control */}

      {/* Iframe BEHIND (z-index: 5) - Shows elements with inFrontOf3D=false */}
      {injectedHtml && (
        <iframe
          ref={iframeRef}
          id="simotion-preview-frame-behind"
          className="simotion-injected-content"
          sandbox="allow-scripts allow-same-origin allow-forms"
          style={{
            position: 'fixed',
            top: 0,
            left: 0,
            width: '100vw',
            height: '100vh',
            border: 'none',
            zIndex: 5,
            pointerEvents: 'none', // Always none to allow page scroll
            background: '#fff',
          }}
          srcDoc={srcDocBehind}
          title="Simotion Preview Behind"
        />
      )}

      {/* Iframe FRONT (z-index: 15) - Shows elements with inFrontOf3D=true */}
      {/* Always render to prevent reload, but hide when no elements are in front */}
      {injectedHtml && (
        <iframe
          ref={iframeFrontRef}
          id="simotion-preview-frame-front"
          className="simotion-injected-content"
          sandbox="allow-scripts allow-same-origin allow-forms"
          style={{
            position: 'fixed',
            top: 0,
            left: 0,
            width: '100vw',
            height: '100vh',
            border: 'none',
            zIndex: 15,
            pointerEvents: 'none', // Always none for front iframe
            background: 'transparent',
            display: animationConfig.htmlElements?.some(el => el.inFrontOf3D) ? 'block' : 'none',
          }}
          srcDoc={srcDocFront}
          title="Simotion Preview Front"
        />
      )}
      {htmlLoadError && (
        <div className="fixed top-4 left-4 bg-red-500/90 text-white px-4 py-2 rounded-lg z-50 max-w-md simotion-ui">
          <p className="font-semibold">Erreur de chargement HTML</p>
          <p className="text-sm opacity-90">{htmlLoadError}</p>
        </div>
      )}

      {/* Compatibility warning */}
      {siteCompatibility?.warning && (
        <div className="fixed top-20 left-4 bg-orange-500/90 text-white px-4 py-3 rounded-lg z-50 max-w-md simotion-ui shadow-lg">
          <div className="flex items-start gap-3">
            <span className="text-xl">⚠️</span>
            <div className="flex-1">
              <p className="font-semibold">Compatibilité partielle</p>
              <p className="text-sm opacity-90 mt-1">{siteCompatibility.warning}</p>
              {siteCompatibility.mode === 'fallback' && (
                <button
                  className="mt-2 text-xs underline opacity-80 hover:opacity-100 cursor-pointer"
                  onClick={() => {
                    const url = animationConfig.settings?.backgroundPageUrl
                    if (url) {
                      fetch(`/api/simotion/cache?url=${encodeURIComponent(url)}`, {
                        method: 'DELETE'
                      }).then(() => {
                        window.location.reload()
                      })
                    }
                  }}
                >
                  Recharger sans cache
                </button>
              )}
            </div>
          </div>
        </div>
      )}

      {/* Compatibility badge (optional info) */}
      {siteCompatibility && !siteCompatibility.warning && (
        <div className="fixed top-4 right-4 bg-gray-800/80 text-white px-3 py-2 rounded-lg z-50 text-xs simotion-ui">
          <div className="flex items-center gap-2">
            <span className="font-mono">
              {siteCompatibility.mode === 'hybrid' && '🟢 Hybrid Mode'}
              {siteCompatibility.mode === 'direct' && '🔵 Direct Mode'}
              {siteCompatibility.mode === 'fallback' && '🟠 Fallback Mode'}
            </span>
            {siteCompatibility.cssCount > 0 && (
              <span className="opacity-70">({siteCompatibility.cssCount} CSS inlined)</span>
            )}
            {siteCompatibility.cached && <span className="opacity-70">📦</span>}
          </div>
        </div>
      )}

      <div
        className="fixed inset-0 z-10"
        style={{
          cursor: grabMode ? "grab" : "auto",
          pointerEvents: 'none',
        }}
      >
        <Canvas
          camera={{ position: [0, 8, 55], fov: 28 }}
          dpr={[1, 2]}
          style={{ background: 'transparent' }}
          gl={{
            alpha: true,
            antialias: true,
            // Enable proper sorting for transparent objects
            sortObjects: true,
            // Enable better tone mapping for PBR materials
            toneMapping: THREE.ACESFilmicToneMapping,
            toneMappingExposure: 1.2,
          }}
          shadows={{
            enabled: true,
            type: THREE.PCFSoftShadowMap,
          }}
        >
          {/* Transparent background when preview is active, otherwise light gray */}
          {!previewUrl && !injectedHtml && <color attach="background" args={["#fafafa"]} />}
          <Scene
            scrollProgress={animationProgress}  // Use unified progress (supports all timeline modes)
            animationConfig={animationConfig}
            grabMode={grabMode}
            onPositionChange={handleGrabPositionChange}
            gizmoMode={gizmoMode}
            gizmoType={gizmoType}
            onGizmoChange={handleGizmoChange}
            lightGizmoMode={lightGizmoMode}
            lightGizmoType={lightGizmoType}
            onLightGizmoChange={handleLightGizmoChange}
            onLightRotationChange={handleLightRotationChange}
            freeCameraMode={freeCameraMode}
            showLightGizmos={showLightGizmos}
            selectedProductKeyframeIndex={selectedProductKeyframeIndex}
            selectedCameraKeyframeIndex={selectedCameraKeyframeIndex}
            onUpdateCameraKeyframe={handleUpdateCameraKeyframe}
            cameraRef={cameraRef}
            timelineFilter={timelineFilter}
          />
          <PostProcessingManager
            animationConfig={animationConfig}
            scrollProgress={animationProgress}
            timelineFilter={timelineFilter}
          />
          <GodRaysEffect
            animationConfig={animationConfig}
            scrollProgress={animationProgress}
            timelineFilter={timelineFilter}
          />
          <ParticleEffects
            animationConfig={animationConfig}
            scrollProgress={animationProgress}
            timelineFilter={timelineFilter}
          />
        </Canvas>
      </div>

      <AnimationEditor
        config={animationConfig}
        onConfigChange={setAnimationConfig}
        currentScroll={animationProgress}  // Use unified progress (animationProgress for all modes)
        onScrollChange={handleEditorScrollChange}
        grabMode={grabMode}
        onGrabModeChange={setGrabMode}
        gizmoMode={gizmoMode}
        onGizmoModeChange={setGizmoMode}
        gizmoType={gizmoType}
        onGizmoTypeChange={setGizmoType}
        lightGizmoMode={lightGizmoMode}
        onLightGizmoModeChange={setLightGizmoMode}
        lightGizmoType={lightGizmoType}
        onLightGizmoTypeChange={setLightGizmoType}
        freeCameraMode={freeCameraMode}
        onFreeCameraModeChange={setFreeCameraMode}
        showLightGizmos={showLightGizmos}
        onShowLightGizmosChange={setShowLightGizmos}
        selectedProductKeyframeIndex={selectedProductKeyframeIndex}
        selectedCameraKeyframeIndex={selectedCameraKeyframeIndex}
        timelineFilter={timelineFilter}
        onTimelineFilterChange={setTimelineFilter}
        isPlaying={isPlaying}
        onIsPlayingChange={setIsPlaying}
        onSelectCameraKeyframe={(index) => {
          setSelectedCameraKeyframeIndex(index)

          // Déplacer automatiquement la timeline vers la position de la keyframe sélectionnée
          if (index !== null && index !== undefined) {
            const keyframe = animationConfig.camera.keyframes[index]
            if (keyframe) {
              setScrollProgress(keyframe.progress)
              setEditorScroll(keyframe.progress)
              setUseEditorScroll(true)
            }
          }
        }}
        onSelectProductKeyframe={(productId, index) => {
          setSelectedProductKeyframeIndex(prev => ({
            ...prev,
            [productId]: index
          }))

          // Déplacer automatiquement la timeline vers la position de la keyframe sélectionnée
          if (index !== null && index !== undefined) {
            const product = animationConfig.products[productId]
            if (product?.keyframes?.[index]) {
              const keyframePosition = product.keyframes[index].progress
              setScrollProgress(keyframePosition)
              setEditorScroll(keyframePosition)
              setUseEditorScroll(true)
            }
          }
        }}
        selectedHTMLKeyframeId={selectedHTMLKeyframeId}
        onSelectHTMLKeyframe={(elementId, keyframeId) => {
          setSelectedHTMLKeyframeId(prev => ({
            ...prev,
            [elementId]: keyframeId
          }))

          // Déplacer automatiquement la timeline vers la position de la keyframe sélectionnée
          if (keyframeId) {
            const element = animationConfig.htmlElements.find(el => el.id === elementId)
            if (element) {
              const migratedEl = migrateHTMLElementToV2(element)
              const currentAnimation = migratedEl.animations.find(a => a.trigger === timelineFilter)
              const keyframe = currentAnimation?.keyframes.find(kf => kf.id === keyframeId)
              if (keyframe) {
                setScrollProgress(keyframe.progress)
                setEditorScroll(keyframe.progress)
                setUseEditorScroll(true)
              }
            }
          }
        }}
        simotionEnabled={simotionEnabled}
        onSimotionEnabledChange={setSimotionEnabled}
        onCaptureCameraState={handleCaptureCameraState}
      />
    </div>
  )
}
