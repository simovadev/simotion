<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>FRACTAL — Agence Créative</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Syne:wght@400;500;600;700;800&family=Space+Mono:wght@400;700&display=swap" rel="stylesheet">
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        :root {
            --black: #0D0D0D;
            --dark: #1A1A1A;
            --gray: #333333;
            --silver: #888888;
            --cream: #F2F0ED;
            --white: #FFFFFF;
            --accent-1: #FF5F1F;
            --accent-2: #00D4AA;
            --accent-3: #7B61FF;
            --accent-4: #FFD93D;
        }

        html {
            scroll-behavior: smooth;
        }

        body {
            font-family: 'Syne', sans-serif;
            background: var(--black);
            color: var(--cream);
            overflow-x: hidden;
            cursor: none;
        }

        /* Preloader - Glitch effect */
        .preloader {
            position: fixed;
            inset: 0;
            background: var(--black);
            z-index: 10000;
            display: flex;
            align-items: center;
            justify-content: center;
        }

        .preloader-text {
            font-size: clamp(4rem, 15vw, 12rem);
            font-weight: 800;
            letter-spacing: -0.05em;
            position: relative;
        }

        .preloader-text::before,
        .preloader-text::after {
            content: 'FRACTAL';
            position: absolute;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
        }

        .preloader-text::before {
            color: var(--accent-1);
            animation: glitch-1 0.3s infinite;
            clip-path: polygon(0 0, 100% 0, 100% 45%, 0 45%);
        }

        .preloader-text::after {
            color: var(--accent-2);
            animation: glitch-2 0.3s infinite;
            clip-path: polygon(0 55%, 100% 55%, 100% 100%, 0 100%);
        }

        @keyframes glitch-1 {
            0%, 100% { transform: translate(0); }
            20% { transform: translate(-3px, 3px); }
            40% { transform: translate(3px, -3px); }
            60% { transform: translate(-3px, -3px); }
            80% { transform: translate(3px, 3px); }
        }

        @keyframes glitch-2 {
            0%, 100% { transform: translate(0); }
            20% { transform: translate(3px, -3px); }
            40% { transform: translate(-3px, 3px); }
            60% { transform: translate(3px, 3px); }
            80% { transform: translate(-3px, -3px); }
        }

        /* Custom Cursor - Distortion blob */
        .cursor-blob {
            width: 40px;
            height: 40px;
            background: var(--accent-1);
            border-radius: 50%;
            position: fixed;
            pointer-events: none;
            z-index: 9999;
            mix-blend-mode: difference;
            filter: blur(0px);
            transition: transform 0.1s ease, filter 0.3s ease, width 0.3s ease, height 0.3s ease;
        }

        .cursor-blob.distort {
            width: 80px;
            height: 80px;
            filter: blur(10px);
            border-radius: 40% 60% 70% 30% / 40% 50% 60% 50%;
            animation: morph 2s ease infinite;
        }

        @keyframes morph {
            0%, 100% { border-radius: 40% 60% 70% 30% / 40% 50% 60% 50%; }
            25% { border-radius: 70% 30% 50% 50% / 30% 30% 70% 70%; }
            50% { border-radius: 30% 60% 70% 40% / 50% 60% 30% 60%; }
            75% { border-radius: 60% 40% 30% 70% / 60% 30% 70% 40%; }
        }

        .cursor-ring {
            width: 60px;
            height: 60px;
            border: 1px solid var(--cream);
            border-radius: 50%;
            position: fixed;
            pointer-events: none;
            z-index: 9998;
            opacity: 0.5;
            transition: transform 0.2s ease, opacity 0.3s ease;
        }

        .cursor-ring.hide {
            opacity: 0;
            transform: scale(0);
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
            font-size: 1.25rem;
            font-weight: 800;
            color: var(--cream);
            text-decoration: none;
            letter-spacing: -0.02em;
        }

        .logo span {
            color: var(--accent-1);
        }

        .header-cta {
            font-family: 'Space Mono', monospace;
            font-size: 0.7rem;
            letter-spacing: 0.1em;
            text-transform: uppercase;
            padding: 1rem 2rem;
            background: var(--cream);
            color: var(--black);
            text-decoration: none;
            position: relative;
            overflow: hidden;
            transition: color 0.4s ease;
        }

        .header-cta::before {
            content: '';
            position: absolute;
            top: 0;
            left: -100%;
            width: 100%;
            height: 100%;
            background: var(--accent-1);
            transition: left 0.4s ease;
        }

        .header-cta:hover::before {
            left: 0;
        }

        .header-cta:hover {
            color: var(--white);
        }

        .header-cta span {
            position: relative;
            z-index: 1;
        }

        /* Hero - Scattered elements */
        .hero {
            min-height: 100vh;
            display: flex;
            align-items: center;
            position: relative;
            overflow: hidden;
            padding: 8rem 4rem;
        }

        .hero-grid-bg {
            position: absolute;
            inset: 0;
            background-image:
                linear-gradient(rgba(255,255,255,0.03) 1px, transparent 1px),
                linear-gradient(90deg, rgba(255,255,255,0.03) 1px, transparent 1px);
            background-size: 100px 100px;
        }

        .hero-floating {
            position: absolute;
            font-family: 'Space Mono', monospace;
            font-size: 0.65rem;
            color: var(--silver);
            letter-spacing: 0.1em;
            text-transform: uppercase;
            opacity: 0;
        }

        .hero-floating.f1 { top: 20%; left: 10%; }
        .hero-floating.f2 { top: 30%; right: 15%; }
        .hero-floating.f3 { bottom: 25%; left: 20%; }
        .hero-floating.f4 { bottom: 35%; right: 10%; }

        .hero-shape {
            position: absolute;
            opacity: 0.1;
        }

        .hero-shape.circle {
            width: 300px;
            height: 300px;
            border: 2px solid var(--accent-2);
            border-radius: 50%;
            top: 10%;
            right: 20%;
        }

        .hero-shape.square {
            width: 200px;
            height: 200px;
            border: 2px solid var(--accent-3);
            bottom: 20%;
            left: 10%;
            transform: rotate(15deg);
        }

        .hero-shape.triangle {
            width: 0;
            height: 0;
            border-left: 100px solid transparent;
            border-right: 100px solid transparent;
            border-bottom: 173px solid var(--accent-4);
            opacity: 0.05;
            top: 40%;
            right: 5%;
        }

        .hero-content {
            position: relative;
            z-index: 2;
            max-width: 900px;
        }

        .hero-tag {
            font-family: 'Space Mono', monospace;
            font-size: 0.75rem;
            letter-spacing: 0.3em;
            text-transform: uppercase;
            color: var(--accent-1);
            margin-bottom: 2rem;
            display: flex;
            align-items: center;
            gap: 1rem;
        }

        .hero-tag::before {
            content: '';
            width: 40px;
            height: 2px;
            background: var(--accent-1);
        }

        .hero-title {
            font-size: clamp(4rem, 12vw, 9rem);
            font-weight: 800;
            line-height: 0.9;
            letter-spacing: -0.04em;
            margin-bottom: 3rem;
        }

        .hero-title .line {
            display: block;
            overflow: hidden;
        }

        .hero-title .word {
            display: inline-block;
            transform: translateY(100%);
        }

        .hero-title .highlight {
            color: transparent;
            -webkit-text-stroke: 2px var(--cream);
            position: relative;
        }

        .hero-title .highlight::after {
            content: attr(data-text);
            position: absolute;
            top: 0;
            left: 0;
            color: var(--accent-1);
            clip-path: polygon(0 0, 0 0, 0 100%, 0 100%);
            transition: clip-path 0.6s ease;
        }

        .hero-title .highlight:hover::after {
            clip-path: polygon(0 0, 100% 0, 100% 100%, 0 100%);
        }

        .hero-desc {
            font-size: 1.1rem;
            line-height: 1.8;
            color: var(--silver);
            max-width: 500px;
            opacity: 0;
            transform: translateY(30px);
        }

        .hero-scroll-indicator {
            position: absolute;
            bottom: 4rem;
            right: 4rem;
            display: flex;
            align-items: center;
            gap: 1.5rem;
            opacity: 0;
        }

        .hero-scroll-text {
            font-family: 'Space Mono', monospace;
            font-size: 0.65rem;
            letter-spacing: 0.2em;
            text-transform: uppercase;
            color: var(--silver);
        }

        .hero-scroll-arrow {
            width: 50px;
            height: 50px;
            border: 1px solid var(--gray);
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            animation: bounceDown 2s ease infinite;
        }

        .hero-scroll-arrow svg {
            width: 20px;
            height: 20px;
            stroke: var(--cream);
        }

        @keyframes bounceDown {
            0%, 100% { transform: translateY(0); }
            50% { transform: translateY(10px); }
        }

        /* Services Section - Staggered layout */
        .services {
            padding: 12rem 4rem;
            position: relative;
        }

        .services-header {
            display: flex;
            justify-content: space-between;
            align-items: flex-end;
            margin-bottom: 8rem;
        }

        .services-title-group {
            max-width: 600px;
        }

        .services-label {
            font-family: 'Space Mono', monospace;
            font-size: 0.7rem;
            letter-spacing: 0.3em;
            text-transform: uppercase;
            color: var(--accent-2);
            margin-bottom: 1.5rem;
        }

        .services-title {
            font-size: clamp(3rem, 8vw, 5rem);
            font-weight: 800;
            line-height: 1;
            letter-spacing: -0.03em;
        }

        .services-count {
            font-size: 10rem;
            font-weight: 800;
            color: var(--dark);
            line-height: 1;
            letter-spacing: -0.05em;
        }

        .services-list {
            display: flex;
            flex-direction: column;
            gap: 0;
        }

        .service-item {
            display: flex;
            align-items: center;
            padding: 4rem 0;
            border-bottom: 1px solid var(--gray);
            position: relative;
            cursor: pointer;
            transition: all 0.4s ease;
        }

        .service-item:hover {
            padding-left: 3rem;
        }

        .service-number {
            font-family: 'Space Mono', monospace;
            font-size: 0.75rem;
            color: var(--silver);
            width: 80px;
            flex-shrink: 0;
        }

        .service-name {
            font-size: clamp(2rem, 5vw, 4rem);
            font-weight: 700;
            letter-spacing: -0.02em;
            flex: 1;
            transition: color 0.4s ease;
        }

        .service-item:hover .service-name {
            color: var(--accent-1);
        }

        .service-tags {
            display: flex;
            gap: 1rem;
            opacity: 0;
            transform: translateX(20px);
            transition: all 0.4s ease;
        }

        .service-item:hover .service-tags {
            opacity: 1;
            transform: translateX(0);
        }

        .service-tag {
            font-family: 'Space Mono', monospace;
            font-size: 0.6rem;
            letter-spacing: 0.1em;
            text-transform: uppercase;
            padding: 0.5rem 1rem;
            border: 1px solid var(--gray);
            color: var(--silver);
        }

        .service-arrow {
            width: 60px;
            height: 60px;
            border: 1px solid var(--gray);
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            margin-left: 3rem;
            transition: all 0.4s ease;
        }

        .service-arrow svg {
            width: 24px;
            height: 24px;
            stroke: var(--silver);
            transform: rotate(-45deg);
            transition: all 0.4s ease;
        }

        .service-item:hover .service-arrow {
            background: var(--accent-1);
            border-color: var(--accent-1);
        }

        .service-item:hover .service-arrow svg {
            stroke: var(--black);
            transform: rotate(0deg);
        }

        /* Work Section - Asymmetric showcase */
        .work {
            padding: 12rem 4rem;
            background: var(--dark);
            position: relative;
            overflow: hidden;
        }

        .work-header {
            text-align: center;
            margin-bottom: 8rem;
        }

        .work-label {
            font-family: 'Space Mono', monospace;
            font-size: 0.7rem;
            letter-spacing: 0.3em;
            text-transform: uppercase;
            color: var(--accent-3);
            margin-bottom: 1.5rem;
        }

        .work-title {
            font-size: clamp(3rem, 8vw, 5rem);
            font-weight: 800;
            line-height: 1;
            letter-spacing: -0.03em;
        }

        .work-showcase {
            display: flex;
            gap: 4rem;
            align-items: flex-start;
        }

        .work-main {
            flex: 2;
            position: relative;
        }

        .work-main-image {
            width: 100%;
            aspect-ratio: 16/10;
            overflow: hidden;
            position: relative;
        }

        .work-main-image img {
            width: 100%;
            height: 100%;
            object-fit: cover;
            filter: grayscale(100%);
            transition: filter 0.6s ease, transform 0.6s ease;
        }

        .work-main:hover .work-main-image img {
            filter: grayscale(0%);
            transform: scale(1.05);
        }

        .work-main-overlay {
            position: absolute;
            inset: 0;
            background: linear-gradient(to top, var(--black), transparent 50%);
        }

        .work-main-info {
            position: absolute;
            bottom: 3rem;
            left: 3rem;
            right: 3rem;
        }

        .work-main-client {
            font-family: 'Space Mono', monospace;
            font-size: 0.65rem;
            letter-spacing: 0.2em;
            text-transform: uppercase;
            color: var(--accent-1);
            margin-bottom: 1rem;
        }

        .work-main-title {
            font-size: 2.5rem;
            font-weight: 700;
            letter-spacing: -0.02em;
            margin-bottom: 1rem;
        }

        .work-main-tags {
            display: flex;
            gap: 0.75rem;
        }

        .work-main-tag {
            font-family: 'Space Mono', monospace;
            font-size: 0.6rem;
            letter-spacing: 0.1em;
            text-transform: uppercase;
            padding: 0.5rem 1rem;
            background: rgba(255,255,255,0.1);
        }

        .work-side {
            flex: 1;
            display: flex;
            flex-direction: column;
            gap: 3rem;
            padding-top: 8rem;
        }

        .work-side-item {
            position: relative;
            cursor: pointer;
        }

        .work-side-image {
            width: 100%;
            aspect-ratio: 4/3;
            overflow: hidden;
        }

        .work-side-image img {
            width: 100%;
            height: 100%;
            object-fit: cover;
            filter: grayscale(100%);
            transition: filter 0.4s ease, transform 0.4s ease;
        }

        .work-side-item:hover .work-side-image img {
            filter: grayscale(0%);
            transform: scale(1.05);
        }

        .work-side-info {
            margin-top: 1.5rem;
        }

        .work-side-client {
            font-family: 'Space Mono', monospace;
            font-size: 0.6rem;
            letter-spacing: 0.15em;
            text-transform: uppercase;
            color: var(--accent-2);
            margin-bottom: 0.5rem;
        }

        .work-side-title {
            font-size: 1.25rem;
            font-weight: 600;
        }

        /* Stats Section */
        .stats {
            padding: 8rem 4rem;
            background: var(--black);
        }

        .stats-grid {
            display: flex;
            justify-content: center;
            gap: 0;
            max-width: 1200px;
            margin: 0 auto;
        }

        .stat {
            flex: 1;
            padding: 4rem;
            border-left: 1px solid var(--gray);
            text-align: center;
            position: relative;
        }

        .stat:first-child {
            border-left: none;
        }

        .stat-value {
            font-size: clamp(4rem, 10vw, 7rem);
            font-weight: 800;
            line-height: 1;
            letter-spacing: -0.03em;
            transform: scale(0);
            transition: transform 0.6s cubic-bezier(0.34, 1.56, 0.64, 1);
        }

        .stat.visible .stat-value {
            transform: scale(1);
        }

        .stat:nth-child(1) .stat-value { color: var(--accent-1); }
        .stat:nth-child(2) .stat-value { color: var(--accent-2); }
        .stat:nth-child(3) .stat-value { color: var(--accent-3); }
        .stat:nth-child(4) .stat-value { color: var(--accent-4); }

        .stat-label {
            font-family: 'Space Mono', monospace;
            font-size: 0.7rem;
            letter-spacing: 0.2em;
            text-transform: uppercase;
            color: var(--silver);
            margin-top: 1rem;
        }

        /* Contact Section */
        .contact {
            padding: 12rem 4rem;
            position: relative;
            overflow: hidden;
        }

        .contact-bg-text {
            position: absolute;
            top: 50%;
            left: 50%;
            transform: translate(-50%, -50%);
            font-size: clamp(15rem, 40vw, 50rem);
            font-weight: 800;
            color: var(--dark);
            white-space: nowrap;
            pointer-events: none;
            letter-spacing: -0.05em;
        }

        .contact-content {
            position: relative;
            z-index: 2;
            max-width: 900px;
            margin: 0 auto;
            text-align: center;
        }

        .contact-label {
            font-family: 'Space Mono', monospace;
            font-size: 0.7rem;
            letter-spacing: 0.3em;
            text-transform: uppercase;
            color: var(--accent-4);
            margin-bottom: 2rem;
        }

        .contact-title {
            font-size: clamp(3rem, 8vw, 6rem);
            font-weight: 800;
            line-height: 1;
            letter-spacing: -0.03em;
            margin-bottom: 3rem;
        }

        .contact-email {
            font-size: clamp(1.5rem, 4vw, 2.5rem);
            font-weight: 600;
            color: var(--cream);
            text-decoration: none;
            position: relative;
            display: inline-block;
            transition: color 0.4s ease;
        }

        .contact-email::after {
            content: '';
            position: absolute;
            bottom: -5px;
            left: 0;
            width: 100%;
            height: 3px;
            background: var(--accent-1);
            transform: scaleX(0);
            transform-origin: right;
            transition: transform 0.4s ease;
        }

        .contact-email:hover {
            color: var(--accent-1);
        }

        .contact-email:hover::after {
            transform: scaleX(1);
            transform-origin: left;
        }

        .contact-social {
            display: flex;
            justify-content: center;
            gap: 2rem;
            margin-top: 4rem;
        }

        .contact-social-link {
            font-family: 'Space Mono', monospace;
            font-size: 0.7rem;
            letter-spacing: 0.1em;
            text-transform: uppercase;
            color: var(--silver);
            text-decoration: none;
            padding: 1rem 1.5rem;
            border: 1px solid var(--gray);
            transition: all 0.4s ease;
        }

        .contact-social-link:hover {
            background: var(--cream);
            color: var(--black);
            border-color: var(--cream);
        }

        /* Footer */
        .footer {
            padding: 4rem;
            border-top: 1px solid var(--gray);
        }

        .footer-content {
            max-width: 1400px;
            margin: 0 auto;
            display: flex;
            justify-content: space-between;
            align-items: center;
        }

        .footer-logo {
            font-size: 1.25rem;
            font-weight: 800;
            letter-spacing: -0.02em;
        }

        .footer-logo span {
            color: var(--accent-1);
        }

        .footer-links {
            display: flex;
            gap: 3rem;
        }

        .footer-links a {
            font-family: 'Space Mono', monospace;
            font-size: 0.65rem;
            letter-spacing: 0.1em;
            text-transform: uppercase;
            color: var(--silver);
            text-decoration: none;
            transition: color 0.3s ease;
        }

        .footer-links a:hover {
            color: var(--accent-1);
        }

        .footer-copy {
            font-family: 'Space Mono', monospace;
            font-size: 0.6rem;
            color: var(--gray);
        }

        /* Demo Badge */
        .demo-badge {
            position: fixed;
            bottom: 2rem;
            right: 2rem;
            padding: 1rem 1.5rem;
            background: var(--dark);
            border: 1px solid var(--gray);
            text-decoration: none;
            display: flex;
            align-items: center;
            gap: 0.75rem;
            z-index: 100;
            transition: all 0.3s ease;
        }

        .demo-badge:hover {
            transform: translateY(-3px);
            border-color: var(--accent-1);
        }

        .demo-badge-dot {
            width: 6px;
            height: 6px;
            background: var(--accent-1);
            border-radius: 50%;
            animation: pulse 2s infinite;
        }

        @keyframes pulse {
            0%, 100% { opacity: 1; transform: scale(1); }
            50% { opacity: 0.5; transform: scale(1.2); }
        }

        .demo-badge-text {
            font-family: 'Space Mono', monospace;
            font-size: 0.6rem;
            letter-spacing: 0.1em;
            text-transform: uppercase;
            color: var(--silver);
        }

        .demo-badge-text strong {
            color: var(--cream);
        }

        /* Responsive */
        @media (max-width: 1024px) {
            .header {
                padding: 1.5rem 2rem;
            }

            .hero {
                padding: 8rem 2rem;
            }

            .hero-floating {
                display: none;
            }

            .hero-scroll-indicator {
                display: none;
            }

            .services {
                padding: 8rem 2rem;
            }

            .services-header {
                flex-direction: column;
                align-items: flex-start;
                gap: 2rem;
            }

            .services-count {
                display: none;
            }

            .service-tags {
                display: none;
            }

            .work {
                padding: 8rem 2rem;
            }

            .work-showcase {
                flex-direction: column;
            }

            .work-side {
                flex-direction: row;
                padding-top: 0;
            }

            .work-side-item {
                flex: 1;
            }

            .stats {
                padding: 6rem 2rem;
            }

            .stats-grid {
                flex-wrap: wrap;
            }

            .stat {
                flex: 0 0 50%;
                border-bottom: 1px solid var(--gray);
            }

            .stat:nth-child(2) {
                border-left: 1px solid var(--gray);
            }

            .stat:nth-child(3),
            .stat:nth-child(4) {
                border-bottom: none;
            }

            .stat:nth-child(4) {
                border-left: 1px solid var(--gray);
            }

            .contact {
                padding: 8rem 2rem;
            }

            .footer {
                padding: 2rem;
            }

            .footer-content {
                flex-direction: column;
                gap: 2rem;
                text-align: center;
            }

            .cursor-blob, .cursor-ring {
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

            .service-item {
                flex-wrap: wrap;
                gap: 1rem;
            }

            .service-arrow {
                margin-left: auto;
            }

            .work-side {
                flex-direction: column;
            }

            .stat {
                flex: 0 0 100%;
                border-left: none !important;
            }

            .stat:nth-child(3) {
                border-bottom: 1px solid var(--gray);
            }

            .contact-social {
                flex-direction: column;
                gap: 1rem;
            }
        }
    </style>
</head>
<body>
    <!-- Preloader -->
    <div class="preloader" id="preloader">
        <div class="preloader-text">FRACTAL</div>
    </div>

    <!-- Custom Cursor -->
    <div class="cursor-blob"></div>
    <div class="cursor-ring"></div>

    <!-- Header -->
    <header class="header">
        <a href="#" class="logo">FRACTAL<span>.</span></a>
        <a href="#contact" class="header-cta"><span>Démarrer un projet</span></a>
    </header>

    <!-- Hero -->
    <section class="hero">
        <div class="hero-grid-bg"></div>
        <div class="hero-shape circle"></div>
        <div class="hero-shape square"></div>
        <div class="hero-shape triangle"></div>
        <span class="hero-floating f1">Design • Branding</span>
        <span class="hero-floating f2">Web • Mobile</span>
        <span class="hero-floating f3">Motion • 3D</span>
        <span class="hero-floating f4">Strategy • UX</span>

        <div class="hero-content">
            <div class="hero-tag">Agence créative Paris</div>
            <h1 class="hero-title">
                <span class="line"><span class="word">Nous</span></span>
                <span class="line"><span class="word">créons</span> <span class="word">des</span></span>
                <span class="line"><span class="word highlight" data-text="marques">marques</span></span>
                <span class="line"><span class="word highlight" data-text="mémorables">mémorables</span></span>
            </h1>
            <p class="hero-desc">Stratégie, design et technologie pour des expériences digitales qui transforment les marques et inspirent les audiences.</p>
        </div>

        <div class="hero-scroll-indicator">
            <span class="hero-scroll-text">Scroll</span>
            <div class="hero-scroll-arrow">
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                    <path d="M12 5v14M5 12l7 7 7-7"/>
                </svg>
            </div>
        </div>
    </section>

    <!-- Services -->
    <section class="services" id="services">
        <div class="services-header">
            <div class="services-title-group">
                <span class="services-label">Nos expertises</span>
                <h2 class="services-title">Ce que nous faisons de mieux</h2>
            </div>
            <div class="services-count">04</div>
        </div>
        <div class="services-list">
            <div class="service-item">
                <span class="service-number">01</span>
                <h3 class="service-name">Branding & Identité</h3>
                <div class="service-tags">
                    <span class="service-tag">Logo</span>
                    <span class="service-tag">Charte</span>
                    <span class="service-tag">Naming</span>
                </div>
                <div class="service-arrow">
                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                        <path d="M5 12h14M12 5l7 7-7 7"/>
                    </svg>
                </div>
            </div>
            <div class="service-item">
                <span class="service-number">02</span>
                <h3 class="service-name">Design Digital</h3>
                <div class="service-tags">
                    <span class="service-tag">UI/UX</span>
                    <span class="service-tag">Web</span>
                    <span class="service-tag">App</span>
                </div>
                <div class="service-arrow">
                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                        <path d="M5 12h14M12 5l7 7-7 7"/>
                    </svg>
                </div>
            </div>
            <div class="service-item">
                <span class="service-number">03</span>
                <h3 class="service-name">Motion & 3D</h3>
                <div class="service-tags">
                    <span class="service-tag">Animation</span>
                    <span class="service-tag">Vidéo</span>
                    <span class="service-tag">CGI</span>
                </div>
                <div class="service-arrow">
                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                        <path d="M5 12h14M12 5l7 7-7 7"/>
                    </svg>
                </div>
            </div>
            <div class="service-item">
                <span class="service-number">04</span>
                <h3 class="service-name">Développement</h3>
                <div class="service-tags">
                    <span class="service-tag">Front-end</span>
                    <span class="service-tag">CMS</span>
                    <span class="service-tag">E-commerce</span>
                </div>
                <div class="service-arrow">
                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                        <path d="M5 12h14M12 5l7 7-7 7"/>
                    </svg>
                </div>
            </div>
        </div>
    </section>

    <!-- Work -->
    <section class="work" id="work">
        <div class="work-header">
            <span class="work-label">Projets sélectionnés</span>
            <h2 class="work-title">Nos dernières créations</h2>
        </div>
        <div class="work-showcase">
            <div class="work-main">
                <div class="work-main-image">
                    <img src="https://images.unsplash.com/photo-1618005182384-a83a8bd57fbe?w=1200&auto=format&fit=crop&q=80" alt="Projet NOVA">
                    <div class="work-main-overlay"></div>
                </div>
                <div class="work-main-info">
                    <span class="work-main-client">NOVA Tech</span>
                    <h3 class="work-main-title">Refonte complète de l'identité et du digital</h3>
                    <div class="work-main-tags">
                        <span class="work-main-tag">Branding</span>
                        <span class="work-main-tag">Web Design</span>
                        <span class="work-main-tag">Motion</span>
                    </div>
                </div>
            </div>
            <div class="work-side">
                <div class="work-side-item">
                    <div class="work-side-image">
                        <img src="https://images.unsplash.com/photo-1558655146-9f40138edfeb?w=600&auto=format&fit=crop&q=80" alt="Projet Bloom">
                    </div>
                    <div class="work-side-info">
                        <span class="work-side-client">Bloom Cosmetics</span>
                        <h4 class="work-side-title">E-commerce luxe & packaging</h4>
                    </div>
                </div>
                <div class="work-side-item">
                    <div class="work-side-image">
                        <img src="https://images.unsplash.com/photo-1551288049-bebda4e38f71?w=600&auto=format&fit=crop&q=80" alt="Projet Flow">
                    </div>
                    <div class="work-side-info">
                        <span class="work-side-client">Flow Finance</span>
                        <h4 class="work-side-title">Application mobile fintech</h4>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Stats -->
    <section class="stats">
        <div class="stats-grid">
            <div class="stat">
                <div class="stat-value">150+</div>
                <span class="stat-label">Projets</span>
            </div>
            <div class="stat">
                <div class="stat-value">12</div>
                <span class="stat-label">Années</span>
            </div>
            <div class="stat">
                <div class="stat-value">25</div>
                <span class="stat-label">Créatifs</span>
            </div>
            <div class="stat">
                <div class="stat-value">8</div>
                <span class="stat-label">Awards</span>
            </div>
        </div>
    </section>

    <!-- Contact -->
    <section class="contact" id="contact">
        <div class="contact-bg-text">HELLO</div>
        <div class="contact-content">
            <span class="contact-label">Parlons de votre projet</span>
            <h2 class="contact-title">Prêt à créer quelque chose d'unique ?</h2>
            <a href="mailto:hello@fractal.studio" class="contact-email">hello@fractal.studio</a>
            <div class="contact-social">
                <a href="#" class="contact-social-link">Instagram</a>
                <a href="#" class="contact-social-link">Behance</a>
                <a href="#" class="contact-social-link">LinkedIn</a>
                <a href="#" class="contact-social-link">Dribbble</a>
            </div>
        </div>
    </section>

    <!-- Footer -->
    <footer class="footer">
        <div class="footer-content">
            <div class="footer-logo">FRACTAL<span>.</span></div>
            <div class="footer-links">
                <a href="#services">Services</a>
                <a href="#work">Projets</a>
                <a href="#contact">Contact</a>
            </div>
            <span class="footer-copy">© 2024 FRACTAL Studio — Paris</span>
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
            .to('.preloader-text', {
                scale: 50,
                opacity: 0,
                duration: 1,
                delay: 2,
                ease: 'power4.in'
            })
            .set('.preloader', { display: 'none' });

        // Custom cursor
        const cursorBlob = document.querySelector('.cursor-blob');
        const cursorRing = document.querySelector('.cursor-ring');
        let mouseX = 0, mouseY = 0;
        let blobX = 0, blobY = 0;
        let ringX = 0, ringY = 0;

        document.addEventListener('mousemove', (e) => {
            mouseX = e.clientX;
            mouseY = e.clientY;
        });

        gsap.ticker.add(() => {
            blobX += (mouseX - blobX) * 0.15;
            blobY += (mouseY - blobY) * 0.15;
            ringX += (mouseX - ringX) * 0.08;
            ringY += (mouseY - ringY) * 0.08;

            gsap.set(cursorBlob, { x: blobX - 20, y: blobY - 20 });
            gsap.set(cursorRing, { x: ringX - 30, y: ringY - 30 });
        });

        // Cursor distortion on hover
        document.querySelectorAll('a, button, .service-item, .work-main, .work-side-item').forEach(el => {
            el.addEventListener('mouseenter', () => {
                cursorBlob.classList.add('distort');
                cursorRing.classList.add('hide');
            });
            el.addEventListener('mouseleave', () => {
                cursorBlob.classList.remove('distort');
                cursorRing.classList.remove('hide');
            });
        });

        function initPage() {
            // Hero animations
            gsap.to('.hero-title .word', {
                y: 0,
                duration: 1.2,
                stagger: 0.08,
                ease: 'power4.out'
            });

            gsap.to('.hero-desc', {
                opacity: 1,
                y: 0,
                duration: 1,
                delay: 0.8,
                ease: 'power3.out'
            });

            gsap.to('.hero-floating', {
                opacity: 1,
                duration: 0.8,
                stagger: 0.2,
                delay: 1,
                ease: 'power3.out'
            });

            gsap.to('.hero-scroll-indicator', {
                opacity: 1,
                duration: 0.8,
                delay: 1.5
            });

            // Floating elements parallax
            gsap.utils.toArray('.hero-floating').forEach((el, i) => {
                gsap.to(el, {
                    y: (i % 2 === 0 ? -50 : 50),
                    scrollTrigger: {
                        trigger: '.hero',
                        start: 'top top',
                        end: 'bottom top',
                        scrub: 1
                    }
                });
            });

            // Shape parallax
            gsap.to('.hero-shape.circle', {
                y: -100,
                rotation: 90,
                scrollTrigger: {
                    trigger: '.hero',
                    start: 'top top',
                    end: 'bottom top',
                    scrub: 1
                }
            });

            gsap.to('.hero-shape.square', {
                y: -80,
                rotation: 45,
                scrollTrigger: {
                    trigger: '.hero',
                    start: 'top top',
                    end: 'bottom top',
                    scrub: 1
                }
            });

            // Services animations
            gsap.fromTo('.services-header > *',
                { opacity: 0, y: 50 },
                {
                    scrollTrigger: {
                        trigger: '.services',
                        start: 'top 70%',
                        once: true
                    },
                    opacity: 1,
                    y: 0,
                    duration: 1,
                    stagger: 0.2,
                    ease: 'power3.out'
                }
            );

            gsap.fromTo('.service-item',
                { opacity: 0, x: -50 },
                {
                    scrollTrigger: {
                        trigger: '.services-list',
                        start: 'top 80%',
                        once: true
                    },
                    opacity: 1,
                    x: 0,
                    duration: 0.8,
                    stagger: 0.15,
                    ease: 'power3.out'
                }
            );

            // Work section animations
            gsap.fromTo('.work-header > *',
                { opacity: 0, y: 50 },
                {
                    scrollTrigger: {
                        trigger: '.work',
                        start: 'top 70%',
                        once: true
                    },
                    opacity: 1,
                    y: 0,
                    duration: 1,
                    stagger: 0.2,
                    ease: 'power3.out'
                }
            );

            gsap.fromTo('.work-main',
                { opacity: 0, x: -100 },
                {
                    scrollTrigger: {
                        trigger: '.work-showcase',
                        start: 'top 80%',
                        once: true
                    },
                    opacity: 1,
                    x: 0,
                    duration: 1.2,
                    ease: 'power3.out'
                }
            );

            gsap.fromTo('.work-side-item',
                { opacity: 0, y: 50 },
                {
                    scrollTrigger: {
                        trigger: '.work-side',
                        start: 'top 80%',
                        once: true
                    },
                    opacity: 1,
                    y: 0,
                    duration: 0.8,
                    stagger: 0.2,
                    ease: 'power3.out'
                }
            );

            // Stats animation
            const stats = document.querySelectorAll('.stat');
            stats.forEach((stat, i) => {
                ScrollTrigger.create({
                    trigger: stat,
                    start: 'top 85%',
                    onEnter: () => {
                        setTimeout(() => {
                            stat.classList.add('visible');
                        }, i * 150);
                    }
                });
            });

            // Contact animations
            gsap.fromTo('.contact-content > *',
                { opacity: 0, y: 40 },
                {
                    scrollTrigger: {
                        trigger: '.contact',
                        start: 'top 70%',
                        once: true
                    },
                    opacity: 1,
                    y: 0,
                    duration: 1,
                    stagger: 0.15,
                    ease: 'power3.out'
                }
            );

            // Background text parallax
            gsap.to('.contact-bg-text', {
                scrollTrigger: {
                    trigger: '.contact',
                    start: 'top bottom',
                    end: 'bottom top',
                    scrub: 1
                },
                x: -200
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
</body>
</html>
