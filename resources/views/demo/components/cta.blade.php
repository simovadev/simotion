@props([
    'title' => 'Prêt à démarrer votre projet ?',
    'subtitle' => 'Contactez-nous dès maintenant pour un devis gratuit et personnalisé',
    'ctaText' => 'Nous contacter',
    'ctaLink' => '#contact',
    'secondaryCtaText' => null,
    'secondaryCtaLink' => '#'
])

<section class="demo-cta">
    <div class="cta-bg"></div>
    <div class="demo-container">
        <div class="cta-content">
            <h2 class="cta-title">{{ $title }}</h2>
            <p class="cta-subtitle">{{ $subtitle }}</p>

            <div class="cta-buttons">
                <a href="{{ $ctaLink }}" class="btn-primary cta-btn">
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
    </div>
</section>

<style>
    .demo-cta {
        position: relative;
        padding: 100px 2rem;
        overflow: hidden;
    }

    .cta-bg {
        position: absolute;
        inset: 0;
        background: linear-gradient(135deg, var(--demo-bg-card) 0%, var(--demo-bg) 100%);
    }

    .cta-bg::before {
        content: '';
        position: absolute;
        top: 0;
        left: 50%;
        transform: translateX(-50%);
        width: 800px;
        height: 800px;
        background: radial-gradient(circle, var(--demo-accent) 0%, transparent 70%);
        opacity: 0.1;
        filter: blur(100px);
    }

    .cta-content {
        position: relative;
        z-index: 1;
        text-align: center;
        max-width: 700px;
        margin: 0 auto;
    }

    .cta-title {
        font-size: clamp(2rem, 4vw, 3rem);
        font-weight: 700;
        color: var(--demo-text);
        margin-bottom: 1rem;
    }

    .cta-subtitle {
        font-size: 1.2rem;
        color: var(--demo-text-muted);
        margin-bottom: 2.5rem;
        line-height: 1.7;
    }

    .cta-buttons {
        display: flex;
        gap: 1rem;
        justify-content: center;
        flex-wrap: wrap;
    }

    .cta-btn {
        font-size: 1.1rem;
        padding: 1.25rem 2.5rem;
    }

    @media (max-width: 640px) {
        .demo-cta {
            padding: 60px 1rem;
        }

        .cta-buttons {
            flex-direction: column;
            align-items: center;
        }
    }
</style>
