@extends('layouts.app')

@section('title', 'Tarifs - Développement Web & SaaS | Soufiane Simmou')
@section('description', 'Tarifs transparents pour vos projets web. Site vitrine dès 1500€, e-commerce dès 3000€, SaaS sur mesure. Devis gratuit.')

@push('styles')
<style>
    /* Page Hero */
    .page-hero {
        padding: 120px 0 60px;
        position: relative;
        overflow: hidden;
    }
    .page-hero::before {
        content: '';
        position: absolute;
        top: -150px;
        left: 50%;
        transform: translateX(-50%);
        width: 800px;
        height: 800px;
        background: radial-gradient(circle, rgba(255,77,0,0.08) 0%, transparent 50%);
        pointer-events: none;
    }

    /* Code Header */
    .code-header {
        font-family: 'JetBrains Mono', monospace;
        margin-bottom: 60px;
        text-align: center;
    }
    .code-header-line {
        display: inline-flex;
        align-items: center;
        gap: 16px;
    }
    .line-number { color: #444; font-size: 14px; }
    .code-comment { color: #6a9955; }
    .code-tag { color: #569cd6; }
    .code-text { color: #d4d4d4; }
    .code-accent { color: #ff4d00; }

    .page-title-code {
        font-size: clamp(2rem, 5vw, 3rem);
        font-weight: 700;
        line-height: 1.2;
    }
    .page-desc {
        color: #888;
        font-size: 1.1rem;
        max-width: 600px;
        margin: 16px auto 0;
    }

    /* Pricing Grid */
    .pricing-grid {
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(300px, 1fr));
        gap: 30px;
        margin-bottom: 60px;
    }

    /* Pricing Card */
    .pricing-card {
        background: linear-gradient(135deg, #111 0%, #0d0d0d 100%);
        border: 1px solid #1a1a1a;
        border-radius: 20px;
        padding: 40px;
        position: relative;
        transition: all 0.4s ease;
    }
    .pricing-card:hover {
        transform: translateY(-8px);
        border-color: #ff4d00;
        box-shadow: 0 20px 60px rgba(255,77,0,0.2);
    }

    .pricing-card.featured {
        border-color: #ff4d00;
        background: linear-gradient(135deg, rgba(255,77,0,0.05) 0%, #0d0d0d 100%);
    }
    .pricing-card.featured::before {
        content: 'POPULAIRE';
        position: absolute;
        top: -12px;
        right: 30px;
        background: linear-gradient(135deg, #ff4d00, #ff6a2a);
        color: #fff;
        padding: 6px 16px;
        border-radius: 20px;
        font-size: 11px;
        font-weight: 700;
        letter-spacing: 1px;
    }

    .pricing-header {
        margin-bottom: 30px;
        padding-bottom: 30px;
        border-bottom: 1px solid #1a1a1a;
    }
    .pricing-icon {
        width: 60px;
        height: 60px;
        background: rgba(255,77,0,0.1);
        border-radius: 12px;
        display: flex;
        align-items: center;
        justify-content: center;
        margin-bottom: 20px;
    }
    .pricing-icon svg {
        width: 30px;
        height: 30px;
        color: #ff4d00;
    }

    .pricing-title {
        font-size: 1.5rem;
        font-weight: 700;
        margin-bottom: 8px;
    }
    .pricing-subtitle {
        color: #666;
        font-size: 14px;
    }

    .pricing-price {
        margin: 25px 0;
    }
    .price-amount {
        font-size: 2.5rem;
        font-weight: 700;
        color: #ff4d00;
        display: flex;
        align-items: baseline;
        gap: 8px;
    }
    .price-amount .currency {
        font-size: 1.5rem;
    }
    .price-period {
        color: #666;
        font-size: 14px;
        margin-top: 5px;
    }

    .pricing-duration {
        background: rgba(255,255,255,0.03);
        padding: 10px 16px;
        border-radius: 8px;
        font-size: 13px;
        color: #888;
        margin-bottom: 25px;
        display: inline-block;
    }

    .pricing-features {
        list-style: none;
        padding: 0;
        margin: 0 0 30px 0;
    }
    .pricing-features li {
        padding: 12px 0;
        display: flex;
        align-items: flex-start;
        gap: 12px;
        font-size: 14px;
        color: #d4d4d4;
        border-bottom: 1px solid rgba(255,255,255,0.03);
    }
    .pricing-features li:last-child {
        border-bottom: none;
    }
    .pricing-features li svg {
        width: 20px;
        height: 20px;
        color: #ff4d00;
        flex-shrink: 0;
        margin-top: 2px;
    }

    .pricing-cta {
        width: 100%;
        padding: 16px 32px;
        background: linear-gradient(135deg, #ff4d00 0%, #ff6a2a 100%);
        border: none;
        border-radius: 12px;
        color: #fff;
        font-size: 15px;
        font-weight: 600;
        cursor: pointer;
        transition: all 0.3s ease;
        text-decoration: none;
        display: block;
        text-align: center;
    }
    .pricing-cta:hover {
        transform: translateY(-3px);
        box-shadow: 0 15px 40px rgba(255,77,0,0.4);
    }

    .pricing-card:not(.featured) .pricing-cta {
        background: rgba(255,77,0,0.1);
        border: 1px solid #ff4d00;
    }
    .pricing-card:not(.featured) .pricing-cta:hover {
        background: rgba(255,77,0,0.2);
    }

    /* Comparison Note */
    .comparison-note {
        text-align: center;
        margin: 60px 0;
        padding: 30px;
        background: rgba(255,255,255,0.02);
        border-radius: 12px;
        border: 1px solid #1a1a1a;
    }
    .comparison-note h3 {
        font-size: 1.2rem;
        margin-bottom: 12px;
        color: #ff4d00;
    }
    .comparison-note p {
        color: #888;
        font-size: 14px;
        margin: 0;
    }

    /* Additional Services */
    .additional-services {
        margin-top: 60px;
    }
    .additional-services h2 {
        text-align: center;
        font-size: 2rem;
        margin-bottom: 40px;
    }
    .additional-grid {
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
        gap: 20px;
    }
    .additional-card {
        background: rgba(255,255,255,0.02);
        border: 1px solid #1a1a1a;
        border-radius: 12px;
        padding: 24px;
        transition: all 0.3s ease;
    }
    .additional-card:hover {
        border-color: #2a2a2a;
        transform: translateY(-4px);
    }
    .additional-card h4 {
        font-size: 1.1rem;
        margin-bottom: 8px;
        color: #ff4d00;
    }
    .additional-card .price {
        font-size: 1.5rem;
        font-weight: 700;
        margin-bottom: 12px;
    }
    .additional-card p {
        font-size: 13px;
        color: #888;
        margin: 0;
    }
</style>
@endpush

@section('content')
<div class="page-hero">
    <div class="max-w-6xl mx-auto px-6">
        <div class="code-header">
            <div class="code-header-line">
                <span class="line-number">1</span>
                <span class="code-comment">// Transparent & Compétitif</span>
            </div>
            <div class="code-header-line" style="margin-top: 8px;">
                <span class="line-number">2</span>
                <span class="page-title-code">
                    <span class="code-tag">&lt;h1&gt;</span>
                    <span class="code-text">Tarifs</span>
                    <span class="code-accent">Clairs</span>
                    <span class="code-tag">&lt;/h1&gt;</span>
                </span>
            </div>
            <p class="page-desc">Des forfaits adaptés à chaque besoin. Du site vitrine au SaaS complet, trouvez la solution qui correspond à votre projet.</p>
        </div>
    </div>
</div>

<div class="max-w-7xl mx-auto px-6 pb-20">
    <!-- Pricing Grid -->
    <div class="pricing-grid">
        <!-- Package 1: Site Vitrine (LE PLUS POPULAIRE) -->
        <div class="pricing-card featured">
            <div class="pricing-badge" style="position: absolute; top: -12px; left: 50%; transform: translateX(-50%); background: linear-gradient(135deg, #ff4d00 0%, #ff7700 100%); color: white; padding: 6px 16px; border-radius: 20px; font-size: 0.75rem; font-weight: 700; text-transform: uppercase; letter-spacing: 0.5px; box-shadow: 0 4px 12px rgba(255, 77, 0, 0.3);">
                ⭐ Le plus populaire
            </div>
            <div class="pricing-header">
                <div class="pricing-icon">
                    <svg fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/></svg>
                </div>
                <h3 class="pricing-title">Site Vitrine</h3>
                <p class="pricing-subtitle">Idéal pour artisans, professions libérales, PME</p>
            </div>

            <div class="pricing-price">
                <div class="price-amount">
                    <span class="currency">€</span>
                    <span>400</span>
                </div>
                <p class="price-period">net</p>
            </div>

            <div class="pricing-duration" style="color: #4ade80; font-weight: 600;">⚡ Livraison: 3 jours garanti</div>

            <ul class="pricing-features">
                <li>
                    <svg fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M16.707 5.293a1 1 0 010 1.414l-8 8a1 1 0 01-1.414 0l-4-4a1 1 0 011.414-1.414L8 12.586l7.293-7.293a1 1 0 011.414 0z" clip-rule="evenodd"/></svg>
                    <span>5-7 pages professionnelles</span>
                </li>
                <li>
                    <svg fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M16.707 5.293a1 1 0 010 1.414l-8 8a1 1 0 01-1.414 0l-4-4a1 1 0 011.414-1.414L8 12.586l7.293-7.293a1 1 0 011.414 0z" clip-rule="evenodd"/></svg>
                    <span>Design responsive (mobile, tablet, desktop)</span>
                </li>
                <li>
                    <svg fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M16.707 5.293a1 1 0 010 1.414l-8 8a1 1 0 01-1.414 0l-4-4a1 1 0 011.414-1.414L8 12.586l7.293-7.293a1 1 0 011.414 0z" clip-rule="evenodd"/></svg>
                    <span>Formulaire de contact fonctionnel</span>
                </li>
                <li>
                    <svg fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M16.707 5.293a1 1 0 010 1.414l-8 8a1 1 0 01-1.414 0l-4-4a1 1 0 011.414-1.414L8 12.586l7.293-7.293a1 1 0 011.414 0z" clip-rule="evenodd"/></svg>
                    <span>SEO de base (meta tags, sitemap)</span>
                </li>
                <li>
                    <svg fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M16.707 5.293a1 1 0 010 1.414l-8 8a1 1 0 01-1.414 0l-4-4a1 1 0 011.414-1.414L8 12.586l7.293-7.293a1 1 0 011.414 0z" clip-rule="evenodd"/></svg>
                    <span>Hébergement assistance (1 mois)</span>
                </li>
                <li>
                    <svg fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M16.707 5.293a1 1 0 010 1.414l-8 8a1 1 0 01-1.414 0l-4-4a1 1 0 011.414-1.414L8 12.586l7.293-7.293a1 1 0 011.414 0z" clip-rule="evenodd"/></svg>
                    <span>Code source inclus</span>
                </li>
            </ul>

            <a href="{{ route('contact') }}" class="pricing-cta">Demander un devis</a>
        </div>

        <!-- Package 2: E-commerce -->
        <div class="pricing-card">
            <div class="pricing-header">
                <div class="pricing-icon">
                    <svg fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 11V7a4 4 0 00-8 0v4M5 9h14l1 12H4L5 9z"/></svg>
                </div>
                <h3 class="pricing-title">E-commerce</h3>
                <p class="pricing-subtitle">Pour boutiques en ligne et commerces</p>
            </div>

            <div class="pricing-price">
                <div class="price-amount">
                    <span class="currency">€</span>
                    <span>2000</span>
                </div>
                <p class="price-period">- sur devis</p>
            </div>

            <ul class="pricing-features">
                <li>
                    <svg fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M16.707 5.293a1 1 0 010 1.414l-8 8a1 1 0 01-1.414 0l-4-4a1 1 0 011.414-1.414L8 12.586l7.293-7.293a1 1 0 011.414 0z" clip-rule="evenodd"/></svg>
                    <span>Tout du Site Vitrine +</span>
                </li>
                <li>
                    <svg fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M16.707 5.293a1 1 0 010 1.414l-8 8a1 1 0 01-1.414 0l-4-4a1 1 0 011.414-1.414L8 12.586l7.293-7.293a1 1 0 011.414 0z" clip-rule="evenodd"/></svg>
                    <span>Catalogue produits illimité</span>
                </li>
                <li>
                    <svg fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M16.707 5.293a1 1 0 010 1.414l-8 8a1 1 0 01-1.414 0l-4-4a1 1 0 011.414-1.414L8 12.586l7.293-7.293a1 1 0 011.414 0z" clip-rule="evenodd"/></svg>
                    <span>Panier & checkout optimisés</span>
                </li>
                <li>
                    <svg fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M16.707 5.293a1 1 0 010 1.414l-8 8a1 1 0 01-1.414 0l-4-4a1 1 0 011.414-1.414L8 12.586l7.293-7.293a1 1 0 011.414 0z" clip-rule="evenodd"/></svg>
                    <span>Intégration Stripe & PayPal</span>
                </li>
                <li>
                    <svg fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M16.707 5.293a1 1 0 010 1.414l-8 8a1 1 0 01-1.414 0l-4-4a1 1 0 011.414-1.414L8 12.586l7.293-7.293a1 1 0 011.414 0z" clip-rule="evenodd"/></svg>
                    <span>Gestion des stocks</span>
                </li>
                <li>
                    <svg fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M16.707 5.293a1 1 0 010 1.414l-8 8a1 1 0 01-1.414 0l-4-4a1 1 0 011.414-1.414L8 12.586l7.293-7.293a1 1 0 011.414 0z" clip-rule="evenodd"/></svg>
                    <span>Panel admin complet</span>
                </li>
            </ul>

            <a href="{{ route('contact') }}" class="pricing-cta">Discutons de votre boutique</a>
        </div>

        <!-- Package 3: SaaS / App Web -->
        <div class="pricing-card">
            <div class="pricing-header">
                <div class="pricing-icon">
                    <svg fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 20l4-16m4 4l4 4-4 4M6 16l-4-4 4-4"/></svg>
                </div>
                <h3 class="pricing-title">SaaS / App Web</h3>
                <p class="pricing-subtitle">Pour startups et entreprises</p>
            </div>

            <div class="pricing-price">
                <div class="price-amount">
                    <span style="font-size: 1.5rem; color: #ff4d00;">Sur devis</span>
                </div>
                <p class="price-period">Tarif personnalisé</p>
            </div>

            <ul class="pricing-features">
                <li>
                    <svg fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M16.707 5.293a1 1 0 010 1.414l-8 8a1 1 0 01-1.414 0l-4-4a1 1 0 011.414-1.414L8 12.586l7.293-7.293a1 1 0 011.414 0z" clip-rule="evenodd"/></svg>
                    <span>Architecture personnalisée</span>
                </li>
                <li>
                    <svg fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M16.707 5.293a1 1 0 010 1.414l-8 8a1 1 0 01-1.414 0l-4-4a1 1 0 011.414-1.414L8 12.586l7.293-7.293a1 1 0 011.414 0z" clip-rule="evenodd"/></svg>
                    <span>Authentification & gestion des rôles</span>
                </li>
                <li>
                    <svg fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M16.707 5.293a1 1 0 010 1.414l-8 8a1 1 0 01-1.414 0l-4-4a1 1 0 011.414-1.414L8 12.586l7.293-7.293a1 1 0 011.414 0z" clip-rule="evenodd"/></svg>
                    <span>API REST complète</span>
                </li>
                <li>
                    <svg fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M16.707 5.293a1 1 0 010 1.414l-8 8a1 1 0 01-1.414 0l-4-4a1 1 0 011.414-1.414L8 12.586l7.293-7.293a1 1 0 011.414 0z" clip-rule="evenodd"/></svg>
                    <span>Dashboard admin avancé</span>
                </li>
                <li>
                    <svg fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M16.707 5.293a1 1 0 010 1.414l-8 8a1 1 0 01-1.414 0l-4-4a1 1 0 011.414-1.414L8 12.586l7.293-7.293a1 1 0 011.414 0z" clip-rule="evenodd"/></svg>
                    <span>Paiements récurrents (Stripe)</span>
                </li>
                <li>
                    <svg fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M16.707 5.293a1 1 0 010 1.414l-8 8a1 1 0 01-1.414 0l-4-4a1 1 0 011.414-1.414L8 12.586l7.293-7.293a1 1 0 011.414 0z" clip-rule="evenodd"/></svg>
                    <span>Scalabilité prévue</span>
                </li>
                <li>
                    <svg fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M16.707 5.293a1 1 0 010 1.414l-8 8a1 1 0 01-1.414 0l-4-4a1 1 0 011.414-1.414L8 12.586l7.293-7.293a1 1 0 011.414 0z" clip-rule="evenodd"/></svg>
                    <span>Documentation technique complète</span>
                </li>
            </ul>

            <a href="{{ route('contact') }}" class="pricing-cta">Obtenir un devis</a>
        </div>

        <!-- Package 4: Automatisation -->
        <div class="pricing-card">
            <div class="pricing-header">
                <div class="pricing-icon">
                    <svg fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 10V3L4 14h7v7l9-11h-7z"/></svg>
                </div>
                <h3 class="pricing-title">Automatisation</h3>
                <p class="pricing-subtitle">Scripts et optimisation de processus</p>
            </div>

            <div class="pricing-price">
                <div class="price-amount">
                    <span class="currency">€</span>
                    <span>350</span>
                </div>
                <p class="price-period">- sur devis</p>
            </div>

            <ul class="pricing-features">
                <li>
                    <svg fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M16.707 5.293a1 1 0 010 1.414l-8 8a1 1 0 01-1.414 0l-4-4a1 1 0 011.414-1.414L8 12.586l7.293-7.293a1 1 0 011.414 0z" clip-rule="evenodd"/></svg>
                    <span>Scripts Python / Node.js sur mesure</span>
                </li>
                <li>
                    <svg fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M16.707 5.293a1 1 0 010 1.414l-8 8a1 1 0 01-1.414 0l-4-4a1 1 0 011.414-1.414L8 12.586l7.293-7.293a1 1 0 011.414 0z" clip-rule="evenodd"/></svg>
                    <span>Web scraping intelligent</span>
                </li>
                <li>
                    <svg fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M16.707 5.293a1 1 0 010 1.414l-8 8a1 1 0 01-1.414 0l-4-4a1 1 0 011.414-1.414L8 12.586l7.293-7.293a1 1 0 011.414 0z" clip-rule="evenodd"/></svg>
                    <span>Intégrations API tierces</span>
                </li>
                <li>
                    <svg fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M16.707 5.293a1 1 0 010 1.414l-8 8a1 1 0 01-1.414 0l-4-4a1 1 0 011.414-1.414L8 12.586l7.293-7.293a1 1 0 011.414 0z" clip-rule="evenodd"/></svg>
                    <span>Automatisation de tâches répétitives</span>
                </li>
                <li>
                    <svg fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M16.707 5.293a1 1 0 010 1.414l-8 8a1 1 0 01-1.414 0l-4-4a1 1 0 011.414-1.414L8 12.586l7.293-7.293a1 1 0 011.414 0z" clip-rule="evenodd"/></svg>
                    <span>Notifications & alertes</span>
                </li>
                <li>
                    <svg fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M16.707 5.293a1 1 0 010 1.414l-8 8a1 1 0 01-1.414 0l-4-4a1 1 0 011.414-1.414L8 12.586l7.293-7.293a1 1 0 011.414 0z" clip-rule="evenodd"/></svg>
                    <span>Documentation d'utilisation</span>
                </li>
            </ul>

            <a href="{{ route('contact') }}" class="pricing-cta">Parler de votre besoin</a>
        </div>
    </div>

    <!-- Comparison Note -->
    <div class="comparison-note">
        <h3>💡 Projet sur mesure ?</h3>
        <p>Chaque projet est unique. Ces tarifs sont indicatifs et peuvent être ajustés selon vos besoins spécifiques. Contactez-moi pour un devis personnalisé et gratuit.</p>
    </div>

    <!-- Additional Services -->
    <div class="additional-services">
        <h2>Services Additionnels</h2>
        <div class="additional-grid">
            <div class="additional-card">
                <h4>Maintenance Basique</h4>
                <div class="price">15€<span style="font-size: 0.9rem; color: #888;">/mois</span></div>
                <ul style="list-style: none; padding: 0; margin-top: 12px; font-size: 0.9rem; color: #aaa;">
                    <li>✓ Hébergement gratuit</li>
                    <li>✓ Mises à jour de sécurité</li>
                    <li>✓ Monitoring 24/7</li>
                    <li>✓ Support par email</li>
                </ul>
            </div>

            <div class="additional-card" style="border: 2px solid #ff4d00; position: relative;">
                <div style="position: absolute; top: -12px; left: 50%; transform: translateX(-50%); background: #ff4d00; color: white; padding: 4px 12px; border-radius: 12px; font-size: 0.7rem; font-weight: 700;">RECOMMANDÉ</div>
                <h4>Maintenance Premium</h4>
                <div class="price">39€<span style="font-size: 0.9rem; color: #888;">/mois</span></div>
                <ul style="list-style: none; padding: 0; margin-top: 12px; font-size: 0.9rem; color: #aaa;">
                    <li>✓ Tout du forfait Basique</li>
                    <li style="color: #ff4d00; font-weight: 600;">✨ Nom de domaine gratuit</li>
                    <li style="color: #ff4d00; font-weight: 600;">✨ Hébergement gratuit optimisé</li>
                    <li>✓ Support prioritaire WhatsApp</li>
                    <li>✓ Backups quotidiens</li>
                </ul>
            </div>

            <div class="additional-card">
                <h4>Refonte / Migration</h4>
                <div class="price">Sur devis</div>
                <p>Modernisation de site existant, migration de technologie, optimisation</p>
            </div>
        </div>
    </div>

    <!-- FAQ Section -->
    <x-faq title="Questions Fréquentes" />
</div>
@endsection
