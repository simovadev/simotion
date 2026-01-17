/**
 * useAnimationEngine - React hook for AnimationEngine integration
 *
 * Manages the AnimationEngine lifecycle and provides interpolated values
 * for React components to consume.
 */

import { useEffect, useRef, useState, useCallback } from "react"
import { AnimationEngine, EngineCallbacks } from "../engine/animation-engine"
import {
  AnimationConfigV2,
  AnimationConfigV1,
  KeyframeValues,
} from "../types/animation-v2"
import {
  detectConfigVersion,
  autoMigrateConfig,
} from "../migration/v1-to-v2"

// ============================================================================
// Types
// ============================================================================

export interface AnimatedValues {
  camera: {
    position: [number, number, number]
    lookAt: [number, number, number]
    fov: number
  }
  products: Map<
    string,
    {
      position: [number, number, number]
      rotation: [number, number, number]
      scale: number | [number, number, number]
      visible: boolean
    }
  >
  lights: Map<
    string,
    {
      position: [number, number, number]
      intensity: number
      color: string
      visible: boolean
    }
  >
  html: Map<
    string,
    {
      positionX: number
      positionY: number
      opacity: number
      scale: number
    }
  >
}

// ============================================================================
// Hook
// ============================================================================

export function useAnimationEngine(
  config: AnimationConfigV1 | AnimationConfigV2 | null,
  scrollProgress: number
) {
  const engineRef = useRef<AnimationEngine | null>(null)
  const [configV2, setConfigV2] = useState<AnimationConfigV2 | null>(null)
  const [isV2Config, setIsV2Config] = useState(false)

  // Store interpolated values
  const [animatedValues, setAnimatedValues] = useState<AnimatedValues>({
    camera: {
      position: [0, 5, 50],
      lookAt: [0, 0, 0],
      fov: 28,
    },
    products: new Map(),
    lights: new Map(),
    html: new Map(),
  })

  // Detect and migrate config
  useEffect(() => {
    if (!config) return

    const version = detectConfigVersion(config)
    setIsV2Config(version === 2)

    if (version === 1) {
      console.log("[useAnimationEngine] Detected V1 config, migrating to V2...")
      const migrated = autoMigrateConfig(config)
      setConfigV2(migrated)
    } else {
      setConfigV2(config as AnimationConfigV2)
    }
  }, [config])

  // Initialize engine with callbacks
  useEffect(() => {
    if (!configV2) return

    const callbacks: EngineCallbacks = {
      onCamera3DUpdate: (values: KeyframeValues) => {
        setAnimatedValues((prev) => ({
          ...prev,
          camera: {
            position: (values.position as [number, number, number]) || prev.camera.position,
            lookAt: (values.lookAt as [number, number, number]) || prev.camera.lookAt,
            fov: (values.fov as number) || prev.camera.fov,
          },
        }))
      },

      onProduct3DUpdate: (productId: string, values: KeyframeValues) => {
        setAnimatedValues((prev) => {
          const newProducts = new Map(prev.products)
          const current = newProducts.get(productId) || {
            position: [0, 0, 0] as [number, number, number],
            rotation: [0, 0, 0] as [number, number, number],
            scale: 1,
            visible: true,
          }

          newProducts.set(productId, {
            position: (values.position as [number, number, number]) || current.position,
            rotation: (values.rotation as [number, number, number]) || current.rotation,
            scale: values.scale || current.scale,
            visible: values.visible !== undefined ? (values.visible as boolean) : current.visible,
          })

          return { ...prev, products: newProducts }
        })
      },

      onLight3DUpdate: (lightId: string, values: KeyframeValues) => {
        setAnimatedValues((prev) => {
          const newLights = new Map(prev.lights)
          const current = newLights.get(lightId) || {
            position: [0, 0, 0] as [number, number, number],
            intensity: 1,
            color: "#ffffff",
            visible: true,
          }

          newLights.set(lightId, {
            position: (values.position as [number, number, number]) || current.position,
            intensity: (values.intensity as number) || current.intensity,
            color: (values.color as string) || current.color,
            visible: values.visible !== undefined ? (values.visible as boolean) : current.visible,
          })

          return { ...prev, lights: newLights }
        })
      },

      onHTMLUpdate: (selector: string, values: KeyframeValues) => {
        setAnimatedValues((prev) => {
          const newHtml = new Map(prev.html)
          const current = newHtml.get(selector) || {
            positionX: 0,
            positionY: 0,
            opacity: 1,
            scale: 1,
          }

          newHtml.set(selector, {
            positionX: (values.positionX as number) || current.positionX,
            positionY: (values.positionY as number) || current.positionY,
            opacity: (values.opacity as number) !== undefined ? (values.opacity as number) : current.opacity,
            scale: (values.scale as number) || current.scale,
          })

          return { ...prev, html: newHtml }
        })
      },
    }

    // Create and initialize engine
    const engine = new AnimationEngine()
    engine.initialize(configV2, callbacks)
    engine.start()

    engineRef.current = engine

    console.log("[useAnimationEngine] Engine initialized and started")

    return () => {
      engine.stop()
      engineRef.current = null
    }
  }, [configV2])

  // Update scroll progress
  useEffect(() => {
    if (engineRef.current) {
      engineRef.current.setScrollProgress(scrollProgress)
    }
  }, [scrollProgress])

  return {
    animatedValues,
    configV2,
    isV2Config,
    engine: engineRef.current,
  }
}
