<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'Sistem Presensi RFID IoT') - Teknik Komputer</title>

    <!-- Fonts: Plus Jakarta Sans & JetBrains Mono -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=JetBrains+Mono:wght@400;500;600&family=Plus+Jakarta+Sans:wght@400;500;600;700&display=swap" rel="stylesheet">

    <!-- Bootstrap 5.3.3 CSS & Icons -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">

    <style>
        :root {
            --bg-canvas: #f4f7fb;
            --bg-surface: #ffffff;
            --bg-sidebar: #0f172a;
            --border-subtle: rgba(15, 23, 42, 0.08);
            --border-strong: rgba(15, 23, 42, 0.14);
            --text-main: #0f172a;
            --text-muted: #64748b;
            --accent: #2563eb;
            --accent-hover: #1d4ed8;
            --accent-soft: rgba(37, 99, 235, 0.1);
            --emerald: #10b981;
            --emerald-soft: rgba(16, 185, 129, 0.12);
            --amber: #f59e0b;
            --amber-soft: rgba(245, 158, 11, 0.12);
            --rose: #ef4444;
            --rose-soft: rgba(239, 68, 68, 0.1);
            --radius-card: 16px;
            --radius-control: 10px;
            --shadow-card: 0 1px 2px rgba(15, 23, 42, 0.04), 0 8px 24px -12px rgba(15, 23, 42, 0.08);
            --shadow-elevated: 0 10px 30px -10px rgba(15, 23, 42, 0.12);
        }

        html {
            -webkit-font-smoothing: antialiased;
            -moz-osx-font-smoothing: grayscale;
        }

        body {
            background-color: var(--bg-canvas);
            color: var(--text-main);
            font-family: 'Plus Jakarta Sans', -apple-system, BlinkMacSystemFont, "Segoe UI", Roboto, sans-serif;
            line-height: 1.55;
        }

        h1, h2, h3, h4, h5, h6 {
            letter-spacing: -0.02em;
            text-wrap: balance;
        }

        .font-mono, code {
            font-family: 'JetBrains Mono', ui-monospace, SFMono-Regular, Menlo, monospace;
            font-variant-numeric: tabular-nums;
        }

        .tabular-nums {
            font-variant-numeric: tabular-nums;
        }

        /* Layout Shell */
        .app-shell {
            display: flex;
            min-height: 100vh;
        }

        /* Sidebar */
        .app-sidebar {
            width: 264px;
            flex-shrink: 0;
            --bs-offcanvas-width: 264px;
            --bs-offcanvas-bg: var(--bg-sidebar);
            --bs-offcanvas-color: #cbd5e1;
            background-color: var(--bg-sidebar) !important;
            color: #cbd5e1;
            display: flex;
            flex-direction: column;
            border-right: 1px solid rgba(255, 255, 255, 0.06);
        }

        @media (min-width: 992px) {
            .app-sidebar,
            .app-sidebar.offcanvas-lg {
                position: sticky;
                top: 0;
                height: 100vh;
                overflow-y: auto;
                background-color: var(--bg-sidebar) !important;
            }
        }

        .sidebar-brand {
            padding: 1.35rem 1.25rem;
            border-bottom: 1px solid rgba(255, 255, 255, 0.07);
        }

        .sidebar-subtitle {
            color: #94a3b8;
            font-size: 0.75rem;
        }

        .brand-mark {
            width: 40px;
            height: 40px;
            border-radius: 11px;
            background: linear-gradient(135deg, #3b82f6, #1d4ed8);
            display: grid;
            place-items: center;
            color: #ffffff;
            box-shadow: 0 6px 16px -4px rgba(37, 99, 235, 0.55);
        }

        .sidebar-nav {
            padding: 1rem 0.75rem;
            flex-grow: 1;
        }

        .sidebar-section-label {
            font-size: 0.7rem;
            font-weight: 600;
            letter-spacing: 0.06em;
            text-transform: uppercase;
            color: #94a3b8;
            padding: 0.5rem 0.75rem 0.35rem;
        }

        .app-sidebar .nav-link {
            color: #cbd5e1;
            padding: 0.65rem 0.9rem;
            border-radius: var(--radius-control);
            margin-bottom: 0.25rem;
            display: flex;
            align-items: center;
            justify-content: space-between;
            font-size: 0.9rem;
            font-weight: 500;
            transition-property: background-color, color, transform;
            transition-duration: 150ms;
            transition-timing-function: ease-out;
        }

        .app-sidebar .nav-link-inner {
            display: flex;
            align-items: center;
            gap: 0.75rem;
        }

        .app-sidebar .nav-link i {
            font-size: 1.05rem;
            opacity: 0.85;
        }

        .app-sidebar .nav-link:hover,
        .app-sidebar .nav-link:focus-visible {
            color: #ffffff;
            background-color: rgba(255, 255, 255, 0.1);
        }

        .app-sidebar .nav-link.active,
        .app-sidebar .nav-link.active:hover,
        .app-sidebar .nav-link.active:focus-visible {
            color: #ffffff;
            background-color: var(--accent);
            box-shadow: 0 4px 14px -4px rgba(37, 99, 235, 0.6);
        }

        .app-sidebar .nav-link.active i {
            opacity: 1;
        }

        .sidebar-footer {
            padding: 1rem 1.25rem;
            border-top: 1px solid rgba(255, 255, 255, 0.07);
            background-color: rgba(2, 6, 23, 0.45);
            font-size: 0.8rem;
            color: #94a3b8;
        }

        /* Main Area & Sticky Topbar */
        .app-main {
            flex-grow: 1;
            min-width: 0;
            display: flex;
            flex-direction: column;
        }

        .app-topbar {
            position: sticky;
            top: 0;
            z-index: 1020;
            background-color: rgba(244, 247, 251, 0.85);
            backdrop-filter: blur(10px);
            -webkit-backdrop-filter: blur(10px);
            border-bottom: 1px solid var(--border-subtle);
            padding: 0.85rem 1.5rem;
        }

        .app-content {
            padding: 1.5rem;
            max-width: 1440px;
            width: 100%;
            margin: 0 auto;
        }

        /* Cards & Concentric Geometry */
        .card {
            background-color: var(--bg-surface);
            border: 1px solid var(--border-subtle);
            border-radius: var(--radius-card);
            box-shadow: var(--shadow-card);
        }

        .card-header {
            background-color: transparent;
            border-bottom: 1px solid var(--border-subtle);
            padding: 1.1rem 1.35rem;
        }

        .card-body {
            padding: 1.35rem;
        }

        /* Telemetry Hero Card */
        .hero-telemetry {
            background: radial-gradient(circle at top right, rgba(37, 99, 235, 0.28), transparent 45%),
                        linear-gradient(135deg, #0f172a 0%, #172554 100%);
            color: #ffffff;
            border: 1px solid rgba(255, 255, 255, 0.08);
            border-radius: 18px;
            box-shadow: 0 18px 40px -18px rgba(15, 23, 42, 0.55);
        }

        .hero-glass-box {
            background: rgba(255, 255, 255, 0.08);
            border: 1px solid rgba(255, 255, 255, 0.14);
            backdrop-filter: blur(8px);
            border-radius: 12px;
        }

        /* Tactile Buttons & Soft Variants */
        .btn {
            border-radius: var(--radius-control);
            font-weight: 600;
            font-size: 0.875rem;
            padding: 0.5rem 1rem;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: 0.45rem;
            transition-property: background-color, border-color, color, box-shadow, transform;
            transition-duration: 150ms;
            transition-timing-function: ease-out;
        }

        .btn:active {
            transform: scale(0.97);
        }

        .btn-sm {
            padding: 0.4rem 0.78rem;
            font-size: 0.8125rem;
            border-radius: 8px;
        }

        .btn-icon {
            width: 36px;
            height: 36px;
            padding: 0;
            border-radius: 9px;
        }

        .btn-primary {
            --bs-btn-color: #ffffff;
            --bs-btn-bg: var(--accent);
            --bs-btn-border-color: var(--accent);
            --bs-btn-hover-color: #ffffff;
            --bs-btn-hover-bg: var(--accent-hover);
            --bs-btn-hover-border-color: var(--accent-hover);
            --bs-btn-active-color: #ffffff;
            --bs-btn-active-bg: #1e40af;
            --bs-btn-active-border-color: #1e40af;
            --bs-btn-focus-shadow-rgb: 37, 99, 235;
        }

        .btn-soft-success {
            --bs-btn-color: #047857;
            --bs-btn-bg: var(--emerald-soft);
            --bs-btn-border-color: rgba(16, 185, 129, 0.22);
            --bs-btn-hover-color: #ffffff;
            --bs-btn-hover-bg: #10b981;
            --bs-btn-hover-border-color: #10b981;
            --bs-btn-active-color: #ffffff;
            --bs-btn-active-bg: #059669;
            --bs-btn-active-border-color: #059669;
            --bs-btn-focus-shadow-rgb: 16, 185, 129;
        }

        .btn-soft-danger {
            --bs-btn-color: #b91c1c;
            --bs-btn-bg: var(--rose-soft);
            --bs-btn-border-color: rgba(239, 68, 68, 0.22);
            --bs-btn-hover-color: #ffffff;
            --bs-btn-hover-bg: #ef4444;
            --bs-btn-hover-border-color: #ef4444;
            --bs-btn-active-color: #ffffff;
            --bs-btn-active-bg: #dc2626;
            --bs-btn-active-border-color: #dc2626;
            --bs-btn-focus-shadow-rgb: 239, 68, 68;
        }

        .btn-soft-primary {
            --bs-btn-color: #1d4ed8;
            --bs-btn-bg: var(--accent-soft);
            --bs-btn-border-color: rgba(37, 99, 235, 0.2);
            --bs-btn-hover-color: #ffffff;
            --bs-btn-hover-bg: var(--accent);
            --bs-btn-hover-border-color: var(--accent);
            --bs-btn-active-color: #ffffff;
            --bs-btn-active-bg: var(--accent-hover);
            --bs-btn-active-border-color: var(--accent-hover);
            --bs-btn-focus-shadow-rgb: 37, 99, 235;
        }

        .btn-soft-neutral {
            --bs-btn-color: #334155;
            --bs-btn-bg: #f1f5f9;
            --bs-btn-border-color: rgba(15, 23, 42, 0.1);
            --bs-btn-hover-color: #0f172a;
            --bs-btn-hover-bg: #e2e8f0;
            --bs-btn-hover-border-color: rgba(15, 23, 42, 0.16);
            --bs-btn-active-color: #0f172a;
            --bs-btn-active-bg: #cbd5e1;
            --bs-btn-active-border-color: rgba(15, 23, 42, 0.2);
            --bs-btn-focus-shadow-rgb: 100, 116, 139;
        }

        /* Soft Badges */
        .badge-soft {
            display: inline-flex;
            align-items: center;
            gap: 0.35rem;
            padding: 0.35rem 0.68rem;
            border-radius: 999px;
            font-size: 0.75rem;
            font-weight: 600;
            line-height: 1;
            transition-property: background-color, color, border-color;
            transition-duration: 150ms;
            transition-timing-function: ease-out;
        }
        .badge-soft-success { background-color: var(--emerald-soft); color: #047857; }
        .badge-soft-warning { background-color: var(--amber-soft); color: #b45309; }
        .badge-soft-danger  { background-color: var(--rose-soft); color: #b91c1c; }
        .badge-soft-primary { background-color: var(--accent-soft); color: #1d4ed8; }
        .badge-soft-neutral { background-color: #f1f5f9; color: #475569; border: 1px solid rgba(15, 23, 42, 0.06); }
        a.badge-soft-success:hover { background-color: rgba(16, 185, 129, 0.2); color: #065f46; }
        a.badge-soft-neutral:hover { background-color: #e2e8f0; color: #0f172a; }

        /* Stat Icon Containers */
        .stat-icon {
            width: 48px;
            height: 48px;
            border-radius: 12px;
            display: grid;
            place-items: center;
            font-size: 1.35rem;
            flex-shrink: 0;
        }

        /* Student Initials Avatar */
        .avatar-initials {
            width: 36px;
            height: 36px;
            border-radius: 10px;
            background-color: #eff6ff;
            color: #1d4ed8;
            border: 1px solid rgba(37, 99, 235, 0.14);
            font-weight: 700;
            font-size: 0.78rem;
            display: grid;
            place-items: center;
            flex-shrink: 0;
        }

        /* Modern Tables */
        .table-modern {
            margin-bottom: 0;
        }
        .table-modern thead th {
            background-color: #f8fafc;
            color: #64748b;
            font-size: 0.74rem;
            font-weight: 600;
            text-transform: uppercase;
            letter-spacing: 0.05em;
            padding: 0.85rem 1rem;
            border-bottom: 1px solid var(--border-subtle);
            white-space: nowrap;
        }
        .table-modern tbody td {
            padding: 0.95rem 1rem;
            border-bottom: 1px solid rgba(15, 23, 42, 0.05);
            vertical-align: middle;
            transition-property: background-color;
            transition-duration: 120ms;
            transition-timing-function: ease-out;
        }
        .table-modern tbody tr:hover td {
            background-color: #f8fafc;
        }
        .table-modern tbody tr:last-child td {
            border-bottom: 0;
        }
        .table-row-active,
        .table-modern tbody tr.table-row-active td {
            background-color: rgba(16, 185, 129, 0.05);
        }

        /* Form Controls & Modals */
        .form-control, .form-select {
            border-radius: var(--radius-control);
            border-color: var(--border-strong);
            padding: 0.55rem 0.85rem;
            font-size: 0.9rem;
            transition-property: border-color, box-shadow;
            transition-duration: 150ms;
        }
        .form-control:focus, .form-select:focus {
            border-color: var(--accent);
            box-shadow: 0 0 0 3px rgba(37, 99, 235, 0.15);
        }

        .modal-content {
            border: 1px solid var(--border-subtle);
            border-radius: 18px;
            box-shadow: var(--shadow-elevated);
        }
        .modal-header {
            border-bottom: 1px solid var(--border-subtle);
            padding: 1.2rem 1.4rem;
        }
        .modal-body {
            padding: 1.4rem;
        }
        .modal-footer {
            border-top: 1px solid var(--border-subtle);
            padding: 1rem 1.4rem;
        }

        /* Live Pulse & Animations */
        .live-dot {
            display: inline-block;
            width: 8px;
            height: 8px;
            border-radius: 50%;
            background-color: var(--emerald);
            box-shadow: 0 0 0 0 rgba(16, 185, 129, 0.7);
            animation: livePulse 1.8s infinite;
        }
        .live-dot-white {
            background-color: #ffffff;
            box-shadow: 0 0 0 0 rgba(255, 255, 255, 0.75);
        }
        @keyframes livePulse {
            0% { transform: scale(0.95); box-shadow: 0 0 0 0 rgba(16, 185, 129, 0.65); }
            70% { transform: scale(1.1); box-shadow: 0 0 0 7px rgba(16, 185, 129, 0); }
            100% { transform: scale(0.95); box-shadow: 0 0 0 0 rgba(16, 185, 129, 0); }
        }

        .icon-spin {
            display: inline-block;
            animation: spin360 2.4s linear infinite;
        }
        @keyframes spin360 {
            from { transform: rotate(0deg); }
            to { transform: rotate(360deg); }
        }

        @keyframes rowSlideIn {
            from { opacity: 0; transform: translateY(-6px); background-color: rgba(16, 185, 129, 0.16); }
            to { opacity: 1; transform: translateY(0); background-color: transparent; }
        }
        .row-enter {
            animation: rowSlideIn 700ms ease-out;
        }

        @media (prefers-reduced-motion: reduce) {
            .live-dot, .icon-spin, .row-enter { animation: none; }
            .btn:active { transform: none; }
        }
    </style>
    @stack('styles')
</head>
<body>
    <div class="app-shell">
        <!-- Desktop Sidebar & Mobile Offcanvas -->
        <aside class="offcanvas-lg offcanvas-start app-sidebar" tabindex="-1" id="sidebarOffcanvas" aria-labelledby="sidebarOffcanvasLabel">
            <div class="sidebar-brand d-flex align-items-center justify-content-between">
                <a href="{{ route('dashboard') }}" class="d-flex align-items-center gap-3 text-decoration-none">
                    <div class="brand-mark">
                        <i class="bi bi-broadcast fs-5"></i>
                    </div>
                    <div>
                        <div class="text-white fw-bold lh-sm" id="sidebarOffcanvasLabel">Presensi IoT</div>
                        <div class="sidebar-subtitle">Prodi Teknik Komputer</div>
                    </div>
                </a>
                <button type="button" class="btn-close btn-close-white d-lg-none" data-bs-dismiss="offcanvas" data-bs-target="#sidebarOffcanvas" aria-label="Tutup menu"></button>
            </div>

            <nav class="sidebar-nav" aria-label="Navigasi Utama">
                <div class="sidebar-section-label">Menu Utama</div>
                <ul class="nav flex-column mb-3">
                    <li class="nav-item">
                        <a class="nav-link {{ request()->routeIs('dashboard') ? 'active' : '' }}" href="{{ route('dashboard') }}">
                            <span class="nav-link-inner"><i class="bi bi-grid-1x2"></i> Dashboard</span>
                        </a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link {{ request()->routeIs('courses.*') ? 'active' : '' }}" href="{{ route('courses.index') }}">
                            <span class="nav-link-inner"><i class="bi bi-book"></i> Mata Kuliah & Sesi</span>
                        </a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link {{ request()->routeIs('students.*') ? 'active' : '' }}" href="{{ route('students.index') }}">
                            <span class="nav-link-inner"><i class="bi bi-people"></i> Mahasiswa & RFID</span>
                        </a>
                    </li>
                </ul>

                <div class="sidebar-section-label">Pemantauan</div>
                <ul class="nav flex-column">
                    <li class="nav-item">
                        <a class="nav-link {{ request()->routeIs('attendance.live') ? 'active' : '' }}" href="{{ route('attendance.live') }}">
                            <span class="nav-link-inner"><i class="bi bi-activity"></i> Live Monitor Tap</span>
                            @if(!empty($globalActiveCourse))
                                <span class="live-dot {{ request()->routeIs('attendance.live') ? 'live-dot-white' : '' }}" title="Sesi Aktif"></span>
                            @endif
                        </a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link {{ request()->routeIs('attendance.history') ? 'active' : '' }}" href="{{ route('attendance.history') }}">
                            <span class="nav-link-inner"><i class="bi bi-calendar-check"></i> Rekap Presensi</span>
                        </a>
                    </li>
                </ul>
            </nav>

            <div class="sidebar-footer">
                <div class="d-flex align-items-center justify-content-between mb-2">
                    <span><i class="bi bi-hdd-network me-1"></i> MQTT Broker</span>
                    <span class="badge bg-secondary bg-opacity-25 text-light fw-normal font-mono">HiveMQ</span>
                </div>
                <div class="d-flex align-items-center justify-content-between">
                    <span><i class="bi bi-cpu me-1"></i> Reader Status</span>
                    @if(!empty($globalActiveCourse))
                        <span class="text-success fw-semibold d-inline-flex align-items-center gap-1">
                            <span class="live-dot" style="width: 6px; height: 6px;"></span> Siap Tap
                        </span>
                    @else
                        <span>Standby</span>
                    @endif
                </div>
            </div>
        </aside>

        <!-- Main Workspace -->
        <div class="app-main">
            <header class="app-topbar d-flex justify-content-between align-items-center gap-3">
                <div class="d-flex align-items-center gap-2 min-w-0">
                    <button class="btn btn-soft-neutral btn-icon d-lg-none" type="button" data-bs-toggle="offcanvas" data-bs-target="#sidebarOffcanvas" aria-controls="sidebarOffcanvas" aria-label="Buka menu navigasi">
                        <i class="bi bi-list fs-5"></i>
                    </button>
                    <div class="min-w-0">
                        <h1 class="h5 mb-0 fw-bold text-truncate">@yield('header_title', 'Dashboard')</h1>
                    </div>
                </div>

                <div class="d-flex align-items-center gap-2 flex-shrink-0">
                    @if(!empty($globalActiveCourse))
                        <a href="{{ route('attendance.live') }}" class="badge-soft badge-soft-success text-decoration-none py-2 px-3 d-none d-sm-inline-flex">
                            <span class="live-dot"></span>
                            <span>Sesi Aktif: {{ $globalActiveCourse->code }}</span>
                        </a>
                    @else
                        <a href="{{ route('courses.index') }}" class="badge-soft badge-soft-neutral text-decoration-none py-2 px-3 d-none d-sm-inline-flex">
                            <i class="bi bi-lock"></i>
                            <span>RFID Terkunci</span>
                        </a>
                    @endif

                    <span class="badge-soft badge-soft-neutral py-2 px-3 d-none d-md-inline-flex">
                        <i class="bi bi-calendar3"></i>
                        <span>{{ \Carbon\Carbon::now()->locale('id')->translatedFormat('d M Y') }}</span>
                    </span>
                </div>
            </header>

            <main class="app-content">
                @if(session('success'))
                    <div class="alert alert-success border-0 shadow-sm rounded-3 d-flex align-items-center gap-2 alert-dismissible fade show mb-4" role="alert">
                        <i class="bi bi-check-circle-fill fs-5 flex-shrink-0"></i>
                        <div>{{ session('success') }}</div>
                        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Tutup"></button>
                    </div>
                @endif

                @if(session('error'))
                    <div class="alert alert-danger border-0 shadow-sm rounded-3 d-flex align-items-center gap-2 alert-dismissible fade show mb-4" role="alert">
                        <i class="bi bi-exclamation-triangle-fill fs-5 flex-shrink-0"></i>
                        <div>{{ session('error') }}</div>
                        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Tutup"></button>
                    </div>
                @endif

                @if($errors->any())
                    <div class="alert alert-danger border-0 shadow-sm rounded-3 alert-dismissible fade show mb-4" role="alert">
                        <div class="d-flex align-items-start gap-2">
                            <i class="bi bi-exclamation-circle-fill fs-5 mt-1 flex-shrink-0"></i>
                            <ul class="mb-0 ps-3">
                                @foreach($errors->all() as $err)
                                    <li>{{ $err }}</li>
                                @endforeach
                            </ul>
                        </div>
                        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Tutup"></button>
                    </div>
                @endif

                @yield('content')
            </main>
        </div>
    </div>

    @stack('modals')

    <!-- Bootstrap 5.3.3 JS Bundle -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
    @stack('scripts')
</body>
</html>
