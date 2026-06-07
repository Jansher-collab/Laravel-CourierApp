@extends('layouts.app')
@section('title', 'Edit Shipment #' . $shipment->tracking_number)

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

    .page-header { display: flex; align-items: center; gap: 1rem; margin-bottom: 2rem; animation: fadeUp 0.4s ease both; }
    .back-btn { display: inline-flex; align-items: center; justify-content: center; width: 34px; height: 34px; border-radius: var(--radius-md); background: var(--card-bg); border: 1px solid var(--border); color: var(--text-secondary); text-decoration: none; transition: all 0.16s ease; box-shadow: var(--shadow-sm); flex-shrink: 0; }
    .back-btn svg { width: 15px; height: 15px; stroke: currentColor; fill: none; stroke-width: 2; stroke-linecap: round; stroke-linejoin: round; }
    .back-btn:hover { background: var(--muted-bg); border-color: var(--border-strong); transform: translateX(-2px); }
    .page-header__title { font-size: 1.6rem; font-weight: 600; letter-spacing: -0.035em; line-height: 1.15; }
    .page-header__sub { margin-top: 0.3rem; font-size: 0.875rem; color: var(--text-secondary); }
    .edit-badge { display: inline-flex; align-items: center; gap: 0.35rem; padding: 0.28rem 0.7rem; border-radius: 99px; background: #eff6ff; border: 1px solid #bfdbfe; font-size: 0.72rem; font-weight: 600; color: #1d4ed8; letter-spacing: 0.04em; }
    .edit-badge svg { width: 11px; height: 11px; stroke: #1d4ed8; fill: none; stroke-width: 2; stroke-linecap: round; stroke-linejoin: round; }

    .form-layout { display: grid; grid-template-columns: 1fr 300px; gap: 1.25rem; align-items: start; animation: fadeUp 0.45s ease 0.08s both; }

    .form-card { background: var(--card-bg); border: 1px solid var(--border); border-radius: var(--radius-lg); overflow: hidden; box-shadow: var(--shadow-sm); }
    .form-card__head { padding: 1.3rem 1.6rem 1.15rem; border-bottom: 1px solid var(--border); }
    .form-card__title { font-size: 0.95rem; font-weight: 600; letter-spacing: -0.02em; display: flex; align-items: center; gap: 0.55rem; }
    .form-card__title svg { width: 15px; height: 15px; stroke: var(--text-muted); fill: none; stroke-width: 1.9; stroke-linecap: round; stroke-linejoin: round; }
    .form-card__body { padding: 1.5rem 1.6rem; }
    .form-card__foot { padding: 1.1rem 1.6rem; border-top: 1px solid var(--border); background: var(--muted-bg); display: flex; align-items: center; gap: 0.6rem; }

    .section-label { grid-column: 1 / -1; font-size: 0.7rem; font-weight: 600; text-transform: uppercase; letter-spacing: 0.09em; color: var(--text-muted); padding-bottom: 0.6rem; border-bottom: 1px solid var(--border); margin-bottom: 0.1rem; display: flex; align-items: center; gap: 0.4rem; }
    .section-label svg { width: 11px; height: 11px; stroke: var(--text-muted); fill: none; stroke-width: 2; stroke-linecap: round; stroke-linejoin: round; }

    .form-grid { display: grid; grid-template-columns: 1fr 1fr; gap: 1.1rem; }
    .form-group { display: flex; flex-direction: column; gap: 0.4rem; }
    .form-group--full { grid-column: 1 / -1; }
    .form-group label { font-size: 0.72rem; font-weight: 600; color: var(--text-secondary); text-transform: uppercase; letter-spacing: 0.07em; }
    .label-required { color: #dc2626; font-size: 0.65rem; }
    .form-group input, .form-group select, .form-group textarea { padding: 0.62rem 0.95rem; border: 1px solid var(--border); border-radius: var(--radius-md); background: var(--muted-bg); font-family: var(--font); font-size: 0.845rem; color: var(--text-primary); outline: none; transition: border-color 0.15s, box-shadow 0.15s, background 0.15s; width: 100%; -webkit-appearance: none; }
    .form-group textarea { resize: vertical; min-height: 100px; }
    .form-group input::placeholder, .form-group textarea::placeholder { color: var(--text-muted); }
    .form-group input:focus, .form-group select:focus, .form-group textarea:focus { border-color: var(--border-strong); background: var(--card-bg); box-shadow: 0 0 0 3px rgba(0,0,0,0.05); }
    .form-group input.is-error, .form-group select.is-error, .form-group textarea.is-error { border-color: #fca5a5; background: #fff5f5; }
    .field-error { font-size: 0.72rem; color: #dc2626; font-weight: 500; margin-top: 1px; display: flex; align-items: center; gap: 0.3rem; }
    .field-error::before { content: ''; width: 4px; height: 4px; border-radius: 50%; background: #dc2626; flex-shrink: 0; }

    /* Weight row — input + unit select side by side */
    .weight-row { display: flex; gap: 0.6rem; }
    .weight-row input { flex: 1; }
    .weight-row select { width: 90px; flex-shrink: 0; }

    /* Readonly info rows */
    .readonly-grid { display: grid; grid-template-columns: 1fr 1fr; gap: 0.75rem; }
    .readonly-item { display: flex; flex-direction: column; gap: 0.3rem; }
    .readonly-item label { font-size: 0.68rem; font-weight: 600; color: var(--text-muted); text-transform: uppercase; letter-spacing: 0.07em; }
    .readonly-val { padding: 0.58rem 0.9rem; border: 1px solid var(--border); border-radius: var(--radius-md); background: var(--muted-bg); font-family: var(--font-mono); font-size: 0.8rem; color: var(--text-secondary); }
    .readonly-val--full { grid-column: 1 / -1; }

    .notice-bar { display: flex; align-items: center; gap: 0.55rem; padding: 0.8rem 1.1rem; background: #fefce8; border: 1px solid #fde68a; border-radius: var(--radius-md); margin-bottom: 1.4rem; font-size: 0.8rem; color: #92400e; font-weight: 500; }
    .notice-bar svg { width: 14px; height: 14px; stroke: #d97706; fill: none; stroke-width: 2; stroke-linecap: round; stroke-linejoin: round; flex-shrink: 0; }

    .action-btn { display: inline-flex; align-items: center; gap: 0.5rem; padding: 0.62rem 1.25rem; border-radius: var(--radius-md); font-size: 0.845rem; font-weight: 500; font-family: var(--font); text-decoration: none; border: 1px solid transparent; transition: all 0.18s ease; cursor: pointer; white-space: nowrap; line-height: 1; }
    .action-btn svg { width: 14px; height: 14px; stroke: currentColor; fill: none; stroke-width: 2; stroke-linecap: round; stroke-linejoin: round; flex-shrink: 0; }
    .action-btn:active { transform: scale(0.975); }
    .btn--primary { background: var(--text-primary); color: #fff; border-color: var(--text-primary); }
    .btn--primary:hover { background: #2a2a28; }
    .btn--ghost { background: var(--card-bg); color: var(--text-secondary); border-color: var(--border); box-shadow: var(--shadow-sm); }
    .btn--ghost:hover { background: var(--muted-bg); border-color: var(--border-strong); color: var(--text-primary); }

    .required-note { font-size: 0.75rem; color: var(--text-muted); padding: 0.75rem 1.6rem; border-top: 1px solid var(--border); background: var(--muted-bg); }

    .side-panel { display: flex; flex-direction: column; gap: 1rem; }
    .info-card { background: var(--card-bg); border: 1px solid var(--border); border-radius: var(--radius-lg); overflow: hidden; box-shadow: var(--shadow-sm); }
    .info-card__head { padding: 1rem 1.25rem 0.9rem; border-bottom: 1px solid var(--border); font-size: 0.78rem; font-weight: 600; color: var(--text-secondary); text-transform: uppercase; letter-spacing: 0.07em; display: flex; align-items: center; gap: 0.4rem; }
    .info-card__head svg { width: 13px; height: 13px; stroke: var(--text-muted); fill: none; stroke-width: 2; stroke-linecap: round; stroke-linejoin: round; }
    .info-card__body { padding: 1.1rem 1.25rem; }
    .meta-row { display: flex; justify-content: space-between; align-items: center; padding: 0.5rem 0; border-bottom: 1px solid var(--border); font-size: 0.82rem; gap: 0.5rem; }
    .meta-row:last-child { border-bottom: none; padding-bottom: 0; }
    .meta-row:first-child { padding-top: 0; }
    .meta-key { color: var(--text-muted); font-size: 0.78rem; }
    .meta-val { color: var(--text-primary); font-weight: 500; font-family: var(--font-mono); font-size: 0.8rem; }

    .errors-banner { background: #fef2f2; border: 1px solid #fecaca; border-radius: var(--radius-md); padding: 0.9rem 1.1rem; margin-bottom: 1.25rem; display: flex; gap: 0.7rem; animation: fadeUp 0.3s ease both; }
    .errors-banner svg { width: 15px; height: 15px; stroke: #dc2626; fill: none; stroke-width: 2; stroke-linecap: round; stroke-linejoin: round; flex-shrink: 0; margin-top: 1px; }
    .errors-banner ul { list-style: none; display: flex; flex-direction: column; gap: 0.25rem; }
    .errors-banner li { font-size: 0.82rem; color: #b91c1c; font-weight: 500; }

    .badge { display: inline-flex; align-items: center; gap: 0.35rem; padding: 0.28rem 0.72rem; border-radius: 999px; font-size: 0.71rem; font-weight: 600; letter-spacing: 0.04em; white-space: nowrap; border: 1px solid transparent; }
    .badge::before { content: ''; width: 5px; height: 5px; border-radius: 50%; background: currentColor; flex-shrink: 0; }
    .badge-pending          { background: #f5f3ff; color: #6d28d9; border-color: #ddd6fe; }
    .badge-picked_up        { background: #eef1fd; color: #3b5bdb; border-color: #d0d8f8; }
    .badge-in_transit       { background: #fef9ec; color: #b45309; border-color: #fde68a; }
    .badge-out_for_delivery { background: #fff3ed; color: #c2410c; border-color: #fdd0b3; }
    .badge-delivered        { background: #edfaf3; color: #166534; border-color: #bbf7d0; }
    .badge-failed           { background: #fef2f2; color: #b91c1c; border-color: #fecaca; }

    @keyframes fadeUp { from { opacity: 0; transform: translateY(12px); } to { opacity: 1; transform: translateY(0); } }
    @media (max-width: 1100px) { .page { padding: 2rem 2rem 4rem; } .form-layout { grid-template-columns: 1fr; } }
    @media (max-width: 768px) { .page { padding: 1.5rem 1.25rem 3rem; } .form-grid { grid-template-columns: 1fr; } .form-group--full { grid-column: 1; } .readonly-grid { grid-template-columns: 1fr; } }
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
        <a href="{{ route('agent.shipments.show', $shipment) }}" class="back-btn">
            <svg viewBox="0 0 24 24"><polyline points="15 18 9 12 15 6"/></svg>
        </a>
        <div>
            <h1 class="page-header__title" style="display:flex;align-items:center;gap:0.6rem;">
                Edit Shipment
                <span class="edit-badge">
                    <svg viewBox="0 0 24 24"><path d="M11 4H4a2 2 0 0 0-2 2v14a2 2 0 0 0 2 2h14a2 2 0 0 0 2-2v-7"/><path d="M18.5 2.5a2.121 2.121 0 0 1 3 3L12 15l-4 1 1-4 9.5-9.5z"/></svg>
                    Editing
                </span>
            </h1>
            <p class="page-header__sub">{{ $shipment->tracking_number }}</p>
        </div>
    </div>

    <div class="form-layout">
        <form method="POST" action="{{ route('agent.shipments.update', $shipment) }}">
            @csrf
            @method('PUT')

            <div class="form-card">
                <div class="form-card__head">
                    <div class="form-card__title">
                        <svg viewBox="0 0 24 24"><path d="M21 16V8a2 2 0 0 0-1-1.73l-7-4a2 2 0 0 0-2 0l-7 4A2 2 0 0 0 3 8v8a2 2 0 0 0 1 1.73l7 4a2 2 0 0 0 2 0l7-4A2 2 0 0 0 21 16z"/></svg>
                        Update Weight &amp; Notes
                    </div>
                </div>

                <div class="form-card__body">

                    {{-- Notice --}}
                    <div class="notice-bar">
                        <svg viewBox="0 0 24 24"><circle cx="12" cy="12" r="10"/><line x1="12" y1="8" x2="12" y2="12"/><line x1="12" y1="16" x2="12.01" y2="16"/></svg>
                        Only Weight and Notes can be edited. All other shipment details are managed by Admin.
                    </div>

                    <div class="form-grid">

                        {{-- Editable: Weight & Notes --}}
                        <div class="section-label">
                            <svg viewBox="0 0 24 24"><path d="M21 16V8a2 2 0 0 0-1-1.73l-7-4a2 2 0 0 0-2 0l-7 4A2 2 0 0 0 3 8v8a2 2 0 0 0 1 1.73l7 4a2 2 0 0 0 2 0l7-4A2 2 0 0 0 21 16z"/></svg>
                            Parcel Weight
                        </div>

                        <div class="form-group form-group--full">
                            <label>Weight <span class="label-required">*</span></label>
                            <div class="weight-row">
                                <input
                                    type="number"
                                    name="weight"
                                    value="{{ old('weight', $shipment->weight) }}"
                                    step="0.01"
                                    min="0.1"
                                    placeholder="e.g. 2.5"
                                    required
                                    class="{{ $errors->has('weight') ? 'is-error' : '' }}"
                                >
                                <select name="weight_unit" class="{{ $errors->has('weight_unit') ? 'is-error' : '' }}">
                                    <option value="kg"  {{ old('weight_unit', $shipment->weight_unit ?? 'kg') === 'kg'  ? 'selected' : '' }}>kg</option>
                                    <option value="lbs" {{ old('weight_unit', $shipment->weight_unit ?? 'kg') === 'lbs' ? 'selected' : '' }}>lbs</option>
                                    <option value="g"   {{ old('weight_unit', $shipment->weight_unit ?? 'kg') === 'g'   ? 'selected' : '' }}>g</option>
                                </select>
                            </div>
                            @error('weight')<span class="field-error">{{ $message }}</span>@enderror
                            @error('weight_unit')<span class="field-error">{{ $message }}</span>@enderror
                        </div>

                        <div class="section-label">
                            <svg viewBox="0 0 24 24"><path d="M14 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8z"/><polyline points="14 2 14 8 20 8"/></svg>
                            Notes
                        </div>

                        <div class="form-group form-group--full">
                            <label>Notes</label>
                            <textarea
                                name="notes"
                                placeholder="Any special instructions or delivery remarks…"
                                class="{{ $errors->has('notes') ? 'is-error' : '' }}"
                            >{{ old('notes', $shipment->notes) }}</textarea>
                            @error('notes')<span class="field-error">{{ $message }}</span>@enderror
                        </div>

                        {{-- Read-only shipment info for reference --}}
                        <div class="section-label">
                            <svg viewBox="0 0 24 24"><rect x="3" y="11" width="18" height="11" rx="2" ry="2"/><path d="M7 11V7a5 5 0 0 1 10 0v4"/></svg>
                            Shipment Info (Read-only)
                        </div>

                    </div>

                    <div class="readonly-grid">
                        <div class="readonly-item">
                            <label>Receiver</label>
                            <div class="readonly-val">{{ $shipment->receiver_name }}</div>
                        </div>
                        <div class="readonly-item">
                            <label>Phone</label>
                            <div class="readonly-val">{{ $shipment->receiver_phone }}</div>
                        </div>
                        <div class="readonly-item">
                            <label>Origin</label>
                            <div class="readonly-val">{{ $shipment->origin_city }}</div>
                        </div>
                        <div class="readonly-item">
                            <label>Destination</label>
                            <div class="readonly-val">{{ $shipment->destination_city }}</div>
                        </div>
                        <div class="readonly-item readonly-val--full">
                            <label>Receiver Address</label>
                            <div class="readonly-val">{{ $shipment->receiver_address }}</div>
                        </div>
                    </div>

                </div>

                <div class="required-note">Fields marked <span style="color:#dc2626;font-weight:600;">*</span> are required</div>

                <div class="form-card__foot">
                    <button type="submit" class="action-btn btn--primary">
                        <svg viewBox="0 0 24 24"><path d="M19 21H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h11l5 5v11a2 2 0 0 1-2 2z"/><polyline points="17 21 17 13 7 13 7 21"/><polyline points="7 3 7 8 15 8"/></svg>
                        Save Changes
                    </button>
                    <a href="{{ route('agent.shipments.show', $shipment) }}" class="action-btn btn--ghost">Cancel</a>
                </div>
            </div>
        </form>

        <div class="side-panel">
            <div class="info-card">
                <div class="info-card__head">
                    <svg viewBox="0 0 24 24"><circle cx="12" cy="12" r="10"/><line x1="12" y1="8" x2="12" y2="12"/><line x1="12" y1="16" x2="12.01" y2="16"/></svg>
                    Shipment Info
                </div>
                <div class="info-card__body">
                    <div class="meta-row">
                        <span class="meta-key">Tracking #</span>
                        <span class="meta-val">{{ $shipment->tracking_number }}</span>
                    </div>
                    <div class="meta-row">
                        <span class="meta-key">Status</span>
                        <span class="badge badge-{{ $shipment->status }}">{{ ucfirst(str_replace('_', ' ', $shipment->status)) }}</span>
                    </div>
                    <div class="meta-row">
                        <span class="meta-key">Amount</span>
                        <span class="meta-val">Rs {{ number_format($shipment->amount, 0) }}</span>
                    </div>
                    <div class="meta-row">
                        <span class="meta-key">Payment</span>
                        <span class="meta-val">{{ strtoupper($shipment->payment_method) }}</span>
                    </div>
                    <div class="meta-row">
                        <span class="meta-key">Created</span>
                        <span class="meta-val">{{ $shipment->created_at->format('d M Y') }}</span>
                    </div>
                    <div class="meta-row">
                        <span class="meta-key">Last Updated</span>
                        <span class="meta-val">{{ $shipment->updated_at->diffForHumans() }}</span>
                    </div>
                </div>
            </div>
        </div>
    </div>

</div>
@endsection