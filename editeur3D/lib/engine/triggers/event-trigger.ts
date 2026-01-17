/**
 * EventTrigger - Manages event-based animation triggers
 *
 * Handles click, hover, mouseenter, mouseleave, load, and custom events
 */

import { Animation, EventTrigger } from "../../types/animation-v2"

export interface EventTriggerConfig {
  animation: Animation
  trigger: EventTrigger
  onPlay: (animationId: string) => void
}

export class EventTriggerManager {
  private listeners: Map<string, EventListenerInfo[]> = new Map()
  private loadHandlers: Set<() => void> = new Set()

  /**
   * Setup an event trigger for an animation
   */
  setup(config: EventTriggerConfig): void {
    const { animation, trigger, onPlay } = config

    // Handle load event (no selector needed)
    if (trigger.eventType === "load" && !trigger.selector) {
      const handler = () => onPlay(animation.id)

      if (document.readyState === "complete") {
        // Already loaded
        setTimeout(() => handler(), 0)
      } else {
        window.addEventListener("load", handler, { once: true })
        this.loadHandlers.add(handler)
      }
      return
    }

    // Handle events with selectors
    if (!trigger.selector) {
      console.warn(`[EventTrigger] No selector provided for ${trigger.eventType} event`)
      return
    }

    const elements = document.querySelectorAll(trigger.selector)

    if (elements.length === 0) {
      console.warn(`[EventTrigger] No elements found for selector: ${trigger.selector}`)
      return
    }

    const eventType = trigger.eventType === "custom" && trigger.customEventName
      ? trigger.customEventName
      : trigger.eventType

    elements.forEach((element) => {
      const handler = (event: Event) => {
        if (trigger.preventDefault) {
          event.preventDefault()
        }
        onPlay(animation.id)
      }

      element.addEventListener(eventType, handler)

      // Store for cleanup
      const key = animation.id
      if (!this.listeners.has(key)) {
        this.listeners.set(key, [])
      }

      this.listeners.get(key)!.push({
        element,
        eventType,
        handler,
      })
    })

    console.log(
      `[EventTrigger] Setup ${eventType} on ${elements.length} element(s) for animation: ${animation.name}`
    )
  }

  /**
   * Cleanup a specific animation's event listeners
   */
  cleanup(animationId: string): void {
    const listeners = this.listeners.get(animationId)
    if (!listeners) return

    listeners.forEach(({ element, eventType, handler }) => {
      element.removeEventListener(eventType, handler)
    })

    this.listeners.delete(animationId)
  }

  /**
   * Cleanup all event listeners
   */
  cleanupAll(): void {
    this.listeners.forEach((listeners, animationId) => {
      this.cleanup(animationId)
    })
    this.listeners.clear()

    // Cleanup load handlers
    this.loadHandlers.forEach((handler) => {
      window.removeEventListener("load", handler)
    })
    this.loadHandlers.clear()
  }

  /**
   * Re-scan and setup triggers (useful when DOM changes)
   */
  rescan(configs: EventTriggerConfig[]): void {
    this.cleanupAll()
    configs.forEach((config) => this.setup(config))
  }
}

interface EventListenerInfo {
  element: Element
  eventType: string
  handler: EventListener
}
