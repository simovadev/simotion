"use client"

import { useState, useEffect, useCallback, useRef } from "react"
import type { ScannedElement } from "../animation-editor"

// Elements to exclude from scanning
const EXCLUDED_TAGS = new Set([
  'script', 'style', 'meta', 'link', 'head', 'title', 'noscript',
  'br', 'hr', 'wbr', 'col', 'colgroup', 'base', 'template', 'canvas'
])

// Elements that are typically not useful to animate
const EXCLUDED_SELECTORS = [
  '[data-simotion-ignore]',
  '.simotion-overlay',
  '.simotion-menu',
  '.simotion-ui',
  '.simotion-editor',
]

// Class names that indicate Simotion UI elements
const SIMOTION_UI_PATTERNS = [
  'simotion-',
  'animation-editor',
  'settings-panel',
]

/**
 * Checks if an element inside the iframe should be included
 */
function shouldIncludeElement(element: HTMLElement): boolean {
  // Exclude by tag name
  if (EXCLUDED_TAGS.has(element.tagName.toLowerCase())) {
    return false
  }

  // Get the iframe's window for computed styles
  const iframeWindow = element.ownerDocument.defaultView
  if (!iframeWindow) return false

  // Exclude invisible elements
  const style = iframeWindow.getComputedStyle(element)
  if (style.display === 'none' || style.visibility === 'hidden') {
    return false
  }

  // Exclude elements with zero dimensions
  const rect = element.getBoundingClientRect()
  if (rect.width === 0 || rect.height === 0) {
    return false
  }

  return true
}

/**
 * Generates a stable CSS selector for an element inside the iframe
 */
export function generateStableSelector(element: HTMLElement): string {
  const doc = element.ownerDocument

  // 1. If element has a unique ID
  if (element.id) {
    const sameIdElements = doc.querySelectorAll(`#${CSS.escape(element.id)}`)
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
      if (doc.querySelectorAll(selector).length === 1) {
        return selector
      }
    }

    // Try combination of tag + classes
    const tagName = element.tagName.toLowerCase()
    const classSelector = classes.map(c => `.${CSS.escape(c)}`).join('')
    const fullSelector = `${tagName}${classSelector}`
    if (doc.querySelectorAll(fullSelector).length === 1) {
      return fullSelector
    }
  }

  // 3. Build nth-child path
  const path: string[] = []
  let current: HTMLElement | null = element

  while (current && current !== doc.body && current.parentElement) {
    const parent = current.parentElement
    const siblings = Array.from(parent.children)
    const index = siblings.indexOf(current) + 1
    const tagName = current.tagName.toLowerCase()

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
 * Scans the DOM of the given document and returns all animatable elements
 * ONLY scans the provided document - no fallback to main document
 */
export function scanDOM(targetDocument: Document | null): ScannedElement[] {
  // Guard: No document provided → return empty array (NO fallback!)
  if (!targetDocument) {
    console.warn('[Simotion] scanDOM: No target document provided')
    return []
  }

  const elements: ScannedElement[] = []
  const body = targetDocument.body

  // Guard: Document has no body
  if (!body) {
    console.warn('[Simotion] scanDOM: Target document has no body')
    return []
  }

  // Scan ONLY the provided document
  const allElements = body.querySelectorAll('*')
  console.log(`[Simotion] Found ${allElements.length} total elements in body`)

  let excluded = 0
  let notHTMLElement = 0
  allElements.forEach((el) => {
    // Check if element is an HTMLElement using iframe's window context
    // Note: el instanceof HTMLElement fails for iframe elements
    // because they belong to a different window context
    const iframeWindow = targetDocument.defaultView
    if (!iframeWindow || !(el instanceof iframeWindow.HTMLElement)) {
      notHTMLElement++
      return
    }

    if (!shouldIncludeElement(el as HTMLElement)) {
      excluded++
      return
    }

    elements.push({
      element: el as HTMLElement,
      selector: generateStableSelector(el as HTMLElement),
      tagName: el.tagName.toLowerCase(),
      id: el.id || undefined,
      classes: Array.from(el.classList),
      boundingRect: el.getBoundingClientRect()
    })
  })

  console.log(`[Simotion] Scanned ${elements.length} elements from iframe (excluded ${excluded}, not HTMLElement: ${notHTMLElement})`)
  return elements
}

/**
 * Reconnects to a DOM element using its selector
 * Searches ONLY in the iframe (no fallback to main document)
 */
export function reconnectElement(
  selector: string,
  iframeRef?: React.RefObject<HTMLIFrameElement | null>
): HTMLElement | null {
  try {
    if (!iframeRef) {
      console.warn('[Simotion] reconnectElement: No iframe ref provided')
      return null
    }

    const targetDoc = getIframeDocument(iframeRef)
    if (!targetDoc) {
      console.warn('[Simotion] reconnectElement: Iframe not ready')
      return null
    }

    console.log('[Simotion] reconnectElement attempting to find:', selector)
    console.log('[Simotion] targetDoc.body children:', targetDoc.body?.children.length)

    const element = targetDoc.querySelector(selector)
    console.log('[Simotion] querySelector result:', element, element ? 'FOUND' : 'NOT FOUND')

    // Try to find all elements with that ID for debugging
    if (selector.startsWith('#')) {
      const id = selector.substring(1)
      const allWithId = targetDoc.querySelectorAll(`[id="${id}"]`)
      console.log(`[Simotion] All elements with id="${id}":`, allWithId.length, allWithId)
    }

    // Use iframe's window context for instanceof check (elements from iframe have different HTMLElement class)
    const iframeWindow = targetDoc.defaultView
    if (!iframeWindow) {
      console.warn('[Simotion] reconnectElement: No window context')
      return null
    }

    const isHTMLElement = element instanceof iframeWindow.HTMLElement
    console.log('[Simotion] instanceof iframeWindow.HTMLElement:', isHTMLElement)

    return isHTMLElement ? (element as HTMLElement) : null

  } catch (e) {
    console.warn(`[Simotion] Failed to reconnect element: ${selector}`, e)
    return null
  }
}

/**
 * Safely extracts the document from an iframe
 * Returns null if iframe is not ready
 */
function getIframeDocument(iframeRef: React.RefObject<HTMLIFrameElement | null>): Document | null {
  if (!iframeRef.current) {
    console.warn('[Simotion] getIframeDocument: iframeRef.current is null')
    return null
  }

  const iframe = iframeRef.current
  const doc = iframe.contentDocument || iframe.contentWindow?.document
  if (!doc) {
    console.warn('[Simotion] getIframeDocument: Could not access iframe document (CORS?)')
    return null
  }

  // Check that document is ready with body
  if (doc.readyState === 'loading') {
    console.warn('[Simotion] getIframeDocument: Document is still loading, readyState =', doc.readyState)
    return null
  }

  if (!doc.body) {
    console.warn('[Simotion] getIframeDocument: Document has no body yet')
    return null
  }

  console.log('[Simotion] getIframeDocument: OK - body has', doc.body.children.length, 'children')
  return doc
}

interface UseDOMScannerOptions {
  iframeRef?: React.RefObject<HTMLIFrameElement | null>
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
  const { iframeRef, continuous = false, debounceMs = 500 } = options

  const [elements, setElements] = useState<ScannedElement[]>([])
  const [scanning, setScanning] = useState(false)
  const [lastScanTime, setLastScanTime] = useState<number | null>(null)

  const debounceRef = useRef<NodeJS.Timeout | null>(null)
  const observerRef = useRef<MutationObserver | null>(null)

  const performScan = useCallback(() => {
    setScanning(true)

    // Use requestAnimationFrame to not block main thread
    requestAnimationFrame(() => {
      // Get the iframe document safely
      const targetDoc = iframeRef ? getIframeDocument(iframeRef) : null

      // Guard: return empty array if iframe not ready
      if (!targetDoc) {
        console.warn('[Simotion] Iframe not ready, returning empty array')
        setElements([])
        setLastScanTime(Date.now())
        setScanning(false)
        return
      }

      // Scan ONLY the iframe
      const scanned = scanDOM(targetDoc)
      setElements(scanned)
      setLastScanTime(Date.now())
      setScanning(false)
    })
  }, [iframeRef])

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

    // Get the iframe document
    const targetDoc = iframeRef ? getIframeDocument(iframeRef) : null

    // Guard: don't setup observer if iframe not ready
    if (!targetDoc || !targetDoc.body) {
      console.warn('[Simotion] Iframe not ready, skipping MutationObserver')
      return
    }

    console.log('[Simotion] Setting up MutationObserver on iframe document')

    // Perform initial scan when scanner is activated
    performScan()

    observerRef.current = new MutationObserver((mutations) => {
      // Only rescan if structural changes occurred
      const hasStructuralChanges = mutations.some(
        m => m.type === 'childList' ||
             (m.type === 'attributes' && ['class', 'id'].includes(m.attributeName || ''))
      )

      if (hasStructuralChanges) {
        console.log('[Simotion] Change detected in iframe, rescanning...')
        debouncedScan()
      }
    })

    // Observer the IFRAME body (not the editor)
    observerRef.current.observe(targetDoc.body, {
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
  }, [continuous, iframeRef, debouncedScan, performScan])

  return {
    elements,
    scanning,
    rescan: performScan,
    lastScanTime
  }
}

export default useDOMScanner
