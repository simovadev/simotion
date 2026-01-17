<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>TechStartup - Solutions Innovantes</title>
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: -apple-system, BlinkMacSystemFont, 'Segoe UI', Roboto, sans-serif;
            background: #0f172a;
            color: #f8fafc;
            line-height: 1.6;
        }

        /* Navigation */
        nav {
            position: fixed;
            top: 0;
            left: 0;
            right: 0;
            padding: 1.5rem 4rem;
            display: flex;
            justify-content: space-between;
            align-items: center;
            background: rgba(15, 23, 42, 0.9);
            backdrop-filter: blur(10px);
            z-index: 100;
        }

        .logo {
            font-size: 1.5rem;
            font-weight: 700;
            color: #3b82f6;
        }

        .nav-links {
            display: flex;
            gap: 2rem;
            list-style: none;
        }

        .nav-links a {
            color: #94a3b8;
            text-decoration: none;
            transition: color 0.3s;
        }

        .nav-links a:hover {
            color: #fff;
        }

        /* Hero Section */
        .hero {
            min-height: 100vh;
            display: flex;
            flex-direction: column;
            align-items: center;
            justify-content: center;
            text-align: center;
            padding: 6rem 2rem;
            background: radial-gradient(ellipse at top, #1e3a5f 0%, #0f172a 70%);
        }

        .hero-badge {
            display: inline-block;
            padding: 0.5rem 1rem;
            background: rgba(59, 130, 246, 0.2);
            border: 1px solid rgba(59, 130, 246, 0.3);
            border-radius: 50px;
            font-size: 0.875rem;
            color: #60a5fa;
            margin-bottom: 2rem;
        }

        .hero h1 {
            font-size: 4rem;
            font-weight: 800;
            line-height: 1.1;
            margin-bottom: 1.5rem;
            max-width: 800px;
        }

        .hero h1 span {
            background: linear-gradient(135deg, #3b82f6, #8b5cf6);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
        }

        .hero-description {
            font-size: 1.25rem;
            color: #94a3b8;
            max-width: 600px;
            margin-bottom: 3rem;
        }

        .hero-buttons {
            display: flex;
            gap: 1rem;
        }

        .btn-primary {
            padding: 1rem 2rem;
            background: linear-gradient(135deg, #3b82f6, #8b5cf6);
            color: #fff;
            border: none;
            border-radius: 8px;
            font-size: 1rem;
            font-weight: 600;
            cursor: pointer;
            transition: transform 0.3s, box-shadow 0.3s;
        }

        .btn-primary:hover {
            transform: translateY(-2px);
            box-shadow: 0 10px 30px rgba(59, 130, 246, 0.3);
        }

        .btn-secondary {
            padding: 1rem 2rem;
            background: transparent;
            color: #fff;
            border: 1px solid rgba(255, 255, 255, 0.2);
            border-radius: 8px;
            font-size: 1rem;
            font-weight: 600;
            cursor: pointer;
            transition: background 0.3s;
        }

        .btn-secondary:hover {
            background: rgba(255, 255, 255, 0.1);
        }

        /* Features Section */
        .features {
            padding: 8rem 4rem;
            background: #0f172a;
        }

        .section-header {
            text-align: center;
            margin-bottom: 4rem;
        }

        .section-header h2 {
            font-size: 2.5rem;
            margin-bottom: 1rem;
        }

        .section-header p {
            color: #94a3b8;
            max-width: 500px;
            margin: 0 auto;
        }

        .features-grid {
            display: grid;
            grid-template-columns: repeat(3, 1fr);
            gap: 2rem;
            max-width: 1200px;
            margin: 0 auto;
        }

        .feature-card {
            background: rgba(30, 41, 59, 0.5);
            border: 1px solid rgba(255, 255, 255, 0.1);
            border-radius: 16px;
            padding: 2rem;
            transition: transform 0.3s, border-color 0.3s;
        }

        .feature-card:hover {
            transform: translateY(-5px);
            border-color: rgba(59, 130, 246, 0.5);
        }

        .feature-icon {
            width: 48px;
            height: 48px;
            background: linear-gradient(135deg, #3b82f6, #8b5cf6);
            border-radius: 12px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 1.5rem;
            margin-bottom: 1.5rem;
        }

        .feature-card h3 {
            font-size: 1.25rem;
            margin-bottom: 0.75rem;
        }

        .feature-card p {
            color: #94a3b8;
            font-size: 0.95rem;
        }

        /* Stats Section */
        .stats {
            padding: 6rem 4rem;
            background: linear-gradient(135deg, #1e3a5f 0%, #0f172a 100%);
        }

        .stats-grid {
            display: grid;
            grid-template-columns: repeat(4, 1fr);
            gap: 2rem;
            max-width: 1000px;
            margin: 0 auto;
            text-align: center;
        }

        .stat-item h3 {
            font-size: 3rem;
            font-weight: 700;
            background: linear-gradient(135deg, #3b82f6, #8b5cf6);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
        }

        .stat-item p {
            color: #94a3b8;
            margin-top: 0.5rem;
        }

        /* CTA Section */
        .cta {
            padding: 8rem 4rem;
            text-align: center;
            background: #0f172a;
        }

        .cta-box {
            max-width: 800px;
            margin: 0 auto;
            padding: 4rem;
            background: linear-gradient(135deg, rgba(59, 130, 246, 0.2), rgba(139, 92, 246, 0.2));
            border: 1px solid rgba(59, 130, 246, 0.3);
            border-radius: 24px;
        }

        .cta-box h2 {
            font-size: 2.5rem;
            margin-bottom: 1rem;
        }

        .cta-box p {
            color: #94a3b8;
            margin-bottom: 2rem;
        }

        /* Footer */
        footer {
            padding: 4rem;
            background: rgba(15, 23, 42, 0.8);
            border-top: 1px solid rgba(255, 255, 255, 0.1);
        }

        .footer-content {
            max-width: 1200px;
            margin: 0 auto;
            display: flex;
            justify-content: space-between;
            align-items: center;
        }

        .footer-links {
            display: flex;
            gap: 2rem;
        }

        .footer-links a {
            color: #94a3b8;
            text-decoration: none;
        }

        .footer-links a:hover {
            color: #fff;
        }

        /* Responsive */
        @media (max-width: 768px) {
            nav {
                padding: 1rem 2rem;
            }

            .hero h1 {
                font-size: 2.5rem;
            }

            .features-grid {
                grid-template-columns: 1fr;
            }

            .stats-grid {
                grid-template-columns: repeat(2, 1fr);
            }
        }
    </style>
</head>
<body>
    <!-- Navigation -->
    <nav id="navbar">
        <div class="logo" id="logo">TechStartup</div>
        <ul class="nav-links">
            <li><a href="#features">Fonctionnalites</a></li>
            <li><a href="#stats">Resultats</a></li>
            <li><a href="#cta">Contact</a></li>
        </ul>
    </nav>

    <!-- Hero Section -->
    <section class="hero" id="hero">
        <span class="hero-badge" id="badge">Nouveau en 2025</span>
        <h1 id="hero-title">
            Transformez vos idees en <span>realite digitale</span>
        </h1>
        <p class="hero-description" id="hero-desc">
            Notre plateforme vous permet de creer, deployer et scaler vos applications en quelques clics. Simple, rapide, puissant.
        </p>
        <div class="hero-buttons" id="hero-buttons">
            <button class="btn-primary" id="btn-start">Commencer gratuitement</button>
            <button class="btn-secondary" id="btn-demo">Voir la demo</button>
        </div>
    </section>

    <!-- Features Section -->
    <section class="features" id="features">
        <div class="section-header">
            <h2 id="features-title">Tout ce dont vous avez besoin</h2>
            <p id="features-desc">Des outils puissants pour accelerer votre developpement</p>
        </div>

        <div class="features-grid">
            <div class="feature-card" id="feature-1">
                <div class="feature-icon">⚡</div>
                <h3>Ultra rapide</h3>
                <p>Deploiement en moins de 30 secondes grace a notre infrastructure optimisee.</p>
            </div>

            <div class="feature-card" id="feature-2">
                <div class="feature-icon">🔒</div>
                <h3>Securise</h3>
                <p>Chiffrement de bout en bout et conformite RGPD garantie.</p>
            </div>

            <div class="feature-card" id="feature-3">
                <div class="feature-icon">📊</div>
                <h3>Analytics</h3>
                <p>Tableaux de bord en temps reel pour suivre vos performances.</p>
            </div>

            <div class="feature-card" id="feature-4">
                <div class="feature-icon">🌍</div>
                <h3>Global</h3>
                <p>CDN mondial pour une latence minimale partout dans le monde.</p>
            </div>

            <div class="feature-card" id="feature-5">
                <div class="feature-icon">🔄</div>
                <h3>Integrations</h3>
                <p>Connectez vos outils preferes en quelques clics.</p>
            </div>

            <div class="feature-card" id="feature-6">
                <div class="feature-icon">💬</div>
                <h3>Support 24/7</h3>
                <p>Une equipe dediee pour vous accompagner a chaque etape.</p>
            </div>
        </div>
    </section>

    <!-- Stats Section -->
    <section class="stats" id="stats">
        <div class="stats-grid">
            <div class="stat-item" id="stat-1">
                <h3>10K+</h3>
                <p>Utilisateurs actifs</p>
            </div>
            <div class="stat-item" id="stat-2">
                <h3>99.9%</h3>
                <p>Disponibilite</p>
            </div>
            <div class="stat-item" id="stat-3">
                <h3>50M+</h3>
                <p>Requetes/jour</p>
            </div>
            <div class="stat-item" id="stat-4">
                <h3>150+</h3>
                <p>Pays</p>
            </div>
        </div>
    </section>

    <!-- CTA Section -->
    <section class="cta" id="cta">
        <div class="cta-box" id="cta-box">
            <h2 id="cta-title">Pret a commencer ?</h2>
            <p id="cta-desc">Rejoignez des milliers d'entreprises qui nous font confiance.</p>
            <button class="btn-primary" id="cta-button">Essai gratuit 14 jours</button>
        </div>
    </section>

    <!-- Footer -->
    <footer id="footer">
        <div class="footer-content">
            <div class="logo">TechStartup</div>
            <div class="footer-links">
                <a href="#">Mentions legales</a>
                <a href="#">Confidentialite</a>
                <a href="#">Contact</a>
            </div>
        </div>
    </footer>
</body>
</html>
