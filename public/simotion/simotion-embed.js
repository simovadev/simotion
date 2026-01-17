/**
 * Simotion Embed Script
 *
 * Usage: Add this to any website to enable Simotion animations
 * <script src="https://your-domain.com/simotion/simotion-embed.js" data-project="PROJECT_ID"></script>
 *
 * The script will:
 * 1. Load the animation config from the cloud
 * 2. Apply scroll-based CSS animations to elements via CSS selectors
 * 3. Optionally load and animate 3D models
 */

(function() {
  'use strict';

  // Configuration
  const SIMOTION_API_BASE = window.SIMOTION_API_BASE || '/api/simotion';
  const DEBUG = window.SIMOTION_DEBUG || false;

  // Find our script tag to get the project ID
  const scriptTag = document.currentScript || document.querySelector('script[data-project]');
  const projectId = scriptTag?.getAttribute('data-project');

  if (!projectId) {
    console.warn('[Simotion] No project ID found. Add data-project="YOUR_PROJECT_ID" to the script tag.');
    return;
  }

  // Logging utility
  function log(...args) {
    if (DEBUG) console.log('[Simotion]', ...args);
  }

  log('Initializing with project:', projectId);

  /**
   * Animation configuration structure
   * @typedef {Object} AnimationKeyframe
   * @property {number} scrollPosition - 0 to 1 (percentage of scroll)
   * @property {Object} styles - CSS styles to apply
   */

  /**
   * @typedef {Object} ElementAnimation
   * @property {string} selector - CSS selector to target
   * @property {AnimationKeyframe[]} keyframes
   */

  /**
   * @typedef {Object} SimotionConfig
   * @property {string} projectId
   * @property {ElementAnimation[]} htmlAnimations
   * @property {Object} model3d - 3D model configuration (optional)
   * @property {Object} settings - Global settings
   */

  // State
  let config = null;
  let animatedElements = new Map(); // selector -> { element, keyframes }
  let scrollHeight = 0;
  let currentScroll = 0;
  let rafId = null;
  let threeScene = null;

  /**
   * Fetch animation config from API
   */
  async function loadConfig() {
    try {
      const response = await fetch(`${SIMOTION_API_BASE}/projects/${projectId}/config`);

      if (!response.ok) {
        throw new Error(`Failed to load config: ${response.status}`);
      }

      config = await response.json();
      log('Config loaded:', config);
      return config;
    } catch (error) {
      console.error('[Simotion] Failed to load config:', error);

      // Try to load from localStorage (for offline/demo mode)
      const cached = localStorage.getItem(`simotion-config-${projectId}`);
      if (cached) {
        config = JSON.parse(cached);
        log('Loaded cached config');
        return config;
      }

      throw error;
    }
  }

  /**
   * Find and cache DOM elements for animation
   */
  function setupElements() {
    if (!config?.htmlAnimations) return;

    animatedElements.clear();

    for (const animation of config.htmlAnimations) {
      const element = document.querySelector(animation.selector);

      if (element) {
        animatedElements.set(animation.selector, {
          element,
          keyframes: animation.keyframes || []
        });
        log('Found element:', animation.selector);
      } else {
        console.warn('[Simotion] Element not found:', animation.selector);
      }
    }

    log(`Setup ${animatedElements.size} animated elements`);
  }

  /**
   * Linear interpolation
   */
  function lerp(a, b, t) {
    return a + (b - a) * t;
  }

  /**
   * Interpolate between two keyframes
   */
  function interpolateStyles(keyframe1, keyframe2, progress) {
    const styles = {};
    const styles1 = keyframe1.styles || {};
    const styles2 = keyframe2.styles || {};

    // Get all style keys from both keyframes
    const allKeys = new Set([...Object.keys(styles1), ...Object.keys(styles2)]);

    for (const key of allKeys) {
      const value1 = styles1[key];
      const value2 = styles2[key];

      if (value1 === undefined) {
        styles[key] = value2;
      } else if (value2 === undefined) {
        styles[key] = value1;
      } else if (typeof value1 === 'number' && typeof value2 === 'number') {
        // Numeric interpolation
        styles[key] = lerp(value1, value2, progress);
      } else if (typeof value1 === 'string' && typeof value2 === 'string') {
        // Try to interpolate numeric values in strings (e.g., "10px" -> "20px")
        const num1 = parseFloat(value1);
        const num2 = parseFloat(value2);

        if (!isNaN(num1) && !isNaN(num2)) {
          const unit = value1.replace(/[\d.-]/g, '') || value2.replace(/[\d.-]/g, '');
          styles[key] = lerp(num1, num2, progress) + unit;
        } else {
          // Non-numeric strings: use value2 when progress > 0.5
          styles[key] = progress > 0.5 ? value2 : value1;
        }
      } else {
        styles[key] = progress > 0.5 ? value2 : value1;
      }
    }

    return styles;
  }

  /**
   * Apply styles to an element
   */
  function applyStyles(element, styles) {
    for (const [key, value] of Object.entries(styles)) {
      // Convert camelCase to kebab-case for CSS
      const cssKey = key.replace(/([A-Z])/g, '-$1').toLowerCase();

      if (typeof value === 'number') {
        // Add 'px' for numeric values (except for unitless properties)
        const unitless = ['opacity', 'zIndex', 'fontWeight', 'lineHeight', 'order', 'flex', 'flexGrow', 'flexShrink'];
        element.style[key] = unitless.includes(key) ? value : value + 'px';
      } else {
        element.style[key] = value;
      }
    }
  }

  /**
   * Get interpolated styles for current scroll position
   */
  function getStylesAtScroll(keyframes, scrollProgress) {
    if (!keyframes || keyframes.length === 0) return {};

    // Sort keyframes by scroll position
    const sorted = [...keyframes].sort((a, b) => a.scrollPosition - b.scrollPosition);

    // Find surrounding keyframes
    let before = sorted[0];
    let after = sorted[sorted.length - 1];

    for (let i = 0; i < sorted.length - 1; i++) {
      if (sorted[i].scrollPosition <= scrollProgress && sorted[i + 1].scrollPosition >= scrollProgress) {
        before = sorted[i];
        after = sorted[i + 1];
        break;
      }
    }

    // If before and after are the same or scroll is outside range
    if (before === after || scrollProgress <= before.scrollPosition) {
      return before.styles || {};
    }
    if (scrollProgress >= after.scrollPosition) {
      return after.styles || {};
    }

    // Calculate progress between the two keyframes
    const range = after.scrollPosition - before.scrollPosition;
    const progress = (scrollProgress - before.scrollPosition) / range;

    return interpolateStyles(before, after, progress);
  }

  /**
   * Update all animations based on current scroll
   */
  function updateAnimations() {
    const scrollProgress = scrollHeight > 0 ? currentScroll / scrollHeight : 0;

    for (const [selector, data] of animatedElements) {
      const styles = getStylesAtScroll(data.keyframes, scrollProgress);
      applyStyles(data.element, styles);
    }

    // Update 3D scene if present
    if (threeScene && config?.model3d) {
      update3DScene(scrollProgress);
    }
  }

  /**
   * Animation loop
   */
  function animate() {
    updateAnimations();
    rafId = requestAnimationFrame(animate);
  }

  /**
   * Handle scroll events
   */
  function onScroll() {
    currentScroll = window.scrollY || document.documentElement.scrollTop;
    scrollHeight = Math.max(
      document.documentElement.scrollHeight - window.innerHeight,
      1
    );
  }

  /**
   * Initialize 3D scene (if Three.js is needed)
   */
  async function setup3DScene() {
    if (!config?.model3d?.enabled) return;

    // Dynamically load Three.js if not present
    if (typeof THREE === 'undefined') {
      await loadScript('https://cdnjs.cloudflare.com/ajax/libs/three.js/r128/three.min.js');
      await loadScript('https://cdn.jsdelivr.net/npm/three@0.128.0/examples/js/loaders/GLTFLoader.js');
    }

    // Create scene container
    const container = document.createElement('div');
    container.id = 'simotion-3d-container';
    container.style.cssText = `
      position: fixed;
      top: 0;
      left: 0;
      width: 100%;
      height: 100%;
      pointer-events: none;
      z-index: ${config.model3d.zIndex || 10};
    `;
    document.body.appendChild(container);

    // Initialize Three.js scene
    const scene = new THREE.Scene();
    const camera = new THREE.PerspectiveCamera(75, window.innerWidth / window.innerHeight, 0.1, 1000);
    const renderer = new THREE.WebGLRenderer({ alpha: true, antialias: true });

    renderer.setSize(window.innerWidth, window.innerHeight);
    renderer.setPixelRatio(Math.min(window.devicePixelRatio, 2));
    container.appendChild(renderer.domElement);

    // Add lights
    const ambientLight = new THREE.AmbientLight(0xffffff, 0.5);
    scene.add(ambientLight);

    const directionalLight = new THREE.DirectionalLight(0xffffff, 1);
    directionalLight.position.set(5, 5, 5);
    scene.add(directionalLight);

    // Load model
    if (config.model3d.modelPath) {
      const loader = new THREE.GLTFLoader();
      loader.load(config.model3d.modelPath, (gltf) => {
        scene.add(gltf.scene);
        threeScene = { scene, camera, renderer, model: gltf.scene };
        log('3D model loaded');
      });
    }

    camera.position.z = 5;

    // Handle resize
    window.addEventListener('resize', () => {
      camera.aspect = window.innerWidth / window.innerHeight;
      camera.updateProjectionMatrix();
      renderer.setSize(window.innerWidth, window.innerHeight);
    });

    threeScene = { scene, camera, renderer, model: null };
  }

  /**
   * Update 3D scene based on scroll
   */
  function update3DScene(scrollProgress) {
    if (!threeScene || !threeScene.model) return;

    const { scene, camera, renderer, model } = threeScene;
    const keyframes = config.model3d.keyframes || [];

    // Interpolate 3D transform
    const transform = getStylesAtScroll(keyframes, scrollProgress);

    if (transform.rotationY !== undefined) {
      model.rotation.y = transform.rotationY * (Math.PI / 180);
    }
    if (transform.rotationX !== undefined) {
      model.rotation.x = transform.rotationX * (Math.PI / 180);
    }
    if (transform.rotationZ !== undefined) {
      model.rotation.z = transform.rotationZ * (Math.PI / 180);
    }
    if (transform.positionX !== undefined) {
      model.position.x = transform.positionX;
    }
    if (transform.positionY !== undefined) {
      model.position.y = transform.positionY;
    }
    if (transform.positionZ !== undefined) {
      model.position.z = transform.positionZ;
    }
    if (transform.scale !== undefined) {
      model.scale.setScalar(transform.scale);
    }

    renderer.render(scene, camera);
  }

  /**
   * Load external script
   */
  function loadScript(src) {
    return new Promise((resolve, reject) => {
      const script = document.createElement('script');
      script.src = src;
      script.onload = resolve;
      script.onerror = reject;
      document.head.appendChild(script);
    });
  }

  /**
   * Initialize Simotion
   */
  async function init() {
    try {
      // Load config
      await loadConfig();

      // Setup elements
      setupElements();

      // Setup 3D if needed
      await setup3DScene();

      // Setup scroll listener
      window.addEventListener('scroll', onScroll, { passive: true });
      onScroll(); // Initial call

      // Start animation loop
      animate();

      log('Simotion initialized successfully');

      // Dispatch ready event
      window.dispatchEvent(new CustomEvent('simotion:ready', { detail: { projectId } }));

    } catch (error) {
      console.error('[Simotion] Initialization failed:', error);
      window.dispatchEvent(new CustomEvent('simotion:error', { detail: { error } }));
    }
  }

  /**
   * Cleanup
   */
  function destroy() {
    if (rafId) {
      cancelAnimationFrame(rafId);
    }
    window.removeEventListener('scroll', onScroll);
    animatedElements.clear();

    if (threeScene?.renderer) {
      threeScene.renderer.dispose();
      document.getElementById('simotion-3d-container')?.remove();
    }

    log('Simotion destroyed');
  }

  // Expose API
  window.Simotion = {
    init,
    destroy,
    getConfig: () => config,
    refresh: setupElements,
    setDebug: (value) => { window.SIMOTION_DEBUG = value; }
  };

  // Auto-initialize when DOM is ready
  if (document.readyState === 'loading') {
    document.addEventListener('DOMContentLoaded', init);
  } else {
    init();
  }

})();
