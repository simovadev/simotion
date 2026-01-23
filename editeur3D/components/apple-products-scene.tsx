"use client"

import type React from "react"

import { useRef, Suspense, useMemo } from "react"
import { useFrame } from "@react-three/fiber"
import { useGLTF, TransformControls } from "@react-three/drei"
import * as THREE from "three"
import type { AnimationConfig, ProductKeyframe } from "./animation-editor"
import { GizmoOverlay } from "./scroll-experience"

const APPLE_WATCH_URL = "/models/apple_watch_series_11.glb"
const IPHONE_URL = "/models/iphone_17_air.glb"
const MACBOOK_URL = "/models/apple_macbook_pro.glb"

// Interpolate between keyframes
function interpolateKeyframes<T extends { progress: number }>(
  keyframes: T[],
  scrollProgress: number,
): { prev: T; next: T; t: number } | null {
  if (keyframes.length === 0) return null
  if (keyframes.length === 1) return { prev: keyframes[0], next: keyframes[0], t: 0 }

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
    return { prev, next, t: 0 }
  }

  const t = (scrollProgress - prev.progress) / (next.progress - prev.progress)
  return { prev, next, t: Math.max(0, Math.min(1, t)) }
}

function smoothstep(t: number): number {
  return t * t * (3 - 2 * t)
}

function lerpVec3(
  a: { x: number; y: number; z: number },
  b: { x: number; y: number; z: number },
  t: number,
): { x: number; y: number; z: number } {
  const st = smoothstep(t)
  return {
    x: a.x + (b.x - a.x) * st,
    y: a.y + (b.y - a.y) * st,
    z: a.z + (b.z - a.z) * st,
  }
}

function lerp(a: number, b: number, t: number): number {
  return a + (b - a) * smoothstep(t)
}

function degToRad(deg: number): number {
  return (deg * Math.PI) / 180
}

interface ProductModelProps {
  url: string
  groupRef: React.RefObject<THREE.Group>
  config: {
    position: { x: number; y: number; z: number }
    rotation: { x: number; y: number; z: number }
    scale: number
    opacity: number
  }
  visible: boolean
  damping: number
  flipX?: boolean
  useWorldRotation?: boolean
  doubleSided?: boolean
}

function ProductModel({
  url,
  groupRef,
  config,
  visible,
  damping,
  flipX = false,
  useWorldRotation = true,
  doubleSided = true,
}: ProductModelProps) {
  const { scene } = useGLTF(url)
  const targetEuler = useRef(new THREE.Euler(0, 0, 0, "XYZ"))
  const currentEuler = useRef(new THREE.Euler(0, 0, 0, "XYZ"))

  const clonedScene = useMemo(() => {
    const clone = scene.clone()
    clone.traverse((child) => {
      // Configure all objects to be on layer 0 (scene objects, not gizmos)
      child.layers.set(0)

      if (child instanceof THREE.Mesh) {
        child.material = child.material.clone()
        child.material.transparent = true
        child.material.side = doubleSided ? THREE.DoubleSide : THREE.FrontSide

        // PBR Material Optimization for better lighting
        if (child.material instanceof THREE.MeshStandardMaterial || child.material instanceof THREE.MeshPhysicalMaterial) {
          // Adjust roughness for very metallic materials (they tend to be too dark)
          if (child.material.metalness > 0.7 && child.material.roughness < 0.3) {
            // Very metallic + very smooth = very dark with only specular highlights
            // Increase roughness slightly to allow more diffuse reflection
            child.material.roughness = Math.max(child.material.roughness, 0.3)
          }

          // Increase environment map intensity for better ambient lighting
          child.material.envMapIntensity = child.material.envMapIntensity ? child.material.envMapIntensity * 2 : 2
        }

        // Enable shadows
        child.castShadow = true
        child.receiveShadow = true

        child.material.needsUpdate = true
      }
    })
    return clone
  }, [scene, doubleSided])

  useFrame(() => {
    if (!groupRef.current) return

    // Smooth damping for position
    groupRef.current.position.x = THREE.MathUtils.lerp(groupRef.current.position.x, config.position.x, damping)
    groupRef.current.position.y = THREE.MathUtils.lerp(groupRef.current.position.y, config.position.y, damping)
    groupRef.current.position.z = THREE.MathUtils.lerp(groupRef.current.position.z, config.position.z, damping)

    // Config rotation is now in degrees, convert to radians
    const targetRotX = degToRad(config.rotation.x)
    const targetRotY = degToRad(config.rotation.y)
    const targetRotZ = degToRad(config.rotation.z)

    if (useWorldRotation) {
      // Set target euler in world space (XYZ order means X applied first, then Y, then Z)
      targetEuler.current.set(targetRotX, targetRotY, targetRotZ, "XYZ")

      // Lerp each euler angle independently for smooth world-space rotation
      currentEuler.current.x = THREE.MathUtils.lerp(currentEuler.current.x, targetEuler.current.x, damping)
      currentEuler.current.y = THREE.MathUtils.lerp(currentEuler.current.y, targetEuler.current.y, damping)
      currentEuler.current.z = THREE.MathUtils.lerp(currentEuler.current.z, targetEuler.current.z, damping)

      // Apply rotation
      groupRef.current.rotation.set(currentEuler.current.x, currentEuler.current.y, currentEuler.current.z, "XYZ")
    } else {
      // Original local-space lerp
      groupRef.current.rotation.x = THREE.MathUtils.lerp(groupRef.current.rotation.x, targetRotX, damping)
      groupRef.current.rotation.y = THREE.MathUtils.lerp(groupRef.current.rotation.y, targetRotY, damping)
      groupRef.current.rotation.z = THREE.MathUtils.lerp(groupRef.current.rotation.z, targetRotZ, damping)
    }

    // Scale
    groupRef.current.scale.x = THREE.MathUtils.lerp(
      groupRef.current.scale.x,
      flipX ? -config.scale : config.scale,
      damping,
    )
    groupRef.current.scale.y = THREE.MathUtils.lerp(groupRef.current.scale.y, config.scale, damping)
    groupRef.current.scale.z = THREE.MathUtils.lerp(groupRef.current.scale.z, config.scale, damping)

    // Update material opacity
    clonedScene.traverse((child) => {
      if (child instanceof THREE.Mesh && child.material) {
        child.material.opacity = THREE.MathUtils.lerp(child.material.opacity, config.opacity, damping)
        child.material.needsUpdate = true
      }
    })
  })

  if (!visible) return null

  return (
    <group ref={groupRef}>
      <primitive object={clonedScene} />
    </group>
  )
}

function LoadingFallback() {
  const ref = useRef<THREE.Mesh>(null)
  useFrame((state) => {
    if (ref.current) {
      ref.current.rotation.y = state.clock.elapsedTime * 0.5
    }
  })
  return (
    <mesh ref={ref}>
      <boxGeometry args={[1, 1.2, 0.3]} />
      <meshStandardMaterial color="#1d1d1f" metalness={0.8} roughness={0.2} />
    </mesh>
  )
}

interface AppleProductsSceneProps {
  scrollProgress: number
  animationConfig: AnimationConfig
  gizmoMode?: string | null // productId to show gizmo for
  gizmoType?: "translate" | "rotate" // type of gizmo
  onGizmoChange?: (productId: string, type: "position" | "rotation", value: { x: number; y: number; z: number }) => void
}

export function AppleProductsScene({
  scrollProgress,
  animationConfig,
  gizmoMode = null,
  gizmoType = "translate",
  onGizmoChange
}: AppleProductsSceneProps) {
  const watchRef = useRef<THREE.Group>(null)
  const iphoneRef = useRef<THREE.Group>(null)
  const macRef = useRef<THREE.Group>(null)

  const damping = animationConfig.globalDamping

  const getProductConfig = (keyframes: ProductKeyframe[]): ProductModelProps["config"] => {
    const interp = interpolateKeyframes(keyframes, scrollProgress)
    if (!interp) {
      return { position: { x: 0, y: 0, z: 0 }, rotation: { x: 0, y: 0, z: 0 }, scale: 1, opacity: 0 }
    }

    const defaultPos = { x: 0, y: 0, z: 0 }
    const defaultRot = { x: 0, y: 0, z: 0 }
    const prevPos = interp.prev.position || defaultPos
    const nextPos = interp.next.position || defaultPos
    const prevRot = interp.prev.rotation || defaultRot
    const nextRot = interp.next.rotation || defaultRot

    return {
      position: lerpVec3(prevPos, nextPos, interp.t),
      rotation: lerpVec3(prevRot, nextRot, interp.t),
      scale: lerp(interp.prev.scale ?? 1, interp.next.scale ?? 1, interp.t),
      opacity: lerp(interp.prev.opacity ?? 1, interp.next.opacity ?? 1, interp.t),
    }
  }

  // Check if products exist before accessing keyframes
  const watchConfig = animationConfig.products.watch?.keyframes
    ? getProductConfig(animationConfig.products.watch.keyframes)
    : { position: { x: 0, y: 0, z: 0 }, rotation: { x: 0, y: 0, z: 0 }, scale: 1, opacity: 0 }
  const iphoneConfig = animationConfig.products.iphone?.keyframes
    ? getProductConfig(animationConfig.products.iphone.keyframes)
    : { position: { x: 0, y: 0, z: 0 }, rotation: { x: 0, y: 0, z: 0 }, scale: 1, opacity: 0 }
  const macConfig = animationConfig.products.macbook?.keyframes
    ? getProductConfig(animationConfig.products.macbook.keyframes)
    : { position: { x: 0, y: 0, z: 0 }, rotation: { x: 0, y: 0, z: 0 }, scale: 1, opacity: 0 }

  // Get ref for the product that has gizmo active
  const getActiveRef = (productId: string) => {
    if (productId === "watch") return watchRef
    if (productId === "iphone") return iphoneRef
    if (productId === "macbook") return macRef
    return null
  }

  const activeRef = gizmoMode ? getActiveRef(gizmoMode) : null

  return (
    <Suspense fallback={<LoadingFallback />}>
      <ProductModel
        url={APPLE_WATCH_URL}
        groupRef={watchRef}
        config={watchConfig}
        visible={animationConfig.products.watch?.visible !== false && watchConfig.opacity > 0.01}
        damping={damping}
        flipX={true}
        useWorldRotation={animationConfig.useWorldRotation}
        doubleSided={animationConfig.products.watch?.doubleSided !== false}
      />

      <ProductModel
        url={IPHONE_URL}
        groupRef={iphoneRef}
        config={iphoneConfig}
        visible={animationConfig.products.iphone?.visible !== false && iphoneConfig.opacity > 0.01}
        damping={damping}
        useWorldRotation={animationConfig.useWorldRotation}
        doubleSided={animationConfig.products.iphone?.doubleSided !== false}
      />

      <ProductModel
        url={MACBOOK_URL}
        groupRef={macRef}
        config={macConfig}
        visible={animationConfig.products.macbook?.visible !== false && macConfig.opacity > 0.01}
        damping={damping}
        useWorldRotation={animationConfig.useWorldRotation}
        doubleSided={animationConfig.products.macbook?.doubleSided !== false}
      />

      {/* Transform Controls Gizmo - Rendered on layer 1 without post-processing */}
      {gizmoMode && activeRef?.current && onGizmoChange && (
        <GizmoOverlay>
          <TransformControls
            object={activeRef.current}
            mode={gizmoType}
            onObjectChange={() => {
              if (!activeRef.current) return

              if (gizmoType === "translate") {
                onGizmoChange(gizmoMode, "position", {
                  x: activeRef.current.position.x,
                  y: activeRef.current.position.y,
                  z: activeRef.current.position.z,
                })
              } else if (gizmoType === "rotate") {
                // Convert radians to degrees
                onGizmoChange(gizmoMode, "rotation", {
                  x: THREE.MathUtils.radToDeg(activeRef.current.rotation.x),
                  y: THREE.MathUtils.radToDeg(activeRef.current.rotation.y),
                  z: THREE.MathUtils.radToDeg(activeRef.current.rotation.z),
                })
              }
            }}
          />
        </GizmoOverlay>
      )}
    </Suspense>
  )
}

useGLTF.preload(APPLE_WATCH_URL)
useGLTF.preload(IPHONE_URL)
useGLTF.preload(MACBOOK_URL)
