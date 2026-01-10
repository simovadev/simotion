<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>CleanCar Express - Lavage Auto Premium | Centre de Detailing</title>
    <meta name="description" content="CleanCar Express - Votre centre de lavage automobile haut de gamme. Detailing, céramique, protection et nettoyage professionnel. Résultats impeccables garantis.">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Outfit:wght@300;400;500;600;700;800&family=Space+Grotesk:wght@400;500;600;700&display=swap" rel="stylesheet">
    <script src="https://cdnjs.cloudflare.com/ajax/libs/gsap/3.12.2/gsap.min.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/gsap/3.12.2/ScrollTrigger.min.js"></script>
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        :root {
            --cyan: #00d4ff;
            --cyan-dark: #00a8cc;
            --purple: #7c3aed;
            --purple-light: #a78bfa;
            --dark: #0a0a0f;
            --dark-lighter: #12121a;
            --dark-card: #1a1a24;
            --gray: #6b7280;
            --gray-light: #9ca3af;
            --white: #ffffff;
            --gradient-main: linear-gradient(135deg, var(--cyan) 0%, var(--purple) 100%);
            --gradient-glow: linear-gradient(135deg, rgba(0, 212, 255, 0.3) 0%, rgba(124, 58, 237, 0.3) 100%);
        }

        html {
            scroll-behavior: smooth;
        }

        body {
            font-family: 'Outfit', sans-serif;
            background: var(--dark);
            color: var(--white);
            overflow-x: hidden;
            line-height: 1.6;
        }

        /* Animated Background Grid */
        .bg-grid {
            position: fixed;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            pointer-events: none;
            z-index: 0;
            opacity: 0.03;
            background-image:
                linear-gradient(rgba(0, 212, 255, 0.5) 1px, transparent 1px),
                linear-gradient(90deg, rgba(0, 212, 255, 0.5) 1px, transparent 1px);
            background-size: 60px 60px;
        }

        /* Floating Orbs */
        .floating-orbs {
            position: fixed;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            pointer-events: none;
            z-index: 1;
            overflow: hidden;
        }

        .orb {
            position: absolute;
            border-radius: 50%;
            filter: blur(80px);
            opacity: 0.4;
            animation: float 20s ease-in-out infinite;
        }

        .orb-1 {
            width: 600px;
            height: 600px;
            background: var(--cyan);
            top: -200px;
            right: -200px;
            animation-delay: 0s;
        }

        .orb-2 {
            width: 500px;
            height: 500px;
            background: var(--purple);
            bottom: -150px;
            left: -150px;
            animation-delay: -7s;
        }

        .orb-3 {
            width: 400px;
            height: 400px;
            background: var(--cyan-dark);
            top: 50%;
            left: 50%;
            transform: translate(-50%, -50%);
            animation-delay: -14s;
        }

        @keyframes float {
            0%, 100% { transform: translate(0, 0) scale(1); }
            25% { transform: translate(50px, -50px) scale(1.1); }
            50% { transform: translate(-30px, 30px) scale(0.9); }
            75% { transform: translate(-50px, -30px) scale(1.05); }
        }

        /* Navigation */
        .nav {
            position: fixed;
            top: 0;
            left: 0;
            right: 0;
            z-index: 1000;
            padding: 1rem 2rem;
            transition: all 0.4s cubic-bezier(0.4, 0, 0.2, 1);
        }

        .nav.scrolled {
            background: rgba(10, 10, 15, 0.9);
            backdrop-filter: blur(20px);
            border-bottom: 1px solid rgba(0, 212, 255, 0.1);
        }

        .nav-container {
            max-width: 1400px;
            margin: 0 auto;
            display: flex;
            justify-content: space-between;
            align-items: center;
        }

        .logo {
            display: flex;
            align-items: center;
            gap: 0.75rem;
            text-decoration: none;
        }

        .logo-icon {
            width: 50px;
            height: 50px;
            background: var(--gradient-main);
            border-radius: 12px;
            display: flex;
            align-items: center;
            justify-content: center;
            position: relative;
            overflow: hidden;
        }

        .logo-icon::before {
            content: '';
            position: absolute;
            top: -50%;
            left: -50%;
            width: 200%;
            height: 200%;
            background: linear-gradient(45deg, transparent, rgba(255,255,255,0.2), transparent);
            transform: rotate(45deg);
            animation: shimmer 3s infinite;
        }

        @keyframes shimmer {
            0% { transform: translateX(-100%) rotate(45deg); }
            100% { transform: translateX(100%) rotate(45deg); }
        }

        .logo-icon svg {
            width: 28px;
            height: 28px;
            fill: var(--white);
            position: relative;
            z-index: 1;
        }

        .logo-text {
            font-family: 'Space Grotesk', sans-serif;
            font-size: 1.5rem;
            font-weight: 700;
            color: var(--white);
        }

        .logo-text span {
            background: var(--gradient-main);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            background-clip: text;
        }

        .nav-links {
            display: flex;
            gap: 2.5rem;
            list-style: none;
        }

        .nav-links a {
            color: var(--gray-light);
            text-decoration: none;
            font-weight: 500;
            font-size: 0.95rem;
            transition: all 0.3s ease;
            position: relative;
        }

        .nav-links a::after {
            content: '';
            position: absolute;
            bottom: -8px;
            left: 0;
            width: 0;
            height: 2px;
            background: var(--gradient-main);
            transition: width 0.3s ease;
        }

        .nav-links a:hover {
            color: var(--white);
        }

        .nav-links a:hover::after {
            width: 100%;
        }

        .nav-cta {
            padding: 0.75rem 1.75rem;
            background: var(--gradient-main);
            border: none;
            border-radius: 50px;
            color: var(--white);
            font-family: 'Outfit', sans-serif;
            font-weight: 600;
            font-size: 0.95rem;
            cursor: pointer;
            transition: all 0.3s ease;
            text-decoration: none;
            position: relative;
            overflow: hidden;
        }

        .nav-cta::before {
            content: '';
            position: absolute;
            top: 0;
            left: -100%;
            width: 100%;
            height: 100%;
            background: linear-gradient(90deg, transparent, rgba(255,255,255,0.3), transparent);
            transition: left 0.5s ease;
        }

        .nav-cta:hover::before {
            left: 100%;
        }

        .nav-cta:hover {
            transform: translateY(-2px);
            box-shadow: 0 10px 40px rgba(0, 212, 255, 0.4);
        }

        .mobile-menu-btn {
            display: none;
            flex-direction: column;
            gap: 6px;
            background: none;
            border: none;
            cursor: pointer;
            padding: 5px;
        }

        .mobile-menu-btn span {
            width: 28px;
            height: 2px;
            background: var(--white);
            transition: all 0.3s ease;
        }

        /* Hero Section */
        .hero {
            min-height: 100vh;
            display: flex;
            align-items: center;
            position: relative;
            padding: 8rem 2rem 4rem;
            overflow: hidden;
        }

        .hero-container {
            max-width: 1400px;
            margin: 0 auto;
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 4rem;
            align-items: center;
            position: relative;
            z-index: 10;
        }

        .hero-content {
            position: relative;
        }

        .hero-badge {
            display: inline-flex;
            align-items: center;
            gap: 0.5rem;
            padding: 0.5rem 1rem;
            background: rgba(0, 212, 255, 0.1);
            border: 1px solid rgba(0, 212, 255, 0.3);
            border-radius: 50px;
            font-size: 0.875rem;
            color: var(--cyan);
            margin-bottom: 1.5rem;
        }

        .hero-badge-dot {
            width: 8px;
            height: 8px;
            background: var(--cyan);
            border-radius: 50%;
            animation: pulse 2s infinite;
        }

        @keyframes pulse {
            0%, 100% { opacity: 1; transform: scale(1); }
            50% { opacity: 0.5; transform: scale(1.2); }
        }

        .hero-title {
            font-family: 'Space Grotesk', sans-serif;
            font-size: clamp(2.5rem, 5vw, 4rem);
            font-weight: 700;
            line-height: 1.1;
            margin-bottom: 1.5rem;
        }

        .hero-title .gradient {
            background: var(--gradient-main);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            background-clip: text;
        }

        .hero-title .line {
            display: block;
        }

        .hero-subtitle {
            font-size: 1.25rem;
            color: var(--gray-light);
            margin-bottom: 2.5rem;
            max-width: 500px;
        }

        .hero-buttons {
            display: flex;
            gap: 1rem;
            flex-wrap: wrap;
        }

        .btn-primary {
            padding: 1rem 2.5rem;
            background: var(--gradient-main);
            border: none;
            border-radius: 50px;
            color: var(--white);
            font-family: 'Outfit', sans-serif;
            font-weight: 600;
            font-size: 1rem;
            cursor: pointer;
            transition: all 0.3s ease;
            text-decoration: none;
            display: inline-flex;
            align-items: center;
            gap: 0.5rem;
        }

        .btn-primary:hover {
            transform: translateY(-3px);
            box-shadow: 0 20px 50px rgba(0, 212, 255, 0.4);
        }

        .btn-secondary {
            padding: 1rem 2.5rem;
            background: transparent;
            border: 2px solid rgba(255, 255, 255, 0.2);
            border-radius: 50px;
            color: var(--white);
            font-family: 'Outfit', sans-serif;
            font-weight: 600;
            font-size: 1rem;
            cursor: pointer;
            transition: all 0.3s ease;
            text-decoration: none;
            display: inline-flex;
            align-items: center;
            gap: 0.5rem;
        }

        .btn-secondary:hover {
            background: rgba(255, 255, 255, 0.1);
            border-color: var(--cyan);
        }

        .hero-stats {
            display: flex;
            gap: 3rem;
            margin-top: 3rem;
            padding-top: 2rem;
            border-top: 1px solid rgba(255, 255, 255, 0.1);
        }

        .hero-stat {
            text-align: left;
        }

        .hero-stat-value {
            font-family: 'Space Grotesk', sans-serif;
            font-size: 2.5rem;
            font-weight: 700;
            background: var(--gradient-main);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            background-clip: text;
        }

        .hero-stat-label {
            font-size: 0.875rem;
            color: var(--gray);
            margin-top: 0.25rem;
        }

        /* Hero Visual */
        .hero-visual {
            position: relative;
            display: flex;
            justify-content: center;
            align-items: center;
        }

        .hero-car-wrapper {
            position: relative;
            width: 100%;
            aspect-ratio: 4/3;
        }

        .hero-car-glow {
            position: absolute;
            bottom: 0;
            left: 50%;
            transform: translateX(-50%);
            width: 80%;
            height: 30px;
            background: var(--gradient-main);
            filter: blur(40px);
            opacity: 0.6;
            border-radius: 50%;
        }

        .hero-car-image {
            width: 100%;
            height: 100%;
            object-fit: contain;
            position: relative;
            z-index: 2;
            filter: drop-shadow(0 30px 60px rgba(0, 0, 0, 0.5));
        }

        .hero-floating-card {
            position: absolute;
            background: rgba(26, 26, 36, 0.9);
            backdrop-filter: blur(20px);
            border: 1px solid rgba(255, 255, 255, 0.1);
            border-radius: 16px;
            padding: 1rem 1.25rem;
            z-index: 10;
        }

        .hero-floating-card.card-1 {
            top: 10%;
            right: -10%;
            animation: floatCard 6s ease-in-out infinite;
        }

        .hero-floating-card.card-2 {
            bottom: 20%;
            left: -5%;
            animation: floatCard 6s ease-in-out infinite;
            animation-delay: -3s;
        }

        @keyframes floatCard {
            0%, 100% { transform: translateY(0); }
            50% { transform: translateY(-15px); }
        }

        .floating-card-icon {
            width: 40px;
            height: 40px;
            background: var(--gradient-main);
            border-radius: 10px;
            display: flex;
            align-items: center;
            justify-content: center;
            margin-bottom: 0.75rem;
        }

        .floating-card-icon svg {
            width: 22px;
            height: 22px;
            stroke: var(--white);
            fill: none;
        }

        .floating-card-title {
            font-weight: 600;
            font-size: 0.95rem;
            margin-bottom: 0.25rem;
        }

        .floating-card-text {
            font-size: 0.8rem;
            color: var(--gray-light);
        }

        /* Section Common Styles */
        .section {
            padding: 6rem 2rem;
            position: relative;
            z-index: 10;
        }

        .section-container {
            max-width: 1400px;
            margin: 0 auto;
        }

        .section-header {
            text-align: center;
            margin-bottom: 4rem;
        }

        .section-label {
            display: inline-block;
            padding: 0.5rem 1.5rem;
            background: rgba(0, 212, 255, 0.1);
            border: 1px solid rgba(0, 212, 255, 0.2);
            border-radius: 50px;
            font-size: 0.875rem;
            color: var(--cyan);
            margin-bottom: 1.5rem;
            font-weight: 500;
        }

        .section-title {
            font-family: 'Space Grotesk', sans-serif;
            font-size: clamp(2rem, 4vw, 3rem);
            font-weight: 700;
            margin-bottom: 1rem;
        }

        .section-title .gradient {
            background: var(--gradient-main);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            background-clip: text;
        }

        .section-subtitle {
            font-size: 1.125rem;
            color: var(--gray-light);
            max-width: 600px;
            margin: 0 auto;
        }

        /* Services Section */
        .services-grid {
            display: grid;
            grid-template-columns: repeat(3, 1fr);
            gap: 2rem;
        }

        .service-card {
            background: var(--dark-card);
            border: 1px solid rgba(255, 255, 255, 0.05);
            border-radius: 24px;
            padding: 2.5rem;
            position: relative;
            overflow: hidden;
            transition: all 0.4s cubic-bezier(0.4, 0, 0.2, 1);
            cursor: pointer;
        }

        .service-card::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            right: 0;
            height: 4px;
            background: var(--gradient-main);
            transform: scaleX(0);
            transition: transform 0.4s ease;
        }

        .service-card:hover::before {
            transform: scaleX(1);
        }

        .service-card:hover {
            transform: translateY(-10px);
            border-color: rgba(0, 212, 255, 0.3);
            box-shadow: 0 30px 60px rgba(0, 0, 0, 0.3);
        }

        .service-icon {
            width: 70px;
            height: 70px;
            background: rgba(0, 212, 255, 0.1);
            border-radius: 20px;
            display: flex;
            align-items: center;
            justify-content: center;
            margin-bottom: 1.5rem;
            transition: all 0.4s ease;
        }

        .service-card:hover .service-icon {
            background: var(--gradient-main);
            transform: rotate(-5deg) scale(1.1);
        }

        .service-icon svg {
            width: 32px;
            height: 32px;
            stroke: var(--cyan);
            fill: none;
            transition: stroke 0.4s ease;
        }

        .service-card:hover .service-icon svg {
            stroke: var(--white);
        }

        .service-title {
            font-family: 'Space Grotesk', sans-serif;
            font-size: 1.35rem;
            font-weight: 600;
            margin-bottom: 0.75rem;
        }

        .service-description {
            color: var(--gray-light);
            font-size: 0.95rem;
            margin-bottom: 1.5rem;
            line-height: 1.7;
        }

        .service-price {
            font-family: 'Space Grotesk', sans-serif;
            font-size: 1.75rem;
            font-weight: 700;
            background: var(--gradient-main);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            background-clip: text;
            margin-bottom: 1.25rem;
        }

        .service-features {
            list-style: none;
            display: flex;
            flex-direction: column;
            gap: 0.5rem;
        }

        .service-features li {
            display: flex;
            align-items: center;
            gap: 0.5rem;
            font-size: 0.9rem;
            color: var(--gray-light);
        }

        .service-features li svg {
            width: 16px;
            height: 16px;
            stroke: var(--cyan);
            fill: none;
            flex-shrink: 0;
        }

        /* Featured Package */
        .service-card.featured {
            background: linear-gradient(135deg, rgba(0, 212, 255, 0.1) 0%, rgba(124, 58, 237, 0.1) 100%);
            border-color: rgba(0, 212, 255, 0.3);
            grid-column: span 1;
        }

        .service-card.featured::after {
            content: 'POPULAIRE';
            position: absolute;
            top: 1.5rem;
            right: 1.5rem;
            padding: 0.35rem 0.75rem;
            background: var(--gradient-main);
            border-radius: 50px;
            font-size: 0.7rem;
            font-weight: 700;
            letter-spacing: 0.5px;
        }

        /* Process Section */
        .process-section {
            background: var(--dark-lighter);
        }

        .process-steps {
            display: grid;
            grid-template-columns: repeat(4, 1fr);
            gap: 2rem;
            position: relative;
        }

        .process-steps::before {
            content: '';
            position: absolute;
            top: 50px;
            left: 15%;
            right: 15%;
            height: 2px;
            background: linear-gradient(90deg, transparent, var(--cyan), var(--purple), transparent);
            opacity: 0.3;
        }

        .process-step {
            text-align: center;
            position: relative;
        }

        .process-number {
            width: 100px;
            height: 100px;
            background: var(--dark-card);
            border: 2px solid rgba(0, 212, 255, 0.3);
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            margin: 0 auto 1.5rem;
            font-family: 'Space Grotesk', sans-serif;
            font-size: 2rem;
            font-weight: 700;
            background: var(--gradient-main);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            background-clip: text;
            position: relative;
            z-index: 1;
        }

        .process-step:hover .process-number {
            background: var(--gradient-main);
            -webkit-background-clip: initial;
            -webkit-text-fill-color: var(--white);
            color: var(--white);
            transform: scale(1.1);
            transition: all 0.3s ease;
        }

        .process-title {
            font-family: 'Space Grotesk', sans-serif;
            font-size: 1.25rem;
            font-weight: 600;
            margin-bottom: 0.75rem;
        }

        .process-text {
            color: var(--gray-light);
            font-size: 0.95rem;
        }

        /* Gallery Section */
        .gallery-grid {
            display: grid;
            grid-template-columns: repeat(3, 1fr);
            grid-template-rows: repeat(2, 280px);
            gap: 1.5rem;
        }

        .gallery-item {
            position: relative;
            border-radius: 20px;
            overflow: hidden;
            cursor: pointer;
        }

        .gallery-item:nth-child(1) {
            grid-row: span 2;
        }

        .gallery-item img {
            width: 100%;
            height: 100%;
            object-fit: cover;
            transition: transform 0.6s ease;
        }

        .gallery-item:hover img {
            transform: scale(1.1);
        }

        .gallery-overlay {
            position: absolute;
            inset: 0;
            background: linear-gradient(to top, rgba(10, 10, 15, 0.9) 0%, transparent 60%);
            opacity: 0;
            transition: opacity 0.4s ease;
            display: flex;
            align-items: flex-end;
            padding: 1.5rem;
        }

        .gallery-item:hover .gallery-overlay {
            opacity: 1;
        }

        .gallery-caption {
            font-family: 'Space Grotesk', sans-serif;
            font-size: 1.1rem;
            font-weight: 600;
        }

        /* Testimonials Section */
        .testimonials-section {
            background: var(--dark-lighter);
        }

        .testimonials-grid {
            display: grid;
            grid-template-columns: repeat(3, 1fr);
            gap: 2rem;
        }

        .testimonial-card {
            background: var(--dark-card);
            border: 1px solid rgba(255, 255, 255, 0.05);
            border-radius: 24px;
            padding: 2.5rem;
            position: relative;
            transition: all 0.4s ease;
        }

        .testimonial-card:hover {
            transform: translateY(-10px);
            border-color: rgba(0, 212, 255, 0.2);
        }

        .testimonial-quote-icon {
            width: 50px;
            height: 50px;
            background: rgba(0, 212, 255, 0.1);
            border-radius: 12px;
            display: flex;
            align-items: center;
            justify-content: center;
            margin-bottom: 1.5rem;
        }

        .testimonial-quote-icon svg {
            width: 24px;
            height: 24px;
            fill: var(--cyan);
        }

        .testimonial-text {
            font-size: 1.05rem;
            line-height: 1.8;
            color: var(--gray-light);
            margin-bottom: 2rem;
        }

        .testimonial-author {
            display: flex;
            align-items: center;
            gap: 1rem;
        }

        .testimonial-avatar {
            width: 55px;
            height: 55px;
            border-radius: 50%;
            object-fit: cover;
            border: 3px solid rgba(0, 212, 255, 0.3);
        }

        .testimonial-name {
            font-family: 'Space Grotesk', sans-serif;
            font-weight: 600;
            font-size: 1.05rem;
        }

        .testimonial-role {
            font-size: 0.875rem;
            color: var(--gray);
        }

        .testimonial-stars {
            display: flex;
            gap: 0.25rem;
            margin-top: 0.5rem;
        }

        .testimonial-stars svg {
            width: 16px;
            height: 16px;
            fill: var(--cyan);
        }

        /* Stats Section */
        .stats-section {
            padding: 5rem 2rem;
            background: linear-gradient(135deg, rgba(0, 212, 255, 0.05) 0%, rgba(124, 58, 237, 0.05) 100%);
            border-top: 1px solid rgba(0, 212, 255, 0.1);
            border-bottom: 1px solid rgba(0, 212, 255, 0.1);
        }

        .stats-grid {
            max-width: 1200px;
            margin: 0 auto;
            display: grid;
            grid-template-columns: repeat(4, 1fr);
            gap: 2rem;
        }

        .stat-item {
            text-align: center;
            padding: 2rem;
            background: var(--dark-card);
            border-radius: 20px;
            border: 1px solid rgba(255, 255, 255, 0.05);
            transition: all 0.3s ease;
        }

        .stat-item:hover {
            transform: translateY(-5px);
            border-color: rgba(0, 212, 255, 0.3);
        }

        .stat-value {
            font-family: 'Space Grotesk', sans-serif;
            font-size: 3rem;
            font-weight: 700;
            background: var(--gradient-main);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            background-clip: text;
            margin-bottom: 0.5rem;
        }

        .stat-label {
            font-size: 1rem;
            color: var(--gray-light);
        }

        /* CTA Section */
        .cta-section {
            padding: 8rem 2rem;
            position: relative;
            overflow: hidden;
        }

        .cta-container {
            max-width: 1000px;
            margin: 0 auto;
            text-align: center;
            position: relative;
            z-index: 10;
        }

        .cta-glow {
            position: absolute;
            top: 50%;
            left: 50%;
            transform: translate(-50%, -50%);
            width: 600px;
            height: 600px;
            background: var(--gradient-main);
            filter: blur(150px);
            opacity: 0.2;
            border-radius: 50%;
        }

        .cta-title {
            font-family: 'Space Grotesk', sans-serif;
            font-size: clamp(2rem, 4vw, 3.5rem);
            font-weight: 700;
            margin-bottom: 1.5rem;
        }

        .cta-subtitle {
            font-size: 1.25rem;
            color: var(--gray-light);
            margin-bottom: 3rem;
            max-width: 600px;
            margin-left: auto;
            margin-right: auto;
        }

        .cta-buttons {
            display: flex;
            gap: 1.5rem;
            justify-content: center;
            flex-wrap: wrap;
        }

        /* Contact Section */
        .contact-section {
            background: var(--dark-lighter);
        }

        .contact-grid {
            display: grid;
            grid-template-columns: 1fr 1.2fr;
            gap: 4rem;
            align-items: start;
        }

        .contact-info {
            padding-right: 2rem;
        }

        .contact-info-title {
            font-family: 'Space Grotesk', sans-serif;
            font-size: 2rem;
            font-weight: 700;
            margin-bottom: 1.5rem;
        }

        .contact-info-text {
            color: var(--gray-light);
            font-size: 1.05rem;
            line-height: 1.8;
            margin-bottom: 2.5rem;
        }

        .contact-details {
            display: flex;
            flex-direction: column;
            gap: 1.5rem;
        }

        .contact-detail {
            display: flex;
            align-items: flex-start;
            gap: 1rem;
        }

        .contact-detail-icon {
            width: 50px;
            height: 50px;
            background: rgba(0, 212, 255, 0.1);
            border-radius: 12px;
            display: flex;
            align-items: center;
            justify-content: center;
            flex-shrink: 0;
        }

        .contact-detail-icon svg {
            width: 24px;
            height: 24px;
            stroke: var(--cyan);
            fill: none;
        }

        .contact-detail-label {
            font-size: 0.875rem;
            color: var(--gray);
            margin-bottom: 0.25rem;
        }

        .contact-detail-value {
            font-family: 'Space Grotesk', sans-serif;
            font-size: 1.1rem;
            font-weight: 500;
        }

        /* Contact Form */
        .contact-form {
            background: var(--dark-card);
            border: 1px solid rgba(255, 255, 255, 0.05);
            border-radius: 24px;
            padding: 3rem;
        }

        .form-row {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 1.5rem;
            margin-bottom: 1.5rem;
        }

        .form-group {
            display: flex;
            flex-direction: column;
            gap: 0.5rem;
        }

        .form-group.full {
            grid-column: span 2;
        }

        .form-label {
            font-weight: 500;
            font-size: 0.95rem;
        }

        .form-input,
        .form-textarea,
        .form-select {
            padding: 1rem 1.25rem;
            background: var(--dark);
            border: 1px solid rgba(255, 255, 255, 0.1);
            border-radius: 12px;
            color: var(--white);
            font-family: 'Outfit', sans-serif;
            font-size: 1rem;
            transition: all 0.3s ease;
        }

        .form-input:focus,
        .form-textarea:focus,
        .form-select:focus {
            outline: none;
            border-color: var(--cyan);
            box-shadow: 0 0 0 4px rgba(0, 212, 255, 0.1);
        }

        .form-textarea {
            resize: vertical;
            min-height: 140px;
        }

        .form-submit {
            width: 100%;
            padding: 1.25rem 2rem;
            background: var(--gradient-main);
            border: none;
            border-radius: 12px;
            color: var(--white);
            font-family: 'Outfit', sans-serif;
            font-weight: 600;
            font-size: 1.1rem;
            cursor: pointer;
            transition: all 0.3s ease;
            margin-top: 1rem;
        }

        .form-submit:hover {
            transform: translateY(-3px);
            box-shadow: 0 20px 50px rgba(0, 212, 255, 0.3);
        }

        /* Footer */
        .footer {
            background: var(--dark);
            border-top: 1px solid rgba(255, 255, 255, 0.05);
            padding: 5rem 2rem 2rem;
        }

        .footer-container {
            max-width: 1400px;
            margin: 0 auto;
        }

        .footer-grid {
            display: grid;
            grid-template-columns: 2fr 1fr 1fr 1fr;
            gap: 4rem;
            margin-bottom: 4rem;
        }

        .footer-brand {
            max-width: 350px;
        }

        .footer-logo {
            display: flex;
            align-items: center;
            gap: 0.75rem;
            margin-bottom: 1.5rem;
        }

        .footer-description {
            color: var(--gray-light);
            line-height: 1.8;
            margin-bottom: 1.5rem;
        }

        .footer-social {
            display: flex;
            gap: 1rem;
        }

        .footer-social a {
            width: 45px;
            height: 45px;
            background: rgba(255, 255, 255, 0.05);
            border-radius: 12px;
            display: flex;
            align-items: center;
            justify-content: center;
            transition: all 0.3s ease;
        }

        .footer-social a:hover {
            background: var(--gradient-main);
            transform: translateY(-3px);
        }

        .footer-social svg {
            width: 20px;
            height: 20px;
            fill: var(--white);
        }

        .footer-title {
            font-family: 'Space Grotesk', sans-serif;
            font-size: 1.1rem;
            font-weight: 600;
            margin-bottom: 1.5rem;
        }

        .footer-links {
            list-style: none;
            display: flex;
            flex-direction: column;
            gap: 0.75rem;
        }

        .footer-links a {
            color: var(--gray-light);
            text-decoration: none;
            transition: color 0.3s ease;
        }

        .footer-links a:hover {
            color: var(--cyan);
        }

        .footer-bottom {
            padding-top: 2rem;
            border-top: 1px solid rgba(255, 255, 255, 0.05);
            display: flex;
            justify-content: space-between;
            align-items: center;
            flex-wrap: wrap;
            gap: 1rem;
        }

        .footer-copyright {
            color: var(--gray);
            font-size: 0.9rem;
        }

        /* Demo Badge */
        .demo-badge {
            position: fixed;
            bottom: 2rem;
            right: 2rem;
            background: rgba(26, 26, 36, 0.95);
            backdrop-filter: blur(20px);
            border: 1px solid rgba(0, 212, 255, 0.3);
            border-radius: 50px;
            padding: 0.75rem 1.5rem;
            display: flex;
            align-items: center;
            gap: 0.75rem;
            z-index: 1000;
            transition: all 0.3s ease;
        }

        .demo-badge:hover {
            transform: translateY(-3px);
            box-shadow: 0 10px 40px rgba(0, 212, 255, 0.2);
        }

        .demo-badge-dot {
            width: 10px;
            height: 10px;
            background: var(--cyan);
            border-radius: 50%;
            animation: pulse 2s infinite;
        }

        .demo-badge-text {
            font-size: 0.9rem;
            color: var(--gray-light);
        }

        .demo-badge-text strong {
            color: var(--white);
        }

        /* Responsive - Tablettes */
        @media (max-width: 1024px) {
            .nav {
                padding: 1rem 1.5rem;
            }

            .nav-container {
                max-width: 100%;
            }

            .logo-icon {
                width: 45px;
                height: 45px;
            }

            .logo-icon svg {
                width: 24px;
                height: 24px;
            }

            .logo-text {
                font-size: 1.35rem;
            }

            .nav-links {
                gap: 2rem;
            }

            .nav-links a {
                font-size: 0.9rem;
            }

            .nav-cta {
                padding: 0.65rem 1.5rem;
                font-size: 0.9rem;
            }

            .hero {
                padding: 7rem 1.5rem 3rem;
            }

            .hero-container {
                gap: 3rem;
            }

            .hero-title {
                font-size: clamp(2.25rem, 4.5vw, 3.5rem);
            }

            .hero-subtitle {
                font-size: 1.15rem;
            }

            .hero-buttons {
                gap: 0.875rem;
            }

            .btn-primary, .btn-secondary {
                padding: 0.875rem 2rem;
                font-size: 0.95rem;
            }

            .hero-stats {
                gap: 2.5rem;
                margin-top: 2.5rem;
            }

            .hero-stat-value {
                font-size: 2.25rem;
            }

            .section {
                padding: 4rem 1.5rem;
            }

            .section-title {
                font-size: clamp(2rem, 4vw, 2.75rem);
            }

            .section-subtitle {
                font-size: 1.05rem;
            }

            .services-grid {
                grid-template-columns: repeat(2, 1fr);
                gap: 1.75rem;
            }

            .process-steps {
                grid-template-columns: repeat(2, 1fr);
                gap: 2rem;
            }

            .process-steps::before {
                display: none;
            }

            .gallery-grid {
                grid-template-columns: repeat(2, 1fr);
                gap: 1rem;
            }

            .testimonials-grid {
                gap: 1.75rem;
            }

            .stats-grid {
                grid-template-columns: repeat(2, 1fr);
                gap: 2rem;
            }

            .contact-grid {
                gap: 2.5rem;
            }

            .footer-grid {
                grid-template-columns: 1fr 1fr;
                gap: 2.5rem;
            }
        }

        /* Responsive - Mobile Large */
        @media (max-width: 768px) {
            .nav {
                padding: 0.875rem 1.25rem;
            }

            .logo-icon {
                width: 40px;
                height: 40px;
            }

            .logo-icon svg {
                width: 22px;
                height: 22px;
            }

            .logo-text {
                font-size: 1.2rem;
            }

            .nav-links {
                display: none;
            }

            .nav-cta {
                padding: 0.625rem 1.25rem;
                font-size: 0.875rem;
            }

            .mobile-menu-btn {
                display: flex;
            }

            .mobile-menu-btn span {
                width: 24px;
            }

            .hero {
                min-height: auto;
                padding: 6rem 1.25rem 2.5rem;
            }

            .hero-container {
                grid-template-columns: 1fr;
                gap: 2.5rem;
                text-align: center;
            }

            .hero-badge {
                justify-content: center;
                font-size: 0.8rem;
                padding: 0.45rem 0.875rem;
            }

            .hero-title {
                font-size: clamp(1.875rem, 6vw, 2.5rem);
                margin-bottom: 1.25rem;
            }

            .hero-subtitle {
                font-size: 1rem;
                margin: 0 auto 2rem;
                max-width: 100%;
            }

            .hero-buttons {
                flex-direction: column;
                gap: 0.75rem;
                justify-content: center;
            }

            .btn-primary, .btn-secondary {
                padding: 0.875rem 2rem;
                font-size: 0.95rem;
                width: 100%;
                max-width: 300px;
                justify-content: center;
            }

            .hero-stats {
                flex-direction: row;
                gap: 1.5rem;
                margin-top: 2rem;
                padding-top: 1.5rem;
                justify-content: center;
                flex-wrap: wrap;
            }

            .hero-stat {
                text-align: center;
                flex: 1;
                min-width: 100px;
            }

            .hero-stat-value {
                font-size: 2rem;
            }

            .hero-stat-label {
                font-size: 0.8rem;
            }

            .hero-visual {
                max-width: 450px;
                margin: 0 auto;
            }

            .hero-floating-card {
                padding: 0.875rem 1rem;
            }

            .hero-floating-card.card-1 {
                top: 5%;
                right: 0;
            }

            .hero-floating-card.card-2 {
                bottom: 15%;
                left: 0;
            }

            .floating-card-title {
                font-size: 0.875rem;
            }

            .floating-card-text {
                font-size: 0.75rem;
            }

            .section {
                padding: 3.5rem 1.25rem;
            }

            .section-header {
                margin-bottom: 2.5rem;
            }

            .section-label {
                font-size: 0.8rem;
                padding: 0.4rem 0.875rem;
                margin-bottom: 1rem;
            }

            .section-title {
                font-size: clamp(1.75rem, 5vw, 2.25rem);
                margin-bottom: 1rem;
            }

            .section-subtitle {
                font-size: 0.95rem;
                max-width: 100%;
            }

            .services-grid {
                grid-template-columns: 1fr;
                gap: 1.5rem;
            }

            .service-card {
                padding: 2rem 1.5rem;
            }

            .service-icon {
                width: 50px;
                height: 50px;
                margin-bottom: 1.25rem;
            }

            .service-icon svg {
                width: 24px;
                height: 24px;
            }

            .service-title {
                font-size: 1.35rem;
                margin-bottom: 0.75rem;
            }

            .service-description {
                font-size: 0.9rem;
                margin-bottom: 1.25rem;
            }

            .service-price {
                font-size: 2rem;
                margin-bottom: 1.25rem;
            }

            .service-features {
                gap: 0.625rem;
            }

            .service-features li {
                font-size: 0.875rem;
            }

            .process-steps {
                grid-template-columns: 1fr;
                gap: 1.5rem;
            }

            .process-step {
                padding: 2rem 1.5rem;
            }

            .process-number {
                width: 45px;
                height: 45px;
                font-size: 1.25rem;
                margin-bottom: 1.25rem;
            }

            .process-step h3 {
                font-size: 1.35rem;
                margin-bottom: 0.75rem;
            }

            .process-step p {
                font-size: 0.9rem;
            }

            .gallery-grid {
                grid-template-columns: 1fr;
                gap: 0.875rem;
            }

            .gallery-item:nth-child(1) {
                grid-row: span 1;
            }

            .gallery-overlay-title {
                font-size: 1.15rem;
            }

            .gallery-overlay-category {
                font-size: 0.8rem;
            }

            .testimonials-grid {
                grid-template-columns: 1fr;
                gap: 1.5rem;
            }

            .testimonial-card {
                padding: 2rem 1.5rem;
            }

            .testimonial-rating {
                margin-bottom: 1.25rem;
            }

            .testimonial-rating svg {
                width: 18px;
                height: 18px;
            }

            .testimonial-text {
                font-size: 0.95rem;
                margin-bottom: 1.5rem;
            }

            .testimonial-author-name {
                font-size: 1rem;
            }

            .testimonial-author-role {
                font-size: 0.8rem;
            }

            .stats-grid {
                grid-template-columns: 1fr;
                gap: 1.5rem;
            }

            .stat-card {
                padding: 2rem 1.5rem;
            }

            .stat-number {
                font-size: 2.5rem;
            }

            .stat-label {
                font-size: 0.9rem;
            }

            .contact-grid {
                grid-template-columns: 1fr;
                gap: 2rem;
            }

            .contact-info-item {
                padding: 1.5rem;
            }

            .contact-info-icon {
                width: 45px;
                height: 45px;
                margin-bottom: 1.25rem;
            }

            .contact-info-icon svg {
                width: 22px;
                height: 22px;
            }

            .contact-info-item h3 {
                font-size: 1.15rem;
                margin-bottom: 0.5rem;
            }

            .contact-info-item p {
                font-size: 0.9rem;
            }

            .form-row {
                grid-template-columns: 1fr;
                gap: 1.25rem;
            }

            .form-group.full {
                grid-column: span 1;
            }

            .form-label {
                font-size: 0.875rem;
            }

            .form-input, .form-textarea {
                padding: 0.875rem 1rem;
                font-size: 0.95rem;
            }

            .form-submit {
                padding: 0.875rem 2rem;
                font-size: 0.95rem;
            }

            .footer-grid {
                grid-template-columns: 1fr;
                gap: 2.5rem;
            }

            .footer-logo {
                font-size: 1.35rem;
            }

            .footer-description {
                font-size: 0.9rem;
            }

            .footer-links-title {
                font-size: 1.15rem;
            }

            .footer-links a {
                font-size: 0.9rem;
            }

            .footer-bottom {
                flex-direction: column;
                gap: 1rem;
                text-align: center;
                padding-top: 2rem;
            }

            .footer-copyright {
                font-size: 0.85rem;
            }

            .footer-social {
                gap: 0.75rem;
                justify-content: center;
            }

            .footer-social a {
                width: 36px;
                height: 36px;
            }

            .footer-social svg {
                width: 18px;
                height: 18px;
            }

            .demo-badge {
                bottom: 1rem;
                right: 1rem;
                left: 1rem;
                padding: 0.75rem 1rem;
                justify-content: center;
                flex-wrap: wrap;
                gap: 0.5rem;
            }

            .demo-badge-dot {
                width: 8px;
                height: 8px;
            }

            .demo-badge-text {
                font-size: 0.8rem;
                text-align: center;
                width: 100%;
            }
        }

        /* Responsive - Mobile Small */
        @media (max-width: 480px) {
            .nav {
                padding: 0.75rem 1rem;
            }

            .logo-icon {
                width: 36px;
                height: 36px;
            }

            .logo-icon svg {
                width: 20px;
                height: 20px;
            }

            .logo-text {
                font-size: 1.1rem;
            }

            .nav-cta {
                padding: 0.5rem 1rem;
                font-size: 0.8rem;
            }

            .mobile-menu-btn span {
                width: 22px;
            }

            .hero {
                padding: 5.5rem 1rem 2rem;
            }

            .hero-badge {
                font-size: 0.75rem;
                padding: 0.4rem 0.75rem;
                gap: 0.375rem;
            }

            .hero-badge-dot {
                width: 6px;
                height: 6px;
            }

            .hero-title {
                font-size: clamp(1.5rem, 7vw, 2rem);
                margin-bottom: 1rem;
            }

            .hero-subtitle {
                font-size: 0.9rem;
                margin-bottom: 1.75rem;
            }

            .btn-primary, .btn-secondary {
                padding: 0.75rem 1.75rem;
                font-size: 0.875rem;
            }

            .hero-stats {
                gap: 1rem;
                margin-top: 1.75rem;
                padding-top: 1.25rem;
            }

            .hero-stat {
                min-width: 80px;
            }

            .hero-stat-value {
                font-size: 1.75rem;
            }

            .hero-stat-label {
                font-size: 0.7rem;
            }

            .hero-floating-card {
                padding: 0.75rem 0.875rem;
            }

            .floating-card-icon {
                width: 32px;
                height: 32px;
                margin-bottom: 0.5rem;
            }

            .floating-card-icon svg {
                width: 16px;
                height: 16px;
            }

            .floating-card-title {
                font-size: 0.8rem;
                margin-bottom: 0.125rem;
            }

            .floating-card-text {
                font-size: 0.7rem;
            }

            .section {
                padding: 3rem 1rem;
            }

            .section-header {
                margin-bottom: 2rem;
            }

            .section-label {
                font-size: 0.75rem;
                padding: 0.35rem 0.75rem;
            }

            .section-title {
                font-size: clamp(1.5rem, 6vw, 2rem);
                margin-bottom: 0.875rem;
            }

            .section-subtitle {
                font-size: 0.875rem;
            }

            .services-grid {
                gap: 1.25rem;
            }

            .service-card {
                padding: 1.75rem 1.25rem;
            }

            .service-icon {
                width: 45px;
                height: 45px;
                margin-bottom: 1rem;
            }

            .service-icon svg {
                width: 22px;
                height: 22px;
            }

            .service-title {
                font-size: 1.2rem;
                margin-bottom: 0.625rem;
            }

            .service-description {
                font-size: 0.85rem;
                margin-bottom: 1rem;
            }

            .service-price {
                font-size: 1.75rem;
                margin-bottom: 1rem;
            }

            .service-features {
                gap: 0.5rem;
            }

            .service-features li {
                font-size: 0.8rem;
            }

            .service-features svg {
                width: 16px;
                height: 16px;
            }

            .process-steps {
                gap: 1.25rem;
            }

            .process-step {
                padding: 1.75rem 1.25rem;
            }

            .process-number {
                width: 40px;
                height: 40px;
                font-size: 1.15rem;
                margin-bottom: 1rem;
            }

            .process-step h3 {
                font-size: 1.2rem;
                margin-bottom: 0.625rem;
            }

            .process-step p {
                font-size: 0.85rem;
            }

            .gallery-grid {
                gap: 0.75rem;
            }

            .gallery-overlay-title {
                font-size: 1rem;
                margin-bottom: 0.25rem;
            }

            .gallery-overlay-category {
                font-size: 0.75rem;
            }

            .testimonials-grid {
                gap: 1.25rem;
            }

            .testimonial-card {
                padding: 1.75rem 1.25rem;
            }

            .testimonial-rating {
                margin-bottom: 1rem;
            }

            .testimonial-rating svg {
                width: 16px;
                height: 16px;
            }

            .testimonial-text {
                font-size: 0.875rem;
                margin-bottom: 1.25rem;
            }

            .testimonial-author-avatar {
                width: 45px;
                height: 45px;
            }

            .testimonial-author-name {
                font-size: 0.95rem;
            }

            .testimonial-author-role {
                font-size: 0.75rem;
            }

            .stats-grid {
                gap: 1.25rem;
            }

            .stat-card {
                padding: 1.75rem 1.25rem;
            }

            .stat-icon {
                width: 45px;
                height: 45px;
                margin-bottom: 1rem;
            }

            .stat-icon svg {
                width: 22px;
                height: 22px;
            }

            .stat-number {
                font-size: 2.25rem;
                margin-bottom: 0.375rem;
            }

            .stat-label {
                font-size: 0.85rem;
            }

            .contact-grid {
                gap: 1.75rem;
            }

            .contact-info-item {
                padding: 1.25rem 1rem;
            }

            .contact-info-icon {
                width: 40px;
                height: 40px;
                margin-bottom: 1rem;
            }

            .contact-info-icon svg {
                width: 20px;
                height: 20px;
            }

            .contact-info-item h3 {
                font-size: 1.05rem;
                margin-bottom: 0.375rem;
            }

            .contact-info-item p {
                font-size: 0.85rem;
            }

            .form-row {
                gap: 1rem;
            }

            .form-label {
                font-size: 0.8rem;
                margin-bottom: 0.375rem;
            }

            .form-input, .form-textarea {
                padding: 0.75rem 0.875rem;
                font-size: 0.875rem;
            }

            .form-textarea {
                min-height: 120px;
            }

            .form-submit {
                padding: 0.75rem 1.75rem;
                font-size: 0.875rem;
                width: 100%;
            }

            .footer {
                padding: 3rem 1rem 1.5rem;
            }

            .footer-grid {
                gap: 2rem;
            }

            .footer-logo-icon {
                width: 36px;
                height: 36px;
            }

            .footer-logo-icon svg {
                width: 20px;
                height: 20px;
            }

            .footer-logo {
                font-size: 1.2rem;
            }

            .footer-description {
                font-size: 0.85rem;
                margin-top: 0.75rem;
            }

            .footer-links-title {
                font-size: 1.05rem;
                margin-bottom: 1rem;
            }

            .footer-links {
                gap: 0.625rem;
            }

            .footer-links a {
                font-size: 0.85rem;
            }

            .footer-bottom {
                padding-top: 1.75rem;
                margin-top: 2.5rem;
            }

            .footer-copyright {
                font-size: 0.8rem;
            }

            .footer-social {
                gap: 0.625rem;
            }

            .footer-social a {
                width: 34px;
                height: 34px;
            }

            .footer-social svg {
                width: 16px;
                height: 16px;
            }

            .demo-badge {
                bottom: 0.75rem;
                right: 0.75rem;
                left: 0.75rem;
                padding: 0.625rem 0.875rem;
            }

            .demo-badge-dot {
                width: 7px;
                height: 7px;
            }

            .demo-badge-text {
                font-size: 0.75rem;
            }

            /* Orbs plus petits sur mobile */
            .orb-1 {
                width: 350px;
                height: 350px;
            }

            .orb-2 {
                width: 300px;
                height: 300px;
            }

            .orb-3 {
                width: 250px;
                height: 250px;
            }
        }
    </style>
</head>
<body>
    <!-- Animated Background -->
    <div class="bg-grid"></div>
    <div class="floating-orbs">
        <div class="orb orb-1"></div>
        <div class="orb orb-2"></div>
        <div class="orb orb-3"></div>
    </div>

    <!-- Navigation -->
    <nav class="nav">
        <div class="nav-container">
            <a href="#" class="logo">
                <div class="logo-icon">
                    <svg viewBox="0 0 24 24"><path d="M19 17h2v-2h-2m0-2h2v-2h-2m-4 8h2v-2h-2m0-2h2v-2h-2m0-4h2V9h-2m4 0h2V7h-2m-4 0h2V5h-2m0 4h2V7h-2m-4 0h2V5h-2M5 17h2v-2H5m0-2h2v-2H5m4 0h2v-2H9m0-2h2V7H9m-4 2h2V7H5m4 0h2V5H9m-4 0h2V3H5m0 4h2V5H5"/></svg>
                </div>
                <span class="logo-text">Clean<span>Car</span></span>
            </a>

            <ul class="nav-links">
                <li><a href="#services">Services</a></li>
                <li><a href="#process">Process</a></li>
                <li><a href="#gallery">Galerie</a></li>
                <li><a href="#testimonials">Avis</a></li>
                <li><a href="#contact">Contact</a></li>
            </ul>

            <a href="#contact" class="nav-cta">Réserver</a>

            <button class="mobile-menu-btn" aria-label="Menu">
                <span></span>
                <span></span>
                <span></span>
            </button>
        </div>
    </nav>

    <!-- Hero Section -->
    <section class="hero">
        <div class="hero-container">
            <div class="hero-content">
                <div class="hero-badge">
                    <div class="hero-badge-dot"></div>
                    Ouvert 7j/7 • Sans rendez-vous
                </div>

                <h1 class="hero-title">
                    <span class="line">L'excellence du</span>
                    <span class="line"><span class="gradient">lavage automobile</span></span>
                    <span class="line">à votre service</span>
                </h1>

                <p class="hero-subtitle">
                    Technologies de pointe, produits premium éco-responsables et équipe passionnée. Offrez à votre véhicule le traitement qu'il mérite.
                </p>

                <div class="hero-buttons">
                    <a href="#contact" class="btn-primary">
                        Réserver maintenant
                        <svg width="20" height="20" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 8l4 4m0 0l-4 4m4-4H3"/>
                        </svg>
                    </a>
                    <a href="#services" class="btn-secondary">
                        Nos tarifs
                    </a>
                </div>

                <div class="hero-stats">
                    <div class="hero-stat">
                        <div class="hero-stat-value">5000+</div>
                        <div class="hero-stat-label">Véhicules/an</div>
                    </div>
                    <div class="hero-stat">
                        <div class="hero-stat-value">4.9/5</div>
                        <div class="hero-stat-label">Note clients</div>
                    </div>
                    <div class="hero-stat">
                        <div class="hero-stat-value">100%</div>
                        <div class="hero-stat-label">Éco-responsable</div>
                    </div>
                </div>
            </div>

            <div class="hero-visual">
                <div class="hero-car-wrapper">
                    <div class="hero-car-glow"></div>
                    <img src="{{ asset('images/demo/lavage-auto/hero.jpg') }}" alt="Voiture propre premium" class="hero-car-image">

                    <div class="hero-floating-card card-1">
                        <div class="floating-card-icon">
                            <svg viewBox="0 0 24 24" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                <path d="M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z"/>
                            </svg>
                        </div>
                        <div class="floating-card-title">Protection 2 ans</div>
                        <div class="floating-card-text">Coating céramique</div>
                    </div>

                    <div class="hero-floating-card card-2">
                        <div class="floating-card-icon">
                            <svg viewBox="0 0 24 24" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                <path d="M3.055 11H5a2 2 0 012 2v1a2 2 0 002 2 2 2 0 012 2v2.945M8 3.935V5.5A2.5 2.5 0 0010.5 8h.5a2 2 0 012 2 2 2 0 104 0 2 2 0 012-2h1.064M15 20.488V18a2 2 0 012-2h3.064"/>
                            </svg>
                        </div>
                        <div class="floating-card-title">Éco-friendly</div>
                        <div class="floating-card-text">Produits bio</div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Services Section -->
    <section id="services" class="section">
        <div class="section-container">
            <div class="section-header">
                <span class="section-label">Nos Prestations</span>
                <h2 class="section-title">Des formules adaptées à <span class="gradient">vos besoins</span></h2>
                <p class="section-subtitle">Du lavage express au detailing complet, découvrez nos services premium pour sublimer votre véhicule</p>
            </div>

            <div class="services-grid">
                <div class="service-card">
                    <div class="service-icon">
                        <svg viewBox="0 0 24 24" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                            <path d="M13 10V3L4 14h7v7l9-11h-7z"/>
                        </svg>
                    </div>
                    <h3 class="service-title">Lavage Express</h3>
                    <p class="service-description">Lavage extérieur rapide et efficace. Parfait pour un entretien régulier de votre véhicule.</p>
                    <div class="service-price">15€</div>
                    <ul class="service-features">
                        <li>
                            <svg viewBox="0 0 24 24" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M5 13l4 4L19 7"/></svg>
                            Lavage carrosserie
                        </li>
                        <li>
                            <svg viewBox="0 0 24 24" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M5 13l4 4L19 7"/></svg>
                            Rinçage haute pression
                        </li>
                        <li>
                            <svg viewBox="0 0 24 24" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M5 13l4 4L19 7"/></svg>
                            Séchage soufflé
                        </li>
                    </ul>
                </div>

                <div class="service-card featured">
                    <div class="service-icon">
                        <svg viewBox="0 0 24 24" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                            <path d="M5 3v4M3 5h4M6 17v4m-2-2h4m5-16l2.286 6.857L21 12l-5.714 2.143L13 21l-2.286-6.857L5 12l5.714-2.143L13 3z"/>
                        </svg>
                    </div>
                    <h3 class="service-title">Lavage Complet</h3>
                    <p class="service-description">Nettoyage intérieur et extérieur pour une propreté totale. Notre formule la plus demandée.</p>
                    <div class="service-price">35€</div>
                    <ul class="service-features">
                        <li>
                            <svg viewBox="0 0 24 24" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M5 13l4 4L19 7"/></svg>
                            Lavage extérieur complet
                        </li>
                        <li>
                            <svg viewBox="0 0 24 24" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M5 13l4 4L19 7"/></svg>
                            Aspirateur intérieur
                        </li>
                        <li>
                            <svg viewBox="0 0 24 24" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M5 13l4 4L19 7"/></svg>
                            Vitres et rétroviseurs
                        </li>
                    </ul>
                </div>

                <div class="service-card">
                    <div class="service-icon">
                        <svg viewBox="0 0 24 24" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                            <path d="M9 12l2 2 4-4M7.835 4.697a3.42 3.42 0 001.946-.806 3.42 3.42 0 014.438 0 3.42 3.42 0 001.946.806 3.42 3.42 0 013.138 3.138 3.42 3.42 0 00.806 1.946 3.42 3.42 0 010 4.438 3.42 3.42 0 00-.806 1.946 3.42 3.42 0 01-3.138 3.138 3.42 3.42 0 00-1.946.806 3.42 3.42 0 01-4.438 0 3.42 3.42 0 00-1.946-.806 3.42 3.42 0 01-3.138-3.138 3.42 3.42 0 00-.806-1.946 3.42 3.42 0 010-4.438 3.42 3.42 0 00.806-1.946 3.42 3.42 0 013.138-3.138z"/>
                        </svg>
                    </div>
                    <h3 class="service-title">Nettoyage Premium</h3>
                    <p class="service-description">Traitement en profondeur avec soin des plastiques et cuirs pour un intérieur comme neuf.</p>
                    <div class="service-price">75€</div>
                    <ul class="service-features">
                        <li>
                            <svg viewBox="0 0 24 24" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M5 13l4 4L19 7"/></svg>
                            Shampoing moquettes
                        </li>
                        <li>
                            <svg viewBox="0 0 24 24" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M5 13l4 4L19 7"/></svg>
                            Traitement cuirs
                        </li>
                        <li>
                            <svg viewBox="0 0 24 24" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M5 13l4 4L19 7"/></svg>
                            Désodorisation
                        </li>
                    </ul>
                </div>

                <div class="service-card">
                    <div class="service-icon">
                        <svg viewBox="0 0 24 24" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                            <path d="M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z"/>
                        </svg>
                    </div>
                    <h3 class="service-title">Detailing Céramique</h3>
                    <p class="service-description">Protection longue durée avec revêtement céramique professionnel. L'excellence du detailing.</p>
                    <div class="service-price">250€</div>
                    <ul class="service-features">
                        <li>
                            <svg viewBox="0 0 24 24" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M5 13l4 4L19 7"/></svg>
                            Polissage complet
                        </li>
                        <li>
                            <svg viewBox="0 0 24 24" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M5 13l4 4L19 7"/></svg>
                            Coating céramique
                        </li>
                        <li>
                            <svg viewBox="0 0 24 24" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M5 13l4 4L19 7"/></svg>
                            Protection 2 ans
                        </li>
                    </ul>
                </div>

                <div class="service-card">
                    <div class="service-icon">
                        <svg viewBox="0 0 24 24" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                            <path d="M9.663 17h4.673M12 3v1m6.364 1.636l-.707.707M21 12h-1M4 12H3m3.343-5.657l-.707-.707m2.828 9.9a5 5 0 117.072 0l-.548.547A3.374 3.374 0 0014 18.469V19a2 2 0 11-4 0v-.531c0-.895-.356-1.754-.988-2.386l-.548-.547z"/>
                        </svg>
                    </div>
                    <h3 class="service-title">Rénovation Phares</h3>
                    <p class="service-description">Redonnez de l'éclat à vos optiques ternis ou jaunis. Sécurité et esthétique retrouvées.</p>
                    <div class="service-price">45€</div>
                    <ul class="service-features">
                        <li>
                            <svg viewBox="0 0 24 24" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M5 13l4 4L19 7"/></svg>
                            Ponçage multi-grains
                        </li>
                        <li>
                            <svg viewBox="0 0 24 24" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M5 13l4 4L19 7"/></svg>
                            Polissage brillant
                        </li>
                        <li>
                            <svg viewBox="0 0 24 24" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M5 13l4 4L19 7"/></svg>
                            Vernis protection
                        </li>
                    </ul>
                </div>

                <div class="service-card">
                    <div class="service-icon">
                        <svg viewBox="0 0 24 24" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                            <path d="M4 4v5h.582m15.356 2A8.001 8.001 0 004.582 9m0 0H9m11 11v-5h-.581m0 0a8.003 8.003 0 01-15.357-2m15.357 2H15"/>
                        </svg>
                    </div>
                    <h3 class="service-title">Forfait Illimité</h3>
                    <p class="service-description">Lavages illimités pendant 1 mois. Passez quand vous voulez, aussi souvent que nécessaire.</p>
                    <div class="service-price">79€/mois</div>
                    <ul class="service-features">
                        <li>
                            <svg viewBox="0 0 24 24" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M5 13l4 4L19 7"/></svg>
                            Lavages illimités
                        </li>
                        <li>
                            <svg viewBox="0 0 24 24" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M5 13l4 4L19 7"/></svg>
                            Sans engagement
                        </li>
                        <li>
                            <svg viewBox="0 0 24 24" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M5 13l4 4L19 7"/></svg>
                            7j/7 sans restriction
                        </li>
                    </ul>
                </div>
            </div>
        </div>
    </section>

    <!-- Process Section -->
    <section id="process" class="section process-section">
        <div class="section-container">
            <div class="section-header">
                <span class="section-label">Notre Processus</span>
                <h2 class="section-title">Un service <span class="gradient">simplifié</span></h2>
                <p class="section-subtitle">De votre arrivée à votre départ, nous prenons soin de tout</p>
            </div>

            <div class="process-steps">
                <div class="process-step">
                    <div class="process-number">01</div>
                    <h3 class="process-title">Accueil</h3>
                    <p class="process-text">Arrivez quand vous voulez, avec ou sans rendez-vous. Notre équipe vous accueille.</p>
                </div>

                <div class="process-step">
                    <div class="process-number">02</div>
                    <h3 class="process-title">Diagnostic</h3>
                    <p class="process-text">Nous évaluons l'état de votre véhicule et vous conseillons la formule idéale.</p>
                </div>

                <div class="process-step">
                    <div class="process-number">03</div>
                    <h3 class="process-title">Traitement</h3>
                    <p class="process-text">Nos experts appliquent les soins adaptés avec des produits premium.</p>
                </div>

                <div class="process-step">
                    <div class="process-number">04</div>
                    <h3 class="process-title">Livraison</h3>
                    <p class="process-text">Récupérez votre véhicule impeccable. Satisfaction garantie ou nous recommençons.</p>
                </div>
            </div>
        </div>
    </section>

    <!-- Stats Section -->
    <section class="stats-section">
        <div class="stats-grid">
            <div class="stat-item">
                <div class="stat-value" data-count="5000">0</div>
                <div class="stat-label">Véhicules par an</div>
            </div>
            <div class="stat-item">
                <div class="stat-value" data-count="100">0</div>
                <div class="stat-label">% Éco-responsable</div>
            </div>
            <div class="stat-item">
                <div class="stat-value" data-count="8">0</div>
                <div class="stat-label">Années d'expertise</div>
            </div>
            <div class="stat-item">
                <div class="stat-value" data-count="12">0</div>
                <div class="stat-label">Experts passionnés</div>
            </div>
        </div>
    </section>

    <!-- Gallery Section -->
    <section id="gallery" class="section">
        <div class="section-container">
            <div class="section-header">
                <span class="section-label">Galerie</span>
                <h2 class="section-title">Nos <span class="gradient">réalisations</span></h2>
                <p class="section-subtitle">Découvrez le résultat de notre travail en images</p>
            </div>

            <div class="gallery-grid">
                <div class="gallery-item">
                    <img src="{{ asset('images/demo/lavage-auto/gallery/1.jpg') }}" alt="Detailing complet">
                    <div class="gallery-overlay">
                        <span class="gallery-caption">Detailing complet</span>
                    </div>
                </div>
                <div class="gallery-item">
                    <img src="{{ asset('images/demo/lavage-auto/gallery/2.jpg') }}" alt="Nettoyage intérieur">
                    <div class="gallery-overlay">
                        <span class="gallery-caption">Nettoyage intérieur</span>
                    </div>
                </div>
                <div class="gallery-item">
                    <img src="{{ asset('images/demo/lavage-auto/gallery/3.jpg') }}" alt="Polissage carrosserie">
                    <div class="gallery-overlay">
                        <span class="gallery-caption">Polissage carrosserie</span>
                    </div>
                </div>
                <div class="gallery-item">
                    <img src="{{ asset('images/demo/lavage-auto/gallery/4.jpg') }}" alt="Résultat final">
                    <div class="gallery-overlay">
                        <span class="gallery-caption">Résultat impeccable</span>
                    </div>
                </div>
                <div class="gallery-item">
                    <img src="{{ asset('images/demo/lavage-auto/gallery/5.jpg') }}" alt="Notre station">
                    <div class="gallery-overlay">
                        <span class="gallery-caption">Notre station</span>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Testimonials Section -->
    <section id="testimonials" class="section testimonials-section">
        <div class="section-container">
            <div class="section-header">
                <span class="section-label">Témoignages</span>
                <h2 class="section-title">Ce que disent <span class="gradient">nos clients</span></h2>
                <p class="section-subtitle">La satisfaction de nos clients est notre meilleure publicité</p>
            </div>

            <div class="testimonials-grid">
                <div class="testimonial-card">
                    <div class="testimonial-quote-icon">
                        <svg viewBox="0 0 24 24"><path d="M14.017 21v-7.391c0-5.704 3.731-9.57 8.983-10.609l.995 2.151c-2.432.917-3.995 3.638-3.995 5.849h4v10h-9.983zm-14.017 0v-7.391c0-5.704 3.748-9.57 9-10.609l.996 2.151c-2.433.917-3.996 3.638-3.996 5.849h3.983v10h-9.983z"/></svg>
                    </div>
                    <p class="testimonial-text">Ma voiture n'a jamais été aussi propre ! Le forfait illimité est vraiment pratique, je passe tous les samedis. Équipe sympa et très professionnelle.</p>
                    <div class="testimonial-author">
                        <img src="{{ asset('images/demo/lavage-auto/testimonials/1.jpg') }}" alt="Alexandre" class="testimonial-avatar">
                        <div>
                            <div class="testimonial-name">Alexandre Petit</div>
                            <div class="testimonial-role">Forfait Illimité</div>
                            <div class="testimonial-stars">
                                <svg viewBox="0 0 24 24"><path d="M12 2l3.09 6.26L22 9.27l-5 4.87 1.18 6.88L12 17.77l-6.18 3.25L7 14.14 2 9.27l6.91-1.01L12 2z"/></svg>
                                <svg viewBox="0 0 24 24"><path d="M12 2l3.09 6.26L22 9.27l-5 4.87 1.18 6.88L12 17.77l-6.18 3.25L7 14.14 2 9.27l6.91-1.01L12 2z"/></svg>
                                <svg viewBox="0 0 24 24"><path d="M12 2l3.09 6.26L22 9.27l-5 4.87 1.18 6.88L12 17.77l-6.18 3.25L7 14.14 2 9.27l6.91-1.01L12 2z"/></svg>
                                <svg viewBox="0 0 24 24"><path d="M12 2l3.09 6.26L22 9.27l-5 4.87 1.18 6.88L12 17.77l-6.18 3.25L7 14.14 2 9.27l6.91-1.01L12 2z"/></svg>
                                <svg viewBox="0 0 24 24"><path d="M12 2l3.09 6.26L22 9.27l-5 4.87 1.18 6.88L12 17.77l-6.18 3.25L7 14.14 2 9.27l6.91-1.01L12 2z"/></svg>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="testimonial-card">
                    <div class="testimonial-quote-icon">
                        <svg viewBox="0 0 24 24"><path d="M14.017 21v-7.391c0-5.704 3.731-9.57 8.983-10.609l.995 2.151c-2.432.917-3.995 3.638-3.995 5.849h4v10h-9.983zm-14.017 0v-7.391c0-5.704 3.748-9.57 9-10.609l.996 2.151c-2.433.917-3.996 3.638-3.996 5.849h3.983v10h-9.983z"/></svg>
                    </div>
                    <p class="testimonial-text">J'ai fait un detailing céramique et le résultat est incroyable. 6 mois après, ma voiture brille toujours autant. Je recommande vivement !</p>
                    <div class="testimonial-author">
                        <img src="{{ asset('images/demo/lavage-auto/testimonials/2.jpg') }}" alt="Céline" class="testimonial-avatar">
                        <div>
                            <div class="testimonial-name">Céline Bernard</div>
                            <div class="testimonial-role">Detailing Céramique</div>
                            <div class="testimonial-stars">
                                <svg viewBox="0 0 24 24"><path d="M12 2l3.09 6.26L22 9.27l-5 4.87 1.18 6.88L12 17.77l-6.18 3.25L7 14.14 2 9.27l6.91-1.01L12 2z"/></svg>
                                <svg viewBox="0 0 24 24"><path d="M12 2l3.09 6.26L22 9.27l-5 4.87 1.18 6.88L12 17.77l-6.18 3.25L7 14.14 2 9.27l6.91-1.01L12 2z"/></svg>
                                <svg viewBox="0 0 24 24"><path d="M12 2l3.09 6.26L22 9.27l-5 4.87 1.18 6.88L12 17.77l-6.18 3.25L7 14.14 2 9.27l6.91-1.01L12 2z"/></svg>
                                <svg viewBox="0 0 24 24"><path d="M12 2l3.09 6.26L22 9.27l-5 4.87 1.18 6.88L12 17.77l-6.18 3.25L7 14.14 2 9.27l6.91-1.01L12 2z"/></svg>
                                <svg viewBox="0 0 24 24"><path d="M12 2l3.09 6.26L22 9.27l-5 4.87 1.18 6.88L12 17.77l-6.18 3.25L7 14.14 2 9.27l6.91-1.01L12 2z"/></svg>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="testimonial-card">
                    <div class="testimonial-quote-icon">
                        <svg viewBox="0 0 24 24"><path d="M14.017 21v-7.391c0-5.704 3.731-9.57 8.983-10.609l.995 2.151c-2.432.917-3.995 3.638-3.995 5.849h4v10h-9.983zm-14.017 0v-7.391c0-5.704 3.748-9.57 9-10.609l.996 2.151c-2.433.917-3.996 3.638-3.996 5.849h3.983v10h-9.983z"/></svg>
                    </div>
                    <p class="testimonial-text">Service rapide et professionnel. Le nettoyage premium a complètement transformé l'intérieur de mon SUV. Comme neuf !</p>
                    <div class="testimonial-author">
                        <img src="{{ asset('images/demo/lavage-auto/testimonials/3.jpg') }}" alt="Nicolas" class="testimonial-avatar">
                        <div>
                            <div class="testimonial-name">Nicolas Roux</div>
                            <div class="testimonial-role">Nettoyage Premium</div>
                            <div class="testimonial-stars">
                                <svg viewBox="0 0 24 24"><path d="M12 2l3.09 6.26L22 9.27l-5 4.87 1.18 6.88L12 17.77l-6.18 3.25L7 14.14 2 9.27l6.91-1.01L12 2z"/></svg>
                                <svg viewBox="0 0 24 24"><path d="M12 2l3.09 6.26L22 9.27l-5 4.87 1.18 6.88L12 17.77l-6.18 3.25L7 14.14 2 9.27l6.91-1.01L12 2z"/></svg>
                                <svg viewBox="0 0 24 24"><path d="M12 2l3.09 6.26L22 9.27l-5 4.87 1.18 6.88L12 17.77l-6.18 3.25L7 14.14 2 9.27l6.91-1.01L12 2z"/></svg>
                                <svg viewBox="0 0 24 24"><path d="M12 2l3.09 6.26L22 9.27l-5 4.87 1.18 6.88L12 17.77l-6.18 3.25L7 14.14 2 9.27l6.91-1.01L12 2z"/></svg>
                                <svg viewBox="0 0 24 24"><path d="M12 2l3.09 6.26L22 9.27l-5 4.87 1.18 6.88L12 17.77l-6.18 3.25L7 14.14 2 9.27l6.91-1.01L12 2z"/></svg>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- CTA Section -->
    <section class="cta-section">
        <div class="cta-glow"></div>
        <div class="cta-container">
            <h2 class="cta-title">Prêt à faire briller <span class="gradient">votre véhicule</span> ?</h2>
            <p class="cta-subtitle">Réservez votre créneau en ligne ou passez directement. Nous sommes ouverts 7 jours sur 7.</p>
            <div class="cta-buttons">
                <a href="#contact" class="btn-primary">
                    Réserver maintenant
                    <svg width="20" height="20" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 8l4 4m0 0l-4 4m4-4H3"/>
                    </svg>
                </a>
                <a href="tel:+33100000000" class="btn-secondary">
                    <svg width="20" height="20" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 5a2 2 0 012-2h3.28a1 1 0 01.948.684l1.498 4.493a1 1 0 01-.502 1.21l-2.257 1.13a11.042 11.042 0 005.516 5.516l1.13-2.257a1 1 0 011.21-.502l4.493 1.498a1 1 0 01.684.949V19a2 2 0 01-2 2h-1C9.716 21 3 14.284 3 6V5z"/>
                    </svg>
                    Appeler
                </a>
            </div>
        </div>
    </section>

    <!-- Contact Section -->
    <section id="contact" class="section contact-section">
        <div class="section-container">
            <div class="section-header">
                <span class="section-label">Contact</span>
                <h2 class="section-title">Nous <span class="gradient">trouver</span></h2>
                <p class="section-subtitle">Passez nous voir ou réservez votre créneau en ligne</p>
            </div>

            <div class="contact-grid">
                <div class="contact-info">
                    <h3 class="contact-info-title">Venez nous rendre visite</h3>
                    <p class="contact-info-text">Notre centre de lavage est ouvert 7 jours sur 7. Pas besoin de rendez-vous, passez quand vous voulez !</p>

                    <div class="contact-details">
                        <div class="contact-detail">
                            <div class="contact-detail-icon">
                                <svg viewBox="0 0 24 24" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                    <path d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z"/>
                                    <path d="M15 11a3 3 0 11-6 0 3 3 0 016 0z"/>
                                </svg>
                            </div>
                            <div>
                                <div class="contact-detail-label">Adresse</div>
                                <div class="contact-detail-value">123 Avenue de la Propreté<br>75000 Paris</div>
                            </div>
                        </div>

                        <div class="contact-detail">
                            <div class="contact-detail-icon">
                                <svg viewBox="0 0 24 24" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                    <path d="M3 5a2 2 0 012-2h3.28a1 1 0 01.948.684l1.498 4.493a1 1 0 01-.502 1.21l-2.257 1.13a11.042 11.042 0 005.516 5.516l1.13-2.257a1 1 0 011.21-.502l4.493 1.498a1 1 0 01.684.949V19a2 2 0 01-2 2h-1C9.716 21 3 14.284 3 6V5z"/>
                                </svg>
                            </div>
                            <div>
                                <div class="contact-detail-label">Téléphone</div>
                                <div class="contact-detail-value">01 XX XX XX XX</div>
                            </div>
                        </div>

                        <div class="contact-detail">
                            <div class="contact-detail-icon">
                                <svg viewBox="0 0 24 24" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                    <path d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"/>
                                </svg>
                            </div>
                            <div>
                                <div class="contact-detail-label">Email</div>
                                <div class="contact-detail-value">contact@cleancarexpress.fr</div>
                            </div>
                        </div>

                        <div class="contact-detail">
                            <div class="contact-detail-icon">
                                <svg viewBox="0 0 24 24" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                    <circle cx="12" cy="12" r="10"/>
                                    <path d="M12 6v6l4 2"/>
                                </svg>
                            </div>
                            <div>
                                <div class="contact-detail-label">Horaires</div>
                                <div class="contact-detail-value">Lun - Dim: 8h - 20h</div>
                            </div>
                        </div>
                    </div>
                </div>

                <form class="contact-form" action="#" method="POST">
                    <div class="form-row">
                        <div class="form-group">
                            <label class="form-label">Prénom</label>
                            <input type="text" class="form-input" placeholder="Votre prénom" required>
                        </div>
                        <div class="form-group">
                            <label class="form-label">Nom</label>
                            <input type="text" class="form-input" placeholder="Votre nom" required>
                        </div>
                    </div>
                    <div class="form-row">
                        <div class="form-group">
                            <label class="form-label">Email</label>
                            <input type="email" class="form-input" placeholder="votre@email.com" required>
                        </div>
                        <div class="form-group">
                            <label class="form-label">Téléphone</label>
                            <input type="tel" class="form-input" placeholder="06 XX XX XX XX">
                        </div>
                    </div>
                    <div class="form-row">
                        <div class="form-group full">
                            <label class="form-label">Prestation souhaitée</label>
                            <select class="form-select">
                                <option value="">Choisir une prestation</option>
                                <option value="express">Lavage Express - 15€</option>
                                <option value="complet">Lavage Complet - 35€</option>
                                <option value="premium">Nettoyage Premium - 75€</option>
                                <option value="ceramique">Detailing Céramique - 250€</option>
                                <option value="phares">Rénovation Phares - 45€</option>
                                <option value="illimite">Forfait Illimité - 79€/mois</option>
                            </select>
                        </div>
                    </div>
                    <div class="form-row">
                        <div class="form-group full">
                            <label class="form-label">Message (optionnel)</label>
                            <textarea class="form-textarea" placeholder="Précisez vos besoins ou questions..."></textarea>
                        </div>
                    </div>
                    <button type="submit" class="form-submit">
                        Envoyer ma demande
                    </button>
                </form>
            </div>
        </div>
    </section>

    <!-- Footer -->
    <footer class="footer">
        <div class="footer-container">
            <div class="footer-grid">
                <div class="footer-brand">
                    <div class="footer-logo">
                        <div class="logo-icon">
                            <svg viewBox="0 0 24 24"><path d="M19 17h2v-2h-2m0-2h2v-2h-2m-4 8h2v-2h-2m0-2h2v-2h-2m0-4h2V9h-2m4 0h2V7h-2m-4 0h2V5h-2m0 4h2V7h-2m-4 0h2V5h-2M5 17h2v-2H5m0-2h2v-2H5m4 0h2v-2H9m0-2h2V7H9m-4 2h2V7H5m4 0h2V5H9m-4 0h2V3H5m0 4h2V5H5"/></svg>
                        </div>
                        <span class="logo-text">Clean<span>Car</span></span>
                    </div>
                    <p class="footer-description">Votre centre de lavage automobile premium. Technologies de pointe et produits éco-responsables pour un résultat impeccable.</p>
                    <div class="footer-social">
                        <a href="#" aria-label="Facebook">
                            <svg viewBox="0 0 24 24"><path d="M18.77,7.46H14.5v-1.9c0-.9.6-1.1,1-1.1h3V.5h-4.33C10.24.5,9.5,3.44,9.5,5.32v2.15h-3v4h3v12h5v-12h3.85l.42-4Z"/></svg>
                        </a>
                        <a href="#" aria-label="Instagram">
                            <svg viewBox="0 0 24 24"><path d="M12,2.16c3.2,0,3.58,0,4.85.07,3.25.15,4.77,1.69,4.92,4.92.06,1.27.07,1.65.07,4.85s0,3.58-.07,4.85c-.15,3.23-1.66,4.77-4.92,4.92-1.27.06-1.65.07-4.85.07s-3.58,0-4.85-.07c-3.26-.15-4.77-1.7-4.92-4.92-.06-1.27-.07-1.65-.07-4.85s0-3.58.07-4.85C2.38,3.92,3.9,2.38,7.15,2.23,8.42,2.18,8.8,2.16,12,2.16ZM12,0C8.74,0,8.33,0,7.05.07c-4.35.2-6.78,2.62-7,7C0,8.33,0,8.74,0,12S0,15.67.07,17c.2,4.36,2.62,6.78,7,7C8.33,24,8.74,24,12,24s3.67,0,4.95-.07c4.35-.2,6.78-2.62,7-7C24,15.67,24,15.26,24,12s0-3.67-.07-4.95c-.2-4.35-2.62-6.78-7-7C15.67,0,15.26,0,12,0Zm0,5.84A6.16,6.16,0,1,0,18.16,12,6.16,6.16,0,0,0,12,5.84ZM12,16a4,4,0,1,1,4-4A4,4,0,0,1,12,16ZM18.41,4.15a1.44,1.44,0,1,0,1.44,1.44A1.44,1.44,0,0,0,18.41,4.15Z"/></svg>
                        </a>
                        <a href="#" aria-label="TikTok">
                            <svg viewBox="0 0 24 24"><path d="M19.59 6.69a4.83 4.83 0 01-3.77-4.25V2h-3.45v13.67a2.89 2.89 0 01-5.2 1.74 2.89 2.89 0 012.31-4.64 2.93 2.93 0 01.88.13V9.4a6.84 6.84 0 00-1-.05A6.33 6.33 0 005 20.1a6.34 6.34 0 0010.86-4.43v-7a8.16 8.16 0 004.77 1.52v-3.4a4.85 4.85 0 01-1-.1z"/></svg>
                        </a>
                    </div>
                </div>

                <div>
                    <h4 class="footer-title">Services</h4>
                    <ul class="footer-links">
                        <li><a href="#services">Lavage Express</a></li>
                        <li><a href="#services">Lavage Complet</a></li>
                        <li><a href="#services">Nettoyage Premium</a></li>
                        <li><a href="#services">Detailing Céramique</a></li>
                        <li><a href="#services">Rénovation Phares</a></li>
                    </ul>
                </div>

                <div>
                    <h4 class="footer-title">Informations</h4>
                    <ul class="footer-links">
                        <li><a href="#process">Notre processus</a></li>
                        <li><a href="#gallery">Galerie</a></li>
                        <li><a href="#testimonials">Avis clients</a></li>
                        <li><a href="#">FAQ</a></li>
                    </ul>
                </div>

                <div>
                    <h4 class="footer-title">Contact</h4>
                    <ul class="footer-links">
                        <li>123 Avenue de la Propreté</li>
                        <li>75000 Paris</li>
                        <li>01 XX XX XX XX</li>
                        <li>contact@cleancarexpress.fr</li>
                    </ul>
                </div>
            </div>

            <div class="footer-bottom">
                <p class="footer-copyright">&copy; 2024 CleanCar Express. Tous droits réservés.</p>
                <p class="footer-copyright">Site vitrine de démonstration</p>
            </div>
        </div>
    </footer>

    <!-- Demo Badge -->
    <a href="{{ url('/') }}" class="demo-badge">
        <div class="demo-badge-dot"></div>
        <span class="demo-badge-text">Site démo par <strong>Soufiane Simmou</strong></span>
    </a>

    <script>
        // Navigation scroll effect
        const nav = document.querySelector('.nav');
        window.addEventListener('scroll', () => {
            if (window.scrollY > 50) {
                nav.classList.add('scrolled');
            } else {
                nav.classList.remove('scrolled');
            }
        });

        // GSAP Animations
        document.addEventListener('DOMContentLoaded', function() {
            gsap.registerPlugin(ScrollTrigger);

            // Hero animations
            const heroTl = gsap.timeline();
            heroTl
                .from('.hero-badge', { y: 30, opacity: 0, duration: 0.8 })
                .from('.hero-title .line', { y: 60, opacity: 0, stagger: 0.2, duration: 1, ease: 'power3.out' }, '-=0.4')
                .from('.hero-subtitle', { y: 40, opacity: 0, duration: 0.8 }, '-=0.6')
                .from('.hero-buttons', { y: 30, opacity: 0, duration: 0.6 }, '-=0.4')
                .from('.hero-stats', { y: 30, opacity: 0, duration: 0.6 }, '-=0.3')
                .from('.hero-visual', { x: 100, opacity: 0, duration: 1, ease: 'power3.out' }, '-=1')
                .from('.hero-floating-card', { scale: 0, opacity: 0, stagger: 0.2, duration: 0.6, ease: 'back.out(2)' }, '-=0.5');

            // Service cards
            gsap.from('.service-card', {
                scrollTrigger: {
                    trigger: '.services-grid',
                    start: 'top 80%',
                    once: true
                },
                y: 80,
                opacity: 0,
                stagger: 0.1,
                duration: 0.8,
                ease: 'power3.out'
            });

            // Process steps
            gsap.from('.process-step', {
                scrollTrigger: {
                    trigger: '.process-steps',
                    start: 'top 80%',
                    once: true
                },
                y: 60,
                opacity: 0,
                stagger: 0.15,
                duration: 0.8,
                ease: 'power3.out'
            });

            // Stats counter animation
            const statValues = document.querySelectorAll('.stat-value');
            statValues.forEach(stat => {
                const target = parseInt(stat.getAttribute('data-count'));

                ScrollTrigger.create({
                    trigger: stat,
                    start: 'top 85%',
                    onEnter: () => {
                        gsap.to(stat, {
                            duration: 2,
                            innerHTML: target,
                            snap: { innerHTML: 1 },
                            ease: 'power2.out'
                        });
                    },
                    once: true
                });
            });

            // Gallery items
            gsap.from('.gallery-item', {
                scrollTrigger: {
                    trigger: '.gallery-grid',
                    start: 'top 80%',
                    once: true
                },
                scale: 0.8,
                opacity: 0,
                stagger: { each: 0.1, from: 'random' },
                duration: 0.8,
                ease: 'power3.out'
            });

            // Testimonials
            gsap.from('.testimonial-card', {
                scrollTrigger: {
                    trigger: '.testimonials-grid',
                    start: 'top 80%',
                    once: true
                },
                y: 60,
                opacity: 0,
                stagger: 0.15,
                duration: 0.8,
                ease: 'power3.out'
            });

            // CTA section
            gsap.from('.cta-container', {
                scrollTrigger: {
                    trigger: '.cta-section',
                    start: 'top 80%',
                    once: true
                },
                y: 60,
                opacity: 0,
                duration: 1,
                ease: 'power3.out'
            });

            // Contact section
            gsap.from('.contact-info', {
                scrollTrigger: {
                    trigger: '.contact-grid',
                    start: 'top 80%',
                    once: true
                },
                x: -60,
                opacity: 0,
                duration: 1,
                ease: 'power3.out'
            });

            gsap.from('.contact-form', {
                scrollTrigger: {
                    trigger: '.contact-grid',
                    start: 'top 80%',
                    once: true
                },
                x: 60,
                opacity: 0,
                duration: 1,
                ease: 'power3.out'
            });

            // Service cards hover tilt effect
            document.querySelectorAll('.service-card').forEach(card => {
                card.addEventListener('mousemove', (e) => {
                    const rect = card.getBoundingClientRect();
                    const x = e.clientX - rect.left - rect.width / 2;
                    const y = e.clientY - rect.top - rect.height / 2;

                    gsap.to(card, {
                        rotateX: -y / 15,
                        rotateY: x / 15,
                        transformPerspective: 1000,
                        duration: 0.3,
                        ease: 'power2.out'
                    });
                });

                card.addEventListener('mouseleave', () => {
                    gsap.to(card, {
                        rotateX: 0,
                        rotateY: 0,
                        duration: 0.5,
                        ease: 'power2.out'
                    });
                });
            });

            // Parallax effect on orbs
            document.addEventListener('mousemove', (e) => {
                const x = (e.clientX - window.innerWidth / 2) / 50;
                const y = (e.clientY - window.innerHeight / 2) / 50;

                gsap.to('.orb-1', { x: x * 2, y: y * 2, duration: 1 });
                gsap.to('.orb-2', { x: -x * 1.5, y: -y * 1.5, duration: 1 });
                gsap.to('.orb-3', { x: x, y: y, duration: 1 });
            });
        });
    </script>
</body>
</html>
