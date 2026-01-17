"use client"

import { useState } from "react"
import { Keyframe, KeyframeValues } from "@/lib/types/animation-v2"
import { Button } from "@/components/ui/button"

interface PropertyEditorProps {
  keyframe: Keyframe | null
  onUpdate: (values: KeyframeValues) => void
  availableProperties: string[]
}

export function PropertyEditor({ keyframe, onUpdate, availableProperties }: PropertyEditorProps) {
  const [activeProperty, setActiveProperty] = useState<string>(availableProperties[0] || "")

  if (!keyframe) {
    return (
      <div className="h-full flex items-center justify-center text-gray-500 text-sm">
        Select a keyframe to edit properties
      </div>
    )
  }

  const handleValueChange = (property: string, value: any) => {
    const newValues = { ...keyframe.values, [property]: value }
    onUpdate(newValues)
  }

  const handleVectorChange = (property: string, axis: "x" | "y" | "z", value: number) => {
    const currentValue = (keyframe.values as any)[property] || { x: 0, y: 0, z: 0 }
    const newValue = { ...currentValue, [axis]: value }
    handleValueChange(property, newValue)
  }

  const handleColorChange = (property: string, value: string) => {
    handleValueChange(property, value)
  }

  const renderPropertyInput = (property: string) => {
    const value = (keyframe.values as any)[property]

    // Vector3 input (position, rotation, scale)
    if (property === "position" || property === "rotation" || property === "scale" || property === "lookAt") {
      const vec = value || { x: 0, y: 0, z: 0 }
      return (
        <div className="space-y-2">
          <div className="grid grid-cols-3 gap-2">
            <div>
              <label className="text-xs text-gray-400 block mb-1">X</label>
              <input
                type="number"
                value={vec.x || 0}
                onChange={(e) => handleVectorChange(property, "x", parseFloat(e.target.value))}
                className="w-full px-2 py-1 bg-slate-800 border border-slate-700 rounded text-sm"
                step="0.1"
              />
            </div>
            <div>
              <label className="text-xs text-gray-400 block mb-1">Y</label>
              <input
                type="number"
                value={vec.y || 0}
                onChange={(e) => handleVectorChange(property, "y", parseFloat(e.target.value))}
                className="w-full px-2 py-1 bg-slate-800 border border-slate-700 rounded text-sm"
                step="0.1"
              />
            </div>
            <div>
              <label className="text-xs text-gray-400 block mb-1">Z</label>
              <input
                type="number"
                value={vec.z || 0}
                onChange={(e) => handleVectorChange(property, "z", parseFloat(e.target.value))}
                className="w-full px-2 py-1 bg-slate-800 border border-slate-700 rounded text-sm"
                step="0.1"
              />
            </div>
          </div>
        </div>
      )
    }

    // Color input
    if (property === "color" || property === "backgroundColor" || property === "borderColor") {
      return (
        <div className="space-y-2">
          <input
            type="color"
            value={value || "#3b82f6"}
            onChange={(e) => handleColorChange(property, e.target.value)}
            className="w-full h-10 bg-slate-800 border border-slate-700 rounded cursor-pointer"
          />
          <input
            type="text"
            value={value || "#3b82f6"}
            onChange={(e) => handleColorChange(property, e.target.value)}
            className="w-full px-2 py-1 bg-slate-800 border border-slate-700 rounded text-sm font-mono"
            placeholder="#000000"
          />
        </div>
      )
    }

    // Number input (opacity, intensity, fov, etc)
    if (
      property === "opacity" ||
      property === "intensity" ||
      property === "fov" ||
      property === "positionX" ||
      property === "positionY"
    ) {
      const min = property === "opacity" ? 0 : property === "fov" ? 1 : undefined
      const max = property === "opacity" ? 1 : property === "fov" ? 180 : undefined
      const step = property === "opacity" ? 0.01 : property === "fov" ? 1 : 0.1

      return (
        <div className="space-y-2">
          <input
            type="range"
            min={min}
            max={max}
            value={value ?? 1}
            onChange={(e) => handleValueChange(property, parseFloat(e.target.value))}
            className="w-full"
            step={step}
          />
          <input
            type="number"
            value={value ?? 1}
            onChange={(e) => handleValueChange(property, parseFloat(e.target.value))}
            className="w-full px-2 py-1 bg-slate-800 border border-slate-700 rounded text-sm"
            min={min}
            max={max}
            step={step}
          />
        </div>
      )
    }

    // Boolean input
    if (property === "visible") {
      return (
        <label className="flex items-center gap-2 cursor-pointer">
          <input
            type="checkbox"
            checked={value ?? true}
            onChange={(e) => handleValueChange(property, e.target.checked)}
            className="w-4 h-4"
          />
          <span className="text-sm">{value ? "Visible" : "Hidden"}</span>
        </label>
      )
    }

    // Default text input
    return (
      <input
        type="text"
        value={typeof value === "object" ? JSON.stringify(value) : value ?? ""}
        onChange={(e) => {
          try {
            const parsed = JSON.parse(e.target.value)
            handleValueChange(property, parsed)
          } catch {
            handleValueChange(property, e.target.value)
          }
        }}
        className="w-full px-2 py-1 bg-slate-800 border border-slate-700 rounded text-sm font-mono"
      />
    )
  }

  return (
    <div className="space-y-4">
      {/* Keyframe info */}
      <div className="bg-slate-800/50 rounded-lg p-3 border border-slate-700">
        <div className="text-xs text-gray-400 mb-1">Progress</div>
        <div className="text-lg font-bold">{(keyframe.progress * 100).toFixed(1)}%</div>
      </div>

      {/* Property tabs */}
      <div className="flex flex-wrap gap-2">
        {availableProperties.map((prop) => {
          const hasValue = (keyframe.values as any)[prop] !== undefined
          return (
            <button
              key={prop}
              onClick={() => setActiveProperty(prop)}
              className={`px-3 py-1 rounded text-sm transition-colors ${
                activeProperty === prop
                  ? "bg-blue-500 text-white"
                  : hasValue
                  ? "bg-slate-700 text-gray-300 hover:bg-slate-600"
                  : "bg-slate-800 text-gray-500 hover:bg-slate-700"
              }`}
            >
              {prop}
              {hasValue && <span className="ml-1 text-xs opacity-70">●</span>}
            </button>
          )
        })}
      </div>

      {/* Property editor */}
      <div className="bg-slate-800/50 rounded-lg p-4 border border-slate-700">
        <div className="text-sm font-medium text-gray-300 mb-3">{activeProperty}</div>
        {renderPropertyInput(activeProperty)}
      </div>

      {/* Quick actions */}
      <div className="flex gap-2">
        <Button
          size="sm"
          variant="outline"
          onClick={() => {
            const newValues = { ...keyframe.values }
            delete (newValues as any)[activeProperty]
            onUpdate(newValues)
          }}
          className="flex-1"
        >
          Clear Property
        </Button>
        <Button
          size="sm"
          variant="outline"
          onClick={() => {
            // Copy previous keyframe value logic could go here
          }}
          className="flex-1"
        >
          Copy Previous
        </Button>
      </div>

      {/* Raw JSON editor */}
      <details className="bg-slate-800/50 rounded-lg border border-slate-700">
        <summary className="px-4 py-2 cursor-pointer text-sm text-gray-400 hover:text-gray-300">
          Advanced: Raw JSON
        </summary>
        <div className="p-4 pt-0">
          <textarea
            value={JSON.stringify(keyframe.values, null, 2)}
            onChange={(e) => {
              try {
                const parsed = JSON.parse(e.target.value)
                onUpdate(parsed)
              } catch {
                // Invalid JSON, ignore
              }
            }}
            className="w-full h-32 px-2 py-1 bg-slate-900 border border-slate-700 rounded text-xs font-mono"
          />
        </div>
      </details>
    </div>
  )
}
