@extends('layouts.admin')
@section('title', 'Edit Customer')
@section('content')

<style>
  @import url('https://fonts.googleapis.com/css2?family=Geist:wght@400;500;600;700&family=Geist+Mono:wght@400;500&display=swap');

  *, *::before, *::after { box-sizing: border-box; margin: 0; padding: 0; }

  :root {
    --page-bg: #f0efe9;
    --card-bg: #ffffff;
    --muted-bg: #f7f6f2;
    --border: #e6e5df;
    --border-strong: #d0cfc9;
    --text-primary: #111110;
    --text-secondary: #6b6a65;
    --text-muted: #b0aea8;
    --font: 'Geist', system-ui, sans-serif;
    --font-mono: 'Geist Mono', 'Courier New', monospace;
    --radius-sm: 8px;
    --radius-md: 12px;
    --radius-lg: 18px;
    --shadow-sm: 0 1px 2px rgba(0,0,0,0.04), 0 2px 8px rgba(0,0,0,0.04);
    --shadow-md: 0 2px 8px rgba(0,0,0,0.06), 0 8px 24px rgba(0,0,0,0.05);
  }

  .page {
    background: var(--page-bg);
    padding: 2.25rem 2.5rem 4rem;
    min-height: 100vh;
    font-family: var(--font);
    color: var(--text-primary);
  }

  /* ── Page Header ── */
  .page-header {
    display: flex;
    align-items: flex-start;
    justify-content: space-between;
    gap: 1rem;
    margin-bottom: 2rem;
    animation: fadeUp 0.45s ease both;
  }
  .page-header__titles {}
  .page-header__title {
    font-size: 1.6rem;
    font-weight: 600;
    letter-spacing: -0.035em;
    color: var(--text-primary);
    line-height: 1.2;
  }
  .page-header__subtitle {
    margin-top: 0.3rem;
    font-size: 0.875rem;
    color: var(--text-secondary);
  }
  .page-header__actions {
    display: flex;
    gap: 0.5rem;
    align-items: center;
    flex-shrink: 0;
  }

  /* ── Buttons ── */
  .btn {
    display: inline-flex;
    align-items: center;
    gap: 0.4rem;
    padding: 0.5rem 1rem;
    border-radius: var(--radius-md);
    font-size: 0.835rem;
    font-weight: 500;
    font-family: var(--font);
    cursor: pointer;
    border: 1px solid transparent;
    text-decoration: none;
    transition: background 0.15s, color 0.15s, border-color 0.15s, box-shadow 0.15s, transform 0.15s;
    white-space: nowrap;
  }
  .btn--primary {
    background: #111110;
    color: #fff;
    border-color: #111110;
  }
  .btn--primary:hover {
    background: #2a2a28;
    border-color: #2a2a28;
  }
  .btn--ghost {
    background: var(--card-bg);
    color: var(--text-secondary);
    border-color: var(--border);
  }
  .btn--ghost:hover {
    background: var(--muted-bg);
    color: var(--text-primary);
    border-color: var(--border-strong);
  }
  .btn--warn {
    background: #fef9ec;
    color: #b45309;
    border-color: #fde68a;
  }
  .btn--warn:hover {
    background: #f59e0b;
    color: #fff;
    border-color: #f59e0b;
  }
  .btn--success {
    background: #edfaf3;
    color: #166534;
    border-color: #bbf7d0;
  }
  .btn--success:hover {
    background: #16a34a;
    color: #fff;
    border-color: #16a34a;
  }
  .btn svg {
    width: 15px;
    height: 15px;
    flex-shrink: 0;
  }
  .btn-label {}

  /* ── Card ── */
  .card {
    background: var(--card-bg);
    border: 1px solid var(--border);
    border-radius: var(--radius-lg);
    box-shadow: var(--shadow-sm);
    overflow: hidden;
  }
  .card-header {
    display: flex;
    align-items: center;
    gap: 0.75rem;
    padding: 1rem 1.35rem;
    background: var(--muted-bg);
    border-bottom: 1px solid var(--border);
  }
  .card-header__icon {
    width: 30px;
    height: 30px;
    background: var(--card-bg);
    border: 1px solid var(--border);
    border-radius: var(--radius-sm);
    display: flex;
    align-items: center;
    justify-content: center;
    color: var(--text-secondary);
    flex-shrink: 0;
  }
  .card-header__icon svg {
    width: 15px;
    height: 15px;
  }
  .card-header__title {
    font-size: 0.875rem;
    font-weight: 600;
    color: var(--text-primary);
    letter-spacing: -0.01em;
  }
  .card-body {
    padding: 1.5rem 1.35rem;
  }

  /* ── Form ── */
  .form-grid {
    display: grid;
    grid-template-columns: 1fr 1fr;
    gap: 1rem 1.25rem;
  }
  .form-group {
    display: flex;
    flex-direction: column;
    gap: 0.4rem;
  }
  .form-group--full {
    grid-column: 1 / -1;
  }
  .form-label {
    font-size: 0.7rem;
    font-weight: 500;
    text-transform: uppercase;
    letter-spacing: 0.07em;
    color: var(--text-muted);
  }
  .form-label span {
    color: #e57373;
    margin-left: 1px;
  }
  .form-input {
    background: var(--muted-bg);
    border: 1px solid var(--border);
    border-radius: var(--radius-sm);
    padding: 0.55rem 0.75rem;
    font-size: 0.875rem;
    font-family: var(--font);
    color: var(--text-primary);
    width: 100%;
    outline: none;
    transition: border-color 0.15s, box-shadow 0.15s;
  }
  .form-input::placeholder {
    color: var(--text-muted);
  }
  .form-input:focus {
    border-color: var(--border-strong);
    box-shadow: 0 0 0 3px rgba(0,0,0,0.05);
    background: var(--card-bg);
  }
  .form-input.is-invalid {
    border-color: #fca5a5;
    box-shadow: 0 0 0 3px rgba(239,68,68,0.07);
  }
  .form-error {
    font-size: 0.72rem;
    color: #dc2626;
    margin-top: 0.15rem;
  }

  /* ── Form Footer ── */
  .form-footer {
    display: flex;
    align-items: center;
    gap: 0.625rem;
    padding: 1rem 1.35rem;
    background: var(--muted-bg);
    border-top: 1px solid var(--border);
  }

  /* ── Divider ── */
  .form-divider {
    grid-column: 1 / -1;
    border: none;
    border-top: 1px solid var(--border);
    margin: 0.25rem 0;
  }

  /* ── Validation banner ── */
  .alert-error {
    display: flex;
    align-items: flex-start;
    gap: 0.625rem;
    padding: 0.75rem 1rem;
    background: #fff5f5;
    border: 1px solid #fecaca;
    border-radius: var(--radius-md);
    margin-bottom: 1.25rem;
    font-size: 0.82rem;
    color: #991b1b;
    animation: fadeUp 0.35s ease both;
  }
  .alert-error svg {
    width: 16px;
    height: 16px;
    flex-shrink: 0;
    margin-top: 1px;
  }
  .alert-error ul {
    margin: 0.25rem 0 0 1rem;
    padding: 0;
  }

  /* ── Animations ── */
  @keyframes fadeUp {
    from { opacity: 0; transform: translateY(12px); }
    to   { opacity: 1; transform: translateY(0); }
  }
  .anim-1 { animation: fadeUp 0.45s ease both; }
  .anim-2 { animation: fadeUp 0.45s 0.07s ease both; }
  .anim-3 { animation: fadeUp 0.45s 0.14s ease both; }

  /* ── Responsive ── */
  @media (max-width: 1100px) {
    .page { padding: 1.75rem 1.75rem 3rem; }
  }
  @media (max-width: 768px) {
    .page { padding: 1.25rem 1rem 2.5rem; }
    .form-grid { grid-template-columns: 1fr; }
    .form-group--full { grid-column: 1; }
    .page-header { flex-direction: column; align-items: flex-start; }
  }
  @media (max-width: 540px) {
    .page-header__title { font-size: 1.25rem; }
    .btn-label { display: none; }
    .btn { padding: 0.5rem 0.65rem; }
    .form-footer { flex-wrap: wrap; }
  }
  @media (max-width: 400px) {
    .page { padding: 1rem 0.75rem 2rem; }
    .card-body { padding: 1.1rem 1rem; }
  }
</style>

<div class="page">

  {{-- Page Header --}}
  <div class="page-header anim-1">
    <div class="page-header__titles">
      <h1 class="page-header__title">Edit Customer</h1>
      <p class="page-header__subtitle">
        Updating record for
        <span style="font-family:var(--font-mono);font-size:0.8rem;color:var(--text-primary);">{{ $customer->name }}</span>
      </p>
    </div>
    <div class="page-header__actions">
      <a href="{{ route('admin.customers.index') }}" class="btn btn--ghost">
        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.9" stroke-linecap="round" stroke-linejoin="round"><path d="M19 12H5M12 5l-7 7 7 7"/></svg>
        <span class="btn-label">Back to Customers</span>
      </a>
    </div>
  </div>

  {{-- Validation Errors --}}
  @if ($errors->any())
    <div class="alert-error anim-2">
      <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.9" stroke-linecap="round" stroke-linejoin="round"><circle cx="12" cy="12" r="10"/><line x1="12" y1="8" x2="12" y2="12"/><line x1="12" y1="16" x2="12.01" y2="16"/></svg>
      <div>
        <strong>Please fix the following errors:</strong>
        <ul>
          @foreach ($errors->all() as $error)
            <li>{{ $error }}</li>
          @endforeach
        </ul>
      </div>
    </div>
  @endif

  {{-- Form Card --}}
  <div class="card anim-3" style="max-width: 680px;">

    <div class="card-header">
      <div class="card-header__icon">
        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.9" stroke-linecap="round" stroke-linejoin="round"><path d="M20 21v-2a4 4 0 0 0-4-4H8a4 4 0 0 0-4 4v2"/><circle cx="12" cy="7" r="4"/></svg>
      </div>
      <span class="card-header__title">Customer Information</span>
    </div>

    <form method="POST" action="{{ route('admin.customers.update', $customer) }}" novalidate>
      @csrf
      @method('PUT')

      <div class="card-body">
        <div class="form-grid">

          {{-- Full Name --}}
          <div class="form-group">
            <label class="form-label" for="name">Full Name <span>*</span></label>
            <input
              id="name"
              type="text"
              name="name"
              class="form-input {{ $errors->has('name') ? 'is-invalid' : '' }}"
              value="{{ old('name', $customer->name) }}"
              placeholder="e.g. Ahmed Khan"
              required
            >
            @error('name')<span class="form-error">{{ $message }}</span>@enderror
          </div>

          {{-- Phone --}}
          <div class="form-group">
            <label class="form-label" for="phone">Phone <span>*</span></label>
            <input
              id="phone"
              type="text"
              name="phone"
              class="form-input {{ $errors->has('phone') ? 'is-invalid' : '' }}"
              value="{{ old('phone', $customer->phone) }}"
              placeholder="e.g. 03001234567"
              required
            >
            @error('phone')<span class="form-error">{{ $message }}</span>@enderror
          </div>

          {{-- Email --}}
          <div class="form-group">
            <label class="form-label" for="email">Email</label>
            <input
              id="email"
              type="email"
              name="email"
              class="form-input {{ $errors->has('email') ? 'is-invalid' : '' }}"
              value="{{ old('email', $customer->email) }}"
              placeholder="e.g. ahmed@example.com"
            >
            @error('email')<span class="form-error">{{ $message }}</span>@enderror
          </div>

          {{-- City --}}
          <div class="form-group">
            <label class="form-label" for="city">City <span>*</span></label>
            <input
              id="city"
              type="text"
              name="city"
              class="form-input {{ $errors->has('city') ? 'is-invalid' : '' }}"
              value="{{ old('city', $customer->city) }}"
              placeholder="e.g. Karachi"
              required
            >
            @error('city')<span class="form-error">{{ $message }}</span>@enderror
          </div>

          {{-- CNIC --}}
          <div class="form-group">
            <label class="form-label" for="cnic">CNIC</label>
            <input
              id="cnic"
              type="text"
              name="cnic"
              class="form-input {{ $errors->has('cnic') ? 'is-invalid' : '' }}"
              value="{{ old('cnic', $customer->cnic) }}"
              placeholder="e.g. 42101-1234567-1"
            >
            @error('cnic')<span class="form-error">{{ $message }}</span>@enderror
          </div>

          <hr class="form-divider">

          {{-- Address --}}
          <div class="form-group form-group--full">
            <label class="form-label" for="address">Address <span>*</span></label>
            <input
              id="address"
              type="text"
              name="address"
              class="form-input {{ $errors->has('address') ? 'is-invalid' : '' }}"
              value="{{ old('address', $customer->address) }}"
              placeholder="Street address, area, landmark…"
              required
            >
            @error('address')<span class="form-error">{{ $message }}</span>@enderror
          </div>

        </div>{{-- /.form-grid --}}
      </div>{{-- /.card-body --}}

      <div class="form-footer">
        <button type="submit" class="btn btn--primary">
          <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.9" stroke-linecap="round" stroke-linejoin="round"><path d="M19 21H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h11l5 5v11a2 2 0 0 1-2 2z"/><polyline points="17 21 17 13 7 13 7 21"/><polyline points="7 3 7 8 15 8"/></svg>
          <span class="btn-label">Update Customer</span>
        </button>
        <a href="{{ route('admin.customers.index') }}" class="btn btn--ghost">
          <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.9" stroke-linecap="round" stroke-linejoin="round"><line x1="18" y1="6" x2="6" y2="18"/><line x1="6" y1="6" x2="18" y2="18"/></svg>
          <span class="btn-label">Cancel</span>
        </a>
      </div>

    </form>
  </div>{{-- /.card --}}

</div>{{-- /.page --}}

@endsection