/**
 * SIMOTION - Scroll Animation Engine
 * Augmente n'importe quelle page HTML avec des animations scroll-based
 *
 * Usage:
 * 1. Ajouter <div id="simotion-root"></div> dans votre page
 * 2. Inclure <script src="simotion.js"></script>
 * 3. Appeler Simotion.init({ configUrl: '/path/to/config.json' })
 */

(function(window) {
  'use strict';

  // ============================================
  // CONFIGURATION & STATE
  // ============================================

  const SIMOTION_VERSION = '1.0.0';

  let state = {
    initialized: false,
    editMode: false,
    config: {
      htmlElements: []
    },
    configUrl: null,
    scrollProgress: 0,
    scannedElements: [],
    selectedElement: null,
    hoveredElement: null,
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

  function generateId() {
    return `sim-${Date.now()}-${Math.random().toString(36).substring(2, 9)}`;
  }

  // ============================================
  // CSS SELECTOR GENERATION
  // ============================================

  function generateStableSelector(element) {
    // 1. ID unique
    if (element.id) {
      try {
        const selector = `#${CSS.escape(element.id)}`;
        if (document.querySelectorAll(selector).length === 1) {
          return selector;
        }
      } catch(e) {}
    }

    // 2. Classes uniques
    if (element.classList.length > 0) {
      const classes = Array.from(element.classList);
      for (const cls of classes) {
        try {
          const selector = `.${CSS.escape(cls)}`;
          if (document.querySelectorAll(selector).length === 1) {
            return selector;
          }
        } catch(e) {}
      }

      // Tag + classes
      const tagName = element.tagName.toLowerCase();
      const classSelector = classes.map(c => `.${CSS.escape(c)}`).join('');
      const fullSelector = `${tagName}${classSelector}`;
      try {
        if (document.querySelectorAll(fullSelector).length === 1) {
          return fullSelector;
        }
      } catch(e) {}
    }

    // 3. Chemin nth-child
    const path = [];
    let current = element;

    while (current && current !== document.body && current.parentElement) {
      const parent = current.parentElement;
      const siblings = Array.from(parent.children);
      const index = siblings.indexOf(current) + 1;
      const tagName = current.tagName.toLowerCase();
      const sameTagSiblings = siblings.filter(s => s.tagName.toLowerCase() === tagName);

      if (sameTagSiblings.length === 1) {
        path.unshift(tagName);
      } else {
        path.unshift(`${tagName}:nth-child(${index})`);
      }

      current = parent;
    }

    return `body > ${path.join(' > ')}`;
  }

  function reconnectElement(selector) {
    try {
      const element = document.querySelector(selector);
      return element instanceof HTMLElement ? element : null;
    } catch (e) {
      console.warn(`[Simotion] Failed to reconnect: ${selector}`, e);
      return null;
    }
  }

  // ============================================
  // DOM SCANNER
  // ============================================

  const EXCLUDED_TAGS = new Set([
    'script', 'style', 'meta', 'link', 'head', 'title', 'noscript',
    'br', 'hr', 'wbr', 'col', 'colgroup', 'base', 'template'
  ]);

  function shouldIncludeElement(element) {
    if (EXCLUDED_TAGS.has(element.tagName.toLowerCase())) return false;

    // Exclure tous les éléments de l'UI Simotion
    if (element.id === 'simotion-root') return false;
    if (element.id === 'simotion-ui-container') return false;
    if (element.classList.contains('simotion-ui')) return false;

    // Exclure si l'élément est à l'intérieur de l'UI Simotion
    if (element.closest('#simotion-ui-container')) return false;
    if (element.closest('.simotion-ui')) return false;

    const style = window.getComputedStyle(element);
    if (style.display === 'none' || style.visibility === 'hidden') return false;

    const rect = element.getBoundingClientRect();
    if (rect.width === 0 || rect.height === 0) return false;

    return true;
  }

  function scanDOM() {
    const elements = [];
    const allElements = document.body.querySelectorAll('*');

    allElements.forEach((el) => {
      if (!(el instanceof HTMLElement)) return;
      if (!shouldIncludeElement(el)) return;

      elements.push({
        element: el,
        selector: generateStableSelector(el),
        tagName: el.tagName.toLowerCase(),
        id: el.id || undefined,
        classes: Array.from(el.classList),
        boundingRect: el.getBoundingClientRect()
      });
    });

    state.scannedElements = elements;
    return elements;
  }

  // ============================================
  // INTERPOLATION ENGINE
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

    // Interpolate
    const range = nextKf.scrollPosition - prevKf.scrollPosition;
    const rawT = range > 0 ? (scrollProgress - prevKf.scrollPosition) / range : 0;
    const t = smoothstep(rawT);

    return {
      positionX: lerp(prevKf.positionX, nextKf.positionX, t),
      positionY: lerp(prevKf.positionY, nextKf.positionY, t),
      width: prevKf.width === 'auto' || nextKf.width === 'auto' ? 'auto' : lerp(prevKf.width, nextKf.width, t),
      height: prevKf.height === 'auto' || nextKf.height === 'auto' ? 'auto' : lerp(prevKf.height, nextKf.height, t),
      opacity: lerp(prevKf.opacity, nextKf.opacity, t),
      scale: lerp(prevKf.scale, nextKf.scale, t),
      rotation2D: lerp(prevKf.rotation2D, nextKf.rotation2D, t),
      transformOrigin: prevKf.transformOrigin
    };
  }

  // ============================================
  // RENDERER
  // ============================================

  function applyStylesToElement(element, styles) {
    const transforms = [];

    if (styles.positionX !== 0 || styles.positionY !== 0) {
      transforms.push(`translate(${styles.positionX}%, ${styles.positionY}%)`);
    }
    if (styles.scale !== 1) {
      transforms.push(`scale(${styles.scale})`);
    }
    if (styles.rotation2D !== 0) {
      transforms.push(`rotate(${styles.rotation2D}deg)`);
    }

    element.style.transform = transforms.length > 0 ? transforms.join(' ') : '';
    element.style.transformOrigin = styles.transformOrigin || 'center center';
    element.style.opacity = styles.opacity.toString();

    if (styles.width !== 'auto') {
      element.style.width = `${styles.width}px`;
    }
    if (styles.height !== 'auto') {
      element.style.height = `${styles.height}px`;
    }
  }

  function renderAllElements() {
    if (!state.config.htmlElements) return;

    state.config.htmlElements.forEach(config => {
      if (!config.visible) return;

      const element = reconnectElement(config.selector);
      if (!element) return;

      const styles = interpolateKeyframes(config.keyframes, state.scrollProgress);
      if (styles) {
        applyStylesToElement(element, styles);
      }
    });
  }

  function resetAllElements() {
    if (!state.config.htmlElements) return;

    state.config.htmlElements.forEach(config => {
      const element = reconnectElement(config.selector);
      if (!element || !config.originalStyles) return;

      element.style.transform = config.originalStyles.transform || '';
      element.style.opacity = config.originalStyles.opacity || '';
      element.style.width = config.originalStyles.width || '';
      element.style.height = config.originalStyles.height || '';
      element.style.transformOrigin = '';
    });
  }

  // ============================================
  // SCROLL HANDLER
  // ============================================

  function handleScroll() {
    const scrollTop = window.scrollY;
    const docHeight = document.documentElement.scrollHeight - window.innerHeight;
    state.scrollProgress = Math.min(Math.max(scrollTop / docHeight, 0), 1);

    renderAllElements();
    updateUI();
  }

  // ============================================
  // UI - OVERLAY & MENU
  // ============================================

  let uiContainer = null;
  let overlayEl = null;
  let menuEl = null;
  let timelineEl = null;

  function createUI() {
    // Container principal
    uiContainer = document.createElement('div');
    uiContainer.id = 'simotion-ui-container';
    uiContainer.className = 'simotion-ui';
    uiContainer.innerHTML = `
      <style>
        .simotion-ui * { box-sizing: border-box; font-family: -apple-system, BlinkMacSystemFont, 'Segoe UI', sans-serif; }

        .simotion-overlay {
          position: fixed;
          pointer-events: none;
          border: 2px solid #f97316;
          background: rgba(249, 115, 22, 0.1);
          z-index: 99998;
          transition: all 0.1s ease;
        }

        .simotion-overlay-label {
          position: absolute;
          top: -24px;
          left: 0;
          background: #18181b;
          color: #fff;
          font-size: 11px;
          padding: 2px 8px;
          border-radius: 4px;
          white-space: nowrap;
        }

        .simotion-overlay-label .tag { color: #f97316; }
        .simotion-overlay-label .id { color: #3b82f6; }
        .simotion-overlay-label .class { color: #22c55e; }

        .simotion-menu {
          position: fixed;
          width: 300px;
          background: #18181b;
          border: 1px solid #3f3f46;
          border-radius: 8px;
          box-shadow: 0 10px 40px rgba(0,0,0,0.5);
          z-index: 99999;
          color: #fff;
          display: none;
        }

        .simotion-menu-header {
          display: flex;
          justify-content: space-between;
          align-items: center;
          padding: 12px;
          border-bottom: 1px solid #3f3f46;
          background: #27272a;
          border-radius: 8px 8px 0 0;
        }

        .simotion-menu-header .tag { color: #f97316; font-family: monospace; }

        .simotion-menu-close {
          background: none;
          border: none;
          color: #71717a;
          cursor: pointer;
          font-size: 18px;
          padding: 0;
          line-height: 1;
        }

        .simotion-menu-close:hover { color: #fff; }

        .simotion-menu-body {
          padding: 12px;
          max-height: 400px;
          overflow-y: auto;
        }

        .simotion-menu-section {
          margin-bottom: 12px;
        }

        .simotion-menu-label {
          font-size: 11px;
          color: #71717a;
          margin-bottom: 4px;
          display: block;
        }

        .simotion-menu-input {
          width: 100%;
          padding: 6px 10px;
          background: #27272a;
          border: 1px solid #3f3f46;
          border-radius: 4px;
          color: #fff;
          font-size: 13px;
        }

        .simotion-menu-input:focus {
          outline: none;
          border-color: #f97316;
        }

        .simotion-menu-row {
          display: grid;
          grid-template-columns: 1fr 1fr;
          gap: 8px;
        }

        .simotion-menu-btn {
          width: 100%;
          padding: 8px 12px;
          border: none;
          border-radius: 4px;
          cursor: pointer;
          font-size: 13px;
          transition: background 0.2s;
        }

        .simotion-menu-btn-primary {
          background: #f97316;
          color: #fff;
        }

        .simotion-menu-btn-primary:hover {
          background: #ea580c;
        }

        .simotion-menu-btn-danger {
          background: transparent;
          border: 1px solid #ef4444;
          color: #ef4444;
        }

        .simotion-menu-btn-danger:hover {
          background: rgba(239, 68, 68, 0.1);
        }

        .simotion-keyframes {
          display: flex;
          flex-wrap: wrap;
          gap: 4px;
          margin-top: 8px;
        }

        .simotion-keyframe-btn {
          padding: 4px 8px;
          background: #3f3f46;
          border: none;
          border-radius: 4px;
          color: #fff;
          font-size: 11px;
          cursor: pointer;
        }

        .simotion-keyframe-btn.active {
          background: #f97316;
        }

        .simotion-keyframe-btn:hover {
          background: #52525b;
        }

        .simotion-keyframe-btn.active:hover {
          background: #ea580c;
        }

        .simotion-toolbar {
          position: fixed;
          bottom: 20px;
          left: 50%;
          transform: translateX(-50%);
          background: #18181b;
          border: 1px solid #3f3f46;
          border-radius: 8px;
          padding: 8px 16px;
          display: flex;
          align-items: center;
          gap: 12px;
          z-index: 99997;
          box-shadow: 0 4px 20px rgba(0,0,0,0.3);
        }

        .simotion-toolbar-btn {
          padding: 6px 12px;
          background: #27272a;
          border: 1px solid #3f3f46;
          border-radius: 4px;
          color: #fff;
          font-size: 12px;
          cursor: pointer;
          transition: all 0.2s;
        }

        .simotion-toolbar-btn:hover {
          background: #3f3f46;
        }

        .simotion-toolbar-btn.active {
          background: #7c3aed;
          border-color: #7c3aed;
        }

        .simotion-toolbar-progress {
          font-size: 12px;
          color: #71717a;
          font-family: monospace;
        }

        .simotion-configured-badge {
          position: absolute;
          top: -4px;
          right: -4px;
          width: 8px;
          height: 8px;
          background: #7c3aed;
          border-radius: 50%;
        }
      </style>

      <div class="simotion-overlay" id="simotion-overlay" style="display:none;">
        <div class="simotion-overlay-label" id="simotion-overlay-label"></div>
      </div>

      <div class="simotion-menu" id="simotion-menu">
        <div class="simotion-menu-header">
          <span id="simotion-menu-title"><span class="tag">element</span></span>
          <button class="simotion-menu-close" id="simotion-menu-close">&times;</button>
        </div>
        <div class="simotion-menu-body" id="simotion-menu-body"></div>
      </div>

      <div class="simotion-toolbar" id="simotion-toolbar" style="display:none;">
        <span style="font-size:12px;color:#7c3aed;font-weight:600;">SIMOTION</span>
        <button class="simotion-toolbar-btn" id="simotion-scanner-btn">Scanner: OFF</button>
        <button class="simotion-toolbar-btn" id="simotion-save-btn">Sauvegarder</button>
        <span class="simotion-toolbar-progress" id="simotion-progress">0%</span>
      </div>
    `;

    document.body.appendChild(uiContainer);

    overlayEl = document.getElementById('simotion-overlay');
    menuEl = document.getElementById('simotion-menu');

    // Event listeners
    document.getElementById('simotion-menu-close').addEventListener('click', closeMenu);
    document.getElementById('simotion-scanner-btn').addEventListener('click', toggleScanner);
    document.getElementById('simotion-save-btn').addEventListener('click', saveConfig);

    // Click outside to close menu
    document.addEventListener('mousedown', (e) => {
      if (menuEl.style.display !== 'none' && !menuEl.contains(e.target)) {
        closeMenu();
      }
    });
  }

  function showToolbar() {
    const toolbar = document.getElementById('simotion-toolbar');
    if (toolbar) toolbar.style.display = 'flex';
  }

  function hideToolbar() {
    const toolbar = document.getElementById('simotion-toolbar');
    if (toolbar) toolbar.style.display = 'none';
  }

  function updateUI() {
    const progress = document.getElementById('simotion-progress');
    if (progress) {
      progress.textContent = `${(state.scrollProgress * 100).toFixed(0)}%`;
    }
  }

  let scannerEnabled = false;

  function enableScanner() {
    if (scannerEnabled) return;
    scannerEnabled = true;

    const btn = document.getElementById('simotion-scanner-btn');
    if (btn) {
      btn.textContent = 'Scanner: ON';
      btn.classList.add('active');
    }

    scanDOM();
    document.addEventListener('mousemove', handleMouseMove);
    document.addEventListener('click', handleClick, true);

    // Auto-rescan on DOM changes
    setupMutationObserver();
  }

  function disableScanner() {
    if (!scannerEnabled) return;
    scannerEnabled = false;

    const btn = document.getElementById('simotion-scanner-btn');
    if (btn) {
      btn.textContent = 'Scanner: OFF';
      btn.classList.remove('active');
    }

    document.removeEventListener('mousemove', handleMouseMove);
    document.removeEventListener('click', handleClick, true);
    hideOverlay();
  }

  function toggleScanner() {
    if (scannerEnabled) {
      disableScanner();
    } else {
      enableScanner();
    }
  }

  // MutationObserver for auto-rescan
  let mutationObserver = null;
  let rescanTimeout = null;

  function setupMutationObserver() {
    if (mutationObserver) return;

    mutationObserver = new MutationObserver((mutations) => {
      // Debounce rescan
      if (rescanTimeout) clearTimeout(rescanTimeout);
      rescanTimeout = setTimeout(() => {
        scanDOM();
      }, 500);
    });

    mutationObserver.observe(document.body, {
      childList: true,
      subtree: true,
      attributes: true,
      attributeFilter: ['class', 'id', 'style']
    });
  }

  function handleMouseMove(e) {
    if (!scannerEnabled) return;

    const x = e.clientX;
    const y = e.clientY;

    let found = null;
    let smallestArea = Infinity;

    for (const item of state.scannedElements) {
      const rect = item.element.getBoundingClientRect();
      if (x >= rect.left && x <= rect.right && y >= rect.top && y <= rect.bottom) {
        const area = rect.width * rect.height;
        if (area < smallestArea) {
          smallestArea = area;
          found = item;
        }
      }
    }

    if (found !== state.hoveredElement) {
      state.hoveredElement = found;
      if (found) {
        showOverlay(found);
      } else {
        hideOverlay();
      }
    }
  }

  function handleClick(e) {
    if (!scannerEnabled || !state.hoveredElement) return;

    e.preventDefault();
    e.stopPropagation();

    state.selectedElement = state.hoveredElement;
    showMenu(state.selectedElement);
  }

  function showOverlay(item) {
    const rect = item.element.getBoundingClientRect();
    overlayEl.style.display = 'block';
    overlayEl.style.top = `${rect.top}px`;
    overlayEl.style.left = `${rect.left}px`;
    overlayEl.style.width = `${rect.width}px`;
    overlayEl.style.height = `${rect.height}px`;

    const label = document.getElementById('simotion-overlay-label');
    let html = `<span class="tag">${item.tagName}</span>`;
    if (item.id) html += `<span class="id">#${item.id}</span>`;
    if (item.classes.length > 0) html += `<span class="class">.${item.classes.slice(0, 2).join('.')}</span>`;

    // Check if configured
    const isConfigured = state.config.htmlElements.some(el => el.selector === item.selector);
    if (isConfigured) {
      html += ` <span style="background:#7c3aed;padding:1px 4px;border-radius:2px;font-size:9px;">Configuré</span>`;
    }

    label.innerHTML = html;
  }

  function hideOverlay() {
    overlayEl.style.display = 'none';
  }

  function showMenu(item) {
    const rect = item.element.getBoundingClientRect();

    // Position menu
    let x = rect.right + 10;
    let y = rect.top;

    if (x + 300 > window.innerWidth) {
      x = rect.left - 310;
    }
    if (x < 10) x = 10;
    if (y + 400 > window.innerHeight) {
      y = window.innerHeight - 410;
    }
    if (y < 10) y = 10;

    menuEl.style.left = `${x}px`;
    menuEl.style.top = `${y}px`;
    menuEl.style.display = 'block';

    // Update title
    document.getElementById('simotion-menu-title').innerHTML = `<span class="tag">${item.tagName}</span>${item.id ? `<span style="color:#3b82f6">#${item.id}</span>` : ''}`;

    // Check if element is configured
    const existingConfig = state.config.htmlElements.find(el => el.selector === item.selector);

    renderMenuContent(item, existingConfig);
  }

  function closeMenu() {
    menuEl.style.display = 'none';
    state.selectedElement = null;
  }

  function renderMenuContent(item, existingConfig) {
    const body = document.getElementById('simotion-menu-body');

    if (!existingConfig) {
      // Not configured - show add form
      body.innerHTML = `
        <div class="simotion-menu-section">
          <p style="font-size:12px;color:#71717a;margin-bottom:12px;">
            Cet élément n'est pas encore configuré pour l'animation.
          </p>
          <label class="simotion-menu-label">Nom de l'élément</label>
          <input type="text" class="simotion-menu-input" id="simotion-new-name"
                 value="${item.id || (item.classes[0] || item.tagName)}"
                 placeholder="Nom...">
        </div>
        <button class="simotion-menu-btn simotion-menu-btn-primary" id="simotion-add-btn">
          + Ajouter à l'animation
        </button>
      `;

      document.getElementById('simotion-add-btn').addEventListener('click', () => {
        const name = document.getElementById('simotion-new-name').value || item.tagName;
        addElement(item, name);
      });
    } else {
      // Configured - show edit form
      const currentKfIndex = findClosestKeyframeIndex(existingConfig.keyframes, state.scrollProgress);
      const currentKf = existingConfig.keyframes[currentKfIndex] || existingConfig.keyframes[0];

      body.innerHTML = `
        <div class="simotion-menu-section">
          <label class="simotion-menu-label">Nom</label>
          <input type="text" class="simotion-menu-input" id="simotion-edit-name" value="${existingConfig.name}">
        </div>

        <div class="simotion-menu-section">
          <label class="simotion-menu-label">Keyframes</label>
          <div class="simotion-keyframes" id="simotion-keyframes-list">
            ${existingConfig.keyframes.map((kf, i) => `
              <button class="simotion-keyframe-btn ${i === currentKfIndex ? 'active' : ''}" data-index="${i}">
                ${(kf.scrollPosition * 100).toFixed(0)}%
              </button>
            `).join('')}
          </div>
          <button class="simotion-menu-btn" style="margin-top:8px;background:#3f3f46;" id="simotion-add-kf-btn">
            + Keyframe @ ${(state.scrollProgress * 100).toFixed(0)}%
          </button>
        </div>

        ${currentKf ? `
        <div class="simotion-menu-section">
          <label class="simotion-menu-label">Position X/Y (%)</label>
          <div class="simotion-menu-row">
            <input type="number" class="simotion-menu-input" id="simotion-posX" value="${currentKf.positionX}" step="1">
            <input type="number" class="simotion-menu-input" id="simotion-posY" value="${currentKf.positionY}" step="1">
          </div>
        </div>

        <div class="simotion-menu-section">
          <label class="simotion-menu-label">Opacité (${(currentKf.opacity * 100).toFixed(0)}%)</label>
          <input type="range" id="simotion-opacity" min="0" max="100" value="${currentKf.opacity * 100}" style="width:100%;">
        </div>

        <div class="simotion-menu-section">
          <label class="simotion-menu-label">Scale (${(currentKf.scale * 100).toFixed(0)}%)</label>
          <input type="range" id="simotion-scale" min="10" max="200" value="${currentKf.scale * 100}" style="width:100%;">
        </div>

        <div class="simotion-menu-section">
          <label class="simotion-menu-label">Rotation (${currentKf.rotation2D}°)</label>
          <input type="range" id="simotion-rotation" min="-180" max="180" value="${currentKf.rotation2D}" style="width:100%;">
        </div>
        ` : ''}

        <button class="simotion-menu-btn simotion-menu-btn-danger" id="simotion-remove-btn" style="margin-top:12px;">
          Supprimer de l'animation
        </button>
      `;

      // Event listeners
      document.getElementById('simotion-edit-name').addEventListener('change', (e) => {
        updateElementName(existingConfig.id, e.target.value);
      });

      document.getElementById('simotion-add-kf-btn').addEventListener('click', () => {
        addKeyframe(existingConfig.id);
        renderMenuContent(item, state.config.htmlElements.find(el => el.id === existingConfig.id));
      });

      document.getElementById('simotion-remove-btn').addEventListener('click', () => {
        removeElement(existingConfig.id);
        closeMenu();
      });

      // Keyframe buttons
      document.querySelectorAll('.simotion-keyframe-btn').forEach(btn => {
        btn.addEventListener('click', () => {
          const index = parseInt(btn.dataset.index);
          // Scroll to keyframe position
          const kf = existingConfig.keyframes[index];
          if (kf) {
            const docHeight = document.documentElement.scrollHeight - window.innerHeight;
            window.scrollTo({ top: kf.scrollPosition * docHeight, behavior: 'smooth' });
          }
        });
      });

      // Property inputs
      if (currentKf) {
        ['posX', 'posY'].forEach(prop => {
          const input = document.getElementById(`simotion-${prop}`);
          if (input) {
            input.addEventListener('change', () => {
              updateKeyframeProperty(existingConfig.id, currentKfIndex,
                prop === 'posX' ? 'positionX' : 'positionY',
                parseFloat(input.value) || 0);
            });
          }
        });

        document.getElementById('simotion-opacity')?.addEventListener('input', (e) => {
          updateKeyframeProperty(existingConfig.id, currentKfIndex, 'opacity', e.target.value / 100);
        });

        document.getElementById('simotion-scale')?.addEventListener('input', (e) => {
          updateKeyframeProperty(existingConfig.id, currentKfIndex, 'scale', e.target.value / 100);
        });

        document.getElementById('simotion-rotation')?.addEventListener('input', (e) => {
          updateKeyframeProperty(existingConfig.id, currentKfIndex, 'rotation2D', parseFloat(e.target.value));
        });
      }
    }
  }

  function findClosestKeyframeIndex(keyframes, scrollProgress) {
    if (!keyframes || keyframes.length === 0) return 0;

    let closest = 0;
    let minDiff = Infinity;

    keyframes.forEach((kf, i) => {
      const diff = Math.abs(kf.scrollPosition - scrollProgress);
      if (diff < minDiff) {
        minDiff = diff;
        closest = i;
      }
    });

    return closest;
  }

  // ============================================
  // CONFIG MANAGEMENT
  // ============================================

  function addElement(item, name) {
    const computedStyle = window.getComputedStyle(item.element);

    const newElement = {
      id: generateId(),
      name: name,
      selector: item.selector,
      originalStyles: {
        position: computedStyle.position,
        transform: computedStyle.transform,
        opacity: computedStyle.opacity,
        width: computedStyle.width,
        height: computedStyle.height,
      },
      visible: true,
      keyframes: [{
        id: generateId(),
        scrollPosition: state.scrollProgress,
        positionX: 0,
        positionY: 0,
        width: 'auto',
        height: 'auto',
        opacity: 1,
        scale: 1,
        rotation2D: 0,
        transformOrigin: 'center center',
      }]
    };

    state.config.htmlElements.push(newElement);
    closeMenu();
    renderAllElements();
  }

  function removeElement(elementId) {
    const index = state.config.htmlElements.findIndex(el => el.id === elementId);
    if (index !== -1) {
      // Reset element styles
      const config = state.config.htmlElements[index];
      const element = reconnectElement(config.selector);
      if (element && config.originalStyles) {
        element.style.transform = config.originalStyles.transform || '';
        element.style.opacity = config.originalStyles.opacity || '';
        element.style.width = config.originalStyles.width || '';
        element.style.height = config.originalStyles.height || '';
      }

      state.config.htmlElements.splice(index, 1);
    }
  }

  function updateElementName(elementId, name) {
    const el = state.config.htmlElements.find(e => e.id === elementId);
    if (el) el.name = name;
  }

  function addKeyframe(elementId) {
    const el = state.config.htmlElements.find(e => e.id === elementId);
    if (!el) return;

    const newKf = {
      id: generateId(),
      scrollPosition: state.scrollProgress,
      positionX: 0,
      positionY: 0,
      width: 'auto',
      height: 'auto',
      opacity: 1,
      scale: 1,
      rotation2D: 0,
      transformOrigin: 'center center',
    };

    el.keyframes.push(newKf);
    el.keyframes.sort((a, b) => a.scrollPosition - b.scrollPosition);
  }

  function updateKeyframeProperty(elementId, keyframeIndex, property, value) {
    const el = state.config.htmlElements.find(e => e.id === elementId);
    if (!el || !el.keyframes[keyframeIndex]) return;

    el.keyframes[keyframeIndex][property] = value;
    renderAllElements();
  }

  // ============================================
  // SAVE / LOAD CONFIG
  // ============================================

  async function loadConfig(url) {
    try {
      const response = await fetch(url);
      if (response.ok) {
        const data = await response.json();
        state.config = data;
        console.log('[Simotion] Config loaded:', state.config.htmlElements.length, 'elements');
        return true;
      }
    } catch (e) {
      console.warn('[Simotion] Could not load config from', url);
    }
    return false;
  }

  function saveConfig() {
    const json = JSON.stringify(state.config, null, 2);

    // Copy to clipboard
    navigator.clipboard.writeText(json).then(() => {
      alert('Configuration copiée dans le presse-papier!\n\nSauvegardez ce JSON dans un fichier.');
    }).catch(() => {
      // Fallback: show in console
      console.log('[Simotion] Configuration:', json);
      alert('Configuration affichée dans la console (F12)');
    });
  }

  function getConfig() {
    return state.config;
  }

  function setConfig(config) {
    state.config = config;
    renderAllElements();
  }

  // ============================================
  // PUBLIC API
  // ============================================

  const Simotion = {
    version: SIMOTION_VERSION,

    /**
     * Initialize Simotion on the page
     * @param {Object} options
     * @param {string} options.configUrl - URL to load config from
     * @param {boolean} options.editMode - Start in edit mode
     */
    async init(options = {}) {
      if (state.initialized) {
        console.warn('[Simotion] Already initialized');
        return;
      }

      console.log(`[Simotion] Initializing v${SIMOTION_VERSION}`);

      // Create UI
      createUI();

      // Load config if URL provided
      if (options.configUrl) {
        state.configUrl = options.configUrl;
        await loadConfig(options.configUrl);
      }

      // Setup scroll listener
      window.addEventListener('scroll', handleScroll, { passive: true });
      handleScroll(); // Initial render

      // Edit mode
      if (options.editMode) {
        Simotion.enableEditMode();
      }

      state.initialized = true;
      console.log('[Simotion] Ready');
    },

    /**
     * Enable edit mode (show toolbar, allow element selection)
     * Le scanner s'active automatiquement
     */
    enableEditMode() {
      state.editMode = true;
      showToolbar();
      enableScanner(); // Scanner activé automatiquement
    },

    /**
     * Disable edit mode
     */
    disableEditMode() {
      state.editMode = false;
      hideToolbar();
      scannerEnabled = false;
      document.removeEventListener('mousemove', handleMouseMove);
      document.removeEventListener('click', handleClick, true);
      hideOverlay();
      closeMenu();
    },

    /**
     * Toggle edit mode
     */
    toggleEditMode() {
      if (state.editMode) {
        Simotion.disableEditMode();
      } else {
        Simotion.enableEditMode();
      }
    },

    /**
     * Get current configuration
     */
    getConfig,

    /**
     * Set configuration
     */
    setConfig,

    /**
     * Save configuration (copy to clipboard)
     */
    saveConfig,

    /**
     * Rescan DOM elements
     */
    rescan: scanDOM,

    /**
     * Get current scroll progress (0-1)
     */
    getScrollProgress() {
      return state.scrollProgress;
    },

    /**
     * Destroy Simotion instance
     */
    destroy() {
      resetAllElements();
      window.removeEventListener('scroll', handleScroll);
      if (uiContainer) {
        uiContainer.remove();
      }
      state.initialized = false;
    }
  };

  // Expose to window
  window.Simotion = Simotion;

})(window);
