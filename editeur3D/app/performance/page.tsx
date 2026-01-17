"use client"

import { useState, useEffect, useRef } from "react"
import { AnimationEngine } from "@/lib/engine/animation-engine"
import { Animation, AnimationConfigV2 } from "@/lib/types/animation-v2"
import { PerformanceDashboard } from "@/components/performance-dashboard"
import { Button } from "@/components/ui/button"

// Generate test animations
const generateTestAnimations = (count: number): Animation[] => {
  const animations: Animation[] = []

  for (let i = 0; i < count; i++) {
    animations.push({
      id: `test-anim-${i}`,
      name: `Test Animation ${i}`,
      type: "timeline",
      enabled: true,
      priority: 1,
      easing: ["linear", "easeInOut", "easeOutBounce"][i % 3],
      trigger: {
        type: "timeline",
        startTime: 0,
        duration: 1000 + (i % 10) * 200
      },
      targets: [{
        type: "html",
        selector: `.perf-test-${i}`
      }],
      keyframes: [
        {
          progress: 0,
          values: {
            positionX: 0,
            opacity: 0.5,
            rotation: { x: 0, y: 0, z: 0 }
          }
        },
        {
          progress: 0.5,
          values: {
            positionX: 100,
            opacity: 1,
            rotation: { x: 0, y: 0, z: 180 }
          }
        },
        {
          progress: 1,
          values: {
            positionX: 0,
            opacity: 0.5,
            rotation: { x: 0, y: 0, z: 360 }
          }
        }
      ]
    })
  }

  return animations
}

export default function PerformancePage() {
  const [engine, setEngine] = useState<AnimationEngine | null>(null)
  const [animationCount, setAnimationCount] = useState(25)
  const [isRunning, setIsRunning] = useState(false)

  // Performance state
  const [metrics, setMetrics] = useState<any>(null)
  const [batchStats, setBatchStats] = useState<any>(null)
  const [bottlenecks, setBottlenecks] = useState<any[]>([])
  const [suggestions, setSuggestions] = useState<string[]>([])

  // Update loop ref
  const updateLoopRef = useRef<number | null>(null)

  // Initialize engine
  useEffect(() => {
    const animations = generateTestAnimations(animationCount)

    const config: AnimationConfigV2 = {
      version: "2.0",
      animations,
      globalSettings: {
        defaultEasing: "easeInOut",
        defaultDuration: 1000
      }
    }

    const engineInstance = new AnimationEngine()
    engineInstance.initialize(config, {
      onCamera3DUpdate: () => {},
      onProduct3DUpdate: () => {},
      onLight3DUpdate: () => {},
      onHTMLUpdate: (selector, values) => {
        const element = document.querySelector(selector) as HTMLElement
        if (!element) return

        if (values.positionX !== undefined) {
          element.style.transform = `translateX(${values.positionX}px) rotate(${(values.rotation as any)?.z || 0}deg)`
        }
        if (values.opacity !== undefined) {
          element.style.opacity = String(values.opacity)
        }
      }
    })

    // Enable performance monitoring
    engineInstance.enablePerformanceMonitoring()

    // Configure batcher for optimal performance
    engineInstance.configureBatcher({
      maxBatchSize: 100,
      batchTimeout: 16,
      enableDirtyChecking: true,
      mergeDuplicates: true
    })

    setEngine(engineInstance)

    return () => {
      if (updateLoopRef.current) {
        cancelAnimationFrame(updateLoopRef.current)
      }
    }
  }, [animationCount])

  // Performance update loop
  useEffect(() => {
    if (!engine || !isRunning) return

    const updateMetrics = () => {
      setMetrics(engine.getPerformanceMetrics())
      setBatchStats(engine.getBatcherStats())
      setBottlenecks(engine.getPerformanceBottlenecks())
      setSuggestions(engine.getOptimizationSuggestions())

      updateLoopRef.current = requestAnimationFrame(updateMetrics)
    }

    updateLoopRef.current = requestAnimationFrame(updateMetrics)

    return () => {
      if (updateLoopRef.current) {
        cancelAnimationFrame(updateLoopRef.current)
      }
    }
  }, [engine, isRunning])

  const handleStart = () => {
    if (!engine) return

    setIsRunning(true)

    // Play all animations in a loop
    const animations = generateTestAnimations(animationCount)
    animations.forEach((anim) => {
      engine.playAnimationManually(anim.id, {
        loop: true,
        loopCount: Infinity
      })
    })
  }

  const handleStop = () => {
    if (!engine) return

    engine.stopAllAnimations()
    setIsRunning(false)
  }

  const handleReset = () => {
    if (!engine) return

    engine.resetPerformanceStats()
  }

  const handleChangeCount = (newCount: number) => {
    handleStop()
    setAnimationCount(newCount)
  }

  return (
    <div className="min-h-screen bg-gradient-to-br from-slate-900 via-purple-900 to-slate-900 text-white p-8">
      <div className="max-w-7xl mx-auto">
        {/* Header */}
        <div className="mb-8">
          <h1 className="text-5xl font-bold mb-4 bg-gradient-to-r from-blue-400 to-purple-400 bg-clip-text text-transparent">
            Week 3 Day 1: Performance Optimization
          </h1>
          <p className="text-xl text-gray-300">
            Real-time performance monitoring, update batching, and bottleneck detection
          </p>
        </div>

        {/* Controls */}
        <div className="bg-white/5 backdrop-blur-sm rounded-xl p-6 border border-white/20 mb-8">
          <div className="flex items-center gap-6">
            <div>
              <label className="text-sm text-gray-400 block mb-2">Animation Count</label>
              <select
                value={animationCount}
                onChange={(e) => handleChangeCount(parseInt(e.target.value))}
                disabled={isRunning}
                className="px-4 py-2 bg-slate-800 border border-slate-700 rounded"
              >
                <option value={10}>10 Animations (Light)</option>
                <option value={25}>25 Animations (Medium)</option>
                <option value={50}>50 Animations (Heavy)</option>
                <option value={100}>100 Animations (Stress Test)</option>
                <option value={200}>200 Animations (Extreme)</option>
              </select>
            </div>

            <div className="flex-1" />

            <div className="flex gap-2">
              {!isRunning ? (
                <Button onClick={handleStart} size="lg">
                  Start Performance Test
                </Button>
              ) : (
                <Button onClick={handleStop} size="lg" variant="destructive">
                  Stop Test
                </Button>
              )}
              <Button onClick={handleReset} size="lg" variant="outline">
                Reset Stats
              </Button>
            </div>
          </div>
        </div>

        {/* Animation Preview */}
        <div className="bg-white/5 backdrop-blur-sm rounded-xl p-6 border border-white/20 mb-8">
          <h3 className="text-lg font-semibold mb-4">Animation Preview</h3>
          <div className="grid grid-cols-10 gap-2" style={{ minHeight: "200px" }}>
            {Array.from({ length: Math.min(animationCount, 50) }).map((_, i) => (
              <div
                key={i}
                className={`perf-test-${i} w-8 h-8 bg-blue-500 rounded shadow-lg`}
                style={{
                  opacity: 0.5
                }}
              />
            ))}
          </div>
          {animationCount > 50 && (
            <div className="text-sm text-gray-400 mt-2">
              Showing 50 of {animationCount} animated elements
            </div>
          )}
        </div>

        {/* Performance Dashboard */}
        {metrics && batchStats && (
          <PerformanceDashboard
            metrics={metrics}
            batchStats={batchStats}
            bottlenecks={bottlenecks}
            suggestions={suggestions}
            onReset={handleReset}
          />
        )}

        {/* Features */}
        <div className="mt-8 bg-white/5 backdrop-blur-sm rounded-xl p-6 border border-white/20">
          <h2 className="text-2xl font-bold mb-4">Performance Features</h2>
          <div className="grid grid-cols-2 gap-6">
            <div>
              <h3 className="text-lg font-semibold mb-2 text-blue-400">Update Batching</h3>
              <ul className="space-y-1 text-sm text-gray-300">
                <li>• Groups DOM/3D updates into single frame</li>
                <li>• Merges duplicate updates automatically</li>
                <li>• Reduces layout thrashing</li>
                <li>• Priority-based update scheduling</li>
              </ul>
            </div>
            <div>
              <h3 className="text-lg font-semibold mb-2 text-purple-400">Performance Monitor</h3>
              <ul className="space-y-1 text-sm text-gray-300">
                <li>• Real-time FPS tracking</li>
                <li>• Frame time measurement</li>
                <li>• Memory usage monitoring</li>
                <li>• Bottleneck identification</li>
              </ul>
            </div>
            <div>
              <h3 className="text-lg font-semibold mb-2 text-green-400">Optimization System</h3>
              <ul className="space-y-1 text-sm text-gray-300">
                <li>• Automatic bottleneck detection</li>
                <li>• Actionable suggestions</li>
                <li>• Performance thresholds</li>
                <li>• Export metrics for analysis</li>
              </ul>
            </div>
            <div>
              <h3 className="text-lg font-semibold mb-2 text-yellow-400">Stats & Analytics</h3>
              <ul className="space-y-1 text-sm text-gray-300">
                <li>• Average/min/max FPS</li>
                <li>• Update type breakdown</li>
                <li>• Batch efficiency metrics</li>
                <li>• Dropped frame detection</li>
              </ul>
            </div>
          </div>
        </div>
      </div>
    </div>
  )
}
