<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Calendrier | FlowBoard</title>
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
        .nav-section-title { font-size: 0.7rem; text-transform: uppercase; letter-spacing: 1px; color: var(--gray); padding: 0 12px; margin-bottom: 8px; }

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
        .nav-item.active { background: linear-gradient(135deg, rgba(99,102,241,0.2), rgba(168,85,247,0.1)); color: var(--white); }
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
        .header-right { display: flex; gap: 12px; align-items: center; }

        .btn-secondary {
            background: var(--card);
            border: 1px solid var(--card-border);
            color: var(--white);
            padding: 10px 20px;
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
            background: linear-gradient(135deg, var(--primary), var(--accent-2));
            color: var(--white);
            padding: 10px 20px;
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

        /* Calendar Layout */
        .calendar-layout {
            display: grid;
            grid-template-columns: 1fr 320px;
            gap: 24px;
        }

        /* Calendar */
        .calendar-card {
            background: var(--card);
            border: 1px solid var(--card-border);
            border-radius: 20px;
            padding: 24px;
        }

        .calendar-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 24px;
        }

        .calendar-header h2 { font-size: 1.3rem; font-weight: 700; }

        .calendar-nav {
            display: flex;
            gap: 8px;
        }

        .nav-btn {
            width: 36px;
            height: 36px;
            border-radius: 10px;
            border: 1px solid var(--card-border);
            background: transparent;
            color: var(--gray);
            cursor: pointer;
            display: flex;
            align-items: center;
            justify-content: center;
            transition: all 0.2s ease;
        }

        .nav-btn:hover { background: var(--primary); border-color: var(--primary); color: var(--white); }

        .calendar-grid {
            display: grid;
            grid-template-columns: repeat(7, 1fr);
            gap: 4px;
        }

        .calendar-day-header {
            text-align: center;
            padding: 12px 0;
            font-size: 0.75rem;
            font-weight: 600;
            color: var(--gray);
            text-transform: uppercase;
        }

        .calendar-day {
            aspect-ratio: 1;
            display: flex;
            flex-direction: column;
            align-items: center;
            justify-content: flex-start;
            padding: 8px 4px;
            border-radius: 12px;
            cursor: pointer;
            transition: all 0.2s ease;
            position: relative;
        }

        .calendar-day:hover { background: rgba(255,255,255,0.05); }

        .calendar-day.other-month { opacity: 0.3; }

        .calendar-day.today {
            background: linear-gradient(135deg, rgba(99,102,241,0.2), rgba(168,85,247,0.1));
            border: 1px solid var(--primary);
        }

        .calendar-day.selected {
            background: var(--primary);
        }

        .calendar-day .day-number {
            font-size: 0.9rem;
            font-weight: 500;
            margin-bottom: 4px;
        }

        .calendar-day.today .day-number { color: var(--primary); font-weight: 700; }
        .calendar-day.selected .day-number { color: var(--white); }

        .event-dots {
            display: flex;
            gap: 3px;
        }

        .event-dot {
            width: 6px;
            height: 6px;
            border-radius: 50%;
        }

        .event-dot.purple { background: var(--primary); }
        .event-dot.cyan { background: var(--accent); }
        .event-dot.orange { background: var(--warning); }
        .event-dot.green { background: var(--success); }

        /* Sidebar Events */
        .events-sidebar {
            display: flex;
            flex-direction: column;
            gap: 20px;
        }

        .upcoming-events {
            background: var(--card);
            border: 1px solid var(--card-border);
            border-radius: 20px;
            padding: 24px;
        }

        .upcoming-events h3 {
            font-size: 1rem;
            font-weight: 600;
            margin-bottom: 16px;
            display: flex;
            align-items: center;
            gap: 8px;
        }

        .upcoming-events h3 span {
            background: var(--primary);
            color: var(--white);
            font-size: 0.7rem;
            padding: 2px 8px;
            border-radius: 10px;
        }

        .event-list { display: flex; flex-direction: column; gap: 12px; }

        .event-item {
            background: rgba(255,255,255,0.02);
            border: 1px solid var(--card-border);
            border-radius: 12px;
            padding: 16px;
            cursor: pointer;
            transition: all 0.2s ease;
            border-left: 3px solid transparent;
        }

        .event-item:hover {
            border-color: var(--primary);
            transform: translateX(4px);
        }

        .event-item.purple { border-left-color: var(--primary); }
        .event-item.cyan { border-left-color: var(--accent); }
        .event-item.orange { border-left-color: var(--warning); }
        .event-item.green { border-left-color: var(--success); }

        .event-time {
            font-size: 0.75rem;
            color: var(--gray);
            margin-bottom: 6px;
        }

        .event-title {
            font-size: 0.9rem;
            font-weight: 600;
            margin-bottom: 8px;
        }

        .event-meta {
            display: flex;
            align-items: center;
            gap: 8px;
        }

        .event-avatars {
            display: flex;
        }

        .event-avatar {
            width: 24px;
            height: 24px;
            border-radius: 50%;
            background: linear-gradient(135deg, var(--primary), var(--accent));
            border: 2px solid var(--darker);
            margin-left: -6px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 0.6rem;
            font-weight: 600;
        }

        .event-avatar:first-child { margin-left: 0; }

        .event-location {
            font-size: 0.75rem;
            color: var(--gray);
            display: flex;
            align-items: center;
            gap: 4px;
        }

        /* Mini Calendar */
        .mini-calendar {
            background: var(--card);
            border: 1px solid var(--card-border);
            border-radius: 20px;
            padding: 20px;
        }

        .mini-calendar h4 {
            font-size: 0.9rem;
            font-weight: 600;
            margin-bottom: 16px;
            text-align: center;
        }

        .mini-calendar-grid {
            display: grid;
            grid-template-columns: repeat(7, 1fr);
            gap: 2px;
            text-align: center;
        }

        .mini-calendar-grid .day-header {
            font-size: 0.65rem;
            color: var(--gray);
            padding: 4px;
        }

        .mini-calendar-grid .day {
            font-size: 0.75rem;
            padding: 6px;
            border-radius: 6px;
            cursor: pointer;
        }

        .mini-calendar-grid .day:hover { background: rgba(255,255,255,0.05); }
        .mini-calendar-grid .day.today { background: var(--primary); font-weight: 600; }
        .mini-calendar-grid .day.has-event::after {
            content: '';
            display: block;
            width: 4px;
            height: 4px;
            background: var(--accent);
            border-radius: 50%;
            margin: 2px auto 0;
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

        .modal-overlay.active { opacity: 1; visibility: visible; }

        .modal {
            background: var(--sidebar);
            border: 1px solid var(--card-border);
            border-radius: 20px;
            width: 100%;
            max-width: 450px;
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
        .form-group select,
        .form-group textarea {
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
        .form-group select:focus,
        .form-group textarea:focus { outline: none; border-color: var(--primary); }

        .form-group select option { background: var(--sidebar); }

        .form-row { display: grid; grid-template-columns: 1fr 1fr; gap: 16px; }

        .color-picker {
            display: flex;
            gap: 10px;
        }

        .color-option {
            width: 32px;
            height: 32px;
            border-radius: 8px;
            cursor: pointer;
            border: 2px solid transparent;
            transition: all 0.2s ease;
        }

        .color-option:hover { transform: scale(1.1); }
        .color-option.selected { border-color: var(--white); }
        .color-option.purple { background: var(--primary); }
        .color-option.cyan { background: var(--accent); }
        .color-option.orange { background: var(--warning); }
        .color-option.green { background: var(--success); }

        .modal-actions { display: flex; gap: 12px; justify-content: flex-end; margin-top: 24px; }

        /* Responsive */
        @media (max-width: 1200px) {
            .calendar-layout { grid-template-columns: 1fr; }
            .events-sidebar { display: grid; grid-template-columns: repeat(2, 1fr); }
        }

        @media (max-width: 1024px) {
            .sidebar { display: none; }
            .main { margin-left: 0; }
        }

        @media (max-width: 768px) {
            .events-sidebar { grid-template-columns: 1fr; }
            .header { flex-direction: column; gap: 16px; align-items: flex-start; }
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
            <a href="{{ route('demo.saas-gestion-projet.equipe') }}" class="nav-item">
                <svg fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4.354a4 4 0 110 5.292M15 21H3v-1a6 6 0 0112 0v1zm0 0h6v-1a6 6 0 00-9-5.197M13 7a4 4 0 11-8 0 4 4 0 018 0z"/></svg>
                Équipe
            </a>
            <a href="{{ route('demo.saas-gestion-projet.calendrier') }}" class="nav-item active">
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
                <h1>Calendrier</h1>
                <p>Planifiez vos réunions et deadlines</p>
            </div>
            <div class="header-right">
                <button class="btn-secondary">
                    <svg fill="none" stroke="currentColor" viewBox="0 0 24 24" width="18" height="18"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                    Aujourd'hui
                </button>
                <button class="btn-primary" onclick="openEventModal()">
                    <svg fill="none" stroke="currentColor" viewBox="0 0 24 24" width="18" height="18"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/></svg>
                    Nouvel événement
                </button>
            </div>
        </header>

        <div class="calendar-layout">
            <!-- Main Calendar -->
            <div class="calendar-card">
                <div class="calendar-header">
                    <h2 id="currentMonth">Janvier 2026</h2>
                    <div class="calendar-nav">
                        <button class="nav-btn" onclick="changeMonth(-1)">
                            <svg fill="none" stroke="currentColor" viewBox="0 0 24 24" width="18" height="18"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7"/></svg>
                        </button>
                        <button class="nav-btn" onclick="changeMonth(1)">
                            <svg fill="none" stroke="currentColor" viewBox="0 0 24 24" width="18" height="18"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"/></svg>
                        </button>
                    </div>
                </div>
                <div class="calendar-grid" id="calendarGrid">
                    <!-- Generated by JS -->
                </div>
            </div>

            <!-- Events Sidebar -->
            <div class="events-sidebar">
                <!-- Upcoming Events -->
                <div class="upcoming-events">
                    <h3>Événements à venir <span>5</span></h3>
                    <div class="event-list">
                        <div class="event-item purple" onclick="showEventDetail('Sprint Review')">
                            <div class="event-time">09:00 - 10:00</div>
                            <div class="event-title">Sprint Review</div>
                            <div class="event-meta">
                                <div class="event-avatars">
                                    <div class="event-avatar">SM</div>
                                    <div class="event-avatar">PL</div>
                                    <div class="event-avatar">JD</div>
                                </div>
                                <div class="event-location">
                                    <svg fill="none" stroke="currentColor" viewBox="0 0 24 24" width="12" height="12"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 10l4.553-2.276A1 1 0 0121 8.618v6.764a1 1 0 01-1.447.894L15 14M5 18h8a2 2 0 002-2V8a2 2 0 00-2-2H5a2 2 0 00-2 2v8a2 2 0 002 2z"/></svg>
                                    Google Meet
                                </div>
                            </div>
                        </div>
                        <div class="event-item cyan" onclick="showEventDetail('Design Review')">
                            <div class="event-time">14:00 - 15:30</div>
                            <div class="event-title">Design Review - Homepage</div>
                            <div class="event-meta">
                                <div class="event-avatars">
                                    <div class="event-avatar">JD</div>
                                    <div class="event-avatar">SM</div>
                                </div>
                                <div class="event-location">
                                    <svg fill="none" stroke="currentColor" viewBox="0 0 24 24" width="12" height="12"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z"/><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z"/></svg>
                                    Salle Créative
                                </div>
                            </div>
                        </div>
                        <div class="event-item orange" onclick="showEventDetail('Deadline')">
                            <div class="event-time">18:00</div>
                            <div class="event-title">Deadline API v2</div>
                            <div class="event-meta">
                                <div class="event-avatars">
                                    <div class="event-avatar">PL</div>
                                    <div class="event-avatar">AB</div>
                                </div>
                            </div>
                        </div>
                        <div class="event-item green" onclick="showEventDetail('Client Call')">
                            <div class="event-time">Demain 10:00</div>
                            <div class="event-title">Call Client - Projet XYZ</div>
                            <div class="event-meta">
                                <div class="event-avatars">
                                    <div class="event-avatar">SM</div>
                                </div>
                                <div class="event-location">
                                    <svg fill="none" stroke="currentColor" viewBox="0 0 24 24" width="12" height="12"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 5a2 2 0 012-2h3.28a1 1 0 01.948.684l1.498 4.493a1 1 0 01-.502 1.21l-2.257 1.13a11.042 11.042 0 005.516 5.516l1.13-2.257a1 1 0 011.21-.502l4.493 1.498a1 1 0 01.684.949V19a2 2 0 01-2 2h-1C9.716 21 3 14.284 3 6V5z"/></svg>
                                    Zoom
                                </div>
                            </div>
                        </div>
                        <div class="event-item purple" onclick="showEventDetail('Weekly')">
                            <div class="event-time">Vendredi 09:30</div>
                            <div class="event-title">Weekly Team Sync</div>
                            <div class="event-meta">
                                <div class="event-avatars">
                                    <div class="event-avatar">SM</div>
                                    <div class="event-avatar">JD</div>
                                    <div class="event-avatar">PL</div>
                                    <div class="event-avatar">+3</div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Mini Calendar Next Month -->
                <div class="mini-calendar">
                    <h4 id="nextMonthTitle">Février 2026</h4>
                    <div class="mini-calendar-grid" id="miniCalendar">
                        <!-- Generated by JS -->
                    </div>
                </div>
            </div>
        </div>
    </main>

    <!-- Event Modal -->
    <div class="modal-overlay" id="eventModal">
        <div class="modal">
            <div class="modal-header">
                <h2>Nouvel événement</h2>
                <button class="modal-close" onclick="closeModal()">
                    <svg fill="none" stroke="currentColor" viewBox="0 0 24 24" width="20" height="20"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/></svg>
                </button>
            </div>
            <form onsubmit="createEvent(event)">
                <div class="form-group">
                    <label>Titre de l'événement</label>
                    <input type="text" placeholder="Ex: Réunion d'équipe" required>
                </div>
                <div class="form-row">
                    <div class="form-group">
                        <label>Date</label>
                        <input type="date" required>
                    </div>
                    <div class="form-group">
                        <label>Heure</label>
                        <input type="time" required>
                    </div>
                </div>
                <div class="form-group">
                    <label>Lieu / Lien</label>
                    <input type="text" placeholder="Salle de réunion ou lien visio">
                </div>
                <div class="form-group">
                    <label>Couleur</label>
                    <div class="color-picker">
                        <div class="color-option purple selected" data-color="purple"></div>
                        <div class="color-option cyan" data-color="cyan"></div>
                        <div class="color-option orange" data-color="orange"></div>
                        <div class="color-option green" data-color="green"></div>
                    </div>
                </div>
                <div class="form-group">
                    <label>Participants</label>
                    <select multiple style="height: 100px;">
                        <option selected>Sophie Martin</option>
                        <option>Julie Dupont</option>
                        <option>Pierre Lambert</option>
                        <option>Antoine Bernard</option>
                        <option>Claire Dubois</option>
                    </select>
                </div>
                <div class="modal-actions">
                    <button type="button" class="btn-secondary" onclick="closeModal()">Annuler</button>
                    <button type="submit" class="btn-primary">Créer l'événement</button>
                </div>
            </form>
        </div>
    </div>

    <script>
        const months = ['Janvier', 'Février', 'Mars', 'Avril', 'Mai', 'Juin', 'Juillet', 'Août', 'Septembre', 'Octobre', 'Novembre', 'Décembre'];
        const days = ['Dim', 'Lun', 'Mar', 'Mer', 'Jeu', 'Ven', 'Sam'];

        let currentDate = new Date();
        let currentMonth = currentDate.getMonth();
        let currentYear = currentDate.getFullYear();

        // Events data
        const events = {
            '2026-01-08': [{ color: 'purple' }, { color: 'cyan' }],
            '2026-01-10': [{ color: 'orange' }],
            '2026-01-15': [{ color: 'green' }, { color: 'purple' }],
            '2026-01-20': [{ color: 'cyan' }],
            '2026-01-25': [{ color: 'purple' }, { color: 'orange' }, { color: 'green' }],
        };

        function renderCalendar() {
            const grid = document.getElementById('calendarGrid');
            grid.innerHTML = '';

            // Day headers
            days.forEach(day => {
                grid.innerHTML += `<div class="calendar-day-header">${day}</div>`;
            });

            const firstDay = new Date(currentYear, currentMonth, 1);
            const lastDay = new Date(currentYear, currentMonth + 1, 0);
            const startDay = firstDay.getDay();
            const totalDays = lastDay.getDate();

            // Previous month days
            const prevMonth = new Date(currentYear, currentMonth, 0);
            for (let i = startDay - 1; i >= 0; i--) {
                grid.innerHTML += `<div class="calendar-day other-month"><span class="day-number">${prevMonth.getDate() - i}</span></div>`;
            }

            // Current month days
            const today = new Date();
            for (let i = 1; i <= totalDays; i++) {
                const dateStr = `${currentYear}-${String(currentMonth + 1).padStart(2, '0')}-${String(i).padStart(2, '0')}`;
                const isToday = today.getDate() === i && today.getMonth() === currentMonth && today.getFullYear() === currentYear;
                const dayEvents = events[dateStr] || [];

                let eventDots = '';
                if (dayEvents.length > 0) {
                    eventDots = '<div class="event-dots">' + dayEvents.slice(0, 3).map(e => `<span class="event-dot ${e.color}"></span>`).join('') + '</div>';
                }

                grid.innerHTML += `
                    <div class="calendar-day ${isToday ? 'today' : ''}" onclick="selectDay(this, ${i})">
                        <span class="day-number">${i}</span>
                        ${eventDots}
                    </div>
                `;
            }

            // Next month days
            const remaining = 42 - (startDay + totalDays);
            for (let i = 1; i <= remaining; i++) {
                grid.innerHTML += `<div class="calendar-day other-month"><span class="day-number">${i}</span></div>`;
            }

            document.getElementById('currentMonth').textContent = `${months[currentMonth]} ${currentYear}`;

            // Update next month mini calendar
            renderMiniCalendar();
        }

        function renderMiniCalendar() {
            const nextMonth = (currentMonth + 1) % 12;
            const nextYear = currentMonth === 11 ? currentYear + 1 : currentYear;

            document.getElementById('nextMonthTitle').textContent = `${months[nextMonth]} ${nextYear}`;

            const grid = document.getElementById('miniCalendar');
            grid.innerHTML = '';

            // Day headers
            ['D', 'L', 'M', 'M', 'J', 'V', 'S'].forEach(d => {
                grid.innerHTML += `<div class="day-header">${d}</div>`;
            });

            const firstDay = new Date(nextYear, nextMonth, 1);
            const lastDay = new Date(nextYear, nextMonth + 1, 0);
            const startDay = firstDay.getDay();
            const totalDays = lastDay.getDate();

            // Empty cells
            for (let i = 0; i < startDay; i++) {
                grid.innerHTML += '<div class="day"></div>';
            }

            // Days
            for (let i = 1; i <= totalDays; i++) {
                const hasEvent = Math.random() > 0.7; // Random events for demo
                grid.innerHTML += `<div class="day ${hasEvent ? 'has-event' : ''}">${i}</div>`;
            }
        }

        function changeMonth(delta) {
            currentMonth += delta;
            if (currentMonth < 0) {
                currentMonth = 11;
                currentYear--;
            } else if (currentMonth > 11) {
                currentMonth = 0;
                currentYear++;
            }
            renderCalendar();

            // Animate
            gsap.from('#calendarGrid', {
                opacity: 0,
                x: delta > 0 ? 30 : -30,
                duration: 0.3,
                ease: 'power2.out'
            });
        }

        function selectDay(el, day) {
            document.querySelectorAll('.calendar-day.selected').forEach(d => d.classList.remove('selected'));
            el.classList.add('selected');
            showNotification(`Jour sélectionné: ${day} ${months[currentMonth]} ${currentYear}`);
        }

        // Modal functions
        function openEventModal() {
            document.getElementById('eventModal').classList.add('active');
        }

        function closeModal() {
            document.getElementById('eventModal').classList.remove('active');
        }

        document.getElementById('eventModal').addEventListener('click', function(e) {
            if (e.target === this) closeModal();
        });

        // Color picker
        document.querySelectorAll('.color-option').forEach(opt => {
            opt.addEventListener('click', function() {
                document.querySelectorAll('.color-option').forEach(o => o.classList.remove('selected'));
                this.classList.add('selected');
            });
        });

        function createEvent(e) {
            e.preventDefault();
            showNotification('Événement créé avec succès');
            closeModal();
        }

        function showEventDetail(name) {
            showNotification(`Événement: ${name}`);
        }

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

        // Initialize
        renderCalendar();

        // Animations
        gsap.from('.calendar-card', {
            y: 30,
            opacity: 0,
            duration: 0.6,
            ease: 'power3.out'
        });

        gsap.from('.upcoming-events, .mini-calendar', {
            y: 30,
            opacity: 0,
            duration: 0.6,
            stagger: 0.1,
            delay: 0.2,
            ease: 'power3.out'
        });

        gsap.from('.event-item', {
            x: 20,
            opacity: 0,
            duration: 0.4,
            stagger: 0.1,
            delay: 0.4,
            ease: 'power2.out'
        });
    </script>
</body>
</html>
