"use client"

import { useState, useEffect, useRef, useCallback } from "react"
import { Button } from "@/components/ui/button"
import { Input } from "@/components/ui/input"
import { Label } from "@/components/ui/label"
import { Slider } from "@/components/ui/slider"
import { X, Plus, Trash2, Eye, EyeOff } from "lucide-react"
import type { HTMLElementConfig, HTMLElementKeyframe, ScannedElement } from "../animation-editor"

interface ContextualMenuProps {
  element: ScannedElement | null
  config: HTMLElementConfig | null
  currentScrollPosition: number
  onClose: () => void
  onAddElement: (element: ScannedElement, name: string) => void
  onRemoveElement: (elementId: string) => void
  onUpdateKeyframe: (elementId: string, keyframe: HTMLElementKeyframe) => void
  onAddKeyframe: (elementId: string) => void
  onDeleteKeyframe: (elementId: string, keyframeId: string) => void
  onToggleVisibility: (elementId: string) => void
  onUpdateName: (elementId: string, name: string) => void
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
  onClose,
  onAddElement,
  onRemoveElement,
  onUpdateKeyframe,
  onAddKeyframe,
  onDeleteKeyframe,
  onToggleVisibility,
  onUpdateName
}: ContextualMenuProps) {
  const [position, setPosition] = useState<Position>({ x: 0, y: 0 })
  const [newName, setNewName] = useState("")
  const [selectedKeyframeId, setSelectedKeyframeId] = useState<string | null>(null)
  const menuRef = useRef<HTMLDivElement>(null)

  // Calculate position when element changes
  useEffect(() => {
    if (element) {
      const pos = getSmartPosition(element.boundingRect)
      setPosition(pos)

      // Set default name based on element
      if (!config) {
        const defaultName = element.id ||
          (element.classes.length > 0 ? element.classes[0] : element.tagName)
        setNewName(defaultName)
      }
    }
  }, [element, config])

  // Select keyframe closest to current scroll position
  useEffect(() => {
    if (config && config.keyframes.length > 0) {
      const closest = config.keyframes.reduce((prev, curr) =>
        Math.abs(curr.scrollPosition - currentScrollPosition) <
        Math.abs(prev.scrollPosition - currentScrollPosition)
          ? curr
          : prev
      )
      setSelectedKeyframeId(closest.id)
    }
  }, [config, currentScrollPosition])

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
      if (menuRef.current && !menuRef.current.contains(e.target as Node)) {
        onClose()
      }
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

  const selectedKeyframe = config?.keyframes.find(k => k.id === selectedKeyframeId)

  const handleAddElement = () => {
    onAddElement(element, newName || element.tagName)
    setNewName("")
  }

  const handleKeyframeUpdate = (field: keyof HTMLElementKeyframe, value: number | string) => {
    if (!config || !selectedKeyframe) return

    onUpdateKeyframe(config.id, {
      ...selectedKeyframe,
      [field]: value
    })
  }

  return (
    <div
      ref={menuRef}
      className="simotion-menu fixed z-[9999] w-80 bg-zinc-900 border border-zinc-700 rounded-lg shadow-2xl overflow-hidden"
      style={{
        left: position.x,
        top: position.y,
      }}
    >
      {/* Header */}
      <div className="flex items-center justify-between p-3 bg-zinc-800 border-b border-zinc-700">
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
            <div className="text-sm text-zinc-400">
              This element is not yet configured for animation.
            </div>
            <div className="space-y-2">
              <Label className="text-xs">Element Name</Label>
              <Input
                value={newName}
                onChange={(e) => setNewName(e.target.value)}
                placeholder="Enter a name..."
                className="h-8 text-sm bg-zinc-800 border-zinc-600"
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
                className="h-8 text-sm bg-zinc-800 border-zinc-600 flex-1"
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

            {/* Keyframe selector */}
            <div className="space-y-2">
              <div className="flex items-center justify-between">
                <Label className="text-xs">Keyframes</Label>
                <Button
                  variant="outline"
                  size="sm"
                  className="h-6 text-xs"
                  onClick={() => onAddKeyframe(config.id)}
                >
                  <Plus className="h-3 w-3 mr-1" />
                  Add at {(currentScrollPosition * 100).toFixed(0)}%
                </Button>
              </div>

              {config.keyframes.length === 0 ? (
                <div className="text-xs text-zinc-500 py-2">
                  No keyframes. Add one to start animating.
                </div>
              ) : (
                <div className="flex flex-wrap gap-1">
                  {config.keyframes
                    .sort((a, b) => a.scrollPosition - b.scrollPosition)
                    .map(kf => (
                      <button
                        key={kf.id}
                        onClick={() => setSelectedKeyframeId(kf.id)}
                        className={`px-2 py-1 rounded text-xs transition-colors ${
                          selectedKeyframeId === kf.id
                            ? 'bg-orange-600 text-white'
                            : 'bg-zinc-700 text-zinc-300 hover:bg-zinc-600'
                        }`}
                      >
                        {(kf.scrollPosition * 100).toFixed(0)}%
                      </button>
                    ))}
                </div>
              )}
            </div>

            {/* Keyframe properties */}
            {selectedKeyframe && (
              <div className="space-y-3 pt-2 border-t border-zinc-700">
                <div className="flex items-center justify-between">
                  <span className="text-xs text-zinc-400">
                    Editing @ {(selectedKeyframe.scrollPosition * 100).toFixed(0)}%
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

                {/* Scroll Position */}
                <div className="space-y-1">
                  <Label className="text-xs">Scroll Position</Label>
                  <Slider
                    value={[selectedKeyframe.scrollPosition * 100]}
                    min={0}
                    max={100}
                    step={1}
                    onValueChange={([v]) => handleKeyframeUpdate('scrollPosition', v / 100)}
                    className="py-2"
                  />
                </div>

                {/* Position X/Y */}
                <div className="grid grid-cols-2 gap-2">
                  <div className="space-y-1">
                    <Label className="text-xs">Position X (%)</Label>
                    <Input
                      type="number"
                      value={selectedKeyframe.positionX}
                      onChange={(e) => handleKeyframeUpdate('positionX', parseFloat(e.target.value) || 0)}
                      className="h-7 text-xs bg-zinc-800 border-zinc-600"
                    />
                  </div>
                  <div className="space-y-1">
                    <Label className="text-xs">Position Y (%)</Label>
                    <Input
                      type="number"
                      value={selectedKeyframe.positionY}
                      onChange={(e) => handleKeyframeUpdate('positionY', parseFloat(e.target.value) || 0)}
                      className="h-7 text-xs bg-zinc-800 border-zinc-600"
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
