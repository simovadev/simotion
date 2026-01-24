"use client"

import type React from "react"

import { useState, useEffect, useRef } from "react"
import { Button } from "@/components/ui/button"
import { Slider } from "@/components/ui/slider"
import { Input } from "@/components/ui/input"
import { Label } from "@/components/ui/label"
import { Tabs, TabsContent, TabsList, TabsTrigger } from "@/components/ui/tabs"
import { Switch } from "@/components/ui/switch"
import { Textarea } from "@/components/ui/textarea"
import { Badge } from "@/components/ui/badge"
import { Checkbox } from "@/components/ui/checkbox"
import { Select, SelectContent, SelectItem, SelectTrigger, SelectValue } from "@/components/ui/select"
import {
  ChevronDown,
  ChevronUp,
  ChevronLeft,
  ChevronRight,
  Copy,
  Download,
  RotateCcw,
  Play,
  Pause,
  Trash,
  Trash2,
  CopyPlus,
  Upload,
  Move,
  Hand,
  Settings as SettingsIcon,
  ArrowsUpFromLine,
  RotateCw,
  Lightbulb,
  Eye,
  EyeOff,
  Sparkles,
  GripVertical,
  Zap,
  Info,
  Plus,
} from "lucide-react"
import { cn } from "@/lib/utils"
import { SettingsPanel } from "./settings-panel"
import { modelCache } from "@/lib/model-cache"
import {
  DndContext,
  closestCenter,
  KeyboardSensor,
  PointerSensor,
  useSensor,
  useSensors,
  DragEndEvent,
} from '@dnd-kit/core'
import {
  arrayMove,
  SortableContext,
  sortableKeyboardCoordinates,
  useSortable,
  verticalListSortingStrategy,
} from '@dnd-kit/sortable'
import { CSS } from '@dnd-kit/utilities'

// ============================================
// ANIMATION TRIGGER MODES
// ============================================

export type AnimationTriggerMode =
  | "scroll"      // Triggered by scroll position (default)
  | "time"        // Triggered by elapsed time
  | "hover"       // Triggered by mouse hover
  | "click"       // Triggered by click
  | "viewport"    // Triggered when element enters viewport
  | "loop"        // Continuous loop animation

export const TRIGGER_MODE_LABELS: Record<AnimationTriggerMode, string> = {
  scroll: "Scroll",
  time: "Temps (Timeline)",
  hover: "Survol (Hover)",
  click: "Clic (Click)",
  viewport: "Apparition (Viewport)",
  loop: "Boucle (Loop)"
}

export interface CameraKeyframe {
  id: string
  progress: number
  position: { x: number; y: number; z: number }
  lookAt: { x: number; y: number; z: number }
  fov: number
  trigger?: AnimationTriggerMode          // Which timeline mode this keyframe belongs to (scroll, time, loop, etc.)
  // Depth of Field
  focusEnabled?: boolean                  // Enable/disable depth of field effect
  focusDistance?: number                  // Distance to focus point (in meters)
  aperture?: number                       // Aperture size (controls blur intensity, 0.0001-0.1)
  maxBlur?: number                        // Maximum blur amount (0-0.01)
}

export interface ProductKeyframe {
  id: string
  progress: number
  position: { x: number; y: number; z: number }
  rotation: { x: number; y: number; z: number } // Now in degrees for easier editing
  scale: number
  opacity: number
  trigger?: AnimationTriggerMode          // Which timeline mode this keyframe belongs to
}

// Scroll Sticky Section - blocks visual scrolling while animations continue
export interface ScrollStickySection {
  id: string
  selector: string          // CSS selector: "section.hero", ".product-showcase", etc.
  start: number            // Start of sticky range (0-1, e.g., 0.2 = 20%)
  end: number              // End of sticky range (0-1, e.g., 0.8 = 80%)
  stickyAt: number         // Visual position to lock at (0-1, e.g., 0.2 = stay at 20%)
  enabled: boolean         // Enable/disable this sticky section
  name?: string            // Optional display name
}

export interface ProductConfig {
  name: string
  modelUrl: string // URL to the 3D model file (can be: blob URL, /models/file.glb, or data:model/...;base64,...)

  // Base64 embedded model (for export/import)
  modelData?: string  // data:model/gltf-binary;base64,...

  // Embedded textures (for OBJ files)
  textures?: {
    fileName: string
    data: string  // data:image/png;base64,...
  }[]

  keyframes: ProductKeyframe[]
  visible: boolean
}

export interface Model3DConfig {
  id: string
  name: string
  url: string
  previewImage?: string
}

export interface ProjectSettings {
  modelsPath: string // Parent path to scan for 3D models
  availableModels: Model3DConfig[] // List of discovered models
  projectName: string
  projectDescription: string
  useEnvironmentLighting?: boolean // Enable/disable Environment preset for ambient lighting
  showGround?: boolean // Enable/disable ground plane and shadows
  backgroundPageUrl?: string // URL of HTML page to load and animate
  loadedHtmlFile?: string // Name of loaded HTML file (for display)
  loadedHtmlContent?: string // Body content of loaded HTML file
  loadedHtmlStyles?: string // Extracted styles from loaded HTML file
  skyboxImage?: string // Skybox image as base64 data URL
}


export interface LightKeyframe {
  id: string
  progress: number
  position: { x: number; y: number; z: number }
  rotation?: { x: number; y: number; z: number } // Direction in degrees
  intensity: number
  color: string
  range?: number // Distance the light reaches (point/spot lights)
  decay?: number // How fast light dims with distance (0-2, default 2)
  angle?: number // Spotlight cone angle in degrees (default 60)
  penumbra?: number // Spotlight edge softness (0-1, default 0)
  castShadow?: boolean // Whether this light casts shadows (directional/spot lights)
  target?: { x: number; y: number; z: number } // Target position for directional lights
}

export interface LightConfig {
  id: string
  type: "ambient" | "directional" | "point" | "spot"
  name: string
  keyframes: LightKeyframe[] // Animated properties
  visible: boolean
}

// ============================================
// SIMOTION - HTML Element Animation Interfaces
// ============================================

export interface HTMLElementKeyframe {
  id: string
  progress: number           // 0-1 normalized (works for any trigger type)

  // Position & Dimensions
  positionX: number          // percentage (0-100)
  positionY: number          // percentage (0-100)
  width: number | 'auto'     // pixels or auto
  height: number | 'auto'    // pixels or auto

  // Basic Transform
  opacity: number            // 0-1
  scale: number              // 1 = 100%
  rotation2D: number         // degrees
  transformOrigin: string    // e.g. "center center"
  zIndex: number             // z-index (< 10 = derrière 3D, > 10 = devant 3D)

  // Advanced Transform
  skewX?: number             // degrees
  skewY?: number             // degrees

  // CSS Filters
  blur?: number              // pixels (0 = no blur)

  // Colors
  backgroundColor?: string   // CSS color (e.g. "#ff0000", "rgba(255,0,0,0.5)")
  borderColor?: string       // CSS color
  textColor?: string         // CSS color

  // Borders
  borderWidth?: number       // pixels
  borderRadius?: number      // pixels

  // Box Shadow
  boxShadowX?: number        // pixels
  boxShadowY?: number        // pixels
  boxShadowBlur?: number     // pixels
  boxShadowSpread?: number   // pixels
  boxShadowColor?: string    // CSS color

  // Clip Path (for reveal effects)
  clipPath?: string          // CSS clip-path value (e.g. "inset(0 50% 0 0)")

  // Typography
  fontSize?: number          // pixels (relative change)
  letterSpacing?: number     // pixels
  fontFamily?: string        // Font family (e.g. "Arial", "Times New Roman")
}

export interface HTMLElementAnimation {
  id: string
  name: string                    // Display name (e.g., "Load Animation", "Scroll Fade")
  trigger: AnimationTriggerMode   // scroll, time, hover, click, viewport, loop
  duration?: number               // Duration in seconds (for time/loop modes, default 10s)
  delay?: number                  // Delay before starting (in seconds, default 0s)
  easing?: string                 // Easing function (e.g., "ease-in-out")
  loop?: boolean                  // Whether to loop (for time mode, default false)
  keyframes: HTMLElementKeyframe[]
}

export interface HTMLElementConfig {
  id: string
  name: string               // Display name (e.g. "Hero Title")
  selector: string           // Stable CSS selector
  originalStyles: {          // Original styles for reset
    position: string
    transform: string
    opacity: string
    width: string
    height: string
    fontSize: string
    fontFamily: string
  }
  visible: boolean
  inFrontOf3D: boolean       // If true, element is cloned and rendered in front of 3D scene
  animations: HTMLElementAnimation[]  // Multiple animations with different triggers
}

export interface ScannedElement {
  element: HTMLElement
  selector: string
  tagName: string
  id?: string
  classes: string[]
  boundingRect: DOMRect
}

// ============================================
// GRAPHICS EFFECTS (Post-Processing + Particles)
// ============================================

export interface PostProcessingConfig {
  bloom?: { enabled: boolean; intensity?: number; luminanceThreshold?: number }
  vignette?: { enabled: boolean; darkness?: number; offset?: number }
  chromaticAberration?: { enabled: boolean; offset?: number }
  depthOfField?: { enabled: boolean; focusDistance?: number; bokehScale?: number }
  noise?: { enabled: boolean; opacity?: number }
  ssao?: { enabled: boolean; radius?: number; intensity?: number; samples?: number }
  godRays?: { enabled: boolean; sunPosition?: { x: number; y: number; z: number }; density?: number; weight?: number; decay?: number; samples?: number }
}

export interface ParticleConfig {
  sparkles?: { enabled: boolean; count?: number; size?: number; speed?: number; color?: string }
  stars?: { enabled: boolean; count?: number; radius?: number }
  rain?: { enabled: boolean; count?: number; speed?: number }
  snow?: { enabled: boolean; count?: number; speed?: number }
  fireflies?: { enabled: boolean; count?: number; color?: string }
  confetti?: { enabled: boolean; count?: number; speed?: number }
  smoke?: { enabled: boolean; count?: number; color?: string }
  bubbles?: { enabled: boolean; count?: number; speed?: number }
}

export interface AnimationConfig {
  settings: ProjectSettings
  camera: {
    keyframes: CameraKeyframe[]
    transitions: CameraTransition[] // Visual transitions between keyframes
    damping: number
  }
  products: {
    [key: string]: ProductConfig // Dynamic products instead of fixed watch/iphone/macbook
  }
  lights: LightConfig[]
  htmlElements: HTMLElementConfig[] // Simotion - animated HTML elements
  scrollStickySections: ScrollStickySection[] // Scroll sections that block visual scrolling
  postProcessing?: PostProcessingConfig // Graphics effects - Post-processing
  particles?: ParticleConfig // Graphics effects - Particles
  globalDamping: number
  useWorldRotation: boolean
}

export const defaultConfig: AnimationConfig = {
  settings: {
    modelsPath: "/models",
    availableModels: [], // Empty - will be populated by scanning
    projectName: "3D Scroll Experience",
    projectDescription: "Interactive 3D scroll animation with dynamic models",
    useEnvironmentLighting: true, // Environment lighting activé par défaut
    showGround: false, // Sol désactivé par défaut
    animationTriggerMode: "scroll", // Par défaut: déclenchement au scroll
    animationDuration: 10, // 10 secondes pour les animations temporelles
    animationLoop: false, // Pas de boucle par défaut
  },
  camera: {
    keyframes: [], // Pas de keyframes par défaut
    transitions: [], // Pas de transitions par défaut
    damping: 0.035,
  },
  products: {}, // Empty - will be populated by scanning

  // Three-point lighting setup by default for professional illumination
  lights: [
    // Ambient light - soft global illumination
    {
      id: 'default-ambient',
      type: 'ambient' as const,
      color: '#ffffff',
      intensity: 3,
      visible: true,
    },
    // Key light - main directional light
    {
      id: 'default-key',
      type: 'directional' as const,
      color: '#ffffff',
      intensity: 5,
      position: { x: 5, y: 10, z: 7.5 },
      target: { x: 0, y: 0, z: 0 },
      castShadow: true,
      visible: true,
    },
    // Fill light - softer light to reduce harsh shadows
    {
      id: 'default-fill',
      type: 'directional' as const,
      color: '#b3d9ff',
      intensity: 2.5,
      position: { x: -5, y: 5, z: 5 },
      target: { x: 0, y: 0, z: 0 },
      castShadow: false,
      visible: true,
    },
  ],

  htmlElements: [], // Simotion - no HTML elements by default
  scrollStickySections: [], // No sticky sections by default
  postProcessing: {}, // No post-processing effects by default
  particles: {}, // No particle effects by default
  globalDamping: 0.04,
  useWorldRotation: true,
}

// ============================================
// BACKWARD COMPATIBILITY & ANIMATION HELPERS
// ============================================

/**
 * Migrates old format (keyframes array) to new format (animations array)
 * for backward compatibility with saved configs
 */
export function migrateHTMLElementToV2(element: any): HTMLElementConfig {
  // If already in new format, return as is (with inFrontOf3D default)
  if (element.animations && Array.isArray(element.animations)) {
    return {
      ...element,
      inFrontOf3D: element.inFrontOf3D !== undefined ? element.inFrontOf3D : true
    } as HTMLElementConfig
  }

  // Migrate from old format (direct keyframes array)
  const keyframes = element.keyframes || []

  return {
    ...element,
    inFrontOf3D: element.inFrontOf3D !== undefined ? element.inFrontOf3D : true,
    animations: keyframes.length > 0 ? [{
      id: `scroll-${Date.now()}`,
      name: "Scroll Animation",
      trigger: "scroll",
      keyframes: keyframes.map((kf: any) => ({
        ...kf,
        progress: kf.progress !== undefined ? kf.progress : (kf.scrollPosition || 0)
      }))
    }] : []
  }
}

/**
 * Gets the default animation for a given trigger type
 * Creates a new one if it doesn't exist
 */
export function getOrCreateAnimation(
  element: HTMLElementConfig,
  trigger: AnimationTriggerMode
): HTMLElementAnimation {
  // Find existing animation with this trigger
  const existing = element.animations.find(anim => anim.trigger === trigger)
  if (existing) return existing

  // Create new animation with default values
  const newAnimation: HTMLElementAnimation = {
    id: `${trigger}-${Date.now()}`,
    name: TRIGGER_MODE_LABELS[trigger],
    trigger,
    duration: trigger === "time" || trigger === "loop" ? 10 : undefined,
    delay: 0,
    easing: "ease-in-out",
    loop: trigger === "loop" ? true : false,
    keyframes: []
  }

  return newAnimation
}

/**
 * Gets all animations of a specific trigger type
 */
export function getAnimationsByTrigger(
  element: HTMLElementConfig,
  trigger: AnimationTriggerMode
): HTMLElementAnimation[] {
  return element.animations.filter(anim => anim.trigger === trigger)
}

/**
 * Gets the primary (first) animation for backward compatibility
 * with code that expects a single keyframes array
 */
export function getPrimaryAnimation(element: HTMLElementConfig): HTMLElementAnimation | null {
  return element.animations.length > 0 ? element.animations[0] : null
}

/**
 * Gets keyframes for a specific animation by ID
 */
export function getAnimationKeyframes(
  element: HTMLElementConfig,
  animationId: string
): HTMLElementKeyframe[] {
  const animation = element.animations.find(anim => anim.id === animationId)
  return animation?.keyframes || []
}

interface Vector3InputProps {
  label: string
  value: { x: number; y: number; z: number }
  onChange: (value: { x: number; y: number; z: number }) => void
  step?: number
}

function Vector3Input({ label, value, onChange, step = 0.1 }: Vector3InputProps) {
  // Add default value if undefined
  const safeValue = value || { x: 0, y: 0, z: 0 }

  return (
    <div className="space-y-2">
      <Label className="text-xs text-white/70">{label}</Label>
      <div className="grid grid-cols-3 gap-2">
        {(["x", "y", "z"] as const).map((axis) => (
          <div key={axis} className="flex items-center gap-1">
            <span className="text-xs text-white/70 w-3">{axis.toUpperCase()}</span>
            <Input
              type="number"
              step={step}
              value={safeValue[axis]}
              onChange={(e) => onChange({ ...safeValue, [axis]: Number.parseFloat(e.target.value) || 0 })}
              className="h-7 text-xs"
            />
          </div>
        ))}
      </div>
    </div>
  )
}

interface KeyframeEditorProps {
  keyframe: CameraKeyframe | ProductKeyframe
  type: "camera" | "product"
  onUpdate: (keyframe: CameraKeyframe | ProductKeyframe) => void
  onDelete: () => void
  onDuplicate: () => void
  isSelected?: boolean
  onSelect?: () => void
  isLastKeyframe?: boolean  // For camera keyframes - determines if transition selector should be shown
}

function KeyframeEditor({ keyframe, type, onUpdate, onDelete, onDuplicate, isSelected, onSelect, isLastKeyframe }: KeyframeEditorProps) {
  const [expanded, setExpanded] = useState(false)

  const handleClick = () => {
    // Sélectionner la keyframe au clic (pour produits et caméra)
    if (onSelect) {
      onSelect()
    }
    setExpanded(!expanded)
  }

  return (
    <div className={`border rounded-lg overflow-hidden transition-all ${isSelected ? 'border-white/30 ring-2 ring-white/30/30 shadow-lg' : 'border-white/20'}`}>
      <div
        className={`flex items-center justify-between p-3 cursor-pointer transition-colors ${isSelected ? 'bg-white/[0.10]' : 'bg-white/[0.08]'}`}
        onClick={handleClick}
      >
        <div className="flex items-center gap-3">
          <div className={`w-2 h-2 rounded-full ${isSelected ? 'bg-white/[0.15] animate-pulse' : 'bg-primary'}`} />
          <span className="text-sm font-medium">@ {(keyframe.progress * 100).toFixed(0)}%</span>
          {isSelected && <span className="text-xs bg-white/[0.15] text-white px-2 py-0.5 rounded-full">Sélectionné</span>}
        </div>
        <div className="flex items-center gap-2">
          <Button
            variant="ghost"
            size="icon"
            className="h-7 w-7"
            onClick={(e) => {
              e.stopPropagation()
              onDuplicate()
            }}
            title="Duplicate keyframe"
          >
            <CopyPlus className="w-4 h-4 text-white/70" />
          </Button>
          <Button
            variant="ghost"
            size="icon"
            className="h-7 w-7"
            onClick={(e) => {
              e.stopPropagation()
              onDelete()
            }}
            title="Delete keyframe"
          >
            <Trash2 className="w-4 h-4 text-destructive" />
          </Button>
          {expanded ? <ChevronUp className="w-4 h-4" /> : <ChevronDown className="w-4 h-4" />}
        </div>
      </div>

      {expanded && (
        <div className="p-3 space-y-4 bg-transparent">
          <div className="space-y-2">
            <Label className="text-xs text-white/70">Progress Position</Label>
            <div className="flex items-center gap-3">
              <Input
                type="number"
                step={0.01}
                value={keyframe.progress}
                onChange={(e) => onUpdate({ ...keyframe, progress: Number.parseFloat(e.target.value) || 0 })}
                className="h-7 text-xs flex-1"
              />
            </div>
          </div>

          <Vector3Input
            label="Position"
            value={keyframe.position}
            onChange={(position) => onUpdate({ ...keyframe, position })}
          />

          {type === "camera" && "lookAt" in keyframe && (
            <>
              <Vector3Input
                label="Look At"
                value={keyframe.lookAt}
                onChange={(lookAt) => onUpdate({ ...keyframe, lookAt })}
              />
              <div className="space-y-2">
                <Label className="text-xs text-white/70">FOV</Label>
                <div className="flex items-center gap-3">
                  <Input
                    type="number"
                    step={1}
                    value={keyframe.fov}
                    onChange={(e) => onUpdate({ ...keyframe, fov: Number.parseFloat(e.target.value) || 28 })}
                    className="h-7 text-xs flex-1"
                  />
                  <span className="text-xs text-white/70">°</span>
                </div>
              </div>

              {/* Depth of Field */}
            </>
          )}

          {type === "product" && "rotation" in keyframe && (
            <>
              <Vector3Input
                label="Rotation (degrees - world)"
                value={keyframe.rotation}
                onChange={(rotation) => onUpdate({ ...keyframe, rotation })}
                step={5}
              />
              <div className="space-y-2">
                <Label className="text-xs text-white/70">Scale</Label>
                <div className="flex items-center gap-3">
                  <Input
                    type="number"
                    step={0.1}
                    value={keyframe.scale}
                    onChange={(e) => onUpdate({ ...keyframe, scale: Number.parseFloat(e.target.value) || 1 })}
                    className="h-7 text-xs flex-1"
                  />
                </div>
              </div>
              <div className="space-y-2">
                <Label className="text-xs text-white/70">Opacity</Label>
                <div className="flex items-center gap-3">
                  <Input
                    type="number"
                    step={0.01}
                    value={keyframe.opacity}
                    onChange={(e) => onUpdate({ ...keyframe, opacity: Number.parseFloat(e.target.value) || 0 })}
                    className="h-7 text-xs flex-1"
                  />
                </div>
              </div>
            </>
          )}
        </div>
      )}
    </div>
  )
}

// Sortable wrapper for KeyframeEditor with drag handle
interface SortableKeyframeProps {
  id: string
  keyframe: CameraKeyframe
  originalIndex: number
  isSelected: boolean
  isLastKeyframe?: boolean
  onUpdate: (updated: CameraKeyframe) => void
  onDelete: () => void
  onDuplicate: () => void
  onSelect: () => void
}

function SortableKeyframe({ id, keyframe, originalIndex, isSelected, isLastKeyframe, onUpdate, onDelete, onDuplicate, onSelect }: SortableKeyframeProps) {
  const {
    attributes,
    listeners,
    setNodeRef,
    transform,
    transition,
    isDragging,
  } = useSortable({ id })

  const style = {
    transform: CSS.Transform.toString(transform),
    transition,
    opacity: isDragging ? 0.5 : 1,
  }

  return (
    <div ref={setNodeRef} style={style} className="flex items-start gap-2">
      <button
        className="mt-3 cursor-grab active:cursor-grabbing text-white/40 hover:text-white/70 transition-colors"
        {...attributes}
        {...listeners}
      >
        <GripVertical className="h-4 w-4" />
      </button>
      <div className="flex-1">
        <KeyframeEditor
          keyframe={keyframe}
          type="camera"
          onUpdate={onUpdate}
          onDelete={onDelete}
          onDuplicate={onDuplicate}
          isSelected={isSelected}
          onSelect={onSelect}
          isLastKeyframe={isLastKeyframe}
        />
      </div>
    </div>
  )
}

function isLikelyRadians(rotation: { x: number; y: number; z: number }): boolean {
  // If any rotation value is between -7 and 7 (but not 0), it's likely radians
  // Degrees would typically be larger values like 30, 45, 90, etc.
  const values = [Math.abs(rotation.x), Math.abs(rotation.y), Math.abs(rotation.z)]
  const nonZeroValues = values.filter((v) => v > 0.01)
  if (nonZeroValues.length === 0) return false
  // If all non-zero values are less than 2*PI (~6.28), likely radians
  return nonZeroValues.every((v) => v < 7)
}

function radToDeg(rad: number): number {
  return (rad * 180) / Math.PI
}

export function convertOldConfigFormat(loadedConfig: any): AnimationConfig {
  const converted = { ...loadedConfig }

  // Check if products exist and convert rotations if they look like radians
  if (converted.products) {
    // Iterate over all products dynamically instead of hardcoded keys
    for (const productKey of Object.keys(converted.products)) {
      const product = converted.products[productKey]
      if (product?.keyframes) {
        product.keyframes = product.keyframes.map((kf: any) => {
          if (kf.rotation && isLikelyRadians(kf.rotation)) {
            return {
              ...kf,
              rotation: {
                x: radToDeg(kf.rotation.x),
                y: radToDeg(kf.rotation.y),
                z: radToDeg(kf.rotation.z),
              },
            }
          }
          return kf
        })
      }
    }
  }

  // Convert old light format to new keyframe-based format
  if (converted.lights) {
    converted.lights = converted.lights.map((light: any) => {
      // If light doesn't have keyframes, create one from old properties
      if (!light.keyframes || light.keyframes.length === 0) {
        return {
          ...light,
          keyframes: [
            {
              id: `lkf-${Date.now()}-${Math.random()}`,
              progress: 0,
              position: light.position || { x: 0, y: 10, z: 0 },
              intensity: light.intensity ?? 1,
              color: light.color || "#ffffff",
            },
          ],
        }
      }
      return light
    })
  }

  // Remove any textSections from old configs (deprecated)
  delete converted.textSections
  // Remove any cms from old configs (deprecated)
  delete converted.cms

  return converted
}

interface AnimationEditorProps {
  config: AnimationConfig
  onConfigChange: (config: AnimationConfig) => void
  currentScroll: number
  onScrollChange: (scroll: number) => void
  grabMode: string | null
  onGrabModeChange: (mode: string | null) => void
  gizmoMode: string | null
  onGizmoModeChange: (mode: string | null) => void
  gizmoType: "translate" | "rotate"
  onGizmoTypeChange: (type: "translate" | "rotate") => void
  lightGizmoMode: string | null
  onLightGizmoModeChange: (lightId: string | null) => void
  lightGizmoType: "translate" | "rotate"
  onLightGizmoTypeChange: (type: "translate" | "rotate") => void
  freeCameraMode: boolean
  onFreeCameraModeChange: (enabled: boolean) => void
  showLightGizmos: boolean
  onShowLightGizmosChange: (show: boolean) => void
  showEnvironmentGizmo: boolean
  onShowEnvironmentGizmoChange: (show: boolean) => void
  showDOFFocusPlane?: boolean
  onShowDOFFocusPlaneChange?: (show: boolean) => void
  selectedProductKeyframeIndex: { [productId: string]: number | null }
  onSelectProductKeyframe: (productId: string, index: number | null) => void
  selectedCameraKeyframeIndex: number | null
  onSelectCameraKeyframe: (index: number | null) => void
  selectedHTMLKeyframeId: { [elementId: string]: string | null }
  onSelectHTMLKeyframe: (elementId: string, keyframeId: string | null) => void
  // Simotion props
  simotionEnabled?: boolean
  onSimotionEnabledChange?: (enabled: boolean) => void
  // Timeline filter
  timelineFilter?: AnimationTriggerMode
  onTimelineFilterChange?: (filter: AnimationTriggerMode) => void
  // Timeline playback
  isPlaying?: boolean
  onIsPlayingChange?: (playing: boolean) => void
  // Layout mode
  layoutMode?: 'floating' | 'side'
  collapsed?: boolean
  onCollapsedChange?: (collapsed: boolean) => void
}

// Collapsed Side Panel Component
function CollapsedSidePanel({
  onExpand,
  mainTab,
  onMainTabChange
}: {
  onExpand: () => void
  mainTab: string
  onMainTabChange: (tab: string) => void
}) {
  return (
    <div className="flex flex-col items-center gap-3 p-3 h-full bg-background/5">
      <Button
        variant="ghost"
        size="icon"
        className="h-8 w-8 text-white hover:bg-white/20"
        onClick={onExpand}
      >
        <ChevronLeft className="w-4 h-4" />
      </Button>

      <div className="flex flex-col gap-2">
        <Button
          variant={mainTab === "3d" ? "default" : "ghost"}
          size="icon"
          className="h-8 w-8 text-white hover:bg-white/20"
          onClick={() => { onMainTabChange("3d"); onExpand(); }}
          title="Scène 3D"
        >
          🎬
        </Button>
        <Button
          variant={mainTab === "html" ? "default" : "ghost"}
          size="icon"
          className="h-8 w-8 text-white hover:bg-white/20"
          onClick={() => { onMainTabChange("html"); onExpand(); }}
          title="HTML"
        >
          H
        </Button>
        <Button
          variant={mainTab === "lights" ? "default" : "ghost"}
          size="icon"
          className="h-8 w-8 text-white hover:bg-white/20"
          onClick={() => { onMainTabChange("lights"); onExpand(); }}
          title="Lumières"
        >
          <Lightbulb className="w-4 h-4" />
        </Button>
        <Button
          variant={mainTab === "graphics" ? "default" : "ghost"}
          size="icon"
          className="h-8 w-8 text-white hover:bg-white/20"
          onClick={() => { onMainTabChange("graphics"); onExpand(); }}
          title="Effets Graphiques"
        >
          <Sparkles className="w-4 h-4" />
        </Button>
        <Button
          variant={mainTab === "settings" ? "default" : "ghost"}
          size="icon"
          className="h-8 w-8 text-white hover:bg-white/20"
          onClick={() => { onMainTabChange("settings"); onExpand(); }}
          title="Paramètres"
        >
          <SettingsIcon className="w-4 h-4" />
        </Button>
      </div>
    </div>
  )
}

export function AnimationEditor({
  config,
  onConfigChange,
  currentScroll,
  onScrollChange,
  grabMode,
  onGrabModeChange,
  gizmoMode,
  onGizmoModeChange,
  gizmoType,
  onGizmoTypeChange,
  lightGizmoMode,
  onLightGizmoModeChange,
  lightGizmoType,
  onLightGizmoTypeChange,
  freeCameraMode,
  onFreeCameraModeChange,
  showLightGizmos,
  onShowLightGizmosChange,
  showEnvironmentGizmo,
  onShowEnvironmentGizmoChange,
  showDOFFocusPlane,
  onShowDOFFocusPlaneChange,
  selectedProductKeyframeIndex,
  onSelectProductKeyframe,
  selectedCameraKeyframeIndex,
  onSelectCameraKeyframe,
  selectedHTMLKeyframeId,
  onSelectHTMLKeyframe,
  simotionEnabled = false,
  onSimotionEnabledChange,
  timelineFilter: propTimelineFilter,
  onTimelineFilterChange,
  isPlaying: propIsPlaying,
  onIsPlayingChange,
  layoutMode = 'floating',
  collapsed = false,
  onCollapsedChange,
}: AnimationEditorProps) {
  const [isOpen, setIsOpen] = useState(true)
  const isPlaying = propIsPlaying ?? false
  const [mainTab, setMainTab] = useState<"3d" | "html" | "lights" | "graphics" | "settings">("3d")
  const [panelWidth, setPanelWidth] = useState(480) // Wider default (was 320px)
  const [isResizing, setIsResizing] = useState(false)
  const fileInputRef = useRef<HTMLInputElement>(null)

  const [panelPosition, setPanelPosition] = useState({ x: 16, y: 16 })
  const [isDragging, setIsDragging] = useState(false)
  const dragOffset = useRef({ x: 0, y: 0 })
  const panelRef = useRef<HTMLDivElement>(null)
  const resizeStartX = useRef(0)
  const resizeStartWidth = useRef(0)
  const hasMigratedLights = useRef(false)

  // État pour suivre quel trigger d'animation est sélectionné pour chaque élément HTML
  const [selectedAnimationTrigger, setSelectedAnimationTrigger] = useState<{ [elementId: string]: AnimationTriggerMode }>({})

  // Timeline filter - use prop if provided, otherwise use internal state
  const timelineFilter = propTimelineFilter || 'scroll'
  const setTimelineFilter = onTimelineFilterChange || (() => {})

  // Durée maximale pour la timeline en mode "temps" (en secondes)
  const [timelineMaxDuration, setTimelineMaxDuration] = useState<number>(10)

  const SNAP_THRESHOLD = 30

  // Drag & drop sensors for camera timeline
  const dndSensors = useSensors(
    useSensor(PointerSensor),
    useSensor(KeyboardSensor, {
      coordinateGetter: sortableKeyboardCoordinates,
    })
  )

  // Auto-migrate lights without keyframes
  useEffect(() => {
    if (hasMigratedLights.current) return

    const needsMigration = config.lights.some(
      (light) => !light.keyframes || light.keyframes.length === 0
    )

    if (needsMigration) {
      console.log("[v0] Auto-migrating lights without keyframes...")
      hasMigratedLights.current = true

      const migratedLights = config.lights.map((light) => {
        if (!light.keyframes || light.keyframes.length === 0) {
          return {
            ...light,
            keyframes: [
              {
                id: `lkf-${Date.now()}-${Math.random()}`,
                progress: 0,
                position: { x: 0, y: 10, z: 0 },
                intensity: 1,
                color: "#ffffff",
              },
            ],
          }
        }
        return light
      })

      onConfigChange({
        ...config,
        lights: migratedLights,
      })
    }
  }, [config.lights])

  useEffect(() => {
    if (!isDragging) return

    const handleMouseMove = (e: MouseEvent) => {
      setPanelPosition({
        x: e.clientX - dragOffset.current.x,
        y: e.clientY - dragOffset.current.y,
      })
    }

    const handleMouseUp = () => {
      setIsDragging(false)

      // Snap to edges
      const panelWidth = panelRef.current?.offsetWidth || 320
      const panelHeight = panelRef.current?.offsetHeight || 600
      const windowWidth = window.innerWidth
      const windowHeight = window.innerHeight

      setPanelPosition((prev) => {
        let newX = prev.x
        let newY = prev.y

        // Snap to left edge
        if (prev.x < SNAP_THRESHOLD) {
          newX = 16
        }
        // Snap to right edge
        else if (prev.x + panelWidth > windowWidth - SNAP_THRESHOLD) {
          newX = windowWidth - panelWidth - 16
        }

        // Snap to top edge
        if (prev.y < SNAP_THRESHOLD) {
          newY = 16
        }
        // Snap to bottom edge
        else if (prev.y + panelHeight > windowHeight - SNAP_THRESHOLD) {
          newY = windowHeight - panelHeight - 16
        }

        return { x: newX, y: newY }
      })
    }

    document.addEventListener("mousemove", handleMouseMove)
    document.addEventListener("mouseup", handleMouseUp)

    return () => {
      document.removeEventListener("mousemove", handleMouseMove)
      document.removeEventListener("mouseup", handleMouseUp)
    }
  }, [isDragging])

  // Resize handler
  useEffect(() => {
    if (!isResizing) return

    const handleMouseMove = (e: MouseEvent) => {
      const deltaX = e.clientX - resizeStartX.current
      const newWidth = Math.max(320, Math.min(800, resizeStartWidth.current + deltaX))
      setPanelWidth(newWidth)
    }

    const handleMouseUp = () => {
      setIsResizing(false)
    }

    document.addEventListener("mousemove", handleMouseMove)
    document.addEventListener("mouseup", handleMouseUp)

    return () => {
      document.removeEventListener("mousemove", handleMouseMove)
      document.removeEventListener("mouseup", handleMouseUp)
    }
  }, [isResizing])

  const handleHeaderMouseDown = (e: React.MouseEvent) => {
    // Only start drag if clicking on header area, not buttons
    if ((e.target as HTMLElement).closest("button")) return
    dragOffset.current = {
      x: e.clientX - panelPosition.x,
      y: e.clientY - panelPosition.y,
    }
    setIsDragging(true)
  }

  const handleResizeMouseDown = (e: React.MouseEvent) => {
    e.preventDefault()
    e.stopPropagation()
    resizeStartX.current = e.clientX
    resizeStartWidth.current = panelWidth
    setIsResizing(true)
  }

  // Auto-play animation
  const scrollRef = useRef(currentScroll)
  scrollRef.current = currentScroll

  useEffect(() => {
    if (!isPlaying) return
    const interval = setInterval(() => {
      const next = scrollRef.current + 0.002
      if (next >= 1) {
        // Loop back to start instead of stopping
        onScrollChange(0)
      } else {
        onScrollChange(next)
      }
    }, 16)
    return () => clearInterval(interval)
  }, [isPlaying, onScrollChange])

  const addCameraKeyframe = () => {
    // Find the last keyframe in the current timeline
    const filteredKeyframes = config.camera.keyframes.filter(kf => kf.trigger === timelineFilter || !kf.trigger)

    // Calculate progress for new keyframe: after the last one, or at 0% if none exist
    let newProgress = 0
    if (filteredKeyframes.length > 0) {
      const lastKeyframe = filteredKeyframes[filteredKeyframes.length - 1]
      newProgress = Math.min(lastKeyframe.progress + 0.1, 1) // +10% or max 100%
    }

    // Create temporary keyframe with default values
    const tempKeyframe: CameraKeyframe = {
      id: `cam-${Date.now()}`,
      progress: newProgress,
      position: { x: 0, y: 5, z: 50 },
      lookAt: { x: 0, y: 0, z: 0 },
      fov: 28,
      trigger: timelineFilter, // Assign current timeline mode
      focusEnabled: false,
      focusDistance: 10,
      aperture: 0.025,
      maxBlur: 0.005,
    }

    // Add the keyframe to the config
    const newKeyframes = [...config.camera.keyframes, tempKeyframe].sort((a, b) => a.progress - b.progress)
    onConfigChange({
      ...config,
      camera: {
        ...config.camera,
        keyframes: newKeyframes,
      },
    })
  }

  const addProductKeyframe = (product: string) => {
    if (!config.products[product]) return

    // Find the last keyframe in the current timeline for this product
    const existingKeyframes = config.products[product].keyframes || []
    const filteredKeyframes = existingKeyframes.filter(kf => kf.trigger === timelineFilter || !kf.trigger)

    // Calculate progress for new keyframe: after the last one, or at 0% if none exist
    let newProgress = 0
    if (filteredKeyframes.length > 0) {
      const lastKeyframe = filteredKeyframes[filteredKeyframes.length - 1]
      newProgress = Math.min(lastKeyframe.progress + 0.1, 1) // +10% or max 100%
    }

    const newKeyframe: ProductKeyframe = {
      id: `${product}-${Date.now()}`,
      progress: newProgress,
      position: { x: 0, y: 0, z: 0 },
      rotation: { x: 0, y: 0, z: 0 },
      scale: 1,
      opacity: 1,
      trigger: timelineFilter, // Assign current timeline mode
    }
    onConfigChange({
      ...config,
      products: {
        ...config.products,
        [product]: {
          ...config.products[product],
          keyframes: [...existingKeyframes, newKeyframe].sort(
            (a, b) => a.progress - b.progress,
          ),
        },
      },
    })
  }

  const updateCameraKeyframe = (index: number, keyframe: CameraKeyframe) => {
    const newKeyframes = [...config.camera.keyframes]
    newKeyframes[index] = keyframe
    onConfigChange({
      ...config,
      camera: {
        ...config.camera,
        keyframes: newKeyframes.sort((a, b) => a.progress - b.progress),
      },
    })
  }

  const deleteCameraKeyframe = (index: number) => {
    if (!config.camera?.keyframes) return
    onConfigChange({
      ...config,
      camera: {
        ...config.camera,
        keyframes: config.camera.keyframes.filter((_, i) => i !== index),
      },
    })
  }

  const updateProductKeyframe = (product: string, index: number, keyframe: ProductKeyframe) => {
    if (!config.products[product]?.keyframes) return
    const newKeyframes = [...config.products[product].keyframes]
    newKeyframes[index] = keyframe
    onConfigChange({
      ...config,
      products: {
        ...config.products,
        [product]: {
          ...config.products[product],
          keyframes: newKeyframes.sort((a, b) => a.progress - b.progress),
        },
      },
    })
  }

  const deleteProductKeyframe = (product: string, index: number) => {
    if (!config.products[product]?.keyframes) return
    onConfigChange({
      ...config,
      products: {
        ...config.products,
        [product]: {
          ...config.products[product],
          keyframes: config.products[product].keyframes.filter((_, i) => i !== index),
        },
      },
    })
  }

  const toggleProductVisibility = (product: string) => {
    if (!config.products[product]) return
    onConfigChange({
      ...config,
      products: {
        ...config.products,
        [product]: {
          ...config.products[product],
          visible: !config.products[product].visible,
        },
      },
    })
  }

  // ============================================
  // SIMOTION - HTML Element CRUD Functions
  // ============================================

  const addHTMLElement = (element: ScannedElement, name: string) => {
    const domElement = element.element
    const computedStyle = window.getComputedStyle(domElement)

    // Detect structural/background elements that should stay BEHIND 3D
    const isStructural = element.tagName.toLowerCase() === 'body' ||
                         element.tagName.toLowerCase() === 'section' ||
                         element.selector.toLowerCase().includes('body') ||
                         element.selector.toLowerCase().includes('section') ||
                         element.classes.some(cls => cls.toLowerCase().startsWith('bg-') ||
                                                    cls.toLowerCase().includes('background'))

    const newElement: HTMLElementConfig = {
      id: `html-${Date.now()}-${Math.random().toString(36).substring(2, 9)}`,
      name,
      selector: element.selector,
      originalStyles: {
        position: computedStyle.position,
        transform: computedStyle.transform,
        opacity: computedStyle.opacity,
        width: computedStyle.width,
        height: computedStyle.height,
      },
      visible: true,
      inFrontOf3D: !isStructural, // By default TRUE (devant), EXCEPT for body/section/backgrounds
      animations: [{
        id: `scroll-${Date.now()}`,
        name: "Scroll Animation",
        trigger: "scroll",
        keyframes: [{
          id: `hkf-${Date.now()}`,
          progress: currentScroll,
          positionX: 0,
          positionY: 0,
          width: 'auto',
          height: 'auto',
          opacity: 1,
          scale: 1,
          rotation2D: 0,
          transformOrigin: 'center center',
          zIndex: 5,
        }],
      }],
    }

    onConfigChange({
      ...config,
      htmlElements: [...config.htmlElements, newElement],
    })
  }

  const removeHTMLElement = (elementId: string) => {
    onConfigChange({
      ...config,
      htmlElements: config.htmlElements.filter(el => el.id !== elementId),
    })
  }

  const updateHTMLElementName = (elementId: string, name: string) => {
    onConfigChange({
      ...config,
      htmlElements: config.htmlElements.map(el =>
        el.id === elementId ? { ...el, name } : el
      ),
    })
  }

  const toggleHTMLElementVisibility = (elementId: string) => {
    onConfigChange({
      ...config,
      htmlElements: config.htmlElements.map(el =>
        el.id === elementId ? { ...el, visible: !el.visible } : el
      ),
    })
  }

  const addHTMLElementKeyframe = (elementId: string, progress?: number) => {
    const element = config.htmlElements.find(el => el.id === elementId)
    if (!element) return

    // Get current trigger mode being edited (default to scroll)
    const trigger = selectedAnimationTrigger[elementId] || 'scroll'

    // Migrate element if needed
    const migratedElement = migrateHTMLElementToV2(element)

    // Get or create animation for this trigger
    let targetAnimation = migratedElement.animations.find(anim => anim.trigger === trigger)

    if (!targetAnimation) {
      targetAnimation = getOrCreateAnimation(migratedElement, trigger)
    }

    const newKeyframe: HTMLElementKeyframe = {
      id: `hkf-${Date.now()}-${Math.random().toString(36).substring(2, 9)}`,
      progress: progress ?? (trigger === 'scroll' ? currentScroll : 0),
      positionX: 0,
      positionY: 0,
      width: 'auto',
      height: 'auto',
      opacity: 1,
      scale: 1,
      rotation2D: 0,
      transformOrigin: 'center center',
      zIndex: 5,
    }

    // Update or add the animation with the new keyframe
    const updatedAnimations = migratedElement.animations.some(anim => anim.id === targetAnimation!.id)
      ? migratedElement.animations.map(anim =>
          anim.id === targetAnimation!.id
            ? { ...anim, keyframes: [...anim.keyframes, newKeyframe].sort((a, b) => a.progress - b.progress) }
            : anim
        )
      : [...migratedElement.animations, { ...targetAnimation, keyframes: [newKeyframe] }]

    onConfigChange({
      ...config,
      htmlElements: config.htmlElements.map(el =>
        el.id === elementId
          ? { ...migratedElement, animations: updatedAnimations }
          : el
      ),
    })
  }

  const updateHTMLElementKeyframe = (elementId: string, keyframe: HTMLElementKeyframe) => {
    const element = config.htmlElements.find(el => el.id === elementId)
    if (!element) return

    // Get current trigger mode being edited
    const trigger = selectedAnimationTrigger[elementId] || 'scroll'

    // Migrate element if needed
    const migratedElement = migrateHTMLElementToV2(element)

    onConfigChange({
      ...config,
      htmlElements: config.htmlElements.map(el =>
        el.id === elementId
          ? {
              ...migratedElement,
              animations: migratedElement.animations.map(anim =>
                anim.trigger === trigger
                  ? {
                      ...anim,
                      keyframes: anim.keyframes
                        .map(kf => kf.id === keyframe.id ? keyframe : kf)
                        .sort((a, b) => a.progress - b.progress),
                    }
                  : anim
              ),
            }
          : el
      ),
    })
  }

  const deleteHTMLElementKeyframe = (elementId: string, keyframeId: string) => {
    const element = config.htmlElements.find(el => el.id === elementId)
    if (!element) return

    // Get current trigger mode being edited
    const trigger = selectedAnimationTrigger[elementId] || 'scroll'

    // Migrate element if needed
    const migratedElement = migrateHTMLElementToV2(element)

    onConfigChange({
      ...config,
      htmlElements: config.htmlElements.map(el =>
        el.id === elementId
          ? {
              ...migratedElement,
              animations: migratedElement.animations.map(anim =>
                anim.trigger === trigger
                  ? { ...anim, keyframes: anim.keyframes.filter(kf => kf.id !== keyframeId) }
                  : anim
              ),
            }
          : el
      ),
    })
  }

  // Nouvelles fonctions pour l'éditeur d'animations
  const addAnimationToElement = (elementId: string, trigger: AnimationTriggerMode) => {
    const element = config.htmlElements.find(el => el.id === elementId)
    if (!element) return

    const migratedEl = migrateHTMLElementToV2(element)

    // Vérifier si une animation de ce type existe déjà
    if (migratedEl.animations.some(anim => anim.trigger === trigger)) {
      console.warn(`Animation ${trigger} exists already for element ${elementId}`)
      return
    }

    const newAnimation: HTMLElementAnimation = {
      id: `anim-${Date.now()}-${Math.random().toString(36).substring(2, 9)}`,
      name: `Animation ${TRIGGER_MODE_LABELS[trigger]}`,
      trigger,
      duration: trigger === 'time' ? 10 : trigger === 'loop' ? 2 : 0.3,
      delay: 0,
      easing: 'ease-in-out',
      loop: false,
      keyframes: []
    }

    onConfigChange({
      ...config,
      htmlElements: config.htmlElements.map(el =>
        el.id === elementId
          ? { ...migratedEl, animations: [...migratedEl.animations, newAnimation] }
          : el
      ),
    })
  }

  const updateAnimationProperties = (elementId: string, animationId: string, updates: Partial<HTMLElementAnimation>) => {
    const element = config.htmlElements.find(el => el.id === elementId)
    if (!element) return

    const migratedEl = migrateHTMLElementToV2(element)

    onConfigChange({
      ...config,
      htmlElements: config.htmlElements.map(el =>
        el.id === elementId
          ? {
              ...migratedEl,
              animations: migratedEl.animations.map(anim =>
                anim.id === animationId ? { ...anim, ...updates } : anim
              ),
            }
          : el
      ),
    })
  }

  const deleteAnimation = (elementId: string, animationId: string) => {
    const element = config.htmlElements.find(el => el.id === elementId)
    if (!element) return

    const migratedEl = migrateHTMLElementToV2(element)

    onConfigChange({
      ...config,
      htmlElements: config.htmlElements.map(el =>
        el.id === elementId
          ? {
              ...migratedEl,
              animations: migratedEl.animations.filter(anim => anim.id !== animationId),
            }
          : el
      ),
    })
  }

  const addKeyframeToAnimation = (elementId: string, animationId: string) => {
    const element = config.htmlElements.find(el => el.id === elementId)
    if (!element) return

    const migratedEl = migrateHTMLElementToV2(element)
    const animation = migratedEl.animations.find(a => a.id === animationId)
    if (!animation) return

    const newKeyframe: HTMLElementKeyframe = {
      id: `hkf-${Date.now()}-${Math.random().toString(36).substring(2, 9)}`,
      progress: animation.trigger === 'scroll' ? currentScroll : 0,
      positionX: 0,
      positionY: 0,
      width: 'auto',
      height: 'auto',
      opacity: 1,
      scale: 1,
      rotation2D: 0,
      transformOrigin: 'center center',
      zIndex: 5
    }

    onConfigChange({
      ...config,
      htmlElements: config.htmlElements.map(el =>
        el.id === elementId
          ? {
              ...migratedEl,
              animations: migratedEl.animations.map(anim =>
                anim.id === animationId
                  ? { ...anim, keyframes: [...anim.keyframes, newKeyframe].sort((a, b) => a.progress - b.progress) }
                  : anim
              ),
            }
          : el
      ),
    })
  }

  const updateKeyframeProperties = (elementId: string, animationId: string, keyframeId: string, updates: Partial<HTMLElementKeyframe>) => {
    const element = config.htmlElements.find(el => el.id === elementId)
    if (!element) return

    const migratedEl = migrateHTMLElementToV2(element)

    onConfigChange({
      ...config,
      htmlElements: config.htmlElements.map(el =>
        el.id === elementId
          ? {
              ...migratedEl,
              animations: migratedEl.animations.map(anim =>
                anim.id === animationId
                  ? {
                      ...anim,
                      keyframes: anim.keyframes
                        .map(kf => kf.id === keyframeId ? { ...kf, ...updates } : kf)
                        .sort((a, b) => a.progress - b.progress),
                    }
                  : anim
              ),
            }
          : el
      ),
    })
  }

  const deleteKeyframeFromAnimation = (elementId: string, animationId: string, keyframeId: string) => {
    const element = config.htmlElements.find(el => el.id === elementId)
    if (!element) return

    const migratedEl = migrateHTMLElementToV2(element)

    onConfigChange({
      ...config,
      htmlElements: config.htmlElements.map(el =>
        el.id === elementId
          ? {
              ...migratedEl,
              animations: migratedEl.animations.map(anim =>
                anim.id === animationId
                  ? { ...anim, keyframes: anim.keyframes.filter(kf => kf.id !== keyframeId) }
                  : anim
              ),
            }
          : el
      ),
    })
  }

  const exportConfig = () => {
    const json = JSON.stringify(config, null, 2)
    navigator.clipboard.writeText(json)
    alert("Configuration copied to clipboard!")
  }

  const downloadConfig = async () => {
    try {
      // Clone config to avoid modifying the original
      const exportConfig = JSON.parse(JSON.stringify(config))

      // Convert blob URLs to base64 for each product
      for (const [productId, product] of Object.entries(exportConfig.products)) {
        if (product.modelUrl && product.modelUrl.startsWith('blob:')) {
          // Find model in cache
          const cachedModels = await modelCache.getAllModels()
          const cachedModel = cachedModels.find(m => m.url === product.modelUrl)

          if (cachedModel && cachedModel.base64Data) {
            // Replace blob URL with base64 data
            product.modelData = cachedModel.base64Data

            // Add textures if available
            if (cachedModel.textures && cachedModel.textures.length > 0) {
              product.textures = cachedModel.textures.map(tex => ({
                fileName: tex.fileName,
                data: tex.base64Data
              }))
            }
          }
        }
      }

      const json = JSON.stringify(exportConfig, null, 2)
      const blob = new Blob([json], { type: "application/json" })
      const url = URL.createObjectURL(blob)
      const a = document.createElement("a")
      a.href = url
      a.download = "animation-config.json"
      a.click()
      URL.revokeObjectURL(url)

      console.log('[Export] Configuration exported with embedded 3D models')
    } catch (error) {
      console.error('[Export] Failed to export configuration:', error)
      alert('Failed to export configuration. Check console for details.')
    }
  }

  // Production Build - Generate deployable package
  const handleProductionBuild = async () => {
    try {
      // 1. Get injected HTML content
      const injectedContent = document.querySelector('.simotion-injected-content')
      const injectedHtml = injectedContent?.innerHTML || ''

      // 2. Get injected styles
      const styleElements = document.querySelectorAll('style')
      let extractedStyles = ''
      styleElements.forEach(style => {
        // Only include styles that are not from Simotion UI
        if (!style.innerHTML.includes('simotion-')) {
          extractedStyles += style.innerHTML + '\n'
        }
      })

      // 3. Generate config JSON
      const configJson = JSON.stringify(config, null, 2)

      // 4. Create the final HTML with embedded player
      const finalHtml = `<!DOCTYPE html>
<html lang="fr">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>${config.settings.projectName || 'Simotion Project'}</title>
  <style>
${extractedStyles}
  </style>
</head>
<body>
${injectedHtml}

<!-- Simotion Player -->
<script src="simotion-player.js"></script>
<script>
  // Animation Configuration
  const SIMOTION_CONFIG = ${configJson};

  // Initialize Simotion Player
  document.addEventListener('DOMContentLoaded', function() {
    if (window.SimotionPlayer) {
      SimotionPlayer.init(SIMOTION_CONFIG);
    }
  });
</script>
</body>
</html>`

      // 5. Create ZIP file with JSZip (or download files separately)
      // For now, let's download as separate files
      const downloadFile = (content: string, filename: string, type: string) => {
        const blob = new Blob([content], { type })
        const url = URL.createObjectURL(blob)
        const a = document.createElement("a")
        a.href = url
        a.download = filename
        a.click()
        URL.revokeObjectURL(url)
      }

      // Download HTML
      downloadFile(finalHtml, 'index.html', 'text/html')

      // Download config separately
      setTimeout(() => {
        downloadFile(configJson, 'simotion-config.json', 'application/json')
      }, 500)

      alert('Production Build créé ! Fichiers téléchargés :\n- index.html (page finale)\n- simotion-config.json (configuration)\n\nN\'oubliez pas d\'inclure simotion-player.js dans le même dossier.')

    } catch (error) {
      console.error('[Simotion] Production build error:', error)
      alert('Erreur lors de la création du build de production')
    }
  }

  // Helper to convert base64 to Blob
  const base64ToBlob = async (base64Data: string): Promise<Blob> => {
    const response = await fetch(base64Data)
    return await response.blob()
  }

  // Helper to get file extension from MIME type
  const getExtensionFromMimeType = (mimeType: string): string => {
    const mimeToExt: { [key: string]: string } = {
      'model/gltf-binary': '.glb',
      'model/gltf+json': '.gltf',
      'model/obj': '.obj',
      'application/octet-stream': '.fbx',
    }
    return mimeToExt[mimeType] || '.bin'
  }

  const loadConfig = (event: React.ChangeEvent<HTMLInputElement>) => {
    const file = event.target.files?.[0]
    if (!file) return

    const reader = new FileReader()
    reader.onload = async (e) => {
      try {
        const json = e.target?.result as string
        let loadedConfig = JSON.parse(json)

        // Always apply migration to ensure lights and text sections have correct structure
        console.log("[v0] Applying config migration for lights and text sections...")
        loadedConfig = convertOldConfigFormat(loadedConfig)

        // Convert base64 modelData back to blob URLs
        for (const [productId, product] of Object.entries(loadedConfig.products || {})) {
          const prod = product as any
          if (prod.modelData) {
            try {
              // Convert base64 to blob
              const blob = await base64ToBlob(prod.modelData)
              const blobUrl = URL.createObjectURL(blob)

              // Create a File from the blob
              const fileName = prod.name + getExtensionFromMimeType(blob.type)
              const modelFile = new File([blob], fileName, { type: blob.type })

              // Save to IndexedDB via ModelCache
              const cachedModel = await modelCache.saveModel(modelFile)

              // If textures exist, add them
              if (prod.textures && prod.textures.length > 0) {
                const textureFiles: File[] = []
                for (const tex of prod.textures) {
                  const texBlob = await base64ToBlob(tex.data)
                  const texFile = new File([texBlob], tex.fileName, { type: texBlob.type })
                  textureFiles.push(texFile)
                }
                await modelCache.addTextures(cachedModel.id, textureFiles)
              }

              // Update modelUrl to use the new blob URL
              prod.modelUrl = cachedModel.url

              // Clean up base64 data (no longer needed)
              delete prod.modelData
              delete prod.textures

              console.log('[Import] Restored 3D model:', prod.name)
            } catch (error) {
              console.error('[Import] Failed to restore model for', productId, error)
            }
          }
        }

        // Validate basic structure
        if (loadedConfig.camera && loadedConfig.products) {
          // Merge with defaults for any missing fields
          const mergedConfig: AnimationConfig = {
            ...defaultConfig,
            ...loadedConfig,
            camera: {
              ...defaultConfig.camera,
              ...loadedConfig.camera,
            },
            products: {
              watch: {
                ...defaultConfig.products.watch,
                ...loadedConfig.products?.watch,
                keyframes: loadedConfig.products?.watch?.keyframes || defaultConfig.products.watch.keyframes,
              },
              iphone: {
                ...defaultConfig.products.iphone,
                ...loadedConfig.products?.iphone,
                keyframes: loadedConfig.products?.iphone?.keyframes || defaultConfig.products.iphone.keyframes,
              },
              macbook: {
                ...defaultConfig.products.macbook,
                ...loadedConfig.products?.macbook,
                keyframes: loadedConfig.products?.macbook?.keyframes || defaultConfig.products.macbook.keyframes,
              },
            },
            textSections: loadedConfig.textSections || defaultConfig.textSections,
            useWorldRotation: loadedConfig.useWorldRotation ?? true,
            globalDamping: loadedConfig.globalDamping ?? defaultConfig.globalDamping,
          }
          onConfigChange(mergedConfig)
          alert("Configuration loaded successfully!")
        } else {
          alert("Invalid configuration file format")
        }
      } catch (error) {
        console.error("[v0] Failed to parse config:", error)
        alert("Failed to parse configuration file")
      }
    }
    reader.readAsText(file)
    // Reset input so same file can be loaded again
    event.target.value = ""
  }

  const resetConfig = () => {
    if (confirm("Reset all animation settings to default?")) {
      onConfigChange(defaultConfig)
    }
  }

  const duplicateCameraKeyframe = (index: number) => {
    const original = config.camera.keyframes[index]
    const newKeyframe: CameraKeyframe = {
      ...original,
      id: `cam-${Date.now()}`,
      progress: original.progress + 0.05,
    }
    onConfigChange({
      ...config,
      camera: {
        ...config.camera,
        keyframes: [...config.camera.keyframes, newKeyframe].sort((a, b) => a.progress - b.progress),
      },
    })
  }

  const duplicateProductKeyframe = (product: string, index: number) => {
    if (!config.products[product]?.keyframes?.[index]) return
    const original = config.products[product].keyframes[index]
    const newKeyframe: ProductKeyframe = {
      ...original,
      id: `${product}-${Date.now()}`,
      progress: original.progress + 0.05,
    }
    onConfigChange({
      ...config,
      products: {
        ...config.products,
        [product]: {
          ...config.products[product],
          keyframes: [...config.products[product].keyframes, newKeyframe].sort(
            (a, b) => a.progress - b.progress,
          ),
        },
      },
    })
  }

  // Fonctions de rendu pour l'éditeur d'animations
  const renderAnimationParameters = (elementId: string, animation: HTMLElementAnimation) => {
    const updateAnimation = (updates: Partial<HTMLElementAnimation>) => {
      updateAnimationProperties(elementId, animation.id, updates)
    }

    switch (animation.trigger) {
      case 'scroll':
        return (
          <div className="text-xs text-white/70">
            Les keyframes utilisent la position de scroll (0-100%)
          </div>
        )

      case 'time':
        return (
          <div className="grid grid-cols-2 gap-2">
            <div>
              <Label className="text-xs">Durée (s)</Label>
              <Input
                type="number"
                value={animation.duration || 10}
                onChange={(e) => updateAnimation({ duration: parseFloat(e.target.value) })}
                className="h-7 text-xs"
              />
            </div>
            <div>
              <Label className="text-xs">Délai (s)</Label>
              <Input
                type="number"
                value={animation.delay || 0}
                onChange={(e) => updateAnimation({ delay: parseFloat(e.target.value) })}
                className="h-7 text-xs"
              />
            </div>
            <div className="col-span-2">
              <Label className="text-xs flex items-center gap-2">
                <input
                  type="checkbox"
                  checked={animation.loop || false}
                  onChange={(e) => updateAnimation({ loop: e.target.checked })}
                  className="h-3 w-3"
                />
                Boucler l'animation
              </Label>
            </div>
          </div>
        )

      case 'hover':
      case 'click':
        return (
          <div className="grid grid-cols-2 gap-2">
            <div>
              <Label className="text-xs">Durée transition (s)</Label>
              <Input
                type="number"
                value={animation.duration || 0.3}
                onChange={(e) => updateAnimation({ duration: parseFloat(e.target.value) })}
                className="h-7 text-xs"
              />
            </div>
            <div>
              <Label className="text-xs">Easing</Label>
              <Select
                value={animation.easing || 'ease-in-out'}
                onValueChange={(v) => updateAnimation({ easing: v })}
              >
                <SelectTrigger className="h-7 text-xs">
                  <SelectValue />
                </SelectTrigger>
                <SelectContent>
                  <SelectItem value="ease">Ease</SelectItem>
                  <SelectItem value="ease-in-out">Ease In Out</SelectItem>
                  <SelectItem value="ease-in">Ease In</SelectItem>
                  <SelectItem value="ease-out">Ease Out</SelectItem>
                  <SelectItem value="linear">Linear</SelectItem>
                </SelectContent>
              </Select>
            </div>
            <div className="col-span-2 text-xs text-white/70">
              Les keyframes représentent les états: progress 0 = avant, progress 1 = après
            </div>
          </div>
        )

      case 'viewport':
        return (
          <div className="grid grid-cols-2 gap-2">
            <div>
              <Label className="text-xs">Seuil d'apparition (0-1)</Label>
              <Input
                type="number"
                min="0"
                max="1"
                step="0.1"
                value={animation.delay || 0.5}
                onChange={(e) => updateAnimation({ delay: parseFloat(e.target.value) })}
                className="h-7 text-xs"
                placeholder="0.5"
              />
              <p className="text-xs text-white/70 mt-1">
                0 = haut de l'écran, 1 = bas
              </p>
            </div>
            <div>
              <Label className="text-xs">Durée (s)</Label>
              <Input
                type="number"
                value={animation.duration || 0.6}
                onChange={(e) => updateAnimation({ duration: parseFloat(e.target.value) })}
                className="h-7 text-xs"
              />
            </div>
          </div>
        )

      case 'loop':
        return (
          <div className="grid grid-cols-2 gap-2">
            <div>
              <Label className="text-xs">Durée cycle (s)</Label>
              <Input
                type="number"
                value={animation.duration || 2}
                onChange={(e) => updateAnimation({ duration: parseFloat(e.target.value) })}
                className="h-7 text-xs"
              />
            </div>
            <div>
              <Label className="text-xs">Direction</Label>
              <Select
                value={animation.easing || 'alternate'}
                onValueChange={(v) => updateAnimation({ easing: v })}
              >
                <SelectTrigger className="h-7 text-xs">
                  <SelectValue />
                </SelectTrigger>
                <SelectContent>
                  <SelectItem value="normal">Normal</SelectItem>
                  <SelectItem value="reverse">Reverse</SelectItem>
                  <SelectItem value="alternate">Alternate</SelectItem>
                </SelectContent>
              </Select>
            </div>
          </div>
        )

      default:
        return null
    }
  }

  const renderKeyframeFields = (elementId: string, animation: HTMLElementAnimation, keyframe: HTMLElementKeyframe) => {
    const updateKeyframe = (updates: Partial<HTMLElementKeyframe>) => {
      updateKeyframeProperties(elementId, animation.id, keyframe.id, updates)
    }

    const deleteKeyframe = () => {
      deleteKeyframeFromAnimation(elementId, animation.id, keyframe.id)
    }

    // Déterminer le label et la valeur selon le mode d'animation
    const getProgressLabel = () => {
      switch (animation.trigger) {
        case 'scroll':
          return 'Scroll Position'
        case 'time':
          return 'Time (s)'
        case 'hover':
        case 'click':
          return 'État'
        case 'viewport':
          return 'Threshold'
        case 'loop':
          return 'Position cycle (s)'
        default:
          return 'Progress'
      }
    }

    const getProgressValue = () => {
      switch (animation.trigger) {
        case 'scroll':
        case 'viewport':
          return `${(keyframe.progress * 100).toFixed(0)}%`
        case 'time':
        case 'loop':
          const duration = animation.duration || 10
          return `${(keyframe.progress * duration).toFixed(1)}s`
        case 'hover':
        case 'click':
          return keyframe.progress === 0 ? 'Avant' : 'Après'
        default:
          return `${(keyframe.progress * 100).toFixed(0)}%`
      }
    }

    return (
      <>
        <div className="flex items-center justify-between mb-2">
          <Label className="text-xs font-semibold">
            {getProgressLabel()}: {getProgressValue()}
          </Label>
          <Button
            size="icon"
            variant="ghost"
            className="h-5 w-5 text-red-500"
            onClick={deleteKeyframe}
          >
            <Trash2 className="h-3 w-3" />
          </Button>
        </div>

        <div className="grid grid-cols-3 gap-2">
          {/* Champ adaptatif selon le mode */}
          {(animation.trigger === 'hover' || animation.trigger === 'click') ? (
            <div>
              <Label className="text-xs">État</Label>
              <Select
                value={keyframe.progress === 0 ? '0' : '1'}
                onValueChange={(v) => updateKeyframe({ progress: parseFloat(v) })}
              >
                <SelectTrigger className="h-6 text-xs">
                  <SelectValue />
                </SelectTrigger>
                <SelectContent>
                  <SelectItem value="0">Avant</SelectItem>
                  <SelectItem value="1">Après</SelectItem>
                </SelectContent>
              </Select>
            </div>
          ) : animation.trigger === 'time' || animation.trigger === 'loop' ? (
            <div>
              <Label className="text-xs">Time (s)</Label>
              <Input
                type="number"
                min="0"
                max={animation.duration || 10}
                step="0.1"
                value={((keyframe.progress * (animation.duration || 10))).toFixed(1)}
                onChange={(e) => {
                  const timeValue = parseFloat(e.target.value)
                  const progress = timeValue / (animation.duration || 10)
                  updateKeyframe({ progress: Math.max(0, Math.min(1, progress)) })
                }}
                className="h-6 text-xs"
              />
            </div>
          ) : (
            <div>
              <Label className="text-xs">{animation.trigger === 'scroll' ? 'Scroll (%)' : 'Position (%)'}</Label>
              <Input
                type="number"
                min="0"
                max="100"
                value={(keyframe.progress * 100).toFixed(0)}
                onChange={(e) => updateKeyframe({ progress: parseFloat(e.target.value) / 100 })}
                className="h-6 text-xs"
              />
            </div>
          )}
          <div>
            <Label className="text-xs">X (%)</Label>
            <Input
              type="number"
              value={keyframe.positionX}
              onChange={(e) => updateKeyframe({ positionX: parseFloat(e.target.value) })}
              className="h-6 text-xs"
            />
          </div>
          <div>
            <Label className="text-xs">Y (%)</Label>
            <Input
              type="number"
              value={keyframe.positionY}
              onChange={(e) => updateKeyframe({ positionY: parseFloat(e.target.value) })}
              className="h-6 text-xs"
            />
          </div>
          <div>
            <Label className="text-xs">Opacity</Label>
            <Input
              type="number"
              min="0"
              max="1"
              step="0.1"
              value={keyframe.opacity}
              onChange={(e) => updateKeyframe({ opacity: parseFloat(e.target.value) })}
              className="h-6 text-xs"
            />
          </div>
          <div>
            <Label className="text-xs">Scale</Label>
            <Input
              type="number"
              step="0.1"
              value={keyframe.scale}
              onChange={(e) => updateKeyframe({ scale: parseFloat(e.target.value) })}
              className="h-6 text-xs"
            />
          </div>
          <div>
            <Label className="text-xs">Rotation</Label>
            <Input
              type="number"
              value={keyframe.rotation2D}
              onChange={(e) => updateKeyframe({ rotation2D: parseFloat(e.target.value) })}
              className="h-6 text-xs"
            />
          </div>
        </div>

        {/* Width/Height en mode avancé (optionnel) */}
        <details className="text-xs">
          <summary className="cursor-pointer text-white/70 hover:text-foreground">
            Dimensions avancées
          </summary>
          <div className="grid grid-cols-2 gap-2 mt-2">
            <div>
              <Label className="text-xs">Width (px ou auto)</Label>
              <Input
                value={keyframe.width}
                onChange={(e) => updateKeyframe({
                  width: e.target.value === 'auto' ? 'auto' : parseFloat(e.target.value)
                })}
                className="h-6 text-xs"
              />
            </div>
            <div>
              <Label className="text-xs">Height (px ou auto)</Label>
              <Input
                value={keyframe.height}
                onChange={(e) => updateKeyframe({
                  height: e.target.value === 'auto' ? 'auto' : parseFloat(e.target.value)
                })}
                className="h-6 text-xs"
              />
            </div>
            <div>
              <Label className="text-xs">Z-Index</Label>
              <Input
                type="number"
                value={keyframe.zIndex}
                onChange={(e) => updateKeyframe({ zIndex: parseInt(e.target.value) })}
                className="h-6 text-xs"
              />
            </div>
            <div>
              <Label className="text-xs">Transform Origin</Label>
              <Input
                value={keyframe.transformOrigin}
                onChange={(e) => updateKeyframe({ transformOrigin: e.target.value })}
                className="h-6 text-xs"
                placeholder="center center"
              />
            </div>
          </div>
        </details>
      </>
    )
  }

  if (!isOpen) {
    return (
      <Button
        variant="outline"
        size="sm"
        className="fixed top-4 left-4 z-[100] bg-transparent"
        onClick={() => setIsOpen(true)}
      >
        Ouvrir l'éditeur
      </Button>
    )
  }

  return (
    <div
      ref={panelRef}
      className={cn(
        "simotion-editor fixed overflow-hidden flex flex-col transition-all duration-300",

        // Side panel mode - iOS style + responsive
        layoutMode === 'side' && [
          "right-0 top-0 h-full z-90",
          // iOS Thin Material
          "backdrop-blur-[20px] saturate-[150%]",
          "bg-white/[0.05] dark:bg-white/[0.08]",
          "border-l border-white/20",
          "shadow-[-8px_0_32px_rgba(0,0,0,0.08)]",
          // Responsive widths
          collapsed
            ? "w-12 sm:w-16" // 48px mobile, 64px desktop
            : "w-full sm:w-[400px] lg:w-[480px]", // Full mobile, 400px tablet, 480px desktop
        ],

        // Floating mode (legacy)
        layoutMode === 'floating' && [
          "z-[100] max-h-[90vh]",
          "bg-background border border-white/20 rounded-xl shadow-2xl",
        ]
      )}
      style={layoutMode === 'floating' ? {
        left: panelPosition.x,
        top: panelPosition.y,
        width: `${panelWidth}px`,
        cursor: isDragging ? "grabbing" : "auto",
        transition: isDragging ? "none" : "left 0.15s ease-out, top 0.15s ease-out",
      } : undefined}
    >
      {collapsed && layoutMode === 'side' ? (
        <CollapsedSidePanel
          onExpand={() => onCollapsedChange?.(false)}
          mainTab={mainTab}
          onMainTabChange={setMainTab}
        />
      ) : (
        <>
          {/* Resize handle (floating mode only) */}
          {layoutMode === 'floating' && (
            <div
              className="absolute top-0 right-0 w-1 h-full cursor-ew-resize hover:bg-primary/50 transition-colors z-10"
              onMouseDown={handleResizeMouseDown}
              style={{ cursor: isResizing ? "ew-resize" : "ew-resize" }}
            />
          )}

          {/* Header */}
          <div
            className={cn(
              "flex items-center gap-2 p-3 border-b",
              layoutMode === 'side' ? "border-white/20 bg-transparent" : "border-white/20 cursor-grab active:cursor-grabbing select-none"
            )}
            {...(layoutMode === 'floating' && { onMouseDown: handleHeaderMouseDown })}
          >
            {/* Collapse button (side mode only) */}
            {layoutMode === 'side' && (
              <Button
                variant="ghost"
                size="icon"
                className="h-7 w-7 text-white hover:bg-white/20"
                onClick={() => onCollapsedChange?.(true)}
              >
                <ChevronRight className="w-4 h-4" />
              </Button>
            )}

            {/* Draggable handle (floating mode only) */}
            {layoutMode === 'floating' && (
              <Move className="w-4 h-4 text-white/70" />
            )}

            {/* Tabs */}
            <div className={cn("flex items-center gap-1 rounded-lg p-1 flex-1", layoutMode === 'side' ? "bg-white/5" : "bg-white/[0.05]")}>
              <Button
                variant={mainTab === "3d" ? "default" : "ghost"}
                size="sm"
                className={cn("h-7 text-xs px-3", layoutMode === 'side' && "text-white hover:bg-white/20")}
                onClick={() => setMainTab("3d")}
              >
                Scène 3D
              </Button>
              <Button
                variant={mainTab === "html" ? "default" : "ghost"}
                size="sm"
                className={cn("h-7 text-xs px-3", layoutMode === 'side' && "text-white hover:bg-white/20")}
                onClick={() => setMainTab("html")}
                title="Simotion - Animation HTML"
              >
                HTML
              </Button>
              <Button
                variant={mainTab === "lights" ? "default" : "ghost"}
                size="sm"
                className={cn("h-7 text-xs px-2", layoutMode === 'side' && "text-white hover:bg-white/20")}
                onClick={() => setMainTab("lights")}
              >
                <Lightbulb className="w-3 h-3" />
              </Button>
              <Button
                variant={mainTab === "graphics" ? "default" : "ghost"}
                size="sm"
                className={cn("h-7 text-xs px-2", layoutMode === 'side' && "text-white hover:bg-white/20")}
                onClick={() => setMainTab("graphics")}
                title="Effets Graphiques"
              >
                <Sparkles className="w-3 h-3" />
              </Button>
              <Button
                variant={mainTab === "settings" ? "default" : "ghost"}
                size="sm"
                className={cn("h-7 text-xs px-2", layoutMode === 'side' && "text-white hover:bg-white/20")}
                onClick={() => setMainTab("settings")}
              >
                <SettingsIcon className="w-3 h-3" />
              </Button>
            </div>

            {/* Close button (floating mode only) */}
            {layoutMode === 'floating' && (
              <Button variant="ghost" size="sm" className="h-7 w-7 p-0" onClick={() => setIsOpen(false)}>
                ✕
              </Button>
            )}
          </div>
        </>
      )}

      {/* Timeline scrubber - Now in BottomControlBar - Disabled */}
      {false && (mainTab === "3d" || mainTab === "html") && (
      <div className="p-4 border-b border-white/20 space-y-3">
        {/* Header avec contrôles play/pause et valeur actuelle */}
        <div className="flex items-center justify-between">
          <Label className="text-xs font-semibold">Timeline</Label>
          <div className="flex items-center gap-2">
            <Button
              variant="outline"
              size="icon"
              className="h-7 w-7 bg-transparent"
              onClick={() => onIsPlayingChange?.(!isPlaying)}
            >
              {isPlaying ? <Pause className="w-3 h-3" /> : <Play className="w-3 h-3" />}
            </Button>
            <span className="text-sm font-mono w-20 text-right">
              {timelineFilter === 'scroll' && `${(currentScroll * 100).toFixed(1)}%`}
              {timelineFilter === 'time' && `${(currentScroll * timelineMaxDuration).toFixed(1)}s`}
              {timelineFilter === 'viewport' && `${(currentScroll * 100).toFixed(1)}%`}
              {timelineFilter === 'loop' && `${(currentScroll * timelineMaxDuration).toFixed(1)}s`}
              {(timelineFilter === 'hover' || timelineFilter === 'click') && (currentScroll < 0.5 ? 'Avant' : 'Après')}
            </span>
          </div>
        </div>

        {/* Filtres de timeline - tous les modes */}
        <div className="overflow-x-auto">
          <div className="flex gap-1 min-w-max pb-1">
            {(Object.keys(TRIGGER_MODE_LABELS) as AnimationTriggerMode[]).map(trigger => (
              <Button
                key={trigger}
                variant={timelineFilter === trigger ? "default" : "outline"}
                size="sm"
                className="h-6 px-2 text-xs whitespace-nowrap"
                onClick={() => setTimelineFilter(trigger as AnimationTriggerMode)}
              >
                {TRIGGER_MODE_LABELS[trigger]}
              </Button>
            ))}
          </div>
        </div>

        {/* Input durée max pour mode Temps */}
        {timelineFilter === 'time' && (
          <div className="flex items-center gap-2">
            <Label className="text-xs whitespace-nowrap">Durée max:</Label>
            <Input
              type="number"
              min="1"
              max="60"
              value={timelineMaxDuration}
              onChange={(e) => setTimelineMaxDuration(parseFloat(e.target.value) || 10)}
              className="h-6 w-16 text-xs"
            />
            <span className="text-xs text-white/70">secondes</span>
          </div>
        )}

        {/* Input durée cycle pour mode Loop */}
        {timelineFilter === 'loop' && (
          <div className="flex items-center gap-2">
            <Label className="text-xs whitespace-nowrap">Durée cycle:</Label>
            <Input
              type="number"
              min="0.1"
              max="10"
              step="0.1"
              value={timelineMaxDuration}
              onChange={(e) => setTimelineMaxDuration(parseFloat(e.target.value) || 2)}
              className="h-6 w-16 text-xs"
            />
            <span className="text-xs text-white/70">secondes</span>
          </div>
        )}

        {/* Message pour hover/click */}
        {(timelineFilter === 'hover' || timelineFilter === 'click') && (
          <div className="text-xs text-white/70 bg-white/[0.05] p-2 rounded">
            Les animations {TRIGGER_MODE_LABELS[timelineFilter]} utilisent 2 états (Avant/Après).
            Le slider permet de prévisualiser les états.
          </div>
        )}

        {/* Slider pour tous les modes */}
        <Slider
          value={[currentScroll * 100]}
          onValueChange={([v]) => onScrollChange(v / 100)}
          max={100}
          step={0.5}
        />

        {/* Barre de timeline avec keyframes */}
        <div className="relative h-2 bg-white/[0.05] rounded-full">
          {mainTab === "3d" && (
            <>
                {/* Camera - filter by current timeline mode */}
                {(timelineFilter === 'scroll' || timelineFilter === 'time' || timelineFilter === 'loop' || timelineFilter === 'viewport') && config.camera?.keyframes
                  ?.filter(kf => kf.trigger === timelineFilter || !kf.trigger) // Show only keyframes for current mode (or legacy keyframes without trigger)
                  ?.map((kf) => (
                  <div
                    key={kf.id}
                    className="absolute top-0 w-1 h-2 bg-blue-500 rounded-full -translate-x-1/2"
                    style={{ left: `${kf.progress * 100}%` }}
                    title={`Camera @ ${(kf.progress * 100).toFixed(0)}%`}
                  />
                ))}
                {/* Products - filter by current timeline mode */}
                {(timelineFilter === 'scroll' || timelineFilter === 'time' || timelineFilter === 'loop' || timelineFilter === 'viewport') && Object.entries(config.products).map(([key, product], productIndex) =>
                  product?.keyframes
                    ?.filter(kf => kf.trigger === timelineFilter || !kf.trigger) // Show only keyframes for current mode
                    ?.map((kf) => {
                    // Generate dynamic colors for each product
                    const colors = ["bg-green-500", "bg-white/[0.15]", "bg-purple-500", "bg-pink-500", "bg-yellow-500", "bg-red-500", "bg-indigo-500", "bg-teal-500"];
                    const colorClass = colors[productIndex % colors.length];

                    return (
                      <div
                        key={kf.id}
                        className={`absolute top-0 w-1 h-2 rounded-full -translate-x-1/2 ${colorClass}`}
                        style={{ left: `${kf.progress * 100}%` }}
                        title={`${product.name} @ ${(kf.progress * 100).toFixed(0)}%`}
                      />
                    );
                  }) || [],
                )}
                {/* HTML Elements - filtré par trigger sélectionné */}
                {config.htmlElements?.map((el) => {
                  const migratedEl = migrateHTMLElementToV2(el)

                  // Afficher uniquement les animations du trigger sélectionné
                  return migratedEl.animations
                    .filter(anim => anim.trigger === timelineFilter)
                    .flatMap(anim => anim.keyframes.map((kf) => {
                      const isSelected = selectedHTMLKeyframeId[el.id] === kf.id
                      return (
                        <div
                          key={kf.id}
                          className={`absolute top-0 w-1 h-2 rounded-full -translate-x-1/2 cursor-pointer hover:scale-150 transition-transform ${
                            isSelected ? 'bg-white/[0.15] h-3 ring-2 ring-orange-300' : 'bg-violet-500'
                          }`}
                          style={{ left: `${kf.progress * 100}%` }}
                          title={`${el.name} [${TRIGGER_MODE_LABELS[anim.trigger]}] @ ${(kf.progress * 100).toFixed(0)}%`}
                          onClick={(e) => {
                            e.stopPropagation()
                            onSelectHTMLKeyframe(el.id, isSelected ? null : kf.id)
                          }}
                        />
                      )
                    }))
                })}
              </>
            )}
          </div>
        {/* Légende - adaptée selon le mode */}
        {timelineFilter !== 'hover' && timelineFilter !== 'click' && (
          <div className="flex items-center gap-2 text-xs text-white/70 flex-wrap">
            <span className="bg-violet-600 text-white px-2 py-0.5 rounded text-xs font-medium">
              Mode: {TRIGGER_MODE_LABELS[timelineFilter]}
            </span>

            {/* Cam et Products uniquement en mode scroll */}
            {timelineFilter === 'scroll' && (
              <>
                <span className="flex items-center gap-1">
                  <span className="w-2 h-2 bg-blue-500 rounded-full" /> Cam
                </span>
                {Object.entries(config.products).map(([key, product], productIndex) => {
                  const colors = ["bg-green-500", "bg-white/[0.15]", "bg-purple-500", "bg-pink-500", "bg-yellow-500", "bg-red-500", "bg-indigo-500", "bg-teal-500"];
                  const colorClass = colors[productIndex % colors.length];
                  const shortName = product.name.length > 12 ? product.name.substring(0, 12) + "..." : product.name;

                  return (
                    <span key={key} className="flex items-center gap-1">
                      <span className={`w-2 h-2 ${colorClass} rounded-full`} /> {shortName}
                    </span>
                  );
                })}
              </>
            )}

            {/* HTML Elements - toujours afficher s'ils ont des animations du type sélectionné */}
            {config.htmlElements
              ?.filter(el => {
                const migratedEl = migrateHTMLElementToV2(el)
                return migratedEl.animations.some(anim => anim.trigger === timelineFilter)
              })
              .map((el) => {
                const shortName = el.name.length > 12 ? el.name.substring(0, 12) + "..." : el.name;
                return (
                  <span key={el.id} className="flex items-center gap-1">
                    <span className="w-2 h-2 bg-violet-500 rounded-full" /> {shortName}
                  </span>
                );
              })}
          </div>
        )}
      </div>
      )}

      <div className="flex-1 overflow-auto">
        {mainTab === "settings" ? (
          // Settings Panel
          <SettingsPanel
            config={config}
            onConfigChange={onConfigChange}
            showEnvironmentGizmo={showEnvironmentGizmo}
            onShowEnvironmentGizmoChange={onShowEnvironmentGizmoChange}
            showLightGizmos={showLightGizmos}
            onShowLightGizmosChange={onShowLightGizmosChange}
          />
        ) : mainTab === "lights" ? (
          // Lights Panel
          <div className="p-4 space-y-4">
            <div className="flex items-center justify-between">
              <Label className="text-sm font-semibold">Lumières de la scène</Label>
              <div className="flex items-center gap-2">
                <Button
                  variant={showLightGizmos ? "default" : "outline"}
                  size="sm"
                  className="h-7 px-2"
                  onClick={() => onShowLightGizmosChange(!showLightGizmos)}
                  title={showLightGizmos ? "Masquer les gizmos de lumière" : "Afficher les gizmos de lumière"}
                >
                  {showLightGizmos ? <Eye className="w-3 h-3" /> : <EyeOff className="w-3 h-3" />}
                </Button>
                <Button
                  variant="outline"
                  size="sm"
                  onClick={() => {
                    const timestamp = Date.now()
                    const random = Math.random().toString(36).substring(2, 9)
                    const newLight: LightConfig = {
                      id: `light-${timestamp}-${random}`,
                      type: "directional",
                      name: "Nouvelle lumière",
                      keyframes: [
                        {
                          id: `lkf-${timestamp}-${random}`,
                          progress: 0,
                          position: { x: 0, y: 10, z: 0 },
                          intensity: 5,
                          color: "#ffffff",
                          target: { x: 0, y: 0, z: 0 },
                          castShadow: true,
                        },
                      ],
                      visible: true,
                    }
                    onConfigChange({
                      ...config,
                      lights: [...config.lights, newLight],
                    })
                  }}
                >
                  + Ajouter
                </Button>
              </div>
            </div>

            {config.lights.map((light, index) => {
              // Get current keyframe or first keyframe for editing
              const currentKeyframe = light.keyframes?.length > 0 ? light.keyframes[0] : null

              // Define colors and icons for each light type
              const lightTypeConfig = {
                ambient: { color: "bg-amber-500", label: "Ambiante", icon: "☀️" },
                directional: { color: "bg-blue-500", label: "Directionnelle", icon: "→" },
                point: { color: "bg-purple-500", label: "Ponctuelle", icon: "●" },
                spot: { color: "bg-green-500", label: "Projecteur", icon: "▼" },
              }
              const typeInfo = lightTypeConfig[light.type] || lightTypeConfig.point
              const isGizmoActive = lightGizmoMode === light.id

              return (
                <div
                  key={light.id}
                  className={`border-2 rounded-lg p-4 space-y-4 transition-all ${
                    isGizmoActive
                      ? 'border-primary bg-primary/5 shadow-lg'
                      : 'border-white/20 hover:border-primary/50'
                  }`}
                >
                  {/* Header with name, type badge and controls */}
                  <div className="flex items-start justify-between gap-2">
                    <div className="flex items-start gap-3 flex-1">
                      <Switch
                        checked={light.visible}
                        onCheckedChange={(checked) => {
                          const newLights = [...config.lights]
                          newLights[index] = { ...light, visible: checked }
                          onConfigChange({ ...config, lights: newLights })
                        }}
                        className="mt-1"
                      />
                      <div className="flex-1 space-y-2">
                        <div className="flex items-center gap-2">
                          <Input
                            value={light.name}
                            onChange={(e) => {
                              const newLights = [...config.lights]
                              newLights[index] = { ...light, name: e.target.value }
                              onConfigChange({ ...config, lights: newLights })
                            }}
                            className="h-8 text-sm font-semibold flex-1"
                            placeholder="Nom de la lumière"
                          />
                          <div className={`${typeInfo.color} text-white text-xs font-bold px-2 py-1 rounded-md flex items-center gap-1 whitespace-nowrap`}>
                            <span>{typeInfo.icon}</span>
                            <span>{typeInfo.label}</span>
                          </div>
                        </div>

                        {/* Gizmo Controls - Always visible for non-ambient lights */}
                        {light.type !== "ambient" && (
                          <div className="bg-white/[0.10] rounded-md p-2 space-y-2">
                            <Label className="text-xs font-semibold text-white/70 uppercase tracking-wide">
                              Contrôles Gizmo 3D
                            </Label>
                            <div className="flex items-center gap-2">
                              <Button
                                variant={isGizmoActive ? "default" : "outline"}
                                size="sm"
                                className={`h-9 px-4 font-medium ${isGizmoActive ? 'shadow-md' : ''}`}
                                onClick={() => {
                                  onLightGizmoModeChange(isGizmoActive ? null : light.id)
                                }}
                              >
                                <Hand className="w-4 h-4 mr-2" />
                                {isGizmoActive ? 'Gizmo Actif' : 'Activer Gizmo'}
                              </Button>

                              {isGizmoActive && (
                                <div className="flex gap-1 animate-in fade-in slide-in-from-left-2">
                                  <Button
                                    variant={lightGizmoType === "translate" ? "default" : "outline"}
                                    size="sm"
                                    className="h-9 px-3"
                                    onClick={() => onLightGizmoTypeChange("translate")}
                                  >
                                    <Move className="w-4 h-4 mr-1.5" />
                                    Déplacer
                                  </Button>
                                  <Button
                                    variant={lightGizmoType === "rotate" ? "default" : "outline"}
                                    size="sm"
                                    className="h-9 px-3"
                                    onClick={() => onLightGizmoTypeChange("rotate")}
                                  >
                                    <RotateCw className="w-4 h-4 mr-1.5" />
                                    Orienter
                                  </Button>
                                </div>
                              )}
                            </div>
                            {isGizmoActive && (
                              <p className="text-xs text-white/70">
                                ✨ Le gizmo est visible dans la scène 3D. Mode actif: <span className="font-semibold text-primary">{lightGizmoType === "translate" ? "Déplacement" : "Rotation"}</span>
                              </p>
                            )}
                          </div>
                        )}
                      </div>
                    </div>
                    <Button
                      variant="ghost"
                      size="sm"
                      className="text-destructive hover:text-destructive hover:bg-destructive/10"
                      onClick={() => {
                        onConfigChange({
                          ...config,
                          lights: config.lights.filter((_, i) => i !== index),
                        })
                      }}
                    >
                      <Trash2 className="w-4 h-4" />
                    </Button>
                  </div>

                  <div className="grid grid-cols-2 gap-2">
                    <div>
                      <Label className="text-xs text-white/70">Type</Label>
                      <select
                        value={light.type}
                        onChange={(e) => {
                          const newType = e.target.value as 'ambient' | 'directional' | 'point' | 'spot'
                          const newLights = [...config.lights]
                          const newKeyframes = [...(light.keyframes || [])]

                          // Set appropriate default intensity based on type
                          let defaultIntensity = 1
                          let shouldCastShadow = false

                          switch (newType) {
                            case 'ambient':
                              defaultIntensity = 3
                              break
                            case 'directional':
                              defaultIntensity = 5
                              shouldCastShadow = true
                              break
                            case 'point':
                              defaultIntensity = 10
                              break
                            case 'spot':
                              defaultIntensity = 10
                              shouldCastShadow = true
                              break
                          }

                          // Update intensity in keyframe if exists
                          if (newKeyframes.length > 0) {
                            newKeyframes[0] = {
                              ...newKeyframes[0],
                              intensity: defaultIntensity,
                              castShadow: shouldCastShadow,
                            }
                          }

                          newLights[index] = {
                            ...light,
                            type: newType,
                            keyframes: newKeyframes,
                          }
                          onConfigChange({ ...config, lights: newLights })
                        }}
                        className="w-full h-7 text-xs border rounded px-2"
                      >
                        <option value="ambient">Ambiante</option>
                        <option value="directional">Directionnelle</option>
                        <option value="point">Ponctuelle</option>
                        <option value="spot">Projecteur</option>
                      </select>
                    </div>
                    <div>
                      <Label className="text-xs text-white/70">
                        Intensité
                      </Label>
                      <Input
                        type="number"
                        min="0"
                        max="20"
                        step="0.5"
                        value={currentKeyframe?.intensity ?? 1}
                        onChange={(e) => {
                          const newLights = [...config.lights]
                          const newKeyframes = [...(light.keyframes || [])]
                          if (newKeyframes.length > 0) {
                            newKeyframes[0] = { ...newKeyframes[0], intensity: Number(e.target.value) }
                          }
                          newLights[index] = { ...light, keyframes: newKeyframes }
                          onConfigChange({ ...config, lights: newLights })
                        }}
                        className="h-7 text-xs"
                      />
                      <p className="text-[9px] text-white/70 mt-1">
                        Recommandé: Ambient 3, Directional 5-10, Point/Spot 10-15
                      </p>
                    </div>
                  </div>

                  <div>
                    <Label className="text-xs text-white/70">Couleur</Label>
                    <Input
                      type="color"
                      value={currentKeyframe?.color ?? "#ffffff"}
                      onChange={(e) => {
                        const newLights = [...config.lights]
                        const newKeyframes = [...(light.keyframes || [])]
                        if (newKeyframes.length > 0) {
                          newKeyframes[0] = { ...newKeyframes[0], color: e.target.value }
                        }
                        newLights[index] = { ...light, keyframes: newKeyframes }
                        onConfigChange({ ...config, lights: newLights })
                      }}
                      className="h-7"
                    />
                  </div>

                  {light.type !== "ambient" && currentKeyframe && (
                    <div>
                      <Label className="text-xs text-white/70">Position</Label>
                      <div className="grid grid-cols-3 gap-2">
                        <div>
                          <Label className="text-xs text-white/70">X</Label>
                          <Input
                            type="number"
                            step={1}
                            value={currentKeyframe?.position?.x ?? 0}
                            onChange={(e) => {
                              const newLights = [...config.lights]
                              const newKeyframes = [...(light.keyframes || [])]
                              if (newKeyframes.length > 0) {
                                newKeyframes[0] = {
                                  ...newKeyframes[0],
                                  position: { ...newKeyframes[0].position, x: Number(e.target.value) },
                                }
                              }
                              newLights[index] = { ...light, keyframes: newKeyframes }
                              onConfigChange({ ...config, lights: newLights })
                            }}
                            className="h-7 text-xs"
                          />
                        </div>
                        <div>
                          <Label className="text-xs text-white/70">Y</Label>
                          <Input
                            type="number"
                            step={1}
                            value={currentKeyframe?.position?.y ?? 0}
                            onChange={(e) => {
                              const newLights = [...config.lights]
                              const newKeyframes = [...(light.keyframes || [])]
                              if (newKeyframes.length > 0) {
                                newKeyframes[0] = {
                                  ...newKeyframes[0],
                                  position: { ...newKeyframes[0].position, y: Number(e.target.value) },
                                }
                              }
                              newLights[index] = { ...light, keyframes: newKeyframes }
                              onConfigChange({ ...config, lights: newLights })
                            }}
                            className="h-7 text-xs"
                          />
                        </div>
                        <div>
                          <Label className="text-xs text-white/70">Z</Label>
                          <Input
                            type="number"
                            step={1}
                            value={currentKeyframe?.position?.z ?? 0}
                            onChange={(e) => {
                              const newLights = [...config.lights]
                              const newKeyframes = [...(light.keyframes || [])]
                              if (newKeyframes.length > 0) {
                                newKeyframes[0] = {
                                  ...newKeyframes[0],
                                  position: { ...newKeyframes[0].position, z: Number(e.target.value) },
                                }
                              }
                              newLights[index] = { ...light, keyframes: newKeyframes }
                              onConfigChange({ ...config, lights: newLights })
                            }}
                            className="h-7 text-xs"
                          />
                        </div>
                      </div>
                    </div>
                  )}
                </div>
              )
            })}
          </div>
        ) : mainTab === "html" ? (
          // Simotion - HTML Elements Panel
          <div className="p-4 space-y-4">
            <div className="flex items-center justify-between">
              <Label className="text-sm font-semibold">Simotion - Éléments HTML</Label>
              <span className="text-xs text-white/70">
                {config.htmlElements?.length || 0} élément(s)
              </span>
            </div>

            {/* Scroll Behavior - Sticky Sections */}
            <div className="space-y-3 p-3 backdrop-blur-md bg-amber-500/5 rounded-lg border border-amber-500/20">
              <div className="flex items-center justify-between">
                <Label className="text-sm font-semibold flex items-center gap-2">
                  <span className="text-amber-400">📌</span> Scroll Behavior
                </Label>
                <Button
                  variant="outline"
                  size="sm"
                  className="h-7 text-xs"
                  onClick={() => {
                    const newSection: ScrollStickySection = {
                      id: `sticky-${Date.now()}`,
                      selector: "section",
                      start: 0.2,
                      end: 0.8,
                      stickyAt: 0.2,
                      enabled: true,
                      name: "Sticky Section"
                    }
                    onConfigChange({
                      ...config,
                      scrollStickySections: [...(config?.scrollStickySections || []), newSection]
                    })
                  }}
                >
                  <Plus className="h-3 w-3 mr-1" />
                  Add Sticky Section
                </Button>
              </div>

              <div className="text-xs text-white/70 space-y-1">
                <p>Les sections sticky bloquent le scroll visuel pendant que les animations continuent.</p>
                <p className="text-amber-400/80">Exemple: Bloquer de 20% à 80% pour présenter un produit.</p>
              </div>

              {/* List of sticky sections */}
              {config.scrollStickySections?.length > 0 ? (
                <div className="space-y-2">
                  {(config?.scrollStickySections || []).map((section, index) => (
                    <div
                      key={section.id}
                      className={`p-3 rounded-lg border transition-all ${
                        section.enabled
                          ? 'bg-amber-500/10 border-amber-500/30'
                          : 'bg-white/5 border-white/10 opacity-50'
                      }`}
                    >
                      <div className="space-y-3">
                        {/* Header with checkbox and delete */}
                        <div className="flex items-center justify-between">
                          <div className="flex items-center gap-2 flex-1">
                            <input
                              type="checkbox"
                              checked={section.enabled}
                              onChange={(e) => {
                                const updated = [...(config?.scrollStickySections || [])]
                                updated[index] = { ...section, enabled: e.target.checked }
                                onConfigChange({
                                  ...config,
                                  scrollStickySections: updated
                                })
                              }}
                              className="w-4 h-4"
                            />
                            <Input
                              value={section.name || ''}
                              onChange={(e) => {
                                const updated = [...(config?.scrollStickySections || [])]
                                updated[index] = { ...section, name: e.target.value }
                                onConfigChange({
                                  ...config,
                                  scrollStickySections: updated
                                })
                              }}
                              placeholder={section.selector}
                              className="h-7 text-sm font-medium bg-transparent border-0 px-1 focus-visible:ring-1"
                            />
                          </div>
                          <Button
                            variant="ghost"
                            size="icon"
                            className="h-6 w-6 text-red-400 hover:text-red-300"
                            onClick={() => {
                              const updated = (config?.scrollStickySections || []).filter((_, i) => i !== index)
                              onConfigChange({
                                ...config,
                                scrollStickySections: updated
                              })
                            }}
                          >
                            <Trash2 className="h-3 w-3" />
                          </Button>
                        </div>

                        {/* Selector - Read only */}
                        <div className="text-xs text-white/70">
                          Selector: <span className="text-amber-300 font-mono">{section.selector}</span>
                        </div>

                        {/* Range: Start → End */}
                        <div className="space-y-2">
                          <div className="flex items-center justify-between">
                            <Label className="text-[10px] text-white/50">Range</Label>
                            <span className="text-[10px] text-amber-300">
                              {(section.start * 100).toFixed(0)}% → {(section.end * 100).toFixed(0)}%
                            </span>
                          </div>

                          <div className="space-y-1">
                            <Label className="text-[10px] text-white/40">Start</Label>
                            <Slider
                              value={[section.start * 100]}
                              onValueChange={(value) => {
                                const updated = [...(config?.scrollStickySections || [])]
                                updated[index] = {
                                  ...section,
                                  start: value[0] / 100,
                                  stickyAt: value[0] / 100  // Auto-sync stickyAt with start
                                }
                                onConfigChange({
                                  ...config,
                                  scrollStickySections: updated
                                })
                              }}
                              min={0}
                              max={100}
                              step={1}
                              className="w-full"
                            />
                          </div>

                          <div className="space-y-1">
                            <Label className="text-[10px] text-white/40">End</Label>
                            <Slider
                              value={[section.end * 100]}
                              onValueChange={(value) => {
                                const updated = [...(config?.scrollStickySections || [])]
                                updated[index] = { ...section, end: value[0] / 100 }
                                onConfigChange({
                                  ...config,
                                  scrollStickySections: updated
                                })
                              }}
                              min={0}
                              max={100}
                              step={1}
                              className="w-full"
                            />
                          </div>
                        </div>
                      </div>
                    </div>
                  ))}
                </div>
              ) : (
                <div className="text-center py-4 text-white/50 text-xs">
                  Aucune section sticky configurée.
                  <br />
                  Cliquez sur "+ Add Sticky Section" pour commencer.
                </div>
              )}
            </div>

            {/* Scanner Mode Toggle */}
            <div className="flex items-center justify-between p-3 backdrop-blur-md bg-white/[0.03] dark:bg-white/[0.05] rounded-lg border border-white/20">
              <div className="space-y-1">
                <Label className="text-sm">Mode Scanner</Label>
                <p className="text-xs text-white/70">
                  {simotionEnabled
                    ? "Cliquez sur un élément pour l'ajouter"
                    : "Activez pour sélectionner des éléments"}
                </p>
              </div>
              <Button
                variant={simotionEnabled ? "default" : "outline"}
                size="sm"
                className={simotionEnabled ? "bg-violet-600 hover:bg-violet-700" : ""}
                onClick={() => onSimotionEnabledChange?.(!simotionEnabled)}
              >
                {simotionEnabled ? "Actif" : "Inactif"}
              </Button>
            </div>

            <div className="bg-white/[0.05] rounded-lg p-3 text-xs text-white/70 space-y-1">
              <p>Les éléments ajoutés apparaissent dans la timeline avec une couleur <span className="text-violet-400">violette</span>.</p>
            </div>

            {/* List of configured HTML elements */}
            {config.htmlElements?.length > 0 ? (
              <div className="space-y-2">
                <Label className="text-xs text-white/70">Éléments configurés</Label>
                {config.htmlElements.map((element) => {
                  const migratedEl = migrateHTMLElementToV2(element)
                  const totalKeyframes = migratedEl.animations.reduce((sum, anim) => sum + anim.keyframes.length, 0)

                  return (
                  <div key={element.id} className="space-y-2">
                    <div
                      className="p-2 backdrop-blur-md bg-white/[0.05] dark:bg-white/[0.08] rounded-lg border border-white/20 shadow-sm hover:border-violet-500 transition-colors"
                    >
                      <div className="flex items-center justify-between">
                        <div className="flex items-center gap-2">
                          <div className="w-2 h-2 bg-violet-500 rounded-full" />
                          <span className="text-sm text-foreground">{element.name}</span>
                          <span className="text-xs text-white/70">
                            ({migratedEl.animations.length} animation{migratedEl.animations.length > 1 ? 's' : ''}, {totalKeyframes} keyframe{totalKeyframes > 1 ? 's' : ''})
                          </span>
                        </div>
                        <div className="flex items-center gap-1">
                          <Button
                            variant="ghost"
                            size="icon"
                            className="h-6 w-6"
                            onClick={(e) => {
                              e.stopPropagation()
                              toggleHTMLElementVisibility(element.id)
                            }}
                          >
                            {element.visible ? <Eye className="h-3 w-3" /> : <EyeOff className="h-3 w-3 text-white/70" />}
                          </Button>
                          <Button
                            variant="ghost"
                            size="icon"
                            className="h-6 w-6 text-red-400 hover:text-red-300"
                            onClick={(e) => {
                              e.stopPropagation()
                              removeHTMLElement(element.id)
                            }}
                          >
                            <Trash2 className="h-3 w-3" />
                          </Button>
                        </div>
                      </div>
                    </div>

                  </div>
                  )
                })}
              </div>
            ) : (
              <div className="text-center py-8 text-white/70 text-sm">
                Aucun élément HTML configuré.
                <br />
                <span className="text-xs">Activez le mode scanner pour commencer.</span>
              </div>
            )}
          </div>
        ) : mainTab === "graphics" ? (
          // Graphics Panel - Post-Processing + Particles
          <div className="p-4 space-y-6">
            <div>
              <Label className="text-base font-bold">Effets Graphiques</Label>
              <p className="text-xs text-white/70 mt-1">Post-processing caméra et systèmes de particules</p>
            </div>

            {/* POST-PROCESSING SECTION */}
            <div className="space-y-4 border-b border-white/20 pb-6">
              <Label className="text-sm font-semibold">💫 Post-Processing Caméra</Label>

              <div className="space-y-3">
                {/* Bloom */}
                <div className="p-3 bg-white/[0.08] rounded-lg space-y-2">
                  <div className="flex items-center gap-2">
                    <input
                      type="checkbox"
                      id="bloom"
                      checked={config.postProcessing?.bloom?.enabled || false}
                      onChange={(e) => {
                        onConfigChange({
                          ...config,
                          postProcessing: {
                            ...config.postProcessing,
                            bloom: { ...config.postProcessing?.bloom, enabled: e.target.checked, intensity: config.postProcessing?.bloom?.intensity || 1 }
                          }
                        })
                      }}
                      className="w-4 h-4"
                    />
                    <Label htmlFor="bloom" className="text-sm cursor-pointer font-medium">Bloom (Lueur lumineuse)</Label>
                  </div>
                  {config.postProcessing?.bloom?.enabled && (
                    <div className="ml-6 grid grid-cols-2 gap-2">
                      <div>
                        <Label className="text-xs text-white/70">Intensité</Label>
                        <Input
                          type="number"
                          min={0}
                          max={5}
                          step={0.1}
                          value={config.postProcessing.bloom.intensity || 1}
                          onChange={(e) => {
                            onConfigChange({
                              ...config,
                              postProcessing: {
                                ...config.postProcessing,
                                bloom: { ...config.postProcessing.bloom, intensity: Number(e.target.value) }
                              }
                            })
                          }}
                          className="h-7 text-xs"
                        />
                      </div>
                      <div>
                        <Label className="text-xs text-white/70">Seuil</Label>
                        <Input
                          type="number"
                          min={0}
                          max={2}
                          step={0.1}
                          value={config.postProcessing.bloom.luminanceThreshold || 0.9}
                          onChange={(e) => {
                            onConfigChange({
                              ...config,
                              postProcessing: {
                                ...config.postProcessing,
                                bloom: { ...config.postProcessing.bloom, luminanceThreshold: Number(e.target.value) }
                              }
                            })
                          }}
                          className="h-7 text-xs"
                        />
                      </div>
                    </div>
                  )}
                </div>

                {/* God Rays / Lens Flare */}
                <div className="p-3 bg-white/[0.08] rounded-lg space-y-2">
                  <div className="flex items-center gap-2">
                    <input
                      type="checkbox"
                      id="godRays"
                      checked={config.postProcessing?.godRays?.enabled || false}
                      onChange={(e) => {
                        onConfigChange({
                          ...config,
                          postProcessing: {
                            ...config.postProcessing,
                            godRays: { ...config.postProcessing?.godRays, enabled: e.target.checked, density: config.postProcessing?.godRays?.density || 0.96 }
                          }
                        })
                      }}
                      className="w-4 h-4"
                    />
                    <Label htmlFor="godRays" className="text-sm cursor-pointer font-medium">☀️ God Rays / Lens Flare</Label>
                  </div>
                  {config.postProcessing?.godRays?.enabled && (
                    <div className="ml-6 grid grid-cols-2 gap-2">
                      <div>
                        <Label className="text-xs text-white/70">Densité</Label>
                        <Input
                          type="number"
                          min={0}
                          max={1}
                          step={0.01}
                          value={config.postProcessing.godRays.density || 0.96}
                          onChange={(e) => {
                            onConfigChange({
                              ...config,
                              postProcessing: {
                                ...config.postProcessing,
                                godRays: { ...config.postProcessing.godRays, density: Number(e.target.value) }
                              }
                            })
                          }}
                          className="h-7 text-xs"
                        />
                      </div>
                      <div>
                        <Label className="text-xs text-white/70">Poids</Label>
                        <Input
                          type="number"
                          min={0}
                          max={1}
                          step={0.01}
                          value={config.postProcessing.godRays.weight || 0.4}
                          onChange={(e) => {
                            onConfigChange({
                              ...config,
                              postProcessing: {
                                ...config.postProcessing,
                                godRays: { ...config.postProcessing.godRays, weight: Number(e.target.value) }
                              }
                            })
                          }}
                          className="h-7 text-xs"
                        />
                      </div>
                    </div>
                  )}
                </div>

                {/* Vignette */}
                <div className="p-3 bg-white/[0.08] rounded-lg space-y-2">
                  <div className="flex items-center gap-2">
                    <input
                      type="checkbox"
                      id="vignette"
                      checked={config.postProcessing?.vignette?.enabled || false}
                      onChange={(e) => {
                        onConfigChange({
                          ...config,
                          postProcessing: {
                            ...config.postProcessing,
                            vignette: { ...config.postProcessing?.vignette, enabled: e.target.checked, darkness: config.postProcessing?.vignette?.darkness || 0.5 }
                          }
                        })
                      }}
                      className="w-4 h-4"
                    />
                    <Label htmlFor="vignette" className="text-sm cursor-pointer font-medium">Vignette (Bords sombres)</Label>
                  </div>
                  {config.postProcessing?.vignette?.enabled && (
                    <div className="ml-6">
                      <Label className="text-xs text-white/70">Obscurité</Label>
                      <Input
                        type="number"
                        min={0}
                        max={1}
                        step={0.05}
                        value={config.postProcessing.vignette.darkness || 0.5}
                        onChange={(e) => {
                          onConfigChange({
                            ...config,
                            postProcessing: {
                              ...config.postProcessing,
                              vignette: { ...config.postProcessing.vignette, darkness: Number(e.target.value) }
                            }
                          })
                        }}
                        className="h-7 text-xs"
                      />
                    </div>
                  )}
                </div>

                {/* Chromatic Aberration */}
                <div className="p-3 bg-white/[0.08] rounded-lg space-y-2">
                  <div className="flex items-center gap-2">
                    <input
                      type="checkbox"
                      id="chromatic"
                      checked={config.postProcessing?.chromaticAberration?.enabled || false}
                      onChange={(e) => {
                        onConfigChange({
                          ...config,
                          postProcessing: {
                            ...config.postProcessing,
                            chromaticAberration: { ...config.postProcessing?.chromaticAberration, enabled: e.target.checked, offset: config.postProcessing?.chromaticAberration?.offset || 0.002 }
                          }
                        })
                      }}
                      className="w-4 h-4"
                    />
                    <Label htmlFor="chromatic" className="text-sm cursor-pointer font-medium">🌈 Aberration Chromatique</Label>
                  </div>
                  {config.postProcessing?.chromaticAberration?.enabled && (
                    <div className="ml-6">
                      <Label className="text-xs text-white/70">Décalage</Label>
                      <Input
                        type="number"
                        min={0}
                        max={0.02}
                        step={0.001}
                        value={config.postProcessing.chromaticAberration.offset || 0.002}
                        onChange={(e) => {
                          onConfigChange({
                            ...config,
                            postProcessing: {
                              ...config.postProcessing,
                              chromaticAberration: { ...config.postProcessing.chromaticAberration, offset: Number(e.target.value) }
                            }
                          })
                        }}
                        className="h-7 text-xs"
                      />
                    </div>
                  )}
                </div>

                {/* Depth of Field */}
                <div className="p-3 bg-white/[0.08] rounded-lg space-y-2">
                  <div className="flex items-center gap-2">
                    <input
                      type="checkbox"
                      id="dof"
                      checked={config.postProcessing?.depthOfField?.enabled || false}
                      onChange={(e) => {
                        onConfigChange({
                          ...config,
                          postProcessing: {
                            ...config.postProcessing,
                            depthOfField: { ...config.postProcessing?.depthOfField, enabled: e.target.checked, focusDistance: config.postProcessing?.depthOfField?.focusDistance || 10 }
                          }
                        })
                      }}
                      className="w-4 h-4"
                    />
                    <Label htmlFor="dof" className="text-sm cursor-pointer font-medium">📷 Profondeur de Champ</Label>
                  </div>
                  {config.postProcessing?.depthOfField?.enabled && (
                    <div className="ml-6 grid grid-cols-2 gap-2">
                      <div>
                        <Label className="text-xs text-white/70">Distance Focus</Label>
                        <Input
                          type="number"
                          min={0}
                          max={50}
                          step={0.5}
                          value={config.postProcessing.depthOfField.focusDistance || 10}
                          onChange={(e) => {
                            onConfigChange({
                              ...config,
                              postProcessing: {
                                ...config.postProcessing,
                                depthOfField: { ...config.postProcessing.depthOfField, focusDistance: Number(e.target.value) }
                              }
                            })
                          }}
                          className="h-7 text-xs"
                        />
                      </div>
                      <div>
                        <Label className="text-xs text-white/70">Bokeh</Label>
                        <Input
                          type="number"
                          min={0}
                          max={10}
                          step={0.5}
                          value={config.postProcessing.depthOfField.bokehScale || 2}
                          onChange={(e) => {
                            onConfigChange({
                              ...config,
                              postProcessing: {
                                ...config.postProcessing,
                                depthOfField: { ...config.postProcessing.depthOfField, bokehScale: Number(e.target.value) }
                              }
                            })
                          }}
                          className="h-7 text-xs"
                        />
                      </div>

                      {/* DOF Focus Plane Toggle */}
                      {showDOFFocusPlane !== undefined && onShowDOFFocusPlaneChange && (
                        <div className="col-span-2 flex items-center gap-2 mt-2 p-2 bg-white/[0.05] rounded">
                          <Checkbox
                            id="show-dof-plane"
                            checked={showDOFFocusPlane}
                            onCheckedChange={(checked) => onShowDOFFocusPlaneChange(checked as boolean)}
                            className="w-3 h-3"
                          />
                          <Label htmlFor="show-dof-plane" className="text-xs cursor-pointer text-white/80">
                            Afficher le plan de focus
                          </Label>
                        </div>
                      )}
                    </div>
                  )}
                </div>

                {/* Noise */}
                <div className="p-3 bg-white/[0.08] rounded-lg space-y-2">
                  <div className="flex items-center gap-2">
                    <input
                      type="checkbox"
                      id="noise"
                      checked={config.postProcessing?.noise?.enabled || false}
                      onChange={(e) => {
                        onConfigChange({
                          ...config,
                          postProcessing: {
                            ...config.postProcessing,
                            noise: { ...config.postProcessing?.noise, enabled: e.target.checked, opacity: config.postProcessing?.noise?.opacity || 0.1 }
                          }
                        })
                      }}
                      className="w-4 h-4"
                    />
                    <Label htmlFor="noise" className="text-sm cursor-pointer font-medium">📺 Grain/Bruit</Label>
                  </div>
                  {config.postProcessing?.noise?.enabled && (
                    <div className="ml-6">
                      <Label className="text-xs text-white/70">Opacité</Label>
                      <Input
                        type="number"
                        min={0}
                        max={1}
                        step={0.05}
                        value={config.postProcessing.noise.opacity || 0.1}
                        onChange={(e) => {
                          onConfigChange({
                            ...config,
                            postProcessing: {
                              ...config.postProcessing,
                              noise: { ...config.postProcessing.noise, opacity: Number(e.target.value) }
                            }
                          })
                        }}
                        className="h-7 text-xs"
                      />
                    </div>
                  )}
                </div>
              </div>
            </div>

            {/* PARTICLES SECTION */}
            <div className="space-y-4">
              <Label className="text-sm font-semibold">✨ Systèmes de Particules</Label>

              <div className="space-y-3">
                {/* Sparkles */}
                <div className="p-3 bg-white/[0.08] rounded-lg space-y-2">
                  <div className="flex items-center gap-2">
                    <input
                      type="checkbox"
                      id="sparkles"
                      checked={config.particles?.sparkles?.enabled || false}
                      onChange={(e) => {
                        onConfigChange({
                          ...config,
                          particles: {
                            ...config.particles,
                            sparkles: { ...config.particles?.sparkles, enabled: e.target.checked, count: config.particles?.sparkles?.count || 100 }
                          }
                        })
                      }}
                      className="w-4 h-4"
                    />
                    <Label htmlFor="sparkles" className="text-sm cursor-pointer font-medium">Étincelles</Label>
                  </div>
                  {config.particles?.sparkles?.enabled && (
                    <div className="ml-6 grid grid-cols-2 gap-2">
                      <div>
                        <Label className="text-xs text-white/70">Quantité</Label>
                        <Input
                          type="number"
                          min={10}
                          max={500}
                          value={config.particles.sparkles.count || 100}
                          onChange={(e) => {
                            onConfigChange({
                              ...config,
                              particles: {
                                ...config.particles,
                                sparkles: { ...config.particles.sparkles, count: Number(e.target.value) }
                              }
                            })
                          }}
                          className="h-7 text-xs"
                        />
                      </div>
                      <div>
                        <Label className="text-xs text-white/70">Couleur</Label>
                        <Input
                          type="color"
                          value={config.particles.sparkles.color || "#ffffff"}
                          onChange={(e) => {
                            onConfigChange({
                              ...config,
                              particles: {
                                ...config.particles,
                                sparkles: { ...config.particles.sparkles, color: e.target.value }
                              }
                            })
                          }}
                          className="h-7"
                        />
                      </div>
                    </div>
                  )}
                </div>

                {/* Stars */}
                <div className="p-3 bg-white/[0.08] rounded-lg space-y-2">
                  <div className="flex items-center gap-2">
                    <input
                      type="checkbox"
                      id="stars"
                      checked={config.particles?.stars?.enabled || false}
                      onChange={(e) => {
                        onConfigChange({
                          ...config,
                          particles: {
                            ...config.particles,
                            stars: { ...config.particles?.stars, enabled: e.target.checked, count: config.particles?.stars?.count || 1000 }
                          }
                        })
                      }}
                      className="w-4 h-4"
                    />
                    <Label htmlFor="stars" className="text-sm cursor-pointer font-medium">⭐ Étoiles</Label>
                  </div>
                  {config.particles?.stars?.enabled && (
                    <div className="ml-6">
                      <Label className="text-xs text-white/70">Quantité</Label>
                      <Input
                        type="number"
                        min={100}
                        max={5000}
                        value={config.particles.stars.count || 1000}
                        onChange={(e) => {
                          onConfigChange({
                            ...config,
                            particles: {
                              ...config.particles,
                              stars: { ...config.particles.stars, count: Number(e.target.value) }
                            }
                          })
                        }}
                        className="h-7 text-xs"
                      />
                    </div>
                  )}
                </div>

                {/* Rain */}
                <div className="p-3 bg-white/[0.08] rounded-lg space-y-2">
                  <div className="flex items-center gap-2">
                    <input
                      type="checkbox"
                      id="rain"
                      checked={config.particles?.rain?.enabled || false}
                      onChange={(e) => {
                        onConfigChange({
                          ...config,
                          particles: {
                            ...config.particles,
                            rain: { ...config.particles?.rain, enabled: e.target.checked, count: config.particles?.rain?.count || 1000 }
                          }
                        })
                      }}
                      className="w-4 h-4"
                    />
                    <Label htmlFor="rain" className="text-sm cursor-pointer font-medium">🌧️ Pluie</Label>
                  </div>
                  {config.particles?.rain?.enabled && (
                    <div className="ml-6">
                      <Label className="text-xs text-white/70">Quantité</Label>
                      <Input
                        type="number"
                        min={100}
                        max={5000}
                        value={config.particles.rain.count || 1000}
                        onChange={(e) => {
                          onConfigChange({
                            ...config,
                            particles: {
                              ...config.particles,
                              rain: { ...config.particles.rain, count: Number(e.target.value) }
                            }
                          })
                        }}
                        className="h-7 text-xs"
                      />
                    </div>
                  )}
                </div>

                {/* Snow */}
                <div className="p-3 bg-white/[0.08] rounded-lg space-y-2">
                  <div className="flex items-center gap-2">
                    <input
                      type="checkbox"
                      id="snow"
                      checked={config.particles?.snow?.enabled || false}
                      onChange={(e) => {
                        onConfigChange({
                          ...config,
                          particles: {
                            ...config.particles,
                            snow: { ...config.particles?.snow, enabled: e.target.checked, count: config.particles?.snow?.count || 500 }
                          }
                        })
                      }}
                      className="w-4 h-4"
                    />
                    <Label htmlFor="snow" className="text-sm cursor-pointer font-medium">❄️ Neige</Label>
                  </div>
                  {config.particles?.snow?.enabled && (
                    <div className="ml-6">
                      <Label className="text-xs text-white/70">Quantité</Label>
                      <Input
                        type="number"
                        min={50}
                        max={2000}
                        value={config.particles.snow.count || 500}
                        onChange={(e) => {
                          onConfigChange({
                            ...config,
                            particles: {
                              ...config.particles,
                              snow: { ...config.particles.snow, count: Number(e.target.value) }
                            }
                          })
                        }}
                        className="h-7 text-xs"
                      />
                    </div>
                  )}
                </div>

                {/* Fireflies */}
                <div className="p-3 bg-white/[0.08] rounded-lg space-y-2">
                  <div className="flex items-center gap-2">
                    <input
                      type="checkbox"
                      id="fireflies"
                      checked={config.particles?.fireflies?.enabled || false}
                      onChange={(e) => {
                        onConfigChange({
                          ...config,
                          particles: {
                            ...config.particles,
                            fireflies: { ...config.particles?.fireflies, enabled: e.target.checked, count: config.particles?.fireflies?.count || 50 }
                          }
                        })
                      }}
                      className="w-4 h-4"
                    />
                    <Label htmlFor="fireflies" className="text-sm cursor-pointer font-medium">🔆 Lucioles</Label>
                  </div>
                  {config.particles?.fireflies?.enabled && (
                    <div className="ml-6 grid grid-cols-2 gap-2">
                      <div>
                        <Label className="text-xs text-white/70">Quantité</Label>
                        <Input
                          type="number"
                          min={10}
                          max={200}
                          value={config.particles.fireflies.count || 50}
                          onChange={(e) => {
                            onConfigChange({
                              ...config,
                              particles: {
                                ...config.particles,
                                fireflies: { ...config.particles.fireflies, count: Number(e.target.value) }
                              }
                            })
                          }}
                          className="h-7 text-xs"
                        />
                      </div>
                      <div>
                        <Label className="text-xs text-white/70">Couleur</Label>
                        <Input
                          type="color"
                          value={config.particles.fireflies.color || "#ffff00"}
                          onChange={(e) => {
                            onConfigChange({
                              ...config,
                              particles: {
                                ...config.particles,
                                fireflies: { ...config.particles.fireflies, color: e.target.value }
                              }
                            })
                          }}
                          className="h-7"
                        />
                      </div>
                    </div>
                  )}
                </div>

                {/* Confetti */}
                <div className="p-3 bg-white/[0.08] rounded-lg space-y-2">
                  <div className="flex items-center gap-2">
                    <input
                      type="checkbox"
                      id="confetti"
                      checked={config.particles?.confetti?.enabled || false}
                      onChange={(e) => {
                        onConfigChange({
                          ...config,
                          particles: {
                            ...config.particles,
                            confetti: { ...config.particles?.confetti, enabled: e.target.checked, count: config.particles?.confetti?.count || 200 }
                          }
                        })
                      }}
                      className="w-4 h-4"
                    />
                    <Label htmlFor="confetti" className="text-sm cursor-pointer font-medium">🎊 Confettis</Label>
                  </div>
                  {config.particles?.confetti?.enabled && (
                    <div className="ml-6">
                      <Label className="text-xs text-white/70">Quantité</Label>
                      <Input
                        type="number"
                        min={50}
                        max={1000}
                        value={config.particles.confetti.count || 200}
                        onChange={(e) => {
                          onConfigChange({
                            ...config,
                            particles: {
                              ...config.particles,
                              confetti: { ...config.particles.confetti, count: Number(e.target.value) }
                            }
                          })
                        }}
                        className="h-7 text-xs"
                      />
                    </div>
                  )}
                </div>

                {/* Smoke */}
                <div className="p-3 bg-white/[0.08] rounded-lg space-y-2">
                  <div className="flex items-center gap-2">
                    <input
                      type="checkbox"
                      id="smoke"
                      checked={config.particles?.smoke?.enabled || false}
                      onChange={(e) => {
                        onConfigChange({
                          ...config,
                          particles: {
                            ...config.particles,
                            smoke: { ...config.particles?.smoke, enabled: e.target.checked, count: config.particles?.smoke?.count || 50 }
                          }
                        })
                      }}
                      className="w-4 h-4"
                    />
                    <Label htmlFor="smoke" className="text-sm cursor-pointer font-medium">💨 Fumée</Label>
                  </div>
                  {config.particles?.smoke?.enabled && (
                    <div className="ml-6 grid grid-cols-2 gap-2">
                      <div>
                        <Label className="text-xs text-white/70">Quantité</Label>
                        <Input
                          type="number"
                          min={10}
                          max={200}
                          value={config.particles.smoke.count || 50}
                          onChange={(e) => {
                            onConfigChange({
                              ...config,
                              particles: {
                                ...config.particles,
                                smoke: { ...config.particles.smoke, count: Number(e.target.value) }
                              }
                            })
                          }}
                          className="h-7 text-xs"
                        />
                      </div>
                      <div>
                        <Label className="text-xs text-white/70">Couleur</Label>
                        <Input
                          type="color"
                          value={config.particles.smoke.color || "#888888"}
                          onChange={(e) => {
                            onConfigChange({
                              ...config,
                              particles: {
                                ...config.particles,
                                smoke: { ...config.particles.smoke, color: e.target.value }
                              }
                            })
                          }}
                          className="h-7"
                        />
                      </div>
                    </div>
                  )}
                </div>

                {/* Bubbles */}
                <div className="p-3 bg-white/[0.08] rounded-lg space-y-2">
                  <div className="flex items-center gap-2">
                    <input
                      type="checkbox"
                      id="bubbles"
                      checked={config.particles?.bubbles?.enabled || false}
                      onChange={(e) => {
                        onConfigChange({
                          ...config,
                          particles: {
                            ...config.particles,
                            bubbles: { ...config.particles?.bubbles, enabled: e.target.checked, count: config.particles?.bubbles?.count || 100 }
                          }
                        })
                      }}
                      className="w-4 h-4"
                    />
                    <Label htmlFor="bubbles" className="text-sm cursor-pointer font-medium">🫧 Bulles</Label>
                  </div>
                  {config.particles?.bubbles?.enabled && (
                    <div className="ml-6">
                      <Label className="text-xs text-white/70">Quantité</Label>
                      <Input
                        type="number"
                        min={20}
                        max={500}
                        value={config.particles.bubbles.count || 100}
                        onChange={(e) => {
                          onConfigChange({
                            ...config,
                            particles: {
                              ...config.particles,
                              bubbles: { ...config.particles.bubbles, count: Number(e.target.value) }
                            }
                          })
                        }}
                        className="h-7 text-xs"
                      />
                    </div>
                  )}
                </div>
              </div>
            </div>
          </div>
        ) : mainTab === "3d" ? (
          // 3D Scene Editor
          <div suppressHydrationWarning>
          <Tabs defaultValue="camera" className="w-full">
            <TabsList className="w-full justify-start px-4 pt-2 flex-wrap h-auto gap-1">
              <TabsTrigger value="camera" className="text-xs">
                Camera
              </TabsTrigger>
              {Object.entries(config.products).map(([productKey, product]) => (
                <TabsTrigger key={productKey} value={productKey} className="text-xs">
                  {product.name.length > 12 ? product.name.substring(0, 12) + "..." : product.name}
                </TabsTrigger>
              ))}
            </TabsList>

            {/* Camera Tab */}
            <TabsContent value="camera" className="p-4 space-y-4">
              <div className="flex items-center justify-between">
                <Label className="text-sm">Camera Timeline</Label>
                <div className="flex gap-2">
                  <Button variant="outline" size="sm" onClick={addCameraKeyframe}>
                    + Keyframe
                  </Button>
                </div>
              </div>

              {/* Free Camera Mode Toggle */}
              <div className="space-y-2 border rounded-md p-3 bg-white/[0.08]">
                <div className="flex items-center justify-between">
                  <div className="space-y-1">
                    <Label className="text-xs font-semibold">Mode Caméra Libre</Label>
                    <p className="text-[10px] text-white/70">Clic droit + souris pour regarder, WASD/Flèches pour se déplacer, Q/E pour monter/descendre</p>
                  </div>
                  <Button
                    variant={freeCameraMode ? "default" : "secondary"}
                    size="sm"
                    onClick={() => onFreeCameraModeChange(!freeCameraMode)}
                    className="ml-2 min-w-[80px]"
                  >
                    {freeCameraMode ? "Activé" : "Activer"}
                  </Button>
                </div>
              </div>

              <div className="space-y-2">
                <Label className="text-xs text-white/70">Damping</Label>
                <div className="flex items-center gap-3">
                  <Input
                    type="number"
                    step={0.001}
                    value={config.camera.damping}
                    onChange={(e) =>
                      onConfigChange({
                        ...config,
                        camera: { ...config.camera, damping: Number.parseFloat(e.target.value) || 0.035 },
                      })
                    }
                    className="h-7 text-xs flex-1"
                  />
                </div>
              </div>
              <div className="space-y-2">
                {/* Simplified timeline: only keyframes with drag & drop */}
                {(() => {
                  const filteredKeyframes = config.camera.keyframes.filter(
                    kf => kf.trigger === timelineFilter || !kf.trigger
                  )

                  if (filteredKeyframes.length === 0) {
                    return <p className="text-sm text-white/70">Aucune keyframe. Ajoutez-en avec "+ Keyframe".</p>
                  }

                  const handleDragEnd = (event: DragEndEvent) => {
                    const { active, over } = event
                    if (!over || active.id === over.id) return

                    const oldIndex = filteredKeyframes.findIndex(kf => kf.id === active.id)
                    const newIndex = filteredKeyframes.findIndex(kf => kf.id === over.id)
                    if (oldIndex === -1 || newIndex === -1) return

                    // Reorder keyframes
                    const reorderedKeyframes = arrayMove(filteredKeyframes, oldIndex, newIndex)

                    // Recalculate progress values
                    const step = reorderedKeyframes.length > 1 ? 1 / (reorderedKeyframes.length - 1) : 0
                    const updatedKeyframes = reorderedKeyframes.map((kf, index) => ({
                      ...kf,
                      progress: index * step
                    }))

                    // Update only camera.keyframes
                    onConfigChange({
                      ...config,
                      camera: {
                        ...config.camera,
                        keyframes: [
                          ...config.camera.keyframes.filter(kf => kf.trigger !== timelineFilter && kf.trigger),
                          ...updatedKeyframes
                        ].sort((a, b) => a.progress - b.progress)
                      }
                    })
                  }

                  return (
                    <DndContext
                      sensors={dndSensors}
                      collisionDetection={closestCenter}
                      onDragEnd={handleDragEnd}
                    >
                      <SortableContext
                        items={filteredKeyframes.map(kf => kf.id)}
                        strategy={verticalListSortingStrategy}
                      >
                        {filteredKeyframes.map((kf, index) => {
                          const originalIndex = config.camera.keyframes.findIndex(k => k.id === kf.id)
                          const isLast = index === filteredKeyframes.length - 1

                          return (
                            <SortableKeyframe
                              key={kf.id}
                              id={kf.id}
                              keyframe={kf}
                              originalIndex={originalIndex}
                              isSelected={selectedCameraKeyframeIndex === originalIndex}
                              isLastKeyframe={isLast}
                              onUpdate={(updated) => updateCameraKeyframe(originalIndex, updated as CameraKeyframe)}
                              onDelete={() => deleteCameraKeyframe(originalIndex)}
                              onDuplicate={() => duplicateCameraKeyframe(originalIndex)}
                              onSelect={() => onSelectCameraKeyframe(
                                selectedCameraKeyframeIndex === originalIndex ? null : originalIndex
                              )}
                            />
                          )
                        })}
                      </SortableContext>
                    </DndContext>
                  )
                })()}
              </div>
            </TabsContent>

            {/* Product Tabs */}
            {Object.entries(config.products).map(([productKey, product]) => (
              <TabsContent key={productKey} value={productKey} className="p-4 space-y-4">
                <div className="space-y-3">
                  <div className="flex items-center justify-between">
                    <div className="flex items-center gap-2">
                      <Switch
                        checked={product.visible}
                        onCheckedChange={() => toggleProductVisibility(productKey)}
                      />
                      <Label className="text-sm">{product.name}</Label>
                    </div>
                  </div>
                </div>
                <div className="flex items-center justify-between">
                  <div className="flex items-center gap-1">
                    <Button
                      variant={gizmoMode === productKey && gizmoType === "translate" ? "default" : "outline"}
                      size="sm"
                      className="h-7 px-2"
                      onClick={() => {
                        if (gizmoMode === productKey && gizmoType === "translate") {
                          onGizmoModeChange(null)
                        } else {
                          onGizmoModeChange(productKey)
                          onGizmoTypeChange("translate")
                          if (grabMode === productKey) onGrabModeChange(null)
                        }
                      }}
                      title="Gizmo de position (flèches RGB)"
                    >
                      <ArrowsUpFromLine className="w-3 h-3" />
                    </Button>
                    <Button
                      variant={gizmoMode === productKey && gizmoType === "rotate" ? "default" : "outline"}
                      size="sm"
                      className="h-7 px-2"
                      onClick={() => {
                        if (gizmoMode === productKey && gizmoType === "rotate") {
                          onGizmoModeChange(null)
                        } else {
                          onGizmoModeChange(productKey)
                          onGizmoTypeChange("rotate")
                          if (grabMode === productKey) onGrabModeChange(null)
                        }
                      }}
                      title="Gizmo de rotation"
                    >
                      <RotateCw className="w-3 h-3" />
                    </Button>
                    <Button
                      variant="outline"
                      size="sm"
                      className="h-7 bg-transparent"
                      onClick={() => addProductKeyframe(productKey)}
                    >
                      + Add
                    </Button>
                  </div>
                </div>
                <div className="space-y-2">
                  {product?.keyframes
                    ?.filter(kf => kf.trigger === timelineFilter || !kf.trigger) // Filter by current timeline mode
                    ?.map((kf, i) => {
                      // Find original index in unfiltered array for update/delete operations
                      const originalIndex = product.keyframes.findIndex(k => k.id === kf.id)
                      return (
                        <KeyframeEditor
                          key={kf.id}
                          keyframe={kf}
                          type="product"
                          onUpdate={(updated) => updateProductKeyframe(productKey, originalIndex, updated as ProductKeyframe)}
                          onDelete={() => deleteProductKeyframe(productKey, originalIndex)}
                          onDuplicate={() => duplicateProductKeyframe(productKey, originalIndex)}
                          isSelected={selectedProductKeyframeIndex[productKey] === originalIndex}
                          onSelect={() => onSelectProductKeyframe(productKey, selectedProductKeyframeIndex[productKey] === originalIndex ? null : originalIndex)}
                        />
                      )
                    }) || <p className="text-sm text-white/70">Aucun keyframe pour ce mode de timeline. Cliquez sur "+ Add" pour en créer un.</p>}
                </div>
              </TabsContent>
            ))}
          </Tabs>
          </div>
        ) : null}
      </div>

      {/* Footer Actions - Hidden when collapsed in side mode */}
      {(layoutMode === 'floating' || !collapsed) && (
      <div className="p-4 border-t border-white/20 space-y-2">
        <div className="space-y-2">
          <Label className="text-xs text-white/70">Global Damping</Label>
          <div className="flex items-center gap-3">
            <Input
              type="number"
              step={0.001}
              value={config.globalDamping}
              onChange={(e) =>
                onConfigChange({
                  ...config,
                  globalDamping: Number.parseFloat(e.target.value) || 0.04,
                })
              }
              className="h-7 text-xs flex-1"
            />
          </div>
        </div>
        <div className="flex items-center justify-between">
          <Label className="text-xs text-white/70">World Rotation</Label>
          <Switch
            checked={config.useWorldRotation}
            onCheckedChange={(checked) => onConfigChange({ ...config, useWorldRotation: checked })}
          />
        </div>
        <div className="flex gap-2">
          <input ref={fileInputRef} type="file" accept=".json" onChange={loadConfig} className="hidden" />
          <Button
            variant="outline"
            size="sm"
            className="flex-1 bg-transparent"
            onClick={() => fileInputRef.current?.click()}
          >
            <Upload className="w-3 h-3 mr-1" /> Load
          </Button>
          <Button variant="outline" size="sm" className="flex-1 bg-transparent" onClick={exportConfig}>
            <Copy className="w-3 h-3 mr-1" /> Copy
          </Button>
          <Button variant="outline" size="sm" className="flex-1 bg-transparent" onClick={downloadConfig}>
            <Download className="w-3 h-3 mr-1" /> Save
          </Button>
        </div>
        <Button variant="ghost" size="sm" className="w-full text-destructive" onClick={resetConfig}>
          <RotateCcw className="w-3 h-3 mr-2" /> Reset to Default
        </Button>

        {/* Production Build Button */}
        <Button
          size="sm"
          variant="outline"
          className="w-full"
          onClick={handleProductionBuild}
        >
          <Download className="w-3 h-3 mr-2" /> Production Build
        </Button>
      </div>
      )}
    </div>
  )
}
