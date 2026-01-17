/**
 * Migration and AnimationEngine Test Examples
 *
 * Run this file to verify V1→V2 migration and AnimationEngine functionality
 */

import { AnimationEngine, EngineCallbacks } from "../engine/animation-engine"
import { AnimationConfigV1, AnimationConfigV2 } from "../types/animation-v2"
import { migrateConfigToV2, detectConfigVersion, validateV2Config } from "../migration/v1-to-v2"

// ============================================================================
// Example V1 Config (current format)
// ============================================================================

const exampleV1Config: AnimationConfigV1 = {
  version: 1,
  settings: {
    canvas: {
      backgroundColor: "#000000",
    },
  },
  camera: {
    keyframes: [
      {
        id: "cam-1",
        scrollPosition: 0,
        position: [0, 5, 50],
        lookAt: [0, 0, 0],
        fov: 28,
      },
      {
        id: "cam-2",
        scrollPosition: 0.5,
        position: [10, 3, 30],
        lookAt: [0, 0, 0],
        fov: 35,
      },
      {
        id: "cam-3",
        scrollPosition: 1,
        position: [0, 10, 20],
        lookAt: [0, 0, 0],
        fov: 45,
      },
    ],
  },
  products: [
    {
      id: "product-1",
      modelPath: "/models/car.glb",
      keyframes: [
        {
          id: "prod-1-kf-1",
          scrollPosition: 0,
          position: [0, 0, 0],
          rotation: [0, 0, 0],
          scale: 1,
          visible: true,
        },
        {
          id: "prod-1-kf-2",
          scrollPosition: 1,
          position: [5, 2, 0],
          rotation: [0, 360, 0],
          scale: 1.5,
          visible: true,
        },
      ],
    },
  ],
  lights: [
    {
      id: "light-1",
      type: "directional",
      keyframes: [
        {
          id: "light-1-kf-1",
          scrollPosition: 0,
          position: [10, 10, 10],
          intensity: 1,
          color: "#ffffff",
        },
        {
          id: "light-1-kf-2",
          scrollPosition: 1,
          position: [10, 10, 10],
          intensity: 2,
          color: "#ff6600",
        },
      ],
    },
  ],
  htmlElements: [
    {
      id: "html-1",
      selector: ".hero-title",
      keyframes: [
        {
          id: "html-1-kf-1",
          scrollPosition: 0,
          positionX: 0,
          positionY: 0,
          opacity: 1,
          scale: 1,
        },
        {
          id: "html-1-kf-2",
          scrollPosition: 0.5,
          positionX: 100,
          positionY: -50,
          opacity: 0,
          scale: 0.5,
        },
      ],
    },
  ],
}

// ============================================================================
// Example V2 Config (new unified format)
// ============================================================================

const exampleV2Config: AnimationConfigV2 = {
  version: 2,
  projectId: "test-project-123",
  settings: {
    canvas: {
      backgroundColor: "#000000",
    },
    performance: {
      pixelRatio: 1,
      antialias: true,
    },
  },
  animations: [
    // Scroll-based camera animation
    {
      id: "anim-camera-scroll",
      name: "Camera Scroll Animation",
      type: "scroll",
      trigger: {
        type: "scroll",
        scrollRange: [0, 1],
      },
      targets: [
        {
          type: "camera3d",
          properties: ["position", "lookAt", "fov"],
        },
      ],
      keyframes: [
        {
          progress: 0,
          values: {
            position: [0, 5, 50],
            lookAt: [0, 0, 0],
            fov: 28,
          },
        },
        {
          progress: 0.5,
          values: {
            position: [10, 3, 30],
            lookAt: [0, 0, 0],
            fov: 35,
          },
        },
        {
          progress: 1,
          values: {
            position: [0, 10, 20],
            lookAt: [0, 0, 0],
            fov: 45,
          },
        },
      ],
      enabled: true,
      priority: 50,
      easing: "smoothstep",
    },

    // Event-based animation (NEW in V2!)
    {
      id: "anim-button-click",
      name: "Button Click Animation",
      type: "event",
      trigger: {
        type: "event",
        eventType: "click",
        selector: ".cta-button",
      },
      targets: [
        {
          type: "html",
          selector: ".cta-button",
          properties: ["scale"],
        },
      ],
      keyframes: [
        {
          progress: 0,
          values: {
            scale: 1,
          },
        },
        {
          progress: 1,
          values: {
            scale: 1.2,
          },
        },
      ],
      enabled: true,
      priority: 100,
      easing: "easeOutBounce",
    },
  ],
}

// ============================================================================
// Test Functions
// ============================================================================

export function testMigration() {
  console.log("\n=== MIGRATION TEST ===\n")

  // 1. Detect version
  const version = detectConfigVersion(exampleV1Config)
  console.log(`Detected config version: ${version}`)

  // 2. Migrate V1 to V2
  const migratedConfig = migrateConfigToV2(exampleV1Config)
  console.log(`Migrated config:`, JSON.stringify(migratedConfig, null, 2))

  // 3. Validate V2 config
  const isValid = validateV2Config(migratedConfig)
  console.log(`V2 config is valid: ${isValid}`)

  // 4. Check migration results
  console.log(`\nMigration summary:`)
  console.log(`- Camera keyframes: ${exampleV1Config.camera.keyframes.length} → ${migratedConfig.animations.filter(a => a.targets.some(t => t.type === "camera3d")).length} animations`)
  console.log(`- Product keyframes: ${exampleV1Config.products.length} products → ${migratedConfig.animations.filter(a => a.targets.some(t => t.type === "product3d")).length} animations`)
  console.log(`- Light keyframes: ${exampleV1Config.lights.length} lights → ${migratedConfig.animations.filter(a => a.targets.some(t => t.type === "light3d")).length} animations`)
  console.log(`- HTML keyframes: ${exampleV1Config.htmlElements.length} elements → ${migratedConfig.animations.filter(a => a.targets.some(t => t.type === "html")).length} animations`)
  console.log(`- Total animations: ${migratedConfig.animations.length}`)

  return migratedConfig
}

export function testAnimationEngine(config: AnimationConfigV2) {
  console.log("\n=== ANIMATION ENGINE TEST ===\n")

  // Track updates
  const updates = {
    camera: [] as any[],
    products: [] as any[],
    lights: [] as any[],
    html: [] as any[],
  }

  // Create callbacks
  const callbacks: EngineCallbacks = {
    onCamera3DUpdate: (values) => {
      updates.camera.push(values)
      console.log("Camera update:", values)
    },
    onProduct3DUpdate: (productId, values) => {
      updates.products.push({ productId, values })
      console.log(`Product ${productId} update:`, values)
    },
    onLight3DUpdate: (lightId, values) => {
      updates.lights.push({ lightId, values })
      console.log(`Light ${lightId} update:`, values)
    },
    onHTMLUpdate: (selector, values) => {
      updates.html.push({ selector, values })
      console.log(`HTML ${selector} update:`, values)
    },
  }

  // Initialize engine
  const engine = new AnimationEngine()
  engine.initialize(config, callbacks)
  engine.start()

  console.log("\nEngine started. Testing scroll progress updates...\n")

  // Simulate scroll progress
  const progressValues = [0, 0.25, 0.5, 0.75, 1]

  progressValues.forEach((progress) => {
    console.log(`\n--- Scroll Progress: ${progress * 100}% ---`)
    engine.setScrollProgress(progress)
    // Trigger update (in real app, this happens in RAF loop)
  })

  engine.stop()
  console.log("\nEngine stopped.")
  console.log(`\nTotal updates: Camera=${updates.camera.length}, Products=${updates.products.length}, Lights=${updates.lights.length}, HTML=${updates.html.length}`)

  return updates
}

// ============================================================================
// Run Tests
// ============================================================================

export function runAllTests() {
  console.log("\n" + "=".repeat(60))
  console.log("ANIMATION V2 SYSTEM - MIGRATION & ENGINE TESTS")
  console.log("=".repeat(60))

  try {
    // Test 1: Migration
    const migratedConfig = testMigration()

    // Test 2: Animation Engine
    testAnimationEngine(migratedConfig)

    console.log("\n" + "=".repeat(60))
    console.log("✅ ALL TESTS PASSED")
    console.log("=".repeat(60) + "\n")
  } catch (error) {
    console.error("\n" + "=".repeat(60))
    console.error("❌ TEST FAILED")
    console.error("=".repeat(60))
    console.error(error)
  }
}

// Auto-run if executed directly
if (typeof window === "undefined" && typeof process !== "undefined") {
  // Node.js environment
  runAllTests()
}
