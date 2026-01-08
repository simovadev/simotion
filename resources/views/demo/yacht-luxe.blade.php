<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>ODYSSÉE — Location de Yachts de Luxe</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Italiana&family=Nunito+Sans:wght@200;300;400;500&display=swap" rel="stylesheet">
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        :root {
            --deep-blue: #0A1929;
            --navy: #0D2137;
            --ocean: #1A3A5C;
            --azure: #2E6B8A;
            --silver: #A8BCC8;
            --pearl: #E8EEF2;
            --white: #FFFFFF;
            --gold: #C9A962;
            --gold-light: #DEC07A;
        }

        html {
            scroll-behavior: smooth;
        }

        body {
            font-family: 'Nunito Sans', sans-serif;
            background: var(--deep-blue);
            color: var(--pearl);
            overflow-x: hidden;
            cursor: none;
        }

        /* Preloader - Wave animation */
        .preloader {
            position: fixed;
            inset: 0;
            background: var(--deep-blue);
            z-index: 10000;
            display: flex;
            align-items: center;
            justify-content: center;
            flex-direction: column;
        }

        .preloader-waves {
            width: 200px;
            height: 60px;
            position: relative;
            overflow: hidden;
        }

        .preloader-wave {
            position: absolute;
            bottom: 0;
            left: 0;
            width: 400%;
            height: 100%;
            background: url("data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' viewBox='0 0 1200 120'%3E%3Cpath fill='%23C9A962' d='M0,60 C200,120 400,0 600,60 C800,120 1000,0 1200,60 L1200,120 L0,120 Z'/%3E%3C/svg%3E") repeat-x;
            background-size: 25% 100%;
            animation: wave 3s linear infinite;
            opacity: 0.3;
        }

        .preloader-wave:nth-child(2) {
            animation-delay: -0.5s;
            opacity: 0.5;
        }

        .preloader-wave:nth-child(3) {
            animation-delay: -1s;
            opacity: 0.7;
        }

        @keyframes wave {
            0% { transform: translateX(0); }
            100% { transform: translateX(-25%); }
        }

        .preloader-text {
            font-family: 'Italiana', serif;
            font-size: 2rem;
            letter-spacing: 0.5em;
            color: var(--gold);
            margin-top: 2rem;
        }

        /* Custom Cursor - Anchor style */
        .cursor-anchor {
            width: 50px;
            height: 50px;
            border: 1px solid var(--gold);
            border-radius: 50%;
            position: fixed;
            pointer-events: none;
            z-index: 9999;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 0.8rem;
            color: var(--gold);
            transition: transform 0.3s ease, background 0.3s ease;
        }

        .cursor-anchor.active {
            transform: scale(1.3);
            background: rgba(201, 169, 98, 0.1);
        }

        .cursor-trail {
            width: 8px;
            height: 8px;
            background: var(--gold);
            border-radius: 50%;
            position: fixed;
            pointer-events: none;
            z-index: 9998;
            opacity: 0.6;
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
            background: linear-gradient(to bottom, var(--deep-blue), transparent);
        }

        .logo {
            display: flex;
            align-items: center;
            gap: 1rem;
            text-decoration: none;
        }

        .logo-icon {
            font-size: 1.75rem;
            color: var(--gold);
        }

        .logo-text {
            font-family: 'Italiana', serif;
            font-size: 1.5rem;
            letter-spacing: 0.3em;
            color: var(--white);
        }

        .header-nav {
            display: flex;
            gap: 3rem;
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
            bottom: -5px;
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
            padding: 1rem 2rem;
            background: var(--gold);
            color: var(--deep-blue);
            text-decoration: none;
            transition: background 0.4s ease;
        }

        .header-cta:hover {
            background: var(--gold-light);
        }

        /* Hero */
        .hero {
            height: 100vh;
            position: relative;
            display: flex;
            align-items: flex-end;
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
        }

        .hero-overlay {
            position: absolute;
            inset: 0;
            background: linear-gradient(to top, var(--deep-blue) 0%, transparent 40%, rgba(10, 25, 41, 0.3) 100%);
        }

        .hero-content {
            position: relative;
            z-index: 2;
            padding: 0 5rem 8rem;
            width: 100%;
        }

        .hero-tag {
            font-size: 0.65rem;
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

        .hero-tag::before {
            content: '';
            width: 50px;
            height: 1px;
            background: var(--gold);
        }

        .hero-title {
            font-family: 'Italiana', serif;
            font-size: clamp(4rem, 10vw, 8rem);
            font-weight: 400;
            line-height: 1;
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

        .hero-bottom {
            display: flex;
            justify-content: space-between;
            align-items: flex-end;
            margin-top: 4rem;
        }

        .hero-desc {
            font-size: 1rem;
            font-weight: 300;
            line-height: 2;
            color: var(--silver);
            max-width: 400px;
            opacity: 0;
            transform: translateY(30px);
        }

        .hero-stats {
            display: flex;
            gap: 4rem;
            opacity: 0;
            transform: translateY(30px);
        }

        .hero-stat {
            text-align: center;
        }

        .hero-stat-value {
            font-family: 'Italiana', serif;
            font-size: 3rem;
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

        /* Fleet Section */
        .fleet {
            padding: 10rem 5rem;
            background: var(--navy);
            position: relative;
        }

        .fleet-header {
            display: flex;
            justify-content: space-between;
            align-items: flex-end;
            margin-bottom: 6rem;
        }

        .fleet-title-group {
            max-width: 500px;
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
            font-family: 'Italiana', serif;
            font-size: clamp(2.5rem, 5vw, 4rem);
            font-weight: 400;
            letter-spacing: 0.02em;
        }

        .fleet-filter {
            display: flex;
            gap: 2rem;
        }

        .fleet-filter-btn {
            font-size: 0.65rem;
            font-weight: 300;
            letter-spacing: 0.15em;
            text-transform: uppercase;
            color: var(--silver);
            background: transparent;
            border: none;
            padding: 0.5rem 0;
            cursor: pointer;
            position: relative;
            transition: color 0.3s ease;
        }

        .fleet-filter-btn.active,
        .fleet-filter-btn:hover {
            color: var(--gold);
        }

        .fleet-filter-btn.active::after {
            content: '';
            position: absolute;
            bottom: 0;
            left: 0;
            width: 100%;
            height: 1px;
            background: var(--gold);
        }

        .fleet-showcase {
            display: flex;
            gap: 3rem;
        }

        .fleet-main {
            flex: 2;
            position: relative;
        }

        .fleet-main-image {
            width: 100%;
            aspect-ratio: 16/9;
            overflow: hidden;
            position: relative;
        }

        .fleet-main-image img {
            width: 100%;
            height: 100%;
            object-fit: cover;
            transition: transform 0.8s ease;
        }

        .fleet-main:hover .fleet-main-image img {
            transform: scale(1.05);
        }

        .fleet-main-info {
            position: absolute;
            bottom: 0;
            left: 0;
            right: 0;
            padding: 3rem;
            background: linear-gradient(to top, var(--deep-blue), transparent);
        }

        .fleet-main-class {
            font-size: 0.55rem;
            font-weight: 400;
            letter-spacing: 0.3em;
            text-transform: uppercase;
            color: var(--gold);
            margin-bottom: 0.75rem;
        }

        .fleet-main-name {
            font-family: 'Italiana', serif;
            font-size: 2.5rem;
            margin-bottom: 1.5rem;
        }

        .fleet-main-specs {
            display: flex;
            gap: 3rem;
        }

        .fleet-main-spec {
            display: flex;
            align-items: center;
            gap: 0.75rem;
            font-size: 0.75rem;
            font-weight: 300;
            color: var(--silver);
        }

        .fleet-main-spec-icon {
            color: var(--gold);
        }

        .fleet-sidebar {
            flex: 1;
            display: flex;
            flex-direction: column;
            gap: 2rem;
        }

        .fleet-sidebar-item {
            background: var(--ocean);
            padding: 2rem;
            cursor: pointer;
            transition: all 0.4s ease;
            border-left: 3px solid transparent;
        }

        .fleet-sidebar-item:hover,
        .fleet-sidebar-item.active {
            border-color: var(--gold);
            background: var(--azure);
        }

        .fleet-sidebar-class {
            font-size: 0.5rem;
            font-weight: 400;
            letter-spacing: 0.25em;
            text-transform: uppercase;
            color: var(--gold);
            margin-bottom: 0.5rem;
        }

        .fleet-sidebar-name {
            font-family: 'Italiana', serif;
            font-size: 1.25rem;
            margin-bottom: 1rem;
        }

        .fleet-sidebar-meta {
            display: flex;
            gap: 1.5rem;
            font-size: 0.65rem;
            font-weight: 300;
            color: var(--silver);
        }

        /* Destinations Section */
        .destinations {
            padding: 10rem 5rem;
            background: var(--deep-blue);
            position: relative;
            overflow: hidden;
        }

        .destinations-bg-text {
            position: absolute;
            top: 50%;
            left: 50%;
            transform: translate(-50%, -50%);
            font-family: 'Italiana', serif;
            font-size: clamp(15rem, 30vw, 40rem);
            color: rgba(255, 255, 255, 0.02);
            white-space: nowrap;
            pointer-events: none;
        }

        .destinations-header {
            text-align: center;
            margin-bottom: 6rem;
            position: relative;
            z-index: 2;
        }

        .destinations-carousel {
            display: flex;
            gap: 2rem;
            overflow-x: auto;
            padding-bottom: 2rem;
            scrollbar-width: none;
            position: relative;
            z-index: 2;
        }

        .destinations-carousel::-webkit-scrollbar {
            display: none;
        }

        .destination-card {
            flex: 0 0 350px;
            position: relative;
            cursor: pointer;
            overflow: hidden;
        }

        .destination-card-image {
            width: 100%;
            aspect-ratio: 3/4;
            overflow: hidden;
        }

        .destination-card-image img {
            width: 100%;
            height: 100%;
            object-fit: cover;
            transition: transform 0.6s ease;
        }

        .destination-card:hover .destination-card-image img {
            transform: scale(1.1);
        }

        .destination-card-overlay {
            position: absolute;
            inset: 0;
            background: linear-gradient(to top, var(--deep-blue) 0%, transparent 50%);
        }

        .destination-card-content {
            position: absolute;
            bottom: 0;
            left: 0;
            right: 0;
            padding: 2rem;
        }

        .destination-card-region {
            font-size: 0.55rem;
            font-weight: 400;
            letter-spacing: 0.3em;
            text-transform: uppercase;
            color: var(--gold);
            margin-bottom: 0.5rem;
        }

        .destination-card-name {
            font-family: 'Italiana', serif;
            font-size: 1.75rem;
            margin-bottom: 0.5rem;
        }

        .destination-card-desc {
            font-size: 0.8rem;
            font-weight: 300;
            color: var(--silver);
            line-height: 1.6;
        }

        /* Experience Section */
        .experience {
            padding: 10rem 5rem;
            background: var(--navy);
        }

        .experience-container {
            display: flex;
            gap: 6rem;
            align-items: center;
        }

        .experience-content {
            flex: 1;
        }

        .experience-features {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 2rem;
            margin-top: 4rem;
        }

        .experience-feature {
            padding: 2rem;
            background: var(--ocean);
            border-left: 2px solid var(--gold);
        }

        .experience-feature-icon {
            font-size: 2rem;
            margin-bottom: 1rem;
        }

        .experience-feature-title {
            font-family: 'Italiana', serif;
            font-size: 1.1rem;
            margin-bottom: 0.75rem;
        }

        .experience-feature-text {
            font-size: 0.85rem;
            font-weight: 300;
            color: var(--silver);
            line-height: 1.7;
        }

        .experience-image {
            flex: 1;
            position: relative;
        }

        .experience-image img {
            width: 100%;
            aspect-ratio: 3/4;
            object-fit: cover;
        }

        .experience-image::before {
            content: '';
            position: absolute;
            top: 30px;
            left: 30px;
            right: -30px;
            bottom: -30px;
            border: 1px solid var(--gold);
            z-index: -1;
        }

        /* Contact Section */
        .contact {
            padding: 10rem 5rem;
            background: var(--deep-blue);
            position: relative;
        }

        .contact-container {
            max-width: 900px;
            margin: 0 auto;
        }

        .contact-header {
            text-align: center;
            margin-bottom: 4rem;
        }

        .contact-title {
            font-family: 'Italiana', serif;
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
            font-family: 'Nunito Sans', sans-serif;
            font-size: 0.95rem;
            font-weight: 300;
            background: transparent;
            border: none;
            border-bottom: 1px solid var(--ocean);
            color: var(--pearl);
            transition: border-color 0.3s ease;
        }

        .form-select {
            cursor: pointer;
        }

        .form-select option {
            background: var(--navy);
            color: var(--pearl);
        }

        .form-input::placeholder,
        .form-textarea::placeholder {
            color: var(--azure);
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
            font-family: 'Nunito Sans', sans-serif;
            font-size: 0.7rem;
            font-weight: 400;
            letter-spacing: 0.25em;
            text-transform: uppercase;
            background: var(--gold);
            color: var(--deep-blue);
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
            background: var(--navy);
            border-top: 1px solid var(--ocean);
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
            font-family: 'Italiana', serif;
            font-size: 1.1rem;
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
            color: var(--azure);
        }

        /* Demo Badge */
        .demo-badge {
            position: fixed;
            bottom: 2rem;
            right: 2rem;
            padding: 1rem 1.5rem;
            background: var(--navy);
            border: 1px solid var(--ocean);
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
            color: var(--pearl);
        }

        /* Responsive */
        @media (max-width: 1200px) {
            .header, .hero-content, .fleet, .destinations, .experience, .contact, .footer {
                padding-left: 3rem;
                padding-right: 3rem;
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
                padding: 0 2rem 6rem;
            }

            .hero-bottom {
                flex-direction: column;
                gap: 3rem;
                align-items: flex-start;
            }

            .fleet {
                padding: 6rem 2rem;
            }

            .fleet-header {
                flex-direction: column;
                align-items: flex-start;
                gap: 2rem;
            }

            .fleet-showcase {
                flex-direction: column;
            }

            .fleet-sidebar {
                flex-direction: row;
                overflow-x: auto;
            }

            .fleet-sidebar-item {
                flex: 0 0 250px;
            }

            .destinations {
                padding: 6rem 2rem;
            }

            .experience {
                padding: 6rem 2rem;
            }

            .experience-container {
                flex-direction: column;
            }

            .experience-features {
                grid-template-columns: 1fr;
            }

            .experience-image::before {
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

            .cursor-anchor, .cursor-trail {
                display: none;
            }

            body {
                cursor: auto;
            }
        }

        @media (max-width: 640px) {
            .hero-title {
                font-size: 3rem;
            }

            .hero-stats {
                gap: 2rem;
            }

            .destination-card {
                flex: 0 0 280px;
            }
        }
    </style>
</head>
<body>
    <!-- Preloader -->
    <div class="preloader" id="preloader">
        <div class="preloader-waves">
            <div class="preloader-wave"></div>
            <div class="preloader-wave"></div>
            <div class="preloader-wave"></div>
        </div>
        <div class="preloader-text">ODYSSÉE</div>
    </div>

    <!-- Custom Cursor -->
    <div class="cursor-anchor">⚓</div>
    <div class="cursor-trail"></div>

    <!-- Header -->
    <header class="header">
        <a href="#" class="logo">
            <span class="logo-icon">⛵</span>
            <span class="logo-text">ODYSSÉE</span>
        </a>
        <nav class="header-nav">
            <a href="#fleet">Flotte</a>
            <a href="#destinations">Destinations</a>
            <a href="#experience">Expérience</a>
            <a href="#contact">Contact</a>
        </nav>
        <a href="#contact" class="header-cta">Réserver</a>
    </header>

    <!-- Hero -->
    <section class="hero">
        <div class="hero-bg">
            <img src="https://images.unsplash.com/photo-1567899378494-47b22a2ae96a?w=1920&auto=format&fit=crop&q=80" alt="Yacht de luxe">
        </div>
        <div class="hero-overlay"></div>
        <div class="hero-content">
            <div class="hero-tag">Location de Yachts d'Exception</div>
            <h1 class="hero-title">
                <span class="line"><span>Voguez vers</span></span>
                <span class="line"><span>l'extraordinaire</span></span>
            </h1>
            <div class="hero-bottom">
                <p class="hero-desc">Embarquez pour une expérience maritime unique à bord de nos yachts de prestige. Méditerranée, Caraïbes, destinations privées... Le monde vous appartient.</p>
                <div class="hero-stats">
                    <div class="hero-stat">
                        <div class="hero-stat-value">35+</div>
                        <div class="hero-stat-label">Yachts</div>
                    </div>
                    <div class="hero-stat">
                        <div class="hero-stat-value">120+</div>
                        <div class="hero-stat-label">Destinations</div>
                    </div>
                    <div class="hero-stat">
                        <div class="hero-stat-value">15</div>
                        <div class="hero-stat-label">Années</div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Fleet Section -->
    <section class="fleet" id="fleet">
        <div class="fleet-header">
            <div class="fleet-title-group">
                <span class="section-label">Notre Flotte</span>
                <h2 class="section-title">Des yachts d'exception pour chaque voyage</h2>
            </div>
            <div class="fleet-filter">
                <button class="fleet-filter-btn active">Tous</button>
                <button class="fleet-filter-btn">Motor Yacht</button>
                <button class="fleet-filter-btn">Sailing</button>
                <button class="fleet-filter-btn">Catamaran</button>
            </div>
        </div>
        <div class="fleet-showcase">
            <div class="fleet-main">
                <div class="fleet-main-image">
                    <img src="https://images.unsplash.com/photo-1605281317010-fe5ffe798166?w=1200&auto=format&fit=crop&q=80" alt="Sunseeker Predator">
                </div>
                <div class="fleet-main-info">
                    <span class="fleet-main-class">Motor Yacht</span>
                    <h3 class="fleet-main-name">Sunseeker Predator 74</h3>
                    <div class="fleet-main-specs">
                        <span class="fleet-main-spec"><span class="fleet-main-spec-icon">👥</span> 12 invités</span>
                        <span class="fleet-main-spec"><span class="fleet-main-spec-icon">🛏</span> 4 cabines</span>
                        <span class="fleet-main-spec"><span class="fleet-main-spec-icon">📏</span> 22m</span>
                        <span class="fleet-main-spec"><span class="fleet-main-spec-icon">⚡</span> 38 noeuds</span>
                    </div>
                </div>
            </div>
            <div class="fleet-sidebar">
                <div class="fleet-sidebar-item active">
                    <span class="fleet-sidebar-class">Motor Yacht</span>
                    <h4 class="fleet-sidebar-name">Sunseeker 74</h4>
                    <div class="fleet-sidebar-meta">
                        <span>12 invités</span>
                        <span>22m</span>
                    </div>
                </div>
                <div class="fleet-sidebar-item">
                    <span class="fleet-sidebar-class">Sailing Yacht</span>
                    <h4 class="fleet-sidebar-name">Oyster 825</h4>
                    <div class="fleet-sidebar-meta">
                        <span>8 invités</span>
                        <span>25m</span>
                    </div>
                </div>
                <div class="fleet-sidebar-item">
                    <span class="fleet-sidebar-class">Catamaran</span>
                    <h4 class="fleet-sidebar-name">Lagoon 620</h4>
                    <div class="fleet-sidebar-meta">
                        <span>10 invités</span>
                        <span>19m</span>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Destinations -->
    <section class="destinations" id="destinations">
        <div class="destinations-bg-text">ODYSSÉE</div>
        <div class="destinations-header">
            <span class="section-label">Destinations</span>
            <h2 class="section-title">Les plus beaux horizons vous attendent</h2>
        </div>
        <div class="destinations-carousel">
            <div class="destination-card">
                <div class="destination-card-image">
                    <img src="https://images.unsplash.com/photo-1533104816931-20fa691ff6ca?w=600&auto=format&fit=crop&q=80" alt="Côte d'Azur">
                </div>
                <div class="destination-card-overlay"></div>
                <div class="destination-card-content">
                    <span class="destination-card-region">France</span>
                    <h3 class="destination-card-name">Côte d'Azur</h3>
                    <p class="destination-card-desc">Saint-Tropez, Monaco, Cannes... Le glamour méditerranéen.</p>
                </div>
            </div>
            <div class="destination-card">
                <div class="destination-card-image">
                    <img src="https://images.unsplash.com/photo-1570077188670-e3a8d69ac5ff?w=600&auto=format&fit=crop&q=80" alt="Santorin">
                </div>
                <div class="destination-card-overlay"></div>
                <div class="destination-card-content">
                    <span class="destination-card-region">Grèce</span>
                    <h3 class="destination-card-name">Cyclades</h3>
                    <p class="destination-card-desc">Santorin, Mykonos et les îles secrètes de la mer Égée.</p>
                </div>
            </div>
            <div class="destination-card">
                <div class="destination-card-image">
                    <img src="https://images.unsplash.com/photo-1544551763-46a013bb70d5?w=600&auto=format&fit=crop&q=80" alt="Caraïbes">
                </div>
                <div class="destination-card-overlay"></div>
                <div class="destination-card-content">
                    <span class="destination-card-region">Caraïbes</span>
                    <h3 class="destination-card-name">Antilles</h3>
                    <p class="destination-card-desc">Eaux turquoises et plages de sable blanc paradisiaques.</p>
                </div>
            </div>
            <div class="destination-card">
                <div class="destination-card-image">
                    <img src="https://images.unsplash.com/photo-1518509562904-e7ef99cdcc86?w=600&auto=format&fit=crop&q=80" alt="Croatie">
                </div>
                <div class="destination-card-overlay"></div>
                <div class="destination-card-content">
                    <span class="destination-card-region">Croatie</span>
                    <h3 class="destination-card-name">Dalmatie</h3>
                    <p class="destination-card-desc">Les îles préservées de l'Adriatique et Dubrovnik.</p>
                </div>
            </div>
            <div class="destination-card">
                <div class="destination-card-image">
                    <img src="https://images.unsplash.com/photo-1514282401047-d79a71a590e8?w=600&auto=format&fit=crop&q=80" alt="Maldives">
                </div>
                <div class="destination-card-overlay"></div>
                <div class="destination-card-content">
                    <span class="destination-card-region">Océan Indien</span>
                    <h3 class="destination-card-name">Maldives</h3>
                    <p class="destination-card-desc">L'ultime évasion au cœur d'un lagon cristallin.</p>
                </div>
            </div>
        </div>
    </section>

    <!-- Experience Section -->
    <section class="experience" id="experience">
        <div class="experience-container">
            <div class="experience-content">
                <span class="section-label">L'Expérience Odyssée</span>
                <h2 class="section-title">Chaque détail compte</h2>
                <div class="experience-features">
                    <div class="experience-feature">
                        <div class="experience-feature-icon">👨‍✈️</div>
                        <h4 class="experience-feature-title">Équipage professionnel</h4>
                        <p class="experience-feature-text">Capitaine expérimenté, chef étoilé et hôtesses dédiées à votre confort.</p>
                    </div>
                    <div class="experience-feature">
                        <div class="experience-feature-icon">🍽️</div>
                        <h4 class="experience-feature-title">Gastronomie à bord</h4>
                        <p class="experience-feature-text">Menus personnalisés, cave d'exception et service de majordome.</p>
                    </div>
                    <div class="experience-feature">
                        <div class="experience-feature-icon">🏄</div>
                        <h4 class="experience-feature-title">Water toys</h4>
                        <p class="experience-feature-text">Jet-ski, paddle, plongée, seabob et tender pour vos excursions.</p>
                    </div>
                    <div class="experience-feature">
                        <div class="experience-feature-icon">🛎️</div>
                        <h4 class="experience-feature-title">Conciergerie 24/7</h4>
                        <p class="experience-feature-text">Réservations restaurants, hélicoptères, événements privés sur mesure.</p>
                    </div>
                </div>
            </div>
            <div class="experience-image">
                <img src="https://images.unsplash.com/photo-1599640842225-85d111c60e6b?w=800&auto=format&fit=crop&q=80" alt="Intérieur yacht">
            </div>
        </div>
    </section>

    <!-- Contact Section -->
    <section class="contact" id="contact">
        <div class="contact-container">
            <div class="contact-header">
                <span class="section-label">Réservation</span>
                <h2 class="contact-title">Planifiez votre croisière</h2>
                <p class="contact-subtitle">Notre équipe vous répond sous 24 heures</p>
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
                    <label class="form-label">Destination souhaitée</label>
                    <select class="form-select">
                        <option value="">Sélectionnez</option>
                        <option value="cote-azur">Côte d'Azur</option>
                        <option value="cyclades">Cyclades</option>
                        <option value="caraibes">Caraïbes</option>
                        <option value="croatie">Croatie</option>
                        <option value="maldives">Maldives</option>
                        <option value="autre">Autre destination</option>
                    </select>
                </div>
                <div class="form-group">
                    <label class="form-label">Type de yacht</label>
                    <select class="form-select">
                        <option value="">Sélectionnez</option>
                        <option value="motor">Motor Yacht</option>
                        <option value="sailing">Sailing Yacht</option>
                        <option value="catamaran">Catamaran</option>
                    </select>
                </div>
                <div class="form-group">
                    <label class="form-label">Nombre d'invités</label>
                    <input type="text" class="form-input" placeholder="Nombre de personnes">
                </div>
                <div class="form-group">
                    <label class="form-label">Dates souhaitées</label>
                    <input type="text" class="form-input" placeholder="Du ... au ...">
                </div>
                <div class="form-group full">
                    <label class="form-label">Vos souhaits particuliers</label>
                    <textarea class="form-textarea" placeholder="Décrivez votre croisière idéale..."></textarea>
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
                <span class="footer-logo-icon">⛵</span>
                <span class="footer-logo-text">ODYSSÉE</span>
            </div>
            <div class="footer-links">
                <a href="#fleet">Flotte</a>
                <a href="#destinations">Destinations</a>
                <a href="#experience">Expérience</a>
                <a href="#contact">Contact</a>
            </div>
            <span class="footer-copy">© 2024 ODYSSÉE — Yachts de Prestige</span>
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
            delay: 2.5,
            ease: 'power2.out',
            onComplete: () => {
                document.querySelector('.preloader').style.display = 'none';
                initPage();
            }
        });

        // Custom cursor
        const cursorAnchor = document.querySelector('.cursor-anchor');
        const cursorTrail = document.querySelector('.cursor-trail');
        let mouseX = 0, mouseY = 0;
        let anchorX = 0, anchorY = 0;
        let trailX = 0, trailY = 0;

        document.addEventListener('mousemove', (e) => {
            mouseX = e.clientX;
            mouseY = e.clientY;
        });

        gsap.ticker.add(() => {
            anchorX += (mouseX - anchorX) * 0.12;
            anchorY += (mouseY - anchorY) * 0.12;
            trailX += (mouseX - trailX) * 0.08;
            trailY += (mouseY - trailY) * 0.08;

            gsap.set(cursorAnchor, { x: anchorX - 25, y: anchorY - 25 });
            gsap.set(cursorTrail, { x: trailX - 4, y: trailY - 4 });
        });

        document.querySelectorAll('a, button, .fleet-main, .fleet-sidebar-item, .destination-card').forEach(el => {
            el.addEventListener('mouseenter', () => cursorAnchor.classList.add('active'));
            el.addEventListener('mouseleave', () => cursorAnchor.classList.remove('active'));
        });

        function initPage() {
            gsap.to('.hero-tag', { opacity: 1, y: 0, duration: 0.8, ease: 'power3.out' });
            gsap.to('.hero-title .line span', { y: 0, duration: 1.2, stagger: 0.12, ease: 'power4.out', delay: 0.2 });
            gsap.to('.hero-desc', { opacity: 1, y: 0, duration: 0.8, delay: 0.7, ease: 'power3.out' });
            gsap.to('.hero-stats', { opacity: 1, y: 0, duration: 0.8, delay: 0.9, ease: 'power3.out' });

            // Hero parallax
            gsap.to('.hero-bg img', {
                scrollTrigger: { trigger: '.hero', start: 'top top', end: 'bottom top', scrub: 1 },
                y: 150, scale: 1.1
            });

            // Fleet
            gsap.from('.fleet-header > *', {
                scrollTrigger: { trigger: '.fleet', start: 'top 70%' },
                opacity: 0, y: 50, duration: 1, stagger: 0.15, ease: 'power3.out'
            });

            gsap.from('.fleet-main', {
                scrollTrigger: { trigger: '.fleet-showcase', start: 'top 80%' },
                opacity: 0, x: -80, duration: 1.2, ease: 'power3.out'
            });

            gsap.from('.fleet-sidebar-item', {
                scrollTrigger: { trigger: '.fleet-sidebar', start: 'top 80%' },
                opacity: 0, x: 50, duration: 0.8, stagger: 0.15, ease: 'power3.out'
            });

            // Destinations
            gsap.from('.destinations-header > *', {
                scrollTrigger: { trigger: '.destinations', start: 'top 70%' },
                opacity: 0, y: 50, duration: 1, stagger: 0.15, ease: 'power3.out'
            });

            gsap.from('.destination-card', {
                scrollTrigger: { trigger: '.destinations-carousel', start: 'top 80%' },
                opacity: 0, y: 60, duration: 0.8, stagger: 0.12, ease: 'power3.out'
            });

            gsap.to('.destinations-bg-text', {
                scrollTrigger: { trigger: '.destinations', start: 'top bottom', end: 'bottom top', scrub: 1 },
                x: -150
            });

            // Experience
            gsap.from('.experience-content > *', {
                scrollTrigger: { trigger: '.experience', start: 'top 70%' },
                opacity: 0, x: -50, duration: 1, stagger: 0.2, ease: 'power3.out'
            });

            gsap.from('.experience-feature', {
                scrollTrigger: { trigger: '.experience-features', start: 'top 80%' },
                opacity: 0, y: 40, duration: 0.8, stagger: 0.12, ease: 'power3.out'
            });

            gsap.from('.experience-image', {
                scrollTrigger: { trigger: '.experience', start: 'top 70%' },
                opacity: 0, x: 50, duration: 1.2, ease: 'power3.out'
            });

            // Contact
            gsap.from('.contact-header > *', {
                scrollTrigger: { trigger: '.contact', start: 'top 70%' },
                opacity: 0, y: 40, duration: 1, stagger: 0.15, ease: 'power3.out'
            });

            gsap.from('.contact-form .form-group', {
                scrollTrigger: { trigger: '.contact-form', start: 'top 80%' },
                opacity: 0, y: 30, duration: 0.8, stagger: 0.08, ease: 'power3.out'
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
