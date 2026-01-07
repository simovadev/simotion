@extends('layouts.app')

@section('title', 'Études de Cas - Projets Détaillés | Soufiane Simmou')
@section('description', 'Découvrez mes projets en détail : défis, solutions techniques et résultats mesurables.')

@push('styles')
<style>
    /* ========================================
       CASE STUDIES STYLES
    ======================================== */
    :root {
        --c-accent: #ff4d00;
        --c-text: #d4d4d4;
        --c-muted: #666;
    }

    /* Hero */
    .case-studies-hero {
        padding: 140px 0 80px;
        background: linear-gradient(180deg, rgba(255,77,0,0.03) 0%, transparent 100%);
    }

    .case-studies-hero h1 {
        font-size: clamp(2.5rem, 5vw, 3.5rem);
        font-weight: 700;
        margin-bottom: 20px;
        line-height: 1.2;
    }

    .case-studies-hero .subtitle {
        font-size: 1.2rem;
        color: var(--c-muted);
        max-width: 600px;
    }

    /* Case Study Card */
    .case-study {
        margin-bottom: 120px;
        padding-bottom: 120px;
        border-bottom: 1px solid #1a1a1a;
    }

    .case-study:last-child {
        border-bottom: none;
        margin-bottom: 0;
        padding-bottom: 0;
    }

    .case-header {
        margin-bottom: 60px;
    }

    .case-meta {
        display: flex;
        flex-wrap: wrap;
        gap: 12px;
        margin-bottom: 24px;
    }

    .case-badge {
        font-size: 0.85rem;
        padding: 6px 14px;
        border-radius: 6px;
        font-weight: 500;
    }

    .badge-client {
        background: rgba(255,77,0,0.1);
        color: var(--c-accent);
    }

    .badge-budget {
        background: rgba(34,197,94,0.1);
        color: #22c55e;
    }

    .badge-duration {
        background: rgba(59,130,246,0.1);
        color: #3b82f6;
    }

    .case-title {
        font-size: clamp(2rem, 4vw, 2.8rem);
        font-weight: 700;
        margin-bottom: 16px;
    }

    .case-description {
        font-size: 1.15rem;
        color: var(--c-muted);
        line-height: 1.7;
    }

    /* Case Hero Media */
    .case-media {
        width: 100%;
        aspect-ratio: 16/9;
        background: #0a0a0a;
        border-radius: 12px;
        overflow: hidden;
        margin-bottom: 60px;
        border: 1px solid #1a1a1a;
    }

    .case-media img,
    .case-media video {
        width: 100%;
        height: 100%;
        object-fit: cover;
    }

    /* Case Sections */
    .case-grid {
        display: grid;
        grid-template-columns: 1fr 1fr;
        gap: 60px;
        margin-bottom: 60px;
    }

    @media (max-width: 900px) {
        .case-grid {
            grid-template-columns: 1fr;
            gap: 40px;
        }
    }

    .case-section {
        background: #111;
        border: 1px solid #1a1a1a;
        border-radius: 12px;
        padding: 36px;
    }

    .case-section h3 {
        font-size: 1.5rem;
        font-weight: 600;
        margin-bottom: 20px;
        display: flex;
        align-items: center;
        gap: 12px;
    }

    .case-section h3::before {
        content: '';
        width: 4px;
        height: 24px;
        background: var(--c-accent);
        border-radius: 2px;
    }

    .case-section p,
    .case-section ul {
        color: var(--c-muted);
        line-height: 1.8;
        font-size: 0.95rem;
    }

    .case-section ul {
        list-style: none;
        padding: 0;
    }

    .case-section li {
        padding-left: 24px;
        position: relative;
        margin-bottom: 12px;
    }

    .case-section li::before {
        content: '▹';
        position: absolute;
        left: 0;
        color: var(--c-accent);
        font-weight: bold;
    }

    /* Results Section */
    .results-grid {
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
        gap: 24px;
        margin-bottom: 60px;
    }

    .result-card {
        background: #111;
        border: 1px solid #1a1a1a;
        border-radius: 12px;
        padding: 28px;
        text-align: center;
        transition: all 0.3s ease;
    }

    .result-card:hover {
        transform: translateY(-4px);
        border-color: #2a2a2a;
    }

    .result-value {
        font-size: 2.5rem;
        font-weight: 700;
        color: var(--c-accent);
        margin-bottom: 8px;
        line-height: 1;
    }

    .result-label {
        color: var(--c-muted);
        font-size: 0.9rem;
    }

    /* Tech Stack */
    .tech-stack {
        margin-bottom: 60px;
    }

    .tech-stack h3 {
        font-size: 1.3rem;
        font-weight: 600;
        margin-bottom: 20px;
    }

    .tech-grid {
        display: flex;
        flex-wrap: wrap;
        gap: 12px;
    }

    .tech-badge {
        background: rgba(255,255,255,0.05);
        border: 1px solid #2a2a2a;
        padding: 10px 18px;
        border-radius: 8px;
        font-size: 0.9rem;
        font-weight: 500;
        transition: all 0.3s ease;
    }

    .tech-badge:hover {
        background: rgba(255,77,0,0.1);
        border-color: var(--c-accent);
        color: var(--c-accent);
    }

    /* Testimonial */
    .case-testimonial {
        background: linear-gradient(135deg, rgba(255,77,0,0.05) 0%, rgba(255,77,0,0.02) 100%);
        border: 1px solid rgba(255,77,0,0.2);
        border-radius: 12px;
        padding: 36px;
        margin-bottom: 60px;
        position: relative;
    }

    .case-testimonial::before {
        content: '"';
        font-size: 80px;
        color: rgba(255,77,0,0.2);
        position: absolute;
        top: 10px;
        left: 20px;
        line-height: 1;
    }

    .testimonial-text {
        font-size: 1.1rem;
        line-height: 1.8;
        margin-bottom: 20px;
        position: relative;
        z-index: 1;
        font-style: italic;
    }

    .testimonial-author {
        display: flex;
        align-items: center;
        gap: 16px;
        position: relative;
        z-index: 1;
    }

    .testimonial-avatar {
        width: 50px;
        height: 50px;
        background: linear-gradient(135deg, var(--c-accent) 0%, #ff6a2a 100%);
        border-radius: 50%;
        display: flex;
        align-items: center;
        justify-content: center;
        font-weight: 700;
        font-size: 1.1rem;
    }

    .testimonial-info strong {
        display: block;
        margin-bottom: 4px;
    }

    .testimonial-info span {
        color: var(--c-muted);
        font-size: 0.85rem;
    }

    /* CTA */
    .case-cta {
        background: #111;
        border: 1px solid #1a1a1a;
        border-radius: 12px;
        padding: 48px;
        text-align: center;
    }

    .case-cta h3 {
        font-size: 1.8rem;
        font-weight: 600;
        margin-bottom: 16px;
    }

    .case-cta p {
        color: var(--c-muted);
        margin-bottom: 28px;
        font-size: 1.05rem;
    }

    /* Gallery (optional) */
    .case-gallery {
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
        gap: 20px;
        margin-bottom: 60px;
    }

    .gallery-item {
        aspect-ratio: 4/3;
        background: #0a0a0a;
        border-radius: 8px;
        overflow: hidden;
        border: 1px solid #1a1a1a;
    }

    .gallery-item img {
        width: 100%;
        height: 100%;
        object-fit: cover;
        transition: transform 0.3s ease;
    }

    .gallery-item:hover img {
        transform: scale(1.05);
    }

    /* Status badges */
    .status-success {
        background: rgba(34,197,94,0.1);
        color: #22c55e;
    }

    .status-live {
        background: rgba(59,130,246,0.1);
        color: #3b82f6;
    }
</style>
@endpush

@section('content')

<!-- Hero -->
<section class="case-studies-hero">
    <div class="max-w-7xl mx-auto px-6">
        <h1>Études de Cas <span style="color: var(--c-accent);">Détaillées</span></h1>
        <p class="subtitle">Découvrez comment j'aide mes clients à atteindre leurs objectifs avec des solutions techniques sur mesure.</p>
    </div>
</section>

<!-- Main Content -->
<div class="max-w-7xl mx-auto px-6 pb-20">

    <!-- ==================== CASE STUDY 1: E-COMMERCE PARFUM ==================== -->
    <article class="case-study">
        <div class="case-header">
            <div class="case-meta">
                <span class="case-badge badge-client">E-commerce Luxe</span>
                <span class="case-badge badge-duration">6 semaines</span>
                <span class="case-badge status-success">Livré & Rentabilisé</span>
            </div>
            <h2 class="case-title">Boutique E-commerce Parfum Premium</h2>
            <p class="case-description">
                Création d'une expérience d'achat en ligne haut de gamme pour une boutique de parfums de luxe, avec paiements sécurisés et gestion complète du catalogue.
            </p>
        </div>

        <div class="case-media">
            <img src="{{ asset('images/posters/ecommerce-parfum-poster.jpg') }}" alt="E-commerce Parfum">
        </div>

        <div class="case-grid">
            <div class="case-section">
                <h3>Le Défi</h3>
                <ul>
                    <li>Créer une expérience premium reflétant la qualité des produits</li>
                    <li>Intégration paiements sécurisés avec Stripe</li>
                    <li>Gestion des stocks et variantes produits</li>
                    <li>Interface admin intuitive pour client non-technique</li>
                    <li>Design responsive élégant sur tous appareils</li>
                </ul>
            </div>

            <div class="case-section">
                <h3>La Solution</h3>
                <ul>
                    <li>Architecture Laravel avec MVC structuré</li>
                    <li>Intégration Stripe Checkout + webhooks</li>
                    <li>Panel admin sur mesure (produits, commandes, clients)</li>
                    <li>Design Tailwind CSS avec animations subtiles</li>
                    <li>Optimisation SEO et performances (90+ Lighthouse)</li>
                </ul>
            </div>
        </div>

        <div class="results-grid">
            <div class="result-card">
                <div class="result-value">Premium</div>
                <div class="result-label">Projet sur-mesure</div>
            </div>
            <div class="result-card">
                <div class="result-value">3 mois</div>
                <div class="result-label">Temps rentabilité</div>
            </div>
            <div class="result-card">
                <div class="result-value">100%</div>
                <div class="result-label">Client satisfait</div>
            </div>
            <div class="result-card">
                <div class="result-value">90+</div>
                <div class="result-label">Score Lighthouse</div>
            </div>
        </div>

        <div class="tech-stack">
            <h3>Technologies Utilisées</h3>
            <div class="tech-grid">
                <span class="tech-badge">Laravel 11</span>
                <span class="tech-badge">Stripe API</span>
                <span class="tech-badge">Tailwind CSS</span>
                <span class="tech-badge">MySQL</span>
                <span class="tech-badge">Vite</span>
                <span class="tech-badge">Alpine.js</span>
            </div>
        </div>

        <div class="case-testimonial">
            <p class="testimonial-text">
                Soufiane a livré un site e-commerce qui dépasse nos attentes. L'interface est élégante, l'intégration Stripe parfaite, et nos clients adorent l'expérience d'achat. Le site s'est rentabilisé en 3 mois.
            </p>
            <div class="testimonial-author">
                <div class="testimonial-avatar">ML</div>
                <div class="testimonial-info">
                    <strong>Marie L.</strong>
                    <span>Propriétaire, Boutique Parfums</span>
                </div>
            </div>
        </div>

        <div class="case-cta">
            <h3>Intéressé par un projet e-commerce ?</h3>
            <p>Créons ensemble votre boutique en ligne performante et rentable.</p>
            <a href="{{ route('contact') }}" class="btn btn-accent">Discutons de votre projet</a>
        </div>
    </article>

    <!-- ==================== CASE STUDY 2: KIRA AI ==================== -->
    <article class="case-study">
        <div class="case-header">
            <div class="case-meta">
                <span class="case-badge badge-client">Projet Personnel</span>
                <span class="case-badge badge-duration">4 semaines</span>
                <span class="case-badge status-live">Fonctionnel</span>
            </div>
            <h2 class="case-title">Kira - Assistant IA Personnel</h2>
            <p class="case-description">
                Assistant intelligent basé sur GPT-4 capable d'interagir avec le système d'exploitation pour automatiser des tâches complexes via commandes vocales et texte.
            </p>
        </div>

        <div class="case-media">
            <img src="{{ asset('images/posters/kira-poster.jpg') }}" alt="Kira AI Assistant">
        </div>

        <div class="case-grid">
            <div class="case-section">
                <h3>Le Défi</h3>
                <ul>
                    <li>Créer une interface entre GPT-4 et le système d'exploitation</li>
                    <li>Gérer les permissions de manière sécurisée</li>
                    <li>Reconnaissance vocale fiable en français</li>
                    <li>Exécution de commandes système sans compromettre la sécurité</li>
                    <li>Interface utilisateur simple et intuitive</li>
                </ul>
            </div>

            <div class="case-section">
                <h3>La Solution</h3>
                <ul>
                    <li>Architecture Python avec OpenAI API (GPT-4)</li>
                    <li>Système de permissions granulaires</li>
                    <li>Intégration speech-to-text et text-to-speech</li>
                    <li>Modules d'automatisation (fichiers, web, system)</li>
                    <li>Logs détaillés et historique des commandes</li>
                </ul>
            </div>
        </div>

        <div class="results-grid">
            <div class="result-card">
                <div class="result-value">50+</div>
                <div class="result-label">Commandes automatisables</div>
            </div>
            <div class="result-card">
                <div class="result-value">95%</div>
                <div class="result-label">Précision IA</div>
            </div>
            <div class="result-card">
                <div class="result-value">10h+</div>
                <div class="result-label">Temps économisé/mois</div>
            </div>
        </div>

        <div class="tech-stack">
            <h3>Technologies Utilisées</h3>
            <div class="tech-grid">
                <span class="tech-badge">Python 3.11</span>
                <span class="tech-badge">OpenAI GPT-4</span>
                <span class="tech-badge">Speech Recognition</span>
                <span class="tech-badge">pyttsx3</span>
                <span class="tech-badge">OS Automation</span>
                <span class="tech-badge">JSON Config</span>
            </div>
        </div>

        <div class="case-testimonial">
            <p class="testimonial-text">
                Un projet technique ambitieux qui m'a permis d'explorer les possibilités de l'IA générative appliquée à l'automatisation. Kira me fait gagner des heures chaque semaine sur des tâches répétitives.
            </p>
            <div class="testimonial-author">
                <div class="testimonial-info">
                    <strong>Soufiane Simmou</strong>
                    <span>Développeur & Créateur</span>
                </div>
            </div>
        </div>

        <div class="case-cta">
            <h3>Besoin d'automatisation sur mesure ?</h3>
            <p>Je crée des solutions d'automatisation personnalisées pour optimiser votre productivité.</p>
            <a href="{{ route('contact') }}" class="btn btn-accent">Parlons automatisation</a>
        </div>
    </article>

    <!-- ==================== CASE STUDY 3: SAAS PLAN PRO ==================== -->
    <article class="case-study">
        <div class="case-header">
            <div class="case-meta">
                <span class="case-badge badge-client">SaaS Startup</span>
                <span class="case-badge badge-duration">8 semaines</span>
                <span class="case-badge status-live">Fonctionnel</span>
            </div>
            <h2 class="case-title">SaaS Plan Pro - Générateur de Business Plans IA</h2>
            <p class="case-description">
                Application SaaS permettant aux entrepreneurs de générer des business plans professionnels en quelques minutes grâce à l'intelligence artificielle, avec export PDF et paiements récurrents.
            </p>
        </div>

        <div class="case-media">
            <img src="{{ asset('images/posters/saas-plan-pro-poster.jpg') }}" alt="SaaS Plan Pro">
        </div>

        <div class="case-grid">
            <div class="case-section">
                <h3>Le Défi</h3>
                <ul>
                    <li>Générer des business plans cohérents via GPT-4</li>
                    <li>Système d'abonnements récurrents (Stripe)</li>
                    <li>Export PDF professionnel et personnalisable</li>
                    <li>Dashboard utilisateur avec historique</li>
                    <li>Architecture scalable pour croissance future</li>
                </ul>
            </div>

            <div class="case-section">
                <h3>La Solution</h3>
                <ul>
                    <li>Laravel avec système d'authentification robuste</li>
                    <li>Intégration GPT-4 avec prompts optimisés</li>
                    <li>Stripe Billing pour abonnements mensuels</li>
                    <li>Génération PDF avec DOMPDF + templates</li>
                    <li>Dashboard React pour UX moderne</li>
                </ul>
            </div>
        </div>

        <div class="results-grid">
            <div class="result-card">
                <div class="result-value">5 min</div>
                <div class="result-label">Temps génération</div>
            </div>
            <div class="result-card">
                <div class="result-value">100%</div>
                <div class="result-label">Taux succès</div>
            </div>
            <div class="result-card">
                <div class="result-value">3</div>
                <div class="result-label">Formules tarifaires</div>
            </div>
        </div>

        <div class="tech-stack">
            <h3>Technologies Utilisées</h3>
            <div class="tech-grid">
                <span class="tech-badge">Laravel 11</span>
                <span class="tech-badge">React</span>
                <span class="tech-badge">OpenAI GPT-4</span>
                <span class="tech-badge">Stripe Billing</span>
                <span class="tech-badge">DOMPDF</span>
                <span class="tech-badge">Tailwind CSS</span>
                <span class="tech-badge">MySQL</span>
            </div>
        </div>

        <div class="case-testimonial">
            <p class="testimonial-text">
                Ce projet m'a appris énormément sur la création d'un SaaS de A à Z : gestion des abonnements, intégration IA, génération de documents... Une expérience technique complète qui démontre mes capacités sur des projets complexes.
            </p>
            <div class="testimonial-author">
                <div class="testimonial-info">
                    <strong>Soufiane Simmou</strong>
                    <span>Développeur & Créateur</span>
                </div>
            </div>
        </div>

        <div class="case-cta">
            <h3>Un projet SaaS en tête ?</h3>
            <p>De l'idée au MVP fonctionnel, je vous accompagne dans la création de votre application.</p>
            <a href="{{ route('contact') }}" class="btn btn-accent">Lançons votre SaaS</a>
        </div>
    </article>

</div>

@endsection
