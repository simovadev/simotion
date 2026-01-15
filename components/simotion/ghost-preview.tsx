"use client"

import { useMemo } from "react"
import type { HTMLElementConfig, HTMLElementKeyframe } from "../animation-editor"
import { reconnectElement } from "./dom-scanner"
import { interpolateKeyframes, type InterpolatedStyles } from "./html-element-renderer"

interface GhostPreviewProps {
  element: HTMLElementConfig
  currentScrollPosition: number
  enabled: boolean
}

/**
 * Renders ghost previews showing previous and next keyframe states
 * This helps visualize the animation transition
 */
export function GhostPreview({
  element,
  currentScrollPosition,
  enabled
}: GhostPreviewProps) {
  // Find previous and next keyframes relative to current position
  const { prevKeyframe, nextKeyframe, boundingRect } = useMemo(() => {
    if (!enabled || element.keyframes.length < 2) {
      return { prevKeyframe: null, nextKeyframe: null, boundingRect: null }
    }

    const sorted = [...element.keyframes].sort((a, b) => a.scrollPosition - b.scrollPosition)

    let prev: HTMLElementKeyframe | null = null
    let next: HTMLElementKeyframe | null = null

    for (let i = 0; i < sorted.length; i++) {
      if (sorted[i].scrollPosition <= currentScrollPosition) {
        prev = sorted[i]
      }
      if (sorted[i].scrollPosition > currentScrollPosition && !next) {
        next = sorted[i]
      }
    }

    // Don't show ghost if we're at exact keyframe position
    if (prev && Math.abs(prev.scrollPosition - currentScrollPosition) < 0.01) {
      prev = null
    }
    if (next && Math.abs(next.scrollPosition - currentScrollPosition) < 0.01) {
      next = null
    }

    // Get element bounding rect for positioning
    const domElement = reconnectElement(element.selector)
    const rect = domElement?.getBoundingClientRect() || null

    return { prevKeyframe: prev, nextKeyframe: next, boundingRect: rect }
  }, [element, currentScrollPosition, enabled])

  if (!enabled || !boundingRect || (!prevKeyframe && !nextKeyframe)) {
    return null
  }

  const renderGhost = (
    keyframe: HTMLElementKeyframe,
    isPrev: boolean
  ) => {
    const transforms: string[] = []

    if (keyframe.positionX !== 0 || keyframe.positionY !== 0) {
      transforms.push(`translate(${keyframe.positionX}%, ${keyframe.positionY}%)`)
    }
    if (keyframe.scale !== 1) {
      transforms.push(`scale(${keyframe.scale})`)
    }
    if (keyframe.rotation2D !== 0) {
      transforms.push(`rotate(${keyframe.rotation2D}deg)`)
    }

    return (
      <div
        key={`ghost-${isPrev ? 'prev' : 'next'}`}
        className="absolute pointer-events-none"
        style={{
          top: boundingRect.top,
          left: boundingRect.left,
          width: keyframe.width === 'auto' ? boundingRect.width : keyframe.width,
          height: keyframe.height === 'auto' ? boundingRect.height : keyframe.height,
          transform: transforms.join(' '),
          transformOrigin: keyframe.transformOrigin,
          opacity: 0.3,
          border: `2px dashed ${isPrev ? '#3b82f6' : '#22c55e'}`,
          backgroundColor: isPrev ? 'rgba(59, 130, 246, 0.1)' : 'rgba(34, 197, 94, 0.1)',
          borderRadius: '4px',
          zIndex: 9997,
        }}
      >
        {/* Label */}
        <div
          className="absolute -top-6 left-0 text-[10px] px-1.5 py-0.5 rounded whitespace-nowrap"
          style={{
            backgroundColor: isPrev ? '#3b82f6' : '#22c55e',
            color: 'white'
          }}
        >
          {isPrev ? 'Previous' : 'Next'} @ {(keyframe.scrollPosition * 100).toFixed(0)}%
        </div>
      </div>
    )
  }

  return (
    <div className="fixed inset-0 pointer-events-none z-[9997]">
      {prevKeyframe && renderGhost(prevKeyframe, true)}
      {nextKeyframe && renderGhost(nextKeyframe, false)}
    </div>
  )
}

export default GhostPreview
