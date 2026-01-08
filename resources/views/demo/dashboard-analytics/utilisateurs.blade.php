<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Utilisateurs - DataPulse Analytics</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <script src="https://cdnjs.cloudflare.com/ajax/libs/gsap/3.12.2/gsap.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        :root {
            --bg-primary: #0a0a0f;
            --bg-secondary: #12121a;
            --bg-tertiary: #1a1a25;
            --accent-cyan: #00d4ff;
            --accent-purple: #8b5cf6;
            --accent-pink: #ec4899;
            --accent-green: #10b981;
            --accent-orange: #f59e0b;
            --accent-red: #ef4444;
            --text-primary: #ffffff;
            --text-secondary: #94a3b8;
            --border: rgba(255,255,255,0.08);
        }

        body {
            font-family: 'Inter', sans-serif;
            background: var(--bg-primary);
            color: var(--text-primary);
            min-height: 100vh;
        }

        /* Layout */
        .layout {
            display: flex;
            min-height: 100vh;
        }

        /* Sidebar */
        .sidebar {
            width: 260px;
            background: var(--bg-secondary);
            border-right: 1px solid var(--border);
            padding: 24px;
            position: fixed;
            height: 100vh;
            overflow-y: auto;
        }

        .logo {
            display: flex;
            align-items: center;
            gap: 12px;
            margin-bottom: 40px;
        }

        .logo-icon {
            width: 40px;
            height: 40px;
            background: linear-gradient(135deg, var(--accent-cyan), var(--accent-purple));
            border-radius: 10px;
            display: flex;
            align-items: center;
            justify-content: center;
        }

        .logo-icon svg {
            width: 22px;
            height: 22px;
            stroke: white;
        }

        .logo-text {
            font-weight: 700;
            font-size: 18px;
        }

        .nav-section {
            margin-bottom: 32px;
        }

        .nav-label {
            font-size: 11px;
            font-weight: 600;
            color: var(--text-secondary);
            text-transform: uppercase;
            letter-spacing: 1px;
            margin-bottom: 12px;
        }

        .nav-item {
            display: flex;
            align-items: center;
            gap: 12px;
            padding: 12px 16px;
            border-radius: 10px;
            color: var(--text-secondary);
            text-decoration: none;
            font-size: 14px;
            font-weight: 500;
            transition: all 0.2s ease;
            margin-bottom: 4px;
        }

        .nav-item:hover {
            background: var(--bg-tertiary);
            color: var(--text-primary);
        }

        .nav-item.active {
            background: linear-gradient(135deg, rgba(0,212,255,0.15), rgba(139,92,246,0.15));
            color: var(--accent-cyan);
        }

        .nav-item svg {
            width: 20px;
            height: 20px;
        }

        /* Main Content */
        .main-content {
            flex: 1;
            margin-left: 260px;
            padding: 32px;
        }

        /* Header */
        .page-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 32px;
        }

        .page-title {
            font-size: 28px;
            font-weight: 700;
        }

        .header-actions {
            display: flex;
            gap: 12px;
        }

        .btn {
            padding: 10px 20px;
            border-radius: 10px;
            font-size: 14px;
            font-weight: 500;
            cursor: pointer;
            transition: all 0.2s ease;
            display: inline-flex;
            align-items: center;
            gap: 8px;
            border: none;
        }

        .btn-primary {
            background: linear-gradient(135deg, var(--accent-cyan), var(--accent-purple));
            color: white;
        }

        .btn-primary:hover {
            transform: translateY(-2px);
            box-shadow: 0 10px 30px rgba(0,212,255,0.3);
        }

        .btn-secondary {
            background: var(--bg-tertiary);
            color: var(--text-primary);
            border: 1px solid var(--border);
        }

        .btn-secondary:hover {
            background: rgba(255,255,255,0.1);
        }

        .btn svg {
            width: 18px;
            height: 18px;
        }

        /* Stats Grid */
        .stats-grid {
            display: grid;
            grid-template-columns: repeat(4, 1fr);
            gap: 20px;
            margin-bottom: 32px;
        }

        .stat-card {
            background: var(--bg-secondary);
            border: 1px solid var(--border);
            border-radius: 16px;
            padding: 24px;
            position: relative;
            overflow: hidden;
        }

        .stat-card::before {
            content: '';
            position: absolute;
            top: 0;
            right: 0;
            width: 100px;
            height: 100px;
            border-radius: 50%;
            opacity: 0.1;
            transform: translate(30%, -30%);
        }

        .stat-card.cyan::before { background: var(--accent-cyan); }
        .stat-card.purple::before { background: var(--accent-purple); }
        .stat-card.green::before { background: var(--accent-green); }
        .stat-card.pink::before { background: var(--accent-pink); }

        .stat-header {
            display: flex;
            justify-content: space-between;
            align-items: flex-start;
            margin-bottom: 16px;
        }

        .stat-icon {
            width: 44px;
            height: 44px;
            border-radius: 12px;
            display: flex;
            align-items: center;
            justify-content: center;
        }

        .stat-icon.cyan { background: rgba(0,212,255,0.15); }
        .stat-icon.purple { background: rgba(139,92,246,0.15); }
        .stat-icon.green { background: rgba(16,185,129,0.15); }
        .stat-icon.pink { background: rgba(236,72,153,0.15); }

        .stat-icon svg {
            width: 22px;
            height: 22px;
        }

        .stat-icon.cyan svg { stroke: var(--accent-cyan); }
        .stat-icon.purple svg { stroke: var(--accent-purple); }
        .stat-icon.green svg { stroke: var(--accent-green); }
        .stat-icon.pink svg { stroke: var(--accent-pink); }

        .stat-trend {
            display: flex;
            align-items: center;
            gap: 4px;
            font-size: 12px;
            font-weight: 600;
            padding: 4px 8px;
            border-radius: 20px;
        }

        .stat-trend.up {
            background: rgba(16,185,129,0.15);
            color: var(--accent-green);
        }

        .stat-trend.down {
            background: rgba(239,68,68,0.15);
            color: var(--accent-red);
        }

        .stat-trend svg {
            width: 14px;
            height: 14px;
        }

        .stat-value {
            font-size: 32px;
            font-weight: 700;
            margin-bottom: 4px;
        }

        .stat-label {
            font-size: 14px;
            color: var(--text-secondary);
        }

        /* Content Grid */
        .content-grid {
            display: grid;
            grid-template-columns: 1fr 400px;
            gap: 24px;
            margin-bottom: 32px;
        }

        /* Users Table */
        .table-card {
            background: var(--bg-secondary);
            border: 1px solid var(--border);
            border-radius: 16px;
            overflow: hidden;
        }

        .table-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            padding: 20px 24px;
            border-bottom: 1px solid var(--border);
        }

        .table-title {
            font-size: 18px;
            font-weight: 600;
        }

        .table-actions {
            display: flex;
            gap: 12px;
        }

        .search-box {
            display: flex;
            align-items: center;
            gap: 8px;
            background: var(--bg-tertiary);
            border: 1px solid var(--border);
            border-radius: 8px;
            padding: 8px 16px;
        }

        .search-box svg {
            width: 18px;
            height: 18px;
            stroke: var(--text-secondary);
        }

        .search-box input {
            background: transparent;
            border: none;
            color: var(--text-primary);
            font-size: 14px;
            width: 180px;
        }

        .search-box input:focus {
            outline: none;
        }

        .filter-btn {
            width: 40px;
            height: 40px;
            background: var(--bg-tertiary);
            border: 1px solid var(--border);
            border-radius: 8px;
            display: flex;
            align-items: center;
            justify-content: center;
            cursor: pointer;
            transition: all 0.2s ease;
        }

        .filter-btn:hover {
            background: rgba(255,255,255,0.1);
        }

        .filter-btn svg {
            width: 18px;
            height: 18px;
            stroke: var(--text-secondary);
        }

        .users-table {
            width: 100%;
        }

        .users-table th {
            text-align: left;
            padding: 14px 24px;
            font-size: 12px;
            font-weight: 600;
            color: var(--text-secondary);
            text-transform: uppercase;
            letter-spacing: 0.5px;
            background: var(--bg-tertiary);
        }

        .users-table td {
            padding: 16px 24px;
            border-bottom: 1px solid var(--border);
            font-size: 14px;
        }

        .users-table tr:hover td {
            background: rgba(0,212,255,0.03);
        }

        .user-cell {
            display: flex;
            align-items: center;
            gap: 12px;
        }

        .user-avatar {
            width: 40px;
            height: 40px;
            border-radius: 10px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-weight: 600;
            font-size: 14px;
        }

        .user-info {
            display: flex;
            flex-direction: column;
        }

        .user-name {
            font-weight: 500;
        }

        .user-email {
            font-size: 13px;
            color: var(--text-secondary);
        }

        .status-badge {
            display: inline-flex;
            align-items: center;
            gap: 6px;
            padding: 6px 12px;
            border-radius: 20px;
            font-size: 12px;
            font-weight: 500;
        }

        .status-active {
            background: rgba(16,185,129,0.15);
            color: var(--accent-green);
        }

        .status-inactive {
            background: rgba(148,163,184,0.15);
            color: var(--text-secondary);
        }

        .status-pending {
            background: rgba(245,158,11,0.15);
            color: var(--accent-orange);
        }

        .status-dot {
            width: 6px;
            height: 6px;
            border-radius: 50%;
            background: currentColor;
        }

        .activity-bar {
            width: 100px;
            height: 8px;
            background: var(--bg-tertiary);
            border-radius: 4px;
            overflow: hidden;
        }

        .activity-bar-fill {
            height: 100%;
            border-radius: 4px;
            transition: width 0.3s ease;
        }

        .activity-high { background: var(--accent-green); }
        .activity-medium { background: var(--accent-orange); }
        .activity-low { background: var(--accent-red); }

        .action-btns {
            display: flex;
            gap: 8px;
        }

        .action-btn {
            width: 32px;
            height: 32px;
            background: var(--bg-tertiary);
            border: 1px solid var(--border);
            border-radius: 6px;
            display: flex;
            align-items: center;
            justify-content: center;
            cursor: pointer;
            transition: all 0.2s ease;
        }

        .action-btn:hover {
            background: var(--accent-cyan);
            border-color: var(--accent-cyan);
        }

        .action-btn svg {
            width: 16px;
            height: 16px;
            stroke: var(--text-secondary);
        }

        .action-btn:hover svg {
            stroke: white;
        }

        /* Pagination */
        .table-footer {
            display: flex;
            justify-content: space-between;
            align-items: center;
            padding: 16px 24px;
            border-top: 1px solid var(--border);
        }

        .pagination-info {
            font-size: 14px;
            color: var(--text-secondary);
        }

        .pagination {
            display: flex;
            gap: 4px;
        }

        .pagination-btn {
            width: 36px;
            height: 36px;
            background: var(--bg-tertiary);
            border: 1px solid var(--border);
            border-radius: 8px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 14px;
            color: var(--text-secondary);
            cursor: pointer;
            transition: all 0.2s ease;
        }

        .pagination-btn:hover {
            background: rgba(255,255,255,0.1);
            color: var(--text-primary);
        }

        .pagination-btn.active {
            background: var(--accent-cyan);
            border-color: var(--accent-cyan);
            color: white;
        }

        .pagination-btn svg {
            width: 16px;
            height: 16px;
        }

        /* Activity Feed */
        .activity-card {
            background: var(--bg-secondary);
            border: 1px solid var(--border);
            border-radius: 16px;
            overflow: hidden;
        }

        .activity-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            padding: 20px 24px;
            border-bottom: 1px solid var(--border);
        }

        .activity-title {
            font-size: 18px;
            font-weight: 600;
        }

        .activity-filter {
            background: var(--bg-tertiary);
            border: 1px solid var(--border);
            border-radius: 8px;
            padding: 8px 14px;
            color: var(--text-primary);
            font-size: 13px;
            cursor: pointer;
        }

        .activity-list {
            max-height: 500px;
            overflow-y: auto;
        }

        .activity-item {
            display: flex;
            gap: 16px;
            padding: 16px 24px;
            border-bottom: 1px solid var(--border);
            transition: background 0.2s ease;
        }

        .activity-item:hover {
            background: rgba(0,212,255,0.03);
        }

        .activity-icon {
            width: 40px;
            height: 40px;
            border-radius: 10px;
            display: flex;
            align-items: center;
            justify-content: center;
            flex-shrink: 0;
        }

        .activity-icon.login { background: rgba(16,185,129,0.15); }
        .activity-icon.signup { background: rgba(0,212,255,0.15); }
        .activity-icon.purchase { background: rgba(139,92,246,0.15); }
        .activity-icon.action { background: rgba(236,72,153,0.15); }
        .activity-icon.alert { background: rgba(245,158,11,0.15); }

        .activity-icon svg {
            width: 20px;
            height: 20px;
        }

        .activity-icon.login svg { stroke: var(--accent-green); }
        .activity-icon.signup svg { stroke: var(--accent-cyan); }
        .activity-icon.purchase svg { stroke: var(--accent-purple); }
        .activity-icon.action svg { stroke: var(--accent-pink); }
        .activity-icon.alert svg { stroke: var(--accent-orange); }

        .activity-content {
            flex: 1;
        }

        .activity-text {
            font-size: 14px;
            line-height: 1.5;
            margin-bottom: 4px;
        }

        .activity-text strong {
            color: var(--accent-cyan);
        }

        .activity-time {
            font-size: 12px;
            color: var(--text-secondary);
        }

        /* Charts Row */
        .charts-row {
            display: grid;
            grid-template-columns: repeat(2, 1fr);
            gap: 24px;
        }

        .chart-card {
            background: var(--bg-secondary);
            border: 1px solid var(--border);
            border-radius: 16px;
            padding: 24px;
        }

        .chart-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 20px;
        }

        .chart-title {
            font-size: 16px;
            font-weight: 600;
        }

        .chart-legend {
            display: flex;
            gap: 16px;
        }

        .legend-item {
            display: flex;
            align-items: center;
            gap: 6px;
            font-size: 12px;
            color: var(--text-secondary);
        }

        .legend-dot {
            width: 8px;
            height: 8px;
            border-radius: 50%;
        }

        .chart-container {
            height: 250px;
        }

        /* User Detail Modal */
        .modal-overlay {
            position: fixed;
            inset: 0;
            background: rgba(0,0,0,0.8);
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

        .modal {
            background: var(--bg-secondary);
            border: 1px solid var(--border);
            border-radius: 20px;
            width: 600px;
            max-width: 90%;
            max-height: 90vh;
            overflow-y: auto;
            transform: scale(0.9) translateY(20px);
            transition: transform 0.3s ease;
        }

        .modal-overlay.active .modal {
            transform: scale(1) translateY(0);
        }

        .modal-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            padding: 24px;
            border-bottom: 1px solid var(--border);
        }

        .modal-title {
            font-size: 18px;
            font-weight: 600;
        }

        .modal-close {
            width: 36px;
            height: 36px;
            background: var(--bg-tertiary);
            border: none;
            border-radius: 10px;
            cursor: pointer;
            display: flex;
            align-items: center;
            justify-content: center;
            transition: all 0.2s ease;
        }

        .modal-close:hover {
            background: rgba(255,255,255,0.1);
        }

        .modal-close svg {
            width: 20px;
            height: 20px;
            stroke: var(--text-secondary);
        }

        .modal-body {
            padding: 24px;
        }

        .user-profile {
            display: flex;
            gap: 20px;
            margin-bottom: 24px;
        }

        .profile-avatar {
            width: 80px;
            height: 80px;
            border-radius: 16px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 28px;
            font-weight: 700;
            background: linear-gradient(135deg, var(--accent-cyan), var(--accent-purple));
        }

        .profile-info {
            flex: 1;
        }

        .profile-name {
            font-size: 20px;
            font-weight: 600;
            margin-bottom: 4px;
        }

        .profile-email {
            color: var(--text-secondary);
            margin-bottom: 12px;
        }

        .profile-tags {
            display: flex;
            gap: 8px;
        }

        .profile-tag {
            font-size: 12px;
            padding: 4px 12px;
            border-radius: 20px;
            background: var(--bg-tertiary);
        }

        .profile-tag.premium {
            background: rgba(139,92,246,0.15);
            color: var(--accent-purple);
        }

        .user-stats-grid {
            display: grid;
            grid-template-columns: repeat(3, 1fr);
            gap: 16px;
            margin-bottom: 24px;
        }

        .user-stat {
            background: var(--bg-tertiary);
            border-radius: 12px;
            padding: 16px;
            text-align: center;
        }

        .user-stat-value {
            font-size: 24px;
            font-weight: 700;
            color: var(--accent-cyan);
        }

        .user-stat-label {
            font-size: 12px;
            color: var(--text-secondary);
            margin-top: 4px;
        }

        .user-sessions {
            margin-bottom: 24px;
        }

        .sessions-title {
            font-size: 14px;
            font-weight: 600;
            margin-bottom: 12px;
        }

        .session-item {
            display: flex;
            justify-content: space-between;
            align-items: center;
            padding: 12px;
            background: var(--bg-tertiary);
            border-radius: 10px;
            margin-bottom: 8px;
        }

        .session-info {
            display: flex;
            align-items: center;
            gap: 12px;
        }

        .session-icon {
            width: 32px;
            height: 32px;
            background: var(--bg-primary);
            border-radius: 8px;
            display: flex;
            align-items: center;
            justify-content: center;
        }

        .session-icon svg {
            width: 16px;
            height: 16px;
            stroke: var(--text-secondary);
        }

        .session-details {
            font-size: 13px;
        }

        .session-device {
            font-weight: 500;
        }

        .session-location {
            color: var(--text-secondary);
            font-size: 12px;
        }

        .session-status {
            font-size: 12px;
            color: var(--accent-green);
        }

        .modal-footer {
            display: flex;
            gap: 12px;
            justify-content: flex-end;
            padding: 24px;
            border-top: 1px solid var(--border);
        }

        /* Responsive */
        @media (max-width: 1200px) {
            .content-grid {
                grid-template-columns: 1fr;
            }

            .stats-grid {
                grid-template-columns: repeat(2, 1fr);
            }

            .charts-row {
                grid-template-columns: 1fr;
            }
        }

        @media (max-width: 768px) {
            .sidebar {
                display: none;
            }

            .main-content {
                margin-left: 0;
                padding: 16px;
            }

            .page-header {
                flex-direction: column;
                gap: 16px;
                align-items: flex-start;
            }

            .stats-grid {
                grid-template-columns: 1fr;
            }

            .table-actions {
                flex-direction: column;
            }

            .user-stats-grid {
                grid-template-columns: 1fr;
            }
        }
    </style>
</head>
<body>
    <div class="layout">
        <!-- Sidebar -->
        <aside class="sidebar">
            <div class="logo">
                <div class="logo-icon">
                    <svg fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 19v-6a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2a2 2 0 002-2zm0 0V9a2 2 0 012-2h2a2 2 0 012 2v10m-6 0a2 2 0 002 2h2a2 2 0 002-2m0 0V5a2 2 0 012-2h2a2 2 0 012 2v14a2 2 0 01-2 2h-2a2 2 0 01-2-2z"/>
                    </svg>
                </div>
                <span class="logo-text">DataPulse</span>
            </div>

            <nav>
                <div class="nav-section">
                    <div class="nav-label">Principal</div>
                    <a href="{{ route('dashboard-analytics') }}" class="nav-item">
                        <svg fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2H6a2 2 0 01-2-2V6zM14 6a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2h-2a2 2 0 01-2-2V6zM4 16a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2H6a2 2 0 01-2-2v-2zM14 16a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2h-2a2 2 0 01-2-2v-2z"/></svg>
                        <span>Dashboard</span>
                    </a>
                    <a href="{{ route('dashboard-analytics.rapports') }}" class="nav-item">
                        <svg fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 17v-2m3 2v-4m3 4v-6m2 10H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/></svg>
                        <span>Rapports</span>
                    </a>
                    <a href="{{ route('dashboard-analytics.utilisateurs') }}" class="nav-item active">
                        <svg fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4.354a4 4 0 110 5.292M15 21H3v-1a6 6 0 0112 0v1zm0 0h6v-1a6 6 0 00-9-5.197M13 7a4 4 0 11-8 0 4 4 0 018 0z"/></svg>
                        <span>Utilisateurs</span>
                    </a>
                </div>

                <div class="nav-section">
                    <div class="nav-label">Analyse</div>
                    <a href="#" class="nav-item">
                        <svg fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 7h8m0 0v8m0-8l-8 8-4-4-6 6"/></svg>
                        <span>Tendances</span>
                    </a>
                    <a href="#" class="nav-item">
                        <svg fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 3.055A9.001 9.001 0 1020.945 13H11V3.055z"/><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M20.488 9H15V3.512A9.025 9.025 0 0120.488 9z"/></svg>
                        <span>Segments</span>
                    </a>
                </div>
            </nav>
        </aside>

        <!-- Main Content -->
        <main class="main-content">
            <!-- Header -->
            <div class="page-header">
                <h1 class="page-title">Utilisateurs</h1>
                <div class="header-actions">
                    <button class="btn btn-secondary">
                        <svg fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16v1a3 3 0 003 3h10a3 3 0 003-3v-1m-4-8l-4-4m0 0L8 8m4-4v12"/></svg>
                        Exporter
                    </button>
                    <button class="btn btn-primary">
                        <svg fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/></svg>
                        Inviter
                    </button>
                </div>
            </div>

            <!-- Stats Grid -->
            <div class="stats-grid">
                <div class="stat-card cyan">
                    <div class="stat-header">
                        <div class="stat-icon cyan">
                            <svg fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0zm6 3a2 2 0 11-4 0 2 2 0 014 0zM7 10a2 2 0 11-4 0 2 2 0 014 0z"/></svg>
                        </div>
                        <span class="stat-trend up">
                            <svg fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 10l7-7m0 0l7 7m-7-7v18"/></svg>
                            +12%
                        </span>
                    </div>
                    <div class="stat-value">24,582</div>
                    <div class="stat-label">Total utilisateurs</div>
                </div>

                <div class="stat-card green">
                    <div class="stat-header">
                        <div class="stat-icon green">
                            <svg fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5.636 18.364a9 9 0 010-12.728m12.728 0a9 9 0 010 12.728m-9.9-2.829a5 5 0 010-7.07m7.072 0a5 5 0 010 7.07M13 12a1 1 0 11-2 0 1 1 0 012 0z"/></svg>
                        </div>
                        <span class="stat-trend up">
                            <svg fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 10l7-7m0 0l7 7m-7-7v18"/></svg>
                            +8%
                        </span>
                    </div>
                    <div class="stat-value">3,847</div>
                    <div class="stat-label">Utilisateurs actifs</div>
                </div>

                <div class="stat-card purple">
                    <div class="stat-header">
                        <div class="stat-icon purple">
                            <svg fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M18 9v3m0 0v3m0-3h3m-3 0h-3m-2-5a4 4 0 11-8 0 4 4 0 018 0zM3 20a6 6 0 0112 0v1H3v-1z"/></svg>
                        </div>
                        <span class="stat-trend up">
                            <svg fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 10l7-7m0 0l7 7m-7-7v18"/></svg>
                            +24%
                        </span>
                    </div>
                    <div class="stat-value">1,284</div>
                    <div class="stat-label">Nouveaux ce mois</div>
                </div>

                <div class="stat-card pink">
                    <div class="stat-header">
                        <div class="stat-icon pink">
                            <svg fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11.049 2.927c.3-.921 1.603-.921 1.902 0l1.519 4.674a1 1 0 00.95.69h4.915c.969 0 1.371 1.24.588 1.81l-3.976 2.888a1 1 0 00-.363 1.118l1.518 4.674c.3.922-.755 1.688-1.538 1.118l-3.976-2.888a1 1 0 00-1.176 0l-3.976 2.888c-.783.57-1.838-.197-1.538-1.118l1.518-4.674a1 1 0 00-.363-1.118l-3.976-2.888c-.784-.57-.38-1.81.588-1.81h4.914a1 1 0 00.951-.69l1.519-4.674z"/></svg>
                        </div>
                        <span class="stat-trend down">
                            <svg fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 14l-7 7m0 0l-7-7m7 7V3"/></svg>
                            -3%
                        </span>
                    </div>
                    <div class="stat-value">2.4%</div>
                    <div class="stat-label">Taux de churn</div>
                </div>
            </div>

            <!-- Content Grid -->
            <div class="content-grid">
                <!-- Users Table -->
                <div class="table-card">
                    <div class="table-header">
                        <h3 class="table-title">Liste des utilisateurs</h3>
                        <div class="table-actions">
                            <div class="search-box">
                                <svg fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/></svg>
                                <input type="text" placeholder="Rechercher..." id="userSearch" oninput="searchUsers()">
                            </div>
                            <button class="filter-btn" onclick="toggleFilter()">
                                <svg fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 4a1 1 0 011-1h16a1 1 0 011 1v2.586a1 1 0 01-.293.707l-6.414 6.414a1 1 0 00-.293.707V17l-4 4v-6.586a1 1 0 00-.293-.707L3.293 7.293A1 1 0 013 6.586V4z"/></svg>
                            </button>
                        </div>
                    </div>
                    <table class="users-table">
                        <thead>
                            <tr>
                                <th>Utilisateur</th>
                                <th>Statut</th>
                                <th>Activité</th>
                                <th>Inscrit</th>
                                <th>Actions</th>
                            </tr>
                        </thead>
                        <tbody id="usersTableBody">
                            <tr onclick="openUserModal('marie')">
                                <td>
                                    <div class="user-cell">
                                        <div class="user-avatar" style="background: linear-gradient(135deg, #00d4ff, #8b5cf6);">MD</div>
                                        <div class="user-info">
                                            <span class="user-name">Marie Dupont</span>
                                            <span class="user-email">marie.dupont@email.com</span>
                                        </div>
                                    </div>
                                </td>
                                <td><span class="status-badge status-active"><span class="status-dot"></span>Actif</span></td>
                                <td>
                                    <div class="activity-bar">
                                        <div class="activity-bar-fill activity-high" style="width: 85%;"></div>
                                    </div>
                                </td>
                                <td>12 Jan 2024</td>
                                <td>
                                    <div class="action-btns">
                                        <button class="action-btn" title="Voir"><svg fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"/></svg></button>
                                        <button class="action-btn" title="Modifier"><svg fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"/></svg></button>
                                    </div>
                                </td>
                            </tr>
                            <tr onclick="openUserModal('thomas')">
                                <td>
                                    <div class="user-cell">
                                        <div class="user-avatar" style="background: linear-gradient(135deg, #10b981, #06b6d4);">TM</div>
                                        <div class="user-info">
                                            <span class="user-name">Thomas Martin</span>
                                            <span class="user-email">t.martin@company.fr</span>
                                        </div>
                                    </div>
                                </td>
                                <td><span class="status-badge status-active"><span class="status-dot"></span>Actif</span></td>
                                <td>
                                    <div class="activity-bar">
                                        <div class="activity-bar-fill activity-high" style="width: 92%;"></div>
                                    </div>
                                </td>
                                <td>8 Jan 2024</td>
                                <td>
                                    <div class="action-btns">
                                        <button class="action-btn" title="Voir"><svg fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"/></svg></button>
                                        <button class="action-btn" title="Modifier"><svg fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"/></svg></button>
                                    </div>
                                </td>
                            </tr>
                            <tr onclick="openUserModal('sophie')">
                                <td>
                                    <div class="user-cell">
                                        <div class="user-avatar" style="background: linear-gradient(135deg, #ec4899, #f97316);">SB</div>
                                        <div class="user-info">
                                            <span class="user-name">Sophie Bernard</span>
                                            <span class="user-email">sophie.b@startup.io</span>
                                        </div>
                                    </div>
                                </td>
                                <td><span class="status-badge status-pending"><span class="status-dot"></span>En attente</span></td>
                                <td>
                                    <div class="activity-bar">
                                        <div class="activity-bar-fill activity-medium" style="width: 45%;"></div>
                                    </div>
                                </td>
                                <td>15 Jan 2024</td>
                                <td>
                                    <div class="action-btns">
                                        <button class="action-btn" title="Voir"><svg fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"/></svg></button>
                                        <button class="action-btn" title="Modifier"><svg fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"/></svg></button>
                                    </div>
                                </td>
                            </tr>
                            <tr onclick="openUserModal('lucas')">
                                <td>
                                    <div class="user-cell">
                                        <div class="user-avatar" style="background: linear-gradient(135deg, #8b5cf6, #06b6d4);">LR</div>
                                        <div class="user-info">
                                            <span class="user-name">Lucas Rousseau</span>
                                            <span class="user-email">lucas.r@gmail.com</span>
                                        </div>
                                    </div>
                                </td>
                                <td><span class="status-badge status-inactive"><span class="status-dot"></span>Inactif</span></td>
                                <td>
                                    <div class="activity-bar">
                                        <div class="activity-bar-fill activity-low" style="width: 12%;"></div>
                                    </div>
                                </td>
                                <td>3 Dec 2023</td>
                                <td>
                                    <div class="action-btns">
                                        <button class="action-btn" title="Voir"><svg fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"/></svg></button>
                                        <button class="action-btn" title="Modifier"><svg fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"/></svg></button>
                                    </div>
                                </td>
                            </tr>
                            <tr onclick="openUserModal('emma')">
                                <td>
                                    <div class="user-cell">
                                        <div class="user-avatar" style="background: linear-gradient(135deg, #f59e0b, #ef4444);">EL</div>
                                        <div class="user-info">
                                            <span class="user-name">Emma Lefebvre</span>
                                            <span class="user-email">emma.l@agency.com</span>
                                        </div>
                                    </div>
                                </td>
                                <td><span class="status-badge status-active"><span class="status-dot"></span>Actif</span></td>
                                <td>
                                    <div class="activity-bar">
                                        <div class="activity-bar-fill activity-high" style="width: 78%;"></div>
                                    </div>
                                </td>
                                <td>10 Jan 2024</td>
                                <td>
                                    <div class="action-btns">
                                        <button class="action-btn" title="Voir"><svg fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"/></svg></button>
                                        <button class="action-btn" title="Modifier"><svg fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"/></svg></button>
                                    </div>
                                </td>
                            </tr>
                        </tbody>
                    </table>
                    <div class="table-footer">
                        <span class="pagination-info">Affichage 1-5 sur 24,582</span>
                        <div class="pagination">
                            <button class="pagination-btn"><svg fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7"/></svg></button>
                            <button class="pagination-btn active">1</button>
                            <button class="pagination-btn">2</button>
                            <button class="pagination-btn">3</button>
                            <button class="pagination-btn">...</button>
                            <button class="pagination-btn">100</button>
                            <button class="pagination-btn"><svg fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"/></svg></button>
                        </div>
                    </div>
                </div>

                <!-- Activity Feed -->
                <div class="activity-card">
                    <div class="activity-header">
                        <h3 class="activity-title">Activité récente</h3>
                        <select class="activity-filter">
                            <option>Toutes</option>
                            <option>Connexions</option>
                            <option>Inscriptions</option>
                            <option>Achats</option>
                        </select>
                    </div>
                    <div class="activity-list">
                        <div class="activity-item">
                            <div class="activity-icon login">
                                <svg fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 16l-4-4m0 0l4-4m-4 4h14m-5 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h7a3 3 0 013 3v1"/></svg>
                            </div>
                            <div class="activity-content">
                                <p class="activity-text"><strong>Marie Dupont</strong> s'est connectée depuis Paris</p>
                                <span class="activity-time">Il y a 2 min</span>
                            </div>
                        </div>
                        <div class="activity-item">
                            <div class="activity-icon signup">
                                <svg fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M18 9v3m0 0v3m0-3h3m-3 0h-3m-2-5a4 4 0 11-8 0 4 4 0 018 0zM3 20a6 6 0 0112 0v1H3v-1z"/></svg>
                            </div>
                            <div class="activity-content">
                                <p class="activity-text"><strong>Nouveau compte</strong> créé par Pierre Leroy</p>
                                <span class="activity-time">Il y a 15 min</span>
                            </div>
                        </div>
                        <div class="activity-item">
                            <div class="activity-icon purchase">
                                <svg fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 3h2l.4 2M7 13h10l4-8H5.4M7 13L5.4 5M7 13l-2.293 2.293c-.63.63-.184 1.707.707 1.707H17m0 0a2 2 0 100 4 2 2 0 000-4zm-8 2a2 2 0 11-4 0 2 2 0 014 0z"/></svg>
                            </div>
                            <div class="activity-content">
                                <p class="activity-text"><strong>Thomas Martin</strong> a upgradé vers Premium</p>
                                <span class="activity-time">Il y a 32 min</span>
                            </div>
                        </div>
                        <div class="activity-item">
                            <div class="activity-icon action">
                                <svg fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z"/></svg>
                            </div>
                            <div class="activity-content">
                                <p class="activity-text"><strong>Emma Lefebvre</strong> a créé 3 nouveaux rapports</p>
                                <span class="activity-time">Il y a 1h</span>
                            </div>
                        </div>
                        <div class="activity-item">
                            <div class="activity-icon alert">
                                <svg fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z"/></svg>
                            </div>
                            <div class="activity-content">
                                <p class="activity-text"><strong>Alerte</strong> : 5 tentatives de connexion échouées</p>
                                <span class="activity-time">Il y a 2h</span>
                            </div>
                        </div>
                        <div class="activity-item">
                            <div class="activity-icon login">
                                <svg fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 16l-4-4m0 0l4-4m-4 4h14m-5 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h7a3 3 0 013 3v1"/></svg>
                            </div>
                            <div class="activity-content">
                                <p class="activity-text"><strong>Sophie Bernard</strong> s'est connectée depuis Lyon</p>
                                <span class="activity-time">Il y a 3h</span>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Charts Row -->
            <div class="charts-row">
                <div class="chart-card">
                    <div class="chart-header">
                        <h3 class="chart-title">Croissance utilisateurs</h3>
                        <div class="chart-legend">
                            <span class="legend-item"><span class="legend-dot" style="background: var(--accent-cyan);"></span>Nouveaux</span>
                            <span class="legend-item"><span class="legend-dot" style="background: var(--accent-purple);"></span>Actifs</span>
                        </div>
                    </div>
                    <div class="chart-container">
                        <canvas id="growthChart"></canvas>
                    </div>
                </div>

                <div class="chart-card">
                    <div class="chart-header">
                        <h3 class="chart-title">Répartition par plan</h3>
                    </div>
                    <div class="chart-container">
                        <canvas id="plansChart"></canvas>
                    </div>
                </div>
            </div>
        </main>
    </div>

    <!-- User Detail Modal -->
    <div class="modal-overlay" id="userModal">
        <div class="modal">
            <div class="modal-header">
                <h3 class="modal-title">Détails utilisateur</h3>
                <button class="modal-close" onclick="closeUserModal()">
                    <svg fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/></svg>
                </button>
            </div>
            <div class="modal-body">
                <div class="user-profile">
                    <div class="profile-avatar" id="modalAvatar">MD</div>
                    <div class="profile-info">
                        <h3 class="profile-name" id="modalName">Marie Dupont</h3>
                        <p class="profile-email" id="modalEmail">marie.dupont@email.com</p>
                        <div class="profile-tags">
                            <span class="profile-tag premium">Premium</span>
                            <span class="profile-tag">Vérifié</span>
                        </div>
                    </div>
                </div>

                <div class="user-stats-grid">
                    <div class="user-stat">
                        <div class="user-stat-value">156</div>
                        <div class="user-stat-label">Sessions</div>
                    </div>
                    <div class="user-stat">
                        <div class="user-stat-value">24h</div>
                        <div class="user-stat-label">Temps total</div>
                    </div>
                    <div class="user-stat">
                        <div class="user-stat-value">42</div>
                        <div class="user-stat-label">Rapports créés</div>
                    </div>
                </div>

                <div class="user-sessions">
                    <h4 class="sessions-title">Sessions actives</h4>
                    <div class="session-item">
                        <div class="session-info">
                            <div class="session-icon">
                                <svg fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9.75 17L9 20l-1 1h8l-1-1-.75-3M3 13h18M5 17h14a2 2 0 002-2V5a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"/></svg>
                            </div>
                            <div class="session-details">
                                <div class="session-device">MacBook Pro - Chrome</div>
                                <div class="session-location">Paris, France</div>
                            </div>
                        </div>
                        <span class="session-status">Active</span>
                    </div>
                    <div class="session-item">
                        <div class="session-info">
                            <div class="session-icon">
                                <svg fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 18h.01M8 21h8a2 2 0 002-2V5a2 2 0 00-2-2H8a2 2 0 00-2 2v14a2 2 0 002 2z"/></svg>
                            </div>
                            <div class="session-details">
                                <div class="session-device">iPhone 15 Pro - Safari</div>
                                <div class="session-location">Paris, France</div>
                            </div>
                        </div>
                        <span class="session-status">Active</span>
                    </div>
                </div>
            </div>
            <div class="modal-footer">
                <button class="btn btn-secondary" onclick="closeUserModal()">Fermer</button>
                <button class="btn btn-primary">
                    <svg fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"/></svg>
                    Modifier
                </button>
            </div>
        </div>
    </div>

    <script>
        // Initialize charts
        document.addEventListener('DOMContentLoaded', () => {
            initGrowthChart();
            initPlansChart();
            animateStats();
        });

        function initGrowthChart() {
            const ctx = document.getElementById('growthChart').getContext('2d');

            const gradientCyan = ctx.createLinearGradient(0, 0, 0, 250);
            gradientCyan.addColorStop(0, 'rgba(0, 212, 255, 0.3)');
            gradientCyan.addColorStop(1, 'rgba(0, 212, 255, 0)');

            const gradientPurple = ctx.createLinearGradient(0, 0, 0, 250);
            gradientPurple.addColorStop(0, 'rgba(139, 92, 246, 0.3)');
            gradientPurple.addColorStop(1, 'rgba(139, 92, 246, 0)');

            new Chart(ctx, {
                type: 'line',
                data: {
                    labels: ['Jan', 'Fév', 'Mar', 'Avr', 'Mai', 'Juin'],
                    datasets: [
                        {
                            label: 'Nouveaux',
                            data: [850, 1200, 980, 1450, 1280, 1650],
                            borderColor: '#00d4ff',
                            backgroundColor: gradientCyan,
                            fill: true,
                            tension: 0.4,
                            pointRadius: 4,
                            pointBackgroundColor: '#00d4ff'
                        },
                        {
                            label: 'Actifs',
                            data: [2400, 2800, 3100, 3400, 3200, 3850],
                            borderColor: '#8b5cf6',
                            backgroundColor: gradientPurple,
                            fill: true,
                            tension: 0.4,
                            pointRadius: 4,
                            pointBackgroundColor: '#8b5cf6'
                        }
                    ]
                },
                options: {
                    responsive: true,
                    maintainAspectRatio: false,
                    plugins: {
                        legend: {
                            display: false
                        }
                    },
                    scales: {
                        x: {
                            grid: {
                                color: 'rgba(255,255,255,0.05)'
                            },
                            ticks: {
                                color: '#94a3b8'
                            }
                        },
                        y: {
                            grid: {
                                color: 'rgba(255,255,255,0.05)'
                            },
                            ticks: {
                                color: '#94a3b8'
                            }
                        }
                    }
                }
            });
        }

        function initPlansChart() {
            const ctx = document.getElementById('plansChart').getContext('2d');

            new Chart(ctx, {
                type: 'doughnut',
                data: {
                    labels: ['Free', 'Pro', 'Business', 'Enterprise'],
                    datasets: [{
                        data: [45, 30, 18, 7],
                        backgroundColor: [
                            '#94a3b8',
                            '#00d4ff',
                            '#8b5cf6',
                            '#ec4899'
                        ],
                        borderWidth: 0,
                        spacing: 4
                    }]
                },
                options: {
                    responsive: true,
                    maintainAspectRatio: false,
                    cutout: '70%',
                    plugins: {
                        legend: {
                            position: 'right',
                            labels: {
                                color: '#94a3b8',
                                padding: 20,
                                usePointStyle: true
                            }
                        }
                    }
                }
            });
        }

        function animateStats() {
            gsap.from('.stat-card', {
                y: 30,
                opacity: 0,
                duration: 0.5,
                stagger: 0.1,
                ease: 'power2.out'
            });

            gsap.from('.stat-value', {
                textContent: 0,
                duration: 1.5,
                delay: 0.3,
                snap: { textContent: 1 },
                stagger: 0.1
            });
        }

        // User modal functions
        function openUserModal(userId) {
            document.getElementById('userModal').classList.add('active');
        }

        function closeUserModal() {
            document.getElementById('userModal').classList.remove('active');
        }

        // Search users
        function searchUsers() {
            const query = document.getElementById('userSearch').value.toLowerCase();
            const rows = document.querySelectorAll('#usersTableBody tr');

            rows.forEach(row => {
                const text = row.textContent.toLowerCase();
                row.style.display = text.includes(query) ? '' : 'none';
            });
        }

        // Filter toggle
        function toggleFilter() {
            // Simulate filter panel toggle
            showNotification('Filtre activé');
        }

        // Notification helper
        function showNotification(message) {
            const notification = document.createElement('div');
            notification.style.cssText = `
                position: fixed;
                bottom: 24px;
                right: 24px;
                background: var(--bg-secondary);
                border: 1px solid var(--accent-cyan);
                color: white;
                padding: 16px 24px;
                border-radius: 12px;
                z-index: 2000;
                animation: slideIn 0.3s ease;
            `;
            notification.textContent = message;
            document.body.appendChild(notification);

            setTimeout(() => {
                notification.style.animation = 'slideOut 0.3s ease forwards';
                setTimeout(() => notification.remove(), 300);
            }, 3000);
        }

        // Add animation keyframes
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

        // Close modal on backdrop click
        document.getElementById('userModal').addEventListener('click', (e) => {
            if (e.target.id === 'userModal') {
                closeUserModal();
            }
        });

        // Keyboard navigation
        document.addEventListener('keydown', (e) => {
            if (e.key === 'Escape') {
                closeUserModal();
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
