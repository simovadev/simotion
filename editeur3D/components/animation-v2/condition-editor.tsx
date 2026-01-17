"use client"

import { useState } from "react"
import {
  Condition,
  ViewportCondition,
  ScrollDirectionCondition,
  ElementVisibleCondition,
  CustomCondition,
} from "../../lib/types/animation-v2"
import { Button } from "../ui/button"
import { Label } from "../ui/label"
import { Input } from "../ui/input"
import { Select, SelectContent, SelectItem, SelectTrigger, SelectValue } from "../ui/select"
import { Plus, Trash2, Monitor, ArrowDown, Eye, Code } from "lucide-react"

interface ConditionEditorProps {
  conditions: Condition[]
  onChange: (conditions: Condition[]) => void
}

export function ConditionEditor({ conditions, onChange }: ConditionEditorProps) {
  const [selectedType, setSelectedType] = useState<Condition["type"]>("viewport")

  const addCondition = () => {
    let newCondition: Condition

    switch (selectedType) {
      case "viewport":
        newCondition = {
          type: "viewport",
          minWidth: 768,
        } as ViewportCondition
        break
      case "scroll_direction":
        newCondition = {
          type: "scroll_direction",
          direction: "down",
        } as ScrollDirectionCondition
        break
      case "element_visible":
        newCondition = {
          type: "element_visible",
          elementSelector: "",
          visibilityThreshold: 0.5,
        } as ElementVisibleCondition
        break
      case "custom":
        newCondition = {
          type: "custom",
          conditionFunction: "() => true",
        } as CustomCondition
        break
    }

    onChange([...conditions, newCondition])
  }

  const removeCondition = (index: number) => {
    onChange(conditions.filter((_, i) => i !== index))
  }

  const updateCondition = (index: number, updates: Partial<Condition>) => {
    const newConditions = [...conditions]
    newConditions[index] = { ...newConditions[index], ...updates }
    onChange(newConditions)
  }

  return (
    <div className="space-y-4">
      <div className="flex items-center justify-between">
        <Label>Conditions ({conditions.length})</Label>
        <div className="flex gap-2">
          <Select value={selectedType} onValueChange={(v) => setSelectedType(v as Condition["type"])}>
            <SelectTrigger className="w-[160px]">
              <SelectValue />
            </SelectTrigger>
            <SelectContent>
              <SelectItem value="viewport">
                <div className="flex items-center gap-2">
                  <Monitor className="w-4 h-4" />
                  <span>Viewport Size</span>
                </div>
              </SelectItem>
              <SelectItem value="scroll_direction">
                <div className="flex items-center gap-2">
                  <ArrowDown className="w-4 h-4" />
                  <span>Scroll Direction</span>
                </div>
              </SelectItem>
              <SelectItem value="element_visible">
                <div className="flex items-center gap-2">
                  <Eye className="w-4 h-4" />
                  <span>Element Visible</span>
                </div>
              </SelectItem>
              <SelectItem value="custom">
                <div className="flex items-center gap-2">
                  <Code className="w-4 h-4" />
                  <span>Custom JS</span>
                </div>
              </SelectItem>
            </SelectContent>
          </Select>
          <Button onClick={addCondition} size="sm">
            <Plus className="w-4 h-4 mr-1" />
            Add
          </Button>
        </div>
      </div>

      {conditions.length === 0 && (
        <div className="text-center py-8 text-muted-foreground border border-dashed rounded-lg">
          No conditions set. Animation will always run.
        </div>
      )}

      <div className="space-y-3">
        {conditions.map((condition, index) => (
          <div key={index} className="border rounded-lg p-4 space-y-3">
            <div className="flex items-center justify-between">
              <div className="flex items-center gap-2">
                {condition.type === "viewport" && <Monitor className="w-4 h-4" />}
                {condition.type === "scroll_direction" && <ArrowDown className="w-4 h-4" />}
                {condition.type === "element_visible" && <Eye className="w-4 h-4" />}
                {condition.type === "custom" && <Code className="w-4 h-4" />}
                <span className="font-medium capitalize">{condition.type.replace("_", " ")}</span>
              </div>
              <Button variant="ghost" size="sm" onClick={() => removeCondition(index)}>
                <Trash2 className="w-4 h-4 text-destructive" />
              </Button>
            </div>

            {condition.type === "viewport" && (
              <ViewportConditionEditor
                condition={condition as ViewportCondition}
                onChange={(updates) => updateCondition(index, updates)}
              />
            )}

            {condition.type === "scroll_direction" && (
              <ScrollDirectionConditionEditor
                condition={condition as ScrollDirectionCondition}
                onChange={(updates) => updateCondition(index, updates)}
              />
            )}

            {condition.type === "element_visible" && (
              <ElementVisibleConditionEditor
                condition={condition as ElementVisibleCondition}
                onChange={(updates) => updateCondition(index, updates)}
              />
            )}

            {condition.type === "custom" && (
              <CustomConditionEditor
                condition={condition as CustomCondition}
                onChange={(updates) => updateCondition(index, updates)}
              />
            )}
          </div>
        ))}
      </div>

      {conditions.length > 0 && (
        <p className="text-xs text-muted-foreground">
          All conditions must be met for the animation to run. Think of it as "AND" logic.
        </p>
      )}
    </div>
  )
}

// Viewport Condition Editor
function ViewportConditionEditor({
  condition,
  onChange,
}: {
  condition: ViewportCondition
  onChange: (updates: Partial<ViewportCondition>) => void
}) {
  return (
    <div className="space-y-3">
      <div className="grid grid-cols-2 gap-3">
        <div className="space-y-2">
          <Label className="text-sm">Min Width (px)</Label>
          <Input
            type="number"
            placeholder="768"
            value={condition.minWidth ?? ""}
            onChange={(e) => onChange({ minWidth: e.target.value ? Number(e.target.value) : undefined })}
          />
        </div>
        <div className="space-y-2">
          <Label className="text-sm">Max Width (px)</Label>
          <Input
            type="number"
            placeholder="1920"
            value={condition.maxWidth ?? ""}
            onChange={(e) => onChange({ maxWidth: e.target.value ? Number(e.target.value) : undefined })}
          />
        </div>
      </div>

      <div className="grid grid-cols-2 gap-3">
        <div className="space-y-2">
          <Label className="text-sm">Min Height (px)</Label>
          <Input
            type="number"
            placeholder="600"
            value={condition.minHeight ?? ""}
            onChange={(e) => onChange({ minHeight: e.target.value ? Number(e.target.value) : undefined })}
          />
        </div>
        <div className="space-y-2">
          <Label className="text-sm">Max Height (px)</Label>
          <Input
            type="number"
            placeholder="1080"
            value={condition.maxHeight ?? ""}
            onChange={(e) => onChange({ maxHeight: e.target.value ? Number(e.target.value) : undefined })}
          />
        </div>
      </div>

      <div className="text-xs text-muted-foreground space-y-1">
        <p>Common breakpoints:</p>
        <div className="flex gap-2 flex-wrap">
          <Button variant="outline" size="sm" onClick={() => onChange({ minWidth: 768 })}>
            Tablet+ (768px+)
          </Button>
          <Button variant="outline" size="sm" onClick={() => onChange({ minWidth: 1024 })}>
            Desktop+ (1024px+)
          </Button>
          <Button variant="outline" size="sm" onClick={() => onChange({ maxWidth: 767 })}>
            Mobile only (&lt;768px)
          </Button>
        </div>
      </div>
    </div>
  )
}

// Scroll Direction Condition Editor
function ScrollDirectionConditionEditor({
  condition,
  onChange,
}: {
  condition: ScrollDirectionCondition
  onChange: (updates: Partial<ScrollDirectionCondition>) => void
}) {
  return (
    <div className="space-y-2">
      <Label className="text-sm">Direction</Label>
      <Select value={condition.direction} onValueChange={(v) => onChange({ direction: v as "up" | "down" })}>
        <SelectTrigger>
          <SelectValue />
        </SelectTrigger>
        <SelectContent>
          <SelectItem value="down">Scrolling Down</SelectItem>
          <SelectItem value="up">Scrolling Up</SelectItem>
        </SelectContent>
      </Select>
      <p className="text-xs text-muted-foreground">
        Animation will only run when user is scrolling in this direction
      </p>
    </div>
  )
}

// Element Visible Condition Editor
function ElementVisibleConditionEditor({
  condition,
  onChange,
}: {
  condition: ElementVisibleCondition
  onChange: (updates: Partial<ElementVisibleCondition>) => void
}) {
  return (
    <div className="space-y-3">
      <div className="space-y-2">
        <Label className="text-sm">Element Selector</Label>
        <Input
          placeholder=".section, #hero, [data-observe]"
          value={condition.elementSelector}
          onChange={(e) => onChange({ elementSelector: e.target.value })}
        />
      </div>

      <div className="space-y-2">
        <Label className="text-sm">Visibility Threshold ({((condition.visibilityThreshold ?? 0.5) * 100).toFixed(0)}%)</Label>
        <Input
          type="range"
          min="0"
          max="1"
          step="0.1"
          value={condition.visibilityThreshold ?? 0.5}
          onChange={(e) => onChange({ visibilityThreshold: Number(e.target.value) })}
          className="w-full"
        />
        <div className="flex justify-between text-xs text-muted-foreground">
          <span>0% visible</span>
          <span>100% visible</span>
        </div>
      </div>

      <p className="text-xs text-muted-foreground">
        Animation runs only when this element is {((condition.visibilityThreshold ?? 0.5) * 100).toFixed(0)}% visible in viewport
      </p>
    </div>
  )
}

// Custom Condition Editor
function CustomConditionEditor({
  condition,
  onChange,
}: {
  condition: CustomCondition
  onChange: (updates: Partial<CustomCondition>) => void
}) {
  return (
    <div className="space-y-2">
      <Label className="text-sm">JavaScript Function</Label>
      <textarea
        className="w-full min-h-[100px] p-2 border rounded-md font-mono text-sm"
        placeholder="() => { return true; }"
        value={condition.conditionFunction}
        onChange={(e) => onChange({ conditionFunction: e.target.value })}
      />
      <p className="text-xs text-muted-foreground">
        Write a JavaScript function that returns true/false. Example: <code>() =&gt; window.innerWidth &gt; 1000</code>
      </p>
    </div>
  )
}
