/**
 * 3D Scroll Animation Embed Script
 * Usage:
 * <script src="https://yoursite.com/editeur/embed.js"></script>
 * <scroll-3d-animation config="config-url-or-json" height="600vh"></scroll-3d-animation>
 */

(function() {
  'use strict';

  // Define the custom element
  class Scroll3DAnimation extends HTMLElement {
    constructor() {
      super();
      this.attachShadow({ mode: 'open' });
    }

    connectedCallback() {
      const config = this.getAttribute('config');
      const height = this.getAttribute('height') || '600vh';
      const width = this.getAttribute('width') || '100%';

      // Get the base URL (where the script is loaded from)
      const scriptTag = document.currentScript || document.querySelector('script[src*="embed.js"]');
      const scriptSrc = scriptTag ? scriptTag.src : '';
      const baseUrl = scriptSrc ? scriptSrc.substring(0, scriptSrc.lastIndexOf('/')) : '';

      // Construct the viewer URL
      let viewerUrl = `${baseUrl}/viewer`;

      // Add config parameter
      if (config) {
        viewerUrl += `?config=${encodeURIComponent(config)}`;
      }

      // Create iframe wrapper
      const wrapper = document.createElement('div');
      wrapper.style.width = width;
      wrapper.style.height = height;
      wrapper.style.position = 'relative';
      wrapper.style.overflow = 'hidden';

      // Create iframe
      const iframe = document.createElement('iframe');
      iframe.src = viewerUrl;
      iframe.style.width = '100%';
      iframe.style.height = '100%';
      iframe.style.border = 'none';
      iframe.style.display = 'block';
      iframe.setAttribute('scrolling', 'yes');
      iframe.setAttribute('allowfullscreen', 'true');

      wrapper.appendChild(iframe);

      // Apply shadow DOM styles
      const style = document.createElement('style');
      style.textContent = `
        :host {
          display: block;
          width: 100%;
        }
      `;

      this.shadowRoot.appendChild(style);
      this.shadowRoot.appendChild(wrapper);

      // If config is a JSON string, send it via postMessage
      if (config && (config.startsWith('{') || config.startsWith('['))) {
        iframe.addEventListener('load', () => {
          try {
            const configData = JSON.parse(config);
            iframe.contentWindow.postMessage({
              type: '3d-scroll-config',
              config: configData
            }, '*');
          } catch (e) {
            console.error('Failed to parse config JSON:', e);
          }
        });
      }
    }
  }

  // Register the custom element
  if (!customElements.get('scroll-3d-animation')) {
    customElements.define('scroll-3d-animation', Scroll3DAnimation);
  }

  // Also provide a global function for programmatic usage
  window.Scroll3DAnimation = {
    embed: function(container, options) {
      const element = document.createElement('scroll-3d-animation');

      if (options.config) {
        if (typeof options.config === 'object') {
          element.setAttribute('config', JSON.stringify(options.config));
        } else {
          element.setAttribute('config', options.config);
        }
      }

      if (options.height) element.setAttribute('height', options.height);
      if (options.width) element.setAttribute('width', options.width);

      if (typeof container === 'string') {
        container = document.querySelector(container);
      }

      if (container) {
        container.appendChild(element);
      }

      return element;
    }
  };

  console.log('3D Scroll Animation embed script loaded');
})();
