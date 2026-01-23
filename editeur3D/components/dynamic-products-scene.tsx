"use client"

import { useRef, Suspense, useEffect } from "react"
import { useFrame, useLoader } from "@react-three/fiber"
import { GLTFLoader } from "three/examples/jsm/loaders/GLTFLoader.js"
import { TransformControls } from "@react-three/drei"
import * as THREE from "three"
import type { AnimationConfig, ProductKeyframe } from "./animation-editor"
import { GizmoOverlay } from "./scroll-experience"

function LoadingFallback() {
  return (
    <mesh>
      <boxGeometry args={[1, 1, 1]} />
      <meshStandardMaterial color="#888888" wireframe />
    </mesh>
  )
}

function interpolateProductKeyframes(
  keyframes: ProductKeyframe[],
  scrollProgress: number,
): { prev: ProductKeyframe; next: ProductKeyframe; t: number } {
  const defaultKf: ProductKeyframe = {
    id: "default",
    progress: 0,
    position: { x: 0, y: 0, z: 0 },
    rotation: { x: 0, y: 0, z: 0 },
    scale: 1,
    opacity: 1,
  }

  if (keyframes.length === 0) {
    return { prev: defaultKf, next: defaultKf, t: 0 }
  }

  if (keyframes.length === 1) {
    const kf = keyframes[0]
    const safeKf: ProductKeyframe = {
      ...defaultKf,
      ...kf,
      position: kf.position || defaultKf.position,
      rotation: kf.rotation || defaultKf.rotation,
    }
    return { prev: safeKf, next: safeKf, t: 0 }
  }

  let prevIndex = 0
  for (let i = 0; i < keyframes.length; i++) {
    if (keyframes[i].progress <= scrollProgress) {
      prevIndex = i
    }
  }

  const nextIndex = Math.min(prevIndex + 1, keyframes.length - 1)
  const prevRaw = keyframes[prevIndex]
  const nextRaw = keyframes[nextIndex]

  // Ensure position and rotation exist
  const prev: ProductKeyframe = {
    ...defaultKf,
    ...prevRaw,
    position: prevRaw.position || defaultKf.position,
    rotation: prevRaw.rotation || defaultKf.rotation,
  }
  const next: ProductKeyframe = {
    ...defaultKf,
    ...nextRaw,
    position: nextRaw.position || defaultKf.position,
    rotation: nextRaw.rotation || defaultKf.rotation,
  }

  if (prevIndex === nextIndex) {
    return { prev, next, t: 0 }
  }

  const t = (scrollProgress - prev.progress) / (next.progress - prev.progress)
  return { prev, next, t: Math.min(Math.max(t, 0), 1) }
}

// Helper: Interpolate rotation using quaternion SLERP instead of Euler LERP
function interpolateRotationSlerp(
  rotA: { x: number; y: number; z: number }, // degrees
  rotB: { x: number; y: number; z: number }, // degrees
  t: number
): { x: number; y: number; z: number } {
  // Detect continuous rotation (when angle difference > 180°)
  // For continuous rotation (like spinning planets), use linear interpolation
  const deltaX = Math.abs(rotB.x - rotA.x)
  const deltaY = Math.abs(rotB.y - rotA.y)
  const deltaZ = Math.abs(rotB.z - rotA.z)

  const isContinuousRotation = deltaX > 180 || deltaY > 180 || deltaZ > 180

  if (isContinuousRotation) {
    // Linear interpolation for continuous rotation
    // This allows rotations beyond 360° (e.g., 0° → 720° for two full rotations)
    return {
      x: rotA.x + (rotB.x - rotA.x) * t,
      y: rotA.y + (rotB.y - rotA.y) * t,
      z: rotA.z + (rotB.z - rotA.z) * t,
    }
  }

  // For normal rotations (< 180° difference), use SLERP
  // Convert Euler degrees to Quaternions
  const eulerA = new THREE.Euler(
    THREE.MathUtils.degToRad(rotA.x),
    THREE.MathUtils.degToRad(rotA.y),
    THREE.MathUtils.degToRad(rotA.z),
    'XYZ'
  )
  const quatA = new THREE.Quaternion().setFromEuler(eulerA)

  const eulerB = new THREE.Euler(
    THREE.MathUtils.degToRad(rotB.x),
    THREE.MathUtils.degToRad(rotB.y),
    THREE.MathUtils.degToRad(rotB.z),
    'XYZ'
  )
  const quatB = new THREE.Quaternion().setFromEuler(eulerB)

  // Spherical linear interpolation (SLERP)
  const quatResult = new THREE.Quaternion().slerpQuaternions(quatA, quatB, t)

  // Convert back to Euler degrees
  const eulerResult = new THREE.Euler().setFromQuaternion(quatResult, 'XYZ')

  return {
    x: THREE.MathUtils.radToDeg(eulerResult.x),
    y: THREE.MathUtils.radToDeg(eulerResult.y),
    z: THREE.MathUtils.radToDeg(eulerResult.z)
  }
}

function lerp(a: number, b: number, t: number): number {
  return a + (b - a) * t
}

function lerpVec3(a: { x: number; y: number; z: number }, b: { x: number; y: number; z: number }, t: number) {
  return {
    x: lerp(a.x, b.x, t),
    y: lerp(a.y, b.y, t),
    z: lerp(a.z, b.z, t),
  }
}

interface ProductModelProps {
  url: string
  config: {
    position: { x: number; y: number; z: number }
    rotation: { x: number; y: number; z: number }
    scale: number
    opacity: number
  }
  visible: boolean
  damping: number
  groupRef: React.RefObject<THREE.Group>
  activeGizmoType?: "translate" | "rotate" | null
}

function ProductModel({ url, config, visible, damping, groupRef, activeGizmoType = null }: ProductModelProps) {
  const gltf = useLoader(GLTFLoader, url)
  const clonedSceneRef = useRef<THREE.Group | null>(null)

  // Clone scene once and keep reference
  useEffect(() => {
    const cloned = gltf.scene.clone()
    clonedSceneRef.current = cloned

    // Set up initial geometry and material properties
    cloned.traverse((child) => {
      // Configure all objects to be on layer 0 (scene objects, not gizmos)
      child.layers.set(0)

      if (child instanceof THREE.Mesh) {
        // Clone geometry to avoid affecting original
        if (child.geometry) {
          child.geometry = child.geometry.clone()

          // Si pas de normales, calculez-les automatiquement
          if (!child.geometry.attributes.normal) {
            child.geometry.computeVertexNormals()
          }
        }

        // Clone material to avoid affecting original
        if (child.material) {
          if (Array.isArray(child.material)) {
            child.material = child.material.map((mat) => mat.clone())
          } else {
            child.material = child.material.clone()
          }
        }

        // Set proper face culling and transparency for all materials
        if (child.material) {
          const materials = Array.isArray(child.material) ? child.material : [child.material]

          materials.forEach((mat) => {
            // Use DoubleSide for all materials to handle models with mixed geometry
            mat.side = THREE.DoubleSide
            mat.depthTest = true

            // Handle transparency properly
            // Check if material has transparency (opacity < 1 or alphaMap or transmission)
            const isTransparent =
              mat.opacity < 1 ||
              mat.transparent === true ||
              mat.alphaMap !== null ||
              (mat as any).transmission > 0 // Glass/transmission materials

            if (isTransparent) {
              // Enable transparency
              mat.transparent = true

              // For highly transparent materials (like glass), disable depth write
              // to prevent z-fighting issues
              if (mat.opacity < 0.99) {
                mat.depthWrite = false
              } else {
                mat.depthWrite = true
              }

              // Use proper blending for transparency
              mat.blending = THREE.NormalBlending

              // Set proper render order - transparent objects should render after opaque ones
              child.renderOrder = 999
            } else {
              // Opaque materials
              mat.transparent = false
              mat.depthWrite = true
            }

            // PBR Material Optimization for better lighting
            if (mat instanceof THREE.MeshStandardMaterial || mat instanceof THREE.MeshPhysicalMaterial) {
              // Adjust roughness for very metallic materials (they tend to be too dark)
              if (mat.metalness > 0.7 && mat.roughness < 0.3) {
                // Very metallic + very smooth = very dark with only specular highlights
                // Increase roughness slightly to allow more diffuse reflection
                mat.roughness = Math.max(mat.roughness, 0.3)
              }

              // Increase environment map intensity for better ambient lighting
              mat.envMapIntensity = mat.envMapIntensity ? mat.envMapIntensity * 2 : 2
            }

            // Enable shadows
            child.castShadow = true
            child.receiveShadow = true

            mat.needsUpdate = true
          })
        }
      }
    })

    // Normalize model size - make all models the same size regardless of their original scale
    const box = new THREE.Box3().setFromObject(cloned)
    const size = box.getSize(new THREE.Vector3())
    const maxDim = Math.max(size.x, size.y, size.z)

    // Target size for all models (adjust this value to change base size)
    const targetSize = 2.0
    const scale = targetSize / maxDim

    // Apply normalization scale
    cloned.scale.multiplyScalar(scale)

    // Center the model at origin
    const center = box.getCenter(new THREE.Vector3())
    cloned.position.sub(center.multiplyScalar(scale))

    // Add to group
    if (groupRef.current) {
      groupRef.current.clear()
      groupRef.current.add(cloned)
    }
  }, [gltf.scene, groupRef])

  useFrame(() => {
    if (!groupRef.current) return

    // Si le gizmo translate est actif, ne pas modifier la position
    // Si le gizmo rotate est actif, ne pas modifier la rotation
    // Sinon, appliquer le damping normal
    if (activeGizmoType !== "translate") {
      groupRef.current.position.lerp(new THREE.Vector3(config.position.x, config.position.y, config.position.z), damping)
    }

    if (activeGizmoType !== "rotate") {
      // Convert degrees to radians for Three.js
      const targetRotationX = THREE.MathUtils.degToRad(config.rotation.x)
      const targetRotationY = THREE.MathUtils.degToRad(config.rotation.y)
      const targetRotationZ = THREE.MathUtils.degToRad(config.rotation.z)

      // For continuous rotation (large angles), we need special handling
      // Detect if this is a continuous rotation by checking if target is far from current
      const currentX = groupRef.current.rotation.x
      const currentY = groupRef.current.rotation.y
      const currentZ = groupRef.current.rotation.z

      // Helper function to lerp angles correctly
      const lerpAngle = (current: number, target: number, alpha: number): number => {
        // Calculate the shortest delta between angles
        let delta = target - current

        // If delta is very large (> π), it's likely a continuous rotation
        // Don't wrap it - allow angles beyond 2π
        if (Math.abs(delta) <= Math.PI) {
          // Normal rotation - use shortest path with wrapping
          if (delta > Math.PI) delta -= 2 * Math.PI
          if (delta < -Math.PI) delta += 2 * Math.PI
        }
        // For continuous rotation (|delta| > π), use direct interpolation

        return current + delta * alpha
      }

      groupRef.current.rotation.x = lerpAngle(currentX, targetRotationX, damping)
      groupRef.current.rotation.y = lerpAngle(currentY, targetRotationY, damping)
      groupRef.current.rotation.z = lerpAngle(currentZ, targetRotationZ, damping)
    }

    groupRef.current.scale.setScalar(THREE.MathUtils.lerp(groupRef.current.scale.x, config.scale, damping))

    // Update material properties
    // If visible is false, force opacity to 0 regardless of keyframes
    const targetOpacity = visible ? config.opacity : 0

    if (clonedSceneRef.current) {
      clonedSceneRef.current.traverse((child) => {
        if (child instanceof THREE.Mesh && child.material) {
          if (Array.isArray(child.material)) {
            child.material.forEach((mat) => {
              mat.transparent = true
              mat.opacity = THREE.MathUtils.lerp(mat.opacity || 1, targetOpacity, damping)
            })
          } else {
            child.material.transparent = true
            child.material.opacity = THREE.MathUtils.lerp(child.material.opacity || 1, targetOpacity, damping)
          }
        }
      })
    }
  })

  return <group ref={groupRef} />
}

export function DynamicProductsScene({
  scrollProgress,
  animationConfig,
  gizmoMode,
  gizmoType,
  onGizmoChange,
  selectedKeyframeIndex,
  timelineFilter,
}: {
  scrollProgress: number
  animationConfig: AnimationConfig
  gizmoMode: string | null
  gizmoType: "translate" | "rotate"
  onGizmoChange?: (productId: string, type: "position" | "rotation", value: { x: number; y: number; z: number }) => void
  selectedKeyframeIndex?: { [productId: string]: number | null }
  timelineFilter?: string
}) {
  const damping = 0.1

  // Create refs for all products dynamically
  const productRefs = useRef<{ [key: string]: React.RefObject<THREE.Group> }>({})

  // Get product configurations
  const productConfigs: { [key: string]: any } = {}
  Object.entries(animationConfig.products).forEach(([productId, product]) => {
    if (!product?.keyframes || product.keyframes.length === 0) {
      console.log(`[DynamicProductsScene] Skipping ${productId}: no keyframes`)
      return
    }

    if (!productRefs.current[productId]) {
      productRefs.current[productId] = { current: null }
    }

    // Si le gizmo est actif sur ce produit ET qu'une keyframe est sélectionnée,
    // utiliser les valeurs exactes de la keyframe au lieu de l'interpolation
    const selectedIdx = selectedKeyframeIndex?.[productId]
    const isGizmoActiveOnProduct = gizmoMode === productId

    if (isGizmoActiveOnProduct && selectedIdx !== null && selectedIdx !== undefined && product.keyframes[selectedIdx]) {
      // Utiliser les valeurs exactes de la keyframe sélectionnée
      const selectedKf = product.keyframes[selectedIdx]
      productConfigs[productId] = {
        position: selectedKf.position || { x: 0, y: 0, z: 0 },
        rotation: selectedKf.rotation || { x: 0, y: 0, z: 0 },
        scale: selectedKf.scale ?? 1,
        opacity: selectedKf.opacity ?? 1,
      }
    } else {
      // Comportement normal: interpolation
      // Filter keyframes by current timeline mode
      const filteredKeyframes = product.keyframes.filter(
        kf => kf.trigger === timelineFilter || !kf.trigger // Include legacy keyframes without trigger
      )

      // Si aucune keyframe ne correspond au filtre, ne rien faire
      if (filteredKeyframes.length === 0) {
        console.log(`[DynamicProductsScene] No keyframes for ${productId} in mode ${timelineFilter}`)
        return
      }

      const interp = interpolateProductKeyframes(filteredKeyframes, scrollProgress)
      productConfigs[productId] = {
        position: lerpVec3(interp.prev.position, interp.next.position, interp.t),
        rotation: interpolateRotationSlerp(interp.prev.rotation, interp.next.rotation, interp.t),
        scale: lerp(interp.prev.scale, interp.next.scale, interp.t),
        opacity: lerp(interp.prev.opacity, interp.next.opacity, interp.t),
      }
    }
  })

  console.log(`[DynamicProductsScene] Rendering ${Object.keys(productConfigs).length} products`)

  const activeRef = gizmoMode && productRefs.current[gizmoMode] ? productRefs.current[gizmoMode] : null

  return (
    <Suspense fallback={<LoadingFallback />}>
      {Object.entries(animationConfig.products).map(([productId, product]) => {
        if (!product?.keyframes || product.keyframes.length === 0) return null
        if (!productConfigs[productId]) return null

        return (
          <ProductModel
            key={productId}
            url={product.modelUrl}
            groupRef={productRefs.current[productId]}
            config={productConfigs[productId]}
            visible={product.visible !== false}
            damping={damping}
            activeGizmoType={gizmoMode === productId ? gizmoType : null}
          />
        )
      })}

      {/* Transform Controls Gizmo - Rendered on layer 1 without post-processing */}
      {gizmoMode && activeRef?.current && onGizmoChange && (
        <GizmoOverlay>
          <TransformControls
            object={activeRef.current}
            mode={gizmoType}
            onObjectChange={() => {
              if (activeRef.current) {
                if (gizmoType === "translate") {
                  onGizmoChange(gizmoMode, "position", {
                    x: activeRef.current.position.x,
                    y: activeRef.current.position.y,
                    z: activeRef.current.position.z,
                  })
                } else if (gizmoType === "rotate") {
                  onGizmoChange(gizmoMode, "rotation", {
                    x: THREE.MathUtils.radToDeg(activeRef.current.rotation.x),
                    y: THREE.MathUtils.radToDeg(activeRef.current.rotation.y),
                    z: THREE.MathUtils.radToDeg(activeRef.current.rotation.z),
                  })
                }
              }
            }}
          />
        </GizmoOverlay>
      )}
    </Suspense>
  )
}
