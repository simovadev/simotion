"use client"

import { useState } from "react"
import { Target, Camera3DTarget, Product3DTarget, Light3DTarget, HTMLTarget, TargetType } from "../../lib/types/animation-v2"
import { Button } from "../ui/button"
import { Label } from "../ui/label"
import { Input } from "../ui/input"
import { Select, SelectContent, SelectItem, SelectTrigger, SelectValue } from "../ui/select"
import { Checkbox } from "../ui/checkbox"
import { Plus, Trash2 } from "lucide-react"

interface TargetEditorProps {
  targets: Target[]
  onChange: (targets: Target[]) => void
  availableProducts?: string[]
  availableLights?: string[]
}

export function TargetEditor({
  targets,
  onChange,
  availableProducts = [],
  availableLights = [],
}: TargetEditorProps) {
  const [selectedType, setSelectedType] = useState<TargetType>("camera3d")

  const addTarget = () => {
    let newTarget: Target

    switch (selectedType) {
      case "camera3d":
        newTarget = {
          type: "camera3d",
          properties: ["position", "lookAt", "fov"],
        } as Camera3DTarget
        break
      case "product3d":
        newTarget = {
          type: "product3d",
          productId: availableProducts[0] || "product-1",
          properties: ["position", "rotation", "scale"],
        } as Product3DTarget
        break
      case "light3d":
        newTarget = {
          type: "light3d",
          lightId: availableLights[0] || "light-1",
          properties: ["position", "intensity", "color"],
        } as Light3DTarget
        break
      case "html":
        newTarget = {
          type: "html",
          selector: "",
          properties: ["opacity"],
        } as HTMLTarget
        break
    }

    onChange([...targets, newTarget])
  }

  const removeTarget = (index: number) => {
    onChange(targets.filter((_, i) => i !== index))
  }

  const updateTarget = (index: number, updates: Partial<Target>) => {
    const newTargets = [...targets]
    newTargets[index] = { ...newTargets[index], ...updates }
    onChange(newTargets)
  }

  return (
    <div className="space-y-4">
      <div className="flex items-center justify-between">
        <Label>Animation Targets ({targets.length})</Label>
        <div className="flex gap-2">
          <Select value={selectedType} onValueChange={(v) => setSelectedType(v as TargetType)}>
            <SelectTrigger className="w-[150px]">
              <SelectValue />
            </SelectTrigger>
            <SelectContent>
              <SelectItem value="camera3d">Camera 3D</SelectItem>
              <SelectItem value="product3d">Product 3D</SelectItem>
              <SelectItem value="light3d">Light 3D</SelectItem>
              <SelectItem value="html">HTML Element</SelectItem>
            </SelectContent>
          </Select>
          <Button onClick={addTarget} size="sm">
            <Plus className="w-4 h-4 mr-1" />
            Add Target
          </Button>
        </div>
      </div>

      <div className="space-y-3">
        {targets.length === 0 && (
          <div className="text-center py-8 text-muted-foreground border border-dashed rounded-lg">
            No targets configured. Add a target to begin.
          </div>
        )}

        {targets.map((target, index) => (
          <div key={index} className="border rounded-lg p-4 space-y-3">
            <div className="flex items-center justify-between">
              <div className="font-medium capitalize">{target.type.replace("3d", " 3D")}</div>
              <Button variant="ghost" size="sm" onClick={() => removeTarget(index)}>
                <Trash2 className="w-4 h-4 text-destructive" />
              </Button>
            </div>

            {target.type === "camera3d" && (
              <Camera3DTargetEditor
                target={target as Camera3DTarget}
                onChange={(updates) => updateTarget(index, updates)}
              />
            )}

            {target.type === "product3d" && (
              <Product3DTargetEditor
                target={target as Product3DTarget}
                availableProducts={availableProducts}
                onChange={(updates) => updateTarget(index, updates)}
              />
            )}

            {target.type === "light3d" && (
              <Light3DTargetEditor
                target={target as Light3DTarget}
                availableLights={availableLights}
                onChange={(updates) => updateTarget(index, updates)}
              />
            )}

            {target.type === "html" && (
              <HTMLTargetEditor
                target={target as HTMLTarget}
                onChange={(updates) => updateTarget(index, updates)}
              />
            )}
          </div>
        ))}
      </div>
    </div>
  )
}

// Camera 3D Target Editor
function Camera3DTargetEditor({
  target,
  onChange,
}: {
  target: Camera3DTarget
  onChange: (updates: Partial<Camera3DTarget>) => void
}) {
  const availableProperties: Camera3DTarget["properties"][number][] = ["position", "lookAt", "fov", "rotation"]

  const toggleProperty = (prop: Camera3DTarget["properties"][number]) => {
    const newProperties = target.properties.includes(prop)
      ? target.properties.filter((p) => p !== prop)
      : [...target.properties, prop]

    onChange({ properties: newProperties as Camera3DTarget["properties"] })
  }

  return (
    <div className="space-y-2">
      <Label className="text-sm">Animated Properties</Label>
      <div className="flex flex-wrap gap-2">
        {availableProperties.map((prop) => (
          <label key={prop} className="flex items-center space-x-2 cursor-pointer">
            <Checkbox checked={target.properties.includes(prop)} onCheckedChange={() => toggleProperty(prop)} />
            <span className="text-sm capitalize">{prop}</span>
          </label>
        ))}
      </div>
    </div>
  )
}

// Product 3D Target Editor
function Product3DTargetEditor({
  target,
  availableProducts,
  onChange,
}: {
  target: Product3DTarget
  availableProducts: string[]
  onChange: (updates: Partial<Product3DTarget>) => void
}) {
  const availableProperties: Product3DTarget["properties"][number][] = ["position", "rotation", "scale", "visible"]

  const toggleProperty = (prop: Product3DTarget["properties"][number]) => {
    const newProperties = target.properties.includes(prop)
      ? target.properties.filter((p) => p !== prop)
      : [...target.properties, prop]

    onChange({ properties: newProperties as Product3DTarget["properties"] })
  }

  return (
    <div className="space-y-3">
      <div className="space-y-2">
        <Label className="text-sm">Product ID</Label>
        {availableProducts.length > 0 ? (
          <Select value={target.productId} onValueChange={(v) => onChange({ productId: v })}>
            <SelectTrigger>
              <SelectValue />
            </SelectTrigger>
            <SelectContent>
              {availableProducts.map((id) => (
                <SelectItem key={id} value={id}>
                  {id}
                </SelectItem>
              ))}
            </SelectContent>
          </Select>
        ) : (
          <Input value={target.productId} onChange={(e) => onChange({ productId: e.target.value })} />
        )}
      </div>

      <div className="space-y-2">
        <Label className="text-sm">Animated Properties</Label>
        <div className="flex flex-wrap gap-2">
          {availableProperties.map((prop) => (
            <label key={prop} className="flex items-center space-x-2 cursor-pointer">
              <Checkbox checked={target.properties.includes(prop)} onCheckedChange={() => toggleProperty(prop)} />
              <span className="text-sm capitalize">{prop}</span>
            </label>
          ))}
        </div>
      </div>
    </div>
  )
}

// Light 3D Target Editor
function Light3DTargetEditor({
  target,
  availableLights,
  onChange,
}: {
  target: Light3DTarget
  availableLights: string[]
  onChange: (updates: Partial<Light3DTarget>) => void
}) {
  const availableProperties: Light3DTarget["properties"][number][] = ["position", "intensity", "color", "visible"]

  const toggleProperty = (prop: Light3DTarget["properties"][number]) => {
    const newProperties = target.properties.includes(prop)
      ? target.properties.filter((p) => p !== prop)
      : [...target.properties, prop]

    onChange({ properties: newProperties as Light3DTarget["properties"] })
  }

  return (
    <div className="space-y-3">
      <div className="space-y-2">
        <Label className="text-sm">Light ID</Label>
        {availableLights.length > 0 ? (
          <Select value={target.lightId} onValueChange={(v) => onChange({ lightId: v })}>
            <SelectTrigger>
              <SelectValue />
            </SelectTrigger>
            <SelectContent>
              {availableLights.map((id) => (
                <SelectItem key={id} value={id}>
                  {id}
                </SelectItem>
              ))}
            </SelectContent>
          </Select>
        ) : (
          <Input value={target.lightId} onChange={(e) => onChange({ lightId: e.target.value })} />
        )}
      </div>

      <div className="space-y-2">
        <Label className="text-sm">Animated Properties</Label>
        <div className="flex flex-wrap gap-2">
          {availableProperties.map((prop) => (
            <label key={prop} className="flex items-center space-x-2 cursor-pointer">
              <Checkbox checked={target.properties.includes(prop)} onCheckedChange={() => toggleProperty(prop)} />
              <span className="text-sm capitalize">{prop}</span>
            </label>
          ))}
        </div>
      </div>
    </div>
  )
}

// HTML Target Editor
function HTMLTargetEditor({
  target,
  onChange,
}: {
  target: HTMLTarget
  onChange: (updates: Partial<HTMLTarget>) => void
}) {
  const availableProperties: HTMLTarget["properties"][number][] = [
    "positionX",
    "positionY",
    "opacity",
    "scale",
    "scaleX",
    "scaleY",
    "rotation",
    "backgroundColor",
    "color",
  ]

  const toggleProperty = (prop: HTMLTarget["properties"][number]) => {
    const newProperties = target.properties.includes(prop)
      ? target.properties.filter((p) => p !== prop)
      : [...target.properties, prop]

    onChange({ properties: newProperties as HTMLTarget["properties"] })
  }

  return (
    <div className="space-y-3">
      <div className="space-y-2">
        <Label className="text-sm">CSS Selector</Label>
        <Input
          placeholder=".element, #id, [data-attribute]"
          value={target.selector}
          onChange={(e) => onChange({ selector: e.target.value })}
        />
      </div>

      <div className="space-y-2">
        <Label className="text-sm">Animated Properties</Label>
        <div className="grid grid-cols-2 gap-2">
          {availableProperties.map((prop) => (
            <label key={prop} className="flex items-center space-x-2 cursor-pointer">
              <Checkbox checked={target.properties.includes(prop)} onCheckedChange={() => toggleProperty(prop)} />
              <span className="text-sm">{prop}</span>
            </label>
          ))}
        </div>
      </div>
    </div>
  )
}
