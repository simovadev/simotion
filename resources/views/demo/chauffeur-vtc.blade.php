<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>ÉLITE DRIVER — Chauffeur Privé VTC</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Cormorant+Garamond:wght@400;500;600&family=Poppins:wght@200;300;400;500&display=swap" rel="stylesheet">
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        :root {
            --black: #0A0A0A;
            --charcoal: #1A1A1A;
            --dark-gray: #2D2D2D;
            --gray: #666666;
            --silver: #999999;
            --platinum: #E5E5E5;
            --white: #FFFFFF;
            --gold: #C9A227;
            --gold-light: #DEB841;
        }

        html {
            scroll-behavior: smooth;
        }

        body {
            font-family: 'Poppins', sans-serif;
            background: var(--black);
            color: var(--platinum);
            overflow-x: hidden;
            cursor: none;
        }

        /* Preloader - Speedometer style */
        .preloader {
            position: fixed;
            inset: 0;
            background: var(--black);
            z-index: 10000;
            display: flex;
            align-items: center;
            justify-content: center;
            flex-direction: column;
        }

        .preloader-dial {
            width: 120px;
            height: 60px;
            border: 2px solid var(--gold);
            border-bottom: none;
            border-radius: 120px 120px 0 0;
            position: relative;
            overflow: hidden;
        }

        .preloader-needle {
            position: absolute;
            bottom: 0;
            left: 50%;
            width: 2px;
            height: 50px;
            background: var(--gold);
            transform-origin: bottom center;
            animation: needleSweep 1.5s ease-in-out infinite;
        }

        @keyframes needleSweep {
            0% { transform: translateX(-50%) rotate(-70deg); }
            50% { transform: translateX(-50%) rotate(70deg); }
            100% { transform: translateX(-50%) rotate(-70deg); }
        }

        .preloader-text {
            font-family: 'Cormorant Garamond', serif;
            font-size: 1.5rem;
            letter-spacing: 0.5em;
            color: var(--gold);
            margin-top: 2rem;
        }

        /* Custom Cursor */
        .cursor-circle {
            width: 50px;
            height: 50px;
            border: 1px solid var(--gold);
            border-radius: 50%;
            position: fixed;
            pointer-events: none;
            z-index: 9999;
            transition: transform 0.3s ease, border-width 0.3s ease;
        }

        .cursor-circle.active {
            transform: scale(0.6);
            border-width: 2px;
            background: rgba(201, 162, 39, 0.1);
        }

        .cursor-dot {
            width: 5px;
            height: 5px;
            background: var(--gold);
            border-radius: 50%;
            position: fixed;
            pointer-events: none;
            z-index: 10000;
        }

        /* Header */
        .header {
            position: fixed;
            top: 0;
            left: 0;
            right: 0;
            z-index: 100;
            padding: 2rem 5rem;
            display: flex;
            justify-content: space-between;
            align-items: center;
            background: linear-gradient(to bottom, var(--black), transparent);
        }

        .logo {
            display: flex;
            align-items: center;
            gap: 1rem;
            text-decoration: none;
        }

        .logo-emblem {
            width: 45px;
            height: 45px;
            border: 1px solid var(--gold);
            display: flex;
            align-items: center;
            justify-content: center;
            font-family: 'Cormorant Garamond', serif;
            font-size: 1.25rem;
            color: var(--gold);
        }

        .logo-text {
            font-family: 'Cormorant Garamond', serif;
            font-size: 1.1rem;
            font-weight: 500;
            letter-spacing: 0.3em;
            color: var(--white);
        }

        .logo-text span {
            display: block;
            font-size: 0.55rem;
            font-weight: 300;
            letter-spacing: 0.5em;
            color: var(--gold);
            margin-top: 2px;
        }

        .header-nav {
            display: flex;
            gap: 3rem;
        }

        .header-nav a {
            font-size: 0.7rem;
            font-weight: 300;
            letter-spacing: 0.15em;
            text-transform: uppercase;
            color: var(--silver);
            text-decoration: none;
            transition: color 0.3s ease;
        }

        .header-nav a:hover {
            color: var(--gold);
        }

        .header-phone {
            display: flex;
            align-items: center;
            gap: 1rem;
            text-decoration: none;
        }

        .header-phone-icon {
            width: 40px;
            height: 40px;
            border: 1px solid var(--gold);
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            color: var(--gold);
            font-size: 0.9rem;
        }

        .header-phone-text {
            font-size: 0.9rem;
            font-weight: 400;
            color: var(--white);
            letter-spacing: 0.05em;
        }

        /* Hero */
        .hero {
            height: 100vh;
            position: relative;
            display: flex;
            align-items: center;
            overflow: hidden;
        }

        .hero-bg {
            position: absolute;
            inset: 0;
        }

        .hero-bg img {
            width: 100%;
            height: 100%;
            object-fit: cover;
            filter: brightness(0.3) contrast(1.1);
        }

        .hero-gradient {
            position: absolute;
            inset: 0;
            background: linear-gradient(90deg, var(--black) 0%, transparent 50%, rgba(10, 10, 10, 0.5) 100%);
        }

        .hero-content {
            position: relative;
            z-index: 2;
            padding: 0 5rem;
            max-width: 700px;
        }

        .hero-badge {
            display: inline-flex;
            align-items: center;
            gap: 0.75rem;
            padding: 0.75rem 1.5rem;
            border: 1px solid var(--gold);
            margin-bottom: 2.5rem;
            opacity: 0;
            transform: translateY(20px);
        }

        .hero-badge-dot {
            width: 6px;
            height: 6px;
            background: var(--gold);
            border-radius: 50%;
        }

        .hero-badge-text {
            font-size: 0.6rem;
            font-weight: 400;
            letter-spacing: 0.3em;
            text-transform: uppercase;
            color: var(--gold);
        }

        .hero-title {
            font-family: 'Cormorant Garamond', serif;
            font-size: clamp(3rem, 7vw, 5.5rem);
            font-weight: 400;
            line-height: 1.1;
            letter-spacing: 0.02em;
            margin-bottom: 2rem;
        }

        .hero-title .line {
            display: block;
            overflow: hidden;
        }

        .hero-title .line span {
            display: inline-block;
            transform: translateY(100%);
        }

        .hero-title em {
            font-style: italic;
            color: var(--gold);
        }

        .hero-desc {
            font-size: 0.95rem;
            font-weight: 300;
            line-height: 2;
            color: var(--silver);
            margin-bottom: 3rem;
            opacity: 0;
            transform: translateY(30px);
        }

        .hero-cta {
            display: inline-flex;
            align-items: center;
            gap: 1.5rem;
            opacity: 0;
            transform: translateY(30px);
        }

        .hero-cta-btn {
            padding: 1.25rem 3rem;
            font-size: 0.7rem;
            font-weight: 400;
            letter-spacing: 0.2em;
            text-transform: uppercase;
            background: var(--gold);
            color: var(--black);
            text-decoration: none;
            transition: all 0.4s ease;
        }

        .hero-cta-btn:hover {
            background: var(--gold-light);
        }

        .hero-cta-link {
            font-size: 0.7rem;
            font-weight: 300;
            letter-spacing: 0.15em;
            text-transform: uppercase;
            color: var(--platinum);
            text-decoration: none;
            display: flex;
            align-items: center;
            gap: 0.75rem;
            transition: color 0.3s ease;
        }

        .hero-cta-link:hover {
            color: var(--gold);
        }

        .hero-features {
            position: absolute;
            right: 5rem;
            bottom: 15%;
            z-index: 2;
            display: flex;
            flex-direction: column;
            gap: 2rem;
            opacity: 0;
            transform: translateX(50px);
        }

        .hero-feature {
            display: flex;
            align-items: center;
            gap: 1.5rem;
        }

        .hero-feature-icon {
            width: 50px;
            height: 50px;
            border: 1px solid var(--dark-gray);
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 1rem;
            color: var(--gold);
        }

        .hero-feature-text {
            font-size: 0.75rem;
            font-weight: 300;
            letter-spacing: 0.1em;
            color: var(--platinum);
        }

        /* Fleet Section */
        .fleet {
            padding: 10rem 5rem;
            background: var(--charcoal);
            position: relative;
        }

        .fleet-header {
            text-align: center;
            margin-bottom: 6rem;
        }

        .section-label {
            font-size: 0.6rem;
            font-weight: 400;
            letter-spacing: 0.4em;
            text-transform: uppercase;
            color: var(--gold);
            margin-bottom: 1.5rem;
        }

        .section-title {
            font-family: 'Cormorant Garamond', serif;
            font-size: clamp(2.5rem, 5vw, 4rem);
            font-weight: 400;
            letter-spacing: 0.02em;
        }

        .fleet-grid {
            display: flex;
            gap: 3rem;
        }

        .fleet-card {
            flex: 1;
            background: var(--black);
            position: relative;
            overflow: hidden;
            cursor: pointer;
        }

        .fleet-card-image {
            width: 100%;
            aspect-ratio: 4/3;
            overflow: hidden;
        }

        .fleet-card-image img {
            width: 100%;
            height: 100%;
            object-fit: cover;
            filter: grayscale(30%);
            transition: all 0.6s ease;
        }

        .fleet-card:hover .fleet-card-image img {
            filter: grayscale(0%);
            transform: scale(1.08);
        }

        .fleet-card-content {
            padding: 2rem;
            border: 1px solid var(--dark-gray);
            border-top: none;
        }

        .fleet-card-class {
            font-size: 0.55rem;
            font-weight: 400;
            letter-spacing: 0.3em;
            text-transform: uppercase;
            color: var(--gold);
            margin-bottom: 0.75rem;
        }

        .fleet-card-name {
            font-family: 'Cormorant Garamond', serif;
            font-size: 1.5rem;
            font-weight: 400;
            letter-spacing: 0.05em;
            margin-bottom: 1rem;
        }

        .fleet-card-specs {
            display: flex;
            gap: 2rem;
            margin-bottom: 1.5rem;
        }

        .fleet-card-spec {
            font-size: 0.7rem;
            font-weight: 300;
            color: var(--silver);
        }

        .fleet-card-spec strong {
            color: var(--platinum);
            font-weight: 400;
        }

        .fleet-card-price {
            display: flex;
            justify-content: space-between;
            align-items: center;
            padding-top: 1.5rem;
            border-top: 1px solid var(--dark-gray);
        }

        .fleet-card-price-value {
            font-family: 'Cormorant Garamond', serif;
            font-size: 1.75rem;
            color: var(--gold);
        }

        .fleet-card-price-unit {
            font-size: 0.65rem;
            font-weight: 300;
            color: var(--silver);
        }

        .fleet-card-btn {
            width: 45px;
            height: 45px;
            border: 1px solid var(--gold);
            background: transparent;
            color: var(--gold);
            font-size: 1rem;
            cursor: pointer;
            transition: all 0.4s ease;
        }

        .fleet-card-btn:hover {
            background: var(--gold);
            color: var(--black);
        }

        /* Services Section */
        .services {
            padding: 10rem 5rem;
            background: var(--black);
            position: relative;
            overflow: hidden;
        }

        .services-bg-line {
            position: absolute;
            top: 50%;
            left: 0;
            right: 0;
            height: 1px;
            background: linear-gradient(90deg, transparent, var(--dark-gray), transparent);
        }

        .services-header {
            text-align: center;
            margin-bottom: 6rem;
            position: relative;
            z-index: 2;
        }

        .services-list {
            display: flex;
            flex-direction: column;
            gap: 0;
            position: relative;
            z-index: 2;
            max-width: 1000px;
            margin: 0 auto;
        }

        .service-item {
            display: flex;
            align-items: center;
            padding: 3rem 0;
            border-bottom: 1px solid var(--dark-gray);
            transition: all 0.4s ease;
            cursor: pointer;
        }

        .service-item:hover {
            padding-left: 2rem;
        }

        .service-number {
            font-family: 'Cormorant Garamond', serif;
            font-size: 3rem;
            color: var(--dark-gray);
            width: 100px;
            flex-shrink: 0;
            transition: color 0.4s ease;
        }

        .service-item:hover .service-number {
            color: var(--gold);
        }

        .service-content {
            flex: 1;
        }

        .service-name {
            font-family: 'Cormorant Garamond', serif;
            font-size: 1.75rem;
            font-weight: 400;
            letter-spacing: 0.05em;
            margin-bottom: 0.5rem;
            transition: color 0.4s ease;
        }

        .service-item:hover .service-name {
            color: var(--gold);
        }

        .service-desc {
            font-size: 0.85rem;
            font-weight: 300;
            color: var(--silver);
            line-height: 1.6;
        }

        .service-arrow {
            width: 50px;
            height: 50px;
            border: 1px solid var(--dark-gray);
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 1rem;
            color: var(--silver);
            transition: all 0.4s ease;
        }

        .service-item:hover .service-arrow {
            background: var(--gold);
            border-color: var(--gold);
            color: var(--black);
        }

        /* Why Us Section */
        .why-us {
            padding: 10rem 5rem;
            background: var(--charcoal);
        }

        .why-us-container {
            display: flex;
            gap: 6rem;
            align-items: center;
        }

        .why-us-content {
            flex: 1;
        }

        .why-us-image {
            flex: 1;
            position: relative;
        }

        .why-us-image img {
            width: 100%;
            aspect-ratio: 4/5;
            object-fit: cover;
        }

        .why-us-image::before {
            content: '';
            position: absolute;
            top: -20px;
            left: -20px;
            right: 20px;
            bottom: 20px;
            border: 1px solid var(--gold);
            z-index: -1;
        }

        .why-us-list {
            margin-top: 3rem;
        }

        .why-us-item {
            display: flex;
            gap: 1.5rem;
            padding: 1.5rem 0;
            border-bottom: 1px solid var(--dark-gray);
        }

        .why-us-item-icon {
            width: 50px;
            height: 50px;
            background: var(--black);
            border: 1px solid var(--gold);
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 1.25rem;
            color: var(--gold);
            flex-shrink: 0;
        }

        .why-us-item-content h4 {
            font-family: 'Cormorant Garamond', serif;
            font-size: 1.1rem;
            font-weight: 400;
            letter-spacing: 0.05em;
            margin-bottom: 0.5rem;
        }

        .why-us-item-content p {
            font-size: 0.85rem;
            font-weight: 300;
            color: var(--silver);
            line-height: 1.6;
        }

        /* Contact Section */
        .contact {
            padding: 10rem 5rem;
            background: var(--black);
            position: relative;
        }

        .contact-container {
            max-width: 800px;
            margin: 0 auto;
        }

        .contact-header {
            text-align: center;
            margin-bottom: 4rem;
        }

        .contact-title {
            font-family: 'Cormorant Garamond', serif;
            font-size: clamp(2.5rem, 5vw, 4rem);
            font-weight: 400;
            margin-bottom: 1rem;
        }

        .contact-subtitle {
            font-size: 0.95rem;
            font-weight: 300;
            color: var(--silver);
        }

        .contact-form {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 2rem;
        }

        .form-group {
            position: relative;
        }

        .form-group.full {
            grid-column: 1 / -1;
        }

        .form-label {
            display: block;
            font-size: 0.6rem;
            font-weight: 400;
            letter-spacing: 0.2em;
            text-transform: uppercase;
            color: var(--gold);
            margin-bottom: 0.75rem;
        }

        .form-input,
        .form-select,
        .form-textarea {
            width: 100%;
            padding: 1rem 0;
            font-family: 'Poppins', sans-serif;
            font-size: 0.9rem;
            font-weight: 300;
            background: transparent;
            border: none;
            border-bottom: 1px solid var(--dark-gray);
            color: var(--platinum);
            transition: border-color 0.3s ease;
        }

        .form-select {
            cursor: pointer;
        }

        .form-select option {
            background: var(--charcoal);
            color: var(--platinum);
        }

        .form-input::placeholder,
        .form-textarea::placeholder {
            color: var(--gray);
        }

        .form-input:focus,
        .form-select:focus,
        .form-textarea:focus {
            outline: none;
            border-color: var(--gold);
        }

        .form-textarea {
            min-height: 100px;
            resize: none;
        }

        .form-submit {
            grid-column: 1 / -1;
            text-align: center;
            margin-top: 2rem;
        }

        .form-submit button {
            padding: 1.25rem 4rem;
            font-family: 'Poppins', sans-serif;
            font-size: 0.7rem;
            font-weight: 400;
            letter-spacing: 0.25em;
            text-transform: uppercase;
            background: var(--gold);
            color: var(--black);
            border: none;
            cursor: pointer;
            transition: background 0.4s ease;
        }

        .form-submit button:hover {
            background: var(--gold-light);
        }

        /* Footer */
        .footer {
            padding: 4rem 5rem;
            background: var(--charcoal);
            border-top: 1px solid var(--dark-gray);
        }

        .footer-content {
            display: flex;
            justify-content: space-between;
            align-items: center;
        }

        .footer-logo {
            display: flex;
            align-items: center;
            gap: 1rem;
        }

        .footer-logo-emblem {
            width: 40px;
            height: 40px;
            border: 1px solid var(--gold);
            display: flex;
            align-items: center;
            justify-content: center;
            font-family: 'Cormorant Garamond', serif;
            font-size: 1rem;
            color: var(--gold);
        }

        .footer-logo-text {
            font-family: 'Cormorant Garamond', serif;
            font-size: 0.9rem;
            letter-spacing: 0.2em;
        }

        .footer-links {
            display: flex;
            gap: 2.5rem;
        }

        .footer-links a {
            font-size: 0.65rem;
            font-weight: 300;
            letter-spacing: 0.1em;
            text-transform: uppercase;
            color: var(--silver);
            text-decoration: none;
            transition: color 0.3s ease;
        }

        .footer-links a:hover {
            color: var(--gold);
        }

        .footer-copy {
            font-size: 0.6rem;
            font-weight: 300;
            color: var(--gray);
        }

        /* Demo Badge */
        .demo-badge {
            position: fixed;
            bottom: 2rem;
            right: 2rem;
            padding: 1rem 1.5rem;
            background: var(--charcoal);
            border: 1px solid var(--dark-gray);
            text-decoration: none;
            display: flex;
            align-items: center;
            gap: 0.75rem;
            z-index: 100;
            transition: all 0.3s ease;
        }

        .demo-badge:hover {
            transform: translateY(-3px);
            border-color: var(--gold);
        }

        .demo-badge-dot {
            width: 6px;
            height: 6px;
            background: var(--gold);
            border-radius: 50%;
            animation: pulse 2s infinite;
        }

        @keyframes pulse {
            0%, 100% { opacity: 1; transform: scale(1); }
            50% { opacity: 0.5; transform: scale(1.2); }
        }

        .demo-badge-text {
            font-size: 0.6rem;
            font-weight: 300;
            letter-spacing: 0.1em;
            text-transform: uppercase;
            color: var(--silver);
        }

        .demo-badge-text strong {
            color: var(--platinum);
        }

        /* Responsive */
        @media (max-width: 1024px) {
            .header {
                padding: 1.5rem 2rem;
            }

            .header-nav, .header-phone {
                display: none;
            }

            .hero-content {
                padding: 0 2rem;
            }

            .hero-features {
                display: none;
            }

            .fleet {
                padding: 6rem 2rem;
            }

            .fleet-grid {
                flex-direction: column;
            }

            .services {
                padding: 6rem 2rem;
            }

            .why-us {
                padding: 6rem 2rem;
            }

            .why-us-container {
                flex-direction: column;
            }

            .why-us-image::before {
                display: none;
            }

            .contact {
                padding: 6rem 2rem;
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

            .cursor-circle, .cursor-dot {
                display: none;
            }

            body {
                cursor: auto;
            }
        }

        @media (max-width: 640px) {
            .hero-title {
                font-size: 2.5rem;
            }

            .fleet-card-specs {
                flex-direction: column;
                gap: 0.5rem;
            }

            .service-number {
                display: none;
            }
        }
    </style>
</head>
<body>
    <!-- Preloader -->
    <div class="preloader" id="preloader">
        <div class="preloader-dial">
            <div class="preloader-needle"></div>
        </div>
        <div class="preloader-text">ÉLITE</div>
    </div>

    <!-- Custom Cursor -->
    <div class="cursor-circle"></div>
    <div class="cursor-dot"></div>

    <!-- Header -->
    <header class="header">
        <a href="#" class="logo">
            <div class="logo-emblem">É</div>
            <div class="logo-text">
                ÉLITE DRIVER
                <span>Chauffeur Privé</span>
            </div>
        </a>
        <nav class="header-nav">
            <a href="#fleet">Véhicules</a>
            <a href="#services">Services</a>
            <a href="#why-us">Pourquoi nous</a>
            <a href="#contact">Réserver</a>
        </nav>
        <a href="tel:+33600000000" class="header-phone">
            <div class="header-phone-icon">☎</div>
            <span class="header-phone-text">+33 6 00 00 00 00</span>
        </a>
    </header>

    <!-- Hero -->
    <section class="hero">
        <div class="hero-bg">
            <img src="https://images.unsplash.com/photo-1549317661-bd32c8ce0db2?w=1920&auto=format&fit=crop&q=80" alt="Mercedes Classe S">
        </div>
        <div class="hero-gradient"></div>
        <div class="hero-content">
            <div class="hero-badge">
                <span class="hero-badge-dot"></span>
                <span class="hero-badge-text">Service Premium 24/7</span>
            </div>
            <h1 class="hero-title">
                <span class="line"><span>Le luxe de</span></span>
                <span class="line"><span>voyager en toute</span></span>
                <span class="line"><span><em>sérénité</em></span></span>
            </h1>
            <p class="hero-desc">Découvrez l'excellence du transport privé avec nos chauffeurs professionnels et notre flotte de véhicules haut de gamme. Ponctualité, discrétion et confort absolu.</p>
            <div class="hero-cta">
                <a href="#contact" class="hero-cta-btn">Réserver maintenant</a>
                <a href="#fleet" class="hero-cta-link">
                    <span>Notre flotte</span>
                    <span>→</span>
                </a>
            </div>
        </div>
        <div class="hero-features">
            <div class="hero-feature">
                <div class="hero-feature-icon">⏱</div>
                <span class="hero-feature-text">Ponctualité garantie</span>
            </div>
            <div class="hero-feature">
                <div class="hero-feature-icon">🛡</div>
                <span class="hero-feature-text">Confidentialité totale</span>
            </div>
            <div class="hero-feature">
                <div class="hero-feature-icon">✨</div>
                <span class="hero-feature-text">Véhicules premium</span>
            </div>
        </div>
    </section>

    <!-- Fleet Section -->
    <section class="fleet" id="fleet">
        <div class="fleet-header">
            <span class="section-label">Notre Flotte</span>
            <h2 class="section-title">Des véhicules d'exception</h2>
        </div>
        <div class="fleet-grid">
            <div class="fleet-card">
                <div class="fleet-card-image">
                    <img src="https://images.unsplash.com/photo-1563720360172-67b8f3dce741?w=600&auto=format&fit=crop&q=80" alt="Mercedes Classe S">
                </div>
                <div class="fleet-card-content">
                    <span class="fleet-card-class">First Class</span>
                    <h3 class="fleet-card-name">Mercedes Classe S</h3>
                    <div class="fleet-card-specs">
                        <span class="fleet-card-spec"><strong>4</strong> passagers</span>
                        <span class="fleet-card-spec"><strong>3</strong> bagages</span>
                    </div>
                    <div class="fleet-card-price">
                        <div>
                            <span class="fleet-card-price-value">95€</span>
                            <span class="fleet-card-price-unit"> / heure</span>
                        </div>
                        <button class="fleet-card-btn">→</button>
                    </div>
                </div>
            </div>
            <div class="fleet-card">
                <div class="fleet-card-image">
                    <img src="https://images.unsplash.com/photo-1617814076367-b759c7d7e738?w=600&auto=format&fit=crop&q=80" alt="BMW Série 7">
                </div>
                <div class="fleet-card-content">
                    <span class="fleet-card-class">Business Class</span>
                    <h3 class="fleet-card-name">BMW Série 7</h3>
                    <div class="fleet-card-specs">
                        <span class="fleet-card-spec"><strong>4</strong> passagers</span>
                        <span class="fleet-card-spec"><strong>3</strong> bagages</span>
                    </div>
                    <div class="fleet-card-price">
                        <div>
                            <span class="fleet-card-price-value">85€</span>
                            <span class="fleet-card-price-unit"> / heure</span>
                        </div>
                        <button class="fleet-card-btn">→</button>
                    </div>
                </div>
            </div>
            <div class="fleet-card">
                <div class="fleet-card-image">
                    <img src="https://images.unsplash.com/photo-1606016159991-dfe4f2746ad5?w=600&auto=format&fit=crop&q=80" alt="Mercedes Classe V">
                </div>
                <div class="fleet-card-content">
                    <span class="fleet-card-class">Van Premium</span>
                    <h3 class="fleet-card-name">Mercedes Classe V</h3>
                    <div class="fleet-card-specs">
                        <span class="fleet-card-spec"><strong>7</strong> passagers</span>
                        <span class="fleet-card-spec"><strong>8</strong> bagages</span>
                    </div>
                    <div class="fleet-card-price">
                        <div>
                            <span class="fleet-card-price-value">120€</span>
                            <span class="fleet-card-price-unit"> / heure</span>
                        </div>
                        <button class="fleet-card-btn">→</button>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Services Section -->
    <section class="services" id="services">
        <div class="services-bg-line"></div>
        <div class="services-header">
            <span class="section-label">Nos Services</span>
            <h2 class="section-title">Une solution pour chaque besoin</h2>
        </div>
        <div class="services-list">
            <div class="service-item">
                <span class="service-number">01</span>
                <div class="service-content">
                    <h3 class="service-name">Transferts Aéroport</h3>
                    <p class="service-desc">Accueil personnalisé, suivi de vol en temps réel et ponctualité garantie pour vos déplacements vers CDG, Orly ou Le Bourget.</p>
                </div>
                <div class="service-arrow">→</div>
            </div>
            <div class="service-item">
                <span class="service-number">02</span>
                <div class="service-content">
                    <h3 class="service-name">Mise à Disposition</h3>
                    <p class="service-desc">Un chauffeur et un véhicule à votre entière disposition pour une demi-journée, une journée ou plus.</p>
                </div>
                <div class="service-arrow">→</div>
            </div>
            <div class="service-item">
                <span class="service-number">03</span>
                <div class="service-content">
                    <h3 class="service-name">Événements & Soirées</h3>
                    <p class="service-desc">Mariages, galas, soirées d'entreprise... Arrivez et repartez avec élégance et en toute sécurité.</p>
                </div>
                <div class="service-arrow">→</div>
            </div>
            <div class="service-item">
                <span class="service-number">04</span>
                <div class="service-content">
                    <h3 class="service-name">Longue Distance</h3>
                    <p class="service-desc">Paris-province ou voyages internationaux en tout confort avec des chauffeurs expérimentés.</p>
                </div>
                <div class="service-arrow">→</div>
            </div>
        </div>
    </section>

    <!-- Why Us Section -->
    <section class="why-us" id="why-us">
        <div class="why-us-container">
            <div class="why-us-content">
                <span class="section-label">Pourquoi Nous Choisir</span>
                <h2 class="section-title">L'excellence au service de votre mobilité</h2>
                <div class="why-us-list">
                    <div class="why-us-item">
                        <div class="why-us-item-icon">👔</div>
                        <div class="why-us-item-content">
                            <h4>Chauffeurs d'élite</h4>
                            <p>Sélectionnés pour leur professionnalisme, formés à l'excellence du service et à la discrétion absolue.</p>
                        </div>
                    </div>
                    <div class="why-us-item">
                        <div class="why-us-item-icon">🚗</div>
                        <div class="why-us-item-content">
                            <h4>Flotte renouvelée</h4>
                            <p>Véhicules de moins de 2 ans, entretenus quotidiennement et équipés des dernières technologies de confort.</p>
                        </div>
                    </div>
                    <div class="why-us-item">
                        <div class="why-us-item-icon">📱</div>
                        <div class="why-us-item-content">
                            <h4>Réservation simplifiée</h4>
                            <p>Application dédiée, réservation en ligne ou par téléphone 24h/24. Confirmation instantanée.</p>
                        </div>
                    </div>
                </div>
            </div>
            <div class="why-us-image">
                <img src="https://images.unsplash.com/photo-1449965408869-eaa3f722e40d?w=800&auto=format&fit=crop&q=80" alt="Chauffeur professionnel">
            </div>
        </div>
    </section>

    <!-- Contact Section -->
    <section class="contact" id="contact">
        <div class="contact-container">
            <div class="contact-header">
                <span class="section-label">Réservation</span>
                <h2 class="contact-title">Planifiez votre trajet</h2>
                <p class="contact-subtitle">Réponse garantie en moins de 30 minutes</p>
            </div>
            <form class="contact-form">
                <div class="form-group">
                    <label class="form-label">Nom complet</label>
                    <input type="text" class="form-input" placeholder="Votre nom">
                </div>
                <div class="form-group">
                    <label class="form-label">Téléphone</label>
                    <input type="tel" class="form-input" placeholder="+33 6 00 00 00 00">
                </div>
                <div class="form-group">
                    <label class="form-label">Type de service</label>
                    <select class="form-select">
                        <option value="">Sélectionnez</option>
                        <option value="airport">Transfert aéroport</option>
                        <option value="disposal">Mise à disposition</option>
                        <option value="event">Événement</option>
                        <option value="distance">Longue distance</option>
                    </select>
                </div>
                <div class="form-group">
                    <label class="form-label">Date & Heure</label>
                    <input type="text" class="form-input" placeholder="JJ/MM/AAAA - HH:MM">
                </div>
                <div class="form-group">
                    <label class="form-label">Adresse de prise en charge</label>
                    <input type="text" class="form-input" placeholder="Adresse de départ">
                </div>
                <div class="form-group">
                    <label class="form-label">Destination</label>
                    <input type="text" class="form-input" placeholder="Adresse d'arrivée">
                </div>
                <div class="form-group full">
                    <label class="form-label">Informations complémentaires</label>
                    <textarea class="form-textarea" placeholder="Nombre de passagers, bagages, demandes spéciales..."></textarea>
                </div>
                <div class="form-submit">
                    <button type="submit">Demander un devis</button>
                </div>
            </form>
        </div>
    </section>

    <!-- Footer -->
    <footer class="footer">
        <div class="footer-content">
            <div class="footer-logo">
                <div class="footer-logo-emblem">É</div>
                <span class="footer-logo-text">ÉLITE DRIVER</span>
            </div>
            <div class="footer-links">
                <a href="#fleet">Véhicules</a>
                <a href="#services">Services</a>
                <a href="#why-us">Pourquoi nous</a>
                <a href="#contact">Contact</a>
            </div>
            <span class="footer-copy">© 2024 ÉLITE DRIVER — Chauffeur Privé VTC Paris</span>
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

        // Preloader
        gsap.to('.preloader', {
            opacity: 0,
            duration: 0.8,
            delay: 2,
            ease: 'power2.out',
            onComplete: () => {
                document.querySelector('.preloader').style.display = 'none';
                initPage();
            }
        });

        // Custom cursor
        const cursorCircle = document.querySelector('.cursor-circle');
        const cursorDot = document.querySelector('.cursor-dot');
        let mouseX = 0, mouseY = 0;
        let circleX = 0, circleY = 0;
        let dotX = 0, dotY = 0;

        document.addEventListener('mousemove', (e) => {
            mouseX = e.clientX;
            mouseY = e.clientY;
        });

        gsap.ticker.add(() => {
            circleX += (mouseX - circleX) * 0.1;
            circleY += (mouseY - circleY) * 0.1;
            dotX += (mouseX - dotX) * 0.3;
            dotY += (mouseY - dotY) * 0.3;

            gsap.set(cursorCircle, { x: circleX - 25, y: circleY - 25 });
            gsap.set(cursorDot, { x: dotX - 2.5, y: dotY - 2.5 });
        });

        document.querySelectorAll('a, button, .fleet-card, .service-item').forEach(el => {
            el.addEventListener('mouseenter', () => cursorCircle.classList.add('active'));
            el.addEventListener('mouseleave', () => cursorCircle.classList.remove('active'));
        });

        function initPage() {
            gsap.to('.hero-badge', { opacity: 1, y: 0, duration: 0.8, ease: 'power3.out' });
            gsap.to('.hero-title .line span', { y: 0, duration: 1, stagger: 0.12, ease: 'power4.out', delay: 0.2 });
            gsap.to('.hero-desc', { opacity: 1, y: 0, duration: 0.8, delay: 0.6, ease: 'power3.out' });
            gsap.to('.hero-cta', { opacity: 1, y: 0, duration: 0.8, delay: 0.8, ease: 'power3.out' });
            gsap.to('.hero-features', { opacity: 1, x: 0, duration: 1, delay: 1, ease: 'power3.out' });

            // Fleet
            gsap.from('.fleet-header > *', {
                scrollTrigger: { trigger: '.fleet', start: 'top 70%' },
                opacity: 0, y: 50, duration: 1, stagger: 0.15, ease: 'power3.out'
            });

            gsap.from('.fleet-card', {
                scrollTrigger: { trigger: '.fleet-grid', start: 'top 80%' },
                opacity: 0, y: 60, duration: 0.8, stagger: 0.2, ease: 'power3.out'
            });

            // Services
            gsap.from('.services-header > *', {
                scrollTrigger: { trigger: '.services', start: 'top 70%' },
                opacity: 0, y: 50, duration: 1, stagger: 0.15, ease: 'power3.out'
            });

            gsap.from('.service-item', {
                scrollTrigger: { trigger: '.services-list', start: 'top 80%' },
                opacity: 0, x: -50, duration: 0.8, stagger: 0.12, ease: 'power3.out'
            });

            // Why us
            gsap.from('.why-us-content > *', {
                scrollTrigger: { trigger: '.why-us', start: 'top 70%' },
                opacity: 0, x: -50, duration: 1, stagger: 0.2, ease: 'power3.out'
            });

            gsap.from('.why-us-image', {
                scrollTrigger: { trigger: '.why-us', start: 'top 70%' },
                opacity: 0, x: 50, duration: 1.2, ease: 'power3.out'
            });

            // Contact
            gsap.from('.contact-header > *', {
                scrollTrigger: { trigger: '.contact', start: 'top 70%' },
                opacity: 0, y: 40, duration: 1, stagger: 0.15, ease: 'power3.out'
            });

            gsap.from('.contact-form .form-group', {
                scrollTrigger: { trigger: '.contact-form', start: 'top 80%' },
                opacity: 0, y: 30, duration: 0.8, stagger: 0.1, ease: 'power3.out'
            });
        }

        document.querySelectorAll('a[href^="#"]').forEach(anchor => {
            anchor.addEventListener('click', function(e) {
                e.preventDefault();
                const target = document.querySelector(this.getAttribute('href'));
                if (target) {
                    gsap.to(window, { duration: 1, scrollTo: target, ease: 'power3.inOut' });
                }
            });
        });
    </script>
</body>
</html>
