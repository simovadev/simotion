"use client"

import { useState, useEffect, useCallback, useRef, useMemo } from "react"
import type { ScannedElement, HTMLElementConfig } from "../animation-editor"

interface HTMLElementOverlayProps {
  elements: ScannedElement[]
  configuredElements: HTMLElementConfig[]
  onElementSelect: (element: ScannedElement) => void
  onElementHover: (element: ScannedElement | null) => void
  enabled: boolean
  selectedElement: ScannedElement | null
  iframeRef?: React.RefObject<HTMLIFrameElement | null>
  iframeFrontRef?: React.RefObject<HTMLIFrameElement | null>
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
  enabled,
  selectedElement,
  iframeRef,
  iframeFrontRef
}: HTMLElementOverlayProps) {
  const [hoveredElement, setHoveredElement] = useState<ScannedElement | null>(null)
  const [overlayRects, setOverlayRects] = useState<OverlayRect[]>([])
  const containerRef = useRef<HTMLDivElement>(null)

  // Dual overlay modes: scan mode for hovering, selection mode for selected element
  const scanModeEnabled = enabled && !selectedElement
  const selectionModeEnabled = enabled && selectedElement !== null

  // Calculate iframe offset once and reuse
  const iframeOffset = useMemo(() => {
    if (!iframeRef?.current) return { x: 0, y: 0 }
    const rect = iframeRef.current.getBoundingClientRect()
    return { x: rect.left, y: rect.top }
  }, [iframeRef])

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
          top: rect.top + iframeOffset.y,
          left: rect.left + iframeOffset.x,
          width: rect.width,
          height: rect.height,
          element: el,
          isConfigured: isConfigured(el.selector)
        }
      })
      setOverlayRects(rects)
    }

    updateRects()

    // Listen to iframe scroll instead of window scroll
    const iframeWindow = iframeRef?.current?.contentWindow

    if (iframeWindow) {
      iframeWindow.addEventListener('scroll', updateRects, { passive: true })
    }
    window.addEventListener('resize', updateRects, { passive: true })

    return () => {
      if (iframeWindow) {
        iframeWindow.removeEventListener('scroll', updateRects)
      }
      window.removeEventListener('resize', updateRects)
    }
  }, [elements, enabled, isConfigured, iframeOffset, iframeRef])

  // Handle mouse move to find hovered element
  const handleMouseMove = useCallback((e: MouseEvent) => {
    if (!enabled) return

    const mouseX = e.clientX
    const mouseY = e.clientY

    // Get element at mouse position (overlay is pointer-events: none)
    const elementUnderMouse = document.elementFromPoint(mouseX, mouseY)

    // Check if mouse is over editor panel
    if (elementUnderMouse?.closest('.simotion-editor')) {
      if (hoveredElement) {
        setHoveredElement(null)
        onElementHover(null)
      }
      return
    }

    // Check if mouse is over menu
    if (elementUnderMouse?.closest('.simotion-menu')) {
      if (hoveredElement) {
        setHoveredElement(null)
        onElementHover(null)
      }
      return
    }

    // Use bounding rectangles to detect hover (works even with visibility:hidden)
    // Find all elements under mouse position
    const matches: ScannedElement[] = []
    for (const rect of overlayRects) {
      if (
        mouseX >= rect.left &&
        mouseX <= rect.left + rect.width &&
        mouseY >= rect.top &&
        mouseY <= rect.top + rect.height
      ) {
        matches.push(rect.element)
      }
    }

    // Among matches, prefer the smallest (most specific) element
    let found: ScannedElement | null = null
    if (matches.length > 0) {
      let smallestArea = Infinity
      for (const match of matches) {
        const rect = match.element.getBoundingClientRect()
        const area = rect.width * rect.height
        if (area < smallestArea) {
          smallestArea = area
          found = match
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

    // Check if clicking on editor panel or menu
    const elementUnderMouse = document.elementFromPoint(e.clientX, e.clientY)

    if (elementUnderMouse?.closest('.simotion-editor') ||
        elementUnderMouse?.closest('.simotion-menu')) {
      return  // Don't select if clicking on UI
    }

    e.preventDefault()
    e.stopPropagation()
    onElementSelect(hoveredElement)
  }, [enabled, hoveredElement, onElementSelect])

  // Attach event listeners only in scan mode
  useEffect(() => {
    if (!scanModeEnabled) return

    document.addEventListener('mousemove', handleMouseMove, { passive: true })
    document.addEventListener('click', handleClick, { capture: true })

    return () => {
      document.removeEventListener('mousemove', handleMouseMove)
      document.removeEventListener('click', handleClick, { capture: true })
    }
  }, [scanModeEnabled, handleMouseMove, handleClick])

  if (!enabled) return null

  return (
    <>
      {/* Transparent overlay to capture mouse events - only in scan mode */}
      {scanModeEnabled && (
        <div
          className="fixed inset-0 z-[9997] cursor-crosshair"
          style={{
            backgroundColor: 'transparent',
            pointerEvents: 'none'
          }}
        />
      )}

      {/* Visual overlays */}
      <div
        ref={containerRef}
        className="simotion-overlay fixed inset-0 pointer-events-none z-[9998]"
        style={{ isolation: 'isolate' }}
      >
        {/* SCAN MODE: Violet overlay for hovered element */}
        {scanModeEnabled && hoveredElement && (
          <div
            className="absolute border-2 border-purple-500 bg-purple-500/10 transition-all duration-75 pointer-events-none"
            style={{
              top: hoveredElement.element.getBoundingClientRect().top + iframeOffset.y,
              left: hoveredElement.element.getBoundingClientRect().left + iframeOffset.x,
              width: hoveredElement.element.getBoundingClientRect().width,
              height: hoveredElement.element.getBoundingClientRect().height,
            }}
          >
            {/* Element info tooltip */}
            <div
              className="absolute -top-8 left-0 bg-card border border-border text-xs px-2 py-1 rounded shadow-lg whitespace-nowrap"
              style={{ transform: 'translateY(-4px)' }}
            >
              <span className="text-purple-600 font-semibold">{hoveredElement.tagName}</span>
              {hoveredElement.id && (
                <span className="text-blue-600 ml-1">#{hoveredElement.id}</span>
              )}
              {hoveredElement.classes.length > 0 && (
                <span className="text-green-600 ml-1">
                  .{hoveredElement.classes.slice(0, 2).join('.')}
                  {hoveredElement.classes.length > 2 && '...'}
                </span>
              )}
              {isConfigured(hoveredElement.selector) && (
                <span className="ml-2 bg-purple-500 text-white px-1.5 py-0.5 rounded text-[10px]">
                  Configured
                </span>
              )}
            </div>
          </div>
        )}

        {/* SELECTION MODE: Orange overlay for selected element */}
        {selectionModeEnabled && selectedElement && (
          <div
            className="absolute border-2 border-orange-500 bg-orange-500/20 pointer-events-none"
            style={{
              top: selectedElement.element.getBoundingClientRect().top + iframeOffset.y,
              left: selectedElement.element.getBoundingClientRect().left + iframeOffset.x,
              width: selectedElement.element.getBoundingClientRect().width,
              height: selectedElement.element.getBoundingClientRect().height,
            }}
          >
            {/* Tooltip for selected element */}
            <div
              className="absolute -top-8 left-0 bg-card border border-orange-500 text-xs px-2 py-1 rounded shadow-lg whitespace-nowrap"
              style={{ transform: 'translateY(-4px)' }}
            >
              <span className="text-orange-600 font-semibold">SELECTED: {selectedElement.tagName}</span>
              {selectedElement.id && (
                <span className="text-orange-500 ml-1">#{selectedElement.id}</span>
              )}
            </div>
          </div>
        )}

        {/* Subtle indicators for configured elements (always visible) */}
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
    </>
  )
}

export default HTMLElementOverlay
