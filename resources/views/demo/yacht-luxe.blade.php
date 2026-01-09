<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>AZURE — Yachts de Prestige</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Cormorant+Garamond:ital,wght@0,400;0,500;0,600;1,400&family=Outfit:wght@200;300;400;500&display=swap" rel="stylesheet">
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        :root {
            --abyss: #05080d;
            --deep: #0a1019;
            --ocean: #0f1a28;
            --marine: #1a2d42;
            --wave: #2a4a6a;
            --foam: #7a9bb8;
            --mist: #b8cde0;
            --pearl: #e8f0f5;
            --white: #ffffff;
            --sand: #c4a35a;
            --sand-glow: rgba(196, 163, 90, 0.2);
        }

        html {
            scroll-behavior: smooth;
        }

        body {
            font-family: 'Outfit', sans-serif;
            background: var(--abyss);
            color: var(--mist);
            overflow-x: hidden;
        }

        /* Preloader - Compass Animation */
        .preloader {
            position: fixed;
            inset: 0;
            background: var(--abyss);
            z-index: 10000;
            display: flex;
            align-items: center;
            justify-content: center;
            flex-direction: column;
        }

        .preloader-compass {
            width: 120px;
            height: 120px;
            border: 2px solid var(--sand);
            border-radius: 50%;
            position: relative;
            display: flex;
            align-items: center;
            justify-content: center;
        }

        .preloader-compass::before {
            content: '';
            position: absolute;
            width: 60px;
            height: 4px;
            background: linear-gradient(90deg, var(--sand) 50%, var(--marine) 50%);
            animation: compassSpin 3s ease-in-out infinite;
        }

        .preloader-compass::after {
            content: '';
            position: absolute;
            width: 12px;
            height: 12px;
            background: var(--sand);
            border-radius: 50%;
        }

        .compass-marks {
            position: absolute;
            width: 100%;
            height: 100%;
        }

        .compass-marks::before,
        .compass-marks::after {
            content: '';
            position: absolute;
            background: var(--foam);
        }

        .compass-marks::before {
            width: 2px;
            height: 10px;
            top: 5px;
            left: 50%;
            transform: translateX(-50%);
        }

        .compass-marks::after {
            width: 10px;
            height: 2px;
            top: 50%;
            right: 5px;
            transform: translateY(-50%);
        }

        @keyframes compassSpin {
            0%, 100% { transform: rotate(-30deg); }
            50% { transform: rotate(30deg); }
        }

        .preloader-text {
            font-family: 'Cormorant Garamond', serif;
            font-size: 1.5rem;
            letter-spacing: 0.6em;
            color: var(--sand);
            margin-top: 3rem;
            text-transform: uppercase;
        }

        /* Navigation */
        .nav {
            position: fixed;
            top: 0;
            left: 0;
            right: 0;
            z-index: 100;
            padding: 2rem 5rem;
            display: flex;
            justify-content: space-between;
            align-items: center;
            transition: all 0.5s ease;
        }

        .nav.scrolled {
            background: rgba(5, 8, 13, 0.95);
            backdrop-filter: blur(20px);
            padding: 1.25rem 5rem;
        }

        .nav-logo {
            display: flex;
            align-items: center;
            gap: 1rem;
            text-decoration: none;
        }

        .nav-logo-icon {
            width: 50px;
            height: 50px;
            position: relative;
        }

        .nav-logo-icon svg {
            width: 100%;
            height: 100%;
            fill: none;
            stroke: var(--sand);
            stroke-width: 1.5;
        }

        .nav-logo-text {
            font-family: 'Cormorant Garamond', serif;
            font-size: 1.5rem;
            letter-spacing: 0.4em;
            color: var(--white);
            text-transform: uppercase;
        }

        .nav-links {
            display: flex;
            gap: 4rem;
        }

        .nav-links a {
            font-size: 0.7rem;
            font-weight: 300;
            letter-spacing: 0.2em;
            text-transform: uppercase;
            color: var(--foam);
            text-decoration: none;
            position: relative;
            transition: color 0.3s ease;
        }

        .nav-links a::before {
            content: '';
            position: absolute;
            bottom: -8px;
            left: 50%;
            width: 4px;
            height: 4px;
            background: var(--sand);
            border-radius: 50%;
            transform: translateX(-50%) scale(0);
            transition: transform 0.3s ease;
        }

        .nav-links a:hover {
            color: var(--sand);
        }

        .nav-links a:hover::before {
            transform: translateX(-50%) scale(1);
        }

        .nav-cta {
            padding: 1rem 2.5rem;
            font-size: 0.65rem;
            font-weight: 400;
            letter-spacing: 0.2em;
            text-transform: uppercase;
            background: transparent;
            border: 1px solid var(--sand);
            color: var(--sand);
            text-decoration: none;
            transition: all 0.4s ease;
        }

        .nav-cta:hover {
            background: var(--sand);
            color: var(--abyss);
        }

        /* Hero - Immersive Ocean */
        .hero {
            height: 100vh;
            position: relative;
            display: flex;
            align-items: center;
            overflow: hidden;
        }

        .hero-media {
            position: absolute;
            inset: 0;
        }

        .hero-media img {
            width: 100%;
            height: 100%;
            object-fit: cover;
        }

        .hero-overlay {
            position: absolute;
            inset: 0;
            background: linear-gradient(
                135deg,
                rgba(5, 8, 13, 0.8) 0%,
                rgba(5, 8, 13, 0.4) 40%,
                rgba(5, 8, 13, 0.6) 100%
            );
        }

        .hero-waves {
            position: absolute;
            bottom: 0;
            left: 0;
            width: 100%;
            height: 200px;
            overflow: hidden;
        }

        .hero-wave {
            position: absolute;
            bottom: 0;
            left: 0;
            width: 200%;
            height: 100%;
            background: url("data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' viewBox='0 0 1200 120'%3E%3Cpath fill='%2305080d' d='M0,60 C200,100 400,20 600,60 C800,100 1000,20 1200,60 L1200,120 L0,120 Z'/%3E%3C/svg%3E") repeat-x;
            background-size: 50% 100%;
            animation: heroWave 8s linear infinite;
        }

        .hero-wave:nth-child(2) {
            animation-delay: -2s;
            opacity: 0.5;
            animation-duration: 10s;
        }

        @keyframes heroWave {
            0% { transform: translateX(0); }
            100% { transform: translateX(-50%); }
        }

        .hero-content {
            position: relative;
            z-index: 2;
            padding: 0 5rem;
            max-width: 800px;
        }

        .hero-subtitle {
            display: flex;
            align-items: center;
            gap: 1.5rem;
            font-size: 0.7rem;
            font-weight: 300;
            letter-spacing: 0.5em;
            text-transform: uppercase;
            color: var(--sand);
            margin-bottom: 2rem;
            opacity: 0;
            transform: translateX(-30px);
        }

        .hero-subtitle::before {
            content: '';
            width: 60px;
            height: 1px;
            background: var(--sand);
        }

        .hero-title {
            font-family: 'Cormorant Garamond', serif;
            font-size: clamp(3.5rem, 8vw, 6rem);
            font-weight: 400;
            line-height: 1.1;
            color: var(--white);
            margin-bottom: 2rem;
        }

        .hero-title .char {
            display: inline-block;
            transform: translateY(100px);
            opacity: 0;
        }

        .hero-title em {
            font-style: italic;
            color: var(--sand);
        }

        .hero-desc {
            font-size: 1.1rem;
            font-weight: 300;
            line-height: 2;
            color: var(--foam);
            max-width: 500px;
            margin-bottom: 3rem;
            opacity: 0;
            transform: translateY(30px);
        }

        .hero-cta {
            display: inline-flex;
            align-items: center;
            gap: 1rem;
            padding: 1.25rem 3rem;
            font-size: 0.7rem;
            font-weight: 400;
            letter-spacing: 0.2em;
            text-transform: uppercase;
            background: var(--sand);
            color: var(--abyss);
            text-decoration: none;
            transition: all 0.4s ease;
            opacity: 0;
            transform: translateY(30px);
        }

        .hero-cta:hover {
            background: var(--white);
            transform: translateY(-3px);
            box-shadow: 0 20px 40px rgba(196, 163, 90, 0.3);
        }

        .hero-cta svg {
            width: 20px;
            height: 20px;
            transition: transform 0.3s ease;
        }

        .hero-cta:hover svg {
            transform: translateX(5px);
        }

        .hero-scroll {
            position: absolute;
            bottom: 4rem;
            right: 5rem;
            display: flex;
            flex-direction: column;
            align-items: center;
            gap: 1rem;
            opacity: 0;
        }

        .hero-scroll-text {
            font-size: 0.6rem;
            font-weight: 300;
            letter-spacing: 0.2em;
            text-transform: uppercase;
            color: var(--foam);
            writing-mode: vertical-rl;
        }

        .hero-scroll-line {
            width: 1px;
            height: 80px;
            background: linear-gradient(to bottom, var(--sand), transparent);
            position: relative;
        }

        .hero-scroll-line::before {
            content: '';
            position: absolute;
            top: 0;
            left: 50%;
            width: 5px;
            height: 5px;
            background: var(--sand);
            border-radius: 50%;
            transform: translateX(-50%);
            animation: scrollDot 2s ease-in-out infinite;
        }

        @keyframes scrollDot {
            0%, 100% { top: 0; opacity: 1; }
            100% { top: 100%; opacity: 0; }
        }

        /* About Section - Editorial Split */
        .about {
            padding: 12rem 5rem;
            background: var(--deep);
            position: relative;
        }

        .about-container {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 8rem;
            align-items: center;
        }

        .about-visual {
            position: relative;
        }

        .about-image-main {
            width: 100%;
            aspect-ratio: 4/5;
            overflow: hidden;
        }

        .about-image-main img {
            width: 100%;
            height: 100%;
            object-fit: cover;
        }

        .about-image-accent {
            position: absolute;
            bottom: -3rem;
            right: -3rem;
            width: 200px;
            height: 200px;
            overflow: hidden;
            border: 4px solid var(--deep);
        }

        .about-image-accent img {
            width: 100%;
            height: 100%;
            object-fit: cover;
        }

        .about-badge {
            position: absolute;
            top: 2rem;
            left: -2rem;
            width: 120px;
            height: 120px;
            background: var(--sand);
            border-radius: 50%;
            display: flex;
            flex-direction: column;
            align-items: center;
            justify-content: center;
            color: var(--abyss);
        }

        .about-badge-value {
            font-family: 'Cormorant Garamond', serif;
            font-size: 2.5rem;
            font-weight: 600;
            line-height: 1;
        }

        .about-badge-label {
            font-size: 0.55rem;
            font-weight: 400;
            letter-spacing: 0.1em;
            text-transform: uppercase;
        }

        .about-content {
            padding-left: 2rem;
        }

        .section-eyebrow {
            font-size: 0.65rem;
            font-weight: 400;
            letter-spacing: 0.4em;
            text-transform: uppercase;
            color: var(--sand);
            margin-bottom: 1.5rem;
        }

        .section-title {
            font-family: 'Cormorant Garamond', serif;
            font-size: clamp(2.5rem, 4vw, 3.5rem);
            font-weight: 400;
            line-height: 1.2;
            color: var(--white);
            margin-bottom: 2rem;
        }

        .section-text {
            font-size: 1rem;
            font-weight: 300;
            line-height: 2;
            color: var(--foam);
            margin-bottom: 2rem;
        }

        .about-features {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 2rem;
            margin-top: 3rem;
        }

        .about-feature {
            padding-left: 1.5rem;
            border-left: 2px solid var(--marine);
        }

        .about-feature-title {
            font-family: 'Cormorant Garamond', serif;
            font-size: 1.25rem;
            color: var(--white);
            margin-bottom: 0.5rem;
        }

        .about-feature-text {
            font-size: 0.85rem;
            font-weight: 300;
            color: var(--foam);
            line-height: 1.7;
        }

        /* Fleet Section - Showcase Cards */
        .fleet {
            padding: 10rem 5rem;
            background: var(--abyss);
        }

        .fleet-header {
            display: flex;
            justify-content: space-between;
            align-items: flex-end;
            margin-bottom: 5rem;
        }

        .fleet-title-area {
            max-width: 500px;
        }

        .fleet-categories {
            display: flex;
            gap: 2rem;
        }

        .fleet-category {
            font-size: 0.7rem;
            font-weight: 300;
            letter-spacing: 0.15em;
            text-transform: uppercase;
            color: var(--foam);
            background: transparent;
            border: none;
            padding: 0.5rem 0;
            cursor: pointer;
            position: relative;
            transition: color 0.3s ease;
        }

        .fleet-category.active,
        .fleet-category:hover {
            color: var(--sand);
        }

        .fleet-category.active::after {
            content: '';
            position: absolute;
            bottom: 0;
            left: 0;
            width: 100%;
            height: 1px;
            background: var(--sand);
        }

        .fleet-grid {
            display: grid;
            grid-template-columns: repeat(3, 1fr);
            gap: 2rem;
        }

        .yacht-card {
            background: var(--deep);
            position: relative;
            overflow: hidden;
            cursor: pointer;
            transition: transform 0.6s ease;
        }

        .yacht-card:hover {
            transform: translateY(-10px);
        }

        .yacht-image {
            width: 100%;
            aspect-ratio: 4/3;
            overflow: hidden;
            position: relative;
        }

        .yacht-image img {
            width: 100%;
            height: 100%;
            object-fit: cover;
            transition: all 0.8s ease;
        }

        .yacht-card:hover .yacht-image img {
            transform: scale(1.1);
        }

        .yacht-image-overlay {
            position: absolute;
            inset: 0;
            background: linear-gradient(to top, var(--deep), transparent 50%);
            opacity: 0;
            transition: opacity 0.4s ease;
        }

        .yacht-card:hover .yacht-image-overlay {
            opacity: 1;
        }

        .yacht-info {
            padding: 2rem;
            border: 1px solid var(--marine);
            border-top: none;
        }

        .yacht-type {
            font-size: 0.6rem;
            font-weight: 400;
            letter-spacing: 0.25em;
            text-transform: uppercase;
            color: var(--sand);
            margin-bottom: 0.75rem;
        }

        .yacht-name {
            font-family: 'Cormorant Garamond', serif;
            font-size: 1.75rem;
            font-weight: 400;
            color: var(--white);
            margin-bottom: 1.5rem;
        }

        .yacht-specs {
            display: flex;
            justify-content: space-between;
            padding-top: 1.5rem;
            border-top: 1px solid var(--marine);
        }

        .yacht-spec {
            text-align: center;
        }

        .yacht-spec-value {
            font-family: 'Cormorant Garamond', serif;
            font-size: 1.5rem;
            color: var(--sand);
            line-height: 1;
        }

        .yacht-spec-label {
            font-size: 0.6rem;
            font-weight: 300;
            letter-spacing: 0.1em;
            text-transform: uppercase;
            color: var(--foam);
            margin-top: 0.25rem;
        }

        /* Destinations Section - Horizontal Scroll */
        .destinations {
            padding: 10rem 0;
            background: var(--deep);
            overflow: hidden;
        }

        .destinations-header {
            text-align: center;
            padding: 0 5rem;
            margin-bottom: 5rem;
        }

        .destinations-track {
            display: flex;
            gap: 2rem;
            padding: 0 5rem;
            overflow-x: auto;
            scrollbar-width: none;
        }

        .destinations-track::-webkit-scrollbar {
            display: none;
        }

        .destination-card {
            flex: 0 0 400px;
            position: relative;
            overflow: hidden;
            cursor: pointer;
        }

        .destination-image {
            width: 100%;
            aspect-ratio: 3/4;
            overflow: hidden;
        }

        .destination-image img {
            width: 100%;
            height: 100%;
            object-fit: cover;
            transition: transform 0.8s ease;
        }

        .destination-card:hover .destination-image img {
            transform: scale(1.1);
        }

        .destination-overlay {
            position: absolute;
            inset: 0;
            background: linear-gradient(to top, rgba(5, 8, 13, 0.9) 0%, transparent 60%);
        }

        .destination-content {
            position: absolute;
            bottom: 0;
            left: 0;
            right: 0;
            padding: 2.5rem;
        }

        .destination-region {
            font-size: 0.6rem;
            font-weight: 400;
            letter-spacing: 0.3em;
            text-transform: uppercase;
            color: var(--sand);
            margin-bottom: 0.75rem;
        }

        .destination-name {
            font-family: 'Cormorant Garamond', serif;
            font-size: 2rem;
            font-weight: 400;
            color: var(--white);
            margin-bottom: 1rem;
        }

        .destination-excerpt {
            font-size: 0.9rem;
            font-weight: 300;
            line-height: 1.8;
            color: var(--foam);
        }

        /* Experience Section - Features Grid */
        .experience {
            padding: 10rem 5rem;
            background: var(--abyss);
        }

        .experience-header {
            text-align: center;
            margin-bottom: 6rem;
        }

        .experience-grid {
            display: grid;
            grid-template-columns: repeat(4, 1fr);
            gap: 0;
        }

        .experience-item {
            padding: 3rem;
            border: 1px solid var(--marine);
            margin: -0.5px;
            text-align: center;
            transition: all 0.4s ease;
            position: relative;
        }

        .experience-item::before {
            content: '';
            position: absolute;
            inset: 0;
            background: var(--sand-glow);
            opacity: 0;
            transition: opacity 0.4s ease;
        }

        .experience-item:hover::before {
            opacity: 1;
        }

        .experience-item:hover {
            border-color: var(--sand);
            z-index: 1;
        }

        .experience-icon {
            font-size: 3rem;
            margin-bottom: 1.5rem;
            position: relative;
            z-index: 1;
        }

        .experience-title {
            font-family: 'Cormorant Garamond', serif;
            font-size: 1.25rem;
            font-weight: 400;
            color: var(--white);
            margin-bottom: 1rem;
            position: relative;
            z-index: 1;
        }

        .experience-text {
            font-size: 0.85rem;
            font-weight: 300;
            line-height: 1.8;
            color: var(--foam);
            position: relative;
            z-index: 1;
        }

        /* Contact Section - Elegant Form */
        .contact {
            padding: 10rem 5rem;
            background: var(--deep);
            position: relative;
        }

        .contact-bg-text {
            position: absolute;
            top: 50%;
            left: 50%;
            transform: translate(-50%, -50%);
            font-family: 'Cormorant Garamond', serif;
            font-size: clamp(15rem, 25vw, 35rem);
            font-style: italic;
            color: rgba(255, 255, 255, 0.02);
            white-space: nowrap;
            pointer-events: none;
        }

        .contact-container {
            max-width: 900px;
            margin: 0 auto;
            position: relative;
            z-index: 1;
        }

        .contact-header {
            text-align: center;
            margin-bottom: 4rem;
        }

        .contact-title {
            font-family: 'Cormorant Garamond', serif;
            font-size: clamp(2.5rem, 4vw, 4rem);
            font-weight: 400;
            color: var(--white);
            margin-bottom: 1rem;
        }

        .contact-subtitle {
            font-size: 1rem;
            font-weight: 300;
            color: var(--foam);
        }

        .contact-form {
            background: var(--ocean);
            padding: 4rem;
            border: 1px solid var(--marine);
        }

        .form-grid {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 2rem;
        }

        .form-group {
            position: relative;
        }

        .form-group.full {
            grid-column: 1 / -1;
        }

        .form-label {
            display: block;
            font-size: 0.65rem;
            font-weight: 400;
            letter-spacing: 0.2em;
            text-transform: uppercase;
            color: var(--sand);
            margin-bottom: 0.75rem;
        }

        .form-input,
        .form-select,
        .form-textarea {
            width: 100%;
            padding: 1rem 0;
            font-family: 'Outfit', sans-serif;
            font-size: 0.95rem;
            font-weight: 300;
            background: transparent;
            border: none;
            border-bottom: 1px solid var(--marine);
            color: var(--pearl);
            transition: border-color 0.3s ease;
        }

        .form-select {
            cursor: pointer;
        }

        .form-select option {
            background: var(--ocean);
            color: var(--pearl);
        }

        .form-input::placeholder,
        .form-textarea::placeholder {
            color: var(--wave);
        }

        .form-input:focus,
        .form-select:focus,
        .form-textarea:focus {
            outline: none;
            border-color: var(--sand);
        }

        .form-textarea {
            min-height: 120px;
            resize: none;
        }

        .form-submit {
            grid-column: 1 / -1;
            text-align: center;
            margin-top: 2rem;
        }

        .form-submit button {
            padding: 1.25rem 4rem;
            font-family: 'Outfit', sans-serif;
            font-size: 0.75rem;
            font-weight: 400;
            letter-spacing: 0.25em;
            text-transform: uppercase;
            background: var(--sand);
            color: var(--abyss);
            border: none;
            cursor: pointer;
            transition: all 0.4s ease;
        }

        .form-submit button:hover {
            background: var(--white);
            box-shadow: 0 10px 30px rgba(196, 163, 90, 0.3);
        }

        /* Footer */
        .footer {
            padding: 4rem 5rem;
            background: var(--abyss);
            border-top: 1px solid var(--marine);
        }

        .footer-content {
            display: flex;
            justify-content: space-between;
            align-items: center;
        }

        .footer-brand {
            display: flex;
            align-items: center;
            gap: 1rem;
        }

        .footer-brand-icon {
            font-size: 1.5rem;
            color: var(--sand);
        }

        .footer-brand-text {
            font-family: 'Cormorant Garamond', serif;
            font-size: 1rem;
            letter-spacing: 0.3em;
            color: var(--pearl);
            text-transform: uppercase;
        }

        .footer-links {
            display: flex;
            gap: 3rem;
        }

        .footer-links a {
            font-size: 0.7rem;
            font-weight: 300;
            letter-spacing: 0.1em;
            text-transform: uppercase;
            color: var(--foam);
            text-decoration: none;
            transition: color 0.3s ease;
        }

        .footer-links a:hover {
            color: var(--sand);
        }

        .footer-copy {
            font-size: 0.65rem;
            font-weight: 300;
            color: var(--wave);
        }

        /* Demo Badge */
        .demo-badge {
            position: fixed;
            bottom: 2rem;
            right: 2rem;
            padding: 1rem 1.5rem;
            background: var(--ocean);
            border: 1px solid var(--marine);
            text-decoration: none;
            display: flex;
            align-items: center;
            gap: 0.75rem;
            z-index: 100;
            transition: all 0.3s ease;
        }

        .demo-badge:hover {
            border-color: var(--sand);
            transform: translateY(-3px);
        }

        .demo-badge-dot {
            width: 6px;
            height: 6px;
            background: var(--sand);
            border-radius: 50%;
            animation: pulse 2s infinite;
        }

        @keyframes pulse {
            0%, 100% { opacity: 1; }
            50% { opacity: 0.4; }
        }

        .demo-badge-text {
            font-size: 0.6rem;
            font-weight: 300;
            letter-spacing: 0.1em;
            text-transform: uppercase;
            color: var(--foam);
        }

        .demo-badge-text strong {
            color: var(--pearl);
        }

        /* Responsive */
        @media (max-width: 1200px) {
            .nav, .hero-content, .about, .fleet, .experience, .contact, .footer {
                padding-left: 3rem;
                padding-right: 3rem;
            }

            .experience-grid {
                grid-template-columns: repeat(2, 1fr);
            }
        }

        @media (max-width: 1024px) {
            .nav {
                padding: 1.5rem 2rem;
            }

            .nav-links {
                display: none;
            }

            .hero-content {
                padding: 0 2rem;
            }

            .hero-scroll {
                right: 2rem;
            }

            .about {
                padding: 8rem 2rem;
            }

            .about-container {
                grid-template-columns: 1fr;
                gap: 4rem;
            }

            .about-image-accent {
                display: none;
            }

            .about-badge {
                left: 1rem;
                top: 1rem;
            }

            .about-content {
                padding-left: 0;
            }

            .fleet {
                padding: 6rem 2rem;
            }

            .fleet-header {
                flex-direction: column;
                align-items: flex-start;
                gap: 2rem;
            }

            .fleet-grid {
                grid-template-columns: 1fr;
            }

            .destinations {
                padding: 6rem 0;
            }

            .destinations-header {
                padding: 0 2rem;
            }

            .destinations-track {
                padding: 0 2rem;
            }

            .destination-card {
                flex: 0 0 320px;
            }

            .experience {
                padding: 6rem 2rem;
            }

            .experience-grid {
                grid-template-columns: 1fr;
            }

            .contact {
                padding: 6rem 2rem;
            }

            .contact-form {
                padding: 2rem;
            }

            .form-grid {
                grid-template-columns: 1fr;
            }

            .footer {
                padding: 2rem;
            }

            .footer-content {
                flex-direction: column;
                gap: 2rem;
                text-align: center;
            }
        }

        @media (max-width: 640px) {
            .hero-title {
                font-size: 2.5rem;
            }

            .hero-desc {
                font-size: 1rem;
            }

            .about-features {
                grid-template-columns: 1fr;
            }
        }
    </style>
</head>
<body>
    <!-- Preloader -->
    <div class="preloader" id="preloader">
        <div class="preloader-compass">
            <div class="compass-marks"></div>
        </div>
        <div class="preloader-text">Azure</div>
    </div>

    <!-- Navigation -->
    <nav class="nav" id="nav">
        <a href="#" class="nav-logo">
            <div class="nav-logo-icon">
                <svg viewBox="0 0 50 50">
                    <path d="M25,5 L25,45 M15,15 L35,15 M10,25 L40,25" stroke-linecap="round"/>
                    <circle cx="25" cy="25" r="20"/>
                </svg>
            </div>
            <span class="nav-logo-text">Azure</span>
        </a>
        <div class="nav-links">
            <a href="#about">À propos</a>
            <a href="#fleet">La flotte</a>
            <a href="#destinations">Destinations</a>
            <a href="#contact">Contact</a>
        </div>
        <a href="#contact" class="nav-cta">Réserver</a>
    </nav>

    <!-- Hero -->
    <section class="hero">
        <div class="hero-media">
            <img src="https://images.unsplash.com/photo-1567899378494-47b22a2ae96a?w=1920&auto=format&fit=crop&q=80" alt="Yacht de luxe">
        </div>
        <div class="hero-overlay"></div>
        <div class="hero-waves">
            <div class="hero-wave"></div>
            <div class="hero-wave"></div>
        </div>
        <div class="hero-content">
            <div class="hero-subtitle">Location de yachts d'exception</div>
            <h1 class="hero-title">
                Naviguez vers<br>l'<em>extraordinaire</em>
            </h1>
            <p class="hero-desc">Découvrez les plus belles côtes du monde à bord de nos yachts de prestige. Une expérience maritime exclusive où chaque voyage devient une légende.</p>
            <a href="#contact" class="hero-cta">
                <span>Planifier votre croisière</span>
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                    <path d="M5 12h14M12 5l7 7-7 7"/>
                </svg>
            </a>
        </div>
        <div class="hero-scroll">
            <span class="hero-scroll-text">Découvrir</span>
            <div class="hero-scroll-line"></div>
        </div>
    </section>

    <!-- About Section -->
    <section class="about" id="about">
        <div class="about-container">
            <div class="about-visual">
                <div class="about-image-main">
                    <img src="https://images.unsplash.com/photo-1540946485063-a40da27545f8?w=800&auto=format&fit=crop&q=80" alt="Intérieur yacht">
                </div>
                <div class="about-image-accent">
                    <img src="https://images.unsplash.com/photo-1569263979104-865ab7cd8d13?w=400&auto=format&fit=crop&q=80" alt="Détail yacht">
                </div>
                <div class="about-badge">
                    <span class="about-badge-value">20+</span>
                    <span class="about-badge-label">Années d'expertise</span>
                </div>
            </div>
            <div class="about-content">
                <span class="section-eyebrow">Notre histoire</span>
                <h2 class="section-title">L'art de vivre sur l'eau depuis 2003</h2>
                <p class="section-text">Azure est née d'une passion pour la mer et d'une exigence absolue d'excellence. Nous avons construit notre réputation sur une sélection rigoureuse des plus beaux yachts et un service irréprochable.</p>
                <p class="section-text">De la Méditerranée aux Caraïbes, nos équipages d'exception vous guident vers des moments inoubliables, alliant intimité, luxe et découverte.</p>
                <div class="about-features">
                    <div class="about-feature">
                        <h4 class="about-feature-title">Équipages d'élite</h4>
                        <p class="about-feature-text">Capitaines expérimentés, chefs étoilés et personnel de bord dédié à votre confort.</p>
                    </div>
                    <div class="about-feature">
                        <h4 class="about-feature-title">Flotte premium</h4>
                        <p class="about-feature-text">Yachts sélectionnés pour leur design, leur performance et leur confort exceptionnel.</p>
                    </div>
                    <div class="about-feature">
                        <h4 class="about-feature-title">Sur mesure</h4>
                        <p class="about-feature-text">Chaque itinéraire est personnalisé selon vos envies et vos rêves d'évasion.</p>
                    </div>
                    <div class="about-feature">
                        <h4 class="about-feature-title">Disponibilité 24/7</h4>
                        <p class="about-feature-text">Notre conciergerie répond à vos demandes à tout moment, où que vous soyez.</p>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Fleet Section -->
    <section class="fleet" id="fleet">
        <div class="fleet-header">
            <div class="fleet-title-area">
                <span class="section-eyebrow">Notre flotte</span>
                <h2 class="section-title">Des yachts d'exception</h2>
            </div>
            <div class="fleet-categories">
                <button class="fleet-category active">Tous</button>
                <button class="fleet-category">Motor Yacht</button>
                <button class="fleet-category">Sailing</button>
                <button class="fleet-category">Catamaran</button>
            </div>
        </div>
        <div class="fleet-grid">
            <div class="yacht-card">
                <div class="yacht-image">
                    <img src="https://images.unsplash.com/photo-1605281317010-fe5ffe798166?w=800&auto=format&fit=crop&q=80" alt="Sunseeker Predator 74">
                    <div class="yacht-image-overlay"></div>
                </div>
                <div class="yacht-info">
                    <span class="yacht-type">Motor Yacht</span>
                    <h3 class="yacht-name">Sunseeker Predator 74</h3>
                    <div class="yacht-specs">
                        <div class="yacht-spec">
                            <div class="yacht-spec-value">22m</div>
                            <div class="yacht-spec-label">Longueur</div>
                        </div>
                        <div class="yacht-spec">
                            <div class="yacht-spec-value">12</div>
                            <div class="yacht-spec-label">Invités</div>
                        </div>
                        <div class="yacht-spec">
                            <div class="yacht-spec-value">4</div>
                            <div class="yacht-spec-label">Cabines</div>
                        </div>
                    </div>
                </div>
            </div>
            <div class="yacht-card">
                <div class="yacht-image">
                    <img src="https://images.unsplash.com/photo-1559076294-ad5f5d5a5b57?w=800&auto=format&fit=crop&q=80" alt="Oyster 825">
                    <div class="yacht-image-overlay"></div>
                </div>
                <div class="yacht-info">
                    <span class="yacht-type">Sailing Yacht</span>
                    <h3 class="yacht-name">Oyster 825</h3>
                    <div class="yacht-specs">
                        <div class="yacht-spec">
                            <div class="yacht-spec-value">25m</div>
                            <div class="yacht-spec-label">Longueur</div>
                        </div>
                        <div class="yacht-spec">
                            <div class="yacht-spec-value">8</div>
                            <div class="yacht-spec-label">Invités</div>
                        </div>
                        <div class="yacht-spec">
                            <div class="yacht-spec-value">4</div>
                            <div class="yacht-spec-label">Cabines</div>
                        </div>
                    </div>
                </div>
            </div>
            <div class="yacht-card">
                <div class="yacht-image">
                    <img src="https://images.unsplash.com/photo-1569263979104-865ab7cd8d13?w=800&auto=format&fit=crop&q=80" alt="Lagoon 620">
                    <div class="yacht-image-overlay"></div>
                </div>
                <div class="yacht-info">
                    <span class="yacht-type">Catamaran</span>
                    <h3 class="yacht-name">Lagoon 620</h3>
                    <div class="yacht-specs">
                        <div class="yacht-spec">
                            <div class="yacht-spec-value">19m</div>
                            <div class="yacht-spec-label">Longueur</div>
                        </div>
                        <div class="yacht-spec">
                            <div class="yacht-spec-value">10</div>
                            <div class="yacht-spec-label">Invités</div>
                        </div>
                        <div class="yacht-spec">
                            <div class="yacht-spec-value">5</div>
                            <div class="yacht-spec-label">Cabines</div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Destinations Section -->
    <section class="destinations" id="destinations">
        <div class="destinations-header">
            <span class="section-eyebrow">Destinations</span>
            <h2 class="section-title">Les plus beaux horizons</h2>
        </div>
        <div class="destinations-track">
            <div class="destination-card">
                <div class="destination-image">
                    <img src="https://images.unsplash.com/photo-1533104816931-20fa691ff6ca?w=600&auto=format&fit=crop&q=80" alt="Côte d'Azur">
                </div>
                <div class="destination-overlay"></div>
                <div class="destination-content">
                    <span class="destination-region">France</span>
                    <h3 class="destination-name">Côte d'Azur</h3>
                    <p class="destination-excerpt">De Saint-Tropez à Monaco, la Riviera française dans toute sa splendeur.</p>
                </div>
            </div>
            <div class="destination-card">
                <div class="destination-image">
                    <img src="https://images.unsplash.com/photo-1570077188670-e3a8d69ac5ff?w=600&auto=format&fit=crop&q=80" alt="Cyclades">
                </div>
                <div class="destination-overlay"></div>
                <div class="destination-content">
                    <span class="destination-region">Grèce</span>
                    <h3 class="destination-name">Cyclades</h3>
                    <p class="destination-excerpt">Santorin, Mykonos et les îles secrètes de la mer Égée.</p>
                </div>
            </div>
            <div class="destination-card">
                <div class="destination-image">
                    <img src="https://images.unsplash.com/photo-1544551763-46a013bb70d5?w=600&auto=format&fit=crop&q=80" alt="Caraïbes">
                </div>
                <div class="destination-overlay"></div>
                <div class="destination-content">
                    <span class="destination-region">Caraïbes</span>
                    <h3 class="destination-name">Antilles</h3>
                    <p class="destination-excerpt">Eaux turquoise et plages immaculées sous les tropiques.</p>
                </div>
            </div>
            <div class="destination-card">
                <div class="destination-image">
                    <img src="https://images.unsplash.com/photo-1518509562904-e7ef99cdcc86?w=600&auto=format&fit=crop&q=80" alt="Croatie">
                </div>
                <div class="destination-overlay"></div>
                <div class="destination-content">
                    <span class="destination-region">Croatie</span>
                    <h3 class="destination-name">Dalmatie</h3>
                    <p class="destination-excerpt">Les îles préservées de l'Adriatique et Dubrovnik.</p>
                </div>
            </div>
            <div class="destination-card">
                <div class="destination-image">
                    <img src="https://images.unsplash.com/photo-1514282401047-d79a71a590e8?w=600&auto=format&fit=crop&q=80" alt="Maldives">
                </div>
                <div class="destination-overlay"></div>
                <div class="destination-content">
                    <span class="destination-region">Océan Indien</span>
                    <h3 class="destination-name">Maldives</h3>
                    <p class="destination-excerpt">L'ultime évasion au cœur d'un lagon cristallin.</p>
                </div>
            </div>
        </div>
    </section>

    <!-- Experience Section -->
    <section class="experience" id="experience">
        <div class="experience-header">
            <span class="section-eyebrow">L'expérience Azure</span>
            <h2 class="section-title">Chaque détail compte</h2>
        </div>
        <div class="experience-grid">
            <div class="experience-item">
                <div class="experience-icon">⚓</div>
                <h4 class="experience-title">Équipage expert</h4>
                <p class="experience-text">Capitaine chevronné et personnel de bord formé aux plus hauts standards.</p>
            </div>
            <div class="experience-item">
                <div class="experience-icon">🍽</div>
                <h4 class="experience-title">Chef privé</h4>
                <p class="experience-text">Gastronomie raffinée préparée selon vos goûts et préférences.</p>
            </div>
            <div class="experience-item">
                <div class="experience-icon">🏊</div>
                <h4 class="experience-title">Water toys</h4>
                <p class="experience-text">Jet-ski, paddle, plongée, seabob et tender pour vos excursions.</p>
            </div>
            <div class="experience-item">
                <div class="experience-icon">🛎</div>
                <h4 class="experience-title">Conciergerie</h4>
                <p class="experience-text">Réservations restaurants, hélicoptères, événements sur mesure.</p>
            </div>
        </div>
    </section>

    <!-- Contact Section -->
    <section class="contact" id="contact">
        <div class="contact-bg-text">Azure</div>
        <div class="contact-container">
            <div class="contact-header">
                <span class="section-eyebrow">Réservation</span>
                <h2 class="contact-title">Planifiez votre croisière</h2>
                <p class="contact-subtitle">Notre équipe vous répond sous 24 heures</p>
            </div>
            <form class="contact-form">
                <div class="form-grid">
                    <div class="form-group">
                        <label class="form-label">Nom complet</label>
                        <input type="text" class="form-input" placeholder="Votre nom">
                    </div>
                    <div class="form-group">
                        <label class="form-label">Email</label>
                        <input type="email" class="form-input" placeholder="votre@email.com">
                    </div>
                    <div class="form-group">
                        <label class="form-label">Destination souhaitée</label>
                        <select class="form-select">
                            <option value="">Sélectionnez</option>
                            <option value="cote-azur">Côte d'Azur</option>
                            <option value="cyclades">Cyclades</option>
                            <option value="caraibes">Caraïbes</option>
                            <option value="croatie">Croatie</option>
                            <option value="maldives">Maldives</option>
                            <option value="autre">Autre destination</option>
                        </select>
                    </div>
                    <div class="form-group">
                        <label class="form-label">Type de yacht</label>
                        <select class="form-select">
                            <option value="">Sélectionnez</option>
                            <option value="motor">Motor Yacht</option>
                            <option value="sailing">Sailing Yacht</option>
                            <option value="catamaran">Catamaran</option>
                        </select>
                    </div>
                    <div class="form-group">
                        <label class="form-label">Nombre d'invités</label>
                        <input type="text" class="form-input" placeholder="Nombre de personnes">
                    </div>
                    <div class="form-group">
                        <label class="form-label">Dates souhaitées</label>
                        <input type="text" class="form-input" placeholder="Du ... au ...">
                    </div>
                    <div class="form-group full">
                        <label class="form-label">Vos souhaits particuliers</label>
                        <textarea class="form-textarea" placeholder="Décrivez votre croisière idéale..."></textarea>
                    </div>
                    <div class="form-submit">
                        <button type="submit">Demander un devis</button>
                    </div>
                </div>
            </form>
        </div>
    </section>

    <!-- Footer -->
    <footer class="footer">
        <div class="footer-content">
            <div class="footer-brand">
                <span class="footer-brand-icon">⛵</span>
                <span class="footer-brand-text">Azure</span>
            </div>
            <div class="footer-links">
                <a href="#about">À propos</a>
                <a href="#fleet">La flotte</a>
                <a href="#destinations">Destinations</a>
                <a href="#contact">Contact</a>
            </div>
            <span class="footer-copy">© 2024 AZURE — Yachts de Prestige</span>
        </div>
    </footer>

    <!-- Demo Badge -->
    <a href="{{ url('/') }}" class="demo-badge">
        <div class="demo-badge-dot"></div>
        <span class="demo-badge-text">Site démo par <strong>Soufiane Simmou</strong></span>
    </a>

    <script src="https://cdnjs.cloudflare.com/ajax/libs/gsap/3.12.2/gsap.min.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/gsap/3.12.2/ScrollTrigger.min.js"></script>
    <script>
        gsap.registerPlugin(ScrollTrigger);

        // Preloader
        gsap.to('.preloader', {
            opacity: 0,
            duration: 0.8,
            delay: 2.5,
            ease: 'power2.out',
            onComplete: () => {
                document.querySelector('.preloader').style.display = 'none';
                initAnimations();
            }
        });

        // Nav scroll
        window.addEventListener('scroll', () => {
            const nav = document.getElementById('nav');
            if (window.scrollY > 100) {
                nav.classList.add('scrolled');
            } else {
                nav.classList.remove('scrolled');
            }
        });

        function initAnimations() {
            // Hero animations
            gsap.to('.hero-subtitle', {
                opacity: 1,
                x: 0,
                duration: 1,
                ease: 'power3.out'
            });

            gsap.to('.hero-title', {
                opacity: 1,
                duration: 0.1,
                onComplete: () => {
                    gsap.to('.hero-title', {
                        y: 0,
                        duration: 1.2,
                        ease: 'power4.out',
                        delay: 0.2
                    });
                }
            });

            gsap.to('.hero-desc', {
                opacity: 1,
                y: 0,
                duration: 1,
                delay: 0.6,
                ease: 'power3.out'
            });

            gsap.to('.hero-cta', {
                opacity: 1,
                y: 0,
                duration: 1,
                delay: 0.8,
                ease: 'power3.out'
            });

            gsap.to('.hero-scroll', {
                opacity: 1,
                duration: 0.8,
                delay: 1.2
            });

            // About section
            gsap.from('.about-visual', {
                scrollTrigger: {
                    trigger: '.about',
                    start: 'top 60%'
                },
                opacity: 0,
                x: -50,
                duration: 1.2,
                ease: 'power3.out'
            });

            gsap.from('.about-content > *', {
                scrollTrigger: {
                    trigger: '.about-content',
                    start: 'top 70%'
                },
                opacity: 0,
                y: 40,
                duration: 1,
                stagger: 0.15,
                ease: 'power3.out'
            });

            // Fleet section
            gsap.from('.fleet-header > *', {
                scrollTrigger: {
                    trigger: '.fleet',
                    start: 'top 70%'
                },
                opacity: 0,
                y: 40,
                duration: 1,
                stagger: 0.15,
                ease: 'power3.out'
            });

            gsap.from('.yacht-card', {
                scrollTrigger: {
                    trigger: '.fleet-grid',
                    start: 'top 80%'
                },
                opacity: 0,
                y: 60,
                duration: 0.8,
                stagger: 0.15,
                ease: 'power3.out'
            });

            // Destinations section
            gsap.from('.destinations-header > *', {
                scrollTrigger: {
                    trigger: '.destinations',
                    start: 'top 70%'
                },
                opacity: 0,
                y: 40,
                duration: 1,
                stagger: 0.15,
                ease: 'power3.out'
            });

            gsap.from('.destination-card', {
                scrollTrigger: {
                    trigger: '.destinations-track',
                    start: 'top 80%'
                },
                opacity: 0,
                y: 60,
                duration: 0.8,
                stagger: 0.12,
                ease: 'power3.out'
            });

            // Experience section
            gsap.from('.experience-header > *', {
                scrollTrigger: {
                    trigger: '.experience',
                    start: 'top 70%'
                },
                opacity: 0,
                y: 40,
                duration: 1,
                stagger: 0.15,
                ease: 'power3.out'
            });

            gsap.from('.experience-item', {
                scrollTrigger: {
                    trigger: '.experience-grid',
                    start: 'top 80%'
                },
                opacity: 0,
                scale: 0.9,
                duration: 0.8,
                stagger: 0.1,
                ease: 'power3.out'
            });

            // Contact section
            gsap.from('.contact-header > *', {
                scrollTrigger: {
                    trigger: '.contact',
                    start: 'top 70%'
                },
                opacity: 0,
                y: 40,
                duration: 1,
                stagger: 0.15,
                ease: 'power3.out'
            });

            gsap.from('.contact-form', {
                scrollTrigger: {
                    trigger: '.contact-form',
                    start: 'top 80%'
                },
                opacity: 0,
                y: 40,
                duration: 1,
                ease: 'power3.out'
            });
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
