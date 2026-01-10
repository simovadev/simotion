<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>FitCoach Pro | Coaching Sportif Personnalisé</title>
    <meta name="description" content="Transformez votre corps et votre esprit avec un coaching sportif personnalisé. Programmes sur mesure, suivi nutritionnel et résultats garantis.">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link href="https://fonts.googleapis.com/css2?family=Bebas+Neue&family=Poppins:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">
    <script src="https://cdnjs.cloudflare.com/ajax/libs/gsap/3.12.2/gsap.min.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/gsap/3.12.2/ScrollTrigger.min.js"></script>
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        :root {
            --lime: #a3e635;
            --lime-dark: #84cc16;
            --dark: #0f0f0f;
            --darker: #080808;
            --white: #ffffff;
            --gray: #a1a1aa;
            --gradient: linear-gradient(135deg, #a3e635 0%, #22c55e 100%);
        }

        html {
            scroll-behavior: smooth;
        }

        body {
            font-family: 'Poppins', sans-serif;
            background: var(--darker);
            color: var(--white);
            overflow-x: hidden;
        }

        /* Animated Background Grid */
        .bg-grid {
            position: fixed;
            inset: 0;
            background-image:
                linear-gradient(rgba(163, 230, 53, 0.03) 1px, transparent 1px),
                linear-gradient(90deg, rgba(163, 230, 53, 0.03) 1px, transparent 1px);
            background-size: 50px 50px;
            pointer-events: none;
            z-index: 0;
        }

        /* Navigation */
        .navbar {
            position: fixed;
            top: 0;
            left: 0;
            right: 0;
            z-index: 1000;
            padding: 20px 50px;
            display: flex;
            justify-content: space-between;
            align-items: center;
            transition: all 0.3s ease;
        }

        .navbar.scrolled {
            background: rgba(8, 8, 8, 0.95);
            backdrop-filter: blur(20px);
            padding: 15px 50px;
            border-bottom: 1px solid rgba(163, 230, 53, 0.1);
        }

        .logo {
            display: flex;
            align-items: center;
            gap: 10px;
            text-decoration: none;
        }

        .logo-icon {
            width: 45px;
            height: 45px;
            background: var(--gradient);
            border-radius: 12px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-family: 'Bebas Neue', sans-serif;
            font-size: 1.5rem;
            color: var(--dark);
        }

        .logo-text {
            font-family: 'Bebas Neue', sans-serif;
            font-size: 1.8rem;
            color: var(--white);
            letter-spacing: 2px;
        }

        .logo-text span {
            color: var(--lime);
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
            transition: color 0.3s ease;
            position: relative;
        }

        .nav-menu a::after {
            content: '';
            position: absolute;
            bottom: -5px;
            left: 0;
            width: 0;
            height: 2px;
            background: var(--lime);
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
            color: var(--dark);
            padding: 14px 30px;
            border: none;
            border-radius: 50px;
            font-weight: 700;
            font-size: 0.9rem;
            cursor: pointer;
            transition: all 0.3s ease;
            text-transform: uppercase;
            letter-spacing: 1px;
        }

        .nav-cta:hover {
            transform: translateY(-3px);
            box-shadow: 0 20px 40px rgba(163, 230, 53, 0.3);
        }

        /* Hero Section - Split Design */
        .hero {
            min-height: 100vh;
            display: grid;
            grid-template-columns: 1fr 1fr;
            position: relative;
            overflow: hidden;
        }

        .hero-left {
            display: flex;
            flex-direction: column;
            justify-content: center;
            padding: 0 80px;
            position: relative;
            z-index: 10;
        }

        .hero-badge {
            display: inline-flex;
            align-items: center;
            gap: 10px;
            background: rgba(163, 230, 53, 0.1);
            border: 1px solid rgba(163, 230, 53, 0.3);
            padding: 10px 20px;
            border-radius: 50px;
            font-size: 0.85rem;
            color: var(--lime);
            width: fit-content;
            margin-bottom: 30px;
        }

        .hero-badge .dot {
            width: 8px;
            height: 8px;
            background: var(--lime);
            border-radius: 50%;
            animation: blink 1.5s infinite;
        }

        @keyframes blink {
            0%, 100% { opacity: 1; }
            50% { opacity: 0.3; }
        }

        .hero h1 {
            font-family: 'Bebas Neue', sans-serif;
            font-size: clamp(4rem, 10vw, 8rem);
            line-height: 0.9;
            letter-spacing: -2px;
            margin-bottom: 30px;
        }

        .hero h1 .outline {
            -webkit-text-stroke: 2px var(--white);
            -webkit-text-fill-color: transparent;
        }

        .hero h1 .lime {
            color: var(--lime);
        }

        .hero-text {
            font-size: 1.1rem;
            color: var(--gray);
            line-height: 1.8;
            max-width: 450px;
            margin-bottom: 40px;
        }

        .hero-buttons {
            display: flex;
            gap: 20px;
        }

        .btn-primary {
            background: var(--gradient);
            color: var(--dark);
            padding: 18px 40px;
            border: none;
            border-radius: 50px;
            font-weight: 700;
            font-size: 0.95rem;
            cursor: pointer;
            text-decoration: none;
            display: inline-flex;
            align-items: center;
            gap: 10px;
            transition: all 0.3s ease;
            text-transform: uppercase;
            letter-spacing: 1px;
        }

        .btn-primary:hover {
            transform: translateY(-5px);
            box-shadow: 0 25px 50px rgba(163, 230, 53, 0.4);
        }

        .btn-secondary {
            background: transparent;
            color: var(--white);
            padding: 18px 40px;
            border: 2px solid rgba(255,255,255,0.2);
            border-radius: 50px;
            font-weight: 600;
            font-size: 0.95rem;
            cursor: pointer;
            text-decoration: none;
            transition: all 0.3s ease;
        }

        .btn-secondary:hover {
            border-color: var(--lime);
            color: var(--lime);
        }

        .hero-right {
            position: relative;
            overflow: hidden;
        }

        .hero-right img {
            width: 100%;
            height: 100%;
            object-fit: cover;
            filter: grayscale(30%) contrast(1.1);
        }

        .hero-right::before {
            content: '';
            position: absolute;
            inset: 0;
            background: linear-gradient(90deg, var(--darker) 0%, transparent 30%);
            z-index: 1;
        }

        .hero-right::after {
            content: '';
            position: absolute;
            inset: 0;
            background: linear-gradient(135deg, transparent 60%, rgba(163, 230, 53, 0.2) 100%);
            z-index: 2;
        }

        /* Floating Stats */
        .hero-stats {
            position: absolute;
            bottom: 80px;
            left: 80px;
            display: flex;
            gap: 50px;
            z-index: 10;
        }

        .stat-item {
            text-align: center;
        }

        .stat-value {
            font-family: 'Bebas Neue', sans-serif;
            font-size: 4rem;
            color: var(--lime);
            line-height: 1;
        }

        .stat-label {
            font-size: 0.85rem;
            color: var(--gray);
            text-transform: uppercase;
            letter-spacing: 2px;
        }

        /* Programs Section */
        .programs-section {
            padding: 150px 50px;
            position: relative;
            z-index: 10;
        }

        .section-header {
            text-align: center;
            margin-bottom: 80px;
        }

        .section-tag {
            display: inline-block;
            background: rgba(163, 230, 53, 0.1);
            color: var(--lime);
            padding: 8px 20px;
            border-radius: 50px;
            font-size: 0.85rem;
            font-weight: 600;
            text-transform: uppercase;
            letter-spacing: 2px;
            margin-bottom: 20px;
        }

        .section-title {
            font-family: 'Bebas Neue', sans-serif;
            font-size: clamp(3rem, 6vw, 5rem);
            line-height: 1;
            margin-bottom: 20px;
        }

        .section-title span {
            color: var(--lime);
        }

        .section-desc {
            color: var(--gray);
            font-size: 1.1rem;
            max-width: 600px;
            margin: 0 auto;
        }

        .programs-grid {
            display: grid;
            grid-template-columns: repeat(3, 1fr);
            gap: 30px;
            max-width: 1400px;
            margin: 0 auto;
        }

        .program-card {
            background: linear-gradient(135deg, rgba(255,255,255,0.05) 0%, rgba(255,255,255,0.02) 100%);
            border: 1px solid rgba(255,255,255,0.05);
            border-radius: 30px;
            padding: 40px;
            position: relative;
            overflow: hidden;
            transition: all 0.4s ease;
            cursor: pointer;
        }

        .program-card::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            right: 0;
            height: 4px;
            background: var(--gradient);
            transform: scaleX(0);
            transform-origin: left;
            transition: transform 0.4s ease;
        }

        .program-card:hover::before {
            transform: scaleX(1);
        }

        .program-card:hover {
            transform: translateY(-10px);
            border-color: rgba(163, 230, 53, 0.3);
            box-shadow: 0 30px 60px rgba(0,0,0,0.3);
        }

        .program-icon {
            width: 80px;
            height: 80px;
            background: rgba(163, 230, 53, 0.1);
            border-radius: 20px;
            display: flex;
            align-items: center;
            justify-content: center;
            margin-bottom: 30px;
            transition: all 0.3s ease;
        }

        .program-card:hover .program-icon {
            background: var(--gradient);
            transform: rotate(-10deg) scale(1.1);
        }

        .program-icon svg {
            width: 40px;
            height: 40px;
            stroke: var(--lime);
            transition: stroke 0.3s ease;
        }

        .program-card:hover .program-icon svg {
            stroke: var(--dark);
        }

        .program-title {
            font-family: 'Bebas Neue', sans-serif;
            font-size: 2rem;
            letter-spacing: 1px;
            margin-bottom: 15px;
        }

        .program-desc {
            color: var(--gray);
            font-size: 0.95rem;
            line-height: 1.7;
            margin-bottom: 25px;
        }

        .program-features {
            list-style: none;
            margin-bottom: 30px;
        }

        .program-features li {
            display: flex;
            align-items: center;
            gap: 10px;
            padding: 8px 0;
            color: var(--gray);
            font-size: 0.9rem;
        }

        .program-features li svg {
            width: 18px;
            height: 18px;
            stroke: var(--lime);
        }

        .program-price {
            font-family: 'Bebas Neue', sans-serif;
            font-size: 2.5rem;
            color: var(--lime);
        }

        .program-price span {
            font-family: 'Poppins', sans-serif;
            font-size: 0.9rem;
            color: var(--gray);
            font-weight: 400;
        }

        /* Transformation Section */
        .transformation-section {
            padding: 150px 50px;
            background: linear-gradient(180deg, var(--darker) 0%, var(--dark) 100%);
            position: relative;
            z-index: 10;
        }

        .transformation-content {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 100px;
            max-width: 1400px;
            margin: 0 auto;
            align-items: center;
        }

        .transformation-images {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 20px;
        }

        .before-after {
            position: relative;
            border-radius: 20px;
            overflow: hidden;
        }

        .before-after img {
            width: 100%;
            height: 350px;
            object-fit: cover;
        }

        .before-after-label {
            position: absolute;
            bottom: 15px;
            left: 15px;
            background: var(--lime);
            color: var(--dark);
            padding: 8px 16px;
            border-radius: 50px;
            font-size: 0.8rem;
            font-weight: 700;
            text-transform: uppercase;
        }

        .transformation-text h2 {
            font-family: 'Bebas Neue', sans-serif;
            font-size: clamp(3rem, 5vw, 4.5rem);
            line-height: 1;
            margin-bottom: 30px;
        }

        .transformation-text h2 span {
            color: var(--lime);
        }

        .transformation-text p {
            color: var(--gray);
            font-size: 1.1rem;
            line-height: 1.8;
            margin-bottom: 40px;
        }

        .results-list {
            display: flex;
            flex-direction: column;
            gap: 20px;
        }

        .result-item {
            display: flex;
            align-items: center;
            gap: 20px;
            padding: 20px;
            background: rgba(255,255,255,0.03);
            border-radius: 15px;
            border: 1px solid rgba(255,255,255,0.05);
        }

        .result-icon {
            width: 50px;
            height: 50px;
            background: var(--gradient);
            border-radius: 12px;
            display: flex;
            align-items: center;
            justify-content: center;
            flex-shrink: 0;
        }

        .result-icon svg {
            width: 24px;
            height: 24px;
            stroke: var(--dark);
        }

        .result-text h4 {
            font-size: 1.1rem;
            font-weight: 600;
            margin-bottom: 5px;
        }

        .result-text p {
            color: var(--gray);
            font-size: 0.9rem;
            margin: 0;
        }

        /* Testimonials Section */
        .testimonials-section {
            padding: 150px 50px;
            position: relative;
            z-index: 10;
            overflow: hidden;
        }

        .testimonials-section::before {
            content: '"';
            position: absolute;
            top: 50px;
            left: 100px;
            font-family: 'Bebas Neue', sans-serif;
            font-size: 50rem;
            color: rgba(163, 230, 53, 0.03);
            line-height: 1;
            pointer-events: none;
        }

        .testimonials-grid {
            display: grid;
            grid-template-columns: repeat(3, 1fr);
            gap: 30px;
            max-width: 1400px;
            margin: 0 auto;
        }

        .testimonial-card {
            background: linear-gradient(135deg, rgba(255,255,255,0.05) 0%, transparent 100%);
            border: 1px solid rgba(255,255,255,0.05);
            border-radius: 25px;
            padding: 40px;
            position: relative;
            transition: all 0.3s ease;
        }

        .testimonial-card:hover {
            border-color: rgba(163, 230, 53, 0.3);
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
            fill: var(--lime);
        }

        .testimonial-text {
            color: rgba(255,255,255,0.9);
            font-size: 1.05rem;
            line-height: 1.8;
            margin-bottom: 30px;
            font-style: italic;
        }

        .testimonial-author {
            display: flex;
            align-items: center;
            gap: 15px;
        }

        .testimonial-avatar {
            width: 60px;
            height: 60px;
            border-radius: 50%;
            object-fit: cover;
            border: 3px solid var(--lime);
        }

        .author-name {
            font-size: 1.1rem;
            font-weight: 600;
            margin-bottom: 5px;
        }

        .author-result {
            color: var(--lime);
            font-size: 0.85rem;
            font-weight: 600;
        }

        /* Pricing Section */
        .pricing-section {
            padding: 150px 50px;
            background: var(--dark);
            position: relative;
            z-index: 10;
        }

        .pricing-grid {
            display: grid;
            grid-template-columns: repeat(3, 1fr);
            gap: 30px;
            max-width: 1200px;
            margin: 0 auto;
        }

        .pricing-card {
            background: rgba(255,255,255,0.02);
            border: 1px solid rgba(255,255,255,0.05);
            border-radius: 30px;
            padding: 50px 40px;
            text-align: center;
            position: relative;
            transition: all 0.4s ease;
        }

        .pricing-card.featured {
            background: linear-gradient(135deg, rgba(163, 230, 53, 0.1) 0%, rgba(163, 230, 53, 0.02) 100%);
            border-color: var(--lime);
            transform: scale(1.05);
        }

        .pricing-card:hover {
            transform: translateY(-10px);
            border-color: var(--lime);
        }

        .pricing-card.featured:hover {
            transform: scale(1.05) translateY(-10px);
        }

        .pricing-badge {
            position: absolute;
            top: -15px;
            left: 50%;
            transform: translateX(-50%);
            background: var(--gradient);
            color: var(--dark);
            padding: 8px 25px;
            border-radius: 50px;
            font-size: 0.8rem;
            font-weight: 700;
            text-transform: uppercase;
        }

        .pricing-name {
            font-family: 'Bebas Neue', sans-serif;
            font-size: 2rem;
            letter-spacing: 2px;
            margin-bottom: 10px;
        }

        .pricing-desc {
            color: var(--gray);
            font-size: 0.9rem;
            margin-bottom: 30px;
        }

        .pricing-value {
            font-family: 'Bebas Neue', sans-serif;
            font-size: 5rem;
            color: var(--lime);
            line-height: 1;
        }

        .pricing-value span {
            font-family: 'Poppins', sans-serif;
            font-size: 1rem;
            color: var(--gray);
        }

        .pricing-period {
            color: var(--gray);
            font-size: 0.9rem;
            margin-bottom: 30px;
        }

        .pricing-features {
            list-style: none;
            text-align: left;
            margin-bottom: 40px;
        }

        .pricing-features li {
            display: flex;
            align-items: center;
            gap: 12px;
            padding: 12px 0;
            border-bottom: 1px solid rgba(255,255,255,0.05);
            color: var(--gray);
            font-size: 0.95rem;
        }

        .pricing-features li:last-child {
            border-bottom: none;
        }

        .pricing-features li svg {
            width: 20px;
            height: 20px;
            stroke: var(--lime);
            flex-shrink: 0;
        }

        .pricing-btn {
            width: 100%;
            padding: 18px;
            border-radius: 50px;
            font-weight: 700;
            font-size: 0.95rem;
            text-transform: uppercase;
            letter-spacing: 1px;
            cursor: pointer;
            transition: all 0.3s ease;
        }

        .pricing-card.featured .pricing-btn {
            background: var(--gradient);
            border: none;
            color: var(--dark);
        }

        .pricing-card:not(.featured) .pricing-btn {
            background: transparent;
            border: 2px solid rgba(255,255,255,0.2);
            color: var(--white);
        }

        .pricing-btn:hover {
            transform: translateY(-3px);
            box-shadow: 0 15px 30px rgba(163, 230, 53, 0.3);
        }

        /* Contact Section */
        .contact-section {
            padding: 150px 50px;
            position: relative;
            z-index: 10;
        }

        .contact-wrapper {
            max-width: 1200px;
            margin: 0 auto;
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 80px;
            align-items: center;
        }

        .contact-info h2 {
            font-family: 'Bebas Neue', sans-serif;
            font-size: clamp(3rem, 5vw, 4rem);
            line-height: 1;
            margin-bottom: 30px;
        }

        .contact-info h2 span {
            color: var(--lime);
        }

        .contact-info > p {
            color: var(--gray);
            font-size: 1.1rem;
            line-height: 1.8;
            margin-bottom: 40px;
        }

        .contact-details {
            display: flex;
            flex-direction: column;
            gap: 25px;
        }

        .contact-item {
            display: flex;
            align-items: center;
            gap: 20px;
        }

        .contact-icon {
            width: 60px;
            height: 60px;
            background: rgba(163, 230, 53, 0.1);
            border-radius: 15px;
            display: flex;
            align-items: center;
            justify-content: center;
        }

        .contact-icon svg {
            width: 28px;
            height: 28px;
            stroke: var(--lime);
        }

        .contact-text h4 {
            font-size: 0.85rem;
            color: var(--gray);
            text-transform: uppercase;
            letter-spacing: 2px;
            margin-bottom: 5px;
        }

        .contact-text p {
            font-size: 1.2rem;
            color: var(--white);
            margin: 0;
        }

        .contact-form {
            background: rgba(255,255,255,0.02);
            border: 1px solid rgba(255,255,255,0.05);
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
            background: rgba(255,255,255,0.03);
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
            border-color: var(--lime);
            box-shadow: 0 0 0 3px rgba(163, 230, 53, 0.1);
        }

        .form-group textarea {
            min-height: 120px;
            resize: vertical;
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
            color: var(--dark);
            padding: 20px;
            border: none;
            border-radius: 15px;
            font-weight: 700;
            font-size: 1rem;
            text-transform: uppercase;
            letter-spacing: 2px;
            cursor: pointer;
            transition: all 0.3s ease;
        }

        .form-submit:hover {
            transform: translateY(-3px);
            box-shadow: 0 20px 40px rgba(163, 230, 53, 0.3);
        }

        /* Footer */
        footer {
            background: var(--dark);
            border-top: 1px solid rgba(255,255,255,0.05);
            padding: 60px 50px 30px;
            position: relative;
            z-index: 10;
        }

        .footer-content {
            max-width: 1400px;
            margin: 0 auto;
            display: grid;
            grid-template-columns: 2fr 1fr 1fr 1fr;
            gap: 60px;
            margin-bottom: 50px;
        }

        .footer-brand p {
            color: var(--gray);
            font-size: 0.95rem;
            line-height: 1.8;
            margin: 20px 0 30px;
        }

        .footer-social {
            display: flex;
            gap: 15px;
        }

        .footer-social a {
            width: 45px;
            height: 45px;
            background: rgba(255,255,255,0.05);
            border-radius: 12px;
            display: flex;
            align-items: center;
            justify-content: center;
            transition: all 0.3s ease;
        }

        .footer-social a:hover {
            background: var(--lime);
        }

        .footer-social a svg {
            width: 20px;
            height: 20px;
            fill: var(--white);
            transition: fill 0.3s ease;
        }

        .footer-social a:hover svg {
            fill: var(--dark);
        }

        .footer-column h4 {
            font-size: 1rem;
            font-weight: 600;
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
            color: var(--lime);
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
            font-size: 0.9rem;
        }

        .footer-bottom a {
            color: var(--lime);
            text-decoration: none;
        }

        /* Portfolio Badge */
        .portfolio-badge {
            position: fixed;
            bottom: 30px;
            right: 30px;
            background: var(--gradient);
            color: var(--dark);
            padding: 15px 25px;
            border-radius: 50px;
            font-size: 0.85rem;
            font-weight: 700;
            text-decoration: none;
            z-index: 1000;
            display: flex;
            align-items: center;
            gap: 10px;
            transition: all 0.3s ease;
        }

        .portfolio-badge:hover {
            transform: translateY(-5px);
            box-shadow: 0 20px 40px rgba(163, 230, 53, 0.4);
        }

        /* Animation elements - hidden before GSAP loads */
        .hero-badge, .hero h1, .hero-text, .hero-buttons,
        .hero-stats .stat-item, .section-header,
        .program-card, .testimonial-card, .pricing-card {
            visibility: hidden;
        }

        /* Responsive */
        @media (max-width: 1200px) {
            .programs-grid,
            .testimonials-grid,
            .pricing-grid {
                grid-template-columns: repeat(2, 1fr);
            }
            .pricing-card.featured {
                transform: none;
            }
        }

        @media (max-width: 1024px) {
            /* Navigation tablette */
            .navbar {
                padding: 15px 40px;
            }

            .navbar.scrolled {
                padding: 12px 40px;
            }

            .logo-icon {
                width: 40px;
                height: 40px;
                font-size: 1.3rem;
            }

            .logo-text {
                font-size: 1.5rem;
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
                grid-template-columns: 1fr;
                min-height: auto;
            }

            .hero-right {
                display: none;
            }

            .hero-left {
                padding: 150px 50px 80px;
            }

            .hero h1 {
                font-size: clamp(3rem, 8vw, 6rem);
            }

            .hero-text {
                font-size: 1rem;
                margin-bottom: 35px;
            }

            .hero-stats {
                position: relative;
                bottom: auto;
                left: auto;
                margin-top: 50px;
            }

            .stat-value {
                font-size: 3rem;
            }

            /* Sections tablette */
            .programs-section,
            .transformation-section,
            .testimonials-section,
            .pricing-section,
            .contact-section {
                padding: 100px 40px;
            }

            .section-title {
                font-size: clamp(2.5rem, 5vw, 4rem);
            }

            .section-desc {
                font-size: 1rem;
            }

            .transformation-content,
            .contact-wrapper {
                grid-template-columns: 1fr;
                gap: 60px;
            }

            .footer-content {
                grid-template-columns: 1fr 1fr;
                gap: 40px;
            }

            .contact-form {
                padding: 40px;
            }
        }

        @media (max-width: 768px) {
            /* Navigation mobile */
            .navbar {
                padding: 15px 20px;
            }

            .navbar.scrolled {
                padding: 12px 20px;
            }

            .logo-icon {
                width: 35px;
                height: 35px;
                font-size: 1.2rem;
                border-radius: 10px;
            }

            .logo-text {
                font-size: 1.3rem;
                letter-spacing: 1px;
            }

            .nav-menu {
                display: none;
            }

            .nav-cta {
                padding: 10px 20px;
                font-size: 0.75rem;
                letter-spacing: 0.5px;
            }

            /* Hero mobile */
            .hero-left {
                padding: 100px 20px 60px;
            }

            .hero-badge {
                font-size: 0.75rem;
                padding: 8px 16px;
                margin-bottom: 25px;
            }

            .hero h1 {
                font-size: clamp(2.5rem, 12vw, 4rem);
                margin-bottom: 20px;
            }

            .hero h1 .outline {
                -webkit-text-stroke: 1.5px var(--white);
            }

            .hero-text {
                font-size: 0.95rem;
                line-height: 1.6;
                margin-bottom: 30px;
            }

            .hero-buttons {
                flex-direction: column;
                gap: 15px;
                width: 100%;
            }

            .btn-primary,
            .btn-secondary {
                width: 100%;
                justify-content: center;
                padding: 16px 30px;
                font-size: 0.85rem;
            }

            .hero-stats {
                flex-direction: row;
                gap: 20px;
                margin-top: 40px;
                flex-wrap: wrap;
                justify-content: space-around;
            }

            .stat-item {
                flex: 1;
                min-width: 100px;
            }

            .stat-value {
                font-size: 2.5rem;
            }

            .stat-label {
                font-size: 0.7rem;
                letter-spacing: 1px;
            }

            /* Sections mobile */
            .programs-section,
            .transformation-section,
            .testimonials-section,
            .pricing-section,
            .contact-section {
                padding: 80px 20px;
            }

            .section-header {
                margin-bottom: 50px;
            }

            .section-tag {
                font-size: 0.75rem;
                padding: 6px 16px;
                letter-spacing: 1.5px;
            }

            .section-title {
                font-size: clamp(2rem, 8vw, 3rem);
                margin-bottom: 15px;
            }

            .section-desc {
                font-size: 0.95rem;
                line-height: 1.6;
            }

            /* Programs mobile */
            .programs-grid,
            .testimonials-grid,
            .pricing-grid {
                grid-template-columns: 1fr;
                gap: 20px;
            }

            .program-card {
                padding: 30px 25px;
                border-radius: 20px;
            }

            .program-icon {
                width: 60px;
                height: 60px;
                border-radius: 15px;
                margin-bottom: 20px;
            }

            .program-icon svg {
                width: 30px;
                height: 30px;
            }

            .program-title {
                font-size: 1.6rem;
                margin-bottom: 12px;
            }

            .program-desc {
                font-size: 0.9rem;
                line-height: 1.6;
                margin-bottom: 20px;
            }

            .program-features {
                margin-bottom: 25px;
            }

            .program-features li {
                font-size: 0.85rem;
                padding: 6px 0;
            }

            .program-price {
                font-size: 2rem;
            }

            /* Transformation mobile */
            .transformation-content {
                gap: 40px;
            }

            .transformation-images {
                grid-template-columns: 1fr;
                gap: 15px;
            }

            .before-after img {
                height: 250px;
            }

            .before-after-label {
                font-size: 0.75rem;
                padding: 6px 14px;
                bottom: 12px;
                left: 12px;
            }

            .transformation-text h2 {
                font-size: clamp(2rem, 7vw, 3rem);
                margin-bottom: 20px;
            }

            .transformation-text p {
                font-size: 0.95rem;
                line-height: 1.6;
                margin-bottom: 30px;
            }

            .results-list {
                gap: 15px;
            }

            .result-item {
                padding: 15px;
                gap: 15px;
                border-radius: 12px;
            }

            .result-icon {
                width: 45px;
                height: 45px;
                border-radius: 10px;
            }

            .result-icon svg {
                width: 20px;
                height: 20px;
            }

            .result-text h4 {
                font-size: 1rem;
            }

            .result-text p {
                font-size: 0.85rem;
            }

            /* Testimonials mobile */
            .testimonials-section::before {
                font-size: 20rem;
                top: 20px;
                left: 20px;
            }

            .testimonial-card {
                padding: 30px 25px;
                border-radius: 20px;
            }

            .testimonial-stars {
                margin-bottom: 20px;
            }

            .testimonial-stars svg {
                width: 16px;
                height: 16px;
            }

            .testimonial-text {
                font-size: 0.95rem;
                line-height: 1.7;
                margin-bottom: 25px;
            }

            .testimonial-avatar {
                width: 50px;
                height: 50px;
                border: 2px solid var(--lime);
            }

            .author-name {
                font-size: 1rem;
            }

            .author-result {
                font-size: 0.8rem;
            }

            /* Pricing mobile */
            .pricing-card {
                padding: 40px 30px;
                border-radius: 25px;
            }

            .pricing-card.featured {
                transform: none;
            }

            .pricing-badge {
                font-size: 0.75rem;
                padding: 6px 20px;
            }

            .pricing-name {
                font-size: 1.6rem;
                margin-bottom: 8px;
            }

            .pricing-desc {
                font-size: 0.85rem;
                margin-bottom: 25px;
            }

            .pricing-value {
                font-size: 4rem;
            }

            .pricing-period {
                font-size: 0.85rem;
                margin-bottom: 25px;
            }

            .pricing-features {
                margin-bottom: 30px;
            }

            .pricing-features li {
                font-size: 0.9rem;
                padding: 10px 0;
            }

            .pricing-btn {
                padding: 16px;
                font-size: 0.9rem;
            }

            /* Contact mobile */
            .contact-wrapper {
                gap: 40px;
            }

            .contact-info h2 {
                font-size: clamp(2rem, 7vw, 3rem);
                margin-bottom: 20px;
            }

            .contact-info > p {
                font-size: 0.95rem;
                line-height: 1.6;
                margin-bottom: 30px;
            }

            .contact-details {
                gap: 20px;
            }

            .contact-icon {
                width: 50px;
                height: 50px;
                border-radius: 12px;
            }

            .contact-icon svg {
                width: 24px;
                height: 24px;
            }

            .contact-text h4 {
                font-size: 0.75rem;
            }

            .contact-text p {
                font-size: 1rem;
            }

            .contact-form {
                padding: 30px 25px;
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
                padding: 15px 18px;
                border-radius: 12px;
                font-size: 0.95rem;
            }

            .form-group textarea {
                min-height: 100px;
            }

            .form-row {
                grid-template-columns: 1fr;
                gap: 20px;
            }

            .form-submit {
                padding: 18px;
                border-radius: 12px;
                font-size: 0.9rem;
                letter-spacing: 1.5px;
            }

            /* Footer mobile */
            footer {
                padding: 50px 20px 25px;
            }

            .footer-content {
                grid-template-columns: 1fr;
                gap: 35px;
                margin-bottom: 35px;
            }

            .footer-brand p {
                font-size: 0.9rem;
                line-height: 1.7;
                margin: 15px 0 25px;
            }

            .footer-social a {
                width: 40px;
                height: 40px;
                border-radius: 10px;
            }

            .footer-social a svg {
                width: 18px;
                height: 18px;
            }

            .footer-column h4 {
                font-size: 0.95rem;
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
                gap: 10px;
                text-align: center;
                padding-top: 25px;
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
            }

            .portfolio-badge svg {
                width: 14px;
                height: 14px;
            }
        }

        @media (max-width: 480px) {
            /* Navigation petit mobile */
            .navbar {
                padding: 12px 15px;
            }

            .navbar.scrolled {
                padding: 10px 15px;
            }

            .logo-icon {
                width: 32px;
                height: 32px;
                font-size: 1rem;
                border-radius: 8px;
            }

            .logo-text {
                font-size: 1.1rem;
                letter-spacing: 0.5px;
            }

            .nav-cta {
                padding: 8px 16px;
                font-size: 0.7rem;
                letter-spacing: 0.3px;
            }

            /* Hero petit mobile */
            .hero-left {
                padding: 90px 15px 50px;
            }

            .hero-badge {
                font-size: 0.7rem;
                padding: 6px 12px;
                margin-bottom: 20px;
            }

            .hero-badge .dot {
                width: 6px;
                height: 6px;
            }

            .hero h1 {
                font-size: clamp(2rem, 12vw, 3rem);
                margin-bottom: 15px;
                letter-spacing: -1px;
            }

            .hero h1 .outline {
                -webkit-text-stroke: 1px var(--white);
            }

            .hero-text {
                font-size: 0.9rem;
                line-height: 1.5;
                margin-bottom: 25px;
            }

            .hero-buttons {
                gap: 12px;
            }

            .btn-primary,
            .btn-secondary {
                padding: 14px 25px;
                font-size: 0.8rem;
                border-radius: 40px;
            }

            .btn-primary svg {
                width: 16px;
                height: 16px;
            }

            .hero-stats {
                gap: 15px;
                margin-top: 35px;
            }

            .stat-value {
                font-size: 2rem;
            }

            .stat-label {
                font-size: 0.65rem;
                letter-spacing: 0.5px;
            }

            /* Sections petit mobile */
            .programs-section,
            .transformation-section,
            .testimonials-section,
            .pricing-section,
            .contact-section {
                padding: 60px 15px;
            }

            .section-header {
                margin-bottom: 40px;
            }

            .section-tag {
                font-size: 0.7rem;
                padding: 5px 14px;
                margin-bottom: 15px;
            }

            .section-title {
                font-size: clamp(1.8rem, 8vw, 2.5rem);
                margin-bottom: 12px;
            }

            .section-desc {
                font-size: 0.9rem;
                line-height: 1.5;
            }

            /* Programs petit mobile */
            .programs-grid,
            .testimonials-grid,
            .pricing-grid {
                gap: 15px;
            }

            .program-card {
                padding: 25px 20px;
                border-radius: 18px;
            }

            .program-icon {
                width: 55px;
                height: 55px;
                border-radius: 12px;
                margin-bottom: 18px;
            }

            .program-icon svg {
                width: 26px;
                height: 26px;
            }

            .program-title {
                font-size: 1.4rem;
                margin-bottom: 10px;
            }

            .program-desc {
                font-size: 0.85rem;
                line-height: 1.5;
                margin-bottom: 18px;
            }

            .program-features {
                margin-bottom: 20px;
            }

            .program-features li {
                font-size: 0.8rem;
                padding: 5px 0;
            }

            .program-features li svg {
                width: 16px;
                height: 16px;
            }

            .program-price {
                font-size: 1.8rem;
            }

            .program-price span {
                font-size: 0.85rem;
            }

            /* Transformation petit mobile */
            .transformation-content {
                gap: 35px;
            }

            .transformation-images {
                gap: 12px;
            }

            .before-after img {
                height: 220px;
            }

            .before-after-label {
                font-size: 0.7rem;
                padding: 5px 12px;
                bottom: 10px;
                left: 10px;
            }

            .transformation-text h2 {
                font-size: clamp(1.8rem, 7vw, 2.5rem);
                margin-bottom: 18px;
            }

            .transformation-text p {
                font-size: 0.9rem;
                line-height: 1.5;
                margin-bottom: 25px;
            }

            .results-list {
                gap: 12px;
            }

            .result-item {
                padding: 12px;
                gap: 12px;
                border-radius: 10px;
            }

            .result-icon {
                width: 40px;
                height: 40px;
                border-radius: 8px;
            }

            .result-icon svg {
                width: 18px;
                height: 18px;
            }

            .result-text h4 {
                font-size: 0.95rem;
            }

            .result-text p {
                font-size: 0.8rem;
            }

            /* Testimonials petit mobile */
            .testimonials-section::before {
                font-size: 15rem;
                top: 15px;
                left: 15px;
            }

            .testimonial-card {
                padding: 25px 20px;
                border-radius: 18px;
            }

            .testimonial-stars {
                margin-bottom: 18px;
            }

            .testimonial-stars svg {
                width: 14px;
                height: 14px;
            }

            .testimonial-text {
                font-size: 0.9rem;
                line-height: 1.6;
                margin-bottom: 20px;
            }

            .testimonial-avatar {
                width: 45px;
                height: 45px;
            }

            .author-name {
                font-size: 0.95rem;
            }

            .author-result {
                font-size: 0.75rem;
            }

            /* Pricing petit mobile */
            .pricing-card {
                padding: 35px 25px;
                border-radius: 20px;
            }

            .pricing-badge {
                font-size: 0.7rem;
                padding: 5px 18px;
            }

            .pricing-name {
                font-size: 1.4rem;
                letter-spacing: 1px;
            }

            .pricing-desc {
                font-size: 0.8rem;
                margin-bottom: 20px;
            }

            .pricing-value {
                font-size: 3.5rem;
            }

            .pricing-value span {
                font-size: 0.9rem;
            }

            .pricing-period {
                font-size: 0.8rem;
                margin-bottom: 20px;
            }

            .pricing-features {
                margin-bottom: 25px;
            }

            .pricing-features li {
                font-size: 0.85rem;
                padding: 9px 0;
            }

            .pricing-features li svg {
                width: 18px;
                height: 18px;
            }

            .pricing-btn {
                padding: 15px;
                font-size: 0.85rem;
                letter-spacing: 1px;
            }

            /* Contact petit mobile */
            .contact-wrapper {
                gap: 35px;
            }

            .contact-info h2 {
                font-size: clamp(1.8rem, 7vw, 2.5rem);
                margin-bottom: 18px;
            }

            .contact-info > p {
                font-size: 0.9rem;
                line-height: 1.5;
                margin-bottom: 25px;
            }

            .contact-details {
                gap: 18px;
            }

            .contact-item {
                gap: 15px;
            }

            .contact-icon {
                width: 45px;
                height: 45px;
                border-radius: 10px;
            }

            .contact-icon svg {
                width: 22px;
                height: 22px;
            }

            .contact-text h4 {
                font-size: 0.7rem;
                letter-spacing: 1.5px;
            }

            .contact-text p {
                font-size: 0.95rem;
            }

            .contact-form {
                padding: 25px 20px;
                border-radius: 20px;
            }

            .form-group {
                margin-bottom: 18px;
            }

            .form-group label {
                font-size: 0.8rem;
                margin-bottom: 7px;
            }

            .form-group input,
            .form-group select,
            .form-group textarea {
                padding: 14px 16px;
                border-radius: 10px;
                font-size: 0.9rem;
            }

            .form-group textarea {
                min-height: 90px;
            }

            .form-submit {
                padding: 16px;
                border-radius: 10px;
                font-size: 0.85rem;
                letter-spacing: 1px;
            }

            /* Footer petit mobile */
            footer {
                padding: 40px 15px 20px;
            }

            .footer-content {
                gap: 30px;
                margin-bottom: 30px;
            }

            .footer-brand p {
                font-size: 0.85rem;
                line-height: 1.6;
                margin: 12px 0 20px;
            }

            .footer-social {
                gap: 12px;
            }

            .footer-social a {
                width: 38px;
                height: 38px;
                border-radius: 8px;
            }

            .footer-social a svg {
                width: 16px;
                height: 16px;
            }

            .footer-column h4 {
                font-size: 0.9rem;
                margin-bottom: 18px;
            }

            .footer-column ul li {
                margin-bottom: 10px;
            }

            .footer-column ul a {
                font-size: 0.85rem;
            }

            .footer-bottom {
                padding-top: 20px;
                gap: 8px;
            }

            .footer-bottom p {
                font-size: 0.8rem;
            }

            /* Portfolio badge petit mobile */
            .portfolio-badge {
                bottom: 15px;
                right: 15px;
                padding: 10px 18px;
                font-size: 0.75rem;
            }

            .portfolio-badge svg {
                width: 12px;
                height: 12px;
            }
        }
    </style>
</head>
<body>
    <div class="bg-grid"></div>

    <!-- Navigation -->
    <nav class="navbar">
        <a href="#" class="logo">
            <div class="logo-icon">FC</div>
            <span class="logo-text">FIT<span>COACH</span></span>
        </a>
        <ul class="nav-menu">
            <li><a href="#programmes">Programmes</a></li>
            <li><a href="#transformations">Transformations</a></li>
            <li><a href="#temoignages">Témoignages</a></li>
            <li><a href="#tarifs">Tarifs</a></li>
            <li><a href="#contact">Contact</a></li>
        </ul>
        <button class="nav-cta">Séance Gratuite</button>
    </nav>

    <!-- Hero Section -->
    <section class="hero">
        <div class="hero-left">
            <div class="hero-badge">
                <span class="dot"></span>
                Coach Certifié & Nutritionniste
            </div>
            <h1>
                <span class="outline">TRANSFORM</span><br>
                YOUR <span class="lime">BODY</span>
            </h1>
            <p class="hero-text">Coaching sportif personnalisé pour atteindre vos objectifs. Perte de poids, prise de muscle ou remise en forme - votre transformation commence ici.</p>
            <div class="hero-buttons">
                <a href="#contact" class="btn-primary">
                    Commencer maintenant
                    <svg width="20" height="20" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 8l4 4m0 0l-4 4m4-4H3"/></svg>
                </a>
                <a href="#programmes" class="btn-secondary">Voir les programmes</a>
            </div>

            <div class="hero-stats">
                <div class="stat-item">
                    <div class="stat-value">500+</div>
                    <div class="stat-label">Clients Transformés</div>
                </div>
                <div class="stat-item">
                    <div class="stat-value">12</div>
                    <div class="stat-label">Ans d'Expérience</div>
                </div>
                <div class="stat-item">
                    <div class="stat-value">98%</div>
                    <div class="stat-label">Satisfaction</div>
                </div>
            </div>
        </div>
        <div class="hero-right">
            <img src="{{ asset('images/demo/coach-sportif/hero.jpg') }}" alt="Coach Sportif">
        </div>
    </section>

    <!-- Programs Section -->
    <section class="programs-section" id="programmes">
        <div class="section-header">
            <span class="section-tag">Nos Programmes</span>
            <h2 class="section-title">Un programme pour chaque <span>objectif</span></h2>
            <p class="section-desc">Des programmes conçus par des professionnels pour des résultats concrets et durables.</p>
        </div>

        <div class="programs-grid">
            <div class="program-card">
                <div class="program-icon">
                    <svg fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.657 18.657A8 8 0 016.343 7.343S7 9 9 10c0-2 .5-5 2.986-7C14 5 16.09 5.777 17.656 7.343A7.975 7.975 0 0120 13a7.975 7.975 0 01-2.343 5.657z"/></svg>
                </div>
                <h3 class="program-title">PERTE DE POIDS</h3>
                <p class="program-desc">Programme intensif pour brûler les graisses efficacement tout en préservant votre masse musculaire.</p>
                <ul class="program-features">
                    <li>
                        <svg fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/></svg>
                        3 séances/semaine
                    </li>
                    <li>
                        <svg fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/></svg>
                        Plan nutritionnel inclus
                    </li>
                    <li>
                        <svg fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/></svg>
                        Suivi hebdomadaire
                    </li>
                </ul>
                <div class="program-price">199€ <span>/ mois</span></div>
            </div>

            <div class="program-card">
                <div class="program-icon">
                    <svg fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 19v-6a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2a2 2 0 002-2zm0 0V9a2 2 0 012-2h2a2 2 0 012 2v10m-6 0a2 2 0 002 2h2a2 2 0 002-2m0 0V5a2 2 0 012-2h2a2 2 0 012 2v14a2 2 0 01-2 2h-2a2 2 0 01-2-2z"/></svg>
                </div>
                <h3 class="program-title">PRISE DE MASSE</h3>
                <p class="program-desc">Développez votre masse musculaire avec des entraînements ciblés et une alimentation adaptée.</p>
                <ul class="program-features">
                    <li>
                        <svg fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/></svg>
                        4 séances/semaine
                    </li>
                    <li>
                        <svg fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/></svg>
                        Programme musculation
                    </li>
                    <li>
                        <svg fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/></svg>
                        Conseils supplémentation
                    </li>
                </ul>
                <div class="program-price">249€ <span>/ mois</span></div>
            </div>

            <div class="program-card">
                <div class="program-icon">
                    <svg fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4.318 6.318a4.5 4.5 0 000 6.364L12 20.364l7.682-7.682a4.5 4.5 0 00-6.364-6.364L12 7.636l-1.318-1.318a4.5 4.5 0 00-6.364 0z"/></svg>
                </div>
                <h3 class="program-title">REMISE EN FORME</h3>
                <p class="program-desc">Retrouvez votre énergie et votre vitalité avec un programme progressif adapté à votre niveau.</p>
                <ul class="program-features">
                    <li>
                        <svg fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/></svg>
                        2 séances/semaine
                    </li>
                    <li>
                        <svg fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/></svg>
                        Exercices progressifs
                    </li>
                    <li>
                        <svg fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/></svg>
                        Coaching motivation
                    </li>
                </ul>
                <div class="program-price">149€ <span>/ mois</span></div>
            </div>
        </div>
    </section>

    <!-- Transformation Section -->
    <section class="transformation-section" id="transformations">
        <div class="transformation-content">
            <div class="transformation-images">
                <div class="before-after">
                    <img src="{{ asset('images/demo/coach-sportif/gallery/1.jpg') }}" alt="Avant transformation">
                    <span class="before-after-label">Avant</span>
                </div>
                <div class="before-after">
                    <img src="{{ asset('images/demo/coach-sportif/gallery/2.jpg') }}" alt="Après transformation">
                    <span class="before-after-label">Après</span>
                </div>
                <div class="before-after">
                    <img src="{{ asset('images/demo/coach-sportif/gallery/3.jpg') }}" alt="Entraînement">
                </div>
                <div class="before-after">
                    <img src="{{ asset('images/demo/coach-sportif/gallery/4.jpg') }}" alt="Résultats">
                </div>
            </div>
            <div class="transformation-text">
                <span class="section-tag">Résultats Prouvés</span>
                <h2>Des résultats <span>visibles</span> en 12 semaines</h2>
                <p>Notre méthode combine science du sport et nutrition pour des résultats durables. Chaque programme est personnalisé selon vos objectifs et votre mode de vie.</p>

                <div class="results-list">
                    <div class="result-item">
                        <div class="result-icon">
                            <svg fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 7h8m0 0v8m0-8l-8 8-4-4-6 6"/></svg>
                        </div>
                        <div class="result-text">
                            <h4>-8kg en moyenne</h4>
                            <p>Perte de poids saine et durable sur 3 mois</p>
                        </div>
                    </div>
                    <div class="result-item">
                        <div class="result-icon">
                            <svg fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z"/></svg>
                        </div>
                        <div class="result-text">
                            <h4>+40% d'énergie</h4>
                            <p>Amélioration significative de la vitalité quotidienne</p>
                        </div>
                    </div>
                    <div class="result-item">
                        <div class="result-icon">
                            <svg fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4.318 6.318a4.5 4.5 0 000 6.364L12 20.364l7.682-7.682a4.5 4.5 0 00-6.364-6.364L12 7.636l-1.318-1.318a4.5 4.5 0 00-6.364 0z"/></svg>
                        </div>
                        <div class="result-text">
                            <h4>98% de satisfaction</h4>
                            <p>Clients qui recommandent nos programmes</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Testimonials Section -->
    <section class="testimonials-section" id="temoignages">
        <div class="section-header">
            <span class="section-tag">Témoignages</span>
            <h2 class="section-title">Ils ont atteint leurs <span>objectifs</span></h2>
            <p class="section-desc">Découvrez les témoignages de nos clients transformés.</p>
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
                <p class="testimonial-text">"J'ai perdu 15kg en 4 mois avec le programme perte de poids. Le coach est très professionnel et le suivi nutritionnel m'a vraiment aidé à changer mes habitudes."</p>
                <div class="testimonial-author">
                    <img src="{{ asset('images/demo/coach-sportif/testimonials/1.jpg') }}" alt="Marie Dupont" class="testimonial-avatar">
                    <div>
                        <div class="author-name">Marie Dupont</div>
                        <div class="author-result">-15kg en 4 mois</div>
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
                <p class="testimonial-text">"Le programme prise de masse a dépassé mes attentes. J'ai gagné 8kg de muscle propre en 6 mois. Les entraînements sont variés et motivants."</p>
                <div class="testimonial-author">
                    <img src="{{ asset('images/demo/coach-sportif/testimonials/2.jpg') }}" alt="Thomas Bernard" class="testimonial-avatar">
                    <div>
                        <div class="author-name">Thomas Bernard</div>
                        <div class="author-result">+8kg de muscle</div>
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
                <p class="testimonial-text">"Après ma grossesse, j'ai retrouvé ma forme d'avant grâce au programme remise en forme. Un accompagnement bienveillant et des résultats progressifs."</p>
                <div class="testimonial-author">
                    <img src="{{ asset('images/demo/coach-sportif/testimonials/3.jpg') }}" alt="Sophie Martin" class="testimonial-avatar">
                    <div>
                        <div class="author-name">Sophie Martin</div>
                        <div class="author-result">Forme retrouvée</div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Pricing Section -->
    <section class="pricing-section" id="tarifs">
        <div class="section-header">
            <span class="section-tag">Tarifs</span>
            <h2 class="section-title">Investissez dans votre <span>santé</span></h2>
            <p class="section-desc">Des formules adaptées à tous les objectifs et tous les budgets.</p>
        </div>

        <div class="pricing-grid">
            <div class="pricing-card">
                <h3 class="pricing-name">ESSENTIEL</h3>
                <p class="pricing-desc">Idéal pour commencer</p>
                <div class="pricing-value">149€</div>
                <p class="pricing-period">par mois</p>
                <ul class="pricing-features">
                    <li>
                        <svg fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/></svg>
                        2 séances par semaine
                    </li>
                    <li>
                        <svg fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/></svg>
                        Programme personnalisé
                    </li>
                    <li>
                        <svg fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/></svg>
                        Suivi mensuel
                    </li>
                    <li>
                        <svg fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/></svg>
                        Accès app mobile
                    </li>
                </ul>
                <button class="pricing-btn">Choisir ce plan</button>
            </div>

            <div class="pricing-card featured">
                <span class="pricing-badge">Le plus populaire</span>
                <h3 class="pricing-name">PERFORMANCE</h3>
                <p class="pricing-desc">Pour des résultats optimaux</p>
                <div class="pricing-value">249€</div>
                <p class="pricing-period">par mois</p>
                <ul class="pricing-features">
                    <li>
                        <svg fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/></svg>
                        4 séances par semaine
                    </li>
                    <li>
                        <svg fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/></svg>
                        Plan nutritionnel complet
                    </li>
                    <li>
                        <svg fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/></svg>
                        Suivi hebdomadaire
                    </li>
                    <li>
                        <svg fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/></svg>
                        Messagerie illimitée
                    </li>
                    <li>
                        <svg fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/></svg>
                        1 séance outdoor/mois
                    </li>
                </ul>
                <button class="pricing-btn">Choisir ce plan</button>
            </div>

            <div class="pricing-card">
                <h3 class="pricing-name">ELITE</h3>
                <p class="pricing-desc">Transformation totale</p>
                <div class="pricing-value">399€</div>
                <p class="pricing-period">par mois</p>
                <ul class="pricing-features">
                    <li>
                        <svg fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/></svg>
                        Séances illimitées
                    </li>
                    <li>
                        <svg fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/></svg>
                        Coach dédié
                    </li>
                    <li>
                        <svg fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/></svg>
                        Nutrition + Compléments
                    </li>
                    <li>
                        <svg fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/></svg>
                        Accès VIP salle
                    </li>
                    <li>
                        <svg fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/></svg>
                        Bilan mensuel complet
                    </li>
                </ul>
                <button class="pricing-btn">Choisir ce plan</button>
            </div>
        </div>
    </section>

    <!-- Contact Section -->
    <section class="contact-section" id="contact">
        <div class="contact-wrapper">
            <div class="contact-info">
                <span class="section-tag">Contact</span>
                <h2>Prêt à <span>transformer</span> votre vie ?</h2>
                <p>Réservez votre séance d'essai gratuite et découvrez comment nous pouvons vous aider à atteindre vos objectifs.</p>

                <div class="contact-details">
                    <div class="contact-item">
                        <div class="contact-icon">
                            <svg fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z"/><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z"/></svg>
                        </div>
                        <div class="contact-text">
                            <h4>Adresse</h4>
                            <p>12 Rue du Sport, 75001 Paris</p>
                        </div>
                    </div>
                    <div class="contact-item">
                        <div class="contact-icon">
                            <svg fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 5a2 2 0 012-2h3.28a1 1 0 01.948.684l1.498 4.493a1 1 0 01-.502 1.21l-2.257 1.13a11.042 11.042 0 005.516 5.516l1.13-2.257a1 1 0 011.21-.502l4.493 1.498a1 1 0 01.684.949V19a2 2 0 01-2 2h-1C9.716 21 3 14.284 3 6V5z"/></svg>
                        </div>
                        <div class="contact-text">
                            <h4>Téléphone</h4>
                            <p>06 12 34 56 78</p>
                        </div>
                    </div>
                    <div class="contact-item">
                        <div class="contact-icon">
                            <svg fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                        </div>
                        <div class="contact-text">
                            <h4>Horaires</h4>
                            <p>Lun - Sam : 7h - 21h</p>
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
                    <label>Objectif</label>
                    <select required>
                        <option value="">Sélectionnez votre objectif</option>
                        <option value="perte">Perte de poids</option>
                        <option value="masse">Prise de masse</option>
                        <option value="forme">Remise en forme</option>
                        <option value="autre">Autre</option>
                    </select>
                </div>
                <div class="form-group">
                    <label>Message</label>
                    <textarea placeholder="Parlez-nous de vos objectifs..."></textarea>
                </div>
                <button type="submit" class="form-submit">Réserver ma séance gratuite</button>
            </form>
        </div>
    </section>

    <!-- Footer -->
    <footer>
        <div class="footer-content">
            <div class="footer-brand">
                <a href="#" class="logo">
                    <div class="logo-icon">FC</div>
                    <span class="logo-text">FIT<span>COACH</span></span>
                </a>
                <p>Votre partenaire pour une transformation physique et mentale durable. Coaching personnalisé, nutrition et motivation au quotidien.</p>
                <div class="footer-social">
                    <a href="#"><svg viewBox="0 0 24 24"><path d="M24 12.073c0-6.627-5.373-12-12-12s-12 5.373-12 12c0 5.99 4.388 10.954 10.125 11.854v-8.385H7.078v-3.47h3.047V9.43c0-3.007 1.792-4.669 4.533-4.669 1.312 0 2.686.235 2.686.235v2.953H15.83c-1.491 0-1.956.925-1.956 1.874v2.25h3.328l-.532 3.47h-2.796v8.385C19.612 23.027 24 18.062 24 12.073z"/></svg></a>
                    <a href="#"><svg viewBox="0 0 24 24"><path d="M12 2.163c3.204 0 3.584.012 4.85.07 3.252.148 4.771 1.691 4.919 4.919.058 1.265.069 1.645.069 4.849 0 3.205-.012 3.584-.069 4.849-.149 3.225-1.664 4.771-4.919 4.919-1.266.058-1.644.07-4.85.07-3.204 0-3.584-.012-4.849-.07-3.26-.149-4.771-1.699-4.919-4.92-.058-1.265-.07-1.644-.07-4.849 0-3.204.013-3.583.07-4.849.149-3.227 1.664-4.771 4.919-4.919 1.266-.057 1.645-.069 4.849-.069zm0-2.163c-3.259 0-3.667.014-4.947.072-4.358.2-6.78 2.618-6.98 6.98-.059 1.281-.073 1.689-.073 4.948 0 3.259.014 3.668.072 4.948.2 4.358 2.618 6.78 6.98 6.98 1.281.058 1.689.072 4.948.072 3.259 0 3.668-.014 4.948-.072 4.354-.2 6.782-2.618 6.979-6.98.059-1.28.073-1.689.073-4.948 0-3.259-.014-3.667-.072-4.947-.196-4.354-2.617-6.78-6.979-6.98-1.281-.059-1.69-.073-4.949-.073z"/></svg></a>
                    <a href="#"><svg viewBox="0 0 24 24"><path d="M23.953 4.57a10 10 0 01-2.825.775 4.958 4.958 0 002.163-2.723c-.951.555-2.005.959-3.127 1.184a4.92 4.92 0 00-8.384 4.482C7.69 8.095 4.067 6.13 1.64 3.162a4.822 4.822 0 00-.666 2.475c0 1.71.87 3.213 2.188 4.096a4.904 4.904 0 01-2.228-.616v.06a4.923 4.923 0 003.946 4.827 4.996 4.996 0 01-2.212.085 4.936 4.936 0 004.604 3.417 9.867 9.867 0 01-6.102 2.105c-.39 0-.779-.023-1.17-.067a13.995 13.995 0 007.557 2.209c9.053 0 13.998-7.496 13.998-13.985 0-.21 0-.42-.015-.63A9.935 9.935 0 0024 4.59z"/></svg></a>
                </div>
            </div>
            <div class="footer-column">
                <h4>Programmes</h4>
                <ul>
                    <li><a href="#">Perte de poids</a></li>
                    <li><a href="#">Prise de masse</a></li>
                    <li><a href="#">Remise en forme</a></li>
                    <li><a href="#">Coaching en ligne</a></li>
                </ul>
            </div>
            <div class="footer-column">
                <h4>Infos</h4>
                <ul>
                    <li><a href="#">À propos</a></li>
                    <li><a href="#">Témoignages</a></li>
                    <li><a href="#">Blog</a></li>
                    <li><a href="#">FAQ</a></li>
                </ul>
            </div>
            <div class="footer-column">
                <h4>Légal</h4>
                <ul>
                    <li><a href="#">Mentions légales</a></li>
                    <li><a href="#">CGV</a></li>
                    <li><a href="#">Confidentialité</a></li>
                </ul>
            </div>
        </div>
        <div class="footer-bottom">
            <p>&copy; 2024 FitCoach Pro. Tous droits réservés.</p>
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
        gsap.fromTo('.hero-stats .stat-item',
            { opacity: 0, y: 30, visibility: 'visible' },
            { opacity: 1, y: 0, stagger: 0.2, duration: 0.8, delay: 1 });
        gsap.from('.hero-right img', { scale: 1.2, duration: 1.5, delay: 0.2 });

        // Section animations
        gsap.utils.toArray('.section-header').forEach(header => {
            gsap.fromTo(header,
                { opacity: 0, y: 50, visibility: 'visible' },
                {
                    scrollTrigger: { trigger: header, start: 'top 80%', once: true },
                    opacity: 1,
                    y: 0,
                    duration: 1
                }
            );
        });

        gsap.utils.toArray('.program-card').forEach((card, i) => {
            gsap.fromTo(card,
                { opacity: 0, y: 60, visibility: 'visible' },
                {
                    scrollTrigger: { trigger: card, start: 'top 85%', once: true },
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
                    scrollTrigger: { trigger: card, start: 'top 85%', once: true },
                    opacity: 1,
                    y: 0,
                    duration: 0.8,
                    delay: i * 0.15
                }
            );
        });

        gsap.utils.toArray('.pricing-card').forEach((card, i) => {
            gsap.fromTo(card,
                { opacity: 0, y: 60, visibility: 'visible' },
                {
                    scrollTrigger: { trigger: card, start: 'top 85%', once: true },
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
