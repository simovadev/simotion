@extends('layouts.app')

@section('title', 'À Propos - Notre Agence | Simova Dev')
@section('description', 'Simova Dev, agence de développement web passionnée. Découvrez notre parcours, nos valeurs et notre philosophie de travail.')

@push('styles')
<style>
    /* ========================================
       ABOUT PAGE STYLES
    ======================================== */
    :root {
        --c-accent: #ff4d00;
        --c-text: #d4d4d4;
        --c-muted: #666;
    }

    /* Hero */
    .about-hero {
        padding: 140px 0 80px;
        background: linear-gradient(180deg, rgba(255,77,0,0.03) 0%, transparent 100%);
    }

    .about-hero-grid {
        display: grid;
        grid-template-columns: 1fr;
        gap: 60px;
        align-items: center;
    }

    @media (max-width: 900px) {
        .about-hero-grid {
            grid-template-columns: 1fr;
            text-align: center;
        }
    }

    .about-hero h1 {
        font-size: clamp(2.5rem, 5vw, 3.5rem);
        font-weight: 700;
        margin-bottom: 12px;
        line-height: 1.2;
    }

    .about-hero .tagline {
        font-size: 1.4rem;
        color: var(--c-accent);
        margin-bottom: 20px;
        font-weight: 600;
    }

    .about-hero .subtitle {
        font-size: 1.1rem;
        color: var(--c-muted);
        line-height: 1.7;
        margin-bottom: 32px;
    }

    .hero-badges {
        display: flex;
        flex-wrap: wrap;
        gap: 12px;
        margin-bottom: 32px;
    }

    @media (max-width: 900px) {
        .hero-badges {
            justify-content: center;
        }
    }

    .hero-badge {
        background: rgba(255,255,255,0.05);
        border: 1px solid #2a2a2a;
        padding: 8px 16px;
        border-radius: 20px;
        font-size: 0.85rem;
        display: flex;
        align-items: center;
        gap: 8px;
    }

    .hero-badge svg {
        width: 16px;
        height: 16px;
        color: var(--c-accent);
    }

    /* Section */
    section {
        padding: 80px 0;
    }

    .section-title {
        font-size: 2rem;
        font-weight: 700;
        margin-bottom: 40px;
        position: relative;
        padding-left: 20px;
    }

    .section-title::before {
        content: '';
        position: absolute;
        left: 0;
        top: 0;
        bottom: 0;
        width: 5px;
        background: var(--c-accent);
        border-radius: 3px;
    }

    /* Story */
    .story-content {
        max-width: 800px;
        margin: 0 auto;
    }

    .story-section {
        background: #111;
        border: 1px solid #1a1a1a;
        border-radius: 12px;
        padding: 36px;
        margin-bottom: 32px;
    }

    .story-section h3 {
        font-size: 1.5rem;
        font-weight: 600;
        margin-bottom: 16px;
        color: var(--c-accent);
    }

    .story-section h4 {
        font-size: 1.1rem;
        font-weight: 600;
        margin-bottom: 12px;
        margin-top: 20px;
    }

    .story-section p {
        color: var(--c-muted);
        line-height: 1.8;
        margin-bottom: 16px;
    }

    .story-section ul {
        list-style: none;
        padding: 0;
        margin-top: 12px;
    }

    .story-section li {
        padding-left: 24px;
        position: relative;
        margin-bottom: 8px;
        color: var(--c-muted);
    }

    .story-section li::before {
        content: '▹';
        position: absolute;
        left: 0;
        color: var(--c-accent);
        font-weight: bold;
    }

    /* Values */
    .values-grid {
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(280px, 1fr));
        gap: 24px;
    }

    .value-card {
        background: #111;
        border: 1px solid #1a1a1a;
        border-radius: 12px;
        padding: 32px;
        transition: all 0.3s ease;
    }

    .value-card:hover {
        transform: translateY(-4px);
        border-color: var(--c-accent);
        box-shadow: 0 20px 40px rgba(0,0,0,0.3);
    }

    .value-icon {
        width: 52px;
        height: 52px;
        background: rgba(255,77,0,0.1);
        border-radius: 12px;
        display: flex;
        align-items: center;
        justify-content: center;
        margin-bottom: 20px;
        font-size: 26px;
    }

    .value-card h3 {
        font-size: 1.2rem;
        font-weight: 600;
        margin-bottom: 12px;
    }

    .value-card p {
        color: var(--c-muted);
        line-height: 1.7;
        font-size: 0.95rem;
    }

    /* Skills */
    .skills-tabs {
        display: flex;
        flex-wrap: wrap;
        gap: 12px;
        margin-bottom: 32px;
        justify-content: center;
    }

    .skill-tab {
        background: rgba(255,255,255,0.05);
        border: 1px solid #2a2a2a;
        padding: 10px 24px;
        border-radius: 8px;
        cursor: pointer;
        transition: all 0.3s ease;
        font-weight: 500;
    }

    .skill-tab:hover,
    .skill-tab.active {
        background: rgba(255,77,0,0.1);
        border-color: var(--c-accent);
        color: var(--c-accent);
    }

    .skills-content {
        display: none;
    }

    .skills-content.active {
        display: block;
    }

    .skill-item {
        margin-bottom: 24px;
    }

    .skill-header {
        display: flex;
        justify-content: space-between;
        align-items: center;
        margin-bottom: 8px;
    }

    .skill-name {
        font-weight: 600;
    }

    .skill-level {
        color: var(--c-accent);
        font-weight: 600;
        font-size: 0.9rem;
    }

    .skill-bar {
        height: 8px;
        background: #1a1a1a;
        border-radius: 4px;
        overflow: hidden;
    }

    .skill-progress {
        height: 100%;
        background: linear-gradient(90deg, var(--c-accent) 0%, #ff6a2a 100%);
        border-radius: 4px;
        transition: width 1s ease;
    }

    /* Work Together */
    .work-grid {
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
        gap: 24px;
    }

    .work-card {
        background: #111;
        border: 1px solid #1a1a1a;
        border-radius: 12px;
        padding: 28px;
        text-align: center;
    }

    .work-card h4 {
        font-weight: 600;
        margin-bottom: 8px;
    }

    .work-card p {
        color: var(--c-muted);
        font-size: 0.9rem;
    }

    /* CTAs */
    .about-ctas {
        display: flex;
        flex-wrap: wrap;
        gap: 16px;
        justify-content: center;
        padding: 60px 0;
    }

    @media (max-width: 900px) {
        .about-ctas {
            flex-direction: column;
            align-items: stretch;
        }
    }

    /* Interests */
    .interests-list {
        display: flex;
        flex-wrap: wrap;
        gap: 12px;
        justify-content: center;
    }

    .interest-tag {
        background: rgba(255,255,255,0.05);
        border: 1px solid #2a2a2a;
        padding: 12px 20px;
        border-radius: 20px;
        font-size: 0.95rem;
    }
</style>
@endpush

@section('content')

<!-- Hero -->
<section class="about-hero">
    <div class="max-w-7xl mx-auto px-6">
        <div class="about-hero-grid">
            <div style="text-align: center;">
                <h1>Simova Dev</h1>
                <p class="tagline">Agence de Développement Web</p>
                <p class="subtitle">
                    Passionnés par le code et l'innovation, nous transformons vos idées en applications web performantes. Notre expertise technique combinée à une vision business nous permet de comprendre vos besoins au-delà de la simple technique.
                </p>
                <div class="hero-badges">
                    <span class="hero-badge">
                        <svg fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z"/><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z"/></svg>
                        Basée en France
                    </span>
                    <span class="hero-badge">
                        <svg fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                        Réponse &lt; 24h
                    </span>
                    <span class="hero-badge">
                        <svg fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 5h12M9 3v2m1.048 9.5A18.022 18.022 0 016.412 9m6.088 9h7M11 21l5-10 5 10M12.751 5C11.783 10.77 8.07 15.61 3 18.129"/></svg>
                        Français / Anglais
                    </span>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Notre Histoire -->
<section style="background: #0a0a0a;">
    <div class="max-w-7xl mx-auto px-6">
        <h2 class="section-title">Notre Histoire</h2>
        <div class="story-content">
            <div class="story-section">
                <h3>Les Fondations (2019-2021)</h3>
                <p>
                    L'aventure Simova Dev a commencé par une formation technique solide. <strong>Le BTS SIO option SLAM</strong> nous a permis d'acquérir les fondamentaux du développement web professionnel.
                </p>
                <p>
                    Durant cette période, nous avons maîtrisé les bases de la programmation orientée objet, des bases de données et de l'architecture MVC. C'est là que s'est forgée notre passion pour créer des applications qui résolvent de vrais problèmes.
                </p>
                <h4>Compétences acquises:</h4>
                <ul>
                    <li>Programmation orientée objet (PHP, Java)</li>
                    <li>Bases de données relationnelles (SQL, MySQL)</li>
                    <li>Architecture MVC et design patterns</li>
                    <li>Méthodologies agiles et gestion de projet</li>
                </ul>
            </div>

            <div class="story-section">
                <h3>L'Expérience Terrain (2021-2023)</h3>
                <p>
                    Avant de créer l'agence, nous avons acquis une expérience précieuse dans le monde de l'entreprise. Cette période nous a appris l'essentiel:
                </p>
                <h4>Gestion & Relation Client</h4>
                <p>
                    Nous avons appris la gestion financière, la négociation et l'importance du service client. Ces compétences sont aujourd'hui au coeur de notre approche client.
                </p>
                <h4>Les Leçons de l'Entrepreneuriat</h4>
                <p>
                    Les expériences entrepreneuriales, y compris les échecs, nous ont enseigné des leçons inestimables sur la résilience, la gestion du risque et l'importance d'une stratégie solide.
                </p>
                <h4>Ce que nous en avons retenu:</h4>
                <ul>
                    <li><strong>Résilience:</strong> Se relever après un échec</li>
                    <li><strong>Vision business:</strong> Comprendre les besoins du marché</li>
                    <li><strong>Gestion:</strong> Finances, clients, opérations</li>
                    <li><strong>Humilité:</strong> Accepter ses erreurs et apprendre</li>
                </ul>
            </div>

            <div class="story-section">
                <h3>Naissance de Simova Dev (2023-Présent)</h3>
                <p>
                    Fin 2023, nous avons décidé de créer Simova Dev pour allier notre passion technique à notre expérience business.
                </p>
                <h4>Nos Premiers Projets</h4>
                <p>
                    Nous avons développé des projets innovants utilisant l'IA et les dernières technologies web. Notre expertise s'est rapidement consolidée autour de Laravel et React.
                </p>
                <h4>Notre Expertise</h4>
                <p>
                    Nous avons livré plusieurs projets d'envergure:
                </p>
                <ul>
                    <li><strong>Applications SaaS:</strong> Générateurs avec IA, agrégateurs</li>
                    <li><strong>E-commerce:</strong> Boutiques en ligne complètes</li>
                    <li><strong>Sites vitrines:</strong> Design moderne et performant</li>
                </ul>
                <h4>Aujourd'hui</h4>
                <p>
                    Nous combinons expertise technique et vision business pour créer des applications qui ne sont pas seulement belles, mais qui <strong>génèrent des résultats mesurables</strong>. Notre objectif: aider les entrepreneurs et entreprises à réussir grâce à la technologie.
                </p>
            </div>
        </div>
    </div>
</section>

<!-- Valeurs & Philosophie -->
<section>
    <div class="max-w-7xl mx-auto px-6">
        <h2 class="section-title">Nos Valeurs</h2>
        <div class="values-grid">
            <div class="value-card">
                <div class="value-icon">💪</div>
                <h3>Résilience</h3>
                <p>Nous avons appris de nos expériences. Chaque obstacle est une opportunité de grandir et de s'améliorer. La persévérance mène au succès.</p>
            </div>
            <div class="value-card">
                <div class="value-icon">🎯</div>
                <h3>Business + Tech</h3>
                <p>Nous ne codons pas juste pour coder. Nous comprenons vos objectifs business et créons des solutions qui génèrent des résultats concrets.</p>
            </div>
            <div class="value-card">
                <div class="value-icon">⚡</div>
                <h3>Excellence Technique</h3>
                <p>Code propre, architecture solide, performances optimales. Nous ne faisons pas de compromis sur la qualité technique.</p>
            </div>
            <div class="value-card">
                <div class="value-icon">🤝</div>
                <h3>Transparence</h3>
                <p>Communication claire, délais réalistes, budget respecté. Pas de surprises, juste de la confiance mutuelle.</p>
            </div>
            <div class="value-card">
                <div class="value-icon">🚀</div>
                <h3>Client d'Abord</h3>
                <p>Votre succès est notre succès. Nous nous investissons dans chaque projet comme si c'était le nôtre.</p>
            </div>
            <div class="value-card">
                <div class="value-icon">📚</div>
                <h3>Apprentissage Continu</h3>
                <p>La tech évolue vite. Nous restons à jour avec les dernières technologies et meilleures pratiques.</p>
            </div>
        </div>
    </div>
</section>

<!-- Compétences Détaillées -->
<section style="background: #0a0a0a;">
    <div class="max-w-7xl mx-auto px-6">
        <h2 class="section-title">Compétences Techniques</h2>

        <div class="skills-tabs">
            <button class="skill-tab active" onclick="showSkills('backend')">Backend</button>
            <button class="skill-tab" onclick="showSkills('frontend')">Frontend</button>
            <button class="skill-tab" onclick="showSkills('tools')">Outils & DevOps</button>
            <button class="skill-tab" onclick="showSkills('soft')">Soft Skills</button>
        </div>

        <div id="backend-skills" class="skills-content active" style="max-width: 700px; margin: 0 auto;">
            <div class="skill-item">
                <div class="skill-header">
                    <span class="skill-name">Laravel</span>
                    <span class="skill-level">90%</span>
                </div>
                <div class="skill-bar"><div class="skill-progress" style="width: 90%"></div></div>
            </div>
            <div class="skill-item">
                <div class="skill-header">
                    <span class="skill-name">PHP</span>
                    <span class="skill-level">90%</span>
                </div>
                <div class="skill-bar"><div class="skill-progress" style="width: 90%"></div></div>
            </div>
            <div class="skill-item">
                <div class="skill-header">
                    <span class="skill-name">Python</span>
                    <span class="skill-level">80%</span>
                </div>
                <div class="skill-bar"><div class="skill-progress" style="width: 80%"></div></div>
            </div>
            <div class="skill-item">
                <div class="skill-header">
                    <span class="skill-name">Node.js / Express</span>
                    <span class="skill-level">75%</span>
                </div>
                <div class="skill-bar"><div class="skill-progress" style="width: 75%"></div></div>
            </div>
            <div class="skill-item">
                <div class="skill-header">
                    <span class="skill-name">API REST & GraphQL</span>
                    <span class="skill-level">85%</span>
                </div>
                <div class="skill-bar"><div class="skill-progress" style="width: 85%"></div></div>
            </div>
        </div>

        <div id="frontend-skills" class="skills-content" style="max-width: 700px; margin: 0 auto;">
            <div class="skill-item">
                <div class="skill-header">
                    <span class="skill-name">Tailwind CSS</span>
                    <span class="skill-level">95%</span>
                </div>
                <div class="skill-bar"><div class="skill-progress" style="width: 95%"></div></div>
            </div>
            <div class="skill-item">
                <div class="skill-header">
                    <span class="skill-name">JavaScript</span>
                    <span class="skill-level">85%</span>
                </div>
                <div class="skill-bar"><div class="skill-progress" style="width: 85%"></div></div>
            </div>
            <div class="skill-item">
                <div class="skill-header">
                    <span class="skill-name">React</span>
                    <span class="skill-level">80%</span>
                </div>
                <div class="skill-bar"><div class="skill-progress" style="width: 80%"></div></div>
            </div>
            <div class="skill-item">
                <div class="skill-header">
                    <span class="skill-name">Vue.js</span>
                    <span class="skill-level">70%</span>
                </div>
                <div class="skill-bar"><div class="skill-progress" style="width: 70%"></div></div>
            </div>
            <div class="skill-item">
                <div class="skill-header">
                    <span class="skill-name">HTML/CSS</span>
                    <span class="skill-level">95%</span>
                </div>
                <div class="skill-bar"><div class="skill-progress" style="width: 95%"></div></div>
            </div>
        </div>

        <div id="tools-skills" class="skills-content" style="max-width: 700px; margin: 0 auto;">
            <div class="skill-item">
                <div class="skill-header">
                    <span class="skill-name">Git / GitHub</span>
                    <span class="skill-level">85%</span>
                </div>
                <div class="skill-bar"><div class="skill-progress" style="width: 85%"></div></div>
            </div>
            <div class="skill-item">
                <div class="skill-header">
                    <span class="skill-name">MySQL / PostgreSQL</span>
                    <span class="skill-level">80%</span>
                </div>
                <div class="skill-bar"><div class="skill-progress" style="width: 80%"></div></div>
            </div>
            <div class="skill-item">
                <div class="skill-header">
                    <span class="skill-name">Railway / Vercel</span>
                    <span class="skill-level">80%</span>
                </div>
                <div class="skill-bar"><div class="skill-progress" style="width: 80%"></div></div>
            </div>
            <div class="skill-item">
                <div class="skill-header">
                    <span class="skill-name">Vite / Webpack</span>
                    <span class="skill-level">75%</span>
                </div>
                <div class="skill-bar"><div class="skill-progress" style="width: 75%"></div></div>
            </div>
            <div class="skill-item">
                <div class="skill-header">
                    <span class="skill-name">Docker</span>
                    <span class="skill-level">40%</span>
                </div>
                <div class="skill-bar"><div class="skill-progress" style="width: 40%"></div></div>
            </div>
        </div>

        <div id="soft-skills" class="skills-content" style="max-width: 700px; margin: 0 auto;">
            <div class="skill-item">
                <div class="skill-header">
                    <span class="skill-name">Problem Solving</span>
                    <span class="skill-level">95%</span>
                </div>
                <div class="skill-bar"><div class="skill-progress" style="width: 95%"></div></div>
            </div>
            <div class="skill-item">
                <div class="skill-header">
                    <span class="skill-name">Communication Client</span>
                    <span class="skill-level">90%</span>
                </div>
                <div class="skill-bar"><div class="skill-progress" style="width: 90%"></div></div>
            </div>
            <div class="skill-item">
                <div class="skill-header">
                    <span class="skill-name">Adaptabilité</span>
                    <span class="skill-level">90%</span>
                </div>
                <div class="skill-bar"><div class="skill-progress" style="width: 90%"></div></div>
            </div>
            <div class="skill-item">
                <div class="skill-header">
                    <span class="skill-name">Gestion de Projet</span>
                    <span class="skill-level">80%</span>
                </div>
                <div class="skill-bar"><div class="skill-progress" style="width: 80%"></div></div>
            </div>
            <div class="skill-item">
                <div class="skill-header">
                    <span class="skill-name">Autonomie</span>
                    <span class="skill-level">95%</span>
                </div>
                <div class="skill-bar"><div class="skill-progress" style="width: 95%"></div></div>
            </div>
        </div>
    </div>
</section>

<!-- Intérêts -->
<section>
    <div class="max-w-7xl mx-auto px-6">
        <h2 class="section-title">Centres d'Intérêt</h2>
        <div class="interests-list">
            <span class="interest-tag">Intelligence Artificielle</span>
            <span class="interest-tag">Automatisation</span>
            <span class="interest-tag">Écosystème Startup</span>
            <span class="interest-tag">Veille Technologique</span>
            <span class="interest-tag">Formation Continue</span>
            <span class="interest-tag">Open Source</span>
            <span class="interest-tag">Web3 & Blockchain</span>
            <span class="interest-tag">UX/UI Design</span>
        </div>
    </div>
</section>

<!-- Travailler Ensemble -->
<section style="background: #0a0a0a;">
    <div class="max-w-7xl mx-auto px-6">
        <h2 class="section-title">Travailler avec Moi</h2>
        <div class="work-grid">
            <div class="work-card">
                <h4>Disponibilité</h4>
                <p>Missions freelance et projets ponctuels</p>
            </div>
            <div class="work-card">
                <h4>Communication</h4>
                <p>Email et WhatsApp (messages vocaux ou appels)</p>
            </div>
            <div class="work-card">
                <h4>Réponse</h4>
                <p>Moins de 24h garanties</p>
            </div>
            <div class="work-card">
                <h4>Projets Préférés</h4>
                <p>Sites vitrine, SaaS, e-commerce, applications métier</p>
            </div>
        </div>
    </div>
</section>

<!-- CTAs -->
<section>
    <div class="max-w-7xl mx-auto px-6">
        <div class="about-ctas">
            <a href="{{ route('contact') }}" class="btn btn-accent">
                Me Contacter
            </a>
            <a href="{{ route('case-studies') }}" class="btn btn-ghost">
                Voir Mes Projets Détaillés
            </a>
        </div>
    </div>
</section>

@push('scripts')
<script>
function showSkills(category) {
    // Hide all
    document.querySelectorAll('.skills-content').forEach(el => el.classList.remove('active'));
    document.querySelectorAll('.skill-tab').forEach(el => el.classList.remove('active'));

    // Show selected
    document.getElementById(category + '-skills').classList.add('active');
    event.target.classList.add('active');
}
</script>
@endpush

@endsection
