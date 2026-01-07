<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>L'Atelier Beauté | Salon de Coiffure Premium</title>
    <meta name="description" content="Découvrez notre salon de coiffure haut de gamme. Coupes tendances, colorations, soins capillaires et bien-être dans un cadre élégant.">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link href="https://fonts.googleapis.com/css2?family=Playfair+Display:wght@400;500;600;700&family=Montserrat:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <script src="https://cdnjs.cloudflare.com/ajax/libs/gsap/3.12.2/gsap.min.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/gsap/3.12.2/ScrollTrigger.min.js"></script>
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        :root {
            --pink: #e91e8c;
            --pink-light: #ff4da6;
            --pink-dark: #c4177a;
            --gold: #d4af37;
            --dark: #0d0d0d;
            --darker: #080808;
            --white: #ffffff;
            --gray: #9ca3af;
            --gradient: linear-gradient(135deg, #e91e8c 0%, #ff4da6 50%, #e91e8c 100%);
        }

        html {
            scroll-behavior: smooth;
        }

        body {
            font-family: 'Montserrat', sans-serif;
            background: var(--darker);
            color: var(--white);
            overflow-x: hidden;
        }

        /* Decorative Elements */
        .bg-glow {
            position: fixed;
            width: 600px;
            height: 600px;
            border-radius: 50%;
            background: radial-gradient(circle, rgba(233, 30, 140, 0.15) 0%, transparent 70%);
            pointer-events: none;
            z-index: 0;
        }

        .bg-glow-1 { top: -200px; left: -200px; }
        .bg-glow-2 { bottom: -200px; right: -200px; }

        /* Navigation */
        .navbar {
            position: fixed;
            top: 0;
            left: 0;
            right: 0;
            z-index: 1000;
            padding: 20px 60px;
            display: flex;
            justify-content: space-between;
            align-items: center;
            transition: all 0.4s ease;
        }

        .navbar.scrolled {
            background: rgba(8, 8, 8, 0.95);
            backdrop-filter: blur(20px);
            padding: 15px 60px;
            border-bottom: 1px solid rgba(233, 30, 140, 0.2);
        }

        .logo {
            display: flex;
            align-items: center;
            gap: 12px;
            text-decoration: none;
        }

        .logo-icon {
            width: 50px;
            height: 50px;
            background: var(--gradient);
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            position: relative;
        }

        .logo-icon::before {
            content: '';
            position: absolute;
            width: 20px;
            height: 3px;
            background: var(--dark);
            border-radius: 3px;
            transform: rotate(-45deg);
        }

        .logo-icon::after {
            content: '';
            position: absolute;
            width: 12px;
            height: 12px;
            border: 3px solid var(--dark);
            border-radius: 50%;
            margin-left: 8px;
            margin-top: -8px;
        }

        .logo-text {
            font-family: 'Playfair Display', serif;
            font-size: 1.5rem;
            color: var(--white);
            font-weight: 600;
        }

        .logo-text span {
            color: var(--pink);
        }

        .nav-menu {
            display: flex;
            gap: 40px;
            list-style: none;
        }

        .nav-menu a {
            color: var(--gray);
            text-decoration: none;
            font-size: 0.9rem;
            font-weight: 500;
            transition: all 0.3s ease;
            position: relative;
        }

        .nav-menu a::after {
            content: '';
            position: absolute;
            bottom: -8px;
            left: 50%;
            transform: translateX(-50%);
            width: 0;
            height: 2px;
            background: var(--pink);
            transition: width 0.3s ease;
        }

        .nav-menu a:hover {
            color: var(--white);
        }

        .nav-menu a:hover::after {
            width: 100%;
        }

        .nav-cta {
            background: var(--gradient);
            color: var(--white);
            padding: 14px 30px;
            border: none;
            border-radius: 50px;
            font-weight: 600;
            font-size: 0.9rem;
            cursor: pointer;
            transition: all 0.3s ease;
            text-decoration: none;
        }

        .nav-cta:hover {
            transform: translateY(-3px);
            box-shadow: 0 15px 40px rgba(233, 30, 140, 0.4);
        }

        /* Hero Section - Full Image Background with Overlay */
        .hero {
            min-height: 100vh;
            display: flex;
            flex-direction: column;
            align-items: center;
            justify-content: center;
            position: relative;
            overflow: hidden;
            background-image: url('/images/demo/salon-coiffure/hero.jpg');
            background-size: cover;
            background-position: center;
        }

        .hero::before {
            content: '';
            position: absolute;
            inset: 0;
            background: linear-gradient(135deg, rgba(8,8,8,0.92) 0%, rgba(8,8,8,0.75) 100%);
            z-index: 1;
        }

        .hero-content {
            position: relative;
            z-index: 10;
            text-align: center;
            max-width: 800px;
            padding: 0 40px;
        }

        .hero-badge {
            display: inline-flex;
            align-items: center;
            gap: 10px;
            background: rgba(233, 30, 140, 0.15);
            border: 1px solid rgba(233, 30, 140, 0.3);
            padding: 12px 24px;
            border-radius: 50px;
            font-size: 0.85rem;
            color: var(--pink);
            margin-bottom: 30px;
        }

        .hero-badge .sparkle {
            font-size: 1.1rem;
        }

        .hero h1 {
            font-family: 'Playfair Display', serif;
            font-size: clamp(2.8rem, 6vw, 5rem);
            line-height: 1.1;
            margin-bottom: 25px;
            font-weight: 600;
            color: var(--white);
        }

        .hero h1 span {
            background: var(--gradient);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            background-clip: text;
        }

        .hero-text {
            font-size: 1.15rem;
            color: var(--gray);
            line-height: 1.8;
            margin-bottom: 40px;
            max-width: 600px;
            margin-left: auto;
            margin-right: auto;
        }

        .hero-buttons {
            display: flex;
            gap: 20px;
            justify-content: center;
            flex-wrap: wrap;
            margin-bottom: 60px;
        }

        .btn-primary {
            background: var(--gradient);
            color: var(--white);
            padding: 18px 40px;
            border: none;
            border-radius: 50px;
            font-weight: 600;
            font-size: 0.95rem;
            cursor: pointer;
            text-decoration: none;
            display: inline-flex;
            align-items: center;
            gap: 10px;
            transition: all 0.3s ease;
        }

        .btn-primary:hover {
            transform: translateY(-5px);
            box-shadow: 0 20px 50px rgba(233, 30, 140, 0.4);
        }

        .btn-secondary {
            background: transparent;
            color: var(--white);
            padding: 18px 40px;
            border: 2px solid rgba(255,255,255,0.2);
            border-radius: 50px;
            font-weight: 500;
            font-size: 0.95rem;
            cursor: pointer;
            text-decoration: none;
            transition: all 0.3s ease;
        }

        .btn-secondary:hover {
            border-color: var(--pink);
            color: var(--pink);
        }

        /* Hero Stats */
        .hero-stats {
            display: flex;
            gap: 60px;
            justify-content: center;
            position: relative;
            z-index: 10;
        }

        .stat-item {
            text-align: center;
        }

        .stat-value {
            font-family: 'Playfair Display', serif;
            font-size: 3rem;
            color: var(--pink);
            line-height: 1;
            font-weight: 600;
        }

        .stat-label {
            font-size: 0.85rem;
            color: var(--gray);
            margin-top: 8px;
        }

        /* Services Section */
        .services-section {
            padding: 150px 60px;
            position: relative;
            z-index: 10;
        }

        .section-header {
            text-align: center;
            margin-bottom: 80px;
        }

        .section-tag {
            display: inline-block;
            background: rgba(233, 30, 140, 0.1);
            color: var(--pink);
            padding: 10px 25px;
            border-radius: 50px;
            font-size: 0.85rem;
            font-weight: 600;
            text-transform: uppercase;
            letter-spacing: 3px;
            margin-bottom: 20px;
        }

        .section-title {
            font-family: 'Playfair Display', serif;
            font-size: clamp(2.5rem, 5vw, 4rem);
            line-height: 1.2;
            margin-bottom: 20px;
        }

        .section-title span {
            color: var(--pink);
        }

        .section-desc {
            color: var(--gray);
            font-size: 1.1rem;
            max-width: 600px;
            margin: 0 auto;
        }

        .services-grid {
            display: grid;
            grid-template-columns: repeat(4, 1fr);
            gap: 30px;
            max-width: 1400px;
            margin: 0 auto;
        }

        .service-card {
            background: linear-gradient(180deg, rgba(255,255,255,0.05) 0%, transparent 100%);
            border: 1px solid rgba(255,255,255,0.08);
            border-radius: 25px;
            padding: 40px 30px;
            text-align: center;
            position: relative;
            overflow: hidden;
            transition: all 0.4s ease;
        }

        .service-card::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            right: 0;
            height: 3px;
            background: var(--gradient);
            transform: scaleX(0);
            transition: transform 0.4s ease;
        }

        .service-card:hover::before {
            transform: scaleX(1);
        }

        .service-card:hover {
            transform: translateY(-10px);
            border-color: rgba(233, 30, 140, 0.3);
            box-shadow: 0 30px 60px rgba(0,0,0,0.3);
        }

        .service-icon {
            width: 80px;
            height: 80px;
            margin: 0 auto 25px;
            background: rgba(233, 30, 140, 0.1);
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            transition: all 0.3s ease;
        }

        .service-card:hover .service-icon {
            background: var(--gradient);
            transform: scale(1.1);
        }

        .service-icon svg {
            width: 36px;
            height: 36px;
            stroke: var(--pink);
            transition: stroke 0.3s ease;
        }

        .service-card:hover .service-icon svg {
            stroke: var(--white);
        }

        .service-title {
            font-family: 'Playfair Display', serif;
            font-size: 1.5rem;
            margin-bottom: 15px;
        }

        .service-desc {
            color: var(--gray);
            font-size: 0.95rem;
            line-height: 1.7;
            margin-bottom: 20px;
        }

        .service-price {
            font-family: 'Playfair Display', serif;
            font-size: 1.8rem;
            color: var(--pink);
        }

        .service-price span {
            font-family: 'Montserrat', sans-serif;
            font-size: 0.85rem;
            color: var(--gray);
        }

        /* Gallery Section */
        .gallery-section {
            padding: 100px 60px 150px;
            background: linear-gradient(180deg, var(--darker) 0%, var(--dark) 100%);
            position: relative;
            z-index: 10;
        }

        .gallery-grid {
            display: grid;
            grid-template-columns: repeat(4, 1fr);
            grid-template-rows: repeat(2, 300px);
            gap: 20px;
            max-width: 1400px;
            margin: 0 auto;
        }

        .gallery-item {
            position: relative;
            border-radius: 20px;
            overflow: hidden;
            cursor: pointer;
        }

        .gallery-item:nth-child(1) {
            grid-column: span 2;
            grid-row: span 2;
        }

        .gallery-item img {
            width: 100%;
            height: 100%;
            object-fit: cover;
            transition: transform 0.5s ease;
        }

        .gallery-item:hover img {
            transform: scale(1.1);
        }

        .gallery-overlay {
            position: absolute;
            inset: 0;
            background: linear-gradient(to top, rgba(233, 30, 140, 0.8) 0%, transparent 60%);
            opacity: 0;
            transition: opacity 0.3s ease;
            display: flex;
            align-items: flex-end;
            padding: 30px;
        }

        .gallery-item:hover .gallery-overlay {
            opacity: 1;
        }

        .gallery-overlay span {
            font-family: 'Playfair Display', serif;
            font-size: 1.3rem;
            color: var(--white);
        }

        /* Team Section */
        .team-section {
            padding: 150px 60px;
            position: relative;
            z-index: 10;
        }

        .team-grid {
            display: grid;
            grid-template-columns: repeat(3, 1fr);
            gap: 40px;
            max-width: 1200px;
            margin: 0 auto;
        }

        .team-card {
            text-align: center;
        }

        .team-photo {
            position: relative;
            width: 280px;
            height: 350px;
            margin: 0 auto 30px;
            border-radius: 200px 200px 30px 30px;
            overflow: hidden;
        }

        .team-photo img {
            width: 100%;
            height: 100%;
            object-fit: cover;
            transition: transform 0.5s ease;
        }

        .team-card:hover .team-photo img {
            transform: scale(1.1);
        }

        .team-photo::after {
            content: '';
            position: absolute;
            inset: 0;
            border: 3px solid var(--pink);
            border-radius: 200px 200px 30px 30px;
            opacity: 0;
            transition: opacity 0.3s ease;
        }

        .team-card:hover .team-photo::after {
            opacity: 1;
        }

        .team-name {
            font-family: 'Playfair Display', serif;
            font-size: 1.6rem;
            margin-bottom: 8px;
        }

        .team-role {
            color: var(--pink);
            font-size: 0.95rem;
            font-weight: 500;
            margin-bottom: 15px;
        }

        .team-bio {
            color: var(--gray);
            font-size: 0.9rem;
            line-height: 1.7;
            max-width: 280px;
            margin: 0 auto;
        }

        /* Testimonials Section */
        .testimonials-section {
            padding: 150px 60px;
            background: var(--dark);
            position: relative;
            z-index: 10;
            overflow: hidden;
        }

        .testimonials-section::before {
            content: '"';
            position: absolute;
            top: 100px;
            left: 80px;
            font-family: 'Playfair Display', serif;
            font-size: 40rem;
            color: rgba(233, 30, 140, 0.05);
            line-height: 1;
            pointer-events: none;
        }

        .testimonials-grid {
            display: grid;
            grid-template-columns: repeat(3, 1fr);
            gap: 30px;
            max-width: 1300px;
            margin: 0 auto;
        }

        .testimonial-card {
            background: rgba(255,255,255,0.03);
            border: 1px solid rgba(255,255,255,0.08);
            border-radius: 25px;
            padding: 40px;
            position: relative;
            transition: all 0.3s ease;
        }

        .testimonial-card:hover {
            border-color: rgba(233, 30, 140, 0.3);
            transform: translateY(-5px);
        }

        .testimonial-stars {
            display: flex;
            gap: 5px;
            margin-bottom: 25px;
        }

        .testimonial-stars svg {
            width: 20px;
            height: 20px;
            fill: var(--pink);
        }

        .testimonial-text {
            color: rgba(255,255,255,0.9);
            font-size: 1.05rem;
            line-height: 1.8;
            font-style: italic;
            margin-bottom: 30px;
        }

        .testimonial-author {
            display: flex;
            align-items: center;
            gap: 15px;
        }

        .testimonial-avatar {
            width: 55px;
            height: 55px;
            border-radius: 50%;
            object-fit: cover;
            border: 2px solid var(--pink);
        }

        .author-name {
            font-family: 'Playfair Display', serif;
            font-size: 1.1rem;
            margin-bottom: 3px;
        }

        .author-service {
            color: var(--gray);
            font-size: 0.85rem;
        }

        /* Booking Section */
        .booking-section {
            padding: 150px 60px;
            position: relative;
            z-index: 10;
        }

        .booking-wrapper {
            max-width: 1200px;
            margin: 0 auto;
            display: grid;
            grid-template-columns: 1fr 1.2fr;
            gap: 80px;
            align-items: center;
        }

        .booking-info h2 {
            font-family: 'Playfair Display', serif;
            font-size: clamp(2.5rem, 4vw, 3.5rem);
            line-height: 1.2;
            margin-bottom: 25px;
        }

        .booking-info h2 span {
            color: var(--pink);
        }

        .booking-info > p {
            color: var(--gray);
            font-size: 1.1rem;
            line-height: 1.8;
            margin-bottom: 40px;
        }

        .booking-features {
            display: flex;
            flex-direction: column;
            gap: 20px;
        }

        .booking-feature {
            display: flex;
            align-items: center;
            gap: 20px;
        }

        .booking-feature-icon {
            width: 55px;
            height: 55px;
            background: rgba(233, 30, 140, 0.1);
            border-radius: 15px;
            display: flex;
            align-items: center;
            justify-content: center;
            flex-shrink: 0;
        }

        .booking-feature-icon svg {
            width: 26px;
            height: 26px;
            stroke: var(--pink);
        }

        .booking-feature h4 {
            font-size: 1.1rem;
            margin-bottom: 5px;
        }

        .booking-feature p {
            color: var(--gray);
            font-size: 0.9rem;
        }

        .booking-form {
            background: rgba(255,255,255,0.03);
            border: 1px solid rgba(255,255,255,0.08);
            border-radius: 30px;
            padding: 50px;
        }

        .form-group {
            margin-bottom: 25px;
        }

        .form-group label {
            display: block;
            font-size: 0.9rem;
            font-weight: 500;
            margin-bottom: 10px;
            color: var(--gray);
        }

        .form-group input,
        .form-group select,
        .form-group textarea {
            width: 100%;
            padding: 18px 20px;
            background: rgba(255,255,255,0.05);
            border: 1px solid rgba(255,255,255,0.1);
            border-radius: 15px;
            color: var(--white);
            font-family: inherit;
            font-size: 1rem;
            transition: all 0.3s ease;
        }

        .form-group input:focus,
        .form-group select:focus,
        .form-group textarea:focus {
            outline: none;
            border-color: var(--pink);
            box-shadow: 0 0 0 3px rgba(233, 30, 140, 0.1);
        }

        .form-group select option {
            background: var(--dark);
        }

        .form-row {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 20px;
        }

        .form-submit {
            width: 100%;
            background: var(--gradient);
            color: var(--white);
            padding: 20px;
            border: none;
            border-radius: 15px;
            font-weight: 600;
            font-size: 1rem;
            cursor: pointer;
            transition: all 0.3s ease;
        }

        .form-submit:hover {
            transform: translateY(-3px);
            box-shadow: 0 20px 40px rgba(233, 30, 140, 0.3);
        }

        /* Footer */
        footer {
            background: var(--dark);
            border-top: 1px solid rgba(255,255,255,0.08);
            padding: 80px 60px 40px;
            position: relative;
            z-index: 10;
        }

        .footer-content {
            max-width: 1400px;
            margin: 0 auto;
            display: grid;
            grid-template-columns: 2fr 1fr 1fr 1fr;
            gap: 60px;
            margin-bottom: 60px;
        }

        .footer-brand p {
            color: var(--gray);
            font-size: 0.95rem;
            line-height: 1.8;
            margin: 20px 0 25px;
        }

        .footer-social {
            display: flex;
            gap: 12px;
        }

        .footer-social a {
            width: 45px;
            height: 45px;
            background: rgba(255,255,255,0.05);
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            transition: all 0.3s ease;
        }

        .footer-social a:hover {
            background: var(--pink);
        }

        .footer-social a svg {
            width: 20px;
            height: 20px;
            fill: var(--white);
        }

        .footer-column h4 {
            font-family: 'Playfair Display', serif;
            font-size: 1.2rem;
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
            color: var(--pink);
        }

        .footer-bottom {
            display: flex;
            justify-content: space-between;
            align-items: center;
            padding-top: 40px;
            border-top: 1px solid rgba(255,255,255,0.08);
        }

        .footer-bottom p {
            color: var(--gray);
            font-size: 0.9rem;
        }

        .footer-bottom a {
            color: var(--pink);
            text-decoration: none;
        }

        /* Back to Portfolio Badge */
        .portfolio-badge {
            position: fixed;
            bottom: 30px;
            right: 30px;
            background: var(--gradient);
            color: var(--white);
            padding: 15px 25px;
            border-radius: 50px;
            font-size: 0.85rem;
            font-weight: 600;
            text-decoration: none;
            z-index: 1000;
            display: flex;
            align-items: center;
            gap: 10px;
            transition: all 0.3s ease;
        }

        .portfolio-badge:hover {
            transform: translateY(-5px);
            box-shadow: 0 20px 40px rgba(233, 30, 140, 0.4);
        }

        /* Animations */
        .hero-badge, .hero h1, .hero-text, .hero-buttons, .hero-stats,
        .stat-item, .section-header, .service-card, .gallery-item,
        .team-card, .testimonial-card {
            visibility: hidden;
        }

        /* Responsive */
        @media (max-width: 1200px) {
            .services-grid {
                grid-template-columns: repeat(2, 1fr);
                gap: 25px;
            }
            .gallery-grid {
                grid-template-columns: repeat(2, 1fr);
                grid-template-rows: auto;
            }
            .gallery-item:nth-child(1) {
                grid-column: span 2;
            }
        }

        @media (max-width: 1024px) {
            /* Navbar tablette */
            .navbar {
                padding: 18px 40px;
            }
            .navbar.scrolled {
                padding: 14px 40px;
            }
            .logo-icon {
                width: 45px;
                height: 45px;
            }
            .logo-text {
                font-size: 1.3rem;
            }
            .nav-menu {
                gap: 25px;
            }
            .nav-menu a {
                font-size: 0.85rem;
            }
            .nav-cta {
                padding: 12px 24px;
                font-size: 0.85rem;
            }

            /* Hero tablette */
            .hero {
                min-height: 90vh;
            }
            .hero-content {
                padding: 0 30px;
            }
            .hero-badge {
                padding: 10px 20px;
                font-size: 0.8rem;
            }
            .hero-text {
                font-size: 1.05rem;
            }
            .btn-primary,
            .btn-secondary {
                padding: 16px 32px;
                font-size: 0.9rem;
            }
            .hero-stats {
                flex-wrap: wrap;
                gap: 40px;
            }
            .stat-value {
                font-size: 2.5rem;
            }
            .stat-label {
                font-size: 0.8rem;
            }

            /* Sections tablette */
            .services-section,
            .team-section,
            .testimonials-section,
            .booking-section {
                padding: 100px 40px;
            }
            .gallery-section {
                padding: 80px 40px 100px;
            }
            .section-tag {
                font-size: 0.8rem;
                padding: 8px 20px;
                letter-spacing: 2px;
            }
            .section-desc {
                font-size: 1.05rem;
            }

            /* Grilles tablette */
            .team-grid,
            .testimonials-grid {
                grid-template-columns: repeat(2, 1fr);
                gap: 35px;
            }
            .booking-wrapper {
                grid-template-columns: 1fr;
                gap: 60px;
            }
            .booking-form {
                padding: 40px;
            }

            /* Footer tablette */
            .footer-content {
                grid-template-columns: 1fr 1fr;
                gap: 50px;
            }
            footer {
                padding: 60px 40px 30px;
            }
        }

        @media (max-width: 768px) {
            /* Navbar mobile */
            .navbar {
                padding: 12px 20px;
            }
            .navbar.scrolled {
                padding: 10px 20px;
            }
            .logo-icon {
                width: 38px;
                height: 38px;
            }
            .logo-icon::before {
                width: 16px;
                height: 2.5px;
            }
            .logo-icon::after {
                width: 10px;
                height: 10px;
                border-width: 2.5px;
                margin-left: 6px;
                margin-top: -6px;
            }
            .logo-text {
                font-size: 1.1rem;
            }
            .nav-menu {
                display: none;
            }
            .nav-cta {
                padding: 10px 18px;
                font-size: 0.75rem;
            }

            /* Hero mobile */
            .hero {
                min-height: 100vh;
                padding: 80px 0 40px;
            }
            .hero-content {
                padding: 0 20px;
            }
            .hero-badge {
                padding: 8px 16px;
                font-size: 0.75rem;
                gap: 8px;
                margin-bottom: 20px;
            }
            .hero-badge .sparkle {
                font-size: 1rem;
            }
            .hero h1 {
                font-size: clamp(2rem, 8vw, 2.5rem);
                margin-bottom: 20px;
            }
            .hero-text {
                font-size: 0.95rem;
                line-height: 1.6;
                margin-bottom: 30px;
            }
            .hero-buttons {
                gap: 12px;
                margin-bottom: 50px;
            }
            .btn-primary,
            .btn-secondary {
                padding: 14px 24px;
                font-size: 0.85rem;
                width: 100%;
                justify-content: center;
            }
            .hero-stats {
                flex-direction: column;
                gap: 30px;
            }
            .stat-value {
                font-size: 2.2rem;
            }
            .stat-label {
                font-size: 0.8rem;
            }

            /* Background glow mobile */
            .bg-glow {
                width: 400px;
                height: 400px;
            }
            .bg-glow-1 { top: -150px; left: -150px; }
            .bg-glow-2 { bottom: -150px; right: -150px; }

            /* Sections mobile */
            .services-section {
                padding: 80px 20px;
            }
            .gallery-section {
                padding: 60px 20px 80px;
            }
            .team-section,
            .testimonials-section {
                padding: 80px 20px;
            }
            .booking-section {
                padding: 80px 20px;
            }
            .section-header {
                margin-bottom: 50px;
            }
            .section-tag {
                font-size: 0.7rem;
                padding: 8px 18px;
                letter-spacing: 2px;
                margin-bottom: 15px;
            }
            .section-title {
                font-size: clamp(1.8rem, 7vw, 2.5rem);
                margin-bottom: 15px;
            }
            .section-desc {
                font-size: 0.95rem;
                line-height: 1.6;
            }

            /* Services mobile */
            .services-grid {
                grid-template-columns: 1fr;
                gap: 20px;
            }
            .service-card {
                padding: 30px 25px;
            }
            .service-icon {
                width: 70px;
                height: 70px;
                margin-bottom: 20px;
            }
            .service-icon svg {
                width: 32px;
                height: 32px;
            }
            .service-title {
                font-size: 1.3rem;
                margin-bottom: 12px;
            }
            .service-desc {
                font-size: 0.9rem;
                margin-bottom: 15px;
            }
            .service-price {
                font-size: 1.6rem;
            }
            .service-price span {
                font-size: 0.8rem;
            }

            /* Gallery mobile */
            .gallery-grid {
                grid-template-columns: 1fr;
                grid-template-rows: auto;
                gap: 15px;
            }
            .gallery-item:nth-child(1) {
                grid-column: span 1;
                grid-row: span 1;
            }
            .gallery-grid {
                grid-template-rows: repeat(5, 250px);
            }
            .gallery-overlay {
                padding: 20px;
            }
            .gallery-overlay span {
                font-size: 1.1rem;
            }

            /* Team mobile */
            .team-grid {
                grid-template-columns: 1fr;
                gap: 40px;
            }
            .team-photo {
                width: 240px;
                height: 300px;
                margin-bottom: 25px;
            }
            .team-name {
                font-size: 1.4rem;
                margin-bottom: 6px;
            }
            .team-role {
                font-size: 0.9rem;
                margin-bottom: 12px;
            }
            .team-bio {
                font-size: 0.85rem;
                max-width: 100%;
            }

            /* Testimonials mobile */
            .testimonials-section::before {
                font-size: 20rem;
                top: 50px;
                left: 20px;
            }
            .testimonials-grid {
                grid-template-columns: 1fr;
                gap: 25px;
            }
            .testimonial-card {
                padding: 30px 25px;
            }
            .testimonial-stars {
                gap: 4px;
                margin-bottom: 20px;
            }
            .testimonial-stars svg {
                width: 18px;
                height: 18px;
            }
            .testimonial-text {
                font-size: 0.95rem;
                line-height: 1.7;
                margin-bottom: 25px;
            }
            .testimonial-avatar {
                width: 50px;
                height: 50px;
            }
            .author-name {
                font-size: 1rem;
            }
            .author-service {
                font-size: 0.8rem;
            }

            /* Booking mobile */
            .booking-wrapper {
                gap: 50px;
            }
            .booking-info h2 {
                font-size: clamp(1.8rem, 7vw, 2.5rem);
                margin-bottom: 20px;
            }
            .booking-info > p {
                font-size: 1rem;
                margin-bottom: 30px;
            }
            .booking-features {
                gap: 18px;
            }
            .booking-feature {
                gap: 15px;
            }
            .booking-feature-icon {
                width: 50px;
                height: 50px;
            }
            .booking-feature-icon svg {
                width: 24px;
                height: 24px;
            }
            .booking-feature h4 {
                font-size: 1rem;
                margin-bottom: 4px;
            }
            .booking-feature p {
                font-size: 0.85rem;
            }
            .booking-form {
                padding: 30px 20px;
                border-radius: 25px;
            }
            .form-group {
                margin-bottom: 20px;
            }
            .form-group label {
                font-size: 0.85rem;
                margin-bottom: 8px;
            }
            .form-group input,
            .form-group select,
            .form-group textarea {
                padding: 14px 16px;
                font-size: 0.95rem;
                border-radius: 12px;
            }
            .form-row {
                grid-template-columns: 1fr;
                gap: 20px;
            }
            .form-submit {
                padding: 16px;
                font-size: 0.95rem;
                border-radius: 12px;
            }

            /* Footer mobile */
            .footer-content {
                grid-template-columns: 1fr;
                gap: 40px;
                margin-bottom: 50px;
            }
            footer {
                padding: 60px 20px 30px;
            }
            .footer-brand p {
                font-size: 0.9rem;
                margin: 15px 0 20px;
            }
            .footer-social a {
                width: 42px;
                height: 42px;
            }
            .footer-social a svg {
                width: 18px;
                height: 18px;
            }
            .footer-column h4 {
                font-size: 1.1rem;
                margin-bottom: 20px;
            }
            .footer-column ul li {
                margin-bottom: 12px;
            }
            .footer-column ul a {
                font-size: 0.9rem;
            }
            .footer-bottom {
                flex-direction: column;
                gap: 12px;
                text-align: center;
                padding-top: 30px;
            }
            .footer-bottom p {
                font-size: 0.85rem;
            }

            /* Portfolio badge mobile */
            .portfolio-badge {
                bottom: 20px;
                right: 20px;
                padding: 12px 20px;
                font-size: 0.8rem;
                gap: 8px;
            }
        }

        @media (max-width: 480px) {
            /* Navbar petit mobile */
            .navbar {
                padding: 10px 15px;
            }
            .navbar.scrolled {
                padding: 8px 15px;
            }
            .logo-icon {
                width: 35px;
                height: 35px;
            }
            .logo-text {
                font-size: 1rem;
            }
            .nav-cta {
                padding: 8px 14px;
                font-size: 0.7rem;
            }

            /* Hero petit mobile */
            .hero-badge {
                padding: 6px 14px;
                font-size: 0.7rem;
            }
            .hero h1 {
                font-size: clamp(1.75rem, 9vw, 2rem);
                margin-bottom: 15px;
            }
            .hero-text {
                font-size: 0.9rem;
                margin-bottom: 25px;
            }
            .hero-buttons {
                gap: 10px;
                margin-bottom: 40px;
            }
            .btn-primary,
            .btn-secondary {
                padding: 12px 20px;
                font-size: 0.8rem;
            }
            .stat-value {
                font-size: 2rem;
            }
            .stat-label {
                font-size: 0.75rem;
            }

            /* Background glow petit mobile */
            .bg-glow {
                width: 300px;
                height: 300px;
            }

            /* Sections petit mobile */
            .services-section,
            .gallery-section,
            .team-section,
            .testimonials-section,
            .booking-section {
                padding: 60px 15px;
            }
            .section-header {
                margin-bottom: 40px;
            }
            .section-tag {
                font-size: 0.65rem;
                padding: 6px 15px;
            }
            .section-title {
                font-size: clamp(1.6rem, 8vw, 2rem);
            }
            .section-desc {
                font-size: 0.9rem;
            }

            /* Services petit mobile */
            .service-card {
                padding: 25px 20px;
            }
            .service-icon {
                width: 60px;
                height: 60px;
            }
            .service-icon svg {
                width: 28px;
                height: 28px;
            }
            .service-title {
                font-size: 1.2rem;
            }
            .service-desc {
                font-size: 0.85rem;
            }
            .service-price {
                font-size: 1.4rem;
            }

            /* Gallery petit mobile */
            .gallery-grid {
                grid-template-rows: repeat(5, 220px);
                gap: 12px;
            }
            .gallery-overlay {
                padding: 15px;
            }
            .gallery-overlay span {
                font-size: 1rem;
            }

            /* Team petit mobile */
            .team-photo {
                width: 200px;
                height: 260px;
            }
            .team-name {
                font-size: 1.3rem;
            }
            .team-role {
                font-size: 0.85rem;
            }
            .team-bio {
                font-size: 0.8rem;
            }

            /* Testimonials petit mobile */
            .testimonials-section::before {
                font-size: 15rem;
                top: 30px;
                left: 10px;
            }
            .testimonial-card {
                padding: 25px 20px;
            }
            .testimonial-text {
                font-size: 0.9rem;
            }
            .testimonial-avatar {
                width: 45px;
                height: 45px;
            }
            .author-name {
                font-size: 0.95rem;
            }

            /* Booking petit mobile */
            .booking-form {
                padding: 25px 18px;
            }
            .form-group input,
            .form-group select,
            .form-group textarea {
                padding: 12px 14px;
                font-size: 0.9rem;
            }

            /* Footer petit mobile */
            footer {
                padding: 50px 15px 25px;
            }
            .footer-content {
                gap: 35px;
                margin-bottom: 40px;
            }
            .footer-social a {
                width: 40px;
                height: 40px;
            }

            /* Portfolio badge petit mobile */
            .portfolio-badge {
                bottom: 15px;
                right: 15px;
                padding: 10px 16px;
                font-size: 0.75rem;
            }
        }
    </style>
</head>
<body>
    <div class="bg-glow bg-glow-1"></div>
    <div class="bg-glow bg-glow-2"></div>

    <!-- Navigation -->
    <nav class="navbar">
        <a href="#" class="logo">
            <div class="logo-icon"></div>
            <span class="logo-text">L'Atelier <span>Beauté</span></span>
        </a>
        <ul class="nav-menu">
            <li><a href="#services">Services</a></li>
            <li><a href="#galerie">Galerie</a></li>
            <li><a href="#equipe">Équipe</a></li>
            <li><a href="#avis">Avis</a></li>
            <li><a href="#rdv">Contact</a></li>
        </ul>
        <a href="#rdv" class="nav-cta">Prendre RDV</a>
    </nav>

    <!-- Hero Section -->
    <section class="hero">
        <div class="hero-content">
            <div class="hero-badge">
                <span class="sparkle">&#10024;</span>
                Salon Premium depuis 2010
            </div>
            <h1>Révélez votre <span>beauté</span> naturelle</h1>
            <p class="hero-text">Un espace dédié à votre bien-être où nos experts subliment votre chevelure avec passion et créativité. Découvrez une expérience coiffure unique.</p>
            <div class="hero-buttons">
                <a href="#rdv" class="btn-primary">
                    Réserver maintenant
                    <svg width="20" height="20" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 8l4 4m0 0l-4 4m4-4H3"/></svg>
                </a>
                <a href="#services" class="btn-secondary">Découvrir nos soins</a>
            </div>
        </div>
        <div class="hero-stats">
            <div class="stat-item">
                <div class="stat-value">14+</div>
                <div class="stat-label">Années d'expérience</div>
            </div>
            <div class="stat-item">
                <div class="stat-value">5K+</div>
                <div class="stat-label">Clientes satisfaites</div>
            </div>
            <div class="stat-item">
                <div class="stat-value">98%</div>
                <div class="stat-label">Satisfaction</div>
            </div>
        </div>
    </section>

    <!-- Services Section -->
    <section class="services-section" id="services">
        <div class="section-header">
            <span class="section-tag">Nos Prestations</span>
            <h2 class="section-title">Des soins d'<span>exception</span></h2>
            <p class="section-desc">Chaque prestation est réalisée avec des produits haut de gamme pour sublimer votre chevelure.</p>
        </div>

        <div class="services-grid">
            <div class="service-card">
                <div class="service-icon">
                    <svg fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M14.121 14.121L19 19m-7-7l7-7m-7 7l-2.879 2.879M12 12L9.121 9.121m0 5.758a3 3 0 10-4.243-4.243 3 3 0 004.243 4.243z"/></svg>
                </div>
                <h3 class="service-title">Coupe & Coiffage</h3>
                <p class="service-desc">Coupe personnalisée selon la morphologie de votre visage et votre style de vie.</p>
                <div class="service-price">45€ <span>et plus</span></div>
            </div>

            <div class="service-card">
                <div class="service-icon">
                    <svg fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 21a4 4 0 01-4-4V5a2 2 0 012-2h4a2 2 0 012 2v12a4 4 0 01-4 4zm0 0h12a2 2 0 002-2v-4a2 2 0 00-2-2h-2.343M11 7.343l1.657-1.657a2 2 0 012.828 0l2.829 2.829a2 2 0 010 2.828l-8.486 8.485M7 17h.01"/></svg>
                </div>
                <h3 class="service-title">Coloration</h3>
                <p class="service-desc">Balayage, mèches, couleur complète avec des produits sans ammoniaque.</p>
                <div class="service-price">75€ <span>et plus</span></div>
            </div>

            <div class="service-card">
                <div class="service-icon">
                    <svg fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9.663 17h4.673M12 3v1m6.364 1.636l-.707.707M21 12h-1M4 12H3m3.343-5.657l-.707-.707m2.828 9.9a5 5 0 117.072 0l-.548.547A3.374 3.374 0 0014 18.469V19a2 2 0 11-4 0v-.531c0-.895-.356-1.754-.988-2.386l-.548-.547z"/></svg>
                </div>
                <h3 class="service-title">Soins Capillaires</h3>
                <p class="service-desc">Soins profonds, kératine, reconstruction pour cheveux abîmés ou fragilisés.</p>
                <div class="service-price">55€ <span>et plus</span></div>
            </div>

            <div class="service-card">
                <div class="service-icon">
                    <svg fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 3v4M3 5h4M6 17v4m-2-2h4m5-16l2.286 6.857L21 12l-5.714 2.143L13 21l-2.286-6.857L5 12l5.714-2.143L13 3z"/></svg>
                </div>
                <h3 class="service-title">Coiffure Événement</h3>
                <p class="service-desc">Chignon, tresse, coiffure de mariée pour vos moments exceptionnels.</p>
                <div class="service-price">90€ <span>et plus</span></div>
            </div>
        </div>
    </section>

    <!-- Gallery Section -->
    <section class="gallery-section" id="galerie">
        <div class="section-header">
            <span class="section-tag">Notre Galerie</span>
            <h2 class="section-title">Nos <span>créations</span></h2>
            <p class="section-desc">Découvrez quelques-unes de nos réalisations et laissez-vous inspirer.</p>
        </div>

        <div class="gallery-grid">
            <div class="gallery-item">
                <img src="{{ asset('images/demo/salon-coiffure/gallery/1.jpg') }}" alt="Création coiffure">
                <div class="gallery-overlay"><span>Balayage Caramel</span></div>
            </div>
            <div class="gallery-item">
                <img src="{{ asset('images/demo/salon-coiffure/gallery/2.jpg') }}" alt="Création coiffure">
                <div class="gallery-overlay"><span>Coupe Moderne</span></div>
            </div>
            <div class="gallery-item">
                <img src="{{ asset('images/demo/salon-coiffure/gallery/3.jpg') }}" alt="Création coiffure">
                <div class="gallery-overlay"><span>Blond Platine</span></div>
            </div>
            <div class="gallery-item">
                <img src="{{ asset('images/demo/salon-coiffure/gallery/4.jpg') }}" alt="Création coiffure">
                <div class="gallery-overlay"><span>Chignon Mariée</span></div>
            </div>
            <div class="gallery-item">
                <img src="{{ asset('images/demo/salon-coiffure/gallery/5.jpg') }}" alt="Création coiffure">
                <div class="gallery-overlay"><span>Ombré Hair</span></div>
            </div>
        </div>
    </section>

    <!-- Team Section -->
    <section class="team-section" id="equipe">
        <div class="section-header">
            <span class="section-tag">Notre Équipe</span>
            <h2 class="section-title">Des experts <span>passionnés</span></h2>
            <p class="section-desc">Une équipe de professionnels dédiés à votre beauté et votre bien-être.</p>
        </div>

        <div class="team-grid">
            <div class="team-card">
                <div class="team-photo">
                    <img src="{{ asset('images/demo/salon-coiffure/team/1.jpg') }}" alt="Sophie Martin">
                </div>
                <h3 class="team-name">Sophie Martin</h3>
                <p class="team-role">Fondatrice & Directrice Artistique</p>
                <p class="team-bio">15 ans d'expérience, formée à Paris. Spécialiste des coupes créatives et des colorations tendance.</p>
            </div>

            <div class="team-card">
                <div class="team-photo">
                    <img src="{{ asset('images/demo/salon-coiffure/team/2.jpg') }}" alt="Julie Dubois">
                </div>
                <h3 class="team-name">Julie Dubois</h3>
                <p class="team-role">Coloriste Expert</p>
                <p class="team-bio">Certifiée L'Oréal Professionnel. Experte en balayage et techniques de coloration avancées.</p>
            </div>

            <div class="team-card">
                <div class="team-photo">
                    <img src="{{ asset('images/demo/salon-coiffure/team/3.jpg') }}" alt="Emma Laurent">
                </div>
                <h3 class="team-name">Emma Laurent</h3>
                <p class="team-role">Styliste Coiffeuse</p>
                <p class="team-bio">Spécialiste des coiffures événementielles et chignons de mariée. Passionnée par son métier.</p>
            </div>
        </div>
    </section>

    <!-- Testimonials Section -->
    <section class="testimonials-section" id="avis">
        <div class="section-header">
            <span class="section-tag">Témoignages</span>
            <h2 class="section-title">Ce qu'elles <span>disent</span></h2>
            <p class="section-desc">La satisfaction de nos clientes est notre plus belle récompense.</p>
        </div>

        <div class="testimonials-grid">
            <div class="testimonial-card">
                <div class="testimonial-stars">
                    <svg viewBox="0 0 24 24"><path d="M12 2l3.09 6.26L22 9.27l-5 4.87 1.18 6.88L12 17.77l-6.18 3.25L7 14.14 2 9.27l6.91-1.01L12 2z"/></svg>
                    <svg viewBox="0 0 24 24"><path d="M12 2l3.09 6.26L22 9.27l-5 4.87 1.18 6.88L12 17.77l-6.18 3.25L7 14.14 2 9.27l6.91-1.01L12 2z"/></svg>
                    <svg viewBox="0 0 24 24"><path d="M12 2l3.09 6.26L22 9.27l-5 4.87 1.18 6.88L12 17.77l-6.18 3.25L7 14.14 2 9.27l6.91-1.01L12 2z"/></svg>
                    <svg viewBox="0 0 24 24"><path d="M12 2l3.09 6.26L22 9.27l-5 4.87 1.18 6.88L12 17.77l-6.18 3.25L7 14.14 2 9.27l6.91-1.01L12 2z"/></svg>
                    <svg viewBox="0 0 24 24"><path d="M12 2l3.09 6.26L22 9.27l-5 4.87 1.18 6.88L12 17.77l-6.18 3.25L7 14.14 2 9.27l6.91-1.01L12 2z"/></svg>
                </div>
                <p class="testimonial-text">"Je suis cliente depuis 5 ans et je ne changerais pour rien au monde. Sophie comprend exactement ce que je veux et le résultat est toujours parfait."</p>
                <div class="testimonial-author">
                    <img src="{{ asset('images/demo/salon-coiffure/testimonials/1.jpg') }}" alt="Marie" class="testimonial-avatar">
                    <div>
                        <div class="author-name">Marie Leroy</div>
                        <div class="author-service">Balayage & Coupe</div>
                    </div>
                </div>
            </div>

            <div class="testimonial-card">
                <div class="testimonial-stars">
                    <svg viewBox="0 0 24 24"><path d="M12 2l3.09 6.26L22 9.27l-5 4.87 1.18 6.88L12 17.77l-6.18 3.25L7 14.14 2 9.27l6.91-1.01L12 2z"/></svg>
                    <svg viewBox="0 0 24 24"><path d="M12 2l3.09 6.26L22 9.27l-5 4.87 1.18 6.88L12 17.77l-6.18 3.25L7 14.14 2 9.27l6.91-1.01L12 2z"/></svg>
                    <svg viewBox="0 0 24 24"><path d="M12 2l3.09 6.26L22 9.27l-5 4.87 1.18 6.88L12 17.77l-6.18 3.25L7 14.14 2 9.27l6.91-1.01L12 2z"/></svg>
                    <svg viewBox="0 0 24 24"><path d="M12 2l3.09 6.26L22 9.27l-5 4.87 1.18 6.88L12 17.77l-6.18 3.25L7 14.14 2 9.27l6.91-1.01L12 2z"/></svg>
                    <svg viewBox="0 0 24 24"><path d="M12 2l3.09 6.26L22 9.27l-5 4.87 1.18 6.88L12 17.77l-6.18 3.25L7 14.14 2 9.27l6.91-1.01L12 2z"/></svg>
                </div>
                <p class="testimonial-text">"Emma a réalisé mon chignon de mariage. C'était exactement ce que j'avais imaginé ! Un moment de pure détente avant le grand jour."</p>
                <div class="testimonial-author">
                    <img src="{{ asset('images/demo/salon-coiffure/testimonials/2.jpg') }}" alt="Camille" class="testimonial-avatar">
                    <div>
                        <div class="author-name">Camille Bernard</div>
                        <div class="author-service">Coiffure Mariage</div>
                    </div>
                </div>
            </div>

            <div class="testimonial-card">
                <div class="testimonial-stars">
                    <svg viewBox="0 0 24 24"><path d="M12 2l3.09 6.26L22 9.27l-5 4.87 1.18 6.88L12 17.77l-6.18 3.25L7 14.14 2 9.27l6.91-1.01L12 2z"/></svg>
                    <svg viewBox="0 0 24 24"><path d="M12 2l3.09 6.26L22 9.27l-5 4.87 1.18 6.88L12 17.77l-6.18 3.25L7 14.14 2 9.27l6.91-1.01L12 2z"/></svg>
                    <svg viewBox="0 0 24 24"><path d="M12 2l3.09 6.26L22 9.27l-5 4.87 1.18 6.88L12 17.77l-6.18 3.25L7 14.14 2 9.27l6.91-1.01L12 2z"/></svg>
                    <svg viewBox="0 0 24 24"><path d="M12 2l3.09 6.26L22 9.27l-5 4.87 1.18 6.88L12 17.77l-6.18 3.25L7 14.14 2 9.27l6.91-1.01L12 2z"/></svg>
                    <svg viewBox="0 0 24 24"><path d="M12 2l3.09 6.26L22 9.27l-5 4.87 1.18 6.88L12 17.77l-6.18 3.25L7 14.14 2 9.27l6.91-1.01L12 2z"/></svg>
                </div>
                <p class="testimonial-text">"Julie a sauvé mes cheveux abîmés par des colorations ratées ailleurs. Grâce à ses soins, ils sont redevenus brillants et sains."</p>
                <div class="testimonial-author">
                    <img src="{{ asset('images/demo/salon-coiffure/testimonials/3.jpg') }}" alt="Léa" class="testimonial-avatar">
                    <div>
                        <div class="author-name">Léa Petit</div>
                        <div class="author-service">Soin & Coloration</div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Booking Section -->
    <section class="booking-section" id="rdv">
        <div class="booking-wrapper">
            <div class="booking-info">
                <span class="section-tag">Rendez-vous</span>
                <h2>Prenez soin de <span>vous</span></h2>
                <p>Réservez votre créneau en quelques clics et offrez-vous un moment de détente dans notre salon.</p>

                <div class="booking-features">
                    <div class="booking-feature">
                        <div class="booking-feature-icon">
                            <svg fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z"/><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z"/></svg>
                        </div>
                        <div>
                            <h4>Adresse</h4>
                            <p>25 Rue de la Beauté, 75008 Paris</p>
                        </div>
                    </div>
                    <div class="booking-feature">
                        <div class="booking-feature-icon">
                            <svg fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                        </div>
                        <div>
                            <h4>Horaires</h4>
                            <p>Mar - Sam : 9h30 - 19h30</p>
                        </div>
                    </div>
                    <div class="booking-feature">
                        <div class="booking-feature-icon">
                            <svg fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 5a2 2 0 012-2h3.28a1 1 0 01.948.684l1.498 4.493a1 1 0 01-.502 1.21l-2.257 1.13a11.042 11.042 0 005.516 5.516l1.13-2.257a1 1 0 011.21-.502l4.493 1.498a1 1 0 01.684.949V19a2 2 0 01-2 2h-1C9.716 21 3 14.284 3 6V5z"/></svg>
                        </div>
                        <div>
                            <h4>Téléphone</h4>
                            <p>01 42 68 75 90</p>
                        </div>
                    </div>
                </div>
            </div>

            <form class="booking-form" onsubmit="handleSubmit(event)">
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
                <div class="form-row">
                    <div class="form-group">
                        <label>Prestation</label>
                        <select required>
                            <option value="">Sélectionnez</option>
                            <option value="coupe">Coupe & Coiffage</option>
                            <option value="couleur">Coloration</option>
                            <option value="balayage">Balayage</option>
                            <option value="soin">Soins Capillaires</option>
                            <option value="mariage">Coiffure Mariage</option>
                            <option value="autre">Autre</option>
                        </select>
                    </div>
                    <div class="form-group">
                        <label>Coiffeuse souhaitée</label>
                        <select>
                            <option value="">Pas de préférence</option>
                            <option value="sophie">Sophie</option>
                            <option value="julie">Julie</option>
                            <option value="emma">Emma</option>
                        </select>
                    </div>
                </div>
                <div class="form-group">
                    <label>Date souhaitée</label>
                    <input type="date" required>
                </div>
                <button type="submit" class="form-submit">Demander un rendez-vous</button>
            </form>
        </div>
    </section>

    <!-- Footer -->
    <footer>
        <div class="footer-content">
            <div class="footer-brand">
                <a href="#" class="logo">
                    <div class="logo-icon"></div>
                    <span class="logo-text">L'Atelier <span>Beauté</span></span>
                </a>
                <p>Votre salon de coiffure premium au coeur de Paris. Nous sublimons votre beauté naturelle avec passion et expertise depuis 2010.</p>
                <div class="footer-social">
                    <a href="#"><svg viewBox="0 0 24 24"><path d="M12 2.163c3.204 0 3.584.012 4.85.07 3.252.148 4.771 1.691 4.919 4.919.058 1.265.069 1.645.069 4.849 0 3.205-.012 3.584-.069 4.849-.149 3.225-1.664 4.771-4.919 4.919-1.266.058-1.644.07-4.85.07-3.204 0-3.584-.012-4.849-.07-3.26-.149-4.771-1.699-4.919-4.92-.058-1.265-.07-1.644-.07-4.849 0-3.204.013-3.583.07-4.849.149-3.227 1.664-4.771 4.919-4.919 1.266-.057 1.645-.069 4.849-.069zm0-2.163c-3.259 0-3.667.014-4.947.072-4.358.2-6.78 2.618-6.98 6.98-.059 1.281-.073 1.689-.073 4.948 0 3.259.014 3.668.072 4.948.2 4.358 2.618 6.78 6.98 6.98 1.281.058 1.689.072 4.948.072 3.259 0 3.668-.014 4.948-.072 4.354-.2 6.782-2.618 6.979-6.98.059-1.28.073-1.689.073-4.948 0-3.259-.014-3.667-.072-4.947-.196-4.354-2.617-6.78-6.979-6.98-1.281-.059-1.69-.073-4.949-.073z"/></svg></a>
                    <a href="#"><svg viewBox="0 0 24 24"><path d="M24 12.073c0-6.627-5.373-12-12-12s-12 5.373-12 12c0 5.99 4.388 10.954 10.125 11.854v-8.385H7.078v-3.47h3.047V9.43c0-3.007 1.792-4.669 4.533-4.669 1.312 0 2.686.235 2.686.235v2.953H15.83c-1.491 0-1.956.925-1.956 1.874v2.25h3.328l-.532 3.47h-2.796v8.385C19.612 23.027 24 18.062 24 12.073z"/></svg></a>
                    <a href="#"><svg viewBox="0 0 448 512"><path d="M448,209.91a210.06,210.06,0,0,1-122.77-39.25V349.38A162.55,162.55,0,1,1,185,188.31V278.2a74.62,74.62,0,1,0,52.23,71.18V0l88,0a121.18,121.18,0,0,0,1.86,22.17h0A122.18,122.18,0,0,0,381,102.39a121.43,121.43,0,0,0,67,20.14Z"/></svg></a>
                </div>
            </div>
            <div class="footer-column">
                <h4>Services</h4>
                <ul>
                    <li><a href="#">Coupe & Coiffage</a></li>
                    <li><a href="#">Coloration</a></li>
                    <li><a href="#">Balayage</a></li>
                    <li><a href="#">Soins Capillaires</a></li>
                    <li><a href="#">Coiffure Mariage</a></li>
                </ul>
            </div>
            <div class="footer-column">
                <h4>Infos</h4>
                <ul>
                    <li><a href="#">Notre équipe</a></li>
                    <li><a href="#">Tarifs</a></li>
                    <li><a href="#">Avis clients</a></li>
                    <li><a href="#">FAQ</a></li>
                </ul>
            </div>
            <div class="footer-column">
                <h4>Contact</h4>
                <ul>
                    <li><a href="#">25 Rue de la Beauté</a></li>
                    <li><a href="#">75008 Paris</a></li>
                    <li><a href="#">01 42 68 75 90</a></li>
                    <li><a href="#">contact@atelier-beaute.fr</a></li>
                </ul>
            </div>
        </div>
        <div class="footer-bottom">
            <p>&copy; 2024 L'Atelier Beauté. Tous droits réservés.</p>
            <p>Site créé par <a href="{{ route('home') }}">Soufiane Simmou</a></p>
        </div>
    </footer>

    <!-- Back to Portfolio -->
    <a href="{{ route('projets') }}" class="portfolio-badge">
        <svg width="16" height="16" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"/></svg>
        Retour Portfolio
    </a>

    <script>
        gsap.registerPlugin(ScrollTrigger);

        // Nav scroll
        window.addEventListener('scroll', () => {
            const nav = document.querySelector('.navbar');
            nav.classList.toggle('scrolled', window.scrollY > 100);
        });

        // Hero animations
        gsap.fromTo('.hero-badge',
            { opacity: 0, y: 30, visibility: 'visible' },
            { opacity: 1, y: 0, duration: 0.8, delay: 0.2 });
        gsap.fromTo('.hero h1',
            { opacity: 0, y: 50, visibility: 'visible' },
            { opacity: 1, y: 0, duration: 1, delay: 0.4 });
        gsap.fromTo('.hero-text',
            { opacity: 0, y: 30, visibility: 'visible' },
            { opacity: 1, y: 0, duration: 0.8, delay: 0.6 });
        gsap.fromTo('.hero-buttons',
            { opacity: 0, y: 30, visibility: 'visible' },
            { opacity: 1, y: 0, duration: 0.8, delay: 0.8 });
        gsap.fromTo('.hero-stats',
            { opacity: 0, y: 30, visibility: 'visible' },
            { opacity: 1, y: 0, duration: 0.8, delay: 1 });
        gsap.fromTo('.stat-item',
            { opacity: 0, y: 20, visibility: 'visible' },
            { opacity: 1, y: 0, stagger: 0.15, duration: 0.6, delay: 1.2 });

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

        gsap.utils.toArray('.service-card').forEach((card, i) => {
            gsap.fromTo(card,
                { opacity: 0, y: 60, visibility: 'visible' },
                {
                    scrollTrigger: { trigger: card, start: 'top 85%' },
                    opacity: 1,
                    y: 0,
                    duration: 0.8,
                    delay: i * 0.1
                }
            );
        });

        gsap.utils.toArray('.gallery-item').forEach((item, i) => {
            gsap.fromTo(item,
                { opacity: 0, scale: 0.9, visibility: 'visible' },
                {
                    scrollTrigger: { trigger: item, start: 'top 85%' },
                    opacity: 1,
                    scale: 1,
                    duration: 0.6,
                    delay: i * 0.1
                }
            );
        });

        gsap.utils.toArray('.team-card').forEach((card, i) => {
            gsap.fromTo(card,
                { opacity: 0, y: 50, visibility: 'visible' },
                {
                    scrollTrigger: { trigger: card, start: 'top 85%' },
                    opacity: 1,
                    y: 0,
                    duration: 0.8,
                    delay: i * 0.15
                }
            );
        });

        gsap.utils.toArray('.testimonial-card').forEach((card, i) => {
            gsap.fromTo(card,
                { opacity: 0, y: 50, visibility: 'visible' },
                {
                    scrollTrigger: { trigger: card, start: 'top 85%' },
                    opacity: 1,
                    y: 0,
                    duration: 0.8,
                    delay: i * 0.15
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
                btn.textContent = 'Demande envoyée !';
                btn.style.background = 'linear-gradient(135deg, #22c55e, #16a34a)';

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
