@extends('layouts.app')

@section('title', 'Sites Vitrine - Démonstrations')
@section('description', 'Découvrez nos templates de sites vitrine professionnels. 4 exemples de qualité pour différents secteurs d\'activité.')

@section('content')
<div class="demo-index">
    {{-- Hero Section --}}
    <section class="demo-index-hero">
        <div class="hero-bg-pattern"></div>
        <div class="max-w-6xl mx-auto px-6 py-32 relative z-10">
            <div class="text-center">
                <span class="demo-badge-label">Portfolio</span>
                <h1 class="demo-index-title">
                    Sites Vitrine <span class="accent">Professionnels</span>
                </h1>
                <p class="demo-index-subtitle">
                    Découvrez mes créations de sites vitrine modernes et responsive.
                    Chaque template est conçu avec soin pour offrir une expérience utilisateur optimale.
                </p>
            </div>
        </div>
    </section>

    {{-- Sites Grid --}}
    <section class="demo-sites-section">
        <div class="max-w-7xl mx-auto px-6">
            <div class="demo-sites-grid">
                {{-- AutoPrestige 77 --}}
                <a href="{{ route('demo.auto-revente') }}" class="demo-site-card" data-theme="dark" data-accent="#dc2626">
                    <div class="site-card-image">
                        <img src="{{ asset('images/demo/auto-revente/hero-screenshot.jpg') }}?v={{ filemtime(public_path('images/demo/auto-revente/hero-screenshot.jpg')) }}" alt="AutoPrestige 77" loading="lazy">
                        <div class="site-card-overlay">
                            <span class="view-demo">
                                Voir le site
                                <svg width="20" height="20" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 8l4 4m0 0l-4 4m4-4H3"/>
                                </svg>
                            </span>
                        </div>
                    </div>
                    <div class="site-card-content">
                        <div class="site-card-header">
                            <div class="site-logo" style="background: #dc2626;">A</div>
                            <div>
                                <h3>AutoPrestige 77</h3>
                                <span class="site-category">Achat-Revente Automobile</span>
                            </div>
                        </div>
                        <p class="site-description">
                            Site vitrine premium pour garage automobile. Présentation des véhicules, services et financement.
                        </p>
                        <div class="site-tags">
                            <span class="tag" style="--tag-color: #dc2626;">Thème sombre</span>
                            <span class="tag" style="--tag-color: #dc2626;">Rouge</span>
                            <span class="tag" style="--tag-color: #dc2626;">Galerie</span>
                        </div>
                    </div>
                </a>

                {{-- FitCoach Pro --}}
                <a href="{{ route('demo.coach-sportif') }}" class="demo-site-card" data-theme="dark" data-accent="#10b981">
                    <div class="site-card-image">
                        <img src="{{ asset('images/demo/coach-sportif/hero-screenshot.jpg') }}?v={{ filemtime(public_path('images/demo/coach-sportif/hero-screenshot.jpg')) }}" alt="FitCoach Pro" loading="lazy">
                        <div class="site-card-overlay">
                            <span class="view-demo">
                                Voir le site
                                <svg width="20" height="20" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 8l4 4m0 0l-4 4m4-4H3"/>
                                </svg>
                            </span>
                        </div>
                    </div>
                    <div class="site-card-content">
                        <div class="site-card-header">
                            <div class="site-logo" style="background: #10b981;">F</div>
                            <div>
                                <h3>FitCoach Pro</h3>
                                <span class="site-category">Coach Sportif</span>
                            </div>
                        </div>
                        <p class="site-description">
                            Site dynamique pour coach sportif. Prestations, tarifs, témoignages et réservation en ligne.
                        </p>
                        <div class="site-tags">
                            <span class="tag" style="--tag-color: #10b981;">Thème sombre</span>
                            <span class="tag" style="--tag-color: #10b981;">Vert</span>
                            <span class="tag" style="--tag-color: #10b981;">Énergie</span>
                        </div>
                    </div>
                </a>

                {{-- CleanCar Express --}}
                <a href="{{ route('demo.lavage-auto') }}" class="demo-site-card" data-theme="light" data-accent="#0ea5e9">
                    <div class="site-card-image">
                        <img src="{{ asset('images/demo/lavage-auto/hero-screenshot.jpg') }}?v={{ filemtime(public_path('images/demo/lavage-auto/hero-screenshot.jpg')) }}" alt="CleanCar Express" loading="lazy">
                        <div class="site-card-overlay">
                            <span class="view-demo">
                                Voir le site
                                <svg width="20" height="20" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 8l4 4m0 0l-4 4m4-4H3"/>
                                </svg>
                            </span>
                        </div>
                    </div>
                    <div class="site-card-content">
                        <div class="site-card-header">
                            <div class="site-logo" style="background: #0ea5e9;">C</div>
                            <div>
                                <h3>CleanCar Express</h3>
                                <span class="site-category">Lavage Automobile</span>
                            </div>
                        </div>
                        <p class="site-description">
                            Site frais et moderne pour centre de lavage. Forfaits, prestations detailing et réservation.
                        </p>
                        <div class="site-tags">
                            <span class="tag" style="--tag-color: #0ea5e9;">Thème clair</span>
                            <span class="tag" style="--tag-color: #0ea5e9;">Bleu</span>
                            <span class="tag" style="--tag-color: #0ea5e9;">Fraîcheur</span>
                        </div>
                    </div>
                </a>

                {{-- BatiPro Services --}}
                <a href="{{ route('demo.artisan-batiment') }}" class="demo-site-card" data-theme="light" data-accent="#d97706">
                    <div class="site-card-image">
                        <img src="{{ asset('images/demo/artisan-batiment/hero-screenshot.jpg') }}?v={{ filemtime(public_path('images/demo/artisan-batiment/hero-screenshot.jpg')) }}" alt="BatiPro Services" loading="lazy">
                        <div class="site-card-overlay">
                            <span class="view-demo">
                                Voir le site
                                <svg width="20" height="20" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 8l4 4m0 0l-4 4m4-4H3"/>
                                </svg>
                            </span>
                        </div>
                    </div>
                    <div class="site-card-content">
                        <div class="site-card-header">
                            <div class="site-logo" style="background: #d97706;">B</div>
                            <div>
                                <h3>BatiPro Services</h3>
                                <span class="site-category">Artisan Bâtiment</span>
                            </div>
                        </div>
                        <p class="site-description">
                            Site professionnel pour artisan du bâtiment. Services, réalisations et demande de devis.
                        </p>
                        <div class="site-tags">
                            <span class="tag" style="--tag-color: #d97706;">Thème clair</span>
                            <span class="tag" style="--tag-color: #d97706;">Orange</span>
                            <span class="tag" style="--tag-color: #d97706;">Artisanat</span>
                        </div>
                    </div>
                </a>

                {{-- Le Gourmet Parisien --}}
                <a href="{{ route('demo.restaurant-gastronomique') }}" class="demo-site-card" data-theme="dark" data-accent="#c9a227">
                    <div class="site-card-image">
                        <img src="{{ asset('images/demo/restaurant/hero-screenshot.jpg') }}?v={{ filemtime(public_path('images/demo/restaurant/hero-screenshot.jpg')) }}" alt="Le Gourmet Parisien" loading="lazy">
                        <div class="site-card-overlay">
                            <span class="view-demo">
                                Voir le site
                                <svg width="20" height="20" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 8l4 4m0 0l-4 4m4-4H3"/>
                                </svg>
                            </span>
                        </div>
                    </div>
                    <div class="site-card-content">
                        <div class="site-card-header">
                            <div class="site-logo" style="background: #c9a227;">G</div>
                            <div>
                                <h3>Le Gourmet Parisien</h3>
                                <span class="site-category">Restaurant Gastronomique</span>
                            </div>
                        </div>
                        <p class="site-description">
                            Site élégant pour restaurant gastronomique. Menu, chef, réservations et galerie photo.
                        </p>
                        <div class="site-tags">
                            <span class="tag" style="--tag-color: #c9a227;">Thème sombre</span>
                            <span class="tag" style="--tag-color: #c9a227;">Or</span>
                            <span class="tag" style="--tag-color: #c9a227;">Luxe</span>
                        </div>
                    </div>
                </a>

                {{-- ImmoPrestige --}}
                <a href="{{ route('demo.agence-immobiliere') }}" class="demo-site-card" data-theme="light" data-accent="#1e40af">
                    <div class="site-card-image">
                        <img src="{{ asset('images/demo/immobilier/hero-screenshot.jpg') }}?v={{ filemtime(public_path('images/demo/immobilier/hero-screenshot.jpg')) }}" alt="ImmoPrestige" loading="lazy">
                        <div class="site-card-overlay">
                            <span class="view-demo">
                                Voir le site
                                <svg width="20" height="20" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 8l4 4m0 0l-4 4m4-4H3"/>
                                </svg>
                            </span>
                        </div>
                    </div>
                    <div class="site-card-content">
                        <div class="site-card-header">
                            <div class="site-logo" style="background: #1e40af;">I</div>
                            <div>
                                <h3>ImmoPrestige</h3>
                                <span class="site-category">Agence Immobilière</span>
                            </div>
                        </div>
                        <p class="site-description">
                            Site complet pour agence immobilière. Recherche de biens, services et contact.
                        </p>
                        <div class="site-tags">
                            <span class="tag" style="--tag-color: #1e40af;">Thème clair</span>
                            <span class="tag" style="--tag-color: #1e40af;">Bleu marine</span>
                            <span class="tag" style="--tag-color: #1e40af;">Prestige</span>
                        </div>
                    </div>
                </a>

                {{-- Zen Flow Studio --}}
                <a href="{{ route('demo.studio-yoga') }}" class="demo-site-card" data-theme="light" data-accent="#8fbc8f">
                    <div class="site-card-image">
                        <img src="{{ asset('images/demo/yoga/hero-screenshot.jpg') }}?v={{ filemtime(public_path('images/demo/yoga/hero-screenshot.jpg')) }}" alt="Zen Flow Studio" loading="lazy">
                        <div class="site-card-overlay">
                            <span class="view-demo">
                                Voir le site
                                <svg width="20" height="20" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 8l4 4m0 0l-4 4m4-4H3"/>
                                </svg>
                            </span>
                        </div>
                    </div>
                    <div class="site-card-content">
                        <div class="site-card-header">
                            <div class="site-logo" style="background: #8fbc8f;">Z</div>
                            <div>
                                <h3>Zen Flow Studio</h3>
                                <span class="site-category">Studio de Yoga</span>
                            </div>
                        </div>
                        <p class="site-description">
                            Site apaisant pour studio de yoga. Cours, planning, tarifs et contact.
                        </p>
                        <div class="site-tags">
                            <span class="tag" style="--tag-color: #8fbc8f;">Thème clair</span>
                            <span class="tag" style="--tag-color: #8fbc8f;">Vert sage</span>
                            <span class="tag" style="--tag-color: #8fbc8f;">Zen</span>
                        </div>
                    </div>
                </a>

                {{-- L'Atelier Beauté --}}
                <a href="{{ route('demo.salon-coiffure') }}" class="demo-site-card" data-theme="dark" data-accent="#e91e8c">
                    <div class="site-card-image">
                        <img src="{{ asset('images/demo/salon-coiffure/hero-screenshot.jpg') }}?v={{ filemtime(public_path('images/demo/salon-coiffure/hero-screenshot.jpg')) }}" alt="L'Atelier Beauté" loading="lazy">
                        <div class="site-card-overlay">
                            <span class="view-demo">
                                Voir le site
                                <svg width="20" height="20" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 8l4 4m0 0l-4 4m4-4H3"/>
                                </svg>
                            </span>
                        </div>
                    </div>
                    <div class="site-card-content">
                        <div class="site-card-header">
                            <div class="site-logo" style="background: #e91e8c;">A</div>
                            <div>
                                <h3>L'Atelier Beauté</h3>
                                <span class="site-category">Salon de Coiffure</span>
                            </div>
                        </div>
                        <p class="site-description">
                            Site élégant pour salon de coiffure premium. Services, équipe et réservation en ligne.
                        </p>
                        <div class="site-tags">
                            <span class="tag" style="--tag-color: #e91e8c;">Thème sombre</span>
                            <span class="tag" style="--tag-color: #e91e8c;">Rose</span>
                            <span class="tag" style="--tag-color: #e91e8c;">Glamour</span>
                        </div>
                    </div>
                </a>

                {{-- Duval & Associés --}}
                <a href="{{ route('demo.cabinet-avocats') }}" class="demo-site-card" data-theme="light" data-accent="#1e3a5f">
                    <div class="site-card-image">
                        <img src="{{ asset('images/demo/cabinet-avocats/hero-screenshot.jpg') }}?v={{ filemtime(public_path('images/demo/cabinet-avocats/hero-screenshot.jpg')) }}" alt="Duval & Associés" loading="lazy">
                        <div class="site-card-overlay">
                            <span class="view-demo">
                                Voir le site
                                <svg width="20" height="20" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 8l4 4m0 0l-4 4m4-4H3"/>
                                </svg>
                            </span>
                        </div>
                    </div>
                    <div class="site-card-content">
                        <div class="site-card-header">
                            <div class="site-logo" style="background: #1e3a5f;">D</div>
                            <div>
                                <h3>Duval & Associés</h3>
                                <span class="site-category">Cabinet d'Avocats</span>
                            </div>
                        </div>
                        <p class="site-description">
                            Site professionnel pour cabinet d'avocats. Expertises, équipe et consultation.
                        </p>
                        <div class="site-tags">
                            <span class="tag" style="--tag-color: #1e3a5f;">Thème clair</span>
                            <span class="tag" style="--tag-color: #1e3a5f;">Bleu marine</span>
                            <span class="tag" style="--tag-color: #1e3a5f;">Corporate</span>
                        </div>
                    </div>
                </a>
            </div>
        </div>
    </section>

    {{-- Features Section --}}
    <section class="demo-features-section">
        <div class="max-w-6xl mx-auto px-6">
            <h2 class="features-title">Caractéristiques des Templates</h2>
            <div class="features-grid">
                <div class="feature-item">
                    <div class="feature-icon">
                        <svg width="28" height="28" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 18h.01M8 21h8a2 2 0 002-2V5a2 2 0 00-2-2H8a2 2 0 00-2 2v14a2 2 0 002 2z"/>
                        </svg>
                    </div>
                    <h4>100% Responsive</h4>
                    <p>Optimisé pour tous les écrans : mobile, tablette et desktop.</p>
                </div>
                <div class="feature-item">
                    <div class="feature-icon">
                        <svg width="28" height="28" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 10V3L4 14h7v7l9-11h-7z"/>
                        </svg>
                    </div>
                    <h4>Animations GSAP</h4>
                    <p>Animations fluides et professionnelles au scroll et au hover.</p>
                </div>
                <div class="feature-item">
                    <div class="feature-icon">
                        <svg width="28" height="28" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 21a4 4 0 01-4-4V5a2 2 0 012-2h4a2 2 0 012 2v12a4 4 0 01-4 4zm0 0h12a2 2 0 002-2v-4a2 2 0 00-2-2h-2.343M11 7.343l1.657-1.657a2 2 0 012.828 0l2.829 2.829a2 2 0 010 2.828l-8.486 8.485M7 17h.01"/>
                        </svg>
                    </div>
                    <h4>Design Moderne</h4>
                    <p>Interfaces élégantes avec thèmes clairs et sombres.</p>
                </div>
                <div class="feature-item">
                    <div class="feature-icon">
                        <svg width="28" height="28" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z"/>
                        </svg>
                    </div>
                    <h4>SEO Optimisé</h4>
                    <p>Structure sémantique et meta tags pour un bon référencement.</p>
                </div>
            </div>
        </div>
    </section>

    {{-- CTA Section --}}
    <section class="demo-cta-section">
        <div class="max-w-4xl mx-auto px-6 text-center">
            <h2>Besoin d'un site vitrine sur mesure ?</h2>
            <p>Ces templates vous inspirent ? Je peux créer un site personnalisé pour votre activité.</p>
            <a href="{{ route('contact') }}" class="cta-button">
                Discutons de votre projet
                <svg width="20" height="20" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 8l4 4m0 0l-4 4m4-4H3"/>
                </svg>
            </a>
        </div>
    </section>
</div>
@endsection

@push('styles')
<style>
    .demo-index {
        min-height: 100vh;
    }

    /* Hero */
    .demo-index-hero {
        position: relative;
        background: linear-gradient(135deg, #0a0a0a 0%, #1a1a1a 100%);
        overflow: hidden;
    }

    .hero-bg-pattern {
        position: absolute;
        inset: 0;
        background-image: radial-gradient(circle at 25% 25%, rgba(255, 77, 0, 0.1) 0%, transparent 50%),
                          radial-gradient(circle at 75% 75%, rgba(255, 77, 0, 0.05) 0%, transparent 50%);
    }

    .demo-badge-label {
        display: inline-block;
        padding: 0.5rem 1.5rem;
        background: rgba(255, 77, 0, 0.1);
        border: 1px solid rgba(255, 77, 0, 0.3);
        border-radius: 50px;
        color: #ff4d00;
        font-size: 0.85rem;
        font-weight: 600;
        text-transform: uppercase;
        letter-spacing: 2px;
        margin-bottom: 1.5rem;
    }

    .demo-index-title {
        font-size: clamp(2.5rem, 5vw, 4rem);
        font-weight: 800;
        color: #fff;
        margin-bottom: 1.5rem;
        line-height: 1.2;
    }

    .demo-index-title .accent {
        background: linear-gradient(135deg, #ff4d00, #ff6a2a);
        -webkit-background-clip: text;
        -webkit-text-fill-color: transparent;
        background-clip: text;
    }

    .demo-index-subtitle {
        font-size: 1.2rem;
        color: #888;
        max-width: 600px;
        margin: 0 auto;
        line-height: 1.8;
    }

    /* Sites Grid */
    .demo-sites-section {
        padding: 80px 0;
        background: #0a0a0a;
    }

    .demo-sites-grid {
        display: grid;
        grid-template-columns: repeat(3, 1fr);
        gap: 2rem;
    }

    .demo-site-card {
        background: #111;
        border: 1px solid #1a1a1a;
        border-radius: 20px;
        overflow: hidden;
        text-decoration: none;
        transition: all 0.4s ease;
    }

    .demo-site-card:hover {
        transform: translateY(-10px);
        border-color: #333;
        box-shadow: 0 30px 60px rgba(0, 0, 0, 0.5);
    }

    .site-card-image {
        position: relative;
        aspect-ratio: 16/10;
        overflow: hidden;
    }

    .site-card-image img {
        width: 100%;
        height: 100%;
        object-fit: cover;
        transition: transform 0.5s ease;
    }

    .demo-site-card:hover .site-card-image img {
        transform: scale(1.1);
    }

    .site-card-overlay {
        position: absolute;
        inset: 0;
        background: linear-gradient(to top, rgba(0,0,0,0.8) 0%, transparent 50%);
        display: flex;
        align-items: flex-end;
        justify-content: center;
        padding: 2rem;
        opacity: 0;
        transition: opacity 0.3s ease;
    }

    .demo-site-card:hover .site-card-overlay {
        opacity: 1;
    }

    .view-demo {
        display: flex;
        align-items: center;
        gap: 0.5rem;
        padding: 0.75rem 1.5rem;
        background: #ff4d00;
        border-radius: 8px;
        color: white;
        font-weight: 600;
        font-size: 0.95rem;
        transform: translateY(20px);
        transition: transform 0.3s ease;
    }

    .demo-site-card:hover .view-demo {
        transform: translateY(0);
    }

    .site-card-content {
        padding: 1.5rem;
    }

    .site-card-header {
        display: flex;
        align-items: center;
        gap: 1rem;
        margin-bottom: 1rem;
    }

    .site-logo {
        width: 45px;
        height: 45px;
        border-radius: 12px;
        display: flex;
        align-items: center;
        justify-content: center;
        color: white;
        font-weight: 800;
        font-size: 1.2rem;
    }

    .site-card-header h3 {
        font-size: 1.25rem;
        font-weight: 700;
        color: #fff;
        margin-bottom: 0.25rem;
    }

    .site-category {
        font-size: 0.9rem;
        color: #666;
    }

    .site-description {
        color: #888;
        font-size: 0.95rem;
        line-height: 1.7;
        margin-bottom: 1rem;
    }

    .site-tags {
        display: flex;
        gap: 0.5rem;
        flex-wrap: wrap;
    }

    .tag {
        padding: 0.35rem 0.75rem;
        background: rgba(255, 255, 255, 0.05);
        border: 1px solid rgba(255, 255, 255, 0.1);
        border-radius: 6px;
        font-size: 0.8rem;
        color: var(--tag-color, #888);
    }

    /* Features */
    .demo-features-section {
        padding: 80px 0;
        background: #111;
    }

    .features-title {
        text-align: center;
        font-size: 2rem;
        font-weight: 700;
        color: #fff;
        margin-bottom: 3rem;
    }

    .features-grid {
        display: grid;
        grid-template-columns: repeat(4, 1fr);
        gap: 2rem;
    }

    .feature-item {
        text-align: center;
        padding: 2rem;
        background: #0a0a0a;
        border: 1px solid #1a1a1a;
        border-radius: 16px;
        transition: all 0.3s ease;
    }

    .feature-item:hover {
        border-color: #ff4d00;
        transform: translateY(-5px);
    }

    .feature-icon {
        width: 60px;
        height: 60px;
        margin: 0 auto 1.5rem;
        background: rgba(255, 77, 0, 0.1);
        border-radius: 16px;
        display: flex;
        align-items: center;
        justify-content: center;
        color: #ff4d00;
    }

    .feature-item h4 {
        font-size: 1.1rem;
        font-weight: 600;
        color: #fff;
        margin-bottom: 0.75rem;
    }

    .feature-item p {
        font-size: 0.9rem;
        color: #666;
        line-height: 1.6;
    }

    /* CTA */
    .demo-cta-section {
        padding: 100px 0;
        background: linear-gradient(135deg, #0a0a0a 0%, #1a1a1a 100%);
    }

    .demo-cta-section h2 {
        font-size: clamp(1.75rem, 3vw, 2.5rem);
        font-weight: 700;
        color: #fff;
        margin-bottom: 1rem;
    }

    .demo-cta-section p {
        font-size: 1.1rem;
        color: #666;
        margin-bottom: 2rem;
    }

    .cta-button {
        display: inline-flex;
        align-items: center;
        gap: 0.75rem;
        padding: 1rem 2rem;
        background: linear-gradient(135deg, #ff4d00, #ff6a2a);
        border-radius: 10px;
        color: white;
        font-weight: 600;
        font-size: 1.05rem;
        text-decoration: none;
        transition: all 0.3s ease;
    }

    .cta-button:hover {
        transform: translateY(-3px);
        box-shadow: 0 15px 40px rgba(255, 77, 0, 0.3);
    }

    /* Responsive */
    @media (max-width: 1200px) {
        .demo-sites-grid {
            grid-template-columns: repeat(2, 1fr);
        }
    }

    @media (max-width: 768px) {
        .demo-index-hero {
            padding-top: 100px;
            padding-bottom: 60px;
        }

        .demo-index-hero .max-w-6xl {
            padding-left: 1.5rem;
            padding-right: 1.5rem;
        }

        .demo-badge-label {
            font-size: 0.75rem;
            padding: 0.4rem 1.2rem;
            letter-spacing: 1.5px;
        }

        .demo-index-title {
            font-size: clamp(2rem, 8vw, 3rem);
        }

        .demo-index-subtitle {
            font-size: 1rem;
            line-height: 1.6;
        }

        .demo-sites-section {
            padding: 60px 0;
        }

        .demo-sites-grid {
            grid-template-columns: 1fr;
            gap: 1.5rem;
        }

        .demo-site-card {
            border-radius: 16px;
        }

        .site-card-content {
            padding: 1.25rem;
        }

        .site-logo {
            width: 40px;
            height: 40px;
            font-size: 1.1rem;
        }

        .site-card-header h3 {
            font-size: 1.1rem;
        }

        .site-category {
            font-size: 0.85rem;
        }

        .site-description {
            font-size: 0.9rem;
        }

        .demo-features-section {
            padding: 60px 0;
        }

        .features-title {
            font-size: 1.75rem;
            margin-bottom: 2rem;
        }

        .features-grid {
            grid-template-columns: repeat(2, 1fr);
            gap: 1rem;
        }

        .feature-item {
            padding: 1.5rem;
        }

        .feature-icon {
            width: 50px;
            height: 50px;
        }

        .feature-item h4 {
            font-size: 1rem;
        }

        .feature-item p {
            font-size: 0.85rem;
        }

        .demo-cta-section {
            padding: 80px 0;
        }

        .demo-cta-section h2 {
            font-size: clamp(1.5rem, 6vw, 2rem);
        }

        .demo-cta-section p {
            font-size: 1rem;
        }

        .cta-button {
            padding: 0.875rem 1.75rem;
            font-size: 1rem;
        }
    }

    @media (max-width: 640px) {
        .features-grid {
            grid-template-columns: 1fr;
        }

        .demo-index-hero {
            padding-top: 80px;
        }

        .demo-badge-label {
            font-size: 0.7rem;
            padding: 0.35rem 1rem;
        }

        .demo-index-title {
            font-size: clamp(1.75rem, 10vw, 2.5rem);
            line-height: 1.1;
        }

        .demo-index-subtitle {
            font-size: 0.95rem;
        }

        .cta-button {
            width: 100%;
            justify-content: center;
        }
    }

    @media (max-width: 480px) {
        .site-card-header {
            gap: 0.75rem;
        }

        .site-logo {
            width: 35px;
            height: 35px;
            font-size: 1rem;
        }

        .feature-item {
            padding: 1.25rem;
        }

        .demo-cta-section {
            padding: 60px 0;
        }
    }
</style>
@endpush

@push('scripts')
<script>
    document.addEventListener('DOMContentLoaded', function() {
        if (typeof gsap !== 'undefined' && typeof ScrollTrigger !== 'undefined') {
            gsap.registerPlugin(ScrollTrigger);

            // Hero animation
            gsap.from('.demo-badge-label', { y: 30, opacity: 0, duration: 0.6 });
            gsap.from('.demo-index-title', { y: 50, opacity: 0, duration: 0.8, delay: 0.2 });
            gsap.from('.demo-index-subtitle', { y: 40, opacity: 0, duration: 0.6, delay: 0.4 });

            // Site cards stagger
            gsap.from('.demo-site-card', {
                scrollTrigger: { trigger: '.demo-sites-grid', start: 'top 80%', once: true },
                y: 60,
                opacity: 0,
                stagger: 0.15,
                duration: 0.8,
                ease: 'back.out(1.5)'
            });

            // Features stagger
            gsap.from('.feature-item', {
                scrollTrigger: { trigger: '.features-grid', start: 'top 80%', once: true },
                y: 40,
                opacity: 0,
                stagger: 0.1,
                duration: 0.6
            });
        }
    });
</script>
@endpush
