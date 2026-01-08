<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Grain Noir - Coffee House | L'Art du Cafe</title>
    <meta name="description" content="Grain Noir - Coffee House d'exception. Torrefaction artisanale, cafes de specialite du monde entier.">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Syne:wght@400;500;600;700;800&family=Space+Mono:wght@400;700&display=swap" rel="stylesheet">
    <script src="https://cdnjs.cloudflare.com/ajax/libs/gsap/3.12.2/gsap.min.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/gsap/3.12.2/ScrollTrigger.min.js"></script>
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        :root {
            --noir: #1a1a1a;
            --blanc: #f8f6f3;
            --cafe: #8B4513;
            --creme: #D2B48C;
            --accent: #C41E3A;
        }

        html {
            scroll-behavior: smooth;
        }

        body {
            font-family: 'Syne', sans-serif;
            background: var(--blanc);
            color: var(--noir);
            overflow-x: hidden;
            cursor: none;
        }

        /* PRELOADER */
        .preloader {
            position: fixed;
            inset: 0;
            background: var(--noir);
            z-index: 9999;
            display: flex;
            flex-direction: column;
            align-items: center;
            justify-content: center;
        }

        .preloader-text {
            display: flex;
            overflow: hidden;
        }

        .preloader-letter {
            font-family: 'Syne', sans-serif;
            font-size: clamp(4rem, 15vw, 10rem);
            font-weight: 800;
            color: var(--creme);
            transform: translateY(100%);
        }

        .preloader-steam {
            position: absolute;
            bottom: 30%;
            display: flex;
            gap: 0.5rem;
        }

        .steam {
            width: 8px;
            height: 60px;
            background: linear-gradient(to top, var(--creme), transparent);
            border-radius: 50%;
            opacity: 0;
        }

        .preloader-cup {
            font-size: 4rem;
            margin-top: 2rem;
            opacity: 0;
        }

        /* CUSTOM CURSOR */
        .cursor {
            position: fixed;
            width: 40px;
            height: 40px;
            border: 2px solid var(--cafe);
            border-radius: 50%;
            pointer-events: none;
            z-index: 10000;
            transform: translate(-50%, -50%);
            transition: transform 0.1s, width 0.3s, height 0.3s, border-color 0.3s;
            mix-blend-mode: difference;
        }

        .cursor-dot {
            position: fixed;
            width: 8px;
            height: 8px;
            background: var(--creme);
            border-radius: 50%;
            pointer-events: none;
            z-index: 10001;
            transform: translate(-50%, -50%);
        }

        .cursor.hover {
            width: 60px;
            height: 60px;
            border-color: var(--creme);
        }

        /* NOISE OVERLAY */
        .noise {
            position: fixed;
            inset: 0;
            pointer-events: none;
            z-index: 9998;
            opacity: 0.03;
            background-image: url("data:image/svg+xml,%3Csvg viewBox='0 0 256 256' xmlns='http://www.w3.org/2000/svg'%3E%3Cfilter id='noise'%3E%3CfeTurbulence type='fractalNoise' baseFrequency='0.9' numOctaves='4' stitchTiles='stitch'/%3E%3C/filter%3E%3Crect width='100%25' height='100%25' filter='url(%23noise)'/%3E%3C/svg%3E");
        }

        /* HEADER */
        .header {
            position: fixed;
            top: 0;
            left: 0;
            right: 0;
            z-index: 100;
            display: flex;
            justify-content: space-between;
            align-items: center;
            padding: 1.5rem 4rem;
            mix-blend-mode: difference;
        }

        .logo {
            font-family: 'Space Mono', monospace;
            font-size: 0.9rem;
            font-weight: 700;
            color: var(--blanc);
            text-transform: uppercase;
            letter-spacing: 3px;
            text-decoration: none;
            opacity: 0;
        }

        .nav-links {
            display: flex;
            gap: 3rem;
        }

        .nav-link {
            font-family: 'Space Mono', monospace;
            font-size: 0.75rem;
            color: var(--blanc);
            text-decoration: none;
            text-transform: uppercase;
            letter-spacing: 2px;
            opacity: 0;
            position: relative;
        }

        .nav-link::after {
            content: '';
            position: absolute;
            bottom: -4px;
            left: 0;
            width: 0;
            height: 1px;
            background: var(--blanc);
            transition: width 0.4s cubic-bezier(0.23, 1, 0.32, 1);
        }

        .nav-link:hover::after {
            width: 100%;
        }

        .menu-btn {
            display: none;
            flex-direction: column;
            gap: 6px;
            cursor: pointer;
            background: none;
            border: none;
            padding: 10px;
        }

        .menu-btn span {
            width: 35px;
            height: 2px;
            background: var(--blanc);
            transition: 0.3s;
        }

        /* HERO */
        .hero {
            min-height: 100vh;
            display: grid;
            grid-template-columns: 1fr 1fr;
            position: relative;
            overflow: hidden;
        }

        .hero-left {
            background: var(--noir);
            display: flex;
            flex-direction: column;
            justify-content: center;
            padding: 6rem 4rem;
            position: relative;
            clip-path: polygon(0 0, 100% 0, 85% 100%, 0 100%);
        }

        .hero-bg-number {
            position: absolute;
            bottom: -5rem;
            left: -2rem;
            font-family: 'Space Mono', monospace;
            font-size: 35rem;
            font-weight: 700;
            color: rgba(255,255,255,0.02);
            line-height: 1;
            pointer-events: none;
            opacity: 0;
        }

        .hero-eyebrow {
            font-family: 'Space Mono', monospace;
            font-size: 0.75rem;
            color: var(--creme);
            text-transform: uppercase;
            letter-spacing: 4px;
            margin-bottom: 2rem;
            overflow: hidden;
        }

        .hero-eyebrow span {
            display: inline-block;
            transform: translateY(100%);
        }

        .hero-title {
            font-size: clamp(3.5rem, 8vw, 7rem);
            font-weight: 800;
            color: var(--blanc);
            line-height: 0.95;
            text-transform: uppercase;
            margin-bottom: 2rem;
            overflow: hidden;
        }

        .hero-title .line {
            display: block;
            overflow: hidden;
        }

        .hero-title .line span {
            display: inline-block;
            transform: translateY(100%);
        }

        .hero-title .outline {
            -webkit-text-stroke: 1px var(--blanc);
            -webkit-text-fill-color: transparent;
        }

        .hero-cta {
            display: inline-flex;
            align-items: center;
            gap: 1rem;
            color: var(--blanc);
            font-family: 'Space Mono', monospace;
            font-size: 0.8rem;
            text-transform: uppercase;
            letter-spacing: 2px;
            text-decoration: none;
            margin-top: 2rem;
            opacity: 0;
            transform: translateY(30px);
        }

        .hero-cta-line {
            width: 60px;
            height: 1px;
            background: var(--creme);
            transition: width 0.4s cubic-bezier(0.23, 1, 0.32, 1);
        }

        .hero-cta:hover .hero-cta-line {
            width: 100px;
        }

        .hero-right {
            position: relative;
            overflow: hidden;
        }

        .hero-image-wrapper {
            position: absolute;
            inset: 0;
            overflow: hidden;
        }

        .hero-right img {
            width: 100%;
            height: 100%;
            object-fit: cover;
            transform: scale(1.3);
            filter: brightness(0);
        }

        .hero-scroll {
            position: absolute;
            bottom: 4rem;
            right: 4rem;
            writing-mode: vertical-rl;
            font-family: 'Space Mono', monospace;
            font-size: 0.7rem;
            text-transform: uppercase;
            letter-spacing: 3px;
            color: var(--noir);
            display: flex;
            align-items: center;
            gap: 1rem;
            opacity: 0;
        }

        .hero-scroll::before {
            content: '';
            width: 1px;
            height: 80px;
            background: var(--noir);
            animation: scrollPulse 2s infinite;
        }

        @keyframes scrollPulse {
            0%, 100% { transform: scaleY(1); opacity: 1; }
            50% { transform: scaleY(0.5); opacity: 0.5; }
        }

        /* MARQUEE */
        .marquee {
            background: var(--noir);
            padding: 1.5rem 0;
            overflow: hidden;
        }

        .marquee-track {
            display: flex;
            animation: scroll 20s linear infinite;
        }

        .marquee-content {
            display: flex;
            gap: 4rem;
            padding-right: 4rem;
            white-space: nowrap;
        }

        .marquee-item {
            font-family: 'Space Mono', monospace;
            font-size: 0.85rem;
            color: var(--creme);
            text-transform: uppercase;
            letter-spacing: 3px;
            display: flex;
            align-items: center;
            gap: 1rem;
        }

        .marquee-item::before {
            content: '';
            width: 6px;
            height: 6px;
            background: var(--cafe);
            border-radius: 50%;
        }

        @keyframes scroll {
            0% { transform: translateX(0); }
            100% { transform: translateX(-50%); }
        }

        /* ORIGINS */
        .origins {
            padding: 10rem 4rem;
            background: var(--blanc);
            position: relative;
        }

        .origins-header {
            display: grid;
            grid-template-columns: 1fr 2fr;
            gap: 4rem;
            margin-bottom: 6rem;
        }

        .section-number {
            font-family: 'Space Mono', monospace;
            font-size: 0.75rem;
            color: var(--cafe);
            text-transform: uppercase;
            letter-spacing: 3px;
            opacity: 0;
            transform: translateY(20px);
        }

        .origins-title {
            font-size: clamp(2.5rem, 5vw, 4rem);
            font-weight: 700;
            line-height: 1.1;
            overflow: hidden;
        }

        .origins-title .word {
            display: inline-block;
            transform: translateY(100%);
            opacity: 0;
        }

        .origins-grid {
            display: grid;
            grid-template-columns: repeat(12, 1fr);
            gap: 2rem;
        }

        .origin-card {
            position: relative;
            overflow: hidden;
            opacity: 0;
            transform: translateY(80px) rotate(2deg);
        }

        .origin-card:nth-child(1) {
            grid-column: 1 / 5;
            grid-row: 1 / 3;
        }

        .origin-card:nth-child(2) {
            grid-column: 5 / 9;
        }

        .origin-card:nth-child(3) {
            grid-column: 9 / 13;
        }

        .origin-card:nth-child(4) {
            grid-column: 5 / 8;
        }

        .origin-card:nth-child(5) {
            grid-column: 8 / 13;
        }

        .origin-image-wrapper {
            overflow: hidden;
            position: relative;
        }

        .origin-image {
            width: 100%;
            aspect-ratio: 4/5;
            object-fit: cover;
            filter: grayscale(100%);
            transition: filter 0.6s, transform 0.6s;
            transform: scale(1.1);
        }

        .origin-card:nth-child(1) .origin-image {
            aspect-ratio: 3/4;
        }

        .origin-card:hover .origin-image {
            filter: grayscale(0%);
            transform: scale(1);
        }

        .origin-overlay {
            position: absolute;
            inset: 0;
            background: linear-gradient(to top, rgba(0,0,0,0.7), transparent);
            opacity: 0;
            transition: opacity 0.4s;
        }

        .origin-card:hover .origin-overlay {
            opacity: 1;
        }

        .origin-info {
            padding: 1.5rem 0;
        }

        .origin-country {
            font-family: 'Space Mono', monospace;
            font-size: 0.7rem;
            color: var(--cafe);
            text-transform: uppercase;
            letter-spacing: 2px;
            margin-bottom: 0.5rem;
        }

        .origin-name {
            font-size: 1.3rem;
            font-weight: 600;
        }

        .origin-price {
            font-family: 'Space Mono', monospace;
            font-size: 0.9rem;
            color: var(--cafe);
            margin-top: 0.5rem;
        }

        /* PROCESS */
        .process {
            background: var(--noir);
            color: var(--blanc);
            padding: 8rem 0;
            position: relative;
            overflow: hidden;
        }

        .process-bg-text {
            position: absolute;
            top: 50%;
            left: 50%;
            transform: translate(-50%, -50%);
            font-size: 20vw;
            font-weight: 800;
            color: rgba(255,255,255,0.02);
            white-space: nowrap;
            pointer-events: none;
        }

        .process-header {
            padding: 0 4rem;
            margin-bottom: 4rem;
        }

        .process-title {
            font-size: clamp(2rem, 4vw, 3.5rem);
            font-weight: 700;
            max-width: 600px;
            overflow: hidden;
        }

        .process-title .word {
            display: inline-block;
            transform: translateY(100%);
            opacity: 0;
        }

        .process-track {
            display: flex;
            gap: 0;
            padding: 0 4rem;
            overflow-x: auto;
            scrollbar-width: none;
            -ms-overflow-style: none;
        }

        .process-track::-webkit-scrollbar {
            display: none;
        }

        .process-step {
            min-width: 350px;
            padding: 3rem;
            border-left: 1px solid rgba(255,255,255,0.1);
            position: relative;
            opacity: 0;
            transform: translateX(50px);
        }

        .process-step:first-child {
            border-left: none;
        }

        .step-number {
            font-family: 'Space Mono', monospace;
            font-size: 5rem;
            font-weight: 700;
            color: rgba(255,255,255,0.05);
            position: absolute;
            top: 1rem;
            right: 2rem;
            transform: scale(0);
        }

        .step-icon {
            font-size: 2.5rem;
            margin-bottom: 2rem;
            transform: scale(0) rotate(-180deg);
        }

        .step-title {
            font-size: 1.4rem;
            font-weight: 600;
            margin-bottom: 1rem;
            opacity: 0;
            transform: translateY(20px);
        }

        .step-desc {
            font-size: 0.95rem;
            color: rgba(255,255,255,0.6);
            line-height: 1.7;
            opacity: 0;
        }

        /* SPACE */
        .space {
            height: 100vh;
            position: relative;
            overflow: hidden;
        }

        .space-bg {
            position: absolute;
            inset: 0;
        }

        .space-bg img {
            width: 100%;
            height: 100%;
            object-fit: cover;
        }

        .space-overlay {
            position: absolute;
            inset: 0;
            background: linear-gradient(to right, var(--noir) 0%, transparent 60%);
        }

        .space-content {
            position: absolute;
            left: 4rem;
            bottom: 4rem;
            max-width: 500px;
            color: var(--blanc);
        }

        .space-label {
            font-family: 'Space Mono', monospace;
            font-size: 0.75rem;
            text-transform: uppercase;
            letter-spacing: 3px;
            color: var(--creme);
            margin-bottom: 1.5rem;
            opacity: 0;
            transform: translateX(-30px);
        }

        .space-title {
            font-size: clamp(2rem, 4vw, 3rem);
            font-weight: 700;
            line-height: 1.2;
            margin-bottom: 1.5rem;
            overflow: hidden;
        }

        .space-title .line {
            display: block;
            overflow: hidden;
        }

        .space-title .line span {
            display: inline-block;
            transform: translateY(100%);
        }

        .space-text {
            font-size: 1rem;
            line-height: 1.8;
            opacity: 0;
        }

        /* MENU */
        .menu {
            padding: 10rem 4rem;
            background: var(--blanc);
            position: relative;
        }

        .menu-header {
            text-align: center;
            margin-bottom: 5rem;
        }

        .menu-title {
            font-size: clamp(2.5rem, 5vw, 4rem);
            font-weight: 700;
            overflow: hidden;
        }

        .menu-title span {
            display: inline-block;
            transform: translateY(100%);
        }

        .menu-grid {
            display: grid;
            grid-template-columns: repeat(2, 1fr);
            gap: 0;
            max-width: 1000px;
            margin: 0 auto;
        }

        .menu-item {
            padding: 2rem;
            border-bottom: 1px solid rgba(0,0,0,0.1);
            display: flex;
            justify-content: space-between;
            align-items: flex-start;
            transition: all 0.4s cubic-bezier(0.23, 1, 0.32, 1);
            opacity: 0;
            transform: translateX(-30px);
        }

        .menu-item:hover {
            background: rgba(139, 69, 19, 0.05);
            padding-left: 3rem;
        }

        .menu-item:nth-child(odd) {
            border-right: 1px solid rgba(0,0,0,0.1);
        }

        .menu-name {
            font-size: 1.2rem;
            font-weight: 600;
            margin-bottom: 0.25rem;
            transition: color 0.3s;
        }

        .menu-item:hover .menu-name {
            color: var(--cafe);
        }

        .menu-desc {
            font-size: 0.85rem;
            color: var(--cafe);
        }

        .menu-price {
            font-family: 'Space Mono', monospace;
            font-size: 1.1rem;
            font-weight: 700;
            opacity: 0;
            transform: translateX(20px);
            transition: all 0.4s;
        }

        .menu-item:hover .menu-price {
            opacity: 1;
            transform: translateX(0);
        }

        /* CONTACT */
        .contact {
            display: grid;
            grid-template-columns: 1fr 1fr;
            min-height: 80vh;
        }

        .contact-info {
            background: var(--noir);
            color: var(--blanc);
            padding: 6rem 4rem;
            display: flex;
            flex-direction: column;
            justify-content: center;
        }

        .contact-label {
            font-family: 'Space Mono', monospace;
            font-size: 0.75rem;
            text-transform: uppercase;
            letter-spacing: 3px;
            color: var(--creme);
            margin-bottom: 2rem;
            opacity: 0;
            transform: translateY(20px);
        }

        .contact-title {
            font-size: clamp(2rem, 4vw, 3rem);
            font-weight: 700;
            margin-bottom: 3rem;
            overflow: hidden;
        }

        .contact-title span {
            display: inline-block;
            transform: translateY(100%);
        }

        .contact-details {
            display: flex;
            flex-direction: column;
            gap: 2rem;
        }

        .contact-item {
            border-left: 2px solid var(--creme);
            padding-left: 1.5rem;
            opacity: 0;
            transform: translateX(-30px);
        }

        .contact-item-label {
            font-family: 'Space Mono', monospace;
            font-size: 0.7rem;
            text-transform: uppercase;
            letter-spacing: 2px;
            color: rgba(255,255,255,0.5);
            margin-bottom: 0.5rem;
        }

        .contact-item-value {
            font-size: 1.1rem;
        }

        .contact-form {
            background: var(--blanc);
            padding: 6rem 4rem;
            display: flex;
            flex-direction: column;
            justify-content: center;
        }

        .form-group {
            margin-bottom: 2rem;
            opacity: 0;
            transform: translateY(30px);
        }

        .form-label {
            font-family: 'Space Mono', monospace;
            font-size: 0.75rem;
            text-transform: uppercase;
            letter-spacing: 2px;
            margin-bottom: 0.75rem;
            display: block;
        }

        .form-input {
            width: 100%;
            padding: 1rem 0;
            background: transparent;
            border: none;
            border-bottom: 1px solid var(--noir);
            font-family: 'Syne', sans-serif;
            font-size: 1rem;
            transition: border-color 0.3s;
        }

        .form-input:focus {
            outline: none;
            border-color: var(--cafe);
        }

        .form-textarea {
            resize: none;
            min-height: 100px;
        }

        .form-submit {
            display: inline-flex;
            align-items: center;
            gap: 1rem;
            background: var(--noir);
            color: var(--blanc);
            padding: 1.25rem 2.5rem;
            border: none;
            font-family: 'Space Mono', monospace;
            font-size: 0.8rem;
            text-transform: uppercase;
            letter-spacing: 2px;
            cursor: pointer;
            transition: all 0.4s cubic-bezier(0.23, 1, 0.32, 1);
            position: relative;
            overflow: hidden;
            opacity: 0;
            transform: translateY(20px);
        }

        .form-submit::before {
            content: '';
            position: absolute;
            inset: 0;
            background: var(--cafe);
            transform: translateX(-100%);
            transition: transform 0.4s cubic-bezier(0.23, 1, 0.32, 1);
        }

        .form-submit:hover::before {
            transform: translateX(0);
        }

        .form-submit span {
            position: relative;
            z-index: 1;
        }

        .form-submit .arrow {
            transition: transform 0.4s;
        }

        .form-submit:hover .arrow {
            transform: translateX(5px);
        }

        /* FOOTER */
        .footer {
            background: var(--noir);
            color: var(--blanc);
            padding: 3rem 4rem;
            display: flex;
            justify-content: space-between;
            align-items: center;
        }

        .footer-logo {
            font-family: 'Space Mono', monospace;
            font-size: 0.9rem;
            font-weight: 700;
            text-transform: uppercase;
            letter-spacing: 3px;
        }

        .footer-links {
            display: flex;
            gap: 3rem;
        }

        .footer-link {
            font-family: 'Space Mono', monospace;
            font-size: 0.75rem;
            color: rgba(255,255,255,0.6);
            text-decoration: none;
            text-transform: uppercase;
            letter-spacing: 2px;
            transition: color 0.3s;
            position: relative;
        }

        .footer-link::after {
            content: '';
            position: absolute;
            bottom: -4px;
            left: 0;
            width: 0;
            height: 1px;
            background: var(--creme);
            transition: width 0.4s;
        }

        .footer-link:hover {
            color: var(--creme);
        }

        .footer-link:hover::after {
            width: 100%;
        }

        /* DEMO BADGE */
        .demo-badge {
            position: fixed;
            bottom: 2rem;
            right: 2rem;
            background: var(--noir);
            color: var(--blanc);
            padding: 0.75rem 1.5rem;
            font-family: 'Space Mono', monospace;
            font-size: 0.7rem;
            text-transform: uppercase;
            letter-spacing: 1px;
            text-decoration: none;
            z-index: 1000;
            display: flex;
            align-items: center;
            gap: 0.75rem;
            transform: translateY(100px);
        }

        .demo-badge::before {
            content: '';
            width: 8px;
            height: 8px;
            background: var(--accent);
            border-radius: 50%;
            animation: pulse 2s infinite;
        }

        @keyframes pulse {
            0%, 100% { opacity: 1; }
            50% { opacity: 0.4; }
        }

        /* RESPONSIVE */
        @media (max-width: 1024px) {
            body {
                cursor: auto;
            }

            .cursor, .cursor-dot {
                display: none;
            }

            .header {
                padding: 1.5rem 2rem;
            }

            .nav-links {
                display: none;
            }

            .menu-btn {
                display: flex;
            }

            .hero {
                grid-template-columns: 1fr;
            }

            .hero-left {
                clip-path: none;
                padding: 8rem 2rem 4rem;
                min-height: 70vh;
            }

            .hero-right {
                height: 50vh;
            }

            .hero-scroll {
                display: none;
            }

            .origins, .menu {
                padding: 6rem 2rem;
            }

            .origins-header {
                grid-template-columns: 1fr;
                gap: 1rem;
            }

            .origins-grid {
                grid-template-columns: 1fr 1fr;
            }

            .origin-card:nth-child(1),
            .origin-card:nth-child(2),
            .origin-card:nth-child(3),
            .origin-card:nth-child(4),
            .origin-card:nth-child(5) {
                grid-column: auto;
                grid-row: auto;
            }

            .process-header {
                padding: 0 2rem;
            }

            .process-track {
                padding: 0 2rem;
            }

            .space-content {
                left: 2rem;
                right: 2rem;
                bottom: 2rem;
            }

            .menu-grid {
                grid-template-columns: 1fr;
            }

            .menu-item:nth-child(odd) {
                border-right: none;
            }

            .menu-price {
                opacity: 1;
                transform: none;
            }

            .contact {
                grid-template-columns: 1fr;
            }

            .contact-info, .contact-form {
                padding: 4rem 2rem;
            }

            .footer {
                flex-direction: column;
                gap: 2rem;
                text-align: center;
                padding: 3rem 2rem;
            }

            .footer-links {
                flex-wrap: wrap;
                justify-content: center;
            }

            .demo-badge {
                bottom: 1rem;
                right: 1rem;
                left: 1rem;
                justify-content: center;
            }
        }

        @media (max-width: 600px) {
            .hero-title {
                font-size: clamp(2.5rem, 12vw, 4rem);
            }

            .origins-grid {
                grid-template-columns: 1fr;
            }

            .process-step {
                min-width: 280px;
            }
        }
    </style>
</head>
<body>
    <!-- PRELOADER -->
    <div class="preloader">
        <div class="preloader-steam">
            <div class="steam"></div>
            <div class="steam"></div>
            <div class="steam"></div>
        </div>
        <div class="preloader-text">
            <span class="preloader-letter">G</span>
            <span class="preloader-letter">R</span>
            <span class="preloader-letter">A</span>
            <span class="preloader-letter">I</span>
            <span class="preloader-letter">N</span>
        </div>
        <div class="preloader-cup"></div>
    </div>

    <!-- NOISE -->
    <div class="noise"></div>

    <!-- CUSTOM CURSOR -->
    <div class="cursor"></div>
    <div class="cursor-dot"></div>

    <!-- HEADER -->
    <header class="header">
        <a href="#" class="logo">Grain Noir</a>
        <nav class="nav-links">
            <a href="#origins" class="nav-link">Origines</a>
            <a href="#process" class="nav-link">Processus</a>
            <a href="#menu" class="nav-link">Menu</a>
            <a href="#contact" class="nav-link">Contact</a>
        </nav>
        <button class="menu-btn" aria-label="Menu">
            <span></span>
            <span></span>
        </button>
    </header>

    <!-- HERO -->
    <section class="hero">
        <div class="hero-left">
            <div class="hero-bg-number">01</div>
            <span class="hero-eyebrow"><span>Coffee House — Depuis 2018</span></span>
            <h1 class="hero-title">
                <span class="line"><span>L'art</span></span>
                <span class="line"><span class="outline">du cafe</span></span>
            </h1>
            <a href="#origins" class="hero-cta">
                <span class="hero-cta-line"></span>
                Decouvrir nos origines
            </a>
        </div>
        <div class="hero-right">
            <div class="hero-image-wrapper">
                <img src="https://images.unsplash.com/photo-1495474472287-4d71bcdd2085?w=1200&auto=format&fit=crop&q=80" alt="Cafe artisanal">
            </div>
            <div class="hero-scroll">Scroll</div>
        </div>
    </section>

    <!-- MARQUEE -->
    <div class="marquee">
        <div class="marquee-track">
            <div class="marquee-content">
                <span class="marquee-item">Torrefaction artisanale</span>
                <span class="marquee-item">Grains selectionnes</span>
                <span class="marquee-item">Commerce equitable</span>
                <span class="marquee-item">100% Arabica</span>
                <span class="marquee-item">Fraicheur garantie</span>
            </div>
            <div class="marquee-content">
                <span class="marquee-item">Torrefaction artisanale</span>
                <span class="marquee-item">Grains selectionnes</span>
                <span class="marquee-item">Commerce equitable</span>
                <span class="marquee-item">100% Arabica</span>
                <span class="marquee-item">Fraicheur garantie</span>
            </div>
        </div>
    </div>

    <!-- ORIGINS -->
    <section id="origins" class="origins">
        <div class="origins-header">
            <span class="section-number">02 — Origines</span>
            <h2 class="origins-title">
                <span class="word">Des</span>
                <span class="word">terroirs</span>
                <span class="word">d'exception</span>
                <span class="word">pour</span>
                <span class="word">des</span>
                <span class="word">aromes</span>
                <span class="word">uniques</span>
            </h2>
        </div>

        <div class="origins-grid">
            <div class="origin-card">
                <div class="origin-image-wrapper">
                    <img src="https://images.unsplash.com/photo-1447933601403-0c6688de566e?w=600&auto=format&fit=crop&q=80" alt="Ethiopie" class="origin-image">
                    <div class="origin-overlay"></div>
                </div>
                <div class="origin-info">
                    <span class="origin-country">Ethiopie</span>
                    <h3 class="origin-name">Yirgacheffe</h3>
                    <span class="origin-price">14.90 / 250g</span>
                </div>
            </div>

            <div class="origin-card">
                <div class="origin-image-wrapper">
                    <img src="https://images.unsplash.com/photo-1559056199-641a0ac8b55e?w=600&auto=format&fit=crop&q=80" alt="Colombie" class="origin-image">
                    <div class="origin-overlay"></div>
                </div>
                <div class="origin-info">
                    <span class="origin-country">Colombie</span>
                    <h3 class="origin-name">Huila Supremo</h3>
                    <span class="origin-price">12.50 / 250g</span>
                </div>
            </div>

            <div class="origin-card">
                <div class="origin-image-wrapper">
                    <img src="https://images.unsplash.com/photo-1514432324607-a09d9b4aefdd?w=600&auto=format&fit=crop&q=80" alt="Guatemala" class="origin-image">
                    <div class="origin-overlay"></div>
                </div>
                <div class="origin-info">
                    <span class="origin-country">Guatemala</span>
                    <h3 class="origin-name">Antigua</h3>
                    <span class="origin-price">15.90 / 250g</span>
                </div>
            </div>

            <div class="origin-card">
                <div class="origin-image-wrapper">
                    <img src="https://images.unsplash.com/photo-1498804103079-a6351b050096?w=600&auto=format&fit=crop&q=80" alt="Bresil" class="origin-image">
                    <div class="origin-overlay"></div>
                </div>
                <div class="origin-info">
                    <span class="origin-country">Bresil</span>
                    <h3 class="origin-name">Santos</h3>
                    <span class="origin-price">11.90 / 250g</span>
                </div>
            </div>

            <div class="origin-card">
                <div class="origin-image-wrapper">
                    <img src="https://images.unsplash.com/photo-1511920170033-f8396924c348?w=800&auto=format&fit=crop&q=80" alt="Kenya" class="origin-image">
                    <div class="origin-overlay"></div>
                </div>
                <div class="origin-info">
                    <span class="origin-country">Kenya</span>
                    <h3 class="origin-name">AA Nyeri</h3>
                    <span class="origin-price">16.90 / 250g</span>
                </div>
            </div>
        </div>
    </section>

    <!-- PROCESS -->
    <section id="process" class="process">
        <div class="process-bg-text">TORREFACTION</div>
        <div class="process-header">
            <span class="section-number" style="color: var(--creme);">03 — Processus</span>
            <h2 class="process-title">
                <span class="word">De</span>
                <span class="word">la</span>
                <span class="word">cerise</span>
                <span class="word">a</span>
                <span class="word">votre</span>
                <span class="word">tasse,</span>
                <span class="word">un</span>
                <span class="word">savoir-faire</span>
                <span class="word">artisanal</span>
            </h2>
        </div>

        <div class="process-track">
            <div class="process-step">
                <span class="step-number">01</span>
                <div class="step-icon"></div>
                <h3 class="step-title">Selection</h3>
                <p class="step-desc">Nous selectionnons les meilleurs lots directement aupres des producteurs que nous visitons chaque annee.</p>
            </div>

            <div class="process-step">
                <span class="step-number">02</span>
                <div class="step-icon"></div>
                <h3 class="step-title">Torrefaction</h3>
                <p class="step-desc">Chaque origine est torrefiee selon un profil unique, developpe pour reveler ses aromes specifiques.</p>
            </div>

            <div class="process-step">
                <span class="step-number">03</span>
                <div class="step-icon"></div>
                <h3 class="step-title">Degazage</h3>
                <p class="step-desc">48 heures de repos permettent au cafe de liberer le CO2 et d'exprimer tout son potentiel aromatique.</p>
            </div>

            <div class="process-step">
                <span class="step-number">04</span>
                <div class="step-icon"></div>
                <h3 class="step-title">Conditionnement</h3>
                <p class="step-desc">Emballage hermetique avec valve unidirectionnelle pour preserver la fraicheur jusqu'a l'ouverture.</p>
            </div>
        </div>
    </section>

    <!-- SPACE -->
    <section class="space">
        <div class="space-bg">
            <img src="https://images.unsplash.com/photo-1501339847302-ac426a4a7cbb?w=1920&auto=format&fit=crop&q=80" alt="Notre espace">
        </div>
        <div class="space-overlay"></div>
        <div class="space-content">
            <span class="space-label">04 — L'Espace</span>
            <h2 class="space-title">
                <span class="line"><span>Un lieu pense</span></span>
                <span class="line"><span>pour l'experience cafe</span></span>
            </h2>
            <p class="space-text">Notre coffee house est un espace ou le temps ralentit. Venez deguster, apprendre et partager votre passion du cafe dans un cadre intimiste et chaleureux.</p>
        </div>
    </section>

    <!-- MENU -->
    <section id="menu" class="menu">
        <div class="menu-header">
            <span class="section-number">05 — Menu</span>
            <h2 class="menu-title"><span>Notre carte</span></h2>
        </div>

        <div class="menu-grid">
            <div class="menu-item">
                <div>
                    <h3 class="menu-name">Espresso</h3>
                    <p class="menu-desc">Simple ou double</p>
                </div>
                <span class="menu-price">2.50</span>
            </div>

            <div class="menu-item">
                <div>
                    <h3 class="menu-name">Americano</h3>
                    <p class="menu-desc">Espresso allonge</p>
                </div>
                <span class="menu-price">3.00</span>
            </div>

            <div class="menu-item">
                <div>
                    <h3 class="menu-name">Flat White</h3>
                    <p class="menu-desc">Double ristretto, lait micro-mousse</p>
                </div>
                <span class="menu-price">4.50</span>
            </div>

            <div class="menu-item">
                <div>
                    <h3 class="menu-name">Cappuccino</h3>
                    <p class="menu-desc">Espresso, lait mousseux</p>
                </div>
                <span class="menu-price">4.00</span>
            </div>

            <div class="menu-item">
                <div>
                    <h3 class="menu-name">V60 Filter</h3>
                    <p class="menu-desc">Extraction douce, origine du jour</p>
                </div>
                <span class="menu-price">5.00</span>
            </div>

            <div class="menu-item">
                <div>
                    <h3 class="menu-name">Cold Brew</h3>
                    <p class="menu-desc">Infusion froide 24h</p>
                </div>
                <span class="menu-price">5.50</span>
            </div>
        </div>
    </section>

    <!-- CONTACT -->
    <section id="contact" class="contact">
        <div class="contact-info">
            <span class="contact-label">06 — Contact</span>
            <h2 class="contact-title"><span>Venez nous rencontrer</span></h2>

            <div class="contact-details">
                <div class="contact-item">
                    <span class="contact-item-label">Adresse</span>
                    <p class="contact-item-value">42 Rue du Cafe<br>75011 Paris</p>
                </div>
                <div class="contact-item">
                    <span class="contact-item-label">Horaires</span>
                    <p class="contact-item-value">Mar — Sam : 8h – 19h<br>Dim : 9h – 14h</p>
                </div>
                <div class="contact-item">
                    <span class="contact-item-label">Telephone</span>
                    <p class="contact-item-value">01 42 XX XX XX</p>
                </div>
            </div>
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
                <label class="form-label">Message</label>
                <textarea class="form-input form-textarea" placeholder="Votre message..."></textarea>
            </div>
            <button type="submit" class="form-submit">
                <span>Envoyer</span>
                <span class="arrow"></span>
            </button>
        </form>
    </section>

    <!-- FOOTER -->
    <footer class="footer">
        <span class="footer-logo">Grain Noir</span>
        <div class="footer-links">
            <a href="#origins" class="footer-link">Origines</a>
            <a href="#" class="footer-link">Instagram</a>
            <a href="#contact" class="footer-link">Contact</a>
        </div>
    </footer>

    <!-- DEMO BADGE -->
    <a href="{{ url('/') }}" class="demo-badge">
        Site demo — Soufiane Simmou
    </a>

    <script>
        gsap.registerPlugin(ScrollTrigger);

        // Preloader Animation
        const preloaderTl = gsap.timeline({
            onComplete: initPage
        });

        preloaderTl
            .to('.preloader-letter', {
                y: 0,
                duration: 0.8,
                stagger: 0.08,
                ease: 'back.out(1.7)'
            })
            .to('.steam', {
                opacity: 0.6,
                y: -40,
                duration: 1.5,
                stagger: 0.2,
                ease: 'power2.out',
                repeat: 1
            }, '-=0.5')
            .to('.preloader-cup', {
                opacity: 1,
                duration: 0.5,
                ease: 'power2.out'
            }, '-=2')
            .to('.preloader', {
                yPercent: -100,
                duration: 1,
                ease: 'power4.inOut',
                delay: 0.3
            });

        function initPage() {
            // Custom Cursor
            const cursor = document.querySelector('.cursor');
            const cursorDot = document.querySelector('.cursor-dot');
            let mouseX = 0, mouseY = 0;
            let cursorX = 0, cursorY = 0;

            document.addEventListener('mousemove', (e) => {
                mouseX = e.clientX;
                mouseY = e.clientY;
                gsap.to(cursorDot, { x: mouseX, y: mouseY, duration: 0.1 });
            });

            gsap.ticker.add(() => {
                cursorX += (mouseX - cursorX) * 0.15;
                cursorY += (mouseY - cursorY) * 0.15;
                gsap.set(cursor, { x: cursorX, y: cursorY });
            });

            // Hover effects
            const hoverElements = document.querySelectorAll('a, button, .origin-card, .menu-item');
            hoverElements.forEach(el => {
                el.addEventListener('mouseenter', () => cursor.classList.add('hover'));
                el.addEventListener('mouseleave', () => cursor.classList.remove('hover'));
            });

            // Header animations
            gsap.to('.logo', { opacity: 1, duration: 1, delay: 0.2 });
            gsap.to('.nav-link', { opacity: 1, duration: 0.8, stagger: 0.1, delay: 0.4 });

            // Hero animations
            const heroTl = gsap.timeline({ delay: 0.3 });
            heroTl
                .to('.hero-bg-number', { opacity: 1, duration: 1.5, ease: 'power2.out' })
                .to('.hero-eyebrow span', { y: 0, duration: 0.8, ease: 'power4.out' }, '-=1')
                .to('.hero-title .line span', {
                    y: 0,
                    duration: 1.2,
                    stagger: 0.15,
                    ease: 'power4.out'
                }, '-=0.6')
                .to('.hero-cta', {
                    opacity: 1,
                    y: 0,
                    duration: 0.8,
                    ease: 'power3.out'
                }, '-=0.5')
                .to('.hero-right img', {
                    scale: 1,
                    filter: 'brightness(1)',
                    duration: 1.8,
                    ease: 'power3.out'
                }, '-=1.5')
                .to('.hero-scroll', {
                    opacity: 1,
                    duration: 0.6
                }, '-=0.5');

            // Demo badge
            gsap.to('.demo-badge', { y: 0, duration: 0.8, delay: 1.5, ease: 'back.out(1.7)' });

            // Origins Section
            ScrollTrigger.create({
                trigger: '.origins',
                start: 'top 80%',
                onEnter: () => {
                    gsap.to('.origins .section-number', {
                        opacity: 1,
                        y: 0,
                        duration: 0.6,
                        ease: 'power3.out'
                    });
                    gsap.to('.origins-title .word', {
                        y: 0,
                        opacity: 1,
                        duration: 0.8,
                        stagger: 0.05,
                        ease: 'power4.out',
                        delay: 0.2
                    });
                }
            });

            // Origin cards with stagger and rotation
            gsap.utils.toArray('.origin-card').forEach((card, i) => {
                gsap.to(card, {
                    opacity: 1,
                    y: 0,
                    rotation: 0,
                    duration: 1,
                    delay: i * 0.15,
                    ease: 'power4.out',
                    scrollTrigger: {
                        trigger: '.origins-grid',
                        start: 'top 75%'
                    }
                });

                // Image reveal on scroll
                gsap.to(card.querySelector('.origin-image'), {
                    scale: 1,
                    duration: 1.2,
                    delay: i * 0.1,
                    ease: 'power3.out',
                    scrollTrigger: {
                        trigger: '.origins-grid',
                        start: 'top 75%'
                    }
                });
            });

            // Process Section
            ScrollTrigger.create({
                trigger: '.process',
                start: 'top 70%',
                onEnter: () => {
                    gsap.to('.process .section-number', {
                        opacity: 1,
                        y: 0,
                        duration: 0.6
                    });
                    gsap.to('.process-title .word', {
                        y: 0,
                        opacity: 1,
                        duration: 0.6,
                        stagger: 0.04,
                        ease: 'power4.out',
                        delay: 0.2
                    });
                }
            });

            // Process steps cinematic animation
            gsap.utils.toArray('.process-step').forEach((step, i) => {
                const tl = gsap.timeline({
                    scrollTrigger: {
                        trigger: step,
                        start: 'top 80%',
                        toggleActions: 'play none none none'
                    }
                });

                tl.to(step, {
                    opacity: 1,
                    x: 0,
                    duration: 0.8,
                    delay: i * 0.15,
                    ease: 'power3.out'
                })
                .to(step.querySelector('.step-number'), {
                    scale: 1,
                    duration: 0.8,
                    ease: 'back.out(2)'
                }, '-=0.4')
                .to(step.querySelector('.step-icon'), {
                    scale: 1,
                    rotation: 0,
                    duration: 0.8,
                    ease: 'back.out(1.7)'
                }, '-=0.6')
                .to(step.querySelector('.step-title'), {
                    opacity: 1,
                    y: 0,
                    duration: 0.6,
                    ease: 'power3.out'
                }, '-=0.4')
                .to(step.querySelector('.step-desc'), {
                    opacity: 1,
                    duration: 0.6
                }, '-=0.3');
            });

            // Space section parallax
            gsap.to('.space-bg img', {
                yPercent: 20,
                ease: 'none',
                scrollTrigger: {
                    trigger: '.space',
                    start: 'top bottom',
                    end: 'bottom top',
                    scrub: 1
                }
            });

            // Space content animation
            ScrollTrigger.create({
                trigger: '.space',
                start: 'top 60%',
                onEnter: () => {
                    gsap.to('.space-label', {
                        opacity: 1,
                        x: 0,
                        duration: 0.8,
                        ease: 'power3.out'
                    });
                    gsap.to('.space-title .line span', {
                        y: 0,
                        duration: 1,
                        stagger: 0.15,
                        ease: 'power4.out',
                        delay: 0.2
                    });
                    gsap.to('.space-text', {
                        opacity: 0.8,
                        duration: 1,
                        delay: 0.6
                    });
                }
            });

            // Menu Section
            ScrollTrigger.create({
                trigger: '.menu',
                start: 'top 70%',
                onEnter: () => {
                    gsap.to('.menu .section-number', {
                        opacity: 1,
                        y: 0,
                        duration: 0.6
                    });
                    gsap.to('.menu-title span', {
                        y: 0,
                        duration: 1,
                        ease: 'power4.out',
                        delay: 0.2
                    });
                }
            });

            // Menu items stagger
            gsap.utils.toArray('.menu-item').forEach((item, i) => {
                gsap.to(item, {
                    opacity: 1,
                    x: 0,
                    duration: 0.6,
                    delay: i * 0.08,
                    ease: 'power3.out',
                    scrollTrigger: {
                        trigger: '.menu-grid',
                        start: 'top 75%'
                    }
                });
            });

            // Contact Section
            ScrollTrigger.create({
                trigger: '.contact',
                start: 'top 70%',
                onEnter: () => {
                    gsap.to('.contact-label', {
                        opacity: 1,
                        y: 0,
                        duration: 0.6
                    });
                    gsap.to('.contact-title span', {
                        y: 0,
                        duration: 1,
                        ease: 'power4.out',
                        delay: 0.2
                    });
                    gsap.to('.contact-item', {
                        opacity: 1,
                        x: 0,
                        duration: 0.8,
                        stagger: 0.15,
                        delay: 0.4,
                        ease: 'power3.out'
                    });
                }
            });

            // Form animations
            gsap.utils.toArray('.form-group').forEach((group, i) => {
                gsap.to(group, {
                    opacity: 1,
                    y: 0,
                    duration: 0.6,
                    delay: 0.6 + (i * 0.1),
                    ease: 'power3.out',
                    scrollTrigger: {
                        trigger: '.contact-form',
                        start: 'top 80%'
                    }
                });
            });

            gsap.to('.form-submit', {
                opacity: 1,
                y: 0,
                duration: 0.8,
                delay: 1,
                ease: 'back.out(1.7)',
                scrollTrigger: {
                    trigger: '.contact-form',
                    start: 'top 80%'
                }
            });

            // Parallax effect on hero image
            gsap.to('.hero-right img', {
                yPercent: 15,
                ease: 'none',
                scrollTrigger: {
                    trigger: '.hero',
                    start: 'top top',
                    end: 'bottom top',
                    scrub: 1
                }
            });

            // Background text parallax
            gsap.to('.process-bg-text', {
                xPercent: -20,
                ease: 'none',
                scrollTrigger: {
                    trigger: '.process',
                    start: 'top bottom',
                    end: 'bottom top',
                    scrub: 1
                }
            });
        }

        // Smooth scroll for anchor links
        document.querySelectorAll('a[href^="#"]').forEach(anchor => {
            anchor.addEventListener('click', function(e) {
                e.preventDefault();
                const target = document.querySelector(this.getAttribute('href'));
                if (target) {
                    gsap.to(window, {
                        scrollTo: { y: target, offsetY: 0 },
                        duration: 1.2,
                        ease: 'power3.inOut'
                    });
                }
            });
        });
    </script>
</body>
</html>
