<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Table basse en chêne - ArtisanHub</title>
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
            --cream: #fefbf3;
            --cream-dark: #faf5e9;
            --brown: #78350f;
            --dark: #1c1917;
            --white: #ffffff;
            --gray: #6b7280;
            --gray-light: #9ca3af;
            --gray-100: #f5f5f5;
            --gray-200: #e5e5e5;
            --gray-400: #a3a3a3;
            --gray-600: #525252;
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
        }

        .breadcrumb a:hover {
            color: var(--primary);
        }

        .breadcrumb span {
            color: var(--black);
            font-weight: 500;
        }

        /* Main Container */
        .main-container {
            max-width: 1400px;
            margin: 0 auto;
            padding: 0 24px 80px;
        }

        /* Product Section */
        .product-section {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 60px;
            margin-bottom: 60px;
        }

        /* Gallery */
        .gallery {
            position: sticky;
            top: 100px;
            height: fit-content;
        }

        .gallery-main {
            aspect-ratio: 1;
            background: var(--white);
            border-radius: 24px;
            overflow: hidden;
            margin-bottom: 16px;
            position: relative;
        }

        .gallery-main img {
            width: 100%;
            height: 100%;
            object-fit: cover;
            transition: transform 0.4s ease;
        }

        .gallery-main:hover img {
            transform: scale(1.05);
        }

        .gallery-badge {
            position: absolute;
            top: 20px;
            left: 20px;
            padding: 8px 16px;
            background: var(--primary);
            color: white;
            font-size: 12px;
            font-weight: 600;
            border-radius: 8px;
            text-transform: uppercase;
        }

        .gallery-zoom {
            position: absolute;
            bottom: 20px;
            right: 20px;
            width: 48px;
            height: 48px;
            background: white;
            border: none;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            cursor: pointer;
            box-shadow: 0 4px 15px rgba(0,0,0,0.1);
            transition: transform 0.2s ease;
        }

        .gallery-zoom:hover {
            transform: scale(1.1);
        }

        .gallery-zoom svg {
            width: 22px;
            height: 22px;
            stroke: var(--gray-600);
        }

        .gallery-thumbs {
            display: flex;
            gap: 12px;
        }

        .gallery-thumb {
            width: 80px;
            height: 80px;
            border-radius: 12px;
            overflow: hidden;
            cursor: pointer;
            border: 2px solid transparent;
            transition: all 0.2s ease;
            background: var(--white);
        }

        .gallery-thumb:hover, .gallery-thumb.active {
            border-color: var(--primary);
        }

        .gallery-thumb img {
            width: 100%;
            height: 100%;
            object-fit: cover;
        }

        /* Product Info */
        .product-info {
            padding-top: 20px;
        }

        .product-vendor {
            display: inline-flex;
            align-items: center;
            gap: 8px;
            padding: 8px 16px;
            background: var(--gray-100);
            border-radius: 50px;
            font-size: 13px;
            color: var(--gray-600);
            margin-bottom: 16px;
            text-decoration: none;
            transition: all 0.2s ease;
        }

        .product-vendor:hover {
            background: var(--primary);
            color: white;
        }

        .vendor-avatar {
            width: 24px;
            height: 24px;
            background: linear-gradient(135deg, var(--primary), #8b5cf6);
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 10px;
            font-weight: 700;
            color: white;
        }

        .product-title {
            font-size: 36px;
            font-weight: 700;
            line-height: 1.2;
            margin-bottom: 16px;
        }

        .product-rating {
            display: flex;
            align-items: center;
            gap: 12px;
            margin-bottom: 24px;
        }

        .stars {
            display: flex;
            gap: 4px;
        }

        .stars svg {
            width: 20px;
            height: 20px;
            fill: var(--warning);
        }

        .rating-text {
            font-size: 14px;
            color: var(--gray-600);
        }

        .rating-text strong {
            color: var(--black);
        }

        .product-price {
            display: flex;
            align-items: baseline;
            gap: 16px;
            margin-bottom: 24px;
            padding-bottom: 24px;
            border-bottom: 1px solid var(--gray-200);
        }

        .price-current {
            font-size: 42px;
            font-weight: 700;
            color: var(--black);
        }

        .price-original {
            font-size: 20px;
            color: var(--gray-400);
            text-decoration: line-through;
        }

        .price-discount {
            padding: 6px 12px;
            background: rgba(239,68,68,0.1);
            color: #ef4444;
            font-size: 14px;
            font-weight: 600;
            border-radius: 6px;
        }

        .product-description {
            font-size: 15px;
            color: var(--gray-600);
            line-height: 1.7;
            margin-bottom: 32px;
        }

        /* Options */
        .option-group {
            margin-bottom: 24px;
        }

        .option-label {
            font-size: 14px;
            font-weight: 600;
            margin-bottom: 12px;
            display: flex;
            align-items: center;
            gap: 8px;
        }

        .option-selected {
            font-weight: 400;
            color: var(--gray-600);
        }

        .option-values {
            display: flex;
            gap: 10px;
            flex-wrap: wrap;
        }

        .option-btn {
            padding: 14px 24px;
            background: var(--white);
            border: 2px solid var(--gray-200);
            border-radius: 12px;
            font-size: 14px;
            font-weight: 500;
            cursor: pointer;
            transition: all 0.2s ease;
        }

        .option-btn:hover {
            border-color: var(--primary);
        }

        .option-btn.selected {
            background: var(--primary);
            border-color: var(--primary);
            color: white;
        }

        .color-options {
            display: flex;
            gap: 12px;
        }

        .color-btn {
            width: 48px;
            height: 48px;
            border-radius: 50%;
            border: 3px solid transparent;
            cursor: pointer;
            position: relative;
            transition: all 0.2s ease;
        }

        .color-btn:hover {
            transform: scale(1.1);
        }

        .color-btn.selected {
            border-color: var(--primary);
        }

        .color-btn.selected::after {
            content: '✓';
            position: absolute;
            inset: 0;
            display: flex;
            align-items: center;
            justify-content: center;
            color: white;
            font-size: 16px;
            font-weight: 700;
            text-shadow: 0 1px 2px rgba(0,0,0,0.3);
        }

        /* Quantity */
        .quantity-section {
            display: flex;
            align-items: center;
            gap: 20px;
            margin-bottom: 32px;
        }

        .quantity-control {
            display: flex;
            align-items: center;
            background: var(--gray-100);
            border-radius: 12px;
            overflow: hidden;
        }

        .quantity-btn {
            width: 48px;
            height: 48px;
            background: transparent;
            border: none;
            font-size: 20px;
            cursor: pointer;
            transition: background 0.2s ease;
        }

        .quantity-btn:hover {
            background: var(--gray-200);
        }

        .quantity-value {
            width: 60px;
            text-align: center;
            font-size: 16px;
            font-weight: 600;
            border: none;
            background: transparent;
        }

        .stock-status {
            display: flex;
            align-items: center;
            gap: 8px;
            font-size: 14px;
            color: var(--success);
        }

        .stock-status svg {
            width: 18px;
            height: 18px;
        }

        /* Actions */
        .product-actions {
            display: flex;
            gap: 12px;
            margin-bottom: 32px;
        }

        .btn {
            padding: 18px 36px;
            border-radius: 14px;
            font-size: 15px;
            font-weight: 600;
            cursor: pointer;
            transition: all 0.2s ease;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: 10px;
            border: none;
            text-decoration: none;
        }

        .btn-primary {
            flex: 1;
            background: var(--primary);
            color: white;
        }

        .btn-primary:hover {
            background: var(--primary-dark);
            transform: translateY(-2px);
            box-shadow: 0 10px 30px rgba(99,102,241,0.3);
        }

        .btn-secondary {
            background: var(--black);
            color: white;
        }

        .btn-secondary:hover {
            background: #262626;
        }

        .btn-icon {
            width: 56px;
            height: 56px;
            padding: 0;
            background: var(--gray-100);
            border-radius: 14px;
        }

        .btn-icon:hover {
            background: var(--gray-200);
        }

        .btn-icon svg {
            width: 24px;
            height: 24px;
            stroke: var(--gray-600);
        }

        .btn-icon.active svg {
            fill: #ef4444;
            stroke: #ef4444;
        }

        .btn svg {
            width: 20px;
            height: 20px;
        }

        /* Guarantees */
        .guarantees {
            display: grid;
            grid-template-columns: repeat(3, 1fr);
            gap: 16px;
            padding: 24px;
            background: var(--gray-100);
            border-radius: 16px;
        }

        .guarantee-item {
            display: flex;
            align-items: center;
            gap: 12px;
        }

        .guarantee-icon {
            width: 44px;
            height: 44px;
            background: var(--white);
            border-radius: 12px;
            display: flex;
            align-items: center;
            justify-content: center;
        }

        .guarantee-icon svg {
            width: 22px;
            height: 22px;
            stroke: var(--primary);
        }

        .guarantee-text {
            font-size: 13px;
        }

        .guarantee-text strong {
            display: block;
            font-weight: 600;
        }

        .guarantee-text span {
            color: var(--gray-600);
        }

        /* Tabs Section */
        .tabs-section {
            background: var(--white);
            border-radius: 24px;
            overflow: hidden;
            margin-bottom: 60px;
        }

        .tabs-header {
            display: flex;
            border-bottom: 1px solid var(--gray-200);
        }

        .tab-btn {
            padding: 20px 32px;
            background: transparent;
            border: none;
            font-size: 15px;
            font-weight: 500;
            color: var(--gray-600);
            cursor: pointer;
            position: relative;
            transition: color 0.2s ease;
        }

        .tab-btn:hover {
            color: var(--black);
        }

        .tab-btn.active {
            color: var(--primary);
        }

        .tab-btn.active::after {
            content: '';
            position: absolute;
            bottom: 0;
            left: 0;
            right: 0;
            height: 3px;
            background: var(--primary);
            border-radius: 3px 3px 0 0;
        }

        .tab-content {
            padding: 32px;
            display: none;
        }

        .tab-content.active {
            display: block;
        }

        /* Specs Table */
        .specs-table {
            width: 100%;
        }

        .specs-table tr {
            border-bottom: 1px solid var(--gray-200);
        }

        .specs-table tr:last-child {
            border-bottom: none;
        }

        .specs-table th, .specs-table td {
            padding: 16px 0;
            text-align: left;
            font-size: 14px;
        }

        .specs-table th {
            font-weight: 500;
            color: var(--gray-600);
            width: 200px;
        }

        .specs-table td {
            font-weight: 500;
        }

        /* Reviews Section */
        .reviews-header {
            display: flex;
            justify-content: space-between;
            align-items: flex-start;
            margin-bottom: 32px;
        }

        .reviews-summary {
            display: flex;
            align-items: center;
            gap: 32px;
        }

        .review-score-big {
            text-align: center;
        }

        .score-value {
            font-size: 64px;
            font-weight: 700;
            line-height: 1;
        }

        .score-stars {
            display: flex;
            justify-content: center;
            gap: 4px;
            margin: 8px 0;
        }

        .score-stars svg {
            width: 20px;
            height: 20px;
            fill: var(--warning);
        }

        .score-count {
            font-size: 14px;
            color: var(--gray-600);
        }

        .review-bars {
            flex: 1;
            max-width: 300px;
        }

        .review-bar {
            display: flex;
            align-items: center;
            gap: 12px;
            margin-bottom: 8px;
        }

        .bar-label {
            font-size: 14px;
            color: var(--gray-600);
            width: 20px;
        }

        .bar-track {
            flex: 1;
            height: 8px;
            background: var(--gray-200);
            border-radius: 4px;
            overflow: hidden;
        }

        .bar-fill {
            height: 100%;
            background: var(--warning);
            border-radius: 4px;
        }

        .bar-count {
            font-size: 14px;
            color: var(--gray-400);
            width: 50px;
        }

        .btn-write-review {
            padding: 14px 28px;
            background: var(--gray-100);
            border: none;
            border-radius: 12px;
            font-size: 14px;
            font-weight: 600;
            cursor: pointer;
            display: flex;
            align-items: center;
            gap: 8px;
            transition: all 0.2s ease;
        }

        .btn-write-review:hover {
            background: var(--gray-200);
        }

        .btn-write-review svg {
            width: 18px;
            height: 18px;
        }

        .reviews-list {
            display: flex;
            flex-direction: column;
            gap: 24px;
        }

        .review-card {
            padding: 24px;
            background: var(--gray-100);
            border-radius: 16px;
        }

        .review-header {
            display: flex;
            justify-content: space-between;
            align-items: flex-start;
            margin-bottom: 16px;
        }

        .reviewer {
            display: flex;
            align-items: center;
            gap: 12px;
        }

        .reviewer-avatar {
            width: 48px;
            height: 48px;
            background: linear-gradient(135deg, var(--primary), #8b5cf6);
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            color: white;
            font-size: 16px;
            font-weight: 700;
        }

        .reviewer-info h4 {
            font-size: 15px;
            font-weight: 600;
            margin-bottom: 4px;
        }

        .reviewer-info span {
            font-size: 13px;
            color: var(--gray-600);
        }

        .review-rating {
            display: flex;
            gap: 2px;
        }

        .review-rating svg {
            width: 16px;
            height: 16px;
            fill: var(--warning);
        }

        .review-text {
            font-size: 14px;
            line-height: 1.7;
            color: var(--gray-600);
            margin-bottom: 16px;
        }

        .review-helpful {
            display: flex;
            align-items: center;
            gap: 16px;
        }

        .helpful-btn {
            display: flex;
            align-items: center;
            gap: 6px;
            padding: 8px 16px;
            background: var(--white);
            border: 1px solid var(--gray-200);
            border-radius: 8px;
            font-size: 13px;
            cursor: pointer;
            transition: all 0.2s ease;
        }

        .helpful-btn:hover {
            border-color: var(--primary);
            color: var(--primary);
        }

        .helpful-btn svg {
            width: 16px;
            height: 16px;
        }

        /* Related Products */
        .related-section {
            margin-bottom: 60px;
        }

        .section-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 24px;
        }

        .section-title {
            font-size: 24px;
            font-weight: 700;
        }

        .section-link {
            color: var(--primary);
            font-size: 14px;
            font-weight: 500;
            text-decoration: none;
        }

        .section-link:hover {
            text-decoration: underline;
        }

        .products-grid {
            display: grid;
            grid-template-columns: repeat(4, 1fr);
            gap: 24px;
        }

        .product-card {
            background: var(--white);
            border-radius: 16px;
            overflow: hidden;
            transition: all 0.3s ease;
            text-decoration: none;
            color: inherit;
        }

        .product-card:hover {
            transform: translateY(-4px);
            box-shadow: 0 15px 30px rgba(0,0,0,0.1);
        }

        .product-card-image {
            aspect-ratio: 1;
            background: var(--gray-100);
            overflow: hidden;
        }

        .product-card-image img {
            width: 100%;
            height: 100%;
            object-fit: cover;
            transition: transform 0.4s ease;
        }

        .product-card:hover .product-card-image img {
            transform: scale(1.08);
        }

        .product-card-info {
            padding: 16px;
        }

        .product-card-title {
            font-size: 14px;
            font-weight: 500;
            margin-bottom: 8px;
            line-height: 1.4;
        }

        .product-card-price {
            font-size: 18px;
            font-weight: 700;
        }

        /* Image Zoom Modal */
        .zoom-modal {
            position: fixed;
            inset: 0;
            background: rgba(0,0,0,0.9);
            display: flex;
            align-items: center;
            justify-content: center;
            z-index: 1000;
            opacity: 0;
            visibility: hidden;
            transition: all 0.3s ease;
        }

        .zoom-modal.active {
            opacity: 1;
            visibility: visible;
        }

        .zoom-modal img {
            max-width: 90%;
            max-height: 90%;
            object-fit: contain;
            border-radius: 16px;
        }

        .zoom-close {
            position: absolute;
            top: 24px;
            right: 24px;
            width: 48px;
            height: 48px;
            background: white;
            border: none;
            border-radius: 50%;
            cursor: pointer;
            display: flex;
            align-items: center;
            justify-content: center;
        }

        .zoom-close svg {
            width: 24px;
            height: 24px;
        }

        /* Toast */
        .toast {
            position: fixed;
            bottom: 24px;
            right: 24px;
            background: var(--black);
            color: white;
            padding: 16px 24px;
            border-radius: 12px;
            display: flex;
            align-items: center;
            gap: 12px;
            z-index: 2000;
            transform: translateX(120%);
            transition: transform 0.3s ease;
        }

        .toast.show {
            transform: translateX(0);
        }

        .toast svg {
            width: 20px;
            height: 20px;
            stroke: var(--success);
        }

        /* Responsive */
        @media (max-width: 1024px) {
            .product-section {
                grid-template-columns: 1fr;
                gap: 40px;
            }

            .gallery {
                position: static;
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

            .product-title {
                font-size: 28px;
            }

            .price-current {
                font-size: 32px;
            }

            .guarantees {
                grid-template-columns: 1fr;
            }

            .products-grid {
                grid-template-columns: 1fr;
            }

            .reviews-summary {
                flex-direction: column;
                align-items: flex-start;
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
                <input type="text" placeholder="Rechercher des créations artisanales...">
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
                    <span class="cart-count" id="cartCount">3</span>
                    Panier
                </a>
            </div>
        </div>
    </header>

    <!-- Breadcrumb -->
    <nav class="breadcrumb">
        <a href="{{ route('demo.marketplace-multivendeur') }}">Accueil</a>
        <svg width="16" height="16" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"/></svg>
        <a href="{{ route('demo.marketplace-multivendeur.categorie') }}">Meubles</a>
        <svg width="16" height="16" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"/></svg>
        <a href="{{ route('demo.marketplace-multivendeur.categorie') }}">Tables</a>
        <svg width="16" height="16" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"/></svg>
        <span>Table basse en chêne massif</span>
    </nav>

    <!-- Main Container -->
    <div class="main-container">
        <!-- Product Section -->
        <div class="product-section">
            <!-- Gallery -->
            <div class="gallery">
                <div class="gallery-main" onclick="openZoom()">
                    <img src="https://images.unsplash.com/photo-1555041469-a586c61ea9bc?w=800" alt="Table basse en chêne" id="mainImage">
                    <span class="gallery-badge">Artisanal</span>
                    <button class="gallery-zoom" onclick="openZoom(event)">
                        <svg fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0zM10 7v3m0 0v3m0-3h3m-3 0H7"/></svg>
                    </button>
                </div>
                <div class="gallery-thumbs">
                    <div class="gallery-thumb active" onclick="changeImage(this, 'https://images.unsplash.com/photo-1555041469-a586c61ea9bc?w=800')">
                        <img src="https://images.unsplash.com/photo-1555041469-a586c61ea9bc?w=100" alt="">
                    </div>
                    <div class="gallery-thumb" onclick="changeImage(this, 'https://images.unsplash.com/photo-1506439773649-6e0eb8cfb237?w=800')">
                        <img src="https://images.unsplash.com/photo-1506439773649-6e0eb8cfb237?w=100" alt="">
                    </div>
                    <div class="gallery-thumb" onclick="changeImage(this, 'https://images.unsplash.com/photo-1493663284031-b7e3aefcae8e?w=800')">
                        <img src="https://images.unsplash.com/photo-1493663284031-b7e3aefcae8e?w=100" alt="">
                    </div>
                    <div class="gallery-thumb" onclick="changeImage(this, 'https://images.unsplash.com/photo-1532372320572-cda25653a26d?w=800')">
                        <img src="https://images.unsplash.com/photo-1532372320572-cda25653a26d?w=100" alt="">
                    </div>
                </div>
            </div>

            <!-- Product Info -->
            <div class="product-info">
                <a href="{{ route('demo.marketplace-multivendeur.vendeur') }}" class="product-vendor">
                    <span class="vendor-avatar">AB</span>
                    Atelier du Bois • Top Créateur
                </a>

                <h1 class="product-title">Table basse en chêne massif - Design scandinave</h1>

                <div class="product-rating">
                    <div class="stars">
                        <svg viewBox="0 0 24 24"><path d="M12 2l3.09 6.26L22 9.27l-5 4.87 1.18 6.88L12 17.77l-6.18 3.25L7 14.14 2 9.27l6.91-1.01L12 2z"/></svg>
                        <svg viewBox="0 0 24 24"><path d="M12 2l3.09 6.26L22 9.27l-5 4.87 1.18 6.88L12 17.77l-6.18 3.25L7 14.14 2 9.27l6.91-1.01L12 2z"/></svg>
                        <svg viewBox="0 0 24 24"><path d="M12 2l3.09 6.26L22 9.27l-5 4.87 1.18 6.88L12 17.77l-6.18 3.25L7 14.14 2 9.27l6.91-1.01L12 2z"/></svg>
                        <svg viewBox="0 0 24 24"><path d="M12 2l3.09 6.26L22 9.27l-5 4.87 1.18 6.88L12 17.77l-6.18 3.25L7 14.14 2 9.27l6.91-1.01L12 2z"/></svg>
                        <svg viewBox="0 0 24 24"><path d="M12 2l3.09 6.26L22 9.27l-5 4.87 1.18 6.88L12 17.77l-6.18 3.25L7 14.14 2 9.27l6.91-1.01L12 2z"/></svg>
                    </div>
                    <span class="rating-text"><strong>4.9</strong> (2,456 avis)</span>
                </div>

                <div class="product-price">
                    <span class="price-current">459 €</span>
                </div>

                <p class="product-description">
                    Table basse artisanale en chêne massif, fabriquée à la main dans notre atelier lyonnais. Design scandinave épuré avec des lignes douces et un plateau aux bords arrondis. Chaque pièce est unique, le veinage du bois peut légèrement varier. Finition huile naturelle pour une protection durable et un toucher authentique.
                </p>

                <!-- Dimension Options -->
                <div class="option-group">
                    <div class="option-label">
                        Dimensions <span class="option-selected">120 x 60 cm</span>
                    </div>
                    <div class="option-values">
                        <button class="option-btn selected" onclick="selectOption(this, 'storage')">120 x 60 cm</button>
                        <button class="option-btn" onclick="selectOption(this, 'storage')">100 x 50 cm</button>
                        <button class="option-btn" onclick="selectOption(this, 'storage')">80 x 40 cm</button>
                    </div>
                </div>

                <!-- Wood Finish Options -->
                <div class="option-group">
                    <div class="option-label">
                        Finition <span class="option-selected">Chêne naturel</span>
                    </div>
                    <div class="color-options">
                        <button class="color-btn selected" style="background: #d4a574;" onclick="selectColor(this, 'Chêne naturel')"></button>
                        <button class="color-btn" style="background: #8b6914;" onclick="selectColor(this, 'Chêne foncé')"></button>
                        <button class="color-btn" style="background: #5c4033;" onclick="selectColor(this, 'Noyer')"></button>
                        <button class="color-btn" style="background: #f5e6d3;" onclick="selectColor(this, 'Chêne blanchi')"></button>
                    </div>
                </div>

                <!-- Quantity -->
                <div class="quantity-section">
                    <div class="quantity-control">
                        <button class="quantity-btn" onclick="updateQuantity(-1)">−</button>
                        <input type="text" class="quantity-value" value="1" id="quantity" readonly>
                        <button class="quantity-btn" onclick="updateQuantity(1)">+</button>
                    </div>
                    <div class="stock-status">
                        <svg fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/></svg>
                        Disponible - Fabrication 2-3 semaines
                    </div>
                </div>

                <!-- Actions -->
                <div class="product-actions">
                    <button class="btn btn-primary" onclick="addToCart()">
                        <svg fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 3h2l.4 2M7 13h10l4-8H5.4M7 13L5.4 5M7 13l-2.293 2.293c-.63.63-.184 1.707.707 1.707H17m0 0a2 2 0 100 4 2 2 0 000-4zm-8 2a2 2 0 11-4 0 2 2 0 014 0z"/></svg>
                        Ajouter au panier
                    </button>
                    <button class="btn btn-secondary" onclick="buyNow()">
                        Acheter maintenant
                    </button>
                    <button class="btn btn-icon" id="wishlistBtn" onclick="toggleWishlist()">
                        <svg fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4.318 6.318a4.5 4.5 0 000 6.364L12 20.364l7.682-7.682a4.5 4.5 0 00-6.364-6.364L12 7.636l-1.318-1.318a4.5 4.5 0 00-6.364 0z"/></svg>
                    </button>
                </div>

                <!-- Guarantees -->
                <div class="guarantees">
                    <div class="guarantee-item">
                        <div class="guarantee-icon">
                            <svg fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 8h14M5 8a2 2 0 110-4h14a2 2 0 110 4M5 8v10a2 2 0 002 2h10a2 2 0 002-2V8m-9 4h4"/></svg>
                        </div>
                        <div class="guarantee-text">
                            <strong>Livraison gratuite</strong>
                            <span>France métropolitaine</span>
                        </div>
                    </div>
                    <div class="guarantee-item">
                        <div class="guarantee-icon">
                            <svg fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z"/></svg>
                        </div>
                        <div class="guarantee-text">
                            <strong>Garantie 2 ans</strong>
                            <span>Constructeur</span>
                        </div>
                    </div>
                    <div class="guarantee-item">
                        <div class="guarantee-icon">
                            <svg fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 4v5h.582m15.356 2A8.001 8.001 0 004.582 9m0 0H9m11 11v-5h-.581m0 0a8.003 8.003 0 01-15.357-2m15.357 2H15"/></svg>
                        </div>
                        <div class="guarantee-text">
                            <strong>Retour 30 jours</strong>
                            <span>Satisfait ou remboursé</span>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Tabs Section -->
        <div class="tabs-section">
            <div class="tabs-header">
                <button class="tab-btn active" onclick="switchTab(this, 'specs')">Caractéristiques</button>
                <button class="tab-btn" onclick="switchTab(this, 'description')">Description</button>
                <button class="tab-btn" onclick="switchTab(this, 'reviews')">Avis (2,456)</button>
                <button class="tab-btn" onclick="switchTab(this, 'qa')">Questions</button>
            </div>

            <div class="tab-content active" id="specs">
                <table class="specs-table">
                    <tr>
                        <th>Écran</th>
                        <td>Super Retina XDR 6,7" OLED, ProMotion 120Hz</td>
                    </tr>
                    <tr>
                        <th>Processeur</th>
                        <td>Apple A17 Pro (3nm)</td>
                    </tr>
                    <tr>
                        <th>Mémoire</th>
                        <td>8 GB RAM, 256 GB stockage</td>
                    </tr>
                    <tr>
                        <th>Appareil photo</th>
                        <td>48MP principal + 12MP ultra grand-angle + 12MP téléobjectif 5x</td>
                    </tr>
                    <tr>
                        <th>Batterie</th>
                        <td>4422 mAh, charge rapide 27W, MagSafe 15W</td>
                    </tr>
                    <tr>
                        <th>Système</th>
                        <td>iOS 17</td>
                    </tr>
                    <tr>
                        <th>Connectivité</th>
                        <td>5G, Wi-Fi 6E, Bluetooth 5.3, USB-C 3.0</td>
                    </tr>
                    <tr>
                        <th>Dimensions</th>
                        <td>159,9 x 76,7 x 8,25 mm, 221g</td>
                    </tr>
                    <tr>
                        <th>Résistance</th>
                        <td>IP68 (6m pendant 30min)</td>
                    </tr>
                </table>
            </div>

            <div class="tab-content" id="description">
                <h3 style="margin-bottom: 16px;">Le smartphone le plus avancé</h3>
                <p style="line-height: 1.8; color: var(--gray-600); margin-bottom: 20px;">
                    L'iPhone 15 Pro Max représente une avancée majeure dans le monde des smartphones. Avec son design en titane de qualité aérospatiale, il est à la fois plus léger et plus résistant que jamais. La puce A17 Pro, gravée en 3nm, offre des performances graphiques révolutionnaires pour le gaming et les applications créatives.
                </p>
                <p style="line-height: 1.8; color: var(--gray-600); margin-bottom: 20px;">
                    Le système de caméra Pro a été entièrement repensé. Le capteur principal de 48MP capture des détails incroyables, tandis que le nouveau téléobjectif avec zoom optique 5x vous permet de capturer des moments éloignés avec une clarté exceptionnelle.
                </p>
                <p style="line-height: 1.8; color: var(--gray-600);">
                    Avec le bouton Action personnalisable et la connexion USB-C, l'iPhone 15 Pro Max vous offre une flexibilité sans précédent pour adapter votre appareil à votre style de vie.
                </p>
            </div>

            <div class="tab-content" id="reviews">
                <div class="reviews-header">
                    <div class="reviews-summary">
                        <div class="review-score-big">
                            <div class="score-value">4.9</div>
                            <div class="score-stars">
                                <svg viewBox="0 0 24 24"><path d="M12 2l3.09 6.26L22 9.27l-5 4.87 1.18 6.88L12 17.77l-6.18 3.25L7 14.14 2 9.27l6.91-1.01L12 2z"/></svg>
                                <svg viewBox="0 0 24 24"><path d="M12 2l3.09 6.26L22 9.27l-5 4.87 1.18 6.88L12 17.77l-6.18 3.25L7 14.14 2 9.27l6.91-1.01L12 2z"/></svg>
                                <svg viewBox="0 0 24 24"><path d="M12 2l3.09 6.26L22 9.27l-5 4.87 1.18 6.88L12 17.77l-6.18 3.25L7 14.14 2 9.27l6.91-1.01L12 2z"/></svg>
                                <svg viewBox="0 0 24 24"><path d="M12 2l3.09 6.26L22 9.27l-5 4.87 1.18 6.88L12 17.77l-6.18 3.25L7 14.14 2 9.27l6.91-1.01L12 2z"/></svg>
                                <svg viewBox="0 0 24 24"><path d="M12 2l3.09 6.26L22 9.27l-5 4.87 1.18 6.88L12 17.77l-6.18 3.25L7 14.14 2 9.27l6.91-1.01L12 2z"/></svg>
                            </div>
                            <div class="score-count">2,456 avis</div>
                        </div>
                        <div class="review-bars">
                            <div class="review-bar">
                                <span class="bar-label">5</span>
                                <div class="bar-track"><div class="bar-fill" style="width: 85%;"></div></div>
                                <span class="bar-count">2,088</span>
                            </div>
                            <div class="review-bar">
                                <span class="bar-label">4</span>
                                <div class="bar-track"><div class="bar-fill" style="width: 10%;"></div></div>
                                <span class="bar-count">246</span>
                            </div>
                            <div class="review-bar">
                                <span class="bar-label">3</span>
                                <div class="bar-track"><div class="bar-fill" style="width: 3%;"></div></div>
                                <span class="bar-count">74</span>
                            </div>
                            <div class="review-bar">
                                <span class="bar-label">2</span>
                                <div class="bar-track"><div class="bar-fill" style="width: 1%;"></div></div>
                                <span class="bar-count">25</span>
                            </div>
                            <div class="review-bar">
                                <span class="bar-label">1</span>
                                <div class="bar-track"><div class="bar-fill" style="width: 1%;"></div></div>
                                <span class="bar-count">23</span>
                            </div>
                        </div>
                    </div>
                    <button class="btn-write-review" onclick="writeReview()">
                        <svg fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"/></svg>
                        Écrire un avis
                    </button>
                </div>

                <div class="reviews-list">
                    <div class="review-card">
                        <div class="review-header">
                            <div class="reviewer">
                                <div class="reviewer-avatar">MD</div>
                                <div class="reviewer-info">
                                    <h4>Marie D.</h4>
                                    <span>Achat vérifié • Il y a 3 jours</span>
                                </div>
                            </div>
                            <div class="review-rating">
                                <svg viewBox="0 0 24 24"><path d="M12 2l3.09 6.26L22 9.27l-5 4.87 1.18 6.88L12 17.77l-6.18 3.25L7 14.14 2 9.27l6.91-1.01L12 2z"/></svg>
                                <svg viewBox="0 0 24 24"><path d="M12 2l3.09 6.26L22 9.27l-5 4.87 1.18 6.88L12 17.77l-6.18 3.25L7 14.14 2 9.27l6.91-1.01L12 2z"/></svg>
                                <svg viewBox="0 0 24 24"><path d="M12 2l3.09 6.26L22 9.27l-5 4.87 1.18 6.88L12 17.77l-6.18 3.25L7 14.14 2 9.27l6.91-1.01L12 2z"/></svg>
                                <svg viewBox="0 0 24 24"><path d="M12 2l3.09 6.26L22 9.27l-5 4.87 1.18 6.88L12 17.77l-6.18 3.25L7 14.14 2 9.27l6.91-1.01L12 2z"/></svg>
                                <svg viewBox="0 0 24 24"><path d="M12 2l3.09 6.26L22 9.27l-5 4.87 1.18 6.88L12 17.77l-6.18 3.25L7 14.14 2 9.27l6.91-1.01L12 2z"/></svg>
                            </div>
                        </div>
                        <p class="review-text">
                            Absolument incroyable ! La qualité de l'écran est époustouflante et l'appareil photo capture des photos magnifiques. Le design en titane est vraiment premium. Livraison ultra rapide par TechStore Pro, je recommande vivement !
                        </p>
                        <div class="review-helpful">
                            <button class="helpful-btn" onclick="markHelpful(this)">
                                <svg fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M14 10h4.764a2 2 0 011.789 2.894l-3.5 7A2 2 0 0115.263 21h-4.017c-.163 0-.326-.02-.485-.06L7 20m7-10V5a2 2 0 00-2-2h-.095c-.5 0-.905.405-.905.905 0 .714-.211 1.412-.608 2.006L7 11v9m7-10h-2M7 20H5a2 2 0 01-2-2v-6a2 2 0 012-2h2.5"/></svg>
                                Utile (42)
                            </button>
                        </div>
                    </div>

                    <div class="review-card">
                        <div class="review-header">
                            <div class="reviewer">
                                <div class="reviewer-avatar">TM</div>
                                <div class="reviewer-info">
                                    <h4>Thomas M.</h4>
                                    <span>Achat vérifié • Il y a 1 semaine</span>
                                </div>
                            </div>
                            <div class="review-rating">
                                <svg viewBox="0 0 24 24"><path d="M12 2l3.09 6.26L22 9.27l-5 4.87 1.18 6.88L12 17.77l-6.18 3.25L7 14.14 2 9.27l6.91-1.01L12 2z"/></svg>
                                <svg viewBox="0 0 24 24"><path d="M12 2l3.09 6.26L22 9.27l-5 4.87 1.18 6.88L12 17.77l-6.18 3.25L7 14.14 2 9.27l6.91-1.01L12 2z"/></svg>
                                <svg viewBox="0 0 24 24"><path d="M12 2l3.09 6.26L22 9.27l-5 4.87 1.18 6.88L12 17.77l-6.18 3.25L7 14.14 2 9.27l6.91-1.01L12 2z"/></svg>
                                <svg viewBox="0 0 24 24"><path d="M12 2l3.09 6.26L22 9.27l-5 4.87 1.18 6.88L12 17.77l-6.18 3.25L7 14.14 2 9.27l6.91-1.01L12 2z"/></svg>
                                <svg viewBox="0 0 24 24"><path d="M12 2l3.09 6.26L22 9.27l-5 4.87 1.18 6.88L12 17.77l-6.18 3.25L7 14.14 2 9.27l6.91-1.01L12 2z"/></svg>
                            </div>
                        </div>
                        <p class="review-text">
                            Mise à niveau depuis l'iPhone 13 Pro et la différence est notable. Le zoom 5x est game-changer pour la photo. L'autonomie s'est aussi améliorée. Très satisfait de mon achat !
                        </p>
                        <div class="review-helpful">
                            <button class="helpful-btn" onclick="markHelpful(this)">
                                <svg fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M14 10h4.764a2 2 0 011.789 2.894l-3.5 7A2 2 0 0115.263 21h-4.017c-.163 0-.326-.02-.485-.06L7 20m7-10V5a2 2 0 00-2-2h-.095c-.5 0-.905.405-.905.905 0 .714-.211 1.412-.608 2.006L7 11v9m7-10h-2M7 20H5a2 2 0 01-2-2v-6a2 2 0 012-2h2.5"/></svg>
                                Utile (28)
                            </button>
                        </div>
                    </div>
                </div>
            </div>

            <div class="tab-content" id="qa">
                <p style="text-align: center; color: var(--gray-600); padding: 40px;">
                    Aucune question pour le moment. Soyez le premier à poser une question !
                </p>
            </div>
        </div>

        <!-- Related Products -->
        <div class="related-section">
            <div class="section-header">
                <h2 class="section-title">Produits similaires</h2>
                <a href="{{ route('demo.marketplace-multivendeur.categorie') }}" class="section-link">Voir tout →</a>
            </div>
            <div class="products-grid">
                <a href="#" class="product-card">
                    <div class="product-card-image">
                        <img src="https://images.unsplash.com/photo-1593642632559-0c6d3fc62b89?w=400" alt="Samsung Galaxy S24">
                    </div>
                    <div class="product-card-info">
                        <h3 class="product-card-title">Samsung Galaxy S24 Ultra 256GB</h3>
                        <div class="product-card-price">1 319 €</div>
                    </div>
                </a>
                <a href="#" class="product-card">
                    <div class="product-card-image">
                        <img src="https://images.unsplash.com/photo-1546868871-7041f2a55e12?w=400" alt="Apple Watch">
                    </div>
                    <div class="product-card-info">
                        <h3 class="product-card-title">Apple Watch Series 9 GPS 45mm</h3>
                        <div class="product-card-price">399 €</div>
                    </div>
                </a>
                <a href="#" class="product-card">
                    <div class="product-card-image">
                        <img src="https://images.unsplash.com/photo-1600294037681-c80b4cb5b434?w=400" alt="AirPods Pro">
                    </div>
                    <div class="product-card-info">
                        <h3 class="product-card-title">AirPods Pro 2ème génération</h3>
                        <div class="product-card-price">279 €</div>
                    </div>
                </a>
                <a href="#" class="product-card">
                    <div class="product-card-image">
                        <img src="https://images.unsplash.com/photo-1585792180666-f7347c490ee2?w=400" alt="iPad Pro">
                    </div>
                    <div class="product-card-info">
                        <h3 class="product-card-title">iPad Pro 12.9" M2 WiFi 256GB</h3>
                        <div class="product-card-price">1 329 €</div>
                    </div>
                </a>
            </div>
        </div>
    </div>

    <!-- Zoom Modal -->
    <div class="zoom-modal" id="zoomModal" onclick="closeZoom()">
        <img src="https://images.unsplash.com/photo-1511707171634-5f897ff02aa9?w=1200" alt="Zoom" id="zoomImage">
        <button class="zoom-close" onclick="closeZoom()">
            <svg fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/></svg>
        </button>
    </div>

    <!-- Toast -->
    <div class="toast" id="toast">
        <svg fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/></svg>
        <span id="toastMessage">Produit ajouté au panier</span>
    </div>

    <script>
        // Animations
        document.addEventListener('DOMContentLoaded', () => {
            gsap.from('.gallery', {
                x: -50,
                opacity: 0,
                duration: 0.6,
                ease: 'power2.out'
            });

            gsap.from('.product-info > *', {
                y: 30,
                opacity: 0,
                duration: 0.5,
                stagger: 0.08,
                delay: 0.2
            });
        });

        // Gallery
        function changeImage(thumb, src) {
            document.querySelectorAll('.gallery-thumb').forEach(t => t.classList.remove('active'));
            thumb.classList.add('active');
            document.getElementById('mainImage').src = src;
            document.getElementById('zoomImage').src = src.replace('w=800', 'w=1200');
        }

        // Zoom Modal
        function openZoom(e) {
            if (e) e.stopPropagation();
            document.getElementById('zoomModal').classList.add('active');
        }

        function closeZoom() {
            document.getElementById('zoomModal').classList.remove('active');
        }

        // Options
        function selectOption(btn, type) {
            btn.parentElement.querySelectorAll('.option-btn').forEach(b => b.classList.remove('selected'));
            btn.classList.add('selected');

            const label = btn.parentElement.previousElementSibling;
            label.querySelector('.option-selected').textContent = btn.textContent;
        }

        function selectColor(btn, colorName) {
            document.querySelectorAll('.color-btn').forEach(b => b.classList.remove('selected'));
            btn.classList.add('selected');

            const label = btn.parentElement.previousElementSibling;
            label.querySelector('.option-selected').textContent = colorName;
        }

        // Quantity
        function updateQuantity(delta) {
            const input = document.getElementById('quantity');
            let value = parseInt(input.value) + delta;
            if (value < 1) value = 1;
            if (value > 10) value = 10;
            input.value = value;
        }

        // Cart
        function addToCart() {
            const count = document.getElementById('cartCount');
            const qty = parseInt(document.getElementById('quantity').value);
            count.textContent = parseInt(count.textContent) + qty;

            gsap.from(count, {
                scale: 1.5,
                duration: 0.3,
                ease: 'back.out(2)'
            });

            showToast('Produit ajouté au panier');
        }

        function buyNow() {
            addToCart();
            showToast('Redirection vers le paiement...');
        }

        // Wishlist
        function toggleWishlist() {
            const btn = document.getElementById('wishlistBtn');
            btn.classList.toggle('active');
            showToast(btn.classList.contains('active') ? 'Ajouté aux favoris' : 'Retiré des favoris');
        }

        // Tabs
        function switchTab(btn, tabId) {
            document.querySelectorAll('.tab-btn').forEach(t => t.classList.remove('active'));
            document.querySelectorAll('.tab-content').forEach(c => c.classList.remove('active'));

            btn.classList.add('active');
            document.getElementById(tabId).classList.add('active');
        }

        // Reviews
        function writeReview() {
            showToast('Ouverture du formulaire d\'avis...');
        }

        function markHelpful(btn) {
            btn.style.borderColor = 'var(--primary)';
            btn.style.color = 'var(--primary)';
            showToast('Merci pour votre retour !');
        }

        // Toast
        function showToast(message) {
            const toast = document.getElementById('toast');
            const toastMessage = document.getElementById('toastMessage');
            toastMessage.textContent = message;
            toast.classList.add('show');

            setTimeout(() => {
                toast.classList.remove('show');
            }, 3000);
        }

        // Keyboard
        document.addEventListener('keydown', (e) => {
            if (e.key === 'Escape') {
                closeZoom();
            }
        });
    </script>
</body>
</html>
