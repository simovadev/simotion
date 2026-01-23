"use client"

import { useState, useEffect, useRef, useCallback } from "react"
import { Button } from "@/components/ui/button"
import { Input } from "@/components/ui/input"
import { Label } from "@/components/ui/label"
import { Slider } from "@/components/ui/slider"
import { Select, SelectContent, SelectItem, SelectTrigger, SelectValue } from "@/components/ui/select"
import { X, Plus, Trash2, Eye, EyeOff, Layers, ChevronDown } from "lucide-react"
import type { HTMLElementConfig, HTMLElementKeyframe, HTMLElementAnimation, ScannedElement, AnimationTriggerMode } from "../animation-editor"
import { migrateHTMLElementToV2, TRIGGER_MODE_LABELS } from "../animation-editor"

interface ContextualMenuProps {
  element: ScannedElement | null
  config: HTMLElementConfig | null
  currentScrollPosition: number
  iframeRef?: React.RefObject<HTMLIFrameElement | null>
  selectedKeyframeId: string | null
  onSelectKeyframe: (elementId: string, keyframeId: string) => void
  onClose: () => void
  onAddElement: (element: ScannedElement, name: string) => void
  onRemoveElement: (elementId: string) => void
  onUpdateKeyframe: (elementId: string, keyframe: HTMLElementKeyframe) => void
  onAddKeyframe: (elementId: string) => void
  onDeleteKeyframe: (elementId: string, keyframeId: string) => void
  onToggleVisibility: (elementId: string) => void
  onUpdateName: (elementId: string, name: string) => void
  onToggleInFrontOf3D: (elementId: string) => void
  timelineFilter: AnimationTriggerMode
}

interface Position {
  x: number
  y: number
}

// Liste des polices courantes
const COMMON_FONTS = [
  { value: 'inherit', label: 'Police par défaut' },
  { value: 'Arial, sans-serif', label: 'Arial' },
  { value: '"Times New Roman", Times, serif', label: 'Times New Roman' },
  { value: '"Courier New", Courier, monospace', label: 'Courier New' },
  { value: 'Georgia, serif', label: 'Georgia' },
  { value: 'Verdana, sans-serif', label: 'Verdana' },
  { value: 'Helvetica, Arial, sans-serif', label: 'Helvetica' },
  { value: '"Comic Sans MS", cursive', label: 'Comic Sans MS' },
  { value: 'Impact, Charcoal, sans-serif', label: 'Impact' },
  { value: '"Lucida Console", Monaco, monospace', label: 'Lucida Console' },
  { value: '"Palatino Linotype", "Book Antiqua", Palatino, serif', label: 'Palatino' },
  { value: 'Tahoma, Geneva, sans-serif', label: 'Tahoma' },
  { value: '"Trebuchet MS", Helvetica, sans-serif', label: 'Trebuchet MS' },
  { value: '"Century Gothic", sans-serif', label: 'Century Gothic' },
  { value: '"Lucida Sans Unicode", "Lucida Grande", sans-serif', label: 'Lucida Sans' },
  { value: '"Arial Black", Gadget, sans-serif', label: 'Arial Black' },
  { value: 'Garamond, serif', label: 'Garamond' },
  { value: 'system-ui, -apple-system, sans-serif', label: 'System UI' },
]

function getSmartPosition(elementRect: DOMRect): Position {
  const menuWidth = 320
  const menuHeight = 400
  const padding = 16

  let x = elementRect.right + padding
  let y = elementRect.top

  // Check right boundary
  if (x + menuWidth > window.innerWidth) {
    x = elementRect.left - menuWidth - padding
  }

  // Check left boundary
  if (x < padding) {
    x = padding
  }

  // Check bottom boundary
  if (y + menuHeight > window.innerHeight) {
    y = window.innerHeight - menuHeight - padding
  }

  // Check top boundary
  if (y < padding) {
    y = padding
  }

  return { x, y }
}

export function ContextualMenu({
  element,
  config,
  currentScrollPosition,
  iframeRef,
  selectedKeyframeId: parentSelectedKeyframeId,
  onSelectKeyframe,
  onClose,
  onAddElement,
  onRemoveElement,
  onUpdateKeyframe,
  onAddKeyframe,
  onDeleteKeyframe,
  onToggleVisibility,
  onUpdateName,
  onToggleInFrontOf3D,
  timelineFilter
}: ContextualMenuProps) {
  const [position, setPosition] = useState<Position>({ x: 0, y: 0 })
  const [newName, setNewName] = useState("")
  const menuRef = useRef<HTMLDivElement>(null)

  // Drag and drop state
  const [isDragging, setIsDragging] = useState(false)
  const [dragOffset, setDragOffset] = useState<Position>({ x: 0, y: 0 })
  const [hasUserDragged, setHasUserDragged] = useState(false)

  // Handle drag start
  const handleDragStart = useCallback((e: React.MouseEvent) => {
    // Only drag from header, not from buttons
    if ((e.target as HTMLElement).closest('button')) return

    setIsDragging(true)
    setHasUserDragged(true)  // User has manually moved menu
    setDragOffset({
      x: e.clientX - position.x,
      y: e.clientY - position.y
    })
  }, [position])

  // Handle dragging
  useEffect(() => {
    if (!isDragging) return

    const handleMouseMove = (e: MouseEvent) => {
      setPosition({
        x: e.clientX - dragOffset.x,
        y: e.clientY - dragOffset.y
      })
    }

    const handleMouseUp = () => {
      setIsDragging(false)
    }

    document.addEventListener('mousemove', handleMouseMove)
    document.addEventListener('mouseup', handleMouseUp)

    return () => {
      document.removeEventListener('mousemove', handleMouseMove)
      document.removeEventListener('mouseup', handleMouseUp)
    }
  }, [isDragging, dragOffset])

  // Calculate position when element changes
  useEffect(() => {
    if (element && !hasUserDragged) {  // Only auto-position if user hasn't dragged
      // Get iframe offset
      let iframeOffsetX = 0
      let iframeOffsetY = 0
      if (iframeRef?.current) {
        const iframeRect = iframeRef.current.getBoundingClientRect()
        iframeOffsetX = iframeRect.left
        iframeOffsetY = iframeRect.top
      }

      // Create adjusted rect with iframe offset
      const adjustedRect = new DOMRect(
        element.boundingRect.x + iframeOffsetX,
        element.boundingRect.y + iframeOffsetY,
        element.boundingRect.width,
        element.boundingRect.height
      )

      const pos = getSmartPosition(adjustedRect)
      setPosition(pos)

      // Set default name based on element
      if (!config) {
        const defaultName = element.id ||
          (element.classes.length > 0 ? element.classes[0] : element.tagName)
        setNewName(defaultName)
      }
    }
  }, [element, config, iframeRef, hasUserDragged])

  // Reset drag flag when element changes (new element selected)
  useEffect(() => {
    setHasUserDragged(false)
  }, [element])

  // Use parent selected keyframe, or fallback to closest
  const selectedKeyframeId = parentSelectedKeyframeId || (config && config.keyframes.length > 0
    ? config.keyframes.reduce((prev, curr) =>
        Math.abs(curr.scrollPosition - currentScrollPosition) <
        Math.abs(prev.scrollPosition - currentScrollPosition)
          ? curr
          : prev
      ).id
    : null)

  // Close on escape key
  useEffect(() => {
    const handleKeyDown = (e: KeyboardEvent) => {
      if (e.key === 'Escape') {
        onClose()
      }
    }
    document.addEventListener('keydown', handleKeyDown)
    return () => document.removeEventListener('keydown', handleKeyDown)
  }, [onClose])

  // Close on click outside
  useEffect(() => {
    const handleClickOutside = (e: MouseEvent) => {
      const target = e.target as HTMLElement

      // Don't close if clicking on the menu itself
      if (menuRef.current && menuRef.current.contains(target)) {
        return
      }

      // Don't close if clicking on the gizmo (check for z-index 9999 and gizmo elements)
      if (target.closest('[class*="cursor-move"]') ||
          target.closest('[class*="cursor-grab"]') ||
          target.closest('div[style*="z-index: 9999"]')) {
        return
      }

      // Don't close if clicking on the overlay or iframe
      if (target.closest('.simotion-overlay') ||
          target.closest('iframe')) {
        return
      }

      onClose()
    }
    // Delay to prevent immediate close
    const timeout = setTimeout(() => {
      document.addEventListener('mousedown', handleClickOutside)
    }, 100)
    return () => {
      clearTimeout(timeout)
      document.removeEventListener('mousedown', handleClickOutside)
    }
  }, [onClose])

  if (!element) return null

  // Migrate to V2 and get current animation for active timeline mode
  const migratedConfig = config ? migrateHTMLElementToV2(config) : null
  const currentAnimation = migratedConfig?.animations.find(a => a.trigger === timelineFilter)

  // Get current keyframes from the active animation
  const currentKeyframes = currentAnimation?.keyframes || []
  const selectedKeyframe = currentKeyframes.find(k => k.id === parentSelectedKeyframeId) ||
    (currentKeyframes.length > 0
      ? currentKeyframes.reduce((prev, curr) =>
          Math.abs(curr.progress - currentScrollPosition) <
          Math.abs(prev.progress - currentScrollPosition)
            ? curr
            : prev
        )
      : null)

  const handleAddElement = () => {
    onAddElement(element, newName || element.tagName)
    setNewName("")
  }

  const handleKeyframeUpdate = (field: keyof HTMLElementKeyframe, value: number | string) => {
    if (!config || !selectedKeyframe) return

    const updatedKeyframe = {
      ...selectedKeyframe,
      id: selectedKeyframe.id,  // Explicitly include id
      [field]: value
    }

    console.log('[ContextualMenu] Updating keyframe:', {
      elementId: config.id,
      field,
      value,
      keyframeId: selectedKeyframe.id,
      updatedKeyframe
    })

    onUpdateKeyframe(config.id, updatedKeyframe)
  }

  return (
    <div
      ref={menuRef}
      className="simotion-menu fixed z-[9999] w-80 backdrop-blur-md bg-white/[0.08] border border-white/20 rounded-lg shadow-2xl"
      style={{
        left: position.x,
        top: position.y,
      }}
    >
      {/* Header */}
      <div
        className="flex items-center justify-between p-3 bg-white/[0.05] border-b border-white/20 cursor-move"
        onMouseDown={handleDragStart}
      >
        <div className="flex items-center gap-2">
          <span className="text-white/70 font-mono text-sm">{element.tagName}</span>
          {element.id && <span className="text-blue-400 text-xs">#{element.id}</span>}
        </div>
        <Button variant="ghost" size="icon" className="h-6 w-6" onClick={onClose}>
          <X className="h-4 w-4" />
        </Button>
      </div>

      <div className="p-4 space-y-4 max-h-[60vh] overflow-y-auto">
        {/* Not configured - Add element */}
        {!config && (
          <div className="space-y-3">
            <div className="text-sm text-white/70">
              This element is not yet configured for animation.
            </div>
            <div className="space-y-2">
              <Label className="text-xs">Element Name</Label>
              <Input
                value={newName}
                onChange={(e) => setNewName(e.target.value)}
                placeholder="Enter a name..."
                className="h-8 text-sm"
              />
            </div>
            <Button onClick={handleAddElement} variant="outline" className="w-full">
              <Plus className="h-4 w-4 mr-2" />
              Add to Animation
            </Button>
          </div>
        )}

        {/* Configured - Edit properties */}
        {config && (
          <>
            {/* Element name and visibility */}
            <div className="flex items-center gap-2">
              <Input
                value={config.name}
                onChange={(e) => onUpdateName(config.id, e.target.value)}
                className="h-8 text-sm flex-1"
              />
              <Button
                variant="ghost"
                size="icon"
                className="h-8 w-8"
                onClick={() => onToggleVisibility(config.id)}
              >
                {config.visible ? <Eye className="h-4 w-4" /> : <EyeOff className="h-4 w-4" />}
              </Button>
            </div>

            {/* Animation title and keyframe selector */}
            <div className="space-y-2">
              <div className="flex items-center justify-between">
                <Label className="text-xs font-semibold">
                  Animation {TRIGGER_MODE_LABELS[timelineFilter]}
                </Label>
                <Button
                  variant="outline"
                  size="sm"
                  className="h-6 text-xs"
                  onClick={() => onAddKeyframe(config.id)}
                >
                  <Plus className="h-3 w-3 mr-1" />
                  {timelineFilter === 'click' || timelineFilter === 'hover' || timelineFilter === 'time' || timelineFilter === 'loop'
                    ? 'Add keyframe'
                    : `Add at ${(currentScrollPosition * 100).toFixed(0)}%`}
                </Button>
              </div>

              {!currentAnimation || currentKeyframes.length === 0 ? (
                <div className="text-xs text-white/70 py-2">
                  No keyframes for this animation mode. Add one to start animating.
                </div>
              ) : (
                <div className="flex flex-wrap gap-1">
                  {currentKeyframes
                    .sort((a, b) => a.progress - b.progress)
                    .map(kf => (
                      <button
                        key={kf.id}
                        onClick={() => {
                          if (!config) return
                          console.log('[Menu] Selecting keyframe:', kf.id, 'for element:', config.id)
                          console.log('[Menu] Auto-scrolling to:', kf.progress)
                          onSelectKeyframe(config.id, kf.id)
                        }}
                        className={`px-2 py-1 rounded text-xs transition-colors ${
                          selectedKeyframe?.id === kf.id
                            ? 'bg-white/[0.15] text-white'
                            : 'bg-white/[0.05] text-white hover:bg-white/[0.10]'
                        }`}
                      >
                        {(kf.progress * 100).toFixed(0)}%
                      </button>
                    ))}
                </div>
              )}
            </div>

            {/* Keyframe properties */}
            {selectedKeyframe && (
              <div className="space-y-3 pt-2 border-t border-border">
                <div className="flex items-center justify-between">
                  <span className="text-xs text-white/70">
                    Editing @ {(selectedKeyframe.progress * 100).toFixed(0)}%
                  </span>
                  <Button
                    variant="ghost"
                    size="icon"
                    className="h-6 w-6 text-red-400 hover:text-red-300"
                    onClick={() => onDeleteKeyframe(config.id, selectedKeyframe.id)}
                  >
                    <Trash2 className="h-3 w-3" />
                  </Button>
                </div>

                {/* Progress / Position adaptée au mode */}
                {timelineFilter !== 'click' && timelineFilter !== 'hover' && (
                  <div className="space-y-1">
                    <Label className="text-xs">
                      {timelineFilter === 'scroll' ? 'Scroll Position' :
                       timelineFilter === 'viewport' ? 'Threshold' :
                       timelineFilter === 'time' || timelineFilter === 'loop' ? 'Time Position' :
                       'Position'}
                    </Label>
                    <Slider
                      value={[selectedKeyframe.progress * 100]}
                      min={0}
                      max={100}
                      step={1}
                      onValueChange={([v]) => handleKeyframeUpdate('progress', v / 100)}
                      className="py-2"
                    />
                  </div>
                )}

                {/* Pour click/hover : afficher seulement l'état */}
                {(timelineFilter === 'click' || timelineFilter === 'hover') && (
                  <div className="space-y-1">
                    <Label className="text-xs">État</Label>
                    <div className="flex gap-2">
                      <Button
                        variant={selectedKeyframe.progress === 0 ? "default" : "outline"}
                        className="flex-1 h-8 text-xs"
                        onClick={() => handleKeyframeUpdate('progress', 0)}
                      >
                        Avant
                      </Button>
                      <Button
                        variant={selectedKeyframe.progress === 1 ? "default" : "outline"}
                        className="flex-1 h-8 text-xs"
                        onClick={() => handleKeyframeUpdate('progress', 1)}
                      >
                        Après
                      </Button>
                    </div>
                    <p className="text-xs text-white/70 mt-1">
                      {selectedKeyframe.progress === 0 ? 'État initial' : 'État au survol/clic'}
                    </p>
                  </div>
                )}

                {/* Position X/Y */}
                <div className="grid grid-cols-2 gap-2">
                  <div className="space-y-1">
                    <Label className="text-xs">Position X (%)</Label>
                    <Input
                      type="number"
                      value={selectedKeyframe.positionX}
                      onChange={(e) => handleKeyframeUpdate('positionX', parseFloat(e.target.value) || 0)}
                      className="h-7 text-xs"
                    />
                  </div>
                  <div className="space-y-1">
                    <Label className="text-xs">Position Y (%)</Label>
                    <Input
                      type="number"
                      value={selectedKeyframe.positionY}
                      onChange={(e) => handleKeyframeUpdate('positionY', parseFloat(e.target.value) || 0)}
                      className="h-7 text-xs"
                    />
                  </div>
                </div>

                {/* Opacity */}
                <div className="space-y-1">
                  <Label className="text-xs">Opacity ({(selectedKeyframe.opacity * 100).toFixed(0)}%)</Label>
                  <Slider
                    value={[selectedKeyframe.opacity * 100]}
                    min={0}
                    max={100}
                    step={1}
                    onValueChange={([v]) => handleKeyframeUpdate('opacity', v / 100)}
                    className="py-2"
                  />
                </div>

                {/* Scale */}
                <div className="space-y-1">
                  <Label className="text-xs">Scale ({(selectedKeyframe.scale * 100).toFixed(0)}%)</Label>
                  <Slider
                    value={[selectedKeyframe.scale * 100]}
                    min={10}
                    max={200}
                    step={1}
                    onValueChange={([v]) => handleKeyframeUpdate('scale', v / 100)}
                    className="py-2"
                  />
                </div>

                {/* Rotation */}
                <div className="space-y-1">
                  <Label className="text-xs">Rotation ({selectedKeyframe.rotation2D}°)</Label>
                  <Slider
                    value={[selectedKeyframe.rotation2D]}
                    min={-180}
                    max={180}
                    step={1}
                    onValueChange={([v]) => handleKeyframeUpdate('rotation2D', v)}
                    className="py-2"
                  />
                </div>

                {/* === ADVANCED TRANSFORMS === */}
                <details className="group">
                  <summary className="flex items-center justify-between cursor-pointer py-1 text-xs text-white/70 hover:text-white">
                    <span>Transformations avancées</span>
                    <ChevronDown className="h-3 w-3 transition-transform group-open:rotate-180" />
                  </summary>
                  <div className="pt-2 space-y-3">
                    {/* Skew X/Y */}
                    <div className="grid grid-cols-2 gap-2">
                      <div className="space-y-1">
                        <Label className="text-xs">Skew X (°)</Label>
                        <Slider
                          value={[selectedKeyframe.skewX ?? 0]}
                          min={-45}
                          max={45}
                          step={1}
                          onValueChange={([v]) => handleKeyframeUpdate('skewX', v)}
                          className="py-2"
                        />
                      </div>
                      <div className="space-y-1">
                        <Label className="text-xs">Skew Y (°)</Label>
                        <Slider
                          value={[selectedKeyframe.skewY ?? 0]}
                          min={-45}
                          max={45}
                          step={1}
                          onValueChange={([v]) => handleKeyframeUpdate('skewY', v)}
                          className="py-2"
                        />
                      </div>
                    </div>
                  </div>
                </details>

                {/* === CSS FILTERS === */}
                <details className="group">
                  <summary className="flex items-center justify-between cursor-pointer py-1 text-xs text-white/70 hover:text-white">
                    <span>Filtres CSS</span>
                    <ChevronDown className="h-3 w-3 transition-transform group-open:rotate-180" />
                  </summary>
                  <div className="pt-2 space-y-3">
                    {/* Blur */}
                    <div className="space-y-1">
                      <Label className="text-xs">Blur ({selectedKeyframe.blur ?? 0}px)</Label>
                      <Slider
                        value={[selectedKeyframe.blur ?? 0]}
                        min={0}
                        max={20}
                        step={0.5}
                        onValueChange={([v]) => handleKeyframeUpdate('blur', v)}
                        className="py-2"
                      />
                    </div>
                  </div>
                </details>

                {/* === COLORS === */}
                <details className="group">
                  <summary className="flex items-center justify-between cursor-pointer py-1 text-xs text-white/70 hover:text-white">
                    <span>Couleurs</span>
                    <ChevronDown className="h-3 w-3 transition-transform group-open:rotate-180" />
                  </summary>
                  <div className="pt-2 space-y-3">
                    {/* Background Color */}
                    <div className="space-y-1">
                      <Label className="text-xs">Couleur de fond</Label>
                      <div className="flex gap-2">
                        <Input
                          type="color"
                          value={selectedKeyframe.backgroundColor || '#ffffff'}
                          onChange={(e) => handleKeyframeUpdate('backgroundColor', e.target.value)}
                          className="h-7 w-12 p-0 border-0"
                        />
                        <Input
                          type="text"
                          value={selectedKeyframe.backgroundColor || ''}
                          onChange={(e) => handleKeyframeUpdate('backgroundColor', e.target.value || null)}
                          placeholder="transparent"
                          className="h-7 text-xs flex-1"
                        />
                      </div>
                    </div>
                    {/* Border Color */}
                    <div className="space-y-1">
                      <Label className="text-xs">Couleur bordure</Label>
                      <div className="flex gap-2">
                        <Input
                          type="color"
                          value={selectedKeyframe.borderColor || '#ffffff'}
                          onChange={(e) => handleKeyframeUpdate('borderColor', e.target.value)}
                          className="h-7 w-12 p-0 border-0"
                        />
                        <Input
                          type="text"
                          value={selectedKeyframe.borderColor || ''}
                          onChange={(e) => handleKeyframeUpdate('borderColor', e.target.value || null)}
                          placeholder="none"
                          className="h-7 text-xs flex-1"
                        />
                      </div>
                    </div>
                    {/* Text Color */}
                    <div className="space-y-1">
                      <Label className="text-xs">Couleur texte</Label>
                      <div className="flex gap-2">
                        <Input
                          type="color"
                          value={selectedKeyframe.textColor || '#ffffff'}
                          onChange={(e) => handleKeyframeUpdate('textColor', e.target.value)}
                          className="h-7 w-12 p-0 border-0"
                        />
                        <Input
                          type="text"
                          value={selectedKeyframe.textColor || ''}
                          onChange={(e) => handleKeyframeUpdate('textColor', e.target.value || null)}
                          placeholder="inherit"
                          className="h-7 text-xs flex-1"
                        />
                      </div>
                    </div>
                  </div>
                </details>

                {/* === BORDERS === */}
                <details className="group">
                  <summary className="flex items-center justify-between cursor-pointer py-1 text-xs text-white/70 hover:text-white">
                    <span>Bordures</span>
                    <ChevronDown className="h-3 w-3 transition-transform group-open:rotate-180" />
                  </summary>
                  <div className="pt-2 space-y-3">
                    {/* Border Width */}
                    <div className="space-y-1">
                      <Label className="text-xs">Épaisseur ({selectedKeyframe.borderWidth ?? 0}px)</Label>
                      <Slider
                        value={[selectedKeyframe.borderWidth ?? 0]}
                        min={0}
                        max={20}
                        step={1}
                        onValueChange={([v]) => handleKeyframeUpdate('borderWidth', v)}
                        className="py-2"
                      />
                    </div>
                    {/* Border Radius */}
                    <div className="space-y-1">
                      <Label className="text-xs">Arrondi ({selectedKeyframe.borderRadius ?? 0}px)</Label>
                      <Slider
                        value={[selectedKeyframe.borderRadius ?? 0]}
                        min={0}
                        max={100}
                        step={1}
                        onValueChange={([v]) => handleKeyframeUpdate('borderRadius', v)}
                        className="py-2"
                      />
                    </div>
                  </div>
                </details>

                {/* === BOX SHADOW === */}
                <details className="group">
                  <summary className="flex items-center justify-between cursor-pointer py-1 text-xs text-white/70 hover:text-white">
                    <span>Ombre</span>
                    <ChevronDown className="h-3 w-3 transition-transform group-open:rotate-180" />
                  </summary>
                  <div className="pt-2 space-y-3">
                    <div className="grid grid-cols-2 gap-2">
                      <div className="space-y-1">
                        <Label className="text-xs">Offset X ({selectedKeyframe.boxShadowX ?? 0}px)</Label>
                        <Slider
                          value={[selectedKeyframe.boxShadowX ?? 0]}
                          min={-50}
                          max={50}
                          step={1}
                          onValueChange={([v]) => handleKeyframeUpdate('boxShadowX', v)}
                          className="py-2"
                        />
                      </div>
                      <div className="space-y-1">
                        <Label className="text-xs">Offset Y ({selectedKeyframe.boxShadowY ?? 0}px)</Label>
                        <Slider
                          value={[selectedKeyframe.boxShadowY ?? 0]}
                          min={-50}
                          max={50}
                          step={1}
                          onValueChange={([v]) => handleKeyframeUpdate('boxShadowY', v)}
                          className="py-2"
                        />
                      </div>
                    </div>
                    <div className="space-y-1">
                      <Label className="text-xs">Blur ({selectedKeyframe.boxShadowBlur ?? 0}px)</Label>
                      <Slider
                        value={[selectedKeyframe.boxShadowBlur ?? 0]}
                        min={0}
                        max={50}
                        step={1}
                        onValueChange={([v]) => handleKeyframeUpdate('boxShadowBlur', v)}
                        className="py-2"
                      />
                    </div>
                    <div className="space-y-1">
                      <Label className="text-xs">Spread ({selectedKeyframe.boxShadowSpread ?? 0}px)</Label>
                      <Slider
                        value={[selectedKeyframe.boxShadowSpread ?? 0]}
                        min={-20}
                        max={50}
                        step={1}
                        onValueChange={([v]) => handleKeyframeUpdate('boxShadowSpread', v)}
                        className="py-2"
                      />
                    </div>
                    <div className="space-y-1">
                      <Label className="text-xs">Couleur ombre</Label>
                      <div className="flex gap-2">
                        <Input
                          type="color"
                          value={selectedKeyframe.boxShadowColor || '#000000'}
                          onChange={(e) => handleKeyframeUpdate('boxShadowColor', e.target.value)}
                          className="h-7 w-12 p-0 border-0"
                        />
                        <Input
                          type="text"
                          value={selectedKeyframe.boxShadowColor || ''}
                          onChange={(e) => handleKeyframeUpdate('boxShadowColor', e.target.value || null)}
                          placeholder="rgba(0,0,0,0.3)"
                          className="h-7 text-xs flex-1"
                        />
                      </div>
                    </div>
                  </div>
                </details>

                {/* === CLIP PATH === */}
                <details className="group">
                  <summary className="flex items-center justify-between cursor-pointer py-1 text-xs text-white/70 hover:text-white">
                    <span>Clip / Reveal</span>
                    <ChevronDown className="h-3 w-3 transition-transform group-open:rotate-180" />
                  </summary>
                  <div className="pt-2 space-y-3">
                    <div className="space-y-1">
                      <Label className="text-xs">Clip Path</Label>
                      <Input
                        type="text"
                        value={selectedKeyframe.clipPath || ''}
                        onChange={(e) => handleKeyframeUpdate('clipPath', e.target.value || null)}
                        placeholder="inset(0 50% 0 0)"
                        className="h-7 text-xs"
                      />
                      <p className="text-[10px] text-white/50">
                        Ex: inset(0 0 50% 0), circle(50%), polygon(...)
                      </p>
                    </div>
                  </div>
                </details>

                {/* === TYPOGRAPHY === */}
                <details className="group">
                  <summary className="flex items-center justify-between cursor-pointer py-1 text-xs text-white/70 hover:text-white">
                    <span>Typographie</span>
                    <ChevronDown className="h-3 w-3 transition-transform group-open:rotate-180" />
                  </summary>
                  <div className="pt-2 space-y-3">
                    <div className="space-y-1">
                      <Label className="text-xs">Font Size Δ ({selectedKeyframe.fontSize ?? 0}px)</Label>
                      <Slider
                        value={[selectedKeyframe.fontSize ?? 0]}
                        min={-20}
                        max={50}
                        step={1}
                        onValueChange={([v]) => handleKeyframeUpdate('fontSize', v)}
                        className="py-2"
                      />
                    </div>
                    <div className="space-y-1">
                      <Label className="text-xs">Letter Spacing ({selectedKeyframe.letterSpacing ?? 0}px)</Label>
                      <Slider
                        value={[selectedKeyframe.letterSpacing ?? 0]}
                        min={-5}
                        max={20}
                        step={0.5}
                        onValueChange={([v]) => handleKeyframeUpdate('letterSpacing', v)}
                        className="py-2"
                      />
                    </div>
                    <div className="space-y-1">
                      <Label className="text-xs">Font Family</Label>
                      <Select
                        value={selectedKeyframe.fontFamily || 'inherit'}
                        onValueChange={(value) => handleKeyframeUpdate('fontFamily', value === 'inherit' ? null : value)}
                      >
                        <SelectTrigger className="h-8 text-xs w-full">
                          <SelectValue />
                        </SelectTrigger>
                        <SelectContent>
                          {COMMON_FONTS.map((font) => (
                            <SelectItem key={font.value} value={font.value} className="text-xs">
                              {font.label}
                            </SelectItem>
                          ))}
                        </SelectContent>
                      </Select>
                      <p className="text-[10px] text-white/70">Animation progressive du style de texte</p>
                    </div>
                  </div>
                </details>

                {/* Profondeur - Toggle Devant/Derrière 3D PAR ÉLÉMENT */}
                <div className="space-y-1">
                  <Label className="text-xs">Profondeur</Label>
                  <Button
                    variant={config?.inFrontOf3D ? "default" : "outline"}
                    className="w-full h-9"
                    onClick={() => config && onToggleInFrontOf3D(config.id)}
                  >
                    <Layers className="h-4 w-4 mr-2" />
                    {config?.inFrontOf3D ? 'Devant la 3D' : 'Derrière la 3D'}
                  </Button>
                  <p className="text-[10px] text-white/70">
                    {config?.inFrontOf3D
                      ? 'Cet élément apparaît au-dessus de la scène 3D'
                      : 'Cet élément apparaît en arrière-plan de la scène 3D'
                    }
                  </p>
                </div>
              </div>
            )}

            {/* Remove element */}
            <div className="pt-3 border-t border-zinc-700">
              <Button
                variant="outline"
                className="w-full text-red-400 border-red-400/50 hover:bg-red-400/10"
                onClick={() => onRemoveElement(config.id)}
              >
                <Trash2 className="h-4 w-4 mr-2" />
                Remove from Animation
              </Button>
            </div>
          </>
        )}
      </div>
    </div>
  )
}

export default ContextualMenu
