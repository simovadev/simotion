"use client"

import { useEffect, useState } from "react"
import { Canvas } from "@react-three/fiber"
import { Environment } from "@react-three/drei"
import { AnimationConfig, defaultConfig } from "@/components/animation-editor"
import { DynamicProductsScene } from "@/components/dynamic-products-scene"
import { HTMLElementRenderer } from "@/components/simotion"

export default function ViewerPage() {
  const [config, setConfig] = useState<AnimationConfig>(defaultConfig)
  const [scrollProgress, setScrollProgress] = useState(0)

  useEffect(() => {
    // Check if config is passed via URL parameter
    const urlParams = new URLSearchParams(window.location.search)
    const configParam = urlParams.get("config")

    if (configParam) {
      try {
        // Try to parse as JSON directly
        const parsedConfig = JSON.parse(decodeURIComponent(configParam))
        setConfig(parsedConfig)
      } catch (e) {
        // If parsing fails, try to fetch from URL
        fetch(configParam)
          .then(res => res.json())
          .then(data => setConfig(data))
          .catch(err => console.error("Failed to load config:", err))
      }
    }

    // Listen for postMessage from parent window (iframe communication)
    const handleMessage = (event: MessageEvent) => {
      if (event.data.type === "3d-scroll-config") {
        setConfig(event.data.config)
      }
    }

    window.addEventListener("message", handleMessage)
    return () => window.removeEventListener("message", handleMessage)
  }, [])

  useEffect(() => {
    const handleScroll = () => {
      const scrollTop = window.scrollY
      const docHeight = document.documentElement.scrollHeight - window.innerHeight
      const progress = Math.min(Math.max(scrollTop / docHeight, 0), 1)
      setScrollProgress(progress)
    }

    window.addEventListener("scroll", handleScroll)
    handleScroll() // Initial call

    return () => window.removeEventListener("scroll", handleScroll)
  }, [])

  // Calculate camera interpolation
  const getCameraPosition = () => {
    if (!config.camera.keyframes || config.camera.keyframes.length === 0) {
      return [0, 8, 55]
    }

    const keyframes = [...config.camera.keyframes].sort((a, b) => a.scrollPosition - b.scrollPosition)

    if (scrollProgress <= keyframes[0].scrollPosition) {
      const kf = keyframes[0]
      return [kf.position.x, kf.position.y, kf.position.z]
    }

    if (scrollProgress >= keyframes[keyframes.length - 1].scrollPosition) {
      const kf = keyframes[keyframes.length - 1]
      return [kf.position.x, kf.position.y, kf.position.z]
    }

    for (let i = 0; i < keyframes.length - 1; i++) {
      const kf1 = keyframes[i]
      const kf2 = keyframes[i + 1]

      if (scrollProgress >= kf1.scrollPosition && scrollProgress <= kf2.scrollPosition) {
        const t = (scrollProgress - kf1.scrollPosition) / (kf2.scrollPosition - kf1.scrollPosition)
        return [
          kf1.position.x + (kf2.position.x - kf1.position.x) * t,
          kf1.position.y + (kf2.position.y - kf1.position.y) * t,
          kf1.position.z + (kf2.position.z - kf1.position.z) * t
        ]
      }
    }

    return [0, 8, 55]
  }

  const cameraPos = getCameraPosition()

  return (
    <div className="h-[600vh] relative">
      {/* Simotion - HTML Element Animations */}
      <HTMLElementRenderer
        elements={config.htmlElements || []}
        scrollProgress={scrollProgress}
        enabled={true}
      />

      <div className="fixed inset-0 z-0">
        <Canvas camera={{ position: cameraPos as [number, number, number], fov: 28 }} dpr={[1, 2]}>
          <color attach="background" args={["#fafafa"]} />

          {/* Environment lighting */}
          {(config.settings?.useEnvironmentLighting ?? true) && <Environment preset="studio" />}

          {/* Lights */}
          {config.lights?.map((light) => {
            const kf = light.keyframes?.[0]
            if (!kf) return null

            switch (light.type) {
              case "ambient":
                return <ambientLight key={light.id} intensity={kf.intensity} color={kf.color} />
              case "directional":
                return (
                  <directionalLight
                    key={light.id}
                    position={[kf.position.x, kf.position.y, kf.position.z]}
                    intensity={kf.intensity}
                    color={kf.color}
                  />
                )
              case "point":
                return (
                  <pointLight
                    key={light.id}
                    position={[kf.position.x, kf.position.y, kf.position.z]}
                    intensity={kf.intensity}
                    color={kf.color}
                    distance={kf.range || 10}
                  />
                )
              case "spot":
                return (
                  <spotLight
                    key={light.id}
                    position={[kf.position.x, kf.position.y, kf.position.z]}
                    intensity={kf.intensity}
                    color={kf.color}
                    angle={kf.angle || 0.5}
                    penumbra={kf.penumbra || 0.5}
                    distance={kf.range || 10}
                  />
                )
              default:
                return null
            }
          })}

          {/* Render 3D models */}
          <DynamicProductsScene scrollProgress={scrollProgress} animationConfig={config} timelineFilter="scroll" />

          {/* Ground plane */}
          {(config.settings?.showGround ?? false) && (
            <>
              <mesh rotation={[-Math.PI / 2, 0, 0]} position={[0, -10, 0]} receiveShadow>
                <planeGeometry args={[1000, 1000]} />
                <shadowMaterial opacity={0.3} />
              </mesh>
            </>
          )}
        </Canvas>
      </div>
    </div>
  )
}
