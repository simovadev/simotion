@props(['title' => 'Ce que disent mes clients'])

<div class="testimonials-section">
    <div class="testimonials-header">
        <div class="code-header-line">
            <span class="line-number">1</span>
            <span class="code-comment">// Social Proof</span>
        </div>
        <h2 class="testimonials-title">{{ $title }}</h2>
        <p class="testimonials-subtitle">Retours d'expérience de clients satisfaits</p>
    </div>

    <div class="testimonials-grid">
        <!-- Testimonial 1 -->
        <div class="testimonial-card">
            <div class="testimonial-rating">
                <svg class="star" fill="currentColor" viewBox="0 0 20 20"><path d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.07 3.292a1 1 0 00.95.69h3.462c.969 0 1.371 1.24.588 1.81l-2.8 2.034a1 1 0 00-.364 1.118l1.07 3.292c.3.921-.755 1.688-1.54 1.118l-2.8-2.034a1 1 0 00-1.175 0l-2.8 2.034c-.784.57-1.838-.197-1.539-1.118l1.07-3.292a1 1 0 00-.364-1.118L2.98 8.72c-.783-.57-.38-1.81.588-1.81h3.461a1 1 0 00.951-.69l1.07-3.292z"/></svg>
                <svg class="star" fill="currentColor" viewBox="0 0 20 20"><path d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.07 3.292a1 1 0 00.95.69h3.462c.969 0 1.371 1.24.588 1.81l-2.8 2.034a1 1 0 00-.364 1.118l1.07 3.292c.3.921-.755 1.688-1.54 1.118l-2.8-2.034a1 1 0 00-1.175 0l-2.8 2.034c-.784.57-1.838-.197-1.539-1.118l1.07-3.292a1 1 0 00-.364-1.118L2.98 8.72c-.783-.57-.38-1.81.588-1.81h3.461a1 1 0 00.951-.69l1.07-3.292z"/></svg>
                <svg class="star" fill="currentColor" viewBox="0 0 20 20"><path d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.07 3.292a1 1 0 00.95.69h3.462c.969 0 1.371 1.24.588 1.81l-2.8 2.034a1 1 0 00-.364 1.118l1.07 3.292c.3.921-.755 1.688-1.54 1.118l-2.8-2.034a1 1 0 00-1.175 0l-2.8 2.034c-.784.57-1.838-.197-1.539-1.118l1.07-3.292a1 1 0 00-.364-1.118L2.98 8.72c-.783-.57-.38-1.81.588-1.81h3.461a1 1 0 00.951-.69l1.07-3.292z"/></svg>
                <svg class="star" fill="currentColor" viewBox="0 0 20 20"><path d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.07 3.292a1 1 0 00.95.69h3.462c.969 0 1.371 1.24.588 1.81l-2.8 2.034a1 1 0 00-.364 1.118l1.07 3.292c.3.921-.755 1.688-1.54 1.118l-2.8-2.034a1 1 0 00-1.175 0l-2.8 2.034c-.784.57-1.838-.197-1.539-1.118l1.07-3.292a1 1 0 00-.364-1.118L2.98 8.72c-.783-.57-.38-1.81.588-1.81h3.461a1 1 0 00.951-.69l1.07-3.292z"/></svg>
                <svg class="star" fill="currentColor" viewBox="0 0 20 20"><path d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.07 3.292a1 1 0 00.95.69h3.462c.969 0 1.371 1.24.588 1.81l-2.8 2.034a1 1 0 00-.364 1.118l1.07 3.292c.3.921-.755 1.688-1.54 1.118l-2.8-2.034a1 1 0 00-1.175 0l-2.8 2.034c-.784.57-1.838-.197-1.539-1.118l1.07-3.292a1 1 0 00-.364-1.118L2.98 8.72c-.783-.57-.38-1.81.588-1.81h3.461a1 1 0 00.951-.69l1.07-3.292z"/></svg>
            </div>

            <blockquote class="testimonial-quote">
                "Soufiane a livré un site e-commerce qui dépasse nos attentes. Interface élégante, intégration Stripe parfaite. Le projet de 6000€ a été rentabilisé en 3 mois. Très professionnel et à l'écoute."
            </blockquote>

            <div class="testimonial-author">
                <div class="author-avatar">
                    <span>ML</span>
                </div>
                <div class="author-info">
                    <div class="author-name">Marie L.</div>
                    <div class="author-role">Propriétaire, Boutique Parfums</div>
                </div>
            </div>

            <div class="testimonial-project">
                Projet: E-commerce Parfum Premium
            </div>
        </div>

        <!-- Testimonial 2 -->
        <div class="testimonial-card">
            <div class="testimonial-rating">
                <svg class="star" fill="currentColor" viewBox="0 0 20 20"><path d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.07 3.292a1 1 0 00.95.69h3.462c.969 0 1.371 1.24.588 1.81l-2.8 2.034a1 1 0 00-.364 1.118l1.07 3.292c.3.921-.755 1.688-1.54 1.118l-2.8-2.034a1 1 0 00-1.175 0l-2.8 2.034c-.784.57-1.838-.197-1.539-1.118l1.07-3.292a1 1 0 00-.364-1.118L2.98 8.72c-.783-.57-.38-1.81.588-1.81h3.461a1 1 0 00.951-.69l1.07-3.292z"/></svg>
                <svg class="star" fill="currentColor" viewBox="0 0 20 20"><path d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.07 3.292a1 1 0 00.95.69h3.462c.969 0 1.371 1.24.588 1.81l-2.8 2.034a1 1 0 00-.364 1.118l1.07 3.292c.3.921-.755 1.688-1.54 1.118l-2.8-2.034a1 1 0 00-1.175 0l-2.8 2.034c-.784.57-1.838-.197-1.539-1.118l1.07-3.292a1 1 0 00-.364-1.118L2.98 8.72c-.783-.57-.38-1.81.588-1.81h3.461a1 1 0 00.951-.69l1.07-3.292z"/></svg>
                <svg class="star" fill="currentColor" viewBox="0 0 20 20"><path d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.07 3.292a1 1 0 00.95.69h3.462c.969 0 1.371 1.24.588 1.81l-2.8 2.034a1 1 0 00-.364 1.118l1.07 3.292c.3.921-.755 1.688-1.54 1.118l-2.8-2.034a1 1 0 00-1.175 0l-2.8 2.034c-.784.57-1.838-.197-1.539-1.118l1.07-3.292a1 1 0 00-.364-1.118L2.98 8.72c-.783-.57-.38-1.81.588-1.81h3.461a1 1 0 00.951-.69l1.07-3.292z"/></svg>
                <svg class="star" fill="currentColor" viewBox="0 0 20 20"><path d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.07 3.292a1 1 0 00.95.69h3.462c.969 0 1.371 1.24.588 1.81l-2.8 2.034a1 1 0 00-.364 1.118l1.07 3.292c.3.921-.755 1.688-1.54 1.118l-2.8-2.034a1 1 0 00-1.175 0l-2.8 2.034c-.784.57-1.838-.197-1.539-1.118l1.07-3.292a1 1 0 00-.364-1.118L2.98 8.72c-.783-.57-.38-1.81.588-1.81h3.461a1 1 0 00.951-.69l1.07-3.292z"/></svg>
                <svg class="star" fill="currentColor" viewBox="0 0 20 20"><path d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.07 3.292a1 1 0 00.95.69h3.462c.969 0 1.371 1.24.588 1.81l-2.8 2.034a1 1 0 00-.364 1.118l1.07 3.292c.3.921-.755 1.688-1.54 1.118l-2.8-2.034a1 1 0 00-1.175 0l-2.8 2.034c-.784.57-1.838-.197-1.539-1.118l1.07-3.292a1 1 0 00-.364-1.118L2.98 8.72c-.783-.57-.38-1.81.588-1.81h3.461a1 1 0 00.951-.69l1.07-3.292z"/></svg>
                <svg class="star" fill="currentColor" viewBox="0 0 20 20"><path d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.07 3.292a1 1 0 00.95.69h3.462c.969 0 1.371 1.24.588 1.81l-2.8 2.034a1 1 0 00-.364 1.118l1.07 3.292c.3.921-.755 1.688-1.54 1.118l-2.8-2.034a1 1 0 00-1.175 0l-2.8 2.034c-.784.57-1.838-.197-1.539-1.118l1.07-3.292a1 1 0 00-.364-1.118L2.98 8.72c-.783-.57-.38-1.81.588-1.81h3.461a1 1 0 00.951-.69l1.07-3.292z"/></svg>
            </div>

            <blockquote class="testimonial-quote">
                "Collaboration professionnelle et efficace. Soufiane comprend rapidement les besoins techniques et propose des solutions adaptées. Son expertise Laravel et React est remarquable. Délais respectés."
            </blockquote>

            <div class="testimonial-author">
                <div class="author-avatar">
                    <span>TB</span>
                </div>
                <div class="author-info">
                    <div class="author-name">Thomas B.</div>
                    <div class="author-role">CTO, Startup SaaS</div>
                </div>
            </div>

            <div class="testimonial-project">
                Projet: Application SaaS B2B
            </div>
        </div>

        <!-- Testimonial 3 -->
        <div class="testimonial-card">
            <div class="testimonial-rating">
                <svg class="star" fill="currentColor" viewBox="0 0 20 20"><path d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.07 3.292a1 1 0 00.95.69h3.462c.969 0 1.371 1.24.588 1.81l-2.8 2.034a1 1 0 00-.364 1.118l1.07 3.292c.3.921-.755 1.688-1.54 1.118l-2.8-2.034a1 1 0 00-1.175 0l-2.8 2.034c-.784.57-1.838-.197-1.539-1.118l1.07-3.292a1 1 0 00-.364-1.118L2.98 8.72c-.783-.57-.38-1.81.588-1.81h3.461a1 1 0 00.951-.69l1.07-3.292z"/></svg>
                <svg class="star" fill="currentColor" viewBox="0 0 20 20"><path d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.07 3.292a1 1 0 00.95.69h3.462c.969 0 1.371 1.24.588 1.81l-2.8 2.034a1 1 0 00-.364 1.118l1.07 3.292c.3.921-.755 1.688-1.54 1.118l-2.8-2.034a1 1 0 00-1.175 0l-2.8 2.034c-.784.57-1.838-.197-1.539-1.118l1.07-3.292a1 1 0 00-.364-1.118L2.98 8.72c-.783-.57-.38-1.81.588-1.81h3.461a1 1 0 00.951-.69l1.07-3.292z"/></svg>
                <svg class="star" fill="currentColor" viewBox="0 0 20 20"><path d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.07 3.292a1 1 0 00.95.69h3.462c.969 0 1.371 1.24.588 1.81l-2.8 2.034a1 1 0 00-.364 1.118l1.07 3.292c.3.921-.755 1.688-1.54 1.118l-2.8-2.034a1 1 0 00-1.175 0l-2.8 2.034c-.784.57-1.838-.197-1.539-1.118l1.07-3.292a1 1 0 00-.364-1.118L2.98 8.72c-.783-.57-.38-1.81.588-1.81h3.461a1 1 0 00.951-.69l1.07-3.292z"/></svg>
                <svg class="star" fill="currentColor" viewBox="0 0 20 20"><path d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.07 3.292a1 1 0 00.95.69h3.462c.969 0 1.371 1.24.588 1.81l-2.8 2.034a1 1 0 00-.364 1.118l1.07 3.292c.3.921-.755 1.688-1.54 1.118l-2.8-2.034a1 1 0 00-1.175 0l-2.8 2.034c-.784.57-1.838-.197-1.539-1.118l1.07-3.292a1 1 0 00-.364-1.118L2.98 8.72c-.783-.57-.38-1.81.588-1.81h3.461a1 1 0 00.951-.69l1.07-3.292z"/></svg>
                <svg class="star" fill="currentColor" viewBox="0 0 20 20"><path d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.07 3.292a1 1 0 00.95.69h3.462c.969 0 1.371 1.24.588 1.81l-2.8 2.034a1 1 0 00-.364 1.118l1.07 3.292c.3.921-.755 1.688-1.54 1.118l-2.8-2.034a1 1 0 00-1.175 0l-2.8 2.034c-.784.57-1.838-.197-1.539-1.118l1.07-3.292a1 1 0 00-.364-1.118L2.98 8.72c-.783-.57-.38-1.81.588-1.81h3.461a1 1 0 00.951-.69l1.07-3.292z"/></svg>
                <svg class="star" fill="currentColor" viewBox="0 0 20 20"><path d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.07 3.292a1 1 0 00.95.69h3.462c.969 0 1.371 1.24.588 1.81l-2.8 2.034a1 1 0 00-.364 1.118l1.07 3.292c.3.921-.755 1.688-1.54 1.118l-2.8-2.034a1 1 0 00-1.175 0l-2.8 2.034c-.784.57-1.838-.197-1.539-1.118l1.07-3.292a1 1 0 00-.364-1.118L2.98 8.72c-.783-.57-.38-1.81.588-1.81h3.461a1 1 0 00.951-.69l1.07-3.292z"/></svg>
            </div>

            <blockquote class="testimonial-quote">
                "Très réactif et à l'écoute. Soufiane a automatisé plusieurs processus pour mon entreprise, me faisant gagner des heures chaque semaine. Le ROI est excellent. Je recommande vivement."
            </blockquote>

            <div class="testimonial-author">
                <div class="author-avatar">
                    <span>AK</span>
                </div>
                <div class="author-info">
                    <div class="author-name">Ahmed K.</div>
                    <div class="author-role">Entrepreneur</div>
                </div>
            </div>

            <div class="testimonial-project">
                Projet: Automatisation Business
            </div>
        </div>
    </div>
</div>

@push('styles')
<style>
    .testimonials-section {
        margin: 80px 0;
    }

    .testimonials-header {
        text-align: center;
        margin-bottom: 60px;
    }
    .testimonials-header .code-header-line {
        display: inline-flex;
        align-items: center;
        gap: 16px;
        margin-bottom: 16px;
        font-family: 'JetBrains Mono', monospace;
    }
    .testimonials-header .line-number {
        color: #444;
        font-size: 14px;
    }
    .testimonials-header .code-comment {
        color: #6a9955;
        font-size: 14px;
    }
    .testimonials-title {
        font-size: clamp(2rem, 4vw, 2.5rem);
        font-weight: 700;
        color: #fff;
        margin-bottom: 12px;
    }
    .testimonials-subtitle {
        color: #888;
        font-size: 1.1rem;
    }

    .testimonials-grid {
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(320px, 1fr));
        gap: 30px;
        max-width: 1400px;
        margin: 0 auto;
        perspective: 1000px;
    }

    @media (max-width: 768px) {
        .testimonials-grid {
            grid-template-columns: 1fr;
            gap: 20px;
        }
    }

    .testimonial-card {
        background: linear-gradient(135deg, rgba(17,17,17,0.95) 0%, rgba(13,13,13,1) 100%);
        border: 1px solid #1a1a1a;
        border-radius: 20px;
        padding: 32px;
        transition: all 0.5s cubic-bezier(0.175, 0.885, 0.32, 1.275);
        display: flex;
        flex-direction: column;
        position: relative;
        overflow: hidden;
        transform-style: preserve-3d;
        opacity: 0;
        transform: translateY(40px);
    }

    @media (max-width: 768px) {
        .testimonial-card {
            padding: 24px;
            border-radius: 16px;
        }
    }

    @media (max-width: 480px) {
        .testimonial-card {
            padding: 20px;
            border-radius: 12px;
        }
    }

    /* Animated gradient border */
    .testimonial-card::before {
        content: '';
        position: absolute;
        inset: -1px;
        background: linear-gradient(135deg,
            rgba(255,85,0,0.4) 0%,
            transparent 40%,
            transparent 60%,
            rgba(86,156,214,0.3) 100%
        );
        border-radius: 21px;
        z-index: -1;
        opacity: 0;
        transition: opacity 0.4s ease;
    }

    /* Shine sweep effect */
    .testimonial-card::after {
        content: '';
        position: absolute;
        top: -50%;
        left: -100%;
        width: 200%;
        height: 200%;
        background: linear-gradient(
            45deg,
            transparent 30%,
            rgba(255,255,255,0.02) 50%,
            transparent 70%
        );
        transform: rotate(45deg);
        transition: transform 0.8s ease;
    }

    .testimonial-card:hover {
        transform: translateY(-10px) rotateX(3deg) rotateY(-2deg);
        border-color: rgba(255,77,0,0.4);
        box-shadow:
            0 30px 60px rgba(0,0,0,0.5),
            0 0 50px rgba(255,77,0,0.15),
            inset 0 1px 0 rgba(255,255,255,0.05);
    }

    .testimonial-card:hover::before {
        opacity: 1;
    }

    .testimonial-card:hover::after {
        transform: rotate(45deg) translate(80%, 80%);
    }

    .testimonial-rating {
        display: flex;
        gap: 4px;
        margin-bottom: 20px;
    }
    .testimonial-rating .star {
        width: 18px;
        height: 18px;
        color: #ff4d00;
        filter: drop-shadow(0 0 4px rgba(255,85,0,0.4));
        transition: all 0.3s ease;
    }

    @media (max-width: 480px) {
        .testimonial-rating .star {
            width: 16px;
            height: 16px;
        }
    }

    .testimonial-card:hover .testimonial-rating .star {
        filter: drop-shadow(0 0 8px rgba(255,85,0,0.6));
        animation: starPulse 0.6s ease forwards;
    }

    .testimonial-card:hover .testimonial-rating .star:nth-child(1) { animation-delay: 0s; }
    .testimonial-card:hover .testimonial-rating .star:nth-child(2) { animation-delay: 0.05s; }
    .testimonial-card:hover .testimonial-rating .star:nth-child(3) { animation-delay: 0.1s; }
    .testimonial-card:hover .testimonial-rating .star:nth-child(4) { animation-delay: 0.15s; }
    .testimonial-card:hover .testimonial-rating .star:nth-child(5) { animation-delay: 0.2s; }

    @keyframes starPulse {
        0%, 100% { transform: scale(1); }
        50% { transform: scale(1.3); }
    }

    .testimonial-quote {
        font-size: 15px;
        line-height: 1.7;
        color: #d4d4d4;
        font-style: italic;
        margin: 0 0 24px 0;
        flex-grow: 1;
        position: relative;
        padding-left: 20px;
        transition: color 0.3s ease;
    }

    .testimonial-card:hover .testimonial-quote {
        color: #e4e4e4;
    }

    .testimonial-quote::before {
        content: '"';
        position: absolute;
        left: 0;
        top: -10px;
        font-size: 60px;
        color: #ff4d00;
        opacity: 0.3;
        font-family: Georgia, serif;
        line-height: 1;
        transition: all 0.4s ease;
    }

    .testimonial-card:hover .testimonial-quote::before {
        opacity: 0.6;
        text-shadow: 0 0 20px rgba(255,85,0,0.5);
        transform: scale(1.1);
    }

    .testimonial-author {
        display: flex;
        align-items: center;
        gap: 16px;
        margin-bottom: 16px;
        padding-top: 20px;
        border-top: 1px solid rgba(255,255,255,0.05);
    }

    .author-avatar {
        width: 50px;
        height: 50px;
        background: linear-gradient(135deg, #ff4d00, #ff6a2a);
        border-radius: 50%;
        display: flex;
        align-items: center;
        justify-content: center;
        font-weight: 700;
        color: #fff;
        font-size: 18px;
        flex-shrink: 0;
        transition: all 0.4s ease;
        position: relative;
    }

    @media (max-width: 480px) {
        .author-avatar {
            width: 42px;
            height: 42px;
            font-size: 15px;
        }
    }

    /* Avatar glow */
    .author-avatar::after {
        content: '';
        position: absolute;
        inset: -4px;
        border-radius: 50%;
        background: radial-gradient(circle, rgba(255,85,0,0.3) 0%, transparent 70%);
        opacity: 0;
        transition: opacity 0.4s ease;
    }

    .testimonial-card:hover .author-avatar {
        transform: scale(1.1) rotate(5deg);
        box-shadow: 0 0 30px rgba(255,85,0,0.5);
    }

    .testimonial-card:hover .author-avatar::after {
        opacity: 1;
        animation: avatarPulse 2s ease-in-out infinite;
    }

    @keyframes avatarPulse {
        0%, 100% { transform: scale(1); opacity: 0.5; }
        50% { transform: scale(1.3); opacity: 0; }
    }

    .author-info {
        flex-grow: 1;
    }
    .author-name {
        font-weight: 600;
        color: #fff;
        margin-bottom: 4px;
        transition: all 0.3s ease;
    }

    .testimonial-card:hover .author-name {
        color: #ff4d00;
        text-shadow: 0 0 15px rgba(255,85,0,0.3);
    }

    .author-role {
        font-size: 13px;
        color: #888;
        transition: color 0.3s ease;
    }

    .testimonial-card:hover .author-role {
        color: #aaa;
    }

    .testimonial-project {
        font-size: 12px;
        color: #666;
        font-style: italic;
        padding: 10px 14px;
        background: rgba(255,255,255,0.02);
        border-radius: 8px;
        border-left: 2px solid #ff4d00;
        transition: all 0.3s ease;
    }

    .testimonial-card:hover .testimonial-project {
        background: rgba(255,85,0,0.05);
        border-left-width: 4px;
        color: #888;
    }

    /* Animation on scroll */
    .testimonial-card.animate-in {
        opacity: 1;
        transform: translateY(0);
    }
</style>
@endpush

@push('scripts')
<script>
// Animate testimonial cards on scroll
document.addEventListener('DOMContentLoaded', () => {
    const cards = document.querySelectorAll('.testimonial-card');

    if (window.gsap) {
        cards.forEach((card, i) => {
            gsap.set(card, { opacity: 0, y: 50, rotationY: -10 });

            gsap.to(card, {
                scrollTrigger: {
                    trigger: card,
                    start: 'top 85%',
                    toggleActions: 'play none none reverse'
                },
                opacity: 1,
                y: 0,
                rotationY: 0,
                duration: 0.8,
                delay: i * 0.15,
                ease: 'back.out(1.5)'
            });
        });
    } else {
        // Fallback with Intersection Observer
        const observer = new IntersectionObserver((entries) => {
            entries.forEach((entry, i) => {
                if (entry.isIntersecting) {
                    setTimeout(() => {
                        entry.target.classList.add('animate-in');
                    }, i * 150);
                }
            });
        }, { threshold: 0.1 });

        cards.forEach(card => observer.observe(card));
    }
});
</script>
@endpush
