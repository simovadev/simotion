"use client"

import { useState, useRef } from "react"
import { Keyframe } from "@/lib/types/animation-v2"

interface KeyframeTrackProps {
  keyframes: Keyframe[]
  duration: number
  selectedKeyframeIndex: number | null
  onKeyframeSelect: (index: number) => void
  onKeyframeMove: (index: number, newProgress: number) => void
  onKeyframeDelete: (index: number) => void
  onKeyframeAdd: (progress: number) => void
  propertyName: string
}

export function KeyframeTrack({
  keyframes,
  duration,
  selectedKeyframeIndex,
  onKeyframeSelect,
  onKeyframeMove,
  onKeyframeDelete,
  onKeyframeAdd,
  propertyName
}: KeyframeTrackProps) {
  const trackRef = useRef<HTMLDivElement>(null)
  const [draggedIndex, setDraggedIndex] = useState<number | null>(null)

  const handleTrackClick = (e: React.MouseEvent) => {
    if (!trackRef.current) return
    if ((e.target as HTMLElement).classList.contains("keyframe-marker")) return

    const rect = trackRef.current.getBoundingClientRect()
    const x = e.clientX - rect.left
    const progress = Math.max(0, Math.min(1, x / rect.width))

    onKeyframeAdd(progress)
  }

  const handleKeyframeMouseDown = (e: React.MouseEvent, index: number) => {
    e.stopPropagation()

    // Double click to delete
    if (e.detail === 2) {
      onKeyframeDelete(index)
      return
    }

    onKeyframeSelect(index)
    setDraggedIndex(index)

    const handleMouseMove = (moveEvent: MouseEvent) => {
      if (!trackRef.current) return

      const rect = trackRef.current.getBoundingClientRect()
      const x = moveEvent.clientX - rect.left
      const progress = Math.max(0, Math.min(1, x / rect.width))

      onKeyframeMove(index, progress)
    }

    const handleMouseUp = () => {
      setDraggedIndex(null)
      window.removeEventListener("mousemove", handleMouseMove)
      window.removeEventListener("mouseup", handleMouseUp)
    }

    window.addEventListener("mousemove", handleMouseMove)
    window.addEventListener("mouseup", handleMouseUp)
  }

  const getKeyframeValue = (keyframe: Keyframe): string => {
    const values = keyframe.values as any
    if (values[propertyName] !== undefined) {
      const val = values[propertyName]
      if (typeof val === "object" && val !== null) {
        return JSON.stringify(val)
      }
      return String(val)
    }
    return "N/A"
  }

  return (
    <div className="space-y-2">
      <div className="flex justify-between items-center">
        <span className="text-sm font-medium text-gray-300">{propertyName}</span>
        <span className="text-xs text-gray-500">{keyframes.length} keyframes</span>
      </div>

      <div
        ref={trackRef}
        className="relative h-16 bg-slate-800/50 rounded-lg border border-slate-700 cursor-crosshair hover:bg-slate-800/70 transition-colors"
        onClick={handleTrackClick}
      >
        {/* Grid lines */}
        <div className="absolute inset-0 flex pointer-events-none">
          {[0, 0.25, 0.5, 0.75, 1].map((pos) => (
            <div
              key={pos}
              className="absolute top-0 bottom-0 w-px bg-slate-700/50"
              style={{ left: `${pos * 100}%` }}
            />
          ))}
        </div>

        {/* Keyframe markers */}
        {keyframes.map((keyframe, index) => {
          const isSelected = selectedKeyframeIndex === index
          const isDragging = draggedIndex === index

          return (
            <div
              key={index}
              className="keyframe-marker absolute top-0 bottom-0 flex items-center justify-center cursor-move group"
              style={{ left: `${keyframe.progress * 100}%` }}
              onMouseDown={(e) => handleKeyframeMouseDown(e, index)}
            >
              {/* Vertical line */}
              <div
                className={`w-0.5 h-full ${
                  isSelected
                    ? "bg-blue-400"
                    : isDragging
                    ? "bg-blue-300"
                    : "bg-slate-400 group-hover:bg-blue-300"
                } transition-colors`}
              />

              {/* Diamond marker */}
              <div
                className={`absolute w-3 h-3 rotate-45 ${
                  isSelected
                    ? "bg-blue-500 ring-2 ring-blue-400 ring-offset-2 ring-offset-slate-900"
                    : isDragging
                    ? "bg-blue-400"
                    : "bg-slate-400 group-hover:bg-blue-400"
                } transition-all shadow-lg`}
              />

              {/* Tooltip */}
              <div className="absolute -top-12 left-1/2 -translate-x-1/2 opacity-0 group-hover:opacity-100 transition-opacity pointer-events-none">
                <div className="bg-slate-900 border border-slate-700 rounded px-2 py-1 text-xs whitespace-nowrap shadow-lg">
                  <div className="text-gray-400">Progress: {(keyframe.progress * 100).toFixed(1)}%</div>
                  <div className="text-gray-300">{getKeyframeValue(keyframe)}</div>
                </div>
              </div>
            </div>
          )
        })}

        {/* Add hint */}
        {keyframes.length === 0 && (
          <div className="absolute inset-0 flex items-center justify-center text-sm text-gray-500 pointer-events-none">
            Click to add keyframes
          </div>
        )}
      </div>

      <div className="text-xs text-gray-500">
        Click to add • Drag to move • Double-click to delete
      </div>
    </div>
  )
}
