/**
 * Visitor Counter Animation
 * Fetches data from Cloudflare Analytics API and animates the counters
 */

class VisitorCounter {
    constructor() {
        this.counters = {
            total: document.getElementById('total-visitors'),
            today: document.getElementById('visitors-today'),
            month: document.getElementById('visitors-month')
        };

        this.loadingIndicators = document.querySelectorAll('.loading-indicator');
        this.errorMessage = document.getElementById('error-message');

        this.init();
    }

    /**
     * Initialize the counter
     */
    async init() {
        // Check if we're on the home page
        if (!this.counters.total) return;

        try {
            // Fetch data from API
            const data = await this.fetchVisitorStats();

            if (data && data.success) {
                // Hide loading indicators
                this.hideLoadingIndicators();

                // Animate counters
                this.animateCounter(this.counters.total, data.data.total_visitors);
                this.animateCounter(this.counters.today, data.data.visitors_today);
                this.animateCounter(this.counters.month, data.data.visitors_month);
            } else {
                this.showError();
            }
        } catch (error) {
            console.error('Error loading visitor stats:', error);
            this.showError();
        }
    }

    /**
     * Fetch visitor stats from API
     */
    async fetchVisitorStats() {
        try {
            const response = await fetch('/api/visitor-stats');
            return await response.json();
        } catch (error) {
            console.error('API fetch error:', error);
            return null;
        }
    }

    /**
     * Animate a counter from 0 to target value
     * @param {HTMLElement} element
     * @param {number} target
     */
    animateCounter(element, target) {
        if (!element) return;

        const duration = 2000; // 2 seconds
        const start = 0;
        const increment = target / (duration / 16); // 60fps
        let current = start;

        // Format number with thousands separator
        const formatNumber = (num) => {
            return Math.floor(num).toLocaleString('fr-FR');
        };

        const timer = setInterval(() => {
            current += increment;

            if (current >= target) {
                element.textContent = formatNumber(target);
                clearInterval(timer);
            } else {
                element.textContent = formatNumber(current);
            }
        }, 16);

        // Store target for future reference
        element.setAttribute('data-target', target);
    }

    /**
     * Hide loading indicators
     */
    hideLoadingIndicators() {
        this.loadingIndicators.forEach(indicator => {
            indicator.style.opacity = '0';
            setTimeout(() => {
                indicator.style.display = 'none';
            }, 300);
        });
    }

    /**
     * Show error message
     */
    showError() {
        this.hideLoadingIndicators();

        if (this.errorMessage) {
            this.errorMessage.classList.remove('hidden');
        }

        // Set default values
        if (this.counters.total) this.counters.total.textContent = '--';
        if (this.counters.today) this.counters.today.textContent = '--';
        if (this.counters.month) this.counters.month.textContent = '--';
    }

    /**
     * Refresh the counter data
     */
    async refresh() {
        // Reset counters
        Object.values(this.counters).forEach(counter => {
            if (counter) counter.textContent = '0';
        });

        // Show loading indicators
        this.loadingIndicators.forEach(indicator => {
            indicator.style.display = 'block';
            indicator.style.opacity = '1';
        });

        // Hide error message
        if (this.errorMessage) {
            this.errorMessage.classList.add('hidden');
        }

        // Re-init
        await this.init();
    }
}

// Initialize when DOM is ready
if (document.readyState === 'loading') {
    document.addEventListener('DOMContentLoaded', () => {
        window.visitorCounter = new VisitorCounter();
    });
} else {
    window.visitorCounter = new VisitorCounter();
}

// Export for module usage
if (typeof module !== 'undefined' && module.exports) {
    module.exports = VisitorCounter;
}
