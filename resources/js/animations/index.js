import { initHeroAnimations } from './hero';
import { initScrollTriggers } from './scroll-triggers';
import { initHoverEffects } from './hover-effects';
import { initSvgBackgroundAuto } from './svg-background';

// Detect mobile/touch devices
const isMobile = () => window.innerWidth <= 768 || 'ontouchstart' in window || navigator.maxTouchPoints > 0;

export function initAnimations() {
    // Check for reduced motion preference
    const prefersReducedMotion = window.matchMedia('(prefers-reduced-motion: reduce)');

    if (!prefersReducedMotion.matches) {
        // Use auto-detection for SVG background (lite version on mobile)
        initSvgBackgroundAuto();

        // Initialize other animations
        initHeroAnimations();
        initScrollTriggers();

        // Only enable hover effects on non-touch devices
        if (!isMobile()) {
            initHoverEffects();
        }
    } else {
        // For users who prefer reduced motion, just show elements immediately
        import('gsap').then(({ gsap }) => {
            gsap.set('.code-line, .hero-actions, .section-code, .card, .project-card, .timeline-item, .stat-card, .contact-card', {
                opacity: 1,
                x: 0,
                y: 0,
                rotateY: 0
            });
        });
    }
}
