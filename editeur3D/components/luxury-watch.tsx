"use client"

import { useRef, Suspense, useEffect } from "react"
import { useFrame } from "@react-three/fiber"
import { useGLTF } from "@react-three/drei"
import * as THREE from "three"

const APPLE_WATCH_URL = "/images/apple-watch-series-11-jet-black-2048px2-20-281-29.glb"

function AppleWatchModel() {
  const { scene } = useGLTF(APPLE_WATCH_URL)
  const modelRef = useRef<THREE.Group>(null)

  useEffect(() => {
    scene.traverse((child) => {
      if (child instanceof THREE.Mesh) {
        if (child.material) {
          const materials = Array.isArray(child.material) ? child.material : [child.material]

          materials.forEach((mat) => {
            mat.side = THREE.FrontSide

            // PBR Material Optimization for better lighting
            // Watches often have very metallic, smooth materials (chrome, polished gold)
            // These need special handling to not appear too dark
            if (mat instanceof THREE.MeshStandardMaterial || mat instanceof THREE.MeshPhysicalMaterial) {
              if (mat.metalness > 0.7 && mat.roughness < 0.3) {
                // Increase roughness slightly for watches
                mat.roughness = Math.max(mat.roughness, 0.35)
              }

              // Boost environment reflection for watch metals
              mat.envMapIntensity = mat.envMapIntensity ? mat.envMapIntensity * 2.5 : 2.5
            }

            mat.needsUpdate = true
          })

          // Enable shadows
          child.castShadow = true
          child.receiveShadow = true
        }
      }
    })
  }, [scene])

  useFrame((state) => {
    if (modelRef.current) {
      modelRef.current.rotation.y = Math.sin(state.clock.elapsedTime * 0.3) * 0.1
    }
  })

  return <primitive ref={modelRef} object={scene} scale={[-15, 15, 15]} position={[0, 0, 0]} />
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

export function LuxuryWatch() {
  return (
    <Suspense fallback={<LoadingFallback />}>
      <AppleWatchModel />
    </Suspense>
  )
}

// Preload the model
useGLTF.preload(APPLE_WATCH_URL)
