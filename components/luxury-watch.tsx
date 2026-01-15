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
          if (Array.isArray(child.material)) {
            child.material.forEach((mat) => {
              mat.side = THREE.FrontSide
              mat.needsUpdate = true
            })
          } else {
            child.material.side = THREE.FrontSide
            child.material.needsUpdate = true
          }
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
