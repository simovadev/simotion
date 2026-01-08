<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Services | BookFlow</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link href="https://fonts.googleapis.com/css2?family=DM+Sans:wght@400;500;600;700&display=swap" rel="stylesheet">
    <script src="https://cdnjs.cloudflare.com/ajax/libs/gsap/3.12.2/gsap.min.js"></script>
    <style>
        * { margin: 0; padding: 0; box-sizing: border-box; }
        :root { --primary: #4f46e5; --primary-light: #818cf8; --accent: #06b6d4; --dark: #0f172a; --darker: #020617; --card: rgba(255,255,255,0.03); --border: rgba(255,255,255,0.08); --white: #ffffff; --gray: #94a3b8; --success: #10b981; }
        body { font-family: 'DM Sans', sans-serif; background: var(--darker); color: var(--white); }

        .navbar { position: fixed; top: 0; left: 0; right: 0; z-index: 100; padding: 20px 60px; display: flex; justify-content: space-between; align-items: center; background: rgba(2,6,23,0.9); backdrop-filter: blur(20px); border-bottom: 1px solid var(--border); }
        .logo { font-size: 1.5rem; font-weight: 700; color: var(--white); text-decoration: none; display: flex; align-items: center; gap: 10px; }
        .logo-icon { width: 36px; height: 36px; background: linear-gradient(135deg, var(--primary), var(--accent)); border-radius: 10px; display: flex; align-items: center; justify-content: center; }
        .nav-menu { display: flex; gap: 40px; list-style: none; }
        .nav-menu a { color: var(--gray); text-decoration: none; font-size: 0.9rem; font-weight: 500; transition: color 0.3s; }
        .nav-menu a:hover, .nav-menu a.active { color: var(--white); }
        .nav-btn { padding: 10px 24px; background: var(--primary); color: var(--white); text-decoration: none; border-radius: 8px; font-weight: 600; font-size: 0.9rem; }

        .main { padding: 140px 60px 80px; max-width: 1400px; margin: 0 auto; }

        .page-header { text-align: center; margin-bottom: 60px; }
        .page-header h1 { font-size: 3rem; margin-bottom: 16px; }
        .page-header p { color: var(--gray); font-size: 1.1rem; max-width: 600px; margin: 0 auto; }

        .categories { display: flex; justify-content: center; gap: 12px; margin-bottom: 48px; flex-wrap: wrap; }
        .category-btn { padding: 12px 24px; background: var(--card); border: 1px solid var(--border); color: var(--gray); border-radius: 100px; font-size: 0.9rem; font-weight: 500; cursor: pointer; transition: all 0.3s; }
        .category-btn:hover { border-color: var(--primary); color: var(--white); }
        .category-btn.active { background: var(--primary); border-color: var(--primary); color: var(--white); }

        .services-grid { display: grid; grid-template-columns: repeat(3, 1fr); gap: 24px; }

        .service-card { background: var(--card); border: 1px solid var(--border); border-radius: 20px; padding: 32px; transition: all 0.3s; cursor: pointer; }
        .service-card:hover { border-color: var(--primary); transform: translateY(-5px); box-shadow: 0 20px 40px rgba(79,70,229,0.1); }

        .service-icon { width: 64px; height: 64px; background: linear-gradient(135deg, rgba(79,70,229,0.2), rgba(6,182,212,0.1)); border-radius: 16px; display: flex; align-items: center; justify-content: center; margin-bottom: 20px; font-size: 1.8rem; }

        .service-name { font-size: 1.2rem; font-weight: 600; margin-bottom: 8px; }
        .service-duration { color: var(--gray); font-size: 0.9rem; margin-bottom: 16px; display: flex; align-items: center; gap: 8px; }
        .service-duration svg { width: 16px; height: 16px; }
        .service-desc { color: var(--gray); font-size: 0.9rem; line-height: 1.6; margin-bottom: 24px; }

        .service-footer { display: flex; justify-content: space-between; align-items: center; padding-top: 20px; border-top: 1px solid var(--border); }
        .service-price { font-size: 1.5rem; font-weight: 700; }
        .service-price span { font-size: 0.9rem; font-weight: 400; color: var(--gray); }
        .book-btn { padding: 12px 24px; background: var(--primary); color: var(--white); border: none; border-radius: 8px; font-size: 0.9rem; font-weight: 600; cursor: pointer; transition: all 0.3s; }
        .book-btn:hover { background: var(--primary-light); transform: translateY(-2px); }

        .popular-badge { position: absolute; top: 16px; right: 16px; background: linear-gradient(135deg, var(--primary), var(--accent)); color: var(--white); padding: 6px 14px; border-radius: 100px; font-size: 0.75rem; font-weight: 600; text-transform: uppercase; }
        .service-card.popular { position: relative; }

        .features-section { margin-top: 100px; }
        .features-title { text-align: center; font-size: 2rem; margin-bottom: 48px; }
        .features-grid { display: grid; grid-template-columns: repeat(4, 1fr); gap: 24px; }
        .feature-card { background: var(--card); border: 1px solid var(--border); border-radius: 16px; padding: 32px; text-align: center; }
        .feature-icon { width: 56px; height: 56px; background: rgba(79,70,229,0.1); border-radius: 12px; display: flex; align-items: center; justify-content: center; margin: 0 auto 20px; color: var(--primary); }
        .feature-icon svg { width: 28px; height: 28px; }
        .feature-card h3 { font-size: 1rem; margin-bottom: 8px; }
        .feature-card p { color: var(--gray); font-size: 0.85rem; line-height: 1.6; }

        @media (max-width: 1024px) { .services-grid { grid-template-columns: repeat(2, 1fr); } .features-grid { grid-template-columns: repeat(2, 1fr); } }
        @media (max-width: 768px) { .navbar { padding: 16px 24px; } .nav-menu { display: none; } .main { padding: 120px 24px 60px; } .services-grid, .features-grid { grid-template-columns: 1fr; } .page-header h1 { font-size: 2rem; } }
    </style>
</head>
<body>
    <nav class="navbar">
        <a href="{{ route('demo.plateforme-booking') }}" class="logo">
            <div class="logo-icon">
                <svg fill="none" stroke="currentColor" viewBox="0 0 24 24" width="20" height="20"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"/></svg>
            </div>
            BookFlow
        </a>
        <ul class="nav-menu">
            <li><a href="{{ route('demo.plateforme-booking') }}">Accueil</a></li>
            <li><a href="{{ route('demo.plateforme-booking.services') }}" class="active">Services</a></li>
            <li><a href="{{ route('demo.plateforme-booking.reservation') }}">Réserver</a></li>
            <li><a href="#">Contact</a></li>
        </ul>
        <a href="{{ route('demo.plateforme-booking.reservation') }}" class="nav-btn">Réserver</a>
    </nav>

    <main class="main">
        <div class="page-header">
            <h1>Nos Services</h1>
            <p>Découvrez notre gamme complète de prestations et réservez en quelques clics</p>
        </div>

        <div class="categories">
            <button class="category-btn active" onclick="filterServices('all', this)">Tous</button>
            <button class="category-btn" onclick="filterServices('soins', this)">Soins du visage</button>
            <button class="category-btn" onclick="filterServices('massage', this)">Massages</button>
            <button class="category-btn" onclick="filterServices('beaute', this)">Beauté</button>
            <button class="category-btn" onclick="filterServices('wellness', this)">Wellness</button>
        </div>

        <div class="services-grid" id="servicesGrid">
            <div class="service-card popular" data-category="soins" onclick="bookService('Soin Signature')">
                <span class="popular-badge">Populaire</span>
                <div class="service-icon">✨</div>
                <h3 class="service-name">Soin Signature Premium</h3>
                <div class="service-duration">
                    <svg fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                    90 minutes
                </div>
                <p class="service-desc">Notre soin emblématique combinant techniques avancées et produits premium pour une peau éclatante.</p>
                <div class="service-footer">
                    <div class="service-price">€120 <span>/ séance</span></div>
                    <button class="book-btn" onclick="event.stopPropagation(); window.location.href='{{ route('demo.plateforme-booking.reservation') }}'">Réserver</button>
                </div>
            </div>

            <div class="service-card" data-category="massage" onclick="bookService('Massage Relaxant')">
                <div class="service-icon">💆</div>
                <h3 class="service-name">Massage Relaxant</h3>
                <div class="service-duration">
                    <svg fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                    60 minutes
                </div>
                <p class="service-desc">Un massage complet du corps pour évacuer stress et tensions accumulées.</p>
                <div class="service-footer">
                    <div class="service-price">€85 <span>/ séance</span></div>
                    <button class="book-btn" onclick="event.stopPropagation(); window.location.href='{{ route('demo.plateforme-booking.reservation') }}'">Réserver</button>
                </div>
            </div>

            <div class="service-card" data-category="soins" onclick="bookService('Hydratation Intense')">
                <div class="service-icon">💧</div>
                <h3 class="service-name">Hydratation Intense</h3>
                <div class="service-duration">
                    <svg fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                    45 minutes
                </div>
                <p class="service-desc">Soin hydratant profond pour restaurer l'éclat et la souplesse de votre peau.</p>
                <div class="service-footer">
                    <div class="service-price">€65 <span>/ séance</span></div>
                    <button class="book-btn" onclick="event.stopPropagation(); window.location.href='{{ route('demo.plateforme-booking.reservation') }}'">Réserver</button>
                </div>
            </div>

            <div class="service-card" data-category="massage" onclick="bookService('Massage Pierres Chaudes')">
                <div class="service-icon">🪨</div>
                <h3 class="service-name">Massage Pierres Chaudes</h3>
                <div class="service-duration">
                    <svg fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                    75 minutes
                </div>
                <p class="service-desc">Relaxation profonde avec pierres volcaniques chauffées pour détendre les muscles.</p>
                <div class="service-footer">
                    <div class="service-price">€95 <span>/ séance</span></div>
                    <button class="book-btn" onclick="event.stopPropagation(); window.location.href='{{ route('demo.plateforme-booking.reservation') }}'">Réserver</button>
                </div>
            </div>

            <div class="service-card" data-category="beaute" onclick="bookService('Maquillage Pro')">
                <div class="service-icon">💄</div>
                <h3 class="service-name">Maquillage Professionnel</h3>
                <div class="service-duration">
                    <svg fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                    45 minutes
                </div>
                <p class="service-desc">Maquillage sur mesure pour vos événements spéciaux par nos experts.</p>
                <div class="service-footer">
                    <div class="service-price">€75 <span>/ séance</span></div>
                    <button class="book-btn" onclick="event.stopPropagation(); window.location.href='{{ route('demo.plateforme-booking.reservation') }}'">Réserver</button>
                </div>
            </div>

            <div class="service-card" data-category="wellness" onclick="bookService('Yoga Privé')">
                <div class="service-icon">🧘</div>
                <h3 class="service-name">Séance Yoga Privée</h3>
                <div class="service-duration">
                    <svg fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                    60 minutes
                </div>
                <p class="service-desc">Cours de yoga personnalisé avec un instructeur dédié pour vos objectifs.</p>
                <div class="service-footer">
                    <div class="service-price">€55 <span>/ séance</span></div>
                    <button class="book-btn" onclick="event.stopPropagation(); window.location.href='{{ route('demo.plateforme-booking.reservation') }}'">Réserver</button>
                </div>
            </div>
        </div>

        <div class="features-section">
            <h2 class="features-title">Pourquoi nous choisir?</h2>
            <div class="features-grid">
                <div class="feature-card">
                    <div class="feature-icon">
                        <svg fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                    </div>
                    <h3>Réservation 24/7</h3>
                    <p>Réservez vos créneaux en ligne à tout moment, même en dehors des heures d'ouverture.</p>
                </div>
                <div class="feature-card">
                    <div class="feature-icon">
                        <svg fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z"/></svg>
                    </div>
                    <h3>Experts certifiés</h3>
                    <p>Notre équipe de professionnels qualifiés garantit des prestations de qualité.</p>
                </div>
                <div class="feature-card">
                    <div class="feature-icon">
                        <svg fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4.318 6.318a4.5 4.5 0 000 6.364L12 20.364l7.682-7.682a4.5 4.5 0 00-6.364-6.364L12 7.636l-1.318-1.318a4.5 4.5 0 00-6.364 0z"/></svg>
                    </div>
                    <h3>Satisfaction garantie</h3>
                    <p>Votre bien-être est notre priorité, satisfaction garantie ou remboursé.</p>
                </div>
                <div class="feature-card">
                    <div class="feature-icon">
                        <svg fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 5v2m0 4v2m0 4v2M5 5a2 2 0 00-2 2v3a2 2 0 110 4v3a2 2 0 002 2h14a2 2 0 002-2v-3a2 2 0 110-4V7a2 2 0 00-2-2H5z"/></svg>
                    </div>
                    <h3>Offres exclusives</h3>
                    <p>Profitez de réductions et offres spéciales pour nos membres fidèles.</p>
                </div>
            </div>
        </div>
    </main>

    <script>
        function filterServices(category, btn) {
            document.querySelectorAll('.category-btn').forEach(b => b.classList.remove('active'));
            btn.classList.add('active');

            document.querySelectorAll('.service-card').forEach(card => {
                if (category === 'all' || card.dataset.category === category) {
                    card.style.display = 'block';
                    gsap.from(card, { y: 20, opacity: 0, duration: 0.4, ease: 'power2.out' });
                } else {
                    card.style.display = 'none';
                }
            });
        }

        function bookService(name) {
            window.location.href = '/demo/plateforme-booking/reservation?service=' + encodeURIComponent(name);
        }

        gsap.from('.service-card', { y: 40, opacity: 0, duration: 0.6, stagger: 0.1, ease: 'power3.out' });
        gsap.from('.feature-card', { y: 30, opacity: 0, duration: 0.5, stagger: 0.1, delay: 0.3, ease: 'power2.out' });
    </script>
</body>
</html>
