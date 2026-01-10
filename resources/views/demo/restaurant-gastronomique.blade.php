<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Le Jardin Secret - Restaurant Gastronomique | Cuisine d'Exception</title>
    <meta name="description" content="Le Jardin Secret - Restaurant gastronomique étoilé. Vivez une expérience culinaire unique dans un cadre d'exception. Réservez votre table.">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Cormorant+Garamond:ital,wght@0,400;0,500;0,600;0,700;1,400;1,500&family=Montserrat:wght@300;400;500;600&display=swap" rel="stylesheet">
    <script src="https://cdnjs.cloudflare.com/ajax/libs/gsap/3.12.2/gsap.min.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/gsap/3.12.2/ScrollTrigger.min.js"></script>
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        :root {
            --gold: #c9a962;
            --gold-light: #e2d1a2;
            --gold-dark: #9f7f3d;
            --black: #0d0d0d;
            --black-light: #1a1a1a;
            --black-card: #141414;
            --white: #ffffff;
            --cream: #f5f0e8;
            --gray: #888888;
            --gray-light: #aaaaaa;
        }

        html {
            scroll-behavior: smooth;
        }

        body {
            font-family: 'Montserrat', sans-serif;
            background: var(--black);
            color: var(--white);
            overflow-x: hidden;
            line-height: 1.6;
        }

        /* Luxury Lines Decoration */
        .luxury-lines {
            position: fixed;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            pointer-events: none;
            z-index: 0;
        }

        .luxury-lines::before,
        .luxury-lines::after {
            content: '';
            position: absolute;
            background: linear-gradient(to bottom, transparent, var(--gold), transparent);
            opacity: 0.03;
        }

        .luxury-lines::before {
            left: 10%;
            top: 0;
            width: 1px;
            height: 100%;
        }

        .luxury-lines::after {
            right: 10%;
            top: 0;
            width: 1px;
            height: 100%;
        }

        /* Navigation */
        .nav {
            position: fixed;
            top: 0;
            left: 0;
            right: 0;
            z-index: 1000;
            padding: 1.5rem 3rem;
            transition: all 0.5s ease;
        }

        .nav.scrolled {
            background: rgba(13, 13, 13, 0.95);
            backdrop-filter: blur(20px);
            padding: 1rem 3rem;
        }

        .nav-container {
            max-width: 1400px;
            margin: 0 auto;
            display: flex;
            justify-content: space-between;
            align-items: center;
        }

        .logo {
            text-decoration: none;
        }

        .logo-text {
            font-family: 'Cormorant Garamond', serif;
            font-size: 1.8rem;
            font-weight: 600;
            color: var(--white);
            letter-spacing: 3px;
        }

        .logo-text span {
            color: var(--gold);
        }

        .nav-links {
            display: flex;
            gap: 3rem;
            list-style: none;
        }

        .nav-links a {
            color: var(--gray-light);
            text-decoration: none;
            font-size: 0.85rem;
            font-weight: 400;
            letter-spacing: 2px;
            text-transform: uppercase;
            transition: all 0.3s ease;
            position: relative;
        }

        .nav-links a::after {
            content: '';
            position: absolute;
            bottom: -5px;
            left: 0;
            width: 0;
            height: 1px;
            background: var(--gold);
            transition: width 0.3s ease;
        }

        .nav-links a:hover {
            color: var(--gold);
        }

        .nav-links a:hover::after {
            width: 100%;
        }

        .nav-cta {
            padding: 0.75rem 2rem;
            background: transparent;
            border: 1px solid var(--gold);
            color: var(--gold);
            font-family: 'Montserrat', sans-serif;
            font-size: 0.8rem;
            font-weight: 500;
            letter-spacing: 2px;
            text-transform: uppercase;
            cursor: pointer;
            transition: all 0.4s ease;
            text-decoration: none;
        }

        .nav-cta:hover {
            background: var(--gold);
            color: var(--black);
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
            width: 30px;
            height: 1px;
            background: var(--gold);
            transition: all 0.3s ease;
        }

        /* Hero Section */
        .hero {
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            position: relative;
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
            background: linear-gradient(to bottom, rgba(13, 13, 13, 0.3), rgba(13, 13, 13, 0.8));
        }

        .hero-content {
            position: relative;
            z-index: 10;
            text-align: center;
            max-width: 900px;
            padding: 2rem;
        }

        .hero-decoration {
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 2rem;
            margin-bottom: 2rem;
        }

        .hero-decoration-line {
            width: 100px;
            height: 1px;
            background: var(--gold);
        }

        .hero-decoration-star {
            color: var(--gold);
            font-size: 0.8rem;
        }

        .hero-subtitle {
            font-family: 'Montserrat', sans-serif;
            font-size: 0.9rem;
            font-weight: 300;
            letter-spacing: 6px;
            text-transform: uppercase;
            color: var(--gold);
            margin-bottom: 1.5rem;
        }

        .hero-title {
            font-family: 'Cormorant Garamond', serif;
            font-size: clamp(3rem, 8vw, 6rem);
            font-weight: 400;
            line-height: 1.1;
            margin-bottom: 2rem;
            font-style: italic;
        }

        .hero-description {
            font-size: 1.1rem;
            font-weight: 300;
            color: var(--gray-light);
            max-width: 600px;
            margin: 0 auto 3rem;
            line-height: 1.8;
        }

        .hero-buttons {
            display: flex;
            gap: 2rem;
            justify-content: center;
            flex-wrap: wrap;
        }

        .btn-primary {
            padding: 1.25rem 3rem;
            background: var(--gold);
            border: none;
            color: var(--black);
            font-family: 'Montserrat', sans-serif;
            font-size: 0.85rem;
            font-weight: 500;
            letter-spacing: 3px;
            text-transform: uppercase;
            cursor: pointer;
            transition: all 0.4s ease;
            text-decoration: none;
        }

        .btn-primary:hover {
            background: var(--gold-light);
            transform: translateY(-3px);
        }

        .btn-secondary {
            padding: 1.25rem 3rem;
            background: transparent;
            border: 1px solid var(--white);
            color: var(--white);
            font-family: 'Montserrat', sans-serif;
            font-size: 0.85rem;
            font-weight: 400;
            letter-spacing: 3px;
            text-transform: uppercase;
            cursor: pointer;
            transition: all 0.4s ease;
            text-decoration: none;
        }

        .btn-secondary:hover {
            background: var(--white);
            color: var(--black);
        }

        .hero-scroll {
            position: absolute;
            bottom: 3rem;
            left: 50%;
            transform: translateX(-50%);
            display: flex;
            flex-direction: column;
            align-items: center;
            gap: 1rem;
            color: var(--gray);
            font-size: 0.75rem;
            letter-spacing: 3px;
            text-transform: uppercase;
        }

        .hero-scroll-line {
            width: 1px;
            height: 60px;
            background: linear-gradient(to bottom, var(--gold), transparent);
            animation: scrollLine 2s infinite;
        }

        @keyframes scrollLine {
            0% { transform: scaleY(0); transform-origin: top; }
            50% { transform: scaleY(1); transform-origin: top; }
            51% { transform: scaleY(1); transform-origin: bottom; }
            100% { transform: scaleY(0); transform-origin: bottom; }
        }

        /* Section Common */
        .section {
            padding: 8rem 2rem;
            position: relative;
            z-index: 10;
        }

        .section-container {
            max-width: 1400px;
            margin: 0 auto;
        }

        .section-header {
            text-align: center;
            margin-bottom: 5rem;
        }

        .section-label {
            font-size: 0.8rem;
            font-weight: 400;
            letter-spacing: 4px;
            text-transform: uppercase;
            color: var(--gold);
            margin-bottom: 1.5rem;
            display: block;
        }

        .section-title {
            font-family: 'Cormorant Garamond', serif;
            font-size: clamp(2.5rem, 5vw, 4rem);
            font-weight: 400;
            font-style: italic;
            margin-bottom: 1.5rem;
        }

        .section-divider {
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 1.5rem;
        }

        .section-divider-line {
            width: 60px;
            height: 1px;
            background: var(--gold);
        }

        .section-divider-icon {
            color: var(--gold);
            font-size: 1.2rem;
        }

        /* About Section */
        .about-section {
            background: var(--black);
        }

        .about-grid {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 6rem;
            align-items: center;
        }

        .about-images {
            position: relative;
        }

        .about-image-main {
            width: 80%;
            aspect-ratio: 3/4;
            object-fit: cover;
        }

        .about-image-secondary {
            position: absolute;
            bottom: -3rem;
            right: 0;
            width: 60%;
            aspect-ratio: 4/3;
            object-fit: cover;
            border: 8px solid var(--black);
        }

        .about-badge {
            position: absolute;
            top: -2rem;
            right: 10%;
            width: 120px;
            height: 120px;
            background: var(--gold);
            border-radius: 50%;
            display: flex;
            flex-direction: column;
            align-items: center;
            justify-content: center;
            color: var(--black);
        }

        .about-badge-number {
            font-family: 'Cormorant Garamond', serif;
            font-size: 2.5rem;
            font-weight: 600;
            line-height: 1;
        }

        .about-badge-text {
            font-size: 0.65rem;
            letter-spacing: 1px;
            text-transform: uppercase;
        }

        .about-content {
            padding-left: 2rem;
        }

        .about-label {
            font-size: 0.8rem;
            font-weight: 400;
            letter-spacing: 4px;
            text-transform: uppercase;
            color: var(--gold);
            margin-bottom: 1.5rem;
        }

        .about-title {
            font-family: 'Cormorant Garamond', serif;
            font-size: 3rem;
            font-weight: 400;
            font-style: italic;
            margin-bottom: 2rem;
            line-height: 1.2;
        }

        .about-text {
            color: var(--gray-light);
            font-size: 1rem;
            font-weight: 300;
            line-height: 1.9;
            margin-bottom: 2rem;
        }

        .about-signature {
            font-family: 'Cormorant Garamond', serif;
            font-size: 1.8rem;
            font-style: italic;
            color: var(--gold);
            margin-top: 2rem;
        }

        /* Menu Section */
        .menu-section {
            background: var(--black-light);
            position: relative;
            overflow: hidden;
        }

        .menu-section::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            right: 0;
            bottom: 0;
            background: url("data:image/svg+xml,%3Csvg width='60' height='60' viewBox='0 0 60 60' xmlns='http://www.w3.org/2000/svg'%3E%3Cpath d='M30 0l30 30-30 30L0 30z' fill='%23c9a962' fill-opacity='0.02'/%3E%3C/svg%3E");
            pointer-events: none;
        }

        .menu-categories {
            display: flex;
            justify-content: center;
            gap: 3rem;
            margin-bottom: 4rem;
            flex-wrap: wrap;
        }

        .menu-category {
            padding: 0.75rem 2rem;
            background: transparent;
            border: 1px solid rgba(201, 169, 98, 0.3);
            color: var(--gray-light);
            font-family: 'Montserrat', sans-serif;
            font-size: 0.8rem;
            font-weight: 400;
            letter-spacing: 2px;
            text-transform: uppercase;
            cursor: pointer;
            transition: all 0.4s ease;
        }

        .menu-category:hover,
        .menu-category.active {
            background: var(--gold);
            border-color: var(--gold);
            color: var(--black);
        }

        .menu-grid {
            display: grid;
            grid-template-columns: repeat(2, 1fr);
            gap: 3rem;
        }

        .menu-item {
            display: flex;
            gap: 1.5rem;
            padding: 2rem;
            background: rgba(20, 20, 20, 0.6);
            border: 1px solid rgba(201, 169, 98, 0.1);
            transition: all 0.4s ease;
        }

        .menu-item:hover {
            border-color: rgba(201, 169, 98, 0.3);
            transform: translateY(-5px);
        }

        .menu-item-image {
            width: 100px;
            height: 100px;
            border-radius: 50%;
            object-fit: cover;
            flex-shrink: 0;
        }

        .menu-item-content {
            flex: 1;
        }

        .menu-item-header {
            display: flex;
            justify-content: space-between;
            align-items: flex-start;
            margin-bottom: 0.75rem;
        }

        .menu-item-name {
            font-family: 'Cormorant Garamond', serif;
            font-size: 1.5rem;
            font-weight: 500;
        }

        .menu-item-price {
            font-family: 'Cormorant Garamond', serif;
            font-size: 1.5rem;
            color: var(--gold);
        }

        .menu-item-description {
            color: var(--gray);
            font-size: 0.9rem;
            font-weight: 300;
            line-height: 1.7;
        }

        .menu-item-tags {
            display: flex;
            gap: 0.5rem;
            margin-top: 1rem;
        }

        .menu-item-tag {
            padding: 0.25rem 0.75rem;
            background: rgba(201, 169, 98, 0.1);
            font-size: 0.7rem;
            letter-spacing: 1px;
            text-transform: uppercase;
            color: var(--gold);
        }

        /* Chef Section */
        .chef-section {
            background: var(--black);
        }

        .chef-grid {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 6rem;
            align-items: center;
        }

        .chef-content {
            order: 2;
        }

        .chef-image-wrapper {
            position: relative;
            order: 1;
        }

        .chef-image {
            width: 100%;
            aspect-ratio: 3/4;
            object-fit: cover;
        }

        .chef-frame {
            position: absolute;
            top: 2rem;
            left: 2rem;
            right: -2rem;
            bottom: -2rem;
            border: 1px solid var(--gold);
            pointer-events: none;
        }

        .chef-quote {
            font-family: 'Cormorant Garamond', serif;
            font-size: 2rem;
            font-style: italic;
            line-height: 1.5;
            margin-bottom: 2rem;
            position: relative;
            padding-left: 3rem;
        }

        .chef-quote::before {
            content: '"';
            position: absolute;
            left: 0;
            top: -1rem;
            font-size: 5rem;
            color: var(--gold);
            opacity: 0.5;
            font-family: 'Cormorant Garamond', serif;
        }

        .chef-name {
            font-family: 'Cormorant Garamond', serif;
            font-size: 1.5rem;
            color: var(--gold);
            margin-bottom: 0.5rem;
        }

        .chef-title {
            font-size: 0.85rem;
            color: var(--gray);
            letter-spacing: 2px;
            text-transform: uppercase;
        }

        .chef-awards {
            display: flex;
            gap: 2rem;
            margin-top: 3rem;
            padding-top: 3rem;
            border-top: 1px solid rgba(201, 169, 98, 0.2);
        }

        .chef-award {
            text-align: center;
        }

        .chef-award-icon {
            color: var(--gold);
            font-size: 2rem;
            margin-bottom: 0.5rem;
        }

        .chef-award-text {
            font-size: 0.75rem;
            color: var(--gray);
            letter-spacing: 1px;
            text-transform: uppercase;
        }

        /* Ambiance Section */
        .ambiance-section {
            padding: 0;
            position: relative;
        }

        .ambiance-gallery {
            display: grid;
            grid-template-columns: repeat(4, 1fr);
            gap: 0;
        }

        .ambiance-item {
            position: relative;
            overflow: hidden;
            aspect-ratio: 1;
        }

        .ambiance-item img {
            width: 100%;
            height: 100%;
            object-fit: cover;
            transition: transform 0.8s ease;
        }

        .ambiance-item:hover img {
            transform: scale(1.1);
        }

        .ambiance-overlay {
            position: absolute;
            inset: 0;
            background: rgba(13, 13, 13, 0.6);
            display: flex;
            align-items: center;
            justify-content: center;
            opacity: 0;
            transition: opacity 0.4s ease;
        }

        .ambiance-item:hover .ambiance-overlay {
            opacity: 1;
        }

        .ambiance-text {
            font-family: 'Cormorant Garamond', serif;
            font-size: 1.5rem;
            font-style: italic;
            color: var(--gold);
        }

        /* Reservation Section */
        .reservation-section {
            background: linear-gradient(to right, var(--black) 50%, var(--black-light) 50%);
        }

        .reservation-grid {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 0;
        }

        .reservation-info {
            padding: 4rem;
            padding-right: 6rem;
        }

        .reservation-title {
            font-family: 'Cormorant Garamond', serif;
            font-size: 3rem;
            font-style: italic;
            margin-bottom: 2rem;
        }

        .reservation-text {
            color: var(--gray-light);
            font-weight: 300;
            line-height: 1.8;
            margin-bottom: 3rem;
        }

        .reservation-details {
            display: flex;
            flex-direction: column;
            gap: 1.5rem;
        }

        .reservation-detail {
            display: flex;
            align-items: flex-start;
            gap: 1.5rem;
        }

        .reservation-detail-icon {
            color: var(--gold);
            font-size: 1.2rem;
            margin-top: 0.25rem;
        }

        .reservation-detail-label {
            font-size: 0.75rem;
            color: var(--gray);
            letter-spacing: 2px;
            text-transform: uppercase;
            margin-bottom: 0.25rem;
        }

        .reservation-detail-value {
            font-family: 'Cormorant Garamond', serif;
            font-size: 1.3rem;
        }

        .reservation-form-wrapper {
            padding: 4rem;
            padding-left: 6rem;
        }

        .reservation-form {
            display: flex;
            flex-direction: column;
            gap: 2rem;
        }

        .form-row {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 2rem;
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
            font-size: 0.75rem;
            letter-spacing: 2px;
            text-transform: uppercase;
            color: var(--gray);
        }

        .form-input,
        .form-select,
        .form-textarea {
            padding: 1rem 0;
            background: transparent;
            border: none;
            border-bottom: 1px solid rgba(201, 169, 98, 0.3);
            color: var(--white);
            font-family: 'Montserrat', sans-serif;
            font-size: 1rem;
            transition: border-color 0.3s ease;
        }

        .form-input:focus,
        .form-select:focus,
        .form-textarea:focus {
            outline: none;
            border-color: var(--gold);
        }

        .form-input::placeholder {
            color: var(--gray);
        }

        .form-select option {
            background: var(--black);
        }

        .form-textarea {
            resize: vertical;
            min-height: 100px;
        }

        .form-submit {
            padding: 1.25rem 3rem;
            background: var(--gold);
            border: none;
            color: var(--black);
            font-family: 'Montserrat', sans-serif;
            font-size: 0.85rem;
            font-weight: 500;
            letter-spacing: 3px;
            text-transform: uppercase;
            cursor: pointer;
            transition: all 0.4s ease;
            align-self: flex-start;
        }

        .form-submit:hover {
            background: var(--gold-light);
            transform: translateY(-3px);
        }

        /* Testimonials */
        .testimonials-section {
            background: var(--black);
        }

        .testimonials-slider {
            max-width: 800px;
            margin: 0 auto;
            text-align: center;
        }

        .testimonial-quote {
            font-family: 'Cormorant Garamond', serif;
            font-size: 2rem;
            font-style: italic;
            line-height: 1.6;
            margin-bottom: 3rem;
            position: relative;
        }

        .testimonial-quote::before {
            content: '"';
            display: block;
            font-size: 6rem;
            color: var(--gold);
            opacity: 0.3;
            line-height: 0.5;
            margin-bottom: 1rem;
        }

        .testimonial-author {
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 1.5rem;
        }

        .testimonial-avatar {
            width: 70px;
            height: 70px;
            border-radius: 50%;
            object-fit: cover;
            border: 2px solid var(--gold);
        }

        .testimonial-name {
            font-family: 'Cormorant Garamond', serif;
            font-size: 1.3rem;
            margin-bottom: 0.25rem;
        }

        .testimonial-source {
            font-size: 0.8rem;
            color: var(--gold);
            letter-spacing: 1px;
        }

        .testimonial-rating {
            display: flex;
            gap: 0.25rem;
            justify-content: center;
            margin-top: 2rem;
        }

        .testimonial-rating svg {
            width: 20px;
            height: 20px;
            fill: var(--gold);
        }

        /* Footer */
        .footer {
            background: var(--black-light);
            padding: 5rem 2rem 2rem;
            border-top: 1px solid rgba(201, 169, 98, 0.1);
        }

        .footer-container {
            max-width: 1200px;
            margin: 0 auto;
        }

        .footer-grid {
            display: grid;
            grid-template-columns: 2fr 1fr 1fr 1fr;
            gap: 4rem;
            margin-bottom: 4rem;
        }

        .footer-brand {
            max-width: 300px;
        }

        .footer-logo {
            font-family: 'Cormorant Garamond', serif;
            font-size: 2rem;
            font-weight: 600;
            margin-bottom: 1.5rem;
            letter-spacing: 2px;
        }

        .footer-logo span {
            color: var(--gold);
        }

        .footer-description {
            color: var(--gray);
            font-size: 0.95rem;
            line-height: 1.8;
            font-weight: 300;
        }

        .footer-title {
            font-family: 'Cormorant Garamond', serif;
            font-size: 1.3rem;
            margin-bottom: 1.5rem;
        }

        .footer-links {
            list-style: none;
            display: flex;
            flex-direction: column;
            gap: 0.75rem;
        }

        .footer-links a {
            color: var(--gray);
            text-decoration: none;
            font-size: 0.9rem;
            transition: color 0.3s ease;
        }

        .footer-links a:hover {
            color: var(--gold);
        }

        .footer-social {
            display: flex;
            gap: 1rem;
            margin-top: 1.5rem;
        }

        .footer-social a {
            width: 45px;
            height: 45px;
            border: 1px solid rgba(201, 169, 98, 0.3);
            display: flex;
            align-items: center;
            justify-content: center;
            transition: all 0.3s ease;
        }

        .footer-social a:hover {
            background: var(--gold);
            border-color: var(--gold);
        }

        .footer-social svg {
            width: 18px;
            height: 18px;
            fill: var(--gold);
            transition: fill 0.3s ease;
        }

        .footer-social a:hover svg {
            fill: var(--black);
        }

        .footer-bottom {
            padding-top: 2rem;
            border-top: 1px solid rgba(201, 169, 98, 0.1);
            display: flex;
            justify-content: space-between;
            align-items: center;
            flex-wrap: wrap;
            gap: 1rem;
        }

        .footer-copyright {
            color: var(--gray);
            font-size: 0.85rem;
        }

        /* Demo Badge */
        .demo-badge {
            position: fixed;
            bottom: 2rem;
            right: 2rem;
            background: rgba(20, 20, 20, 0.95);
            backdrop-filter: blur(20px);
            border: 1px solid rgba(201, 169, 98, 0.3);
            padding: 0.75rem 1.5rem;
            display: flex;
            align-items: center;
            gap: 0.75rem;
            z-index: 1000;
            transition: all 0.3s ease;
            text-decoration: none;
        }

        .demo-badge:hover {
            transform: translateY(-3px);
            border-color: var(--gold);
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
            color: var(--white);
        }

        /* Animation elements - hidden before GSAP loads */
        .hero-decoration, .hero-subtitle, .hero-title, .hero-description,
        .hero-buttons, .hero-scroll,
        .about-image-main, .about-image-secondary, .about-badge, .about-content > *,
        .menu-item, .chef-image-wrapper, .chef-content > *,
        .ambiance-item, .reservation-info > *, .reservation-form-wrapper,
        .testimonials-slider > * {
            visibility: hidden;
        }

        /* Responsive */
        @media (max-width: 1200px) {
            .menu-grid {
                grid-template-columns: 1fr;
            }

            .about-grid,
            .chef-grid {
                gap: 4rem;
            }
        }

        @media (max-width: 1024px) {
            /* Sections padding */
            .section {
                padding: 6rem 1.5rem;
            }

            /* Navigation */
            .nav {
                padding: 1.25rem 2rem;
            }

            .nav.scrolled {
                padding: 1rem 2rem;
            }

            .logo-text {
                font-size: 1.5rem;
                letter-spacing: 2px;
            }

            .nav-links {
                gap: 2rem;
            }

            .nav-links a {
                font-size: 0.8rem;
            }

            /* Hero */
            .hero-title {
                font-size: clamp(2.5rem, 7vw, 5rem);
            }

            .hero-description {
                font-size: 1rem;
            }

            .btn-primary,
            .btn-secondary {
                padding: 1rem 2.5rem;
                font-size: 0.8rem;
            }

            /* Section headers */
            .section-title {
                font-size: clamp(2rem, 4.5vw, 3.5rem);
            }

            .section-header {
                margin-bottom: 4rem;
            }
        }

        @media (max-width: 992px) {
            .about-grid,
            .chef-grid,
            .reservation-grid {
                grid-template-columns: 1fr;
            }

            .chef-content {
                order: 1;
            }

            .chef-image-wrapper {
                order: 2;
                max-width: 500px;
                margin: 0 auto;
            }

            .about-images {
                max-width: 500px;
                margin: 0 auto 4rem;
            }

            .reservation-section {
                background: var(--black-light);
            }

            .reservation-info,
            .reservation-form-wrapper {
                padding: 3rem 2rem;
            }

            .ambiance-gallery {
                grid-template-columns: repeat(2, 1fr);
            }

            .footer-grid {
                grid-template-columns: 1fr 1fr;
            }
        }

        @media (max-width: 768px) {
            /* Navigation */
            .nav {
                padding: 1rem 1.5rem;
            }

            .nav.scrolled {
                padding: 0.875rem 1.5rem;
            }

            .logo-text {
                font-size: 1.3rem;
                letter-spacing: 1.5px;
            }

            .nav-links {
                display: none;
            }

            .nav-cta {
                display: none;
            }

            .mobile-menu-btn {
                display: flex;
            }

            /* Hero */
            .hero-content {
                padding: 1.5rem;
            }

            .hero-decoration-line {
                width: 60px;
            }

            .hero-decoration {
                gap: 1.5rem;
                margin-bottom: 1.5rem;
            }

            .hero-subtitle {
                font-size: 0.75rem;
                letter-spacing: 4px;
                margin-bottom: 1rem;
            }

            .hero-title {
                font-size: clamp(2rem, 6vw, 3.5rem);
                margin-bottom: 1.5rem;
            }

            .hero-description {
                font-size: 0.95rem;
                margin-bottom: 2rem;
            }

            .hero-buttons {
                flex-direction: column;
                gap: 1rem;
                width: 100%;
            }

            .btn-primary,
            .btn-secondary {
                width: 100%;
                padding: 1rem 2rem;
                font-size: 0.75rem;
                letter-spacing: 2px;
            }

            .hero-scroll {
                bottom: 2rem;
                font-size: 0.7rem;
            }

            .hero-scroll-line {
                height: 40px;
            }

            /* Sections */
            .section {
                padding: 4rem 1.5rem;
            }

            .section-header {
                margin-bottom: 3rem;
            }

            .section-label {
                font-size: 0.75rem;
                letter-spacing: 3px;
                margin-bottom: 1rem;
            }

            .section-title {
                font-size: clamp(1.8rem, 5vw, 2.5rem);
                margin-bottom: 1rem;
            }

            .section-divider {
                gap: 1rem;
            }

            .section-divider-line {
                width: 40px;
            }

            /* About Section */
            .about-content {
                padding-left: 0;
            }

            .about-label {
                font-size: 0.75rem;
                letter-spacing: 3px;
                margin-bottom: 1rem;
            }

            .about-title {
                font-size: clamp(1.8rem, 5vw, 2.5rem);
                margin-bottom: 1.5rem;
            }

            .about-text {
                font-size: 0.95rem;
                margin-bottom: 1.5rem;
            }

            .about-signature {
                font-size: 1.5rem;
                margin-top: 1.5rem;
            }

            .about-badge {
                width: 100px;
                height: 100px;
                top: -1.5rem;
                right: 5%;
            }

            .about-badge-number {
                font-size: 2rem;
            }

            .about-badge-text {
                font-size: 0.6rem;
            }

            .about-image-secondary {
                bottom: -2rem;
                width: 65%;
                border: 5px solid var(--black);
            }

            /* Menu Section */
            .menu-categories {
                gap: 1rem;
                margin-bottom: 3rem;
                flex-wrap: wrap;
            }

            .menu-category {
                padding: 0.65rem 1.5rem;
                font-size: 0.75rem;
                letter-spacing: 1.5px;
            }

            .menu-grid {
                gap: 2rem;
            }

            .menu-item {
                flex-direction: column;
                text-align: center;
                padding: 1.5rem;
                gap: 1rem;
            }

            .menu-item-image {
                width: 80px;
                height: 80px;
                margin: 0 auto;
            }

            .menu-item-header {
                flex-direction: column;
                gap: 0.5rem;
                align-items: center;
            }

            .menu-item-name {
                font-size: 1.3rem;
            }

            .menu-item-price {
                font-size: 1.3rem;
            }

            .menu-item-description {
                font-size: 0.85rem;
            }

            .menu-item-tags {
                justify-content: center;
            }

            /* Chef Section */
            .chef-quote {
                font-size: 1.5rem;
                padding-left: 2rem;
                margin-bottom: 1.5rem;
            }

            .chef-quote::before {
                font-size: 4rem;
                top: -0.5rem;
            }

            .chef-name {
                font-size: 1.3rem;
            }

            .chef-title {
                font-size: 0.8rem;
            }

            .chef-awards {
                gap: 1.5rem;
                margin-top: 2rem;
                padding-top: 2rem;
                flex-wrap: wrap;
                justify-content: center;
            }

            .chef-award-icon {
                font-size: 1.5rem;
            }

            .chef-award-text {
                font-size: 0.7rem;
            }

            .chef-frame {
                top: 1.5rem;
                left: 1.5rem;
                right: -1.5rem;
                bottom: -1.5rem;
            }

            /* Ambiance Section */
            .ambiance-gallery {
                grid-template-columns: 1fr;
            }

            .ambiance-text {
                font-size: 1.3rem;
            }

            /* Reservation Section */
            .reservation-info,
            .reservation-form-wrapper {
                padding: 2rem 1.5rem;
            }

            .reservation-title {
                font-size: clamp(1.8rem, 5vw, 2.5rem);
                margin-bottom: 1.5rem;
            }

            .reservation-text {
                font-size: 0.95rem;
                margin-bottom: 2rem;
            }

            .reservation-details {
                gap: 1.25rem;
            }

            .reservation-detail {
                gap: 1rem;
            }

            .reservation-detail-value {
                font-size: 1.1rem;
            }

            .form-row {
                grid-template-columns: 1fr;
                gap: 1.5rem;
            }

            .form-group.full {
                grid-column: span 1;
            }

            .form-submit {
                width: 100%;
                padding: 1rem 2rem;
            }

            /* Testimonials */
            .testimonial-quote {
                font-size: 1.5rem;
                margin-bottom: 2rem;
            }

            .testimonial-quote::before {
                font-size: 4rem;
            }

            .testimonial-author {
                flex-direction: column;
                gap: 1rem;
                text-align: center;
            }

            .testimonial-avatar {
                width: 60px;
                height: 60px;
            }

            .testimonial-name {
                font-size: 1.1rem;
            }

            .testimonial-source {
                font-size: 0.75rem;
            }

            /* Footer */
            .footer {
                padding: 4rem 1.5rem 1.5rem;
            }

            .footer-grid {
                grid-template-columns: 1fr;
                gap: 2.5rem;
                margin-bottom: 3rem;
            }

            .footer-brand {
                max-width: 100%;
            }

            .footer-logo {
                font-size: 1.8rem;
                margin-bottom: 1rem;
            }

            .footer-description {
                font-size: 0.9rem;
            }

            .footer-title {
                font-size: 1.2rem;
                margin-bottom: 1rem;
            }

            .footer-bottom {
                flex-direction: column;
                text-align: center;
                gap: 0.5rem;
            }

            .footer-copyright {
                font-size: 0.8rem;
            }

            /* Demo Badge */
            .demo-badge {
                bottom: 1rem;
                right: 1rem;
                left: 1rem;
                padding: 0.65rem 1rem;
                justify-content: center;
            }

            .demo-badge-text {
                font-size: 0.8rem;
            }
        }

        @media (max-width: 480px) {
            /* Navigation */
            .nav {
                padding: 0.875rem 1rem;
            }

            .nav.scrolled {
                padding: 0.75rem 1rem;
            }

            .logo-text {
                font-size: 1.1rem;
                letter-spacing: 1px;
            }

            .mobile-menu-btn span {
                width: 25px;
            }

            /* Hero */
            .hero-content {
                padding: 1rem;
            }

            .hero-decoration-line {
                width: 40px;
            }

            .hero-decoration {
                gap: 1rem;
                margin-bottom: 1rem;
            }

            .hero-decoration-star {
                font-size: 0.7rem;
            }

            .hero-subtitle {
                font-size: 0.65rem;
                letter-spacing: 3px;
            }

            .hero-title {
                font-size: clamp(1.75rem, 5.5vw, 2.5rem);
                margin-bottom: 1rem;
            }

            .hero-description {
                font-size: 0.875rem;
                line-height: 1.6;
                margin-bottom: 1.5rem;
            }

            .btn-primary,
            .btn-secondary {
                padding: 0.875rem 1.5rem;
                font-size: 0.7rem;
                letter-spacing: 1.5px;
            }

            .hero-scroll {
                bottom: 1.5rem;
                font-size: 0.65rem;
                gap: 0.75rem;
            }

            .hero-scroll-line {
                height: 35px;
            }

            /* Sections */
            .section {
                padding: 3rem 1rem;
            }

            .section-header {
                margin-bottom: 2.5rem;
            }

            .section-label {
                font-size: 0.7rem;
                letter-spacing: 2.5px;
            }

            .section-title {
                font-size: clamp(1.5rem, 4.5vw, 2rem);
            }

            .section-divider-line {
                width: 30px;
            }

            .section-divider-icon {
                font-size: 1rem;
            }

            /* About Section */
            .about-title {
                font-size: clamp(1.5rem, 4.5vw, 2rem);
                margin-bottom: 1.25rem;
            }

            .about-text {
                font-size: 0.875rem;
                margin-bottom: 1.25rem;
                line-height: 1.7;
            }

            .about-signature {
                font-size: 1.3rem;
                margin-top: 1.25rem;
            }

            .about-badge {
                width: 85px;
                height: 85px;
                top: -1rem;
            }

            .about-badge-number {
                font-size: 1.75rem;
            }

            .about-badge-text {
                font-size: 0.55rem;
            }

            .about-image-secondary {
                bottom: -1.5rem;
                width: 70%;
                border: 4px solid var(--black);
            }

            .about-images {
                margin-bottom: 3rem;
            }

            /* Menu Section */
            .menu-categories {
                gap: 0.75rem;
                margin-bottom: 2.5rem;
            }

            .menu-category {
                padding: 0.6rem 1.25rem;
                font-size: 0.7rem;
                letter-spacing: 1px;
            }

            .menu-grid {
                gap: 1.5rem;
            }

            .menu-item {
                padding: 1.25rem;
            }

            .menu-item-image {
                width: 70px;
                height: 70px;
            }

            .menu-item-name {
                font-size: 1.15rem;
            }

            .menu-item-price {
                font-size: 1.15rem;
            }

            .menu-item-description {
                font-size: 0.8rem;
                line-height: 1.6;
            }

            .menu-item-tag {
                padding: 0.2rem 0.65rem;
                font-size: 0.65rem;
            }

            /* Chef Section */
            .chef-quote {
                font-size: 1.3rem;
                padding-left: 1.5rem;
                line-height: 1.4;
            }

            .chef-quote::before {
                font-size: 3.5rem;
            }

            .chef-name {
                font-size: 1.15rem;
            }

            .chef-title {
                font-size: 0.75rem;
            }

            .chef-awards {
                gap: 1.25rem;
                margin-top: 1.5rem;
                padding-top: 1.5rem;
            }

            .chef-award-icon {
                font-size: 1.3rem;
            }

            .chef-award-text {
                font-size: 0.65rem;
            }

            .chef-frame {
                top: 1rem;
                left: 1rem;
                right: -1rem;
                bottom: -1rem;
            }

            .chef-image-wrapper {
                max-width: 100%;
            }

            /* Ambiance Section */
            .ambiance-item {
                aspect-ratio: 4/3;
            }

            .ambiance-text {
                font-size: 1.1rem;
            }

            /* Reservation Section */
            .reservation-info,
            .reservation-form-wrapper {
                padding: 1.5rem 1rem;
            }

            .reservation-title {
                font-size: clamp(1.5rem, 4.5vw, 2rem);
                margin-bottom: 1.25rem;
            }

            .reservation-text {
                font-size: 0.875rem;
                margin-bottom: 1.5rem;
                line-height: 1.7;
            }

            .reservation-details {
                gap: 1rem;
            }

            .reservation-detail {
                gap: 0.875rem;
            }

            .reservation-detail-icon {
                font-size: 1rem;
            }

            .reservation-detail-label {
                font-size: 0.7rem;
            }

            .reservation-detail-value {
                font-size: 1rem;
            }

            .form-row {
                gap: 1.25rem;
            }

            .form-group {
                gap: 0.4rem;
            }

            .form-label {
                font-size: 0.7rem;
            }

            .form-input,
            .form-select,
            .form-textarea {
                padding: 0.875rem 0;
                font-size: 0.95rem;
            }

            .form-textarea {
                min-height: 80px;
            }

            .form-submit {
                padding: 0.875rem 1.5rem;
                font-size: 0.75rem;
                letter-spacing: 2px;
            }

            /* Testimonials */
            .testimonial-quote {
                font-size: 1.3rem;
                margin-bottom: 1.5rem;
                line-height: 1.5;
            }

            .testimonial-quote::before {
                font-size: 3.5rem;
                margin-bottom: 0.75rem;
            }

            .testimonial-avatar {
                width: 50px;
                height: 50px;
            }

            .testimonial-name {
                font-size: 1rem;
            }

            .testimonial-source {
                font-size: 0.7rem;
            }

            .testimonial-rating {
                margin-top: 1.5rem;
            }

            .testimonial-rating svg {
                width: 16px;
                height: 16px;
            }

            /* Footer */
            .footer {
                padding: 3rem 1rem 1.25rem;
            }

            .footer-grid {
                gap: 2rem;
                margin-bottom: 2.5rem;
            }

            .footer-logo {
                font-size: 1.5rem;
                margin-bottom: 0.875rem;
            }

            .footer-description {
                font-size: 0.85rem;
            }

            .footer-title {
                font-size: 1.1rem;
            }

            .footer-links {
                gap: 0.65rem;
            }

            .footer-links a,
            .footer-links li {
                font-size: 0.85rem;
            }

            .footer-social {
                margin-top: 1.25rem;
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
                font-size: 0.75rem;
            }

            /* Demo Badge */
            .demo-badge {
                padding: 0.6rem 0.875rem;
            }

            .demo-badge-dot {
                width: 7px;
                height: 7px;
            }

            .demo-badge-text {
                font-size: 0.75rem;
            }
        }
    </style>
</head>
<body>
    <!-- Luxury Lines -->
    <div class="luxury-lines"></div>

    <!-- Navigation -->
    <nav class="nav">
        <div class="nav-container">
            <a href="#" class="logo">
                <span class="logo-text">Le Jardin <span>Secret</span></span>
            </a>

            <ul class="nav-links">
                <li><a href="#about">Notre Histoire</a></li>
                <li><a href="#menu">La Carte</a></li>
                <li><a href="#chef">Le Chef</a></li>
                <li><a href="#ambiance">L'Ambiance</a></li>
                <li><a href="#reservation">Réserver</a></li>
            </ul>

            <a href="#reservation" class="nav-cta">Réserver</a>

            <button class="mobile-menu-btn" aria-label="Menu">
                <span></span>
                <span></span>
                <span></span>
            </button>
        </div>
    </nav>

    <!-- Hero Section -->
    <section class="hero">
        <div class="hero-bg">
            <img src="https://images.unsplash.com/photo-1414235077428-338989a2e8c0?w=1920&h=1080&fit=crop" alt="Restaurant gastronomique">
            <div class="hero-overlay"></div>
        </div>

        <div class="hero-content">
            <div class="hero-decoration">
                <div class="hero-decoration-line"></div>
                <span class="hero-decoration-star">★</span>
                <div class="hero-decoration-line"></div>
            </div>

            <p class="hero-subtitle">Restaurant Gastronomique</p>

            <h1 class="hero-title">Une expérience culinaire d'exception</h1>

            <p class="hero-description">
                Découvrez une cuisine raffinée où chaque plat raconte une histoire, où les saveurs se marient avec élégance dans un cadre intimiste et chaleureux.
            </p>

            <div class="hero-buttons">
                <a href="#reservation" class="btn-primary">Réserver une table</a>
                <a href="#menu" class="btn-secondary">Découvrir la carte</a>
            </div>
        </div>

        <div class="hero-scroll">
            <span>Découvrir</span>
            <div class="hero-scroll-line"></div>
        </div>
    </section>

    <!-- About Section -->
    <section id="about" class="section about-section">
        <div class="section-container">
            <div class="about-grid">
                <div class="about-images">
                    <img src="https://images.unsplash.com/photo-1517248135467-4c7edcad34c4?w=600&h=800&fit=crop" alt="Intérieur restaurant" class="about-image-main">
                    <img src="https://images.unsplash.com/photo-1546069901-ba9599a7e63c?w=600&h=450&fit=crop" alt="Plat signature" class="about-image-secondary">
                    <div class="about-badge">
                        <span class="about-badge-number">25</span>
                        <span class="about-badge-text">Ans d'excellence</span>
                    </div>
                </div>

                <div class="about-content">
                    <span class="about-label">Notre Histoire</span>
                    <h2 class="about-title">Un lieu où la passion rencontre la tradition</h2>
                    <p class="about-text">
                        Depuis 1999, Le Jardin Secret perpétue l'art de la gastronomie française dans un écrin de raffinement. Notre chef, héritier d'une longue tradition culinaire, sublime les produits d'exception pour créer des moments inoubliables.
                    </p>
                    <p class="about-text">
                        Chaque détail est pensé pour votre plaisir : des assiettes dressées avec précision aux accords mets-vins suggérés par notre sommelier, en passant par l'atmosphère feutrée de nos salons privés.
                    </p>
                    <p class="about-signature">— Chef Marc Duval</p>
                </div>
            </div>
        </div>
    </section>

    <!-- Menu Section -->
    <section id="menu" class="section menu-section">
        <div class="section-container">
            <div class="section-header">
                <span class="section-label">Notre Carte</span>
                <h2 class="section-title">Une symphonie de saveurs</h2>
                <div class="section-divider">
                    <div class="section-divider-line"></div>
                    <span class="section-divider-icon">❧</span>
                    <div class="section-divider-line"></div>
                </div>
            </div>

            <div class="menu-categories">
                <button class="menu-category active">Entrées</button>
                <button class="menu-category">Plats</button>
                <button class="menu-category">Desserts</button>
                <button class="menu-category">Vins</button>
            </div>

            <div class="menu-grid">
                <div class="menu-item">
                    <img src="https://images.unsplash.com/photo-1565958011703-44f9829ba187?w=200&h=200&fit=crop" alt="Foie gras" class="menu-item-image">
                    <div class="menu-item-content">
                        <div class="menu-item-header">
                            <h3 class="menu-item-name">Foie Gras de Canard</h3>
                            <span class="menu-item-price">32€</span>
                        </div>
                        <p class="menu-item-description">Terrine maison, chutney de figues, pain d'épices toasté et fleur de sel de Guérande</p>
                        <div class="menu-item-tags">
                            <span class="menu-item-tag">Signature</span>
                        </div>
                    </div>
                </div>

                <div class="menu-item">
                    <img src="https://images.unsplash.com/photo-1560717789-0ac7c58ac90a?w=200&h=200&fit=crop" alt="Saint-Jacques" class="menu-item-image">
                    <div class="menu-item-content">
                        <div class="menu-item-header">
                            <h3 class="menu-item-name">Noix de Saint-Jacques</h3>
                            <span class="menu-item-price">38€</span>
                        </div>
                        <p class="menu-item-description">Poêlées au beurre noisette, purée de céleri-rave truffée, jus corsé</p>
                        <div class="menu-item-tags">
                            <span class="menu-item-tag">Chef</span>
                        </div>
                    </div>
                </div>

                <div class="menu-item">
                    <img src="https://images.unsplash.com/photo-1544025162-d76694265947?w=200&h=200&fit=crop" alt="Carpaccio" class="menu-item-image">
                    <div class="menu-item-content">
                        <div class="menu-item-header">
                            <h3 class="menu-item-name">Carpaccio de Bœuf</h3>
                            <span class="menu-item-price">26€</span>
                        </div>
                        <p class="menu-item-description">Bœuf Wagyu affiné, copeaux de parmesan 36 mois, roquette et huile de truffe</p>
                    </div>
                </div>

                <div class="menu-item">
                    <img src="https://images.unsplash.com/photo-1547592166-23ac45744acd?w=200&h=200&fit=crop" alt="Velouté" class="menu-item-image">
                    <div class="menu-item-content">
                        <div class="menu-item-header">
                            <h3 class="menu-item-name">Velouté de Homard</h3>
                            <span class="menu-item-price">28€</span>
                        </div>
                        <p class="menu-item-description">Bisque crémeuse, médaillon de homard bleu, crème fouettée au cognac</p>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Chef Section -->
    <section id="chef" class="section chef-section">
        <div class="section-container">
            <div class="chef-grid">
                <div class="chef-image-wrapper">
                    <img src="https://images.unsplash.com/photo-1577219491135-ce391730fb2c?w=600&h=800&fit=crop" alt="Chef Marc Duval" class="chef-image">
                    <div class="chef-frame"></div>
                </div>

                <div class="chef-content">
                    <span class="section-label">Le Chef</span>
                    <p class="chef-quote">
                        La cuisine est un art qui se nourrit de passion, de précision et de respect des produits. Chaque assiette est une toile sur laquelle je peins mes émotions.
                    </p>
                    <h3 class="chef-name">Marc Duval</h3>
                    <p class="chef-title">Chef Exécutif — Étoilé Michelin</p>

                    <div class="chef-awards">
                        <div class="chef-award">
                            <div class="chef-award-icon">★</div>
                            <p class="chef-award-text">2 Étoiles Michelin</p>
                        </div>
                        <div class="chef-award">
                            <div class="chef-award-icon">◆</div>
                            <p class="chef-award-text">Meilleur Ouvrier de France</p>
                        </div>
                        <div class="chef-award">
                            <div class="chef-award-icon">♦</div>
                            <p class="chef-award-text">Gault & Millau 18/20</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Ambiance Section -->
    <section id="ambiance" class="ambiance-section">
        <div class="ambiance-gallery">
            <div class="ambiance-item">
                <img src="https://images.unsplash.com/photo-1559339352-11d035aa65de?w=400&h=400&fit=crop" alt="Salle principale">
                <div class="ambiance-overlay">
                    <span class="ambiance-text">La Grande Salle</span>
                </div>
            </div>
            <div class="ambiance-item">
                <img src="https://images.unsplash.com/photo-1551632436-cbf8dd35adfa?w=400&h=400&fit=crop" alt="Salon privé">
                <div class="ambiance-overlay">
                    <span class="ambiance-text">Salon Privé</span>
                </div>
            </div>
            <div class="ambiance-item">
                <img src="https://images.unsplash.com/photo-1510812431401-41d2bd2722f3?w=400&h=400&fit=crop" alt="Cave à vins">
                <div class="ambiance-overlay">
                    <span class="ambiance-text">La Cave</span>
                </div>
            </div>
            <div class="ambiance-item">
                <img src="https://images.unsplash.com/photo-1600891964092-4316c288032e?w=400&h=400&fit=crop" alt="Terrasse">
                <div class="ambiance-overlay">
                    <span class="ambiance-text">La Terrasse</span>
                </div>
            </div>
        </div>
    </section>

    <!-- Reservation Section -->
    <section id="reservation" class="section reservation-section">
        <div class="section-container">
            <div class="reservation-grid">
                <div class="reservation-info">
                    <span class="section-label">Réservation</span>
                    <h2 class="reservation-title">Réservez votre table</h2>
                    <p class="reservation-text">
                        Pour une expérience gastronomique inoubliable, nous vous recommandons de réserver votre table à l'avance. Notre équipe se fera un plaisir de personnaliser votre soirée selon vos souhaits.
                    </p>

                    <div class="reservation-details">
                        <div class="reservation-detail">
                            <span class="reservation-detail-icon">◎</span>
                            <div>
                                <p class="reservation-detail-label">Adresse</p>
                                <p class="reservation-detail-value">15 Rue de la Paix<br>75002 Paris</p>
                            </div>
                        </div>
                        <div class="reservation-detail">
                            <span class="reservation-detail-icon">◎</span>
                            <div>
                                <p class="reservation-detail-label">Téléphone</p>
                                <p class="reservation-detail-value">01 42 XX XX XX</p>
                            </div>
                        </div>
                        <div class="reservation-detail">
                            <span class="reservation-detail-icon">◎</span>
                            <div>
                                <p class="reservation-detail-label">Horaires</p>
                                <p class="reservation-detail-value">Mar - Sam : 19h - 23h<br>Dim : 12h - 15h</p>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="reservation-form-wrapper">
                    <form class="reservation-form">
                        <div class="form-row">
                            <div class="form-group">
                                <label class="form-label">Nom</label>
                                <input type="text" class="form-input" placeholder="Votre nom" required>
                            </div>
                            <div class="form-group">
                                <label class="form-label">Téléphone</label>
                                <input type="tel" class="form-input" placeholder="+33 6 XX XX XX XX" required>
                            </div>
                        </div>
                        <div class="form-row">
                            <div class="form-group">
                                <label class="form-label">Date</label>
                                <input type="date" class="form-input" required>
                            </div>
                            <div class="form-group">
                                <label class="form-label">Heure</label>
                                <select class="form-select" required>
                                    <option value="">Choisir</option>
                                    <option value="19:00">19:00</option>
                                    <option value="19:30">19:30</option>
                                    <option value="20:00">20:00</option>
                                    <option value="20:30">20:30</option>
                                    <option value="21:00">21:00</option>
                                    <option value="21:30">21:30</option>
                                </select>
                            </div>
                        </div>
                        <div class="form-row">
                            <div class="form-group">
                                <label class="form-label">Nombre de convives</label>
                                <select class="form-select" required>
                                    <option value="">Choisir</option>
                                    <option value="2">2 personnes</option>
                                    <option value="3">3 personnes</option>
                                    <option value="4">4 personnes</option>
                                    <option value="5">5 personnes</option>
                                    <option value="6">6 personnes</option>
                                    <option value="7+">7+ personnes</option>
                                </select>
                            </div>
                            <div class="form-group">
                                <label class="form-label">Occasion</label>
                                <select class="form-select">
                                    <option value="">Choisir (optionnel)</option>
                                    <option value="anniversaire">Anniversaire</option>
                                    <option value="affaires">Dîner d'affaires</option>
                                    <option value="romantique">Dîner romantique</option>
                                    <option value="autre">Autre</option>
                                </select>
                            </div>
                        </div>
                        <div class="form-row">
                            <div class="form-group full">
                                <label class="form-label">Demandes particulières</label>
                                <textarea class="form-textarea" placeholder="Allergies, préférences alimentaires, demande spéciale..."></textarea>
                            </div>
                        </div>
                        <button type="submit" class="form-submit">Confirmer la réservation</button>
                    </form>
                </div>
            </div>
        </div>
    </section>

    <!-- Testimonials Section -->
    <section class="section testimonials-section">
        <div class="section-container">
            <div class="section-header">
                <span class="section-label">Témoignages</span>
                <h2 class="section-title">Ce que nos clients disent</h2>
                <div class="section-divider">
                    <div class="section-divider-line"></div>
                    <span class="section-divider-icon">❧</span>
                    <div class="section-divider-line"></div>
                </div>
            </div>

            <div class="testimonials-slider">
                <p class="testimonial-quote">
                    Une soirée exceptionnelle dans un cadre sublime. Le menu dégustation nous a transportés dans un voyage gustatif inoubliable. Le service est irréprochable, chaque détail est pensé pour notre confort.
                </p>
                <div class="testimonial-author">
                    <img src="https://images.unsplash.com/photo-1494790108377-be9c29b29330?w=140&h=140&fit=crop" alt="Sophie Martin" class="testimonial-avatar">
                    <div>
                        <h4 class="testimonial-name">Sophie & Pierre Martin</h4>
                        <span class="testimonial-source">Guide Michelin</span>
                    </div>
                </div>
                <div class="testimonial-rating">
                    <svg viewBox="0 0 24 24"><path d="M12 2l3.09 6.26L22 9.27l-5 4.87 1.18 6.88L12 17.77l-6.18 3.25L7 14.14 2 9.27l6.91-1.01L12 2z"/></svg>
                    <svg viewBox="0 0 24 24"><path d="M12 2l3.09 6.26L22 9.27l-5 4.87 1.18 6.88L12 17.77l-6.18 3.25L7 14.14 2 9.27l6.91-1.01L12 2z"/></svg>
                    <svg viewBox="0 0 24 24"><path d="M12 2l3.09 6.26L22 9.27l-5 4.87 1.18 6.88L12 17.77l-6.18 3.25L7 14.14 2 9.27l6.91-1.01L12 2z"/></svg>
                    <svg viewBox="0 0 24 24"><path d="M12 2l3.09 6.26L22 9.27l-5 4.87 1.18 6.88L12 17.77l-6.18 3.25L7 14.14 2 9.27l6.91-1.01L12 2z"/></svg>
                    <svg viewBox="0 0 24 24"><path d="M12 2l3.09 6.26L22 9.27l-5 4.87 1.18 6.88L12 17.77l-6.18 3.25L7 14.14 2 9.27l6.91-1.01L12 2z"/></svg>
                </div>
            </div>
        </div>
    </section>

    <!-- Footer -->
    <footer class="footer">
        <div class="footer-container">
            <div class="footer-grid">
                <div class="footer-brand">
                    <div class="footer-logo">Le Jardin <span>Secret</span></div>
                    <p class="footer-description">Restaurant gastronomique étoilé au cœur de Paris. Une expérience culinaire d'exception depuis 1999.</p>
                    <div class="footer-social">
                        <a href="#" aria-label="Facebook">
                            <svg viewBox="0 0 24 24"><path d="M18.77,7.46H14.5v-1.9c0-.9.6-1.1,1-1.1h3V.5h-4.33C10.24.5,9.5,3.44,9.5,5.32v2.15h-3v4h3v12h5v-12h3.85l.42-4Z"/></svg>
                        </a>
                        <a href="#" aria-label="Instagram">
                            <svg viewBox="0 0 24 24"><path d="M12,2.16c3.2,0,3.58,0,4.85.07,3.25.15,4.77,1.69,4.92,4.92.06,1.27.07,1.65.07,4.85s0,3.58-.07,4.85c-.15,3.23-1.66,4.77-4.92,4.92-1.27.06-1.65.07-4.85.07s-3.58,0-4.85-.07c-3.26-.15-4.77-1.7-4.92-4.92-.06-1.27-.07-1.65-.07-4.85s0-3.58.07-4.85C2.38,3.92,3.9,2.38,7.15,2.23,8.42,2.18,8.8,2.16,12,2.16ZM12,0C8.74,0,8.33,0,7.05.07c-4.35.2-6.78,2.62-7,7C0,8.33,0,8.74,0,12S0,15.67.07,17c.2,4.36,2.62,6.78,7,7C8.33,24,8.74,24,12,24s3.67,0,4.95-.07c4.35-.2,6.78-2.62,7-7C24,15.67,24,15.26,24,12s0-3.67-.07-4.95c-.2-4.35-2.62-6.78-7-7C15.67,0,15.26,0,12,0Zm0,5.84A6.16,6.16,0,1,0,18.16,12,6.16,6.16,0,0,0,12,5.84ZM12,16a4,4,0,1,1,4-4A4,4,0,0,1,12,16ZM18.41,4.15a1.44,1.44,0,1,0,1.44,1.44A1.44,1.44,0,0,0,18.41,4.15Z"/></svg>
                        </a>
                        <a href="#" aria-label="TripAdvisor">
                            <svg viewBox="0 0 24 24"><path d="M12 2C6.48 2 2 6.48 2 12s4.48 10 10 10 10-4.48 10-10S17.52 2 12 2zm0 18c-4.42 0-8-3.58-8-8s3.58-8 8-8 8 3.58 8 8-3.58 8-8 8zm-2-9c0 1.1-.9 2-2 2s-2-.9-2-2 .9-2 2-2 2 .9 2 2zm8 0c0 1.1-.9 2-2 2s-2-.9-2-2 .9-2 2-2 2 .9 2 2z"/></svg>
                        </a>
                    </div>
                </div>

                <div>
                    <h4 class="footer-title">Navigation</h4>
                    <ul class="footer-links">
                        <li><a href="#about">Notre Histoire</a></li>
                        <li><a href="#menu">La Carte</a></li>
                        <li><a href="#chef">Le Chef</a></li>
                        <li><a href="#reservation">Réservation</a></li>
                    </ul>
                </div>

                <div>
                    <h4 class="footer-title">Informations</h4>
                    <ul class="footer-links">
                        <li><a href="#">Menus Groupes</a></li>
                        <li><a href="#">Événements Privés</a></li>
                        <li><a href="#">Carte des Vins</a></li>
                        <li><a href="#">Presse</a></li>
                    </ul>
                </div>

                <div>
                    <h4 class="footer-title">Contact</h4>
                    <ul class="footer-links">
                        <li>15 Rue de la Paix</li>
                        <li>75002 Paris</li>
                        <li>01 42 XX XX XX</li>
                        <li>contact@lejardinsecret.fr</li>
                    </ul>
                </div>
            </div>

            <div class="footer-bottom">
                <p class="footer-copyright">&copy; 2024 Le Jardin Secret. Tous droits réservés.</p>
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
            if (window.scrollY > 100) {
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
                .fromTo('.hero-decoration',
                    { scale: 0, opacity: 0, visibility: 'visible' },
                    { scale: 1, opacity: 1, duration: 1 })
                .fromTo('.hero-subtitle',
                    { y: 30, opacity: 0, visibility: 'visible' },
                    { y: 0, opacity: 1, duration: 0.8 }, '-=0.5')
                .fromTo('.hero-title',
                    { y: 50, opacity: 0, visibility: 'visible' },
                    { y: 0, opacity: 1, duration: 1 }, '-=0.5')
                .fromTo('.hero-description',
                    { y: 30, opacity: 0, visibility: 'visible' },
                    { y: 0, opacity: 1, duration: 0.8 }, '-=0.5')
                .fromTo('.hero-buttons',
                    { y: 30, opacity: 0, visibility: 'visible' },
                    { y: 0, opacity: 1, duration: 0.6 }, '-=0.3')
                .fromTo('.hero-scroll',
                    { opacity: 0, visibility: 'visible' },
                    { opacity: 1, duration: 0.6 }, '-=0.2');

            // About section
            gsap.fromTo('.about-image-main',
                { x: -100, opacity: 0, visibility: 'visible' },
                {
                    scrollTrigger: { trigger: '.about-section', start: 'top 70%', once: true },
                    x: 0, opacity: 1, duration: 1.2, ease: 'power3.out'
                }
            );

            gsap.fromTo('.about-image-secondary',
                { x: 100, opacity: 0, visibility: 'visible' },
                {
                    scrollTrigger: { trigger: '.about-section', start: 'top 70%', once: true },
                    x: 0, opacity: 1, duration: 1.2, ease: 'power3.out', delay: 0.3
                }
            );

            gsap.fromTo('.about-badge',
                { scale: 0, opacity: 0, visibility: 'visible' },
                {
                    scrollTrigger: { trigger: '.about-section', start: 'top 70%', once: true },
                    scale: 1, opacity: 1, duration: 0.8, ease: 'back.out(2)', delay: 0.5
                }
            );

            gsap.fromTo('.about-content > *',
                { y: 40, opacity: 0, visibility: 'visible' },
                {
                    scrollTrigger: { trigger: '.about-content', start: 'top 80%', once: true },
                    y: 0, opacity: 1, stagger: 0.15, duration: 0.8, ease: 'power3.out'
                }
            );

            // Menu items
            gsap.fromTo('.menu-item',
                { y: 60, opacity: 0, visibility: 'visible' },
                {
                    scrollTrigger: { trigger: '.menu-grid', start: 'top 80%', once: true },
                    y: 0, opacity: 1, stagger: 0.15, duration: 0.8, ease: 'power3.out'
                }
            );

            // Chef section
            gsap.fromTo('.chef-image-wrapper',
                { x: -80, opacity: 0, visibility: 'visible' },
                {
                    scrollTrigger: { trigger: '.chef-section', start: 'top 70%', once: true },
                    x: 0, opacity: 1, duration: 1.2, ease: 'power3.out'
                }
            );

            gsap.fromTo('.chef-content > *',
                { y: 40, opacity: 0, visibility: 'visible' },
                {
                    scrollTrigger: { trigger: '.chef-content', start: 'top 80%', once: true },
                    y: 0, opacity: 1, stagger: 0.1, duration: 0.8, ease: 'power3.out'
                }
            );

            // Ambiance gallery
            gsap.fromTo('.ambiance-item',
                { scale: 0.8, opacity: 0, visibility: 'visible' },
                {
                    scrollTrigger: { trigger: '.ambiance-section', start: 'top 80%', once: true },
                    scale: 1, opacity: 1, stagger: 0.1, duration: 0.8, ease: 'power3.out'
                }
            );

            // Reservation section
            gsap.fromTo('.reservation-info > *',
                { x: -50, opacity: 0, visibility: 'visible' },
                {
                    scrollTrigger: { trigger: '.reservation-section', start: 'top 70%', once: true },
                    x: 0, opacity: 1, stagger: 0.1, duration: 0.8, ease: 'power3.out'
                }
            );

            gsap.fromTo('.reservation-form-wrapper',
                { x: 50, opacity: 0, visibility: 'visible' },
                {
                    scrollTrigger: { trigger: '.reservation-section', start: 'top 70%', once: true },
                    x: 0, opacity: 1, duration: 1, ease: 'power3.out'
                }
            );

            // Testimonial
            gsap.fromTo('.testimonials-slider > *',
                { y: 40, opacity: 0, visibility: 'visible' },
                {
                    scrollTrigger: { trigger: '.testimonials-section', start: 'top 80%', once: true },
                    y: 0, opacity: 1, stagger: 0.15, duration: 0.8, ease: 'power3.out'
                }
            );

            // Menu category interaction
            document.querySelectorAll('.menu-category').forEach(btn => {
                btn.addEventListener('click', () => {
                    document.querySelectorAll('.menu-category').forEach(b => b.classList.remove('active'));
                    btn.classList.add('active');
                });
            });
        });
    </script>
</body>
</html>
