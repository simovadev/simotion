/**
 * Migration from AnimationConfigV1 to AnimationConfigV2
 *
 * Converts old scroll-only configuration to new unified animation system
 */

import {
  AnimationConfigV1,
  AnimationConfigV2,
  Animation,
  ScrollTrigger,
  Keyframe,
  Camera3DTarget,
  Product3DTarget,
  Light3DTarget,
  HTMLTarget,
} from "../types/animation-v2"

// Use native crypto.randomUUID() instead of external uuid package
const uuidv4 = () => crypto.randomUUID()

// ============================================================================
// Main Migration Function
// ============================================================================

/**
 * Migrate V1 config to V2 config
 *
 * All V1 animations are scroll-based, so they become scroll animations in V2
 */
export function migrateConfigToV2(oldConfig: AnimationConfigV1): AnimationConfigV2 {
  console.log("[Migration] Starting V1 → V2 migration...")

  const animations: Animation[] = []

  // 1. Migrate camera keyframes
  if (oldConfig.camera?.keyframes && oldConfig.camera.keyframes.length > 0) {
    const cameraAnimations = migrateCameraKeyframes(oldConfig.camera.keyframes)
    animations.push(...cameraAnimations)
  }

  // 2. Migrate product keyframes
  if (oldConfig.products && oldConfig.products.length > 0) {
    oldConfig.products.forEach((product) => {
      const productAnimations = migrateProductKeyframes(product.id, product.keyframes)
      animations.push(...productAnimations)
    })
  }

  // 3. Migrate light keyframes
  if (oldConfig.lights && oldConfig.lights.length > 0) {
    oldConfig.lights.forEach((light) => {
      const lightAnimations = migrateLightKeyframes(light.id, light.keyframes)
      animations.push(...lightAnimations)
    })
  }

  // 4. Migrate HTML element keyframes
  if (oldConfig.htmlElements && oldConfig.htmlElements.length > 0) {
    oldConfig.htmlElements.forEach((element) => {
      const htmlAnimations = migrateHTMLKeyframes(element.selector, element.keyframes)
      animations.push(...htmlAnimations)
    })
  }

  const config: AnimationConfigV2 = {
    version: 2,
    projectId: uuidv4(),
    settings: {
      canvas: {
        backgroundColor: oldConfig.settings?.canvas?.backgroundColor || "#000000",
      },
      performance: {
        pixelRatio: 1,
        antialias: true,
      },
    },
    animations,
  }

  console.log(`[Migration] Migrated ${animations.length} animations`)

  return config
}

// ============================================================================
// Camera Migration
// ============================================================================

/**
 * Convert camera keyframes to scroll animations
 * Creates one animation per camera property (position, lookAt, fov)
 */
function migrateCameraKeyframes(keyframes: any[]): Animation[] {
  if (keyframes.length === 0) return []

  // Group keyframes by scroll position for interpolation
  const sortedKeyframes = [...keyframes].sort((a, b) => a.scrollPosition - b.scrollPosition)

  // Create a single animation with all camera keyframes
  const animation: Animation = {
    id: uuidv4(),
    name: "Camera Animation (migrated from V1)",
    type: "scroll",
    trigger: {
      type: "scroll",
      scrollRange: [0, 1],  // Full scroll range
    } as ScrollTrigger,
    targets: [
      {
        type: "camera3d",
        properties: ["position", "lookAt", "fov"],
      } as Camera3DTarget,
    ],
    keyframes: sortedKeyframes.map((kf) => ({
      progress: kf.scrollPosition,
      values: {
        position: kf.position,
        lookAt: kf.lookAt,
        fov: kf.fov,
      },
    })),
    enabled: true,
    priority: 50,
    easing: "smoothstep",
  }

  return [animation]
}

// ============================================================================
// Product Migration
// ============================================================================

/**
 * Convert product keyframes to scroll animations
 */
function migrateProductKeyframes(productId: string, keyframes: any[]): Animation[] {
  if (keyframes.length === 0) return []

  const sortedKeyframes = [...keyframes].sort((a, b) => a.scrollPosition - b.scrollPosition)

  const animation: Animation = {
    id: uuidv4(),
    name: `Product ${productId} Animation (migrated from V1)`,
    type: "scroll",
    trigger: {
      type: "scroll",
      scrollRange: [0, 1],
    } as ScrollTrigger,
    targets: [
      {
        type: "product3d",
        productId,
        properties: ["position", "rotation", "scale", "visible"],
      } as Product3DTarget,
    ],
    keyframes: sortedKeyframes.map((kf) => ({
      progress: kf.scrollPosition,
      values: {
        position: kf.position,
        rotation: kf.rotation,
        scale: kf.scale,
        visible: kf.visible,
      },
    })),
    enabled: true,
    priority: 50,
    easing: "smoothstep",
  }

  return [animation]
}

// ============================================================================
// Light Migration
// ============================================================================

/**
 * Convert light keyframes to scroll animations
 */
function migrateLightKeyframes(lightId: string, keyframes: any[]): Animation[] {
  if (keyframes.length === 0) return []

  const sortedKeyframes = [...keyframes].sort((a, b) => a.scrollPosition - b.scrollPosition)

  const animation: Animation = {
    id: uuidv4(),
    name: `Light ${lightId} Animation (migrated from V1)`,
    type: "scroll",
    trigger: {
      type: "scroll",
      scrollRange: [0, 1],
    } as ScrollTrigger,
    targets: [
      {
        type: "light3d",
        lightId,
        properties: ["position", "intensity", "color"],
      } as Light3DTarget,
    ],
    keyframes: sortedKeyframes.map((kf) => ({
      progress: kf.scrollPosition,
      values: {
        position: kf.position,
        intensity: kf.intensity,
        color: kf.color,
      },
    })),
    enabled: true,
    priority: 50,
    easing: "smoothstep",
  }

  return [animation]
}

// ============================================================================
// HTML Migration
// ============================================================================

/**
 * Convert HTML element keyframes to scroll animations
 */
function migrateHTMLKeyframes(selector: string, keyframes: any[]): Animation[] {
  if (keyframes.length === 0) return []

  const sortedKeyframes = [...keyframes].sort((a, b) => a.scrollPosition - b.scrollPosition)

  const animation: Animation = {
    id: uuidv4(),
    name: `HTML ${selector} Animation (migrated from V1)`,
    type: "scroll",
    trigger: {
      type: "scroll",
      scrollRange: [0, 1],
    } as ScrollTrigger,
    targets: [
      {
        type: "html",
        selector,
        properties: ["positionX", "positionY", "opacity", "scale"],
      } as HTMLTarget,
    ],
    keyframes: sortedKeyframes.map((kf) => ({
      progress: kf.scrollPosition,
      values: {
        positionX: kf.positionX,
        positionY: kf.positionY,
        opacity: kf.opacity,
        scale: kf.scale,
      },
    })),
    enabled: true,
    priority: 50,
    easing: "smoothstep",
  }

  return [animation]
}

// ============================================================================
// Helper Functions
// ============================================================================

/**
 * Check if a config is V1 or V2
 */
export function detectConfigVersion(config: any): 1 | 2 {
  if (config.version === 2) return 2
  if (config.animations && Array.isArray(config.animations)) return 2
  return 1
}

/**
 * Auto-migrate config if needed
 */
export function autoMigrateConfig(config: any): AnimationConfigV2 {
  const version = detectConfigVersion(config)

  if (version === 1) {
    console.log("[Migration] Detected V1 config, migrating to V2...")
    return migrateConfigToV2(config as AnimationConfigV1)
  }

  return config as AnimationConfigV2
}

/**
 * Validate V2 config structure
 */
export function validateV2Config(config: AnimationConfigV2): boolean {
  if (config.version !== 2) {
    console.error("[Migration] Invalid version:", config.version)
    return false
  }

  if (!config.projectId) {
    console.error("[Migration] Missing projectId")
    return false
  }

  if (!Array.isArray(config.animations)) {
    console.error("[Migration] animations must be an array")
    return false
  }

  // Validate each animation
  for (const animation of config.animations) {
    if (!animation.id || !animation.name || !animation.type) {
      console.error("[Migration] Invalid animation:", animation)
      return false
    }

    if (!["scroll", "event", "timeline"].includes(animation.type)) {
      console.error("[Migration] Invalid animation type:", animation.type)
      return false
    }

    if (!animation.trigger || !animation.targets || !animation.keyframes) {
      console.error("[Migration] Missing required animation fields:", animation)
      return false
    }
  }

  console.log("[Migration] V2 config validation passed")
  return true
}

/**
 * Export V2 config back to V1 format (for backward compatibility)
 */
export function exportToV1(config: AnimationConfigV2): AnimationConfigV1 {
  // Only export scroll-based animations
  const scrollAnimations = config.animations.filter((anim) => anim.type === "scroll")

  // Reconstruct V1 structure
  const cameraKeyframes: any[] = []
  const products: any[] = []
  const lights: any[] = []
  const htmlElements: any[] = []

  scrollAnimations.forEach((anim) => {
    anim.targets.forEach((target) => {
      if (target.type === "camera3d") {
        anim.keyframes.forEach((kf) => {
          cameraKeyframes.push({
            id: uuidv4(),
            scrollPosition: kf.progress,
            position: kf.values.position,
            lookAt: kf.values.lookAt,
            fov: kf.values.fov,
          })
        })
      }

      if (target.type === "product3d") {
        // Find or create product
        let product = products.find((p) => p.id === target.productId)
        if (!product) {
          product = {
            id: target.productId,
            modelPath: "",
            keyframes: [],
          }
          products.push(product)
        }

        anim.keyframes.forEach((kf) => {
          product.keyframes.push({
            id: uuidv4(),
            scrollPosition: kf.progress,
            position: kf.values.position,
            rotation: kf.values.rotation,
            scale: kf.values.scale,
            visible: kf.values.visible,
          })
        })
      }

      // Similar for lights and HTML...
    })
  })

  return {
    version: 1,
    settings: {
      canvas: {
        backgroundColor: config.settings.canvas.backgroundColor,
      },
    },
    camera: {
      keyframes: cameraKeyframes,
    },
    products,
    lights,
    htmlElements,
  }
}
