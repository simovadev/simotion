<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>VROOM - Location Automobile Premium</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Bebas+Neue&family=Inter:wght@300;400;500&display=swap" rel="stylesheet">
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        :root {
            --white: #ffffff;
            --off-white: #fafafa;
            --light: #f0f0f0;
            --gray: #888888;
            --dark: #1a1a1a;
            --black: #000000;
            --accent: #ff4d4d;
        }

        html {
            scroll-behavior: smooth;
        }

        body {
            font-family: 'Inter', sans-serif;
            background: var(--white);
            color: var(--dark);
            overflow-x: hidden;
            cursor: none;
        }

        /* Preloader */
        .preloader {
            position: fixed;
            inset: 0;
            background: var(--dark);
            z-index: 10000;
            display: flex;
            align-items: center;
            justify-content: center;
            flex-direction: column;
        }

        .preloader-logo {
            font-family: 'Bebas Neue', sans-serif;
            font-size: 4rem;
            letter-spacing: 0.5em;
            color: var(--white);
            overflow: hidden;
        }

        .preloader-logo span {
            display: inline-block;
            transform: translateY(100%);
            animation: slideUpLetter 0.5s ease forwards;
        }

        .preloader-progress {
            width: 200px;
            height: 2px;
            background: rgba(255,255,255,0.1);
            margin-top: 2rem;
            position: relative;
            overflow: hidden;
        }

        .preloader-progress-bar {
            height: 100%;
            width: 0;
            background: var(--accent);
            animation: loadProgress 2s ease forwards;
        }

        @keyframes slideUpLetter {
            to { transform: translateY(0); }
        }

        @keyframes loadProgress {
            to { width: 100%; }
        }

        /* Custom Cursor */
        .cursor {
            width: 20px;
            height: 20px;
            border: 2px solid var(--dark);
            border-radius: 50%;
            position: fixed;
            pointer-events: none;
            z-index: 9999;
            transition: transform 0.2s ease, background 0.2s ease;
            mix-blend-mode: difference;
            background: transparent;
        }

        .cursor.active {
            transform: scale(2);
            background: var(--white);
            border-color: var(--white);
        }

        .cursor-dot {
            width: 4px;
            height: 4px;
            background: var(--dark);
            border-radius: 50%;
            position: fixed;
            pointer-events: none;
            z-index: 10000;
            mix-blend-mode: difference;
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
            font-family: 'Bebas Neue', sans-serif;
            font-size: 1.5rem;
            color: var(--white);
            text-decoration: none;
            letter-spacing: 0.3em;
        }

        .nav-links {
            display: flex;
            gap: 3rem;
        }

        .nav-links a {
            font-size: 0.75rem;
            letter-spacing: 0.2em;
            text-transform: uppercase;
            color: var(--white);
            text-decoration: none;
            position: relative;
            overflow: hidden;
        }

        .nav-links a span {
            display: inline-block;
            transition: transform 0.3s ease;
        }

        .nav-links a:hover span {
            transform: translateY(-100%);
        }

        .nav-links a::after {
            content: attr(data-text);
            position: absolute;
            top: 100%;
            left: 0;
            transition: top 0.3s ease;
        }

        .nav-links a:hover::after {
            top: 0;
        }

        .menu-btn {
            display: none;
            flex-direction: column;
            gap: 6px;
            cursor: pointer;
        }

        .menu-btn span {
            width: 25px;
            height: 1px;
            background: var(--white);
        }

        /* Hero */
        .hero {
            height: 100vh;
            display: flex;
            flex-direction: column;
            justify-content: center;
            align-items: center;
            position: relative;
            background: var(--white);
            overflow: hidden;
        }

        .hero-bg-text {
            position: absolute;
            font-family: 'Bebas Neue', sans-serif;
            font-size: clamp(15rem, 35vw, 45rem);
            color: var(--light);
            white-space: nowrap;
            user-select: none;
            line-height: 0.8;
            top: 50%;
            left: 50%;
            transform: translate(-50%, -50%);
            opacity: 0;
        }

        .hero-car-container {
            position: relative;
            width: 80%;
            max-width: 1200px;
            z-index: 2;
        }

        .hero-car {
            width: 100%;
            height: auto;
            opacity: 0;
            transform: translateX(-100%);
            filter: drop-shadow(0 50px 80px rgba(0,0,0,0.3));
        }

        .hero-car-reflection {
            position: absolute;
            bottom: -80px;
            left: 0;
            width: 100%;
            height: 80px;
            background: linear-gradient(to bottom, rgba(0,0,0,0.1), transparent);
            transform: scaleY(-1) rotateX(60deg);
            opacity: 0.3;
        }

        .hero-content {
            position: absolute;
            bottom: 15%;
            left: 4rem;
            z-index: 10;
        }

        .hero-tag {
            font-size: 0.7rem;
            letter-spacing: 0.4em;
            text-transform: uppercase;
            color: var(--gray);
            margin-bottom: 1rem;
            opacity: 0;
            transform: translateY(20px);
        }

        .hero-title {
            font-family: 'Bebas Neue', sans-serif;
            font-size: clamp(3rem, 8vw, 7rem);
            line-height: 0.9;
            letter-spacing: -0.02em;
            opacity: 0;
            transform: translateY(50px);
        }

        .hero-title .line {
            display: block;
            overflow: hidden;
        }

        .hero-title .line span {
            display: inline-block;
        }

        .hero-price {
            position: absolute;
            bottom: 15%;
            right: 4rem;
            text-align: right;
            z-index: 10;
            opacity: 0;
            transform: translateY(30px);
        }

        .hero-price-label {
            font-size: 0.65rem;
            letter-spacing: 0.2em;
            text-transform: uppercase;
            color: var(--gray);
        }

        .hero-price-value {
            font-family: 'Bebas Neue', sans-serif;
            font-size: 3rem;
            color: var(--dark);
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
            color: var(--gray);
        }

        .hero-scroll-line {
            width: 1px;
            height: 60px;
            background: var(--light);
            position: relative;
            overflow: hidden;
        }

        .hero-scroll-line::after {
            content: '';
            position: absolute;
            top: -100%;
            left: 0;
            width: 100%;
            height: 50%;
            background: var(--dark);
            animation: scrollAnim 2s ease infinite;
        }

        @keyframes scrollAnim {
            0% { top: -50%; }
            100% { top: 100%; }
        }

        /* Fleet Section */
        .fleet {
            padding: 10rem 4rem;
            background: var(--white);
            position: relative;
        }

        .fleet::before {
            content: 'FLEET';
            position: absolute;
            top: 5rem;
            right: 4rem;
            font-family: 'Bebas Neue', sans-serif;
            font-size: 15rem;
            color: var(--light);
            line-height: 1;
            pointer-events: none;
        }

        .section-header {
            margin-bottom: 5rem;
            position: relative;
            z-index: 2;
        }

        .section-number {
            font-family: 'Bebas Neue', sans-serif;
            font-size: 1rem;
            color: var(--accent);
            letter-spacing: 0.2em;
            margin-bottom: 1rem;
        }

        .section-title {
            font-family: 'Bebas Neue', sans-serif;
            font-size: clamp(3rem, 8vw, 6rem);
            line-height: 0.9;
        }

        .fleet-grid {
            display: grid;
            grid-template-columns: repeat(3, 1fr);
            gap: 3rem;
            position: relative;
            z-index: 2;
        }

        .fleet-card {
            background: var(--off-white);
            padding: 2rem;
            position: relative;
            overflow: hidden;
            cursor: pointer;
            transition: all 0.5s cubic-bezier(0.4, 0, 0.2, 1);
        }

        .fleet-card::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            width: 100%;
            height: 4px;
            background: var(--accent);
            transform: scaleX(0);
            transform-origin: left;
            transition: transform 0.5s ease;
        }

        .fleet-card:hover::before {
            transform: scaleX(1);
        }

        .fleet-card:hover {
            transform: translateY(-10px);
            box-shadow: 0 30px 60px rgba(0,0,0,0.1);
        }

        .fleet-card-index {
            font-family: 'Bebas Neue', sans-serif;
            font-size: 5rem;
            color: var(--light);
            line-height: 1;
            position: absolute;
            top: 1rem;
            right: 1rem;
        }

        .fleet-card-image {
            width: 100%;
            aspect-ratio: 16/10;
            display: flex;
            align-items: center;
            justify-content: center;
            margin: 2rem 0;
            position: relative;
            overflow: hidden;
        }

        .fleet-card-image img {
            width: 120%;
            height: auto;
            object-fit: contain;
            transition: transform 0.8s cubic-bezier(0.4, 0, 0.2, 1);
            filter: drop-shadow(0 20px 30px rgba(0,0,0,0.15));
        }

        .fleet-card:hover .fleet-card-image img {
            transform: translateX(20px) scale(1.05);
        }

        .fleet-card-content {
            border-top: 1px solid var(--light);
            padding-top: 1.5rem;
            display: flex;
            justify-content: space-between;
            align-items: flex-end;
        }

        .fleet-card-name {
            font-family: 'Bebas Neue', sans-serif;
            font-size: 1.5rem;
            letter-spacing: 0.05em;
            margin-bottom: 0.25rem;
        }

        .fleet-card-type {
            font-size: 0.65rem;
            letter-spacing: 0.2em;
            text-transform: uppercase;
            color: var(--gray);
        }

        .fleet-card-price {
            text-align: right;
        }

        .fleet-card-price-value {
            font-family: 'Bebas Neue', sans-serif;
            font-size: 1.75rem;
        }

        .fleet-card-price-unit {
            font-size: 0.6rem;
            letter-spacing: 0.15em;
            text-transform: uppercase;
            color: var(--gray);
        }

        /* Process Section */
        .process {
            padding: 10rem 4rem;
            background: var(--dark);
            color: var(--white);
            position: relative;
            overflow: hidden;
        }

        .process-bg {
            position: absolute;
            top: 50%;
            right: -10%;
            transform: translateY(-50%);
            width: 60%;
            opacity: 0.05;
        }

        .process-bg img {
            width: 100%;
            filter: grayscale(100%);
        }

        .process .section-number {
            color: var(--accent);
        }

        .process .section-title {
            color: var(--white);
            margin-bottom: 5rem;
        }

        .process-steps {
            display: grid;
            grid-template-columns: repeat(4, 1fr);
            gap: 0;
            position: relative;
        }

        .process-step {
            padding: 3rem 2rem;
            border-left: 1px solid rgba(255,255,255,0.1);
            position: relative;
            transition: all 0.4s ease;
        }

        .process-step:first-child {
            border-left: none;
        }

        .process-step::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background: var(--accent);
            opacity: 0;
            transition: opacity 0.4s ease;
        }

        .process-step:hover::before {
            opacity: 0.1;
        }

        .process-step-number {
            font-family: 'Bebas Neue', sans-serif;
            font-size: 4rem;
            color: var(--accent);
            line-height: 1;
            margin-bottom: 2rem;
            position: relative;
        }

        .process-step-title {
            font-family: 'Bebas Neue', sans-serif;
            font-size: 1.5rem;
            letter-spacing: 0.05em;
            margin-bottom: 1rem;
            position: relative;
        }

        .process-step-desc {
            font-size: 0.85rem;
            line-height: 1.8;
            color: rgba(255,255,255,0.6);
            position: relative;
        }

        /* Features */
        .features {
            padding: 10rem 4rem;
            background: var(--white);
        }

        .features-grid {
            display: grid;
            grid-template-columns: repeat(4, 1fr);
            gap: 0;
            border: 1px solid var(--light);
        }

        .feature {
            padding: 4rem 2rem;
            border-right: 1px solid var(--light);
            text-align: center;
            position: relative;
            overflow: hidden;
            transition: all 0.4s ease;
        }

        .feature:last-child {
            border-right: none;
        }

        .feature::before {
            content: '';
            position: absolute;
            bottom: 0;
            left: 0;
            width: 100%;
            height: 0;
            background: var(--dark);
            transition: height 0.4s ease;
            z-index: 0;
        }

        .feature:hover::before {
            height: 100%;
        }

        .feature:hover {
            color: var(--white);
        }

        .feature-icon {
            font-family: 'Bebas Neue', sans-serif;
            font-size: 5rem;
            line-height: 1;
            margin-bottom: 2rem;
            position: relative;
            z-index: 1;
            transition: color 0.4s ease;
        }

        .feature:hover .feature-icon {
            color: var(--accent);
        }

        .feature-title {
            font-family: 'Bebas Neue', sans-serif;
            font-size: 1.25rem;
            letter-spacing: 0.1em;
            margin-bottom: 1rem;
            position: relative;
            z-index: 1;
        }

        .feature-desc {
            font-size: 0.8rem;
            line-height: 1.7;
            color: var(--gray);
            position: relative;
            z-index: 1;
            transition: color 0.4s ease;
        }

        .feature:hover .feature-desc {
            color: rgba(255,255,255,0.7);
        }

        /* CTA Section */
        .cta {
            padding: 0;
            display: grid;
            grid-template-columns: 1fr 1fr;
            min-height: 80vh;
        }

        .cta-image {
            position: relative;
            overflow: hidden;
            background: var(--off-white);
            display: flex;
            align-items: center;
            justify-content: center;
        }

        .cta-image img {
            width: 120%;
            height: auto;
            filter: drop-shadow(0 30px 60px rgba(0,0,0,0.2));
            transition: transform 0.8s ease;
        }

        .cta-image:hover img {
            transform: scale(1.05) translateX(20px);
        }

        .cta-content {
            background: var(--dark);
            color: var(--white);
            padding: 6rem 4rem;
            display: flex;
            flex-direction: column;
            justify-content: center;
        }

        .cta-tag {
            font-size: 0.65rem;
            letter-spacing: 0.3em;
            text-transform: uppercase;
            color: var(--accent);
            margin-bottom: 2rem;
        }

        .cta-title {
            font-family: 'Bebas Neue', sans-serif;
            font-size: clamp(2.5rem, 5vw, 4rem);
            line-height: 1;
            margin-bottom: 1.5rem;
        }

        .cta-text {
            font-size: 1rem;
            line-height: 1.8;
            color: rgba(255,255,255,0.7);
            margin-bottom: 3rem;
            max-width: 400px;
        }

        .cta-btn {
            display: inline-flex;
            align-items: center;
            gap: 1rem;
            font-family: 'Bebas Neue', sans-serif;
            font-size: 1rem;
            letter-spacing: 0.2em;
            padding: 1.25rem 2.5rem;
            background: var(--accent);
            color: var(--white);
            text-decoration: none;
            transition: all 0.4s ease;
            position: relative;
            overflow: hidden;
        }

        .cta-btn::before {
            content: '';
            position: absolute;
            top: 0;
            left: -100%;
            width: 100%;
            height: 100%;
            background: var(--white);
            transition: left 0.4s ease;
        }

        .cta-btn:hover::before {
            left: 0;
        }

        .cta-btn span {
            position: relative;
            z-index: 1;
            transition: color 0.4s ease;
        }

        .cta-btn:hover span {
            color: var(--dark);
        }

        /* Contact */
        .contact {
            padding: 10rem 4rem;
            background: var(--white);
        }

        .contact-container {
            max-width: 800px;
            margin: 0 auto;
        }

        .contact .section-title {
            text-align: center;
            margin-bottom: 1rem;
        }

        .contact-subtitle {
            text-align: center;
            font-size: 1rem;
            color: var(--gray);
            margin-bottom: 4rem;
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
            font-size: 0.65rem;
            letter-spacing: 0.2em;
            text-transform: uppercase;
            color: var(--gray);
            margin-bottom: 0.75rem;
        }

        .form-input,
        .form-select,
        .form-textarea {
            width: 100%;
            padding: 1.25rem;
            font-family: 'Inter', sans-serif;
            font-size: 1rem;
            border: 1px solid var(--light);
            background: var(--white);
            transition: all 0.3s ease;
        }

        .form-input:focus,
        .form-select:focus,
        .form-textarea:focus {
            outline: none;
            border-color: var(--dark);
        }

        .form-textarea {
            min-height: 150px;
            resize: none;
        }

        .form-submit {
            grid-column: 1 / -1;
            margin-top: 1rem;
        }

        .form-submit button {
            width: 100%;
            padding: 1.5rem;
            font-family: 'Bebas Neue', sans-serif;
            font-size: 1rem;
            letter-spacing: 0.2em;
            background: var(--dark);
            color: var(--white);
            border: none;
            cursor: pointer;
            transition: all 0.4s ease;
            position: relative;
            overflow: hidden;
        }

        .form-submit button::before {
            content: '';
            position: absolute;
            top: 0;
            left: -100%;
            width: 100%;
            height: 100%;
            background: var(--accent);
            transition: left 0.4s ease;
        }

        .form-submit button:hover::before {
            left: 0;
        }

        .form-submit button span {
            position: relative;
            z-index: 1;
        }

        /* Footer */
        .footer {
            padding: 4rem;
            background: var(--dark);
            color: var(--white);
        }

        .footer-content {
            display: flex;
            justify-content: space-between;
            align-items: center;
        }

        .footer-logo {
            font-family: 'Bebas Neue', sans-serif;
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
            color: rgba(255,255,255,0.5);
            text-decoration: none;
            transition: color 0.3s ease;
        }

        .footer-links a:hover {
            color: var(--white);
        }

        .footer-copy {
            font-size: 0.65rem;
            color: rgba(255,255,255,0.3);
            letter-spacing: 0.1em;
        }

        /* Demo Badge */
        .demo-badge {
            position: fixed;
            bottom: 2rem;
            right: 2rem;
            padding: 1rem 1.5rem;
            background: var(--white);
            border: 1px solid var(--light);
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
            background: var(--accent);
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
            color: var(--gray);
        }

        .demo-badge-text strong {
            color: var(--dark);
        }

        /* Responsive */
        @media (max-width: 1024px) {
            .header {
                padding: 1.5rem 2rem;
            }

            .nav-links {
                display: none;
            }

            .menu-btn {
                display: flex;
            }

            .hero-content {
                left: 2rem;
            }

            .hero-price {
                right: 2rem;
            }

            .fleet, .process, .features, .contact {
                padding: 6rem 2rem;
            }

            .fleet-grid {
                grid-template-columns: 1fr 1fr;
            }

            .process-steps {
                grid-template-columns: 1fr 1fr;
            }

            .process-step {
                border-left: none;
                border-bottom: 1px solid rgba(255,255,255,0.1);
            }

            .features-grid {
                grid-template-columns: 1fr 1fr;
            }

            .feature {
                border-bottom: 1px solid var(--light);
            }

            .cta {
                grid-template-columns: 1fr;
            }

            .cta-image {
                min-height: 50vh;
            }

            .footer {
                padding: 2rem;
            }

            .footer-content {
                flex-direction: column;
                gap: 2rem;
                text-align: center;
            }

            .footer-links {
                flex-wrap: wrap;
                justify-content: center;
            }

            .cursor, .cursor-dot {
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

            .hero-price {
                display: none;
            }

            .fleet-grid {
                grid-template-columns: 1fr;
            }

            .fleet::before {
                font-size: 8rem;
            }

            .process-steps {
                grid-template-columns: 1fr;
            }

            .features-grid {
                grid-template-columns: 1fr;
            }

            .feature {
                border-right: none;
            }

            .contact-form {
                grid-template-columns: 1fr;
            }

            .form-group.full {
                grid-column: 1;
            }
        }

        /* Reveal animations */
        .reveal {
            opacity: 0;
            transform: translateY(50px);
        }

        .reveal-left {
            opacity: 0;
            transform: translateX(-50px);
        }

        .reveal-right {
            opacity: 0;
            transform: translateX(50px);
        }

        .reveal-scale {
            opacity: 0;
            transform: scale(0.9);
        }
    </style>
</head>
<body>
    <!-- Preloader -->
    <div class="preloader" id="preloader">
        <div class="preloader-logo">
            <span style="animation-delay: 0.1s">V</span>
            <span style="animation-delay: 0.15s">R</span>
            <span style="animation-delay: 0.2s">O</span>
            <span style="animation-delay: 0.25s">O</span>
            <span style="animation-delay: 0.3s">M</span>
        </div>
        <div class="preloader-progress">
            <div class="preloader-progress-bar"></div>
        </div>
    </div>

    <!-- Custom Cursor -->
    <div class="cursor"></div>
    <div class="cursor-dot"></div>

    <!-- Header -->
    <header class="header">
        <a href="#" class="logo">VROOM</a>
        <nav class="nav-links">
            <a href="#fleet" data-text="Flotte"><span>Flotte</span></a>
            <a href="#process" data-text="Processus"><span>Processus</span></a>
            <a href="#contact" data-text="Contact"><span>Contact</span></a>
        </nav>
        <div class="menu-btn">
            <span></span>
            <span></span>
        </div>
    </header>

    <!-- Hero -->
    <section class="hero">
        <div class="hero-bg-text">DRIVE</div>
        <div class="hero-car-container">
            <img src="https://images.unsplash.com/photo-1544636331-e26879cd4d9b?w=1200&auto=format&fit=crop&q=80" alt="Voiture Premium" class="hero-car">
            <div class="hero-car-reflection"></div>
        </div>
        <div class="hero-content">
            <span class="hero-tag">Location Premium depuis 2015</span>
            <h1 class="hero-title">
                <span class="line"><span>LOCATION</span></span>
                <span class="line"><span>PREMIUM</span></span>
            </h1>
        </div>
        <div class="hero-price">
            <span class="hero-price-label">A partir de</span>
            <span class="hero-price-value">89€/J</span>
        </div>
        <div class="hero-scroll">
            <span class="hero-scroll-text">Scroll</span>
            <div class="hero-scroll-line"></div>
        </div>
    </section>

    <!-- Fleet -->
    <section class="fleet" id="fleet">
        <div class="section-header">
            <span class="section-number">01 — NOTRE FLOTTE</span>
            <h2 class="section-title">VÉHICULES<br>D'EXCEPTION</h2>
        </div>
        <div class="fleet-grid">
            <div class="fleet-card reveal">
                <span class="fleet-card-index">01</span>
                <div class="fleet-card-image">
                    <img src="https://images.unsplash.com/photo-1555215695-3004980ad54e?w=600&auto=format&fit=crop&q=80" alt="BMW Série 5">
                </div>
                <div class="fleet-card-content">
                    <div>
                        <h3 class="fleet-card-name">BMW SÉRIE 5</h3>
                        <span class="fleet-card-type">Berline Premium</span>
                    </div>
                    <div class="fleet-card-price">
                        <span class="fleet-card-price-value">189€</span>
                        <span class="fleet-card-price-unit">/ jour</span>
                    </div>
                </div>
            </div>
            <div class="fleet-card reveal">
                <span class="fleet-card-index">02</span>
                <div class="fleet-card-image">
                    <img src="https://images.unsplash.com/photo-1606664515524-ed2f786a0bd6?w=600&auto=format&fit=crop&q=80" alt="Range Rover">
                </div>
                <div class="fleet-card-content">
                    <div>
                        <h3 class="fleet-card-name">RANGE ROVER</h3>
                        <span class="fleet-card-type">SUV Luxe</span>
                    </div>
                    <div class="fleet-card-price">
                        <span class="fleet-card-price-value">279€</span>
                        <span class="fleet-card-price-unit">/ jour</span>
                    </div>
                </div>
            </div>
            <div class="fleet-card reveal">
                <span class="fleet-card-index">03</span>
                <div class="fleet-card-image">
                    <img src="https://images.unsplash.com/photo-1544636331-e26879cd4d9b?w=600&auto=format&fit=crop&q=80" alt="Porsche 911">
                </div>
                <div class="fleet-card-content">
                    <div>
                        <h3 class="fleet-card-name">PORSCHE 911</h3>
                        <span class="fleet-card-type">Sport</span>
                    </div>
                    <div class="fleet-card-price">
                        <span class="fleet-card-price-value">399€</span>
                        <span class="fleet-card-price-unit">/ jour</span>
                    </div>
                </div>
            </div>
            <div class="fleet-card reveal">
                <span class="fleet-card-index">04</span>
                <div class="fleet-card-image">
                    <img src="https://images.unsplash.com/photo-1580273916550-e323be2ae537?w=600&auto=format&fit=crop&q=80" alt="Audi RS6">
                </div>
                <div class="fleet-card-content">
                    <div>
                        <h3 class="fleet-card-name">AUDI RS6</h3>
                        <span class="fleet-card-type">Break Sport</span>
                    </div>
                    <div class="fleet-card-price">
                        <span class="fleet-card-price-value">289€</span>
                        <span class="fleet-card-price-unit">/ jour</span>
                    </div>
                </div>
            </div>
            <div class="fleet-card reveal">
                <span class="fleet-card-index">05</span>
                <div class="fleet-card-image">
                    <img src="https://images.unsplash.com/photo-1617531653332-bd46c24f2068?w=600&auto=format&fit=crop&q=80" alt="Mercedes GLE">
                </div>
                <div class="fleet-card-content">
                    <div>
                        <h3 class="fleet-card-name">MERCEDES GLE</h3>
                        <span class="fleet-card-type">SUV Coupé</span>
                    </div>
                    <div class="fleet-card-price">
                        <span class="fleet-card-price-value">259€</span>
                        <span class="fleet-card-price-unit">/ jour</span>
                    </div>
                </div>
            </div>
            <div class="fleet-card reveal">
                <span class="fleet-card-index">06</span>
                <div class="fleet-card-image">
                    <img src="https://images.unsplash.com/photo-1503376780353-7e6692767b70?w=600&auto=format&fit=crop&q=80" alt="Tesla Model S">
                </div>
                <div class="fleet-card-content">
                    <div>
                        <h3 class="fleet-card-name">TESLA MODEL S</h3>
                        <span class="fleet-card-type">Électrique</span>
                    </div>
                    <div class="fleet-card-price">
                        <span class="fleet-card-price-value">229€</span>
                        <span class="fleet-card-price-unit">/ jour</span>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Process -->
    <section class="process" id="process">
        <div class="process-bg">
            <img src="https://images.unsplash.com/photo-1492144534655-ae79c964c9d7?w=1200&auto=format&fit=crop&q=80" alt="Background">
        </div>
        <div class="section-header">
            <span class="section-number">02 — PROCESSUS</span>
            <h2 class="section-title">RÉSERVEZ EN<br>QUELQUES CLICS</h2>
        </div>
        <div class="process-steps">
            <div class="process-step reveal">
                <span class="process-step-number">01</span>
                <h3 class="process-step-title">CHOISISSEZ</h3>
                <p class="process-step-desc">Sélectionnez le véhicule qui correspond à vos envies parmi notre flotte premium.</p>
            </div>
            <div class="process-step reveal">
                <span class="process-step-number">02</span>
                <h3 class="process-step-title">RÉSERVEZ</h3>
                <p class="process-step-desc">Définissez vos dates et validez votre réservation en ligne en toute sécurité.</p>
            </div>
            <div class="process-step reveal">
                <span class="process-step-number">03</span>
                <h3 class="process-step-title">RÉCUPÉREZ</h3>
                <p class="process-step-desc">Récupérez votre véhicule en agence ou optez pour la livraison à domicile.</p>
            </div>
            <div class="process-step reveal">
                <span class="process-step-number">04</span>
                <h3 class="process-step-title">PROFITEZ</h3>
                <p class="process-step-desc">Prenez la route l'esprit libre avec notre assistance disponible 24h/24.</p>
            </div>
        </div>
    </section>

    <!-- Features -->
    <section class="features">
        <div class="section-header">
            <span class="section-number">03 — AVANTAGES</span>
            <h2 class="section-title">POURQUOI<br>NOUS CHOISIR</h2>
        </div>
        <div class="features-grid">
            <div class="feature reveal">
                <div class="feature-icon">∞</div>
                <h3 class="feature-title">KM ILLIMITÉS</h3>
                <p class="feature-desc">Aucune restriction sur les kilomètres parcourus.</p>
            </div>
            <div class="feature reveal">
                <div class="feature-icon">0€</div>
                <h3 class="feature-title">FRANCHISE</h3>
                <p class="feature-desc">Assurance tous risques incluse sans franchise.</p>
            </div>
            <div class="feature reveal">
                <div class="feature-icon">24</div>
                <h3 class="feature-title">ASSISTANCE</h3>
                <p class="feature-desc">Équipe disponible jour et nuit pour vous.</p>
            </div>
            <div class="feature reveal">
                <div class="feature-icon">+</div>
                <h3 class="feature-title">REMPLACEMENT</h3>
                <p class="feature-desc">Véhicule équivalent garanti en cas de panne.</p>
            </div>
        </div>
    </section>

    <!-- CTA -->
    <section class="cta">
        <div class="cta-image reveal-scale">
            <img src="https://images.unsplash.com/photo-1494976388531-d1058494cdd8?w=1000&auto=format&fit=crop&q=80" alt="Véhicule Premium">
        </div>
        <div class="cta-content">
            <span class="cta-tag">Offre Spéciale</span>
            <h2 class="cta-title reveal">PREMIÈRE LOCATION ?<br>-20% POUR VOUS</h2>
            <p class="cta-text reveal">Bénéficiez d'une remise exceptionnelle de 20% sur votre première réservation avec le code WELCOME20.</p>
            <a href="#contact" class="cta-btn reveal">
                <span>RÉSERVER MAINTENANT</span>
                <span>→</span>
            </a>
        </div>
    </section>

    <!-- Contact -->
    <section class="contact" id="contact">
        <div class="contact-container">
            <div class="section-header">
                <span class="section-number">04 — RÉSERVATION</span>
                <h2 class="section-title">RÉSERVEZ<br>VOTRE VÉHICULE</h2>
            </div>
            <p class="contact-subtitle">Remplissez le formulaire et nous vous recontacterons sous 24h.</p>
            <form class="contact-form">
                <div class="form-group reveal">
                    <label class="form-label">Nom complet</label>
                    <input type="text" class="form-input" placeholder="Jean Dupont">
                </div>
                <div class="form-group reveal">
                    <label class="form-label">Email</label>
                    <input type="email" class="form-input" placeholder="jean@exemple.com">
                </div>
                <div class="form-group reveal">
                    <label class="form-label">Téléphone</label>
                    <input type="tel" class="form-input" placeholder="06 12 34 56 78">
                </div>
                <div class="form-group reveal">
                    <label class="form-label">Véhicule souhaité</label>
                    <select class="form-select">
                        <option value="">Sélectionnez un véhicule</option>
                        <option value="bmw">BMW Série 5</option>
                        <option value="range">Range Rover</option>
                        <option value="porsche">Porsche 911</option>
                        <option value="audi">Audi RS6</option>
                        <option value="mercedes">Mercedes GLE</option>
                        <option value="tesla">Tesla Model S</option>
                    </select>
                </div>
                <div class="form-group reveal">
                    <label class="form-label">Date de début</label>
                    <input type="date" class="form-input">
                </div>
                <div class="form-group reveal">
                    <label class="form-label">Date de fin</label>
                    <input type="date" class="form-input">
                </div>
                <div class="form-group full reveal">
                    <label class="form-label">Message (optionnel)</label>
                    <textarea class="form-textarea" placeholder="Précisions sur votre demande..."></textarea>
                </div>
                <div class="form-submit reveal">
                    <button type="submit"><span>ENVOYER LA DEMANDE</span></button>
                </div>
            </form>
        </div>
    </section>

    <!-- Footer -->
    <footer class="footer">
        <div class="footer-content">
            <div class="footer-logo">VROOM</div>
            <div class="footer-links">
                <a href="#fleet">Flotte</a>
                <a href="#process">Processus</a>
                <a href="#contact">Contact</a>
                <a href="#">CGV</a>
                <a href="#">Mentions légales</a>
            </div>
            <span class="footer-copy">© 2024 VROOM — Tous droits réservés</span>
        </div>
    </footer>

    <!-- Demo Badge -->
    <a href="{{ url('/') }}" class="demo-badge">
        <div class="demo-badge-dot"></div>
        <span class="demo-badge-text">Site démo par <strong>Soufiane Simmou</strong></span>
    </a>

    <script src="https://cdnjs.cloudflare.com/ajax/libs/gsap/3.12.2/gsap.min.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/gsap/3.12.2/ScrollTrigger.min.js"></script>
    <script>
        gsap.registerPlugin(ScrollTrigger);

        // Preloader
        window.addEventListener('load', () => {
            const tl = gsap.timeline();

            tl.to('#preloader', {
                yPercent: -100,
                duration: 0.8,
                delay: 2.2,
                ease: 'power4.inOut',
                onComplete: () => {
                    document.getElementById('preloader').style.display = 'none';
                    initAnimations();
                }
            });
        });

        // Custom cursor
        const cursor = document.querySelector('.cursor');
        const cursorDot = document.querySelector('.cursor-dot');
        let mouseX = 0, mouseY = 0;
        let cursorX = 0, cursorY = 0;
        let dotX = 0, dotY = 0;

        document.addEventListener('mousemove', (e) => {
            mouseX = e.clientX;
            mouseY = e.clientY;
        });

        function animateCursor() {
            cursorX += (mouseX - cursorX) * 0.1;
            cursorY += (mouseY - cursorY) * 0.1;
            dotX += (mouseX - dotX) * 0.3;
            dotY += (mouseY - dotY) * 0.3;

            cursor.style.left = cursorX - 10 + 'px';
            cursor.style.top = cursorY - 10 + 'px';
            cursorDot.style.left = dotX - 2 + 'px';
            cursorDot.style.top = dotY - 2 + 'px';

            requestAnimationFrame(animateCursor);
        }
        animateCursor();

        // Cursor hover
        document.querySelectorAll('a, button, .fleet-card, .feature').forEach(el => {
            el.addEventListener('mouseenter', () => cursor.classList.add('active'));
            el.addEventListener('mouseleave', () => cursor.classList.remove('active'));
        });

        function initAnimations() {
            // Hero animations
            const heroTl = gsap.timeline();

            heroTl
                .to('.hero-bg-text', {
                    opacity: 1,
                    duration: 1,
                    ease: 'power2.out'
                })
                .to('.hero-car', {
                    opacity: 1,
                    x: 0,
                    duration: 1.5,
                    ease: 'power4.out'
                }, '-=0.5')
                .to('.hero-tag', {
                    opacity: 1,
                    y: 0,
                    duration: 0.8,
                    ease: 'power3.out'
                }, '-=1')
                .to('.hero-title .line span', {
                    y: 0,
                    opacity: 1,
                    duration: 1,
                    stagger: 0.15,
                    ease: 'power4.out'
                }, '-=0.8')
                .to('.hero-price', {
                    opacity: 1,
                    y: 0,
                    duration: 0.8,
                    ease: 'power3.out'
                }, '-=0.5')
                .to('.hero-scroll', {
                    opacity: 1,
                    duration: 0.6
                }, '-=0.3');

            // Set initial states for hero title
            gsap.set('.hero-title .line span', { y: '100%', opacity: 0 });

            // Parallax hero car
            gsap.to('.hero-car', {
                scrollTrigger: {
                    trigger: '.hero',
                    start: 'top top',
                    end: 'bottom top',
                    scrub: 1
                },
                y: -100,
                scale: 1.1
            });

            // Parallax hero bg text
            gsap.to('.hero-bg-text', {
                scrollTrigger: {
                    trigger: '.hero',
                    start: 'top top',
                    end: 'bottom top',
                    scrub: 1
                },
                x: -200
            });

            // Reveal animations
            gsap.utils.toArray('.reveal').forEach((el, i) => {
                gsap.to(el, {
                    scrollTrigger: {
                        trigger: el,
                        start: 'top 85%',
                        once: true
                    },
                    opacity: 1,
                    y: 0,
                    duration: 0.8,
                    delay: i % 3 * 0.1,
                    ease: 'power3.out'
                });
            });

            gsap.utils.toArray('.reveal-scale').forEach(el => {
                gsap.to(el, {
                    scrollTrigger: {
                        trigger: el,
                        start: 'top 80%',
                        once: true
                    },
                    opacity: 1,
                    scale: 1,
                    duration: 1,
                    ease: 'power3.out'
                });
            });

            // Fleet cards stagger
            ScrollTrigger.batch('.fleet-card', {
                onEnter: (elements) => {
                    gsap.to(elements, {
                        opacity: 1,
                        y: 0,
                        stagger: 0.15,
                        duration: 0.8,
                        ease: 'power3.out'
                    });
                },
                start: 'top 85%'
            });

            // Process steps cinematic entrance
            gsap.utils.toArray('.process-step').forEach((step, i) => {
                gsap.from(step, {
                    scrollTrigger: {
                        trigger: step,
                        start: 'top 80%',
                        once: true
                    },
                    opacity: 0,
                    x: -50,
                    duration: 0.8,
                    delay: i * 0.2,
                    ease: 'power3.out'
                });

                gsap.from(step.querySelector('.process-step-number'), {
                    scrollTrigger: {
                        trigger: step,
                        start: 'top 80%',
                        once: true
                    },
                    scale: 0,
                    duration: 0.6,
                    delay: i * 0.2 + 0.3,
                    ease: 'back.out(1.7)'
                });
            });

            // Features animation
            gsap.utils.toArray('.feature').forEach((feature, i) => {
                gsap.from(feature, {
                    scrollTrigger: {
                        trigger: feature,
                        start: 'top 85%',
                        once: true
                    },
                    opacity: 0,
                    y: 50,
                    duration: 0.6,
                    delay: i * 0.1,
                    ease: 'power3.out'
                });

                gsap.from(feature.querySelector('.feature-icon'), {
                    scrollTrigger: {
                        trigger: feature,
                        start: 'top 85%',
                        once: true
                    },
                    scale: 0,
                    rotation: -180,
                    duration: 0.8,
                    delay: i * 0.1 + 0.2,
                    ease: 'back.out(1.7)'
                });
            });

            // CTA parallax
            gsap.to('.cta-image img', {
                scrollTrigger: {
                    trigger: '.cta',
                    start: 'top bottom',
                    end: 'bottom top',
                    scrub: 1
                },
                y: -50,
                scale: 1.1
            });

            // Section titles animation
            gsap.utils.toArray('.section-title').forEach(title => {
                gsap.from(title, {
                    scrollTrigger: {
                        trigger: title,
                        start: 'top 85%',
                        once: true
                    },
                    opacity: 0,
                    y: 80,
                    duration: 1,
                    ease: 'power4.out'
                });
            });

            // Contact form fields stagger
            gsap.utils.toArray('.form-group').forEach((group, i) => {
                gsap.from(group, {
                    scrollTrigger: {
                        trigger: '.contact-form',
                        start: 'top 80%',
                        once: true
                    },
                    opacity: 0,
                    y: 30,
                    duration: 0.6,
                    delay: i * 0.1,
                    ease: 'power3.out'
                });
            });

            // Fleet section background text parallax
            ScrollTrigger.create({
                trigger: '.fleet',
                start: 'top bottom',
                end: 'bottom top',
                onUpdate: (self) => {
                    gsap.to('.fleet::before', {
                        x: self.progress * -100,
                        duration: 0
                    });
                }
            });
        }

        // Smooth scroll for nav links
        document.querySelectorAll('a[href^="#"]').forEach(anchor => {
            anchor.addEventListener('click', function(e) {
                e.preventDefault();
                const target = document.querySelector(this.getAttribute('href'));
                if (target) {
                    gsap.to(window, {
                        duration: 1,
                        scrollTo: target,
                        ease: 'power3.inOut'
                    });
                }
            });
        });
    </script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/gsap/3.12.2/ScrollToPlugin.min.js"></script>
</body>
</html>
