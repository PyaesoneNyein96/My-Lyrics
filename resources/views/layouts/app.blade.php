<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>My Lyrics – Dashboard</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    <link href="https://cdn.quilljs.com/1.3.7/quill.snow.css" rel="stylesheet">
</head>
<body>
    <nav class="app-navbar">
        <a class="app-brand" href="{{ route('lyrics.index') }}"><span aria-hidden="true">♫</span> My Lyrics</a>
        <div class="ml-auto flex items-center gap-2">
            <button class="app-button app-button-muted !p-2" id="themeToggle" type="button" aria-label="Enable night mode" aria-pressed="false"><span aria-hidden="true">◐</span></button>
            <button class="app-button app-button-outline !p-2 lg:hidden" id="sidebarToggle" type="button" aria-label="Toggle navigation" aria-controls="sidebar" aria-expanded="false"><span aria-hidden="true">☰</span></button>
        </div>
    </nav>

    <aside id="sidebar" class="app-sidebar">
        <nav class="py-3">
            <a class="app-sidebar-link {{ request()->routeIs('lyrics.index') ? 'active' : '' }}" href="{{ route('lyrics.index') }}"><span>⌂</span> Dashboard</a>
            <a class="app-sidebar-link {{ request()->routeIs('lyrics.create') ? 'active' : '' }}" href="{{ route('lyrics.create') }}"><span>＋</span> Add Lyric (text)</a>
            <a class="app-sidebar-link {{ request()->routeIs('artists.*') ? 'active' : '' }}" href="{{ route('artists.index') }}"><span>♧</span> Artists</a>
            <a class="app-sidebar-link {{ request()->routeIs('albums.*') ? 'active' : '' }}" href="{{ route('albums.index') }}"><span>◉</span> Albums</a>
        </nav>
        <div class="mt-auto border-t px-4 py-4" style="border-color: var(--app-border)">
            <form action="{{ route('dashboard.logout') }}" method="POST" class="mb-3">
                @csrf
                <button type="submit" class="app-button app-button-danger-outline w-full">Log out</button>
            </form>
            <p class="text-center text-xs" style="color: var(--app-muted)">My Lyrics v1.0</p>
        </div>
    </aside>

    <div class="app-backdrop" id="sidebarBackdrop"></div>
    <main class="app-main" id="mainContent">
        @if (session('success'))
            <div class="app-alert app-alert-success" role="alert"><span>{{ session('success') }}</span><button class="text-lg leading-none" type="button" aria-label="Dismiss notification" onclick="this.parentElement.remove()">×</button></div>
        @endif
        @if (session('error'))
            <div class="app-alert app-alert-error" role="alert"><span>{{ session('error') }}</span><button class="text-lg leading-none" type="button" aria-label="Dismiss notification" onclick="this.parentElement.remove()">×</button></div>
        @endif
        @yield('content')
    </main>

    <script src="https://cdn.quilljs.com/1.3.7/quill.js"></script>
    <script>
        const sidebar = document.getElementById('sidebar');
        const toggleBtn = document.getElementById('sidebarToggle');
        const backdrop = document.getElementById('sidebarBackdrop');
        const mainContent = document.getElementById('mainContent');
        const themeToggle = document.getElementById('themeToggle');
        const closeSidebar = () => { sidebar.classList.remove('!translate-x-0'); backdrop.classList.remove('show'); toggleBtn?.setAttribute('aria-expanded', 'false'); };
        const openSidebar = () => { sidebar.classList.add('!translate-x-0'); backdrop.classList.add('show'); toggleBtn?.setAttribute('aria-expanded', 'true'); };
        toggleBtn?.addEventListener('click', () => sidebar.classList.contains('!translate-x-0') ? closeSidebar() : openSidebar());
        backdrop.addEventListener('click', closeSidebar);
        function setTheme(theme) {
            const dark = theme === 'dark';
            document.documentElement.dataset.theme = theme;
            themeToggle?.setAttribute('aria-pressed', String(dark));
            themeToggle?.setAttribute('aria-label', dark ? 'Enable light mode' : 'Enable night mode');
            const themeIcon = themeToggle?.querySelector('span');
            if (themeIcon) themeIcon.textContent = dark ? '☀' : '◐';
            localStorage.setItem('theme', theme);
        }
        setTheme(localStorage.getItem('theme') || (window.matchMedia('(prefers-color-scheme: dark)').matches ? 'dark' : 'light'));
        themeToggle?.addEventListener('click', () => setTheme(document.documentElement.dataset.theme === 'dark' ? 'light' : 'dark'));
    </script>
    @yield('scripts')
</body>
</html>
