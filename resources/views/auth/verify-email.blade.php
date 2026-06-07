<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Verify Email — Courier Management</title>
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
            --border-strong: #d0cfc9;
            --text-primary:  #111110;
            --text-secondary:#6b6a65;
            --text-muted:    #b0aea8;
            --font:          'Geist', system-ui, sans-serif;
            --radius-md:     12px;
            --radius-lg:     18px;
            --shadow-md:     0 4px 16px rgba(0,0,0,0.08), 0 1px 3px rgba(0,0,0,0.04);
        }

        html, body {
            font-family: var(--font);
            background: var(--page-bg);
            min-height: 100vh;
            color: var(--text-primary);
            -webkit-font-smoothing: antialiased;
        }

        .auth-page { min-height: 100vh; display: flex; align-items: center; justify-content: center; padding: 2rem 1rem; }
        .auth-wrap { width: 100%; max-width: 420px; }

        .auth-brand {
            display: flex; align-items: center; gap: 0.65rem;
            justify-content: center; margin-bottom: 2rem;
            text-decoration: none; animation: fadeUp 0.4s ease both;
        }

        .auth-brand__icon {
            width: 38px; height: 38px; background: var(--text-primary);
            border-radius: var(--radius-md);
            display: flex; align-items: center; justify-content: center;
        }

        .auth-brand__icon svg { width: 18px; height: 18px; stroke: #fff; fill: none; stroke-width: 1.8; stroke-linecap: round; stroke-linejoin: round; }
        .auth-brand__name { font-size: 1.15rem; font-weight: 600; color: var(--text-primary); letter-spacing: -0.025em; }
        .auth-brand__name span { color: var(--text-muted); font-weight: 400; }

        .auth-card {
            background: var(--card-bg); border: 1px solid var(--border);
            border-radius: var(--radius-lg); box-shadow: var(--shadow-md);
            overflow: hidden; animation: fadeUp 0.45s ease 0.05s both;
        }

        .auth-card__head { padding: 1.75rem 2rem 1.5rem; border-bottom: 1px solid var(--border); }

        /* Large email icon */
        .verify-icon {
            width: 52px; height: 52px;
            background: var(--muted-bg);
            border: 1px solid var(--border);
            border-radius: var(--radius-lg);
            display: flex; align-items: center; justify-content: center;
            margin-bottom: 1.1rem;
        }

        .verify-icon svg { width: 24px; height: 24px; stroke: var(--text-secondary); fill: none; stroke-width: 1.6; stroke-linecap: round; stroke-linejoin: round; }

        .auth-card__title { font-size: 1.25rem; font-weight: 600; letter-spacing: -0.03em; color: var(--text-primary); }
        .auth-card__sub { font-size: 0.845rem; color: var(--text-secondary); margin-top: 0.4rem; line-height: 1.6; }

        .auth-card__body { padding: 1.75rem 2rem; display: flex; flex-direction: column; gap: 0.85rem; }

        /* Flash */
        .flash {
            display: flex; align-items: flex-start; gap: 0.6rem;
            padding: 0.85rem 1rem; border-radius: var(--radius-md);
            font-size: 0.835rem; font-weight: 500;
            border: 1px solid transparent;
            animation: fadeUp 0.3s ease both;
        }

        .flash svg { width: 15px; height: 15px; stroke: currentColor; fill: none; stroke-width: 2; stroke-linecap: round; stroke-linejoin: round; flex-shrink: 0; margin-top: 1px; }
        .flash--success { background: #edfaf3; color: #166534; border-color: #bbf7d0; }

        /* Buttons */
        .btn-submit {
            width: 100%; padding: 0.78rem; background: var(--text-primary); color: #fff;
            border: none; border-radius: var(--radius-md);
            font-size: 0.9rem; font-weight: 500; font-family: var(--font);
            cursor: pointer; transition: background 0.16s, transform 0.1s;
            display: flex; align-items: center; justify-content: center; gap: 0.5rem;
        }

        .btn-submit svg { width: 15px; height: 15px; stroke: currentColor; fill: none; stroke-width: 2; stroke-linecap: round; stroke-linejoin: round; }
        .btn-submit:hover { background: #2a2a28; }
        .btn-submit:active { transform: scale(0.985); }

        .auth-card__foot { padding: 1.25rem 2rem; border-top: 1px solid var(--border); background: var(--muted-bg); }
        .auth-link-row { display: flex; align-items: center; justify-content: center; gap: 0.4rem; font-size: 0.82rem; color: var(--text-muted); }
        .auth-link-row a { color: var(--text-primary); font-weight: 500; text-decoration: none; transition: opacity 0.15s; }
        .auth-link-row a:hover { opacity: 0.7; }

        .auth-footer { text-align: center; margin-top: 1.5rem; font-size: 0.775rem; color: var(--text-muted); animation: fadeUp 0.45s ease 0.1s both; }

        @keyframes fadeUp {
            from { opacity: 0; transform: translateY(12px); }
            to   { opacity: 1; transform: translateY(0); }
        }
    </style>
</head>
<body>

<div class="auth-page">
    <div class="auth-wrap">

        <a href="/" class="auth-brand">
            <div class="auth-brand__icon">
                <svg viewBox="0 0 24 24"><rect x="1" y="3" width="15" height="13" rx="1"/><path d="M16 8h4l3 3v5h-7V8z"/><circle cx="5.5" cy="18.5" r="2.5"/><circle cx="18.5" cy="18.5" r="2.5"/></svg>
            </div>
            <span class="auth-brand__name">Courier <span>Management</span></span>
        </a>

        <div class="auth-card">

            <div class="auth-card__head">
                <div class="verify-icon">
                    <svg viewBox="0 0 24 24"><path d="M4 4h16c1.1 0 2 .9 2 2v12c0 1.1-.9 2-2 2H4c-1.1 0-2-.9-2-2V6c0-1.1.9-2 2-2z"/><polyline points="22,6 12,13 2,6"/></svg>
                </div>
                <div class="auth-card__title">Verify your email</div>
                <div class="auth-card__sub">Thanks for signing up! Before getting started, please verify your email address by clicking the link we sent you. If you didn't receive it, you can request a new one below.</div>
            </div>

            <div class="auth-card__body">

                {{-- Success status --}}
                @if(session('status') == 'verification-link-sent')
                <div class="flash flash--success">
                    <svg viewBox="0 0 24 24"><polyline points="20 6 9 17 4 12"/></svg>
                    A new verification link has been sent to your email address.
                </div>
                @endif

                {{-- Resend button --}}
                <form method="POST" action="{{ route('verification.send') }}">
                    @csrf
                    <button type="submit" class="btn-submit">
                        <svg viewBox="0 0 24 24"><path d="M22 2 11 13"/><path d="M22 2 15 22 11 13 2 9l20-7z"/></svg>
                        Resend Verification Email
                    </button>
                </form>

            </div>

            <div class="auth-card__foot">
                <div class="auth-link-row">
                    <span>Wrong account?</span>
                    <form method="POST" action="{{ route('logout') }}" style="display:inline">
                        @csrf
                        <button type="submit" style="background:none;border:none;cursor:pointer;font-family:inherit;font-size:0.82rem;font-weight:500;color:var(--text-primary);padding:0;transition:opacity 0.15s;">
                            Sign out
                        </button>
                    </form>
                </div>
            </div>

        </div>

        <div class="auth-footer">© {{ date('Y') }} Courier Management System</div>

    </div>
</div>

</body>
</html>