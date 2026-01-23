'use client';

import { useEffect, useCallback, useState } from 'react';

/**
 * WidgetBridge - Gère la communication entre l'éditeur et le widget parent
 *
 * Ce composant écoute les messages postMessage du widget parent
 * et envoie les mises à jour de configuration.
 */

interface WidgetConfig {
    projectId: string;
    config: any;
}

interface WidgetBridgeProps {
    onConfigLoad?: (config: any) => void;
    onProjectIdChange?: (projectId: string) => void;
    onHTMLLoad?: (html: string, url: string) => void;
}

export function WidgetBridge({ onConfigLoad, onProjectIdChange, onHTMLLoad }: WidgetBridgeProps) {
    const [isEmbedded, setIsEmbedded] = useState(false);
    const [projectId, setProjectId] = useState<string | null>(null);
    const [pageHTML, setPageHTML] = useState<string | null>(null);
    const [pageURL, setPageURL] = useState<string | null>(null);

    /**
     * Envoyer un message au widget parent
     */
    const sendToParent = useCallback((type: string, data: any) => {
        if (window.parent !== window) {
            window.parent.postMessage({ type, data }, '*');
            console.log('[WidgetBridge] Sent to parent:', type, data);
        }
    }, []);

    /**
     * Gérer les messages entrants
     */
    const handleMessage = useCallback((event: MessageEvent) => {
        // Ignorer les messages de la même fenêtre
        if (event.source === window) return;

        const { type, data } = event.data || {};

        console.log('[WidgetBridge] Received message:', type, data);

        switch (type) {
            case 'load-config':
                if (data?.config) {
                    onConfigLoad?.(data.config);
                }
                if (data?.projectId) {
                    setProjectId(data.projectId);
                    onProjectIdChange?.(data.projectId);
                }
                if (data?.html && data?.url) {
                    console.log('[WidgetBridge] Received HTML from parent page:', data.url);
                    setPageHTML(data.html);
                    setPageURL(data.url);
                    onHTMLLoad?.(data.html, data.url);
                }
                break;

            case 'get-config':
                // Le parent demande la config actuelle
                // TODO: Implémenter getConfig depuis le store
                break;

            default:
                break;
        }
    }, [onConfigLoad, onProjectIdChange]);

    /**
     * Initialisation
     */
    useEffect(() => {
        // Vérifier si on est dans une iframe
        const embedded = window.parent !== window;
        setIsEmbedded(embedded);

        if (embedded) {
            console.log('[WidgetBridge] Running in iframe mode');

            // Écouter les messages
            window.addEventListener('message', handleMessage);

            // Signaler au parent que l'éditeur est prêt
            sendToParent('editor-ready', {
                version: '2.0.0',
                features: ['keyframes', 'sequences', 'camera-paths', 'presets']
            });

            return () => {
                window.removeEventListener('message', handleMessage);
            };
        } else {
            console.log('[WidgetBridge] Running standalone');
        }
    }, [handleMessage, sendToParent]);

    /**
     * Notifier le parent d'une mise à jour de config
     */
    const notifyConfigUpdate = useCallback((config: any) => {
        if (isEmbedded) {
            sendToParent('config-updated', config);
        }
    }, [isEmbedded, sendToParent]);

    /**
     * Envoyer un preview d'animation au parent
     */
    const sendAnimationPreview = useCallback((animation: any) => {
        if (isEmbedded) {
            sendToParent('animation-preview', animation);
        }
    }, [isEmbedded, sendToParent]);

    // Exposer les fonctions globalement pour les autres composants
    useEffect(() => {
        if (typeof window !== 'undefined') {
            (window as any).__widgetBridge = {
                notifyConfigUpdate,
                sendAnimationPreview,
                isEmbedded,
                projectId,
                pageHTML,
                pageURL
            };
        }
    }, [notifyConfigUpdate, sendAnimationPreview, isEmbedded, projectId, pageHTML, pageURL]);

    /**
     * Fermer l'éditeur (envoyer message au parent)
     */
    const handleClose = useCallback(() => {
        sendToParent('close-editor', {});
    }, [sendToParent]);

    // Ce composant ne rend rien visuellement
    // Mais affiche une barre d'info si en mode embed
    if (!isEmbedded) return null;

    // HIDDEN for clean iOS-style UI - Barre masquée pour interface épurée
    return false && (
        <div
            style={{
                position: 'fixed',
                bottom: 0,
                left: 0,
                right: 0,
                background: 'linear-gradient(135deg, #3b82f6, #8b5cf6)',
                color: 'white',
                padding: '8px 16px',
                fontSize: '12px',
                fontWeight: 600,
                display: 'flex',
                justifyContent: 'space-between',
                alignItems: 'center',
                zIndex: 9999
            }}
        >
            <span>
                Mode Widget • Projet: {projectId || 'Non défini'}
            </span>
            <div style={{ display: 'flex', alignItems: 'center', gap: '16px' }}>
                <span>
                    Les modifications sont envoyées automatiquement au widget parent
                </span>
                <button
                    onClick={handleClose}
                    style={{
                        background: 'rgba(255, 255, 255, 0.2)',
                        border: 'none',
                        borderRadius: '6px',
                        color: 'white',
                        padding: '6px 12px',
                        fontSize: '12px',
                        fontWeight: 600,
                        cursor: 'pointer',
                        transition: 'background 0.2s',
                    }}
                    onMouseEnter={(e) => {
                        e.currentTarget.style.background = 'rgba(255, 255, 255, 0.3)';
                    }}
                    onMouseLeave={(e) => {
                        e.currentTarget.style.background = 'rgba(255, 255, 255, 0.2)';
                    }}
                >
                    ✕ Fermer
                </button>
            </div>
        </div>
    );
}

/**
 * Hook pour utiliser le bridge depuis n'importe quel composant
 */
export function useWidgetBridge() {
    const [bridge, setBridge] = useState<{
        notifyConfigUpdate: (config: any) => void;
        sendAnimationPreview: (animation: any) => void;
        isEmbedded: boolean;
        projectId: string | null;
    } | null>(null);

    useEffect(() => {
        if (typeof window !== 'undefined' && (window as any).__widgetBridge) {
            setBridge((window as any).__widgetBridge);
        }
    }, []);

    return bridge;
}
