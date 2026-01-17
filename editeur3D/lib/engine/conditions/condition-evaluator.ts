/**
 * Condition Evaluators - Runtime evaluation of animation conditions
 *
 * Evaluates conditions to determine if animations should run
 */

import {
  Condition,
  ViewportCondition,
  ScrollDirectionCondition,
  ElementVisibleCondition,
  CustomCondition,
} from "../../types/animation-v2"

// ============================================================================
// Condition Evaluator
// ============================================================================

export class ConditionEvaluator {
  private lastScrollY: number = 0
  private scrollDirection: "up" | "down" | "none" = "none"
  private visibilityObserver: IntersectionObserver | null = null
  private visibleElements: Set<string> = new Set()

  constructor() {
    this.setupScrollTracking()
    this.setupVisibilityTracking()
  }

  /**
   * Evaluate all conditions for an animation
   */
  evaluateAll(conditions: Condition[] | undefined): boolean {
    if (!conditions || conditions.length === 0) {
      return true
    }

    return conditions.every((condition) => this.evaluate(condition))
  }

  /**
   * Evaluate a single condition
   */
  evaluate(condition: Condition): boolean {
    switch (condition.type) {
      case "viewport":
        return this.evaluateViewport(condition)
      case "scroll_direction":
        return this.evaluateScrollDirection(condition)
      case "element_visible":
        return this.evaluateElementVisible(condition)
      case "custom":
        return this.evaluateCustom(condition)
      default:
        return true
    }
  }

  /**
   * Viewport Condition - Check window size
   */
  private evaluateViewport(condition: ViewportCondition): boolean {
    const width = window.innerWidth
    const height = window.innerHeight

    if (condition.minWidth !== undefined && width < condition.minWidth) {
      return false
    }

    if (condition.maxWidth !== undefined && width > condition.maxWidth) {
      return false
    }

    if (condition.minHeight !== undefined && height < condition.minHeight) {
      return false
    }

    if (condition.maxHeight !== undefined && height > condition.maxHeight) {
      return false
    }

    return true
  }

  /**
   * Scroll Direction Condition - Check scroll direction
   */
  private evaluateScrollDirection(condition: ScrollDirectionCondition): boolean {
    if (this.scrollDirection === "none") {
      return true // No scroll yet, allow animation
    }

    return this.scrollDirection === condition.direction
  }

  /**
   * Element Visible Condition - Check if element is in viewport
   */
  private evaluateElementVisible(condition: ElementVisibleCondition): boolean {
    // Check if we're tracking this element
    if (this.visibleElements.has(condition.elementSelector)) {
      return true
    }

    // Fallback: Manual check using getBoundingClientRect
    const element = document.querySelector(condition.elementSelector)
    if (!element) {
      console.warn(`[ConditionEvaluator] Element not found: ${condition.elementSelector}`)
      return false
    }

    const rect = element.getBoundingClientRect()
    const threshold = condition.visibilityThreshold ?? 0.5

    const viewportHeight = window.innerHeight
    const viewportWidth = window.innerWidth

    // Check if element is in viewport
    const inViewport =
      rect.top < viewportHeight &&
      rect.bottom > 0 &&
      rect.left < viewportWidth &&
      rect.right > 0

    if (!inViewport) {
      return false
    }

    // Calculate visibility ratio
    const elementHeight = rect.height
    const visibleHeight = Math.min(rect.bottom, viewportHeight) - Math.max(rect.top, 0)
    const visibleRatio = visibleHeight / elementHeight

    return visibleRatio >= threshold
  }

  /**
   * Custom Condition - Execute custom JavaScript
   */
  private evaluateCustom(condition: CustomCondition): boolean {
    try {
      // Create function from string and execute
      const fn = new Function(`return (${condition.conditionFunction})()`)
      const result = fn()
      return Boolean(result)
    } catch (error) {
      console.error("[ConditionEvaluator] Custom condition error:", error)
      return false
    }
  }

  // ==========================================================================
  // Setup & Tracking
  // ==========================================================================

  /**
   * Setup scroll direction tracking
   */
  private setupScrollTracking() {
    let ticking = false

    const updateScrollDirection = () => {
      const currentScrollY = window.scrollY

      if (currentScrollY > this.lastScrollY) {
        this.scrollDirection = "down"
      } else if (currentScrollY < this.lastScrollY) {
        this.scrollDirection = "up"
      } else {
        this.scrollDirection = "none"
      }

      this.lastScrollY = currentScrollY
      ticking = false
    }

    window.addEventListener("scroll", () => {
      if (!ticking) {
        window.requestAnimationFrame(updateScrollDirection)
        ticking = true
      }
    }, { passive: true })
  }

  /**
   * Setup visibility tracking using Intersection Observer
   */
  private setupVisibilityTracking() {
    if (typeof IntersectionObserver === "undefined") {
      console.warn("[ConditionEvaluator] IntersectionObserver not supported")
      return
    }

    this.visibilityObserver = new IntersectionObserver(
      (entries) => {
        entries.forEach((entry) => {
          const selector = this.getElementSelector(entry.target)
          if (entry.isIntersecting) {
            this.visibleElements.add(selector)
          } else {
            this.visibleElements.delete(selector)
          }
        })
      },
      {
        threshold: [0, 0.25, 0.5, 0.75, 1],
        rootMargin: "0px",
      }
    )
  }

  /**
   * Observe an element for visibility
   */
  observeElement(selector: string): void {
    if (!this.visibilityObserver) return

    const element = document.querySelector(selector)
    if (element) {
      this.visibilityObserver.observe(element)
    }
  }

  /**
   * Stop observing an element
   */
  unobserveElement(selector: string): void {
    if (!this.visibilityObserver) return

    const element = document.querySelector(selector)
    if (element) {
      this.visibilityObserver.unobserve(element)
    }

    this.visibleElements.delete(selector)
  }

  /**
   * Get a CSS selector for an element
   */
  private getElementSelector(element: Element): string {
    // Use ID if available
    if (element.id) {
      return `#${element.id}`
    }

    // Use class if available
    if (element.className) {
      const classes = Array.from(element.classList).join(".")
      return `.${classes}`
    }

    // Fallback to tag name
    return element.tagName.toLowerCase()
  }

  /**
   * Cleanup
   */
  dispose(): void {
    if (this.visibilityObserver) {
      this.visibilityObserver.disconnect()
      this.visibilityObserver = null
    }

    this.visibleElements.clear()
  }

  /**
   * Get current scroll direction
   */
  getScrollDirection(): "up" | "down" | "none" {
    return this.scrollDirection
  }

  /**
   * Check if element is currently visible
   */
  isElementVisible(selector: string): boolean {
    return this.visibleElements.has(selector)
  }
}

// ============================================================================
// Helper Functions
// ============================================================================

/**
 * Check if conditions are met for responsive design
 */
export function isDesktop(): boolean {
  return window.innerWidth >= 1024
}

export function isTablet(): boolean {
  return window.innerWidth >= 768 && window.innerWidth < 1024
}

export function isMobile(): boolean {
  return window.innerWidth < 768
}

/**
 * Get viewport size category
 */
export function getViewportCategory(): "mobile" | "tablet" | "desktop" {
  if (isMobile()) return "mobile"
  if (isTablet()) return "tablet"
  return "desktop"
}
