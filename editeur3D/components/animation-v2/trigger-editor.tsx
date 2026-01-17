"use client"

import { useState } from "react"
import { Animation, AnimationType, ScrollTrigger, EventTrigger, TimelineTrigger } from "../../lib/types/animation-v2"
import { Button } from "../ui/button"
import { Label } from "../ui/label"
import { Input } from "../ui/input"
import { Select, SelectContent, SelectItem, SelectTrigger, SelectValue } from "../ui/select"
import { Checkbox } from "../ui/checkbox"
import { Tabs, TabsContent, TabsList, TabsTrigger } from "../ui/tabs"

interface TriggerEditorProps {
  animation: Animation
  onChange: (updates: Partial<Animation>) => void
}

export function TriggerEditor({ animation, onChange }: TriggerEditorProps) {
  const [selectedType, setSelectedType] = useState<AnimationType>(animation.type)

  const handleTypeChange = (type: AnimationType) => {
    setSelectedType(type)

    // Create appropriate trigger based on type
    let trigger: ScrollTrigger | EventTrigger | TimelineTrigger

    switch (type) {
      case "scroll":
        trigger = {
          type: "scroll",
          scrollRange: [0, 1],
        }
        break
      case "event":
        trigger = {
          type: "event",
          eventType: "click",
          selector: "",
        }
        break
      case "timeline":
        trigger = {
          type: "timeline",
          autoPlay: true,
          startTime: 0,
          duration: 1000,
        }
        break
    }

    onChange({ type, trigger })
  }

  return (
    <div className="space-y-4">
      <div className="space-y-2">
        <Label>Animation Type</Label>
        <Tabs value={selectedType} onValueChange={handleTypeChange as any}>
          <TabsList className="grid w-full grid-cols-3">
            <TabsTrigger value="scroll">Scroll</TabsTrigger>
            <TabsTrigger value="event">Event</TabsTrigger>
            <TabsTrigger value="timeline">Timeline</TabsTrigger>
          </TabsList>

          <TabsContent value="scroll" className="space-y-4 mt-4">
            <ScrollTriggerEditor
              trigger={animation.trigger as ScrollTrigger}
              onChange={(updates) => onChange({ trigger: { ...animation.trigger, ...updates } })}
            />
          </TabsContent>

          <TabsContent value="event" className="space-y-4 mt-4">
            <EventTriggerEditor
              trigger={animation.trigger as EventTrigger}
              onChange={(updates) => onChange({ trigger: { ...animation.trigger, ...updates } })}
            />
          </TabsContent>

          <TabsContent value="timeline" className="space-y-4 mt-4">
            <TimelineTriggerEditor
              trigger={animation.trigger as TimelineTrigger}
              onChange={(updates) => onChange({ trigger: { ...animation.trigger, ...updates } })}
            />
          </TabsContent>
        </Tabs>
      </div>
    </div>
  )
}

// Scroll Trigger Editor
function ScrollTriggerEditor({
  trigger,
  onChange,
}: {
  trigger: ScrollTrigger
  onChange: (updates: Partial<ScrollTrigger>) => void
}) {
  return (
    <div className="space-y-4">
      <div className="grid grid-cols-2 gap-4">
        <div className="space-y-2">
          <Label>Start Position (%)</Label>
          <Input
            type="number"
            min="0"
            max="100"
            value={trigger.scrollRange[0] * 100}
            onChange={(e) =>
              onChange({
                scrollRange: [Number(e.target.value) / 100, trigger.scrollRange[1]],
              })
            }
          />
        </div>
        <div className="space-y-2">
          <Label>End Position (%)</Label>
          <Input
            type="number"
            min="0"
            max="100"
            value={trigger.scrollRange[1] * 100}
            onChange={(e) =>
              onChange({
                scrollRange: [trigger.scrollRange[0], Number(e.target.value) / 100],
              })
            }
          />
        </div>
      </div>
      <p className="text-sm text-muted-foreground">
        Animation plays from {trigger.scrollRange[0] * 100}% to {trigger.scrollRange[1] * 100}% of scroll
      </p>
    </div>
  )
}

// Event Trigger Editor
function EventTriggerEditor({
  trigger,
  onChange,
}: {
  trigger: EventTrigger
  onChange: (updates: Partial<EventTrigger>) => void
}) {
  return (
    <div className="space-y-4">
      <div className="space-y-2">
        <Label>Event Type</Label>
        <Select
          value={trigger.eventType}
          onValueChange={(value) => onChange({ eventType: value as EventTrigger["eventType"] })}
        >
          <SelectTrigger>
            <SelectValue />
          </SelectTrigger>
          <SelectContent>
            <SelectItem value="click">Click</SelectItem>
            <SelectItem value="hover">Hover (deprecated - use mouseenter)</SelectItem>
            <SelectItem value="mouseenter">Mouse Enter</SelectItem>
            <SelectItem value="mouseleave">Mouse Leave</SelectItem>
            <SelectItem value="load">Page Load</SelectItem>
            <SelectItem value="custom">Custom Event</SelectItem>
          </SelectContent>
        </Select>
      </div>

      {trigger.eventType !== "load" && (
        <div className="space-y-2">
          <Label>CSS Selector</Label>
          <Input
            placeholder=".button, #hero, [data-animate]"
            value={trigger.selector || ""}
            onChange={(e) => onChange({ selector: e.target.value })}
          />
          <p className="text-xs text-muted-foreground">
            Target element(s) for this event. Leave empty for window-level events.
          </p>
        </div>
      )}

      {trigger.eventType === "custom" && (
        <div className="space-y-2">
          <Label>Custom Event Name</Label>
          <Input
            placeholder="myCustomEvent"
            value={trigger.customEventName || ""}
            onChange={(e) => onChange({ customEventName: e.target.value })}
          />
        </div>
      )}

      <div className="flex items-center space-x-2">
        <Checkbox
          id="preventDefault"
          checked={trigger.preventDefault || false}
          onCheckedChange={(checked) => onChange({ preventDefault: checked as boolean })}
        />
        <Label htmlFor="preventDefault" className="cursor-pointer">
          Prevent default browser behavior
        </Label>
      </div>
    </div>
  )
}

// Timeline Trigger Editor
function TimelineTriggerEditor({
  trigger,
  onChange,
}: {
  trigger: TimelineTrigger
  onChange: (updates: Partial<TimelineTrigger>) => void
}) {
  return (
    <div className="space-y-4">
      <div className="flex items-center space-x-2">
        <Checkbox
          id="autoPlay"
          checked={trigger.autoPlay}
          onCheckedChange={(checked) => onChange({ autoPlay: checked as boolean })}
        />
        <Label htmlFor="autoPlay" className="cursor-pointer">
          Auto-play on page load
        </Label>
      </div>

      <div className="grid grid-cols-2 gap-4">
        <div className="space-y-2">
          <Label>Start Delay (ms)</Label>
          <Input
            type="number"
            min="0"
            step="100"
            value={trigger.startTime}
            onChange={(e) => onChange({ startTime: Number(e.target.value) })}
          />
        </div>
        <div className="space-y-2">
          <Label>Duration (ms)</Label>
          <Input
            type="number"
            min="100"
            step="100"
            value={trigger.duration}
            onChange={(e) => onChange({ duration: Number(e.target.value) })}
          />
        </div>
      </div>

      <div className="flex items-center space-x-2">
        <Checkbox
          id="loop"
          checked={trigger.loop || false}
          onCheckedChange={(checked) => onChange({ loop: checked as boolean })}
        />
        <Label htmlFor="loop" className="cursor-pointer">
          Loop animation
        </Label>
      </div>

      {trigger.loop && (
        <div className="space-y-2">
          <Label>Loop Count (0 = infinite)</Label>
          <Input
            type="number"
            min="0"
            value={trigger.loopCount || 0}
            onChange={(e) => onChange({ loopCount: Number(e.target.value) })}
          />
        </div>
      )}

      <p className="text-sm text-muted-foreground">
        {trigger.autoPlay
          ? `Animation will start ${trigger.startTime}ms after page load`
          : "Animation requires manual trigger"}
        {trigger.loop && " and will loop " + (trigger.loopCount || "infinitely")}
      </p>
    </div>
  )
}
