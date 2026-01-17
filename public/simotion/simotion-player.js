/**
 * SIMOTION PLAYER - Production Runtime
 * Version allégée de Simotion pour la lecture des animations
 *
 * Usage:
 * <script src="simotion-player.js"></script>
 * <script>
 *   SimotionPlayer.init(CONFIG);
 * </script>
 */

(function(window) {
  'use strict';

  const SIMOTION_PLAYER_VERSION = '1.0.0';

  let state = {
    initialized: false,
    config: null,
    scrollProgress: 0,
    elementCache: new Map(),
  };

  // ============================================
  // UTILITY FUNCTIONS
  // ============================================

  function smoothstep(t) {
    return t * t * (3 - 2 * t);
  }

  function lerp(a, b, t) {
    return a + (b - a) * t;
  }

  // ============================================
  // ELEMENT CONNECTION
  // ============================================

  function getElement(selector) {
    // Check cache first
    if (state.elementCache.has(selector)) {
      const cached = state.elementCache.get(selector);
      if (document.contains(cached)) {
        return cached;
      }
      state.elementCache.delete(selector);
    }

    // Find element
    try {
      const element = document.querySelector(selector);
      if (element) {
        state.elementCache.set(selector, element);
      }
      return element;
    } catch (e) {
      console.warn(`[SimotionPlayer] Invalid selector: ${selector}`);
      return null;
    }
  }

  // ============================================
  // KEYFRAME INTERPOLATION
  // ============================================

  function interpolateKeyframes(keyframes, scrollProgress) {
    if (!keyframes || keyframes.length === 0) return null;

    const sorted = [...keyframes].sort((a, b) => a.scrollPosition - b.scrollPosition);

    // Before first keyframe
    if (scrollProgress <= sorted[0].scrollPosition) {
      return { ...sorted[0] };
    }

    // After last keyframe
    if (scrollProgress >= sorted[sorted.length - 1].scrollPosition) {
      return { ...sorted[sorted.length - 1] };
    }

    // Find surrounding keyframes
    let prevKf = sorted[0];
    let nextKf = sorted[sorted.length - 1];

    for (let i = 0; i < sorted.length - 1; i++) {
      if (scrollProgress >= sorted[i].scrollPosition &&
          scrollProgress <= sorted[i + 1].scrollPosition) {
        prevKf = sorted[i];
        nextKf = sorted[i + 1];
        break;
      }
    }

    // Calculate interpolation factor
    const range = nextKf.scrollPosition - prevKf.scrollPosition;
    const rawT = range > 0 ? (scrollProgress - prevKf.scrollPosition) / range : 0;
    const t = smoothstep(rawT);

    // Interpolate all properties
    return {
      positionX: lerp(prevKf.positionX || 0, nextKf.positionX || 0, t),
      positionY: lerp(prevKf.positionY || 0, nextKf.positionY || 0, t),
      width: prevKf.width === 'auto' || nextKf.width === 'auto' ? 'auto' : lerp(prevKf.width || 0, nextKf.width || 0, t),
      height: prevKf.height === 'auto' || nextKf.height === 'auto' ? 'auto' : lerp(prevKf.height || 0, nextKf.height || 0, t),
      opacity: lerp(prevKf.opacity ?? 1, nextKf.opacity ?? 1, t),
      scale: lerp(prevKf.scale ?? 1, nextKf.scale ?? 1, t),
      rotation2D: lerp(prevKf.rotation2D || 0, nextKf.rotation2D || 0, t),
      transformOrigin: prevKf.transformOrigin || 'center center',
    };
  }

  // ============================================
  // STYLE APPLICATION
  // ============================================

  function applyStylesToElement(element, styles) {
    if (!element || !styles) return;

    const transforms = [];

    // Position (translate)
    if (styles.positionX !== 0 || styles.positionY !== 0) {
      transforms.push(`translate(${styles.positionX}%, ${styles.positionY}%)`);
    }

    // Scale
    if (styles.scale !== 1) {
      transforms.push(`scale(${styles.scale})`);
    }

    // Rotation
    if (styles.rotation2D !== 0) {
      transforms.push(`rotate(${styles.rotation2D}deg)`);
    }

    // Apply styles
    element.style.transform = transforms.length > 0 ? transforms.join(' ') : '';
    element.style.transformOrigin = styles.transformOrigin || 'center center';
    element.style.opacity = styles.opacity.toString();

    // Width/Height (if not auto)
    if (styles.width !== 'auto' && typeof styles.width === 'number') {
      element.style.width = `${styles.width}px`;
    }
    if (styles.height !== 'auto' && typeof styles.height === 'number') {
      element.style.height = `${styles.height}px`;
    }
  }

  // ============================================
  // RENDER ALL ELEMENTS
  // ============================================

  function renderAllElements() {
    if (!state.config?.htmlElements) return;

    state.config.htmlElements.forEach(config => {
      if (!config.visible) return;

      const element = getElement(config.selector);
      if (!element) return;

      const styles = interpolateKeyframes(config.keyframes, state.scrollProgress);
      if (styles) {
        applyStylesToElement(element, styles);
      }
    });
  }

  // ============================================
  // SCROLL HANDLER
  // ============================================

  function handleScroll() {
    const scrollTop = window.scrollY;
    const docHeight = document.documentElement.scrollHeight - window.innerHeight;
    state.scrollProgress = docHeight > 0 ? Math.min(Math.max(scrollTop / docHeight, 0), 1) : 0;

    renderAllElements();
  }

  // ============================================
  // PUBLIC API
  // ============================================

  const SimotionPlayer = {
    version: SIMOTION_PLAYER_VERSION,

    /**
     * Initialize the Simotion Player
     * @param {Object} config - Animation configuration
     */
    init(config) {
      if (state.initialized) {
        console.warn('[SimotionPlayer] Already initialized');
        return;
      }

      if (!config) {
        console.error('[SimotionPlayer] No configuration provided');
        return;
      }

      console.log(`[SimotionPlayer] Initializing v${SIMOTION_PLAYER_VERSION}`);

      state.config = config;

      // Setup scroll listener
      window.addEventListener('scroll', handleScroll, { passive: true });

      // Initial render
      handleScroll();

      state.initialized = true;
      console.log(`[SimotionPlayer] Ready - ${config.htmlElements?.length || 0} HTML elements configured`);
    },

    /**
     * Update configuration
     * @param {Object} config - New configuration
     */
    setConfig(config) {
      state.config = config;
      state.elementCache.clear();
      renderAllElements();
    },

    /**
     * Get current scroll progress (0-1)
     */
    getScrollProgress() {
      return state.scrollProgress;
    },

    /**
     * Force render all elements
     */
    render() {
      renderAllElements();
    },

    /**
     * Destroy the player
     */
    destroy() {
      window.removeEventListener('scroll', handleScroll);

      // Reset all element styles
      if (state.config?.htmlElements) {
        state.config.htmlElements.forEach(config => {
          const element = getElement(config.selector);
          if (element && config.originalStyles) {
            element.style.transform = config.originalStyles.transform || '';
            element.style.opacity = config.originalStyles.opacity || '';
            element.style.width = config.originalStyles.width || '';
            element.style.height = config.originalStyles.height || '';
            element.style.transformOrigin = '';
          }
        });
      }

      state.elementCache.clear();
      state.initialized = false;
      console.log('[SimotionPlayer] Destroyed');
    }
  };

  // Expose to window
  window.SimotionPlayer = SimotionPlayer;

})(window);
