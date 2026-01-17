/**
 * Animation Library
 *
 * Collection of reusable animation presets organized by category
 */

import { Animation } from "../types/animation-v2"

// ============================================================================
// Types
// ============================================================================

export type PresetCategory =
  | "entrances"
  | "exits"
  | "attention"
  | "scrolling"
  | "3d-transforms"
  | "camera"
  | "special"

export interface AnimationPreset {
  id: string
  name: string
  description: string
  category: PresetCategory
  tags: string[]
  thumbnail?: string
  animation: Omit<Animation, "id" | "name">
  parameters?: {
    name: string
    type: "number" | "string" | "boolean"
    default: any
    min?: number
    max?: number
    step?: number
  }[]
}

// ============================================================================
// Entrance Animations
// ============================================================================

export const entrancePresets: AnimationPreset[] = [
  {
    id: "fade-in",
    name: "Fade In",
    description: "Smooth fade in effect",
    category: "entrances",
    tags: ["fade", "opacity", "basic"],
    animation: {
      type: "timeline",
      enabled: true,
      priority: 1,
      easing: "easeOut",
      trigger: { type: "timeline", startTime: 0, duration: 600 },
      targets: [{ type: "html", selector: "" }],
      keyframes: [
        { progress: 0, values: { opacity: 0 } },
        { progress: 1, values: { opacity: 1 } },
      ],
    },
  },
  {
    id: "slide-in-left",
    name: "Slide In Left",
    description: "Slide in from the left",
    category: "entrances",
    tags: ["slide", "position", "direction"],
    animation: {
      type: "timeline",
      enabled: true,
      priority: 1,
      easing: "easeOutBack",
      trigger: { type: "timeline", startTime: 0, duration: 800 },
      targets: [{ type: "html", selector: "" }],
      keyframes: [
        { progress: 0, values: { positionX: -100, opacity: 0 } },
        { progress: 1, values: { positionX: 0, opacity: 1 } },
      ],
    },
  },
  {
    id: "slide-in-right",
    name: "Slide In Right",
    description: "Slide in from the right",
    category: "entrances",
    tags: ["slide", "position", "direction"],
    animation: {
      type: "timeline",
      enabled: true,
      priority: 1,
      easing: "easeOutBack",
      trigger: { type: "timeline", startTime: 0, duration: 800 },
      targets: [{ type: "html", selector: "" }],
      keyframes: [
        { progress: 0, values: { positionX: 100, opacity: 0 } },
        { progress: 1, values: { positionX: 0, opacity: 1 } },
      ],
    },
  },
  {
    id: "slide-in-up",
    name: "Slide In Up",
    description: "Slide in from below",
    category: "entrances",
    tags: ["slide", "position", "direction"],
    animation: {
      type: "timeline",
      enabled: true,
      priority: 1,
      easing: "easeOutCubic",
      trigger: { type: "timeline", startTime: 0, duration: 700 },
      targets: [{ type: "html", selector: "" }],
      keyframes: [
        { progress: 0, values: { positionY: 50, opacity: 0 } },
        { progress: 1, values: { positionY: 0, opacity: 1 } },
      ],
    },
  },
  {
    id: "zoom-in",
    name: "Zoom In",
    description: "Scale up from small",
    category: "entrances",
    tags: ["scale", "zoom"],
    animation: {
      type: "timeline",
      enabled: true,
      priority: 1,
      easing: "easeOutBack",
      trigger: { type: "timeline", startTime: 0, duration: 600 },
      targets: [{ type: "html", selector: "" }],
      keyframes: [
        { progress: 0, values: { scale: 0.3, opacity: 0 } },
        { progress: 1, values: { scale: 1, opacity: 1 } },
      ],
    },
  },
  {
    id: "bounce-in",
    name: "Bounce In",
    description: "Bouncy entrance effect",
    category: "entrances",
    tags: ["bounce", "scale"],
    animation: {
      type: "timeline",
      enabled: true,
      priority: 1,
      easing: "easeOutBounce",
      trigger: { type: "timeline", startTime: 0, duration: 1000 },
      targets: [{ type: "html", selector: "" }],
      keyframes: [
        { progress: 0, values: { scale: 0, opacity: 0 } },
        { progress: 1, values: { scale: 1, opacity: 1 } },
      ],
    },
  },
]

// ============================================================================
// Exit Animations
// ============================================================================

export const exitPresets: AnimationPreset[] = [
  {
    id: "fade-out",
    name: "Fade Out",
    description: "Smooth fade out effect",
    category: "exits",
    tags: ["fade", "opacity", "basic"],
    animation: {
      type: "timeline",
      enabled: true,
      priority: 1,
      easing: "easeIn",
      trigger: { type: "timeline", startTime: 0, duration: 600 },
      targets: [{ type: "html", selector: "" }],
      keyframes: [
        { progress: 0, values: { opacity: 1 } },
        { progress: 1, values: { opacity: 0 } },
      ],
    },
  },
  {
    id: "slide-out-right",
    name: "Slide Out Right",
    description: "Slide out to the right",
    category: "exits",
    tags: ["slide", "position", "direction"],
    animation: {
      type: "timeline",
      enabled: true,
      priority: 1,
      easing: "easeInBack",
      trigger: { type: "timeline", startTime: 0, duration: 600 },
      targets: [{ type: "html", selector: "" }],
      keyframes: [
        { progress: 0, values: { positionX: 0, opacity: 1 } },
        { progress: 1, values: { positionX: 100, opacity: 0 } },
      ],
    },
  },
  {
    id: "zoom-out",
    name: "Zoom Out",
    description: "Scale down to nothing",
    category: "exits",
    tags: ["scale", "zoom"],
    animation: {
      type: "timeline",
      enabled: true,
      priority: 1,
      easing: "easeInBack",
      trigger: { type: "timeline", startTime: 0, duration: 500 },
      targets: [{ type: "html", selector: "" }],
      keyframes: [
        { progress: 0, values: { scale: 1, opacity: 1 } },
        { progress: 1, values: { scale: 0.3, opacity: 0 } },
      ],
    },
  },
]

// ============================================================================
// Attention Seekers
// ============================================================================

export const attentionPresets: AnimationPreset[] = [
  {
    id: "pulse",
    name: "Pulse",
    description: "Pulsing scale effect",
    category: "attention",
    tags: ["pulse", "scale", "loop"],
    animation: {
      type: "timeline",
      enabled: true,
      priority: 1,
      easing: "easeInOutSine",
      trigger: { type: "timeline", startTime: 0, duration: 1000 },
      targets: [{ type: "html", selector: "" }],
      keyframes: [
        { progress: 0, values: { scale: 1 } },
        { progress: 0.5, values: { scale: 1.1 } },
        { progress: 1, values: { scale: 1 } },
      ],
    },
  },
  {
    id: "shake",
    name: "Shake",
    description: "Horizontal shake effect",
    category: "attention",
    tags: ["shake", "position"],
    animation: {
      type: "timeline",
      enabled: true,
      priority: 1,
      easing: "linear",
      trigger: { type: "timeline", startTime: 0, duration: 500 },
      targets: [{ type: "html", selector: "" }],
      keyframes: [
        { progress: 0, values: { positionX: 0 } },
        { progress: 0.2, values: { positionX: -10 } },
        { progress: 0.4, values: { positionX: 10 } },
        { progress: 0.6, values: { positionX: -10 } },
        { progress: 0.8, values: { positionX: 10 } },
        { progress: 1, values: { positionX: 0 } },
      ],
    },
  },
  {
    id: "bounce",
    name: "Bounce",
    description: "Bouncing effect",
    category: "attention",
    tags: ["bounce", "position"],
    animation: {
      type: "timeline",
      enabled: true,
      priority: 1,
      easing: "easeOutBounce",
      trigger: { type: "timeline", startTime: 0, duration: 1000 },
      targets: [{ type: "html", selector: "" }],
      keyframes: [
        { progress: 0, values: { positionY: 0 } },
        { progress: 0.5, values: { positionY: -30 } },
        { progress: 1, values: { positionY: 0 } },
      ],
    },
  },
  {
    id: "wiggle",
    name: "Wiggle",
    description: "Rotation wiggle effect",
    category: "attention",
    tags: ["rotate", "wiggle"],
    animation: {
      type: "timeline",
      enabled: true,
      priority: 1,
      easing: "linear",
      trigger: { type: "timeline", startTime: 0, duration: 600 },
      targets: [{ type: "html", selector: "" }],
      keyframes: [
        { progress: 0, values: { rotation: { x: 0, y: 0, z: 0 } } },
        { progress: 0.25, values: { rotation: { x: 0, y: 0, z: 5 } } },
        { progress: 0.5, values: { rotation: { x: 0, y: 0, z: -5 } } },
        { progress: 0.75, values: { rotation: { x: 0, y: 0, z: 5 } } },
        { progress: 1, values: { rotation: { x: 0, y: 0, z: 0 } } },
      ],
    },
  },
  {
    id: "flash",
    name: "Flash",
    description: "Quick opacity flash",
    category: "attention",
    tags: ["flash", "opacity"],
    animation: {
      type: "timeline",
      enabled: true,
      priority: 1,
      easing: "linear",
      trigger: { type: "timeline", startTime: 0, duration: 500 },
      targets: [{ type: "html", selector: "" }],
      keyframes: [
        { progress: 0, values: { opacity: 1 } },
        { progress: 0.25, values: { opacity: 0.3 } },
        { progress: 0.5, values: { opacity: 1 } },
        { progress: 0.75, values: { opacity: 0.3 } },
        { progress: 1, values: { opacity: 1 } },
      ],
    },
  },
]

// ============================================================================
// 3D Transforms
// ============================================================================

export const transform3DPresets: AnimationPreset[] = [
  {
    id: "rotate-3d",
    name: "3D Rotation",
    description: "Smooth 3D rotation",
    category: "3d-transforms",
    tags: ["3d", "rotate"],
    animation: {
      type: "timeline",
      enabled: true,
      priority: 1,
      easing: "linear",
      trigger: { type: "timeline", startTime: 0, duration: 3000 },
      targets: [{ type: "product3d", productId: "" }],
      keyframes: [
        { progress: 0, values: { rotation: { x: 0, y: 0, z: 0 } } },
        { progress: 1, values: { rotation: { x: 0, y: 360, z: 0 } } },
      ],
    },
  },
  {
    id: "flip-3d",
    name: "3D Flip",
    description: "Flip effect in 3D space",
    category: "3d-transforms",
    tags: ["3d", "flip"],
    animation: {
      type: "timeline",
      enabled: true,
      priority: 1,
      easing: "easeInOutCubic",
      trigger: { type: "timeline", startTime: 0, duration: 1000 },
      targets: [{ type: "product3d", productId: "" }],
      keyframes: [
        { progress: 0, values: { rotation: { x: 0, y: 0, z: 0 } } },
        { progress: 1, values: { rotation: { x: 180, y: 0, z: 0 } } },
      ],
    },
  },
]

// ============================================================================
// Library Manager
// ============================================================================

export class AnimationLibrary {
  private presets: Map<string, AnimationPreset> = new Map()

  constructor() {
    this.loadDefaultPresets()
  }

  /**
   * Load default preset collection
   */
  private loadDefaultPresets(): void {
    const allPresets = [
      ...entrancePresets,
      ...exitPresets,
      ...attentionPresets,
      ...transform3DPresets,
    ]

    allPresets.forEach((preset) => {
      this.presets.set(preset.id, preset)
    })

    console.log(`[AnimationLibrary] Loaded ${allPresets.length} presets`)
  }

  /**
   * Get all presets
   */
  getAllPresets(): AnimationPreset[] {
    return Array.from(this.presets.values())
  }

  /**
   * Get presets by category
   */
  getByCategory(category: PresetCategory): AnimationPreset[] {
    return this.getAllPresets().filter((p) => p.category === category)
  }

  /**
   * Search presets
   */
  search(query: string): AnimationPreset[] {
    const lowerQuery = query.toLowerCase()
    return this.getAllPresets().filter(
      (p) =>
        p.name.toLowerCase().includes(lowerQuery) ||
        p.description.toLowerCase().includes(lowerQuery) ||
        p.tags.some((tag) => tag.toLowerCase().includes(lowerQuery))
    )
  }

  /**
   * Get preset by ID
   */
  getPreset(id: string): AnimationPreset | undefined {
    return this.presets.get(id)
  }

  /**
   * Create animation from preset
   */
  createFromPreset(
    presetId: string,
    overrides: Partial<Pick<Animation, "id" | "name" | "targets">>
  ): Animation | null {
    const preset = this.presets.get(presetId)
    if (!preset) return null

    return {
      ...preset.animation,
      id: overrides.id || `anim-${Date.now()}`,
      name: overrides.name || preset.name,
      targets: overrides.targets || preset.animation.targets,
    } as Animation
  }

  /**
   * Add custom preset
   */
  addPreset(preset: AnimationPreset): void {
    this.presets.set(preset.id, preset)
  }

  /**
   * Remove preset
   */
  removePreset(id: string): void {
    this.presets.delete(id)
  }

  /**
   * Get categories
   */
  getCategories(): PresetCategory[] {
    return ["entrances", "exits", "attention", "scrolling", "3d-transforms", "camera", "special"]
  }

  /**
   * Get preset count by category
   */
  getCountByCategory(): Record<PresetCategory, number> {
    const counts: any = {}
    this.getCategories().forEach((cat) => {
      counts[cat] = this.getByCategory(cat).length
    })
    return counts
  }
}
