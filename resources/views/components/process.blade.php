<style>
    /* ========================================
       PROCESS COMPONENT STYLES
    ======================================== */
    .process-section {
        --c-accent: #ff4d00;
        --c-muted: #666;
    }

    .process-timeline {
        position: relative;
        max-width: 1000px;
        margin: 0 auto;
    }

    /* Vertical Line */
    .process-timeline::before {
        content: '';
        position: absolute;
        left: 50%;
        top: 0;
        bottom: 0;
        width: 2px;
        background: linear-gradient(to bottom, var(--c-accent), #222);
        transform: translateX(-50%);
    }

    @media (max-width: 768px) {
        .process-timeline::before {
            left: 20px;
        }
    }

    /* Process Step */
    .process-step {
        position: relative;
        margin-bottom: 80px;
        display: grid;
        grid-template-columns: 1fr 1fr;
        gap: 60px;
        align-items: center;
    }

    @media (max-width: 768px) {
        .process-step {
            grid-template-columns: 1fr;
            padding-left: 60px;
            gap: 0;
            margin-bottom: 50px;
        }
    }

    @media (max-width: 480px) {
        .process-step {
            padding-left: 50px;
            margin-bottom: 40px;
        }
    }

    .process-step:nth-child(even) .process-content {
        order: -1;
    }

    @media (max-width: 768px) {
        .process-step:nth-child(even) .process-content {
            order: 0;
        }
    }

    /* Process Number/Icon */
    .process-number {
        position: absolute;
        left: 50%;
        top: 0;
        transform: translateX(-50%);
        width: 60px;
        height: 60px;
        background: #0a0a0a;
        border: 3px solid var(--c-accent);
        border-radius: 50%;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 1.5rem;
        font-weight: 700;
        color: var(--c-accent);
        z-index: 2;
    }

    @media (max-width: 768px) {
        .process-number {
            left: 20px;
            width: 44px;
            height: 44px;
            font-size: 1.1rem;
            border-width: 2px;
        }
    }

    @media (max-width: 480px) {
        .process-number {
            width: 38px;
            height: 38px;
            font-size: 1rem;
        }
    }

    /* Process Content */
    .process-content {
        background: #111;
        border: 1px solid #1a1a1a;
        border-radius: 12px;
        padding: 32px;
        transition: all 0.3s ease;
    }

    @media (max-width: 768px) {
        .process-content {
            padding: 24px;
        }
    }

    @media (max-width: 480px) {
        .process-content {
            padding: 18px;
            border-radius: 10px;
        }
    }

    .process-content:hover {
        transform: translateY(-4px);
        border-color: #2a2a2a;
        box-shadow: 0 20px 40px rgba(0,0,0,0.3);
    }

    .process-header {
        display: flex;
        justify-content: space-between;
        align-items: flex-start;
        margin-bottom: 16px;
        flex-wrap: wrap;
        gap: 12px;
    }

    .process-title {
        font-size: 1.5rem;
        font-weight: 700;
        color: #fff;
    }

    @media (max-width: 768px) {
        .process-title {
            font-size: 1.25rem;
        }
    }

    @media (max-width: 480px) {
        .process-title {
            font-size: 1.1rem;
        }
    }

    .process-duration {
        background: rgba(255,77,0,0.1);
        color: var(--c-accent);
        padding: 6px 14px;
        border-radius: 6px;
        font-size: 0.85rem;
        font-weight: 600;
        white-space: nowrap;
    }

    .process-description {
        color: var(--c-muted);
        line-height: 1.7;
        margin-bottom: 20px;
    }

    .process-details {
        margin-top: 20px;
    }

    .process-details h4 {
        font-size: 0.95rem;
        font-weight: 600;
        color: var(--c-accent);
        margin-bottom: 12px;
        text-transform: uppercase;
        letter-spacing: 0.5px;
    }

    .process-details ul {
        list-style: none;
        padding: 0;
    }

    .process-details li {
        padding-left: 24px;
        position: relative;
        margin-bottom: 8px;
        color: var(--c-muted);
        font-size: 0.9rem;
    }

    .process-details li::before {
        content: '✓';
        position: absolute;
        left: 0;
        color: var(--c-accent);
        font-weight: bold;
    }

    /* Process Icon */
    .process-icon {
        font-size: 2.5rem;
        margin-bottom: 12px;
    }

    /* Empty side for alternating layout */
    .process-empty {
        display: block;
    }

    @media (max-width: 768px) {
        .process-empty {
            display: none;
        }
    }
</style>

<div class="process-section">
    <div class="process-timeline">
        <!-- Step 1: Découverte -->
        <div class="process-step">
            <div class="process-number">1</div>
            <div class="process-content">
                <div class="process-icon">🔍</div>
                <div class="process-header">
                    <h3 class="process-title">Découverte</h3>
                </div>
                <p class="process-description">
                    Nous commençons par un échange par email, WhatsApp ou appel téléphonique pour comprendre vos objectifs business et identifier vos besoins techniques précis.
                </p>
                <div class="process-details">
                    <h4>Livrables</h4>
                    <ul>
                        <li>Notes d'échange détaillées</li>
                        <li>Analyse des besoins</li>
                        <li>Recommandations préliminaires</li>
                    </ul>
                </div>
            </div>
            <div class="process-empty"></div>
        </div>

        <!-- Step 2: Proposition -->
        <div class="process-step">
            <div class="process-number">2</div>
            <div class="process-empty"></div>
            <div class="process-content">
                <div class="process-icon">📋</div>
                <div class="process-header">
                    <h3 class="process-title">Proposition</h3>
                </div>
                <p class="process-description">
                    Je prépare une proposition détaillée avec devis, planning prévisionnel et spécifications techniques.
                </p>
                <div class="process-details">
                    <h4>Livrables</h4>
                    <ul>
                        <li>Devis détaillé et transparent</li>
                        <li>Planning avec jalons</li>
                        <li>Specs techniques</li>
                        <li>Wireframes si nécessaire</li>
                    </ul>
                </div>
            </div>
        </div>

        <!-- Step 3: Lancement -->
        <div class="process-step">
            <div class="process-number">3</div>
            <div class="process-content">
                <div class="process-icon">🚀</div>
                <div class="process-header">
                    <h3 class="process-title">Lancement</h3>
                </div>
                <p class="process-description">
                    Signature du contrat, réception de l'acompte (50%) et setup de l'environnement de développement.
                </p>
                <div class="process-details">
                    <h4>Livrables</h4>
                    <ul>
                        <li>Environnement de staging configuré</li>
                        <li>Dépôt Git initialisé</li>
                        <li>Accès collaboratifs fournis</li>
                    </ul>
                </div>
            </div>
            <div class="process-empty"></div>
        </div>

        <!-- Step 4: Développement -->
        <div class="process-step">
            <div class="process-number">4</div>
            <div class="process-empty"></div>
            <div class="process-content">
                <div class="process-icon">⚙️</div>
                <div class="process-header">
                    <h3 class="process-title">Développement</h3>
                </div>
                <p class="process-description">
                    Développement itératif avec sprints, points réguliers et démos de fonctionnalités pour feedback continu.
                </p>
                <div class="process-details">
                    <h4>Livrables</h4>
                    <ul>
                        <li>Application fonctionnelle</li>
                        <li>Code propre et documenté</li>
                        <li>Tests automatisés</li>
                        <li>Démos régulières</li>
                    </ul>
                </div>
            </div>
        </div>

        <!-- Step 5: Livraison -->
        <div class="process-step">
            <div class="process-number">5</div>
            <div class="process-content">
                <div class="process-icon">✅</div>
                <div class="process-header">
                    <h3 class="process-title">Livraison</h3>
                </div>
                <p class="process-description">
                    Tests finaux, formation complète, documentation et mise en production. Paiement du solde (50%) après validation.
                </p>
                <div class="process-details">
                    <h4>Livrables</h4>
                    <ul>
                        <li>Site/application en ligne</li>
                        <li>Documentation utilisateur</li>
                        <li>Session de formation</li>
                        <li>Code source complet</li>
                    </ul>
                </div>
            </div>
            <div class="process-empty"></div>
        </div>

        <!-- Step 6: Support -->
        <div class="process-step">
            <div class="process-number">6</div>
            <div class="process-empty"></div>
            <div class="process-content">
                <div class="process-icon">🛟</div>
                <div class="process-header">
                    <h3 class="process-title">Support</h3>
                </div>
                <p class="process-description">
                    30 jours de corrections gratuites post-livraison. Maintenance optionnelle disponible pour assurer la pérennité.
                </p>
                <div class="process-details">
                    <h4>Livrables</h4>
                    <ul>
                        <li>Corrections de bugs incluses</li>
                        <li>Support technique</li>
                        <li>Évolutions futures sur devis</li>
                        <li>Maintenance optionnelle</li>
                    </ul>
                </div>
            </div>
        </div>
    </div>
</div>
