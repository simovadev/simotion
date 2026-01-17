"use client"

import { useState, useEffect, useRef } from "react"
import { Button } from "@/components/ui/button"
import { AnimationEngine } from "@/lib/engine/animation-engine"
import { SequenceManager, Sequence, createSequentialSequence, createParallelSequence, createStaggeredSequence, createLoopingSequence } from "@/lib/engine/sequence-manager"
import { AnimationConfigV2, Animation } from "@/lib/types/animation-v2"

// Sample animations for demo
const demoAnimations: Animation[] = [
  {
    id: "fade-in",
    name: "Fade In",
    type: "timeline",
    enabled: true,
    priority: 1,
    easing: "easeInOut",
    trigger: {
      type: "timeline",
      startTime: 0,
      duration: 1000
    },
    targets: [{
      type: "html",
      selector: ".demo-box-1"
    }],
    keyframes: [
      { progress: 0, values: { opacity: 0 } },
      { progress: 1, values: { opacity: 1 } }
    ]
  },
  {
    id: "slide-right",
    name: "Slide Right",
    type: "timeline",
    enabled: true,
    priority: 1,
    easing: "easeInOut",
    trigger: {
      type: "timeline",
      startTime: 0,
      duration: 1000
    },
    targets: [{
      type: "html",
      selector: ".demo-box-2"
    }],
    keyframes: [
      { progress: 0, values: { positionX: -100 } },
      { progress: 1, values: { positionX: 0 } }
    ]
  },
  {
    id: "scale-up",
    name: "Scale Up",
    type: "timeline",
    enabled: true,
    priority: 1,
    easing: "easeInOut",
    trigger: {
      type: "timeline",
      startTime: 0,
      duration: 1000
    },
    targets: [{
      type: "html",
      selector: ".demo-box-3"
    }],
    keyframes: [
      { progress: 0, values: { scale: 0 } },
      { progress: 1, values: { scale: 1 } }
    ]
  },
  {
    id: "rotate",
    name: "Rotate",
    type: "timeline",
    enabled: true,
    priority: 1,
    easing: "easeInOut",
    trigger: {
      type: "timeline",
      startTime: 0,
      duration: 1000
    },
    targets: [{
      type: "html",
      selector: ".demo-box-4"
    }],
    keyframes: [
      { progress: 0, values: { rotation: 0 } },
      { progress: 1, values: { rotation: 360 } }
    ]
  },
  {
    id: "color-shift",
    name: "Color Shift",
    type: "timeline",
    enabled: true,
    priority: 1,
    easing: "easeInOut",
    trigger: {
      type: "timeline",
      startTime: 0,
      duration: 1000
    },
    targets: [{
      type: "html",
      selector: ".demo-box-5"
    }],
    keyframes: [
      { progress: 0, values: { backgroundColor: "#3b82f6" } },
      { progress: 1, values: { backgroundColor: "#ef4444" } }
    ]
  }
]

export default function SequencesDemo() {
  const [engine, setEngine] = useState<AnimationEngine | null>(null)
  const [activeSequence, setActiveSequence] = useState<string | null>(null)
  const [sequenceProgress, setSequenceProgress] = useState<number>(0)
  const [sequenceStats, setSequenceStats] = useState({
    totalSequences: 0,
    activeSequences: 0,
    completedItems: 0,
    totalItems: 0
  })

  useEffect(() => {
    // Initialize animation engine
    const config: AnimationConfigV2 = {
      version: "2.0",
      animations: demoAnimations,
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

        if (values.opacity !== undefined) {
          element.style.opacity = String(values.opacity)
        }
        if (values.positionX !== undefined) {
          element.style.transform = `translateX(${values.positionX}px)`
        }
        if (values.scale !== undefined) {
          element.style.transform = `scale(${values.scale})`
        }
        if (values.rotation !== undefined) {
          element.style.transform = `rotate(${values.rotation}deg)`
        }
        if (values.backgroundColor) {
          element.style.backgroundColor = String(values.backgroundColor)
        }
      }
    })

    setEngine(engineInstance)

    // Create demo sequences
    engineInstance.createSequence(createSequentialSequence(
      "seq-sequential",
      "Sequential (One by One)",
      ["fade-in", "slide-right", "scale-up"],
      500
    ))

    engineInstance.createSequence(createParallelSequence(
      "seq-parallel",
      "Parallel (All Together)",
      ["fade-in", "slide-right", "scale-up", "rotate"]
    ))

    engineInstance.createSequence(createStaggeredSequence(
      "seq-staggered",
      "Staggered (Cascading)",
      ["fade-in", "slide-right", "scale-up", "rotate", "color-shift"],
      200
    ))

    engineInstance.createSequence(createLoopingSequence(
      "seq-looping",
      "Looping (3 times)",
      ["rotate", "scale-up"],
      3
    ))

    // Custom sequence with parallel + sequential mix
    engineInstance.createSequence({
      id: "seq-custom",
      name: "Custom (Complex Choreography)",
      items: [
        {
          type: "parallel",
          items: [
            { type: "animation", animationId: "fade-in" },
            { type: "animation", animationId: "slide-right" }
          ]
        },
        { type: "delay", delay: 300 },
        { type: "animation", animationId: "scale-up" },
        { type: "delay", delay: 200 },
        {
          type: "parallel",
          items: [
            { type: "animation", animationId: "rotate" },
            { type: "animation", animationId: "color-shift" }
          ]
        }
      ]
    })

    // Ping-pong sequence
    engineInstance.createSequence({
      id: "seq-pingpong",
      name: "Ping-Pong (Forward & Reverse)",
      items: SequenceManager.buildPingPong(["fade-in", "slide-right", "scale-up"], 300)
    })

    // Update stats periodically
    const interval = setInterval(() => {
      if (engineInstance) {
        setSequenceStats(engineInstance.getSequenceStats())

        if (activeSequence) {
          const progress = engineInstance.getSequenceProgress(activeSequence)
          setSequenceProgress(progress)

          if (!engineInstance.isSequencePlaying(activeSequence)) {
            setActiveSequence(null)
            setSequenceProgress(0)
          }
        }
      }
    }, 100)

    return () => {
      clearInterval(interval)
    }
  }, [activeSequence])

  const playSequence = async (sequenceId: string) => {
    if (!engine) return

    // Reset all boxes
    resetBoxes()

    setActiveSequence(sequenceId)
    await engine.playSequence(sequenceId)
  }

  const stopSequence = () => {
    if (!engine || !activeSequence) return
    engine.stopSequence(activeSequence)
    setActiveSequence(null)
    setSequenceProgress(0)
  }

  const resetBoxes = () => {
    const boxes = document.querySelectorAll('[class^="demo-box"]')
    boxes.forEach((box) => {
      const el = box as HTMLElement
      el.style.opacity = "1"
      el.style.transform = "none"
      el.style.backgroundColor = "#3b82f6"
    })
  }

  return (
    <div className="min-h-screen bg-gradient-to-br from-slate-900 via-purple-900 to-slate-900 text-white p-8">
      <div className="max-w-7xl mx-auto">
        <div className="mb-12">
          <h1 className="text-5xl font-bold mb-4 bg-gradient-to-r from-blue-400 to-purple-400 bg-clip-text text-transparent">
            Week 2 Day 3: Advanced Timeline Sequencing
          </h1>
          <p className="text-xl text-gray-300">
            Complex animation choreography with sequential, parallel, staggered, and custom sequences
          </p>
        </div>

        {/* Stats Panel */}
        <div className="grid grid-cols-4 gap-4 mb-8">
          <div className="bg-white/10 backdrop-blur-sm rounded-lg p-4 border border-white/20">
            <div className="text-sm text-gray-400">Total Sequences</div>
            <div className="text-3xl font-bold">{sequenceStats.totalSequences}</div>
          </div>
          <div className="bg-white/10 backdrop-blur-sm rounded-lg p-4 border border-white/20">
            <div className="text-sm text-gray-400">Active</div>
            <div className="text-3xl font-bold">{sequenceStats.activeSequences}</div>
          </div>
          <div className="bg-white/10 backdrop-blur-sm rounded-lg p-4 border border-white/20">
            <div className="text-sm text-gray-400">Completed Items</div>
            <div className="text-3xl font-bold">{sequenceStats.completedItems}</div>
          </div>
          <div className="bg-white/10 backdrop-blur-sm rounded-lg p-4 border border-white/20">
            <div className="text-sm text-gray-400">Total Items</div>
            <div className="text-3xl font-bold">{sequenceStats.totalItems}</div>
          </div>
        </div>

        {/* Progress Bar */}
        {activeSequence && (
          <div className="mb-8">
            <div className="flex justify-between items-center mb-2">
              <span className="text-sm text-gray-400">Sequence Progress</span>
              <span className="text-sm font-mono">{Math.round(sequenceProgress * 100)}%</span>
            </div>
            <div className="w-full h-3 bg-white/10 rounded-full overflow-hidden">
              <div
                className="h-full bg-gradient-to-r from-blue-500 to-purple-500 transition-all duration-100"
                style={{ width: `${sequenceProgress * 100}%` }}
              />
            </div>
          </div>
        )}

        {/* Demo Boxes */}
        <div className="mb-12 bg-white/5 backdrop-blur-sm rounded-xl p-8 border border-white/20">
          <h2 className="text-2xl font-bold mb-6">Animation Preview</h2>
          <div className="flex gap-6 justify-center items-center h-64">
            <div className="demo-box-1 w-20 h-20 bg-blue-500 rounded-lg shadow-lg" />
            <div className="demo-box-2 w-20 h-20 bg-blue-500 rounded-lg shadow-lg" />
            <div className="demo-box-3 w-20 h-20 bg-blue-500 rounded-lg shadow-lg" />
            <div className="demo-box-4 w-20 h-20 bg-blue-500 rounded-lg shadow-lg" />
            <div className="demo-box-5 w-20 h-20 bg-blue-500 rounded-lg shadow-lg" />
          </div>
        </div>

        {/* Sequence Controls */}
        <div className="grid grid-cols-2 gap-6">
          {/* Sequential */}
          <div className="bg-white/5 backdrop-blur-sm rounded-xl p-6 border border-white/20">
            <h3 className="text-xl font-bold mb-2">Sequential</h3>
            <p className="text-sm text-gray-400 mb-4">Animations play one after another with delays</p>
            <div className="flex gap-2">
              <Button
                onClick={() => playSequence("seq-sequential")}
                disabled={activeSequence !== null}
                className="flex-1"
              >
                Play Sequential
              </Button>
            </div>
          </div>

          {/* Parallel */}
          <div className="bg-white/5 backdrop-blur-sm rounded-xl p-6 border border-white/20">
            <h3 className="text-xl font-bold mb-2">Parallel</h3>
            <p className="text-sm text-gray-400 mb-4">All animations play simultaneously</p>
            <div className="flex gap-2">
              <Button
                onClick={() => playSequence("seq-parallel")}
                disabled={activeSequence !== null}
                className="flex-1"
              >
                Play Parallel
              </Button>
            </div>
          </div>

          {/* Staggered */}
          <div className="bg-white/5 backdrop-blur-sm rounded-xl p-6 border border-white/20">
            <h3 className="text-xl font-bold mb-2">Staggered</h3>
            <p className="text-sm text-gray-400 mb-4">Animations cascade with incremental delays</p>
            <div className="flex gap-2">
              <Button
                onClick={() => playSequence("seq-staggered")}
                disabled={activeSequence !== null}
                className="flex-1"
              >
                Play Staggered
              </Button>
            </div>
          </div>

          {/* Looping */}
          <div className="bg-white/5 backdrop-blur-sm rounded-xl p-6 border border-white/20">
            <h3 className="text-xl font-bold mb-2">Looping</h3>
            <p className="text-sm text-gray-400 mb-4">Sequence repeats multiple times</p>
            <div className="flex gap-2">
              <Button
                onClick={() => playSequence("seq-looping")}
                disabled={activeSequence !== null}
                className="flex-1"
              >
                Play Looping
              </Button>
            </div>
          </div>

          {/* Custom */}
          <div className="bg-white/5 backdrop-blur-sm rounded-xl p-6 border border-white/20">
            <h3 className="text-xl font-bold mb-2">Custom Choreography</h3>
            <p className="text-sm text-gray-400 mb-4">Mix of parallel and sequential with delays</p>
            <div className="flex gap-2">
              <Button
                onClick={() => playSequence("seq-custom")}
                disabled={activeSequence !== null}
                className="flex-1"
              >
                Play Custom
              </Button>
            </div>
          </div>

          {/* Ping-Pong */}
          <div className="bg-white/5 backdrop-blur-sm rounded-xl p-6 border border-white/20">
            <h3 className="text-xl font-bold mb-2">Ping-Pong</h3>
            <p className="text-sm text-gray-400 mb-4">Forward then reverse playback</p>
            <div className="flex gap-2">
              <Button
                onClick={() => playSequence("seq-pingpong")}
                disabled={activeSequence !== null}
                className="flex-1"
              >
                Play Ping-Pong
              </Button>
            </div>
          </div>
        </div>

        {/* Global Controls */}
        <div className="mt-8 flex gap-4 justify-center">
          <Button
            onClick={stopSequence}
            disabled={!activeSequence}
            variant="destructive"
          >
            Stop Current Sequence
          </Button>
          <Button
            onClick={resetBoxes}
            variant="outline"
          >
            Reset All
          </Button>
        </div>

        {/* Feature Highlights */}
        <div className="mt-12 bg-white/5 backdrop-blur-sm rounded-xl p-8 border border-white/20">
          <h2 className="text-2xl font-bold mb-6">Sequence Manager Features</h2>
          <div className="grid grid-cols-2 gap-6">
            <div>
              <h3 className="text-lg font-semibold mb-2 text-blue-400">Execution Patterns</h3>
              <ul className="space-y-2 text-sm text-gray-300">
                <li>Sequential - One after another</li>
                <li>Parallel - All at once</li>
                <li>Staggered - Cascading delays</li>
                <li>Waterfall - Overlapping chains</li>
                <li>Ping-Pong - Forward + reverse</li>
                <li>Nested - Sequences within sequences</li>
              </ul>
            </div>
            <div>
              <h3 className="text-lg font-semibold mb-2 text-purple-400">Advanced Controls</h3>
              <ul className="space-y-2 text-sm text-gray-300">
                <li>Pause/Resume/Stop individual sequences</li>
                <li>Loop support with configurable counts</li>
                <li>Custom delays between steps</li>
                <li>Callback support for custom logic</li>
                <li>Progress tracking per sequence</li>
                <li>Statistics for all sequences</li>
              </ul>
            </div>
          </div>
        </div>
      </div>
    </div>
  )
}
