<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>TERROIR — Cave & Sommellerie</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Bodoni+Moda:opsz,wght@6..96,400;6..96,500;6..96,600&family=Raleway:wght@300;400;500&display=swap" rel="stylesheet">
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        :root {
            --burgundy: #722F37;
            --wine: #4A1C24;
            --dark-wine: #2D1216;
            --cream: #F8F4EF;
            --gold: #C9A962;
            --paper: #E8E2D9;
            --charcoal: #2C2926;
            --warm-gray: #8B8680;
        }

        html {
            scroll-behavior: smooth;
        }

        body {
            font-family: 'Raleway', sans-serif;
            background: var(--cream);
            color: var(--charcoal);
            overflow-x: hidden;
            cursor: none;
        }

        /* Preloader - Cork popping */
        .preloader {
            position: fixed;
            inset: 0;
            background: var(--dark-wine);
            z-index: 10000;
            display: flex;
            align-items: center;
            justify-content: center;
            flex-direction: column;
        }

        .preloader-bottle {
            width: 60px;
            height: 200px;
            position: relative;
        }

        .preloader-bottle-body {
            position: absolute;
            bottom: 0;
            width: 100%;
            height: 160px;
            background: linear-gradient(to right, var(--wine), var(--burgundy), var(--wine));
            border-radius: 0 0 10px 10px;
        }

        .preloader-bottle-neck {
            position: absolute;
            top: 40px;
            left: 50%;
            transform: translateX(-50%);
            width: 20px;
            height: 50px;
            background: linear-gradient(to right, var(--wine), var(--burgundy), var(--wine));
            border-radius: 3px 3px 0 0;
        }

        .preloader-cork {
            position: absolute;
            top: 20px;
            left: 50%;
            transform: translateX(-50%);
            width: 16px;
            height: 25px;
            background: linear-gradient(to right, #D4C4A8, #C4B498, #D4C4A8);
            border-radius: 2px;
        }

        .preloader-text {
            font-family: 'Bodoni Moda', serif;
            font-size: 0.8rem;
            letter-spacing: 0.5em;
            text-transform: uppercase;
            color: var(--gold);
            margin-top: 3rem;
        }

        /* Custom Cursor - Wine glass */
        .cursor-glass {
            width: 24px;
            height: 24px;
            border: 2px solid var(--burgundy);
            border-radius: 50%;
            position: fixed;
            pointer-events: none;
            z-index: 9999;
            transition: transform 0.3s ease, background 0.3s ease;
        }

        .cursor-glass.filled {
            background: var(--burgundy);
            transform: scale(1.5);
        }

        .cursor-stem {
            width: 2px;
            height: 15px;
            background: var(--burgundy);
            position: fixed;
            pointer-events: none;
            z-index: 9998;
            transform-origin: top center;
        }

        /* Header */
        .header {
            position: fixed;
            top: 0;
            left: 0;
            right: 0;
            z-index: 100;
            padding: 2rem 4rem;
            display: flex;
            justify-content: space-between;
            align-items: center;
            mix-blend-mode: difference;
        }

        .logo {
            font-family: 'Bodoni Moda', serif;
            font-size: 1.5rem;
            color: var(--cream);
            text-decoration: none;
            letter-spacing: 0.3em;
        }

        .header-nav {
            display: flex;
            gap: 3rem;
        }

        .header-nav a {
            font-size: 0.7rem;
            letter-spacing: 0.2em;
            text-transform: uppercase;
            color: var(--cream);
            text-decoration: none;
            position: relative;
        }

        .header-nav a::after {
            content: '';
            position: absolute;
            bottom: -5px;
            left: 0;
            width: 0;
            height: 1px;
            background: var(--gold);
            transition: width 0.4s ease;
        }

        .header-nav a:hover::after {
            width: 100%;
        }

        /* Hero - Full screen intro */
        .hero {
            height: 100vh;
            background: var(--dark-wine);
            display: flex;
            align-items: center;
            justify-content: center;
            position: relative;
            overflow: hidden;
        }

        .hero-texture {
            position: absolute;
            inset: 0;
            background-image: url("data:image/svg+xml,%3Csvg viewBox='0 0 200 200' xmlns='http://www.w3.org/2000/svg'%3E%3Cfilter id='noise'%3E%3CfeTurbulence type='fractalNoise' baseFrequency='0.65' numOctaves='3' stitchTiles='stitch'/%3E%3C/filter%3E%3Crect width='100%' height='100%' filter='url(%23noise)'/%3E%3C/svg%3E");
            opacity: 0.03;
        }

        .hero-content {
            text-align: center;
            position: relative;
            z-index: 2;
            color: var(--cream);
        }

        .hero-tag {
            font-size: 0.7rem;
            letter-spacing: 0.6em;
            text-transform: uppercase;
            color: var(--gold);
            margin-bottom: 3rem;
            opacity: 0;
            transform: translateY(20px);
        }

        .hero-title {
            font-family: 'Bodoni Moda', serif;
            font-size: clamp(4rem, 12vw, 10rem);
            font-weight: 400;
            line-height: 0.9;
            letter-spacing: 0.1em;
        }

        .hero-title .line {
            display: block;
            overflow: hidden;
        }

        .hero-title .line span {
            display: inline-block;
            transform: translateY(100%);
        }

        .hero-subtitle {
            font-size: 1rem;
            font-weight: 300;
            color: rgba(248, 244, 239, 0.6);
            margin-top: 3rem;
            letter-spacing: 0.1em;
            opacity: 0;
            transform: translateY(20px);
        }

        .hero-scroll {
            position: absolute;
            bottom: 4rem;
            left: 50%;
            transform: translateX(-50%);
            display: flex;
            flex-direction: column;
            align-items: center;
            gap: 1rem;
            opacity: 0;
        }

        .hero-scroll-text {
            font-size: 0.6rem;
            letter-spacing: 0.3em;
            text-transform: uppercase;
            color: var(--gold);
            writing-mode: vertical-rl;
        }

        .hero-scroll-line {
            width: 1px;
            height: 60px;
            background: linear-gradient(to bottom, var(--gold), transparent);
        }

        /* Horizontal Scroll Section */
        .horizontal-section {
            overflow: hidden;
            background: var(--cream);
        }

        .horizontal-wrapper {
            display: flex;
            width: max-content;
        }

        /* Cave Intro Panel */
        .cave-intro {
            width: 100vw;
            height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 4rem;
            position: relative;
        }

        .cave-intro-content {
            max-width: 800px;
            text-align: center;
        }

        .cave-intro-label {
            font-size: 0.65rem;
            letter-spacing: 0.4em;
            text-transform: uppercase;
            color: var(--burgundy);
            margin-bottom: 2rem;
        }

        .cave-intro-title {
            font-family: 'Bodoni Moda', serif;
            font-size: clamp(2.5rem, 5vw, 4rem);
            font-weight: 400;
            line-height: 1.2;
            margin-bottom: 2rem;
        }

        .cave-intro-text {
            font-size: 1rem;
            line-height: 2;
            color: var(--warm-gray);
        }

        .cave-intro-decor {
            position: absolute;
            font-family: 'Bodoni Moda', serif;
            font-size: 20rem;
            color: var(--paper);
            z-index: 0;
            pointer-events: none;
        }

        .cave-intro-decor.left { left: -5%; top: 10%; }
        .cave-intro-decor.right { right: -5%; bottom: 10%; }

        /* Wine Panel */
        .wine-panel {
            width: 100vw;
            height: 100vh;
            display: flex;
            position: relative;
            background: var(--cream);
        }

        .wine-panel-image {
            flex: 0 0 50%;
            position: relative;
            overflow: hidden;
        }

        .wine-panel-image img {
            width: 100%;
            height: 100%;
            object-fit: cover;
        }

        .wine-panel-image::after {
            content: '';
            position: absolute;
            inset: 0;
            background: linear-gradient(to right, transparent, var(--cream));
        }

        .wine-panel-content {
            flex: 0 0 50%;
            display: flex;
            flex-direction: column;
            justify-content: center;
            padding: 4rem 6rem;
        }

        .wine-panel-region {
            font-size: 0.65rem;
            letter-spacing: 0.4em;
            text-transform: uppercase;
            color: var(--gold);
            margin-bottom: 1rem;
        }

        .wine-panel-name {
            font-family: 'Bodoni Moda', serif;
            font-size: clamp(2.5rem, 5vw, 4rem);
            font-weight: 400;
            line-height: 1.1;
            margin-bottom: 1rem;
        }

        .wine-panel-year {
            font-family: 'Bodoni Moda', serif;
            font-size: 1.5rem;
            color: var(--burgundy);
            margin-bottom: 2rem;
        }

        .wine-panel-desc {
            font-size: 1rem;
            line-height: 2;
            color: var(--warm-gray);
            margin-bottom: 3rem;
        }

        .wine-panel-notes {
            display: flex;
            gap: 2rem;
            margin-bottom: 3rem;
        }

        .wine-note {
            text-align: center;
        }

        .wine-note-icon {
            width: 50px;
            height: 50px;
            border: 1px solid var(--paper);
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            margin: 0 auto 0.75rem;
            font-size: 1.25rem;
        }

        .wine-note-label {
            font-size: 0.6rem;
            letter-spacing: 0.15em;
            text-transform: uppercase;
            color: var(--warm-gray);
        }

        .wine-panel-price {
            display: flex;
            align-items: baseline;
            gap: 0.5rem;
        }

        .wine-price-value {
            font-family: 'Bodoni Moda', serif;
            font-size: 2.5rem;
            color: var(--burgundy);
        }

        .wine-price-unit {
            font-size: 0.75rem;
            color: var(--warm-gray);
        }

        /* Parallax Depth Elements */
        .depth-layer {
            position: absolute;
            pointer-events: none;
        }

        .depth-bottle {
            width: 80px;
            opacity: 0.1;
        }

        .depth-grape {
            width: 40px;
            height: 40px;
            background: var(--burgundy);
            border-radius: 50%;
            opacity: 0.05;
        }

        /* Expertise Section */
        .expertise {
            width: 100vw;
            height: 100vh;
            background: var(--dark-wine);
            display: flex;
            align-items: center;
            padding: 4rem 8rem;
            position: relative;
        }

        .expertise-content {
            max-width: 600px;
            color: var(--cream);
        }

        .expertise-label {
            font-size: 0.65rem;
            letter-spacing: 0.4em;
            text-transform: uppercase;
            color: var(--gold);
            margin-bottom: 2rem;
        }

        .expertise-title {
            font-family: 'Bodoni Moda', serif;
            font-size: clamp(2.5rem, 5vw, 4rem);
            font-weight: 400;
            line-height: 1.2;
            margin-bottom: 2rem;
        }

        .expertise-text {
            font-size: 1rem;
            line-height: 2;
            color: rgba(248, 244, 239, 0.7);
            margin-bottom: 3rem;
        }

        .expertise-stats {
            display: flex;
            gap: 4rem;
        }

        .expertise-stat {
            text-align: center;
        }

        .expertise-stat-value {
            font-family: 'Bodoni Moda', serif;
            font-size: 3.5rem;
            color: var(--gold);
            line-height: 1;
            margin-bottom: 0.5rem;
            transform: scale(0);
            transition: transform 0.6s cubic-bezier(0.34, 1.56, 0.64, 1);
        }

        .expertise-stat.visible .expertise-stat-value {
            transform: scale(1);
        }

        .expertise-stat-label {
            font-size: 0.65rem;
            letter-spacing: 0.15em;
            text-transform: uppercase;
            color: rgba(248, 244, 239, 0.5);
        }

        .expertise-image {
            position: absolute;
            right: 8rem;
            top: 50%;
            transform: translateY(-50%);
            width: 40%;
            height: 70%;
            overflow: hidden;
        }

        .expertise-image img {
            width: 100%;
            height: 100%;
            object-fit: cover;
            filter: grayscale(30%);
        }

        /* Services Section (Vertical) */
        .services {
            padding: 12rem 4rem;
            background: var(--cream);
            position: relative;
        }

        .services-header {
            text-align: center;
            margin-bottom: 8rem;
        }

        .services-label {
            font-size: 0.65rem;
            letter-spacing: 0.4em;
            text-transform: uppercase;
            color: var(--burgundy);
            margin-bottom: 1.5rem;
        }

        .services-title {
            font-family: 'Bodoni Moda', serif;
            font-size: clamp(2.5rem, 5vw, 4rem);
            font-weight: 400;
        }

        .services-grid {
            display: flex;
            justify-content: center;
            gap: 0;
            max-width: 1200px;
            margin: 0 auto;
        }

        .service-card {
            flex: 1;
            padding: 4rem 3rem;
            border-left: 1px solid var(--paper);
            text-align: center;
            position: relative;
            overflow: hidden;
            transition: all 0.5s ease;
        }

        .service-card:first-child {
            border-left: none;
        }

        .service-card::before {
            content: '';
            position: absolute;
            bottom: 0;
            left: 0;
            width: 100%;
            height: 0;
            background: var(--dark-wine);
            transition: height 0.5s ease;
            z-index: 0;
        }

        .service-card:hover::before {
            height: 100%;
        }

        .service-card:hover {
            color: var(--cream);
        }

        .service-icon {
            font-size: 3rem;
            margin-bottom: 2rem;
            position: relative;
            z-index: 1;
            transition: color 0.5s ease;
        }

        .service-card:hover .service-icon {
            color: var(--gold);
        }

        .service-name {
            font-family: 'Bodoni Moda', serif;
            font-size: 1.5rem;
            margin-bottom: 1rem;
            position: relative;
            z-index: 1;
        }

        .service-desc {
            font-size: 0.9rem;
            line-height: 1.8;
            color: var(--warm-gray);
            position: relative;
            z-index: 1;
            transition: color 0.5s ease;
        }

        .service-card:hover .service-desc {
            color: rgba(248, 244, 239, 0.7);
        }

        /* Contact Section */
        .contact {
            padding: 12rem 4rem;
            background: var(--dark-wine);
            color: var(--cream);
            position: relative;
            overflow: hidden;
        }

        .contact-bg-text {
            position: absolute;
            bottom: -10%;
            left: 50%;
            transform: translateX(-50%);
            font-family: 'Bodoni Moda', serif;
            font-size: clamp(15rem, 30vw, 40rem);
            color: rgba(248, 244, 239, 0.02);
            white-space: nowrap;
            pointer-events: none;
        }

        .contact-container {
            max-width: 900px;
            margin: 0 auto;
            position: relative;
            z-index: 2;
        }

        .contact-header {
            text-align: center;
            margin-bottom: 5rem;
        }

        .contact-label {
            font-size: 0.65rem;
            letter-spacing: 0.4em;
            text-transform: uppercase;
            color: var(--gold);
            margin-bottom: 1.5rem;
        }

        .contact-title {
            font-family: 'Bodoni Moda', serif;
            font-size: clamp(2.5rem, 5vw, 4rem);
            font-weight: 400;
            margin-bottom: 1rem;
        }

        .contact-subtitle {
            font-size: 1rem;
            color: rgba(248, 244, 239, 0.6);
        }

        .contact-form {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 2.5rem;
        }

        .form-group {
            position: relative;
        }

        .form-group.full {
            grid-column: 1 / -1;
        }

        .form-label {
            display: block;
            font-size: 0.65rem;
            letter-spacing: 0.2em;
            text-transform: uppercase;
            color: var(--gold);
            margin-bottom: 1rem;
        }

        .form-input,
        .form-select,
        .form-textarea {
            width: 100%;
            padding: 1.25rem 0;
            font-family: 'Raleway', sans-serif;
            font-size: 1rem;
            background: transparent;
            border: none;
            border-bottom: 1px solid rgba(248, 244, 239, 0.2);
            color: var(--cream);
            transition: border-color 0.3s ease;
        }

        .form-select {
            cursor: pointer;
        }

        .form-select option {
            background: var(--dark-wine);
            color: var(--cream);
        }

        .form-input::placeholder,
        .form-textarea::placeholder {
            color: rgba(248, 244, 239, 0.3);
        }

        .form-input:focus,
        .form-select:focus,
        .form-textarea:focus {
            outline: none;
            border-color: var(--gold);
        }

        .form-textarea {
            min-height: 120px;
            resize: none;
        }

        .form-submit {
            grid-column: 1 / -1;
            text-align: center;
            margin-top: 2rem;
        }

        .form-submit button {
            padding: 1.5rem 5rem;
            font-family: 'Raleway', sans-serif;
            font-size: 0.75rem;
            letter-spacing: 0.3em;
            text-transform: uppercase;
            background: var(--gold);
            color: var(--dark-wine);
            border: none;
            cursor: pointer;
            position: relative;
            overflow: hidden;
            transition: color 0.4s ease;
        }

        .form-submit button::before {
            content: '';
            position: absolute;
            inset: 0;
            background: var(--cream);
            transform: translateX(-100%);
            transition: transform 0.4s ease;
        }

        .form-submit button:hover::before {
            transform: translateX(0);
        }

        .form-submit button span {
            position: relative;
            z-index: 1;
        }

        /* Footer */
        .footer {
            padding: 4rem;
            background: var(--wine);
            color: var(--cream);
        }

        .footer-content {
            max-width: 1400px;
            margin: 0 auto;
            display: flex;
            justify-content: space-between;
            align-items: center;
        }

        .footer-logo {
            font-family: 'Bodoni Moda', serif;
            font-size: 1.25rem;
            letter-spacing: 0.3em;
        }

        .footer-links {
            display: flex;
            gap: 3rem;
        }

        .footer-links a {
            font-size: 0.7rem;
            letter-spacing: 0.15em;
            text-transform: uppercase;
            color: rgba(248, 244, 239, 0.5);
            text-decoration: none;
            transition: color 0.3s ease;
        }

        .footer-links a:hover {
            color: var(--gold);
        }

        .footer-copy {
            font-size: 0.65rem;
            color: rgba(248, 244, 239, 0.3);
        }

        /* Demo Badge */
        .demo-badge {
            position: fixed;
            bottom: 2rem;
            right: 2rem;
            padding: 1rem 1.5rem;
            background: var(--cream);
            border: 1px solid var(--paper);
            text-decoration: none;
            display: flex;
            align-items: center;
            gap: 0.75rem;
            z-index: 100;
            transition: all 0.3s ease;
        }

        .demo-badge:hover {
            transform: translateY(-3px);
            box-shadow: 0 10px 30px rgba(0,0,0,0.1);
        }

        .demo-badge-dot {
            width: 6px;
            height: 6px;
            background: var(--burgundy);
            border-radius: 50%;
            animation: pulse 2s infinite;
        }

        @keyframes pulse {
            0%, 100% { opacity: 1; transform: scale(1); }
            50% { opacity: 0.5; transform: scale(1.2); }
        }

        .demo-badge-text {
            font-size: 0.65rem;
            letter-spacing: 0.1em;
            text-transform: uppercase;
            color: var(--warm-gray);
        }

        .demo-badge-text strong {
            color: var(--charcoal);
        }

        /* Horizontal scroll indicator */
        .scroll-indicator {
            position: fixed;
            bottom: 2rem;
            left: 50%;
            transform: translateX(-50%);
            z-index: 100;
            display: flex;
            align-items: center;
            gap: 1rem;
            opacity: 0;
            transition: opacity 0.4s ease;
        }

        .scroll-indicator.visible {
            opacity: 1;
        }

        .scroll-indicator-bar {
            width: 200px;
            height: 2px;
            background: var(--paper);
            position: relative;
            overflow: hidden;
        }

        .scroll-indicator-progress {
            position: absolute;
            left: 0;
            top: 0;
            height: 100%;
            width: 0%;
            background: var(--burgundy);
            transition: width 0.1s ease;
        }

        .scroll-indicator-text {
            font-size: 0.6rem;
            letter-spacing: 0.2em;
            text-transform: uppercase;
            color: var(--warm-gray);
        }

        /* Responsive */
        @media (max-width: 1024px) {
            .header {
                padding: 1.5rem 2rem;
            }

            .header-nav {
                display: none;
            }

            .horizontal-section {
                display: none;
            }

            .mobile-wines {
                display: block;
                padding: 8rem 2rem;
            }

            .expertise {
                width: 100%;
                height: auto;
                flex-direction: column;
                padding: 8rem 2rem;
            }

            .expertise-image {
                position: relative;
                right: auto;
                top: auto;
                transform: none;
                width: 100%;
                height: 300px;
                margin-top: 4rem;
            }

            .services {
                padding: 8rem 2rem;
            }

            .services-grid {
                flex-direction: column;
            }

            .service-card {
                border-left: none;
                border-top: 1px solid var(--paper);
            }

            .service-card:first-child {
                border-top: none;
            }

            .contact {
                padding: 8rem 2rem;
            }

            .contact-form {
                grid-template-columns: 1fr;
            }

            .footer {
                padding: 2rem;
            }

            .footer-content {
                flex-direction: column;
                gap: 2rem;
                text-align: center;
            }

            .cursor-glass, .cursor-stem {
                display: none;
            }

            body {
                cursor: auto;
            }

            .scroll-indicator {
                display: none;
            }
        }

        /* Mobile wines fallback */
        .mobile-wines {
            display: none;
        }

        @media (max-width: 640px) {
            .hero-title {
                font-size: 3rem;
            }

            .expertise-stats {
                flex-direction: column;
                gap: 2rem;
            }
        }
    </style>
</head>
<body>
    <!-- Preloader -->
    <div class="preloader" id="preloader">
        <div class="preloader-bottle">
            <div class="preloader-cork"></div>
            <div class="preloader-bottle-neck"></div>
            <div class="preloader-bottle-body"></div>
        </div>
        <div class="preloader-text">Débouchage en cours</div>
    </div>

    <!-- Custom Cursor -->
    <div class="cursor-glass"></div>
    <div class="cursor-stem"></div>

    <!-- Scroll Indicator -->
    <div class="scroll-indicator">
        <div class="scroll-indicator-bar">
            <div class="scroll-indicator-progress"></div>
        </div>
        <span class="scroll-indicator-text">Glissez</span>
    </div>

    <!-- Header -->
    <header class="header">
        <a href="#" class="logo">TERROIR</a>
        <nav class="header-nav">
            <a href="#cave">La Cave</a>
            <a href="#expertise">Expertise</a>
            <a href="#services">Services</a>
            <a href="#contact">Contact</a>
        </nav>
    </header>

    <!-- Hero -->
    <section class="hero">
        <div class="hero-texture"></div>
        <div class="hero-content">
            <div class="hero-tag">Cave & Sommellerie depuis 1987</div>
            <h1 class="hero-title">
                <span class="line"><span>L'excellence</span></span>
                <span class="line"><span>du vin</span></span>
            </h1>
            <p class="hero-subtitle">Une sélection de grands crus et vins d'exception</p>
        </div>
        <div class="hero-scroll">
            <span class="hero-scroll-text">Explorer</span>
            <div class="hero-scroll-line"></div>
        </div>
    </section>

    <!-- Horizontal Scroll Section -->
    <section class="horizontal-section" id="cave">
        <div class="horizontal-wrapper">
            <!-- Intro Panel -->
            <div class="cave-intro">
                <span class="cave-intro-decor left">T</span>
                <span class="cave-intro-decor right">R</span>
                <div class="cave-intro-content">
                    <span class="cave-intro-label">Notre sélection</span>
                    <h2 class="cave-intro-title">Des vins d'exception soigneusement sélectionnés</h2>
                    <p class="cave-intro-text">Chaque bouteille de notre cave est le fruit d'une rencontre avec un vigneron passionné, d'un terroir d'exception et d'un savoir-faire transmis de génération en génération.</p>
                </div>
            </div>

            <!-- Wine Panel 1 -->
            <div class="wine-panel">
                <div class="wine-panel-image">
                    <img src="https://images.unsplash.com/photo-1510812431401-41d2bd2722f3?w=1000&auto=format&fit=crop&q=80" alt="Château Margaux">
                </div>
                <div class="wine-panel-content">
                    <span class="wine-panel-region">Bordeaux — Margaux</span>
                    <h3 class="wine-panel-name">Château Margaux</h3>
                    <span class="wine-panel-year">Premier Grand Cru Classé 2018</span>
                    <p class="wine-panel-desc">Un vin d'une élégance rare, aux tanins soyeux et à la finale interminable. Notes de cassis, violette et cèdre avec une minéralité distinctive.</p>
                    <div class="wine-panel-notes">
                        <div class="wine-note">
                            <div class="wine-note-icon">🍇</div>
                            <span class="wine-note-label">Fruité</span>
                        </div>
                        <div class="wine-note">
                            <div class="wine-note-icon">🌸</div>
                            <span class="wine-note-label">Floral</span>
                        </div>
                        <div class="wine-note">
                            <div class="wine-note-icon">🪵</div>
                            <span class="wine-note-label">Boisé</span>
                        </div>
                    </div>
                    <div class="wine-panel-price">
                        <span class="wine-price-value">890€</span>
                        <span class="wine-price-unit">/ bouteille</span>
                    </div>
                </div>
            </div>

            <!-- Wine Panel 2 -->
            <div class="wine-panel">
                <div class="wine-panel-image">
                    <img src="https://images.unsplash.com/photo-1553361371-9b22f78e8b1d?w=1000&auto=format&fit=crop&q=80" alt="Romanée-Conti">
                </div>
                <div class="wine-panel-content">
                    <span class="wine-panel-region">Bourgogne — Vosne-Romanée</span>
                    <h3 class="wine-panel-name">Domaine de la Romanée-Conti</h3>
                    <span class="wine-panel-year">Grand Cru 2019</span>
                    <p class="wine-panel-desc">Le pinot noir dans sa plus pure expression. Un vin mythique aux arômes complexes de cerise noire, rose fanée et sous-bois, avec une texture veloutée incomparable.</p>
                    <div class="wine-panel-notes">
                        <div class="wine-note">
                            <div class="wine-note-icon">🍒</div>
                            <span class="wine-note-label">Cerise</span>
                        </div>
                        <div class="wine-note">
                            <div class="wine-note-icon">🌹</div>
                            <span class="wine-note-label">Rose</span>
                        </div>
                        <div class="wine-note">
                            <div class="wine-note-icon">🍄</div>
                            <span class="wine-note-label">Sous-bois</span>
                        </div>
                    </div>
                    <div class="wine-panel-price">
                        <span class="wine-price-value">15 400€</span>
                        <span class="wine-price-unit">/ bouteille</span>
                    </div>
                </div>
            </div>

            <!-- Wine Panel 3 -->
            <div class="wine-panel">
                <div class="wine-panel-image">
                    <img src="https://images.unsplash.com/photo-1569919659476-f0852f6834b7?w=1000&auto=format&fit=crop&q=80" alt="Dom Pérignon">
                </div>
                <div class="wine-panel-content">
                    <span class="wine-panel-region">Champagne — Épernay</span>
                    <h3 class="wine-panel-name">Dom Pérignon</h3>
                    <span class="wine-panel-year">Vintage 2012</span>
                    <p class="wine-panel-desc">L'essence même du champagne de prestige. Bulles fines et persistantes, notes de brioche, agrumes confits et amande grillée. Une cuvée d'anthologie.</p>
                    <div class="wine-panel-notes">
                        <div class="wine-note">
                            <div class="wine-note-icon">🍞</div>
                            <span class="wine-note-label">Brioche</span>
                        </div>
                        <div class="wine-note">
                            <div class="wine-note-icon">🍋</div>
                            <span class="wine-note-label">Agrumes</span>
                        </div>
                        <div class="wine-note">
                            <div class="wine-note-icon">✨</div>
                            <span class="wine-note-label">Minéral</span>
                        </div>
                    </div>
                    <div class="wine-panel-price">
                        <span class="wine-price-value">280€</span>
                        <span class="wine-price-unit">/ bouteille</span>
                    </div>
                </div>
            </div>

            <!-- Expertise Panel -->
            <div class="expertise" id="expertise">
                <div class="expertise-content">
                    <span class="expertise-label">Notre expertise</span>
                    <h2 class="expertise-title">35 ans de passion et de savoir-faire</h2>
                    <p class="expertise-text">Notre équipe de sommeliers parcourt les vignobles du monde entier pour dénicher les pépites qui composeront notre cave. Chaque vin est dégusté, analysé et sélectionné avec la plus grande exigence.</p>
                    <div class="expertise-stats">
                        <div class="expertise-stat">
                            <div class="expertise-stat-value">2500+</div>
                            <span class="expertise-stat-label">Références</span>
                        </div>
                        <div class="expertise-stat">
                            <div class="expertise-stat-value">35</div>
                            <span class="expertise-stat-label">Années</span>
                        </div>
                        <div class="expertise-stat">
                            <div class="expertise-stat-value">150</div>
                            <span class="expertise-stat-label">Domaines</span>
                        </div>
                    </div>
                </div>
                <div class="expertise-image">
                    <img src="https://images.unsplash.com/photo-1506377247377-2a5b3b417ebb?w=800&auto=format&fit=crop&q=80" alt="Cave à vin">
                </div>
            </div>
        </div>
    </section>

    <!-- Services Section -->
    <section class="services" id="services">
        <div class="services-header">
            <span class="services-label">Nos services</span>
            <h2 class="services-title">L'art du vin à votre service</h2>
        </div>
        <div class="services-grid">
            <div class="service-card">
                <div class="service-icon">🍷</div>
                <h3 class="service-name">Dégustation</h3>
                <p class="service-desc">Séances de dégustation guidées par nos sommeliers pour découvrir ou approfondir vos connaissances œnologiques.</p>
            </div>
            <div class="service-card">
                <div class="service-icon">📦</div>
                <h3 class="service-name">Cave sur mesure</h3>
                <p class="service-desc">Constitution et gestion de votre cave personnelle selon vos goûts, votre budget et vos objectifs de garde.</p>
            </div>
            <div class="service-card">
                <div class="service-icon">🎁</div>
                <h3 class="service-name">Coffrets cadeaux</h3>
                <p class="service-desc">Sélections thématiques et coffrets prestige pour offrir des moments d'exception à vos proches.</p>
            </div>
            <div class="service-card">
                <div class="service-icon">🎉</div>
                <h3 class="service-name">Événements</h3>
                <p class="service-desc">Organisation de dégustations privées, accords mets-vins et soirées œnologiques pour vos événements.</p>
            </div>
        </div>
    </section>

    <!-- Contact Section -->
    <section class="contact" id="contact">
        <div class="contact-bg-text">TERROIR</div>
        <div class="contact-container">
            <div class="contact-header">
                <span class="contact-label">Contactez-nous</span>
                <h2 class="contact-title">Une question, un conseil ?</h2>
                <p class="contact-subtitle">Nos sommeliers sont à votre disposition</p>
            </div>
            <form class="contact-form">
                <div class="form-group">
                    <label class="form-label">Nom</label>
                    <input type="text" class="form-input" placeholder="Votre nom">
                </div>
                <div class="form-group">
                    <label class="form-label">Email</label>
                    <input type="email" class="form-input" placeholder="votre@email.com">
                </div>
                <div class="form-group">
                    <label class="form-label">Téléphone</label>
                    <input type="tel" class="form-input" placeholder="+33 6 00 00 00 00">
                </div>
                <div class="form-group">
                    <label class="form-label">Service souhaité</label>
                    <select class="form-select">
                        <option value="">Sélectionnez un service</option>
                        <option value="degustation">Dégustation</option>
                        <option value="cave">Cave sur mesure</option>
                        <option value="coffret">Coffret cadeau</option>
                        <option value="evenement">Événement</option>
                        <option value="autre">Autre</option>
                    </select>
                </div>
                <div class="form-group full">
                    <label class="form-label">Message</label>
                    <textarea class="form-textarea" placeholder="Décrivez votre demande..."></textarea>
                </div>
                <div class="form-submit">
                    <button type="submit"><span>Envoyer</span></button>
                </div>
            </form>
        </div>
    </section>

    <!-- Footer -->
    <footer class="footer">
        <div class="footer-content">
            <div class="footer-logo">TERROIR</div>
            <div class="footer-links">
                <a href="#cave">La Cave</a>
                <a href="#expertise">Expertise</a>
                <a href="#services">Services</a>
                <a href="#contact">Contact</a>
            </div>
            <span class="footer-copy">© 2024 TERROIR — L'abus d'alcool est dangereux pour la santé</span>
        </div>
    </footer>

    <!-- Demo Badge -->
    <a href="{{ url('/') }}" class="demo-badge">
        <div class="demo-badge-dot"></div>
        <span class="demo-badge-text">Site démo par <strong>Soufiane Simmou</strong></span>
    </a>

    <script src="https://cdnjs.cloudflare.com/ajax/libs/gsap/3.12.2/gsap.min.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/gsap/3.12.2/ScrollTrigger.min.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/gsap/3.12.2/ScrollToPlugin.min.js"></script>
    <script>
        gsap.registerPlugin(ScrollTrigger, ScrollToPlugin);

        // Preloader - Cork pop animation
        const preloaderTl = gsap.timeline({
            onComplete: initPage
        });

        preloaderTl
            .to('.preloader-cork', {
                y: -150,
                rotation: 720,
                duration: 0.8,
                delay: 1.5,
                ease: 'power4.out'
            })
            .to('.preloader', {
                opacity: 0,
                duration: 0.6,
                delay: 0.3
            })
            .set('.preloader', { display: 'none' });

        // Custom cursor
        const cursorGlass = document.querySelector('.cursor-glass');
        const cursorStem = document.querySelector('.cursor-stem');
        let mouseX = 0, mouseY = 0;
        let glassX = 0, glassY = 0;

        document.addEventListener('mousemove', (e) => {
            mouseX = e.clientX;
            mouseY = e.clientY;
        });

        gsap.ticker.add(() => {
            glassX += (mouseX - glassX) * 0.2;
            glassY += (mouseY - glassY) * 0.2;

            gsap.set(cursorGlass, { x: glassX - 12, y: glassY - 12 });
            gsap.set(cursorStem, { x: glassX - 1, y: glassY + 10 });
        });

        // Cursor hover
        document.querySelectorAll('a, button, .service-card, .wine-panel').forEach(el => {
            el.addEventListener('mouseenter', () => cursorGlass.classList.add('filled'));
            el.addEventListener('mouseleave', () => cursorGlass.classList.remove('filled'));
        });

        function initPage() {
            // Hero animations
            gsap.to('.hero-tag', {
                opacity: 1,
                y: 0,
                duration: 1,
                ease: 'power3.out'
            });

            gsap.to('.hero-title .line span', {
                y: 0,
                duration: 1.2,
                stagger: 0.15,
                ease: 'power4.out',
                delay: 0.3
            });

            gsap.to('.hero-subtitle', {
                opacity: 1,
                y: 0,
                duration: 1,
                delay: 0.8,
                ease: 'power3.out'
            });

            gsap.to('.hero-scroll', {
                opacity: 1,
                duration: 0.8,
                delay: 1.2
            });

            // Horizontal scroll setup
            const horizontalSection = document.querySelector('.horizontal-section');
            const wrapper = document.querySelector('.horizontal-wrapper');
            const scrollIndicator = document.querySelector('.scroll-indicator');
            const scrollProgress = document.querySelector('.scroll-indicator-progress');

            if (horizontalSection && wrapper) {
                const getScrollAmount = () => {
                    return -(wrapper.scrollWidth - window.innerWidth);
                };

                const horizontalScroll = gsap.to(wrapper, {
                    x: getScrollAmount,
                    ease: 'none',
                    scrollTrigger: {
                        trigger: horizontalSection,
                        start: 'top top',
                        end: () => `+=${wrapper.scrollWidth - window.innerWidth}`,
                        scrub: 1,
                        pin: true,
                        anticipatePin: 1,
                        onEnter: () => scrollIndicator.classList.add('visible'),
                        onLeave: () => scrollIndicator.classList.remove('visible'),
                        onEnterBack: () => scrollIndicator.classList.add('visible'),
                        onLeaveBack: () => scrollIndicator.classList.remove('visible'),
                        onUpdate: (self) => {
                            scrollProgress.style.width = (self.progress * 100) + '%';
                        }
                    }
                });

                // Wine panels parallax
                gsap.utils.toArray('.wine-panel-image img').forEach(img => {
                    gsap.to(img, {
                        x: -50,
                        ease: 'none',
                        scrollTrigger: {
                            trigger: img.closest('.wine-panel'),
                            containerAnimation: horizontalScroll,
                            start: 'left right',
                            end: 'right left',
                            scrub: 1
                        }
                    });
                });

                // Expertise stats animation
                const expertiseStats = document.querySelectorAll('.expertise-stat');
                ScrollTrigger.create({
                    trigger: '.expertise',
                    containerAnimation: horizontalScroll,
                    start: 'left center',
                    onEnter: () => {
                        expertiseStats.forEach((stat, i) => {
                            setTimeout(() => {
                                stat.classList.add('visible');
                            }, i * 200);
                        });
                    }
                });
            }

            // Services animations
            gsap.from('.services-header > *', {
                scrollTrigger: {
                    trigger: '.services',
                    start: 'top 70%',
                    once: true
                },
                opacity: 0,
                y: 50,
                duration: 1,
                stagger: 0.2,
                ease: 'power3.out'
            });

            gsap.from('.service-card', {
                scrollTrigger: {
                    trigger: '.services-grid',
                    start: 'top 80%',
                    once: true
                },
                opacity: 0,
                y: 50,
                duration: 0.8,
                stagger: 0.15,
                ease: 'power3.out'
            });

            // Contact animations
            gsap.from('.contact-header > *', {
                scrollTrigger: {
                    trigger: '.contact',
                    start: 'top 70%',
                    once: true
                },
                opacity: 0,
                y: 40,
                duration: 1,
                stagger: 0.15,
                ease: 'power3.out'
            });

            gsap.from('.contact-form .form-group', {
                scrollTrigger: {
                    trigger: '.contact-form',
                    start: 'top 80%',
                    once: true
                },
                opacity: 0,
                y: 30,
                duration: 0.8,
                stagger: 0.1,
                ease: 'power3.out'
            });

            // Background text parallax
            gsap.to('.contact-bg-text', {
                scrollTrigger: {
                    trigger: '.contact',
                    start: 'top bottom',
                    end: 'bottom top',
                    scrub: 1
                },
                x: -100
            });
        }

        // Smooth scroll for anchor links
        document.querySelectorAll('a[href^="#"]').forEach(anchor => {
            anchor.addEventListener('click', function(e) {
                e.preventDefault();
                const targetId = this.getAttribute('href');
                const target = document.querySelector(targetId);
                if (target) {
                    gsap.to(window, {
                        duration: 1.2,
                        scrollTo: target,
                        ease: 'power3.inOut'
                    });
                }
            });
        });
    </script>
</body>
</html>
