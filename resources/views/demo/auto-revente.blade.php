<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>AutoPrestige 77 | Véhicules de Luxe d'Occasion</title>
    <meta name="description" content="Spécialiste des véhicules premium d'occasion. BMW, Mercedes, Audi, Porsche - Garantie 24 mois.">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link href="https://fonts.googleapis.com/css2?family=Playfair+Display:wght@400;500;600;700&family=Inter:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <script src="https://cdnjs.cloudflare.com/ajax/libs/gsap/3.12.2/gsap.min.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/gsap/3.12.2/ScrollTrigger.min.js"></script>
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        :root {
            --gold: #c9a227;
            --gold-light: #e8d48b;
            --black: #0a0a0a;
            --black-light: #141414;
            --white: #ffffff;
            --gray: #888888;
        }

        body {
            font-family: 'Inter', sans-serif;
            background: var(--black);
            color: var(--white);
            overflow-x: hidden;
        }

        /* Custom Cursor */
        .cursor {
            width: 20px;
            height: 20px;
            border: 2px solid var(--gold);
            border-radius: 50%;
            position: fixed;
            pointer-events: none;
            z-index: 9999;
            transition: transform 0.1s ease;
            mix-blend-mode: difference;
        }

        .cursor-follower {
            width: 8px;
            height: 8px;
            background: var(--gold);
            border-radius: 50%;
            position: fixed;
            pointer-events: none;
            z-index: 9999;
        }

        /* Preloader */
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

        .preloader-logo {
            font-family: 'Playfair Display', serif;
            font-size: 3rem;
            font-weight: 700;
            color: var(--gold);
            letter-spacing: 10px;
        }

        .preloader-bar {
            width: 200px;
            height: 2px;
            background: rgba(255,255,255,0.1);
            margin-top: 30px;
            position: relative;
            overflow: hidden;
        }

        .preloader-progress {
            height: 100%;
            background: var(--gold);
            width: 0%;
        }

        /* Navigation */
        nav {
            position: fixed;
            top: 0;
            left: 0;
            right: 0;
            z-index: 1000;
            padding: 25px 60px;
            display: flex;
            justify-content: space-between;
            align-items: center;
            transition: all 0.4s ease;
        }

        nav.scrolled {
            background: rgba(10,10,10,0.95);
            backdrop-filter: blur(20px);
            padding: 15px 60px;
        }

        .logo {
            font-family: 'Playfair Display', serif;
            font-size: 1.8rem;
            font-weight: 700;
            color: var(--gold);
            letter-spacing: 3px;
            text-decoration: none;
        }

        .nav-links {
            display: flex;
            gap: 40px;
            list-style: none;
        }

        .nav-links a {
            color: var(--white);
            text-decoration: none;
            font-size: 0.9rem;
            font-weight: 500;
            letter-spacing: 1px;
            text-transform: uppercase;
            position: relative;
            padding: 5px 0;
        }

        .nav-links a::after {
            content: '';
            position: absolute;
            bottom: 0;
            left: 0;
            width: 0;
            height: 1px;
            background: var(--gold);
            transition: width 0.3s ease;
        }

        .nav-links a:hover::after {
            width: 100%;
        }

        .nav-cta {
            background: transparent;
            border: 1px solid var(--gold);
            color: var(--gold);
            padding: 12px 30px;
            font-size: 0.85rem;
            font-weight: 600;
            letter-spacing: 2px;
            text-transform: uppercase;
            cursor: pointer;
            transition: all 0.4s ease;
        }

        .nav-cta:hover {
            background: var(--gold);
            color: var(--black);
        }

        /* Hero Section */
        .hero {
            height: 100vh;
            position: relative;
            display: flex;
            align-items: center;
            overflow: hidden;
        }

        .hero-bg {
            position: absolute;
            inset: 0;
            z-index: 0;
        }

        .hero-bg img {
            width: 100%;
            height: 100%;
            object-fit: cover;
            filter: brightness(0.4);
        }

        .hero-overlay {
            position: absolute;
            inset: 0;
            background: linear-gradient(90deg, rgba(0,0,0,0.9) 0%, rgba(0,0,0,0.3) 60%, transparent 100%);
        }

        .hero-content {
            position: relative;
            z-index: 10;
            padding: 0 60px;
            max-width: 800px;
        }

        .hero-badge {
            display: inline-flex;
            align-items: center;
            gap: 10px;
            background: rgba(201,162,39,0.1);
            border: 1px solid rgba(201,162,39,0.3);
            padding: 10px 20px;
            margin-bottom: 30px;
            font-size: 0.8rem;
            letter-spacing: 3px;
            text-transform: uppercase;
            color: var(--gold);
        }

        .hero-badge::before {
            content: '';
            width: 8px;
            height: 8px;
            background: var(--gold);
            border-radius: 50%;
            animation: pulse 2s infinite;
        }

        @keyframes pulse {
            0%, 100% { opacity: 1; transform: scale(1); }
            50% { opacity: 0.5; transform: scale(1.5); }
        }

        .hero h1 {
            font-family: 'Playfair Display', serif;
            font-size: clamp(3rem, 7vw, 5.5rem);
            font-weight: 400;
            line-height: 1.1;
            margin-bottom: 30px;
        }

        .hero h1 .gold {
            color: var(--gold);
            font-style: italic;
        }

        .hero p {
            font-size: 1.1rem;
            color: var(--gray);
            line-height: 1.8;
            margin-bottom: 40px;
            max-width: 500px;
        }

        .hero-buttons {
            display: flex;
            gap: 20px;
        }

        .btn-gold {
            background: var(--gold);
            color: var(--black);
            padding: 18px 45px;
            font-size: 0.85rem;
            font-weight: 600;
            letter-spacing: 2px;
            text-transform: uppercase;
            text-decoration: none;
            display: inline-flex;
            align-items: center;
            gap: 15px;
            transition: all 0.4s ease;
            position: relative;
            overflow: hidden;
        }

        .btn-gold::before {
            content: '';
            position: absolute;
            top: 0;
            left: -100%;
            width: 100%;
            height: 100%;
            background: linear-gradient(90deg, transparent, rgba(255,255,255,0.3), transparent);
            transition: left 0.5s ease;
        }

        .btn-gold:hover::before {
            left: 100%;
        }

        .btn-gold:hover {
            transform: translateY(-3px);
            box-shadow: 0 20px 40px rgba(201,162,39,0.3);
        }

        .btn-outline {
            background: transparent;
            border: 1px solid rgba(255,255,255,0.3);
            color: var(--white);
            padding: 18px 45px;
            font-size: 0.85rem;
            font-weight: 500;
            letter-spacing: 2px;
            text-transform: uppercase;
            text-decoration: none;
            transition: all 0.4s ease;
        }

        .btn-outline:hover {
            border-color: var(--gold);
            color: var(--gold);
        }

        .hero-scroll {
            position: absolute;
            bottom: 40px;
            left: 60px;
            display: flex;
            align-items: center;
            gap: 15px;
            color: var(--gray);
            font-size: 0.8rem;
            letter-spacing: 2px;
            text-transform: uppercase;
        }

        .scroll-line {
            width: 60px;
            height: 1px;
            background: var(--gray);
            position: relative;
            overflow: hidden;
        }

        .scroll-line::after {
            content: '';
            position: absolute;
            left: 0;
            top: 0;
            width: 30px;
            height: 100%;
            background: var(--gold);
            animation: scrollAnim 2s infinite;
        }

        @keyframes scrollAnim {
            0% { left: -30px; }
            100% { left: 100%; }
        }

        /* Floating Stats on Hero */
        .hero-stats {
            position: absolute;
            right: 60px;
            bottom: 150px;
            display: flex;
            flex-direction: column;
            gap: 30px;
            z-index: 10;
        }

        .hero-stat {
            text-align: right;
            padding: 20px;
            border-right: 2px solid var(--gold);
        }

        .hero-stat-value {
            font-family: 'Playfair Display', serif;
            font-size: 3rem;
            color: var(--gold);
            line-height: 1;
        }

        .hero-stat-label {
            font-size: 0.8rem;
            color: var(--gray);
            letter-spacing: 2px;
            text-transform: uppercase;
            margin-top: 5px;
        }

        /* Marquee Section */
        .marquee-section {
            background: var(--gold);
            padding: 20px 0;
            overflow: hidden;
        }

        .marquee {
            display: flex;
            animation: marquee 30s linear infinite;
        }

        .marquee span {
            font-family: 'Playfair Display', serif;
            font-size: 1.5rem;
            color: var(--black);
            white-space: nowrap;
            padding: 0 50px;
            font-weight: 500;
        }

        .marquee span::after {
            content: '✦';
            margin-left: 50px;
        }

        @keyframes marquee {
            0% { transform: translateX(0); }
            100% { transform: translateX(-50%); }
        }

        /* 3D Showcase Section */
        .showcase-3d-section {
            background: linear-gradient(180deg, var(--black) 0%, var(--black-light) 100%);
            padding: 100px 60px 0;
            position: relative;
        }

        .showcase-3d-header {
            text-align: center;
            max-width: 800px;
            margin: 0 auto 60px;
        }

        .showcase-3d-description {
            color: var(--gray);
            font-size: 1.1rem;
            line-height: 1.8;
            margin-top: 20px;
        }

        scroll-3d-animation {
            display: block;
            margin: 0 auto;
            border-radius: 20px;
            overflow: hidden;
            box-shadow: 0 20px 60px rgba(201, 162, 39, 0.1);
        }

        /* Featured Vehicles Section */
        .vehicles-section {
            padding: 150px 60px;
            background: var(--black);
        }

        .section-header {
            display: flex;
            justify-content: space-between;
            align-items: flex-end;
            margin-bottom: 80px;
        }

        .section-title {
            font-family: 'Playfair Display', serif;
            font-size: clamp(2.5rem, 5vw, 4rem);
            font-weight: 400;
        }

        .section-title span {
            color: var(--gold);
            font-style: italic;
        }

        .section-subtitle {
            color: var(--gray);
            font-size: 0.9rem;
            letter-spacing: 3px;
            text-transform: uppercase;
            margin-bottom: 15px;
        }

        .section-link {
            color: var(--gold);
            text-decoration: none;
            font-size: 0.9rem;
            letter-spacing: 2px;
            text-transform: uppercase;
            display: flex;
            align-items: center;
            gap: 10px;
            transition: gap 0.3s ease;
        }

        .section-link:hover {
            gap: 20px;
        }

        .vehicles-grid {
            display: grid;
            grid-template-columns: repeat(3, 1fr);
            gap: 30px;
        }

        .vehicle-card {
            background: var(--black-light);
            position: relative;
            overflow: hidden;
            cursor: pointer;
            transition: transform 0.5s ease;
        }

        .vehicle-card:hover {
            transform: translateY(-10px);
        }

        .vehicle-card:first-child {
            grid-column: span 2;
            grid-row: span 2;
        }

        .vehicle-image {
            width: 100%;
            height: 100%;
            min-height: 350px;
            object-fit: cover;
            transition: transform 0.6s ease, filter 0.6s ease;
        }

        .vehicle-card:first-child .vehicle-image {
            min-height: 730px;
        }

        .vehicle-card:hover .vehicle-image {
            transform: scale(1.1);
            filter: brightness(0.7);
        }

        .vehicle-overlay {
            position: absolute;
            inset: 0;
            background: linear-gradient(to top, rgba(0,0,0,0.9) 0%, transparent 50%);
            padding: 30px;
            display: flex;
            flex-direction: column;
            justify-content: flex-end;
        }

        .vehicle-brand {
            font-size: 0.75rem;
            color: var(--gold);
            letter-spacing: 3px;
            text-transform: uppercase;
            margin-bottom: 10px;
        }

        .vehicle-name {
            font-family: 'Playfair Display', serif;
            font-size: 1.8rem;
            margin-bottom: 10px;
        }

        .vehicle-card:first-child .vehicle-name {
            font-size: 2.5rem;
        }

        .vehicle-specs {
            display: flex;
            gap: 20px;
            color: var(--gray);
            font-size: 0.85rem;
            margin-bottom: 15px;
        }

        .vehicle-price {
            font-family: 'Playfair Display', serif;
            font-size: 1.5rem;
            color: var(--gold);
        }

        .vehicle-card:first-child .vehicle-price {
            font-size: 2rem;
        }

        .vehicle-arrow {
            position: absolute;
            top: 30px;
            right: 30px;
            width: 50px;
            height: 50px;
            border: 1px solid var(--gold);
            display: flex;
            align-items: center;
            justify-content: center;
            opacity: 0;
            transform: translateX(-20px);
            transition: all 0.4s ease;
        }

        .vehicle-card:hover .vehicle-arrow {
            opacity: 1;
            transform: translateX(0);
        }

        .vehicle-arrow svg {
            width: 20px;
            height: 20px;
            stroke: var(--gold);
        }

        /* Services Luxury Section */
        .services-section {
            padding: 150px 60px;
            background: var(--black-light);
            position: relative;
        }

        .services-section::before {
            content: 'SERVICES';
            position: absolute;
            top: 50%;
            left: -100px;
            transform: translateY(-50%) rotate(-90deg);
            font-family: 'Playfair Display', serif;
            font-size: 10rem;
            color: rgba(255,255,255,0.02);
            white-space: nowrap;
            pointer-events: none;
        }

        .services-content {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 100px;
            align-items: center;
        }

        .services-left h2 {
            font-family: 'Playfair Display', serif;
            font-size: 3.5rem;
            font-weight: 400;
            line-height: 1.2;
            margin-bottom: 30px;
        }

        .services-left h2 span {
            color: var(--gold);
            font-style: italic;
        }

        .services-left p {
            color: var(--gray);
            font-size: 1.1rem;
            line-height: 1.8;
            margin-bottom: 40px;
        }

        .services-list {
            display: flex;
            flex-direction: column;
            gap: 25px;
        }

        .service-item {
            display: flex;
            align-items: center;
            gap: 20px;
            padding: 25px 30px;
            background: rgba(255,255,255,0.02);
            border: 1px solid rgba(255,255,255,0.05);
            transition: all 0.4s ease;
            cursor: pointer;
        }

        .service-item:hover {
            background: rgba(201,162,39,0.1);
            border-color: var(--gold);
            transform: translateX(20px);
        }

        .service-number {
            font-family: 'Playfair Display', serif;
            font-size: 2rem;
            color: var(--gold);
            width: 60px;
        }

        .service-text h4 {
            font-size: 1.2rem;
            font-weight: 600;
            margin-bottom: 5px;
        }

        .service-text p {
            color: var(--gray);
            font-size: 0.9rem;
            margin: 0;
        }

        .services-image {
            position: relative;
        }

        .services-image img {
            width: 100%;
            height: 700px;
            object-fit: cover;
        }

        .services-image::before {
            content: '';
            position: absolute;
            top: -30px;
            right: -30px;
            width: 200px;
            height: 200px;
            border: 1px solid var(--gold);
            z-index: -1;
        }

        .services-image::after {
            content: '';
            position: absolute;
            bottom: -30px;
            left: -30px;
            width: 150px;
            height: 150px;
            background: var(--gold);
            z-index: -1;
        }

        /* Testimonials Section */
        .testimonials-section {
            padding: 150px 60px;
            background: var(--black);
            position: relative;
            overflow: hidden;
        }

        .testimonials-section::before {
            content: '"';
            position: absolute;
            top: 50px;
            right: 100px;
            font-family: 'Playfair Display', serif;
            font-size: 40rem;
            color: rgba(201,162,39,0.05);
            line-height: 1;
        }

        .testimonials-header {
            text-align: center;
            margin-bottom: 80px;
        }

        .testimonials-slider {
            max-width: 1000px;
            margin: 0 auto;
            position: relative;
        }

        .testimonial-item {
            text-align: center;
            padding: 0 50px;
        }

        .testimonial-text {
            font-family: 'Playfair Display', serif;
            font-size: 2rem;
            font-style: italic;
            line-height: 1.6;
            margin-bottom: 40px;
            color: rgba(255,255,255,0.9);
        }

        .testimonial-author {
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 20px;
        }

        .testimonial-avatar {
            width: 70px;
            height: 70px;
            border-radius: 50%;
            object-fit: cover;
            border: 2px solid var(--gold);
        }

        .testimonial-info h4 {
            font-size: 1.1rem;
            font-weight: 600;
            margin-bottom: 5px;
        }

        .testimonial-info span {
            color: var(--gold);
            font-size: 0.85rem;
        }

        .testimonial-stars {
            display: flex;
            gap: 5px;
            justify-content: center;
            margin-bottom: 30px;
        }

        .testimonial-stars svg {
            width: 24px;
            height: 24px;
            fill: var(--gold);
        }

        .testimonials-nav {
            display: flex;
            justify-content: center;
            gap: 20px;
            margin-top: 50px;
        }

        .testimonial-nav-btn {
            width: 60px;
            height: 60px;
            border: 1px solid rgba(255,255,255,0.2);
            background: transparent;
            color: var(--white);
            cursor: pointer;
            display: flex;
            align-items: center;
            justify-content: center;
            transition: all 0.3s ease;
        }

        .testimonial-nav-btn:hover {
            border-color: var(--gold);
            color: var(--gold);
        }

        /* Why Choose Us Section */
        .why-section {
            padding: 150px 60px;
            background: linear-gradient(135deg, var(--black-light) 0%, var(--black) 100%);
        }

        .why-grid {
            display: grid;
            grid-template-columns: repeat(4, 1fr);
            gap: 0;
            margin-top: 80px;
        }

        .why-item {
            padding: 50px 40px;
            border: 1px solid rgba(255,255,255,0.05);
            text-align: center;
            transition: all 0.4s ease;
            position: relative;
        }

        .why-item::before {
            content: '';
            position: absolute;
            bottom: 0;
            left: 50%;
            transform: translateX(-50%);
            width: 0;
            height: 3px;
            background: var(--gold);
            transition: width 0.4s ease;
        }

        .why-item:hover::before {
            width: 100%;
        }

        .why-item:hover {
            background: rgba(201,162,39,0.05);
        }

        .why-icon {
            width: 80px;
            height: 80px;
            margin: 0 auto 30px;
            border: 1px solid var(--gold);
            display: flex;
            align-items: center;
            justify-content: center;
            transition: all 0.4s ease;
        }

        .why-item:hover .why-icon {
            background: var(--gold);
        }

        .why-icon svg {
            width: 35px;
            height: 35px;
            stroke: var(--gold);
            transition: stroke 0.4s ease;
        }

        .why-item:hover .why-icon svg {
            stroke: var(--black);
        }

        .why-item h4 {
            font-family: 'Playfair Display', serif;
            font-size: 1.4rem;
            margin-bottom: 15px;
        }

        .why-item p {
            color: var(--gray);
            font-size: 0.95rem;
            line-height: 1.7;
        }

        /* Contact Section */
        .contact-section {
            padding: 150px 60px;
            background: var(--black);
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 100px;
        }

        .contact-left h2 {
            font-family: 'Playfair Display', serif;
            font-size: 3.5rem;
            font-weight: 400;
            line-height: 1.2;
            margin-bottom: 30px;
        }

        .contact-left h2 span {
            color: var(--gold);
            font-style: italic;
        }

        .contact-left p {
            color: var(--gray);
            font-size: 1.1rem;
            line-height: 1.8;
            margin-bottom: 50px;
        }

        .contact-info-list {
            display: flex;
            flex-direction: column;
            gap: 30px;
        }

        .contact-info-item {
            display: flex;
            align-items: center;
            gap: 20px;
        }

        .contact-info-icon {
            width: 60px;
            height: 60px;
            border: 1px solid var(--gold);
            display: flex;
            align-items: center;
            justify-content: center;
        }

        .contact-info-icon svg {
            width: 24px;
            height: 24px;
            stroke: var(--gold);
        }

        .contact-info-text h4 {
            font-size: 0.85rem;
            color: var(--gray);
            text-transform: uppercase;
            letter-spacing: 2px;
            margin-bottom: 5px;
        }

        .contact-info-text p {
            font-size: 1.2rem;
            color: var(--white);
            margin: 0;
        }

        .contact-form {
            background: var(--black-light);
            padding: 60px;
            border: 1px solid rgba(255,255,255,0.05);
        }

        .form-row {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 20px;
            margin-bottom: 20px;
        }

        .form-group {
            margin-bottom: 20px;
        }

        .form-group label {
            display: block;
            font-size: 0.85rem;
            color: var(--gray);
            text-transform: uppercase;
            letter-spacing: 2px;
            margin-bottom: 10px;
        }

        .form-group input,
        .form-group textarea,
        .form-group select {
            width: 100%;
            padding: 18px 20px;
            background: transparent;
            border: 1px solid rgba(255,255,255,0.1);
            color: var(--white);
            font-family: inherit;
            font-size: 1rem;
            transition: border-color 0.3s ease;
        }

        .form-group input:focus,
        .form-group textarea:focus,
        .form-group select:focus {
            outline: none;
            border-color: var(--gold);
        }

        .form-group textarea {
            min-height: 150px;
            resize: vertical;
        }

        .form-group select {
            cursor: pointer;
        }

        .form-group select option {
            background: var(--black);
        }

        .form-submit {
            width: 100%;
            background: var(--gold);
            color: var(--black);
            padding: 20px;
            font-size: 0.9rem;
            font-weight: 600;
            letter-spacing: 3px;
            text-transform: uppercase;
            border: none;
            cursor: pointer;
            transition: all 0.4s ease;
        }

        .form-submit:hover {
            background: var(--gold-light);
            transform: translateY(-3px);
            box-shadow: 0 20px 40px rgba(201,162,39,0.3);
        }

        /* Footer */
        footer {
            background: var(--black-light);
            padding: 80px 60px 30px;
            border-top: 1px solid rgba(255,255,255,0.05);
        }

        .footer-content {
            display: grid;
            grid-template-columns: 2fr 1fr 1fr 1fr;
            gap: 60px;
            margin-bottom: 60px;
        }

        .footer-brand .logo {
            display: block;
            margin-bottom: 20px;
        }

        .footer-brand p {
            color: var(--gray);
            font-size: 0.95rem;
            line-height: 1.8;
            margin-bottom: 30px;
        }

        .footer-social {
            display: flex;
            gap: 15px;
        }

        .footer-social a {
            width: 45px;
            height: 45px;
            border: 1px solid rgba(255,255,255,0.1);
            display: flex;
            align-items: center;
            justify-content: center;
            transition: all 0.3s ease;
        }

        .footer-social a:hover {
            border-color: var(--gold);
            background: var(--gold);
        }

        .footer-social a svg {
            width: 20px;
            height: 20px;
            fill: var(--white);
            transition: fill 0.3s ease;
        }

        .footer-social a:hover svg {
            fill: var(--black);
        }

        .footer-column h4 {
            font-size: 0.9rem;
            text-transform: uppercase;
            letter-spacing: 2px;
            margin-bottom: 25px;
            color: var(--white);
        }

        .footer-column ul {
            list-style: none;
        }

        .footer-column ul li {
            margin-bottom: 15px;
        }

        .footer-column ul a {
            color: var(--gray);
            text-decoration: none;
            font-size: 0.95rem;
            transition: color 0.3s ease;
        }

        .footer-column ul a:hover {
            color: var(--gold);
        }

        .footer-bottom {
            display: flex;
            justify-content: space-between;
            align-items: center;
            padding-top: 30px;
            border-top: 1px solid rgba(255,255,255,0.05);
        }

        .footer-bottom p {
            color: var(--gray);
            font-size: 0.85rem;
        }

        .footer-bottom a {
            color: var(--gold);
            text-decoration: none;
        }

        /* Back to Portfolio Badge */
        .portfolio-badge {
            position: fixed;
            bottom: 30px;
            right: 30px;
            background: var(--gold);
            color: var(--black);
            padding: 15px 25px;
            font-size: 0.8rem;
            font-weight: 600;
            letter-spacing: 1px;
            text-decoration: none;
            z-index: 1000;
            display: flex;
            align-items: center;
            gap: 10px;
            transition: all 0.3s ease;
        }

        .portfolio-badge:hover {
            transform: translateY(-5px);
            box-shadow: 0 20px 40px rgba(201,162,39,0.4);
        }

        /* Animation elements - hidden before GSAP loads */
        .hero-content, .hero-stats .hero-stat,
        .section-header, .vehicle-card, .service-item, .why-item {
            visibility: hidden;
        }

        /* Responsive */
        @media (max-width: 1200px) {
            .vehicles-grid {
                grid-template-columns: repeat(2, 1fr);
            }
            .vehicle-card:first-child {
                grid-column: span 2;
                grid-row: span 1;
            }
            .vehicle-card:first-child .vehicle-image {
                min-height: 400px;
            }
        }

        @media (max-width: 1024px) {
            /* Navigation */
            nav {
                padding: 20px 30px;
            }
            nav.scrolled {
                padding: 15px 30px;
            }
            .logo {
                font-size: 1.5rem;
                letter-spacing: 2px;
            }
            .nav-links {
                display: none;
            }
            .nav-cta {
                padding: 10px 20px;
                font-size: 0.75rem;
            }

            /* Hero */
            .hero-content {
                padding: 0 30px;
            }
            .hero-stats {
                display: none;
            }
            .hero-scroll {
                left: 30px;
            }
            .hero h1 {
                font-size: clamp(2.5rem, 6vw, 4rem);
            }
            .hero p {
                font-size: 1rem;
            }

            /* Sections */
            .vehicles-section,
            .services-section,
            .testimonials-section,
            .why-section {
                padding: 100px 30px;
            }

            .section-title {
                font-size: clamp(2rem, 4vw, 3rem);
            }

            .services-content {
                grid-template-columns: 1fr;
                gap: 60px;
            }
            .services-left h2 {
                font-size: 2.5rem;
            }
            .services-image {
                display: none;
            }

            .why-grid {
                grid-template-columns: repeat(2, 1fr);
            }

            .contact-section {
                grid-template-columns: 1fr;
                padding: 100px 30px;
                gap: 60px;
            }
            .contact-left h2 {
                font-size: 2.5rem;
            }
            .contact-form {
                padding: 40px 30px;
            }

            /* Footer */
            .footer-content {
                grid-template-columns: 1fr 1fr;
                gap: 40px;
            }
            footer {
                padding: 60px 30px 30px;
            }
        }

        @media (max-width: 768px) {
            /* Navigation */
            nav {
                padding: 15px 20px;
            }
            nav.scrolled {
                padding: 12px 20px;
            }
            .logo {
                font-size: 1.3rem;
                letter-spacing: 1px;
            }
            .nav-cta {
                padding: 8px 15px;
                font-size: 0.7rem;
                letter-spacing: 1px;
            }

            /* Hero */
            .hero {
                height: auto;
                min-height: 100vh;
                padding: 100px 0 60px;
            }
            .hero-content {
                padding: 0 20px;
                max-width: 100%;
            }
            .hero-badge {
                font-size: 0.7rem;
                padding: 8px 15px;
                letter-spacing: 2px;
                margin-bottom: 20px;
            }
            .hero h1 {
                font-size: clamp(2rem, 8vw, 3rem);
                margin-bottom: 20px;
            }
            .hero p {
                font-size: 0.95rem;
                line-height: 1.6;
                margin-bottom: 30px;
            }
            .hero-buttons {
                flex-direction: column;
                gap: 15px;
                width: 100%;
            }
            .btn-gold,
            .btn-outline {
                width: 100%;
                padding: 15px 30px;
                font-size: 0.8rem;
                justify-content: center;
                text-align: center;
            }
            .hero-scroll {
                left: 20px;
                bottom: 30px;
                font-size: 0.7rem;
            }
            .scroll-line {
                width: 40px;
            }

            /* Marquee */
            .marquee-section {
                padding: 15px 0;
            }
            .marquee span {
                font-size: 1.2rem;
                padding: 0 30px;
            }
            .marquee span::after {
                margin-left: 30px;
            }

            /* 3D Showcase */
            .showcase-3d-section {
                padding: 60px 20px 0;
            }

            .showcase-3d-header {
                margin-bottom: 40px;
            }

            .showcase-3d-description {
                font-size: 1rem;
            }

            /* Sections */
            .vehicles-section,
            .services-section,
            .testimonials-section,
            .why-section {
                padding: 80px 20px;
            }

            .section-header {
                flex-direction: column;
                align-items: flex-start;
                gap: 20px;
                margin-bottom: 50px;
            }
            .section-subtitle {
                font-size: 0.75rem;
                letter-spacing: 2px;
            }
            .section-title {
                font-size: clamp(1.8rem, 6vw, 2.5rem);
            }
            .section-link {
                font-size: 0.8rem;
            }

            /* Vehicles */
            .vehicles-grid {
                grid-template-columns: 1fr;
                gap: 20px;
            }
            .vehicle-card:first-child {
                grid-column: span 1;
            }
            .vehicle-image,
            .vehicle-card:first-child .vehicle-image {
                min-height: 280px;
            }
            .vehicle-overlay {
                padding: 20px;
            }
            .vehicle-brand {
                font-size: 0.7rem;
                letter-spacing: 2px;
            }
            .vehicle-name,
            .vehicle-card:first-child .vehicle-name {
                font-size: 1.5rem;
            }
            .vehicle-specs {
                font-size: 0.8rem;
                gap: 15px;
            }
            .vehicle-price,
            .vehicle-card:first-child .vehicle-price {
                font-size: 1.3rem;
            }

            /* Services */
            .services-section::before {
                display: none;
            }
            .services-left h2 {
                font-size: 2rem;
                margin-bottom: 20px;
            }
            .services-left p {
                font-size: 1rem;
                margin-bottom: 30px;
            }
            .services-list {
                gap: 15px;
            }
            .service-item {
                padding: 20px;
                gap: 15px;
            }
            .service-item:hover {
                transform: translateX(10px);
            }
            .service-number {
                font-size: 1.5rem;
                width: 50px;
            }
            .service-text h4 {
                font-size: 1rem;
            }
            .service-text p {
                font-size: 0.85rem;
            }

            /* Testimonials */
            .testimonials-section::before {
                font-size: 20rem;
                top: 30px;
                right: 20px;
            }
            .testimonials-header {
                margin-bottom: 50px;
            }
            .testimonials-slider {
                padding: 0 10px;
            }
            .testimonial-item {
                padding: 0 20px;
            }
            .testimonial-stars {
                margin-bottom: 20px;
            }
            .testimonial-stars svg {
                width: 20px;
                height: 20px;
            }
            .testimonial-text {
                font-size: 1.3rem;
                line-height: 1.5;
                margin-bottom: 30px;
            }
            .testimonial-avatar {
                width: 60px;
                height: 60px;
            }
            .testimonial-info h4 {
                font-size: 1rem;
            }
            .testimonial-info span {
                font-size: 0.8rem;
            }
            .testimonials-nav {
                margin-top: 40px;
            }
            .testimonial-nav-btn {
                width: 50px;
                height: 50px;
            }

            /* Why Section */
            .why-grid {
                grid-template-columns: 1fr;
                gap: 0;
            }
            .why-item {
                padding: 40px 30px;
            }
            .why-icon {
                width: 70px;
                height: 70px;
                margin-bottom: 20px;
            }
            .why-icon svg {
                width: 30px;
                height: 30px;
            }
            .why-item h4 {
                font-size: 1.2rem;
                margin-bottom: 10px;
            }
            .why-item p {
                font-size: 0.9rem;
            }

            /* Contact */
            .contact-section {
                gap: 50px;
            }
            .contact-left h2 {
                font-size: 2rem;
                margin-bottom: 20px;
            }
            .contact-left p {
                font-size: 1rem;
                margin-bottom: 30px;
            }
            .contact-info-list {
                gap: 20px;
            }
            .contact-info-icon {
                width: 50px;
                height: 50px;
            }
            .contact-info-icon svg {
                width: 20px;
                height: 20px;
            }
            .contact-info-text h4 {
                font-size: 0.75rem;
            }
            .contact-info-text p {
                font-size: 1.1rem;
            }
            .contact-form {
                padding: 30px 20px;
            }
            .form-row {
                grid-template-columns: 1fr;
            }
            .form-group label {
                font-size: 0.8rem;
            }
            .form-group input,
            .form-group textarea,
            .form-group select {
                padding: 15px;
                font-size: 0.95rem;
            }
            .form-submit {
                padding: 18px;
                font-size: 0.85rem;
                letter-spacing: 2px;
            }

            /* Footer */
            .footer-content {
                grid-template-columns: 1fr;
                gap: 30px;
                margin-bottom: 40px;
            }
            footer {
                padding: 50px 20px 20px;
            }
            .footer-brand p {
                font-size: 0.9rem;
            }
            .footer-social a {
                width: 40px;
                height: 40px;
            }
            .footer-column h4 {
                font-size: 0.85rem;
            }
            .footer-column ul a {
                font-size: 0.9rem;
            }
            .footer-bottom {
                flex-direction: column;
                gap: 10px;
                text-align: center;
            }

            /* Portfolio Badge */
            .portfolio-badge {
                bottom: 20px;
                right: 20px;
                padding: 12px 20px;
                font-size: 0.75rem;
            }

            /* Cursor */
            .cursor, .cursor-follower {
                display: none;
            }

            /* Preloader */
            .preloader-logo {
                font-size: 2rem;
                letter-spacing: 5px;
            }
            .preloader-bar {
                width: 150px;
            }
        }

        @media (max-width: 480px) {
            /* Navigation */
            nav {
                padding: 12px 15px;
            }
            nav.scrolled {
                padding: 10px 15px;
            }
            .logo {
                font-size: 1.1rem;
                letter-spacing: 1px;
            }
            .nav-cta {
                padding: 7px 12px;
                font-size: 0.65rem;
            }

            /* Hero */
            .hero {
                padding: 90px 0 50px;
            }
            .hero-content {
                padding: 0 15px;
            }
            .hero-badge {
                font-size: 0.65rem;
                padding: 6px 12px;
                letter-spacing: 1px;
            }
            .hero h1 {
                font-size: clamp(1.8rem, 10vw, 2.5rem);
                margin-bottom: 15px;
            }
            .hero p {
                font-size: 0.9rem;
                margin-bottom: 25px;
            }
            .btn-gold,
            .btn-outline {
                padding: 13px 25px;
                font-size: 0.75rem;
            }
            .hero-scroll {
                left: 15px;
                bottom: 20px;
                font-size: 0.65rem;
                gap: 10px;
            }
            .scroll-line {
                width: 30px;
            }

            /* Marquee */
            .marquee span {
                font-size: 1rem;
                padding: 0 20px;
            }
            .marquee span::after {
                margin-left: 20px;
            }

            /* Sections */
            .vehicles-section,
            .services-section,
            .testimonials-section,
            .why-section {
                padding: 60px 15px;
            }

            .section-subtitle {
                font-size: 0.7rem;
                letter-spacing: 1.5px;
                margin-bottom: 10px;
            }
            .section-title {
                font-size: clamp(1.5rem, 8vw, 2rem);
            }
            .section-link {
                font-size: 0.75rem;
            }

            /* Vehicles */
            .vehicles-grid {
                gap: 15px;
            }
            .vehicle-image,
            .vehicle-card:first-child .vehicle-image {
                min-height: 250px;
            }
            .vehicle-overlay {
                padding: 15px;
            }
            .vehicle-brand {
                font-size: 0.65rem;
                margin-bottom: 8px;
            }
            .vehicle-name,
            .vehicle-card:first-child .vehicle-name {
                font-size: 1.3rem;
                margin-bottom: 8px;
            }
            .vehicle-specs {
                font-size: 0.75rem;
                gap: 10px;
                margin-bottom: 10px;
            }
            .vehicle-price,
            .vehicle-card:first-child .vehicle-price {
                font-size: 1.2rem;
            }

            /* Services */
            .services-left h2 {
                font-size: 1.7rem;
            }
            .services-left p {
                font-size: 0.95rem;
            }
            .services-list {
                gap: 12px;
            }
            .service-item {
                padding: 15px;
                gap: 12px;
            }
            .service-number {
                font-size: 1.3rem;
                width: 45px;
            }
            .service-text h4 {
                font-size: 0.95rem;
                margin-bottom: 3px;
            }
            .service-text p {
                font-size: 0.8rem;
            }

            /* Testimonials */
            .testimonials-section::before {
                font-size: 15rem;
            }
            .testimonial-item {
                padding: 0 15px;
            }
            .testimonial-stars svg {
                width: 18px;
                height: 18px;
            }
            .testimonial-text {
                font-size: 1.1rem;
                margin-bottom: 25px;
            }
            .testimonial-author {
                gap: 15px;
                flex-direction: column;
            }
            .testimonial-avatar {
                width: 50px;
                height: 50px;
            }
            .testimonial-info {
                text-align: center;
            }
            .testimonial-info h4 {
                font-size: 0.95rem;
            }
            .testimonial-info span {
                font-size: 0.75rem;
            }
            .testimonial-nav-btn {
                width: 45px;
                height: 45px;
            }

            /* Why Section */
            .why-item {
                padding: 30px 20px;
            }
            .why-icon {
                width: 60px;
                height: 60px;
            }
            .why-icon svg {
                width: 28px;
                height: 28px;
            }
            .why-item h4 {
                font-size: 1.1rem;
            }
            .why-item p {
                font-size: 0.85rem;
            }

            /* Contact */
            .contact-section {
                gap: 40px;
            }
            .contact-left h2 {
                font-size: 1.7rem;
            }
            .contact-left p {
                font-size: 0.95rem;
            }
            .contact-info-icon {
                width: 45px;
                height: 45px;
            }
            .contact-info-icon svg {
                width: 18px;
                height: 18px;
            }
            .contact-info-text h4 {
                font-size: 0.7rem;
            }
            .contact-info-text p {
                font-size: 1rem;
            }
            .contact-form {
                padding: 25px 15px;
            }
            .form-group input,
            .form-group textarea,
            .form-group select {
                padding: 13px;
                font-size: 0.9rem;
            }
            .form-group textarea {
                min-height: 120px;
            }
            .form-submit {
                padding: 16px;
                font-size: 0.8rem;
            }

            /* Footer */
            footer {
                padding: 40px 15px 20px;
            }
            .footer-brand p {
                font-size: 0.85rem;
                line-height: 1.6;
            }
            .footer-social {
                gap: 12px;
            }
            .footer-social a {
                width: 38px;
                height: 38px;
            }
            .footer-social a svg {
                width: 18px;
                height: 18px;
            }
            .footer-column h4 {
                font-size: 0.8rem;
                margin-bottom: 20px;
            }
            .footer-column ul li {
                margin-bottom: 12px;
            }
            .footer-column ul a {
                font-size: 0.85rem;
            }
            .footer-bottom p {
                font-size: 0.8rem;
            }

            /* Portfolio Badge */
            .portfolio-badge {
                bottom: 15px;
                right: 15px;
                padding: 10px 15px;
                font-size: 0.7rem;
                gap: 8px;
            }
            .portfolio-badge svg {
                width: 14px;
                height: 14px;
            }

            /* Preloader */
            .preloader-logo {
                font-size: 1.5rem;
                letter-spacing: 3px;
            }
            .preloader-bar {
                width: 120px;
            }
        }
    </style>
</head>
<body>
    <!-- Custom Cursor -->
    <div class="cursor"></div>
    <div class="cursor-follower"></div>

    <!-- Preloader -->
    <div class="preloader">
        <div class="preloader-logo">AUTOPRESTIGE</div>
        <div class="preloader-bar">
            <div class="preloader-progress"></div>
        </div>
    </div>

    <!-- Navigation -->
    <nav>
        <a href="#" class="logo">AUTOPRESTIGE</a>
        <ul class="nav-links">
            <li><a href="#vehicules">Véhicules</a></li>
            <li><a href="#services">Services</a></li>
            <li><a href="#temoignages">Témoignages</a></li>
            <li><a href="#contact">Contact</a></li>
        </ul>
        <button class="nav-cta">Prendre RDV</button>
    </nav>

    <!-- Hero Section -->
    <section class="hero">
        <div class="hero-bg">
            <img src="{{ asset('images/demo/auto-revente/hero.jpg') }}" alt="Véhicule de luxe">
            <div class="hero-overlay"></div>
        </div>

        <div class="hero-content">
            <div class="hero-badge">Showroom Premium Seine-et-Marne</div>
            <h1>L'excellence<br>automobile à portée<br>de <span class="gold">main</span></h1>
            <p>Découvrez notre collection exclusive de véhicules premium d'occasion. Chaque modèle est rigoureusement sélectionné et certifié par nos experts.</p>
            <div class="hero-buttons">
                <a href="#vehicules" class="btn-gold">
                    Voir la collection
                    <svg width="20" height="20" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 8l4 4m0 0l-4 4m4-4H3"/></svg>
                </a>
                <a href="#contact" class="btn-outline">Nous contacter</a>
            </div>
        </div>

        <div class="hero-stats">
            <div class="hero-stat">
                <div class="hero-stat-value">500+</div>
                <div class="hero-stat-label">Véhicules vendus</div>
            </div>
            <div class="hero-stat">
                <div class="hero-stat-value">15</div>
                <div class="hero-stat-label">Ans d'expérience</div>
            </div>
            <div class="hero-stat">
                <div class="hero-stat-value">24</div>
                <div class="hero-stat-label">Mois de garantie</div>
            </div>
        </div>

        <div class="hero-scroll">
            <span>Scroll</span>
            <div class="scroll-line"></div>
        </div>
    </section>

    <!-- Marquee -->
    <div class="marquee-section">
        <div class="marquee">
            <span>BMW</span>
            <span>Mercedes-Benz</span>
            <span>Audi</span>
            <span>Porsche</span>
            <span>Range Rover</span>
            <span>Jaguar</span>
            <span>BMW</span>
            <span>Mercedes-Benz</span>
            <span>Audi</span>
            <span>Porsche</span>
            <span>Range Rover</span>
            <span>Jaguar</span>
        </div>
    </div>

    <!-- 3D Interactive Showcase -->
    <section class="showcase-3d-section">
        <div class="showcase-3d-header">
            <p class="section-subtitle">Expérience Interactive</p>
            <h2 class="section-title">Découvrez notre <span>BMW M3</span> en 3D</h2>
            <p class="showcase-3d-description">Explorez chaque détail de ce véhicule d'exception grâce à notre visualisation 3D interactive</p>
        </div>

        <!-- 3D Animation Embed -->
        <script src="{{ asset('editeur/embed.js') }}"></script>
        <scroll-3d-animation
            config="{{ asset('configs/bmw-m3-demo.json') }}"
            height="400vh"
            width="100%">
        </scroll-3d-animation>
    </section>

    <!-- Vehicles Section -->
    <section class="vehicles-section" id="vehicules">
        <div class="section-header">
            <div>
                <p class="section-subtitle">Notre Collection</p>
                <h2 class="section-title">Véhicules <span>d'exception</span></h2>
            </div>
            <a href="#" class="section-link">
                Voir tout le stock
                <svg width="20" height="20" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 8l4 4m0 0l-4 4m4-4H3"/></svg>
            </a>
        </div>

        <div class="vehicles-grid">
            <div class="vehicle-card">
                <img src="{{ asset('images/demo/auto-revente/gallery/1.jpg') }}" alt="BMW M5" class="vehicle-image">
                <div class="vehicle-overlay">
                    <span class="vehicle-brand">BMW</span>
                    <h3 class="vehicle-name">M5 Competition</h3>
                    <div class="vehicle-specs">
                        <span>2023</span>
                        <span>12 500 km</span>
                        <span>625 ch</span>
                    </div>
                    <div class="vehicle-price">89 900 €</div>
                </div>
                <div class="vehicle-arrow">
                    <svg fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 8l4 4m0 0l-4 4m4-4H3"/></svg>
                </div>
            </div>

            <div class="vehicle-card">
                <img src="{{ asset('images/demo/auto-revente/gallery/2.jpg') }}" alt="Mercedes AMG GT" class="vehicle-image">
                <div class="vehicle-overlay">
                    <span class="vehicle-brand">Mercedes-AMG</span>
                    <h3 class="vehicle-name">GT 63 S</h3>
                    <div class="vehicle-specs">
                        <span>2022</span>
                        <span>18 000 km</span>
                    </div>
                    <div class="vehicle-price">129 900 €</div>
                </div>
                <div class="vehicle-arrow">
                    <svg fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 8l4 4m0 0l-4 4m4-4H3"/></svg>
                </div>
            </div>

            <div class="vehicle-card">
                <img src="{{ asset('images/demo/auto-revente/gallery/3.jpg') }}" alt="Audi RS6" class="vehicle-image">
                <div class="vehicle-overlay">
                    <span class="vehicle-brand">Audi</span>
                    <h3 class="vehicle-name">RS6 Avant</h3>
                    <div class="vehicle-specs">
                        <span>2023</span>
                        <span>8 200 km</span>
                    </div>
                    <div class="vehicle-price">124 500 €</div>
                </div>
                <div class="vehicle-arrow">
                    <svg fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 8l4 4m0 0l-4 4m4-4H3"/></svg>
                </div>
            </div>

            <div class="vehicle-card">
                <img src="{{ asset('images/demo/auto-revente/gallery/4.jpg') }}" alt="Porsche 911" class="vehicle-image">
                <div class="vehicle-overlay">
                    <span class="vehicle-brand">Porsche</span>
                    <h3 class="vehicle-name">911 Carrera S</h3>
                    <div class="vehicle-specs">
                        <span>2022</span>
                        <span>15 800 km</span>
                    </div>
                    <div class="vehicle-price">145 000 €</div>
                </div>
                <div class="vehicle-arrow">
                    <svg fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 8l4 4m0 0l-4 4m4-4H3"/></svg>
                </div>
            </div>

            <div class="vehicle-card">
                <img src="{{ asset('images/demo/auto-revente/gallery/5.jpg') }}" alt="Range Rover" class="vehicle-image">
                <div class="vehicle-overlay">
                    <span class="vehicle-brand">Land Rover</span>
                    <h3 class="vehicle-name">Range Rover Sport</h3>
                    <div class="vehicle-specs">
                        <span>2023</span>
                        <span>9 500 km</span>
                    </div>
                    <div class="vehicle-price">98 900 €</div>
                </div>
                <div class="vehicle-arrow">
                    <svg fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 8l4 4m0 0l-4 4m4-4H3"/></svg>
                </div>
            </div>
        </div>
    </section>

    <!-- Services Section -->
    <section class="services-section" id="services">
        <div class="services-content">
            <div class="services-left">
                <p class="section-subtitle">Nos Services</p>
                <h2>Une expérience <span>premium</span> à chaque étape</h2>
                <p>De la sélection de votre véhicule à la livraison, nous vous accompagnons avec un service haut de gamme digne des plus grandes maisons.</p>

                <div class="services-list">
                    <div class="service-item">
                        <span class="service-number">01</span>
                        <div class="service-text">
                            <h4>Sélection Exclusive</h4>
                            <p>Véhicules triés sur le volet avec moins de 50 000 km</p>
                        </div>
                    </div>
                    <div class="service-item">
                        <span class="service-number">02</span>
                        <div class="service-text">
                            <h4>Garantie 24 Mois</h4>
                            <p>Protection complète pièces et main d'œuvre</p>
                        </div>
                    </div>
                    <div class="service-item">
                        <span class="service-number">03</span>
                        <div class="service-text">
                            <h4>Financement Sur Mesure</h4>
                            <p>Solutions personnalisées avec nos partenaires bancaires</p>
                        </div>
                    </div>
                    <div class="service-item">
                        <span class="service-number">04</span>
                        <div class="service-text">
                            <h4>Livraison à Domicile</h4>
                            <p>Partout en France avec mise en main personnalisée</p>
                        </div>
                    </div>
                    <div class="service-item">
                        <span class="service-number">05</span>
                        <div class="service-text">
                            <h4>Reprise au Meilleur Prix</h4>
                            <p>Estimation gratuite et transparente de votre véhicule</p>
                        </div>
                    </div>
                </div>
            </div>

            <div class="services-image">
                <img src="{{ asset('images/demo/auto-revente/gallery/6.jpg') }}" alt="Notre showroom">
            </div>
        </div>
    </section>

    <!-- Testimonials Section -->
    <section class="testimonials-section" id="temoignages">
        <div class="testimonials-header">
            <p class="section-subtitle">Témoignages</p>
            <h2 class="section-title">Ce que disent nos <span>clients</span></h2>
        </div>

        <div class="testimonials-slider">
            <div class="testimonial-item">
                <div class="testimonial-stars">
                    <svg viewBox="0 0 24 24"><path d="M12 2l3.09 6.26L22 9.27l-5 4.87 1.18 6.88L12 17.77l-6.18 3.25L7 14.14 2 9.27l6.91-1.01L12 2z"/></svg>
                    <svg viewBox="0 0 24 24"><path d="M12 2l3.09 6.26L22 9.27l-5 4.87 1.18 6.88L12 17.77l-6.18 3.25L7 14.14 2 9.27l6.91-1.01L12 2z"/></svg>
                    <svg viewBox="0 0 24 24"><path d="M12 2l3.09 6.26L22 9.27l-5 4.87 1.18 6.88L12 17.77l-6.18 3.25L7 14.14 2 9.27l6.91-1.01L12 2z"/></svg>
                    <svg viewBox="0 0 24 24"><path d="M12 2l3.09 6.26L22 9.27l-5 4.87 1.18 6.88L12 17.77l-6.18 3.25L7 14.14 2 9.27l6.91-1.01L12 2z"/></svg>
                    <svg viewBox="0 0 24 24"><path d="M12 2l3.09 6.26L22 9.27l-5 4.87 1.18 6.88L12 17.77l-6.18 3.25L7 14.14 2 9.27l6.91-1.01L12 2z"/></svg>
                </div>
                <p class="testimonial-text">"Un service exceptionnel du début à la fin. L'équipe m'a accompagné dans le choix de ma Mercedes AMG et le financement a été réglé en 48h. La qualité du véhicule est irréprochable."</p>
                <div class="testimonial-author">
                    <img src="{{ asset('images/demo/auto-revente/testimonials/1.jpg') }}" alt="Philippe Martin" class="testimonial-avatar">
                    <div class="testimonial-info">
                        <h4>Philippe Martin</h4>
                        <span>Mercedes-AMG GT • Directeur Commercial</span>
                    </div>
                </div>
            </div>
        </div>

        <div class="testimonials-nav">
            <button class="testimonial-nav-btn">
                <svg width="24" height="24" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7"/></svg>
            </button>
            <button class="testimonial-nav-btn">
                <svg width="24" height="24" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"/></svg>
            </button>
        </div>
    </section>

    <!-- Why Choose Us -->
    <section class="why-section">
        <div class="section-header" style="justify-content: center; text-align: center; display: block;">
            <p class="section-subtitle">Pourquoi nous choisir</p>
            <h2 class="section-title">L'excellence au <span>quotidien</span></h2>
        </div>

        <div class="why-grid">
            <div class="why-item">
                <div class="why-icon">
                    <svg fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z"/></svg>
                </div>
                <h4>Véhicules Certifiés</h4>
                <p>Chaque véhicule passe par un contrôle de 200 points avant la mise en vente</p>
            </div>
            <div class="why-item">
                <div class="why-icon">
                    <svg fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V7m0 1v8m0 0v1m0-1c-1.11 0-2.08-.402-2.599-1M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                </div>
                <h4>Prix Transparents</h4>
                <p>Pas de frais cachés, le prix affiché est le prix final tout inclus</p>
            </div>
            <div class="why-item">
                <div class="why-icon">
                    <svg fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0zm6 3a2 2 0 11-4 0 2 2 0 014 0zM7 10a2 2 0 11-4 0 2 2 0 014 0z"/></svg>
                </div>
                <h4>Équipe Experte</h4>
                <p>15 ans d'expérience dans l'automobile premium et de luxe</p>
            </div>
            <div class="why-item">
                <div class="why-icon">
                    <svg fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M4.318 6.318a4.5 4.5 0 000 6.364L12 20.364l7.682-7.682a4.5 4.5 0 00-6.364-6.364L12 7.636l-1.318-1.318a4.5 4.5 0 00-6.364 0z"/></svg>
                </div>
                <h4>SAV Réactif</h4>
                <p>Une équipe dédiée pour vous accompagner après votre achat</p>
            </div>
        </div>
    </section>

    <!-- Contact Section -->
    <section class="contact-section" id="contact">
        <div class="contact-left">
            <p class="section-subtitle">Contact</p>
            <h2>Prenons <span>rendez-vous</span></h2>
            <p>Notre équipe est à votre disposition pour vous accompagner dans votre projet automobile. Visitez notre showroom ou contactez-nous.</p>

            <div class="contact-info-list">
                <div class="contact-info-item">
                    <div class="contact-info-icon">
                        <svg fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z"/><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z"/></svg>
                    </div>
                    <div class="contact-info-text">
                        <h4>Adresse</h4>
                        <p>45 Avenue de la Libération, 77000 Melun</p>
                    </div>
                </div>
                <div class="contact-info-item">
                    <div class="contact-info-icon">
                        <svg fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M3 5a2 2 0 012-2h3.28a1 1 0 01.948.684l1.498 4.493a1 1 0 01-.502 1.21l-2.257 1.13a11.042 11.042 0 005.516 5.516l1.13-2.257a1 1 0 011.21-.502l4.493 1.498a1 1 0 01.684.949V19a2 2 0 01-2 2h-1C9.716 21 3 14.284 3 6V5z"/></svg>
                    </div>
                    <div class="contact-info-text">
                        <h4>Téléphone</h4>
                        <p>01 64 52 33 XX</p>
                    </div>
                </div>
                <div class="contact-info-item">
                    <div class="contact-info-icon">
                        <svg fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                    </div>
                    <div class="contact-info-text">
                        <h4>Horaires</h4>
                        <p>Lun - Sam : 9h00 - 19h00</p>
                    </div>
                </div>
            </div>
        </div>

        <form class="contact-form" onsubmit="handleSubmit(event)">
            <div class="form-row">
                <div class="form-group">
                    <label>Prénom</label>
                    <input type="text" placeholder="Votre prénom" required>
                </div>
                <div class="form-group">
                    <label>Nom</label>
                    <input type="text" placeholder="Votre nom" required>
                </div>
            </div>
            <div class="form-row">
                <div class="form-group">
                    <label>Email</label>
                    <input type="email" placeholder="votre@email.com" required>
                </div>
                <div class="form-group">
                    <label>Téléphone</label>
                    <input type="tel" placeholder="06 XX XX XX XX">
                </div>
            </div>
            <div class="form-group">
                <label>Véhicule recherché</label>
                <select required>
                    <option value="">Sélectionnez une marque</option>
                    <option value="bmw">BMW</option>
                    <option value="mercedes">Mercedes-Benz</option>
                    <option value="audi">Audi</option>
                    <option value="porsche">Porsche</option>
                    <option value="range-rover">Range Rover</option>
                    <option value="autre">Autre</option>
                </select>
            </div>
            <div class="form-group">
                <label>Message</label>
                <textarea placeholder="Décrivez votre projet automobile..."></textarea>
            </div>
            <button type="submit" class="form-submit">Envoyer ma demande</button>
        </form>
    </section>

    <!-- Footer -->
    <footer>
        <div class="footer-content">
            <div class="footer-brand">
                <a href="#" class="logo">AUTOPRESTIGE</a>
                <p>Votre spécialiste des véhicules premium d'occasion en Seine-et-Marne. Une sélection exclusive de véhicules haut de gamme avec garantie 24 mois.</p>
                <div class="footer-social">
                    <a href="#"><svg viewBox="0 0 24 24"><path d="M24 12.073c0-6.627-5.373-12-12-12s-12 5.373-12 12c0 5.99 4.388 10.954 10.125 11.854v-8.385H7.078v-3.47h3.047V9.43c0-3.007 1.792-4.669 4.533-4.669 1.312 0 2.686.235 2.686.235v2.953H15.83c-1.491 0-1.956.925-1.956 1.874v2.25h3.328l-.532 3.47h-2.796v8.385C19.612 23.027 24 18.062 24 12.073z"/></svg></a>
                    <a href="#"><svg viewBox="0 0 24 24"><path d="M12 2.163c3.204 0 3.584.012 4.85.07 3.252.148 4.771 1.691 4.919 4.919.058 1.265.069 1.645.069 4.849 0 3.205-.012 3.584-.069 4.849-.149 3.225-1.664 4.771-4.919 4.919-1.266.058-1.644.07-4.85.07-3.204 0-3.584-.012-4.849-.07-3.26-.149-4.771-1.699-4.919-4.92-.058-1.265-.07-1.644-.07-4.849 0-3.204.013-3.583.07-4.849.149-3.227 1.664-4.771 4.919-4.919 1.266-.057 1.645-.069 4.849-.069zm0-2.163c-3.259 0-3.667.014-4.947.072-4.358.2-6.78 2.618-6.98 6.98-.059 1.281-.073 1.689-.073 4.948 0 3.259.014 3.668.072 4.948.2 4.358 2.618 6.78 6.98 6.98 1.281.058 1.689.072 4.948.072 3.259 0 3.668-.014 4.948-.072 4.354-.2 6.782-2.618 6.979-6.98.059-1.28.073-1.689.073-4.948 0-3.259-.014-3.667-.072-4.947-.196-4.354-2.617-6.78-6.979-6.98-1.281-.059-1.69-.073-4.949-.073zm0 5.838c-3.403 0-6.162 2.759-6.162 6.162s2.759 6.163 6.162 6.163 6.162-2.759 6.162-6.163c0-3.403-2.759-6.162-6.162-6.162zm0 10.162c-2.209 0-4-1.79-4-4 0-2.209 1.791-4 4-4s4 1.791 4 4c0 2.21-1.791 4-4 4zm6.406-11.845c-.796 0-1.441.645-1.441 1.44s.645 1.44 1.441 1.44c.795 0 1.439-.645 1.439-1.44s-.644-1.44-1.439-1.44z"/></svg></a>
                    <a href="#"><svg viewBox="0 0 24 24"><path d="M19 0h-14c-2.761 0-5 2.239-5 5v14c0 2.761 2.239 5 5 5h14c2.762 0 5-2.239 5-5v-14c0-2.761-2.238-5-5-5zm-11 19h-3v-11h3v11zm-1.5-12.268c-.966 0-1.75-.79-1.75-1.764s.784-1.764 1.75-1.764 1.75.79 1.75 1.764-.783 1.764-1.75 1.764zm13.5 12.268h-3v-5.604c0-3.368-4-3.113-4 0v5.604h-3v-11h3v1.765c1.396-2.586 7-2.777 7 2.476v6.759z"/></svg></a>
                </div>
            </div>
            <div class="footer-column">
                <h4>Véhicules</h4>
                <ul>
                    <li><a href="#">BMW</a></li>
                    <li><a href="#">Mercedes-Benz</a></li>
                    <li><a href="#">Audi</a></li>
                    <li><a href="#">Porsche</a></li>
                    <li><a href="#">Range Rover</a></li>
                </ul>
            </div>
            <div class="footer-column">
                <h4>Services</h4>
                <ul>
                    <li><a href="#">Vente</a></li>
                    <li><a href="#">Reprise</a></li>
                    <li><a href="#">Financement</a></li>
                    <li><a href="#">Garantie</a></li>
                    <li><a href="#">Livraison</a></li>
                </ul>
            </div>
            <div class="footer-column">
                <h4>Informations</h4>
                <ul>
                    <li><a href="#">À propos</a></li>
                    <li><a href="#">Contact</a></li>
                    <li><a href="#">FAQ</a></li>
                    <li><a href="#">Mentions légales</a></li>
                </ul>
            </div>
        </div>
        <div class="footer-bottom">
            <p>&copy; 2024 AutoPrestige 77. Tous droits réservés.</p>
            <p>Site créé par <a href="{{ route('home') }}">Soufiane Simmou</a></p>
        </div>
    </footer>

    <!-- Back to Portfolio -->
    <a href="{{ route('projets') }}" class="portfolio-badge">
        <svg width="16" height="16" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"/></svg>
        Retour Portfolio
    </a>

    <script>
        // Preloader
        gsap.to('.preloader-progress', {
            width: '100%',
            duration: 2,
            ease: 'power2.inOut',
            onComplete: () => {
                gsap.to('.preloader', {
                    yPercent: -100,
                    duration: 0.8,
                    ease: 'power3.inOut'
                });
            }
        });

        // Custom Cursor
        const cursor = document.querySelector('.cursor');
        const cursorFollower = document.querySelector('.cursor-follower');

        document.addEventListener('mousemove', (e) => {
            gsap.to(cursor, { x: e.clientX - 10, y: e.clientY - 10, duration: 0.1 });
            gsap.to(cursorFollower, { x: e.clientX - 4, y: e.clientY - 4, duration: 0.3 });
        });

        // Nav scroll effect
        window.addEventListener('scroll', () => {
            const nav = document.querySelector('nav');
            if (window.scrollY > 100) {
                nav.classList.add('scrolled');
            } else {
                nav.classList.remove('scrolled');
            }
        });

        // Hero animations
        gsap.registerPlugin(ScrollTrigger);

        gsap.fromTo('.hero-content',
            { opacity: 0, x: -100, visibility: 'visible' },
            { opacity: 1, x: 0, duration: 1.5, delay: 2.2, ease: 'power3.out' }
        );

        gsap.fromTo('.hero-stats .hero-stat',
            { opacity: 0, x: 50, visibility: 'visible' },
            { opacity: 1, x: 0, stagger: 0.2, duration: 1, delay: 2.5, ease: 'power3.out' }
        );

        // Section animations
        gsap.utils.toArray('.section-header').forEach(header => {
            gsap.fromTo(header,
                { opacity: 0, y: 50, visibility: 'visible' },
                {
                    scrollTrigger: { trigger: header, start: 'top 80%' },
                    opacity: 1,
                    y: 0,
                    duration: 1
                }
            );
        });

        gsap.utils.toArray('.vehicle-card').forEach((card, i) => {
            gsap.fromTo(card,
                { opacity: 0, y: 80, visibility: 'visible' },
                {
                    scrollTrigger: { trigger: card, start: 'top 85%' },
                    opacity: 1,
                    y: 0,
                    duration: 0.8,
                    delay: i * 0.1
                }
            );
        });

        gsap.utils.toArray('.service-item').forEach((item, i) => {
            gsap.fromTo(item,
                { opacity: 0, x: -50, visibility: 'visible' },
                {
                    scrollTrigger: { trigger: item, start: 'top 85%' },
                    opacity: 1,
                    x: 0,
                    duration: 0.6,
                    delay: i * 0.1
                }
            );
        });

        gsap.utils.toArray('.why-item').forEach((item, i) => {
            gsap.fromTo(item,
                { opacity: 0, y: 50, visibility: 'visible' },
                {
                    scrollTrigger: { trigger: item, start: 'top 85%' },
                    opacity: 1,
                    y: 0,
                    duration: 0.6,
                    delay: i * 0.1
                }
            );
        });

        // Form submit
        function handleSubmit(e) {
            e.preventDefault();
            const btn = e.target.querySelector('.form-submit');
            const originalText = btn.textContent;
            btn.textContent = 'Envoi en cours...';
            btn.disabled = true;

            setTimeout(() => {
                btn.textContent = 'Message envoyé !';
                btn.style.background = '#22c55e';

                setTimeout(() => {
                    btn.textContent = originalText;
                    btn.style.background = '';
                    btn.disabled = false;
                    e.target.reset();
                }, 2000);
            }, 1500);
        }

        // Smooth scroll
        document.querySelectorAll('a[href^="#"]').forEach(anchor => {
            anchor.addEventListener('click', function(e) {
                e.preventDefault();
                const target = document.querySelector(this.getAttribute('href'));
                if (target) {
                    target.scrollIntoView({ behavior: 'smooth', block: 'start' });
                }
            });
        });
    </script>
</body>
</html>
