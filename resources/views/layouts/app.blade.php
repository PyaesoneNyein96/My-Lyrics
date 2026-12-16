<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>My Lyrics – Dashboard</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css" rel="stylesheet">
    <link href="https://cdn.quilljs.com/1.3.7/quill.snow.css" rel="stylesheet">
    <style>
        :root {
            --primary: #6366f1;
            --primary-dark: #4f46e5;
            --primary-light: #e0e7ff;
            --bg: #f3f4f6;
            --surface: #ffffff;
            --text: #1f2937;
            --text-muted: #6b7280;
            --border: #e5e7eb;
            --shadow: rgba(0,0,0,0.08);
        }
        [data-theme="dark"] {
            --primary: #818cf8;
            --primary-dark: #a5b4fc;
            --primary-light: #25284a;
            --bg: #111827;
            --surface: #1f2937;
            --text: #f3f4f6;
            --text-muted: #9ca3af;
            --border: #374151;
            --shadow: rgba(0,0,0,0.28);
            --bs-body-color: #f3f4f6;
            --bs-body-bg: #111827;
            --bs-secondary-color: #9ca3af;
            --bs-secondary-bg: #374151;
            --bs-tertiary-bg: #1f2937;
            --bs-border-color: #374151;
        }
        * { box-sizing: border-box; }
        body {
            background: var(--bg);
            color: var(--text);
            font-family: 'Inter', -apple-system, BlinkMacSystemFont, 'Segoe UI', sans-serif;
            margin: 0;
            overflow-x: hidden;
        }
        .navbar {
            background: var(--surface);
            border-bottom: 1px solid var(--border);
            height: 64px;
            padding: 0 1rem;
            position: sticky;
            top: 0;
            z-index: 1000;
        }
        .navbar-brand {
            color: var(--primary-dark) !important;
            font-weight: 700;
            font-size: 1.25rem;
            display: flex;
            align-items: center;
            gap: 0.5rem;
        }
        .navbar-brand i { color: var(--primary); }
        #sidebar {
            width: 250px;
            background: var(--surface);
            border-right: 1px solid var(--border);
            position: fixed;
            top: 64px;
            bottom: 0;
            left: 0;
            overflow-y: auto;
            transition: transform 0.3s cubic-bezier(0.4, 0, 0.2, 1);
            z-index: 999;
            transform: translateX(0);
        }
        body.sidebar-collapsed #sidebar {
            transform: translateX(-100%);
        }
        .sidebar-header {
            background: var(--surface);
            padding: 1.25rem 1rem;
            border-bottom: 1px solid var(--border);
            text-align: center;
        }
        .sidebar-header .brand-name {
            color: var(--primary-dark);
            font-weight: 700;
            font-size: 1.2rem;
            text-decoration: none;
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 0.5rem;
        }
        .sidebar-header .brand-name i { color: var(--primary); font-size: 1.3rem; }
        .sidebar-nav { padding: 0.75rem 0; }
        .sidebar-nav .nav-link {
            color: var(--text-muted);
            padding: 0.75rem 1.25rem;
            display: flex;
            align-items: center;
            white-space: nowrap;
            border-left: 3px solid transparent;
            transition: all 0.2s;
        }
        .sidebar-nav .nav-link:hover {
            color: var(--primary-dark);
            background: var(--primary-light);
            border-left-color: var(--primary);
        }
        .sidebar-nav .nav-link.active {
            color: var(--primary-dark);
            background: var(--primary-light);
            border-left-color: var(--primary);
            font-weight: 500;
        }
        .sidebar-nav .nav-link i {
            width: 28px;
            text-align: center;
            font-size: 1.1rem;
        }
        .sidebar-footer {
            padding: 1rem 1.25rem;
            border-top: 1px solid var(--border);
            margin-top: auto;
        }
        .sidebar-footer small {
            color: var(--text-muted);
            font-size: 0.75rem;
            text-align: center;
            display: block;
        }
        .main-content {
            margin-left: 0;
            padding: 1.5rem;
            min-height: calc(100vh - 64px);
            transition: margin-left 0.3s cubic-bezier(0.4, 0, 0.2, 1);
        }
        .sidebar-toggle, .theme-toggle {
            width: 38px;
            height: 38px;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            padding: 0;
        }
        #sidebarToggle {
            width: 42px;
            height: 42px;
            border: 1px solid transparent;
            border-radius: 12px;
            background: var(--primary-light);
            color: var(--primary-dark);
            box-shadow: none;
        }
        #sidebarToggle i { font-size: 1.25rem; line-height: 1; }
        #sidebarToggle:hover, #sidebarToggle:focus-visible {
            background: var(--primary);
            border-color: var(--primary);
            color: #fff;
            box-shadow: 0 5px 12px rgba(99, 102, 241, 0.25);
        }
        #sidebarToggle:active { background: var(--primary-dark); }
        @media (min-width: 992px) {
            .main-content { margin-left: 250px; padding: 2rem 3rem; }
            body.sidebar-collapsed .main-content { margin-left: 0; }
        }
        #sidebarBackdrop {
            position: fixed;
            top: 0; left: 0; right: 0; bottom: 0;
            background: rgba(0,0,0,0.3);
            z-index: 998;
            opacity: 0;
            pointer-events: none;
            transition: opacity 0.3s;
        }
        #sidebarBackdrop.show {
            opacity: 1;
            pointer-events: auto;
        }
        .card {
            border: 1px solid var(--border);
            border-radius: 12px;
            box-shadow: 0 1px 3px var(--shadow);
            background: var(--surface);
        }
        .card-header {
            background: transparent;
            border-bottom: 1px solid var(--border);
            border-top-left-radius: 12px;
            border-top-right-radius: 12px;
            padding: 1rem 1.25rem;
        }
        .btn-primary {
            background: linear-gradient(135deg, var(--primary), var(--primary-dark));
            border: 1px solid transparent;
            color: #fff;
            box-shadow: 0 3px 8px rgba(79, 70, 229, 0.25);
        }
        .btn-primary:hover, .btn-primary:focus-visible { background: linear-gradient(135deg, var(--primary-dark), var(--primary)); color: #fff; }
        .btn {
            border-radius: 8px;
            font-weight: 600;
            letter-spacing: 0.01em;
            padding: 0.5rem 0.9rem;
            transition: transform 0.18s ease, box-shadow 0.18s ease, background-color 0.18s ease, border-color 0.18s ease;
        }
        .btn:hover { transform: translateY(-1px); }
        .btn:active { transform: translateY(0); }
        .btn:focus-visible { box-shadow: 0 0 0 0.22rem rgba(99, 102, 241, 0.25); }
        .btn-sm { border-radius: 7px; padding: 0.32rem 0.55rem; }
        .btn-secondary { background: #64748b; border-color: #64748b; }
        .btn-secondary:hover { background: #475569; border-color: #475569; }
        .btn-warning { background: #fbbf24; border-color: #fbbf24; color: #422006; }
        .btn-warning:hover { background: #f59e0b; border-color: #f59e0b; color: #422006; }
        .btn-danger { background: #e11d48; border-color: #e11d48; }
        .btn-danger:hover { background: #be123c; border-color: #be123c; }
        .btn-outline-secondary, .btn-outline-primary, .btn-outline-danger, .btn-outline-warning {
            border-width: 1.5px;
        }
        .btn-outline-primary { color: var(--primary-dark); border-color: var(--primary); background: transparent; }
        .btn-outline-primary:hover { background: var(--primary); border-color: var(--primary); color: #fff; }
        .btn-outline-secondary { color: var(--text-muted); border-color: var(--border); background: transparent; }
        .btn-outline-secondary:hover { background: var(--text-muted); border-color: var(--text-muted); color: #fff; }
        .btn-outline-danger { color: #e11d48; border-color: #fda4af; background: transparent; }
        .btn-outline-danger:hover { background: #e11d48; border-color: #e11d48; color: #fff; }
        .btn-outline-warning { color: #a16207; border-color: #fbbf24; background: transparent; }
        .btn-outline-warning:hover { background: #fbbf24; border-color: #fbbf24; color: #422006; }
        .table { border: none; }
        .table thead th {
            border: none;
            color: var(--text-muted);
            font-size: 0.75rem;
            text-transform: uppercase;
            letter-spacing: 0.05em;
            font-weight: 600;
            padding: 0.75rem 1rem;
        }
        .table tbody td {
            border: none;
            border-bottom: 1px solid var(--border);
            padding: 1rem;
            vertical-align: middle;
        }
        .table-hover tbody tr:hover { background: var(--primary-light); }
        .badge {
            font-weight: 500;
            padding: 0.45rem 0.75rem;
            border-radius: 6px;
        }
        .ql-container { border-radius: 8px; border: 1px solid var(--border); }
        .ql-toolbar.ql-snow { border: 1px solid var(--border); border-bottom: none; border-top-left-radius: 8px; border-top-right-radius: 8px; }
        .ql-snow + .ql-container.ql-snow { border-top: 1px solid var(--border); border-bottom-left-radius: 8px; border-bottom-right-radius: 8px; }
        .alert { border: none; border-radius: 10px; padding: 1rem 1.25rem; }
        .alert-success { background: #dcfce7; color: #166534; }
        .alert-danger { background: #fee2e2; color: #991b1b; }
        .text-muted { color: var(--text-muted) !important; }
        [data-theme="dark"] .table { --bs-table-bg: var(--surface); --bs-table-color: var(--text); --bs-table-border-color: var(--border); --bs-table-hover-bg: var(--primary-light); --bs-table-hover-color: var(--text); }
        [data-theme="dark"] .table-light { --bs-table-color: var(--text); --bs-table-bg: #293548; --bs-table-border-color: var(--border); }
        [data-theme="dark"] .text-dark { color: var(--text) !important; }
        [data-theme="dark"] .bg-light { background-color: #293548 !important; color: var(--text); }
        [data-theme="dark"] .form-control, [data-theme="dark"] .form-select, [data-theme="dark"] .ql-toolbar.ql-snow, [data-theme="dark"] .ql-container.ql-snow { background: var(--surface); color: var(--text); border-color: var(--border); }
        [data-theme="dark"] .form-control:focus, [data-theme="dark"] .form-select:focus { background: var(--surface); color: var(--text); }
        [data-theme="dark"] .form-control::placeholder { color: #9ca3af; }
        [data-theme="dark"] .form-select option { background: var(--surface); color: var(--text); }
        [data-theme="dark"] .form-text { color: var(--text-muted); }
        [data-theme="dark"] .btn-outline-secondary { color: #d1d5db; border-color: #64748b; }
        [data-theme="dark"] .btn-outline-secondary:hover { background: #64748b; border-color: #64748b; color: #fff; }
        [data-theme="dark"] .ql-editor.ql-blank::before { color: var(--text-muted); }
        [data-theme="dark"] .ql-snow .ql-picker { color: var(--text); }
        [data-theme="dark"] .ql-snow .ql-picker-options { background: var(--surface); border-color: var(--border); }
        [data-theme="dark"] .ql-snow .ql-stroke { stroke: var(--text); }
        [data-theme="dark"] .ql-snow .ql-fill { fill: var(--text); }
        [data-theme="dark"] .btn-close { filter: invert(1); }
    </style>
</head>
<body>
    <nav class="navbar navbar-expand-lg">
        <div class="container-fluid">
            <button class="btn btn-outline-primary sidebar-toggle me-2" id="sidebarToggle" type="button" aria-label="Toggle sidebar" aria-controls="sidebar" aria-expanded="true">
                <i class="bi bi-list"></i>
            </button>
            <a class="navbar-brand d-none d-lg-inline" href="{{ route('lyrics.index') }}">
                <i class="bi bi-music-note-beamed me-2"></i>My Lyrics
            </a>
            <a class="navbar-brand d-lg-none" href="{{ route('lyrics.index') }}">
                <i class="bi bi-music-note-beamed me-1"></i>My Lyrics
            </a>
            <div class="navbar-nav ms-auto">
                <button class="btn btn-outline-secondary theme-toggle ms-2" id="themeToggle" type="button" aria-label="Enable night mode" aria-pressed="false" title="Enable night mode">
                    <i class="bi bi-moon-stars"></i>
                </button>
            </div>
        </div>
    </nav>

    <div id="sidebar">
        <div class="sidebar-header">
            <a href="{{ route('lyrics.index') }}" class="brand-name">
                <i class="bi bi-music-note-beamed me-2"></i>My Lyrics
            </a>
        </div>
        <nav class="sidebar-nav">
            <ul class="nav flex-column">
                <li class="nav-item">
                    <a class="nav-link {{ request()->routeIs('lyrics.*') ? 'active' : '' }}" href="{{ route('lyrics.index') }}">
                        <i class="bi bi-house me-2"></i>Dashboard
                    </a>
                </li>
                <li class="nav-item">
                    <a class="nav-link {{ request()->routeIs('lyrics.create') ? 'active' : '' }}" href="{{ route('lyrics.create') }}">
                        <i class="bi bi-plus-lg me-2"></i>Add Lyric
                    </a>
                </li>
                <li class="nav-item">
                    <a class="nav-link {{ request()->routeIs('artists.*') ? 'active' : '' }}" href="{{ route('artists.index') }}">
                        <i class="bi bi-people me-2"></i>Artists
                    </a>
                </li>
                <li class="nav-item">
                    <a class="nav-link {{ request()->routeIs('albums.*') ? 'active' : '' }}" href="{{ route('albums.index') }}">
                        <i class="bi bi-disc me-2"></i>Albums
                    </a>
                </li>
            </ul>
        </nav>
        <div class="sidebar-footer">
            <small class="text-muted d-block text-center">My Lyrics v1.0</small>
        </div>
    </div>

    <main class="main-content">
        @if (session('success'))
            <div class="alert alert-success alert-dismissible fade show" role="alert">
                {{ session('success') }}
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>
        @endif
        @if (session('error'))
            <div class="alert alert-danger alert-dismissible fade show" role="alert">
                {{ session('error') }}
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>
        @endif

        @yield('content')
    </main>

    <div class="offcanvas-backdrop d-none" id="sidebarBackdrop" onclick="closeSidebar()"></div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
    <script src="https://cdn.quilljs.com/1.3.7/quill.js"></script>
    <script>
        const sidebar = document.getElementById('sidebar');
        const toggleBtn = document.getElementById('sidebarToggle');
        const backdrop = document.getElementById('sidebarBackdrop');
        const themeToggle = document.getElementById('themeToggle');
        const themeIcon = themeToggle?.querySelector('i');

        function openSidebar() {
            document.body.classList.remove('sidebar-collapsed');
            toggleBtn?.setAttribute('aria-expanded', 'true');
        }

        function closeSidebar() {
            document.body.classList.add('sidebar-collapsed');
            toggleBtn?.setAttribute('aria-expanded', 'false');
        }

        toggleBtn?.addEventListener('click', () => {
            const isOpen = !document.body.classList.contains('sidebar-collapsed');
            isOpen ? closeSidebar() : openSidebar();
        });

        // Keep content unobstructed on smaller screens until the user opens the sidebar.
        if (window.innerWidth < 992) {
            closeSidebar();
        }

        function setTheme(theme) {
            const isDark = theme === 'dark';
            document.documentElement.dataset.theme = theme;
            themeToggle?.setAttribute('aria-pressed', String(isDark));
            themeToggle?.setAttribute('aria-label', isDark ? 'Enable light mode' : 'Enable night mode');
            themeToggle?.setAttribute('title', isDark ? 'Enable light mode' : 'Enable night mode');
            themeIcon?.classList.toggle('bi-moon-stars', !isDark);
            themeIcon?.classList.toggle('bi-sun', isDark);
            localStorage.setItem('theme', theme);
        }

        const savedTheme = localStorage.getItem('theme');
        setTheme(savedTheme || (window.matchMedia('(prefers-color-scheme: dark)').matches ? 'dark' : 'light'));
        themeToggle?.addEventListener('click', () => setTheme(document.documentElement.dataset.theme === 'dark' ? 'light' : 'dark'));

    </script>

    @yield('scripts')
</body>
</html>
