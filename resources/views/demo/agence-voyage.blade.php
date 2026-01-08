<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>WANDERLUST - Voyages d'Exception</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Cormorant+Garamond:ital,wght@0,400;0,500;0,600;1,400;1,500&family=Montserrat:wght@300;400;500;600&display=swap" rel="stylesheet">
    <script src="https://cdnjs.cloudflare.com/ajax/libs/gsap/3.12.2/gsap.min.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/gsap/3.12.2/ScrollTrigger.min.js"></script>
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        :root {
            --sand: #C9B99A;
            --sand-light: #E8DFD0;
            --terracotta: #B87333;
            --ocean: #1E4D5C;
            --ocean-dark: #0F2D36;
            --cream: #F5F1EB;
            --charcoal: #1C1C1C;
            --white: #FFFFFF;
        }

        html {
            scroll-behavior: smooth;
        }

        body {
            font-family: 'Montserrat', sans-serif;
            background: var(--charcoal);
            color: var(--white);
            overflow-x: hidden;
            cursor: none;
        }

        /* PRELOADER */
        .preloader {
            position: fixed;
            inset: 0;
            background: var(--charcoal);
            z-index: 9999;
            display: flex;
            align-items: center;
            justify-content: center;
            flex-direction: column;
        }

        .preloader-globe {
            width: 100px;
            height: 100px;
            border: 2px solid var(--sand);
            border-radius: 50%;
            position: relative;
            margin-bottom: 3rem;
            opacity: 0;
            transform: scale(0);
        }

        .preloader-globe::before {
            content: '';
            position: absolute;
            inset: 10px;
            border: 1px solid rgba(201, 185, 154, 0.3);
            border-radius: 50%;
        }

        .preloader-globe::after {
            content: '';
            position: absolute;
            top: 50%;
            left: -10px;
            right: -10px;
            height: 1px;
            background: var(--sand);
            transform: translateY(-50%);
        }

        .preloader-plane {
            position: absolute;
            font-size: 1.5rem;
            color: var(--sand);
            transform: rotate(-45deg);
        }

        .preloader-text {
            display: flex;
            overflow: hidden;
        }

        .preloader-letter {
            font-family: 'Cormorant Garamond', serif;
            font-size: clamp(3rem, 10vw, 6rem);
            font-weight: 400;
            letter-spacing: 0.2em;
            color: var(--sand);
            transform: translateY(100%);
            opacity: 0;
        }

        .preloader-tagline {
            font-size: 0.75rem;
            letter-spacing: 0.4em;
            text-transform: uppercase;
            color: rgba(255,255,255,0.4);
            margin-top: 1.5rem;
            opacity: 0;
        }

        /* CUSTOM CURSOR */
        .cursor {
            position: fixed;
            width: 50px;
            height: 50px;
            border: 1px solid var(--sand);
            border-radius: 50%;
            pointer-events: none;
            z-index: 10000;
            transform: translate(-50%, -50%);
            mix-blend-mode: difference;
            transition: transform 0.1s, width 0.3s, height 0.3s;
        }

        .cursor-dot {
            position: fixed;
            width: 6px;
            height: 6px;
            background: var(--sand);
            border-radius: 50%;
            pointer-events: none;
            z-index: 10001;
            transform: translate(-50%, -50%);
        }

        .cursor.hover {
            width: 80px;
            height: 80px;
            background: rgba(201, 185, 154, 0.1);
        }

        /* NOISE */
        .noise {
            position: fixed;
            inset: 0;
            pointer-events: none;
            z-index: 9998;
            opacity: 0.02;
            background-image: url("data:image/svg+xml,%3Csvg viewBox='0 0 256 256' xmlns='http://www.w3.org/2000/svg'%3E%3Cfilter id='noise'%3E%3CfeTurbulence type='fractalNoise' baseFrequency='0.9' numOctaves='4' stitchTiles='stitch'/%3E%3C/filter%3E%3Crect width='100%25' height='100%25' filter='url(%23noise)'/%3E%3C/svg%3E");
        }

        /* HEADER */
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
            font-family: 'Cormorant Garamond', serif;
            font-size: 1.25rem;
            font-weight: 500;
            color: var(--white);
            text-decoration: none;
            letter-spacing: 0.4em;
            opacity: 0;
            transform: translateY(-20px);
        }

        .nav-toggle {
            display: flex;
            align-items: center;
            gap: 1rem;
            cursor: pointer;
            opacity: 0;
            transform: translateY(-20px);
        }

        .nav-toggle-text {
            font-size: 0.7rem;
            letter-spacing: 0.2em;
            text-transform: uppercase;
            color: var(--white);
        }

        .nav-toggle-icon {
            width: 30px;
            display: flex;
            flex-direction: column;
            gap: 6px;
        }

        .nav-toggle-icon span {
            height: 1px;
            background: var(--white);
            transition: all 0.3s ease;
        }

        .nav-toggle-icon span:first-child { width: 100%; }
        .nav-toggle-icon span:last-child { width: 60%; }

        /* HERO */
        .hero {
            height: 100vh;
            position: relative;
            overflow: hidden;
        }

        .hero-media {
            position: absolute;
            inset: 0;
        }

        .hero-media img {
            width: 100%;
            height: 100%;
            object-fit: cover;
            transform: scale(1.3);
            filter: brightness(0);
        }

        .hero-overlay {
            position: absolute;
            inset: 0;
            background: linear-gradient(
                to bottom,
                rgba(28, 28, 28, 0.3) 0%,
                rgba(28, 28, 28, 0.5) 50%,
                rgba(28, 28, 28, 0.9) 100%
            );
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
            color: var(--sand);
            margin-bottom: 2rem;
            opacity: 0;
            transform: translateY(30px);
        }

        .hero-title {
            font-family: 'Cormorant Garamond', serif;
            font-size: clamp(4rem, 10vw, 10rem);
            font-weight: 400;
            line-height: 0.9;
            letter-spacing: -0.02em;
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

        .hero-title em {
            font-style: italic;
            color: var(--sand);
        }

        .hero-scroll {
            position: absolute;
            bottom: 4rem;
            right: 4rem;
            display: flex;
            align-items: center;
            gap: 1.5rem;
            z-index: 10;
            opacity: 0;
        }

        .hero-scroll-text {
            font-size: 0.65rem;
            letter-spacing: 0.3em;
            text-transform: uppercase;
            writing-mode: vertical-rl;
        }

        .hero-scroll-line {
            width: 1px;
            height: 80px;
            background: rgba(255,255,255,0.3);
            position: relative;
        }

        .hero-scroll-line::after {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            width: 100%;
            height: 30%;
            background: var(--sand);
            animation: scrollIndicator 2s ease infinite;
        }

        @keyframes scrollIndicator {
            0% { top: 0; height: 30%; }
            50% { top: 70%; height: 30%; }
            100% { top: 0; height: 30%; }
        }

        .hero-counter {
            position: absolute;
            bottom: 4rem;
            left: 4rem;
            display: flex;
            gap: 3rem;
            z-index: 10;
        }

        .counter-item {
            text-align: center;
            opacity: 0;
            transform: translateY(30px);
        }

        .counter-value {
            font-family: 'Cormorant Garamond', serif;
            font-size: 3rem;
            font-weight: 400;
            color: var(--sand);
            transform: scale(0);
        }

        .counter-label {
            font-size: 0.6rem;
            letter-spacing: 0.2em;
            text-transform: uppercase;
            color: rgba(255,255,255,0.6);
            margin-top: 0.5rem;
        }

        /* DESTINATIONS */
        .destinations {
            padding: 10rem 4rem;
            background: var(--charcoal);
            position: relative;
        }

        .destinations-bg-text {
            position: absolute;
            top: 50%;
            left: 50%;
            transform: translate(-50%, -50%);
            font-family: 'Cormorant Garamond', serif;
            font-size: 15vw;
            color: rgba(255,255,255,0.02);
            white-space: nowrap;
            pointer-events: none;
        }

        .section-header {
            display: flex;
            justify-content: space-between;
            align-items: flex-end;
            margin-bottom: 5rem;
        }

        .section-tag {
            font-size: 0.65rem;
            letter-spacing: 0.4em;
            text-transform: uppercase;
            color: var(--sand);
            margin-bottom: 1rem;
            opacity: 0;
            transform: translateY(20px);
        }

        .section-title {
            font-family: 'Cormorant Garamond', serif;
            font-size: clamp(2.5rem, 5vw, 4rem);
            font-weight: 400;
            line-height: 1.1;
            overflow: hidden;
        }

        .section-title .word {
            display: inline-block;
            transform: translateY(100%);
            opacity: 0;
        }

        .section-title em {
            font-style: italic;
            color: var(--sand);
        }

        .destinations-grid {
            display: grid;
            grid-template-columns: repeat(3, 1fr);
            gap: 2rem;
            position: relative;
            z-index: 2;
        }

        .destination-card {
            position: relative;
            aspect-ratio: 3/4;
            overflow: hidden;
            cursor: pointer;
            opacity: 0;
            transform: translateY(80px) rotate(2deg);
        }

        .destination-card::before {
            content: '';
            position: absolute;
            inset: 0;
            background: linear-gradient(to top, rgba(28,28,28,0.9) 0%, transparent 60%);
            z-index: 2;
            transition: all 0.5s ease;
        }

        .destination-card:hover::before {
            background: linear-gradient(to top, rgba(28,28,28,0.95) 0%, rgba(28,28,28,0.3) 100%);
        }

        .destination-image {
            width: 100%;
            height: 100%;
            object-fit: cover;
            transition: transform 1s cubic-bezier(0.4, 0, 0.2, 1);
            filter: grayscale(30%);
            transform: scale(1.1);
        }

        .destination-card:hover .destination-image {
            transform: scale(1);
            filter: grayscale(0%);
        }

        .destination-content {
            position: absolute;
            bottom: 0;
            left: 0;
            right: 0;
            padding: 2rem;
            z-index: 3;
        }

        .destination-number {
            font-family: 'Cormorant Garamond', serif;
            font-size: 6rem;
            font-weight: 400;
            color: var(--sand);
            line-height: 1;
            position: absolute;
            top: 2rem;
            right: 2rem;
            opacity: 0.2;
            transform: scale(0);
        }

        .destination-name {
            font-family: 'Cormorant Garamond', serif;
            font-size: 2rem;
            font-weight: 400;
            margin-bottom: 0.5rem;
        }

        .destination-country {
            font-size: 0.7rem;
            letter-spacing: 0.2em;
            text-transform: uppercase;
            color: var(--sand);
            margin-bottom: 1rem;
        }

        .destination-price {
            display: flex;
            align-items: baseline;
            gap: 0.5rem;
        }

        .destination-price-label {
            font-size: 0.65rem;
            letter-spacing: 0.15em;
            text-transform: uppercase;
            color: rgba(255,255,255,0.5);
        }

        .destination-price-value {
            font-family: 'Cormorant Garamond', serif;
            font-size: 1.5rem;
        }

        .destination-cta {
            position: absolute;
            bottom: 2rem;
            right: 2rem;
            width: 50px;
            height: 50px;
            border: 1px solid rgba(255,255,255,0.3);
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            color: var(--white);
            opacity: 0;
            transform: translateY(20px) rotate(-90deg);
            transition: all 0.5s cubic-bezier(0.23, 1, 0.32, 1);
        }

        .destination-card:hover .destination-cta {
            opacity: 1;
            transform: translateY(0) rotate(0deg);
        }

        .destination-cta:hover {
            background: var(--sand);
            border-color: var(--sand);
            color: var(--charcoal);
        }

        /* EXPERIENCE */
        .experience {
            position: relative;
            min-height: 100vh;
            display: flex;
            align-items: center;
        }

        .experience-bg {
            position: absolute;
            inset: 0;
            overflow: hidden;
        }

        .experience-bg img {
            width: 100%;
            height: 100%;
            object-fit: cover;
            filter: grayscale(50%);
            transform: scale(1.1);
        }

        .experience-overlay {
            position: absolute;
            inset: 0;
            background: linear-gradient(to right, rgba(28,28,28,0.95) 0%, rgba(28,28,28,0.6) 100%);
        }

        .experience-content {
            position: relative;
            z-index: 10;
            padding: 8rem;
            max-width: 600px;
        }

        .experience-title {
            font-family: 'Cormorant Garamond', serif;
            font-size: clamp(2.5rem, 5vw, 4rem);
            font-weight: 400;
            line-height: 1.2;
            margin-bottom: 2rem;
            overflow: hidden;
        }

        .experience-title .line {
            display: block;
            overflow: hidden;
        }

        .experience-title .line span {
            display: inline-block;
            transform: translateY(100%);
        }

        .experience-title em {
            font-style: italic;
            color: var(--sand);
        }

        .experience-text {
            font-size: 1rem;
            line-height: 2;
            color: rgba(255,255,255,0.7);
            margin-bottom: 3rem;
            opacity: 0;
            transform: translateY(20px);
        }

        .experience-features {
            display: flex;
            gap: 4rem;
        }

        .experience-feature {
            text-align: center;
            opacity: 0;
            transform: translateY(30px);
        }

        .experience-feature-value {
            font-family: 'Cormorant Garamond', serif;
            font-size: 3.5rem;
            font-weight: 400;
            color: var(--sand);
            line-height: 1;
            transform: scale(0);
        }

        .experience-feature-label {
            font-size: 0.65rem;
            letter-spacing: 0.2em;
            text-transform: uppercase;
            color: rgba(255,255,255,0.5);
            margin-top: 0.75rem;
        }

        /* SERVICES */
        .services {
            padding: 10rem 4rem;
            background: var(--cream);
            color: var(--charcoal);
        }

        .services .section-tag { color: var(--terracotta); }
        .services .section-title { color: var(--charcoal); }
        .services .section-title em { color: var(--terracotta); }

        .services-list {
            margin-top: 5rem;
        }

        .service-item {
            display: grid;
            grid-template-columns: 80px 1fr auto;
            gap: 3rem;
            padding: 3rem 0;
            border-bottom: 1px solid rgba(28,28,28,0.1);
            align-items: center;
            cursor: pointer;
            transition: all 0.4s cubic-bezier(0.23, 1, 0.32, 1);
            opacity: 0;
            transform: translateX(-50px);
        }

        .service-item:first-child {
            border-top: 1px solid rgba(28,28,28,0.1);
        }

        .service-item:hover {
            padding-left: 2rem;
            background: rgba(28,28,28,0.02);
        }

        .service-number {
            font-family: 'Cormorant Garamond', serif;
            font-size: 1.5rem;
            color: var(--terracotta);
            transform: scale(0);
        }

        .service-name {
            font-family: 'Cormorant Garamond', serif;
            font-size: 2.5rem;
            font-weight: 400;
        }

        .service-arrow {
            font-size: 1.5rem;
            color: var(--terracotta);
            opacity: 0;
            transform: translateX(-20px) rotate(-45deg);
            transition: all 0.4s cubic-bezier(0.23, 1, 0.32, 1);
        }

        .service-item:hover .service-arrow {
            opacity: 1;
            transform: translateX(0) rotate(0deg);
        }

        /* TESTIMONIAL */
        .testimonial {
            padding: 10rem 4rem;
            background: var(--ocean-dark);
            text-align: center;
            position: relative;
            overflow: hidden;
        }

        .testimonial-bg-quote {
            position: absolute;
            top: 50%;
            left: 50%;
            transform: translate(-50%, -50%);
            font-family: 'Cormorant Garamond', serif;
            font-size: 40vw;
            color: rgba(255,255,255,0.02);
            pointer-events: none;
        }

        .testimonial-quote {
            font-family: 'Cormorant Garamond', serif;
            font-size: clamp(2rem, 4vw, 4rem);
            font-weight: 400;
            font-style: italic;
            line-height: 1.4;
            max-width: 900px;
            margin: 0 auto 3rem;
            opacity: 0;
            transform: translateY(50px);
        }

        .testimonial-author {
            display: flex;
            flex-direction: column;
            align-items: center;
            gap: 0.5rem;
            opacity: 0;
            transform: translateY(20px);
        }

        .testimonial-author-name {
            font-size: 0.9rem;
            font-weight: 500;
        }

        .testimonial-author-role {
            font-size: 0.7rem;
            letter-spacing: 0.2em;
            text-transform: uppercase;
            color: var(--sand);
        }

        /* GALLERY */
        .gallery {
            padding: 10rem 4rem;
            background: var(--charcoal);
        }

        .gallery-grid {
            display: grid;
            grid-template-columns: repeat(4, 1fr);
            grid-template-rows: repeat(2, 300px);
            gap: 1rem;
        }

        .gallery-item {
            position: relative;
            overflow: hidden;
            opacity: 0;
            transform: scale(0.9);
        }

        .gallery-item:nth-child(1) {
            grid-column: 1 / 3;
            grid-row: 1 / 3;
        }

        .gallery-item:nth-child(2) { grid-column: 3 / 4; }
        .gallery-item:nth-child(3) { grid-column: 4 / 5; }
        .gallery-item:nth-child(4) { grid-column: 3 / 5; }

        .gallery-item img {
            width: 100%;
            height: 100%;
            object-fit: cover;
            transition: transform 0.8s cubic-bezier(0.23, 1, 0.32, 1);
            filter: grayscale(20%);
        }

        .gallery-item:hover img {
            transform: scale(1.1);
            filter: grayscale(0%);
        }

        .gallery-overlay {
            position: absolute;
            inset: 0;
            background: linear-gradient(to top, rgba(28,28,28,0.8) 0%, transparent 50%);
            opacity: 0;
            transition: opacity 0.4s ease;
        }

        .gallery-item:hover .gallery-overlay {
            opacity: 1;
        }

        .gallery-caption {
            position: absolute;
            bottom: 1.5rem;
            left: 1.5rem;
            font-family: 'Cormorant Garamond', serif;
            font-size: 1.25rem;
            font-style: italic;
            opacity: 0;
            transform: translateY(20px);
            transition: all 0.4s ease 0.1s;
        }

        .gallery-item:hover .gallery-caption {
            opacity: 1;
            transform: translateY(0);
        }

        /* CONTACT */
        .contact {
            display: grid;
            grid-template-columns: 1fr 1fr;
            min-height: 100vh;
        }

        .contact-visual {
            position: relative;
            background: var(--ocean-dark);
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 4rem;
            overflow: hidden;
        }

        .contact-visual-content {
            text-align: center;
            opacity: 0;
            transform: scale(0.9);
        }

        .contact-visual-title {
            font-family: 'Cormorant Garamond', serif;
            font-size: clamp(3rem, 8vw, 8rem);
            font-weight: 400;
            line-height: 0.9;
            margin-bottom: 2rem;
            overflow: hidden;
        }

        .contact-visual-title .line {
            display: block;
            overflow: hidden;
        }

        .contact-visual-title .line span {
            display: inline-block;
            transform: translateY(100%);
        }

        .contact-visual-title em {
            font-style: italic;
            color: var(--sand);
        }

        .contact-visual-text {
            font-size: 0.9rem;
            line-height: 1.8;
            color: rgba(255,255,255,0.6);
            max-width: 400px;
            margin: 0 auto;
            opacity: 0;
        }

        .contact-form-section {
            background: var(--cream);
            padding: 8rem 4rem;
            display: flex;
            flex-direction: column;
            justify-content: center;
            color: var(--charcoal);
        }

        .contact-form-header {
            margin-bottom: 3rem;
        }

        .contact-form-title {
            font-family: 'Cormorant Garamond', serif;
            font-size: 2.5rem;
            font-weight: 400;
            margin-bottom: 1rem;
            overflow: hidden;
        }

        .contact-form-title span {
            display: inline-block;
            transform: translateY(100%);
        }

        .contact-form-subtitle {
            font-size: 0.9rem;
            color: rgba(28,28,28,0.6);
            opacity: 0;
            transform: translateY(20px);
        }

        .contact-form {
            max-width: 500px;
        }

        .form-group {
            margin-bottom: 2rem;
            opacity: 0;
            transform: translateY(30px);
        }

        .form-label {
            display: block;
            font-size: 0.65rem;
            letter-spacing: 0.2em;
            text-transform: uppercase;
            color: rgba(28,28,28,0.5);
            margin-bottom: 0.75rem;
        }

        .form-input,
        .form-select,
        .form-textarea {
            width: 100%;
            padding: 1rem 0;
            font-family: 'Montserrat', sans-serif;
            font-size: 1rem;
            color: var(--charcoal);
            background: transparent;
            border: none;
            border-bottom: 1px solid rgba(28,28,28,0.2);
            transition: border-color 0.4s cubic-bezier(0.23, 1, 0.32, 1);
        }

        .form-input:focus,
        .form-select:focus,
        .form-textarea:focus {
            outline: none;
            border-color: var(--terracotta);
        }

        .form-textarea {
            min-height: 100px;
            resize: none;
        }

        .form-row {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 2rem;
        }

        .form-submit {
            margin-top: 2rem;
            padding: 1.25rem 3rem;
            font-family: 'Montserrat', sans-serif;
            font-size: 0.75rem;
            letter-spacing: 0.2em;
            text-transform: uppercase;
            background: var(--charcoal);
            color: var(--white);
            border: none;
            cursor: pointer;
            position: relative;
            overflow: hidden;
            opacity: 0;
            transform: translateY(20px);
        }

        .form-submit::before {
            content: '';
            position: absolute;
            inset: 0;
            background: var(--terracotta);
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

        /* FOOTER */
        .footer {
            padding: 6rem 4rem 3rem;
            background: var(--charcoal);
        }

        .footer-top {
            display: grid;
            grid-template-columns: 2fr 1fr 1fr 1fr;
            gap: 4rem;
            margin-bottom: 4rem;
        }

        .footer-brand { max-width: 300px; }

        .footer-logo {
            font-family: 'Cormorant Garamond', serif;
            font-size: 1.5rem;
            letter-spacing: 0.4em;
            margin-bottom: 1.5rem;
        }

        .footer-desc {
            font-size: 0.85rem;
            line-height: 1.8;
            color: rgba(255,255,255,0.5);
        }

        .footer-title {
            font-family: 'Cormorant Garamond', serif;
            font-size: 1rem;
            letter-spacing: 0.1em;
            margin-bottom: 1.5rem;
        }

        .footer-links {
            display: flex;
            flex-direction: column;
            gap: 0.75rem;
        }

        .footer-links a {
            font-size: 0.8rem;
            color: rgba(255,255,255,0.5);
            text-decoration: none;
            transition: color 0.3s ease;
        }

        .footer-links a:hover { color: var(--sand); }

        .footer-bottom {
            padding-top: 3rem;
            border-top: 1px solid rgba(255,255,255,0.1);
            display: flex;
            justify-content: space-between;
            align-items: center;
        }

        .footer-copy {
            font-size: 0.7rem;
            color: rgba(255,255,255,0.3);
            letter-spacing: 0.1em;
        }

        .footer-social {
            display: flex;
            gap: 2rem;
        }

        .footer-social a {
            font-size: 0.7rem;
            letter-spacing: 0.15em;
            text-transform: uppercase;
            color: rgba(255,255,255,0.5);
            text-decoration: none;
            transition: color 0.3s ease;
        }

        .footer-social a:hover { color: var(--sand); }

        /* DEMO BADGE */
        .demo-badge {
            position: fixed;
            bottom: 2rem;
            right: 2rem;
            padding: 1rem 1.5rem;
            background: var(--white);
            text-decoration: none;
            display: flex;
            align-items: center;
            gap: 0.75rem;
            z-index: 100;
            transform: translateY(100px);
        }

        .demo-badge-dot {
            width: 6px;
            height: 6px;
            background: var(--terracotta);
            border-radius: 50%;
            animation: pulse 2s infinite;
        }

        @keyframes pulse {
            0%, 100% { opacity: 1; transform: scale(1); }
            50% { opacity: 0.5; transform: scale(0.8); }
        }

        .demo-badge-text {
            font-size: 0.65rem;
            letter-spacing: 0.1em;
            text-transform: uppercase;
            color: var(--charcoal);
            opacity: 0.7;
        }

        .demo-badge-text strong { opacity: 1; }

        /* RESPONSIVE */
        @media (max-width: 1024px) {
            body { cursor: auto; }
            .cursor, .cursor-dot { display: none; }
            .header { padding: 1.5rem 2rem; }
            .hero-content { left: 2rem; }
            .hero-counter { left: 2rem; gap: 2rem; }
            .hero-scroll { right: 2rem; }
            .destinations { padding: 6rem 2rem; }
            .destinations-grid { grid-template-columns: 1fr 1fr; }
            .experience-content { padding: 4rem 2rem; }
            .services { padding: 6rem 2rem; }
            .service-item { grid-template-columns: 50px 1fr auto; gap: 2rem; }
            .testimonial { padding: 6rem 2rem; }
            .gallery { padding: 6rem 2rem; }
            .gallery-grid {
                grid-template-columns: 1fr 1fr;
                grid-template-rows: repeat(3, 250px);
            }
            .gallery-item:nth-child(1) { grid-column: 1 / 3; grid-row: 1 / 2; }
            .gallery-item:nth-child(2), .gallery-item:nth-child(3) { grid-column: auto; grid-row: auto; }
            .gallery-item:nth-child(4) { grid-column: 1 / 3; }
            .contact { grid-template-columns: 1fr; }
            .contact-visual { min-height: 50vh; }
            .contact-form-section { padding: 4rem 2rem; }
            .footer { padding: 4rem 2rem 2rem; }
            .footer-top { grid-template-columns: 1fr 1fr; gap: 3rem; }
            .demo-badge { bottom: 1rem; right: 1rem; left: 1rem; justify-content: center; }
        }

        @media (max-width: 640px) {
            .hero-title { font-size: 3rem; }
            .hero-counter { flex-direction: column; gap: 1.5rem; }
            .counter-value { font-size: 2rem; }
            .destinations-grid { grid-template-columns: 1fr; }
            .experience-features { flex-direction: column; gap: 2rem; }
            .service-item { grid-template-columns: 1fr; gap: 0.5rem; }
            .service-number { font-size: 1rem; }
            .service-name { font-size: 1.75rem; }
            .gallery-grid {
                grid-template-columns: 1fr;
                grid-template-rows: repeat(4, 200px);
            }
            .gallery-item:nth-child(n) { grid-column: 1; grid-row: auto; }
            .form-row { grid-template-columns: 1fr; }
            .footer-top { grid-template-columns: 1fr; }
            .footer-bottom { flex-direction: column; gap: 1rem; text-align: center; }
        }
    </style>
</head>
<body>
    <!-- PRELOADER -->
    <div class="preloader">
        <div class="preloader-globe">
            <span class="preloader-plane"></span>
        </div>
        <div class="preloader-text">
            <span class="preloader-letter">W</span>
            <span class="preloader-letter">A</span>
            <span class="preloader-letter">N</span>
            <span class="preloader-letter">D</span>
            <span class="preloader-letter">E</span>
            <span class="preloader-letter">R</span>
            <span class="preloader-letter">L</span>
            <span class="preloader-letter">U</span>
            <span class="preloader-letter">S</span>
            <span class="preloader-letter">T</span>
        </div>
        <span class="preloader-tagline">Voyages d'exception</span>
    </div>

    <!-- NOISE -->
    <div class="noise"></div>

    <!-- CUSTOM CURSOR -->
    <div class="cursor"></div>
    <div class="cursor-dot"></div>

    <!-- HEADER -->
    <header class="header">
        <a href="#" class="logo">WANDERLUST</a>
        <div class="nav-toggle">
            <span class="nav-toggle-text">Menu</span>
            <div class="nav-toggle-icon">
                <span></span>
                <span></span>
            </div>
        </div>
    </header>

    <!-- HERO -->
    <section class="hero">
        <div class="hero-media">
            <img src="https://images.unsplash.com/photo-1469474968028-56623f02e42e?w=1920&auto=format&fit=crop&q=80" alt="Paysage montagne">
            <div class="hero-overlay"></div>
        </div>
        <div class="hero-content">
            <span class="hero-tag">Voyages sur mesure depuis 2010</span>
            <h1 class="hero-title">
                <span class="line"><span>Explorez</span></span>
                <span class="line"><span>l'<em>extraordinaire</em></span></span>
            </h1>
        </div>
        <div class="hero-counter">
            <div class="counter-item">
                <span class="counter-value">150+</span>
                <span class="counter-label">Destinations</span>
            </div>
            <div class="counter-item">
                <span class="counter-value">15k</span>
                <span class="counter-label">Voyageurs</span>
            </div>
            <div class="counter-item">
                <span class="counter-value">14</span>
                <span class="counter-label">Annees</span>
            </div>
        </div>
        <div class="hero-scroll">
            <span class="hero-scroll-text">Scroll</span>
            <div class="hero-scroll-line"></div>
        </div>
    </section>

    <!-- DESTINATIONS -->
    <section class="destinations" id="destinations">
        <div class="destinations-bg-text">EXPLORE</div>
        <div class="section-header">
            <div>
                <span class="section-tag">Destinations</span>
                <h2 class="section-title">
                    <span class="word">Voyages</span>
                    <span class="word"><em>d'exception</em></span>
                </h2>
            </div>
        </div>
        <div class="destinations-grid">
            <div class="destination-card">
                <span class="destination-number">01</span>
                <img src="https://images.unsplash.com/photo-1506905925346-21bda4d32df4?w=600&auto=format&fit=crop&q=80" alt="Alpes Suisses" class="destination-image">
                <div class="destination-content">
                    <span class="destination-country">Suisse</span>
                    <h3 class="destination-name">Alpes Suisses</h3>
                    <div class="destination-price">
                        <span class="destination-price-label">A partir de</span>
                        <span class="destination-price-value">2 490</span>
                    </div>
                </div>
                <div class="destination-cta"></div>
            </div>
            <div class="destination-card">
                <span class="destination-number">02</span>
                <img src="https://images.unsplash.com/photo-1493246507139-91e8fad9978e?w=600&auto=format&fit=crop&q=80" alt="Islande" class="destination-image">
                <div class="destination-content">
                    <span class="destination-country">Islande</span>
                    <h3 class="destination-name">Terre de Feu & Glace</h3>
                    <div class="destination-price">
                        <span class="destination-price-label">A partir de</span>
                        <span class="destination-price-value">3 290</span>
                    </div>
                </div>
                <div class="destination-cta"></div>
            </div>
            <div class="destination-card">
                <span class="destination-number">03</span>
                <img src="https://images.unsplash.com/photo-1516483638261-f4dbaf036963?w=600&auto=format&fit=crop&q=80" alt="Italie" class="destination-image">
                <div class="destination-content">
                    <span class="destination-country">Italie</span>
                    <h3 class="destination-name">Cote Amalfitaine</h3>
                    <div class="destination-price">
                        <span class="destination-price-label">A partir de</span>
                        <span class="destination-price-value">1 890</span>
                    </div>
                </div>
                <div class="destination-cta"></div>
            </div>
            <div class="destination-card">
                <span class="destination-number">04</span>
                <img src="https://images.unsplash.com/photo-1518548419970-58e3b4079ab2?w=600&auto=format&fit=crop&q=80" alt="Japon" class="destination-image">
                <div class="destination-content">
                    <span class="destination-country">Japon</span>
                    <h3 class="destination-name">Kyoto Traditionnel</h3>
                    <div class="destination-price">
                        <span class="destination-price-label">A partir de</span>
                        <span class="destination-price-value">4 590</span>
                    </div>
                </div>
                <div class="destination-cta"></div>
            </div>
            <div class="destination-card">
                <span class="destination-number">05</span>
                <img src="https://images.unsplash.com/photo-1539635278303-d4002c07eae3?w=600&auto=format&fit=crop&q=80" alt="Bali" class="destination-image">
                <div class="destination-content">
                    <span class="destination-country">Indonesie</span>
                    <h3 class="destination-name">Bali Mystique</h3>
                    <div class="destination-price">
                        <span class="destination-price-label">A partir de</span>
                        <span class="destination-price-value">2 990</span>
                    </div>
                </div>
                <div class="destination-cta"></div>
            </div>
            <div class="destination-card">
                <span class="destination-number">06</span>
                <img src="https://images.unsplash.com/photo-1547471080-7cc2caa01a7e?w=600&auto=format&fit=crop&q=80" alt="Maroc" class="destination-image">
                <div class="destination-content">
                    <span class="destination-country">Maroc</span>
                    <h3 class="destination-name">Desert & Medinas</h3>
                    <div class="destination-price">
                        <span class="destination-price-label">A partir de</span>
                        <span class="destination-price-value">1 490</span>
                    </div>
                </div>
                <div class="destination-cta"></div>
            </div>
        </div>
    </section>

    <!-- EXPERIENCE -->
    <section class="experience">
        <div class="experience-bg">
            <img src="https://images.unsplash.com/photo-1682687220742-aba13b6e50ba?w=1920&auto=format&fit=crop&q=80" alt="Experience voyage">
            <div class="experience-overlay"></div>
        </div>
        <div class="experience-content">
            <span class="section-tag">Notre philosophie</span>
            <h2 class="experience-title">
                <span class="line"><span>Chaque voyage est</span></span>
                <span class="line"><span>une <em>histoire unique</em></span></span>
            </h2>
            <p class="experience-text">
                Nous creons des experiences de voyage sur mesure qui transcendent le simple tourisme.
                Chaque itineraire est concu pour vous faire decouvrir l'essence authentique des destinations,
                loin des sentiers battus.
            </p>
            <div class="experience-features">
                <div class="experience-feature">
                    <span class="experience-feature-value">100%</span>
                    <span class="experience-feature-label">Sur mesure</span>
                </div>
                <div class="experience-feature">
                    <span class="experience-feature-value">24/7</span>
                    <span class="experience-feature-label">Assistance</span>
                </div>
                <div class="experience-feature">
                    <span class="experience-feature-value">98%</span>
                    <span class="experience-feature-label">Satisfaction</span>
                </div>
            </div>
        </div>
    </section>

    <!-- SERVICES -->
    <section class="services" id="services">
        <span class="section-tag">Nos services</span>
        <h2 class="section-title">
            <span class="word">Une</span>
            <span class="word">expertise</span>
            <span class="word"><em>complete</em></span>
        </h2>
        <div class="services-list">
            <div class="service-item">
                <span class="service-number">01</span>
                <h3 class="service-name">Voyages sur mesure</h3>
                <span class="service-arrow"></span>
            </div>
            <div class="service-item">
                <span class="service-number">02</span>
                <h3 class="service-name">Circuits accompagnes</h3>
                <span class="service-arrow"></span>
            </div>
            <div class="service-item">
                <span class="service-number">03</span>
                <h3 class="service-name">Lune de miel</h3>
                <span class="service-arrow"></span>
            </div>
            <div class="service-item">
                <span class="service-number">04</span>
                <h3 class="service-name">Voyages d'affaires</h3>
                <span class="service-arrow"></span>
            </div>
            <div class="service-item">
                <span class="service-number">05</span>
                <h3 class="service-name">Sejours bien-etre</h3>
                <span class="service-arrow"></span>
            </div>
        </div>
    </section>

    <!-- TESTIMONIAL -->
    <section class="testimonial">
        <div class="testimonial-bg-quote">"</div>
        <p class="testimonial-quote">
            "Un voyage extraordinaire, prepare dans les moindres details.
            L'equipe Wanderlust a su creer une experience inoubliable,
            exactement comme nous l'imaginions."
        </p>
        <div class="testimonial-author">
            <span class="testimonial-author-name">Marie & Pierre Durand</span>
            <span class="testimonial-author-role">Voyage au Japon — Octobre 2024</span>
        </div>
    </section>

    <!-- GALLERY -->
    <section class="gallery">
        <div class="section-header">
            <div>
                <span class="section-tag">Galerie</span>
                <h2 class="section-title">
                    <span class="word">Moments</span>
                    <span class="word"><em>captures</em></span>
                </h2>
            </div>
        </div>
        <div class="gallery-grid">
            <div class="gallery-item">
                <img src="https://images.unsplash.com/photo-1507525428034-b723cf961d3e?w=800&auto=format&fit=crop&q=80" alt="Plage paradisiaque">
                <div class="gallery-overlay"></div>
                <span class="gallery-caption">Maldives — Ete 2024</span>
            </div>
            <div class="gallery-item">
                <img src="https://images.unsplash.com/photo-1501785888041-af3ef285b470?w=400&auto=format&fit=crop&q=80" alt="Lac montagne">
                <div class="gallery-overlay"></div>
                <span class="gallery-caption">Norvege</span>
            </div>
            <div class="gallery-item">
                <img src="https://images.unsplash.com/photo-1476514525535-07fb3b4ae5f1?w=400&auto=format&fit=crop&q=80" alt="Lac et foret">
                <div class="gallery-overlay"></div>
                <span class="gallery-caption">Canada</span>
            </div>
            <div class="gallery-item">
                <img src="https://images.unsplash.com/photo-1530789253388-582c481c54b0?w=800&auto=format&fit=crop&q=80" alt="Safari">
                <div class="gallery-overlay"></div>
                <span class="gallery-caption">Safari Kenya — Automne 2024</span>
            </div>
        </div>
    </section>

    <!-- CONTACT -->
    <section class="contact" id="contact">
        <div class="contact-visual">
            <div class="contact-visual-content">
                <h2 class="contact-visual-title">
                    <span class="line"><span>Votre prochain</span></span>
                    <span class="line"><span><em>voyage</em></span></span>
                </h2>
                <p class="contact-visual-text">
                    Partagez-nous vos envies, vos reves d'evasion.
                    Nous creerons ensemble votre voyage ideal.
                </p>
            </div>
        </div>
        <div class="contact-form-section">
            <div class="contact-form-header">
                <span class="section-tag">Contact</span>
                <h3 class="contact-form-title"><span>Parlons de votre projet</span></h3>
                <p class="contact-form-subtitle">Notre equipe vous repond sous 24h</p>
            </div>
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
                    <label class="form-label">Destination souhaitee</label>
                    <select class="form-select">
                        <option value="">Selectionner une destination</option>
                        <option value="europe">Europe</option>
                        <option value="asie">Asie</option>
                        <option value="afrique">Afrique</option>
                        <option value="amerique">Ameriques</option>
                        <option value="oceanie">Oceanie</option>
                        <option value="autre">Je ne sais pas encore</option>
                    </select>
                </div>
                <div class="form-group">
                    <label class="form-label">Votre projet</label>
                    <textarea class="form-textarea" placeholder="Decrivez votre voyage ideal..."></textarea>
                </div>
                <button type="submit" class="form-submit">
                    <span>Envoyer ma demande</span>
                </button>
            </form>
        </div>
    </section>

    <!-- FOOTER -->
    <footer class="footer">
        <div class="footer-top">
            <div class="footer-brand">
                <div class="footer-logo">WANDERLUST</div>
                <p class="footer-desc">
                    Agence de voyages sur mesure. Nous creons des experiences
                    uniques a travers le monde depuis 2010.
                </p>
            </div>
            <div>
                <h4 class="footer-title">Navigation</h4>
                <div class="footer-links">
                    <a href="#destinations">Destinations</a>
                    <a href="#services">Services</a>
                    <a href="#contact">Contact</a>
                    <a href="#">Blog</a>
                </div>
            </div>
            <div>
                <h4 class="footer-title">Contact</h4>
                <div class="footer-links">
                    <a href="#">12 Avenue Montaigne</a>
                    <a href="#">75008 Paris</a>
                    <a href="#">01 42 XX XX XX</a>
                    <a href="#">contact@wanderlust.fr</a>
                </div>
            </div>
            <div>
                <h4 class="footer-title">Horaires</h4>
                <div class="footer-links">
                    <a href="#">Lun - Ven</a>
                    <a href="#">9h - 19h</a>
                    <a href="#">Samedi</a>
                    <a href="#">10h - 17h</a>
                </div>
            </div>
        </div>
        <div class="footer-bottom">
            <span class="footer-copy">2024 WANDERLUST — Tous droits reserves</span>
            <div class="footer-social">
                <a href="#">Instagram</a>
                <a href="#">Facebook</a>
                <a href="#">Pinterest</a>
            </div>
        </div>
    </footer>

    <!-- DEMO BADGE -->
    <a href="{{ url('/') }}" class="demo-badge">
        <div class="demo-badge-dot"></div>
        <span class="demo-badge-text">Site demo par <strong>Soufiane Simmou</strong></span>
    </a>

    <script>
        gsap.registerPlugin(ScrollTrigger);

        // Preloader Animation
        const preloaderTl = gsap.timeline({
            onComplete: initPage
        });

        preloaderTl
            .to('.preloader-globe', {
                opacity: 1,
                scale: 1,
                duration: 1,
                ease: 'back.out(1.7)'
            })
            .to('.preloader-plane', {
                rotation: 360,
                duration: 2,
                ease: 'linear',
                repeat: 1
            }, '-=0.5')
            .to('.preloader-letter', {
                y: 0,
                opacity: 1,
                duration: 0.8,
                stagger: 0.06,
                ease: 'back.out(1.7)'
            }, '-=1.5')
            .to('.preloader-tagline', {
                opacity: 1,
                duration: 0.6,
                ease: 'power2.out'
            }, '-=0.5')
            .to('.preloader', {
                yPercent: -100,
                duration: 1.2,
                ease: 'power4.inOut',
                delay: 0.5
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
                cursorX += (mouseX - cursorX) * 0.12;
                cursorY += (mouseY - cursorY) * 0.12;
                gsap.set(cursor, { x: cursorX, y: cursorY });
            });

            const hoverElements = document.querySelectorAll('a, button, .destination-card, .service-item, .gallery-item');
            hoverElements.forEach(el => {
                el.addEventListener('mouseenter', () => cursor.classList.add('hover'));
                el.addEventListener('mouseleave', () => cursor.classList.remove('hover'));
            });

            // Header animations
            gsap.to('.logo', { opacity: 1, y: 0, duration: 1, delay: 0.2, ease: 'power3.out' });
            gsap.to('.nav-toggle', { opacity: 1, y: 0, duration: 1, delay: 0.4, ease: 'power3.out' });

            // Hero animations
            const heroTl = gsap.timeline({ delay: 0.3 });
            heroTl
                .to('.hero-media img', {
                    scale: 1,
                    filter: 'brightness(1)',
                    duration: 2,
                    ease: 'power3.out'
                })
                .to('.hero-tag', {
                    opacity: 1,
                    y: 0,
                    duration: 0.8,
                    ease: 'power3.out'
                }, '-=1')
                .to('.hero-title .line span', {
                    y: 0,
                    duration: 1.2,
                    stagger: 0.15,
                    ease: 'power4.out'
                }, '-=0.6')
                .to('.counter-item', {
                    opacity: 1,
                    y: 0,
                    duration: 0.8,
                    stagger: 0.1,
                    ease: 'power3.out'
                }, '-=0.5')
                .to('.counter-value', {
                    scale: 1,
                    duration: 0.8,
                    stagger: 0.1,
                    ease: 'back.out(2)'
                }, '-=0.6')
                .to('.hero-scroll', {
                    opacity: 1,
                    duration: 0.6
                }, '-=0.3');

            // Demo badge
            gsap.to('.demo-badge', { y: 0, duration: 0.8, delay: 1.5, ease: 'back.out(1.7)' });

            // Hero parallax
            gsap.to('.hero-media img', {
                yPercent: 20,
                ease: 'none',
                scrollTrigger: {
                    trigger: '.hero',
                    start: 'top top',
                    end: 'bottom top',
                    scrub: 1
                }
            });

            // Background text parallax
            gsap.to('.destinations-bg-text', {
                xPercent: -20,
                ease: 'none',
                scrollTrigger: {
                    trigger: '.destinations',
                    start: 'top bottom',
                    end: 'bottom top',
                    scrub: 1
                }
            });

            // Destinations Section
            ScrollTrigger.create({
                trigger: '.destinations',
                start: 'top 75%',
                onEnter: () => {
                    gsap.to('.destinations .section-tag', {
                        opacity: 1,
                        y: 0,
                        duration: 0.6,
                        ease: 'power3.out'
                    });
                    gsap.to('.destinations .section-title .word', {
                        y: 0,
                        opacity: 1,
                        duration: 0.8,
                        stagger: 0.1,
                        ease: 'power4.out',
                        delay: 0.2
                    });
                }
            });

            // Destination cards
            gsap.utils.toArray('.destination-card').forEach((card, i) => {
                const tl = gsap.timeline({
                    scrollTrigger: {
                        trigger: card,
                        start: 'top 85%'
                    }
                });

                tl.to(card, {
                    opacity: 1,
                    y: 0,
                    rotation: 0,
                    duration: 1,
                    delay: i * 0.1,
                    ease: 'power4.out'
                })
                .to(card.querySelector('.destination-number'), {
                    scale: 1,
                    duration: 0.8,
                    ease: 'back.out(2)'
                }, '-=0.5')
                .to(card.querySelector('.destination-image'), {
                    scale: 1,
                    duration: 1.2,
                    ease: 'power3.out'
                }, '-=0.8');
            });

            // Experience Section
            gsap.to('.experience-bg img', {
                yPercent: 15,
                ease: 'none',
                scrollTrigger: {
                    trigger: '.experience',
                    start: 'top bottom',
                    end: 'bottom top',
                    scrub: 1
                }
            });

            ScrollTrigger.create({
                trigger: '.experience',
                start: 'top 60%',
                onEnter: () => {
                    gsap.to('.experience .section-tag', {
                        opacity: 1,
                        y: 0,
                        duration: 0.6
                    });
                    gsap.to('.experience-title .line span', {
                        y: 0,
                        duration: 1,
                        stagger: 0.12,
                        ease: 'power4.out',
                        delay: 0.2
                    });
                    gsap.to('.experience-text', {
                        opacity: 1,
                        y: 0,
                        duration: 0.8,
                        delay: 0.5
                    });
                    gsap.to('.experience-feature', {
                        opacity: 1,
                        y: 0,
                        duration: 0.8,
                        stagger: 0.15,
                        delay: 0.7,
                        ease: 'power3.out'
                    });
                    gsap.to('.experience-feature-value', {
                        scale: 1,
                        duration: 1,
                        stagger: 0.15,
                        delay: 0.9,
                        ease: 'back.out(2)'
                    });
                }
            });

            // Services Section
            ScrollTrigger.create({
                trigger: '.services',
                start: 'top 70%',
                onEnter: () => {
                    gsap.to('.services .section-tag', {
                        opacity: 1,
                        y: 0,
                        duration: 0.6
                    });
                    gsap.to('.services .section-title .word', {
                        y: 0,
                        opacity: 1,
                        duration: 0.8,
                        stagger: 0.08,
                        ease: 'power4.out',
                        delay: 0.2
                    });
                }
            });

            // Service items
            gsap.utils.toArray('.service-item').forEach((item, i) => {
                const tl = gsap.timeline({
                    scrollTrigger: {
                        trigger: item,
                        start: 'top 85%'
                    }
                });

                tl.to(item, {
                    opacity: 1,
                    x: 0,
                    duration: 0.8,
                    delay: i * 0.1,
                    ease: 'power3.out'
                })
                .to(item.querySelector('.service-number'), {
                    scale: 1,
                    duration: 0.6,
                    ease: 'back.out(2)'
                }, '-=0.4');
            });

            // Testimonial
            ScrollTrigger.create({
                trigger: '.testimonial',
                start: 'top 60%',
                onEnter: () => {
                    gsap.to('.testimonial-quote', {
                        opacity: 1,
                        y: 0,
                        duration: 1.2,
                        ease: 'power3.out'
                    });
                    gsap.to('.testimonial-author', {
                        opacity: 1,
                        y: 0,
                        duration: 0.8,
                        delay: 0.5,
                        ease: 'power3.out'
                    });
                }
            });

            // Gallery Section
            ScrollTrigger.create({
                trigger: '.gallery',
                start: 'top 70%',
                onEnter: () => {
                    gsap.to('.gallery .section-tag', {
                        opacity: 1,
                        y: 0,
                        duration: 0.6
                    });
                    gsap.to('.gallery .section-title .word', {
                        y: 0,
                        opacity: 1,
                        duration: 0.8,
                        stagger: 0.1,
                        ease: 'power4.out',
                        delay: 0.2
                    });
                }
            });

            // Gallery items
            gsap.utils.toArray('.gallery-item').forEach((item, i) => {
                gsap.to(item, {
                    opacity: 1,
                    scale: 1,
                    duration: 1,
                    delay: i * 0.15,
                    ease: 'power3.out',
                    scrollTrigger: {
                        trigger: '.gallery-grid',
                        start: 'top 75%'
                    }
                });
            });

            // Contact Section
            ScrollTrigger.create({
                trigger: '.contact',
                start: 'top 60%',
                onEnter: () => {
                    gsap.to('.contact-visual-content', {
                        opacity: 1,
                        scale: 1,
                        duration: 1.2,
                        ease: 'power3.out'
                    });
                    gsap.to('.contact-visual-title .line span', {
                        y: 0,
                        duration: 1,
                        stagger: 0.15,
                        ease: 'power4.out',
                        delay: 0.3
                    });
                    gsap.to('.contact-visual-text', {
                        opacity: 1,
                        duration: 0.8,
                        delay: 0.7
                    });
                }
            });

            // Contact form
            ScrollTrigger.create({
                trigger: '.contact-form-section',
                start: 'top 70%',
                onEnter: () => {
                    gsap.to('.contact-form-title span', {
                        y: 0,
                        duration: 1,
                        ease: 'power4.out'
                    });
                    gsap.to('.contact-form-subtitle', {
                        opacity: 1,
                        y: 0,
                        duration: 0.6,
                        delay: 0.3
                    });
                    gsap.to('.form-group', {
                        opacity: 1,
                        y: 0,
                        duration: 0.6,
                        stagger: 0.1,
                        delay: 0.5,
                        ease: 'power3.out'
                    });
                    gsap.to('.form-submit', {
                        opacity: 1,
                        y: 0,
                        duration: 0.8,
                        delay: 1,
                        ease: 'back.out(1.7)'
                    });
                }
            });
        }

        // Smooth scroll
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
