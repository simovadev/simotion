@props([
    'title' => 'Nos Services',
    'subtitle' => 'Des prestations de qualité pour répondre à tous vos besoins',
    'services' => []
])

<section class="demo-section demo-services" id="services">
    <div class="demo-container">
        <h2 class="demo-section-title">{{ $title }}</h2>
        <p class="demo-section-subtitle">{{ $subtitle }}</p>

        <div class="services-grid">
            @foreach($services as $index => $service)
            <div class="service-card demo-card" data-index="{{ $index }}">
                <div class="service-icon">
                    {!! $service['icon'] ?? '<svg width="32" height="32" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 10V3L4 14h7v7l9-11h-7z"/></svg>' !!}
                </div>
                <h3 class="service-title">{{ $service['title'] }}</h3>
                <p class="service-description">{{ $service['description'] }}</p>
                @if(isset($service['price']))
                <div class="service-price">{{ $service['price'] }}</div>
                @endif
                @if(isset($service['features']))
                <ul class="service-features">
                    @foreach($service['features'] as $feature)
                    <li>
                        <svg width="16" height="16" fill="var(--demo-accent)" viewBox="0 0 20 20">
                            <path fill-rule="evenodd" d="M16.707 5.293a1 1 0 010 1.414l-8 8a1 1 0 01-1.414 0l-4-4a1 1 0 011.414-1.414L8 12.586l7.293-7.293a1 1 0 011.414 0z" clip-rule="evenodd"/>
                        </svg>
                        {{ $feature }}
                    </li>
                    @endforeach
                </ul>
                @endif
            </div>
            @endforeach
        </div>
    </div>
</section>

<style>
    .demo-services {
        background: var(--demo-bg);
    }

    .services-grid {
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(320px, 1fr));
        gap: 2rem;
    }

    .service-card {
        position: relative;
        overflow: hidden;
    }

    .service-card::before {
        content: '';
        position: absolute;
        top: 0;
        left: 0;
        right: 0;
        height: 4px;
        background: var(--demo-accent);
        transform: scaleX(0);
        transform-origin: left;
        transition: transform 0.4s ease;
    }

    .service-card:hover::before {
        transform: scaleX(1);
    }

    .service-icon {
        width: 60px;
        height: 60px;
        background: rgba(var(--demo-accent-rgb, 220, 38, 38), 0.1);
        border-radius: 12px;
        display: flex;
        align-items: center;
        justify-content: center;
        margin-bottom: 1.5rem;
        color: var(--demo-accent);
        transition: all 0.3s ease;
    }

    .service-card:hover .service-icon {
        background: var(--demo-accent);
        color: white;
        transform: scale(1.1) rotate(5deg);
    }

    .service-title {
        font-size: 1.25rem;
        font-weight: 700;
        margin-bottom: 0.75rem;
        color: var(--demo-text);
    }

    .service-description {
        color: var(--demo-text-muted);
        line-height: 1.7;
        margin-bottom: 1rem;
    }

    .service-price {
        font-size: 1.5rem;
        font-weight: 800;
        color: var(--demo-accent);
        margin-top: 1rem;
    }

    .service-features {
        list-style: none;
        margin-top: 1.5rem;
        padding-top: 1.5rem;
        border-top: 1px solid var(--demo-border);
    }

    .service-features li {
        display: flex;
        align-items: center;
        gap: 0.75rem;
        margin-bottom: 0.75rem;
        color: var(--demo-text-muted);
        font-size: 0.95rem;
    }

    @media (max-width: 768px) {
        .services-grid {
            grid-template-columns: 1fr;
        }
    }
</style>
