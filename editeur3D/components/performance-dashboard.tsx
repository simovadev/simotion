"use client"

import { useEffect, useState, useRef } from "react"
import { PerformanceMetrics, BottleneckInfo } from "@/lib/engine/performance-monitor"
import { BatchStats } from "@/lib/engine/update-batcher"

interface PerformanceDashboardProps {
  metrics: PerformanceMetrics
  batchStats: BatchStats
  bottlenecks: BottleneckInfo[]
  suggestions: string[]
  onReset?: () => void
}

export function PerformanceDashboard({
  metrics,
  batchStats,
  bottlenecks,
  suggestions,
  onReset
}: PerformanceDashboardProps) {
  const [fpsHistory, setFpsHistory] = useState<number[]>([])
  const canvasRef = useRef<HTMLCanvasElement>(null)

  // Track FPS history
  useEffect(() => {
    setFpsHistory((prev) => {
      const newHistory = [...prev, metrics.fps]
      return newHistory.slice(-60) // Keep last 60 frames (1 second at 60fps)
    })
  }, [metrics.fps])

  // Draw FPS graph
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

    if (fpsHistory.length < 2) return

    // Draw grid
    ctx.strokeStyle = "#334155"
    ctx.lineWidth = 1

    // Horizontal lines (FPS markers)
    const fpsMarkers = [0, 15, 30, 45, 60]
    fpsMarkers.forEach((fps) => {
      const y = height - (fps / 60) * height
      ctx.beginPath()
      ctx.moveTo(0, y)
      ctx.lineTo(width, y)
      ctx.stroke()

      // Label
      ctx.fillStyle = "#64748b"
      ctx.font = "10px monospace"
      ctx.fillText(`${fps}`, 5, y - 2)
    })

    // Draw FPS line
    ctx.strokeStyle = metrics.fps >= 55 ? "#10b981" : metrics.fps >= 30 ? "#f59e0b" : "#ef4444"
    ctx.lineWidth = 2
    ctx.beginPath()

    const step = width / (fpsHistory.length - 1)

    fpsHistory.forEach((fps, i) => {
      const x = i * step
      const y = height - (Math.min(fps, 60) / 60) * height

      if (i === 0) {
        ctx.moveTo(x, y)
      } else {
        ctx.lineTo(x, y)
      }
    })

    ctx.stroke()

    // Draw current FPS indicator
    const lastX = (fpsHistory.length - 1) * step
    const lastY = height - (Math.min(metrics.fps, 60) / 60) * height
    ctx.fillStyle = ctx.strokeStyle
    ctx.beginPath()
    ctx.arc(lastX, lastY, 4, 0, Math.PI * 2)
    ctx.fill()
  }, [fpsHistory, metrics.fps])

  const getSeverityColor = (severity: string) => {
    switch (severity) {
      case "critical":
        return "text-red-500 bg-red-500/10 border-red-500/20"
      case "high":
        return "text-orange-500 bg-orange-500/10 border-orange-500/20"
      case "medium":
        return "text-yellow-500 bg-yellow-500/10 border-yellow-500/20"
      default:
        return "text-blue-500 bg-blue-500/10 border-blue-500/20"
    }
  }

  const getFPSColor = (fps: number) => {
    if (fps >= 55) return "text-green-500"
    if (fps >= 30) return "text-yellow-500"
    return "text-red-500"
  }

  const getMemoryColor = (mb: number) => {
    if (mb < 50) return "text-green-500"
    if (mb < 100) return "text-yellow-500"
    return "text-red-500"
  }

  return (
    <div className="space-y-4">
      {/* Header */}
      <div className="flex items-center justify-between">
        <h2 className="text-2xl font-bold">Performance Monitor</h2>
        {onReset && (
          <button
            onClick={onReset}
            className="px-3 py-1 bg-slate-700 hover:bg-slate-600 rounded text-sm"
          >
            Reset Stats
          </button>
        )}
      </div>

      {/* FPS Graph */}
      <div className="bg-slate-800/50 rounded-lg p-4 border border-slate-700">
        <div className="text-sm font-medium text-gray-300 mb-2">FPS Over Time</div>
        <canvas
          ref={canvasRef}
          width={600}
          height={150}
          className="w-full rounded border border-slate-700"
        />
      </div>

      {/* Key Metrics Grid */}
      <div className="grid grid-cols-4 gap-4">
        {/* FPS */}
        <div className="bg-slate-800/50 rounded-lg p-4 border border-slate-700">
          <div className="text-xs text-gray-400 mb-1">FPS</div>
          <div className={`text-3xl font-bold ${getFPSColor(metrics.fps)}`}>
            {metrics.fps}
          </div>
          <div className="text-xs text-gray-500 mt-1">
            Avg: {metrics.averageFPS} | Min: {metrics.minFPS}
          </div>
        </div>

        {/* Frame Time */}
        <div className="bg-slate-800/50 rounded-lg p-4 border border-slate-700">
          <div className="text-xs text-gray-400 mb-1">Frame Time</div>
          <div className="text-3xl font-bold">{metrics.frameTime.toFixed(2)}</div>
          <div className="text-xs text-gray-500 mt-1">
            ms/frame (target: 16.67ms)
          </div>
        </div>

        {/* Memory */}
        <div className="bg-slate-800/50 rounded-lg p-4 border border-slate-700">
          <div className="text-xs text-gray-400 mb-1">Memory</div>
          <div className={`text-3xl font-bold ${getMemoryColor(metrics.memoryUsage)}`}>
            {metrics.memoryUsage.toFixed(1)}
          </div>
          <div className="text-xs text-gray-500 mt-1">MB</div>
        </div>

        {/* Dropped Frames */}
        <div className="bg-slate-800/50 rounded-lg p-4 border border-slate-700">
          <div className="text-xs text-gray-400 mb-1">Dropped Frames</div>
          <div className={`text-3xl font-bold ${metrics.droppedFrames > 0 ? "text-red-500" : "text-green-500"}`}>
            {metrics.droppedFrames}
          </div>
          <div className="text-xs text-gray-500 mt-1">frames</div>
        </div>
      </div>

      {/* Detailed Metrics */}
      <div className="grid grid-cols-2 gap-4">
        {/* Animation Stats */}
        <div className="bg-slate-800/50 rounded-lg p-4 border border-slate-700">
          <div className="text-sm font-medium text-gray-300 mb-3">Animation Stats</div>
          <div className="space-y-2 text-sm">
            <div className="flex justify-between">
              <span className="text-gray-400">Active Animations:</span>
              <span className="font-mono">{metrics.activeAnimations}</span>
            </div>
            <div className="flex justify-between">
              <span className="text-gray-400">Total Updates:</span>
              <span className="font-mono">{metrics.totalUpdates}</span>
            </div>
            <div className="flex justify-between">
              <span className="text-gray-400">Update Time:</span>
              <span className="font-mono">{metrics.updateTime.toFixed(2)}ms</span>
            </div>
            <div className="flex justify-between">
              <span className="text-gray-400">Render Time:</span>
              <span className="font-mono">{metrics.renderTime.toFixed(2)}ms</span>
            </div>
          </div>
        </div>

        {/* Batch Stats */}
        <div className="bg-slate-800/50 rounded-lg p-4 border border-slate-700">
          <div className="text-sm font-medium text-gray-300 mb-3">Batching Stats</div>
          <div className="space-y-2 text-sm">
            <div className="flex justify-between">
              <span className="text-gray-400">Total Updates:</span>
              <span className="font-mono">{batchStats.totalUpdates}</span>
            </div>
            <div className="flex justify-between">
              <span className="text-gray-400">Batched:</span>
              <span className="font-mono">{batchStats.batchedUpdates}</span>
            </div>
            <div className="flex justify-between">
              <span className="text-gray-400">Skipped (Merged):</span>
              <span className="font-mono text-green-500">{batchStats.skippedUpdates}</span>
            </div>
            <div className="flex justify-between">
              <span className="text-gray-400">Avg Batch Size:</span>
              <span className="font-mono">{batchStats.averageBatchSize.toFixed(1)}</span>
            </div>
          </div>
        </div>
      </div>

      {/* Bottlenecks */}
      {bottlenecks.length > 0 && (
        <div className="bg-slate-800/50 rounded-lg p-4 border border-slate-700">
          <div className="text-sm font-medium text-gray-300 mb-3">Performance Bottlenecks</div>
          <div className="space-y-2">
            {bottlenecks.map((bottleneck, i) => (
              <div
                key={i}
                className={`p-3 rounded border ${getSeverityColor(bottleneck.severity)}`}
              >
                <div className="flex items-start justify-between">
                  <div>
                    <div className="font-medium text-sm">{bottleneck.message}</div>
                    <div className="text-xs opacity-70 mt-1">
                      Type: {bottleneck.type} | Severity: {bottleneck.severity}
                    </div>
                  </div>
                  <div className="text-xs font-mono">
                    {bottleneck.value.toFixed(1)} / {bottleneck.threshold}
                  </div>
                </div>
              </div>
            ))}
          </div>
        </div>
      )}

      {/* Optimization Suggestions */}
      {suggestions.length > 0 && (
        <div className="bg-slate-800/50 rounded-lg p-4 border border-slate-700">
          <div className="text-sm font-medium text-gray-300 mb-3">Optimization Suggestions</div>
          <ul className="space-y-2">
            {suggestions.map((suggestion, i) => (
              <li key={i} className="flex items-start gap-2 text-sm">
                <span className="text-blue-400 mt-0.5">•</span>
                <span className="text-gray-300">{suggestion}</span>
              </li>
            ))}
          </ul>
        </div>
      )}

      {/* Update Types Breakdown */}
      <div className="bg-slate-800/50 rounded-lg p-4 border border-slate-700">
        <div className="text-sm font-medium text-gray-300 mb-3">Update Types Breakdown</div>
        <div className="space-y-2">
          {Object.entries(batchStats.updatesByType).map(([type, count]) => (
            <div key={type} className="flex items-center gap-2">
              <div className="text-xs text-gray-400 w-32">{type}</div>
              <div className="flex-1 bg-slate-700 rounded-full h-2 overflow-hidden">
                <div
                  className="bg-blue-500 h-full transition-all"
                  style={{
                    width: `${(count / Math.max(batchStats.totalUpdates, 1)) * 100}%`
                  }}
                />
              </div>
              <div className="text-xs font-mono text-gray-400 w-16 text-right">{count}</div>
            </div>
          ))}
        </div>
      </div>
    </div>
  )
}
