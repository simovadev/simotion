<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>BatiPro Services | Artisan Bâtiment Tous Corps d'État</title>
    <meta name="description" content="Artisan du bâtiment qualifié depuis 25 ans. Maçonnerie, plomberie, électricité, rénovation complète. Devis gratuit sous 48h. Garantie décennale.">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link href="https://fonts.googleapis.com/css2?family=Playfair+Display:wght@400;500;600;700&family=DM+Sans:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <script src="https://cdnjs.cloudflare.com/ajax/libs/gsap/3.12.2/gsap.min.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/gsap/3.12.2/ScrollTrigger.min.js"></script>
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        :root {
            --orange: #d97706;
            --orange-light: #f59e0b;
            --orange-dark: #b45309;
            --cream: #fef7ed;
            --warm-white: #fffbf5;
            --dark: #1c1917;
            --dark-light: #292524;
            --stone: #78716c;
            --stone-light: #a8a29e;
            --gradient: linear-gradient(135deg, #d97706 0%, #f59e0b 50%, #fbbf24 100%);
        }

        html {
            scroll-behavior: smooth;
        }

        body {
            font-family: 'DM Sans', sans-serif;
            background: var(--warm-white);
            color: var(--dark);
            overflow-x: hidden;
        }

        /* Subtle Pattern Background */
        .bg-pattern {
            position: fixed;
            inset: 0;
            background-image: url("data:image/svg+xml,%3Csvg width='60' height='60' viewBox='0 0 60 60' xmlns='http://www.w3.org/2000/svg'%3E%3Cg fill='none' fill-rule='evenodd'%3E%3Cg fill='%23d97706' fill-opacity='0.03'%3E%3Cpath d='M36 34v-4h-2v4h-4v2h4v4h2v-4h4v-2h-4zm0-30V0h-2v4h-4v2h4v4h2V6h4V4h-4zM6 34v-4H4v4H0v2h4v4h2v-4h4v-2H6zM6 4V0H4v4H0v2h4v4h2V6h4V4H6z'/%3E%3C/g%3E%3C/g%3E%3C/svg%3E");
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
            padding: 20px 60px;
            display: flex;
            justify-content: space-between;
            align-items: center;
            transition: all 0.4s ease;
        }

        .navbar.scrolled {
            background: rgba(255, 251, 245, 0.95);
            backdrop-filter: blur(20px);
            padding: 15px 60px;
            box-shadow: 0 4px 30px rgba(0, 0, 0, 0.08);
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
            border-radius: 12px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-family: 'Playfair Display', serif;
            font-size: 1.5rem;
            font-weight: 700;
            color: white;
            box-shadow: 0 4px 15px rgba(217, 119, 6, 0.3);
        }

        .logo-text {
            font-family: 'Playfair Display', serif;
            font-size: 1.6rem;
            font-weight: 600;
            color: var(--dark);
        }

        .logo-text span {
            color: var(--orange);
        }

        .nav-links {
            display: flex;
            gap: 40px;
            list-style: none;
        }

        .nav-links a {
            color: var(--dark);
            text-decoration: none;
            font-size: 0.95rem;
            font-weight: 500;
            position: relative;
            padding: 5px 0;
            transition: color 0.3s ease;
        }

        .nav-links a::after {
            content: '';
            position: absolute;
            bottom: 0;
            left: 0;
            width: 0;
            height: 2px;
            background: var(--gradient);
            transition: width 0.3s ease;
        }

        .nav-links a:hover {
            color: var(--orange);
        }

        .nav-links a:hover::after {
            width: 100%;
        }

        .nav-cta {
            background: var(--gradient);
            color: white;
            padding: 14px 30px;
            font-size: 0.9rem;
            font-weight: 600;
            border: none;
            border-radius: 8px;
            cursor: pointer;
            transition: all 0.4s ease;
            box-shadow: 0 4px 15px rgba(217, 119, 6, 0.3);
        }

        .nav-cta:hover {
            transform: translateY(-3px);
            box-shadow: 0 8px 25px rgba(217, 119, 6, 0.4);
        }

        /* Hero Section */
        .hero {
            min-height: 100vh;
            position: relative;
            display: flex;
            align-items: center;
            overflow: hidden;
            background: linear-gradient(135deg, var(--warm-white) 0%, var(--cream) 100%);
        }

        .hero-bg {
            position: absolute;
            top: 0;
            right: 0;
            width: 55%;
            height: 100%;
            z-index: 1;
        }

        .hero-bg img {
            width: 100%;
            height: 100%;
            object-fit: cover;
        }

        .hero-bg::before {
            content: '';
            position: absolute;
            inset: 0;
            background: linear-gradient(90deg, var(--warm-white) 0%, transparent 30%);
            z-index: 2;
        }

        .hero-bg::after {
            content: '';
            position: absolute;
            inset: 0;
            background: linear-gradient(to top, rgba(254, 247, 237, 0.5) 0%, transparent 50%);
            z-index: 2;
        }

        .hero-content {
            position: relative;
            z-index: 10;
            padding: 0 60px;
            max-width: 650px;
        }

        .hero-badge {
            display: inline-flex;
            align-items: center;
            gap: 10px;
            background: rgba(217, 119, 6, 0.1);
            border: 1px solid rgba(217, 119, 6, 0.2);
            padding: 10px 20px;
            border-radius: 50px;
            margin-bottom: 30px;
            font-size: 0.85rem;
            font-weight: 600;
            color: var(--orange-dark);
        }

        .hero-badge::before {
            content: '';
            width: 8px;
            height: 8px;
            background: var(--orange);
            border-radius: 50%;
            animation: pulse 2s infinite;
        }

        @keyframes pulse {
            0%, 100% { opacity: 1; box-shadow: 0 0 0 0 rgba(217, 119, 6, 0.4); }
            50% { opacity: 0.8; box-shadow: 0 0 0 10px rgba(217, 119, 6, 0); }
        }

        .hero h1 {
            font-family: 'Playfair Display', serif;
            font-size: clamp(2.8rem, 5vw, 4.2rem);
            font-weight: 600;
            line-height: 1.15;
            margin-bottom: 25px;
            color: var(--dark);
        }

        .hero h1 .highlight {
            color: var(--orange);
            position: relative;
        }

        .hero h1 .highlight::after {
            content: '';
            position: absolute;
            bottom: 5px;
            left: 0;
            width: 100%;
            height: 8px;
            background: rgba(217, 119, 6, 0.2);
            z-index: -1;
        }

        .hero p {
            font-size: 1.15rem;
            color: var(--stone);
            line-height: 1.8;
            margin-bottom: 35px;
        }

        .hero-buttons {
            display: flex;
            gap: 15px;
            margin-bottom: 50px;
        }

        .btn-primary {
            background: var(--gradient);
            color: white;
            padding: 18px 35px;
            font-size: 0.95rem;
            font-weight: 600;
            text-decoration: none;
            border-radius: 8px;
            display: inline-flex;
            align-items: center;
            gap: 10px;
            transition: all 0.4s ease;
            box-shadow: 0 4px 20px rgba(217, 119, 6, 0.3);
        }

        .btn-primary:hover {
            transform: translateY(-3px);
            box-shadow: 0 8px 30px rgba(217, 119, 6, 0.4);
        }

        .btn-secondary {
            background: white;
            color: var(--dark);
            padding: 18px 35px;
            font-size: 0.95rem;
            font-weight: 600;
            text-decoration: none;
            border-radius: 8px;
            border: 2px solid var(--dark);
            transition: all 0.4s ease;
        }

        .btn-secondary:hover {
            background: var(--dark);
            color: white;
        }

        /* Hero Trust Badges */
        .hero-trust {
            display: flex;
            gap: 40px;
        }

        .trust-item {
            display: flex;
            align-items: center;
            gap: 12px;
        }

        .trust-icon {
            width: 50px;
            height: 50px;
            background: white;
            border-radius: 12px;
            display: flex;
            align-items: center;
            justify-content: center;
            box-shadow: 0 4px 15px rgba(0, 0, 0, 0.08);
        }

        .trust-icon svg {
            width: 24px;
            height: 24px;
            stroke: var(--orange);
        }

        .trust-text {
            font-size: 0.85rem;
            color: var(--stone);
        }

        .trust-text strong {
            display: block;
            font-size: 1.1rem;
            color: var(--dark);
            font-weight: 700;
        }

        /* Floating Stats */
        .hero-stats {
            position: absolute;
            right: 80px;
            top: 50%;
            transform: translateY(-50%);
            z-index: 10;
            display: flex;
            flex-direction: column;
            gap: 20px;
        }

        .hero-stat {
            background: white;
            padding: 25px 30px;
            border-radius: 16px;
            box-shadow: 0 10px 40px rgba(0, 0, 0, 0.1);
            text-align: center;
            min-width: 140px;
        }

        .hero-stat-value {
            font-family: 'Playfair Display', serif;
            font-size: 2.5rem;
            font-weight: 700;
            color: var(--orange);
            line-height: 1;
        }

        .hero-stat-label {
            font-size: 0.85rem;
            color: var(--stone);
            margin-top: 5px;
        }

        /* Services Section */
        .services-section {
            padding: 120px 60px;
            background: white;
            position: relative;
        }

        .section-header {
            text-align: center;
            margin-bottom: 80px;
        }

        .section-label {
            display: inline-flex;
            align-items: center;
            gap: 10px;
            background: rgba(217, 119, 6, 0.1);
            padding: 8px 20px;
            border-radius: 50px;
            font-size: 0.85rem;
            font-weight: 600;
            color: var(--orange);
            margin-bottom: 20px;
        }

        .section-title {
            font-family: 'Playfair Display', serif;
            font-size: clamp(2.2rem, 4vw, 3.2rem);
            font-weight: 600;
            color: var(--dark);
            margin-bottom: 20px;
        }

        .section-title span {
            color: var(--orange);
        }

        .section-subtitle {
            font-size: 1.1rem;
            color: var(--stone);
            max-width: 600px;
            margin: 0 auto;
        }

        .services-grid {
            display: grid;
            grid-template-columns: repeat(3, 1fr);
            gap: 30px;
        }

        .service-card {
            background: var(--warm-white);
            border-radius: 20px;
            padding: 40px 35px;
            transition: all 0.4s ease;
            position: relative;
            overflow: hidden;
            border: 1px solid transparent;
        }

        .service-card::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            width: 100%;
            height: 4px;
            background: var(--gradient);
            transform: scaleX(0);
            transition: transform 0.4s ease;
        }

        .service-card:hover {
            transform: translateY(-10px);
            box-shadow: 0 20px 50px rgba(0, 0, 0, 0.1);
            border-color: rgba(217, 119, 6, 0.2);
        }

        .service-card:hover::before {
            transform: scaleX(1);
        }

        .service-icon {
            width: 70px;
            height: 70px;
            background: var(--gradient);
            border-radius: 16px;
            display: flex;
            align-items: center;
            justify-content: center;
            margin-bottom: 25px;
            transition: all 0.4s ease;
        }

        .service-card:hover .service-icon {
            transform: scale(1.1) rotate(5deg);
        }

        .service-icon svg {
            width: 32px;
            height: 32px;
            stroke: white;
        }

        .service-card h3 {
            font-family: 'Playfair Display', serif;
            font-size: 1.4rem;
            font-weight: 600;
            margin-bottom: 15px;
            color: var(--dark);
        }

        .service-card p {
            color: var(--stone);
            font-size: 0.95rem;
            line-height: 1.7;
            margin-bottom: 20px;
        }

        .service-features {
            display: flex;
            flex-direction: column;
            gap: 10px;
        }

        .service-feature {
            display: flex;
            align-items: center;
            gap: 10px;
            font-size: 0.9rem;
            color: var(--dark);
        }

        .service-feature svg {
            width: 18px;
            height: 18px;
            stroke: var(--orange);
            flex-shrink: 0;
        }

        /* About Section */
        .about-section {
            padding: 120px 60px;
            background: var(--cream);
        }

        .about-grid {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 80px;
            align-items: center;
        }

        .about-image {
            position: relative;
        }

        .about-image img {
            width: 100%;
            height: 600px;
            object-fit: cover;
            border-radius: 20px;
            box-shadow: 0 20px 60px rgba(0, 0, 0, 0.15);
        }

        .about-image::before {
            content: '';
            position: absolute;
            top: -20px;
            left: -20px;
            width: 100px;
            height: 100px;
            border: 4px solid var(--orange);
            border-radius: 20px;
            z-index: -1;
        }

        .about-image::after {
            content: '';
            position: absolute;
            bottom: -20px;
            right: -20px;
            width: 150px;
            height: 150px;
            background: var(--gradient);
            border-radius: 20px;
            z-index: -1;
            opacity: 0.3;
        }

        .experience-badge {
            position: absolute;
            bottom: 40px;
            left: -30px;
            background: white;
            padding: 25px 30px;
            border-radius: 16px;
            box-shadow: 0 15px 40px rgba(0, 0, 0, 0.15);
            text-align: center;
        }

        .experience-badge .number {
            font-family: 'Playfair Display', serif;
            font-size: 3rem;
            font-weight: 700;
            color: var(--orange);
            line-height: 1;
        }

        .experience-badge .text {
            font-size: 0.9rem;
            color: var(--stone);
            margin-top: 5px;
        }

        .about-content h2 {
            font-family: 'Playfair Display', serif;
            font-size: 2.8rem;
            font-weight: 600;
            color: var(--dark);
            margin-bottom: 25px;
            line-height: 1.2;
        }

        .about-content h2 span {
            color: var(--orange);
        }

        .about-content > p {
            font-size: 1.1rem;
            color: var(--stone);
            line-height: 1.8;
            margin-bottom: 35px;
        }

        .about-features {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 25px;
            margin-bottom: 40px;
        }

        .about-feature {
            display: flex;
            gap: 15px;
        }

        .about-feature-icon {
            width: 50px;
            height: 50px;
            background: rgba(217, 119, 6, 0.1);
            border-radius: 12px;
            display: flex;
            align-items: center;
            justify-content: center;
            flex-shrink: 0;
        }

        .about-feature-icon svg {
            width: 24px;
            height: 24px;
            stroke: var(--orange);
        }

        .about-feature h4 {
            font-size: 1.05rem;
            font-weight: 600;
            color: var(--dark);
            margin-bottom: 5px;
        }

        .about-feature p {
            font-size: 0.9rem;
            color: var(--stone);
        }

        /* Stats Section */
        .stats-section {
            padding: 100px 60px;
            background: var(--gradient);
            position: relative;
            overflow: hidden;
        }

        .stats-section::before {
            content: '';
            position: absolute;
            inset: 0;
            background: url("data:image/svg+xml,%3Csvg width='60' height='60' viewBox='0 0 60 60' xmlns='http://www.w3.org/2000/svg'%3E%3Cg fill='none' fill-rule='evenodd'%3E%3Cg fill='%23ffffff' fill-opacity='0.1'%3E%3Cpath d='M36 34v-4h-2v4h-4v2h4v4h2v-4h4v-2h-4zm0-30V0h-2v4h-4v2h4v4h2V6h4V4h-4zM6 34v-4H4v4H0v2h4v4h2v-4h4v-2H6zM6 4V0H4v4H0v2h4v4h2V6h4V4H6z'/%3E%3C/g%3E%3C/g%3E%3C/svg%3E");
        }

        .stats-grid {
            display: grid;
            grid-template-columns: repeat(4, 1fr);
            gap: 40px;
            position: relative;
            z-index: 1;
        }

        .stat-item {
            text-align: center;
            color: white;
        }

        .stat-value {
            font-family: 'Playfair Display', serif;
            font-size: 4rem;
            font-weight: 700;
            line-height: 1;
            margin-bottom: 10px;
        }

        .stat-label {
            font-size: 1rem;
            opacity: 0.9;
        }

        /* Pricing Section */
        .pricing-section {
            padding: 120px 60px;
            background: var(--cream);
        }

        .pricing-grid {
            display: grid;
            grid-template-columns: repeat(3, 1fr);
            gap: 30px;
            max-width: 1200px;
            margin: 0 auto;
        }

        .pricing-card {
            background: white;
            border-radius: 24px;
            padding: 40px;
            position: relative;
            transition: all 0.4s ease;
            border: 2px solid transparent;
        }

        .pricing-card:hover {
            transform: translateY(-10px);
            box-shadow: 0 30px 60px rgba(0, 0, 0, 0.1);
        }

        .pricing-card.featured {
            border-color: var(--orange);
            transform: scale(1.05);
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
            color: white;
            padding: 8px 24px;
            border-radius: 50px;
            font-size: 0.8rem;
            font-weight: 600;
            text-transform: uppercase;
            letter-spacing: 1px;
        }

        .pricing-title {
            font-family: 'Playfair Display', serif;
            font-size: 1.5rem;
            color: var(--dark);
            margin-bottom: 10px;
            text-align: center;
        }

        .pricing-description {
            color: var(--stone);
            font-size: 0.95rem;
            text-align: center;
            margin-bottom: 30px;
        }

        .pricing-price {
            text-align: center;
            margin-bottom: 30px;
        }

        .pricing-price .from {
            font-size: 0.9rem;
            color: var(--stone);
        }

        .pricing-price .amount {
            font-family: 'Playfair Display', serif;
            font-size: 3rem;
            font-weight: 700;
            color: var(--orange);
        }

        .pricing-price .unit {
            font-size: 1rem;
            color: var(--stone);
        }

        .pricing-features {
            list-style: none;
            margin-bottom: 30px;
        }

        .pricing-features li {
            display: flex;
            align-items: center;
            gap: 12px;
            padding: 12px 0;
            border-bottom: 1px solid #f0f0f0;
            font-size: 0.95rem;
            color: var(--dark-light);
        }

        .pricing-features li:last-child {
            border-bottom: none;
        }

        .pricing-features svg {
            width: 20px;
            height: 20px;
            stroke: var(--orange);
            flex-shrink: 0;
        }

        .pricing-btn {
            display: block;
            width: 100%;
            padding: 16px;
            background: var(--gradient);
            color: white;
            border: none;
            border-radius: 12px;
            font-size: 1rem;
            font-weight: 600;
            cursor: pointer;
            transition: all 0.3s ease;
            text-align: center;
            text-decoration: none;
        }

        .pricing-btn:hover {
            transform: translateY(-3px);
            box-shadow: 0 10px 30px rgba(217, 119, 6, 0.3);
        }

        .pricing-card:not(.featured) .pricing-btn {
            background: white;
            color: var(--orange);
            border: 2px solid var(--orange);
        }

        .pricing-card:not(.featured) .pricing-btn:hover {
            background: var(--orange);
            color: white;
        }

        @media (max-width: 992px) {
            .pricing-grid {
                grid-template-columns: 1fr;
                max-width: 400px;
            }

            .pricing-card.featured {
                transform: none;
            }

            .pricing-card.featured:hover {
                transform: translateY(-10px);
            }
        }

        /* Gallery Section */
        .gallery-section {
            padding: 120px 60px;
            background: white;
        }

        .gallery-grid {
            display: grid;
            grid-template-columns: repeat(4, 1fr);
            grid-template-rows: repeat(2, 250px);
            gap: 20px;
        }

        .gallery-item {
            position: relative;
            border-radius: 16px;
            overflow: hidden;
            cursor: pointer;
        }

        .gallery-item:first-child {
            grid-column: span 2;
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
            background: linear-gradient(to top, rgba(28, 25, 23, 0.8) 0%, transparent 60%);
            opacity: 0;
            transition: opacity 0.4s ease;
            display: flex;
            align-items: flex-end;
            padding: 25px;
        }

        .gallery-item:hover .gallery-overlay {
            opacity: 1;
        }

        .gallery-caption {
            color: white;
            font-size: 1.1rem;
            font-weight: 600;
        }

        /* Testimonials Section */
        .testimonials-section {
            padding: 120px 60px;
            background: var(--cream);
            position: relative;
        }

        .testimonials-section::before {
            content: '"';
            position: absolute;
            top: 80px;
            left: 60px;
            font-family: 'Playfair Display', serif;
            font-size: 25rem;
            color: rgba(217, 119, 6, 0.05);
            line-height: 1;
            pointer-events: none;
        }

        .testimonials-grid {
            display: grid;
            grid-template-columns: repeat(3, 1fr);
            gap: 30px;
            margin-top: 60px;
        }

        .testimonial-card {
            background: white;
            padding: 40px;
            border-radius: 20px;
            box-shadow: 0 10px 40px rgba(0, 0, 0, 0.06);
            transition: all 0.4s ease;
        }

        .testimonial-card:hover {
            transform: translateY(-10px);
            box-shadow: 0 20px 50px rgba(0, 0, 0, 0.12);
        }

        .testimonial-stars {
            display: flex;
            gap: 5px;
            margin-bottom: 20px;
        }

        .testimonial-stars svg {
            width: 20px;
            height: 20px;
            fill: var(--orange);
        }

        .testimonial-text {
            font-size: 1.05rem;
            color: var(--dark);
            line-height: 1.8;
            margin-bottom: 25px;
            font-style: italic;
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
            border: 3px solid var(--cream);
        }

        .testimonial-info h4 {
            font-size: 1rem;
            font-weight: 600;
            color: var(--dark);
        }

        .testimonial-info span {
            font-size: 0.85rem;
            color: var(--orange);
        }

        /* CTA Section */
        .cta-section {
            padding: 120px 60px;
            background: var(--dark);
            text-align: center;
            position: relative;
            overflow: hidden;
        }

        .cta-section::before {
            content: '';
            position: absolute;
            top: -50%;
            left: -20%;
            width: 60%;
            height: 200%;
            background: radial-gradient(ellipse, rgba(217, 119, 6, 0.15) 0%, transparent 60%);
            pointer-events: none;
        }

        .cta-section::after {
            content: '';
            position: absolute;
            bottom: -50%;
            right: -20%;
            width: 60%;
            height: 200%;
            background: radial-gradient(ellipse, rgba(245, 158, 11, 0.1) 0%, transparent 60%);
            pointer-events: none;
        }

        .cta-content {
            position: relative;
            z-index: 1;
            max-width: 700px;
            margin: 0 auto;
        }

        .cta-content h2 {
            font-family: 'Playfair Display', serif;
            font-size: 3rem;
            font-weight: 600;
            color: white;
            margin-bottom: 20px;
        }

        .cta-content h2 span {
            color: var(--orange);
        }

        .cta-content p {
            font-size: 1.15rem;
            color: var(--stone-light);
            margin-bottom: 40px;
        }

        .cta-buttons {
            display: flex;
            gap: 20px;
            justify-content: center;
        }

        .btn-white {
            background: white;
            color: var(--dark);
            padding: 18px 40px;
            font-size: 1rem;
            font-weight: 600;
            text-decoration: none;
            border-radius: 8px;
            display: inline-flex;
            align-items: center;
            gap: 10px;
            transition: all 0.4s ease;
        }

        .btn-white:hover {
            background: var(--orange);
            color: white;
            transform: translateY(-3px);
        }

        .btn-outline-light {
            background: transparent;
            color: white;
            padding: 18px 40px;
            font-size: 1rem;
            font-weight: 600;
            text-decoration: none;
            border-radius: 8px;
            border: 2px solid rgba(255, 255, 255, 0.3);
            display: inline-flex;
            align-items: center;
            gap: 10px;
            transition: all 0.4s ease;
        }

        .btn-outline-light:hover {
            border-color: var(--orange);
            color: var(--orange);
        }

        /* Contact Section */
        .contact-section {
            padding: 120px 60px;
            background: var(--warm-white);
        }

        .contact-grid {
            display: grid;
            grid-template-columns: 1fr 1.2fr;
            gap: 80px;
        }

        .contact-info h2 {
            font-family: 'Playfair Display', serif;
            font-size: 2.8rem;
            font-weight: 600;
            color: var(--dark);
            margin-bottom: 20px;
        }

        .contact-info h2 span {
            color: var(--orange);
        }

        .contact-info > p {
            font-size: 1.1rem;
            color: var(--stone);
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

        .contact-item-icon {
            width: 60px;
            height: 60px;
            background: rgba(217, 119, 6, 0.1);
            border-radius: 12px;
            display: flex;
            align-items: center;
            justify-content: center;
        }

        .contact-item-icon svg {
            width: 26px;
            height: 26px;
            stroke: var(--orange);
        }

        .contact-item-text h4 {
            font-size: 0.85rem;
            color: var(--stone);
            text-transform: uppercase;
            letter-spacing: 1px;
            margin-bottom: 5px;
        }

        .contact-item-text p {
            font-size: 1.15rem;
            color: var(--dark);
            font-weight: 500;
        }

        .contact-form {
            background: white;
            padding: 50px;
            border-radius: 24px;
            box-shadow: 0 15px 50px rgba(0, 0, 0, 0.08);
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
            font-size: 0.9rem;
            font-weight: 600;
            color: var(--dark);
            margin-bottom: 10px;
        }

        .form-group input,
        .form-group textarea,
        .form-group select {
            width: 100%;
            padding: 16px 20px;
            background: var(--cream);
            border: 2px solid transparent;
            border-radius: 10px;
            font-family: inherit;
            font-size: 1rem;
            color: var(--dark);
            transition: all 0.3s ease;
        }

        .form-group input:focus,
        .form-group textarea:focus,
        .form-group select:focus {
            outline: none;
            border-color: var(--orange);
            background: white;
        }

        .form-group textarea {
            min-height: 140px;
            resize: vertical;
        }

        .form-submit {
            width: 100%;
            background: var(--gradient);
            color: white;
            padding: 18px;
            font-size: 1rem;
            font-weight: 600;
            border: none;
            border-radius: 10px;
            cursor: pointer;
            transition: all 0.4s ease;
            box-shadow: 0 4px 20px rgba(217, 119, 6, 0.3);
        }

        .form-submit:hover {
            transform: translateY(-3px);
            box-shadow: 0 8px 30px rgba(217, 119, 6, 0.4);
        }

        /* Footer */
        footer {
            background: var(--dark);
            padding: 80px 60px 30px;
        }

        .footer-grid {
            display: grid;
            grid-template-columns: 2fr 1fr 1fr 1fr;
            gap: 60px;
            margin-bottom: 60px;
        }

        .footer-brand .logo {
            margin-bottom: 20px;
        }

        .footer-brand .logo-text {
            color: white;
        }

        .footer-brand p {
            color: var(--stone);
            font-size: 0.95rem;
            line-height: 1.8;
            margin-bottom: 25px;
        }

        .footer-social {
            display: flex;
            gap: 12px;
        }

        .footer-social a {
            width: 45px;
            height: 45px;
            background: var(--dark-light);
            border-radius: 10px;
            display: flex;
            align-items: center;
            justify-content: center;
            transition: all 0.3s ease;
        }

        .footer-social a:hover {
            background: var(--orange);
            transform: translateY(-3px);
        }

        .footer-social a svg {
            width: 20px;
            height: 20px;
            fill: white;
        }

        .footer-column h4 {
            font-size: 1rem;
            font-weight: 600;
            color: white;
            margin-bottom: 25px;
        }

        .footer-column ul {
            list-style: none;
        }

        .footer-column ul li {
            margin-bottom: 12px;
        }

        .footer-column ul a {
            color: var(--stone);
            text-decoration: none;
            font-size: 0.95rem;
            transition: color 0.3s ease;
        }

        .footer-column ul a:hover {
            color: var(--orange);
        }

        .footer-bottom {
            display: flex;
            justify-content: space-between;
            align-items: center;
            padding-top: 30px;
            border-top: 1px solid var(--dark-light);
        }

        .footer-bottom p {
            color: var(--stone);
            font-size: 0.9rem;
        }

        .footer-bottom a {
            color: var(--orange);
            text-decoration: none;
        }

        /* Back to Portfolio */
        .portfolio-badge {
            position: fixed;
            bottom: 30px;
            right: 30px;
            background: var(--gradient);
            color: white;
            padding: 15px 25px;
            font-size: 0.85rem;
            font-weight: 600;
            text-decoration: none;
            border-radius: 10px;
            z-index: 1000;
            display: flex;
            align-items: center;
            gap: 10px;
            box-shadow: 0 10px 30px rgba(217, 119, 6, 0.4);
            transition: all 0.3s ease;
        }

        .portfolio-badge:hover {
            transform: translateY(-5px);
            box-shadow: 0 15px 40px rgba(217, 119, 6, 0.5);
        }

        /* Animation elements - hidden before GSAP loads */
        .hero-badge, .hero h1, .hero p, .hero-buttons, .hero-trust, .hero-stat,
        .service-card, .about-image, .about-content, .gallery-item, .testimonial-card {
            visibility: hidden;
        }

        /* Responsive */
        @media (max-width: 1200px) {
            .hero-stats {
                display: none;
            }
            .services-grid {
                grid-template-columns: repeat(2, 1fr);
            }
            .gallery-grid {
                grid-template-columns: repeat(2, 1fr);
            }
            .gallery-item:first-child {
                grid-column: span 2;
                grid-row: span 1;
            }
        }

        @media (max-width: 1024px) {
            /* Navbar */
            .navbar {
                padding: 15px 30px;
            }
            .navbar.scrolled {
                padding: 12px 30px;
            }
            .logo-icon {
                width: 45px;
                height: 45px;
                font-size: 1.3rem;
            }
            .logo-text {
                font-size: 1.4rem;
            }
            .nav-links {
                display: none;
            }
            .nav-cta {
                padding: 12px 24px;
                font-size: 0.85rem;
            }

            /* Hero */
            .hero-content {
                padding: 0 30px;
                max-width: 100%;
            }
            .hero-bg {
                width: 100%;
                opacity: 0.3;
            }
            .hero h1 {
                font-size: clamp(2.2rem, 4vw, 3.2rem);
            }
            .hero p {
                font-size: 1.05rem;
            }
            .hero-badge {
                font-size: 0.8rem;
                padding: 8px 16px;
            }

            /* Sections */
            .services-section,
            .about-section,
            .gallery-section,
            .testimonials-section,
            .contact-section {
                padding: 80px 30px;
            }
            .stats-section,
            .cta-section {
                padding: 70px 30px;
            }
            .pricing-section {
                padding: 80px 30px;
            }

            /* Grids */
            .about-grid {
                grid-template-columns: 1fr;
                gap: 50px;
            }
            .about-image {
                order: -1;
            }
            .stats-grid {
                grid-template-columns: repeat(2, 1fr);
                gap: 30px;
            }
            .testimonials-grid {
                grid-template-columns: 1fr;
            }
            .contact-grid {
                grid-template-columns: 1fr;
                gap: 50px;
            }
            .footer-grid {
                grid-template-columns: 1fr 1fr;
                gap: 40px;
            }

            /* Typography */
            .section-title {
                font-size: clamp(2rem, 3.5vw, 2.8rem);
            }
            .section-subtitle {
                font-size: 1rem;
            }

            footer {
                padding: 60px 30px 30px;
            }
        }

        @media (max-width: 768px) {
            /* Navbar */
            .navbar {
                padding: 12px 20px;
            }
            .navbar.scrolled {
                padding: 10px 20px;
            }
            .logo-icon {
                width: 40px;
                height: 40px;
                font-size: 1.2rem;
                border-radius: 10px;
            }
            .logo-text {
                font-size: 1.2rem;
            }
            .nav-cta {
                padding: 10px 20px;
                font-size: 0.8rem;
            }

            /* Hero */
            .hero {
                min-height: 90vh;
            }
            .hero-content {
                padding: 0 20px;
            }
            .hero h1 {
                font-size: clamp(1.8rem, 5vw, 2.5rem);
                margin-bottom: 20px;
            }
            .hero p {
                font-size: 1rem;
                margin-bottom: 25px;
            }
            .hero-badge {
                font-size: 0.75rem;
                padding: 8px 14px;
                margin-bottom: 20px;
            }
            .hero-buttons {
                flex-direction: column;
                gap: 12px;
                margin-bottom: 35px;
            }
            .btn-primary,
            .btn-secondary {
                padding: 15px 28px;
                font-size: 0.9rem;
                width: 100%;
                justify-content: center;
            }
            .hero-trust {
                flex-direction: column;
                gap: 20px;
            }
            .trust-icon {
                width: 45px;
                height: 45px;
            }
            .trust-icon svg {
                width: 20px;
                height: 20px;
            }
            .trust-text {
                font-size: 0.8rem;
            }
            .trust-text strong {
                font-size: 1rem;
            }

            /* Sections */
            .services-section,
            .about-section,
            .gallery-section,
            .testimonials-section,
            .contact-section {
                padding: 60px 20px;
            }
            .stats-section,
            .cta-section {
                padding: 50px 20px;
            }
            .pricing-section {
                padding: 60px 20px;
            }

            /* Section headers */
            .section-header {
                margin-bottom: 50px;
            }
            .section-label {
                font-size: 0.8rem;
                padding: 6px 16px;
                margin-bottom: 15px;
            }
            .section-title {
                font-size: clamp(1.8rem, 4vw, 2.2rem);
                margin-bottom: 15px;
            }
            .section-subtitle {
                font-size: 0.95rem;
            }

            /* Services */
            .services-grid {
                grid-template-columns: 1fr;
                gap: 20px;
            }
            .service-card {
                padding: 30px 25px;
            }
            .service-icon {
                width: 60px;
                height: 60px;
                margin-bottom: 20px;
            }
            .service-icon svg {
                width: 28px;
                height: 28px;
            }
            .service-card h3 {
                font-size: 1.25rem;
                margin-bottom: 12px;
            }
            .service-card p {
                font-size: 0.9rem;
                margin-bottom: 15px;
            }

            /* About */
            .about-features {
                grid-template-columns: 1fr;
                gap: 20px;
                margin-bottom: 30px;
            }
            .about-content h2 {
                font-size: 2rem;
                margin-bottom: 20px;
            }
            .about-content > p {
                font-size: 1rem;
                margin-bottom: 25px;
            }
            .about-image img {
                height: 400px;
            }
            .experience-badge {
                left: 20px;
                bottom: 20px;
                padding: 20px 25px;
            }
            .experience-badge .number {
                font-size: 2.5rem;
            }

            /* Stats */
            .stats-grid {
                grid-template-columns: 1fr;
                gap: 25px;
            }
            .stat-value {
                font-size: 3rem;
            }
            .stat-label {
                font-size: 0.9rem;
            }

            /* Gallery */
            .gallery-grid {
                grid-template-columns: 1fr;
                grid-template-rows: auto;
                gap: 15px;
            }
            .gallery-item:first-child {
                grid-column: span 1;
                grid-row: span 1;
            }
            .gallery-overlay {
                padding: 20px;
            }

            /* CTA */
            .cta-content h2 {
                font-size: 2rem;
                margin-bottom: 15px;
            }
            .cta-content p {
                font-size: 1rem;
                margin-bottom: 30px;
            }
            .cta-buttons {
                flex-direction: column;
                align-items: stretch;
                gap: 12px;
            }
            .btn-white,
            .btn-outline-light {
                padding: 15px 30px;
                font-size: 0.95rem;
                width: 100%;
                justify-content: center;
            }

            /* Contact */
            .contact-info h2 {
                font-size: 2rem;
                margin-bottom: 15px;
            }
            .contact-info > p {
                font-size: 1rem;
                margin-bottom: 30px;
            }
            .contact-details {
                gap: 20px;
            }
            .contact-item-icon {
                width: 50px;
                height: 50px;
            }
            .contact-item-text h4 {
                font-size: 0.8rem;
            }
            .contact-item-text p {
                font-size: 1.05rem;
            }
            .contact-form {
                padding: 35px 25px;
            }
            .form-row {
                grid-template-columns: 1fr;
            }

            /* Footer */
            .footer-grid {
                grid-template-columns: 1fr;
                gap: 40px;
                margin-bottom: 40px;
            }
            .footer-bottom {
                flex-direction: column;
                gap: 15px;
                text-align: center;
            }

            /* Portfolio badge */
            .portfolio-badge {
                bottom: 20px;
                right: 20px;
                padding: 12px 20px;
                font-size: 0.8rem;
            }
        }

        @media (max-width: 480px) {
            /* Navbar */
            .navbar {
                padding: 10px 15px;
            }
            .navbar.scrolled {
                padding: 8px 15px;
            }
            .logo-icon {
                width: 35px;
                height: 35px;
                font-size: 1.1rem;
                border-radius: 8px;
            }
            .logo-text {
                font-size: 1.1rem;
            }
            .nav-cta {
                padding: 8px 16px;
                font-size: 0.75rem;
                border-radius: 6px;
            }

            /* Hero */
            .hero {
                min-height: 85vh;
            }
            .hero-content {
                padding: 0 15px;
            }
            .hero h1 {
                font-size: clamp(1.6rem, 6vw, 2rem);
                margin-bottom: 15px;
                line-height: 1.2;
            }
            .hero h1 .highlight::after {
                height: 6px;
                bottom: 3px;
            }
            .hero p {
                font-size: 0.95rem;
                line-height: 1.6;
                margin-bottom: 20px;
            }
            .hero-badge {
                font-size: 0.7rem;
                padding: 7px 12px;
                gap: 8px;
                margin-bottom: 15px;
            }
            .hero-badge::before {
                width: 6px;
                height: 6px;
            }
            .hero-buttons {
                gap: 10px;
                margin-bottom: 30px;
            }
            .btn-primary,
            .btn-secondary {
                padding: 13px 24px;
                font-size: 0.85rem;
                border-radius: 6px;
            }
            .trust-item {
                gap: 10px;
            }
            .trust-icon {
                width: 40px;
                height: 40px;
                border-radius: 10px;
            }
            .trust-icon svg {
                width: 18px;
                height: 18px;
            }
            .trust-text {
                font-size: 0.75rem;
            }
            .trust-text strong {
                font-size: 0.95rem;
            }

            /* Sections */
            .services-section,
            .about-section,
            .gallery-section,
            .testimonials-section,
            .contact-section {
                padding: 50px 15px;
            }
            .stats-section,
            .cta-section {
                padding: 40px 15px;
            }
            .pricing-section {
                padding: 50px 15px;
            }

            /* Section headers */
            .section-header {
                margin-bottom: 40px;
            }
            .section-label {
                font-size: 0.75rem;
                padding: 6px 14px;
                margin-bottom: 12px;
            }
            .section-title {
                font-size: clamp(1.6rem, 5vw, 2rem);
                margin-bottom: 12px;
            }
            .section-subtitle {
                font-size: 0.9rem;
                line-height: 1.6;
            }

            /* Services */
            .services-grid {
                gap: 15px;
            }
            .service-card {
                padding: 25px 20px;
                border-radius: 16px;
            }
            .service-icon {
                width: 55px;
                height: 55px;
                margin-bottom: 15px;
                border-radius: 12px;
            }
            .service-icon svg {
                width: 26px;
                height: 26px;
            }
            .service-card h3 {
                font-size: 1.15rem;
                margin-bottom: 10px;
            }
            .service-card p {
                font-size: 0.85rem;
                margin-bottom: 12px;
                line-height: 1.6;
            }
            .service-feature {
                font-size: 0.85rem;
                gap: 8px;
            }
            .service-feature svg {
                width: 16px;
                height: 16px;
            }

            /* About */
            .about-grid {
                gap: 35px;
            }
            .about-content h2 {
                font-size: 1.75rem;
                margin-bottom: 15px;
            }
            .about-content > p {
                font-size: 0.95rem;
                line-height: 1.7;
                margin-bottom: 20px;
            }
            .about-features {
                gap: 15px;
                margin-bottom: 25px;
            }
            .about-feature {
                gap: 12px;
            }
            .about-feature-icon {
                width: 45px;
                height: 45px;
                border-radius: 10px;
            }
            .about-feature-icon svg {
                width: 20px;
                height: 20px;
            }
            .about-feature h4 {
                font-size: 0.95rem;
                margin-bottom: 4px;
            }
            .about-feature p {
                font-size: 0.85rem;
            }
            .about-image img {
                height: 350px;
                border-radius: 16px;
            }
            .about-image::before,
            .about-image::after {
                display: none;
            }
            .experience-badge {
                left: 15px;
                bottom: 15px;
                padding: 18px 22px;
                border-radius: 12px;
            }
            .experience-badge .number {
                font-size: 2.2rem;
            }
            .experience-badge .text {
                font-size: 0.85rem;
            }

            /* Stats */
            .stats-grid {
                gap: 20px;
            }
            .stat-value {
                font-size: 2.5rem;
                margin-bottom: 8px;
            }
            .stat-label {
                font-size: 0.85rem;
            }

            /* Pricing */
            .pricing-card {
                padding: 30px 20px;
                border-radius: 20px;
            }
            .pricing-title {
                font-size: 1.3rem;
                margin-bottom: 8px;
            }
            .pricing-description {
                font-size: 0.9rem;
                margin-bottom: 25px;
            }
            .pricing-price {
                margin-bottom: 25px;
            }
            .pricing-price .amount {
                font-size: 2.5rem;
            }
            .pricing-price .from,
            .pricing-price .unit {
                font-size: 0.85rem;
            }
            .pricing-features li {
                padding: 10px 0;
                font-size: 0.9rem;
            }
            .pricing-features svg {
                width: 18px;
                height: 18px;
            }
            .pricing-btn {
                padding: 14px;
                font-size: 0.95rem;
            }

            /* Gallery */
            .gallery-grid {
                gap: 12px;
            }
            .gallery-overlay {
                padding: 15px;
            }
            .gallery-caption {
                font-size: 1rem;
            }

            /* Testimonials */
            .testimonials-section::before {
                font-size: 15rem;
                top: 60px;
                left: 30px;
            }
            .testimonials-grid {
                margin-top: 40px;
                gap: 20px;
            }
            .testimonial-card {
                padding: 30px 20px;
                border-radius: 16px;
            }
            .testimonial-stars {
                margin-bottom: 15px;
            }
            .testimonial-stars svg {
                width: 18px;
                height: 18px;
            }
            .testimonial-text {
                font-size: 0.95rem;
                line-height: 1.7;
                margin-bottom: 20px;
            }
            .testimonial-avatar {
                width: 50px;
                height: 50px;
            }
            .testimonial-info h4 {
                font-size: 0.95rem;
            }
            .testimonial-info span {
                font-size: 0.8rem;
            }

            /* CTA */
            .cta-content h2 {
                font-size: 1.75rem;
                margin-bottom: 12px;
                line-height: 1.3;
            }
            .cta-content p {
                font-size: 0.95rem;
                line-height: 1.7;
                margin-bottom: 25px;
            }
            .cta-buttons {
                gap: 10px;
            }
            .btn-white,
            .btn-outline-light {
                padding: 13px 25px;
                font-size: 0.9rem;
                border-radius: 6px;
            }

            /* Contact */
            .contact-grid {
                gap: 35px;
            }
            .contact-info h2 {
                font-size: 1.75rem;
                margin-bottom: 12px;
            }
            .contact-info > p {
                font-size: 0.95rem;
                line-height: 1.7;
                margin-bottom: 25px;
            }
            .contact-details {
                gap: 18px;
            }
            .contact-item {
                gap: 15px;
            }
            .contact-item-icon {
                width: 45px;
                height: 45px;
                border-radius: 10px;
            }
            .contact-item-icon svg {
                width: 22px;
                height: 22px;
            }
            .contact-item-text h4 {
                font-size: 0.75rem;
                margin-bottom: 4px;
            }
            .contact-item-text p {
                font-size: 1rem;
            }
            .contact-form {
                padding: 30px 20px;
                border-radius: 20px;
            }
            .form-group {
                margin-bottom: 15px;
            }
            .form-group label {
                font-size: 0.85rem;
                margin-bottom: 8px;
            }
            .form-group input,
            .form-group textarea,
            .form-group select {
                padding: 14px 16px;
                font-size: 0.95rem;
                border-radius: 8px;
            }
            .form-group textarea {
                min-height: 120px;
            }
            .form-submit {
                padding: 15px;
                font-size: 0.95rem;
                border-radius: 8px;
            }

            /* Footer */
            footer {
                padding: 50px 15px 25px;
            }
            .footer-grid {
                gap: 30px;
                margin-bottom: 30px;
            }
            .footer-brand p {
                font-size: 0.9rem;
                margin-bottom: 20px;
            }
            .footer-social a {
                width: 42px;
                height: 42px;
                border-radius: 8px;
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
                margin-bottom: 10px;
            }
            .footer-column ul a {
                font-size: 0.9rem;
            }
            .footer-bottom {
                padding-top: 25px;
            }
            .footer-bottom p {
                font-size: 0.85rem;
            }

            /* Portfolio badge */
            .portfolio-badge {
                bottom: 15px;
                right: 15px;
                padding: 10px 16px;
                font-size: 0.75rem;
                border-radius: 8px;
                gap: 8px;
            }
        }
    </style>
</head>
<body>
    <!-- Background Pattern -->
    <div class="bg-pattern"></div>

    <!-- Navigation -->
    <nav class="navbar">
        <a href="#" class="logo">
            <div class="logo-icon">B</div>
            <span class="logo-text">Bati<span>Pro</span></span>
        </a>
        <ul class="nav-links">
            <li><a href="#services">Services</a></li>
            <li><a href="#tarifs">Tarifs</a></li>
            <li><a href="#realisations">Réalisations</a></li>
            <li><a href="#temoignages">Témoignages</a></li>
            <li><a href="#contact">Contact</a></li>
        </ul>
        <button class="nav-cta" onclick="document.getElementById('contact').scrollIntoView({behavior: 'smooth'})">
            Devis gratuit
        </button>
    </nav>

    <!-- Hero Section -->
    <section class="hero">
        <div class="hero-bg">
            <img src="{{ asset('images/demo/artisan-batiment/hero.jpg') }}" alt="Artisan bâtiment">
        </div>

        <div class="hero-content">
            <div class="hero-badge">Artisan qualifié depuis 25 ans</div>
            <h1>Votre projet mérite un <span class="highlight">artisan d'exception</span></h1>
            <p>Maçonnerie, plomberie, électricité, rénovation complète. Une équipe passionnée qui transforme vos idées en réalité, avec un savoir-faire artisanal et une garantie décennale.</p>

            <div class="hero-buttons">
                <a href="#contact" class="btn-primary">
                    Demander un devis gratuit
                    <svg width="20" height="20" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 8l4 4m0 0l-4 4m4-4H3"/></svg>
                </a>
                <a href="#realisations" class="btn-secondary">Voir nos réalisations</a>
            </div>

            <div class="hero-trust">
                <div class="trust-item">
                    <div class="trust-icon">
                        <svg fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z"/></svg>
                    </div>
                    <div class="trust-text">
                        <strong>Garantie décennale</strong>
                        Protection 10 ans
                    </div>
                </div>
                <div class="trust-item">
                    <div class="trust-icon">
                        <svg fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                    </div>
                    <div class="trust-text">
                        <strong>Devis sous 48h</strong>
                        Réponse rapide
                    </div>
                </div>
            </div>
        </div>

        <div class="hero-stats">
            <div class="hero-stat">
                <div class="hero-stat-value">500+</div>
                <div class="hero-stat-label">Chantiers réalisés</div>
            </div>
            <div class="hero-stat">
                <div class="hero-stat-value">25</div>
                <div class="hero-stat-label">Ans d'expérience</div>
            </div>
            <div class="hero-stat">
                <div class="hero-stat-value">100%</div>
                <div class="hero-stat-label">Clients satisfaits</div>
            </div>
        </div>
    </section>

    <!-- Services Section -->
    <section class="services-section" id="services">
        <div class="section-header">
            <span class="section-label">
                <svg width="16" height="16" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4"/></svg>
                Nos métiers
            </span>
            <h2 class="section-title">Une expertise <span>complète</span> pour tous vos travaux</h2>
            <p class="section-subtitle">De la rénovation à la construction, nous maîtrisons tous les corps de métier du bâtiment.</p>
        </div>

        <div class="services-grid">
            <div class="service-card">
                <div class="service-icon">
                    <svg fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4"/></svg>
                </div>
                <h3>Maçonnerie Générale</h3>
                <p>Construction, extension, murs porteurs, cloisons. Des fondations à la toiture, nous réalisons tous vos projets de gros œuvre.</p>
                <div class="service-features">
                    <span class="service-feature">
                        <svg fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/></svg>
                        Construction neuve
                    </span>
                    <span class="service-feature">
                        <svg fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/></svg>
                        Extension & surélévation
                    </span>
                    <span class="service-feature">
                        <svg fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/></svg>
                        Ouverture murs porteurs
                    </span>
                </div>
            </div>

            <div class="service-card">
                <div class="service-icon">
                    <svg fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 4v5h.582m15.356 2A8.001 8.001 0 004.582 9m0 0H9m11 11v-5h-.581m0 0a8.003 8.003 0 01-15.357-2m15.357 2H15"/></svg>
                </div>
                <h3>Rénovation Complète</h3>
                <p>Transformation totale de votre habitat. Nous coordonnons tous les corps de métier pour un résultat clé en main.</p>
                <div class="service-features">
                    <span class="service-feature">
                        <svg fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/></svg>
                        Projet clé en main
                    </span>
                    <span class="service-feature">
                        <svg fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/></svg>
                        Suivi de chantier
                    </span>
                    <span class="service-feature">
                        <svg fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/></svg>
                        Respect des délais
                    </span>
                </div>
            </div>

            <div class="service-card">
                <div class="service-icon">
                    <svg fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19.428 15.428a2 2 0 00-1.022-.547l-2.387-.477a6 6 0 00-3.86.517l-.318.158a6 6 0 01-3.86.517L6.05 15.21a2 2 0 00-1.806.547M8 4h8l-1 1v5.172a2 2 0 00.586 1.414l5 5c1.26 1.26.367 3.414-1.415 3.414H4.828c-1.782 0-2.674-2.154-1.414-3.414l5-5A2 2 0 009 10.172V5L8 4z"/></svg>
                </div>
                <h3>Plomberie & Sanitaires</h3>
                <p>Installation, rénovation et dépannage plomberie. Création de salles de bain complètes, cuisine, chauffage.</p>
                <div class="service-features">
                    <span class="service-feature">
                        <svg fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/></svg>
                        Salle de bain complète
                    </span>
                    <span class="service-feature">
                        <svg fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/></svg>
                        Chauffage
                    </span>
                    <span class="service-feature">
                        <svg fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/></svg>
                        Dépannage urgent
                    </span>
                </div>
            </div>

            <div class="service-card">
                <div class="service-icon">
                    <svg fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 10V3L4 14h7v7l9-11h-7z"/></svg>
                </div>
                <h3>Électricité</h3>
                <p>Installation et mise aux normes électriques. Tableau, prises, éclairage, domotique pour votre confort et sécurité.</p>
                <div class="service-features">
                    <span class="service-feature">
                        <svg fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/></svg>
                        Mise aux normes NF C 15-100
                    </span>
                    <span class="service-feature">
                        <svg fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/></svg>
                        Tableau électrique
                    </span>
                    <span class="service-feature">
                        <svg fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/></svg>
                        Domotique
                    </span>
                </div>
            </div>

            <div class="service-card">
                <div class="service-icon">
                    <svg fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 5a1 1 0 011-1h14a1 1 0 011 1v2a1 1 0 01-1 1H5a1 1 0 01-1-1V5zM4 13a1 1 0 011-1h6a1 1 0 011 1v6a1 1 0 01-1 1H5a1 1 0 01-1-1v-6zM16 13a1 1 0 011-1h2a1 1 0 011 1v6a1 1 0 01-1 1h-2a1 1 0 01-1-1v-6z"/></svg>
                </div>
                <h3>Carrelage & Sols</h3>
                <p>Pose de carrelage, faïence, parquet, sols souples. Finitions impeccables pour un rendu professionnel garanti.</p>
                <div class="service-features">
                    <span class="service-feature">
                        <svg fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/></svg>
                        Carrelage grand format
                    </span>
                    <span class="service-feature">
                        <svg fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/></svg>
                        Parquet massif & stratifié
                    </span>
                    <span class="service-feature">
                        <svg fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/></svg>
                        Faïence murale
                    </span>
                </div>
            </div>

            <div class="service-card">
                <div class="service-icon">
                    <svg fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 21a4 4 0 01-4-4V5a2 2 0 012-2h4a2 2 0 012 2v12a4 4 0 01-4 4zm0 0h12a2 2 0 002-2v-4a2 2 0 00-2-2h-2.343M11 7.343l1.657-1.657a2 2 0 012.828 0l2.829 2.829a2 2 0 010 2.828l-8.486 8.485M7 17h.01"/></svg>
                </div>
                <h3>Peinture & Finitions</h3>
                <p>Peinture intérieure et extérieure, enduits décoratifs, ravalement de façade. La touche finale qui fait la différence.</p>
                <div class="service-features">
                    <span class="service-feature">
                        <svg fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/></svg>
                        Peinture écologique
                    </span>
                    <span class="service-feature">
                        <svg fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/></svg>
                        Enduits décoratifs
                    </span>
                    <span class="service-feature">
                        <svg fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/></svg>
                        Ravalement façade
                    </span>
                </div>
            </div>
        </div>
    </section>

    <!-- Pricing Section -->
    <section class="pricing-section" id="tarifs">
        <div class="section-header">
            <span class="section-label">
                <svg width="16" height="16" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V7m0 1v8m0 0v1m0-1c-1.11 0-2.08-.402-2.599-1M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                Nos tarifs
            </span>
            <h2 class="section-title">Des prix <span>transparents</span> pour tous vos projets</h2>
            <p class="section-subtitle">Devis détaillé gratuit sous 48h. Pas de surprise, des tarifs clairs.</p>
        </div>

        <div class="pricing-grid">
            <div class="pricing-card">
                <h3 class="pricing-title">Petits Travaux</h3>
                <p class="pricing-description">Dépannage et interventions rapides</p>
                <div class="pricing-price">
                    <span class="from">À partir de</span>
                    <span class="amount">150€</span>
                    <span class="unit">/ intervention</span>
                </div>
                <ul class="pricing-features">
                    <li>
                        <svg fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/></svg>
                        Dépannage plomberie
                    </li>
                    <li>
                        <svg fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/></svg>
                        Réparation électrique
                    </li>
                    <li>
                        <svg fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/></svg>
                        Petite maçonnerie
                    </li>
                    <li>
                        <svg fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/></svg>
                        Intervention sous 24-48h
                    </li>
                </ul>
                <a href="#contact" class="pricing-btn">Demander un devis</a>
            </div>

            <div class="pricing-card featured">
                <span class="pricing-badge">Le plus demandé</span>
                <h3 class="pricing-title">Rénovation</h3>
                <p class="pricing-description">Rénovation partielle ou complète</p>
                <div class="pricing-price">
                    <span class="from">À partir de</span>
                    <span class="amount">800€</span>
                    <span class="unit">/ m²</span>
                </div>
                <ul class="pricing-features">
                    <li>
                        <svg fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/></svg>
                        Salle de bain complète
                    </li>
                    <li>
                        <svg fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/></svg>
                        Cuisine équipée
                    </li>
                    <li>
                        <svg fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/></svg>
                        Rénovation appartement
                    </li>
                    <li>
                        <svg fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/></svg>
                        Garantie décennale
                    </li>
                    <li>
                        <svg fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/></svg>
                        Suivi de chantier inclus
                    </li>
                </ul>
                <a href="#contact" class="pricing-btn">Demander un devis</a>
            </div>

            <div class="pricing-card">
                <h3 class="pricing-title">Construction</h3>
                <p class="pricing-description">Extension et gros œuvre</p>
                <div class="pricing-price">
                    <span class="from">À partir de</span>
                    <span class="amount">1500€</span>
                    <span class="unit">/ m²</span>
                </div>
                <ul class="pricing-features">
                    <li>
                        <svg fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/></svg>
                        Extension maison
                    </li>
                    <li>
                        <svg fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/></svg>
                        Surélévation
                    </li>
                    <li>
                        <svg fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/></svg>
                        Ouverture murs porteurs
                    </li>
                    <li>
                        <svg fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/></svg>
                        Étude structure incluse
                    </li>
                </ul>
                <a href="#contact" class="pricing-btn">Demander un devis</a>
            </div>
        </div>
    </section>

    <!-- About Section -->
    <section class="about-section" id="about">
        <div class="about-grid">
            <div class="about-image">
                <img src="{{ asset('images/demo/artisan-batiment/gallery/1.jpg') }}" alt="Notre équipe">
                <div class="experience-badge">
                    <div class="number">25</div>
                    <div class="text">ans d'expérience</div>
                </div>
            </div>

            <div class="about-content">
                <h2>L'artisanat au service de <span>vos projets</span></h2>
                <p>BatiPro Services, c'est avant tout une histoire de passion pour le métier. Depuis 25 ans, notre équipe d'artisans qualifiés met son savoir-faire au service de vos projets de construction et de rénovation en Île-de-France.</p>

                <div class="about-features">
                    <div class="about-feature">
                        <div class="about-feature-icon">
                            <svg fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z"/></svg>
                        </div>
                        <div>
                            <h4>Garantie décennale</h4>
                            <p>Tous nos travaux sont assurés</p>
                        </div>
                    </div>
                    <div class="about-feature">
                        <div class="about-feature-icon">
                            <svg fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                        </div>
                        <div>
                            <h4>Devis sous 48h</h4>
                            <p>Réponse rapide et détaillée</p>
                        </div>
                    </div>
                    <div class="about-feature">
                        <div class="about-feature-icon">
                            <svg fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0zm6 3a2 2 0 11-4 0 2 2 0 014 0zM7 10a2 2 0 11-4 0 2 2 0 014 0z"/></svg>
                        </div>
                        <div>
                            <h4>Équipe qualifiée</h4>
                            <p>Artisans certifiés et formés</p>
                        </div>
                    </div>
                    <div class="about-feature">
                        <div class="about-feature-icon">
                            <svg fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/></svg>
                        </div>
                        <div>
                            <h4>Travail soigné</h4>
                            <p>Finitions impeccables</p>
                        </div>
                    </div>
                </div>

                <a href="#contact" class="btn-primary">
                    Discuter de votre projet
                    <svg width="20" height="20" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 8l4 4m0 0l-4 4m4-4H3"/></svg>
                </a>
            </div>
        </div>
    </section>

    <!-- Stats Section -->
    <section class="stats-section">
        <div class="stats-grid">
            <div class="stat-item">
                <div class="stat-value" data-count="500">0</div>
                <div class="stat-label">Chantiers réalisés</div>
            </div>
            <div class="stat-item">
                <div class="stat-value" data-count="25">0</div>
                <div class="stat-label">Années d'expérience</div>
            </div>
            <div class="stat-item">
                <div class="stat-value" data-count="48">0</div>
                <div class="stat-label">Heures pour un devis</div>
            </div>
            <div class="stat-item">
                <div class="stat-value" data-count="100">0</div>
                <div class="stat-label">% Clients satisfaits</div>
            </div>
        </div>
    </section>

    <!-- Gallery Section -->
    <section class="gallery-section" id="realisations">
        <div class="section-header">
            <span class="section-label">
                <svg width="16" height="16" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z"/></svg>
                Nos réalisations
            </span>
            <h2 class="section-title">Des projets qui <span>témoignent</span> de notre savoir-faire</h2>
            <p class="section-subtitle">Découvrez quelques-unes de nos réalisations récentes en Île-de-France.</p>
        </div>

        <div class="gallery-grid">
            <div class="gallery-item">
                <img src="{{ asset('images/demo/artisan-batiment/gallery/1.jpg') }}" alt="Rénovation complète">
                <div class="gallery-overlay">
                    <span class="gallery-caption">Rénovation complète appartement Paris</span>
                </div>
            </div>
            <div class="gallery-item">
                <img src="{{ asset('images/demo/artisan-batiment/gallery/2.jpg') }}" alt="Salle de bain">
                <div class="gallery-overlay">
                    <span class="gallery-caption">Création salle de bain moderne</span>
                </div>
            </div>
            <div class="gallery-item">
                <img src="{{ asset('images/demo/artisan-batiment/gallery/3.jpg') }}" alt="Cuisine">
                <div class="gallery-overlay">
                    <span class="gallery-caption">Rénovation cuisine équipée</span>
                </div>
            </div>
            <div class="gallery-item">
                <img src="{{ asset('images/demo/artisan-batiment/gallery/4.jpg') }}" alt="Carrelage">
                <div class="gallery-overlay">
                    <span class="gallery-caption">Pose carrelage grand format</span>
                </div>
            </div>
            <div class="gallery-item">
                <img src="{{ asset('images/demo/artisan-batiment/gallery/5.jpg') }}" alt="Extension">
                <div class="gallery-overlay">
                    <span class="gallery-caption">Extension maison individuelle</span>
                </div>
            </div>
        </div>
    </section>

    <!-- Testimonials Section -->
    <section class="testimonials-section" id="temoignages">
        <div class="section-header">
            <span class="section-label">
                <svg width="16" height="16" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 12h.01M12 12h.01M16 12h.01M21 12c0 4.418-4.03 8-9 8a9.863 9.863 0 01-4.255-.949L3 20l1.395-3.72C3.512 15.042 3 13.574 3 12c0-4.418 4.03-8 9-8s9 3.582 9 8z"/></svg>
                Témoignages
            </span>
            <h2 class="section-title">La satisfaction de nos <span>clients</span></h2>
            <p class="section-subtitle">Ce sont eux qui en parlent le mieux.</p>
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
                <p class="testimonial-text">"Rénovation complète de notre appartement réalisée dans les délais avec un travail impeccable. L'équipe est professionnelle et à l'écoute. Je recommande vivement !"</p>
                <div class="testimonial-author">
                    <img src="{{ asset('images/demo/artisan-batiment/testimonials/1.jpg') }}" alt="Christine Lambert" class="testimonial-avatar">
                    <div class="testimonial-info">
                        <h4>Christine Lambert</h4>
                        <span>Rénovation appartement - Paris 15e</span>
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
                <p class="testimonial-text">"Création d'une salle de bain complète. Le résultat dépasse nos attentes. Travail soigné, chantier propre, et équipe très sympathique. Merci BatiPro !"</p>
                <div class="testimonial-author">
                    <img src="{{ asset('images/demo/artisan-batiment/testimonials/2.jpg') }}" alt="Jean-Marc Dubois" class="testimonial-avatar">
                    <div class="testimonial-info">
                        <h4>Jean-Marc et Sylvie Dubois</h4>
                        <span>Salle de bain - Versailles</span>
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
                <p class="testimonial-text">"Excellent travail pour la mise aux normes électriques de ma maison. Devis respecté, explications claires, je suis très satisfaite du résultat."</p>
                <div class="testimonial-author">
                    <img src="{{ asset('images/demo/artisan-batiment/testimonials/3.jpg') }}" alt="Martine Girard" class="testimonial-avatar">
                    <div class="testimonial-info">
                        <h4>Martine Girard</h4>
                        <span>Électricité - Boulogne</span>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- CTA Section -->
    <section class="cta-section">
        <div class="cta-content">
            <h2>Un projet de <span>travaux</span> ?</h2>
            <p>Contactez-nous pour un devis gratuit et personnalisé. Notre équipe vous répond sous 48 heures.</p>
            <div class="cta-buttons">
                <a href="#contact" class="btn-white">
                    Demander un devis gratuit
                    <svg width="20" height="20" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 8l4 4m0 0l-4 4m4-4H3"/></svg>
                </a>
                <a href="tel:+33600000000" class="btn-outline-light">
                    <svg width="20" height="20" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 5a2 2 0 012-2h3.28a1 1 0 01.948.684l1.498 4.493a1 1 0 01-.502 1.21l-2.257 1.13a11.042 11.042 0 005.516 5.516l1.13-2.257a1 1 0 011.21-.502l4.493 1.498a1 1 0 01.684.949V19a2 2 0 01-2 2h-1C9.716 21 3 14.284 3 6V5z"/></svg>
                    Appeler maintenant
                </a>
            </div>
        </div>
    </section>

    <!-- Contact Section -->
    <section class="contact-section" id="contact">
        <div class="contact-grid">
            <div class="contact-info">
                <h2>Parlons de votre <span>projet</span></h2>
                <p>Notre équipe est à votre disposition pour étudier votre projet et vous proposer une solution adaptée à vos besoins et votre budget.</p>

                <div class="contact-details">
                    <div class="contact-item">
                        <div class="contact-item-icon">
                            <svg fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 5a2 2 0 012-2h3.28a1 1 0 01.948.684l1.498 4.493a1 1 0 01-.502 1.21l-2.257 1.13a11.042 11.042 0 005.516 5.516l1.13-2.257a1 1 0 011.21-.502l4.493 1.498a1 1 0 01.684.949V19a2 2 0 01-2 2h-1C9.716 21 3 14.284 3 6V5z"/></svg>
                        </div>
                        <div class="contact-item-text">
                            <h4>Téléphone</h4>
                            <p>06 XX XX XX XX</p>
                        </div>
                    </div>
                    <div class="contact-item">
                        <div class="contact-item-icon">
                            <svg fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"/></svg>
                        </div>
                        <div class="contact-item-text">
                            <h4>Email</h4>
                            <p>contact@batiproservices.fr</p>
                        </div>
                    </div>
                    <div class="contact-item">
                        <div class="contact-item-icon">
                            <svg fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z"/><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z"/></svg>
                        </div>
                        <div class="contact-item-text">
                            <h4>Zone d'intervention</h4>
                            <p>Île-de-France</p>
                        </div>
                    </div>
                    <div class="contact-item">
                        <div class="contact-item-icon">
                            <svg fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                        </div>
                        <div class="contact-item-text">
                            <h4>Horaires</h4>
                            <p>Lun - Ven: 8h - 18h / Sam: 9h - 13h</p>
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
                    <label>Type de travaux</label>
                    <select required>
                        <option value="">Sélectionnez un type</option>
                        <option value="maconnerie">Maçonnerie</option>
                        <option value="renovation">Rénovation complète</option>
                        <option value="plomberie">Plomberie / Salle de bain</option>
                        <option value="electricite">Électricité</option>
                        <option value="carrelage">Carrelage / Sols</option>
                        <option value="peinture">Peinture / Finitions</option>
                        <option value="autre">Autre</option>
                    </select>
                </div>
                <div class="form-group">
                    <label>Décrivez votre projet</label>
                    <textarea placeholder="Décrivez-nous votre projet en quelques lignes..."></textarea>
                </div>
                <button type="submit" class="form-submit">Envoyer ma demande de devis</button>
            </form>
        </div>
    </section>

    <!-- Footer -->
    <footer>
        <div class="footer-grid">
            <div class="footer-brand">
                <a href="#" class="logo">
                    <div class="logo-icon">B</div>
                    <span class="logo-text">Bati<span>Pro</span></span>
                </a>
                <p>Artisan du bâtiment qualifié depuis 25 ans. Tous travaux de construction et rénovation en Île-de-France. Garantie décennale.</p>
                <div class="footer-social">
                    <a href="#">
                        <svg viewBox="0 0 24 24"><path d="M24 12.073c0-6.627-5.373-12-12-12s-12 5.373-12 12c0 5.99 4.388 10.954 10.125 11.854v-8.385H7.078v-3.47h3.047V9.43c0-3.007 1.792-4.669 4.533-4.669 1.312 0 2.686.235 2.686.235v2.953H15.83c-1.491 0-1.956.925-1.956 1.874v2.25h3.328l-.532 3.47h-2.796v8.385C19.612 23.027 24 18.062 24 12.073z"/></svg>
                    </a>
                    <a href="#">
                        <svg viewBox="0 0 24 24"><path d="M12 2.163c3.204 0 3.584.012 4.85.07 3.252.148 4.771 1.691 4.919 4.919.058 1.265.069 1.645.069 4.849 0 3.205-.012 3.584-.069 4.849-.149 3.225-1.664 4.771-4.919 4.919-1.266.058-1.644.07-4.85.07-3.204 0-3.584-.012-4.849-.07-3.26-.149-4.771-1.699-4.919-4.92-.058-1.265-.07-1.644-.07-4.849 0-3.204.013-3.583.07-4.849.149-3.227 1.664-4.771 4.919-4.919 1.266-.057 1.645-.069 4.849-.069zm0-2.163c-3.259 0-3.667.014-4.947.072-4.358.2-6.78 2.618-6.98 6.98-.059 1.281-.073 1.689-.073 4.948 0 3.259.014 3.668.072 4.948.2 4.358 2.618 6.78 6.98 6.98 1.281.058 1.689.072 4.948.072 3.259 0 3.668-.014 4.948-.072 4.354-.2 6.782-2.618 6.979-6.98.059-1.28.073-1.689.073-4.948 0-3.259-.014-3.667-.072-4.947-.196-4.354-2.617-6.78-6.979-6.98-1.281-.059-1.69-.073-4.949-.073zm0 5.838c-3.403 0-6.162 2.759-6.162 6.162s2.759 6.163 6.162 6.163 6.162-2.759 6.162-6.163c0-3.403-2.759-6.162-6.162-6.162zm0 10.162c-2.209 0-4-1.79-4-4 0-2.209 1.791-4 4-4s4 1.791 4 4c0 2.21-1.791 4-4 4zm6.406-11.845c-.796 0-1.441.645-1.441 1.44s.645 1.44 1.441 1.44c.795 0 1.439-.645 1.439-1.44s-.644-1.44-1.439-1.44z"/></svg>
                    </a>
                    <a href="#">
                        <svg viewBox="0 0 24 24"><path d="M19 0h-14c-2.761 0-5 2.239-5 5v14c0 2.761 2.239 5 5 5h14c2.762 0 5-2.239 5-5v-14c0-2.761-2.238-5-5-5zm-11 19h-3v-11h3v11zm-1.5-12.268c-.966 0-1.75-.79-1.75-1.764s.784-1.764 1.75-1.764 1.75.79 1.75 1.764-.783 1.764-1.75 1.764zm13.5 12.268h-3v-5.604c0-3.368-4-3.113-4 0v5.604h-3v-11h3v1.765c1.396-2.586 7-2.777 7 2.476v6.759z"/></svg>
                    </a>
                </div>
            </div>
            <div class="footer-column">
                <h4>Services</h4>
                <ul>
                    <li><a href="#">Maçonnerie</a></li>
                    <li><a href="#">Rénovation</a></li>
                    <li><a href="#">Plomberie</a></li>
                    <li><a href="#">Électricité</a></li>
                    <li><a href="#">Carrelage</a></li>
                </ul>
            </div>
            <div class="footer-column">
                <h4>Zones</h4>
                <ul>
                    <li><a href="#">Paris</a></li>
                    <li><a href="#">Hauts-de-Seine</a></li>
                    <li><a href="#">Val-de-Marne</a></li>
                    <li><a href="#">Seine-Saint-Denis</a></li>
                    <li><a href="#">Yvelines</a></li>
                </ul>
            </div>
            <div class="footer-column">
                <h4>Informations</h4>
                <ul>
                    <li><a href="#">À propos</a></li>
                    <li><a href="#">Nos réalisations</a></li>
                    <li><a href="#">Contact</a></li>
                    <li><a href="#">Mentions légales</a></li>
                </ul>
            </div>
        </div>
        <div class="footer-bottom">
            <p>&copy; 2024 BatiPro Services. Tous droits réservés.</p>
            <p>Site créé par <a href="{{ route('home') }}">Soufiane Simmou</a></p>
        </div>
    </footer>

    <!-- Back to Portfolio -->
    <a href="{{ route('projets') }}" class="portfolio-badge">
        <svg width="16" height="16" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"/></svg>
        Retour Portfolio
    </a>

    <script>
        // Register ScrollTrigger
        gsap.registerPlugin(ScrollTrigger);

        // Navbar scroll effect
        window.addEventListener('scroll', () => {
            const navbar = document.querySelector('.navbar');
            if (window.scrollY > 100) {
                navbar.classList.add('scrolled');
            } else {
                navbar.classList.remove('scrolled');
            }
        });

        // Hero animations
        gsap.fromTo('.hero-badge',
            { opacity: 0, y: 30, visibility: 'visible' },
            { opacity: 1, y: 0, duration: 0.8, delay: 0.2 });
        gsap.fromTo('.hero h1',
            { opacity: 0, y: 50, visibility: 'visible' },
            { opacity: 1, y: 0, duration: 1, delay: 0.4 });
        gsap.fromTo('.hero p',
            { opacity: 0, y: 30, visibility: 'visible' },
            { opacity: 1, y: 0, duration: 0.8, delay: 0.6 });
        gsap.fromTo('.hero-buttons',
            { opacity: 0, y: 30, visibility: 'visible' },
            { opacity: 1, y: 0, duration: 0.8, delay: 0.8 });
        gsap.fromTo('.hero-trust',
            { opacity: 0, y: 30, visibility: 'visible' },
            { opacity: 1, y: 0, duration: 0.8, delay: 1 });
        gsap.fromTo('.hero-stat',
            { opacity: 0, x: 50, visibility: 'visible' },
            { opacity: 1, x: 0, stagger: 0.2, duration: 0.8, delay: 1.2 });

        // Service cards animation
        gsap.fromTo('.service-card',
            { opacity: 0, y: 60, visibility: 'visible' },
            {
                scrollTrigger: { trigger: '.services-grid', start: 'top 80%' },
                opacity: 1,
                y: 0,
                stagger: 0.15,
                duration: 0.8,
                ease: 'back.out(1.5)'
            }
        );

        // About section animation
        gsap.fromTo('.about-image',
            { opacity: 0, x: -80, visibility: 'visible' },
            {
                scrollTrigger: { trigger: '.about-section', start: 'top 70%' },
                opacity: 1,
                x: 0,
                duration: 1,
                ease: 'power3.out'
            }
        );

        gsap.fromTo('.about-content',
            { opacity: 0, x: 80, visibility: 'visible' },
            {
                scrollTrigger: { trigger: '.about-section', start: 'top 70%' },
                opacity: 1,
                x: 0,
                duration: 1,
                ease: 'power3.out'
            }
        );

        // Stats counter animation
        const statValues = document.querySelectorAll('.stat-value');
        statValues.forEach(stat => {
            const target = parseInt(stat.getAttribute('data-count'));
            gsap.to(stat, {
                scrollTrigger: { trigger: '.stats-section', start: 'top 80%' },
                innerText: target,
                duration: 2,
                snap: { innerText: 1 },
                ease: 'power2.out'
            });
        });

        // Gallery animation
        gsap.fromTo('.gallery-item',
            { opacity: 0, scale: 0.9, visibility: 'visible' },
            {
                scrollTrigger: { trigger: '.gallery-grid', start: 'top 80%' },
                opacity: 1,
                scale: 1,
                stagger: { each: 0.1, from: 'random' },
                duration: 0.6,
                ease: 'power2.out'
            }
        );

        // Testimonials animation
        gsap.fromTo('.testimonial-card',
            { opacity: 0, y: 50, visibility: 'visible' },
            {
                scrollTrigger: { trigger: '.testimonials-grid', start: 'top 80%' },
                opacity: 1,
                y: 0,
                stagger: 0.2,
                duration: 0.8,
                ease: 'power2.out'
            }
        );

        // Form submit handler
        function handleSubmit(e) {
            e.preventDefault();
            const btn = e.target.querySelector('.form-submit');
            const originalText = btn.textContent;
            btn.textContent = 'Envoi en cours...';
            btn.disabled = true;

            setTimeout(() => {
                btn.textContent = 'Demande envoyée !';
                btn.style.background = 'linear-gradient(135deg, #22c55e 0%, #16a34a 100%)';

                setTimeout(() => {
                    btn.textContent = originalText;
                    btn.style.background = '';
                    btn.disabled = false;
                    e.target.reset();
                }, 2000);
            }, 1500);
        }

        // Smooth scroll for anchor links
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
