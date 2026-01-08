<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>ALTITUDE — Aviation Privée</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Cinzel:wght@400;500;600;700&family=Montserrat:wght@200;300;400;500&display=swap" rel="stylesheet">
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        :root {
            --midnight: #0A1628;
            --navy: #1A2744;
            --slate: #2D3E5C;
            --silver: #B8C5D6;
            --platinum: #E8ECF2;
            --gold: #D4AF37;
            --gold-light: #E8C961;
            --white: #FFFFFF;
        }

        html {
            scroll-behavior: smooth;
        }

        body {
            font-family: 'Montserrat', sans-serif;
            background: var(--midnight);
            color: var(--platinum);
            overflow-x: hidden;
            cursor: none;
        }

        /* Preloader - Horizon line with plane */
        .preloader {
            position: fixed;
            inset: 0;
            background: var(--midnight);
            z-index: 10000;
            display: flex;
            align-items: center;
            justify-content: center;
            flex-direction: column;
        }

        .preloader-horizon {
            width: 300px;
            height: 1px;
            background: linear-gradient(90deg, transparent, var(--gold), transparent);
            position: relative;
            overflow: visible;
        }

        .preloader-plane {
            position: absolute;
            top: 50%;
            left: -50px;
            transform: translateY(-50%);
            font-size: 1.5rem;
            color: var(--gold);
            animation: flyAcross 2s ease-in-out forwards;
        }

        @keyframes flyAcross {
            0% { left: -50px; opacity: 0; }
            20% { opacity: 1; }
            80% { opacity: 1; }
            100% { left: 350px; opacity: 0; }
        }

        .preloader-text {
            font-family: 'Cinzel', serif;
            font-size: 0.8rem;
            letter-spacing: 1em;
            text-transform: uppercase;
            color: var(--silver);
            margin-top: 3rem;
            opacity: 0;
            animation: fadeIn 1s ease 0.5s forwards;
        }

        @keyframes fadeIn {
            to { opacity: 1; }
        }

        /* Custom Cursor */
        .cursor-outer {
            width: 40px;
            height: 40px;
            border: 1px solid var(--gold);
            border-radius: 50%;
            position: fixed;
            pointer-events: none;
            z-index: 9999;
            transition: transform 0.3s ease, border-color 0.3s ease;
        }

        .cursor-outer.active {
            transform: scale(1.5);
            border-color: var(--gold-light);
        }

        .cursor-inner {
            width: 6px;
            height: 6px;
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
            padding: 2rem 6rem;
            display: flex;
            justify-content: space-between;
            align-items: center;
            background: linear-gradient(to bottom, var(--midnight), transparent);
        }

        .logo {
            display: flex;
            align-items: center;
            gap: 1rem;
            text-decoration: none;
        }

        .logo-icon {
            font-size: 1.5rem;
            color: var(--gold);
        }

        .logo-text {
            font-family: 'Cinzel', serif;
            font-size: 1.25rem;
            font-weight: 500;
            letter-spacing: 0.4em;
            color: var(--platinum);
        }

        .header-nav {
            display: flex;
            gap: 4rem;
        }

        .header-nav a {
            font-size: 0.7rem;
            font-weight: 300;
            letter-spacing: 0.2em;
            text-transform: uppercase;
            color: var(--silver);
            text-decoration: none;
            position: relative;
            transition: color 0.3s ease;
        }

        .header-nav a::after {
            content: '';
            position: absolute;
            bottom: -8px;
            left: 0;
            width: 0;
            height: 1px;
            background: var(--gold);
            transition: width 0.4s ease;
        }

        .header-nav a:hover {
            color: var(--gold);
        }

        .header-nav a:hover::after {
            width: 100%;
        }

        .header-cta {
            font-size: 0.65rem;
            font-weight: 400;
            letter-spacing: 0.2em;
            text-transform: uppercase;
            padding: 1rem 2.5rem;
            background: transparent;
            border: 1px solid var(--gold);
            color: var(--gold);
            text-decoration: none;
            transition: all 0.4s ease;
        }

        .header-cta:hover {
            background: var(--gold);
            color: var(--midnight);
        }

        /* Hero - Full immersive */
        .hero {
            height: 100vh;
            position: relative;
            display: flex;
            align-items: center;
            overflow: hidden;
        }

        .hero-video-container {
            position: absolute;
            inset: 0;
            z-index: 0;
        }

        .hero-video-container img {
            width: 100%;
            height: 100%;
            object-fit: cover;
            filter: brightness(0.4);
        }

        .hero-overlay {
            position: absolute;
            inset: 0;
            background: linear-gradient(135deg, rgba(10, 22, 40, 0.8) 0%, transparent 50%, rgba(10, 22, 40, 0.6) 100%);
            z-index: 1;
        }

        .hero-content {
            position: relative;
            z-index: 2;
            padding: 0 6rem;
            max-width: 800px;
        }

        .hero-label {
            font-size: 0.7rem;
            font-weight: 300;
            letter-spacing: 0.5em;
            text-transform: uppercase;
            color: var(--gold);
            margin-bottom: 2rem;
            display: flex;
            align-items: center;
            gap: 1.5rem;
            opacity: 0;
            transform: translateY(20px);
        }

        .hero-label::before {
            content: '';
            width: 60px;
            height: 1px;
            background: var(--gold);
        }

        .hero-title {
            font-family: 'Cinzel', serif;
            font-size: clamp(3.5rem, 8vw, 6rem);
            font-weight: 400;
            line-height: 1.1;
            letter-spacing: 0.05em;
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

        .hero-subtitle {
            font-size: 1rem;
            font-weight: 300;
            line-height: 2;
            color: var(--silver);
            max-width: 500px;
            opacity: 0;
            transform: translateY(30px);
        }

        .hero-stats {
            position: absolute;
            right: 6rem;
            bottom: 15%;
            z-index: 2;
            display: flex;
            flex-direction: column;
            gap: 3rem;
            opacity: 0;
            transform: translateX(50px);
        }

        .hero-stat {
            text-align: right;
        }

        .hero-stat-value {
            font-family: 'Cinzel', serif;
            font-size: 3rem;
            font-weight: 400;
            color: var(--gold);
            line-height: 1;
        }

        .hero-stat-label {
            font-size: 0.6rem;
            font-weight: 300;
            letter-spacing: 0.2em;
            text-transform: uppercase;
            color: var(--silver);
            margin-top: 0.5rem;
        }

        .hero-scroll {
            position: absolute;
            bottom: 4rem;
            left: 6rem;
            z-index: 2;
            display: flex;
            align-items: center;
            gap: 1.5rem;
            opacity: 0;
        }

        .hero-scroll-line {
            width: 80px;
            height: 1px;
            background: var(--slate);
            position: relative;
            overflow: hidden;
        }

        .hero-scroll-line::after {
            content: '';
            position: absolute;
            top: 0;
            left: -100%;
            width: 50%;
            height: 100%;
            background: var(--gold);
            animation: scrollLine 2s ease infinite;
        }

        @keyframes scrollLine {
            0% { left: -50%; }
            100% { left: 100%; }
        }

        .hero-scroll-text {
            font-size: 0.6rem;
            font-weight: 300;
            letter-spacing: 0.3em;
            text-transform: uppercase;
            color: var(--silver);
        }

        /* Fleet Section */
        .fleet {
            padding: 12rem 6rem;
            position: relative;
            background: linear-gradient(to bottom, var(--midnight), var(--navy));
        }

        .fleet-header {
            display: flex;
            justify-content: space-between;
            align-items: flex-end;
            margin-bottom: 6rem;
        }

        .fleet-title-group {
            max-width: 600px;
        }

        .section-label {
            font-size: 0.65rem;
            font-weight: 400;
            letter-spacing: 0.4em;
            text-transform: uppercase;
            color: var(--gold);
            margin-bottom: 1.5rem;
        }

        .section-title {
            font-family: 'Cinzel', serif;
            font-size: clamp(2.5rem, 5vw, 4rem);
            font-weight: 400;
            line-height: 1.2;
            letter-spacing: 0.02em;
        }

        .fleet-nav {
            display: flex;
            gap: 1rem;
        }

        .fleet-nav-btn {
            width: 60px;
            height: 60px;
            border: 1px solid var(--slate);
            background: transparent;
            color: var(--silver);
            font-size: 1.25rem;
            cursor: pointer;
            transition: all 0.4s ease;
        }

        .fleet-nav-btn:hover {
            background: var(--gold);
            border-color: var(--gold);
            color: var(--midnight);
        }

        .fleet-showcase {
            position: relative;
        }

        .fleet-item {
            display: flex;
            gap: 6rem;
            align-items: center;
        }

        .fleet-image {
            flex: 0 0 55%;
            position: relative;
            overflow: hidden;
        }

        .fleet-image img {
            width: 100%;
            aspect-ratio: 16/9;
            object-fit: cover;
            filter: brightness(0.9);
            transition: transform 0.8s ease;
        }

        .fleet-image:hover img {
            transform: scale(1.05);
        }

        .fleet-image::after {
            content: '';
            position: absolute;
            inset: 0;
            border: 1px solid var(--gold);
            opacity: 0.3;
            transform: translate(20px, 20px);
            transition: transform 0.4s ease;
        }

        .fleet-image:hover::after {
            transform: translate(30px, 30px);
        }

        .fleet-info {
            flex: 1;
        }

        .fleet-category {
            font-size: 0.6rem;
            font-weight: 400;
            letter-spacing: 0.3em;
            text-transform: uppercase;
            color: var(--gold);
            margin-bottom: 1rem;
        }

        .fleet-name {
            font-family: 'Cinzel', serif;
            font-size: 2.5rem;
            font-weight: 400;
            letter-spacing: 0.05em;
            margin-bottom: 1.5rem;
        }

        .fleet-desc {
            font-size: 0.95rem;
            font-weight: 300;
            line-height: 2;
            color: var(--silver);
            margin-bottom: 3rem;
        }

        .fleet-specs {
            display: flex;
            gap: 3rem;
            margin-bottom: 3rem;
        }

        .fleet-spec {
            text-align: center;
        }

        .fleet-spec-value {
            font-family: 'Cinzel', serif;
            font-size: 1.75rem;
            color: var(--gold);
            margin-bottom: 0.5rem;
        }

        .fleet-spec-label {
            font-size: 0.55rem;
            font-weight: 300;
            letter-spacing: 0.2em;
            text-transform: uppercase;
            color: var(--silver);
        }

        .fleet-cta {
            display: inline-flex;
            align-items: center;
            gap: 1rem;
            font-size: 0.7rem;
            font-weight: 400;
            letter-spacing: 0.2em;
            text-transform: uppercase;
            color: var(--gold);
            text-decoration: none;
            padding-bottom: 0.5rem;
            border-bottom: 1px solid var(--gold);
            transition: gap 0.4s ease;
        }

        .fleet-cta:hover {
            gap: 2rem;
        }

        /* Services Section */
        .services {
            padding: 12rem 6rem;
            background: var(--navy);
            position: relative;
            overflow: hidden;
        }

        .services-bg-text {
            position: absolute;
            top: 50%;
            left: 50%;
            transform: translate(-50%, -50%);
            font-family: 'Cinzel', serif;
            font-size: clamp(15rem, 30vw, 40rem);
            font-weight: 400;
            color: rgba(255, 255, 255, 0.02);
            white-space: nowrap;
            pointer-events: none;
            letter-spacing: 0.1em;
        }

        .services-header {
            text-align: center;
            margin-bottom: 6rem;
            position: relative;
            z-index: 2;
        }

        .services-grid {
            display: flex;
            gap: 0;
            position: relative;
            z-index: 2;
        }

        .service-card {
            flex: 1;
            padding: 4rem 3rem;
            border-left: 1px solid var(--slate);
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
            background: linear-gradient(to top, var(--gold), transparent);
            opacity: 0.1;
            transition: height 0.5s ease;
        }

        .service-card:hover::before {
            height: 100%;
        }

        .service-icon {
            font-size: 3rem;
            margin-bottom: 2rem;
            color: var(--gold);
            position: relative;
            z-index: 1;
        }

        .service-name {
            font-family: 'Cinzel', serif;
            font-size: 1.25rem;
            font-weight: 400;
            letter-spacing: 0.1em;
            margin-bottom: 1.5rem;
            position: relative;
            z-index: 1;
        }

        .service-desc {
            font-size: 0.85rem;
            font-weight: 300;
            line-height: 1.9;
            color: var(--silver);
            position: relative;
            z-index: 1;
        }

        /* Experience Section */
        .experience {
            padding: 0;
            display: flex;
            min-height: 100vh;
        }

        .experience-image {
            flex: 0 0 50%;
            position: relative;
            overflow: hidden;
        }

        .experience-image img {
            width: 100%;
            height: 100%;
            object-fit: cover;
            filter: brightness(0.8);
        }

        .experience-content {
            flex: 0 0 50%;
            background: var(--midnight);
            padding: 8rem 6rem;
            display: flex;
            flex-direction: column;
            justify-content: center;
        }

        .experience-features {
            margin-top: 4rem;
        }

        .experience-feature {
            padding: 2rem 0;
            border-bottom: 1px solid var(--slate);
            display: flex;
            align-items: center;
            gap: 2rem;
        }

        .experience-feature-icon {
            width: 60px;
            height: 60px;
            border: 1px solid var(--gold);
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 1.25rem;
            color: var(--gold);
            flex-shrink: 0;
        }

        .experience-feature-text h4 {
            font-family: 'Cinzel', serif;
            font-size: 1rem;
            font-weight: 400;
            letter-spacing: 0.1em;
            margin-bottom: 0.5rem;
        }

        .experience-feature-text p {
            font-size: 0.85rem;
            font-weight: 300;
            color: var(--silver);
            line-height: 1.6;
        }

        /* Contact Section */
        .contact {
            padding: 12rem 6rem;
            background: linear-gradient(to bottom, var(--midnight), var(--navy));
            position: relative;
        }

        .contact-container {
            max-width: 1000px;
            margin: 0 auto;
        }

        .contact-header {
            text-align: center;
            margin-bottom: 5rem;
        }

        .contact-title {
            font-family: 'Cinzel', serif;
            font-size: clamp(2.5rem, 5vw, 4rem);
            font-weight: 400;
            margin-bottom: 1rem;
        }

        .contact-subtitle {
            font-size: 1rem;
            font-weight: 300;
            color: var(--silver);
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
            font-size: 0.6rem;
            font-weight: 400;
            letter-spacing: 0.25em;
            text-transform: uppercase;
            color: var(--gold);
            margin-bottom: 1rem;
        }

        .form-input,
        .form-select,
        .form-textarea {
            width: 100%;
            padding: 1.25rem 0;
            font-family: 'Montserrat', sans-serif;
            font-size: 0.95rem;
            font-weight: 300;
            background: transparent;
            border: none;
            border-bottom: 1px solid var(--slate);
            color: var(--platinum);
            transition: border-color 0.3s ease;
        }

        .form-select {
            cursor: pointer;
        }

        .form-select option {
            background: var(--navy);
            color: var(--platinum);
        }

        .form-input::placeholder,
        .form-textarea::placeholder {
            color: var(--slate);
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
            font-family: 'Montserrat', sans-serif;
            font-size: 0.7rem;
            font-weight: 400;
            letter-spacing: 0.3em;
            text-transform: uppercase;
            background: var(--gold);
            color: var(--midnight);
            border: none;
            cursor: pointer;
            transition: all 0.4s ease;
        }

        .form-submit button:hover {
            background: var(--gold-light);
        }

        /* Footer */
        .footer {
            padding: 4rem 6rem;
            background: var(--midnight);
            border-top: 1px solid var(--slate);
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

        .footer-logo-icon {
            font-size: 1.25rem;
            color: var(--gold);
        }

        .footer-logo-text {
            font-family: 'Cinzel', serif;
            font-size: 1rem;
            letter-spacing: 0.3em;
        }

        .footer-links {
            display: flex;
            gap: 3rem;
        }

        .footer-links a {
            font-size: 0.65rem;
            font-weight: 300;
            letter-spacing: 0.15em;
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
            color: var(--slate);
        }

        /* Demo Badge */
        .demo-badge {
            position: fixed;
            bottom: 2rem;
            right: 2rem;
            padding: 1rem 1.5rem;
            background: var(--navy);
            border: 1px solid var(--slate);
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
        @media (max-width: 1200px) {
            .header, .hero-content, .fleet, .services, .experience-content, .contact, .footer {
                padding-left: 4rem;
                padding-right: 4rem;
            }

            .hero-stats {
                right: 4rem;
            }

            .hero-scroll {
                left: 4rem;
            }
        }

        @media (max-width: 1024px) {
            .header {
                padding: 1.5rem 2rem;
            }

            .header-nav {
                display: none;
            }

            .hero-content {
                padding: 0 2rem;
            }

            .hero-stats {
                display: none;
            }

            .hero-scroll {
                left: 2rem;
            }

            .fleet {
                padding: 8rem 2rem;
            }

            .fleet-item {
                flex-direction: column;
                gap: 3rem;
            }

            .fleet-image {
                flex: none;
                width: 100%;
            }

            .services {
                padding: 8rem 2rem;
            }

            .services-grid {
                flex-direction: column;
            }

            .service-card {
                border-left: none;
                border-top: 1px solid var(--slate);
            }

            .service-card:first-child {
                border-top: none;
            }

            .experience {
                flex-direction: column;
            }

            .experience-image {
                height: 50vh;
            }

            .experience-content {
                padding: 4rem 2rem;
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

            .cursor-outer, .cursor-inner {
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

            .fleet-specs {
                flex-wrap: wrap;
                gap: 2rem;
            }

            .fleet-spec {
                flex: 0 0 calc(50% - 1rem);
            }
        }
    </style>
</head>
<body>
    <!-- Preloader -->
    <div class="preloader" id="preloader">
        <div class="preloader-horizon">
            <span class="preloader-plane">✈</span>
        </div>
        <div class="preloader-text">Altitude</div>
    </div>

    <!-- Custom Cursor -->
    <div class="cursor-outer"></div>
    <div class="cursor-inner"></div>

    <!-- Header -->
    <header class="header">
        <a href="#" class="logo">
            <span class="logo-icon">✈</span>
            <span class="logo-text">ALTITUDE</span>
        </a>
        <nav class="header-nav">
            <a href="#fleet">Flotte</a>
            <a href="#services">Services</a>
            <a href="#experience">Expérience</a>
            <a href="#contact">Contact</a>
        </nav>
        <a href="#contact" class="header-cta">Réserver</a>
    </header>

    <!-- Hero -->
    <section class="hero">
        <div class="hero-video-container">
            <img src="https://images.unsplash.com/photo-1540962351504-03099e0a754b?w=1920&auto=format&fit=crop&q=80" alt="Avion privé">
        </div>
        <div class="hero-overlay"></div>
        <div class="hero-content">
            <div class="hero-label">Aviation Privée de Prestige</div>
            <h1 class="hero-title">
                <span class="line"><span>L'excellence</span></span>
                <span class="line"><span>prend son envol</span></span>
            </h1>
            <p class="hero-subtitle">Voyagez sans compromis. Notre flotte d'avions privés et nos services sur mesure redéfinissent l'art du voyage aérien d'exception.</p>
        </div>
        <div class="hero-stats">
            <div class="hero-stat">
                <div class="hero-stat-value">25+</div>
                <div class="hero-stat-label">Appareils</div>
            </div>
            <div class="hero-stat">
                <div class="hero-stat-value">500+</div>
                <div class="hero-stat-label">Destinations</div>
            </div>
            <div class="hero-stat">
                <div class="hero-stat-value">24/7</div>
                <div class="hero-stat-label">Disponibilité</div>
            </div>
        </div>
        <div class="hero-scroll">
            <div class="hero-scroll-line"></div>
            <span class="hero-scroll-text">Découvrir</span>
        </div>
    </section>

    <!-- Fleet Section -->
    <section class="fleet" id="fleet">
        <div class="fleet-header">
            <div class="fleet-title-group">
                <span class="section-label">Notre Flotte</span>
                <h2 class="section-title">Des appareils d'exception pour chaque mission</h2>
            </div>
            <div class="fleet-nav">
                <button class="fleet-nav-btn">←</button>
                <button class="fleet-nav-btn">→</button>
            </div>
        </div>
        <div class="fleet-showcase">
            <div class="fleet-item">
                <div class="fleet-image">
                    <img src="https://images.unsplash.com/photo-1569629743817-70d8db6c323b?w=1000&auto=format&fit=crop&q=80" alt="Gulfstream G650">
                </div>
                <div class="fleet-info">
                    <span class="fleet-category">Long Courrier</span>
                    <h3 class="fleet-name">Gulfstream G650</h3>
                    <p class="fleet-desc">Le summum de l'aviation d'affaires. Capable de relier Paris à Tokyo sans escale, le G650 offre un espace cabine inégalé et des performances exceptionnelles.</p>
                    <div class="fleet-specs">
                        <div class="fleet-spec">
                            <div class="fleet-spec-value">19</div>
                            <span class="fleet-spec-label">Passagers</span>
                        </div>
                        <div class="fleet-spec">
                            <div class="fleet-spec-value">13 000</div>
                            <span class="fleet-spec-label">KM Autonomie</span>
                        </div>
                        <div class="fleet-spec">
                            <div class="fleet-spec-value">Mach 0.925</div>
                            <span class="fleet-spec-label">Vitesse Max</span>
                        </div>
                    </div>
                    <a href="#contact" class="fleet-cta">
                        <span>Réserver cet appareil</span>
                        <span>→</span>
                    </a>
                </div>
            </div>
        </div>
    </section>

    <!-- Services Section -->
    <section class="services" id="services">
        <div class="services-bg-text">SERVICES</div>
        <div class="services-header">
            <span class="section-label">Nos Services</span>
            <h2 class="section-title">Une expérience sans égale</h2>
        </div>
        <div class="services-grid">
            <div class="service-card">
                <div class="service-icon">🛫</div>
                <h3 class="service-name">Vols à la demande</h3>
                <p class="service-desc">Décollez quand vous le souhaitez, vers la destination de votre choix. Flexibilité totale et réactivité immédiate.</p>
            </div>
            <div class="service-card">
                <div class="service-icon">🌍</div>
                <h3 class="service-name">Conciergerie mondiale</h3>
                <p class="service-desc">Transferts, hébergements, restaurants... Notre équipe orchestre chaque détail de votre voyage.</p>
            </div>
            <div class="service-card">
                <div class="service-icon">👔</div>
                <h3 class="service-name">Voyages d'affaires</h3>
                <p class="service-desc">Configurations business avec connectivité haut débit, salles de réunion aéroportuaires et discrétion absolue.</p>
            </div>
            <div class="service-card">
                <div class="service-icon">✨</div>
                <h3 class="service-name">Événements exclusifs</h3>
                <p class="service-desc">Mariages, anniversaires, incentives... Créez des moments inoubliables à 40 000 pieds d'altitude.</p>
            </div>
        </div>
    </section>

    <!-- Experience Section -->
    <section class="experience" id="experience">
        <div class="experience-image">
            <img src="https://images.unsplash.com/photo-1540339832862-474599807836?w=1000&auto=format&fit=crop&q=80" alt="Intérieur luxueux">
        </div>
        <div class="experience-content">
            <span class="section-label">L'Expérience Altitude</span>
            <h2 class="section-title">Le luxe dans les moindres détails</h2>
            <div class="experience-features">
                <div class="experience-feature">
                    <div class="experience-feature-icon">🍾</div>
                    <div class="experience-feature-text">
                        <h4>Gastronomie à bord</h4>
                        <p>Menus conçus par des chefs étoilés, cave exceptionnelle et service de majordome personnel.</p>
                    </div>
                </div>
                <div class="experience-feature">
                    <div class="experience-feature-icon">🛏️</div>
                    <div class="experience-feature-text">
                        <h4>Cabines privatives</h4>
                        <p>Suites avec lits king-size, douches spa et isolation phonique parfaite pour un repos optimal.</p>
                    </div>
                </div>
                <div class="experience-feature">
                    <div class="experience-feature-icon">🎬</div>
                    <div class="experience-feature-text">
                        <h4>Divertissement premium</h4>
                        <p>Écrans 4K, système audio Bang & Olufsen et catalogue de films en avant-première.</p>
                    </div>
                </div>
                <div class="experience-feature">
                    <div class="experience-feature-icon">📡</div>
                    <div class="experience-feature-text">
                        <h4>Connectivité totale</h4>
                        <p>WiFi haut débit par satellite, visioconférence HD et bureau volant entièrement équipé.</p>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Contact Section -->
    <section class="contact" id="contact">
        <div class="contact-container">
            <div class="contact-header">
                <span class="section-label">Contactez-nous</span>
                <h2 class="contact-title">Planifiez votre vol</h2>
                <p class="contact-subtitle">Notre équipe vous répond sous 2 heures, 24h/24</p>
            </div>
            <form class="contact-form">
                <div class="form-group">
                    <label class="form-label">Nom complet</label>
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
                    <label class="form-label">Type de vol</label>
                    <select class="form-select">
                        <option value="">Sélectionnez</option>
                        <option value="business">Voyage d'affaires</option>
                        <option value="leisure">Voyage de loisirs</option>
                        <option value="event">Événement spécial</option>
                        <option value="group">Vol groupe</option>
                    </select>
                </div>
                <div class="form-group">
                    <label class="form-label">Départ</label>
                    <input type="text" class="form-input" placeholder="Ville ou aéroport">
                </div>
                <div class="form-group">
                    <label class="form-label">Destination</label>
                    <input type="text" class="form-input" placeholder="Ville ou aéroport">
                </div>
                <div class="form-group full">
                    <label class="form-label">Précisions</label>
                    <textarea class="form-textarea" placeholder="Nombre de passagers, dates souhaitées, exigences particulières..."></textarea>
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
                <span class="footer-logo-icon">✈</span>
                <span class="footer-logo-text">ALTITUDE</span>
            </div>
            <div class="footer-links">
                <a href="#fleet">Flotte</a>
                <a href="#services">Services</a>
                <a href="#experience">Expérience</a>
                <a href="#contact">Contact</a>
            </div>
            <span class="footer-copy">© 2024 ALTITUDE — Aviation Privée de Prestige</span>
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
        const preloaderTl = gsap.timeline({
            onComplete: initPage
        });

        preloaderTl
            .to('.preloader', {
                opacity: 0,
                duration: 0.8,
                delay: 2.5,
                ease: 'power2.out'
            })
            .set('.preloader', { display: 'none' });

        // Custom cursor
        const cursorOuter = document.querySelector('.cursor-outer');
        const cursorInner = document.querySelector('.cursor-inner');
        let mouseX = 0, mouseY = 0;
        let outerX = 0, outerY = 0;
        let innerX = 0, innerY = 0;

        document.addEventListener('mousemove', (e) => {
            mouseX = e.clientX;
            mouseY = e.clientY;
        });

        gsap.ticker.add(() => {
            outerX += (mouseX - outerX) * 0.12;
            outerY += (mouseY - outerY) * 0.12;
            innerX += (mouseX - innerX) * 0.25;
            innerY += (mouseY - innerY) * 0.25;

            gsap.set(cursorOuter, { x: outerX - 20, y: outerY - 20 });
            gsap.set(cursorInner, { x: innerX - 3, y: innerY - 3 });
        });

        // Cursor hover
        document.querySelectorAll('a, button, .fleet-image, .service-card').forEach(el => {
            el.addEventListener('mouseenter', () => cursorOuter.classList.add('active'));
            el.addEventListener('mouseleave', () => cursorOuter.classList.remove('active'));
        });

        function initPage() {
            // Hero animations
            gsap.to('.hero-label', {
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

            gsap.to('.hero-stats', {
                opacity: 1,
                x: 0,
                duration: 1,
                delay: 1,
                ease: 'power3.out'
            });

            gsap.to('.hero-scroll', {
                opacity: 1,
                duration: 0.8,
                delay: 1.2
            });

            // Hero parallax
            gsap.to('.hero-video-container img', {
                scrollTrigger: {
                    trigger: '.hero',
                    start: 'top top',
                    end: 'bottom top',
                    scrub: 1
                },
                y: 150,
                scale: 1.1
            });

            // Fleet section
            gsap.from('.fleet-header > *', {
                scrollTrigger: {
                    trigger: '.fleet',
                    start: 'top 70%'
                },
                opacity: 0,
                y: 50,
                duration: 1,
                stagger: 0.2,
                ease: 'power3.out'
            });

            gsap.from('.fleet-image', {
                scrollTrigger: {
                    trigger: '.fleet-showcase',
                    start: 'top 70%'
                },
                opacity: 0,
                x: -100,
                duration: 1.2,
                ease: 'power3.out'
            });

            gsap.from('.fleet-info > *', {
                scrollTrigger: {
                    trigger: '.fleet-info',
                    start: 'top 80%'
                },
                opacity: 0,
                y: 30,
                duration: 0.8,
                stagger: 0.1,
                ease: 'power3.out'
            });

            // Services section
            gsap.from('.services-header > *', {
                scrollTrigger: {
                    trigger: '.services',
                    start: 'top 70%'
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
                    start: 'top 80%'
                },
                opacity: 0,
                y: 50,
                duration: 0.8,
                stagger: 0.15,
                ease: 'power3.out'
            });

            // Background text parallax
            gsap.to('.services-bg-text', {
                scrollTrigger: {
                    trigger: '.services',
                    start: 'top bottom',
                    end: 'bottom top',
                    scrub: 1
                },
                x: -200
            });

            // Experience section
            gsap.from('.experience-content > *', {
                scrollTrigger: {
                    trigger: '.experience-content',
                    start: 'top 70%'
                },
                opacity: 0,
                x: 50,
                duration: 1,
                stagger: 0.2,
                ease: 'power3.out'
            });

            gsap.from('.experience-feature', {
                scrollTrigger: {
                    trigger: '.experience-features',
                    start: 'top 80%'
                },
                opacity: 0,
                x: 30,
                duration: 0.8,
                stagger: 0.15,
                ease: 'power3.out'
            });

            // Experience image parallax
            gsap.to('.experience-image img', {
                scrollTrigger: {
                    trigger: '.experience',
                    start: 'top bottom',
                    end: 'bottom top',
                    scrub: 1
                },
                y: -100
            });

            // Contact section
            gsap.from('.contact-header > *', {
                scrollTrigger: {
                    trigger: '.contact',
                    start: 'top 70%'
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
                    start: 'top 80%'
                },
                opacity: 0,
                y: 30,
                duration: 0.8,
                stagger: 0.1,
                ease: 'power3.out'
            });
        }

        // Smooth scroll
        document.querySelectorAll('a[href^="#"]').forEach(anchor => {
            anchor.addEventListener('click', function(e) {
                e.preventDefault();
                const target = document.querySelector(this.getAttribute('href'));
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
