<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', config('app.name', 'Courier Management'))</title>

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Geist:wght@300;400;500;600&family=Geist+Mono:wght@400;500&display=swap" rel="stylesheet">

    <style>
        *, *::before, *::after { box-sizing: border-box; margin: 0; padding: 0; }

        :root {
            --nav-bg:         #1c1b19;
            --nav-border:     rgba(255,255,255,0.07);
            --nav-text:       #c8c7c2;
            --nav-text-hover: #f0efe9;
            --nav-active-bg:  rgba(255,255,255,0.08);
            --nav-height:     58px;
            --page-bg:        #f0efe9;
            --card-bg:        #ffffff;
            --muted-bg:       #f7f6f2;
            --border:         #e6e5df;
            --border-strong:  #d0cfc9;
            --text-primary:   #111110;
            --text-secondary: #6b6a65;
            --text-muted:     #b0aea8;
            --font:           'Geist', system-ui, sans-serif;
            --font-mono:      'Geist Mono', monospace;
            --radius-sm:      8px;
            --radius-md:      12px;
            --radius-lg:      18px;
            --shadow-sm:      0 1px 2px rgba(0,0,0,0.04), 0 2px 8px rgba(0,0,0,0.04);
            --shadow-md:      0 4px 16px rgba(0,0,0,0.08), 0 1px 3px rgba(0,0,0,0.04);
        }

        html, body {
            font-family: var(--font);
            background: var(--page-bg);
            min-height: 100vh;
            color: var(--text-primary);
            -webkit-font-smoothing: antialiased;
        }

        .app-shell { min-height: 100vh; display: flex; flex-direction: column; }

        /* ── Navbar ── */
        .app-nav {
            position: sticky; top: 0; z-index: 200;
            width: 100%; height: var(--nav-height);
            background: var(--nav-bg);
            border-bottom: 1px solid var(--nav-border);
            display: flex; align-items: center;
            padding: 0 1.75rem; gap: 0;
            font-family: var(--font);
        }

        .nav-brand {
            display: flex; align-items: center; gap: 0.6rem;
            text-decoration: none; flex-shrink: 0; margin-right: 1.5rem;
        }

        .nav-brand__icon {
            width: 30px; height: 30px;
            background: rgba(255,255,255,0.1);
            border-radius: 8px;
            display: flex; align-items: center; justify-content: center;
            border: 1px solid rgba(255,255,255,0.1);
        }

        .nav-brand__icon svg {
            width: 15px; height: 15px;
            stroke: var(--nav-text-hover); fill: none;
            stroke-width: 1.8; stroke-linecap: round; stroke-linejoin: round;
        }

        .nav-brand__name {
            font-size: 0.9rem; font-weight: 600;
            color: var(--nav-text-hover);
            letter-spacing: -0.02em; white-space: nowrap;
        }

        .nav-brand__name span { color: rgba(255,255,255,0.35); font-weight: 400; }

        .nav-links {
            display: flex; align-items: center; gap: 0.1rem;
            flex: 1; list-style: none; overflow: hidden; min-width: 0;
        }

        .nav-links a {
            display: flex; align-items: center; gap: 0.4rem;
            padding: 0.42rem 0.75rem; border-radius: var(--radius-sm);
            font-size: 0.82rem; font-weight: 500;
            color: var(--nav-text); text-decoration: none;
            transition: background 0.15s, color 0.15s;
            white-space: nowrap; flex-shrink: 0;
        }

        .nav-links a svg {
            width: 14px; height: 14px;
            stroke: currentColor; fill: none;
            stroke-width: 1.8; stroke-linecap: round; stroke-linejoin: round;
            opacity: 0.7; flex-shrink: 0;
        }

        .nav-links a:hover { background: var(--nav-active-bg); color: var(--nav-text-hover); }
        .nav-links a.active { background: rgba(255,255,255,0.1); color: var(--nav-text-hover); }
        .nav-links a.active svg { opacity: 1; }

        .nav-right {
            display: flex; align-items: center; gap: 0.4rem;
            margin-left: auto; flex-shrink: 0; padding-left: 1rem;
        }

        .nav-divider { width: 1px; height: 18px; background: rgba(255,255,255,0.1); margin: 0 0.25rem; flex-shrink: 0; }

        .nav-user {
            display: flex; align-items: center; gap: 0.5rem;
            padding: 0.32rem 0.65rem 0.32rem 0.32rem;
            border-radius: 999px;
            border: 1px solid rgba(255,255,255,0.1);
            background: rgba(255,255,255,0.05);
            cursor: default; flex-shrink: 0; white-space: nowrap;
        }

        .nav-user__avatar {
            width: 26px; height: 26px; border-radius: 50%;
            background: rgba(255,255,255,0.15);
            display: flex; align-items: center; justify-content: center;
            font-size: 0.7rem; font-weight: 600;
            color: var(--nav-text-hover); flex-shrink: 0;
        }

        .nav-user__name {
            font-size: 0.8rem; font-weight: 500;
            color: var(--nav-text); white-space: nowrap;
            max-width: 120px; overflow: hidden; text-overflow: ellipsis;
        }

        .nav-logout {
            display: flex; align-items: center; gap: 0.4rem;
            padding: 0.42rem 0.75rem; border-radius: var(--radius-sm);
            font-size: 0.82rem; font-weight: 500; color: var(--nav-text);
            background: transparent; border: none; cursor: pointer;
            font-family: var(--font);
            transition: background 0.15s, color 0.15s;
            white-space: nowrap; flex-shrink: 0;
        }

        .nav-logout svg {
            width: 14px; height: 14px; stroke: currentColor; fill: none;
            stroke-width: 1.8; stroke-linecap: round; stroke-linejoin: round; opacity: 0.6;
        }

        .nav-logout:hover { background: rgba(220,38,38,0.15); color: #fca5a5; }

        /* ── Hamburger ── */
        .nav-hamburger {
            display: none; flex-direction: column; justify-content: center;
            gap: 4.5px; width: 36px; height: 36px;
            background: transparent; border: none; cursor: pointer;
            padding: 6px; border-radius: var(--radius-sm);
            margin-left: auto; flex-shrink: 0; transition: background 0.15s;
        }

        .nav-hamburger:hover { background: var(--nav-active-bg); }

        .nav-hamburger span {
            display: block; width: 100%; height: 1.5px;
            background: var(--nav-text); border-radius: 2px;
            transition: transform 0.25s ease, opacity 0.2s ease;
        }

        .nav-hamburger.is-open span:nth-child(1) { transform: translateY(6px) rotate(45deg); }
        .nav-hamburger.is-open span:nth-child(2) { opacity: 0; }
        .nav-hamburger.is-open span:nth-child(3) { transform: translateY(-6px) rotate(-45deg); }

        /* ── Mobile drawer ── */
        .nav-drawer {
            display: none; position: fixed;
            top: var(--nav-height); left: 0; right: 0;
            background: var(--nav-bg);
            border-bottom: 1px solid var(--nav-border);
            padding: 0.75rem 1.25rem 1.25rem;
            z-index: 190; flex-direction: column; gap: 0.2rem;
            animation: drawerIn 0.2s ease both;
        }

        .nav-drawer.is-open { display: flex; }

        .nav-drawer a, .nav-drawer .drawer-logout {
            display: flex; align-items: center; gap: 0.6rem;
            padding: 0.65rem 0.85rem; border-radius: var(--radius-sm);
            font-size: 0.875rem; font-weight: 500;
            color: var(--nav-text); text-decoration: none;
            transition: background 0.15s, color 0.15s;
        }

        .nav-drawer a svg, .nav-drawer .drawer-logout svg {
            width: 15px; height: 15px; stroke: currentColor; fill: none;
            stroke-width: 1.8; stroke-linecap: round; stroke-linejoin: round;
            opacity: 0.65; flex-shrink: 0;
        }

        .nav-drawer a:hover, .nav-drawer .drawer-logout:hover { background: var(--nav-active-bg); color: var(--nav-text-hover); }
        .nav-drawer a.active { background: rgba(255,255,255,0.1); color: var(--nav-text-hover); }

        .drawer-divider { height: 1px; background: rgba(255,255,255,0.07); margin: 0.5rem 0; }

        .drawer-user { display: flex; align-items: center; gap: 0.65rem; padding: 0.65rem 0.85rem; margin-bottom: 0.25rem; }

        .drawer-user__avatar {
            width: 30px; height: 30px; border-radius: 50%;
            background: rgba(255,255,255,0.12);
            display: flex; align-items: center; justify-content: center;
            font-size: 0.72rem; font-weight: 600; color: var(--nav-text-hover); flex-shrink: 0;
        }

        .drawer-user__info { display: flex; flex-direction: column; }
        .drawer-user__name { font-size: 0.85rem; font-weight: 500; color: var(--nav-text-hover); }
        .drawer-user__role { font-size: 0.75rem; color: var(--nav-text); margin-top: 1px; }

        .drawer-logout {
            background: none; border: none; cursor: pointer;
            font-family: var(--font); width: 100%; text-align: left;
        }

        .drawer-logout:hover { color: #fca5a5 !important; }

        @keyframes drawerIn {
            from { opacity: 0; transform: translateY(-6px); }
            to   { opacity: 1; transform: translateY(0); }
        }

        /* ── Page header ── */
        .app-page-header { background: var(--card-bg); border-bottom: 1px solid var(--border); }

        .app-page-header__inner {
            max-width: 1280px; margin: 0 auto;
            padding: 1.25rem 1.5rem;
            display: flex; align-items: center; justify-content: space-between; gap: 1rem;
        }

        .app-page-header__title { font-size: 1.05rem; font-weight: 600; color: var(--text-primary); letter-spacing: -0.025em; }

        /* ── Main ── */
        .app-main { flex: 1; max-width: 1280px; width: 100%; margin: 0 auto; padding: 2rem 1.5rem; }

        /* ── Flash messages ── */
        .flash {
            display: flex; align-items: flex-start; gap: 0.6rem;
            padding: 0.85rem 1rem; border-radius: var(--radius-md);
            font-size: 0.835rem; font-weight: 500; margin-bottom: 1.5rem;
            border: 1px solid transparent; animation: fadeUp 0.3s ease both;
        }

        .flash svg { width: 15px; height: 15px; stroke: currentColor; fill: none; stroke-width: 2; stroke-linecap: round; stroke-linejoin: round; flex-shrink: 0; margin-top: 1px; }

        .flash--success { background: #edfaf3; color: #166534; border-color: #bbf7d0; }
        .flash--error   { background: #fef2f2; color: #b91c1c; border-color: #fecaca; }
        .flash--info    { background: #eff6ff; color: #1d4ed8; border-color: #bfdbfe; }
        .flash--warning { background: #fffbeb; color: #92400e; border-color: #fde68a; }

        @keyframes fadeUp {
            from { opacity: 0; transform: translateY(8px); }
            to   { opacity: 1; transform: translateY(0); }
        }

        @media (min-width: 1025px) {
            .nav-hamburger { display: none !important; }
            .nav-links     { display: flex !important; }
            .nav-right     { display: flex !important; }
            .nav-divider   { display: block !important; }
        }

        @media (max-width: 1024px) {
            .nav-links, .nav-right, .nav-divider { display: none !important; }
            .nav-hamburger { display: flex !important; }
        }

        @media (max-width: 640px) { .app-main { padding: 1.25rem 1rem; } }
        @media (max-width: 540px) { .app-nav { padding: 0 1.1rem; } }
    </style>

    @stack('styles')
</head>
<body>
<div class="app-shell">

    {{-- ── Navbar ── --}}
    <nav class="app-nav" role="navigation" aria-label="Customer navigation">

        <a href="{{ route('user.dashboard') }}" class="nav-brand">
            <div class="nav-brand__icon">
                <svg viewBox="0 0 24 24"><rect x="1" y="3" width="15" height="13" rx="1"/><path d="M16 8h4l3 3v5h-7V8z"/><circle cx="5.5" cy="18.5" r="2.5"/><circle cx="18.5" cy="18.5" r="2.5"/></svg>
            </div>
            <span class="nav-brand__name">Courier <span>Portal</span></span>
        </a>

        <ul class="nav-links" role="list">
            <li><a href="{{ route('user.dashboard') }}" class="{{ request()->routeIs('user.dashboard') ? 'active' : '' }}">
                <svg viewBox="0 0 24 24"><rect x="3" y="3" width="7" height="7" rx="1"/><rect x="14" y="3" width="7" height="7" rx="1"/><rect x="3" y="14" width="7" height="7" rx="1"/><rect x="14" y="14" width="7" height="7" rx="1"/></svg>
                Dashboard
            </a></li>
            <li><a href="{{ route('user.shipments') }}" class="{{ request()->routeIs('user.shipments') ? 'active' : '' }}">
                <svg viewBox="0 0 24 24"><rect x="1" y="3" width="15" height="13" rx="1"/><path d="M16 8h4l3 3v5h-7V8z"/><circle cx="5.5" cy="18.5" r="2.5"/><circle cx="18.5" cy="18.5" r="2.5"/></svg>
                My Shipments
            </a></li>
            <li><a href="{{ route('user.track') }}" class="{{ request()->routeIs('user.track*') ? 'active' : '' }}">
                <svg viewBox="0 0 24 24"><circle cx="12" cy="12" r="10"/><polygon points="16.24 7.76 14.12 14.12 7.76 16.24 9.88 9.88 16.24 7.76"/></svg>
                Track
            </a></li>
            <li><a href="{{ route('user.profile') }}" class="{{ request()->routeIs('user.profile') ? 'active' : '' }}">
                <svg viewBox="0 0 24 24"><path d="M20 21v-2a4 4 0 0 0-4-4H8a4 4 0 0 0-4 4v2"/><circle cx="12" cy="7" r="4"/></svg>
                Profile
            </a></li>
        </ul>

        <div class="nav-right">
            <div class="nav-divider"></div>
            <div class="nav-user">
                <div class="nav-user__avatar">{{ strtoupper(substr(auth()->user()->name, 0, 2)) }}</div>
                <span class="nav-user__name">{{ auth()->user()->name }}</span>
            </div>
            <form method="POST" action="{{ route('logout') }}">
                @csrf
                <button type="submit" class="nav-logout">
                    <svg viewBox="0 0 24 24"><path d="M9 21H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h4"/><polyline points="16 17 21 12 16 7"/><line x1="21" y1="12" x2="9" y2="12"/></svg>
                    Logout
                </button>
            </form>
        </div>

        <button class="nav-hamburger" id="nav-hamburger" aria-label="Toggle menu" aria-expanded="false" aria-controls="nav-drawer">
            <span></span><span></span><span></span>
        </button>

    </nav>

    {{-- ── Mobile drawer ── --}}
    <div class="nav-drawer" id="nav-drawer" role="dialog" aria-label="Mobile navigation">
        <div class="drawer-user">
            <div class="drawer-user__avatar">{{ strtoupper(substr(auth()->user()->name, 0, 2)) }}</div>
            <div class="drawer-user__info">
                <span class="drawer-user__name">{{ auth()->user()->name }}</span>
                <span class="drawer-user__role">Customer</span>
            </div>
        </div>
        <div class="drawer-divider"></div>
        <a href="{{ route('user.dashboard') }}" class="{{ request()->routeIs('user.dashboard') ? 'active' : '' }}">
            <svg viewBox="0 0 24 24"><rect x="3" y="3" width="7" height="7" rx="1"/><rect x="14" y="3" width="7" height="7" rx="1"/><rect x="3" y="14" width="7" height="7" rx="1"/><rect x="14" y="14" width="7" height="7" rx="1"/></svg>Dashboard</a>
        <a href="{{ route('user.shipments') }}" class="{{ request()->routeIs('user.shipments') ? 'active' : '' }}">
            <svg viewBox="0 0 24 24"><rect x="1" y="3" width="15" height="13" rx="1"/><path d="M16 8h4l3 3v5h-7V8z"/><circle cx="5.5" cy="18.5" r="2.5"/><circle cx="18.5" cy="18.5" r="2.5"/></svg>My Shipments</a>
        <a href="{{ route('user.track') }}" class="{{ request()->routeIs('user.track*') ? 'active' : '' }}">
            <svg viewBox="0 0 24 24"><circle cx="12" cy="12" r="10"/><polygon points="16.24 7.76 14.12 14.12 7.76 16.24 9.88 9.88 16.24 7.76"/></svg>Track</a>
        <a href="{{ route('user.profile') }}" class="{{ request()->routeIs('user.profile') ? 'active' : '' }}">
            <svg viewBox="0 0 24 24"><path d="M20 21v-2a4 4 0 0 0-4-4H8a4 4 0 0 0-4 4v2"/><circle cx="12" cy="7" r="4"/></svg>Profile</a>
        <div class="drawer-divider"></div>
        <form method="POST" action="{{ route('logout') }}">
            @csrf
            <button type="submit" class="drawer-logout">
                <svg viewBox="0 0 24 24"><path d="M9 21H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h4"/><polyline points="16 17 21 12 16 7"/><line x1="21" y1="12" x2="9" y2="12"/></svg>Logout</button>
        </form>
    </div>

    {{-- Optional page header --}}
    @isset($header)
    <div class="app-page-header">
        <div class="app-page-header__inner">
            <div class="app-page-header__title">{{ $header }}</div>
        </div>
    </div>
    @endisset

    {{-- Main content --}}
    <main class="app-main">

        @if(session('success'))
        <div class="flash flash--success">
            <svg viewBox="0 0 24 24"><polyline points="20 6 9 17 4 12"/></svg>
            {{ session('success') }}
        </div>
        @endif

        @if(session('error'))
        <div class="flash flash--error">
            <svg viewBox="0 0 24 24"><circle cx="12" cy="12" r="10"/><line x1="15" y1="9" x2="9" y2="15"/><line x1="9" y1="9" x2="15" y2="15"/></svg>
            {{ session('error') }}
        </div>
        @endif

        @if(session('info'))
        <div class="flash flash--info">
            <svg viewBox="0 0 24 24"><circle cx="12" cy="12" r="10"/><line x1="12" y1="8" x2="12" y2="12"/><line x1="12" y1="16" x2="12.01" y2="16"/></svg>
            {{ session('info') }}
        </div>
        @endif

        @if(session('warning'))
        <div class="flash flash--warning">
            <svg viewBox="0 0 24 24"><path d="M10.29 3.86L1.82 18a2 2 0 0 0 1.71 3h16.94a2 2 0 0 0 1.71-3L13.71 3.86a2 2 0 0 0-3.42 0z"/><line x1="12" y1="9" x2="12" y2="13"/><line x1="12" y1="17" x2="12.01" y2="17"/></svg>
            {{ session('warning') }}
        </div>
        @endif

        @yield('content')

    </main>

</div>

<script>
(function () {
    const btn    = document.getElementById('nav-hamburger');
    const drawer = document.getElementById('nav-drawer');
    if (!btn || !drawer) return;
    let closeTimer = null;
    function openDrawer() { clearTimeout(closeTimer); drawer.classList.add('is-open'); btn.classList.add('is-open'); btn.setAttribute('aria-expanded', 'true'); }
    function scheduleClose() { closeTimer = setTimeout(function () { drawer.classList.remove('is-open'); btn.classList.remove('is-open'); btn.setAttribute('aria-expanded', 'false'); }, 120); }
    btn.addEventListener('mouseenter', openDrawer);
    btn.addEventListener('mouseleave', scheduleClose);
    drawer.addEventListener('mouseenter', function () { clearTimeout(closeTimer); });
    drawer.addEventListener('mouseleave', scheduleClose);
    btn.addEventListener('click', function () {
        const isOpen = drawer.classList.contains('is-open');
        if (isOpen) { clearTimeout(closeTimer); drawer.classList.remove('is-open'); btn.classList.remove('is-open'); btn.setAttribute('aria-expanded', 'false'); }
        else { openDrawer(); }
    });
    drawer.querySelectorAll('a').forEach(function (link) {
        link.addEventListener('click', function () { clearTimeout(closeTimer); drawer.classList.remove('is-open'); btn.classList.remove('is-open'); btn.setAttribute('aria-expanded', 'false'); });
    });
})();
</script>

@stack('scripts')
</body>
</html>