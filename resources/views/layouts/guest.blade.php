<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>{{ config('app.name', 'Courier Management') }}</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Geist:wght@300;400;500;600&display=swap" rel="stylesheet">
    <style>
        *, *::before, *::after { box-sizing: border-box; margin: 0; padding: 0; }

        :root {
            --page-bg:       #f0efe9;
            --card-bg:       #ffffff;
            --muted-bg:      #f7f6f2;
            --border:        #e6e5df;
            --text-primary:  #111110;
            --text-muted:    #b0aea8;
            --font:          'Geist', system-ui, sans-serif;
            --radius-lg:     18px;
            --radius-md:     12px;
            --shadow-md:     0 4px 16px rgba(0,0,0,0.08), 0 1px 3px rgba(0,0,0,0.04);
        }

        html, body {
            font-family: var(--font);
            background: var(--page-bg);
            min-height: 100vh;
            color: var(--text-primary);
        }

        .guest-page {
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 2rem 1rem;
        }

        .guest-wrap {
            width: 100%;
            max-width: 420px;
        }

        /* Brand */
        .guest-brand {
            display: flex;
            align-items: center;
            gap: 0.65rem;
            justify-content: center;
            margin-bottom: 2rem;
            text-decoration: none;
            animation: fadeUp 0.4s ease both;
        }

        .guest-brand__icon {
            width: 38px; height: 38px;
            background: var(--text-primary);
            border-radius: var(--radius-md);
            display: flex; align-items: center; justify-content: center;
        }

        .guest-brand__icon svg {
            width: 18px; height: 18px;
            stroke: #fff; fill: none;
            stroke-width: 1.8; stroke-linecap: round; stroke-linejoin: round;
        }

        .guest-brand__name {
            font-size: 1.15rem;
            font-weight: 600;
            color: var(--text-primary);
            letter-spacing: -0.025em;
        }

        .guest-brand__name span { color: var(--text-muted); font-weight: 400; }

        /* Card */
        .guest-card {
            background: var(--card-bg);
            border: 1px solid var(--border);
            border-radius: var(--radius-lg);
            box-shadow: var(--shadow-md);
            overflow: hidden;
            animation: fadeUp 0.45s ease 0.05s both;
        }

        .guest-card__body { padding: 2rem; }

        /* Footer */
        .guest-footer {
            text-align: center;
            margin-top: 1.5rem;
            font-size: 0.775rem;
            color: var(--text-muted);
            animation: fadeUp 0.45s ease 0.1s both;
        }

        @keyframes fadeUp {
            from { opacity: 0; transform: translateY(12px); }
            to   { opacity: 1; transform: translateY(0); }
        }
    </style>
</head>
<body>
<div class="guest-page">
    <div class="guest-wrap">

        <a href="/" class="guest-brand">
            <div class="guest-brand__icon">
                <svg viewBox="0 0 24 24"><rect x="1" y="3" width="15" height="13" rx="1"/><path d="M16 8h4l3 3v5h-7V8z"/><circle cx="5.5" cy="18.5" r="2.5"/><circle cx="18.5" cy="18.5" r="2.5"/></svg>
            </div>
            <span class="guest-brand__name">Courier <span>Management</span></span>
        </a>

        <div class="guest-card">
            <div class="guest-card__body">
                {{ $slot }}
            </div>
        </div>

        <div class="guest-footer">
            © {{ date('Y') }} Courier Management System
        </div>

    </div>
</div>
</body>
</html>