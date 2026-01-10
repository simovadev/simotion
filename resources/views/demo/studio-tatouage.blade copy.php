<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name=""viewport" content="width=device-width, initial-scale=1.0">
    <title>NOIR INK — Studio de Tatouage</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Playfair+Display:wght@400;500;600&family=Space+Grotesk:wght@300;400;500&display=swap" rel="stylesheet">
        <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing:order-box;
        }

        :root {
            --black: #0a0a0a;
            --dark: #141414;
            --charcoal: #1e1e1e;
            --gray: #3a3a3a;
            --silver: #888888;
            --cream: #f5f0e8;
            --gold: #c9a962;
            --red: #8b2635;
        }

        html {
            scroll-behavior: smooth;
        }

        body {
            font-family: 'Space Grotesk', sans-serif;
            background: var(--black);
            color: var(--cream);
            overflow-x: hidden;
            cursor: none;
        }

        /* Preloader - Encre qui se dissipe */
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

        .preloader-ink {
            position: absolute;
            inset: 0;
            background: radial-gradient(circle at center, transparent 0%, var(--black) 70%);
            opacity: 0;
        }

        .preloader-logo {
            font-family: 'Playfair Display', serif;
            font-size: clamp(3rem, 10vw, 7rem);
            font-weight: 400;
            letter-spacing: 0.2em;
            position: relative;
            overflow: hidden;
        }

        .preloader-logo::after {
            content: '';
            position: absolute;
            bottom: 0;
            left: 0;
            width: 100%;
            height: 2px;
            background: var(--gold);
            transform: scaleX(0);
            animation: inkLine 1.5s ease 0.5s forwards;
        }

        @keyframes inkLine {
            to { transform: scaleX(1); }
        }

        .preloader-text {
            font-size: 0.7rem;
            letter-spacing: 0.5em;
            text-transform: uppercase;
            color: var(--silver);
            margin-top: 2rem;
        }

        /* Custom Cursor - Encre */
        .cursor-ink {
            width: 30px;
            height: 30px;
            background: var(gold);
            border-radius: 50%;
            position: fixed;
            pointer-events: none;
            z-index: 9999;
            mix-blend-mode: difference;
            transition: transform 0.2s ease;
        }

        .cursor-ink.expand {
            transform: scale(2.5);
        }

        .cursor-trail {
            width: 8px;
            height: 8px;
            backgrnd: var(--cream);
            border-radius: 50%;
            position: fixed;
            pointer-events: none;
            z-index: 9998;
            opacity: 0.5;
        }

        /* Navigation Circulaire */
        .circular-nav {
            position: fixed;
            top: 50%;
            right: 3rem;
            transform: translateY(-50%);
            z-index: 100;
        }

        .circular-nav-container {
            width: 150px;
            height: 150px;
            position: relative;
        }

        .circular-nav-ring {
            position: absolute;
            inset: 0;
            border: 1px solid var(--gray);
            border-radius: 50%;
            opacity: 0.3;
        }

        .circular-nav-progress {
            position: absolute;
            inset: 0;
            border-radius: 50%;
            background: conic-gradient(var(--gold) 0%, transparent 0%);
            mask: radial-gradient(farthest-side, transparent calc(100% - 2px), black calc(100% - 2px));
            -webkit-mask: radial-gradient(farthest-side, transparent calc(100% - 2px), black calc(100% - 2px));
   }

        .circular-nav-items {
            position: absolute;
            iet: 0;
        }

        .circular-nav-item {
            position: absolute;
            width: 10px;
            height: 10px;
            background: var(--gray);
            border-radius: 50%;
            cursor: pointer;
            transition: all 0.4s ease;
        }

        .circular-nav-item.active {
            background: var(--gold);
            transform: scale(1.5);
        }

        .circular-nav-item:nth-child(1) { top: 0; left: 50%; transform: translateX(-50%); }
        .circular-nav-item:nth-child(2{ top: 25%; right: 10%; }
        .circular-nav-item:nth-child(3) { bottom: 25%; right: 10%; }
        .circular-nav-item:nth-child(4){ bottom: 0; left: 50%; transform: translateX(-50%); }
        .circular-nav-item:nth-child(5) { bottom: 25%; left: 10%; }

        .circular-nav-item.active:nth-child(1) { transform: translateX(-50%) scale(1.5); }
        .circular-nav-item.active:nth-child(4) { transform: translateX(-50%) scale(1.5); }

        .circular-nav-center {
            position: absolute;
            top: 50%;
            left: 50%;
            transform: translate(-50%, -50%);
            text-align: center;
        }

        .circular-nav-number {
                        font-family: 'Playfair Display', serif;
           font-size: 2rem;
            color: var(--gold);
        }

        .circular-nav-label {
            font-size: 0.55rem;
            letter-spacing: 0.15em;
            text-transform: uppercase;
            color: var(--silver);
            margin-top: 0.25rem;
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
            font-family: 'Playfair Display', serif;
            font-size: 1.25rem;
            color: var(--cream);
            text-decoration: none;
            letter-spacing: 0.3em;
        }

        .header-cta {
            font-size: 0.65rem;
            letter-spacing: 0.2em;
            text-transform: uppercase;
            padding: 1rem 2rem;
            border: 1px solid var(--gold);
            color: var(--gold);
            text-decoration: none;
            transition: all 0.4s ease;
        }

        .header-cta:hover {
            background: var(--gold);
            color: var(--black);
        }

        /* Hero */
        .hero {
            height: 100vh;
            display: flex;
            align-items: center;
            position: relative;
            overflow: hidden;
        }

        .hero-ink-bg {
            position: absolute;
            inset: 0;
            background:
                radial-gradient(ellipse 80% 50% at 20% 80%, rgba(201, 169, 98, 0.1) 0%, ansparent 50%),
                radial-gradient(ellipse 60% 40% at 80% 20%, rgba(139, 38, 53, 0.1) 0%, transparent 50%);
            pointer-events: none;
        }

        .hero-drip {
            position: absolute;
            top: 0;
            width: 3px;
            height: 0;
            background: linear-gradient(to bottom, var(--gold), transparent);
            opacity: 0.3;
        }

        .hero-drip:nth-child(1) { left: 15%; animation: drip 4s ease infinite 0.5s; }
        .hero-drip:nth-child(2) { left: 35%; animation: drip 5s ease infinite 1s; }
        .hero-drip:nth-child(3) { left: 65%; animation: drip 4.5s ease infinite 0.8s; }
        .hero-drip:nth-child(4) { left: 85%; animation: drip 5.5s ease infinite 1.2s; }

        @keyframes drip {
            0% { height: 0; top: 0; opacity: 0.3; }
            50% { height: 30vh; opacity: 0.2; }
            100% { height: 0; top: 100%; opacity: 0; }
        }

        .hero-content {
            padding: 0 10rem;
            max-width: 900px;
            position: relative;
            z-index: 2;
        }

        .hero-tag {
            font-size: 0.65rem;
            letter-spacing: 0.5em;
            text-transform: uppercase;
            color: var(--gold);
            margin-bottom: 2rem;
            display: flex;
            align-items: center;
            gap: 1rem;
        }

        .hero-tag::before {
            content: '';
            width: 60px;
            height: 1px;
            background: var(--gold);
        }

        .hero-title {
            font-family: 'Playfair Display', serif;
            font-size: clamp(4rem, 12vw, 10rem);
            font-weight: 400;
            line-height: 0.9;
            letter-spacing: -0.02em;
        }

        .hero-title .char {
            display: inline-block;
            opacity: 0;
            transform: translateY(100px) rotate(10deg);
        }

        .hero-subtitle {
            font-size: 1rem;
            font-weight: 300;
            color: var(--silver);
            line-height: 1.8;
            margin-top: 3rem;
            max-width: 450px;
            opacity: 0;
            transform: translateY(30px);
        }

        .hero-image {
            position: absolute;
            right: 10%;
            top: 50%;
            transform: translateY(-50%);
            width: 35vw;
            height: 70vh;
            overflow: hidden;
            clip-path: polygon(15% 0%, 100% 0%, 85% 100%, 0% 100%);
            opacity: 0;
        }

        .hero-image img {
            width: 100%;
            height: 100%;
            object-fit: cover;
            filter: grayscale(30%) contrast(1.1);
        }

        .hero-image::after {
            content: '';
            position: absolute;
            inset: 0;
            background: linear-gradient(to right, var(--black), transparent 30%);
        }

        /* Artists Section */
        .artists {
            padding: 12rem 4rem;
            position: relative;
        }

        .artists-header {
            display: flex;
            justify-content: space-between;
            align-items: flex-end;
            mgin-bottom: 6rem;
        }

        .artists-title-group {
            max-width: 600px;
        }

        .artists-label {
            font-size: 0.65rem;
            letter-spacing: 0.4em;
            text-transform: uppercase;
            color: var(--gold);
            margin-bottom: 1.5rem;
        }

        .artists-title {
            font-family: 'Playfair Display', serif;
            font-size: clamp(2.5rem, 6vw, 4.5rem);
            font-weight: 400;
            line-height: 1.1;
        }

        .artists-count {
            font-family: 'Playfair Display', serif;
            font-size: 8rem;
            color: var(--charcoal);
            line-height: 1;
        }

        .artists-carousel {
            display: flex;
            gap: 4rem;
            overflow-x: auto;
            padding-bottom: 2rem;
            scrollbar-width: none;
            -ms-overflow-style: none;
        }

        .artists-carousel::-webkit-scrollbar {
            display: none;
        }

        .artist-card {
            flex: 0 0 350px;
            position: relative;
            cursor: pointer;
        }

        .artist-imae {
            width: 100%;
            aspect-ratio: 3/4;
            overflow: hidden;
            position: relative;
        }

        .artist-image img {
            width: 100%;
            height: 100%;
            object-fit: cover;
            filter: grayscale(100%);
            transition: all 0.6s ease;
        }

        .artist-card:hover .artist-image img {
            filter: grayscale(0%);
            transform: scale(1.05);
        }

        .artist-image::before {
            content: '';
            position: absolute;
            inset: 0;
      border: 1px solid var(--gold);
            opacity: 0;
            transform: translate(10px, 10px);
            transition: all 0.4s ease;
            z-index: 2;
        }

        .artist-card:hover .artist-image::before {
            opacity: 1;
            transform: translate(15px, 15px);
        }

        .artist-info {
            margin-top: 2rem;
        }

        .artist-name {
            font-family: 'Playfair Display', serif;
            font-size: 1.75rem;
            margin-bottom: 0.5rem;
        }

        .artist-specialty {
            font-size: 0.7rem;
            letter-spacing: 0.2em;
            text-transform: uppercase;
            color: var(--silver);
        }

        .artist-number {
            position: absolute;
            top: -2rem;
            right: 0;
            font-family: 'Playfair Display', serif;
            font-size: 6rem;
            color: var(--charcoal);
            line-height: 1;
            z-index: -1;
        }

         Style Section - Texte qui s'écrit */
        .styles {
            padding: 12rem 4rem;
            background: var(--dark);
            position: relative;
            overflow: hidden;
        }

        .styles-bg-text {
            position: absolute;
            top: 50%;
            left: 50%;
            transform: translate(-50%, -50%) rotate(-5deg);
            font-family: 'Playfair Display', serif;
            font-size: clamp(10rem, 25vw, 30rem);
            color: var(--charcoal);
            white-space: nowrap;
            pointer-events: none;
            opacity: 0.5;
        }

        .styles-header {
            text-align: center;
            margin-bottom: 8rem;
            position: relative;
            z-index: 2;
        }

        .styles-label {
            font-size: 0.65rem;
            letter-spacing: 0.4em;
            text-transform: uppercase;
            color: var(--gold);
            margin-bottom: 1.5rem;
        }

   .styles-title {
            font-family: 'Playfair Display', serif;
            font-size: clamp(2.5rem, 6vw, 4.5rem);
            font-weight: 400;
        }

        .styles-list {
            display: flex;
            flex-direction: column;
            gap: 0;
            position: relative;
            z-index: 2;
        }

        .style-item {
            padding: 3rem 0;
            border-bottom: 1px solid var(--gray);
            display: flex;
            justify-content: space-between;
            align-items: center;
            cursor: pointer;
            transition: all 0.4s ease;
            position: relative;
            overflow: hidden;
        }

        .style-item::before {
            content: '';
            position: absolute;
            left: 0;
            bottom: 0;
            width: 0;
            height: 100%;
            background: var(--charcoal);
            transition: width 0.6s ease;
            z-index: -1;
        }

        .style-item:hover::before {
            width: 100%;
        }

        .style-item:hover {
            padding-left: 3rem;
        }

        .style-name {
            font-family: 'Playfair Display', serif;
            font-size: clamp(2rem, 5vw, 4rem);
            font-weight: 400;
            transition: color 0.4s ease;
        }

        .style-item:hover .style-name {
            color: var(--gold);
        }

        .style-info {
            display: flex;
            align-items: center;
            gap: 3rem;
        }

        .style-count {
          font-size: 0.7rem;
            letter-spacing: 0.15em;
            text-transform: uppercase;
            color: var(--silver);
        }

        .style-arrow {
            width: 50px;
            height: 50px;
            border: 1px solid var(--gray);
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            transition: all 0.4s ease;
        }

        .style-arrow svg {
            width: 20px;
            height: 20px;
            stroke: var(--silver);
            transition: all 0.4s ease;
            transform: rotate(-45deg);
        }

        .style-item:hover .style-arrow {
            background: var(--gold);
            border-color: var(--gold);
        }

        .style-item:hover .style-arrow svg {
            stroke: var(--black);
            transform: rotate(0deg);
        }

        /* Process Section */
        .process {
            padding: 12rem 4rem;
            position: relativ;
        }

        .process-header {
            text-align: center;
            margin-bottom: 8rem;
        }

        .process-label {
      font-size: 0.65rem;
            letter-spacing: 04em;
            text-transform: uppercase;
            color: var(--gold);
            margin-bottom: 1.5rem;
        }

        .process-title {
            font-family: 'Playfair Display', serif;
            font-size: clamp(2.5rem, 6vw, 4.5rem);
            font-weight: 400;
        }

        .process-steps {
            display: flex;
            justify-content: center;
            gap: 0;
            max-width: 1200px;
            margin: 0 auto;
        }

        .process-step {
            flex: 1;
            padding: 4rem 3rem;
            border-left: 1px solid var(--gray);
            position: relative;
            text-align: center;
        }

        .process-step:first-child {
            border-left: none;
        }

        .process-step-ink {
            position: absolute;
            top: 0;
            left: 50%;
            transform: translateX(-50%);
            width: 60px;
            height: 60px;
            background: var(--gold);
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            transform: translateX(-50%) translateY(-50%) scale(0);
            transition: transform 0.6s cubic-bezier(0.34, 1.56, 0.64, 1);
        }

        .process-step.visible .process-step-ink {
            transform: translateX(-50%) translateY(-50%) scale(1);
        }

        .process-step-ink span {
            font-family: 'Playfair Display', seri;
            font-size: 1.5rem;
            color: var(--black);
        }

        .process-step-title {
            font-family: 'Playfair Display', serif;
            font-size: 1.5rem;
            margin-top: 3rem;
            margin-bottom: 1rem;
            opacity: 0;
            transform: translateY(20px);
            transition: all 0.6s ease 0.2s;
        }

        .process-step.visible .process-step-title {
            opacity: 1;
            transform: translateY(0);
        }

        .process-step-desc {
            font-size: 0.9rem;
            line-height: 1.8;
            color: var(--silver);
            ocity: 0;
            transform: translateY(20px);
            transition: all 0.6s ease 0.4s;
        }

        .process-step.visible .process-step-desc {
            opacity: 1;
            transform: translateY(0);
        }

        /* Contact Section */
        .contact {
            padding: 12rem 4rem;
            background: var(--dark);
            position: relative;
            overflow: hidden;
        }

        .contact-ink-splatter {
            position: absolute;
            width: 400px;
            height: 400px;
            background: radial-gradient(ellipse at center, rgba(201, 169, 98, 0.1) 0%, transparent 70%);
            border-radius: 50%;
            filter: blur(60px);
        }

        .contact-ink-splatter:nth-child(1) { top: -100px; right: -100px; }
        .contact-ink-splatter:nth-child(2) { bottom: -100px; left: -100px; }

        .contact-container {
            max-width: 1000px;
            margin: 0 auto;
            position: relative;
            z-index: 2;
        }

        .contact-header {
            text-align: center;
            margin-bottom: 6rem;
        }

        .contact-label {
            font-size: 0.65rem;
            letter-spacing: 0.4em;
            tt-transform: uppercase;
            color: var(--gold);
            margin-bottom: 1.5rem;
        }

        .contact-title {
            font-family: 'Plafair Display', serif;
            font-size: clamp(2.5rem, 6vw, 4.5rem);
            font-weight: 400;
            margin-bottom: 1rem;
        }

        .contact-subtitle {
            font-size: 1rem;
            color: var(--silver);
        }

        .contact-form {
            display: grid;
            grd-template-columns: 1fr 1fr;
            gap: 3rem;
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
            color: var(--silver);
            margin-bottom: 1rem;
        }

        .form-input,
        .form-textarea {
            width: 100%;
            padding: 1.25rem 0;
            font-family: 'Space Grotesk', sans-serif;
            font-size: 1rem;
            background: transparent;
            border: none;
            border-bottom: 1px solid var(--gray);
            color: var(--cream);
            transition: border-color 0.3s ease;
        }

        .form-input::placeholder,
        .form-textarea::placeholder {
            color: var(--gray);
        }

        .form-input:focus,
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
            font-family: 'Space Grotesk', sans-serif;
            font-size: 0.75rem;
            letter-spacing: 0.3em;
            text-transform: uppercase;
            background: transparent;
            color: var(--gold);
            border: 1px solid var(--gold);
            cursor: pointer;
            position: relative;
            overflow: hidden;
            transition: color 0.4s ease;
        }

        .form-submit button::before {
            content: '';
            position: absolute;
            inset: 0;
                        background: var(--gold);
            trnsform: translateY(100%);
            transition: transform 0.4s ease;
        }

        .form-submit button:hover::before {
            transform: translateY(0);
        }

        .form-submit button:hover {
            color: var(--black);
        }

        .form-submit button span {
            position: relativ;
            z-index: 1;
        }

        /* Footer */
        .footer {
            padding: 4rem;
            background: var(--black);
            border-top: 1px solid var(--charcoal);
        }

        .footer-content {
            max-width: 1400px;
            margin: 0 auto;
            display: flex;
            justify-content: space-between;
            align-items: center;
        }

        .footer-logo {
            font-family: 'Playfair Display', serif;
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
            color: var(--silver);
            text-decoration: none;
                        transition: color 0.3s ease;
        }

        .footer-links a:hover {
            color: var(--gold);
        }

        .footer-copy {
            font-size: 0.65rem;
            color: var(--gray);
        }

        /* Demo Badge */
        .demo-badge {
            position: fixed;
            bottom: 2rem;
            left: 2rem;
            padding: 1rem 1.5rem;
            background: var(--charcoal);
            border:1px solid var(--gray);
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
            font-size: 0.65rem;
            letter-spacing: 0.1em;
           text-transform: uppercase;
            color: var(--silver);
        }

        .demo-badge-text strong {
            color: var(--cream);
        }

        /* Responsive */
        @media (max-width: 1024px) {
            .circular-nav {
                display: none;
            }

            .header {
                padding: 1.5rem 2rem;
            }

            .hero-content {
                padding: 0 2rem;
            }

            .hero-image {
                display: none;
            }

            .artists {
                padding: 8rem 2rem;
            }

            .artists-header {
                flex-direction: column;
                align-items: flex-start;
                gap: 2rem;
            }

            .styles {
                padding: 8rem 2rem;
            }

            .style-info {
                gap: 1rem;
            }

            .style-count {
                display: none;
            }

            .process {
          padding: 8rem 2rem;
            }

            .process-steps {
                flex-direction: column;
                gap: 4rem;
            }

            .process-step {
              border-left: none;
                border-top: 1px solid var(--gray);
                padding-top: 5rem;
            }

            .process-step:first-child {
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

            .cursor-ink, .cursor-trail {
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

            .artist-card {
                flex: 0 0 280px;
            }

            .style-name {
                font-size: 1.5rem;
            }

            .style-item:hover {
                padding-left: 1rem;
            }
        }
    </style>
</head>
<body>
    <!-- Preloader -->
    <div class=""preloader" id="preloader">
        <div class="preloader-ink"></div>
        <div class="preloader-logo">NOIR INK</div>
        <div class="preloader-text">L'art sur la peau</div>
    </div>

        <!-- Custom Cursor -->
    <div class=""cursor-ink"></div>
    <div class="cursor-trail"></div>

    <!-- Circular Navigation -->
    <nav class="circular-nav">
        <div class="circular-nav-container">
            <div class="circular-nav-ring"></div>
            <div class="circular-nav-progress"></div>
            <div class="circular-nav-items">
                                <div class="circular-nav-item active" data-section="hero"></div>
                <div class="circur-nav-item" data-section=""artists"></div>
                <div class="circular-nav-item" data-section="styles"></div>
                <div class="circular-nav-item" data-section="process"></div>
                <div class="circular-nav-item" data-section="contact"></div>
            </div>
            <div class="circular-nav-center">
                <div class="circular-nav-number">01</div>
                <div class="circular-nav-label">Section</div>
            </div>
                </div>
    </nav>

    <!-- Header -->
    <header class="header">
        <a href="#" class="logo">NOIR INK</a>
        <a href="#contact" class="header-cta">Réserver</a>
    </header>

    <!-- Hero -->
    <section class="hero" id="hero">
        <div class="hero-ink-bg"></div>
        <div class="hero-drip"></div>
        <div class="hero-drip"></div>
        <div class="hero-drip"></div>
        <div class="hero-drip"></div>
        <div class="hero-content">
            <div class="hero-tag">Studio de Tatouage Paris</div>
            <h1 class="hero-title">
                <span class="char">L</span><span class=""char">'</span><span class="char">a</span><span class="char">r</span><span class="char">t</span>
                                <br>
                <span class="char">s</span><span class=""char">u</span><span class="char">r</span>
                <span class="char"> </span>
                <span class="char">l</span><span class="char">a</span>
                <span class="char"> </span>
                <span class="char">p</span><span class="char">e</span><span class="char">a</span><span class="char">u</span>
            </h1>
            <p class="hero-subtitle">Chaque tatouage raconte une histoire. Nous donnons vie à la vôtre avec passion, précision et un style unique.</p>
        </div>
        <div class="hero-image">
                        <img src="https://images.unsplash.com/photo-1611501275019-9b5cda994e8d?w=800&auto=format&fit=crop&q=80" alt="Tatouage artistique">
        </div>
    </section>

    <!-- Artists -->
    <section class="artists" id="artists">
        <div class="artists-header">
            <div class="artists-title-group">
                <span class="artists-label">Nos artistes</span>
                <h2 class="artists-title">Une équipe de créateurs passionnés</h2>
            </div>
            <div class="artists-count">04</div>
        </div>
        <div class="artists-carousel">
            <div class="artist-card">
                <span class="artist-number">01</span>
                <div class="artist-image">
                    <img src="https://images.unsplash.com/photo-1507003211169-0a1dd7228f2d?w=60&auto=format&fit=crop&q=80" alt="Marcus Chen">
                </div>
                <div class="artist-info">
                                        <h3 class="artist-name">Marcus Chen</h3>
                    <span class="artist-specialty">Réalisme & Portraits</span>
                </div>
            </div>
      <div class="artist-card">
                <span class="artist-number">02</span>
                <div class="artist-image">
                    <img src="https://images.unsplash.com/photo-1494790108377-be9c29b29330?w=600&auto=format&fit=crop&q=80" alt="Luna Martinez">
                </div>
                <div class="artist-info">
                                        <h3 class="artist-name">Luna Martinez</h3>
                    <span class="artist-specialty">Fine Line & Botanique</span>
                </div>
            </div>
            <div class="artist-card">
                <span class="artist-number">03</span>
                <div class="artist-image">
                    <img src="https://images.unsplash.com/photo-1472099645785-5658abf4ff4e?w=600&auto=format&fit=crop&q=80" alt="Alex Durand">
                </div>
                <div class="artist-info">
                                        <h3 class="artist-name">Alex Durand</h3>
                    <sp class="artist-specialty">Géométrique & Dotwork</span>
                </div>
            </div>
            <div class="artist-card">
                <span class="artist-number">04</span>
                <div class="artist-image">
                    <img src="https://images.unsplash.com/photo-1438761681033-6461ffad8d80?w=600&auto=format&fit=crop&q=80" alt="Sofia Nakamura">
                </div>
                <div class="artist-info">
                                        <h3 class="artist-name">Sofia Nakamura</h3>
                    <span class="artist-specialty">Japonais & Néo-traditionnel</span>
                </div>
            </div>
        </div>
    </section>

    <!-- Styles -->
    <section class="styles" id="styles">
        <div class="styles-bg-text">STYLES</div>
        <div class="styles-header">
            <span class="styles-label">Nos spécialités</span>
            <h2 class="styles-title">Trouvez votre style</h2>
        </div>
        <div class="styles-list">
            <div class="style-item">
                <h3 class="style-name">Réalisme</h3>
                <div class="style-info">
                    <span class="style-count">+200 réalisations</span>
                    <div class="style-arrow">
                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                            <path d="M5 12h14M12 5l7 7-7 7"/>
                        </svg>
                    </div>
                </div>
            </div>
            <div class="style-item">
                <h3 class="style-name">Fine Line</h3>
                <div class="style-info">
                    <span class="style-count">+350 réalisations</span>
                    <div class="style-arrow">
                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                            <path d="M5 12h14M12 5l7 7-7 7"/>
                        </svg>
                    </div>
                </div>
            </div>
            <v class="style-item">
                <h3 class="style-name">Géométrique</h3>
                <div class="style-info">
                    <span class="style-count">+180 réalisations</span>
                    <div class="style-arrow">
                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                            <path d="M5 12h14M12 5l7 7-7 7"/>
                        </svg>
                    </div>
                </div>
            </div>
            <div class="style-item">
                <h3 class="style-name">Japonais</h3>
                <div class="style-info">
              <span class="style-count">+150 réalisations</span>
                    <div class="style-arrow">
                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                            <path d="M5 12h14M12 5l7 7-7 7"/>
                        </svg>
                    </div>
                </div>
            </div>
            <div class="style-item">
                <h3 class="style-name">Black & Grey</h3>
                <div class="style-info">
                    <span class="style-count">+280 réalisations</span>
                    <div class="style-arrow">
                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                            <path d="M5 12h14M12 5l7 7-7 7">
                        </svg>
                    </div>
               </div>
            </div>
        </div>
    </section>

    <!-- Process -->
    <section class="process" id="process">
        <div class="process-header">
            <span class="process-label">Votre parcours</span>
            <h2 class="process-title">De l'idée à l'encre</h2>
        </div>
        <div class="process-steps">
            <div class="process-step">
                <div class="process-step-ink"><sn>1</span></div>
                <h3 class="process-step-title">Consultation</h3>
                <p class=""process-step-desc">Échangez sur votre projet, vos inspirations et vos attentes avec votre artiste.</p>
            <iv>
            <div class="process-step">
                <div class="process-step-ink"><span>2</span></div>
                <h3 class="process-step-title">Création</h3>
                <p class="process-step-desc">Votre artiste dessine une proposition unique adaptée à votre vision.</p>
            </div>
                        <div class="process-step">
                <div class="process-step-ink"><span>3</span></div>
                <h3 class="process-step-title">Réalisation</h3>
                <p class=""process-step-desc">Le jour J, dans un environnement stérile et confortable, votre tatouage prend vie.</p>
            </div>
            <div class="process-step">
                <div class="process-step-ink"><span>4</span></div>
                <h3 class="process-step-title">Suivi</h3>
                <p class="process-step-desc">Conseils personnalisés pour une cicatrisation optimale et un résultat parfait.</p>
            </div>
                </div>
    </section>

    <!-- Contact -->
    <section class="contact" id="contact">
        <div class="contact-ink-splatter"></div>
        <div class="contact-ink-splatter"></div>
        <div class="contact-container">
            <div class="contact-header">
                <span class="contact-label">Prêt à franchir le pas ?</span>
                <h2 class="contact-title">Réservez votre session</h2>
                <p class=""contact-subtitle">Décrivez-nous votre projet et nous vous recontacterons sous8h</p>
            </div>
            <form class="contact-form">
                <div class="form-group">
                    <label class="form-label">Nom</label>
                    <input tye="text" class="form-input" placeholder="Votre nom">
         </div>
                <div class="form-group">
                    <label class="form-label">Email</label>
                                        <input type="email" class="form-input" placeholder="votre@email.com">
                </div>
                <div class="form-group">
                    <label class="form-label">Style souhaité</label>
                    <input type="text" class=""form-input" placeholder="Réalisme, Fine Line, Géométrique...">
                </div>
                <div class="form-group">
                    <label class="form-label">Emplacement</label>
                    <input type="text" class="form-input" placeholder="Bras, dos, poignet...">
                </div>
                                <div class="form-group full">
                <label class="form-label">Décrivez votre projet</label>
                    <textarea class="form-textarea" placeholder="Parlez-nous de votre idée, de vos inspirations..."></textarea>
                </div>
                <div class="form-submit">
                    <button type="submit"><span>Envoyer ma demande</span></button>
                </div>
            </form>
        </div>
    </section>

    <!-- Footer -->
    <footer class="footer">
        <div class="footer-content">
            <div class="footer-logo">NOIR INK</div>
            <div class="footer-links">
                <a href="#artists">Artistes</a>
                <a href="#styles">Styles</a>
                <a href="#process">Processus</a>
                <a href="#contact">Contact</a>
            </div>
            <span class="footer-copy">© 2024 NOIR INK — Paris</span>
        </div>
    </footer>

    <!-- Demo Badge -->
    <a href="{{ url('/') }}" class=""demo-badge">
        <div class="demo-badge-dot"></div>
        <span class="demo-badge-text">Site démo par <strong>Soufiane Simmou</strong></span>
    </a>

    <script src="https://cdnjs.cloudflare.com/ajax/libs/gsap/3.12.2/gsap.min.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/gsap/3.12.2/ScrollTrigger.min.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/gsap/3.12.2/ScrollToPlugin.min.js"></script>
    <script>
        gsap.registerPlugin(ScrollTrigr, ScrollToPlugin);

        // Preloader
        const preloaderTl = gsap.timeline({
            onComplete: initPage
        });

        preloaderTl
            .to('.preloader-ink', {
                opacity: 1,
                scale: 3,
                duration: 1,
                delay: 1.5,
                ease: 'power2.in'
            })
            .to('.preloader', {
                opacity: 0,
                duration: 0.8,
                ease: 'power2.out'
            })
            .set('.preloader', { display: 'none' });

        // Custom cursor
        const cursorInk = document.querySelector('.cursor-ink');
        const cursorTrail = document.querySelector('.cursor-trail');
        let mouseX = 0, mouseY = 0;
        let inkX = 0, inkY = 0;
        let trailX = 0, trailY = 0;

        document.addEventListener('mousemove', (e) => {
            mouseX = e.clientX;
            mouseY = e.clientY;
        });

        gsap.ticker.add(() => {
            inkX += (mouseX - inkX) * 0.2;
            inkY += (mouseY - inkY) * 0.2;
            trailX += (mouseX - trailX) * 0.1;
            trailY += (mouseY - trailY) * 0.1;

            gsap.set(cursorInk, { x: inkX - 15, y: inkY - 15 });
            gsap.set(cursorTil, { x: trailX - 4, y: trailY - 4 });
        });

        // Cursor hover
        document.querySelectorAll('a, button, .artist-card, .style-item').forEach(el => {
            el.addEventListener('mouseenter', () => cursorInk.classList.add('expand'));
            el.addEventListener('mouseleave', () => cursorInk.classList.remove('expand'));
        });

        function initPage() {
            // Hero character animation
            gsap.to('.hero-title .char' {
                opacity: 1,
                y: 0,
                rotation: 0,
                duration: 0.8,
                stagger: 0.03,
                ease: 'back.out(1.7)'
            });

            gsap.to('.hero-subtitle', {
                opacity: 1,
                y: 0,
                duration: 1,
                delay: 0.8,
                ease: 'power3.out'
            });

            gsap.to('.hero-image', {
                opacity: 1,
                duration: 1.2,
                delay: 0.5,
                ease: 'power3.out'
            });

       // Artists section
            gsap.fromTo('.artists-header > *',
                { opacity: 0, y: 50 },
                {
                    scrollTrigger: {
                        trigger: '.artists',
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

            // Artist cards reveal
            gsp.fromTo('.artist-card',
                { opacity: 0, x: 100 },
                {
                    scrollTrigger: {
                        trigger: '.artists-carousel',
                        start: 'top 80%',
                        nce: true
                    },
                    opacity: 1,
                    x: 0,
                    duration: 1,
                    stagger: 0.15,
                    ease: 'power3.out'
                }
            );

            // Styles section
            gsap.fromTo('.styles-header > *',
                { opacity: 0, y: 50 },
                {
                    scrollTrigger: {
                        trigger: '.styles',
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

            gsap.fromTo('.style-item',
                { opacity: 0, x: -50 },
                {
                    scrolTrigger: {
                        trigger: '.styles-list',
                        start: 'top 80%',
                        once: true
                    },
                    opacity: 1,
                    x: 0,
                    duration: 0.8,
                    stagger: 0.1,
                    ease: 'power3.out'
                }
            );

            // Background text parallax
            gsap.to('.styles-bg-text', {
                scrollTrigger: {
                    trigger: '.styles',
                    start: 'top bottom',
                    end: 'bottom top',
                    scrub: 1
                },
                x: -200
            });

            // Process steps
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

            // Contact animations
            gsap.fromTo('.contact-header > *',
                { opacity: 0, y: 40 },
                {
                    scrollTrigger: {
                        trigger: '.contact',
                        start: 'top 70%',
                        once: true
                    },
                    opacity: 1,
                    y: 0,
                    duraion: 1,
                    stagger: 0.15,
                    ease: 'power3.out'
                }
            );

            gsap.fromTo('.contact-form .form-group',
                { opacity: 0, y: 30 },
                {
                    scrollTrigger: {
                        trigger: '.contact-form',
                        start: 'top 80%',
                        once: true
                    },
                    opacity: 1,
                    y: 0,
                    duration: 0.8,
                    stagger: 0.1,
                    ease: 'power3.out'
                }
            );

            // Circular navigation
            const sections = ['hero', 'artists', 'styles', 'process', 'contact'];
            const navItems = document.querySelectorAll('.circular-nav-item');
            const navNumber = document.querySelector('.circular-nav-number');
            const navProgress = document.querySelector('.circular-nav-progress');

            ScrollTrigger.create({
                trigger: 'body',
                start: 'top top',
                end: 'bottom bottom',
                onUpdate: (self) => {
                    const progress = self.progress * 360;
                    navProgress.style.background = `conic-gradient(var(--gold) ${progress}deg, transparent ${progress}deg)`;

                    const scrollPos = window.scrollY + window.innerHeight / 2;
                    sections.forEach((id, i) => {
                        conssection = document.getElementById(id);
                        if (section) {
                            const top = section.offsetTop;
                            const bottom = top + section.offsetHeight;
                            if (scrollPos >= top && scrollPos < bottom) {
                                navItems.forEach(item => item.classList.remove('active'));
                                navItems[i].classList.add('active');
                                navNumber.textContent = String(i + 1).padStart(2, '0');
                            }
                        }
                    });
                }
            });

            // Nav item click
            navItems.forEach((item, i) => {
                item.addEventListener('click', () => {
                    const section = document.getElementById(sections[i]);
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
</body>
</html>

