<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>MetricsPro | Dashboard Analytics Avance</title>
    <meta name="description" content="Plateforme SaaS d'analytics et business intelligence. Visualisez vos donnees en temps reel.">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link href="https://fonts.googleapis.com/css2?family=DM+Sans:wght@400;500;600;700&family=Space+Grotesk:wght@400;500;600;700&display=swap" rel="stylesheet">
    <script src="https://cdnjs.cloudflare.com/ajax/libs/gsap/3.12.2/gsap.min.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/gsap/3.12.2/ScrollTrigger.min.js"></script>
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        :root {
            --primary: #7c3aed;
            --primary-light: #a78bfa;
            --primary-dark: #5b21b6;
            --secondary: #06b6d4;
            --accent-blue: #3b82f6;
            --accent-green: #10b981;
            --accent-yellow: #f59e0b;
            --accent-red: #ef4444;
            --accent-pink: #ec4899;
            --dark: #0c0a1d;
            --darker: #06050f;
            --card: #13112a;
            --card-light: #1f1b3d;
            --white: #ffffff;
            --gray: #9ca3af;
            --gray-light: #d1d5db;
            --gray-dark: #6b7280;
        }

        html {
            scroll-behavior: smooth;
        }

        body {
            font-family: 'DM Sans', sans-serif;
            background: var(--darker);
            color: var(--white);
            overflow-x: hidden;
        }

        /* Animated Background */
        .bg-mesh {
            position: fixed;
            inset: 0;
            background:
                radial-gradient(ellipse at 0% 0%, rgba(124, 58, 237, 0.15) 0%, transparent 50%),
                radial-gradient(ellipse at 100% 100%, rgba(6, 182, 212, 0.1) 0%, transparent 50%),
                radial-gradient(ellipse at 50% 50%, rgba(236, 72, 153, 0.05) 0%, transparent 50%);
            pointer-events: none;
            z-index: 0;
        }

        /* Navigation - App Style */
        .app-container {
            display: flex;
            min-height: 100vh;
        }

        .sidebar {
            width: 280px;
            background: var(--card);
            border-right: 1px solid rgba(255,255,255,0.05);
            padding: 30px 20px;
            position: fixed;
            top: 0;
            left: 0;
            bottom: 0;
            z-index: 100;
            display: flex;
            flex-direction: column;
        }

        .logo {
            display: flex;
            align-items: center;
            gap: 12px;
            padding: 0 15px;
            margin-bottom: 40px;
        }

        .logo-icon {
            width: 42px;
            height: 42px;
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
            font-family: 'Space Grotesk', sans-serif;
            font-size: 1.4rem;
            font-weight: 700;
        }

        .logo-text span {
            color: var(--primary-light);
        }

        .nav-section {
            margin-bottom: 30px;
        }

        .nav-section-title {
            font-size: 0.7rem;
            font-weight: 600;
            color: var(--gray-dark);
            text-transform: uppercase;
            letter-spacing: 1.5px;
            padding: 0 15px;
            margin-bottom: 15px;
        }

        .nav-item {
            display: flex;
            align-items: center;
            gap: 14px;
            padding: 14px 15px;
            border-radius: 12px;
            color: var(--gray);
            text-decoration: none;
            font-size: 0.95rem;
            font-weight: 500;
            cursor: pointer;
            transition: all 0.2s;
            margin-bottom: 5px;
        }

        .nav-item:hover {
            background: rgba(255,255,255,0.05);
            color: var(--white);
        }

        .nav-item.active {
            background: linear-gradient(135deg, rgba(124, 58, 237, 0.2), rgba(124, 58, 237, 0.1));
            color: var(--primary-light);
        }

        .nav-item svg {
            width: 20px;
            height: 20px;
        }

        .nav-item .badge {
            margin-left: auto;
            background: var(--accent-red);
            color: var(--white);
            font-size: 0.65rem;
            font-weight: 700;
            padding: 3px 8px;
            border-radius: 10px;
        }

        .sidebar-footer {
            margin-top: auto;
            padding: 20px 15px;
            border-top: 1px solid rgba(255,255,255,0.05);
        }

        .user-info {
            display: flex;
            align-items: center;
            gap: 12px;
        }

        .user-avatar {
            width: 42px;
            height: 42px;
            border-radius: 12px;
            background: linear-gradient(135deg, var(--accent-pink), var(--primary));
            display: flex;
            align-items: center;
            justify-content: center;
            font-weight: 700;
            font-size: 0.9rem;
        }

        .user-details h4 {
            font-size: 0.9rem;
            font-weight: 600;
            margin-bottom: 2px;
        }

        .user-details p {
            font-size: 0.75rem;
            color: var(--gray-dark);
        }

        /* Main Content */
        .main-content {
            flex: 1;
            margin-left: 280px;
            padding: 30px 40px;
            position: relative;
            z-index: 10;
        }

        .top-bar {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 35px;
        }

        .page-title h1 {
            font-family: 'Space Grotesk', sans-serif;
            font-size: 1.8rem;
            font-weight: 700;
            margin-bottom: 5px;
        }

        .page-title p {
            color: var(--gray);
            font-size: 0.9rem;
        }

        .top-actions {
            display: flex;
            gap: 15px;
            align-items: center;
        }

        .search-box {
            background: var(--card);
            border: 1px solid rgba(255,255,255,0.08);
            border-radius: 12px;
            padding: 12px 18px;
            display: flex;
            align-items: center;
            gap: 12px;
            width: 280px;
        }

        .search-box svg {
            width: 18px;
            height: 18px;
            color: var(--gray-dark);
        }

        .search-box input {
            background: none;
            border: none;
            color: var(--white);
            font-size: 0.9rem;
            width: 100%;
            outline: none;
        }

        .search-box input::placeholder {
            color: var(--gray-dark);
        }

        .btn-icon {
            width: 46px;
            height: 46px;
            background: var(--card);
            border: 1px solid rgba(255,255,255,0.08);
            border-radius: 12px;
            display: flex;
            align-items: center;
            justify-content: center;
            cursor: pointer;
            transition: all 0.2s;
            position: relative;
        }

        .btn-icon:hover {
            background: var(--card-light);
        }

        .btn-icon svg {
            width: 20px;
            height: 20px;
            color: var(--gray);
        }

        .btn-icon .notification-dot {
            position: absolute;
            top: 10px;
            right: 10px;
            width: 10px;
            height: 10px;
            background: var(--accent-red);
            border-radius: 50%;
            border: 2px solid var(--card);
        }

        .date-picker {
            background: var(--card);
            border: 1px solid rgba(255,255,255,0.08);
            border-radius: 12px;
            padding: 12px 18px;
            display: flex;
            align-items: center;
            gap: 10px;
            color: var(--gray);
            font-size: 0.9rem;
            cursor: pointer;
            transition: all 0.2s;
        }

        .date-picker:hover {
            border-color: var(--primary);
        }

        .date-picker svg {
            width: 18px;
            height: 18px;
        }

        /* Stats Cards */
        .stats-grid {
            display: grid;
            grid-template-columns: repeat(4, 1fr);
            gap: 25px;
            margin-bottom: 30px;
        }

        .stat-card {
            background: var(--card);
            border: 1px solid rgba(255,255,255,0.05);
            border-radius: 20px;
            padding: 28px;
            position: relative;
            overflow: hidden;
            transition: all 0.3s;
        }

        .stat-card:hover {
            transform: translateY(-5px);
            border-color: rgba(124, 58, 237, 0.3);
        }

        .stat-card::before {
            content: '';
            position: absolute;
            top: 0;
            right: 0;
            width: 150px;
            height: 150px;
            border-radius: 50%;
            filter: blur(60px);
            opacity: 0.15;
        }

        .stat-card.purple::before { background: var(--primary); }
        .stat-card.blue::before { background: var(--accent-blue); }
        .stat-card.green::before { background: var(--accent-green); }
        .stat-card.yellow::before { background: var(--accent-yellow); }

        .stat-header {
            display: flex;
            justify-content: space-between;
            align-items: flex-start;
            margin-bottom: 20px;
        }

        .stat-icon {
            width: 50px;
            height: 50px;
            border-radius: 14px;
            display: flex;
            align-items: center;
            justify-content: center;
        }

        .stat-icon.purple { background: rgba(124, 58, 237, 0.2); }
        .stat-icon.blue { background: rgba(59, 130, 246, 0.2); }
        .stat-icon.green { background: rgba(16, 185, 129, 0.2); }
        .stat-icon.yellow { background: rgba(245, 158, 11, 0.2); }

        .stat-icon svg {
            width: 24px;
            height: 24px;
        }

        .stat-icon.purple svg { stroke: var(--primary-light); }
        .stat-icon.blue svg { stroke: var(--accent-blue); }
        .stat-icon.green svg { stroke: var(--accent-green); }
        .stat-icon.yellow svg { stroke: var(--accent-yellow); }

        .stat-trend {
            display: flex;
            align-items: center;
            gap: 5px;
            font-size: 0.8rem;
            font-weight: 600;
            padding: 5px 10px;
            border-radius: 8px;
        }

        .stat-trend.up {
            background: rgba(16, 185, 129, 0.15);
            color: var(--accent-green);
        }

        .stat-trend.down {
            background: rgba(239, 68, 68, 0.15);
            color: var(--accent-red);
        }

        .stat-trend svg {
            width: 14px;
            height: 14px;
        }

        .stat-value {
            font-family: 'Space Grotesk', sans-serif;
            font-size: 2.4rem;
            font-weight: 700;
            margin-bottom: 8px;
            position: relative;
        }

        .stat-label {
            color: var(--gray);
            font-size: 0.9rem;
        }

        /* Charts Section */
        .charts-section {
            display: grid;
            grid-template-columns: 2fr 1fr;
            gap: 25px;
            margin-bottom: 30px;
        }

        .chart-card {
            background: var(--card);
            border: 1px solid rgba(255,255,255,0.05);
            border-radius: 20px;
            padding: 28px;
        }

        .chart-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 25px;
        }

        .chart-title {
            font-family: 'Space Grotesk', sans-serif;
            font-size: 1.2rem;
            font-weight: 600;
        }

        .chart-tabs {
            display: flex;
            gap: 5px;
            background: rgba(0,0,0,0.3);
            padding: 5px;
            border-radius: 10px;
        }

        .chart-tab {
            padding: 8px 16px;
            border-radius: 8px;
            font-size: 0.8rem;
            font-weight: 500;
            color: var(--gray);
            cursor: pointer;
            transition: all 0.2s;
        }

        .chart-tab.active {
            background: var(--primary);
            color: var(--white);
        }

        .chart-tab:hover:not(.active) {
            color: var(--white);
        }

        /* Line Chart */
        .line-chart {
            height: 300px;
            position: relative;
        }

        .chart-grid {
            position: absolute;
            inset: 0;
            display: flex;
            flex-direction: column;
            justify-content: space-between;
        }

        .chart-grid-line {
            border-bottom: 1px dashed rgba(255,255,255,0.05);
            position: relative;
        }

        .chart-grid-line::before {
            content: attr(data-value);
            position: absolute;
            left: -45px;
            top: -8px;
            font-size: 0.75rem;
            color: var(--gray-dark);
        }

        .chart-svg {
            position: absolute;
            inset: 0;
            width: 100%;
            height: 100%;
        }

        .chart-line {
            fill: none;
            stroke-width: 3;
            stroke-linecap: round;
            stroke-linejoin: round;
        }

        .chart-line.primary {
            stroke: var(--primary);
        }

        .chart-line.secondary {
            stroke: var(--secondary);
        }

        .chart-area {
            opacity: 0.15;
        }

        .chart-area.primary {
            fill: url(#gradientPrimary);
        }

        .chart-area.secondary {
            fill: url(#gradientSecondary);
        }

        .chart-x-labels {
            display: flex;
            justify-content: space-between;
            margin-top: 15px;
            padding: 0 10px;
        }

        .chart-x-label {
            font-size: 0.75rem;
            color: var(--gray-dark);
        }

        .chart-legend {
            display: flex;
            gap: 25px;
            margin-top: 20px;
        }

        .legend-item {
            display: flex;
            align-items: center;
            gap: 8px;
            font-size: 0.85rem;
            color: var(--gray);
        }

        .legend-dot {
            width: 10px;
            height: 10px;
            border-radius: 50%;
        }

        .legend-dot.primary { background: var(--primary); }
        .legend-dot.secondary { background: var(--secondary); }

        /* Donut Chart */
        .donut-card {
            display: flex;
            flex-direction: column;
        }

        .donut-container {
            flex: 1;
            display: flex;
            align-items: center;
            justify-content: center;
            position: relative;
        }

        .donut-svg {
            width: 220px;
            height: 220px;
            transform: rotate(-90deg);
        }

        .donut-segment {
            fill: none;
            stroke-width: 30;
            transition: all 0.3s;
        }

        .donut-segment:hover {
            stroke-width: 35;
        }

        .donut-center {
            position: absolute;
            text-align: center;
        }

        .donut-value {
            font-family: 'Space Grotesk', sans-serif;
            font-size: 2.5rem;
            font-weight: 700;
        }

        .donut-label {
            font-size: 0.85rem;
            color: var(--gray);
        }

        .donut-legend {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 15px;
            margin-top: 20px;
        }

        .donut-legend-item {
            display: flex;
            align-items: center;
            gap: 10px;
        }

        .donut-legend-color {
            width: 12px;
            height: 12px;
            border-radius: 4px;
        }

        .donut-legend-text {
            font-size: 0.85rem;
            color: var(--gray);
        }

        .donut-legend-value {
            margin-left: auto;
            font-weight: 600;
            font-size: 0.9rem;
        }

        /* Bottom Section */
        .bottom-section {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 25px;
        }

        .data-table-card {
            background: var(--card);
            border: 1px solid rgba(255,255,255,0.05);
            border-radius: 20px;
            padding: 28px;
        }

        .table-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 25px;
        }

        .table-title {
            font-family: 'Space Grotesk', sans-serif;
            font-size: 1.2rem;
            font-weight: 600;
        }

        .view-all {
            color: var(--primary-light);
            font-size: 0.85rem;
            font-weight: 500;
            text-decoration: none;
            cursor: pointer;
            transition: color 0.2s;
        }

        .view-all:hover {
            color: var(--primary);
        }

        .data-table {
            width: 100%;
        }

        .data-table th {
            text-align: left;
            padding: 12px 0;
            font-size: 0.75rem;
            font-weight: 600;
            color: var(--gray-dark);
            text-transform: uppercase;
            letter-spacing: 1px;
            border-bottom: 1px solid rgba(255,255,255,0.08);
        }

        .data-table td {
            padding: 16px 0;
            font-size: 0.9rem;
            border-bottom: 1px solid rgba(255,255,255,0.05);
        }

        .data-table tr:last-child td {
            border-bottom: none;
        }

        .product-cell {
            display: flex;
            align-items: center;
            gap: 12px;
        }

        .product-thumb {
            width: 42px;
            height: 42px;
            border-radius: 10px;
            background: linear-gradient(135deg, var(--primary), var(--secondary));
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 1.2rem;
        }

        .product-name {
            font-weight: 600;
        }

        .product-category {
            font-size: 0.8rem;
            color: var(--gray-dark);
        }

        .status-badge {
            display: inline-flex;
            align-items: center;
            gap: 6px;
            padding: 6px 12px;
            border-radius: 8px;
            font-size: 0.8rem;
            font-weight: 500;
        }

        .status-badge.success {
            background: rgba(16, 185, 129, 0.15);
            color: var(--accent-green);
        }

        .status-badge.warning {
            background: rgba(245, 158, 11, 0.15);
            color: var(--accent-yellow);
        }

        .status-badge.error {
            background: rgba(239, 68, 68, 0.15);
            color: var(--accent-red);
        }

        .status-badge::before {
            content: '';
            width: 6px;
            height: 6px;
            border-radius: 50%;
            background: currentColor;
        }

        /* Activity Feed */
        .activity-feed {
            background: var(--card);
            border: 1px solid rgba(255,255,255,0.05);
            border-radius: 20px;
            padding: 28px;
        }

        .activity-list {
            display: flex;
            flex-direction: column;
            gap: 20px;
        }

        .activity-item {
            display: flex;
            gap: 15px;
            position: relative;
        }

        .activity-item::before {
            content: '';
            position: absolute;
            left: 20px;
            top: 45px;
            bottom: -20px;
            width: 2px;
            background: rgba(255,255,255,0.05);
        }

        .activity-item:last-child::before {
            display: none;
        }

        .activity-avatar {
            width: 42px;
            height: 42px;
            border-radius: 50%;
            flex-shrink: 0;
            display: flex;
            align-items: center;
            justify-content: center;
            font-weight: 700;
            font-size: 0.85rem;
        }

        .activity-avatar.purple { background: rgba(124, 58, 237, 0.2); color: var(--primary-light); }
        .activity-avatar.blue { background: rgba(59, 130, 246, 0.2); color: var(--accent-blue); }
        .activity-avatar.green { background: rgba(16, 185, 129, 0.2); color: var(--accent-green); }
        .activity-avatar.pink { background: rgba(236, 72, 153, 0.2); color: var(--accent-pink); }

        .activity-content {
            flex: 1;
        }

        .activity-text {
            font-size: 0.9rem;
            line-height: 1.5;
            margin-bottom: 5px;
        }

        .activity-text strong {
            font-weight: 600;
        }

        .activity-time {
            font-size: 0.8rem;
            color: var(--gray-dark);
        }

        /* Portfolio Badge */
        .portfolio-badge {
            position: fixed;
            bottom: 30px;
            right: 30px;
            background: linear-gradient(135deg, var(--primary), var(--primary-dark));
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
            box-shadow: 0 20px 40px rgba(124, 58, 237, 0.3);
        }

        /* Animations */
        .stat-card, .chart-card, .data-table-card, .activity-feed {
            visibility: hidden;
        }

        /* Bar Chart Mini */
        .bar-chart-mini {
            display: flex;
            align-items: flex-end;
            gap: 8px;
            height: 60px;
            margin-top: 15px;
        }

        .mini-bar {
            flex: 1;
            background: rgba(124, 58, 237, 0.2);
            border-radius: 4px;
            transition: all 0.3s;
        }

        .mini-bar:hover {
            background: var(--primary);
        }

        /* Responsive */
        @media (max-width: 1400px) {
            .stats-grid {
                grid-template-columns: repeat(2, 1fr);
            }
            .charts-section {
                grid-template-columns: 1fr;
            }
            .bottom-section {
                grid-template-columns: 1fr;
            }
        }

        @media (max-width: 1024px) {
            .sidebar {
                transform: translateX(-100%);
                transition: transform 0.3s;
            }
            .sidebar.open {
                transform: translateX(0);
            }
            .main-content {
                margin-left: 0;
                padding: 20px;
            }
            .top-bar {
                flex-direction: column;
                gap: 20px;
                align-items: flex-start;
            }
            .top-actions {
                width: 100%;
                flex-wrap: wrap;
            }
            .search-box {
                flex: 1;
                min-width: 200px;
            }
        }

        @media (max-width: 768px) {
            .stats-grid {
                grid-template-columns: 1fr;
            }
            .stat-value {
                font-size: 2rem;
            }
            .donut-svg {
                width: 180px;
                height: 180px;
            }
            .donut-legend {
                grid-template-columns: 1fr;
            }
            .data-table {
                font-size: 0.85rem;
            }
            .product-thumb {
                width: 36px;
                height: 36px;
            }
            .portfolio-badge {
                bottom: 20px;
                right: 20px;
                padding: 12px 20px;
                font-size: 0.8rem;
            }
        }

        /* Menu Toggle Mobile */
        .menu-toggle {
            display: none;
            position: fixed;
            top: 20px;
            left: 20px;
            width: 46px;
            height: 46px;
            background: var(--card);
            border: 1px solid rgba(255,255,255,0.08);
            border-radius: 12px;
            align-items: center;
            justify-content: center;
            cursor: pointer;
            z-index: 200;
        }

        .menu-toggle svg {
            width: 24px;
            height: 24px;
            color: var(--white);
        }

        @media (max-width: 1024px) {
            .menu-toggle {
                display: flex;
            }
        }

        .sidebar-overlay {
            display: none;
            position: fixed;
            inset: 0;
            background: rgba(0,0,0,0.5);
            z-index: 90;
        }

        .sidebar-overlay.open {
            display: block;
        }
    </style>
</head>
<body>
    <div class="bg-mesh"></div>

    <!-- Menu Toggle Mobile -->
    <button class="menu-toggle" onclick="toggleSidebar()">
        <svg fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16"/></svg>
    </button>

    <div class="sidebar-overlay" onclick="toggleSidebar()"></div>

    <div class="app-container">
        <!-- Sidebar -->
        <aside class="sidebar">
            <div class="logo">
                <div class="logo-icon">
                    <svg viewBox="0 0 24 24"><path d="M9 19v-6a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2a2 2 0 002-2zm0 0V9a2 2 0 012-2h2a2 2 0 012 2v10m-6 0a2 2 0 002 2h2a2 2 0 002-2m0 0V5a2 2 0 012-2h2a2 2 0 012 2v14a2 2 0 01-2 2h-2a2 2 0 01-2-2z"/></svg>
                </div>
                <span class="logo-text">Metrics<span>Pro</span></span>
            </div>

            <nav>
                <div class="nav-section">
                    <div class="nav-section-title">Menu Principal</div>
                    <a href="{{ route('demo.dashboard-analytics') }}" class="nav-item active">
                        <svg fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2H6a2 2 0 01-2-2V6zM14 6a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2h-2a2 2 0 01-2-2V6zM4 16a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2H6a2 2 0 01-2-2v-2zM14 16a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2h-2a2 2 0 01-2-2v-2z"/></svg>
                        Dashboard
                    </a>
                    <a href="{{ route('demo.dashboard-analytics') }}" class="nav-item">
                        <svg fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 19v-6a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2a2 2 0 002-2zm0 0V9a2 2 0 012-2h2a2 2 0 012 2v10m-6 0a2 2 0 002 2h2a2 2 0 002-2m0 0V5a2 2 0 012-2h2a2 2 0 012 2v14a2 2 0 01-2 2h-2a2 2 0 01-2-2z"/></svg>
                        Analytics
                    </a>
                    <a href="{{ route('demo.dashboard-analytics.rapports') }}" class="nav-item">
                        <svg fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2m-3 7h3m-3 4h3m-6-4h.01M9 16h.01"/></svg>
                        Reports
                        <span class="badge">3</span>
                    </a>
                    <a href="{{ route('demo.dashboard-analytics.utilisateurs') }}" class="nav-item">
                        <svg fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"/></svg>
                        Audience
                    </a>
                </div>

                <div class="nav-section">
                    <div class="nav-section-title">Donnees</div>
                    <a href="#" class="nav-item">
                        <svg fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 3h2l.4 2M7 13h10l4-8H5.4M7 13L5.4 5M7 13l-2.293 2.293c-.63.63-.184 1.707.707 1.707H17m0 0a2 2 0 100 4 2 2 0 000-4zm-8 2a2 2 0 11-4 0 2 2 0 014 0z"/></svg>
                        Conversions
                    </a>
                    <a href="#" class="nav-item">
                        <svg fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V7m0 1v8m0 0v1m0-1c-1.11 0-2.08-.402-2.599-1M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                        Revenus
                    </a>
                    <a href="#" class="nav-item">
                        <svg fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 7h8m0 0v8m0-8l-8 8-4-4-6 6"/></svg>
                        Performance
                    </a>
                </div>

                <div class="nav-section">
                    <div class="nav-section-title">Configuration</div>
                    <a href="#" class="nav-item">
                        <svg fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 4a2 2 0 114 0v1a1 1 0 001 1h3a1 1 0 011 1v3a1 1 0 01-1 1h-1a2 2 0 100 4h1a1 1 0 011 1v3a1 1 0 01-1 1h-3a1 1 0 01-1-1v-1a2 2 0 10-4 0v1a1 1 0 01-1 1H7a1 1 0 01-1-1v-3a1 1 0 00-1-1H4a2 2 0 110-4h1a1 1 0 001-1V7a1 1 0 011-1h3a1 1 0 001-1V4z"/></svg>
                        Integrations
                    </a>
                    <a href="#" class="nav-item">
                        <svg fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10.325 4.317c.426-1.756 2.924-1.756 3.35 0a1.724 1.724 0 002.573 1.066c1.543-.94 3.31.826 2.37 2.37a1.724 1.724 0 001.065 2.572c1.756.426 1.756 2.924 0 3.35a1.724 1.724 0 00-1.066 2.573c.94 1.543-.826 3.31-2.37 2.37a1.724 1.724 0 00-2.572 1.065c-.426 1.756-2.924 1.756-3.35 0a1.724 1.724 0 00-2.573-1.066c-1.543.94-3.31-.826-2.37-2.37a1.724 1.724 0 00-1.065-2.572c-1.756-.426-1.756-2.924 0-3.35a1.724 1.724 0 001.066-2.573c-.94-1.543.826-3.31 2.37-2.37.996.608 2.296.07 2.572-1.065z"/><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/></svg>
                        Parametres
                    </a>
                </div>
            </nav>

            <div class="sidebar-footer">
                <div class="user-info">
                    <div class="user-avatar">SS</div>
                    <div class="user-details">
                        <h4>Soufiane S.</h4>
                        <p>Admin</p>
                    </div>
                </div>
            </div>
        </aside>

        <!-- Main Content -->
        <main class="main-content">
            <div class="top-bar">
                <div class="page-title">
                    <h1>Dashboard</h1>
                    <p>Vue d'ensemble de vos metriques</p>
                </div>
                <div class="top-actions">
                    <div class="search-box">
                        <svg fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/></svg>
                        <input type="text" placeholder="Rechercher...">
                    </div>
                    <div class="btn-icon">
                        <svg fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 17h5l-1.405-1.405A2.032 2.032 0 0118 14.158V11a6.002 6.002 0 00-4-5.659V5a2 2 0 10-4 0v.341C7.67 6.165 6 8.388 6 11v3.159c0 .538-.214 1.055-.595 1.436L4 17h5m6 0v1a3 3 0 11-6 0v-1m6 0H9"/></svg>
                        <span class="notification-dot"></span>
                    </div>
                    <div class="date-picker">
                        <svg fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"/></svg>
                        Jan 1 - Jan 31, 2024
                    </div>
                </div>
            </div>

            <!-- Stats Grid -->
            <div class="stats-grid">
                <div class="stat-card purple">
                    <div class="stat-header">
                        <div class="stat-icon purple">
                            <svg fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"/></svg>
                        </div>
                        <div class="stat-trend up">
                            <svg fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 7h8m0 0v8m0-8l-8 8-4-4-6 6"/></svg>
                            +12.5%
                        </div>
                    </div>
                    <div class="stat-value">245,842</div>
                    <div class="stat-label">Visiteurs uniques</div>
                    <div class="bar-chart-mini">
                        <div class="mini-bar" style="height: 40%;"></div>
                        <div class="mini-bar" style="height: 65%;"></div>
                        <div class="mini-bar" style="height: 45%;"></div>
                        <div class="mini-bar" style="height: 80%;"></div>
                        <div class="mini-bar" style="height: 55%;"></div>
                        <div class="mini-bar" style="height: 90%;"></div>
                        <div class="mini-bar" style="height: 70%;"></div>
                    </div>
                </div>

                <div class="stat-card blue">
                    <div class="stat-header">
                        <div class="stat-icon blue">
                            <svg fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V7m0 1v8m0 0v1m0-1c-1.11 0-2.08-.402-2.599-1M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                        </div>
                        <div class="stat-trend up">
                            <svg fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 7h8m0 0v8m0-8l-8 8-4-4-6 6"/></svg>
                            +8.2%
                        </div>
                    </div>
                    <div class="stat-value">EUR 127,450</div>
                    <div class="stat-label">Revenus totaux</div>
                    <div class="bar-chart-mini">
                        <div class="mini-bar" style="height: 60%; background: rgba(59, 130, 246, 0.2);"></div>
                        <div class="mini-bar" style="height: 75%; background: rgba(59, 130, 246, 0.2);"></div>
                        <div class="mini-bar" style="height: 50%; background: rgba(59, 130, 246, 0.2);"></div>
                        <div class="mini-bar" style="height: 85%; background: rgba(59, 130, 246, 0.2);"></div>
                        <div class="mini-bar" style="height: 65%; background: rgba(59, 130, 246, 0.2);"></div>
                        <div class="mini-bar" style="height: 95%; background: rgba(59, 130, 246, 0.2);"></div>
                        <div class="mini-bar" style="height: 80%; background: rgba(59, 130, 246, 0.2);"></div>
                    </div>
                </div>

                <div class="stat-card green">
                    <div class="stat-header">
                        <div class="stat-icon green">
                            <svg fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 3h2l.4 2M7 13h10l4-8H5.4M7 13L5.4 5M7 13l-2.293 2.293c-.63.63-.184 1.707.707 1.707H17m0 0a2 2 0 100 4 2 2 0 000-4zm-8 2a2 2 0 11-4 0 2 2 0 014 0z"/></svg>
                        </div>
                        <div class="stat-trend up">
                            <svg fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 7h8m0 0v8m0-8l-8 8-4-4-6 6"/></svg>
                            +5.7%
                        </div>
                    </div>
                    <div class="stat-value">3,847</div>
                    <div class="stat-label">Conversions</div>
                    <div class="bar-chart-mini">
                        <div class="mini-bar" style="height: 55%; background: rgba(16, 185, 129, 0.2);"></div>
                        <div class="mini-bar" style="height: 70%; background: rgba(16, 185, 129, 0.2);"></div>
                        <div class="mini-bar" style="height: 60%; background: rgba(16, 185, 129, 0.2);"></div>
                        <div class="mini-bar" style="height: 90%; background: rgba(16, 185, 129, 0.2);"></div>
                        <div class="mini-bar" style="height: 75%; background: rgba(16, 185, 129, 0.2);"></div>
                        <div class="mini-bar" style="height: 85%; background: rgba(16, 185, 129, 0.2);"></div>
                        <div class="mini-bar" style="height: 95%; background: rgba(16, 185, 129, 0.2);"></div>
                    </div>
                </div>

                <div class="stat-card yellow">
                    <div class="stat-header">
                        <div class="stat-icon yellow">
                            <svg fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                        </div>
                        <div class="stat-trend down">
                            <svg fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 17h8m0 0V9m0 8l-8-8-4 4-6-6"/></svg>
                            -2.3%
                        </div>
                    </div>
                    <div class="stat-value">4m 32s</div>
                    <div class="stat-label">Duree moyenne session</div>
                    <div class="bar-chart-mini">
                        <div class="mini-bar" style="height: 80%; background: rgba(245, 158, 11, 0.2);"></div>
                        <div class="mini-bar" style="height: 75%; background: rgba(245, 158, 11, 0.2);"></div>
                        <div class="mini-bar" style="height: 70%; background: rgba(245, 158, 11, 0.2);"></div>
                        <div class="mini-bar" style="height: 65%; background: rgba(245, 158, 11, 0.2);"></div>
                        <div class="mini-bar" style="height: 60%; background: rgba(245, 158, 11, 0.2);"></div>
                        <div class="mini-bar" style="height: 55%; background: rgba(245, 158, 11, 0.2);"></div>
                        <div class="mini-bar" style="height: 50%; background: rgba(245, 158, 11, 0.2);"></div>
                    </div>
                </div>
            </div>

            <!-- Charts Section -->
            <div class="charts-section">
                <div class="chart-card">
                    <div class="chart-header">
                        <h3 class="chart-title">Trafic & Conversions</h3>
                        <div class="chart-tabs">
                            <span class="chart-tab active">7 jours</span>
                            <span class="chart-tab">30 jours</span>
                            <span class="chart-tab">90 jours</span>
                        </div>
                    </div>
                    <div class="line-chart">
                        <div class="chart-grid">
                            <div class="chart-grid-line" data-value="40K"></div>
                            <div class="chart-grid-line" data-value="30K"></div>
                            <div class="chart-grid-line" data-value="20K"></div>
                            <div class="chart-grid-line" data-value="10K"></div>
                            <div class="chart-grid-line" data-value="0"></div>
                        </div>
                        <svg class="chart-svg" viewBox="0 0 700 300" preserveAspectRatio="none">
                            <defs>
                                <linearGradient id="gradientPrimary" x1="0%" y1="0%" x2="0%" y2="100%">
                                    <stop offset="0%" style="stop-color: var(--primary); stop-opacity: 0.3"/>
                                    <stop offset="100%" style="stop-color: var(--primary); stop-opacity: 0"/>
                                </linearGradient>
                                <linearGradient id="gradientSecondary" x1="0%" y1="0%" x2="0%" y2="100%">
                                    <stop offset="0%" style="stop-color: var(--secondary); stop-opacity: 0.3"/>
                                    <stop offset="100%" style="stop-color: var(--secondary); stop-opacity: 0"/>
                                </linearGradient>
                            </defs>
                            <path class="chart-area primary" d="M0,250 L100,200 L200,180 L300,120 L400,150 L500,80 L600,100 L700,60 L700,300 L0,300 Z"/>
                            <path class="chart-line primary" d="M0,250 L100,200 L200,180 L300,120 L400,150 L500,80 L600,100 L700,60"/>
                            <path class="chart-area secondary" d="M0,270 L100,250 L200,230 L300,200 L400,220 L500,180 L600,190 L700,150 L700,300 L0,300 Z"/>
                            <path class="chart-line secondary" d="M0,270 L100,250 L200,230 L300,200 L400,220 L500,180 L600,190 L700,150"/>
                        </svg>
                    </div>
                    <div class="chart-x-labels">
                        <span class="chart-x-label">Lun</span>
                        <span class="chart-x-label">Mar</span>
                        <span class="chart-x-label">Mer</span>
                        <span class="chart-x-label">Jeu</span>
                        <span class="chart-x-label">Ven</span>
                        <span class="chart-x-label">Sam</span>
                        <span class="chart-x-label">Dim</span>
                    </div>
                    <div class="chart-legend">
                        <div class="legend-item">
                            <span class="legend-dot primary"></span>
                            Visiteurs
                        </div>
                        <div class="legend-item">
                            <span class="legend-dot secondary"></span>
                            Conversions
                        </div>
                    </div>
                </div>

                <div class="chart-card donut-card">
                    <div class="chart-header">
                        <h3 class="chart-title">Sources de trafic</h3>
                    </div>
                    <div class="donut-container">
                        <svg class="donut-svg" viewBox="0 0 100 100">
                            <circle class="donut-segment" cx="50" cy="50" r="35" stroke="var(--primary)" stroke-dasharray="77 143" stroke-dashoffset="0"/>
                            <circle class="donut-segment" cx="50" cy="50" r="35" stroke="var(--secondary)" stroke-dasharray="55 165" stroke-dashoffset="-77"/>
                            <circle class="donut-segment" cx="50" cy="50" r="35" stroke="var(--accent-green)" stroke-dasharray="44 176" stroke-dashoffset="-132"/>
                            <circle class="donut-segment" cx="50" cy="50" r="35" stroke="var(--accent-yellow)" stroke-dasharray="44 176" stroke-dashoffset="-176"/>
                        </svg>
                        <div class="donut-center">
                            <div class="donut-value">245K</div>
                            <div class="donut-label">Total visiteurs</div>
                        </div>
                    </div>
                    <div class="donut-legend">
                        <div class="donut-legend-item">
                            <div class="donut-legend-color" style="background: var(--primary);"></div>
                            <span class="donut-legend-text">Organique</span>
                            <span class="donut-legend-value">35%</span>
                        </div>
                        <div class="donut-legend-item">
                            <div class="donut-legend-color" style="background: var(--secondary);"></div>
                            <span class="donut-legend-text">Direct</span>
                            <span class="donut-legend-value">25%</span>
                        </div>
                        <div class="donut-legend-item">
                            <div class="donut-legend-color" style="background: var(--accent-green);"></div>
                            <span class="donut-legend-text">Social</span>
                            <span class="donut-legend-value">20%</span>
                        </div>
                        <div class="donut-legend-item">
                            <div class="donut-legend-color" style="background: var(--accent-yellow);"></div>
                            <span class="donut-legend-text">Referral</span>
                            <span class="donut-legend-value">20%</span>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Bottom Section -->
            <div class="bottom-section">
                <div class="data-table-card">
                    <div class="table-header">
                        <h3 class="table-title">Top Produits</h3>
                        <span class="view-all">Voir tout</span>
                    </div>
                    <table class="data-table">
                        <thead>
                            <tr>
                                <th>Produit</th>
                                <th>Ventes</th>
                                <th>Revenus</th>
                                <th>Status</th>
                            </tr>
                        </thead>
                        <tbody>
                            <tr>
                                <td>
                                    <div class="product-cell">
                                        <div class="product-thumb">📊</div>
                                        <div>
                                            <div class="product-name">Analytics Pro</div>
                                            <div class="product-category">SaaS</div>
                                        </div>
                                    </div>
                                </td>
                                <td>2,458</td>
                                <td>EUR 48,920</td>
                                <td><span class="status-badge success">En hausse</span></td>
                            </tr>
                            <tr>
                                <td>
                                    <div class="product-cell">
                                        <div class="product-thumb">🎯</div>
                                        <div>
                                            <div class="product-name">Marketing Suite</div>
                                            <div class="product-category">SaaS</div>
                                        </div>
                                    </div>
                                </td>
                                <td>1,892</td>
                                <td>EUR 35,640</td>
                                <td><span class="status-badge success">En hausse</span></td>
                            </tr>
                            <tr>
                                <td>
                                    <div class="product-cell">
                                        <div class="product-thumb">⚡</div>
                                        <div>
                                            <div class="product-name">Speed Optimizer</div>
                                            <div class="product-category">Plugin</div>
                                        </div>
                                    </div>
                                </td>
                                <td>1,245</td>
                                <td>EUR 24,900</td>
                                <td><span class="status-badge warning">Stable</span></td>
                            </tr>
                            <tr>
                                <td>
                                    <div class="product-cell">
                                        <div class="product-thumb">🔒</div>
                                        <div>
                                            <div class="product-name">Security Shield</div>
                                            <div class="product-category">Plugin</div>
                                        </div>
                                    </div>
                                </td>
                                <td>892</td>
                                <td>EUR 17,840</td>
                                <td><span class="status-badge error">En baisse</span></td>
                            </tr>
                        </tbody>
                    </table>
                </div>

                <div class="activity-feed">
                    <div class="table-header">
                        <h3 class="table-title">Activite recente</h3>
                        <span class="view-all">Voir tout</span>
                    </div>
                    <div class="activity-list">
                        <div class="activity-item">
                            <div class="activity-avatar purple">MA</div>
                            <div class="activity-content">
                                <p class="activity-text"><strong>Marie A.</strong> a complete un achat de <strong>EUR 149</strong></p>
                                <span class="activity-time">Il y a 5 minutes</span>
                            </div>
                        </div>
                        <div class="activity-item">
                            <div class="activity-avatar blue">TL</div>
                            <div class="activity-content">
                                <p class="activity-text"><strong>Thomas L.</strong> s'est inscrit a la newsletter</p>
                                <span class="activity-time">Il y a 12 minutes</span>
                            </div>
                        </div>
                        <div class="activity-item">
                            <div class="activity-avatar green">SB</div>
                            <div class="activity-content">
                                <p class="activity-text"><strong>Sophie B.</strong> a laisse un avis <strong>5 etoiles</strong></p>
                                <span class="activity-time">Il y a 28 minutes</span>
                            </div>
                        </div>
                        <div class="activity-item">
                            <div class="activity-avatar pink">JD</div>
                            <div class="activity-content">
                                <p class="activity-text"><strong>Jean D.</strong> a upgrade vers le plan <strong>Pro</strong></p>
                                <span class="activity-time">Il y a 45 minutes</span>
                            </div>
                        </div>
                        <div class="activity-item">
                            <div class="activity-avatar purple">LC</div>
                            <div class="activity-content">
                                <p class="activity-text"><strong>Lea C.</strong> a demande un remboursement</p>
                                <span class="activity-time">Il y a 1 heure</span>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </main>
    </div>

    <!-- Portfolio Badge -->
    <a href="{{ route('projets') }}" class="portfolio-badge">
        <svg width="16" height="16" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"/></svg>
        Retour Portfolio
    </a>

    <script>
        gsap.registerPlugin(ScrollTrigger);

        // Animate stat cards
        gsap.utils.toArray('.stat-card').forEach((card, i) => {
            gsap.fromTo(card, { opacity: 0, y: 30, visibility: 'visible' }, {
                opacity: 1, y: 0, duration: 0.6, delay: 0.2 + i * 0.1
            });
        });

        // Animate chart cards
        gsap.utils.toArray('.chart-card').forEach((card, i) => {
            gsap.fromTo(card, { opacity: 0, y: 30, visibility: 'visible' }, {
                opacity: 1, y: 0, duration: 0.6, delay: 0.6 + i * 0.15
            });
        });

        // Animate bottom section
        gsap.fromTo('.data-table-card', { opacity: 0, y: 30, visibility: 'visible' }, {
            opacity: 1, y: 0, duration: 0.6, delay: 1
        });

        gsap.fromTo('.activity-feed', { opacity: 0, y: 30, visibility: 'visible' }, {
            opacity: 1, y: 0, duration: 0.6, delay: 1.15
        });

        // Chart tab switching
        document.querySelectorAll('.chart-tab').forEach(tab => {
            tab.addEventListener('click', () => {
                document.querySelectorAll('.chart-tab').forEach(t => t.classList.remove('active'));
                tab.classList.add('active');
            });
        });

        // Sidebar toggle for mobile
        function toggleSidebar() {
            document.querySelector('.sidebar').classList.toggle('open');
            document.querySelector('.sidebar-overlay').classList.toggle('open');
        }

        // Nav item click
        document.querySelectorAll('.nav-item').forEach(item => {
            item.addEventListener('click', (e) => {
                e.preventDefault();
                document.querySelectorAll('.nav-item').forEach(i => i.classList.remove('active'));
                item.classList.add('active');
            });
        });

        // Animate numbers
        function animateValue(element, start, end, duration) {
            let startTimestamp = null;
            const step = (timestamp) => {
                if (!startTimestamp) startTimestamp = timestamp;
                const progress = Math.min((timestamp - startTimestamp) / duration, 1);
                const value = Math.floor(progress * (end - start) + start);
                element.textContent = element.dataset.prefix || '' + value.toLocaleString() + (element.dataset.suffix || '');
                if (progress < 1) {
                    window.requestAnimationFrame(step);
                }
            };
            window.requestAnimationFrame(step);
        }
    </script>
</body>
</html>
