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
            --page-bg:       #f0efe9;
            --card-bg:       #ffffff;
            --muted-bg:      #f7f6f2;
            --border:        #e6e5df;
            --border-strong: #d0cfc9;
            --text-primary:  #111110;
            --text-secondary:#6b6a65;
            --text-muted:    #b0aea8;
            --font:          'Geist', system-ui, sans-serif;
            --font-mono:     'Geist Mono', monospace;
            --radius-sm:     8px;
            --radius-md:     12px;
            --radius-lg:     18px;
            --shadow-sm:     0 1px 2px rgba(0,0,0,0.04), 0 2px 8px rgba(0,0,0,0.04);
            --shadow-md:     0 4px 16px rgba(0,0,0,0.08), 0 1px 3px rgba(0,0,0,0.04);
        }

        html, body {
            font-family: var(--font);
            background: var(--page-bg);
            min-height: 100vh;
            color: var(--text-primary);
            -webkit-font-smoothing: antialiased;
        }

        /* ─── Layout shell ─── */
        .app-shell {
            min-height: 100vh;
            display: flex;
            flex-direction: column;
        }

        /* ─── Page header (optional slot) ─── */
        .app-page-header {
            background: var(--card-bg);
            border-bottom: 1px solid var(--border);
        }

        .app-page-header__inner {
            max-width: 1280px;
            margin: 0 auto;
            padding: 1.25rem 1.5rem;
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 1rem;
        }

        .app-page-header__title {
            font-size: 1.05rem;
            font-weight: 600;
            color: var(--text-primary);
            letter-spacing: -0.025em;
        }

        /* ─── Main content area ─── */
        .app-main {
            flex: 1;
            max-width: 1280px;
            width: 100%;
            margin: 0 auto;
            padding: 2rem 1.5rem;
        }

        /* ─── Flash messages ─── */
        .flash {
            display: flex;
            align-items: flex-start;
            gap: 0.6rem;
            padding: 0.85rem 1rem;
            border-radius: var(--radius-md);
            font-size: 0.835rem;
            font-weight: 500;
            margin-bottom: 1.5rem;
            border: 1px solid transparent;
            animation: fadeUp 0.3s ease both;
        }

        .flash svg {
            width: 15px; height: 15px;
            stroke: currentColor; fill: none;
            stroke-width: 2; stroke-linecap: round; stroke-linejoin: round;
            flex-shrink: 0; margin-top: 1px;
        }

        .flash--success { background: #edfaf3; color: #166534; border-color: #bbf7d0; }
        .flash--error   { background: #fef2f2; color: #b91c1c; border-color: #fecaca; }
        .flash--info    { background: #eff6ff; color: #1d4ed8; border-color: #bfdbfe; }
        .flash--warning { background: #fffbeb; color: #92400e; border-color: #fde68a; }

        @keyframes fadeUp {
            from { opacity: 0; transform: translateY(8px); }
            to   { opacity: 1; transform: translateY(0); }
        }

        @media (max-width: 640px) {
            .app-main { padding: 1.25rem 1rem; }
        }
    </style>

    @stack('styles')
</head>
<body>
<div class="app-shell">

    {{-- Navigation --}}
    @include('layouts.navigation')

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

        {{-- Flash messages --}}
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

@stack('scripts')
</body>
</html>