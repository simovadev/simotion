<section id="stats">
    <div class="max-w-7xl mx-auto px-6">
        <div class="section-header">
            <div class="section-code">
                <div class="section-line">
                    <span class="line-num">8</span>
                    <span class="line-content"><span class="c-comment">// Statistiques</span></span>
                </div>
                <div class="section-line">
                    <span class="line-num">9</span>
                    <span class="line-content">
                        <span class="c-tag">&lt;h2&gt;</span><span class="c-text">Sites qui</span> <span class="c-accent">performent</span><span class="c-tag">&lt;/h2&gt;</span>
                    </span>
                </div>
            </div>
        </div>

        <div class="stats-grid">
            <!-- Card 1: Projects Completed -->
            <div class="stat-card">
                <div class="stat-code-header">
                    <span class="c-keyword">const</span> <span class="c-variable">projetsRéalisés</span> <span class="c-text">=</span>
                </div>
                <div class="stat-value-wrapper">
                    <span id="projects-completed" class="stat-value" data-target="22">22</span>
                </div>
                <div class="stat-label">
                    <span class="c-comment">// depuis le lancement</span>
                </div>
                <div class="stat-indicator">
                    <span class="stat-dot"></span>
                    <span class="stat-indicator-text">Projets terminés</span>
                </div>
            </div>

            <!-- Card 2: Visitors Today -->
            <div class="stat-card">
                <div class="stat-code-header">
                    <span class="c-keyword">const</span> <span class="c-variable">visiteursAujourdhui</span> <span class="c-text">=</span>
                </div>
                <div class="stat-value-wrapper">
                    <span id="visitors-today" class="stat-value" data-target="0">0</span>
                </div>
                <div class="stat-label">
                    <span class="c-comment">// dernières 24h</span>
                </div>
                <div class="stat-indicator">
                    <span class="stat-dot"></span>
                    <span class="stat-indicator-text">En temps réel</span>
                </div>
            </div>

            <!-- Card 3: Total Visitors -->
            <div class="stat-card">
                <div class="stat-code-header">
                    <span class="c-keyword">const</span> <span class="c-variable">totalVisiteurs</span> <span class="c-text">=</span>
                </div>
                <div class="stat-value-wrapper">
                    <span id="total-visitors" class="stat-value" data-target="0">0</span>
                </div>
                <div class="stat-label">
                    <span class="c-comment">// depuis le lancement</span>
                </div>
                <div class="stat-indicator">
                    <span class="stat-dot"></span>
                    <span class="stat-indicator-text">Visiteurs uniques</span>
                </div>
            </div>
        </div>

        <!-- Error Message -->
        <div id="error-message" class="hidden mt-8 p-4 border border-red-500/30 rounded-lg text-center bg-red-950/20">
            <span class="c-comment">// Erreur: impossible de charger les statistiques</span>
        </div>
    </div>
</section>

<style>
/* ========== STATS SECTION ========== */
#stats {
    padding: 100px 0;
    position: relative;
}

/* Stats Grid */
.stats-grid {
    display: grid;
    grid-template-columns: repeat(3, 1fr);
    gap: 24px;
    margin-top: 60px;
}

@media (max-width: 768px) {
    .stats-grid {
        grid-template-columns: 1fr;
        gap: 16px;
        margin-top: 40px;
    }
}

/* Stat Card */
.stat-card {
    background: linear-gradient(135deg, rgba(26, 26, 26, 0.6) 0%, rgba(13, 13, 13, 0.8) 100%);
    border: 1px solid rgba(255, 255, 255, 0.05);
    border-radius: 16px;
    padding: 32px;
    position: relative;
    overflow: hidden;
    transition: all 0.4s cubic-bezier(0.4, 0, 0.2, 1);
    opacity: 0;
    transform: translateY(30px);
    animation: statCardAppear 0.6s ease-out forwards;
}

.stat-card:nth-child(1) { animation-delay: 0.1s; }
.stat-card:nth-child(2) { animation-delay: 0.2s; }
.stat-card:nth-child(3) { animation-delay: 0.3s; }

@keyframes statCardAppear {
    to {
        opacity: 1;
        transform: translateY(0);
    }
}

.stat-card::before {
    content: '';
    position: absolute;
    top: 0;
    left: 0;
    right: 0;
    height: 2px;
    background: linear-gradient(90deg, transparent, var(--c-accent), transparent);
    opacity: 0;
    transition: opacity 0.4s ease;
}

.stat-card:hover {
    transform: translateY(-4px);
    border-color: rgba(255, 77, 0, 0.3);
    box-shadow: 0 20px 40px rgba(0, 0, 0, 0.3), 0 0 60px rgba(255, 77, 0, 0.1);
}

.stat-card:hover::before {
    opacity: 1;
}

/* Code Header */
.stat-code-header {
    font-family: 'JetBrains Mono', 'Fira Code', monospace;
    font-size: 0.875rem;
    margin-bottom: 12px;
    display: flex;
    align-items: center;
    gap: 8px;
}

/* Stat Value */
.stat-value-wrapper {
    margin: 16px 0;
}

.stat-value {
    font-family: 'JetBrains Mono', 'Fira Code', monospace;
    font-size: 3.5rem;
    font-weight: 700;
    color: #fff;
    line-height: 1;
    display: inline-block;
    background: linear-gradient(135deg, #ffffff 0%, #cccccc 100%);
    -webkit-background-clip: text;
    -webkit-text-fill-color: transparent;
    background-clip: text;
    transition: transform 0.3s ease;
    font-variant-numeric: tabular-nums;
}

.stat-card:hover .stat-value {
    transform: scale(1.05);
}

@media (max-width: 768px) {
    .stat-value {
        font-size: 2.5rem;
    }
}

/* Stat Label */
.stat-label {
    font-family: 'JetBrains Mono', 'Fira Code', monospace;
    font-size: 0.8rem;
    margin-bottom: 20px;
}

/* Stat Indicator */
.stat-indicator {
    display: flex;
    align-items: center;
    gap: 8px;
    padding-top: 16px;
    border-top: 1px solid rgba(255, 255, 255, 0.05);
}

.stat-dot {
    width: 8px;
    height: 8px;
    background: var(--c-accent);
    border-radius: 50%;
    animation: pulse 2s ease-in-out infinite;
}

@keyframes pulse {
    0%, 100% {
        opacity: 1;
        box-shadow: 0 0 0 0 rgba(255, 77, 0, 0.4);
    }
    50% {
        opacity: 0.8;
        box-shadow: 0 0 0 8px rgba(255, 77, 0, 0);
    }
}

.stat-indicator-text {
    font-size: 0.75rem;
    color: #666;
    text-transform: uppercase;
    letter-spacing: 0.05em;
}

/* Loading State */
.stat-card.loading .stat-value {
    background: linear-gradient(90deg, #333 25%, #444 50%, #333 75%);
    background-size: 200% 100%;
    -webkit-background-clip: text;
    -webkit-text-fill-color: transparent;
    animation: shimmer 1.5s infinite;
}

@keyframes shimmer {
    0% { background-position: 200% 0; }
    100% { background-position: -200% 0; }
}

/* Color classes from site theme */
.c-comment { color: var(--c-comment, #6a9955); }
.c-keyword { color: var(--c-keyword, #c586c0); }
.c-variable { color: var(--c-variable, #9cdcfe); }
.c-text { color: var(--c-text, #d4d4d4); }
.c-accent { color: var(--c-accent, #ff4d00); }
.c-tag { color: var(--c-tag, #569cd6); }

/* Accessibility */
@media (prefers-reduced-motion: reduce) {
    .stat-card,
    .stat-value,
    .stat-dot {
        animation: none !important;
        transition: none !important;
    }

    .stat-card {
        opacity: 1;
        transform: none;
    }
}
</style>

<script>
/**
 * Visitor Counter Animation
 * Fetches data from Cloudflare Analytics API and animates the counters
 */

class VisitorCounter {
    constructor() {
        this.counters = {
            projects: document.getElementById('projects-completed'),
            today: document.getElementById('visitors-today'),
            total: document.getElementById('total-visitors')
        };

        this.errorMessage = document.getElementById('error-message');
        this.init();
    }

    async init() {
        if (!this.counters.total) return;

        try {
            const data = await this.fetchVisitorStats();

            if (data && data.success) {
                this.animateCounter(this.counters.projects, data.data.projects_completed);
                this.animateCounter(this.counters.today, data.data.visitors_today);
                this.animateCounter(this.counters.total, data.data.total_visitors);
            } else {
                this.showError();
            }
        } catch (error) {
            console.error('Error loading visitor stats:', error);
            this.showError();
        }
    }

    async fetchVisitorStats() {
        try {
            const response = await fetch('/api/visitor-stats');
            if (!response.ok) {
                throw new Error(`HTTP error! status: ${response.status}`);
            }
            return await response.json();
        } catch (error) {
            console.error('API fetch error:', error);
            return null;
        }
    }

    animateCounter(element, target) {
        if (!element) return;

        const duration = 2000;
        const start = 0;
        const increment = target / (duration / 16);
        let current = start;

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

        element.setAttribute('data-target', target);
    }

    showError() {
        if (this.errorMessage) {
            this.errorMessage.classList.remove('hidden');
        }

        if (this.counters.projects) this.counters.projects.textContent = '22';
        if (this.counters.today) this.counters.today.textContent = '---';
        if (this.counters.total) this.counters.total.textContent = '---';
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
</script>
