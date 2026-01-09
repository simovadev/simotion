<script>
/**
 * Smart Visitor Tracker
 * Tracks only real users with interaction validation and bot detection
 */

class SmartVisitorTracker {
    constructor() {
        this.hasInteracted = false;
        this.startTime = Date.now();
        this.tracked = false;
        this.interactionTypes = [];

        this.init();
    }

    init() {
        // Attendre une interaction réelle (scroll, clic, mouvement, toucher)
        const interactionEvents = [
            { name: 'scroll', once: false },
            { name: 'click', once: true },
            { name: 'mousemove', once: false },
            { name: 'keypress', once: true },
            { name: 'touchstart', once: true }
        ];

        interactionEvents.forEach(({name, once}) => {
            const handler = () => {
                if (!this.interactionTypes.includes(name)) {
                    this.interactionTypes.push(name);
                }

                if (!this.hasInteracted) {
                    this.hasInteracted = true;
                    this.scheduleTracking();
                }
            };

            document.addEventListener(name, handler, { once, passive: true });
        });

        // Ou après 10 secondes de présence sans interaction (visiteur qui lit)
        setTimeout(() => {
            if (!this.tracked) {
                this.trackVisitor();
            }
        }, 10000);
    }

    scheduleTracking() {
        // Attendre encore 3 secondes après la première interaction
        // pour s'assurer que c'est un vrai utilisateur
        setTimeout(() => {
            if (!this.tracked) {
                this.trackVisitor();
            }
        }, 3000);
    }

    async trackVisitor() {
        if (this.tracked) return;

        const timeOnPage = Math.floor((Date.now() - this.startTime) / 1000);

        // Ne pas tracker si < 2 secondes (probablement un bot ou rebond)
        if (timeOnPage < 2) {
            console.log('[Tracker] Too short visit, not tracking');
            return;
        }

        this.tracked = true;

        const trackingData = {
            page: window.location.pathname,
            referrer: document.referrer || 'direct',
            timeOnPage: timeOnPage,
            screenSize: `${screen.width}x${screen.height}`,
            language: navigator.language || navigator.userLanguage
        };

        try {
            // Récupérer le token CSRF
            const csrfToken = document.querySelector('meta[name="csrf-token"]')?.content;

            const response = await fetch('/api/track-visitor', {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'Accept': 'application/json',
                    ...(csrfToken && { 'X-CSRF-TOKEN': csrfToken })
                },
                body: JSON.stringify(trackingData)
            });

            if (response.ok) {
                const result = await response.json();
                console.log('[Tracker] Visit tracked:', result.message);
            } else {
                console.warn('[Tracker] Failed to track visit:', response.status);
            }
        } catch (error) {
            console.error('[Tracker] Error tracking visit:', error);
        }
    }

    // Track when user leaves (optional - for time on page)
    trackBeforeUnload() {
        if (!this.tracked) return;

        const timeOnPage = Math.floor((Date.now() - this.startTime) / 1000);

        // Utiliser sendBeacon pour envoyer les données même si la page se ferme
        const csrfToken = document.querySelector('meta[name="csrf-token"]')?.content;
        const data = JSON.stringify({
            page: window.location.pathname,
            timeOnPage: timeOnPage
        });

        navigator.sendBeacon('/api/track-visitor', data);
    }
}

// Initialiser le tracker quand le DOM est prêt
if (document.readyState === 'loading') {
    document.addEventListener('DOMContentLoaded', () => {
        window.visitorTracker = new SmartVisitorTracker();
    });
} else {
    window.visitorTracker = new SmartVisitorTracker();
}

// Optional: Track before page unload
window.addEventListener('beforeunload', () => {
    if (window.visitorTracker) {
        window.visitorTracker.trackBeforeUnload();
    }
});
</script>
