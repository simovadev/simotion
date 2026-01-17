"use client"

import { useState, useRef, useEffect } from "react"
import { Keyframe } from "@/lib/types/animation-v2"

interface TimelineProps {
  duration: number
  currentTime: number
  onTimeChange: (time: number) => void
  onSeek?: (time: number) => void
  className?: string
}

export function Timeline({
  duration,
  currentTime,
  onTimeChange,
  onSeek,
  className = ""
}: TimelineProps) {
  const timelineRef = useRef<HTMLDivElement>(null)
  const [isDragging, setIsDragging] = useState(false)

  const handleMouseDown = (e: React.MouseEvent) => {
    setIsDragging(true)
    handleMouseMove(e)
  }

  const handleMouseMove = (e: React.MouseEvent | MouseEvent) => {
    if (!isDragging && e.type !== "mousedown") return
    if (!timelineRef.current) return

    const rect = timelineRef.current.getBoundingClientRect()
    const x = Math.max(0, Math.min(e.clientX - rect.left, rect.width))
    const progress = x / rect.width
    const time = progress * duration

    onTimeChange(time)
    if (onSeek) onSeek(time)
  }

  const handleMouseUp = () => {
    setIsDragging(false)
  }

  useEffect(() => {
    if (isDragging) {
      window.addEventListener("mousemove", handleMouseMove as any)
      window.addEventListener("mouseup", handleMouseUp)
      return () => {
        window.removeEventListener("mousemove", handleMouseMove as any)
        window.removeEventListener("mouseup", handleMouseUp)
      }
    }
  }, [isDragging])

  const formatTime = (ms: number) => {
    const seconds = Math.floor(ms / 1000)
    const milliseconds = Math.floor(ms % 1000)
    return `${seconds}.${milliseconds.toString().padStart(3, "0")}s`
  }

  const progress = currentTime / duration

  return (
    <div className={`space-y-2 ${className}`}>
      {/* Time markers */}
      <div className="flex justify-between text-xs text-gray-400 px-2">
        <span>0.000s</span>
        <span className="font-mono">{formatTime(currentTime)}</span>
        <span>{formatTime(duration)}</span>
      </div>

      {/* Timeline track */}
      <div
        ref={timelineRef}
        className="relative h-12 bg-slate-800 rounded-lg cursor-pointer border border-slate-700 hover:border-slate-600 transition-colors"
        onMouseDown={handleMouseDown}
      >
        {/* Time markers */}
        <div className="absolute inset-0 flex">
          {[0, 0.25, 0.5, 0.75, 1].map((pos) => (
            <div
              key={pos}
              className="absolute top-0 bottom-0 w-px bg-slate-700"
              style={{ left: `${pos * 100}%` }}
            >
              <div className="absolute -bottom-4 -left-2 text-[10px] text-gray-500 font-mono">
                {formatTime(pos * duration)}
              </div>
            </div>
          ))}
        </div>

        {/* Progress fill */}
        <div
          className="absolute top-0 left-0 bottom-0 bg-blue-500/20 pointer-events-none transition-all"
          style={{ width: `${progress * 100}%` }}
        />

        {/* Playhead */}
        <div
          className="absolute top-0 bottom-0 w-0.5 bg-blue-500 pointer-events-none transition-all"
          style={{ left: `${progress * 100}%` }}
        >
          <div className="absolute -top-1 -left-2 w-4 h-4 bg-blue-500 rounded-full shadow-lg shadow-blue-500/50" />
          <div className="absolute top-0 -left-2 w-4 h-full bg-gradient-to-b from-blue-500/50 to-transparent" />
        </div>
      </div>

      {/* Fine scrubber */}
      <div className="flex gap-2 items-center">
        <button
          onClick={() => onTimeChange(Math.max(0, currentTime - 100))}
          className="px-2 py-1 text-xs bg-slate-700 hover:bg-slate-600 rounded"
        >
          -100ms
        </button>
        <button
          onClick={() => onTimeChange(Math.max(0, currentTime - 10))}
          className="px-2 py-1 text-xs bg-slate-700 hover:bg-slate-600 rounded"
        >
          -10ms
        </button>
        <button
          onClick={() => onTimeChange(0)}
          className="px-3 py-1 text-xs bg-slate-700 hover:bg-slate-600 rounded"
        >
          Reset
        </button>
        <button
          onClick={() => onTimeChange(Math.min(duration, currentTime + 10))}
          className="px-2 py-1 text-xs bg-slate-700 hover:bg-slate-600 rounded"
        >
          +10ms
        </button>
        <button
          onClick={() => onTimeChange(Math.min(duration, currentTime + 100))}
          className="px-2 py-1 text-xs bg-slate-700 hover:bg-slate-600 rounded"
        >
          +100ms
        </button>
      </div>
    </div>
  )
}
