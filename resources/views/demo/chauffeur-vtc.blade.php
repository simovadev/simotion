<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>NOIR — Chauffeur Privé d'Élite</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Libre+Baskerville:ital,wght@0,400;0,700;1,400&family=Syne:wght@400;500;600;700&display=swap" rel="stylesheet">
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        :root {
            --black: #000000;
            --carbon: #080808;
            --graphite: #111111;
            --charcoal: #1a1a1a;
            --smoke: #2a2a2a;
            --ash: #666666;
            --silver: #999999;
            --pearl: #cccccc;
            --white: #ffffff;
            --crimson: #c41e3a;
            --crimson-glow: rgba(196, 30, 58, 0.2);
        }

        html {
            scroll-behavior: smooth;
        }

        body {
            font-family: 'Syne', sans-serif;
            background: var(--black);
            color: var(--pearl);
            overflow-x: hidden;
        }

        /* Preloader - Speedometer */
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

        .speedometer {
            width: 140px;
            height: 140px;
            position: relative;
        }

        .speedometer-ring {
            width: 100%;
            height: 100%;
            border: 2px solid var(--charcoal);
            border-radius: 50%;
            position: relative;
        }

        .speedometer-ring::before {
            content: '';
            position: absolute;
            top: 50%;
            left: 50%;
            width: 60px;
            height: 3px;
            background: linear-gradient(90deg, var(--crimson), transparent);
            transform-origin: left center;
            animation: speedoNeedle 2s ease-in-out infinite;
        }

        .speedometer-ring::after {
            content: '';
            position: absolute;
            top: 50%;
            left: 50%;
            width: 12px;
            height: 12px;
            background: var(--crimson);
            border-radius: 50%;
            transform: translate(-50%, -50%);
            box-shadow: 0 0 20px var(--crimson);
        }

        @keyframes speedoNeedle {
            0%, 100% { transform: rotate(-45deg); }
            50% { transform: rotate(45deg); }
        }

        .preloader-text {
            font-family: 'Libre Baskerville', serif;
            font-size: 1.5rem;
            letter-spacing: 0.5em;
            color: var(--white);
            margin-top: 3rem;
            text-transform: uppercase;
        }

        /* Navigation - Vertical Side */
        .nav {
            position: fixed;
            left: 0;
            top: 0;
            bottom: 0;
            width: 80px;
            background: rgba(0, 0, 0, 0.5);
            backdrop-filter: blur(20px);
            z-index: 100;
            display: flex;
            flex-direction: column;
            align-items: center;
            justify-content: space-between;
            padding: 2rem 0;
            border-right: 1px solid var(--charcoal);
        }

        .nav-logo {
            writing-mode: vertical-rl;
            transform: rotate(180deg);
            font-family: 'Libre Baskerville', serif;
            font-size: 1rem;
            letter-spacing: 0.4em;
            color: var(--white);
            text-decoration: none;
            text-transform: uppercase;
        }

        .nav-links {
            display: flex;
            flex-direction: column;
            gap: 2rem;
            align-items: center;
        }

        .nav-links a {
            writing-mode: vertical-rl;
            transform: rotate(180deg);
            font-size: 0.65rem;
            letter-spacing: 0.15em;
            text-transform: uppercase;
            color: var(--ash);
            text-decoration: none;
            transition: color 0.3s;
            position: relative;
        }

        .nav-links a::before {
            content: '';
            position: absolute;
            left: 50%;
            bottom: -10px;
            width: 4px;
            height: 4px;
            background: var(--crimson);
            border-radius: 50%;
            transform: translateX(-50%) scale(0);
            transition: transform 0.3s;
        }

        .nav-links a:hover {
            color: var(--white);
        }

        .nav-links a:hover::before {
            transform: translateX(-50%) scale(1);
        }

        .nav-cta {
            width: 50px;
            height: 50px;
            border: 1px solid var(--crimson);
            display: flex;
            align-items: center;
            justify-content: center;
            color: var(--crimson);
            text-decoration: none;
            font-size: 1.2rem;
            transition: all 0.4s;
        }

        .nav-cta:hover {
            background: var(--crimson);
            color: var(--white);
        }

        /* Top Bar */
        .top-bar {
            position: fixed;
            top: 0;
            left: 80px;
            right: 0;
            height: 60px;
            background: rgba(0, 0, 0, 0.5);
            backdrop-filter: blur(20px);
            z-index: 99;
            display: flex;
            align-items: center;
            justify-content: flex-end;
            padding: 0 3rem;
            gap: 3rem;
            border-bottom: 1px solid var(--charcoal);
        }

        .top-bar-phone {
            font-size: 0.85rem;
            color: var(--pearl);
            text-decoration: none;
            display: flex;
            align-items: center;
            gap: 0.5rem;
        }

        .top-bar-phone::before {
            content: '';
            width: 8px;
            height: 8px;
            background: var(--crimson);
            border-radius: 50%;
            animation: phonePulse 2s infinite;
        }

        @keyframes phonePulse {
            0%, 100% { opacity: 1; transform: scale(1); }
            50% { opacity: 0.5; transform: scale(1.2); }
        }

        .top-bar-btn {
            padding: 0.75rem 2rem;
            font-size: 0.7rem;
            font-weight: 600;
            letter-spacing: 0.15em;
            text-transform: uppercase;
            background: var(--crimson);
            color: var(--white);
            text-decoration: none;
            transition: all 0.4s;
        }

        .top-bar-btn:hover {
            background: var(--white);
            color: var(--black);
        }

        /* Main Content Wrapper */
        .main-content {
            margin-left: 80px;
        }

        /* Hero - Full Screen Dramatic */
        .hero {
            height: 100vh;
            position: relative;
            overflow: hidden;
            display: flex;
            align-items: flex-end;
        }

        .hero-bg {
            position: absolute;
            inset: 0;
        }

        .hero-bg img {
            width: 100%;
            height: 100%;
            object-fit: cover;
            filter: brightness(0.25) contrast(1.2);
        }

        .hero-gradient {
            position: absolute;
            inset: 0;
            background: linear-gradient(
                to top,
                var(--black) 0%,
                transparent 40%,
                transparent 60%,
                rgba(0,0,0,0.5) 100%
            );
        }

        .hero-red-line {
            position: absolute;
            left: 0;
            right: 0;
            bottom: 30%;
            height: 2px;
            background: linear-gradient(90deg, transparent, var(--crimson), transparent);
            opacity: 0.3;
        }

        .hero-content {
            position: relative;
            z-index: 2;
            padding: 6rem 5rem;
            max-width: 900px;
        }

        .hero-badge {
            display: inline-flex;
            align-items: center;
            gap: 1rem;
            padding: 0.75rem 1.5rem;
            background: var(--crimson-glow);
            border: 1px solid var(--crimson);
            margin-bottom: 2rem;
            opacity: 0;
            transform: translateY(20px);
        }

        .hero-badge-dot {
            width: 8px;
            height: 8px;
            background: var(--crimson);
            border-radius: 50%;
        }

        .hero-badge-text {
            font-size: 0.7rem;
            letter-spacing: 0.2em;
            text-transform: uppercase;
            color: var(--crimson);
        }

        .hero-title {
            font-family: 'Libre Baskerville', serif;
            font-size: clamp(3rem, 8vw, 6rem);
            font-weight: 400;
            line-height: 1.1;
            color: var(--white);
            margin-bottom: 2rem;
        }

        .hero-title span {
            display: block;
            overflow: hidden;
        }

        .hero-title span em {
            display: inline-block;
            transform: translateY(100%);
        }

        .hero-title .highlight {
            color: var(--crimson);
            font-style: italic;
        }

        .hero-desc {
            font-size: 1.1rem;
            font-weight: 400;
            line-height: 1.9;
            color: var(--silver);
            max-width: 500px;
            margin-bottom: 3rem;
            opacity: 0;
            transform: translateY(20px);
        }

        .hero-ctas {
            display: flex;
            gap: 1.5rem;
            opacity: 0;
            transform: translateY(20px);
        }

        .hero-btn {
            padding: 1.25rem 3rem;
            font-size: 0.75rem;
            font-weight: 600;
            letter-spacing: 0.2em;
            text-transform: uppercase;
            text-decoration: none;
            transition: all 0.4s;
        }

        .hero-btn-primary {
            background: var(--crimson);
            color: var(--white);
        }

        .hero-btn-primary:hover {
            background: var(--white);
            color: var(--black);
            box-shadow: 0 20px 50px rgba(196, 30, 58, 0.3);
        }

        .hero-btn-outline {
            border: 1px solid var(--smoke);
            color: var(--pearl);
        }

        .hero-btn-outline:hover {
            border-color: var(--crimson);
            color: var(--crimson);
        }

        .hero-stats {
            position: absolute;
            right: 5rem;
            bottom: 6rem;
            display: flex;
            gap: 4rem;
            opacity: 0;
        }

        .hero-stat {
            text-align: center;
        }

        .hero-stat-value {
            font-family: 'Libre Baskerville', serif;
            font-size: 3.5rem;
            color: var(--white);
            line-height: 1;
        }

        .hero-stat-label {
            font-size: 0.6rem;
            letter-spacing: 0.2em;
            text-transform: uppercase;
            color: var(--crimson);
            margin-top: 0.5rem;
        }

        /* Section: Manifesto - Typography Focus */
        .manifesto {
            padding: 15rem 5rem;
            position: relative;
            background: var(--carbon);
        }

        .manifesto-number {
            position: absolute;
            top: 8rem;
            right: 5rem;
            font-family: 'Libre Baskerville', serif;
            font-size: 15rem;
            color: var(--graphite);
            line-height: 1;
            pointer-events: none;
        }

        .manifesto-content {
            max-width: 800px;
            position: relative;
            z-index: 1;
        }

        .section-label {
            display: inline-flex;
            align-items: center;
            gap: 1rem;
            font-size: 0.65rem;
            letter-spacing: 0.3em;
            text-transform: uppercase;
            color: var(--crimson);
            margin-bottom: 3rem;
        }

        .section-label::before {
            content: '';
            width: 40px;
            height: 1px;
            background: var(--crimson);
        }

        .manifesto-text {
            font-family: 'Libre Baskerville', serif;
            font-size: clamp(1.5rem, 3vw, 2.5rem);
            font-weight: 400;
            line-height: 1.6;
            color: var(--white);
        }

        .manifesto-text span {
            color: var(--crimson);
        }

        .manifesto-signature {
            margin-top: 4rem;
            padding-top: 3rem;
            border-top: 1px solid var(--charcoal);
            display: flex;
            gap: 6rem;
        }

        .manifesto-metric {
            text-align: left;
        }

        .manifesto-metric-value {
            font-size: 3rem;
            font-weight: 600;
            color: var(--white);
            line-height: 1;
        }

        .manifesto-metric-label {
            font-size: 0.7rem;
            letter-spacing: 0.15em;
            text-transform: uppercase;
            color: var(--ash);
            margin-top: 0.75rem;
        }

        /* Section: Services - Dramatic Grid */
        .services {
            padding: 0;
            display: grid;
            grid-template-columns: repeat(2, 1fr);
            min-height: 100vh;
        }

        .service-block {
            position: relative;
            min-height: 50vh;
            overflow: hidden;
            cursor: pointer;
        }

        .service-block-bg {
            position: absolute;
            inset: 0;
            transition: transform 0.8s ease;
        }

        .service-block-bg img {
            width: 100%;
            height: 100%;
            object-fit: cover;
            filter: brightness(0.3) saturate(0.8);
            transition: all 0.8s ease;
        }

        .service-block:hover .service-block-bg {
            transform: scale(1.05);
        }

        .service-block:hover .service-block-bg img {
            filter: brightness(0.4) saturate(1);
        }

        .service-block-overlay {
            position: absolute;
            inset: 0;
            background: linear-gradient(135deg, rgba(0,0,0,0.7) 0%, transparent 50%);
        }

        .service-block-content {
            position: absolute;
            inset: 0;
            padding: 3rem;
            display: flex;
            flex-direction: column;
            justify-content: flex-end;
        }

        .service-block-number {
            position: absolute;
            top: 2rem;
            left: 3rem;
            font-family: 'Libre Baskerville', serif;
            font-size: 5rem;
            color: rgba(196, 30, 58, 0.2);
            line-height: 1;
        }

        .service-block-icon {
            width: 60px;
            height: 60px;
            border: 1px solid var(--crimson);
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 1.5rem;
            margin-bottom: 2rem;
            transition: all 0.4s;
        }

        .service-block:hover .service-block-icon {
            background: var(--crimson);
        }

        .service-block-title {
            font-family: 'Libre Baskerville', serif;
            font-size: 2rem;
            color: var(--white);
            margin-bottom: 1rem;
        }

        .service-block-desc {
            font-size: 0.95rem;
            font-weight: 400;
            line-height: 1.8;
            color: var(--silver);
            max-width: 350px;
            opacity: 0;
            transform: translateY(20px);
            transition: all 0.5s ease 0.1s;
        }

        .service-block:hover .service-block-desc {
            opacity: 1;
            transform: translateY(0);
        }

        /* Section: Fleet - Horizontal Showcase */
        .fleet {
            padding: 12rem 5rem;
            background: var(--black);
            overflow: hidden;
        }

        .fleet-header {
            display: flex;
            justify-content: space-between;
            align-items: flex-end;
            margin-bottom: 5rem;
        }

        .section-title {
            font-family: 'Libre Baskerville', serif;
            font-size: clamp(2rem, 4vw, 3.5rem);
            font-weight: 400;
            color: var(--white);
        }

        .fleet-nav {
            display: flex;
            gap: 1rem;
        }

        .fleet-nav-btn {
            width: 50px;
            height: 50px;
            border: 1px solid var(--smoke);
            background: transparent;
            color: var(--silver);
            cursor: pointer;
            transition: all 0.3s;
        }

        .fleet-nav-btn:hover {
            border-color: var(--crimson);
            color: var(--crimson);
            background: var(--crimson-glow);
        }

        .fleet-track {
            display: flex;
            gap: 3rem;
        }

        .fleet-card {
            flex: 0 0 450px;
            position: relative;
            background: var(--graphite);
            overflow: hidden;
        }

        .fleet-card-image {
            width: 100%;
            height: 300px;
            overflow: hidden;
            position: relative;
        }

        .fleet-card-image img {
            width: 100%;
            height: 100%;
            object-fit: cover;
            transition: transform 0.6s ease;
        }

        .fleet-card:hover .fleet-card-image img {
            transform: scale(1.1);
        }

        .fleet-card-badge {
            position: absolute;
            top: 1.5rem;
            left: 1.5rem;
            padding: 0.5rem 1rem;
            background: var(--crimson);
            font-size: 0.6rem;
            font-weight: 600;
            letter-spacing: 0.15em;
            text-transform: uppercase;
            color: var(--white);
        }

        .fleet-card-content {
            padding: 2rem;
        }

        .fleet-card-name {
            font-family: 'Libre Baskerville', serif;
            font-size: 1.75rem;
            color: var(--white);
            margin-bottom: 0.5rem;
        }

        .fleet-card-type {
            font-size: 0.7rem;
            letter-spacing: 0.2em;
            text-transform: uppercase;
            color: var(--crimson);
            margin-bottom: 1.5rem;
        }

        .fleet-card-specs {
            display: flex;
            gap: 2rem;
            padding-top: 1.5rem;
            border-top: 1px solid var(--charcoal);
        }

        .fleet-card-spec {
            text-align: center;
        }

        .fleet-card-spec-value {
            font-size: 1.5rem;
            font-weight: 600;
            color: var(--white);
        }

        .fleet-card-spec-label {
            font-size: 0.6rem;
            letter-spacing: 0.1em;
            text-transform: uppercase;
            color: var(--ash);
            margin-top: 0.25rem;
        }

        .fleet-card-price {
            position: absolute;
            bottom: 0;
            left: 0;
            right: 0;
            padding: 1rem 2rem;
            background: var(--black);
            display: flex;
            justify-content: space-between;
            align-items: center;
            transform: translateY(100%);
            transition: transform 0.4s ease;
        }

        .fleet-card:hover .fleet-card-price {
            transform: translateY(0);
        }

        .fleet-card-price-text {
            font-size: 0.65rem;
            letter-spacing: 0.15em;
            text-transform: uppercase;
            color: var(--ash);
        }

        .fleet-card-price-value {
            font-family: 'Libre Baskerville', serif;
            font-size: 1.5rem;
            color: var(--crimson);
        }

        /* Section: Promise - Cinematic */
        .promise {
            min-height: 100vh;
            display: flex;
            align-items: center;
            position: relative;
            overflow: hidden;
        }

        .promise-bg {
            position: absolute;
            inset: 0;
        }

        .promise-bg img {
            width: 100%;
            height: 100%;
            object-fit: cover;
            filter: brightness(0.2);
        }

        .promise-overlay {
            position: absolute;
            inset: 0;
            background: linear-gradient(90deg, var(--black) 0%, transparent 60%);
        }

        .promise-content {
            position: relative;
            z-index: 1;
            padding: 5rem;
            max-width: 700px;
        }

        .promise-quote {
            font-family: 'Libre Baskerville', serif;
            font-size: clamp(2rem, 4vw, 3rem);
            font-weight: 400;
            font-style: italic;
            line-height: 1.5;
            color: var(--white);
            margin-bottom: 3rem;
        }

        .promise-quote::before {
            content: '"';
            display: block;
            font-size: 6rem;
            color: var(--crimson);
            line-height: 0.5;
            margin-bottom: 2rem;
        }

        .promise-author {
            display: flex;
            align-items: center;
            gap: 1.5rem;
        }

        .promise-author-line {
            width: 60px;
            height: 1px;
            background: var(--crimson);
        }

        .promise-author-text {
            font-size: 0.7rem;
            letter-spacing: 0.2em;
            text-transform: uppercase;
            color: var(--silver);
        }

        .promise-features {
            position: absolute;
            right: 5rem;
            top: 50%;
            transform: translateY(-50%);
            display: flex;
            flex-direction: column;
            gap: 3rem;
        }

        .promise-feature {
            display: flex;
            align-items: center;
            gap: 1.5rem;
        }

        .promise-feature-icon {
            width: 50px;
            height: 50px;
            border: 1px solid var(--smoke);
            display: flex;
            align-items: center;
            justify-content: center;
            color: var(--crimson);
            font-size: 1.25rem;
        }

        .promise-feature-text {
            font-size: 0.9rem;
            color: var(--pearl);
        }

        /* Section: Contact - Split Design */
        .contact {
            display: grid;
            grid-template-columns: 1.2fr 1fr;
            min-height: 100vh;
        }

        .contact-form-side {
            background: var(--graphite);
            padding: 6rem 5rem;
            display: flex;
            flex-direction: column;
            justify-content: center;
        }

        .contact-form-header {
            margin-bottom: 3rem;
        }

        .contact-form-title {
            font-family: 'Libre Baskerville', serif;
            font-size: 2.5rem;
            color: var(--white);
            margin-bottom: 1rem;
        }

        .contact-form-subtitle {
            font-size: 1rem;
            color: var(--silver);
        }

        .contact-form {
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
            position: relative;
        }

        .form-label {
            display: block;
            font-size: 0.65rem;
            letter-spacing: 0.2em;
            text-transform: uppercase;
            color: var(--crimson);
            margin-bottom: 0.75rem;
        }

        .form-input,
        .form-select,
        .form-textarea {
            width: 100%;
            padding: 1rem 0;
            font-family: 'Syne', sans-serif;
            font-size: 1rem;
            background: transparent;
            border: none;
            border-bottom: 1px solid var(--smoke);
            color: var(--white);
            transition: border-color 0.3s;
        }

        .form-input::placeholder {
            color: var(--ash);
        }

        .form-input:focus,
        .form-select:focus,
        .form-textarea:focus {
            outline: none;
            border-color: var(--crimson);
        }

        .form-select {
            cursor: pointer;
        }

        .form-select option {
            background: var(--graphite);
            color: var(--white);
        }

        .form-textarea {
            min-height: 100px;
            resize: none;
        }

        .form-submit {
            margin-top: 2rem;
        }

        .form-submit button {
            width: 100%;
            padding: 1.5rem;
            font-family: 'Syne', sans-serif;
            font-size: 0.75rem;
            font-weight: 600;
            letter-spacing: 0.25em;
            text-transform: uppercase;
            background: var(--crimson);
            color: var(--white);
            border: none;
            cursor: pointer;
            transition: all 0.4s;
        }

        .form-submit button:hover {
            background: var(--white);
            color: var(--black);
        }

        .contact-info-side {
            background: var(--carbon);
            padding: 6rem 4rem;
            display: flex;
            flex-direction: column;
            justify-content: center;
            position: relative;
        }

        .contact-info-side::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            width: 1px;
            height: 100%;
            background: linear-gradient(to bottom, transparent, var(--crimson), transparent);
        }

        .contact-info-item {
            padding: 2rem 0;
            border-bottom: 1px solid var(--charcoal);
        }

        .contact-info-item:last-child {
            border-bottom: none;
        }

        .contact-info-label {
            font-size: 0.6rem;
            letter-spacing: 0.25em;
            text-transform: uppercase;
            color: var(--crimson);
            margin-bottom: 0.75rem;
        }

        .contact-info-value {
            font-family: 'Libre Baskerville', serif;
            font-size: 1.25rem;
            color: var(--white);
        }

        .contact-info-value a {
            color: var(--white);
            text-decoration: none;
            transition: color 0.3s;
        }

        .contact-info-value a:hover {
            color: var(--crimson);
        }

        .contact-hours {
            margin-top: 3rem;
            padding: 2rem;
            background: var(--charcoal);
        }

        .contact-hours-title {
            font-size: 0.65rem;
            letter-spacing: 0.2em;
            text-transform: uppercase;
            color: var(--crimson);
            margin-bottom: 1rem;
        }

        .contact-hours-text {
            font-size: 0.9rem;
            color: var(--pearl);
            line-height: 1.8;
        }

        /* Footer */
        .footer {
            padding: 3rem 5rem;
            background: var(--black);
            border-top: 1px solid var(--charcoal);
            display: flex;
            justify-content: space-between;
            align-items: center;
        }

        .footer-logo {
            font-family: 'Libre Baskerville', serif;
            font-size: 1.25rem;
            color: var(--white);
            letter-spacing: 0.3em;
        }

        .footer-links {
            display: flex;
            gap: 3rem;
        }

        .footer-links a {
            font-size: 0.65rem;
            letter-spacing: 0.15em;
            text-transform: uppercase;
            color: var(--ash);
            text-decoration: none;
            transition: color 0.3s;
        }

        .footer-links a:hover {
            color: var(--crimson);
        }

        .footer-copy {
            font-size: 0.6rem;
            color: var(--smoke);
        }

        /* Demo Badge */
        .demo-badge {
            position: fixed;
            bottom: 2rem;
            right: 2rem;
            padding: 1rem 1.5rem;
            background: rgba(0, 0, 0, 0.9);
            border: 1px solid var(--charcoal);
            text-decoration: none;
            display: flex;
            align-items: center;
            gap: 0.75rem;
            z-index: 100;
            transition: all 0.3s ease;
        }

        .demo-badge:hover {
            border-color: var(--crimson);
            transform: translateY(-3px);
        }

        .demo-badge-dot {
            width: 6px;
            height: 6px;
            background: var(--crimson);
            border-radius: 50%;
            animation: pulse 2s infinite;
        }

        @keyframes pulse {
            0%, 100% { opacity: 1; }
            50% { opacity: 0.4; }
        }

        .demo-badge-text {
            font-size: 0.6rem;
            letter-spacing: 0.1em;
            text-transform: uppercase;
            color: var(--ash);
        }

        .demo-badge-text strong {
            color: var(--pearl);
        }

        /* Responsive */
        @media (max-width: 1200px) {
            .fleet-track {
                overflow-x: auto;
                padding-bottom: 2rem;
            }

            .promise-features {
                display: none;
            }
        }

        @media (max-width: 1024px) {
            .nav {
                width: 100%;
                height: 60px;
                flex-direction: row;
                padding: 0 2rem;
                border-right: none;
                border-bottom: 1px solid var(--charcoal);
            }

            .nav-logo {
                writing-mode: horizontal-tb;
                transform: none;
            }

            .nav-links {
                flex-direction: row;
            }

            .nav-links a {
                writing-mode: horizontal-tb;
                transform: none;
            }

            .top-bar {
                display: none;
            }

            .main-content {
                margin-left: 0;
                margin-top: 60px;
            }

            .hero-content {
                padding: 4rem 2rem;
            }

            .hero-stats {
                display: none;
            }

            .manifesto {
                padding: 8rem 2rem;
            }

            .manifesto-number {
                font-size: 8rem;
                top: 4rem;
                right: 2rem;
            }

            .manifesto-signature {
                flex-wrap: wrap;
                gap: 3rem;
            }

            .services {
                grid-template-columns: 1fr;
            }

            .fleet {
                padding: 8rem 2rem;
            }

            .fleet-header {
                flex-direction: column;
                align-items: flex-start;
                gap: 2rem;
            }

            .fleet-card {
                flex: 0 0 350px;
            }

            .promise-content {
                padding: 4rem 2rem;
                max-width: 100%;
            }

            .contact {
                grid-template-columns: 1fr;
            }

            .contact-form-side {
                padding: 4rem 2rem;
            }

            .contact-info-side {
                padding: 4rem 2rem;
            }

            .form-row {
                grid-template-columns: 1fr;
            }

            .footer {
                flex-direction: column;
                gap: 2rem;
                text-align: center;
                padding: 2rem;
            }
        }

        @media (max-width: 640px) {
            .hero-title {
                font-size: 2.5rem;
            }

            .hero-ctas {
                flex-direction: column;
            }

            .hero-btn {
                text-align: center;
            }

            .manifesto-metric-value {
                font-size: 2rem;
            }

            .service-block-title {
                font-size: 1.5rem;
            }

            .fleet-card {
                flex: 0 0 300px;
            }

            .promise-quote {
                font-size: 1.5rem;
            }
        }
    </style>
</head>
<body>
    <!-- Preloader -->
    <div class="preloader" id="preloader">
        <div class="speedometer">
            <div class="speedometer-ring"></div>
        </div>
        <div class="preloader-text">Noir</div>
    </div>

    <!-- Navigation -->
    <nav class="nav">
        <a href="#" class="nav-logo">NOIR</a>
        <div class="nav-links">
            <a href="#manifesto">Philosophie</a>
            <a href="#services">Services</a>
            <a href="#fleet">Flotte</a>
            <a href="#contact">Contact</a>
        </div>
        <a href="#contact" class="nav-cta">+</a>
    </nav>

    <!-- Top Bar -->
    <div class="top-bar">
        <a href="tel:+33600000000" class="top-bar-phone">+33 6 00 00 00 00</a>
        <a href="#contact" class="top-bar-btn">Réserver</a>
    </div>

    <!-- Main Content -->
    <div class="main-content">
        <!-- Hero -->
        <section class="hero">
            <div class="hero-bg">
                <img src="https://images.unsplash.com/photo-1549317661-bd32c8ce0db2?w=1920&auto=format&fit=crop&q=80" alt="Mercedes de luxe">
            </div>
            <div class="hero-gradient"></div>
            <div class="hero-red-line"></div>
            <div class="hero-content">
                <div class="hero-badge">
                    <span class="hero-badge-dot"></span>
                    <span class="hero-badge-text">Disponible 24h/24</span>
                </div>
                <h1 class="hero-title">
                    <span><em>L'élégance</em></span>
                    <span><em>en</em> <em class="highlight">mouvement</em></span>
                </h1>
                <p class="hero-desc">Votre temps est précieux. Notre mission : vous offrir des déplacements d'exception où chaque détail est orchestré pour votre confort absolu.</p>
                <div class="hero-ctas">
                    <a href="#contact" class="hero-btn hero-btn-primary">Réserver maintenant</a>
                    <a href="#fleet" class="hero-btn hero-btn-outline">Notre flotte</a>
                </div>
            </div>
            <div class="hero-stats">
                <div class="hero-stat">
                    <div class="hero-stat-value">15</div>
                    <div class="hero-stat-label">Min de délai</div>
                </div>
                <div class="hero-stat">
                    <div class="hero-stat-value">98%</div>
                    <div class="hero-stat-label">Satisfaction</div>
                </div>
            </div>
        </section>

        <!-- Manifesto -->
        <section class="manifesto" id="manifesto">
            <div class="manifesto-number">01</div>
            <div class="manifesto-content">
                <span class="section-label">Notre philosophie</span>
                <p class="manifesto-text">
                    Nous ne proposons pas simplement un trajet. Nous créons une <span>expérience</span> où chaque instant devient un moment de sérénité. Ponctualité absolue, discrétion totale, confort irréprochable.
                </p>
                <div class="manifesto-signature">
                    <div class="manifesto-metric">
                        <div class="manifesto-metric-value">12K+</div>
                        <div class="manifesto-metric-label">Trajets réalisés</div>
                    </div>
                    <div class="manifesto-metric">
                        <div class="manifesto-metric-value">24/7</div>
                        <div class="manifesto-metric-label">Disponibilité</div>
                    </div>
                    <div class="manifesto-metric">
                        <div class="manifesto-metric-value">0</div>
                        <div class="manifesto-metric-label">Compromis</div>
                    </div>
                </div>
            </div>
        </section>

        <!-- Services -->
        <section class="services" id="services">
            <div class="service-block">
                <div class="service-block-bg">
                    <img src="https://images.unsplash.com/photo-1436491865332-7a61a109cc05?w=800&auto=format&fit=crop&q=80" alt="Transfert aéroport">
                </div>
                <div class="service-block-overlay"></div>
                <div class="service-block-content">
                    <div class="service-block-number">01</div>
                    <div class="service-block-icon">✈</div>
                    <h3 class="service-block-title">Transferts Aéroports</h3>
                    <p class="service-block-desc">Accueil personnalisé avec pancarte, suivi des vols en temps réel, assistance bagages. CDG, Orly, Le Bourget.</p>
                </div>
            </div>
            <div class="service-block">
                <div class="service-block-bg">
                    <img src="https://images.unsplash.com/photo-1560472354-b33ff0c44a43?w=800&auto=format&fit=crop&q=80" alt="Business">
                </div>
                <div class="service-block-overlay"></div>
                <div class="service-block-content">
                    <div class="service-block-number">02</div>
                    <div class="service-block-icon">◆</div>
                    <h3 class="service-block-title">Déplacements Affaires</h3>
                    <p class="service-block-desc">Un bureau mobile avec WiFi haut débit et prises de recharge. Restez productif entre vos rendez-vous.</p>
                </div>
            </div>
            <div class="service-block">
                <div class="service-block-bg">
                    <img src="https://images.unsplash.com/photo-1519741497674-611481863552?w=800&auto=format&fit=crop&q=80" alt="Événements">
                </div>
                <div class="service-block-overlay"></div>
                <div class="service-block-content">
                    <div class="service-block-number">03</div>
                    <div class="service-block-icon">★</div>
                    <h3 class="service-block-title">Événements & Soirées</h3>
                    <p class="service-block-desc">Mariages, galas, soirées privées. Arrivez avec élégance, repartez en toute sécurité quelle que soit l'heure.</p>
                </div>
            </div>
            <div class="service-block">
                <div class="service-block-bg">
                    <img src="https://images.unsplash.com/photo-1469854523086-cc02fe5d8800?w=800&auto=format&fit=crop&q=80" alt="Longue distance">
                </div>
                <div class="service-block-overlay"></div>
                <div class="service-block-content">
                    <div class="service-block-number">04</div>
                    <div class="service-block-icon">→</div>
                    <h3 class="service-block-title">Longue Distance</h3>
                    <p class="service-block-desc">Paris-province ou voyages internationaux. Profitez du confort de nos véhicules pour vos longs trajets.</p>
                </div>
            </div>
        </section>

        <!-- Fleet -->
        <section class="fleet" id="fleet">
            <div class="fleet-header">
                <div>
                    <span class="section-label">Notre flotte</span>
                    <h2 class="section-title">Véhicules d'exception</h2>
                </div>
                <div class="fleet-nav">
                    <button class="fleet-nav-btn">←</button>
                    <button class="fleet-nav-btn">→</button>
                </div>
            </div>
            <div class="fleet-track">
                <div class="fleet-card">
                    <div class="fleet-card-image">
                        <img src="https://images.unsplash.com/photo-1563720360172-67b8f3dce741?w=800&auto=format&fit=crop&q=80" alt="Mercedes Classe S">
                        <span class="fleet-card-badge">First Class</span>
                    </div>
                    <div class="fleet-card-content">
                        <h3 class="fleet-card-name">Mercedes Classe S</h3>
                        <span class="fleet-card-type">Berline Luxe</span>
                        <div class="fleet-card-specs">
                            <div class="fleet-card-spec">
                                <div class="fleet-card-spec-value">4</div>
                                <div class="fleet-card-spec-label">Passagers</div>
                            </div>
                            <div class="fleet-card-spec">
                                <div class="fleet-card-spec-value">3</div>
                                <div class="fleet-card-spec-label">Bagages</div>
                            </div>
                            <div class="fleet-card-spec">
                                <div class="fleet-card-spec-value">WiFi</div>
                                <div class="fleet-card-spec-label">Équipement</div>
                            </div>
                        </div>
                    </div>
                    <div class="fleet-card-price">
                        <span class="fleet-card-price-text">À partir de</span>
                        <span class="fleet-card-price-value">95€/h</span>
                    </div>
                </div>
                <div class="fleet-card">
                    <div class="fleet-card-image">
                        <img src="https://images.unsplash.com/photo-1617814076367-b759c7d7e738?w=800&auto=format&fit=crop&q=80" alt="BMW Série 7">
                        <span class="fleet-card-badge">Business</span>
                    </div>
                    <div class="fleet-card-content">
                        <h3 class="fleet-card-name">BMW Série 7</h3>
                        <span class="fleet-card-type">Berline Premium</span>
                        <div class="fleet-card-specs">
                            <div class="fleet-card-spec">
                                <div class="fleet-card-spec-value">4</div>
                                <div class="fleet-card-spec-label">Passagers</div>
                            </div>
                            <div class="fleet-card-spec">
                                <div class="fleet-card-spec-value">3</div>
                                <div class="fleet-card-spec-label">Bagages</div>
                            </div>
                            <div class="fleet-card-spec">
                                <div class="fleet-card-spec-value">WiFi</div>
                                <div class="fleet-card-spec-label">Équipement</div>
                            </div>
                        </div>
                    </div>
                    <div class="fleet-card-price">
                        <span class="fleet-card-price-text">À partir de</span>
                        <span class="fleet-card-price-value">85€/h</span>
                    </div>
                </div>
                <div class="fleet-card">
                    <div class="fleet-card-image">
                        <img src="https://images.unsplash.com/photo-1606016159991-dfe4f2746ad5?w=800&auto=format&fit=crop&q=80" alt="Mercedes Classe V">
                        <span class="fleet-card-badge">Van VIP</span>
                    </div>
                    <div class="fleet-card-content">
                        <h3 class="fleet-card-name">Mercedes Classe V</h3>
                        <span class="fleet-card-type">Van Premium</span>
                        <div class="fleet-card-specs">
                            <div class="fleet-card-spec">
                                <div class="fleet-card-spec-value">7</div>
                                <div class="fleet-card-spec-label">Passagers</div>
                            </div>
                            <div class="fleet-card-spec">
                                <div class="fleet-card-spec-value">8</div>
                                <div class="fleet-card-spec-label">Bagages</div>
                            </div>
                            <div class="fleet-card-spec">
                                <div class="fleet-card-spec-value">WiFi</div>
                                <div class="fleet-card-spec-label">Équipement</div>
                            </div>
                        </div>
                    </div>
                    <div class="fleet-card-price">
                        <span class="fleet-card-price-text">À partir de</span>
                        <span class="fleet-card-price-value">120€/h</span>
                    </div>
                </div>
            </div>
        </section>

        <!-- Promise -->
        <section class="promise">
            <div class="promise-bg">
                <img src="https://images.unsplash.com/photo-1449965408869-eaa3f722e40d?w=1920&auto=format&fit=crop&q=80" alt="Chauffeur">
            </div>
            <div class="promise-overlay"></div>
            <div class="promise-content">
                <p class="promise-quote">
                    Le véritable luxe n'est pas ostentatoire. Il est dans l'attention portée à chaque détail, dans la fluidité d'un service qui anticipe vos besoins.
                </p>
                <div class="promise-author">
                    <div class="promise-author-line"></div>
                    <span class="promise-author-text">Notre engagement</span>
                </div>
            </div>
            <div class="promise-features">
                <div class="promise-feature">
                    <div class="promise-feature-icon">◈</div>
                    <span class="promise-feature-text">Ponctualité garantie</span>
                </div>
                <div class="promise-feature">
                    <div class="promise-feature-icon">◉</div>
                    <span class="promise-feature-text">Discrétion absolue</span>
                </div>
                <div class="promise-feature">
                    <div class="promise-feature-icon">✦</div>
                    <span class="promise-feature-text">Véhicules premium</span>
                </div>
                <div class="promise-feature">
                    <div class="promise-feature-icon">★</div>
                    <span class="promise-feature-text">Service personnalisé</span>
                </div>
            </div>
        </section>

        <!-- Contact -->
        <section class="contact" id="contact">
            <div class="contact-form-side">
                <div class="contact-form-header">
                    <span class="section-label">Réservation</span>
                    <h2 class="contact-form-title">Planifiez votre trajet</h2>
                    <p class="contact-form-subtitle">Notre équipe vous répond sous 30 minutes</p>
                </div>
                <form class="contact-form">
                    <div class="form-row">
                        <div class="form-group">
                            <label class="form-label">Nom complet</label>
                            <input type="text" class="form-input" placeholder="Votre nom">
                        </div>
                        <div class="form-group">
                            <label class="form-label">Téléphone</label>
                            <input type="tel" class="form-input" placeholder="+33 6 00 00 00 00">
                        </div>
                    </div>
                    <div class="form-row">
                        <div class="form-group">
                            <label class="form-label">Type de service</label>
                            <select class="form-select">
                                <option value="">Sélectionnez</option>
                                <option value="airport">Transfert aéroport</option>
                                <option value="business">Déplacement affaires</option>
                                <option value="event">Événement</option>
                                <option value="distance">Longue distance</option>
                            </select>
                        </div>
                        <div class="form-group">
                            <label class="form-label">Date & heure</label>
                            <input type="text" class="form-input" placeholder="JJ/MM/AAAA - HH:MM">
                        </div>
                    </div>
                    <div class="form-group">
                        <label class="form-label">Adresse de prise en charge</label>
                        <input type="text" class="form-input" placeholder="Adresse complète">
                    </div>
                    <div class="form-group">
                        <label class="form-label">Destination</label>
                        <input type="text" class="form-input" placeholder="Adresse de destination">
                    </div>
                    <div class="form-group">
                        <label class="form-label">Demandes particulières</label>
                        <textarea class="form-textarea" placeholder="Nombre de passagers, bagages, exigences..."></textarea>
                    </div>
                    <div class="form-submit">
                        <button type="submit">Demander un devis</button>
                    </div>
                </form>
            </div>
            <div class="contact-info-side">
                <div class="contact-info-item">
                    <span class="contact-info-label">Téléphone</span>
                    <p class="contact-info-value">
                        <a href="tel:+33600000000">+33 6 00 00 00 00</a>
                    </p>
                </div>
                <div class="contact-info-item">
                    <span class="contact-info-label">Email</span>
                    <p class="contact-info-value">
                        <a href="mailto:reservation@noir-vtc.fr">reservation@noir-vtc.fr</a>
                    </p>
                </div>
                <div class="contact-info-item">
                    <span class="contact-info-label">Zone de service</span>
                    <p class="contact-info-value">Paris & Île-de-France</p>
                </div>
                <div class="contact-hours">
                    <h4 class="contact-hours-title">Disponibilité</h4>
                    <p class="contact-hours-text">
                        Service disponible 24 heures sur 24,<br>
                        7 jours sur 7, toute l'année.<br>
                        <strong style="color: var(--crimson);">Réservation minimum : 15 minutes</strong>
                    </p>
                </div>
            </div>
        </section>

        <!-- Footer -->
        <footer class="footer">
            <div class="footer-logo">NOIR</div>
            <div class="footer-links">
                <a href="#manifesto">Philosophie</a>
                <a href="#services">Services</a>
                <a href="#fleet">Flotte</a>
                <a href="#contact">Contact</a>
            </div>
            <span class="footer-copy">© 2024 NOIR — Chauffeur Privé d'Élite</span>
        </footer>
    </div>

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

        function initAnimations() {
            // Hero animations
            gsap.to('.hero-badge', {
                opacity: 1,
                y: 0,
                duration: 0.8,
                ease: 'power3.out'
            });

            gsap.to('.hero-title span em', {
                y: 0,
                duration: 1.2,
                stagger: 0.1,
                ease: 'power4.out',
                delay: 0.2
            });

            gsap.to('.hero-desc', {
                opacity: 1,
                y: 0,
                duration: 1,
                delay: 0.8,
                ease: 'power3.out'
            });

            gsap.to('.hero-ctas', {
                opacity: 1,
                y: 0,
                duration: 1,
                delay: 1,
                ease: 'power3.out'
            });

            gsap.to('.hero-stats', {
                opacity: 1,
                duration: 1,
                delay: 1.2,
                ease: 'power3.out'
            });

            // Manifesto section
            gsap.from('.manifesto-content > *', {
                scrollTrigger: {
                    trigger: '.manifesto',
                    start: 'top 60%'
                },
                opacity: 0,
                y: 50,
                duration: 1,
                stagger: 0.2,
                ease: 'power3.out'
            });

            // Services section
            gsap.from('.service-block', {
                scrollTrigger: {
                    trigger: '.services',
                    start: 'top 70%'
                },
                opacity: 0,
                scale: 0.95,
                duration: 0.8,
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

            gsap.from('.fleet-card', {
                scrollTrigger: {
                    trigger: '.fleet-track',
                    start: 'top 80%'
                },
                opacity: 0,
                x: 60,
                duration: 0.8,
                stagger: 0.15,
                ease: 'power3.out'
            });

            // Promise section
            gsap.from('.promise-content > *', {
                scrollTrigger: {
                    trigger: '.promise',
                    start: 'top 60%'
                },
                opacity: 0,
                x: -50,
                duration: 1,
                stagger: 0.2,
                ease: 'power3.out'
            });

            gsap.from('.promise-feature', {
                scrollTrigger: {
                    trigger: '.promise-features',
                    start: 'top 70%'
                },
                opacity: 0,
                x: 30,
                duration: 0.8,
                stagger: 0.1,
                ease: 'power3.out'
            });

            // Contact section
            gsap.from('.contact-form-side > *', {
                scrollTrigger: {
                    trigger: '.contact',
                    start: 'top 60%'
                },
                opacity: 0,
                y: 40,
                duration: 1,
                stagger: 0.1,
                ease: 'power3.out'
            });

            gsap.from('.contact-info-item', {
                scrollTrigger: {
                    trigger: '.contact-info-side',
                    start: 'top 70%'
                },
                opacity: 0,
                x: 30,
                duration: 0.8,
                stagger: 0.1,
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
