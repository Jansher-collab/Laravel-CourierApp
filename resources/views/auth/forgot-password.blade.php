<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Forgot Password — Courier Management</title>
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
            --radius-sm:     8px;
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

        .auth-page {
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 2rem 1rem;
        }

        .auth-wrap {
            width: 100%;
            max-width: 420px;
        }

        /* ─── Brand ─── */
        .auth-brand {
            display: flex;
            align-items: center;
            gap: 0.65rem;
            justify-content: center;
            margin-bottom: 2rem;
            text-decoration: none;
            animation: fadeUp 0.4s ease both;
        }

        .auth-brand__icon {
            width: 38px; height: 38px;
            background: var(--text-primary);
            border-radius: var(--radius-md);
            display: flex; align-items: center; justify-content: center;
        }

        .auth-brand__icon svg {
            width: 18px; height: 18px;
            stroke: #fff; fill: none;
            stroke-width: 1.8; stroke-linecap: round; stroke-linejoin: round;
        }

        .auth-brand__name {
            font-size: 1.15rem;
            font-weight: 600;
            color: var(--text-primary);
            letter-spacing: -0.025em;
        }

        .auth-brand__name span { color: var(--text-muted); font-weight: 400; }

        /* ─── Card ─── */
        .auth-card {
            background: var(--card-bg);
            border: 1px solid var(--border);
            border-radius: var(--radius-lg);
            box-shadow: var(--shadow-md);
            overflow: hidden;
            animation: fadeUp 0.45s ease 0.05s both;
        }

        .auth-card__head {
            padding: 1.75rem 2rem 1.5rem;
            border-bottom: 1px solid var(--border);
        }

        .auth-card__icon {
            width: 40px; height: 40px;
            background: var(--muted-bg);
            border: 1px solid var(--border);
            border-radius: var(--radius-md);
            display: flex; align-items: center; justify-content: center;
            margin-bottom: 1rem;
        }

        .auth-card__icon svg {
            width: 18px; height: 18px;
            stroke: var(--text-secondary); fill: none;
            stroke-width: 1.8; stroke-linecap: round; stroke-linejoin: round;
        }

        .auth-card__title {
            font-size: 1.25rem;
            font-weight: 600;
            letter-spacing: -0.03em;
            color: var(--text-primary);
        }

        .auth-card__sub {
            font-size: 0.845rem;
            color: var(--text-secondary);
            margin-top: 0.4rem;
            line-height: 1.55;
        }

        .auth-card__body { padding: 1.75rem 2rem; }

        /* ─── Form ─── */
        .form-group {
            display: flex;
            flex-direction: column;
            gap: 0.4rem;
            margin-bottom: 1.25rem;
        }

        .form-group label {
            font-size: 0.72rem;
            font-weight: 600;
            color: var(--text-secondary);
            text-transform: uppercase;
            letter-spacing: 0.07em;
        }

        .input-wrap { position: relative; }

        .input-wrap > svg {
            position: absolute;
            left: 0.85rem; top: 50%;
            transform: translateY(-50%);
            width: 14px; height: 14px;
            stroke: var(--text-muted); fill: none;
            stroke-width: 1.9; stroke-linecap: round; stroke-linejoin: round;
            pointer-events: none;
        }

        .input-wrap input {
            width: 100%;
            padding: 0.72rem 0.9rem 0.72rem 2.5rem;
            border: 1px solid var(--border);
            border-radius: var(--radius-md);
            background: var(--muted-bg);
            font-family: var(--font);
            font-size: 0.875rem;
            color: var(--text-primary);
            outline: none;
            transition: border-color 0.15s, box-shadow 0.15s, background 0.15s;
        }

        .input-wrap input::placeholder { color: var(--text-muted); }

        .input-wrap input:focus {
            border-color: var(--border-strong);
            background: var(--card-bg);
            box-shadow: 0 0 0 3px rgba(0,0,0,0.05);
        }

        .input-wrap input.is-error {
            border-color: #fca5a5;
            background: #fff5f5;
        }

        .field-error {
            font-size: 0.72rem;
            color: #dc2626;
            font-weight: 500;
            display: flex;
            align-items: center;
            gap: 0.3rem;
        }

        .field-error::before {
            content: '';
            width: 4px; height: 4px;
            border-radius: 50%;
            background: #dc2626;
            flex-shrink: 0;
        }

        /* ─── Submit button ─── */
        .btn-submit {
            width: 100%;
            padding: 0.78rem;
            background: var(--text-primary);
            color: #fff;
            border: none;
            border-radius: var(--radius-md);
            font-size: 0.9rem;
            font-weight: 500;
            font-family: var(--font);
            cursor: pointer;
            transition: background 0.16s, transform 0.1s;
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 0.5rem;
        }

        .btn-submit svg {
            width: 15px; height: 15px;
            stroke: currentColor; fill: none;
            stroke-width: 2; stroke-linecap: round; stroke-linejoin: round;
        }

        .btn-submit:hover { background: #2a2a28; }
        .btn-submit:active { transform: scale(0.985); }

        /* ─── Card footer ─── */
        .auth-card__foot {
            padding: 1.25rem 2rem;
            border-top: 1px solid var(--border);
            background: var(--muted-bg);
        }

        .auth-link-row {
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 0.4rem;
            font-size: 0.82rem;
            color: var(--text-muted);
        }

        .auth-link-row a {
            color: var(--text-primary);
            font-weight: 500;
            text-decoration: none;
            transition: opacity 0.15s;
        }

        .auth-link-row a:hover { opacity: 0.7; }

        /* ─── Flash ─── */
        .flash {
            display: flex;
            align-items: flex-start;
            gap: 0.6rem;
            padding: 0.85rem 1rem;
            border-radius: var(--radius-md);
            font-size: 0.835rem;
            font-weight: 500;
            margin-bottom: 1.25rem;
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

        /* ─── Footer ─── */
        .auth-footer {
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

<div class="auth-page">
    <div class="auth-wrap">

        {{-- Brand --}}
        <a href="/" class="auth-brand">
            <div class="auth-brand__icon">
                <svg viewBox="0 0 24 24"><rect x="1" y="3" width="15" height="13" rx="1"/><path d="M16 8h4l3 3v5h-7V8z"/><circle cx="5.5" cy="18.5" r="2.5"/><circle cx="18.5" cy="18.5" r="2.5"/></svg>
            </div>
            <span class="auth-brand__name">Courier <span>Management</span></span>
        </a>

        {{-- Session status (link sent confirmation) --}}
        @if(session('status'))
        <div class="flash flash--success">
            <svg viewBox="0 0 24 24"><polyline points="20 6 9 17 4 12"/></svg>
            {{ session('status') }}
        </div>
        @endif

        {{-- Card --}}
        <div class="auth-card">

            <div class="auth-card__head">
                <div class="auth-card__icon">
                    <svg viewBox="0 0 24 24"><rect x="2" y="4" width="20" height="16" rx="2"/><path d="m22 7-8.97 5.7a1.94 1.94 0 0 1-2.06 0L2 7"/></svg>
                </div>
                <div class="auth-card__title">Forgot your password?</div>
                <div class="auth-card__sub">No problem. Enter your email address and we'll send you a password reset link.</div>
            </div>

            <div class="auth-card__body">

                <form method="POST" action="{{ route('password.email') }}">
                    @csrf

                    {{-- Email --}}
                    <div class="form-group">
                        <label for="email">Email Address</label>
                        <div class="input-wrap">
                            <svg viewBox="0 0 24 24"><path d="M4 4h16c1.1 0 2 .9 2 2v12c0 1.1-.9 2-2 2H4c-1.1 0-2-.9-2-2V6c0-1.1.9-2 2-2z"/><polyline points="22,6 12,13 2,6"/></svg>
                            <input
                                type="email"
                                id="email"
                                name="email"
                                value="{{ old('email') }}"
                                placeholder="you@example.com"
                                autocomplete="email"
                                autofocus
                                class="{{ $errors->has('email') ? 'is-error' : '' }}"
                            >
                        </div>
                        @error('email')
                            <span class="field-error">{{ $message }}</span>
                        @enderror
                    </div>

                    <button type="submit" class="btn-submit">
                        <svg viewBox="0 0 24 24"><path d="M22 2 11 13"/><path d="M22 2 15 22 11 13 2 9l20-7z"/></svg>
                        Send Reset Link
                    </button>

                </form>

            </div>

            <div class="auth-card__foot">
                <div class="auth-link-row">
                    <span>Remember your password?</span>
                    <a href="{{ route('login') }}">Back to sign in</a>
                </div>
            </div>

        </div>

        <div class="auth-footer">
            © {{ date('Y') }} Courier Management System
        </div>

    </div>
</div>

</body>
</html>