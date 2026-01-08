<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Robe Élégante Soirée | LUXE Studio</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link href="https://fonts.googleapis.com/css2?family=Cormorant+Garamond:wght@400;500;600;700&family=Montserrat:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <script src="https://cdnjs.cloudflare.com/ajax/libs/gsap/3.12.2/gsap.min.js"></script>
    <style>
        * { margin: 0; padding: 0; box-sizing: border-box; }
        :root { --black: #0a0a0a; --dark: #141414; --gold: #c9a962; --gold-light: #e0c78a; --white: #ffffff; --gray: #888888; }
        body { font-family: 'Montserrat', sans-serif; background: var(--black); color: var(--white); }

        .navbar { position: fixed; top: 0; left: 0; right: 0; z-index: 100; padding: 20px 60px; display: flex; justify-content: space-between; align-items: center; background: rgba(10,10,10,0.95); backdrop-filter: blur(20px); border-bottom: 1px solid rgba(201,169,98,0.1); }
        .logo { font-family: 'Cormorant Garamond', serif; font-size: 1.8rem; font-weight: 600; color: var(--white); text-decoration: none; letter-spacing: 4px; }
        .logo span { color: var(--gold); }
        .nav-menu { display: flex; gap: 40px; list-style: none; }
        .nav-menu a { color: #ccc; text-decoration: none; font-size: 0.85rem; font-weight: 500; letter-spacing: 1px; text-transform: uppercase; transition: color 0.3s; }
        .nav-menu a:hover { color: var(--gold); }
        .nav-actions { display: flex; align-items: center; gap: 24px; }
        .nav-icon { color: var(--white); cursor: pointer; position: relative; }
        .nav-icon:hover { color: var(--gold); }
        .cart-count { position: absolute; top: -8px; right: -8px; background: var(--gold); color: var(--black); font-size: 0.65rem; font-weight: 700; width: 18px; height: 18px; border-radius: 50%; display: flex; align-items: center; justify-content: center; }

        .main { padding-top: 100px; }

        .breadcrumb { padding: 24px 60px; display: flex; gap: 12px; font-size: 0.85rem; color: var(--gray); }
        .breadcrumb a { color: var(--gray); text-decoration: none; }
        .breadcrumb a:hover { color: var(--gold); }
        .breadcrumb span { color: var(--white); }

        .product-page { display: grid; grid-template-columns: 1fr 1fr; gap: 60px; padding: 0 60px 80px; }

        .product-gallery { position: sticky; top: 120px; height: fit-content; }
        .main-image { aspect-ratio: 3/4; background: var(--dark); margin-bottom: 16px; overflow: hidden; }
        .main-image img { width: 100%; height: 100%; object-fit: cover; transition: transform 0.5s; cursor: zoom-in; }
        .main-image:hover img { transform: scale(1.1); }
        .thumbnails { display: flex; gap: 12px; }
        .thumb { width: 80px; height: 100px; background: var(--dark); cursor: pointer; border: 2px solid transparent; overflow: hidden; transition: all 0.3s; }
        .thumb:hover, .thumb.active { border-color: var(--gold); }
        .thumb img { width: 100%; height: 100%; object-fit: cover; }

        .product-details { padding-top: 20px; }
        .product-brand { font-size: 0.8rem; color: var(--gold); letter-spacing: 3px; text-transform: uppercase; margin-bottom: 12px; }
        .product-title { font-family: 'Cormorant Garamond', serif; font-size: 2.5rem; font-weight: 500; margin-bottom: 16px; line-height: 1.2; }
        .product-price { font-size: 1.8rem; font-weight: 600; margin-bottom: 24px; }
        .product-price .old { color: var(--gray); text-decoration: line-through; font-weight: 400; margin-right: 12px; }
        .product-desc { color: var(--gray); font-size: 0.95rem; line-height: 1.8; margin-bottom: 32px; }

        .option-group { margin-bottom: 28px; }
        .option-label { display: flex; justify-content: space-between; font-size: 0.8rem; letter-spacing: 1px; text-transform: uppercase; margin-bottom: 12px; color: var(--gray); }
        .option-label a { color: var(--gold); text-decoration: underline; }

        .color-options { display: flex; gap: 12px; }
        .color-btn { width: 36px; height: 36px; border-radius: 50%; border: 2px solid transparent; cursor: pointer; transition: all 0.3s; position: relative; }
        .color-btn:hover, .color-btn.active { border-color: var(--gold); transform: scale(1.1); }
        .color-btn::after { content: attr(data-name); position: absolute; bottom: -24px; left: 50%; transform: translateX(-50%); font-size: 0.7rem; white-space: nowrap; opacity: 0; transition: opacity 0.3s; }
        .color-btn:hover::after { opacity: 1; }

        .size-options { display: flex; gap: 10px; }
        .size-btn { min-width: 56px; height: 48px; background: transparent; border: 1px solid rgba(255,255,255,0.3); color: var(--white); font-size: 0.9rem; cursor: pointer; transition: all 0.3s; }
        .size-btn:hover, .size-btn.active { border-color: var(--gold); color: var(--gold); }
        .size-btn.disabled { opacity: 0.3; cursor: not-allowed; text-decoration: line-through; }

        .quantity-row { display: flex; gap: 16px; align-items: center; margin-bottom: 28px; }
        .quantity-control { display: flex; border: 1px solid rgba(255,255,255,0.3); }
        .qty-btn { width: 48px; height: 48px; background: transparent; border: none; color: var(--white); font-size: 1.2rem; cursor: pointer; }
        .qty-btn:hover { color: var(--gold); }
        .qty-value { width: 60px; display: flex; align-items: center; justify-content: center; font-size: 1rem; border-left: 1px solid rgba(255,255,255,0.3); border-right: 1px solid rgba(255,255,255,0.3); }

        .stock-info { display: flex; align-items: center; gap: 8px; color: #10b981; font-size: 0.85rem; }
        .stock-dot { width: 8px; height: 8px; background: #10b981; border-radius: 50%; }

        .action-buttons { display: flex; gap: 16px; margin-bottom: 32px; }
        .add-cart-btn { flex: 1; padding: 18px; background: var(--gold); border: none; color: var(--black); font-size: 0.95rem; font-weight: 600; letter-spacing: 2px; text-transform: uppercase; cursor: pointer; transition: all 0.3s; }
        .add-cart-btn:hover { background: var(--gold-light); }
        .wishlist-btn { width: 56px; background: transparent; border: 1px solid var(--gold); color: var(--gold); cursor: pointer; display: flex; align-items: center; justify-content: center; transition: all 0.3s; }
        .wishlist-btn:hover { background: var(--gold); color: var(--black); }

        .product-features { display: grid; grid-template-columns: repeat(3, 1fr); gap: 20px; padding: 24px 0; border-top: 1px solid rgba(255,255,255,0.1); border-bottom: 1px solid rgba(255,255,255,0.1); margin-bottom: 32px; }
        .feature { display: flex; align-items: center; gap: 12px; font-size: 0.85rem; color: var(--gray); }
        .feature svg { color: var(--gold); }

        .accordion { border-top: 1px solid rgba(255,255,255,0.1); }
        .accordion-item { border-bottom: 1px solid rgba(255,255,255,0.1); }
        .accordion-header { display: flex; justify-content: space-between; align-items: center; padding: 20px 0; cursor: pointer; font-size: 0.9rem; font-weight: 500; letter-spacing: 1px; text-transform: uppercase; }
        .accordion-header:hover { color: var(--gold); }
        .accordion-content { max-height: 0; overflow: hidden; transition: max-height 0.3s ease; }
        .accordion-content.active { max-height: 300px; }
        .accordion-inner { padding-bottom: 20px; color: var(--gray); font-size: 0.9rem; line-height: 1.8; }

        .related-section { padding: 80px 60px; }
        .section-title { font-family: 'Cormorant Garamond', serif; font-size: 2rem; text-align: center; margin-bottom: 48px; }
        .related-grid { display: grid; grid-template-columns: repeat(4, 1fr); gap: 30px; }
        .related-card { cursor: pointer; }
        .related-image { aspect-ratio: 3/4; background: var(--dark); overflow: hidden; margin-bottom: 16px; }
        .related-image img { width: 100%; height: 100%; object-fit: cover; transition: transform 0.5s; }
        .related-card:hover .related-image img { transform: scale(1.08); }
        .related-info { text-align: center; }
        .related-name { font-size: 0.9rem; margin-bottom: 8px; }
        .related-price { font-weight: 600; }

        @media (max-width: 1024px) { .product-page { grid-template-columns: 1fr; } .product-gallery { position: relative; top: 0; } }
        @media (max-width: 768px) { .navbar, .breadcrumb, .product-page, .related-section { padding-left: 24px; padding-right: 24px; } .related-grid { grid-template-columns: repeat(2, 1fr); } .nav-menu { display: none; } }
    </style>
</head>
<body>
    <nav class="navbar">
        <a href="{{ route('demo.ecommerce-mode') }}" class="logo">LUXE<span>.</span></a>
        <ul class="nav-menu">
            <li><a href="{{ route('demo.ecommerce-mode') }}">Accueil</a></li>
            <li><a href="{{ route('demo.ecommerce-mode.catalogue') }}">Catalogue</a></li>
            <li><a href="#">Collections</a></li>
            <li><a href="#">Lookbook</a></li>
        </ul>
        <div class="nav-actions">
            <div class="nav-icon"><svg fill="none" stroke="currentColor" viewBox="0 0 24 24" width="22" height="22"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/></svg></div>
            <div class="nav-icon"><svg fill="none" stroke="currentColor" viewBox="0 0 24 24" width="22" height="22"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"/></svg></div>
            <a href="{{ route('demo.ecommerce-mode.panier') }}" class="nav-icon">
                <svg fill="none" stroke="currentColor" viewBox="0 0 24 24" width="22" height="22"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M16 11V7a4 4 0 00-8 0v4M5 9h14l1 12H4L5 9z"/></svg>
                <span class="cart-count">3</span>
            </a>
        </div>
    </nav>

    <main class="main">
        <div class="breadcrumb">
            <a href="{{ route('demo.ecommerce-mode') }}">Accueil</a> / <a href="{{ route('demo.ecommerce-mode.catalogue') }}">Robes</a> / <span>Robe Élégante Soirée</span>
        </div>

        <div class="product-page">
            <div class="product-gallery">
                <div class="main-image">
                    <img id="mainImage" src="https://images.unsplash.com/photo-1595777457583-95e059d581b8?w=800&h=1000&fit=crop" alt="Robe">
                </div>
                <div class="thumbnails">
                    <div class="thumb active" onclick="changeImage(this, 'https://images.unsplash.com/photo-1595777457583-95e059d581b8?w=800&h=1000&fit=crop')">
                        <img src="https://images.unsplash.com/photo-1595777457583-95e059d581b8?w=100&h=130&fit=crop" alt="">
                    </div>
                    <div class="thumb" onclick="changeImage(this, 'https://images.unsplash.com/photo-1566174053879-31528523f8ae?w=800&h=1000&fit=crop')">
                        <img src="https://images.unsplash.com/photo-1566174053879-31528523f8ae?w=100&h=130&fit=crop" alt="">
                    </div>
                    <div class="thumb" onclick="changeImage(this, 'https://images.unsplash.com/photo-1515372039744-b8f02a3ae446?w=800&h=1000&fit=crop')">
                        <img src="https://images.unsplash.com/photo-1515372039744-b8f02a3ae446?w=100&h=130&fit=crop" alt="">
                    </div>
                    <div class="thumb" onclick="changeImage(this, 'https://images.unsplash.com/photo-1539008835657-9e8e9680c956?w=800&h=1000&fit=crop')">
                        <img src="https://images.unsplash.com/photo-1539008835657-9e8e9680c956?w=100&h=130&fit=crop" alt="">
                    </div>
                </div>
            </div>

            <div class="product-details">
                <div class="product-brand">LUXE Studio Collection</div>
                <h1 class="product-title">Robe Élégante Soirée</h1>
                <div class="product-price">€249.00</div>
                <p class="product-desc">Cette robe élégante est confectionnée dans un tissu fluide de haute qualité. Sa coupe sophistiquée épouse parfaitement la silhouette pour un look raffiné, idéal pour vos soirées les plus glamour.</p>

                <div class="option-group">
                    <div class="option-label"><span>Couleur: Noir</span></div>
                    <div class="color-options">
                        <button class="color-btn active" style="background: #000" data-name="Noir" onclick="selectColor(this)"></button>
                        <button class="color-btn" style="background: #8B0000" data-name="Bordeaux" onclick="selectColor(this)"></button>
                        <button class="color-btn" style="background: #1a1a4e" data-name="Marine" onclick="selectColor(this)"></button>
                        <button class="color-btn" style="background: #c9a962" data-name="Or" onclick="selectColor(this)"></button>
                    </div>
                </div>

                <div class="option-group">
                    <div class="option-label"><span>Taille</span><a href="#">Guide des tailles</a></div>
                    <div class="size-options">
                        <button class="size-btn" onclick="selectSize(this)">XS</button>
                        <button class="size-btn active" onclick="selectSize(this)">S</button>
                        <button class="size-btn" onclick="selectSize(this)">M</button>
                        <button class="size-btn" onclick="selectSize(this)">L</button>
                        <button class="size-btn disabled">XL</button>
                    </div>
                </div>

                <div class="quantity-row">
                    <div class="quantity-control">
                        <button class="qty-btn" onclick="updateQty(-1)">−</button>
                        <div class="qty-value" id="qtyValue">1</div>
                        <button class="qty-btn" onclick="updateQty(1)">+</button>
                    </div>
                    <div class="stock-info">
                        <span class="stock-dot"></span>
                        En stock - Expédition sous 24h
                    </div>
                </div>

                <div class="action-buttons">
                    <button class="add-cart-btn" onclick="addToCart()">Ajouter au panier</button>
                    <button class="wishlist-btn" onclick="toggleWishlist(this)">
                        <svg fill="none" stroke="currentColor" viewBox="0 0 24 24" width="22" height="22"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4.318 6.318a4.5 4.5 0 000 6.364L12 20.364l7.682-7.682a4.5 4.5 0 00-6.364-6.364L12 7.636l-1.318-1.318a4.5 4.5 0 00-6.364 0z"/></svg>
                    </button>
                </div>

                <div class="product-features">
                    <div class="feature">
                        <svg fill="none" stroke="currentColor" viewBox="0 0 24 24" width="20" height="20"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 8h14M5 8a2 2 0 110-4h14a2 2 0 110 4M5 8v10a2 2 0 002 2h10a2 2 0 002-2V8m-9 4h4"/></svg>
                        Livraison gratuite
                    </div>
                    <div class="feature">
                        <svg fill="none" stroke="currentColor" viewBox="0 0 24 24" width="20" height="20"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 4v5h.582m15.356 2A8.001 8.001 0 004.582 9m0 0H9m11 11v-5h-.581m0 0a8.003 8.003 0 01-15.357-2m15.357 2H15"/></svg>
                        Retours sous 30 jours
                    </div>
                    <div class="feature">
                        <svg fill="none" stroke="currentColor" viewBox="0 0 24 24" width="20" height="20"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z"/></svg>
                        Paiement sécurisé
                    </div>
                </div>

                <div class="accordion">
                    <div class="accordion-item">
                        <div class="accordion-header" onclick="toggleAccordion(this)">
                            Description
                            <svg fill="none" stroke="currentColor" viewBox="0 0 24 24" width="20" height="20"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"/></svg>
                        </div>
                        <div class="accordion-content active">
                            <div class="accordion-inner">
                                Cette robe de soirée incarne l'élégance intemporelle. Confectionnée dans un tissu fluide et soyeux, elle présente une coupe ajustée qui met en valeur la silhouette. Le décolleté raffiné et les détails soignés en font une pièce idéale pour vos événements les plus prestigieux.
                            </div>
                        </div>
                    </div>
                    <div class="accordion-item">
                        <div class="accordion-header" onclick="toggleAccordion(this)">
                            Composition & Entretien
                            <svg fill="none" stroke="currentColor" viewBox="0 0 24 24" width="20" height="20"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"/></svg>
                        </div>
                        <div class="accordion-content">
                            <div class="accordion-inner">
                                <strong>Composition:</strong> 95% Polyester, 5% Élasthanne<br><br>
                                <strong>Entretien:</strong> Lavage à la main recommandé. Ne pas blanchir. Repassage à basse température. Nettoyage à sec possible.
                            </div>
                        </div>
                    </div>
                    <div class="accordion-item">
                        <div class="accordion-header" onclick="toggleAccordion(this)">
                            Livraison & Retours
                            <svg fill="none" stroke="currentColor" viewBox="0 0 24 24" width="20" height="20"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"/></svg>
                        </div>
                        <div class="accordion-content">
                            <div class="accordion-inner">
                                <strong>Livraison:</strong> Gratuite à partir de 100€. Expédition sous 24-48h.<br><br>
                                <strong>Retours:</strong> Retours gratuits sous 30 jours. Les articles doivent être retournés dans leur état d'origine avec toutes les étiquettes.
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <section class="related-section">
            <h2 class="section-title">Vous aimerez aussi</h2>
            <div class="related-grid">
                <div class="related-card" onclick="location.href='/demo/ecommerce-mode/produit'">
                    <div class="related-image"><img src="https://images.unsplash.com/photo-1515372039744-b8f02a3ae446?w=400&h=500&fit=crop" alt=""></div>
                    <div class="related-info">
                        <div class="related-name">Robe Midi Fleurie</div>
                        <div class="related-price">€139.00</div>
                    </div>
                </div>
                <div class="related-card" onclick="location.href='/demo/ecommerce-mode/produit'">
                    <div class="related-image"><img src="https://images.unsplash.com/photo-1539008835657-9e8e9680c956?w=400&h=500&fit=crop" alt=""></div>
                    <div class="related-info">
                        <div class="related-name">Robe Cocktail Noire</div>
                        <div class="related-price">€329.00</div>
                    </div>
                </div>
                <div class="related-card" onclick="location.href='/demo/ecommerce-mode/produit'">
                    <div class="related-image"><img src="https://images.unsplash.com/photo-1496747611176-843222e1e57c?w=400&h=500&fit=crop" alt=""></div>
                    <div class="related-info">
                        <div class="related-name">Robe Longue Satin</div>
                        <div class="related-price">€489.00</div>
                    </div>
                </div>
                <div class="related-card" onclick="location.href='/demo/ecommerce-mode/produit'">
                    <div class="related-image"><img src="https://images.unsplash.com/photo-1518611012118-696072aa579a?w=400&h=500&fit=crop" alt=""></div>
                    <div class="related-info">
                        <div class="related-name">Robe Bustier Velours</div>
                        <div class="related-price">€279.00</div>
                    </div>
                </div>
            </div>
        </section>
    </main>

    <script>
        let qty = 1;

        function changeImage(thumb, src) {
            document.querySelectorAll('.thumb').forEach(t => t.classList.remove('active'));
            thumb.classList.add('active');
            gsap.to('#mainImage', { opacity: 0, duration: 0.2, onComplete: () => {
                document.getElementById('mainImage').src = src;
                gsap.to('#mainImage', { opacity: 1, duration: 0.3 });
            }});
        }

        function selectColor(btn) {
            document.querySelectorAll('.color-btn').forEach(b => b.classList.remove('active'));
            btn.classList.add('active');
        }

        function selectSize(btn) {
            if (btn.classList.contains('disabled')) return;
            document.querySelectorAll('.size-btn').forEach(b => b.classList.remove('active'));
            btn.classList.add('active');
        }

        function updateQty(delta) {
            qty = Math.max(1, qty + delta);
            document.getElementById('qtyValue').textContent = qty;
        }

        function addToCart() {
            showNotification('Article ajouté au panier');
        }

        function toggleWishlist(btn) {
            btn.classList.toggle('active');
            if (btn.classList.contains('active')) {
                btn.style.background = 'var(--gold)';
                btn.style.color = 'var(--black)';
                showNotification('Ajouté aux favoris');
            } else {
                btn.style.background = 'transparent';
                btn.style.color = 'var(--gold)';
            }
        }

        function toggleAccordion(header) {
            const content = header.nextElementSibling;
            const isActive = content.classList.contains('active');
            document.querySelectorAll('.accordion-content').forEach(c => c.classList.remove('active'));
            if (!isActive) content.classList.add('active');
        }

        function showNotification(msg) {
            const notif = document.createElement('div');
            notif.style.cssText = 'position:fixed;bottom:24px;left:50%;transform:translateX(-50%);background:var(--gold);color:var(--black);padding:16px 32px;font-weight:600;z-index:2000;';
            notif.textContent = msg;
            document.body.appendChild(notif);
            gsap.from(notif, { y: 20, opacity: 0, duration: 0.3 });
            setTimeout(() => gsap.to(notif, { y: 20, opacity: 0, duration: 0.3, onComplete: () => notif.remove() }), 2500);
        }

        gsap.from('.product-gallery', { x: -30, opacity: 0, duration: 0.8, ease: 'power3.out' });
        gsap.from('.product-details', { x: 30, opacity: 0, duration: 0.8, delay: 0.2, ease: 'power3.out' });
        gsap.from('.related-card', { y: 30, opacity: 0, duration: 0.6, stagger: 0.1, delay: 0.4, ease: 'power2.out' });
    </script>
</body>
</html>
