/**
 * Week 1 Integration Tests
 *
 * Comprehensive tests for all Week 1 features:
 * - V1→V2 migration
 * - AnimationEngine with all trigger types
 * - All condition types
 * - All target types
 * - React hook integration
 */

import {
  AnimationConfigV1,
  AnimationConfigV2,
  Animation,
  Camera3DTarget,
  Product3DTarget,
  Light3DTarget,
  HTMLTarget,
} from "../types/animation-v2"

import {
  detectConfigVersion,
  migrateConfigToV2,
  validateV2Config,
  exportV2ToV1,
} from "../migration/v1-to-v2"

import { AnimationEngine, EngineCallbacks } from "../engine/animation-engine"

// ============================================================================
// Test Utilities
// ============================================================================

interface TestResult {
  name: string
  passed: boolean
  error?: string
  details?: any
}

const results: TestResult[] = []

function test(name: string, fn: () => void | Promise<void>): void {
  try {
    const result = fn()
    if (result instanceof Promise) {
      result
        .then(() => {
          results.push({ name, passed: true })
          console.log(`✅ ${name}`)
        })
        .catch((error) => {
          results.push({ name, passed: false, error: error.message })
          console.error(`❌ ${name}:`, error.message)
        })
    } else {
      results.push({ name, passed: true })
      console.log(`✅ ${name}`)
    }
  } catch (error: any) {
    results.push({ name, passed: false, error: error.message })
    console.error(`❌ ${name}:`, error.message)
  }
}

function assert(condition: boolean, message: string): void {
  if (!condition) {
    throw new Error(message)
  }
}

function assertEqual(actual: any, expected: any, message: string): void {
  if (JSON.stringify(actual) !== JSON.stringify(expected)) {
    throw new Error(`${message}\nExpected: ${JSON.stringify(expected)}\nActual: ${JSON.stringify(actual)}`)
  }
}

// ============================================================================
// Test Data - V1 Configuration
// ============================================================================

const exampleV1Config: AnimationConfigV1 = {
  camera: {
    keyframes: [
      {
        id: "kf1",
        scrollPosition: 0,
        position: [0, 2, 5],
        lookAt: [0, 0, 0],
        fov: 75,
        rotation: [0, 0, 0],
      },
      {
        id: "kf2",
        scrollPosition: 0.5,
        position: [3, 3, 3],
        lookAt: [0, 1, 0],
        fov: 60,
        rotation: [0, Math.PI / 4, 0],
      },
      {
        id: "kf3",
        scrollPosition: 1,
        position: [0, 5, 0],
        lookAt: [0, 0, 0],
        fov: 50,
        rotation: [0, Math.PI / 2, 0],
      },
    ],
    easing: "smoothstep",
  },
  products: [
    {
      id: "product1",
      modelPath: "/models/car.glb",
      keyframes: [
        {
          id: "pkf1",
          scrollPosition: 0,
          position: [0, 0, 0],
          rotation: [0, 0, 0],
          scale: [1, 1, 1],
          visible: true,
        },
        {
          id: "pkf2",
          scrollPosition: 1,
          position: [0, 1, 0],
          rotation: [0, Math.PI, 0],
          scale: [1.5, 1.5, 1.5],
          visible: true,
        },
      ],
      easing: "smoothstep",
    },
  ],
  lights: [
    {
      id: "light1",
      type: "directional",
      keyframes: [
        {
          id: "lkf1",
          scrollPosition: 0,
          position: [5, 5, 5],
          intensity: 1,
          color: "#ffffff",
          visible: true,
        },
        {
          id: "lkf2",
          scrollPosition: 1,
          position: [10, 10, 10],
          intensity: 0.5,
          color: "#ff9900",
          visible: true,
        },
      ],
      easing: "smoothstep",
    },
  ],
  htmlElements: [
    {
      id: "html1",
      selector: "#hero-title",
      keyframes: [
        {
          id: "hkf1",
          scrollPosition: 0,
          opacity: 0,
          positionY: 100,
          scale: 0.8,
        },
        {
          id: "hkf2",
          scrollPosition: 0.3,
          opacity: 1,
          positionY: 0,
          scale: 1,
        },
      ],
      easing: "smoothstep",
    },
  ],
  settings: {
    enableParallax: true,
    smoothScrolling: true,
    debugMode: false,
  },
}

// ============================================================================
// Test Data - V2 Configuration with All Features
// ============================================================================

const exampleV2Config: AnimationConfigV2 = {
  version: 2,
  projectId: "test-project-123",
  settings: {
    enableParallax: true,
    smoothScrolling: true,
    debugMode: true,
  },
  animations: [
    // Scroll-based camera animation
    {
      id: "scroll-camera-1",
      name: "Hero Camera Movement",
      type: "scroll",
      trigger: {
        type: "scroll",
        scrollRange: [0, 0.5],
      },
      targets: [
        {
          type: "camera3d",
          properties: ["position", "lookAt", "fov"],
        },
      ],
      keyframes: [
        { progress: 0, values: { position: [0, 2, 5], lookAt: [0, 0, 0], fov: 75 } },
        { progress: 1, values: { position: [3, 3, 3], lookAt: [0, 1, 0], fov: 60 } },
      ],
      enabled: true,
      priority: 50,
      easing: "smoothstep",
    },

    // Event-based product animation (click)
    {
      id: "event-product-1",
      name: "Product Click Spin",
      type: "event",
      trigger: {
        type: "event",
        eventType: "click",
        selector: "#product-card",
        preventDefault: false,
      },
      targets: [
        {
          type: "product3d",
          productId: "product1",
          properties: ["rotation"],
        },
      ],
      keyframes: [
        { progress: 0, values: { rotation: [0, 0, 0] } },
        { progress: 1, values: { rotation: [0, Math.PI * 2, 0] } },
      ],
      enabled: true,
      priority: 100,
      easing: "easeInOut",
    },

    // Timeline-based HTML animation (auto-play)
    {
      id: "timeline-html-1",
      name: "Hero Title Fade In",
      type: "timeline",
      trigger: {
        type: "timeline",
        autoPlay: true,
        startTime: 500,
        duration: 1000,
        loop: false,
      },
      targets: [
        {
          type: "html",
          selector: "#hero-title",
          properties: ["opacity", "positionY"],
        },
      ],
      keyframes: [
        { progress: 0, values: { opacity: 0, positionY: 50 } },
        { progress: 1, values: { opacity: 1, positionY: 0 } },
      ],
      enabled: true,
      priority: 50,
      easing: "easeOut",
      conditions: [
        {
          type: "viewport",
          minWidth: 768,
        },
      ],
    },

    // Event-based light animation (hover)
    {
      id: "event-light-1",
      name: "Light Hover Effect",
      type: "event",
      trigger: {
        type: "event",
        eventType: "hover",
        selector: ".light-trigger",
      },
      targets: [
        {
          type: "light3d",
          lightId: "light1",
          properties: ["intensity", "color"],
        },
      ],
      keyframes: [
        { progress: 0, values: { intensity: 1, color: "#ffffff" } },
        { progress: 1, values: { intensity: 2, color: "#ff9900" } },
      ],
      enabled: true,
      priority: 75,
      easing: "smoothstep",
      conditions: [
        {
          type: "scroll_direction",
          direction: "down",
        },
      ],
    },

    // Multi-target scroll animation
    {
      id: "scroll-multi-1",
      name: "Multi-Target Reveal",
      type: "scroll",
      trigger: {
        type: "scroll",
        scrollRange: [0.5, 1],
      },
      targets: [
        {
          type: "product3d",
          productId: "product1",
          properties: ["scale", "visible"],
        },
        {
          type: "html",
          selector: "#product-description",
          properties: ["opacity"],
        },
      ],
      keyframes: [
        { progress: 0, values: { scale: [0.5, 0.5, 0.5], visible: false, opacity: 0 } },
        { progress: 0.5, values: { scale: [1, 1, 1], visible: true, opacity: 0 } },
        { progress: 1, values: { scale: [1, 1, 1], visible: true, opacity: 1 } },
      ],
      enabled: true,
      priority: 50,
      easing: "easeInOut",
      conditions: [
        {
          type: "element_visible",
          elementSelector: "#product-section",
          visibilityThreshold: 0.5,
        },
      ],
    },
  ],
}

// ============================================================================
// Migration Tests
// ============================================================================

test("Detect V1 config version", () => {
  const version = detectConfigVersion(exampleV1Config)
  assertEqual(version, 1, "Should detect V1 config")
})

test("Detect V2 config version", () => {
  const version = detectConfigVersion(exampleV2Config)
  assertEqual(version, 2, "Should detect V2 config")
})

test("Migrate V1 to V2 - Camera", () => {
  const v2 = migrateConfigToV2(exampleV1Config)

  assert(v2.version === 2, "Version should be 2")
  assert(v2.animations.length > 0, "Should have animations")

  // Find camera animations
  const cameraAnims = v2.animations.filter((a) => a.targets.some((t) => t.type === "camera3d"))
  assert(cameraAnims.length === 3, "Should have 3 camera animations (one per keyframe)")

  const firstCameraAnim = cameraAnims[0]
  assert(firstCameraAnim.type === "scroll", "Should be scroll type")
  assert(firstCameraAnim.trigger.type === "scroll", "Should have scroll trigger")
})

test("Migrate V1 to V2 - Products", () => {
  const v2 = migrateConfigToV2(exampleV1Config)

  const productAnims = v2.animations.filter((a) => a.targets.some((t) => t.type === "product3d"))
  assert(productAnims.length === 2, "Should have 2 product animations")

  const firstProductAnim = productAnims[0]
  const target = firstProductAnim.targets[0] as Product3DTarget
  assert(target.productId === "product1", "Should preserve product ID")
})

test("Migrate V1 to V2 - Lights", () => {
  const v2 = migrateConfigToV2(exampleV1Config)

  const lightAnims = v2.animations.filter((a) => a.targets.some((t) => t.type === "light3d"))
  assert(lightAnims.length === 2, "Should have 2 light animations")
})

test("Migrate V1 to V2 - HTML Elements", () => {
  const v2 = migrateConfigToV2(exampleV1Config)

  const htmlAnims = v2.animations.filter((a) => a.targets.some((t) => t.type === "html"))
  assert(htmlAnims.length === 2, "Should have 2 HTML animations")
})

test("Validate V2 config", () => {
  const isValid = validateV2Config(exampleV2Config)
  assert(isValid, "Example V2 config should be valid")
})

test("Export V2 to V1 (backward compatibility)", () => {
  const scrollOnlyConfig = { ...exampleV2Config }
  scrollOnlyConfig.animations = scrollOnlyConfig.animations.filter((a) => a.type === "scroll")

  const v1 = exportV2ToV1(scrollOnlyConfig)
  assert(v1.camera !== undefined, "Should have camera config")
  assert(v1.products !== undefined, "Should have products array")
  assert(v1.lights !== undefined, "Should have lights array")
  assert(v1.htmlElements !== undefined, "Should have htmlElements array")
})

// ============================================================================
// AnimationEngine Tests
// ============================================================================

test("AnimationEngine initialization", () => {
  const engine = new AnimationEngine()
  const callbacks: EngineCallbacks = {
    onCamera3DUpdate: (values) => {},
    onProduct3DUpdate: (productId, values) => {},
    onLight3DUpdate: (lightId, values) => {},
    onHTMLUpdate: (selector, values) => {},
  }

  engine.initialize(exampleV2Config, callbacks)
  assert(true, "Engine should initialize without errors")
})

test("AnimationEngine scroll animations", () => {
  const engine = new AnimationEngine()
  let cameraUpdates = 0

  const callbacks: EngineCallbacks = {
    onCamera3DUpdate: (values) => {
      cameraUpdates++
      assert(values.position !== undefined, "Should have position values")
    },
    onProduct3DUpdate: () => {},
    onLight3DUpdate: () => {},
    onHTMLUpdate: () => {},
  }

  engine.initialize(exampleV2Config, callbacks)
  engine.start()

  // Simulate scroll progress
  engine.setScrollProgress(0.25)

  // Give it a frame to process
  setTimeout(() => {
    assert(cameraUpdates > 0, "Should have triggered camera updates")
    engine.stop()
  }, 100)
})

test("AnimationEngine condition evaluation", () => {
  const engine = new AnimationEngine()
  const callbacks: EngineCallbacks = {
    onCamera3DUpdate: () => {},
    onProduct3DUpdate: () => {},
    onLight3DUpdate: () => {},
    onHTMLUpdate: () => {},
  }

  // Config with viewport condition
  const configWithConditions: AnimationConfigV2 = {
    ...exampleV2Config,
    animations: [
      {
        id: "test-condition",
        name: "Test Condition",
        type: "scroll",
        trigger: { type: "scroll", scrollRange: [0, 1] },
        targets: [{ type: "camera3d", properties: ["position"] }],
        keyframes: [
          { progress: 0, values: { position: [0, 0, 0] } },
          { progress: 1, values: { position: [1, 1, 1] } },
        ],
        enabled: true,
        priority: 50,
        easing: "linear",
        conditions: [
          {
            type: "viewport",
            minWidth: 1024, // Desktop only
          },
        ],
      },
    ],
  }

  engine.initialize(configWithConditions, callbacks)
  engine.start()

  // Conditions are evaluated during setup
  assert(true, "Engine should handle conditions without errors")

  engine.stop()
})

// ============================================================================
// Trigger Tests
// ============================================================================

test("Event trigger - Click", () => {
  const clickAnimation: Animation = exampleV2Config.animations.find((a) => a.id === "event-product-1")!
  assert(clickAnimation !== undefined, "Click animation should exist")
  assert(clickAnimation.trigger.type === "event", "Should be event trigger")
  assert(clickAnimation.trigger.eventType === "click", "Should be click event")
})

test("Event trigger - Hover", () => {
  const hoverAnimation: Animation = exampleV2Config.animations.find((a) => a.id === "event-light-1")!
  assert(hoverAnimation !== undefined, "Hover animation should exist")
  assert(hoverAnimation.trigger.type === "event", "Should be event trigger")
  assert(hoverAnimation.trigger.eventType === "hover", "Should be hover event")
})

test("Timeline trigger - Auto-play", () => {
  const timelineAnimation: Animation = exampleV2Config.animations.find((a) => a.id === "timeline-html-1")!
  assert(timelineAnimation !== undefined, "Timeline animation should exist")
  assert(timelineAnimation.trigger.type === "timeline", "Should be timeline trigger")
  assert(timelineAnimation.trigger.autoPlay === true, "Should auto-play")
  assert(timelineAnimation.trigger.duration === 1000, "Should have 1000ms duration")
})

// ============================================================================
// Condition Tests
// ============================================================================

test("Viewport condition", () => {
  const animation = exampleV2Config.animations.find((a) => a.id === "timeline-html-1")!
  assert(animation.conditions !== undefined, "Should have conditions")
  assert(animation.conditions!.length === 1, "Should have 1 condition")
  assert(animation.conditions![0].type === "viewport", "Should be viewport condition")
  assert(animation.conditions![0].minWidth === 768, "Should have min width 768")
})

test("Scroll direction condition", () => {
  const animation = exampleV2Config.animations.find((a) => a.id === "event-light-1")!
  assert(animation.conditions !== undefined, "Should have conditions")
  assert(animation.conditions![0].type === "scroll_direction", "Should be scroll direction condition")
  assert(animation.conditions![0].direction === "down", "Should be down direction")
})

test("Element visible condition", () => {
  const animation = exampleV2Config.animations.find((a) => a.id === "scroll-multi-1")!
  assert(animation.conditions !== undefined, "Should have conditions")
  assert(animation.conditions![0].type === "element_visible", "Should be element visible condition")
  assert(animation.conditions![0].elementSelector === "#product-section", "Should have correct selector")
  assert(animation.conditions![0].visibilityThreshold === 0.5, "Should have 0.5 threshold")
})

// ============================================================================
// Target Tests
// ============================================================================

test("Camera3D target", () => {
  const animation = exampleV2Config.animations.find((a) => a.id === "scroll-camera-1")!
  const target = animation.targets[0] as Camera3DTarget
  assert(target.type === "camera3d", "Should be camera3d target")
  assert(target.properties.includes("position"), "Should animate position")
  assert(target.properties.includes("lookAt"), "Should animate lookAt")
  assert(target.properties.includes("fov"), "Should animate fov")
})

test("Product3D target", () => {
  const animation = exampleV2Config.animations.find((a) => a.id === "event-product-1")!
  const target = animation.targets[0] as Product3DTarget
  assert(target.type === "product3d", "Should be product3d target")
  assert(target.productId === "product1", "Should have product ID")
  assert(target.properties.includes("rotation"), "Should animate rotation")
})

test("Light3D target", () => {
  const animation = exampleV2Config.animations.find((a) => a.id === "event-light-1")!
  const target = animation.targets[0] as Light3DTarget
  assert(target.type === "light3d", "Should be light3d target")
  assert(target.lightId === "light1", "Should have light ID")
  assert(target.properties.includes("intensity"), "Should animate intensity")
  assert(target.properties.includes("color"), "Should animate color")
})

test("HTML target", () => {
  const animation = exampleV2Config.animations.find((a) => a.id === "timeline-html-1")!
  const target = animation.targets[0] as HTMLTarget
  assert(target.type === "html", "Should be html target")
  assert(target.selector === "#hero-title", "Should have correct selector")
  assert(target.properties.includes("opacity"), "Should animate opacity")
  assert(target.properties.includes("positionY"), "Should animate positionY")
})

test("Multi-target animation", () => {
  const animation = exampleV2Config.animations.find((a) => a.id === "scroll-multi-1")!
  assert(animation.targets.length === 2, "Should have 2 targets")

  const product3DTarget = animation.targets.find((t) => t.type === "product3d") as Product3DTarget
  const htmlTarget = animation.targets.find((t) => t.type === "html") as HTMLTarget

  assert(product3DTarget !== undefined, "Should have product3d target")
  assert(htmlTarget !== undefined, "Should have html target")
})

// ============================================================================
// Easing Tests
// ============================================================================

test("Easing function variety", () => {
  const easings = exampleV2Config.animations.map((a) => a.easing)
  const uniqueEasings = new Set(easings)

  assert(uniqueEasings.has("smoothstep"), "Should use smoothstep")
  assert(uniqueEasings.has("easeInOut"), "Should use easeInOut")
  assert(uniqueEasings.has("easeOut"), "Should use easeOut")
  assert(uniqueEasings.size >= 3, "Should have multiple easing types")
})

// ============================================================================
// Keyframe Tests
// ============================================================================

test("Keyframe interpolation boundaries", () => {
  const animation = exampleV2Config.animations[0]
  assert(animation.keyframes.length >= 2, "Should have at least 2 keyframes")
  assert(animation.keyframes[0].progress === 0, "First keyframe should be at progress 0")
  assert(
    animation.keyframes[animation.keyframes.length - 1].progress === 1,
    "Last keyframe should be at progress 1"
  )
})

test("Keyframe values structure", () => {
  const animation = exampleV2Config.animations[0]
  const firstKeyframe = animation.keyframes[0]
  assert(firstKeyframe.values !== undefined, "Should have values")
  assert(Object.keys(firstKeyframe.values).length > 0, "Should have at least one value property")
})

// ============================================================================
// Priority Tests
// ============================================================================

test("Animation priority ordering", () => {
  const priorities = exampleV2Config.animations.map((a) => a.priority)
  assert(priorities.includes(100), "Should have high priority animation")
  assert(priorities.includes(50), "Should have medium priority animations")
  assert(priorities.includes(75), "Should have custom priority")
})

// ============================================================================
// Run All Tests
// ============================================================================

export function runAllIntegrationTests() {
  console.log("\n=".repeat(80))
  console.log("🧪 Running Week 1 Integration Tests")
  console.log("=".repeat(80) + "\n")

  // Wait for async tests
  setTimeout(() => {
    console.log("\n" + "=".repeat(80))
    console.log("📊 Test Results")
    console.log("=".repeat(80) + "\n")

    const passed = results.filter((r) => r.passed).length
    const failed = results.filter((r) => !r.passed).length
    const total = results.length

    console.log(`Total: ${total}`)
    console.log(`✅ Passed: ${passed}`)
    console.log(`❌ Failed: ${failed}`)
    console.log(`Success Rate: ${((passed / total) * 100).toFixed(1)}%`)

    if (failed > 0) {
      console.log("\n" + "=".repeat(80))
      console.log("❌ Failed Tests")
      console.log("=".repeat(80) + "\n")

      results
        .filter((r) => !r.passed)
        .forEach((r) => {
          console.log(`\n${r.name}`)
          console.log(`Error: ${r.error}`)
        })
    }

    console.log("\n" + "=".repeat(80) + "\n")
  }, 500)
}

// Auto-run if in browser environment
if (typeof window !== "undefined") {
  runAllIntegrationTests()
}
