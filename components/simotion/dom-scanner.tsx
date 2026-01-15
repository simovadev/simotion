"use client"

import { useState, useEffect, useCallback, useRef } from "react"
import type { ScannedElement } from "../animation-editor"

// Elements to exclude from scanning
const EXCLUDED_TAGS = new Set([
  'script', 'style', 'meta', 'link', 'head', 'title', 'noscript',
  'br', 'hr', 'wbr', 'col', 'colgroup', 'base', 'template'
])

// Elements that are typically not useful to animate
const EXCLUDED_SELECTORS = [
  '[data-simotion-ignore]',
  '.simotion-overlay',
  '.simotion-menu',
]

/**
 * Generates a stable CSS selector for an element
 * Priority: id > unique classes > nth-child path
 */
export function generateStableSelector(element: HTMLElement): string {
  // 1. If element has a unique ID
  if (element.id) {
    // Check if ID is unique in document
    const sameIdElements = document.querySelectorAll(`#${CSS.escape(element.id)}`)
    if (sameIdElements.length === 1) {
      return `#${CSS.escape(element.id)}`
    }
  }

  // 2. Try to find unique class combination
  if (element.classList.length > 0) {
    const classes = Array.from(element.classList)

    // Try single unique class first
    for (const cls of classes) {
      const selector = `.${CSS.escape(cls)}`
      if (document.querySelectorAll(selector).length === 1) {
        return selector
      }
    }

    // Try combination of tag + classes
    const tagName = element.tagName.toLowerCase()
    const classSelector = classes.map(c => `.${CSS.escape(c)}`).join('')
    const fullSelector = `${tagName}${classSelector}`
    if (document.querySelectorAll(fullSelector).length === 1) {
      return fullSelector
    }
  }

  // 3. Build nth-child path from root
  const path: string[] = []
  let current: HTMLElement | null = element

  while (current && current !== document.body && current.parentElement) {
    const parent = current.parentElement
    const siblings = Array.from(parent.children)
    const index = siblings.indexOf(current) + 1
    const tagName = current.tagName.toLowerCase()

    // Check if tag is unique among siblings
    const sameTagSiblings = siblings.filter(s => s.tagName.toLowerCase() === tagName)

    if (sameTagSiblings.length === 1) {
      path.unshift(tagName)
    } else {
      path.unshift(`${tagName}:nth-child(${index})`)
    }

    current = parent
  }

  return `body > ${path.join(' > ')}`
}

/**
 * Checks if an element should be included in scanning
 */
function shouldIncludeElement(element: HTMLElement): boolean {
  // Exclude by tag name
  if (EXCLUDED_TAGS.has(element.tagName.toLowerCase())) {
    return false
  }

  // Exclude invisible elements
  const style = window.getComputedStyle(element)
  if (style.display === 'none' || style.visibility === 'hidden') {
    return false
  }

  // Exclude elements with zero dimensions
  const rect = element.getBoundingClientRect()
  if (rect.width === 0 || rect.height === 0) {
    return false
  }

  // Exclude by selector patterns
  for (const selector of EXCLUDED_SELECTORS) {
    if (element.matches(selector)) {
      return false
    }
  }

  return true
}

/**
 * Scans the DOM and returns all animatable elements
 */
export function scanDOM(root: HTMLElement = document.body): ScannedElement[] {
  const elements: ScannedElement[] = []
  const allElements = root.querySelectorAll('*')

  allElements.forEach((el) => {
    if (!(el instanceof HTMLElement)) return
    if (!shouldIncludeElement(el)) return

    const scanned: ScannedElement = {
      element: el,
      selector: generateStableSelector(el),
      tagName: el.tagName.toLowerCase(),
      id: el.id || undefined,
      classes: Array.from(el.classList),
      boundingRect: el.getBoundingClientRect()
    }

    elements.push(scanned)
  })

  return elements
}

/**
 * Reconnects to a DOM element using its selector
 */
export function reconnectElement(selector: string): HTMLElement | null {
  try {
    const element = document.querySelector(selector)
    return element instanceof HTMLElement ? element : null
  } catch (e) {
    console.warn(`[Simotion] Failed to reconnect element with selector: ${selector}`, e)
    return null
  }
}

interface UseDOMScannerOptions {
  root?: HTMLElement
  continuous?: boolean // Watch for DOM changes
  debounceMs?: number
}

interface UseDOMScannerReturn {
  elements: ScannedElement[]
  scanning: boolean
  rescan: () => void
  lastScanTime: number | null
}

/**
 * React hook for DOM scanning with optional MutationObserver
 */
export function useDOMScanner(options: UseDOMScannerOptions = {}): UseDOMScannerReturn {
  const { root, continuous = false, debounceMs = 500 } = options

  const [elements, setElements] = useState<ScannedElement[]>([])
  const [scanning, setScanning] = useState(false)
  const [lastScanTime, setLastScanTime] = useState<number | null>(null)

  const debounceRef = useRef<NodeJS.Timeout | null>(null)
  const observerRef = useRef<MutationObserver | null>(null)

  const performScan = useCallback(() => {
    setScanning(true)

    // Use requestAnimationFrame to not block main thread
    requestAnimationFrame(() => {
      const rootElement = root || document.body
      const scanned = scanDOM(rootElement)
      setElements(scanned)
      setLastScanTime(Date.now())
      setScanning(false)
    })
  }, [root])

  const debouncedScan = useCallback(() => {
    if (debounceRef.current) {
      clearTimeout(debounceRef.current)
    }
    debounceRef.current = setTimeout(performScan, debounceMs)
  }, [performScan, debounceMs])

  // Initial scan
  useEffect(() => {
    performScan()
  }, [performScan])

  // Continuous scanning with MutationObserver
  useEffect(() => {
    if (!continuous) return

    const rootElement = root || document.body

    observerRef.current = new MutationObserver((mutations) => {
      // Only rescan if structural changes occurred
      const hasStructuralChanges = mutations.some(
        m => m.type === 'childList' ||
             (m.type === 'attributes' && (m.attributeName === 'class' || m.attributeName === 'id'))
      )

      if (hasStructuralChanges) {
        debouncedScan()
      }
    })

    observerRef.current.observe(rootElement, {
      childList: true,
      subtree: true,
      attributes: true,
      attributeFilter: ['class', 'id', 'style']
    })

    return () => {
      if (observerRef.current) {
        observerRef.current.disconnect()
      }
      if (debounceRef.current) {
        clearTimeout(debounceRef.current)
      }
    }
  }, [continuous, root, debouncedScan])

  return {
    elements,
    scanning,
    rescan: performScan,
    lastScanTime
  }
}

export default useDOMScanner
