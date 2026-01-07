<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Flyer - Soufiane Simmou</title>

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=JetBrains+Mono:wght@400;500;600;700&display=swap" rel="stylesheet">

    <!-- Animation Libraries -->
    <script src="https://cdnjs.cloudflare.com/ajax/libs/gsap/3.12.5/gsap.min.js"></script>
    <script src="https://unpkg.com/split-type"></script>
    <script src="https://cdn.jsdelivr.net/npm/tsparticles-slim@2.12.0/tsparticles.slim.bundle.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/@mojs/core@1.5.1/dist/mo.umd.min.js"></script>

    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
            font-family: 'JetBrains Mono', monospace;
        }

        @page { size: A5; margin: 0; }

        @media print {
            html, body { -webkit-print-color-adjust: exact !important; print-color-adjust: exact !important; }
            .no-print { display: none !important; }
            .flyer { margin: 0 !important; box-shadow: none !important; }
            #tsparticles, .matrix-overlay, .intro-overlay, .burst-container { display: none !important; }
        }

        :root {
            --bg: #0d0d0f;
            --card: #161618;
            --card-border: #252528;
            --accent: #ff5500;
            --accent-light: #ff6a1a;
            --accent-glow: rgba(255, 85, 0, 0.25);
            --text: #ffffff;
            --text-secondary: #c0c0c0;
            --text-muted: #808080;
        }

        body {
            background: #000;
            color: var(--text);
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 20px;
            overflow: hidden;
        }

        .print-controls {
            position: fixed;
            top: 20px;
            right: 20px;
            display: flex;
            gap: 10px;
            z-index: 1000;
        }

        .print-btn {
            padding: 12px 24px;
            font-size: 14px;
            font-weight: 600;
            color: #fff;
            background: var(--accent);
            border: none;
            border-radius: 8px;
            cursor: pointer;
            text-decoration: none;
            transition: all 0.3s ease;
        }

        .print-btn:hover {
            transform: translateY(-2px);
            box-shadow: 0 8px 25px var(--accent-glow);
        }

        .back-btn {
            background: var(--card);
            border: 1px solid var(--card-border);
        }

        /* ==================== PARTICLES BACKGROUND ==================== */
        #tsparticles {
            position: fixed;
            inset: 0;
            z-index: 1;
        }

        /* ==================== MATRIX OVERLAY ==================== */
        .matrix-overlay {
            position: fixed;
            inset: 0;
            z-index: 2;
            pointer-events: none;
            background: radial-gradient(ellipse at center, transparent 0%, rgba(0,0,0,0.7) 100%);
        }

        /* ==================== INTRO OVERLAY ==================== */
        .intro-overlay {
            position: fixed;
            inset: 0;
            background: #000;
            z-index: 500;
            display: flex;
            flex-direction: column;
            align-items: center;
            justify-content: center;
            gap: 20px;
        }

        .terminal-container {
            text-align: left;
            padding: 20px;
            max-width: 400px;
        }

        .terminal-line {
            font-size: 14px;
            color: var(--accent);
            opacity: 0;
            margin-bottom: 8px;
            white-space: nowrap;
        }

        .terminal-line.success { color: #4ade80; }
        .terminal-line.warning { color: #facc15; }
        .terminal-line.info { color: #60a5fa; }

        .cursor-blink {
            display: inline-block;
            width: 10px;
            height: 18px;
            background: var(--accent);
            animation: blink 0.6s infinite;
            vertical-align: middle;
            margin-left: 4px;
        }

        @keyframes blink {
            0%, 50% { opacity: 1; }
            51%, 100% { opacity: 0; }
        }

        .loading-bar {
            width: 300px;
            height: 4px;
            background: rgba(255,85,0,0.2);
            border-radius: 2px;
            overflow: hidden;
            margin-top: 20px;
        }

        .loading-progress {
            height: 100%;
            background: linear-gradient(90deg, var(--accent), var(--accent-light));
            width: 0%;
            box-shadow: 0 0 20px var(--accent);
        }

        /* ==================== BURST CONTAINER ==================== */
        .burst-container {
            position: fixed;
            inset: 0;
            z-index: 400;
            pointer-events: none;
        }

        /* ==================== FLYER ==================== */
        .flyer {
            width: 148mm;
            height: 210mm;
            max-height: 210mm;
            background: var(--bg);
            position: relative;
            overflow: hidden;
            box-shadow: 0 25px 80px rgba(0,0,0,0.8), 0 0 100px rgba(255,85,0,0.1);
            z-index: 100;
            opacity: 0;
            transform: scale(0.8);
        }

        /* ==================== CODE BACKGROUND ==================== */
        .code-bg {
            position: absolute;
            inset: 0;
            pointer-events: none;
            z-index: 0;
            overflow: hidden;
        }

        .code-bg::before {
            content: '';
            position: absolute;
            top: -20%;
            right: -20%;
            width: 70%;
            height: 70%;
            background: radial-gradient(circle, rgba(255,85,0,0.15) 0%, transparent 60%);
            filter: blur(40px);
            opacity: 0;
        }

        .code-symbol {
            position: absolute;
            font-family: 'JetBrains Mono', monospace;
            font-weight: 700;
            opacity: 0;
            user-select: none;
            filter: blur(0);
        }

        .code-symbol.orange { color: #ff5500; text-shadow: 0 0 30px rgba(255,85,0,0.8); }
        .code-symbol.blue { color: #569cd6; text-shadow: 0 0 30px rgba(86,156,214,0.8); }
        .code-symbol.green { color: #4ec9b0; text-shadow: 0 0 30px rgba(78,201,176,0.8); }
        .code-symbol.yellow { color: #dcdcaa; text-shadow: 0 0 30px rgba(220,220,170,0.8); }
        .code-symbol.purple { color: #c586c0; text-shadow: 0 0 30px rgba(197,134,192,0.8); }

        /* ==================== FLOATING CODE ELEMENTS ==================== */
        .floating-code {
            position: absolute;
            font-size: 10px;
            opacity: 0;
            color: var(--accent);
            text-shadow: 0 0 10px var(--accent);
            white-space: nowrap;
        }

        /* ==================== CONTENT ==================== */
        .flyer-content {
            position: relative;
            z-index: 5;
            padding: 20px 24px;
            height: 210mm;
            display: flex;
            flex-direction: column;
            perspective: 1000px;
        }

        /* Header */
        .header {
            text-align: center;
            margin-bottom: 14px;
            opacity: 0;
        }

        .logo {
            font-size: 22px;
            font-weight: 700;
            letter-spacing: -1px;
        }

        .logo .white { color: #fff; }
        .logo .accent { color: var(--accent); }
        .logo .muted { color: var(--text-muted); }

        .logo-char {
            display: inline-block;
            opacity: 0;
        }

        /* ==================== HERO ==================== */
        .hero {
            text-align: center;
            margin-bottom: 18px;
            opacity: 0;
        }

        .hero-pretitle {
            font-size: 10px;
            color: var(--accent);
            text-transform: uppercase;
            letter-spacing: 3px;
            margin-bottom: 10px;
        }

        .hero-title {
            font-size: 28px;
            font-weight: 700;
            line-height: 1.2;
            margin-bottom: 12px;
        }

        .hero-title .highlight {
            color: var(--accent);
        }

        .hero-title .word {
            display: inline-block;
            transform-style: preserve-3d;
        }

        .hero-title .char {
            display: inline-block;
        }

        .hero-subtitle {
            font-size: 12px;
            color: var(--text-secondary);
            line-height: 1.5;
            max-width: 90%;
            margin: 0 auto;
        }

        /* ==================== SERVICES ==================== */
        .services-section {
            margin-bottom: 16px;
            opacity: 0;
        }

        .section-title {
            font-size: 9px;
            color: var(--text-muted);
            text-transform: uppercase;
            letter-spacing: 2px;
            margin-bottom: 10px;
            text-align: center;
        }

        .services-grid {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 8px;
        }

        .service-card {
            background: var(--card);
            border: 1px solid var(--card-border);
            border-radius: 8px;
            padding: 12px;
            text-align: center;
            transform-style: preserve-3d;
            opacity: 0;
            position: relative;
            overflow: hidden;
        }

        .service-card::before {
            content: '';
            position: absolute;
            inset: -2px;
            background: linear-gradient(45deg, transparent, var(--accent), transparent);
            opacity: 0;
            z-index: -1;
        }

        .service-card.primary {
            background: rgba(255,85,0,0.04);
            border-color: rgba(255,85,0,0.25);
        }

        .service-name {
            font-size: 12px;
            font-weight: 700;
            color: var(--text);
            margin-bottom: 4px;
        }

        .service-desc {
            font-size: 9px;
            color: var(--text-muted);
            line-height: 1.3;
            margin-bottom: 6px;
        }

        .service-price {
            font-size: 11px;
            font-weight: 600;
            color: var(--accent);
        }

        /* ==================== STATS ==================== */
        .stats-section {
            display: flex;
            flex-wrap: wrap;
            justify-content: space-around;
            padding: 14px 0;
            border-top: 1px solid var(--card-border);
            border-bottom: 1px solid var(--card-border);
            margin-bottom: 16px;
            background: rgba(255,85,0,0.02);
            opacity: 0;
        }

        .stat-item {
            text-align: center;
            opacity: 0;
        }

        .stat-number {
            font-size: 24px;
            font-weight: 700;
            color: var(--accent);
            line-height: 1;
        }

        .stat-label {
            font-size: 8px;
            color: var(--text-muted);
            text-transform: uppercase;
            letter-spacing: 0.5px;
            margin-top: 4px;
        }

        /* ==================== CONTACT ==================== */
        .contact-section {
            margin-top: auto;
            text-align: center;
            opacity: 0;
        }

        .contact-title {
            font-size: 13px;
            font-weight: 700;
            margin-bottom: 12px;
        }

        .contact-info {
            display: flex;
            justify-content: center;
            gap: 20px;
            margin-bottom: 12px;
        }

        .contact-item {
            text-align: center;
            opacity: 0;
        }

        .contact-label {
            font-size: 8px;
            color: var(--text-muted);
            text-transform: uppercase;
            letter-spacing: 1px;
            margin-bottom: 2px;
        }

        .contact-value {
            font-size: 11px;
            color: var(--text);
            font-weight: 500;
        }

        .cta-button {
            display: inline-block;
            background: var(--accent);
            color: #fff;
            padding: 12px 28px;
            border-radius: 8px;
            font-size: 12px;
            font-weight: 700;
            text-decoration: none;
            box-shadow: 0 2px 8px var(--accent-glow);
            position: relative;
            overflow: hidden;
            opacity: 0;
            transform: scale(0.5);
        }

        .cta-button::before {
            content: '';
            position: absolute;
            top: 0;
            left: -100%;
            width: 100%;
            height: 100%;
            background: linear-gradient(90deg, transparent, rgba(255,255,255,0.4), transparent);
        }

        .cta-button.animate-shine::before {
            animation: shine 2s ease-in-out infinite;
        }

        @keyframes shine {
            0% { left: -100%; }
            100% { left: 100%; }
        }

        .website {
            margin-top: 10px;
            font-size: 10px;
            color: var(--text-muted);
            opacity: 0;
        }

        .website span {
            color: var(--accent);
        }

        /* Bottom accent */
        .flyer::after {
            content: '';
            position: absolute;
            bottom: 0;
            left: 0;
            right: 0;
            height: 4px;
            background: var(--accent);
            z-index: 10;
            transform: scaleX(0);
            transform-origin: left;
            box-shadow: 0 0 20px var(--accent);
        }

        /* ==================== GLITCH EFFECT ==================== */
        .glitch {
            position: relative;
        }

        .glitch::before,
        .glitch::after {
            content: attr(data-text);
            position: absolute;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            opacity: 0;
        }

        .glitch::before {
            color: #ff0000;
            z-index: -1;
        }

        .glitch::after {
            color: #00ffff;
            z-index: -2;
        }

        .glitch.active::before {
            animation: glitch-1 0.3s infinite;
            opacity: 0.8;
        }

        .glitch.active::after {
            animation: glitch-2 0.3s infinite;
            opacity: 0.8;
        }

        @keyframes glitch-1 {
            0%, 100% { transform: translate(0); }
            20% { transform: translate(-3px, 3px); }
            40% { transform: translate(-3px, -3px); }
            60% { transform: translate(3px, 3px); }
            80% { transform: translate(3px, -3px); }
        }

        @keyframes glitch-2 {
            0%, 100% { transform: translate(0); }
            20% { transform: translate(3px, -3px); }
            40% { transform: translate(3px, 3px); }
            60% { transform: translate(-3px, -3px); }
            80% { transform: translate(-3px, 3px); }
        }

        /* ==================== SCAN LINE ==================== */
        .scan-line {
            position: absolute;
            top: 0;
            left: 0;
            right: 0;
            height: 4px;
            background: linear-gradient(180deg, transparent, var(--accent), transparent);
            opacity: 0;
            z-index: 50;
            pointer-events: none;
        }

        /* ==================== REPLAY BUTTON ==================== */
        .replay-btn {
            position: fixed;
            bottom: 20px;
            right: 20px;
            width: 50px;
            height: 50px;
            background: rgba(255,85,0,0.2);
            border: 2px solid var(--accent);
            border-radius: 50%;
            cursor: pointer;
            display: flex;
            align-items: center;
            justify-content: center;
            opacity: 0;
            transition: all 0.3s ease;
            z-index: 1000;
        }

        .replay-btn:hover {
            background: rgba(255,85,0,0.4);
            transform: scale(1.1);
            box-shadow: 0 0 30px var(--accent);
        }

        .replay-btn svg {
            width: 24px;
            height: 24px;
            fill: var(--accent);
        }

        .replay-btn.visible {
            opacity: 1;
        }

        /* ==================== SKIP BUTTON ==================== */
        .skip-btn {
            position: fixed;
            bottom: 20px;
            left: 20px;
            padding: 10px 20px;
            background: rgba(255,255,255,0.1);
            border: 1px solid rgba(255,255,255,0.3);
            border-radius: 6px;
            color: #fff;
            font-size: 12px;
            cursor: pointer;
            z-index: 1000;
            transition: all 0.3s ease;
        }

        .skip-btn:hover {
            background: rgba(255,255,255,0.2);
        }

        .skip-btn.hidden {
            opacity: 0;
            pointer-events: none;
        }

        @media screen and (max-width: 600px) {
            .flyer { width: 100%; min-height: auto; }
            .print-controls { top: 10px; right: 10px; flex-direction: column; }
        }
    </style>
</head>
<body>
    <div class="print-controls no-print">
        <a href="{{ route('home') }}" class="print-btn back-btn">&larr; Retour</a>
        <button class="print-btn" onclick="downloadPDF()">Telecharger PDF</button>
    </div>

    <!-- Skip Animation Button -->
    <button class="skip-btn no-print" onclick="skipToEnd()">Passer l'animation</button>

    <!-- Particles Background -->
    <div id="tsparticles"></div>

    <!-- Matrix Overlay -->
    <div class="matrix-overlay"></div>

    <!-- Intro Overlay -->
    <div class="intro-overlay">
        <div class="terminal-container">
            <div class="terminal-line" data-text="> Initializing development environment..."></div>
            <div class="terminal-line info" data-text="> Loading dependencies..."></div>
            <div class="terminal-line" data-text="> Compiling assets..."></div>
            <div class="terminal-line warning" data-text="> Optimizing performance..."></div>
            <div class="terminal-line success" data-text="> Build successful!"></div>
            <div class="terminal-line" data-text="> Launching portfolio...<span class='cursor-blink'></span>"></div>
        </div>
        <div class="loading-bar">
            <div class="loading-progress"></div>
        </div>
    </div>

    <!-- Burst Effects Container -->
    <div class="burst-container"></div>

    <!-- Replay Button -->
    <button class="replay-btn no-print" onclick="replayAnimation()" title="Rejouer l'animation">
        <svg viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg">
            <path d="M12 5V1L7 6l5 5V7c3.31 0 6 2.69 6 6s-2.69 6-6 6-6-2.69-6-6H4c0 4.42 3.58 8 8 8s8-3.58 8-8-3.58-8-8-8z"/>
        </svg>
    </button>

    <script src="https://cdnjs.cloudflare.com/ajax/libs/html2pdf.js/0.10.1/html2pdf.bundle.min.js"></script>
    <script>
        function downloadPDF() {
            const element = document.querySelector('.flyer');
            const opt = {
                margin: 0,
                filename: 'Soufiane_Simmou_Developpeur_Web.pdf',
                image: { type: 'jpeg', quality: 1 },
                html2canvas: {
                    scale: 2,
                    useCORS: true,
                    backgroundColor: '#0d0d0f'
                },
                jsPDF: { unit: 'mm', format: 'a5', orientation: 'portrait' }
            };
            html2pdf().set(opt).from(element).save();
        }
    </script>

    <div class="flyer">
        <!-- Scan Line -->
        <div class="scan-line"></div>

        <!-- Code Background -->
        <div class="code-bg">
            <span class="code-symbol orange" style="top: 5%; left: 5%; font-size: 60px;">{</span>
            <span class="code-symbol blue" style="top: 3%; right: 8%; font-size: 50px;">}</span>
            <span class="code-symbol green" style="top: 15%; left: 85%; font-size: 40px;">=></span>
            <span class="code-symbol yellow" style="bottom: 12%; left: 5%; font-size: 45px;">&lt;/&gt;</span>
            <span class="code-symbol purple" style="bottom: 8%; right: 5%; font-size: 55px;">[]</span>
            <span class="code-symbol orange" style="top: 50%; left: 2%; font-size: 35px;">;</span>
            <span class="code-symbol blue" style="top: 40%; right: 3%; font-size: 38px;">()</span>
            <span class="code-symbol green" style="bottom: 35%; left: 90%; font-size: 32px;">++</span>

            <!-- Floating code snippets -->
            <span class="floating-code" style="top: 20%; left: 3%;">const</span>
            <span class="floating-code" style="top: 30%; right: 5%;">async</span>
            <span class="floating-code" style="top: 60%; left: 5%;">await</span>
            <span class="floating-code" style="top: 70%; right: 8%;">import</span>
            <span class="floating-code" style="bottom: 25%; left: 8%;">export</span>
            <span class="floating-code" style="bottom: 40%; right: 3%;">return</span>
        </div>

        <div class="flyer-content">
            <!-- Header -->
            <header class="header">
                <div class="logo glitch" data-text="soufiane.dev">
                    <span class="white">simova</span><span class="accent">.</span><span class="muted">dev</span>
                </div>
            </header>

            <!-- Hero -->
            <section class="hero">
                <p class="hero-pretitle">Developpeur Web Freelance</p>
                <h1 class="hero-title">
                    Votre site doit <span class="highlight">vendre</span>.<br>
                    Je m'en <span class="highlight">charge</span>.
                </h1>
                <p class="hero-subtitle">
                    Transformez vos visiteurs en clients avec un site qui convertit.
                </p>
            </section>

            <!-- Services -->
            <section class="services-section">
                <p class="section-title">Mes services</p>
                <div class="services-grid">
                    <div class="service-card primary">
                        <div class="service-name">Site Vitrine</div>
                        <div class="service-desc">Design moderne et optimise pour convertir</div>
                        <div class="service-price">A partir de 400&#x20AC;</div>
                    </div>
                    <div class="service-card primary">
                        <div class="service-name">Boutique en ligne</div>
                        <div class="service-desc">Paiement securise et gestion complete</div>
                        <div class="service-price">A partir de 2000&#x20AC;</div>
                    </div>
                    <div class="service-card">
                        <div class="service-name">Application Web</div>
                        <div class="service-desc">Solutions sur mesure pour votre activite</div>
                        <div class="service-price">Sur devis</div>
                    </div>
                    <div class="service-card">
                        <div class="service-name">Maintenance</div>
                        <div class="service-desc">Securite, backups et mises a jour</div>
                        <div class="service-price">19&#x20AC; / 49&#x20AC; /mois</div>
                    </div>
                </div>
            </section>

            <!-- Stats -->
            <section class="stats-section">
                <p class="section-title" style="width: 100%; margin-bottom: 10px;">Pourquoi me choisir ?</p>
                <div class="stat-item">
                    <div class="stat-number">15+</div>
                    <div class="stat-label">Projets livres</div>
                </div>
                <div class="stat-item">
                    <div class="stat-number">100%</div>
                    <div class="stat-label">Dans les delais</div>
                </div>
                <div class="stat-item">
                    <div class="stat-number">24h</div>
                    <div class="stat-label">Reponse garantie</div>
                </div>
            </section>

            <!-- Contact -->
            <section class="contact-section">
                <h2 class="contact-title">Discutons de votre projet</h2>
                <div class="contact-info">
                    <div class="contact-item">
                        <div class="contact-label">Telephone</div>
                        <div class="contact-value">07 XXXXXXX</div>
                    </div>
                    <div class="contact-item">
                        <div class="contact-label">Email</div>
                        <div class="contact-value">simova.dev@gmail.com</div>
                    </div>
                </div>
                <div class="cta-button">DISPONIBLE POUR VOTRE PROJET</div>
                <p class="website">Portfolio : <span>simova.dev</span></p>
            </section>
        </div>
    </div>

    <!-- Main Animation Script -->
    <script>
        // ==================== CINEMATIC FLYER ANIMATION ====================
        // Duration: 20 seconds - "Code Materialization" concept
        // Using: GSAP, tsParticles, mo.js, SplitType

        let mainTimeline = null;
        let particlesInstance = null;
        const ANIMATION_DURATION = 20; // seconds

        // Check for reduced motion preference
        if (window.matchMedia('(prefers-reduced-motion: reduce)').matches) {
            skipToEnd();
        } else {
            document.addEventListener('DOMContentLoaded', initAnimation);
        }

        // ==================== PARTICLES CONFIGURATION ====================
        async function initParticles() {
            particlesInstance = await tsParticles.load("tsparticles", {
                fullScreen: false,
                background: { color: "#000" },
                particles: {
                    number: { value: 80, density: { enable: true, area: 800 } },
                    color: {
                        value: ["#ff5500", "#ff6a1a", "#569cd6", "#4ec9b0", "#dcdcaa"],
                        animation: { enable: true, speed: 3, sync: false }
                    },
                    shape: {
                        type: ["char"],
                        character: [
                            { value: ["{", "}", "(", ")", "[", "]", "<", ">", ";", "=>", "//"], font: "JetBrains Mono", weight: "700" }
                        ]
                    },
                    opacity: {
                        value: { min: 0.1, max: 0.6 },
                        animation: { enable: true, speed: 0.5, minimumValue: 0.1, sync: false }
                    },
                    size: {
                        value: { min: 8, max: 20 },
                        animation: { enable: true, speed: 2, minimumValue: 8, sync: false }
                    },
                    move: {
                        enable: true,
                        speed: { min: 0.5, max: 2 },
                        direction: "bottom",
                        straight: false,
                        outModes: { default: "out", top: "out", bottom: "out" },
                        attract: { enable: false }
                    },
                    wobble: {
                        enable: true,
                        distance: 10,
                        speed: { min: 1, max: 3 }
                    },
                    tilt: {
                        enable: true,
                        direction: "random",
                        value: { min: 0, max: 360 },
                        animation: { enable: true, speed: 5, sync: false }
                    }
                },
                interactivity: {
                    events: {
                        onHover: { enable: true, mode: "repulse" },
                        onClick: { enable: true, mode: "push" }
                    },
                    modes: {
                        repulse: { distance: 100, duration: 0.4 },
                        push: { quantity: 4 }
                    }
                }
            });
        }

        // ==================== MO.JS BURST EFFECTS ====================
        function createBurst(x, y, color = '#ff5500') {
            const burst = new mojs.Burst({
                parent: '.burst-container',
                left: x, top: y,
                radius: { 0: 150 },
                count: 12,
                children: {
                    shape: 'line',
                    stroke: color,
                    strokeWidth: { 3: 0 },
                    scale: 1,
                    angle: { 0: 180 },
                    radius: { 20: 80 },
                    duration: 1500,
                    easing: 'expo.out',
                }
            });

            const circle = new mojs.Shape({
                parent: '.burst-container',
                left: x, top: y,
                shape: 'circle',
                fill: 'transparent',
                stroke: color,
                strokeWidth: { 30: 0 },
                radius: { 0: 120 },
                duration: 1200,
                easing: 'expo.out',
            });

            burst.play();
            circle.play();
        }

        function createMultiBurst(x, y) {
            const colors = ['#ff5500', '#569cd6', '#4ec9b0'];
            colors.forEach((color, i) => {
                setTimeout(() => createBurst(x, y, color), i * 100);
            });
        }

        // ==================== MAIN ANIMATION ====================
        async function initAnimation() {
            // Initialize particles
            await initParticles();

            // Create main timeline
            mainTimeline = gsap.timeline({
                defaults: { ease: 'power3.out' },
                onComplete: onAnimationComplete
            });

            // ==================== PHASE 1: TERMINAL BOOT (0s - 5s) ====================
            const terminalLines = document.querySelectorAll('.terminal-line');

            // Type each terminal line
            terminalLines.forEach((line, index) => {
                const text = line.dataset.text;
                mainTimeline.to(line, {
                    opacity: 1,
                    duration: 0.1,
                    onStart: () => typeText(line, text)
                }, index * 0.7);
            });

            // Animate loading bar
            mainTimeline.to('.loading-progress', {
                width: '100%',
                duration: 4,
                ease: 'power1.inOut'
            }, 0.5);

            // ==================== PHASE 2: TRANSITION (5s - 7s) ====================
            // Fade out terminal, intensify particles
            mainTimeline
                .to('.terminal-container', {
                    opacity: 0,
                    y: -30,
                    duration: 0.5
                }, 5)
                .to('.loading-bar', {
                    opacity: 0,
                    scale: 1.5,
                    duration: 0.5
                }, 5)
                .to('.intro-overlay', {
                    opacity: 0,
                    duration: 1,
                    ease: 'power2.inOut',
                    onComplete: () => {
                        document.querySelector('.intro-overlay').style.display = 'none';
                    }
                }, 5.5);

            // Central burst effect
            mainTimeline.call(() => {
                const centerX = window.innerWidth / 2;
                const centerY = window.innerHeight / 2;
                createMultiBurst(centerX, centerY);
            }, [], 6);

            // ==================== PHASE 3: FLYER REVEAL (7s - 9s) ====================
            mainTimeline
                .to('.flyer', {
                    opacity: 1,
                    scale: 1,
                    duration: 1.5,
                    ease: 'back.out(1.2)'
                }, 7)
                .to('.code-bg::before', {
                    opacity: 1,
                    duration: 1
                }, 7.5);

            // Animate code symbols with floating effect
            const codeSymbols = document.querySelectorAll('.code-symbol');
            codeSymbols.forEach((symbol, i) => {
                mainTimeline.to(symbol, {
                    opacity: 0.15,
                    duration: 0.8,
                    ease: 'elastic.out(1, 0.5)'
                }, 7.5 + i * 0.15);

                // Add continuous floating animation
                gsap.to(symbol, {
                    y: '+=15',
                    rotation: '+=5',
                    duration: 2 + Math.random() * 2,
                    repeat: -1,
                    yoyo: true,
                    ease: 'sine.inOut',
                    delay: 9 + i * 0.2
                });
            });

            // Floating code keywords
            const floatingCode = document.querySelectorAll('.floating-code');
            floatingCode.forEach((code, i) => {
                mainTimeline.to(code, {
                    opacity: 0.3,
                    duration: 0.5
                }, 8 + i * 0.1);

                gsap.to(code, {
                    y: '+=20',
                    x: '+=10',
                    duration: 3 + Math.random() * 2,
                    repeat: -1,
                    yoyo: true,
                    ease: 'sine.inOut',
                    delay: 9.5 + i * 0.15
                });
            });

            // ==================== PHASE 4: LOGO WITH GLITCH (9s - 11s) ====================
            const logo = document.querySelector('.logo');

            mainTimeline
                .to('.header', {
                    opacity: 1,
                    duration: 0.1
                }, 9)
                .call(() => {
                    logo.classList.add('active');
                }, [], 9)
                .to('.header', {
                    opacity: 1,
                    duration: 0.5,
                    onStart: () => {
                        // Glitch effect timing
                        setTimeout(() => logo.classList.remove('active'), 800);
                    }
                }, 9.2)
                .call(() => {
                    const rect = logo.getBoundingClientRect();
                    createBurst(rect.left + rect.width/2, rect.top + rect.height/2, '#ff5500');
                }, [], 10);

            // Scan line effect
            mainTimeline.to('.scan-line', {
                opacity: 0.8,
                top: '100%',
                duration: 1.5,
                ease: 'power1.inOut',
                onComplete: () => {
                    gsap.set('.scan-line', { top: 0, opacity: 0 });
                }
            }, 9.5);

            // ==================== PHASE 5: HERO SECTION (11s - 14s) ====================
            const heroTitle = document.querySelector('.hero-title');
            const splitTitle = new SplitType(heroTitle, { types: 'chars, words' });

            mainTimeline
                .to('.hero', { opacity: 1, duration: 0.1 }, 11)
                .from('.hero-pretitle', {
                    y: -40,
                    opacity: 0,
                    duration: 0.6,
                    ease: 'back.out(2)'
                }, 11)
                .from(splitTitle.chars, {
                    opacity: 0,
                    y: 50,
                    rotationX: -90,
                    stagger: {
                        each: 0.03,
                        from: 'start'
                    },
                    duration: 0.5,
                    ease: 'back.out(1.5)'
                }, 11.5)
                .to('.hero-title .highlight', {
                    textShadow: '0 0 30px rgba(255,85,0,1), 0 0 60px rgba(255,85,0,0.7), 0 0 90px rgba(255,85,0,0.4)',
                    duration: 0.4,
                    repeat: 2,
                    yoyo: true,
                    ease: 'power2.inOut'
                }, 12.5)
                .from('.hero-subtitle', {
                    y: 30,
                    opacity: 0,
                    duration: 0.6,
                    ease: 'power2.out'
                }, 13);

            // ==================== PHASE 6: SERVICES (14s - 17s) ====================
            const serviceCards = document.querySelectorAll('.service-card');

            mainTimeline
                .to('.services-section', { opacity: 1, duration: 0.1 }, 14)
                .from('.services-section .section-title', {
                    y: -20,
                    opacity: 0,
                    duration: 0.4
                }, 14);

            serviceCards.forEach((card, i) => {
                mainTimeline
                    .to(card, {
                        opacity: 1,
                        duration: 0.1
                    }, 14.3 + i * 0.4)
                    .from(card, {
                        scale: 0,
                        rotationY: -45,
                        rotationX: 20,
                        z: -200,
                        duration: 0.7,
                        ease: 'back.out(1.7)',
                        onComplete: () => {
                            // Burst on each card
                            const rect = card.getBoundingClientRect();
                            createBurst(rect.left + rect.width/2, rect.top + rect.height/2, i % 2 === 0 ? '#ff5500' : '#569cd6');
                        }
                    }, 14.3 + i * 0.4);

                // Border glow animation
                mainTimeline.to(card, {
                    boxShadow: '0 0 20px rgba(255,85,0,0.5), inset 0 0 20px rgba(255,85,0,0.1)',
                    duration: 0.3,
                    yoyo: true,
                    repeat: 1
                }, 14.8 + i * 0.4);
            });

            // Flash on prices
            mainTimeline.from('.service-price', {
                textShadow: '0 0 40px #ff5500, 0 0 80px #ff5500',
                color: '#ffffff',
                stagger: 0.1,
                duration: 0.5,
                ease: 'power2.out'
            }, 16);

            // ==================== PHASE 7: STATS (17s - 18.5s) ====================
            const statItems = document.querySelectorAll('.stat-item');
            const statNumbers = document.querySelectorAll('.stat-number');

            const statsData = [
                { el: statNumbers[0], end: 15, suffix: '+' },
                { el: statNumbers[1], end: 100, suffix: '%' },
                { el: statNumbers[2], end: 24, suffix: 'h' }
            ];

            statsData.forEach(stat => {
                if (stat.el) stat.el.textContent = '0' + stat.suffix;
            });

            mainTimeline
                .to('.stats-section', { opacity: 1, duration: 0.3 }, 17)
                .from('.stats-section .section-title', {
                    y: -15,
                    opacity: 0,
                    duration: 0.3
                }, 17);

            statItems.forEach((item, i) => {
                mainTimeline.to(item, {
                    opacity: 1,
                    duration: 0.1
                }, 17.2 + i * 0.2);

                mainTimeline.from(item, {
                    y: 50,
                    scale: 0.5,
                    duration: 0.5,
                    ease: 'back.out(2)'
                }, 17.2 + i * 0.2);
            });

            // Count-up with dramatic effect
            statsData.forEach((stat, i) => {
                if (!stat.el) return;
                let current = { val: 0 };
                mainTimeline.to(current, {
                    val: stat.end,
                    duration: 0.8,
                    ease: 'power2.out',
                    onUpdate: () => {
                        stat.el.textContent = Math.round(current.val) + stat.suffix;
                    },
                    onComplete: () => {
                        gsap.to(stat.el, {
                            scale: 1.3,
                            duration: 0.15,
                            yoyo: true,
                            repeat: 1,
                            ease: 'power2.out'
                        });
                    }
                }, 17.5 + i * 0.15);
            });

            // ==================== PHASE 8: CONTACT & FINALE (18.5s - 20s) ====================
            mainTimeline
                .to('.contact-section', { opacity: 1, duration: 0.1 }, 18.5)
                .from('.contact-title', {
                    y: 30,
                    opacity: 0,
                    duration: 0.4,
                    ease: 'power2.out'
                }, 18.5);

            document.querySelectorAll('.contact-item').forEach((item, i) => {
                mainTimeline.to(item, {
                    opacity: 1,
                    duration: 0.3
                }, 18.7 + i * 0.15);

                mainTimeline.from(item, {
                    y: 25,
                    duration: 0.4,
                    ease: 'power2.out'
                }, 18.7 + i * 0.15);
            });

            // CTA with epic reveal
            mainTimeline
                .to('.cta-button', {
                    opacity: 1,
                    scale: 1,
                    duration: 0.5,
                    ease: 'elastic.out(1, 0.5)'
                }, 19)
                .to('.cta-button', {
                    boxShadow: '0 0 50px rgba(255,85,0,0.8), 0 0 100px rgba(255,85,0,0.4)',
                    duration: 0.3,
                    repeat: 3,
                    yoyo: true,
                    ease: 'power2.inOut',
                    onComplete: () => {
                        document.querySelector('.cta-button').classList.add('animate-shine');
                    }
                }, 19.2)
                .to('.website', {
                    opacity: 1,
                    duration: 0.4
                }, 19.5);

            // Bottom bar sweep with glow
            mainTimeline.to('.flyer::after', {
                scaleX: 1,
                duration: 0.5,
                ease: 'power3.out'
            }, 19.5);

            // Final burst
            mainTimeline.call(() => {
                const flyer = document.querySelector('.flyer');
                const rect = flyer.getBoundingClientRect();
                createBurst(rect.left + rect.width/2, rect.bottom, '#ff5500');
            }, [], 19.8);
        }

        // ==================== HELPER FUNCTIONS ====================
        function typeText(element, text) {
            let i = 0;
            const speed = 20;
            element.innerHTML = '';

            function type() {
                if (i < text.length) {
                    if (text.substring(i, i + 6) === '<span ') {
                        const endTag = text.indexOf('</span>', i) + 7;
                        element.innerHTML += text.substring(i, endTag);
                        i = endTag;
                    } else {
                        element.innerHTML += text.charAt(i);
                        i++;
                    }
                    setTimeout(type, speed);
                }
            }
            type();
        }

        function onAnimationComplete() {
            document.querySelector('.skip-btn').classList.add('hidden');
            document.querySelector('.replay-btn').classList.add('visible');
        }

        function skipToEnd() {
            if (mainTimeline) {
                mainTimeline.progress(1);
            }

            // Show everything immediately
            gsap.set('.intro-overlay', { display: 'none' });
            gsap.set('.flyer', { opacity: 1, scale: 1 });
            gsap.set('.header, .hero, .services-section, .stats-section, .contact-section', { opacity: 1 });
            gsap.set('.service-card, .stat-item, .contact-item', { opacity: 1 });
            gsap.set('.cta-button', { opacity: 1, scale: 1 });
            gsap.set('.website', { opacity: 1 });
            gsap.set('.code-symbol', { opacity: 0.15 });
            gsap.set('.floating-code', { opacity: 0.3 });
            gsap.set('.flyer::after', { scaleX: 1 });

            // Reset stat numbers
            const statNumbers = document.querySelectorAll('.stat-number');
            if (statNumbers[0]) statNumbers[0].textContent = '15+';
            if (statNumbers[1]) statNumbers[1].textContent = '100%';
            if (statNumbers[2]) statNumbers[2].textContent = '24h';

            document.querySelector('.cta-button')?.classList.add('animate-shine');
            document.querySelector('.skip-btn')?.classList.add('hidden');
            document.querySelector('.replay-btn')?.classList.add('visible');
        }

        function replayAnimation() {
            // Reset everything
            document.querySelector('.replay-btn').classList.remove('visible');
            document.querySelector('.skip-btn').classList.remove('hidden');
            document.querySelector('.cta-button')?.classList.remove('animate-shine');

            // Reset intro overlay
            const introOverlay = document.querySelector('.intro-overlay');
            introOverlay.style.display = 'flex';
            gsap.set(introOverlay, { opacity: 1 });

            // Reset terminal lines
            document.querySelectorAll('.terminal-line').forEach(line => {
                line.innerHTML = '';
                gsap.set(line, { opacity: 0 });
            });

            // Reset loading bar
            gsap.set('.loading-progress', { width: '0%' });
            gsap.set('.loading-bar', { opacity: 1, scale: 1 });
            gsap.set('.terminal-container', { opacity: 1, y: 0 });

            // Reset flyer
            gsap.set('.flyer', { opacity: 0, scale: 0.8 });
            gsap.set('.header, .hero, .services-section, .stats-section, .contact-section', { opacity: 0 });
            gsap.set('.service-card, .stat-item, .contact-item', { opacity: 0 });
            gsap.set('.cta-button', { opacity: 0, scale: 0.5 });
            gsap.set('.website', { opacity: 0 });
            gsap.set('.code-symbol', { opacity: 0 });
            gsap.set('.floating-code', { opacity: 0 });
            gsap.set('.flyer::after', { scaleX: 0 });
            gsap.set('.scan-line', { top: 0, opacity: 0 });

            // Kill existing animations
            gsap.killTweensOf('*');
            if (mainTimeline) mainTimeline.kill();

            // Restart
            setTimeout(initAnimation, 200);
        }
    </script>
</body>
</html>
