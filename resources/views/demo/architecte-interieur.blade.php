<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>ESPACE — Architecture d'Intérieur</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Cormorant+Garamond:wght@300;400;500;600&family=Outfit:wght@200;300;400;500&display=swap" rel="stylesheet">
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        :root {
            --cream: #F5F2ED;
            --charcoal: #2C2C2C;
            --warm-gray: #8B8680;
            --taupe: #A69F95;
            --sand: #D4CFC7;
            --accent: #9B7E5E;
            --dark: #1A1918;
        }

        html {
            scroll-behavior: smooth;
        }

        body {
            font-family: 'Outfit', sans-serif;
            background: var(--cream);
            color: var(--charcoal);
            overflow-x: hidden;
            cursor: none;
        }

        /* Preloader - Porte qui s'ouvre */
        .preloader {
            position: fixed;
            inset: 0;
            z-index: 10000;
            display: flex;
            pointer-events: none;
        }

        .preloader-door {
            width: 50%;
            height: 100%;
            background: var(--charcoal);
            display: flex;
            align-items: center;
            justify-content: center;
        }

        .preloader-door.left {
            justify-content: flex-end;
            padding-right: 1rem;
        }

        .preloader-door.right {
            justify-content: flex-start;
            padding-left: 1rem;
        }

        .preloader-text {
            font-family: 'Cormorant Garamond', serif;
            font-size: clamp(3rem, 8vw, 6rem);
            font-weight: 300;
            color: var(--cream);
            letter-spacing: 0.3em;
        }

        /* Custom Cursor */
        .cursor-main {
            width: 40px;
            height: 40px;
            border: 1px solid var(--charcoal);
            border-radius: 50%;
            position: fixed;
            pointer-events: none;
            z-index: 9999;
            transition: transform 0.3s ease, border-color 0.3s ease;
        }

        .cursor-main.expand {
            transform: scale(2);
            border-color: var(--accent);
        }

        .cursor-dot {
            width: 6px;
            height: 6px;
            background: var(--accent);
            border-radius: 50%;
            position: fixed;
            pointer-events: none;
            z-index: 10000;
        }

        /* Navigation latérale verticale */
        .side-nav {
            position: fixed;
            left: 3rem;
            top: 50%;
            transform: translateY(-50%);
            z-index: 100;
            display: flex;
            flex-direction: column;
            align-items: center;
            gap: 2rem;
        }

        .side-nav-line {
            width: 1px;
            height: 150px;
            background: var(--sand);
            position: relative;
            overflow: hidden;
        }

        .side-nav-progress {
            position: absolute;
            top: 0;
            left: 0;
            width: 100%;
            height: 0%;
            background: var(--accent);
            transition: height 0.3s ease;
        }

        .side-nav-dots {
            display: flex;
            flex-direction: column;
            gap: 1.5rem;
        }

        .side-nav-dot {
            width: 8px;
            height: 8px;
            border: 1px solid var(--taupe);
            border-radius: 50%;
            cursor: pointer;
            transition: all 0.4s ease;
            position: relative;
        }

        .side-nav-dot::before {
            content: attr(data-label);
            position: absolute;
            left: 25px;
            top: 50%;
            transform: translateY(-50%);
            font-size: 0.65rem;
            letter-spacing: 0.2em;
            text-transform: uppercase;
            color: var(--warm-gray);
            white-space: nowrap;
            opacity: 0;
            transition: opacity 0.3s ease;
        }

        .side-nav-dot:hover::before,
        .side-nav-dot.active::before {
            opacity: 1;
        }

        .side-nav-dot.active {
            background: var(--accent);
            border-color: var(--accent);
            transform: scale(1.5);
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
        }

        .logo {
            font-family: 'Cormorant Garamond', serif;
            font-size: 1.5rem;
            font-weight: 400;
            letter-spacing: 0.4em;
            color: var(--charcoal);
            text-decoration: none;
        }

        .header-contact {
            font-size: 0.7rem;
            letter-spacing: 0.2em;
            text-transform: uppercase;
            color: var(--warm-gray);
            text-decoration: none;
            position: relative;
            padding-bottom: 5px;
        }

        .header-contact::after {
            content: '';
            position: absolute;
            bottom: 0;
            left: 0;
            width: 100%;
            height: 1px;
            background: var(--accent);
            transform: scaleX(0);
            transform-origin: right;
            transition: transform 0.4s ease;
        }

        .header-contact:hover::after {
            transform: scaleX(1);
            transform-origin: left;
        }

        /* Hero Section - Révélation */
        .hero {
            height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            position: relative;
            overflow: hidden;
        }

        .hero-bg-shape {
            position: absolute;
            width: 60vw;
            height: 70vh;
            background: var(--sand);
            opacity: 0.3;
            clip-path: polygon(20% 0%, 100% 0%, 80% 100%, 0% 100%);
            transform: translateX(100%);
        }

        .hero-content {
            position: relative;
            z-index: 2;
            text-align: center;
            max-width: 900px;
            padding: 0 2rem;
        }

        .hero-tag {
            font-size: 0.7rem;
            letter-spacing: 0.4em;
            text-transform: uppercase;
            color: var(--warm-gray);
            margin-bottom: 3rem;
            overflow: hidden;
        }

        .hero-tag span {
            display: inline-block;
            transform: translateY(100%);
        }

        .hero-title {
            font-family: 'Cormorant Garamond', serif;
            font-size: clamp(3.5rem, 10vw, 8rem);
            font-weight: 300;
            line-height: 1;
            letter-spacing: -0.02em;
            margin-bottom: 2rem;
        }

        .hero-title .word {
            display: inline-block;
            overflow: hidden;
            margin-right: 0.3em;
        }

        .hero-title .word span {
            display: inline-block;
            transform: translateY(100%);
        }

        .hero-subtitle {
            font-size: 1rem;
            font-weight: 300;
            color: var(--warm-gray);
            line-height: 1.8;
            max-width: 500px;
            margin: 0 auto;
            opacity: 0;
            transform: translateY(30px);
        }

        .hero-scroll-hint {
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
            color: var(--taupe);
            writing-mode: vertical-rl;
        }

        .hero-scroll-line {
            width: 1px;
            height: 80px;
            background: linear-gradient(to bottom, var(--accent), transparent);
            animation: scrollPulse 2s ease infinite;
        }

        @keyframes scrollPulse {
            0%, 100% { opacity: 1; height: 80px; }
            50% { opacity: 0.5; height: 60px; }
        }

        /* Section Tiroirs - Drawer Layout */
        .drawers-section {
            padding: 10rem 0;
            position: relative;
        }

        .drawers-title-container {
            text-align: center;
            margin-bottom: 8rem;
            padding: 0 4rem;
        }

        .drawers-label {
            font-size: 0.65rem;
            letter-spacing: 0.4em;
            text-transform: uppercase;
            color: var(--accent);
            margin-bottom: 1.5rem;
        }

        .drawers-title {
            font-family: 'Cormorant Garamond', serif;
            font-size: clamp(2.5rem, 6vw, 4.5rem);
            font-weight: 300;
            line-height: 1.2;
        }

        .drawer {
            position: relative;
            border-top: 1px solid var(--sand);
            overflow: hidden;
        }

        .drawer:last-child {
            border-bottom: 1px solid var(--sand);
        }

        .drawer-header {
            padding: 3rem 4rem 3rem 10rem;
            display: flex;
            justify-content: space-between;
            align-items: center;
            cursor: pointer;
            transition: background 0.4s ease;
        }

        .drawer-header:hover {
            background: rgba(155, 126, 94, 0.05);
        }

        .drawer-number {
            position: absolute;
            left: 4rem;
            font-family: 'Cormorant Garamond', serif;
            font-size: 1rem;
            color: var(--taupe);
            letter-spacing: 0.1em;
        }

        .drawer-title {
            font-family: 'Cormorant Garamond', serif;
            font-size: clamp(1.5rem, 3vw, 2.5rem);
            font-weight: 400;
            transition: color 0.3s ease;
        }

        .drawer.active .drawer-title {
            color: var(--accent);
        }

        .drawer-icon {
            width: 40px;
            height: 40px;
            border: 1px solid var(--sand);
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            transition: all 0.4s ease;
        }

        .drawer-icon span {
            display: block;
            width: 12px;
            height: 1px;
            background: var(--charcoal);
            position: relative;
            transition: transform 0.4s ease;
        }

        .drawer-icon span::after {
            content: '';
            position: absolute;
            width: 100%;
            height: 100%;
            background: var(--charcoal);
            transform: rotate(90deg);
            transition: transform 0.4s ease;
        }

        .drawer.active .drawer-icon {
            background: var(--accent);
            border-color: var(--accent);
        }

        .drawer.active .drawer-icon span,
        .drawer.active .drawer-icon span::after {
            background: var(--cream);
        }

        .drawer.active .drawer-icon span::after {
            transform: rotate(0deg);
        }

        .drawer-content {
            height: 0;
            overflow: hidden;
            transition: height 0.6s cubic-bezier(0.4, 0, 0.2, 1);
        }

        .drawer-content-inner {
            padding: 0 4rem 4rem 10rem;
            display: flex;
            gap: 4rem;
            align-items: center;
        }

        .drawer-image {
            flex: 0 0 45%;
            aspect-ratio: 4/3;
            overflow: hidden;
            position: relative;
        }

        .drawer-image img {
            width: 100%;
            height: 100%;
            object-fit: cover;
            transform: scale(1.2);
            transition: transform 1s ease;
        }

        .drawer.active .drawer-image img {
            transform: scale(1);
        }

        .drawer-text {
            flex: 1;
        }

        .drawer-description {
            font-size: 1rem;
            line-height: 2;
            color: var(--warm-gray);
            margin-bottom: 2rem;
        }

        .drawer-features {
            display: flex;
            flex-wrap: wrap;
            gap: 1rem;
        }

        .drawer-feature {
            font-size: 0.7rem;
            letter-spacing: 0.15em;
            text-transform: uppercase;
            padding: 0.75rem 1.5rem;
            border: 1px solid var(--sand);
            color: var(--charcoal);
            transition: all 0.3s ease;
        }

        .drawer-feature:hover {
            background: var(--charcoal);
            color: var(--cream);
            border-color: var(--charcoal);
        }

        /* Section Showcase - Image plein écran avec texte morphing */
        .showcase {
            height: 100vh;
            position: relative;
            overflow: hidden;
            display: flex;
            align-items: center;
        }

        .showcase-image {
            position: absolute;
            inset: 0;
            z-index: 1;
        }

        .showcase-image img {
            width: 100%;
            height: 100%;
            object-fit: cover;
            filter: brightness(0.7);
        }

        .showcase-overlay {
            position: absolute;
            inset: 0;
            background: linear-gradient(135deg, rgba(26, 25, 24, 0.6) 0%, transparent 60%);
            z-index: 2;
        }

        .showcase-content {
            position: relative;
            z-index: 3;
            padding: 0 10rem;
            color: var(--cream);
            max-width: 700px;
        }

        .showcase-tag {
            font-size: 0.65rem;
            letter-spacing: 0.4em;
            text-transform: uppercase;
            margin-bottom: 2rem;
            opacity: 0.7;
        }

        .showcase-title {
            font-family: 'Cormorant Garamond', serif;
            font-size: clamp(3rem, 7vw, 5rem);
            font-weight: 300;
            line-height: 1.1;
            margin-bottom: 2rem;
        }

        .showcase-text {
            font-size: 1rem;
            line-height: 2;
            opacity: 0.8;
            margin-bottom: 3rem;
        }

        .showcase-cta {
            display: inline-flex;
            align-items: center;
            gap: 1rem;
            font-size: 0.75rem;
            letter-spacing: 0.2em;
            text-transform: uppercase;
            color: var(--cream);
            text-decoration: none;
            padding: 1rem 0;
            border-bottom: 1px solid rgba(245, 242, 237, 0.3);
            transition: all 0.4s ease;
        }

        .showcase-cta:hover {
            border-color: var(--cream);
            gap: 2rem;
        }

        .showcase-cta-arrow {
            width: 30px;
            height: 1px;
            background: var(--cream);
            position: relative;
        }

        .showcase-cta-arrow::after {
            content: '';
            position: absolute;
            right: 0;
            top: -3px;
            width: 8px;
            height: 8px;
            border-top: 1px solid var(--cream);
            border-right: 1px solid var(--cream);
            transform: rotate(45deg);
        }

        /* Processus Section */
        .process {
            padding: 12rem 4rem;
            background: var(--charcoal);
            color: var(--cream);
            position: relative;
            overflow: hidden;
        }

        .process-bg-text {
            position: absolute;
            top: 50%;
            left: 50%;
            transform: translate(-50%, -50%);
            font-family: 'Cormorant Garamond', serif;
            font-size: clamp(15rem, 30vw, 40rem);
            font-weight: 300;
            color: rgba(245, 242, 237, 0.03);
            white-space: nowrap;
            pointer-events: none;
        }

        .process-header {
            text-align: center;
            margin-bottom: 8rem;
            position: relative;
            z-index: 2;
        }

        .process-label {
            font-size: 0.65rem;
            letter-spacing: 0.4em;
            text-transform: uppercase;
            color: var(--accent);
            margin-bottom: 1.5rem;
        }

        .process-title {
            font-family: 'Cormorant Garamond', serif;
            font-size: clamp(2.5rem, 6vw, 4.5rem);
            font-weight: 300;
        }

        .process-timeline {
            display: flex;
            justify-content: space-between;
            position: relative;
            z-index: 2;
            max-width: 1400px;
            margin: 0 auto;
        }

        .process-timeline::before {
            content: '';
            position: absolute;
            top: 60px;
            left: 10%;
            right: 10%;
            height: 1px;
            background: rgba(245, 242, 237, 0.1);
        }

        .process-step {
            flex: 1;
            text-align: center;
            padding: 0 2rem;
            position: relative;
        }

        .process-step-number {
            width: 120px;
            height: 120px;
            margin: 0 auto 3rem;
            display: flex;
            align-items: center;
            justify-content: center;
            position: relative;
        }

        .process-step-number-circle {
            position: absolute;
            inset: 0;
            border: 1px solid rgba(245, 242, 237, 0.2);
            border-radius: 50%;
            transform: scale(0);
            transition: transform 0.6s cubic-bezier(0.34, 1.56, 0.64, 1);
        }

        .process-step.visible .process-step-number-circle {
            transform: scale(1);
        }

        .process-step-number span {
            font-family: 'Cormorant Garamond', serif;
            font-size: 2.5rem;
            font-weight: 300;
            color: var(--accent);
            opacity: 0;
            transform: translateY(20px);
            transition: all 0.6s ease 0.3s;
        }

        .process-step.visible .process-step-number span {
            opacity: 1;
            transform: translateY(0);
        }

        .process-step-title {
            font-family: 'Cormorant Garamond', serif;
            font-size: 1.5rem;
            font-weight: 400;
            margin-bottom: 1rem;
            opacity: 0;
            transform: translateY(20px);
            transition: all 0.6s ease 0.4s;
        }

        .process-step.visible .process-step-title {
            opacity: 1;
            transform: translateY(0);
        }

        .process-step-desc {
            font-size: 0.9rem;
            line-height: 1.8;
            color: rgba(245, 242, 237, 0.6);
            opacity: 0;
            transform: translateY(20px);
            transition: all 0.6s ease 0.5s;
        }

        .process-step.visible .process-step-desc {
            opacity: 1;
            transform: translateY(0);
        }

        /* Contact Section */
        .contact {
            padding: 12rem 4rem;
            display: flex;
            align-items: center;
            min-height: 100vh;
        }

        .contact-container {
            display: flex;
            width: 100%;
            max-width: 1400px;
            margin: 0 auto;
            gap: 8rem;
        }

        .contact-left {
            flex: 1;
        }

        .contact-label {
            font-size: 0.65rem;
            letter-spacing: 0.4em;
            text-transform: uppercase;
            color: var(--accent);
            margin-bottom: 1.5rem;
        }

        .contact-title {
            font-family: 'Cormorant Garamond', serif;
            font-size: clamp(2.5rem, 5vw, 4rem);
            font-weight: 300;
            line-height: 1.2;
            margin-bottom: 2rem;
        }

        .contact-text {
            font-size: 1rem;
            line-height: 2;
            color: var(--warm-gray);
            margin-bottom: 3rem;
        }

        .contact-info {
            display: flex;
            flex-direction: column;
            gap: 1.5rem;
        }

        .contact-info-item {
            display: flex;
            align-items: center;
            gap: 1.5rem;
        }

        .contact-info-icon {
            width: 50px;
            height: 50px;
            border: 1px solid var(--sand);
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 0.9rem;
            color: var(--accent);
        }

        .contact-info-text {
            font-size: 0.9rem;
            color: var(--charcoal);
        }

        .contact-info-label {
            font-size: 0.65rem;
            letter-spacing: 0.15em;
            text-transform: uppercase;
            color: var(--taupe);
            margin-bottom: 0.25rem;
        }

        .contact-right {
            flex: 1;
        }

        .contact-form {
            display: flex;
            flex-direction: column;
            gap: 2rem;
        }

        .form-row {
            display: flex;
            gap: 2rem;
        }

        .form-group {
            flex: 1;
            position: relative;
        }

        .form-label {
            display: block;
            font-size: 0.65rem;
            letter-spacing: 0.2em;
            text-transform: uppercase;
            color: var(--taupe);
            margin-bottom: 1rem;
        }

        .form-input,
        .form-textarea {
            width: 100%;
            padding: 1rem 0;
            font-family: 'Outfit', sans-serif;
            font-size: 1rem;
            background: transparent;
            border: none;
            border-bottom: 1px solid var(--sand);
            color: var(--charcoal);
            transition: border-color 0.3s ease;
        }

        .form-input:focus,
        .form-textarea:focus {
            outline: none;
            border-color: var(--accent);
        }

        .form-textarea {
            min-height: 120px;
            resize: none;
        }

        .form-submit {
            margin-top: 2rem;
        }

        .form-submit button {
            padding: 1.5rem 4rem;
            font-family: 'Outfit', sans-serif;
            font-size: 0.75rem;
            letter-spacing: 0.2em;
            text-transform: uppercase;
            background: var(--charcoal);
            color: var(--cream);
            border: none;
            cursor: pointer;
            position: relative;
            overflow: hidden;
            transition: color 0.4s ease;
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
            z-index: 0;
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
            font-family: 'Cormorant Garamond', serif;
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
            color: rgba(245, 242, 237, 0.5);
            text-decoration: none;
            transition: color 0.3s ease;
        }

        .footer-links a:hover {
            color: var(--cream);
        }

        .footer-copy {
            font-size: 0.65rem;
            color: rgba(245, 242, 237, 0.3);
        }

        /* Demo Badge */
        .demo-badge {
            position: fixed;
            bottom: 2rem;
            right: 2rem;
            padding: 1rem 1.5rem;
            background: var(--cream);
            border: 1px solid var(--sand);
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
            color: var(--warm-gray);
        }

        .demo-badge-text strong {
            color: var(--charcoal);
        }

        /* Responsive */
        @media (max-width: 1024px) {
            .side-nav {
                display: none;
            }

            .header {
                padding: 1.5rem 2rem;
            }

            .drawers-title-container {
                padding: 0 2rem;
            }

            .drawer-header {
                padding: 2rem;
            }

            .drawer-number {
                position: static;
                margin-right: 1rem;
            }

            .drawer-content-inner {
                flex-direction: column;
                padding: 0 2rem 2rem;
            }

            .drawer-image {
                flex: none;
                width: 100%;
            }

            .showcase-content {
                padding: 0 2rem;
            }

            .process {
                padding: 8rem 2rem;
            }

            .process-timeline {
                flex-direction: column;
                gap: 4rem;
            }

            .process-timeline::before {
                display: none;
            }

            .contact {
                padding: 8rem 2rem;
            }

            .contact-container {
                flex-direction: column;
                gap: 4rem;
            }

            .form-row {
                flex-direction: column;
            }

            .footer {
                padding: 2rem;
            }

            .footer-content {
                flex-direction: column;
                gap: 2rem;
                text-align: center;
            }

            .cursor-main, .cursor-dot {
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

            .drawer-features {
                flex-direction: column;
            }

            .showcase-title {
                font-size: 2rem;
            }
        }
    </style>
</head>
<body>
    <!-- Preloader -->
    <div class="preloader" id="preloader">
        <div class="preloader-door left">
            <span class="preloader-text">ES</span>
        </div>
        <div class="preloader-door right">
            <span class="preloader-text">PACE</span>
        </div>
    </div>

    <!-- Custom Cursor -->
    <div class="cursor-main"></div>
    <div class="cursor-dot"></div>

    <!-- Side Navigation -->
    <nav class="side-nav">
        <div class="side-nav-line">
            <div class="side-nav-progress"></div>
        </div>
        <div class="side-nav-dots">
            <div class="side-nav-dot active" data-section="hero" data-label="Accueil"></div>
            <div class="side-nav-dot" data-section="services" data-label="Services"></div>
            <div class="side-nav-dot" data-section="showcase" data-label="Réalisations"></div>
            <div class="side-nav-dot" data-section="process" data-label="Processus"></div>
            <div class="side-nav-dot" data-section="contact" data-label="Contact"></div>
        </div>
    </nav>

    <!-- Header -->
    <header class="header">
        <a href="#" class="logo">ESPACE</a>
        <a href="#contact" class="header-contact">Nous contacter</a>
    </header>

    <!-- Hero -->
    <section class="hero" id="hero">
        <div class="hero-bg-shape"></div>
        <div class="hero-content">
            <div class="hero-tag"><span>Architecture d'intérieur & Design</span></div>
            <h1 class="hero-title">
                <span class="word"><span>L'art</span></span>
                <span class="word"><span>de</span></span>
                <span class="word"><span>transformer</span></span>
                <span class="word"><span>les</span></span>
                <span class="word"><span>espaces</span></span>
            </h1>
            <p class="hero-subtitle">Nous créons des intérieurs uniques qui reflètent votre personnalité et subliment votre quotidien.</p>
        </div>
        <div class="hero-scroll-hint">
            <span class="hero-scroll-text">Défiler</span>
            <div class="hero-scroll-line"></div>
        </div>
    </section>

    <!-- Services - Drawer Layout -->
    <section class="drawers-section" id="services">
        <div class="drawers-title-container">
            <span class="drawers-label">Nos expertises</span>
            <h2 class="drawers-title">Des solutions sur mesure<br>pour chaque projet</h2>
        </div>

        <div class="drawer" data-drawer="1">
            <div class="drawer-header">
                <span class="drawer-number">01</span>
                <h3 class="drawer-title">Conception Résidentielle</h3>
                <div class="drawer-icon"><span></span></div>
            </div>
            <div class="drawer-content">
                <div class="drawer-content-inner">
                    <div class="drawer-image">
                        <img src="https://images.unsplash.com/photo-1600210492486-724fe5c67fb0?w=800&auto=format&fit=crop&q=80" alt="Design résidentiel">
                    </div>
                    <div class="drawer-text">
                        <p class="drawer-description">Nous transformons votre habitat en un lieu de vie unique, pensé autour de vos besoins et de votre style. Chaque détail est soigneusement étudié pour créer une harmonie parfaite entre esthétique et fonctionnalité.</p>
                        <div class="drawer-features">
                            <span class="drawer-feature">Appartements</span>
                            <span class="drawer-feature">Maisons</span>
                            <span class="drawer-feature">Lofts</span>
                            <span class="drawer-feature">Penthouses</span>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="drawer" data-drawer="2">
            <div class="drawer-header">
                <span class="drawer-number">02</span>
                <h3 class="drawer-title">Espaces Professionnels</h3>
                <div class="drawer-icon"><span></span></div>
            </div>
            <div class="drawer-content">
                <div class="drawer-content-inner">
                    <div class="drawer-image">
                        <img src="https://images.unsplash.com/photo-1497366216548-37526070297c?w=800&auto=format&fit=crop&q=80" alt="Espaces professionnels">
                    </div>
                    <div class="drawer-text">
                        <p class="drawer-description">Des bureaux qui inspirent la créativité et la productivité. Nous concevons des environnements de travail modernes qui reflètent l'identité de votre entreprise tout en favorisant le bien-être de vos équipes.</p>
                        <div class="drawer-features">
                            <span class="drawer-feature">Bureaux</span>
                            <span class="drawer-feature">Coworking</span>
                            <span class="drawer-feature">Showrooms</span>
                            <span class="drawer-feature">Retail</span>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="drawer" data-drawer="3">
            <div class="drawer-header">
                <span class="drawer-number">03</span>
                <h3 class="drawer-title">Hôtellerie & Restauration</h3>
                <div class="drawer-icon"><span></span></div>
            </div>
            <div class="drawer-content">
                <div class="drawer-content-inner">
                    <div class="drawer-image">
                        <img src="https://images.unsplash.com/photo-1590381105924-c72589b9ef3f?w=800&auto=format&fit=crop&q=80" alt="Hôtellerie">
                    </div>
                    <div class="drawer-text">
                        <p class="drawer-description">Créer des expériences mémorables à travers le design. Nous imaginons des lieux d'accueil uniques qui racontent une histoire et laissent une empreinte durable dans l'esprit de vos visiteurs.</p>
                        <div class="drawer-features">
                            <span class="drawer-feature">Hôtels</span>
                            <span class="drawer-feature">Restaurants</span>
                            <span class="drawer-feature">Bars</span>
                            <span class="drawer-feature">Spas</span>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Showcase -->
    <section class="showcase" id="showcase">
        <div class="showcase-image">
            <img src="https://images.unsplash.com/photo-1600607687939-ce8a6c25118c?w=1600&auto=format&fit=crop&q=80" alt="Projet signature">
        </div>
        <div class="showcase-overlay"></div>
        <div class="showcase-content">
            <span class="showcase-tag">Projet Signature</span>
            <h2 class="showcase-title">Villa Méditerranée</h2>
            <p class="showcase-text">Une résidence de 450m² où le minimalisme rencontre la chaleur méditerranéenne. Chaque espace a été pensé pour maximiser la lumière naturelle et créer une connexion fluide avec l'extérieur.</p>
            <a href="#" class="showcase-cta">
                <span>Découvrir le projet</span>
                <span class="showcase-cta-arrow"></span>
            </a>
        </div>
    </section>

    <!-- Process -->
    <section class="process" id="process">
        <div class="process-bg-text">MÉTHODE</div>
        <div class="process-header">
            <span class="process-label">Notre approche</span>
            <h2 class="process-title">Un processus créatif<br>rigoureux</h2>
        </div>
        <div class="process-timeline">
            <div class="process-step">
                <div class="process-step-number">
                    <div class="process-step-number-circle"></div>
                    <span>01</span>
                </div>
                <h3 class="process-step-title">Écoute</h3>
                <p class="process-step-desc">Comprendre vos aspirations, votre mode de vie et vos contraintes pour définir ensemble le projet idéal.</p>
            </div>
            <div class="process-step">
                <div class="process-step-number">
                    <div class="process-step-number-circle"></div>
                    <span>02</span>
                </div>
                <h3 class="process-step-title">Conception</h3>
                <p class="process-step-desc">Élaborer des plans détaillés, des moodboards et des visualisations 3D pour concrétiser votre vision.</p>
            </div>
            <div class="process-step">
                <div class="process-step-number">
                    <div class="process-step-number-circle"></div>
                    <span>03</span>
                </div>
                <h3 class="process-step-title">Réalisation</h3>
                <p class="process-step-desc">Coordonner les artisans et superviser chaque détail pour garantir une exécution impeccable.</p>
            </div>
            <div class="process-step">
                <div class="process-step-number">
                    <div class="process-step-number-circle"></div>
                    <span>04</span>
                </div>
                <h3 class="process-step-title">Livraison</h3>
                <p class="process-step-desc">Vous remettre les clés d'un espace qui dépasse vos attentes et vous ressemble parfaitement.</p>
            </div>
        </div>
    </section>

    <!-- Contact -->
    <section class="contact" id="contact">
        <div class="contact-container">
            <div class="contact-left">
                <span class="contact-label">Parlons de votre projet</span>
                <h2 class="contact-title">Prêt à transformer votre espace ?</h2>
                <p class="contact-text">Chaque projet commence par une conversation. Contactez-nous pour échanger sur vos idées et découvrir comment nous pouvons les concrétiser ensemble.</p>
                <div class="contact-info">
                    <div class="contact-info-item">
                        <div class="contact-info-icon">✉</div>
                        <div>
                            <div class="contact-info-label">Email</div>
                            <div class="contact-info-text">contact@espace-design.fr</div>
                        </div>
                    </div>
                    <div class="contact-info-item">
                        <div class="contact-info-icon">☎</div>
                        <div>
                            <div class="contact-info-label">Téléphone</div>
                            <div class="contact-info-text">+33 1 42 68 75 90</div>
                        </div>
                    </div>
                    <div class="contact-info-item">
                        <div class="contact-info-icon">◎</div>
                        <div>
                            <div class="contact-info-label">Atelier</div>
                            <div class="contact-info-text">12 Rue de la Paix, 75002 Paris</div>
                        </div>
                    </div>
                </div>
            </div>
            <div class="contact-right">
                <form class="contact-form">
                    <div class="form-row">
                        <div class="form-group">
                            <label class="form-label">Nom</label>
                            <input type="text" class="form-input" placeholder="Votre nom">
                        </div>
                        <div class="form-group">
                            <label class="form-label">Email</label>
                            <input type="email" class="form-input" placeholder="votre@email.com">
                        </div>
                    </div>
                    <div class="form-group">
                        <label class="form-label">Type de projet</label>
                        <input type="text" class="form-input" placeholder="Résidentiel, Commercial, Hôtellerie...">
                    </div>
                    <div class="form-group">
                        <label class="form-label">Message</label>
                        <textarea class="form-textarea" placeholder="Décrivez votre projet..."></textarea>
                    </div>
                    <div class="form-submit">
                        <button type="submit"><span>Envoyer</span></button>
                    </div>
                </form>
            </div>
        </div>
    </section>

    <!-- Footer -->
    <footer class="footer">
        <div class="footer-content">
            <div class="footer-logo">ESPACE</div>
            <div class="footer-links">
                <a href="#services">Services</a>
                <a href="#showcase">Réalisations</a>
                <a href="#process">Approche</a>
                <a href="#contact">Contact</a>
            </div>
            <span class="footer-copy">© 2024 ESPACE — Architecture d'Intérieur</span>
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

        // Preloader - Portes qui s'ouvrent
        const preloaderTl = gsap.timeline({
            onComplete: initPage
        });

        preloaderTl
            .to('.preloader-door.left', {
                xPercent: -100,
                duration: 1.2,
                delay: 1.5,
                ease: 'power4.inOut'
            })
            .to('.preloader-door.right', {
                xPercent: 100,
                duration: 1.2,
                ease: 'power4.inOut'
            }, '<')
            .set('.preloader', { display: 'none' });

        // Custom cursor
        const cursorMain = document.querySelector('.cursor-main');
        const cursorDot = document.querySelector('.cursor-dot');
        let mouseX = 0, mouseY = 0;
        let mainX = 0, mainY = 0;
        let dotX = 0, dotY = 0;

        document.addEventListener('mousemove', (e) => {
            mouseX = e.clientX;
            mouseY = e.clientY;
        });

        gsap.ticker.add(() => {
            mainX += (mouseX - mainX) * 0.15;
            mainY += (mouseY - mainY) * 0.15;
            dotX += (mouseX - dotX) * 0.4;
            dotY += (mouseY - dotY) * 0.4;

            gsap.set(cursorMain, { x: mainX - 20, y: mainY - 20 });
            gsap.set(cursorDot, { x: dotX - 3, y: dotY - 3 });
        });

        // Cursor hover effects
        document.querySelectorAll('a, button, .drawer-header, .drawer-feature').forEach(el => {
            el.addEventListener('mouseenter', () => cursorMain.classList.add('expand'));
            el.addEventListener('mouseleave', () => cursorMain.classList.remove('expand'));
        });

        function initPage() {
            // Hero animations
            const heroTl = gsap.timeline();

            heroTl
                .to('.hero-bg-shape', {
                    x: 0,
                    duration: 1.5,
                    ease: 'power4.out'
                })
                .to('.hero-tag span', {
                    y: 0,
                    duration: 1,
                    ease: 'power4.out'
                }, '-=1')
                .to('.hero-title .word span', {
                    y: 0,
                    duration: 1.2,
                    stagger: 0.08,
                    ease: 'power4.out'
                }, '-=0.8')
                .to('.hero-subtitle', {
                    opacity: 1,
                    y: 0,
                    duration: 1,
                    ease: 'power3.out'
                }, '-=0.5')
                .to('.hero-scroll-hint', {
                    opacity: 1,
                    duration: 0.8
                }, '-=0.3');

            // Drawer functionality
            const drawers = document.querySelectorAll('.drawer');

            drawers.forEach(drawer => {
                const header = drawer.querySelector('.drawer-header');
                const content = drawer.querySelector('.drawer-content');
                const inner = drawer.querySelector('.drawer-content-inner');

                header.addEventListener('click', () => {
                    const isActive = drawer.classList.contains('active');

                    // Close all drawers
                    drawers.forEach(d => {
                        d.classList.remove('active');
                        d.querySelector('.drawer-content').style.height = '0';
                    });

                    // Open clicked drawer if it wasn't active
                    if (!isActive) {
                        drawer.classList.add('active');
                        content.style.height = inner.offsetHeight + 'px';
                    }
                });
            });

            // ScrollTrigger for drawers section
            gsap.from('.drawers-title-container', {
                scrollTrigger: {
                    trigger: '.drawers-section',
                    start: 'top 80%',
                    once: true
                },
                opacity: 0,
                y: 50,
                duration: 1,
                ease: 'power3.out'
            });

            gsap.from('.drawer', {
                scrollTrigger: {
                    trigger: '.drawers-section',
                    start: 'top 60%',
                    once: true
                },
                opacity: 0,
                y: 30,
                duration: 0.8,
                stagger: 0.2,
                ease: 'power3.out'
            });

            // Showcase parallax
            gsap.to('.showcase-image img', {
                scrollTrigger: {
                    trigger: '.showcase',
                    start: 'top bottom',
                    end: 'bottom top',
                    scrub: 1
                },
                y: -100,
                scale: 1.1
            });

            gsap.from('.showcase-content > *', {
                scrollTrigger: {
                    trigger: '.showcase',
                    start: 'top 60%',
                    once: true
                },
                opacity: 0,
                y: 40,
                duration: 1,
                stagger: 0.2,
                ease: 'power3.out'
            });

            // Process steps animation
            const processSteps = document.querySelectorAll('.process-step');
            processSteps.forEach((step, i) => {
                ScrollTrigger.create({
                    trigger: step,
                    start: 'top 80%',
                    onEnter: () => {
                        setTimeout(() => {
                            step.classList.add('visible');
                        }, i * 200);
                    }
                });
            });

            // Background text parallax
            gsap.to('.process-bg-text', {
                scrollTrigger: {
                    trigger: '.process',
                    start: 'top bottom',
                    end: 'bottom top',
                    scrub: 1
                },
                x: -150
            });

            // Contact section animations
            gsap.from('.contact-left > *', {
                scrollTrigger: {
                    trigger: '.contact',
                    start: 'top 70%',
                    once: true
                },
                opacity: 0,
                x: -50,
                duration: 1,
                stagger: 0.15,
                ease: 'power3.out'
            });

            gsap.from('.contact-form .form-group, .contact-form .form-row, .contact-form .form-submit', {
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

            // Side navigation progress
            const sections = ['hero', 'services', 'showcase', 'process', 'contact'];
            const dots = document.querySelectorAll('.side-nav-dot');
            const progressBar = document.querySelector('.side-nav-progress');

            ScrollTrigger.create({
                trigger: 'body',
                start: 'top top',
                end: 'bottom bottom',
                onUpdate: (self) => {
                    progressBar.style.height = (self.progress * 100) + '%';

                    // Update active dot
                    const scrollPos = window.scrollY + window.innerHeight / 2;
                    sections.forEach((id, i) => {
                        const section = document.getElementById(id);
                        if (section) {
                            const top = section.offsetTop;
                            const bottom = top + section.offsetHeight;
                            if (scrollPos >= top && scrollPos < bottom) {
                                dots.forEach(d => d.classList.remove('active'));
                                dots[i].classList.add('active');
                            }
                        }
                    });
                }
            });

            // Dot click navigation
            dots.forEach(dot => {
                dot.addEventListener('click', () => {
                    const sectionId = dot.dataset.section;
                    const section = document.getElementById(sectionId);
                    if (section) {
                        gsap.to(window, {
                            duration: 1.2,
                            scrollTo: section,
                            ease: 'power3.inOut'
                        });
                    }
                });
            });
        }

        // Smooth scroll for anchor links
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
    <script src="https://cdnjs.cloudflare.com/ajax/libs/gsap/3.12.2/ScrollToPlugin.min.js"></script>
</body>
</html>
