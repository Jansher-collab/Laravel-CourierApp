@extends('layouts.admin')
@section('title', 'Edit Shipment')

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

    /* ── Header ── */
    .page-header {
        display: flex;
        align-items: flex-start;
        justify-content: space-between;
        margin-bottom: 2rem;
        gap: 1rem;
        flex-wrap: wrap;
        animation: fadeUp 0.4s ease both;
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
        font-family: var(--font-mono);
    }

    /* ── Buttons ── */
    .action-btn {
        display: inline-flex;
        align-items: center;
        gap: 0.5rem;
        padding: 0.58rem 1.15rem;
        border-radius: var(--radius-md);
        font-size: 0.835rem;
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

    .btn--warn {
        background: #fef9ec;
        color: #b45309;
        border-color: #fde68a;
    }
    .btn--warn:hover { background: #b45309; color: #fff; border-color: #b45309; }

    .btn--ghost {
        background: var(--card-bg);
        color: var(--text-secondary);
        border-color: var(--border);
        box-shadow: var(--shadow-sm);
    }
    .btn--ghost:hover {
        background: var(--muted-bg);
        border-color: var(--border-strong);
        color: var(--text-primary);
    }

    /* ── Form Grid ── */
    .form-grid {
        display: grid;
        grid-template-columns: 1fr 1fr;
        gap: 1.25rem;
        margin-bottom: 1.5rem;
        animation: fadeUp 0.5s ease 0.05s both;
    }

    /* ── Section Card ── */
    .section-card {
        background: var(--card-bg);
        border: 1px solid var(--border);
        border-radius: var(--radius-lg);
        overflow: hidden;
        box-shadow: var(--shadow-sm);
    }

    .section-card__head {
        display: flex;
        align-items: center;
        gap: 0.65rem;
        padding: 1.1rem 1.5rem;
        border-bottom: 1px solid var(--border);
        background: var(--muted-bg);
    }

    .section-card__icon {
        width: 30px; height: 30px;
        border-radius: var(--radius-sm);
        background: var(--card-bg);
        border: 1px solid var(--border);
        display: flex; align-items: center; justify-content: center;
        flex-shrink: 0;
    }

    .section-card__icon svg {
        width: 14px; height: 14px;
        stroke: var(--text-secondary); fill: none;
        stroke-width: 1.9; stroke-linecap: round; stroke-linejoin: round;
    }

    .section-card__title {
        font-size: 0.875rem;
        font-weight: 600;
        letter-spacing: -0.01em;
        color: var(--text-primary);
    }

    .section-card__body {
        padding: 1.35rem 1.5rem;
        display: flex;
        flex-direction: column;
        gap: 1rem;
    }

    /* ── Form Fields ── */
    .form-group {
        display: flex;
        flex-direction: column;
        gap: 0.35rem;
    }

    .form-group label {
        font-size: 0.7rem;
        font-weight: 600;
        text-transform: uppercase;
        letter-spacing: 0.07em;
        color: var(--text-muted);
    }

    .form-group input,
    .form-group select,
    .form-group textarea {
        font-family: var(--font);
        font-size: 0.845rem;
        color: var(--text-primary);
        background: var(--muted-bg);
        border: 1px solid var(--border);
        border-radius: var(--radius-sm);
        padding: 0.6rem 0.9rem;
        outline: none;
        transition: border-color 0.15s, box-shadow 0.15s, background 0.15s;
        width: 100%;
        appearance: none;
        -webkit-appearance: none;
    }

    .form-group input:focus,
    .form-group select:focus,
    .form-group textarea:focus {
        border-color: var(--border-strong);
        box-shadow: 0 0 0 3px rgba(0,0,0,0.05);
        background: var(--card-bg);
    }

    .form-group textarea { resize: vertical; min-height: 70px; line-height: 1.5; }

    .form-group select {
        background-image: url("data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' width='12' height='12' viewBox='0 0 24 24' fill='none' stroke='%23b0aea8' stroke-width='2' stroke-linecap='round' stroke-linejoin='round'%3E%3Cpolyline points='6 9 12 15 18 9'/%3E%3C/svg%3E");
        background-repeat: no-repeat;
        background-position: right 0.75rem center;
        padding-right: 2.25rem;
        cursor: pointer;
    }

    /* ── Two-col sub-grid ── */
    .sub-grid {
        display: grid;
        grid-template-columns: 2fr 1fr;
        gap: 0.75rem;
    }

    /* ── Form Actions ── */
    .form-actions {
        display: flex;
        align-items: center;
        gap: 0.75rem;
        flex-wrap: wrap;
        animation: fadeUp 0.5s ease 0.1s both;
    }

    /* ── Consignment badge ── */
    .consignment-badge {
        display: inline-flex;
        align-items: center;
        gap: 0.45rem;
        font-family: var(--font-mono);
        font-size: 0.78rem;
        color: var(--text-muted);
        background: var(--card-bg);
        border: 1px solid var(--border);
        padding: 0.4rem 0.9rem;
        border-radius: 999px;
        box-shadow: var(--shadow-sm);
    }

    .consignment-badge svg {
        width: 12px; height: 12px;
        stroke: var(--text-muted); fill: none;
        stroke-width: 1.8; stroke-linecap: round; stroke-linejoin: round;
    }

    /* ── Validation errors ── */
    .alert-errors {
        background: #fef2f2;
        border: 1px solid #fecaca;
        border-radius: var(--radius-md);
        padding: 1rem 1.25rem;
        margin-bottom: 1.5rem;
        animation: fadeUp 0.4s ease both;
    }

    .alert-errors__title {
        font-size: 0.835rem;
        font-weight: 600;
        color: #b91c1c;
        margin-bottom: 0.5rem;
    }

    .alert-errors ul {
        list-style: none;
        display: flex;
        flex-direction: column;
        gap: 0.25rem;
    }

    .alert-errors ul li {
        font-size: 0.8rem;
        color: #b91c1c;
        padding-left: 1rem;
        position: relative;
    }

    .alert-errors ul li::before {
        content: '·';
        position: absolute;
        left: 0;
        font-weight: 700;
    }

    /* ── Keyframes ── */
    @keyframes fadeUp {
        from { opacity: 0; transform: translateY(12px); }
        to   { opacity: 1; transform: translateY(0); }
    }

    /* ── Responsive ── */
    @media (max-width: 1024px) {
        .page { padding: 2rem 2rem 4rem; }
        .form-grid { grid-template-columns: 1fr 1fr; }
    }

    @media (max-width: 768px) {
        .page { padding: 1.5rem 1.25rem 3rem; }
        .form-grid { grid-template-columns: 1fr; }
    }

    @media (max-width: 540px) {
        .page { padding: 1.25rem 1rem 3rem; }
        .page-header__title { font-size: 1.3rem; }
        .sub-grid { grid-template-columns: 1fr; }
    }
</style>

<div class="page">

    {{-- ── Header ── --}}
    <div class="page-header">
        <div>
            <h1 class="page-header__title">Edit Shipment</h1>
            <p class="page-header__sub">{{ $shipment->consignment_no }}</p>
        </div>
        <div style="display:flex; align-items:center; gap:0.6rem; flex-wrap:wrap;">
            <span class="consignment-badge">
                <svg viewBox="0 0 24 24"><path d="M21 10V8a2 2 0 0 0-2-2H5a2 2 0 0 0-2 2v10a2 2 0 0 0 2 2h14a2 2 0 0 0 2-2v-2"/><polyline points="7 8 12 13 17 8"/><line x1="12" y1="13" x2="12" y2="21"/></svg>
                {{ $shipment->consignment_no }}
            </span>
            <a href="{{ route('admin.shipments.show', $shipment) }}" class="action-btn btn--ghost">
                <svg viewBox="0 0 24 24"><line x1="19" y1="12" x2="5" y2="12"/><polyline points="12 19 5 12 12 5"/></svg>
                Back
            </a>
        </div>
    </div>

    {{-- ── Validation Errors ── --}}
    @if($errors->any())
    <div class="alert-errors">
        <div class="alert-errors__title">Please fix the following errors</div>
        <ul>
            @foreach($errors->all() as $error)
            <li>{{ $error }}</li>
            @endforeach
        </ul>
    </div>
    @endif

    <form method="POST" action="{{ route('admin.shipments.update', $shipment) }}">
        @csrf @method('PUT')

        <div class="form-grid">

            {{-- ── Sender ── --}}
            <div class="section-card">
                <div class="section-card__head">
                    <div class="section-card__icon">
                        <svg viewBox="0 0 24 24"><path d="M21 10V8a2 2 0 0 0-2-2H5a2 2 0 0 0-2 2v10a2 2 0 0 0 2 2h14a2 2 0 0 0 2-2v-2"/><polyline points="7 8 12 13 17 8"/><line x1="12" y1="13" x2="12" y2="21"/></svg>
                    </div>
                    <span class="section-card__title">Sender</span>
                </div>
                <div class="section-card__body">
                    <div class="form-group">
                        <label>Sender Customer <span style="color:#b91c1c;">*</span></label>
                        <select name="sender_customer_id" required>
                            @foreach($customers as $c)
                            <option value="{{ $c->id }}" {{ old('sender_customer_id', $shipment->sender_customer_id) == $c->id ? 'selected' : '' }}>
                                {{ $c->name }} — {{ $c->phone }}
                            </option>
                            @endforeach
                        </select>
                    </div>
                    <div class="form-group">
                        <label>Origin City <span style="color:#b91c1c;">*</span></label>
                        <input type="text" name="origin_city" value="{{ old('origin_city', $shipment->origin_city) }}" required placeholder="e.g. Karachi">
                    </div>
                    <div class="form-group">
                        <label>Origin Address</label>
                        <input type="text" name="origin_address" value="{{ old('origin_address', $shipment->origin_address) }}" placeholder="Street / Area">
                    </div>
                </div>
            </div>

            {{-- ── Receiver ── --}}
            <div class="section-card">
                <div class="section-card__head">
                    <div class="section-card__icon">
                        <svg viewBox="0 0 24 24"><path d="M22 16.92v3a2 2 0 0 1-2.18 2A19.79 19.79 0 0 1 11.39 18a19.5 19.5 0 0 1-6-6A19.79 19.79 0 0 1 2.12 3.18 2 2 0 0 1 4.11 1h3a2 2 0 0 1 2 1.72c.127.96.361 1.903.7 2.81a2 2 0 0 1-.45 2.11L8.09 8.91a16 16 0 0 0 6 6l1.27-1.27a2 2 0 0 1 2.11-.45c.907.339 1.85.573 2.81.7A2 2 0 0 1 22 16.92z"/></svg>
                    </div>
                    <span class="section-card__title">Receiver</span>
                </div>
                <div class="section-card__body">
                    <div class="form-group">
                        <label>Receiver Customer <span style="color:#b91c1c;">*</span></label>
                        <select name="receiver_customer_id" required>
                            @foreach($customers as $c)
                            <option value="{{ $c->id }}" {{ old('receiver_customer_id', $shipment->receiver_customer_id) == $c->id ? 'selected' : '' }}>
                                {{ $c->name }} — {{ $c->phone }}
                            </option>
                            @endforeach
                        </select>
                    </div>
                    <div class="form-group">
                        <label>Destination City <span style="color:#b91c1c;">*</span></label>
                        <input type="text" name="destination_city" value="{{ old('destination_city', $shipment->destination_city) }}" required placeholder="e.g. Lahore">
                    </div>
                    <div class="form-group">
                        <label>Destination Address</label>
                        <input type="text" name="destination_address" value="{{ old('destination_address', $shipment->destination_address) }}" placeholder="Street / Area">
                    </div>
                </div>
            </div>

            {{-- ── Package ── --}}
            <div class="section-card">
                <div class="section-card__head">
                    <div class="section-card__icon">
                        <svg viewBox="0 0 24 24"><path d="M21 16V8a2 2 0 0 0-1-1.73l-7-4a2 2 0 0 0-2 0l-7 4A2 2 0 0 0 3 8v8a2 2 0 0 0 1 1.73l7 4a2 2 0 0 0 2 0l7-4A2 2 0 0 0 21 16z"/><polyline points="3.27 6.96 12 12.01 20.73 6.96"/><line x1="12" y1="22.08" x2="12" y2="12"/></svg>
                    </div>
                    <span class="section-card__title">Package Details</span>
                </div>
                <div class="section-card__body">
                    <div class="form-group">
                        <label>Shipment Type <span style="color:#b91c1c;">*</span></label>
                        <select name="shipment_type" required>
                            @foreach(['document','parcel','fragile','bulk'] as $t)
                            <option value="{{ $t }}" {{ old('shipment_type', $shipment->shipment_type) == $t ? 'selected' : '' }}>
                                {{ ucfirst($t) }}
                            </option>
                            @endforeach
                        </select>
                    </div>
                    <div class="sub-grid">
                        <div class="form-group">
                            <label>Weight <span style="color:#b91c1c;">*</span></label>
                            <input type="number" name="weight" value="{{ old('weight', $shipment->weight) }}" step="0.01" min="0.01" required placeholder="0.00">
                        </div>
                        <div class="form-group">
                            <label>Unit</label>
                            <select name="weight_unit">
                                <option value="kg"  {{ old('weight_unit', $shipment->weight_unit) == 'kg'  ? 'selected' : '' }}>kg</option>
                                <option value="lbs" {{ old('weight_unit', $shipment->weight_unit) == 'lbs' ? 'selected' : '' }}>lbs</option>
                            </select>
                        </div>
                    </div>
                    <div class="form-group">
                        <label>Pieces <span style="color:#b91c1c;">*</span></label>
                        <input type="number" name="pieces" value="{{ old('pieces', $shipment->pieces) }}" min="1" required placeholder="1">
                    </div>
                    <div class="form-group">
                        <label>Description</label>
                        <textarea name="description" placeholder="Package contents or special notes…">{{ old('description', $shipment->description) }}</textarea>
                    </div>
                </div>
            </div>

            {{-- ── Billing & Assignment ── --}}
            <div class="section-card">
                <div class="section-card__head">
                    <div class="section-card__icon">
                        <svg viewBox="0 0 24 24"><rect x="2" y="5" width="20" height="14" rx="2"/><line x1="2" y1="10" x2="22" y2="10"/></svg>
                    </div>
                    <span class="section-card__title">Billing & Assignment</span>
                </div>
                <div class="section-card__body">
                    <div class="form-group">
                        <label>Charges (Rs.) <span style="color:#b91c1c;">*</span></label>
                        <input type="number" name="charges" value="{{ old('charges', $shipment->charges) }}" step="0.01" min="0" required placeholder="0.00">
                    </div>
                    <div class="form-group">
                        <label>Payment Type <span style="color:#b91c1c;">*</span></label>
                        <select name="payment_type" required>
                            @foreach(['prepaid','cod','credit'] as $p)
                            <option value="{{ $p }}" {{ old('payment_type', $shipment->payment_type) == $p ? 'selected' : '' }}>
                                {{ ucfirst($p) }}
                            </option>
                            @endforeach
                        </select>
                    </div>
                    <div class="form-group">
                        <label>COD Amount (Rs.)</label>
                        <input type="number" name="cod_amount" value="{{ old('cod_amount', $shipment->cod_amount) }}" step="0.01" min="0" placeholder="0.00">
                    </div>
                    <div class="form-group">
                        <label>Assign Agent</label>
                        <select name="agent_id">
                            <option value="">— Unassigned —</option>
                            @foreach($agents as $agent)
                            <option value="{{ $agent->id }}" {{ old('agent_id', $shipment->agent_id) == $agent->id ? 'selected' : '' }}>
                                {{ $agent->branch_name }} ({{ $agent->city }})
                            </option>
                            @endforeach
                        </select>
                    </div>
                    <div class="form-group">
                        <label>Expected Delivery</label>
                        <input type="date" name="expected_delivery" value="{{ old('expected_delivery', optional($shipment->expected_delivery)->format('Y-m-d')) }}">
                    </div>
                    <div class="form-group">
                        <label>Notes</label>
                        <textarea name="notes" placeholder="Internal notes…">{{ old('notes', $shipment->notes) }}</textarea>
                    </div>
                </div>
            </div>

        </div>

        {{-- ── Actions ── --}}
        <div class="form-actions">
            <button type="submit" class="action-btn btn--warn">
                <svg viewBox="0 0 24 24"><path d="M19 21H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h11l5 5v14a2 2 0 0 1-2 2z"/><polyline points="17 21 17 13 7 13 7 21"/><polyline points="7 3 7 8 15 8"/></svg>
                Update Shipment
            </button>
            <a href="{{ route('admin.shipments.show', $shipment) }}" class="action-btn btn--ghost">
                <svg viewBox="0 0 24 24"><line x1="18" y1="6" x2="6" y2="18"/><line x1="6" y1="6" x2="18" y2="18"/></svg>
                Cancel
            </a>
        </div>

    </form>

</div>

@endsection