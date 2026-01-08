<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>BookFlow | Plateforme de Reservation Intelligente</title>
    <meta name="description" content="Solution SaaS de reservation automatisee pour professionnels. Calendrier intelligent, paiements integres, rappels automatiques.">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">
    <script src="https://cdnjs.cloudflare.com/ajax/libs/gsap/3.12.2/gsap.min.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/gsap/3.12.2/ScrollTrigger.min.js"></script>
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        :root {
            --primary: #0ea5e9;
            --primary-light: #38bdf8;
            --primary-dark: #0284c7;
            --secondary: #8b5cf6;
            --secondary-light: #a78bfa;
            --accent: #10b981;
            --accent-orange: #f97316;
            --accent-pink: #ec4899;
            --dark: #0f172a;
            --darker: #020617;
            --card: #1e293b;
            --card-light: #334155;
            --white: #ffffff;
            --gray: #94a3b8;
            --gray-light: #cbd5e1;
            --gray-dark: #64748b;
            --success: #22c55e;
            --warning: #eab308;
            --error: #ef4444;
        }

        html {
            scroll-behavior: smooth;
        }

        body {
            font-family: 'Plus Jakarta Sans', sans-serif;
            background: var(--darker);
            color: var(--white);
            overflow-x: hidden;
        }

        /* Animated Background */
        .bg-pattern {
            position: fixed;
            inset: 0;
            background:
                radial-gradient(circle at 20% 20%, rgba(14, 165, 233, 0.08) 0%, transparent 40%),
                radial-gradient(circle at 80% 80%, rgba(139, 92, 246, 0.08) 0%, transparent 40%);
            pointer-events: none;
            z-index: 0;
        }

        /* Navigation */
        .navbar {
            position: fixed;
            top: 0;
            left: 0;
            right: 0;
            z-index: 1000;
            padding: 20px 60px;
            display: flex;
            justify-content: space-between;
            align-items: center;
            transition: all 0.4s ease;
        }

        .navbar.scrolled {
            background: rgba(2, 6, 23, 0.95);
            backdrop-filter: blur(20px);
            border-bottom: 1px solid rgba(255,255,255,0.05);
            padding: 15px 60px;
        }

        .logo {
            display: flex;
            align-items: center;
            gap: 12px;
            text-decoration: none;
        }

        .logo-icon {
            width: 44px;
            height: 44px;
            background: linear-gradient(135deg, var(--primary) 0%, var(--secondary) 100%);
            border-radius: 12px;
            display: flex;
            align-items: center;
            justify-content: center;
        }

        .logo-icon svg {
            width: 24px;
            height: 24px;
            fill: var(--white);
        }

        .logo-text {
            font-size: 1.5rem;
            font-weight: 700;
            color: var(--white);
        }

        .logo-text span {
            color: var(--primary);
        }

        .nav-menu {
            display: flex;
            gap: 40px;
            list-style: none;
        }

        .nav-menu a {
            color: var(--gray);
            text-decoration: none;
            font-size: 0.9rem;
            font-weight: 500;
            transition: color 0.3s;
        }

        .nav-menu a:hover {
            color: var(--white);
        }

        .nav-actions {
            display: flex;
            gap: 15px;
            align-items: center;
        }

        .btn-ghost {
            color: var(--gray);
            padding: 10px 20px;
            font-weight: 500;
            font-size: 0.9rem;
            text-decoration: none;
            transition: color 0.3s;
        }

        .btn-ghost:hover {
            color: var(--white);
        }

        .btn-primary {
            background: linear-gradient(135deg, var(--primary) 0%, var(--primary-dark) 100%);
            color: var(--white);
            padding: 12px 28px;
            border: none;
            border-radius: 12px;
            font-weight: 600;
            font-size: 0.9rem;
            cursor: pointer;
            text-decoration: none;
            display: inline-flex;
            align-items: center;
            gap: 8px;
            transition: all 0.3s ease;
        }

        .btn-primary:hover {
            transform: translateY(-2px);
            box-shadow: 0 15px 30px rgba(14, 165, 233, 0.3);
        }

        /* Hero Section */
        .hero {
            min-height: 100vh;
            display: flex;
            align-items: center;
            padding: 120px 60px;
            position: relative;
            overflow: hidden;
        }

        .hero-grid {
            display: grid;
            grid-template-columns: 1fr 1.2fr;
            gap: 80px;
            align-items: center;
            max-width: 1400px;
            margin: 0 auto;
            width: 100%;
        }

        .hero-content {
            position: relative;
            z-index: 10;
        }

        .hero-badge {
            display: inline-flex;
            align-items: center;
            gap: 10px;
            background: rgba(14, 165, 233, 0.1);
            border: 1px solid rgba(14, 165, 233, 0.2);
            padding: 10px 20px;
            border-radius: 100px;
            font-size: 0.85rem;
            color: var(--primary-light);
            margin-bottom: 30px;
        }

        .hero-badge svg {
            width: 18px;
            height: 18px;
        }

        .hero h1 {
            font-size: clamp(2.5rem, 4.5vw, 4rem);
            line-height: 1.15;
            font-weight: 800;
            margin-bottom: 25px;
        }

        .hero h1 .highlight {
            background: linear-gradient(135deg, var(--primary) 0%, var(--secondary) 100%);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
        }

        .hero-text {
            font-size: 1.15rem;
            color: var(--gray);
            line-height: 1.8;
            margin-bottom: 40px;
            max-width: 500px;
        }

        .hero-buttons {
            display: flex;
            gap: 15px;
            margin-bottom: 50px;
        }

        .btn-secondary {
            background: var(--card);
            border: 1px solid rgba(255,255,255,0.1);
            color: var(--white);
            padding: 14px 28px;
            border-radius: 12px;
            font-weight: 500;
            font-size: 0.9rem;
            cursor: pointer;
            text-decoration: none;
            display: inline-flex;
            align-items: center;
            gap: 8px;
            transition: all 0.3s ease;
        }

        .btn-secondary:hover {
            background: var(--card-light);
            border-color: rgba(255,255,255,0.2);
        }

        .hero-stats {
            display: flex;
            gap: 50px;
        }

        .hero-stat {
            text-align: center;
        }

        .stat-value {
            font-size: 2.5rem;
            font-weight: 800;
            margin-bottom: 5px;
        }

        .stat-value.blue { color: var(--primary); }
        .stat-value.purple { color: var(--secondary); }
        .stat-value.green { color: var(--accent); }

        .stat-label {
            font-size: 0.85rem;
            color: var(--gray-dark);
        }

        /* Calendar Preview */
        .hero-visual {
            position: relative;
        }

        .calendar-widget {
            background: var(--card);
            border: 1px solid rgba(255,255,255,0.08);
            border-radius: 24px;
            padding: 30px;
            box-shadow: 0 40px 80px rgba(0,0,0,0.4);
            position: relative;
            overflow: hidden;
        }

        .calendar-widget::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            right: 0;
            height: 4px;
            background: linear-gradient(90deg, var(--primary), var(--secondary));
        }

        .calendar-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 25px;
        }

        .calendar-month {
            font-size: 1.3rem;
            font-weight: 700;
        }

        .calendar-nav {
            display: flex;
            gap: 10px;
        }

        .calendar-nav-btn {
            width: 36px;
            height: 36px;
            background: rgba(255,255,255,0.05);
            border: none;
            border-radius: 10px;
            color: var(--gray);
            cursor: pointer;
            display: flex;
            align-items: center;
            justify-content: center;
            transition: all 0.2s;
        }

        .calendar-nav-btn:hover {
            background: rgba(255,255,255,0.1);
            color: var(--white);
        }

        .calendar-days {
            display: grid;
            grid-template-columns: repeat(7, 1fr);
            gap: 8px;
            margin-bottom: 15px;
        }

        .calendar-day-name {
            text-align: center;
            font-size: 0.75rem;
            font-weight: 600;
            color: var(--gray-dark);
            padding: 10px 0;
        }

        .calendar-dates {
            display: grid;
            grid-template-columns: repeat(7, 1fr);
            gap: 8px;
        }

        .calendar-date {
            aspect-ratio: 1;
            display: flex;
            flex-direction: column;
            align-items: center;
            justify-content: center;
            border-radius: 12px;
            font-size: 0.9rem;
            font-weight: 500;
            cursor: pointer;
            transition: all 0.2s;
            position: relative;
        }

        .calendar-date:hover {
            background: rgba(255,255,255,0.05);
        }

        .calendar-date.empty {
            pointer-events: none;
        }

        .calendar-date.today {
            background: linear-gradient(135deg, var(--primary), var(--secondary));
            color: var(--white);
        }

        .calendar-date.selected {
            background: rgba(14, 165, 233, 0.2);
            border: 2px solid var(--primary);
        }

        .calendar-date.has-events::after {
            content: '';
            width: 6px;
            height: 6px;
            background: var(--accent);
            border-radius: 50%;
            position: absolute;
            bottom: 6px;
        }

        .calendar-date.busy::after {
            background: var(--accent-orange);
        }

        /* Time Slots */
        .time-slots-widget {
            position: absolute;
            top: 50%;
            right: -200px;
            transform: translateY(-50%);
            background: var(--card);
            border: 1px solid rgba(255,255,255,0.08);
            border-radius: 20px;
            padding: 25px;
            width: 280px;
            box-shadow: 0 30px 60px rgba(0,0,0,0.3);
        }

        .time-slots-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 20px;
        }

        .time-slots-title {
            font-weight: 700;
            font-size: 1rem;
        }

        .time-slots-date {
            font-size: 0.8rem;
            color: var(--primary);
        }

        .time-slot {
            display: flex;
            align-items: center;
            gap: 15px;
            padding: 14px 18px;
            border-radius: 12px;
            margin-bottom: 10px;
            cursor: pointer;
            transition: all 0.2s;
            background: rgba(255,255,255,0.03);
            border: 1px solid transparent;
        }

        .time-slot:hover {
            background: rgba(14, 165, 233, 0.1);
            border-color: rgba(14, 165, 233, 0.3);
        }

        .time-slot.selected {
            background: rgba(14, 165, 233, 0.15);
            border-color: var(--primary);
        }

        .time-slot.booked {
            opacity: 0.5;
            pointer-events: none;
        }

        .time-slot-time {
            font-weight: 600;
            font-size: 0.95rem;
        }

        .time-slot-status {
            font-size: 0.75rem;
            color: var(--gray);
        }

        .time-slot-status.available {
            color: var(--accent);
        }

        /* Notification Widget */
        .notification-widget {
            position: absolute;
            bottom: -30px;
            left: -80px;
            background: var(--card);
            border: 1px solid rgba(255,255,255,0.08);
            border-radius: 16px;
            padding: 20px;
            display: flex;
            align-items: center;
            gap: 15px;
            box-shadow: 0 20px 40px rgba(0,0,0,0.3);
            animation: slideUp 0.5s ease 1s both;
        }

        @keyframes slideUp {
            from { opacity: 0; transform: translateY(20px); }
            to { opacity: 1; transform: translateY(0); }
        }

        .notification-icon {
            width: 50px;
            height: 50px;
            background: linear-gradient(135deg, var(--accent), #059669);
            border-radius: 12px;
            display: flex;
            align-items: center;
            justify-content: center;
        }

        .notification-icon svg {
            width: 24px;
            height: 24px;
            stroke: var(--white);
        }

        .notification-content h4 {
            font-size: 0.9rem;
            font-weight: 600;
            margin-bottom: 3px;
        }

        .notification-content p {
            font-size: 0.8rem;
            color: var(--gray);
        }

        /* Features Section */
        .features-section {
            padding: 150px 60px;
            position: relative;
            z-index: 10;
        }

        .section-header {
            text-align: center;
            max-width: 700px;
            margin: 0 auto 80px;
        }

        .section-tag {
            display: inline-flex;
            align-items: center;
            gap: 8px;
            background: rgba(14, 165, 233, 0.1);
            border: 1px solid rgba(14, 165, 233, 0.2);
            padding: 8px 18px;
            border-radius: 100px;
            font-size: 0.8rem;
            font-weight: 600;
            color: var(--primary-light);
            text-transform: uppercase;
            letter-spacing: 1px;
            margin-bottom: 20px;
        }

        .section-title {
            font-size: clamp(2.2rem, 4vw, 3.2rem);
            font-weight: 800;
            margin-bottom: 20px;
        }

        .section-desc {
            color: var(--gray);
            font-size: 1.1rem;
            line-height: 1.7;
        }

        .features-grid {
            display: grid;
            grid-template-columns: repeat(3, 1fr);
            gap: 30px;
            max-width: 1400px;
            margin: 0 auto;
        }

        .feature-card {
            background: var(--card);
            border: 1px solid rgba(255,255,255,0.05);
            border-radius: 24px;
            padding: 40px;
            position: relative;
            overflow: hidden;
            transition: all 0.4s ease;
        }

        .feature-card::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background: linear-gradient(180deg, rgba(14, 165, 233, 0.05) 0%, transparent 50%);
            opacity: 0;
            transition: opacity 0.4s;
        }

        .feature-card:hover::before {
            opacity: 1;
        }

        .feature-card:hover {
            transform: translateY(-8px);
            border-color: rgba(14, 165, 233, 0.3);
        }

        .feature-icon {
            width: 70px;
            height: 70px;
            border-radius: 20px;
            display: flex;
            align-items: center;
            justify-content: center;
            margin-bottom: 25px;
            position: relative;
        }

        .feature-icon.blue {
            background: linear-gradient(135deg, rgba(14, 165, 233, 0.2), rgba(14, 165, 233, 0.1));
        }

        .feature-icon.purple {
            background: linear-gradient(135deg, rgba(139, 92, 246, 0.2), rgba(139, 92, 246, 0.1));
        }

        .feature-icon.green {
            background: linear-gradient(135deg, rgba(16, 185, 129, 0.2), rgba(16, 185, 129, 0.1));
        }

        .feature-icon.orange {
            background: linear-gradient(135deg, rgba(249, 115, 22, 0.2), rgba(249, 115, 22, 0.1));
        }

        .feature-icon.pink {
            background: linear-gradient(135deg, rgba(236, 72, 153, 0.2), rgba(236, 72, 153, 0.1));
        }

        .feature-icon svg {
            width: 32px;
            height: 32px;
        }

        .feature-icon.blue svg { stroke: var(--primary); }
        .feature-icon.purple svg { stroke: var(--secondary); }
        .feature-icon.green svg { stroke: var(--accent); }
        .feature-icon.orange svg { stroke: var(--accent-orange); }
        .feature-icon.pink svg { stroke: var(--accent-pink); }

        .feature-title {
            font-size: 1.3rem;
            font-weight: 700;
            margin-bottom: 15px;
            position: relative;
        }

        .feature-desc {
            color: var(--gray);
            font-size: 0.95rem;
            line-height: 1.7;
            position: relative;
        }

        /* Booking Demo Section */
        .booking-demo {
            padding: 150px 60px;
            background: linear-gradient(180deg, var(--darker) 0%, var(--dark) 50%, var(--darker) 100%);
            position: relative;
            z-index: 10;
        }

        .booking-container {
            max-width: 1200px;
            margin: 0 auto;
            background: var(--card);
            border: 1px solid rgba(255,255,255,0.08);
            border-radius: 30px;
            overflow: hidden;
            box-shadow: 0 50px 100px rgba(0,0,0,0.3);
        }

        .booking-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            padding: 30px 40px;
            border-bottom: 1px solid rgba(255,255,255,0.08);
            background: rgba(0,0,0,0.2);
        }

        .booking-service {
            display: flex;
            align-items: center;
            gap: 20px;
        }

        .service-avatar {
            width: 60px;
            height: 60px;
            border-radius: 16px;
            background: linear-gradient(135deg, var(--primary), var(--secondary));
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 1.5rem;
        }

        .service-info h3 {
            font-size: 1.2rem;
            font-weight: 700;
            margin-bottom: 5px;
        }

        .service-info p {
            color: var(--gray);
            font-size: 0.9rem;
        }

        .booking-price {
            text-align: right;
        }

        .price-label {
            font-size: 0.8rem;
            color: var(--gray);
            margin-bottom: 5px;
        }

        .price-value {
            font-size: 2rem;
            font-weight: 800;
            color: var(--primary);
        }

        .booking-steps {
            display: flex;
            border-bottom: 1px solid rgba(255,255,255,0.08);
        }

        .booking-step {
            flex: 1;
            padding: 20px;
            text-align: center;
            position: relative;
            cursor: pointer;
            transition: all 0.3s;
        }

        .booking-step::after {
            content: '';
            position: absolute;
            bottom: 0;
            left: 0;
            right: 0;
            height: 3px;
            background: var(--primary);
            transform: scaleX(0);
            transition: transform 0.3s;
        }

        .booking-step.active::after {
            transform: scaleX(1);
        }

        .booking-step.completed::after {
            background: var(--accent);
            transform: scaleX(1);
        }

        .step-number {
            width: 30px;
            height: 30px;
            border-radius: 50%;
            background: rgba(255,255,255,0.1);
            color: var(--gray);
            display: inline-flex;
            align-items: center;
            justify-content: center;
            font-size: 0.85rem;
            font-weight: 600;
            margin-bottom: 8px;
            transition: all 0.3s;
        }

        .booking-step.active .step-number {
            background: var(--primary);
            color: var(--white);
        }

        .booking-step.completed .step-number {
            background: var(--accent);
            color: var(--white);
        }

        .step-label {
            font-size: 0.85rem;
            color: var(--gray);
            font-weight: 500;
        }

        .booking-step.active .step-label {
            color: var(--white);
        }

        .booking-content {
            display: grid;
            grid-template-columns: 1fr 350px;
        }

        .booking-main {
            padding: 40px;
        }

        .booking-calendar {
            margin-bottom: 40px;
        }

        .calendar-mini-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 20px;
        }

        .calendar-mini-title {
            font-size: 1.1rem;
            font-weight: 700;
        }

        .calendar-mini-nav {
            display: flex;
            gap: 8px;
        }

        .calendar-mini-nav button {
            width: 32px;
            height: 32px;
            background: rgba(255,255,255,0.05);
            border: none;
            border-radius: 8px;
            color: var(--gray);
            cursor: pointer;
            display: flex;
            align-items: center;
            justify-content: center;
            transition: all 0.2s;
        }

        .calendar-mini-nav button:hover {
            background: rgba(255,255,255,0.1);
            color: var(--white);
        }

        .calendar-week {
            display: grid;
            grid-template-columns: repeat(7, 1fr);
            gap: 10px;
        }

        .day-card {
            background: rgba(255,255,255,0.03);
            border: 1px solid rgba(255,255,255,0.08);
            border-radius: 16px;
            padding: 15px;
            text-align: center;
            cursor: pointer;
            transition: all 0.3s;
        }

        .day-card:hover {
            border-color: var(--primary);
            background: rgba(14, 165, 233, 0.1);
        }

        .day-card.selected {
            background: linear-gradient(135deg, var(--primary), var(--primary-dark));
            border-color: var(--primary);
        }

        .day-card.unavailable {
            opacity: 0.4;
            pointer-events: none;
        }

        .day-name {
            font-size: 0.7rem;
            color: var(--gray);
            text-transform: uppercase;
            letter-spacing: 1px;
            margin-bottom: 8px;
        }

        .day-card.selected .day-name {
            color: rgba(255,255,255,0.8);
        }

        .day-number {
            font-size: 1.4rem;
            font-weight: 700;
            margin-bottom: 8px;
        }

        .day-slots {
            font-size: 0.75rem;
            color: var(--accent);
        }

        .day-card.selected .day-slots {
            color: rgba(255,255,255,0.9);
        }

        .time-grid-header {
            font-size: 1.1rem;
            font-weight: 700;
            margin-bottom: 20px;
        }

        .time-grid {
            display: grid;
            grid-template-columns: repeat(4, 1fr);
            gap: 12px;
        }

        .time-option {
            background: rgba(255,255,255,0.03);
            border: 1px solid rgba(255,255,255,0.08);
            border-radius: 12px;
            padding: 15px;
            text-align: center;
            cursor: pointer;
            transition: all 0.3s;
        }

        .time-option:hover {
            border-color: var(--primary);
            background: rgba(14, 165, 233, 0.1);
        }

        .time-option.selected {
            background: rgba(14, 165, 233, 0.2);
            border-color: var(--primary);
        }

        .time-option.unavailable {
            opacity: 0.4;
            pointer-events: none;
        }

        .time-option .time {
            font-weight: 600;
            font-size: 1rem;
        }

        .time-option .availability {
            font-size: 0.75rem;
            color: var(--accent);
            margin-top: 5px;
        }

        .time-option.unavailable .availability {
            color: var(--error);
        }

        /* Booking Summary */
        .booking-summary {
            background: rgba(0,0,0,0.3);
            padding: 40px;
            border-left: 1px solid rgba(255,255,255,0.08);
        }

        .summary-title {
            font-size: 1.1rem;
            font-weight: 700;
            margin-bottom: 30px;
        }

        .summary-item {
            display: flex;
            justify-content: space-between;
            align-items: flex-start;
            padding: 15px 0;
            border-bottom: 1px solid rgba(255,255,255,0.08);
        }

        .summary-label {
            font-size: 0.85rem;
            color: var(--gray);
        }

        .summary-value {
            font-size: 0.95rem;
            font-weight: 600;
            text-align: right;
        }

        .summary-total {
            display: flex;
            justify-content: space-between;
            align-items: center;
            padding: 25px 0;
            margin-top: 20px;
            border-top: 2px solid rgba(255,255,255,0.1);
        }

        .total-label {
            font-size: 1rem;
            font-weight: 600;
        }

        .total-value {
            font-size: 1.8rem;
            font-weight: 800;
            color: var(--primary);
        }

        .confirm-btn {
            width: 100%;
            background: linear-gradient(135deg, var(--primary), var(--primary-dark));
            color: var(--white);
            border: none;
            padding: 18px;
            border-radius: 14px;
            font-size: 1rem;
            font-weight: 700;
            cursor: pointer;
            transition: all 0.3s;
            margin-top: 25px;
        }

        .confirm-btn:hover {
            transform: translateY(-2px);
            box-shadow: 0 15px 30px rgba(14, 165, 233, 0.3);
        }

        .secure-note {
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 8px;
            margin-top: 15px;
            font-size: 0.8rem;
            color: var(--gray);
        }

        .secure-note svg {
            width: 16px;
            height: 16px;
        }

        /* Use Cases Section */
        .usecases-section {
            padding: 150px 60px;
            position: relative;
            z-index: 10;
        }

        .usecases-grid {
            display: grid;
            grid-template-columns: repeat(4, 1fr);
            gap: 25px;
            max-width: 1400px;
            margin: 0 auto;
        }

        .usecase-card {
            background: var(--card);
            border: 1px solid rgba(255,255,255,0.05);
            border-radius: 20px;
            padding: 35px;
            text-align: center;
            transition: all 0.4s;
        }

        .usecase-card:hover {
            transform: translateY(-10px);
            border-color: rgba(14, 165, 233, 0.3);
        }

        .usecase-icon {
            font-size: 3rem;
            margin-bottom: 20px;
        }

        .usecase-title {
            font-size: 1.2rem;
            font-weight: 700;
            margin-bottom: 12px;
        }

        .usecase-desc {
            font-size: 0.9rem;
            color: var(--gray);
            line-height: 1.6;
        }

        /* Pricing Section */
        .pricing-section {
            padding: 150px 60px;
            background: linear-gradient(180deg, var(--darker) 0%, var(--dark) 100%);
            position: relative;
            z-index: 10;
        }

        .pricing-toggle {
            display: flex;
            justify-content: center;
            align-items: center;
            gap: 20px;
            margin-bottom: 60px;
        }

        .pricing-toggle-label {
            font-size: 0.95rem;
            color: var(--gray);
        }

        .pricing-toggle-label.active {
            color: var(--white);
        }

        .toggle-switch {
            width: 60px;
            height: 32px;
            background: var(--card);
            border-radius: 16px;
            position: relative;
            cursor: pointer;
            border: 1px solid rgba(255,255,255,0.1);
        }

        .toggle-switch::after {
            content: '';
            position: absolute;
            top: 3px;
            left: 3px;
            width: 26px;
            height: 26px;
            background: var(--primary);
            border-radius: 50%;
            transition: transform 0.3s;
        }

        .toggle-switch.annual::after {
            transform: translateX(28px);
        }

        .save-badge {
            background: linear-gradient(135deg, var(--accent), #059669);
            padding: 4px 12px;
            border-radius: 20px;
            font-size: 0.75rem;
            font-weight: 600;
        }

        .pricing-grid {
            display: grid;
            grid-template-columns: repeat(3, 1fr);
            gap: 30px;
            max-width: 1200px;
            margin: 0 auto;
        }

        .pricing-card {
            background: var(--card);
            border: 1px solid rgba(255,255,255,0.08);
            border-radius: 28px;
            padding: 45px;
            position: relative;
            transition: all 0.4s;
        }

        .pricing-card.featured {
            background: linear-gradient(180deg, rgba(14, 165, 233, 0.15) 0%, var(--card) 100%);
            border-color: var(--primary);
            transform: scale(1.05);
        }

        .pricing-card:hover {
            border-color: var(--primary);
        }

        .pricing-badge {
            position: absolute;
            top: -14px;
            left: 50%;
            transform: translateX(-50%);
            background: linear-gradient(135deg, var(--primary), var(--secondary));
            padding: 8px 24px;
            border-radius: 20px;
            font-size: 0.8rem;
            font-weight: 700;
        }

        .pricing-name {
            font-size: 1.1rem;
            font-weight: 600;
            color: var(--gray);
            margin-bottom: 15px;
        }

        .pricing-price {
            display: flex;
            align-items: baseline;
            gap: 5px;
            margin-bottom: 10px;
        }

        .price-currency {
            font-size: 1.5rem;
            font-weight: 600;
            color: var(--gray);
        }

        .price-value {
            font-size: 3.5rem;
            font-weight: 800;
        }

        .price-period {
            font-size: 1rem;
            color: var(--gray);
        }

        .pricing-desc {
            color: var(--gray);
            font-size: 0.95rem;
            margin-bottom: 30px;
        }

        .pricing-features {
            list-style: none;
            margin-bottom: 35px;
        }

        .pricing-features li {
            display: flex;
            align-items: center;
            gap: 12px;
            padding: 12px 0;
            font-size: 0.95rem;
            color: var(--gray);
        }

        .pricing-features svg {
            width: 20px;
            height: 20px;
            stroke: var(--accent);
            flex-shrink: 0;
        }

        .pricing-btn {
            width: 100%;
            padding: 16px;
            border-radius: 14px;
            font-weight: 700;
            font-size: 1rem;
            cursor: pointer;
            transition: all 0.3s;
        }

        .pricing-card:not(.featured) .pricing-btn {
            background: transparent;
            border: 2px solid rgba(255,255,255,0.15);
            color: var(--white);
        }

        .pricing-card:not(.featured) .pricing-btn:hover {
            border-color: var(--primary);
            color: var(--primary);
        }

        .pricing-card.featured .pricing-btn {
            background: linear-gradient(135deg, var(--primary), var(--primary-dark));
            border: none;
            color: var(--white);
        }

        .pricing-card.featured .pricing-btn:hover {
            box-shadow: 0 15px 30px rgba(14, 165, 233, 0.3);
            transform: translateY(-2px);
        }

        /* Footer */
        footer {
            background: var(--dark);
            border-top: 1px solid rgba(255,255,255,0.05);
            padding: 80px 60px 40px;
            position: relative;
            z-index: 10;
        }

        .footer-content {
            max-width: 1400px;
            margin: 0 auto;
            display: grid;
            grid-template-columns: 2fr repeat(3, 1fr);
            gap: 60px;
            margin-bottom: 60px;
        }

        .footer-brand p {
            color: var(--gray);
            font-size: 0.95rem;
            line-height: 1.7;
            margin: 20px 0 25px;
            max-width: 300px;
        }

        .footer-social {
            display: flex;
            gap: 12px;
        }

        .footer-social a {
            width: 42px;
            height: 42px;
            background: var(--card);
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
            width: 18px;
            height: 18px;
            fill: var(--gray);
        }

        .footer-social a:hover svg {
            fill: var(--white);
        }

        .footer-column h4 {
            font-size: 0.9rem;
            font-weight: 700;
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
            color: var(--primary);
        }

        .footer-bottom {
            display: flex;
            justify-content: space-between;
            align-items: center;
            padding-top: 40px;
            border-top: 1px solid rgba(255,255,255,0.08);
        }

        .footer-bottom p {
            color: var(--gray-dark);
            font-size: 0.85rem;
        }

        .footer-bottom a {
            color: var(--primary);
            text-decoration: none;
        }

        /* Portfolio Badge */
        .portfolio-badge {
            position: fixed;
            bottom: 30px;
            right: 30px;
            background: linear-gradient(135deg, var(--primary), var(--secondary));
            color: var(--white);
            padding: 15px 25px;
            border-radius: 14px;
            font-size: 0.85rem;
            font-weight: 600;
            text-decoration: none;
            z-index: 1000;
            display: flex;
            align-items: center;
            gap: 10px;
            transition: all 0.3s;
        }

        .portfolio-badge:hover {
            transform: translateY(-5px);
            box-shadow: 0 20px 40px rgba(14, 165, 233, 0.3);
        }

        /* Animations */
        .hero-content, .hero-visual, .section-header, .feature-card,
        .booking-container, .usecase-card, .pricing-card {
            visibility: hidden;
        }

        /* Responsive */
        @media (max-width: 1200px) {
            .hero-grid {
                grid-template-columns: 1fr;
                text-align: center;
            }
            .hero-content {
                max-width: 600px;
                margin: 0 auto;
            }
            .hero-text {
                margin-left: auto;
                margin-right: auto;
            }
            .hero-buttons {
                justify-content: center;
            }
            .hero-stats {
                justify-content: center;
            }
            .hero-visual {
                max-width: 600px;
                margin: 0 auto;
            }
            .time-slots-widget {
                display: none;
            }
            .notification-widget {
                left: 50%;
                transform: translateX(-50%);
            }
            .features-grid, .pricing-grid {
                grid-template-columns: repeat(2, 1fr);
            }
            .pricing-card.featured {
                transform: none;
            }
            .usecases-grid {
                grid-template-columns: repeat(2, 1fr);
            }
        }

        @media (max-width: 1024px) {
            .navbar {
                padding: 15px 30px;
            }
            .nav-menu {
                display: none;
            }
            .hero, .features-section, .booking-demo,
            .usecases-section, .pricing-section {
                padding: 100px 30px;
            }
            .booking-content {
                grid-template-columns: 1fr;
            }
            .booking-summary {
                border-left: none;
                border-top: 1px solid rgba(255,255,255,0.08);
            }
            .footer-content {
                grid-template-columns: repeat(2, 1fr);
            }
        }

        @media (max-width: 768px) {
            .navbar {
                padding: 12px 20px;
            }
            .logo-text {
                font-size: 1.2rem;
            }
            .hero {
                padding: 100px 20px;
            }
            .hero h1 {
                font-size: 2.2rem;
            }
            .hero-buttons {
                flex-direction: column;
            }
            .hero-stats {
                flex-direction: column;
                gap: 25px;
            }
            .calendar-widget {
                padding: 20px;
            }
            .notification-widget {
                display: none;
            }
            .features-grid, .pricing-grid, .usecases-grid {
                grid-template-columns: 1fr;
            }
            .booking-steps {
                flex-direction: column;
            }
            .calendar-week {
                grid-template-columns: repeat(4, 1fr);
            }
            .time-grid {
                grid-template-columns: repeat(2, 1fr);
            }
            .footer-content {
                grid-template-columns: 1fr;
                gap: 40px;
            }
            .footer-bottom {
                flex-direction: column;
                gap: 15px;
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
    <div class="bg-pattern"></div>

    <!-- Navigation -->
    <nav class="navbar">
        <a href="{{ route('demo.plateforme-booking') }}" class="logo">
            <div class="logo-icon">
                <svg viewBox="0 0 24 24"><path d="M8 2v4M16 2v4M3 10h18M5 4h14a2 2 0 012 2v14a2 2 0 01-2 2H5a2 2 0 01-2-2V6a2 2 0 012-2z"/></svg>
            </div>
            <span class="logo-text">Book<span>Flow</span></span>
        </a>
        <ul class="nav-menu">
            <li><a href="#features">Fonctionnalites</a></li>
            <li><a href="#demo">Demo</a></li>
            <li><a href="#usecases">Cas d'usage</a></li>
            <li><a href="#pricing">Tarifs</a></li>
        </ul>
        <div class="nav-actions">
            <a href="{{ route('demo.plateforme-booking.services') }}" class="btn-ghost">Connexion</a>
            <a href="{{ route('demo.plateforme-booking.reservation') }}" class="btn-primary">Essai gratuit</a>
        </div>
    </nav>

    <!-- Hero Section -->
    <section class="hero">
        <div class="hero-grid">
            <div class="hero-content">
                <div class="hero-badge">
                    <svg fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 10V3L4 14h7v7l9-11h-7z"/></svg>
                    Automatisation intelligente
                </div>
                <h1>Reservations <span class="highlight">automatisees</span> pour votre business</h1>
                <p class="hero-text">BookFlow simplifie la gestion de vos rendez-vous avec un calendrier intelligent, des paiements integres et des rappels automatiques.</p>
                <div class="hero-buttons">
                    <a href="#demo" class="btn-primary">
                        Voir la demo
                        <svg width="18" height="18" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 8l4 4m0 0l-4 4m4-4H3"/></svg>
                    </a>
                    <a href="{{ route('demo.plateforme-booking.services') }}" class="btn-secondary">
                        <svg width="18" height="18" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M14.752 11.168l-3.197-2.132A1 1 0 0010 9.87v4.263a1 1 0 001.555.832l3.197-2.132a1 1 0 000-1.664z"/></svg>
                        Voir les services
                    </a>
                </div>
                <div class="hero-stats">
                    <div class="hero-stat">
                        <div class="stat-value blue">25K+</div>
                        <div class="stat-label">Professionnels</div>
                    </div>
                    <div class="hero-stat">
                        <div class="stat-value purple">2M+</div>
                        <div class="stat-label">Reservations/mois</div>
                    </div>
                    <div class="hero-stat">
                        <div class="stat-value green">98%</div>
                        <div class="stat-label">Satisfaction</div>
                    </div>
                </div>
            </div>

            <div class="hero-visual">
                <div class="calendar-widget">
                    <div class="calendar-header">
                        <span class="calendar-month">Janvier 2024</span>
                        <div class="calendar-nav">
                            <button class="calendar-nav-btn">
                                <svg width="16" height="16" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7"/></svg>
                            </button>
                            <button class="calendar-nav-btn">
                                <svg width="16" height="16" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"/></svg>
                            </button>
                        </div>
                    </div>
                    <div class="calendar-days">
                        <div class="calendar-day-name">Lun</div>
                        <div class="calendar-day-name">Mar</div>
                        <div class="calendar-day-name">Mer</div>
                        <div class="calendar-day-name">Jeu</div>
                        <div class="calendar-day-name">Ven</div>
                        <div class="calendar-day-name">Sam</div>
                        <div class="calendar-day-name">Dim</div>
                    </div>
                    <div class="calendar-dates">
                        <div class="calendar-date empty"></div>
                        <div class="calendar-date has-events">1</div>
                        <div class="calendar-date">2</div>
                        <div class="calendar-date has-events">3</div>
                        <div class="calendar-date">4</div>
                        <div class="calendar-date has-events busy">5</div>
                        <div class="calendar-date">6</div>
                        <div class="calendar-date">7</div>
                        <div class="calendar-date today">8</div>
                        <div class="calendar-date has-events">9</div>
                        <div class="calendar-date selected">10</div>
                        <div class="calendar-date">11</div>
                        <div class="calendar-date has-events">12</div>
                        <div class="calendar-date">13</div>
                        <div class="calendar-date">14</div>
                        <div class="calendar-date has-events">15</div>
                        <div class="calendar-date">16</div>
                        <div class="calendar-date">17</div>
                        <div class="calendar-date has-events busy">18</div>
                        <div class="calendar-date">19</div>
                        <div class="calendar-date">20</div>
                        <div class="calendar-date">21</div>
                        <div class="calendar-date has-events">22</div>
                        <div class="calendar-date">23</div>
                        <div class="calendar-date">24</div>
                        <div class="calendar-date">25</div>
                        <div class="calendar-date has-events">26</div>
                        <div class="calendar-date">27</div>
                        <div class="calendar-date">28</div>
                        <div class="calendar-date">29</div>
                        <div class="calendar-date">30</div>
                        <div class="calendar-date">31</div>
                    </div>
                </div>

                <div class="time-slots-widget">
                    <div class="time-slots-header">
                        <span class="time-slots-title">Creneaux</span>
                        <span class="time-slots-date">10 Jan</span>
                    </div>
                    <div class="time-slot selected">
                        <span class="time-slot-time">09:00</span>
                        <span class="time-slot-status available">Disponible</span>
                    </div>
                    <div class="time-slot">
                        <span class="time-slot-time">10:00</span>
                        <span class="time-slot-status available">Disponible</span>
                    </div>
                    <div class="time-slot booked">
                        <span class="time-slot-time">11:00</span>
                        <span class="time-slot-status">Reserve</span>
                    </div>
                    <div class="time-slot">
                        <span class="time-slot-time">14:00</span>
                        <span class="time-slot-status available">Disponible</span>
                    </div>
                </div>

                <div class="notification-widget">
                    <div class="notification-icon">
                        <svg fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/></svg>
                    </div>
                    <div class="notification-content">
                        <h4>Reservation confirmee !</h4>
                        <p>Rappel SMS envoye au client</p>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Features Section -->
    <section class="features-section" id="features">
        <div class="section-header">
            <span class="section-tag">Fonctionnalites</span>
            <h2 class="section-title">Tout pour gerer vos reservations</h2>
            <p class="section-desc">Des outils puissants pour automatiser votre activite et offrir une experience client exceptionnelle.</p>
        </div>

        <div class="features-grid">
            <div class="feature-card">
                <div class="feature-icon blue">
                    <svg fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"/></svg>
                </div>
                <h3 class="feature-title">Calendrier intelligent</h3>
                <p class="feature-desc">Synchronisation avec Google Calendar, Outlook. Gestion des disponibilites en temps reel et des fuseaux horaires.</p>
            </div>

            <div class="feature-card">
                <div class="feature-icon purple">
                    <svg fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 10h18M7 15h1m4 0h1m-7 4h12a3 3 0 003-3V8a3 3 0 00-3-3H6a3 3 0 00-3 3v8a3 3 0 003 3z"/></svg>
                </div>
                <h3 class="feature-title">Paiements integres</h3>
                <p class="feature-desc">Acceptez les paiements en ligne via Stripe ou PayPal. Acomptes, factures automatiques et remboursements.</p>
            </div>

            <div class="feature-card">
                <div class="feature-icon green">
                    <svg fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 12h.01M12 12h.01M16 12h.01M21 12c0 4.418-4.03 8-9 8a9.863 9.863 0 01-4.255-.949L3 20l1.395-3.72C3.512 15.042 3 13.574 3 12c0-4.418 4.03-8 9-8s9 3.582 9 8z"/></svg>
                </div>
                <h3 class="feature-title">Rappels automatiques</h3>
                <p class="feature-desc">SMS et emails de confirmation et de rappel. Reduisez les no-shows de 90% avec nos notifications intelligentes.</p>
            </div>

            <div class="feature-card">
                <div class="feature-icon orange">
                    <svg fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0z"/></svg>
                </div>
                <h3 class="feature-title">Gestion d'equipe</h3>
                <p class="feature-desc">Assignez les rendez-vous a vos collaborateurs. Gerez les plannings et les permissions individuellement.</p>
            </div>

            <div class="feature-card">
                <div class="feature-icon pink">
                    <svg fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 19v-6a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2a2 2 0 002-2zm0 0V9a2 2 0 012-2h2a2 2 0 012 2v10m-6 0a2 2 0 002 2h2a2 2 0 002-2m0 0V5a2 2 0 012-2h2a2 2 0 012 2v14a2 2 0 01-2 2h-2a2 2 0 01-2-2z"/></svg>
                </div>
                <h3 class="feature-title">Analytics detailles</h3>
                <p class="feature-desc">Suivez vos performances avec des tableaux de bord. Taux de conversion, revenus, heures de pointe.</p>
            </div>

            <div class="feature-card">
                <div class="feature-icon blue">
                    <svg fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 20l4-16m4 4l4 4-4 4M6 16l-4-4 4-4"/></svg>
                </div>
                <h3 class="feature-title">Widget integrable</h3>
                <p class="feature-desc">Integrez le calendrier de reservation directement sur votre site web avec quelques lignes de code.</p>
            </div>
        </div>
    </section>

    <!-- Booking Demo Section -->
    <section class="booking-demo" id="demo">
        <div class="section-header">
            <span class="section-tag">Demo interactive</span>
            <h2 class="section-title">Testez l'experience de reservation</h2>
            <p class="section-desc">Decouvrez comment vos clients reserveront en quelques clics.</p>
        </div>

        <div class="booking-container">
            <div class="booking-header">
                <div class="booking-service">
                    <div class="service-avatar">💇</div>
                    <div class="service-info">
                        <h3>Coupe + Brushing</h3>
                        <p>Salon Elegance • 45 minutes</p>
                    </div>
                </div>
                <div class="booking-price">
                    <div class="price-label">A partir de</div>
                    <div class="price-value">45EUR</div>
                </div>
            </div>

            <div class="booking-steps">
                <div class="booking-step completed" data-step="1">
                    <div class="step-number">1</div>
                    <div class="step-label">Service</div>
                </div>
                <div class="booking-step active" data-step="2">
                    <div class="step-number">2</div>
                    <div class="step-label">Date & Heure</div>
                </div>
                <div class="booking-step" data-step="3">
                    <div class="step-number">3</div>
                    <div class="step-label">Informations</div>
                </div>
                <div class="booking-step" data-step="4">
                    <div class="step-number">4</div>
                    <div class="step-label">Confirmation</div>
                </div>
            </div>

            <div class="booking-content">
                <div class="booking-main">
                    <div class="booking-calendar">
                        <div class="calendar-mini-header">
                            <span class="calendar-mini-title">Janvier 2024</span>
                            <div class="calendar-mini-nav">
                                <button><svg width="14" height="14" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7"/></svg></button>
                                <button><svg width="14" height="14" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"/></svg></button>
                            </div>
                        </div>
                        <div class="calendar-week">
                            <div class="day-card unavailable">
                                <div class="day-name">Lun</div>
                                <div class="day-number">8</div>
                                <div class="day-slots">Complet</div>
                            </div>
                            <div class="day-card">
                                <div class="day-name">Mar</div>
                                <div class="day-number">9</div>
                                <div class="day-slots">5 creneaux</div>
                            </div>
                            <div class="day-card selected">
                                <div class="day-name">Mer</div>
                                <div class="day-number">10</div>
                                <div class="day-slots">8 creneaux</div>
                            </div>
                            <div class="day-card">
                                <div class="day-name">Jeu</div>
                                <div class="day-number">11</div>
                                <div class="day-slots">6 creneaux</div>
                            </div>
                            <div class="day-card">
                                <div class="day-name">Ven</div>
                                <div class="day-number">12</div>
                                <div class="day-slots">3 creneaux</div>
                            </div>
                            <div class="day-card">
                                <div class="day-name">Sam</div>
                                <div class="day-number">13</div>
                                <div class="day-slots">4 creneaux</div>
                            </div>
                            <div class="day-card unavailable">
                                <div class="day-name">Dim</div>
                                <div class="day-number">14</div>
                                <div class="day-slots">Ferme</div>
                            </div>
                        </div>
                    </div>

                    <h4 class="time-grid-header">Creneaux disponibles - Mercredi 10 Janvier</h4>
                    <div class="time-grid">
                        <div class="time-option">
                            <div class="time">09:00</div>
                            <div class="availability">Disponible</div>
                        </div>
                        <div class="time-option selected">
                            <div class="time">09:45</div>
                            <div class="availability">Disponible</div>
                        </div>
                        <div class="time-option">
                            <div class="time">10:30</div>
                            <div class="availability">Disponible</div>
                        </div>
                        <div class="time-option unavailable">
                            <div class="time">11:15</div>
                            <div class="availability">Reserve</div>
                        </div>
                        <div class="time-option">
                            <div class="time">14:00</div>
                            <div class="availability">Disponible</div>
                        </div>
                        <div class="time-option">
                            <div class="time">14:45</div>
                            <div class="availability">Disponible</div>
                        </div>
                        <div class="time-option unavailable">
                            <div class="time">15:30</div>
                            <div class="availability">Reserve</div>
                        </div>
                        <div class="time-option">
                            <div class="time">16:15</div>
                            <div class="availability">Disponible</div>
                        </div>
                    </div>
                </div>

                <div class="booking-summary">
                    <h4 class="summary-title">Resume de la reservation</h4>
                    <div class="summary-item">
                        <span class="summary-label">Service</span>
                        <span class="summary-value">Coupe + Brushing</span>
                    </div>
                    <div class="summary-item">
                        <span class="summary-label">Date</span>
                        <span class="summary-value">Mercredi 10 Jan 2024</span>
                    </div>
                    <div class="summary-item">
                        <span class="summary-label">Heure</span>
                        <span class="summary-value">09:45</span>
                    </div>
                    <div class="summary-item">
                        <span class="summary-label">Duree</span>
                        <span class="summary-value">45 minutes</span>
                    </div>
                    <div class="summary-total">
                        <span class="total-label">Total</span>
                        <span class="total-value">45EUR</span>
                    </div>
                    <button class="confirm-btn" onclick="confirmBooking()">Continuer</button>
                    <div class="secure-note">
                        <svg fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z"/></svg>
                        Paiement securise
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Use Cases Section -->
    <section class="usecases-section" id="usecases">
        <div class="section-header">
            <span class="section-tag">Cas d'usage</span>
            <h2 class="section-title">Adapte a tous les metiers</h2>
            <p class="section-desc">BookFlow s'adapte a votre activite, quelle que soit votre profession.</p>
        </div>

        <div class="usecases-grid">
            <div class="usecase-card">
                <div class="usecase-icon">💇‍♀️</div>
                <h3 class="usecase-title">Salons de beaute</h3>
                <p class="usecase-desc">Coiffeurs, estheticiennes, barbiers. Gerez vos services et collaborateurs.</p>
            </div>
            <div class="usecase-card">
                <div class="usecase-icon">🏥</div>
                <h3 class="usecase-title">Sante & Bien-etre</h3>
                <p class="usecase-desc">Medecins, dentistes, kinesitherapeutes, psychologues.</p>
            </div>
            <div class="usecase-card">
                <div class="usecase-icon">🏋️</div>
                <h3 class="usecase-title">Sport & Fitness</h3>
                <p class="usecase-desc">Coachs sportifs, salles de sport, cours collectifs.</p>
            </div>
            <div class="usecase-card">
                <div class="usecase-icon">📚</div>
                <h3 class="usecase-title">Education</h3>
                <p class="usecase-desc">Professeurs particuliers, ecoles de musique, formations.</p>
            </div>
            <div class="usecase-card">
                <div class="usecase-icon">🔧</div>
                <h3 class="usecase-title">Services a domicile</h3>
                <p class="usecase-desc">Plombiers, electriciens, jardiniers, menage.</p>
            </div>
            <div class="usecase-card">
                <div class="usecase-icon">📸</div>
                <h3 class="usecase-title">Photographes</h3>
                <p class="usecase-desc">Seances photo, mariages, evenements, portraits.</p>
            </div>
            <div class="usecase-card">
                <div class="usecase-icon">🍽️</div>
                <h3 class="usecase-title">Restauration</h3>
                <p class="usecase-desc">Restaurants, tables d'hotes, traiteurs.</p>
            </div>
            <div class="usecase-card">
                <div class="usecase-icon">⚖️</div>
                <h3 class="usecase-title">Consultants</h3>
                <p class="usecase-desc">Avocats, comptables, consultants, coachs.</p>
            </div>
        </div>
    </section>

    <!-- Pricing Section -->
    <section class="pricing-section" id="pricing">
        <div class="section-header">
            <span class="section-tag">Tarifs</span>
            <h2 class="section-title">Des plans adaptes a votre activite</h2>
            <p class="section-desc">Commencez gratuitement, evoluez selon vos besoins.</p>
        </div>

        <div class="pricing-toggle">
            <span class="pricing-toggle-label active">Mensuel</span>
            <div class="toggle-switch" onclick="this.classList.toggle('annual')"></div>
            <span class="pricing-toggle-label">Annuel</span>
            <span class="save-badge">-20%</span>
        </div>

        <div class="pricing-grid">
            <div class="pricing-card">
                <h3 class="pricing-name">Solo</h3>
                <div class="pricing-price">
                    <span class="price-currency">EUR</span>
                    <span class="price-value">0</span>
                    <span class="price-period">/mois</span>
                </div>
                <p class="pricing-desc">Pour les independants qui debutent.</p>
                <ul class="pricing-features">
                    <li><svg fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/></svg> 1 calendrier</li>
                    <li><svg fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/></svg> 50 reservations/mois</li>
                    <li><svg fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/></svg> Rappels email</li>
                    <li><svg fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/></svg> Page de reservation</li>
                </ul>
                <button class="pricing-btn">Commencer gratuitement</button>
            </div>

            <div class="pricing-card featured">
                <span class="pricing-badge">Populaire</span>
                <h3 class="pricing-name">Pro</h3>
                <div class="pricing-price">
                    <span class="price-currency">EUR</span>
                    <span class="price-value">29</span>
                    <span class="price-period">/mois</span>
                </div>
                <p class="pricing-desc">Pour les professionnels en croissance.</p>
                <ul class="pricing-features">
                    <li><svg fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/></svg> Calendriers illimites</li>
                    <li><svg fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/></svg> Reservations illimitees</li>
                    <li><svg fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/></svg> Rappels SMS + email</li>
                    <li><svg fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/></svg> Paiements en ligne</li>
                    <li><svg fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/></svg> Widget integrable</li>
                    <li><svg fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/></svg> Support prioritaire</li>
                </ul>
                <button class="pricing-btn">Essai gratuit 14 jours</button>
            </div>

            <div class="pricing-card">
                <h3 class="pricing-name">Business</h3>
                <div class="pricing-price">
                    <span class="price-currency">EUR</span>
                    <span class="price-value">79</span>
                    <span class="price-period">/mois</span>
                </div>
                <p class="pricing-desc">Pour les equipes et entreprises.</p>
                <ul class="pricing-features">
                    <li><svg fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/></svg> Tout dans Pro</li>
                    <li><svg fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/></svg> Multi-utilisateurs</li>
                    <li><svg fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/></svg> Analytics avances</li>
                    <li><svg fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/></svg> API & Webhooks</li>
                    <li><svg fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/></svg> Marque blanche</li>
                    <li><svg fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/></svg> Onboarding dedie</li>
                </ul>
                <button class="pricing-btn">Contacter les ventes</button>
            </div>
        </div>
    </section>

    <!-- Footer -->
    <footer>
        <div class="footer-content">
            <div class="footer-brand">
                <a href="{{ route('demo.plateforme-booking') }}" class="logo">
                    <div class="logo-icon">
                        <svg viewBox="0 0 24 24"><path d="M8 2v4M16 2v4M3 10h18M5 4h14a2 2 0 012 2v14a2 2 0 01-2 2H5a2 2 0 01-2-2V6a2 2 0 012-2z"/></svg>
                    </div>
                    <span class="logo-text">Book<span>Flow</span></span>
                </a>
                <p>La solution de reservation en ligne pour les professionnels. Automatisez vos rendez-vous et concentrez-vous sur votre coeur de metier.</p>
                <div class="footer-social">
                    <a href="#"><svg viewBox="0 0 24 24"><path d="M24 12.073c0-6.627-5.373-12-12-12s-12 5.373-12 12c0 5.99 4.388 10.954 10.125 11.854v-8.385H7.078v-3.47h3.047V9.43c0-3.007 1.792-4.669 4.533-4.669 1.312 0 2.686.235 2.686.235v2.953H15.83c-1.491 0-1.956.925-1.956 1.874v2.25h3.328l-.532 3.47h-2.796v8.385C19.612 23.027 24 18.062 24 12.073z"/></svg></a>
                    <a href="#"><svg viewBox="0 0 24 24"><path d="M23.953 4.57a10 10 0 01-2.825.775 4.958 4.958 0 002.163-2.723c-.951.555-2.005.959-3.127 1.184a4.92 4.92 0 00-8.384 4.482C7.69 8.095 4.067 6.13 1.64 3.162a4.822 4.822 0 00-.666 2.475c0 1.71.87 3.213 2.188 4.096a4.904 4.904 0 01-2.228-.616v.06a4.923 4.923 0 003.946 4.827 4.996 4.996 0 01-2.212.085 4.936 4.936 0 004.604 3.417 9.867 9.867 0 01-6.102 2.105c-.39 0-.779-.023-1.17-.067a13.995 13.995 0 007.557 2.209c9.053 0 13.998-7.496 13.998-13.985 0-.21 0-.42-.015-.63A9.935 9.935 0 0024 4.59z"/></svg></a>
                    <a href="#"><svg viewBox="0 0 24 24"><path d="M20.447 20.452h-3.554v-5.569c0-1.328-.027-3.037-1.852-3.037-1.853 0-2.136 1.445-2.136 2.939v5.667H9.351V9h3.414v1.561h.046c.477-.9 1.637-1.85 3.37-1.85 3.601 0 4.267 2.37 4.267 5.455v6.286zM5.337 7.433c-1.144 0-2.063-.926-2.063-2.065 0-1.138.92-2.063 2.063-2.063 1.14 0 2.064.925 2.064 2.063 0 1.139-.925 2.065-2.064 2.065zm1.782 13.019H3.555V9h3.564v11.452zM22.225 0H1.771C.792 0 0 .774 0 1.729v20.542C0 23.227.792 24 1.771 24h20.451C23.2 24 24 23.227 24 22.271V1.729C24 .774 23.2 0 22.222 0h.003z"/></svg></a>
                </div>
            </div>
            <div class="footer-column">
                <h4>Produit</h4>
                <ul>
                    <li><a href="#">Fonctionnalites</a></li>
                    <li><a href="#">Tarifs</a></li>
                    <li><a href="#">Integrations</a></li>
                    <li><a href="#">API</a></li>
                </ul>
            </div>
            <div class="footer-column">
                <h4>Ressources</h4>
                <ul>
                    <li><a href="#">Documentation</a></li>
                    <li><a href="#">Blog</a></li>
                    <li><a href="#">Guides</a></li>
                    <li><a href="#">Webinaires</a></li>
                </ul>
            </div>
            <div class="footer-column">
                <h4>Support</h4>
                <ul>
                    <li><a href="#">Centre d'aide</a></li>
                    <li><a href="#">Contact</a></li>
                    <li><a href="#">Status</a></li>
                    <li><a href="#">Securite</a></li>
                </ul>
            </div>
        </div>
        <div class="footer-bottom">
            <p>&copy; 2024 BookFlow. Tous droits reserves. Demo par <a href="{{ route('home') }}">Soufiane Simmou</a></p>
        </div>
    </footer>

    <!-- Portfolio Badge -->
    <a href="{{ route('projets') }}" class="portfolio-badge">
        <svg width="16" height="16" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"/></svg>
        Retour Portfolio
    </a>

    <script>
        gsap.registerPlugin(ScrollTrigger);

        // Nav scroll
        window.addEventListener('scroll', () => {
            document.querySelector('.navbar').classList.toggle('scrolled', window.scrollY > 50);
        });

        // Hero animations
        gsap.fromTo('.hero-content', { opacity: 0, x: -50, visibility: 'visible' }, { opacity: 1, x: 0, duration: 1, delay: 0.3 });
        gsap.fromTo('.hero-visual', { opacity: 0, x: 50, visibility: 'visible' }, { opacity: 1, x: 0, duration: 1, delay: 0.5 });

        // Section animations
        gsap.utils.toArray('.section-header').forEach(header => {
            gsap.fromTo(header, { opacity: 0, y: 50, visibility: 'visible' }, {
                scrollTrigger: { trigger: header, start: 'top 80%' },
                opacity: 1, y: 0, duration: 1
            });
        });

        gsap.utils.toArray('.feature-card').forEach((card, i) => {
            gsap.fromTo(card, { opacity: 0, y: 60, visibility: 'visible' }, {
                scrollTrigger: { trigger: card, start: 'top 85%' },
                opacity: 1, y: 0, duration: 0.8, delay: i * 0.1
            });
        });

        gsap.fromTo('.booking-container', { opacity: 0, y: 50, visibility: 'visible' }, {
            scrollTrigger: { trigger: '.booking-container', start: 'top 80%' },
            opacity: 1, y: 0, duration: 1
        });

        gsap.utils.toArray('.usecase-card').forEach((card, i) => {
            gsap.fromTo(card, { opacity: 0, y: 50, visibility: 'visible' }, {
                scrollTrigger: { trigger: card, start: 'top 85%' },
                opacity: 1, y: 0, duration: 0.6, delay: i * 0.08
            });
        });

        gsap.utils.toArray('.pricing-card').forEach((card, i) => {
            gsap.fromTo(card, { opacity: 0, y: 60, visibility: 'visible' }, {
                scrollTrigger: { trigger: card, start: 'top 85%' },
                opacity: 1, y: 0, duration: 0.8, delay: i * 0.15
            });
        });

        // Day card selection
        document.querySelectorAll('.day-card:not(.unavailable)').forEach(card => {
            card.addEventListener('click', () => {
                document.querySelectorAll('.day-card').forEach(c => c.classList.remove('selected'));
                card.classList.add('selected');
            });
        });

        // Time option selection
        document.querySelectorAll('.time-option:not(.unavailable)').forEach(option => {
            option.addEventListener('click', () => {
                document.querySelectorAll('.time-option').forEach(o => o.classList.remove('selected'));
                option.classList.add('selected');
            });
        });

        // Calendar date selection
        document.querySelectorAll('.calendar-date:not(.empty)').forEach(date => {
            date.addEventListener('click', () => {
                document.querySelectorAll('.calendar-date').forEach(d => d.classList.remove('selected'));
                date.classList.add('selected');
            });
        });

        // Confirm booking
        function confirmBooking() {
            const btn = document.querySelector('.confirm-btn');
            btn.textContent = 'Confirmation...';
            btn.style.opacity = '0.7';

            setTimeout(() => {
                btn.textContent = 'Reserve !';
                btn.style.background = 'linear-gradient(135deg, #22c55e, #16a34a)';
                btn.style.opacity = '1';

                // Move to next step
                document.querySelectorAll('.booking-step').forEach(step => {
                    if (step.classList.contains('active')) {
                        step.classList.remove('active');
                        step.classList.add('completed');
                    }
                });
                document.querySelector('.booking-step[data-step="3"]').classList.add('active');

                setTimeout(() => {
                    btn.textContent = 'Continuer';
                    btn.style.background = '';
                }, 2000);
            }, 1500);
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
