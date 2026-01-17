<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>TechStartup - Solutions Innovantes (Animation V2)</title>
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: -apple-system, BlinkMacSystemFont, 'Segoe UI', Roboto, sans-serif;
            background: #0f172a;
            color: #f8fafc;
            line-height: 1.6;
        }

        /* Navigation */
        nav {
            position: fixed;
            top: 0;
            left: 0;
            right: 0;
            padding: 1.5rem 4rem;
            display: flex;
            justify-content: space-between;
            align-items: center;
            background: rgba(15, 23, 42, 0.9);
            backdrop-filter: blur(10px);
            z-index: 100;
        }

        .logo {
            font-size: 1.5rem;
            font-weight: 700;
            color: #3b82f6;
        }

        .nav-links {
            display: flex;
            gap: 2rem;
            list-style: none;
        }

        .nav-links a {
            color: #94a3b8;
            text-decoration: none;
            transition: color 0.3s;
        }

        .nav-links a:hover {
            color: #fff;
        }

        /* Hero Section */
        .hero {
            min-height: 100vh;
            display: flex;
            flex-direction: column;
            align-items: center;
            justify-content: center;
            text-align: center;
            padding: 6rem 2rem;
            background: radial-gradient(ellipse at top, #1e3a5f 0%, #0f172a 70%);
        }

        .hero-badge {
            display: inline-block;
            padding: 0.5rem 1rem;
            background: rgba(59, 130, 246, 0.2);
            border: 1px solid rgba(59, 130, 246, 0.3);
            border-radius: 50px;
            font-size: 0.875rem;
            color: #60a5fa;
            margin-bottom: 2rem;
        }

        .hero h1 {
            font-size: 4rem;
            font-weight: 800;
            line-height: 1.1;
            margin-bottom: 1.5rem;
            max-width: 800px;
        }

        .hero h1 span {
            background: linear-gradient(135deg, #3b82f6, #8b5cf6);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
        }

        .hero-description {
            font-size: 1.25rem;
            color: #94a3b8;
            max-width: 600px;
            margin-bottom: 3rem;
        }

        .hero-buttons {
            display: flex;
            gap: 1rem;
        }

        .btn-primary {
            padding: 1rem 2rem;
            background: linear-gradient(135deg, #3b82f6, #8b5cf6);
            color: #fff;
            border: none;
            border-radius: 8px;
            font-size: 1rem;
            font-weight: 600;
            cursor: pointer;
            transition: transform 0.3s, box-shadow 0.3s;
        }

        .btn-primary:hover {
            transform: translateY(-2px);
            box-shadow: 0 10px 30px rgba(59, 130, 246, 0.3);
        }

        .btn-secondary {
            padding: 1rem 2rem;
            background: transparent;
            color: #fff;
            border: 1px solid rgba(255, 255, 255, 0.2);
            border-radius: 8px;
            font-size: 1rem;
            font-weight: 600;
            cursor: pointer;
            transition: background 0.3s;
        }

        .btn-secondary:hover {
            background: rgba(255, 255, 255, 0.1);
        }

        /* Features Section */
        .features {
            padding: 8rem 4rem;
            background: #0f172a;
        }

        .section-header {
            text-align: center;
            margin-bottom: 4rem;
        }

        .section-header h2 {
            font-size: 2.5rem;
            margin-bottom: 1rem;
        }

        .section-header p {
            color: #94a3b8;
            max-width: 500px;
            margin: 0 auto;
        }

        .features-grid {
            display: grid;
            grid-template-columns: repeat(3, 1fr);
            gap: 2rem;
            max-width: 1200px;
            margin: 0 auto;
        }

        .feature-card {
            background: rgba(30, 41, 59, 0.5);
            border: 1px solid rgba(255, 255, 255, 0.1);
            border-radius: 16px;
            padding: 2rem;
            transition: transform 0.3s, border-color 0.3s;
        }

        .feature-card:hover {
            transform: translateY(-5px);
            border-color: rgba(59, 130, 246, 0.5);
        }

        .feature-icon {
            width: 48px;
            height: 48px;
            background: linear-gradient(135deg, #3b82f6, #8b5cf6);
            border-radius: 12px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 1.5rem;
            margin-bottom: 1.5rem;
        }

        .feature-card h3 {
            font-size: 1.25rem;
            margin-bottom: 0.75rem;
        }

        .feature-card p {
            color: #94a3b8;
            font-size: 0.95rem;
        }

        /* Stats Section */
        .stats {
            padding: 6rem 4rem;
            background: linear-gradient(135deg, #1e3a5f 0%, #0f172a 100%);
        }

        .stats-grid {
            display: grid;
            grid-template-columns: repeat(4, 1fr);
            gap: 2rem;
            max-width: 1000px;
            margin: 0 auto;
            text-align: center;
        }

        .stat-item h3 {
            font-size: 3rem;
            font-weight: 700;
            background: linear-gradient(135deg, #3b82f6, #8b5cf6);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
        }

        .stat-item p {
            color: #94a3b8;
            margin-top: 0.5rem;
        }

        /* CTA Section */
        .cta {
            padding: 8rem 4rem;
            text-align: center;
            background: #0f172a;
        }

        .cta-box {
            max-width: 800px;
            margin: 0 auto;
            padding: 4rem;
            background: linear-gradient(135deg, rgba(59, 130, 246, 0.2), rgba(139, 92, 246, 0.2));
            border: 1px solid rgba(59, 130, 246, 0.3);
            border-radius: 24px;
        }

        .cta-box h2 {
            font-size: 2.5rem;
            margin-bottom: 1rem;
        }

        .cta-box p {
            color: #94a3b8;
            margin-bottom: 2rem;
        }

        /* Footer */
        footer {
            padding: 4rem;
            background: rgba(15, 23, 42, 0.8);
            border-top: 1px solid rgba(255, 255, 255, 0.1);
        }

        .footer-content {
            max-width: 1200px;
            margin: 0 auto;
            display: flex;
            justify-content: space-between;
            align-items: center;
        }

        .footer-links {
            display: flex;
            gap: 2rem;
        }

        .footer-links a {
            color: #94a3b8;
            text-decoration: none;
        }

        .footer-links a:hover {
            color: #fff;
        }

        /* Responsive */
        @media (max-width: 768px) {
            nav {
                padding: 1rem 2rem;
            }

            .hero h1 {
                font-size: 2.5rem;
            }

            .features-grid {
                grid-template-columns: 1fr;
            }

            .stats-grid {
                grid-template-columns: repeat(2, 1fr);
            }
        }
    </style>
</head>
<body>
    <!-- Navigation -->
    <nav id="navbar">
        <div class="logo" id="logo">TechStartup</div>
        <ul class="nav-links">
            <li><a href="#features">Fonctionnalites</a></li>
            <li><a href="#stats">Resultats</a></li>
            <li><a href="#cta">Contact</a></li>
        </ul>
    </nav>

    <!-- Hero Section -->
    <section class="hero" id="hero">
        <span class="hero-badge" id="badge">Nouveau en 2025</span>
        <h1 id="hero-title">
            Transformez vos idees en <span>realite digitale</span>
        </h1>
        <p class="hero-description" id="hero-desc">
            Notre plateforme vous permet de creer, deployer et scaler vos applications en quelques clics. Simple, rapide, puissant.
        </p>
        <div class="hero-buttons" id="hero-buttons">
            <button class="btn-primary" id="btn-start">Commencer gratuitement</button>
            <button class="btn-secondary" id="btn-demo">Voir la demo</button>
        </div>
    </section>

    <!-- Features Section -->
    <section class="features" id="features">
        <div class="section-header">
            <h2 id="features-title">Tout ce dont vous avez besoin</h2>
            <p id="features-desc">Des outils puissants pour accelerer votre developpement</p>
        </div>

        <div class="features-grid">
            <div class="feature-card" id="feature-1">
                <div class="feature-icon">⚡</div>
                <h3>Ultra rapide</h3>
                <p>Deploiement en moins de 30 secondes grace a notre infrastructure optimisee.</p>
            </div>

            <div class="feature-card" id="feature-2">
                <div class="feature-icon">🔒</div>
                <h3>Securise</h3>
                <p>Chiffrement de bout en bout et conformite RGPD garantie.</p>
            </div>

            <div class="feature-card" id="feature-3">
                <div class="feature-icon">📊</div>
                <h3>Analytics</h3>
                <p>Tableaux de bord en temps reel pour suivre vos performances.</p>
            </div>

            <div class="feature-card" id="feature-4">
                <div class="feature-icon">🌍</div>
                <h3>Global</h3>
                <p>CDN mondial pour une latence minimale partout dans le monde.</p>
            </div>

            <div class="feature-card" id="feature-5">
                <div class="feature-icon">🔄</div>
                <h3>Integrations</h3>
                <p>Connectez vos outils preferes en quelques clics.</p>
            </div>

            <div class="feature-card" id="feature-6">
                <div class="feature-icon">💬</div>
                <h3>Support 24/7</h3>
                <p>Une equipe dediee pour vous accompagner a chaque etape.</p>
            </div>
        </div>
    </section>

    <!-- Stats Section -->
    <section class="stats" id="stats">
        <div class="stats-grid">
            <div class="stat-item" id="stat-1">
                <h3>10K+</h3>
                <p>Utilisateurs actifs</p>
            </div>
            <div class="stat-item" id="stat-2">
                <h3>99.9%</h3>
                <p>Disponibilite</p>
            </div>
            <div class="stat-item" id="stat-3">
                <h3>50M+</h3>
                <p>Requetes/jour</p>
            </div>
            <div class="stat-item" id="stat-4">
                <h3>150+</h3>
                <p>Pays</p>
            </div>
        </div>
    </section>

    <!-- CTA Section -->
    <section class="cta" id="cta">
        <div class="cta-box" id="cta-box">
            <h2 id="cta-title">Pret a commencer ?</h2>
            <p id="cta-desc">Rejoignez des milliers d'entreprises qui nous font confiance.</p>
            <button class="btn-primary" id="cta-button">Essai gratuit 14 jours</button>
        </div>
    </section>

    <!-- Footer -->
    <footer id="footer">
        <div class="footer-content">
            <div class="logo">TechStartup</div>
            <div class="footer-links">
                <a href="#">Mentions legales</a>
                <a href="#">Confidentialite</a>
                <a href="#">Contact</a>
            </div>
        </div>
    </footer>

    <!-- ==========================================
         ANIMATION ENGINE V2 - INTEGRATION
         ========================================== -->

    <script type="module">
        // Configuration des animations avec Animation Engine V2
        const animationConfig = {
            version: "2.0",
            animations: [
                // ============================================
                // 1. ANIMATIONS AU CHARGEMENT (Timeline)
                // ============================================

                // Hero Badge - Fade In + Slide Down
                {
                    id: "hero-badge-entrance",
                    name: "Hero Badge Entrance",
                    type: "timeline",
                    enabled: true,
                    priority: 100,
                    easing: "easeOutBack",
                    trigger: {
                        type: "timeline",
                        startTime: 200,      // Démarre après 200ms
                        duration: 800,       // Dure 800ms
                        autoPlay: true
                    },
                    targets: [{
                        type: "html",
                        selector: "#badge"
                    }],
                    keyframes: [
                        { progress: 0, values: { opacity: 0, positionY: -30 } },
                        { progress: 1, values: { opacity: 1, positionY: 0 } }
                    ]
                },

                // Hero Title - Fade In + Scale
                {
                    id: "hero-title-entrance",
                    name: "Hero Title Entrance",
                    type: "timeline",
                    enabled: true,
                    priority: 100,
                    easing: "easeOutCubic",
                    trigger: {
                        type: "timeline",
                        startTime: 400,
                        duration: 1000,
                        autoPlay: true
                    },
                    targets: [{
                        type: "html",
                        selector: "#hero-title"
                    }],
                    keyframes: [
                        { progress: 0, values: { opacity: 0, scale: 0.9 } },
                        { progress: 1, values: { opacity: 1, scale: 1 } }
                    ]
                },

                // Hero Description - Fade In + Slide Up
                {
                    id: "hero-desc-entrance",
                    name: "Hero Description Entrance",
                    type: "timeline",
                    enabled: true,
                    priority: 100,
                    easing: "easeOutCubic",
                    trigger: {
                        type: "timeline",
                        startTime: 600,
                        duration: 800,
                        autoPlay: true
                    },
                    targets: [{
                        type: "html",
                        selector: "#hero-desc"
                    }],
                    keyframes: [
                        { progress: 0, values: { opacity: 0, positionY: 20 } },
                        { progress: 1, values: { opacity: 1, positionY: 0 } }
                    ]
                },

                // Hero Buttons - Staggered Entrance
                {
                    id: "hero-buttons-entrance",
                    name: "Hero Buttons Entrance",
                    type: "timeline",
                    enabled: true,
                    priority: 100,
                    easing: "easeOutBack",
                    trigger: {
                        type: "timeline",
                        startTime: 1000,
                        duration: 600,
                        autoPlay: true
                    },
                    targets: [{
                        type: "html",
                        selector: "#hero-buttons"
                    }],
                    keyframes: [
                        { progress: 0, values: { opacity: 0, positionY: 20, scale: 0.9 } },
                        { progress: 1, values: { opacity: 1, positionY: 0, scale: 1 } }
                    ]
                },

                // ============================================
                // 2. ANIMATIONS AU SCROLL
                // ============================================

                // Navbar Background on Scroll
                {
                    id: "navbar-scroll",
                    name: "Navbar Background Scroll",
                    type: "scroll",
                    enabled: true,
                    priority: 50,
                    easing: "easeOut",
                    trigger: {
                        type: "scroll",
                        scrollRange: [0, 0.1]  // 0-10% du scroll
                    },
                    targets: [{
                        type: "html",
                        selector: "#navbar"
                    }],
                    keyframes: [
                        { progress: 0, values: { opacity: 0.9 } },
                        { progress: 1, values: { opacity: 1 } }
                    ]
                },

                // Features Title - Scroll In
                {
                    id: "features-title-scroll",
                    name: "Features Title Scroll In",
                    type: "scroll",
                    enabled: true,
                    priority: 50,
                    easing: "easeOutCubic",
                    trigger: {
                        type: "scroll",
                        scrollRange: [0.2, 0.35]
                    },
                    targets: [{
                        type: "html",
                        selector: "#features-title"
                    }],
                    keyframes: [
                        { progress: 0, values: { opacity: 0, positionY: 50 } },
                        { progress: 1, values: { opacity: 1, positionY: 0 } }
                    ]
                },

                // Feature Cards - Staggered Scroll In
                {
                    id: "feature-1-scroll",
                    name: "Feature Card 1",
                    type: "scroll",
                    enabled: true,
                    priority: 50,
                    easing: "easeOutBack",
                    trigger: {
                        type: "scroll",
                        scrollRange: [0.25, 0.4]
                    },
                    targets: [{
                        type: "html",
                        selector: "#feature-1"
                    }],
                    keyframes: [
                        { progress: 0, values: { opacity: 0, positionY: 60, scale: 0.9 } },
                        { progress: 1, values: { opacity: 1, positionY: 0, scale: 1 } }
                    ]
                },
                {
                    id: "feature-2-scroll",
                    name: "Feature Card 2",
                    type: "scroll",
                    enabled: true,
                    priority: 50,
                    easing: "easeOutBack",
                    trigger: {
                        type: "scroll",
                        scrollRange: [0.27, 0.42]
                    },
                    targets: [{
                        type: "html",
                        selector: "#feature-2"
                    }],
                    keyframes: [
                        { progress: 0, values: { opacity: 0, positionY: 60, scale: 0.9 } },
                        { progress: 1, values: { opacity: 1, positionY: 0, scale: 1 } }
                    ]
                },
                {
                    id: "feature-3-scroll",
                    name: "Feature Card 3",
                    type: "scroll",
                    enabled: true,
                    priority: 50,
                    easing: "easeOutBack",
                    trigger: {
                        type: "scroll",
                        scrollRange: [0.29, 0.44]
                    },
                    targets: [{
                        type: "html",
                        selector: "#feature-3"
                    }],
                    keyframes: [
                        { progress: 0, values: { opacity: 0, positionY: 60, scale: 0.9 } },
                        { progress: 1, values: { opacity: 1, positionY: 0, scale: 1 } }
                    ]
                },

                // Stats Counter Animation
                {
                    id: "stats-scroll",
                    name: "Stats Scroll In",
                    type: "scroll",
                    enabled: true,
                    priority: 50,
                    easing: "easeOutCubic",
                    trigger: {
                        type: "scroll",
                        scrollRange: [0.5, 0.65]
                    },
                    targets: [{
                        type: "html",
                        selector: ".stats-grid"
                    }],
                    keyframes: [
                        { progress: 0, values: { opacity: 0, positionY: 40 } },
                        { progress: 1, values: { opacity: 1, positionY: 0 } }
                    ]
                },

                // CTA Box Scroll In
                {
                    id: "cta-box-scroll",
                    name: "CTA Box Scroll In",
                    type: "scroll",
                    enabled: true,
                    priority: 50,
                    easing: "easeOutBack",
                    trigger: {
                        type: "scroll",
                        scrollRange: [0.7, 0.85]
                    },
                    targets: [{
                        type: "html",
                        selector: "#cta-box"
                    }],
                    keyframes: [
                        { progress: 0, values: { opacity: 0, scale: 0.95, positionY: 30 } },
                        { progress: 1, values: { opacity: 1, scale: 1, positionY: 0 } }
                    ]
                },

                // ============================================
                // 3. ANIMATIONS AU CLIC (Event-Based)
                // ============================================

                // Button Primary - Pulse on Click
                {
                    id: "btn-start-click",
                    name: "Start Button Click",
                    type: "event",
                    enabled: true,
                    priority: 100,
                    easing: "easeOutElastic",
                    trigger: {
                        type: "event",
                        eventType: "click",
                        selector: "#btn-start"
                    },
                    targets: [{
                        type: "html",
                        selector: "#btn-start"
                    }],
                    keyframes: [
                        { progress: 0, values: { scale: 1 } },
                        { progress: 0.5, values: { scale: 1.1 } },
                        { progress: 1, values: { scale: 1 } }
                    ]
                },

                // CTA Button Click
                {
                    id: "cta-button-click",
                    name: "CTA Button Click",
                    type: "event",
                    enabled: true,
                    priority: 100,
                    easing: "easeOutBounce",
                    trigger: {
                        type: "event",
                        eventType: "click",
                        selector: "#cta-button"
                    },
                    targets: [{
                        type: "html",
                        selector: "#cta-button"
                    }],
                    keyframes: [
                        { progress: 0, values: { scale: 1 } },
                        { progress: 0.5, values: { scale: 0.95 } },
                        { progress: 1, values: { scale: 1 } }
                    ]
                },

                // ============================================
                // 4. ANIMATIONS AU HOVER (Event-Based)
                // ============================================

                // Feature Cards Hover Effect
                {
                    id: "feature-card-hover",
                    name: "Feature Card Hover",
                    type: "event",
                    enabled: true,
                    priority: 80,
                    easing: "easeOutCubic",
                    trigger: {
                        type: "event",
                        eventType: "hover",
                        selector: ".feature-card"
                    },
                    targets: [{
                        type: "html",
                        selector: ".feature-card"
                    }],
                    keyframes: [
                        { progress: 0, values: { scale: 1 } },
                        { progress: 1, values: { scale: 1.05 } }
                    ]
                },

                // Logo Hover - Pulse
                {
                    id: "logo-hover",
                    name: "Logo Hover Pulse",
                    type: "event",
                    enabled: true,
                    priority: 80,
                    easing: "easeInOutSine",
                    trigger: {
                        type: "event",
                        eventType: "hover",
                        selector: "#logo"
                    },
                    targets: [{
                        type: "html",
                        selector: "#logo"
                    }],
                    keyframes: [
                        { progress: 0, values: { scale: 1 } },
                        { progress: 0.5, values: { scale: 1.1 } },
                        { progress: 1, values: { scale: 1 } }
                    ]
                }
            ],

            globalSettings: {
                defaultEasing: "easeInOut",
                defaultDuration: 1000
            }
        };

        // ============================================
        // MINI ANIMATION ENGINE (Standalone)
        // ============================================

        class SimpleAnimationEngine {
            constructor(config) {
                this.config = config;
                this.animations = config.animations;
                this.activeAnimations = new Map();
                this.rafId = null;
                this.scrollProgress = 0;
            }

            init() {
                console.log('[AnimationEngine] Initializing with', this.animations.length, 'animations');

                // Setup scroll listener
                window.addEventListener('scroll', () => this.onScroll());

                // Setup event-based animations
                this.setupEventAnimations();

                // Start timeline animations
                this.startTimelineAnimations();

                // Start animation loop
                this.start();

                console.log('[AnimationEngine] Ready ✓');
            }

            onScroll() {
                const scrollY = window.scrollY;
                const maxScroll = document.documentElement.scrollHeight - window.innerHeight;
                this.scrollProgress = maxScroll > 0 ? scrollY / maxScroll : 0;
            }

            setupEventAnimations() {
                this.animations
                    .filter(anim => anim.type === 'event')
                    .forEach(anim => {
                        const elements = document.querySelectorAll(anim.trigger.selector);

                        elements.forEach(el => {
                            if (anim.trigger.eventType === 'click') {
                                el.addEventListener('click', () => this.playAnimation(anim));
                            } else if (anim.trigger.eventType === 'hover') {
                                el.addEventListener('mouseenter', () => this.playAnimation(anim));
                            }
                        });
                    });
            }

            startTimelineAnimations() {
                this.animations
                    .filter(anim => anim.type === 'timeline' && anim.trigger.autoPlay)
                    .forEach(anim => {
                        setTimeout(() => {
                            this.playAnimation(anim);
                        }, anim.trigger.startTime);
                    });
            }

            playAnimation(anim) {
                const startTime = Date.now();
                const duration = anim.trigger.duration || 1000;

                const animate = () => {
                    const elapsed = Date.now() - startTime;
                    const progress = Math.min(elapsed / duration, 1);
                    const easedProgress = this.easing(progress, anim.easing);

                    this.applyKeyframes(anim, easedProgress);

                    if (progress < 1) {
                        requestAnimationFrame(animate);
                    }
                };

                animate();
            }

            applyKeyframes(anim, progress) {
                const keyframes = anim.keyframes;
                if (keyframes.length < 2) return;

                // Find keyframes to interpolate between
                let startKf = keyframes[0];
                let endKf = keyframes[keyframes.length - 1];

                for (let i = 0; i < keyframes.length - 1; i++) {
                    if (progress >= keyframes[i].progress && progress <= keyframes[i + 1].progress) {
                        startKf = keyframes[i];
                        endKf = keyframes[i + 1];
                        break;
                    }
                }

                // Local progress between keyframes
                const kfRange = endKf.progress - startKf.progress;
                const localProgress = kfRange > 0 ? (progress - startKf.progress) / kfRange : 0;

                // Apply to targets
                anim.targets.forEach(target => {
                    const elements = document.querySelectorAll(target.selector);

                    elements.forEach(el => {
                        this.applyValues(el, startKf.values, endKf.values, localProgress);
                    });
                });
            }

            applyValues(element, startVals, endVals, progress) {
                Object.keys(endVals).forEach(prop => {
                    const start = startVals[prop] !== undefined ? startVals[prop] : this.getDefaultValue(prop);
                    const end = endVals[prop];
                    const value = this.interpolate(start, end, progress);

                    this.applyStyle(element, prop, value);
                });
            }

            applyStyle(element, property, value) {
                switch(property) {
                    case 'opacity':
                        element.style.opacity = value;
                        break;
                    case 'scale':
                        element.style.transform = `scale(${value})`;
                        break;
                    case 'positionX':
                        element.style.transform = `translateX(${value}px)`;
                        break;
                    case 'positionY':
                        element.style.transform = `translateY(${value}px)`;
                        break;
                    case 'rotation':
                        element.style.transform = `rotate(${value}deg)`;
                        break;
                }
            }

            interpolate(start, end, progress) {
                return start + (end - start) * progress;
            }

            getDefaultValue(prop) {
                const defaults = {
                    opacity: 1,
                    scale: 1,
                    positionX: 0,
                    positionY: 0,
                    rotation: 0
                };
                return defaults[prop] || 0;
            }

            easing(t, type = 'linear') {
                const easings = {
                    linear: t => t,
                    easeOut: t => 1 - Math.pow(1 - t, 3),
                    easeOutCubic: t => 1 - Math.pow(1 - t, 3),
                    easeOutBack: t => {
                        const c1 = 1.70158;
                        const c3 = c1 + 1;
                        return 1 + c3 * Math.pow(t - 1, 3) + c1 * Math.pow(t - 1, 2);
                    },
                    easeOutBounce: t => {
                        const n1 = 7.5625;
                        const d1 = 2.75;
                        if (t < 1 / d1) {
                            return n1 * t * t;
                        } else if (t < 2 / d1) {
                            return n1 * (t -= 1.5 / d1) * t + 0.75;
                        } else if (t < 2.5 / d1) {
                            return n1 * (t -= 2.25 / d1) * t + 0.9375;
                        } else {
                            return n1 * (t -= 2.625 / d1) * t + 0.984375;
                        }
                    },
                    easeOutElastic: t => {
                        const c4 = (2 * Math.PI) / 3;
                        return t === 0 ? 0 : t === 1 ? 1 : Math.pow(2, -10 * t) * Math.sin((t * 10 - 0.75) * c4) + 1;
                    },
                    easeInOutSine: t => -(Math.cos(Math.PI * t) - 1) / 2
                };

                return (easings[type] || easings.linear)(t);
            }

            start() {
                const update = () => {
                    // Update scroll-based animations
                    this.animations
                        .filter(anim => anim.type === 'scroll' && anim.enabled)
                        .forEach(anim => {
                            const [start, end] = anim.trigger.scrollRange;

                            if (this.scrollProgress >= start && this.scrollProgress <= end) {
                                const localProgress = (this.scrollProgress - start) / (end - start);
                                const easedProgress = this.easing(localProgress, anim.easing);
                                this.applyKeyframes(anim, easedProgress);
                            }
                        });

                    this.rafId = requestAnimationFrame(update);
                };

                update();
            }

            stop() {
                if (this.rafId) {
                    cancelAnimationFrame(this.rafId);
                }
            }
        }

        // ============================================
        // INITIALISATION
        // ============================================

        // Attendre que le DOM soit chargé
        if (document.readyState === 'loading') {
            document.addEventListener('DOMContentLoaded', () => {
                const engine = new SimpleAnimationEngine(animationConfig);
                engine.init();
            });
        } else {
            const engine = new SimpleAnimationEngine(animationConfig);
            engine.init();
        }
    </script>
</body>
</html>
