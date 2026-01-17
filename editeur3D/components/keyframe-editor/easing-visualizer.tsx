"use client"

import { useEffect, useRef } from "react"
import { applyEasing } from "@/lib/engine/interpolation"

interface EasingVisualizerProps {
  easing: string
  onChange?: (easing: string) => void
  className?: string
}

const EASING_PRESETS = [
  "linear",
  "easeIn",
  "easeOut",
  "easeInOut",
  "easeInQuad",
  "easeOutQuad",
  "easeInOutQuad",
  "easeInCubic",
  "easeOutCubic",
  "easeInOutCubic",
  "easeInQuart",
  "easeOutQuart",
  "easeInOutQuart",
  "easeInQuint",
  "easeOutQuint",
  "easeInOutQuint",
  "easeInExpo",
  "easeOutExpo",
  "easeInOutExpo",
  "easeInCirc",
  "easeOutCirc",
  "easeInOutCirc",
  "easeInBack",
  "easeOutBack",
  "easeInOutBack",
  "easeInElastic",
  "easeOutElastic",
  "easeInOutElastic",
  "easeInBounce",
  "easeOutBounce",
  "easeInOutBounce",
]

export function EasingVisualizer({ easing, onChange, className = "" }: EasingVisualizerProps) {
  const canvasRef = useRef<HTMLCanvasElement>(null)

  useEffect(() => {
    const canvas = canvasRef.current
    if (!canvas) return

    const ctx = canvas.getContext("2d")
    if (!ctx) return

    const width = canvas.width
    const height = canvas.height

    // Clear canvas
    ctx.fillStyle = "#1e293b"
    ctx.fillRect(0, 0, width, height)

    // Draw grid
    ctx.strokeStyle = "#334155"
    ctx.lineWidth = 1

    // Vertical grid lines
    for (let i = 0; i <= 4; i++) {
      const x = (i / 4) * width
      ctx.beginPath()
      ctx.moveTo(x, 0)
      ctx.lineTo(x, height)
      ctx.stroke()
    }

    // Horizontal grid lines
    for (let i = 0; i <= 4; i++) {
      const y = (i / 4) * height
      ctx.beginPath()
      ctx.moveTo(0, y)
      ctx.lineTo(width, y)
      ctx.stroke()
    }

    // Draw diagonal reference line (linear)
    ctx.strokeStyle = "#475569"
    ctx.lineWidth = 1
    ctx.setLineDash([5, 5])
    ctx.beginPath()
    ctx.moveTo(0, height)
    ctx.lineTo(width, 0)
    ctx.stroke()
    ctx.setLineDash([])

    // Draw easing curve
    ctx.strokeStyle = "#3b82f6"
    ctx.lineWidth = 3
    ctx.beginPath()

    const steps = 100
    for (let i = 0; i <= steps; i++) {
      const t = i / steps
      const easedT = applyEasing(t, easing)

      const x = t * width
      const y = height - easedT * height

      if (i === 0) {
        ctx.moveTo(x, y)
      } else {
        ctx.lineTo(x, y)
      }
    }

    ctx.stroke()

    // Draw start and end points
    ctx.fillStyle = "#3b82f6"
    ctx.beginPath()
    ctx.arc(0, height, 5, 0, Math.PI * 2)
    ctx.fill()
    ctx.beginPath()
    ctx.arc(width, 0, 5, 0, Math.PI * 2)
    ctx.fill()
  }, [easing])

  return (
    <div className={`space-y-4 ${className}`}>
      <div>
        <div className="text-sm font-medium text-gray-300 mb-2">Easing Function</div>
        <select
          value={easing}
          onChange={(e) => onChange?.(e.target.value)}
          className="w-full px-3 py-2 bg-slate-800 border border-slate-700 rounded text-sm"
        >
          {EASING_PRESETS.map((preset) => (
            <option key={preset} value={preset}>
              {preset}
            </option>
          ))}
        </select>
      </div>

      <div className="bg-slate-800/50 rounded-lg p-4 border border-slate-700">
        <div className="text-xs text-gray-400 mb-2">Curve Preview</div>
        <canvas
          ref={canvasRef}
          width={300}
          height={200}
          className="w-full rounded border border-slate-700"
        />
      </div>

      <div className="grid grid-cols-3 gap-2 text-xs">
        <div className="bg-slate-800/50 rounded p-2 border border-slate-700">
          <div className="text-gray-400">Type</div>
          <div className="font-mono text-gray-200">
            {easing.includes("In") && easing.includes("Out") ? "In-Out" : easing.includes("In") ? "In" : easing.includes("Out") ? "Out" : "Linear"}
          </div>
        </div>
        <div className="bg-slate-800/50 rounded p-2 border border-slate-700">
          <div className="text-gray-400">Curve</div>
          <div className="font-mono text-gray-200">
            {easing.replace("easeIn", "").replace("easeOut", "").replace("ease", "") || "Linear"}
          </div>
        </div>
        <div className="bg-slate-800/50 rounded p-2 border border-slate-700">
          <div className="text-gray-400">Start</div>
          <div className="font-mono text-gray-200">
            {easing.includes("In") ? "Slow" : "Fast"}
          </div>
        </div>
      </div>

      {/* Easing categories */}
      <details className="bg-slate-800/50 rounded-lg border border-slate-700">
        <summary className="px-4 py-2 cursor-pointer text-sm text-gray-400 hover:text-gray-300">
          Quick Select by Category
        </summary>
        <div className="p-4 pt-2 space-y-3">
          <div>
            <div className="text-xs text-gray-400 mb-1">Standard</div>
            <div className="flex flex-wrap gap-1">
              {["linear", "easeIn", "easeOut", "easeInOut"].map((e) => (
                <button
                  key={e}
                  onClick={() => onChange?.(e)}
                  className={`px-2 py-1 text-xs rounded ${
                    easing === e ? "bg-blue-500 text-white" : "bg-slate-700 hover:bg-slate-600"
                  }`}
                >
                  {e}
                </button>
              ))}
            </div>
          </div>
          <div>
            <div className="text-xs text-gray-400 mb-1">Bounce</div>
            <div className="flex flex-wrap gap-1">
              {["easeInBounce", "easeOutBounce", "easeInOutBounce"].map((e) => (
                <button
                  key={e}
                  onClick={() => onChange?.(e)}
                  className={`px-2 py-1 text-xs rounded ${
                    easing === e ? "bg-blue-500 text-white" : "bg-slate-700 hover:bg-slate-600"
                  }`}
                >
                  {e.replace("ease", "")}
                </button>
              ))}
            </div>
          </div>
          <div>
            <div className="text-xs text-gray-400 mb-1">Elastic</div>
            <div className="flex flex-wrap gap-1">
              {["easeInElastic", "easeOutElastic", "easeInOutElastic"].map((e) => (
                <button
                  key={e}
                  onClick={() => onChange?.(e)}
                  className={`px-2 py-1 text-xs rounded ${
                    easing === e ? "bg-blue-500 text-white" : "bg-slate-700 hover:bg-slate-600"
                  }`}
                >
                  {e.replace("ease", "")}
                </button>
              ))}
            </div>
          </div>
          <div>
            <div className="text-xs text-gray-400 mb-1">Back</div>
            <div className="flex flex-wrap gap-1">
              {["easeInBack", "easeOutBack", "easeInOutBack"].map((e) => (
                <button
                  key={e}
                  onClick={() => onChange?.(e)}
                  className={`px-2 py-1 text-xs rounded ${
                    easing === e ? "bg-blue-500 text-white" : "bg-slate-700 hover:bg-slate-600"
                  }`}
                >
                  {e.replace("ease", "")}
                </button>
              ))}
            </div>
          </div>
        </div>
      </details>
    </div>
  )
}
