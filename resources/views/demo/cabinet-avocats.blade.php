<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Duval & Associés | Cabinet d'Avocats</title>
    <meta name="description" content="Cabinet d'avocats spécialisé en droit des affaires, droit du travail et droit de la famille. Accompagnement personnalisé et expertise reconnue.">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link href="https://fonts.googleapis.com/css2?family=Cormorant+Garamond:wght@400;500;600;700&family=Inter:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <script src="https://cdnjs.cloudflare.com/ajax/libs/gsap/3.12.2/gsap.min.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/gsap/3.12.2/ScrollTrigger.min.js"></script>
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        :root {
            --navy: #1e3a5f;
            --navy-dark: #0f2744;
            --navy-light: #2d4a6f;
            --gold: #c9a227;
            --gold-light: #d4b84a;
            --white: #ffffff;
            --off-white: #f8f9fa;
            --gray: #6b7280;
            --gray-light: #e5e7eb;
            --text: #1f2937;
        }

        html {
            scroll-behavior: smooth;
        }

        body {
            font-family: 'Inter', sans-serif;
            background: var(--white);
            color: var(--text);
            overflow-x: hidden;
        }

        /* Navigation */
        .navbar {
            position: fixed;
            top: 0;
            left: 0;
            right: 0;
            z-index: 1000;
            padding: 20px 80px;
            display: flex;
            justify-content: space-between;
            align-items: center;
            background: var(--white);
            transition: all 0.4s ease;
        }

        .navbar.scrolled {
            padding: 15px 80px;
            box-shadow: 0 4px 30px rgba(0,0,0,0.08);
        }

        .logo {
            display: flex;
            align-items: center;
            gap: 15px;
            text-decoration: none;
        }

        .logo-icon {
            width: 50px;
            height: 50px;
            background: var(--navy);
            display: flex;
            align-items: center;
            justify-content: center;
            position: relative;
        }

        .logo-icon::before {
            content: '';
            position: absolute;
            width: 24px;
            height: 30px;
            border: 3px solid var(--gold);
            border-radius: 50% 50% 0 0;
        }

        .logo-icon::after {
            content: '';
            position: absolute;
            width: 16px;
            height: 3px;
            background: var(--gold);
            bottom: 10px;
        }

        .logo-text {
            font-family: 'Cormorant Garamond', serif;
            font-size: 1.6rem;
            color: var(--navy);
            font-weight: 600;
            letter-spacing: 1px;
        }

        .logo-text span {
            color: var(--gold);
        }

        .nav-menu {
            display: flex;
            gap: 40px;
            list-style: none;
        }

        .nav-menu a {
            color: var(--text);
            text-decoration: none;
            font-size: 0.95rem;
            font-weight: 500;
            transition: color 0.3s ease;
            position: relative;
        }

        .nav-menu a::after {
            content: '';
            position: absolute;
            bottom: -8px;
            left: 0;
            width: 0;
            height: 2px;
            background: var(--gold);
            transition: width 0.3s ease;
        }

        .nav-menu a:hover {
            color: var(--navy);
        }

        .nav-menu a:hover::after {
            width: 100%;
        }

        .nav-cta {
            background: var(--navy);
            color: var(--white);
            padding: 14px 30px;
            border: none;
            font-weight: 600;
            font-size: 0.9rem;
            cursor: pointer;
            transition: all 0.3s ease;
            text-decoration: none;
        }

        .nav-cta:hover {
            background: var(--navy-dark);
            transform: translateY(-2px);
            box-shadow: 0 10px 30px rgba(30, 58, 95, 0.3);
        }

        /* Hero Section - Split 2 Columns */
        .hero {
            min-height: 100vh;
            display: grid;
            grid-template-columns: 1fr 1fr;
            position: relative;
            overflow: hidden;
        }

        .hero-left {
            background: var(--navy);
            display: flex;
            flex-direction: column;
            justify-content: center;
            padding: 80px;
            position: relative;
        }

        .hero-left::before {
            content: '';
            position: absolute;
            width: 300px;
            height: 300px;
            border: 1px solid rgba(201, 162, 39, 0.2);
            border-radius: 50%;
            top: 10%;
            left: -100px;
        }

        .hero-left::after {
            content: '';
            position: absolute;
            width: 150px;
            height: 150px;
            background: radial-gradient(circle, rgba(201, 162, 39, 0.1) 0%, transparent 70%);
            border-radius: 50%;
            bottom: 15%;
            right: 10%;
        }

        .hero-badge {
            display: inline-flex;
            align-items: center;
            gap: 10px;
            background: rgba(201, 162, 39, 0.1);
            border: 1px solid rgba(201, 162, 39, 0.3);
            padding: 12px 24px;
            font-size: 0.85rem;
            color: var(--gold);
            margin-bottom: 30px;
            font-weight: 500;
            width: fit-content;
        }

        .hero-badge::before {
            content: '';
            width: 8px;
            height: 8px;
            background: var(--gold);
        }

        .hero h1 {
            font-family: 'Cormorant Garamond', serif;
            font-size: clamp(2.5rem, 4vw, 4rem);
            line-height: 1.15;
            color: var(--white);
            margin-bottom: 25px;
            font-weight: 600;
        }

        .hero h1 span {
            color: var(--gold);
        }

        .hero-text {
            font-size: 1.1rem;
            color: rgba(255,255,255,0.7);
            line-height: 1.8;
            margin-bottom: 40px;
            max-width: 500px;
        }

        .hero-buttons {
            display: flex;
            gap: 20px;
            flex-wrap: wrap;
        }

        .btn-primary {
            background: var(--gold);
            color: var(--navy-dark);
            padding: 18px 40px;
            border: none;
            font-weight: 600;
            font-size: 0.95rem;
            cursor: pointer;
            text-decoration: none;
            display: inline-flex;
            align-items: center;
            gap: 12px;
            transition: all 0.3s ease;
        }

        .btn-primary:hover {
            background: var(--gold-light);
            transform: translateY(-3px);
            box-shadow: 0 15px 40px rgba(201, 162, 39, 0.35);
        }

        .btn-secondary {
            background: transparent;
            color: var(--white);
            padding: 18px 40px;
            border: 2px solid rgba(255,255,255,0.3);
            font-weight: 600;
            font-size: 0.95rem;
            cursor: pointer;
            text-decoration: none;
            transition: all 0.3s ease;
        }

        .btn-secondary:hover {
            border-color: var(--gold);
            color: var(--gold);
        }

        .hero-right {
            position: relative;
            overflow: hidden;
        }

        .hero-right img {
            width: 100%;
            height: 100%;
            object-fit: cover;
        }

        .hero-right::before {
            content: '';
            position: absolute;
            inset: 0;
            background: linear-gradient(90deg, var(--navy) 0%, transparent 30%);
            z-index: 1;
        }

        .hero-right::after {
            content: '';
            position: absolute;
            inset: 0;
            background: linear-gradient(to top, rgba(30, 58, 95, 0.3) 0%, transparent 50%);
            z-index: 2;
        }

        /* About Section */
        .about-section {
            padding: 150px 80px;
            background: var(--white);
        }

        .about-wrapper {
            max-width: 1300px;
            margin: 0 auto;
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 100px;
            align-items: center;
        }

        .about-image {
            position: relative;
        }

        .about-image img {
            width: 100%;
            height: 500px;
            object-fit: cover;
        }

        .about-image::before {
            content: '';
            position: absolute;
            top: -20px;
            left: -20px;
            width: 100%;
            height: 100%;
            border: 3px solid var(--gold);
            z-index: -1;
        }

        .about-content {
            padding-left: 30px;
        }

        .section-tag {
            display: inline-flex;
            align-items: center;
            gap: 10px;
            color: var(--gold);
            font-size: 0.9rem;
            font-weight: 600;
            text-transform: uppercase;
            letter-spacing: 3px;
            margin-bottom: 20px;
        }

        .section-tag::before {
            content: '';
            width: 40px;
            height: 2px;
            background: var(--gold);
        }

        .section-title {
            font-family: 'Cormorant Garamond', serif;
            font-size: clamp(2.5rem, 4vw, 3.5rem);
            line-height: 1.2;
            color: var(--navy-dark);
            margin-bottom: 25px;
            font-weight: 600;
        }

        .section-title span {
            color: var(--gold);
        }

        .about-text {
            color: var(--gray);
            font-size: 1.05rem;
            line-height: 1.9;
            margin-bottom: 30px;
        }

        .about-features {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 25px;
        }

        .about-feature {
            display: flex;
            align-items: flex-start;
            gap: 15px;
        }

        .about-feature-icon {
            width: 45px;
            height: 45px;
            background: var(--off-white);
            display: flex;
            align-items: center;
            justify-content: center;
            flex-shrink: 0;
        }

        .about-feature-icon svg {
            width: 22px;
            height: 22px;
            stroke: var(--navy);
        }

        .about-feature h4 {
            font-size: 1rem;
            color: var(--navy);
            margin-bottom: 5px;
        }

        .about-feature p {
            font-size: 0.9rem;
            color: var(--gray);
        }

        /* Expertise Section */
        .expertise-section {
            padding: 150px 80px;
            background: var(--off-white);
        }

        .section-header {
            text-align: center;
            margin-bottom: 80px;
        }

        .section-desc {
            color: var(--gray);
            font-size: 1.1rem;
            max-width: 600px;
            margin: 0 auto;
            line-height: 1.8;
        }

        .expertise-grid {
            display: grid;
            grid-template-columns: repeat(3, 1fr);
            gap: 30px;
            max-width: 1300px;
            margin: 0 auto;
        }

        .expertise-card {
            background: var(--white);
            padding: 50px 40px;
            position: relative;
            overflow: hidden;
            transition: all 0.4s ease;
            border: 1px solid var(--gray-light);
        }

        .expertise-card::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            width: 4px;
            height: 0;
            background: var(--gold);
            transition: height 0.4s ease;
        }

        .expertise-card:hover::before {
            height: 100%;
        }

        .expertise-card:hover {
            transform: translateY(-10px);
            box-shadow: 0 30px 60px rgba(0,0,0,0.1);
        }

        .expertise-icon {
            width: 70px;
            height: 70px;
            background: var(--off-white);
            display: flex;
            align-items: center;
            justify-content: center;
            margin-bottom: 30px;
            transition: all 0.3s ease;
        }

        .expertise-card:hover .expertise-icon {
            background: var(--navy);
        }

        .expertise-icon svg {
            width: 32px;
            height: 32px;
            stroke: var(--navy);
            transition: stroke 0.3s ease;
        }

        .expertise-card:hover .expertise-icon svg {
            stroke: var(--gold);
        }

        .expertise-title {
            font-family: 'Cormorant Garamond', serif;
            font-size: 1.6rem;
            color: var(--navy-dark);
            margin-bottom: 15px;
            font-weight: 600;
        }

        .expertise-desc {
            color: var(--gray);
            font-size: 0.95rem;
            line-height: 1.8;
            margin-bottom: 25px;
        }

        .expertise-list {
            list-style: none;
        }

        .expertise-list li {
            display: flex;
            align-items: center;
            gap: 10px;
            padding: 8px 0;
            color: var(--text);
            font-size: 0.9rem;
        }

        .expertise-list li::before {
            content: '';
            width: 6px;
            height: 6px;
            background: var(--gold);
        }

        /* Team Section */
        .team-section {
            padding: 150px 80px;
            background: var(--white);
        }

        .team-grid {
            display: grid;
            grid-template-columns: repeat(4, 1fr);
            gap: 30px;
            max-width: 1300px;
            margin: 0 auto;
        }

        .team-card {
            position: relative;
            overflow: hidden;
        }

        .team-photo {
            position: relative;
            height: 400px;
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
            background: linear-gradient(to top, var(--navy) 0%, transparent 50%);
            opacity: 0;
            transition: opacity 0.3s ease;
        }

        .team-card:hover .team-photo::after {
            opacity: 1;
        }

        .team-info {
            padding: 25px 0;
            text-align: center;
            transition: all 0.3s ease;
        }

        .team-name {
            font-family: 'Cormorant Garamond', serif;
            font-size: 1.4rem;
            color: var(--navy-dark);
            margin-bottom: 5px;
            font-weight: 600;
        }

        .team-role {
            color: var(--gold);
            font-size: 0.9rem;
            font-weight: 500;
        }

        .team-social {
            position: absolute;
            bottom: 100px;
            left: 50%;
            transform: translateX(-50%) translateY(30px);
            display: flex;
            gap: 15px;
            opacity: 0;
            transition: all 0.3s ease;
        }

        .team-card:hover .team-social {
            opacity: 1;
            transform: translateX(-50%) translateY(0);
        }

        .team-social a {
            width: 40px;
            height: 40px;
            background: var(--white);
            display: flex;
            align-items: center;
            justify-content: center;
            transition: all 0.3s ease;
        }

        .team-social a:hover {
            background: var(--gold);
        }

        .team-social a svg {
            width: 18px;
            height: 18px;
            fill: var(--navy);
        }

        /* Values Section */
        .values-section {
            padding: 150px 80px;
            background: var(--navy);
            position: relative;
            overflow: hidden;
        }

        .values-section::before {
            content: '';
            position: absolute;
            top: 0;
            right: 0;
            width: 50%;
            height: 100%;
            background: url("data:image/svg+xml,%3Csvg width='60' height='60' viewBox='0 0 60 60' xmlns='http://www.w3.org/2000/svg'%3E%3Cg fill='none' fill-rule='evenodd'%3E%3Cg fill='%23c9a227' fill-opacity='0.05'%3E%3Cpath d='M36 34v-4h-2v4h-4v2h4v4h2v-4h4v-2h-4zm0-30V0h-2v4h-4v2h4v4h2V6h4V4h-4zM6 34v-4H4v4H0v2h4v4h2v-4h4v-2H6zM6 4V0H4v4H0v2h4v4h2V6h4V4H6z'/%3E%3C/g%3E%3C/g%3E%3C/svg%3E");
            opacity: 0.5;
        }

        .values-wrapper {
            max-width: 1300px;
            margin: 0 auto;
            position: relative;
            z-index: 10;
        }

        .values-header {
            text-align: center;
            margin-bottom: 80px;
        }

        .values-header .section-tag {
            color: var(--gold);
        }

        .values-header .section-title {
            color: var(--white);
        }

        .values-header .section-desc {
            color: rgba(255,255,255,0.7);
        }

        .values-grid {
            display: grid;
            grid-template-columns: repeat(3, 1fr);
            gap: 40px;
        }

        .value-card {
            text-align: center;
            padding: 50px 40px;
            background: rgba(255,255,255,0.03);
            border: 1px solid rgba(255,255,255,0.1);
            transition: all 0.3s ease;
        }

        .value-card:hover {
            background: rgba(255,255,255,0.08);
            transform: translateY(-10px);
        }

        .value-icon {
            width: 80px;
            height: 80px;
            margin: 0 auto 30px;
            background: rgba(201, 162, 39, 0.1);
            border: 1px solid rgba(201, 162, 39, 0.3);
            display: flex;
            align-items: center;
            justify-content: center;
        }

        .value-icon svg {
            width: 36px;
            height: 36px;
            stroke: var(--gold);
        }

        .value-title {
            font-family: 'Cormorant Garamond', serif;
            font-size: 1.5rem;
            color: var(--white);
            margin-bottom: 15px;
            font-weight: 600;
        }

        .value-desc {
            color: rgba(255,255,255,0.7);
            font-size: 0.95rem;
            line-height: 1.8;
        }

        /* Testimonials Section */
        .testimonials-section {
            padding: 150px 80px;
            background: var(--off-white);
        }

        .testimonials-grid {
            display: grid;
            grid-template-columns: repeat(2, 1fr);
            gap: 40px;
            max-width: 1100px;
            margin: 0 auto;
        }

        .testimonial-card {
            background: var(--white);
            padding: 50px;
            position: relative;
            border: 1px solid var(--gray-light);
            transition: all 0.3s ease;
        }

        .testimonial-card:hover {
            box-shadow: 0 20px 50px rgba(0,0,0,0.08);
            transform: translateY(-5px);
        }

        .testimonial-card::before {
            content: '"';
            position: absolute;
            top: 30px;
            right: 40px;
            font-family: 'Cormorant Garamond', serif;
            font-size: 8rem;
            color: var(--off-white);
            line-height: 1;
        }

        .testimonial-text {
            color: var(--text);
            font-size: 1.1rem;
            line-height: 1.9;
            margin-bottom: 30px;
            position: relative;
            z-index: 1;
        }

        .testimonial-author {
            display: flex;
            align-items: center;
            gap: 20px;
        }

        .testimonial-avatar {
            width: 60px;
            height: 60px;
            object-fit: cover;
        }

        .author-name {
            font-family: 'Cormorant Garamond', serif;
            font-size: 1.2rem;
            color: var(--navy);
            font-weight: 600;
        }

        .author-info {
            color: var(--gray);
            font-size: 0.9rem;
        }

        /* Contact Section */
        .contact-section {
            padding: 150px 80px;
            background: var(--white);
        }

        .contact-wrapper {
            max-width: 1300px;
            margin: 0 auto;
            display: grid;
            grid-template-columns: 1fr 1.2fr;
            gap: 80px;
        }

        .contact-info h2 {
            font-family: 'Cormorant Garamond', serif;
            font-size: clamp(2.5rem, 4vw, 3rem);
            color: var(--navy-dark);
            margin-bottom: 20px;
            font-weight: 600;
        }

        .contact-info h2 span {
            color: var(--gold);
        }

        .contact-info > p {
            color: var(--gray);
            font-size: 1.05rem;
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
            align-items: flex-start;
            gap: 20px;
        }

        .contact-icon {
            width: 55px;
            height: 55px;
            background: var(--off-white);
            display: flex;
            align-items: center;
            justify-content: center;
            flex-shrink: 0;
        }

        .contact-icon svg {
            width: 24px;
            height: 24px;
            stroke: var(--navy);
        }

        .contact-text h4 {
            font-size: 0.85rem;
            color: var(--gray);
            text-transform: uppercase;
            letter-spacing: 2px;
            margin-bottom: 8px;
        }

        .contact-text p {
            font-size: 1.1rem;
            color: var(--navy);
            font-weight: 500;
        }

        .contact-form {
            background: var(--off-white);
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
            color: var(--text);
        }

        .form-group input,
        .form-group select,
        .form-group textarea {
            width: 100%;
            padding: 16px 20px;
            background: var(--white);
            border: 1px solid var(--gray-light);
            color: var(--text);
            font-family: inherit;
            font-size: 1rem;
            transition: all 0.3s ease;
        }

        .form-group input:focus,
        .form-group select:focus,
        .form-group textarea:focus {
            outline: none;
            border-color: var(--navy);
        }

        .form-group textarea {
            min-height: 140px;
            resize: vertical;
        }

        .form-row {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 20px;
        }

        .form-submit {
            width: 100%;
            background: var(--navy);
            color: var(--white);
            padding: 18px;
            border: none;
            font-weight: 600;
            font-size: 1rem;
            cursor: pointer;
            transition: all 0.3s ease;
        }

        .form-submit:hover {
            background: var(--navy-dark);
            transform: translateY(-3px);
            box-shadow: 0 15px 40px rgba(30, 58, 95, 0.25);
        }

        /* Footer */
        footer {
            background: var(--navy-dark);
            padding: 80px 80px 40px;
        }

        .footer-content {
            max-width: 1300px;
            margin: 0 auto;
            display: grid;
            grid-template-columns: 2fr 1fr 1fr 1fr;
            gap: 60px;
            margin-bottom: 60px;
        }

        .footer-brand .logo-text {
            color: var(--white);
        }

        .footer-brand p {
            color: rgba(255,255,255,0.6);
            font-size: 0.95rem;
            line-height: 1.8;
            margin: 25px 0;
        }

        .footer-social {
            display: flex;
            gap: 12px;
        }

        .footer-social a {
            width: 42px;
            height: 42px;
            background: rgba(255,255,255,0.05);
            display: flex;
            align-items: center;
            justify-content: center;
            transition: all 0.3s ease;
        }

        .footer-social a:hover {
            background: var(--gold);
        }

        .footer-social a svg {
            width: 18px;
            height: 18px;
            fill: var(--white);
        }

        .footer-column h4 {
            font-family: 'Cormorant Garamond', serif;
            font-size: 1.2rem;
            color: var(--white);
            margin-bottom: 25px;
            font-weight: 600;
        }

        .footer-column ul {
            list-style: none;
        }

        .footer-column ul li {
            margin-bottom: 15px;
        }

        .footer-column ul a {
            color: rgba(255,255,255,0.6);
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
            padding-top: 40px;
            border-top: 1px solid rgba(255,255,255,0.1);
        }

        .footer-bottom p {
            color: rgba(255,255,255,0.5);
            font-size: 0.9rem;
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
            background: var(--navy);
            color: var(--white);
            padding: 15px 25px;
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
            background: var(--navy-dark);
            transform: translateY(-5px);
            box-shadow: 0 15px 40px rgba(30, 58, 95, 0.35);
        }

        /* Animations */
        .hero-badge, .hero h1, .hero-text, .hero-buttons,
        .section-header, .expertise-card,
        .team-card, .value-card, .testimonial-card {
            visibility: hidden;
        }

        /* Responsive */
        @media (max-width: 1200px) {
            .expertise-grid {
                grid-template-columns: repeat(2, 1fr);
            }
            .team-grid {
                grid-template-columns: repeat(2, 1fr);
            }
        }

        @media (max-width: 1024px) {
            .navbar {
                padding: 15px 40px;
            }

            .navbar.scrolled {
                padding: 12px 40px;
            }

            .logo-icon {
                width: 45px;
                height: 45px;
            }

            .logo-text {
                font-size: 1.4rem;
            }

            .nav-menu {
                gap: 30px;
            }

            .nav-menu a {
                font-size: 0.9rem;
            }

            .nav-cta {
                padding: 12px 24px;
                font-size: 0.85rem;
            }

            .hero {
                grid-template-columns: 1fr;
            }

            .hero-right {
                display: none;
            }

            .hero-left {
                padding: 120px 60px 80px;
            }

            .hero h1 {
                font-size: clamp(2.2rem, 5vw, 3.5rem);
            }

            .hero-text {
                font-size: 1rem;
            }

            .about-section,
            .expertise-section,
            .team-section,
            .values-section,
            .testimonials-section,
            .contact-section {
                padding: 100px 40px;
            }

            .about-wrapper,
            .contact-wrapper {
                grid-template-columns: 1fr;
                gap: 60px;
            }

            .about-image::before {
                display: none;
            }

            .about-content {
                padding-left: 0;
            }

            .section-title {
                font-size: clamp(2rem, 4vw, 3rem);
            }

            .about-features {
                grid-template-columns: 1fr 1fr;
                gap: 20px;
            }

            .values-grid {
                grid-template-columns: repeat(2, 1fr);
            }

            .testimonials-grid {
                gap: 30px;
            }

            .footer-content {
                grid-template-columns: 1fr 1fr;
                gap: 40px;
            }

            footer {
                padding: 60px 40px 30px;
            }
        }

        @media (max-width: 768px) {
            .navbar {
                padding: 15px 20px;
            }

            .navbar.scrolled {
                padding: 12px 20px;
            }

            .logo-icon {
                width: 40px;
                height: 40px;
            }

            .logo-icon::before {
                width: 20px;
                height: 24px;
                border-width: 2px;
            }

            .logo-icon::after {
                width: 14px;
                height: 2px;
                bottom: 8px;
            }

            .logo-text {
                font-size: 1.2rem;
            }

            .nav-menu {
                display: none;
            }

            .nav-cta {
                padding: 10px 18px;
                font-size: 0.8rem;
            }

            .hero-left {
                padding: 100px 20px 60px;
                min-height: 100vh;
            }

            .hero-badge {
                font-size: 0.75rem;
                padding: 10px 18px;
                margin-bottom: 20px;
            }

            .hero h1 {
                font-size: clamp(1.8rem, 6vw, 2.5rem);
                margin-bottom: 20px;
                line-height: 1.2;
            }

            .hero-text {
                font-size: 0.95rem;
                line-height: 1.7;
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
                padding: 15px 30px;
                font-size: 0.9rem;
                text-align: center;
            }

            .about-section,
            .expertise-section,
            .team-section,
            .values-section,
            .testimonials-section,
            .contact-section {
                padding: 60px 20px;
            }

            .section-header {
                margin-bottom: 50px;
            }

            .section-tag {
                font-size: 0.75rem;
                letter-spacing: 2px;
                margin-bottom: 15px;
            }

            .section-tag::before {
                width: 30px;
            }

            .section-title {
                font-size: clamp(1.8rem, 5vw, 2.5rem);
                margin-bottom: 20px;
            }

            .section-desc {
                font-size: 0.95rem;
            }

            .about-wrapper {
                gap: 40px;
            }

            .about-image {
                margin: 0 -20px;
            }

            .about-image img {
                height: 350px;
            }

            .about-text {
                font-size: 0.95rem;
                line-height: 1.8;
            }

            .about-features {
                grid-template-columns: 1fr;
                gap: 20px;
            }

            .about-feature {
                gap: 12px;
            }

            .about-feature-icon {
                width: 40px;
                height: 40px;
            }

            .about-feature-icon svg {
                width: 20px;
                height: 20px;
            }

            .about-feature h4 {
                font-size: 0.95rem;
            }

            .about-feature p {
                font-size: 0.85rem;
            }

            .expertise-grid,
            .team-grid,
            .values-grid,
            .testimonials-grid {
                grid-template-columns: 1fr;
                gap: 20px;
            }

            .expertise-card {
                padding: 35px 25px;
            }

            .expertise-icon {
                width: 60px;
                height: 60px;
                margin-bottom: 20px;
            }

            .expertise-icon svg {
                width: 28px;
                height: 28px;
            }

            .expertise-title {
                font-size: 1.4rem;
                margin-bottom: 12px;
            }

            .expertise-desc {
                font-size: 0.9rem;
                line-height: 1.7;
                margin-bottom: 20px;
            }

            .expertise-list li {
                font-size: 0.85rem;
                padding: 6px 0;
            }

            .team-photo {
                height: 350px;
            }

            .team-info {
                padding: 20px 0;
            }

            .team-name {
                font-size: 1.2rem;
            }

            .team-role {
                font-size: 0.85rem;
            }

            .team-social {
                bottom: 80px;
            }

            .team-social a {
                width: 36px;
                height: 36px;
            }

            .team-social a svg {
                width: 16px;
                height: 16px;
            }

            .value-card {
                padding: 35px 25px;
            }

            .value-icon {
                width: 70px;
                height: 70px;
                margin-bottom: 20px;
            }

            .value-icon svg {
                width: 32px;
                height: 32px;
            }

            .value-title {
                font-size: 1.3rem;
                margin-bottom: 12px;
            }

            .value-desc {
                font-size: 0.9rem;
                line-height: 1.7;
            }

            .testimonial-card {
                padding: 35px 25px;
            }

            .testimonial-card::before {
                font-size: 6rem;
                top: 20px;
                right: 25px;
            }

            .testimonial-text {
                font-size: 0.95rem;
                line-height: 1.8;
                margin-bottom: 25px;
            }

            .testimonial-avatar {
                width: 50px;
                height: 50px;
            }

            .author-name {
                font-size: 1.1rem;
            }

            .author-info {
                font-size: 0.85rem;
            }

            .contact-wrapper {
                gap: 40px;
            }

            .contact-info h2 {
                font-size: clamp(1.8rem, 5vw, 2.5rem);
            }

            .contact-info > p {
                font-size: 0.95rem;
            }

            .contact-details {
                gap: 20px;
            }

            .contact-icon {
                width: 50px;
                height: 50px;
            }

            .contact-icon svg {
                width: 22px;
                height: 22px;
            }

            .contact-text h4 {
                font-size: 0.75rem;
            }

            .contact-text p {
                font-size: 1rem;
            }

            .contact-form {
                padding: 35px 25px;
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
            }

            .form-group textarea {
                min-height: 120px;
            }

            .form-row {
                grid-template-columns: 1fr;
                gap: 20px;
            }

            .form-submit {
                padding: 16px;
                font-size: 0.95rem;
            }

            .footer-content {
                grid-template-columns: 1fr;
                gap: 30px;
                margin-bottom: 40px;
            }

            .footer-brand p {
                font-size: 0.9rem;
                margin: 20px 0;
            }

            .footer-social a {
                width: 38px;
                height: 38px;
            }

            .footer-social a svg {
                width: 16px;
                height: 16px;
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

            footer {
                padding: 50px 20px 30px;
            }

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
            .navbar {
                padding: 12px 15px;
            }

            .navbar.scrolled {
                padding: 10px 15px;
            }

            .logo-icon {
                width: 35px;
                height: 35px;
            }

            .logo-icon::before {
                width: 18px;
                height: 22px;
            }

            .logo-icon::after {
                width: 12px;
                bottom: 7px;
            }

            .logo-text {
                font-size: 1.1rem;
                letter-spacing: 0.5px;
            }

            .nav-cta {
                padding: 8px 14px;
                font-size: 0.75rem;
            }

            .hero-left {
                padding: 90px 15px 50px;
            }

            .hero-badge {
                font-size: 0.7rem;
                padding: 8px 14px;
                gap: 8px;
                margin-bottom: 15px;
            }

            .hero-badge::before {
                width: 6px;
                height: 6px;
            }

            .hero h1 {
                font-size: clamp(1.6rem, 7vw, 2.2rem);
                margin-bottom: 15px;
            }

            .hero-text {
                font-size: 0.9rem;
                line-height: 1.6;
                margin-bottom: 25px;
            }

            .hero-buttons {
                gap: 12px;
            }

            .btn-primary,
            .btn-secondary {
                padding: 14px 25px;
                font-size: 0.85rem;
            }

            .btn-primary svg {
                width: 18px;
                height: 18px;
            }

            .about-section,
            .expertise-section,
            .team-section,
            .values-section,
            .testimonials-section,
            .contact-section {
                padding: 50px 15px;
            }

            .section-header {
                margin-bottom: 40px;
            }

            .section-tag {
                font-size: 0.7rem;
                letter-spacing: 1.5px;
            }

            .section-tag::before {
                width: 25px;
            }

            .section-title {
                font-size: clamp(1.6rem, 6vw, 2.2rem);
                margin-bottom: 15px;
            }

            .section-desc {
                font-size: 0.9rem;
                line-height: 1.7;
            }

            .about-image {
                margin: 0 -15px;
            }

            .about-image img {
                height: 300px;
            }

            .about-text {
                font-size: 0.9rem;
                line-height: 1.7;
                margin-bottom: 20px;
            }

            .about-features {
                gap: 15px;
            }

            .about-feature-icon {
                width: 38px;
                height: 38px;
            }

            .about-feature-icon svg {
                width: 18px;
                height: 18px;
            }

            .about-feature h4 {
                font-size: 0.9rem;
            }

            .about-feature p {
                font-size: 0.8rem;
            }

            .expertise-grid,
            .values-grid,
            .testimonials-grid {
                gap: 15px;
            }

            .expertise-card,
            .value-card,
            .testimonial-card {
                padding: 30px 20px;
            }

            .expertise-icon,
            .value-icon {
                width: 55px;
                height: 55px;
                margin-bottom: 15px;
            }

            .expertise-icon svg {
                width: 26px;
                height: 26px;
            }

            .value-icon {
                width: 65px;
                height: 65px;
            }

            .value-icon svg {
                width: 30px;
                height: 30px;
            }

            .expertise-title {
                font-size: 1.3rem;
                margin-bottom: 10px;
            }

            .expertise-desc {
                font-size: 0.85rem;
                line-height: 1.6;
                margin-bottom: 15px;
            }

            .expertise-list li {
                font-size: 0.8rem;
                padding: 5px 0;
                gap: 8px;
            }

            .expertise-list li::before {
                width: 5px;
                height: 5px;
            }

            .team-photo {
                height: 300px;
            }

            .team-info {
                padding: 15px 0;
            }

            .team-name {
                font-size: 1.1rem;
                margin-bottom: 3px;
            }

            .team-role {
                font-size: 0.8rem;
            }

            .team-social {
                bottom: 70px;
                gap: 12px;
            }

            .team-social a {
                width: 34px;
                height: 34px;
            }

            .value-title {
                font-size: 1.2rem;
                margin-bottom: 10px;
            }

            .value-desc {
                font-size: 0.85rem;
                line-height: 1.6;
            }

            .testimonial-card::before {
                font-size: 5rem;
                top: 15px;
                right: 20px;
            }

            .testimonial-text {
                font-size: 0.9rem;
                line-height: 1.7;
                margin-bottom: 20px;
            }

            .testimonial-author {
                gap: 15px;
            }

            .testimonial-avatar {
                width: 45px;
                height: 45px;
            }

            .author-name {
                font-size: 1rem;
            }

            .author-info {
                font-size: 0.8rem;
            }

            .contact-wrapper {
                gap: 35px;
            }

            .contact-info h2 {
                font-size: clamp(1.6rem, 6vw, 2.2rem);
                margin-bottom: 15px;
            }

            .contact-info > p {
                font-size: 0.9rem;
                line-height: 1.7;
                margin-bottom: 30px;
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
            }

            .contact-icon svg {
                width: 20px;
                height: 20px;
            }

            .contact-text h4 {
                font-size: 0.7rem;
                letter-spacing: 1.5px;
                margin-bottom: 6px;
            }

            .contact-text p {
                font-size: 0.95rem;
            }

            .contact-form {
                padding: 30px 20px;
            }

            .form-group {
                margin-bottom: 18px;
            }

            .form-group label {
                font-size: 0.8rem;
            }

            .form-group input,
            .form-group select,
            .form-group textarea {
                padding: 12px 14px;
                font-size: 0.9rem;
            }

            .form-group textarea {
                min-height: 110px;
            }

            .form-submit {
                padding: 14px;
                font-size: 0.9rem;
            }

            .footer-content {
                gap: 25px;
                margin-bottom: 35px;
            }

            .footer-brand .logo {
                gap: 12px;
            }

            .footer-brand p {
                font-size: 0.85rem;
                line-height: 1.7;
                margin: 18px 0;
            }

            .footer-social {
                gap: 10px;
            }

            .footer-social a {
                width: 36px;
                height: 36px;
            }

            .footer-column h4 {
                font-size: 1rem;
                margin-bottom: 18px;
            }

            .footer-column ul li {
                margin-bottom: 10px;
            }

            .footer-column ul a {
                font-size: 0.85rem;
            }

            .footer-bottom {
                padding-top: 25px;
                gap: 10px;
            }

            .footer-bottom p {
                font-size: 0.8rem;
            }

            footer {
                padding: 40px 15px 25px;
            }

            .portfolio-badge {
                bottom: 15px;
                right: 15px;
                padding: 10px 16px;
                font-size: 0.75rem;
                gap: 8px;
            }

            .portfolio-badge svg {
                width: 12px;
                height: 12px;
            }
        }
    </style>
</head>
<body>
    <!-- Navigation -->
    <nav class="navbar">
        <a href="#" class="logo">
            <div class="logo-icon"></div>
            <span class="logo-text">Duval <span>&</span> Associés</span>
        </a>
        <ul class="nav-menu">
            <li><a href="#cabinet">Le Cabinet</a></li>
            <li><a href="#expertises">Expertises</a></li>
            <li><a href="#equipe">Équipe</a></li>
            <li><a href="#temoignages">Témoignages</a></li>
            <li><a href="#contact">Contact</a></li>
        </ul>
        <a href="#contact" class="nav-cta">Consultation Gratuite</a>
    </nav>

    <!-- Hero Section -->
    <section class="hero">
        <div class="hero-left">
            <div class="hero-badge">Cabinet d'avocats depuis 1995</div>
            <h1>Une expertise juridique au service de vos <span>intérêts</span></h1>
            <p class="hero-text">Notre cabinet vous accompagne avec rigueur et professionnalisme dans toutes vos démarches juridiques. Particuliers et entreprises, bénéficiez d'un conseil personnalisé.</p>
            <div class="hero-buttons">
                <a href="#contact" class="btn-primary">
                    Prendre rendez-vous
                    <svg width="20" height="20" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 8l4 4m0 0l-4 4m4-4H3"/></svg>
                </a>
                <a href="#expertises" class="btn-secondary">Nos expertises</a>
            </div>
        </div>
        <div class="hero-right">
            <img src="{{ asset('images/demo/cabinet-avocats/hero.jpg') }}" alt="Cabinet d'avocats">
        </div>
    </section>

    <!-- About Section -->
    <section class="about-section" id="cabinet">
        <div class="about-wrapper">
            <div class="about-image">
                <img src="{{ asset('images/demo/cabinet-avocats/office.jpg') }}" alt="Notre cabinet">
            </div>
            <div class="about-content">
                <span class="section-tag">Le Cabinet</span>
                <h2 class="section-title">Un cabinet à taille <span>humaine</span></h2>
                <p class="about-text">Fondé en 1995 par Maître Jean-Pierre Duval, notre cabinet a su préserver ses valeurs fondatrices tout en s'adaptant aux évolutions du droit. Notre équipe de 12 avocats vous offre une expertise pointue dans de nombreux domaines juridiques.</p>
                <p class="about-text">Nous privilégions une approche personnalisée de chaque dossier, en prenant le temps d'écouter et de comprendre vos besoins pour vous apporter les solutions les plus adaptées.</p>

                <div class="about-features">
                    <div class="about-feature">
                        <div class="about-feature-icon">
                            <svg fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z"/></svg>
                        </div>
                        <div>
                            <h4>Confidentialité</h4>
                            <p>Secret professionnel absolu</p>
                        </div>
                    </div>
                    <div class="about-feature">
                        <div class="about-feature-icon">
                            <svg fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                        </div>
                        <div>
                            <h4>Réactivité</h4>
                            <p>Réponse sous 24h</p>
                        </div>
                    </div>
                    <div class="about-feature">
                        <div class="about-feature-icon">
                            <svg fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0zm6 3a2 2 0 11-4 0 2 2 0 014 0zM7 10a2 2 0 11-4 0 2 2 0 014 0z"/></svg>
                        </div>
                        <div>
                            <h4>Proximité</h4>
                            <p>Interlocuteur dédié</p>
                        </div>
                    </div>
                    <div class="about-feature">
                        <div class="about-feature-icon">
                            <svg fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2"/></svg>
                        </div>
                        <div>
                            <h4>Transparence</h4>
                            <p>Honoraires clairs</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Expertise Section -->
    <section class="expertise-section" id="expertises">
        <div class="section-header">
            <span class="section-tag">Nos Expertises</span>
            <h2 class="section-title">Domaines d'<span>intervention</span></h2>
            <p class="section-desc">Notre cabinet intervient dans de nombreux domaines du droit pour vous accompagner efficacement.</p>
        </div>

        <div class="expertise-grid">
            <div class="expertise-card">
                <div class="expertise-icon">
                    <svg fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4"/></svg>
                </div>
                <h3 class="expertise-title">Droit des Affaires</h3>
                <p class="expertise-desc">Accompagnement des entreprises dans leur création, développement et restructuration.</p>
                <ul class="expertise-list">
                    <li>Création de société</li>
                    <li>Contrats commerciaux</li>
                    <li>Fusion-acquisition</li>
                    <li>Contentieux commercial</li>
                </ul>
            </div>

            <div class="expertise-card">
                <div class="expertise-icon">
                    <svg fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 13.255A23.931 23.931 0 0112 15c-3.183 0-6.22-.62-9-1.745M16 6V4a2 2 0 00-2-2h-4a2 2 0 00-2 2v2m4 6h.01M5 20h14a2 2 0 002-2V8a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"/></svg>
                </div>
                <h3 class="expertise-title">Droit du Travail</h3>
                <p class="expertise-desc">Défense des droits des salariés et conseil aux employeurs.</p>
                <ul class="expertise-list">
                    <li>Licenciement</li>
                    <li>Harcèlement</li>
                    <li>Négociation collective</li>
                    <li>Prud'hommes</li>
                </ul>
            </div>

            <div class="expertise-card">
                <div class="expertise-icon">
                    <svg fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6"/></svg>
                </div>
                <h3 class="expertise-title">Droit de la Famille</h3>
                <p class="expertise-desc">Accompagnement dans les moments importants de votre vie familiale.</p>
                <ul class="expertise-list">
                    <li>Divorce</li>
                    <li>Garde d'enfants</li>
                    <li>Pension alimentaire</li>
                    <li>Succession</li>
                </ul>
            </div>

            <div class="expertise-card">
                <div class="expertise-icon">
                    <svg fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 14v3m4-3v3m4-3v3M3 21h18M3 10h18M3 7l9-4 9 4M4 10h16v11H4V10z"/></svg>
                </div>
                <h3 class="expertise-title">Droit Immobilier</h3>
                <p class="expertise-desc">Conseil et contentieux en matière immobilière et construction.</p>
                <ul class="expertise-list">
                    <li>Vente immobilière</li>
                    <li>Bail commercial</li>
                    <li>Copropriété</li>
                    <li>Construction</li>
                </ul>
            </div>

            <div class="expertise-card">
                <div class="expertise-icon">
                    <svg fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V7m0 1v8m0 0v1m0-1c-1.11 0-2.08-.402-2.599-1M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                </div>
                <h3 class="expertise-title">Droit Fiscal</h3>
                <p class="expertise-desc">Optimisation et défense fiscale pour particuliers et entreprises.</p>
                <ul class="expertise-list">
                    <li>Contrôle fiscal</li>
                    <li>Optimisation fiscale</li>
                    <li>TVA</li>
                    <li>Impôts sur les sociétés</li>
                </ul>
            </div>

            <div class="expertise-card">
                <div class="expertise-icon">
                    <svg fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 6l3 1m0 0l-3 9a5.002 5.002 0 006.001 0M6 7l3 9M6 7l6-2m6 2l3-1m-3 1l-3 9a5.002 5.002 0 006.001 0M18 7l3 9m-3-9l-6-2m0-2v2m0 16V5m0 16H9m3 0h3"/></svg>
                </div>
                <h3 class="expertise-title">Droit Pénal</h3>
                <p class="expertise-desc">Défense de vos droits devant les juridictions pénales.</p>
                <ul class="expertise-list">
                    <li>Garde à vue</li>
                    <li>Mise en examen</li>
                    <li>Procès pénal</li>
                    <li>Appel</li>
                </ul>
            </div>
        </div>
    </section>

    <!-- Team Section -->
    <section class="team-section" id="equipe">
        <div class="section-header">
            <span class="section-tag">Notre Équipe</span>
            <h2 class="section-title">Des avocats <span>engagés</span></h2>
            <p class="section-desc">Une équipe pluridisciplinaire au service de vos intérêts.</p>
        </div>

        <div class="team-grid">
            <div class="team-card">
                <div class="team-photo">
                    <img src="{{ asset('images/demo/cabinet-avocats/team/1.jpg') }}" alt="Me. Jean-Pierre Duval">
                </div>
                <div class="team-info">
                    <h3 class="team-name">Me. Jean-Pierre Duval</h3>
                    <p class="team-role">Associé Fondateur</p>
                </div>
                <div class="team-social">
                    <a href="#"><svg viewBox="0 0 24 24"><path d="M19 0h-14c-2.761 0-5 2.239-5 5v14c0 2.761 2.239 5 5 5h14c2.762 0 5-2.239 5-5v-14c0-2.761-2.238-5-5-5zm-11 19h-3v-11h3v11zm-1.5-12.268c-.966 0-1.75-.79-1.75-1.764s.784-1.764 1.75-1.764 1.75.79 1.75 1.764-.783 1.764-1.75 1.764zm13.5 12.268h-3v-5.604c0-3.368-4-3.113-4 0v5.604h-3v-11h3v1.765c1.396-2.586 7-2.777 7 2.476v6.759z"/></svg></a>
                </div>
            </div>

            <div class="team-card">
                <div class="team-photo">
                    <img src="{{ asset('images/demo/cabinet-avocats/team/2.jpg') }}" alt="Me. Sophie Martin">
                </div>
                <div class="team-info">
                    <h3 class="team-name">Me. Sophie Martin</h3>
                    <p class="team-role">Associée - Droit du Travail</p>
                </div>
                <div class="team-social">
                    <a href="#"><svg viewBox="0 0 24 24"><path d="M19 0h-14c-2.761 0-5 2.239-5 5v14c0 2.761 2.239 5 5 5h14c2.762 0 5-2.239 5-5v-14c0-2.761-2.238-5-5-5zm-11 19h-3v-11h3v11zm-1.5-12.268c-.966 0-1.75-.79-1.75-1.764s.784-1.764 1.75-1.764 1.75.79 1.75 1.764-.783 1.764-1.75 1.764zm13.5 12.268h-3v-5.604c0-3.368-4-3.113-4 0v5.604h-3v-11h3v1.765c1.396-2.586 7-2.777 7 2.476v6.759z"/></svg></a>
                </div>
            </div>

            <div class="team-card">
                <div class="team-photo">
                    <img src="{{ asset('images/demo/cabinet-avocats/team/3.jpg') }}" alt="Me. Thomas Bernard">
                </div>
                <div class="team-info">
                    <h3 class="team-name">Me. Thomas Bernard</h3>
                    <p class="team-role">Associé - Droit des Affaires</p>
                </div>
                <div class="team-social">
                    <a href="#"><svg viewBox="0 0 24 24"><path d="M19 0h-14c-2.761 0-5 2.239-5 5v14c0 2.761 2.239 5 5 5h14c2.762 0 5-2.239 5-5v-14c0-2.761-2.238-5-5-5zm-11 19h-3v-11h3v11zm-1.5-12.268c-.966 0-1.75-.79-1.75-1.764s.784-1.764 1.75-1.764 1.75.79 1.75 1.764-.783 1.764-1.75 1.764zm13.5 12.268h-3v-5.604c0-3.368-4-3.113-4 0v5.604h-3v-11h3v1.765c1.396-2.586 7-2.777 7 2.476v6.759z"/></svg></a>
                </div>
            </div>

            <div class="team-card">
                <div class="team-photo">
                    <img src="{{ asset('images/demo/cabinet-avocats/team/4.jpg') }}" alt="Me. Claire Dubois">
                </div>
                <div class="team-info">
                    <h3 class="team-name">Me. Claire Dubois</h3>
                    <p class="team-role">Associée - Droit de la Famille</p>
                </div>
                <div class="team-social">
                    <a href="#"><svg viewBox="0 0 24 24"><path d="M19 0h-14c-2.761 0-5 2.239-5 5v14c0 2.761 2.239 5 5 5h14c2.762 0 5-2.239 5-5v-14c0-2.761-2.238-5-5-5zm-11 19h-3v-11h3v11zm-1.5-12.268c-.966 0-1.75-.79-1.75-1.764s.784-1.764 1.75-1.764 1.75.79 1.75 1.764-.783 1.764-1.75 1.764zm13.5 12.268h-3v-5.604c0-3.368-4-3.113-4 0v5.604h-3v-11h3v1.765c1.396-2.586 7-2.777 7 2.476v6.759z"/></svg></a>
                </div>
            </div>
        </div>
    </section>

    <!-- Values Section -->
    <section class="values-section">
        <div class="values-wrapper">
            <div class="values-header">
                <span class="section-tag">Nos Valeurs</span>
                <h2 class="section-title">Ce qui nous <span>guide</span></h2>
                <p class="section-desc">Des valeurs fortes qui fondent notre engagement auprès de nos clients.</p>
            </div>

            <div class="values-grid">
                <div class="value-card">
                    <div class="value-icon">
                        <svg fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z"/></svg>
                    </div>
                    <h3 class="value-title">Intégrité</h3>
                    <p class="value-desc">Nous agissons avec honnêteté et transparence dans toutes nos relations professionnelles.</p>
                </div>

                <div class="value-card">
                    <div class="value-icon">
                        <svg fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 10V3L4 14h7v7l9-11h-7z"/></svg>
                    </div>
                    <h3 class="value-title">Excellence</h3>
                    <p class="value-desc">Nous visons l'excellence dans chaque dossier pour obtenir les meilleurs résultats possibles.</p>
                </div>

                <div class="value-card">
                    <div class="value-icon">
                        <svg fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4.318 6.318a4.5 4.5 0 000 6.364L12 20.364l7.682-7.682a4.5 4.5 0 00-6.364-6.364L12 7.636l-1.318-1.318a4.5 4.5 0 00-6.364 0z"/></svg>
                    </div>
                    <h3 class="value-title">Engagement</h3>
                    <p class="value-desc">Nous nous engageons pleinement dans la défense de vos droits et de vos intérêts.</p>
                </div>
            </div>
        </div>
    </section>

    <!-- Testimonials Section -->
    <section class="testimonials-section" id="temoignages">
        <div class="section-header">
            <span class="section-tag">Témoignages</span>
            <h2 class="section-title">La parole à nos <span>clients</span></h2>
            <p class="section-desc">Découvrez les retours de ceux qui nous ont fait confiance.</p>
        </div>

        <div class="testimonials-grid">
            <div class="testimonial-card">
                <p class="testimonial-text">"Maître Duval m'a accompagné tout au long de ma procédure de divorce avec un professionnalisme remarquable. Son écoute et sa réactivité m'ont permis de traverser cette période difficile avec sérénité."</p>
                <div class="testimonial-author">
                    <img src="{{ asset('images/demo/cabinet-avocats/testimonials/1.jpg') }}" alt="Client" class="testimonial-avatar">
                    <div>
                        <div class="author-name">Marie L.</div>
                        <div class="author-info">Droit de la Famille</div>
                    </div>
                </div>
            </div>

            <div class="testimonial-card">
                <p class="testimonial-text">"Grâce à l'expertise de Maître Martin, j'ai obtenu gain de cause aux prud'hommes. Une avocate compétente qui maîtrise parfaitement le droit du travail. Je recommande vivement."</p>
                <div class="testimonial-author">
                    <img src="{{ asset('images/demo/cabinet-avocats/testimonials/2.jpg') }}" alt="Client" class="testimonial-avatar">
                    <div>
                        <div class="author-name">Pierre D.</div>
                        <div class="author-info">Droit du Travail</div>
                    </div>
                </div>
            </div>

            <div class="testimonial-card">
                <p class="testimonial-text">"Le cabinet Duval & Associés nous accompagne depuis la création de notre entreprise. Leur conseil en droit des affaires est précieux et nous permet d'avancer sereinement."</p>
                <div class="testimonial-author">
                    <img src="{{ asset('images/demo/cabinet-avocats/testimonials/3.jpg') }}" alt="Client" class="testimonial-avatar">
                    <div>
                        <div class="author-name">François M.</div>
                        <div class="author-info">Dirigeant de PME</div>
                    </div>
                </div>
            </div>

            <div class="testimonial-card">
                <p class="testimonial-text">"Une équipe disponible et à l'écoute. Maître Bernard a su défendre mes intérêts avec brio lors d'un litige commercial complexe. Résultat au-delà de mes espérances."</p>
                <div class="testimonial-author">
                    <img src="{{ asset('images/demo/cabinet-avocats/testimonials/4.jpg') }}" alt="Client" class="testimonial-avatar">
                    <div>
                        <div class="author-name">Isabelle R.</div>
                        <div class="author-info">Droit des Affaires</div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Contact Section -->
    <section class="contact-section" id="contact">
        <div class="contact-wrapper">
            <div class="contact-info">
                <span class="section-tag">Contact</span>
                <h2>Prenons <span>rendez-vous</span></h2>
                <p>Une question juridique ? Un litige à résoudre ? Contactez-nous pour une première consultation gratuite et sans engagement.</p>

                <div class="contact-details">
                    <div class="contact-item">
                        <div class="contact-icon">
                            <svg fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z"/><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z"/></svg>
                        </div>
                        <div class="contact-text">
                            <h4>Adresse</h4>
                            <p>45 Avenue des Champs-Élysées, 75008 Paris</p>
                        </div>
                    </div>
                    <div class="contact-item">
                        <div class="contact-icon">
                            <svg fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 5a2 2 0 012-2h3.28a1 1 0 01.948.684l1.498 4.493a1 1 0 01-.502 1.21l-2.257 1.13a11.042 11.042 0 005.516 5.516l1.13-2.257a1 1 0 011.21-.502l4.493 1.498a1 1 0 01.684.949V19a2 2 0 01-2 2h-1C9.716 21 3 14.284 3 6V5z"/></svg>
                        </div>
                        <div class="contact-text">
                            <h4>Téléphone</h4>
                            <p>01 42 56 78 90</p>
                        </div>
                    </div>
                    <div class="contact-item">
                        <div class="contact-icon">
                            <svg fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"/></svg>
                        </div>
                        <div class="contact-text">
                            <h4>Email</h4>
                            <p>contact@duval-avocats.fr</p>
                        </div>
                    </div>
                    <div class="contact-item">
                        <div class="contact-icon">
                            <svg fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                        </div>
                        <div class="contact-text">
                            <h4>Horaires</h4>
                            <p>Lun - Ven : 9h00 - 19h00</p>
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
                        <input type="tel" placeholder="01 XX XX XX XX">
                    </div>
                </div>
                <div class="form-group">
                    <label>Domaine juridique</label>
                    <select required>
                        <option value="">Sélectionnez un domaine</option>
                        <option value="affaires">Droit des Affaires</option>
                        <option value="travail">Droit du Travail</option>
                        <option value="famille">Droit de la Famille</option>
                        <option value="immobilier">Droit Immobilier</option>
                        <option value="fiscal">Droit Fiscal</option>
                        <option value="penal">Droit Pénal</option>
                        <option value="autre">Autre</option>
                    </select>
                </div>
                <div class="form-group">
                    <label>Décrivez votre situation</label>
                    <textarea placeholder="Décrivez brièvement votre problématique juridique..."></textarea>
                </div>
                <button type="submit" class="form-submit">Demander une consultation</button>
            </form>
        </div>
    </section>

    <!-- Footer -->
    <footer>
        <div class="footer-content">
            <div class="footer-brand">
                <a href="#" class="logo">
                    <div class="logo-icon"></div>
                    <span class="logo-text">Duval <span>&</span> Associés</span>
                </a>
                <p>Cabinet d'avocats depuis 1995. Nous mettons notre expertise et notre engagement au service de vos droits.</p>
                <div class="footer-social">
                    <a href="#"><svg viewBox="0 0 24 24"><path d="M19 0h-14c-2.761 0-5 2.239-5 5v14c0 2.761 2.239 5 5 5h14c2.762 0 5-2.239 5-5v-14c0-2.761-2.238-5-5-5zm-11 19h-3v-11h3v11zm-1.5-12.268c-.966 0-1.75-.79-1.75-1.764s.784-1.764 1.75-1.764 1.75.79 1.75 1.764-.783 1.764-1.75 1.764zm13.5 12.268h-3v-5.604c0-3.368-4-3.113-4 0v5.604h-3v-11h3v1.765c1.396-2.586 7-2.777 7 2.476v6.759z"/></svg></a>
                </div>
            </div>
            <div class="footer-column">
                <h4>Expertises</h4>
                <ul>
                    <li><a href="#">Droit des Affaires</a></li>
                    <li><a href="#">Droit du Travail</a></li>
                    <li><a href="#">Droit de la Famille</a></li>
                    <li><a href="#">Droit Immobilier</a></li>
                    <li><a href="#">Droit Fiscal</a></li>
                </ul>
            </div>
            <div class="footer-column">
                <h4>Le Cabinet</h4>
                <ul>
                    <li><a href="#">Notre histoire</a></li>
                    <li><a href="#">L'équipe</a></li>
                    <li><a href="#">Nos valeurs</a></li>
                    <li><a href="#">Actualités</a></li>
                </ul>
            </div>
            <div class="footer-column">
                <h4>Contact</h4>
                <ul>
                    <li><a href="#">45 Av. Champs-Élysées</a></li>
                    <li><a href="#">75008 Paris</a></li>
                    <li><a href="#">01 42 56 78 90</a></li>
                    <li><a href="#">contact@duval-avocats.fr</a></li>
                </ul>
            </div>
        </div>
        <div class="footer-bottom">
            <p>&copy; 2024 Duval & Associés. Tous droits réservés.</p>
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

        gsap.utils.toArray('.expertise-card').forEach((card, i) => {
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

        gsap.utils.toArray('.value-card').forEach((card, i) => {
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
                btn.style.background = '#059669';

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
