@extends('layouts.admin')
@section('title', isset($agent) ? 'Edit Agent' : 'New Agent')

@section('content')

<style>
    @import url('https://fonts.googleapis.com/css2?family=Geist:wght@300;400;500;600&family=Geist+Mono:wght@400;500&display=swap');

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
        --font:           'Geist', system-ui, sans-serif;
        --font-mono:      'Geist Mono', 'Courier New', monospace;
        --radius-sm:      8px;
        --radius-md:      12px;
        --radius-lg:      18px;
        --shadow-sm:      0 1px 2px rgba(0,0,0,0.04), 0 2px 8px rgba(0,0,0,0.04);
        --shadow-md:      0 2px 8px rgba(0,0,0,0.06), 0 8px 24px rgba(0,0,0,0.05);
    }

    .page {
        font-family: var(--font);
        background: var(--page-bg);
        min-height: 100vh;
        padding: 2.25rem 2.5rem 4rem;
        color: var(--text-primary);
    }

    /* ─── Header ─── */
    .page-header {
        display: flex;
        align-items: center;
        gap: 1rem;
        margin-bottom: 2rem;
        animation: fadeUp 0.4s ease both;
    }

    .back-btn {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        width: 34px; height: 34px;
        border-radius: var(--radius-md);
        background: var(--card-bg);
        border: 1px solid var(--border);
        color: var(--text-secondary);
        text-decoration: none;
        transition: all 0.16s ease;
        box-shadow: var(--shadow-sm);
        flex-shrink: 0;
    }

    .back-btn svg {
        width: 15px; height: 15px;
        stroke: currentColor; fill: none;
        stroke-width: 2; stroke-linecap: round; stroke-linejoin: round;
    }

    .back-btn:hover {
        background: var(--muted-bg);
        border-color: var(--border-strong);
        color: var(--text-primary);
        transform: translateX(-2px);
    }

    .page-header__title {
        font-size: 1.6rem;
        font-weight: 600;
        letter-spacing: -0.035em;
        line-height: 1.15;
    }

    .page-header__sub {
        margin-top: 0.3rem;
        font-size: 0.875rem;
        color: var(--text-secondary);
    }

    /* ─── Layout ─── */
    .form-layout {
        display: grid;
        grid-template-columns: 1fr 340px;
        gap: 1.25rem;
        align-items: start;
        animation: fadeUp 0.45s ease 0.08s both;
    }

    /* ─── Form Card ─── */
    .form-card {
        background: var(--card-bg);
        border: 1px solid var(--border);
        border-radius: var(--radius-lg);
        overflow: hidden;
        box-shadow: var(--shadow-sm);
    }

    .form-card__head {
        padding: 1.3rem 1.6rem 1.15rem;
        border-bottom: 1px solid var(--border);
    }

    .form-card__title {
        font-size: 0.95rem;
        font-weight: 600;
        letter-spacing: -0.02em;
        display: flex;
        align-items: center;
        gap: 0.55rem;
    }

    .form-card__title svg {
        width: 15px; height: 15px;
        stroke: var(--text-muted); fill: none;
        stroke-width: 1.9; stroke-linecap: round; stroke-linejoin: round;
    }

    .form-card__body { padding: 1.5rem 1.6rem; }

    /* ─── Section label ─── */
    .section-label {
        grid-column: 1 / -1;
        font-size: 0.7rem;
        font-weight: 600;
        text-transform: uppercase;
        letter-spacing: 0.09em;
        color: var(--text-muted);
        padding-bottom: 0.6rem;
        border-bottom: 1px solid var(--border);
        margin-bottom: 0.1rem;
        display: flex;
        align-items: center;
        gap: 0.4rem;
    }

    .section-label svg {
        width: 11px; height: 11px;
        stroke: var(--text-muted); fill: none;
        stroke-width: 2; stroke-linecap: round; stroke-linejoin: round;
    }

    /* ─── Form Grid ─── */
    .form-grid {
        display: grid;
        grid-template-columns: 1fr 1fr;
        gap: 1.1rem;
    }

    .form-group {
        display: flex;
        flex-direction: column;
        gap: 0.4rem;
    }

    .form-group--full { grid-column: 1 / -1; }

    .form-group label {
        font-size: 0.72rem;
        font-weight: 600;
        color: var(--text-secondary);
        text-transform: uppercase;
        letter-spacing: 0.07em;
    }

    .label-required { color: #dc2626; font-size: 0.65rem; }

    .form-group input,
    .form-group select {
        padding: 0.62rem 0.95rem;
        border: 1px solid var(--border);
        border-radius: var(--radius-md);
        background: var(--muted-bg);
        font-family: var(--font);
        font-size: 0.845rem;
        color: var(--text-primary);
        outline: none;
        transition: border-color 0.15s, box-shadow 0.15s, background 0.15s;
        width: 100%;
        -webkit-appearance: none;
    }

    .form-group input::placeholder { color: var(--text-muted); }

    .form-group input:focus,
    .form-group select:focus {
        border-color: var(--border-strong);
        background: var(--card-bg);
        box-shadow: 0 0 0 3px rgba(0,0,0,0.05);
    }

    .form-group input.is-error { border-color: #fca5a5; background: #fff5f5; }
    .form-group input.is-error:focus { box-shadow: 0 0 0 3px rgba(220,38,38,0.08); }

    .field-hint {
        font-size: 0.72rem;
        color: var(--text-muted);
        font-family: var(--font-mono);
        margin-top: 1px;
    }

    .field-error {
        font-size: 0.72rem;
        color: #dc2626;
        font-weight: 500;
        margin-top: 1px;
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

    /* ─── Input with icon ─── */
    .input-wrap { position: relative; }

    .input-wrap svg {
        position: absolute;
        left: 0.85rem;
        top: 50%;
        transform: translateY(-50%);
        width: 13px; height: 13px;
        stroke: var(--text-muted); fill: none;
        stroke-width: 1.9; stroke-linecap: round; stroke-linejoin: round;
        pointer-events: none;
        z-index: 1;
    }

    .input-wrap input { padding-left: 2.3rem !important; }

    /* ─── Password toggle ─── */
    .pw-wrap { position: relative; }

    .pw-wrap input { padding-right: 2.5rem !important; }

    .pw-toggle {
        position: absolute;
        right: 0.75rem;
        top: 50%;
        transform: translateY(-50%);
        background: none;
        border: none;
        cursor: pointer;
        padding: 0;
        color: var(--text-muted);
        display: flex;
        align-items: center;
        transition: color 0.15s;
    }

    .pw-toggle:hover { color: var(--text-secondary); }

    .pw-toggle svg {
        width: 14px; height: 14px;
        stroke: currentColor; fill: none;
        stroke-width: 1.9; stroke-linecap: round; stroke-linejoin: round;
    }

    /* ─── Password strength ─── */
    .pw-strength {
        display: flex;
        gap: 3px;
        margin-top: 6px;
    }

    .pw-strength__bar {
        height: 3px;
        flex: 1;
        border-radius: 99px;
        background: var(--border);
        transition: background 0.25s;
    }

    .pw-strength__bar.weak   { background: #dc2626; }
    .pw-strength__bar.medium { background: #d97706; }
    .pw-strength__bar.strong { background: #16a34a; }

    .pw-strength__label {
        font-size: 0.7rem;
        color: var(--text-muted);
        margin-top: 3px;
        font-family: var(--font-mono);
        min-height: 1em;
        transition: color 0.2s;
    }

    /* ─── Form Footer ─── */
    .required-note {
        font-size: 0.75rem;
        color: var(--text-muted);
        padding: 0.75rem 1.6rem;
        border-top: 1px solid var(--border);
        background: var(--muted-bg);
    }

    .form-card__foot {
        padding: 1.1rem 1.6rem;
        border-top: 1px solid var(--border);
        background: var(--muted-bg);
        display: flex;
        align-items: center;
        gap: 0.6rem;
    }

    /* ─── Buttons ─── */
    .action-btn {
        display: inline-flex;
        align-items: center;
        gap: 0.5rem;
        padding: 0.62rem 1.25rem;
        border-radius: var(--radius-md);
        font-size: 0.845rem;
        font-weight: 500;
        font-family: var(--font);
        text-decoration: none;
        border: 1px solid transparent;
        transition: all 0.18s ease;
        cursor: pointer;
        white-space: nowrap;
        line-height: 1;
    }

    .action-btn svg {
        width: 14px; height: 14px;
        stroke: currentColor; fill: none;
        stroke-width: 2; stroke-linecap: round; stroke-linejoin: round;
        flex-shrink: 0;
    }

    .action-btn:active { transform: scale(0.975); }

    .btn--primary { background: var(--text-primary); color: #fff; border-color: var(--text-primary); }
    .btn--primary:hover { background: #2a2a28; }

    .btn--ghost {
        background: var(--card-bg);
        color: var(--text-secondary);
        border-color: var(--border);
        box-shadow: var(--shadow-sm);
    }
    .btn--ghost:hover {
        background: var(--border);
        border-color: var(--border-strong);
        color: var(--text-primary);
    }

    /* ─── Side Panel ─── */
    .side-panel { display: flex; flex-direction: column; gap: 1rem; }

    .info-card {
        background: var(--card-bg);
        border: 1px solid var(--border);
        border-radius: var(--radius-lg);
        overflow: hidden;
        box-shadow: var(--shadow-sm);
    }

    .info-card__head {
        padding: 1rem 1.25rem 0.9rem;
        border-bottom: 1px solid var(--border);
        font-size: 0.78rem;
        font-weight: 600;
        color: var(--text-secondary);
        text-transform: uppercase;
        letter-spacing: 0.07em;
        display: flex;
        align-items: center;
        gap: 0.4rem;
    }

    .info-card__head svg {
        width: 13px; height: 13px;
        stroke: var(--text-muted); fill: none;
        stroke-width: 2; stroke-linecap: round; stroke-linejoin: round;
    }

    .info-card__body { padding: 1.1rem 1.25rem; }

    .info-row {
        display: flex;
        align-items: flex-start;
        gap: 0.6rem;
        font-size: 0.82rem;
        color: var(--text-secondary);
        line-height: 1.45;
        padding: 0.45rem 0;
        border-bottom: 1px solid var(--border);
    }

    .info-row:last-child { border-bottom: none; padding-bottom: 0; }
    .info-row:first-child { padding-top: 0; }

    .info-row svg {
        width: 13px; height: 13px;
        stroke: var(--text-muted); fill: none;
        stroke-width: 1.9; stroke-linecap: round; stroke-linejoin: round;
        flex-shrink: 0;
        margin-top: 2px;
    }

    /* ─── Permissions preview ─── */
    .perm-list { display: flex; flex-direction: column; gap: 0.5rem; }

    .perm-item {
        display: flex;
        align-items: center;
        gap: 0.6rem;
        font-size: 0.8rem;
        color: var(--text-secondary);
    }

    .perm-dot {
        width: 20px; height: 20px;
        border-radius: var(--radius-sm);
        background: #edfaf3;
        border: 1px solid #bbf7d0;
        display: flex; align-items: center; justify-content: center;
        flex-shrink: 0;
    }

    .perm-dot svg {
        width: 10px; height: 10px;
        stroke: #166534; fill: none;
        stroke-width: 2.5; stroke-linecap: round; stroke-linejoin: round;
    }

    /* ─── Validation errors banner ─── */
    .errors-banner {
        background: #fef2f2;
        border: 1px solid #fecaca;
        border-radius: var(--radius-md);
        padding: 0.9rem 1.1rem;
        margin-bottom: 1.25rem;
        display: flex;
        gap: 0.7rem;
        animation: fadeUp 0.3s ease both;
    }

    .errors-banner svg {
        width: 15px; height: 15px;
        stroke: #dc2626; fill: none;
        stroke-width: 2; stroke-linecap: round; stroke-linejoin: round;
        flex-shrink: 0;
        margin-top: 1px;
    }

    .errors-banner ul { list-style: none; display: flex; flex-direction: column; gap: 0.25rem; }
    .errors-banner li { font-size: 0.82rem; color: #b91c1c; font-weight: 500; }

    /* ─── Edit-mode badge ─── */
    .edit-badge {
        display: inline-flex;
        align-items: center;
        gap: 0.35rem;
        padding: 0.28rem 0.7rem;
        border-radius: 99px;
        background: #eff6ff;
        border: 1px solid #bfdbfe;
        font-size: 0.72rem;
        font-weight: 600;
        color: #1d4ed8;
        letter-spacing: 0.04em;
    }

    .edit-badge svg {
        width: 11px; height: 11px;
        stroke: #1d4ed8; fill: none;
        stroke-width: 2; stroke-linecap: round; stroke-linejoin: round;
    }

    /* ─── Password optional note ─── */
    .pw-optional-note {
        font-size: 0.72rem;
        color: var(--text-muted);
        font-family: var(--font-mono);
        padding: 0.6rem 0.85rem;
        background: var(--muted-bg);
        border: 1px solid var(--border);
        border-radius: var(--radius-md);
        margin-bottom: 0.75rem;
        grid-column: 1 / -1;
        display: flex;
        align-items: center;
        gap: 0.45rem;
    }

    .pw-optional-note svg {
        width: 12px; height: 12px;
        stroke: var(--text-muted); fill: none;
        stroke-width: 2; stroke-linecap: round; stroke-linejoin: round;
        flex-shrink: 0;
    }

    /* ─── Keyframes ─── */
    @keyframes fadeUp {
        from { opacity: 0; transform: translateY(12px); }
        to   { opacity: 1; transform: translateY(0); }
    }

    /* ─── Responsive ─── */
    @media (max-width: 1100px) {
        .page { padding: 2rem 2rem 4rem; }
        .form-layout { grid-template-columns: 1fr; }
        .side-panel { display: grid; grid-template-columns: 1fr 1fr; }
    }

    @media (max-width: 768px) {
        .page { padding: 1.5rem 1.25rem 3rem; }
        .form-grid { grid-template-columns: 1fr; }
        .form-group--full { grid-column: 1; }
        .side-panel { grid-template-columns: 1fr; }
    }

    @media (max-width: 540px) {
        .page { padding: 1.25rem 1rem 3rem; }
        .page-header__title { font-size: 1.35rem; }
    }
</style>

<div class="page">

    {{-- ── Validation Errors ── --}}
    @if($errors->any())
    <div class="errors-banner">
        <svg viewBox="0 0 24 24"><circle cx="12" cy="12" r="10"/><line x1="12" y1="8" x2="12" y2="12"/><line x1="12" y1="16" x2="12.01" y2="16"/></svg>
        <ul>
            @foreach($errors->all() as $error)
                <li>{{ $error }}</li>
            @endforeach
        </ul>
    </div>
    @endif

    {{-- ── Header ── --}}
    <div class="page-header">
        <a href="{{ route('admin.agents.index') }}" class="back-btn">
            <svg viewBox="0 0 24 24"><polyline points="15 18 9 12 15 6"/></svg>
        </a>
        <div>
            <h1 class="page-header__title" style="display:flex; align-items:center; gap:0.6rem;">
                {{ isset($agent) ? 'Edit Agent' : 'New Agent' }}
                @if(isset($agent))
                    <span class="edit-badge">
                        <svg viewBox="0 0 24 24"><path d="M11 4H4a2 2 0 0 0-2 2v14a2 2 0 0 0 2 2h14a2 2 0 0 0 2-2v-7"/><path d="M18.5 2.5a2.121 2.121 0 0 1 3 3L12 15l-4 1 1-4 9.5-9.5z"/></svg>
                        Editing
                    </span>
                @endif
            </h1>
            <p class="page-header__sub">
                @if(isset($agent))
                    Updating details for <strong>{{ $agent->name }}</strong>
                @else
                    Create a new delivery agent account
                @endif
            </p>
        </div>
    </div>

    <div class="form-layout">

        {{-- ── Main Form ── --}}

        {{--
            ROUTING LOGIC:
            - Create:  POST   → admin.agents.store
            - Edit:    PUT    → admin.agents.update  (with $agent->id)
        --}}
        <form
            method="POST"
            action="{{ isset($agent) ? route('admin.agents.update', $agent->id) : route('admin.agents.store') }}"
        >
            @csrf
            @if(isset($agent))
                @method('PUT')
            @endif

            <div class="form-card">
                <div class="form-card__head">
                    <div class="form-card__title">
                        <svg viewBox="0 0 24 24"><path d="M17 21v-2a4 4 0 0 0-4-4H5a4 4 0 0 0-4 4v2"/><circle cx="9" cy="7" r="4"/><path d="M23 21v-2a4 4 0 0 0-3-3.87"/><path d="M16 3.13a4 4 0 0 1 0 7.75"/></svg>
                        Agent Details
                    </div>
                </div>

                <div class="form-card__body">
                    <div class="form-grid">

                        {{-- ───────────────────────────────── --}}
                        {{-- Section: Personal Info            --}}
                        {{-- ───────────────────────────────── --}}
                        <div class="section-label">
                            <svg viewBox="0 0 24 24"><path d="M20 21v-2a4 4 0 0 0-4-4H8a4 4 0 0 0-4 4v2"/><circle cx="12" cy="7" r="4"/></svg>
                            Personal Info
                        </div>

                        {{-- Full Name --}}
                        <div class="form-group">
                            <label>Full Name <span class="label-required">*</span></label>
                            <div class="input-wrap">
                                <svg viewBox="0 0 24 24"><path d="M20 21v-2a4 4 0 0 0-4-4H8a4 4 0 0 0-4 4v2"/><circle cx="12" cy="7" r="4"/></svg>
                                <input
                                    type="text"
                                    name="name"
                                    value="{{ old('name', $agent->user->name ?? '') }}"
                                    placeholder="e.g. Usman Tariq"
                                    required
                                    class="{{ $errors->has('name') ? 'is-error' : '' }}"
                                >
                            </div>
                            @error('name') <span class="field-error">{{ $message }}</span> @enderror
                        </div>

                        {{-- Phone --}}
                        <div class="form-group">
                            <label>Phone <span class="label-required">*</span></label>
                            <div class="input-wrap">
                                <svg viewBox="0 0 24 24"><path d="M22 16.92v3a2 2 0 0 1-2.18 2 19.79 19.79 0 0 1-8.63-3.07A19.5 19.5 0 0 1 4.69 12 19.79 19.79 0 0 1 1.62 3.38 2 2 0 0 1 3.59 1h3a2 2 0 0 1 2 1.72c.127.96.361 1.903.7 2.81a2 2 0 0 1-.45 2.11L7.91 8.54a16 16 0 0 0 6.09 6.09l.95-.95a2 2 0 0 1 2.11-.45c.907.339 1.85.573 2.81.7A2 2 0 0 1 22 16.92z"/></svg>
                                <input
                                    type="text"
                                    name="phone"
                                    value="{{ old('phone', $agent->phone ?? '') }}"
                                    placeholder="e.g. 0300-1234567"
                                    required
                                    class="{{ $errors->has('phone') ? 'is-error' : '' }}"
                                >
                            </div>
                            @error('phone') <span class="field-error">{{ $message }}</span> @enderror
                        </div>

                        {{-- City --}}
                        <div class="form-group">
                            <label>City <span class="label-required">*</span></label>
                            <div class="input-wrap">
                                <svg viewBox="0 0 24 24"><path d="M21 10c0 7-9 13-9 13s-9-6-9-13a9 9 0 0 1 18 0z"/><circle cx="12" cy="10" r="3"/></svg>
                                <input
                                    type="text"
                                    name="city"
                                    value="{{ old('city', $agent->city ?? '') }}"
                                    placeholder="e.g. Lahore"
                                    required
                                    class="{{ $errors->has('city') ? 'is-error' : '' }}"
                                >
                            </div>
                            @error('city') <span class="field-error">{{ $message }}</span> @enderror
                        </div>

                        {{-- Region --}}
                        <div class="form-group">
                            <label>Region</label>
                            <div class="input-wrap">
                                <svg viewBox="0 0 24 24"><polygon points="3 11 22 2 13 21 11 13 3 11"/></svg>
                                <input
                                    type="text"
                                    name="region"
                                    value="{{ old('region', $agent->region ?? '') }}"
                                    placeholder="e.g. Punjab"
                                    class="{{ $errors->has('region') ? 'is-error' : '' }}"
                                >
                            </div>
                            @error('region') <span class="field-error">{{ $message }}</span> @enderror
                        </div>

                        {{-- ───────────────────────────────── --}}
                        {{-- Section: Branch Info              --}}
                        {{-- ───────────────────────────────── --}}
                        <div class="section-label">
                            <svg viewBox="0 0 24 24"><rect x="2" y="7" width="20" height="14" rx="2"/><path d="M16 21V5a2 2 0 0 0-2-2h-4a2 2 0 0 0-2 2v16"/></svg>
                            Branch Info
                        </div>

                        {{-- Branch Name --}}
                        <div class="form-group">
                            <label>Branch Name <span class="label-required">*</span></label>
                            <div class="input-wrap">
                                <svg viewBox="0 0 24 24"><rect x="2" y="7" width="20" height="14" rx="2"/><path d="M16 21V5a2 2 0 0 0-2-2h-4a2 2 0 0 0-2 2v16"/></svg>
                                <input
                                    type="text"
                                    name="branch_name"
                                    value="{{ old('branch_name', $agent->branch_name ?? '') }}"
                                    placeholder="e.g. Lahore Central"
                                    required
                                    class="{{ $errors->has('branch_name') ? 'is-error' : '' }}"
                                >
                            </div>
                            @error('branch_name') <span class="field-error">{{ $message }}</span> @enderror
                        </div>

                        {{-- Address --}}
                        <div class="form-group">
                            <label>Address</label>
                            <div class="input-wrap">
                                <svg viewBox="0 0 24 24"><path d="M3 9l9-7 9 7v11a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2z"/><polyline points="9 22 9 12 15 12 15 22"/></svg>
                                <input
                                    type="text"
                                    name="address"
                                    value="{{ old('address', $agent->address ?? '') }}"
                                    placeholder="Street address, area…"
                                    class="{{ $errors->has('address') ? 'is-error' : '' }}"
                                >
                            </div>
                            @error('address') <span class="field-error">{{ $message }}</span> @enderror
                        </div>

                        {{-- ───────────────────────────────── --}}
                        {{-- Section: Account Credentials      --}}
                        {{-- ───────────────────────────────── --}}
                        <div class="section-label">
                            <svg viewBox="0 0 24 24"><rect x="3" y="11" width="18" height="11" rx="2"/><path d="M7 11V7a5 5 0 0 1 10 0v4"/></svg>
                            Account Credentials
                        </div>

                        {{-- Login Email --}}
                        <div class="form-group form-group--full">
                            <label>Login Email <span class="label-required">*</span></label>
                            <div class="input-wrap">
                                <svg viewBox="0 0 24 24"><path d="M4 4h16c1.1 0 2 .9 2 2v12c0 1.1-.9 2-2 2H4c-1.1 0-2-.9-2-2V6c0-1.1.9-2 2-2z"/><polyline points="22,6 12,13 2,6"/></svg>
                                <input
                                    type="email"
                                    name="email"
                                    value="{{ old('email', $agent->user->email ?? '') }}"
                                    placeholder="agent@yourcompany.com"
                                    required
                                    class="{{ $errors->has('email') ? 'is-error' : '' }}"
                                >
                            </div>
                            <span class="field-hint">Used by the agent to log in to their portal</span>
                            @error('email') <span class="field-error">{{ $message }}</span> @enderror
                        </div>

                        {{-- Optional password note (edit mode only) --}}
                        @if(isset($agent))
                        <div class="pw-optional-note">
                            <svg viewBox="0 0 24 24"><circle cx="12" cy="12" r="10"/><line x1="12" y1="8" x2="12" y2="12"/><line x1="12" y1="16" x2="12.01" y2="16"/></svg>
                            Leave the password fields blank to keep the current password unchanged.
                        </div>
                        @endif

                        {{-- Password --}}
                        <div class="form-group">
                            <label>
                                Password
                                @if(!isset($agent)) <span class="label-required">*</span> @endif
                            </label>
                            <div class="pw-wrap">
                                <input
                                    type="password"
                                    name="password"
                                    id="pw"
                                    placeholder="{{ isset($agent) ? 'Leave blank to keep current' : 'Min. 8 characters' }}"
                                    {{ isset($agent) ? '' : 'required' }}
                                    autocomplete="new-password"
                                    class="{{ $errors->has('password') ? 'is-error' : '' }}"
                                >
                                <button type="button" class="pw-toggle" onclick="togglePw('pw', this)">
                                    <svg id="pw-eye" viewBox="0 0 24 24"><path d="M1 12s4-8 11-8 11 8 11 8-4 8-11 8-11-8-11-8z"/><circle cx="12" cy="12" r="3"/></svg>
                                </button>
                            </div>
                            <div class="pw-strength" id="pw-bars">
                                <div class="pw-strength__bar" id="bar1"></div>
                                <div class="pw-strength__bar" id="bar2"></div>
                                <div class="pw-strength__bar" id="bar3"></div>
                                <div class="pw-strength__bar" id="bar4"></div>
                            </div>
                            <div class="pw-strength__label" id="pw-label"></div>
                            @error('password') <span class="field-error">{{ $message }}</span> @enderror
                        </div>

                        {{-- Confirm Password --}}
                        <div class="form-group">
                            <label>
                                Confirm Password
                                @if(!isset($agent)) <span class="label-required">*</span> @endif
                            </label>
                            <div class="pw-wrap">
                                <input
                                    type="password"
                                    name="password_confirmation"
                                    id="pw2"
                                    placeholder="{{ isset($agent) ? 'Leave blank to keep current' : 'Re-enter password' }}"
                                    {{ isset($agent) ? '' : 'required' }}
                                    autocomplete="new-password"
                                >
                                <button type="button" class="pw-toggle" onclick="togglePw('pw2', this)">
                                    <svg viewBox="0 0 24 24"><path d="M1 12s4-8 11-8 11 8 11 8-4 8-11 8-11-8-11-8z"/><circle cx="12" cy="12" r="3"/></svg>
                                </button>
                            </div>
                            <div class="field-hint" id="pw-match"></div>
                        </div>

                    </div>{{-- /.form-grid --}}
                </div>{{-- /.form-card__body --}}

                <div class="required-note">
                    Fields marked <span style="color:#dc2626;font-weight:600;">*</span> are required
                    @if(isset($agent))
                        &nbsp;·&nbsp; Password is optional when editing
                    @endif
                </div>

                <div class="form-card__foot">
                    <button type="submit" class="action-btn btn--primary">
                        @if(isset($agent))
                            <svg viewBox="0 0 24 24"><path d="M19 21H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h11l5 5v11a2 2 0 0 1-2 2z"/><polyline points="17 21 17 13 7 13 7 21"/><polyline points="7 3 7 8 15 8"/></svg>
                            Save Changes
                        @else
                            <svg viewBox="0 0 24 24"><path d="M17 21v-2a4 4 0 0 0-4-4H5a4 4 0 0 0-4 4v2"/><circle cx="9" cy="7" r="4"/><path d="M23 21v-2a4 4 0 0 0-3-3.87"/><path d="M16 3.13a4 4 0 0 1 0 7.75"/></svg>
                            Create Agent
                        @endif
                    </button>
                    <a href="{{ route('admin.agents.index') }}" class="action-btn btn--ghost">
                        Cancel
                    </a>
                </div>

            </div>{{-- /.form-card --}}

        </form>

        {{-- ── Side Panel ── --}}
        <div class="side-panel">

            {{-- Agent meta (edit mode only) --}}
            @if(isset($agent))
            <div class="info-card">
                <div class="info-card__head">
                    <svg viewBox="0 0 24 24"><path d="M20 21v-2a4 4 0 0 0-4-4H8a4 4 0 0 0-4 4v2"/><circle cx="12" cy="7" r="4"/></svg>
                    Agent Overview
                </div>
                <div class="info-card__body">
                    <div class="info-row">
                        <svg viewBox="0 0 24 24"><rect x="3" y="4" width="18" height="18" rx="2"/><line x1="16" y1="2" x2="16" y2="6"/><line x1="8" y1="2" x2="8" y2="6"/><line x1="3" y1="10" x2="21" y2="10"/></svg>
                        Joined {{ $agent->created_at->format('d M Y') }}
                    </div>
                    <div class="info-row">
                        <svg viewBox="0 0 24 24"><circle cx="12" cy="12" r="10"/><polyline points="12 6 12 12 16 14"/></svg>
                        Last updated {{ $agent->updated_at->diffForHumans() }}
                    </div>
                    <div class="info-row" style="word-break:break-all;">
                        <svg viewBox="0 0 24 24"><path d="M4 4h16c1.1 0 2 .9 2 2v12c0 1.1-.9 2-2 2H4c-1.1 0-2-.9-2-2V6c0-1.1.9-2 2-2z"/><polyline points="22,6 12,13 2,6"/></svg>
                        {{ $agent->email }}
                    </div>
                </div>
            </div>
            @endif

            <div class="info-card">
                <div class="info-card__head">
                    <svg viewBox="0 0 24 24"><circle cx="12" cy="12" r="10"/><line x1="12" y1="8" x2="12" y2="12"/><line x1="12" y1="16" x2="12.01" y2="16"/></svg>
                    Quick Guide
                </div>
                <div class="info-card__body">
                    <div class="info-row">
                        <svg viewBox="0 0 24 24"><rect x="2" y="7" width="20" height="14" rx="2"/><path d="M16 21V5a2 2 0 0 0-2-2h-4a2 2 0 0 0-2 2v16"/></svg>
                        Branch name identifies which office or location this agent operates from.
                    </div>
                    <div class="info-row">
                        <svg viewBox="0 0 24 24"><polygon points="3 11 22 2 13 21 11 13 3 11"/></svg>
                        Region groups agents by geographic area for reporting purposes.
                    </div>
                    <div class="info-row">
                        <svg viewBox="0 0 24 24"><path d="M4 4h16c1.1 0 2 .9 2 2v12c0 1.1-.9 2-2 2H4c-1.1 0-2-.9-2-2V6c0-1.1.9-2 2-2z"/><polyline points="22,6 12,13 2,6"/></svg>
                        The login email must be unique — it's the agent's username for the portal.
                    </div>
                    <div class="info-row">
                        <svg viewBox="0 0 24 24"><rect x="3" y="11" width="18" height="11" rx="2"/><path d="M7 11V7a5 5 0 0 1 10 0v4"/></svg>
                        Use a strong password of at least 8 characters with mixed case and numbers.
                    </div>
                </div>
            </div>

            <div class="info-card">
                <div class="info-card__head">
                    <svg viewBox="0 0 24 24"><polyline points="9 11 12 14 22 4"/><path d="M21 12v7a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h11"/></svg>
                    Agent Permissions
                </div>
                <div class="info-card__body">
                    <div class="perm-list">
                        <div class="perm-item">
                            <div class="perm-dot"><svg viewBox="0 0 24 24"><polyline points="20 6 9 17 4 12"/></svg></div>
                            View assigned shipments
                        </div>
                        <div class="perm-item">
                            <div class="perm-dot"><svg viewBox="0 0 24 24"><polyline points="20 6 9 17 4 12"/></svg></div>
                            Update shipment status
                        </div>
                        <div class="perm-item">
                            <div class="perm-dot"><svg viewBox="0 0 24 24"><polyline points="20 6 9 17 4 12"/></svg></div>
                            Add delivery notes
                        </div>
                        <div class="perm-item">
                            <div class="perm-dot"><svg viewBox="0 0 24 24"><polyline points="20 6 9 17 4 12"/></svg></div>
                            Access agent portal
                        </div>
                    </div>
                </div>
            </div>

        </div>{{-- /.side-panel --}}

    </div>{{-- /.form-layout --}}

</div>{{-- /.page --}}

<script>
(function () {

    /* ── Password visibility toggle ── */
    window.togglePw = function (id, btn) {
        const input = document.getElementById(id);
        const isText = input.type === 'text';
        input.type = isText ? 'password' : 'text';
        btn.querySelector('svg').innerHTML = isText
            ? '<path d="M1 12s4-8 11-8 11 8 11 8-4 8-11 8-11-8-11-8z"/><circle cx="12" cy="12" r="3"/>'
            : '<path d="M17.94 17.94A10.07 10.07 0 0 1 12 20c-7 0-11-8-11-8a18.45 18.45 0 0 1 5.06-5.94"/><path d="M9.9 4.24A9.12 9.12 0 0 1 12 4c7 0 11 8 11 8a18.5 18.5 0 0 1-2.16 3.19"/><line x1="1" y1="1" x2="23" y2="23"/>';
    };

    /* ── Password strength meter ── */
    const pwInput = document.getElementById('pw');
    const bars    = [document.getElementById('bar1'), document.getElementById('bar2'), document.getElementById('bar3'), document.getElementById('bar4')];
    const pwLabel = document.getElementById('pw-label');

    function getStrength(val) {
        let score = 0;
        if (val.length >= 8)  score++;
        if (val.length >= 12) score++;
        if (/[A-Z]/.test(val) && /[a-z]/.test(val)) score++;
        if (/\d/.test(val) && /[^A-Za-z0-9]/.test(val)) score++;
        return score;
    }

    if (pwInput) {
        pwInput.addEventListener('input', function () {
            const val   = this.value;
            const score = val ? getStrength(val) : 0;
            const cls   = score <= 1 ? 'weak' : score <= 2 ? 'medium' : 'strong';
            const labels = ['', 'Weak', 'Fair', 'Good', 'Strong'];

            bars.forEach((b, i) => {
                b.className = 'pw-strength__bar';
                if (i < score) b.classList.add(cls);
            });

            pwLabel.textContent  = val ? labels[score] || 'Strong' : '';
            pwLabel.style.color  = score <= 1 ? '#dc2626' : score <= 2 ? '#d97706' : '#16a34a';
        });
    }

    /* ── Password match indicator ── */
    const pw2   = document.getElementById('pw2');
    const match = document.getElementById('pw-match');

    function checkMatch() {
        if (!pw2.value && !pwInput.value) { match.textContent = ''; return; }
        if (!pw2.value) { match.textContent = ''; return; }
        const ok = pw2.value === pwInput.value;
        match.textContent  = ok ? '✓ Passwords match' : '✗ Passwords do not match';
        match.style.color  = ok ? '#166534' : '#dc2626';
    }

    if (pw2)     pw2.addEventListener('input', checkMatch);
    if (pwInput) pwInput.addEventListener('input', checkMatch);

})();
</script>

@endsection