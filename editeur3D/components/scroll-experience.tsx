"use client"

import { useRef, useState, useEffect, useCallback } from "react"
import { Canvas, useFrame, useThree } from "@react-three/fiber"
import { Environment, ContactShadows, TransformControls, Html } from "@react-three/drei"
import * as THREE from "three"
import { DynamicProductsScene } from "./dynamic-products-scene"
import {
  AnimationEditor,
  defaultConfig,
  type AnimationConfig,
  type CameraKeyframe,
  type TextKeyframe,
  type TextModule,
  type TextSection,
  type LightConfig,
  type LightKeyframe,
} from "./animation-editor"

// Interpolate between camera keyframes
function interpolateCameraKeyframes(
  keyframes: CameraKeyframe[],
  scrollProgress: number,
): { position: THREE.Vector3; lookAt: THREE.Vector3; fov: number } {
  if (keyframes.length === 0) {
    return { position: new THREE.Vector3(0, 5, 50), lookAt: new THREE.Vector3(0, 0, 0), fov: 28 }
  }
  if (keyframes.length === 1) {
    const kf = keyframes[0]
    const pos = kf.position || { x: 0, y: 5, z: 50 }
    const look = kf.lookAt || { x: 0, y: 0, z: 0 }
    return {
      position: new THREE.Vector3(pos.x, pos.y, pos.z),
      lookAt: new THREE.Vector3(look.x, look.y, look.z),
      fov: kf.fov,
    }
  }

  let prevIndex = 0
  for (let i = 0; i < keyframes.length; i++) {
    if (keyframes[i].scrollPosition <= scrollProgress) {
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
    }
  }

  const t = (scrollProgress - prev.scrollPosition) / (next.scrollPosition - prev.scrollPosition)
  const smoothT = t * t * (3 - 2 * t)

  const prevPos = prev.position || { x: 0, y: 5, z: 50 }
  const nextPos = next.position || { x: 0, y: 5, z: 50 }
  const prevLook = prev.lookAt || { x: 0, y: 0, z: 0 }
  const nextLook = next.lookAt || { x: 0, y: 0, z: 0 }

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
  }
}

function interpolateTextKeyframes(
  keyframes: TextKeyframe[],
  scrollProgress: number,
): { opacity: number; positionX: number; positionY: number } {
  if (keyframes.length === 0) {
    return { opacity: 0, positionX: 50, positionY: 50 }
  }
  if (keyframes.length === 1) {
    return { opacity: keyframes[0].opacity, positionX: keyframes[0].positionX, positionY: keyframes[0].positionY }
  }

  let prevIndex = 0
  for (let i = 0; i < keyframes.length; i++) {
    if (keyframes[i].scrollPosition <= scrollProgress) {
      prevIndex = i
    }
  }

  const nextIndex = Math.min(prevIndex + 1, keyframes.length - 1)
  const prev = keyframes[prevIndex]
  const next = keyframes[nextIndex]

  if (prevIndex === nextIndex) {
    return { opacity: prev.opacity, positionX: prev.positionX, positionY: prev.positionY }
  }

  const t = (scrollProgress - prev.scrollPosition) / (next.scrollPosition - prev.scrollPosition)
  const smoothT = t * t * (3 - 2 * t)

  return {
    opacity: prev.opacity + (next.opacity - prev.opacity) * smoothT,
    positionX: prev.positionX + (next.positionX - prev.positionX) * smoothT,
    positionY: prev.positionY + (next.positionY - prev.positionY) * smoothT,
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
    }
  }

  let prevIndex = 0
  for (let i = 0; i < keyframes.length; i++) {
    if (keyframes[i].scrollPosition <= scrollProgress) {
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
    }
  }

  const t = (scrollProgress - prev.scrollPosition) / (next.scrollPosition - prev.scrollPosition)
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

    window.addEventListener('keydown', handleKeyDown)
    window.addEventListener('keyup', handleKeyUp)
    gl.domElement.addEventListener('mousedown', handleMouseDown)
    gl.domElement.addEventListener('mouseup', handleMouseUp)
    gl.domElement.addEventListener('mousemove', handleMouseMove)
    gl.domElement.addEventListener('contextmenu', handleContextMenu)

    return () => {
      window.removeEventListener('keydown', handleKeyDown)
      window.removeEventListener('keyup', handleKeyUp)
      gl.domElement.removeEventListener('mousedown', handleMouseDown)
      gl.domElement.removeEventListener('mouseup', handleMouseUp)
      gl.domElement.removeEventListener('mousemove', handleMouseMove)
      gl.domElement.removeEventListener('contextmenu', handleContextMenu)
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
}: {
  scrollProgress: number
  animationConfig: AnimationConfig
  freeCameraMode: boolean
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
    const target = interpolateCameraKeyframes(animationConfig.camera.keyframes, scrollProgress)
    const damping = animationConfig.camera.damping

    currentPosition.current.lerp(target.position, damping)
    currentLookAt.current.lerp(target.lookAt, damping)

    camera.position.copy(currentPosition.current)
    camera.lookAt(currentLookAt.current)

    if (camera instanceof THREE.PerspectiveCamera) {
      camera.fov = THREE.MathUtils.lerp(camera.fov, target.fov, damping)
      camera.updateProjectionMatrix()
    }
  })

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
          if (keyframes[i].scrollPosition <= scrollProgress) {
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
}: {
  scrollProgress: number
  animationConfig: AnimationConfig
  grabMode: "watch" | "iphone" | "macbook" | null
  onPositionChange: (product: "watch" | "iphone" | "macbook", position: { x: number; y: number; z: number }) => void
  gizmoMode: string | null
  gizmoType: "translate" | "rotate"
  onGizmoChange: (productId: string, type: "position" | "rotation", value: { x: number; y: number; z: number }) => void
  lightGizmoMode: string | null
  lightGizmoType: "translate" | "rotate"
  onLightGizmoChange: (lightId: string, position: { x: number; y: number; z: number }) => void
  onLightRotationChange: (lightId: string, rotation: { x: number; y: number; z: number }) => void
  freeCameraMode: boolean
  showLightGizmos: boolean
}) {
  return (
    <>
      <FreeCameraController enabled={freeCameraMode} />
      <CameraController scrollProgress={scrollProgress} animationConfig={animationConfig} freeCameraMode={freeCameraMode} />

      {/* Dynamic lights from configuration */}
      {animationConfig.lights.map((light) => {
        if (!light.visible) return null

        const { position, rotation, intensity, color, range, decay, angle, penumbra } = interpolateLightKeyframes(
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
                castShadow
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
      />

      {/* Ground plane and shadows - controlled by project settings */}
      {(animationConfig.settings?.showGround ?? false) && (
        <>
          <HorizonPlane scrollProgress={scrollProgress} />
          <ContactShadows position={[0, -10, 0]} opacity={0.3} scale={100} blur={2.5} far={25} color="#000000" />
        </>
      )}

      <FloatingParticles count={50} />

      {/* Environment lighting - controlled by project settings */}
      {(animationConfig.settings?.useEnvironmentLighting ?? false) && <Environment preset="studio" />}

      {/* Si pas d'environment lighting, ajouter des lumières de remplissage automatiques pour éviter les faces noires */}
      {!(animationConfig.settings?.useEnvironmentLighting ?? false) && (
        <>
          {/* Lumière hémisphérique forte pour simuler le ciel */}
          <hemisphereLight
            args={["#ffffff", "#444444", 1.5]}
            position={[0, 1, 0]}
          />
          {/* Lumière directionnelle de remplissage (fill light) depuis l'avant-gauche */}
          <directionalLight
            position={[-10, 10, 10]}
            intensity={3}
            color="#ffffff"
          />
          {/* Lumière directionnelle de remplissage depuis l'avant-droite */}
          <directionalLight
            position={[10, 8, 8]}
            intensity={2}
            color="#ffffff"
          />
          {/* Lumière arrière pour éviter les silhouettes noires */}
          <directionalLight
            position={[0, 5, -15]}
            intensity={1.5}
            color="#ffffff"
          />
        </>
      )}

      {/* Add text grab helper */}
      <TextGrabHelper
        textGrabMode={null} // Placeholder for textGrabMode
        onTextPositionChange={null} // Placeholder for onTextPositionChange
        animationConfig={animationConfig}
        scrollProgress={scrollProgress}
      />
    </>
  )
}

function ContentOverlay({
  scrollProgress,
  animationConfig,
  textGrabMode,
  onTextPositionChange,
}: {
  scrollProgress: number
  animationConfig: AnimationConfig
  textGrabMode: string | null
  onTextPositionChange: (sectionId: string, position: { positionX: number; positionY: number }) => void
}) {
  const isDraggingText = useRef(false)
  const lastMousePos = useRef({ x: 0, y: 0 })

  useEffect(() => {
    if (!textGrabMode) return

    const handleMouseDown = (e: MouseEvent) => {
      isDraggingText.current = true
      lastMousePos.current = { x: e.clientX, y: e.clientY }
    }

    const handleMouseMove = (e: MouseEvent) => {
      if (!isDraggingText.current || !textGrabMode) return

      const deltaX = e.clientX - lastMousePos.current.x
      const deltaY = e.clientY - lastMousePos.current.y

      // Convert pixel deltas to percentage based on window size
      const deltaPercentX = (deltaX / window.innerWidth) * 100
      const deltaPercentY = (deltaY / window.innerHeight) * 100

      // Find the module in any section
      let foundModule: TextModule | null = null
      let foundSection: TextSection | null = null

      for (const section of animationConfig.textSections) {
        const module = (section.modules || []).find((m) => m.id === textGrabMode)
        if (module) {
          foundModule = module
          foundSection = section
          break
        }
      }

      if (foundModule && foundModule.keyframes && foundModule.keyframes.length > 0) {
        let currentKeyframeIndex = 0
        for (let i = 0; i < foundModule.keyframes.length; i++) {
          if (foundModule.keyframes[i].scrollPosition <= scrollProgress) {
            currentKeyframeIndex = i
          }
        }

        const currentKeyframe = foundModule.keyframes[currentKeyframeIndex]
        if (currentKeyframe) {
          onTextPositionChange(textGrabMode, {
            positionX: Math.max(0, Math.min(100, currentKeyframe.positionX + deltaPercentX)),
            positionY: Math.max(0, Math.min(100, currentKeyframe.positionY + deltaPercentY)),
          })
        }
      }

      lastMousePos.current = { x: e.clientX, y: e.clientY }
    }

    const handleMouseUp = () => {
      isDraggingText.current = false
    }

    window.addEventListener("mousedown", handleMouseDown)
    window.addEventListener("mousemove", handleMouseMove)
    window.addEventListener("mouseup", handleMouseUp)

    return () => {
      window.removeEventListener("mousedown", handleMouseDown)
      window.removeEventListener("mousemove", handleMouseMove)
      window.removeEventListener("mouseup", handleMouseUp)
    }
  }, [textGrabMode, animationConfig.textSections, scrollProgress, onTextPositionChange])

  return (
    <div className="fixed inset-0 pointer-events-none z-40" style={{ cursor: textGrabMode ? "grab" : "auto" }}>
      <header className="absolute top-0 left-0 right-0 p-6 md:p-8 flex justify-between items-center">
        <div className="text-xl font-semibold tracking-tight text-foreground">
          <svg className="w-6 h-6" viewBox="0 0 24 24" fill="currentColor">
            <path d="M18.71 19.5c-.83 1.24-1.71 2.45-3.05 2.47-1.34.03-1.77-.79-3.29-.79-1.53 0-2 .77-3.27.82-1.31.05-2.3-1.32-3.14-2.53C4.25 17 2.94 12.45 4.7 9.39c.87-1.52 2.43-2.48 4.12-2.51 1.28-.02 2.5.87 3.81.91.65.03 2.47.26 3.64 1.98-.09.06-2.17 1.28-2.15 3.81.03 3.02 2.65 4.03 2.68 4.04-.03.07-.42 1.44-1.38 2.83M13 3.5c.73-.83 1.94-1.46 2.94-1.5.13 1.17-.34 2.35-1.04 3.19-.69.85-1.83 1.51-2.95 1.42-.15-1.15.41-2.35 1.05-3.11z" />
          </svg>
        </div>
        <nav className="hidden md:flex items-center gap-8 text-sm font-medium text-muted-foreground">
          <span className="hover:text-foreground transition-colors cursor-pointer pointer-events-auto">Watch</span>
          <span className="hover:text-foreground transition-colors cursor-pointer pointer-events-auto">iPhone</span>
          <span className="hover:text-foreground transition-colors cursor-pointer pointer-events-auto">Mac</span>
          <span className="hover:text-foreground transition-colors cursor-pointer pointer-events-auto">Compare</span>
        </nav>
        <button className="pointer-events-auto px-5 py-2 text-sm font-medium bg-primary text-primary-foreground rounded-full hover:bg-primary/90 transition-colors">
          Shop
        </button>
      </header>

      {animationConfig.textSections.map((section) => {
        if (!section.visible) return null

        return (section.modules || []).map((module) => {
          if (!module.visible) return null
          if (!module.keyframes || module.keyframes.length === 0) return null

          const { opacity, positionX, positionY } = interpolateTextKeyframes(module.keyframes, scrollProgress)

          if (opacity < 0.01) return null

          const isGrabbing = textGrabMode === module.id

          // Determine styling based on module type
          let contentElement
          if (module.type === "title") {
            contentElement = (
              <h1 className={`text-foreground text-center ${module.fontSize || "text-6xl"} ${module.fontWeight || "font-semibold"} ${module.className || ""}`}>
                {module.content}
              </h1>
            )
          } else if (module.type === "subtitle") {
            contentElement = (
              <p className={`text-muted-foreground text-center ${module.fontSize || "text-sm"} ${module.fontWeight || "font-medium"} ${module.className || ""}`}>
                {module.content}
              </p>
            )
          } else if (module.type === "description") {
            contentElement = (
              <p className={`text-muted-foreground text-center ${module.fontSize || "text-xl"} ${module.fontWeight || "font-normal"} ${module.className || ""}`}>
                {module.content}
              </p>
            )
          } else {
            // custom type
            contentElement = (
              <div className={`text-foreground text-center ${module.fontSize || "text-base"} ${module.fontWeight || "font-normal"} ${module.className || ""}`}>
                {module.content}
              </div>
            )
          }

          return (
            <div
              key={module.id}
              className={`absolute max-w-xl transition-none px-8 ${isGrabbing ? "ring-2 ring-primary ring-offset-2 rounded-lg" : ""}`}
              style={{
                opacity: Math.max(0, Math.min(1, opacity)),
                left: `${positionX}%`,
                top: `${positionY}%`,
                transform: `translate(-50%, -50%)`,
              }}
            >
              {contentElement}
            </div>
          )
        })
      })}

      {scrollProgress < 0.06 && (
        <div
          className="absolute bottom-12 left-1/2 -translate-x-1/2 flex flex-col items-center gap-3 animate-bounce"
          style={{ opacity: 1 - scrollProgress * 16 }}
        >
          <span className="text-xs tracking-widest text-muted-foreground font-medium uppercase">Scroll to explore</span>
          <svg className="w-5 h-5 text-muted-foreground" fill="none" stroke="currentColor" viewBox="0 0 24 24">
            <path strokeLinecap="round" strokeLinejoin="round" strokeWidth={1.5} d="M19 14l-7 7m0 0l-7-7m7 7V3" />
          </svg>
        </div>
      )}

      <div className="absolute bottom-10 left-10">
        <span className="text-3xl font-semibold text-foreground tabular-nums">
          0
          {Math.min(
            Math.floor(scrollProgress * animationConfig.textSections.length) + 1,
            animationConfig.textSections.length,
          )}
        </span>
        <span className="text-muted-foreground text-sm ml-1">/0{animationConfig.textSections.length}</span>
      </div>
    </div>
  )
}

function ScrollIndicator({ progress, sections }: { progress: number; sections: string[] }) {
  const currentSection = Math.min(Math.floor(progress * sections.length), sections.length - 1)

  return (
    <div className="fixed right-8 top-1/2 -translate-y-1/2 z-50 flex flex-col gap-4">
      {sections.map((name, i) => (
        <div key={i} className="flex items-center gap-3">
          <span
            className={`text-xs font-medium transition-all duration-500 ${
              i === currentSection ? "text-foreground opacity-100" : "text-muted-foreground opacity-0"
            }`}
          >
            {name}
          </span>
          <div
            className={`w-2 h-2 rounded-full transition-all duration-500 ${
              progress >= i / sections.length ? "bg-foreground scale-110" : "bg-muted-foreground/30"
            }`}
          />
        </div>
      ))}
    </div>
  )
}

// Define TextGrabHelper component
function TextGrabHelper({
  textGrabMode,
  onTextPositionChange,
  animationConfig,
  scrollProgress,
}: {
  textGrabMode: string | null
  onTextPositionChange: ((sectionId: string, position: { positionX: number; positionY: number }) => void) | null
  animationConfig: AnimationConfig
  scrollProgress: number
}) {
  const { camera, gl, raycaster, pointer } = useThree()
  const planeRef = useRef(new THREE.Plane(new THREE.Vector3(0, 0, 1), 0))
  const intersectionPoint = useRef(new THREE.Vector3())
  const isDragging = useRef(false)
  const lastPosition = useRef(new THREE.Vector3())

  useEffect(() => {
    if (!textGrabMode) return

    const handlePointerDown = (e: PointerEvent) => {
      if (e.button !== 0) return
      isDragging.current = true

      const cameraDirection = new THREE.Vector3()
      camera.getWorldDirection(cameraDirection)
      planeRef.current.setFromNormalAndCoplanarPoint(cameraDirection.negate(), new THREE.Vector3(0, 0, 0))

      raycaster.setFromCamera(pointer, camera)
      raycaster.ray.intersectPlane(planeRef.current, lastPosition.current)
    }

    const handlePointerMove = (e: PointerEvent) => {
      if (!isDragging.current || !textGrabMode) return

      const rect = gl.domElement.getBoundingClientRect()
      const x = ((e.clientX - rect.left) / rect.width) * 2 - 1
      const y = -((e.clientY - rect.top) / rect.height) * 2 + 1

      raycaster.setFromCamera(new THREE.Vector2(x, y), camera)

      if (raycaster.ray.intersectPlane(planeRef.current, intersectionPoint.current)) {
        const delta = intersectionPoint.current.clone().sub(lastPosition.current)

        // Find module in any section
        let foundModule: TextModule | null = null
        for (const section of animationConfig.textSections) {
          const module = (section.modules || []).find((m) => m.id === textGrabMode)
          if (module) {
            foundModule = module
            break
          }
        }

        if (foundModule && foundModule.keyframes && foundModule.keyframes.length > 0 && onTextPositionChange) {
          let currentKeyframeIndex = 0
          for (let i = 0; i < foundModule.keyframes.length; i++) {
            if (foundModule.keyframes[i].scrollPosition <= scrollProgress) {
              currentKeyframeIndex = i
            }
          }

          const currentKeyframe = foundModule.keyframes[currentKeyframeIndex]
          if (currentKeyframe) {
            onTextPositionChange(textGrabMode, {
              positionX: currentKeyframe.positionX,
              positionY: currentKeyframe.positionY + delta.y * 10, // Scale delta for better control
            })
          }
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
  }, [textGrabMode, camera, gl, raycaster, pointer, animationConfig, scrollProgress, onTextPositionChange])

  return null
}

export function ScrollExperience() {
  const containerRef = useRef<HTMLDivElement>(null)
  const [scrollProgress, setScrollProgress] = useState(0)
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
              scrollPosition: 0,
              position: { x: 0, y: 10, z: 0 },
              intensity: 1,
              color: "#ffffff",
            },
          ],
        }
      }
      return light
    })
    return config
  })
  const [editorScroll, setEditorScroll] = useState(0)
  const [useEditorScroll, setUseEditorScroll] = useState(false)
  const [grabMode, setGrabMode] = useState<string | null>(null)
  const [textGrabMode, setTextGrabMode] = useState<string | null>(null)
  const [gizmoMode, setGizmoMode] = useState<string | null>(null)
  const [gizmoType, setGizmoType] = useState<"translate" | "rotate">("translate")
  const [lightGizmoMode, setLightGizmoMode] = useState<string | null>(null)
  const [lightGizmoType, setLightGizmoType] = useState<"translate" | "rotate">("translate")
  const [freeCameraMode, setFreeCameraMode] = useState(false)
  const [showLightGizmos, setShowLightGizmos] = useState(true)

  // Auto-scan models on mount if products are empty
  useEffect(() => {
    const scanAndLoadModels = async () => {
      if (Object.keys(animationConfig.products).length > 0) return // Already has products

      try {
        const modelsPath = animationConfig.settings.modelsPath || "/models"
        const cleanPath = modelsPath.replace(/^\/editeur/, '')
        const response = await fetch(`/api/scan-models?path=${encodeURIComponent(cleanPath)}`)

        if (!response.ok) {
          console.error("Failed to scan models:", response.status)
          return
        }

        const models = await response.json()
        console.log(`[ScrollExperience] Auto-loaded ${models.length} models`)

        // Auto-add all scanned models as products
        const newProducts: any = {}
        models.forEach((model: any, index: number) => {
          const productId = `product-${model.id}`
          // Position objects in front of camera (camera is at [0, 8, 55])
          // Spread them horizontally with spacing
          const spacing = 8; // Space between objects
          const xPosition = (index - (models.length - 1) / 2) * spacing;

          newProducts[productId] = {
            name: model.name,
            modelUrl: model.url,
            visible: true,
            doubleSided: true,
            keyframes: [
              {
                id: `${productId}-kf-1`,
                scrollPosition: 0,
                position: { x: xPosition, y: 0, z: 0 }, // Spread horizontally in front of camera
                rotation: { x: 0, y: 0, z: 0 },
                scale: 1,
                opacity: 1,
              }
            ]
          }
        })

        setAnimationConfig((prev) => ({
          ...prev,
          products: newProducts,
          settings: {
            ...prev.settings,
            availableModels: models,
          }
        }))
      } catch (error) {
        console.error("[ScrollExperience] Error auto-loading models:", error)
      }
    }

    scanAndLoadModels()
  }, []) // Run once on mount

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
    setScrollProgress(value)
  }

  useEffect(() => {
    const handleWheel = () => {
      setUseEditorScroll(false)
    }
    window.addEventListener("wheel", handleWheel, { passive: true })
    return () => window.removeEventListener("wheel", handleWheel)
  }, [])

  const handleGrabPositionChange = useCallback(
    (product: string, position: { x: number; y: number; z: number }) => {
      setAnimationConfig((prev) => {
        if (!prev.products[product]?.keyframes) return prev

        const keyframes = [...prev.products[product].keyframes]

        let currentKeyframeIndex = 0
        for (let i = 0; i < keyframes.length; i++) {
          if (keyframes[i].scrollPosition <= scrollProgress) {
            currentKeyframeIndex = i
          }
        }

        keyframes[currentKeyframeIndex] = {
          ...keyframes[currentKeyframeIndex],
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
    [scrollProgress],
  )

  const handleTextPositionChange = useCallback(
    (moduleId: string, position: { positionX: number; positionY: number }) => {
      setAnimationConfig((prev) => {
        // Find the module in sections
        const newSections = prev.textSections.map((section) => {
          const moduleIndex = (section.modules || []).findIndex((m) => m.id === moduleId)
          if (moduleIndex === -1) return section

          const module = section.modules![moduleIndex]
          const keyframes = [...module.keyframes]

          let currentKeyframeIndex = 0
          for (let i = 0; i < keyframes.length; i++) {
            if (keyframes[i].scrollPosition <= scrollProgress) {
              currentKeyframeIndex = i
            }
          }

          keyframes[currentKeyframeIndex] = {
            ...keyframes[currentKeyframeIndex],
            positionX: position.positionX,
            positionY: position.positionY,
          }

          const newModules = [...section.modules!]
          newModules[moduleIndex] = {
            ...module,
            keyframes,
          }

          return {
            ...section,
            modules: newModules,
          }
        })

        return {
          ...prev,
          textSections: newSections,
        }
      })
    },
    [scrollProgress],
  )

  const handleGizmoChange = useCallback(
    (productId: string, type: "position" | "rotation", value: { x: number; y: number; z: number }) => {
      setAnimationConfig((prev) => {
        const product = prev.products[productId]
        if (!product) return prev

        const keyframes = [...product.keyframes]
        let currentKeyframeIndex = 0
        for (let i = 0; i < keyframes.length; i++) {
          if (keyframes[i].scrollPosition <= scrollProgress) {
            currentKeyframeIndex = i
          }
        }

        if (type === "position") {
          keyframes[currentKeyframeIndex] = {
            ...keyframes[currentKeyframeIndex],
            position: value,
          }
        } else {
          keyframes[currentKeyframeIndex] = {
            ...keyframes[currentKeyframeIndex],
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
    [scrollProgress],
  )

  const handleLightGizmoChange = useCallback(
    (lightId: string, position: { x: number; y: number; z: number }) => {
      setAnimationConfig((prev) => {
        const newLights = prev.lights.map((light) => {
          if (light.id !== lightId) return light

          const keyframes = [...light.keyframes]
          let currentKeyframeIndex = 0
          for (let i = 0; i < keyframes.length; i++) {
            if (keyframes[i].scrollPosition <= scrollProgress) {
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
            if (keyframes[i].scrollPosition <= scrollProgress) {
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

  const sectionNames = animationConfig.textSections.filter((s) => s.visible).map((s) => s.name)

  return (
    <div ref={containerRef} className="h-[600vh] relative">
      <div className="fixed inset-0 z-0" style={{ cursor: grabMode ? "grab" : "auto" }}>
        <Canvas camera={{ position: [0, 8, 55], fov: 28 }} dpr={[1, 2]}>
          <color attach="background" args={["#fafafa"]} />
          <Scene
            scrollProgress={scrollProgress}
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
          />
        </Canvas>
      </div>

      <AnimationEditor
        config={animationConfig}
        onConfigChange={setAnimationConfig}
        currentScroll={scrollProgress}
        onScrollChange={handleEditorScrollChange}
        grabMode={grabMode}
        onGrabModeChange={setGrabMode}
        textGrabMode={textGrabMode}
        onTextGrabModeChange={setTextGrabMode}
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
      />

      <ContentOverlay
        scrollProgress={scrollProgress}
        animationConfig={animationConfig}
        textGrabMode={textGrabMode}
        onTextPositionChange={handleTextPositionChange}
      />
      <ScrollIndicator progress={scrollProgress} sections={sectionNames} />

      {grabMode && (
        <div className="fixed bottom-4 left-1/2 -translate-x-1/2 z-[101] bg-primary text-primary-foreground px-4 py-2 rounded-full text-sm font-medium shadow-lg">
          Grab mode: {grabMode} - Click and drag to move
        </div>
      )}

      {textGrabMode && (
        <div className="fixed bottom-4 left-1/2 -translate-x-1/2 z-[101] bg-cyan-500 text-white px-4 py-2 rounded-full text-sm font-medium shadow-lg">
          Text grab mode - Click and drag to move text
        </div>
      )}
    </div>
  )
}
