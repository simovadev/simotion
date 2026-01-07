<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>CV - Soufiane Simmou - Developpeur Fullstack</title>

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=JetBrains+Mono:wght@400;500;600;700&display=swap" rel="stylesheet">

    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
            font-family: 'JetBrains Mono', monospace;
        }

        @page { size: A4; margin: 0; }

        @media print {
            html, body { -webkit-print-color-adjust: exact !important; print-color-adjust: exact !important; }
            .no-print { display: none !important; }
            .cv-container { margin: 0 !important; box-shadow: none !important; }
        }

        :root {
            --bg: #0a0a0c;
            --card: #111114;
            --card-border: #1f1f24;
            --accent-orange: #ff5500;
            --accent-blue: #569cd6;
            --text: #ffffff;
            --text-secondary: #b8b8b8;
            --text-muted: #888888;
            --success: #22c55e;
        }

        body {
            background: var(--bg);
            color: var(--text);
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 20px;
        }

        /* Controls */
        .print-controls {
            position: fixed;
            top: 20px;
            right: 20px;
            display: flex;
            gap: 10px;
            z-index: 100;
        }

        .print-btn {
            padding: 14px 28px;
            font-size: 14px;
            font-weight: 600;
            color: #fff;
            background: linear-gradient(135deg, var(--accent-orange), #ff6a1a);
            border: none;
            border-radius: 10px;
            cursor: pointer;
            text-decoration: none;
            transition: all 0.3s ease;
            box-shadow: 0 4px 15px rgba(255, 85, 0, 0.3);
        }

        .print-btn:hover {
            transform: translateY(-3px);
            box-shadow: 0 8px 30px rgba(255, 85, 0, 0.4);
        }

        .back-btn {
            background: var(--card);
            border: 1px solid var(--card-border);
            box-shadow: none;
        }

        .back-btn:hover {
            border-color: var(--accent-blue);
            box-shadow: 0 8px 25px rgba(86, 156, 214, 0.2);
        }

        /* CV Container - Single Column ATS */
        .cv-container {
            width: 210mm;
            min-height: 295mm;
            max-height: 295mm;
            background: var(--bg);
            padding: 22px 30px;
            position: relative;
            overflow: hidden;
            box-shadow: 0 25px 80px rgba(0,0,0,0.6);
        }

        /* Header - Contact Info First (ATS Priority) */
        .cv-header {
            text-align: center;
            padding-bottom: 12px;
            margin-bottom: 12px;
            border-bottom: 2px solid var(--accent-orange);
        }

        .header-name {
            font-size: 32px;
            font-weight: 700;
            color: var(--text);
            margin-bottom: 6px;
        }

        .header-name .highlight {
            color: var(--accent-orange);
        }

        .header-title {
            font-size: 13px;
            color: var(--accent-orange);
            font-weight: 700;
            margin-bottom: 4px;
            text-transform: uppercase;
            letter-spacing: 2px;
        }

        .header-subtitle {
            font-size: 10px;
            color: var(--accent-blue);
            font-weight: 500;
            margin-bottom: 10px;
            letter-spacing: 1px;
        }

        .header-contact {
            display: flex;
            justify-content: center;
            flex-wrap: wrap;
            gap: 16px;
            font-size: 9px;
            color: var(--text-secondary);
        }

        .header-contact span {
            display: flex;
            align-items: center;
            gap: 4px;
        }

        .header-contact .icon {
            color: var(--accent-orange);
            font-weight: 700;
        }

        .header-contact a {
            color: var(--accent-blue);
            text-decoration: none;
        }

        /* Section Styling */
        .section {
            margin-bottom: 14px;
        }

        .section-title {
            font-size: 11px;
            font-weight: 700;
            color: var(--accent-orange);
            text-transform: uppercase;
            letter-spacing: 2px;
            margin-bottom: 8px;
            padding-bottom: 4px;
            border-bottom: 1px solid var(--card-border);
            display: flex;
            align-items: center;
            gap: 8px;
        }

        .section-title::before {
            content: '//';
            color: var(--accent-blue);
        }

        /* Profile/Summary */
        .profile-text {
            font-size: 9px;
            color: var(--text-secondary);
            line-height: 1.7;
        }

        .profile-text strong {
            color: var(--text);
        }

        /* Skills Grid - ATS readable */
        .skills-section {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 10px;
        }

        .skills-category h4 {
            font-size: 9px;
            color: var(--accent-blue);
            margin-bottom: 6px;
            font-weight: 600;
        }

        .skills-list {
            font-size: 8px;
            color: var(--text-secondary);
            line-height: 1.8;
        }

        .skills-list strong {
            color: var(--text);
        }

        /* Experience */
        .exp-item {
            margin-bottom: 10px;
            padding: 10px 12px;
            background: var(--card);
            border-radius: 6px;
            border-left: 3px solid var(--accent-orange);
        }

        .exp-header {
            display: flex;
            justify-content: space-between;
            align-items: flex-start;
            margin-bottom: 4px;
        }

        .exp-title {
            font-size: 10px;
            font-weight: 700;
            color: var(--text);
        }

        .exp-company {
            font-size: 9px;
            color: var(--accent-blue);
            font-weight: 500;
        }

        .exp-date {
            font-size: 8px;
            color: var(--text-muted);
            font-weight: 600;
            background: var(--card-border);
            padding: 2px 8px;
            border-radius: 4px;
        }

        .exp-desc {
            font-size: 8px;
            color: var(--text-secondary);
            line-height: 1.6;
            margin-top: 4px;
        }

        .exp-desc ul {
            padding-left: 14px;
            margin-top: 4px;
        }

        .exp-desc li {
            margin-bottom: 2px;
        }

        .exp-desc li::marker {
            color: var(--accent-orange);
        }

        .exp-desc .metric {
            color: var(--accent-orange);
        }

        .exp-tech {
            display: flex;
            flex-wrap: wrap;
            gap: 4px;
            margin-top: 6px;
        }

        .tech-tag {
            font-size: 7px;
            padding: 2px 6px;
            background: rgba(86, 156, 214, 0.15);
            border-radius: 3px;
            color: var(--accent-blue);
            font-weight: 500;
        }

        /* Projects */
        .projects-grid {
            display: grid;
            grid-template-columns: repeat(2, 1fr);
            gap: 8px;
        }

        .project-item {
            padding: 8px 10px;
            background: var(--card);
            border-radius: 6px;
            border-top: 2px solid var(--accent-blue);
        }

        .project-name {
            font-size: 9px;
            font-weight: 700;
            color: var(--text);
            margin-bottom: 2px;
            display: flex;
            justify-content: space-between;
            align-items: center;
        }

        .project-metric {
            font-size: 7px;
            color: var(--accent-orange);
            font-weight: 600;
        }

        .project-desc {
            font-size: 7px;
            color: var(--text-muted);
            line-height: 1.4;
            margin-bottom: 4px;
        }

        .project-tech {
            font-size: 7px;
            color: var(--accent-blue);
        }

        /* Formation */
        .formation-grid {
            display: grid;
            gap: 8px;
        }

        .formation-item {
            display: flex;
            justify-content: space-between;
            align-items: center;
            padding: 8px 12px;
            background: var(--card);
            border-radius: 6px;
        }

        .formation-title {
            font-size: 9px;
            font-weight: 700;
            color: var(--text);
        }

        .formation-school {
            font-size: 8px;
            color: var(--accent-blue);
        }

        .formation-date {
            font-size: 8px;
            color: var(--text-muted);
        }

        .formation-status {
            font-size: 7px;
            color: var(--success);
            font-weight: 700;
            background: rgba(34, 197, 94, 0.15);
            padding: 2px 6px;
            border-radius: 3px;
        }

        /* Languages & Extras */
        .extras-row {
            display: grid;
            grid-template-columns: 1fr 1fr 1fr;
            gap: 12px;
        }

        .extras-box h4 {
            font-size: 9px;
            color: var(--accent-blue);
            margin-bottom: 6px;
            font-weight: 600;
        }

        .extras-box p {
            font-size: 8px;
            color: var(--text-secondary);
            line-height: 1.6;
        }

        .extras-box .metric {
            color: var(--accent-orange);
        }

        /* Code Background inside CV */
        .cv-code-bg {
            position: absolute;
            inset: 0;
            pointer-events: none;
            z-index: 0;
            overflow: hidden;
        }

        .cv-code-symbol {
            position: absolute;
            font-family: 'JetBrains Mono', monospace;
            font-weight: 700;
            user-select: none;
        }

        .cv-code-symbol.orange { color: #ff5500; }
        .cv-code-symbol.blue { color: #569cd6; }
        .cv-code-symbol.yellow { color: #dcdcaa; }
        .cv-code-symbol.purple { color: #c586c0; }

        /* Content above background */
        .cv-header, .section {
            position: relative;
            z-index: 1;
        }

        /* Footer gradient */
        .cv-container::after {
            content: '';
            position: absolute;
            bottom: 0;
            left: 0;
            right: 0;
            height: 3px;
            background: linear-gradient(90deg, var(--accent-orange), var(--accent-blue));
            z-index: 2;
        }

        /* Responsive */
        @media screen and (max-width: 800px) {
            .cv-container {
                width: 100%;
                height: auto;
                max-height: none;
            }
            .print-controls {
                top: 10px;
                right: 10px;
                flex-direction: column;
            }
            .skills-section,
            .projects-grid,
            .extras-row {
                grid-template-columns: 1fr;
            }
        }
    </style>
</head>
<body>
    <div class="print-controls no-print">
        <a href="{{ route('home') }}" class="print-btn back-btn">&larr; Retour</a>
        <button class="print-btn" onclick="downloadPDF()">Telecharger CV</button>
    </div>

    <script src="https://cdnjs.cloudflare.com/ajax/libs/html2pdf.js/0.10.1/html2pdf.bundle.min.js"></script>
    <script>
        function downloadPDF() {
            const element = document.querySelector('.cv-container');
            const opt = {
                margin: 0,
                filename: 'CV_Soufiane_Simmou_Developpeur_Fullstack.pdf',
                image: { type: 'jpeg', quality: 0.98 },
                html2canvas: {
                    scale: 2,
                    useCORS: true,
                    backgroundColor: '#0a0a0c',
                    width: 794,  // A4 width in pixels at 96dpi
                    height: 1123 // A4 height in pixels at 96dpi (slightly less than full)
                },
                jsPDF: { unit: 'mm', format: 'a4', orientation: 'portrait' }
            };
            html2pdf().set(opt).from(element).save();
        }
    </script>

    <div class="cv-container">
        <!-- Code Background -->
        <div class="cv-code-bg">
            <span class="cv-code-symbol orange" style="top: 3%; left: 4%; font-size: 80px; opacity: 0.12;">{</span>
            <span class="cv-code-symbol blue" style="top: 8%; right: 2%; font-size: 65px; opacity: 0.10;">}</span>
            <span class="cv-code-symbol yellow" style="top: 22%; left: 1%; font-size: 50px; opacity: 0.09;">&lt;/></span>
            <span class="cv-code-symbol purple" style="top: 38%; right: 4%; font-size: 48px; opacity: 0.10;">=></span>
            <span class="cv-code-symbol orange" style="top: 52%; left: 2%; font-size: 55px; opacity: 0.10;">]</span>
            <span class="cv-code-symbol blue" style="top: 68%; right: 1%; font-size: 42px; opacity: 0.08;">;</span>
            <span class="cv-code-symbol yellow" style="top: 82%; left: 3%; font-size: 45px; opacity: 0.08;">( )</span>
            <span class="cv-code-symbol purple" style="top: 12%; right: 12%; font-size: 35px; opacity: 0.07;">||</span>
            <span class="cv-code-symbol orange" style="top: 92%; right: 6%; font-size: 50px; opacity: 0.10;">{</span>
            <span class="cv-code-symbol blue" style="top: 45%; left: 1%; font-size: 38px; opacity: 0.07;">&&</span>
            <span class="cv-code-symbol yellow" style="top: 75%; right: 10%; font-size: 32px; opacity: 0.06;">const</span>
        </div>

        <!-- HEADER - ATS Priority: Name + Title + Contact -->
        <header class="cv-header">
            <h1 class="header-name">Soufiane <span class="highlight">Simmou</span></h1>
            <p class="header-title">Developpeur Fullstack specialise SaaS & IA</p>
            <p class="header-subtitle">Laravel · React · Python · OpenAI</p>
            <div class="header-contact">
                <span><span class="icon">@</span> simmou.soufiane34@gmail.com</span>
                <span><span class="icon">#</span> 07 83 82 01 67</span>
                <span><span class="icon">></span> Montpellier, France</span>
                <span><span class="icon">/</span> <a href="https://soufianesimmou.fr">soufianesimmou.fr</a></span>
                <span><span class="icon">*</span> Permis B</span>
            </div>
        </header>

        <!-- PROFIL - Oriente Resultats -->
        <section class="section">
            <h2 class="section-title">Profil</h2>
            <p class="profile-text">
                Specialise dans la creation de <strong>SaaS</strong>, plateformes <strong>e-commerce</strong> et outils <strong>IA</strong>.
                <strong>+15 projets livres</strong>, de la conception a la mise en production.
                Oriente resultats business : automatisation, paiements Stripe, performance SEO (<strong>Lighthouse 90+</strong>).
                Autonome, force de proposition, <strong>disponible immediatement</strong>.
            </p>
        </section>

        <!-- COMPETENCES TECHNIQUES - Hierarchisees -->
        <section class="section">
            <h2 class="section-title">Competences Techniques</h2>
            <div class="skills-section">
                <div class="skills-category">
                    <h4>Expert</h4>
                    <p class="skills-list">
                        <strong>Laravel 11</strong>, <strong>PHP 8</strong>, <strong>React.js</strong>, <strong>Python 3</strong>, <strong>Tailwind CSS</strong>, <strong>Stripe API</strong>, <strong>OpenAI/GPT-4</strong>
                    </p>
                </div>
                <div class="skills-category">
                    <h4>Avance</h4>
                    <p class="skills-list">
                        <strong>JavaScript ES6+</strong>, <strong>MySQL</strong>, Node.js, REST API, React Native, Docker, Git/GitHub
                    </p>
                </div>
                <div class="skills-category">
                    <h4>Intermediaire</h4>
                    <p class="skills-list">
                        PostgreSQL, Redis, CI/CD, Linux, Nginx, MongoDB, WebSockets
                    </p>
                </div>
                <div class="skills-category">
                    <h4>Outils & Methodes</h4>
                    <p class="skills-list">
                        VS Code, Postman, Figma, <strong>Agile/Scrum</strong>, Claude API, Speech Recognition
                    </p>
                </div>
            </div>
        </section>

        <!-- EXPERIENCE PROFESSIONNELLE -->
        <section class="section">
            <h2 class="section-title">Experience Professionnelle</h2>

            <div class="exp-item">
                <div class="exp-header">
                    <div>
                        <span class="exp-title">Developpeur Fullstack Freelance</span>
                        <span class="exp-company">Independant | Clients satisfaits 100%</span>
                    </div>
                    <span class="exp-date">2024 - Present</span>
                </div>
                <div class="exp-desc">
                    <ul>
                        <li>Concu et deploye un <strong>e-commerce complet</strong> (6 000 EUR) - <strong class="metric">ROI client en 3 mois</strong></li>
                        <li>Cree un <strong>SaaS IA</strong> reduisant le temps de redaction de business plans de <strong class="metric">50%</strong></li>
                        <li>Developpe un assistant vocal traitant <strong class="metric">500+ requetes/jour</strong> (Python/GPT-4)</li>
                        <li>Optimise <strong>5+ sites</strong> avec scores Lighthouse 90+ - <strong class="metric">+30% trafic organique</strong></li>
                    </ul>
                </div>
                <div class="exp-tech">
                    <span class="tech-tag">Laravel 11</span>
                    <span class="tech-tag">React.js</span>
                    <span class="tech-tag">Python</span>
                    <span class="tech-tag">GPT-4</span>
                    <span class="tech-tag">Stripe</span>
                    <span class="tech-tag">MySQL</span>
                </div>
            </div>

            <div class="exp-item">
                <div class="exp-header">
                    <div>
                        <span class="exp-title">Developpeur Web - Stage</span>
                        <span class="exp-company">Polish Nantes</span>
                    </div>
                    <span class="exp-date">Jan - Fev 2024</span>
                </div>
                <div class="exp-desc">
                    Concu et livre un site vitrine responsive. Formation client au back-office. <strong class="metric">Livraison dans les delais</strong>.
                </div>
                <div class="exp-tech">
                    <span class="tech-tag">PHP</span>
                    <span class="tech-tag">Tailwind</span>
                    <span class="tech-tag">JavaScript</span>
                </div>
            </div>

            <div class="exp-item">
                <div class="exp-header">
                    <div>
                        <span class="exp-title">Developpeur Mobile - Stage</span>
                        <span class="exp-company">Comete</span>
                    </div>
                    <span class="exp-date">Mai - Juin 2023</span>
                </div>
                <div class="exp-desc">
                    Developpe une app iOS/Android cross-platform. Integration APIs REST. <strong class="metric">500+ utilisateurs beta</strong>.
                </div>
                <div class="exp-tech">
                    <span class="tech-tag">React Native</span>
                    <span class="tech-tag">REST API</span>
                </div>
            </div>
        </section>

        <!-- PROJETS - Avec Impact -->
        <section class="section">
            <h2 class="section-title">Projets</h2>
            <div class="projects-grid">
                <div class="project-item">
                    <div class="project-name">E-commerce Parfum <span class="project-metric">6K EUR</span></div>
                    <div class="project-desc">Paiement Stripe, gestion stocks, admin dashboard. ROI client 3 mois.</div>
                    <div class="project-tech">Laravel 11 | Stripe | MySQL</div>
                </div>
                <div class="project-item">
                    <div class="project-name">SaaS Plan Pro <span class="project-metric">-50% temps</span></div>
                    <div class="project-desc">Generateur business plans IA, abonnements, export PDF pro.</div>
                    <div class="project-tech">Laravel | React | GPT-4 | Stripe</div>
                </div>
                <div class="project-item">
                    <div class="project-name">Kira Assistant IA <span class="project-metric">500+ req/j</span></div>
                    <div class="project-desc">Assistant vocal intelligent FR/EN, automatisation systeme.</div>
                    <div class="project-tech">Python 3 | GPT-4 | Speech API</div>
                </div>
                <div class="project-item">
                    <div class="project-name">SaaS Annonces <span class="project-metric">temps reel</span></div>
                    <div class="project-desc">Agregateur auto Leboncoin/La Centrale, alertes instantanees.</div>
                    <div class="project-tech">Node.js | Puppeteer | WebSockets</div>
                </div>
            </div>
        </section>

        <!-- FORMATION -->
        <section class="section">
            <h2 class="section-title">Formation</h2>
            <div class="formation-grid">
                <div class="formation-item">
                    <div>
                        <div class="formation-title">BTS SIO option SLAM</div>
                        <div class="formation-school">Lycee Paul Sabatier, Carcassonne</div>
                    </div>
                    <div style="text-align: right;">
                        <div class="formation-date">2022 - 2024</div>
                        <span class="formation-status">DIPLOME</span>
                    </div>
                </div>
                <div class="formation-item">
                    <div>
                        <div class="formation-title">Baccalaureat STMG</div>
                        <div class="formation-school">Specialite Ressources Humaines & Communication</div>
                    </div>
                    <div style="text-align: right;">
                        <div class="formation-date">2018 - 2021</div>
                        <span class="formation-status">OBTENU</span>
                    </div>
                </div>
            </div>
        </section>

        <!-- LANGUES & EXTRAS -->
        <section class="section">
            <div class="extras-row">
                <div class="extras-box">
                    <h4>Langues</h4>
                    <p><strong>Francais</strong> - C2 (Natif)<br><strong>Anglais</strong> - B2 (Pro)</p>
                </div>
                <div class="extras-box">
                    <h4>Soft Skills</h4>
                    <p>Problem solving, Autonomie, Communication, Rigueur, Proactivite</p>
                </div>
                <div class="extras-box">
                    <h4>Disponibilite</h4>
                    <p><strong class="metric">Immediate</strong> - Remote/Montpellier<br>Permis B - Vehicule</p>
                </div>
            </div>
        </section>
    </div>
</body>
</html>
