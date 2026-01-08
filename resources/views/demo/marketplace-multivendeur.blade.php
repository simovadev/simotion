<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>ArtisanHub | Marketplace Artisans & Createurs</title>
    <meta name="description" content="Marketplace multi-vendeurs pour artisans et createurs. Achetez des produits uniques directement aupres des createurs.">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link href="https://fonts.googleapis.com/css2?family=Nunito:wght@400;500;600;700;800&family=Playfair+Display:wght@500;600;700&display=swap" rel="stylesheet">
    <script src="https://cdnjs.cloudflare.com/ajax/libs/gsap/3.12.2/gsap.min.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/gsap/3.12.2/ScrollTrigger.min.js"></script>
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
            --accent: #8b5cf6;
            --cream: #fefbf3;
            --cream-dark: #faf5e9;
            --brown: #78350f;
            --brown-light: #92400e;
            --dark: #1c1917;
            --white: #ffffff;
            --gray: #6b7280;
            --gray-light: #9ca3af;
            --gray-dark: #4b5563;
            --success: #22c55e;
            --error: #ef4444;
        }

        html {
            scroll-behavior: smooth;
        }

        body {
            font-family: 'Nunito', sans-serif;
            background: var(--cream);
            color: var(--dark);
            overflow-x: hidden;
        }

        /* Navigation */
        .navbar {
            position: fixed;
            top: 0;
            left: 0;
            right: 0;
            z-index: 1000;
            background: var(--white);
            border-bottom: 1px solid rgba(0,0,0,0.08);
            padding: 0 60px;
        }

        .nav-top {
            display: flex;
            justify-content: space-between;
            align-items: center;
            padding: 8px 0;
            border-bottom: 1px solid rgba(0,0,0,0.05);
            font-size: 0.8rem;
            color: var(--gray);
        }

        .nav-top a {
            color: var(--primary);
            text-decoration: none;
        }

        .nav-main {
            display: flex;
            justify-content: space-between;
            align-items: center;
            padding: 15px 0;
        }

        .logo {
            display: flex;
            align-items: center;
            gap: 12px;
            text-decoration: none;
        }

        .logo-icon {
            width: 48px;
            height: 48px;
            background: linear-gradient(135deg, var(--primary) 0%, var(--primary-dark) 100%);
            border-radius: 14px;
            display: flex;
            align-items: center;
            justify-content: center;
        }

        .logo-icon svg {
            width: 28px;
            height: 28px;
            fill: var(--white);
        }

        .logo-text {
            font-family: 'Playfair Display', serif;
            font-size: 1.6rem;
            font-weight: 700;
            color: var(--dark);
        }

        .logo-text span {
            color: var(--primary);
        }

        .search-bar {
            flex: 1;
            max-width: 600px;
            margin: 0 40px;
            display: flex;
            background: var(--cream);
            border: 2px solid rgba(0,0,0,0.08);
            border-radius: 50px;
            overflow: hidden;
            transition: all 0.3s;
        }

        .search-bar:focus-within {
            border-color: var(--primary);
            box-shadow: 0 0 0 4px rgba(5, 150, 105, 0.1);
        }

        .search-category {
            padding: 14px 20px;
            border-right: 1px solid rgba(0,0,0,0.08);
            background: none;
            border: none;
            font-size: 0.9rem;
            color: var(--gray-dark);
            cursor: pointer;
            display: flex;
            align-items: center;
            gap: 8px;
        }

        .search-input {
            flex: 1;
            padding: 14px 20px;
            border: none;
            background: none;
            font-size: 0.95rem;
            color: var(--dark);
            outline: none;
        }

        .search-input::placeholder {
            color: var(--gray-light);
        }

        .search-btn {
            padding: 14px 25px;
            background: var(--primary);
            border: none;
            color: var(--white);
            cursor: pointer;
            display: flex;
            align-items: center;
            justify-content: center;
            transition: background 0.3s;
        }

        .search-btn:hover {
            background: var(--primary-dark);
        }

        .search-btn svg {
            width: 20px;
            height: 20px;
        }

        .nav-actions {
            display: flex;
            align-items: center;
            gap: 25px;
        }

        .nav-icon {
            display: flex;
            flex-direction: column;
            align-items: center;
            gap: 4px;
            text-decoration: none;
            color: var(--gray-dark);
            font-size: 0.75rem;
            cursor: pointer;
            transition: color 0.3s;
            position: relative;
        }

        .nav-icon:hover {
            color: var(--primary);
        }

        .nav-icon svg {
            width: 24px;
            height: 24px;
        }

        .nav-icon .badge {
            position: absolute;
            top: -5px;
            right: 5px;
            width: 18px;
            height: 18px;
            background: var(--secondary);
            color: var(--dark);
            border-radius: 50%;
            font-size: 0.65rem;
            font-weight: 700;
            display: flex;
            align-items: center;
            justify-content: center;
        }

        .btn-vendor {
            background: var(--primary);
            color: var(--white);
            padding: 12px 24px;
            border-radius: 50px;
            font-weight: 600;
            font-size: 0.9rem;
            text-decoration: none;
            display: flex;
            align-items: center;
            gap: 8px;
            transition: all 0.3s;
        }

        .btn-vendor:hover {
            background: var(--primary-dark);
            transform: translateY(-2px);
            box-shadow: 0 10px 20px rgba(5, 150, 105, 0.2);
        }

        .btn-vendor svg {
            width: 18px;
            height: 18px;
        }

        /* Categories Bar */
        .categories-bar {
            background: var(--white);
            border-bottom: 1px solid rgba(0,0,0,0.08);
            padding: 0 60px;
            position: fixed;
            top: 118px;
            left: 0;
            right: 0;
            z-index: 999;
        }

        .categories-list {
            display: flex;
            gap: 35px;
            list-style: none;
            overflow-x: auto;
            padding: 15px 0;
        }

        .categories-list::-webkit-scrollbar {
            display: none;
        }

        .category-link {
            color: var(--gray-dark);
            text-decoration: none;
            font-size: 0.9rem;
            font-weight: 600;
            white-space: nowrap;
            padding: 8px 0;
            position: relative;
            transition: color 0.3s;
            display: flex;
            align-items: center;
            gap: 8px;
        }

        .category-link::after {
            content: '';
            position: absolute;
            bottom: 0;
            left: 0;
            width: 0;
            height: 3px;
            background: var(--primary);
            border-radius: 3px;
            transition: width 0.3s;
        }

        .category-link:hover,
        .category-link.active {
            color: var(--primary);
        }

        .category-link:hover::after,
        .category-link.active::after {
            width: 100%;
        }

        .category-link .icon {
            font-size: 1.2rem;
        }

        /* Main Content */
        .main-content {
            padding-top: 180px;
        }

        /* Hero Banner */
        .hero-banner {
            padding: 40px 60px;
            display: grid;
            grid-template-columns: 2fr 1fr 1fr;
            gap: 20px;
            max-width: 1600px;
            margin: 0 auto;
        }

        .banner-main {
            background: linear-gradient(135deg, var(--primary) 0%, var(--primary-dark) 100%);
            border-radius: 24px;
            padding: 50px;
            color: var(--white);
            position: relative;
            overflow: hidden;
            display: flex;
            flex-direction: column;
            justify-content: center;
            min-height: 320px;
        }

        .banner-main::before {
            content: '';
            position: absolute;
            top: -50%;
            right: -20%;
            width: 500px;
            height: 500px;
            background: rgba(255,255,255,0.1);
            border-radius: 50%;
        }

        .banner-tag {
            display: inline-flex;
            align-items: center;
            gap: 8px;
            background: rgba(255,255,255,0.2);
            padding: 8px 16px;
            border-radius: 50px;
            font-size: 0.8rem;
            font-weight: 600;
            width: fit-content;
            margin-bottom: 20px;
        }

        .banner-title {
            font-family: 'Playfair Display', serif;
            font-size: 2.5rem;
            font-weight: 700;
            margin-bottom: 15px;
            max-width: 400px;
            line-height: 1.2;
            position: relative;
        }

        .banner-desc {
            font-size: 1rem;
            opacity: 0.9;
            max-width: 350px;
            line-height: 1.6;
            margin-bottom: 25px;
            position: relative;
        }

        .banner-btn {
            display: inline-flex;
            align-items: center;
            gap: 10px;
            background: var(--white);
            color: var(--primary);
            padding: 14px 28px;
            border-radius: 50px;
            font-weight: 700;
            text-decoration: none;
            width: fit-content;
            transition: all 0.3s;
            position: relative;
        }

        .banner-btn:hover {
            transform: translateY(-3px);
            box-shadow: 0 15px 30px rgba(0,0,0,0.2);
        }

        .banner-small {
            border-radius: 24px;
            padding: 30px;
            display: flex;
            flex-direction: column;
            justify-content: flex-end;
            min-height: 320px;
            position: relative;
            overflow: hidden;
            text-decoration: none;
            color: var(--white);
        }

        .banner-small img {
            position: absolute;
            inset: 0;
            width: 100%;
            height: 100%;
            object-fit: cover;
        }

        .banner-small::before {
            content: '';
            position: absolute;
            inset: 0;
            background: linear-gradient(to top, rgba(0,0,0,0.8) 0%, transparent 60%);
            z-index: 1;
        }

        .banner-small-content {
            position: relative;
            z-index: 2;
        }

        .banner-small h3 {
            font-family: 'Playfair Display', serif;
            font-size: 1.4rem;
            margin-bottom: 8px;
        }

        .banner-small p {
            font-size: 0.85rem;
            opacity: 0.9;
        }

        /* Section Styling */
        .section {
            padding: 60px;
            max-width: 1600px;
            margin: 0 auto;
        }

        .section-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 35px;
        }

        .section-title {
            font-family: 'Playfair Display', serif;
            font-size: 2rem;
            font-weight: 700;
        }

        .section-link {
            display: flex;
            align-items: center;
            gap: 8px;
            color: var(--primary);
            font-weight: 600;
            text-decoration: none;
            transition: gap 0.3s;
        }

        .section-link:hover {
            gap: 12px;
        }

        .section-link svg {
            width: 18px;
            height: 18px;
        }

        /* Products Grid */
        .products-grid {
            display: grid;
            grid-template-columns: repeat(5, 1fr);
            gap: 25px;
        }

        .product-card {
            background: var(--white);
            border-radius: 20px;
            overflow: hidden;
            box-shadow: 0 4px 15px rgba(0,0,0,0.05);
            transition: all 0.4s;
            cursor: pointer;
        }

        .product-card:hover {
            transform: translateY(-10px);
            box-shadow: 0 20px 40px rgba(0,0,0,0.1);
        }

        .product-image {
            position: relative;
            aspect-ratio: 1;
            overflow: hidden;
        }

        .product-image img {
            width: 100%;
            height: 100%;
            object-fit: cover;
            transition: transform 0.5s;
        }

        .product-card:hover .product-image img {
            transform: scale(1.1);
        }

        .product-badge {
            position: absolute;
            top: 15px;
            left: 15px;
            background: var(--secondary);
            color: var(--dark);
            padding: 6px 12px;
            border-radius: 8px;
            font-size: 0.7rem;
            font-weight: 700;
            text-transform: uppercase;
        }

        .product-badge.new {
            background: var(--primary);
            color: var(--white);
        }

        .product-badge.eco {
            background: #22c55e;
            color: var(--white);
        }

        .product-wishlist {
            position: absolute;
            top: 15px;
            right: 15px;
            width: 40px;
            height: 40px;
            background: var(--white);
            border: none;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            cursor: pointer;
            box-shadow: 0 4px 15px rgba(0,0,0,0.1);
            opacity: 0;
            transform: scale(0.8);
            transition: all 0.3s;
        }

        .product-card:hover .product-wishlist {
            opacity: 1;
            transform: scale(1);
        }

        .product-wishlist:hover {
            background: var(--error);
        }

        .product-wishlist:hover svg {
            stroke: var(--white);
        }

        .product-wishlist svg {
            width: 20px;
            height: 20px;
            stroke: var(--gray);
        }

        .product-info {
            padding: 20px;
        }

        .product-vendor {
            display: flex;
            align-items: center;
            gap: 10px;
            margin-bottom: 12px;
        }

        .vendor-avatar {
            width: 28px;
            height: 28px;
            border-radius: 50%;
            background: linear-gradient(135deg, var(--accent), var(--primary));
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 0.7rem;
            font-weight: 700;
            color: var(--white);
        }

        .vendor-name {
            font-size: 0.8rem;
            color: var(--gray);
            font-weight: 600;
        }

        .vendor-badge {
            margin-left: auto;
            display: flex;
            align-items: center;
            gap: 4px;
            font-size: 0.7rem;
            color: var(--primary);
        }

        .vendor-badge svg {
            width: 14px;
            height: 14px;
            fill: var(--primary);
        }

        .product-name {
            font-weight: 700;
            font-size: 1rem;
            margin-bottom: 10px;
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

        .rating-stars {
            display: flex;
            gap: 2px;
        }

        .rating-stars svg {
            width: 14px;
            height: 14px;
            fill: var(--secondary);
        }

        .rating-count {
            font-size: 0.8rem;
            color: var(--gray);
        }

        .product-price {
            display: flex;
            align-items: center;
            gap: 10px;
        }

        .price-current {
            font-size: 1.3rem;
            font-weight: 800;
            color: var(--primary);
        }

        .price-old {
            font-size: 0.9rem;
            color: var(--gray-light);
            text-decoration: line-through;
        }

        .price-shipping {
            font-size: 0.75rem;
            color: var(--gray);
            margin-left: auto;
        }

        /* Vendors Section */
        .vendors-section {
            background: var(--white);
            padding: 60px;
        }

        .vendors-grid {
            display: grid;
            grid-template-columns: repeat(4, 1fr);
            gap: 25px;
        }

        .vendor-card {
            background: var(--cream);
            border-radius: 20px;
            padding: 30px;
            text-align: center;
            transition: all 0.3s;
            cursor: pointer;
        }

        .vendor-card:hover {
            transform: translateY(-8px);
            box-shadow: 0 20px 40px rgba(0,0,0,0.1);
        }

        .vendor-card-avatar {
            width: 90px;
            height: 90px;
            border-radius: 50%;
            margin: 0 auto 20px;
            position: relative;
            overflow: hidden;
        }

        .vendor-card-avatar img {
            width: 100%;
            height: 100%;
            object-fit: cover;
        }

        .vendor-verified {
            position: absolute;
            bottom: 0;
            right: 0;
            width: 28px;
            height: 28px;
            background: var(--primary);
            border-radius: 50%;
            border: 3px solid var(--cream);
            display: flex;
            align-items: center;
            justify-content: center;
        }

        .vendor-verified svg {
            width: 14px;
            height: 14px;
            fill: var(--white);
        }

        .vendor-card-name {
            font-family: 'Playfair Display', serif;
            font-size: 1.2rem;
            font-weight: 600;
            margin-bottom: 5px;
        }

        .vendor-card-category {
            font-size: 0.85rem;
            color: var(--gray);
            margin-bottom: 15px;
        }

        .vendor-card-stats {
            display: flex;
            justify-content: center;
            gap: 25px;
            margin-bottom: 20px;
        }

        .vendor-stat {
            text-align: center;
        }

        .vendor-stat-value {
            font-weight: 800;
            font-size: 1.1rem;
            color: var(--dark);
        }

        .vendor-stat-label {
            font-size: 0.75rem;
            color: var(--gray);
        }

        .vendor-card-rating {
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 8px;
        }

        .vendor-card-rating .stars {
            display: flex;
            gap: 2px;
        }

        .vendor-card-rating svg {
            width: 16px;
            height: 16px;
            fill: var(--secondary);
        }

        .vendor-card-rating span {
            font-weight: 700;
            font-size: 0.9rem;
        }

        /* Trust Section */
        .trust-section {
            background: var(--primary-dark);
            padding: 50px 60px;
        }

        .trust-grid {
            display: grid;
            grid-template-columns: repeat(4, 1fr);
            gap: 40px;
            max-width: 1400px;
            margin: 0 auto;
        }

        .trust-item {
            display: flex;
            align-items: center;
            gap: 20px;
            color: var(--white);
        }

        .trust-icon {
            width: 60px;
            height: 60px;
            background: rgba(255,255,255,0.15);
            border-radius: 16px;
            display: flex;
            align-items: center;
            justify-content: center;
            flex-shrink: 0;
        }

        .trust-icon svg {
            width: 28px;
            height: 28px;
            stroke: var(--white);
        }

        .trust-content h4 {
            font-weight: 700;
            font-size: 1rem;
            margin-bottom: 5px;
        }

        .trust-content p {
            font-size: 0.85rem;
            opacity: 0.8;
        }

        /* Categories Showcase */
        .categories-showcase {
            display: grid;
            grid-template-columns: repeat(6, 1fr);
            gap: 25px;
        }

        .category-card {
            background: var(--white);
            border-radius: 20px;
            padding: 30px 20px;
            text-align: center;
            cursor: pointer;
            transition: all 0.3s;
            text-decoration: none;
            color: var(--dark);
        }

        .category-card:hover {
            transform: translateY(-8px);
            box-shadow: 0 20px 40px rgba(0,0,0,0.1);
        }

        .category-card:hover .category-icon {
            background: var(--primary);
            color: var(--white);
        }

        .category-icon {
            width: 80px;
            height: 80px;
            background: var(--cream);
            border-radius: 50%;
            margin: 0 auto 18px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 2.5rem;
            transition: all 0.3s;
        }

        .category-card h3 {
            font-weight: 700;
            font-size: 1rem;
            margin-bottom: 5px;
        }

        .category-card p {
            font-size: 0.8rem;
            color: var(--gray);
        }

        /* CTA Section */
        .cta-section {
            background: linear-gradient(135deg, var(--cream-dark) 0%, var(--cream) 100%);
            padding: 80px 60px;
        }

        .cta-container {
            max-width: 1000px;
            margin: 0 auto;
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 60px;
            align-items: center;
        }

        .cta-content h2 {
            font-family: 'Playfair Display', serif;
            font-size: 2.5rem;
            font-weight: 700;
            margin-bottom: 20px;
            line-height: 1.2;
        }

        .cta-content h2 span {
            color: var(--primary);
        }

        .cta-content p {
            color: var(--gray-dark);
            font-size: 1.1rem;
            line-height: 1.7;
            margin-bottom: 30px;
        }

        .cta-features {
            display: flex;
            flex-direction: column;
            gap: 15px;
            margin-bottom: 35px;
        }

        .cta-feature {
            display: flex;
            align-items: center;
            gap: 15px;
        }

        .cta-feature svg {
            width: 24px;
            height: 24px;
            stroke: var(--primary);
            flex-shrink: 0;
        }

        .cta-feature span {
            font-weight: 600;
        }

        .cta-btn {
            display: inline-flex;
            align-items: center;
            gap: 10px;
            background: var(--primary);
            color: var(--white);
            padding: 16px 35px;
            border-radius: 50px;
            font-weight: 700;
            font-size: 1rem;
            text-decoration: none;
            transition: all 0.3s;
        }

        .cta-btn:hover {
            background: var(--primary-dark);
            transform: translateY(-3px);
            box-shadow: 0 15px 30px rgba(5, 150, 105, 0.2);
        }

        .cta-image {
            position: relative;
        }

        .cta-image img {
            width: 100%;
            border-radius: 24px;
            box-shadow: 0 30px 60px rgba(0,0,0,0.15);
        }

        .cta-stats {
            position: absolute;
            bottom: -30px;
            left: -30px;
            background: var(--white);
            padding: 25px 35px;
            border-radius: 20px;
            box-shadow: 0 20px 40px rgba(0,0,0,0.1);
            display: flex;
            gap: 30px;
        }

        .cta-stat {
            text-align: center;
        }

        .cta-stat-value {
            font-family: 'Playfair Display', serif;
            font-size: 2rem;
            font-weight: 700;
            color: var(--primary);
        }

        .cta-stat-label {
            font-size: 0.8rem;
            color: var(--gray);
        }

        /* Footer */
        footer {
            background: var(--dark);
            color: var(--white);
            padding: 80px 60px 40px;
        }

        .footer-top {
            display: grid;
            grid-template-columns: 2fr repeat(4, 1fr);
            gap: 60px;
            margin-bottom: 60px;
        }

        .footer-brand .logo {
            margin-bottom: 20px;
        }

        .footer-brand .logo-text {
            color: var(--white);
        }

        .footer-brand p {
            color: var(--gray);
            font-size: 0.95rem;
            line-height: 1.7;
            margin-bottom: 25px;
            max-width: 300px;
        }

        .footer-social {
            display: flex;
            gap: 12px;
        }

        .footer-social a {
            width: 44px;
            height: 44px;
            background: rgba(255,255,255,0.1);
            border-radius: 12px;
            display: flex;
            align-items: center;
            justify-content: center;
            transition: all 0.3s;
        }

        .footer-social a:hover {
            background: var(--primary);
        }

        .footer-social svg {
            width: 20px;
            height: 20px;
            fill: var(--white);
        }

        .footer-column h4 {
            font-weight: 700;
            font-size: 1rem;
            margin-bottom: 25px;
        }

        .footer-column ul {
            list-style: none;
        }

        .footer-column ul li {
            margin-bottom: 12px;
        }

        .footer-column ul a {
            color: var(--gray);
            text-decoration: none;
            font-size: 0.9rem;
            transition: color 0.3s;
        }

        .footer-column ul a:hover {
            color: var(--primary-light);
        }

        .footer-bottom {
            display: flex;
            justify-content: space-between;
            align-items: center;
            padding-top: 40px;
            border-top: 1px solid rgba(255,255,255,0.1);
        }

        .footer-bottom p {
            color: var(--gray);
            font-size: 0.85rem;
        }

        .footer-bottom a {
            color: var(--primary-light);
            text-decoration: none;
        }

        .payment-icons {
            display: flex;
            gap: 12px;
        }

        .payment-icon {
            width: 50px;
            height: 32px;
            background: rgba(255,255,255,0.1);
            border-radius: 6px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 0.65rem;
            color: var(--gray);
            font-weight: 700;
        }

        /* Portfolio Badge */
        .portfolio-badge {
            position: fixed;
            bottom: 30px;
            right: 30px;
            background: var(--primary);
            color: var(--white);
            padding: 15px 25px;
            border-radius: 50px;
            font-size: 0.85rem;
            font-weight: 600;
            text-decoration: none;
            z-index: 1000;
            display: flex;
            align-items: center;
            gap: 10px;
            transition: all 0.3s;
            box-shadow: 0 10px 30px rgba(5, 150, 105, 0.3);
        }

        .portfolio-badge:hover {
            transform: translateY(-5px);
            box-shadow: 0 20px 40px rgba(5, 150, 105, 0.4);
        }

        /* Animations */
        .banner-main, .banner-small, .product-card, .vendor-card,
        .category-card, .trust-item, .cta-container {
            visibility: hidden;
        }

        /* Responsive */
        @media (max-width: 1400px) {
            .products-grid {
                grid-template-columns: repeat(4, 1fr);
            }
            .categories-showcase {
                grid-template-columns: repeat(4, 1fr);
            }
        }

        @media (max-width: 1200px) {
            .hero-banner {
                grid-template-columns: 1fr 1fr;
            }
            .hero-banner .banner-small:last-child {
                display: none;
            }
            .products-grid {
                grid-template-columns: repeat(3, 1fr);
            }
            .vendors-grid {
                grid-template-columns: repeat(3, 1fr);
            }
            .trust-grid {
                grid-template-columns: repeat(2, 1fr);
            }
            .footer-top {
                grid-template-columns: repeat(3, 1fr);
            }
        }

        @media (max-width: 1024px) {
            .navbar {
                padding: 0 30px;
            }
            .search-bar {
                display: none;
            }
            .categories-bar {
                padding: 0 30px;
                top: 80px;
            }
            .main-content {
                padding-top: 140px;
            }
            .hero-banner, .section, .cta-section {
                padding: 40px 30px;
            }
            .vendors-section {
                padding: 40px 30px;
            }
            .trust-section {
                padding: 40px 30px;
            }
            .cta-container {
                grid-template-columns: 1fr;
                gap: 40px;
            }
            .cta-image {
                order: -1;
            }
            .cta-stats {
                bottom: -20px;
                left: 20px;
                padding: 20px 25px;
            }
        }

        @media (max-width: 768px) {
            .navbar {
                padding: 0 20px;
            }
            .nav-top {
                display: none;
            }
            .nav-actions .btn-vendor {
                display: none;
            }
            .categories-bar {
                padding: 0 20px;
                top: 68px;
            }
            .categories-list {
                gap: 20px;
            }
            .main-content {
                padding-top: 130px;
            }
            .hero-banner {
                grid-template-columns: 1fr;
                padding: 20px;
            }
            .banner-small {
                display: none;
            }
            .banner-main {
                min-height: 280px;
                padding: 35px;
            }
            .banner-title {
                font-size: 1.8rem;
            }
            .section {
                padding: 40px 20px;
            }
            .section-title {
                font-size: 1.5rem;
            }
            .products-grid {
                grid-template-columns: repeat(2, 1fr);
                gap: 15px;
            }
            .vendors-grid {
                grid-template-columns: repeat(2, 1fr);
                gap: 15px;
            }
            .vendors-section {
                padding: 40px 20px;
            }
            .trust-section {
                padding: 40px 20px;
            }
            .trust-grid {
                grid-template-columns: 1fr;
                gap: 25px;
            }
            .categories-showcase {
                grid-template-columns: repeat(3, 1fr);
                gap: 15px;
            }
            .category-icon {
                width: 60px;
                height: 60px;
                font-size: 1.8rem;
            }
            .cta-section {
                padding: 50px 20px;
            }
            .cta-content h2 {
                font-size: 1.8rem;
            }
            footer {
                padding: 60px 20px 30px;
            }
            .footer-top {
                grid-template-columns: 1fr;
                gap: 40px;
            }
            .footer-bottom {
                flex-direction: column;
                gap: 20px;
                text-align: center;
            }
            .portfolio-badge {
                bottom: 20px;
                right: 20px;
                padding: 12px 20px;
                font-size: 0.8rem;
            }
        }
    </style>
</head>
<body>
    <!-- Navigation -->
    <nav class="navbar">
        <div class="nav-top">
            <span>Livraison gratuite a partir de 50EUR | <a href="#">En savoir plus</a></span>
            <span>Service client : contact@artisanhub.com</span>
        </div>
        <div class="nav-main">
            <a href="{{ route('demo.marketplace-multivendeur') }}" class="logo">
                <div class="logo-icon">
                    <svg viewBox="0 0 24 24"><path d="M19 3H5c-1.1 0-2 .9-2 2v14c0 1.1.9 2 2 2h14c1.1 0 2-.9 2-2V5c0-1.1-.9-2-2-2zm-5 14h-2v-4H8v-2h4V7h2v4h4v2h-4v4z"/></svg>
                </div>
                <span class="logo-text">Artisan<span>Hub</span></span>
            </a>

            <div class="search-bar">
                <select class="search-category">
                    <option>Toutes categories</option>
                    <option>Bijoux</option>
                    <option>Ceramique</option>
                    <option>Textile</option>
                    <option>Bois</option>
                </select>
                <input type="text" class="search-input" placeholder="Rechercher des produits artisanaux...">
                <button class="search-btn">
                    <svg fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/></svg>
                </button>
            </div>

            <div class="nav-actions">
                <a href="{{ route('demo.marketplace-multivendeur.produit') }}" class="nav-icon">
                    <svg fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4.318 6.318a4.5 4.5 0 000 6.364L12 20.364l7.682-7.682a4.5 4.5 0 00-6.364-6.364L12 7.636l-1.318-1.318a4.5 4.5 0 00-6.364 0z"/></svg>
                    Favoris
                    <span class="badge">3</span>
                </a>
                <a href="{{ route('demo.marketplace-multivendeur.produit') }}" class="nav-icon">
                    <svg fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 3h2l.4 2M7 13h10l4-8H5.4M7 13L5.4 5M7 13l-2.293 2.293c-.63.63-.184 1.707.707 1.707H17m0 0a2 2 0 100 4 2 2 0 000-4zm-8 2a2 2 0 11-4 0 2 2 0 014 0z"/></svg>
                    Panier
                    <span class="badge">2</span>
                </a>
                <a href="{{ route('demo.marketplace-multivendeur.vendeur') }}" class="nav-icon">
                    <svg fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"/></svg>
                    Compte
                </a>
                <a href="{{ route('demo.marketplace-multivendeur.vendeur') }}" class="btn-vendor">
                    <svg fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6v6m0 0v6m0-6h6m-6 0H6"/></svg>
                    Devenir vendeur
                </a>
            </div>
        </div>
    </nav>

    <!-- Categories Bar -->
    <div class="categories-bar">
        <ul class="categories-list">
            <li><a href="{{ route('demo.marketplace-multivendeur.categorie') }}" class="category-link active"><span class="icon">✨</span> Nouveautes</a></li>
            <li><a href="{{ route('demo.marketplace-multivendeur.categorie') }}" class="category-link"><span class="icon">💍</span> Bijoux</a></li>
            <li><a href="{{ route('demo.marketplace-multivendeur.categorie') }}" class="category-link"><span class="icon">🏺</span> Ceramique</a></li>
            <li><a href="{{ route('demo.marketplace-multivendeur.categorie') }}" class="category-link"><span class="icon">🧵</span> Textile</a></li>
            <li><a href="{{ route('demo.marketplace-multivendeur.categorie') }}" class="category-link"><span class="icon">🪵</span> Bois</a></li>
            <li><a href="{{ route('demo.marketplace-multivendeur.categorie') }}" class="category-link"><span class="icon">🖼️</span> Art</a></li>
            <li><a href="{{ route('demo.marketplace-multivendeur.categorie') }}" class="category-link"><span class="icon">🕯️</span> Bougies</a></li>
            <li><a href="{{ route('demo.marketplace-multivendeur.categorie') }}" class="category-link"><span class="icon">🧴</span> Cosmetiques</a></li>
            <li><a href="{{ route('demo.marketplace-multivendeur.categorie') }}" class="category-link"><span class="icon">🏠</span> Deco maison</a></li>
            <li><a href="{{ route('demo.marketplace-multivendeur.categorie') }}" class="category-link"><span class="icon">🎁</span> Cadeaux</a></li>
        </ul>
    </div>

    <!-- Main Content -->
    <main class="main-content">
        <!-- Hero Banner -->
        <section class="hero-banner">
            <div class="banner-main">
                <span class="banner-tag">🌿 Collection Printemps</span>
                <h2 class="banner-title">L'artisanat francais a portee de main</h2>
                <p class="banner-desc">Decouvrez des creations uniques fabriquees avec passion par nos artisans locaux.</p>
                <a href="#" class="banner-btn">
                    Explorer la collection
                    <svg width="18" height="18" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 8l4 4m0 0l-4 4m4-4H3"/></svg>
                </a>
            </div>
            <a href="#" class="banner-small">
                <img src="https://images.unsplash.com/photo-1617038260897-41a1f14a8ca0?w=600" alt="Ceramique">
                <div class="banner-small-content">
                    <h3>Ceramique artisanale</h3>
                    <p>Pieces uniques faites main</p>
                </div>
            </a>
            <a href="#" class="banner-small">
                <img src="https://images.unsplash.com/photo-1515562141207-7a88fb7ce338?w=600" alt="Bijoux">
                <div class="banner-small-content">
                    <h3>Bijoux createurs</h3>
                    <p>-20% cette semaine</p>
                </div>
            </a>
        </section>

        <!-- Products Section -->
        <section class="section">
            <div class="section-header">
                <h2 class="section-title">Tendances du moment</h2>
                <a href="#" class="section-link">
                    Voir tout
                    <svg fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 8l4 4m0 0l-4 4m4-4H3"/></svg>
                </a>
            </div>
            <div class="products-grid">
                <div class="product-card">
                    <div class="product-image">
                        <img src="https://images.unsplash.com/photo-1602173574767-37ac01994b2a?w=400" alt="Product">
                        <span class="product-badge new">Nouveau</span>
                        <button class="product-wishlist">
                            <svg fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4.318 6.318a4.5 4.5 0 000 6.364L12 20.364l7.682-7.682a4.5 4.5 0 00-6.364-6.364L12 7.636l-1.318-1.318a4.5 4.5 0 00-6.364 0z"/></svg>
                        </button>
                    </div>
                    <div class="product-info">
                        <div class="product-vendor">
                            <div class="vendor-avatar">MC</div>
                            <span class="vendor-name">Marie Ceramique</span>
                            <span class="vendor-badge">
                                <svg viewBox="0 0 24 24"><path d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                                Pro
                            </span>
                        </div>
                        <h3 class="product-name">Vase artisanal en gres emaille</h3>
                        <div class="product-rating">
                            <div class="rating-stars">
                                <svg viewBox="0 0 24 24"><path d="M12 2l3.09 6.26L22 9.27l-5 4.87 1.18 6.88L12 17.77l-6.18 3.25L7 14.14 2 9.27l6.91-1.01L12 2z"/></svg>
                                <svg viewBox="0 0 24 24"><path d="M12 2l3.09 6.26L22 9.27l-5 4.87 1.18 6.88L12 17.77l-6.18 3.25L7 14.14 2 9.27l6.91-1.01L12 2z"/></svg>
                                <svg viewBox="0 0 24 24"><path d="M12 2l3.09 6.26L22 9.27l-5 4.87 1.18 6.88L12 17.77l-6.18 3.25L7 14.14 2 9.27l6.91-1.01L12 2z"/></svg>
                                <svg viewBox="0 0 24 24"><path d="M12 2l3.09 6.26L22 9.27l-5 4.87 1.18 6.88L12 17.77l-6.18 3.25L7 14.14 2 9.27l6.91-1.01L12 2z"/></svg>
                                <svg viewBox="0 0 24 24"><path d="M12 2l3.09 6.26L22 9.27l-5 4.87 1.18 6.88L12 17.77l-6.18 3.25L7 14.14 2 9.27l6.91-1.01L12 2z"/></svg>
                            </div>
                            <span class="rating-count">(47)</span>
                        </div>
                        <div class="product-price">
                            <span class="price-current">65 EUR</span>
                            <span class="price-shipping">+ 5 EUR livraison</span>
                        </div>
                    </div>
                </div>

                <div class="product-card">
                    <div class="product-image">
                        <img src="https://images.unsplash.com/photo-1535632066927-ab7c9ab60908?w=400" alt="Product">
                        <span class="product-badge">-25%</span>
                        <button class="product-wishlist">
                            <svg fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4.318 6.318a4.5 4.5 0 000 6.364L12 20.364l7.682-7.682a4.5 4.5 0 00-6.364-6.364L12 7.636l-1.318-1.318a4.5 4.5 0 00-6.364 0z"/></svg>
                        </button>
                    </div>
                    <div class="product-info">
                        <div class="product-vendor">
                            <div class="vendor-avatar">JB</div>
                            <span class="vendor-name">Jules Bijoux</span>
                        </div>
                        <h3 class="product-name">Boucles d'oreilles or et pierre naturelle</h3>
                        <div class="product-rating">
                            <div class="rating-stars">
                                <svg viewBox="0 0 24 24"><path d="M12 2l3.09 6.26L22 9.27l-5 4.87 1.18 6.88L12 17.77l-6.18 3.25L7 14.14 2 9.27l6.91-1.01L12 2z"/></svg>
                                <svg viewBox="0 0 24 24"><path d="M12 2l3.09 6.26L22 9.27l-5 4.87 1.18 6.88L12 17.77l-6.18 3.25L7 14.14 2 9.27l6.91-1.01L12 2z"/></svg>
                                <svg viewBox="0 0 24 24"><path d="M12 2l3.09 6.26L22 9.27l-5 4.87 1.18 6.88L12 17.77l-6.18 3.25L7 14.14 2 9.27l6.91-1.01L12 2z"/></svg>
                                <svg viewBox="0 0 24 24"><path d="M12 2l3.09 6.26L22 9.27l-5 4.87 1.18 6.88L12 17.77l-6.18 3.25L7 14.14 2 9.27l6.91-1.01L12 2z"/></svg>
                                <svg viewBox="0 0 24 24"><path d="M12 2l3.09 6.26L22 9.27l-5 4.87 1.18 6.88L12 17.77l-6.18 3.25L7 14.14 2 9.27l6.91-1.01L12 2z"/></svg>
                            </div>
                            <span class="rating-count">(89)</span>
                        </div>
                        <div class="product-price">
                            <span class="price-current">45 EUR</span>
                            <span class="price-old">60 EUR</span>
                        </div>
                    </div>
                </div>

                <div class="product-card">
                    <div class="product-image">
                        <img src="https://images.unsplash.com/photo-1544457070-4cd773b4d71e?w=400" alt="Product">
                        <span class="product-badge eco">Eco</span>
                        <button class="product-wishlist">
                            <svg fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4.318 6.318a4.5 4.5 0 000 6.364L12 20.364l7.682-7.682a4.5 4.5 0 00-6.364-6.364L12 7.636l-1.318-1.318a4.5 4.5 0 00-6.364 0z"/></svg>
                        </button>
                    </div>
                    <div class="product-info">
                        <div class="product-vendor">
                            <div class="vendor-avatar">SB</div>
                            <span class="vendor-name">Sophie Bougies</span>
                        </div>
                        <h3 class="product-name">Bougie parfumee cire de soja naturelle</h3>
                        <div class="product-rating">
                            <div class="rating-stars">
                                <svg viewBox="0 0 24 24"><path d="M12 2l3.09 6.26L22 9.27l-5 4.87 1.18 6.88L12 17.77l-6.18 3.25L7 14.14 2 9.27l6.91-1.01L12 2z"/></svg>
                                <svg viewBox="0 0 24 24"><path d="M12 2l3.09 6.26L22 9.27l-5 4.87 1.18 6.88L12 17.77l-6.18 3.25L7 14.14 2 9.27l6.91-1.01L12 2z"/></svg>
                                <svg viewBox="0 0 24 24"><path d="M12 2l3.09 6.26L22 9.27l-5 4.87 1.18 6.88L12 17.77l-6.18 3.25L7 14.14 2 9.27l6.91-1.01L12 2z"/></svg>
                                <svg viewBox="0 0 24 24"><path d="M12 2l3.09 6.26L22 9.27l-5 4.87 1.18 6.88L12 17.77l-6.18 3.25L7 14.14 2 9.27l6.91-1.01L12 2z"/></svg>
                                <svg viewBox="0 0 24 24"><path d="M12 2l3.09 6.26L22 9.27l-5 4.87 1.18 6.88L12 17.77l-6.18 3.25L7 14.14 2 9.27l6.91-1.01L12 2z"/></svg>
                            </div>
                            <span class="rating-count">(156)</span>
                        </div>
                        <div class="product-price">
                            <span class="price-current">28 EUR</span>
                            <span class="price-shipping">Livraison gratuite</span>
                        </div>
                    </div>
                </div>

                <div class="product-card">
                    <div class="product-image">
                        <img src="https://images.unsplash.com/photo-1600185365483-26d7a4cc7519?w=400" alt="Product">
                        <button class="product-wishlist">
                            <svg fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4.318 6.318a4.5 4.5 0 000 6.364L12 20.364l7.682-7.682a4.5 4.5 0 00-6.364-6.364L12 7.636l-1.318-1.318a4.5 4.5 0 00-6.364 0z"/></svg>
                        </button>
                    </div>
                    <div class="product-info">
                        <div class="product-vendor">
                            <div class="vendor-avatar">TB</div>
                            <span class="vendor-name">Thomas Bois</span>
                            <span class="vendor-badge">
                                <svg viewBox="0 0 24 24"><path d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                                Pro
                            </span>
                        </div>
                        <h3 class="product-name">Planche a decouper en bois d'olivier</h3>
                        <div class="product-rating">
                            <div class="rating-stars">
                                <svg viewBox="0 0 24 24"><path d="M12 2l3.09 6.26L22 9.27l-5 4.87 1.18 6.88L12 17.77l-6.18 3.25L7 14.14 2 9.27l6.91-1.01L12 2z"/></svg>
                                <svg viewBox="0 0 24 24"><path d="M12 2l3.09 6.26L22 9.27l-5 4.87 1.18 6.88L12 17.77l-6.18 3.25L7 14.14 2 9.27l6.91-1.01L12 2z"/></svg>
                                <svg viewBox="0 0 24 24"><path d="M12 2l3.09 6.26L22 9.27l-5 4.87 1.18 6.88L12 17.77l-6.18 3.25L7 14.14 2 9.27l6.91-1.01L12 2z"/></svg>
                                <svg viewBox="0 0 24 24"><path d="M12 2l3.09 6.26L22 9.27l-5 4.87 1.18 6.88L12 17.77l-6.18 3.25L7 14.14 2 9.27l6.91-1.01L12 2z"/></svg>
                                <svg viewBox="0 0 24 24"><path d="M12 2l3.09 6.26L22 9.27l-5 4.87 1.18 6.88L12 17.77l-6.18 3.25L7 14.14 2 9.27l6.91-1.01L12 2z"/></svg>
                            </div>
                            <span class="rating-count">(72)</span>
                        </div>
                        <div class="product-price">
                            <span class="price-current">55 EUR</span>
                        </div>
                    </div>
                </div>

                <div class="product-card">
                    <div class="product-image">
                        <img src="https://images.unsplash.com/photo-1558171813-4c088753af8f?w=400" alt="Product">
                        <span class="product-badge new">Nouveau</span>
                        <button class="product-wishlist">
                            <svg fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4.318 6.318a4.5 4.5 0 000 6.364L12 20.364l7.682-7.682a4.5 4.5 0 00-6.364-6.364L12 7.636l-1.318-1.318a4.5 4.5 0 00-6.364 0z"/></svg>
                        </button>
                    </div>
                    <div class="product-info">
                        <div class="product-vendor">
                            <div class="vendor-avatar">LC</div>
                            <span class="vendor-name">Lea Cosmetiques</span>
                        </div>
                        <h3 class="product-name">Savon artisanal lavande bio</h3>
                        <div class="product-rating">
                            <div class="rating-stars">
                                <svg viewBox="0 0 24 24"><path d="M12 2l3.09 6.26L22 9.27l-5 4.87 1.18 6.88L12 17.77l-6.18 3.25L7 14.14 2 9.27l6.91-1.01L12 2z"/></svg>
                                <svg viewBox="0 0 24 24"><path d="M12 2l3.09 6.26L22 9.27l-5 4.87 1.18 6.88L12 17.77l-6.18 3.25L7 14.14 2 9.27l6.91-1.01L12 2z"/></svg>
                                <svg viewBox="0 0 24 24"><path d="M12 2l3.09 6.26L22 9.27l-5 4.87 1.18 6.88L12 17.77l-6.18 3.25L7 14.14 2 9.27l6.91-1.01L12 2z"/></svg>
                                <svg viewBox="0 0 24 24"><path d="M12 2l3.09 6.26L22 9.27l-5 4.87 1.18 6.88L12 17.77l-6.18 3.25L7 14.14 2 9.27l6.91-1.01L12 2z"/></svg>
                                <svg viewBox="0 0 24 24"><path d="M12 2l3.09 6.26L22 9.27l-5 4.87 1.18 6.88L12 17.77l-6.18 3.25L7 14.14 2 9.27l6.91-1.01L12 2z"/></svg>
                            </div>
                            <span class="rating-count">(234)</span>
                        </div>
                        <div class="product-price">
                            <span class="price-current">12 EUR</span>
                            <span class="price-shipping">Livraison gratuite</span>
                        </div>
                    </div>
                </div>
            </div>
        </section>

        <!-- Trust Section -->
        <section class="trust-section">
            <div class="trust-grid">
                <div class="trust-item">
                    <div class="trust-icon">
                        <svg fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z"/></svg>
                    </div>
                    <div class="trust-content">
                        <h4>Paiement securise</h4>
                        <p>Transactions 100% securisees</p>
                    </div>
                </div>
                <div class="trust-item">
                    <div class="trust-icon">
                        <svg fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z"/><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z"/></svg>
                    </div>
                    <div class="trust-content">
                        <h4>Made in France</h4>
                        <p>Artisans locaux verifies</p>
                    </div>
                </div>
                <div class="trust-item">
                    <div class="trust-icon">
                        <svg fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 4v5h.582m15.356 2A8.001 8.001 0 004.582 9m0 0H9m11 11v-5h-.581m0 0a8.003 8.003 0 01-15.357-2m15.357 2H15"/></svg>
                    </div>
                    <div class="trust-content">
                        <h4>Retours gratuits</h4>
                        <p>30 jours pour changer d'avis</p>
                    </div>
                </div>
                <div class="trust-item">
                    <div class="trust-icon">
                        <svg fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M18.364 5.636l-3.536 3.536m0 5.656l3.536 3.536M9.172 9.172L5.636 5.636m3.536 9.192l-3.536 3.536M21 12a9 9 0 11-18 0 9 9 0 0118 0zm-5 0a4 4 0 11-8 0 4 4 0 018 0z"/></svg>
                    </div>
                    <div class="trust-content">
                        <h4>Support 7j/7</h4>
                        <p>Une equipe a votre ecoute</p>
                    </div>
                </div>
            </div>
        </section>

        <!-- Vendors Section -->
        <section class="vendors-section">
            <div class="section" style="padding: 0; max-width: 1600px; margin: 0 auto;">
                <div class="section-header">
                    <h2 class="section-title">Artisans a decouvrir</h2>
                    <a href="#" class="section-link">
                        Tous les artisans
                        <svg fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 8l4 4m0 0l-4 4m4-4H3"/></svg>
                    </a>
                </div>
                <div class="vendors-grid">
                    <div class="vendor-card">
                        <div class="vendor-card-avatar">
                            <img src="https://images.unsplash.com/photo-1438761681033-6461ffad8d80?w=200" alt="Vendor">
                            <div class="vendor-verified">
                                <svg viewBox="0 0 24 24"><path d="M5 13l4 4L19 7"/></svg>
                            </div>
                        </div>
                        <h3 class="vendor-card-name">Marie Durand</h3>
                        <p class="vendor-card-category">Ceramiste</p>
                        <div class="vendor-card-stats">
                            <div class="vendor-stat">
                                <div class="vendor-stat-value">127</div>
                                <div class="vendor-stat-label">Produits</div>
                            </div>
                            <div class="vendor-stat">
                                <div class="vendor-stat-value">1.2K</div>
                                <div class="vendor-stat-label">Ventes</div>
                            </div>
                        </div>
                        <div class="vendor-card-rating">
                            <div class="stars">
                                <svg viewBox="0 0 24 24"><path d="M12 2l3.09 6.26L22 9.27l-5 4.87 1.18 6.88L12 17.77l-6.18 3.25L7 14.14 2 9.27l6.91-1.01L12 2z"/></svg>
                                <svg viewBox="0 0 24 24"><path d="M12 2l3.09 6.26L22 9.27l-5 4.87 1.18 6.88L12 17.77l-6.18 3.25L7 14.14 2 9.27l6.91-1.01L12 2z"/></svg>
                                <svg viewBox="0 0 24 24"><path d="M12 2l3.09 6.26L22 9.27l-5 4.87 1.18 6.88L12 17.77l-6.18 3.25L7 14.14 2 9.27l6.91-1.01L12 2z"/></svg>
                                <svg viewBox="0 0 24 24"><path d="M12 2l3.09 6.26L22 9.27l-5 4.87 1.18 6.88L12 17.77l-6.18 3.25L7 14.14 2 9.27l6.91-1.01L12 2z"/></svg>
                                <svg viewBox="0 0 24 24"><path d="M12 2l3.09 6.26L22 9.27l-5 4.87 1.18 6.88L12 17.77l-6.18 3.25L7 14.14 2 9.27l6.91-1.01L12 2z"/></svg>
                            </div>
                            <span>4.9</span>
                        </div>
                    </div>

                    <div class="vendor-card">
                        <div class="vendor-card-avatar">
                            <img src="https://images.unsplash.com/photo-1472099645785-5658abf4ff4e?w=200" alt="Vendor">
                            <div class="vendor-verified">
                                <svg viewBox="0 0 24 24"><path d="M5 13l4 4L19 7"/></svg>
                            </div>
                        </div>
                        <h3 class="vendor-card-name">Pierre Martin</h3>
                        <p class="vendor-card-category">Ebeniste</p>
                        <div class="vendor-card-stats">
                            <div class="vendor-stat">
                                <div class="vendor-stat-value">84</div>
                                <div class="vendor-stat-label">Produits</div>
                            </div>
                            <div class="vendor-stat">
                                <div class="vendor-stat-value">890</div>
                                <div class="vendor-stat-label">Ventes</div>
                            </div>
                        </div>
                        <div class="vendor-card-rating">
                            <div class="stars">
                                <svg viewBox="0 0 24 24"><path d="M12 2l3.09 6.26L22 9.27l-5 4.87 1.18 6.88L12 17.77l-6.18 3.25L7 14.14 2 9.27l6.91-1.01L12 2z"/></svg>
                                <svg viewBox="0 0 24 24"><path d="M12 2l3.09 6.26L22 9.27l-5 4.87 1.18 6.88L12 17.77l-6.18 3.25L7 14.14 2 9.27l6.91-1.01L12 2z"/></svg>
                                <svg viewBox="0 0 24 24"><path d="M12 2l3.09 6.26L22 9.27l-5 4.87 1.18 6.88L12 17.77l-6.18 3.25L7 14.14 2 9.27l6.91-1.01L12 2z"/></svg>
                                <svg viewBox="0 0 24 24"><path d="M12 2l3.09 6.26L22 9.27l-5 4.87 1.18 6.88L12 17.77l-6.18 3.25L7 14.14 2 9.27l6.91-1.01L12 2z"/></svg>
                                <svg viewBox="0 0 24 24"><path d="M12 2l3.09 6.26L22 9.27l-5 4.87 1.18 6.88L12 17.77l-6.18 3.25L7 14.14 2 9.27l6.91-1.01L12 2z"/></svg>
                            </div>
                            <span>4.8</span>
                        </div>
                    </div>

                    <div class="vendor-card">
                        <div class="vendor-card-avatar">
                            <img src="https://images.unsplash.com/photo-1544005313-94ddf0286df2?w=200" alt="Vendor">
                        </div>
                        <h3 class="vendor-card-name">Sophie Lefevre</h3>
                        <p class="vendor-card-category">Bijoutiere</p>
                        <div class="vendor-card-stats">
                            <div class="vendor-stat">
                                <div class="vendor-stat-value">256</div>
                                <div class="vendor-stat-label">Produits</div>
                            </div>
                            <div class="vendor-stat">
                                <div class="vendor-stat-value">2.1K</div>
                                <div class="vendor-stat-label">Ventes</div>
                            </div>
                        </div>
                        <div class="vendor-card-rating">
                            <div class="stars">
                                <svg viewBox="0 0 24 24"><path d="M12 2l3.09 6.26L22 9.27l-5 4.87 1.18 6.88L12 17.77l-6.18 3.25L7 14.14 2 9.27l6.91-1.01L12 2z"/></svg>
                                <svg viewBox="0 0 24 24"><path d="M12 2l3.09 6.26L22 9.27l-5 4.87 1.18 6.88L12 17.77l-6.18 3.25L7 14.14 2 9.27l6.91-1.01L12 2z"/></svg>
                                <svg viewBox="0 0 24 24"><path d="M12 2l3.09 6.26L22 9.27l-5 4.87 1.18 6.88L12 17.77l-6.18 3.25L7 14.14 2 9.27l6.91-1.01L12 2z"/></svg>
                                <svg viewBox="0 0 24 24"><path d="M12 2l3.09 6.26L22 9.27l-5 4.87 1.18 6.88L12 17.77l-6.18 3.25L7 14.14 2 9.27l6.91-1.01L12 2z"/></svg>
                                <svg viewBox="0 0 24 24"><path d="M12 2l3.09 6.26L22 9.27l-5 4.87 1.18 6.88L12 17.77l-6.18 3.25L7 14.14 2 9.27l6.91-1.01L12 2z"/></svg>
                            </div>
                            <span>4.9</span>
                        </div>
                    </div>

                    <div class="vendor-card">
                        <div class="vendor-card-avatar">
                            <img src="https://images.unsplash.com/photo-1507003211169-0a1dd7228f2d?w=200" alt="Vendor">
                            <div class="vendor-verified">
                                <svg viewBox="0 0 24 24"><path d="M5 13l4 4L19 7"/></svg>
                            </div>
                        </div>
                        <h3 class="vendor-card-name">Lucas Bernard</h3>
                        <p class="vendor-card-category">Maroquinier</p>
                        <div class="vendor-card-stats">
                            <div class="vendor-stat">
                                <div class="vendor-stat-value">62</div>
                                <div class="vendor-stat-label">Produits</div>
                            </div>
                            <div class="vendor-stat">
                                <div class="vendor-stat-value">540</div>
                                <div class="vendor-stat-label">Ventes</div>
                            </div>
                        </div>
                        <div class="vendor-card-rating">
                            <div class="stars">
                                <svg viewBox="0 0 24 24"><path d="M12 2l3.09 6.26L22 9.27l-5 4.87 1.18 6.88L12 17.77l-6.18 3.25L7 14.14 2 9.27l6.91-1.01L12 2z"/></svg>
                                <svg viewBox="0 0 24 24"><path d="M12 2l3.09 6.26L22 9.27l-5 4.87 1.18 6.88L12 17.77l-6.18 3.25L7 14.14 2 9.27l6.91-1.01L12 2z"/></svg>
                                <svg viewBox="0 0 24 24"><path d="M12 2l3.09 6.26L22 9.27l-5 4.87 1.18 6.88L12 17.77l-6.18 3.25L7 14.14 2 9.27l6.91-1.01L12 2z"/></svg>
                                <svg viewBox="0 0 24 24"><path d="M12 2l3.09 6.26L22 9.27l-5 4.87 1.18 6.88L12 17.77l-6.18 3.25L7 14.14 2 9.27l6.91-1.01L12 2z"/></svg>
                                <svg viewBox="0 0 24 24"><path d="M12 2l3.09 6.26L22 9.27l-5 4.87 1.18 6.88L12 17.77l-6.18 3.25L7 14.14 2 9.27l6.91-1.01L12 2z"/></svg>
                            </div>
                            <span>5.0</span>
                        </div>
                    </div>
                </div>
            </div>
        </section>

        <!-- Categories Section -->
        <section class="section">
            <div class="section-header">
                <h2 class="section-title">Explorer par categorie</h2>
            </div>
            <div class="categories-showcase">
                <a href="#" class="category-card">
                    <div class="category-icon">💍</div>
                    <h3>Bijoux</h3>
                    <p>1,245 produits</p>
                </a>
                <a href="#" class="category-card">
                    <div class="category-icon">🏺</div>
                    <h3>Ceramique</h3>
                    <p>876 produits</p>
                </a>
                <a href="#" class="category-card">
                    <div class="category-icon">🧵</div>
                    <h3>Textile</h3>
                    <p>2,134 produits</p>
                </a>
                <a href="#" class="category-card">
                    <div class="category-icon">🪵</div>
                    <h3>Bois</h3>
                    <p>654 produits</p>
                </a>
                <a href="#" class="category-card">
                    <div class="category-icon">🕯️</div>
                    <h3>Bougies</h3>
                    <p>432 produits</p>
                </a>
                <a href="#" class="category-card">
                    <div class="category-icon">🧴</div>
                    <h3>Cosmetiques</h3>
                    <p>789 produits</p>
                </a>
            </div>
        </section>

        <!-- CTA Section -->
        <section class="cta-section">
            <div class="cta-container">
                <div class="cta-content">
                    <h2>Devenez vendeur sur <span>ArtisanHub</span></h2>
                    <p>Rejoignez notre communaute de createurs et vendez vos creations a des milliers d'acheteurs passionnes d'artisanat.</p>
                    <div class="cta-features">
                        <div class="cta-feature">
                            <svg fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/></svg>
                            <span>Commission de seulement 8%</span>
                        </div>
                        <div class="cta-feature">
                            <svg fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/></svg>
                            <span>Paiements rapides et securises</span>
                        </div>
                        <div class="cta-feature">
                            <svg fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/></svg>
                            <span>Outils marketing gratuits</span>
                        </div>
                    </div>
                    <a href="#" class="cta-btn">
                        Ouvrir ma boutique
                        <svg width="18" height="18" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 8l4 4m0 0l-4 4m4-4H3"/></svg>
                    </a>
                </div>
                <div class="cta-image">
                    <img src="https://images.unsplash.com/photo-1556742049-0cfed4f6a45d?w=600" alt="Vendor">
                    <div class="cta-stats">
                        <div class="cta-stat">
                            <div class="cta-stat-value">15K+</div>
                            <div class="cta-stat-label">Artisans</div>
                        </div>
                        <div class="cta-stat">
                            <div class="cta-stat-value">2M+</div>
                            <div class="cta-stat-label">Ventes</div>
                        </div>
                    </div>
                </div>
            </div>
        </section>
    </main>

    <!-- Footer -->
    <footer>
        <div class="footer-top">
            <div class="footer-brand">
                <a href="{{ route('demo.marketplace-multivendeur') }}" class="logo">
                    <div class="logo-icon">
                        <svg viewBox="0 0 24 24"><path d="M19 3H5c-1.1 0-2 .9-2 2v14c0 1.1.9 2 2 2h14c1.1 0 2-.9 2-2V5c0-1.1-.9-2-2-2zm-5 14h-2v-4H8v-2h4V7h2v4h4v2h-4v4z"/></svg>
                    </div>
                    <span class="logo-text">Artisan<span>Hub</span></span>
                </a>
                <p>La marketplace qui connecte les artisans francais avec les amoureux de creations uniques et authentiques.</p>
                <div class="footer-social">
                    <a href="#"><svg viewBox="0 0 24 24"><path d="M12 2.163c3.204 0 3.584.012 4.85.07 3.252.148 4.771 1.691 4.919 4.919.058 1.265.069 1.645.069 4.849 0 3.205-.012 3.584-.069 4.849-.149 3.225-1.664 4.771-4.919 4.919-1.266.058-1.644.07-4.85.07-3.204 0-3.584-.012-4.849-.07-3.26-.149-4.771-1.699-4.919-4.92-.058-1.265-.07-1.644-.07-4.849 0-3.204.013-3.583.07-4.849.149-3.227 1.664-4.771 4.919-4.919 1.266-.057 1.645-.069 4.849-.069zm0-2.163c-3.259 0-3.667.014-4.947.072-4.358.2-6.78 2.618-6.98 6.98-.059 1.281-.073 1.689-.073 4.948 0 3.259.014 3.668.072 4.948.2 4.358 2.618 6.78 6.98 6.98 1.281.058 1.689.072 4.948.072 3.259 0 3.668-.014 4.948-.072 4.354-.2 6.782-2.618 6.979-6.98.059-1.28.073-1.689.073-4.948 0-3.259-.014-3.667-.072-4.947-.196-4.354-2.617-6.78-6.979-6.98-1.281-.059-1.69-.073-4.949-.073z"/></svg></a>
                    <a href="#"><svg viewBox="0 0 24 24"><path d="M24 12.073c0-6.627-5.373-12-12-12s-12 5.373-12 12c0 5.99 4.388 10.954 10.125 11.854v-8.385H7.078v-3.47h3.047V9.43c0-3.007 1.792-4.669 4.533-4.669 1.312 0 2.686.235 2.686.235v2.953H15.83c-1.491 0-1.956.925-1.956 1.874v2.25h3.328l-.532 3.47h-2.796v8.385C19.612 23.027 24 18.062 24 12.073z"/></svg></a>
                    <a href="#"><svg viewBox="0 0 24 24"><path d="M8.29 20.251c7.547 0 11.675-6.253 11.675-11.675 0-.178 0-.355-.012-.53A8.348 8.348 0 0022 5.92a8.19 8.19 0 01-2.357.646 4.118 4.118 0 001.804-2.27 8.224 8.224 0 01-2.605.996 4.107 4.107 0 00-6.993 3.743 11.65 11.65 0 01-8.457-4.287 4.106 4.106 0 001.27 5.477A4.072 4.072 0 012.8 9.713v.052a4.105 4.105 0 003.292 4.022 4.095 4.095 0 01-1.853.07 4.108 4.108 0 003.834 2.85A8.233 8.233 0 012 18.407a11.616 11.616 0 006.29 1.84"/></svg></a>
                    <a href="#"><svg viewBox="0 0 24 24"><path d="M12.017 0C5.396 0 .029 5.367.029 11.987c0 5.079 3.158 9.417 7.618 11.162-.105-.949-.199-2.403.041-3.439.219-.937 1.406-5.957 1.406-5.957s-.359-.72-.359-1.781c0-1.663.967-2.911 2.168-2.911 1.024 0 1.518.769 1.518 1.688 0 1.029-.653 2.567-.992 3.992-.285 1.193.6 2.165 1.775 2.165 2.128 0 3.768-2.245 3.768-5.487 0-2.861-2.063-4.869-5.008-4.869-3.41 0-5.409 2.562-5.409 5.199 0 1.033.394 2.143.889 2.741.099.12.112.225.085.345-.09.375-.293 1.199-.334 1.363-.053.225-.172.271-.401.165-1.495-.69-2.433-2.878-2.433-4.646 0-3.776 2.748-7.252 7.92-7.252 4.158 0 7.392 2.967 7.392 6.923 0 4.135-2.607 7.462-6.233 7.462-1.214 0-2.354-.629-2.758-1.379l-.749 2.848c-.269 1.045-1.004 2.352-1.498 3.146 1.123.345 2.306.535 3.55.535 6.607 0 11.985-5.365 11.985-11.987C23.97 5.39 18.592.026 11.985.026L12.017 0z"/></svg></a>
                </div>
            </div>
            <div class="footer-column">
                <h4>Acheteurs</h4>
                <ul>
                    <li><a href="#">Comment ca marche</a></li>
                    <li><a href="#">Livraison</a></li>
                    <li><a href="#">Retours</a></li>
                    <li><a href="#">Securite</a></li>
                    <li><a href="#">FAQ</a></li>
                </ul>
            </div>
            <div class="footer-column">
                <h4>Vendeurs</h4>
                <ul>
                    <li><a href="#">Ouvrir une boutique</a></li>
                    <li><a href="#">Tarifs</a></li>
                    <li><a href="#">Guides vendeur</a></li>
                    <li><a href="#">Centre d'aide</a></li>
                    <li><a href="#">Success stories</a></li>
                </ul>
            </div>
            <div class="footer-column">
                <h4>ArtisanHub</h4>
                <ul>
                    <li><a href="#">A propos</a></li>
                    <li><a href="#">Carrieres</a></li>
                    <li><a href="#">Presse</a></li>
                    <li><a href="#">Blog</a></li>
                    <li><a href="#">Contact</a></li>
                </ul>
            </div>
            <div class="footer-column">
                <h4>Legal</h4>
                <ul>
                    <li><a href="#">CGU</a></li>
                    <li><a href="#">CGV</a></li>
                    <li><a href="#">Confidentialite</a></li>
                    <li><a href="#">Cookies</a></li>
                </ul>
            </div>
        </div>
        <div class="footer-bottom">
            <p>&copy; 2024 ArtisanHub. Demo par <a href="{{ route('home') }}">Soufiane Simmou</a></p>
            <div class="payment-icons">
                <div class="payment-icon">VISA</div>
                <div class="payment-icon">MC</div>
                <div class="payment-icon">AMEX</div>
                <div class="payment-icon">PP</div>
                <div class="payment-icon">CB</div>
            </div>
        </div>
    </footer>

    <!-- Portfolio Badge -->
    <a href="{{ route('projets') }}" class="portfolio-badge">
        <svg width="16" height="16" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"/></svg>
        Retour Portfolio
    </a>

    <script>
        gsap.registerPlugin(ScrollTrigger);

        // Banner animations
        gsap.fromTo('.banner-main', { opacity: 0, x: -50, visibility: 'visible' }, { opacity: 1, x: 0, duration: 1, delay: 0.3 });
        gsap.fromTo('.banner-small', { opacity: 0, y: 30, visibility: 'visible' }, { opacity: 1, y: 0, duration: 0.8, delay: 0.5, stagger: 0.15 });

        // Product cards
        gsap.utils.toArray('.product-card').forEach((card, i) => {
            gsap.fromTo(card, { opacity: 0, y: 40, visibility: 'visible' }, {
                scrollTrigger: { trigger: card, start: 'top 90%' },
                opacity: 1, y: 0, duration: 0.6, delay: i * 0.08
            });
        });

        // Trust items
        gsap.utils.toArray('.trust-item').forEach((item, i) => {
            gsap.fromTo(item, { opacity: 0, y: 30, visibility: 'visible' }, {
                scrollTrigger: { trigger: item, start: 'top 85%' },
                opacity: 1, y: 0, duration: 0.6, delay: i * 0.1
            });
        });

        // Vendor cards
        gsap.utils.toArray('.vendor-card').forEach((card, i) => {
            gsap.fromTo(card, { opacity: 0, y: 40, visibility: 'visible' }, {
                scrollTrigger: { trigger: card, start: 'top 85%' },
                opacity: 1, y: 0, duration: 0.6, delay: i * 0.1
            });
        });

        // Category cards
        gsap.utils.toArray('.category-card').forEach((card, i) => {
            gsap.fromTo(card, { opacity: 0, scale: 0.9, visibility: 'visible' }, {
                scrollTrigger: { trigger: card, start: 'top 85%' },
                opacity: 1, scale: 1, duration: 0.5, delay: i * 0.08
            });
        });

        // CTA section
        gsap.fromTo('.cta-container', { opacity: 0, y: 50, visibility: 'visible' }, {
            scrollTrigger: { trigger: '.cta-container', start: 'top 80%' },
            opacity: 1, y: 0, duration: 1
        });

        // Category link active state
        document.querySelectorAll('.category-link').forEach(link => {
            link.addEventListener('click', (e) => {
                e.preventDefault();
                document.querySelectorAll('.category-link').forEach(l => l.classList.remove('active'));
                link.classList.add('active');
            });
        });

        // Wishlist toggle
        document.querySelectorAll('.product-wishlist').forEach(btn => {
            btn.addEventListener('click', (e) => {
                e.stopPropagation();
                btn.classList.toggle('active');
                if (btn.classList.contains('active')) {
                    btn.style.background = '#ef4444';
                    btn.querySelector('svg').style.stroke = 'white';
                } else {
                    btn.style.background = 'white';
                    btn.querySelector('svg').style.stroke = '#6b7280';
                }
            });
        });
    </script>
</body>
</html>
