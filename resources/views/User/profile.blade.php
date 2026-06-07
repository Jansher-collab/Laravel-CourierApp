@extends('layouts.user')
@section('title', 'My Profile')

@section('content')
<style>
    @import url('https://fonts.googleapis.com/css2?family=Geist:wght@300;400;500;600&family=Geist+Mono:wght@400;500&display=swap');
    *, *::before, *::after { box-sizing: border-box; margin: 0; padding: 0; }
    :root {
        --page-bg: #f0efe9; --card-bg: #ffffff; --muted-bg: #f7f6f2;
        --border: #e6e5df; --border-strong: #d0cfc9;
        --text-primary: #111110; --text-secondary: #6b6a65; --text-muted: #b0aea8;
        --font: 'Geist', system-ui, sans-serif; --font-mono: 'Geist Mono', monospace;
        --radius-sm: 8px; --radius-md: 12px; --radius-lg: 18px;
        --shadow-sm: 0 1px 2px rgba(0,0,0,0.04), 0 2px 8px rgba(0,0,0,0.04);
    }
    .page { font-family: var(--font); background: var(--page-bg); min-height: 100vh; padding: 2.25rem 2.5rem 4rem; color: var(--text-primary); }

    /* Header */
    .page-header { display: flex; align-items: center; gap: 1rem; margin-bottom: 2rem; animation: fadeUp 0.4s ease both; }
    .back-btn { display: inline-flex; align-items: center; justify-content: center; width: 34px; height: 34px; border-radius: var(--radius-md); background: var(--card-bg); border: 1px solid var(--border); color: var(--text-secondary); text-decoration: none; transition: all 0.16s ease; box-shadow: var(--shadow-sm); flex-shrink: 0; }
    .back-btn svg { width: 15px; height: 15px; stroke: currentColor; fill: none; stroke-width: 2; stroke-linecap: round; stroke-linejoin: round; }
    .back-btn:hover { background: var(--muted-bg); border-color: var(--border-strong); transform: translateX(-2px); }
    .page-header__title { font-size: 1.6rem; font-weight: 600; letter-spacing: -0.035em; line-height: 1.15; }
    .page-header__sub { margin-top: 0.3rem; font-size: 0.875rem; color: var(--text-secondary); }

    /* Layout */
    .profile-layout { display: grid; grid-template-columns: 1fr 300px; gap: 1.25rem; align-items: start; animation: fadeUp 0.45s ease 0.08s both; }

    /* Avatar card */
    .avatar-card { background: var(--card-bg); border: 1px solid var(--border); border-radius: var(--radius-lg); overflow: hidden; box-shadow: var(--shadow-sm); margin-bottom: 1rem; }
    .avatar-card__body { padding: 2rem 1.5rem; display: flex; flex-direction: column; align-items: center; text-align: center; }
    .avatar { width: 72px; height: 72px; border-radius: 50%; background: var(--text-primary); display: flex; align-items: center; justify-content: center; margin-bottom: 1rem; flex-shrink: 0; }
    .avatar__initials { font-size: 1.5rem; font-weight: 600; color: #fff; letter-spacing: -0.03em; font-family: var(--font); }
    .avatar-name { font-size: 1.1rem; font-weight: 600; letter-spacing: -0.02em; color: var(--text-primary); }
    .avatar-email { font-size: 0.8rem; color: var(--text-muted); font-family: var(--font-mono); margin-top: 0.3rem; }
    .avatar-card__foot { padding: 0.9rem 1.5rem; border-top: 1px solid var(--border); background: var(--muted-bg); display: flex; align-items: center; justify-content: center; gap: 0.5rem; }
    .member-since { font-size: 0.75rem; color: var(--text-muted); font-family: var(--font-mono); display: flex; align-items: center; gap: 0.4rem; }
    .member-since svg { width: 12px; height: 12px; stroke: var(--text-muted); fill: none; stroke-width: 2; stroke-linecap: round; stroke-linejoin: round; }

    /* Form card */
    .form-card { background: var(--card-bg); border: 1px solid var(--border); border-radius: var(--radius-lg); overflow: hidden; box-shadow: var(--shadow-sm); margin-bottom: 1.25rem; }
    .form-card:last-child { margin-bottom: 0; }
    .form-card__head { padding: 1.3rem 1.6rem 1.15rem; border-bottom: 1px solid var(--border); display: flex; align-items: center; gap: 0.55rem; }
    .form-card__title { font-size: 0.95rem; font-weight: 600; letter-spacing: -0.02em; display: flex; align-items: center; gap: 0.55rem; }
    .form-card__title svg { width: 15px; height: 15px; stroke: var(--text-muted); fill: none; stroke-width: 1.9; stroke-linecap: round; stroke-linejoin: round; }
    .form-card__body { padding: 1.5rem 1.6rem; }
    .form-card__foot { padding: 1.1rem 1.6rem; border-top: 1px solid var(--border); background: var(--muted-bg); display: flex; align-items: center; gap: 0.6rem; }

    /* Section label */
    .section-label { grid-column: 1 / -1; font-size: 0.7rem; font-weight: 600; text-transform: uppercase; letter-spacing: 0.09em; color: var(--text-muted); padding-bottom: 0.6rem; border-bottom: 1px solid var(--border); margin-bottom: 0.1rem; display: flex; align-items: center; gap: 0.4rem; }
    .section-label svg { width: 11px; height: 11px; stroke: var(--text-muted); fill: none; stroke-width: 2; stroke-linecap: round; stroke-linejoin: round; }

    /* Form grid */
    .form-grid { display: grid; grid-template-columns: 1fr 1fr; gap: 1.1rem; }
    .form-group { display: flex; flex-direction: column; gap: 0.4rem; }
    .form-group--full { grid-column: 1 / -1; }
    .form-group label { font-size: 0.72rem; font-weight: 600; color: var(--text-secondary); text-transform: uppercase; letter-spacing: 0.07em; }
    .label-required { color: #dc2626; font-size: 0.65rem; }
    .form-group input { padding: 0.62rem 0.95rem; border: 1px solid var(--border); border-radius: var(--radius-md); background: var(--muted-bg); font-family: var(--font); font-size: 0.845rem; color: var(--text-primary); outline: none; transition: border-color 0.15s, box-shadow 0.15s, background 0.15s; width: 100%; -webkit-appearance: none; }
    .form-group input::placeholder { color: var(--text-muted); }
    .form-group input:focus { border-color: var(--border-strong); background: var(--card-bg); box-shadow: 0 0 0 3px rgba(0,0,0,0.05); }
    .form-group input.is-error { border-color: #fca5a5; background: #fff5f5; }
    .field-error { font-size: 0.72rem; color: #dc2626; font-weight: 500; margin-top: 1px; display: flex; align-items: center; gap: 0.3rem; }
    .field-error::before { content: ''; width: 4px; height: 4px; border-radius: 50%; background: #dc2626; flex-shrink: 0; }
    .field-hint { font-size: 0.72rem; color: var(--text-muted); font-family: var(--font-mono); margin-top: 1px; }

    /* Password toggle */
    .pw-wrap { position: relative; }
    .pw-wrap input { padding-right: 2.5rem !important; }
    .pw-toggle { position: absolute; right: 0.75rem; top: 50%; transform: translateY(-50%); background: none; border: none; cursor: pointer; padding: 0; color: var(--text-muted); display: flex; align-items: center; transition: color 0.15s; }
    .pw-toggle:hover { color: var(--text-secondary); }
    .pw-toggle svg { width: 14px; height: 14px; stroke: currentColor; fill: none; stroke-width: 1.9; stroke-linecap: round; stroke-linejoin: round; }

    /* Password strength */
    .pw-strength { display: flex; gap: 3px; margin-top: 6px; }
    .pw-strength__bar { height: 3px; flex: 1; border-radius: 99px; background: var(--border); transition: background 0.25s; }
    .pw-strength__bar.weak   { background: #dc2626; }
    .pw-strength__bar.medium { background: #d97706; }
    .pw-strength__bar.strong { background: #16a34a; }
    .pw-strength__label { font-size: 0.7rem; color: var(--text-muted); margin-top: 3px; font-family: var(--font-mono); min-height: 1em; }

    /* Buttons */
    .action-btn { display: inline-flex; align-items: center; gap: 0.5rem; padding: 0.62rem 1.25rem; border-radius: var(--radius-md); font-size: 0.845rem; font-weight: 500; font-family: var(--font); text-decoration: none; border: 1px solid transparent; transition: all 0.18s ease; cursor: pointer; white-space: nowrap; line-height: 1; }
    .action-btn svg { width: 14px; height: 14px; stroke: currentColor; fill: none; stroke-width: 2; stroke-linecap: round; stroke-linejoin: round; flex-shrink: 0; }
    .action-btn:active { transform: scale(0.975); }
    .btn--primary { background: var(--text-primary); color: #fff; border-color: var(--text-primary); }
    .btn--primary:hover { background: #2a2a28; }
    .btn--ghost { background: var(--card-bg); color: var(--text-secondary); border-color: var(--border); box-shadow: var(--shadow-sm); }
    .btn--ghost:hover { background: var(--muted-bg); border-color: var(--border-strong); color: var(--text-primary); }

    /* Alerts */
    .alert { border-radius: var(--radius-md); padding: 0.8rem 1rem; margin-bottom: 1.25rem; font-size: 0.845rem; display: flex; align-items: center; gap: 0.5rem; animation: fadeUp 0.3s ease both; }
    .alert svg { width: 14px; height: 14px; stroke: currentColor; fill: none; stroke-width: 2; stroke-linecap: round; stroke-linejoin: round; flex-shrink: 0; }
    .alert-success { background: #edfaf3; border: 1px solid #bbf7d0; color: #166534; }
    .alert-error   { background: #fef2f2; border: 1px solid #fecaca; color: #b91c1c; }

    /* Stats in side panel */
    .info-card { background: var(--card-bg); border: 1px solid var(--border); border-radius: var(--radius-lg); overflow: hidden; box-shadow: var(--shadow-sm); margin-bottom: 1rem; }
    .info-card:last-child { margin-bottom: 0; }
    .info-card__head { padding: 1rem 1.25rem 0.9rem; border-bottom: 1px solid var(--border); font-size: 0.78rem; font-weight: 600; color: var(--text-secondary); text-transform: uppercase; letter-spacing: 0.07em; display: flex; align-items: center; gap: 0.4rem; }
    .info-card__head svg { width: 13px; height: 13px; stroke: var(--text-muted); fill: none; stroke-width: 2; stroke-linecap: round; stroke-linejoin: round; }
    .info-card__body { padding: 1.1rem 1.25rem; }
    .meta-row { display: flex; justify-content: space-between; align-items: center; padding: 0.5rem 0; border-bottom: 1px solid var(--border); font-size: 0.82rem; gap: 0.5rem; }
    .meta-row:last-child { border-bottom: none; padding-bottom: 0; }
    .meta-row:first-child { padding-top: 0; }
    .meta-key { color: var(--text-muted); font-size: 0.78rem; }
    .meta-val { color: var(--text-primary); font-weight: 500; font-family: var(--font-mono); font-size: 0.8rem; text-align: right; }

    /* Errors banner */
    .errors-banner { background: #fef2f2; border: 1px solid #fecaca; border-radius: var(--radius-md); padding: 0.9rem 1.1rem; margin-bottom: 1.25rem; display: flex; gap: 0.7rem; animation: fadeUp 0.3s ease both; }
    .errors-banner svg { width: 15px; height: 15px; stroke: #dc2626; fill: none; stroke-width: 2; stroke-linecap: round; stroke-linejoin: round; flex-shrink: 0; margin-top: 1px; }
    .errors-banner ul { list-style: none; display: flex; flex-direction: column; gap: 0.25rem; }
    .errors-banner li { font-size: 0.82rem; color: #b91c1c; font-weight: 500; }

    /* Optional pw note */
    .pw-optional-note { font-size: 0.72rem; color: var(--text-muted); font-family: var(--font-mono); padding: 0.6rem 0.85rem; background: var(--muted-bg); border: 1px solid var(--border); border-radius: var(--radius-md); grid-column: 1 / -1; display: flex; align-items: center; gap: 0.45rem; }
    .pw-optional-note svg { width: 12px; height: 12px; stroke: var(--text-muted); fill: none; stroke-width: 2; stroke-linecap: round; stroke-linejoin: round; flex-shrink: 0; }

    @keyframes fadeUp { from { opacity: 0; transform: translateY(12px); } to { opacity: 1; transform: translateY(0); } }
    @media (max-width: 1100px) { .page { padding: 2rem 2rem 4rem; } .profile-layout { grid-template-columns: 1fr; } }
    @media (max-width: 768px) { .page { padding: 1.5rem 1.25rem 3rem; } .form-grid { grid-template-columns: 1fr; } .form-group--full { grid-column: 1; } }
    @media (max-width: 540px) { .page { padding: 1.25rem 1rem 3rem; } .page-header__title { font-size: 1.35rem; } }
</style>

<div class="page">

    @if($errors->any())
    <div class="errors-banner">
        <svg viewBox="0 0 24 24"><circle cx="12" cy="12" r="10"/><line x1="12" y1="8" x2="12" y2="12"/><line x1="12" y1="16" x2="12.01" y2="16"/></svg>
        <ul>@foreach($errors->all() as $e)<li>{{ $e }}</li>@endforeach</ul>
    </div>
    @endif

    <div class="page-header">
        <a href="{{ route('user.dashboard') }}" class="back-btn">
            <svg viewBox="0 0 24 24"><polyline points="15 18 9 12 15 6"/></svg>
        </a>
        <div>
            <h1 class="page-header__title">My Profile</h1>
            <p class="page-header__sub">Manage your account information</p>
        </div>
    </div>

    <div class="profile-layout">

        <div>
            {{-- Profile Info Form --}}
            <div class="form-card">
                <div class="form-card__head">
                    <div class="form-card__title">
                        <svg viewBox="0 0 24 24"><path d="M20 21v-2a4 4 0 0 0-4-4H8a4 4 0 0 0-4 4v2"/><circle cx="12" cy="7" r="4"/></svg>
                        Personal Information
                    </div>
                </div>
                <div class="form-card__body">
                    <form method="POST" action="{{ route('user.profile.update') }}" id="profile-form">
                        @csrf
                        @method('PUT')
                        <div class="form-grid">

                            <div class="section-label">
                                <svg viewBox="0 0 24 24"><path d="M20 21v-2a4 4 0 0 0-4-4H8a4 4 0 0 0-4 4v2"/><circle cx="12" cy="7" r="4"/></svg>
                                Account Details
                            </div>

                            <div class="form-group">
                                <label>Full Name <span class="label-required">*</span></label>
                                <input type="text" name="name" value="{{ old('name', auth()->user()->name) }}" placeholder="Your full name" required class="{{ $errors->has('name') ? 'is-error' : '' }}">
                                @error('name')<span class="field-error">{{ $message }}</span>@enderror
                            </div>

                            <div class="form-group">
                                <label>Email Address <span class="label-required">*</span></label>
                                <input type="email" name="email" value="{{ old('email', auth()->user()->email) }}" placeholder="your@email.com" required class="{{ $errors->has('email') ? 'is-error' : '' }}">
                                @error('email')<span class="field-error">{{ $message }}</span>@enderror
                            </div>

                            <div class="form-group">
                                <label>Phone Number</label>
                                <input type="text" name="phone" value="{{ old('phone', auth()->user()->phone) }}" placeholder="e.g. 03001234567" class="{{ $errors->has('phone') ? 'is-error' : '' }}">
                                @error('phone')<span class="field-error">{{ $message }}</span>@enderror
                            </div>

                            <div class="form-group">
                                <label>City</label>
                                <input type="text" name="city" value="{{ old('city', auth()->user()->city) }}" placeholder="e.g. Karachi" class="{{ $errors->has('city') ? 'is-error' : '' }}">
                                @error('city')<span class="field-error">{{ $message }}</span>@enderror
                            </div>

                            <div class="form-group">
                                <label>Address</label>
                                <input type="text" name="address" value="{{ old('address', auth()->user()->address) }}" placeholder="Your full address" class="{{ $errors->has('address') ? 'is-error' : '' }}">
                                @error('address')<span class="field-error">{{ $message }}</span>@enderror
                            </div>

                        </div>
                    </form>
                </div>
                <div class="form-card__foot">
                    <button type="submit" form="profile-form" class="action-btn btn--primary">
                        <svg viewBox="0 0 24 24"><path d="M19 21H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h11l5 5v11a2 2 0 0 1-2 2z"/><polyline points="17 21 17 13 7 13 7 21"/><polyline points="7 3 7 8 15 8"/></svg>
                        Save Changes
                    </button>
                    <a href="{{ route('user.dashboard') }}" class="action-btn btn--ghost">Cancel</a>
                </div>
            </div>

            {{-- Password Form --}}
            <div class="form-card">
                <div class="form-card__head">
                    <div class="form-card__title">
                        <svg viewBox="0 0 24 24"><rect x="3" y="11" width="18" height="11" rx="2"/><path d="M7 11V7a5 5 0 0 1 10 0v4"/></svg>
                        Change Password
                    </div>
                </div>
                <div class="form-card__body">
                    <form method="POST" action="{{ route('user.password.update') }}" id="password-form">
                        @csrf
                        @method('PUT')
                        <div class="form-grid">

                            <div class="pw-optional-note">
                                <svg viewBox="0 0 24 24"><circle cx="12" cy="12" r="10"/><line x1="12" y1="8" x2="12" y2="12"/><line x1="12" y1="16" x2="12.01" y2="16"/></svg>
                                Leave blank to keep your current password unchanged.
                            </div>

                            <div class="form-group form-group--full">
                                <label>Current Password</label>
                                <div class="pw-wrap">
                                    <input type="password" name="current_password" id="pw-current" placeholder="Enter current password" autocomplete="current-password" class="{{ $errors->has('current_password') ? 'is-error' : '' }}">
                                    <button type="button" class="pw-toggle" onclick="togglePw('pw-current', this)">
                                        <svg viewBox="0 0 24 24"><path d="M1 12s4-8 11-8 11 8 11 8-4 8-11 8-11-8-11-8z"/><circle cx="12" cy="12" r="3"/></svg>
                                    </button>
                                </div>
                                @error('current_password')<span class="field-error">{{ $message }}</span>@enderror
                            </div>

                            <div class="form-group">
                                <label>New Password</label>
                                <div class="pw-wrap">
                                    <input type="password" name="password" id="pw-new" placeholder="Min. 8 characters" autocomplete="new-password" class="{{ $errors->has('password') ? 'is-error' : '' }}">
                                    <button type="button" class="pw-toggle" onclick="togglePw('pw-new', this)">
                                        <svg viewBox="0 0 24 24"><path d="M1 12s4-8 11-8 11 8 11 8-4 8-11 8-11-8-11-8z"/><circle cx="12" cy="12" r="3"/></svg>
                                    </button>
                                </div>
                                <div class="pw-strength">
                                    <div class="pw-strength__bar" id="bar1"></div>
                                    <div class="pw-strength__bar" id="bar2"></div>
                                    <div class="pw-strength__bar" id="bar3"></div>
                                    <div class="pw-strength__bar" id="bar4"></div>
                                </div>
                                <div class="pw-strength__label" id="pw-label"></div>
                                @error('password')<span class="field-error">{{ $message }}</span>@enderror
                            </div>

                            <div class="form-group">
                                <label>Confirm New Password</label>
                                <div class="pw-wrap">
                                    <input type="password" name="password_confirmation" id="pw-confirm" placeholder="Re-enter new password" autocomplete="new-password">
                                    <button type="button" class="pw-toggle" onclick="togglePw('pw-confirm', this)">
                                        <svg viewBox="0 0 24 24"><path d="M1 12s4-8 11-8 11 8 11 8-4 8-11 8-11-8-11-8z"/><circle cx="12" cy="12" r="3"/></svg>
                                    </button>
                                </div>
                                <div class="field-hint" id="pw-match"></div>
                            </div>

                        </div>
                    </form>
                </div>
                <div class="form-card__foot">
                    <button type="submit" form="password-form" class="action-btn btn--primary">
                        <svg viewBox="0 0 24 24"><rect x="3" y="11" width="18" height="11" rx="2"/><path d="M7 11V7a5 5 0 0 1 10 0v4"/></svg>
                        Update Password
                    </button>
                </div>
            </div>
        </div>

        {{-- Side Panel --}}
        <div>
            {{-- Avatar card --}}
            <div class="avatar-card">
                <div class="avatar-card__body">
                    <div class="avatar">
                        <span class="avatar__initials">
                            {{ strtoupper(substr(auth()->user()->name, 0, 1)) }}{{ strtoupper(substr(strstr(auth()->user()->name, ' ') ?: ' ', 1, 1)) }}
                        </span>
                    </div>
                    <div class="avatar-name">{{ auth()->user()->name }}</div>
                    <div class="avatar-email">{{ auth()->user()->email }}</div>
                </div>
                <div class="avatar-card__foot">
                    <span class="member-since">
                        <svg viewBox="0 0 24 24"><rect x="3" y="4" width="18" height="18" rx="2"/><line x1="16" y1="2" x2="16" y2="6"/><line x1="8" y1="2" x2="8" y2="6"/><line x1="3" y1="10" x2="21" y2="10"/></svg>
                        Member since {{ auth()->user()->created_at->format('M Y') }}
                    </span>
                </div>
            </div>

            {{-- Account stats --}}
            <div class="info-card">
                <div class="info-card__head">
                    <svg viewBox="0 0 24 24"><rect x="1" y="3" width="15" height="13" rx="1"/><path d="M16 8h4l3 3v5h-7V8z"/><circle cx="5.5" cy="18.5" r="2.5"/><circle cx="18.5" cy="18.5" r="2.5"/></svg>
                    Shipment Stats
                </div>
                <div class="info-card__body">
                    <div class="meta-row"><span class="meta-key">Total</span><span class="meta-val">{{ $totalShipments ?? 0 }}</span></div>
                    <div class="meta-row"><span class="meta-key">Delivered</span><span class="meta-val">{{ $deliveredShipments ?? 0 }}</span></div>
                    <div class="meta-row"><span class="meta-key">In Transit</span><span class="meta-val">{{ $inTransitShipments ?? 0 }}</span></div>
                    <div class="meta-row"><span class="meta-key">Pending</span><span class="meta-val">{{ $pendingShipments ?? 0 }}</span></div>
                </div>
            </div>

            {{-- Quick links --}}
            <div class="info-card">
                <div class="info-card__head">
                    <svg viewBox="0 0 24 24"><path d="M10 13a5 5 0 0 0 7.54.54l3-3a5 5 0 0 0-7.07-7.07l-1.72 1.71"/><path d="M14 11a5 5 0 0 0-7.54-.54l-3 3a5 5 0 0 0 7.07 7.07l1.71-1.71"/></svg>
                    Quick Links
                </div>
                <div class="info-card__body">
                    <div class="meta-row">
                        <span class="meta-key">Dashboard</span>
                        <a href="{{ route('user.dashboard') }}" style="font-size:0.78rem;color:var(--text-primary);text-decoration:none;font-weight:500;">Go →</a>
                    </div>
                    <div class="meta-row">
                        <span class="meta-key">Track Shipment</span>
                        <a href="{{ route('user.track') }}" style="font-size:0.78rem;color:var(--text-primary);text-decoration:none;font-weight:500;">Go →</a>
                    </div>
                    <div class="meta-row">
                        <span class="meta-key">All Shipments</span>
                        <a href="{{ route('user.shipments') }}" style="font-size:0.78rem;color:var(--text-primary);text-decoration:none;font-weight:500;">Go →</a>
                    </div>
                </div>
            </div>
        </div>

    </div>

</div>

<script>
(function () {
    window.togglePw = function (id, btn) {
        const input = document.getElementById(id);
        const isText = input.type === 'text';
        input.type = isText ? 'password' : 'text';
        btn.querySelector('svg').innerHTML = isText
            ? '<path d="M1 12s4-8 11-8 11 8 11 8-4 8-11 8-11-8-11-8z"/><circle cx="12" cy="12" r="3"/>'
            : '<path d="M17.94 17.94A10.07 10.07 0 0 1 12 20c-7 0-11-8-11-8a18.45 18.45 0 0 1 5.06-5.94"/><path d="M9.9 4.24A9.12 9.12 0 0 1 12 4c7 0 11 8 11 8a18.5 18.5 0 0 1-2.16 3.19"/><line x1="1" y1="1" x2="23" y2="23"/>';
    };

    const pwNew   = document.getElementById('pw-new');
    const pwConf  = document.getElementById('pw-confirm');
    const bars    = [document.getElementById('bar1'), document.getElementById('bar2'), document.getElementById('bar3'), document.getElementById('bar4')];
    const pwLabel = document.getElementById('pw-label');
    const pwMatch = document.getElementById('pw-match');

    function getStrength(val) {
        let score = 0;
        if (val.length >= 8)  score++;
        if (val.length >= 12) score++;
        if (/[A-Z]/.test(val) && /[a-z]/.test(val)) score++;
        if (/\d/.test(val) && /[^A-Za-z0-9]/.test(val)) score++;
        return score;
    }

    if (pwNew) {
        pwNew.addEventListener('input', function () {
            const val = this.value;
            const score = val ? getStrength(val) : 0;
            const cls = score <= 1 ? 'weak' : score <= 2 ? 'medium' : 'strong';
            const labels = ['', 'Weak', 'Fair', 'Good', 'Strong'];
            bars.forEach((b, i) => { b.className = 'pw-strength__bar'; if (i < score) b.classList.add(cls); });
            pwLabel.textContent = val ? labels[score] || 'Strong' : '';
            pwLabel.style.color = score <= 1 ? '#dc2626' : score <= 2 ? '#d97706' : '#16a34a';
            checkMatch();
        });
    }

    function checkMatch() {
        if (!pwConf.value) { pwMatch.textContent = ''; return; }
        const ok = pwConf.value === pwNew.value;
        pwMatch.textContent = ok ? '✓ Passwords match' : '✗ Passwords do not match';
        pwMatch.style.color = ok ? '#166534' : '#dc2626';
    }

    if (pwConf) pwConf.addEventListener('input', checkMatch);
})();
</script>
@endsection