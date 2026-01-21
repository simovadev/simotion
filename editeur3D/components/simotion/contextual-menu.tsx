"use client"

import { useState, useEffect, useRef, useCallback } from "react"
import { Button } from "@/components/ui/button"
import { Input } from "@/components/ui/input"
import { Label } from "@/components/ui/label"
import { Slider } from "@/components/ui/slider"
import { X, Plus, Trash2, Eye, EyeOff, Layers } from "lucide-react"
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
      className="simotion-menu fixed z-[9999] w-80 bg-card border border-border rounded-lg shadow-2xl"
      style={{
        left: position.x,
        top: position.y,
      }}
    >
      {/* Header */}
      <div
        className="flex items-center justify-between p-3 bg-muted border-b border-border cursor-move"
        onMouseDown={handleDragStart}
      >
        <div className="flex items-center gap-2">
          <span className="text-orange-400 font-mono text-sm">{element.tagName}</span>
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
            <div className="text-sm text-muted-foreground">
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
            <Button onClick={handleAddElement} className="w-full bg-orange-600 hover:bg-orange-700">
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
                <div className="text-xs text-muted-foreground py-2">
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
                            ? 'bg-orange-600 text-white'
                            : 'bg-muted text-foreground hover:bg-muted/80'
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
                  <span className="text-xs text-muted-foreground">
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
                    <p className="text-xs text-muted-foreground mt-1">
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
                  <p className="text-[10px] text-muted-foreground">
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
