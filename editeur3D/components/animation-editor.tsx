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
import {
  ChevronDown,
  ChevronUp,
  Copy,
  Download,
  RotateCcw,
  Play,
  Pause,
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
} from "lucide-react"
import { SettingsPanel } from "./settings-panel"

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
  scrollPosition: number
  position: { x: number; y: number; z: number }
  lookAt: { x: number; y: number; z: number }
  fov: number
}

export interface ProductKeyframe {
  id: string
  scrollPosition: number
  position: { x: number; y: number; z: number }
  rotation: { x: number; y: number; z: number } // Now in degrees for easier editing
  scale: number
  opacity: number
}

export interface ProductConfig {
  name: string
  modelUrl: string // URL to the 3D model file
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
  animationTriggerMode?: AnimationTriggerMode // Default trigger mode for animations (scroll by default)
  animationDuration?: number // Duration in seconds for time-based animations (10s by default)
  animationLoop?: boolean // Whether to loop time-based animations (false by default)
}


export interface LightKeyframe {
  id: string
  scrollPosition: number
  position: { x: number; y: number; z: number }
  rotation?: { x: number; y: number; z: number } // Direction in degrees
  intensity: number
  color: string
  range?: number // Distance the light reaches (point/spot lights)
  decay?: number // How fast light dims with distance (0-2, default 2)
  angle?: number // Spotlight cone angle in degrees (default 60)
  penumbra?: number // Spotlight edge softness (0-1, default 0)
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
  positionX: number          // percentage (0-100)
  positionY: number          // percentage (0-100)
  width: number | 'auto'     // pixels or auto
  height: number | 'auto'    // pixels or auto
  opacity: number            // 0-1
  scale: number              // 1 = 100%
  rotation2D: number         // degrees
  transformOrigin: string    // e.g. "center center"
  zIndex: number             // z-index (< 10 = derrière 3D, > 10 = devant 3D)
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

export interface AnimationConfig {
  settings: ProjectSettings
  camera: {
    keyframes: CameraKeyframe[]
    damping: number
  }
  products: {
    [key: string]: ProductConfig // Dynamic products instead of fixed watch/iphone/macbook
  }
  lights: LightConfig[]
  htmlElements: HTMLElementConfig[] // Simotion - animated HTML elements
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
    damping: 0.035,
  },
  products: {}, // Empty - will be populated by scanning
  lights: [], // Aucune lumière par défaut (Environment lighting activé)
  htmlElements: [], // Simotion - no HTML elements by default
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
  // If already in new format, return as is
  if (element.animations && Array.isArray(element.animations)) {
    return element as HTMLElementConfig
  }

  // Migrate from old format (direct keyframes array)
  const keyframes = element.keyframes || []

  return {
    ...element,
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
      <Label className="text-xs text-muted-foreground">{label}</Label>
      <div className="grid grid-cols-3 gap-2">
        {(["x", "y", "z"] as const).map((axis) => (
          <div key={axis} className="flex items-center gap-1">
            <span className="text-xs text-muted-foreground w-3">{axis.toUpperCase()}</span>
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
}

function KeyframeEditor({ keyframe, type, onUpdate, onDelete, onDuplicate, isSelected, onSelect }: KeyframeEditorProps) {
  const [expanded, setExpanded] = useState(false)

  const handleClick = () => {
    // Pour les produits, sélectionner la keyframe au clic
    if (type === "product" && onSelect) {
      onSelect()
    }
    setExpanded(!expanded)
  }

  return (
    <div className={`border rounded-lg overflow-hidden transition-all ${isSelected ? 'border-orange-500 ring-2 ring-orange-500/30 shadow-lg' : 'border-border'}`}>
      <div
        className={`flex items-center justify-between p-3 cursor-pointer transition-colors ${isSelected ? 'bg-orange-500/20' : 'bg-secondary/50'}`}
        onClick={handleClick}
      >
        <div className="flex items-center gap-3">
          <div className={`w-2 h-2 rounded-full ${isSelected ? 'bg-orange-500 animate-pulse' : 'bg-primary'}`} />
          <span className="text-sm font-medium">@ {(keyframe.scrollPosition * 100).toFixed(0)}%</span>
          {isSelected && <span className="text-xs bg-orange-500 text-white px-2 py-0.5 rounded-full">Sélectionné</span>}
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
            <CopyPlus className="w-4 h-4 text-muted-foreground" />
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
        <div className="p-3 space-y-4 bg-background">
          <div className="space-y-2">
            <Label className="text-xs text-muted-foreground">Scroll Position</Label>
            <div className="flex items-center gap-3">
              <Input
                type="number"
                step={0.01}
                value={keyframe.scrollPosition}
                onChange={(e) => onUpdate({ ...keyframe, scrollPosition: Number.parseFloat(e.target.value) || 0 })}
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
                <Label className="text-xs text-muted-foreground">FOV</Label>
                <div className="flex items-center gap-3">
                  <Input
                    type="number"
                    step={1}
                    value={keyframe.fov}
                    onChange={(e) => onUpdate({ ...keyframe, fov: Number.parseFloat(e.target.value) || 28 })}
                    className="h-7 text-xs flex-1"
                  />
                  <span className="text-xs text-muted-foreground">°</span>
                </div>
              </div>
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
                <Label className="text-xs text-muted-foreground">Scale</Label>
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
                <Label className="text-xs text-muted-foreground">Opacity</Label>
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
              scrollPosition: 0,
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
  selectedProductKeyframeIndex: { [productId: string]: number | null }
  onSelectProductKeyframe: (productId: string, index: number | null) => void
  selectedHTMLKeyframeId: { [elementId: string]: string | null }
  onSelectHTMLKeyframe: (elementId: string, keyframeId: string | null) => void
  // Simotion props
  simotionEnabled?: boolean
  onSimotionEnabledChange?: (enabled: boolean) => void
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
  selectedProductKeyframeIndex,
  onSelectProductKeyframe,
  selectedHTMLKeyframeId,
  onSelectHTMLKeyframe,
  simotionEnabled = false,
  onSimotionEnabledChange,
}: AnimationEditorProps) {
  const [isOpen, setIsOpen] = useState(true)
  const [isPlaying, setIsPlaying] = useState(false)
  const [mainTab, setMainTab] = useState<"3d" | "html" | "lights" | "settings">("3d")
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

  const SNAP_THRESHOLD = 30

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
                scrollPosition: 0,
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
        setIsPlaying(false)
        onScrollChange(1)
      } else {
        onScrollChange(next)
      }
    }, 16)
    return () => clearInterval(interval)
  }, [isPlaying, onScrollChange])

  const addCameraKeyframe = () => {
    const newKeyframe: CameraKeyframe = {
      id: `cam-${Date.now()}`,
      scrollPosition: currentScroll,
      position: { x: 0, y: 5, z: 50 },
      lookAt: { x: 0, y: 0, z: 0 },
      fov: 28,
    }
    onConfigChange({
      ...config,
      camera: {
        ...config.camera,
        keyframes: [...config.camera.keyframes, newKeyframe].sort((a, b) => a.scrollPosition - b.scrollPosition),
      },
    })
  }

  const addProductKeyframe = (product: string) => {
    if (!config.products[product]) return

    const newKeyframe: ProductKeyframe = {
      id: `${product}-${Date.now()}`,
      scrollPosition: currentScroll,
      position: { x: 0, y: 0, z: 0 },
      rotation: { x: 0, y: 0, z: 0 },
      scale: 1,
      opacity: 1,
    }
    onConfigChange({
      ...config,
      products: {
        ...config.products,
        [product]: {
          ...config.products[product],
          keyframes: [...(config.products[product].keyframes || []), newKeyframe].sort(
            (a, b) => a.scrollPosition - b.scrollPosition,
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
        keyframes: newKeyframes.sort((a, b) => a.scrollPosition - b.scrollPosition),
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
          keyframes: newKeyframes.sort((a, b) => a.scrollPosition - b.scrollPosition),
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
      keyframes: [{
        id: `hkf-${Date.now()}`,
        scrollPosition: currentScroll,
        positionX: 0,
        positionY: 0,
        width: 'auto',
        height: 'auto',
        opacity: 1,
        scale: 1,
        rotation2D: 0,
        transformOrigin: 'center center',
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

  const exportConfig = () => {
    const json = JSON.stringify(config, null, 2)
    navigator.clipboard.writeText(json)
    alert("Configuration copied to clipboard!")
  }

  const downloadConfig = () => {
    const json = JSON.stringify(config, null, 2)
    const blob = new Blob([json], { type: "application/json" })
    const url = URL.createObjectURL(blob)
    const a = document.createElement("a")
    a.href = url
    a.download = "animation-config.json"
    a.click()
    URL.revokeObjectURL(url)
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

  const loadConfig = (event: React.ChangeEvent<HTMLInputElement>) => {
    const file = event.target.files?.[0]
    if (!file) return

    const reader = new FileReader()
    reader.onload = (e) => {
      try {
        const json = e.target?.result as string
        let loadedConfig = JSON.parse(json)

        // Always apply migration to ensure lights and text sections have correct structure
        console.log("[v0] Applying config migration for lights and text sections...")
        loadedConfig = convertOldConfigFormat(loadedConfig)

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
      scrollPosition: original.scrollPosition + 0.05,
    }
    onConfigChange({
      ...config,
      camera: {
        ...config.camera,
        keyframes: [...config.camera.keyframes, newKeyframe].sort((a, b) => a.scrollPosition - b.scrollPosition),
      },
    })
  }

  const duplicateProductKeyframe = (product: string, index: number) => {
    if (!config.products[product]?.keyframes?.[index]) return
    const original = config.products[product].keyframes[index]
    const newKeyframe: ProductKeyframe = {
      ...original,
      id: `${product}-${Date.now()}`,
      scrollPosition: original.scrollPosition + 0.05,
    }
    onConfigChange({
      ...config,
      products: {
        ...config.products,
        [product]: {
          ...config.products[product],
          keyframes: [...config.products[product].keyframes, newKeyframe].sort(
            (a, b) => a.scrollPosition - b.scrollPosition,
          ),
        },
      },
    })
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
      className="simotion-editor fixed z-[100] max-h-[90vh] overflow-hidden flex flex-col bg-background border border-border rounded-xl shadow-2xl transition-[left,top] duration-150"
      style={{
        left: panelPosition.x,
        top: panelPosition.y,
        width: `${panelWidth}px`,
        cursor: isDragging ? "grabbing" : "auto",
        transition: isDragging ? "none" : "left 0.15s ease-out, top 0.15s ease-out",
      }}
    >
      {/* Resize handle on the right edge */}
      <div
        className="absolute top-0 right-0 w-1 h-full cursor-ew-resize hover:bg-primary/50 transition-colors z-10"
        onMouseDown={handleResizeMouseDown}
        style={{ cursor: isResizing ? "ew-resize" : "ew-resize" }}
      />
      <div
        className="flex items-center justify-between p-3 border-b border-border cursor-grab active:cursor-grabbing select-none"
        onMouseDown={handleHeaderMouseDown}
      >
        <div className="flex items-center gap-2">
          <Move className="w-4 h-4 text-muted-foreground" />
          <div className="flex items-center gap-1 bg-secondary rounded-lg p-1">
            <Button
              variant={mainTab === "3d" ? "default" : "ghost"}
              size="sm"
              className="h-7 text-xs px-3"
              onClick={() => setMainTab("3d")}
            >
              Scène 3D
            </Button>
            <Button
              variant={mainTab === "html" ? "default" : "ghost"}
              size="sm"
              className="h-7 text-xs px-3"
              onClick={() => setMainTab("html")}
              title="Simotion - Animation HTML"
            >
              HTML
            </Button>
            <Button
              variant={mainTab === "lights" ? "default" : "ghost"}
              size="sm"
              className="h-7 text-xs px-2"
              onClick={() => setMainTab("lights")}
            >
              <Lightbulb className="w-3 h-3" />
            </Button>
            <Button
              variant={mainTab === "settings" ? "default" : "ghost"}
              size="sm"
              className="h-7 text-xs px-2"
              onClick={() => setMainTab("settings")}
            >
              <SettingsIcon className="w-3 h-3" />
            </Button>
          </div>
        </div>
        <Button variant="ghost" size="sm" className="h-7 w-7 p-0" onClick={() => setIsOpen(false)}>
          ✕
        </Button>
      </div>

      {/* Timeline scrubber - always visible */}
      <div className="p-4 border-b border-border space-y-3">
        <div className="flex items-center justify-between">
          <Label className="text-sm">Timeline</Label>
          <div className="flex items-center gap-2">
            <Button
              variant="outline"
              size="icon"
              className="h-7 w-7 bg-transparent"
              onClick={() => setIsPlaying(!isPlaying)}
            >
              {isPlaying ? <Pause className="w-3 h-3" /> : <Play className="w-3 h-3" />}
            </Button>
            <span className="text-sm font-mono w-14 text-right">{(currentScroll * 100).toFixed(1)}%</span>
          </div>
        </div>
        <Slider value={[currentScroll * 100]} onValueChange={([v]) => onScrollChange(v / 100)} max={100} step={0.5} />
        <div className="relative h-2 bg-secondary rounded-full">
          {mainTab === "3d" && (
            <>
              {config.camera?.keyframes?.map((kf) => (
                <div
                  key={kf.id}
                  className="absolute top-0 w-1 h-2 bg-blue-500 rounded-full -translate-x-1/2"
                  style={{ left: `${kf.scrollPosition * 100}%` }}
                  title={`Camera @ ${(kf.scrollPosition * 100).toFixed(0)}%`}
                />
              ))}
              {Object.entries(config.products).map(([key, product], productIndex) =>
                product?.keyframes?.map((kf) => {
                  // Generate dynamic colors for each product
                  const colors = ["bg-green-500", "bg-orange-500", "bg-purple-500", "bg-pink-500", "bg-yellow-500", "bg-red-500", "bg-indigo-500", "bg-teal-500"];
                  const colorClass = colors[productIndex % colors.length];

                  return (
                    <div
                      key={kf.id}
                      className={`absolute top-0 w-1 h-2 rounded-full -translate-x-1/2 ${colorClass}`}
                      style={{ left: `${kf.scrollPosition * 100}%` }}
                      title={`${product.name} @ ${(kf.scrollPosition * 100).toFixed(0)}%`}
                    />
                  );
                }) || [],
              )}
              {/* HTML Elements keyframes (Simotion) */}
              {config.htmlElements?.map((el) => {
                const migratedEl = migrateHTMLElementToV2(el)
                const currentTrigger = selectedAnimationTrigger[el.id] || 'scroll'
                const currentAnimation = migratedEl.animations.find(anim => anim.trigger === currentTrigger)

                return currentAnimation?.keyframes?.map((kf) => {
                  const isSelected = selectedHTMLKeyframeId[el.id] === kf.id
                  return (
                    <div
                      key={kf.id}
                      className={`absolute top-0 w-1 h-2 rounded-full -translate-x-1/2 cursor-pointer hover:scale-150 transition-transform ${
                        isSelected ? 'bg-orange-500 h-3 ring-2 ring-orange-300' : 'bg-violet-500'
                      }`}
                      style={{ left: `${kf.progress * 100}%` }}
                      title={`${el.name} [${TRIGGER_MODE_LABELS[currentTrigger]}] @ ${(kf.progress * 100).toFixed(0)}%`}
                      onClick={(e) => {
                        e.stopPropagation()
                        onSelectHTMLKeyframe(el.id, isSelected ? null : kf.id)
                      }}
                    />
                  )
                }) || []
              })}
            </>
          )}
        </div>
        <div className="flex items-center gap-2 text-xs text-muted-foreground flex-wrap">
          <span className="flex items-center gap-1">
            <span className="w-2 h-2 bg-blue-500 rounded-full" /> Cam
          </span>
          {Object.entries(config.products).map(([key, product], productIndex) => {
            const colors = ["bg-green-500", "bg-orange-500", "bg-purple-500", "bg-pink-500", "bg-yellow-500", "bg-red-500", "bg-indigo-500", "bg-teal-500"];
            const colorClass = colors[productIndex % colors.length];
            // Extract short name (max 12 chars)
            const shortName = product.name.length > 12 ? product.name.substring(0, 12) + "..." : product.name;

            return (
              <span key={key} className="flex items-center gap-1">
                <span className={`w-2 h-2 ${colorClass} rounded-full`} /> {shortName}
              </span>
            );
          })}
          {/* HTML Elements legend (Simotion) */}
          {config.htmlElements?.map((el) => {
            const shortName = el.name.length > 12 ? el.name.substring(0, 12) + "..." : el.name;
            return (
              <span key={el.id} className="flex items-center gap-1">
                <span className="w-2 h-2 bg-violet-500 rounded-full" /> {shortName}
              </span>
            );
          })}
        </div>
      </div>

      <div className="flex-1 overflow-auto">
        {mainTab === "settings" ? (
          // Settings Panel
          <SettingsPanel config={config} onConfigChange={onConfigChange} />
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
                      type: "point",
                      name: "Nouvelle lumière",
                      keyframes: [
                        {
                          id: `lkf-${timestamp}-${random}`,
                          scrollPosition: 0,
                          position: { x: 0, y: 10, z: 0 },
                          intensity: 1,
                          color: "#ffffff",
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
                      : 'border-border hover:border-primary/50'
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
                          <div className="bg-muted/50 rounded-md p-2 space-y-2">
                            <Label className="text-xs font-semibold text-muted-foreground uppercase tracking-wide">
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
                              <p className="text-xs text-muted-foreground">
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
                      <Label className="text-xs text-muted-foreground">Type</Label>
                      <select
                        value={light.type}
                        onChange={(e) => {
                          const newLights = [...config.lights]
                          newLights[index] = { ...light, type: e.target.value as any }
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
                      <Label className="text-xs text-muted-foreground">
                        Intensité
                        <span className="ml-2 text-[10px] text-blue-500">(Astuce: 1-10 ambient, 10-100 autres)</span>
                      </Label>
                      <Input
                        type="number"
                        step={1}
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
                      <p className="text-[9px] text-muted-foreground mt-1">
                        Valeurs typiques: Ambient 10-20, Directional 50-200, Point/Spot 100-500
                      </p>
                    </div>
                  </div>

                  <div>
                    <Label className="text-xs text-muted-foreground">Couleur</Label>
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
                      <Label className="text-xs text-muted-foreground">Position</Label>
                      <div className="grid grid-cols-3 gap-2">
                        <div>
                          <Label className="text-xs text-muted-foreground">X</Label>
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
                          <Label className="text-xs text-muted-foreground">Y</Label>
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
                          <Label className="text-xs text-muted-foreground">Z</Label>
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
              <span className="text-xs text-muted-foreground">
                {config.htmlElements?.length || 0} élément(s)
              </span>
            </div>

            {/* URL Loading Section */}
            <div className="space-y-3 p-3 bg-card rounded-lg border border-border">
              <Label className="text-sm">Site cible</Label>
              <div className="flex gap-2">
                <Input
                  type="url"
                  placeholder="https://example.com"
                  value={config.settings?.backgroundPageUrl || ''}
                  onChange={(e) => {
                    onConfigChange({
                      ...config,
                      settings: { ...config.settings, backgroundPageUrl: e.target.value }
                    })
                  }}
                  className="flex-1 h-8 text-sm"
                />
                <Button
                  size="sm"
                  variant="default"
                  className="h-8 bg-blue-600 hover:bg-blue-700"
                  disabled={!config.settings?.backgroundPageUrl}
                >
                  Charger
                </Button>
              </div>
              <p className="text-xs text-muted-foreground">
                Entrez l'URL du site que vous souhaitez animer
              </p>
              {config.settings?.backgroundPageUrl && (
                <div className="flex items-center gap-2 p-2 bg-green-900/20 border border-green-800 rounded-md">
                  <div className="w-2 h-2 bg-green-500 rounded-full" />
                  <span className="text-xs text-green-400">Site chargé</span>
                </div>
              )}
            </div>

            {/* Scanner Mode Toggle */}
            <div className="flex items-center justify-between p-3 bg-card rounded-lg border border-border">
              <div className="space-y-1">
                <Label className="text-sm">Mode Scanner</Label>
                <p className="text-xs text-muted-foreground">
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

            <div className="bg-muted rounded-lg p-3 text-xs text-muted-foreground space-y-1">
              <p>Les éléments ajoutés apparaissent dans la timeline avec une couleur <span className="text-violet-400">violette</span>.</p>
            </div>

            {/* List of configured HTML elements */}
            {config.htmlElements?.length > 0 ? (
              <div className="space-y-2">
                <Label className="text-xs text-muted-foreground">Éléments configurés</Label>
                {config.htmlElements.map((element) => {
                  const migratedEl = migrateHTMLElementToV2(element)
                  const totalKeyframes = migratedEl.animations.reduce((sum, anim) => sum + anim.keyframes.length, 0)
                  return (
                  <div
                    key={element.id}
                    className="flex items-center justify-between p-2 bg-white rounded-lg border border-border shadow-sm"
                  >
                    <div className="flex items-center gap-2">
                      <div className="w-2 h-2 bg-violet-500 rounded-full" />
                      <span className="text-sm text-foreground">{element.name}</span>
                      <span className="text-xs text-muted-foreground">
                        ({migratedEl.animations.length} animation{migratedEl.animations.length > 1 ? 's' : ''}, {totalKeyframes} keyframe{totalKeyframes > 1 ? 's' : ''})
                      </span>
                    </div>
                    <div className="flex items-center gap-1">
                      <Button
                        variant="ghost"
                        size="icon"
                        className="h-6 w-6"
                        onClick={() => toggleHTMLElementVisibility(element.id)}
                      >
                        {element.visible ? <Eye className="h-3 w-3" /> : <EyeOff className="h-3 w-3 text-muted-foreground" />}
                      </Button>
                      <Button
                        variant="ghost"
                        size="icon"
                        className="h-6 w-6 text-red-400 hover:text-red-300"
                        onClick={() => removeHTMLElement(element.id)}
                      >
                        <Trash2 className="h-3 w-3" />
                      </Button>
                    </div>
                  </div>
                  )
                })}

                {/* Animation Trigger Selector */}
                <div className="mt-4 space-y-2">
                  <Label className="text-xs text-muted-foreground">Mode d'animation</Label>
                  <div className="flex flex-wrap gap-2">
                    {(Object.keys(TRIGGER_MODE_LABELS) as AnimationTriggerMode[]).map((trigger) => {
                      // Check if ANY element is using this trigger as selected
                      const isSelected = config.htmlElements.some(el =>
                        selectedAnimationTrigger[el.id] === trigger
                      )
                      // Default to scroll if nothing selected
                      const isDefault = trigger === 'scroll' && Object.keys(selectedAnimationTrigger).length === 0

                      return (
                        <Button
                          key={trigger}
                          variant={isSelected || isDefault ? "default" : "outline"}
                          size="sm"
                          className={`text-xs ${isSelected || isDefault ? 'bg-violet-600 hover:bg-violet-700' : ''}`}
                          onClick={() => {
                            // Set trigger for all elements (simplified for now)
                            const newTriggers: { [elementId: string]: AnimationTriggerMode } = {}
                            config.htmlElements.forEach(el => {
                              newTriggers[el.id] = trigger
                            })
                            setSelectedAnimationTrigger(newTriggers)
                          }}
                          title={`Éditer les animations "${TRIGGER_MODE_LABELS[trigger]}"`}
                        >
                          {TRIGGER_MODE_LABELS[trigger]}
                        </Button>
                      )
                    })}
                  </div>
                  <p className="text-xs text-muted-foreground">
                    Sélectionnez le type d'animation à éditer. Chaque élément peut avoir plusieurs animations avec différents déclencheurs.
                  </p>
                </div>
              </div>
            ) : (
              <div className="text-center py-8 text-muted-foreground text-sm">
                Aucun élément HTML configuré.
                <br />
                <span className="text-xs">Activez le mode scanner pour commencer.</span>
              </div>
            )}
          </div>
        ) : mainTab === "3d" && (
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
                <Label className="text-sm">Camera Keyframes</Label>
                <Button variant="outline" size="sm" onClick={addCameraKeyframe}>
                  + Add
                </Button>
              </div>

              {/* Free Camera Mode Toggle */}
              <div className="space-y-2 border rounded-md p-3 bg-muted/30">
                <div className="flex items-center justify-between">
                  <div className="space-y-1">
                    <Label className="text-xs font-semibold">Mode Caméra Libre</Label>
                    <p className="text-[10px] text-muted-foreground">Clic droit + souris pour regarder, WASD/Flèches pour se déplacer, Q/E pour monter/descendre</p>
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
                <Label className="text-xs text-muted-foreground">Damping</Label>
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
                {config.camera.keyframes.map((kf, i) => (
                  <KeyframeEditor
                    key={kf.id}
                    keyframe={kf}
                    type="camera"
                    onUpdate={(updated) => updateCameraKeyframe(i, updated as CameraKeyframe)}
                    onDelete={() => deleteCameraKeyframe(i)}
                    onDuplicate={() => duplicateCameraKeyframe(i)}
                  />
                ))}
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
                      variant={grabMode === productKey ? "default" : "outline"}
                      size="sm"
                      className="h-7 px-2"
                      onClick={() => {
                        onGrabModeChange(grabMode === productKey ? null : productKey)
                        if (gizmoMode === productKey) onGizmoModeChange(null)
                      }}
                      title="Déplacer avec la souris"
                    >
                      <Hand className="w-3 h-3 mr-1" />
                      Grab
                    </Button>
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
                <div className="space-y-2 max-h-64 overflow-auto">
                  {product?.keyframes?.map((kf, i) => (
                    <KeyframeEditor
                      key={kf.id}
                      keyframe={kf}
                      type="product"
                      onUpdate={(updated) => updateProductKeyframe(productKey, i, updated as ProductKeyframe)}
                      onDelete={() => deleteProductKeyframe(productKey, i)}
                      onDuplicate={() => duplicateProductKeyframe(productKey, i)}
                      isSelected={selectedProductKeyframeIndex[productKey] === i}
                      onSelect={() => onSelectProductKeyframe(productKey, selectedProductKeyframeIndex[productKey] === i ? null : i)}
                    />
                  )) || <p className="text-sm text-muted-foreground">Aucun keyframe. Cliquez sur "+ Add" pour en créer un.</p>}
                </div>
              </TabsContent>
            ))}
          </Tabs>
          </div>
        )}
      </div>

      {/* Footer Actions */}
      <div className="p-4 border-t border-border space-y-2">
        <div className="space-y-2">
          <Label className="text-xs text-muted-foreground">Global Damping</Label>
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
          <Label className="text-xs text-muted-foreground">World Rotation</Label>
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
          className="w-full bg-gradient-to-r from-violet-600 to-pink-600 hover:from-violet-700 hover:to-pink-700 text-white"
          onClick={handleProductionBuild}
        >
          <Download className="w-3 h-3 mr-2" /> Production Build
        </Button>
      </div>
    </div>
  )
}
