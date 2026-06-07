<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{ $shipment->consignment_no }} — Receipt</title>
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
        }

        body {
            font-family: var(--font);
            background: var(--page-bg);
            color: var(--text-primary);
            min-height: 100vh;
            padding: 2rem 2.5rem 4rem;
        }

        /* ── Print bar ── */
        .print-bar {
            display: flex;
            align-items: center;
            justify-content: space-between;
            margin-bottom: 1.75rem;
            flex-wrap: wrap;
            gap: 0.75rem;
        }

        .print-bar__left {
            font-size: 0.835rem;
            color: var(--text-muted);
            font-family: var(--font-mono);
        }

        .print-actions { display: flex; gap: 0.6rem; }

        .btn {
            display: inline-flex;
            align-items: center;
            gap: 0.5rem;
            padding: 0.55rem 1.1rem;
            border-radius: var(--radius-md);
            font-size: 0.835rem;
            font-weight: 500;
            font-family: var(--font);
            border: 1px solid transparent;
            cursor: pointer;
            transition: all 0.18s ease;
            text-decoration: none;
            line-height: 1;
            white-space: nowrap;
        }

        .btn svg {
            width: 14px; height: 14px;
            stroke: currentColor; fill: none;
            stroke-width: 2; stroke-linecap: round; stroke-linejoin: round;
        }

        .btn:active { transform: scale(0.975); }

        .btn--primary { background: var(--text-primary); color: #fff; border-color: var(--text-primary); }
        .btn--primary:hover { background: #2a2a28; }

        .btn--ghost {
            background: var(--card-bg);
            color: var(--text-secondary);
            border-color: var(--border);
            box-shadow: var(--shadow-sm);
        }
        .btn--ghost:hover { background: var(--muted-bg); border-color: var(--border-strong); color: var(--text-primary); }

        /* ── Receipt wrapper ── */
        .receipt {
            background: var(--card-bg);
            border: 1px solid var(--border);
            border-radius: var(--radius-lg);
            overflow: hidden;
            box-shadow: var(--shadow-sm);
            max-width: 900px;
            margin: 0 auto;
        }

        /* ── Receipt header ── */
        .receipt-header {
            padding: 2rem 2.5rem 1.75rem;
            border-bottom: 1px solid var(--border);
            display: flex;
            align-items: flex-start;
            justify-content: space-between;
            gap: 1.5rem;
            flex-wrap: wrap;
            background: var(--muted-bg);
        }

        .receipt-header__brand {
            display: flex;
            align-items: center;
            gap: 0.75rem;
        }

        .brand-icon {
            width: 40px; height: 40px;
            border-radius: var(--radius-md);
            background: var(--text-primary);
            display: flex; align-items: center; justify-content: center;
            flex-shrink: 0;
        }

        .brand-icon svg {
            width: 18px; height: 18px;
            stroke: #fff; fill: none;
            stroke-width: 1.8; stroke-linecap: round; stroke-linejoin: round;
        }

        .brand-name {
            font-size: 1.05rem;
            font-weight: 600;
            letter-spacing: -0.02em;
            color: var(--text-primary);
        }

        .brand-sub {
            font-size: 0.75rem;
            color: var(--text-muted);
            margin-top: 0.15rem;
        }

        .receipt-header__consignment {
            text-align: right;
        }

        .consignment-no {
            font-family: var(--font-mono);
            font-size: 1.35rem;
            font-weight: 500;
            letter-spacing: 0.04em;
            color: var(--text-primary);
        }

        .consignment-label {
            font-size: 0.68rem;
            font-weight: 600;
            text-transform: uppercase;
            letter-spacing: 0.09em;
            color: var(--text-muted);
            margin-bottom: 0.25rem;
        }

        /* ── Status strip ── */
        .status-strip {
            padding: 0.7rem 2.5rem;
            border-bottom: 1px solid var(--border);
            display: flex;
            align-items: center;
            gap: 1rem;
            flex-wrap: wrap;
        }

        .status-strip__item {
            display: flex;
            align-items: center;
            gap: 0.5rem;
            font-size: 0.78rem;
            color: var(--text-secondary);
        }

        .status-strip__item strong {
            font-weight: 600;
            color: var(--text-primary);
        }

        .status-strip__sep {
            width: 1px; height: 14px;
            background: var(--border);
            flex-shrink: 0;
        }

        /* ── Badges ── */
        .badge {
            display: inline-flex;
            align-items: center;
            gap: 0.35rem;
            padding: 0.25rem 0.65rem;
            border-radius: 999px;
            font-size: 0.7rem;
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

        /* ── Info grid ── */
        .info-grid {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 0;
        }

        .info-section {
            padding: 1.5rem 2rem;
            border-bottom: 1px solid var(--border);
        }

        .info-section:nth-child(odd) { border-right: 1px solid var(--border); }

        .info-section__title {
            display: flex;
            align-items: center;
            gap: 0.5rem;
            font-size: 0.72rem;
            font-weight: 600;
            text-transform: uppercase;
            letter-spacing: 0.08em;
            color: var(--text-muted);
            margin-bottom: 1rem;
        }

        .info-section__title svg {
            width: 13px; height: 13px;
            stroke: var(--text-muted); fill: none;
            stroke-width: 1.9; stroke-linecap: round; stroke-linejoin: round;
        }

        .info-row {
            display: flex;
            justify-content: space-between;
            align-items: baseline;
            gap: 1rem;
            padding: 0.42rem 0;
            border-bottom: 1px solid var(--border);
        }

        .info-row:last-child { border-bottom: none; }

        .info-row__label {
            font-size: 0.775rem;
            color: var(--text-muted);
            flex-shrink: 0;
        }

        .info-row__value {
            font-size: 0.825rem;
            font-weight: 500;
            color: var(--text-primary);
            text-align: right;
        }

        .info-row__value.mono {
            font-family: var(--font-mono);
            font-size: 0.78rem;
        }

        /* ── Timeline ── */
        .timeline-section {
            padding: 1.5rem 2rem;
            border-bottom: 1px solid var(--border);
        }

        .timeline-section__title {
            display: flex;
            align-items: center;
            gap: 0.5rem;
            font-size: 0.72rem;
            font-weight: 600;
            text-transform: uppercase;
            letter-spacing: 0.08em;
            color: var(--text-muted);
            margin-bottom: 1rem;
        }

        .timeline-section__title svg {
            width: 13px; height: 13px;
            stroke: var(--text-muted); fill: none;
            stroke-width: 1.9; stroke-linecap: round; stroke-linejoin: round;
        }

        .timeline-row {
            display: grid;
            grid-template-columns: 130px auto 1fr 1fr;
            align-items: start;
            gap: 1rem;
            padding: 0.65rem 0;
            border-bottom: 1px solid var(--border);
        }

        .timeline-row:last-child { border-bottom: none; }

        .timeline-time {
            font-family: var(--font-mono);
            font-size: 0.72rem;
            color: var(--text-muted);
        }

        .timeline-location {
            font-size: 0.8rem;
            color: var(--text-secondary);
            font-weight: 500;
        }

        .timeline-remarks {
            font-size: 0.78rem;
            color: var(--text-muted);
        }

        .timeline-empty {
            font-size: 0.835rem;
            color: var(--text-muted);
            padding: 1rem 0;
        }

        /* ── Receipt footer ── */
        .receipt-footer {
            padding: 1.1rem 2.5rem;
            display: flex;
            align-items: center;
            justify-content: space-between;
            flex-wrap: wrap;
            gap: 0.5rem;
            background: var(--muted-bg);
        }

        .receipt-footer__printed {
            font-size: 0.72rem;
            color: var(--text-muted);
            font-family: var(--font-mono);
        }

        .receipt-footer__note {
            font-size: 0.72rem;
            color: var(--text-muted);
        }

        /* ── Print styles ── */
        @media print {
            body {
                background: #fff;
                padding: 0;
            }

            .print-bar { display: none !important; }

            .receipt {
                border: none;
                border-radius: 0;
                box-shadow: none;
                max-width: 100%;
            }

            .receipt-header { background: #f7f6f2; }
            .receipt-footer { background: #f7f6f2; }
            .info-section    { background: #fff; }

            .badge {
                -webkit-print-color-adjust: exact;
                print-color-adjust: exact;
            }
        }

        @media (max-width: 640px) {
            body { padding: 1.25rem 1rem 3rem; }
            .info-grid { grid-template-columns: 1fr; }
            .info-section:nth-child(odd) { border-right: none; }
            .receipt-header { padding: 1.5rem; }
            .receipt-header__consignment { text-align: left; }
            .timeline-row { grid-template-columns: 1fr 1fr; gap: 0.5rem; }
            .status-strip { padding: 0.7rem 1.5rem; }
            .timeline-section, .info-section { padding: 1.25rem 1.5rem; }
            .receipt-footer { padding: 1rem 1.5rem; }
        }
    </style>
</head>
<body>

    {{-- ── Print bar (screen only) ── --}}
    <div class="print-bar no-print">
        <span class="print-bar__left">{{ $shipment->consignment_no }} — Shipment Receipt</span>
        <div class="print-actions">
            <button onclick="window.print()" class="btn btn--primary">
                <svg viewBox="0 0 24 24"><polyline points="6 9 6 2 18 2 18 9"/><path d="M6 18H4a2 2 0 0 1-2-2v-5a2 2 0 0 1 2-2h16a2 2 0 0 1 2 2v5a2 2 0 0 1-2 2h-2"/><rect x="6" y="14" width="12" height="8"/></svg>
                Print
            </button>
            <button onclick="window.close()" class="btn btn--ghost">
                <svg viewBox="0 0 24 24"><line x1="18" y1="6" x2="6" y2="18"/><line x1="6" y1="6" x2="18" y2="18"/></svg>
                Close
            </button>
        </div>
    </div>

    {{-- ── Receipt ── --}}
    <div class="receipt">

        {{-- Header --}}
        <div class="receipt-header">
            <div class="receipt-header__brand">
                <div class="brand-icon">
                    <svg viewBox="0 0 24 24"><path d="M21 16V8a2 2 0 0 0-1-1.73l-7-4a2 2 0 0 0-2 0l-7 4A2 2 0 0 0 3 8v8a2 2 0 0 0 1 1.73l7 4a2 2 0 0 0 2 0l7-4A2 2 0 0 0 21 16z"/><polyline points="3.27 6.96 12 12.01 20.73 6.96"/><line x1="12" y1="22.08" x2="12" y2="12"/></svg>
                </div>
                <div>
                    <div class="brand-name">Courier Management System</div>
                    <div class="brand-sub">Shipment Receipt</div>
                </div>
            </div>
            <div class="receipt-header__consignment">
                <div class="consignment-label">Consignment No.</div>
                <div class="consignment-no">{{ $shipment->consignment_no }}</div>
            </div>
        </div>

        {{-- Status strip --}}
        <div class="status-strip">
            <div class="status-strip__item">
                Status:&nbsp;
                <span class="badge badge-{{ $shipment->status }}">
                    {{ ucfirst(str_replace('_', ' ', $shipment->status)) }}
                </span>
            </div>
            <div class="status-strip__sep"></div>
            <div class="status-strip__item">
                Agent: <strong>{{ $shipment->agent?->branch_name ?? 'Unassigned' }}</strong>
            </div>
            <div class="status-strip__sep"></div>
            <div class="status-strip__item">
                Expected: <strong>{{ optional($shipment->expected_delivery)->format('d M Y') ?? '—' }}</strong>
            </div>
            <div class="status-strip__sep"></div>
            <div class="status-strip__item">
                Booked: <strong>{{ $shipment->created_at->format('d M Y') }}</strong>
            </div>
        </div>

        {{-- Info grid --}}
        <div class="info-grid">

            {{-- Sender --}}
            <div class="info-section">
                <div class="info-section__title">
                    <svg viewBox="0 0 24 24"><path d="M21 10V8a2 2 0 0 0-2-2H5a2 2 0 0 0-2 2v10a2 2 0 0 0 2 2h14a2 2 0 0 0 2-2v-2"/><polyline points="7 8 12 13 17 8"/><line x1="12" y1="13" x2="12" y2="21"/></svg>
                    Sender
                </div>
                <div class="info-row">
                    <span class="info-row__label">Name</span>
                    <span class="info-row__value">{{ $shipment->sender?->name }}</span>
                </div>
                <div class="info-row">
                    <span class="info-row__label">Phone</span>
                    <span class="info-row__value mono">{{ $shipment->sender?->phone }}</span>
                </div>
                <div class="info-row">
                    <span class="info-row__label">City</span>
                    <span class="info-row__value">{{ $shipment->origin_city }}</span>
                </div>
                <div class="info-row">
                    <span class="info-row__label">Address</span>
                    <span class="info-row__value">{{ $shipment->origin_address ?? '—' }}</span>
                </div>
            </div>

            {{-- Receiver --}}
            <div class="info-section">
                <div class="info-section__title">
                    <svg viewBox="0 0 24 24"><path d="M22 16.92v3a2 2 0 0 1-2.18 2A19.79 19.79 0 0 1 11.39 18a19.5 19.5 0 0 1-6-6A19.79 19.79 0 0 1 2.12 3.18 2 2 0 0 1 4.11 1h3a2 2 0 0 1 2 1.72c.127.96.361 1.903.7 2.81a2 2 0 0 1-.45 2.11L8.09 8.91a16 16 0 0 0 6 6l1.27-1.27a2 2 0 0 1 2.11-.45c.907.339 1.85.573 2.81.7A2 2 0 0 1 22 16.92z"/></svg>
                    Receiver
                </div>
                <div class="info-row">
                    <span class="info-row__label">Name</span>
                    <span class="info-row__value">{{ $shipment->receiver?->name }}</span>
                </div>
                <div class="info-row">
                    <span class="info-row__label">Phone</span>
                    <span class="info-row__value mono">{{ $shipment->receiver?->phone }}</span>
                </div>
                <div class="info-row">
                    <span class="info-row__label">City</span>
                    <span class="info-row__value">{{ $shipment->destination_city }}</span>
                </div>
                <div class="info-row">
                    <span class="info-row__label">Address</span>
                    <span class="info-row__value">{{ $shipment->destination_address ?? '—' }}</span>
                </div>
            </div>

            {{-- Package --}}
            <div class="info-section">
                <div class="info-section__title">
                    <svg viewBox="0 0 24 24"><path d="M21 16V8a2 2 0 0 0-1-1.73l-7-4a2 2 0 0 0-2 0l-7 4A2 2 0 0 0 3 8v8a2 2 0 0 0 1 1.73l7 4a2 2 0 0 0 2 0l7-4A2 2 0 0 0 21 16z"/><polyline points="3.27 6.96 12 12.01 20.73 6.96"/><line x1="12" y1="22.08" x2="12" y2="12"/></svg>
                    Package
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
                    <span class="info-row__value">{{ $shipment->description ?? '—' }}</span>
                </div>
            </div>

            {{-- Billing --}}
            <div class="info-section">
                <div class="info-section__title">
                    <svg viewBox="0 0 24 24"><rect x="2" y="5" width="20" height="14" rx="2"/><line x1="2" y1="10" x2="22" y2="10"/></svg>
                    Billing
                </div>
                <div class="info-row">
                    <span class="info-row__label">Charges</span>
                    <span class="info-row__value mono">Rs. {{ number_format($shipment->charges, 2) }}</span>
                </div>
                <div class="info-row">
                    <span class="info-row__label">COD Amount</span>
                    <span class="info-row__value mono">Rs. {{ number_format($shipment->cod_amount, 2) }}</span>
                </div>
                <div class="info-row">
                    <span class="info-row__label">Payment</span>
                    <span class="info-row__value">{{ ucfirst($shipment->payment_type) }}</span>
                </div>
                <div class="info-row">
                    <span class="info-row__label">Paid</span>
                    <span class="info-row__value">
                        <span class="badge {{ $shipment->is_paid ? 'badge-delivered' : 'badge-cancelled' }}">
                            {{ $shipment->is_paid ? 'Paid' : 'Unpaid' }}
                        </span>
                    </span>
                </div>
            </div>

        </div>

        {{-- Tracking timeline --}}
        <div class="timeline-section">
            <div class="timeline-section__title">
                <svg viewBox="0 0 24 24"><circle cx="12" cy="12" r="10"/><polyline points="12 6 12 12 16 14"/></svg>
                Tracking History
            </div>
            @forelse($shipment->statuses as $s)
            <div class="timeline-row">
                <span class="timeline-time">{{ $s->status_time?->format('d M Y H:i') }}</span>
                <span><span class="badge badge-{{ $s->status }}">{{ ucfirst(str_replace('_', ' ', $s->status)) }}</span></span>
                <span class="timeline-location">{{ $s->location }}</span>
                <span class="timeline-remarks">{{ $s->remarks }}</span>
            </div>
            @empty
            <p class="timeline-empty">No tracking history available.</p>
            @endforelse
        </div>

        {{-- Footer --}}
        <div class="receipt-footer">
            <span class="receipt-footer__printed">
                Printed on {{ now()->format('d M Y H:i') }}
            </span>
            <span class="receipt-footer__note">Courier Management System — Official Receipt</span>
        </div>

    </div>

</body>
</html>