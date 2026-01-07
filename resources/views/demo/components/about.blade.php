@props([
    'title' => 'À Propos',
    'subtitle' => 'Découvrez notre histoire et nos valeurs',
    'description' => '',
    'features' => [],
    'image' => null
])

<section class="demo-section demo-about" id="about">
    <div class="demo-container">
        <div class="about-grid">
            @if($image)
            <div class="about-image">
                <img src="{{ $image }}" alt="À propos" loading="lazy">
                <div class="about-image-accent"></div>
            </div>
            @endif

            <div class="about-content">
                <span class="about-badge">{{ $title }}</span>
                <h2 class="about-title">{{ $subtitle }}</h2>
                <p class="about-description">{{ $description }}</p>

                @if(count($features) > 0)
                <div class="about-features">
                    @foreach($features as $feature)
                    <div class="about-feature">
                        <div class="feature-icon">
                            {!! $feature['icon'] ?? '<svg width="24" height="24" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/></svg>' !!}
                        </div>
                        <div>
                            <h4>{{ $feature['title'] }}</h4>
                            <p>{{ $feature['description'] }}</p>
                        </div>
                    </div>
                    @endforeach
                </div>
                @endif
            </div>
        </div>
    </div>
</section>

<style>
    .demo-about {
        background: var(--demo-bg);
    }

    .about-grid {
        display: grid;
        grid-template-columns: 1fr 1fr;
        gap: 4rem;
        align-items: center;
    }

    .about-image {
        position: relative;
    }

    .about-image img {
        width: 100%;
        height: auto;
        border-radius: 20px;
        position: relative;
        z-index: 2;
    }

    .about-image-accent {
        position: absolute;
        top: 30px;
        left: 30px;
        right: -30px;
        bottom: -30px;
        background: var(--demo-accent);
        border-radius: 20px;
        z-index: 1;
        opacity: 0.2;
    }

    .about-badge {
        display: inline-block;
        padding: 0.5rem 1rem;
        background: rgba(var(--demo-accent-rgb, 220, 38, 38), 0.1);
        color: var(--demo-accent);
        border-radius: 50px;
        font-size: 0.9rem;
        font-weight: 600;
        text-transform: uppercase;
        letter-spacing: 1px;
        margin-bottom: 1rem;
    }

    .about-title {
        font-size: clamp(1.75rem, 3vw, 2.5rem);
        font-weight: 700;
        color: var(--demo-text);
        margin-bottom: 1.5rem;
        line-height: 1.3;
    }

    .about-description {
        color: var(--demo-text-muted);
        font-size: 1.1rem;
        line-height: 1.8;
        margin-bottom: 2rem;
    }

    .about-features {
        display: grid;
        gap: 1.5rem;
    }

    .about-feature {
        display: flex;
        gap: 1rem;
        padding: 1.25rem;
        background: var(--demo-bg-card);
        border-radius: 12px;
        border: 1px solid var(--demo-border);
        transition: all 0.3s ease;
    }

    .about-feature:hover {
        border-color: var(--demo-accent);
        transform: translateX(10px);
    }

    .feature-icon {
        width: 50px;
        height: 50px;
        background: var(--demo-accent);
        border-radius: 12px;
        display: flex;
        align-items: center;
        justify-content: center;
        color: white;
        flex-shrink: 0;
    }

    .about-feature h4 {
        font-size: 1.1rem;
        font-weight: 600;
        color: var(--demo-text);
        margin-bottom: 0.25rem;
    }

    .about-feature p {
        color: var(--demo-text-muted);
        font-size: 0.95rem;
        line-height: 1.6;
    }

    @media (max-width: 1024px) {
        .about-grid {
            grid-template-columns: 1fr;
            gap: 2rem;
        }

        .about-image-accent {
            top: 15px;
            left: 15px;
            right: -15px;
            bottom: -15px;
        }
    }
</style>
