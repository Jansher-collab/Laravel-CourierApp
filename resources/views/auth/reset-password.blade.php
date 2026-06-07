<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Reset Password — Courier Management</title>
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

        .auth-page {
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 2rem 1rem;
        }

        .auth-wrap { width: 100%; max-width: 420px; }

        .auth-brand {
            display: flex; align-items: center; gap: 0.65rem;
            justify-content: center; margin-bottom: 2rem;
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

        .auth-brand__name { font-size: 1.15rem; font-weight: 600; color: var(--text-primary); letter-spacing: -0.025em; }
        .auth-brand__name span { color: var(--text-muted); font-weight: 400; }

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

        .auth-card__title { font-size: 1.25rem; font-weight: 600; letter-spacing: -0.03em; color: var(--text-primary); }
        .auth-card__sub { font-size: 0.845rem; color: var(--text-secondary); margin-top: 0.4rem; line-height: 1.55; }
        .auth-card__body { padding: 1.75rem 2rem; }

        .form-group { display: flex; flex-direction: column; gap: 0.4rem; margin-bottom: 1.1rem; }

        .form-group label {
            font-size: 0.72rem; font-weight: 600;
            color: var(--text-secondary);
            text-transform: uppercase; letter-spacing: 0.07em;
        }

        .input-wrap { position: relative; }

        .input-wrap > svg {
            position: absolute; left: 0.85rem; top: 50%;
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
        .input-wrap input:focus { border-color: var(--border-strong); background: var(--card-bg); box-shadow: 0 0 0 3px rgba(0,0,0,0.05); }
        .input-wrap input.is-error { border-color: #fca5a5; background: #fff5f5; }

        .input-wrap--pw input { padding-right: 2.6rem; }

        .pw-toggle {
            position: absolute; right: 0.75rem; top: 50%;
            transform: translateY(-50%);
            background: none; border: none; cursor: pointer; padding: 0;
            display: flex; align-items: center; justify-content: center;
            color: var(--text-muted); transition: color 0.15s; z-index: 2; line-height: 0;
        }

        .pw-toggle:hover { color: var(--text-secondary); }

        .pw-toggle svg {
            display: block; width: 15px; height: 15px;
            stroke: currentColor; fill: none;
            stroke-width: 1.9; stroke-linecap: round; stroke-linejoin: round;
            position: static !important; transform: none !important;
            left: auto !important; top: auto !important;
            pointer-events: none;
        }

        .field-error {
            font-size: 0.72rem; color: #dc2626; font-weight: 500;
            display: flex; align-items: center; gap: 0.3rem;
        }

        .field-error::before {
            content: ''; width: 4px; height: 4px;
            border-radius: 50%; background: #dc2626; flex-shrink: 0;
        }

        .btn-submit {
            width: 100%; padding: 0.78rem;
            background: var(--text-primary); color: #fff;
            border: none; border-radius: var(--radius-md);
            font-size: 0.9rem; font-weight: 500; font-family: var(--font);
            cursor: pointer; transition: background 0.16s, transform 0.1s;
            display: flex; align-items: center; justify-content: center; gap: 0.5rem;
            margin-top: 0.5rem;
        }

        .btn-submit svg { width: 15px; height: 15px; stroke: currentColor; fill: none; stroke-width: 2; stroke-linecap: round; stroke-linejoin: round; }
        .btn-submit:hover { background: #2a2a28; }
        .btn-submit:active { transform: scale(0.985); }

        .auth-card__foot {
            padding: 1.25rem 2rem;
            border-top: 1px solid var(--border);
            background: var(--muted-bg);
        }

        .auth-link-row {
            display: flex; align-items: center; justify-content: center;
            gap: 0.4rem; font-size: 0.82rem; color: var(--text-muted);
        }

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
                <div class="auth-card__icon">
                    <svg viewBox="0 0 24 24"><rect x="3" y="11" width="18" height="11" rx="2"/><path d="M7 11V7a5 5 0 0 1 10 0v4"/></svg>
                </div>
                <div class="auth-card__title">Set new password</div>
                <div class="auth-card__sub">Choose a strong password for your account.</div>
            </div>

            <div class="auth-card__body">
                <form method="POST" action="{{ route('password.store') }}">
                    @csrf
                    <input type="hidden" name="token" value="{{ $request->route('token') }}">

                    {{-- Email --}}
                    <div class="form-group">
                        <label for="email">Email Address</label>
                        <div class="input-wrap">
                            <svg viewBox="0 0 24 24"><path d="M4 4h16c1.1 0 2 .9 2 2v12c0 1.1-.9 2-2 2H4c-1.1 0-2-.9-2-2V6c0-1.1.9-2 2-2z"/><polyline points="22,6 12,13 2,6"/></svg>
                            <input
                                type="email" id="email" name="email"
                                value="{{ old('email', $request->email) }}"
                                placeholder="you@example.com"
                                autocomplete="username" autofocus
                                class="{{ $errors->has('email') ? 'is-error' : '' }}"
                            >
                        </div>
                        @error('email')<span class="field-error">{{ $message }}</span>@enderror
                    </div>

                    {{-- New Password --}}
                    <div class="form-group">
                        <label for="password">New Password</label>
                        <div class="input-wrap input-wrap--pw">
                            <svg viewBox="0 0 24 24"><rect x="3" y="11" width="18" height="11" rx="2"/><path d="M7 11V7a5 5 0 0 1 10 0v4"/></svg>
                            <input
                                type="password" id="password" name="password"
                                placeholder="Min. 8 characters"
                                autocomplete="new-password"
                                class="{{ $errors->has('password') ? 'is-error' : '' }}"
                            >
                            <button type="button" class="pw-toggle" onclick="togglePw('password','eye-pw')">
                                <svg id="eye-pw" viewBox="0 0 24 24"><path d="M1 12s4-8 11-8 11 8 11 8-4 8-11 8-11-8-11-8z"/><circle cx="12" cy="12" r="3"/></svg>
                            </button>
                        </div>
                        @error('password')<span class="field-error">{{ $message }}</span>@enderror
                    </div>

                    {{-- Confirm Password --}}
                    <div class="form-group">
                        <label for="password_confirmation">Confirm Password</label>
                        <div class="input-wrap input-wrap--pw">
                            <svg viewBox="0 0 24 24"><rect x="3" y="11" width="18" height="11" rx="2"/><path d="M7 11V7a5 5 0 0 1 10 0v4"/></svg>
                            <input
                                type="password" id="password_confirmation" name="password_confirmation"
                                placeholder="Repeat new password"
                                autocomplete="new-password"
                                class="{{ $errors->has('password_confirmation') ? 'is-error' : '' }}"
                            >
                            <button type="button" class="pw-toggle" onclick="togglePw('password_confirmation','eye-confirm')">
                                <svg id="eye-confirm" viewBox="0 0 24 24"><path d="M1 12s4-8 11-8 11 8 11 8-4 8-11 8-11-8-11-8z"/><circle cx="12" cy="12" r="3"/></svg>
                            </button>
                        </div>
                        @error('password_confirmation')<span class="field-error">{{ $message }}</span>@enderror
                    </div>

                    <button type="submit" class="btn-submit">
                        <svg viewBox="0 0 24 24"><polyline points="20 6 9 17 4 12"/></svg>
                        Reset Password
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

        <div class="auth-footer">© {{ date('Y') }} Courier Management System</div>

    </div>
</div>

<script>
function togglePw(inputId, eyeId) {
    const input  = document.getElementById(inputId);
    const eye    = document.getElementById(eyeId);
    const isText = input.type === 'text';
    input.type   = isText ? 'password' : 'text';
    eye.innerHTML = isText
        ? '<path d="M1 12s4-8 11-8 11 8 11 8-4 8-11 8-11-8-11-8z"/><circle cx="12" cy="12" r="3"/>'
        : '<path d="M17.94 17.94A10.07 10.07 0 0 1 12 20c-7 0-11-8-11-8a18.45 18.45 0 0 1 5.06-5.94"/><path d="M9.9 4.24A9.12 9.12 0 0 1 12 4c7 0 11 8 11 8a18.5 18.5 0 0 1-2.16 3.19"/><line x1="1" y1="1" x2="23" y2="23"/>';
}
</script>
</body>
</html>