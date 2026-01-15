"use client"

import { useState, useEffect, useCallback, useRef } from "react"
import type { ScannedElement, HTMLElementConfig } from "../animation-editor"

interface HTMLElementOverlayProps {
  elements: ScannedElement[]
  configuredElements: HTMLElementConfig[]
  onElementSelect: (element: ScannedElement) => void
  onElementHover: (element: ScannedElement | null) => void
  enabled: boolean
}

interface OverlayRect {
  top: number
  left: number
  width: number
  height: number
  element: ScannedElement
  isConfigured: boolean
}

export function HTMLElementOverlay({
  elements,
  configuredElements,
  onElementSelect,
  onElementHover,
  enabled
}: HTMLElementOverlayProps) {
  const [hoveredElement, setHoveredElement] = useState<ScannedElement | null>(null)
  const [overlayRects, setOverlayRects] = useState<OverlayRect[]>([])
  const containerRef = useRef<HTMLDivElement>(null)

  // Check if an element is already configured
  const isConfigured = useCallback((selector: string) => {
    return configuredElements.some(config => config.selector === selector)
  }, [configuredElements])

  // Update overlay rectangles when elements change
  useEffect(() => {
    if (!enabled) {
      setOverlayRects([])
      return
    }

    const updateRects = () => {
      const rects: OverlayRect[] = elements.map(el => {
        const rect = el.element.getBoundingClientRect()
        return {
          top: rect.top + window.scrollY,
          left: rect.left + window.scrollX,
          width: rect.width,
          height: rect.height,
          element: el,
          isConfigured: isConfigured(el.selector)
        }
      })
      setOverlayRects(rects)
    }

    updateRects()

    // Update on scroll/resize
    window.addEventListener('scroll', updateRects, { passive: true })
    window.addEventListener('resize', updateRects, { passive: true })

    return () => {
      window.removeEventListener('scroll', updateRects)
      window.removeEventListener('resize', updateRects)
    }
  }, [elements, enabled, isConfigured])

  // Handle mouse move to find hovered element
  const handleMouseMove = useCallback((e: MouseEvent) => {
    if (!enabled) return

    const mouseX = e.clientX
    const mouseY = e.clientY

    // Find element under cursor (from most specific to least)
    let found: ScannedElement | null = null
    let smallestArea = Infinity

    for (const rect of overlayRects) {
      const viewportTop = rect.top - window.scrollY
      const viewportLeft = rect.left - window.scrollX

      if (
        mouseX >= viewportLeft &&
        mouseX <= viewportLeft + rect.width &&
        mouseY >= viewportTop &&
        mouseY <= viewportTop + rect.height
      ) {
        const area = rect.width * rect.height
        // Prefer smaller (more specific) elements
        if (area < smallestArea) {
          smallestArea = area
          found = rect.element
        }
      }
    }

    if (found !== hoveredElement) {
      setHoveredElement(found)
      onElementHover(found)
    }
  }, [enabled, overlayRects, hoveredElement, onElementHover])

  // Handle click to select element
  const handleClick = useCallback((e: MouseEvent) => {
    if (!enabled || !hoveredElement) return

    e.preventDefault()
    e.stopPropagation()
    onElementSelect(hoveredElement)
  }, [enabled, hoveredElement, onElementSelect])

  // Attach event listeners
  useEffect(() => {
    if (!enabled) return

    document.addEventListener('mousemove', handleMouseMove, { passive: true })
    document.addEventListener('click', handleClick, { capture: true })

    return () => {
      document.removeEventListener('mousemove', handleMouseMove)
      document.removeEventListener('click', handleClick, { capture: true })
    }
  }, [enabled, handleMouseMove, handleClick])

  if (!enabled) return null

  return (
    <div
      ref={containerRef}
      className="simotion-overlay fixed inset-0 pointer-events-none z-[9998]"
      style={{ isolation: 'isolate' }}
    >
      {/* Highlight for hovered element */}
      {hoveredElement && (
        <div
          className="absolute border-2 border-orange-500 bg-orange-500/10 transition-all duration-75 pointer-events-none"
          style={{
            top: hoveredElement.boundingRect.top + window.scrollY,
            left: hoveredElement.boundingRect.left + window.scrollX,
            width: hoveredElement.boundingRect.width,
            height: hoveredElement.boundingRect.height,
          }}
        >
          {/* Element info tooltip */}
          <div
            className="absolute -top-8 left-0 bg-zinc-900 text-white text-xs px-2 py-1 rounded shadow-lg whitespace-nowrap"
            style={{ transform: 'translateY(-4px)' }}
          >
            <span className="text-orange-400">{hoveredElement.tagName}</span>
            {hoveredElement.id && (
              <span className="text-blue-400">#{hoveredElement.id}</span>
            )}
            {hoveredElement.classes.length > 0 && (
              <span className="text-green-400 ml-1">
                .{hoveredElement.classes.slice(0, 2).join('.')}
                {hoveredElement.classes.length > 2 && '...'}
              </span>
            )}
            {isConfigured(hoveredElement.selector) && (
              <span className="ml-2 bg-orange-500 text-white px-1.5 py-0.5 rounded text-[10px]">
                Configured
              </span>
            )}
          </div>
        </div>
      )}

      {/* Subtle indicators for configured elements */}
      {overlayRects
        .filter(rect => rect.isConfigured)
        .map((rect, i) => (
          <div
            key={`configured-${i}`}
            className="absolute border border-purple-500/50 bg-purple-500/5 pointer-events-none"
            style={{
              top: rect.top,
              left: rect.left,
              width: rect.width,
              height: rect.height,
            }}
          >
            <div className="absolute -top-1 -right-1 w-2 h-2 bg-purple-500 rounded-full" />
          </div>
        ))}
    </div>
  )
}

export default HTMLElementOverlay
