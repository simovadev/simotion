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
        padding-top: 80px;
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
        width: 100%;
    }

    .hero-title {
        font-size: clamp(2rem, 6vw, 4.5rem);
        font-weight: 800;
        line-height: 1.1;
        margin-bottom: 1.5rem;
        text-shadow: 0 4px 30px rgba(0,0,0,0.3);
    }

    .hero-title span.accent {
        color: var(--demo-accent);
    }

    .hero-subtitle {
        font-size: clamp(1rem, 2vw, 1.4rem);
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
        align-items: center;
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
        .demo-hero {
            min-height: 100svh;
            padding-top: 70px;
        }

        .hero-content {
            padding: 1.5rem 1rem;
        }

        .hero-title {
            font-size: clamp(1.75rem, 8vw, 2.5rem);
            margin-bottom: 1rem;
        }

        .hero-subtitle {
            font-size: clamp(0.95rem, 4vw, 1.1rem);
            margin-bottom: 2rem;
        }

        .hero-buttons {
            flex-direction: column;
            gap: 0.75rem;
            width: 100%;
            max-width: 300px;
            margin: 0 auto;
        }

        .hero-buttons a {
            width: 100%;
            justify-content: center;
        }

        .hero-cta {
            font-size: 1rem;
            padding: 1rem 2rem;
        }

        .hero-scroll-indicator {
            display: none;
        }
    }

    @media (max-width: 480px) {
        .hero-title {
            font-size: clamp(1.5rem, 10vw, 2rem);
            line-height: 1.2;
        }

        .hero-subtitle {
            font-size: 0.9rem;
            line-height: 1.6;
        }

        .hero-cta {
            padding: 0.875rem 1.5rem;
            font-size: 0.95rem;
        }
    }
</style>
