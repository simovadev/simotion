<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Atelier du Bois - ArtisanHub</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link href="https://fonts.googleapis.com/css2?family=Nunito:wght@400;500;600;700;800&family=Playfair+Display:wght@500;600;700&display=swap" rel="stylesheet">
    <script src="https://cdnjs.cloudflare.com/ajax/libs/gsap/3.12.2/gsap.min.js"></script>
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        :root {
            --primary: #059669;
            --primary-light: #10b981;
            --primary-dark: #047857;
            --secondary: #f59e0b;
            --secondary-light: #fbbf24;
            --cream: #fefbf3;
            --cream-dark: #faf5e9;
            --brown: #78350f;
            --dark: #1c1917;
            --white: #ffffff;
            --gray: #6b7280;
            --gray-light: #9ca3af;
            --gray-200: #e5e5e5;
            --gray-100: #f5f5f5;
            --success: #22c55e;
            --warning: #f59e0b;
        }

        body {
            font-family: 'Nunito', sans-serif;
            background: var(--cream);
            color: var(--dark);
            min-height: 100vh;
        }

        /* Header */
        .header {
            position: sticky;
            top: 0;
            z-index: 100;
            background: var(--white);
            border-bottom: 1px solid var(--gray-200);
        }

        .header-main {
            max-width: 1400px;
            margin: 0 auto;
            padding: 16px 24px;
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 40px;
        }

        .logo {
            font-size: 24px;
            font-weight: 700;
            color: var(--black);
            text-decoration: none;
            display: flex;
            align-items: center;
            gap: 8px;
        }

        .logo-icon {
            width: 40px;
            height: 40px;
            background: linear-gradient(135deg, var(--primary) 0%, var(--primary-dark) 100%);
            border-radius: 12px;
            display: flex;
            align-items: center;
            justify-content: center;
        }

        .logo-icon svg {
            width: 20px;
            height: 20px;
            stroke: white;
        }

        .search-bar {
            flex: 1;
            max-width: 600px;
            display: flex;
            background: var(--gray-100);
            border-radius: 12px;
            overflow: hidden;
        }

        .search-bar input {
            flex: 1;
            padding: 14px 20px;
            border: none;
            background: transparent;
            font-size: 14px;
            font-family: inherit;
        }

        .search-bar input:focus {
            outline: none;
        }

        .search-bar button {
            padding: 14px 24px;
            background: var(--primary);
            border: none;
            color: white;
            cursor: pointer;
        }

        .search-bar button svg {
            width: 20px;
            height: 20px;
        }

        .header-actions {
            display: flex;
            align-items: center;
            gap: 24px;
        }

        .header-link {
            display: flex;
            flex-direction: column;
            align-items: center;
            gap: 4px;
            text-decoration: none;
            color: var(--gray-600);
            font-size: 12px;
        }

        .header-link svg {
            width: 24px;
            height: 24px;
        }

        .cart-badge {
            position: relative;
        }

        .cart-count {
            position: absolute;
            top: -8px;
            right: -8px;
            width: 18px;
            height: 18px;
            background: var(--primary);
            color: white;
            font-size: 11px;
            font-weight: 600;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
        }

        /* Vendor Hero */
        .vendor-hero {
            background: linear-gradient(135deg, #1a1a2e 0%, #16213e 100%);
            position: relative;
            overflow: hidden;
        }

        .vendor-hero::before {
            content: '';
            position: absolute;
            top: -50%;
            right: -20%;
            width: 600px;
            height: 600px;
            background: radial-gradient(circle, rgba(99,102,241,0.2) 0%, transparent 70%);
        }

        .hero-content {
            max-width: 1400px;
            margin: 0 auto;
            padding: 60px 24px;
            display: flex;
            align-items: center;
            gap: 40px;
            position: relative;
            z-index: 1;
        }

        .vendor-avatar {
            width: 140px;
            height: 140px;
            background: linear-gradient(135deg, var(--primary), #8b5cf6);
            border-radius: 24px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 48px;
            font-weight: 700;
            color: white;
            flex-shrink: 0;
            box-shadow: 0 20px 40px rgba(99,102,241,0.3);
        }

        .vendor-info {
            flex: 1;
            color: white;
        }

        .vendor-badges {
            display: flex;
            gap: 10px;
            margin-bottom: 12px;
        }

        .vendor-badge {
            padding: 6px 14px;
            background: rgba(255,255,255,0.1);
            border-radius: 20px;
            font-size: 12px;
            font-weight: 500;
            display: flex;
            align-items: center;
            gap: 6px;
        }

        .vendor-badge.verified {
            background: rgba(34,197,94,0.2);
            color: #4ade80;
        }

        .vendor-badge.top {
            background: rgba(245,158,11,0.2);
            color: #fbbf24;
        }

        .vendor-badge svg {
            width: 14px;
            height: 14px;
        }

        .vendor-name {
            font-size: 42px;
            font-weight: 700;
            margin-bottom: 8px;
        }

        .vendor-tagline {
            font-size: 16px;
            opacity: 0.8;
            margin-bottom: 20px;
        }

        .vendor-stats {
            display: flex;
            gap: 40px;
        }

        .stat-item {
            text-align: center;
        }

        .stat-value {
            font-size: 28px;
            font-weight: 700;
            color: white;
        }

        .stat-label {
            font-size: 13px;
            opacity: 0.7;
        }

        .vendor-actions {
            display: flex;
            flex-direction: column;
            gap: 12px;
        }

        .btn {
            padding: 14px 28px;
            border-radius: 12px;
            font-size: 14px;
            font-weight: 600;
            cursor: pointer;
            transition: all 0.2s ease;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: 8px;
            border: none;
            text-decoration: none;
        }

        .btn-primary {
            background: var(--primary);
            color: white;
        }

        .btn-primary:hover {
            background: var(--primary-dark);
            transform: translateY(-2px);
        }

        .btn-outline {
            background: transparent;
            color: white;
            border: 1px solid rgba(255,255,255,0.3);
        }

        .btn-outline:hover {
            background: rgba(255,255,255,0.1);
        }

        .btn svg {
            width: 18px;
            height: 18px;
        }

        /* Main Content */
        .main-container {
            max-width: 1400px;
            margin: 0 auto;
            padding: 40px 24px 80px;
        }

        /* Tabs */
        .tabs-container {
            margin-bottom: 32px;
        }

        .tabs {
            display: flex;
            gap: 8px;
            background: var(--white);
            padding: 8px;
            border-radius: 16px;
            border: 1px solid var(--gray-200);
        }

        .tab {
            padding: 14px 28px;
            background: transparent;
            border: none;
            border-radius: 12px;
            font-size: 14px;
            font-weight: 500;
            color: var(--gray-600);
            cursor: pointer;
            transition: all 0.2s ease;
            display: flex;
            align-items: center;
            gap: 8px;
        }

        .tab:hover {
            color: var(--black);
            background: var(--gray-100);
        }

        .tab.active {
            background: var(--primary);
            color: white;
        }

        .tab-count {
            background: rgba(0,0,0,0.1);
            padding: 2px 8px;
            border-radius: 10px;
            font-size: 12px;
        }

        .tab.active .tab-count {
            background: rgba(255,255,255,0.2);
        }

        /* Content Grid */
        .content-grid {
            display: grid;
            grid-template-columns: 1fr 340px;
            gap: 32px;
        }

        /* Products Section */
        .products-section {
            background: var(--white);
            border-radius: 20px;
            padding: 24px;
            border: 1px solid var(--gray-200);
        }

        .section-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 24px;
        }

        .section-title {
            font-size: 20px;
            font-weight: 600;
        }

        .sort-select {
            padding: 10px 16px;
            border: 1px solid var(--gray-200);
            border-radius: 10px;
            font-size: 14px;
            font-family: inherit;
            background: white;
            cursor: pointer;
        }

        /* Products Grid */
        .products-grid {
            display: grid;
            grid-template-columns: repeat(3, 1fr);
            gap: 20px;
        }

        .product-card {
            background: var(--white);
            border: 1px solid var(--gray-200);
            border-radius: 16px;
            overflow: hidden;
            transition: all 0.3s ease;
            cursor: pointer;
        }

        .product-card:hover {
            transform: translateY(-4px);
            box-shadow: 0 15px 30px rgba(0,0,0,0.1);
            border-color: transparent;
        }

        .product-image {
            aspect-ratio: 1;
            background: var(--gray-100);
            position: relative;
            overflow: hidden;
        }

        .product-image img {
            width: 100%;
            height: 100%;
            object-fit: cover;
            transition: transform 0.4s ease;
        }

        .product-card:hover .product-image img {
            transform: scale(1.08);
        }

        .product-badge {
            position: absolute;
            top: 10px;
            left: 10px;
            padding: 5px 10px;
            font-size: 10px;
            font-weight: 600;
            border-radius: 6px;
            text-transform: uppercase;
        }

        .badge-sale {
            background: #ef4444;
            color: white;
        }

        .badge-new {
            background: var(--primary);
            color: white;
        }

        .product-wishlist {
            position: absolute;
            top: 10px;
            right: 10px;
            width: 32px;
            height: 32px;
            background: white;
            border: none;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            cursor: pointer;
            box-shadow: 0 2px 8px rgba(0,0,0,0.1);
        }

        .product-wishlist svg {
            width: 16px;
            height: 16px;
            stroke: var(--gray-600);
            fill: none;
        }

        .product-wishlist.active svg {
            fill: #ef4444;
            stroke: #ef4444;
        }

        .product-info {
            padding: 16px;
        }

        .product-title {
            font-size: 14px;
            font-weight: 500;
            margin-bottom: 8px;
            line-height: 1.4;
            display: -webkit-box;
            -webkit-line-clamp: 2;
            -webkit-box-orient: vertical;
            overflow: hidden;
        }

        .product-rating {
            display: flex;
            align-items: center;
            gap: 6px;
            margin-bottom: 8px;
        }

        .stars {
            display: flex;
            gap: 2px;
        }

        .stars svg {
            width: 12px;
            height: 12px;
            fill: var(--warning);
        }

        .rating-count {
            font-size: 12px;
            color: var(--gray-600);
        }

        .product-price {
            display: flex;
            align-items: center;
            gap: 8px;
        }

        .price-current {
            font-size: 18px;
            font-weight: 700;
        }

        .price-original {
            font-size: 13px;
            color: var(--gray-400);
            text-decoration: line-through;
        }

        /* Sidebar */
        .sidebar {
            display: flex;
            flex-direction: column;
            gap: 24px;
        }

        .sidebar-card {
            background: var(--white);
            border: 1px solid var(--gray-200);
            border-radius: 20px;
            padding: 24px;
        }

        .card-title {
            font-size: 16px;
            font-weight: 600;
            margin-bottom: 20px;
            display: flex;
            align-items: center;
            gap: 8px;
        }

        .card-title svg {
            width: 20px;
            height: 20px;
            stroke: var(--primary);
        }

        /* About Card */
        .about-text {
            font-size: 14px;
            color: var(--gray-600);
            line-height: 1.7;
            margin-bottom: 20px;
        }

        .info-list {
            display: flex;
            flex-direction: column;
            gap: 16px;
        }

        .info-item {
            display: flex;
            align-items: center;
            gap: 12px;
            font-size: 14px;
        }

        .info-item svg {
            width: 18px;
            height: 18px;
            stroke: var(--gray-400);
            flex-shrink: 0;
        }

        .info-item strong {
            color: var(--black);
        }

        /* Performance Card */
        .performance-grid {
            display: grid;
            grid-template-columns: repeat(2, 1fr);
            gap: 16px;
        }

        .perf-item {
            text-align: center;
            padding: 16px;
            background: var(--gray-100);
            border-radius: 12px;
        }

        .perf-value {
            font-size: 24px;
            font-weight: 700;
            color: var(--primary);
            margin-bottom: 4px;
        }

        .perf-label {
            font-size: 12px;
            color: var(--gray-600);
        }

        /* Reviews Card */
        .review-summary {
            display: flex;
            align-items: center;
            gap: 20px;
            padding-bottom: 20px;
            border-bottom: 1px solid var(--gray-200);
            margin-bottom: 20px;
        }

        .review-score {
            text-align: center;
        }

        .score-value {
            font-size: 48px;
            font-weight: 700;
            color: var(--black);
            line-height: 1;
        }

        .score-stars {
            display: flex;
            justify-content: center;
            gap: 4px;
            margin-top: 8px;
        }

        .score-stars svg {
            width: 16px;
            height: 16px;
            fill: var(--warning);
        }

        .review-bars {
            flex: 1;
        }

        .review-bar {
            display: flex;
            align-items: center;
            gap: 8px;
            margin-bottom: 6px;
        }

        .bar-label {
            font-size: 12px;
            color: var(--gray-600);
            width: 12px;
        }

        .bar-track {
            flex: 1;
            height: 6px;
            background: var(--gray-200);
            border-radius: 3px;
            overflow: hidden;
        }

        .bar-fill {
            height: 100%;
            background: var(--warning);
            border-radius: 3px;
        }

        .bar-count {
            font-size: 12px;
            color: var(--gray-400);
            width: 30px;
            text-align: right;
        }

        .review-list {
            display: flex;
            flex-direction: column;
            gap: 16px;
        }

        .review-item {
            padding-bottom: 16px;
            border-bottom: 1px solid var(--gray-200);
        }

        .review-item:last-child {
            padding-bottom: 0;
            border-bottom: none;
        }

        .review-header {
            display: flex;
            justify-content: space-between;
            align-items: flex-start;
            margin-bottom: 8px;
        }

        .reviewer {
            display: flex;
            align-items: center;
            gap: 10px;
        }

        .reviewer-avatar {
            width: 36px;
            height: 36px;
            background: linear-gradient(135deg, var(--primary), #8b5cf6);
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            color: white;
            font-size: 14px;
            font-weight: 600;
        }

        .reviewer-name {
            font-size: 14px;
            font-weight: 500;
        }

        .reviewer-date {
            font-size: 12px;
            color: var(--gray-400);
        }

        .review-stars {
            display: flex;
            gap: 2px;
        }

        .review-stars svg {
            width: 14px;
            height: 14px;
            fill: var(--warning);
        }

        .review-text {
            font-size: 13px;
            color: var(--gray-600);
            line-height: 1.6;
        }

        .see-all-link {
            display: block;
            text-align: center;
            margin-top: 16px;
            color: var(--primary);
            font-size: 14px;
            font-weight: 500;
            text-decoration: none;
        }

        .see-all-link:hover {
            text-decoration: underline;
        }

        /* Categories Card */
        .categories-list {
            display: flex;
            flex-direction: column;
            gap: 10px;
        }

        .category-item {
            display: flex;
            justify-content: space-between;
            align-items: center;
            padding: 12px 16px;
            background: var(--gray-100);
            border-radius: 10px;
            font-size: 14px;
            cursor: pointer;
            transition: all 0.2s ease;
            text-decoration: none;
            color: var(--black);
        }

        .category-item:hover {
            background: var(--primary);
            color: white;
        }

        .category-count {
            font-size: 12px;
            color: var(--gray-400);
        }

        .category-item:hover .category-count {
            color: rgba(255,255,255,0.7);
        }

        /* Responsive */
        @media (max-width: 1024px) {
            .content-grid {
                grid-template-columns: 1fr;
            }

            .sidebar {
                display: grid;
                grid-template-columns: repeat(2, 1fr);
            }

            .products-grid {
                grid-template-columns: repeat(2, 1fr);
            }
        }

        @media (max-width: 768px) {
            .hero-content {
                flex-direction: column;
                text-align: center;
            }

            .vendor-stats {
                justify-content: center;
            }

            .vendor-actions {
                width: 100%;
            }

            .sidebar {
                grid-template-columns: 1fr;
            }

            .products-grid {
                grid-template-columns: 1fr;
            }

            .tabs {
                flex-wrap: wrap;
            }
        }
    </style>
</head>
<body>
    <!-- Header -->
    <header class="header">
        <div class="header-main">
            <a href="{{ route('demo.marketplace-multivendeur') }}" class="logo">
                <div class="logo-icon">
                    <svg fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 3v4M3 5h4M6 17v4m-2-2h4m5-16l2.286 6.857L21 12l-5.714 2.143L13 21l-2.286-6.857L5 12l5.714-2.143L13 3z"/></svg>
                </div>
                ArtisanHub
            </a>

            <div class="search-bar">
                <input type="text" placeholder="Rechercher dans la boutique Atelier du Bois...">
                <button>
                    <svg fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/></svg>
                </button>
            </div>

            <div class="header-actions">
                <a href="#" class="header-link">
                    <svg fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"/></svg>
                    Compte
                </a>
                <a href="#" class="header-link">
                    <svg fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4.318 6.318a4.5 4.5 0 000 6.364L12 20.364l7.682-7.682a4.5 4.5 0 00-6.364-6.364L12 7.636l-1.318-1.318a4.5 4.5 0 00-6.364 0z"/></svg>
                    Favoris
                </a>
                <a href="#" class="header-link cart-badge">
                    <svg fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 3h2l.4 2M7 13h10l4-8H5.4M7 13L5.4 5M7 13l-2.293 2.293c-.63.63-.184 1.707.707 1.707H17m0 0a2 2 0 100 4 2 2 0 000-4zm-8 2a2 2 0 11-4 0 2 2 0 014 0z"/></svg>
                    <span class="cart-count">3</span>
                    Panier
                </a>
            </div>
        </div>
    </header>

    <!-- Vendor Hero -->
    <section class="vendor-hero">
        <div class="hero-content">
            <div class="vendor-avatar">AB</div>
            <div class="vendor-info">
                <div class="vendor-badges">
                    <span class="vendor-badge verified">
                        <svg fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z"/></svg>
                        Artisan Vérifié
                    </span>
                    <span class="vendor-badge top">
                        <svg fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 3v4M3 5h4M6 17v4m-2-2h4m5-16l2.286 6.857L21 12l-5.714 2.143L13 21l-2.286-6.857L5 12l5.714-2.143L13 3z"/></svg>
                        Top Créateur
                    </span>
                </div>
                <h1 class="vendor-name">Atelier du Bois</h1>
                <p class="vendor-tagline">Créations artisanales en bois depuis 2015 - Meubles, déco et objets uniques</p>
                <div class="vendor-stats">
                    <div class="stat-item">
                        <div class="stat-value">4.9</div>
                        <div class="stat-label">Note moyenne</div>
                    </div>
                    <div class="stat-item">
                        <div class="stat-value">2.4K</div>
                        <div class="stat-label">Avis clients</div>
                    </div>
                    <div class="stat-item">
                        <div class="stat-value">156</div>
                        <div class="stat-label">Créations</div>
                    </div>
                    <div class="stat-item">
                        <div class="stat-value">98%</div>
                        <div class="stat-label">Satisfaction</div>
                    </div>
                </div>
            </div>
            <div class="vendor-actions">
                <button class="btn btn-primary" onclick="followVendor()">
                    <svg fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/></svg>
                    Suivre la boutique
                </button>
                <button class="btn btn-outline" onclick="contactVendor()">
                    <svg fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 12h.01M12 12h.01M16 12h.01M21 12c0 4.418-4.03 8-9 8a9.863 9.863 0 01-4.255-.949L3 20l1.395-3.72C3.512 15.042 3 13.574 3 12c0-4.418 4.03-8 9-8s9 3.582 9 8z"/></svg>
                    Contacter
                </button>
            </div>
        </div>
    </section>

    <!-- Main Content -->
    <div class="main-container">
        <!-- Tabs -->
        <div class="tabs-container">
            <div class="tabs">
                <button class="tab active" onclick="switchTab(this, 'products')">
                    Créations <span class="tab-count">156</span>
                </button>
                <button class="tab" onclick="switchTab(this, 'bestsellers')">
                    Meilleures ventes <span class="tab-count">25</span>
                </button>
                <button class="tab" onclick="switchTab(this, 'new')">
                    Nouveautés <span class="tab-count">12</span>
                </button>
                <button class="tab" onclick="switchTab(this, 'promos')">
                    Sur commande <span class="tab-count">8</span>
                </button>
                <button class="tab" onclick="switchTab(this, 'reviews')">
                    Avis <span class="tab-count">2.4K</span>
                </button>
            </div>
        </div>

        <!-- Content Grid -->
        <div class="content-grid">
            <!-- Products Section -->
            <div class="products-section">
                <div class="section-header">
                    <h2 class="section-title">Toutes les créations</h2>
                    <select class="sort-select" onchange="sortProducts(this.value)">
                        <option value="popular">Plus populaires</option>
                        <option value="newest">Plus récents</option>
                        <option value="price-asc">Prix croissant</option>
                        <option value="price-desc">Prix décroissant</option>
                    </select>
                </div>

                <div class="products-grid">
                    <!-- Product 1 -->
                    <a href="{{ route('demo.marketplace-multivendeur.produit') }}" class="product-card">
                        <div class="product-image">
                            <img src="https://images.unsplash.com/photo-1555041469-a586c61ea9bc?w=400" alt="Table basse en chêne">
                            <span class="product-badge badge-new">Nouveau</span>
                            <button class="product-wishlist" onclick="toggleWishlist(event, this)">
                                <svg viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4.318 6.318a4.5 4.5 0 000 6.364L12 20.364l7.682-7.682a4.5 4.5 0 00-6.364-6.364L12 7.636l-1.318-1.318a4.5 4.5 0 00-6.364 0z"/></svg>
                            </button>
                        </div>
                        <div class="product-info">
                            <h3 class="product-title">Table basse en chêne massif</h3>
                            <div class="product-rating">
                                <div class="stars">
                                    <svg viewBox="0 0 24 24"><path d="M12 2l3.09 6.26L22 9.27l-5 4.87 1.18 6.88L12 17.77l-6.18 3.25L7 14.14 2 9.27l6.91-1.01L12 2z"/></svg>
                                    <svg viewBox="0 0 24 24"><path d="M12 2l3.09 6.26L22 9.27l-5 4.87 1.18 6.88L12 17.77l-6.18 3.25L7 14.14 2 9.27l6.91-1.01L12 2z"/></svg>
                                    <svg viewBox="0 0 24 24"><path d="M12 2l3.09 6.26L22 9.27l-5 4.87 1.18 6.88L12 17.77l-6.18 3.25L7 14.14 2 9.27l6.91-1.01L12 2z"/></svg>
                                    <svg viewBox="0 0 24 24"><path d="M12 2l3.09 6.26L22 9.27l-5 4.87 1.18 6.88L12 17.77l-6.18 3.25L7 14.14 2 9.27l6.91-1.01L12 2z"/></svg>
                                    <svg viewBox="0 0 24 24"><path d="M12 2l3.09 6.26L22 9.27l-5 4.87 1.18 6.88L12 17.77l-6.18 3.25L7 14.14 2 9.27l6.91-1.01L12 2z"/></svg>
                                </div>
                                <span class="rating-count">(156)</span>
                            </div>
                            <div class="product-price">
                                <span class="price-current">459 €</span>
                            </div>
                        </div>
                    </a>

                    <!-- Product 2 -->
                    <div class="product-card">
                        <div class="product-image">
                            <img src="https://images.unsplash.com/photo-1503602642458-232111445657?w=400" alt="Étagère murale">
                            <button class="product-wishlist active" onclick="toggleWishlist(event, this)">
                                <svg viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4.318 6.318a4.5 4.5 0 000 6.364L12 20.364l7.682-7.682a4.5 4.5 0 00-6.364-6.364L12 7.636l-1.318-1.318a4.5 4.5 0 00-6.364 0z"/></svg>
                            </button>
                        </div>
                        <div class="product-info">
                            <h3 class="product-title">Étagère murale modulaire en noyer</h3>
                            <div class="product-rating">
                                <div class="stars">
                                    <svg viewBox="0 0 24 24"><path d="M12 2l3.09 6.26L22 9.27l-5 4.87 1.18 6.88L12 17.77l-6.18 3.25L7 14.14 2 9.27l6.91-1.01L12 2z"/></svg>
                                    <svg viewBox="0 0 24 24"><path d="M12 2l3.09 6.26L22 9.27l-5 4.87 1.18 6.88L12 17.77l-6.18 3.25L7 14.14 2 9.27l6.91-1.01L12 2z"/></svg>
                                    <svg viewBox="0 0 24 24"><path d="M12 2l3.09 6.26L22 9.27l-5 4.87 1.18 6.88L12 17.77l-6.18 3.25L7 14.14 2 9.27l6.91-1.01L12 2z"/></svg>
                                    <svg viewBox="0 0 24 24"><path d="M12 2l3.09 6.26L22 9.27l-5 4.87 1.18 6.88L12 17.77l-6.18 3.25L7 14.14 2 9.27l6.91-1.01L12 2z"/></svg>
                                    <svg viewBox="0 0 24 24"><path d="M12 2l3.09 6.26L22 9.27l-5 4.87 1.18 6.88L12 17.77l-6.18 3.25L7 14.14 2 9.27l6.91-1.01L12 2z"/></svg>
                                </div>
                                <span class="rating-count">(89)</span>
                            </div>
                            <div class="product-price">
                                <span class="price-current">189 €</span>
                            </div>
                        </div>
                    </div>

                    <!-- Product 3 -->
                    <div class="product-card">
                        <div class="product-image">
                            <img src="https://images.unsplash.com/photo-1594040226829-7f251ab46d80?w=400" alt="Planche à découper">
                            <span class="product-badge badge-sale">-20%</span>
                            <button class="product-wishlist" onclick="toggleWishlist(event, this)">
                                <svg viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4.318 6.318a4.5 4.5 0 000 6.364L12 20.364l7.682-7.682a4.5 4.5 0 00-6.364-6.364L12 7.636l-1.318-1.318a4.5 4.5 0 00-6.364 0z"/></svg>
                            </button>
                        </div>
                        <div class="product-info">
                            <h3 class="product-title">Planche à découper artisanale</h3>
                            <div class="product-rating">
                                <div class="stars">
                                    <svg viewBox="0 0 24 24"><path d="M12 2l3.09 6.26L22 9.27l-5 4.87 1.18 6.88L12 17.77l-6.18 3.25L7 14.14 2 9.27l6.91-1.01L12 2z"/></svg>
                                    <svg viewBox="0 0 24 24"><path d="M12 2l3.09 6.26L22 9.27l-5 4.87 1.18 6.88L12 17.77l-6.18 3.25L7 14.14 2 9.27l6.91-1.01L12 2z"/></svg>
                                    <svg viewBox="0 0 24 24"><path d="M12 2l3.09 6.26L22 9.27l-5 4.87 1.18 6.88L12 17.77l-6.18 3.25L7 14.14 2 9.27l6.91-1.01L12 2z"/></svg>
                                    <svg viewBox="0 0 24 24"><path d="M12 2l3.09 6.26L22 9.27l-5 4.87 1.18 6.88L12 17.77l-6.18 3.25L7 14.14 2 9.27l6.91-1.01L12 2z"/></svg>
                                    <svg viewBox="0 0 24 24"><path d="M12 2l3.09 6.26L22 9.27l-5 4.87 1.18 6.88L12 17.77l-6.18 3.25L7 14.14 2 9.27l6.91-1.01L12 2z"/></svg>
                                </div>
                                <span class="rating-count">(324)</span>
                            </div>
                            <div class="product-price">
                                <span class="price-current">39 €</span>
                                <span class="price-original">49 €</span>
                            </div>
                        </div>
                    </div>

                    <!-- Product 4 -->
                    <div class="product-card">
                        <div class="product-image">
                            <img src="https://images.unsplash.com/photo-1506439773649-6e0eb8cfb237?w=400" alt="Lampe de bureau">
                            <button class="product-wishlist" onclick="toggleWishlist(event, this)">
                                <svg viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4.318 6.318a4.5 4.5 0 000 6.364L12 20.364l7.682-7.682a4.5 4.5 0 00-6.364-6.364L12 7.636l-1.318-1.318a4.5 4.5 0 00-6.364 0z"/></svg>
                            </button>
                        </div>
                        <div class="product-info">
                            <h3 class="product-title">Lampe de bureau en bois flotté</h3>
                            <div class="product-rating">
                                <div class="stars">
                                    <svg viewBox="0 0 24 24"><path d="M12 2l3.09 6.26L22 9.27l-5 4.87 1.18 6.88L12 17.77l-6.18 3.25L7 14.14 2 9.27l6.91-1.01L12 2z"/></svg>
                                    <svg viewBox="0 0 24 24"><path d="M12 2l3.09 6.26L22 9.27l-5 4.87 1.18 6.88L12 17.77l-6.18 3.25L7 14.14 2 9.27l6.91-1.01L12 2z"/></svg>
                                    <svg viewBox="0 0 24 24"><path d="M12 2l3.09 6.26L22 9.27l-5 4.87 1.18 6.88L12 17.77l-6.18 3.25L7 14.14 2 9.27l6.91-1.01L12 2z"/></svg>
                                    <svg viewBox="0 0 24 24"><path d="M12 2l3.09 6.26L22 9.27l-5 4.87 1.18 6.88L12 17.77l-6.18 3.25L7 14.14 2 9.27l6.91-1.01L12 2z"/></svg>
                                    <svg viewBox="0 0 24 24"><path d="M12 2l3.09 6.26L22 9.27l-5 4.87 1.18 6.88L12 17.77l-6.18 3.25L7 14.14 2 9.27l6.91-1.01L12 2z"/></svg>
                                </div>
                                <span class="rating-count">(67)</span>
                            </div>
                            <div class="product-price">
                                <span class="price-current">129 €</span>
                            </div>
                        </div>
                    </div>

                    <!-- Product 5 -->
                    <div class="product-card">
                        <div class="product-image">
                            <img src="https://images.unsplash.com/photo-1567538096630-e0c55bd6374c?w=400" alt="Porte-manteau">
                            <button class="product-wishlist" onclick="toggleWishlist(event, this)">
                                <svg viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4.318 6.318a4.5 4.5 0 000 6.364L12 20.364l7.682-7.682a4.5 4.5 0 00-6.364-6.364L12 7.636l-1.318-1.318a4.5 4.5 0 00-6.364 0z"/></svg>
                            </button>
                        </div>
                        <div class="product-info">
                            <h3 class="product-title">Porte-manteau mural en hêtre</h3>
                            <div class="product-rating">
                                <div class="stars">
                                    <svg viewBox="0 0 24 24"><path d="M12 2l3.09 6.26L22 9.27l-5 4.87 1.18 6.88L12 17.77l-6.18 3.25L7 14.14 2 9.27l6.91-1.01L12 2z"/></svg>
                                    <svg viewBox="0 0 24 24"><path d="M12 2l3.09 6.26L22 9.27l-5 4.87 1.18 6.88L12 17.77l-6.18 3.25L7 14.14 2 9.27l6.91-1.01L12 2z"/></svg>
                                    <svg viewBox="0 0 24 24"><path d="M12 2l3.09 6.26L22 9.27l-5 4.87 1.18 6.88L12 17.77l-6.18 3.25L7 14.14 2 9.27l6.91-1.01L12 2z"/></svg>
                                    <svg viewBox="0 0 24 24"><path d="M12 2l3.09 6.26L22 9.27l-5 4.87 1.18 6.88L12 17.77l-6.18 3.25L7 14.14 2 9.27l6.91-1.01L12 2z"/></svg>
                                    <svg viewBox="0 0 24 24"><path d="M12 2l3.09 6.26L22 9.27l-5 4.87 1.18 6.88L12 17.77l-6.18 3.25L7 14.14 2 9.27l6.91-1.01L12 2z"/></svg>
                                </div>
                                <span class="rating-count">(45)</span>
                            </div>
                            <div class="product-price">
                                <span class="price-current">79 €</span>
                            </div>
                        </div>
                    </div>

                    <!-- Product 6 -->
                    <div class="product-card">
                        <div class="product-image">
                            <img src="https://images.unsplash.com/photo-1540932239986-30128078f3c5?w=400" alt="Bureau en bois">
                            <span class="product-badge badge-new">Nouveau</span>
                            <button class="product-wishlist" onclick="toggleWishlist(event, this)">
                                <svg viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4.318 6.318a4.5 4.5 0 000 6.364L12 20.364l7.682-7.682a4.5 4.5 0 00-6.364-6.364L12 7.636l-1.318-1.318a4.5 4.5 0 00-6.364 0z"/></svg>
                            </button>
                        </div>
                        <div class="product-info">
                            <h3 class="product-title">Bureau minimaliste en frêne</h3>
                            <div class="product-rating">
                                <div class="stars">
                                    <svg viewBox="0 0 24 24"><path d="M12 2l3.09 6.26L22 9.27l-5 4.87 1.18 6.88L12 17.77l-6.18 3.25L7 14.14 2 9.27l6.91-1.01L12 2z"/></svg>
                                    <svg viewBox="0 0 24 24"><path d="M12 2l3.09 6.26L22 9.27l-5 4.87 1.18 6.88L12 17.77l-6.18 3.25L7 14.14 2 9.27l6.91-1.01L12 2z"/></svg>
                                    <svg viewBox="0 0 24 24"><path d="M12 2l3.09 6.26L22 9.27l-5 4.87 1.18 6.88L12 17.77l-6.18 3.25L7 14.14 2 9.27l6.91-1.01L12 2z"/></svg>
                                    <svg viewBox="0 0 24 24"><path d="M12 2l3.09 6.26L22 9.27l-5 4.87 1.18 6.88L12 17.77l-6.18 3.25L7 14.14 2 9.27l6.91-1.01L12 2z"/></svg>
                                    <svg viewBox="0 0 24 24"><path d="M12 2l3.09 6.26L22 9.27l-5 4.87 1.18 6.88L12 17.77l-6.18 3.25L7 14.14 2 9.27l6.91-1.01L12 2z"/></svg>
                                </div>
                                <span class="rating-count">(23)</span>
                            </div>
                            <div class="product-price">
                                <span class="price-current">689 €</span>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Sidebar -->
            <aside class="sidebar">
                <!-- About Card -->
                <div class="sidebar-card">
                    <h3 class="card-title">
                        <svg fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                        À propos
                    </h3>
                    <p class="about-text">
                        L'Atelier du Bois est un atelier artisanal spécialisé dans la création de meubles et objets en bois massif. Chaque pièce est unique et fabriquée à la main avec passion.
                    </p>
                    <div class="info-list">
                        <div class="info-item">
                            <svg fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z"/><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z"/></svg>
                            Lyon, France
                        </div>
                        <div class="info-item">
                            <svg fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                            Réponse sous <strong>24h</strong>
                        </div>
                        <div class="info-item">
                            <svg fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"/></svg>
                            Membre depuis <strong>2015</strong>
                        </div>
                    </div>
                </div>

                <!-- Performance Card -->
                <div class="sidebar-card">
                    <h3 class="card-title">
                        <svg fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 19v-6a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2a2 2 0 002-2zm0 0V9a2 2 0 012-2h2a2 2 0 012 2v10m-6 0a2 2 0 002 2h2a2 2 0 002-2m0 0V5a2 2 0 012-2h2a2 2 0 012 2v14a2 2 0 01-2 2h-2a2 2 0 01-2-2z"/></svg>
                        Performance
                    </h3>
                    <div class="performance-grid">
                        <div class="perf-item">
                            <div class="perf-value">24h</div>
                            <div class="perf-label">Expédition</div>
                        </div>
                        <div class="perf-item">
                            <div class="perf-value">99.2%</div>
                            <div class="perf-label">À l'heure</div>
                        </div>
                        <div class="perf-item">
                            <div class="perf-value">0.3%</div>
                            <div class="perf-label">Retours</div>
                        </div>
                        <div class="perf-item">
                            <div class="perf-value">15K+</div>
                            <div class="perf-label">Ventes</div>
                        </div>
                    </div>
                </div>

                <!-- Reviews Card -->
                <div class="sidebar-card">
                    <h3 class="card-title">
                        <svg fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11.049 2.927c.3-.921 1.603-.921 1.902 0l1.519 4.674a1 1 0 00.95.69h4.915c.969 0 1.371 1.24.588 1.81l-3.976 2.888a1 1 0 00-.363 1.118l1.518 4.674c.3.922-.755 1.688-1.538 1.118l-3.976-2.888a1 1 0 00-1.176 0l-3.976 2.888c-.783.57-1.838-.197-1.538-1.118l1.518-4.674a1 1 0 00-.363-1.118l-3.976-2.888c-.784-.57-.38-1.81.588-1.81h4.914a1 1 0 00.951-.69l1.519-4.674z"/></svg>
                        Avis clients
                    </h3>
                    <div class="review-summary">
                        <div class="review-score">
                            <div class="score-value">4.9</div>
                            <div class="score-stars">
                                <svg viewBox="0 0 24 24"><path d="M12 2l3.09 6.26L22 9.27l-5 4.87 1.18 6.88L12 17.77l-6.18 3.25L7 14.14 2 9.27l6.91-1.01L12 2z"/></svg>
                                <svg viewBox="0 0 24 24"><path d="M12 2l3.09 6.26L22 9.27l-5 4.87 1.18 6.88L12 17.77l-6.18 3.25L7 14.14 2 9.27l6.91-1.01L12 2z"/></svg>
                                <svg viewBox="0 0 24 24"><path d="M12 2l3.09 6.26L22 9.27l-5 4.87 1.18 6.88L12 17.77l-6.18 3.25L7 14.14 2 9.27l6.91-1.01L12 2z"/></svg>
                                <svg viewBox="0 0 24 24"><path d="M12 2l3.09 6.26L22 9.27l-5 4.87 1.18 6.88L12 17.77l-6.18 3.25L7 14.14 2 9.27l6.91-1.01L12 2z"/></svg>
                                <svg viewBox="0 0 24 24"><path d="M12 2l3.09 6.26L22 9.27l-5 4.87 1.18 6.88L12 17.77l-6.18 3.25L7 14.14 2 9.27l6.91-1.01L12 2z"/></svg>
                            </div>
                        </div>
                        <div class="review-bars">
                            <div class="review-bar">
                                <span class="bar-label">5</span>
                                <div class="bar-track"><div class="bar-fill" style="width: 85%;"></div></div>
                                <span class="bar-count">10.2K</span>
                            </div>
                            <div class="review-bar">
                                <span class="bar-label">4</span>
                                <div class="bar-track"><div class="bar-fill" style="width: 12%;"></div></div>
                                <span class="bar-count">1.4K</span>
                            </div>
                            <div class="review-bar">
                                <span class="bar-label">3</span>
                                <div class="bar-track"><div class="bar-fill" style="width: 2%;"></div></div>
                                <span class="bar-count">240</span>
                            </div>
                            <div class="review-bar">
                                <span class="bar-label">2</span>
                                <div class="bar-track"><div class="bar-fill" style="width: 0.5%;"></div></div>
                                <span class="bar-count">60</span>
                            </div>
                            <div class="review-bar">
                                <span class="bar-label">1</span>
                                <div class="bar-track"><div class="bar-fill" style="width: 0.5%;"></div></div>
                                <span class="bar-count">45</span>
                            </div>
                        </div>
                    </div>

                    <div class="review-list">
                        <div class="review-item">
                            <div class="review-header">
                                <div class="reviewer">
                                    <div class="reviewer-avatar">MD</div>
                                    <div>
                                        <div class="reviewer-name">Marie D.</div>
                                        <div class="reviewer-date">Il y a 2 jours</div>
                                    </div>
                                </div>
                                <div class="review-stars">
                                    <svg viewBox="0 0 24 24"><path d="M12 2l3.09 6.26L22 9.27l-5 4.87 1.18 6.88L12 17.77l-6.18 3.25L7 14.14 2 9.27l6.91-1.01L12 2z"/></svg>
                                    <svg viewBox="0 0 24 24"><path d="M12 2l3.09 6.26L22 9.27l-5 4.87 1.18 6.88L12 17.77l-6.18 3.25L7 14.14 2 9.27l6.91-1.01L12 2z"/></svg>
                                    <svg viewBox="0 0 24 24"><path d="M12 2l3.09 6.26L22 9.27l-5 4.87 1.18 6.88L12 17.77l-6.18 3.25L7 14.14 2 9.27l6.91-1.01L12 2z"/></svg>
                                    <svg viewBox="0 0 24 24"><path d="M12 2l3.09 6.26L22 9.27l-5 4.87 1.18 6.88L12 17.77l-6.18 3.25L7 14.14 2 9.27l6.91-1.01L12 2z"/></svg>
                                    <svg viewBox="0 0 24 24"><path d="M12 2l3.09 6.26L22 9.27l-5 4.87 1.18 6.88L12 17.77l-6.18 3.25L7 14.14 2 9.27l6.91-1.01L12 2z"/></svg>
                                </div>
                            </div>
                            <p class="review-text">Excellente boutique ! Livraison ultra rapide et produit conforme. Je recommande !</p>
                        </div>
                        <div class="review-item">
                            <div class="review-header">
                                <div class="reviewer">
                                    <div class="reviewer-avatar">TM</div>
                                    <div>
                                        <div class="reviewer-name">Thomas M.</div>
                                        <div class="reviewer-date">Il y a 1 semaine</div>
                                    </div>
                                </div>
                                <div class="review-stars">
                                    <svg viewBox="0 0 24 24"><path d="M12 2l3.09 6.26L22 9.27l-5 4.87 1.18 6.88L12 17.77l-6.18 3.25L7 14.14 2 9.27l6.91-1.01L12 2z"/></svg>
                                    <svg viewBox="0 0 24 24"><path d="M12 2l3.09 6.26L22 9.27l-5 4.87 1.18 6.88L12 17.77l-6.18 3.25L7 14.14 2 9.27l6.91-1.01L12 2z"/></svg>
                                    <svg viewBox="0 0 24 24"><path d="M12 2l3.09 6.26L22 9.27l-5 4.87 1.18 6.88L12 17.77l-6.18 3.25L7 14.14 2 9.27l6.91-1.01L12 2z"/></svg>
                                    <svg viewBox="0 0 24 24"><path d="M12 2l3.09 6.26L22 9.27l-5 4.87 1.18 6.88L12 17.77l-6.18 3.25L7 14.14 2 9.27l6.91-1.01L12 2z"/></svg>
                                    <svg viewBox="0 0 24 24"><path d="M12 2l3.09 6.26L22 9.27l-5 4.87 1.18 6.88L12 17.77l-6.18 3.25L7 14.14 2 9.27l6.91-1.01L12 2z"/></svg>
                                </div>
                            </div>
                            <p class="review-text">Service client au top ! Ils ont résolu mon problème en quelques heures.</p>
                        </div>
                    </div>
                    <a href="#" class="see-all-link">Voir tous les avis →</a>
                </div>

                <!-- Categories Card -->
                <div class="sidebar-card">
                    <h3 class="card-title">
                        <svg fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 10h16M4 14h16M4 18h16"/></svg>
                        Catégories
                    </h3>
                    <div class="categories-list">
                        <a href="{{ route('demo.marketplace-multivendeur.categorie') }}" class="category-item">
                            Meubles
                            <span class="category-count">45</span>
                        </a>
                        <a href="{{ route('demo.marketplace-multivendeur.categorie') }}" class="category-item">
                            Décoration
                            <span class="category-count">62</span>
                        </a>
                        <a href="{{ route('demo.marketplace-multivendeur.categorie') }}" class="category-item">
                            Cuisine
                            <span class="category-count">28</span>
                        </a>
                        <a href="{{ route('demo.marketplace-multivendeur.categorie') }}" class="category-item">
                            Luminaires
                            <span class="category-count">21</span>
                        </a>
                    </div>
                </div>
            </aside>
        </div>
    </div>

    <script>
        // Animations removed for better UX
        document.addEventListener('DOMContentLoaded', () => {
            // No animations on page load for vendor page
        });

        // Tab switching
        function switchTab(btn, tabName) {
            document.querySelectorAll('.tab').forEach(t => t.classList.remove('active'));
            btn.classList.add('active');
            showNotification(`Section: ${tabName}`);
        }

        // Sort products
        function sortProducts(value) {
            showNotification(`Tri: ${value}`);
        }

        // Toggle wishlist
        function toggleWishlist(e, btn) {
            e.preventDefault();
            e.stopPropagation();
            btn.classList.toggle('active');
            showNotification(btn.classList.contains('active') ? 'Ajouté aux favoris' : 'Retiré des favoris');
        }

        // Follow vendor
        function followVendor() {
            const btn = event.target;
            btn.innerHTML = `
                <svg fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/></svg>
                Suivi
            `;
            showNotification('Boutique suivie !');
        }

        // Contact vendor
        function contactVendor() {
            showNotification('Ouverture du chat...');
        }

        // Notification
        function showNotification(message) {
            const notification = document.createElement('div');
            notification.style.cssText = `
                position: fixed;
                bottom: 24px;
                right: 24px;
                background: var(--black);
                color: white;
                padding: 16px 24px;
                border-radius: 12px;
                font-size: 14px;
                font-weight: 500;
                z-index: 2000;
                animation: slideIn 0.3s ease;
            `;
            notification.textContent = message;
            document.body.appendChild(notification);

            setTimeout(() => {
                notification.style.animation = 'slideOut 0.3s ease forwards';
                setTimeout(() => notification.remove(), 300);
            }, 2500);
        }

        // Animation keyframes
        const style = document.createElement('style');
        style.textContent = `
            @keyframes slideIn {
                from { transform: translateX(100px); opacity: 0; }
                to { transform: translateX(0); opacity: 1; }
            }
            @keyframes slideOut {
                from { transform: translateX(0); opacity: 1; }
                to { transform: translateX(100px); opacity: 0; }
            }
        `;
        document.head.appendChild(style);
    </script>
</body>
</html>
