@props([
    'title',
    'subtitle',
    'ctaText' => 'Découvrir nos services',
    'ctaLink' => '#services',
    'secondaryCtaText' => null,
    'secondaryCtaLink' => '#contact',
    'backgroundImage',
    'overlayOpacity' => '0.5',
    'overlayGradient' => 'linear-gradient(135deg, rgba(0,0,0,0.7) 0%, rgba(0,0,0,0.3) 100%)'
])

<section class="demo-hero">
    <div class="hero-bg">
        <img src="{{ $backgroundImage }}" alt="" loading="eager">
        <div class="hero-overlay"></div>
    </div>

    <div class="hero-content">
        <h1 class="hero-title">{!! $title !!}</h1>
        <p class="hero-subtitle">{{ $subtitle }}</p>

        <div class="hero-buttons">
            <a href="{{ $ctaLink }}" class="btn-primary hero-cta">
                {{ $ctaText }}
                <svg width="20" height="20" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 8l4 4m0 0l-4 4m4-4H3"/>
                </svg>
            </a>
            @if($secondaryCtaText)
            <a href="{{ $secondaryCtaLink }}" class="btn-secondary">
                {{ $secondaryCtaText }}
            </a>
            @endif
        </div>
    </div>

    <div class="hero-scroll-indicator">
        <span>Scroll</span>
        <div class="scroll-line"></div>
    </div>
</section>

<style>
    .demo-hero {
        position: relative;
        min-height: 100vh;
        display: flex;
        align-items: center;
        justify-content: center;
        overflow: hidden;
    }

    .hero-bg {
        position: absolute;
        inset: 0;
        z-index: 0;
    }

    .hero-bg img {
        width: 100%;
        height: 100%;
        object-fit: cover;
        transform: scale(1.1);
    }

    .hero-overlay {
        position: absolute;
        inset: 0;
        background: {{ $overlayGradient }};
    }

    .hero-content {
        position: relative;
        z-index: 10;
        text-align: center;
        padding: 2rem;
        max-width: 900px;
    }

    .hero-title {
        font-size: clamp(2.5rem, 6vw, 4.5rem);
        font-weight: 800;
        line-height: 1.1;
        margin-bottom: 1.5rem;
        text-shadow: 0 4px 30px rgba(0,0,0,0.3);
    }

    .hero-title span.accent {
        color: var(--demo-accent);
    }

    .hero-subtitle {
        font-size: clamp(1.1rem, 2vw, 1.4rem);
        color: rgba(255,255,255,0.9);
        margin-bottom: 2.5rem;
        max-width: 600px;
        margin-left: auto;
        margin-right: auto;
        line-height: 1.7;
    }

    .hero-buttons {
        display: flex;
        gap: 1rem;
        justify-content: center;
        flex-wrap: wrap;
    }

    .hero-cta {
        font-size: 1.1rem;
        padding: 1.2rem 2.5rem;
    }

    .hero-scroll-indicator {
        position: absolute;
        bottom: 40px;
        left: 50%;
        transform: translateX(-50%);
        display: flex;
        flex-direction: column;
        align-items: center;
        gap: 10px;
        color: rgba(255,255,255,0.6);
        font-size: 0.8rem;
        text-transform: uppercase;
        letter-spacing: 2px;
    }

    .scroll-line {
        width: 1px;
        height: 60px;
        background: linear-gradient(to bottom, rgba(255,255,255,0.6), transparent);
        animation: scrollLine 2s ease-in-out infinite;
    }

    @keyframes scrollLine {
        0%, 100% { transform: scaleY(1); opacity: 1; }
        50% { transform: scaleY(0.5); opacity: 0.5; }
    }

    @media (max-width: 768px) {
        .hero-content {
            padding: 1rem;
        }

        .hero-buttons {
            flex-direction: column;
            align-items: center;
        }

        .hero-scroll-indicator {
            display: none;
        }
    }
</style>
