/**
 * Simotion Widget - Animation Editor Injectable
 *
 * Usage:
 * <script src="http://localhost:8000/widget/simotion-widget.js"
 *         data-project-id="YOUR_PROJECT_ID"></script>
 *
 * Cela charge l'éditeur 3D complet dans la page pour éditer les animations.
 */

(function() {
    'use strict';

    // Configuration
    const CONFIG = {
        editorUrl: 'http://localhost:8000/editeur/index.html',  // URL de l'éditeur (build statique dans Laravel)
        apiUrl: '/api/simotion',  // URL relative pour l'API
        version: '2.0.0'
    };

    class SimotionWidget {
        constructor() {
            this.projectId = null;
            this.isEditorOpen = false;
            this.editorIframe = null;
            this.animationConfig = null;
            this.overlayContainer = null;

            console.log('[Simotion Widget] Initializing v' + CONFIG.version);
            this.init();
        }

        /**
         * Initialisation du widget
         */
        init() {
            // Récupérer le project-id depuis le script tag
            const scriptTag = document.currentScript || this.findScriptTag();

            if (scriptTag) {
                this.projectId = scriptTag.getAttribute('data-project-id');
                console.log('[Simotion Widget] Project ID:', this.projectId);
            }

            // Attendre que le DOM soit chargé
            if (document.readyState === 'loading') {
                document.addEventListener('DOMContentLoaded', () => this.setup());
            } else {
                this.setup();
            }
        }

        /**
         * Trouver le script tag du widget
         */
        findScriptTag() {
            const scripts = document.getElementsByTagName('script');
            for (let script of scripts) {
                if (script.src && script.src.includes('simotion-widget.js')) {
                    return script;
                }
            }
            return null;
        }

        /**
         * Configuration initiale
         */
        async setup() {
            console.log('[Simotion Widget] Setting up...');

            // Charger la configuration depuis l'API
            if (this.projectId) {
                await this.loadProjectConfig();
            }

            // Créer le bouton d'édition flottant
            this.createEditorButton();

            // Injecter les styles
            this.injectStyles();

            console.log('[Simotion Widget] Ready ✓');
        }

        /**
         * Charger la configuration du projet depuis l'API
         */
        async loadProjectConfig() {
            try {
                const response = await fetch(`${CONFIG.apiUrl}/projects/${this.projectId}/config`);

                if (response.ok) {
                    const data = await response.json();
                    this.animationConfig = data;
                    console.log('[Simotion Widget] Config loaded:', this.animationConfig);

                    // Appliquer les animations si elles existent
                    if (this.animationConfig && this.animationConfig.htmlAnimations) {
                        this.applyAnimations(this.animationConfig);
                    }
                } else {
                    console.warn('[Simotion Widget] No saved config, starting fresh');
                }
            } catch (error) {
                console.warn('[Simotion Widget] Could not load config:', error.message);
            }
        }

        /**
         * Créer le bouton flottant pour ouvrir l'éditeur
         */
        createEditorButton() {
            const button = document.createElement('button');
            button.id = 'simotion-editor-button';
            button.innerHTML = `
                <svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                    <path d="M11 4H4a2 2 0 0 0-2 2v14a2 2 0 0 0 2 2h14a2 2 0 0 0 2-2v-7"></path>
                    <path d="M18.5 2.5a2.121 2.121 0 0 1 3 3L12 15l-4 1 1-4 9.5-9.5z"></path>
                </svg>
                <span>Éditer les Animations</span>
            `;

            button.addEventListener('click', () => this.toggleEditor());
            document.body.appendChild(button);

            console.log('[Simotion Widget] Editor button created');
        }

        /**
         * Ouvrir/Fermer l'éditeur
         */
        toggleEditor() {
            if (this.isEditorOpen) {
                this.closeEditor();
            } else {
                this.openEditor();
            }
        }

        /**
         * Ouvrir l'éditeur dans une iframe plein écran
         */
        openEditor() {
            console.log('[Simotion Widget] Opening editor...');

            // Créer le conteneur overlay
            this.overlayContainer = document.createElement('div');
            this.overlayContainer.id = 'simotion-editor-overlay';
            this.overlayContainer.innerHTML = `
                <div class="simotion-loading">
                    <div class="simotion-spinner"></div>
                    <p>Chargement de l'éditeur...</p>
                </div>
                <iframe id="simotion-editor-iframe" src="${CONFIG.editorUrl}"></iframe>
            `;

            document.body.appendChild(this.overlayContainer);

            // Références
            this.editorIframe = document.getElementById('simotion-editor-iframe');
            const loadingDiv = this.overlayContainer.querySelector('.simotion-loading');

            // Masquer le loading une fois l'iframe chargée
            this.editorIframe.addEventListener('load', () => {
                console.log('[Simotion Widget] Editor iframe loaded');
                if (loadingDiv) {
                    loadingDiv.style.display = 'none';
                }
            });

            // Gérer les erreurs de chargement
            this.editorIframe.addEventListener('error', () => {
                console.error('[Simotion Widget] Failed to load editor iframe');
                if (loadingDiv) {
                    loadingDiv.innerHTML = '<p style="color: #ef4444;">⚠️ Erreur de chargement. Vérifiez que l\'éditeur est accessible sur ' + CONFIG.editorUrl + '</p>';
                }
            });

            // Listener pour recevoir des messages de l'iframe
            window.addEventListener('message', (event) => this.handleIframeMessage(event));

            this.isEditorOpen = true;
            document.body.style.overflow = 'hidden';

            console.log('[Simotion Widget] Editor opened');
        }

        /**
         * Fermer l'éditeur
         */
        closeEditor() {
            if (this.overlayContainer) {
                this.overlayContainer.remove();
                this.overlayContainer = null;
                this.editorIframe = null;
            }

            this.isEditorOpen = false;
            document.body.style.overflow = '';

            console.log('[Simotion Widget] Editor closed');
        }

        /**
         * Gérer les messages de l'iframe
         */
        handleIframeMessage(event) {
            // Vérifier l'origine pour la sécurité (comparer juste l'origine, pas l'URL complète)
            const editorOrigin = new URL(CONFIG.editorUrl).origin;
            if (event.origin !== editorOrigin) {
                console.warn('[Simotion Widget] Message ignored from origin:', event.origin, '(expected:', editorOrigin, ')');
                return;
            }

            console.log('[Simotion Widget] Received message from editor:', event.data);
            const { type, data } = event.data;

            switch(type) {
                case 'config-updated':
                    this.animationConfig = data;
                    console.log('[Simotion Widget] Config updated from editor:', data);
                    break;

                case 'animation-preview':
                    this.applyAnimations(data);
                    console.log('[Simotion Widget] Previewing animation:', data);
                    break;

                case 'editor-ready':
                    // Capturer le HTML de la page actuelle (sans le widget)
                    const pageHTML = this.capturePageHTML();

                    // Envoyer la config et le HTML à l'éditeur
                    this.sendToEditor('load-config', {
                        config: this.animationConfig,
                        projectId: this.projectId,
                        html: pageHTML,
                        url: window.location.href
                    });
                    break;

                case 'close-editor':
                    this.closeEditor();
                    break;

                case 'save-config':
                    this.saveConfig();
                    break;
            }
        }

        /**
         * Capturer le HTML de la page actuelle
         */
        capturePageHTML() {
            // Cloner le document
            const clone = document.documentElement.cloneNode(true);

            // Supprimer les éléments du widget
            const widgetButton = clone.querySelector('#simotion-editor-button');
            const widgetOverlay = clone.querySelector('#simotion-editor-overlay');
            const widgetScripts = clone.querySelectorAll('script[src*="simotion-widget"]');

            if (widgetButton) widgetButton.remove();
            if (widgetOverlay) widgetOverlay.remove();
            widgetScripts.forEach(script => script.remove());

            // Retourner le HTML nettoyé
            return clone.outerHTML;
        }

        /**
         * Envoyer un message à l'iframe éditeur
         */
        sendToEditor(type, data) {
            if (this.editorIframe && this.editorIframe.contentWindow) {
                this.editorIframe.contentWindow.postMessage({ type, data }, CONFIG.editorUrl);
            }
        }

        /**
         * Sauvegarder la configuration
         */
        async saveConfig() {
            if (!this.animationConfig) {
                alert('Aucune configuration à sauvegarder');
                return;
            }

            console.log('[Simotion Widget] Saving config...');

            try {
                const response = await fetch(`${CONFIG.apiUrl}/projects/${this.projectId}`, {
                    method: 'PUT',
                    headers: {
                        'Content-Type': 'application/json',
                    },
                    body: JSON.stringify({
                        config: this.animationConfig
                    })
                });

                if (response.ok) {
                    console.log('[Simotion Widget] Config saved ✓');
                    this.showNotification('✓ Configuration sauvegardée', 'success');
                } else {
                    throw new Error('Erreur lors de la sauvegarde');
                }
            } catch (error) {
                console.error('[Simotion Widget] Save error:', error);
                this.showNotification('✗ Erreur lors de la sauvegarde', 'error');
            }
        }

        /**
         * Appliquer les animations sur la page actuelle
         */
        applyAnimations(config) {
            console.log('[Simotion Widget] Applying animations:', config);

            if (!config || !config.htmlAnimations) return;

            // Démarrer le scroll listener
            this.initScrollAnimations(config.htmlAnimations);
        }

        /**
         * Initialiser les animations au scroll
         */
        initScrollAnimations(animations) {
            let scrollProgress = 0;

            const updateScrollProgress = () => {
                const scrollY = window.scrollY;
                const maxScroll = document.documentElement.scrollHeight - window.innerHeight;
                scrollProgress = maxScroll > 0 ? scrollY / maxScroll : 0;

                this.updateAnimations(animations, scrollProgress);
            };

            window.addEventListener('scroll', updateScrollProgress, { passive: true });
            updateScrollProgress(); // Initial update

            console.log('[Simotion Widget] Scroll animations initialized with', animations.length, 'elements');
        }

        /**
         * Mettre à jour les animations en fonction du scroll
         */
        updateAnimations(animations, scrollProgress) {
            animations.forEach(animation => {
                const element = document.querySelector(animation.selector);
                if (!element) return;

                // Trouver les keyframes autour du scroll actuel
                const keyframes = animation.keyframes;
                if (!keyframes || keyframes.length < 1) return;

                // Trouver les keyframes avant et après
                let startKf = keyframes[0];
                let endKf = keyframes[keyframes.length - 1];

                for (let i = 0; i < keyframes.length - 1; i++) {
                    if (scrollProgress >= keyframes[i].scrollPosition &&
                        scrollProgress <= keyframes[i + 1].scrollPosition) {
                        startKf = keyframes[i];
                        endKf = keyframes[i + 1];
                        break;
                    }
                }

                // Calculer le progress local entre les keyframes
                const kfRange = endKf.scrollPosition - startKf.scrollPosition;
                const localProgress = kfRange > 0
                    ? (scrollProgress - startKf.scrollPosition) / kfRange
                    : 0;

                // Appliquer les styles interpolés
                const styles = this.interpolateStyles(startKf.styles, endKf.styles, localProgress);
                Object.assign(element.style, styles);
            });
        }

        /**
         * Interpoler entre deux ensembles de styles
         */
        interpolateStyles(startStyles, endStyles, progress) {
            const result = {};

            Object.keys(endStyles).forEach(prop => {
                const start = startStyles[prop];
                const end = endStyles[prop];

                if (typeof end === 'number') {
                    result[prop] = start + (end - start) * progress;
                } else if (typeof end === 'string') {
                    // Parse numeric values from strings (e.g., "100px", "0.5")
                    const startNum = parseFloat(start) || 0;
                    const endNum = parseFloat(end) || 0;
                    const unit = end.replace(/[0-9.-]/g, '') || '';
                    result[prop] = (startNum + (endNum - startNum) * progress) + unit;
                } else {
                    result[prop] = end;
                }
            });

            return result;
        }

        /**
         * Afficher une notification
         */
        showNotification(message, type = 'info') {
            const notification = document.createElement('div');
            notification.className = `simotion-notification simotion-notification-${type}`;
            notification.textContent = message;

            document.body.appendChild(notification);

            setTimeout(() => {
                notification.classList.add('show');
            }, 10);

            setTimeout(() => {
                notification.classList.remove('show');
                setTimeout(() => notification.remove(), 300);
            }, 3000);
        }

        /**
         * Injecter les styles CSS
         */
        injectStyles() {
            const style = document.createElement('style');
            style.textContent = `
                /* Bouton flottant */
                #simotion-editor-button {
                    position: fixed;
                    bottom: 20px;
                    right: 20px;
                    background: linear-gradient(135deg, #3b82f6, #8b5cf6);
                    color: white;
                    border: none;
                    border-radius: 50px;
                    padding: 12px 24px;
                    font-size: 14px;
                    font-weight: 600;
                    cursor: pointer;
                    box-shadow: 0 4px 20px rgba(59, 130, 246, 0.4);
                    z-index: 999999;
                    display: flex;
                    align-items: center;
                    gap: 8px;
                    transition: all 0.3s ease;
                    font-family: -apple-system, BlinkMacSystemFont, 'Segoe UI', Roboto, sans-serif;
                }

                #simotion-editor-button:hover {
                    transform: translateY(-2px);
                    box-shadow: 0 6px 25px rgba(59, 130, 246, 0.5);
                }

                #simotion-editor-button svg {
                    width: 20px;
                    height: 20px;
                }

                /* Overlay éditeur */
                #simotion-editor-overlay {
                    position: fixed;
                    top: 0;
                    left: 0;
                    right: 0;
                    bottom: 0;
                    background: rgba(0, 0, 0, 0.95);
                    z-index: 1000000;
                }

                .simotion-loading {
                    position: absolute;
                    top: 50%;
                    left: 50%;
                    transform: translate(-50%, -50%);
                    text-align: center;
                    color: white;
                    z-index: 10;
                }

                .simotion-loading p {
                    margin-top: 20px;
                    font-size: 16px;
                    font-weight: 600;
                    font-family: -apple-system, BlinkMacSystemFont, 'Segoe UI', Roboto, sans-serif;
                }

                .simotion-spinner {
                    width: 50px;
                    height: 50px;
                    margin: 0 auto;
                    border: 4px solid rgba(255, 255, 255, 0.2);
                    border-top-color: #3b82f6;
                    border-radius: 50%;
                    animation: simotion-spin 1s linear infinite;
                }

                @keyframes simotion-spin {
                    to { transform: rotate(360deg); }
                }

                #simotion-editor-iframe {
                    position: absolute;
                    top: 0;
                    left: 0;
                    width: 100%;
                    height: 100%;
                    border: none;
                    background: #0a0a0a;
                }

                /* Notifications */
                .simotion-notification {
                    position: fixed;
                    top: 20px;
                    right: 20px;
                    padding: 16px 24px;
                    border-radius: 12px;
                    color: white;
                    font-family: -apple-system, BlinkMacSystemFont, 'Segoe UI', Roboto, sans-serif;
                    font-size: 14px;
                    font-weight: 600;
                    z-index: 1000001;
                    opacity: 0;
                    transform: translateX(100px);
                    transition: all 0.3s ease;
                    box-shadow: 0 4px 20px rgba(0, 0, 0, 0.3);
                }

                .simotion-notification.show {
                    opacity: 1;
                    transform: translateX(0);
                }

                .simotion-notification-success {
                    background: linear-gradient(135deg, #10b981, #059669);
                }

                .simotion-notification-error {
                    background: linear-gradient(135deg, #ef4444, #dc2626);
                }

                .simotion-notification-info {
                    background: linear-gradient(135deg, #3b82f6, #2563eb);
                }
            `;

            document.head.appendChild(style);
        }
    }

    // Auto-initialisation
    window.SimotionWidget = new SimotionWidget();

})();
