<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Agent Registration — Courier Management</title>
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
            --radius-sm:     8px;
            --radius-md:     12px;
            --radius-lg:     18px;
            --shadow-md:     0 4px 16px rgba(0,0,0,0.08), 0 1px 3px rgba(0,0,0,0.04);
        }

        html, body { font-family: var(--font); background: var(--page-bg); min-height: 100vh; color: var(--text-primary); -webkit-font-smoothing: antialiased; }

        .auth-page { min-height: 100vh; display: flex; align-items: center; justify-content: center; padding: 2rem 1rem; }
        .auth-wrap { width: 100%; max-width: 500px; }

        .auth-brand { display: flex; align-items: center; gap: 0.65rem; justify-content: center; margin-bottom: 2rem; text-decoration: none; animation: fadeUp 0.4s ease both; }
        .auth-brand__icon { width: 38px; height: 38px; background: var(--text-primary); border-radius: var(--radius-md); display: flex; align-items: center; justify-content: center; }
        .auth-brand__icon svg { width: 18px; height: 18px; stroke: #fff; fill: none; stroke-width: 1.8; stroke-linecap: round; stroke-linejoin: round; }
        .auth-brand__name { font-size: 1.15rem; font-weight: 600; color: var(--text-primary); letter-spacing: -0.025em; }
        .auth-brand__name span { color: var(--text-muted); font-weight: 400; }

        .auth-card { background: var(--card-bg); border: 1px solid var(--border); border-radius: var(--radius-lg); box-shadow: var(--shadow-md); overflow: hidden; animation: fadeUp 0.45s ease 0.05s both; }
        .auth-card__head { padding: 1.75rem 2rem 1.5rem; border-bottom: 1px solid var(--border); }
        .auth-card__title { font-size: 1.25rem; font-weight: 600; letter-spacing: -0.03em; color: var(--text-primary); }
        .auth-card__sub { font-size: 0.845rem; color: var(--text-secondary); margin-top: 0.3rem; }
        .auth-card__body { padding: 1.75rem 2rem; }

        .section-label { font-size: 0.7rem; font-weight: 600; text-transform: uppercase; letter-spacing: 0.08em; color: var(--text-muted); margin: 1.4rem 0 0.9rem; display: flex; align-items: center; gap: 0.6rem; }
        .section-label:first-child { margin-top: 0; }
        .section-label::after { content: ''; flex: 1; height: 1px; background: var(--border); }

        .form-grid { display: grid; grid-template-columns: 1fr 1fr; gap: 0 1rem; }
        .form-grid .form-group--full { grid-column: 1 / -1; }

        .form-group { display: flex; flex-direction: column; gap: 0.4rem; margin-bottom: 1.1rem; }
        .form-group label { font-size: 0.72rem; font-weight: 600; color: var(--text-secondary); text-transform: uppercase; letter-spacing: 0.07em; }

        .input-wrap { position: relative; display: block; }

        .input-wrap > svg { position: absolute; left: 0.85rem; top: 50%; transform: translateY(-50%); width: 14px; height: 14px; stroke: var(--text-muted); fill: none; stroke-width: 1.9; stroke-linecap: round; stroke-linejoin: round; pointer-events: none; z-index: 1; }

        .input-wrap input { width: 100%; padding: 0.72rem 0.9rem 0.72rem 2.5rem; border: 1px solid var(--border); border-radius: var(--radius-md); background: var(--muted-bg); font-family: var(--font); font-size: 0.875rem; color: var(--text-primary); outline: none; transition: border-color 0.15s, box-shadow 0.15s, background 0.15s; }
        .input-wrap input::placeholder { color: var(--text-muted); }
        .input-wrap input:focus { border-color: var(--border-strong); background: var(--card-bg); box-shadow: 0 0 0 3px rgba(0,0,0,0.05); }
        .input-wrap input.is-error { border-color: #fca5a5; background: #fff5f5; }
        .input-wrap--pw input { padding-right: 2.6rem; }

        .pw-toggle { position: absolute; right: 0.75rem; top: 50%; transform: translateY(-50%); background: none; border: none; cursor: pointer; padding: 0; display: flex; align-items: center; justify-content: center; color: var(--text-muted); transition: color 0.15s; z-index: 2; line-height: 0; }
        .pw-toggle:hover { color: var(--text-secondary); }
        .pw-toggle svg { display: block; width: 15px; height: 15px; stroke: currentColor; fill: none; stroke-width: 1.9; stroke-linecap: round; stroke-linejoin: round; position: static !important; transform: none !important; left: auto !important; top: auto !important; pointer-events: none; }

        .field-error { font-size: 0.72rem; color: #dc2626; font-weight: 500; display: flex; align-items: center; gap: 0.3rem; }
        .field-error::before { content: ''; width: 4px; height: 4px; border-radius: 50%; background: #dc2626; flex-shrink: 0; }

        .btn-submit { width: 100%; padding: 0.78rem; background: var(--text-primary); color: #fff; border: none; border-radius: var(--radius-md); font-size: 0.9rem; font-weight: 500; font-family: var(--font); cursor: pointer; transition: background 0.16s, transform 0.1s; display: flex; align-items: center; justify-content: center; gap: 0.5rem; margin-top: 1.5rem; }
        .btn-submit svg { width: 15px; height: 15px; stroke: currentColor; fill: none; stroke-width: 2; stroke-linecap: round; stroke-linejoin: round; }
        .btn-submit:hover { background: #2a2a28; }
        .btn-submit:active { transform: scale(0.985); }

        .auth-card__foot { padding: 1.25rem 2rem; border-top: 1px solid var(--border); background: var(--muted-bg); display: flex; flex-direction: column; gap: 0.6rem; }
        .auth-link-row { display: flex; align-items: center; justify-content: center; gap: 0.4rem; font-size: 0.82rem; color: var(--text-muted); }
        .auth-link-row a { color: var(--text-primary); font-weight: 500; text-decoration: none; transition: opacity 0.15s; }
        .auth-link-row a:hover { opacity: 0.7; }
        .auth-divider { display: flex; align-items: center; gap: 0.75rem; color: var(--text-muted); font-size: 0.75rem; }
        .auth-divider::before, .auth-divider::after { content: ''; flex: 1; height: 1px; background: var(--border); }

        .flash { display: flex; align-items: flex-start; gap: 0.6rem; padding: 0.85rem 1rem; border-radius: var(--radius-md); font-size: 0.835rem; font-weight: 500; margin-bottom: 1.25rem; border: 1px solid transparent; animation: fadeUp 0.3s ease both; }
        .flash svg { width: 15px; height: 15px; stroke: currentColor; fill: none; stroke-width: 2; stroke-linecap: round; stroke-linejoin: round; flex-shrink: 0; margin-top: 1px; }
        .flash--error { background: #fef2f2; color: #b91c1c; border-color: #fecaca; }

        .auth-footer { text-align: center; margin-top: 1.5rem; font-size: 0.775rem; color: var(--text-muted); animation: fadeUp 0.45s ease 0.1s both; }

        @keyframes fadeUp { from { opacity: 0; transform: translateY(12px); } to { opacity: 1; transform: translateY(0); } }

        @media (max-width: 500px) { .form-grid { grid-template-columns: 1fr; } .auth-card__body { padding: 1.5rem; } }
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

        @if(session('error'))
        <div class="flash flash--error">
            <svg viewBox="0 0 24 24"><circle cx="12" cy="12" r="10"/><line x1="15" y1="9" x2="9" y2="15"/><line x1="9" y1="9" x2="15" y2="15"/></svg>
            {{ session('error') }}
        </div>
        @endif

        <div class="auth-card">

            <div class="auth-card__head">
                <div class="auth-card__title">Apply as Delivery Agent</div>
                <div class="auth-card__sub">Fill in your details to submit an agent application</div>
            </div>

            <div class="auth-card__body">
                <form method="POST" action="{{ route('agent.register.submit') }}">
                    @csrf

                    {{-- Personal Info --}}
                    <div class="section-label">Personal Information</div>
                    <div class="form-grid">

                        <div class="form-group">
                            <label for="name">Full Name</label>
                            <div class="input-wrap">
                                <svg viewBox="0 0 24 24"><path d="M20 21v-2a4 4 0 0 0-4-4H8a4 4 0 0 0-4 4v2"/><circle cx="12" cy="7" r="4"/></svg>
                                <input type="text" id="name" name="name" value="{{ old('name') }}" placeholder="John Doe" autofocus autocomplete="name" class="{{ $errors->has('name') ? 'is-error' : '' }}">
                            </div>
                            @error('name')<span class="field-error">{{ $message }}</span>@enderror
                        </div>

                        <div class="form-group">
                            <label for="phone">Phone Number</label>
                            <div class="input-wrap">
                                <svg viewBox="0 0 24 24"><path d="M22 16.92v3a2 2 0 0 1-2.18 2 19.79 19.79 0 0 1-8.63-3.07A19.5 19.5 0 0 1 4.69 12 19.79 19.79 0 0 1 1.58 3.38 2 2 0 0 1 3.55 1h3a2 2 0 0 1 2 1.72c.127.96.361 1.903.7 2.81a2 2 0 0 1-.45 2.11L7.91 8.5a16 16 0 0 0 5.55 5.55l.91-.91a2 2 0 0 1 2.11-.45c.907.339 1.85.573 2.81.7A2 2 0 0 1 21 16.92z"/></svg>
                                <input type="tel" id="phone" name="phone" value="{{ old('phone') }}" placeholder="+92 300 0000000" autocomplete="tel" class="{{ $errors->has('phone') ? 'is-error' : '' }}">
                            </div>
                            @error('phone')<span class="field-error">{{ $message }}</span>@enderror
                        </div>

                        <div class="form-group form-group--full">
                            <label for="email">Email Address</label>
                            <div class="input-wrap">
                                <svg viewBox="0 0 24 24"><path d="M4 4h16c1.1 0 2 .9 2 2v12c0 1.1-.9 2-2 2H4c-1.1 0-2-.9-2-2V6c0-1.1.9-2 2-2z"/><polyline points="22,6 12,13 2,6"/></svg>
                                <input type="email" id="email" name="email" value="{{ old('email') }}" placeholder="you@example.com" autocomplete="email" class="{{ $errors->has('email') ? 'is-error' : '' }}">
                            </div>
                            @error('email')<span class="field-error">{{ $message }}</span>@enderror
                        </div>

                    </div>

                    {{-- Branch Info --}}
                    <div class="section-label">Branch Information</div>
                    <div class="form-grid">

                        <div class="form-group">
                            <label for="branch_name">Branch Name</label>
                            <div class="input-wrap">
                                <svg viewBox="0 0 24 24"><path d="M3 9l9-7 9 7v11a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2z"/><polyline points="9 22 9 12 15 12 15 22"/></svg>
                                <input type="text" id="branch_name" name="branch_name" value="{{ old('branch_name') }}" placeholder="Main Branch" class="{{ $errors->has('branch_name') ? 'is-error' : '' }}">
                            </div>
                            @error('branch_name')<span class="field-error">{{ $message }}</span>@enderror
                        </div>

                        <div class="form-group">
                            <label for="city">City</label>
                            <div class="input-wrap">
                                <svg viewBox="0 0 24 24"><path d="M21 10c0 7-9 13-9 13s-9-6-9-13a9 9 0 0 1 18 0z"/><circle cx="12" cy="10" r="3"/></svg>
                                <input type="text" id="city" name="city" value="{{ old('city') }}" placeholder="Karachi" class="{{ $errors->has('city') ? 'is-error' : '' }}">
                            </div>
                            @error('city')<span class="field-error">{{ $message }}</span>@enderror
                        </div>

                        <div class="form-group">
                            <label for="region">Region <span style="color:var(--text-muted);font-weight:400;text-transform:none">(optional)</span></label>
                            <div class="input-wrap">
                                <svg viewBox="0 0 24 24"><polygon points="3 11 22 2 13 21 11 13 3 11"/></svg>
                                <input type="text" id="region" name="region" value="{{ old('region') }}" placeholder="Sindh" class="{{ $errors->has('region') ? 'is-error' : '' }}">
                            </div>
                            @error('region')<span class="field-error">{{ $message }}</span>@enderror
                        </div>

                        <div class="form-group">
                            <label for="address">Address <span style="color:var(--text-muted);font-weight:400;text-transform:none">(optional)</span></label>
                            <div class="input-wrap">
                                <svg viewBox="0 0 24 24"><path d="M21 10c0 7-9 13-9 13s-9-6-9-13a9 9 0 0 1 18 0z"/><circle cx="12" cy="10" r="3"/></svg>
                                <input type="text" id="address" name="address" value="{{ old('address') }}" placeholder="Street, Area" class="{{ $errors->has('address') ? 'is-error' : '' }}">
                            </div>
                            @error('address')<span class="field-error">{{ $message }}</span>@enderror
                        </div>

                    </div>

                    {{-- Security --}}
                    <div class="section-label">Account Security</div>
                    <div class="form-grid">

                        <div class="form-group">
                            <label for="password">Password</label>
                            <div class="input-wrap input-wrap--pw">
                                <svg viewBox="0 0 24 24"><rect x="3" y="11" width="18" height="11" rx="2"/><path d="M7 11V7a5 5 0 0 1 10 0v4"/></svg>
                                <input type="password" id="password" name="password" placeholder="Min. 8 characters" autocomplete="new-password" class="{{ $errors->has('password') ? 'is-error' : '' }}">
                                <button type="button" class="pw-toggle" onclick="togglePw('password','pw-eye')">
                                    <svg id="pw-eye" viewBox="0 0 24 24"><path d="M1 12s4-8 11-8 11 8 11 8-4 8-11 8-11-8-11-8z"/><circle cx="12" cy="12" r="3"/></svg>
                                </button>
                            </div>
                            @error('password')<span class="field-error">{{ $message }}</span>@enderror
                        </div>

                        <div class="form-group">
                            <label for="password_confirmation">Confirm Password</label>
                            <div class="input-wrap input-wrap--pw">
                                <svg viewBox="0 0 24 24"><rect x="3" y="11" width="18" height="11" rx="2"/><path d="M7 11V7a5 5 0 0 1 10 0v4"/></svg>
                                <input type="password" id="password_confirmation" name="password_confirmation" placeholder="Repeat password" autocomplete="new-password" class="{{ $errors->has('password_confirmation') ? 'is-error' : '' }}">
                                <button type="button" class="pw-toggle" onclick="togglePw('password_confirmation','pw-eye-confirm')">
                                    <svg id="pw-eye-confirm" viewBox="0 0 24 24"><path d="M1 12s4-8 11-8 11 8 11 8-4 8-11 8-11-8-11-8z"/><circle cx="12" cy="12" r="3"/></svg>
                                </button>
                            </div>
                            @error('password_confirmation')<span class="field-error">{{ $message }}</span>@enderror
                        </div>

                    </div>

                    <button type="submit" class="btn-submit">
                        <svg viewBox="0 0 24 24"><path d="M16 21v-2a4 4 0 0 0-4-4H6a4 4 0 0 0-4 4v2"/><circle cx="9" cy="7" r="4"/><line x1="19" y1="8" x2="19" y2="14"/><line x1="22" y1="11" x2="16" y2="11"/></svg>
                        Submit Application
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
                    <span>Not an agent?</span>
                    <a href="{{ route('register') }}">Register as customer</a>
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