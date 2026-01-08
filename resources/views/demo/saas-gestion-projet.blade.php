<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>FlowBoard | Gestion de Projet Intelligente</title>
    <meta name="description" content="Plateforme SaaS de gestion de projet avec tableaux Kanban, analytics et automatisation.">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800&family=JetBrains+Mono:wght@400;500&display=swap" rel="stylesheet">
    <script src="https://cdnjs.cloudflare.com/ajax/libs/gsap/3.12.2/gsap.min.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/gsap/3.12.2/ScrollTrigger.min.js"></script>
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        :root {
            --primary: #6366f1;
            --primary-light: #818cf8;
            --primary-dark: #4f46e5;
            --accent: #22d3ee;
            --accent-2: #a855f7;
            --success: #10b981;
            --warning: #f59e0b;
            --danger: #ef4444;
            --dark: #0f0f1a;
            --darker: #08080f;
            --card: rgba(255,255,255,0.03);
            --card-border: rgba(255,255,255,0.08);
            --white: #ffffff;
            --gray: #94a3b8;
            --gray-dark: #64748b;
        }

        html {
            scroll-behavior: smooth;
        }

        body {
            font-family: 'Inter', sans-serif;
            background: var(--darker);
            color: var(--white);
            overflow-x: hidden;
        }

        /* Animated Background */
        .bg-grid {
            position: fixed;
            inset: 0;
            background-image:
                linear-gradient(rgba(99, 102, 241, 0.03) 1px, transparent 1px),
                linear-gradient(90deg, rgba(99, 102, 241, 0.03) 1px, transparent 1px);
            background-size: 60px 60px;
            pointer-events: none;
            z-index: 0;
        }

        .bg-gradient-orb {
            position: fixed;
            width: 800px;
            height: 800px;
            border-radius: 50%;
            filter: blur(120px);
            opacity: 0.4;
            pointer-events: none;
            z-index: 0;
        }

        .orb-1 {
            top: -400px;
            left: -200px;
            background: radial-gradient(circle, var(--primary) 0%, transparent 70%);
        }

        .orb-2 {
            bottom: -400px;
            right: -200px;
            background: radial-gradient(circle, var(--accent-2) 0%, transparent 70%);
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
            background: rgba(8, 8, 15, 0.9);
            backdrop-filter: blur(20px);
            border-bottom: 1px solid var(--card-border);
            padding: 15px 60px;
        }

        .logo {
            display: flex;
            align-items: center;
            gap: 12px;
            text-decoration: none;
        }

        .logo-icon {
            width: 42px;
            height: 42px;
            background: linear-gradient(135deg, var(--primary) 0%, var(--accent-2) 100%);
            border-radius: 12px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-weight: 800;
            font-size: 1.1rem;
            color: var(--white);
        }

        .logo-text {
            font-size: 1.4rem;
            font-weight: 700;
            color: var(--white);
        }

        .logo-text span {
            background: linear-gradient(135deg, var(--primary) 0%, var(--accent) 100%);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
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
            transition: all 0.3s ease;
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
            transition: all 0.3s ease;
        }

        .btn-ghost:hover {
            color: var(--white);
        }

        .btn-primary {
            background: linear-gradient(135deg, var(--primary) 0%, var(--primary-dark) 100%);
            color: var(--white);
            padding: 12px 24px;
            border: none;
            border-radius: 10px;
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
            box-shadow: 0 20px 40px rgba(99, 102, 241, 0.3);
        }

        /* Hero Section */
        .hero {
            min-height: 100vh;
            display: flex;
            align-items: center;
            position: relative;
            padding: 120px 60px 80px;
            overflow: hidden;
        }

        .hero-content {
            position: relative;
            z-index: 10;
            max-width: 650px;
        }

        .hero-badge {
            display: inline-flex;
            align-items: center;
            gap: 10px;
            background: rgba(99, 102, 241, 0.1);
            border: 1px solid rgba(99, 102, 241, 0.3);
            padding: 8px 16px;
            border-radius: 100px;
            font-size: 0.8rem;
            color: var(--primary-light);
            margin-bottom: 30px;
        }

        .hero-badge .dot {
            width: 8px;
            height: 8px;
            background: var(--success);
            border-radius: 50%;
            animation: pulse 2s infinite;
        }

        @keyframes pulse {
            0%, 100% { opacity: 1; }
            50% { opacity: 0.5; }
        }

        .hero h1 {
            font-size: clamp(2.8rem, 5vw, 4.5rem);
            line-height: 1.1;
            font-weight: 800;
            margin-bottom: 25px;
            letter-spacing: -0.02em;
        }

        .hero h1 .gradient {
            background: linear-gradient(135deg, var(--primary-light) 0%, var(--accent) 50%, var(--accent-2) 100%);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
        }

        .hero-text {
            font-size: 1.15rem;
            color: var(--gray);
            line-height: 1.8;
            margin-bottom: 40px;
        }

        .hero-buttons {
            display: flex;
            gap: 15px;
            margin-bottom: 50px;
        }

        .btn-secondary {
            background: var(--card);
            border: 1px solid var(--card-border);
            color: var(--white);
            padding: 12px 24px;
            border-radius: 10px;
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
            background: rgba(255,255,255,0.08);
            border-color: rgba(255,255,255,0.2);
        }

        .hero-stats {
            display: flex;
            gap: 50px;
        }

        .hero-stat {
            display: flex;
            flex-direction: column;
        }

        .hero-stat-value {
            font-size: 2rem;
            font-weight: 700;
            color: var(--white);
        }

        .hero-stat-value span {
            color: var(--primary-light);
        }

        .hero-stat-label {
            font-size: 0.85rem;
            color: var(--gray-dark);
        }

        /* Hero Dashboard Preview */
        .hero-preview {
            position: absolute;
            right: -100px;
            top: 50%;
            transform: translateY(-50%);
            width: 900px;
            z-index: 5;
        }

        .dashboard-preview {
            background: var(--card);
            border: 1px solid var(--card-border);
            border-radius: 20px;
            overflow: hidden;
            box-shadow: 0 50px 100px rgba(0,0,0,0.5);
        }

        .preview-header {
            display: flex;
            align-items: center;
            gap: 8px;
            padding: 15px 20px;
            border-bottom: 1px solid var(--card-border);
        }

        .preview-dot {
            width: 12px;
            height: 12px;
            border-radius: 50%;
        }

        .preview-dot.red { background: #ef4444; }
        .preview-dot.yellow { background: #f59e0b; }
        .preview-dot.green { background: #10b981; }

        .preview-content {
            padding: 25px;
            display: grid;
            grid-template-columns: 250px 1fr;
            gap: 20px;
            min-height: 450px;
        }

        .preview-sidebar {
            background: rgba(0,0,0,0.3);
            border-radius: 12px;
            padding: 20px;
        }

        .sidebar-item {
            display: flex;
            align-items: center;
            gap: 12px;
            padding: 12px 15px;
            border-radius: 8px;
            color: var(--gray);
            font-size: 0.9rem;
            margin-bottom: 5px;
            cursor: pointer;
            transition: all 0.2s;
        }

        .sidebar-item.active {
            background: rgba(99, 102, 241, 0.2);
            color: var(--primary-light);
        }

        .sidebar-item:hover {
            background: rgba(255,255,255,0.05);
        }

        .preview-main {
            display: flex;
            flex-direction: column;
            gap: 20px;
        }

        .preview-top-bar {
            display: flex;
            justify-content: space-between;
            align-items: center;
        }

        .preview-search {
            background: rgba(0,0,0,0.3);
            border: 1px solid var(--card-border);
            border-radius: 8px;
            padding: 10px 15px;
            width: 300px;
            color: var(--gray);
            font-size: 0.85rem;
        }

        .preview-kanban {
            display: grid;
            grid-template-columns: repeat(4, 1fr);
            gap: 15px;
            flex: 1;
        }

        .kanban-column {
            background: rgba(0,0,0,0.2);
            border-radius: 12px;
            padding: 15px;
        }

        .kanban-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 15px;
        }

        .kanban-title {
            font-size: 0.85rem;
            font-weight: 600;
            color: var(--white);
        }

        .kanban-count {
            font-size: 0.75rem;
            color: var(--gray);
            background: rgba(255,255,255,0.1);
            padding: 3px 8px;
            border-radius: 10px;
        }

        .kanban-card {
            background: var(--card);
            border: 1px solid var(--card-border);
            border-radius: 8px;
            padding: 12px;
            margin-bottom: 10px;
            cursor: grab;
            transition: all 0.2s;
        }

        .kanban-card:hover {
            border-color: var(--primary);
            transform: translateY(-2px);
        }

        .kanban-card-title {
            font-size: 0.8rem;
            font-weight: 500;
            color: var(--white);
            margin-bottom: 8px;
        }

        .kanban-card-meta {
            display: flex;
            justify-content: space-between;
            align-items: center;
        }

        .kanban-tag {
            font-size: 0.65rem;
            padding: 3px 8px;
            border-radius: 4px;
            font-weight: 500;
        }

        .tag-design { background: rgba(168, 85, 247, 0.2); color: #a855f7; }
        .tag-dev { background: rgba(34, 211, 238, 0.2); color: #22d3ee; }
        .tag-urgent { background: rgba(239, 68, 68, 0.2); color: #ef4444; }
        .tag-marketing { background: rgba(245, 158, 11, 0.2); color: #f59e0b; }

        .kanban-avatar {
            width: 24px;
            height: 24px;
            border-radius: 50%;
            background: linear-gradient(135deg, var(--primary), var(--accent-2));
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
            background: rgba(99, 102, 241, 0.1);
            border: 1px solid rgba(99, 102, 241, 0.2);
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
            font-size: clamp(2.2rem, 4vw, 3.5rem);
            font-weight: 800;
            margin-bottom: 20px;
            letter-spacing: -0.02em;
        }

        .section-title .gradient {
            background: linear-gradient(135deg, var(--white) 0%, var(--gray) 100%);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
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
            border: 1px solid var(--card-border);
            border-radius: 20px;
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
            right: 0;
            height: 2px;
            background: linear-gradient(90deg, var(--primary), var(--accent-2));
            transform: scaleX(0);
            transition: transform 0.4s ease;
        }

        .feature-card:hover::before {
            transform: scaleX(1);
        }

        .feature-card:hover {
            border-color: rgba(99, 102, 241, 0.3);
            transform: translateY(-5px);
        }

        .feature-icon {
            width: 60px;
            height: 60px;
            background: linear-gradient(135deg, rgba(99, 102, 241, 0.2), rgba(168, 85, 247, 0.2));
            border-radius: 16px;
            display: flex;
            align-items: center;
            justify-content: center;
            margin-bottom: 25px;
        }

        .feature-icon svg {
            width: 28px;
            height: 28px;
            stroke: var(--primary-light);
        }

        .feature-title {
            font-size: 1.3rem;
            font-weight: 700;
            margin-bottom: 15px;
        }

        .feature-desc {
            color: var(--gray);
            font-size: 0.95rem;
            line-height: 1.7;
        }

        /* Live Demo Section - Kanban Interactive */
        .demo-section {
            padding: 150px 60px;
            background: linear-gradient(180deg, var(--darker) 0%, var(--dark) 50%, var(--darker) 100%);
            position: relative;
            z-index: 10;
        }

        .demo-container {
            max-width: 1400px;
            margin: 0 auto;
        }

        .demo-tabs {
            display: flex;
            gap: 10px;
            margin-bottom: 30px;
            justify-content: center;
        }

        .demo-tab {
            background: var(--card);
            border: 1px solid var(--card-border);
            padding: 12px 25px;
            border-radius: 10px;
            font-size: 0.9rem;
            font-weight: 500;
            color: var(--gray);
            cursor: pointer;
            transition: all 0.3s;
        }

        .demo-tab.active {
            background: linear-gradient(135deg, var(--primary), var(--primary-dark));
            border-color: var(--primary);
            color: var(--white);
        }

        .demo-tab:hover:not(.active) {
            border-color: var(--primary);
            color: var(--white);
        }

        .demo-board {
            background: var(--card);
            border: 1px solid var(--card-border);
            border-radius: 20px;
            padding: 30px;
            min-height: 500px;
        }

        .demo-board-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 30px;
        }

        .board-title {
            font-size: 1.3rem;
            font-weight: 700;
        }

        .board-actions {
            display: flex;
            gap: 10px;
        }

        .board-btn {
            background: rgba(255,255,255,0.05);
            border: 1px solid var(--card-border);
            padding: 10px 18px;
            border-radius: 8px;
            font-size: 0.85rem;
            color: var(--gray);
            cursor: pointer;
            display: flex;
            align-items: center;
            gap: 8px;
            transition: all 0.2s;
        }

        .board-btn:hover {
            background: rgba(255,255,255,0.1);
            color: var(--white);
        }

        .board-btn svg {
            width: 16px;
            height: 16px;
        }

        .kanban-full {
            display: grid;
            grid-template-columns: repeat(4, 1fr);
            gap: 20px;
        }

        .kanban-col {
            background: rgba(0,0,0,0.2);
            border-radius: 16px;
            padding: 20px;
            min-height: 400px;
        }

        .col-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 20px;
        }

        .col-title {
            display: flex;
            align-items: center;
            gap: 10px;
        }

        .col-dot {
            width: 10px;
            height: 10px;
            border-radius: 50%;
        }

        .col-dot.todo { background: var(--gray); }
        .col-dot.progress { background: var(--primary); }
        .col-dot.review { background: var(--warning); }
        .col-dot.done { background: var(--success); }

        .col-name {
            font-weight: 600;
            font-size: 0.95rem;
        }

        .col-count {
            background: rgba(255,255,255,0.1);
            padding: 4px 10px;
            border-radius: 20px;
            font-size: 0.75rem;
            color: var(--gray);
        }

        .col-add {
            background: none;
            border: none;
            color: var(--gray);
            cursor: pointer;
            font-size: 1.2rem;
            transition: color 0.2s;
        }

        .col-add:hover {
            color: var(--white);
        }

        .task-card {
            background: var(--card);
            border: 1px solid var(--card-border);
            border-radius: 12px;
            padding: 18px;
            margin-bottom: 12px;
            cursor: grab;
            transition: all 0.3s;
        }

        .task-card:hover {
            border-color: var(--primary);
            box-shadow: 0 10px 30px rgba(0,0,0,0.3);
        }

        .task-card.dragging {
            opacity: 0.5;
            transform: rotate(3deg);
        }

        .task-priority {
            width: 100%;
            height: 3px;
            border-radius: 3px;
            margin-bottom: 12px;
        }

        .priority-high { background: var(--danger); }
        .priority-medium { background: var(--warning); }
        .priority-low { background: var(--success); }

        .task-title {
            font-weight: 600;
            font-size: 0.95rem;
            margin-bottom: 10px;
            color: var(--white);
        }

        .task-desc {
            font-size: 0.8rem;
            color: var(--gray);
            line-height: 1.5;
            margin-bottom: 15px;
        }

        .task-tags {
            display: flex;
            gap: 8px;
            flex-wrap: wrap;
            margin-bottom: 15px;
        }

        .task-tag {
            font-size: 0.7rem;
            padding: 4px 10px;
            border-radius: 6px;
            font-weight: 500;
        }

        .task-footer {
            display: flex;
            justify-content: space-between;
            align-items: center;
        }

        .task-meta {
            display: flex;
            align-items: center;
            gap: 15px;
        }

        .task-meta-item {
            display: flex;
            align-items: center;
            gap: 5px;
            font-size: 0.75rem;
            color: var(--gray);
        }

        .task-meta-item svg {
            width: 14px;
            height: 14px;
        }

        .task-assignees {
            display: flex;
        }

        .task-assignee {
            width: 28px;
            height: 28px;
            border-radius: 50%;
            border: 2px solid var(--darker);
            margin-left: -8px;
            background: linear-gradient(135deg, var(--primary), var(--accent-2));
        }

        .task-assignee:first-child {
            margin-left: 0;
        }

        /* Analytics Preview */
        .analytics-panel {
            display: none;
        }

        .analytics-panel.active {
            display: block;
        }

        .analytics-grid {
            display: grid;
            grid-template-columns: repeat(4, 1fr);
            gap: 20px;
            margin-bottom: 30px;
        }

        .analytics-card {
            background: rgba(0,0,0,0.2);
            border-radius: 16px;
            padding: 25px;
        }

        .analytics-card-header {
            display: flex;
            justify-content: space-between;
            align-items: flex-start;
            margin-bottom: 15px;
        }

        .analytics-label {
            font-size: 0.85rem;
            color: var(--gray);
        }

        .analytics-change {
            font-size: 0.75rem;
            padding: 4px 8px;
            border-radius: 6px;
        }

        .change-positive {
            background: rgba(16, 185, 129, 0.2);
            color: var(--success);
        }

        .change-negative {
            background: rgba(239, 68, 68, 0.2);
            color: var(--danger);
        }

        .analytics-value {
            font-size: 2.5rem;
            font-weight: 700;
            margin-bottom: 5px;
        }

        .analytics-sub {
            font-size: 0.8rem;
            color: var(--gray-dark);
        }

        .chart-container {
            display: grid;
            grid-template-columns: 2fr 1fr;
            gap: 20px;
        }

        .chart-card {
            background: rgba(0,0,0,0.2);
            border-radius: 16px;
            padding: 25px;
        }

        .chart-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 25px;
        }

        .chart-title {
            font-weight: 600;
            font-size: 1.1rem;
        }

        .chart-legend {
            display: flex;
            gap: 15px;
        }

        .legend-item {
            display: flex;
            align-items: center;
            gap: 8px;
            font-size: 0.8rem;
            color: var(--gray);
        }

        .legend-dot {
            width: 8px;
            height: 8px;
            border-radius: 50%;
        }

        .chart-bars {
            display: flex;
            align-items: flex-end;
            justify-content: space-between;
            height: 200px;
            padding-top: 20px;
            border-bottom: 1px solid var(--card-border);
        }

        .chart-bar-group {
            display: flex;
            flex-direction: column;
            align-items: center;
            gap: 10px;
            flex: 1;
        }

        .chart-bar {
            width: 30px;
            border-radius: 6px 6px 0 0;
            transition: all 0.3s;
        }

        .chart-bar:hover {
            opacity: 0.8;
        }

        .chart-bar.primary {
            background: linear-gradient(180deg, var(--primary) 0%, var(--primary-dark) 100%);
        }

        .chart-bar.accent {
            background: linear-gradient(180deg, var(--accent-2) 0%, #7c3aed 100%);
        }

        .chart-label {
            font-size: 0.75rem;
            color: var(--gray);
        }

        .donut-chart {
            position: relative;
            width: 180px;
            height: 180px;
            margin: 0 auto 20px;
        }

        .donut-ring {
            width: 100%;
            height: 100%;
            border-radius: 50%;
            background: conic-gradient(
                var(--success) 0deg 126deg,
                var(--warning) 126deg 216deg,
                var(--primary) 216deg 288deg,
                var(--gray-dark) 288deg 360deg
            );
            position: relative;
        }

        .donut-ring::before {
            content: '';
            position: absolute;
            inset: 30px;
            background: rgba(0,0,0,0.2);
            border-radius: 50%;
        }

        .donut-center {
            position: absolute;
            inset: 0;
            display: flex;
            flex-direction: column;
            align-items: center;
            justify-content: center;
        }

        .donut-value {
            font-size: 2rem;
            font-weight: 700;
        }

        .donut-label {
            font-size: 0.8rem;
            color: var(--gray);
        }

        .donut-legend {
            display: flex;
            flex-direction: column;
            gap: 10px;
        }

        .donut-legend-item {
            display: flex;
            justify-content: space-between;
            align-items: center;
        }

        .donut-legend-label {
            display: flex;
            align-items: center;
            gap: 10px;
            font-size: 0.85rem;
            color: var(--gray);
        }

        .donut-legend-value {
            font-weight: 600;
            font-size: 0.9rem;
        }

        /* Pricing Section */
        .pricing-section {
            padding: 150px 60px;
            position: relative;
            z-index: 10;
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
            border: 1px solid var(--card-border);
            border-radius: 24px;
            padding: 45px;
            position: relative;
            transition: all 0.4s ease;
        }

        .pricing-card.featured {
            background: linear-gradient(180deg, rgba(99, 102, 241, 0.1) 0%, var(--card) 100%);
            border-color: var(--primary);
            transform: scale(1.05);
        }

        .pricing-card:hover {
            border-color: var(--primary);
        }

        .pricing-badge {
            position: absolute;
            top: -12px;
            left: 50%;
            transform: translateX(-50%);
            background: linear-gradient(135deg, var(--primary), var(--accent-2));
            padding: 6px 20px;
            border-radius: 20px;
            font-size: 0.75rem;
            font-weight: 600;
            text-transform: uppercase;
            letter-spacing: 1px;
        }

        .pricing-name {
            font-size: 1.2rem;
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
            font-size: 4rem;
            font-weight: 800;
            line-height: 1;
        }

        .price-period {
            font-size: 1rem;
            color: var(--gray);
        }

        .pricing-desc {
            color: var(--gray);
            font-size: 0.95rem;
            margin-bottom: 30px;
            line-height: 1.6;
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
            border-bottom: 1px solid var(--card-border);
            font-size: 0.95rem;
            color: var(--gray);
        }

        .pricing-features li:last-child {
            border-bottom: none;
        }

        .pricing-features svg {
            width: 20px;
            height: 20px;
            stroke: var(--success);
            flex-shrink: 0;
        }

        .pricing-features li.disabled {
            color: var(--gray-dark);
        }

        .pricing-features li.disabled svg {
            stroke: var(--gray-dark);
        }

        .pricing-btn {
            width: 100%;
            padding: 16px;
            border-radius: 12px;
            font-weight: 600;
            font-size: 1rem;
            cursor: pointer;
            transition: all 0.3s;
        }

        .pricing-card:not(.featured) .pricing-btn {
            background: transparent;
            border: 2px solid var(--card-border);
            color: var(--white);
        }

        .pricing-card:not(.featured) .pricing-btn:hover {
            border-color: var(--primary);
            color: var(--primary-light);
        }

        .pricing-card.featured .pricing-btn {
            background: linear-gradient(135deg, var(--primary), var(--primary-dark));
            border: none;
            color: var(--white);
        }

        .pricing-card.featured .pricing-btn:hover {
            box-shadow: 0 20px 40px rgba(99, 102, 241, 0.3);
            transform: translateY(-2px);
        }

        /* Integrations Section */
        .integrations-section {
            padding: 150px 60px;
            background: linear-gradient(180deg, var(--darker) 0%, var(--dark) 100%);
            position: relative;
            z-index: 10;
        }

        .integrations-marquee {
            overflow: hidden;
            margin-top: 60px;
        }

        .marquee-track {
            display: flex;
            gap: 40px;
            animation: marquee 30s linear infinite;
        }

        @keyframes marquee {
            0% { transform: translateX(0); }
            100% { transform: translateX(-50%); }
        }

        .integration-item {
            display: flex;
            align-items: center;
            gap: 15px;
            background: var(--card);
            border: 1px solid var(--card-border);
            padding: 20px 30px;
            border-radius: 16px;
            white-space: nowrap;
            transition: all 0.3s;
        }

        .integration-item:hover {
            border-color: var(--primary);
        }

        .integration-icon {
            width: 40px;
            height: 40px;
            border-radius: 10px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 1.5rem;
        }

        .integration-name {
            font-weight: 600;
            font-size: 1rem;
        }

        /* CTA Section */
        .cta-section {
            padding: 150px 60px;
            position: relative;
            z-index: 10;
        }

        .cta-container {
            max-width: 900px;
            margin: 0 auto;
            background: linear-gradient(135deg, rgba(99, 102, 241, 0.2) 0%, rgba(168, 85, 247, 0.2) 100%);
            border: 1px solid rgba(99, 102, 241, 0.3);
            border-radius: 30px;
            padding: 80px;
            text-align: center;
            position: relative;
            overflow: hidden;
        }

        .cta-container::before {
            content: '';
            position: absolute;
            inset: 0;
            background: radial-gradient(circle at 50% 0%, rgba(99, 102, 241, 0.3) 0%, transparent 50%);
            pointer-events: none;
        }

        .cta-title {
            font-size: clamp(2rem, 4vw, 3rem);
            font-weight: 800;
            margin-bottom: 20px;
            position: relative;
        }

        .cta-desc {
            color: var(--gray);
            font-size: 1.15rem;
            margin-bottom: 40px;
            max-width: 600px;
            margin-left: auto;
            margin-right: auto;
            position: relative;
        }

        .cta-form {
            display: flex;
            gap: 15px;
            justify-content: center;
            position: relative;
        }

        .cta-input {
            background: var(--card);
            border: 1px solid var(--card-border);
            padding: 18px 25px;
            border-radius: 12px;
            width: 350px;
            color: var(--white);
            font-size: 1rem;
            transition: all 0.3s;
        }

        .cta-input:focus {
            outline: none;
            border-color: var(--primary);
        }

        .cta-input::placeholder {
            color: var(--gray-dark);
        }

        .cta-btn {
            background: linear-gradient(135deg, var(--primary), var(--primary-dark));
            color: var(--white);
            padding: 18px 35px;
            border: none;
            border-radius: 12px;
            font-weight: 600;
            font-size: 1rem;
            cursor: pointer;
            transition: all 0.3s;
        }

        .cta-btn:hover {
            transform: translateY(-3px);
            box-shadow: 0 20px 40px rgba(99, 102, 241, 0.4);
        }

        /* Footer */
        footer {
            background: var(--dark);
            border-top: 1px solid var(--card-border);
            padding: 80px 60px 40px;
            position: relative;
            z-index: 10;
        }

        .footer-content {
            max-width: 1400px;
            margin: 0 auto;
            display: grid;
            grid-template-columns: 2fr repeat(4, 1fr);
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
            width: 40px;
            height: 40px;
            background: var(--card);
            border: 1px solid var(--card-border);
            border-radius: 10px;
            display: flex;
            align-items: center;
            justify-content: center;
            transition: all 0.3s ease;
        }

        .footer-social a:hover {
            background: var(--primary);
            border-color: var(--primary);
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
            font-weight: 600;
            margin-bottom: 25px;
            color: var(--white);
            text-transform: uppercase;
            letter-spacing: 1px;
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
            transition: color 0.3s ease;
        }

        .footer-column ul a:hover {
            color: var(--primary-light);
        }

        .footer-bottom {
            display: flex;
            justify-content: space-between;
            align-items: center;
            padding-top: 40px;
            border-top: 1px solid var(--card-border);
        }

        .footer-bottom p {
            color: var(--gray-dark);
            font-size: 0.85rem;
        }

        .footer-bottom a {
            color: var(--primary-light);
            text-decoration: none;
        }

        /* Portfolio Badge */
        .portfolio-badge {
            position: fixed;
            bottom: 30px;
            right: 30px;
            background: linear-gradient(135deg, var(--primary), var(--primary-dark));
            color: var(--white);
            padding: 15px 25px;
            border-radius: 12px;
            font-size: 0.85rem;
            font-weight: 600;
            text-decoration: none;
            z-index: 1000;
            display: flex;
            align-items: center;
            gap: 10px;
            transition: all 0.3s ease;
        }

        .portfolio-badge:hover {
            transform: translateY(-5px);
            box-shadow: 0 20px 40px rgba(99, 102, 241, 0.4);
        }

        /* Animations */
        .hero-badge, .hero h1, .hero-text, .hero-buttons, .hero-stats,
        .hero-preview, .section-header, .feature-card, .demo-board,
        .pricing-card, .cta-container {
            visibility: hidden;
        }

        /* Responsive */
        @media (max-width: 1400px) {
            .hero-preview {
                width: 700px;
                right: -150px;
            }
            .preview-kanban {
                grid-template-columns: repeat(2, 1fr);
            }
        }

        @media (max-width: 1200px) {
            .hero {
                flex-direction: column;
                padding-top: 140px;
            }
            .hero-content {
                max-width: 100%;
                text-align: center;
            }
            .hero-buttons {
                justify-content: center;
            }
            .hero-stats {
                justify-content: center;
            }
            .hero-preview {
                position: relative;
                right: 0;
                top: 0;
                transform: none;
                width: 100%;
                margin-top: 60px;
            }
            .features-grid, .pricing-grid {
                grid-template-columns: repeat(2, 1fr);
            }
            .pricing-card.featured {
                transform: none;
            }
            .kanban-full {
                grid-template-columns: repeat(2, 1fr);
            }
            .analytics-grid {
                grid-template-columns: repeat(2, 1fr);
            }
            .chart-container {
                grid-template-columns: 1fr;
            }
        }

        @media (max-width: 1024px) {
            .navbar {
                padding: 15px 30px;
            }
            .nav-menu {
                display: none;
            }
            .hero, .features-section, .demo-section, .pricing-section,
            .integrations-section, .cta-section {
                padding: 100px 30px;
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
                padding: 120px 20px 60px;
            }
            .hero h1 {
                font-size: clamp(2rem, 8vw, 2.8rem);
            }
            .hero-text {
                font-size: 1rem;
            }
            .hero-buttons {
                flex-direction: column;
            }
            .hero-stats {
                flex-direction: column;
                gap: 25px;
            }
            .preview-content {
                grid-template-columns: 1fr;
            }
            .preview-sidebar {
                display: none;
            }
            .preview-kanban {
                grid-template-columns: 1fr;
            }
            .features-grid, .pricing-grid {
                grid-template-columns: 1fr;
            }
            .demo-tabs {
                flex-wrap: wrap;
            }
            .kanban-full {
                grid-template-columns: 1fr;
            }
            .analytics-grid {
                grid-template-columns: 1fr;
            }
            .cta-container {
                padding: 50px 25px;
            }
            .cta-form {
                flex-direction: column;
                align-items: center;
            }
            .cta-input {
                width: 100%;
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
    <div class="bg-grid"></div>
    <div class="bg-gradient-orb orb-1"></div>
    <div class="bg-gradient-orb orb-2"></div>

    <!-- Navigation -->
    <nav class="navbar">
        <a href="{{ route('demo.saas-gestion-projet') }}" class="logo">
            <div class="logo-icon">F</div>
            <span class="logo-text">Flow<span>Board</span></span>
        </a>
        <ul class="nav-menu">
            <li><a href="#features">Fonctionnalites</a></li>
            <li><a href="#demo">Demo</a></li>
            <li><a href="#pricing">Tarifs</a></li>
            <li><a href="#integrations">Integrations</a></li>
        </ul>
        <div class="nav-actions">
            <a href="{{ route('demo.saas-gestion-projet.dashboard') }}" class="btn-ghost">Connexion</a>
            <a href="{{ route('demo.saas-gestion-projet.dashboard') }}" class="btn-primary">Essai gratuit</a>
        </div>
    </nav>

    <!-- Hero Section -->
    <section class="hero">
        <div class="hero-content">
            <div class="hero-badge">
                <span class="dot"></span>
                Nouvelle version 3.0 disponible
            </div>
            <h1>Gerez vos projets avec une <span class="gradient">efficacite maximale</span></h1>
            <p class="hero-text">FlowBoard revolutionne la gestion de projet avec des tableaux Kanban intelligents, des analytics en temps reel et des automatisations puissantes.</p>
            <div class="hero-buttons">
                <a href="{{ route('demo.saas-gestion-projet.dashboard') }}" class="btn-primary">
                    Commencer gratuitement
                    <svg width="18" height="18" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 8l4 4m0 0l-4 4m4-4H3"/></svg>
                </a>
                <a href="#demo" class="btn-secondary">
                    <svg width="18" height="18" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M14.752 11.168l-3.197-2.132A1 1 0 0010 9.87v4.263a1 1 0 001.555.832l3.197-2.132a1 1 0 000-1.664z"/><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                    Voir la demo
                </a>
            </div>
            <div class="hero-stats">
                <div class="hero-stat">
                    <span class="hero-stat-value">50K<span>+</span></span>
                    <span class="hero-stat-label">Utilisateurs actifs</span>
                </div>
                <div class="hero-stat">
                    <span class="hero-stat-value">99.9<span>%</span></span>
                    <span class="hero-stat-label">Uptime garanti</span>
                </div>
                <div class="hero-stat">
                    <span class="hero-stat-value">4.9<span>/5</span></span>
                    <span class="hero-stat-label">Note moyenne</span>
                </div>
            </div>
        </div>

        <div class="hero-preview">
            <div class="dashboard-preview">
                <div class="preview-header">
                    <span class="preview-dot red"></span>
                    <span class="preview-dot yellow"></span>
                    <span class="preview-dot green"></span>
                </div>
                <div class="preview-content">
                    <div class="preview-sidebar">
                        <div class="sidebar-item active">
                            <svg width="18" height="18" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 17V7m0 10a2 2 0 01-2 2H5a2 2 0 01-2-2V7a2 2 0 012-2h2a2 2 0 012 2m0 10a2 2 0 002 2h2a2 2 0 002-2M9 7a2 2 0 012-2h2a2 2 0 012 2m0 10V7m0 10a2 2 0 002 2h2a2 2 0 002-2V7a2 2 0 00-2-2h-2a2 2 0 00-2 2"/></svg>
                            Kanban
                        </div>
                        <div class="sidebar-item">
                            <svg width="18" height="18" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 19v-6a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2a2 2 0 002-2zm0 0V9a2 2 0 012-2h2a2 2 0 012 2v10m-6 0a2 2 0 002 2h2a2 2 0 002-2m0 0V5a2 2 0 012-2h2a2 2 0 012 2v14a2 2 0 01-2 2h-2a2 2 0 01-2-2z"/></svg>
                            Analytics
                        </div>
                        <div class="sidebar-item">
                            <svg width="18" height="18" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"/></svg>
                            Calendrier
                        </div>
                        <div class="sidebar-item">
                            <svg width="18" height="18" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0zm6 3a2 2 0 11-4 0 2 2 0 014 0zM7 10a2 2 0 11-4 0 2 2 0 014 0z"/></svg>
                            Equipe
                        </div>
                        <div class="sidebar-item">
                            <svg width="18" height="18" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10.325 4.317c.426-1.756 2.924-1.756 3.35 0a1.724 1.724 0 002.573 1.066c1.543-.94 3.31.826 2.37 2.37a1.724 1.724 0 001.065 2.572c1.756.426 1.756 2.924 0 3.35a1.724 1.724 0 00-1.066 2.573c.94 1.543-.826 3.31-2.37 2.37a1.724 1.724 0 00-2.572 1.065c-.426 1.756-2.924 1.756-3.35 0a1.724 1.724 0 00-2.573-1.066c-1.543.94-3.31-.826-2.37-2.37a1.724 1.724 0 00-1.065-2.572c-1.756-.426-1.756-2.924 0-3.35a1.724 1.724 0 001.066-2.573c-.94-1.543.826-3.31 2.37-2.37.996.608 2.296.07 2.572-1.065z"/><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/></svg>
                            Parametres
                        </div>
                    </div>
                    <div class="preview-main">
                        <div class="preview-top-bar">
                            <div class="preview-search">Rechercher des taches...</div>
                            <div style="display: flex; gap: 10px;">
                                <div style="width: 32px; height: 32px; background: linear-gradient(135deg, var(--primary), var(--accent-2)); border-radius: 50%;"></div>
                            </div>
                        </div>
                        <div class="preview-kanban">
                            <div class="kanban-column">
                                <div class="kanban-header">
                                    <span class="kanban-title">A faire</span>
                                    <span class="kanban-count">3</span>
                                </div>
                                <div class="kanban-card">
                                    <div class="kanban-card-title">Design systeme V2</div>
                                    <div class="kanban-card-meta">
                                        <span class="kanban-tag tag-design">Design</span>
                                        <div class="kanban-avatar"></div>
                                    </div>
                                </div>
                                <div class="kanban-card">
                                    <div class="kanban-card-title">API Documentation</div>
                                    <div class="kanban-card-meta">
                                        <span class="kanban-tag tag-dev">Dev</span>
                                        <div class="kanban-avatar"></div>
                                    </div>
                                </div>
                            </div>
                            <div class="kanban-column">
                                <div class="kanban-header">
                                    <span class="kanban-title">En cours</span>
                                    <span class="kanban-count">2</span>
                                </div>
                                <div class="kanban-card">
                                    <div class="kanban-card-title">Migration database</div>
                                    <div class="kanban-card-meta">
                                        <span class="kanban-tag tag-urgent">Urgent</span>
                                        <div class="kanban-avatar"></div>
                                    </div>
                                </div>
                            </div>
                            <div class="kanban-column">
                                <div class="kanban-header">
                                    <span class="kanban-title">Review</span>
                                    <span class="kanban-count">1</span>
                                </div>
                                <div class="kanban-card">
                                    <div class="kanban-card-title">Landing page</div>
                                    <div class="kanban-card-meta">
                                        <span class="kanban-tag tag-marketing">Marketing</span>
                                        <div class="kanban-avatar"></div>
                                    </div>
                                </div>
                            </div>
                            <div class="kanban-column">
                                <div class="kanban-header">
                                    <span class="kanban-title">Termine</span>
                                    <span class="kanban-count">4</span>
                                </div>
                                <div class="kanban-card">
                                    <div class="kanban-card-title">Auth system</div>
                                    <div class="kanban-card-meta">
                                        <span class="kanban-tag tag-dev">Dev</span>
                                        <div class="kanban-avatar"></div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Features Section -->
    <section class="features-section" id="features">
        <div class="section-header">
            <span class="section-tag">Fonctionnalites</span>
            <h2 class="section-title">Tout ce dont vous avez <span class="gradient">besoin</span></h2>
            <p class="section-desc">Des outils puissants pour gerer vos projets de A a Z, avec une interface intuitive et des automatisations intelligentes.</p>
        </div>

        <div class="features-grid">
            <div class="feature-card">
                <div class="feature-icon">
                    <svg fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 17V7m0 10a2 2 0 01-2 2H5a2 2 0 01-2-2V7a2 2 0 012-2h2a2 2 0 012 2m0 10a2 2 0 002 2h2a2 2 0 002-2M9 7a2 2 0 012-2h2a2 2 0 012 2m0 10V7m0 10a2 2 0 002 2h2a2 2 0 002-2V7a2 2 0 00-2-2h-2a2 2 0 00-2 2"/></svg>
                </div>
                <h3 class="feature-title">Tableaux Kanban</h3>
                <p class="feature-desc">Visualisez vos projets avec des tableaux Kanban personnalisables. Drag & drop intuitif pour une gestion fluide.</p>
            </div>

            <div class="feature-card">
                <div class="feature-icon">
                    <svg fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 10V3L4 14h7v7l9-11h-7z"/></svg>
                </div>
                <h3 class="feature-title">Automatisations</h3>
                <p class="feature-desc">Creez des workflows automatises pour gagner du temps. Notifications, assignations et mises a jour auto.</p>
            </div>

            <div class="feature-card">
                <div class="feature-icon">
                    <svg fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 19v-6a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2a2 2 0 002-2zm0 0V9a2 2 0 012-2h2a2 2 0 012 2v10m-6 0a2 2 0 002 2h2a2 2 0 002-2m0 0V5a2 2 0 012-2h2a2 2 0 012 2v14a2 2 0 01-2 2h-2a2 2 0 01-2-2z"/></svg>
                </div>
                <h3 class="feature-title">Analytics Avances</h3>
                <p class="feature-desc">Suivez la performance de votre equipe avec des dashboards detailles et des rapports personnalises.</p>
            </div>

            <div class="feature-card">
                <div class="feature-icon">
                    <svg fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                </div>
                <h3 class="feature-title">Time Tracking</h3>
                <p class="feature-desc">Mesurez le temps passe sur chaque tache. Generez des rapports pour facturer vos clients precisement.</p>
            </div>

            <div class="feature-card">
                <div class="feature-icon">
                    <svg fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0z"/></svg>
                </div>
                <h3 class="feature-title">Collaboration</h3>
                <p class="feature-desc">Travaillez en equipe en temps reel. Commentaires, mentions et partage de fichiers integres.</p>
            </div>

            <div class="feature-card">
                <div class="feature-icon">
                    <svg fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 4a2 2 0 114 0v1a1 1 0 001 1h3a1 1 0 011 1v3a1 1 0 01-1 1h-1a2 2 0 100 4h1a1 1 0 011 1v3a1 1 0 01-1 1h-3a1 1 0 01-1-1v-1a2 2 0 10-4 0v1a1 1 0 01-1 1H7a1 1 0 01-1-1v-3a1 1 0 00-1-1H4a2 2 0 110-4h1a1 1 0 001-1V7a1 1 0 011-1h3a1 1 0 001-1V4z"/></svg>
                </div>
                <h3 class="feature-title">Integrations</h3>
                <p class="feature-desc">Connectez vos outils preferes : Slack, GitHub, Figma, Google Drive et plus de 100 autres.</p>
            </div>
        </div>
    </section>

    <!-- Live Demo Section -->
    <section class="demo-section" id="demo">
        <div class="section-header">
            <span class="section-tag">Demo Interactive</span>
            <h2 class="section-title">Explorez <span class="gradient">FlowBoard</span></h2>
            <p class="section-desc">Decouvrez l'interface en action avec cette demo interactive.</p>
        </div>

        <div class="demo-container">
            <div class="demo-tabs">
                <button class="demo-tab active" onclick="switchDemo('kanban')">Kanban Board</button>
                <button class="demo-tab" onclick="switchDemo('analytics')">Analytics</button>
            </div>

            <div class="demo-board" id="kanban-demo">
                <div class="demo-board-header">
                    <h3 class="board-title">Projet Refonte Site Web</h3>
                    <div class="board-actions">
                        <button class="board-btn">
                            <svg fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 4a1 1 0 011-1h16a1 1 0 011 1v2.586a1 1 0 01-.293.707l-6.414 6.414a1 1 0 00-.293.707V17l-4 4v-6.586a1 1 0 00-.293-.707L3.293 7.293A1 1 0 013 6.586V4z"/></svg>
                            Filtres
                        </button>
                        <button class="board-btn">
                            <svg fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6v6m0 0v6m0-6h6m-6 0H6"/></svg>
                            Nouvelle tache
                        </button>
                    </div>
                </div>

                <div class="kanban-full">
                    <div class="kanban-col" ondragover="allowDrop(event)" ondrop="drop(event)" id="col-todo">
                        <div class="col-header">
                            <div class="col-title">
                                <span class="col-dot todo"></span>
                                <span class="col-name">A faire</span>
                            </div>
                            <span class="col-count">4</span>
                        </div>
                        <div class="task-card" draggable="true" ondragstart="drag(event)" id="task-1">
                            <div class="task-priority priority-high"></div>
                            <h4 class="task-title">Maquettes UX/UI</h4>
                            <p class="task-desc">Creer les wireframes et maquettes haute fidelite pour la page d'accueil</p>
                            <div class="task-tags">
                                <span class="task-tag tag-design">Design</span>
                                <span class="task-tag tag-urgent">Urgent</span>
                            </div>
                            <div class="task-footer">
                                <div class="task-meta">
                                    <span class="task-meta-item">
                                        <svg fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"/></svg>
                                        15 Jan
                                    </span>
                                    <span class="task-meta-item">
                                        <svg fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 8h10M7 12h4m1 8l-4-4H5a2 2 0 01-2-2V6a2 2 0 012-2h14a2 2 0 012 2v8a2 2 0 01-2 2h-3l-4 4z"/></svg>
                                        3
                                    </span>
                                </div>
                                <div class="task-assignees">
                                    <div class="task-assignee"></div>
                                    <div class="task-assignee" style="background: linear-gradient(135deg, #22d3ee, #06b6d4);"></div>
                                </div>
                            </div>
                        </div>
                        <div class="task-card" draggable="true" ondragstart="drag(event)" id="task-2">
                            <div class="task-priority priority-medium"></div>
                            <h4 class="task-title">Architecture technique</h4>
                            <p class="task-desc">Definir la stack technique et l'architecture du projet</p>
                            <div class="task-tags">
                                <span class="task-tag tag-dev">Backend</span>
                            </div>
                            <div class="task-footer">
                                <div class="task-meta">
                                    <span class="task-meta-item">
                                        <svg fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"/></svg>
                                        18 Jan
                                    </span>
                                </div>
                                <div class="task-assignees">
                                    <div class="task-assignee" style="background: linear-gradient(135deg, #f59e0b, #d97706);"></div>
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="kanban-col" ondragover="allowDrop(event)" ondrop="drop(event)" id="col-progress">
                        <div class="col-header">
                            <div class="col-title">
                                <span class="col-dot progress"></span>
                                <span class="col-name">En cours</span>
                            </div>
                            <span class="col-count">2</span>
                        </div>
                        <div class="task-card" draggable="true" ondragstart="drag(event)" id="task-3">
                            <div class="task-priority priority-high"></div>
                            <h4 class="task-title">Integration API</h4>
                            <p class="task-desc">Developper les endpoints REST pour le module utilisateur</p>
                            <div class="task-tags">
                                <span class="task-tag tag-dev">Backend</span>
                                <span class="task-tag tag-urgent">Urgent</span>
                            </div>
                            <div class="task-footer">
                                <div class="task-meta">
                                    <span class="task-meta-item">
                                        <svg fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"/></svg>
                                        12 Jan
                                    </span>
                                    <span class="task-meta-item">
                                        <svg fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 8h10M7 12h4m1 8l-4-4H5a2 2 0 01-2-2V6a2 2 0 012-2h14a2 2 0 012 2v8a2 2 0 01-2 2h-3l-4 4z"/></svg>
                                        7
                                    </span>
                                </div>
                                <div class="task-assignees">
                                    <div class="task-assignee" style="background: linear-gradient(135deg, #10b981, #059669);"></div>
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="kanban-col" ondragover="allowDrop(event)" ondrop="drop(event)" id="col-review">
                        <div class="col-header">
                            <div class="col-title">
                                <span class="col-dot review"></span>
                                <span class="col-name">En review</span>
                            </div>
                            <span class="col-count">1</span>
                        </div>
                        <div class="task-card" draggable="true" ondragstart="drag(event)" id="task-4">
                            <div class="task-priority priority-low"></div>
                            <h4 class="task-title">Optimisation SEO</h4>
                            <p class="task-desc">Audit et optimisation des meta tags et du contenu</p>
                            <div class="task-tags">
                                <span class="task-tag tag-marketing">Marketing</span>
                            </div>
                            <div class="task-footer">
                                <div class="task-meta">
                                    <span class="task-meta-item">
                                        <svg fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"/></svg>
                                        20 Jan
                                    </span>
                                </div>
                                <div class="task-assignees">
                                    <div class="task-assignee" style="background: linear-gradient(135deg, #ec4899, #db2777);"></div>
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="kanban-col" ondragover="allowDrop(event)" ondrop="drop(event)" id="col-done">
                        <div class="col-header">
                            <div class="col-title">
                                <span class="col-dot done"></span>
                                <span class="col-name">Termine</span>
                            </div>
                            <span class="col-count">3</span>
                        </div>
                        <div class="task-card" draggable="true" ondragstart="drag(event)" id="task-5">
                            <div class="task-priority priority-medium"></div>
                            <h4 class="task-title">Brief client</h4>
                            <p class="task-desc">Reunion de lancement et cahier des charges valide</p>
                            <div class="task-tags">
                                <span class="task-tag" style="background: rgba(99, 102, 241, 0.2); color: #818cf8;">Planning</span>
                            </div>
                            <div class="task-footer">
                                <div class="task-meta">
                                    <span class="task-meta-item">
                                        <svg fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/></svg>
                                        Complete
                                    </span>
                                </div>
                                <div class="task-assignees">
                                    <div class="task-assignee"></div>
                                    <div class="task-assignee" style="background: linear-gradient(135deg, #22d3ee, #06b6d4);"></div>
                                    <div class="task-assignee" style="background: linear-gradient(135deg, #f59e0b, #d97706);"></div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <div class="demo-board analytics-panel" id="analytics-demo">
                <div class="analytics-grid">
                    <div class="analytics-card">
                        <div class="analytics-card-header">
                            <span class="analytics-label">Taches completees</span>
                            <span class="analytics-change change-positive">+12%</span>
                        </div>
                        <div class="analytics-value">147</div>
                        <div class="analytics-sub">ce mois-ci</div>
                    </div>
                    <div class="analytics-card">
                        <div class="analytics-card-header">
                            <span class="analytics-label">Temps moyen</span>
                            <span class="analytics-change change-negative">+5%</span>
                        </div>
                        <div class="analytics-value">2.4j</div>
                        <div class="analytics-sub">par tache</div>
                    </div>
                    <div class="analytics-card">
                        <div class="analytics-card-header">
                            <span class="analytics-label">Productivite</span>
                            <span class="analytics-change change-positive">+8%</span>
                        </div>
                        <div class="analytics-value">94%</div>
                        <div class="analytics-sub">objectif atteint</div>
                    </div>
                    <div class="analytics-card">
                        <div class="analytics-card-header">
                            <span class="analytics-label">Sprint velocity</span>
                            <span class="analytics-change change-positive">+15%</span>
                        </div>
                        <div class="analytics-value">42</div>
                        <div class="analytics-sub">story points</div>
                    </div>
                </div>

                <div class="chart-container">
                    <div class="chart-card">
                        <div class="chart-header">
                            <h4 class="chart-title">Activite hebdomadaire</h4>
                            <div class="chart-legend">
                                <div class="legend-item">
                                    <span class="legend-dot" style="background: var(--primary);"></span>
                                    Crees
                                </div>
                                <div class="legend-item">
                                    <span class="legend-dot" style="background: var(--accent-2);"></span>
                                    Terminees
                                </div>
                            </div>
                        </div>
                        <div class="chart-bars">
                            <div class="chart-bar-group">
                                <div style="display: flex; gap: 4px; align-items: flex-end;">
                                    <div class="chart-bar primary" style="height: 80px;"></div>
                                    <div class="chart-bar accent" style="height: 60px;"></div>
                                </div>
                                <span class="chart-label">Lun</span>
                            </div>
                            <div class="chart-bar-group">
                                <div style="display: flex; gap: 4px; align-items: flex-end;">
                                    <div class="chart-bar primary" style="height: 120px;"></div>
                                    <div class="chart-bar accent" style="height: 100px;"></div>
                                </div>
                                <span class="chart-label">Mar</span>
                            </div>
                            <div class="chart-bar-group">
                                <div style="display: flex; gap: 4px; align-items: flex-end;">
                                    <div class="chart-bar primary" style="height: 90px;"></div>
                                    <div class="chart-bar accent" style="height: 110px;"></div>
                                </div>
                                <span class="chart-label">Mer</span>
                            </div>
                            <div class="chart-bar-group">
                                <div style="display: flex; gap: 4px; align-items: flex-end;">
                                    <div class="chart-bar primary" style="height: 150px;"></div>
                                    <div class="chart-bar accent" style="height: 130px;"></div>
                                </div>
                                <span class="chart-label">Jeu</span>
                            </div>
                            <div class="chart-bar-group">
                                <div style="display: flex; gap: 4px; align-items: flex-end;">
                                    <div class="chart-bar primary" style="height: 100px;"></div>
                                    <div class="chart-bar accent" style="height: 140px;"></div>
                                </div>
                                <span class="chart-label">Ven</span>
                            </div>
                            <div class="chart-bar-group">
                                <div style="display: flex; gap: 4px; align-items: flex-end;">
                                    <div class="chart-bar primary" style="height: 40px;"></div>
                                    <div class="chart-bar accent" style="height: 50px;"></div>
                                </div>
                                <span class="chart-label">Sam</span>
                            </div>
                            <div class="chart-bar-group">
                                <div style="display: flex; gap: 4px; align-items: flex-end;">
                                    <div class="chart-bar primary" style="height: 20px;"></div>
                                    <div class="chart-bar accent" style="height: 30px;"></div>
                                </div>
                                <span class="chart-label">Dim</span>
                            </div>
                        </div>
                    </div>
                    <div class="chart-card">
                        <div class="chart-header">
                            <h4 class="chart-title">Par statut</h4>
                        </div>
                        <div class="donut-chart">
                            <div class="donut-ring"></div>
                            <div class="donut-center">
                                <span class="donut-value">89</span>
                                <span class="donut-label">taches</span>
                            </div>
                        </div>
                        <div class="donut-legend">
                            <div class="donut-legend-item">
                                <div class="donut-legend-label">
                                    <span class="legend-dot" style="background: var(--success);"></span>
                                    Terminees
                                </div>
                                <span class="donut-legend-value">35%</span>
                            </div>
                            <div class="donut-legend-item">
                                <div class="donut-legend-label">
                                    <span class="legend-dot" style="background: var(--warning);"></span>
                                    En review
                                </div>
                                <span class="donut-legend-value">25%</span>
                            </div>
                            <div class="donut-legend-item">
                                <div class="donut-legend-label">
                                    <span class="legend-dot" style="background: var(--primary);"></span>
                                    En cours
                                </div>
                                <span class="donut-legend-value">20%</span>
                            </div>
                            <div class="donut-legend-item">
                                <div class="donut-legend-label">
                                    <span class="legend-dot" style="background: var(--gray-dark);"></span>
                                    A faire
                                </div>
                                <span class="donut-legend-value">20%</span>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Pricing Section -->
    <section class="pricing-section" id="pricing">
        <div class="section-header">
            <span class="section-tag">Tarifs</span>
            <h2 class="section-title">Un plan pour <span class="gradient">chaque equipe</span></h2>
            <p class="section-desc">Commencez gratuitement, evoluez selon vos besoins. Pas de frais caches.</p>
        </div>

        <div class="pricing-grid">
            <div class="pricing-card">
                <h3 class="pricing-name">Starter</h3>
                <div class="pricing-price">
                    <span class="price-currency">EUR</span>
                    <span class="price-value">0</span>
                    <span class="price-period">/mois</span>
                </div>
                <p class="pricing-desc">Parfait pour les petites equipes et les projets personnels.</p>
                <ul class="pricing-features">
                    <li>
                        <svg fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/></svg>
                        Jusqu'a 5 utilisateurs
                    </li>
                    <li>
                        <svg fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/></svg>
                        3 projets actifs
                    </li>
                    <li>
                        <svg fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/></svg>
                        Tableaux Kanban illimites
                    </li>
                    <li>
                        <svg fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/></svg>
                        1 GB stockage
                    </li>
                    <li class="disabled">
                        <svg fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/></svg>
                        Automatisations
                    </li>
                    <li class="disabled">
                        <svg fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/></svg>
                        Analytics avances
                    </li>
                </ul>
                <button class="pricing-btn">Commencer gratuitement</button>
            </div>

            <div class="pricing-card featured">
                <span class="pricing-badge">Populaire</span>
                <h3 class="pricing-name">Pro</h3>
                <div class="pricing-price">
                    <span class="price-currency">EUR</span>
                    <span class="price-value">19</span>
                    <span class="price-period">/mois/user</span>
                </div>
                <p class="pricing-desc">Pour les equipes en croissance qui ont besoin de plus de puissance.</p>
                <ul class="pricing-features">
                    <li>
                        <svg fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/></svg>
                        Utilisateurs illimites
                    </li>
                    <li>
                        <svg fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/></svg>
                        Projets illimites
                    </li>
                    <li>
                        <svg fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/></svg>
                        100 automatisations/mois
                    </li>
                    <li>
                        <svg fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/></svg>
                        Analytics complets
                    </li>
                    <li>
                        <svg fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/></svg>
                        100 GB stockage
                    </li>
                    <li>
                        <svg fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/></svg>
                        Support prioritaire
                    </li>
                </ul>
                <button class="pricing-btn">Essai gratuit 14 jours</button>
            </div>

            <div class="pricing-card">
                <h3 class="pricing-name">Enterprise</h3>
                <div class="pricing-price">
                    <span class="price-currency">EUR</span>
                    <span class="price-value">49</span>
                    <span class="price-period">/mois/user</span>
                </div>
                <p class="pricing-desc">Solutions sur mesure pour les grandes organisations.</p>
                <ul class="pricing-features">
                    <li>
                        <svg fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/></svg>
                        Tout dans Pro
                    </li>
                    <li>
                        <svg fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/></svg>
                        Automatisations illimitees
                    </li>
                    <li>
                        <svg fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/></svg>
                        SSO & SAML
                    </li>
                    <li>
                        <svg fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/></svg>
                        API personnalisee
                    </li>
                    <li>
                        <svg fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/></svg>
                        Account manager dedie
                    </li>
                    <li>
                        <svg fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/></svg>
                        SLA 99.99%
                    </li>
                </ul>
                <button class="pricing-btn">Contacter les ventes</button>
            </div>
        </div>
    </section>

    <!-- Integrations Section -->
    <section class="integrations-section" id="integrations">
        <div class="section-header">
            <span class="section-tag">Integrations</span>
            <h2 class="section-title">Connectez vos <span class="gradient">outils preferes</span></h2>
            <p class="section-desc">FlowBoard s'integre parfaitement avec plus de 100 applications.</p>
        </div>

        <div class="integrations-marquee">
            <div class="marquee-track">
                <div class="integration-item">
                    <div class="integration-icon" style="background: #5865F2;">S</div>
                    <span class="integration-name">Slack</span>
                </div>
                <div class="integration-item">
                    <div class="integration-icon" style="background: #24292e;">G</div>
                    <span class="integration-name">GitHub</span>
                </div>
                <div class="integration-item">
                    <div class="integration-icon" style="background: #F24E1E;">F</div>
                    <span class="integration-name">Figma</span>
                </div>
                <div class="integration-item">
                    <div class="integration-icon" style="background: #4285F4;">D</div>
                    <span class="integration-name">Google Drive</span>
                </div>
                <div class="integration-item">
                    <div class="integration-icon" style="background: #0052CC;">J</div>
                    <span class="integration-name">Jira</span>
                </div>
                <div class="integration-item">
                    <div class="integration-icon" style="background: #000000;">N</div>
                    <span class="integration-name">Notion</span>
                </div>
                <div class="integration-item">
                    <div class="integration-icon" style="background: #FF4785;">Z</div>
                    <span class="integration-name">Zapier</span>
                </div>
                <div class="integration-item">
                    <div class="integration-icon" style="background: #0078D4;">T</div>
                    <span class="integration-name">Teams</span>
                </div>
                <!-- Duplicate for seamless loop -->
                <div class="integration-item">
                    <div class="integration-icon" style="background: #5865F2;">S</div>
                    <span class="integration-name">Slack</span>
                </div>
                <div class="integration-item">
                    <div class="integration-icon" style="background: #24292e;">G</div>
                    <span class="integration-name">GitHub</span>
                </div>
                <div class="integration-item">
                    <div class="integration-icon" style="background: #F24E1E;">F</div>
                    <span class="integration-name">Figma</span>
                </div>
                <div class="integration-item">
                    <div class="integration-icon" style="background: #4285F4;">D</div>
                    <span class="integration-name">Google Drive</span>
                </div>
                <div class="integration-item">
                    <div class="integration-icon" style="background: #0052CC;">J</div>
                    <span class="integration-name">Jira</span>
                </div>
                <div class="integration-item">
                    <div class="integration-icon" style="background: #000000;">N</div>
                    <span class="integration-name">Notion</span>
                </div>
                <div class="integration-item">
                    <div class="integration-icon" style="background: #FF4785;">Z</div>
                    <span class="integration-name">Zapier</span>
                </div>
                <div class="integration-item">
                    <div class="integration-icon" style="background: #0078D4;">T</div>
                    <span class="integration-name">Teams</span>
                </div>
            </div>
        </div>
    </section>

    <!-- CTA Section -->
    <section class="cta-section">
        <div class="cta-container">
            <h2 class="cta-title">Pret a transformer votre gestion de projet ?</h2>
            <p class="cta-desc">Rejoignez plus de 50 000 equipes qui utilisent FlowBoard pour livrer leurs projets a temps.</p>
            <form class="cta-form" onsubmit="handleCTASubmit(event)">
                <input type="email" class="cta-input" placeholder="Entrez votre email professionnel" required>
                <button type="submit" class="cta-btn">Commencer gratuitement</button>
            </form>
        </div>
    </section>

    <!-- Footer -->
    <footer>
        <div class="footer-content">
            <div class="footer-brand">
                <a href="{{ route('demo.saas-gestion-projet') }}" class="logo">
                    <div class="logo-icon">F</div>
                    <span class="logo-text">Flow<span>Board</span></span>
                </a>
                <p>La plateforme de gestion de projet nouvelle generation. Simplifiez, automatisez, reussissez.</p>
                <div class="footer-social">
                    <a href="#"><svg viewBox="0 0 24 24"><path d="M24 12.073c0-6.627-5.373-12-12-12s-12 5.373-12 12c0 5.99 4.388 10.954 10.125 11.854v-8.385H7.078v-3.47h3.047V9.43c0-3.007 1.792-4.669 4.533-4.669 1.312 0 2.686.235 2.686.235v2.953H15.83c-1.491 0-1.956.925-1.956 1.874v2.25h3.328l-.532 3.47h-2.796v8.385C19.612 23.027 24 18.062 24 12.073z"/></svg></a>
                    <a href="#"><svg viewBox="0 0 24 24"><path d="M23.953 4.57a10 10 0 01-2.825.775 4.958 4.958 0 002.163-2.723c-.951.555-2.005.959-3.127 1.184a4.92 4.92 0 00-8.384 4.482C7.69 8.095 4.067 6.13 1.64 3.162a4.822 4.822 0 00-.666 2.475c0 1.71.87 3.213 2.188 4.096a4.904 4.904 0 01-2.228-.616v.06a4.923 4.923 0 003.946 4.827 4.996 4.996 0 01-2.212.085 4.936 4.936 0 004.604 3.417 9.867 9.867 0 01-6.102 2.105c-.39 0-.779-.023-1.17-.067a13.995 13.995 0 007.557 2.209c9.053 0 13.998-7.496 13.998-13.985 0-.21 0-.42-.015-.63A9.935 9.935 0 0024 4.59z"/></svg></a>
                    <a href="#"><svg viewBox="0 0 24 24"><path d="M20.447 20.452h-3.554v-5.569c0-1.328-.027-3.037-1.852-3.037-1.853 0-2.136 1.445-2.136 2.939v5.667H9.351V9h3.414v1.561h.046c.477-.9 1.637-1.85 3.37-1.85 3.601 0 4.267 2.37 4.267 5.455v6.286zM5.337 7.433c-1.144 0-2.063-.926-2.063-2.065 0-1.138.92-2.063 2.063-2.063 1.14 0 2.064.925 2.064 2.063 0 1.139-.925 2.065-2.064 2.065zm1.782 13.019H3.555V9h3.564v11.452zM22.225 0H1.771C.792 0 0 .774 0 1.729v20.542C0 23.227.792 24 1.771 24h20.451C23.2 24 24 23.227 24 22.271V1.729C24 .774 23.2 0 22.222 0h.003z"/></svg></a>
                    <a href="#"><svg viewBox="0 0 24 24"><path d="M12 0C5.374 0 0 5.373 0 12c0 5.302 3.438 9.8 8.207 11.387.599.111.793-.261.793-.577v-2.234c-3.338.726-4.033-1.416-4.033-1.416-.546-1.387-1.333-1.756-1.333-1.756-1.089-.745.083-.729.083-.729 1.205.084 1.839 1.237 1.839 1.237 1.07 1.834 2.807 1.304 3.492.997.107-.775.418-1.305.762-1.604-2.665-.305-5.467-1.334-5.467-5.931 0-1.311.469-2.381 1.236-3.221-.124-.303-.535-1.524.117-3.176 0 0 1.008-.322 3.301 1.23A11.509 11.509 0 0112 5.803c1.02.005 2.047.138 3.006.404 2.291-1.552 3.297-1.23 3.297-1.23.653 1.653.242 2.874.118 3.176.77.84 1.235 1.911 1.235 3.221 0 4.609-2.807 5.624-5.479 5.921.43.372.823 1.102.823 2.222v3.293c0 .319.192.694.801.576C20.566 21.797 24 17.3 24 12c0-6.627-5.373-12-12-12z"/></svg></a>
                </div>
            </div>
            <div class="footer-column">
                <h4>Produit</h4>
                <ul>
                    <li><a href="#">Fonctionnalites</a></li>
                    <li><a href="#">Tarifs</a></li>
                    <li><a href="#">Integrations</a></li>
                    <li><a href="#">Roadmap</a></li>
                    <li><a href="#">Changelog</a></li>
                </ul>
            </div>
            <div class="footer-column">
                <h4>Ressources</h4>
                <ul>
                    <li><a href="#">Documentation</a></li>
                    <li><a href="#">API Reference</a></li>
                    <li><a href="#">Templates</a></li>
                    <li><a href="#">Blog</a></li>
                    <li><a href="#">Webinaires</a></li>
                </ul>
            </div>
            <div class="footer-column">
                <h4>Entreprise</h4>
                <ul>
                    <li><a href="#">A propos</a></li>
                    <li><a href="#">Carrieres</a></li>
                    <li><a href="#">Contact</a></li>
                    <li><a href="#">Presse</a></li>
                </ul>
            </div>
            <div class="footer-column">
                <h4>Legal</h4>
                <ul>
                    <li><a href="#">Confidentialite</a></li>
                    <li><a href="#">CGU</a></li>
                    <li><a href="#">Securite</a></li>
                    <li><a href="#">RGPD</a></li>
                </ul>
            </div>
        </div>
        <div class="footer-bottom">
            <p>&copy; 2024 FlowBoard. Tous droits reserves.</p>
            <p>Demo creee par <a href="{{ route('home') }}">Soufiane Simmou</a></p>
        </div>
    </footer>

    <!-- Back to Portfolio -->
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
        gsap.fromTo('.hero-badge', { opacity: 0, y: 30, visibility: 'visible' }, { opacity: 1, y: 0, duration: 0.8, delay: 0.2 });
        gsap.fromTo('.hero h1', { opacity: 0, y: 50, visibility: 'visible' }, { opacity: 1, y: 0, duration: 1, delay: 0.4 });
        gsap.fromTo('.hero-text', { opacity: 0, y: 30, visibility: 'visible' }, { opacity: 1, y: 0, duration: 0.8, delay: 0.6 });
        gsap.fromTo('.hero-buttons', { opacity: 0, y: 30, visibility: 'visible' }, { opacity: 1, y: 0, duration: 0.8, delay: 0.8 });
        gsap.fromTo('.hero-stats', { opacity: 0, y: 30, visibility: 'visible' }, { opacity: 1, y: 0, duration: 0.8, delay: 1 });
        gsap.fromTo('.hero-preview', { opacity: 0, x: 100, visibility: 'visible' }, { opacity: 1, x: 0, duration: 1.2, delay: 0.8, ease: 'power3.out' });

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

        gsap.fromTo('.demo-board', { opacity: 0, y: 50, visibility: 'visible' }, {
            scrollTrigger: { trigger: '.demo-board', start: 'top 80%' },
            opacity: 1, y: 0, duration: 1
        });

        gsap.utils.toArray('.pricing-card').forEach((card, i) => {
            gsap.fromTo(card, { opacity: 0, y: 60, visibility: 'visible' }, {
                scrollTrigger: { trigger: card, start: 'top 85%' },
                opacity: 1, y: 0, duration: 0.8, delay: i * 0.15
            });
        });

        gsap.fromTo('.cta-container', { opacity: 0, scale: 0.95, visibility: 'visible' }, {
            scrollTrigger: { trigger: '.cta-container', start: 'top 80%' },
            opacity: 1, scale: 1, duration: 1
        });

        // Demo tabs
        function switchDemo(type) {
            document.querySelectorAll('.demo-tab').forEach(tab => tab.classList.remove('active'));
            event.target.classList.add('active');

            document.getElementById('kanban-demo').style.display = type === 'kanban' ? 'block' : 'none';
            document.getElementById('analytics-demo').style.display = type === 'analytics' ? 'block' : 'none';
            document.getElementById('analytics-demo').classList.toggle('active', type === 'analytics');
        }

        // Drag and drop
        function allowDrop(ev) {
            ev.preventDefault();
        }

        function drag(ev) {
            ev.dataTransfer.setData('text', ev.target.id);
            ev.target.classList.add('dragging');
        }

        function drop(ev) {
            ev.preventDefault();
            const data = ev.dataTransfer.getData('text');
            const card = document.getElementById(data);
            card.classList.remove('dragging');

            const col = ev.target.closest('.kanban-col');
            if (col) {
                col.appendChild(card);
                updateCounts();
            }
        }

        function updateCounts() {
            document.querySelectorAll('.kanban-col').forEach(col => {
                const count = col.querySelectorAll('.task-card').length;
                col.querySelector('.col-count').textContent = count;
            });
        }

        // Remove dragging class on dragend
        document.querySelectorAll('.task-card').forEach(card => {
            card.addEventListener('dragend', () => card.classList.remove('dragging'));
        });

        // CTA form
        function handleCTASubmit(e) {
            e.preventDefault();
            const btn = e.target.querySelector('.cta-btn');
            btn.textContent = 'Envoi...';
            btn.disabled = true;

            setTimeout(() => {
                btn.textContent = 'Redirection...';
                btn.style.background = 'linear-gradient(135deg, #10b981, #059669)';
                setTimeout(() => {
                    window.location.href = '{{ route('demo.saas-gestion-projet.dashboard') }}';
                }, 800);
            }, 1000);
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
