"use client"

import { useState, useEffect } from "react"
import { Animation, Keyframe, KeyframeValues } from "@/lib/types/animation-v2"
import { Timeline } from "./timeline"
import { KeyframeTrack } from "./keyframe-track"
import { PropertyEditor } from "./property-editor"
import { EasingVisualizer } from "./easing-visualizer"
import { Button } from "@/components/ui/button"

interface KeyframeEditorProps {
  animation: Animation
  onChange: (animation: Animation) => void
  onClose?: () => void
  availableProperties?: string[]
}

export function KeyframeEditor({
  animation,
  onChange,
  onClose,
  availableProperties = [
    "position",
    "rotation",
    "scale",
    "opacity",
    "color",
    "backgroundColor",
    "lookAt",
    "fov",
    "intensity"
  ]
}: KeyframeEditorProps) {
  const [currentTime, setCurrentTime] = useState(0)
  const [selectedKeyframeIndex, setSelectedKeyframeIndex] = useState<number | null>(null)
  const [selectedProperty, setSelectedProperty] = useState<string>(availableProperties[0])
  const [isPlaying, setIsPlaying] = useState(false)

  const duration = 5000 // Default 5 second animation

  // Playback
  useEffect(() => {
    if (!isPlaying) return

    const startTime = performance.now() - currentTime
    let rafId: number

    const animate = () => {
      const elapsed = performance.now() - startTime

      if (elapsed >= duration) {
        setCurrentTime(duration)
        setIsPlaying(false)
        return
      }

      setCurrentTime(elapsed)
      rafId = requestAnimationFrame(animate)
    }

    rafId = requestAnimationFrame(animate)
    return () => cancelAnimationFrame(rafId)
  }, [isPlaying, duration])

  const handleKeyframeAdd = (progress: number) => {
    // Get default values from previous keyframe if exists
    const previousKeyframe = animation.keyframes.find((kf) => kf.progress < progress)
    const defaultValues = previousKeyframe?.values || {}

    const newKeyframe: Keyframe = {
      progress,
      values: { ...defaultValues }
    }

    const newKeyframes = [...animation.keyframes, newKeyframe].sort(
      (a, b) => a.progress - b.progress
    )

    onChange({
      ...animation,
      keyframes: newKeyframes
    })

    // Select the new keyframe
    const newIndex = newKeyframes.findIndex((kf) => kf.progress === progress)
    setSelectedKeyframeIndex(newIndex)
  }

  const handleKeyframeMove = (index: number, newProgress: number) => {
    const newKeyframes = [...animation.keyframes]
    newKeyframes[index] = {
      ...newKeyframes[index],
      progress: newProgress
    }

    onChange({
      ...animation,
      keyframes: newKeyframes.sort((a, b) => a.progress - b.progress)
    })

    // Update selected index after sort
    const movedKeyframe = newKeyframes[index]
    const newIndex = newKeyframes.findIndex((kf) => kf.progress === movedKeyframe.progress)
    setSelectedKeyframeIndex(newIndex)
  }

  const handleKeyframeDelete = (index: number) => {
    const newKeyframes = animation.keyframes.filter((_, i) => i !== index)

    onChange({
      ...animation,
      keyframes: newKeyframes
    })

    setSelectedKeyframeIndex(null)
  }

  const handleKeyframeUpdate = (values: KeyframeValues) => {
    if (selectedKeyframeIndex === null) return

    const newKeyframes = [...animation.keyframes]
    newKeyframes[selectedKeyframeIndex] = {
      ...newKeyframes[selectedKeyframeIndex],
      values
    }

    onChange({
      ...animation,
      keyframes: newKeyframes
    })
  }

  const handleEasingChange = (easing: string) => {
    onChange({
      ...animation,
      easing
    })
  }

  const handlePlayPause = () => {
    if (isPlaying) {
      setIsPlaying(false)
    } else {
      if (currentTime >= duration) {
        setCurrentTime(0)
      }
      setIsPlaying(true)
    }
  }

  const handleStop = () => {
    setIsPlaying(false)
    setCurrentTime(0)
  }

  // Get properties that have keyframes
  const propertiesWithKeyframes = availableProperties.filter((prop) =>
    animation.keyframes.some((kf) => (kf.values as any)[prop] !== undefined)
  )

  const currentProgress = currentTime / duration
  const selectedKeyframe =
    selectedKeyframeIndex !== null ? animation.keyframes[selectedKeyframeIndex] : null

  return (
    <div className="h-full flex flex-col bg-slate-900 text-white">
      {/* Header */}
      <div className="flex items-center justify-between p-4 border-b border-slate-700">
        <div>
          <h2 className="text-xl font-bold">{animation.name}</h2>
          <p className="text-sm text-gray-400">
            {animation.keyframes.length} keyframes • {animation.easing}
          </p>
        </div>
        <div className="flex gap-2">
          <Button
            size="sm"
            variant="outline"
            onClick={handleStop}
            disabled={!isPlaying && currentTime === 0}
          >
            Stop
          </Button>
          <Button
            size="sm"
            onClick={handlePlayPause}
          >
            {isPlaying ? "Pause" : "Play"}
          </Button>
          {onClose && (
            <Button
              size="sm"
              variant="outline"
              onClick={onClose}
            >
              Close
            </Button>
          )}
        </div>
      </div>

      <div className="flex-1 flex overflow-hidden">
        {/* Left Panel - Timeline & Tracks */}
        <div className="flex-1 flex flex-col overflow-hidden border-r border-slate-700">
          {/* Timeline */}
          <div className="p-4 border-b border-slate-700 bg-slate-900/50">
            <Timeline
              duration={duration}
              currentTime={currentTime}
              onTimeChange={setCurrentTime}
            />
          </div>

          {/* Keyframe Tracks */}
          <div className="flex-1 overflow-y-auto p-4 space-y-4">
            <div className="mb-2 flex justify-between items-center">
              <h3 className="text-lg font-semibold">Keyframe Tracks</h3>
              <span className="text-sm text-gray-400">
                {propertiesWithKeyframes.length} properties animated
              </span>
            </div>

            {availableProperties.map((property) => {
              const propertyKeyframes = animation.keyframes.filter(
                (kf) => (kf.values as any)[property] !== undefined
              )

              if (propertyKeyframes.length === 0 && property !== selectedProperty) {
                return null
              }

              return (
                <KeyframeTrack
                  key={property}
                  keyframes={animation.keyframes}
                  duration={duration}
                  selectedKeyframeIndex={selectedKeyframeIndex}
                  onKeyframeSelect={setSelectedKeyframeIndex}
                  onKeyframeMove={handleKeyframeMove}
                  onKeyframeDelete={handleKeyframeDelete}
                  onKeyframeAdd={handleKeyframeAdd}
                  propertyName={property}
                />
              )
            })}

            {/* Add track button */}
            <details className="bg-slate-800/50 rounded-lg border border-slate-700">
              <summary className="px-4 py-2 cursor-pointer text-sm text-gray-400 hover:text-gray-300">
                Add Property Track
              </summary>
              <div className="p-4 pt-2 flex flex-wrap gap-2">
                {availableProperties
                  .filter((prop) => !propertiesWithKeyframes.includes(prop))
                  .map((prop) => (
                    <button
                      key={prop}
                      onClick={() => setSelectedProperty(prop)}
                      className="px-3 py-1 bg-slate-700 hover:bg-slate-600 rounded text-sm"
                    >
                      {prop}
                    </button>
                  ))}
              </div>
            </details>
          </div>
        </div>

        {/* Right Panel - Property Editor & Easing */}
        <div className="w-96 flex flex-col overflow-hidden">
          {/* Property Editor */}
          <div className="flex-1 overflow-y-auto p-4 border-b border-slate-700">
            <h3 className="text-lg font-semibold mb-4">Property Editor</h3>
            <PropertyEditor
              keyframe={selectedKeyframe}
              onUpdate={handleKeyframeUpdate}
              availableProperties={availableProperties}
            />
          </div>

          {/* Easing Visualizer */}
          <div className="p-4 bg-slate-900/50">
            <h3 className="text-lg font-semibold mb-4">Animation Easing</h3>
            <EasingVisualizer
              easing={animation.easing}
              onChange={handleEasingChange}
            />
          </div>
        </div>
      </div>

      {/* Footer Stats */}
      <div className="flex items-center justify-between p-3 border-t border-slate-700 bg-slate-900/50 text-xs">
        <div className="flex gap-6">
          <div>
            <span className="text-gray-400">Keyframes:</span>{" "}
            <span className="font-mono">{animation.keyframes.length}</span>
          </div>
          <div>
            <span className="text-gray-400">Duration:</span>{" "}
            <span className="font-mono">{duration}ms</span>
          </div>
          <div>
            <span className="text-gray-400">Progress:</span>{" "}
            <span className="font-mono">{(currentProgress * 100).toFixed(1)}%</span>
          </div>
        </div>
        <div className="text-gray-500">
          Tip: Click track to add • Drag to move • Double-click to delete
        </div>
      </div>
    </div>
  )
}

export * from "./timeline"
export * from "./keyframe-track"
export * from "./property-editor"
export * from "./easing-visualizer"
