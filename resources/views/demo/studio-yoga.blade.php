<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Zen Flow Studio - Yoga & Bien-être | Paris</title>
    <meta name="description" content="Zen Flow Studio - Votre havre de paix au cœur de Paris. Cours de yoga, méditation et bien-être. Rejoignez notre communauté bienveillante.">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Tenor+Sans&family=Work+Sans:wght@300;400;500;600&display=swap" rel="stylesheet">
    <script src="https://cdnjs.cloudflare.com/ajax/libs/gsap/3.12.2/gsap.min.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/gsap/3.12.2/ScrollTrigger.min.js"></script>
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        :root {
            --sage: #8fbc8f;
            --sage-light: #a8d8a8;
            --sage-dark: #6b8e6b;
            --terracotta: #cc7a5c;
            --terracotta-light: #e8a88c;
            --cream: #faf8f5;
            --cream-dark: #f0ebe3;
            --brown: #5c4a3d;
            --brown-light: #8b7355;
            --text: #3d3d3d;
            --text-light: #6b6b6b;
        }

        html {
            scroll-behavior: smooth;
        }

        body {
            font-family: 'Work Sans', sans-serif;
            background: var(--cream);
            color: var(--text);
            overflow-x: hidden;
            line-height: 1.7;
        }

        /* Organic Shapes Background */
        .organic-bg {
            position: fixed;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            pointer-events: none;
            z-index: 0;
            overflow: hidden;
        }

        .organic-shape {
            position: absolute;
            border-radius: 50%;
            opacity: 0.3;
        }

        .organic-shape-1 {
            width: 600px;
            height: 600px;
            background: linear-gradient(135deg, var(--sage-light), transparent);
            top: -200px;
            right: -100px;
            border-radius: 60% 40% 70% 30% / 50% 60% 40% 50%;
        }

        .organic-shape-2 {
            width: 400px;
            height: 400px;
            background: linear-gradient(135deg, var(--terracotta-light), transparent);
            bottom: 10%;
            left: -100px;
            border-radius: 40% 60% 30% 70% / 60% 40% 60% 40%;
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
            background: rgba(250, 248, 245, 0.95);
            backdrop-filter: blur(20px);
            box-shadow: 0 2px 30px rgba(0, 0, 0, 0.05);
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
            display: flex;
            align-items: center;
            gap: 0.75rem;
            text-decoration: none;
        }

        .logo-icon {
            width: 45px;
            height: 45px;
            background: var(--sage);
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
        }

        .logo-icon svg {
            width: 24px;
            height: 24px;
            fill: var(--cream);
        }

        .logo-text {
            font-family: 'Tenor Sans', serif;
            font-size: 1.5rem;
            color: var(--brown);
        }

        .nav-links {
            display: flex;
            gap: 2.5rem;
            list-style: none;
        }

        .nav-links a {
            color: var(--text-light);
            text-decoration: none;
            font-size: 0.9rem;
            font-weight: 400;
            transition: color 0.3s ease;
            position: relative;
        }

        .nav-links a::after {
            content: '';
            position: absolute;
            bottom: -5px;
            left: 0;
            width: 0;
            height: 2px;
            background: var(--terracotta);
            border-radius: 2px;
            transition: width 0.3s ease;
        }

        .nav-links a:hover {
            color: var(--terracotta);
        }

        .nav-links a:hover::after {
            width: 100%;
        }

        .nav-cta {
            padding: 0.75rem 2rem;
            background: var(--terracotta);
            border: none;
            border-radius: 50px;
            color: var(--cream);
            font-family: 'Work Sans', sans-serif;
            font-size: 0.9rem;
            font-weight: 500;
            cursor: pointer;
            transition: all 0.3s ease;
            text-decoration: none;
        }

        .nav-cta:hover {
            background: var(--brown);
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
            background: var(--brown);
            border-radius: 2px;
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
            padding-right: 2rem;
        }

        .hero-tag {
            display: inline-flex;
            align-items: center;
            gap: 0.5rem;
            padding: 0.5rem 1.25rem;
            background: rgba(143, 188, 143, 0.15);
            border-radius: 50px;
            font-size: 0.85rem;
            color: var(--sage-dark);
            margin-bottom: 2rem;
        }

        .hero-tag-dot {
            width: 6px;
            height: 6px;
            background: var(--sage);
            border-radius: 50%;
        }

        .hero-title {
            font-family: 'Tenor Sans', serif;
            font-size: clamp(2.5rem, 5vw, 4rem);
            font-weight: 400;
            line-height: 1.2;
            margin-bottom: 1.5rem;
            color: var(--brown);
        }

        .hero-title span {
            color: var(--terracotta);
        }

        .hero-subtitle {
            font-size: 1.15rem;
            color: var(--text-light);
            margin-bottom: 2.5rem;
            max-width: 500px;
            font-weight: 300;
        }

        .hero-buttons {
            display: flex;
            gap: 1rem;
            flex-wrap: wrap;
            margin-bottom: 3rem;
        }

        .btn-primary {
            padding: 1rem 2.5rem;
            background: var(--terracotta);
            border: none;
            border-radius: 50px;
            color: var(--cream);
            font-family: 'Work Sans', sans-serif;
            font-size: 0.95rem;
            font-weight: 500;
            cursor: pointer;
            transition: all 0.3s ease;
            text-decoration: none;
            display: inline-flex;
            align-items: center;
            gap: 0.5rem;
        }

        .btn-primary:hover {
            background: var(--brown);
            transform: translateY(-3px);
            box-shadow: 0 15px 40px rgba(204, 122, 92, 0.25);
        }

        .btn-secondary {
            padding: 1rem 2.5rem;
            background: transparent;
            border: 2px solid var(--sage);
            border-radius: 50px;
            color: var(--sage-dark);
            font-family: 'Work Sans', sans-serif;
            font-size: 0.95rem;
            font-weight: 500;
            cursor: pointer;
            transition: all 0.3s ease;
            text-decoration: none;
        }

        .btn-secondary:hover {
            background: var(--sage);
            color: var(--cream);
        }

        .hero-features {
            display: flex;
            gap: 2.5rem;
        }

        .hero-feature {
            display: flex;
            align-items: center;
            gap: 0.75rem;
        }

        .hero-feature-icon {
            width: 40px;
            height: 40px;
            background: rgba(143, 188, 143, 0.15);
            border-radius: 10px;
            display: flex;
            align-items: center;
            justify-content: center;
        }

        .hero-feature-icon svg {
            width: 20px;
            height: 20px;
            stroke: var(--sage-dark);
            fill: none;
        }

        .hero-feature-text {
            font-size: 0.9rem;
            color: var(--text-light);
        }

        /* Hero Image */
        .hero-visual {
            position: relative;
        }

        .hero-image-wrapper {
            position: relative;
            border-radius: 30% 70% 70% 30% / 30% 30% 70% 70%;
            overflow: hidden;
            aspect-ratio: 4/5;
        }

        .hero-image {
            width: 100%;
            height: 100%;
            object-fit: cover;
        }

        .hero-floating-badge {
            position: absolute;
            background: var(--cream);
            border-radius: 20px;
            padding: 1.25rem 1.5rem;
            box-shadow: 0 15px 40px rgba(0, 0, 0, 0.1);
            z-index: 10;
        }

        .hero-floating-badge.badge-1 {
            top: 10%;
            left: -15%;
            animation: floatBadge 5s ease-in-out infinite;
        }

        .hero-floating-badge.badge-2 {
            bottom: 15%;
            right: -10%;
            animation: floatBadge 5s ease-in-out infinite;
            animation-delay: -2.5s;
        }

        @keyframes floatBadge {
            0%, 100% { transform: translateY(0); }
            50% { transform: translateY(-10px); }
        }

        .badge-icon {
            width: 45px;
            height: 45px;
            background: linear-gradient(135deg, var(--sage), var(--sage-light));
            border-radius: 12px;
            display: flex;
            align-items: center;
            justify-content: center;
            margin-bottom: 0.75rem;
        }

        .badge-icon svg {
            width: 24px;
            height: 24px;
            stroke: var(--cream);
            fill: none;
        }

        .badge-value {
            font-family: 'Tenor Sans', serif;
            font-size: 1.5rem;
            color: var(--brown);
            margin-bottom: 0.25rem;
        }

        .badge-label {
            font-size: 0.8rem;
            color: var(--text-light);
        }

        /* Section Common */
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

        .section-tag {
            display: inline-block;
            padding: 0.5rem 1.25rem;
            background: rgba(143, 188, 143, 0.15);
            border-radius: 50px;
            font-size: 0.85rem;
            color: var(--sage-dark);
            margin-bottom: 1.5rem;
        }

        .section-title {
            font-family: 'Tenor Sans', serif;
            font-size: clamp(2rem, 4vw, 3rem);
            font-weight: 400;
            color: var(--brown);
            margin-bottom: 1rem;
        }

        .section-subtitle {
            font-size: 1.1rem;
            color: var(--text-light);
            max-width: 600px;
            margin: 0 auto;
            font-weight: 300;
        }

        /* Classes Section */
        .classes-section {
            background: var(--cream);
        }

        .classes-grid {
            display: grid;
            grid-template-columns: repeat(3, 1fr);
            gap: 2rem;
        }

        .class-card {
            background: var(--cream-dark);
            border-radius: 24px;
            overflow: hidden;
            transition: all 0.4s ease;
            cursor: pointer;
        }

        .class-card:hover {
            transform: translateY(-10px);
            box-shadow: 0 30px 60px rgba(0, 0, 0, 0.1);
        }

        .class-image {
            width: 100%;
            aspect-ratio: 4/3;
            object-fit: cover;
        }

        .class-content {
            padding: 2rem;
        }

        .class-category {
            display: inline-block;
            padding: 0.35rem 1rem;
            background: rgba(143, 188, 143, 0.2);
            border-radius: 50px;
            font-size: 0.75rem;
            color: var(--sage-dark);
            text-transform: uppercase;
            letter-spacing: 1px;
            margin-bottom: 1rem;
        }

        .class-title {
            font-family: 'Tenor Sans', serif;
            font-size: 1.5rem;
            color: var(--brown);
            margin-bottom: 0.75rem;
        }

        .class-description {
            font-size: 0.95rem;
            color: var(--text-light);
            margin-bottom: 1.5rem;
            line-height: 1.7;
        }

        .class-meta {
            display: flex;
            justify-content: space-between;
            align-items: center;
            padding-top: 1rem;
            border-top: 1px solid rgba(92, 74, 61, 0.1);
        }

        .class-info {
            display: flex;
            gap: 1.5rem;
        }

        .class-info-item {
            display: flex;
            align-items: center;
            gap: 0.5rem;
            font-size: 0.85rem;
            color: var(--text-light);
        }

        .class-info-item svg {
            width: 16px;
            height: 16px;
            stroke: var(--sage);
            fill: none;
        }

        .class-price {
            font-family: 'Tenor Sans', serif;
            font-size: 1.25rem;
            color: var(--terracotta);
        }

        /* Benefits Section */
        .benefits-section {
            background: var(--sage);
            position: relative;
            overflow: hidden;
        }

        .benefits-section::before {
            content: '';
            position: absolute;
            top: -50%;
            right: -20%;
            width: 600px;
            height: 600px;
            background: rgba(255, 255, 255, 0.1);
            border-radius: 50%;
        }

        .benefits-grid {
            display: grid;
            grid-template-columns: repeat(4, 1fr);
            gap: 2rem;
            position: relative;
            z-index: 1;
        }

        .benefit-card {
            text-align: center;
            padding: 2.5rem 1.5rem;
        }

        .benefit-icon {
            width: 80px;
            height: 80px;
            background: rgba(255, 255, 255, 0.2);
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            margin: 0 auto 1.5rem;
            transition: all 0.3s ease;
        }

        .benefit-card:hover .benefit-icon {
            background: var(--cream);
            transform: scale(1.1);
        }

        .benefit-icon svg {
            width: 36px;
            height: 36px;
            stroke: var(--cream);
            fill: none;
            transition: stroke 0.3s ease;
        }

        .benefit-card:hover .benefit-icon svg {
            stroke: var(--sage);
        }

        .benefit-title {
            font-family: 'Tenor Sans', serif;
            font-size: 1.25rem;
            color: var(--cream);
            margin-bottom: 0.75rem;
        }

        .benefit-text {
            font-size: 0.95rem;
            color: rgba(255, 255, 255, 0.8);
            font-weight: 300;
        }

        /* Schedule Section */
        .schedule-section {
            background: var(--cream-dark);
        }

        .schedule-wrapper {
            background: var(--cream);
            border-radius: 24px;
            padding: 3rem;
            box-shadow: 0 10px 40px rgba(0, 0, 0, 0.05);
        }

        .schedule-days {
            display: flex;
            justify-content: center;
            gap: 1rem;
            margin-bottom: 3rem;
            flex-wrap: wrap;
        }

        .schedule-day {
            padding: 0.75rem 2rem;
            background: transparent;
            border: 2px solid var(--sage);
            border-radius: 50px;
            font-family: 'Work Sans', sans-serif;
            font-size: 0.9rem;
            color: var(--sage-dark);
            cursor: pointer;
            transition: all 0.3s ease;
        }

        .schedule-day:hover,
        .schedule-day.active {
            background: var(--sage);
            color: var(--cream);
        }

        .schedule-grid {
            display: grid;
            grid-template-columns: repeat(3, 1fr);
            gap: 1.5rem;
        }

        .schedule-item {
            background: var(--cream-dark);
            border-radius: 16px;
            padding: 1.5rem;
            transition: all 0.3s ease;
        }

        .schedule-item:hover {
            transform: translateY(-5px);
            box-shadow: 0 10px 30px rgba(0, 0, 0, 0.1);
        }

        .schedule-time {
            font-size: 0.85rem;
            color: var(--terracotta);
            font-weight: 500;
            margin-bottom: 0.5rem;
        }

        .schedule-name {
            font-family: 'Tenor Sans', serif;
            font-size: 1.1rem;
            color: var(--brown);
            margin-bottom: 0.5rem;
        }

        .schedule-teacher {
            font-size: 0.85rem;
            color: var(--text-light);
        }

        .schedule-spots {
            display: inline-block;
            padding: 0.25rem 0.75rem;
            background: rgba(143, 188, 143, 0.2);
            border-radius: 50px;
            font-size: 0.75rem;
            color: var(--sage-dark);
            margin-top: 0.75rem;
        }

        /* Pricing Section */
        .pricing-section {
            background: var(--sage-light);
        }

        .pricing-grid {
            display: grid;
            grid-template-columns: repeat(3, 1fr);
            gap: 2rem;
            max-width: 1000px;
            margin: 0 auto;
        }

        .pricing-card {
            background: white;
            border-radius: 24px;
            padding: 2.5rem;
            text-align: center;
            position: relative;
            transition: all 0.4s ease;
            border: 2px solid transparent;
        }

        .pricing-card:hover {
            transform: translateY(-10px);
            box-shadow: 0 30px 60px rgba(0, 0, 0, 0.1);
        }

        .pricing-card.featured {
            border-color: var(--terracotta);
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
            background: var(--terracotta);
            color: white;
            padding: 8px 20px;
            border-radius: 50px;
            font-size: 0.75rem;
            font-weight: 600;
            text-transform: uppercase;
            letter-spacing: 1px;
        }

        .pricing-title {
            font-family: 'Tenor Sans', serif;
            font-size: 1.4rem;
            color: var(--brown);
            margin-bottom: 0.5rem;
        }

        .pricing-description {
            font-size: 0.9rem;
            color: var(--sage-dark);
            margin-bottom: 1.5rem;
        }

        .pricing-price {
            margin-bottom: 1.5rem;
        }

        .pricing-price .amount {
            font-family: 'Tenor Sans', serif;
            font-size: 2.5rem;
            color: var(--terracotta);
        }

        .pricing-price .period {
            font-size: 0.9rem;
            color: var(--sage-dark);
        }

        .pricing-features {
            list-style: none;
            text-align: left;
            margin-bottom: 2rem;
        }

        .pricing-features li {
            display: flex;
            align-items: center;
            gap: 0.75rem;
            padding: 0.75rem 0;
            border-bottom: 1px solid var(--cream);
            font-size: 0.9rem;
            color: var(--brown);
        }

        .pricing-features li:last-child {
            border-bottom: none;
        }

        .pricing-features svg {
            width: 18px;
            height: 18px;
            stroke: var(--sage);
            flex-shrink: 0;
        }

        .pricing-btn {
            display: block;
            width: 100%;
            padding: 1rem;
            background: var(--sage);
            color: white;
            border: none;
            border-radius: 12px;
            font-size: 1rem;
            font-weight: 500;
            cursor: pointer;
            transition: all 0.3s ease;
            text-decoration: none;
        }

        .pricing-btn:hover {
            background: var(--sage-dark);
            transform: translateY(-2px);
        }

        .pricing-card:not(.featured) .pricing-btn {
            background: transparent;
            color: var(--sage);
            border: 2px solid var(--sage);
        }

        .pricing-card:not(.featured) .pricing-btn:hover {
            background: var(--sage);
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
        }

        /* Teachers Section */
        .teachers-section {
            background: var(--cream);
        }

        .teachers-grid {
            display: grid;
            grid-template-columns: repeat(3, 1fr);
            gap: 2rem;
        }

        .teacher-card {
            text-align: center;
            background: var(--cream-dark);
            border-radius: 24px;
            padding: 2.5rem 2rem;
            transition: all 0.4s ease;
        }

        .teacher-card:hover {
            transform: translateY(-10px);
            box-shadow: 0 30px 60px rgba(0, 0, 0, 0.1);
        }

        .teacher-image {
            width: 150px;
            height: 150px;
            border-radius: 50%;
            object-fit: cover;
            margin: 0 auto 1.5rem;
            border: 4px solid var(--sage-light);
        }

        .teacher-name {
            font-family: 'Tenor Sans', serif;
            font-size: 1.4rem;
            color: var(--brown);
            margin-bottom: 0.5rem;
        }

        .teacher-specialty {
            font-size: 0.9rem;
            color: var(--terracotta);
            margin-bottom: 1rem;
        }

        .teacher-bio {
            font-size: 0.95rem;
            color: var(--text-light);
            line-height: 1.7;
            margin-bottom: 1.5rem;
        }

        .teacher-social {
            display: flex;
            justify-content: center;
            gap: 0.75rem;
        }

        .teacher-social a {
            width: 40px;
            height: 40px;
            background: rgba(143, 188, 143, 0.15);
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            transition: all 0.3s ease;
        }

        .teacher-social a:hover {
            background: var(--sage);
        }

        .teacher-social svg {
            width: 18px;
            height: 18px;
            fill: var(--sage-dark);
            transition: fill 0.3s ease;
        }

        .teacher-social a:hover svg {
            fill: var(--cream);
        }

        /* Testimonials */
        .testimonials-section {
            background: var(--cream-dark);
        }

        .testimonials-grid {
            display: grid;
            grid-template-columns: repeat(3, 1fr);
            gap: 2rem;
        }

        .testimonial-card {
            background: var(--cream);
            border-radius: 24px;
            padding: 2.5rem;
            position: relative;
        }

        .testimonial-quote {
            font-size: 3rem;
            color: var(--sage-light);
            line-height: 1;
            margin-bottom: 1rem;
        }

        .testimonial-text {
            font-size: 1rem;
            color: var(--text);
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
            width: 55px;
            height: 55px;
            border-radius: 50%;
            object-fit: cover;
        }

        .testimonial-name {
            font-family: 'Tenor Sans', serif;
            font-size: 1.1rem;
            color: var(--brown);
        }

        .testimonial-role {
            font-size: 0.85rem;
            color: var(--text-light);
        }

        /* CTA Section */
        .cta-section {
            background: linear-gradient(135deg, var(--terracotta) 0%, var(--brown) 100%);
            padding: 5rem 2rem;
        }

        .cta-container {
            max-width: 800px;
            margin: 0 auto;
            text-align: center;
        }

        .cta-title {
            font-family: 'Tenor Sans', serif;
            font-size: clamp(2rem, 4vw, 3rem);
            color: var(--cream);
            margin-bottom: 1.5rem;
        }

        .cta-text {
            font-size: 1.15rem;
            color: rgba(255, 255, 255, 0.85);
            margin-bottom: 2.5rem;
            font-weight: 300;
        }

        .cta-button {
            padding: 1.25rem 3rem;
            background: var(--cream);
            border: none;
            border-radius: 50px;
            color: var(--terracotta);
            font-family: 'Work Sans', sans-serif;
            font-size: 1rem;
            font-weight: 600;
            cursor: pointer;
            transition: all 0.3s ease;
            text-decoration: none;
            display: inline-block;
        }

        .cta-button:hover {
            transform: translateY(-3px);
            box-shadow: 0 20px 50px rgba(0, 0, 0, 0.2);
        }

        /* Contact Section */
        .contact-section {
            background: var(--cream);
        }

        .contact-grid {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 4rem;
            align-items: start;
        }

        .contact-info {
            padding-right: 2rem;
        }

        .contact-title {
            font-family: 'Tenor Sans', serif;
            font-size: 2.5rem;
            color: var(--brown);
            margin-bottom: 1.5rem;
        }

        .contact-text {
            font-size: 1.05rem;
            color: var(--text-light);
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
            background: rgba(143, 188, 143, 0.15);
            border-radius: 12px;
            display: flex;
            align-items: center;
            justify-content: center;
            flex-shrink: 0;
        }

        .contact-detail-icon svg {
            width: 22px;
            height: 22px;
            stroke: var(--sage);
            fill: none;
        }

        .contact-detail-label {
            font-size: 0.8rem;
            color: var(--text-light);
            text-transform: uppercase;
            letter-spacing: 1px;
            margin-bottom: 0.25rem;
        }

        .contact-detail-value {
            font-family: 'Tenor Sans', serif;
            font-size: 1.1rem;
            color: var(--brown);
        }

        /* Contact Form */
        .contact-form {
            background: var(--cream-dark);
            border-radius: 24px;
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
            font-size: 0.9rem;
            color: var(--brown);
            font-weight: 500;
        }

        .form-input,
        .form-select,
        .form-textarea {
            padding: 1rem 1.25rem;
            background: var(--cream);
            border: 2px solid transparent;
            border-radius: 12px;
            color: var(--text);
            font-family: 'Work Sans', sans-serif;
            font-size: 1rem;
            transition: all 0.3s ease;
        }

        .form-input:focus,
        .form-select:focus,
        .form-textarea:focus {
            outline: none;
            border-color: var(--sage);
        }

        .form-textarea {
            resize: vertical;
            min-height: 120px;
        }

        .form-submit {
            grid-column: span 2;
            padding: 1.25rem 2rem;
            background: var(--terracotta);
            border: none;
            border-radius: 50px;
            color: var(--cream);
            font-family: 'Work Sans', sans-serif;
            font-size: 1rem;
            font-weight: 500;
            cursor: pointer;
            transition: all 0.3s ease;
            margin-top: 1rem;
        }

        .form-submit:hover {
            background: var(--brown);
            transform: translateY(-3px);
        }

        /* Footer */
        .footer {
            background: var(--brown);
            padding: 5rem 2rem 2rem;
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
            display: flex;
            align-items: center;
            gap: 0.75rem;
            margin-bottom: 1.5rem;
        }

        .footer-logo-icon {
            width: 45px;
            height: 45px;
            background: var(--sage);
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
        }

        .footer-logo-icon svg {
            width: 24px;
            height: 24px;
            fill: var(--cream);
        }

        .footer-logo-text {
            font-family: 'Tenor Sans', serif;
            font-size: 1.4rem;
            color: var(--cream);
        }

        .footer-description {
            color: rgba(255, 255, 255, 0.7);
            font-size: 0.95rem;
            line-height: 1.8;
        }

        .footer-title {
            font-family: 'Tenor Sans', serif;
            font-size: 1.2rem;
            color: var(--cream);
            margin-bottom: 1.5rem;
        }

        .footer-links {
            list-style: none;
            display: flex;
            flex-direction: column;
            gap: 0.75rem;
        }

        .footer-links a {
            color: rgba(255, 255, 255, 0.7);
            text-decoration: none;
            font-size: 0.95rem;
            transition: color 0.3s ease;
        }

        .footer-links a:hover {
            color: var(--sage-light);
        }

        .footer-social {
            display: flex;
            gap: 0.75rem;
            margin-top: 1.5rem;
        }

        .footer-social a {
            width: 42px;
            height: 42px;
            background: rgba(255, 255, 255, 0.1);
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            transition: all 0.3s ease;
        }

        .footer-social a:hover {
            background: var(--sage);
        }

        .footer-social svg {
            width: 18px;
            height: 18px;
            fill: var(--cream);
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
            background: var(--cream);
            border: 1px solid rgba(143, 188, 143, 0.3);
            border-radius: 50px;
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
            background: var(--sage);
            border-radius: 50%;
            animation: pulse 2s infinite;
        }

        @keyframes pulse {
            0%, 100% { opacity: 1; }
            50% { opacity: 0.5; }
        }

        .demo-badge-text {
            font-size: 0.85rem;
            color: var(--text-light);
        }

        .demo-badge-text strong {
            color: var(--brown);
        }

        /* Animation elements - hidden before GSAP loads */
        .hero-tag, .hero-title, .hero-subtitle, .hero-buttons, .hero-features,
        .hero-image-wrapper, .hero-floating-badge,
        .class-card, .benefit-card, .schedule-item, .teacher-card, .testimonial-card,
        .contact-info, .contact-form {
            visibility: hidden;
        }

        /* Responsive */
        @media (max-width: 1200px) {
            .benefits-grid {
                grid-template-columns: repeat(2, 1fr);
            }

            .schedule-grid {
                grid-template-columns: repeat(2, 1fr);
            }

            .classes-grid {
                grid-template-columns: repeat(2, 1fr);
            }
        }

        /* Tablettes */
        @media (max-width: 1024px) {
            .nav {
                padding: 1.25rem 2rem;
            }

            .nav.scrolled {
                padding: 1rem 2rem;
            }

            .nav-links {
                gap: 1.5rem;
            }

            .hero {
                padding: 7rem 2rem 3rem;
            }

            .hero-container {
                gap: 3rem;
            }

            .hero-title {
                font-size: clamp(2rem, 4vw, 3rem);
            }

            .hero-subtitle {
                font-size: 1.05rem;
            }

            .section {
                padding: 5rem 2rem;
            }

            .section-title {
                font-size: clamp(1.75rem, 3.5vw, 2.5rem);
            }

            .classes-grid {
                gap: 1.5rem;
            }

            .benefits-grid {
                gap: 1.5rem;
            }
        }

        /* Tablettes et grands mobiles */
        @media (max-width: 992px) {
            .hero-container {
                grid-template-columns: 1fr;
                text-align: center;
                gap: 2.5rem;
            }

            .hero-content {
                padding-right: 0;
            }

            .hero-subtitle {
                margin-left: auto;
                margin-right: auto;
            }

            .hero-buttons {
                justify-content: center;
            }

            .hero-features {
                justify-content: center;
            }

            .hero-visual {
                max-width: 500px;
                margin: 0 auto;
            }

            .hero-floating-badge.badge-1 {
                left: 0;
            }

            .hero-floating-badge.badge-2 {
                right: 0;
            }

            .classes-grid,
            .teachers-grid,
            .testimonials-grid {
                grid-template-columns: 1fr;
            }

            .contact-grid {
                grid-template-columns: 1fr;
            }

            .footer-grid {
                grid-template-columns: 1fr 1fr;
            }
        }

        /* Mobile */
        @media (max-width: 768px) {
            /* Navigation mobile */
            .nav {
                padding: 1rem 1.5rem;
            }

            .nav.scrolled {
                padding: 0.75rem 1.5rem;
            }

            .nav-links {
                display: none;
            }

            .mobile-menu-btn {
                display: flex;
            }

            .logo-icon {
                width: 38px;
                height: 38px;
            }

            .logo-icon svg {
                width: 20px;
                height: 20px;
            }

            .logo-text {
                font-size: 1.25rem;
            }

            .nav-cta {
                padding: 0.65rem 1.5rem;
                font-size: 0.85rem;
            }

            /* Hero mobile */
            .hero {
                padding: 6rem 1.5rem 3rem;
                min-height: auto;
            }

            .hero-container {
                gap: 2rem;
            }

            .hero-tag {
                font-size: 0.8rem;
                padding: 0.4rem 1rem;
                margin-bottom: 1.5rem;
            }

            .hero-title {
                font-size: clamp(1.75rem, 6vw, 2.5rem);
                margin-bottom: 1.25rem;
            }

            .hero-subtitle {
                font-size: 0.95rem;
                margin-bottom: 2rem;
            }

            .hero-buttons {
                flex-direction: column;
                gap: 0.75rem;
                margin-bottom: 2rem;
                width: 100%;
            }

            .btn-primary,
            .btn-secondary {
                width: 100%;
                padding: 0.9rem 2rem;
                font-size: 0.9rem;
                justify-content: center;
            }

            .hero-features {
                flex-direction: column;
                gap: 1.25rem;
                align-items: center;
            }

            .hero-feature-icon {
                width: 36px;
                height: 36px;
            }

            .hero-feature-text {
                font-size: 0.85rem;
            }

            .hero-floating-badge {
                padding: 1rem 1.25rem;
                display: none;
            }

            /* Sections mobile */
            .section {
                padding: 4rem 1.5rem;
            }

            .section-header {
                margin-bottom: 3rem;
            }

            .section-tag {
                font-size: 0.8rem;
                padding: 0.4rem 1rem;
                margin-bottom: 1.25rem;
            }

            .section-title {
                font-size: clamp(1.5rem, 5vw, 2rem);
                margin-bottom: 0.75rem;
            }

            .section-subtitle {
                font-size: 0.95rem;
            }

            /* Classes mobile */
            .classes-grid {
                gap: 1.25rem;
            }

            .class-content {
                padding: 1.5rem;
            }

            .class-title {
                font-size: 1.25rem;
            }

            .class-description {
                font-size: 0.9rem;
            }

            .class-info {
                flex-direction: column;
                gap: 0.75rem;
                align-items: flex-start;
            }

            .class-meta {
                flex-direction: column;
                align-items: flex-start;
                gap: 1rem;
            }

            /* Benefits mobile */
            .benefits-grid {
                grid-template-columns: 1fr;
                gap: 2rem;
            }

            .benefit-card {
                padding: 2rem 1.5rem;
            }

            .benefit-icon {
                width: 70px;
                height: 70px;
            }

            .benefit-title {
                font-size: 1.15rem;
            }

            .benefit-text {
                font-size: 0.9rem;
            }

            /* Schedule mobile */
            .schedule-wrapper {
                padding: 2rem 1.5rem;
                border-radius: 20px;
            }

            .schedule-days {
                gap: 0.5rem;
                margin-bottom: 2rem;
            }

            .schedule-day {
                padding: 0.6rem 1.25rem;
                font-size: 0.85rem;
            }

            .schedule-grid {
                grid-template-columns: 1fr;
                gap: 1rem;
            }

            .schedule-item {
                padding: 1.25rem;
            }

            /* Form mobile */
            .form-grid {
                grid-template-columns: 1fr;
                gap: 1rem;
            }

            .form-group.full,
            .form-submit {
                grid-column: span 1;
            }

            .form-input,
            .form-textarea {
                padding: 0.9rem 1.25rem;
                font-size: 0.9rem;
            }

            .form-btn {
                padding: 0.9rem 2rem;
                font-size: 0.9rem;
            }

            /* Footer mobile */
            .footer-grid {
                grid-template-columns: 1fr;
                gap: 2rem;
            }

            .footer-bottom {
                flex-direction: column;
                text-align: center;
                gap: 1rem;
            }

            /* Demo badge mobile */
            .demo-badge {
                bottom: 1rem;
                right: 1rem;
                left: 1rem;
                justify-content: center;
                padding: 0.75rem 1rem;
                font-size: 0.85rem;
            }
        }

        /* Petit mobile */
        @media (max-width: 480px) {
            /* Navigation petit mobile */
            .nav {
                padding: 0.75rem 1rem;
            }

            .nav.scrolled {
                padding: 0.6rem 1rem;
            }

            .logo-icon {
                width: 34px;
                height: 34px;
            }

            .logo-icon svg {
                width: 18px;
                height: 18px;
            }

            .logo-text {
                font-size: 1.1rem;
            }

            .nav-cta {
                padding: 0.6rem 1.25rem;
                font-size: 0.8rem;
            }

            .mobile-menu-btn span {
                width: 22px;
            }

            /* Hero petit mobile */
            .hero {
                padding: 5rem 1rem 2.5rem;
            }

            .hero-container {
                gap: 1.5rem;
            }

            .hero-tag {
                font-size: 0.75rem;
                padding: 0.35rem 0.9rem;
                margin-bottom: 1.25rem;
            }

            .hero-tag-dot {
                width: 5px;
                height: 5px;
            }

            .hero-title {
                font-size: clamp(1.5rem, 7vw, 2rem);
                margin-bottom: 1rem;
                line-height: 1.25;
            }

            .hero-subtitle {
                font-size: 0.9rem;
                margin-bottom: 1.75rem;
            }

            .hero-buttons {
                gap: 0.65rem;
                margin-bottom: 1.75rem;
            }

            .btn-primary,
            .btn-secondary {
                padding: 0.85rem 1.75rem;
                font-size: 0.85rem;
            }

            .hero-features {
                gap: 1rem;
            }

            .hero-feature-icon {
                width: 32px;
                height: 32px;
            }

            .hero-feature-icon svg {
                width: 16px;
                height: 16px;
            }

            .hero-feature-text {
                font-size: 0.8rem;
            }

            /* Sections petit mobile */
            .section {
                padding: 3rem 1rem;
            }

            .section-header {
                margin-bottom: 2.5rem;
            }

            .section-tag {
                font-size: 0.75rem;
                padding: 0.35rem 0.9rem;
                margin-bottom: 1rem;
            }

            .section-title {
                font-size: clamp(1.35rem, 6vw, 1.75rem);
                margin-bottom: 0.65rem;
            }

            .section-subtitle {
                font-size: 0.9rem;
            }

            /* Classes petit mobile */
            .classes-grid {
                gap: 1rem;
            }

            .class-content {
                padding: 1.25rem;
            }

            .class-category {
                font-size: 0.7rem;
                padding: 0.3rem 0.85rem;
            }

            .class-title {
                font-size: 1.15rem;
                margin-bottom: 0.65rem;
            }

            .class-description {
                font-size: 0.85rem;
                margin-bottom: 1.25rem;
            }

            .class-info-item {
                font-size: 0.8rem;
            }

            .class-price {
                font-size: 1.15rem;
            }

            /* Benefits petit mobile */
            .benefit-card {
                padding: 1.75rem 1.25rem;
            }

            .benefit-icon {
                width: 65px;
                height: 65px;
                margin-bottom: 1.25rem;
            }

            .benefit-icon svg {
                width: 32px;
                height: 32px;
            }

            .benefit-title {
                font-size: 1.05rem;
                margin-bottom: 0.65rem;
            }

            .benefit-text {
                font-size: 0.85rem;
            }

            /* Schedule petit mobile */
            .schedule-wrapper {
                padding: 1.5rem 1rem;
                border-radius: 16px;
            }

            .schedule-days {
                gap: 0.4rem;
                margin-bottom: 1.5rem;
            }

            .schedule-day {
                padding: 0.55rem 1rem;
                font-size: 0.8rem;
            }

            .schedule-item {
                padding: 1rem;
            }

            .schedule-time {
                font-size: 0.8rem;
            }

            .schedule-class {
                font-size: 1rem;
            }

            .schedule-teacher {
                font-size: 0.8rem;
            }

            /* Pricing petit mobile */
            .pricing-card {
                padding: 2rem 1.5rem;
            }

            .pricing-name {
                font-size: 1.25rem;
            }

            .pricing-price {
                font-size: 2.5rem;
            }

            .pricing-price span {
                font-size: 1rem;
            }

            .pricing-features li {
                font-size: 0.85rem;
            }

            /* Teachers petit mobile */
            .teacher-content {
                padding: 1.25rem;
            }

            .teacher-name {
                font-size: 1.15rem;
            }

            .teacher-speciality {
                font-size: 0.8rem;
            }

            .teacher-bio {
                font-size: 0.85rem;
            }

            /* Testimonials petit mobile */
            .testimonial-card {
                padding: 1.5rem;
            }

            .testimonial-text {
                font-size: 0.9rem;
                margin-bottom: 1.25rem;
            }

            .testimonial-author {
                font-size: 0.9rem;
            }

            .testimonial-role {
                font-size: 0.75rem;
            }

            /* Contact petit mobile */
            .contact-info-item {
                padding: 1.25rem;
            }

            .contact-info-title {
                font-size: 1rem;
            }

            .contact-info-value {
                font-size: 0.85rem;
            }

            /* Footer petit mobile */
            .footer-section h4 {
                font-size: 1rem;
                margin-bottom: 1rem;
            }

            .footer-links li a,
            .footer-section p {
                font-size: 0.85rem;
            }

            .footer-social {
                gap: 0.75rem;
            }

            .social-link {
                width: 38px;
                height: 38px;
            }

            .footer-bottom-text {
                font-size: 0.8rem;
            }

            /* Demo badge petit mobile */
            .demo-badge {
                padding: 0.65rem 0.85rem;
                font-size: 0.8rem;
                gap: 0.5rem;
            }

            .demo-badge-icon {
                width: 18px;
                height: 18px;
            }
        }
    </style>
</head>
<body>
    <!-- Organic Background -->
    <div class="organic-bg">
        <div class="organic-shape organic-shape-1"></div>
        <div class="organic-shape organic-shape-2"></div>
    </div>

    <!-- Navigation -->
    <nav class="nav">
        <div class="nav-container">
            <a href="#" class="logo">
                <div class="logo-icon">
                    <svg viewBox="0 0 24 24"><path d="M12 2C6.48 2 2 6.48 2 12s4.48 10 10 10 10-4.48 10-10S17.52 2 12 2zm-2 15l-5-5 1.41-1.41L10 14.17l7.59-7.59L19 8l-9 9z"/></svg>
                </div>
                <span class="logo-text">Zen Flow</span>
            </a>

            <ul class="nav-links">
                <li><a href="#classes">Cours</a></li>
                <li><a href="#schedule">Planning</a></li>
                <li><a href="#pricing">Tarifs</a></li>
                <li><a href="#teachers">Professeurs</a></li>
                <li><a href="#contact">Contact</a></li>
            </ul>

            <a href="#contact" class="nav-cta">Cours d'essai</a>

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
                <div class="hero-tag">
                    <div class="hero-tag-dot"></div>
                    Nouveau : Cours en plein air dès le printemps
                </div>

                <h1 class="hero-title">
                    Trouvez votre <span>équilibre</span> intérieur
                </h1>

                <p class="hero-subtitle">
                    Rejoignez notre communauté bienveillante et découvrez les bienfaits du yoga, de la méditation et du bien-être dans un cadre apaisant.
                </p>

                <div class="hero-buttons">
                    <a href="#contact" class="btn-primary">
                        Essai gratuit
                        <svg width="18" height="18" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 8l4 4m0 0l-4 4m4-4H3"/>
                        </svg>
                    </a>
                    <a href="#classes" class="btn-secondary">Voir les cours</a>
                </div>

                <div class="hero-features">
                    <div class="hero-feature">
                        <div class="hero-feature-icon">
                            <svg viewBox="0 0 24 24" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                <circle cx="12" cy="12" r="10"/>
                                <path d="M12 6v6l4 2"/>
                            </svg>
                        </div>
                        <span class="hero-feature-text">7j/7</span>
                    </div>
                    <div class="hero-feature">
                        <div class="hero-feature-icon">
                            <svg viewBox="0 0 24 24" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                <path d="M17 21v-2a4 4 0 0 0-4-4H5a4 4 0 0 0-4 4v2"/>
                                <circle cx="9" cy="7" r="4"/>
                                <path d="M23 21v-2a4 4 0 0 0-3-3.87"/>
                                <path d="M16 3.13a4 4 0 0 1 0 7.75"/>
                            </svg>
                        </div>
                        <span class="hero-feature-text">Petits groupes</span>
                    </div>
                    <div class="hero-feature">
                        <div class="hero-feature-icon">
                            <svg viewBox="0 0 24 24" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                <path d="M22 11.08V12a10 10 0 1 1-5.93-9.14"/>
                                <path d="M22 4L12 14.01l-3-3"/>
                            </svg>
                        </div>
                        <span class="hero-feature-text">Tous niveaux</span>
                    </div>
                </div>
            </div>

            <div class="hero-visual">
                <div class="hero-image-wrapper">
                    <img src="https://images.unsplash.com/photo-1544367567-0f2fcb009e0b?w=800&h=1000&fit=crop" alt="Yoga pose" class="hero-image">
                </div>

                <div class="hero-floating-badge badge-1">
                    <div class="badge-icon">
                        <svg viewBox="0 0 24 24" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                            <path d="M20.84 4.61a5.5 5.5 0 0 0-7.78 0L12 5.67l-1.06-1.06a5.5 5.5 0 0 0-7.78 7.78l1.06 1.06L12 21.23l7.78-7.78 1.06-1.06a5.5 5.5 0 0 0 0-7.78z"/>
                        </svg>
                    </div>
                    <div class="badge-value">500+</div>
                    <div class="badge-label">Élèves heureux</div>
                </div>

                <div class="hero-floating-badge badge-2">
                    <div class="badge-icon">
                        <svg viewBox="0 0 24 24" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                            <polygon points="12 2 15.09 8.26 22 9.27 17 14.14 18.18 21.02 12 17.77 5.82 21.02 7 14.14 2 9.27 8.91 8.26 12 2"/>
                        </svg>
                    </div>
                    <div class="badge-value">4.9/5</div>
                    <div class="badge-label">Avis clients</div>
                </div>
            </div>
        </div>
    </section>

    <!-- Classes Section -->
    <section id="classes" class="section classes-section">
        <div class="section-container">
            <div class="section-header">
                <span class="section-tag">Nos Cours</span>
                <h2 class="section-title">Explorez nos pratiques</h2>
                <p class="section-subtitle">Du yoga doux à la pratique dynamique, trouvez le cours qui vous correspond</p>
            </div>

            <div class="classes-grid">
                <div class="class-card">
                    <img src="https://images.unsplash.com/photo-1506126613408-eca07ce68773?w=600&h=450&fit=crop" alt="Hatha Yoga" class="class-image">
                    <div class="class-content">
                        <span class="class-category">Traditionnel</span>
                        <h3 class="class-title">Hatha Yoga</h3>
                        <p class="class-description">Pratique traditionnelle alliant postures, respiration et méditation. Idéal pour débuter ou approfondir sa pratique.</p>
                        <div class="class-meta">
                            <div class="class-info">
                                <span class="class-info-item">
                                    <svg viewBox="0 0 24 24" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><circle cx="12" cy="12" r="10"/><path d="M12 6v6l4 2"/></svg>
                                    60 min
                                </span>
                                <span class="class-info-item">
                                    <svg viewBox="0 0 24 24" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M22 11.08V12a10 10 0 1 1-5.93-9.14"/><path d="M22 4L12 14.01l-3-3"/></svg>
                                    Tous niveaux
                                </span>
                            </div>
                            <span class="class-price">25€</span>
                        </div>
                    </div>
                </div>

                <div class="class-card">
                    <img src="https://images.unsplash.com/photo-1599901860904-17e6ed7083a0?w=600&h=450&fit=crop" alt="Vinyasa Flow" class="class-image">
                    <div class="class-content">
                        <span class="class-category">Dynamique</span>
                        <h3 class="class-title">Vinyasa Flow</h3>
                        <p class="class-description">Enchaînement fluide de postures synchronisé avec le souffle. Renforce le corps et libère l'esprit.</p>
                        <div class="class-meta">
                            <div class="class-info">
                                <span class="class-info-item">
                                    <svg viewBox="0 0 24 24" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><circle cx="12" cy="12" r="10"/><path d="M12 6v6l4 2"/></svg>
                                    75 min
                                </span>
                                <span class="class-info-item">
                                    <svg viewBox="0 0 24 24" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M22 11.08V12a10 10 0 1 1-5.93-9.14"/><path d="M22 4L12 14.01l-3-3"/></svg>
                                    Intermédiaire
                                </span>
                            </div>
                            <span class="class-price">28€</span>
                        </div>
                    </div>
                </div>

                <div class="class-card">
                    <img src="https://images.unsplash.com/photo-1552196563-55cd4e45efb3?w=600&h=450&fit=crop" alt="Yin Yoga" class="class-image">
                    <div class="class-content">
                        <span class="class-category">Restauratif</span>
                        <h3 class="class-title">Yin Yoga</h3>
                        <p class="class-description">Pratique douce et méditative avec des postures tenues longtemps. Libère les tensions profondes.</p>
                        <div class="class-meta">
                            <div class="class-info">
                                <span class="class-info-item">
                                    <svg viewBox="0 0 24 24" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><circle cx="12" cy="12" r="10"/><path d="M12 6v6l4 2"/></svg>
                                    90 min
                                </span>
                                <span class="class-info-item">
                                    <svg viewBox="0 0 24 24" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M22 11.08V12a10 10 0 1 1-5.93-9.14"/><path d="M22 4L12 14.01l-3-3"/></svg>
                                    Tous niveaux
                                </span>
                            </div>
                            <span class="class-price">25€</span>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Benefits Section -->
    <section class="section benefits-section">
        <div class="section-container">
            <div class="benefits-grid">
                <div class="benefit-card">
                    <div class="benefit-icon">
                        <svg viewBox="0 0 24 24" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                            <path d="M20.84 4.61a5.5 5.5 0 0 0-7.78 0L12 5.67l-1.06-1.06a5.5 5.5 0 0 0-7.78 7.78l1.06 1.06L12 21.23l7.78-7.78 1.06-1.06a5.5 5.5 0 0 0 0-7.78z"/>
                        </svg>
                    </div>
                    <h3 class="benefit-title">Bien-être mental</h3>
                    <p class="benefit-text">Réduisez le stress et l'anxiété, trouvez la paix intérieure</p>
                </div>

                <div class="benefit-card">
                    <div class="benefit-icon">
                        <svg viewBox="0 0 24 24" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                            <path d="M22 12h-4l-3 9L9 3l-3 9H2"/>
                        </svg>
                    </div>
                    <h3 class="benefit-title">Santé physique</h3>
                    <p class="benefit-text">Améliorez votre souplesse, force et équilibre naturellement</p>
                </div>

                <div class="benefit-card">
                    <div class="benefit-icon">
                        <svg viewBox="0 0 24 24" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                            <circle cx="12" cy="12" r="10"/>
                            <path d="M8 14s1.5 2 4 2 4-2 4-2"/>
                            <line x1="9" y1="9" x2="9.01" y2="9"/>
                            <line x1="15" y1="9" x2="15.01" y2="9"/>
                        </svg>
                    </div>
                    <h3 class="benefit-title">Énergie positive</h3>
                    <p class="benefit-text">Rechargez vos batteries et rayonnez au quotidien</p>
                </div>

                <div class="benefit-card">
                    <div class="benefit-icon">
                        <svg viewBox="0 0 24 24" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                            <path d="M17 21v-2a4 4 0 0 0-4-4H5a4 4 0 0 0-4 4v2"/>
                            <circle cx="9" cy="7" r="4"/>
                            <path d="M23 21v-2a4 4 0 0 0-3-3.87"/>
                            <path d="M16 3.13a4 4 0 0 1 0 7.75"/>
                        </svg>
                    </div>
                    <h3 class="benefit-title">Communauté</h3>
                    <p class="benefit-text">Rejoignez une famille bienveillante et soutenante</p>
                </div>
            </div>
        </div>
    </section>

    <!-- Schedule Section -->
    <section id="schedule" class="section schedule-section">
        <div class="section-container">
            <div class="section-header">
                <span class="section-tag">Planning</span>
                <h2 class="section-title">Les cours de la semaine</h2>
                <p class="section-subtitle">Trouvez le créneau qui vous convient</p>
            </div>

            <div class="schedule-wrapper">
                <div class="schedule-days">
                    <button class="schedule-day active">Lundi</button>
                    <button class="schedule-day">Mardi</button>
                    <button class="schedule-day">Mercredi</button>
                    <button class="schedule-day">Jeudi</button>
                    <button class="schedule-day">Vendredi</button>
                    <button class="schedule-day">Samedi</button>
                    <button class="schedule-day">Dimanche</button>
                </div>

                <div class="schedule-grid">
                    <div class="schedule-item">
                        <div class="schedule-time">7h00 - 8h00</div>
                        <div class="schedule-name">Yoga Matinal</div>
                        <div class="schedule-teacher">avec Marie</div>
                        <span class="schedule-spots">8 places disponibles</span>
                    </div>
                    <div class="schedule-item">
                        <div class="schedule-time">12h30 - 13h30</div>
                        <div class="schedule-name">Vinyasa Express</div>
                        <div class="schedule-teacher">avec Lucas</div>
                        <span class="schedule-spots">5 places disponibles</span>
                    </div>
                    <div class="schedule-item">
                        <div class="schedule-time">18h00 - 19h15</div>
                        <div class="schedule-name">Hatha Yoga</div>
                        <div class="schedule-teacher">avec Sophie</div>
                        <span class="schedule-spots">3 places disponibles</span>
                    </div>
                    <div class="schedule-item">
                        <div class="schedule-time">19h30 - 21h00</div>
                        <div class="schedule-name">Yin Yoga</div>
                        <div class="schedule-teacher">avec Marie</div>
                        <span class="schedule-spots">6 places disponibles</span>
                    </div>
                    <div class="schedule-item">
                        <div class="schedule-time">20h00 - 21h00</div>
                        <div class="schedule-name">Méditation</div>
                        <div class="schedule-teacher">avec Lucas</div>
                        <span class="schedule-spots">10 places disponibles</span>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Pricing Section -->
    <section id="pricing" class="section pricing-section">
        <div class="section-container">
            <div class="section-header">
                <span class="section-tag">Tarifs</span>
                <h2 class="section-title">Nos formules</h2>
                <p class="section-subtitle">Choisissez la formule adaptée à votre pratique</p>
            </div>

            <div class="pricing-grid">
                <div class="pricing-card">
                    <h3 class="pricing-title">Découverte</h3>
                    <p class="pricing-description">Idéal pour essayer</p>
                    <div class="pricing-price">
                        <span class="amount">25€</span>
                        <span class="period">/ cours</span>
                    </div>
                    <ul class="pricing-features">
                        <li>
                            <svg fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/></svg>
                            1 cours au choix
                        </li>
                        <li>
                            <svg fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/></svg>
                            Tapis fourni
                        </li>
                        <li>
                            <svg fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/></svg>
                            Sans engagement
                        </li>
                    </ul>
                    <a href="#contact" class="pricing-btn">Réserver</a>
                </div>

                <div class="pricing-card featured">
                    <span class="pricing-badge">Populaire</span>
                    <h3 class="pricing-title">Mensuel</h3>
                    <p class="pricing-description">Accès illimité</p>
                    <div class="pricing-price">
                        <span class="amount">89€</span>
                        <span class="period">/ mois</span>
                    </div>
                    <ul class="pricing-features">
                        <li>
                            <svg fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/></svg>
                            Cours illimités
                        </li>
                        <li>
                            <svg fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/></svg>
                            Tous les styles
                        </li>
                        <li>
                            <svg fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/></svg>
                            1 atelier offert/mois
                        </li>
                        <li>
                            <svg fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/></svg>
                            Réservation prioritaire
                        </li>
                    </ul>
                    <a href="#contact" class="pricing-btn">S'abonner</a>
                </div>

                <div class="pricing-card">
                    <h3 class="pricing-title">Carnet 10</h3>
                    <p class="pricing-description">Flexibilité maximale</p>
                    <div class="pricing-price">
                        <span class="amount">200€</span>
                        <span class="period">/ 10 cours</span>
                    </div>
                    <ul class="pricing-features">
                        <li>
                            <svg fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/></svg>
                            10 cours au choix
                        </li>
                        <li>
                            <svg fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/></svg>
                            Valable 6 mois
                        </li>
                        <li>
                            <svg fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/></svg>
                            Transférable
                        </li>
                    </ul>
                    <a href="#contact" class="pricing-btn">Acheter</a>
                </div>
            </div>
        </div>
    </section>

    <!-- Teachers Section -->
    <section id="teachers" class="section teachers-section">
        <div class="section-container">
            <div class="section-header">
                <span class="section-tag">L'Équipe</span>
                <h2 class="section-title">Nos professeurs</h2>
                <p class="section-subtitle">Des enseignants passionnés et certifiés pour vous guider</p>
            </div>

            <div class="teachers-grid">
                <div class="teacher-card">
                    <img src="https://images.unsplash.com/photo-1594381898411-846e7d193883?w=400&h=500&fit=crop" alt="Marie" class="teacher-image">
                    <h3 class="teacher-name">Marie Dupont</h3>
                    <p class="teacher-specialty">Hatha & Yin Yoga</p>
                    <p class="teacher-bio">Formée en Inde, Marie enseigne depuis 10 ans avec douceur et bienveillance. Sa pédagogie accessible convient à tous.</p>
                    <div class="teacher-social">
                        <a href="#">
                            <svg viewBox="0 0 24 24"><path d="M12,2.16c3.2,0,3.58,0,4.85.07,3.25.15,4.77,1.69,4.92,4.92.06,1.27.07,1.65.07,4.85s0,3.58-.07,4.85c-.15,3.23-1.66,4.77-4.92,4.92-1.27.06-1.65.07-4.85.07s-3.58,0-4.85-.07c-3.26-.15-4.77-1.7-4.92-4.92-.06-1.27-.07-1.65-.07-4.85s0-3.58.07-4.85C2.38,3.92,3.9,2.38,7.15,2.23,8.42,2.18,8.8,2.16,12,2.16Z"/></svg>
                        </a>
                    </div>
                </div>

                <div class="teacher-card">
                    <img src="https://images.unsplash.com/photo-1571019613454-1cb2f99b2d8b?w=400&h=500&fit=crop" alt="Lucas" class="teacher-image">
                    <h3 class="teacher-name">Lucas Martin</h3>
                    <p class="teacher-specialty">Vinyasa & Méditation</p>
                    <p class="teacher-bio">Ancien athlète, Lucas a découvert le yoga comme outil de récupération. Il transmet aujourd'hui sa passion avec énergie.</p>
                    <div class="teacher-social">
                        <a href="#">
                            <svg viewBox="0 0 24 24"><path d="M12,2.16c3.2,0,3.58,0,4.85.07,3.25.15,4.77,1.69,4.92,4.92.06,1.27.07,1.65.07,4.85s0,3.58-.07,4.85c-.15,3.23-1.66,4.77-4.92,4.92-1.27.06-1.65.07-4.85.07s-3.58,0-4.85-.07c-3.26-.15-4.77-1.7-4.92-4.92-.06-1.27-.07-1.65-.07-4.85s0-3.58.07-4.85C2.38,3.92,3.9,2.38,7.15,2.23,8.42,2.18,8.8,2.16,12,2.16Z"/></svg>
                        </a>
                    </div>
                </div>

                <div class="teacher-card">
                    <img src="https://images.unsplash.com/photo-1518611012118-696072aa579a?w=400&h=500&fit=crop" alt="Sophie" class="teacher-image">
                    <h3 class="teacher-name">Sophie Bernard</h3>
                    <p class="teacher-specialty">Yoga Prénatal & Restauratif</p>
                    <p class="teacher-bio">Sage-femme de formation, Sophie accompagne les futures mamans et propose des cours adaptés à chaque étape de vie.</p>
                    <div class="teacher-social">
                        <a href="#">
                            <svg viewBox="0 0 24 24"><path d="M12,2.16c3.2,0,3.58,0,4.85.07,3.25.15,4.77,1.69,4.92,4.92.06,1.27.07,1.65.07,4.85s0,3.58-.07,4.85c-.15,3.23-1.66,4.77-4.92,4.92-1.27.06-1.65.07-4.85.07s-3.58,0-4.85-.07c-3.26-.15-4.77-1.7-4.92-4.92-.06-1.27-.07-1.65-.07-4.85s0-3.58.07-4.85C2.38,3.92,3.9,2.38,7.15,2.23,8.42,2.18,8.8,2.16,12,2.16Z"/></svg>
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Testimonials Section -->
    <section class="section testimonials-section">
        <div class="section-container">
            <div class="section-header">
                <span class="section-tag">Témoignages</span>
                <h2 class="section-title">Ce que nos élèves disent</h2>
            </div>

            <div class="testimonials-grid">
                <div class="testimonial-card">
                    <div class="testimonial-quote">"</div>
                    <p class="testimonial-text">Le studio est devenu mon refuge. L'ambiance est apaisante et les professeurs sont exceptionnels. Je recommande à 100% !</p>
                    <div class="testimonial-author">
                        <img src="https://images.unsplash.com/photo-1438761681033-6461ffad8d80?w=100&h=100&fit=crop" alt="Camille" class="testimonial-avatar">
                        <div>
                            <h4 class="testimonial-name">Camille R.</h4>
                            <span class="testimonial-role">Élève depuis 2 ans</span>
                        </div>
                    </div>
                </div>

                <div class="testimonial-card">
                    <div class="testimonial-quote">"</div>
                    <p class="testimonial-text">J'ai commencé le yoga ici en tant que débutant total. Grâce à leur patience, j'ai progressé et trouvé un vrai équilibre.</p>
                    <div class="testimonial-author">
                        <img src="https://images.unsplash.com/photo-1507003211169-0a1dd7228f2d?w=100&h=100&fit=crop" alt="Thomas" class="testimonial-avatar">
                        <div>
                            <h4 class="testimonial-name">Thomas L.</h4>
                            <span class="testimonial-role">Élève depuis 1 an</span>
                        </div>
                    </div>
                </div>

                <div class="testimonial-card">
                    <div class="testimonial-quote">"</div>
                    <p class="testimonial-text">Les cours de yoga prénatal avec Sophie ont été un vrai bonheur. Un accompagnement parfait pendant ma grossesse.</p>
                    <div class="testimonial-author">
                        <img src="https://images.unsplash.com/photo-1494790108377-be9c29b29330?w=100&h=100&fit=crop" alt="Julie" class="testimonial-avatar">
                        <div>
                            <h4 class="testimonial-name">Julie M.</h4>
                            <span class="testimonial-role">Yoga prénatal</span>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- CTA Section -->
    <section class="cta-section">
        <div class="cta-container">
            <h2 class="cta-title">Prêt(e) à commencer votre voyage ?</h2>
            <p class="cta-text">Offrez-vous un cours d'essai gratuit et découvrez les bienfaits du yoga sur votre corps et votre esprit.</p>
            <a href="#contact" class="cta-button">Réserver mon cours d'essai</a>
        </div>
    </section>

    <!-- Contact Section -->
    <section id="contact" class="section contact-section">
        <div class="section-container">
            <div class="contact-grid">
                <div class="contact-info">
                    <span class="section-tag">Contact</span>
                    <h2 class="contact-title">Venez nous rencontrer</h2>
                    <p class="contact-text">Notre studio vous accueille dans un espace lumineux et chaleureux. N'hésitez pas à passer nous voir ou à nous contacter.</p>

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
                                <p class="contact-detail-value">42 Rue de la Sérénité<br>75011 Paris</p>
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
                                <p class="contact-detail-value">01 XX XX XX XX</p>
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
                                <p class="contact-detail-value">hello@zenflow.fr</p>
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
                            <input type="tel" class="form-input" placeholder="06 XX XX XX XX">
                        </div>
                        <div class="form-group full">
                            <label class="form-label">Cours souhaité</label>
                            <select class="form-select">
                                <option value="">Choisir un cours</option>
                                <option value="hatha">Hatha Yoga</option>
                                <option value="vinyasa">Vinyasa Flow</option>
                                <option value="yin">Yin Yoga</option>
                                <option value="prenatal">Yoga Prénatal</option>
                                <option value="meditation">Méditation</option>
                            </select>
                        </div>
                        <div class="form-group full">
                            <label class="form-label">Message (optionnel)</label>
                            <textarea class="form-textarea" placeholder="Vos questions ou besoins particuliers..."></textarea>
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
                            <svg viewBox="0 0 24 24"><path d="M12 2C6.48 2 2 6.48 2 12s4.48 10 10 10 10-4.48 10-10S17.52 2 12 2zm-2 15l-5-5 1.41-1.41L10 14.17l7.59-7.59L19 8l-9 9z"/></svg>
                        </div>
                        <span class="footer-logo-text">Zen Flow</span>
                    </div>
                    <p class="footer-description">Votre studio de yoga au cœur de Paris. Un espace de bien-être pour tous, dans une ambiance chaleureuse et bienveillante.</p>
                    <div class="footer-social">
                        <a href="#"><svg viewBox="0 0 24 24"><path d="M12,2.16c3.2,0,3.58,0,4.85.07,3.25.15,4.77,1.69,4.92,4.92.06,1.27.07,1.65.07,4.85s0,3.58-.07,4.85c-.15,3.23-1.66,4.77-4.92,4.92-1.27.06-1.65.07-4.85.07s-3.58,0-4.85-.07c-3.26-.15-4.77-1.7-4.92-4.92-.06-1.27-.07-1.65-.07-4.85s0-3.58.07-4.85C2.38,3.92,3.9,2.38,7.15,2.23,8.42,2.18,8.8,2.16,12,2.16Z"/></svg></a>
                        <a href="#"><svg viewBox="0 0 24 24"><path d="M18.77,7.46H14.5v-1.9c0-.9.6-1.1,1-1.1h3V.5h-4.33C10.24.5,9.5,3.44,9.5,5.32v2.15h-3v4h3v12h5v-12h3.85l.42-4Z"/></svg></a>
                    </div>
                </div>

                <div>
                    <h4 class="footer-title">Cours</h4>
                    <ul class="footer-links">
                        <li><a href="#">Hatha Yoga</a></li>
                        <li><a href="#">Vinyasa Flow</a></li>
                        <li><a href="#">Yin Yoga</a></li>
                        <li><a href="#">Yoga Prénatal</a></li>
                        <li><a href="#">Méditation</a></li>
                    </ul>
                </div>

                <div>
                    <h4 class="footer-title">Informations</h4>
                    <ul class="footer-links">
                        <li><a href="#">Planning</a></li>
                        <li><a href="#">Tarifs</a></li>
                        <li><a href="#">Professeurs</a></li>
                        <li><a href="#">FAQ</a></li>
                    </ul>
                </div>

                <div>
                    <h4 class="footer-title">Contact</h4>
                    <ul class="footer-links">
                        <li>42 Rue de la Sérénité</li>
                        <li>75011 Paris</li>
                        <li>01 XX XX XX XX</li>
                        <li>hello@zenflow.fr</li>
                    </ul>
                </div>
            </div>

            <div class="footer-bottom">
                <p class="footer-copyright">&copy; 2024 Zen Flow Studio. Tous droits réservés.</p>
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
                .fromTo('.hero-tag',
                    { y: 30, opacity: 0, visibility: 'visible' },
                    { y: 0, opacity: 1, duration: 0.8 })
                .fromTo('.hero-title',
                    { y: 50, opacity: 0, visibility: 'visible' },
                    { y: 0, opacity: 1, duration: 1 }, '-=0.4')
                .fromTo('.hero-subtitle',
                    { y: 30, opacity: 0, visibility: 'visible' },
                    { y: 0, opacity: 1, duration: 0.8 }, '-=0.6')
                .fromTo('.hero-buttons',
                    { y: 30, opacity: 0, visibility: 'visible' },
                    { y: 0, opacity: 1, duration: 0.6 }, '-=0.4')
                .fromTo('.hero-features',
                    { y: 30, opacity: 0, visibility: 'visible' },
                    { y: 0, opacity: 1, duration: 0.6 }, '-=0.3')
                .fromTo('.hero-image-wrapper',
                    { scale: 0.9, opacity: 0, visibility: 'visible' },
                    { scale: 1, opacity: 1, duration: 1 }, '-=1')
                .fromTo('.hero-floating-badge',
                    { scale: 0, opacity: 0, visibility: 'visible' },
                    { scale: 1, opacity: 1, stagger: 0.2, duration: 0.6, ease: 'back.out(2)' }, '-=0.5');

            // Class cards
            gsap.fromTo('.class-card',
                { y: 60, opacity: 0, visibility: 'visible' },
                {
                    scrollTrigger: { trigger: '.classes-grid', start: 'top 80%', once: true },
                    y: 0, opacity: 1, stagger: 0.15, duration: 0.8, ease: 'power3.out'
                }
            );

            // Benefits
            gsap.fromTo('.benefit-card',
                { y: 50, opacity: 0, visibility: 'visible' },
                {
                    scrollTrigger: { trigger: '.benefits-section', start: 'top 80%', once: true },
                    y: 0, opacity: 1, stagger: 0.1, duration: 0.8, ease: 'power3.out'
                }
            );

            // Schedule items
            gsap.fromTo('.schedule-item',
                { y: 40, opacity: 0, visibility: 'visible' },
                {
                    scrollTrigger: { trigger: '.schedule-grid', start: 'top 85%', once: true },
                    y: 0, opacity: 1, stagger: 0.1, duration: 0.6, ease: 'power3.out'
                }
            );

            // Teacher cards
            gsap.fromTo('.teacher-card',
                { y: 60, opacity: 0, visibility: 'visible' },
                {
                    scrollTrigger: { trigger: '.teachers-grid', start: 'top 80%', once: true },
                    y: 0, opacity: 1, stagger: 0.15, duration: 0.8, ease: 'power3.out'
                }
            );

            // Testimonials
            gsap.fromTo('.testimonial-card',
                { y: 50, opacity: 0, visibility: 'visible' },
                {
                    scrollTrigger: { trigger: '.testimonials-grid', start: 'top 80%', once: true },
                    y: 0, opacity: 1, stagger: 0.15, duration: 0.8, ease: 'power3.out'
                }
            );

            // Contact section
            gsap.fromTo('.contact-info',
                { x: -50, opacity: 0, visibility: 'visible' },
                {
                    scrollTrigger: { trigger: '.contact-grid', start: 'top 80%', once: true },
                    x: 0, opacity: 1, duration: 1, ease: 'power3.out'
                }
            );

            gsap.fromTo('.contact-form',
                { x: 50, opacity: 0, visibility: 'visible' },
                {
                    scrollTrigger: { trigger: '.contact-grid', start: 'top 80%', once: true },
                    x: 0, opacity: 1, duration: 1, ease: 'power3.out'
                }
            );

            // Schedule day buttons with dynamic content
            const scheduleData = {
                'Lundi': [
                    { time: '7h00 - 8h00', name: 'Yoga Matinal', teacher: 'Marie', spots: 8 },
                    { time: '12h30 - 13h30', name: 'Vinyasa Express', teacher: 'Lucas', spots: 5 },
                    { time: '18h00 - 19h15', name: 'Hatha Yoga', teacher: 'Sophie', spots: 3 },
                    { time: '19h30 - 21h00', name: 'Yin Yoga', teacher: 'Marie', spots: 6 },
                    { time: '20h00 - 21h00', name: 'Méditation', teacher: 'Lucas', spots: 10 }
                ],
                'Mardi': [
                    { time: '7h30 - 8h30', name: 'Vinyasa Flow', teacher: 'Lucas', spots: 4 },
                    { time: '12h00 - 13h00', name: 'Hatha Yoga', teacher: 'Marie', spots: 7 },
                    { time: '18h30 - 19h30', name: 'Yoga Prénatal', teacher: 'Sophie', spots: 5 },
                    { time: '19h45 - 21h00', name: 'Ashtanga', teacher: 'Lucas', spots: 2 }
                ],
                'Mercredi': [
                    { time: '7h00 - 8h00', name: 'Méditation', teacher: 'Marie', spots: 12 },
                    { time: '12h30 - 13h30', name: 'Yoga Doux', teacher: 'Sophie', spots: 8 },
                    { time: '18h00 - 19h15', name: 'Vinyasa Flow', teacher: 'Lucas', spots: 3 },
                    { time: '19h30 - 20h45', name: 'Hatha Yoga', teacher: 'Marie', spots: 5 }
                ],
                'Jeudi': [
                    { time: '7h30 - 8h30', name: 'Yoga Matinal', teacher: 'Sophie', spots: 6 },
                    { time: '12h00 - 13h00', name: 'Power Yoga', teacher: 'Lucas', spots: 4 },
                    { time: '18h30 - 19h45', name: 'Yin Yoga', teacher: 'Marie', spots: 7 },
                    { time: '20h00 - 21h00', name: 'Yoga Nidra', teacher: 'Sophie', spots: 10 }
                ],
                'Vendredi': [
                    { time: '7h00 - 8h00', name: 'Vinyasa Flow', teacher: 'Lucas', spots: 5 },
                    { time: '12h30 - 13h30', name: 'Hatha Yoga', teacher: 'Marie', spots: 6 },
                    { time: '18h00 - 19h30', name: 'Yin Yoga', teacher: 'Sophie', spots: 8 }
                ],
                'Samedi': [
                    { time: '9h00 - 10h30', name: 'Hatha Yoga', teacher: 'Marie', spots: 10 },
                    { time: '11h00 - 12h30', name: 'Vinyasa Flow', teacher: 'Lucas', spots: 8 },
                    { time: '14h00 - 15h30', name: 'Yoga Prénatal', teacher: 'Sophie', spots: 6 },
                    { time: '16h00 - 17h30', name: 'Atelier Méditation', teacher: 'Marie', spots: 12 }
                ],
                'Dimanche': [
                    { time: '10h00 - 11h30', name: 'Yoga Brunch', teacher: 'Lucas', spots: 15 },
                    { time: '15h00 - 16h30', name: 'Yin Restauratif', teacher: 'Marie', spots: 10 },
                    { time: '17h00 - 18h00', name: 'Méditation Guidée', teacher: 'Sophie', spots: 12 }
                ]
            };

            function updateSchedule(day) {
                const grid = document.querySelector('.schedule-grid');
                const classes = scheduleData[day];

                grid.innerHTML = classes.map(c => `
                    <div class="schedule-item">
                        <div class="schedule-time">${c.time}</div>
                        <div class="schedule-name">${c.name}</div>
                        <div class="schedule-teacher">avec ${c.teacher}</div>
                        <span class="schedule-spots">${c.spots} places disponibles</span>
                    </div>
                `).join('');

                // Animate new items
                gsap.from('.schedule-item', {
                    y: 20, opacity: 0, stagger: 0.05, duration: 0.4, ease: 'power2.out'
                });
            }

            document.querySelectorAll('.schedule-day').forEach(btn => {
                btn.addEventListener('click', () => {
                    document.querySelectorAll('.schedule-day').forEach(b => b.classList.remove('active'));
                    btn.classList.add('active');
                    updateSchedule(btn.textContent);
                });
            });
        });
    </script>
</body>
</html>
