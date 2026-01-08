<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Panier | LUXE Studio</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link href="https://fonts.googleapis.com/css2?family=Cormorant+Garamond:wght@400;500;600;700&family=Montserrat:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <script src="https://cdnjs.cloudflare.com/ajax/libs/gsap/3.12.2/gsap.min.js"></script>
    <style>
        * { margin: 0; padding: 0; box-sizing: border-box; }
        :root { --black: #0a0a0a; --dark: #141414; --gold: #c9a962; --gold-light: #e0c78a; --white: #ffffff; --gray: #888888; --success: #10b981; --danger: #ef4444; }
        body { font-family: 'Montserrat', sans-serif; background: var(--black); color: var(--white); min-height: 100vh; }

        .navbar { position: fixed; top: 0; left: 0; right: 0; z-index: 100; padding: 20px 60px; display: flex; justify-content: space-between; align-items: center; background: rgba(10,10,10,0.95); backdrop-filter: blur(20px); border-bottom: 1px solid rgba(201,169,98,0.1); }
        .logo { font-family: 'Cormorant Garamond', serif; font-size: 1.8rem; font-weight: 600; color: var(--white); text-decoration: none; letter-spacing: 4px; }
        .logo span { color: var(--gold); }
        .nav-menu { display: flex; gap: 40px; list-style: none; }
        .nav-menu a { color: #ccc; text-decoration: none; font-size: 0.85rem; font-weight: 500; letter-spacing: 1px; text-transform: uppercase; }
        .nav-menu a:hover { color: var(--gold); }

        .main { padding: 120px 60px 80px; max-width: 1400px; margin: 0 auto; }

        .page-title { font-family: 'Cormorant Garamond', serif; font-size: 2.5rem; margin-bottom: 48px; text-align: center; }

        .cart-layout { display: grid; grid-template-columns: 1fr 400px; gap: 48px; }

        .cart-items { background: var(--dark); padding: 32px; }

        .cart-header { display: grid; grid-template-columns: 2fr 1fr 1fr 1fr 40px; gap: 20px; padding-bottom: 20px; border-bottom: 1px solid rgba(255,255,255,0.1); font-size: 0.75rem; text-transform: uppercase; letter-spacing: 1px; color: var(--gray); }

        .cart-item { display: grid; grid-template-columns: 2fr 1fr 1fr 1fr 40px; gap: 20px; align-items: center; padding: 24px 0; border-bottom: 1px solid rgba(255,255,255,0.1); }

        .item-product { display: flex; gap: 20px; }
        .item-image { width: 100px; height: 130px; background: var(--black); flex-shrink: 0; }
        .item-image img { width: 100%; height: 100%; object-fit: cover; }
        .item-info h3 { font-size: 1rem; font-weight: 500; margin-bottom: 8px; }
        .item-details { font-size: 0.85rem; color: var(--gray); margin-bottom: 8px; }
        .item-stock { font-size: 0.8rem; color: var(--success); display: flex; align-items: center; gap: 6px; }
        .item-stock .dot { width: 6px; height: 6px; background: var(--success); border-radius: 50%; }

        .item-price { font-size: 1rem; }
        .item-price .old { color: var(--gray); text-decoration: line-through; font-size: 0.85rem; display: block; margin-bottom: 4px; }

        .quantity-control { display: flex; border: 1px solid rgba(255,255,255,0.2); width: fit-content; }
        .qty-btn { width: 36px; height: 36px; background: transparent; border: none; color: var(--white); cursor: pointer; }
        .qty-btn:hover { color: var(--gold); }
        .qty-value { width: 48px; display: flex; align-items: center; justify-content: center; font-size: 0.9rem; border-left: 1px solid rgba(255,255,255,0.2); border-right: 1px solid rgba(255,255,255,0.2); }

        .item-total { font-size: 1rem; font-weight: 600; }

        .item-remove { background: transparent; border: none; color: var(--gray); cursor: pointer; padding: 8px; }
        .item-remove:hover { color: var(--danger); }

        .cart-actions { display: flex; justify-content: space-between; align-items: center; margin-top: 24px; padding-top: 24px; }
        .continue-link { color: var(--gray); text-decoration: none; font-size: 0.9rem; display: flex; align-items: center; gap: 8px; }
        .continue-link:hover { color: var(--gold); }
        .clear-cart { background: transparent; border: 1px solid rgba(255,255,255,0.2); color: var(--white); padding: 12px 24px; font-size: 0.85rem; cursor: pointer; }
        .clear-cart:hover { border-color: var(--danger); color: var(--danger); }

        .cart-summary { background: var(--dark); padding: 32px; height: fit-content; position: sticky; top: 120px; }
        .summary-title { font-family: 'Cormorant Garamond', serif; font-size: 1.5rem; margin-bottom: 24px; padding-bottom: 16px; border-bottom: 1px solid rgba(255,255,255,0.1); }

        .summary-row { display: flex; justify-content: space-between; margin-bottom: 16px; font-size: 0.95rem; }
        .summary-row.total { font-size: 1.2rem; font-weight: 600; padding-top: 16px; margin-top: 16px; border-top: 1px solid rgba(255,255,255,0.1); }

        .promo-code { margin: 24px 0; }
        .promo-input { display: flex; gap: 12px; }
        .promo-input input { flex: 1; padding: 14px 16px; background: transparent; border: 1px solid rgba(255,255,255,0.2); color: var(--white); font-size: 0.9rem; }
        .promo-input input::placeholder { color: var(--gray); }
        .promo-input button { padding: 14px 20px; background: transparent; border: 1px solid var(--gold); color: var(--gold); font-size: 0.85rem; font-weight: 600; cursor: pointer; }
        .promo-input button:hover { background: var(--gold); color: var(--black); }
        .promo-success { margin-top: 12px; color: var(--success); font-size: 0.85rem; display: none; }
        .promo-success.active { display: flex; align-items: center; gap: 8px; }

        .checkout-btn { width: 100%; padding: 18px; background: var(--gold); border: none; color: var(--black); font-size: 0.95rem; font-weight: 600; letter-spacing: 2px; text-transform: uppercase; cursor: pointer; margin-top: 24px; text-decoration: none; display: block; text-align: center; }
        .checkout-btn:hover { background: var(--gold-light); }

        .payment-methods { display: flex; justify-content: center; gap: 16px; margin-top: 24px; padding-top: 24px; border-top: 1px solid rgba(255,255,255,0.1); }
        .payment-icon { width: 48px; height: 30px; background: var(--white); border-radius: 4px; display: flex; align-items: center; justify-content: center; font-size: 0.7rem; color: var(--black); font-weight: 700; }

        .trust-badges { display: grid; grid-template-columns: repeat(2, 1fr); gap: 16px; margin-top: 24px; }
        .trust-badge { display: flex; align-items: center; gap: 10px; font-size: 0.8rem; color: var(--gray); }
        .trust-badge svg { color: var(--gold); flex-shrink: 0; }

        .empty-cart { text-align: center; padding: 80px 0; }
        .empty-cart svg { color: var(--gray); margin-bottom: 24px; }
        .empty-cart h2 { font-family: 'Cormorant Garamond', serif; font-size: 2rem; margin-bottom: 16px; }
        .empty-cart p { color: var(--gray); margin-bottom: 32px; }
        .shop-btn { display: inline-block; padding: 16px 40px; background: var(--gold); color: var(--black); text-decoration: none; font-weight: 600; letter-spacing: 1px; text-transform: uppercase; }

        @media (max-width: 1024px) { .cart-layout { grid-template-columns: 1fr; } .cart-summary { position: static; } }
        @media (max-width: 768px) { .main { padding: 120px 24px 60px; } .navbar { padding: 16px 24px; } .nav-menu { display: none; } .cart-header { display: none; } .cart-item { grid-template-columns: 1fr; gap: 16px; } .item-product { flex-direction: column; } }
    </style>
</head>
<body>
    <nav class="navbar">
        <a href="{{ route('demo.ecommerce-mode') }}" class="logo">LUXE<span>.</span></a>
        <ul class="nav-menu">
            <li><a href="{{ route('demo.ecommerce-mode') }}">Accueil</a></li>
            <li><a href="{{ route('demo.ecommerce-mode.catalogue') }}">Catalogue</a></li>
            <li><a href="#">Collections</a></li>
        </ul>
    </nav>

    <main class="main">
        <h1 class="page-title">Mon Panier</h1>

        <div class="cart-layout">
            <div class="cart-items">
                <div class="cart-header">
                    <span>Produit</span>
                    <span>Prix</span>
                    <span>Quantité</span>
                    <span>Total</span>
                    <span></span>
                </div>

                <div class="cart-item" id="item1">
                    <div class="item-product">
                        <div class="item-image"><img src="https://images.unsplash.com/photo-1595777457583-95e059d581b8?w=150&h=200&fit=crop" alt=""></div>
                        <div class="item-info">
                            <h3>Robe Élégante Soirée</h3>
                            <div class="item-details">Taille: S | Couleur: Noir</div>
                            <div class="item-stock"><span class="dot"></span> En stock</div>
                        </div>
                    </div>
                    <div class="item-price">€249.00</div>
                    <div class="quantity-control">
                        <button class="qty-btn" onclick="updateQty('item1', -1)">−</button>
                        <span class="qty-value" id="qty-item1">1</span>
                        <button class="qty-btn" onclick="updateQty('item1', 1)">+</button>
                    </div>
                    <div class="item-total" id="total-item1">€249.00</div>
                    <button class="item-remove" onclick="removeItem('item1')">
                        <svg fill="none" stroke="currentColor" viewBox="0 0 24 24" width="20" height="20"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/></svg>
                    </button>
                </div>

                <div class="cart-item" id="item2">
                    <div class="item-product">
                        <div class="item-image"><img src="https://images.unsplash.com/photo-1515372039744-b8f02a3ae446?w=150&h=200&fit=crop" alt=""></div>
                        <div class="item-info">
                            <h3>Robe Midi Fleurie</h3>
                            <div class="item-details">Taille: M | Couleur: Beige</div>
                            <div class="item-stock"><span class="dot"></span> En stock</div>
                        </div>
                    </div>
                    <div class="item-price"><span class="old">€199.00</span>€139.00</div>
                    <div class="quantity-control">
                        <button class="qty-btn" onclick="updateQty('item2', -1)">−</button>
                        <span class="qty-value" id="qty-item2">1</span>
                        <button class="qty-btn" onclick="updateQty('item2', 1)">+</button>
                    </div>
                    <div class="item-total" id="total-item2">€139.00</div>
                    <button class="item-remove" onclick="removeItem('item2')">
                        <svg fill="none" stroke="currentColor" viewBox="0 0 24 24" width="20" height="20"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/></svg>
                    </button>
                </div>

                <div class="cart-item" id="item3">
                    <div class="item-product">
                        <div class="item-image"><img src="https://images.unsplash.com/photo-1539008835657-9e8e9680c956?w=150&h=200&fit=crop" alt=""></div>
                        <div class="item-info">
                            <h3>Robe Cocktail Noire</h3>
                            <div class="item-details">Taille: S | Couleur: Noir</div>
                            <div class="item-stock"><span class="dot"></span> En stock</div>
                        </div>
                    </div>
                    <div class="item-price">€329.00</div>
                    <div class="quantity-control">
                        <button class="qty-btn" onclick="updateQty('item3', -1)">−</button>
                        <span class="qty-value" id="qty-item3">1</span>
                        <button class="qty-btn" onclick="updateQty('item3', 1)">+</button>
                    </div>
                    <div class="item-total" id="total-item3">€329.00</div>
                    <button class="item-remove" onclick="removeItem('item3')">
                        <svg fill="none" stroke="currentColor" viewBox="0 0 24 24" width="20" height="20"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/></svg>
                    </button>
                </div>

                <div class="cart-actions">
                    <a href="{{ route('demo.ecommerce-mode.catalogue') }}" class="continue-link">
                        <svg fill="none" stroke="currentColor" viewBox="0 0 24 24" width="18" height="18"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"/></svg>
                        Continuer mes achats
                    </a>
                    <button class="clear-cart" onclick="clearCart()">Vider le panier</button>
                </div>
            </div>

            <div class="cart-summary">
                <h2 class="summary-title">Récapitulatif</h2>
                <div class="summary-row">
                    <span>Sous-total</span>
                    <span id="subtotal">€717.00</span>
                </div>
                <div class="summary-row">
                    <span>Livraison</span>
                    <span style="color: var(--success)">Gratuite</span>
                </div>
                <div class="summary-row" id="discount-row" style="display: none;">
                    <span>Réduction (LUXE15)</span>
                    <span style="color: var(--success)" id="discount-amount">-€107.55</span>
                </div>
                <div class="summary-row total">
                    <span>Total</span>
                    <span id="grand-total">€717.00</span>
                </div>

                <div class="promo-code">
                    <div class="promo-input">
                        <input type="text" id="promoInput" placeholder="Code promo">
                        <button onclick="applyPromo()">Appliquer</button>
                    </div>
                    <div class="promo-success" id="promoSuccess">
                        <svg fill="none" stroke="currentColor" viewBox="0 0 24 24" width="16" height="16"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/></svg>
                        Code LUXE15 appliqué: -15%
                    </div>
                </div>

                <a href="{{ route('demo.ecommerce-mode.checkout') }}" class="checkout-btn">Passer la commande</a>

                <div class="payment-methods">
                    <div class="payment-icon">VISA</div>
                    <div class="payment-icon">MC</div>
                    <div class="payment-icon">AMEX</div>
                    <div class="payment-icon">PP</div>
                </div>

                <div class="trust-badges">
                    <div class="trust-badge">
                        <svg fill="none" stroke="currentColor" viewBox="0 0 24 24" width="18" height="18"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z"/></svg>
                        Paiement sécurisé
                    </div>
                    <div class="trust-badge">
                        <svg fill="none" stroke="currentColor" viewBox="0 0 24 24" width="18" height="18"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 4v5h.582m15.356 2A8.001 8.001 0 004.582 9m0 0H9m11 11v-5h-.581m0 0a8.003 8.003 0 01-15.357-2m15.357 2H15"/></svg>
                        Retours 30 jours
                    </div>
                    <div class="trust-badge">
                        <svg fill="none" stroke="currentColor" viewBox="0 0 24 24" width="18" height="18"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 8h14M5 8a2 2 0 110-4h14a2 2 0 110 4M5 8v10a2 2 0 002 2h10a2 2 0 002-2V8"/></svg>
                        Livraison gratuite
                    </div>
                    <div class="trust-badge">
                        <svg fill="none" stroke="currentColor" viewBox="0 0 24 24" width="18" height="18"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z"/></svg>
                        Qualité garantie
                    </div>
                </div>
            </div>
        </div>
    </main>

    <script>
        const prices = { item1: 249, item2: 139, item3: 329 };
        let quantities = { item1: 1, item2: 1, item3: 1 };
        let discountApplied = false;

        function updateQty(itemId, delta) {
            quantities[itemId] = Math.max(1, quantities[itemId] + delta);
            document.getElementById('qty-' + itemId).textContent = quantities[itemId];
            document.getElementById('total-' + itemId).textContent = '€' + (prices[itemId] * quantities[itemId]).toFixed(2);
            updateTotals();
        }

        function removeItem(itemId) {
            gsap.to('#' + itemId, { x: -50, opacity: 0, height: 0, padding: 0, duration: 0.4, onComplete: () => {
                document.getElementById(itemId).remove();
                delete quantities[itemId];
                delete prices[itemId];
                updateTotals();
            }});
        }

        function clearCart() {
            document.querySelectorAll('.cart-item').forEach(item => {
                gsap.to(item, { x: -50, opacity: 0, duration: 0.3, stagger: 0.1, onComplete: () => item.remove() });
            });
            setTimeout(() => {
                document.getElementById('subtotal').textContent = '€0.00';
                document.getElementById('grand-total').textContent = '€0.00';
            }, 500);
        }

        function updateTotals() {
            let subtotal = 0;
            for (let id in quantities) {
                subtotal += prices[id] * quantities[id];
            }
            document.getElementById('subtotal').textContent = '€' + subtotal.toFixed(2);

            let total = subtotal;
            if (discountApplied) {
                const discount = subtotal * 0.15;
                document.getElementById('discount-amount').textContent = '-€' + discount.toFixed(2);
                total = subtotal - discount;
            }
            document.getElementById('grand-total').textContent = '€' + total.toFixed(2);
        }

        function applyPromo() {
            const code = document.getElementById('promoInput').value.toUpperCase();
            if (code === 'LUXE15' && !discountApplied) {
                discountApplied = true;
                document.getElementById('discount-row').style.display = 'flex';
                document.getElementById('promoSuccess').classList.add('active');
                updateTotals();
                gsap.from('#discount-row', { opacity: 0, y: -10, duration: 0.3 });
            }
        }

        gsap.from('.cart-item', { x: -30, opacity: 0, duration: 0.5, stagger: 0.1, ease: 'power2.out' });
        gsap.from('.cart-summary', { x: 30, opacity: 0, duration: 0.6, delay: 0.3, ease: 'power2.out' });
    </script>
</body>
</html>
