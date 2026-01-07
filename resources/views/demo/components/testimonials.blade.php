@props([
    'title' => 'Ce que disent nos clients',
    'subtitle' => 'La satisfaction de nos clients est notre priorité',
    'testimonials' => []
])

<section class="demo-section demo-testimonials" id="temoignages">
    <div class="demo-container">
        <h2 class="demo-section-title">{{ $title }}</h2>
        <p class="demo-section-subtitle">{{ $subtitle }}</p>

        <div class="testimonials-grid">
            @foreach($testimonials as $index => $testimonial)
            <div class="testimonial-card" data-index="{{ $index }}">
                <div class="testimonial-stars">
                    @for($i = 0; $i < ($testimonial['stars'] ?? 5); $i++)
                    <svg width="20" height="20" fill="var(--demo-accent)" viewBox="0 0 20 20">
                        <path d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.07 3.292a1 1 0 00.95.69h3.462c.969 0 1.371 1.24.588 1.81l-2.8 2.034a1 1 0 00-.364 1.118l1.07 3.292c.3.921-.755 1.688-1.54 1.118l-2.8-2.034a1 1 0 00-1.175 0l-2.8 2.034c-.784.57-1.838-.197-1.539-1.118l1.07-3.292a1 1 0 00-.364-1.118L2.98 8.72c-.783-.57-.38-1.81.588-1.81h3.461a1 1 0 00.951-.69l1.07-3.292z"/>
                    </svg>
                    @endfor
                </div>

                <div class="testimonial-quote">
                    <svg class="quote-icon" width="40" height="40" fill="var(--demo-accent)" viewBox="0 0 24 24" opacity="0.2">
                        <path d="M14.017 21v-7.391c0-5.704 3.731-9.57 8.983-10.609l.995 2.151c-2.432.917-3.995 3.638-3.995 5.849h4v10h-9.983zm-14.017 0v-7.391c0-5.704 3.748-9.57 9-10.609l.996 2.151c-2.433.917-3.996 3.638-3.996 5.849h3.983v10h-9.983z"/>
                    </svg>
                    <p>{{ $testimonial['quote'] }}</p>
                </div>

                <div class="testimonial-author">
                    <img src="{{ $testimonial['avatar'] }}" alt="{{ $testimonial['name'] }}" loading="lazy">
                    <div class="author-info">
                        <h4>{{ $testimonial['name'] }}</h4>
                        <span>{{ $testimonial['role'] ?? 'Client' }}</span>
                    </div>
                </div>
            </div>
            @endforeach
        </div>
    </div>
</section>

<style>
    .demo-testimonials {
        background: var(--demo-bg);
    }

    .testimonials-grid {
        display: grid;
        grid-template-columns: repeat(3, 1fr);
        gap: 2rem;
    }

    .testimonial-card {
        background: var(--demo-bg-card);
        border: 1px solid var(--demo-border);
        border-radius: 20px;
        padding: 2rem;
        transition: all 0.4s ease;
        position: relative;
    }

    .testimonial-card:hover {
        transform: translateY(-10px);
        border-color: var(--demo-accent);
        box-shadow: 0 30px 60px rgba(0,0,0,0.3);
    }

    .testimonial-stars {
        display: flex;
        gap: 4px;
        margin-bottom: 1.5rem;
    }

    .testimonial-quote {
        position: relative;
        margin-bottom: 2rem;
    }

    .quote-icon {
        position: absolute;
        top: -10px;
        left: -10px;
        opacity: 0.1;
    }

    .testimonial-quote p {
        color: var(--demo-text);
        font-size: 1.05rem;
        line-height: 1.8;
        position: relative;
        z-index: 1;
    }

    .testimonial-author {
        display: flex;
        align-items: center;
        gap: 1rem;
        padding-top: 1.5rem;
        border-top: 1px solid var(--demo-border);
    }

    .testimonial-author img {
        width: 55px;
        height: 55px;
        border-radius: 50%;
        object-fit: cover;
        border: 3px solid var(--demo-accent);
    }

    .author-info h4 {
        font-size: 1rem;
        font-weight: 600;
        color: var(--demo-text);
        margin-bottom: 0.25rem;
    }

    .author-info span {
        font-size: 0.9rem;
        color: var(--demo-text-muted);
    }

    @media (max-width: 1024px) {
        .testimonials-grid {
            grid-template-columns: 1fr;
            max-width: 600px;
            margin: 0 auto;
        }
    }
</style>
