<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>BLOOM - Atelier Floral</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Playfair+Display:ital,wght@0,400;0,500;0,600;1,400;1,500&family=DM+Sans:wght@300;400;500&display=swap" rel="stylesheet">
    <script src="https://cdnjs.cloudflare.com/ajax/libs/gsap/3.12.2/gsap.min.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/gsap/3.12.2/ScrollTrigger.min.js"></script>
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        :root {
            --cream: #F8F5F0;
            --blush: #E8DDD4;
            --rose: #C4A484;
            --sage: #8B9A7D;
            --forest: #4A5D4C;
            --charcoal: #2D2D2D;
            --white: #FFFFFF;
        }

        html {
            scroll-behavior: smooth;
        }

        body {
            font-family: 'DM Sans', sans-serif;
            background: var(--cream);
            color: var(--charcoal);
            overflow-x: hidden;
            cursor: none;
        }

        /* PRELOADER */
        .preloader {
            position: fixed;
            inset: 0;
            background: var(--forest);
            z-index: 9999;
            display: flex;
            flex-direction: column;
            align-items: center;
            justify-content: center;
            overflow: hidden;
        }

        .preloader-text {
            display: flex;
            overflow: hidden;
        }

        .preloader-letter {
            font-family: 'Playfair Display', serif;
            font-size: clamp(4rem, 15vw, 12rem);
            font-weight: 400;
            color: var(--cream);
            transform: translateY(100%);
            opacity: 0;
        }

        .preloader-petal {
            position: absolute;
            width: 20px;
            height: 30px;
            background: linear-gradient(135deg, var(--rose), var(--blush));
            border-radius: 50% 50% 50% 50% / 60% 60% 40% 40%;
            opacity: 0;
        }

        .preloader-tagline {
            font-size: 0.8rem;
            letter-spacing: 0.4em;
            text-transform: uppercase;
            color: var(--sage);
            margin-top: 2rem;
            opacity: 0;
        }

        /* Custom Cursor */
        .cursor {
            width: 12px;
            height: 12px;
            background: var(--forest);
            border-radius: 50%;
            position: fixed;
            pointer-events: none;
            z-index: 9999;
            mix-blend-mode: difference;
            transform: translate(-50%, -50%);
        }

        .cursor-follower {
            width: 40px;
            height: 40px;
            border: 1px solid var(--forest);
            border-radius: 50%;
            position: fixed;
            pointer-events: none;
            z-index: 9998;
            transform: translate(-50%, -50%);
            transition: width 0.3s, height 0.3s, background 0.3s;
        }

        .cursor-follower.active {
            width: 70px;
            height: 70px;
            background: rgba(74, 93, 76, 0.1);
        }

        /* Noise Overlay */
        .noise {
            position: fixed;
            inset: 0;
            pointer-events: none;
            z-index: 9997;
            opacity: 0.03;
            background-image: url("data:image/svg+xml,%3Csvg viewBox='0 0 256 256' xmlns='http://www.w3.org/2000/svg'%3E%3Cfilter id='noise'%3E%3CfeTurbulence type='fractalNoise' baseFrequency='0.9' numOctaves='4' stitchTiles='stitch'/%3E%3C/filter%3E%3Crect width='100%25' height='100%25' filter='url(%23noise)'/%3E%3C/svg%3E");
        }

        /* Header */
        .header {
            position: fixed;
            top: 0;
            left: 0;
            right: 0;
            z-index: 100;
            padding: 2rem 4rem;
            display: flex;
            justify-content: space-between;
            align-items: center;
        }

        .logo {
            font-family: 'Playfair Display', serif;
            font-size: 1.5rem;
            font-weight: 500;
            color: var(--charcoal);
            text-decoration: none;
            letter-spacing: 0.3em;
            opacity: 0;
            transform: translateY(-20px);
        }

        .nav-links {
            display: flex;
            gap: 3rem;
        }

        .nav-links a {
            font-size: 0.8rem;
            letter-spacing: 0.15em;
            text-transform: uppercase;
            color: var(--charcoal);
            text-decoration: none;
            position: relative;
            opacity: 0;
            transform: translateY(-20px);
        }

        .nav-links a::after {
            content: '';
            position: absolute;
            bottom: -5px;
            left: 0;
            width: 0;
            height: 1px;
            background: var(--forest);
            transition: width 0.4s cubic-bezier(0.23, 1, 0.32, 1);
        }

        .nav-links a:hover::after {
            width: 100%;
        }

        .menu-btn {
            display: none;
            flex-direction: column;
            gap: 5px;
            cursor: pointer;
            padding: 10px;
            background: none;
            border: none;
        }

        .menu-btn span {
            width: 25px;
            height: 1px;
            background: var(--charcoal);
        }

        /* Hero - Editorial Style */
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
            padding: 8rem 4rem 4rem 8rem;
            position: relative;
        }

        .hero-number {
            position: absolute;
            top: 8rem;
            left: 4rem;
            font-family: 'Playfair Display', serif;
            font-size: 12rem;
            font-weight: 400;
            color: var(--blush);
            line-height: 1;
            opacity: 0;
            transform: scale(0.5);
        }

        .hero-title {
            font-family: 'Playfair Display', serif;
            font-size: clamp(4rem, 8vw, 8rem);
            font-weight: 400;
            line-height: 0.95;
            margin-bottom: 2rem;
            position: relative;
            z-index: 2;
            overflow: hidden;
        }

        .hero-title .line {
            display: block;
            overflow: hidden;
        }

        .hero-title .line span {
            display: inline-block;
            transform: translateY(100%);
        }

        .hero-title em {
            font-style: italic;
            color: var(--sage);
        }

        .hero-subtitle {
            font-size: 1rem;
            line-height: 1.8;
            color: var(--charcoal);
            opacity: 0;
            max-width: 400px;
            margin-bottom: 3rem;
            transform: translateY(30px);
        }

        .hero-cta {
            display: inline-flex;
            align-items: center;
            gap: 1rem;
            font-size: 0.8rem;
            letter-spacing: 0.2em;
            text-transform: uppercase;
            color: var(--charcoal);
            text-decoration: none;
            padding: 1rem 0;
            border-bottom: 1px solid var(--charcoal);
            transition: all 0.4s cubic-bezier(0.23, 1, 0.32, 1);
            opacity: 0;
            transform: translateY(20px);
        }

        .hero-cta .arrow {
            transition: transform 0.4s;
        }

        .hero-cta:hover {
            padding-left: 1rem;
            border-color: var(--forest);
            color: var(--forest);
        }

        .hero-cta:hover .arrow {
            transform: translateX(5px);
        }

        .hero-right {
            position: relative;
            overflow: hidden;
        }

        .hero-image-wrapper {
            position: absolute;
            inset: 0;
            overflow: hidden;
        }

        .hero-image {
            width: 100%;
            height: 100%;
            object-fit: cover;
            transform: scale(1.3);
            filter: brightness(0);
        }

        .hero-image-overlay {
            position: absolute;
            inset: 0;
            background: linear-gradient(to right, var(--cream) 0%, transparent 30%);
        }

        .hero-scroll {
            position: absolute;
            bottom: 4rem;
            left: 4rem;
            display: flex;
            align-items: center;
            gap: 1rem;
            font-size: 0.7rem;
            letter-spacing: 0.2em;
            text-transform: uppercase;
            color: var(--charcoal);
            opacity: 0;
        }

        .hero-scroll-line {
            width: 60px;
            height: 1px;
            background: var(--charcoal);
            position: relative;
            overflow: hidden;
        }

        .hero-scroll-line::after {
            content: '';
            position: absolute;
            top: 0;
            left: -100%;
            width: 100%;
            height: 100%;
            background: var(--forest);
            animation: scrollLine 2s infinite;
        }

        @keyframes scrollLine {
            0% { left: -100%; }
            100% { left: 100%; }
        }

        /* Marquee */
        .marquee {
            padding: 3rem 0;
            background: var(--forest);
            overflow: hidden;
        }

        .marquee-track {
            display: flex;
            animation: marquee 30s linear infinite;
        }

        .marquee-item {
            flex-shrink: 0;
            display: flex;
            align-items: center;
            gap: 4rem;
            padding: 0 4rem;
        }

        .marquee-text {
            font-family: 'Playfair Display', serif;
            font-size: 1.5rem;
            font-style: italic;
            color: var(--cream);
            white-space: nowrap;
        }

        .marquee-dot {
            width: 6px;
            height: 6px;
            background: var(--sage);
            border-radius: 50%;
        }

        @keyframes marquee {
            0% { transform: translateX(0); }
            100% { transform: translateX(-50%); }
        }

        /* Collections - Staggered Grid */
        .collections {
            padding: 10rem 4rem;
            background: var(--cream);
        }

        .section-header {
            display: flex;
            justify-content: space-between;
            align-items: flex-end;
            margin-bottom: 5rem;
        }

        .section-title {
            font-family: 'Playfair Display', serif;
            font-size: clamp(2.5rem, 5vw, 4rem);
            font-weight: 400;
            line-height: 1.1;
            overflow: hidden;
        }

        .section-title .word {
            display: inline-block;
            transform: translateY(100%);
            opacity: 0;
        }

        .section-title em {
            font-style: italic;
            color: var(--sage);
        }

        .section-link {
            font-size: 0.75rem;
            letter-spacing: 0.15em;
            text-transform: uppercase;
            color: var(--charcoal);
            text-decoration: none;
            display: flex;
            align-items: center;
            gap: 1rem;
            opacity: 0;
            transform: translateX(20px);
        }

        .section-link span {
            width: 30px;
            height: 1px;
            background: var(--charcoal);
            transition: width 0.4s cubic-bezier(0.23, 1, 0.32, 1);
        }

        .section-link:hover span {
            width: 50px;
        }

        .collections-grid {
            display: grid;
            grid-template-columns: repeat(12, 1fr);
            gap: 2rem;
        }

        .collection-item {
            position: relative;
            overflow: hidden;
            opacity: 0;
            transform: translateY(80px) rotate(2deg);
        }

        .collection-item:nth-child(1) {
            grid-column: 1 / 5;
            grid-row: 1 / 3;
        }

        .collection-item:nth-child(2) {
            grid-column: 5 / 9;
            grid-row: 1 / 2;
            margin-top: 4rem;
        }

        .collection-item:nth-child(3) {
            grid-column: 9 / 13;
            grid-row: 1 / 2;
        }

        .collection-item:nth-child(4) {
            grid-column: 5 / 8;
            grid-row: 2 / 3;
        }

        .collection-item:nth-child(5) {
            grid-column: 8 / 13;
            grid-row: 2 / 3;
            margin-top: -4rem;
        }

        .collection-image {
            aspect-ratio: 3/4;
            overflow: hidden;
            margin-bottom: 1.5rem;
            position: relative;
        }

        .collection-image img {
            width: 100%;
            height: 100%;
            object-fit: cover;
            transition: transform 0.8s cubic-bezier(0.4, 0, 0.2, 1);
            filter: grayscale(20%);
            transform: scale(1.1);
        }

        .collection-image::after {
            content: '';
            position: absolute;
            inset: 0;
            background: linear-gradient(to top, rgba(0,0,0,0.3), transparent);
            opacity: 0;
            transition: opacity 0.4s;
        }

        .collection-item:hover .collection-image img {
            transform: scale(1);
            filter: grayscale(0%);
        }

        .collection-item:hover .collection-image::after {
            opacity: 1;
        }

        .collection-info {
            display: flex;
            justify-content: space-between;
            align-items: flex-start;
        }

        .collection-name {
            font-family: 'Playfair Display', serif;
            font-size: 1.25rem;
            font-weight: 400;
            margin-bottom: 0.25rem;
        }

        .collection-type {
            font-size: 0.7rem;
            letter-spacing: 0.15em;
            text-transform: uppercase;
            color: var(--sage);
        }

        .collection-price {
            font-family: 'Playfair Display', serif;
            font-size: 1.25rem;
            opacity: 0;
            transform: translateX(20px);
            transition: all 0.4s;
        }

        .collection-item:hover .collection-price {
            opacity: 1;
            transform: translateX(0);
        }

        /* Story Section */
        .story {
            display: grid;
            grid-template-columns: 1fr 1fr;
            min-height: 100vh;
        }

        .story-image {
            position: relative;
            overflow: hidden;
        }

        .story-image img {
            width: 100%;
            height: 100%;
            object-fit: cover;
            transform: scale(1.1);
        }

        .story-content {
            background: var(--blush);
            padding: 8rem;
            display: flex;
            flex-direction: column;
            justify-content: center;
        }

        .story-tag {
            font-size: 0.7rem;
            letter-spacing: 0.3em;
            text-transform: uppercase;
            color: var(--sage);
            margin-bottom: 2rem;
            opacity: 0;
            transform: translateY(20px);
        }

        .story-title {
            font-family: 'Playfair Display', serif;
            font-size: clamp(2rem, 4vw, 3.5rem);
            font-weight: 400;
            line-height: 1.2;
            margin-bottom: 2rem;
            overflow: hidden;
        }

        .story-title .line {
            display: block;
            overflow: hidden;
        }

        .story-title .line span {
            display: inline-block;
            transform: translateY(100%);
        }

        .story-text {
            font-size: 1rem;
            line-height: 2;
            color: var(--charcoal);
            opacity: 0;
            margin-bottom: 3rem;
            max-width: 450px;
        }

        .story-features {
            display: flex;
            gap: 4rem;
        }

        .story-feature {
            text-align: center;
            opacity: 0;
            transform: translateY(30px);
        }

        .story-feature-value {
            font-family: 'Playfair Display', serif;
            font-size: 3.5rem;
            color: var(--forest);
            line-height: 1;
            transform: scale(0);
        }

        .story-feature-label {
            font-size: 0.7rem;
            letter-spacing: 0.15em;
            text-transform: uppercase;
            color: var(--charcoal);
            opacity: 0.6;
            margin-top: 0.5rem;
        }

        /* Services */
        .services {
            padding: 10rem 4rem;
            background: var(--forest);
            color: var(--cream);
            position: relative;
            overflow: hidden;
        }

        .services-bg-text {
            position: absolute;
            top: 50%;
            left: 50%;
            transform: translate(-50%, -50%);
            font-family: 'Playfair Display', serif;
            font-size: 20vw;
            color: rgba(248, 245, 240, 0.03);
            white-space: nowrap;
            pointer-events: none;
        }

        .services .section-title {
            color: var(--cream);
            margin-bottom: 5rem;
        }

        .services .section-title em {
            color: var(--sage);
        }

        .services-list {
            display: flex;
            flex-direction: column;
        }

        .service-item {
            display: grid;
            grid-template-columns: 100px 1fr auto;
            gap: 4rem;
            padding: 3rem 0;
            border-top: 1px solid rgba(248, 245, 240, 0.1);
            align-items: center;
            cursor: pointer;
            transition: all 0.4s cubic-bezier(0.23, 1, 0.32, 1);
            opacity: 0;
            transform: translateX(-50px);
        }

        .service-item:last-child {
            border-bottom: 1px solid rgba(248, 245, 240, 0.1);
        }

        .service-item:hover {
            padding-left: 2rem;
            background: rgba(248, 245, 240, 0.03);
        }

        .service-number {
            font-family: 'Playfair Display', serif;
            font-size: 1rem;
            color: var(--sage);
            transform: scale(0);
        }

        .service-name {
            font-family: 'Playfair Display', serif;
            font-size: 2rem;
            font-weight: 400;
        }

        .service-arrow {
            font-size: 1.5rem;
            opacity: 0;
            transform: translateX(-20px);
            transition: all 0.4s cubic-bezier(0.23, 1, 0.32, 1);
        }

        .service-item:hover .service-arrow {
            opacity: 1;
            transform: translateX(0);
        }

        /* Gallery */
        .gallery {
            padding: 10rem 0;
            background: var(--cream);
            overflow: hidden;
        }

        .gallery-header {
            padding: 0 4rem;
            margin-bottom: 4rem;
        }

        .gallery-track {
            display: flex;
            gap: 2rem;
            padding: 0 4rem;
            cursor: grab;
        }

        .gallery-track:active {
            cursor: grabbing;
        }

        .gallery-item {
            flex: 0 0 auto;
            width: 400px;
            opacity: 0;
            transform: translateY(60px) rotate(3deg);
        }

        .gallery-item-image {
            aspect-ratio: 4/5;
            overflow: hidden;
            margin-bottom: 1rem;
            position: relative;
        }

        .gallery-item-image img {
            width: 100%;
            height: 100%;
            object-fit: cover;
            transition: transform 0.8s cubic-bezier(0.23, 1, 0.32, 1);
            filter: grayscale(30%);
        }

        .gallery-item:hover .gallery-item-image img {
            transform: scale(1.08);
            filter: grayscale(0%);
        }

        .gallery-item-caption {
            font-family: 'Playfair Display', serif;
            font-size: 1rem;
            font-style: italic;
            color: var(--charcoal);
            opacity: 0.7;
        }

        /* Contact */
        .contact {
            display: grid;
            grid-template-columns: 1fr 1fr;
            min-height: 100vh;
        }

        .contact-visual {
            background: var(--blush);
            position: relative;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 4rem;
            overflow: hidden;
        }

        .contact-visual-text {
            font-family: 'Playfair Display', serif;
            font-size: clamp(4rem, 10vw, 10rem);
            font-weight: 400;
            line-height: 0.9;
            color: var(--cream);
            text-align: center;
            opacity: 0;
            transform: scale(0.8);
        }

        .contact-visual-text em {
            font-style: italic;
            display: block;
        }

        .contact-form-section {
            background: var(--cream);
            padding: 8rem 4rem;
            display: flex;
            flex-direction: column;
            justify-content: center;
        }

        .contact-tag {
            font-size: 0.7rem;
            letter-spacing: 0.3em;
            text-transform: uppercase;
            color: var(--sage);
            margin-bottom: 2rem;
            opacity: 0;
            transform: translateY(20px);
        }

        .contact-title {
            font-family: 'Playfair Display', serif;
            font-size: 2.5rem;
            font-weight: 400;
            margin-bottom: 3rem;
            overflow: hidden;
        }

        .contact-title span {
            display: inline-block;
            transform: translateY(100%);
        }

        .contact-form {
            max-width: 500px;
        }

        .form-group {
            margin-bottom: 2rem;
            opacity: 0;
            transform: translateY(30px);
        }

        .form-label {
            display: block;
            font-size: 0.7rem;
            letter-spacing: 0.15em;
            text-transform: uppercase;
            color: var(--charcoal);
            opacity: 0.6;
            margin-bottom: 0.75rem;
        }

        .form-input,
        .form-select,
        .form-textarea {
            width: 100%;
            padding: 1rem 0;
            font-family: 'DM Sans', sans-serif;
            font-size: 1rem;
            color: var(--charcoal);
            background: transparent;
            border: none;
            border-bottom: 1px solid var(--blush);
            transition: border-color 0.4s cubic-bezier(0.23, 1, 0.32, 1);
        }

        .form-input:focus,
        .form-select:focus,
        .form-textarea:focus {
            outline: none;
            border-color: var(--forest);
        }

        .form-textarea {
            min-height: 100px;
            resize: none;
        }

        .form-row {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 2rem;
        }

        .form-submit {
            margin-top: 2rem;
            padding: 1.25rem 3rem;
            font-family: 'DM Sans', sans-serif;
            font-size: 0.8rem;
            letter-spacing: 0.15em;
            text-transform: uppercase;
            background: var(--forest);
            color: var(--cream);
            border: none;
            cursor: pointer;
            position: relative;
            overflow: hidden;
            opacity: 0;
            transform: translateY(20px);
        }

        .form-submit::before {
            content: '';
            position: absolute;
            inset: 0;
            background: var(--charcoal);
            transform: translateX(-100%);
            transition: transform 0.4s cubic-bezier(0.23, 1, 0.32, 1);
        }

        .form-submit:hover::before {
            transform: translateX(0);
        }

        .form-submit span {
            position: relative;
            z-index: 1;
        }

        /* Footer */
        .footer {
            padding: 6rem 4rem 3rem;
            background: var(--charcoal);
            color: var(--cream);
        }

        .footer-top {
            display: grid;
            grid-template-columns: 2fr 1fr 1fr 1fr;
            gap: 4rem;
            margin-bottom: 4rem;
        }

        .footer-brand {
            max-width: 300px;
        }

        .footer-logo {
            font-family: 'Playfair Display', serif;
            font-size: 1.5rem;
            letter-spacing: 0.3em;
            margin-bottom: 1.5rem;
        }

        .footer-desc {
            font-size: 0.9rem;
            line-height: 1.8;
            opacity: 0.6;
        }

        .footer-title {
            font-family: 'Playfair Display', serif;
            font-size: 1rem;
            margin-bottom: 1.5rem;
        }

        .footer-links {
            display: flex;
            flex-direction: column;
            gap: 0.75rem;
        }

        .footer-links a {
            font-size: 0.85rem;
            color: var(--cream);
            opacity: 0.6;
            text-decoration: none;
            transition: opacity 0.3s;
        }

        .footer-links a:hover {
            opacity: 1;
        }

        .footer-bottom {
            padding-top: 3rem;
            border-top: 1px solid rgba(248, 245, 240, 0.1);
            display: flex;
            justify-content: space-between;
            align-items: center;
        }

        .footer-copy {
            font-size: 0.75rem;
            opacity: 0.4;
        }

        .footer-social {
            display: flex;
            gap: 2rem;
        }

        .footer-social a {
            font-size: 0.75rem;
            letter-spacing: 0.1em;
            text-transform: uppercase;
            color: var(--cream);
            opacity: 0.6;
            text-decoration: none;
            transition: opacity 0.3s;
        }

        .footer-social a:hover {
            opacity: 1;
        }

        /* Demo Badge */
        .demo-badge {
            position: fixed;
            bottom: 2rem;
            right: 2rem;
            padding: 1rem 1.5rem;
            background: var(--white);
            text-decoration: none;
            display: flex;
            align-items: center;
            gap: 0.75rem;
            z-index: 100;
            transform: translateY(100px);
        }

        .demo-badge-dot {
            width: 6px;
            height: 6px;
            background: var(--forest);
            border-radius: 50%;
            animation: pulse 2s infinite;
        }

        @keyframes pulse {
            0%, 100% { opacity: 1; transform: scale(1); }
            50% { opacity: 0.5; transform: scale(0.8); }
        }

        .demo-badge-text {
            font-size: 0.7rem;
            letter-spacing: 0.1em;
            text-transform: uppercase;
            color: var(--charcoal);
            opacity: 0.7;
        }

        .demo-badge-text strong {
            opacity: 1;
        }

        /* Responsive */
        @media (max-width: 1024px) {
            body {
                cursor: auto;
            }

            .cursor, .cursor-follower {
                display: none;
            }

            .header {
                padding: 1.5rem 2rem;
            }

            .nav-links {
                display: none;
            }

            .menu-btn {
                display: flex;
            }

            .hero {
                grid-template-columns: 1fr;
            }

            .hero-left {
                padding: 8rem 2rem 4rem;
                order: 2;
            }

            .hero-right {
                height: 50vh;
                order: 1;
            }

            .hero-number {
                display: none;
            }

            .collections {
                padding: 6rem 2rem;
            }

            .collections-grid {
                grid-template-columns: 1fr 1fr;
                gap: 2rem;
            }

            .collection-item:nth-child(n) {
                grid-column: auto;
                grid-row: auto;
                margin: 0;
            }

            .collection-price {
                opacity: 1;
                transform: none;
            }

            .story {
                grid-template-columns: 1fr;
            }

            .story-image {
                height: 50vh;
            }

            .story-content {
                padding: 4rem 2rem;
            }

            .services {
                padding: 6rem 2rem;
            }

            .service-item {
                grid-template-columns: 60px 1fr auto;
                gap: 2rem;
            }

            .gallery-header {
                padding: 0 2rem;
            }

            .gallery-track {
                padding: 0 2rem;
            }

            .gallery-item {
                width: 300px;
            }

            .contact {
                grid-template-columns: 1fr;
            }

            .contact-visual {
                min-height: 40vh;
            }

            .contact-form-section {
                padding: 4rem 2rem;
            }

            .footer {
                padding: 4rem 2rem 2rem;
            }

            .footer-top {
                grid-template-columns: 1fr 1fr;
                gap: 3rem;
            }

            .demo-badge {
                bottom: 1rem;
                right: 1rem;
                left: 1rem;
                justify-content: center;
            }
        }

        @media (max-width: 640px) {
            .hero-title {
                font-size: 3rem;
            }

            .collection-item:nth-child(n) {
                grid-column: 1 / -1;
            }

            .story-features {
                flex-direction: column;
                gap: 2rem;
            }

            .service-item {
                grid-template-columns: 1fr;
                gap: 0.5rem;
            }

            .service-number {
                font-size: 0.8rem;
            }

            .service-name {
                font-size: 1.5rem;
            }

            .form-row {
                grid-template-columns: 1fr;
            }

            .footer-top {
                grid-template-columns: 1fr;
            }

            .footer-bottom {
                flex-direction: column;
                gap: 1rem;
                text-align: center;
            }
        }
    </style>
</head>
<body>
    <!-- PRELOADER -->
    <div class="preloader">
        <div class="preloader-petal" style="top: 20%; left: 30%;"></div>
        <div class="preloader-petal" style="top: 40%; left: 70%;"></div>
        <div class="preloader-petal" style="top: 60%; left: 25%;"></div>
        <div class="preloader-petal" style="top: 30%; left: 80%;"></div>
        <div class="preloader-petal" style="top: 70%; left: 60%;"></div>
        <div class="preloader-text">
            <span class="preloader-letter">B</span>
            <span class="preloader-letter">L</span>
            <span class="preloader-letter">O</span>
            <span class="preloader-letter">O</span>
            <span class="preloader-letter">M</span>
        </div>
        <span class="preloader-tagline">Atelier Floral</span>
    </div>

    <!-- Custom Cursor -->
    <div class="cursor"></div>
    <div class="cursor-follower"></div>
    <div class="noise"></div>

    <!-- Header -->
    <header class="header">
        <a href="#" class="logo">BLOOM</a>
        <nav class="nav-links">
            <a href="#collections">Collections</a>
            <a href="#story">Notre Histoire</a>
            <a href="#services">Services</a>
            <a href="#contact">Contact</a>
        </nav>
        <button class="menu-btn" aria-label="Menu">
            <span></span>
            <span></span>
        </button>
    </header>

    <!-- Hero -->
    <section class="hero">
        <div class="hero-left">
            <span class="hero-number">01</span>
            <h1 class="hero-title">
                <span class="line"><span>L'art de la</span></span>
                <span class="line"><span><em>nature</em></span></span>
            </h1>
            <p class="hero-subtitle">
                Chaque composition est une oeuvre ephemere,
                creee avec passion pour sublimer vos moments les plus precieux.
            </p>
            <a href="#collections" class="hero-cta">
                Decouvrir nos creations
                <span class="arrow"></span>
            </a>
            <div class="hero-scroll">
                <div class="hero-scroll-line"></div>
                <span>Scroll</span>
            </div>
        </div>
        <div class="hero-right">
            <div class="hero-image-wrapper">
                <img src="https://images.unsplash.com/photo-1487530811176-3780de880c2d?w=1200&auto=format&fit=crop&q=80" alt="Bouquet floral" class="hero-image">
            </div>
            <div class="hero-image-overlay"></div>
        </div>
    </section>

    <!-- Marquee -->
    <div class="marquee">
        <div class="marquee-track">
            <div class="marquee-item">
                <span class="marquee-text">Bouquets sur mesure</span>
                <span class="marquee-dot"></span>
                <span class="marquee-text">Mariages</span>
                <span class="marquee-dot"></span>
                <span class="marquee-text">Evenements</span>
                <span class="marquee-dot"></span>
                <span class="marquee-text">Livraison Paris</span>
                <span class="marquee-dot"></span>
            </div>
            <div class="marquee-item">
                <span class="marquee-text">Bouquets sur mesure</span>
                <span class="marquee-dot"></span>
                <span class="marquee-text">Mariages</span>
                <span class="marquee-dot"></span>
                <span class="marquee-text">Evenements</span>
                <span class="marquee-dot"></span>
                <span class="marquee-text">Livraison Paris</span>
                <span class="marquee-dot"></span>
            </div>
        </div>
    </div>

    <!-- Collections -->
    <section class="collections" id="collections">
        <div class="section-header">
            <h2 class="section-title">
                <span class="word">Nos</span>
                <span class="word"><em>Collections</em></span>
            </h2>
            <a href="#" class="section-link">
                Voir tout
                <span></span>
            </a>
        </div>
        <div class="collections-grid">
            <div class="collection-item">
                <div class="collection-image">
                    <img src="https://images.unsplash.com/photo-1561181286-d3fee7d55364?w=600&auto=format&fit=crop&q=80" alt="Romance Eternelle">
                </div>
                <div class="collection-info">
                    <div>
                        <h3 class="collection-name">Romance Eternelle</h3>
                        <span class="collection-type">Bouquet signature</span>
                    </div>
                    <span class="collection-price">85</span>
                </div>
            </div>
            <div class="collection-item">
                <div class="collection-image">
                    <img src="https://images.unsplash.com/photo-1563241527-3004b7be0ffd?w=600&auto=format&fit=crop&q=80" alt="Jardin Sauvage">
                </div>
                <div class="collection-info">
                    <div>
                        <h3 class="collection-name">Jardin Sauvage</h3>
                        <span class="collection-type">Champetre</span>
                    </div>
                    <span class="collection-price">65</span>
                </div>
            </div>
            <div class="collection-item">
                <div class="collection-image">
                    <img src="https://images.unsplash.com/photo-1455659817273-f96807779a8a?w=600&auto=format&fit=crop&q=80" alt="Elegance Blanche">
                </div>
                <div class="collection-info">
                    <div>
                        <h3 class="collection-name">Elegance Blanche</h3>
                        <span class="collection-type">Raffine</span>
                    </div>
                    <span class="collection-price">95</span>
                </div>
            </div>
            <div class="collection-item">
                <div class="collection-image">
                    <img src="https://images.unsplash.com/photo-1490750967868-88aa4486c946?w=600&auto=format&fit=crop&q=80" alt="Douceur Pastel">
                </div>
                <div class="collection-info">
                    <div>
                        <h3 class="collection-name">Douceur Pastel</h3>
                        <span class="collection-type">Printanier</span>
                    </div>
                    <span class="collection-price">70</span>
                </div>
            </div>
            <div class="collection-item">
                <div class="collection-image">
                    <img src="https://images.unsplash.com/photo-1508610048659-a06b669e3321?w=600&auto=format&fit=crop&q=80" alt="Automne Dore">
                </div>
                <div class="collection-info">
                    <div>
                        <h3 class="collection-name">Automne Dore</h3>
                        <span class="collection-type">Saisonnier</span>
                    </div>
                    <span class="collection-price">75</span>
                </div>
            </div>
        </div>
    </section>

    <!-- Story -->
    <section class="story" id="story">
        <div class="story-image">
            <img src="https://images.unsplash.com/photo-1558618666-fcd25c85cd64?w=800&auto=format&fit=crop&q=80" alt="Notre atelier">
        </div>
        <div class="story-content">
            <span class="story-tag">Notre Histoire</span>
            <h2 class="story-title">
                <span class="line"><span>L'amour des fleurs,</span></span>
                <span class="line"><span>transmis de generation</span></span>
                <span class="line"><span>en generation</span></span>
            </h2>
            <p class="story-text">
                Depuis 2015, BLOOM est un havre de beaute niche au coeur de Paris.
                Chaque creation raconte une histoire, chaque bouquet est une oeuvre ephemere
                nee de notre passion et de notre savoir-faire artisanal.
            </p>
            <div class="story-features">
                <div class="story-feature">
                    <span class="story-feature-value">9</span>
                    <span class="story-feature-label">Annees d'experience</span>
                </div>
                <div class="story-feature">
                    <span class="story-feature-value">2k+</span>
                    <span class="story-feature-label">Mariages decores</span>
                </div>
                <div class="story-feature">
                    <span class="story-feature-value">100%</span>
                    <span class="story-feature-label">Fleurs fraiches</span>
                </div>
            </div>
        </div>
    </section>

    <!-- Services -->
    <section class="services" id="services">
        <div class="services-bg-text">BLOOM</div>
        <h2 class="section-title">
            <span class="word">Nos</span>
            <span class="word"><em>Services</em></span>
        </h2>
        <div class="services-list">
            <div class="service-item">
                <span class="service-number">01</span>
                <h3 class="service-name">Bouquets sur mesure</h3>
                <span class="service-arrow"></span>
            </div>
            <div class="service-item">
                <span class="service-number">02</span>
                <h3 class="service-name">Decoration mariage</h3>
                <span class="service-arrow"></span>
            </div>
            <div class="service-item">
                <span class="service-number">03</span>
                <h3 class="service-name">Evenements & Receptions</h3>
                <span class="service-arrow"></span>
            </div>
            <div class="service-item">
                <span class="service-number">04</span>
                <h3 class="service-name">Abonnement entreprise</h3>
                <span class="service-arrow"></span>
            </div>
            <div class="service-item">
                <span class="service-number">05</span>
                <h3 class="service-name">Livraison express Paris</h3>
                <span class="service-arrow"></span>
            </div>
        </div>
    </section>

    <!-- Gallery -->
    <section class="gallery">
        <div class="gallery-header">
            <h2 class="section-title">
                <span class="word">Notre</span>
                <span class="word"><em>Galerie</em></span>
            </h2>
        </div>
        <div class="gallery-track" id="galleryTrack">
            <div class="gallery-item">
                <div class="gallery-item-image">
                    <img src="https://images.unsplash.com/photo-1518882605630-8eb909b7e0db?w=500&auto=format&fit=crop&q=80" alt="Creation florale">
                </div>
                <span class="gallery-item-caption">Mariage champetre — Juin 2024</span>
            </div>
            <div class="gallery-item">
                <div class="gallery-item-image">
                    <img src="https://images.unsplash.com/photo-1519378058457-4c29a0a2efac?w=500&auto=format&fit=crop&q=80" alt="Roses de jardin">
                </div>
                <span class="gallery-item-caption">Collection Roses — Printemps</span>
            </div>
            <div class="gallery-item">
                <div class="gallery-item-image">
                    <img src="https://images.unsplash.com/photo-1522556189639-b150ed9c4330?w=500&auto=format&fit=crop&q=80" alt="Centre de table">
                </div>
                <span class="gallery-item-caption">Reception privee — Paris</span>
            </div>
            <div class="gallery-item">
                <div class="gallery-item-image">
                    <img src="https://images.unsplash.com/photo-1533616688419-b7a585564566?w=500&auto=format&fit=crop&q=80" alt="Atelier">
                </div>
                <span class="gallery-item-caption">Notre atelier — Marais</span>
            </div>
            <div class="gallery-item">
                <div class="gallery-item-image">
                    <img src="https://images.unsplash.com/photo-1544965850-6f8a66788f9b?w=500&auto=format&fit=crop&q=80" alt="Composition florale">
                </div>
                <span class="gallery-item-caption">Collection Automne — 2024</span>
            </div>
        </div>
    </section>

    <!-- Contact -->
    <section class="contact" id="contact">
        <div class="contact-visual">
            <h2 class="contact-visual-text">
                Creons<br><em>ensemble</em>
            </h2>
        </div>
        <div class="contact-form-section">
            <span class="contact-tag">Contact</span>
            <h3 class="contact-title"><span>Parlons de votre projet</span></h3>
            <form class="contact-form">
                <div class="form-row">
                    <div class="form-group">
                        <label class="form-label">Nom</label>
                        <input type="text" class="form-input" placeholder="Votre nom">
                    </div>
                    <div class="form-group">
                        <label class="form-label">Email</label>
                        <input type="email" class="form-input" placeholder="votre@email.com">
                    </div>
                </div>
                <div class="form-group">
                    <label class="form-label">Occasion</label>
                    <select class="form-select">
                        <option value="">Selectionner une occasion</option>
                        <option value="mariage">Mariage</option>
                        <option value="evenement">Evenement</option>
                        <option value="bouquet">Bouquet sur mesure</option>
                        <option value="entreprise">Abonnement entreprise</option>
                        <option value="autre">Autre</option>
                    </select>
                </div>
                <div class="form-group">
                    <label class="form-label">Message</label>
                    <textarea class="form-textarea" placeholder="Decrivez votre projet, vos envies..."></textarea>
                </div>
                <button type="submit" class="form-submit">
                    <span>Envoyer ma demande</span>
                </button>
            </form>
        </div>
    </section>

    <!-- Footer -->
    <footer class="footer">
        <div class="footer-top">
            <div class="footer-brand">
                <div class="footer-logo">BLOOM</div>
                <p class="footer-desc">
                    Atelier floral parisien. Des compositions uniques pour sublimer
                    tous vos moments, creees avec passion depuis 2015.
                </p>
            </div>
            <div>
                <h4 class="footer-title">Navigation</h4>
                <div class="footer-links">
                    <a href="#collections">Collections</a>
                    <a href="#story">Notre Histoire</a>
                    <a href="#services">Services</a>
                    <a href="#contact">Contact</a>
                </div>
            </div>
            <div>
                <h4 class="footer-title">Contact</h4>
                <div class="footer-links">
                    <a href="#">18 Rue des Fleurs</a>
                    <a href="#">75004 Paris</a>
                    <a href="#">01 42 XX XX XX</a>
                    <a href="#">contact@bloom.fr</a>
                </div>
            </div>
            <div>
                <h4 class="footer-title">Horaires</h4>
                <div class="footer-links">
                    <a href="#">Mar - Sam</a>
                    <a href="#">9h - 19h</a>
                    <a href="#">Dimanche</a>
                    <a href="#">9h - 13h</a>
                </div>
            </div>
        </div>
        <div class="footer-bottom">
            <span class="footer-copy">2024 BLOOM — Tous droits reserves</span>
            <div class="footer-social">
                <a href="#">Instagram</a>
                <a href="#">Pinterest</a>
                <a href="#">Facebook</a>
            </div>
        </div>
    </footer>

    <!-- Demo Badge -->
    <a href="{{ url('/') }}" class="demo-badge">
        <div class="demo-badge-dot"></div>
        <span class="demo-badge-text">Site demo par <strong>Soufiane Simmou</strong></span>
    </a>

    <script>
        gsap.registerPlugin(ScrollTrigger);

        // Preloader Animation
        const preloaderTl = gsap.timeline({
            onComplete: initPage
        });

        // Animate petals
        gsap.utils.toArray('.preloader-petal').forEach((petal, i) => {
            preloaderTl.to(petal, {
                opacity: 0.7,
                y: -100,
                x: (i % 2 === 0 ? 1 : -1) * 50,
                rotation: 360,
                duration: 2,
                ease: 'power2.out'
            }, i * 0.1);
        });

        preloaderTl
            .to('.preloader-letter', {
                y: 0,
                opacity: 1,
                duration: 1,
                stagger: 0.1,
                ease: 'back.out(1.7)'
            }, 0.3)
            .to('.preloader-tagline', {
                opacity: 1,
                duration: 0.8,
                ease: 'power2.out'
            }, '-=0.5')
            .to('.preloader', {
                yPercent: -100,
                duration: 1.2,
                ease: 'power4.inOut',
                delay: 0.5
            });

        function initPage() {
            // Custom Cursor
            const cursor = document.querySelector('.cursor');
            const follower = document.querySelector('.cursor-follower');
            let mouseX = 0, mouseY = 0;
            let cursorX = 0, cursorY = 0;
            let followerX = 0, followerY = 0;

            document.addEventListener('mousemove', (e) => {
                mouseX = e.clientX;
                mouseY = e.clientY;
            });

            gsap.ticker.add(() => {
                cursorX += (mouseX - cursorX) * 0.2;
                cursorY += (mouseY - cursorY) * 0.2;
                followerX += (mouseX - followerX) * 0.1;
                followerY += (mouseY - followerY) * 0.1;

                gsap.set(cursor, { x: cursorX, y: cursorY });
                gsap.set(follower, { x: followerX, y: followerY });
            });

            // Cursor hover effects
            document.querySelectorAll('a, button, .collection-item, .service-item, .gallery-item').forEach(el => {
                el.addEventListener('mouseenter', () => follower.classList.add('active'));
                el.addEventListener('mouseleave', () => follower.classList.remove('active'));
            });

            // Header animations
            gsap.to('.logo', {
                opacity: 1,
                y: 0,
                duration: 1,
                delay: 0.2,
                ease: 'power3.out'
            });
            gsap.to('.nav-links a', {
                opacity: 1,
                y: 0,
                duration: 0.8,
                stagger: 0.1,
                delay: 0.4,
                ease: 'power3.out'
            });

            // Hero animations
            const heroTl = gsap.timeline({ delay: 0.3 });
            heroTl
                .to('.hero-number', {
                    opacity: 1,
                    scale: 1,
                    duration: 1.2,
                    ease: 'back.out(1.7)'
                })
                .to('.hero-title .line span', {
                    y: 0,
                    duration: 1.2,
                    stagger: 0.15,
                    ease: 'power4.out'
                }, '-=0.8')
                .to('.hero-subtitle', {
                    opacity: 0.7,
                    y: 0,
                    duration: 1,
                    ease: 'power3.out'
                }, '-=0.6')
                .to('.hero-cta', {
                    opacity: 1,
                    y: 0,
                    duration: 0.8,
                    ease: 'power3.out'
                }, '-=0.5')
                .to('.hero-image', {
                    scale: 1,
                    filter: 'brightness(1)',
                    duration: 1.8,
                    ease: 'power3.out'
                }, '-=1.5')
                .to('.hero-scroll', {
                    opacity: 0.5,
                    duration: 0.6
                }, '-=0.5');

            // Demo badge
            gsap.to('.demo-badge', {
                y: 0,
                duration: 0.8,
                delay: 1.5,
                ease: 'back.out(1.7)'
            });

            // Hero image parallax
            gsap.to('.hero-image', {
                yPercent: 15,
                ease: 'none',
                scrollTrigger: {
                    trigger: '.hero',
                    start: 'top top',
                    end: 'bottom top',
                    scrub: 1
                }
            });

            // Collections Section
            ScrollTrigger.create({
                trigger: '.collections',
                start: 'top 75%',
                onEnter: () => {
                    gsap.to('.collections .section-title .word', {
                        y: 0,
                        opacity: 1,
                        duration: 0.8,
                        stagger: 0.1,
                        ease: 'power4.out'
                    });
                    gsap.to('.section-link', {
                        opacity: 1,
                        x: 0,
                        duration: 0.8,
                        delay: 0.3,
                        ease: 'power3.out'
                    });
                }
            });

            // Collection items with rotation
            gsap.utils.toArray('.collection-item').forEach((item, i) => {
                gsap.to(item, {
                    opacity: 1,
                    y: 0,
                    rotation: 0,
                    duration: 1,
                    delay: i * 0.12,
                    ease: 'power4.out',
                    scrollTrigger: {
                        trigger: '.collections-grid',
                        start: 'top 75%'
                    }
                });

                // Image scale
                gsap.to(item.querySelector('.collection-image img'), {
                    scale: 1,
                    duration: 1.2,
                    delay: i * 0.1,
                    ease: 'power3.out',
                    scrollTrigger: {
                        trigger: '.collections-grid',
                        start: 'top 75%'
                    }
                });
            });

            // Story section
            gsap.to('.story-image img', {
                scale: 1,
                duration: 1.5,
                ease: 'power3.out',
                scrollTrigger: {
                    trigger: '.story',
                    start: 'top 70%'
                }
            });

            gsap.to('.story-image img', {
                yPercent: 15,
                ease: 'none',
                scrollTrigger: {
                    trigger: '.story',
                    start: 'top bottom',
                    end: 'bottom top',
                    scrub: 1
                }
            });

            ScrollTrigger.create({
                trigger: '.story-content',
                start: 'top 70%',
                onEnter: () => {
                    gsap.to('.story-tag', {
                        opacity: 1,
                        y: 0,
                        duration: 0.6,
                        ease: 'power3.out'
                    });
                    gsap.to('.story-title .line span', {
                        y: 0,
                        duration: 1,
                        stagger: 0.12,
                        ease: 'power4.out',
                        delay: 0.2
                    });
                    gsap.to('.story-text', {
                        opacity: 0.8,
                        duration: 1,
                        delay: 0.5
                    });
                    gsap.to('.story-feature', {
                        opacity: 1,
                        y: 0,
                        duration: 0.8,
                        stagger: 0.15,
                        delay: 0.7,
                        ease: 'power3.out'
                    });
                    gsap.to('.story-feature-value', {
                        scale: 1,
                        duration: 1,
                        stagger: 0.15,
                        delay: 0.9,
                        ease: 'back.out(2)'
                    });
                }
            });

            // Services Section
            ScrollTrigger.create({
                trigger: '.services',
                start: 'top 70%',
                onEnter: () => {
                    gsap.to('.services .section-title .word', {
                        y: 0,
                        opacity: 1,
                        duration: 0.8,
                        stagger: 0.1,
                        ease: 'power4.out'
                    });
                }
            });

            // Background text parallax
            gsap.to('.services-bg-text', {
                xPercent: -20,
                ease: 'none',
                scrollTrigger: {
                    trigger: '.services',
                    start: 'top bottom',
                    end: 'bottom top',
                    scrub: 1
                }
            });

            // Service items
            gsap.utils.toArray('.service-item').forEach((item, i) => {
                const tl = gsap.timeline({
                    scrollTrigger: {
                        trigger: item,
                        start: 'top 85%'
                    }
                });

                tl.to(item, {
                    opacity: 1,
                    x: 0,
                    duration: 0.8,
                    delay: i * 0.1,
                    ease: 'power3.out'
                })
                .to(item.querySelector('.service-number'), {
                    scale: 1,
                    duration: 0.6,
                    ease: 'back.out(2)'
                }, '-=0.4');
            });

            // Gallery Section
            ScrollTrigger.create({
                trigger: '.gallery',
                start: 'top 70%',
                onEnter: () => {
                    gsap.to('.gallery .section-title .word', {
                        y: 0,
                        opacity: 1,
                        duration: 0.8,
                        stagger: 0.1,
                        ease: 'power4.out'
                    });
                }
            });

            // Gallery items
            gsap.utils.toArray('.gallery-item').forEach((item, i) => {
                gsap.to(item, {
                    opacity: 1,
                    y: 0,
                    rotation: 0,
                    duration: 1,
                    delay: i * 0.12,
                    ease: 'power4.out',
                    scrollTrigger: {
                        trigger: '.gallery-track',
                        start: 'top 80%'
                    }
                });
            });

            // Gallery drag scroll
            const galleryTrack = document.getElementById('galleryTrack');
            let isDown = false;
            let startX;
            let scrollLeft;

            galleryTrack.addEventListener('mousedown', (e) => {
                isDown = true;
                startX = e.pageX - galleryTrack.offsetLeft;
                scrollLeft = galleryTrack.scrollLeft;
            });

            galleryTrack.addEventListener('mouseleave', () => isDown = false);
            galleryTrack.addEventListener('mouseup', () => isDown = false);
            galleryTrack.addEventListener('mousemove', (e) => {
                if (!isDown) return;
                e.preventDefault();
                const x = e.pageX - galleryTrack.offsetLeft;
                const walk = (x - startX) * 2;
                galleryTrack.scrollLeft = scrollLeft - walk;
            });

            // Contact Section
            ScrollTrigger.create({
                trigger: '.contact',
                start: 'top 60%',
                onEnter: () => {
                    gsap.to('.contact-visual-text', {
                        opacity: 1,
                        scale: 1,
                        duration: 1.2,
                        ease: 'power3.out'
                    });
                    gsap.to('.contact-tag', {
                        opacity: 1,
                        y: 0,
                        duration: 0.6,
                        delay: 0.2
                    });
                    gsap.to('.contact-title span', {
                        y: 0,
                        duration: 1,
                        delay: 0.3,
                        ease: 'power4.out'
                    });
                    gsap.to('.form-group', {
                        opacity: 1,
                        y: 0,
                        duration: 0.6,
                        stagger: 0.1,
                        delay: 0.5,
                        ease: 'power3.out'
                    });
                    gsap.to('.form-submit', {
                        opacity: 1,
                        y: 0,
                        duration: 0.8,
                        delay: 0.9,
                        ease: 'back.out(1.7)'
                    });
                }
            });
        }

        // Smooth scroll
        document.querySelectorAll('a[href^="#"]').forEach(anchor => {
            anchor.addEventListener('click', function(e) {
                e.preventDefault();
                const target = document.querySelector(this.getAttribute('href'));
                if (target) {
                    gsap.to(window, {
                        scrollTo: { y: target, offsetY: 0 },
                        duration: 1.2,
                        ease: 'power3.inOut'
                    });
                }
            });
        });
    </script>
</body>
</html>
