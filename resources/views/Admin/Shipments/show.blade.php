@extends('layouts.admin')
@section('title', 'Shipment Details')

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

    .header-actions { display: flex; align-items: center; gap: 0.6rem; flex-wrap: wrap; }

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

    .btn--primary  { background: var(--text-primary); color: #fff; border-color: var(--text-primary); }
    .btn--primary:hover { background: #2a2a28; }

    .btn--warn     { background: #fef9ec; color: #b45309; border-color: #fde68a; }
    .btn--warn:hover { background: #b45309; color: #fff; border-color: #b45309; }

    .btn--success  { background: #edfaf3; color: #166534; border-color: #bbf7d0; }
    .btn--success:hover { background: #166534; color: #fff; border-color: #166534; }

    .btn--ghost {
        background: var(--card-bg);
        color: var(--text-secondary);
        border-color: var(--border);
        box-shadow: var(--shadow-sm);
    }
    .btn--ghost:hover { background: var(--muted-bg); border-color: var(--border-strong); color: var(--text-primary); }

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
    }

    .section-card__body { padding: 1.35rem 1.5rem; }

    /* ── Info rows ── */
    .info-list {
        display: flex;
        flex-direction: column;
        gap: 0;
    }

    .info-row {
        display: flex;
        align-items: baseline;
        gap: 0.75rem;
        padding: 0.62rem 0;
        border-bottom: 1px solid var(--border);
    }

    .info-row:last-child { border-bottom: none; }

    .info-row__label {
        font-size: 0.72rem;
        font-weight: 600;
        text-transform: uppercase;
        letter-spacing: 0.07em;
        color: var(--text-muted);
        min-width: 120px;
        flex-shrink: 0;
    }

    .info-row__value {
        font-size: 0.845rem;
        color: var(--text-primary);
        font-weight: 500;
    }

    .info-row__value.mono {
        font-family: var(--font-mono);
        font-size: 0.8rem;
    }

    .info-row__value.muted {
        color: var(--text-secondary);
        font-weight: 400;
    }

    /* ── Grids ── */
    .grid-2 {
        display: grid;
        grid-template-columns: 1fr 1fr;
        gap: 1.25rem;
        margin-bottom: 1.25rem;
        animation: fadeUp 0.5s ease 0.05s both;
    }

    .grid-3 {
        display: grid;
        grid-template-columns: 1fr 1fr 1fr;
        gap: 1.25rem;
        margin-bottom: 1.25rem;
        animation: fadeUp 0.5s ease 0.1s both;
    }

    .grid-1 {
        margin-bottom: 1.25rem;
        animation: fadeUp 0.5s ease 0.15s both;
    }

    /* ── Badges ── */
    .badge {
        display: inline-flex;
        align-items: center;
        gap: 0.35rem;
        padding: 0.28rem 0.72rem;
        border-radius: 999px;
        font-size: 0.71rem;
        font-weight: 600;
        letter-spacing: 0.04em;
        white-space: nowrap;
        border: 1px solid transparent;
    }

    .badge::before {
        content: '';
        width: 5px; height: 5px;
        border-radius: 50%;
        background: currentColor;
        flex-shrink: 0;
    }

    .badge-booked           { background: #eef1fd; color: #3b5bdb; border-color: #d0d8f8; }
    .badge-in_transit       { background: #fef9ec; color: #b45309; border-color: #fde68a; }
    .badge-out_for_delivery { background: #fff3ed; color: #c2410c; border-color: #fdd0b3; }
    .badge-delivered        { background: #edfaf3; color: #166534; border-color: #bbf7d0; }
    .badge-returned         { background: #f5f5f3; color: #57534e; border-color: #e0ddd8; }
    .badge-cancelled        { background: #fef2f2; color: #b91c1c; border-color: #fecaca; }
    .badge-pending          { background: #f5f3ff; color: #6d28d9; border-color: #ddd6fe; }
    .badge-sent             { background: #edfaf3; color: #166534; border-color: #bbf7d0; }
    .badge-failed           { background: #fef2f2; color: #b91c1c; border-color: #fecaca; }

    /* ── Forms inside cards ── */
    .form-group {
        display: flex;
        flex-direction: column;
        gap: 0.35rem;
        margin-bottom: 0.9rem;
    }

    .form-group:last-of-type { margin-bottom: 1rem; }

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

    .form-group textarea { resize: vertical; min-height: 68px; line-height: 1.5; }

    .form-group select {
        background-image: url("data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' width='12' height='12' viewBox='0 0 24 24' fill='none' stroke='%23b0aea8' stroke-width='2' stroke-linecap='round' stroke-linejoin='round'%3E%3Cpolyline points='6 9 12 15 18 9'/%3E%3C/svg%3E");
        background-repeat: no-repeat;
        background-position: right 0.75rem center;
        padding-right: 2.25rem;
        cursor: pointer;
    }

    .current-agent-note {
        font-size: 0.8rem;
        color: var(--text-secondary);
        margin-bottom: 0.9rem;
        padding: 0.5rem 0.75rem;
        background: var(--muted-bg);
        border-radius: var(--radius-sm);
        border: 1px solid var(--border);
    }

    .current-agent-note strong { color: var(--text-primary); font-weight: 600; }

    .no-action-note {
        font-size: 0.845rem;
        color: var(--text-secondary);
        padding: 0.75rem 0;
    }

    /* ── Timeline ── */
    .timeline { display: flex; flex-direction: column; gap: 0; }

    .timeline-item {
        display: grid;
        grid-template-columns: 130px auto 1fr 1fr auto;
        align-items: start;
        gap: 1rem;
        padding: 0.9rem 0;
        border-bottom: 1px solid var(--border);
    }

    .timeline-item:last-child { border-bottom: none; }

    .timeline-time {
        font-family: var(--font-mono);
        font-size: 0.74rem;
        color: var(--text-muted);
        padding-top: 0.15rem;
        white-space: nowrap;
    }

    .timeline-location {
        font-size: 0.835rem;
        color: var(--text-secondary);
        font-weight: 500;
    }

    .timeline-remarks {
        font-size: 0.8rem;
        color: var(--text-muted);
    }

    .timeline-by {
        font-size: 0.75rem;
        color: var(--text-muted);
        font-family: var(--font-mono);
        text-align: right;
        white-space: nowrap;
    }

    .timeline-empty {
        font-size: 0.875rem;
        color: var(--text-muted);
        padding: 2rem 0;
        text-align: center;
    }

    /* ── Notification logs table ── */
    .dash-table {
        width: 100%;
        border-collapse: collapse;
        font-size: 0.845rem;
    }

    .dash-table thead tr {
        background: var(--muted-bg);
        border-bottom: 1px solid var(--border);
    }

    .dash-table thead th {
        padding: 0.7rem 1.4rem;
        text-align: left;
        font-size: 0.68rem;
        text-transform: uppercase;
        letter-spacing: 0.09em;
        color: var(--text-muted);
        font-weight: 600;
        white-space: nowrap;
    }

    .dash-table tbody tr {
        border-bottom: 1px solid var(--border);
        transition: background 0.12s;
    }

    .dash-table tbody tr:last-child { border-bottom: none; }
    .dash-table tbody tr:hover { background: var(--muted-bg); }

    .dash-table td {
        padding: 0.9rem 1.4rem;
        vertical-align: middle;
    }

    .cell-mono { font-family: var(--font-mono); font-size: 0.78rem; color: var(--text-muted); }
    .cell-sub  { font-size: 0.74rem; color: var(--text-muted); font-family: var(--font-mono); margin-top: 2px; }

    /* ── Keyframes ── */
    @keyframes fadeUp {
        from { opacity: 0; transform: translateY(12px); }
        to   { opacity: 1; transform: translateY(0); }
    }

    /* ── Responsive ── */
    @media (max-width: 1100px) {
        .page { padding: 2rem 2rem 4rem; }
        .grid-3 { grid-template-columns: 1fr 1fr; }
    }

    @media (max-width: 768px) {
        .page { padding: 1.5rem 1.25rem 3rem; }
        .grid-2, .grid-3 { grid-template-columns: 1fr; }
        .timeline-item { grid-template-columns: 1fr 1fr; gap: 0.5rem; }
        .timeline-by { text-align: left; }
    }

    @media (max-width: 540px) {
        .page { padding: 1.25rem 1rem 3rem; }
        .page-header__title { font-size: 1.3rem; }
        .info-row__label { min-width: 100px; }
        .timeline-item { grid-template-columns: 1fr; }
    }
</style>

<div class="page">

    {{-- ── Header ── --}}
    <div class="page-header">
        <div>
            <h1 class="page-header__title">Shipment Details</h1>
            <p class="page-header__sub">{{ $shipment->consignment_no }}</p>
        </div>
        <div class="header-actions">
            <a href="{{ route('admin.shipments.edit', $shipment) }}" class="action-btn btn--warn">
                <svg viewBox="0 0 24 24"><path d="M11 4H4a2 2 0 0 0-2 2v14a2 2 0 0 0 2 2h14a2 2 0 0 0 2-2v-7"/><path d="M18.5 2.5a2.121 2.121 0 0 1 3 3L12 15l-4 1 1-4 9.5-9.5z"/></svg>
                Edit
            </a>
            <a href="{{ route('admin.shipments.print', $shipment) }}" class="action-btn btn--ghost" target="_blank">
                <svg viewBox="0 0 24 24"><polyline points="6 9 6 2 18 2 18 9"/><path d="M6 18H4a2 2 0 0 1-2-2v-5a2 2 0 0 1 2-2h16a2 2 0 0 1 2 2v5a2 2 0 0 1-2 2h-2"/><rect x="6" y="14" width="12" height="8"/></svg>
                Print
            </a>
            <a href="{{ route('admin.shipments.index') }}" class="action-btn btn--ghost">
                <svg viewBox="0 0 24 24"><line x1="19" y1="12" x2="5" y2="12"/><polyline points="12 19 5 12 12 5"/></svg>
                Back
            </a>
        </div>
    </div>

    {{-- ── Top 2-col: Shipment Info + Billing ── --}}
    <div class="grid-2">

        <div class="section-card">
            <div class="section-card__head">
                <div class="section-card__icon">
                    <svg viewBox="0 0 24 24"><path d="M21 16V8a2 2 0 0 0-1-1.73l-7-4a2 2 0 0 0-2 0l-7 4A2 2 0 0 0 3 8v8a2 2 0 0 0 1 1.73l7 4a2 2 0 0 0 2 0l7-4A2 2 0 0 0 21 16z"/><polyline points="3.27 6.96 12 12.01 20.73 6.96"/><line x1="12" y1="22.08" x2="12" y2="12"/></svg>
                </div>
                <span class="section-card__title">Shipment Info</span>
            </div>
            <div class="section-card__body">
                <div class="info-list">
                    <div class="info-row">
                        <span class="info-row__label">Consignment</span>
                        <span class="info-row__value mono">{{ $shipment->consignment_no }}</span>
                    </div>
                    <div class="info-row">
                        <span class="info-row__label">Type</span>
                        <span class="info-row__value">{{ ucfirst($shipment->shipment_type) }}</span>
                    </div>
                    <div class="info-row">
                        <span class="info-row__label">Weight</span>
                        <span class="info-row__value mono">{{ $shipment->weight }} {{ $shipment->weight_unit }}</span>
                    </div>
                    <div class="info-row">
                        <span class="info-row__label">Pieces</span>
                        <span class="info-row__value mono">{{ $shipment->pieces }}</span>
                    </div>
                    <div class="info-row">
                        <span class="info-row__label">Description</span>
                        <span class="info-row__value muted">{{ $shipment->description ?? '—' }}</span>
                    </div>
                    <div class="info-row">
                        <span class="info-row__label">Status</span>
                        <span class="info-row__value">
                            <span class="badge badge-{{ $shipment->status }}">
                                {{ ucfirst(str_replace('_', ' ', $shipment->status)) }}
                            </span>
                        </span>
                    </div>
                    <div class="info-row">
                        <span class="info-row__label">Created By</span>
                        <span class="info-row__value muted">{{ $shipment->createdBy?->name }}</span>
                    </div>
                    <div class="info-row">
                        <span class="info-row__label">Created At</span>
                        <span class="info-row__value mono">{{ $shipment->created_at->format('d M Y H:i') }}</span>
                    </div>
                    <div class="info-row">
                        <span class="info-row__label">Expected Del.</span>
                        <span class="info-row__value mono">{{ optional($shipment->expected_delivery)->format('d M Y') ?? '—' }}</span>
                    </div>
                    <div class="info-row">
                        <span class="info-row__label">Delivered At</span>
                        <span class="info-row__value mono">{{ optional($shipment->delivered_at)->format('d M Y H:i') ?? '—' }}</span>
                    </div>
                </div>
            </div>
        </div>

        <div class="section-card">
            <div class="section-card__head">
                <div class="section-card__icon">
                    <svg viewBox="0 0 24 24"><rect x="2" y="5" width="20" height="14" rx="2"/><line x1="2" y1="10" x2="22" y2="10"/></svg>
                </div>
                <span class="section-card__title">Billing</span>
            </div>
            <div class="section-card__body">
                <div class="info-list">
                    <div class="info-row">
                        <span class="info-row__label">Charges</span>
                        <span class="info-row__value mono">Rs. {{ number_format($shipment->charges, 2) }}</span>
                    </div>
                    <div class="info-row">
                        <span class="info-row__label">COD Amount</span>
                        <span class="info-row__value mono">Rs. {{ number_format($shipment->cod_amount, 2) }}</span>
                    </div>
                    <div class="info-row">
                        <span class="info-row__label">Payment Type</span>
                        <span class="info-row__value">{{ ucfirst($shipment->payment_type) }}</span>
                    </div>
                    <div class="info-row">
                        <span class="info-row__label">Paid</span>
                        <span class="info-row__value">
                            @if($shipment->is_paid)
                                <span class="badge badge-delivered">Paid</span>
                            @else
                                <span class="badge badge-cancelled">Unpaid</span>
                            @endif
                        </span>
                    </div>
                </div>
            </div>
        </div>

    </div>

    {{-- ── Sender + Receiver ── --}}
    <div class="grid-2">

        <div class="section-card">
            <div class="section-card__head">
                <div class="section-card__icon">
                    <svg viewBox="0 0 24 24"><path d="M21 10V8a2 2 0 0 0-2-2H5a2 2 0 0 0-2 2v10a2 2 0 0 0 2 2h14a2 2 0 0 0 2-2v-2"/><polyline points="7 8 12 13 17 8"/><line x1="12" y1="13" x2="12" y2="21"/></svg>
                </div>
                <span class="section-card__title">Sender</span>
            </div>
            <div class="section-card__body">
                <div class="info-list">
                    <div class="info-row">
                        <span class="info-row__label">Name</span>
                        <span class="info-row__value">{{ $shipment->sender?->name }}</span>
                    </div>
                    <div class="info-row">
                        <span class="info-row__label">Phone</span>
                        <span class="info-row__value mono">{{ $shipment->sender?->phone }}</span>
                    </div>
                    <div class="info-row">
                        <span class="info-row__label">Email</span>
                        <span class="info-row__value mono">{{ $shipment->sender?->email ?? '—' }}</span>
                    </div>
                    <div class="info-row">
                        <span class="info-row__label">City</span>
                        <span class="info-row__value">{{ $shipment->origin_city }}</span>
                    </div>
                    <div class="info-row">
                        <span class="info-row__label">Address</span>
                        <span class="info-row__value muted">{{ $shipment->origin_address ?? '—' }}</span>
                    </div>
                </div>
            </div>
        </div>

        <div class="section-card">
            <div class="section-card__head">
                <div class="section-card__icon">
                    <svg viewBox="0 0 24 24"><path d="M22 16.92v3a2 2 0 0 1-2.18 2A19.79 19.79 0 0 1 11.39 18a19.5 19.5 0 0 1-6-6A19.79 19.79 0 0 1 2.12 3.18 2 2 0 0 1 4.11 1h3a2 2 0 0 1 2 1.72c.127.96.361 1.903.7 2.81a2 2 0 0 1-.45 2.11L8.09 8.91a16 16 0 0 0 6 6l1.27-1.27a2 2 0 0 1 2.11-.45c.907.339 1.85.573 2.81.7A2 2 0 0 1 22 16.92z"/></svg>
                </div>
                <span class="section-card__title">Receiver</span>
            </div>
            <div class="section-card__body">
                <div class="info-list">
                    <div class="info-row">
                        <span class="info-row__label">Name</span>
                        <span class="info-row__value">{{ $shipment->receiver?->name }}</span>
                    </div>
                    <div class="info-row">
                        <span class="info-row__label">Phone</span>
                        <span class="info-row__value mono">{{ $shipment->receiver?->phone }}</span>
                    </div>
                    <div class="info-row">
                        <span class="info-row__label">Email</span>
                        <span class="info-row__value mono">{{ $shipment->receiver?->email ?? '—' }}</span>
                    </div>
                    <div class="info-row">
                        <span class="info-row__label">City</span>
                        <span class="info-row__value">{{ $shipment->destination_city }}</span>
                    </div>
                    <div class="info-row">
                        <span class="info-row__label">Address</span>
                        <span class="info-row__value muted">{{ $shipment->destination_address ?? '—' }}</span>
                    </div>
                </div>
            </div>
        </div>

    </div>

    {{-- ── Update Status + Assign Agent ── --}}
    <div class="grid-2">

        <div class="section-card">
            <div class="section-card__head">
                <div class="section-card__icon">
                    <svg viewBox="0 0 24 24"><polyline points="1 4 1 10 7 10"/><path d="M3.51 15a9 9 0 1 0 .49-3.51"/></svg>
                </div>
                <span class="section-card__title">Update Status</span>
            </div>
            <div class="section-card__body">
                @if(count($allowedStatuses) > 0)
                <form method="POST" action="{{ route('admin.shipments.updateStatus', $shipment) }}">
                    @csrf
                    <div class="form-group">
                        <label>New Status</label>
                        <select name="status" required>
                            @foreach($allowedStatuses as $s)
                            <option value="{{ $s }}">{{ ucfirst(str_replace('_', ' ', $s)) }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div class="form-group">
                        <label>Location</label>
                        <input type="text" name="location" placeholder="e.g. Lahore Warehouse">
                    </div>
                    <div class="form-group">
                        <label>Remarks</label>
                        <textarea name="remarks" rows="2" placeholder="Optional notes…"></textarea>
                    </div>
                    <button type="submit" class="action-btn btn--primary" style="width:100%; justify-content:center;">
                        <svg viewBox="0 0 24 24"><polyline points="1 4 1 10 7 10"/><path d="M3.51 15a9 9 0 1 0 .49-3.51"/></svg>
                        Update Status
                    </button>
                </form>
                @else
                <p class="no-action-note">
                    No further updates allowed.<br>
                    Current status:
                    <span class="badge badge-{{ $shipment->status }}" style="margin-top:0.5rem;">
                        {{ ucfirst(str_replace('_', ' ', $shipment->status)) }}
                    </span>
                </p>
                @endif
            </div>
        </div>

        <div class="section-card">
            <div class="section-card__head">
                <div class="section-card__icon">
                    <svg viewBox="0 0 24 24"><path d="M17 21v-2a4 4 0 0 0-4-4H5a4 4 0 0 0-4 4v2"/><circle cx="9" cy="7" r="4"/><path d="M23 21v-2a4 4 0 0 0-3-3.87"/><path d="M16 3.13a4 4 0 0 1 0 7.75"/></svg>
                </div>
                <span class="section-card__title">Assign Agent</span>
            </div>
            <div class="section-card__body">
                <div class="current-agent-note">
                    Current: <strong>{{ $shipment->agent?->branch_name ?? 'Unassigned' }}</strong>
                </div>
                <form method="POST" action="{{ route('admin.shipments.assignAgent', $shipment) }}">
                    @csrf
                    <div class="form-group">
                        <label>Select Agent</label>
                        <select name="agent_id" required>
                            @foreach($agents as $agent)
                            <option value="{{ $agent->id }}" {{ $shipment->agent_id == $agent->id ? 'selected' : '' }}>
                                {{ $agent->branch_name }} ({{ $agent->city }})
                            </option>
                            @endforeach
                        </select>
                    </div>
                    <button type="submit" class="action-btn btn--primary" style="width:100%; justify-content:center;">
                        <svg viewBox="0 0 24 24"><path d="M17 21v-2a4 4 0 0 0-4-4H5a4 4 0 0 0-4 4v2"/><circle cx="9" cy="7" r="4"/></svg>
                        Assign Agent
                    </button>
                </form>
            </div>
        </div>

    </div>

    {{-- ── Tracking Timeline ── --}}
    <div class="grid-1">
        <div class="section-card">
            <div class="section-card__head">
                <div class="section-card__icon">
                    <svg viewBox="0 0 24 24"><circle cx="12" cy="12" r="10"/><polyline points="12 6 12 12 16 14"/></svg>
                </div>
                <span class="section-card__title">Tracking Timeline</span>
            </div>
            <div class="section-card__body">
                <div class="timeline">
                    @forelse($shipment->statuses as $status)
                    <div class="timeline-item">
                        <span class="timeline-time">{{ $status->status_time?->format('d M Y H:i') }}</span>
                        <span><span class="badge badge-{{ $status->status }}">{{ ucfirst(str_replace('_', ' ', $status->status)) }}</span></span>
                        <span class="timeline-location">{{ $status->location }}</span>
                        <span class="timeline-remarks">{{ $status->remarks }}</span>
                        <span class="timeline-by">by {{ $status->updatedBy?->name }}</span>
                    </div>
                    @empty
                    <p class="timeline-empty">No status history yet.</p>
                    @endforelse
                </div>
            </div>
        </div>
    </div>

    {{-- ── Notification Logs ── --}}
    @if($shipment->emailLogs->count() > 0)
    <div class="grid-1">
        <div class="section-card">
            <div class="section-card__head">
                <div class="section-card__icon">
                    <svg viewBox="0 0 24 24"><path d="M4 4h16c1.1 0 2 .9 2 2v12c0 1.1-.9 2-2 2H4c-1.1 0-2-.9-2-2V6c0-1.1.9-2 2-2z"/><polyline points="22,6 12,13 2,6"/></svg>
                </div>
                <span class="section-card__title">Notification Logs</span>
            </div>
            <div class="table-scroll" style="overflow-x:auto;">
                <table class="dash-table">
                    <thead>
                        <tr>
                            <th>Subject</th>
                            <th>Recipient</th>
                            <th>Message</th>
                            <th>Status</th>
                            <th>Sent At</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($shipment->emailLogs as $log)
                        <tr>
                            <td style="font-size:0.835rem; font-weight:500;">{{ $log->subject }}</td>
                            <td>
                                <div style="font-size:0.835rem; font-weight:500;">{{ $log->recipient_name }}</div>
                                <div class="cell-sub">{{ $log->recipient_email }}</div>
                            </td>
                            <td style="font-size:0.82rem; color:var(--text-secondary);">{{ Str::limit($log->message, 80) }}</td>
                            <td>
                                <span class="badge badge-{{ $log->status }}">
                                    {{ ucfirst($log->status) }}
                                </span>
                            </td>
                            <td><span class="cell-mono">{{ $log->created_at->format('d M Y H:i') }}</span></td>
                        </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>
    </div>
    @endif

</div>

@endsection