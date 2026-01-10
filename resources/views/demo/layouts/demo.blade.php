<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Site Vitrine') | Demo</title>
    <meta name="description" content="@yield('description', 'Site vitrine de démonstration')">
    <meta name="robots" content="noindex, nofollow">

    <!-- Fonts -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800&family=Playfair+Display:wght@400;500;600;700&display=swap" rel="stylesheet">

    <!-- Vite Assets -->
    @vite(['resources/css/app.css', 'resources/js/app.js'])

    <style>
        :root {
            /* Theme colors - overridable per site */
            --demo-accent: {{ $accentColor ?? '#dc2626' }};
            --demo-accent-hover: {{ $accentHover ?? '#ef4444' }};
            --demo-bg: {{ $bgColor ?? '#0a0a0a' }};
            --demo-bg-card: {{ $bgCard ?? '#111111' }};
            --demo-bg-card-hover: {{ $bgCardHover ?? '#1a1a1a' }};
            --demo-text: {{ $textColor ?? '#ffffff' }};
            --demo-text-muted: {{ $textMuted ?? '#9ca3af' }};
            --demo-border: {{ $borderColor ?? '#1f1f1f' }};
        }

        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        html {
            scroll-behavior: smooth;
        }

        body {
            font-family: 'Inter', system-ui, sans-serif;
            background-color: var(--demo-bg);
            color: var(--demo-text);
            line-height: 1.6;
            overflow-x: hidden;
        }

        /* Typography */
        .font-display {
            font-family: 'Playfair Display', serif;
        }

        /* Demo Navigation */
        .demo-nav {
            position: fixed;
            top: 0;
            left: 0;
            right: 0;
            z-index: 1000;
            padding: 1rem 2rem;
            transition: all 0.3s ease;
        }

        .demo-nav.scrolled {
            background: rgba(10, 10, 10, 0.95);
            backdrop-filter: blur(20px);
            border-bottom: 1px solid var(--demo-border);
        }

        .demo-nav-inner {
            max-width: 1400px;
            margin: 0 auto;
            display: flex;
            justify-content: space-between;
            align-items: center;
        }

        .demo-logo {
            font-size: 1.5rem;
            font-weight: 700;
            color: var(--demo-text);
            text-decoration: none;
            display: flex;
            align-items: center;
            gap: 0.5rem;
            z-index: 1001;
        }

        .demo-logo-icon {
            width: 40px;
            height: 40px;
            background: var(--demo-accent);
            border-radius: 10px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-weight: 800;
            font-size: 1.2rem;
        }

        .demo-nav-links {
            display: flex;
            gap: 2rem;
            list-style: none;
        }

        .demo-nav-links a {
            color: var(--demo-text-muted);
            text-decoration: none;
            font-weight: 500;
            font-size: 0.95rem;
            transition: color 0.3s ease;
            position: relative;
        }

        .demo-nav-links a:hover {
            color: var(--demo-text);
        }

        .demo-nav-links a::after {
            content: '';
            position: absolute;
            bottom: -4px;
            left: 0;
            width: 0;
            height: 2px;
            background: var(--demo-accent);
            transition: width 0.3s ease;
        }

        .demo-nav-links a:hover::after {
            width: 100%;
        }

        .demo-nav-cta {
            background: var(--demo-accent);
            color: white;
            padding: 0.75rem 1.5rem;
            border-radius: 8px;
            text-decoration: none;
            font-weight: 600;
            transition: all 0.3s ease;
        }

        .demo-nav-cta:hover {
            background: var(--demo-accent-hover);
            transform: translateY(-2px);
            box-shadow: 0 10px 30px rgba(0, 0, 0, 0.3);
        }

        /* Mobile Menu */
        .demo-menu-toggle {
            display: none;
            flex-direction: column;
            gap: 5px;
            background: none;
            border: none;
            cursor: pointer;
            padding: 5px;
            z-index: 1001;
        }

        .demo-menu-toggle span {
            width: 25px;
            height: 2px;
            background: var(--demo-text);
            transition: all 0.3s ease;
        }

        .demo-menu-toggle.active span:nth-child(1) {
            transform: rotate(45deg) translate(5px, 5px);
        }

        .demo-menu-toggle.active span:nth-child(2) {
            opacity: 0;
        }

        .demo-menu-toggle.active span:nth-child(3) {
            transform: rotate(-45deg) translate(7px, -6px);
        }

        .demo-mobile-menu {
            display: none;
            position: fixed;
            top: 0;
            left: 0;
            right: 0;
            bottom: 0;
            background: rgba(10, 10, 10, 0.98);
            backdrop-filter: blur(20px);
            z-index: 999;
            padding: 100px 2rem;
            flex-direction: column;
            gap: 2rem;
            align-items: center;
            justify-content: center;
        }

        .demo-mobile-menu.active {
            display: flex;
        }

        .demo-mobile-menu a {
            color: var(--demo-text);
            text-decoration: none;
            font-size: 1.5rem;
            font-weight: 600;
            transition: all 0.3s ease;
            padding: 0.5rem;
        }

        .demo-mobile-menu a:hover {
            color: var(--demo-accent);
            transform: translateX(10px);
        }

        /* Buttons */
        .btn-primary {
            display: inline-flex;
            align-items: center;
            gap: 0.5rem;
            background: var(--demo-accent);
            color: white;
            padding: 1rem 2rem;
            border-radius: 10px;
            text-decoration: none;
            font-weight: 600;
            font-size: 1rem;
            border: none;
            cursor: pointer;
            transition: all 0.3s ease;
        }

        .btn-primary:hover {
            background: var(--demo-accent-hover);
            transform: translateY(-3px);
            box-shadow: 0 15px 40px rgba(0, 0, 0, 0.3);
        }

        .btn-secondary {
            display: inline-flex;
            align-items: center;
            gap: 0.5rem;
            background: transparent;
            color: var(--demo-text);
            padding: 1rem 2rem;
            border-radius: 10px;
            text-decoration: none;
            font-weight: 600;
            font-size: 1rem;
            border: 2px solid var(--demo-border);
            cursor: pointer;
            transition: all 0.3s ease;
        }

        .btn-secondary:hover {
            border-color: var(--demo-accent);
            color: var(--demo-accent);
            transform: translateY(-3px);
        }

        /* Cards */
        .demo-card {
            background: var(--demo-bg-card);
            border: 1px solid var(--demo-border);
            border-radius: 16px;
            padding: 2rem;
            transition: all 0.4s ease;
        }

        .demo-card:hover {
            transform: translateY(-8px);
            border-color: var(--demo-accent);
            box-shadow: 0 25px 50px rgba(0, 0, 0, 0.3);
        }

        /* Sections */
        .demo-section {
            padding: 100px 2rem;
        }

        .demo-section-title {
            font-size: clamp(2rem, 4vw, 3rem);
            font-weight: 700;
            margin-bottom: 1rem;
            text-align: center;
        }

        .demo-section-subtitle {
            color: var(--demo-text-muted);
            font-size: 1.1rem;
            text-align: center;
            max-width: 600px;
            margin: 0 auto 3rem;
        }

        /* Container */
        .demo-container {
            max-width: 1200px;
            margin: 0 auto;
            padding: 0 1rem;
        }

        /* Footer */
        .demo-footer {
            background: var(--demo-bg-card);
            border-top: 1px solid var(--demo-border);
            padding: 60px 2rem 30px;
        }

        .demo-footer-grid {
            display: grid;
            grid-template-columns: 2fr 1fr 1fr 1fr;
            gap: 3rem;
            max-width: 1200px;
            margin: 0 auto;
        }

        .demo-footer-brand h3 {
            font-size: 1.5rem;
            margin-bottom: 1rem;
        }

        .demo-footer-brand p {
            color: var(--demo-text-muted);
            line-height: 1.8;
        }

        .demo-footer-col h4 {
            font-size: 1rem;
            margin-bottom: 1.5rem;
            color: var(--demo-text);
        }

        .demo-footer-col ul {
            list-style: none;
        }

        .demo-footer-col li {
            margin-bottom: 0.75rem;
        }

        .demo-footer-col a {
            color: var(--demo-text-muted);
            text-decoration: none;
            transition: color 0.3s ease;
        }

        .demo-footer-col a:hover {
            color: var(--demo-accent);
        }

        .demo-footer-bottom {
            max-width: 1200px;
            margin: 3rem auto 0;
            padding-top: 2rem;
            border-top: 1px solid var(--demo-border);
            display: flex;
            justify-content: space-between;
            align-items: center;
            color: var(--demo-text-muted);
            font-size: 0.9rem;
        }

        .demo-footer-socials {
            display: flex;
            gap: 1rem;
        }

        .demo-footer-socials a {
            width: 40px;
            height: 40px;
            border-radius: 50%;
            background: var(--demo-bg);
            display: flex;
            align-items: center;
            justify-content: center;
            color: var(--demo-text-muted);
            transition: all 0.3s ease;
        }

        .demo-footer-socials a:hover {
            background: var(--demo-accent);
            color: white;
            transform: translateY(-3px);
        }

        /* Demo Badge */
        .demo-badge {
            position: fixed;
            bottom: 20px;
            right: 20px;
            background: linear-gradient(135deg, #1a1a1a 0%, #0a0a0a 100%);
            border: 1px solid #333;
            border-radius: 12px;
            padding: 12px 20px;
            display: flex;
            align-items: center;
            gap: 10px;
            z-index: 1000;
            box-shadow: 0 10px 40px rgba(0, 0, 0, 0.5);
            transition: all 0.3s ease;
            text-decoration: none;
        }

        .demo-badge:hover {
            transform: translateY(-3px);
            border-color: #ff4d00;
            box-shadow: 0 15px 50px rgba(255, 77, 0, 0.2);
        }

        .demo-badge-text {
            font-size: 0.8rem;
            color: #888;
        }

        .demo-badge-text strong {
            color: #fff;
            display: block;
            font-size: 0.9rem;
        }

        .demo-badge-icon {
            width: 35px;
            height: 35px;
            background: linear-gradient(135deg, #ff4d00 0%, #ff6a2a 100%);
            border-radius: 8px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-weight: 800;
            font-size: 0.9rem;
            color: white;
        }

        /* Responsive */
        @media (max-width: 1024px) {
            .demo-footer-grid {
                grid-template-columns: 1fr 1fr;
            }

            .demo-nav {
                padding: 1rem 1.5rem;
            }
        }

        @media (max-width: 768px) {
            .demo-nav {
                padding: 0.75rem 1rem;
            }

            .demo-nav-links,
            .demo-nav-cta {
                display: none;
            }

            .demo-menu-toggle {
                display: flex;
            }

            .demo-logo {
                font-size: 1.25rem;
            }

            .demo-logo-icon {
                width: 35px;
                height: 35px;
                font-size: 1rem;
            }

            .demo-footer-grid {
                grid-template-columns: 1fr;
                text-align: center;
            }

            .demo-footer-bottom {
                flex-direction: column;
                gap: 1rem;
                text-align: center;
            }

            .demo-section {
                padding: 60px 1rem;
            }

            .demo-badge {
                bottom: 10px;
                right: 10px;
                left: 10px;
                justify-content: center;
                padding: 10px 15px;
            }

            .demo-badge-text {
                font-size: 0.7rem;
            }

            .demo-badge-text strong {
                font-size: 0.8rem;
            }

            .btn-primary,
            .btn-secondary {
                padding: 0.875rem 1.5rem;
                font-size: 0.95rem;
            }
        }

        @media (max-width: 480px) {
            .demo-logo {
                font-size: 1.1rem;
            }

            .demo-logo-icon {
                width: 32px;
                height: 32px;
                font-size: 0.9rem;
            }

            .demo-mobile-menu a {
                font-size: 1.25rem;
            }

            .btn-primary,
            .btn-secondary {
                padding: 0.75rem 1.25rem;
                font-size: 0.9rem;
                width: 100%;
                justify-content: center;
            }
        }

        /* Animations */
        .fade-in {
            opacity: 0;
            transform: translateY(30px);
        }

        .fade-in.visible {
            opacity: 1;
            transform: translateY(0);
            transition: all 0.6s ease;
        }

        .stagger-item {
            opacity: 0;
            transform: translateY(40px);
        }

        .stagger-item.visible {
            opacity: 1;
            transform: translateY(0);
            transition: all 0.6s ease;
        }
    </style>

    @stack('styles')
</head>
<body class="{{ $theme ?? 'dark' }}-theme">
    <!-- Navigation -->
    <nav class="demo-nav" id="demoNav">
        <div class="demo-nav-inner">
            <a href="#" class="demo-logo">
                <span class="demo-logo-icon">@yield('logo-letter', 'A')</span>
                <span>@yield('brand-name', 'Demo')</span>
            </a>

            <ul class="demo-nav-links">
                <li><a href="#services">Services</a></li>
                <li><a href="#galerie">Galerie</a></li>
                <li><a href="#temoignages">Avis</a></li>
                <li><a href="#contact">Contact</a></li>
            </ul>

            <a href="#contact" class="demo-nav-cta">@yield('cta-text', 'Nous contacter')</a>

            <button class="demo-menu-toggle" id="menuToggle" aria-label="Menu">
                <span></span>
                <span></span>
                <span></span>
            </button>
        </div>
    </nav>

    <!-- Mobile Menu -->
    <div class="demo-mobile-menu" id="mobileMenu">
        <a href="#services" onclick="closeMobileMenu()">Services</a>
        <a href="#galerie" onclick="closeMobileMenu()">Galerie</a>
        <a href="#temoignages" onclick="closeMobileMenu()">Avis</a>
        <a href="#contact" onclick="closeMobileMenu()">Contact</a>
    </div>

    <!-- Main Content -->
    <main>
        @yield('content')
    </main>

    <!-- Footer -->
    <footer class="demo-footer">
        <div class="demo-footer-grid">
            <div class="demo-footer-brand">
                <h3>@yield('brand-name', 'Demo')</h3>
                <p>@yield('footer-description', 'Votre partenaire de confiance pour tous vos besoins.')</p>
            </div>

            <div class="demo-footer-col">
                <h4>Navigation</h4>
                <ul>
                    <li><a href="#">Accueil</a></li>
                    <li><a href="#services">Services</a></li>
                    <li><a href="#galerie">Galerie</a></li>
                    <li><a href="#contact">Contact</a></li>
                </ul>
            </div>

            <div class="demo-footer-col">
                <h4>Services</h4>
                <ul>
                    @yield('footer-services')
                </ul>
            </div>

            <div class="demo-footer-col">
                <h4>Contact</h4>
                <ul>
                    <li>@yield('contact-phone', '01 23 45 67 89')</li>
                    <li>@yield('contact-email', 'contact@demo.fr')</li>
                    <li>@yield('contact-address', 'Paris, France')</li>
                </ul>
            </div>
        </div>

        <div class="demo-footer-bottom">
            <p>&copy; {{ date('Y') }} @yield('brand-name', 'Demo'). Tous droits réservés.</p>
            <div class="demo-footer-socials">
                <a href="#" aria-label="Facebook">
                    <svg width="18" height="18" fill="currentColor" viewBox="0 0 24 24"><path d="M24 12.073c0-6.627-5.373-12-12-12s-12 5.373-12 12c0 5.99 4.388 10.954 10.125 11.854v-8.385H7.078v-3.47h3.047V9.43c0-3.007 1.792-4.669 4.533-4.669 1.312 0 2.686.235 2.686.235v2.953H15.83c-1.491 0-1.956.925-1.956 1.874v2.25h3.328l-.532 3.47h-2.796v8.385C19.612 23.027 24 18.062 24 12.073z"/></svg>
                </a>
                <a href="#" aria-label="Instagram">
                    <svg width="18" height="18" fill="currentColor" viewBox="0 0 24 24"><path d="M12 2.163c3.204 0 3.584.012 4.85.07 3.252.148 4.771 1.691 4.919 4.919.058 1.265.069 1.645.069 4.849 0 3.205-.012 3.584-.069 4.849-.149 3.225-1.664 4.771-4.919 4.919-1.266.058-1.644.07-4.85.07-3.204 0-3.584-.012-4.849-.07-3.26-.149-4.771-1.699-4.919-4.92-.058-1.265-.07-1.644-.07-4.849 0-3.204.013-3.583.07-4.849.149-3.227 1.664-4.771 4.919-4.919 1.266-.057 1.645-.069 4.849-.069zM12 0C8.741 0 8.333.014 7.053.072 2.695.272.273 2.69.073 7.052.014 8.333 0 8.741 0 12c0 3.259.014 3.668.072 4.948.2 4.358 2.618 6.78 6.98 6.98C8.333 23.986 8.741 24 12 24c3.259 0 3.668-.014 4.948-.072 4.354-.2 6.782-2.618 6.979-6.98.059-1.28.073-1.689.073-4.948 0-3.259-.014-3.667-.072-4.947-.196-4.354-2.617-6.78-6.979-6.98C15.668.014 15.259 0 12 0zm0 5.838a6.162 6.162 0 100 12.324 6.162 6.162 0 000-12.324zM12 16a4 4 0 110-8 4 4 0 010 8zm6.406-11.845a1.44 1.44 0 100 2.881 1.44 1.44 0 000-2.881z"/></svg>
                </a>
                <a href="#" aria-label="LinkedIn">
                    <svg width="18" height="18" fill="currentColor" viewBox="0 0 24 24"><path d="M20.447 20.452h-3.554v-5.569c0-1.328-.027-3.037-1.852-3.037-1.853 0-2.136 1.445-2.136 2.939v5.667H9.351V9h3.414v1.561h.046c.477-.9 1.637-1.85 3.37-1.85 3.601 0 4.267 2.37 4.267 5.455v6.286zM5.337 7.433a2.062 2.062 0 01-2.063-2.065 2.064 2.064 0 112.063 2.065zm1.782 13.019H3.555V9h3.564v11.452zM22.225 0H1.771C.792 0 0 .774 0 1.729v20.542C0 23.227.792 24 1.771 24h20.451C23.2 24 24 23.227 24 22.271V1.729C24 .774 23.2 0 22.222 0h.003z"/></svg>
                </a>
            </div>
        </div>
    </footer>

    <!-- Demo Badge -->
    <a href="{{ url('/') }}" class="demo-badge" target="_blank">
        <div class="demo-badge-icon">S</div>
        <div class="demo-badge-text">
            Site de démonstration
            <strong>Créé par Soufiane Simmou</strong>
        </div>
    </a>

    <script>
        // Nav scroll effect
        const nav = document.getElementById('demoNav');
        window.addEventListener('scroll', () => {
            if (window.scrollY > 50) {
                nav.classList.add('scrolled');
            } else {
                nav.classList.remove('scrolled');
            }
        });

        // Mobile menu
        const menuToggle = document.getElementById('menuToggle');
        const mobileMenu = document.getElementById('mobileMenu');

        menuToggle.addEventListener('click', () => {
            mobileMenu.classList.toggle('active');
            menuToggle.classList.toggle('active');
            document.body.style.overflow = mobileMenu.classList.contains('active') ? 'hidden' : '';
        });

        function closeMobileMenu() {
            mobileMenu.classList.remove('active');
            menuToggle.classList.remove('active');
            document.body.style.overflow = '';
        }

        // Smooth scroll
        document.querySelectorAll('a[href^="#"]').forEach(anchor => {
            anchor.addEventListener('click', function (e) {
                e.preventDefault();
                const target = document.querySelector(this.getAttribute('href'));
                if (target) {
                    target.scrollIntoView({ behavior: 'smooth', block: 'start' });
                }
            });
        });
    </script>

    @stack('scripts')
</body>
</html>
