<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard Admin | Soufiane Simmou</title>
    <meta name="robots" content="noindex, nofollow">

    <!-- Fonts -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800&family=JetBrains+Mono:wght@400;500&display=swap" rel="stylesheet">

    <style>
        :root {
            --accent: #ff4d00;
            --accent-hover: #ff6a2a;
            --bg: #0a0a0a;
            --bg-card: #111111;
            --bg-card-hover: #1a1a1a;
            --text: #ffffff;
            --text-muted: #9ca3af;
            --border: #1f1f1f;
            --success: #10b981;
            --warning: #f59e0b;
            --danger: #ef4444;
            --info: #3b82f6;
        }

        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: 'Inter', system-ui, sans-serif;
            background-color: var(--bg);
            color: var(--text);
            line-height: 1.6;
            min-height: 100vh;
        }

        /* Header */
        .admin-header {
            background: var(--bg-card);
            border-bottom: 1px solid var(--border);
            padding: 1rem 2rem;
            position: sticky;
            top: 0;
            z-index: 100;
        }

        .admin-header-inner {
            max-width: 1600px;
            margin: 0 auto;
            display: flex;
            justify-content: space-between;
            align-items: center;
        }

        .admin-logo {
            display: flex;
            align-items: center;
            gap: 0.75rem;
            font-size: 1.25rem;
            font-weight: 700;
            color: var(--text);
            text-decoration: none;
        }

        .admin-logo-icon {
            width: 40px;
            height: 40px;
            background: linear-gradient(135deg, var(--accent) 0%, var(--accent-hover) 100%);
            border-radius: 10px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-weight: 800;
        }

        .admin-nav {
            display: flex;
            gap: 1rem;
        }

        .admin-nav a {
            color: var(--text-muted);
            text-decoration: none;
            padding: 0.5rem 1rem;
            border-radius: 8px;
            transition: all 0.3s ease;
            font-size: 0.9rem;
        }

        .admin-nav a:hover {
            color: var(--text);
            background: var(--bg-card-hover);
        }

        .admin-nav a.active {
            color: var(--accent);
            background: rgba(255, 77, 0, 0.1);
        }

        /* Main Content */
        .admin-main {
            max-width: 1600px;
            margin: 0 auto;
            padding: 2rem;
        }

        .admin-title {
            font-size: 2rem;
            font-weight: 700;
            margin-bottom: 0.5rem;
        }

        .admin-subtitle {
            color: var(--text-muted);
            margin-bottom: 2rem;
        }

        /* Stats Grid */
        .stats-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(240px, 1fr));
            gap: 1.5rem;
            margin-bottom: 2rem;
        }

        .stat-card {
            background: var(--bg-card);
            border: 1px solid var(--border);
            border-radius: 16px;
            padding: 1.5rem;
            transition: all 0.3s ease;
        }

        .stat-card:hover {
            transform: translateY(-4px);
            border-color: var(--accent);
            box-shadow: 0 20px 40px rgba(0, 0, 0, 0.3);
        }

        .stat-card-header {
            display: flex;
            justify-content: space-between;
            align-items: flex-start;
            margin-bottom: 1rem;
        }

        .stat-card-icon {
            width: 48px;
            height: 48px;
            border-radius: 12px;
            display: flex;
            align-items: center;
            justify-content: center;
        }

        .stat-card-icon.orange { background: rgba(255, 77, 0, 0.15); color: var(--accent); }
        .stat-card-icon.green { background: rgba(16, 185, 129, 0.15); color: var(--success); }
        .stat-card-icon.blue { background: rgba(59, 130, 246, 0.15); color: var(--info); }
        .stat-card-icon.yellow { background: rgba(245, 158, 11, 0.15); color: var(--warning); }

        .stat-card-value {
            font-size: 2.5rem;
            font-weight: 800;
            line-height: 1;
            margin-bottom: 0.5rem;
        }

        .stat-card-label {
            color: var(--text-muted);
            font-size: 0.9rem;
        }

        /* Section */
        .admin-section {
            background: var(--bg-card);
            border: 1px solid var(--border);
            border-radius: 16px;
            margin-bottom: 2rem;
            overflow: hidden;
        }

        .admin-section-header {
            padding: 1.5rem;
            border-bottom: 1px solid var(--border);
            display: flex;
            justify-content: space-between;
            align-items: center;
        }

        .admin-section-title {
            font-size: 1.25rem;
            font-weight: 600;
        }

        .admin-section-badge {
            background: var(--accent);
            color: white;
            padding: 0.25rem 0.75rem;
            border-radius: 20px;
            font-size: 0.8rem;
            font-weight: 600;
        }

        /* Grid Layout */
        .admin-grid {
            display: grid;
            grid-template-columns: 2fr 1fr;
            gap: 2rem;
        }

        @media (max-width: 1200px) {
            .admin-grid {
                grid-template-columns: 1fr;
            }
        }

        /* Messages Table */
        .messages-table {
            width: 100%;
            border-collapse: collapse;
        }

        .messages-table th,
        .messages-table td {
            padding: 1rem 1.5rem;
            text-align: left;
            border-bottom: 1px solid var(--border);
        }

        .messages-table th {
            background: var(--bg);
            color: var(--text-muted);
            font-weight: 500;
            font-size: 0.85rem;
            text-transform: uppercase;
            letter-spacing: 0.05em;
        }

        .messages-table tr:hover td {
            background: var(--bg-card-hover);
        }

        .messages-table .unread {
            position: relative;
        }

        .messages-table .unread::before {
            content: '';
            position: absolute;
            left: 0;
            top: 0;
            bottom: 0;
            width: 4px;
            background: var(--accent);
        }

        .message-sender {
            font-weight: 600;
            margin-bottom: 0.25rem;
        }

        .message-email {
            color: var(--text-muted);
            font-size: 0.85rem;
        }

        .message-subject {
            display: inline-block;
            padding: 0.25rem 0.5rem;
            border-radius: 4px;
            font-size: 0.75rem;
            font-weight: 500;
        }

        .message-subject.projet { background: rgba(59, 130, 246, 0.15); color: var(--info); }
        .message-subject.devis { background: rgba(16, 185, 129, 0.15); color: var(--success); }
        .message-subject.collaboration { background: rgba(168, 85, 247, 0.15); color: #a855f7; }
        .message-subject.autre { background: rgba(107, 114, 128, 0.15); color: #6b7280; }

        .message-preview {
            color: var(--text-muted);
            font-size: 0.9rem;
            max-width: 400px;
            overflow: hidden;
            text-overflow: ellipsis;
            white-space: nowrap;
        }

        .message-date {
            color: var(--text-muted);
            font-size: 0.85rem;
            white-space: nowrap;
        }

        .message-actions {
            display: flex;
            gap: 0.5rem;
        }

        .message-actions form {
            display: inline;
        }

        .btn-action {
            background: none;
            border: 1px solid var(--border);
            color: var(--text-muted);
            padding: 0.5rem;
            border-radius: 6px;
            cursor: pointer;
            transition: all 0.3s ease;
        }

        .btn-action:hover {
            border-color: var(--accent);
            color: var(--accent);
        }

        .btn-action.danger:hover {
            border-color: var(--danger);
            color: var(--danger);
        }

        /* Country Stats */
        .country-list {
            padding: 1.5rem;
        }

        .country-item {
            display: flex;
            align-items: center;
            justify-content: space-between;
            padding: 0.75rem 0;
            border-bottom: 1px solid var(--border);
        }

        .country-item:last-child {
            border-bottom: none;
        }

        .country-info {
            display: flex;
            align-items: center;
            gap: 0.75rem;
        }

        .country-flag {
            width: 24px;
            height: 24px;
            border-radius: 4px;
            background: var(--bg);
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 0.8rem;
        }

        .country-name {
            font-weight: 500;
        }

        .country-stats {
            display: flex;
            align-items: center;
            gap: 1rem;
        }

        .country-count {
            color: var(--text-muted);
            font-size: 0.9rem;
        }

        .country-bar {
            width: 100px;
            height: 6px;
            background: var(--border);
            border-radius: 3px;
            overflow: hidden;
        }

        .country-bar-fill {
            height: 100%;
            background: var(--accent);
            border-radius: 3px;
        }

        .country-percentage {
            font-weight: 600;
            min-width: 50px;
            text-align: right;
        }

        /* Top Pages */
        .pages-list {
            padding: 1.5rem;
        }

        .page-item {
            display: flex;
            align-items: center;
            justify-content: space-between;
            padding: 0.75rem 0;
            border-bottom: 1px solid var(--border);
        }

        .page-item:last-child {
            border-bottom: none;
        }

        .page-url {
            font-family: 'JetBrains Mono', monospace;
            font-size: 0.85rem;
            color: var(--text);
            max-width: 250px;
            overflow: hidden;
            text-overflow: ellipsis;
            white-space: nowrap;
        }

        .page-visits {
            color: var(--accent);
            font-weight: 600;
        }

        /* Chart Container */
        .chart-container {
            padding: 1.5rem;
            height: 300px;
        }

        /* Recent Visitors */
        .visitors-list {
            max-height: 400px;
            overflow-y: auto;
        }

        .visitor-item {
            display: flex;
            align-items: center;
            gap: 1rem;
            padding: 1rem 1.5rem;
            border-bottom: 1px solid var(--border);
        }

        .visitor-item:last-child {
            border-bottom: none;
        }

        .visitor-avatar {
            width: 40px;
            height: 40px;
            border-radius: 10px;
            background: var(--bg);
            display: flex;
            align-items: center;
            justify-content: center;
            color: var(--text-muted);
        }

        .visitor-info {
            flex: 1;
        }

        .visitor-page {
            font-weight: 500;
            font-size: 0.9rem;
            max-width: 200px;
            overflow: hidden;
            text-overflow: ellipsis;
            white-space: nowrap;
        }

        .visitor-meta {
            color: var(--text-muted);
            font-size: 0.8rem;
        }

        .visitor-time {
            color: var(--text-muted);
            font-size: 0.8rem;
        }

        /* Message Modal */
        .modal-backdrop {
            display: none;
            position: fixed;
            top: 0;
            left: 0;
            right: 0;
            bottom: 0;
            background: rgba(0, 0, 0, 0.8);
            backdrop-filter: blur(4px);
            z-index: 1000;
            align-items: center;
            justify-content: center;
        }

        .modal-backdrop.active {
            display: flex;
        }

        .modal {
            background: var(--bg-card);
            border: 1px solid var(--border);
            border-radius: 16px;
            max-width: 600px;
            width: 90%;
            max-height: 80vh;
            overflow-y: auto;
        }

        .modal-header {
            padding: 1.5rem;
            border-bottom: 1px solid var(--border);
            display: flex;
            justify-content: space-between;
            align-items: center;
        }

        .modal-title {
            font-size: 1.25rem;
            font-weight: 600;
        }

        .modal-close {
            background: none;
            border: none;
            color: var(--text-muted);
            font-size: 1.5rem;
            cursor: pointer;
            padding: 0.5rem;
            line-height: 1;
        }

        .modal-close:hover {
            color: var(--text);
        }

        .modal-body {
            padding: 1.5rem;
        }

        .modal-field {
            margin-bottom: 1rem;
        }

        .modal-field-label {
            color: var(--text-muted);
            font-size: 0.85rem;
            margin-bottom: 0.25rem;
        }

        .modal-field-value {
            font-size: 1rem;
        }

        .modal-message {
            background: var(--bg);
            border-radius: 8px;
            padding: 1rem;
            white-space: pre-wrap;
            line-height: 1.8;
        }

        /* Alerts */
        .alert {
            padding: 1rem 1.5rem;
            border-radius: 8px;
            margin-bottom: 1rem;
            display: flex;
            align-items: center;
            gap: 0.75rem;
        }

        .alert-success {
            background: rgba(16, 185, 129, 0.15);
            border: 1px solid rgba(16, 185, 129, 0.3);
            color: var(--success);
        }

        /* Empty State */
        .empty-state {
            text-align: center;
            padding: 3rem;
            color: var(--text-muted);
        }

        .empty-state-icon {
            font-size: 3rem;
            margin-bottom: 1rem;
            opacity: 0.5;
        }

        /* Responsive */
        @media (max-width: 768px) {
            .admin-main {
                padding: 1rem;
            }

            .admin-header {
                padding: 0.75rem 1rem;
            }

            .admin-nav {
                display: none;
            }

            .stats-grid {
                grid-template-columns: 1fr 1fr;
                gap: 1rem;
            }

            .stat-card {
                padding: 1rem;
            }

            .stat-card-value {
                font-size: 1.75rem;
            }

            .admin-section-header {
                padding: 1rem;
            }

            .messages-table {
                display: block;
                overflow-x: auto;
            }

            .country-bar {
                display: none;
            }
        }

        @media (max-width: 480px) {
            .stats-grid {
                grid-template-columns: 1fr;
            }
        }

        /* Scrollbar */
        ::-webkit-scrollbar {
            width: 8px;
            height: 8px;
        }

        ::-webkit-scrollbar-track {
            background: var(--bg);
        }

        ::-webkit-scrollbar-thumb {
            background: var(--border);
            border-radius: 4px;
        }

        ::-webkit-scrollbar-thumb:hover {
            background: var(--text-muted);
        }
    </style>
</head>
<body>
    <!-- Header -->
    <header class="admin-header">
        <div class="admin-header-inner">
            <a href="{{ url('/') }}" class="admin-logo">
                <span class="admin-logo-icon">S</span>
                <span>Admin Dashboard</span>
            </a>
            <nav class="admin-nav">
                <a href="{{ route('admin.dashboard') }}" class="active">Dashboard</a>
                <a href="{{ route('admin.clients.index') }}">Clients</a>
                <a href="{{ url('/') }}" target="_blank">Voir le site</a>
                <a href="{{ route('admin.logout') }}">Déconnexion</a>
            </nav>
        </div>
    </header>

    <!-- Main Content -->
    <main class="admin-main">
        <h1 class="admin-title">Tableau de bord</h1>
        <p class="admin-subtitle">Bienvenue, voici un aperçu de votre activité.</p>

        @if(session('success'))
            <div class="alert alert-success">
                <svg width="20" height="20" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/>
                </svg>
                {{ session('success') }}
            </div>
        @endif

        <!-- Stats Cards -->
        <div class="stats-grid">
            <div class="stat-card">
                <div class="stat-card-header">
                    <div class="stat-card-icon orange">
                        <svg width="24" height="24" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/>
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"/>
                        </svg>
                    </div>
                </div>
                <div class="stat-card-value">{{ number_format($totalVisitors, 0, ',', ' ') }}</div>
                <div class="stat-card-label">Visiteurs totaux</div>
            </div>

            <div class="stat-card">
                <div class="stat-card-header">
                    <div class="stat-card-icon green">
                        <svg width="24" height="24" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 7h8m0 0v8m0-8l-8 8-4-4-6 6"/>
                        </svg>
                    </div>
                </div>
                <div class="stat-card-value">{{ $visitorsToday }}</div>
                <div class="stat-card-label">Visiteurs aujourd'hui</div>
            </div>

            <div class="stat-card">
                <div class="stat-card-header">
                    <div class="stat-card-icon blue">
                        <svg width="24" height="24" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"/>
                        </svg>
                    </div>
                </div>
                <div class="stat-card-value">{{ $visitorsThisMonth }}</div>
                <div class="stat-card-label">Visiteurs ce mois</div>
            </div>

            <div class="stat-card">
                <div class="stat-card-header">
                    <div class="stat-card-icon yellow">
                        <svg width="24" height="24" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"/>
                        </svg>
                    </div>
                </div>
                <div class="stat-card-value">{{ $messages->count() }}</div>
                <div class="stat-card-label">Messages reçus @if($unreadCount > 0)<span style="color: var(--accent);">({{ $unreadCount }} non lus)</span>@endif</div>
            </div>
        </div>

        <!-- Client Stats -->
        <div class="stats-grid" style="margin-bottom: 2rem;">
            <a href="{{ route('admin.clients.index') }}" class="stat-card" style="text-decoration: none; color: inherit;">
                <div class="stat-card-header">
                    <div class="stat-card-icon" style="background: rgba(168, 85, 247, 0.15); color: #a855f7;">
                        <svg width="24" height="24" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0zm6 3a2 2 0 11-4 0 2 2 0 014 0zM7 10a2 2 0 11-4 0 2 2 0 014 0z"/>
                        </svg>
                    </div>
                </div>
                <div class="stat-card-value">{{ $totalClients }}</div>
                <div class="stat-card-label">Clients</div>
            </a>

            <div class="stat-card">
                <div class="stat-card-header">
                    <div class="stat-card-icon blue">
                        <svg width="24" height="24" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 11H5m14 0a2 2 0 012 2v6a2 2 0 01-2 2H5a2 2 0 01-2-2v-6a2 2 0 012-2m14 0V9a2 2 0 00-2-2M5 11V9a2 2 0 012-2m0 0V5a2 2 0 012-2h6a2 2 0 012 2v2M7 7h10"/>
                        </svg>
                    </div>
                </div>
                <div class="stat-card-value">{{ $activeProjects }}</div>
                <div class="stat-card-label">Projets en cours</div>
            </div>

            <div class="stat-card">
                <div class="stat-card-header">
                    <div class="stat-card-icon" style="background: rgba(239, 68, 68, 0.15); color: #ef4444;">
                        <svg width="24" height="24" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V7m0 1v8m0 0v1m0-1c-1.11 0-2.08-.402-2.599-1M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/>
                        </svg>
                    </div>
                </div>
                <div class="stat-card-value">{{ $pendingPayments->count() }}</div>
                <div class="stat-card-label">Paiements en attente</div>
            </div>

            <div class="stat-card">
                <div class="stat-card-header">
                    <div class="stat-card-icon green">
                        <svg width="24" height="24" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 9V7a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2m2 4h10a2 2 0 002-2v-6a2 2 0 00-2-2H9a2 2 0 00-2 2v6a2 2 0 002 2zm7-5a2 2 0 11-4 0 2 2 0 014 0z"/>
                        </svg>
                    </div>
                </div>
                <div class="stat-card-value" style="color: var(--accent);">{{ number_format($totalPendingAmount, 0, ',', ' ') }}€</div>
                <div class="stat-card-label">Montant en attente</div>
            </div>
        </div>

        @if($pendingPayments->count() > 0)
        <!-- Pending Payments Quick View -->
        <div class="admin-section" style="margin-bottom: 2rem;">
            <div class="admin-section-header">
                <h2 class="admin-section-title">Paiements en attente</h2>
                <span class="admin-section-badge">{{ number_format($totalPendingAmount, 0, ',', ' ') }}€</span>
            </div>
            <table class="messages-table">
                <thead>
                    <tr>
                        <th>Client</th>
                        <th>Description</th>
                        <th>Montant</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($pendingPayments->take(5) as $payment)
                        <tr>
                            <td>
                                <div class="message-sender">{{ $payment->client->name }}</div>
                                <div class="message-email">{{ $payment->client->email }}</div>
                            </td>
                            <td>
                                <div style="font-weight: 500;">{{ $payment->title }}</div>
                                @if($payment->project)
                                    <div class="message-email">{{ $payment->project->name }}</div>
                                @endif
                            </td>
                            <td style="font-weight: 700; color: var(--accent);">{{ number_format($payment->amount, 0, ',', ' ') }}€</td>
                            <td>
                                <a href="{{ route('admin.clients.show', $payment->client) }}" class="btn-action" title="Voir client">
                                    <svg width="16" height="16" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/>
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"/>
                                    </svg>
                                </a>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
        @endif

        <!-- Main Grid -->
        <div class="admin-grid">
            <!-- Messages -->
            <div class="admin-section">
                <div class="admin-section-header">
                    <h2 class="admin-section-title">Messages de contact</h2>
                    @if($unreadCount > 0)
                        <span class="admin-section-badge">{{ $unreadCount }} nouveau{{ $unreadCount > 1 ? 'x' : '' }}</span>
                    @endif
                </div>
                @if($messages->count() > 0)
                    <table class="messages-table">
                        <thead>
                            <tr>
                                <th>Expéditeur</th>
                                <th>Sujet</th>
                                <th>Message</th>
                                <th>Date</th>
                                <th>Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($messages as $message)
                                <tr class="{{ !$message->is_read ? 'unread' : '' }}">
                                    <td>
                                        <div class="message-sender">{{ $message->name }}</div>
                                        <div class="message-email">{{ $message->email }}</div>
                                        @if($message->phone)
                                            <div class="message-email">{{ $message->phone }}</div>
                                        @endif
                                    </td>
                                    <td>
                                        <span class="message-subject {{ $message->subject }}">
                                            {{ \App\Models\ContactMessage::getSubjectLabel($message->subject) }}
                                        </span>
                                    </td>
                                    <td>
                                        <div class="message-preview" title="{{ $message->message }}">{{ Str::limit($message->message, 50) }}</div>
                                    </td>
                                    <td>
                                        <div class="message-date">{{ $message->created_at->format('d/m/Y') }}</div>
                                        <div class="message-date">{{ $message->created_at->format('H:i') }}</div>
                                    </td>
                                    <td>
                                        <div class="message-actions">
                                            <button type="button" class="btn-action" onclick="showMessage({{ json_encode($message) }})" title="Voir">
                                                <svg width="16" height="16" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/>
                                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"/>
                                                </svg>
                                            </button>
                                            @if(!$message->is_read)
                                                <form action="{{ url('/admin/messages/' . $message->id . '/read') }}" method="POST">
                                                    @csrf
                                                    @method('PATCH')
                                                    <button type="submit" class="btn-action" title="Marquer comme lu">
                                                        <svg width="16" height="16" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/>
                                                        </svg>
                                                    </button>
                                                </form>
                                            @endif
                                            <form action="{{ url('/admin/messages/' . $message->id) }}" method="POST" onsubmit="return confirm('Supprimer ce message ?')">
                                                @csrf
                                                @method('DELETE')
                                                <button type="submit" class="btn-action danger" title="Supprimer">
                                                    <svg width="16" height="16" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"/>
                                                    </svg>
                                                </button>
                                            </form>
                                        </div>
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                @else
                    <div class="empty-state">
                        <div class="empty-state-icon">📭</div>
                        <p>Aucun message pour le moment</p>
                    </div>
                @endif
            </div>

            <!-- Sidebar -->
            <div>
                <!-- Countries -->
                <div class="admin-section">
                    <div class="admin-section-header">
                        <h2 class="admin-section-title">Visiteurs par pays</h2>
                    </div>
                    <div class="country-list">
                        @forelse($visitorsByCountry as $country)
                            <div class="country-item">
                                <div class="country-info">
                                    <div class="country-flag">🌍</div>
                                    <span class="country-name">{{ $country['country'] }}</span>
                                </div>
                                <div class="country-stats">
                                    <span class="country-count">{{ $country['count'] }}</span>
                                    <div class="country-bar">
                                        <div class="country-bar-fill" style="width: {{ min($country['percentage'], 100) }}%"></div>
                                    </div>
                                    <span class="country-percentage">{{ $country['percentage'] }}%</span>
                                </div>
                            </div>
                        @empty
                            <div class="empty-state">
                                <p>Pas de données géographiques</p>
                            </div>
                        @endforelse
                    </div>
                </div>

                <!-- Top Pages -->
                <div class="admin-section">
                    <div class="admin-section-header">
                        <h2 class="admin-section-title">Pages populaires</h2>
                    </div>
                    <div class="pages-list">
                        @forelse($topPages as $page)
                            <div class="page-item">
                                <span class="page-url">{{ $page->page ?: '/' }}</span>
                                <span class="page-visits">{{ $page->visits }} visites</span>
                            </div>
                        @empty
                            <div class="empty-state">
                                <p>Pas de données de pages</p>
                            </div>
                        @endforelse
                    </div>
                </div>
            </div>
        </div>

        <!-- Recent Visitors -->
        <div class="admin-section">
            <div class="admin-section-header">
                <h2 class="admin-section-title">Visiteurs récents</h2>
            </div>
            <div class="visitors-list">
                @forelse($recentVisitors as $visitor)
                    <div class="visitor-item">
                        <div class="visitor-avatar">
                            <svg width="20" height="20" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"/>
                            </svg>
                        </div>
                        <div class="visitor-info">
                            <div class="visitor-page">{{ $visitor->page ?: 'Page d\'accueil' }}</div>
                            <div class="visitor-meta">{{ $visitor->language }} • {{ $visitor->screen_size }}</div>
                        </div>
                        <div class="visitor-time">{{ $visitor->last_visit_at->diffForHumans() }}</div>
                    </div>
                @empty
                    <div class="empty-state">
                        <p>Aucun visiteur récent</p>
                    </div>
                @endforelse
            </div>
        </div>
    </main>

    <!-- Message Modal -->
    <div class="modal-backdrop" id="messageModal">
        <div class="modal">
            <div class="modal-header">
                <h3 class="modal-title">Détails du message</h3>
                <button class="modal-close" onclick="closeModal()">&times;</button>
            </div>
            <div class="modal-body">
                <div class="modal-field">
                    <div class="modal-field-label">Nom</div>
                    <div class="modal-field-value" id="modalName"></div>
                </div>
                <div class="modal-field">
                    <div class="modal-field-label">Email</div>
                    <div class="modal-field-value" id="modalEmail"></div>
                </div>
                <div class="modal-field" id="modalPhoneField" style="display: none;">
                    <div class="modal-field-label">Téléphone</div>
                    <div class="modal-field-value" id="modalPhone"></div>
                </div>
                <div class="modal-field">
                    <div class="modal-field-label">Sujet</div>
                    <div class="modal-field-value" id="modalSubject"></div>
                </div>
                <div class="modal-field">
                    <div class="modal-field-label">Date</div>
                    <div class="modal-field-value" id="modalDate"></div>
                </div>
                <div class="modal-field">
                    <div class="modal-field-label">Message</div>
                    <div class="modal-message" id="modalMessage"></div>
                </div>
            </div>
        </div>
    </div>

    <script>
        const subjectLabels = {
            'projet': 'Nouveau projet',
            'devis': 'Demande de devis',
            'collaboration': 'Collaboration',
            'autre': 'Autre'
        };

        function showMessage(message) {
            document.getElementById('modalName').textContent = message.name;
            document.getElementById('modalEmail').textContent = message.email;

            if (message.phone) {
                document.getElementById('modalPhoneField').style.display = 'block';
                document.getElementById('modalPhone').textContent = message.phone;
            } else {
                document.getElementById('modalPhoneField').style.display = 'none';
            }

            document.getElementById('modalSubject').textContent = subjectLabels[message.subject] || message.subject;
            document.getElementById('modalDate').textContent = new Date(message.created_at).toLocaleString('fr-FR');
            document.getElementById('modalMessage').textContent = message.message;

            document.getElementById('messageModal').classList.add('active');
        }

        function closeModal() {
            document.getElementById('messageModal').classList.remove('active');
        }

        document.getElementById('messageModal').addEventListener('click', function(e) {
            if (e.target === this) {
                closeModal();
            }
        });

        document.addEventListener('keydown', function(e) {
            if (e.key === 'Escape') {
                closeModal();
            }
        });
    </script>
</body>
</html>
