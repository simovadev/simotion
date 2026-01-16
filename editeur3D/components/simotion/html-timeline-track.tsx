"use client"

import { useCallback } from "react"
import { Button } from "@/components/ui/button"
import { Eye, EyeOff, Trash2, Plus } from "lucide-react"
import type { HTMLElementConfig, HTMLElementKeyframe } from "../animation-editor"

interface HTMLTimelineTrackProps {
  element: HTMLElementConfig
  currentScrollPosition: number
  selectedKeyframeId: string | null
  onKeyframeSelect: (elementId: string, keyframeId: string) => void
  onKeyframeAdd: (elementId: string, scrollPosition: number) => void
  onKeyframeDelete: (elementId: string, keyframeId: string) => void
  onToggleVisibility: (elementId: string) => void
  onRemoveElement: (elementId: string) => void
}

const TRACK_COLOR = "#9333ea" // Purple for HTML elements

export function HTMLTimelineTrack({
  element,
  currentScrollPosition,
  selectedKeyframeId,
  onKeyframeSelect,
  onKeyframeAdd,
  onKeyframeDelete,
  onToggleVisibility,
  onRemoveElement
}: HTMLTimelineTrackProps) {
  const handleTrackClick = useCallback((e: React.MouseEvent<HTMLDivElement>) => {
    const rect = e.currentTarget.getBoundingClientRect()
    const x = e.clientX - rect.left
    const percentage = x / rect.width
    const scrollPos = Math.max(0, Math.min(1, percentage))

    // Check if clicked near an existing keyframe
    const clickedKeyframe = element.keyframes.find(kf =>
      Math.abs(kf.scrollPosition - scrollPos) < 0.02 // 2% tolerance
    )

    if (clickedKeyframe) {
      onKeyframeSelect(element.id, clickedKeyframe.id)
    } else {
      // Add new keyframe at click position
      onKeyframeAdd(element.id, scrollPos)
    }
  }, [element, onKeyframeSelect, onKeyframeAdd])

  return (
    <div className="group flex items-center gap-2 py-1.5 px-2 hover:bg-zinc-800/50 rounded transition-colors">
      {/* Element info */}
      <div className="flex items-center gap-2 w-32 flex-shrink-0">
        <div
          className="w-2 h-2 rounded-full flex-shrink-0"
          style={{ backgroundColor: TRACK_COLOR }}
        />
        <span className="text-xs text-zinc-300 truncate" title={element.name}>
          {element.name}
        </span>
      </div>

      {/* Controls */}
      <div className="flex items-center gap-1 flex-shrink-0 opacity-0 group-hover:opacity-100 transition-opacity">
        <Button
          variant="ghost"
          size="icon"
          className="h-5 w-5"
          onClick={() => onToggleVisibility(element.id)}
          title={element.visible ? "Hide" : "Show"}
        >
          {element.visible ? (
            <Eye className="h-3 w-3" />
          ) : (
            <EyeOff className="h-3 w-3 text-zinc-500" />
          )}
        </Button>
        <Button
          variant="ghost"
          size="icon"
          className="h-5 w-5 text-red-400 hover:text-red-300"
          onClick={() => onRemoveElement(element.id)}
          title="Remove"
        >
          <Trash2 className="h-3 w-3" />
        </Button>
      </div>

      {/* Timeline track */}
      <div
        className="relative flex-1 h-6 bg-zinc-800 rounded cursor-pointer overflow-hidden"
        onClick={handleTrackClick}
      >
        {/* Progress indicator */}
        <div
          className="absolute top-0 bottom-0 left-0 bg-zinc-700/30 pointer-events-none"
          style={{ width: `${currentScrollPosition * 100}%` }}
        />

        {/* Current position line */}
        <div
          className="absolute top-0 bottom-0 w-0.5 bg-white/50 pointer-events-none z-10"
          style={{ left: `${currentScrollPosition * 100}%` }}
        />

        {/* Keyframes */}
        {element.keyframes
          .sort((a, b) => a.scrollPosition - b.scrollPosition)
          .map((keyframe, index) => {
            const isSelected = selectedKeyframeId === keyframe.id
            const isFirst = index === 0
            const isLast = index === element.keyframes.length - 1

            return (
              <div
                key={keyframe.id}
                className={`absolute top-1/2 -translate-y-1/2 -translate-x-1/2 transition-all duration-100 ${
                  isSelected ? 'z-20' : 'z-10'
                }`}
                style={{ left: `${keyframe.scrollPosition * 100}%` }}
                onClick={(e) => {
                  e.stopPropagation()
                  onKeyframeSelect(element.id, keyframe.id)
                }}
              >
                {/* Keyframe marker */}
                <div
                  className={`w-3 h-3 rounded-full cursor-pointer transition-all ${
                    isSelected
                      ? 'ring-2 ring-orange-500 ring-offset-1 ring-offset-zinc-900 scale-125'
                      : 'hover:scale-110'
                  }`}
                  style={{
                    backgroundColor: TRACK_COLOR,
                    boxShadow: isSelected ? '0 0 8px rgba(147, 51, 234, 0.5)' : 'none'
                  }}
                  title={`${(keyframe.scrollPosition * 100).toFixed(0)}%`}
                />

                {/* Percentage label on hover/select */}
                {isSelected && (
                  <div
                    className="absolute -top-5 left-1/2 -translate-x-1/2 text-[10px] text-white bg-zinc-800 px-1 rounded whitespace-nowrap"
                  >
                    {(keyframe.scrollPosition * 100).toFixed(0)}%
                  </div>
                )}
              </div>
            )
          })}

        {/* Add keyframe hint */}
        <div className="absolute inset-0 flex items-center justify-center opacity-0 group-hover:opacity-100 transition-opacity pointer-events-none">
          <span className="text-[10px] text-zinc-500">Click to add keyframe</span>
        </div>
      </div>
    </div>
  )
}

export default HTMLTimelineTrack
