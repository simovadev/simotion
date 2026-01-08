<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Équipe | FlowBoard</title>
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
        }

        .logo-text { font-size: 1.2rem; font-weight: 700; color: var(--white); }

        .nav-section { margin-bottom: 24px; }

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

        .nav-item:hover { background: rgba(255,255,255,0.05); color: var(--white); }
        .nav-item.active {
            background: linear-gradient(135deg, rgba(99,102,241,0.2) 0%, rgba(168,85,247,0.1) 100%);
            color: var(--white);
        }

        .nav-item svg { width: 20px; height: 20px; }
        .nav-badge { margin-left: auto; background: var(--primary); color: var(--white); font-size: 0.7rem; padding: 2px 8px; border-radius: 10px; }

        .sidebar-footer { margin-top: auto; padding-top: 24px; border-top: 1px solid var(--card-border); }

        .user-card { display: flex; align-items: center; gap: 12px; padding: 12px; background: var(--card); border-radius: 12px; }
        .user-avatar { width: 40px; height: 40px; border-radius: 10px; background: linear-gradient(135deg, var(--accent), var(--primary)); display: flex; align-items: center; justify-content: center; font-weight: 700; }
        .user-info h4 { font-size: 0.9rem; font-weight: 600; }
        .user-info span { font-size: 0.75rem; color: var(--gray); }

        /* Main */
        .main { flex: 1; margin-left: 260px; padding: 24px 32px; }

        .header { display: flex; justify-content: space-between; align-items: center; margin-bottom: 32px; }
        .header-left h1 { font-size: 1.8rem; font-weight: 700; margin-bottom: 4px; }
        .header-left p { color: var(--gray); font-size: 0.9rem; }
        .header-right { display: flex; gap: 12px; }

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

        .search-box input::placeholder { color: var(--gray); }
        .search-box svg { color: var(--gray); width: 18px; height: 18px; }

        .btn-primary {
            background: linear-gradient(135deg, var(--primary), var(--accent-2));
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

        .btn-primary:hover { transform: translateY(-2px); box-shadow: 0 15px 30px rgba(99,102,241,0.3); }

        /* Stats */
        .stats-row {
            display: grid;
            grid-template-columns: repeat(4, 1fr);
            gap: 20px;
            margin-bottom: 32px;
        }

        .stat-card {
            background: var(--card);
            border: 1px solid var(--card-border);
            border-radius: 16px;
            padding: 20px;
            text-align: center;
        }

        .stat-card .value {
            font-size: 2rem;
            font-weight: 800;
            background: linear-gradient(135deg, var(--primary), var(--accent));
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
        }

        .stat-card .label { color: var(--gray); font-size: 0.85rem; margin-top: 4px; }

        /* Team Grid */
        .team-grid {
            display: grid;
            grid-template-columns: repeat(auto-fill, minmax(300px, 1fr));
            gap: 20px;
        }

        .member-card {
            background: var(--card);
            border: 1px solid var(--card-border);
            border-radius: 20px;
            padding: 24px;
            transition: all 0.3s ease;
            cursor: pointer;
        }

        .member-card:hover {
            border-color: var(--primary);
            transform: translateY(-5px);
            box-shadow: 0 20px 40px rgba(99,102,241,0.15);
        }

        .member-header {
            display: flex;
            align-items: center;
            gap: 16px;
            margin-bottom: 20px;
        }

        .member-avatar {
            width: 64px;
            height: 64px;
            border-radius: 16px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 1.4rem;
            font-weight: 700;
            position: relative;
        }

        .member-avatar.gradient-1 { background: linear-gradient(135deg, #6366f1, #a855f7); }
        .member-avatar.gradient-2 { background: linear-gradient(135deg, #22d3ee, #6366f1); }
        .member-avatar.gradient-3 { background: linear-gradient(135deg, #a855f7, #ec4899); }
        .member-avatar.gradient-4 { background: linear-gradient(135deg, #10b981, #22d3ee); }
        .member-avatar.gradient-5 { background: linear-gradient(135deg, #f59e0b, #ef4444); }
        .member-avatar.gradient-6 { background: linear-gradient(135deg, #6366f1, #22d3ee); }

        .online-dot {
            position: absolute;
            bottom: 2px;
            right: 2px;
            width: 14px;
            height: 14px;
            background: var(--success);
            border: 3px solid var(--darker);
            border-radius: 50%;
        }

        .offline-dot {
            position: absolute;
            bottom: 2px;
            right: 2px;
            width: 14px;
            height: 14px;
            background: var(--gray);
            border: 3px solid var(--darker);
            border-radius: 50%;
        }

        .member-info h3 { font-size: 1.1rem; font-weight: 600; margin-bottom: 4px; }
        .member-info .role { color: var(--primary-light); font-size: 0.85rem; font-weight: 500; }
        .member-info .email { color: var(--gray); font-size: 0.8rem; margin-top: 2px; }

        .member-stats {
            display: grid;
            grid-template-columns: repeat(3, 1fr);
            gap: 12px;
            margin-bottom: 20px;
            padding: 16px;
            background: rgba(255,255,255,0.02);
            border-radius: 12px;
        }

        .member-stat { text-align: center; }
        .member-stat .num { font-size: 1.2rem; font-weight: 700; }
        .member-stat .txt { font-size: 0.7rem; color: var(--gray); text-transform: uppercase; }

        .member-projects { margin-bottom: 16px; }
        .member-projects h4 { font-size: 0.75rem; color: var(--gray); text-transform: uppercase; margin-bottom: 10px; }

        .project-tags { display: flex; flex-wrap: wrap; gap: 8px; }
        .project-tag {
            padding: 6px 12px;
            background: rgba(99,102,241,0.1);
            border: 1px solid rgba(99,102,241,0.2);
            border-radius: 8px;
            font-size: 0.75rem;
            color: var(--primary-light);
        }

        .member-actions {
            display: flex;
            gap: 10px;
        }

        .action-btn {
            flex: 1;
            padding: 10px;
            border-radius: 10px;
            border: 1px solid var(--card-border);
            background: transparent;
            color: var(--gray);
            font-size: 0.85rem;
            font-weight: 500;
            cursor: pointer;
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 6px;
            transition: all 0.2s ease;
        }

        .action-btn:hover { background: var(--primary); border-color: var(--primary); color: var(--white); }
        .action-btn svg { width: 16px; height: 16px; }

        /* Modal */
        .modal-overlay {
            position: fixed;
            inset: 0;
            background: rgba(0,0,0,0.8);
            backdrop-filter: blur(4px);
            display: flex;
            align-items: center;
            justify-content: center;
            z-index: 1000;
            opacity: 0;
            visibility: hidden;
            transition: all 0.3s ease;
        }

        .modal-overlay.active { opacity: 1; visibility: visible; }

        .modal {
            background: var(--sidebar);
            border: 1px solid var(--card-border);
            border-radius: 20px;
            width: 100%;
            max-width: 500px;
            padding: 32px;
            transform: translateY(20px) scale(0.95);
            transition: all 0.3s ease;
        }

        .modal-overlay.active .modal { transform: translateY(0) scale(1); }

        .modal-header { display: flex; justify-content: space-between; align-items: center; margin-bottom: 24px; }
        .modal-header h2 { font-size: 1.3rem; font-weight: 700; }

        .modal-close {
            width: 36px;
            height: 36px;
            border-radius: 10px;
            border: none;
            background: var(--card);
            color: var(--gray);
            cursor: pointer;
            display: flex;
            align-items: center;
            justify-content: center;
        }

        .modal-close:hover { background: var(--danger); color: var(--white); }

        .form-group { margin-bottom: 20px; }
        .form-group label { display: block; font-size: 0.85rem; font-weight: 500; color: var(--gray); margin-bottom: 8px; }

        .form-group input,
        .form-group select {
            width: 100%;
            padding: 12px 16px;
            background: var(--card);
            border: 1px solid var(--card-border);
            border-radius: 10px;
            color: var(--white);
            font-size: 0.9rem;
            font-family: inherit;
        }

        .form-group input:focus,
        .form-group select:focus { outline: none; border-color: var(--primary); }

        .form-group select option { background: var(--sidebar); }

        .form-row { display: grid; grid-template-columns: 1fr 1fr; gap: 16px; }

        .modal-actions { display: flex; gap: 12px; justify-content: flex-end; margin-top: 24px; }

        .btn-secondary {
            background: var(--card);
            border: 1px solid var(--card-border);
            color: var(--white);
            padding: 12px 20px;
            border-radius: 10px;
            font-weight: 500;
            cursor: pointer;
        }

        /* Member Detail Modal */
        .member-detail {
            text-align: center;
        }

        .member-detail .avatar-large {
            width: 100px;
            height: 100px;
            border-radius: 24px;
            margin: 0 auto 20px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 2.5rem;
            font-weight: 700;
        }

        .member-detail h2 { font-size: 1.5rem; margin-bottom: 4px; }
        .member-detail .role { color: var(--primary-light); font-size: 1rem; margin-bottom: 8px; }
        .member-detail .email { color: var(--gray); font-size: 0.9rem; margin-bottom: 24px; }

        .detail-stats {
            display: grid;
            grid-template-columns: repeat(3, 1fr);
            gap: 16px;
            margin-bottom: 24px;
        }

        .detail-stat {
            background: var(--card);
            padding: 16px;
            border-radius: 12px;
            text-align: center;
        }

        .detail-stat .num { font-size: 1.5rem; font-weight: 700; color: var(--accent); }
        .detail-stat .txt { font-size: 0.75rem; color: var(--gray); margin-top: 4px; }

        .activity-timeline { text-align: left; margin-top: 24px; }
        .activity-timeline h4 { font-size: 0.8rem; color: var(--gray); text-transform: uppercase; margin-bottom: 16px; }

        .timeline-item {
            display: flex;
            gap: 12px;
            padding-bottom: 16px;
            border-left: 2px solid var(--card-border);
            padding-left: 16px;
            margin-left: 6px;
            position: relative;
        }

        .timeline-item::before {
            content: '';
            position: absolute;
            left: -6px;
            top: 0;
            width: 10px;
            height: 10px;
            background: var(--primary);
            border-radius: 50%;
        }

        .timeline-item:last-child { border-left-color: transparent; }

        .timeline-content p { font-size: 0.85rem; }
        .timeline-content span { font-size: 0.75rem; color: var(--gray); }

        /* Responsive */
        @media (max-width: 1200px) { .stats-row { grid-template-columns: repeat(2, 1fr); } }
        @media (max-width: 1024px) { .sidebar { display: none; } .main { margin-left: 0; } }
        @media (max-width: 768px) {
            .stats-row { grid-template-columns: 1fr; }
            .header { flex-direction: column; gap: 16px; align-items: flex-start; }
            .header-right { width: 100%; flex-direction: column; }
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
            <a href="{{ route('demo.saas-gestion-projet.dashboard') }}" class="nav-item">
                <svg fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2H6a2 2 0 01-2-2V6zM14 6a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2h-2a2 2 0 01-2-2V6zM4 16a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2H6a2 2 0 01-2-2v-2zM14 16a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2h-2a2 2 0 01-2-2v-2z"/></svg>
                Dashboard
            </a>
            <a href="{{ route('demo.saas-gestion-projet.projets') }}" class="nav-item">
                <svg fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 7v10a2 2 0 002 2h14a2 2 0 002-2V9a2 2 0 00-2-2h-6l-2-2H5a2 2 0 00-2 2z"/></svg>
                Projets
                <span class="nav-badge">12</span>
            </a>
            <a href="{{ route('demo.saas-gestion-projet.equipe') }}" class="nav-item active">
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

    <!-- Main -->
    <main class="main">
        <header class="header">
            <div class="header-left">
                <h1>Équipe</h1>
                <p>Gérez les membres de votre équipe</p>
            </div>
            <div class="header-right">
                <div class="search-box">
                    <svg fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/></svg>
                    <input type="text" placeholder="Rechercher un membre..." id="searchInput" oninput="filterMembers()">
                </div>
                <button class="btn-primary" onclick="openInviteModal()">
                    <svg fill="none" stroke="currentColor" viewBox="0 0 24 24" width="18" height="18"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M18 9v3m0 0v3m0-3h3m-3 0h-3m-2-5a4 4 0 11-8 0 4 4 0 018 0zM3 20a6 6 0 0112 0v1H3v-1z"/></svg>
                    Inviter
                </button>
            </div>
        </header>

        <!-- Stats -->
        <div class="stats-row">
            <div class="stat-card">
                <div class="value">8</div>
                <div class="label">Membres actifs</div>
            </div>
            <div class="stat-card">
                <div class="value">6</div>
                <div class="label">En ligne</div>
            </div>
            <div class="stat-card">
                <div class="value">156</div>
                <div class="label">Tâches complétées</div>
            </div>
            <div class="stat-card">
                <div class="value">94%</div>
                <div class="label">Productivité</div>
            </div>
        </div>

        <!-- Team Grid -->
        <div class="team-grid" id="teamGrid">
            <!-- Member 1 -->
            <div class="member-card" data-name="Sophie Martin" onclick="openMemberDetail(this)">
                <div class="member-header">
                    <div class="member-avatar gradient-1">
                        SM
                        <span class="online-dot"></span>
                    </div>
                    <div class="member-info">
                        <h3>Sophie Martin</h3>
                        <div class="role">Admin / Chef de projet</div>
                        <div class="email">sophie.martin@flowboard.io</div>
                    </div>
                </div>
                <div class="member-stats">
                    <div class="member-stat">
                        <div class="num">24</div>
                        <div class="txt">Tâches</div>
                    </div>
                    <div class="member-stat">
                        <div class="num">5</div>
                        <div class="txt">Projets</div>
                    </div>
                    <div class="member-stat">
                        <div class="num">98%</div>
                        <div class="txt">Complétion</div>
                    </div>
                </div>
                <div class="member-projects">
                    <h4>Projets actifs</h4>
                    <div class="project-tags">
                        <span class="project-tag">Website Redesign</span>
                        <span class="project-tag">API v2</span>
                        <span class="project-tag">Design System</span>
                    </div>
                </div>
                <div class="member-actions">
                    <button class="action-btn">
                        <svg fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 12h.01M12 12h.01M16 12h.01M21 12c0 4.418-4.03 8-9 8a9.863 9.863 0 01-4.255-.949L3 20l1.395-3.72C3.512 15.042 3 13.574 3 12c0-4.418 4.03-8 9-8s9 3.582 9 8z"/></svg>
                        Message
                    </button>
                    <button class="action-btn">
                        <svg fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"/></svg>
                        Profil
                    </button>
                </div>
            </div>

            <!-- Member 2 -->
            <div class="member-card" data-name="Julie Dupont" onclick="openMemberDetail(this)">
                <div class="member-header">
                    <div class="member-avatar gradient-2">
                        JD
                        <span class="online-dot"></span>
                    </div>
                    <div class="member-info">
                        <h3>Julie Dupont</h3>
                        <div class="role">UI/UX Designer</div>
                        <div class="email">julie.dupont@flowboard.io</div>
                    </div>
                </div>
                <div class="member-stats">
                    <div class="member-stat">
                        <div class="num">18</div>
                        <div class="txt">Tâches</div>
                    </div>
                    <div class="member-stat">
                        <div class="num">4</div>
                        <div class="txt">Projets</div>
                    </div>
                    <div class="member-stat">
                        <div class="num">95%</div>
                        <div class="txt">Complétion</div>
                    </div>
                </div>
                <div class="member-projects">
                    <h4>Projets actifs</h4>
                    <div class="project-tags">
                        <span class="project-tag">Design System</span>
                        <span class="project-tag">Mobile App</span>
                    </div>
                </div>
                <div class="member-actions">
                    <button class="action-btn">
                        <svg fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 12h.01M12 12h.01M16 12h.01M21 12c0 4.418-4.03 8-9 8a9.863 9.863 0 01-4.255-.949L3 20l1.395-3.72C3.512 15.042 3 13.574 3 12c0-4.418 4.03-8 9-8s9 3.582 9 8z"/></svg>
                        Message
                    </button>
                    <button class="action-btn">
                        <svg fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"/></svg>
                        Profil
                    </button>
                </div>
            </div>

            <!-- Member 3 -->
            <div class="member-card" data-name="Pierre Lambert" onclick="openMemberDetail(this)">
                <div class="member-header">
                    <div class="member-avatar gradient-3">
                        PL
                        <span class="online-dot"></span>
                    </div>
                    <div class="member-info">
                        <h3>Pierre Lambert</h3>
                        <div class="role">Lead Developer</div>
                        <div class="email">pierre.lambert@flowboard.io</div>
                    </div>
                </div>
                <div class="member-stats">
                    <div class="member-stat">
                        <div class="num">32</div>
                        <div class="txt">Tâches</div>
                    </div>
                    <div class="member-stat">
                        <div class="num">6</div>
                        <div class="txt">Projets</div>
                    </div>
                    <div class="member-stat">
                        <div class="num">97%</div>
                        <div class="txt">Complétion</div>
                    </div>
                </div>
                <div class="member-projects">
                    <h4>Projets actifs</h4>
                    <div class="project-tags">
                        <span class="project-tag">API v2</span>
                        <span class="project-tag">Backend</span>
                        <span class="project-tag">Stripe</span>
                    </div>
                </div>
                <div class="member-actions">
                    <button class="action-btn">
                        <svg fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 12h.01M12 12h.01M16 12h.01M21 12c0 4.418-4.03 8-9 8a9.863 9.863 0 01-4.255-.949L3 20l1.395-3.72C3.512 15.042 3 13.574 3 12c0-4.418 4.03-8 9-8s9 3.582 9 8z"/></svg>
                        Message
                    </button>
                    <button class="action-btn">
                        <svg fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"/></svg>
                        Profil
                    </button>
                </div>
            </div>

            <!-- Member 4 -->
            <div class="member-card" data-name="Antoine Bernard" onclick="openMemberDetail(this)">
                <div class="member-header">
                    <div class="member-avatar gradient-4">
                        AB
                        <span class="online-dot"></span>
                    </div>
                    <div class="member-info">
                        <h3>Antoine Bernard</h3>
                        <div class="role">Full-stack Developer</div>
                        <div class="email">antoine.bernard@flowboard.io</div>
                    </div>
                </div>
                <div class="member-stats">
                    <div class="member-stat">
                        <div class="num">28</div>
                        <div class="txt">Tâches</div>
                    </div>
                    <div class="member-stat">
                        <div class="num">5</div>
                        <div class="txt">Projets</div>
                    </div>
                    <div class="member-stat">
                        <div class="num">92%</div>
                        <div class="txt">Complétion</div>
                    </div>
                </div>
                <div class="member-projects">
                    <h4>Projets actifs</h4>
                    <div class="project-tags">
                        <span class="project-tag">CI/CD</span>
                        <span class="project-tag">Testing</span>
                    </div>
                </div>
                <div class="member-actions">
                    <button class="action-btn">
                        <svg fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 12h.01M12 12h.01M16 12h.01M21 12c0 4.418-4.03 8-9 8a9.863 9.863 0 01-4.255-.949L3 20l1.395-3.72C3.512 15.042 3 13.574 3 12c0-4.418 4.03-8 9-8s9 3.582 9 8z"/></svg>
                        Message
                    </button>
                    <button class="action-btn">
                        <svg fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"/></svg>
                        Profil
                    </button>
                </div>
            </div>

            <!-- Member 5 -->
            <div class="member-card" data-name="Claire Dubois" onclick="openMemberDetail(this)">
                <div class="member-header">
                    <div class="member-avatar gradient-5">
                        CD
                        <span class="online-dot"></span>
                    </div>
                    <div class="member-info">
                        <h3>Claire Dubois</h3>
                        <div class="role">QA Engineer</div>
                        <div class="email">claire.dubois@flowboard.io</div>
                    </div>
                </div>
                <div class="member-stats">
                    <div class="member-stat">
                        <div class="num">45</div>
                        <div class="txt">Tâches</div>
                    </div>
                    <div class="member-stat">
                        <div class="num">8</div>
                        <div class="txt">Projets</div>
                    </div>
                    <div class="member-stat">
                        <div class="num">100%</div>
                        <div class="txt">Complétion</div>
                    </div>
                </div>
                <div class="member-projects">
                    <h4>Projets actifs</h4>
                    <div class="project-tags">
                        <span class="project-tag">Testing</span>
                        <span class="project-tag">Documentation</span>
                    </div>
                </div>
                <div class="member-actions">
                    <button class="action-btn">
                        <svg fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 12h.01M12 12h.01M16 12h.01M21 12c0 4.418-4.03 8-9 8a9.863 9.863 0 01-4.255-.949L3 20l1.395-3.72C3.512 15.042 3 13.574 3 12c0-4.418 4.03-8 9-8s9 3.582 9 8z"/></svg>
                        Message
                    </button>
                    <button class="action-btn">
                        <svg fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"/></svg>
                        Profil
                    </button>
                </div>
            </div>

            <!-- Member 6 -->
            <div class="member-card" data-name="Eric François" onclick="openMemberDetail(this)">
                <div class="member-header">
                    <div class="member-avatar gradient-6">
                        EF
                        <span class="offline-dot"></span>
                    </div>
                    <div class="member-info">
                        <h3>Eric François</h3>
                        <div class="role">Mobile Developer</div>
                        <div class="email">eric.francois@flowboard.io</div>
                    </div>
                </div>
                <div class="member-stats">
                    <div class="member-stat">
                        <div class="num">15</div>
                        <div class="txt">Tâches</div>
                    </div>
                    <div class="member-stat">
                        <div class="num">2</div>
                        <div class="txt">Projets</div>
                    </div>
                    <div class="member-stat">
                        <div class="num">88%</div>
                        <div class="txt">Complétion</div>
                    </div>
                </div>
                <div class="member-projects">
                    <h4>Projets actifs</h4>
                    <div class="project-tags">
                        <span class="project-tag">Mobile App v2</span>
                        <span class="project-tag">React Native</span>
                    </div>
                </div>
                <div class="member-actions">
                    <button class="action-btn">
                        <svg fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 12h.01M12 12h.01M16 12h.01M21 12c0 4.418-4.03 8-9 8a9.863 9.863 0 01-4.255-.949L3 20l1.395-3.72C3.512 15.042 3 13.574 3 12c0-4.418 4.03-8 9-8s9 3.582 9 8z"/></svg>
                        Message
                    </button>
                    <button class="action-btn">
                        <svg fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"/></svg>
                        Profil
                    </button>
                </div>
            </div>
        </div>
    </main>

    <!-- Invite Modal -->
    <div class="modal-overlay" id="inviteModal">
        <div class="modal">
            <div class="modal-header">
                <h2>Inviter un membre</h2>
                <button class="modal-close" onclick="closeModal('inviteModal')">
                    <svg fill="none" stroke="currentColor" viewBox="0 0 24 24" width="20" height="20"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/></svg>
                </button>
            </div>
            <form onsubmit="inviteMember(event)">
                <div class="form-group">
                    <label>Adresse email</label>
                    <input type="email" placeholder="collegue@entreprise.com" required>
                </div>
                <div class="form-row">
                    <div class="form-group">
                        <label>Rôle</label>
                        <select>
                            <option>Développeur</option>
                            <option>Designer</option>
                            <option>Chef de projet</option>
                            <option>QA Engineer</option>
                        </select>
                    </div>
                    <div class="form-group">
                        <label>Permissions</label>
                        <select>
                            <option>Membre</option>
                            <option>Admin</option>
                            <option>Lecture seule</option>
                        </select>
                    </div>
                </div>
                <div class="modal-actions">
                    <button type="button" class="btn-secondary" onclick="closeModal('inviteModal')">Annuler</button>
                    <button type="submit" class="btn-primary">Envoyer l'invitation</button>
                </div>
            </form>
        </div>
    </div>

    <!-- Member Detail Modal -->
    <div class="modal-overlay" id="memberModal">
        <div class="modal" style="max-width: 550px;">
            <div class="modal-header">
                <h2>Détails du membre</h2>
                <button class="modal-close" onclick="closeModal('memberModal')">
                    <svg fill="none" stroke="currentColor" viewBox="0 0 24 24" width="20" height="20"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/></svg>
                </button>
            </div>
            <div class="member-detail" id="memberDetailContent">
                <!-- Content filled by JS -->
            </div>
        </div>
    </div>

    <script>
        // Filter members
        function filterMembers() {
            const query = document.getElementById('searchInput').value.toLowerCase();
            document.querySelectorAll('.member-card').forEach(card => {
                const name = card.dataset.name.toLowerCase();
                card.style.display = name.includes(query) ? 'block' : 'none';
            });
        }

        // Modal functions
        function openInviteModal() {
            document.getElementById('inviteModal').classList.add('active');
        }

        function closeModal(id) {
            document.getElementById(id).classList.remove('active');
        }

        // Member detail
        function openMemberDetail(card) {
            const name = card.querySelector('.member-info h3').textContent;
            const role = card.querySelector('.member-info .role').textContent;
            const email = card.querySelector('.member-info .email').textContent;
            const avatar = card.querySelector('.member-avatar').textContent.trim();
            const gradientClass = card.querySelector('.member-avatar').className.split(' ')[1];
            const stats = card.querySelectorAll('.member-stat');

            const content = `
                <div class="avatar-large ${gradientClass}">${avatar}</div>
                <h2>${name}</h2>
                <div class="role">${role}</div>
                <div class="email">${email}</div>
                <div class="detail-stats">
                    <div class="detail-stat">
                        <div class="num">${stats[0].querySelector('.num').textContent}</div>
                        <div class="txt">Tâches assignées</div>
                    </div>
                    <div class="detail-stat">
                        <div class="num">${stats[1].querySelector('.num').textContent}</div>
                        <div class="txt">Projets actifs</div>
                    </div>
                    <div class="detail-stat">
                        <div class="num">${stats[2].querySelector('.num').textContent}</div>
                        <div class="txt">Taux complétion</div>
                    </div>
                </div>
                <div class="activity-timeline">
                    <h4>Activité récente</h4>
                    <div class="timeline-item">
                        <div class="timeline-content">
                            <p>A complété la tâche "API Documentation"</p>
                            <span>Il y a 2 heures</span>
                        </div>
                    </div>
                    <div class="timeline-item">
                        <div class="timeline-content">
                            <p>A commenté sur "User Authentication"</p>
                            <span>Il y a 5 heures</span>
                        </div>
                    </div>
                    <div class="timeline-item">
                        <div class="timeline-content">
                            <p>A créé une nouvelle tâche</p>
                            <span>Hier</span>
                        </div>
                    </div>
                </div>
            `;

            document.getElementById('memberDetailContent').innerHTML = content;
            document.getElementById('memberModal').classList.add('active');
        }

        // Close modals on overlay click
        document.querySelectorAll('.modal-overlay').forEach(overlay => {
            overlay.addEventListener('click', function(e) {
                if (e.target === this) {
                    this.classList.remove('active');
                }
            });
        });

        // Invite member
        function inviteMember(e) {
            e.preventDefault();
            showNotification('Invitation envoyée avec succès');
            closeModal('inviteModal');
        }

        // Notification
        function showNotification(message) {
            const notif = document.createElement('div');
            notif.style.cssText = `
                position: fixed;
                bottom: 24px;
                right: 24px;
                background: linear-gradient(135deg, var(--primary), var(--accent-2));
                color: white;
                padding: 16px 24px;
                border-radius: 12px;
                font-weight: 500;
                z-index: 2000;
                box-shadow: 0 10px 40px rgba(99,102,241,0.4);
            `;
            notif.textContent = message;
            document.body.appendChild(notif);

            gsap.from(notif, { y: 20, opacity: 0, duration: 0.3 });

            setTimeout(() => {
                gsap.to(notif, { y: 20, opacity: 0, duration: 0.3, onComplete: () => notif.remove() });
            }, 3000);
        }

        // Animations
        gsap.from('.stat-card', {
            y: 20,
            opacity: 0,
            duration: 0.5,
            stagger: 0.1,
            ease: 'power2.out'
        });

        gsap.from('.member-card', {
            y: 30,
            opacity: 0,
            duration: 0.6,
            stagger: 0.1,
            delay: 0.2,
            ease: 'power3.out'
        });
    </script>
</body>
</html>
