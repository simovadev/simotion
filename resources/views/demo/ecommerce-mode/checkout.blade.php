<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Checkout | LUXE Studio</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link href="https://fonts.googleapis.com/css2?family=Cormorant+Garamond:wght@400;500;600;700&family=Montserrat:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <script src="https://cdnjs.cloudflare.com/ajax/libs/gsap/3.12.2/gsap.min.js"></script>
    <style>
        * { margin: 0; padding: 0; box-sizing: border-box; }
        :root { --black: #0a0a0a; --dark: #141414; --gold: #c9a962; --gold-light: #e0c78a; --white: #ffffff; --gray: #888888; --success: #10b981; }
        body { font-family: 'Montserrat', sans-serif; background: var(--black); color: var(--white); min-height: 100vh; }

        .checkout-header { padding: 24px 60px; border-bottom: 1px solid rgba(255,255,255,0.1); display: flex; justify-content: space-between; align-items: center; }
        .logo { font-family: 'Cormorant Garamond', serif; font-size: 1.8rem; font-weight: 600; color: var(--white); text-decoration: none; letter-spacing: 4px; }
        .logo span { color: var(--gold); }
        .secure-badge { display: flex; align-items: center; gap: 8px; color: var(--gray); font-size: 0.85rem; }
        .secure-badge svg { color: var(--success); }

        .checkout-layout { display: grid; grid-template-columns: 1fr 450px; min-height: calc(100vh - 80px); }

        .checkout-main { padding: 48px 60px; }
        .checkout-sidebar { background: var(--dark); padding: 48px 40px; border-left: 1px solid rgba(255,255,255,0.1); }

        .steps { display: flex; gap: 48px; margin-bottom: 48px; }
        .step { display: flex; align-items: center; gap: 12px; color: var(--gray); }
        .step.active { color: var(--white); }
        .step.completed { color: var(--success); }
        .step-number { width: 32px; height: 32px; border-radius: 50%; border: 1px solid currentColor; display: flex; align-items: center; justify-content: center; font-size: 0.85rem; font-weight: 600; }
        .step.active .step-number { background: var(--gold); border-color: var(--gold); color: var(--black); }
        .step.completed .step-number { background: var(--success); border-color: var(--success); color: var(--white); }
        .step-text { font-size: 0.9rem; }

        .section-title { font-family: 'Cormorant Garamond', serif; font-size: 1.5rem; margin-bottom: 24px; }

        .checkout-section { margin-bottom: 40px; }

        .form-row { display: grid; grid-template-columns: 1fr 1fr; gap: 20px; margin-bottom: 20px; }
        .form-row.full { grid-template-columns: 1fr; }

        .form-group { display: flex; flex-direction: column; gap: 8px; }
        .form-group label { font-size: 0.8rem; text-transform: uppercase; letter-spacing: 1px; color: var(--gray); }
        .form-group input, .form-group select { padding: 16px; background: transparent; border: 1px solid rgba(255,255,255,0.2); color: var(--white); font-size: 0.95rem; font-family: inherit; transition: border-color 0.3s; }
        .form-group input:focus, .form-group select:focus { outline: none; border-color: var(--gold); }
        .form-group input::placeholder { color: var(--gray); }
        .form-group select { cursor: pointer; }
        .form-group select option { background: var(--dark); }

        .shipping-options { display: flex; flex-direction: column; gap: 16px; }
        .shipping-option { display: flex; align-items: center; gap: 16px; padding: 20px; border: 1px solid rgba(255,255,255,0.2); cursor: pointer; transition: all 0.3s; }
        .shipping-option:hover { border-color: var(--gold); }
        .shipping-option.selected { border-color: var(--gold); background: rgba(201,169,98,0.05); }
        .shipping-radio { width: 20px; height: 20px; border-radius: 50%; border: 2px solid var(--gray); position: relative; }
        .shipping-option.selected .shipping-radio { border-color: var(--gold); }
        .shipping-option.selected .shipping-radio::after { content: ''; position: absolute; top: 50%; left: 50%; transform: translate(-50%, -50%); width: 10px; height: 10px; background: var(--gold); border-radius: 50%; }
        .shipping-info { flex: 1; }
        .shipping-info h4 { font-size: 0.95rem; margin-bottom: 4px; }
        .shipping-info span { font-size: 0.85rem; color: var(--gray); }
        .shipping-price { font-weight: 600; }
        .shipping-price.free { color: var(--success); }

        .payment-methods { display: flex; flex-direction: column; gap: 16px; }
        .payment-method { display: flex; align-items: center; gap: 16px; padding: 20px; border: 1px solid rgba(255,255,255,0.2); cursor: pointer; transition: all 0.3s; }
        .payment-method:hover { border-color: var(--gold); }
        .payment-method.selected { border-color: var(--gold); background: rgba(201,169,98,0.05); }
        .payment-icons { display: flex; gap: 8px; }
        .payment-icon { width: 40px; height: 26px; background: var(--white); border-radius: 4px; display: flex; align-items: center; justify-content: center; font-size: 0.6rem; font-weight: 700; color: var(--black); }

        .card-details { margin-top: 24px; padding-top: 24px; border-top: 1px solid rgba(255,255,255,0.1); display: none; }
        .card-details.active { display: block; }
        .card-input-row { display: grid; grid-template-columns: 1fr 100px 100px; gap: 16px; }

        .place-order-btn { width: 100%; padding: 20px; background: var(--gold); border: none; color: var(--black); font-size: 1rem; font-weight: 600; letter-spacing: 2px; text-transform: uppercase; cursor: pointer; margin-top: 32px; transition: all 0.3s; }
        .place-order-btn:hover { background: var(--gold-light); }

        .back-link { display: flex; align-items: center; gap: 8px; color: var(--gray); text-decoration: none; font-size: 0.9rem; margin-top: 24px; }
        .back-link:hover { color: var(--gold); }

        /* Sidebar */
        .sidebar-title { font-family: 'Cormorant Garamond', serif; font-size: 1.3rem; margin-bottom: 24px; padding-bottom: 16px; border-bottom: 1px solid rgba(255,255,255,0.1); }

        .order-items { margin-bottom: 24px; }
        .order-item { display: flex; gap: 16px; padding: 16px 0; border-bottom: 1px solid rgba(255,255,255,0.05); }
        .order-item:last-child { border-bottom: none; }
        .order-image { width: 70px; height: 90px; background: var(--black); position: relative; }
        .order-image img { width: 100%; height: 100%; object-fit: cover; }
        .order-qty { position: absolute; top: -8px; right: -8px; width: 22px; height: 22px; background: var(--gold); border-radius: 50%; display: flex; align-items: center; justify-content: center; font-size: 0.7rem; font-weight: 700; color: var(--black); }
        .order-info { flex: 1; }
        .order-name { font-size: 0.9rem; margin-bottom: 4px; }
        .order-details { font-size: 0.8rem; color: var(--gray); }
        .order-price { font-weight: 600; font-size: 0.95rem; }

        .summary-row { display: flex; justify-content: space-between; margin-bottom: 12px; font-size: 0.9rem; }
        .summary-row.discount { color: var(--success); }
        .summary-row.total { font-size: 1.2rem; font-weight: 600; padding-top: 16px; margin-top: 16px; border-top: 1px solid rgba(255,255,255,0.1); }

        /* Success Modal */
        .success-modal { position: fixed; inset: 0; background: rgba(0,0,0,0.95); display: flex; align-items: center; justify-content: center; z-index: 1000; opacity: 0; visibility: hidden; transition: all 0.3s; }
        .success-modal.active { opacity: 1; visibility: visible; }
        .success-content { text-align: center; max-width: 500px; padding: 60px; }
        .success-icon { width: 80px; height: 80px; background: var(--success); border-radius: 50%; display: flex; align-items: center; justify-content: center; margin: 0 auto 32px; }
        .success-icon svg { width: 40px; height: 40px; color: var(--white); }
        .success-content h2 { font-family: 'Cormorant Garamond', serif; font-size: 2.5rem; margin-bottom: 16px; }
        .success-content p { color: var(--gray); font-size: 1rem; line-height: 1.7; margin-bottom: 32px; }
        .order-number { background: var(--dark); padding: 16px 32px; display: inline-block; margin-bottom: 32px; }
        .order-number span { color: var(--gray); font-size: 0.85rem; display: block; margin-bottom: 8px; }
        .order-number strong { font-size: 1.2rem; letter-spacing: 2px; }
        .success-btn { display: inline-block; padding: 16px 40px; background: var(--gold); color: var(--black); text-decoration: none; font-weight: 600; letter-spacing: 1px; text-transform: uppercase; }

        @media (max-width: 1024px) { .checkout-layout { grid-template-columns: 1fr; } .checkout-sidebar { order: -1; border-left: none; border-bottom: 1px solid rgba(255,255,255,0.1); } }
        @media (max-width: 768px) { .checkout-header, .checkout-main, .checkout-sidebar { padding: 24px; } .steps { flex-wrap: wrap; gap: 16px; } .form-row { grid-template-columns: 1fr; } .card-input-row { grid-template-columns: 1fr; } }
    </style>
</head>
<body>
    <header class="checkout-header">
        <a href="{{ route('demo.ecommerce-mode') }}" class="logo">LUXE<span>.</span></a>
        <div class="secure-badge">
            <svg fill="none" stroke="currentColor" viewBox="0 0 24 24" width="18" height="18"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z"/></svg>
            Paiement sécurisé SSL
        </div>
    </header>

    <div class="checkout-layout">
        <main class="checkout-main">
            <div class="steps">
                <div class="step completed">
                    <div class="step-number">✓</div>
                    <span class="step-text">Panier</span>
                </div>
                <div class="step active">
                    <div class="step-number">2</div>
                    <span class="step-text">Informations</span>
                </div>
                <div class="step">
                    <div class="step-number">3</div>
                    <span class="step-text">Confirmation</span>
                </div>
            </div>

            <form id="checkoutForm" onsubmit="processOrder(event)">
                <div class="checkout-section">
                    <h2 class="section-title">Informations de contact</h2>
                    <div class="form-row">
                        <div class="form-group">
                            <label>Prénom</label>
                            <input type="text" placeholder="Marie" required>
                        </div>
                        <div class="form-group">
                            <label>Nom</label>
                            <input type="text" placeholder="Dupont" required>
                        </div>
                    </div>
                    <div class="form-row">
                        <div class="form-group">
                            <label>Email</label>
                            <input type="email" placeholder="marie@exemple.com" required>
                        </div>
                        <div class="form-group">
                            <label>Téléphone</label>
                            <input type="tel" placeholder="+33 6 12 34 56 78" required>
                        </div>
                    </div>
                </div>

                <div class="checkout-section">
                    <h2 class="section-title">Adresse de livraison</h2>
                    <div class="form-row full">
                        <div class="form-group">
                            <label>Adresse</label>
                            <input type="text" placeholder="123 Rue de la Paix" required>
                        </div>
                    </div>
                    <div class="form-row">
                        <div class="form-group">
                            <label>Ville</label>
                            <input type="text" placeholder="Paris" required>
                        </div>
                        <div class="form-group">
                            <label>Code postal</label>
                            <input type="text" placeholder="75001" required>
                        </div>
                    </div>
                    <div class="form-row full">
                        <div class="form-group">
                            <label>Pays</label>
                            <select required>
                                <option value="FR" selected>France</option>
                                <option value="BE">Belgique</option>
                                <option value="CH">Suisse</option>
                                <option value="LU">Luxembourg</option>
                            </select>
                        </div>
                    </div>
                </div>

                <div class="checkout-section">
                    <h2 class="section-title">Mode de livraison</h2>
                    <div class="shipping-options">
                        <div class="shipping-option selected" onclick="selectShipping(this)">
                            <div class="shipping-radio"></div>
                            <div class="shipping-info">
                                <h4>Livraison Standard</h4>
                                <span>3-5 jours ouvrés</span>
                            </div>
                            <div class="shipping-price free">Gratuit</div>
                        </div>
                        <div class="shipping-option" onclick="selectShipping(this)">
                            <div class="shipping-radio"></div>
                            <div class="shipping-info">
                                <h4>Livraison Express</h4>
                                <span>1-2 jours ouvrés</span>
                            </div>
                            <div class="shipping-price">€9.90</div>
                        </div>
                        <div class="shipping-option" onclick="selectShipping(this)">
                            <div class="shipping-radio"></div>
                            <div class="shipping-info">
                                <h4>Retrait en boutique</h4>
                                <span>Disponible sous 24h</span>
                            </div>
                            <div class="shipping-price free">Gratuit</div>
                        </div>
                    </div>
                </div>

                <div class="checkout-section">
                    <h2 class="section-title">Paiement</h2>
                    <div class="payment-methods">
                        <div class="payment-method selected" onclick="selectPayment(this, 'card')">
                            <div class="shipping-radio"></div>
                            <div class="shipping-info">
                                <h4>Carte bancaire</h4>
                            </div>
                            <div class="payment-icons">
                                <div class="payment-icon">VISA</div>
                                <div class="payment-icon">MC</div>
                                <div class="payment-icon">AMEX</div>
                            </div>
                        </div>
                        <div class="payment-method" onclick="selectPayment(this, 'paypal')">
                            <div class="shipping-radio"></div>
                            <div class="shipping-info">
                                <h4>PayPal</h4>
                            </div>
                            <div class="payment-icons">
                                <div class="payment-icon" style="width: 60px;">PayPal</div>
                            </div>
                        </div>
                    </div>

                    <div class="card-details active" id="cardDetails">
                        <div class="form-row full">
                            <div class="form-group">
                                <label>Numéro de carte</label>
                                <input type="text" placeholder="1234 5678 9012 3456" id="cardNumber" oninput="formatCard(this)">
                            </div>
                        </div>
                        <div class="card-input-row">
                            <div class="form-group">
                                <label>Nom sur la carte</label>
                                <input type="text" placeholder="MARIE DUPONT" style="text-transform: uppercase;">
                            </div>
                            <div class="form-group">
                                <label>Expiration</label>
                                <input type="text" placeholder="MM/AA" maxlength="5" oninput="formatExpiry(this)">
                            </div>
                            <div class="form-group">
                                <label>CVV</label>
                                <input type="text" placeholder="123" maxlength="4">
                            </div>
                        </div>
                    </div>
                </div>

                <button type="submit" class="place-order-btn">Confirmer la commande • €609.45</button>

                <a href="{{ route('demo.ecommerce-mode.panier') }}" class="back-link">
                    <svg fill="none" stroke="currentColor" viewBox="0 0 24 24" width="18" height="18"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"/></svg>
                    Retour au panier
                </a>
            </form>
        </main>

        <aside class="checkout-sidebar">
            <h3 class="sidebar-title">Votre commande</h3>

            <div class="order-items">
                <div class="order-item">
                    <div class="order-image">
                        <img src="https://images.unsplash.com/photo-1595777457583-95e059d581b8?w=100&h=130&fit=crop" alt="">
                        <span class="order-qty">1</span>
                    </div>
                    <div class="order-info">
                        <div class="order-name">Robe Élégante Soirée</div>
                        <div class="order-details">Taille: S | Noir</div>
                    </div>
                    <div class="order-price">€249.00</div>
                </div>
                <div class="order-item">
                    <div class="order-image">
                        <img src="https://images.unsplash.com/photo-1515372039744-b8f02a3ae446?w=100&h=130&fit=crop" alt="">
                        <span class="order-qty">1</span>
                    </div>
                    <div class="order-info">
                        <div class="order-name">Robe Midi Fleurie</div>
                        <div class="order-details">Taille: M | Beige</div>
                    </div>
                    <div class="order-price">€139.00</div>
                </div>
                <div class="order-item">
                    <div class="order-image">
                        <img src="https://images.unsplash.com/photo-1539008835657-9e8e9680c956?w=100&h=130&fit=crop" alt="">
                        <span class="order-qty">1</span>
                    </div>
                    <div class="order-info">
                        <div class="order-name">Robe Cocktail Noire</div>
                        <div class="order-details">Taille: S | Noir</div>
                    </div>
                    <div class="order-price">€329.00</div>
                </div>
            </div>

            <div class="summary-row">
                <span>Sous-total</span>
                <span>€717.00</span>
            </div>
            <div class="summary-row discount">
                <span>Réduction (LUXE15)</span>
                <span>-€107.55</span>
            </div>
            <div class="summary-row">
                <span>Livraison</span>
                <span style="color: var(--success)">Gratuite</span>
            </div>
            <div class="summary-row total">
                <span>Total</span>
                <span>€609.45</span>
            </div>
        </aside>
    </div>

    <!-- Success Modal -->
    <div class="success-modal" id="successModal">
        <div class="success-content">
            <div class="success-icon">
                <svg fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/></svg>
            </div>
            <h2>Commande confirmée!</h2>
            <p>Merci pour votre achat. Vous recevrez un email de confirmation avec les détails de votre commande.</p>
            <div class="order-number">
                <span>Numéro de commande</span>
                <strong>#LXS-2026-8742</strong>
            </div>
            <a href="{{ route('demo.ecommerce-mode') }}" class="success-btn">Retour à la boutique</a>
        </div>
    </div>

    <script>
        function selectShipping(option) {
            document.querySelectorAll('.shipping-option').forEach(o => o.classList.remove('selected'));
            option.classList.add('selected');
        }

        function selectPayment(method, type) {
            document.querySelectorAll('.payment-method').forEach(m => m.classList.remove('selected'));
            method.classList.add('selected');
            document.getElementById('cardDetails').classList.toggle('active', type === 'card');
        }

        function formatCard(input) {
            let value = input.value.replace(/\D/g, '');
            value = value.replace(/(.{4})/g, '$1 ').trim();
            input.value = value.substring(0, 19);
        }

        function formatExpiry(input) {
            let value = input.value.replace(/\D/g, '');
            if (value.length >= 2) value = value.substring(0, 2) + '/' + value.substring(2);
            input.value = value;
        }

        function processOrder(e) {
            e.preventDefault();
            document.getElementById('successModal').classList.add('active');
            gsap.from('.success-content', { scale: 0.8, opacity: 0, duration: 0.5, ease: 'back.out(1.7)' });
        }

        gsap.from('.checkout-section', { y: 30, opacity: 0, duration: 0.6, stagger: 0.15, ease: 'power2.out' });
        gsap.from('.order-item', { x: 20, opacity: 0, duration: 0.4, stagger: 0.1, delay: 0.3, ease: 'power2.out' });
    </script>
</body>
</html>
