<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Admin') — Courier Management</title>
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Geist:wght@300;400;500;600&family=Geist+Mono:wght@400;500&display=swap" rel="stylesheet">

    <style>
        *, *::before, *::after { box-sizing: border-box; margin: 0; padding: 0; }

        :root {
            --page-bg:        #f0efe9;
            --card-bg:        #ffffff;
            --muted-bg:       #f7f6f2;
            --border:         #e6e5df;
            --border-strong:  #d0cfc9;
            --text-primary:   #111110;
            --text-secondary: #6b6a65;
            --text-muted:     #b0aea8;
            --nav-bg:         #1c1b19;
            --nav-border:     rgba(255,255,255,0.07);
            --nav-text:       #c8c7c2;
            --nav-text-hover: #f0efe9;
            --nav-active-bg:  rgba(255,255,255,0.08);
            --nav-height:     58px;
            --font:           'Geist', system-ui, sans-serif;
            --font-mono:      'Geist Mono', 'Courier New', monospace;
            --radius-sm:      8px;
            --radius-md:      12px;
            --radius-lg:      18px;
            --shadow-sm:      0 1px 2px rgba(0,0,0,0.04), 0 2px 8px rgba(0,0,0,0.04);
            --shadow-md:      0 2px 8px rgba(0,0,0,0.06), 0 8px 24px rgba(0,0,0,0.05);
        }

        html, body { font-family: var(--font); }

        body {
            background: var(--page-bg);
            color: var(--text-primary);
            min-height: 100vh;
        }

        /* ─── Navbar ─── */
        .admin-nav {
            position: sticky;
            top: 0;
            z-index: 200;
            width: 100%;
            height: var(--nav-height);
            background: var(--nav-bg);
            border-bottom: 1px solid var(--nav-border);
            display: flex;
            align-items: center;
            padding: 0 1.75rem;
            gap: 0;
        }

        /* Brand — never shrinks */
        .nav-brand {
            display: flex;
            align-items: center;
            gap: 0.6rem;
            text-decoration: none;
            flex-shrink: 0;
            margin-right: 1.5rem;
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

        /* Nav links — fills remaining space, never wraps */
        .nav-links {
            display: flex;
            align-items: center;
            gap: 0.1rem;
            flex: 1;
            list-style: none;
            overflow: hidden;           /* ← clips if somehow too wide */
            min-width: 0;
        }

        .nav-links a {
            display: flex; align-items: center; gap: 0.4rem;
            padding: 0.42rem 0.75rem; border-radius: var(--radius-sm);
            font-size: 0.82rem; font-weight: 500;
            color: var(--nav-text); text-decoration: none;
            transition: background 0.15s, color 0.15s;
            white-space: nowrap;
            flex-shrink: 0;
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

        /* Right section — never shrinks, never wraps */
        .nav-right {
            display: flex;
            align-items: center;
            gap: 0.4rem;
            margin-left: auto;
            flex-shrink: 0;
            padding-left: 1rem;
        }

        .nav-divider {
            width: 1px; height: 18px;
            background: rgba(255,255,255,0.1);
            margin: 0 0.25rem;
            flex-shrink: 0;
        }

        .nav-user {
            display: flex; align-items: center; gap: 0.5rem;
            padding: 0.32rem 0.65rem 0.32rem 0.32rem;
            border-radius: 999px;
            border: 1px solid rgba(255,255,255,0.1);
            background: rgba(255,255,255,0.05);
            cursor: default;
            flex-shrink: 0;
            white-space: nowrap;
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
            max-width: 120px;
            overflow: hidden;
            text-overflow: ellipsis;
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

        /* ─── Hamburger ─── */
        .nav-hamburger {
            display: none;
            flex-direction: column;
            justify-content: center;
            gap: 4.5px;
            width: 36px; height: 36px;
            background: transparent; border: none; cursor: pointer;
            padding: 6px; border-radius: var(--radius-sm);
            margin-left: auto;
            flex-shrink: 0;
            transition: background 0.15s;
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

        /* ─── Mobile Drawer ─── */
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

        /* ─── Flash Alerts ─── */
        .alerts-wrap { padding: 1.25rem 2.5rem 0; }

        .alert {
            display: flex; align-items: flex-start; gap: 0.65rem;
            padding: 0.85rem 1.1rem; border-radius: var(--radius-md);
            font-size: 0.855rem; font-weight: 500; margin-bottom: 0.75rem;
            border: 1px solid transparent; animation: fadeUp 0.35s ease both;
        }

        .alert svg {
            width: 16px; height: 16px; stroke: currentColor; fill: none;
            stroke-width: 2; stroke-linecap: round; stroke-linejoin: round;
            flex-shrink: 0; margin-top: 1px;
        }

        .alert-success { background: #edfaf3; color: #166534; border-color: #bbf7d0; }
        .alert-error   { background: #fef2f2; color: #b91c1c; border-color: #fecaca; }
        .alert-error ul { padding-left: 1rem; margin-top: 0.35rem; font-weight: 400; line-height: 1.7; }

        /* ─── Global utilities ─── */
        h2 { font-size: 1.5rem; font-weight: 600; letter-spacing: -0.03em; color: var(--text-primary); }
        h3 { font-size: 1rem; font-weight: 600; letter-spacing: -0.02em; color: var(--text-primary); margin-bottom: 0.75rem; }

        .card { background: var(--card-bg); border: 1px solid var(--border); border-radius: var(--radius-lg); padding: 1.5rem 1.75rem; margin-bottom: 1.25rem; box-shadow: var(--shadow-sm); }

        .page-header { display: flex; justify-content: space-between; align-items: center; margin-bottom: 1.5rem; flex-wrap: wrap; gap: 0.75rem; }

        .btn { display: inline-flex; align-items: center; gap: 0.4rem; padding: 0.55rem 1.1rem; border-radius: var(--radius-md); font-size: 0.835rem; font-weight: 500; font-family: var(--font); text-decoration: none; border: 1px solid transparent; cursor: pointer; transition: all 0.16s ease; line-height: 1; white-space: nowrap; }
        .btn:active { transform: scale(0.975); }
        .btn-primary   { background: #111110; color: #fff; border-color: #111110; }
        .btn-primary:hover { background: #2a2a28; }
        .btn-success   { background: #edfaf3; color: #166534; border-color: #bbf7d0; }
        .btn-success:hover { background: #d4f5e6; }
        .btn-danger    { background: #fef2f2; color: #b91c1c; border-color: #fecaca; }
        .btn-danger:hover { background: #fee2e2; }
        .btn-warning   { background: #fef9ec; color: #b45309; border-color: #fde68a; }
        .btn-warning:hover { background: #fef3c7; }
        .btn-secondary { background: var(--card-bg); color: var(--text-secondary); border-color: var(--border); box-shadow: var(--shadow-sm); }
        .btn-secondary:hover { background: var(--muted-bg); border-color: var(--border-strong); color: var(--text-primary); }
        .btn-sm { padding: 0.38rem 0.85rem; font-size: 0.78rem; border-radius: var(--radius-sm); }

        table { width: 100%; border-collapse: collapse; background: var(--card-bg); font-family: var(--font); }
        th, td { padding: 0.85rem 1.25rem; text-align: left; font-size: 0.845rem; }
        th { background: var(--muted-bg); font-size: 0.7rem; text-transform: uppercase; letter-spacing: 0.08em; color: var(--text-muted); font-weight: 600; border-bottom: 1px solid var(--border); }
        td { border-bottom: 1px solid var(--border); color: var(--text-secondary); }
        tbody tr:last-child td { border-bottom: none; }
        tbody tr:hover td { background: var(--muted-bg); }

        .badge { display: inline-flex; align-items: center; gap: 0.32rem; padding: 0.26rem 0.7rem; border-radius: 999px; font-size: 0.7rem; font-weight: 600; letter-spacing: 0.04em; white-space: nowrap; border: 1px solid transparent; }
        .badge::before { content: ''; width: 5px; height: 5px; border-radius: 50%; background: currentColor; flex-shrink: 0; }
        .badge-booked           { background: #eef1fd; color: #3b5bdb; border-color: #d0d8f8; }
        .badge-in_transit       { background: #fef9ec; color: #b45309; border-color: #fde68a; }
        .badge-out_for_delivery { background: #fff3ed; color: #c2410c; border-color: #fdd0b3; }
        .badge-delivered        { background: #edfaf3; color: #166534; border-color: #bbf7d0; }
        .badge-returned         { background: #f5f5f3; color: #57534e; border-color: #e0ddd8; }
        .badge-cancelled        { background: #fef2f2; color: #b91c1c; border-color: #fecaca; }
        .badge-pending          { background: #f5f3ff; color: #6d28d9; border-color: #ddd6fe; }

        .form-group { margin-bottom: 1.1rem; }
        label { font-size: 0.8rem; font-weight: 600; color: var(--text-secondary); display: block; margin-bottom: 0.4rem; text-transform: uppercase; letter-spacing: 0.05em; }
        input, select, textarea { padding: 0.6rem 0.85rem; border: 1px solid var(--border); border-radius: var(--radius-sm); font-size: 0.855rem; font-family: var(--font); width: 100%; background: var(--card-bg); color: var(--text-primary); transition: border-color 0.15s, box-shadow 0.15s; outline: none; }
        input:focus, select:focus, textarea:focus { border-color: var(--border-strong); box-shadow: 0 0 0 3px rgba(0,0,0,0.05); }

        .filter-bar { display: flex; flex-wrap: wrap; gap: 0.75rem; align-items: flex-end; margin-bottom: 1.25rem; padding: 1.1rem 1.35rem; background: var(--card-bg); border-radius: var(--radius-md); border: 1px solid var(--border); box-shadow: var(--shadow-sm); }
        .filter-bar > div { min-width: 140px; }

        .stat-box { color: #fff; padding: 1.25rem 1.4rem; border-radius: var(--radius-lg); text-align: left; }
        .stat-box .number { font-size: 2rem; font-weight: 600; font-family: var(--font-mono); letter-spacing: -0.04em; }
        .stat-box .label  { font-size: 0.72rem; margin-top: 0.3rem; opacity: 0.75; text-transform: uppercase; letter-spacing: 0.07em; }

        @keyframes fadeUp { from { opacity: 0; transform: translateY(10px); } to { opacity: 1; transform: translateY(0); } }

        /* ─── Responsive ─── */

        /* Large screens — all items visible, no overlap */
        @media (min-width: 1025px) {
            .nav-hamburger { display: none !important; }
            .nav-links     { display: flex !important; }
            .nav-right     { display: flex !important; }
            .nav-divider   { display: block !important; }
        }

        /* Medium and below — hamburger only, hide desktop nav */
        @media (max-width: 1024px) {
            .nav-links,
            .nav-right,
            .nav-divider  { display: none !important; }
            .nav-hamburger { display: flex !important; }
        }

        @media (max-width: 768px) { .alerts-wrap { padding: 1rem 1.25rem 0; } }
        @media (max-width: 540px) { .admin-nav { padding: 0 1.1rem; } .alerts-wrap { padding: 0.875rem 1rem 0; } }
    </style>
</head>
<body>

<nav class="admin-nav" role="navigation" aria-label="Admin navigation">

    <a href="{{ route('admin.dashboard') }}" class="nav-brand">
        <div class="nav-brand__icon">
            <svg viewBox="0 0 24 24"><rect x="1" y="3" width="15" height="13" rx="1"/><path d="M16 8h4l3 3v5h-7V8z"/><circle cx="5.5" cy="18.5" r="2.5"/><circle cx="18.5" cy="18.5" r="2.5"/></svg>
        </div>
        <span class="nav-brand__name">Courier <span>Admin</span></span>
    </a>

    <ul class="nav-links" role="list">
        <li><a href="{{ route('admin.dashboard') }}" class="{{ request()->routeIs('admin.dashboard') ? 'active' : '' }}">
            <svg viewBox="0 0 24 24"><rect x="3" y="3" width="7" height="7" rx="1"/><rect x="14" y="3" width="7" height="7" rx="1"/><rect x="3" y="14" width="7" height="7" rx="1"/><rect x="14" y="14" width="7" height="7" rx="1"/></svg>
            Dashboard
        </a></li>
        <li><a href="{{ route('admin.shipments.index') }}" class="{{ request()->routeIs('admin.shipments.*') ? 'active' : '' }}">
            <svg viewBox="0 0 24 24"><rect x="1" y="3" width="15" height="13" rx="1"/><path d="M16 8h4l3 3v5h-7V8z"/><circle cx="5.5" cy="18.5" r="2.5"/><circle cx="18.5" cy="18.5" r="2.5"/></svg>
            Shipments
        </a></li>
        <li><a href="{{ route('admin.agents.index') }}" class="{{ request()->routeIs('admin.agents.*') ? 'active' : '' }}">
            <svg viewBox="0 0 24 24"><path d="M17 21v-2a4 4 0 0 0-4-4H5a4 4 0 0 0-4 4v2"/><circle cx="9" cy="7" r="4"/><path d="M23 21v-2a4 4 0 0 0-3-3.87"/><path d="M16 3.13a4 4 0 0 1 0 7.75"/></svg>
            Agents
        </a></li>
        <li><a href="{{ route('admin.customers.index') }}" class="{{ request()->routeIs('admin.customers.*') ? 'active' : '' }}">
            <svg viewBox="0 0 24 24"><path d="M20 21v-2a4 4 0 0 0-4-4H8a4 4 0 0 0-4 4v2"/><circle cx="12" cy="7" r="4"/></svg>
            Customers
        </a></li>
        <li><a href="{{ route('admin.reports.index') }}" class="{{ request()->routeIs('admin.reports.*') ? 'active' : '' }}">
            <svg viewBox="0 0 24 24"><line x1="18" y1="20" x2="18" y2="10"/><line x1="12" y1="20" x2="12" y2="4"/><line x1="6" y1="20" x2="6" y2="14"/></svg>
            Reports
        </a></li>
        <li><a href="{{ route('admin.emails.index') }}" class="{{ request()->routeIs('admin.emails.*') ? 'active' : '' }}">
            <svg viewBox="0 0 24 24"><path d="M21 15a2 2 0 0 1-2 2H7l-4 4V5a2 2 0 0 1 2-2h14a2 2 0 0 1 2 2z"/></svg>
            Email Logs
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

<div class="nav-drawer" id="nav-drawer" role="dialog" aria-label="Mobile navigation">
    <div class="drawer-user">
        <div class="drawer-user__avatar">{{ strtoupper(substr(auth()->user()->name, 0, 2)) }}</div>
        <div class="drawer-user__info">
            <span class="drawer-user__name">{{ auth()->user()->name }}</span>
            <span class="drawer-user__role">Administrator</span>
        </div>
    </div>
    <div class="drawer-divider"></div>
    <a href="{{ route('admin.dashboard') }}" class="{{ request()->routeIs('admin.dashboard') ? 'active' : '' }}">
        <svg viewBox="0 0 24 24"><rect x="3" y="3" width="7" height="7" rx="1"/><rect x="14" y="3" width="7" height="7" rx="1"/><rect x="3" y="14" width="7" height="7" rx="1"/><rect x="14" y="14" width="7" height="7" rx="1"/></svg>Dashboard</a>
    <a href="{{ route('admin.shipments.index') }}" class="{{ request()->routeIs('admin.shipments.*') ? 'active' : '' }}">
        <svg viewBox="0 0 24 24"><rect x="1" y="3" width="15" height="13" rx="1"/><path d="M16 8h4l3 3v5h-7V8z"/><circle cx="5.5" cy="18.5" r="2.5"/><circle cx="18.5" cy="18.5" r="2.5"/></svg>Shipments</a>
    <a href="{{ route('admin.agents.index') }}" class="{{ request()->routeIs('admin.agents.*') ? 'active' : '' }}">
        <svg viewBox="0 0 24 24"><path d="M17 21v-2a4 4 0 0 0-4-4H5a4 4 0 0 0-4 4v2"/><circle cx="9" cy="7" r="4"/><path d="M23 21v-2a4 4 0 0 0-3-3.87"/><path d="M16 3.13a4 4 0 0 1 0 7.75"/></svg>Agents</a>
    <a href="{{ route('admin.customers.index') }}" class="{{ request()->routeIs('admin.customers.*') ? 'active' : '' }}">
        <svg viewBox="0 0 24 24"><path d="M20 21v-2a4 4 0 0 0-4-4H8a4 4 0 0 0-4 4v2"/><circle cx="12" cy="7" r="4"/></svg>Customers</a>
    <a href="{{ route('admin.reports.index') }}" class="{{ request()->routeIs('admin.reports.*') ? 'active' : '' }}">
        <svg viewBox="0 0 24 24"><line x1="18" y1="20" x2="18" y2="10"/><line x1="12" y1="20" x2="12" y2="4"/><line x1="6" y1="20" x2="6" y2="14"/></svg>Reports</a>
    <a href="{{ route('admin.emails.index') }}" class="{{ request()->routeIs('admin.emails.*') ? 'active' : '' }}">
        <svg viewBox="0 0 24 24"><path d="M21 15a2 2 0 0 1-2 2H7l-4 4V5a2 2 0 0 1 2-2h14a2 2 0 0 1 2 2z"/></svg>SMS Logs</a>
    <div class="drawer-divider"></div>
    <form method="POST" action="{{ route('logout') }}">
        @csrf
        <button type="submit" class="drawer-logout">
            <svg viewBox="0 0 24 24"><path d="M9 21H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h4"/><polyline points="16 17 21 12 16 7"/><line x1="21" y1="12" x2="9" y2="12"/></svg>Logout</button>
    </form>
</div>

@if(session('success') || session('error') || $errors->any())
<div class="alerts-wrap">
    @if(session('success'))
        <div class="alert alert-success">
            <svg viewBox="0 0 24 24"><polyline points="20 6 9 17 4 12"/></svg>
            <span>{{ session('success') }}</span>
        </div>
    @endif
    @if(session('error'))
        <div class="alert alert-error">
            <svg viewBox="0 0 24 24"><circle cx="12" cy="12" r="10"/><line x1="15" y1="9" x2="9" y2="15"/><line x1="9" y1="9" x2="15" y2="15"/></svg>
            <span>{{ session('error') }}</span>
        </div>
    @endif
    @if($errors->any())
        <div class="alert alert-error">
            <svg viewBox="0 0 24 24"><circle cx="12" cy="12" r="10"/><line x1="12" y1="8" x2="12" y2="12"/><line x1="12" y1="16" x2="12.01" y2="16"/></svg>
            <div><ul>@foreach($errors->all() as $e)<li>{{ $e }}</li>@endforeach</ul></div>
        </div>
    @endif
</div>
@endif

<main class="admin-content" id="main-content">
    @yield('content')
</main>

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

</body>
</html>