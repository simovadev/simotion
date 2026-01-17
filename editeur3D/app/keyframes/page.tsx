"use client"

import { useState, useEffect } from "react"
import { Animation } from "@/lib/types/animation-v2"
import { KeyframeEditor } from "@/components/keyframe-editor"
import { Button } from "@/components/ui/button"

// Sample animation for the demo
const createSampleAnimation = (): Animation => ({
  id: "sample-animation",
  name: "Sample Animation",
  type: "timeline",
  enabled: true,
  priority: 1,
  easing: "easeInOut",
  trigger: {
    type: "timeline",
    startTime: 0,
    duration: 5000
  },
  targets: [{
    type: "html",
    selector: ".demo-element"
  }],
  keyframes: [
    {
      progress: 0,
      values: {
        position: { x: 0, y: 0, z: 0 },
        opacity: 0,
        scale: { x: 0.5, y: 0.5, z: 0.5 }
      }
    },
    {
      progress: 0.3,
      values: {
        position: { x: 100, y: 0, z: 0 },
        opacity: 1,
        scale: { x: 1, y: 1, z: 1 }
      }
    },
    {
      progress: 0.7,
      values: {
        position: { x: 100, y: 100, z: 0 },
        rotation: { x: 0, y: 0, z: 45 }
      }
    },
    {
      progress: 1,
      values: {
        position: { x: 0, y: 0, z: 0 },
        opacity: 0,
        rotation: { x: 0, y: 0, z: 0 },
        scale: { x: 0.5, y: 0.5, z: 0.5 }
      }
    }
  ]
})

export default function KeyframesDemo() {
  const [animation, setAnimation] = useState<Animation>(createSampleAnimation())
  const [previewAnimation, setPreviewAnimation] = useState<Animation | null>(null)
  const [savedAnimations, setSavedAnimations] = useState<Animation[]>([])
  const [selectedTemplate, setSelectedTemplate] = useState<string>("")

  useEffect(() => {
    // Load saved animations from localStorage
    const saved = localStorage.getItem("keyframe-animations")
    if (saved) {
      try {
        setSavedAnimations(JSON.parse(saved))
      } catch (e) {
        console.error("Failed to load saved animations", e)
      }
    }
  }, [])

  const handleSaveAnimation = () => {
    const name = prompt("Enter animation name:", animation.name)
    if (!name) return

    const savedAnim = { ...animation, name, id: `saved-${Date.now()}` }
    const newSaved = [...savedAnimations, savedAnim]
    setSavedAnimations(newSaved)
    localStorage.setItem("keyframe-animations", JSON.stringify(newSaved))
  }

  const handleLoadAnimation = (anim: Animation) => {
    setAnimation(anim)
  }

  const handleDeleteAnimation = (id: string) => {
    const newSaved = savedAnimations.filter((a) => a.id !== id)
    setSavedAnimations(newSaved)
    localStorage.setItem("keyframe-animations", JSON.stringify(newSaved))
  }

  const handleNewAnimation = () => {
    const name = prompt("Enter animation name:", "New Animation")
    if (!name) return

    setAnimation({
      id: `new-${Date.now()}`,
      name,
      type: "timeline",
      enabled: true,
      priority: 1,
      easing: "linear",
      trigger: {
        type: "timeline",
        startTime: 0,
        duration: 5000
      },
      targets: [{
        type: "html",
        selector: ".demo-element"
      }],
      keyframes: [
        { progress: 0, values: {} },
        { progress: 1, values: {} }
      ]
    })
  }

  const loadTemplate = (templateType: string) => {
    let newAnimation: Animation

    switch (templateType) {
      case "fade":
        newAnimation = {
          ...animation,
          name: "Fade In/Out",
          easing: "easeInOut",
          keyframes: [
            { progress: 0, values: { opacity: 0 } },
            { progress: 0.5, values: { opacity: 1 } },
            { progress: 1, values: { opacity: 0 } }
          ]
        }
        break

      case "slide":
        newAnimation = {
          ...animation,
          name: "Slide Animation",
          easing: "easeOutBack",
          keyframes: [
            { progress: 0, values: { position: { x: -200, y: 0, z: 0 }, opacity: 0 } },
            { progress: 1, values: { position: { x: 0, y: 0, z: 0 }, opacity: 1 } }
          ]
        }
        break

      case "scale":
        newAnimation = {
          ...animation,
          name: "Scale Pulse",
          easing: "easeInOutElastic",
          keyframes: [
            { progress: 0, values: { scale: { x: 1, y: 1, z: 1 } } },
            { progress: 0.5, values: { scale: { x: 1.5, y: 1.5, z: 1.5 } } },
            { progress: 1, values: { scale: { x: 1, y: 1, z: 1 } } }
          ]
        }
        break

      case "rotate":
        newAnimation = {
          ...animation,
          name: "Rotation",
          easing: "linear",
          keyframes: [
            { progress: 0, values: { rotation: { x: 0, y: 0, z: 0 } } },
            { progress: 1, values: { rotation: { x: 0, y: 0, z: 360 } } }
          ]
        }
        break

      case "complex":
        newAnimation = {
          ...animation,
          name: "Complex Animation",
          easing: "easeInOutCubic",
          keyframes: [
            {
              progress: 0,
              values: {
                position: { x: 0, y: 0, z: 0 },
                rotation: { x: 0, y: 0, z: 0 },
                scale: { x: 1, y: 1, z: 1 },
                opacity: 0
              }
            },
            {
              progress: 0.25,
              values: {
                position: { x: 100, y: 0, z: 0 },
                opacity: 1,
                scale: { x: 1.2, y: 1.2, z: 1.2 }
              }
            },
            {
              progress: 0.5,
              values: {
                position: { x: 100, y: 100, z: 0 },
                rotation: { x: 0, y: 0, z: 180 },
                scale: { x: 1, y: 1, z: 1 }
              }
            },
            {
              progress: 0.75,
              values: {
                position: { x: 0, y: 100, z: 0 },
                rotation: { x: 0, y: 0, z: 270 }
              }
            },
            {
              progress: 1,
              values: {
                position: { x: 0, y: 0, z: 0 },
                rotation: { x: 0, y: 0, z: 360 },
                opacity: 0
              }
            }
          ]
        }
        break

      default:
        return
    }

    setAnimation(newAnimation)
    setSelectedTemplate("")
  }

  return (
    <div className="h-screen flex flex-col bg-slate-900 text-white overflow-hidden">
      {/* Header */}
      <div className="flex items-center justify-between p-4 border-b border-slate-700 bg-gradient-to-r from-slate-900 to-slate-800">
        <div>
          <h1 className="text-2xl font-bold bg-gradient-to-r from-blue-400 to-purple-400 bg-clip-text text-transparent">
            Week 2 Day 4: Keyframe Editor UI
          </h1>
          <p className="text-sm text-gray-400">
            Visual timeline editor with property controls and easing curves
          </p>
        </div>
        <div className="flex gap-2">
          <select
            value={selectedTemplate}
            onChange={(e) => loadTemplate(e.target.value)}
            className="px-3 py-2 bg-slate-800 border border-slate-700 rounded text-sm"
          >
            <option value="">Load Template...</option>
            <option value="fade">Fade In/Out</option>
            <option value="slide">Slide Animation</option>
            <option value="scale">Scale Pulse</option>
            <option value="rotate">Rotation</option>
            <option value="complex">Complex Animation</option>
          </select>
          <Button size="sm" variant="outline" onClick={handleNewAnimation}>
            New Animation
          </Button>
          <Button size="sm" onClick={handleSaveAnimation}>
            Save Animation
          </Button>
        </div>
      </div>

      <div className="flex-1 flex overflow-hidden">
        {/* Main Editor */}
        <div className="flex-1 flex flex-col overflow-hidden">
          <KeyframeEditor
            animation={animation}
            onChange={setAnimation}
            availableProperties={[
              "position",
              "rotation",
              "scale",
              "opacity",
              "color",
              "backgroundColor",
              "fov",
              "intensity"
            ]}
          />
        </div>

        {/* Side Panel - Saved Animations */}
        <div className="w-80 border-l border-slate-700 overflow-hidden flex flex-col">
          <div className="p-4 border-b border-slate-700 bg-slate-900/50">
            <h3 className="text-lg font-semibold">Saved Animations</h3>
            <p className="text-xs text-gray-400 mt-1">
              {savedAnimations.length} animations saved
            </p>
          </div>

          <div className="flex-1 overflow-y-auto p-4 space-y-2">
            {savedAnimations.length === 0 ? (
              <div className="text-center text-gray-500 text-sm py-8">
                No saved animations yet.
                <br />
                Create and save animations to reuse them.
              </div>
            ) : (
              savedAnimations.map((anim) => (
                <div
                  key={anim.id}
                  className="bg-slate-800/50 rounded-lg p-3 border border-slate-700 hover:border-slate-600 transition-colors"
                >
                  <div className="flex items-start justify-between mb-2">
                    <div className="flex-1">
                      <div className="font-medium text-sm">{anim.name}</div>
                      <div className="text-xs text-gray-400">
                        {anim.keyframes.length} keyframes • {anim.easing}
                      </div>
                    </div>
                  </div>
                  <div className="flex gap-2">
                    <Button
                      size="sm"
                      variant="outline"
                      onClick={() => handleLoadAnimation(anim)}
                      className="flex-1 text-xs"
                    >
                      Load
                    </Button>
                    <Button
                      size="sm"
                      variant="outline"
                      onClick={() => setPreviewAnimation(anim)}
                      className="flex-1 text-xs"
                    >
                      Preview
                    </Button>
                    <Button
                      size="sm"
                      variant="destructive"
                      onClick={() => handleDeleteAnimation(anim.id)}
                      className="text-xs"
                    >
                      Delete
                    </Button>
                  </div>
                </div>
              ))
            )}
          </div>

          {/* Quick Guide */}
          <div className="p-4 border-t border-slate-700 bg-slate-900/50">
            <details>
              <summary className="cursor-pointer text-sm font-medium text-gray-400 hover:text-gray-300">
                Quick Guide
              </summary>
              <div className="mt-2 text-xs text-gray-500 space-y-2">
                <div>
                  <strong className="text-gray-400">Timeline:</strong>
                  <div>Click to scrub through animation</div>
                </div>
                <div>
                  <strong className="text-gray-400">Keyframes:</strong>
                  <div>Click track to add keyframe</div>
                  <div>Drag to move keyframe</div>
                  <div>Double-click to delete</div>
                </div>
                <div>
                  <strong className="text-gray-400">Properties:</strong>
                  <div>Select keyframe to edit values</div>
                  <div>Use tabs to switch properties</div>
                </div>
                <div>
                  <strong className="text-gray-400">Easing:</strong>
                  <div>Choose curve for smooth motion</div>
                  <div>Preview shows timing</div>
                </div>
              </div>
            </details>
          </div>
        </div>
      </div>

      {/* Feature Highlights Footer */}
      <div className="border-t border-slate-700 bg-slate-900/50 p-3">
        <div className="flex justify-between items-center text-xs">
          <div className="flex gap-6 text-gray-400">
            <div>
              <span className="font-semibold text-gray-300">Visual Timeline</span> - Drag & drop keyframes
            </div>
            <div>
              <span className="font-semibold text-gray-300">Property Editor</span> - Multi-property support
            </div>
            <div>
              <span className="font-semibold text-gray-300">Easing Curves</span> - 30+ presets
            </div>
            <div>
              <span className="font-semibold text-gray-300">Templates</span> - Quick start animations
            </div>
          </div>
          <div className="text-gray-500">
            Keyframe Editor v2.0
          </div>
        </div>
      </div>

      {/* Preview Modal */}
      {previewAnimation && (
        <div className="fixed inset-0 bg-black/50 backdrop-blur-sm flex items-center justify-center z-50">
          <div className="bg-slate-900 rounded-xl border border-slate-700 w-[90vw] h-[90vh] overflow-hidden">
            <div className="flex items-center justify-between p-4 border-b border-slate-700">
              <h3 className="text-lg font-semibold">Preview: {previewAnimation.name}</h3>
              <Button size="sm" variant="outline" onClick={() => setPreviewAnimation(null)}>
                Close
              </Button>
            </div>
            <KeyframeEditor
              animation={previewAnimation}
              onChange={setPreviewAnimation}
              onClose={() => setPreviewAnimation(null)}
            />
          </div>
        </div>
      )}
    </div>
  )
}
