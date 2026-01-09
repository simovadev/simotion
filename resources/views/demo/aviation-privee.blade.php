<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>ALTITUDE — Aviation Privée d'Exception</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Italiana&family=Space+Grotesk:wght@300;400;500;600&display=swap" rel="stylesheet">
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        :root {
            --black: #000000;
            --void: #050508;
            --night: #0a0a0f;
            --steel: #1a1a22;
            --silver: #8888a0;
            --cloud: #c8c8d8;
            --white: #ffffff;
            --gold: #d4af37;
            --gold-dim: rgba(212, 175, 55, 0.15);
        }

        html {
            scroll-behavior: smooth;
        }

        body {
            font-family: 'Space Grotesk', sans-serif;
            background: var(--black);
            color: var(--cloud);
            overflow-x: hidden;
            cursor: none;
        }

        /* Custom Cursor */
        .cursor {
            position: fixed;
            width: 20px;
            height: 20px;
            border: 1px solid var(--gold);
            border-radius: 50%;
            pointer-events: none;
            z-index: 10001;
            transition: transform 0.15s ease, width 0.3s, height 0.3s, border-color 0.3s;
            transform: translate(-50%, -50%);
        }

        .cursor-dot {
            position: fixed;
            width: 4px;
            height: 4px;
            background: var(--gold);
            border-radius: 50%;
            pointer-events: none;
            z-index: 10002;
            transform: translate(-50%, -50%);
        }

        .cursor.active {
            width: 50px;
            height: 50px;
            border-color: var(--white);
        }

        /* Preloader - Turbine Animation */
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

        .turbine {
            width: 120px;
            height: 120px;
            position: relative;
        }

        .turbine-blade {
            position: absolute;
            width: 4px;
            height: 50px;
            background: linear-gradient(to bottom, var(--gold), transparent);
            left: 50%;
            top: 50%;
            transform-origin: center top;
            animation: turbineSpin 1.5s linear infinite;
        }

        .turbine-blade:nth-child(1) { transform: translateX(-50%) rotate(0deg); }
        .turbine-blade:nth-child(2) { transform: translateX(-50%) rotate(45deg); }
        .turbine-blade:nth-child(3) { transform: translateX(-50%) rotate(90deg); }
        .turbine-blade:nth-child(4) { transform: translateX(-50%) rotate(135deg); }
        .turbine-blade:nth-child(5) { transform: translateX(-50%) rotate(180deg); }
        .turbine-blade:nth-child(6) { transform: translateX(-50%) rotate(225deg); }
        .turbine-blade:nth-child(7) { transform: translateX(-50%) rotate(270deg); }
        .turbine-blade:nth-child(8) { transform: translateX(-50%) rotate(315deg); }

        @keyframes turbineSpin {
            to { transform: translateX(-50%) rotate(calc(var(--base-rotation) + 360deg)); }
        }

        .turbine-blade:nth-child(1) { --base-rotation: 0deg; }
        .turbine-blade:nth-child(2) { --base-rotation: 45deg; }
        .turbine-blade:nth-child(3) { --base-rotation: 90deg; }
        .turbine-blade:nth-child(4) { --base-rotation: 135deg; }
        .turbine-blade:nth-child(5) { --base-rotation: 180deg; }
        .turbine-blade:nth-child(6) { --base-rotation: 225deg; }
        .turbine-blade:nth-child(7) { --base-rotation: 270deg; }
        .turbine-blade:nth-child(8) { --base-rotation: 315deg; }

        .turbine-center {
            position: absolute;
            top: 50%;
            left: 50%;
            transform: translate(-50%, -50%);
            width: 20px;
            height: 20px;
            background: var(--gold);
            border-radius: 50%;
            box-shadow: 0 0 30px var(--gold);
        }

        .preloader-text {
            font-family: 'Italiana', serif;
            font-size: 1.2rem;
            letter-spacing: 1em;
            color: var(--gold);
            margin-top: 4rem;
            text-transform: uppercase;
        }

        /* Navigation - Floating Minimal */
        .nav {
            position: fixed;
            top: 2rem;
            left: 50%;
            transform: translateX(-50%);
            z-index: 100;
            display: flex;
            align-items: center;
            gap: 4rem;
            padding: 1rem 3rem;
            background: rgba(0, 0, 0, 0.4);
            backdrop-filter: blur(20px);
            border: 1px solid rgba(212, 175, 55, 0.1);
        }

        .nav-logo {
            font-family: 'Italiana', serif;
            font-size: 1.5rem;
            color: var(--gold);
            text-decoration: none;
            letter-spacing: 0.3em;
        }

        .nav-links {
            display: flex;
            gap: 3rem;
        }

        .nav-links a {
            font-size: 0.7rem;
            font-weight: 400;
            letter-spacing: 0.2em;
            text-transform: uppercase;
            color: var(--silver);
            text-decoration: none;
            transition: color 0.3s;
        }

        .nav-links a:hover {
            color: var(--gold);
        }

        .nav-cta {
            padding: 0.75rem 2rem;
            font-size: 0.65rem;
            letter-spacing: 0.15em;
            text-transform: uppercase;
            background: var(--gold);
            color: var(--black);
            text-decoration: none;
            transition: all 0.4s;
        }

        .nav-cta:hover {
            background: var(--white);
            box-shadow: 0 0 30px rgba(212, 175, 55, 0.5);
        }

        /* Hero - Cinematic Split */
        .hero {
            height: 100vh;
            position: relative;
            overflow: hidden;
        }

        .hero-bg-video {
            position: absolute;
            inset: 0;
        }

        .hero-bg-video img {
            width: 100%;
            height: 100%;
            object-fit: cover;
            filter: brightness(0.3) contrast(1.1);
        }

        .hero-grain {
            position: absolute;
            inset: 0;
            background-image: url("data:image/svg+xml,%3Csvg viewBox='0 0 400 400' xmlns='http://www.w3.org/2000/svg'%3E%3Cfilter id='noiseFilter'%3E%3CfeTurbulence type='fractalNoise' baseFrequency='0.9' numOctaves='4' stitchTiles='stitch'/%3E%3C/filter%3E%3Crect width='100%25' height='100%25' filter='url(%23noiseFilter)'/%3E%3C/svg%3E");
            opacity: 0.03;
            pointer-events: none;
        }

        .hero-lines {
            position: absolute;
            inset: 0;
            overflow: hidden;
        }

        .hero-line {
            position: absolute;
            width: 1px;
            height: 200vh;
            background: linear-gradient(to bottom, transparent, rgba(212, 175, 55, 0.1), transparent);
            animation: lineDrift 20s linear infinite;
        }

        .hero-line:nth-child(1) { left: 20%; animation-delay: 0s; }
        .hero-line:nth-child(2) { left: 40%; animation-delay: -5s; }
        .hero-line:nth-child(3) { left: 60%; animation-delay: -10s; }
        .hero-line:nth-child(4) { left: 80%; animation-delay: -15s; }

        @keyframes lineDrift {
            0% { transform: translateY(-50%); }
            100% { transform: translateY(0); }
        }

        .hero-content {
            position: absolute;
            bottom: 15%;
            left: 8%;
            z-index: 2;
        }

        .hero-altitude-display {
            display: flex;
            align-items: baseline;
            gap: 1rem;
            margin-bottom: 2rem;
            opacity: 0;
        }

        .hero-altitude-value {
            font-family: 'Space Grotesk', sans-serif;
            font-size: 8rem;
            font-weight: 300;
            color: var(--gold);
            line-height: 1;
            letter-spacing: -0.05em;
        }

        .hero-altitude-unit {
            font-size: 1.5rem;
            font-weight: 300;
            color: var(--silver);
            letter-spacing: 0.2em;
            text-transform: uppercase;
        }

        .hero-title {
            font-family: 'Italiana', serif;
            font-size: clamp(3rem, 8vw, 6rem);
            font-weight: 400;
            color: var(--white);
            line-height: 1.1;
            margin-bottom: 2rem;
            overflow: hidden;
        }

        .hero-title span {
            display: block;
            transform: translateY(100%);
        }

        .hero-tagline {
            font-size: 1rem;
            font-weight: 300;
            color: var(--silver);
            max-width: 400px;
            line-height: 1.8;
            opacity: 0;
            transform: translateY(20px);
        }

        .hero-cta-group {
            display: flex;
            gap: 2rem;
            margin-top: 3rem;
            opacity: 0;
        }

        .hero-btn {
            padding: 1.25rem 3rem;
            font-size: 0.7rem;
            font-weight: 500;
            letter-spacing: 0.2em;
            text-transform: uppercase;
            text-decoration: none;
            transition: all 0.4s;
        }

        .hero-btn-primary {
            background: var(--gold);
            color: var(--black);
        }

        .hero-btn-primary:hover {
            transform: translateY(-3px);
            box-shadow: 0 20px 40px rgba(212, 175, 55, 0.3);
        }

        .hero-btn-ghost {
            border: 1px solid var(--silver);
            color: var(--cloud);
        }

        .hero-btn-ghost:hover {
            border-color: var(--gold);
            color: var(--gold);
        }

        .hero-data {
            position: absolute;
            right: 8%;
            top: 50%;
            transform: translateY(-50%);
            display: flex;
            flex-direction: column;
            gap: 3rem;
            opacity: 0;
        }

        .hero-data-item {
            text-align: right;
        }

        .hero-data-value {
            font-size: 2.5rem;
            font-weight: 300;
            color: var(--white);
            line-height: 1;
        }

        .hero-data-label {
            font-size: 0.6rem;
            letter-spacing: 0.3em;
            text-transform: uppercase;
            color: var(--gold);
            margin-top: 0.5rem;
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
            opacity: 0;
        }

        .hero-scroll-text {
            font-size: 0.6rem;
            letter-spacing: 0.3em;
            text-transform: uppercase;
            color: var(--silver);
        }

        .hero-scroll-indicator {
            width: 1px;
            height: 60px;
            background: linear-gradient(to bottom, var(--gold), transparent);
            position: relative;
        }

        .hero-scroll-indicator::before {
            content: '';
            position: absolute;
            top: 0;
            left: -3px;
            width: 7px;
            height: 7px;
            border: 1px solid var(--gold);
            border-radius: 50%;
            animation: scrollBounce 2s ease-in-out infinite;
        }

        @keyframes scrollBounce {
            0%, 100% { transform: translateY(0); opacity: 1; }
            50% { transform: translateY(20px); opacity: 0.3; }
        }

        /* Section: Manifeste - Full Width Typography */
        .manifeste {
            padding: 15rem 0;
            position: relative;
            overflow: hidden;
        }

        .manifeste-bg {
            position: absolute;
            inset: 0;
            display: flex;
            align-items: center;
            justify-content: center;
            pointer-events: none;
        }

        .manifeste-bg-text {
            font-family: 'Italiana', serif;
            font-size: clamp(20rem, 40vw, 50rem);
            color: rgba(212, 175, 55, 0.03);
            white-space: nowrap;
            user-select: none;
        }

        .manifeste-content {
            position: relative;
            z-index: 1;
            max-width: 1000px;
            margin: 0 auto;
            padding: 0 4rem;
            text-align: center;
        }

        .manifeste-quote {
            font-family: 'Italiana', serif;
            font-size: clamp(2rem, 5vw, 4rem);
            font-weight: 400;
            color: var(--white);
            line-height: 1.4;
            margin-bottom: 4rem;
        }

        .manifeste-quote span {
            color: var(--gold);
            font-style: italic;
        }

        .manifeste-stats {
            display: flex;
            justify-content: center;
            gap: 8rem;
            padding-top: 4rem;
            border-top: 1px solid var(--steel);
        }

        .manifeste-stat {
            text-align: center;
        }

        .manifeste-stat-value {
            font-size: 4rem;
            font-weight: 300;
            color: var(--gold);
            line-height: 1;
        }

        .manifeste-stat-label {
            font-size: 0.7rem;
            letter-spacing: 0.2em;
            text-transform: uppercase;
            color: var(--silver);
            margin-top: 1rem;
        }

        /* Section: Experience - Horizontal Panels */
        .experience {
            padding: 0;
            min-height: 100vh;
            display: flex;
            align-items: stretch;
        }

        .experience-panel {
            flex: 1;
            min-height: 100vh;
            position: relative;
            overflow: hidden;
            cursor: pointer;
            transition: flex 0.8s cubic-bezier(0.4, 0, 0.2, 1);
        }

        .experience-panel:hover {
            flex: 2;
        }

        .experience-panel-bg {
            position: absolute;
            inset: 0;
        }

        .experience-panel-bg img {
            width: 100%;
            height: 100%;
            object-fit: cover;
            filter: brightness(0.4) saturate(0.8);
            transition: all 0.8s ease;
        }

        .experience-panel:hover .experience-panel-bg img {
            filter: brightness(0.5) saturate(1);
            transform: scale(1.05);
        }

        .experience-panel-overlay {
            position: absolute;
            inset: 0;
            background: linear-gradient(to top, var(--black) 0%, transparent 60%);
        }

        .experience-panel-number {
            position: absolute;
            top: 3rem;
            left: 3rem;
            font-family: 'Italiana', serif;
            font-size: 6rem;
            color: rgba(212, 175, 55, 0.2);
            line-height: 1;
        }

        .experience-panel-content {
            position: absolute;
            bottom: 4rem;
            left: 3rem;
            right: 3rem;
        }

        .experience-panel-title {
            font-family: 'Italiana', serif;
            font-size: 2rem;
            color: var(--white);
            margin-bottom: 1rem;
            transform: translateY(20px);
            opacity: 0;
            transition: all 0.5s ease 0.1s;
        }

        .experience-panel:hover .experience-panel-title {
            transform: translateY(0);
            opacity: 1;
        }

        .experience-panel-desc {
            font-size: 0.9rem;
            font-weight: 300;
            color: var(--silver);
            line-height: 1.8;
            max-width: 300px;
            transform: translateY(20px);
            opacity: 0;
            transition: all 0.5s ease 0.2s;
        }

        .experience-panel:hover .experience-panel-desc {
            transform: translateY(0);
            opacity: 1;
        }

        .experience-panel-icon {
            position: absolute;
            top: 50%;
            left: 50%;
            transform: translate(-50%, -50%);
            width: 80px;
            height: 80px;
            border: 1px solid var(--gold);
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 2rem;
            color: var(--gold);
            opacity: 0.5;
            transition: all 0.5s ease;
        }

        .experience-panel:hover .experience-panel-icon {
            opacity: 1;
            transform: translate(-50%, -50%) scale(1.1);
        }

        /* Section: Flotte - 3D Cards */
        .flotte {
            padding: 12rem 4rem;
            background: var(--void);
            position: relative;
        }

        .flotte-header {
            text-align: center;
            margin-bottom: 6rem;
        }

        .section-label {
            display: inline-flex;
            align-items: center;
            gap: 1rem;
            font-size: 0.65rem;
            letter-spacing: 0.4em;
            text-transform: uppercase;
            color: var(--gold);
            margin-bottom: 2rem;
        }

        .section-label::before,
        .section-label::after {
            content: '';
            width: 40px;
            height: 1px;
            background: var(--gold);
        }

        .section-title {
            font-family: 'Italiana', serif;
            font-size: clamp(2.5rem, 5vw, 4rem);
            font-weight: 400;
            color: var(--white);
        }

        .flotte-showcase {
            display: flex;
            gap: 2rem;
            justify-content: center;
            perspective: 1000px;
        }

        .flotte-card {
            width: 350px;
            background: var(--night);
            position: relative;
            overflow: hidden;
            transform-style: preserve-3d;
            transition: transform 0.6s ease;
        }

        .flotte-card:hover {
            transform: translateY(-20px) rotateX(5deg);
        }

        .flotte-card-image {
            width: 100%;
            height: 250px;
            overflow: hidden;
            position: relative;
        }

        .flotte-card-image img {
            width: 100%;
            height: 100%;
            object-fit: cover;
            transition: transform 0.6s ease;
        }

        .flotte-card:hover .flotte-card-image img {
            transform: scale(1.1);
        }

        .flotte-card-shine {
            position: absolute;
            inset: 0;
            background: linear-gradient(135deg, transparent 40%, rgba(212, 175, 55, 0.1) 50%, transparent 60%);
            transform: translateX(-100%);
            transition: transform 0.6s ease;
        }

        .flotte-card:hover .flotte-card-shine {
            transform: translateX(100%);
        }

        .flotte-card-content {
            padding: 2rem;
            border: 1px solid var(--steel);
            border-top: none;
        }

        .flotte-card-category {
            font-size: 0.6rem;
            letter-spacing: 0.3em;
            text-transform: uppercase;
            color: var(--gold);
            margin-bottom: 0.75rem;
        }

        .flotte-card-name {
            font-family: 'Italiana', serif;
            font-size: 1.75rem;
            color: var(--white);
            margin-bottom: 1.5rem;
        }

        .flotte-card-specs {
            display: flex;
            gap: 2rem;
        }

        .flotte-card-spec {
            text-align: center;
        }

        .flotte-card-spec-value {
            font-size: 1.25rem;
            font-weight: 500;
            color: var(--white);
        }

        .flotte-card-spec-label {
            font-size: 0.55rem;
            letter-spacing: 0.15em;
            text-transform: uppercase;
            color: var(--silver);
            margin-top: 0.25rem;
        }

        .flotte-card-cta {
            position: absolute;
            bottom: -50px;
            left: 0;
            right: 0;
            padding: 1rem;
            background: var(--gold);
            text-align: center;
            font-size: 0.7rem;
            font-weight: 500;
            letter-spacing: 0.2em;
            text-transform: uppercase;
            color: var(--black);
            text-decoration: none;
            transition: bottom 0.4s ease;
        }

        .flotte-card:hover .flotte-card-cta {
            bottom: 0;
        }

        /* Section: Destinations - Map Style */
        .destinations {
            padding: 12rem 4rem;
            background: var(--black);
            position: relative;
            overflow: hidden;
        }

        .destinations-globe {
            position: absolute;
            top: 50%;
            right: -20%;
            transform: translateY(-50%);
            width: 800px;
            height: 800px;
            border: 1px solid rgba(212, 175, 55, 0.1);
            border-radius: 50%;
            opacity: 0.3;
        }

        .destinations-globe::before {
            content: '';
            position: absolute;
            inset: 50px;
            border: 1px solid rgba(212, 175, 55, 0.1);
            border-radius: 50%;
        }

        .destinations-globe::after {
            content: '';
            position: absolute;
            inset: 100px;
            border: 1px solid rgba(212, 175, 55, 0.1);
            border-radius: 50%;
        }

        .destinations-header {
            max-width: 500px;
            margin-bottom: 5rem;
        }

        .destinations-list {
            display: flex;
            flex-direction: column;
            gap: 0;
            max-width: 800px;
        }

        .destination-item {
            display: flex;
            align-items: center;
            padding: 2.5rem 0;
            border-bottom: 1px solid var(--steel);
            cursor: pointer;
            transition: all 0.4s ease;
        }

        .destination-item:hover {
            padding-left: 2rem;
            border-color: var(--gold);
        }

        .destination-code {
            width: 100px;
            font-family: 'Space Grotesk', monospace;
            font-size: 0.8rem;
            color: var(--gold);
            letter-spacing: 0.1em;
        }

        .destination-name {
            flex: 1;
            font-family: 'Italiana', serif;
            font-size: 2rem;
            color: var(--white);
            transition: color 0.4s ease;
        }

        .destination-item:hover .destination-name {
            color: var(--gold);
        }

        .destination-time {
            font-size: 0.9rem;
            color: var(--silver);
        }

        .destination-arrow {
            width: 40px;
            height: 40px;
            border: 1px solid var(--steel);
            display: flex;
            align-items: center;
            justify-content: center;
            margin-left: 2rem;
            transition: all 0.4s ease;
        }

        .destination-arrow svg {
            width: 16px;
            height: 16px;
            stroke: var(--silver);
            transition: all 0.4s ease;
        }

        .destination-item:hover .destination-arrow {
            border-color: var(--gold);
            background: var(--gold);
        }

        .destination-item:hover .destination-arrow svg {
            stroke: var(--black);
            transform: translateX(3px);
        }

        /* Section: Contact - Split Form */
        .contact {
            min-height: 100vh;
            display: grid;
            grid-template-columns: 1fr 1fr;
        }

        .contact-visual {
            position: relative;
            overflow: hidden;
        }

        .contact-visual img {
            width: 100%;
            height: 100%;
            object-fit: cover;
            filter: brightness(0.5);
        }

        .contact-visual-overlay {
            position: absolute;
            inset: 0;
            background: linear-gradient(135deg, var(--black) 0%, transparent 50%);
        }

        .contact-visual-text {
            position: absolute;
            bottom: 4rem;
            left: 4rem;
            right: 4rem;
        }

        .contact-visual-title {
            font-family: 'Italiana', serif;
            font-size: 3rem;
            color: var(--white);
            margin-bottom: 1rem;
        }

        .contact-visual-subtitle {
            font-size: 1rem;
            font-weight: 300;
            color: var(--silver);
        }

        .contact-form-container {
            background: var(--void);
            padding: 6rem;
            display: flex;
            flex-direction: column;
            justify-content: center;
        }

        .contact-form-header {
            margin-bottom: 3rem;
        }

        .contact-form-title {
            font-family: 'Italiana', serif;
            font-size: 2.5rem;
            color: var(--white);
            margin-bottom: 1rem;
        }

        .contact-form-subtitle {
            font-size: 0.9rem;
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
            position: absolute;
            top: 1rem;
            left: 0;
            font-size: 0.65rem;
            letter-spacing: 0.2em;
            text-transform: uppercase;
            color: var(--gold);
            pointer-events: none;
            transition: all 0.3s ease;
        }

        .form-input,
        .form-select,
        .form-textarea {
            width: 100%;
            padding: 2.5rem 0 1rem;
            font-family: 'Space Grotesk', sans-serif;
            font-size: 1rem;
            background: transparent;
            border: none;
            border-bottom: 1px solid var(--steel);
            color: var(--white);
            transition: border-color 0.3s ease;
        }

        .form-input::placeholder {
            color: var(--silver);
        }

        .form-input:focus,
        .form-select:focus,
        .form-textarea:focus {
            outline: none;
            border-color: var(--gold);
        }

        .form-select {
            cursor: pointer;
        }

        .form-select option {
            background: var(--night);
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
            font-family: 'Space Grotesk', sans-serif;
            font-size: 0.75rem;
            font-weight: 500;
            letter-spacing: 0.3em;
            text-transform: uppercase;
            background: var(--gold);
            color: var(--black);
            border: none;
            cursor: pointer;
            transition: all 0.4s ease;
        }

        .form-submit button:hover {
            background: var(--white);
            box-shadow: 0 20px 50px rgba(212, 175, 55, 0.3);
        }

        /* Footer */
        .footer {
            padding: 3rem 4rem;
            background: var(--black);
            border-top: 1px solid var(--steel);
            display: flex;
            justify-content: space-between;
            align-items: center;
        }

        .footer-logo {
            font-family: 'Italiana', serif;
            font-size: 1.25rem;
            color: var(--gold);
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
            color: var(--silver);
            text-decoration: none;
            transition: color 0.3s;
        }

        .footer-links a:hover {
            color: var(--gold);
        }

        .footer-copy {
            font-size: 0.6rem;
            color: var(--steel);
        }

        /* Demo Badge */
        .demo-badge {
            position: fixed;
            bottom: 2rem;
            right: 2rem;
            padding: 1rem 1.5rem;
            background: rgba(0, 0, 0, 0.8);
            backdrop-filter: blur(10px);
            border: 1px solid var(--steel);
            text-decoration: none;
            display: flex;
            align-items: center;
            gap: 0.75rem;
            z-index: 100;
            transition: all 0.3s ease;
        }

        .demo-badge:hover {
            border-color: var(--gold);
            transform: translateY(-3px);
        }

        .demo-badge-dot {
            width: 6px;
            height: 6px;
            background: var(--gold);
            border-radius: 50%;
            animation: badgePulse 2s infinite;
        }

        @keyframes badgePulse {
            0%, 100% { opacity: 1; }
            50% { opacity: 0.4; }
        }

        .demo-badge-text {
            font-size: 0.6rem;
            letter-spacing: 0.1em;
            text-transform: uppercase;
            color: var(--silver);
        }

        .demo-badge-text strong {
            color: var(--cloud);
        }

        /* Responsive */
        @media (max-width: 1200px) {
            .flotte-showcase {
                flex-wrap: wrap;
            }
        }

        @media (max-width: 1024px) {
            body {
                cursor: auto;
            }

            .cursor, .cursor-dot {
                display: none;
            }

            .nav {
                padding: 1rem 2rem;
            }

            .nav-links {
                display: none;
            }

            .hero-content {
                left: 5%;
                right: 5%;
            }

            .hero-data {
                display: none;
            }

            .hero-altitude-value {
                font-size: 5rem;
            }

            .experience {
                flex-direction: column;
            }

            .experience-panel {
                min-height: 50vh;
            }

            .experience-panel:hover {
                flex: 1;
            }

            .manifeste-stats {
                flex-wrap: wrap;
                gap: 3rem;
            }

            .flotte {
                padding: 8rem 2rem;
            }

            .flotte-showcase {
                flex-direction: column;
                align-items: center;
            }

            .destinations {
                padding: 8rem 2rem;
            }

            .destinations-globe {
                display: none;
            }

            .destination-item {
                flex-wrap: wrap;
                gap: 1rem;
            }

            .destination-code {
                width: auto;
            }

            .contact {
                grid-template-columns: 1fr;
            }

            .contact-visual {
                height: 40vh;
            }

            .contact-form-container {
                padding: 4rem 2rem;
            }

            .form-row {
                grid-template-columns: 1fr;
            }

            .footer {
                flex-direction: column;
                gap: 2rem;
                text-align: center;
            }
        }

        @media (max-width: 640px) {
            .hero-altitude-value {
                font-size: 4rem;
            }

            .hero-title {
                font-size: 2.5rem;
            }

            .hero-cta-group {
                flex-direction: column;
            }

            .manifeste {
                padding: 8rem 2rem;
            }

            .manifeste-stat-value {
                font-size: 3rem;
            }
        }
    </style>
</head>
<body>
    <!-- Custom Cursor -->
    <div class="cursor"></div>
    <div class="cursor-dot"></div>

    <!-- Preloader -->
    <div class="preloader" id="preloader">
        <div class="turbine">
            <div class="turbine-blade"></div>
            <div class="turbine-blade"></div>
            <div class="turbine-blade"></div>
            <div class="turbine-blade"></div>
            <div class="turbine-blade"></div>
            <div class="turbine-blade"></div>
            <div class="turbine-blade"></div>
            <div class="turbine-blade"></div>
            <div class="turbine-center"></div>
        </div>
        <div class="preloader-text">Altitude</div>
    </div>

    <!-- Navigation -->
    <nav class="nav">
        <a href="#" class="nav-logo">ALTITUDE</a>
        <div class="nav-links">
            <a href="#manifeste">Philosophie</a>
            <a href="#experience">Expérience</a>
            <a href="#flotte">Flotte</a>
            <a href="#destinations">Destinations</a>
        </div>
        <a href="#contact" class="nav-cta">Réserver</a>
    </nav>

    <!-- Hero -->
    <section class="hero">
        <div class="hero-bg-video">
            <img src="https://images.unsplash.com/photo-1540962351504-03099e0a754b?w=1920&auto=format&fit=crop&q=80" alt="Jet privé">
        </div>
        <div class="hero-grain"></div>
        <div class="hero-lines">
            <div class="hero-line"></div>
            <div class="hero-line"></div>
            <div class="hero-line"></div>
            <div class="hero-line"></div>
        </div>
        <div class="hero-content">
            <div class="hero-altitude-display">
                <span class="hero-altitude-value">45000</span>
                <span class="hero-altitude-unit">pieds</span>
            </div>
            <h1 class="hero-title">
                <span>Au-dessus</span>
                <span>de tout.</span>
            </h1>
            <p class="hero-tagline">L'aviation privée redéfinie. Chaque vol est une expérience sur mesure, orchestrée pour ceux qui refusent les compromis.</p>
            <div class="hero-cta-group">
                <a href="#contact" class="hero-btn hero-btn-primary">Planifier un vol</a>
                <a href="#flotte" class="hero-btn hero-btn-ghost">Explorer la flotte</a>
            </div>
        </div>
        <div class="hero-data">
            <div class="hero-data-item">
                <div class="hero-data-value">Mach 0.92</div>
                <div class="hero-data-label">Vitesse de croisière</div>
            </div>
            <div class="hero-data-item">
                <div class="hero-data-value">14,000 km</div>
                <div class="hero-data-label">Autonomie max</div>
            </div>
            <div class="hero-data-item">
                <div class="hero-data-value">24/7</div>
                <div class="hero-data-label">Disponibilité</div>
            </div>
        </div>
        <div class="hero-scroll">
            <span class="hero-scroll-text">Découvrir</span>
            <div class="hero-scroll-indicator"></div>
        </div>
    </section>

    <!-- Manifeste -->
    <section class="manifeste" id="manifeste">
        <div class="manifeste-bg">
            <span class="manifeste-bg-text">ALTITUDE</span>
        </div>
        <div class="manifeste-content">
            <p class="manifeste-quote">
                Le temps est la seule ressource que l'argent ne peut acheter.
                Nous vous offrons la <span>liberté</span> de le maîtriser.
            </p>
            <div class="manifeste-stats">
                <div class="manifeste-stat">
                    <div class="manifeste-stat-value">15</div>
                    <div class="manifeste-stat-label">Minutes de préavis minimum</div>
                </div>
                <div class="manifeste-stat">
                    <div class="manifeste-stat-value">850+</div>
                    <div class="manifeste-stat-label">Aéroports accessibles</div>
                </div>
                <div class="manifeste-stat">
                    <div class="manifeste-stat-value">0</div>
                    <div class="manifeste-stat-label">Compromis acceptés</div>
                </div>
            </div>
        </div>
    </section>

    <!-- Experience Panels -->
    <section class="experience" id="experience">
        <div class="experience-panel">
            <div class="experience-panel-bg">
                <img src="https://images.unsplash.com/photo-1540962351504-03099e0a754b?w=800&auto=format&fit=crop&q=80" alt="Intérieur luxe">
            </div>
            <div class="experience-panel-overlay"></div>
            <div class="experience-panel-number">01</div>
            <div class="experience-panel-icon">✦</div>
            <div class="experience-panel-content">
                <h3 class="experience-panel-title">Intérieurs sur mesure</h3>
                <p class="experience-panel-desc">Cabines configurées selon vos exigences. Cuir pleine fleur, bois précieux, technologie de pointe.</p>
            </div>
        </div>
        <div class="experience-panel">
            <div class="experience-panel-bg">
                <img src="https://images.unsplash.com/photo-1436491865332-7a61a109cc05?w=800&auto=format&fit=crop&q=80" alt="Service">
            </div>
            <div class="experience-panel-overlay"></div>
            <div class="experience-panel-number">02</div>
            <div class="experience-panel-icon">◈</div>
            <div class="experience-panel-content">
                <h3 class="experience-panel-title">Service signature</h3>
                <p class="experience-panel-desc">Champagne millésimé, gastronomie étoilée, équipage formé aux plus hauts standards.</p>
            </div>
        </div>
        <div class="experience-panel">
            <div class="experience-panel-bg">
                <img src="https://images.unsplash.com/photo-1569629743817-70d8db6c323b?w=800&auto=format&fit=crop&q=80" alt="Confidentialité">
            </div>
            <div class="experience-panel-overlay"></div>
            <div class="experience-panel-number">03</div>
            <div class="experience-panel-icon">◉</div>
            <div class="experience-panel-content">
                <h3 class="experience-panel-title">Confidentialité absolue</h3>
                <p class="experience-panel-desc">Terminaux privés, accès direct au tarmac, formalités accélérées. Votre vie privée est sacrée.</p>
            </div>
        </div>
    </section>

    <!-- Flotte -->
    <section class="flotte" id="flotte">
        <div class="flotte-header">
            <span class="section-label">Notre flotte</span>
            <h2 class="section-title">Appareils d'exception</h2>
        </div>
        <div class="flotte-showcase">
            <div class="flotte-card">
                <div class="flotte-card-image">
                    <img src="https://images.unsplash.com/photo-1569629743817-70d8db6c323b?w=600&auto=format&fit=crop&q=80" alt="Gulfstream G700">
                    <div class="flotte-card-shine"></div>
                </div>
                <div class="flotte-card-content">
                    <span class="flotte-card-category">Ultra Long Range</span>
                    <h3 class="flotte-card-name">Gulfstream G700</h3>
                    <div class="flotte-card-specs">
                        <div class="flotte-card-spec">
                            <div class="flotte-card-spec-value">19</div>
                            <div class="flotte-card-spec-label">Passagers</div>
                        </div>
                        <div class="flotte-card-spec">
                            <div class="flotte-card-spec-value">14,260</div>
                            <div class="flotte-card-spec-label">KM Range</div>
                        </div>
                        <div class="flotte-card-spec">
                            <div class="flotte-card-spec-value">0.925</div>
                            <div class="flotte-card-spec-label">Mach</div>
                        </div>
                    </div>
                </div>
                <a href="#contact" class="flotte-card-cta">Réserver ce jet</a>
            </div>
            <div class="flotte-card">
                <div class="flotte-card-image">
                    <img src="https://images.unsplash.com/photo-1474302770737-173ee21bab63?w=600&auto=format&fit=crop&q=80" alt="Bombardier Global 7500">
                    <div class="flotte-card-shine"></div>
                </div>
                <div class="flotte-card-content">
                    <span class="flotte-card-category">Long Range</span>
                    <h3 class="flotte-card-name">Global 7500</h3>
                    <div class="flotte-card-specs">
                        <div class="flotte-card-spec">
                            <div class="flotte-card-spec-value">17</div>
                            <div class="flotte-card-spec-label">Passagers</div>
                        </div>
                        <div class="flotte-card-spec">
                            <div class="flotte-card-spec-value">14,260</div>
                            <div class="flotte-card-spec-label">KM Range</div>
                        </div>
                        <div class="flotte-card-spec">
                            <div class="flotte-card-spec-value">0.90</div>
                            <div class="flotte-card-spec-label">Mach</div>
                        </div>
                    </div>
                </div>
                <a href="#contact" class="flotte-card-cta">Réserver ce jet</a>
            </div>
            <div class="flotte-card">
                <div class="flotte-card-image">
                    <img src="https://images.unsplash.com/photo-1583416750470-965b2707b355?w=600&auto=format&fit=crop&q=80" alt="Falcon 8X">
                    <div class="flotte-card-shine"></div>
                </div>
                <div class="flotte-card-content">
                    <span class="flotte-card-category">Super Large</span>
                    <h3 class="flotte-card-name">Dassault Falcon 8X</h3>
                    <div class="flotte-card-specs">
                        <div class="flotte-card-spec">
                            <div class="flotte-card-spec-value">14</div>
                            <div class="flotte-card-spec-label">Passagers</div>
                        </div>
                        <div class="flotte-card-spec">
                            <div class="flotte-card-spec-value">11,945</div>
                            <div class="flotte-card-spec-label">KM Range</div>
                        </div>
                        <div class="flotte-card-spec">
                            <div class="flotte-card-spec-value">0.90</div>
                            <div class="flotte-card-spec-label">Mach</div>
                        </div>
                    </div>
                </div>
                <a href="#contact" class="flotte-card-cta">Réserver ce jet</a>
            </div>
        </div>
    </section>

    <!-- Destinations -->
    <section class="destinations" id="destinations">
        <div class="destinations-globe"></div>
        <div class="destinations-header">
            <span class="section-label">Destinations</span>
            <h2 class="section-title">Votre monde, sans frontières</h2>
        </div>
        <div class="destinations-list">
            <div class="destination-item">
                <span class="destination-code">LFPB</span>
                <span class="destination-name">Paris Le Bourget</span>
                <span class="destination-time">Hub principal</span>
                <div class="destination-arrow">
                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                        <path d="M5 12h14M12 5l7 7-7 7"/>
                    </svg>
                </div>
            </div>
            <div class="destination-item">
                <span class="destination-code">KTEB</span>
                <span class="destination-name">New York Teterboro</span>
                <span class="destination-time">6h30 de vol</span>
                <div class="destination-arrow">
                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                        <path d="M5 12h14M12 5l7 7-7 7"/>
                    </svg>
                </div>
            </div>
            <div class="destination-item">
                <span class="destination-code">OMDW</span>
                <span class="destination-name">Dubai Al Maktoum</span>
                <span class="destination-time">7h00 de vol</span>
                <div class="destination-arrow">
                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                        <path d="M5 12h14M12 5l7 7-7 7"/>
                    </svg>
                </div>
            </div>
            <div class="destination-item">
                <span class="destination-code">VHHH</span>
                <span class="destination-name">Hong Kong</span>
                <span class="destination-time">11h30 de vol</span>
                <div class="destination-arrow">
                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                        <path d="M5 12h14M12 5l7 7-7 7"/>
                    </svg>
                </div>
            </div>
            <div class="destination-item">
                <span class="destination-code">LFMN</span>
                <span class="destination-name">Nice Côte d'Azur</span>
                <span class="destination-time">1h15 de vol</span>
                <div class="destination-arrow">
                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                        <path d="M5 12h14M12 5l7 7-7 7"/>
                    </svg>
                </div>
            </div>
        </div>
    </section>

    <!-- Contact -->
    <section class="contact" id="contact">
        <div class="contact-visual">
            <img src="https://images.unsplash.com/photo-1540962351504-03099e0a754b?w=1200&auto=format&fit=crop&q=80" alt="Jet privé intérieur">
            <div class="contact-visual-overlay"></div>
            <div class="contact-visual-text">
                <h3 class="contact-visual-title">Prêt à décoller ?</h3>
                <p class="contact-visual-subtitle">Notre équipe répond sous 2 heures, 24h/24</p>
            </div>
        </div>
        <div class="contact-form-container">
            <div class="contact-form-header">
                <h2 class="contact-form-title">Planifier votre vol</h2>
                <p class="contact-form-subtitle">Décrivez votre voyage idéal</p>
            </div>
            <form class="contact-form">
                <div class="form-row">
                    <div class="form-group">
                        <label class="form-label">Nom complet</label>
                        <input type="text" class="form-input" placeholder="Votre nom">
                    </div>
                    <div class="form-group">
                        <label class="form-label">Email</label>
                        <input type="email" class="form-input" placeholder="votre@email.com">
                    </div>
                </div>
                <div class="form-row">
                    <div class="form-group">
                        <label class="form-label">Départ</label>
                        <input type="text" class="form-input" placeholder="Ville ou code OACI">
                    </div>
                    <div class="form-group">
                        <label class="form-label">Destination</label>
                        <input type="text" class="form-input" placeholder="Ville ou code OACI">
                    </div>
                </div>
                <div class="form-row">
                    <div class="form-group">
                        <label class="form-label">Date souhaitée</label>
                        <input type="text" class="form-input" placeholder="JJ/MM/AAAA">
                    </div>
                    <div class="form-group">
                        <label class="form-label">Passagers</label>
                        <input type="text" class="form-input" placeholder="Nombre">
                    </div>
                </div>
                <div class="form-group">
                    <label class="form-label">Exigences particulières</label>
                    <textarea class="form-textarea" placeholder="Restauration, transferts, bagages spéciaux..."></textarea>
                </div>
                <div class="form-submit">
                    <button type="submit">Demander un devis</button>
                </div>
            </form>
        </div>
    </section>

    <!-- Footer -->
    <footer class="footer">
        <div class="footer-logo">ALTITUDE</div>
        <div class="footer-links">
            <a href="#manifeste">Philosophie</a>
            <a href="#experience">Expérience</a>
            <a href="#flotte">Flotte</a>
            <a href="#contact">Contact</a>
        </div>
        <span class="footer-copy">© 2024 ALTITUDE — Aviation Privée d'Exception</span>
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

        // Custom cursor
        const cursor = document.querySelector('.cursor');
        const cursorDot = document.querySelector('.cursor-dot');

        document.addEventListener('mousemove', (e) => {
            cursor.style.left = e.clientX + 'px';
            cursor.style.top = e.clientY + 'px';
            cursorDot.style.left = e.clientX + 'px';
            cursorDot.style.top = e.clientY + 'px';
        });

        document.querySelectorAll('a, button, .experience-panel, .flotte-card, .destination-item').forEach(el => {
            el.addEventListener('mouseenter', () => cursor.classList.add('active'));
            el.addEventListener('mouseleave', () => cursor.classList.remove('active'));
        });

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
            gsap.to('.hero-altitude-display', {
                opacity: 1,
                duration: 1,
                ease: 'power3.out'
            });

            gsap.to('.hero-title span', {
                y: 0,
                duration: 1.2,
                stagger: 0.15,
                ease: 'power4.out',
                delay: 0.3
            });

            gsap.to('.hero-tagline', {
                opacity: 1,
                y: 0,
                duration: 1,
                delay: 0.8,
                ease: 'power3.out'
            });

            gsap.to('.hero-cta-group', {
                opacity: 1,
                duration: 1,
                delay: 1,
                ease: 'power3.out'
            });

            gsap.to('.hero-data', {
                opacity: 1,
                duration: 1,
                delay: 1.2,
                ease: 'power3.out'
            });

            gsap.to('.hero-scroll', {
                opacity: 1,
                duration: 0.8,
                delay: 1.5
            });

            // Manifeste section
            gsap.from('.manifeste-quote', {
                scrollTrigger: {
                    trigger: '.manifeste',
                    start: 'top 60%'
                },
                opacity: 0,
                y: 60,
                duration: 1.2,
                ease: 'power3.out'
            });

            gsap.from('.manifeste-stat', {
                scrollTrigger: {
                    trigger: '.manifeste-stats',
                    start: 'top 80%'
                },
                opacity: 0,
                y: 40,
                duration: 0.8,
                stagger: 0.15,
                ease: 'power3.out'
            });

            // Flotte section
            gsap.from('.flotte-header > *', {
                scrollTrigger: {
                    trigger: '.flotte',
                    start: 'top 70%'
                },
                opacity: 0,
                y: 40,
                duration: 1,
                stagger: 0.15,
                ease: 'power3.out'
            });

            gsap.from('.flotte-card', {
                scrollTrigger: {
                    trigger: '.flotte-showcase',
                    start: 'top 80%'
                },
                opacity: 0,
                y: 80,
                rotateX: 10,
                duration: 1,
                stagger: 0.2,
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

            gsap.from('.destination-item', {
                scrollTrigger: {
                    trigger: '.destinations-list',
                    start: 'top 80%'
                },
                opacity: 0,
                x: -40,
                duration: 0.8,
                stagger: 0.1,
                ease: 'power3.out'
            });

            // Contact section
            gsap.from('.contact-visual-text > *', {
                scrollTrigger: {
                    trigger: '.contact',
                    start: 'top 60%'
                },
                opacity: 0,
                y: 30,
                duration: 1,
                stagger: 0.15,
                ease: 'power3.out'
            });

            gsap.from('.contact-form-container > *', {
                scrollTrigger: {
                    trigger: '.contact-form-container',
                    start: 'top 70%'
                },
                opacity: 0,
                x: 40,
                duration: 1,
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

        // Altitude counter animation
        const altitudeValue = document.querySelector('.hero-altitude-value');
        if (altitudeValue) {
            let count = 0;
            const target = 45000;
            const duration = 2500;
            const startTime = Date.now();

            function updateCounter() {
                const elapsed = Date.now() - startTime;
                const progress = Math.min(elapsed / duration, 1);
                const easeProgress = 1 - Math.pow(1 - progress, 3);
                count = Math.floor(target * easeProgress);
                altitudeValue.textContent = count.toLocaleString();

                if (progress < 1) {
                    requestAnimationFrame(updateCounter);
                }
            }

            setTimeout(updateCounter, 3000);
        }
    </script>
</body>
</html>
