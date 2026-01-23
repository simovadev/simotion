"use client"

import { useEffect, useState, useRef, useCallback } from "react"
import { RotateCw, Move } from "lucide-react"
import type { ScannedElement, HTMLElementKeyframe, HTMLElementConfig } from "../animation-editor"

interface HTMLElementGizmoProps {
  element: ScannedElement | null
  iframeRef: React.RefObject<HTMLIFrameElement | null>
  selectedKeyframe: HTMLElementKeyframe | null
  elementConfig: HTMLElementConfig | null
  onTranslate: (deltaX: number, deltaY: number) => void
  onRotate: (deltaAngle: number) => void
  onDragStart?: () => void
  onDragEnd?: () => void
  enabled: boolean
}

type GizmoMode = 'translate' | 'rotate'

export function HTMLElementGizmo({
  element,
  iframeRef,
  selectedKeyframe,
  elementConfig,
  onTranslate,
  onRotate,
  onDragStart,
  onDragEnd,
  enabled,
}: HTMLElementGizmoProps) {
  const [mode, setMode] = useState<GizmoMode>('translate')
  const [isDragging, setIsDragging] = useState(false)
  const [startPos, setStartPos] = useState({ x: 0, y: 0 })
  const [currentPos, setCurrentPos] = useState({ x: 0, y: 0 })
  const [lastAngle, setLastAngle] = useState(0)
  const gizmoRef = useRef<HTMLDivElement>(null)

  // Calculate element position based on selected keyframe (NOT interpolated DOM position)
  const getElementRect = useCallback(() => {
    if (!element || !iframeRef.current || !selectedKeyframe || !elementConfig) return null

    const iframeDoc = iframeRef.current.contentDocument
    if (!iframeDoc) return null

    const targetElement = iframeDoc.querySelector(element.selector)
    if (!targetElement) return null

    // Get current DOM position (with interpolated transform)
    const currentRect = targetElement.getBoundingClientRect()
    const iframeRect = iframeRef.current.getBoundingClientRect()

    // Get viewport dimensions for vw/vh conversion
    const viewportWidth = iframeRef.current.clientWidth
    const viewportHeight = iframeRef.current.clientHeight

    // Get the CURRENT transform applied by HTMLElementRenderer (interpolated)
    const computedStyle = iframeDoc.defaultView!.getComputedStyle(targetElement)
    const transform = computedStyle.transform

    // Extract current translate values from transform matrix
    let currentTranslateX = 0
    let currentTranslateY = 0

    if (transform && transform !== 'none') {
      const matrixMatch = transform.match(/matrix\(([^)]+)\)/)
      if (matrixMatch) {
        const values = matrixMatch[1].split(',').map(v => parseFloat(v.trim()))
        currentTranslateX = values[4] || 0
        currentTranslateY = values[5] || 0
      }
    }

    // Calculate base position (remove current transform)
    const baseLeft = currentRect.left - currentTranslateX
    const baseTop = currentRect.top - currentTranslateY

    // Convert keyframe position from vw/vh to pixels
    const keyframeOffsetX = (selectedKeyframe.positionX / 100) * viewportWidth
    const keyframeOffsetY = (selectedKeyframe.positionY / 100) * viewportHeight

    // Calculate gizmo position = base position + keyframe offset + iframe offset
    const top = baseTop + iframeRect.top + keyframeOffsetY
    const left = baseLeft + iframeRect.left + keyframeOffsetX
    const width = currentRect.width
    const height = currentRect.height

    return {
      top,
      left,
      width,
      height,
      centerX: left + width / 2,
      centerY: top + height / 2,
    }
  }, [element, iframeRef, selectedKeyframe, elementConfig])

  const [elementRect, setElementRect] = useState<ReturnType<typeof getElementRect>>(null)

  // Update element rect
  useEffect(() => {
    if (!enabled || !element) {
      setElementRect(null)
      return
    }

    const updateRect = () => {
      setElementRect(getElementRect())
    }

    updateRect()
    const interval = setInterval(updateRect, 100) // Update every 100ms

    return () => clearInterval(interval)
  }, [element, enabled, getElementRect])

  // Handle mouse down on gizmo
  const handleMouseDown = useCallback((e: React.MouseEvent, gizmoMode: GizmoMode) => {
    if (!enabled || !elementRect) return

    e.preventDefault()
    e.stopPropagation()

    setMode(gizmoMode)
    setIsDragging(true)
    setStartPos({ x: e.clientX, y: e.clientY })
    setCurrentPos({ x: e.clientX, y: e.clientY })

    // Store initial angle for rotation
    if (gizmoMode === 'rotate') {
      const dx = e.clientX - elementRect.centerX
      const dy = e.clientY - elementRect.centerY
      const angle = Math.atan2(dy, dx) * (180 / Math.PI)
      setLastAngle(angle)
    }

    // Notify parent that dragging started
    onDragStart?.()
  }, [enabled, elementRect, onDragStart])

  // Handle mouse move
  useEffect(() => {
    if (!isDragging || !elementRect) return

    const handleMouseMove = (e: MouseEvent) => {
      setCurrentPos({ x: e.clientX, y: e.clientY })

      if (mode === 'translate') {
        const deltaX = e.clientX - startPos.x
        const deltaY = e.clientY - startPos.y
        onTranslate(deltaX, deltaY)
        setStartPos({ x: e.clientX, y: e.clientY })
      } else if (mode === 'rotate') {
        // Calculate current angle from center
        const dx = e.clientX - elementRect.centerX
        const dy = e.clientY - elementRect.centerY
        const currentAngle = Math.atan2(dy, dx) * (180 / Math.PI)

        // Calculate delta angle
        let deltaAngle = currentAngle - lastAngle

        // Normalize delta angle to [-180, 180]
        if (deltaAngle > 180) deltaAngle -= 360
        if (deltaAngle < -180) deltaAngle += 360

        onRotate(deltaAngle)
        setLastAngle(currentAngle)
      }
    }

    const handleMouseUp = () => {
      setIsDragging(false)
      onDragEnd?.()
    }

    document.addEventListener('mousemove', handleMouseMove)
    document.addEventListener('mouseup', handleMouseUp)

    return () => {
      document.removeEventListener('mousemove', handleMouseMove)
      document.removeEventListener('mouseup', handleMouseUp)
    }
  }, [isDragging, mode, startPos, lastAngle, elementRect, onTranslate, onRotate, onDragEnd])

  if (!enabled || !element || !elementRect) return null

  return (
    <>
      {/* Bounding box */}
      <div
        className="fixed pointer-events-none z-[9999]"
        style={{
          top: elementRect.top,
          left: elementRect.left,
          width: elementRect.width,
          height: elementRect.height,
          border: '2px solid #FF6B35',
          borderRadius: '4px',
          boxShadow: '0 0 0 1px rgba(255, 107, 53, 0.3)',
        }}
      />

      {/* Center point */}
      <div
        className="fixed z-[9999]"
        style={{
          top: elementRect.centerY - 6,
          left: elementRect.centerX - 6,
          width: 12,
          height: 12,
          background: '#FF6B35',
          border: '2px solid white',
          borderRadius: '50%',
          pointerEvents: 'none',
          boxShadow: '0 2px 4px rgba(0,0,0,0.2)',
        }}
      />

      {/* Translation handle (top-left corner) */}
      <div
        ref={gizmoRef}
        className="fixed z-[9999] cursor-move hover:scale-110 transition-transform"
        style={{
          top: elementRect.top - 20,
          left: elementRect.left - 20,
          width: 40,
          height: 40,
          background: mode === 'translate' ? '#FF6B35' : '#2563eb',
          border: '2px solid white',
          borderRadius: '8px',
          display: 'flex',
          alignItems: 'center',
          justifyContent: 'center',
          boxShadow: '0 2px 8px rgba(0,0,0,0.3)',
          pointerEvents: 'auto',
        }}
        onMouseDown={(e) => handleMouseDown(e, 'translate')}
        onContextMenu={(e) => e.preventDefault()}
      >
        <Move size={20} color="white" />
      </div>

      {/* Rotation handle (top-right corner) */}
      <div
        className="fixed z-[9999] cursor-grab hover:scale-110 transition-transform active:cursor-grabbing"
        style={{
          top: elementRect.top - 20,
          left: elementRect.left + elementRect.width - 20,
          width: 40,
          height: 40,
          background: mode === 'rotate' ? '#FF6B35' : '#2563eb',
          border: '2px solid white',
          borderRadius: '8px',
          display: 'flex',
          alignItems: 'center',
          justifyContent: 'center',
          boxShadow: '0 2px 8px rgba(0,0,0,0.3)',
          pointerEvents: 'auto',
        }}
        onMouseDown={(e) => handleMouseDown(e, 'rotate')}
        onContextMenu={(e) => e.preventDefault()}
      >
        <RotateCw size={20} color="white" />
      </div>

      {/* Mode indicator */}
      <div
        className="fixed z-[9999] pointer-events-none"
        style={{
          top: elementRect.top - 50,
          left: elementRect.centerX - 50,
          width: 100,
          padding: '4px 8px',
          background: 'rgba(0,0,0,0.8)',
          color: 'white',
          fontSize: '12px',
          textAlign: 'center',
          borderRadius: '4px',
          fontWeight: 600,
        }}
      >
        {mode === 'translate' ? 'Translation' : 'Rotation'}
      </div>
    </>
  )
}
