import './bootstrap';
import gsap from 'gsap';
import ScrollTrigger from 'gsap/ScrollTrigger';
import { TextPlugin } from 'gsap/TextPlugin';
import { ScrollToPlugin } from 'gsap/ScrollToPlugin';

// Register GSAP plugins
gsap.registerPlugin(ScrollTrigger, TextPlugin, ScrollToPlugin);

// Expose GSAP globally for inline scripts
window.gsap = gsap;
window.ScrollTrigger = ScrollTrigger;

// Import animation modules
import { initAnimations } from './animations';
import { initVideoPlayers } from './components/video-player';
import { initProjectsPagination } from './components/projects-pagination';

// Initialize when DOM is ready
document.addEventListener('DOMContentLoaded', () => {
    initAnimations();
    initVideoPlayers();
    initProjectsPagination();
});
