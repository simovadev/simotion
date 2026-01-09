@extends('layouts.app')

@section('title', 'Simova Dev - Agence de Développement Web')
@section('description', 'Simova Dev, votre agence de développement web. Nous créons des applications web modernes et performantes avec Laravel, React et Python.')

@push('styles')
<style>
    /* ========================================
       INTRO ANIMATION - CINEMATIC STYLE
    ======================================== */
    .intro-overlay {
        position: fixed;
        inset: 0;
        z-index: 9999;
        background: #0a0a0a;
        display: flex;
        flex-direction: column;
        align-items: center;
        justify-content: center;
        overflow: hidden;
    }

    .intro-overlay.hidden {
        pointer-events: none;
    }

    /* Intro background effects */
    .intro-bg-glow {
        position: absolute;
        width: 600px;
        height: 600px;
        border-radius: 50%;
        filter: blur(120px);
        opacity: 0;
    }

    .intro-bg-glow-1 {
        background: radial-gradient(circle, rgba(255,85,0,0.3) 0%, transparent 70%);
        top: -20%;
        left: -10%;
    }

    .intro-bg-glow-2 {
        background: radial-gradient(circle, rgba(86,156,214,0.25) 0%, transparent 70%);
        bottom: -20%;
        right: -10%;
    }

    /* Particles in intro */
    .intro-particles {
        position: absolute;
        inset: 0;
        overflow: hidden;
        pointer-events: none;
    }

    .intro-particle {
        position: absolute;
        font-family: 'JetBrains Mono', monospace;
        font-weight: 700;
        opacity: 0;
        color: #ff5500;
    }

    /* ========================================
       PHASE 1: LOGO "Simova.dev_"
    ======================================== */
    .intro-logo {
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: clamp(2.5rem, 8vw, 5rem);
        font-weight: 700;
        position: relative;
        z-index: 10;
        opacity: 0;
    }

    .logo-text {
        color: #fff;
        display: inline-flex;
    }

    .logo-char {
        display: inline-block;
        opacity: 0;
        transform: translateY(20px);
    }

    .logo-dot {
        color: #ff5500;
        opacity: 0;
        transform: scale(0);
        text-shadow: 0 0 30px rgba(255,85,0,0.8);
    }

    .logo-dev {
        color: #888;
        display: inline-flex;
    }

    .logo-dev .logo-char {
        transform: translateY(20px);
    }

    .logo-cursor {
        color: #ff5500;
        opacity: 0;
    }

    .logo-cursor.blink {
        animation: cursor-blink 0.6s step-end infinite;
    }

    @keyframes cursor-blink {
        0%, 100% { opacity: 1; }
        50% { opacity: 0; }
    }

    /* ========================================
       PHASE 2: MESSAGE "vous présente" + "Bienvenue"
    ======================================== */
    .intro-message {
        position: absolute;
        display: flex;
        flex-direction: column;
        align-items: center;
        justify-content: center;
        text-align: center;
        opacity: 0;
        z-index: 10;
        top: 50%;
        left: 50%;
        transform: translate(-50%, -50%);
        width: 100%;
    }

    .message-presents {
        font-size: clamp(1rem, 2.5vw, 1.5rem);
        color: #666;
        font-style: italic;
        letter-spacing: 0.3em;
        margin-bottom: 30px;
        opacity: 0;
        transform: translateY(30px);
        text-transform: lowercase;
    }

    .message-welcome {
        font-size: clamp(5rem, 20vw, 16rem);
        font-weight: 900;
        color: #222;
        line-height: 1;
        letter-spacing: -0.03em;
        position: relative;
        text-transform: uppercase;
        opacity: 0;
        transform: scale(0.5);
    }

    /* État "éteint" - texte sombre */
    .message-welcome.flicker {
        animation: neon-flicker 0.8s ease-out forwards;
    }

    /* État "allumé" - gradient bleu/orange */
    .message-welcome.glow {
        color: transparent;
        background: linear-gradient(
            135deg,
            #569cd6 0%,
            #fff 30%,
            #ff5500 50%,
            #fff 70%,
            #569cd6 100%
        );
        background-size: 200% 200%;
        background-clip: text;
        -webkit-background-clip: text;
        animation: welcome-gradient 4s ease infinite;
        text-shadow:
            0 0 10px rgba(255,85,0,0.5),
            0 0 20px rgba(86,156,214,0.3);
    }

    /* Lueur derrière le texte */
    .message-welcome::before {
        content: 'BIENVENUE';
        position: absolute;
        inset: 0;
        color: transparent;
        background: linear-gradient(135deg, #569cd6 0%, #ff5500 100%);
        background-clip: text;
        -webkit-background-clip: text;
        filter: blur(15px);
        opacity: 0;
        z-index: -1;
        transition: opacity 0.3s ease;
    }

    .message-welcome.glow::before {
        opacity: 0.4;
    }

    /* Animation de flickering - lumière qui galère à s'allumer */
    @keyframes neon-flicker {
        0% {
            color: #222;
            text-shadow: none;
        }
        10% {
            color: #ff5500;
            text-shadow: 0 0 5px rgba(255,85,0,0.5);
        }
        12% {
            color: #333;
            text-shadow: none;
        }
        20% {
            color: #569cd6;
            text-shadow: 0 0 8px rgba(86,156,214,0.6);
        }
        23% {
            color: #222;
            text-shadow: none;
        }
        35% {
            color: #ff5500;
            text-shadow: 0 0 10px rgba(255,85,0,0.4);
        }
        38% {
            color: #444;
            text-shadow: none;
        }
        50% {
            color: #569cd6;
            text-shadow: 0 0 6px rgba(86,156,214,0.5);
        }
        55% {
            color: #333;
            text-shadow: none;
        }
        70% {
            color: #ff5500;
            text-shadow: 0 0 12px rgba(255,85,0,0.6);
        }
        75% {
            color: #555;
            text-shadow: none;
        }
        90%, 100% {
            color: #fff;
            text-shadow:
                0 0 10px rgba(255,85,0,0.6),
                0 0 20px rgba(86,156,214,0.4);
        }
    }

    @keyframes welcome-gradient {
        0%, 100% { background-position: 0% 50%; }
        50% { background-position: 100% 50%; }
    }

    /* Loading bar */
    .intro-loader {
        position: absolute;
        bottom: 60px;
        left: 50%;
        transform: translateX(-50%);
        width: 200px;
        height: 2px;
        background: #1a1a1a;
        border-radius: 2px;
        overflow: hidden;
    }

    .intro-loader-bar {
        height: 100%;
        width: 0;
        background: linear-gradient(90deg, #ff5500, #ff7733);
    }

    /* Nav hidden state */
    #main-nav.nav-hidden {
        transform: translateY(-100%);
        opacity: 0;
        pointer-events: none;
    }

    #main-nav {
        transition: transform 0.8s cubic-bezier(0.34, 1.56, 0.64, 1), opacity 0.6s ease;
    }

    /* Hero visible - les éléments internes ont leurs propres animations */
    .hero {
        opacity: 1;
    }

    /* ========================================
       NO-INTRO STATE (when animation is skipped)
    ======================================== */
    body.no-intro .intro-overlay {
        display: none !important;
    }

    body.no-intro .hero {
        opacity: 1 !important;
    }

    body.no-intro .code-line {
        opacity: 1 !important;
        transform: none !important;
        filter: none !important;
    }

    body.no-intro .hero-actions {
        opacity: 1 !important;
        transform: none !important;
    }


    body.no-intro #main-nav {
        transform: none !important;
        opacity: 1 !important;
    }

    /* ========================================
       CODE STYLE VARIABLES
    ======================================== */
    :root {
        --code-bg: #0d0d0d;
        --code-line: #1a1a1a;
        --code-gutter: 60px;
        --c-comment: #6a9955;
        --c-keyword: #c586c0;
        --c-string: #ce9178;
        --c-variable: #9cdcfe;
        --c-function: #dcdcaa;
        --c-tag: #569cd6;
        --c-bracket: #ffd700;
        --c-text: #d4d4d4;
        --c-accent: #ff4d00;
    }

    /* ========================================
       HERO - CINEMATIC STYLE
    ======================================== */
    .hero {
        min-height: 100vh;
        display: flex;
        align-items: center;
        padding: 120px 0 80px;
        position: relative;
        overflow: hidden;
    }

    @media (max-width: 768px) {
        .hero {
            padding: 30px 0 80px;
        }
    }

    /* Hero background effects - Désactivés sur mobile pour performance */
    .hero::before,
    .hero::after {
        content: '';
        position: absolute;
        pointer-events: none;
        display: none; /* Désactivé par défaut pour mobile */
    }

    /* Grid overlay effect - Désactivé sur mobile */
    .hero .grid-overlay {
        display: none;
    }

    /* Activer les effets uniquement sur desktop */
    @media (min-width: 769px) {
        .hero::before {
            display: block;
            top: -50%;
            right: -30%;
            width: 80%;
            height: 150%;
            background: radial-gradient(ellipse, rgba(255,85,0,0.08) 0%, transparent 60%);
            filter: blur(60px);
            animation: heroGlow 8s ease-in-out infinite alternate;
        }

        .hero::after {
            display: block;
            bottom: -30%;
            left: -20%;
            width: 60%;
            height: 100%;
            background: radial-gradient(ellipse, rgba(86,156,214,0.05) 0%, transparent 60%);
            filter: blur(80px);
            animation: heroGlow2 10s ease-in-out infinite alternate;
        }

        @keyframes heroGlow {
            0% { transform: translate(0, 0) scale(1); opacity: 0.5; }
            100% { transform: translate(-30px, 20px) scale(1.1); opacity: 0.8; }
        }

        @keyframes heroGlow2 {
            0% { transform: translate(0, 0) scale(1); opacity: 0.3; }
            100% { transform: translate(20px, -30px) scale(1.15); opacity: 0.5; }
        }

        .hero .grid-overlay {
            display: block;
            position: absolute;
            inset: 0;
            background-image:
                linear-gradient(rgba(255,85,0,0.03) 1px, transparent 1px),
                linear-gradient(90deg, rgba(255,85,0,0.03) 1px, transparent 1px);
            background-size: 50px 50px;
            pointer-events: none;
            opacity: 0.5;
        }
    }

    /* Code Lines */
    .code-line {
        display: flex;
        line-height: 2;
        opacity: 0;
        transform: translateX(-20px);
    }

    @media (max-width: 768px) {
        .code-line {
            line-height: 1.5;
            font-size: 0.625rem;
        }
    }

    .line-num {
        width: var(--code-gutter);
        text-align: right;
        padding-right: 24px;
        color: #4a4a4a;
        user-select: none;
        flex-shrink: 0;
    }

    @media (max-width: 768px) {
        .line-num {
            padding-right: 12px;
            font-size: 0.625rem;
        }
    }

    .line-content {
        flex: 1;
    }

    /* Code Syntax */
    .c-comment { color: var(--c-comment); font-style: italic; }
    .c-keyword { color: var(--c-keyword); }
    .c-string { color: var(--c-string); }
    .c-variable { color: var(--c-variable); }
    .c-function { color: var(--c-function); }
    .c-tag { color: var(--c-tag); }
    .c-bracket { color: var(--c-bracket); }
    .c-text { color: var(--c-text); }
    .c-accent { color: var(--c-accent); }

    /* Hero specific */
    .hero-line .line-content {
        font-size: clamp(2rem, 5vw, 3.5rem);
        font-weight: 700;
        line-height: 1.2;
    }

    @media (max-width: 768px) {
        .hero-line .line-content {
            font-size: clamp(1.25rem, 5vw, 2rem);
        }
    }

    .hero-line .c-tag {
        font-size: 0.4em;
        vertical-align: middle;
    }

    @media (max-width: 768px) {
        .hero-line .c-tag {
            font-size: 1em;
        }
    }

    .hero-name {
        color: #fff;
    }

    .hero-role {
        color: var(--c-text);
    }

    .hero-desc {
        color: #888;
        font-size: 1.1rem;
    }

    @media (max-width: 768px) {
        .hero-desc {
            font-size: 0.625rem;
        }
    }

    .status-dot {
        display: inline-block;
        width: 8px;
        height: 8px;
        background: #22c55e;
        border-radius: 50%;
        margin-left: 8px;
        animation: pulse 2s infinite;
    }

    @keyframes pulse {
        0%, 100% { box-shadow: 0 0 0 0 rgba(34,197,94,0.4); }
        50% { box-shadow: 0 0 0 6px rgba(34,197,94,0); }
    }

    /* Hero buttons */
    .hero-actions {
        display: flex;
        gap: 16px;
        margin-top: 48px;
        padding-left: var(--code-gutter);
        opacity: 0;
        transform: translateY(20px);
    }

    /* ========================================
       NEW HERO STYLES - CAPTIVATING AGENCY DESIGN
    ======================================== */

    /* Badge disponibilité */
    .hero-badge-available {
        display: inline-flex;
        align-items: center;
        gap: 10px;
        padding: 8px 16px;
        background: rgba(34, 197, 94, 0.1);
        border: 1px solid rgba(34, 197, 94, 0.3);
        border-radius: 50px;
        font-size: 0.85rem;
        color: #22c55e;
        font-weight: 500;
        opacity: 0;
        transform: translate3d(0, 20px, 0);
    }

    .hero.animate .hero-badge-available {
        animation: slideIn 0.6s ease forwards;
        animation-delay: 0.1s;
    }

    .hero-badge-available .status-dot {
        margin-left: 0;
        width: 8px;
        height: 8px;
    }

    /* Animation de base - slide in depuis le bas (GPU accelerated) */
    @keyframes slideIn {
        from {
            opacity: 0;
            transform: translate3d(0, 20px, 0);
        }
        to {
            opacity: 1;
            transform: translate3d(0, 0, 0);
        }
    }

    /* Optimisation GPU pour les éléments animés */
    .hero-badge-available,
    .hero-title-line,
    .hero-subtitle-main,
    .hero-stats,
    .hero-actions-new,
    .hero-tech-stack,
    .tech-icon {
        will-change: transform, opacity;
        backface-visibility: hidden;
    }

    /* Après animation, nettoyer will-change */
    .hero.animate .hero-badge-available,
    .hero.animate .hero-title-line,
    .hero.animate .hero-subtitle-main,
    .hero.animate .hero-stats,
    .hero.animate .hero-actions-new,
    .hero.animate .hero-tech-stack {
        animation-fill-mode: forwards;
    }

    /* Hero Headline */
    .hero-headline {
        margin-bottom: 24px;
    }

    .hero-title-main {
        font-size: clamp(1.8rem, 5vw, 3.5rem);
        font-weight: 700;
        line-height: 1.2;
        letter-spacing: -0.02em;
        margin: 0;
    }

    .hero-title-line {
        display: block;
        color: #fff;
        opacity: 0;
        transform: translate3d(0, 20px, 0);
    }

    .hero.animate .hero-title-line {
        animation: slideIn 0.7s ease forwards;
    }

    .hero.animate .hero-title-line:nth-child(1) {
        animation-delay: 0.3s;
    }

    .hero.animate .hero-title-line:nth-child(2) {
        animation-delay: 0.5s;
    }

    /* Text Gradient Hero - Orange */
    .text-gradient-hero {
        background: linear-gradient(135deg, #ff5500 0%, #ff6a1a 50%, #ff8844 100%);
        -webkit-background-clip: text;
        background-clip: text;
        color: transparent;
        display: inline-block;
    }

    /* Text Gradient Blue */
    .text-gradient-blue {
        background: linear-gradient(135deg, #569cd6 0%, #7fb5e8 50%, #a8d4f7 100%);
        -webkit-background-clip: text;
        background-clip: text;
        color: transparent;
        display: inline-block;
    }

    /* Hero Subtitle */
    .hero-subtitle-main {
        font-size: clamp(0.95rem, 2vw, 1.15rem);
        line-height: 1.7;
        color: #9ca3af;
        max-width: 550px;
        margin-bottom: 32px;
        opacity: 0;
        transform: translate3d(0, 20px, 0);
    }

    .hero.animate .hero-subtitle-main {
        animation: slideIn 0.7s ease forwards;
        animation-delay: 0.7s;
    }

    .hero-subtitle-main strong {
        color: #fff;
        font-weight: 600;
    }

    .highlight-text {
        color: #ff5500;
        font-weight: 700;
    }

    /* Hero Stats - Compact style */
    .hero-stats {
        display: flex;
        align-items: center;
        gap: 0;
        margin-bottom: 32px;
        opacity: 0;
        transform: translate3d(0, 20px, 0);
    }

    .hero.animate .hero-stats {
        animation: slideIn 0.7s ease forwards;
        animation-delay: 0.9s;
    }

    .hero-stat {
        display: flex;
        flex-direction: column;
        align-items: flex-start;
        padding: 0 24px;
    }

    .hero-stat:first-child {
        padding-left: 0;
    }

    .hero-stat-number {
        font-size: clamp(1.5rem, 3vw, 2.2rem);
        font-weight: 700;
        color: #fff;
        line-height: 1;
        margin-bottom: 4px;
    }

    .hero-stat:nth-child(1) .hero-stat-number { color: #ff5500; }
    .hero-stat:nth-child(3) .hero-stat-number { color: #569cd6; }
    .hero-stat:nth-child(5) .hero-stat-number { color: #4ec9b0; }

    .hero-stat-label {
        font-size: 0.75rem;
        color: #6b7280;
        font-weight: 500;
        text-transform: uppercase;
        letter-spacing: 0.05em;
    }

    .hero-stat-divider {
        width: 1px;
        height: 40px;
        background: linear-gradient(180deg, transparent, #374151, transparent);
    }

    /* Hero Actions - Compact buttons with animations */
    .hero-actions-new {
        display: flex;
        gap: 12px;
        flex-wrap: wrap;
        margin-bottom: 40px;
        opacity: 0;
        transform: translate3d(0, 20px, 0);
    }

    .hero.animate .hero-actions-new {
        animation: slideIn 0.7s ease forwards;
        animation-delay: 1.1s;
    }

    .btn-hero-primary {
        display: inline-flex;
        align-items: center;
        gap: 10px;
        padding: 14px 28px;
        background: linear-gradient(135deg, #ff5500 0%, #e64a00 100%);
        color: #fff;
        font-weight: 600;
        font-size: 0.95rem;
        border-radius: 10px;
        text-decoration: none;
        transition: all 0.4s cubic-bezier(0.16, 1, 0.3, 1);
        position: relative;
        overflow: hidden;
        box-shadow: 0 8px 30px rgba(255, 85, 0, 0.3);
    }

    .btn-hero-primary::before {
        content: '';
        position: absolute;
        inset: 0;
        background: linear-gradient(135deg, #ff6a1a 0%, #ff5500 100%);
        opacity: 0;
        transition: opacity 0.4s ease;
    }

    /* Shine animation - uniquement sur desktop */
    @media (min-width: 769px) {
        .btn-hero-primary::after {
            content: '';
            position: absolute;
            top: 0;
            left: -100%;
            width: 100%;
            height: 100%;
            background: linear-gradient(90deg, transparent, rgba(255,255,255,0.3), transparent);
            animation: btnShine 3s ease-in-out infinite;
            animation-delay: 2s;
        }

        @keyframes btnShine {
            0% { left: -100%; }
            50%, 100% { left: 100%; }
        }
    }

    /* Hover uniquement desktop */
    @media (min-width: 769px) {
        .btn-hero-primary:hover {
            transform: translateY(-3px) scale(1.02);
            box-shadow: 0 15px 45px rgba(255, 85, 0, 0.45);
        }
    }

    .btn-hero-primary:hover::before {
        opacity: 1;
    }

    .btn-hero-primary span,
    .btn-hero-primary svg {
        position: relative;
        z-index: 1;
    }

    .btn-hero-primary svg {
        transition: transform 0.3s ease;
        width: 18px;
        height: 18px;
    }

    .btn-hero-primary:hover svg {
        transform: translateX(4px);
    }

    .btn-hero-secondary {
        display: inline-flex;
        align-items: center;
        gap: 8px;
        padding: 14px 24px;
        background: rgba(255, 255, 255, 0.05);
        border: 1px solid rgba(255, 255, 255, 0.1);
        color: #fff;
        font-weight: 500;
        font-size: 0.9rem;
        border-radius: 10px;
        text-decoration: none;
        transition: background 0.3s ease, border-color 0.3s ease, color 0.3s ease;
    }

    /* Backdrop blur uniquement desktop */
    @media (min-width: 769px) {
        .btn-hero-secondary {
            backdrop-filter: blur(10px);
        }

        .btn-hero-secondary:hover {
            background: rgba(86, 156, 214, 0.1);
            border-color: rgba(86, 156, 214, 0.3);
            transform: translateY(-2px);
            color: #569cd6;
        }
    }

    .btn-hero-secondary svg {
        opacity: 0.7;
        transition: all 0.3s ease;
        width: 18px;
        height: 18px;
    }

    .btn-hero-secondary:hover svg {
        opacity: 1;
        color: #569cd6;
    }

    /* Hero Tech Stack */
    .hero-tech-stack {
        display: flex;
        align-items: center;
        gap: 16px;
        opacity: 0;
        transform: translate3d(0, 20px, 0);
    }

    .hero.animate .hero-tech-stack {
        animation: slideIn 0.7s ease forwards;
        animation-delay: 1.3s;
    }

    .hero-tech-label {
        font-size: 0.75rem;
        color: #4b5563;
        font-weight: 500;
        text-transform: uppercase;
        letter-spacing: 0.1em;
    }

    .hero-tech-icons {
        display: flex;
        align-items: center;
        gap: 8px;
    }

    .tech-icon {
        width: 36px;
        height: 36px;
        display: flex;
        align-items: center;
        justify-content: center;
        background: rgba(255, 255, 255, 0.03);
        border: 1px solid rgba(255, 255, 255, 0.08);
        border-radius: 8px;
        color: #6b7280;
        transition: color 0.3s ease, border-color 0.3s ease, background 0.3s ease;
        cursor: pointer;
        opacity: 0;
        transform: translate3d(0, 20px, 0);
    }

    .hero.animate .tech-icon {
        animation: slideIn 0.5s ease forwards;
    }

    .hero.animate .tech-icon:nth-child(1) { animation-delay: 1.5s; }
    .hero.animate .tech-icon:nth-child(2) { animation-delay: 1.6s; }
    .hero.animate .tech-icon:nth-child(3) { animation-delay: 1.7s; }
    .hero.animate .tech-icon:nth-child(4) { animation-delay: 1.8s; }
    .hero.animate .tech-icon:nth-child(5) { animation-delay: 1.9s; }
    .hero.animate .tech-icon:nth-child(6) { animation-delay: 2.0s; }

    .tech-icon svg {
        width: 18px;
        height: 18px;
    }

    /* Hover effects uniquement sur desktop */
    @media (min-width: 769px) {
        .tech-icon:hover {
            color: #ff5500;
            border-color: rgba(255, 85, 0, 0.3);
            background: rgba(255, 85, 0, 0.1);
        }

        .tech-icon:nth-child(even):hover {
            color: #569cd6;
            border-color: rgba(86, 156, 214, 0.3);
            background: rgba(86, 156, 214, 0.1);
        }
    }

    /* Mobile Responsive */
    @media (max-width: 768px) {
        .hero-badge-available {
            font-size: 0.75rem;
            padding: 6px 14px;
        }

        .hero-title-main {
            font-size: clamp(1.5rem, 8vw, 2.2rem);
        }

        .hero-subtitle-main {
            font-size: 0.9rem;
            margin-bottom: 24px;
        }

        .hero-stats {
            flex-direction: column;
            align-items: flex-start;
            gap: 16px;
        }

        .hero-stat {
            padding: 0;
            flex-direction: row;
            align-items: center;
            gap: 10px;
        }

        .hero-stat-divider {
            display: none;
        }

        .hero-stat-number {
            font-size: 1.4rem;
        }

        .hero-stat-label {
            font-size: 0.7rem;
        }

        .hero-actions-new {
            flex-direction: column;
            gap: 10px;
        }

        .btn-hero-primary,
        .btn-hero-secondary {
            width: 100%;
            justify-content: center;
            padding: 12px 20px;
            font-size: 0.85rem;
        }

        .hero-tech-stack {
            flex-direction: column;
            align-items: flex-start;
            gap: 10px;
        }

        .hero-tech-icons {
            gap: 6px;
        }

        .tech-icon {
            width: 32px;
            height: 32px;
        }

        .tech-icon svg {
            width: 16px;
            height: 16px;
        }

        /* Animations plus rapides sur mobile */
        .hero.animate .hero-badge-available {
            animation-delay: 0s;
            animation-duration: 0.4s;
        }

        .hero.animate .hero-title-line {
            animation-duration: 0.4s;
        }

        .hero.animate .hero-title-line:nth-child(1) {
            animation-delay: 0.1s;
        }

        .hero.animate .hero-title-line:nth-child(2) {
            animation-delay: 0.2s;
        }

        .hero.animate .hero-subtitle-main {
            animation-delay: 0.3s;
            animation-duration: 0.4s;
        }

        .hero.animate .hero-stats {
            animation-delay: 0.4s;
            animation-duration: 0.4s;
        }

        .hero.animate .hero-actions-new {
            animation-delay: 0.5s;
            animation-duration: 0.4s;
        }

        .hero.animate .hero-tech-stack {
            animation-delay: 0.6s;
            animation-duration: 0.4s;
        }

        .hero.animate .tech-icon {
            animation-duration: 0.3s;
        }

        .hero.animate .tech-icon:nth-child(1) { animation-delay: 0.7s; }
        .hero.animate .tech-icon:nth-child(2) { animation-delay: 0.75s; }
        .hero.animate .tech-icon:nth-child(3) { animation-delay: 0.8s; }
        .hero.animate .tech-icon:nth-child(4) { animation-delay: 0.85s; }
        .hero.animate .tech-icon:nth-child(5) { animation-delay: 0.9s; }
        .hero.animate .tech-icon:nth-child(6) { animation-delay: 0.95s; }
    }

    /* ========================================
       SECTIONS
    ======================================== */
    section {
        padding: 100px 0;
    }

    .section-header {
        margin-bottom: 56px;
    }

    .section-code {
        background: var(--code-bg);
        border: 1px solid #1f1f1f;
        border-radius: 10px;
        padding: 20px 0;
        display: inline-block;
        min-width: 350px;
    }

    .section-line {
        display: flex;
        line-height: 1.8;
        padding-right: 24px;
    }

    /* ========================================
       SERVICE CARDS
    ======================================== */
    .cards-grid {
        display: grid;
        grid-template-columns: repeat(2, 1fr);
        gap: 32px;
    }

    @media (max-width: 768px) {
        .cards-grid { grid-template-columns: 1fr; }
    }

    .card {
        background: #111;
        border: 1px solid #1a1a1a;
        border-radius: 12px;
        padding: 32px;
        transition: all 0.3s ease;
    }

    .card:hover {
        transform: translateY(-6px);
        border-color: #2a2a2a;
        box-shadow: 0 20px 40px rgba(0,0,0,0.3);
    }

    .card-icon {
        width: 52px;
        height: 52px;
        background: rgba(255,77,0,0.1);
        border-radius: 12px;
        display: flex;
        align-items: center;
        justify-content: center;
        margin-bottom: 20px;
    }

    .card-icon svg {
        width: 26px;
        height: 26px;
        color: var(--c-accent);
    }

    .card h3 {
        font-size: 1.15rem;
        font-weight: 600;
        margin-bottom: 10px;
    }

    .card p {
        color: #666;
        line-height: 1.7;
        font-size: 0.95rem;
    }

    /* ========================================
       PROJECT CARDS
    ======================================== */
    .projects-grid {
        display: grid;
        grid-template-columns: repeat(3, 1fr);
        gap: 28px;
    }

    @media (max-width: 1200px) {
        .projects-grid { grid-template-columns: repeat(2, 1fr); }
    }

    @media (max-width: 768px) {
        .projects-grid { grid-template-columns: 1fr; }
    }

    .project-card {
        background: #111;
        border: 1px solid #1a1a1a;
        border-radius: 12px;
        overflow: hidden;
        transition: all 0.3s ease;
    }

    .project-card:hover {
        transform: translateY(-6px);
        border-color: #2a2a2a;
        box-shadow: 0 20px 40px rgba(0,0,0,0.3);
    }

    .project-media {
        aspect-ratio: 16/10;
        background: #0a0a0a;
        position: relative;
        overflow: hidden;
    }

    .project-media video {
        width: 100%;
        height: 100%;
        object-fit: cover;
        transition: transform 0.4s ease;
    }

    .project-card:hover .project-media video {
        transform: scale(1.05);
    }

    .project-overlay {
        position: absolute;
        inset: 0;
        background: rgba(0,0,0,0.4);
        display: flex;
        align-items: center;
        justify-content: center;
        transition: opacity 0.3s;
    }

    .project-card:hover .project-overlay {
        opacity: 0;
    }

    .project-play {
        width: 56px;
        height: 56px;
        background: rgba(255,255,255,0.1);
        backdrop-filter: blur(8px);
        border-radius: 50%;
        display: flex;
        align-items: center;
        justify-content: center;
    }

    .project-badge {
        position: absolute;
        top: 14px;
        right: 14px;
        font-size: 0.75rem;
        font-weight: 600;
        padding: 5px 12px;
        border-radius: 6px;
        backdrop-filter: blur(8px);
    }

    .project-body {
        padding: 22px;
    }

    .project-body h3 {
        font-weight: 600;
        margin-bottom: 8px;
        transition: color 0.2s;
    }

    .project-card:hover .project-body h3 {
        color: var(--c-accent);
    }

    .project-body p {
        color: #666;
        font-size: 0.9rem;
        line-height: 1.6;
        margin-bottom: 14px;
    }

    .project-tags {
        display: flex;
        flex-wrap: wrap;
        gap: 8px;
    }

    /* Demo Project Styles */
    .project-media img {
        width: 100%;
        height: 100%;
        object-fit: cover;
        transition: transform 0.4s ease;
    }

    .project-card:hover .project-media img {
        transform: scale(1.05);
    }

    .demo-view-btn {
        padding: 10px 20px;
        background: rgba(255,77,0,0.9);
        backdrop-filter: blur(8px);
        border: 1px solid #ff4d00;
        border-radius: 8px;
        display: flex;
        align-items: center;
        gap: 8px;
        font-weight: 600;
        font-size: 13px;
        color: #fff;
        transition: all 0.3s ease;
        transform: translateY(10px);
        opacity: 0;
    }

    .project-card:hover .demo-view-btn {
        transform: translateY(0);
        opacity: 1;
    }

    /* Load More Button */
    .load-more-container {
        display: flex;
        justify-content: center;
    }
    .btn-load-more {
        display: inline-flex;
        align-items: center;
        gap: 12px;
        padding: 16px 32px;
        background: linear-gradient(135deg, #ff4d00 0%, #ff6b35 100%);
        color: white;
        border: none;
        border-radius: 12px;
        font-family: 'JetBrains Mono', monospace;
        font-size: 16px;
        font-weight: 600;
        cursor: pointer;
        transition: all 0.3s ease;
        box-shadow: 0 4px 15px rgba(255,77,0,0.3);
    }
    .btn-load-more:hover {
        transform: translateY(-2px);
        box-shadow: 0 8px 25px rgba(255,77,0,0.4);
        background: linear-gradient(135deg, #ff6b35 0%, #ff4d00 100%);
    }
    .btn-load-more:active {
        transform: translateY(0);
    }
    .btn-load-more .btn-icon {
        transition: transform 0.3s ease;
    }
    .btn-load-more:hover .btn-icon {
        transform: translateY(3px);
    }

    .demo-badge {
        background: rgba(255,77,0,0.2) !important;
        color: #ff4d00 !important;
    }

    .project-tag {
        font-size: 0.75rem;
        color: #777;
        background: rgba(255,255,255,0.05);
        padding: 5px 12px;
        border-radius: 100px;
    }

    /* ========================================
       PARCOURS
    ======================================== */
    .parcours-grid {
        display: grid;
        grid-template-columns: 1fr 1fr;
        gap: 60px;
    }

    @media (max-width: 900px) {
        .parcours-grid { grid-template-columns: 1fr; gap: 40px; }
    }

    .timeline {
        position: relative;
        padding-left: 30px;
    }

    .timeline::before {
        content: '';
        position: absolute;
        left: 6px;
        top: 8px;
        bottom: 8px;
        width: 2px;
        background: linear-gradient(to bottom, var(--c-accent), #222);
    }

    .timeline-item {
        position: relative;
        padding-bottom: 36px;
    }

    .timeline-item:last-child { padding-bottom: 0; }

    .timeline-dot {
        position: absolute;
        left: -30px;
        top: 6px;
        width: 14px;
        height: 14px;
        background: #0a0a0a;
        border: 3px solid var(--c-accent);
        border-radius: 50%;
    }

    .timeline-date {
        font-size: 0.85rem;
        color: var(--c-accent);
        margin-bottom: 6px;
    }

    .timeline-title {
        font-weight: 600;
        margin-bottom: 6px;
    }

    .timeline-text {
        color: #666;
        font-size: 0.9rem;
        line-height: 1.6;
    }

    .stats-grid {
        display: grid;
        grid-template-columns: 1fr 1fr;
        gap: 20px;
    }

    .stat-card {
        background: #111;
        border: 1px solid #1a1a1a;
        border-radius: 12px;
        padding: 28px;
        text-align: center;
    }

    .stat-num {
        font-size: 2.8rem;
        font-weight: 700;
        line-height: 1;
        margin-bottom: 6px;
    }

    .stat-label {
        color: #666;
        font-size: 0.85rem;
    }

    /* ========================================
       CONTACT
    ======================================== */
    .contact-grid {
        display: flex;
        flex-wrap: wrap;
        gap: 20px;
    }

    .contact-card {
        background: #111;
        border: 1px solid #1a1a1a;
        border-radius: 12px;
        padding: 22px 28px;
        display: flex;
        align-items: center;
        gap: 18px;
        transition: all 0.3s ease;
    }

    .contact-card:hover {
        transform: translateY(-4px);
        border-color: #2a2a2a;
        box-shadow: 0 16px 32px rgba(0,0,0,0.3);
    }

    .contact-icon {
        width: 50px;
        height: 50px;
        background: rgba(255,77,0,0.1);
        border-radius: 12px;
        display: flex;
        align-items: center;
        justify-content: center;
        flex-shrink: 0;
    }

    .contact-icon svg {
        width: 24px;
        height: 24px;
        color: var(--c-accent);
    }

    .contact-label {
        font-weight: 600;
        margin-bottom: 2px;
    }

    .contact-value {
        color: #666;
        font-size: 0.85rem;
    }

    /* ==================== CV & RESSOURCES SECTION ==================== */
    .cv-grid {
        display: grid;
        grid-template-columns: repeat(2, 1fr);
        gap: 32px;
        max-width: 900px;
        margin: 0 auto;
    }

    @media (max-width: 768px) {
        .cv-grid { grid-template-columns: 1fr; }
    }

    /* Flyer Card - Full Width Modern Design */
    .flyer-card-wrapper {
        background: linear-gradient(135deg, rgba(255,77,0,0.05) 0%, rgba(0,0,0,0.3) 100%);
        border: 2px solid rgba(255,77,0,0.2);
        border-radius: 20px;
        padding: 48px 60px;
        position: relative;
        overflow: hidden;
        transition: all 0.5s cubic-bezier(0.175, 0.885, 0.32, 1.275);
        max-width: 1200px;
        margin: 0 auto;
    }

    .flyer-card-wrapper::before {
        content: '';
        position: absolute;
        top: 0;
        left: -100%;
        width: 100%;
        height: 100%;
        background: linear-gradient(90deg, transparent, rgba(255,77,0,0.1), transparent);
        transition: left 0.8s ease;
    }

    .flyer-card-wrapper:hover::before {
        left: 100%;
    }

    .flyer-card-wrapper::after {
        content: '';
        position: absolute;
        inset: 0;
        background: radial-gradient(circle at top right, rgba(255,77,0,0.15) 0%, transparent 70%);
        pointer-events: none;
        opacity: 0;
        transition: opacity 0.5s ease;
    }

    .flyer-card-wrapper:hover::after {
        opacity: 1;
    }

    .flyer-card-wrapper:hover {
        transform: translateY(-4px);
        border-color: rgba(255,77,0,0.4);
        box-shadow: 0 25px 60px rgba(255,77,0,0.25), 0 0 80px rgba(255,77,0,0.1);
    }

    .flyer-content-grid {
        display: grid;
        grid-template-columns: auto 1fr auto;
        align-items: center;
        gap: 40px;
        position: relative;
        z-index: 1;
    }

    @media (max-width: 968px) {
        .flyer-content-grid {
            grid-template-columns: 1fr;
            text-align: center;
            gap: 32px;
        }

        .flyer-card-wrapper {
            padding: 40px 32px;
        }
    }

    .flyer-icon-wrapper {
        width: 100px;
        height: 100px;
        background: linear-gradient(135deg, rgba(255,77,0,0.2) 0%, rgba(255,77,0,0.05) 100%);
        border: 2px solid rgba(255,77,0,0.3);
        border-radius: 20px;
        display: flex;
        align-items: center;
        justify-content: center;
        position: relative;
        transition: all 0.4s ease;
    }

    .flyer-card-wrapper:hover .flyer-icon-wrapper {
        transform: scale(1.1) rotate(-5deg);
        background: linear-gradient(135deg, rgba(255,77,0,0.3) 0%, rgba(255,77,0,0.1) 100%);
        border-color: rgba(255,77,0,0.5);
        box-shadow: 0 10px 40px rgba(255,77,0,0.4);
    }

    .flyer-icon-wrapper svg {
        width: 48px;
        height: 48px;
        color: #ff4d00;
        transition: all 0.3s ease;
    }

    .flyer-card-wrapper:hover .flyer-icon-wrapper svg {
        color: #fff;
        transform: scale(1.15);
    }

    .flyer-text-content {
        flex: 1;
    }

    .flyer-badge {
        display: inline-block;
        background: rgba(255,77,0,0.15);
        color: #ff4d00;
        padding: 6px 16px;
        border-radius: 20px;
        font-size: 0.75rem;
        font-weight: 700;
        text-transform: uppercase;
        letter-spacing: 1px;
        margin-bottom: 16px;
        border: 1px solid rgba(255,77,0,0.3);
    }

    .flyer-title {
        font-size: 2rem;
        font-weight: 700;
        margin-bottom: 12px;
        color: #fff;
    }

    .flyer-description {
        color: #999;
        line-height: 1.7;
        font-size: 1rem;
        max-width: 600px;
    }

    @media (max-width: 968px) {
        .flyer-description {
            margin: 0 auto;
        }
    }

    .flyer-features-list {
        display: grid;
        grid-template-columns: repeat(3, 1fr);
        gap: 20px;
        margin-top: 20px;
    }

    @media (max-width: 968px) {
        .flyer-features-list {
            grid-template-columns: 1fr;
            gap: 12px;
        }
    }

    .flyer-feature-item {
        display: flex;
        align-items: center;
        gap: 10px;
        font-size: 0.9rem;
        color: #aaa;
    }

    .flyer-feature-item svg {
        width: 18px;
        height: 18px;
        color: #ff4d00;
        flex-shrink: 0;
    }

    .flyer-cta-button {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        gap: 12px;
        padding: 18px 36px;
        font-size: 16px;
        font-weight: 700;
        color: #fff;
        background: linear-gradient(135deg, #ff4d00 0%, #ff6a2a 100%);
        border: 2px solid #ff4d00;
        border-radius: 12px;
        text-decoration: none;
        transition: all 0.4s cubic-bezier(0.175, 0.885, 0.32, 1.275);
        box-shadow: 0 10px 30px rgba(255,77,0,0.3);
        position: relative;
        overflow: hidden;
        white-space: nowrap;
    }

    .flyer-cta-button::before {
        content: '';
        position: absolute;
        top: 50%;
        left: 50%;
        width: 0;
        height: 0;
        border-radius: 50%;
        background: rgba(255,255,255,0.3);
        transform: translate(-50%, -50%);
        transition: width 0.6s ease, height 0.6s ease;
    }

    .flyer-cta-button:hover::before {
        width: 300px;
        height: 300px;
    }

    .flyer-cta-button:hover {
        transform: translateY(-3px) scale(1.05);
        box-shadow: 0 15px 50px rgba(255,77,0,0.5);
        border-color: #ff6a2a;
    }

    .flyer-cta-button svg {
        width: 20px;
        height: 20px;
        transition: transform 0.3s ease;
        position: relative;
        z-index: 1;
    }

    .flyer-cta-button span {
        position: relative;
        z-index: 1;
    }

    .flyer-cta-button:hover svg {
        transform: translateX(5px);
    }

    /* Old cv-card styles kept for compatibility */
    .cv-card {
        background: #111;
        border: 1px solid #1a1a1a;
        border-radius: 16px;
        padding: 36px;
        text-align: center;
        transition: all 0.4s ease;
    }

    .cv-card-featured {
        border-color: rgba(255,77,0,0.3);
        background: linear-gradient(135deg, rgba(255,77,0,0.03) 0%, #111 100%);
    }

    .cv-card:hover {
        transform: translateY(-8px);
        border-color: #2a2a2a;
        box-shadow: 0 20px 50px rgba(0,0,0,0.4);
    }

    .cv-card-featured:hover {
        border-color: rgba(255,77,0,0.5);
        box-shadow: 0 20px 50px rgba(255,77,0,0.2);
    }

    .cv-card-icon {
        width: 80px;
        height: 80px;
        background: rgba(255,77,0,0.1);
        border-radius: 16px;
        display: flex;
        align-items: center;
        justify-content: center;
        margin: 0 auto 24px;
        color: #ff4d00;
    }

    .cv-card-icon-secondary {
        background: rgba(255,255,255,0.05);
        color: #fff;
    }

    .cv-card h3 {
        font-size: 1.5rem;
        font-weight: 700;
        margin-bottom: 12px;
    }

    .cv-card p {
        color: #888;
        line-height: 1.7;
        margin-bottom: 24px;
        font-size: 0.95rem;
    }

    .cv-card-features {
        display: flex;
        flex-direction: column;
        gap: 10px;
        margin-bottom: 28px;
        text-align: left;
    }

    .cv-feature {
        display: flex;
        align-items: center;
        gap: 8px;
        font-size: 0.9rem;
        color: #aaa;
    }

    .cv-feature svg {
        color: #ff4d00;
        flex-shrink: 0;
    }

    .cv-download-btn {
        display: inline-flex;
        align-items: center;
        gap: 10px;
        padding: 14px 28px;
        font-size: 14px;
        font-weight: 600;
        color: #fff;
        background: rgba(255,255,255,0.05);
        border: 1px solid #2a2a2a;
        border-radius: 10px;
        transition: all 0.3s cubic-bezier(0.175, 0.885, 0.32, 1.275);
    }

    .cv-download-primary {
        background: #ff4d00;
        border-color: #ff4d00;
    }

    .cv-download-btn:hover {
        background: rgba(255,255,255,0.1);
        border-color: #ff4d00;
        transform: translateY(-3px);
        box-shadow: 0 10px 30px rgba(0,0,0,0.3);
    }

    .cv-download-primary:hover {
        background: #ff6a2a;
        box-shadow: 0 10px 30px rgba(255,77,0,0.3);
    }

    .cv-download-btn svg {
        transition: transform 0.3s ease;
    }

    .cv-download-btn:hover svg {
        transform: translateY(3px);
    }

    /* ==================== CINEMATIC ANIMATION STYLES ==================== */

    /* 3D Perspective for cards */
    .cards-grid, .projects-grid, .cv-grid, .stats-grid, .contact-grid {
        perspective: 1000px;
    }

    .card, .project-card, .cv-card, .stat-card, .contact-card {
        transform-style: preserve-3d;
        backface-visibility: hidden;
        will-change: transform, opacity;
    }

    /* Enhanced glow effects */
    .card:hover .card-icon,
    .contact-card:hover .contact-icon {
        box-shadow: 0 0 30px rgba(255,77,0,0.4);
        transition: box-shadow 0.3s ease;
    }

    /* Hero code lines 3D */
    .code-line {
        transform-style: preserve-3d;
        will-change: transform, opacity;
    }

    /* Glitch effect class */
    .glitch-active {
        animation: glitch 0.3s ease;
    }

    @keyframes glitch {
        0%, 100% { transform: translateX(0); }
        10% { transform: translateX(-5px); }
        20% { transform: translateX(5px); }
        30% { transform: translateX(-3px); }
        40% { transform: translateX(3px); }
        50% { transform: translateX(-2px); }
    }

    /* Glow pulse for accent elements */
    .hero-name, .c-accent {
        text-shadow: 0 0 20px rgba(255,77,0,0.3);
    }

    /* Scan line effect */
    .scan-line-effect {
        position: relative;
        overflow: hidden;
    }

    .scan-line-effect::after {
        content: '';
        position: absolute;
        top: -100%;
        left: 0;
        right: 0;
        height: 4px;
        background: linear-gradient(180deg, transparent, rgba(255,77,0,0.8), transparent);
        animation: scanLine 3s ease-in-out infinite;
    }

    @keyframes scanLine {
        0%, 100% { top: -10%; }
        50% { top: 110%; }
    }

    /* Enhanced button hover */
    .btn-accent {
        position: relative;
        overflow: hidden;
    }

    .btn-accent::before {
        content: '';
        position: absolute;
        top: 0;
        left: -100%;
        width: 100%;
        height: 100%;
        background: linear-gradient(90deg, transparent, rgba(255,255,255,0.2), transparent);
        transition: left 0.5s ease;
    }

    .btn-accent:hover::before {
        left: 100%;
    }

    /* Timeline dot glow */
    .timeline-dot {
        box-shadow: 0 0 0 0 rgba(255,77,0,0.4);
        transition: box-shadow 0.3s ease;
    }

    .timeline-item:hover .timeline-dot {
        box-shadow: 0 0 20px rgba(255,77,0,0.6);
    }

    /* Stat number glow on hover */
    .stat-card:hover .stat-num {
        text-shadow: 0 0 30px rgba(255,77,0,0.6);
    }

    /* Project card video glow */
    .project-card:hover .project-media {
        box-shadow: inset 0 0 30px rgba(255,77,0,0.2);
    }

    /* CV card featured glow animation */
    .cv-card-featured {
        position: relative;
    }

    .cv-card-featured::before {
        content: '';
        position: absolute;
        inset: -2px;
        background: linear-gradient(45deg, #ff5500, #569cd6, #4ec9b0, #ff5500);
        background-size: 400% 400%;
        border-radius: 18px;
        z-index: -1;
        opacity: 0;
        animation: gradientBorder 4s ease infinite;
        transition: opacity 0.3s ease;
    }

    .cv-card-featured:hover::before {
        opacity: 0.5;
    }

    @keyframes gradientBorder {
        0%, 100% { background-position: 0% 50%; }
        50% { background-position: 100% 50%; }
    }
</style>
@endpush

@section('content')

<!-- ==================== INTRO CINEMATIC OVERLAY ==================== -->
<div class="intro-overlay" id="intro-overlay">
    <!-- Background effects -->
    <div class="intro-bg-glow intro-bg-glow-1"></div>
    <div class="intro-bg-glow intro-bg-glow-2"></div>

    <!-- Floating code particles -->
    <div class="intro-particles">
        <span class="intro-particle" style="top: 15%; left: 8%; font-size: 28px;">{</span>
        <span class="intro-particle" style="top: 25%; left: 88%; font-size: 36px; color: #569cd6;">}</span>
        <span class="intro-particle" style="top: 65%; left: 12%; font-size: 22px; color: #dcdcaa;">()</span>
        <span class="intro-particle" style="top: 55%; left: 82%; font-size: 30px; color: #c586c0;">=></span>
        <span class="intro-particle" style="top: 12%; left: 55%; font-size: 20px; color: #4ec9b0;">;</span>
        <span class="intro-particle" style="top: 78%; left: 45%; font-size: 24px; color: #6a9955;">//</span>
        <span class="intro-particle" style="top: 35%; left: 5%; font-size: 32px;">[]</span>
        <span class="intro-particle" style="top: 82%; left: 92%; font-size: 34px; color: #ffd700;">&lt;/&gt;</span>
    </div>

    <!-- PHASE 1: Logo "Simova.dev_" -->
    <div class="intro-logo" id="intro-logo">
        <span class="logo-text">
            <span class="logo-char">S</span><span class="logo-char">i</span><span class="logo-char">m</span><span class="logo-char">o</span><span class="logo-char">v</span><span class="logo-char">a</span>
        </span>
        <span class="logo-dot">.</span>
        <span class="logo-dev">
            <span class="logo-char">D</span><span class="logo-char">e</span><span class="logo-char">v</span>
        </span>
        <span class="logo-cursor">_</span>
    </div>

    <!-- PHASE 2: Message "vous souhaite la" + "BIENVENUE" -->
    <div class="intro-message" id="intro-message">
        <div class="message-presents">vous souhaite la</div>
        <div class="message-welcome">BIENVENUE</div>
    </div>

    <!-- Loading bar -->
    <div class="intro-loader">
        <div class="intro-loader-bar"></div>
    </div>
</div>

<!-- ==================== HERO ==================== -->
<section class="hero" id="hero">
    <div class="grid-overlay"></div>
    <div class="max-w-7xl mx-auto px-6 w-full">

        <!-- Badge disponibilité -->
        <div style="margin-bottom: 24px;">
            <span class="hero-badge-available">
                <span class="status-dot"></span>
                <span>Disponible pour nouveaux projets</span>
            </span>
        </div>

        <!-- Titre Principal - Slogan du flyer -->
        <div class="hero-headline">
            <h1 class="hero-title-main">
                <span class="hero-title-line">Votre site doit <span class="text-gradient-hero">vendre</span>.</span>
                <span class="hero-title-line">On s'en <span class="text-gradient-blue">charge</span>.</span>
            </h1>
        </div>

        <!-- Sous-titre accrocheur -->
        <p class="hero-subtitle-main">
            Transformez vos visiteurs en clients avec un site qui <strong>convertit</strong>.
            Du site vitrine au SaaS complexe, nous créons des solutions web
            <span class="highlight-text">sur mesure</span>.
        </p>

        <!-- Stats rapides -->
        <div class="hero-stats">
            <div class="hero-stat">
                <span class="hero-stat-number">15+</span>
                <span class="hero-stat-label">Projets livrés</span>
            </div>
            <div class="hero-stat-divider"></div>
            <div class="hero-stat">
                <span class="hero-stat-number">100%</span>
                <span class="hero-stat-label">Dans les délais</span>
            </div>
            <div class="hero-stat-divider"></div>
            <div class="hero-stat">
                <span class="hero-stat-number">400€</span>
                <span class="hero-stat-label">Site vitrine</span>
            </div>
        </div>

        <!-- CTA Buttons -->
        <div class="hero-actions-new">
            <a href="{{ route('contact') }}" class="btn-hero-primary">
                <span>Demander un devis gratuit</span>
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 8l4 4m0 0l-4 4m4-4H3"/>
                </svg>
            </a>
            <a href="{{ route('projets') }}" class="btn-hero-secondary">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/>
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"/>
                </svg>
                <span>Voir nos réalisations</span>
            </a>
        </div>

        <!-- Technologies -->
        <div class="hero-tech-stack">
            <span class="hero-tech-label">Technologies maîtrisées</span>
            <div class="hero-tech-icons">
                <div class="tech-icon" title="Laravel">
                    <svg viewBox="0 0 24 24" fill="currentColor"><path d="M23.642 5.43a.364.364 0 01.014.1v5.149c0 .135-.073.26-.189.326l-4.323 2.49v4.934a.378.378 0 01-.188.326L9.93 23.949a.316.316 0 01-.066.027c-.008.002-.016.008-.024.01a.348.348 0 01-.192 0c-.011-.002-.02-.008-.03-.012-.02-.008-.042-.014-.062-.025L.533 18.755a.376.376 0 01-.189-.326V2.974c0-.033.005-.066.014-.098.003-.012.01-.02.014-.032a.369.369 0 01.023-.058c.004-.013.015-.022.023-.033l.033-.045c.012-.01.025-.018.037-.027.014-.012.027-.024.041-.034h.001L5.044.05a.375.375 0 01.378 0L9.936 2.646h.002c.015.01.027.021.04.033l.038.027c.013.014.02.03.033.045.008.011.02.021.025.033.01.02.017.038.024.058.003.011.01.021.013.032.01.031.014.064.014.098v9.652l3.76-2.164V5.527c0-.033.004-.066.013-.098.003-.01.01-.02.013-.032a.487.487 0 01.024-.059c.007-.012.018-.02.025-.033.012-.015.021-.03.033-.043.012-.012.025-.02.037-.028.014-.011.026-.023.041-.032h.001l4.513-2.598a.375.375 0 01.38 0l4.513 2.598c.016.01.027.021.042.031.012.01.025.018.036.028.013.014.022.03.034.044.008.012.019.021.024.033.011.02.018.04.024.06.006.01.012.021.015.032zm-.74 5.032V6.179l-1.578.908-2.182 1.256v4.283zm-4.51 7.75v-4.287l-2.147 1.225-6.126 3.498v4.325zM1.093 3.624v14.588l8.273 4.761v-4.325l-4.322-2.445-.002-.003-.002-.002c-.014-.01-.025-.021-.04-.031-.011-.01-.024-.018-.035-.027l-.001-.002c-.013-.012-.021-.025-.031-.04-.01-.011-.021-.022-.028-.036h-.002c-.008-.014-.013-.031-.02-.047-.006-.016-.014-.027-.018-.043a.49.49 0 01-.008-.057c-.002-.014-.006-.027-.006-.041V5.789l-2.18-1.257zM5.23.81L1.47 2.974l3.76 2.164 3.758-2.164zm1.956 13.505l2.182-1.256V3.624l-1.58.91-2.182 1.255v9.435zm11.581-10.95l-3.76 2.163 3.76 2.163 3.759-2.164zm-.376 4.978L16.21 7.087l-1.58-.907v4.283l2.182 1.256 1.58.908zm-8.65 9.654l5.514-3.148 2.756-1.572-3.757-2.163-4.323 2.489-3.941 2.27z"/></svg>
                </div>
                <div class="tech-icon" title="React">
                    <svg viewBox="0 0 24 24" fill="currentColor"><path d="M14.23 12.004a2.236 2.236 0 0 1-2.235 2.236 2.236 2.236 0 0 1-2.236-2.236 2.236 2.236 0 0 1 2.235-2.236 2.236 2.236 0 0 1 2.236 2.236zm2.648-10.69c-1.346 0-3.107.96-4.888 2.622-1.78-1.653-3.542-2.602-4.887-2.602-.41 0-.783.093-1.106.278-1.375.793-1.683 3.264-.973 6.365C1.98 8.917 0 10.42 0 12.004c0 1.59 1.99 3.097 5.043 4.03-.704 3.113-.39 5.588.988 6.38.32.187.69.275 1.102.275 1.345 0 3.107-.96 4.888-2.624 1.78 1.654 3.542 2.603 4.887 2.603.41 0 .783-.09 1.106-.275 1.374-.792 1.683-3.263.973-6.365C22.02 15.096 24 13.59 24 12.004c0-1.59-1.99-3.097-5.043-4.032.704-3.11.39-5.587-.988-6.38a2.167 2.167 0 0 0-1.092-.278zm-.005 1.09v.006c.225 0 .406.044.558.127.666.382.955 1.835.73 3.704-.054.46-.142.945-.25 1.44a23.476 23.476 0 0 0-3.107-.534A23.892 23.892 0 0 0 12.769 4.7c1.592-1.48 3.087-2.292 4.105-2.295zm-9.77.02c1.012 0 2.514.808 4.11 2.28-.686.72-1.37 1.537-2.02 2.442a22.73 22.73 0 0 0-3.113.538 15.02 15.02 0 0 1-.254-1.42c-.23-1.868.054-3.32.714-3.707.19-.09.4-.127.563-.132zm4.882 3.05c.455.468.91.992 1.36 1.564-.44-.02-.89-.034-1.345-.034-.46 0-.915.01-1.36.034.44-.572.895-1.096 1.345-1.565zM12 8.1c.74 0 1.477.034 2.202.093.406.582.802 1.203 1.183 1.86.372.64.71 1.29 1.018 1.946-.308.655-.646 1.31-1.013 1.95-.38.66-.773 1.288-1.18 1.87a25.64 25.64 0 0 1-4.412.005 26.64 26.64 0 0 1-1.183-1.86c-.372-.64-.71-1.29-1.018-1.946a25.17 25.17 0 0 1 1.013-1.954c.38-.66.773-1.286 1.18-1.868A25.245 25.245 0 0 1 12 8.098zm-3.635.254c-.24.377-.48.763-.704 1.16-.225.39-.435.782-.635 1.174-.265-.656-.49-1.31-.676-1.947.64-.15 1.315-.283 2.015-.386zm7.26 0c.695.103 1.365.23 2.006.387-.18.632-.405 1.282-.66 1.933a25.952 25.952 0 0 0-1.345-2.32zm3.063.675c.484.15.944.317 1.375.498 1.732.74 2.852 1.708 2.852 2.476-.005.768-1.125 1.74-2.857 2.475-.42.18-.88.342-1.355.493a23.966 23.966 0 0 0-1.1-2.98c.45-1.017.81-2.01 1.085-2.964zm-13.395.004c.278.96.645 1.957 1.1 2.98a23.142 23.142 0 0 0-1.086 2.964c-.484-.15-.944-.318-1.37-.5-1.732-.737-2.852-1.706-2.852-2.474 0-.768 1.12-1.742 2.852-2.476.42-.18.88-.342 1.356-.494zm11.678 4.28c.265.657.49 1.312.676 1.948-.64.157-1.316.29-2.016.39a25.819 25.819 0 0 0 1.341-2.338zm-9.945.02c.2.392.41.783.64 1.175.23.39.465.772.705 1.143a22.005 22.005 0 0 1-2.006-.386c.18-.63.406-1.282.66-1.933zM17.92 16.32c.112.493.2.968.254 1.423.23 1.868-.054 3.32-.714 3.708-.147.09-.338.128-.563.128-1.012 0-2.514-.807-4.11-2.28.686-.72 1.37-1.536 2.02-2.44 1.107-.118 2.154-.3 3.113-.54zm-11.83.01c.96.234 2.006.415 3.107.532.66.905 1.345 1.727 2.035 2.446-1.595 1.483-3.092 2.295-4.11 2.295a1.185 1.185 0 0 1-.553-.132c-.666-.38-.955-1.834-.73-3.703.054-.46.142-.944.25-1.438zm4.56.64c.44.02.89.034 1.345.034.46 0 .915-.01 1.36-.034-.44.572-.895 1.095-1.345 1.565-.455-.47-.91-.993-1.36-1.565z"/></svg>
                </div>
                <div class="tech-icon" title="PHP">
                    <svg viewBox="0 0 24 24" fill="currentColor"><path d="M7.01 10.207h-.944l-.515 2.648h.838c.556 0 .97-.105 1.242-.314.272-.21.455-.559.55-1.049.092-.47.05-.802-.124-.995-.175-.193-.523-.29-1.047-.29zM12 5.688C5.373 5.688 0 8.514 0 12s5.373 6.313 12 6.313S24 15.486 24 12c0-3.486-5.373-6.312-12-6.312zm-3.26 7.451c-.261.25-.575.438-.917.551-.336.108-.765.164-1.285.164H5.357l-.327 1.681H3.652l1.23-6.326h2.65c.797 0 1.378.209 1.744.628.366.418.476 1.002.33 1.752a2.836 2.836 0 0 1-.305.847c-.143.255-.33.49-.561.703zm4.024.715l.543-2.799c.063-.318.039-.536-.068-.651-.107-.116-.336-.174-.687-.174H11.46l-.704 3.625H9.388l1.23-6.327h1.367l-.327 1.682h1.218c.767 0 1.295.134 1.586.401s.378.7.263 1.299l-.572 2.944h-1.389zm7.597-2.265a2.782 2.782 0 0 1-.305.847c-.143.255-.33.49-.561.703a2.44 2.44 0 0 1-.917.551c-.336.108-.765.164-1.286.164h-1.18l-.327 1.682h-1.378l1.23-6.326h2.649c.797 0 1.378.209 1.744.628.366.417.477 1.001.331 1.751zM17.766 10.207h-.943l-.516 2.648h.838c.557 0 .971-.105 1.242-.314.272-.21.455-.559.551-1.049.092-.47.049-.802-.125-.995s-.524-.29-1.047-.29z"/></svg>
                </div>
                <div class="tech-icon" title="JavaScript">
                    <svg viewBox="0 0 24 24" fill="currentColor"><path d="M0 0h24v24H0V0zm22.034 18.276c-.175-1.095-.888-2.015-3.003-2.873-.736-.345-1.554-.585-1.797-1.14-.091-.33-.105-.51-.046-.705.15-.646.915-.84 1.515-.66.39.12.75.42.976.9 1.034-.676 1.034-.676 1.755-1.125-.27-.42-.404-.601-.586-.78-.63-.705-1.469-1.065-2.834-1.034l-.705.089c-.676.165-1.32.525-1.71 1.005-1.14 1.291-.811 3.541.569 4.471 1.365 1.02 3.361 1.244 3.616 2.205.24 1.17-.87 1.545-1.966 1.41-.811-.18-1.26-.586-1.755-1.336l-1.83 1.051c.21.48.45.689.81 1.109 1.74 1.756 6.09 1.666 6.871-1.004.029-.09.24-.705.074-1.65l.046.067zm-8.983-7.245h-2.248c0 1.938-.009 3.864-.009 5.805 0 1.232.063 2.363-.138 2.711-.33.689-1.18.601-1.566.48-.396-.196-.597-.466-.83-.855-.063-.105-.11-.196-.127-.196l-1.825 1.125c.305.63.75 1.172 1.324 1.517.855.51 2.004.675 3.207.405.783-.226 1.458-.691 1.811-1.411.51-.93.402-2.07.397-3.346.012-2.054 0-4.109 0-6.179l.004-.056z"/></svg>
                </div>
                <div class="tech-icon" title="MySQL">
                    <svg viewBox="0 0 24 24" fill="currentColor"><path d="M16.405 5.501c-.115 0-.193.014-.274.033v.013h.014c.054.104.146.18.214.273.054.107.1.214.154.32l.014-.015c.094-.066.14-.172.14-.333-.04-.047-.046-.094-.08-.14-.04-.067-.126-.1-.18-.153zM5.77 18.695h-.927a50.854 50.854 0 00-.27-4.41h-.008l-1.41 4.41H2.45l-1.4-4.41h-.01a72.892 72.892 0 00-.195 4.41H0c.055-1.966.192-3.81.41-5.53h1.15l1.335 4.064h.008l1.347-4.063h1.095c.242 2.015.384 3.86.428 5.53zm4.017-4.08c-.378 2.045-.876 3.533-1.492 4.46-.482.716-1.01 1.073-1.583 1.073-.153 0-.34-.046-.566-.138v-.494c.11.017.24.026.386.026.268 0 .483-.075.647-.222.197-.18.295-.382.295-.605 0-.155-.077-.47-.23-.944L6.23 14.615h.91l.727 2.36c.164.536.233.91.205 1.123.4-1.064.678-2.227.835-3.483zm12.325 4.08h-2.63v-5.53h.885v4.85h1.745zm-3.32.135l-1.016-.5c.09-.076.177-.158.255-.25.433-.506.648-1.258.648-2.253 0-1.83-.718-2.746-2.155-2.746-.704 0-1.254.232-1.65.697-.43.508-.646 1.256-.646 2.245 0 .972.19 1.686.574 2.14.35.41.877.615 1.583.615.264 0 .506-.033.725-.098l1.325.772.36-.622zM15.5 17.588c-.225-.36-.337-.94-.337-1.736 0-1.393.424-2.09 1.27-2.09.443 0 .77.167.977.5.224.362.336.936.336 1.723 0 1.404-.424 2.108-1.27 2.108-.445 0-.77-.167-.978-.5zm-1.658-.425c0 .47-.172.856-.516 1.156-.344.3-.803.45-1.384.45-.543 0-1.064-.172-1.573-.515l.237-.476c.438.22.833.328 1.19.328.332 0 .593-.073.783-.22a.754.754 0 00.3-.615c0-.33-.23-.61-.69-.835a5.128 5.128 0 01-.207-.096c-.622-.31-.954-.69-.99-1.135l-.01-.092v-.078c0-.448.176-.826.53-1.135.353-.31.794-.465 1.32-.465.492 0 .943.13 1.353.39l-.2.476a2.726 2.726 0 00-1.09-.26c-.309 0-.556.08-.744.243a.795.795 0 00-.283.628c0 .36.267.66.8.9.5.22.852.428 1.053.62.2.19.3.46.3.807zm7.97 0c0 .47-.173.856-.517 1.156-.343.3-.803.45-1.383.45-.543 0-1.064-.172-1.573-.515l.237-.476c.438.22.833.328 1.19.328.332 0 .593-.073.782-.22a.754.754 0 00.3-.615c0-.33-.23-.61-.69-.835-.063-.026-.137-.06-.207-.096-.622-.31-.954-.69-.99-1.135l-.01-.092v-.078c0-.448.177-.826.53-1.135.354-.31.794-.465 1.32-.465.493 0 .944.13 1.354.39l-.2.476a2.726 2.726 0 00-1.09-.26c-.31 0-.557.08-.745.243a.795.795 0 00-.282.628c0 .36.266.66.8.9.5.22.85.428 1.052.62.2.19.3.46.3.807z"/></svg>
                </div>
                <div class="tech-icon" title="Tailwind CSS">
                    <svg viewBox="0 0 24 24" fill="currentColor"><path d="M12.001,4.8c-3.2,0-5.2,1.6-6,4.8c1.2-1.6,2.6-2.2,4.2-1.8c0.913,0.228,1.565,0.89,2.288,1.624 C13.666,10.618,15.027,12,18.001,12c3.2,0,5.2-1.6,6-4.8c-1.2,1.6-2.6,2.2-4.2,1.8c-0.913-0.228-1.565-0.89-2.288-1.624 C16.337,6.182,14.976,4.8,12.001,4.8z M6.001,12c-3.2,0-5.2,1.6-6,4.8c1.2-1.6,2.6-2.2,4.2-1.8c0.913,0.228,1.565,0.89,2.288,1.624 c1.177,1.194,2.538,2.576,5.512,2.576c3.2,0,5.2-1.6,6-4.8c-1.2,1.6-2.6,2.2-4.2,1.8c-0.913-0.228-1.565-0.89-2.288-1.624 C10.337,13.382,8.976,12,6.001,12z"/></svg>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- ==================== VISITOR COUNTER ==================== -->
@include('components.visitor-counter')

<!-- ==================== SERVICES ==================== -->
<section id="services">
    <div class="max-w-7xl mx-auto px-6">
        <div class="section-header">
            <div class="section-code">
                <div class="section-line">
                    <span class="line-num">10</span>
                    <span class="line-content"><span class="c-comment">// Services</span></span>
                </div>
                <div class="section-line">
                    <span class="line-num">11</span>
                    <span class="line-content">
                        <span class="c-tag">&lt;h2&gt;</span><span class="c-text">Ce que nous</span> <span class="c-accent">proposons</span><span class="c-tag">&lt;/h2&gt;</span>
                    </span>
                </div>
            </div>
        </div>

        <div class="cards-grid">
            <div class="card">
                <div class="card-icon">
                    <svg fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9.75 17L9 20l-1 1h8l-1-1-.75-3M3 13h18M5 17h14a2 2 0 002-2V5a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"/>
                    </svg>
                </div>
                <h3>Site Vitrine</h3>
                <p>Design moderne optimisé pour convertir vos visiteurs en clients. À partir de 400€.</p>
            </div>

            <div class="card">
                <div class="card-icon">
                    <svg fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 3h2l.4 2M7 13h10l4-8H5.4M7 13L5.4 5M7 13l-2.293 2.293c-.63.63-.184 1.707.707 1.707H17m0 0a2 2 0 100 4 2 2 0 000-4zm-8 2a2 2 0 11-4 0 2 2 0 014 0z"/>
                    </svg>
                </div>
                <h3>Boutique en ligne</h3>
                <p>Paiement sécurisé et gestion complète de vos produits. À partir de 2 000€.</p>
            </div>

            <div class="card">
                <div class="card-icon">
                    <svg fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 20l4-16m4 4l4 4-4 4M6 16l-4-4 4-4"/>
                    </svg>
                </div>
                <h3>Application Web</h3>
                <p>Solutions sur mesure pour votre activité. Devis personnalisé selon vos besoins.</p>
            </div>

            <div class="card">
                <div class="card-icon">
                    <svg fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z"/>
                    </svg>
                </div>
                <h3>Maintenance</h3>
                <p>Sécurité, backups et mises à jour régulières. 19€ ou 49€ /mois selon formule.</p>
            </div>
        </div>
    </div>
</section>


<!-- ==================== PROJETS ==================== -->
<section id="projets">
    <div class="max-w-7xl mx-auto px-6">
        <div class="section-header">
            <div class="section-code">
                <div class="section-line">
                    <span class="line-num">12</span>
                    <span class="line-content"><span class="c-comment">// Réalisations</span></span>
                </div>
                <div class="section-line">
                    <span class="line-num">13</span>
                    <span class="line-content">
                        <span class="c-tag">&lt;h2&gt;</span><span class="c-text">Projets</span> <span class="c-accent">récents</span><span class="c-tag">&lt;/h2&gt;</span>
                    </span>
                </div>
            </div>
        </div>

        <div class="projects-grid">
            @foreach($projects as $project)
            @php
                $isDemo = isset($project['is_demo']) && $project['is_demo'];
                $href = $isDemo ? $project['demo_url'] : route('projet.detail', $project['id']);
            @endphp
            <a href="{{ $href }}" class="project-card">
                <div class="project-media">
                    @if($isDemo)
                    {{-- Demo: Image --}}
                    <img src="{{ asset($project['poster']) }}" alt="{{ $project['title'] }}" loading="lazy">
                    <div class="project-overlay">
                        <div class="demo-view-btn">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"/></svg>
                            Voir le site
                        </div>
                    </div>
                    <span class="project-badge demo-badge">Template</span>
                    @else
                    {{-- Regular: Video --}}
                    <video poster="{{ asset($project['poster']) }}" muted playsinline loop preload="metadata">
                        <source src="{{ asset($project['video'] ?? '') }}" type="video/mp4">
                    </video>
                    <div class="project-overlay">
                        <div class="project-play">
                            <svg class="w-5 h-5 text-white ml-0.5" fill="currentColor" viewBox="0 0 24 24"><path d="M8 5v14l11-7z"/></svg>
                        </div>
                    </div>
                    @php
                        $badgeClass = match(true) {
                            str_contains($project['status'], 'Livré') => 'bg-green-500/20 text-green-400',
                            str_contains($project['status'], 'Fonctionnel') && !str_contains($project['status'], 'Non') => 'bg-blue-500/20 text-blue-400',
                            str_contains($project['status'], 'Arrêté') => 'bg-yellow-500/20 text-yellow-400',
                            default => 'bg-purple-500/20 text-purple-400'
                        };
                    @endphp
                    <span class="project-badge {{ $badgeClass }}">{{ Str::limit($project['status'], 15) }}</span>
                    @endif
                </div>
                <div class="project-body">
                    <h3>{{ $project['title'] }}</h3>
                    <p>{{ Str::limit($project['description'], 90) }}</p>
                    <div class="project-tags">
                        @foreach(array_slice($project['tech_stack'], 0, 3) as $tech)
                        <span class="project-tag">{{ $tech }}</span>
                        @endforeach
                    </div>
                </div>
            </a>
            @endforeach
        </div>

        <!-- Load More Button -->
        <div class="load-more-container" style="margin-top: 60px; margin-bottom: 40px;">
            <button id="load-more-projects" class="btn-load-more">
                <span class="btn-text">Voir plus</span>
                <svg class="btn-icon" fill="none" stroke="currentColor" viewBox="0 0 24 24" style="width: 20px; height: 20px;">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"/>
                </svg>
            </button>
        </div>
    </div>
</section>


<!-- ==================== RESSOURCES ==================== -->
<section id="ressources" style="background: linear-gradient(180deg, rgba(255,77,0,0.02) 0%, transparent 100%);">
    <div class="w-full">
        <div class="max-w-7xl mx-auto px-6 mb-12">
            <div class="section-header">
                <div class="section-code">
                    <div class="section-line">
                        <span class="line-num">17</span>
                        <span class="line-content"><span class="c-comment">// Ressources</span></span>
                    </div>
                    <div class="section-line">
                        <span class="line-num">18</span>
                        <span class="line-content">
                            <span class="c-tag">&lt;h2&gt;</span><span class="c-text">Téléchargez notre</span> <span class="c-accent">brochure</span><span class="c-tag">&lt;/h2&gt;</span>
                        </span>
                    </div>
                </div>
            </div>
        </div>

        <!-- Flyer Card Full Width -->
        <div class="w-full px-6">
            <div class="flyer-card-wrapper">
                <div class="flyer-content-grid">
                    <!-- Icon -->
                    <div class="flyer-icon-wrapper">
                        <svg fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 21h10a2 2 0 002-2V9.414a1 1 0 00-.293-.707l-5.414-5.414A1 1 0 0012.586 3H7a2 2 0 00-2 2v14a2 2 0 002 2z"/>
                        </svg>
                    </div>

                    <!-- Text Content -->
                    <div class="flyer-text-content">
                        <span class="flyer-badge">📄 Document Professionnel</span>
                        <h3 class="flyer-title">Découvrez notre brochure</h3>
                        <p class="flyer-description">
                            Présentation complète de nos services, tarifs et expertises. Format A5 haute qualité, prêt à imprimer ou à partager.
                        </p>
                        <div class="flyer-features-list">
                            <div class="flyer-feature-item">
                                <svg fill="currentColor" viewBox="0 0 20 20">
                                    <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd"/>
                                </svg>
                                <span>Services & tarifs</span>
                            </div>
                            <div class="flyer-feature-item">
                                <svg fill="currentColor" viewBox="0 0 20 20">
                                    <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd"/>
                                </svg>
                                <span>Design moderne</span>
                            </div>
                            <div class="flyer-feature-item">
                                <svg fill="currentColor" viewBox="0 0 20 20">
                                    <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd"/>
                                </svg>
                                <span>Format A5 imprimable</span>
                            </div>
                        </div>
                    </div>

                    <!-- CTA Button -->
                    <a href="{{ route('flyer') }}" class="flyer-cta-button">
                        <span>Voir le flyer</span>
                        <svg fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/>
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"/>
                        </svg>
                    </a>
                </div>
            </div>
        </div>
    </div>
</section>


<!-- ==================== TESTIMONIALS ==================== -->
<section id="testimonials">
    <div class="max-w-7xl mx-auto px-6">
        <div class="section-header">
            <div class="section-code">
                <div class="section-line">
                    <span class="line-num">18</span>
                    <span class="line-content"><span class="c-comment">// Témoignages</span></span>
                </div>
                <div class="section-line">
                    <span class="line-num">19</span>
                    <span class="line-content">
                        <span class="c-tag">&lt;h2&gt;</span><span class="c-text">Ce que disent nos</span> <span class="c-accent">clients</span><span class="c-tag">&lt;/h2&gt;</span>
                    </span>
                </div>
            </div>
        </div>

        @include('components.testimonials')
    </div>
</section>


<!-- ==================== PARCOURS ==================== -->
<section id="parcours">
    <div class="max-w-7xl mx-auto px-6">
        <div class="section-header">
            <div class="section-code">
                <div class="section-line">
                    <span class="line-num">14</span>
                    <span class="line-content"><span class="c-comment">// Parcours</span></span>
                </div>
                <div class="section-line">
                    <span class="line-num">15</span>
                    <span class="line-content">
                        <span class="c-tag">&lt;h2&gt;</span><span class="c-text">Notre</span> <span class="c-accent">histoire</span><span class="c-tag">&lt;/h2&gt;</span>
                    </span>
                </div>
            </div>
        </div>

        <div class="parcours-grid">
            <div class="timeline">
                <div class="timeline-item">
                    <div class="timeline-dot"></div>
                    <div class="timeline-date">2019 - 2021</div>
                    <div class="timeline-title">Formation Technique</div>
                    <p class="timeline-text">Acquisition des fondamentaux : programmation orientée objet, bases de données, architecture MVC.</p>
                </div>

                <div class="timeline-item">
                    <div class="timeline-dot"></div>
                    <div class="timeline-date">2021 - 2023</div>
                    <div class="timeline-title">Expérience Terrain</div>
                    <p class="timeline-text">Apprentissage de la gestion d'entreprise, relation client et compréhension des besoins business.</p>
                </div>

                <div class="timeline-item">
                    <div class="timeline-dot"></div>
                    <div class="timeline-date">2023 - Aujourd'hui</div>
                    <div class="timeline-title">Création de Simova Dev</div>
                    <p class="timeline-text">Lancement de l'agence. Expertise Laravel & React. 15+ projets livrés avec satisfaction client.</p>
                </div>
            </div>

            <div class="stats-grid">
                <div class="stat-card">
                    <div class="stat-num" data-target="15" data-suffix="+">0+</div>
                    <div class="stat-label">projets livrés</div>
                </div>
                <div class="stat-card">
                    <div class="stat-num" data-target="100" data-suffix="%">0%</div>
                    <div class="stat-label">dans les délais</div>
                </div>
                <div class="stat-card">
                    <div class="stat-num" data-target="24" data-suffix="h">0h</div>
                    <div class="stat-label">réponse garantie</div>
                </div>
                <div class="stat-card">
                    <div class="stat-num c-accent" data-target="5500" data-suffix="€" data-format="k">0€</div>
                    <div class="stat-label">plus gros projet</div>
                </div>
            </div>
        </div>
    </div>
</section>


<!-- ==================== CONTACT ==================== -->
<section id="contact">
    <div class="max-w-7xl mx-auto px-6">
        <div class="section-header">
            <div class="section-code">
                <div class="section-line">
                    <span class="line-num">16</span>
                    <span class="line-content"><span class="c-comment">// Contact</span></span>
                </div>
                <div class="section-line">
                    <span class="line-num">17</span>
                    <span class="line-content">
                        <span class="c-tag">&lt;h2&gt;</span><span class="c-text">Un projet en</span> <span class="c-accent">tête ?</span><span class="c-tag">&lt;/h2&gt;</span>
                    </span>
                </div>
            </div>
        </div>

        <div class="contact-grid">
            <a href="mailto:simova.dev@gmail.com" class="contact-card">
                <div class="contact-icon">
                    <svg fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"/>
                    </svg>
                </div>
                <div>
                    <div class="contact-label">Email</div>
                    <div class="contact-value">simova.dev@gmail.com</div>
                </div>
            </a>

            <a href="https://linkedin.com/in/soufiane-simmou" target="_blank" class="contact-card">
                <div class="contact-icon">
                    <svg fill="currentColor" viewBox="0 0 24 24">
                        <path d="M19 0h-14c-2.761 0-5 2.239-5 5v14c0 2.761 2.239 5 5 5h14c2.762 0 5-2.239 5-5v-14c0-2.761-2.238-5-5-5zm-11 19h-3v-11h3v11zm-1.5-12.268c-.966 0-1.75-.79-1.75-1.764s.784-1.764 1.75-1.764 1.75.79 1.75 1.764-.783 1.764-1.75 1.764zm13.5 12.268h-3v-5.604c0-3.368-4-3.113-4 0v5.604h-3v-11h3v1.765c1.396-2.586 7-2.777 7 2.476v6.759z"/>
                    </svg>
                </div>
                <div>
                    <div class="contact-label">LinkedIn</div>
                    <div class="contact-value">Connectons-nous</div>
                </div>
            </a>

            <a href="https://tiktok.com/@simova.dev" target="_blank" class="contact-card">
                <div class="contact-icon">
                    <svg fill="currentColor" viewBox="0 0 24 24">
                        <path d="M19.59 6.69a4.83 4.83 0 01-3.77-4.25V2h-3.45v13.67a2.89 2.89 0 01-5.2 1.74 2.89 2.89 0 012.31-4.64 2.93 2.93 0 01.88.13V9.4a6.84 6.84 0 00-1-.05A6.33 6.33 0 005 20.1a6.34 6.34 0 0010.86-4.43v-7a8.16 8.16 0 004.77 1.52v-3.4a4.85 4.85 0 01-1-.1z"/>
                    </svg>
                </div>
                <div>
                    <div class="contact-label">TikTok</div>
                    <div class="contact-value">@simova.dev</div>
                </div>
            </a>

            <a href="https://instagram.com/simova.dev" target="_blank" class="contact-card">
                <div class="contact-icon">
                    <svg fill="currentColor" viewBox="0 0 24 24">
                        <path d="M12 2.163c3.204 0 3.584.012 4.85.07 3.252.148 4.771 1.691 4.919 4.919.058 1.265.069 1.645.069 4.849 0 3.205-.012 3.584-.069 4.849-.149 3.225-1.664 4.771-4.919 4.919-1.266.058-1.644.07-4.85.07-3.204 0-3.584-.012-4.849-.07-3.26-.149-4.771-1.699-4.919-4.92-.058-1.265-.07-1.644-.07-4.849 0-3.204.013-3.583.07-4.849.149-3.227 1.664-4.771 4.919-4.919 1.266-.057 1.645-.069 4.849-.069zm0-2.163c-3.259 0-3.667.014-4.947.072-4.358.2-6.78 2.618-6.98 6.98-.059 1.281-.073 1.689-.073 4.948 0 3.259.014 3.668.072 4.948.2 4.358 2.618 6.78 6.98 6.98 1.281.058 1.689.072 4.948.072 3.259 0 3.668-.014 4.948-.072 4.354-.2 6.782-2.618 6.979-6.98.059-1.28.073-1.689.073-4.948 0-3.259-.014-3.667-.072-4.947-.196-4.354-2.617-6.78-6.979-6.98-1.281-.059-1.69-.073-4.949-.073zm0 5.838c-3.403 0-6.162 2.759-6.162 6.162s2.759 6.163 6.162 6.163 6.162-2.759 6.162-6.163c0-3.403-2.759-6.162-6.162-6.162zm0 10.162c-2.209 0-4-1.79-4-4 0-2.209 1.791-4 4-4s4 1.791 4 4c0 2.21-1.791 4-4 4zm6.406-11.845c-.796 0-1.441.645-1.441 1.44s.645 1.44 1.441 1.44c.795 0 1.439-.645 1.439-1.44s-.644-1.44-1.439-1.44z"/>
                    </svg>
                </div>
                <div>
                    <div class="contact-label">Instagram</div>
                    <div class="contact-value">@simova.dev</div>
                </div>
            </a>
        </div>
    </div>
</section>

@push('scripts')
<script>
// ==================== CINEMATIC INTRO ANIMATION ====================
// Animations impressionnantes mais cohérentes - thème coding

document.addEventListener('DOMContentLoaded', () => {
    const nav = document.getElementById('main-nav');
    const introOverlay = document.getElementById('intro-overlay');

    // Detect mobile/touch devices
    const isMobile = window.innerWidth <= 768 || 'ontouchstart' in window || navigator.maxTouchPoints > 0;

    // Check for reduced motion - skip all animations
    if (window.matchMedia('(prefers-reduced-motion: reduce)').matches) {
        skipIntroAnimation();
        showAllElements();
        return;
    }

    // On mobile OR if intro was already shown - play short animation (no "Bienvenue")
    if (isMobile || sessionStorage.getItem('introShown')) {
        // Hide nav for short animation
        if (nav) nav.classList.add('nav-hidden');

        // Hide the message (only logo for return visits or mobile)
        const introMessage = document.getElementById('intro-message');
        if (introMessage) introMessage.style.display = 'none';

        // Mark as shown for future visits
        sessionStorage.setItem('introShown', 'true');

        // Wait for GSAP and play short animation (10 sec max)
        waitForGSAP(() => {
            initShortIntroAnimation();
        }, 200);
        return;
    }

    // ===== FIRST VISIT ON DESKTOP: PLAY FULL INTRO ANIMATION =====
    sessionStorage.setItem('introShown', 'true');

    // Hide nav for intro animation
    if (nav) nav.classList.add('nav-hidden');

    // Wait for GSAP to be available (10 sec max)
    waitForGSAP(() => {
        initIntroAnimation();
    }, 200);
});

// Wait for GSAP to be loaded (10 seconds max)
function waitForGSAP(callback, maxAttempts = 200) {
    let attempts = 0;
    const check = () => {
        attempts++;
        if (window.gsap) {
            console.log('[Intro] GSAP loaded after', attempts, 'attempts');
            callback();
        } else if (attempts < maxAttempts) {
            setTimeout(check, 50);
        } else {
            console.warn('[Intro] GSAP not loaded after', maxAttempts, 'attempts, skipping animation');
            skipIntroAnimation();
        }
    };
    check();
}

// ==================== MAIN INTRO ANIMATION ====================
let introTimeline = null;

function initIntroAnimation() {
    const gsap = window.gsap;
    if (!gsap) {
        skipIntroAnimation();
        return;
    }

    const introOverlay = document.getElementById('intro-overlay');
    const introLogo = document.getElementById('intro-logo');
    const introMessage = document.getElementById('intro-message');

    if (!introOverlay) {
        initHeroAnimation();
        return;
    }

    // ==================== MASTER TIMELINE ====================
    introTimeline = gsap.timeline({
        onComplete: () => {
            // Fade out overlay and start hero animation
            gsap.to(introOverlay, {
                opacity: 0,
                duration: 0.8,
                ease: 'power2.inOut',
                onComplete: () => {
                    introOverlay.style.display = 'none';
                    initHeroAnimation();
                }
            });
        }
    });

    // ==================== PHASE 0: BACKGROUND SETUP ====================

    // Background glows fade in with movement
    introTimeline.to('.intro-bg-glow-1', {
        opacity: 0.8,
        scale: 1.2,
        x: 50,
        duration: 1.5,
        ease: 'power2.out'
    }, 0);

    introTimeline.to('.intro-bg-glow-2', {
        opacity: 0.6,
        scale: 1.1,
        x: -30,
        duration: 1.5,
        ease: 'power2.out'
    }, 0.3);

    // Particles float in with stagger
    introTimeline.to('.intro-particle', {
        opacity: 0.2,
        y: -30,
        duration: 1.2,
        stagger: { each: 0.1, from: 'random' },
        ease: 'power2.out'
    }, 0.2);

    // Loading bar starts
    introTimeline.to('.intro-loader-bar', {
        width: '100%',
        duration: 6.8,
        ease: 'power1.inOut'
    }, 0);

    // ==================== PHASE 1: LOGO "soufiane.dev_" (0.5s - 3s) ====================

    // Show logo container
    introTimeline.to('#intro-logo', {
        opacity: 1,
        duration: 0.3
    }, 0.5);

    // "soufiane" letters appear one by one with bounce
    introTimeline.to('.logo-text .logo-char', {
        opacity: 1,
        y: 0,
        duration: 0.4,
        stagger: 0.08,
        ease: 'back.out(2)'
    }, 0.6);

    // "." appears with scale and glow
    introTimeline.to('.logo-dot', {
        opacity: 1,
        scale: 1,
        duration: 0.3,
        ease: 'elastic.out(1, 0.5)'
    }, 1.5);

    // "dev" letters appear
    introTimeline.to('.logo-dev .logo-char', {
        opacity: 1,
        y: 0,
        duration: 0.3,
        stagger: 0.1,
        ease: 'back.out(2)'
    }, 1.7);

    // Cursor appears and blinks
    introTimeline.to('.logo-cursor', {
        opacity: 1,
        duration: 0.1,
        onComplete: () => {
            document.querySelector('.logo-cursor')?.classList.add('blink');
        }
    }, 2.2);

    // Logo glow pulse
    introTimeline.to('.logo-dot', {
        textShadow: '0 0 60px rgba(255,85,0,1), 0 0 100px rgba(255,85,0,0.6)',
        duration: 0.4,
        yoyo: true,
        repeat: 1
    }, 2.4);

    // ==================== PHASE 2: "vous présente" + "Bienvenue" (3s - 5.5s) ====================

    // Logo moves up and shrinks
    introTimeline.to('#intro-logo', {
        scale: 0.5,
        y: -200,
        opacity: 0.5,
        duration: 0.8,
        ease: 'power3.inOut'
    }, 3);

    // Show message container
    introTimeline.to('#intro-message', {
        opacity: 1,
        duration: 0.1
    }, 3.3);

    // "vous présente" slides in
    introTimeline.to('.message-presents', {
        opacity: 1,
        y: 0,
        duration: 0.6,
        ease: 'power2.out'
    }, 3.4);

    // "BIENVENUE" - apparaît sombre puis flickering
    introTimeline.to('.message-welcome', {
        opacity: 1,
        scale: 1,
        duration: 0.6,
        ease: 'power3.out',
        onComplete: () => {
            // Déclenche le flickering (lumière qui galère à s'allumer)
            const welcome = document.querySelector('.message-welcome');
            if (welcome) {
                welcome.classList.add('flicker');
                // Après le flickering, active le glow permanent
                setTimeout(() => {
                    welcome.classList.remove('flicker');
                    welcome.classList.add('glow');
                }, 800); // Durée du neon-flicker
            }
        }
    }, 3.8);

    // Background intensifies
    introTimeline.to('.intro-bg-glow', {
        opacity: 1,
        scale: 1.5,
        duration: 0.8,
        ease: 'power2.out'
    }, 3.8);

    // Particles move outward
    introTimeline.to('.intro-particle', {
        scale: 1.5,
        opacity: 0.4,
        duration: 0.8,
        ease: 'power2.out'
    }, 3.8);

    // ==================== PHASE 3: FADE OUT (6s - 7s) ====================

    // Everything fades (après que le glow soit bien visible)
    introTimeline.to(['#intro-logo', '#intro-message', '.intro-particle'], {
        opacity: 0,
        scale: 0.95,
        duration: 0.8,
        ease: 'power2.in'
    }, 6);

    introTimeline.to('.intro-bg-glow', {
        opacity: 0,
        scale: 0.8,
        duration: 0.8,
        ease: 'power2.in'
    }, 6);
}

// ==================== SHORT INTRO ANIMATION (3s) - Return visits ====================
function initShortIntroAnimation() {
    const gsap = window.gsap;
    if (!gsap) {
        skipIntroAnimation();
        return;
    }

    const introOverlay = document.getElementById('intro-overlay');
    if (!introOverlay) {
        initHeroAnimation();
        return;
    }

    // Hide loader bar for short animation
    const loader = document.querySelector('.intro-loader');
    if (loader) loader.style.display = 'none';

    const shortTL = gsap.timeline({
        onComplete: () => {
            gsap.to(introOverlay, {
                opacity: 0,
                duration: 0.4,
                ease: 'power2.inOut',
                onComplete: () => {
                    introOverlay.style.display = 'none';
                    initHeroAnimation();
                }
            });
        }
    });

    // Background glow appears quickly
    shortTL.to('.intro-bg-glow-1', {
        opacity: 0.6,
        scale: 1.1,
        duration: 0.5,
        ease: 'power2.out'
    }, 0);

    // Particles fade in
    shortTL.to('.intro-particle', {
        opacity: 0.15,
        duration: 0.5,
        stagger: { each: 0.05, from: 'random' },
        ease: 'power2.out'
    }, 0);

    // Logo appears immediately
    shortTL.to('#intro-logo', {
        opacity: 1,
        duration: 0.3
    }, 0.2);

    // Letters animate in faster
    shortTL.to('.logo-text .logo-char', {
        opacity: 1,
        y: 0,
        duration: 0.25,
        stagger: 0.04,
        ease: 'back.out(2)'
    }, 0.3);

    // Dot appears
    shortTL.to('.logo-dot', {
        opacity: 1,
        scale: 1,
        duration: 0.2,
        ease: 'elastic.out(1, 0.5)'
    }, 0.8);

    // "dev" letters
    shortTL.to('.logo-dev .logo-char', {
        opacity: 1,
        y: 0,
        duration: 0.2,
        stagger: 0.05,
        ease: 'back.out(2)'
    }, 0.9);

    // Cursor blinks
    shortTL.to('.logo-cursor', {
        opacity: 1,
        duration: 0.1,
        onComplete: () => {
            document.querySelector('.logo-cursor')?.classList.add('blink');
        }
    }, 1.2);

    // Quick glow pulse
    shortTL.to('.logo-dot', {
        textShadow: '0 0 40px rgba(255,85,0,0.8)',
        duration: 0.3,
        yoyo: true,
        repeat: 1
    }, 1.4);

    // Fade out logo and particles
    shortTL.to(['#intro-logo', '.intro-particle', '.intro-bg-glow'], {
        opacity: 0,
        scale: 0.95,
        duration: 0.5,
        ease: 'power2.in'
    }, 2.2);
}

// Skip intro for reduced motion or errors
function skipIntroAnimation() {
    const introOverlay = document.getElementById('intro-overlay');
    const nav = document.getElementById('main-nav');
    const hero = document.querySelector('.hero');

    console.log('[Intro] Skipping intro animation');

    // FORCER la suppression de l'overlay avec style inline (plus fiable que CSS)
    if (introOverlay) {
        introOverlay.style.display = 'none';
    }

    // Ajouter no-intro class - le CSS s'occupe de rendre tout visible
    document.body.classList.add('no-intro');

    // Déclencher les animations du hero
    if (hero) {
        hero.classList.add('animate');
    }

    // S'assurer que la nav est visible
    if (nav) nav.classList.remove('nav-hidden');

    // Essayer d'init les animations cinématiques si GSAP finit par charger
    // Mais avec un nombre d'essais réduit pour ne pas bloquer indéfiniment
    if (window.gsap) {
        initCinematicAnimations();
    } else {
        // Attendre un peu pour GSAP, sinon tant pis
        setTimeout(() => {
            if (window.gsap) initCinematicAnimations();
        }, 2000);
    }
}

// ==================== PHASE 3: HERO ANIMATION + NAV REVEAL ====================
function initHeroAnimation() {
    const gsap = window.gsap;
    const nav = document.getElementById('main-nav');
    const hero = document.querySelector('.hero');

    if (!gsap) {
        showAllElements();
        if (nav) nav.classList.remove('nav-hidden');
        // Déclencher les animations CSS du hero
        if (hero) hero.classList.add('animate');
        return;
    }

    // Déclencher les animations CSS du hero immédiatement
    if (hero) hero.classList.add('animate');

    // Create hero animation timeline
    const heroTL = gsap.timeline({
        onComplete: () => {
            // Reveal nav with bounce effect AFTER hero animation
            if (nav) {
                nav.classList.remove('nav-hidden');
            }

            // Initialize scroll-triggered animations
            initCinematicAnimations();
        }
    });

    // ==================== HERO REVEAL ANIMATION ====================

    // Initial states
    gsap.set('.code-line', { opacity: 0, x: -50, filter: 'blur(4px)' });
    gsap.set('.hero-actions', { opacity: 0, y: 30 });

    // Hero section fades in first
    heroTL.to('.hero', {
        opacity: 1,
        duration: 0.6,
        ease: 'power2.out'
    }, 0);

    // Hero background glows pulse
    heroTL.to('.hero::before, .hero::after', {
        opacity: 0.8,
        scale: 1.1,
        duration: 1,
        ease: 'power2.out'
    }, 0.2);

    // Code lines appear one by one with slide effect
    heroTL.to('.code-line', {
        opacity: 1,
        x: 0,
        filter: 'blur(0px)',
        duration: 0.5,
        stagger: {
            each: 0.1,
            from: 'start'
        },
        ease: 'power3.out',
        onComplete: () => {
            // Subtle floating animation on code lines
            document.querySelectorAll('.code-line').forEach((line, i) => {
                gsap.to(line, {
                    y: '+=4',
                    duration: 3 + i * 0.3,
                    repeat: -1,
                    yoyo: true,
                    ease: 'sine.inOut',
                    delay: i * 0.15
                });
            });
        }
    }, 0.4);

    // Hero buttons appear
    heroTL.to('.hero-actions', {
        opacity: 1,
        y: 0,
        duration: 0.6,
        ease: 'power2.out'
    }, 1.2);
}

// ==================== PARTICLES CONFIGURATION ====================
async function initParticles() {
    if (typeof tsParticles === 'undefined') return;

    await tsParticles.load("tsparticles-home", {
        fullScreen: false,
        background: { color: "transparent" },
        particles: {
            number: { value: 50, density: { enable: true, area: 1000 } },
            color: {
                value: ["#ff5500", "#ff6a1a", "#569cd6", "#4ec9b0", "#dcdcaa", "#c586c0"],
                animation: { enable: true, speed: 2, sync: false }
            },
            shape: {
                type: ["char"],
                character: [
                    { value: ["{", "}", "(", ")", "[", "]", "<", ">", ";", "=>", "//", "/*", "*/"], font: "JetBrains Mono", weight: "700" }
                ]
            },
            opacity: {
                value: { min: 0.05, max: 0.15 },
                animation: { enable: true, speed: 0.3, minimumValue: 0.05, sync: false }
            },
            size: {
                value: { min: 8, max: 24 },
                animation: { enable: true, speed: 1, minimumValue: 8, sync: false }
            },
            move: {
                enable: true,
                speed: { min: 0.2, max: 0.8 },
                direction: "none",
                outModes: { default: "bounce" },
                attract: { enable: true, rotateX: 600, rotateY: 1200 }
            },
            wobble: { enable: true, distance: 15, speed: { min: 1, max: 3 } },
            tilt: {
                enable: true,
                direction: "random",
                value: { min: 0, max: 360 },
                animation: { enable: true, speed: 3, sync: false }
            }
        },
        interactivity: {
            events: {
                onHover: { enable: true, mode: "grab" },
                onClick: { enable: true, mode: "push" }
            },
            modes: {
                grab: { distance: 150, links: { opacity: 0.3, color: "#ff5500" } },
                push: { quantity: 3 }
            }
        }
    });
}

// ==================== SIMPLE INIT (no scroll animations) ====================
async function initCinematicAnimations() {
    // Initialize particles only
    await initParticles();
}

// Fallback for reduced motion
function showAllElements() {
    // Cacher l'overlay
    const introOverlay = document.getElementById('intro-overlay');
    if (introOverlay) introOverlay.style.display = 'none';

    // Add no-intro class for hero elements
    document.body.classList.add('no-intro');

    // Déclencher les animations CSS du hero
    const hero = document.querySelector('.hero');
    if (hero) hero.classList.add('animate');

    // Also add styles for other animated elements
    const style = document.createElement('style');
    style.textContent = `
        .hero, .code-line, .hero-actions,
        .section-code, .card, .project-card,
        .timeline-item, .stat-card, .contact-card, .cv-card {
            opacity: 1 !important;
            transform: none !important;
            filter: none !important;
        }
    `;
    document.head.appendChild(style);

    // Ensure nav is visible
    const nav = document.getElementById('main-nav');
    if (nav) nav.classList.remove('nav-hidden');

    // Set stat numbers to final values immediately
    animateStatsImmediately();
}

// ==================== STATS COUNTER ANIMATION ====================
let statsAnimated = false; // Global flag to prevent re-animation

function animateStatsImmediately() {
    document.querySelectorAll('.stat-num').forEach(el => {
        const target = parseInt(el.dataset.target);
        const suffix = el.dataset.suffix || '';
        const format = el.dataset.format;

        if (format === 'k') {
            el.textContent = (target / 1000).toFixed(1) + 'k' + suffix;
        } else {
            el.textContent = target + suffix;
        }
        el.dataset.animationDone = 'true';
    });
    statsAnimated = true;
}

function initStatsCounter() {
    const statNums = document.querySelectorAll('.stat-num');

    if (!statNums.length || statsAnimated) return;

    // Create observer to trigger animation when stats come into view
    const observer = new IntersectionObserver((entries) => {
        entries.forEach(entry => {
            if (entry.isIntersecting) {
                const statNum = entry.target;

                // Only animate once - check both class and data attribute
                if (statNum.classList.contains('animated') || statNum.dataset.animationDone === 'true') {
                    return;
                }

                statNum.classList.add('animated');
                statNum.dataset.animationDone = 'true';

                const target = parseInt(statNum.dataset.target);
                const suffix = statNum.dataset.suffix || '';
                const format = statNum.dataset.format;

                const duration = 2000; // 2 seconds
                const start = performance.now();
                const startValue = 0;

                function updateCounter(currentTime) {
                    const elapsed = currentTime - start;
                    const progress = Math.min(elapsed / duration, 1);

                    // Easing function (easeOutExpo)
                    const easeProgress = progress === 1 ? 1 : 1 - Math.pow(2, -10 * progress);
                    const currentValue = Math.floor(startValue + (target - startValue) * easeProgress);

                    if (format === 'k') {
                        statNum.textContent = (currentValue / 1000).toFixed(1) + 'k' + suffix;
                    } else {
                        statNum.textContent = currentValue + suffix;
                    }

                    if (progress < 1) {
                        requestAnimationFrame(updateCounter);
                    } else {
                        // Ensure final value is exact and lock it
                        if (format === 'k') {
                            statNum.textContent = (target / 1000).toFixed(1) + 'k' + suffix;
                        } else {
                            statNum.textContent = target + suffix;
                        }
                        statsAnimated = true;
                    }
                }

                requestAnimationFrame(updateCounter);
                observer.unobserve(statNum);
            }
        });
    }, {
        threshold: 0.3,
        rootMargin: '50px'
    });

    statNums.forEach(statNum => {
        // Don't observe if already animated
        if (statNum.dataset.animationDone !== 'true') {
            observer.observe(statNum);
        }
    });
}

// Initialize stats counter when DOM is ready
if (document.readyState === 'loading') {
    document.addEventListener('DOMContentLoaded', () => {
        setTimeout(initStatsCounter, 500);
    });
} else {
    setTimeout(initStatsCounter, 500);
}
</script>

<!-- Visitor Counter Script -->
<script>
/**
 * Visitor Counter Animation
 * Fetches data from API and animates the counters
 */

class VisitorCounter {
    constructor() {
        this.counters = {
            total: document.getElementById('total-visitors'),
            today: document.getElementById('visitors-today'),
            month: document.getElementById('visitors-month')
        };

        this.loadingIndicators = document.querySelectorAll('.loading-indicator');
        this.errorMessage = document.getElementById('error-message');

        this.init();
    }

    /**
     * Initialize the counter
     */
    async init() {
        // Check if we're on the home page
        if (!this.counters.total) return;

        try {
            // Fetch data from API
            const data = await this.fetchVisitorStats();

            if (data && data.success) {
                // Hide loading indicators
                this.hideLoadingIndicators();

                // Animate counters
                this.animateCounter(this.counters.total, data.data.total_visitors);
                this.animateCounter(this.counters.today, data.data.visitors_today);
                this.animateCounter(this.counters.month, data.data.visitors_month);
            } else {
                this.showError();
            }
        } catch (error) {
            console.error('Error loading visitor stats:', error);
            this.showError();
        }
    }

    /**
     * Fetch visitor stats from API
     */
    async fetchVisitorStats() {
        try {
            const response = await fetch('/api/visitor-stats');
            return await response.json();
        } catch (error) {
            console.error('API fetch error:', error);
            return null;
        }
    }

    /**
     * Animate a counter from 0 to target value
     */
    animateCounter(element, target) {
        if (!element) return;

        const duration = 2000; // 2 seconds
        const start = 0;
        const increment = target / (duration / 16); // 60fps
        let current = start;

        // Format number with thousands separator
        const formatNumber = (num) => {
            return Math.floor(num).toLocaleString('fr-FR');
        };

        const timer = setInterval(() => {
            current += increment;

            if (current >= target) {
                element.textContent = formatNumber(target);
                clearInterval(timer);
            } else {
                element.textContent = formatNumber(current);
            }
        }, 16);

        // Store target for future reference
        element.setAttribute('data-target', target);
    }

    /**
     * Hide loading indicators
     */
    hideLoadingIndicators() {
        // Remove loading class from stat cards
        const cards = document.querySelectorAll('.stat-card');
        cards.forEach(card => {
            card.classList.remove('loading');
            card.classList.add('loaded');
        });
    }

    /**
     * Show error message
     */
    showError() {
        this.hideLoadingIndicators();

        if (this.errorMessage) {
            this.errorMessage.classList.remove('hidden');
        }

        // Set default values
        if (this.counters.total) this.counters.total.textContent = '--';
        if (this.counters.today) this.counters.today.textContent = '--';
        if (this.counters.month) this.counters.month.textContent = '--';
    }
}

// Initialize when DOM is ready
if (document.readyState === 'loading') {
    document.addEventListener('DOMContentLoaded', () => {
        window.visitorCounter = new VisitorCounter();
    });
} else {
    window.visitorCounter = new VisitorCounter();
}
</script>

@endpush

@endsection
