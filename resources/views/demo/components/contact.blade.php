@props([
    'title' => 'Contactez-nous',
    'subtitle' => 'Nous sommes à votre écoute pour répondre à toutes vos questions',
    'phone' => '01 23 45 67 89',
    'email' => 'contact@demo.fr',
    'address' => 'Paris, France',
    'hours' => 'Lun - Sam: 9h - 19h'
])

<section class="demo-section demo-contact" id="contact">
    <div class="demo-container">
        <h2 class="demo-section-title">{{ $title }}</h2>
        <p class="demo-section-subtitle">{{ $subtitle }}</p>

        <div class="contact-grid">
            <!-- Contact Info -->
            <div class="contact-info">
                <div class="contact-info-item">
                    <div class="contact-icon">
                        <svg width="24" height="24" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 5a2 2 0 012-2h3.28a1 1 0 01.948.684l1.498 4.493a1 1 0 01-.502 1.21l-2.257 1.13a11.042 11.042 0 005.516 5.516l1.13-2.257a1 1 0 011.21-.502l4.493 1.498a1 1 0 01.684.949V19a2 2 0 01-2 2h-1C9.716 21 3 14.284 3 6V5z"/>
                        </svg>
                    </div>
                    <div>
                        <h4>Téléphone</h4>
                        <p>{{ $phone }}</p>
                    </div>
                </div>

                <div class="contact-info-item">
                    <div class="contact-icon">
                        <svg width="24" height="24" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"/>
                        </svg>
                    </div>
                    <div>
                        <h4>Email</h4>
                        <p>{{ $email }}</p>
                    </div>
                </div>

                <div class="contact-info-item">
                    <div class="contact-icon">
                        <svg width="24" height="24" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z"/>
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z"/>
                        </svg>
                    </div>
                    <div>
                        <h4>Adresse</h4>
                        <p>{{ $address }}</p>
                    </div>
                </div>

                <div class="contact-info-item">
                    <div class="contact-icon">
                        <svg width="24" height="24" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"/>
                        </svg>
                    </div>
                    <div>
                        <h4>Horaires</h4>
                        <p>{{ $hours }}</p>
                    </div>
                </div>
            </div>

            <!-- Contact Form -->
            <div class="contact-form-wrapper">
                <form class="contact-form" onsubmit="handleDemoSubmit(event)">
                    <div class="form-row">
                        <div class="form-group">
                            <label for="name">Nom complet</label>
                            <input type="text" id="name" name="name" placeholder="Jean Dupont" required>
                        </div>
                        <div class="form-group">
                            <label for="email">Email</label>
                            <input type="email" id="email" name="email" placeholder="jean@example.com" required>
                        </div>
                    </div>

                    <div class="form-group">
                        <label for="phone">Téléphone</label>
                        <input type="tel" id="phone" name="phone" placeholder="06 12 34 56 78">
                    </div>

                    <div class="form-group">
                        <label for="subject">Sujet</label>
                        <select id="subject" name="subject" required>
                            <option value="">Sélectionnez un sujet</option>
                            <option value="devis">Demande de devis</option>
                            <option value="info">Demande d'informations</option>
                            <option value="rdv">Prise de rendez-vous</option>
                            <option value="autre">Autre</option>
                        </select>
                    </div>

                    <div class="form-group">
                        <label for="message">Message</label>
                        <textarea id="message" name="message" rows="5" placeholder="Décrivez votre demande..." required></textarea>
                    </div>

                    <button type="submit" class="btn-primary contact-submit">
                        Envoyer le message
                        <svg width="20" height="20" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 19l9 2-9-18-9 18 9-2zm0 0v-8"/>
                        </svg>
                    </button>
                </form>
            </div>
        </div>
    </div>
</section>

<style>
    .demo-contact {
        background: var(--demo-bg-card);
    }

    .contact-grid {
        display: grid;
        grid-template-columns: 1fr 1.5fr;
        gap: 4rem;
        align-items: start;
    }

    .contact-info {
        display: flex;
        flex-direction: column;
        gap: 1.5rem;
    }

    .contact-info-item {
        display: flex;
        align-items: flex-start;
        gap: 1rem;
        padding: 1.5rem;
        background: var(--demo-bg);
        border-radius: 12px;
        border: 1px solid var(--demo-border);
        transition: all 0.3s ease;
    }

    .contact-info-item:hover {
        border-color: var(--demo-accent);
        transform: translateX(10px);
    }

    .contact-icon {
        width: 50px;
        height: 50px;
        background: rgba(var(--demo-accent-rgb, 220, 38, 38), 0.1);
        border-radius: 12px;
        display: flex;
        align-items: center;
        justify-content: center;
        color: var(--demo-accent);
        flex-shrink: 0;
    }

    .contact-info-item h4 {
        font-size: 1rem;
        font-weight: 600;
        color: var(--demo-text);
        margin-bottom: 0.25rem;
    }

    .contact-info-item p {
        color: var(--demo-text-muted);
        font-size: 0.95rem;
    }

    .contact-form-wrapper {
        background: var(--demo-bg);
        border-radius: 20px;
        padding: 2.5rem;
        border: 1px solid var(--demo-border);
    }

    .contact-form {
        display: flex;
        flex-direction: column;
        gap: 1.5rem;
    }

    .form-row {
        display: grid;
        grid-template-columns: 1fr 1fr;
        gap: 1.5rem;
    }

    .form-group {
        display: flex;
        flex-direction: column;
        gap: 0.5rem;
    }

    .form-group label {
        font-size: 0.95rem;
        font-weight: 500;
        color: var(--demo-text);
    }

    .form-group input,
    .form-group select,
    .form-group textarea {
        padding: 1rem 1.25rem;
        background: var(--demo-bg-card);
        border: 1px solid var(--demo-border);
        border-radius: 10px;
        color: var(--demo-text);
        font-size: 1rem;
        font-family: inherit;
        transition: all 0.3s ease;
    }

    .form-group input:focus,
    .form-group select:focus,
    .form-group textarea:focus {
        outline: none;
        border-color: var(--demo-accent);
        box-shadow: 0 0 0 3px rgba(var(--demo-accent-rgb, 220, 38, 38), 0.1);
    }

    .form-group input::placeholder,
    .form-group textarea::placeholder {
        color: var(--demo-text-muted);
    }

    .form-group select {
        cursor: pointer;
    }

    .form-group textarea {
        resize: vertical;
        min-height: 120px;
    }

    .contact-submit {
        width: 100%;
        justify-content: center;
        padding: 1.25rem 2rem;
        font-size: 1.1rem;
    }

    @media (max-width: 1024px) {
        .contact-grid {
            grid-template-columns: 1fr;
            gap: 2rem;
        }

        .form-row {
            grid-template-columns: 1fr;
        }
    }
</style>

<script>
    function handleDemoSubmit(e) {
        e.preventDefault();
        const btn = e.target.querySelector('button[type="submit"]');
        const originalText = btn.innerHTML;

        btn.innerHTML = `
            <svg class="animate-spin" width="20" height="20" fill="none" viewBox="0 0 24 24">
                <circle cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4" opacity="0.25"/>
                <path fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4z"/>
            </svg>
            Envoi en cours...
        `;
        btn.disabled = true;

        setTimeout(() => {
            btn.innerHTML = `
                <svg width="20" height="20" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/>
                </svg>
                Message envoyé !
            `;
            btn.style.background = '#10b981';

            setTimeout(() => {
                btn.innerHTML = originalText;
                btn.style.background = '';
                btn.disabled = false;
                e.target.reset();
            }, 2000);
        }, 1500);
    }
</script>
