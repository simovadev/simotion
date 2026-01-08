<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Meubles Artisanaux - ArtisanHub</title>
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
            --cream: #fefbf3;
            --cream-dark: #faf5eb;
            --white: #ffffff;
            --black: #1a1a1a;
            --gray-100: #f5f5f5;
            --gray-200: #e5e5e5;
            --gray-400: #a3a3a3;
            --gray-600: #525252;
            --success: #22c55e;
            --warning: #f59e0b;
            --accent: #d97706;
        }

        body {
            font-family: 'Nunito', sans-serif;
            background: var(--cream);
            color: var(--black);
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

        .header-top {
            background: var(--black);
            color: white;
            padding: 8px 0;
            font-size: 13px;
            text-align: center;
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
            width: 36px;
            height: 36px;
            background: linear-gradient(135deg, var(--primary), var(--primary-light));
            border-radius: 10px;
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
            transition: background 0.2s ease;
        }

        .search-bar button:hover {
            background: var(--primary-dark);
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
            transition: color 0.2s ease;
        }

        .header-link:hover {
            color: var(--primary);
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

        /* Breadcrumb */
        .breadcrumb {
            max-width: 1400px;
            margin: 0 auto;
            padding: 16px 24px;
            display: flex;
            align-items: center;
            gap: 8px;
            font-size: 14px;
            color: var(--gray-600);
        }

        .breadcrumb a {
            color: var(--gray-600);
            text-decoration: none;
            transition: color 0.2s ease;
        }

        .breadcrumb a:hover {
            color: var(--primary);
        }

        .breadcrumb span {
            color: var(--black);
            font-weight: 500;
        }

        /* Main Layout */
        .main-container {
            max-width: 1400px;
            margin: 0 auto;
            padding: 0 24px 60px;
            display: grid;
            grid-template-columns: 280px 1fr;
            gap: 32px;
        }

        /* Sidebar Filters */
        .sidebar {
            background: var(--white);
            border-radius: 16px;
            padding: 24px;
            height: fit-content;
            position: sticky;
            top: 140px;
        }

        .filter-section {
            margin-bottom: 24px;
            padding-bottom: 24px;
            border-bottom: 1px solid var(--gray-200);
        }

        .filter-section:last-child {
            margin-bottom: 0;
            padding-bottom: 0;
            border-bottom: none;
        }

        .filter-title {
            font-size: 14px;
            font-weight: 600;
            margin-bottom: 16px;
            display: flex;
            justify-content: space-between;
            align-items: center;
        }

        .filter-toggle {
            background: none;
            border: none;
            cursor: pointer;
            padding: 4px;
        }

        .filter-toggle svg {
            width: 16px;
            height: 16px;
            stroke: var(--gray-600);
            transition: transform 0.2s ease;
        }

        .filter-toggle.collapsed svg {
            transform: rotate(-90deg);
        }

        .filter-options {
            display: flex;
            flex-direction: column;
            gap: 12px;
        }

        .filter-option {
            display: flex;
            align-items: center;
            gap: 10px;
            cursor: pointer;
            font-size: 14px;
            color: var(--gray-600);
            transition: color 0.2s ease;
        }

        .filter-option:hover {
            color: var(--black);
        }

        .filter-checkbox {
            width: 18px;
            height: 18px;
            border: 2px solid var(--gray-400);
            border-radius: 4px;
            display: flex;
            align-items: center;
            justify-content: center;
            transition: all 0.2s ease;
        }

        .filter-option.active .filter-checkbox {
            background: var(--primary);
            border-color: var(--primary);
        }

        .filter-checkbox svg {
            width: 12px;
            height: 12px;
            stroke: white;
            opacity: 0;
            transition: opacity 0.2s ease;
        }

        .filter-option.active .filter-checkbox svg {
            opacity: 1;
        }

        .filter-count {
            margin-left: auto;
            font-size: 12px;
            color: var(--gray-400);
        }

        /* Price Range */
        .price-range {
            margin-top: 16px;
        }

        .price-inputs {
            display: flex;
            gap: 12px;
            margin-bottom: 16px;
        }

        .price-input {
            flex: 1;
            padding: 10px 12px;
            border: 1px solid var(--gray-200);
            border-radius: 8px;
            font-size: 14px;
            font-family: inherit;
        }

        .price-input:focus {
            outline: none;
            border-color: var(--primary);
        }

        .price-slider {
            width: 100%;
            height: 4px;
            background: var(--gray-200);
            border-radius: 2px;
            position: relative;
        }

        .price-slider-fill {
            position: absolute;
            left: 20%;
            right: 30%;
            height: 100%;
            background: var(--primary);
            border-radius: 2px;
        }

        .price-slider-handle {
            position: absolute;
            width: 16px;
            height: 16px;
            background: white;
            border: 2px solid var(--primary);
            border-radius: 50%;
            top: 50%;
            transform: translateY(-50%);
            cursor: grab;
        }

        .price-slider-handle:first-of-type {
            left: 20%;
        }

        .price-slider-handle:last-of-type {
            right: 30%;
        }

        /* Rating Filter */
        .rating-option {
            display: flex;
            align-items: center;
            gap: 8px;
            cursor: pointer;
            padding: 8px 0;
        }

        .rating-stars {
            display: flex;
            gap: 2px;
        }

        .rating-stars svg {
            width: 16px;
            height: 16px;
            fill: var(--warning);
        }

        .rating-stars svg.empty {
            fill: var(--gray-200);
        }

        .rating-text {
            font-size: 13px;
            color: var(--gray-600);
        }

        /* Products Section */
        .products-section {
            background: var(--white);
            border-radius: 16px;
            padding: 24px;
        }

        .products-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 24px;
        }

        .products-count {
            font-size: 14px;
            color: var(--gray-600);
        }

        .products-count strong {
            color: var(--black);
        }

        .products-sort {
            display: flex;
            align-items: center;
            gap: 12px;
        }

        .sort-label {
            font-size: 14px;
            color: var(--gray-600);
        }

        .sort-select {
            padding: 10px 16px;
            border: 1px solid var(--gray-200);
            border-radius: 8px;
            font-size: 14px;
            font-family: inherit;
            background: white;
            cursor: pointer;
        }

        .view-toggle {
            display: flex;
            gap: 4px;
            margin-left: 12px;
        }

        .view-btn {
            width: 40px;
            height: 40px;
            border: 1px solid var(--gray-200);
            background: white;
            border-radius: 8px;
            display: flex;
            align-items: center;
            justify-content: center;
            cursor: pointer;
            transition: all 0.2s ease;
        }

        .view-btn:hover, .view-btn.active {
            background: var(--primary);
            border-color: var(--primary);
        }

        .view-btn svg {
            width: 18px;
            height: 18px;
            stroke: var(--gray-600);
            transition: stroke 0.2s ease;
        }

        .view-btn:hover svg, .view-btn.active svg {
            stroke: white;
        }

        /* Products Grid */
        .products-grid {
            display: grid;
            grid-template-columns: repeat(3, 1fr);
            gap: 24px;
        }

        .products-grid.list-view {
            grid-template-columns: 1fr;
        }

        /* Product Card */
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
            box-shadow: 0 20px 40px rgba(0,0,0,0.1);
            border-color: transparent;
        }

        .products-grid.list-view .product-card {
            display: grid;
            grid-template-columns: 280px 1fr;
        }

        .product-image {
            aspect-ratio: 1;
            background: var(--gray-100);
            position: relative;
            overflow: hidden;
        }

        .products-grid.list-view .product-image {
            aspect-ratio: auto;
            height: 200px;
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

        .product-badges {
            position: absolute;
            top: 12px;
            left: 12px;
            display: flex;
            flex-direction: column;
            gap: 6px;
        }

        .product-badge {
            padding: 6px 12px;
            font-size: 11px;
            font-weight: 600;
            border-radius: 6px;
            text-transform: uppercase;
            letter-spacing: 0.5px;
        }

        .badge-sale {
            background: #ef4444;
            color: white;
        }

        .badge-new {
            background: var(--primary);
            color: white;
        }

        .badge-bestseller {
            background: var(--warning);
            color: white;
        }

        .product-wishlist {
            position: absolute;
            top: 12px;
            right: 12px;
            width: 36px;
            height: 36px;
            background: white;
            border: none;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            cursor: pointer;
            box-shadow: 0 2px 10px rgba(0,0,0,0.1);
            transition: all 0.2s ease;
        }

        .product-wishlist:hover {
            transform: scale(1.1);
        }

        .product-wishlist svg {
            width: 18px;
            height: 18px;
            stroke: var(--gray-600);
            fill: none;
            transition: all 0.2s ease;
        }

        .product-wishlist.active svg {
            fill: #ef4444;
            stroke: #ef4444;
        }

        .product-info {
            padding: 20px;
        }

        .product-vendor {
            font-size: 12px;
            color: var(--primary);
            font-weight: 500;
            margin-bottom: 8px;
        }

        .product-title {
            font-size: 15px;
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
            gap: 8px;
            margin-bottom: 12px;
        }

        .product-stars {
            display: flex;
            gap: 2px;
        }

        .product-stars svg {
            width: 14px;
            height: 14px;
            fill: var(--warning);
        }

        .product-stars svg.empty {
            fill: var(--gray-200);
        }

        .product-reviews {
            font-size: 12px;
            color: var(--gray-600);
        }

        .product-price {
            display: flex;
            align-items: center;
            gap: 10px;
            margin-bottom: 16px;
        }

        .price-current {
            font-size: 20px;
            font-weight: 700;
            color: var(--black);
        }

        .price-original {
            font-size: 14px;
            color: var(--gray-400);
            text-decoration: line-through;
        }

        .price-discount {
            font-size: 12px;
            font-weight: 600;
            color: #ef4444;
            background: rgba(239,68,68,0.1);
            padding: 4px 8px;
            border-radius: 4px;
        }

        .product-shipping {
            font-size: 12px;
            color: var(--success);
            display: flex;
            align-items: center;
            gap: 6px;
            margin-bottom: 16px;
        }

        .product-shipping svg {
            width: 16px;
            height: 16px;
        }

        .product-actions {
            display: flex;
            gap: 10px;
        }

        .btn-cart {
            flex: 1;
            padding: 12px;
            background: var(--primary);
            color: white;
            border: none;
            border-radius: 10px;
            font-size: 14px;
            font-weight: 600;
            cursor: pointer;
            transition: all 0.2s ease;
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 8px;
        }

        .btn-cart:hover {
            background: var(--primary-dark);
            transform: translateY(-2px);
        }

        .btn-cart svg {
            width: 18px;
            height: 18px;
        }

        .btn-quick {
            width: 44px;
            height: 44px;
            background: var(--gray-100);
            border: none;
            border-radius: 10px;
            display: flex;
            align-items: center;
            justify-content: center;
            cursor: pointer;
            transition: all 0.2s ease;
        }

        .btn-quick:hover {
            background: var(--gray-200);
        }

        .btn-quick svg {
            width: 20px;
            height: 20px;
            stroke: var(--gray-600);
        }

        /* Pagination */
        .pagination {
            display: flex;
            justify-content: center;
            align-items: center;
            gap: 8px;
            margin-top: 40px;
        }

        .pagination-btn {
            width: 44px;
            height: 44px;
            border: 1px solid var(--gray-200);
            background: white;
            border-radius: 10px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 14px;
            font-weight: 500;
            cursor: pointer;
            transition: all 0.2s ease;
        }

        .pagination-btn:hover {
            border-color: var(--primary);
            color: var(--primary);
        }

        .pagination-btn.active {
            background: var(--primary);
            border-color: var(--primary);
            color: white;
        }

        .pagination-btn svg {
            width: 18px;
            height: 18px;
        }

        /* Quick View Modal */
        .modal-overlay {
            position: fixed;
            inset: 0;
            background: rgba(0,0,0,0.6);
            display: flex;
            align-items: center;
            justify-content: center;
            z-index: 1000;
            opacity: 0;
            visibility: hidden;
            transition: all 0.3s ease;
        }

        .modal-overlay.active {
            opacity: 1;
            visibility: visible;
        }

        .quick-modal {
            background: white;
            border-radius: 20px;
            width: 900px;
            max-width: 90%;
            max-height: 90vh;
            overflow-y: auto;
            display: grid;
            grid-template-columns: 1fr 1fr;
            transform: scale(0.9);
            transition: transform 0.3s ease;
        }

        .modal-overlay.active .quick-modal {
            transform: scale(1);
        }

        .quick-gallery {
            padding: 40px;
            background: var(--gray-100);
        }

        .quick-gallery-main {
            aspect-ratio: 1;
            border-radius: 16px;
            overflow: hidden;
            margin-bottom: 16px;
            background: white;
        }

        .quick-gallery-main img {
            width: 100%;
            height: 100%;
            object-fit: cover;
        }

        .quick-gallery-thumbs {
            display: flex;
            gap: 12px;
        }

        .gallery-thumb {
            width: 70px;
            height: 70px;
            border-radius: 10px;
            overflow: hidden;
            cursor: pointer;
            border: 2px solid transparent;
            transition: border-color 0.2s ease;
        }

        .gallery-thumb:hover, .gallery-thumb.active {
            border-color: var(--primary);
        }

        .gallery-thumb img {
            width: 100%;
            height: 100%;
            object-fit: cover;
        }

        .quick-info {
            padding: 40px;
            position: relative;
        }

        .quick-close {
            position: absolute;
            top: 20px;
            right: 20px;
            width: 40px;
            height: 40px;
            background: var(--gray-100);
            border: none;
            border-radius: 10px;
            cursor: pointer;
            display: flex;
            align-items: center;
            justify-content: center;
            transition: background 0.2s ease;
        }

        .quick-close:hover {
            background: var(--gray-200);
        }

        .quick-close svg {
            width: 20px;
            height: 20px;
            stroke: var(--gray-600);
        }

        .quick-vendor {
            font-size: 14px;
            color: var(--primary);
            font-weight: 500;
            margin-bottom: 8px;
        }

        .quick-title {
            font-size: 24px;
            font-weight: 700;
            margin-bottom: 16px;
            line-height: 1.3;
        }

        .quick-rating {
            display: flex;
            align-items: center;
            gap: 12px;
            margin-bottom: 20px;
        }

        .quick-price {
            display: flex;
            align-items: center;
            gap: 16px;
            margin-bottom: 24px;
        }

        .quick-price-current {
            font-size: 32px;
            font-weight: 700;
        }

        .quick-price-original {
            font-size: 18px;
            color: var(--gray-400);
            text-decoration: line-through;
        }

        .quick-description {
            font-size: 14px;
            color: var(--gray-600);
            line-height: 1.6;
            margin-bottom: 24px;
        }

        .quick-options {
            margin-bottom: 24px;
        }

        .option-label {
            font-size: 14px;
            font-weight: 600;
            margin-bottom: 12px;
        }

        .option-values {
            display: flex;
            gap: 10px;
            flex-wrap: wrap;
        }

        .option-value {
            padding: 10px 20px;
            border: 1px solid var(--gray-200);
            border-radius: 8px;
            font-size: 14px;
            cursor: pointer;
            transition: all 0.2s ease;
        }

        .option-value:hover, .option-value.selected {
            border-color: var(--primary);
            background: rgba(5,150,105,0.05);
        }

        .quick-quantity {
            display: flex;
            align-items: center;
            gap: 16px;
            margin-bottom: 24px;
        }

        .quantity-control {
            display: flex;
            align-items: center;
            border: 1px solid var(--gray-200);
            border-radius: 10px;
            overflow: hidden;
        }

        .quantity-btn {
            width: 44px;
            height: 44px;
            background: white;
            border: none;
            font-size: 18px;
            cursor: pointer;
            transition: background 0.2s ease;
        }

        .quantity-btn:hover {
            background: var(--gray-100);
        }

        .quantity-value {
            width: 60px;
            text-align: center;
            font-size: 16px;
            font-weight: 500;
            border: none;
            background: transparent;
        }

        .quick-buttons {
            display: flex;
            gap: 12px;
        }

        .btn-add-cart {
            flex: 1;
            padding: 16px;
            background: var(--primary);
            color: white;
            border: none;
            border-radius: 12px;
            font-size: 15px;
            font-weight: 600;
            cursor: pointer;
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 10px;
            transition: all 0.2s ease;
        }

        .btn-add-cart:hover {
            background: var(--primary-dark);
            transform: translateY(-2px);
        }

        .btn-buy-now {
            padding: 16px 32px;
            background: var(--black);
            color: white;
            border: none;
            border-radius: 12px;
            font-size: 15px;
            font-weight: 600;
            cursor: pointer;
            transition: all 0.2s ease;
        }

        .btn-buy-now:hover {
            background: #262626;
        }

        /* Responsive */
        @media (max-width: 1024px) {
            .main-container {
                grid-template-columns: 1fr;
            }

            .sidebar {
                display: none;
            }

            .products-grid {
                grid-template-columns: repeat(2, 1fr);
            }
        }

        @media (max-width: 768px) {
            .header-main {
                flex-wrap: wrap;
            }

            .search-bar {
                order: 3;
                max-width: 100%;
                width: 100%;
                margin-top: 16px;
            }

            .products-grid {
                grid-template-columns: 1fr;
            }

            .quick-modal {
                grid-template-columns: 1fr;
            }

            .quick-gallery {
                padding: 20px;
            }

            .quick-info {
                padding: 20px;
            }
        }
    </style>
</head>
<body>
    <!-- Header -->
    <header class="header">
        <div class="header-top">
            Livraison gratuite à partir de 50€ d'achat - Code: ARTISAN2024
        </div>
        <div class="header-main">
            <a href="{{ route('demo.marketplace-multivendeur') }}" class="logo">
                <div class="logo-icon">
                    <svg fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11.049 2.927c.3-.921 1.603-.921 1.902 0l1.519 4.674a1 1 0 00.95.69h4.915c.969 0 1.371 1.24.588 1.81l-3.976 2.888a1 1 0 00-.363 1.118l1.518 4.674c.3.922-.755 1.688-1.538 1.118l-3.976-2.888a1 1 0 00-1.176 0l-3.976 2.888c-.783.57-1.838-.197-1.538-1.118l1.518-4.674a1 1 0 00-.363-1.118l-3.976-2.888c-.784-.57-.38-1.81.588-1.81h4.914a1 1 0 00.951-.69l1.519-4.674z"/></svg>
                </div>
                ArtisanHub
            </a>

            <div class="search-bar">
                <input type="text" placeholder="Rechercher parmi 10 000 créations artisanales..." id="searchInput">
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

    <!-- Breadcrumb -->
    <nav class="breadcrumb">
        <a href="{{ route('demo.marketplace-multivendeur') }}">Accueil</a>
        <svg width="16" height="16" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"/></svg>
        <span>Meubles Artisanaux</span>
    </nav>

    <!-- Main Content -->
    <div class="main-container">
        <!-- Sidebar Filters -->
        <aside class="sidebar">
            <div class="filter-section">
                <div class="filter-title">
                    Catégories
                    <button class="filter-toggle"><svg fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"/></svg></button>
                </div>
                <div class="filter-options">
                    <label class="filter-option active" onclick="toggleFilter(this)">
                        <div class="filter-checkbox"><svg fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/></svg></div>
                        Tables
                        <span class="filter-count">245</span>
                    </label>
                    <label class="filter-option" onclick="toggleFilter(this)">
                        <div class="filter-checkbox"><svg fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/></svg></div>
                        Chaises & Fauteuils
                        <span class="filter-count">192</span>
                    </label>
                    <label class="filter-option" onclick="toggleFilter(this)">
                        <div class="filter-checkbox"><svg fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/></svg></div>
                        Rangements
                        <span class="filter-count">156</span>
                    </label>
                    <label class="filter-option" onclick="toggleFilter(this)">
                        <div class="filter-checkbox"><svg fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/></svg></div>
                        Luminaires
                        <span class="filter-count">123</span>
                    </label>
                    <label class="filter-option" onclick="toggleFilter(this)">
                        <div class="filter-checkbox"><svg fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/></svg></div>
                        Décoration
                        <span class="filter-count">234</span>
                    </label>
                </div>
            </div>

            <div class="filter-section">
                <div class="filter-title">
                    Essences de bois
                    <button class="filter-toggle"><svg fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"/></svg></button>
                </div>
                <div class="filter-options">
                    <label class="filter-option" onclick="toggleFilter(this)">
                        <div class="filter-checkbox"><svg fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/></svg></div>
                        Chêne massif
                        <span class="filter-count">142</span>
                    </label>
                    <label class="filter-option" onclick="toggleFilter(this)">
                        <div class="filter-checkbox"><svg fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/></svg></div>
                        Noyer
                        <span class="filter-count">98</span>
                    </label>
                    <label class="filter-option" onclick="toggleFilter(this)">
                        <div class="filter-checkbox"><svg fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/></svg></div>
                        Hêtre
                        <span class="filter-count">87</span>
                    </label>
                    <label class="filter-option" onclick="toggleFilter(this)">
                        <div class="filter-checkbox"><svg fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/></svg></div>
                        Pin recyclé
                        <span class="filter-count">56</span>
                    </label>
                </div>
            </div>

            <div class="filter-section">
                <div class="filter-title">
                    Prix
                    <button class="filter-toggle"><svg fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"/></svg></button>
                </div>
                <div class="price-range">
                    <div class="price-inputs">
                        <input type="number" class="price-input" placeholder="Min" value="0">
                        <input type="number" class="price-input" placeholder="Max" value="2000">
                    </div>
                    <div class="price-slider">
                        <div class="price-slider-fill"></div>
                        <div class="price-slider-handle"></div>
                        <div class="price-slider-handle"></div>
                    </div>
                </div>
            </div>

            <div class="filter-section">
                <div class="filter-title">
                    Évaluation
                    <button class="filter-toggle"><svg fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"/></svg></button>
                </div>
                <div class="filter-options">
                    <div class="rating-option" onclick="selectRating(this, 4)">
                        <div class="rating-stars">
                            <svg viewBox="0 0 24 24"><path d="M12 2l3.09 6.26L22 9.27l-5 4.87 1.18 6.88L12 17.77l-6.18 3.25L7 14.14 2 9.27l6.91-1.01L12 2z"/></svg>
                            <svg viewBox="0 0 24 24"><path d="M12 2l3.09 6.26L22 9.27l-5 4.87 1.18 6.88L12 17.77l-6.18 3.25L7 14.14 2 9.27l6.91-1.01L12 2z"/></svg>
                            <svg viewBox="0 0 24 24"><path d="M12 2l3.09 6.26L22 9.27l-5 4.87 1.18 6.88L12 17.77l-6.18 3.25L7 14.14 2 9.27l6.91-1.01L12 2z"/></svg>
                            <svg viewBox="0 0 24 24"><path d="M12 2l3.09 6.26L22 9.27l-5 4.87 1.18 6.88L12 17.77l-6.18 3.25L7 14.14 2 9.27l6.91-1.01L12 2z"/></svg>
                            <svg class="empty" viewBox="0 0 24 24"><path d="M12 2l3.09 6.26L22 9.27l-5 4.87 1.18 6.88L12 17.77l-6.18 3.25L7 14.14 2 9.27l6.91-1.01L12 2z"/></svg>
                        </div>
                        <span class="rating-text">& plus</span>
                    </div>
                    <div class="rating-option" onclick="selectRating(this, 3)">
                        <div class="rating-stars">
                            <svg viewBox="0 0 24 24"><path d="M12 2l3.09 6.26L22 9.27l-5 4.87 1.18 6.88L12 17.77l-6.18 3.25L7 14.14 2 9.27l6.91-1.01L12 2z"/></svg>
                            <svg viewBox="0 0 24 24"><path d="M12 2l3.09 6.26L22 9.27l-5 4.87 1.18 6.88L12 17.77l-6.18 3.25L7 14.14 2 9.27l6.91-1.01L12 2z"/></svg>
                            <svg viewBox="0 0 24 24"><path d="M12 2l3.09 6.26L22 9.27l-5 4.87 1.18 6.88L12 17.77l-6.18 3.25L7 14.14 2 9.27l6.91-1.01L12 2z"/></svg>
                            <svg class="empty" viewBox="0 0 24 24"><path d="M12 2l3.09 6.26L22 9.27l-5 4.87 1.18 6.88L12 17.77l-6.18 3.25L7 14.14 2 9.27l6.91-1.01L12 2z"/></svg>
                            <svg class="empty" viewBox="0 0 24 24"><path d="M12 2l3.09 6.26L22 9.27l-5 4.87 1.18 6.88L12 17.77l-6.18 3.25L7 14.14 2 9.27l6.91-1.01L12 2z"/></svg>
                        </div>
                        <span class="rating-text">& plus</span>
                    </div>
                </div>
            </div>

            <div class="filter-section">
                <div class="filter-title">
                    Artisans
                    <button class="filter-toggle"><svg fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"/></svg></button>
                </div>
                <div class="filter-options">
                    <label class="filter-option" onclick="toggleFilter(this)">
                        <div class="filter-checkbox"><svg fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/></svg></div>
                        Atelier du Bois
                        <span class="filter-count">89</span>
                    </label>
                    <label class="filter-option" onclick="toggleFilter(this)">
                        <div class="filter-checkbox"><svg fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/></svg></div>
                        Ébénisterie Martin
                        <span class="filter-count">67</span>
                    </label>
                    <label class="filter-option" onclick="toggleFilter(this)">
                        <div class="filter-checkbox"><svg fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/></svg></div>
                        Bois & Design
                        <span class="filter-count">54</span>
                    </label>
                </div>
            </div>
        </aside>

        <!-- Products Section -->
        <main class="products-section">
            <div class="products-header">
                <span class="products-count"><strong>950</strong> créations artisanales</span>
                <div class="products-sort">
                    <span class="sort-label">Trier par:</span>
                    <select class="sort-select" onchange="sortProducts(this.value)">
                        <option value="relevance">Pertinence</option>
                        <option value="price-asc">Prix croissant</option>
                        <option value="price-desc">Prix décroissant</option>
                        <option value="rating">Meilleures notes</option>
                        <option value="newest">Nouveautés</option>
                    </select>
                    <div class="view-toggle">
                        <button class="view-btn active" onclick="setView('grid')">
                            <svg fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2H6a2 2 0 01-2-2V6zM14 6a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2h-2a2 2 0 01-2-2V6zM4 16a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2H6a2 2 0 01-2-2v-2zM14 16a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2h-2a2 2 0 01-2-2v-2z"/></svg>
                        </button>
                        <button class="view-btn" onclick="setView('list')">
                            <svg fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 10h16M4 14h16M4 18h16"/></svg>
                        </button>
                    </div>
                </div>
            </div>

            <div class="products-grid" id="productsGrid">
                <!-- Product 1 -->
                <div class="product-card" onclick="openQuickView()">
                    <div class="product-image">
                        <img src="https://images.unsplash.com/photo-1555041469-a586c61ea9bc?w=500" alt="Table basse chêne">
                        <div class="product-badges">
                            <span class="product-badge badge-bestseller">Best-seller</span>
                        </div>
                        <button class="product-wishlist" onclick="toggleWishlist(event, this)">
                            <svg viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4.318 6.318a4.5 4.5 0 000 6.364L12 20.364l7.682-7.682a4.5 4.5 0 00-6.364-6.364L12 7.636l-1.318-1.318a4.5 4.5 0 00-6.364 0z"/></svg>
                        </button>
                    </div>
                    <div class="product-info">
                        <span class="product-vendor">Atelier du Bois</span>
                        <h3 class="product-title">Table basse en chêne massif - Design scandinave</h3>
                        <div class="product-rating">
                            <div class="product-stars">
                                <svg viewBox="0 0 24 24"><path d="M12 2l3.09 6.26L22 9.27l-5 4.87 1.18 6.88L12 17.77l-6.18 3.25L7 14.14 2 9.27l6.91-1.01L12 2z"/></svg>
                                <svg viewBox="0 0 24 24"><path d="M12 2l3.09 6.26L22 9.27l-5 4.87 1.18 6.88L12 17.77l-6.18 3.25L7 14.14 2 9.27l6.91-1.01L12 2z"/></svg>
                                <svg viewBox="0 0 24 24"><path d="M12 2l3.09 6.26L22 9.27l-5 4.87 1.18 6.88L12 17.77l-6.18 3.25L7 14.14 2 9.27l6.91-1.01L12 2z"/></svg>
                                <svg viewBox="0 0 24 24"><path d="M12 2l3.09 6.26L22 9.27l-5 4.87 1.18 6.88L12 17.77l-6.18 3.25L7 14.14 2 9.27l6.91-1.01L12 2z"/></svg>
                                <svg viewBox="0 0 24 24"><path d="M12 2l3.09 6.26L22 9.27l-5 4.87 1.18 6.88L12 17.77l-6.18 3.25L7 14.14 2 9.27l6.91-1.01L12 2z"/></svg>
                            </div>
                            <span class="product-reviews">(156 avis)</span>
                        </div>
                        <div class="product-price">
                            <span class="price-current">459 €</span>
                        </div>
                        <div class="product-shipping">
                            <svg fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/></svg>
                            Livraison gratuite
                        </div>
                        <div class="product-actions">
                            <button class="btn-cart" onclick="addToCart(event)">
                                <svg fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 3h2l.4 2M7 13h10l4-8H5.4M7 13L5.4 5M7 13l-2.293 2.293c-.63.63-.184 1.707.707 1.707H17m0 0a2 2 0 100 4 2 2 0 000-4zm-8 2a2 2 0 11-4 0 2 2 0 014 0z"/></svg>
                                Ajouter
                            </button>
                            <button class="btn-quick" onclick="openQuickView(event)">
                                <svg fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"/></svg>
                            </button>
                        </div>
                    </div>
                </div>

                <!-- Product 2 -->
                <div class="product-card">
                    <div class="product-image">
                        <img src="https://images.unsplash.com/photo-1506439773649-6e0eb8cfb237?w=500" alt="Lampe artisanale">
                        <div class="product-badges">
                            <span class="product-badge badge-sale">-20%</span>
                        </div>
                        <button class="product-wishlist" onclick="toggleWishlist(event, this)">
                            <svg viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4.318 6.318a4.5 4.5 0 000 6.364L12 20.364l7.682-7.682a4.5 4.5 0 00-6.364-6.364L12 7.636l-1.318-1.318a4.5 4.5 0 00-6.364 0z"/></svg>
                        </button>
                    </div>
                    <div class="product-info">
                        <span class="product-vendor">Ébénisterie Martin</span>
                        <h3 class="product-title">Lampe de bureau en bois de noyer - Collection Nature</h3>
                        <div class="product-rating">
                            <div class="product-stars">
                                <svg viewBox="0 0 24 24"><path d="M12 2l3.09 6.26L22 9.27l-5 4.87 1.18 6.88L12 17.77l-6.18 3.25L7 14.14 2 9.27l6.91-1.01L12 2z"/></svg>
                                <svg viewBox="0 0 24 24"><path d="M12 2l3.09 6.26L22 9.27l-5 4.87 1.18 6.88L12 17.77l-6.18 3.25L7 14.14 2 9.27l6.91-1.01L12 2z"/></svg>
                                <svg viewBox="0 0 24 24"><path d="M12 2l3.09 6.26L22 9.27l-5 4.87 1.18 6.88L12 17.77l-6.18 3.25L7 14.14 2 9.27l6.91-1.01L12 2z"/></svg>
                                <svg viewBox="0 0 24 24"><path d="M12 2l3.09 6.26L22 9.27l-5 4.87 1.18 6.88L12 17.77l-6.18 3.25L7 14.14 2 9.27l6.91-1.01L12 2z"/></svg>
                                <svg class="empty" viewBox="0 0 24 24"><path d="M12 2l3.09 6.26L22 9.27l-5 4.87 1.18 6.88L12 17.77l-6.18 3.25L7 14.14 2 9.27l6.91-1.01L12 2z"/></svg>
                            </div>
                            <span class="product-reviews">(92 avis)</span>
                        </div>
                        <div class="product-price">
                            <span class="price-current">159 €</span>
                            <span class="price-original">199 €</span>
                            <span class="price-discount">-20%</span>
                        </div>
                        <div class="product-shipping">
                            <svg fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/></svg>
                            Livraison gratuite
                        </div>
                        <div class="product-actions">
                            <button class="btn-cart" onclick="addToCart(event)">
                                <svg fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 3h2l.4 2M7 13h10l4-8H5.4M7 13L5.4 5M7 13l-2.293 2.293c-.63.63-.184 1.707.707 1.707H17m0 0a2 2 0 100 4 2 2 0 000-4zm-8 2a2 2 0 11-4 0 2 2 0 014 0z"/></svg>
                                Ajouter
                            </button>
                            <button class="btn-quick">
                                <svg fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"/></svg>
                            </button>
                        </div>
                    </div>
                </div>

                <!-- Product 3 -->
                <div class="product-card">
                    <div class="product-image">
                        <img src="https://images.unsplash.com/photo-1493663284031-b7e3aefcae8e?w=500" alt="Étagère murale">
                        <div class="product-badges">
                            <span class="product-badge badge-new">Nouveau</span>
                        </div>
                        <button class="product-wishlist active" onclick="toggleWishlist(event, this)">
                            <svg viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4.318 6.318a4.5 4.5 0 000 6.364L12 20.364l7.682-7.682a4.5 4.5 0 00-6.364-6.364L12 7.636l-1.318-1.318a4.5 4.5 0 00-6.364 0z"/></svg>
                        </button>
                    </div>
                    <div class="product-info">
                        <span class="product-vendor">Atelier du Bois</span>
                        <h3 class="product-title">Étagère murale modulaire en hêtre - Style industriel</h3>
                        <div class="product-rating">
                            <div class="product-stars">
                                <svg viewBox="0 0 24 24"><path d="M12 2l3.09 6.26L22 9.27l-5 4.87 1.18 6.88L12 17.77l-6.18 3.25L7 14.14 2 9.27l6.91-1.01L12 2z"/></svg>
                                <svg viewBox="0 0 24 24"><path d="M12 2l3.09 6.26L22 9.27l-5 4.87 1.18 6.88L12 17.77l-6.18 3.25L7 14.14 2 9.27l6.91-1.01L12 2z"/></svg>
                                <svg viewBox="0 0 24 24"><path d="M12 2l3.09 6.26L22 9.27l-5 4.87 1.18 6.88L12 17.77l-6.18 3.25L7 14.14 2 9.27l6.91-1.01L12 2z"/></svg>
                                <svg viewBox="0 0 24 24"><path d="M12 2l3.09 6.26L22 9.27l-5 4.87 1.18 6.88L12 17.77l-6.18 3.25L7 14.14 2 9.27l6.91-1.01L12 2z"/></svg>
                                <svg viewBox="0 0 24 24"><path d="M12 2l3.09 6.26L22 9.27l-5 4.87 1.18 6.88L12 17.77l-6.18 3.25L7 14.14 2 9.27l6.91-1.01L12 2z"/></svg>
                            </div>
                            <span class="product-reviews">(76 avis)</span>
                        </div>
                        <div class="product-price">
                            <span class="price-current">289 €</span>
                        </div>
                        <div class="product-shipping">
                            <svg fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/></svg>
                            Livraison gratuite
                        </div>
                        <div class="product-actions">
                            <button class="btn-cart" onclick="addToCart(event)">
                                <svg fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 3h2l.4 2M7 13h10l4-8H5.4M7 13L5.4 5M7 13l-2.293 2.293c-.63.63-.184 1.707.707 1.707H17m0 0a2 2 0 100 4 2 2 0 000-4zm-8 2a2 2 0 11-4 0 2 2 0 014 0z"/></svg>
                                Ajouter
                            </button>
                            <button class="btn-quick">
                                <svg fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"/></svg>
                            </button>
                        </div>
                    </div>
                </div>

                <!-- Product 4 -->
                <div class="product-card">
                    <div class="product-image">
                        <img src="https://images.unsplash.com/photo-1567538096621-38d2284b23ff?w=500" alt="Chaise design">
                        <button class="product-wishlist" onclick="toggleWishlist(event, this)">
                            <svg viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4.318 6.318a4.5 4.5 0 000 6.364L12 20.364l7.682-7.682a4.5 4.5 0 00-6.364-6.364L12 7.636l-1.318-1.318a4.5 4.5 0 00-6.364 0z"/></svg>
                        </button>
                    </div>
                    <div class="product-info">
                        <span class="product-vendor">Bois & Design</span>
                        <h3 class="product-title">Chaise de salle à manger en chêne - Lot de 2</h3>
                        <div class="product-rating">
                            <div class="product-stars">
                                <svg viewBox="0 0 24 24"><path d="M12 2l3.09 6.26L22 9.27l-5 4.87 1.18 6.88L12 17.77l-6.18 3.25L7 14.14 2 9.27l6.91-1.01L12 2z"/></svg>
                                <svg viewBox="0 0 24 24"><path d="M12 2l3.09 6.26L22 9.27l-5 4.87 1.18 6.88L12 17.77l-6.18 3.25L7 14.14 2 9.27l6.91-1.01L12 2z"/></svg>
                                <svg viewBox="0 0 24 24"><path d="M12 2l3.09 6.26L22 9.27l-5 4.87 1.18 6.88L12 17.77l-6.18 3.25L7 14.14 2 9.27l6.91-1.01L12 2z"/></svg>
                                <svg viewBox="0 0 24 24"><path d="M12 2l3.09 6.26L22 9.27l-5 4.87 1.18 6.88L12 17.77l-6.18 3.25L7 14.14 2 9.27l6.91-1.01L12 2z"/></svg>
                                <svg class="empty" viewBox="0 0 24 24"><path d="M12 2l3.09 6.26L22 9.27l-5 4.87 1.18 6.88L12 17.77l-6.18 3.25L7 14.14 2 9.27l6.91-1.01L12 2z"/></svg>
                            </div>
                            <span class="product-reviews">(134 avis)</span>
                        </div>
                        <div class="product-price">
                            <span class="price-current">319 €</span>
                        </div>
                        <div class="product-shipping">
                            <svg fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/></svg>
                            Livraison gratuite
                        </div>
                        <div class="product-actions">
                            <button class="btn-cart" onclick="addToCart(event)">
                                <svg fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 3h2l.4 2M7 13h10l4-8H5.4M7 13L5.4 5M7 13l-2.293 2.293c-.63.63-.184 1.707.707 1.707H17m0 0a2 2 0 100 4 2 2 0 000-4zm-8 2a2 2 0 11-4 0 2 2 0 014 0z"/></svg>
                                Ajouter
                            </button>
                            <button class="btn-quick">
                                <svg fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"/></svg>
                            </button>
                        </div>
                    </div>
                </div>

                <!-- Product 5 -->
                <div class="product-card">
                    <div class="product-image">
                        <img src="https://images.unsplash.com/photo-1540932239986-30128078f3c5?w=500" alt="Miroir artisanal">
                        <div class="product-badges">
                            <span class="product-badge badge-sale">-15%</span>
                        </div>
                        <button class="product-wishlist" onclick="toggleWishlist(event, this)">
                            <svg viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4.318 6.318a4.5 4.5 0 000 6.364L12 20.364l7.682-7.682a4.5 4.5 0 00-6.364-6.364L12 7.636l-1.318-1.318a4.5 4.5 0 00-6.364 0z"/></svg>
                        </button>
                    </div>
                    <div class="product-info">
                        <span class="product-vendor">Atelier du Bois</span>
                        <h3 class="product-title">Miroir mural rond en bois de pin recyclé</h3>
                        <div class="product-rating">
                            <div class="product-stars">
                                <svg viewBox="0 0 24 24"><path d="M12 2l3.09 6.26L22 9.27l-5 4.87 1.18 6.88L12 17.77l-6.18 3.25L7 14.14 2 9.27l6.91-1.01L12 2z"/></svg>
                                <svg viewBox="0 0 24 24"><path d="M12 2l3.09 6.26L22 9.27l-5 4.87 1.18 6.88L12 17.77l-6.18 3.25L7 14.14 2 9.27l6.91-1.01L12 2z"/></svg>
                                <svg viewBox="0 0 24 24"><path d="M12 2l3.09 6.26L22 9.27l-5 4.87 1.18 6.88L12 17.77l-6.18 3.25L7 14.14 2 9.27l6.91-1.01L12 2z"/></svg>
                                <svg viewBox="0 0 24 24"><path d="M12 2l3.09 6.26L22 9.27l-5 4.87 1.18 6.88L12 17.77l-6.18 3.25L7 14.14 2 9.27l6.91-1.01L12 2z"/></svg>
                                <svg viewBox="0 0 24 24"><path d="M12 2l3.09 6.26L22 9.27l-5 4.87 1.18 6.88L12 17.77l-6.18 3.25L7 14.14 2 9.27l6.91-1.01L12 2z"/></svg>
                            </div>
                            <span class="product-reviews">(124 avis)</span>
                        </div>
                        <div class="product-price">
                            <span class="price-current">169 €</span>
                            <span class="price-original">199 €</span>
                            <span class="price-discount">-15%</span>
                        </div>
                        <div class="product-shipping">
                            <svg fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/></svg>
                            Livraison gratuite
                        </div>
                        <div class="product-actions">
                            <button class="btn-cart" onclick="addToCart(event)">
                                <svg fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 3h2l.4 2M7 13h10l4-8H5.4M7 13L5.4 5M7 13l-2.293 2.293c-.63.63-.184 1.707.707 1.707H17m0 0a2 2 0 100 4 2 2 0 000-4zm-8 2a2 2 0 11-4 0 2 2 0 014 0z"/></svg>
                                Ajouter
                            </button>
                            <button class="btn-quick">
                                <svg fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"/></svg>
                            </button>
                        </div>
                    </div>
                </div>

                <!-- Product 6 -->
                <div class="product-card">
                    <div class="product-image">
                        <img src="https://images.unsplash.com/photo-1555041469-a586c61ea9bc?w=500" alt="Console d'entrée">
                        <button class="product-wishlist" onclick="toggleWishlist(event, this)">
                            <svg viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4.318 6.318a4.5 4.5 0 000 6.364L12 20.364l7.682-7.682a4.5 4.5 0 00-6.364-6.364L12 7.636l-1.318-1.318a4.5 4.5 0 00-6.364 0z"/></svg>
                        </button>
                    </div>
                    <div class="product-info">
                        <span class="product-vendor">Ébénisterie Martin</span>
                        <h3 class="product-title">Console d'entrée en noyer avec tiroir secret</h3>
                        <div class="product-rating">
                            <div class="product-stars">
                                <svg viewBox="0 0 24 24"><path d="M12 2l3.09 6.26L22 9.27l-5 4.87 1.18 6.88L12 17.77l-6.18 3.25L7 14.14 2 9.27l6.91-1.01L12 2z"/></svg>
                                <svg viewBox="0 0 24 24"><path d="M12 2l3.09 6.26L22 9.27l-5 4.87 1.18 6.88L12 17.77l-6.18 3.25L7 14.14 2 9.27l6.91-1.01L12 2z"/></svg>
                                <svg viewBox="0 0 24 24"><path d="M12 2l3.09 6.26L22 9.27l-5 4.87 1.18 6.88L12 17.77l-6.18 3.25L7 14.14 2 9.27l6.91-1.01L12 2z"/></svg>
                                <svg viewBox="0 0 24 24"><path d="M12 2l3.09 6.26L22 9.27l-5 4.87 1.18 6.88L12 17.77l-6.18 3.25L7 14.14 2 9.27l6.91-1.01L12 2z"/></svg>
                                <svg viewBox="0 0 24 24"><path d="M12 2l3.09 6.26L22 9.27l-5 4.87 1.18 6.88L12 17.77l-6.18 3.25L7 14.14 2 9.27l6.91-1.01L12 2z"/></svg>
                            </div>
                            <span class="product-reviews">(78 avis)</span>
                        </div>
                        <div class="product-price">
                            <span class="price-current">549 €</span>
                        </div>
                        <div class="product-shipping">
                            <svg fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/></svg>
                            Livraison gratuite
                        </div>
                        <div class="product-actions">
                            <button class="btn-cart" onclick="addToCart(event)">
                                <svg fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 3h2l.4 2M7 13h10l4-8H5.4M7 13L5.4 5M7 13l-2.293 2.293c-.63.63-.184 1.707.707 1.707H17m0 0a2 2 0 100 4 2 2 0 000-4zm-8 2a2 2 0 11-4 0 2 2 0 014 0z"/></svg>
                                Ajouter
                            </button>
                            <button class="btn-quick">
                                <svg fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"/></svg>
                            </button>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Pagination -->
            <div class="pagination">
                <button class="pagination-btn"><svg fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7"/></svg></button>
                <button class="pagination-btn active">1</button>
                <button class="pagination-btn">2</button>
                <button class="pagination-btn">3</button>
                <button class="pagination-btn">4</button>
                <button class="pagination-btn">...</button>
                <button class="pagination-btn">42</button>
                <button class="pagination-btn"><svg fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"/></svg></button>
            </div>
        </main>
    </div>

    <!-- Quick View Modal -->
    <div class="modal-overlay" id="quickViewModal">
        <div class="quick-modal">
            <div class="quick-gallery">
                <div class="quick-gallery-main">
                    <img src="https://images.unsplash.com/photo-1555041469-a586c61ea9bc?w=600" alt="Table basse chêne">
                </div>
                <div class="quick-gallery-thumbs">
                    <div class="gallery-thumb active">
                        <img src="https://images.unsplash.com/photo-1555041469-a586c61ea9bc?w=100" alt="">
                    </div>
                    <div class="gallery-thumb">
                        <img src="https://images.unsplash.com/photo-1493663284031-b7e3aefcae8e?w=100" alt="">
                    </div>
                    <div class="gallery-thumb">
                        <img src="https://images.unsplash.com/photo-1506439773649-6e0eb8cfb237?w=100" alt="">
                    </div>
                </div>
            </div>
            <div class="quick-info">
                <button class="quick-close" onclick="closeQuickView()">
                    <svg fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/></svg>
                </button>
                <span class="quick-vendor">Atelier du Bois</span>
                <h2 class="quick-title">Table basse en chêne massif - Design scandinave</h2>
                <div class="quick-rating">
                    <div class="product-stars">
                        <svg viewBox="0 0 24 24"><path d="M12 2l3.09 6.26L22 9.27l-5 4.87 1.18 6.88L12 17.77l-6.18 3.25L7 14.14 2 9.27l6.91-1.01L12 2z"/></svg>
                        <svg viewBox="0 0 24 24"><path d="M12 2l3.09 6.26L22 9.27l-5 4.87 1.18 6.88L12 17.77l-6.18 3.25L7 14.14 2 9.27l6.91-1.01L12 2z"/></svg>
                        <svg viewBox="0 0 24 24"><path d="M12 2l3.09 6.26L22 9.27l-5 4.87 1.18 6.88L12 17.77l-6.18 3.25L7 14.14 2 9.27l6.91-1.01L12 2z"/></svg>
                        <svg viewBox="0 0 24 24"><path d="M12 2l3.09 6.26L22 9.27l-5 4.87 1.18 6.88L12 17.77l-6.18 3.25L7 14.14 2 9.27l6.91-1.01L12 2z"/></svg>
                        <svg viewBox="0 0 24 24"><path d="M12 2l3.09 6.26L22 9.27l-5 4.87 1.18 6.88L12 17.77l-6.18 3.25L7 14.14 2 9.27l6.91-1.01L12 2z"/></svg>
                    </div>
                    <span class="product-reviews">(156 avis)</span>
                </div>
                <div class="quick-price">
                    <span class="quick-price-current">459 €</span>
                </div>
                <p class="quick-description">
                    Table basse artisanale en chêne massif européen, avec finition huilée naturelle. Design scandinave épuré avec lignes douces et pieds fuselés. Fabrication française, certifiée éco-responsable.
                </p>

                <div class="quick-options">
                    <div class="option-label">Dimensions</div>
                    <div class="option-values">
                        <div class="option-value" onclick="selectOption(this)">100x60 cm</div>
                        <div class="option-value selected" onclick="selectOption(this)">120x70 cm</div>
                        <div class="option-value" onclick="selectOption(this)">140x80 cm</div>
                    </div>
                </div>

                <div class="quick-options">
                    <div class="option-label">Finition</div>
                    <div class="option-values">
                        <div class="option-value selected" onclick="selectOption(this)">Chêne naturel</div>
                        <div class="option-value" onclick="selectOption(this)">Chêne fumé</div>
                        <div class="option-value" onclick="selectOption(this)">Chêne blanchi</div>
                    </div>
                </div>

                <div class="quick-quantity">
                    <span>Quantité:</span>
                    <div class="quantity-control">
                        <button class="quantity-btn" onclick="updateQuantity(-1)">−</button>
                        <input type="text" class="quantity-value" value="1" id="quickQuantity" readonly>
                        <button class="quantity-btn" onclick="updateQuantity(1)">+</button>
                    </div>
                </div>

                <div class="quick-buttons">
                    <button class="btn-add-cart" onclick="addToCartModal()">
                        <svg fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 3h2l.4 2M7 13h10l4-8H5.4M7 13L5.4 5M7 13l-2.293 2.293c-.63.63-.184 1.707.707 1.707H17m0 0a2 2 0 100 4 2 2 0 000-4zm-8 2a2 2 0 11-4 0 2 2 0 014 0z"/></svg>
                        Ajouter au panier
                    </button>
                    <button class="btn-buy-now">Acheter</button>
                </div>
            </div>
        </div>
    </div>

    <script>
        // Animations removed for better UX
        document.addEventListener('DOMContentLoaded', () => {
            // No animations on page load for catalog view
        });

        // Filter toggle
        function toggleFilter(el) {
            el.classList.toggle('active');
        }

        // Rating selection
        function selectRating(el, stars) {
            document.querySelectorAll('.rating-option').forEach(opt => opt.style.background = '');
            el.style.background = 'var(--gray-100)';
        }

        // View toggle
        function setView(type) {
            const grid = document.getElementById('productsGrid');
            const buttons = document.querySelectorAll('.view-btn');

            buttons.forEach(btn => btn.classList.remove('active'));
            event.target.closest('.view-btn').classList.add('active');

            if (type === 'list') {
                grid.classList.add('list-view');
            } else {
                grid.classList.remove('list-view');
            }
        }

        // Sort products
        function sortProducts(value) {
            showNotification(`Tri par: ${value}`);
        }

        // Wishlist toggle
        function toggleWishlist(e, btn) {
            e.stopPropagation();
            btn.classList.toggle('active');

            if (btn.classList.contains('active')) {
                showNotification('Ajouté aux favoris');
            } else {
                showNotification('Retiré des favoris');
            }
        }

        // Add to cart
        function addToCart(e) {
            if (e) e.stopPropagation();

            const count = document.querySelector('.cart-count');
            count.textContent = parseInt(count.textContent) + 1;

            gsap.from(count, {
                scale: 1.5,
                duration: 0.3,
                ease: 'back.out(2)'
            });

            showNotification('Produit ajouté au panier');
        }

        // Quick View Modal
        function openQuickView(e) {
            if (e) e.stopPropagation();
            document.getElementById('quickViewModal').classList.add('active');
        }

        function closeQuickView() {
            document.getElementById('quickViewModal').classList.remove('active');
        }

        // Quantity control
        function updateQuantity(delta) {
            const input = document.getElementById('quickQuantity');
            let value = parseInt(input.value) + delta;
            if (value < 1) value = 1;
            if (value > 10) value = 10;
            input.value = value;
        }

        // Select option
        function selectOption(el) {
            el.parentElement.querySelectorAll('.option-value').forEach(opt => opt.classList.remove('selected'));
            el.classList.add('selected');
        }

        // Add to cart from modal
        function addToCartModal() {
            addToCart();
            closeQuickView();
        }

        // Close modal on backdrop click
        document.getElementById('quickViewModal').addEventListener('click', (e) => {
            if (e.target.id === 'quickViewModal') {
                closeQuickView();
            }
        });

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

        // Keyboard navigation
        document.addEventListener('keydown', (e) => {
            if (e.key === 'Escape') {
                closeQuickView();
            }
        });

        // Pagination
        document.querySelectorAll('.pagination-btn').forEach(btn => {
            btn.addEventListener('click', function() {
                if (!this.querySelector('svg')) {
                    document.querySelectorAll('.pagination-btn').forEach(b => b.classList.remove('active'));
                    this.classList.add('active');
                }
            });
        });
    </script>
</body>
</html>
