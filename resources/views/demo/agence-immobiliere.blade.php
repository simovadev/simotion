<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Prestige Immobilier - Biens d'Exception | Immobilier de Luxe Paris</title>
    <meta name="description" content="Prestige Immobilier - Votre agence spécialisée dans l'immobilier haut de gamme à Paris. Appartements, maisons et propriétés d'exception.">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Playfair+Display:ital,wght@0,400;0,500;0,600;0,700;1,400&family=Inter:wght@300;400;500;600&display=swap" rel="stylesheet">
    <script src="https://cdnjs.cloudflare.com/ajax/libs/gsap/3.12.2/gsap.min.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/gsap/3.12.2/ScrollTrigger.min.js"></script>
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        :root {
            --navy: #1a1f3c;
            --navy-light: #2a3154;
            --gold: #c4a052;
            --gold-light: #d4b872;
            --white: #ffffff;
            --off-white: #f8f7f4;
            --gray: #7a7a7a;
            --gray-light: #a0a0a0;
            --black: #0f0f0f;
        }

        html {
            scroll-behavior: smooth;
        }

        body {
            font-family: 'Inter', sans-serif;
            background: var(--white);
            color: var(--navy);
            overflow-x: hidden;
            line-height: 1.6;
        }

        /* Navigation */
        .nav {
            position: fixed;
            top: 0;
            left: 0;
            right: 0;
            z-index: 1000;
            padding: 1.5rem 3rem;
            transition: all 0.4s ease;
        }

        .nav.scrolled {
            background: rgba(255, 255, 255, 0.98);
            box-shadow: 0 4px 30px rgba(0, 0, 0, 0.08);
            padding: 1rem 3rem;
        }

        .nav.dark {
            background: transparent;
        }

        .nav.dark.scrolled {
            background: rgba(26, 31, 60, 0.98);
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
            width: 45px;
            height: 45px;
            background: var(--gold);
            display: flex;
            align-items: center;
            justify-content: center;
        }

        .logo-icon svg {
            width: 24px;
            height: 24px;
            fill: var(--white);
        }

        .logo-text {
            font-family: 'Playfair Display', serif;
            font-size: 1.4rem;
            font-weight: 600;
            color: var(--navy);
        }

        .nav.dark .logo-text {
            color: var(--white);
        }

        .nav.dark.scrolled .logo-text {
            color: var(--white);
        }

        .nav-links {
            display: flex;
            gap: 2.5rem;
            list-style: none;
        }

        .nav-links a {
            color: var(--gray);
            text-decoration: none;
            font-size: 0.9rem;
            font-weight: 500;
            letter-spacing: 0.5px;
            transition: color 0.3s ease;
        }

        .nav.dark .nav-links a {
            color: rgba(255, 255, 255, 0.7);
        }

        .nav-links a:hover {
            color: var(--gold);
        }

        .nav-cta {
            padding: 0.85rem 2rem;
            background: var(--gold);
            border: none;
            color: var(--white);
            font-family: 'Inter', sans-serif;
            font-size: 0.85rem;
            font-weight: 600;
            letter-spacing: 0.5px;
            cursor: pointer;
            transition: all 0.3s ease;
            text-decoration: none;
        }

        .nav-cta:hover {
            background: var(--navy);
            transform: translateY(-2px);
        }

        .mobile-menu-btn {
            display: none;
            flex-direction: column;
            gap: 5px;
            background: none;
            border: none;
            cursor: pointer;
            padding: 5px;
        }

        .mobile-menu-btn span {
            width: 25px;
            height: 2px;
            background: var(--navy);
            transition: all 0.3s ease;
        }

        .nav.dark .mobile-menu-btn span {
            background: var(--white);
        }

        /* Hero Section */
        .hero {
            min-height: 100vh;
            position: relative;
            display: flex;
            align-items: center;
            background: var(--navy);
            overflow: hidden;
        }

        .hero-slider {
            position: absolute;
            inset: 0;
            z-index: 0;
        }

        .hero-slide {
            position: absolute;
            inset: 0;
            opacity: 0;
            transition: opacity 1s ease;
        }

        .hero-slide.active {
            opacity: 1;
        }

        .hero-slide img {
            width: 100%;
            height: 100%;
            object-fit: cover;
        }

        .hero-overlay {
            position: absolute;
            inset: 0;
            background: linear-gradient(135deg, rgba(26, 31, 60, 0.85) 0%, rgba(26, 31, 60, 0.4) 100%);
        }

        .hero-container {
            max-width: 1400px;
            margin: 0 auto;
            padding: 0 2rem;
            position: relative;
            z-index: 10;
            width: 100%;
        }

        .hero-content {
            max-width: 700px;
        }

        .hero-label {
            display: inline-flex;
            align-items: center;
            gap: 1rem;
            margin-bottom: 2rem;
        }

        .hero-label-line {
            width: 60px;
            height: 1px;
            background: var(--gold);
        }

        .hero-label-text {
            font-size: 0.85rem;
            font-weight: 500;
            letter-spacing: 3px;
            text-transform: uppercase;
            color: var(--gold);
        }

        .hero-title {
            font-family: 'Playfair Display', serif;
            font-size: clamp(3rem, 6vw, 5rem);
            font-weight: 400;
            line-height: 1.1;
            color: var(--white);
            margin-bottom: 1.5rem;
        }

        .hero-title em {
            font-style: italic;
            color: var(--gold);
        }

        .hero-subtitle {
            font-size: 1.15rem;
            color: rgba(255, 255, 255, 0.7);
            margin-bottom: 3rem;
            font-weight: 300;
            max-width: 550px;
        }

        .hero-buttons {
            display: flex;
            gap: 1.5rem;
            flex-wrap: wrap;
        }

        .btn-primary {
            padding: 1.25rem 3rem;
            background: var(--gold);
            border: none;
            color: var(--white);
            font-family: 'Inter', sans-serif;
            font-size: 0.9rem;
            font-weight: 600;
            letter-spacing: 1px;
            cursor: pointer;
            transition: all 0.3s ease;
            text-decoration: none;
            display: inline-flex;
            align-items: center;
            gap: 0.75rem;
        }

        .btn-primary:hover {
            background: var(--gold-light);
            transform: translateY(-3px);
        }

        .btn-secondary {
            padding: 1.25rem 3rem;
            background: transparent;
            border: 1px solid rgba(255, 255, 255, 0.3);
            color: var(--white);
            font-family: 'Inter', sans-serif;
            font-size: 0.9rem;
            font-weight: 500;
            letter-spacing: 1px;
            cursor: pointer;
            transition: all 0.3s ease;
            text-decoration: none;
        }

        .btn-secondary:hover {
            background: var(--white);
            color: var(--navy);
            border-color: var(--white);
        }

        /* Hero Stats */
        .hero-stats {
            position: absolute;
            right: 3rem;
            top: 50%;
            transform: translateY(-50%);
            display: flex;
            flex-direction: column;
            gap: 3rem;
            z-index: 10;
        }

        .hero-stat {
            text-align: right;
        }

        .hero-stat-value {
            font-family: 'Playfair Display', serif;
            font-size: 3.5rem;
            font-weight: 400;
            color: var(--gold);
            line-height: 1;
        }

        .hero-stat-label {
            font-size: 0.8rem;
            color: rgba(255, 255, 255, 0.6);
            letter-spacing: 1px;
            text-transform: uppercase;
            margin-top: 0.5rem;
        }

        /* Slider Controls */
        .hero-slider-controls {
            position: absolute;
            bottom: 3rem;
            left: 50%;
            transform: translateX(-50%);
            display: flex;
            gap: 1rem;
            z-index: 10;
        }

        .slider-dot {
            width: 12px;
            height: 12px;
            background: transparent;
            border: 1px solid rgba(255, 255, 255, 0.5);
            cursor: pointer;
            transition: all 0.3s ease;
        }

        .slider-dot.active {
            background: var(--gold);
            border-color: var(--gold);
        }

        /* Search Section */
        .search-section {
            background: var(--white);
            padding: 0;
            margin-top: -60px;
            position: relative;
            z-index: 20;
        }

        .search-container {
            max-width: 1200px;
            margin: 0 auto;
            padding: 0 2rem;
        }

        .search-box {
            background: var(--white);
            box-shadow: 0 20px 60px rgba(0, 0, 0, 0.12);
            padding: 2.5rem 3rem;
            display: grid;
            grid-template-columns: repeat(4, 1fr) auto;
            gap: 1.5rem;
            align-items: end;
        }

        .search-group {
            display: flex;
            flex-direction: column;
            gap: 0.5rem;
        }

        .search-label {
            font-size: 0.75rem;
            font-weight: 600;
            letter-spacing: 1px;
            text-transform: uppercase;
            color: var(--gray);
        }

        .search-select {
            padding: 1rem 0;
            background: transparent;
            border: none;
            border-bottom: 2px solid #eee;
            font-family: 'Inter', sans-serif;
            font-size: 1rem;
            color: var(--navy);
            cursor: pointer;
            transition: border-color 0.3s ease;
        }

        .search-select:focus {
            outline: none;
            border-color: var(--gold);
        }

        .search-btn {
            padding: 1.25rem 2.5rem;
            background: var(--navy);
            border: none;
            color: var(--white);
            font-family: 'Inter', sans-serif;
            font-size: 0.9rem;
            font-weight: 600;
            cursor: pointer;
            transition: all 0.3s ease;
            display: flex;
            align-items: center;
            gap: 0.5rem;
        }

        .search-btn:hover {
            background: var(--gold);
        }

        .search-btn svg {
            width: 18px;
            height: 18px;
            stroke: currentColor;
            fill: none;
        }

        /* Section Common */
        .section {
            padding: 7rem 2rem;
        }

        .section-container {
            max-width: 1400px;
            margin: 0 auto;
        }

        .section-header {
            display: flex;
            justify-content: space-between;
            align-items: flex-end;
            margin-bottom: 4rem;
            flex-wrap: wrap;
            gap: 2rem;
        }

        .section-header-content {
            max-width: 600px;
        }

        .section-label {
            display: inline-flex;
            align-items: center;
            gap: 1rem;
            margin-bottom: 1rem;
        }

        .section-label-line {
            width: 40px;
            height: 2px;
            background: var(--gold);
        }

        .section-label-text {
            font-size: 0.8rem;
            font-weight: 600;
            letter-spacing: 2px;
            text-transform: uppercase;
            color: var(--gold);
        }

        .section-title {
            font-family: 'Playfair Display', serif;
            font-size: clamp(2rem, 4vw, 3rem);
            font-weight: 400;
            color: var(--navy);
        }

        .section-title em {
            font-style: italic;
        }

        .section-link {
            display: inline-flex;
            align-items: center;
            gap: 0.75rem;
            color: var(--navy);
            text-decoration: none;
            font-weight: 500;
            font-size: 0.95rem;
            transition: color 0.3s ease;
        }

        .section-link:hover {
            color: var(--gold);
        }

        .section-link svg {
            width: 20px;
            height: 20px;
            stroke: currentColor;
            fill: none;
            transition: transform 0.3s ease;
        }

        .section-link:hover svg {
            transform: translateX(5px);
        }

        /* Properties Grid */
        .properties-grid {
            display: grid;
            grid-template-columns: repeat(3, 1fr);
            gap: 2rem;
        }

        .property-card {
            background: var(--white);
            overflow: hidden;
            transition: all 0.4s ease;
            cursor: pointer;
            position: relative;
        }

        .property-card:hover {
            transform: translateY(-10px);
            box-shadow: 0 30px 60px rgba(0, 0, 0, 0.12);
        }

        .property-image-wrapper {
            position: relative;
            overflow: hidden;
            aspect-ratio: 4/3;
        }

        .property-image {
            width: 100%;
            height: 100%;
            object-fit: cover;
            transition: transform 0.6s ease;
        }

        .property-card:hover .property-image {
            transform: scale(1.1);
        }

        .property-badge {
            position: absolute;
            top: 1.5rem;
            left: 1.5rem;
            padding: 0.5rem 1rem;
            background: var(--gold);
            color: var(--white);
            font-size: 0.75rem;
            font-weight: 600;
            letter-spacing: 1px;
            text-transform: uppercase;
        }

        .property-favorite {
            position: absolute;
            top: 1.5rem;
            right: 1.5rem;
            width: 45px;
            height: 45px;
            background: var(--white);
            display: flex;
            align-items: center;
            justify-content: center;
            cursor: pointer;
            transition: all 0.3s ease;
        }

        .property-favorite:hover {
            background: var(--gold);
        }

        .property-favorite svg {
            width: 20px;
            height: 20px;
            stroke: var(--navy);
            fill: none;
            transition: all 0.3s ease;
        }

        .property-favorite:hover svg {
            stroke: var(--white);
        }

        .property-content {
            padding: 2rem;
            border: 1px solid #eee;
            border-top: none;
        }

        .property-location {
            display: flex;
            align-items: center;
            gap: 0.5rem;
            font-size: 0.85rem;
            color: var(--gray);
            margin-bottom: 0.75rem;
        }

        .property-location svg {
            width: 16px;
            height: 16px;
            stroke: var(--gold);
            fill: none;
        }

        .property-title {
            font-family: 'Playfair Display', serif;
            font-size: 1.5rem;
            font-weight: 500;
            color: var(--navy);
            margin-bottom: 1rem;
        }

        .property-features {
            display: flex;
            gap: 1.5rem;
            padding-top: 1rem;
            border-top: 1px solid #eee;
            margin-bottom: 1.5rem;
        }

        .property-feature {
            display: flex;
            align-items: center;
            gap: 0.5rem;
            font-size: 0.9rem;
            color: var(--gray);
        }

        .property-feature svg {
            width: 18px;
            height: 18px;
            stroke: var(--navy);
            fill: none;
        }

        .property-footer {
            display: flex;
            justify-content: space-between;
            align-items: center;
        }

        .property-price {
            font-family: 'Playfair Display', serif;
            font-size: 1.5rem;
            font-weight: 500;
            color: var(--gold);
        }

        .property-details-btn {
            padding: 0.75rem 1.5rem;
            background: var(--navy);
            border: none;
            color: var(--white);
            font-family: 'Inter', sans-serif;
            font-size: 0.8rem;
            font-weight: 500;
            cursor: pointer;
            transition: all 0.3s ease;
        }

        .property-details-btn:hover {
            background: var(--gold);
        }

        /* Featured Property */
        .featured-section {
            background: var(--off-white);
        }

        .featured-grid {
            display: grid;
            grid-template-columns: 1.2fr 1fr;
            gap: 4rem;
            align-items: center;
        }

        .featured-images {
            position: relative;
        }

        .featured-image-main {
            width: 100%;
            aspect-ratio: 4/3;
            object-fit: cover;
        }

        .featured-image-secondary {
            position: absolute;
            bottom: -3rem;
            right: -3rem;
            width: 50%;
            aspect-ratio: 4/3;
            object-fit: cover;
            border: 8px solid var(--white);
            box-shadow: 0 20px 50px rgba(0, 0, 0, 0.15);
        }

        .featured-content {
            padding-left: 2rem;
        }

        .featured-badge {
            display: inline-block;
            padding: 0.5rem 1.25rem;
            background: var(--gold);
            color: var(--white);
            font-size: 0.75rem;
            font-weight: 600;
            letter-spacing: 1px;
            text-transform: uppercase;
            margin-bottom: 1.5rem;
        }

        .featured-title {
            font-family: 'Playfair Display', serif;
            font-size: 2.5rem;
            font-weight: 400;
            color: var(--navy);
            margin-bottom: 1rem;
        }

        .featured-location {
            display: flex;
            align-items: center;
            gap: 0.5rem;
            font-size: 1rem;
            color: var(--gray);
            margin-bottom: 1.5rem;
        }

        .featured-location svg {
            width: 18px;
            height: 18px;
            stroke: var(--gold);
            fill: none;
        }

        .featured-description {
            color: var(--gray);
            line-height: 1.8;
            margin-bottom: 2rem;
        }

        .featured-specs {
            display: grid;
            grid-template-columns: repeat(3, 1fr);
            gap: 2rem;
            padding: 2rem 0;
            border-top: 1px solid rgba(0, 0, 0, 0.1);
            border-bottom: 1px solid rgba(0, 0, 0, 0.1);
            margin-bottom: 2rem;
        }

        .featured-spec {
            text-align: center;
        }

        .featured-spec-value {
            font-family: 'Playfair Display', serif;
            font-size: 2rem;
            color: var(--navy);
            margin-bottom: 0.25rem;
        }

        .featured-spec-label {
            font-size: 0.8rem;
            color: var(--gray);
            text-transform: uppercase;
            letter-spacing: 1px;
        }

        .featured-price {
            font-family: 'Playfair Display', serif;
            font-size: 2.5rem;
            color: var(--gold);
            margin-bottom: 2rem;
        }

        /* Services Section */
        .services-section {
            background: var(--navy);
            color: var(--white);
        }

        .services-section .section-title {
            color: var(--white);
        }

        .services-section .section-link {
            color: var(--white);
        }

        .services-grid {
            display: grid;
            grid-template-columns: repeat(4, 1fr);
            gap: 2rem;
        }

        .service-card {
            padding: 2.5rem;
            background: rgba(255, 255, 255, 0.05);
            border: 1px solid rgba(255, 255, 255, 0.1);
            text-align: center;
            transition: all 0.4s ease;
        }

        .service-card:hover {
            background: rgba(255, 255, 255, 0.1);
            transform: translateY(-10px);
        }

        .service-icon {
            width: 80px;
            height: 80px;
            background: rgba(196, 160, 82, 0.1);
            border: 1px solid rgba(196, 160, 82, 0.3);
            display: flex;
            align-items: center;
            justify-content: center;
            margin: 0 auto 1.5rem;
            transition: all 0.3s ease;
        }

        .service-card:hover .service-icon {
            background: var(--gold);
            border-color: var(--gold);
        }

        .service-icon svg {
            width: 36px;
            height: 36px;
            stroke: var(--gold);
            fill: none;
            transition: stroke 0.3s ease;
        }

        .service-card:hover .service-icon svg {
            stroke: var(--white);
        }

        .service-title {
            font-family: 'Playfair Display', serif;
            font-size: 1.3rem;
            margin-bottom: 1rem;
        }

        .service-text {
            font-size: 0.95rem;
            color: rgba(255, 255, 255, 0.6);
            line-height: 1.7;
        }

        /* Testimonials */
        .testimonials-section {
            background: var(--off-white);
        }

        .testimonials-grid {
            display: grid;
            grid-template-columns: repeat(3, 1fr);
            gap: 2rem;
        }

        .testimonial-card {
            background: var(--white);
            padding: 3rem;
            position: relative;
        }

        .testimonial-quote {
            position: absolute;
            top: 2rem;
            right: 2rem;
            font-family: 'Playfair Display', serif;
            font-size: 5rem;
            color: var(--gold);
            opacity: 0.2;
            line-height: 1;
        }

        .testimonial-text {
            font-size: 1.05rem;
            color: var(--gray);
            line-height: 1.8;
            margin-bottom: 2rem;
            font-style: italic;
        }

        .testimonial-author {
            display: flex;
            align-items: center;
            gap: 1rem;
        }

        .testimonial-avatar {
            width: 60px;
            height: 60px;
            border-radius: 50%;
            object-fit: cover;
        }

        .testimonial-name {
            font-family: 'Playfair Display', serif;
            font-size: 1.1rem;
            color: var(--navy);
            margin-bottom: 0.25rem;
        }

        .testimonial-role {
            font-size: 0.85rem;
            color: var(--gray);
        }

        /* CTA Section */
        .cta-section {
            background: linear-gradient(135deg, var(--navy) 0%, var(--navy-light) 100%);
            padding: 6rem 2rem;
            text-align: center;
        }

        .cta-container {
            max-width: 700px;
            margin: 0 auto;
        }

        .cta-title {
            font-family: 'Playfair Display', serif;
            font-size: clamp(2rem, 4vw, 3rem);
            color: var(--white);
            margin-bottom: 1.5rem;
        }

        .cta-title em {
            font-style: italic;
            color: var(--gold);
        }

        .cta-text {
            font-size: 1.1rem;
            color: rgba(255, 255, 255, 0.7);
            margin-bottom: 2.5rem;
        }

        .cta-buttons {
            display: flex;
            gap: 1.5rem;
            justify-content: center;
            flex-wrap: wrap;
        }

        /* Contact Section */
        .contact-section {
            background: var(--white);
        }

        .contact-grid {
            display: grid;
            grid-template-columns: 1fr 1.5fr;
            gap: 4rem;
        }

        .contact-info {
            padding-right: 2rem;
        }

        .contact-title {
            font-family: 'Playfair Display', serif;
            font-size: 2.5rem;
            color: var(--navy);
            margin-bottom: 1.5rem;
        }

        .contact-text {
            color: var(--gray);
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
            background: var(--off-white);
            display: flex;
            align-items: center;
            justify-content: center;
            flex-shrink: 0;
        }

        .contact-detail-icon svg {
            width: 22px;
            height: 22px;
            stroke: var(--gold);
            fill: none;
        }

        .contact-detail-label {
            font-size: 0.75rem;
            color: var(--gray);
            letter-spacing: 1px;
            text-transform: uppercase;
            margin-bottom: 0.25rem;
        }

        .contact-detail-value {
            font-size: 1.05rem;
            color: var(--navy);
            font-weight: 500;
        }

        /* Contact Form */
        .contact-form {
            background: var(--off-white);
            padding: 3rem;
        }

        .form-grid {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 1.5rem;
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
            font-size: 0.8rem;
            font-weight: 600;
            letter-spacing: 0.5px;
            color: var(--navy);
        }

        .form-input,
        .form-select,
        .form-textarea {
            padding: 1rem;
            background: var(--white);
            border: 1px solid #ddd;
            font-family: 'Inter', sans-serif;
            font-size: 1rem;
            color: var(--navy);
            transition: border-color 0.3s ease;
        }

        .form-input:focus,
        .form-select:focus,
        .form-textarea:focus {
            outline: none;
            border-color: var(--gold);
        }

        .form-textarea {
            resize: vertical;
            min-height: 120px;
        }

        .form-submit {
            grid-column: span 2;
            padding: 1.25rem 3rem;
            background: var(--gold);
            border: none;
            color: var(--white);
            font-family: 'Inter', sans-serif;
            font-size: 0.95rem;
            font-weight: 600;
            letter-spacing: 0.5px;
            cursor: pointer;
            transition: all 0.3s ease;
            margin-top: 1rem;
        }

        .form-submit:hover {
            background: var(--navy);
            transform: translateY(-3px);
        }

        /* Footer */
        .footer {
            background: var(--black);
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

        .footer-logo-icon {
            width: 45px;
            height: 45px;
            background: var(--gold);
            display: flex;
            align-items: center;
            justify-content: center;
        }

        .footer-logo-icon svg {
            width: 24px;
            height: 24px;
            fill: var(--white);
        }

        .footer-logo-text {
            font-family: 'Playfair Display', serif;
            font-size: 1.4rem;
            color: var(--white);
        }

        .footer-description {
            color: rgba(255, 255, 255, 0.6);
            font-size: 0.95rem;
            line-height: 1.8;
        }

        .footer-title {
            font-family: 'Playfair Display', serif;
            font-size: 1.2rem;
            color: var(--white);
            margin-bottom: 1.5rem;
        }

        .footer-links {
            list-style: none;
            display: flex;
            flex-direction: column;
            gap: 0.75rem;
        }

        .footer-links a {
            color: rgba(255, 255, 255, 0.6);
            text-decoration: none;
            font-size: 0.95rem;
            transition: color 0.3s ease;
        }

        .footer-links a:hover {
            color: var(--gold);
        }

        .footer-social {
            display: flex;
            gap: 1rem;
            margin-top: 2rem;
        }

        .footer-social a {
            width: 45px;
            height: 45px;
            background: rgba(255, 255, 255, 0.1);
            display: flex;
            align-items: center;
            justify-content: center;
            transition: all 0.3s ease;
        }

        .footer-social a:hover {
            background: var(--gold);
        }

        .footer-social svg {
            width: 18px;
            height: 18px;
            fill: var(--white);
        }

        .footer-bottom {
            padding-top: 2rem;
            border-top: 1px solid rgba(255, 255, 255, 0.1);
            display: flex;
            justify-content: space-between;
            align-items: center;
            flex-wrap: wrap;
            gap: 1rem;
        }

        .footer-copyright {
            color: rgba(255, 255, 255, 0.5);
            font-size: 0.9rem;
        }

        /* Demo Badge */
        .demo-badge {
            position: fixed;
            bottom: 2rem;
            right: 2rem;
            background: var(--white);
            border: 1px solid rgba(196, 160, 82, 0.3);
            padding: 0.75rem 1.5rem;
            display: flex;
            align-items: center;
            gap: 0.75rem;
            z-index: 1000;
            text-decoration: none;
            box-shadow: 0 10px 30px rgba(0, 0, 0, 0.1);
            transition: all 0.3s ease;
        }

        .demo-badge:hover {
            transform: translateY(-3px);
            box-shadow: 0 15px 40px rgba(0, 0, 0, 0.15);
        }

        .demo-badge-dot {
            width: 8px;
            height: 8px;
            background: var(--gold);
            border-radius: 50%;
            animation: pulse 2s infinite;
        }

        @keyframes pulse {
            0%, 100% { opacity: 1; }
            50% { opacity: 0.5; }
        }

        .demo-badge-text {
            font-size: 0.85rem;
            color: var(--gray);
        }

        .demo-badge-text strong {
            color: var(--navy);
        }

        /* Animation elements - hidden before GSAP loads */
        .hero-label, .hero-title, .hero-subtitle, .hero-buttons, .hero-stats,
        .search-box, .property-card, .featured-images, .featured-content > *,
        .service-card, .testimonial-card, .contact-info, .contact-form {
            visibility: hidden;
        }

        /* Responsive */
        @media (max-width: 1200px) {
            .services-grid {
                grid-template-columns: repeat(2, 1fr);
            }

            .hero-stats {
                display: none;
            }

            .search-box {
                grid-template-columns: repeat(2, 1fr);
            }

            .featured-specs {
                gap: 1.5rem;
            }
        }

        @media (max-width: 1024px) {
            .nav {
                padding: 1.25rem 2rem;
            }

            .nav.scrolled {
                padding: 1rem 2rem;
            }

            .section {
                padding: 5rem 2rem;
            }

            .properties-grid {
                grid-template-columns: repeat(2, 1fr);
                gap: 1.5rem;
            }

            .testimonials-grid {
                grid-template-columns: repeat(2, 1fr);
                gap: 1.5rem;
            }

            .featured-grid,
            .contact-grid {
                gap: 3rem;
            }

            .featured-image-secondary {
                bottom: -2rem;
                right: -2rem;
            }

            .footer-grid {
                grid-template-columns: 1fr 1fr;
                gap: 3rem;
            }
        }

        @media (max-width: 992px) {
            .featured-grid,
            .contact-grid {
                grid-template-columns: 1fr;
            }

            .featured-image-secondary {
                position: relative;
                right: auto;
                bottom: auto;
                width: 100%;
                margin-top: 1rem;
                border: none;
            }

            .featured-content {
                padding-left: 0;
            }

            .section-header {
                margin-bottom: 3rem;
            }
        }

        @media (max-width: 768px) {
            .nav-links {
                display: none;
            }

            .mobile-menu-btn {
                display: flex;
            }

            .nav {
                padding: 1rem 1.5rem;
            }

            .nav.scrolled {
                padding: 0.75rem 1.5rem;
            }

            .logo-icon {
                width: 40px;
                height: 40px;
            }

            .logo-icon svg {
                width: 20px;
                height: 20px;
            }

            .logo-text {
                font-size: 1.2rem;
            }

            .nav-cta {
                display: none;
            }

            .hero {
                min-height: 80vh;
            }

            .hero-container {
                padding: 0 1.5rem;
            }

            .hero-title {
                font-size: clamp(2rem, 8vw, 3rem);
                margin-bottom: 1rem;
            }

            .hero-subtitle {
                font-size: 1rem;
                margin-bottom: 2rem;
            }

            .hero-label {
                margin-bottom: 1.5rem;
            }

            .hero-label-line {
                width: 40px;
            }

            .hero-label-text {
                font-size: 0.75rem;
                letter-spacing: 2px;
            }

            .hero-buttons {
                flex-direction: column;
                gap: 1rem;
            }

            .btn-primary,
            .btn-secondary {
                padding: 1rem 2rem;
                font-size: 0.85rem;
                width: 100%;
                justify-content: center;
            }

            .hero-slider-controls {
                bottom: 2rem;
            }

            .search-section {
                margin-top: -40px;
            }

            .search-box {
                grid-template-columns: 1fr;
                padding: 2rem 1.5rem;
                gap: 1.25rem;
            }

            .search-btn {
                width: 100%;
                justify-content: center;
                padding: 1.1rem 2rem;
            }

            .section {
                padding: 4rem 1.5rem;
            }

            .section-header {
                margin-bottom: 2.5rem;
            }

            .section-title {
                font-size: clamp(1.75rem, 6vw, 2.5rem);
            }

            .properties-grid {
                grid-template-columns: 1fr;
                gap: 2rem;
            }

            .property-content {
                padding: 1.5rem;
            }

            .property-title {
                font-size: 1.3rem;
            }

            .property-features {
                gap: 1rem;
            }

            .property-price {
                font-size: 1.3rem;
            }

            .featured-title {
                font-size: 2rem;
            }

            .featured-price {
                font-size: 2rem;
            }

            .featured-specs {
                grid-template-columns: repeat(3, 1fr);
                gap: 1rem;
                padding: 1.5rem 0;
            }

            .featured-spec-value {
                font-size: 1.5rem;
            }

            .services-grid {
                grid-template-columns: 1fr;
                gap: 1.5rem;
            }

            .service-card {
                padding: 2rem;
            }

            .testimonials-grid {
                grid-template-columns: 1fr;
                gap: 1.5rem;
            }

            .testimonial-card {
                padding: 2rem;
            }

            .cta-section {
                padding: 4rem 1.5rem;
            }

            .cta-title {
                font-size: clamp(1.75rem, 6vw, 2.5rem);
            }

            .cta-buttons {
                flex-direction: column;
                gap: 1rem;
            }

            .cta-buttons .btn-primary,
            .cta-buttons .btn-secondary {
                width: 100%;
            }

            .contact-title {
                font-size: 2rem;
            }

            .contact-form {
                padding: 2rem 1.5rem;
            }

            .form-grid {
                grid-template-columns: 1fr;
                gap: 1.25rem;
            }

            .form-group.full,
            .form-submit {
                grid-column: span 1;
            }

            .footer {
                padding: 4rem 1.5rem 2rem;
            }

            .footer-grid {
                grid-template-columns: 1fr;
                gap: 2.5rem;
            }

            .footer-bottom {
                flex-direction: column;
                text-align: center;
            }

            .demo-badge {
                bottom: 1rem;
                right: 1rem;
                left: 1rem;
                justify-content: center;
                padding: 0.65rem 1rem;
                font-size: 0.8rem;
            }
        }

        @media (max-width: 480px) {
            .nav {
                padding: 0.85rem 1rem;
            }

            .nav.scrolled {
                padding: 0.65rem 1rem;
            }

            .logo-icon {
                width: 35px;
                height: 35px;
            }

            .logo-icon svg {
                width: 18px;
                height: 18px;
            }

            .logo-text {
                font-size: 1.1rem;
            }

            .hero {
                min-height: 70vh;
            }

            .hero-container {
                padding: 0 1rem;
            }

            .hero-title {
                font-size: clamp(1.75rem, 9vw, 2.5rem);
                line-height: 1.2;
            }

            .hero-subtitle {
                font-size: 0.95rem;
                line-height: 1.5;
            }

            .hero-label-line {
                width: 30px;
            }

            .hero-label-text {
                font-size: 0.7rem;
            }

            .btn-primary,
            .btn-secondary {
                padding: 0.9rem 1.5rem;
                font-size: 0.8rem;
            }

            .hero-slider-controls {
                bottom: 1.5rem;
            }

            .slider-dot {
                width: 10px;
                height: 10px;
            }

            .search-section {
                margin-top: -30px;
            }

            .search-container {
                padding: 0 1rem;
            }

            .search-box {
                padding: 1.5rem 1rem;
                gap: 1rem;
            }

            .search-label {
                font-size: 0.7rem;
            }

            .search-select {
                font-size: 0.9rem;
                padding: 0.85rem 0;
            }

            .search-btn {
                padding: 1rem 1.5rem;
                font-size: 0.85rem;
            }

            .section {
                padding: 3rem 1rem;
            }

            .section-header {
                margin-bottom: 2rem;
            }

            .section-title {
                font-size: clamp(1.5rem, 7vw, 2rem);
            }

            .section-label-text {
                font-size: 0.7rem;
            }

            .properties-grid {
                gap: 1.5rem;
            }

            .property-content {
                padding: 1.25rem;
            }

            .property-title {
                font-size: 1.15rem;
                margin-bottom: 0.85rem;
            }

            .property-location {
                font-size: 0.8rem;
            }

            .property-features {
                gap: 0.85rem;
                flex-wrap: wrap;
            }

            .property-feature {
                font-size: 0.85rem;
            }

            .property-footer {
                flex-direction: column;
                align-items: flex-start;
                gap: 1rem;
            }

            .property-price {
                font-size: 1.2rem;
            }

            .property-details-btn {
                width: 100%;
                padding: 0.85rem 1.25rem;
            }

            .featured-badge {
                padding: 0.4rem 1rem;
                font-size: 0.7rem;
                margin-bottom: 1rem;
            }

            .featured-title {
                font-size: 1.75rem;
                margin-bottom: 0.85rem;
            }

            .featured-location {
                font-size: 0.9rem;
                margin-bottom: 1.25rem;
            }

            .featured-description {
                font-size: 0.95rem;
                line-height: 1.7;
                margin-bottom: 1.5rem;
            }

            .featured-specs {
                grid-template-columns: 1fr;
                gap: 1rem;
                padding: 1.25rem 0;
            }

            .featured-spec-value {
                font-size: 1.75rem;
            }

            .featured-spec-label {
                font-size: 0.75rem;
            }

            .featured-price {
                font-size: 1.75rem;
                margin-bottom: 1.5rem;
            }

            .service-card {
                padding: 1.75rem 1.25rem;
            }

            .service-icon {
                width: 70px;
                height: 70px;
                margin-bottom: 1.25rem;
            }

            .service-icon svg {
                width: 32px;
                height: 32px;
            }

            .service-title {
                font-size: 1.15rem;
                margin-bottom: 0.85rem;
            }

            .service-text {
                font-size: 0.9rem;
            }

            .testimonial-card {
                padding: 1.75rem 1.25rem;
            }

            .testimonial-text {
                font-size: 0.95rem;
                margin-bottom: 1.5rem;
            }

            .testimonial-avatar {
                width: 50px;
                height: 50px;
            }

            .testimonial-name {
                font-size: 1rem;
            }

            .testimonial-role {
                font-size: 0.8rem;
            }

            .cta-section {
                padding: 3rem 1rem;
            }

            .cta-title {
                font-size: clamp(1.5rem, 7vw, 2rem);
                margin-bottom: 1rem;
            }

            .cta-text {
                font-size: 1rem;
                margin-bottom: 2rem;
            }

            .contact-title {
                font-size: 1.75rem;
                margin-bottom: 1.25rem;
            }

            .contact-text {
                font-size: 0.95rem;
                margin-bottom: 2rem;
            }

            .contact-detail {
                gap: 0.85rem;
            }

            .contact-detail-icon {
                width: 45px;
                height: 45px;
            }

            .contact-detail-icon svg {
                width: 20px;
                height: 20px;
            }

            .contact-detail-label {
                font-size: 0.7rem;
            }

            .contact-detail-value {
                font-size: 0.95rem;
            }

            .contact-form {
                padding: 1.75rem 1.25rem;
            }

            .form-label {
                font-size: 0.75rem;
            }

            .form-input,
            .form-select,
            .form-textarea {
                padding: 0.85rem;
                font-size: 0.95rem;
            }

            .form-submit {
                padding: 1rem 2rem;
                font-size: 0.9rem;
            }

            .footer {
                padding: 3rem 1rem 1.5rem;
            }

            .footer-grid {
                gap: 2rem;
            }

            .footer-logo-icon {
                width: 40px;
                height: 40px;
            }

            .footer-logo-icon svg {
                width: 22px;
                height: 22px;
            }

            .footer-logo-text {
                font-size: 1.25rem;
            }

            .footer-description {
                font-size: 0.9rem;
            }

            .footer-title {
                font-size: 1.1rem;
                margin-bottom: 1.25rem;
            }

            .footer-links {
                gap: 0.6rem;
            }

            .footer-links a {
                font-size: 0.9rem;
            }

            .footer-social a {
                width: 40px;
                height: 40px;
            }

            .footer-social svg {
                width: 16px;
                height: 16px;
            }

            .footer-copyright {
                font-size: 0.85rem;
            }

            .demo-badge {
                padding: 0.6rem 0.85rem;
            }

            .demo-badge-text {
                font-size: 0.75rem;
            }

            .demo-badge-dot {
                width: 7px;
                height: 7px;
            }
        }
    </style>
</head>
<body>
    <!-- Navigation -->
    <nav class="nav dark">
        <div class="nav-container">
            <a href="#" class="logo">
                <div class="logo-icon">
                    <svg viewBox="0 0 24 24"><path d="M10 20v-6h4v6h5v-8h3L12 3 2 12h3v8z"/></svg>
                </div>
                <span class="logo-text">Prestige</span>
            </a>

            <ul class="nav-links">
                <li><a href="#properties">Nos Biens</a></li>
                <li><a href="#featured">À la Une</a></li>
                <li><a href="#services">Services</a></li>
                <li><a href="#testimonials">Témoignages</a></li>
                <li><a href="#contact">Contact</a></li>
            </ul>

            <a href="#contact" class="nav-cta">Estimation gratuite</a>

            <button class="mobile-menu-btn" aria-label="Menu">
                <span></span>
                <span></span>
                <span></span>
            </button>
        </div>
    </nav>

    <!-- Hero Section -->
    <section class="hero">
        <div class="hero-slider">
            <div class="hero-slide active">
                <img src="https://images.unsplash.com/photo-1600596542815-ffad4c1539a9?w=1920&h=1080&fit=crop" alt="Propriété de luxe">
                <div class="hero-overlay"></div>
            </div>
            <div class="hero-slide">
                <img src="https://images.unsplash.com/photo-1502672260266-1c1ef2d93688?w=1920&h=1080&fit=crop" alt="Appartement vue Paris">
                <div class="hero-overlay"></div>
            </div>
            <div class="hero-slide">
                <img src="https://images.unsplash.com/photo-1613490493576-7fde63acd811?w=1920&h=1080&fit=crop" alt="Villa contemporaine">
                <div class="hero-overlay"></div>
            </div>
        </div>

        <div class="hero-container">
            <div class="hero-content">
                <div class="hero-label">
                    <div class="hero-label-line"></div>
                    <span class="hero-label-text">Immobilier de Prestige</span>
                </div>

                <h1 class="hero-title">Trouvez la propriété de vos <em>rêves</em></h1>

                <p class="hero-subtitle">
                    Spécialistes de l'immobilier haut de gamme depuis 25 ans, nous vous accompagnons dans la réalisation de vos projets les plus ambitieux.
                </p>

                <div class="hero-buttons">
                    <a href="#properties" class="btn-primary">
                        Découvrir nos biens
                        <svg width="18" height="18" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 8l4 4m0 0l-4 4m4-4H3"/>
                        </svg>
                    </a>
                    <a href="#contact" class="btn-secondary">Nous contacter</a>
                </div>
            </div>
        </div>

        <div class="hero-stats">
            <div class="hero-stat">
                <div class="hero-stat-value">250+</div>
                <div class="hero-stat-label">Biens exclusifs</div>
            </div>
            <div class="hero-stat">
                <div class="hero-stat-value">25</div>
                <div class="hero-stat-label">Ans d'expertise</div>
            </div>
            <div class="hero-stat">
                <div class="hero-stat-value">98%</div>
                <div class="hero-stat-label">Clients satisfaits</div>
            </div>
        </div>

        <div class="hero-slider-controls">
            <div class="slider-dot active" data-slide="0"></div>
            <div class="slider-dot" data-slide="1"></div>
            <div class="slider-dot" data-slide="2"></div>
        </div>
    </section>

    <!-- Search Section -->
    <section class="search-section">
        <div class="search-container">
            <div class="search-box">
                <div class="search-group">
                    <label class="search-label">Type de bien</label>
                    <select class="search-select">
                        <option>Tous les types</option>
                        <option>Appartement</option>
                        <option>Maison</option>
                        <option>Villa</option>
                        <option>Loft</option>
                        <option>Penthouse</option>
                    </select>
                </div>
                <div class="search-group">
                    <label class="search-label">Localisation</label>
                    <select class="search-select">
                        <option>Toutes les villes</option>
                        <option>Paris 16ème</option>
                        <option>Paris 7ème</option>
                        <option>Paris 8ème</option>
                        <option>Neuilly-sur-Seine</option>
                        <option>Saint-Tropez</option>
                    </select>
                </div>
                <div class="search-group">
                    <label class="search-label">Budget</label>
                    <select class="search-select">
                        <option>Tous les budgets</option>
                        <option>500 000€ - 1M€</option>
                        <option>1M€ - 2M€</option>
                        <option>2M€ - 5M€</option>
                        <option>5M€ - 10M€</option>
                        <option>+ 10M€</option>
                    </select>
                </div>
                <div class="search-group">
                    <label class="search-label">Chambres</label>
                    <select class="search-select">
                        <option>Toutes</option>
                        <option>2+</option>
                        <option>3+</option>
                        <option>4+</option>
                        <option>5+</option>
                    </select>
                </div>
                <button class="search-btn">
                    <svg viewBox="0 0 24 24" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                        <circle cx="11" cy="11" r="8"/>
                        <path d="m21 21-4.35-4.35"/>
                    </svg>
                    Rechercher
                </button>
            </div>
        </div>
    </section>

    <!-- Properties Section -->
    <section id="properties" class="section">
        <div class="section-container">
            <div class="section-header">
                <div class="section-header-content">
                    <div class="section-label">
                        <div class="section-label-line"></div>
                        <span class="section-label-text">Nos Biens</span>
                    </div>
                    <h2 class="section-title">Propriétés <em>d'exception</em></h2>
                </div>
                <a href="#" class="section-link">
                    Voir tous les biens
                    <svg viewBox="0 0 24 24" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                        <path d="M5 12h14M12 5l7 7-7 7"/>
                    </svg>
                </a>
            </div>

            <div class="properties-grid">
                <div class="property-card">
                    <div class="property-image-wrapper">
                        <img src="https://images.unsplash.com/photo-1600585154340-be6161a56a0c?w=800&h=600&fit=crop" alt="Appartement Trocadéro" class="property-image">
                        <span class="property-badge">Exclusivité</span>
                        <div class="property-favorite">
                            <svg viewBox="0 0 24 24" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                <path d="M20.84 4.61a5.5 5.5 0 0 0-7.78 0L12 5.67l-1.06-1.06a5.5 5.5 0 0 0-7.78 7.78l1.06 1.06L12 21.23l7.78-7.78 1.06-1.06a5.5 5.5 0 0 0 0-7.78z"/>
                            </svg>
                        </div>
                    </div>
                    <div class="property-content">
                        <div class="property-location">
                            <svg viewBox="0 0 24 24" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                <path d="M21 10c0 7-9 13-9 13s-9-6-9-13a9 9 0 0 1 18 0z"/>
                                <circle cx="12" cy="10" r="3"/>
                            </svg>
                            Paris 16ème - Trocadéro
                        </div>
                        <h3 class="property-title">Appartement vue Tour Eiffel</h3>
                        <div class="property-features">
                            <span class="property-feature">
                                <svg viewBox="0 0 24 24" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="3" y="3" width="18" height="18" rx="2"/></svg>
                                280 m²
                            </span>
                            <span class="property-feature">
                                <svg viewBox="0 0 24 24" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M3 9l9-7 9 7v11a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2z"/></svg>
                                5 pièces
                            </span>
                            <span class="property-feature">
                                <svg viewBox="0 0 24 24" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M22 12h-4l-3 9L9 3l-3 9H2"/></svg>
                                3 ch.
                            </span>
                        </div>
                        <div class="property-footer">
                            <span class="property-price">3 850 000 €</span>
                            <button class="property-details-btn">Voir</button>
                        </div>
                    </div>
                </div>

                <div class="property-card">
                    <div class="property-image-wrapper">
                        <img src="https://images.unsplash.com/photo-1600607687939-ce8a6c25118c?w=800&h=600&fit=crop" alt="Hôtel particulier" class="property-image">
                        <span class="property-badge">Nouveau</span>
                        <div class="property-favorite">
                            <svg viewBox="0 0 24 24" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                <path d="M20.84 4.61a5.5 5.5 0 0 0-7.78 0L12 5.67l-1.06-1.06a5.5 5.5 0 0 0-7.78 7.78l1.06 1.06L12 21.23l7.78-7.78 1.06-1.06a5.5 5.5 0 0 0 0-7.78z"/>
                            </svg>
                        </div>
                    </div>
                    <div class="property-content">
                        <div class="property-location">
                            <svg viewBox="0 0 24 24" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                <path d="M21 10c0 7-9 13-9 13s-9-6-9-13a9 9 0 0 1 18 0z"/>
                                <circle cx="12" cy="10" r="3"/>
                            </svg>
                            Paris 7ème - Invalides
                        </div>
                        <h3 class="property-title">Hôtel Particulier avec jardin</h3>
                        <div class="property-features">
                            <span class="property-feature">
                                <svg viewBox="0 0 24 24" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="3" y="3" width="18" height="18" rx="2"/></svg>
                                450 m²
                            </span>
                            <span class="property-feature">
                                <svg viewBox="0 0 24 24" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M3 9l9-7 9 7v11a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2z"/></svg>
                                8 pièces
                            </span>
                            <span class="property-feature">
                                <svg viewBox="0 0 24 24" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M22 12h-4l-3 9L9 3l-3 9H2"/></svg>
                                5 ch.
                            </span>
                        </div>
                        <div class="property-footer">
                            <span class="property-price">8 500 000 €</span>
                            <button class="property-details-btn">Voir</button>
                        </div>
                    </div>
                </div>

                <div class="property-card">
                    <div class="property-image-wrapper">
                        <img src="https://images.unsplash.com/photo-1600566753190-17f0baa2a6c3?w=800&h=600&fit=crop" alt="Penthouse" class="property-image">
                        <div class="property-favorite">
                            <svg viewBox="0 0 24 24" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                <path d="M20.84 4.61a5.5 5.5 0 0 0-7.78 0L12 5.67l-1.06-1.06a5.5 5.5 0 0 0-7.78 7.78l1.06 1.06L12 21.23l7.78-7.78 1.06-1.06a5.5 5.5 0 0 0 0-7.78z"/>
                            </svg>
                        </div>
                    </div>
                    <div class="property-content">
                        <div class="property-location">
                            <svg viewBox="0 0 24 24" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                <path d="M21 10c0 7-9 13-9 13s-9-6-9-13a9 9 0 0 1 18 0z"/>
                                <circle cx="12" cy="10" r="3"/>
                            </svg>
                            Paris 8ème - Champs-Élysées
                        </div>
                        <h3 class="property-title">Penthouse panoramique</h3>
                        <div class="property-features">
                            <span class="property-feature">
                                <svg viewBox="0 0 24 24" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="3" y="3" width="18" height="18" rx="2"/></svg>
                                320 m²
                            </span>
                            <span class="property-feature">
                                <svg viewBox="0 0 24 24" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M3 9l9-7 9 7v11a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2z"/></svg>
                                6 pièces
                            </span>
                            <span class="property-feature">
                                <svg viewBox="0 0 24 24" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M22 12h-4l-3 9L9 3l-3 9H2"/></svg>
                                4 ch.
                            </span>
                        </div>
                        <div class="property-footer">
                            <span class="property-price">5 200 000 €</span>
                            <button class="property-details-btn">Voir</button>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Featured Property -->
    <section id="featured" class="section featured-section">
        <div class="section-container">
            <div class="featured-grid">
                <div class="featured-images">
                    <img src="https://images.unsplash.com/photo-1512917774080-9991f1c4c750?w=900&h=700&fit=crop" alt="Villa Cap Ferrat" class="featured-image-main">
                    <img src="https://images.unsplash.com/photo-1507525428034-b723cf961d3e?w=400&h=300&fit=crop" alt="Vue mer" class="featured-image-secondary">
                </div>

                <div class="featured-content">
                    <span class="featured-badge">Bien d'exception</span>
                    <h2 class="featured-title">Villa contemporaine Cap Ferrat</h2>
                    <div class="featured-location">
                        <svg viewBox="0 0 24 24" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                            <path d="M21 10c0 7-9 13-9 13s-9-6-9-13a9 9 0 0 1 18 0z"/>
                            <circle cx="12" cy="10" r="3"/>
                        </svg>
                        Saint-Jean-Cap-Ferrat, Côte d'Azur
                    </div>
                    <p class="featured-description">
                        Exceptionnelle villa contemporaine face à la mer, offrant des prestations d'exception. Architecture signée, matériaux nobles, piscine à débordement et accès direct à la plage. Un joyau rare sur la Côte d'Azur.
                    </p>

                    <div class="featured-specs">
                        <div class="featured-spec">
                            <div class="featured-spec-value">650</div>
                            <div class="featured-spec-label">m² habitables</div>
                        </div>
                        <div class="featured-spec">
                            <div class="featured-spec-value">6</div>
                            <div class="featured-spec-label">Chambres</div>
                        </div>
                        <div class="featured-spec">
                            <div class="featured-spec-value">2500</div>
                            <div class="featured-spec-label">m² terrain</div>
                        </div>
                    </div>

                    <div class="featured-price">15 800 000 €</div>

                    <a href="#contact" class="btn-primary">
                        Demander une visite
                        <svg width="18" height="18" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 8l4 4m0 0l-4 4m4-4H3"/>
                        </svg>
                    </a>
                </div>
            </div>
        </div>
    </section>

    <!-- Services Section -->
    <section id="services" class="section services-section">
        <div class="section-container">
            <div class="section-header">
                <div class="section-header-content">
                    <div class="section-label">
                        <div class="section-label-line"></div>
                        <span class="section-label-text">Nos Services</span>
                    </div>
                    <h2 class="section-title">Un accompagnement <em>sur mesure</em></h2>
                </div>
            </div>

            <div class="services-grid">
                <div class="service-card">
                    <div class="service-icon">
                        <svg viewBox="0 0 24 24" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                            <circle cx="11" cy="11" r="8"/>
                            <path d="m21 21-4.35-4.35"/>
                        </svg>
                    </div>
                    <h3 class="service-title">Recherche personnalisée</h3>
                    <p class="service-text">Nous trouvons le bien qui correspond parfaitement à vos critères et aspirations.</p>
                </div>

                <div class="service-card">
                    <div class="service-icon">
                        <svg viewBox="0 0 24 24" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                            <path d="M12 2v4M12 18v4M4.93 4.93l2.83 2.83M16.24 16.24l2.83 2.83M2 12h4M18 12h4M4.93 19.07l2.83-2.83M16.24 7.76l2.83-2.83"/>
                        </svg>
                    </div>
                    <h3 class="service-title">Estimation gratuite</h3>
                    <p class="service-text">Évaluation précise de votre bien basée sur notre expertise du marché haut de gamme.</p>
                </div>

                <div class="service-card">
                    <div class="service-icon">
                        <svg viewBox="0 0 24 24" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                            <path d="M21 16V8a2 2 0 0 0-1-1.73l-7-4a2 2 0 0 0-2 0l-7 4A2 2 0 0 0 3 8v8a2 2 0 0 0 1 1.73l7 4a2 2 0 0 0 2 0l7-4A2 2 0 0 0 21 16z"/>
                        </svg>
                    </div>
                    <h3 class="service-title">Gestion locative</h3>
                    <p class="service-text">Gestion complète de vos biens locatifs haut de gamme en toute sérénité.</p>
                </div>

                <div class="service-card">
                    <div class="service-icon">
                        <svg viewBox="0 0 24 24" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                            <path d="M17 21v-2a4 4 0 0 0-4-4H5a4 4 0 0 0-4 4v2"/>
                            <circle cx="9" cy="7" r="4"/>
                            <path d="M23 21v-2a4 4 0 0 0-3-3.87"/>
                            <path d="M16 3.13a4 4 0 0 1 0 7.75"/>
                        </svg>
                    </div>
                    <h3 class="service-title">Conseil investissement</h3>
                    <p class="service-text">Accompagnement stratégique pour optimiser vos investissements immobiliers.</p>
                </div>
            </div>
        </div>
    </section>

    <!-- Testimonials -->
    <section id="testimonials" class="section testimonials-section">
        <div class="section-container">
            <div class="section-header">
                <div class="section-header-content">
                    <div class="section-label">
                        <div class="section-label-line"></div>
                        <span class="section-label-text">Témoignages</span>
                    </div>
                    <h2 class="section-title">Ils nous font <em>confiance</em></h2>
                </div>
            </div>

            <div class="testimonials-grid">
                <div class="testimonial-card">
                    <span class="testimonial-quote">"</span>
                    <p class="testimonial-text">Une équipe exceptionnelle qui a su comprendre nos attentes et nous trouver l'appartement parfait en moins de deux mois. Professionnalisme et discrétion au rendez-vous.</p>
                    <div class="testimonial-author">
                        <img src="https://images.unsplash.com/photo-1472099645785-5658abf4ff4e?w=100&h=100&fit=crop" alt="Marc D." class="testimonial-avatar">
                        <div>
                            <h4 class="testimonial-name">Marc D.</h4>
                            <span class="testimonial-role">Acquisition Paris 16ème</span>
                        </div>
                    </div>
                </div>

                <div class="testimonial-card">
                    <span class="testimonial-quote">"</span>
                    <p class="testimonial-text">Vente de notre hôtel particulier réalisée avec un accompagnement remarquable. Chaque étape a été gérée avec expertise et notre bien a trouvé acquéreur au prix souhaité.</p>
                    <div class="testimonial-author">
                        <img src="https://images.unsplash.com/photo-1494790108377-be9c29b29330?w=100&h=100&fit=crop" alt="Sophie L." class="testimonial-avatar">
                        <div>
                            <h4 class="testimonial-name">Sophie L.</h4>
                            <span class="testimonial-role">Vente Paris 7ème</span>
                        </div>
                    </div>
                </div>

                <div class="testimonial-card">
                    <span class="testimonial-quote">"</span>
                    <p class="testimonial-text">Recherche sur la Côte d'Azur pour notre résidence secondaire. L'agence a été d'une efficacité remarquable et nous a fait découvrir des propriétés exceptionnelles.</p>
                    <div class="testimonial-author">
                        <img src="https://images.unsplash.com/photo-1500648767791-00dcc994a43e?w=100&h=100&fit=crop" alt="Jean-Pierre M." class="testimonial-avatar">
                        <div>
                            <h4 class="testimonial-name">Jean-Pierre M.</h4>
                            <span class="testimonial-role">Acquisition Cap Ferrat</span>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- CTA Section -->
    <section class="cta-section">
        <div class="cta-container">
            <h2 class="cta-title">Vous avez un projet <em>immobilier</em> ?</h2>
            <p class="cta-text">Notre équipe d'experts est à votre disposition pour vous accompagner dans toutes vos démarches.</p>
            <div class="cta-buttons">
                <a href="#contact" class="btn-primary">
                    Prendre rendez-vous
                    <svg width="18" height="18" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 8l4 4m0 0l-4 4m4-4H3"/>
                    </svg>
                </a>
                <a href="tel:+33142000000" class="btn-secondary">01 42 00 00 00</a>
            </div>
        </div>
    </section>

    <!-- Contact Section -->
    <section id="contact" class="section contact-section">
        <div class="section-container">
            <div class="contact-grid">
                <div class="contact-info">
                    <div class="section-label">
                        <div class="section-label-line"></div>
                        <span class="section-label-text">Contact</span>
                    </div>
                    <h2 class="contact-title">Rencontrons-nous</h2>
                    <p class="contact-text">Notre équipe est à votre écoute pour répondre à toutes vos questions et vous accompagner dans vos projets immobiliers.</p>

                    <div class="contact-details">
                        <div class="contact-detail">
                            <div class="contact-detail-icon">
                                <svg viewBox="0 0 24 24" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                    <path d="M21 10c0 7-9 13-9 13s-9-6-9-13a9 9 0 0 1 18 0z"/>
                                    <circle cx="12" cy="10" r="3"/>
                                </svg>
                            </div>
                            <div>
                                <p class="contact-detail-label">Adresse</p>
                                <p class="contact-detail-value">88 Avenue des Champs-Élysées<br>75008 Paris</p>
                            </div>
                        </div>

                        <div class="contact-detail">
                            <div class="contact-detail-icon">
                                <svg viewBox="0 0 24 24" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                    <path d="M22 16.92v3a2 2 0 0 1-2.18 2 19.79 19.79 0 0 1-8.63-3.07 19.5 19.5 0 0 1-6-6 19.79 19.79 0 0 1-3.07-8.67A2 2 0 0 1 4.11 2h3a2 2 0 0 1 2 1.72"/>
                                </svg>
                            </div>
                            <div>
                                <p class="contact-detail-label">Téléphone</p>
                                <p class="contact-detail-value">01 42 00 00 00</p>
                            </div>
                        </div>

                        <div class="contact-detail">
                            <div class="contact-detail-icon">
                                <svg viewBox="0 0 24 24" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                    <path d="M4 4h16c1.1 0 2 .9 2 2v12c0 1.1-.9 2-2 2H4c-1.1 0-2-.9-2-2V6c0-1.1.9-2 2-2z"/>
                                    <polyline points="22,6 12,13 2,6"/>
                                </svg>
                            </div>
                            <div>
                                <p class="contact-detail-label">Email</p>
                                <p class="contact-detail-value">contact@prestige-immo.fr</p>
                            </div>
                        </div>
                    </div>
                </div>

                <form class="contact-form">
                    <div class="form-grid">
                        <div class="form-group">
                            <label class="form-label">Prénom</label>
                            <input type="text" class="form-input" placeholder="Votre prénom" required>
                        </div>
                        <div class="form-group">
                            <label class="form-label">Nom</label>
                            <input type="text" class="form-input" placeholder="Votre nom" required>
                        </div>
                        <div class="form-group">
                            <label class="form-label">Email</label>
                            <input type="email" class="form-input" placeholder="votre@email.com" required>
                        </div>
                        <div class="form-group">
                            <label class="form-label">Téléphone</label>
                            <input type="tel" class="form-input" placeholder="+33 6 XX XX XX XX">
                        </div>
                        <div class="form-group full">
                            <label class="form-label">Type de projet</label>
                            <select class="form-select">
                                <option value="">Sélectionner</option>
                                <option value="achat">Achat</option>
                                <option value="vente">Vente</option>
                                <option value="estimation">Estimation</option>
                                <option value="location">Location</option>
                                <option value="gestion">Gestion locative</option>
                            </select>
                        </div>
                        <div class="form-group full">
                            <label class="form-label">Message</label>
                            <textarea class="form-textarea" placeholder="Décrivez votre projet..."></textarea>
                        </div>
                        <button type="submit" class="form-submit">Envoyer ma demande</button>
                    </div>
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
                        <div class="footer-logo-icon">
                            <svg viewBox="0 0 24 24"><path d="M10 20v-6h4v6h5v-8h3L12 3 2 12h3v8z"/></svg>
                        </div>
                        <span class="footer-logo-text">Prestige</span>
                    </div>
                    <p class="footer-description">Votre partenaire de confiance pour l'immobilier de prestige à Paris et sur la Côte d'Azur depuis 25 ans.</p>
                    <div class="footer-social">
                        <a href="#"><svg viewBox="0 0 24 24"><path d="M12,2.16c3.2,0,3.58,0,4.85.07,3.25.15,4.77,1.69,4.92,4.92.06,1.27.07,1.65.07,4.85s0,3.58-.07,4.85c-.15,3.23-1.66,4.77-4.92,4.92-1.27.06-1.65.07-4.85.07s-3.58,0-4.85-.07c-3.26-.15-4.77-1.7-4.92-4.92-.06-1.27-.07-1.65-.07-4.85s0-3.58.07-4.85C2.38,3.92,3.9,2.38,7.15,2.23,8.42,2.18,8.8,2.16,12,2.16Z"/></svg></a>
                        <a href="#"><svg viewBox="0 0 24 24"><path d="M18.77,7.46H14.5v-1.9c0-.9.6-1.1,1-1.1h3V.5h-4.33C10.24.5,9.5,3.44,9.5,5.32v2.15h-3v4h3v12h5v-12h3.85l.42-4Z"/></svg></a>
                        <a href="#"><svg viewBox="0 0 24 24"><path d="M20.447 20.452h-3.554v-5.569c0-1.328-.027-3.037-1.852-3.037-1.853 0-2.136 1.445-2.136 2.939v5.667H9.351V9h3.414v1.561h.046c.477-.9 1.637-1.85 3.37-1.85 3.601 0 4.267 2.37 4.267 5.455v6.286zM5.337 7.433c-1.144 0-2.063-.926-2.063-2.065 0-1.138.92-2.063 2.063-2.063 1.14 0 2.064.925 2.064 2.063 0 1.139-.925 2.065-2.064 2.065zm1.782 13.019H3.555V9h3.564v11.452zM22.225 0H1.771C.792 0 0 .774 0 1.729v20.542C0 23.227.792 24 1.771 24h20.451C23.2 24 24 23.227 24 22.271V1.729C24 .774 23.2 0 22.222 0h.003z"/></svg></a>
                    </div>
                </div>

                <div>
                    <h4 class="footer-title">Navigation</h4>
                    <ul class="footer-links">
                        <li><a href="#">Nos biens</a></li>
                        <li><a href="#">Services</a></li>
                        <li><a href="#">L'agence</a></li>
                        <li><a href="#">Actualités</a></li>
                        <li><a href="#">Contact</a></li>
                    </ul>
                </div>

                <div>
                    <h4 class="footer-title">Quartiers</h4>
                    <ul class="footer-links">
                        <li><a href="#">Paris 16ème</a></li>
                        <li><a href="#">Paris 7ème</a></li>
                        <li><a href="#">Paris 8ème</a></li>
                        <li><a href="#">Neuilly-sur-Seine</a></li>
                        <li><a href="#">Saint-Tropez</a></li>
                    </ul>
                </div>

                <div>
                    <h4 class="footer-title">Contact</h4>
                    <ul class="footer-links">
                        <li>88 Av. des Champs-Élysées</li>
                        <li>75008 Paris</li>
                        <li>01 42 00 00 00</li>
                        <li>contact@prestige-immo.fr</li>
                    </ul>
                </div>
            </div>

            <div class="footer-bottom">
                <p class="footer-copyright">&copy; 2024 Prestige Immobilier. Tous droits réservés.</p>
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
        // Navigation scroll
        const nav = document.querySelector('.nav');
        window.addEventListener('scroll', () => {
            if (window.scrollY > 100) {
                nav.classList.add('scrolled');
            } else {
                nav.classList.remove('scrolled');
            }
        });

        // Hero Slider
        const slides = document.querySelectorAll('.hero-slide');
        const dots = document.querySelectorAll('.slider-dot');
        let currentSlide = 0;

        function showSlide(index) {
            slides.forEach(slide => slide.classList.remove('active'));
            dots.forEach(dot => dot.classList.remove('active'));
            slides[index].classList.add('active');
            dots[index].classList.add('active');
        }

        dots.forEach((dot, index) => {
            dot.addEventListener('click', () => {
                currentSlide = index;
                showSlide(currentSlide);
            });
        });

        setInterval(() => {
            currentSlide = (currentSlide + 1) % slides.length;
            showSlide(currentSlide);
        }, 5000);

        // GSAP Animations
        document.addEventListener('DOMContentLoaded', function() {
            gsap.registerPlugin(ScrollTrigger);

            // Hero animations
            const heroTl = gsap.timeline();
            heroTl
                .fromTo('.hero-label',
                    { x: -50, opacity: 0, visibility: 'visible' },
                    { x: 0, opacity: 1, duration: 0.8 })
                .fromTo('.hero-title',
                    { y: 50, opacity: 0, visibility: 'visible' },
                    { y: 0, opacity: 1, duration: 1 }, '-=0.4')
                .fromTo('.hero-subtitle',
                    { y: 30, opacity: 0, visibility: 'visible' },
                    { y: 0, opacity: 1, duration: 0.8 }, '-=0.6')
                .fromTo('.hero-buttons',
                    { y: 30, opacity: 0, visibility: 'visible' },
                    { y: 0, opacity: 1, duration: 0.6 }, '-=0.4')
                .fromTo('.hero-stats',
                    { x: 50, opacity: 0, visibility: 'visible' },
                    { x: 0, opacity: 1, duration: 0.8 }, '-=0.8');

            // Search box
            gsap.fromTo('.search-box',
                { y: 50, opacity: 0, visibility: 'visible' },
                {
                    scrollTrigger: { trigger: '.search-section', start: 'top 90%' },
                    y: 0, opacity: 1, duration: 1, ease: 'power3.out'
                }
            );

            // Property cards
            gsap.fromTo('.property-card',
                { y: 60, opacity: 0, visibility: 'visible' },
                {
                    scrollTrigger: { trigger: '.properties-grid', start: 'top 80%' },
                    y: 0, opacity: 1, stagger: 0.15, duration: 0.8, ease: 'power3.out'
                }
            );

            // Featured section
            gsap.fromTo('.featured-images',
                { x: -80, opacity: 0, visibility: 'visible' },
                {
                    scrollTrigger: { trigger: '.featured-section', start: 'top 70%' },
                    x: 0, opacity: 1, duration: 1.2, ease: 'power3.out'
                }
            );

            gsap.fromTo('.featured-content > *',
                { y: 40, opacity: 0, visibility: 'visible' },
                {
                    scrollTrigger: { trigger: '.featured-content', start: 'top 80%' },
                    y: 0, opacity: 1, stagger: 0.1, duration: 0.8, ease: 'power3.out'
                }
            );

            // Services
            gsap.fromTo('.service-card',
                { y: 50, opacity: 0, visibility: 'visible' },
                {
                    scrollTrigger: { trigger: '.services-grid', start: 'top 80%' },
                    y: 0, opacity: 1, stagger: 0.1, duration: 0.8, ease: 'power3.out'
                }
            );

            // Testimonials
            gsap.fromTo('.testimonial-card',
                { y: 50, opacity: 0, visibility: 'visible' },
                {
                    scrollTrigger: { trigger: '.testimonials-grid', start: 'top 80%' },
                    y: 0, opacity: 1, stagger: 0.15, duration: 0.8, ease: 'power3.out'
                }
            );

            // Contact section
            gsap.fromTo('.contact-info',
                { x: -50, opacity: 0, visibility: 'visible' },
                {
                    scrollTrigger: { trigger: '.contact-grid', start: 'top 80%' },
                    x: 0, opacity: 1, duration: 1, ease: 'power3.out'
                }
            );

            gsap.fromTo('.contact-form',
                { x: 50, opacity: 0, visibility: 'visible' },
                {
                    scrollTrigger: { trigger: '.contact-grid', start: 'top 80%' },
                    x: 0, opacity: 1, duration: 1, ease: 'power3.out'
                }
            );
        });
    </script>
</body>
</html>
