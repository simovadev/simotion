<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>McDonald's - I'm Lovin' It</title>
    <meta name="description" content="McDonald's France - Découvrez nos burgers légendaires, nos offres exclusives et nos restaurants près de chez vous.">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Bebas+Neue&family=Poppins:wght@400;500;600;700;800;900&display=swap" rel="stylesheet">
    <script src="https://cdnjs.cloudflare.com/ajax/libs/gsap/3.12.2/gsap.min.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/gsap/3.12.2/ScrollTrigger.min.js"></script>
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        :root {
            --mcdo-red: #DA291C;
            --mcdo-yellow: #FFC72C;
            --mcdo-gold: #FFD700;
            --mcdo-dark: #27251F;
            --mcdo-cream: #FFF9E6;
            --mcdo-orange: #FF6B35;
        }

        html {
            scroll-behavior: smooth;
        }

        body {
            font-family: 'Poppins', sans-serif;
            background: var(--mcdo-dark);
            color: white;
            overflow-x: hidden;
        }

        /* PRELOADER SPECTACULAIRE */
        .preloader {
            position: fixed;
            inset: 0;
            background: var(--mcdo-red);
            z-index: 10000;
            display: flex;
            flex-direction: column;
            align-items: center;
            justify-content: center;
            overflow: hidden;
        }

        .preloader-arches {
            position: relative;
            width: 200px;
            height: 200px;
        }

        .arch {
            position: absolute;
            width: 60px;
            height: 120px;
            border: 15px solid var(--mcdo-yellow);
            border-bottom: none;
            border-radius: 60px 60px 0 0;
            opacity: 0;
            transform: translateY(100px);
        }

        .arch-left {
            left: 20px;
            transform-origin: bottom left;
        }

        .arch-right {
            right: 20px;
            transform-origin: bottom right;
        }

        .preloader-text {
            font-family: 'Bebas Neue', sans-serif;
            font-size: 2rem;
            letter-spacing: 8px;
            color: var(--mcdo-yellow);
            margin-top: 2rem;
            opacity: 0;
        }

        .preloader-burger {
            position: absolute;
            font-size: 5rem;
            opacity: 0;
            transform: scale(0) rotate(-180deg);
        }

        /* FLOATING BURGERS BACKGROUND */
        .floating-elements {
            position: fixed;
            inset: 0;
            pointer-events: none;
            z-index: 1;
            overflow: hidden;
        }

        .floating-item {
            position: absolute;
            opacity: 0;
            filter: drop-shadow(0 20px 40px rgba(0,0,0,0.4));
        }

        .floating-item img {
            width: 100%;
            height: 100%;
            object-fit: contain;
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
            background: linear-gradient(to bottom, rgba(39, 37, 31, 0.9), transparent);
        }

        .logo {
            display: flex;
            align-items: center;
            gap: 0.5rem;
            text-decoration: none;
            opacity: 0;
            transform: translateY(-30px);
        }

        .logo-arches {
            width: 50px;
            height: 40px;
            position: relative;
        }

        .logo-arches::before,
        .logo-arches::after {
            content: '';
            position: absolute;
            width: 18px;
            height: 35px;
            border: 5px solid var(--mcdo-yellow);
            border-bottom: none;
            border-radius: 20px 20px 0 0;
            bottom: 0;
        }

        .logo-arches::before {
            left: 3px;
        }

        .logo-arches::after {
            right: 3px;
        }

        .logo-text {
            font-family: 'Bebas Neue', sans-serif;
            font-size: 1.8rem;
            color: var(--mcdo-yellow);
            letter-spacing: 2px;
        }

        .nav-links {
            display: flex;
            gap: 3rem;
        }

        .nav-link {
            font-size: 0.85rem;
            font-weight: 600;
            color: white;
            text-decoration: none;
            text-transform: uppercase;
            letter-spacing: 1px;
            opacity: 0;
            transform: translateY(-20px);
            position: relative;
            padding: 0.5rem 0;
        }

        .nav-link::after {
            content: '';
            position: absolute;
            bottom: 0;
            left: 0;
            width: 0;
            height: 3px;
            background: var(--mcdo-yellow);
            border-radius: 2px;
            transition: width 0.4s cubic-bezier(0.23, 1, 0.32, 1);
        }

        .nav-link:hover::after {
            width: 100%;
        }

        .nav-cta {
            background: var(--mcdo-yellow);
            color: var(--mcdo-dark);
            padding: 0.75rem 1.5rem;
            border-radius: 50px;
            font-weight: 700;
            text-decoration: none;
            text-transform: uppercase;
            font-size: 0.8rem;
            letter-spacing: 1px;
            opacity: 0;
            transform: translateY(-20px) scale(0.8);
            transition: all 0.3s cubic-bezier(0.23, 1, 0.32, 1);
        }

        .nav-cta:hover {
            background: white;
            transform: scale(1.05);
            box-shadow: 0 10px 30px rgba(255, 199, 44, 0.4);
        }

        /* HERO SECTION */
        .hero {
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            position: relative;
            overflow: hidden;
            background: radial-gradient(ellipse at center, var(--mcdo-red) 0%, var(--mcdo-dark) 70%);
        }

        .hero-bg-circle {
            position: absolute;
            width: 150vmax;
            height: 150vmax;
            border-radius: 50%;
            background: var(--mcdo-red);
            opacity: 0;
            transform: scale(0);
        }

        .hero-glow {
            position: absolute;
            width: 800px;
            height: 800px;
            background: radial-gradient(circle, rgba(255, 199, 44, 0.3) 0%, transparent 70%);
            border-radius: 50%;
            opacity: 0;
            animation: pulse-glow 4s ease-in-out infinite;
        }

        @keyframes pulse-glow {
            0%, 100% { transform: scale(1); opacity: 0.5; }
            50% { transform: scale(1.2); opacity: 0.8; }
        }

        .hero-content {
            text-align: center;
            z-index: 10;
            position: relative;
        }

        .hero-badge {
            display: inline-flex;
            align-items: center;
            gap: 0.5rem;
            background: rgba(255, 199, 44, 0.2);
            border: 1px solid var(--mcdo-yellow);
            padding: 0.5rem 1.5rem;
            border-radius: 50px;
            font-size: 0.8rem;
            font-weight: 600;
            color: var(--mcdo-yellow);
            text-transform: uppercase;
            letter-spacing: 2px;
            margin-bottom: 2rem;
            opacity: 0;
            transform: translateY(30px);
        }

        .hero-badge::before {
            content: '';
            width: 8px;
            height: 8px;
            background: var(--mcdo-yellow);
            border-radius: 50%;
            animation: pulse 2s infinite;
        }

        @keyframes pulse {
            0%, 100% { opacity: 1; transform: scale(1); }
            50% { opacity: 0.5; transform: scale(1.5); }
        }

        .hero-title {
            font-family: 'Bebas Neue', sans-serif;
            font-size: clamp(5rem, 18vw, 14rem);
            line-height: 0.85;
            color: white;
            text-transform: uppercase;
            margin-bottom: 1rem;
            position: relative;
        }

        .hero-title .line {
            display: block;
            overflow: hidden;
        }

        .hero-title .line span {
            display: inline-block;
            transform: translateY(100%);
        }

        .hero-title .highlight {
            color: var(--mcdo-yellow);
            text-shadow: 0 0 60px rgba(255, 199, 44, 0.6);
        }

        .hero-subtitle {
            font-size: 1.3rem;
            font-weight: 500;
            color: rgba(255, 255, 255, 0.8);
            margin-bottom: 3rem;
            opacity: 0;
            transform: translateY(30px);
        }

        .hero-buttons {
            display: flex;
            gap: 1.5rem;
            justify-content: center;
            opacity: 0;
            transform: translateY(30px);
        }

        .btn-primary {
            background: var(--mcdo-yellow);
            color: var(--mcdo-dark);
            padding: 1.25rem 3rem;
            border-radius: 50px;
            font-weight: 700;
            text-decoration: none;
            text-transform: uppercase;
            font-size: 0.9rem;
            letter-spacing: 1px;
            display: inline-flex;
            align-items: center;
            gap: 0.75rem;
            transition: all 0.4s cubic-bezier(0.23, 1, 0.32, 1);
            position: relative;
            overflow: hidden;
        }

        .btn-primary::before {
            content: '';
            position: absolute;
            inset: 0;
            background: var(--mcdo-red);
            transform: translateX(-100%);
            transition: transform 0.4s cubic-bezier(0.23, 1, 0.32, 1);
        }

        .btn-primary:hover::before {
            transform: translateX(0);
        }

        .btn-primary span,
        .btn-primary svg {
            position: relative;
            z-index: 1;
        }

        .btn-primary:hover {
            color: white;
            box-shadow: 0 20px 40px rgba(218, 41, 28, 0.4);
            transform: translateY(-3px);
        }

        .btn-secondary {
            background: transparent;
            color: white;
            padding: 1.25rem 3rem;
            border: 2px solid white;
            border-radius: 50px;
            font-weight: 600;
            text-decoration: none;
            text-transform: uppercase;
            font-size: 0.9rem;
            letter-spacing: 1px;
            transition: all 0.4s cubic-bezier(0.23, 1, 0.32, 1);
        }

        .btn-secondary:hover {
            background: white;
            color: var(--mcdo-dark);
            transform: translateY(-3px);
        }

        /* HERO BURGER 3D */
        .hero-burger-container {
            position: absolute;
            width: 100%;
            height: 100%;
            pointer-events: none;
        }

        .hero-burger {
            position: absolute;
            right: 5%;
            top: 50%;
            transform: translateY(-50%);
            width: 500px;
            height: 500px;
            opacity: 0;
        }

        .hero-burger img {
            width: 100%;
            height: 100%;
            object-fit: contain;
            filter: drop-shadow(0 30px 60px rgba(0,0,0,0.5));
            animation: float-burger 6s ease-in-out infinite;
        }

        @keyframes float-burger {
            0%, 100% { transform: translateY(0) rotate(-5deg); }
            50% { transform: translateY(-30px) rotate(5deg); }
        }

        .hero-burger-left {
            left: 5%;
            right: auto;
            width: 350px;
            height: 350px;
            top: 60%;
        }

        .hero-burger-left img {
            animation: float-burger-alt 7s ease-in-out infinite;
        }

        @keyframes float-burger-alt {
            0%, 100% { transform: translateY(0) rotate(5deg); }
            50% { transform: translateY(-20px) rotate(-5deg); }
        }

        /* SCROLL INDICATOR */
        .scroll-indicator {
            position: absolute;
            bottom: 3rem;
            left: 50%;
            transform: translateX(-50%);
            display: flex;
            flex-direction: column;
            align-items: center;
            gap: 1rem;
            opacity: 0;
        }

        .scroll-text {
            font-size: 0.7rem;
            font-weight: 600;
            letter-spacing: 3px;
            text-transform: uppercase;
            color: rgba(255, 255, 255, 0.6);
        }

        .scroll-line {
            width: 1px;
            height: 60px;
            background: linear-gradient(to bottom, var(--mcdo-yellow), transparent);
            animation: scroll-pulse 2s ease-in-out infinite;
        }

        @keyframes scroll-pulse {
            0%, 100% { transform: scaleY(1); opacity: 1; }
            50% { transform: scaleY(0.5); opacity: 0.5; }
        }

        /* MARQUEE */
        .marquee {
            background: var(--mcdo-yellow);
            padding: 1rem 0;
            overflow: hidden;
            transform: rotate(-1deg) scale(1.02);
            margin-top: -2rem;
            position: relative;
            z-index: 20;
        }

        .marquee-track {
            display: flex;
            animation: marquee 25s linear infinite;
        }

        .marquee-content {
            display: flex;
            gap: 4rem;
            padding-right: 4rem;
            white-space: nowrap;
        }

        .marquee-item {
            font-family: 'Bebas Neue', sans-serif;
            font-size: 1.5rem;
            color: var(--mcdo-dark);
            text-transform: uppercase;
            letter-spacing: 3px;
            display: flex;
            align-items: center;
            gap: 1.5rem;
        }

        .marquee-item::before {
            content: '🍔';
            font-size: 1.2rem;
        }

        @keyframes marquee {
            0% { transform: translateX(0); }
            100% { transform: translateX(-50%); }
        }

        /* PRODUCTS SECTION */
        .products {
            padding: 10rem 4rem;
            background: var(--mcdo-dark);
            position: relative;
            overflow: hidden;
        }

        .products-bg-text {
            position: absolute;
            top: 50%;
            left: 50%;
            transform: translate(-50%, -50%);
            font-family: 'Bebas Neue', sans-serif;
            font-size: 25vw;
            color: rgba(255, 199, 44, 0.03);
            white-space: nowrap;
            pointer-events: none;
        }

        .section-header {
            text-align: center;
            margin-bottom: 5rem;
            position: relative;
            z-index: 10;
        }

        .section-tag {
            display: inline-flex;
            align-items: center;
            gap: 0.5rem;
            background: rgba(218, 41, 28, 0.2);
            border: 1px solid var(--mcdo-red);
            padding: 0.5rem 1.5rem;
            border-radius: 50px;
            font-size: 0.75rem;
            font-weight: 600;
            color: var(--mcdo-red);
            text-transform: uppercase;
            letter-spacing: 2px;
            margin-bottom: 1.5rem;
            opacity: 0;
            transform: translateY(20px);
        }

        .section-title {
            font-family: 'Bebas Neue', sans-serif;
            font-size: clamp(3rem, 8vw, 6rem);
            color: white;
            text-transform: uppercase;
            line-height: 1;
            overflow: hidden;
        }

        .section-title .word {
            display: inline-block;
            transform: translateY(100%);
            opacity: 0;
        }

        .section-title .highlight {
            color: var(--mcdo-yellow);
        }

        .products-grid {
            display: grid;
            grid-template-columns: repeat(3, 1fr);
            gap: 2rem;
            max-width: 1400px;
            margin: 0 auto;
            position: relative;
            z-index: 10;
        }

        .product-card {
            background: linear-gradient(145deg, rgba(255,255,255,0.05), rgba(255,255,255,0.02));
            border-radius: 30px;
            padding: 3rem 2rem;
            text-align: center;
            position: relative;
            overflow: hidden;
            opacity: 0;
            transform: translateY(80px) scale(0.9);
            transition: all 0.5s cubic-bezier(0.23, 1, 0.32, 1);
            border: 1px solid rgba(255, 255, 255, 0.05);
        }

        .product-card::before {
            content: '';
            position: absolute;
            inset: 0;
            background: linear-gradient(145deg, var(--mcdo-red), transparent);
            opacity: 0;
            transition: opacity 0.5s;
        }

        .product-card:hover::before {
            opacity: 0.1;
        }

        .product-card:hover {
            transform: translateY(-10px) scale(1.02);
            box-shadow: 0 30px 60px rgba(218, 41, 28, 0.2);
            border-color: var(--mcdo-red);
        }

        .product-badge {
            position: absolute;
            top: 1.5rem;
            right: 1.5rem;
            background: var(--mcdo-red);
            color: white;
            padding: 0.5rem 1rem;
            border-radius: 20px;
            font-size: 0.7rem;
            font-weight: 700;
            text-transform: uppercase;
            letter-spacing: 1px;
        }

        .product-image {
            width: 200px;
            height: 200px;
            margin: 0 auto 2rem;
            position: relative;
            transition: transform 0.5s cubic-bezier(0.23, 1, 0.32, 1);
        }

        .product-card:hover .product-image {
            transform: scale(1.1) rotate(5deg);
        }

        .product-image img {
            width: 100%;
            height: 100%;
            object-fit: contain;
            filter: drop-shadow(0 20px 30px rgba(0,0,0,0.3));
        }

        .product-glow {
            position: absolute;
            inset: -20%;
            background: radial-gradient(circle, rgba(255, 199, 44, 0.2) 0%, transparent 70%);
            opacity: 0;
            transition: opacity 0.5s;
        }

        .product-card:hover .product-glow {
            opacity: 1;
        }

        .product-name {
            font-family: 'Bebas Neue', sans-serif;
            font-size: 2rem;
            color: white;
            margin-bottom: 0.5rem;
            letter-spacing: 2px;
        }

        .product-desc {
            font-size: 0.9rem;
            color: rgba(255, 255, 255, 0.6);
            margin-bottom: 1.5rem;
            line-height: 1.6;
        }

        .product-price {
            font-family: 'Bebas Neue', sans-serif;
            font-size: 2.5rem;
            color: var(--mcdo-yellow);
            margin-bottom: 1.5rem;
        }

        .product-price span {
            font-size: 1rem;
            color: rgba(255, 255, 255, 0.5);
        }

        .product-btn {
            background: var(--mcdo-yellow);
            color: var(--mcdo-dark);
            padding: 1rem 2rem;
            border-radius: 50px;
            font-weight: 700;
            text-decoration: none;
            text-transform: uppercase;
            font-size: 0.8rem;
            letter-spacing: 1px;
            display: inline-flex;
            align-items: center;
            gap: 0.5rem;
            transition: all 0.3s;
            border: none;
            cursor: pointer;
        }

        .product-btn:hover {
            background: white;
            transform: scale(1.05);
        }

        /* PROMO BANNER */
        .promo-banner {
            background: var(--mcdo-red);
            padding: 8rem 4rem;
            position: relative;
            overflow: hidden;
        }

        .promo-bg-pattern {
            position: absolute;
            inset: 0;
            background-image: url("data:image/svg+xml,%3Csvg width='60' height='60' viewBox='0 0 60 60' xmlns='http://www.w3.org/2000/svg'%3E%3Cg fill='none' fill-rule='evenodd'%3E%3Cg fill='%23ffffff' fill-opacity='0.05'%3E%3Cpath d='M36 34v-4h-2v4h-4v2h4v4h2v-4h4v-2h-4zm0-30V0h-2v4h-4v2h4v4h2V6h4V4h-4zM6 34v-4H4v4H0v2h4v4h2v-4h4v-2H6zM6 4V0H4v4H0v2h4v4h2V6h4V4H6z'/%3E%3C/g%3E%3C/g%3E%3C/svg%3E");
        }

        .promo-content {
            max-width: 1200px;
            margin: 0 auto;
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 4rem;
            align-items: center;
            position: relative;
            z-index: 10;
        }

        .promo-text {
            opacity: 0;
            transform: translateX(-50px);
        }

        .promo-label {
            display: inline-flex;
            align-items: center;
            gap: 0.5rem;
            background: rgba(255, 199, 44, 0.2);
            padding: 0.5rem 1.5rem;
            border-radius: 50px;
            font-size: 0.8rem;
            font-weight: 700;
            color: var(--mcdo-yellow);
            text-transform: uppercase;
            letter-spacing: 2px;
            margin-bottom: 1.5rem;
        }

        .promo-title {
            font-family: 'Bebas Neue', sans-serif;
            font-size: clamp(3rem, 6vw, 5rem);
            color: white;
            line-height: 1;
            margin-bottom: 1.5rem;
        }

        .promo-title .yellow {
            color: var(--mcdo-yellow);
        }

        .promo-desc {
            font-size: 1.1rem;
            color: rgba(255, 255, 255, 0.9);
            line-height: 1.8;
            margin-bottom: 2rem;
        }

        .promo-image {
            position: relative;
            opacity: 0;
            transform: translateX(50px) scale(0.8);
        }

        .promo-image img {
            width: 100%;
            max-width: 500px;
            filter: drop-shadow(0 30px 60px rgba(0,0,0,0.4));
            animation: promo-float 5s ease-in-out infinite;
        }

        @keyframes promo-float {
            0%, 100% { transform: translateY(0) rotate(-3deg); }
            50% { transform: translateY(-20px) rotate(3deg); }
        }

        .promo-discount {
            position: absolute;
            top: 0;
            right: 0;
            width: 120px;
            height: 120px;
            background: var(--mcdo-yellow);
            border-radius: 50%;
            display: flex;
            flex-direction: column;
            align-items: center;
            justify-content: center;
            transform: rotate(15deg);
            box-shadow: 0 10px 30px rgba(0,0,0,0.3);
        }

        .promo-discount-value {
            font-family: 'Bebas Neue', sans-serif;
            font-size: 3rem;
            color: var(--mcdo-dark);
            line-height: 1;
        }

        .promo-discount-text {
            font-size: 0.7rem;
            font-weight: 700;
            color: var(--mcdo-dark);
            text-transform: uppercase;
        }

        /* EXPERIENCE SECTION */
        .experience {
            padding: 10rem 4rem;
            background: linear-gradient(180deg, var(--mcdo-dark) 0%, #1a1815 100%);
            position: relative;
        }

        .experience-grid {
            display: grid;
            grid-template-columns: repeat(4, 1fr);
            gap: 2rem;
            max-width: 1400px;
            margin: 0 auto;
        }

        .experience-card {
            text-align: center;
            padding: 3rem 2rem;
            background: linear-gradient(145deg, rgba(255,255,255,0.03), transparent);
            border-radius: 30px;
            border: 1px solid rgba(255, 255, 255, 0.05);
            opacity: 0;
            transform: translateY(50px);
            transition: all 0.5s cubic-bezier(0.23, 1, 0.32, 1);
        }

        .experience-card:hover {
            transform: translateY(-10px);
            border-color: var(--mcdo-yellow);
            box-shadow: 0 20px 40px rgba(255, 199, 44, 0.1);
        }

        .experience-icon {
            width: 80px;
            height: 80px;
            margin: 0 auto 1.5rem;
            background: linear-gradient(145deg, var(--mcdo-yellow), var(--mcdo-gold));
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 2.5rem;
            box-shadow: 0 10px 30px rgba(255, 199, 44, 0.3);
            transition: transform 0.5s;
        }

        .experience-card:hover .experience-icon {
            transform: scale(1.1) rotate(10deg);
        }

        .experience-title {
            font-family: 'Bebas Neue', sans-serif;
            font-size: 1.5rem;
            color: white;
            margin-bottom: 0.75rem;
            letter-spacing: 2px;
        }

        .experience-desc {
            font-size: 0.9rem;
            color: rgba(255, 255, 255, 0.6);
            line-height: 1.6;
        }

        /* APP SECTION */
        .app-section {
            padding: 10rem 4rem;
            background: var(--mcdo-yellow);
            position: relative;
            overflow: hidden;
        }

        .app-bg-circle {
            position: absolute;
            width: 800px;
            height: 800px;
            background: rgba(255, 255, 255, 0.1);
            border-radius: 50%;
            top: -200px;
            right: -200px;
        }

        .app-content {
            max-width: 1200px;
            margin: 0 auto;
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 4rem;
            align-items: center;
            position: relative;
            z-index: 10;
        }

        .app-text {
            opacity: 0;
            transform: translateX(-50px);
        }

        .app-label {
            display: inline-flex;
            align-items: center;
            gap: 0.5rem;
            background: var(--mcdo-red);
            padding: 0.5rem 1.5rem;
            border-radius: 50px;
            font-size: 0.8rem;
            font-weight: 700;
            color: white;
            text-transform: uppercase;
            letter-spacing: 2px;
            margin-bottom: 1.5rem;
        }

        .app-title {
            font-family: 'Bebas Neue', sans-serif;
            font-size: clamp(3rem, 6vw, 5rem);
            color: var(--mcdo-dark);
            line-height: 1;
            margin-bottom: 1.5rem;
        }

        .app-desc {
            font-size: 1.1rem;
            color: rgba(39, 37, 31, 0.8);
            line-height: 1.8;
            margin-bottom: 2rem;
        }

        .app-features {
            display: flex;
            flex-direction: column;
            gap: 1rem;
            margin-bottom: 2rem;
        }

        .app-feature {
            display: flex;
            align-items: center;
            gap: 1rem;
            font-weight: 600;
            color: var(--mcdo-dark);
        }

        .app-feature-icon {
            width: 30px;
            height: 30px;
            background: var(--mcdo-red);
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            color: white;
            font-size: 0.9rem;
        }

        .app-buttons {
            display: flex;
            gap: 1rem;
        }

        .app-store-btn {
            background: var(--mcdo-dark);
            color: white;
            padding: 1rem 1.5rem;
            border-radius: 15px;
            display: flex;
            align-items: center;
            gap: 0.75rem;
            text-decoration: none;
            transition: all 0.3s;
        }

        .app-store-btn:hover {
            transform: translateY(-3px);
            box-shadow: 0 10px 30px rgba(0,0,0,0.2);
        }

        .app-store-btn svg {
            width: 30px;
            height: 30px;
        }

        .app-store-text {
            display: flex;
            flex-direction: column;
        }

        .app-store-small {
            font-size: 0.65rem;
            opacity: 0.7;
        }

        .app-store-big {
            font-size: 1rem;
            font-weight: 700;
        }

        .app-phone {
            position: relative;
            opacity: 0;
            transform: translateY(50px);
        }

        .app-phone img {
            width: 100%;
            max-width: 400px;
            margin: 0 auto;
            display: block;
            filter: drop-shadow(0 30px 60px rgba(0,0,0,0.3));
        }

        /* LOCATIONS */
        .locations {
            padding: 10rem 4rem;
            background: var(--mcdo-dark);
            text-align: center;
        }

        .locations-stats {
            display: flex;
            justify-content: center;
            gap: 6rem;
            margin-top: 4rem;
        }

        .stat-item {
            opacity: 0;
            transform: translateY(30px);
        }

        .stat-value {
            font-family: 'Bebas Neue', sans-serif;
            font-size: clamp(4rem, 10vw, 8rem);
            color: var(--mcdo-yellow);
            line-height: 1;
            display: block;
        }

        .stat-label {
            font-size: 1rem;
            color: rgba(255, 255, 255, 0.6);
            text-transform: uppercase;
            letter-spacing: 2px;
        }

        /* FOOTER */
        .footer {
            background: #1a1815;
            padding: 5rem 4rem 2rem;
        }

        .footer-content {
            max-width: 1400px;
            margin: 0 auto;
            display: grid;
            grid-template-columns: 2fr repeat(3, 1fr);
            gap: 4rem;
            margin-bottom: 4rem;
        }

        .footer-brand {
            display: flex;
            flex-direction: column;
            gap: 1.5rem;
        }

        .footer-logo {
            display: flex;
            align-items: center;
            gap: 0.75rem;
        }

        .footer-logo-arches {
            width: 60px;
            height: 50px;
            position: relative;
        }

        .footer-logo-arches::before,
        .footer-logo-arches::after {
            content: '';
            position: absolute;
            width: 22px;
            height: 42px;
            border: 6px solid var(--mcdo-yellow);
            border-bottom: none;
            border-radius: 25px 25px 0 0;
            bottom: 0;
        }

        .footer-logo-arches::before {
            left: 3px;
        }

        .footer-logo-arches::after {
            right: 3px;
        }

        .footer-logo-text {
            font-family: 'Bebas Neue', sans-serif;
            font-size: 2rem;
            color: var(--mcdo-yellow);
            letter-spacing: 2px;
        }

        .footer-desc {
            color: rgba(255, 255, 255, 0.5);
            line-height: 1.8;
            max-width: 300px;
        }

        .footer-social {
            display: flex;
            gap: 1rem;
        }

        .footer-social-link {
            width: 45px;
            height: 45px;
            background: rgba(255, 255, 255, 0.05);
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            color: white;
            text-decoration: none;
            font-size: 1.2rem;
            transition: all 0.3s;
        }

        .footer-social-link:hover {
            background: var(--mcdo-yellow);
            color: var(--mcdo-dark);
            transform: translateY(-3px);
        }

        .footer-column h4 {
            font-family: 'Bebas Neue', sans-serif;
            font-size: 1.3rem;
            color: white;
            margin-bottom: 1.5rem;
            letter-spacing: 2px;
        }

        .footer-column ul {
            list-style: none;
            display: flex;
            flex-direction: column;
            gap: 0.75rem;
        }

        .footer-column a {
            color: rgba(255, 255, 255, 0.5);
            text-decoration: none;
            font-size: 0.9rem;
            transition: color 0.3s;
        }

        .footer-column a:hover {
            color: var(--mcdo-yellow);
        }

        .footer-bottom {
            border-top: 1px solid rgba(255, 255, 255, 0.1);
            padding-top: 2rem;
            display: flex;
            justify-content: space-between;
            align-items: center;
            max-width: 1400px;
            margin: 0 auto;
        }

        .footer-copyright {
            color: rgba(255, 255, 255, 0.4);
            font-size: 0.85rem;
        }

        .footer-legal {
            display: flex;
            gap: 2rem;
        }

        .footer-legal a {
            color: rgba(255, 255, 255, 0.4);
            text-decoration: none;
            font-size: 0.85rem;
            transition: color 0.3s;
        }

        .footer-legal a:hover {
            color: var(--mcdo-yellow);
        }

        /* DEMO BADGE */
        .demo-badge {
            position: fixed;
            bottom: 2rem;
            right: 2rem;
            background: var(--mcdo-red);
            color: white;
            padding: 0.75rem 1.5rem;
            font-size: 0.7rem;
            font-weight: 700;
            text-transform: uppercase;
            letter-spacing: 1px;
            text-decoration: none;
            z-index: 1000;
            display: flex;
            align-items: center;
            gap: 0.75rem;
            border-radius: 50px;
            transform: translateY(100px);
            box-shadow: 0 10px 30px rgba(218, 41, 28, 0.4);
        }

        .demo-badge::before {
            content: '';
            width: 8px;
            height: 8px;
            background: var(--mcdo-yellow);
            border-radius: 50%;
            animation: pulse 2s infinite;
        }

        /* RESPONSIVE */
        @media (max-width: 1200px) {
            .products-grid {
                grid-template-columns: repeat(2, 1fr);
            }

            .experience-grid {
                grid-template-columns: repeat(2, 1fr);
            }
        }

        @media (max-width: 1024px) {
            .header {
                padding: 1rem 2rem;
            }

            .nav-links {
                display: none;
            }

            .hero-burger,
            .hero-burger-left {
                display: none;
            }

            .promo-content,
            .app-content {
                grid-template-columns: 1fr;
                text-align: center;
            }

            .promo-image,
            .app-phone {
                order: -1;
            }

            .footer-content {
                grid-template-columns: 1fr 1fr;
            }
        }

        @media (max-width: 768px) {
            .hero-title {
                font-size: clamp(3rem, 15vw, 6rem);
            }

            .products,
            .experience,
            .app-section,
            .locations,
            .promo-banner {
                padding: 5rem 2rem;
            }

            .products-grid {
                grid-template-columns: 1fr;
            }

            .experience-grid {
                grid-template-columns: 1fr;
            }

            .locations-stats {
                flex-direction: column;
                gap: 3rem;
            }

            .footer-content {
                grid-template-columns: 1fr;
            }

            .footer-bottom {
                flex-direction: column;
                gap: 1rem;
                text-align: center;
            }

            .demo-badge {
                bottom: 1rem;
                right: 1rem;
                left: 1rem;
                justify-content: center;
            }
        }

        @media (max-width: 480px) {
            .hero-buttons {
                flex-direction: column;
                width: 100%;
                padding: 0 2rem;
            }

            .btn-primary,
            .btn-secondary {
                width: 100%;
                justify-content: center;
            }

            .app-buttons {
                flex-direction: column;
            }
        }
    </style>
</head>
<body>
    <!-- PRELOADER -->
    <div class="preloader">
        <div class="preloader-arches">
            <div class="arch arch-left"></div>
            <div class="arch arch-right"></div>
        </div>
        <div class="preloader-text">McDonald's</div>
        <div class="preloader-burger">🍔</div>
    </div>

    <!-- FLOATING ELEMENTS -->
    <div class="floating-elements">
        <div class="floating-item" style="width: 150px; top: 10%; left: 5%;">
            <img src="https://www.freepnglogos.com/uploads/burger-png/burger-png-burger-king-png-3.png" alt="Burger">
        </div>
        <div class="floating-item" style="width: 100px; top: 30%; right: 8%;">
            <img src="https://www.freepnglogos.com/uploads/fries-png/fries-png-image-pngpix-4.png" alt="Frites">
        </div>
        <div class="floating-item" style="width: 120px; bottom: 20%; left: 10%;">
            <img src="https://www.freepnglogos.com/uploads/burger-png/burger-png-png-images-yellow-images-12.png" alt="Burger">
        </div>
        <div class="floating-item" style="width: 80px; bottom: 30%; right: 5%;">
            <img src="https://www.freepnglogos.com/uploads/cola-png/cola-coca-png-transparent-coca-png-images-pluspng-19.png" alt="Cola">
        </div>
    </div>

    <!-- HEADER -->
    <header class="header">
        <a href="#" class="logo">
            <div class="logo-arches"></div>
            <span class="logo-text">McDonald's</span>
        </a>
        <nav class="nav-links">
            <a href="#products" class="nav-link">Nos Burgers</a>
            <a href="#experience" class="nav-link">L'Experience</a>
            <a href="#app" class="nav-link">Application</a>
            <a href="#locations" class="nav-link">Restaurants</a>
        </nav>
        <a href="#" class="nav-cta">Commander</a>
    </header>

    <!-- HERO -->
    <section class="hero">
        <div class="hero-bg-circle"></div>
        <div class="hero-glow"></div>

        <div class="hero-burger-container">
            <div class="hero-burger">
                <img src="https://www.freepnglogos.com/uploads/burger-png/burger-png-png-images-yellow-images-12.png" alt="Big Mac">
            </div>
            <div class="hero-burger hero-burger-left">
                <img src="https://www.freepnglogos.com/uploads/burger-png/burger-png-burger-king-png-3.png" alt="McChicken">
            </div>
        </div>

        <div class="hero-content">
            <div class="hero-badge">Nouveau Menu 2024</div>
            <h1 class="hero-title">
                <span class="line"><span>I'm Lovin'</span></span>
                <span class="line"><span class="highlight">It</span></span>
            </h1>
            <p class="hero-subtitle">Decouvrez nos burgers legendaires et nos offres exclusives</p>
            <div class="hero-buttons">
                <a href="#products" class="btn-primary">
                    <span>Commander</span>
                    <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                        <path d="M5 12h14M12 5l7 7-7 7"/>
                    </svg>
                </a>
                <a href="#experience" class="btn-secondary">Decouvrir</a>
            </div>
        </div>

        <div class="scroll-indicator">
            <span class="scroll-text">Scroll</span>
            <div class="scroll-line"></div>
        </div>
    </section>

    <!-- MARQUEE -->
    <div class="marquee">
        <div class="marquee-track">
            <div class="marquee-content">
                <span class="marquee-item">Big Mac</span>
                <span class="marquee-item">McChicken</span>
                <span class="marquee-item">Royal Deluxe</span>
                <span class="marquee-item">Happy Meal</span>
                <span class="marquee-item">McFlurry</span>
                <span class="marquee-item">Sundae</span>
            </div>
            <div class="marquee-content">
                <span class="marquee-item">Big Mac</span>
                <span class="marquee-item">McChicken</span>
                <span class="marquee-item">Royal Deluxe</span>
                <span class="marquee-item">Happy Meal</span>
                <span class="marquee-item">McFlurry</span>
                <span class="marquee-item">Sundae</span>
            </div>
        </div>
    </div>

    <!-- PRODUCTS -->
    <section id="products" class="products">
        <div class="products-bg-text">BURGERS</div>

        <div class="section-header">
            <div class="section-tag">Nos Best-Sellers</div>
            <h2 class="section-title">
                <span class="word">Nos</span>
                <span class="word highlight">Burgers</span>
                <span class="word">Legendaires</span>
            </h2>
        </div>

        <div class="products-grid">
            <div class="product-card">
                <span class="product-badge">Best Seller</span>
                <div class="product-image">
                    <div class="product-glow"></div>
                    <img src="https://www.freepnglogos.com/uploads/burger-png/burger-png-png-images-yellow-images-12.png" alt="Big Mac">
                </div>
                <h3 class="product-name">Big Mac</h3>
                <p class="product-desc">Le burger iconique avec sa sauce speciale, salade, oignons et cornichons</p>
                <div class="product-price">5.90 <span>EUR</span></div>
                <button class="product-btn">
                    Ajouter
                    <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                        <path d="M12 5v14M5 12h14"/>
                    </svg>
                </button>
            </div>

            <div class="product-card">
                <span class="product-badge">Nouveau</span>
                <div class="product-image">
                    <div class="product-glow"></div>
                    <img src="https://www.freepnglogos.com/uploads/burger-png/burger-png-burger-king-png-3.png" alt="Royal Deluxe">
                </div>
                <h3 class="product-name">Royal Deluxe</h3>
                <p class="product-desc">Steak 100% pur boeuf, fromage fondu, salade, tomate et oignons</p>
                <div class="product-price">6.50 <span>EUR</span></div>
                <button class="product-btn">
                    Ajouter
                    <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                        <path d="M12 5v14M5 12h14"/>
                    </svg>
                </button>
            </div>

            <div class="product-card">
                <div class="product-image">
                    <div class="product-glow"></div>
                    <img src="https://www.freepnglogos.com/uploads/burger-png/burger-transparent-png-pictures-icons-and-png-13.png" alt="McChicken">
                </div>
                <h3 class="product-name">McChicken</h3>
                <p class="product-desc">Filet de poulet pane croustillant avec salade et sauce mayonnaise</p>
                <div class="product-price">4.90 <span>EUR</span></div>
                <button class="product-btn">
                    Ajouter
                    <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                        <path d="M12 5v14M5 12h14"/>
                    </svg>
                </button>
            </div>
        </div>
    </section>

    <!-- PROMO BANNER -->
    <section class="promo-banner">
        <div class="promo-bg-pattern"></div>
        <div class="promo-content">
            <div class="promo-text">
                <span class="promo-label">Offre Limitee</span>
                <h2 class="promo-title">Le Menu <span class="yellow">Best Of</span> a petit prix</h2>
                <p class="promo-desc">Votre burger prefere + grandes frites + boisson pour seulement 8.90 EUR. Une offre irresistible disponible dans tous nos restaurants.</p>
                <a href="#" class="btn-primary">
                    <span>En profiter</span>
                    <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                        <path d="M5 12h14M12 5l7 7-7 7"/>
                    </svg>
                </a>
            </div>
            <div class="promo-image">
                <img src="https://www.freepnglogos.com/uploads/burger-png/burger-png-png-images-yellow-images-12.png" alt="Menu Best Of">
                <div class="promo-discount">
                    <span class="promo-discount-value">-30%</span>
                    <span class="promo-discount-text">de reduction</span>
                </div>
            </div>
        </div>
    </section>

    <!-- EXPERIENCE -->
    <section id="experience" class="experience">
        <div class="section-header">
            <div class="section-tag">L'Experience McDonald's</div>
            <h2 class="section-title">
                <span class="word">Pourquoi</span>
                <span class="word">Choisir</span>
                <span class="word highlight">McDonald's</span>
            </h2>
        </div>

        <div class="experience-grid">
            <div class="experience-card">
                <div class="experience-icon">⚡</div>
                <h3 class="experience-title">Rapide</h3>
                <p class="experience-desc">Commandez et recevez votre repas en quelques minutes grace a notre service optimise</p>
            </div>
            <div class="experience-card">
                <div class="experience-icon">🌿</div>
                <h3 class="experience-title">Qualite</h3>
                <p class="experience-desc">100% boeuf francais et ingredients selectionnes aupres de nos partenaires locaux</p>
            </div>
            <div class="experience-card">
                <div class="experience-icon">📱</div>
                <h3 class="experience-title">Digital</h3>
                <p class="experience-desc">Commandez depuis l'app, les bornes ou au drive pour une experience fluide</p>
            </div>
            <div class="experience-card">
                <div class="experience-icon">🎁</div>
                <h3 class="experience-title">Fidelite</h3>
                <p class="experience-desc">Cumulez des points et debloquez des recompenses exclusives avec MyMcDo</p>
            </div>
        </div>
    </section>

    <!-- APP SECTION -->
    <section id="app" class="app-section">
        <div class="app-bg-circle"></div>
        <div class="app-content">
            <div class="app-text">
                <span class="app-label">Application Mobile</span>
                <h2 class="app-title">Telechargez l'app McDonald's</h2>
                <p class="app-desc">Commandez en avance, payez depuis votre telephone et profitez d'offres exclusives reservees aux membres.</p>
                <div class="app-features">
                    <div class="app-feature">
                        <span class="app-feature-icon">✓</span>
                        <span>Offres personnalisees chaque semaine</span>
                    </div>
                    <div class="app-feature">
                        <span class="app-feature-icon">✓</span>
                        <span>Programme de fidelite MyMcDo</span>
                    </div>
                    <div class="app-feature">
                        <span class="app-feature-icon">✓</span>
                        <span>Commande a l'avance & paiement mobile</span>
                    </div>
                </div>
                <div class="app-buttons">
                    <a href="#" class="app-store-btn">
                        <svg viewBox="0 0 24 24" fill="currentColor">
                            <path d="M17.05 20.28c-.98.95-2.05.8-3.08.35-1.09-.46-2.09-.48-3.24 0-1.44.62-2.2.44-3.06-.35C2.79 15.25 3.51 7.59 9.05 7.31c1.35.07 2.29.74 3.08.8 1.18-.24 2.31-.93 3.57-.84 1.51.12 2.65.72 3.4 1.8-3.12 1.87-2.38 5.98.48 7.13-.57 1.5-1.31 2.99-2.54 4.09l.01-.01zM12.03 7.25c-.15-2.23 1.66-4.07 3.74-4.25.29 2.58-2.34 4.5-3.74 4.25z"/>
                        </svg>
                        <span class="app-store-text">
                            <span class="app-store-small">Telecharger sur</span>
                            <span class="app-store-big">App Store</span>
                        </span>
                    </a>
                    <a href="#" class="app-store-btn">
                        <svg viewBox="0 0 24 24" fill="currentColor">
                            <path d="M3.609 1.814L13.792 12 3.61 22.186a.996.996 0 01-.61-.92V2.734a1 1 0 01.609-.92zm10.89 10.893l2.302 2.302-10.937 6.333 8.635-8.635zm3.199-3.198l2.807 1.626a1 1 0 010 1.73l-2.808 1.626L15.206 12l2.492-2.491zM5.864 2.658L16.8 8.99l-2.302 2.302-8.634-8.634z"/>
                        </svg>
                        <span class="app-store-text">
                            <span class="app-store-small">Disponible sur</span>
                            <span class="app-store-big">Google Play</span>
                        </span>
                    </a>
                </div>
            </div>
            <div class="app-phone">
                <img src="https://www.freepnglogos.com/uploads/iphone-png/iphone-mockup-png-transparent-image-pngpix-22.png" alt="McDonald's App">
            </div>
        </div>
    </section>

    <!-- LOCATIONS -->
    <section id="locations" class="locations">
        <div class="section-header">
            <div class="section-tag">Notre Presence</div>
            <h2 class="section-title">
                <span class="word">McDonald's</span>
                <span class="word">en</span>
                <span class="word highlight">France</span>
            </h2>
        </div>

        <div class="locations-stats">
            <div class="stat-item">
                <span class="stat-value" data-value="1500">0</span>
                <span class="stat-label">Restaurants</span>
            </div>
            <div class="stat-item">
                <span class="stat-value" data-value="75000">0</span>
                <span class="stat-label">Employes</span>
            </div>
            <div class="stat-item">
                <span class="stat-value" data-value="2">0</span>
                <span class="stat-label">Millions de clients/jour</span>
            </div>
        </div>
    </section>

    <!-- FOOTER -->
    <footer class="footer">
        <div class="footer-content">
            <div class="footer-brand">
                <div class="footer-logo">
                    <div class="footer-logo-arches"></div>
                    <span class="footer-logo-text">McDonald's</span>
                </div>
                <p class="footer-desc">Depuis 1955, McDonald's accompagne vos moments de bonheur avec des produits de qualite.</p>
                <div class="footer-social">
                    <a href="#" class="footer-social-link">📘</a>
                    <a href="#" class="footer-social-link">📸</a>
                    <a href="#" class="footer-social-link">🐦</a>
                    <a href="#" class="footer-social-link">▶️</a>
                </div>
            </div>
            <div class="footer-column">
                <h4>Produits</h4>
                <ul>
                    <li><a href="#">Burgers</a></li>
                    <li><a href="#">Salades</a></li>
                    <li><a href="#">Happy Meal</a></li>
                    <li><a href="#">Desserts</a></li>
                    <li><a href="#">Boissons</a></li>
                </ul>
            </div>
            <div class="footer-column">
                <h4>Services</h4>
                <ul>
                    <li><a href="#">McDrive</a></li>
                    <li><a href="#">McDelivery</a></li>
                    <li><a href="#">Click & Collect</a></li>
                    <li><a href="#">Bornes</a></li>
                </ul>
            </div>
            <div class="footer-column">
                <h4>A Propos</h4>
                <ul>
                    <li><a href="#">Notre Histoire</a></li>
                    <li><a href="#">Nos Engagements</a></li>
                    <li><a href="#">Recrutement</a></li>
                    <li><a href="#">Presse</a></li>
                </ul>
            </div>
        </div>
        <div class="footer-bottom">
            <span class="footer-copyright">© 2024 McDonald's France. Tous droits reserves.</span>
            <div class="footer-legal">
                <a href="#">Mentions legales</a>
                <a href="#">Politique de confidentialite</a>
                <a href="#">Cookies</a>
            </div>
        </div>
    </footer>

    <!-- DEMO BADGE -->
    <a href="{{ url('/') }}" class="demo-badge">
        Site demo — Soufiane Simmou
    </a>

    <script>
        gsap.registerPlugin(ScrollTrigger);

        // PRELOADER ANIMATION
        const preloaderTl = gsap.timeline({
            onComplete: initPage
        });

        preloaderTl
            .to('.arch-left', {
                opacity: 1,
                y: 0,
                duration: 0.8,
                ease: 'back.out(1.7)'
            })
            .to('.arch-right', {
                opacity: 1,
                y: 0,
                duration: 0.8,
                ease: 'back.out(1.7)'
            }, '-=0.6')
            .to('.preloader-text', {
                opacity: 1,
                duration: 0.6
            }, '-=0.3')
            .to('.preloader-burger', {
                opacity: 1,
                scale: 1,
                rotation: 0,
                duration: 0.8,
                ease: 'back.out(2)'
            }, '-=0.4')
            .to('.preloader-burger', {
                y: -20,
                duration: 0.4,
                ease: 'power2.out'
            })
            .to('.preloader-burger', {
                y: 0,
                duration: 0.3,
                ease: 'bounce.out'
            })
            .to('.preloader', {
                yPercent: -100,
                duration: 1,
                ease: 'power4.inOut',
                delay: 0.5
            });

        function initPage() {
            // FLOATING ELEMENTS ANIMATION
            gsap.utils.toArray('.floating-item').forEach((item, i) => {
                gsap.to(item, {
                    opacity: 0.6,
                    duration: 1,
                    delay: i * 0.2
                });

                // Continuous floating animation
                gsap.to(item, {
                    y: 'random(-30, 30)',
                    x: 'random(-20, 20)',
                    rotation: 'random(-10, 10)',
                    duration: 'random(4, 7)',
                    ease: 'sine.inOut',
                    repeat: -1,
                    yoyo: true
                });
            });

            // HEADER ANIMATIONS
            gsap.to('.logo', {
                opacity: 1,
                y: 0,
                duration: 1,
                ease: 'power3.out',
                delay: 0.2
            });

            gsap.to('.nav-link', {
                opacity: 1,
                y: 0,
                duration: 0.8,
                stagger: 0.1,
                ease: 'power3.out',
                delay: 0.4
            });

            gsap.to('.nav-cta', {
                opacity: 1,
                y: 0,
                scale: 1,
                duration: 0.8,
                ease: 'back.out(1.7)',
                delay: 0.8
            });

            // HERO ANIMATIONS
            const heroTl = gsap.timeline({ delay: 0.3 });

            heroTl
                .to('.hero-bg-circle', {
                    opacity: 0.5,
                    scale: 1,
                    duration: 1.5,
                    ease: 'power3.out'
                })
                .to('.hero-glow', {
                    opacity: 0.5,
                    duration: 1
                }, '-=1')
                .to('.hero-badge', {
                    opacity: 1,
                    y: 0,
                    duration: 0.8,
                    ease: 'power3.out'
                }, '-=0.5')
                .to('.hero-title .line span', {
                    y: 0,
                    duration: 1.2,
                    stagger: 0.15,
                    ease: 'power4.out'
                }, '-=0.5')
                .to('.hero-subtitle', {
                    opacity: 1,
                    y: 0,
                    duration: 0.8,
                    ease: 'power3.out'
                }, '-=0.6')
                .to('.hero-buttons', {
                    opacity: 1,
                    y: 0,
                    duration: 0.8,
                    ease: 'power3.out'
                }, '-=0.5')
                .to('.hero-burger', {
                    opacity: 1,
                    duration: 1,
                    ease: 'power3.out'
                }, '-=0.8')
                .to('.scroll-indicator', {
                    opacity: 1,
                    duration: 0.6
                }, '-=0.3');

            // DEMO BADGE
            gsap.to('.demo-badge', {
                y: 0,
                duration: 0.8,
                delay: 2,
                ease: 'back.out(1.7)'
            });

            // PRODUCTS SECTION
            ScrollTrigger.create({
                trigger: '.products',
                start: 'top 80%',
                onEnter: () => {
                    gsap.to('.products .section-tag', {
                        opacity: 1,
                        y: 0,
                        duration: 0.6
                    });

                    gsap.to('.products .section-title .word', {
                        y: 0,
                        opacity: 1,
                        duration: 0.8,
                        stagger: 0.08,
                        ease: 'power4.out',
                        delay: 0.2
                    });
                }
            });

            gsap.utils.toArray('.product-card').forEach((card, i) => {
                gsap.to(card, {
                    opacity: 1,
                    y: 0,
                    scale: 1,
                    duration: 0.8,
                    delay: i * 0.15,
                    ease: 'power3.out',
                    scrollTrigger: {
                        trigger: '.products-grid',
                        start: 'top 75%'
                    }
                });
            });

            // PROMO SECTION
            ScrollTrigger.create({
                trigger: '.promo-banner',
                start: 'top 70%',
                onEnter: () => {
                    gsap.to('.promo-text', {
                        opacity: 1,
                        x: 0,
                        duration: 1,
                        ease: 'power3.out'
                    });

                    gsap.to('.promo-image', {
                        opacity: 1,
                        x: 0,
                        scale: 1,
                        duration: 1,
                        delay: 0.3,
                        ease: 'back.out(1.5)'
                    });
                }
            });

            // EXPERIENCE SECTION
            ScrollTrigger.create({
                trigger: '.experience',
                start: 'top 80%',
                onEnter: () => {
                    gsap.to('.experience .section-tag', {
                        opacity: 1,
                        y: 0,
                        duration: 0.6
                    });

                    gsap.to('.experience .section-title .word', {
                        y: 0,
                        opacity: 1,
                        duration: 0.8,
                        stagger: 0.08,
                        ease: 'power4.out',
                        delay: 0.2
                    });
                }
            });

            gsap.utils.toArray('.experience-card').forEach((card, i) => {
                gsap.to(card, {
                    opacity: 1,
                    y: 0,
                    duration: 0.8,
                    delay: i * 0.1,
                    ease: 'power3.out',
                    scrollTrigger: {
                        trigger: '.experience-grid',
                        start: 'top 75%'
                    }
                });
            });

            // APP SECTION
            ScrollTrigger.create({
                trigger: '.app-section',
                start: 'top 70%',
                onEnter: () => {
                    gsap.to('.app-text', {
                        opacity: 1,
                        x: 0,
                        duration: 1,
                        ease: 'power3.out'
                    });

                    gsap.to('.app-phone', {
                        opacity: 1,
                        y: 0,
                        duration: 1,
                        delay: 0.3,
                        ease: 'power3.out'
                    });
                }
            });

            // LOCATIONS SECTION - COUNTER ANIMATION
            ScrollTrigger.create({
                trigger: '.locations',
                start: 'top 80%',
                onEnter: () => {
                    gsap.to('.locations .section-tag', {
                        opacity: 1,
                        y: 0,
                        duration: 0.6
                    });

                    gsap.to('.locations .section-title .word', {
                        y: 0,
                        opacity: 1,
                        duration: 0.8,
                        stagger: 0.08,
                        ease: 'power4.out',
                        delay: 0.2
                    });

                    // Animate stats
                    gsap.utils.toArray('.stat-item').forEach((stat, i) => {
                        gsap.to(stat, {
                            opacity: 1,
                            y: 0,
                            duration: 0.8,
                            delay: 0.5 + (i * 0.15),
                            ease: 'power3.out'
                        });

                        // Counter animation
                        const valueEl = stat.querySelector('.stat-value');
                        const targetValue = parseInt(valueEl.dataset.value);

                        gsap.to({ val: 0 }, {
                            val: targetValue,
                            duration: 2,
                            delay: 0.7 + (i * 0.15),
                            ease: 'power2.out',
                            onUpdate: function() {
                                if (targetValue >= 1000) {
                                    valueEl.textContent = Math.floor(this.targets()[0].val).toLocaleString();
                                } else {
                                    valueEl.textContent = Math.floor(this.targets()[0].val);
                                }
                            }
                        });
                    });
                }
            });

            // PARALLAX EFFECTS
            gsap.to('.products-bg-text', {
                xPercent: -10,
                ease: 'none',
                scrollTrigger: {
                    trigger: '.products',
                    start: 'top bottom',
                    end: 'bottom top',
                    scrub: 1
                }
            });

            gsap.to('.hero-burger', {
                y: -100,
                ease: 'none',
                scrollTrigger: {
                    trigger: '.hero',
                    start: 'top top',
                    end: 'bottom top',
                    scrub: 1
                }
            });

            gsap.to('.hero-burger-left', {
                y: -50,
                ease: 'none',
                scrollTrigger: {
                    trigger: '.hero',
                    start: 'top top',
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
                        scrollTo: { y: target, offsetY: 80 },
                        duration: 1.2,
                        ease: 'power3.inOut'
                    });
                }
            });
        });
    </script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/gsap/3.12.2/ScrollToPlugin.min.js"></script>
</body>
</html>
