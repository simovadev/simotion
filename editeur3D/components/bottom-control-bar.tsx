"use client"

import { Button } from "@/components/ui/button"
import { Slider } from "@/components/ui/slider"
import { Badge } from "@/components/ui/badge"
import { Play, Pause, Save, Download, Menu } from "lucide-react"
import type { AnimationTriggerMode } from "./animation-editor"
import { cn } from "@/lib/utils"

interface BottomControlBarProps {
  currentScroll: number
  onScrollChange: (scroll: number) => void
  isPlaying: boolean
  onIsPlayingChange: (playing: boolean) => void
  timelineFilter: AnimationTriggerMode
  onTimelineFilterChange: (filter: AnimationTriggerMode) => void
  onSave: () => void
  onExport: () => void
  sidePanelOpen: boolean
  onToggleSidePanel: () => void
  timelineMaxDuration?: number
}

const TRIGGER_MODE_LABELS: Record<AnimationTriggerMode, string> = {
  scroll: "Scroll",
  time: "Temps",
  loop: "Loop",
  viewport: "Viewport",
  click: "Click",
  hover: "Hover"
}

export function BottomControlBar({
  currentScroll,
  onScrollChange,
  isPlaying,
  onIsPlayingChange,
  timelineFilter,
  onTimelineFilterChange,
  onSave,
  onExport,
  sidePanelOpen,
  onToggleSidePanel,
  timelineMaxDuration = 10
}: BottomControlBarProps) {
  const formatProgress = (progress: number, mode: AnimationTriggerMode): string => {
    switch(mode) {
      case 'scroll':
      case 'viewport':
        return `${(progress * 100).toFixed(1)}%`
      case 'time':
      case 'loop':
        return `${(progress * timelineMaxDuration).toFixed(1)}s`
      case 'hover':
      case 'click':
        return progress < 0.5 ? 'Avant' : 'Après'
      default:
        return `${(progress * 100).toFixed(1)}%`
    }
  }

  return (
    <div className={cn(
      "fixed bottom-0 left-1/2 -translate-x-1/2 z-[100]",
      "w-[95%] sm:w-[90%] max-w-[1200px]",
      "mb-3 sm:mb-5",
      "px-2 sm:px-0"
    )}>
      <div className={cn(
        // iOS Ultra Material
        "backdrop-blur-[24px] saturate-[180%]",
        "bg-white/[0.08] dark:bg-white/[0.10]",
        "border border-white/20",
        "shadow-[0_8px_32px_rgba(0,0,0,0.12)]",
        "shadow-[inset_0_1px_0_rgba(255,255,255,0.15)]",
        "rounded-t-2xl sm:rounded-t-3xl",
        "p-3 sm:p-4",
        "transition-all duration-[450ms] cubic-bezier(0.16,1,0.3,1)",
        "text-white"
      )}>
        <div className="flex items-center gap-2 sm:gap-4">
          {/* Play/Pause - iOS style button */}
          <Button
            variant="ghost"
            size="icon"
            className={cn(
              "h-8 w-8 sm:h-9 sm:w-9 shrink-0",
              "hover:scale-105 active:scale-95",
              "transition-all duration-[450ms] cubic-bezier(0.16,1,0.3,1)",
              "text-white/90 hover:text-white hover:bg-white/20"
            )}
            onClick={() => onIsPlayingChange(!isPlaying)}
          >
            {isPlaying ?
              <Pause className="w-4 h-4 sm:w-5 sm:h-5" /> :
              <Play className="w-4 h-4 sm:w-5 sm:h-5" />
            }
          </Button>

          {/* Mode filters - Responsive avec wrap mobile */}
          <div className={cn(
            "flex gap-1 overflow-x-auto sm:overflow-x-visible",
            "flex-nowrap sm:flex-wrap",
            "scrollbar-hide flex-1"
          )}>
            {Object.entries(TRIGGER_MODE_LABELS).map(([mode, label]) => (
              <Badge
                key={mode}
                variant={timelineFilter === mode ? "default" : "outline"}
                className={cn(
                  "cursor-pointer whitespace-nowrap",
                  "text-[10px] sm:text-xs",
                  "px-2 py-0.5 sm:px-3 sm:py-1",
                  "font-semibold tracking-tight",
                  "hover:scale-105 active:scale-95",
                  "transition-all duration-[450ms] cubic-bezier(0.16,1,0.3,1)",
                  timelineFilter === mode && "bg-blue-500 text-white shadow-lg"
                )}
                onClick={() => onTimelineFilterChange(mode as AnimationTriggerMode)}
              >
                {label}
              </Badge>
            ))}
          </div>

          {/* Timeline slider - Hidden on mobile, visible sm+ */}
          <div className="hidden sm:flex flex-1 items-center gap-3 min-w-0">
            <Slider
              value={[currentScroll * 100]}
              onValueChange={(values) => onScrollChange(values[0] / 100)}
              min={0}
              max={100}
              step={0.1}
              className={cn(
                "flex-1",
                isPlaying && "timeline-playing"
              )}
            />
            <span className={cn(
              "text-xs font-mono w-14 sm:w-16 text-right shrink-0",
              "text-white/90 font-semibold tracking-tight"
            )}>
              {formatProgress(currentScroll, timelineFilter)}
            </span>
          </div>

          {/* Actions - iOS style */}
          <div className="flex gap-1.5 sm:gap-2 shrink-0">
            <Button
              variant="ghost"
              size="icon"
              className={cn(
                "h-8 w-8 sm:h-9 sm:w-9",
                "hover:scale-105 active:scale-95",
                "transition-all duration-[450ms] cubic-bezier(0.16,1,0.3,1)",
                "text-white/80 hover:text-white hover:bg-white/15"
              )}
              onClick={onSave}
              title="Sauvegarder"
            >
              <Save className="w-4 h-4" />
            </Button>
            <Button
              variant="ghost"
              size="icon"
              className={cn(
                "h-8 w-8 sm:h-9 sm:w-9",
                "hover:scale-105 active:scale-95",
                "transition-all duration-[450ms] cubic-bezier(0.16,1,0.3,1)",
                "text-white/80 hover:text-white hover:bg-white/15"
              )}
              onClick={onExport}
              title="Exporter"
            >
              <Download className="w-4 h-4" />
            </Button>
            <Button
              variant={sidePanelOpen ? "default" : "ghost"}
              size="icon"
              className={cn(
                "h-8 w-8 sm:h-9 sm:w-9",
                "hover:scale-105 active:scale-95",
                "transition-all duration-[450ms] cubic-bezier(0.16,1,0.3,1)",
                sidePanelOpen
                  ? "bg-blue-500 text-white shadow-lg"
                  : "text-white/80 hover:text-white hover:bg-white/15"
              )}
              onClick={onToggleSidePanel}
              title="Panneau latéral"
            >
              <Menu className="w-4 h-4" />
            </Button>
          </div>
        </div>
      </div>
    </div>
  )
}
