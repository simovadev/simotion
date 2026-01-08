<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Catalogue | LUXE Studio</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link href="https://fonts.googleapis.com/css2?family=Cormorant+Garamond:wght@400;500;600;700&family=Montserrat:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <script src="https://cdnjs.cloudflare.com/ajax/libs/gsap/3.12.2/gsap.min.js"></script>
    <style>
        * { margin: 0; padding: 0; box-sizing: border-box; }

        :root {
            --black: #0a0a0a;
            --dark: #141414;
            --gold: #c9a962;
            --gold-light: #e0c78a;
            --white: #ffffff;
            --gray: #888888;
            --gray-light: #cccccc;
        }

        body {
            font-family: 'Montserrat', sans-serif;
            background: var(--black);
            color: var(--white);
            min-height: 100vh;
        }

        /* Navigation */
        .navbar {
            position: fixed;
            top: 0;
            left: 0;
            right: 0;
            z-index: 100;
            padding: 20px 60px;
            display: flex;
            justify-content: space-between;
            align-items: center;
            background: rgba(10,10,10,0.95);
            backdrop-filter: blur(20px);
            border-bottom: 1px solid rgba(201,169,98,0.1);
        }

        .logo {
            font-family: 'Cormorant Garamond', serif;
            font-size: 1.8rem;
            font-weight: 600;
            color: var(--white);
            text-decoration: none;
            letter-spacing: 4px;
        }

        .logo span { color: var(--gold); }

        .nav-menu {
            display: flex;
            gap: 40px;
            list-style: none;
        }

        .nav-menu a {
            color: var(--gray-light);
            text-decoration: none;
            font-size: 0.85rem;
            font-weight: 500;
            letter-spacing: 1px;
            text-transform: uppercase;
            transition: color 0.3s ease;
        }

        .nav-menu a:hover, .nav-menu a.active { color: var(--gold); }

        .nav-actions {
            display: flex;
            align-items: center;
            gap: 24px;
        }

        .nav-icon {
            color: var(--white);
            cursor: pointer;
            position: relative;
            transition: color 0.3s ease;
        }

        .nav-icon:hover { color: var(--gold); }

        .cart-count {
            position: absolute;
            top: -8px;
            right: -8px;
            background: var(--gold);
            color: var(--black);
            font-size: 0.65rem;
            font-weight: 700;
            width: 18px;
            height: 18px;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
        }

        /* Main Content */
        .main { padding-top: 100px; }

        /* Filters Bar */
        .filters-bar {
            padding: 24px 60px;
            border-bottom: 1px solid rgba(255,255,255,0.08);
            display: flex;
            justify-content: space-between;
            align-items: center;
        }

        .breadcrumb {
            display: flex;
            align-items: center;
            gap: 12px;
            font-size: 0.85rem;
            color: var(--gray);
        }

        .breadcrumb a { color: var(--gray); text-decoration: none; }
        .breadcrumb a:hover { color: var(--gold); }
        .breadcrumb span { color: var(--white); }

        .filters-right {
            display: flex;
            gap: 20px;
            align-items: center;
        }

        .filter-btn {
            display: flex;
            align-items: center;
            gap: 8px;
            padding: 10px 20px;
            background: transparent;
            border: 1px solid rgba(255,255,255,0.2);
            color: var(--white);
            font-size: 0.85rem;
            cursor: pointer;
            transition: all 0.3s ease;
        }

        .filter-btn:hover {
            border-color: var(--gold);
            color: var(--gold);
        }

        .sort-select {
            padding: 10px 16px;
            background: transparent;
            border: 1px solid rgba(255,255,255,0.2);
            color: var(--white);
            font-size: 0.85rem;
            cursor: pointer;
        }

        .sort-select option { background: var(--dark); }

        .view-toggle {
            display: flex;
            gap: 8px;
        }

        .view-btn {
            width: 36px;
            height: 36px;
            border: 1px solid rgba(255,255,255,0.2);
            background: transparent;
            color: var(--gray);
            cursor: pointer;
            display: flex;
            align-items: center;
            justify-content: center;
            transition: all 0.3s ease;
        }

        .view-btn.active, .view-btn:hover {
            border-color: var(--gold);
            color: var(--gold);
        }

        /* Categories */
        .categories-section {
            padding: 40px 60px;
        }

        .categories-grid {
            display: flex;
            gap: 20px;
            overflow-x: auto;
            padding-bottom: 10px;
        }

        .category-card {
            min-width: 200px;
            padding: 30px;
            background: linear-gradient(135deg, rgba(201,169,98,0.1) 0%, rgba(20,20,20,0.8) 100%);
            border: 1px solid rgba(201,169,98,0.2);
            text-align: center;
            cursor: pointer;
            transition: all 0.3s ease;
        }

        .category-card:hover {
            border-color: var(--gold);
            transform: translateY(-5px);
        }

        .category-card.active {
            background: linear-gradient(135deg, rgba(201,169,98,0.3) 0%, rgba(20,20,20,0.9) 100%);
            border-color: var(--gold);
        }

        .category-icon {
            font-size: 2rem;
            margin-bottom: 12px;
        }

        .category-name {
            font-size: 0.9rem;
            font-weight: 600;
            letter-spacing: 1px;
            text-transform: uppercase;
            margin-bottom: 4px;
        }

        .category-count {
            font-size: 0.75rem;
            color: var(--gray);
        }

        /* Products Grid */
        .products-section {
            padding: 40px 60px 80px;
        }

        .section-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 32px;
        }

        .section-header h2 {
            font-family: 'Cormorant Garamond', serif;
            font-size: 2rem;
            font-weight: 500;
        }

        .results-count {
            color: var(--gray);
            font-size: 0.9rem;
        }

        .products-grid {
            display: grid;
            grid-template-columns: repeat(4, 1fr);
            gap: 30px;
        }

        .product-card {
            position: relative;
            cursor: pointer;
        }

        .product-image {
            position: relative;
            aspect-ratio: 3/4;
            background: var(--dark);
            overflow: hidden;
            margin-bottom: 16px;
        }

        .product-image img {
            width: 100%;
            height: 100%;
            object-fit: cover;
            transition: transform 0.6s ease;
        }

        .product-card:hover .product-image img {
            transform: scale(1.08);
        }

        .product-overlay {
            position: absolute;
            inset: 0;
            background: rgba(0,0,0,0.4);
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 12px;
            opacity: 0;
            transition: opacity 0.3s ease;
        }

        .product-card:hover .product-overlay { opacity: 1; }

        .overlay-btn {
            width: 48px;
            height: 48px;
            background: var(--white);
            border: none;
            display: flex;
            align-items: center;
            justify-content: center;
            cursor: pointer;
            transition: all 0.3s ease;
        }

        .overlay-btn:hover {
            background: var(--gold);
            color: var(--white);
        }

        .product-badge {
            position: absolute;
            top: 16px;
            left: 16px;
            padding: 6px 12px;
            font-size: 0.7rem;
            font-weight: 600;
            letter-spacing: 1px;
            text-transform: uppercase;
        }

        .product-badge.new { background: var(--gold); color: var(--black); }
        .product-badge.sale { background: #dc3545; color: var(--white); }
        .product-badge.exclusive { background: var(--black); color: var(--gold); border: 1px solid var(--gold); }

        .product-wishlist {
            position: absolute;
            top: 16px;
            right: 16px;
            width: 36px;
            height: 36px;
            background: rgba(0,0,0,0.5);
            border: none;
            color: var(--white);
            cursor: pointer;
            display: flex;
            align-items: center;
            justify-content: center;
            opacity: 0;
            transition: all 0.3s ease;
        }

        .product-card:hover .product-wishlist { opacity: 1; }
        .product-wishlist:hover { background: var(--gold); }
        .product-wishlist.active { background: var(--gold); opacity: 1; }

        .product-info { text-align: center; }

        .product-brand {
            font-size: 0.7rem;
            color: var(--gold);
            letter-spacing: 2px;
            text-transform: uppercase;
            margin-bottom: 6px;
        }

        .product-name {
            font-size: 0.95rem;
            font-weight: 500;
            margin-bottom: 8px;
        }

        .product-price {
            font-size: 1rem;
            font-weight: 600;
        }

        .product-price .old-price {
            color: var(--gray);
            text-decoration: line-through;
            margin-right: 8px;
            font-weight: 400;
        }

        .product-colors {
            display: flex;
            justify-content: center;
            gap: 8px;
            margin-top: 12px;
        }

        .color-dot {
            width: 14px;
            height: 14px;
            border-radius: 50%;
            border: 1px solid rgba(255,255,255,0.3);
            cursor: pointer;
        }

        .color-dot:hover { border-color: var(--gold); }

        /* Load More */
        .load-more {
            text-align: center;
            margin-top: 60px;
        }

        .load-more-btn {
            padding: 16px 48px;
            background: transparent;
            border: 1px solid var(--gold);
            color: var(--gold);
            font-size: 0.9rem;
            font-weight: 600;
            letter-spacing: 2px;
            text-transform: uppercase;
            cursor: pointer;
            transition: all 0.3s ease;
        }

        .load-more-btn:hover {
            background: var(--gold);
            color: var(--black);
        }

        /* Quick View Modal */
        .modal-overlay {
            position: fixed;
            inset: 0;
            background: rgba(0,0,0,0.9);
            z-index: 1000;
            display: flex;
            align-items: center;
            justify-content: center;
            opacity: 0;
            visibility: hidden;
            transition: all 0.3s ease;
        }

        .modal-overlay.active { opacity: 1; visibility: visible; }

        .quick-view-modal {
            background: var(--dark);
            width: 90%;
            max-width: 1000px;
            display: grid;
            grid-template-columns: 1fr 1fr;
            position: relative;
            transform: scale(0.9);
            transition: transform 0.3s ease;
        }

        .modal-overlay.active .quick-view-modal { transform: scale(1); }

        .modal-close {
            position: absolute;
            top: 20px;
            right: 20px;
            width: 40px;
            height: 40px;
            background: transparent;
            border: 1px solid rgba(255,255,255,0.3);
            color: var(--white);
            cursor: pointer;
            z-index: 10;
        }

        .modal-close:hover { border-color: var(--gold); color: var(--gold); }

        .modal-image {
            aspect-ratio: 3/4;
            background: var(--black);
        }

        .modal-image img {
            width: 100%;
            height: 100%;
            object-fit: cover;
        }

        .modal-content {
            padding: 48px;
            display: flex;
            flex-direction: column;
        }

        .modal-brand {
            font-size: 0.75rem;
            color: var(--gold);
            letter-spacing: 3px;
            text-transform: uppercase;
            margin-bottom: 12px;
        }

        .modal-name {
            font-family: 'Cormorant Garamond', serif;
            font-size: 2rem;
            font-weight: 500;
            margin-bottom: 16px;
        }

        .modal-price {
            font-size: 1.5rem;
            font-weight: 600;
            margin-bottom: 24px;
        }

        .modal-desc {
            color: var(--gray);
            font-size: 0.9rem;
            line-height: 1.7;
            margin-bottom: 32px;
        }

        .modal-options { margin-bottom: 32px; }

        .option-label {
            font-size: 0.8rem;
            letter-spacing: 1px;
            text-transform: uppercase;
            margin-bottom: 12px;
            color: var(--gray);
        }

        .size-options {
            display: flex;
            gap: 10px;
        }

        .size-btn {
            width: 48px;
            height: 48px;
            background: transparent;
            border: 1px solid rgba(255,255,255,0.3);
            color: var(--white);
            font-size: 0.85rem;
            cursor: pointer;
            transition: all 0.3s ease;
        }

        .size-btn:hover, .size-btn.active {
            border-color: var(--gold);
            color: var(--gold);
        }

        .size-btn.disabled {
            opacity: 0.3;
            cursor: not-allowed;
        }

        .modal-actions {
            display: flex;
            gap: 16px;
            margin-top: auto;
        }

        .add-to-cart-btn {
            flex: 1;
            padding: 18px;
            background: var(--gold);
            border: none;
            color: var(--black);
            font-size: 0.9rem;
            font-weight: 600;
            letter-spacing: 2px;
            text-transform: uppercase;
            cursor: pointer;
            transition: all 0.3s ease;
        }

        .add-to-cart-btn:hover {
            background: var(--gold-light);
        }

        .wishlist-btn {
            width: 56px;
            background: transparent;
            border: 1px solid var(--gold);
            color: var(--gold);
            cursor: pointer;
            transition: all 0.3s ease;
        }

        .wishlist-btn:hover {
            background: var(--gold);
            color: var(--black);
        }

        /* Cart Sidebar */
        .cart-sidebar {
            position: fixed;
            top: 0;
            right: 0;
            width: 420px;
            height: 100vh;
            background: var(--dark);
            z-index: 1001;
            transform: translateX(100%);
            transition: transform 0.4s ease;
            display: flex;
            flex-direction: column;
        }

        .cart-sidebar.active { transform: translateX(0); }

        .cart-header {
            padding: 24px;
            border-bottom: 1px solid rgba(255,255,255,0.1);
            display: flex;
            justify-content: space-between;
            align-items: center;
        }

        .cart-header h3 {
            font-family: 'Cormorant Garamond', serif;
            font-size: 1.5rem;
        }

        .cart-close {
            background: transparent;
            border: none;
            color: var(--white);
            cursor: pointer;
        }

        .cart-items {
            flex: 1;
            overflow-y: auto;
            padding: 24px;
        }

        .cart-item {
            display: flex;
            gap: 16px;
            padding-bottom: 20px;
            margin-bottom: 20px;
            border-bottom: 1px solid rgba(255,255,255,0.1);
        }

        .cart-item-image {
            width: 80px;
            height: 100px;
            background: var(--black);
        }

        .cart-item-image img {
            width: 100%;
            height: 100%;
            object-fit: cover;
        }

        .cart-item-info { flex: 1; }
        .cart-item-name { font-size: 0.9rem; margin-bottom: 4px; }
        .cart-item-details { font-size: 0.8rem; color: var(--gray); margin-bottom: 12px; }

        .cart-item-bottom {
            display: flex;
            justify-content: space-between;
            align-items: center;
        }

        .quantity-control {
            display: flex;
            align-items: center;
            border: 1px solid rgba(255,255,255,0.2);
        }

        .qty-btn {
            width: 32px;
            height: 32px;
            background: transparent;
            border: none;
            color: var(--white);
            cursor: pointer;
        }

        .qty-btn:hover { color: var(--gold); }

        .qty-value {
            width: 40px;
            text-align: center;
            font-size: 0.9rem;
        }

        .cart-item-price { font-weight: 600; }

        .cart-footer {
            padding: 24px;
            border-top: 1px solid rgba(255,255,255,0.1);
        }

        .cart-subtotal {
            display: flex;
            justify-content: space-between;
            margin-bottom: 20px;
            font-size: 1.1rem;
        }

        .cart-subtotal span:last-child { font-weight: 600; }

        .checkout-btn {
            width: 100%;
            padding: 18px;
            background: var(--gold);
            border: none;
            color: var(--black);
            font-size: 0.9rem;
            font-weight: 600;
            letter-spacing: 2px;
            text-transform: uppercase;
            cursor: pointer;
            transition: all 0.3s ease;
            text-decoration: none;
            display: block;
            text-align: center;
        }

        .checkout-btn:hover { background: var(--gold-light); }

        .continue-shopping {
            display: block;
            text-align: center;
            margin-top: 16px;
            color: var(--gray);
            font-size: 0.85rem;
            cursor: pointer;
        }

        .continue-shopping:hover { color: var(--gold); }

        /* Overlay */
        .overlay {
            position: fixed;
            inset: 0;
            background: rgba(0,0,0,0.7);
            z-index: 1000;
            opacity: 0;
            visibility: hidden;
            transition: all 0.3s ease;
        }

        .overlay.active { opacity: 1; visibility: visible; }

        /* Responsive */
        @media (max-width: 1200px) {
            .products-grid { grid-template-columns: repeat(3, 1fr); }
        }

        @media (max-width: 992px) {
            .products-grid { grid-template-columns: repeat(2, 1fr); }
            .quick-view-modal { grid-template-columns: 1fr; max-width: 500px; }
            .modal-image { max-height: 400px; }
        }

        @media (max-width: 768px) {
            .navbar { padding: 16px 24px; }
            .nav-menu { display: none; }
            .filters-bar { padding: 16px 24px; flex-wrap: wrap; gap: 16px; }
            .categories-section { padding: 24px; }
            .products-section { padding: 24px; }
            .products-grid { gap: 20px; }
            .cart-sidebar { width: 100%; }
        }

        @media (max-width: 576px) {
            .products-grid { grid-template-columns: 1fr; }
        }
    </style>
</head>
<body>
    <!-- Navigation -->
    <nav class="navbar">
        <a href="{{ route('demo.ecommerce-mode') }}" class="logo">LUXE<span>.</span></a>
        <ul class="nav-menu">
            <li><a href="{{ route('demo.ecommerce-mode') }}">Accueil</a></li>
            <li><a href="{{ route('demo.ecommerce-mode.catalogue') }}" class="active">Catalogue</a></li>
            <li><a href="#">Collections</a></li>
            <li><a href="#">Lookbook</a></li>
        </ul>
        <div class="nav-actions">
            <div class="nav-icon">
                <svg fill="none" stroke="currentColor" viewBox="0 0 24 24" width="22" height="22"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/></svg>
            </div>
            <div class="nav-icon">
                <svg fill="none" stroke="currentColor" viewBox="0 0 24 24" width="22" height="22"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"/></svg>
            </div>
            <div class="nav-icon" onclick="toggleCart()">
                <svg fill="none" stroke="currentColor" viewBox="0 0 24 24" width="22" height="22"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M16 11V7a4 4 0 00-8 0v4M5 9h14l1 12H4L5 9z"/></svg>
                <span class="cart-count" id="cartCount">3</span>
            </div>
        </div>
    </nav>

    <!-- Main Content -->
    <main class="main">
        <!-- Filters Bar -->
        <div class="filters-bar">
            <div class="breadcrumb">
                <a href="{{ route('demo.ecommerce-mode') }}">Accueil</a>
                <span>/</span>
                <span>Catalogue</span>
            </div>
            <div class="filters-right">
                <button class="filter-btn" onclick="toggleFilters()">
                    <svg fill="none" stroke="currentColor" viewBox="0 0 24 24" width="18" height="18"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 4a1 1 0 011-1h16a1 1 0 011 1v2.586a1 1 0 01-.293.707l-6.414 6.414a1 1 0 00-.293.707V17l-4 4v-6.586a1 1 0 00-.293-.707L3.293 7.293A1 1 0 013 6.586V4z"/></svg>
                    Filtres
                </button>
                <select class="sort-select" onchange="sortProducts(this.value)">
                    <option>Trier par: Nouveautés</option>
                    <option>Prix: Croissant</option>
                    <option>Prix: Décroissant</option>
                    <option>Popularité</option>
                </select>
                <div class="view-toggle">
                    <button class="view-btn active" onclick="setView('grid')">
                        <svg fill="none" stroke="currentColor" viewBox="0 0 24 24" width="18" height="18"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2H6a2 2 0 01-2-2V6zM14 6a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2h-2a2 2 0 01-2-2V6zM4 16a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2H6a2 2 0 01-2-2v-2zM14 16a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2h-2a2 2 0 01-2-2v-2z"/></svg>
                    </button>
                    <button class="view-btn" onclick="setView('list')">
                        <svg fill="none" stroke="currentColor" viewBox="0 0 24 24" width="18" height="18"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16"/></svg>
                    </button>
                </div>
            </div>
        </div>

        <!-- Categories -->
        <section class="categories-section">
            <div class="categories-grid">
                <div class="category-card active" onclick="selectCategory(this)">
                    <div class="category-icon">👗</div>
                    <div class="category-name">Robes</div>
                    <div class="category-count">24 articles</div>
                </div>
                <div class="category-card" onclick="selectCategory(this)">
                    <div class="category-icon">👔</div>
                    <div class="category-name">Tops</div>
                    <div class="category-count">18 articles</div>
                </div>
                <div class="category-card" onclick="selectCategory(this)">
                    <div class="category-icon">👖</div>
                    <div class="category-name">Pantalons</div>
                    <div class="category-count">15 articles</div>
                </div>
                <div class="category-card" onclick="selectCategory(this)">
                    <div class="category-icon">🧥</div>
                    <div class="category-name">Vestes</div>
                    <div class="category-count">12 articles</div>
                </div>
                <div class="category-card" onclick="selectCategory(this)">
                    <div class="category-icon">👜</div>
                    <div class="category-name">Accessoires</div>
                    <div class="category-count">32 articles</div>
                </div>
                <div class="category-card" onclick="selectCategory(this)">
                    <div class="category-icon">👠</div>
                    <div class="category-name">Chaussures</div>
                    <div class="category-count">21 articles</div>
                </div>
            </div>
        </section>

        <!-- Products -->
        <section class="products-section">
            <div class="section-header">
                <h2>Robes</h2>
                <div class="results-count">24 articles</div>
            </div>
            <div class="products-grid" id="productsGrid">
                <!-- Product 1 -->
                <div class="product-card" onclick="openQuickView(this)">
                    <div class="product-image">
                        <img src="https://images.unsplash.com/photo-1595777457583-95e059d581b8?w=400&h=600&fit=crop" alt="Robe">
                        <span class="product-badge new">Nouveau</span>
                        <button class="product-wishlist" onclick="toggleWishlist(event, this)">
                            <svg fill="none" stroke="currentColor" viewBox="0 0 24 24" width="18" height="18"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4.318 6.318a4.5 4.5 0 000 6.364L12 20.364l7.682-7.682a4.5 4.5 0 00-6.364-6.364L12 7.636l-1.318-1.318a4.5 4.5 0 00-6.364 0z"/></svg>
                        </button>
                        <div class="product-overlay">
                            <button class="overlay-btn">
                                <svg fill="none" stroke="currentColor" viewBox="0 0 24 24" width="20" height="20"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"/></svg>
                            </button>
                            <button class="overlay-btn" onclick="addToCart(event)">
                                <svg fill="none" stroke="currentColor" viewBox="0 0 24 24" width="20" height="20"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 11V7a4 4 0 00-8 0v4M5 9h14l1 12H4L5 9z"/></svg>
                            </button>
                        </div>
                    </div>
                    <div class="product-info">
                        <div class="product-brand">LUXE Studio</div>
                        <div class="product-name">Robe Élégante Soirée</div>
                        <div class="product-price">€249.00</div>
                        <div class="product-colors">
                            <span class="color-dot" style="background: #000"></span>
                            <span class="color-dot" style="background: #8B0000"></span>
                            <span class="color-dot" style="background: #1a1a4e"></span>
                        </div>
                    </div>
                </div>

                <!-- Product 2 -->
                <div class="product-card" onclick="openQuickView(this)">
                    <div class="product-image">
                        <img src="https://images.unsplash.com/photo-1515372039744-b8f02a3ae446?w=400&h=600&fit=crop" alt="Robe">
                        <span class="product-badge sale">-30%</span>
                        <button class="product-wishlist active" onclick="toggleWishlist(event, this)">
                            <svg fill="currentColor" viewBox="0 0 24 24" width="18" height="18"><path d="M4.318 6.318a4.5 4.5 0 000 6.364L12 20.364l7.682-7.682a4.5 4.5 0 00-6.364-6.364L12 7.636l-1.318-1.318a4.5 4.5 0 00-6.364 0z"/></svg>
                        </button>
                        <div class="product-overlay">
                            <button class="overlay-btn">
                                <svg fill="none" stroke="currentColor" viewBox="0 0 24 24" width="20" height="20"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"/></svg>
                            </button>
                            <button class="overlay-btn" onclick="addToCart(event)">
                                <svg fill="none" stroke="currentColor" viewBox="0 0 24 24" width="20" height="20"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 11V7a4 4 0 00-8 0v4M5 9h14l1 12H4L5 9z"/></svg>
                            </button>
                        </div>
                    </div>
                    <div class="product-info">
                        <div class="product-brand">LUXE Studio</div>
                        <div class="product-name">Robe Midi Fleurie</div>
                        <div class="product-price"><span class="old-price">€199.00</span>€139.00</div>
                        <div class="product-colors">
                            <span class="color-dot" style="background: #f5e6d3"></span>
                            <span class="color-dot" style="background: #4a6741"></span>
                        </div>
                    </div>
                </div>

                <!-- Product 3-8 (simplified) -->
                <div class="product-card" onclick="openQuickView(this)">
                    <div class="product-image">
                        <img src="https://images.unsplash.com/photo-1539008835657-9e8e9680c956?w=400&h=600&fit=crop" alt="Robe">
                        <button class="product-wishlist" onclick="toggleWishlist(event, this)">
                            <svg fill="none" stroke="currentColor" viewBox="0 0 24 24" width="18" height="18"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4.318 6.318a4.5 4.5 0 000 6.364L12 20.364l7.682-7.682a4.5 4.5 0 00-6.364-6.364L12 7.636l-1.318-1.318a4.5 4.5 0 00-6.364 0z"/></svg>
                        </button>
                        <div class="product-overlay">
                            <button class="overlay-btn"><svg fill="none" stroke="currentColor" viewBox="0 0 24 24" width="20" height="20"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/></svg></button>
                            <button class="overlay-btn" onclick="addToCart(event)"><svg fill="none" stroke="currentColor" viewBox="0 0 24 24" width="20" height="20"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 11V7a4 4 0 00-8 0v4M5 9h14l1 12H4L5 9z"/></svg></button>
                        </div>
                    </div>
                    <div class="product-info">
                        <div class="product-brand">LUXE Studio</div>
                        <div class="product-name">Robe Cocktail Noire</div>
                        <div class="product-price">€329.00</div>
                    </div>
                </div>

                <div class="product-card" onclick="openQuickView(this)">
                    <div class="product-image">
                        <img src="https://images.unsplash.com/photo-1496747611176-843222e1e57c?w=400&h=600&fit=crop" alt="Robe">
                        <span class="product-badge exclusive">Exclusif</span>
                        <button class="product-wishlist" onclick="toggleWishlist(event, this)">
                            <svg fill="none" stroke="currentColor" viewBox="0 0 24 24" width="18" height="18"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4.318 6.318a4.5 4.5 0 000 6.364L12 20.364l7.682-7.682a4.5 4.5 0 00-6.364-6.364L12 7.636l-1.318-1.318a4.5 4.5 0 00-6.364 0z"/></svg>
                        </button>
                        <div class="product-overlay">
                            <button class="overlay-btn"><svg fill="none" stroke="currentColor" viewBox="0 0 24 24" width="20" height="20"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/></svg></button>
                            <button class="overlay-btn" onclick="addToCart(event)"><svg fill="none" stroke="currentColor" viewBox="0 0 24 24" width="20" height="20"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 11V7a4 4 0 00-8 0v4M5 9h14l1 12H4L5 9z"/></svg></button>
                        </div>
                    </div>
                    <div class="product-info">
                        <div class="product-brand">LUXE Studio</div>
                        <div class="product-name">Robe Longue Satin</div>
                        <div class="product-price">€489.00</div>
                    </div>
                </div>

                <div class="product-card" onclick="openQuickView(this)">
                    <div class="product-image">
                        <img src="https://images.unsplash.com/photo-1518611012118-696072aa579a?w=400&h=600&fit=crop" alt="Robe">
                        <span class="product-badge new">Nouveau</span>
                        <button class="product-wishlist" onclick="toggleWishlist(event, this)">
                            <svg fill="none" stroke="currentColor" viewBox="0 0 24 24" width="18" height="18"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4.318 6.318a4.5 4.5 0 000 6.364L12 20.364l7.682-7.682a4.5 4.5 0 00-6.364-6.364L12 7.636l-1.318-1.318a4.5 4.5 0 00-6.364 0z"/></svg>
                        </button>
                        <div class="product-overlay">
                            <button class="overlay-btn"><svg fill="none" stroke="currentColor" viewBox="0 0 24 24" width="20" height="20"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/></svg></button>
                            <button class="overlay-btn" onclick="addToCart(event)"><svg fill="none" stroke="currentColor" viewBox="0 0 24 24" width="20" height="20"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 11V7a4 4 0 00-8 0v4M5 9h14l1 12H4L5 9z"/></svg></button>
                        </div>
                    </div>
                    <div class="product-info">
                        <div class="product-brand">LUXE Studio</div>
                        <div class="product-name">Robe Bustier Velours</div>
                        <div class="product-price">€279.00</div>
                    </div>
                </div>

                <div class="product-card" onclick="openQuickView(this)">
                    <div class="product-image">
                        <img src="https://images.unsplash.com/photo-1562137369-1a1a0bc66744?w=400&h=600&fit=crop" alt="Robe">
                        <button class="product-wishlist" onclick="toggleWishlist(event, this)">
                            <svg fill="none" stroke="currentColor" viewBox="0 0 24 24" width="18" height="18"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4.318 6.318a4.5 4.5 0 000 6.364L12 20.364l7.682-7.682a4.5 4.5 0 00-6.364-6.364L12 7.636l-1.318-1.318a4.5 4.5 0 00-6.364 0z"/></svg>
                        </button>
                        <div class="product-overlay">
                            <button class="overlay-btn"><svg fill="none" stroke="currentColor" viewBox="0 0 24 24" width="20" height="20"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/></svg></button>
                            <button class="overlay-btn" onclick="addToCart(event)"><svg fill="none" stroke="currentColor" viewBox="0 0 24 24" width="20" height="20"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 11V7a4 4 0 00-8 0v4M5 9h14l1 12H4L5 9z"/></svg></button>
                        </div>
                    </div>
                    <div class="product-info">
                        <div class="product-brand">LUXE Studio</div>
                        <div class="product-name">Robe Chemise Lin</div>
                        <div class="product-price">€189.00</div>
                    </div>
                </div>

                <div class="product-card" onclick="openQuickView(this)">
                    <div class="product-image">
                        <img src="https://images.unsplash.com/photo-1485968579169-a6b01428a29e?w=400&h=600&fit=crop" alt="Robe">
                        <span class="product-badge sale">-20%</span>
                        <button class="product-wishlist" onclick="toggleWishlist(event, this)">
                            <svg fill="none" stroke="currentColor" viewBox="0 0 24 24" width="18" height="18"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4.318 6.318a4.5 4.5 0 000 6.364L12 20.364l7.682-7.682a4.5 4.5 0 00-6.364-6.364L12 7.636l-1.318-1.318a4.5 4.5 0 00-6.364 0z"/></svg>
                        </button>
                        <div class="product-overlay">
                            <button class="overlay-btn"><svg fill="none" stroke="currentColor" viewBox="0 0 24 24" width="20" height="20"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/></svg></button>
                            <button class="overlay-btn" onclick="addToCart(event)"><svg fill="none" stroke="currentColor" viewBox="0 0 24 24" width="20" height="20"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 11V7a4 4 0 00-8 0v4M5 9h14l1 12H4L5 9z"/></svg></button>
                        </div>
                    </div>
                    <div class="product-info">
                        <div class="product-brand">LUXE Studio</div>
                        <div class="product-name">Robe Pull Cachemire</div>
                        <div class="product-price"><span class="old-price">€349.00</span>€279.00</div>
                    </div>
                </div>

                <div class="product-card" onclick="openQuickView(this)">
                    <div class="product-image">
                        <img src="https://images.unsplash.com/photo-1550639524-a6f58345a2ca?w=400&h=600&fit=crop" alt="Robe">
                        <button class="product-wishlist" onclick="toggleWishlist(event, this)">
                            <svg fill="none" stroke="currentColor" viewBox="0 0 24 24" width="18" height="18"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4.318 6.318a4.5 4.5 0 000 6.364L12 20.364l7.682-7.682a4.5 4.5 0 00-6.364-6.364L12 7.636l-1.318-1.318a4.5 4.5 0 00-6.364 0z"/></svg>
                        </button>
                        <div class="product-overlay">
                            <button class="overlay-btn"><svg fill="none" stroke="currentColor" viewBox="0 0 24 24" width="20" height="20"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/></svg></button>
                            <button class="overlay-btn" onclick="addToCart(event)"><svg fill="none" stroke="currentColor" viewBox="0 0 24 24" width="20" height="20"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 11V7a4 4 0 00-8 0v4M5 9h14l1 12H4L5 9z"/></svg></button>
                        </div>
                    </div>
                    <div class="product-info">
                        <div class="product-brand">LUXE Studio</div>
                        <div class="product-name">Robe Asymétrique</div>
                        <div class="product-price">€219.00</div>
                    </div>
                </div>
            </div>

            <div class="load-more">
                <button class="load-more-btn" onclick="loadMore()">Charger plus</button>
            </div>
        </section>
    </main>

    <!-- Quick View Modal -->
    <div class="modal-overlay" id="quickViewModal">
        <div class="quick-view-modal">
            <button class="modal-close" onclick="closeQuickView()">
                <svg fill="none" stroke="currentColor" viewBox="0 0 24 24" width="20" height="20"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/></svg>
            </button>
            <div class="modal-image">
                <img id="modalImage" src="https://images.unsplash.com/photo-1595777457583-95e059d581b8?w=600&h=800&fit=crop" alt="">
            </div>
            <div class="modal-content">
                <div class="modal-brand">LUXE Studio</div>
                <h2 class="modal-name" id="modalName">Robe Élégante Soirée</h2>
                <div class="modal-price" id="modalPrice">€249.00</div>
                <p class="modal-desc">Cette robe élégante est confectionnée dans un tissu fluide de haute qualité. Sa coupe sophistiquée épouse parfaitement la silhouette pour un look raffiné.</p>
                <div class="modal-options">
                    <div class="option-label">Taille</div>
                    <div class="size-options">
                        <button class="size-btn" onclick="selectSize(this)">XS</button>
                        <button class="size-btn active" onclick="selectSize(this)">S</button>
                        <button class="size-btn" onclick="selectSize(this)">M</button>
                        <button class="size-btn" onclick="selectSize(this)">L</button>
                        <button class="size-btn disabled">XL</button>
                    </div>
                </div>
                <div class="modal-actions">
                    <button class="add-to-cart-btn" onclick="addToCartFromModal()">Ajouter au panier</button>
                    <button class="wishlist-btn">
                        <svg fill="none" stroke="currentColor" viewBox="0 0 24 24" width="20" height="20"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4.318 6.318a4.5 4.5 0 000 6.364L12 20.364l7.682-7.682a4.5 4.5 0 00-6.364-6.364L12 7.636l-1.318-1.318a4.5 4.5 0 00-6.364 0z"/></svg>
                    </button>
                </div>
            </div>
        </div>
    </div>

    <!-- Cart Sidebar -->
    <div class="overlay" id="overlay" onclick="toggleCart()"></div>
    <div class="cart-sidebar" id="cartSidebar">
        <div class="cart-header">
            <h3>Mon Panier (3)</h3>
            <button class="cart-close" onclick="toggleCart()">
                <svg fill="none" stroke="currentColor" viewBox="0 0 24 24" width="24" height="24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/></svg>
            </button>
        </div>
        <div class="cart-items">
            <div class="cart-item">
                <div class="cart-item-image">
                    <img src="https://images.unsplash.com/photo-1595777457583-95e059d581b8?w=100&h=130&fit=crop" alt="">
                </div>
                <div class="cart-item-info">
                    <div class="cart-item-name">Robe Élégante Soirée</div>
                    <div class="cart-item-details">Taille: S | Couleur: Noir</div>
                    <div class="cart-item-bottom">
                        <div class="quantity-control">
                            <button class="qty-btn" onclick="updateQty(this, -1)">−</button>
                            <span class="qty-value">1</span>
                            <button class="qty-btn" onclick="updateQty(this, 1)">+</button>
                        </div>
                        <div class="cart-item-price">€249.00</div>
                    </div>
                </div>
            </div>
            <div class="cart-item">
                <div class="cart-item-image">
                    <img src="https://images.unsplash.com/photo-1515372039744-b8f02a3ae446?w=100&h=130&fit=crop" alt="">
                </div>
                <div class="cart-item-info">
                    <div class="cart-item-name">Robe Midi Fleurie</div>
                    <div class="cart-item-details">Taille: M | Couleur: Beige</div>
                    <div class="cart-item-bottom">
                        <div class="quantity-control">
                            <button class="qty-btn" onclick="updateQty(this, -1)">−</button>
                            <span class="qty-value">1</span>
                            <button class="qty-btn" onclick="updateQty(this, 1)">+</button>
                        </div>
                        <div class="cart-item-price">€139.00</div>
                    </div>
                </div>
            </div>
            <div class="cart-item">
                <div class="cart-item-image">
                    <img src="https://images.unsplash.com/photo-1539008835657-9e8e9680c956?w=100&h=130&fit=crop" alt="">
                </div>
                <div class="cart-item-info">
                    <div class="cart-item-name">Robe Cocktail Noire</div>
                    <div class="cart-item-details">Taille: S | Couleur: Noir</div>
                    <div class="cart-item-bottom">
                        <div class="quantity-control">
                            <button class="qty-btn" onclick="updateQty(this, -1)">−</button>
                            <span class="qty-value">1</span>
                            <button class="qty-btn" onclick="updateQty(this, 1)">+</button>
                        </div>
                        <div class="cart-item-price">€329.00</div>
                    </div>
                </div>
            </div>
        </div>
        <div class="cart-footer">
            <div class="cart-subtotal">
                <span>Sous-total</span>
                <span>€717.00</span>
            </div>
            <a href="{{ route('demo.ecommerce-mode.panier') }}" class="checkout-btn">Voir le panier</a>
            <span class="continue-shopping" onclick="toggleCart()">Continuer mes achats</span>
        </div>
    </div>

    <script>
        // Category selection
        function selectCategory(el) {
            document.querySelectorAll('.category-card').forEach(c => c.classList.remove('active'));
            el.classList.add('active');
            showNotification('Catégorie sélectionnée: ' + el.querySelector('.category-name').textContent);
        }

        // View toggle
        function setView(type) {
            document.querySelectorAll('.view-btn').forEach(b => b.classList.remove('active'));
            event.target.closest('.view-btn').classList.add('active');
        }

        // Quick View Modal
        function openQuickView(card) {
            const img = card.querySelector('.product-image img').src;
            const name = card.querySelector('.product-name').textContent;
            const price = card.querySelector('.product-price').textContent;

            document.getElementById('modalImage').src = img.replace('w=400', 'w=600');
            document.getElementById('modalName').textContent = name;
            document.getElementById('modalPrice').textContent = price.replace(/.*€/, '€');

            document.getElementById('quickViewModal').classList.add('active');
        }

        function closeQuickView() {
            document.getElementById('quickViewModal').classList.remove('active');
        }

        // Size selection
        function selectSize(btn) {
            if (btn.classList.contains('disabled')) return;
            document.querySelectorAll('.size-btn').forEach(b => b.classList.remove('active'));
            btn.classList.add('active');
        }

        // Cart functions
        let cartCount = 3;

        function toggleCart() {
            document.getElementById('cartSidebar').classList.toggle('active');
            document.getElementById('overlay').classList.toggle('active');
        }

        function addToCart(e) {
            e.stopPropagation();
            cartCount++;
            document.getElementById('cartCount').textContent = cartCount;
            showNotification('Article ajouté au panier');
        }

        function addToCartFromModal() {
            cartCount++;
            document.getElementById('cartCount').textContent = cartCount;
            closeQuickView();
            toggleCart();
            showNotification('Article ajouté au panier');
        }

        function updateQty(btn, delta) {
            const qtyEl = btn.parentElement.querySelector('.qty-value');
            let qty = parseInt(qtyEl.textContent) + delta;
            if (qty < 1) qty = 1;
            qtyEl.textContent = qty;
        }

        // Wishlist
        function toggleWishlist(e, btn) {
            e.stopPropagation();
            btn.classList.toggle('active');
            if (btn.classList.contains('active')) {
                btn.innerHTML = '<svg fill="currentColor" viewBox="0 0 24 24" width="18" height="18"><path d="M4.318 6.318a4.5 4.5 0 000 6.364L12 20.364l7.682-7.682a4.5 4.5 0 00-6.364-6.364L12 7.636l-1.318-1.318a4.5 4.5 0 00-6.364 0z"/></svg>';
                showNotification('Ajouté aux favoris');
            } else {
                btn.innerHTML = '<svg fill="none" stroke="currentColor" viewBox="0 0 24 24" width="18" height="18"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4.318 6.318a4.5 4.5 0 000 6.364L12 20.364l7.682-7.682a4.5 4.5 0 00-6.364-6.364L12 7.636l-1.318-1.318a4.5 4.5 0 00-6.364 0z"/></svg>';
            }
        }

        // Load more
        function loadMore() {
            showNotification('Chargement de plus de produits...');
        }

        // Sort
        function sortProducts(value) {
            showNotification('Tri appliqué');
        }

        // Notification
        function showNotification(message) {
            const notif = document.createElement('div');
            notif.style.cssText = `
                position: fixed;
                bottom: 24px;
                left: 50%;
                transform: translateX(-50%);
                background: var(--gold);
                color: var(--black);
                padding: 16px 32px;
                font-weight: 600;
                z-index: 2000;
            `;
            notif.textContent = message;
            document.body.appendChild(notif);

            gsap.from(notif, { y: 20, opacity: 0, duration: 0.3 });

            setTimeout(() => {
                gsap.to(notif, { y: 20, opacity: 0, duration: 0.3, onComplete: () => notif.remove() });
            }, 2500);
        }

        // Close modal on click outside
        document.getElementById('quickViewModal').addEventListener('click', function(e) {
            if (e.target === this) closeQuickView();
        });

        // Animations
        gsap.from('.category-card', {
            y: 20,
            opacity: 0,
            duration: 0.5,
            stagger: 0.1,
            ease: 'power2.out'
        });

        gsap.from('.product-card', {
            y: 30,
            opacity: 0,
            duration: 0.6,
            stagger: 0.08,
            delay: 0.3,
            ease: 'power3.out'
        });
    </script>
</body>
</html>
