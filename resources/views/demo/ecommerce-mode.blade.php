<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>LUXE Studio | Mode Haut de Gamme</title>
    <meta name="description" content="Boutique en ligne de mode haut de gamme. Collections exclusives, livraison premium.">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link href="https://fonts.googleapis.com/css2?family=Cormorant+Garamond:wght@400;500;600;700&family=Outfit:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <script src="https://cdnjs.cloudflare.com/ajax/libs/gsap/3.12.2/gsap.min.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/gsap/3.12.2/ScrollTrigger.min.js"></script>
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        :root {
            --black: #0a0a0a;
            --dark: #141414;
            --darker: #1a1a1a;
            --white: #ffffff;
            --cream: #f5f0eb;
            --gold: #c9a962;
            --gold-light: #e0c987;
            --gold-dark: #a68b4b;
            --gray: #8a8a8a;
            --gray-light: #b5b5b5;
            --gray-dark: #4a4a4a;
            --success: #4ade80;
            --error: #f87171;
        }

        html {
            scroll-behavior: smooth;
        }

        body {
            font-family: 'Outfit', sans-serif;
            background: var(--black);
            color: var(--white);
            overflow-x: hidden;
        }

        /* Typography */
        h1, h2, h3, h4, h5 {
            font-family: 'Cormorant Garamond', serif;
            font-weight: 500;
        }

        /* Custom Cursor */
        .cursor {
            width: 20px;
            height: 20px;
            border: 1px solid var(--gold);
            border-radius: 50%;
            position: fixed;
            pointer-events: none;
            z-index: 9999;
            transition: transform 0.15s ease, background 0.15s ease;
            transform: translate(-50%, -50%);
        }

        .cursor.hover {
            transform: translate(-50%, -50%) scale(1.5);
            background: rgba(201, 169, 98, 0.1);
        }

        /* Navigation */
        .navbar {
            position: fixed;
            top: 0;
            left: 0;
            right: 0;
            z-index: 1000;
            padding: 25px 60px;
            display: flex;
            justify-content: space-between;
            align-items: center;
            transition: all 0.5s cubic-bezier(0.4, 0, 0.2, 1);
        }

        .navbar.scrolled {
            background: rgba(10, 10, 10, 0.95);
            backdrop-filter: blur(20px);
            padding: 18px 60px;
            border-bottom: 1px solid rgba(201, 169, 98, 0.1);
        }

        .logo {
            font-family: 'Cormorant Garamond', serif;
            font-size: 2rem;
            font-weight: 600;
            letter-spacing: 8px;
            color: var(--white);
            text-decoration: none;
        }

        .logo span {
            color: var(--gold);
        }

        .nav-center {
            display: flex;
            gap: 50px;
        }

        .nav-link {
            color: var(--gray-light);
            text-decoration: none;
            font-size: 0.85rem;
            font-weight: 400;
            letter-spacing: 2px;
            text-transform: uppercase;
            position: relative;
            transition: color 0.3s;
        }

        .nav-link::after {
            content: '';
            position: absolute;
            bottom: -8px;
            left: 0;
            width: 0;
            height: 1px;
            background: var(--gold);
            transition: width 0.3s;
        }

        .nav-link:hover {
            color: var(--white);
        }

        .nav-link:hover::after {
            width: 100%;
        }

        .nav-right {
            display: flex;
            align-items: center;
            gap: 30px;
        }

        .nav-icon {
            color: var(--gray-light);
            cursor: pointer;
            transition: color 0.3s;
            position: relative;
        }

        .nav-icon:hover {
            color: var(--gold);
        }

        .nav-icon svg {
            width: 22px;
            height: 22px;
        }

        .cart-count {
            position: absolute;
            top: -8px;
            right: -8px;
            width: 18px;
            height: 18px;
            background: var(--gold);
            color: var(--black);
            border-radius: 50%;
            font-size: 0.65rem;
            font-weight: 600;
            display: flex;
            align-items: center;
            justify-content: center;
        }

        /* Hero Section - Split Screen */
        .hero {
            min-height: 100vh;
            display: grid;
            grid-template-columns: 1fr 1fr;
            position: relative;
        }

        .hero-content {
            display: flex;
            flex-direction: column;
            justify-content: center;
            padding: 120px 80px;
            position: relative;
            z-index: 10;
        }

        .hero-tag {
            display: inline-flex;
            align-items: center;
            gap: 15px;
            color: var(--gold);
            font-size: 0.8rem;
            letter-spacing: 4px;
            text-transform: uppercase;
            margin-bottom: 40px;
        }

        .hero-tag::before {
            content: '';
            width: 60px;
            height: 1px;
            background: var(--gold);
        }

        .hero h1 {
            font-size: clamp(3rem, 6vw, 5.5rem);
            line-height: 1;
            margin-bottom: 30px;
            font-weight: 400;
        }

        .hero h1 span {
            font-style: italic;
            color: var(--gold);
        }

        .hero-desc {
            font-size: 1.1rem;
            color: var(--gray);
            line-height: 1.8;
            max-width: 450px;
            margin-bottom: 50px;
        }

        .hero-buttons {
            display: flex;
            gap: 25px;
        }

        .btn-gold {
            background: var(--gold);
            color: var(--black);
            padding: 18px 45px;
            font-size: 0.8rem;
            font-weight: 600;
            letter-spacing: 3px;
            text-transform: uppercase;
            text-decoration: none;
            border: none;
            cursor: pointer;
            transition: all 0.4s cubic-bezier(0.4, 0, 0.2, 1);
            position: relative;
            overflow: hidden;
        }

        .btn-gold::before {
            content: '';
            position: absolute;
            inset: 0;
            background: var(--gold-dark);
            transform: translateY(100%);
            transition: transform 0.4s cubic-bezier(0.4, 0, 0.2, 1);
        }

        .btn-gold:hover::before {
            transform: translateY(0);
        }

        .btn-gold span {
            position: relative;
            z-index: 1;
        }

        .btn-outline {
            background: transparent;
            color: var(--white);
            padding: 18px 45px;
            font-size: 0.8rem;
            font-weight: 500;
            letter-spacing: 3px;
            text-transform: uppercase;
            text-decoration: none;
            border: 1px solid rgba(255,255,255,0.2);
            cursor: pointer;
            transition: all 0.4s;
        }

        .btn-outline:hover {
            border-color: var(--gold);
            color: var(--gold);
        }

        .hero-image {
            position: relative;
            overflow: hidden;
        }

        .hero-image img {
            width: 100%;
            height: 100%;
            object-fit: cover;
            filter: brightness(0.9) contrast(1.1);
        }

        .hero-image::before {
            content: '';
            position: absolute;
            inset: 0;
            background: linear-gradient(90deg, var(--black) 0%, transparent 30%);
            z-index: 1;
        }

        .hero-scroll {
            position: absolute;
            bottom: 40px;
            left: 80px;
            display: flex;
            align-items: center;
            gap: 15px;
            color: var(--gray);
            font-size: 0.75rem;
            letter-spacing: 2px;
            text-transform: uppercase;
        }

        .scroll-line {
            width: 1px;
            height: 60px;
            background: linear-gradient(to bottom, var(--gold), transparent);
            animation: scrollLine 2s ease-in-out infinite;
        }

        @keyframes scrollLine {
            0%, 100% { transform: scaleY(1); opacity: 1; }
            50% { transform: scaleY(0.5); opacity: 0.5; }
        }

        /* Categories Section */
        .categories-section {
            padding: 150px 60px;
            background: var(--dark);
            position: relative;
        }

        .section-header {
            display: flex;
            justify-content: space-between;
            align-items: flex-end;
            margin-bottom: 80px;
        }

        .section-title-group {
            max-width: 500px;
        }

        .section-tag {
            color: var(--gold);
            font-size: 0.75rem;
            letter-spacing: 4px;
            text-transform: uppercase;
            margin-bottom: 20px;
            display: block;
        }

        .section-title {
            font-size: clamp(2.5rem, 4vw, 4rem);
            line-height: 1.1;
        }

        .section-link {
            color: var(--gray);
            font-size: 0.85rem;
            letter-spacing: 2px;
            text-transform: uppercase;
            text-decoration: none;
            display: flex;
            align-items: center;
            gap: 15px;
            transition: color 0.3s;
        }

        .section-link:hover {
            color: var(--gold);
        }

        .section-link svg {
            width: 20px;
            height: 20px;
            transition: transform 0.3s;
        }

        .section-link:hover svg {
            transform: translateX(5px);
        }

        .categories-grid {
            display: grid;
            grid-template-columns: repeat(4, 1fr);
            gap: 30px;
        }

        .category-card {
            position: relative;
            height: 500px;
            overflow: hidden;
            cursor: pointer;
        }

        .category-card img {
            width: 100%;
            height: 100%;
            object-fit: cover;
            transition: transform 0.8s cubic-bezier(0.4, 0, 0.2, 1);
        }

        .category-card:hover img {
            transform: scale(1.1);
        }

        .category-overlay {
            position: absolute;
            inset: 0;
            background: linear-gradient(to top, rgba(0,0,0,0.9) 0%, transparent 60%);
            display: flex;
            flex-direction: column;
            justify-content: flex-end;
            padding: 40px;
        }

        .category-name {
            font-family: 'Cormorant Garamond', serif;
            font-size: 1.8rem;
            margin-bottom: 10px;
            transform: translateY(20px);
            transition: transform 0.5s;
        }

        .category-card:hover .category-name {
            transform: translateY(0);
        }

        .category-count {
            color: var(--gold);
            font-size: 0.75rem;
            letter-spacing: 2px;
            text-transform: uppercase;
            opacity: 0;
            transform: translateY(10px);
            transition: all 0.5s 0.1s;
        }

        .category-card:hover .category-count {
            opacity: 1;
            transform: translateY(0);
        }

        /* Products Grid */
        .products-section {
            padding: 150px 60px;
            background: var(--black);
        }

        .products-tabs {
            display: flex;
            justify-content: center;
            gap: 50px;
            margin-bottom: 80px;
        }

        .product-tab {
            background: none;
            border: none;
            color: var(--gray);
            font-size: 0.85rem;
            font-weight: 500;
            letter-spacing: 3px;
            text-transform: uppercase;
            cursor: pointer;
            padding: 15px 0;
            position: relative;
            transition: color 0.3s;
        }

        .product-tab::after {
            content: '';
            position: absolute;
            bottom: 0;
            left: 0;
            width: 0;
            height: 1px;
            background: var(--gold);
            transition: width 0.3s;
        }

        .product-tab.active,
        .product-tab:hover {
            color: var(--white);
        }

        .product-tab.active::after {
            width: 100%;
        }

        .products-grid {
            display: grid;
            grid-template-columns: repeat(4, 1fr);
            gap: 40px;
        }

        .product-card {
            position: relative;
            cursor: pointer;
        }

        .product-image {
            position: relative;
            aspect-ratio: 3/4;
            overflow: hidden;
            margin-bottom: 25px;
            background: var(--dark);
        }

        .product-image img {
            width: 100%;
            height: 100%;
            object-fit: cover;
            transition: transform 0.8s cubic-bezier(0.4, 0, 0.2, 1);
        }

        .product-card:hover .product-image img {
            transform: scale(1.05);
        }

        .product-badge {
            position: absolute;
            top: 20px;
            left: 20px;
            background: var(--gold);
            color: var(--black);
            padding: 8px 15px;
            font-size: 0.65rem;
            font-weight: 600;
            letter-spacing: 2px;
            text-transform: uppercase;
        }

        .product-badge.new {
            background: var(--white);
        }

        .product-badge.sale {
            background: #ef4444;
            color: var(--white);
        }

        .product-actions {
            position: absolute;
            bottom: 20px;
            left: 20px;
            right: 20px;
            display: flex;
            gap: 10px;
            opacity: 0;
            transform: translateY(20px);
            transition: all 0.4s;
        }

        .product-card:hover .product-actions {
            opacity: 1;
            transform: translateY(0);
        }

        .product-action-btn {
            flex: 1;
            background: var(--white);
            color: var(--black);
            border: none;
            padding: 15px;
            font-size: 0.7rem;
            font-weight: 600;
            letter-spacing: 2px;
            text-transform: uppercase;
            cursor: pointer;
            transition: all 0.3s;
        }

        .product-action-btn:hover {
            background: var(--gold);
        }

        .product-action-btn.wishlist {
            flex: none;
            width: 50px;
            display: flex;
            align-items: center;
            justify-content: center;
        }

        .product-action-btn.wishlist svg {
            width: 18px;
            height: 18px;
        }

        .product-info {
            text-align: center;
        }

        .product-brand {
            color: var(--gray);
            font-size: 0.7rem;
            letter-spacing: 2px;
            text-transform: uppercase;
            margin-bottom: 8px;
        }

        .product-name {
            font-family: 'Cormorant Garamond', serif;
            font-size: 1.3rem;
            margin-bottom: 12px;
            font-weight: 500;
        }

        .product-price {
            display: flex;
            justify-content: center;
            align-items: center;
            gap: 15px;
        }

        .price-current {
            color: var(--gold);
            font-size: 1.1rem;
            font-weight: 600;
        }

        .price-old {
            color: var(--gray);
            font-size: 0.9rem;
            text-decoration: line-through;
        }

        /* Cart Sidebar */
        .cart-overlay {
            position: fixed;
            inset: 0;
            background: rgba(0,0,0,0.7);
            z-index: 2000;
            opacity: 0;
            visibility: hidden;
            transition: all 0.4s;
        }

        .cart-overlay.open {
            opacity: 1;
            visibility: visible;
        }

        .cart-sidebar {
            position: fixed;
            top: 0;
            right: 0;
            width: 480px;
            height: 100vh;
            background: var(--dark);
            z-index: 2001;
            transform: translateX(100%);
            transition: transform 0.5s cubic-bezier(0.4, 0, 0.2, 1);
            display: flex;
            flex-direction: column;
        }

        .cart-sidebar.open {
            transform: translateX(0);
        }

        .cart-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            padding: 30px 40px;
            border-bottom: 1px solid rgba(255,255,255,0.1);
        }

        .cart-title {
            font-family: 'Cormorant Garamond', serif;
            font-size: 1.8rem;
        }

        .cart-close {
            background: none;
            border: none;
            color: var(--gray);
            cursor: pointer;
            transition: color 0.3s;
        }

        .cart-close:hover {
            color: var(--white);
        }

        .cart-close svg {
            width: 24px;
            height: 24px;
        }

        .cart-items {
            flex: 1;
            overflow-y: auto;
            padding: 30px 40px;
        }

        .cart-item {
            display: flex;
            gap: 20px;
            padding: 25px 0;
            border-bottom: 1px solid rgba(255,255,255,0.1);
        }

        .cart-item-image {
            width: 100px;
            height: 130px;
            background: var(--darker);
            overflow: hidden;
            flex-shrink: 0;
        }

        .cart-item-image img {
            width: 100%;
            height: 100%;
            object-fit: cover;
        }

        .cart-item-details {
            flex: 1;
            display: flex;
            flex-direction: column;
        }

        .cart-item-brand {
            color: var(--gray);
            font-size: 0.7rem;
            letter-spacing: 2px;
            text-transform: uppercase;
            margin-bottom: 5px;
        }

        .cart-item-name {
            font-family: 'Cormorant Garamond', serif;
            font-size: 1.2rem;
            margin-bottom: 8px;
        }

        .cart-item-variant {
            color: var(--gray);
            font-size: 0.8rem;
            margin-bottom: 15px;
        }

        .cart-item-bottom {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-top: auto;
        }

        .cart-item-qty {
            display: flex;
            align-items: center;
            gap: 15px;
            border: 1px solid rgba(255,255,255,0.2);
        }

        .qty-btn {
            background: none;
            border: none;
            color: var(--gray);
            width: 35px;
            height: 35px;
            cursor: pointer;
            font-size: 1.2rem;
            transition: color 0.3s;
        }

        .qty-btn:hover {
            color: var(--gold);
        }

        .qty-value {
            font-size: 0.9rem;
            min-width: 20px;
            text-align: center;
        }

        .cart-item-price {
            color: var(--gold);
            font-size: 1rem;
            font-weight: 600;
        }

        .cart-item-remove {
            background: none;
            border: none;
            color: var(--gray);
            font-size: 0.7rem;
            letter-spacing: 1px;
            text-transform: uppercase;
            cursor: pointer;
            margin-top: 10px;
            transition: color 0.3s;
        }

        .cart-item-remove:hover {
            color: var(--error);
        }

        .cart-footer {
            padding: 30px 40px;
            border-top: 1px solid rgba(255,255,255,0.1);
            background: var(--darker);
        }

        .cart-subtotal {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 10px;
        }

        .cart-subtotal-label {
            color: var(--gray);
            font-size: 0.85rem;
        }

        .cart-subtotal-value {
            font-size: 1.1rem;
            font-weight: 600;
        }

        .cart-shipping {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 20px;
            padding-bottom: 20px;
            border-bottom: 1px solid rgba(255,255,255,0.1);
        }

        .cart-shipping-label {
            color: var(--gray);
            font-size: 0.85rem;
        }

        .cart-shipping-value {
            color: var(--success);
            font-size: 0.85rem;
            font-weight: 500;
        }

        .cart-total {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 30px;
        }

        .cart-total-label {
            font-size: 1rem;
            font-weight: 500;
        }

        .cart-total-value {
            font-family: 'Cormorant Garamond', serif;
            font-size: 1.8rem;
            color: var(--gold);
        }

        .cart-checkout {
            width: 100%;
            background: var(--gold);
            color: var(--black);
            border: none;
            padding: 20px;
            font-size: 0.8rem;
            font-weight: 600;
            letter-spacing: 3px;
            text-transform: uppercase;
            cursor: pointer;
            transition: all 0.3s;
        }

        .cart-checkout:hover {
            background: var(--gold-light);
        }

        .cart-continue {
            width: 100%;
            background: transparent;
            color: var(--gray);
            border: none;
            padding: 15px;
            font-size: 0.75rem;
            letter-spacing: 2px;
            text-transform: uppercase;
            cursor: pointer;
            margin-top: 15px;
            transition: color 0.3s;
        }

        .cart-continue:hover {
            color: var(--white);
        }

        /* Quick View Modal */
        .quickview-overlay {
            position: fixed;
            inset: 0;
            background: rgba(0,0,0,0.9);
            z-index: 3000;
            opacity: 0;
            visibility: hidden;
            transition: all 0.4s;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 40px;
        }

        .quickview-overlay.open {
            opacity: 1;
            visibility: visible;
        }

        .quickview-modal {
            background: var(--dark);
            max-width: 1100px;
            width: 100%;
            display: grid;
            grid-template-columns: 1fr 1fr;
            position: relative;
            transform: scale(0.9);
            opacity: 0;
            transition: all 0.4s 0.1s;
        }

        .quickview-overlay.open .quickview-modal {
            transform: scale(1);
            opacity: 1;
        }

        .quickview-close {
            position: absolute;
            top: 20px;
            right: 20px;
            background: none;
            border: none;
            color: var(--gray);
            cursor: pointer;
            z-index: 10;
            transition: color 0.3s;
        }

        .quickview-close:hover {
            color: var(--white);
        }

        .quickview-close svg {
            width: 28px;
            height: 28px;
        }

        .quickview-gallery {
            position: relative;
            background: var(--darker);
        }

        .quickview-main-image {
            width: 100%;
            height: 600px;
            object-fit: cover;
        }

        .quickview-thumbs {
            position: absolute;
            bottom: 20px;
            left: 20px;
            display: flex;
            gap: 10px;
        }

        .quickview-thumb {
            width: 60px;
            height: 80px;
            border: 2px solid transparent;
            cursor: pointer;
            opacity: 0.6;
            transition: all 0.3s;
        }

        .quickview-thumb.active,
        .quickview-thumb:hover {
            border-color: var(--gold);
            opacity: 1;
        }

        .quickview-thumb img {
            width: 100%;
            height: 100%;
            object-fit: cover;
        }

        .quickview-content {
            padding: 60px;
            display: flex;
            flex-direction: column;
        }

        .quickview-brand {
            color: var(--gold);
            font-size: 0.75rem;
            letter-spacing: 3px;
            text-transform: uppercase;
            margin-bottom: 15px;
        }

        .quickview-name {
            font-size: 2.5rem;
            margin-bottom: 20px;
            line-height: 1.2;
        }

        .quickview-price {
            display: flex;
            align-items: center;
            gap: 20px;
            margin-bottom: 30px;
        }

        .quickview-price-current {
            font-size: 1.8rem;
            color: var(--gold);
            font-weight: 600;
        }

        .quickview-price-old {
            font-size: 1.2rem;
            color: var(--gray);
            text-decoration: line-through;
        }

        .quickview-desc {
            color: var(--gray);
            font-size: 0.95rem;
            line-height: 1.8;
            margin-bottom: 35px;
        }

        .quickview-options {
            margin-bottom: 35px;
        }

        .option-label {
            font-size: 0.8rem;
            letter-spacing: 2px;
            text-transform: uppercase;
            margin-bottom: 15px;
            display: block;
        }

        .option-sizes {
            display: flex;
            gap: 10px;
        }

        .size-btn {
            width: 50px;
            height: 50px;
            background: transparent;
            border: 1px solid rgba(255,255,255,0.2);
            color: var(--gray);
            font-size: 0.85rem;
            cursor: pointer;
            transition: all 0.3s;
        }

        .size-btn:hover,
        .size-btn.active {
            border-color: var(--gold);
            color: var(--gold);
        }

        .size-btn.disabled {
            opacity: 0.3;
            cursor: not-allowed;
        }

        .option-colors {
            display: flex;
            gap: 15px;
            margin-top: 25px;
        }

        .color-btn {
            width: 35px;
            height: 35px;
            border-radius: 50%;
            border: 2px solid transparent;
            cursor: pointer;
            transition: all 0.3s;
            position: relative;
        }

        .color-btn.active::after {
            content: '';
            position: absolute;
            inset: -6px;
            border: 1px solid var(--gold);
            border-radius: 50%;
        }

        .quickview-actions {
            display: flex;
            gap: 15px;
            margin-top: auto;
        }

        .quickview-add {
            flex: 1;
            background: var(--gold);
            color: var(--black);
            border: none;
            padding: 20px;
            font-size: 0.8rem;
            font-weight: 600;
            letter-spacing: 3px;
            text-transform: uppercase;
            cursor: pointer;
            transition: all 0.3s;
        }

        .quickview-add:hover {
            background: var(--gold-light);
        }

        .quickview-wishlist {
            width: 60px;
            background: transparent;
            border: 1px solid rgba(255,255,255,0.2);
            color: var(--gray);
            cursor: pointer;
            display: flex;
            align-items: center;
            justify-content: center;
            transition: all 0.3s;
        }

        .quickview-wishlist:hover {
            border-color: var(--gold);
            color: var(--gold);
        }

        .quickview-wishlist svg {
            width: 22px;
            height: 22px;
        }

        /* Lookbook Section */
        .lookbook-section {
            padding: 150px 0;
            background: var(--dark);
        }

        .lookbook-header {
            text-align: center;
            margin-bottom: 80px;
            padding: 0 60px;
        }

        .lookbook-grid {
            display: grid;
            grid-template-columns: 1fr 2fr 1fr;
            grid-template-rows: 400px 400px;
            gap: 20px;
            padding: 0 60px;
        }

        .lookbook-item {
            position: relative;
            overflow: hidden;
            cursor: pointer;
        }

        .lookbook-item:first-child {
            grid-row: span 2;
        }

        .lookbook-item:nth-child(2) {
            grid-row: span 2;
        }

        .lookbook-item img {
            width: 100%;
            height: 100%;
            object-fit: cover;
            transition: transform 0.8s cubic-bezier(0.4, 0, 0.2, 1);
        }

        .lookbook-item:hover img {
            transform: scale(1.1);
        }

        .lookbook-overlay {
            position: absolute;
            inset: 0;
            background: linear-gradient(to top, rgba(0,0,0,0.7) 0%, transparent 50%);
            display: flex;
            flex-direction: column;
            justify-content: flex-end;
            padding: 40px;
            opacity: 0;
            transition: opacity 0.4s;
        }

        .lookbook-item:hover .lookbook-overlay {
            opacity: 1;
        }

        .lookbook-title {
            font-family: 'Cormorant Garamond', serif;
            font-size: 1.5rem;
            margin-bottom: 10px;
        }

        .lookbook-cta {
            color: var(--gold);
            font-size: 0.75rem;
            letter-spacing: 2px;
            text-transform: uppercase;
            display: flex;
            align-items: center;
            gap: 10px;
        }

        /* Newsletter Section */
        .newsletter-section {
            padding: 150px 60px;
            background: var(--black);
            text-align: center;
        }

        .newsletter-content {
            max-width: 600px;
            margin: 0 auto;
        }

        .newsletter-title {
            font-size: 3rem;
            margin-bottom: 20px;
        }

        .newsletter-desc {
            color: var(--gray);
            font-size: 1rem;
            line-height: 1.8;
            margin-bottom: 40px;
        }

        .newsletter-form {
            display: flex;
            gap: 0;
            max-width: 500px;
            margin: 0 auto;
        }

        .newsletter-input {
            flex: 1;
            background: transparent;
            border: 1px solid rgba(255,255,255,0.2);
            padding: 20px 25px;
            color: var(--white);
            font-size: 0.9rem;
            border-right: none;
        }

        .newsletter-input::placeholder {
            color: var(--gray);
        }

        .newsletter-input:focus {
            outline: none;
            border-color: var(--gold);
        }

        .newsletter-btn {
            background: var(--gold);
            color: var(--black);
            border: none;
            padding: 20px 40px;
            font-size: 0.8rem;
            font-weight: 600;
            letter-spacing: 2px;
            text-transform: uppercase;
            cursor: pointer;
            transition: background 0.3s;
        }

        .newsletter-btn:hover {
            background: var(--gold-light);
        }

        /* Footer */
        footer {
            background: var(--darker);
            padding: 100px 60px 50px;
        }

        .footer-grid {
            display: grid;
            grid-template-columns: 2fr repeat(3, 1fr);
            gap: 80px;
            margin-bottom: 80px;
        }

        .footer-brand {
            max-width: 350px;
        }

        .footer-brand .logo {
            display: block;
            margin-bottom: 25px;
        }

        .footer-brand p {
            color: var(--gray);
            font-size: 0.95rem;
            line-height: 1.8;
            margin-bottom: 30px;
        }

        .footer-social {
            display: flex;
            gap: 20px;
        }

        .footer-social a {
            width: 45px;
            height: 45px;
            border: 1px solid rgba(255,255,255,0.1);
            display: flex;
            align-items: center;
            justify-content: center;
            transition: all 0.3s;
        }

        .footer-social a:hover {
            border-color: var(--gold);
            background: var(--gold);
        }

        .footer-social svg {
            width: 18px;
            height: 18px;
            fill: var(--gray);
            transition: fill 0.3s;
        }

        .footer-social a:hover svg {
            fill: var(--black);
        }

        .footer-column h4 {
            font-family: 'Cormorant Garamond', serif;
            font-size: 1.3rem;
            margin-bottom: 30px;
        }

        .footer-column ul {
            list-style: none;
        }

        .footer-column ul li {
            margin-bottom: 15px;
        }

        .footer-column ul a {
            color: var(--gray);
            text-decoration: none;
            font-size: 0.9rem;
            transition: color 0.3s;
        }

        .footer-column ul a:hover {
            color: var(--gold);
        }

        .footer-bottom {
            display: flex;
            justify-content: space-between;
            align-items: center;
            padding-top: 50px;
            border-top: 1px solid rgba(255,255,255,0.1);
        }

        .footer-bottom p {
            color: var(--gray);
            font-size: 0.85rem;
        }

        .footer-bottom a {
            color: var(--gold);
            text-decoration: none;
        }

        .payment-methods {
            display: flex;
            gap: 15px;
        }

        .payment-method {
            width: 50px;
            height: 30px;
            background: rgba(255,255,255,0.1);
            border-radius: 4px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 0.7rem;
            color: var(--gray);
        }

        /* Portfolio Badge */
        .portfolio-badge {
            position: fixed;
            bottom: 30px;
            right: 30px;
            background: var(--gold);
            color: var(--black);
            padding: 15px 25px;
            font-size: 0.8rem;
            font-weight: 600;
            letter-spacing: 2px;
            text-transform: uppercase;
            text-decoration: none;
            z-index: 1000;
            display: flex;
            align-items: center;
            gap: 10px;
            transition: all 0.3s;
        }

        .portfolio-badge:hover {
            transform: translateY(-5px);
            box-shadow: 0 20px 40px rgba(201, 169, 98, 0.3);
        }

        /* Animations */
        .hero-content, .hero-image, .category-card, .product-card,
        .lookbook-item, .newsletter-content, .section-header {
            visibility: hidden;
        }

        /* Responsive */
        @media (max-width: 1200px) {
            .hero {
                grid-template-columns: 1fr;
            }
            .hero-image {
                display: none;
            }
            .categories-grid {
                grid-template-columns: repeat(2, 1fr);
            }
            .products-grid {
                grid-template-columns: repeat(3, 1fr);
            }
            .lookbook-grid {
                grid-template-columns: 1fr 1fr;
                grid-template-rows: auto;
            }
            .lookbook-item:first-child,
            .lookbook-item:nth-child(2) {
                grid-row: auto;
            }
        }

        @media (max-width: 1024px) {
            .navbar {
                padding: 20px 30px;
            }
            .nav-center {
                display: none;
            }
            .hero-content {
                padding: 120px 40px;
            }
            .categories-section,
            .products-section,
            .newsletter-section {
                padding: 100px 30px;
            }
            .lookbook-grid {
                padding: 0 30px;
            }
            .footer-grid {
                grid-template-columns: repeat(2, 1fr);
                gap: 50px;
            }
            .quickview-modal {
                grid-template-columns: 1fr;
                max-height: 90vh;
                overflow-y: auto;
            }
            .quickview-gallery {
                height: 400px;
            }
            .quickview-main-image {
                height: 100%;
            }
        }

        @media (max-width: 768px) {
            .navbar {
                padding: 15px 20px;
            }
            .logo {
                font-size: 1.5rem;
                letter-spacing: 4px;
            }
            .hero-content {
                padding: 100px 20px;
            }
            .hero h1 {
                font-size: 2.5rem;
            }
            .hero-desc {
                font-size: 1rem;
            }
            .hero-buttons {
                flex-direction: column;
            }
            .btn-gold, .btn-outline {
                text-align: center;
            }
            .categories-grid {
                grid-template-columns: 1fr;
            }
            .category-card {
                height: 350px;
            }
            .products-tabs {
                gap: 20px;
                flex-wrap: wrap;
            }
            .products-grid {
                grid-template-columns: repeat(2, 1fr);
                gap: 20px;
            }
            .lookbook-grid {
                grid-template-columns: 1fr;
            }
            .newsletter-form {
                flex-direction: column;
            }
            .newsletter-input {
                border-right: 1px solid rgba(255,255,255,0.2);
                border-bottom: none;
            }
            .footer-grid {
                grid-template-columns: 1fr;
                gap: 40px;
            }
            .footer-bottom {
                flex-direction: column;
                gap: 20px;
                text-align: center;
            }
            .cart-sidebar {
                width: 100%;
            }
            .quickview-content {
                padding: 40px 25px;
            }
            .portfolio-badge {
                bottom: 20px;
                right: 20px;
                padding: 12px 20px;
                font-size: 0.75rem;
            }
        }
    </style>
</head>
<body>
    <div class="cursor"></div>

    <!-- Navigation -->
    <nav class="navbar">
        <a href="{{ route('demo.ecommerce-mode') }}" class="logo">LUXE<span>.</span></a>
        <div class="nav-center">
            <a href="{{ route('demo.ecommerce-mode.catalogue') }}" class="nav-link">Femme</a>
            <a href="{{ route('demo.ecommerce-mode.catalogue') }}" class="nav-link">Homme</a>
            <a href="#categories" class="nav-link">Collections</a>
            <a href="{{ route('demo.ecommerce-mode.catalogue') }}" class="nav-link">Accessoires</a>
            <a href="{{ route('demo.ecommerce-mode.catalogue') }}" class="nav-link">Sale</a>
        </div>
        <div class="nav-right">
            <div class="nav-icon">
                <svg fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/></svg>
            </div>
            <div class="nav-icon">
                <svg fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"/></svg>
            </div>
            <div class="nav-icon" onclick="toggleCart()">
                <svg fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M16 11V7a4 4 0 00-8 0v4M5 9h14l1 12H4L5 9z"/></svg>
                <span class="cart-count">2</span>
            </div>
        </div>
    </nav>

    <!-- Hero Section -->
    <section class="hero">
        <div class="hero-content">
            <span class="hero-tag">Collection Printemps 2024</span>
            <h1>L'elegance <span>reinventee</span></h1>
            <p class="hero-desc">Decouvrez notre nouvelle collection qui marie l'artisanat traditionnel a l'innovation contemporaine. Des pieces intemporelles pour affirmer votre style.</p>
            <div class="hero-buttons">
                <a href="#products" class="btn-gold"><span>Explorer la collection</span></a>
                <a href="#lookbook" class="btn-outline">Voir le lookbook</a>
            </div>
        </div>
        <div class="hero-image">
            <img src="https://images.unsplash.com/photo-1483985988355-763728e1935b?w=1200" alt="Fashion Model">
        </div>
        <div class="hero-scroll">
            <div class="scroll-line"></div>
            Scroll
        </div>
    </section>

    <!-- Categories Section -->
    <section class="categories-section" id="categories">
        <div class="section-header">
            <div class="section-title-group">
                <span class="section-tag">Categories</span>
                <h2 class="section-title">Explorer par style</h2>
            </div>
            <a href="{{ route('demo.ecommerce-mode.catalogue') }}" class="section-link">
                Toutes les categories
                <svg fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 8l4 4m0 0l-4 4m4-4H3"/></svg>
            </a>
        </div>

        <div class="categories-grid">
            <div class="category-card">
                <img src="https://images.unsplash.com/photo-1591047139829-d91aecb6caea?w=600" alt="Manteaux">
                <div class="category-overlay">
                    <h3 class="category-name">Manteaux</h3>
                    <span class="category-count">124 articles</span>
                </div>
            </div>
            <div class="category-card">
                <img src="https://images.unsplash.com/photo-1594938298603-c8148c4dae35?w=600" alt="Robes">
                <div class="category-overlay">
                    <h3 class="category-name">Robes</h3>
                    <span class="category-count">89 articles</span>
                </div>
            </div>
            <div class="category-card">
                <img src="https://images.unsplash.com/photo-1584370848010-d7fe6bc767ec?w=600" alt="Accessoires">
                <div class="category-overlay">
                    <h3 class="category-name">Accessoires</h3>
                    <span class="category-count">256 articles</span>
                </div>
            </div>
            <div class="category-card">
                <img src="https://images.unsplash.com/photo-1542272604-787c3835535d?w=600" alt="Denim">
                <div class="category-overlay">
                    <h3 class="category-name">Denim</h3>
                    <span class="category-count">67 articles</span>
                </div>
            </div>
        </div>
    </section>

    <!-- Products Section -->
    <section class="products-section" id="products">
        <div class="section-header" style="padding: 0 0 0 0; margin-bottom: 60px;">
            <div class="section-title-group">
                <span class="section-tag">Nouveautes</span>
                <h2 class="section-title">Pieces selectionnees</h2>
            </div>
        </div>

        <div class="products-tabs">
            <button class="product-tab active">Tout</button>
            <button class="product-tab">Femme</button>
            <button class="product-tab">Homme</button>
            <button class="product-tab">Accessoires</button>
        </div>

        <div class="products-grid">
            <div class="product-card" onclick="openQuickView()">
                <div class="product-image">
                    <img src="https://images.unsplash.com/photo-1539109136881-3be0616acf4b?w=500" alt="Product">
                    <span class="product-badge new">New</span>
                    <div class="product-actions">
                        <button class="product-action-btn" onclick="event.stopPropagation(); addToCart()">Ajouter</button>
                        <button class="product-action-btn wishlist" onclick="event.stopPropagation()">
                            <svg fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M4.318 6.318a4.5 4.5 0 000 6.364L12 20.364l7.682-7.682a4.5 4.5 0 00-6.364-6.364L12 7.636l-1.318-1.318a4.5 4.5 0 00-6.364 0z"/></svg>
                        </button>
                    </div>
                </div>
                <div class="product-info">
                    <span class="product-brand">Luxe Studio</span>
                    <h3 class="product-name">Manteau en laine melangee</h3>
                    <div class="product-price">
                        <span class="price-current">495 EUR</span>
                    </div>
                </div>
            </div>

            <div class="product-card" onclick="openQuickView()">
                <div class="product-image">
                    <img src="https://images.unsplash.com/photo-1515886657613-9f3515b0c78f?w=500" alt="Product">
                    <div class="product-actions">
                        <button class="product-action-btn" onclick="event.stopPropagation(); addToCart()">Ajouter</button>
                        <button class="product-action-btn wishlist" onclick="event.stopPropagation()">
                            <svg fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M4.318 6.318a4.5 4.5 0 000 6.364L12 20.364l7.682-7.682a4.5 4.5 0 00-6.364-6.364L12 7.636l-1.318-1.318a4.5 4.5 0 00-6.364 0z"/></svg>
                        </button>
                    </div>
                </div>
                <div class="product-info">
                    <span class="product-brand">Maison Luxe</span>
                    <h3 class="product-name">Robe midi en soie</h3>
                    <div class="product-price">
                        <span class="price-current">320 EUR</span>
                    </div>
                </div>
            </div>

            <div class="product-card" onclick="openQuickView()">
                <div class="product-image">
                    <img src="https://images.unsplash.com/photo-1548036328-c9fa89d128fa?w=500" alt="Product">
                    <span class="product-badge sale">-30%</span>
                    <div class="product-actions">
                        <button class="product-action-btn" onclick="event.stopPropagation(); addToCart()">Ajouter</button>
                        <button class="product-action-btn wishlist" onclick="event.stopPropagation()">
                            <svg fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M4.318 6.318a4.5 4.5 0 000 6.364L12 20.364l7.682-7.682a4.5 4.5 0 00-6.364-6.364L12 7.636l-1.318-1.318a4.5 4.5 0 00-6.364 0z"/></svg>
                        </button>
                    </div>
                </div>
                <div class="product-info">
                    <span class="product-brand">Luxe Accessories</span>
                    <h3 class="product-name">Sac a main en cuir</h3>
                    <div class="product-price">
                        <span class="price-current">245 EUR</span>
                        <span class="price-old">350 EUR</span>
                    </div>
                </div>
            </div>

            <div class="product-card" onclick="openQuickView()">
                <div class="product-image">
                    <img src="https://images.unsplash.com/photo-1617137968427-85924c800a22?w=500" alt="Product">
                    <div class="product-actions">
                        <button class="product-action-btn" onclick="event.stopPropagation(); addToCart()">Ajouter</button>
                        <button class="product-action-btn wishlist" onclick="event.stopPropagation()">
                            <svg fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M4.318 6.318a4.5 4.5 0 000 6.364L12 20.364l7.682-7.682a4.5 4.5 0 00-6.364-6.364L12 7.636l-1.318-1.318a4.5 4.5 0 00-6.364 0z"/></svg>
                        </button>
                    </div>
                </div>
                <div class="product-info">
                    <span class="product-brand">Luxe Homme</span>
                    <h3 class="product-name">Costume sur mesure</h3>
                    <div class="product-price">
                        <span class="price-current">890 EUR</span>
                    </div>
                </div>
            </div>

            <div class="product-card" onclick="openQuickView()">
                <div class="product-image">
                    <img src="https://images.unsplash.com/photo-1551028719-00167b16eac5?w=500" alt="Product">
                    <span class="product-badge new">New</span>
                    <div class="product-actions">
                        <button class="product-action-btn" onclick="event.stopPropagation(); addToCart()">Ajouter</button>
                        <button class="product-action-btn wishlist" onclick="event.stopPropagation()">
                            <svg fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M4.318 6.318a4.5 4.5 0 000 6.364L12 20.364l7.682-7.682a4.5 4.5 0 00-6.364-6.364L12 7.636l-1.318-1.318a4.5 4.5 0 00-6.364 0z"/></svg>
                        </button>
                    </div>
                </div>
                <div class="product-info">
                    <span class="product-brand">Luxe Studio</span>
                    <h3 class="product-name">Veste en cuir vintage</h3>
                    <div class="product-price">
                        <span class="price-current">675 EUR</span>
                    </div>
                </div>
            </div>

            <div class="product-card" onclick="openQuickView()">
                <div class="product-image">
                    <img src="https://images.unsplash.com/photo-1595777457583-95e059d581b8?w=500" alt="Product">
                    <div class="product-actions">
                        <button class="product-action-btn" onclick="event.stopPropagation(); addToCart()">Ajouter</button>
                        <button class="product-action-btn wishlist" onclick="event.stopPropagation()">
                            <svg fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M4.318 6.318a4.5 4.5 0 000 6.364L12 20.364l7.682-7.682a4.5 4.5 0 00-6.364-6.364L12 7.636l-1.318-1.318a4.5 4.5 0 00-6.364 0z"/></svg>
                        </button>
                    </div>
                </div>
                <div class="product-info">
                    <span class="product-brand">Maison Luxe</span>
                    <h3 class="product-name">Robe de soiree brodee</h3>
                    <div class="product-price">
                        <span class="price-current">780 EUR</span>
                    </div>
                </div>
            </div>

            <div class="product-card" onclick="openQuickView()">
                <div class="product-image">
                    <img src="https://images.unsplash.com/photo-1523275335684-37898b6baf30?w=500" alt="Product">
                    <div class="product-actions">
                        <button class="product-action-btn" onclick="event.stopPropagation(); addToCart()">Ajouter</button>
                        <button class="product-action-btn wishlist" onclick="event.stopPropagation()">
                            <svg fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M4.318 6.318a4.5 4.5 0 000 6.364L12 20.364l7.682-7.682a4.5 4.5 0 00-6.364-6.364L12 7.636l-1.318-1.318a4.5 4.5 0 00-6.364 0z"/></svg>
                        </button>
                    </div>
                </div>
                <div class="product-info">
                    <span class="product-brand">Luxe Accessories</span>
                    <h3 class="product-name">Montre automatique</h3>
                    <div class="product-price">
                        <span class="price-current">1 250 EUR</span>
                    </div>
                </div>
            </div>

            <div class="product-card" onclick="openQuickView()">
                <div class="product-image">
                    <img src="https://images.unsplash.com/photo-1552374196-1ab2a1c593e8?w=500" alt="Product">
                    <span class="product-badge sale">-20%</span>
                    <div class="product-actions">
                        <button class="product-action-btn" onclick="event.stopPropagation(); addToCart()">Ajouter</button>
                        <button class="product-action-btn wishlist" onclick="event.stopPropagation()">
                            <svg fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M4.318 6.318a4.5 4.5 0 000 6.364L12 20.364l7.682-7.682a4.5 4.5 0 00-6.364-6.364L12 7.636l-1.318-1.318a4.5 4.5 0 00-6.364 0z"/></svg>
                        </button>
                    </div>
                </div>
                <div class="product-info">
                    <span class="product-brand">Luxe Homme</span>
                    <h3 class="product-name">Pull cachemire</h3>
                    <div class="product-price">
                        <span class="price-current">280 EUR</span>
                        <span class="price-old">350 EUR</span>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Lookbook Section -->
    <section class="lookbook-section" id="lookbook">
        <div class="lookbook-header">
            <span class="section-tag">Lookbook</span>
            <h2 class="section-title">Inspirations de la saison</h2>
        </div>

        <div class="lookbook-grid">
            <div class="lookbook-item">
                <img src="https://images.unsplash.com/photo-1509631179647-0177331693ae?w=800" alt="Lookbook">
                <div class="lookbook-overlay">
                    <h3 class="lookbook-title">Urban Elegance</h3>
                    <span class="lookbook-cta">
                        Decouvrir le look
                        <svg width="16" height="16" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 8l4 4m0 0l-4 4m4-4H3"/></svg>
                    </span>
                </div>
            </div>
            <div class="lookbook-item">
                <img src="https://images.unsplash.com/photo-1529139574466-a303027c1d8b?w=1200" alt="Lookbook">
                <div class="lookbook-overlay">
                    <h3 class="lookbook-title">Minimal Chic</h3>
                    <span class="lookbook-cta">
                        Decouvrir le look
                        <svg width="16" height="16" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 8l4 4m0 0l-4 4m4-4H3"/></svg>
                    </span>
                </div>
            </div>
            <div class="lookbook-item">
                <img src="https://images.unsplash.com/photo-1496747611176-843222e1e57c?w=600" alt="Lookbook">
                <div class="lookbook-overlay">
                    <h3 class="lookbook-title">Evening Glow</h3>
                    <span class="lookbook-cta">
                        Decouvrir le look
                        <svg width="16" height="16" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 8l4 4m0 0l-4 4m4-4H3"/></svg>
                    </span>
                </div>
            </div>
            <div class="lookbook-item">
                <img src="https://images.unsplash.com/photo-1507003211169-0a1dd7228f2d?w=600" alt="Lookbook">
                <div class="lookbook-overlay">
                    <h3 class="lookbook-title">Classic Tailoring</h3>
                    <span class="lookbook-cta">
                        Decouvrir le look
                        <svg width="16" height="16" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 8l4 4m0 0l-4 4m4-4H3"/></svg>
                    </span>
                </div>
            </div>
        </div>
    </section>

    <!-- Newsletter Section -->
    <section class="newsletter-section">
        <div class="newsletter-content">
            <span class="section-tag">Newsletter</span>
            <h2 class="newsletter-title">Restez connecte</h2>
            <p class="newsletter-desc">Inscrivez-vous pour recevoir nos dernieres collections, offres exclusives et invitations aux evenements prives.</p>
            <form class="newsletter-form" onsubmit="handleNewsletter(event)">
                <input type="email" class="newsletter-input" placeholder="Votre adresse email" required>
                <button type="submit" class="newsletter-btn">S'inscrire</button>
            </form>
        </div>
    </section>

    <!-- Footer -->
    <footer>
        <div class="footer-grid">
            <div class="footer-brand">
                <a href="{{ route('demo.ecommerce-mode') }}" class="logo">LUXE<span>.</span></a>
                <p>Depuis 1987, LUXE incarne l'elegance parisienne a travers des creations intemporelles. Chaque piece raconte une histoire d'artisanat et de passion.</p>
                <div class="footer-social">
                    <a href="#"><svg viewBox="0 0 24 24"><path d="M12 2.163c3.204 0 3.584.012 4.85.07 3.252.148 4.771 1.691 4.919 4.919.058 1.265.069 1.645.069 4.849 0 3.205-.012 3.584-.069 4.849-.149 3.225-1.664 4.771-4.919 4.919-1.266.058-1.644.07-4.85.07-3.204 0-3.584-.012-4.849-.07-3.26-.149-4.771-1.699-4.919-4.92-.058-1.265-.07-1.644-.07-4.849 0-3.204.013-3.583.07-4.849.149-3.227 1.664-4.771 4.919-4.919 1.266-.057 1.645-.069 4.849-.069zm0-2.163c-3.259 0-3.667.014-4.947.072-4.358.2-6.78 2.618-6.98 6.98-.059 1.281-.073 1.689-.073 4.948 0 3.259.014 3.668.072 4.948.2 4.358 2.618 6.78 6.98 6.98 1.281.058 1.689.072 4.948.072 3.259 0 3.668-.014 4.948-.072 4.354-.2 6.782-2.618 6.979-6.98.059-1.28.073-1.689.073-4.948 0-3.259-.014-3.667-.072-4.947-.196-4.354-2.617-6.78-6.979-6.98-1.281-.059-1.69-.073-4.949-.073z"/></svg></a>
                    <a href="#"><svg viewBox="0 0 24 24"><path d="M24 12.073c0-6.627-5.373-12-12-12s-12 5.373-12 12c0 5.99 4.388 10.954 10.125 11.854v-8.385H7.078v-3.47h3.047V9.43c0-3.007 1.792-4.669 4.533-4.669 1.312 0 2.686.235 2.686.235v2.953H15.83c-1.491 0-1.956.925-1.956 1.874v2.25h3.328l-.532 3.47h-2.796v8.385C19.612 23.027 24 18.062 24 12.073z"/></svg></a>
                    <a href="#"><svg viewBox="0 0 24 24"><path d="M8.29 20.251c7.547 0 11.675-6.253 11.675-11.675 0-.178 0-.355-.012-.53A8.348 8.348 0 0022 5.92a8.19 8.19 0 01-2.357.646 4.118 4.118 0 001.804-2.27 8.224 8.224 0 01-2.605.996 4.107 4.107 0 00-6.993 3.743 11.65 11.65 0 01-8.457-4.287 4.106 4.106 0 001.27 5.477A4.072 4.072 0 012.8 9.713v.052a4.105 4.105 0 003.292 4.022 4.095 4.095 0 01-1.853.07 4.108 4.108 0 003.834 2.85A8.233 8.233 0 012 18.407a11.616 11.616 0 006.29 1.84"/></svg></a>
                    <a href="#"><svg viewBox="0 0 24 24"><path d="M19.615 3.184c-3.604-.246-11.631-.245-15.23 0-3.897.266-4.356 2.62-4.385 8.816.029 6.185.484 8.549 4.385 8.816 3.6.245 11.626.246 15.23 0 3.897-.266 4.356-2.62 4.385-8.816-.029-6.185-.484-8.549-4.385-8.816zm-10.615 12.816v-8l8 3.993-8 4.007z"/></svg></a>
                </div>
            </div>
            <div class="footer-column">
                <h4>Boutique</h4>
                <ul>
                    <li><a href="#">Femme</a></li>
                    <li><a href="#">Homme</a></li>
                    <li><a href="#">Accessoires</a></li>
                    <li><a href="#">Nouveautes</a></li>
                    <li><a href="#">Soldes</a></li>
                </ul>
            </div>
            <div class="footer-column">
                <h4>Service Client</h4>
                <ul>
                    <li><a href="#">Contact</a></li>
                    <li><a href="#">Livraison</a></li>
                    <li><a href="#">Retours</a></li>
                    <li><a href="#">Guide des tailles</a></li>
                    <li><a href="#">FAQ</a></li>
                </ul>
            </div>
            <div class="footer-column">
                <h4>Maison Luxe</h4>
                <ul>
                    <li><a href="#">Notre histoire</a></li>
                    <li><a href="#">Savoir-faire</a></li>
                    <li><a href="#">Carrieres</a></li>
                    <li><a href="#">Nos boutiques</a></li>
                    <li><a href="#">Presse</a></li>
                </ul>
            </div>
        </div>
        <div class="footer-bottom">
            <p>&copy; 2024 LUXE. Tous droits reserves. Demo par <a href="{{ route('home') }}">Soufiane Simmou</a></p>
            <div class="payment-methods">
                <div class="payment-method">VISA</div>
                <div class="payment-method">MC</div>
                <div class="payment-method">AMEX</div>
                <div class="payment-method">PP</div>
            </div>
        </div>
    </footer>

    <!-- Cart Sidebar -->
    <div class="cart-overlay" onclick="toggleCart()"></div>
    <div class="cart-sidebar">
        <div class="cart-header">
            <h3 class="cart-title">Votre panier (2)</h3>
            <button class="cart-close" onclick="toggleCart()">
                <svg fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M6 18L18 6M6 6l12 12"/></svg>
            </button>
        </div>
        <div class="cart-items">
            <div class="cart-item">
                <div class="cart-item-image">
                    <img src="https://images.unsplash.com/photo-1539109136881-3be0616acf4b?w=200" alt="Product">
                </div>
                <div class="cart-item-details">
                    <span class="cart-item-brand">Luxe Studio</span>
                    <h4 class="cart-item-name">Manteau en laine melangee</h4>
                    <span class="cart-item-variant">Taille: M | Couleur: Noir</span>
                    <div class="cart-item-bottom">
                        <div class="cart-item-qty">
                            <button class="qty-btn">-</button>
                            <span class="qty-value">1</span>
                            <button class="qty-btn">+</button>
                        </div>
                        <span class="cart-item-price">495 EUR</span>
                    </div>
                    <button class="cart-item-remove">Supprimer</button>
                </div>
            </div>
            <div class="cart-item">
                <div class="cart-item-image">
                    <img src="https://images.unsplash.com/photo-1548036328-c9fa89d128fa?w=200" alt="Product">
                </div>
                <div class="cart-item-details">
                    <span class="cart-item-brand">Luxe Accessories</span>
                    <h4 class="cart-item-name">Sac a main en cuir</h4>
                    <span class="cart-item-variant">Couleur: Camel</span>
                    <div class="cart-item-bottom">
                        <div class="cart-item-qty">
                            <button class="qty-btn">-</button>
                            <span class="qty-value">1</span>
                            <button class="qty-btn">+</button>
                        </div>
                        <span class="cart-item-price">245 EUR</span>
                    </div>
                    <button class="cart-item-remove">Supprimer</button>
                </div>
            </div>
        </div>
        <div class="cart-footer">
            <div class="cart-subtotal">
                <span class="cart-subtotal-label">Sous-total</span>
                <span class="cart-subtotal-value">740 EUR</span>
            </div>
            <div class="cart-shipping">
                <span class="cart-shipping-label">Livraison</span>
                <span class="cart-shipping-value">Gratuite</span>
            </div>
            <div class="cart-total">
                <span class="cart-total-label">Total</span>
                <span class="cart-total-value">740 EUR</span>
            </div>
            <button class="cart-checkout">Passer la commande</button>
            <button class="cart-continue" onclick="toggleCart()">Continuer mes achats</button>
        </div>
    </div>

    <!-- Quick View Modal -->
    <div class="quickview-overlay" onclick="closeQuickView()">
        <div class="quickview-modal" onclick="event.stopPropagation()">
            <button class="quickview-close" onclick="closeQuickView()">
                <svg fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M6 18L18 6M6 6l12 12"/></svg>
            </button>
            <div class="quickview-gallery">
                <img class="quickview-main-image" src="https://images.unsplash.com/photo-1539109136881-3be0616acf4b?w=800" alt="Product">
                <div class="quickview-thumbs">
                    <div class="quickview-thumb active">
                        <img src="https://images.unsplash.com/photo-1539109136881-3be0616acf4b?w=200" alt="Thumb">
                    </div>
                    <div class="quickview-thumb">
                        <img src="https://images.unsplash.com/photo-1591047139829-d91aecb6caea?w=200" alt="Thumb">
                    </div>
                    <div class="quickview-thumb">
                        <img src="https://images.unsplash.com/photo-1551028719-00167b16eac5?w=200" alt="Thumb">
                    </div>
                </div>
            </div>
            <div class="quickview-content">
                <span class="quickview-brand">Luxe Studio</span>
                <h2 class="quickview-name">Manteau en laine melangee</h2>
                <div class="quickview-price">
                    <span class="quickview-price-current">495 EUR</span>
                </div>
                <p class="quickview-desc">Manteau elegant en laine melangee de haute qualite. Coupe droite moderne avec doublure en soie. Parfait pour les soirees fraiches et les occasions speciales.</p>
                <div class="quickview-options">
                    <span class="option-label">Taille</span>
                    <div class="option-sizes">
                        <button class="size-btn">XS</button>
                        <button class="size-btn">S</button>
                        <button class="size-btn active">M</button>
                        <button class="size-btn">L</button>
                        <button class="size-btn disabled">XL</button>
                    </div>
                    <span class="option-label" style="margin-top: 25px;">Couleur</span>
                    <div class="option-colors">
                        <button class="color-btn active" style="background: #1a1a1a;"></button>
                        <button class="color-btn" style="background: #8b7355;"></button>
                        <button class="color-btn" style="background: #4a4a4a;"></button>
                    </div>
                </div>
                <div class="quickview-actions">
                    <button class="quickview-add" onclick="addToCart(); closeQuickView();">Ajouter au panier</button>
                    <button class="quickview-wishlist">
                        <svg fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M4.318 6.318a4.5 4.5 0 000 6.364L12 20.364l7.682-7.682a4.5 4.5 0 00-6.364-6.364L12 7.636l-1.318-1.318a4.5 4.5 0 00-6.364 0z"/></svg>
                    </button>
                </div>
            </div>
        </div>
    </div>

    <!-- Portfolio Badge -->
    <a href="{{ route('projets') }}" class="portfolio-badge">
        <svg width="16" height="16" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"/></svg>
        Retour Portfolio
    </a>

    <script>
        gsap.registerPlugin(ScrollTrigger);

        // Custom cursor
        const cursor = document.querySelector('.cursor');
        document.addEventListener('mousemove', e => {
            cursor.style.left = e.clientX + 'px';
            cursor.style.top = e.clientY + 'px';
        });

        document.querySelectorAll('a, button, .product-card, .category-card').forEach(el => {
            el.addEventListener('mouseenter', () => cursor.classList.add('hover'));
            el.addEventListener('mouseleave', () => cursor.classList.remove('hover'));
        });

        // Nav scroll
        window.addEventListener('scroll', () => {
            document.querySelector('.navbar').classList.toggle('scrolled', window.scrollY > 50);
        });

        // Hero animations
        gsap.fromTo('.hero-content', { opacity: 0, x: -50, visibility: 'visible' }, { opacity: 1, x: 0, duration: 1.2, delay: 0.3 });
        gsap.fromTo('.hero-image', { opacity: 0, x: 50, visibility: 'visible' }, { opacity: 1, x: 0, duration: 1.2, delay: 0.5 });

        // Section animations
        gsap.utils.toArray('.section-header').forEach(header => {
            gsap.fromTo(header, { opacity: 0, y: 50, visibility: 'visible' }, {
                scrollTrigger: { trigger: header, start: 'top 80%' },
                opacity: 1, y: 0, duration: 1
            });
        });

        gsap.utils.toArray('.category-card').forEach((card, i) => {
            gsap.fromTo(card, { opacity: 0, y: 60, visibility: 'visible' }, {
                scrollTrigger: { trigger: card, start: 'top 85%' },
                opacity: 1, y: 0, duration: 0.8, delay: i * 0.1
            });
        });

        gsap.utils.toArray('.product-card').forEach((card, i) => {
            gsap.fromTo(card, { opacity: 0, y: 50, visibility: 'visible' }, {
                scrollTrigger: { trigger: card, start: 'top 90%' },
                opacity: 1, y: 0, duration: 0.6, delay: i * 0.05
            });
        });

        gsap.utils.toArray('.lookbook-item').forEach((item, i) => {
            gsap.fromTo(item, { opacity: 0, scale: 0.95, visibility: 'visible' }, {
                scrollTrigger: { trigger: item, start: 'top 85%' },
                opacity: 1, scale: 1, duration: 0.8, delay: i * 0.1
            });
        });

        gsap.fromTo('.newsletter-content', { opacity: 0, y: 50, visibility: 'visible' }, {
            scrollTrigger: { trigger: '.newsletter-content', start: 'top 80%' },
            opacity: 1, y: 0, duration: 1
        });

        // Cart toggle
        function toggleCart() {
            document.querySelector('.cart-overlay').classList.toggle('open');
            document.querySelector('.cart-sidebar').classList.toggle('open');
            document.body.style.overflow = document.querySelector('.cart-sidebar').classList.contains('open') ? 'hidden' : '';
        }

        // Quick view
        function openQuickView() {
            document.querySelector('.quickview-overlay').classList.add('open');
            document.body.style.overflow = 'hidden';
        }

        function closeQuickView() {
            document.querySelector('.quickview-overlay').classList.remove('open');
            document.body.style.overflow = '';
        }

        // Add to cart animation
        function addToCart() {
            const count = document.querySelector('.cart-count');
            const current = parseInt(count.textContent);
            count.textContent = current + 1;
            count.style.transform = 'scale(1.3)';
            setTimeout(() => count.style.transform = 'scale(1)', 200);
        }

        // Tab switching
        document.querySelectorAll('.product-tab').forEach(tab => {
            tab.addEventListener('click', () => {
                document.querySelectorAll('.product-tab').forEach(t => t.classList.remove('active'));
                tab.classList.add('active');
            });
        });

        // Size buttons
        document.querySelectorAll('.size-btn:not(.disabled)').forEach(btn => {
            btn.addEventListener('click', () => {
                document.querySelectorAll('.size-btn').forEach(b => b.classList.remove('active'));
                btn.classList.add('active');
            });
        });

        // Color buttons
        document.querySelectorAll('.color-btn').forEach(btn => {
            btn.addEventListener('click', () => {
                document.querySelectorAll('.color-btn').forEach(b => b.classList.remove('active'));
                btn.classList.add('active');
            });
        });

        // Newsletter
        function handleNewsletter(e) {
            e.preventDefault();
            const btn = e.target.querySelector('.newsletter-btn');
            btn.textContent = 'Merci !';
            btn.style.background = '#4ade80';
            setTimeout(() => {
                btn.textContent = "S'inscrire";
                btn.style.background = '';
                e.target.reset();
            }, 2000);
        }

        // Smooth scroll
        document.querySelectorAll('a[href^="#"]').forEach(anchor => {
            anchor.addEventListener('click', function(e) {
                e.preventDefault();
                const target = document.querySelector(this.getAttribute('href'));
                if (target) target.scrollIntoView({ behavior: 'smooth', block: 'start' });
            });
        });
    </script>
</body>
</html>
