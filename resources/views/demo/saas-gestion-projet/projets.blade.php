<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Projets | FlowBoard</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">
    <script src="https://cdnjs.cloudflare.com/ajax/libs/gsap/3.12.2/gsap.min.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/Sortable/1.15.0/Sortable.min.js"></script>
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

        .logo-text {
            font-size: 1.2rem;
            font-weight: 700;
            color: var(--white);
        }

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

        .nav-badge {
            margin-left: auto;
            background: var(--primary);
            color: var(--white);
            font-size: 0.7rem;
            padding: 2px 8px;
            border-radius: 10px;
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

        .user-info h4 { font-size: 0.9rem; font-weight: 600; }
        .user-info span { font-size: 0.75rem; color: var(--gray); }

        /* Main */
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

        .header-left h1 { font-size: 1.8rem; font-weight: 700; margin-bottom: 4px; }
        .header-left p { color: var(--gray); font-size: 0.9rem; }

        .header-right { display: flex; gap: 12px; align-items: center; }

        .btn-secondary {
            background: var(--card);
            border: 1px solid var(--card-border);
            color: var(--white);
            padding: 12px 20px;
            border-radius: 10px;
            font-weight: 500;
            font-size: 0.9rem;
            cursor: pointer;
            display: flex;
            align-items: center;
            gap: 8px;
            transition: all 0.2s ease;
        }

        .btn-secondary:hover { background: rgba(255,255,255,0.08); }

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

        /* View Toggle */
        .view-toggle {
            display: flex;
            background: var(--card);
            border: 1px solid var(--card-border);
            border-radius: 10px;
            padding: 4px;
        }

        .view-btn {
            padding: 8px 16px;
            border: none;
            background: transparent;
            color: var(--gray);
            border-radius: 8px;
            cursor: pointer;
            display: flex;
            align-items: center;
            gap: 6px;
            font-size: 0.85rem;
            transition: all 0.2s ease;
        }

        .view-btn.active {
            background: var(--primary);
            color: var(--white);
        }

        .view-btn svg { width: 16px; height: 16px; }

        /* Kanban Board */
        .kanban-board {
            display: grid;
            grid-template-columns: repeat(4, 1fr);
            gap: 20px;
            min-height: calc(100vh - 180px);
        }

        .kanban-column {
            background: var(--card);
            border: 1px solid var(--card-border);
            border-radius: 16px;
            padding: 16px;
            display: flex;
            flex-direction: column;
        }

        .column-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 16px;
            padding-bottom: 12px;
            border-bottom: 1px solid var(--card-border);
        }

        .column-title {
            display: flex;
            align-items: center;
            gap: 10px;
        }

        .column-dot {
            width: 10px;
            height: 10px;
            border-radius: 50%;
        }

        .column-dot.backlog { background: var(--gray); }
        .column-dot.todo { background: var(--primary); }
        .column-dot.progress { background: var(--warning); }
        .column-dot.done { background: var(--success); }

        .column-title h3 {
            font-size: 0.95rem;
            font-weight: 600;
        }

        .column-count {
            background: rgba(255,255,255,0.1);
            padding: 2px 10px;
            border-radius: 10px;
            font-size: 0.75rem;
            color: var(--gray);
        }

        .column-add {
            width: 28px;
            height: 28px;
            border-radius: 8px;
            border: none;
            background: rgba(255,255,255,0.05);
            color: var(--gray);
            cursor: pointer;
            display: flex;
            align-items: center;
            justify-content: center;
            transition: all 0.2s ease;
        }

        .column-add:hover {
            background: var(--primary);
            color: var(--white);
        }

        .task-list {
            flex: 1;
            display: flex;
            flex-direction: column;
            gap: 12px;
            min-height: 200px;
        }

        /* Task Card */
        .task-card {
            background: rgba(255,255,255,0.02);
            border: 1px solid var(--card-border);
            border-radius: 12px;
            padding: 16px;
            cursor: grab;
            transition: all 0.2s ease;
        }

        .task-card:hover {
            border-color: var(--primary);
            transform: translateY(-2px);
            box-shadow: 0 10px 30px rgba(0,0,0,0.3);
        }

        .task-card.dragging {
            opacity: 0.5;
            transform: rotate(3deg);
        }

        .task-card.ghost {
            opacity: 0.3;
            background: var(--primary);
        }

        .task-labels {
            display: flex;
            gap: 6px;
            margin-bottom: 10px;
        }

        .task-label {
            padding: 3px 8px;
            border-radius: 4px;
            font-size: 0.65rem;
            font-weight: 600;
            text-transform: uppercase;
        }

        .task-label.design { background: rgba(168,85,247,0.2); color: var(--accent-2); }
        .task-label.dev { background: rgba(34,211,238,0.2); color: var(--accent); }
        .task-label.urgent { background: rgba(239,68,68,0.2); color: var(--danger); }
        .task-label.feature { background: rgba(16,185,129,0.2); color: var(--success); }

        .task-title {
            font-size: 0.9rem;
            font-weight: 600;
            margin-bottom: 12px;
            line-height: 1.4;
        }

        .task-meta {
            display: flex;
            justify-content: space-between;
            align-items: center;
        }

        .task-assignees {
            display: flex;
        }

        .task-assignee {
            width: 28px;
            height: 28px;
            border-radius: 50%;
            background: linear-gradient(135deg, var(--primary), var(--accent));
            border: 2px solid var(--darker);
            margin-left: -6px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 0.65rem;
            font-weight: 600;
        }

        .task-assignee:first-child { margin-left: 0; }

        .task-info {
            display: flex;
            gap: 12px;
            color: var(--gray);
            font-size: 0.75rem;
        }

        .task-info span {
            display: flex;
            align-items: center;
            gap: 4px;
        }

        .task-info svg { width: 14px; height: 14px; }

        /* Add Task Button */
        .add-task-btn {
            width: 100%;
            padding: 12px;
            border: 1px dashed var(--card-border);
            border-radius: 10px;
            background: transparent;
            color: var(--gray);
            font-size: 0.85rem;
            cursor: pointer;
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 8px;
            transition: all 0.2s ease;
            margin-top: auto;
        }

        .add-task-btn:hover {
            border-color: var(--primary);
            color: var(--primary);
            background: rgba(99,102,241,0.05);
        }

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

        .modal-overlay.active {
            opacity: 1;
            visibility: visible;
        }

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

        .modal-overlay.active .modal {
            transform: translateY(0) scale(1);
        }

        .modal-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 24px;
        }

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

        .form-group label {
            display: block;
            font-size: 0.85rem;
            font-weight: 500;
            color: var(--gray);
            margin-bottom: 8px;
        }

        .form-group input,
        .form-group textarea,
        .form-group select {
            width: 100%;
            padding: 12px 16px;
            background: var(--card);
            border: 1px solid var(--card-border);
            border-radius: 10px;
            color: var(--white);
            font-size: 0.9rem;
            font-family: inherit;
            transition: all 0.2s ease;
        }

        .form-group input:focus,
        .form-group textarea:focus,
        .form-group select:focus {
            outline: none;
            border-color: var(--primary);
        }

        .form-group textarea { resize: vertical; min-height: 100px; }

        .form-group select option { background: var(--sidebar); }

        .form-row {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 16px;
        }

        .modal-actions {
            display: flex;
            gap: 12px;
            justify-content: flex-end;
            margin-top: 24px;
        }

        /* Responsive */
        @media (max-width: 1400px) {
            .kanban-board { grid-template-columns: repeat(2, 1fr); }
        }

        @media (max-width: 1024px) {
            .sidebar { display: none; }
            .main { margin-left: 0; }
        }

        @media (max-width: 768px) {
            .kanban-board { grid-template-columns: 1fr; }
            .header { flex-direction: column; gap: 16px; align-items: flex-start; }
            .header-right { width: 100%; flex-wrap: wrap; }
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
            <a href="{{ route('demo.saas-gestion-projet.projets') }}" class="nav-item active">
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

    <!-- Main -->
    <main class="main">
        <header class="header">
            <div class="header-left">
                <h1>Projets</h1>
                <p>Gérez vos tâches avec le tableau Kanban</p>
            </div>
            <div class="header-right">
                <div class="view-toggle">
                    <button class="view-btn active">
                        <svg fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 17V7m0 10a2 2 0 01-2 2H5a2 2 0 01-2-2V7a2 2 0 012-2h2a2 2 0 012 2m0 10a2 2 0 002 2h2a2 2 0 002-2M9 7a2 2 0 012-2h2a2 2 0 012 2m0 10V7m0 10a2 2 0 002 2h2a2 2 0 002-2V7a2 2 0 00-2-2h-2a2 2 0 00-2 2"/></svg>
                        Kanban
                    </button>
                    <button class="view-btn">
                        <svg fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 10h16M4 14h16M4 18h16"/></svg>
                        Liste
                    </button>
                </div>
                <button class="btn-secondary">
                    <svg fill="none" stroke="currentColor" viewBox="0 0 24 24" width="18" height="18"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 4a1 1 0 011-1h16a1 1 0 011 1v2.586a1 1 0 01-.293.707l-6.414 6.414a1 1 0 00-.293.707V17l-4 4v-6.586a1 1 0 00-.293-.707L3.293 7.293A1 1 0 013 6.586V4z"/></svg>
                    Filtrer
                </button>
                <button class="btn-primary" onclick="openModal()">
                    <svg fill="none" stroke="currentColor" viewBox="0 0 24 24" width="18" height="18"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/></svg>
                    Nouvelle tâche
                </button>
            </div>
        </header>

        <!-- Kanban Board -->
        <div class="kanban-board">
            <!-- Backlog -->
            <div class="kanban-column">
                <div class="column-header">
                    <div class="column-title">
                        <span class="column-dot backlog"></span>
                        <h3>Backlog</h3>
                        <span class="column-count">4</span>
                    </div>
                    <button class="column-add" onclick="openModal()">
                        <svg fill="none" stroke="currentColor" viewBox="0 0 24 24" width="16" height="16"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/></svg>
                    </button>
                </div>
                <div class="task-list" id="backlog">
                    <div class="task-card" draggable="true">
                        <div class="task-labels">
                            <span class="task-label feature">Feature</span>
                        </div>
                        <h4 class="task-title">Implémenter le système de notifications push</h4>
                        <div class="task-meta">
                            <div class="task-assignees">
                                <div class="task-assignee">PL</div>
                            </div>
                            <div class="task-info">
                                <span><svg fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 12h.01M12 12h.01M16 12h.01M21 12c0 4.418-4.03 8-9 8a9.863 9.863 0 01-4.255-.949L3 20l1.395-3.72C3.512 15.042 3 13.574 3 12c0-4.418 4.03-8 9-8s9 3.582 9 8z"/></svg> 3</span>
                                <span><svg fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15.172 7l-6.586 6.586a2 2 0 102.828 2.828l6.414-6.586a4 4 0 00-5.656-5.656l-6.415 6.585a6 6 0 108.486 8.486L20.5 13"/></svg> 2</span>
                            </div>
                        </div>
                    </div>
                    <div class="task-card" draggable="true">
                        <div class="task-labels">
                            <span class="task-label design">Design</span>
                        </div>
                        <h4 class="task-title">Créer les maquettes du nouveau dashboard</h4>
                        <div class="task-meta">
                            <div class="task-assignees">
                                <div class="task-assignee">JD</div>
                                <div class="task-assignee">SM</div>
                            </div>
                            <div class="task-info">
                                <span><svg fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 12h.01M12 12h.01M16 12h.01M21 12c0 4.418-4.03 8-9 8a9.863 9.863 0 01-4.255-.949L3 20l1.395-3.72C3.512 15.042 3 13.574 3 12c0-4.418 4.03-8 9-8s9 3.582 9 8z"/></svg> 8</span>
                            </div>
                        </div>
                    </div>
                    <div class="task-card" draggable="true">
                        <div class="task-labels">
                            <span class="task-label dev">Dev</span>
                        </div>
                        <h4 class="task-title">Optimiser les requêtes API</h4>
                        <div class="task-meta">
                            <div class="task-assignees">
                                <div class="task-assignee">AB</div>
                            </div>
                            <div class="task-info">
                                <span><svg fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 12h.01M12 12h.01M16 12h.01M21 12c0 4.418-4.03 8-9 8a9.863 9.863 0 01-4.255-.949L3 20l1.395-3.72C3.512 15.042 3 13.574 3 12c0-4.418 4.03-8 9-8s9 3.582 9 8z"/></svg> 1</span>
                            </div>
                        </div>
                    </div>
                    <div class="task-card" draggable="true">
                        <div class="task-labels">
                            <span class="task-label feature">Feature</span>
                        </div>
                        <h4 class="task-title">Export des rapports en PDF</h4>
                        <div class="task-meta">
                            <div class="task-assignees">
                                <div class="task-assignee">CD</div>
                            </div>
                            <div class="task-info">
                                <span><svg fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15.172 7l-6.586 6.586a2 2 0 102.828 2.828l6.414-6.586a4 4 0 00-5.656-5.656l-6.415 6.585a6 6 0 108.486 8.486L20.5 13"/></svg> 1</span>
                            </div>
                        </div>
                    </div>
                </div>
                <button class="add-task-btn" onclick="openModal()">
                    <svg fill="none" stroke="currentColor" viewBox="0 0 24 24" width="16" height="16"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/></svg>
                    Ajouter une tâche
                </button>
            </div>

            <!-- To Do -->
            <div class="kanban-column">
                <div class="column-header">
                    <div class="column-title">
                        <span class="column-dot todo"></span>
                        <h3>À faire</h3>
                        <span class="column-count">3</span>
                    </div>
                    <button class="column-add" onclick="openModal()">
                        <svg fill="none" stroke="currentColor" viewBox="0 0 24 24" width="16" height="16"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/></svg>
                    </button>
                </div>
                <div class="task-list" id="todo">
                    <div class="task-card" draggable="true">
                        <div class="task-labels">
                            <span class="task-label urgent">Urgent</span>
                            <span class="task-label dev">Dev</span>
                        </div>
                        <h4 class="task-title">Corriger le bug de connexion sur mobile</h4>
                        <div class="task-meta">
                            <div class="task-assignees">
                                <div class="task-assignee">EF</div>
                            </div>
                            <div class="task-info">
                                <span><svg fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 12h.01M12 12h.01M16 12h.01M21 12c0 4.418-4.03 8-9 8a9.863 9.863 0 01-4.255-.949L3 20l1.395-3.72C3.512 15.042 3 13.574 3 12c0-4.418 4.03-8 9-8s9 3.582 9 8z"/></svg> 5</span>
                            </div>
                        </div>
                    </div>
                    <div class="task-card" draggable="true">
                        <div class="task-labels">
                            <span class="task-label design">Design</span>
                        </div>
                        <h4 class="task-title">Refonte de la page d'accueil</h4>
                        <div class="task-meta">
                            <div class="task-assignees">
                                <div class="task-assignee">JD</div>
                            </div>
                            <div class="task-info">
                                <span><svg fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 12h.01M12 12h.01M16 12h.01M21 12c0 4.418-4.03 8-9 8a9.863 9.863 0 01-4.255-.949L3 20l1.395-3.72C3.512 15.042 3 13.574 3 12c0-4.418 4.03-8 9-8s9 3.582 9 8z"/></svg> 2</span>
                                <span><svg fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15.172 7l-6.586 6.586a2 2 0 102.828 2.828l6.414-6.586a4 4 0 00-5.656-5.656l-6.415 6.585a6 6 0 108.486 8.486L20.5 13"/></svg> 4</span>
                            </div>
                        </div>
                    </div>
                    <div class="task-card" draggable="true">
                        <div class="task-labels">
                            <span class="task-label feature">Feature</span>
                        </div>
                        <h4 class="task-title">Intégration du paiement Stripe</h4>
                        <div class="task-meta">
                            <div class="task-assignees">
                                <div class="task-assignee">PL</div>
                                <div class="task-assignee">AB</div>
                            </div>
                            <div class="task-info">
                                <span><svg fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 12h.01M12 12h.01M16 12h.01M21 12c0 4.418-4.03 8-9 8a9.863 9.863 0 01-4.255-.949L3 20l1.395-3.72C3.512 15.042 3 13.574 3 12c0-4.418 4.03-8 9-8s9 3.582 9 8z"/></svg> 12</span>
                            </div>
                        </div>
                    </div>
                </div>
                <button class="add-task-btn" onclick="openModal()">
                    <svg fill="none" stroke="currentColor" viewBox="0 0 24 24" width="16" height="16"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/></svg>
                    Ajouter une tâche
                </button>
            </div>

            <!-- In Progress -->
            <div class="kanban-column">
                <div class="column-header">
                    <div class="column-title">
                        <span class="column-dot progress"></span>
                        <h3>En cours</h3>
                        <span class="column-count">2</span>
                    </div>
                    <button class="column-add" onclick="openModal()">
                        <svg fill="none" stroke="currentColor" viewBox="0 0 24 24" width="16" height="16"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/></svg>
                    </button>
                </div>
                <div class="task-list" id="progress">
                    <div class="task-card" draggable="true">
                        <div class="task-labels">
                            <span class="task-label dev">Dev</span>
                        </div>
                        <h4 class="task-title">Développement de l'API REST v2</h4>
                        <div class="task-meta">
                            <div class="task-assignees">
                                <div class="task-assignee">SM</div>
                                <div class="task-assignee">PL</div>
                                <div class="task-assignee">AB</div>
                            </div>
                            <div class="task-info">
                                <span><svg fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 12h.01M12 12h.01M16 12h.01M21 12c0 4.418-4.03 8-9 8a9.863 9.863 0 01-4.255-.949L3 20l1.395-3.72C3.512 15.042 3 13.574 3 12c0-4.418 4.03-8 9-8s9 3.582 9 8z"/></svg> 24</span>
                                <span><svg fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15.172 7l-6.586 6.586a2 2 0 102.828 2.828l6.414-6.586a4 4 0 00-5.656-5.656l-6.415 6.585a6 6 0 108.486 8.486L20.5 13"/></svg> 8</span>
                            </div>
                        </div>
                    </div>
                    <div class="task-card" draggable="true">
                        <div class="task-labels">
                            <span class="task-label design">Design</span>
                            <span class="task-label urgent">Urgent</span>
                        </div>
                        <h4 class="task-title">Design System - Composants UI</h4>
                        <div class="task-meta">
                            <div class="task-assignees">
                                <div class="task-assignee">JD</div>
                            </div>
                            <div class="task-info">
                                <span><svg fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 12h.01M12 12h.01M16 12h.01M21 12c0 4.418-4.03 8-9 8a9.863 9.863 0 01-4.255-.949L3 20l1.395-3.72C3.512 15.042 3 13.574 3 12c0-4.418 4.03-8 9-8s9 3.582 9 8z"/></svg> 6</span>
                            </div>
                        </div>
                    </div>
                </div>
                <button class="add-task-btn" onclick="openModal()">
                    <svg fill="none" stroke="currentColor" viewBox="0 0 24 24" width="16" height="16"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/></svg>
                    Ajouter une tâche
                </button>
            </div>

            <!-- Done -->
            <div class="kanban-column">
                <div class="column-header">
                    <div class="column-title">
                        <span class="column-dot done"></span>
                        <h3>Terminé</h3>
                        <span class="column-count">5</span>
                    </div>
                    <button class="column-add" onclick="openModal()">
                        <svg fill="none" stroke="currentColor" viewBox="0 0 24 24" width="16" height="16"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/></svg>
                    </button>
                </div>
                <div class="task-list" id="done">
                    <div class="task-card" draggable="true">
                        <div class="task-labels">
                            <span class="task-label dev">Dev</span>
                        </div>
                        <h4 class="task-title">Mise en place CI/CD</h4>
                        <div class="task-meta">
                            <div class="task-assignees">
                                <div class="task-assignee">AB</div>
                            </div>
                            <div class="task-info">
                                <span><svg fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/></svg> Fait</span>
                            </div>
                        </div>
                    </div>
                    <div class="task-card" draggable="true">
                        <div class="task-labels">
                            <span class="task-label feature">Feature</span>
                        </div>
                        <h4 class="task-title">Système d'authentification OAuth</h4>
                        <div class="task-meta">
                            <div class="task-assignees">
                                <div class="task-assignee">PL</div>
                                <div class="task-assignee">EF</div>
                            </div>
                            <div class="task-info">
                                <span><svg fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/></svg> Fait</span>
                            </div>
                        </div>
                    </div>
                    <div class="task-card" draggable="true">
                        <div class="task-labels">
                            <span class="task-label design">Design</span>
                        </div>
                        <h4 class="task-title">Création des icônes personnalisées</h4>
                        <div class="task-meta">
                            <div class="task-assignees">
                                <div class="task-assignee">JD</div>
                            </div>
                            <div class="task-info">
                                <span><svg fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/></svg> Fait</span>
                            </div>
                        </div>
                    </div>
                    <div class="task-card" draggable="true">
                        <div class="task-labels">
                            <span class="task-label dev">Dev</span>
                        </div>
                        <h4 class="task-title">Tests unitaires module paiement</h4>
                        <div class="task-meta">
                            <div class="task-assignees">
                                <div class="task-assignee">CD</div>
                            </div>
                            <div class="task-info">
                                <span><svg fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/></svg> Fait</span>
                            </div>
                        </div>
                    </div>
                    <div class="task-card" draggable="true">
                        <div class="task-labels">
                            <span class="task-label feature">Feature</span>
                        </div>
                        <h4 class="task-title">Migration base de données</h4>
                        <div class="task-meta">
                            <div class="task-assignees">
                                <div class="task-assignee">SM</div>
                            </div>
                            <div class="task-info">
                                <span><svg fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/></svg> Fait</span>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </main>

    <!-- Modal -->
    <div class="modal-overlay" id="taskModal">
        <div class="modal">
            <div class="modal-header">
                <h2>Nouvelle tâche</h2>
                <button class="modal-close" onclick="closeModal()">
                    <svg fill="none" stroke="currentColor" viewBox="0 0 24 24" width="20" height="20"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/></svg>
                </button>
            </div>
            <form id="taskForm" onsubmit="addTask(event)">
                <div class="form-group">
                    <label>Titre de la tâche</label>
                    <input type="text" id="taskTitle" placeholder="Ex: Créer une nouvelle fonctionnalité" required>
                </div>
                <div class="form-group">
                    <label>Description</label>
                    <textarea id="taskDesc" placeholder="Décrivez la tâche en détail..."></textarea>
                </div>
                <div class="form-row">
                    <div class="form-group">
                        <label>Colonne</label>
                        <select id="taskColumn">
                            <option value="backlog">Backlog</option>
                            <option value="todo">À faire</option>
                            <option value="progress">En cours</option>
                            <option value="done">Terminé</option>
                        </select>
                    </div>
                    <div class="form-group">
                        <label>Label</label>
                        <select id="taskLabel">
                            <option value="feature">Feature</option>
                            <option value="dev">Dev</option>
                            <option value="design">Design</option>
                            <option value="urgent">Urgent</option>
                        </select>
                    </div>
                </div>
                <div class="form-group">
                    <label>Assigné à</label>
                    <select id="taskAssignee">
                        <option value="SM">Sophie Martin</option>
                        <option value="JD">Julie Dupont</option>
                        <option value="PL">Pierre Lambert</option>
                        <option value="AB">Antoine Bernard</option>
                        <option value="CD">Claire Dubois</option>
                        <option value="EF">Eric François</option>
                    </select>
                </div>
                <div class="modal-actions">
                    <button type="button" class="btn-secondary" onclick="closeModal()">Annuler</button>
                    <button type="submit" class="btn-primary">Créer la tâche</button>
                </div>
            </form>
        </div>
    </div>

    <script>
        // Initialize Sortable for each column
        document.querySelectorAll('.task-list').forEach(list => {
            new Sortable(list, {
                group: 'kanban',
                animation: 200,
                ghostClass: 'ghost',
                dragClass: 'dragging',
                onEnd: function(evt) {
                    updateColumnCounts();
                    // Show notification
                    showNotification('Tâche déplacée avec succès');
                }
            });
        });

        // Update column counts
        function updateColumnCounts() {
            document.querySelectorAll('.kanban-column').forEach(column => {
                const count = column.querySelector('.task-list').children.length;
                column.querySelector('.column-count').textContent = count;
            });
        }

        // Modal functions
        function openModal() {
            document.getElementById('taskModal').classList.add('active');
        }

        function closeModal() {
            document.getElementById('taskModal').classList.remove('active');
            document.getElementById('taskForm').reset();
        }

        // Close modal on overlay click
        document.getElementById('taskModal').addEventListener('click', function(e) {
            if (e.target === this) closeModal();
        });

        // Close modal on Escape key
        document.addEventListener('keydown', function(e) {
            if (e.key === 'Escape') closeModal();
        });

        // Add new task
        function addTask(e) {
            e.preventDefault();

            const title = document.getElementById('taskTitle').value;
            const column = document.getElementById('taskColumn').value;
            const label = document.getElementById('taskLabel').value;
            const assignee = document.getElementById('taskAssignee').value;

            const taskHTML = `
                <div class="task-card" draggable="true">
                    <div class="task-labels">
                        <span class="task-label ${label}">${label.charAt(0).toUpperCase() + label.slice(1)}</span>
                    </div>
                    <h4 class="task-title">${title}</h4>
                    <div class="task-meta">
                        <div class="task-assignees">
                            <div class="task-assignee">${assignee}</div>
                        </div>
                        <div class="task-info">
                            <span><svg fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 12h.01M12 12h.01M16 12h.01M21 12c0 4.418-4.03 8-9 8a9.863 9.863 0 01-4.255-.949L3 20l1.395-3.72C3.512 15.042 3 13.574 3 12c0-4.418 4.03-8 9-8s9 3.582 9 8z"/></svg> 0</span>
                        </div>
                    </div>
                </div>
            `;

            const taskList = document.getElementById(column);
            taskList.insertAdjacentHTML('afterbegin', taskHTML);

            // Animate new task
            const newTask = taskList.firstElementChild;
            gsap.from(newTask, {
                y: -20,
                opacity: 0,
                duration: 0.4,
                ease: 'power2.out'
            });

            updateColumnCounts();
            closeModal();
            showNotification('Tâche créée avec succès');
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

            gsap.from(notif, {
                y: 20,
                opacity: 0,
                duration: 0.3,
                ease: 'power2.out'
            });

            setTimeout(() => {
                gsap.to(notif, {
                    y: 20,
                    opacity: 0,
                    duration: 0.3,
                    ease: 'power2.in',
                    onComplete: () => notif.remove()
                });
            }, 3000);
        }

        // View toggle
        document.querySelectorAll('.view-btn').forEach(btn => {
            btn.addEventListener('click', function() {
                document.querySelectorAll('.view-btn').forEach(b => b.classList.remove('active'));
                this.classList.add('active');
            });
        });

        // Initial animations
        gsap.from('.kanban-column', {
            y: 30,
            opacity: 0,
            duration: 0.6,
            stagger: 0.1,
            ease: 'power3.out'
        });

        gsap.from('.task-card', {
            y: 20,
            opacity: 0,
            duration: 0.4,
            stagger: 0.05,
            delay: 0.3,
            ease: 'power2.out'
        });
    </script>
</body>
</html>
