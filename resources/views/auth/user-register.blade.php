<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Register — Courier Management</title>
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
        }

        /* ─── Page layout ─── */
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

        .auth-brand__name span {
            color: var(--text-muted);
            font-weight: 400;
        }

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

        .auth-card__title {
            font-size: 1.25rem;
            font-weight: 600;
            letter-spacing: -0.03em;
            color: var(--text-primary);
        }

        .auth-card__sub {
            font-size: 0.845rem;
            color: var(--text-secondary);
            margin-top: 0.3rem;
        }

        .auth-card__body {
            padding: 1.75rem 2rem;
        }

        /* ─── Form ─── */
        .form-group {
            display: flex;
            flex-direction: column;
            gap: 0.4rem;
            margin-bottom: 1.1rem;
        }

        .form-group:last-of-type { margin-bottom: 0; }

        .form-group label {
            font-size: 0.72rem;
            font-weight: 600;
            color: var(--text-secondary);
            text-transform: uppercase;
            letter-spacing: 0.07em;
        }

        .input-wrap { position: relative; }

        .input-wrap svg {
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

        /* password toggle */
        .pw-toggle {
            position: absolute;
            right: 0.75rem; top: 50%;
            transform: translateY(-50%);
            background: none; border: none;
            cursor: pointer; padding: 0;
            color: var(--text-muted);
            display: flex; align-items: center;
            transition: color 0.15s;
        }

        .pw-toggle:hover { color: var(--text-secondary); }

        .pw-toggle svg {
            width: 14px; height: 14px;
            stroke: currentColor; fill: none;
            stroke-width: 1.9; stroke-linecap: round; stroke-linejoin: round;
            position: static;
            transform: none;
        }

        .input-wrap--pw input { padding-right: 2.5rem; }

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
            margin-top: 1.5rem;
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
            display: flex;
            flex-direction: column;
            gap: 0.6rem;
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

        .auth-divider {
            display: flex;
            align-items: center;
            gap: 0.75rem;
            color: var(--text-muted);
            font-size: 0.75rem;
        }

        .auth-divider::before,
        .auth-divider::after {
            content: '';
            flex: 1;
            height: 1px;
            background: var(--border);
        }

        /* ─── Flash / Error ─── */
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

        .flash--error { background: #fef2f2; color: #b91c1c; border-color: #fecaca; }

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

        /* ─── Footer note ─── */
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

        {{-- Validation errors --}}
        @if($errors->any())
        <div class="flash flash--error">
            <svg viewBox="0 0 24 24"><circle cx="12" cy="12" r="10"/><line x1="15" y1="9" x2="9" y2="15"/><line x1="9" y1="9" x2="15" y2="15"/></svg>
            <div>Please fix the errors below and try again.</div>
        </div>
        @endif

        {{-- Card --}}
        <div class="auth-card">

            <div class="auth-card__head">
                <div class="auth-card__title">Create an account</div>
                <div class="auth-card__sub">Sign up to start sending parcels</div>
            </div>

            <div class="auth-card__body">

                <form method="POST" action="{{ route('register') }}">
                    @csrf

                    {{-- Name --}}
                    <div class="form-group">
                        <label for="name">Full Name</label>
                        <div class="input-wrap">
                            <svg viewBox="0 0 24 24"><path d="M20 21v-2a4 4 0 0 0-4-4H8a4 4 0 0 0-4 4v2"/><circle cx="12" cy="7" r="4"/></svg>
                            <input
                                type="text"
                                id="name"
                                name="name"
                                value="{{ old('name') }}"
                                placeholder="John Doe"
                                autocomplete="name"
                                autofocus
                                class="{{ $errors->has('name') ? 'is-error' : '' }}"
                            >
                        </div>
                        @error('name')
                            <span class="field-error">{{ $message }}</span>
                        @enderror
                    </div>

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
                                class="{{ $errors->has('email') ? 'is-error' : '' }}"
                            >
                        </div>
                        @error('email')
                            <span class="field-error">{{ $message }}</span>
                        @enderror
                    </div>

                    {{-- Password --}}
                    <div class="form-group">
                        <label for="password">Password</label>
                        <div class="input-wrap input-wrap--pw">
                            <svg viewBox="0 0 24 24"><rect x="3" y="11" width="18" height="11" rx="2"/><path d="M7 11V7a5 5 0 0 1 10 0v4"/></svg>
                            <input
                                type="password"
                                id="password"
                                name="password"
                                placeholder="Min. 8 characters"
                                autocomplete="new-password"
                                class="{{ $errors->has('password') ? 'is-error' : '' }}"
                            >
                            <button type="button" class="pw-toggle" onclick="togglePw('password', 'pw-eye-1')">
                                <svg id="pw-eye-1" viewBox="0 0 24 24"><path d="M1 12s4-8 11-8 11 8 11 8-4 8-11 8-11-8-11-8z"/><circle cx="12" cy="12" r="3"/></svg>
                            </button>
                        </div>
                        @error('password')
                            <span class="field-error">{{ $message }}</span>
                        @enderror
                    </div>

                    {{-- Confirm Password --}}
                    <div class="form-group">
                        <label for="password_confirmation">Confirm Password</label>
                        <div class="input-wrap input-wrap--pw">
                            <svg viewBox="0 0 24 24"><rect x="3" y="11" width="18" height="11" rx="2"/><path d="M7 11V7a5 5 0 0 1 10 0v4"/></svg>
                            <input
                                type="password"
                                id="password_confirmation"
                                name="password_confirmation"
                                placeholder="Repeat your password"
                                autocomplete="new-password"
                                class="{{ $errors->has('password_confirmation') ? 'is-error' : '' }}"
                            >
                            <button type="button" class="pw-toggle" onclick="togglePw('password_confirmation', 'pw-eye-2')">
                                <svg id="pw-eye-2" viewBox="0 0 24 24"><path d="M1 12s4-8 11-8 11 8 11 8-4 8-11 8-11-8-11-8z"/><circle cx="12" cy="12" r="3"/></svg>
                            </button>
                        </div>
                        @error('password_confirmation')
                            <span class="field-error">{{ $message }}</span>
                        @enderror
                    </div>

                    <button type="submit" class="btn-submit">
                        <svg viewBox="0 0 24 24"><path d="M16 21v-2a4 4 0 0 0-4-4H5a4 4 0 0 0-4 4v2"/><circle cx="8.5" cy="7" r="4"/><line x1="20" y1="8" x2="20" y2="14"/><line x1="23" y1="11" x2="17" y2="11"/></svg>
                        Create Account
                    </button>

                </form>

            </div>

            <div class="auth-card__foot">
                <div class="auth-link-row">
                    <span>Already have an account?</span>
                    <a href="{{ route('login') }}">Sign in</a>
                </div>
                <div class="auth-divider">or</div>
                <div class="auth-link-row">
                    <span>Delivery agent?</span>
                    <a href="{{ route('agent.register') }}">Apply as agent</a>
                </div>
            </div>

        </div>

        <div class="auth-footer">
            © {{ date('Y') }} Courier Management System
        </div>

    </div>
</div>

<script>
function togglePw(inputId, eyeId) {
    const input = document.getElementById(inputId);
    const eye   = document.getElementById(eyeId);
    const isText = input.type === 'text';
    input.type = isText ? 'password' : 'text';
    eye.innerHTML = isText
        ? '<path d="M1 12s4-8 11-8 11 8 11 8-4 8-11 8-11-8-11-8z"/><circle cx="12" cy="12" r="3"/>'
        : '<path d="M17.94 17.94A10.07 10.07 0 0 1 12 20c-7 0-11-8-11-8a18.45 18.45 0 0 1 5.06-5.94"/><path d="M9.9 4.24A9.12 9.12 0 0 1 12 4c7 0 11 8 11 8a18.5 18.5 0 0 1-2.16 3.19"/><line x1="1" y1="1" x2="23" y2="23"/>';
}
</script>

</body>
</html>