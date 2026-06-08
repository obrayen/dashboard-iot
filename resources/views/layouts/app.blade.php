<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'Dashboard Ali')</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&family=JetBrains+Mono:wght@400;500;600&display=swap" rel="stylesheet">
    <script src="https://unpkg.com/lucide@latest"></script>
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>

    <style>
        /* ===== DASHBOARD ALI DESIGN SYSTEM (MODERN REDESIGN) ===== */
        :root {
            /* Colors - Surface & Background */
            --surface: #F8F7F4; /* Ivory white */
            --surface-container: #F3F4F6;
            --surface-container-low: #F9FAFB;
            --surface-bright: #FFFFFF;
            
            --on-surface: #1F2937; /* Dark navy */
            --on-surface-variant: #6B7280; /* Soft gray */

            /* Colors - Primary (Elegant dark green) */
            --primary: #2F6B4F;
            --primary-container: #d6efe3;
            --on-primary: #FFFFFF;
            --primary-fixed: #e6f4ed;
            --primary-fixed-dim: #bce3cf;

            /* Colors - Secondary & Accent */
            --secondary: #4B5563;
            --secondary-container: #E5E7EB;
            --on-secondary: #1F2937;

            /* Colors - Status */
            --error: #EF4444;
            --error-container: #FEE2E2;
            --on-error: #FFFFFF;
            --success: #10B981;
            --success-container: #D1FAE5;

            /* Borders & Outline */
            --outline: #9CA3AF;
            --outline-variant: #E5E7EB;

            /* Typography */
            --font-main: 'Inter', system-ui, -apple-system, sans-serif;
            --font-mono: 'JetBrains Mono', monospace;

            /* Spacing */
            --space-1: 8px;
            --space-2: 16px;
            --space-3: 24px;
            --space-4: 32px;
            --space-5: 40px;

            /* Rounded */
            --radius-sm: 0.375rem;
            --radius-md: 0.5rem;
            --radius-lg: 0.75rem;
            --radius-xl: 1rem;

            /* Elevation Shadows */
            --shadow-sm: 0 1px 2px 0 rgba(0, 0, 0, 0.05);
            --shadow-md: 0 4px 6px -1px rgba(0, 0, 0, 0.1), 0 2px 4px -1px rgba(0, 0, 0, 0.06);
            --shadow-lg: 0 10px 15px -3px rgba(0, 0, 0, 0.1), 0 4px 6px -2px rgba(0, 0, 0, 0.05);
            --shadow-hover: 0 20px 25px -5px rgba(0, 0, 0, 0.1), 0 10px 10px -5px rgba(0, 0, 0, 0.04);
        }

        /* ===== RESET & BASE ===== */
        * {
            box-sizing: border-box;
            margin: 0;
            padding: 0;
        }

        html, body {
            height: 100%;
        }

        body {
            font-family: var(--font-main);
            background-color: var(--surface);
            color: var(--on-surface);
            line-height: 1.6;
            -webkit-font-smoothing: antialiased;
        }

        /* ===== LAYOUT GRID - TOP NAVBAR ===== */
        .app-layout {
            display: flex;
            flex-direction: column;
            min-height: 100vh;
        }

        /* ===== TOP NAVBAR ===== */
        .top-navbar {
            background-color: var(--surface-bright);
            border-bottom: 1px solid var(--outline-variant);
            padding: 0 var(--space-4);
            height: 72px;
            display: flex;
            align-items: center;
            justify-content: space-between;
            position: sticky;
            top: 0;
            z-index: 50;
            box-shadow: var(--shadow-sm);
        }

        .navbar-brand {
            display: flex;
            align-items: center;
            gap: var(--space-2);
            text-decoration: none;
        }

        .navbar-logo-icon {
            width: 40px;
            height: 40px;
            border-radius: var(--radius-md);
            background: var(--primary);
            color: var(--on-primary);
            display: flex;
            align-items: center;
            justify-content: center;
            font-weight: 700;
            font-family: var(--font-main);
            letter-spacing: 1px;
        }

        .navbar-logo-text {
            font-size: 20px;
            font-weight: 700;
            color: var(--on-surface);
            letter-spacing: -0.5px;
        }

        .navbar-nav {
            display: flex;
            align-items: center;
            gap: var(--space-3);
            list-style: none;
        }

        .nav-link {
            display: flex;
            align-items: center;
            gap: 8px;
            padding: 8px 16px;
            color: var(--on-surface-variant);
            text-decoration: none;
            font-weight: 500;
            font-size: 15px;
            border-radius: var(--radius-md);
            transition: all 0.2s ease;
        }

        .nav-link:hover {
            color: var(--primary);
            background: var(--primary-fixed);
        }

        .nav-link.active {
            color: var(--primary);
            background: var(--primary-fixed);
            font-weight: 600;
        }

        .nav-icon {
            width: 18px;
            height: 18px;
        }

        .navbar-actions {
            display: flex;
            align-items: center;
            gap: var(--space-2);
        }

        .logout-btn {
            display: flex;
            align-items: center;
            gap: 8px;
            padding: 8px 16px;
            background: transparent;
            color: var(--error);
            border: 1px solid var(--error-container);
            border-radius: var(--radius-md);
            font-family: var(--font-main);
            font-size: 14px;
            font-weight: 500;
            cursor: pointer;
            transition: all 0.2s ease;
        }

        .logout-btn:hover {
            background: var(--error-container);
            border-color: var(--error);
        }

        /* ===== MAIN CONTENT ===== */
        .main-content {
            flex: 1;
            padding: var(--space-4) var(--space-3);
            max-width: 1280px;
            margin: 0 auto;
            width: 100%;
        }

        /* ===== TYPOGRAPHY ===== */
        .greeting-text {
            font-size: 32px;
            font-weight: 700;
            color: var(--on-surface);
            letter-spacing: -0.02em;
            line-height: 1.2;
        }

        .greeting-subtitle {
            color: var(--on-surface-variant);
            margin-top: 4px;
            font-size: 16px;
        }

        .section-title {
            font-size: 20px;
            font-weight: 600;
            color: var(--on-surface);
            margin-bottom: var(--space-3);
            display: flex;
            align-items: center;
            gap: 8px;
        }

        .label-sm {
            font-family: var(--font-mono);
            font-size: 12px;
            font-weight: 500;
            color: var(--on-surface-variant);
            text-transform: uppercase;
            letter-spacing: 0.05em;
        }

        .label-md {
            font-family: var(--font-mono);
            font-size: 14px;
            font-weight: 500;
        }

        .body-sm {
            font-size: 14px;
            color: var(--on-surface-variant);
        }

        .body-md {
            font-size: 16px;
        }

        /* ===== BUTTONS ===== */
        .btn-primary {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: 8px;
            padding: 10px 20px;
            background: var(--primary);
            color: var(--on-primary);
            border: none;
            border-radius: var(--radius-md);
            font-family: var(--font-main);
            font-size: 14px;
            font-weight: 500;
            cursor: pointer;
            transition: all 0.2s ease;
            box-shadow: var(--shadow-sm);
        }

        .btn-primary:hover {
            background: #25543d;
            box-shadow: var(--shadow-md);
            transform: translateY(-1px);
        }

        /* ===== CARDS & WIDGETS ===== */
        .card {
            background: var(--surface-bright);
            border-radius: var(--radius-xl);
            border: 1px solid var(--outline-variant);
            box-shadow: var(--shadow-sm);
            padding: var(--space-4);
            transition: all 0.2s ease;
        }

        .card:hover {
            box-shadow: var(--shadow-hover);
            border-color: var(--primary-fixed-dim);
            transform: translateY(-2px);
        }

        .iot-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(280px, 1fr));
            gap: var(--space-4);
            margin-bottom: var(--space-5);
        }

        .iot-card {
            background: var(--surface-bright);
            border: 1px solid var(--outline-variant);
            border-radius: var(--radius-xl);
            padding: var(--space-4);
            box-shadow: var(--shadow-sm);
            transition: all 0.2s ease;
            display: flex;
            flex-direction: column;
            position: relative;
            overflow: hidden;
        }

        .iot-card:hover {
            transform: translateY(-4px);
            box-shadow: var(--shadow-hover);
            border-color: var(--primary-fixed-dim);
        }

        .iot-header {
            display: flex;
            align-items: center;
            justify-content: space-between;
            margin-bottom: var(--space-3);
        }

        .iot-title {
            display: flex;
            align-items: center;
            gap: 10px;
            font-weight: 600;
            color: var(--on-surface);
            font-size: 16px;
        }

        .iot-title svg {
            width: 20px;
            height: 20px;
            color: var(--primary);
        }

        .iot-status {
            display: inline-flex;
            align-items: center;
            gap: 6px;
            font-size: 12px;
            font-family: var(--font-mono);
            font-weight: 600;
            padding: 4px 10px;
            border-radius: 999px;
            background: var(--surface-container);
        }

        .status-dot {
            width: 8px;
            height: 8px;
            border-radius: 50%;
        }

        .status-online {
            color: var(--success);
            background: var(--success-container);
        }
        .status-online .status-dot {
            background: var(--success);
            box-shadow: 0 0 8px var(--success);
        }

        .status-offline {
            color: var(--on-surface-variant);
            background: var(--surface-container-low);
        }
        .status-offline .status-dot {
            background: var(--outline);
        }

        .sensor-value {
            font-size: 48px;
            font-weight: 700;
            line-height: 1;
            color: var(--on-surface);
            font-family: var(--font-mono);
            margin-bottom: 8px;
            display: flex;
            align-items: baseline;
            gap: 4px;
        }

        .sensor-unit {
            font-size: 20px;
            color: var(--on-surface-variant);
            font-weight: 500;
        }

        .sensor-info {
            font-size: 14px;
            color: var(--on-surface-variant);
            margin-top: auto;
        }

        /* ===== SERVO UI ===== */
        .servo-slider {
            width: 100%;
            appearance: none;
            height: 8px;
            border-radius: 999px;
            background: var(--surface-container);
            outline: none;
            margin: var(--space-2) 0;
        }

        .servo-slider::-webkit-slider-thumb {
            appearance: none;
            width: 24px;
            height: 24px;
            border-radius: 50%;
            background: var(--primary);
            cursor: pointer;
            border: 3px solid var(--surface-bright);
            box-shadow: var(--shadow-md);
            transition: transform 0.1s;
        }
        .servo-slider::-webkit-slider-thumb:hover {
            transform: scale(1.1);
        }

        /* ===== FORMS ===== */
        .form-group {
            margin-bottom: var(--space-3);
        }
        
        .lcd-input {
            width: 100%;
            padding: 12px 16px;
            font-family: var(--font-main);
            font-size: 15px;
            color: var(--on-surface);
            background: var(--surface-container-low);
            border: 1px solid var(--outline-variant);
            border-radius: var(--radius-md);
            outline: none;
            transition: all 0.2s ease;
            margin-bottom: var(--space-2);
        }

        .lcd-input:focus {
            background: var(--surface-bright);
            border-color: var(--primary);
            box-shadow: 0 0 0 3px var(--primary-fixed);
        }

        /* ===== DATA TABLE ===== */
        .data-table-container {
            overflow-x: auto;
        }
        
        .data-table {
            width: 100%;
            border-collapse: collapse;
            text-align: left;
        }

        .table-header {
            padding: 16px var(--space-3);
            font-family: var(--font-mono);
            font-size: 12px;
            font-weight: 600;
            color: var(--on-surface-variant);
            text-transform: uppercase;
            letter-spacing: 0.05em;
            border-bottom: 2px solid var(--surface-container);
        }

        .table-cell {
            padding: 16px var(--space-3);
            border-bottom: 1px solid var(--surface-container);
            color: var(--on-surface);
            font-size: 15px;
        }

        .data-table tbody tr:hover {
            background: var(--surface-container-low);
        }

        .data-table tbody tr:last-child .table-cell {
            border-bottom: none;
        }

        /* ===== UTILITIES ===== */
        .d-flex { display: flex; }
        .align-items-center { align-items: center; }
        .justify-content-between { justify-content: space-between; }
        .gap-2 { gap: 8px; }
        .gap-3 { gap: 12px; }
        .mb-4 { margin-bottom: var(--space-4); }

        /* ===== MOBILE RESPONSIVE ===== */
        @media (max-width: 768px) {
            .top-navbar {
                padding: 0 var(--space-2);
            }
            .navbar-logo-text {
                display: none;
            }
            .navbar-nav {
                gap: var(--space-1);
            }
            .nav-link span {
                display: none;
            }
            .nav-link {
                padding: 8px;
            }
            .logout-btn span {
                display: none;
            }
            .logout-btn {
                padding: 8px;
            }
            .iot-grid {
                grid-template-columns: 1fr;
            }
        }
    </style>

    @stack('styles')
</head>

<body>
    <div class="app-layout">
        <nav class="top-navbar">
            <a href="/dashboard" class="navbar-brand">
                <div class="navbar-logo-icon">DA</div>
                <span class="navbar-logo-text">Dashboard Ali</span>
            </a>
            
            <ul class="navbar-nav">
                <li>
                    <a href="/dashboard" class="nav-link" data-match="/dashboard">
                        <i data-lucide="layout-dashboard" class="nav-icon"></i>
                        <span>Dashboard</span>
                    </a>
                </li>
                <li>
                    <a href="/device" class="nav-link" data-match="/device">
                        <i data-lucide="cpu" class="nav-icon"></i>
                        <span>Device</span>
                    </a>
                </li>
                <li>
                    <a href="/sensor" class="nav-link" data-match="/sensor">
                        <i data-lucide="activity" class="nav-icon"></i>
                        <span>Sensor</span>
                    </a>
                </li>
            </ul>
            
            <div class="navbar-actions">
                <form action="/logout" method="POST" style="margin: 0;">
                    @csrf
                    <button type="submit" class="logout-btn">
                        <i data-lucide="log-out" class="nav-icon"></i>
                        <span>Logout</span>
                    </button>
                </form>
            </div>
        </nav>

        <main class="main-content">
            @yield('content')
        </main>
    </div>

    <script>
        // Initialize Lucide Icons
        lucide.createIcons();

        // Active Link Matcher
        document.addEventListener('DOMContentLoaded', () => {
            const currentPath = window.location.pathname;
            const navLinks = document.querySelectorAll('.nav-link');
            navLinks.forEach(link => {
                const matchPath = link.getAttribute('data-match');
                if (matchPath && currentPath.startsWith(matchPath)) {
                    link.classList.add('active');
                }
            });
        });
    </script>

    @stack('scripts')
</body>

</html>
