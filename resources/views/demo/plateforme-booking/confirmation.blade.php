<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Confirmation - Zenith Spa & Wellness</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link href="https://fonts.googleapis.com/css2?family=Cormorant+Garamond:wght@400;500;600;700&family=Montserrat:wght@300;400;500;600&display=swap" rel="stylesheet">
    <script src="https://cdnjs.cloudflare.com/ajax/libs/gsap/3.12.2/gsap.min.js"></script>
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        :root {
            --sage: #87A878;
            --sage-dark: #6B8F5E;
            --cream: #F8F6F0;
            --sand: #E8E4DC;
            --charcoal: #2C2C2C;
            --warm-white: #FDFCFA;
        }

        body {
            font-family: 'Montserrat', sans-serif;
            background: var(--warm-white);
            color: var(--charcoal);
            min-height: 100vh;
        }

        /* Header */
        .header {
            position: fixed;
            top: 0;
            left: 0;
            right: 0;
            z-index: 100;
            padding: 20px 60px;
            display: flex;
            justify-content: space-between;
            align-items: center;
            background: rgba(253, 252, 250, 0.95);
            backdrop-filter: blur(20px);
            border-bottom: 1px solid var(--sand);
        }

        .logo {
            font-family: 'Cormorant Garamond', serif;
            font-size: 28px;
            font-weight: 600;
            color: var(--charcoal);
            text-decoration: none;
            letter-spacing: 2px;
        }

        .nav {
            display: flex;
            gap: 40px;
        }

        .nav a {
            text-decoration: none;
            color: var(--charcoal);
            font-size: 13px;
            font-weight: 500;
            letter-spacing: 1px;
            text-transform: uppercase;
            transition: color 0.3s ease;
        }

        .nav a:hover, .nav a.active {
            color: var(--sage);
        }

        /* Main Container */
        .main-container {
            padding: 140px 60px 80px;
            max-width: 900px;
            margin: 0 auto;
        }

        /* Success Animation */
        .success-icon {
            width: 120px;
            height: 120px;
            margin: 0 auto 40px;
            position: relative;
        }

        .success-circle {
            width: 120px;
            height: 120px;
            border-radius: 50%;
            background: linear-gradient(135deg, var(--sage), var(--sage-dark));
            display: flex;
            align-items: center;
            justify-content: center;
            box-shadow: 0 20px 60px rgba(135, 168, 120, 0.3);
        }

        .success-circle svg {
            width: 50px;
            height: 50px;
            stroke: white;
            stroke-width: 3;
            fill: none;
            stroke-linecap: round;
            stroke-linejoin: round;
        }

        .success-circle svg path {
            stroke-dasharray: 100;
            stroke-dashoffset: 100;
        }

        /* Confetti */
        .confetti-container {
            position: fixed;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            pointer-events: none;
            overflow: hidden;
            z-index: 50;
        }

        .confetti {
            position: absolute;
            width: 10px;
            height: 10px;
            opacity: 0;
        }

        /* Title */
        .confirmation-title {
            font-family: 'Cormorant Garamond', serif;
            font-size: 42px;
            font-weight: 600;
            text-align: center;
            margin-bottom: 16px;
            color: var(--charcoal);
        }

        .confirmation-subtitle {
            text-align: center;
            color: #666;
            font-size: 16px;
            margin-bottom: 50px;
            font-weight: 300;
        }

        /* Booking Card */
        .booking-card {
            background: white;
            border-radius: 20px;
            box-shadow: 0 10px 60px rgba(0,0,0,0.08);
            overflow: hidden;
            margin-bottom: 40px;
        }

        .booking-header {
            background: linear-gradient(135deg, var(--sage), var(--sage-dark));
            padding: 30px 40px;
            color: white;
            display: flex;
            justify-content: space-between;
            align-items: center;
        }

        .booking-number {
            font-size: 13px;
            font-weight: 500;
            letter-spacing: 1px;
            text-transform: uppercase;
            opacity: 0.9;
        }

        .booking-number span {
            font-family: 'Cormorant Garamond', serif;
            font-size: 24px;
            display: block;
            margin-top: 5px;
            letter-spacing: 3px;
        }

        .booking-status {
            background: rgba(255,255,255,0.2);
            padding: 10px 20px;
            border-radius: 50px;
            font-size: 12px;
            font-weight: 600;
            letter-spacing: 1px;
            text-transform: uppercase;
            display: flex;
            align-items: center;
            gap: 8px;
        }

        .status-dot {
            width: 8px;
            height: 8px;
            background: #90EE90;
            border-radius: 50%;
            animation: pulse 2s infinite;
        }

        @keyframes pulse {
            0%, 100% { opacity: 1; }
            50% { opacity: 0.5; }
        }

        .booking-body {
            padding: 40px;
        }

        .booking-grid {
            display: grid;
            grid-template-columns: repeat(2, 1fr);
            gap: 30px;
        }

        .booking-item {
            padding: 20px;
            background: var(--cream);
            border-radius: 12px;
        }

        .booking-item-label {
            font-size: 11px;
            font-weight: 600;
            letter-spacing: 1.5px;
            text-transform: uppercase;
            color: var(--sage-dark);
            margin-bottom: 8px;
        }

        .booking-item-value {
            font-family: 'Cormorant Garamond', serif;
            font-size: 22px;
            font-weight: 600;
            color: var(--charcoal);
        }

        .booking-item-sub {
            font-size: 13px;
            color: #888;
            margin-top: 4px;
        }

        .booking-divider {
            height: 1px;
            background: var(--sand);
            margin: 30px 0;
        }

        .booking-total {
            display: flex;
            justify-content: space-between;
            align-items: center;
            padding: 20px;
            background: var(--cream);
            border-radius: 12px;
        }

        .total-label {
            font-size: 14px;
            font-weight: 500;
            color: #666;
        }

        .total-amount {
            font-family: 'Cormorant Garamond', serif;
            font-size: 32px;
            font-weight: 700;
            color: var(--sage-dark);
        }

        /* Info Cards */
        .info-grid {
            display: grid;
            grid-template-columns: repeat(3, 1fr);
            gap: 20px;
            margin-bottom: 40px;
        }

        .info-card {
            background: white;
            border-radius: 16px;
            padding: 30px;
            text-align: center;
            box-shadow: 0 5px 30px rgba(0,0,0,0.05);
            transition: transform 0.3s ease;
        }

        .info-card:hover {
            transform: translateY(-5px);
        }

        .info-card-icon {
            width: 50px;
            height: 50px;
            margin: 0 auto 16px;
            background: var(--cream);
            border-radius: 12px;
            display: flex;
            align-items: center;
            justify-content: center;
        }

        .info-card-icon svg {
            width: 24px;
            height: 24px;
            stroke: var(--sage);
        }

        .info-card-title {
            font-weight: 600;
            font-size: 14px;
            margin-bottom: 8px;
        }

        .info-card-text {
            font-size: 13px;
            color: #888;
            line-height: 1.6;
        }

        /* Actions */
        .actions {
            display: flex;
            gap: 16px;
            justify-content: center;
            margin-bottom: 60px;
        }

        .btn {
            padding: 16px 32px;
            border-radius: 50px;
            font-size: 13px;
            font-weight: 600;
            letter-spacing: 1px;
            text-transform: uppercase;
            cursor: pointer;
            transition: all 0.3s ease;
            text-decoration: none;
            display: inline-flex;
            align-items: center;
            gap: 10px;
            border: none;
        }

        .btn-primary {
            background: linear-gradient(135deg, var(--sage), var(--sage-dark));
            color: white;
        }

        .btn-primary:hover {
            transform: translateY(-2px);
            box-shadow: 0 10px 30px rgba(135, 168, 120, 0.4);
        }

        .btn-secondary {
            background: white;
            color: var(--charcoal);
            border: 2px solid var(--sand);
        }

        .btn-secondary:hover {
            border-color: var(--sage);
            color: var(--sage);
        }

        .btn svg {
            width: 18px;
            height: 18px;
        }

        /* Calendar Add Section */
        .calendar-section {
            background: linear-gradient(135deg, var(--cream), var(--sand));
            border-radius: 20px;
            padding: 50px;
            text-align: center;
        }

        .calendar-title {
            font-family: 'Cormorant Garamond', serif;
            font-size: 28px;
            font-weight: 600;
            margin-bottom: 12px;
        }

        .calendar-text {
            color: #666;
            margin-bottom: 30px;
            font-size: 15px;
        }

        .calendar-buttons {
            display: flex;
            gap: 12px;
            justify-content: center;
            flex-wrap: wrap;
        }

        .calendar-btn {
            padding: 12px 24px;
            background: white;
            border: 1px solid var(--sand);
            border-radius: 8px;
            font-size: 13px;
            font-weight: 500;
            cursor: pointer;
            transition: all 0.3s ease;
            display: flex;
            align-items: center;
            gap: 8px;
        }

        .calendar-btn:hover {
            border-color: var(--sage);
            background: var(--warm-white);
        }

        .calendar-btn img {
            width: 20px;
            height: 20px;
        }

        /* QR Code Modal */
        .qr-modal {
            position: fixed;
            inset: 0;
            background: rgba(0,0,0,0.6);
            display: flex;
            align-items: center;
            justify-content: center;
            z-index: 200;
            opacity: 0;
            visibility: hidden;
            transition: all 0.3s ease;
        }

        .qr-modal.active {
            opacity: 1;
            visibility: visible;
        }

        .qr-content {
            background: white;
            border-radius: 24px;
            padding: 50px;
            text-align: center;
            max-width: 400px;
            transform: scale(0.9);
            transition: transform 0.3s ease;
        }

        .qr-modal.active .qr-content {
            transform: scale(1);
        }

        .qr-code {
            width: 200px;
            height: 200px;
            background: var(--cream);
            margin: 0 auto 24px;
            border-radius: 16px;
            display: flex;
            align-items: center;
            justify-content: center;
            position: relative;
            overflow: hidden;
        }

        .qr-code::before {
            content: '';
            position: absolute;
            inset: 20px;
            background:
                linear-gradient(90deg, var(--charcoal) 2px, transparent 2px) 0 0 / 20px 20px,
                linear-gradient(var(--charcoal) 2px, transparent 2px) 0 0 / 20px 20px;
        }

        .qr-code::after {
            content: '';
            position: absolute;
            width: 40px;
            height: 40px;
            background: var(--sage);
            border-radius: 8px;
        }

        .qr-title {
            font-family: 'Cormorant Garamond', serif;
            font-size: 24px;
            font-weight: 600;
            margin-bottom: 8px;
        }

        .qr-text {
            color: #888;
            font-size: 14px;
            margin-bottom: 24px;
        }

        .qr-close {
            padding: 12px 30px;
            background: var(--cream);
            border: none;
            border-radius: 50px;
            font-size: 13px;
            font-weight: 600;
            cursor: pointer;
            transition: background 0.3s ease;
        }

        .qr-close:hover {
            background: var(--sand);
        }

        /* Toast Notification */
        .toast {
            position: fixed;
            bottom: 30px;
            right: 30px;
            background: var(--charcoal);
            color: white;
            padding: 16px 24px;
            border-radius: 12px;
            display: flex;
            align-items: center;
            gap: 12px;
            box-shadow: 0 10px 40px rgba(0,0,0,0.2);
            transform: translateY(100px);
            opacity: 0;
            transition: all 0.4s ease;
            z-index: 300;
        }

        .toast.show {
            transform: translateY(0);
            opacity: 1;
        }

        .toast svg {
            width: 20px;
            height: 20px;
            stroke: var(--sage);
        }

        /* Responsive */
        @media (max-width: 768px) {
            .header {
                padding: 15px 20px;
            }

            .nav {
                display: none;
            }

            .main-container {
                padding: 120px 20px 60px;
            }

            .confirmation-title {
                font-size: 32px;
            }

            .booking-grid {
                grid-template-columns: 1fr;
            }

            .info-grid {
                grid-template-columns: 1fr;
            }

            .actions {
                flex-direction: column;
            }

            .btn {
                width: 100%;
                justify-content: center;
            }

            .calendar-section {
                padding: 30px 20px;
            }

            .calendar-buttons {
                flex-direction: column;
            }
        }
    </style>
</head>
<body>
    <!-- Confetti Container -->
    <div class="confetti-container" id="confetti"></div>

    <!-- Header -->
    <header class="header">
        <a href="{{ route('plateforme-booking') }}" class="logo">ZENITH</a>
        <nav class="nav">
            <a href="{{ route('plateforme-booking') }}">Accueil</a>
            <a href="{{ route('plateforme-booking.services') }}">Services</a>
            <a href="{{ route('plateforme-booking.reservation') }}">Réserver</a>
            <a href="#" class="active">Confirmation</a>
        </nav>
    </header>

    <!-- Main Content -->
    <main class="main-container">
        <!-- Success Icon -->
        <div class="success-icon">
            <div class="success-circle">
                <svg viewBox="0 0 24 24">
                    <path d="M20 6L9 17l-5-5" class="check-path"/>
                </svg>
            </div>
        </div>

        <!-- Title -->
        <h1 class="confirmation-title">Réservation Confirmée</h1>
        <p class="confirmation-subtitle">Un email de confirmation a été envoyé à marie.dupont@email.com</p>

        <!-- Booking Card -->
        <div class="booking-card">
            <div class="booking-header">
                <div class="booking-number">
                    Numéro de réservation
                    <span>#ZEN-2024-8472</span>
                </div>
                <div class="booking-status">
                    <span class="status-dot"></span>
                    Confirmée
                </div>
            </div>
            <div class="booking-body">
                <div class="booking-grid">
                    <div class="booking-item">
                        <div class="booking-item-label">Service</div>
                        <div class="booking-item-value">Massage Signature</div>
                        <div class="booking-item-sub">Durée : 90 minutes</div>
                    </div>
                    <div class="booking-item">
                        <div class="booking-item-label">Date & Heure</div>
                        <div class="booking-item-value">15 Janvier 2024</div>
                        <div class="booking-item-sub">14:30 - 16:00</div>
                    </div>
                    <div class="booking-item">
                        <div class="booking-item-label">Praticien</div>
                        <div class="booking-item-value">Sophie Martin</div>
                        <div class="booking-item-sub">Spécialiste bien-être</div>
                    </div>
                    <div class="booking-item">
                        <div class="booking-item-label">Client</div>
                        <div class="booking-item-value">Marie Dupont</div>
                        <div class="booking-item-sub">+33 6 12 34 56 78</div>
                    </div>
                </div>

                <div class="booking-divider"></div>

                <div class="booking-total">
                    <span class="total-label">Total payé</span>
                    <span class="total-amount">145 €</span>
                </div>
            </div>
        </div>

        <!-- Info Cards -->
        <div class="info-grid">
            <div class="info-card">
                <div class="info-card-icon">
                    <svg fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"/>
                    </svg>
                </div>
                <h4 class="info-card-title">Arrivez 15 min avant</h4>
                <p class="info-card-text">Pour profiter de nos installations et vous détendre avant votre soin.</p>
            </div>
            <div class="info-card">
                <div class="info-card-icon">
                    <svg fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M3 10h18M7 15h1m4 0h1m-7 4h12a3 3 0 003-3V8a3 3 0 00-3-3H6a3 3 0 00-3 3v8a3 3 0 003 3z"/>
                    </svg>
                </div>
                <h4 class="info-card-title">Annulation gratuite</h4>
                <p class="info-card-text">Jusqu'à 24h avant votre rendez-vous, remboursement intégral.</p>
            </div>
            <div class="info-card">
                <div class="info-card-icon">
                    <svg fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z"/>
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z"/>
                    </svg>
                </div>
                <h4 class="info-card-title">Parking gratuit</h4>
                <p class="info-card-text">Places réservées à nos clients dans le parking souterrain.</p>
            </div>
        </div>

        <!-- Action Buttons -->
        <div class="actions">
            <button class="btn btn-primary" onclick="showQRCode()">
                <svg fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v1m6 11h2m-6 0h-2v4m0-11v3m0 0h.01M12 12h4.01M16 20h2M4 12h2m14 0h2M6.343 6.343l-.707-.707m12.728 12.728l-.707-.707m0-11.314l.707-.707M6.343 17.657l-.707.707"/>
                </svg>
                Voir QR Code
            </button>
            <button class="btn btn-secondary" onclick="downloadPDF()">
                <svg fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 10v6m0 0l-3-3m3 3l3-3m2 8H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/>
                </svg>
                Télécharger PDF
            </button>
        </div>

        <!-- Calendar Section -->
        <div class="calendar-section">
            <h3 class="calendar-title">Ajouter à votre calendrier</h3>
            <p class="calendar-text">Ne manquez pas votre rendez-vous bien-être</p>
            <div class="calendar-buttons">
                <button class="calendar-btn" onclick="addToCalendar('google')">
                    <svg width="20" height="20" viewBox="0 0 24 24" fill="none">
                        <path d="M22.56 12.25c0-.78-.07-1.53-.2-2.25H12v4.26h5.92c-.26 1.37-1.04 2.53-2.21 3.31v2.77h3.57c2.08-1.92 3.28-4.74 3.28-8.09z" fill="#4285F4"/>
                        <path d="M12 23c2.97 0 5.46-.98 7.28-2.66l-3.57-2.77c-.98.66-2.23 1.06-3.71 1.06-2.86 0-5.29-1.93-6.16-4.53H2.18v2.84C3.99 20.53 7.7 23 12 23z" fill="#34A853"/>
                        <path d="M5.84 14.09c-.22-.66-.35-1.36-.35-2.09s.13-1.43.35-2.09V7.07H2.18C1.43 8.55 1 10.22 1 12s.43 3.45 1.18 4.93l2.85-2.22.81-.62z" fill="#FBBC05"/>
                        <path d="M12 5.38c1.62 0 3.06.56 4.21 1.64l3.15-3.15C17.45 2.09 14.97 1 12 1 7.7 1 3.99 3.47 2.18 7.07l3.66 2.84c.87-2.6 3.3-4.53 6.16-4.53z" fill="#EA4335"/>
                    </svg>
                    Google Calendar
                </button>
                <button class="calendar-btn" onclick="addToCalendar('apple')">
                    <svg width="20" height="20" viewBox="0 0 24 24" fill="currentColor">
                        <path d="M18.71 19.5c-.83 1.24-1.71 2.45-3.05 2.47-1.34.03-1.77-.79-3.29-.79-1.53 0-2 .77-3.27.82-1.31.05-2.3-1.32-3.14-2.53C4.25 17 2.94 12.45 4.7 9.39c.87-1.52 2.43-2.48 4.12-2.51 1.28-.02 2.5.87 3.29.87.78 0 2.26-1.07 3.81-.91.65.03 2.47.26 3.64 1.98-.09.06-2.17 1.28-2.15 3.81.03 3.02 2.65 4.03 2.68 4.04-.03.07-.42 1.44-1.38 2.83M13 3.5c.73-.83 1.94-1.46 2.94-1.5.13 1.17-.34 2.35-1.04 3.19-.69.85-1.83 1.51-2.95 1.42-.15-1.15.41-2.35 1.05-3.11z"/>
                    </svg>
                    Apple Calendar
                </button>
                <button class="calendar-btn" onclick="addToCalendar('outlook')">
                    <svg width="20" height="20" viewBox="0 0 24 24" fill="none">
                        <path d="M7.88 12.04q0 .45-.11.87-.1.41-.33.74-.22.33-.58.52-.37.2-.87.2t-.85-.2q-.35-.21-.57-.55-.22-.33-.33-.75-.1-.42-.1-.86t.1-.87q.1-.43.34-.76.22-.34.59-.54.36-.2.87-.2t.86.2q.35.21.57.55.22.34.31.77.1.43.1.88zM24 12v9.38q0 .46-.33.8-.33.32-.8.32H7.13q-.46 0-.8-.33-.32-.33-.32-.8V18H1q-.41 0-.7-.3-.3-.29-.3-.7V7q0-.41.3-.7Q.58 6 1 6h6.5V2.55q0-.44.3-.75.3-.3.75-.3h12.9q.44 0 .75.3.3.3.3.75V12zm-6-8.25v3h3v-3h-3zm0 4.5v3h3v-3h-3zm0 4.5v1.83l3.05-1.83H18zm-5.25-9v3h3.75v-3h-3.75zm0 4.5v3h3.75v-3h-3.75zm0 4.5v2.03l2.41 1.5 1.34-.8v-2.73h-3.75zM9 3.75V6h2l.13.01.12.04v-2.3H9zM7.88 12.04q0 .45-.11.87-.1.41-.33.74-.22.33-.58.52-.37.2-.87.2t-.85-.2q-.35-.21-.57-.55-.22-.33-.33-.75-.1-.42-.1-.86t.1-.87q.1-.43.34-.76.22-.34.59-.54.36-.2.87-.2t.86.2q.35.21.57.55.22.34.31.77.1.43.1.88zM24 12v9.38q0 .46-.33.8-.33.32-.8.32H7.13q-.46 0-.8-.33-.32-.33-.32-.8V18H1q-.41 0-.7-.3-.3-.29-.3-.7V7q0-.41.3-.7Q.58 6 1 6h6.5V2.55q0-.44.3-.75.3-.3.75-.3h12.9q.44 0 .75.3.3.3.3.75V12z" fill="#0078D4"/>
                    </svg>
                    Outlook
                </button>
            </div>
        </div>
    </main>

    <!-- QR Code Modal -->
    <div class="qr-modal" id="qrModal">
        <div class="qr-content">
            <div class="qr-code"></div>
            <h3 class="qr-title">Votre QR Code</h3>
            <p class="qr-text">Présentez ce code à votre arrivée au spa</p>
            <button class="qr-close" onclick="closeQRCode()">Fermer</button>
        </div>
    </div>

    <!-- Toast -->
    <div class="toast" id="toast">
        <svg fill="none" stroke="currentColor" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/>
        </svg>
        <span id="toastMessage">Action effectuée</span>
    </div>

    <script>
        // Animations au chargement
        document.addEventListener('DOMContentLoaded', () => {
            // Check animation
            gsap.to('.check-path', {
                strokeDashoffset: 0,
                duration: 0.8,
                delay: 0.5,
                ease: 'power2.out'
            });

            // Success icon scale
            gsap.from('.success-circle', {
                scale: 0,
                duration: 0.6,
                ease: 'back.out(1.7)'
            });

            // Title & subtitle
            gsap.from('.confirmation-title', {
                y: 30,
                opacity: 0,
                duration: 0.6,
                delay: 0.3
            });

            gsap.from('.confirmation-subtitle', {
                y: 20,
                opacity: 0,
                duration: 0.6,
                delay: 0.4
            });

            // Booking card
            gsap.from('.booking-card', {
                y: 40,
                opacity: 0,
                duration: 0.8,
                delay: 0.5
            });

            // Info cards
            gsap.from('.info-card', {
                y: 30,
                opacity: 0,
                duration: 0.6,
                stagger: 0.1,
                delay: 0.7
            });

            // Actions
            gsap.from('.actions', {
                y: 20,
                opacity: 0,
                duration: 0.6,
                delay: 0.9
            });

            // Calendar section
            gsap.from('.calendar-section', {
                y: 30,
                opacity: 0,
                duration: 0.6,
                delay: 1
            });

            // Confetti
            createConfetti();
        });

        // Confetti animation
        function createConfetti() {
            const container = document.getElementById('confetti');
            const colors = ['#87A878', '#6B8F5E', '#E8E4DC', '#F8F6F0', '#FFD700'];

            for (let i = 0; i < 50; i++) {
                const confetti = document.createElement('div');
                confetti.className = 'confetti';
                confetti.style.left = Math.random() * 100 + '%';
                confetti.style.backgroundColor = colors[Math.floor(Math.random() * colors.length)];
                confetti.style.borderRadius = Math.random() > 0.5 ? '50%' : '0';
                container.appendChild(confetti);

                gsap.to(confetti, {
                    y: window.innerHeight + 100,
                    x: (Math.random() - 0.5) * 200,
                    rotation: Math.random() * 720,
                    opacity: 1,
                    duration: 2 + Math.random() * 2,
                    delay: Math.random() * 0.5,
                    ease: 'power1.out',
                    onComplete: () => confetti.remove()
                });
            }
        }

        // QR Code Modal
        function showQRCode() {
            document.getElementById('qrModal').classList.add('active');
        }

        function closeQRCode() {
            document.getElementById('qrModal').classList.remove('active');
        }

        // Close modal on backdrop click
        document.getElementById('qrModal').addEventListener('click', (e) => {
            if (e.target.id === 'qrModal') {
                closeQRCode();
            }
        });

        // Download PDF
        function downloadPDF() {
            showToast('Téléchargement du PDF...');
            // Simulation
            setTimeout(() => {
                showToast('PDF téléchargé avec succès !');
            }, 1500);
        }

        // Add to Calendar
        function addToCalendar(type) {
            const messages = {
                google: 'Ajouté à Google Calendar',
                apple: 'Ajouté à Apple Calendar',
                outlook: 'Ajouté à Outlook'
            };
            showToast(messages[type]);
        }

        // Toast notification
        function showToast(message) {
            const toast = document.getElementById('toast');
            const toastMessage = document.getElementById('toastMessage');

            toastMessage.textContent = message;
            toast.classList.add('show');

            setTimeout(() => {
                toast.classList.remove('show');
            }, 3000);
        }

        // Keyboard navigation
        document.addEventListener('keydown', (e) => {
            if (e.key === 'Escape') {
                closeQRCode();
            }
        });
    </script>
</body>
</html>
