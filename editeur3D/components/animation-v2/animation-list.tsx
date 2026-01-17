"use client"

import { useState } from "react"
import { Animation, AnimationConfigV2, EasingType } from "../../lib/types/animation-v2"
import { Button } from "../ui/button"
import { Input } from "../ui/input"
import { Label } from "../ui/label"
import { Select, SelectContent, SelectItem, SelectTrigger, SelectValue } from "../ui/select"
import { Checkbox } from "../ui/checkbox"
import { ScrollArea } from "../ui/scroll-area"
import { Separator } from "../ui/separator"
import { Plus, Trash2, Copy, Eye, EyeOff, ChevronDown, ChevronRight } from "lucide-react"
import { TriggerEditor } from "./trigger-editor"
import { TargetEditor } from "./target-editor"
import { ConditionEditor } from "./condition-editor"

interface AnimationListProps {
  config: AnimationConfigV2
  onChange: (config: AnimationConfigV2) => void
  availableProducts?: string[]
  availableLights?: string[]
}

export function AnimationList({
  config,
  onChange,
  availableProducts = [],
  availableLights = [],
}: AnimationListProps) {
  const [selectedAnimationId, setSelectedAnimationId] = useState<string | null>(null)
  const [expandedAnimations, setExpandedAnimations] = useState<Set<string>>(new Set())

  const selectedAnimation = config.animations.find((a) => a.id === selectedAnimationId)

  const addAnimation = () => {
    const newAnimation: Animation = {
      id: crypto.randomUUID(),
      name: `Animation ${config.animations.length + 1}`,
      type: "scroll",
      trigger: {
        type: "scroll",
        scrollRange: [0, 1],
      },
      targets: [],
      keyframes: [
        { progress: 0, values: {} },
        { progress: 1, values: {} },
      ],
      enabled: true,
      priority: 50,
      easing: "smoothstep",
    }

    onChange({
      ...config,
      animations: [...config.animations, newAnimation],
    })

    setSelectedAnimationId(newAnimation.id)
    toggleExpand(newAnimation.id)
  }

  const duplicateAnimation = (animation: Animation) => {
    const duplicate: Animation = {
      ...JSON.parse(JSON.stringify(animation)),
      id: crypto.randomUUID(),
      name: `${animation.name} (Copy)`,
    }

    onChange({
      ...config,
      animations: [...config.animations, duplicate],
    })
  }

  const deleteAnimation = (id: string) => {
    onChange({
      ...config,
      animations: config.animations.filter((a) => a.id !== id),
    })

    if (selectedAnimationId === id) {
      setSelectedAnimationId(null)
    }
  }

  const updateAnimation = (id: string, updates: Partial<Animation>) => {
    onChange({
      ...config,
      animations: config.animations.map((a) => (a.id === id ? { ...a, ...updates } : a)),
    })
  }

  const toggleEnabled = (id: string) => {
    const animation = config.animations.find((a) => a.id === id)
    if (animation) {
      updateAnimation(id, { enabled: !animation.enabled })
    }
  }

  const toggleExpand = (id: string) => {
    const newExpanded = new Set(expandedAnimations)
    if (newExpanded.has(id)) {
      newExpanded.delete(id)
    } else {
      newExpanded.add(id)
    }
    setExpandedAnimations(newExpanded)
  }

  return (
    <div className="flex h-full">
      {/* Left Panel - Animation List */}
      <div className="w-80 border-r flex flex-col">
        <div className="p-4 border-b">
          <div className="flex items-center justify-between mb-2">
            <h3 className="font-semibold">Animations V2</h3>
            <Button size="sm" onClick={addAnimation}>
              <Plus className="w-4 h-4 mr-1" />
              New
            </Button>
          </div>
          <p className="text-xs text-muted-foreground">
            {config.animations.length} animation{config.animations.length !== 1 ? "s" : ""}
          </p>
        </div>

        <ScrollArea className="flex-1">
          <div className="p-2 space-y-1">
            {config.animations.length === 0 && (
              <div className="text-center py-12 text-muted-foreground">
                <p>No animations yet</p>
                <p className="text-xs mt-1">Click "New" to create one</p>
              </div>
            )}

            {config.animations.map((animation) => (
              <div
                key={animation.id}
                className={`border rounded-lg overflow-hidden ${
                  selectedAnimationId === animation.id ? "ring-2 ring-primary" : ""
                }`}
              >
                <div
                  className="flex items-center gap-2 p-3 cursor-pointer hover:bg-accent/50"
                  onClick={() => {
                    setSelectedAnimationId(animation.id)
                    if (!expandedAnimations.has(animation.id)) {
                      toggleExpand(animation.id)
                    }
                  }}
                >
                  <button
                    className="p-0 hover:bg-transparent"
                    onClick={(e) => {
                      e.stopPropagation()
                      toggleExpand(animation.id)
                    }}
                  >
                    {expandedAnimations.has(animation.id) ? (
                      <ChevronDown className="w-4 h-4" />
                    ) : (
                      <ChevronRight className="w-4 h-4" />
                    )}
                  </button>

                  <div className="flex-1 min-w-0">
                    <div className="font-medium truncate">{animation.name}</div>
                    <div className="flex items-center gap-2 text-xs text-muted-foreground">
                      <span className="capitalize">{animation.type}</span>
                      <span>•</span>
                      <span>{animation.targets.length} target{animation.targets.length !== 1 ? "s" : ""}</span>
                    </div>
                  </div>

                  <button
                    className="p-1 hover:bg-accent rounded"
                    onClick={(e) => {
                      e.stopPropagation()
                      toggleEnabled(animation.id)
                    }}
                  >
                    {animation.enabled ? <Eye className="w-4 h-4" /> : <EyeOff className="w-4 h-4 text-muted-foreground" />}
                  </button>
                </div>

                {expandedAnimations.has(animation.id) && (
                  <div className="border-t p-3 space-y-2 bg-accent/20">
                    <div className="flex gap-1">
                      <Button variant="outline" size="sm" className="flex-1" onClick={() => duplicateAnimation(animation)}>
                        <Copy className="w-3 h-3 mr-1" />
                        Duplicate
                      </Button>
                      <Button
                        variant="outline"
                        size="sm"
                        className="flex-1 text-destructive hover:text-destructive"
                        onClick={() => deleteAnimation(animation.id)}
                      >
                        <Trash2 className="w-3 h-3 mr-1" />
                        Delete
                      </Button>
                    </div>

                    <div className="text-xs space-y-1">
                      <div className="flex justify-between">
                        <span className="text-muted-foreground">Priority:</span>
                        <span>{animation.priority}</span>
                      </div>
                      <div className="flex justify-between">
                        <span className="text-muted-foreground">Easing:</span>
                        <span className="capitalize">{animation.easing}</span>
                      </div>
                      <div className="flex justify-between">
                        <span className="text-muted-foreground">Keyframes:</span>
                        <span>{animation.keyframes.length}</span>
                      </div>
                    </div>
                  </div>
                )}
              </div>
            ))}
          </div>
        </ScrollArea>
      </div>

      {/* Right Panel - Animation Editor */}
      <div className="flex-1 flex flex-col">
        {selectedAnimation ? (
          <>
            <div className="p-4 border-b">
              <Input
                value={selectedAnimation.name}
                onChange={(e) => updateAnimation(selectedAnimation.id, { name: e.target.value })}
                className="text-lg font-semibold"
              />
            </div>

            <ScrollArea className="flex-1 p-4 space-y-6">
              {/* Basic Settings */}
              <div className="space-y-4">
                <h4 className="font-semibold">Basic Settings</h4>

                <div className="grid grid-cols-2 gap-4">
                  <div className="space-y-2">
                    <Label>Priority</Label>
                    <Input
                      type="number"
                      value={selectedAnimation.priority}
                      onChange={(e) => updateAnimation(selectedAnimation.id, { priority: Number(e.target.value) })}
                    />
                    <p className="text-xs text-muted-foreground">Higher priority animations override lower ones</p>
                  </div>

                  <div className="space-y-2">
                    <Label>Easing</Label>
                    <Select
                      value={selectedAnimation.easing}
                      onValueChange={(v) => updateAnimation(selectedAnimation.id, { easing: v as EasingType })}
                    >
                      <SelectTrigger>
                        <SelectValue />
                      </SelectTrigger>
                      <SelectContent>
                        <SelectItem value="linear">Linear</SelectItem>
                        <SelectItem value="smoothstep">Smoothstep</SelectItem>
                        <SelectItem value="easeIn">Ease In</SelectItem>
                        <SelectItem value="easeOut">Ease Out</SelectItem>
                        <SelectItem value="easeInOut">Ease In Out</SelectItem>
                        <SelectItem value="easeInCubic">Ease In Cubic</SelectItem>
                        <SelectItem value="easeOutCubic">Ease Out Cubic</SelectItem>
                        <SelectItem value="bounce">Bounce</SelectItem>
                        <SelectItem value="elastic">Elastic</SelectItem>
                      </SelectContent>
                    </Select>
                  </div>
                </div>
              </div>

              <Separator />

              {/* Trigger Configuration */}
              <div className="space-y-4">
                <h4 className="font-semibold">Trigger</h4>
                <TriggerEditor
                  animation={selectedAnimation}
                  onChange={(updates) => updateAnimation(selectedAnimation.id, updates)}
                />
              </div>

              <Separator />

              {/* Target Configuration */}
              <div className="space-y-4">
                <h4 className="font-semibold">Targets</h4>
                <TargetEditor
                  targets={selectedAnimation.targets}
                  availableProducts={availableProducts}
                  availableLights={availableLights}
                  onChange={(targets) => updateAnimation(selectedAnimation.id, { targets })}
                />
              </div>

              <Separator />

              {/* Conditions */}
              <div className="space-y-4">
                <h4 className="font-semibold">Conditions</h4>
                <ConditionEditor
                  conditions={selectedAnimation.conditions || []}
                  onChange={(conditions) => updateAnimation(selectedAnimation.id, { conditions })}
                />
              </div>

              <Separator />

              {/* Keyframes (placeholder for now) */}
              <div className="space-y-4">
                <h4 className="font-semibold">Keyframes</h4>
                <div className="text-sm text-muted-foreground border border-dashed rounded-lg p-4 text-center">
                  Keyframe editor coming soon... ({selectedAnimation.keyframes.length} keyframes configured)
                </div>
              </div>
            </ScrollArea>
          </>
        ) : (
          <div className="flex-1 flex items-center justify-center text-muted-foreground">
            <div className="text-center">
              <p>Select an animation to edit</p>
              <p className="text-sm mt-1">or create a new one</p>
            </div>
          </div>
        )}
      </div>
    </div>
  )
}
