"use client"

import { useState, useEffect, useCallback, useRef, useMemo } from "react"
import type { ScannedElement, HTMLElementConfig } from "../animation-editor"

interface HTMLElementOverlayProps {
  elements: ScannedElement[]
  configuredElements: HTMLElementConfig[]
  onElementSelect: (element: ScannedElement) => void
  onElementHover: (element: ScannedElement | null) => void
  onMultipleElementsSelect?: (elements: ScannedElement[]) => void
  enabled: boolean
  selectedElement: ScannedElement | null
  selectedGroupElements?: ScannedElement[] // Group selection for visual feedback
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
  onMultipleElementsSelect,
  enabled,
  selectedElement,
  selectedGroupElements = [],
  iframeRef,
  iframeFrontRef
}: HTMLElementOverlayProps) {
  const [hoveredElement, setHoveredElement] = useState<ScannedElement | null>(null)
  const [overlayRects, setOverlayRects] = useState<OverlayRect[]>([])
  const containerRef = useRef<HTMLDivElement>(null)

  // Box selection state
  const [isBoxSelecting, setIsBoxSelecting] = useState(false)
  const [boxStart, setBoxStart] = useState<{ x: number; y: number } | null>(null)
  const [boxEnd, setBoxEnd] = useState<{ x: number; y: number } | null>(null)
  const [selectedElements, setSelectedElements] = useState<ScannedElement[]>([])

  // Dual overlay modes: scan mode for hovering, selection mode for selected element
  // Keep scan mode active even when an element is selected to allow scanning other elements
  const scanModeEnabled = enabled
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

  // Handle mousedown to start box selection
  const handleMouseDown = useCallback((e: MouseEvent) => {
    if (!enabled) return

    // Check if clicking on editor panel or menu
    const elementUnderMouse = document.elementFromPoint(e.clientX, e.clientY)
    if (elementUnderMouse?.closest('.simotion-editor') ||
        elementUnderMouse?.closest('.simotion-menu')) {
      return
    }

    // Only left click for box selection
    if (e.button !== 0) return

    // Start box selection
    setIsBoxSelecting(true)
    setBoxStart({ x: e.clientX, y: e.clientY })
    setBoxEnd({ x: e.clientX, y: e.clientY })
    setSelectedElements([])

    e.preventDefault()
    e.stopPropagation()
  }, [enabled])

  // Handle mousemove during box selection
  const handleBoxDrag = useCallback((e: MouseEvent) => {
    if (!isBoxSelecting || !boxStart) return

    setBoxEnd({ x: e.clientX, y: e.clientY })
  }, [isBoxSelecting, boxStart])

  // Handle mouseup to finalize box selection
  const handleMouseUp = useCallback((e: MouseEvent) => {
    if (!isBoxSelecting || !boxStart || !boxEnd) return

    // Calculate selection box bounds
    const minX = Math.min(boxStart.x, boxEnd.x)
    const maxX = Math.max(boxStart.x, boxEnd.x)
    const minY = Math.min(boxStart.y, boxEnd.y)
    const maxY = Math.max(boxStart.y, boxEnd.y)

    // Check if it's just a click (not a drag)
    const isDrag = Math.abs(boxEnd.x - boxStart.x) > 5 || Math.abs(boxEnd.y - boxStart.y) > 5

    if (!isDrag && hoveredElement) {
      // Single click - select hovered element
      onElementSelect(hoveredElement)
    } else if (isDrag) {
      // Box selection - find all elements within box
      const allElementsInBox = overlayRects.filter(rect => {
        const rectMinX = rect.left
        const rectMaxX = rect.left + rect.width
        const rectMinY = rect.top
        const rectMaxY = rect.top + rect.height

        // Check if rectangle intersects with selection box
        return rectMaxX >= minX && rectMinX <= maxX &&
               rectMaxY >= minY && rectMinY <= maxY
      }).map(rect => rect.element)

      // Filter out parent containers - keep only leaf elements (elements that don't contain other selected elements)
      const elementsInBox = allElementsInBox.filter(el => {
        // Check if this element contains any other selected element
        const containsOther = allElementsInBox.some(other =>
          other !== el && el.element.contains(other.element)
        )
        return !containsOther
      })

      // Sort by area (smallest first) to prefer specific elements
      elementsInBox.sort((a, b) => {
        const areaA = a.element.getBoundingClientRect().width * a.element.getBoundingClientRect().height
        const areaB = b.element.getBoundingClientRect().width * b.element.getBoundingClientRect().height
        return areaA - areaB
      })

      setSelectedElements(elementsInBox)

      // Notify parent about multiple selection
      if (elementsInBox.length > 0 && onMultipleElementsSelect) {
        onMultipleElementsSelect(elementsInBox)
      }

      // Log selected elements
      console.log('[BoxSelection] Selected', elementsInBox.length, 'leaf elements (filtered parents)')
    }

    // Reset box selection state
    setIsBoxSelecting(false)
    setBoxStart(null)
    setBoxEnd(null)

    e.preventDefault()
    e.stopPropagation()
  }, [isBoxSelecting, boxStart, boxEnd, hoveredElement, overlayRects, onElementSelect, onMultipleElementsSelect])

  // Attach event listeners only in scan mode
  useEffect(() => {
    if (!scanModeEnabled) return

    document.addEventListener('mousemove', handleMouseMove, { passive: true })
    document.addEventListener('mousedown', handleMouseDown, { capture: true })
    document.addEventListener('mousemove', handleBoxDrag, { capture: true })
    document.addEventListener('mouseup', handleMouseUp, { capture: true })

    return () => {
      document.removeEventListener('mousemove', handleMouseMove)
      document.removeEventListener('mousedown', handleMouseDown, { capture: true })
      document.removeEventListener('mousemove', handleBoxDrag, { capture: true })
      document.removeEventListener('mouseup', handleMouseUp, { capture: true })
    }
  }, [scanModeEnabled, handleMouseMove, handleMouseDown, handleBoxDrag, handleMouseUp])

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
              className="absolute -top-8 left-0 backdrop-blur-md bg-white/[0.08] border border-white/20 text-xs px-2 py-1 rounded shadow-lg whitespace-nowrap"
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

        {/* SELECTION MODE: White overlay for selected element */}
        {selectionModeEnabled && selectedElement && (
          <div
            className="absolute border-2 border-white/30 bg-white/[0.10] pointer-events-none"
            style={{
              top: selectedElement.element.getBoundingClientRect().top + iframeOffset.y,
              left: selectedElement.element.getBoundingClientRect().left + iframeOffset.x,
              width: selectedElement.element.getBoundingClientRect().width,
              height: selectedElement.element.getBoundingClientRect().height,
            }}
          >
            {/* Tooltip for selected element */}
            <div
              className="absolute -top-8 left-0 backdrop-blur-md bg-white/[0.08] border border-white/30 text-xs px-2 py-1 rounded shadow-lg whitespace-nowrap"
              style={{ transform: 'translateY(-4px)' }}
            >
              <span className="text-white font-semibold">SELECTED: {selectedElement.tagName}</span>
              {selectedElement.id && (
                <span className="text-white/70 ml-1">#{selectedElement.id}</span>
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

        {/* Box selection rectangle */}
        {isBoxSelecting && boxStart && boxEnd && (
          <div
            className="absolute border-2 border-blue-500 bg-blue-500/10 pointer-events-none"
            style={{
              top: Math.min(boxStart.y, boxEnd.y),
              left: Math.min(boxStart.x, boxEnd.x),
              width: Math.abs(boxEnd.x - boxStart.x),
              height: Math.abs(boxEnd.y - boxStart.y),
            }}
          />
        )}

        {/* Highlight selected elements (from box selection - temporary) */}
        {selectedElements.length > 0 && selectedElements.map((element, i) => {
          const rect = element.element.getBoundingClientRect()
          return (
            <div
              key={`selected-${i}`}
              className="absolute border-2 border-green-500 bg-green-500/20 pointer-events-none"
              style={{
                top: rect.top + iframeOffset.y,
                left: rect.left + iframeOffset.x,
                width: rect.width,
                height: rect.height,
              }}
            >
              <div className="absolute -top-6 left-0 bg-green-500 text-white text-xs px-2 py-1 rounded">
                {i + 1}/{selectedElements.length}
              </div>
            </div>
          )
        })}

        {/* Group selection overlay (persistent after box selection) */}
        {selectedGroupElements.length > 1 && selectedGroupElements.slice(1).map((element, i) => {
          const rect = element.element.getBoundingClientRect()
          return (
            <div
              key={`group-${i}`}
              className="absolute border-2 border-orange-500 bg-orange-500/15 pointer-events-none"
              style={{
                top: rect.top + iframeOffset.y,
                left: rect.left + iframeOffset.x,
                width: rect.width,
                height: rect.height,
              }}
            >
              <div className="absolute -top-5 left-0 bg-orange-500 text-white text-[10px] px-1.5 py-0.5 rounded">
                +{i + 2}
              </div>
            </div>
          )
        })}

        {/* Group count badge on main selected element */}
        {selectedGroupElements.length > 1 && selectedElement && (
          <div
            className="absolute bg-orange-500 text-white text-xs px-2 py-1 rounded-full font-bold pointer-events-none"
            style={{
              top: selectedElement.element.getBoundingClientRect().top + iframeOffset.y - 30,
              left: selectedElement.element.getBoundingClientRect().left + iframeOffset.x + selectedElement.element.getBoundingClientRect().width - 40,
            }}
          >
            {selectedGroupElements.length} éléments
          </div>
        )}
      </div>
    </>
  )
}

export default HTMLElementOverlay
