@extends('layouts.admin')
@section('title', 'New Customer')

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
        grid-template-columns: 1fr 360px;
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

    .form-card__body {
        padding: 1.5rem 1.6rem;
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
        display: flex;
        align-items: center;
        gap: 0.3rem;
    }

    .label-required {
        color: #dc2626;
        font-size: 0.65rem;
    }

    .form-group input,
    .form-group select,
    .form-group textarea {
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

    .form-group input::placeholder,
    .form-group textarea::placeholder { color: var(--text-muted); }

    .form-group input:focus,
    .form-group select:focus,
    .form-group textarea:focus {
        border-color: var(--border-strong);
        background: var(--card-bg);
        box-shadow: 0 0 0 3px rgba(0,0,0,0.05);
    }

    .form-group input.is-error,
    .form-group select.is-error {
        border-color: #fca5a5;
        background: #fff5f5;
    }

    .form-group input.is-error:focus,
    .form-group select.is-error:focus {
        box-shadow: 0 0 0 3px rgba(220,38,38,0.08);
    }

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
    }

    .input-wrap input { padding-left: 2.3rem !important; }

    /* ─── Divider ─── */
    .form-divider {
        grid-column: 1 / -1;
        height: 1px;
        background: var(--border);
        margin: 0.25rem 0;
    }

    /* ─── Form Footer ─── */
    .form-card__foot {
        padding: 1.1rem 1.6rem;
        border-top: 1px solid var(--border);
        background: var(--muted-bg);
        display: flex;
        align-items: center;
        gap: 0.6rem;
    }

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

    .btn--primary {
        background: var(--text-primary);
        color: #fff;
        border-color: var(--text-primary);
    }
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
    .side-panel {
        display: flex;
        flex-direction: column;
        gap: 1rem;
    }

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

    .info-card__body {
        padding: 1.1rem 1.25rem;
    }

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

    /* ─── Required note ─── */
    .required-note {
        font-size: 0.75rem;
        color: var(--text-muted);
        padding: 0.75rem 1.6rem;
        border-top: 1px solid var(--border);
        background: var(--muted-bg);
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

    .errors-banner ul {
        list-style: none;
        display: flex;
        flex-direction: column;
        gap: 0.25rem;
    }

    .errors-banner li {
        font-size: 0.82rem;
        color: #b91c1c;
        font-weight: 500;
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
        <a href="{{ route('admin.customers.index') }}" class="back-btn">
            <svg viewBox="0 0 24 24"><polyline points="15 18 9 12 15 6"/></svg>
        </a>
        <div>
            <h1 class="page-header__title">New Customer</h1>
            <p class="page-header__sub">Add a new customer to your system</p>
        </div>
    </div>

    <div class="form-layout">

        {{-- ── Main Form ── --}}
        <form method="POST" action="{{ route('admin.customers.store') }}">
            @csrf

            <div class="form-card">
                <div class="form-card__head">
                    <div class="form-card__title">
                        <svg viewBox="0 0 24 24"><path d="M20 21v-2a4 4 0 0 0-4-4H8a4 4 0 0 0-4 4v2"/><circle cx="12" cy="7" r="4"/></svg>
                        Customer Details
                    </div>
                </div>

                <div class="form-card__body">
                    <div class="form-grid">

                        {{-- Full Name --}}
                        <div class="form-group">
                            <label>
                                Full Name
                                <span class="label-required">*</span>
                            </label>
                            <div class="input-wrap">
                                <svg viewBox="0 0 24 24"><path d="M20 21v-2a4 4 0 0 0-4-4H8a4 4 0 0 0-4 4v2"/><circle cx="12" cy="7" r="4"/></svg>
                                <input
                                    type="text"
                                    name="name"
                                    value="{{ old('name') }}"
                                    placeholder="e.g. Ali Hassan"
                                    required
                                    class="{{ $errors->has('name') ? 'is-error' : '' }}"
                                >
                            </div>
                            @error('name') <span class="field-error">{{ $message }}</span> @enderror
                        </div>

                        {{-- Phone --}}
                        <div class="form-group">
                            <label>
                                Phone
                                <span class="label-required">*</span>
                            </label>
                            <div class="input-wrap">
                                <svg viewBox="0 0 24 24"><path d="M22 16.92v3a2 2 0 0 1-2.18 2 19.79 19.79 0 0 1-8.63-3.07A19.5 19.5 0 0 1 4.69 12 19.79 19.79 0 0 1 1.62 3.38 2 2 0 0 1 3.59 1h3a2 2 0 0 1 2 1.72c.127.96.361 1.903.7 2.81a2 2 0 0 1-.45 2.11L7.91 8.54a16 16 0 0 0 6.09 6.09l.95-.95a2 2 0 0 1 2.11-.45c.907.339 1.85.573 2.81.7A2 2 0 0 1 22 16.92z"/></svg>
                                <input
                                    type="text"
                                    name="phone"
                                    value="{{ old('phone') }}"
                                    placeholder="e.g. 0300-1234567"
                                    required
                                    class="{{ $errors->has('phone') ? 'is-error' : '' }}"
                                >
                            </div>
                            @error('phone') <span class="field-error">{{ $message }}</span> @enderror
                        </div>

                        {{-- Email --}}
                        <div class="form-group">
                            <label>Email</label>
                            <div class="input-wrap">
                                <svg viewBox="0 0 24 24"><path d="M4 4h16c1.1 0 2 .9 2 2v12c0 1.1-.9 2-2 2H4c-1.1 0-2-.9-2-2V6c0-1.1.9-2 2-2z"/><polyline points="22,6 12,13 2,6"/></svg>
                                <input
                                    type="email"
                                    name="email"
                                    value="{{ old('email') }}"
                                    placeholder="e.g. ali@email.com"
                                    class="{{ $errors->has('email') ? 'is-error' : '' }}"
                                >
                            </div>
                            @error('email') <span class="field-error">{{ $message }}</span> @enderror
                        </div>

                        {{-- City --}}
                        <div class="form-group">
                            <label>
                                City
                                <span class="label-required">*</span>
                            </label>
                            <div class="input-wrap">
                                <svg viewBox="0 0 24 24"><path d="M21 10c0 7-9 13-9 13s-9-6-9-13a9 9 0 0 1 18 0z"/><circle cx="12" cy="10" r="3"/></svg>
                                <input
                                    type="text"
                                    name="city"
                                    value="{{ old('city') }}"
                                    placeholder="e.g. Karachi"
                                    required
                                    class="{{ $errors->has('city') ? 'is-error' : '' }}"
                                >
                            </div>
                            @error('city') <span class="field-error">{{ $message }}</span> @enderror
                        </div>

                        {{-- CNIC --}}
                        <div class="form-group">
                            <label>CNIC</label>
                            <input
                                type="text"
                                name="cnic"
                                value="{{ old('cnic') }}"
                                placeholder="42101-1234567-1"
                                maxlength="15"
                                class="{{ $errors->has('cnic') ? 'is-error' : '' }}"
                            >
                            <span class="field-hint">Format: 42101-1234567-1</span>
                            @error('cnic') <span class="field-error">{{ $message }}</span> @enderror
                        </div>

                        <div class="form-divider"></div>

                        {{-- Address --}}
                        <div class="form-group form-group--full">
                            <label>
                                Address
                                <span class="label-required">*</span>
                            </label>
                            <div class="input-wrap">
                                <svg viewBox="0 0 24 24"><path d="M3 9l9-7 9 7v11a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2z"/><polyline points="9 22 9 12 15 12 15 22"/></svg>
                                <input
                                    type="text"
                                    name="address"
                                    value="{{ old('address') }}"
                                    placeholder="Street address, area…"
                                    required
                                    class="{{ $errors->has('address') ? 'is-error' : '' }}"
                                >
                            </div>
                            @error('address') <span class="field-error">{{ $message }}</span> @enderror
                        </div>

                    </div>
                </div>

                <div class="required-note">
                    Fields marked <span style="color:#dc2626;font-weight:600;">*</span> are required
                </div>

                <div class="form-card__foot">
                    <button type="submit" class="action-btn btn--primary">
                        <svg viewBox="0 0 24 24"><path d="M20 21v-2a4 4 0 0 0-4-4H8a4 4 0 0 0-4 4v2"/><circle cx="12" cy="7" r="4"/></svg>
                        Create Customer
                    </button>
                    <a href="{{ route('admin.customers.index') }}" class="action-btn btn--ghost">
                        Cancel
                    </a>
                </div>
            </div>

        </form>

        {{-- ── Side Panel ── --}}
        <div class="side-panel">

            <div class="info-card">
                <div class="info-card__head">
                    <svg viewBox="0 0 24 24"><circle cx="12" cy="12" r="10"/><line x1="12" y1="8" x2="12" y2="12"/><line x1="12" y1="16" x2="12.01" y2="16"/></svg>
                    Quick Guide
                </div>
                <div class="info-card__body">
                    <div class="info-row">
                        <svg viewBox="0 0 24 24"><path d="M20 21v-2a4 4 0 0 0-4-4H8a4 4 0 0 0-4 4v2"/><circle cx="12" cy="7" r="4"/></svg>
                        Use the customer's full legal name as it appears on their CNIC.
                    </div>
                    <div class="info-row">
                        <svg viewBox="0 0 24 24"><path d="M22 16.92v3a2 2 0 0 1-2.18 2 19.79 19.79 0 0 1-8.63-3.07"/><path d="M1.62 3.38A2 2 0 0 1 3.59 1h3a2 2 0 0 1 2 1.72"/></svg>
                        Phone number should include country/area code where applicable.
                    </div>
                    <div class="info-row">
                        <svg viewBox="0 0 24 24"><rect x="2" y="4" width="20" height="16" rx="2"/><line x1="2" y1="10" x2="22" y2="10"/></svg>
                        CNIC is optional but helps prevent duplicate customer records.
                    </div>
                    <div class="info-row">
                        <svg viewBox="0 0 24 24"><path d="M21 10c0 7-9 13-9 13s-9-6-9-13a9 9 0 0 1 18 0z"/><circle cx="12" cy="10" r="3"/></svg>
                        Enter the primary city — this is used for shipment routing.
                    </div>
                </div>
            </div>

            <div class="info-card">
                <div class="info-card__head">
                    <svg viewBox="0 0 24 24"><polyline points="20 6 9 17 4 12"/></svg>
                    After Creating
                </div>
                <div class="info-card__body">
                    <div class="info-row">
                        <svg viewBox="0 0 24 24"><path d="M21 10V8a2 2 0 0 0-2-2H5a2 2 0 0 0-2 2v10a2 2 0 0 0 2 2h14"/></svg>
                        The customer can immediately be assigned as sender or receiver on new shipments.
                    </div>
                    <div class="info-row">
                        <svg viewBox="0 0 24 24"><path d="M11 4H4a2 2 0 0 0-2 2v14a2 2 0 0 0 2 2h14a2 2 0 0 0 2-2v-7"/></svg>
                        You can edit their details at any time from the customers list.
                    </div>
                </div>
            </div>

        </div>

    </div>

</div>

<script>
(function () {
    /* ── CNIC auto-formatter ── */
    const cnicInput = document.querySelector('input[name="cnic"]');
    if (cnicInput) {
        cnicInput.addEventListener('input', function () {
            let val = this.value.replace(/\D/g, '');
            if (val.length > 5)  val = val.slice(0, 5)  + '-' + val.slice(5);
            if (val.length > 13) val = val.slice(0, 13) + '-' + val.slice(13);
            this.value = val.slice(0, 15);
        });
    }

    /* ── Phone auto-formatter ── */
    const phoneInput = document.querySelector('input[name="phone"]');
    if (phoneInput) {
        phoneInput.addEventListener('input', function () {
            let val = this.value.replace(/[^\d+\-\s]/g, '');
            this.value = val;
        });
    }
})();
</script>

@endsection