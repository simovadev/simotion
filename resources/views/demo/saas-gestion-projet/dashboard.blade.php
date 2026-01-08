<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard | FlowBoard</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">
    <script src="https://cdnjs.cloudflare.com/ajax/libs/gsap/3.12.2/gsap.min.js"></script>
    <style>
        * { margin: 0; padding: 0; box-sizing: border-box; }

        :root {
            --primary: #6366f1;
            --primary-light: #818cf8;
            --accent: #22d3ee;
            --accent-2: #a855f7;
            --success: #10b981;
            --warning: #f59e0b;
            --danger: #ef4444;
            --dark: #0f0f1a;
            --darker: #08080f;
            --sidebar: #0d0d16;
            --card: rgba(255,255,255,0.03);
            --card-border: rgba(255,255,255,0.08);
            --white: #ffffff;
            --gray: #94a3b8;
        }

        body {
            font-family: 'Inter', sans-serif;
            background: var(--darker);
            color: var(--white);
            display: flex;
            min-height: 100vh;
        }

        /* Sidebar */
        .sidebar {
            width: 260px;
            background: var(--sidebar);
            border-right: 1px solid var(--card-border);
            padding: 24px 16px;
            display: flex;
            flex-direction: column;
            position: fixed;
            height: 100vh;
            overflow-y: auto;
        }

        .logo {
            display: flex;
            align-items: center;
            gap: 12px;
            padding: 0 8px;
            margin-bottom: 32px;
            text-decoration: none;
        }

        .logo-icon {
            width: 38px;
            height: 38px;
            background: linear-gradient(135deg, var(--primary) 0%, var(--accent-2) 100%);
            border-radius: 10px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-weight: 800;
            font-size: 1rem;
        }

        .logo-text {
            font-size: 1.2rem;
            font-weight: 700;
            color: var(--white);
        }

        .nav-section {
            margin-bottom: 24px;
        }

        .nav-section-title {
            font-size: 0.7rem;
            text-transform: uppercase;
            letter-spacing: 1px;
            color: var(--gray);
            padding: 0 12px;
            margin-bottom: 8px;
        }

        .nav-item {
            display: flex;
            align-items: center;
            gap: 12px;
            padding: 12px;
            color: var(--gray);
            text-decoration: none;
            border-radius: 10px;
            font-size: 0.9rem;
            font-weight: 500;
            transition: all 0.2s ease;
            margin-bottom: 4px;
        }

        .nav-item:hover {
            background: rgba(255,255,255,0.05);
            color: var(--white);
        }

        .nav-item.active {
            background: linear-gradient(135deg, rgba(99,102,241,0.2) 0%, rgba(168,85,247,0.1) 100%);
            color: var(--white);
        }

        .nav-item.active::before {
            content: '';
            position: absolute;
            left: 0;
            width: 3px;
            height: 24px;
            background: var(--primary);
            border-radius: 0 3px 3px 0;
        }

        .nav-item svg {
            width: 20px;
            height: 20px;
        }

        .nav-badge {
            margin-left: auto;
            background: var(--primary);
            color: var(--white);
            font-size: 0.7rem;
            padding: 2px 8px;
            border-radius: 10px;
            font-weight: 600;
        }

        .sidebar-footer {
            margin-top: auto;
            padding-top: 24px;
            border-top: 1px solid var(--card-border);
        }

        .user-card {
            display: flex;
            align-items: center;
            gap: 12px;
            padding: 12px;
            background: var(--card);
            border-radius: 12px;
        }

        .user-avatar {
            width: 40px;
            height: 40px;
            border-radius: 10px;
            background: linear-gradient(135deg, var(--accent) 0%, var(--primary) 100%);
            display: flex;
            align-items: center;
            justify-content: center;
            font-weight: 700;
        }

        .user-info h4 {
            font-size: 0.9rem;
            font-weight: 600;
        }

        .user-info span {
            font-size: 0.75rem;
            color: var(--gray);
        }

        /* Main Content */
        .main {
            flex: 1;
            margin-left: 260px;
            padding: 24px 32px;
        }

        /* Header */
        .header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 32px;
        }

        .header-left h1 {
            font-size: 1.8rem;
            font-weight: 700;
            margin-bottom: 4px;
        }

        .header-left p {
            color: var(--gray);
            font-size: 0.9rem;
        }

        .header-right {
            display: flex;
            gap: 12px;
            align-items: center;
        }

        .search-box {
            display: flex;
            align-items: center;
            gap: 10px;
            background: var(--card);
            border: 1px solid var(--card-border);
            padding: 10px 16px;
            border-radius: 10px;
            min-width: 280px;
        }

        .search-box input {
            background: transparent;
            border: none;
            outline: none;
            color: var(--white);
            font-size: 0.9rem;
            width: 100%;
        }

        .search-box input::placeholder {
            color: var(--gray);
        }

        .search-box svg {
            color: var(--gray);
            width: 18px;
            height: 18px;
        }

        .icon-btn {
            width: 42px;
            height: 42px;
            border-radius: 10px;
            background: var(--card);
            border: 1px solid var(--card-border);
            display: flex;
            align-items: center;
            justify-content: center;
            color: var(--gray);
            cursor: pointer;
            position: relative;
            transition: all 0.2s ease;
        }

        .icon-btn:hover {
            background: rgba(255,255,255,0.08);
            color: var(--white);
        }

        .icon-btn svg {
            width: 20px;
            height: 20px;
        }

        .notif-dot {
            position: absolute;
            top: 8px;
            right: 8px;
            width: 8px;
            height: 8px;
            background: var(--danger);
            border-radius: 50%;
        }

        .btn-primary {
            background: linear-gradient(135deg, var(--primary) 0%, var(--accent-2) 100%);
            color: var(--white);
            padding: 12px 20px;
            border: none;
            border-radius: 10px;
            font-weight: 600;
            font-size: 0.9rem;
            cursor: pointer;
            display: flex;
            align-items: center;
            gap: 8px;
            transition: all 0.3s ease;
        }

        .btn-primary:hover {
            transform: translateY(-2px);
            box-shadow: 0 15px 30px rgba(99,102,241,0.3);
        }

        /* Stats Grid */
        .stats-grid {
            display: grid;
            grid-template-columns: repeat(4, 1fr);
            gap: 20px;
            margin-bottom: 32px;
        }

        .stat-card {
            background: var(--card);
            border: 1px solid var(--card-border);
            border-radius: 16px;
            padding: 24px;
            position: relative;
            overflow: hidden;
        }

        .stat-card::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            right: 0;
            height: 3px;
            background: linear-gradient(90deg, var(--primary), var(--accent));
        }

        .stat-header {
            display: flex;
            justify-content: space-between;
            align-items: flex-start;
            margin-bottom: 16px;
        }

        .stat-icon {
            width: 48px;
            height: 48px;
            border-radius: 12px;
            display: flex;
            align-items: center;
            justify-content: center;
        }

        .stat-icon.purple { background: rgba(99,102,241,0.15); color: var(--primary); }
        .stat-icon.cyan { background: rgba(34,211,238,0.15); color: var(--accent); }
        .stat-icon.green { background: rgba(16,185,129,0.15); color: var(--success); }
        .stat-icon.orange { background: rgba(245,158,11,0.15); color: var(--warning); }

        .stat-icon svg {
            width: 24px;
            height: 24px;
        }

        .stat-trend {
            display: flex;
            align-items: center;
            gap: 4px;
            font-size: 0.8rem;
            font-weight: 600;
        }

        .stat-trend.up { color: var(--success); }
        .stat-trend.down { color: var(--danger); }

        .stat-value {
            font-size: 2rem;
            font-weight: 800;
            margin-bottom: 4px;
        }

        .stat-label {
            color: var(--gray);
            font-size: 0.85rem;
        }

        /* Content Grid */
        .content-grid {
            display: grid;
            grid-template-columns: 2fr 1fr;
            gap: 24px;
        }

        .card {
            background: var(--card);
            border: 1px solid var(--card-border);
            border-radius: 16px;
            padding: 24px;
        }

        .card-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 24px;
        }

        .card-title {
            font-size: 1.1rem;
            font-weight: 600;
        }

        .card-action {
            color: var(--primary);
            font-size: 0.85rem;
            font-weight: 500;
            text-decoration: none;
        }

        .card-action:hover {
            text-decoration: underline;
        }

        /* Projects Table */
        .projects-table {
            width: 100%;
        }

        .projects-table th {
            text-align: left;
            padding: 12px 16px;
            font-size: 0.75rem;
            text-transform: uppercase;
            letter-spacing: 0.5px;
            color: var(--gray);
            border-bottom: 1px solid var(--card-border);
        }

        .projects-table td {
            padding: 16px;
            border-bottom: 1px solid var(--card-border);
            font-size: 0.9rem;
        }

        .projects-table tr:last-child td {
            border-bottom: none;
        }

        .project-name {
            display: flex;
            align-items: center;
            gap: 12px;
        }

        .project-icon {
            width: 36px;
            height: 36px;
            border-radius: 8px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-weight: 700;
            font-size: 0.8rem;
        }

        .project-icon.p1 { background: rgba(99,102,241,0.2); color: var(--primary); }
        .project-icon.p2 { background: rgba(34,211,238,0.2); color: var(--accent); }
        .project-icon.p3 { background: rgba(168,85,247,0.2); color: var(--accent-2); }
        .project-icon.p4 { background: rgba(16,185,129,0.2); color: var(--success); }

        .project-info h4 {
            font-weight: 600;
            font-size: 0.9rem;
        }

        .project-info span {
            font-size: 0.75rem;
            color: var(--gray);
        }

        .status-badge {
            padding: 6px 12px;
            border-radius: 20px;
            font-size: 0.75rem;
            font-weight: 600;
        }

        .status-badge.active { background: rgba(16,185,129,0.15); color: var(--success); }
        .status-badge.review { background: rgba(245,158,11,0.15); color: var(--warning); }
        .status-badge.pending { background: rgba(99,102,241,0.15); color: var(--primary); }

        .progress-bar {
            width: 120px;
            height: 6px;
            background: rgba(255,255,255,0.1);
            border-radius: 3px;
            overflow: hidden;
        }

        .progress-fill {
            height: 100%;
            border-radius: 3px;
            background: linear-gradient(90deg, var(--primary), var(--accent));
        }

        .team-avatars {
            display: flex;
        }

        .team-avatars .avatar {
            width: 32px;
            height: 32px;
            border-radius: 50%;
            background: linear-gradient(135deg, var(--primary), var(--accent-2));
            border: 2px solid var(--darker);
            margin-left: -8px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 0.7rem;
            font-weight: 600;
        }

        .team-avatars .avatar:first-child {
            margin-left: 0;
        }

        .team-avatars .avatar.more {
            background: var(--card);
            color: var(--gray);
        }

        /* Activity Feed */
        .activity-list {
            display: flex;
            flex-direction: column;
            gap: 16px;
        }

        .activity-item {
            display: flex;
            gap: 12px;
            padding-bottom: 16px;
            border-bottom: 1px solid var(--card-border);
        }

        .activity-item:last-child {
            border-bottom: none;
            padding-bottom: 0;
        }

        .activity-avatar {
            width: 36px;
            height: 36px;
            border-radius: 50%;
            background: linear-gradient(135deg, var(--accent), var(--primary));
            display: flex;
            align-items: center;
            justify-content: center;
            font-weight: 600;
            font-size: 0.8rem;
            flex-shrink: 0;
        }

        .activity-content {
            flex: 1;
        }

        .activity-content p {
            font-size: 0.85rem;
            line-height: 1.5;
        }

        .activity-content p strong {
            color: var(--white);
        }

        .activity-content span {
            font-size: 0.75rem;
            color: var(--gray);
        }

        .activity-tag {
            display: inline-block;
            padding: 2px 8px;
            background: rgba(99,102,241,0.15);
            color: var(--primary-light);
            border-radius: 4px;
            font-size: 0.75rem;
            font-weight: 500;
        }

        /* Responsive */
        @media (max-width: 1200px) {
            .stats-grid { grid-template-columns: repeat(2, 1fr); }
            .content-grid { grid-template-columns: 1fr; }
        }

        @media (max-width: 768px) {
            .sidebar { display: none; }
            .main { margin-left: 0; }
            .stats-grid { grid-template-columns: 1fr; }
            .header { flex-direction: column; gap: 16px; align-items: flex-start; }
            .header-right { width: 100%; flex-wrap: wrap; }
            .search-box { min-width: 100%; }
        }
    </style>
</head>
<body>
    <!-- Sidebar -->
    <aside class="sidebar">
        <a href="{{ route('demo.saas-gestion-projet') }}" class="logo">
            <div class="logo-icon">F</div>
            <span class="logo-text">FlowBoard</span>
        </a>

        <nav class="nav-section">
            <div class="nav-section-title">Principal</div>
            <a href="{{ route('demo.saas-gestion-projet.dashboard') }}" class="nav-item active">
                <svg fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2H6a2 2 0 01-2-2V6zM14 6a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2h-2a2 2 0 01-2-2V6zM4 16a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2H6a2 2 0 01-2-2v-2zM14 16a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2h-2a2 2 0 01-2-2v-2z"/></svg>
                Dashboard
            </a>
            <a href="{{ route('demo.saas-gestion-projet.projets') }}" class="nav-item">
                <svg fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 7v10a2 2 0 002 2h14a2 2 0 002-2V9a2 2 0 00-2-2h-6l-2-2H5a2 2 0 00-2 2z"/></svg>
                Projets
                <span class="nav-badge">12</span>
            </a>
            <a href="{{ route('demo.saas-gestion-projet.equipe') }}" class="nav-item">
                <svg fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4.354a4 4 0 110 5.292M15 21H3v-1a6 6 0 0112 0v1zm0 0h6v-1a6 6 0 00-9-5.197M13 7a4 4 0 11-8 0 4 4 0 018 0z"/></svg>
                Équipe
            </a>
            <a href="{{ route('demo.saas-gestion-projet.calendrier') }}" class="nav-item">
                <svg fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"/></svg>
                Calendrier
            </a>
        </nav>

        <nav class="nav-section">
            <div class="nav-section-title">Workspace</div>
            <a href="#" class="nav-item">
                <svg fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 17v-2m3 2v-4m3 4v-6m2 10H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/></svg>
                Rapports
            </a>
            <a href="#" class="nav-item">
                <svg fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10.325 4.317c.426-1.756 2.924-1.756 3.35 0a1.724 1.724 0 002.573 1.066c1.543-.94 3.31.826 2.37 2.37a1.724 1.724 0 001.065 2.572c1.756.426 1.756 2.924 0 3.35a1.724 1.724 0 00-1.066 2.573c.94 1.543-.826 3.31-2.37 2.37a1.724 1.724 0 00-2.572 1.065c-.426 1.756-2.924 1.756-3.35 0a1.724 1.724 0 00-2.573-1.066c-1.543.94-3.31-.826-2.37-2.37a1.724 1.724 0 00-1.065-2.572c-1.756-.426-1.756-2.924 0-3.35a1.724 1.724 0 001.066-2.573c-.94-1.543.826-3.31 2.37-2.37.996.608 2.296.07 2.572-1.065z"/><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/></svg>
                Paramètres
            </a>
        </nav>

        <div class="sidebar-footer">
            <div class="user-card">
                <div class="user-avatar">SM</div>
                <div class="user-info">
                    <h4>Sophie Martin</h4>
                    <span>Admin</span>
                </div>
            </div>
        </div>
    </aside>

    <!-- Main Content -->
    <main class="main">
        <!-- Header -->
        <header class="header">
            <div class="header-left">
                <h1>Dashboard</h1>
                <p>Bienvenue, Sophie ! Voici un aperçu de votre workspace.</p>
            </div>
            <div class="header-right">
                <div class="search-box">
                    <svg fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/></svg>
                    <input type="text" placeholder="Rechercher...">
                </div>
                <button class="icon-btn">
                    <svg fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 17h5l-1.405-1.405A2.032 2.032 0 0118 14.158V11a6.002 6.002 0 00-4-5.659V5a2 2 0 10-4 0v.341C7.67 6.165 6 8.388 6 11v3.159c0 .538-.214 1.055-.595 1.436L4 17h5m6 0v1a3 3 0 11-6 0v-1m6 0H9"/></svg>
                    <span class="notif-dot"></span>
                </button>
                <button class="btn-primary">
                    <svg fill="none" stroke="currentColor" viewBox="0 0 24 24" width="18" height="18"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/></svg>
                    Nouveau Projet
                </button>
            </div>
        </header>

        <!-- Stats Grid -->
        <div class="stats-grid">
            <div class="stat-card">
                <div class="stat-header">
                    <div class="stat-icon purple">
                        <svg fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 7v10a2 2 0 002 2h14a2 2 0 002-2V9a2 2 0 00-2-2h-6l-2-2H5a2 2 0 00-2 2z"/></svg>
                    </div>
                    <div class="stat-trend up">
                        <svg fill="none" stroke="currentColor" viewBox="0 0 24 24" width="14" height="14"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 10l7-7m0 0l7 7m-7-7v18"/></svg>
                        +12%
                    </div>
                </div>
                <div class="stat-value">12</div>
                <div class="stat-label">Projets actifs</div>
            </div>
            <div class="stat-card">
                <div class="stat-header">
                    <div class="stat-icon cyan">
                        <svg fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2"/></svg>
                    </div>
                    <div class="stat-trend up">
                        <svg fill="none" stroke="currentColor" viewBox="0 0 24 24" width="14" height="14"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 10l7-7m0 0l7 7m-7-7v18"/></svg>
                        +8%
                    </div>
                </div>
                <div class="stat-value">48</div>
                <div class="stat-label">Tâches complétées</div>
            </div>
            <div class="stat-card">
                <div class="stat-header">
                    <div class="stat-icon green">
                        <svg fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4.354a4 4 0 110 5.292M15 21H3v-1a6 6 0 0112 0v1zm0 0h6v-1a6 6 0 00-9-5.197M13 7a4 4 0 11-8 0 4 4 0 018 0z"/></svg>
                    </div>
                    <div class="stat-trend up">
                        <svg fill="none" stroke="currentColor" viewBox="0 0 24 24" width="14" height="14"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 10l7-7m0 0l7 7m-7-7v18"/></svg>
                        +3
                    </div>
                </div>
                <div class="stat-value">8</div>
                <div class="stat-label">Membres équipe</div>
            </div>
            <div class="stat-card">
                <div class="stat-header">
                    <div class="stat-icon orange">
                        <svg fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                    </div>
                    <div class="stat-trend down">
                        <svg fill="none" stroke="currentColor" viewBox="0 0 24 24" width="14" height="14"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 14l-7 7m0 0l-7-7m7 7V3"/></svg>
                        -5%
                    </div>
                </div>
                <div class="stat-value">23</div>
                <div class="stat-label">Tâches en attente</div>
            </div>
        </div>

        <!-- Content Grid -->
        <div class="content-grid">
            <!-- Projects Table -->
            <div class="card">
                <div class="card-header">
                    <h3 class="card-title">Projets récents</h3>
                    <a href="{{ route('demo.saas-gestion-projet.projets') }}" class="card-action">Voir tout →</a>
                </div>
                <table class="projects-table">
                    <thead>
                        <tr>
                            <th>Projet</th>
                            <th>Statut</th>
                            <th>Progression</th>
                            <th>Équipe</th>
                        </tr>
                    </thead>
                    <tbody>
                        <tr>
                            <td>
                                <div class="project-name">
                                    <div class="project-icon p1">WD</div>
                                    <div class="project-info">
                                        <h4>Website Redesign</h4>
                                        <span>Mis à jour il y a 2h</span>
                                    </div>
                                </div>
                            </td>
                            <td><span class="status-badge active">Actif</span></td>
                            <td>
                                <div class="progress-bar">
                                    <div class="progress-fill" style="width: 75%"></div>
                                </div>
                            </td>
                            <td>
                                <div class="team-avatars">
                                    <div class="avatar">SM</div>
                                    <div class="avatar">JD</div>
                                    <div class="avatar">PL</div>
                                </div>
                            </td>
                        </tr>
                        <tr>
                            <td>
                                <div class="project-name">
                                    <div class="project-icon p2">MA</div>
                                    <div class="project-info">
                                        <h4>Mobile App v2</h4>
                                        <span>Mis à jour il y a 5h</span>
                                    </div>
                                </div>
                            </td>
                            <td><span class="status-badge review">Review</span></td>
                            <td>
                                <div class="progress-bar">
                                    <div class="progress-fill" style="width: 90%"></div>
                                </div>
                            </td>
                            <td>
                                <div class="team-avatars">
                                    <div class="avatar">AB</div>
                                    <div class="avatar">CD</div>
                                </div>
                            </td>
                        </tr>
                        <tr>
                            <td>
                                <div class="project-name">
                                    <div class="project-icon p3">API</div>
                                    <div class="project-info">
                                        <h4>API Integration</h4>
                                        <span>Mis à jour hier</span>
                                    </div>
                                </div>
                            </td>
                            <td><span class="status-badge pending">En attente</span></td>
                            <td>
                                <div class="progress-bar">
                                    <div class="progress-fill" style="width: 35%"></div>
                                </div>
                            </td>
                            <td>
                                <div class="team-avatars">
                                    <div class="avatar">EF</div>
                                    <div class="avatar">GH</div>
                                    <div class="avatar">IJ</div>
                                    <div class="avatar more">+2</div>
                                </div>
                            </td>
                        </tr>
                        <tr>
                            <td>
                                <div class="project-name">
                                    <div class="project-icon p4">DS</div>
                                    <div class="project-info">
                                        <h4>Design System</h4>
                                        <span>Mis à jour il y a 3j</span>
                                    </div>
                                </div>
                            </td>
                            <td><span class="status-badge active">Actif</span></td>
                            <td>
                                <div class="progress-bar">
                                    <div class="progress-fill" style="width: 60%"></div>
                                </div>
                            </td>
                            <td>
                                <div class="team-avatars">
                                    <div class="avatar">SM</div>
                                    <div class="avatar">KL</div>
                                </div>
                            </td>
                        </tr>
                    </tbody>
                </table>
            </div>

            <!-- Activity Feed -->
            <div class="card">
                <div class="card-header">
                    <h3 class="card-title">Activité récente</h3>
                    <a href="#" class="card-action">Voir tout →</a>
                </div>
                <div class="activity-list">
                    <div class="activity-item">
                        <div class="activity-avatar">JD</div>
                        <div class="activity-content">
                            <p><strong>Julie Dupont</strong> a ajouté une nouvelle tâche <span class="activity-tag">Homepage Design</span></p>
                            <span>Il y a 15 min</span>
                        </div>
                    </div>
                    <div class="activity-item">
                        <div class="activity-avatar">PL</div>
                        <div class="activity-content">
                            <p><strong>Pierre Lambert</strong> a complété la tâche "API Documentation"</p>
                            <span>Il y a 1h</span>
                        </div>
                    </div>
                    <div class="activity-item">
                        <div class="activity-avatar">SM</div>
                        <div class="activity-content">
                            <p><strong>Sophie Martin</strong> a créé un nouveau projet <span class="activity-tag">Mobile App v2</span></p>
                            <span>Il y a 3h</span>
                        </div>
                    </div>
                    <div class="activity-item">
                        <div class="activity-avatar">AB</div>
                        <div class="activity-content">
                            <p><strong>Antoine Bernard</strong> a commenté sur "User Flow"</p>
                            <span>Il y a 5h</span>
                        </div>
                    </div>
                    <div class="activity-item">
                        <div class="activity-avatar">CD</div>
                        <div class="activity-content">
                            <p><strong>Claire Dubois</strong> a déplacé une tâche vers <span class="activity-tag">Done</span></p>
                            <span>Hier</span>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </main>

    <script>
        // Animations
        gsap.from('.stat-card', {
            y: 30,
            opacity: 0,
            duration: 0.6,
            stagger: 0.1,
            ease: 'power3.out'
        });

        gsap.from('.card', {
            y: 40,
            opacity: 0,
            duration: 0.6,
            delay: 0.4,
            stagger: 0.15,
            ease: 'power3.out'
        });

        gsap.from('.nav-item', {
            x: -20,
            opacity: 0,
            duration: 0.4,
            stagger: 0.05,
            ease: 'power2.out'
        });

        // Counter animation
        document.querySelectorAll('.stat-value').forEach(el => {
            const target = parseInt(el.textContent);
            gsap.from(el, {
                textContent: 0,
                duration: 1.5,
                ease: 'power2.out',
                snap: { textContent: 1 },
                delay: 0.3
            });
        });
    </script>
</body>
</html>
