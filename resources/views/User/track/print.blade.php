<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Tracking Receipt — {{ $shipment->consignment_no }}</title>
    <style>
        @import url('https://fonts.googleapis.com/css2?family=Geist:wght@300;400;500;600&family=Geist+Mono:wght@400;500&display=swap');

        *, *::before, *::after { box-sizing: border-box; margin: 0; padding: 0; }

        :root {
            --text-primary:   #111110;
            --text-secondary: #6b6a65;
            --text-muted:     #b0aea8;
            --border:         #e6e5df;
            --muted-bg:       #f7f6f2;
            --font:           'Geist', system-ui, sans-serif;
            --font-mono:      'Geist Mono', monospace;
        }

        body {
            font-family: var(--font);
            color: var(--text-primary);
            background: #fff;
            padding: 2rem 2.5rem;
            font-size: 13px;
            line-height: 1.5;
        }

        /* ─── Top bar ─── */
        .receipt-top {
            display: flex;
            align-items: flex-start;
            justify-content: space-between;
            padding-bottom: 1.25rem;
            border-bottom: 2px solid var(--text-primary);
            margin-bottom: 1.5rem;
            gap: 1rem;
        }

        .company-name {
            font-size: 1.4rem;
            font-weight: 600;
            letter-spacing: -0.03em;
            color: var(--text-primary);
        }

        .company-sub {
            font-size: 0.75rem;
            color: var(--text-muted);
            margin-top: 3px;
        }

        .receipt-title {
            text-align: right;
        }

        .receipt-title__label {
            font-size: 0.65rem;
            font-weight: 600;
            text-transform: uppercase;
            letter-spacing: 0.1em;
            color: var(--text-muted);
        }

        .receipt-title__no {
            font-family: var(--font-mono);
            font-size: 1.1rem;
            font-weight: 600;
            color: var(--text-primary);
            letter-spacing: -0.02em;
            margin-top: 2px;
        }

        /* ─── Status strip ─── */
        .status-strip {
            display: flex;
            align-items: center;
            gap: 0.75rem;
            background: var(--muted-bg);
            border: 1px solid var(--border);
            border-radius: 8px;
            padding: 0.85rem 1.1rem;
            margin-bottom: 1.5rem;
        }

        .status-strip__label {
            font-size: 0.65rem;
            font-weight: 600;
            text-transform: uppercase;
            letter-spacing: 0.09em;
            color: var(--text-muted);
        }

        .status-strip__value {
            font-size: 0.9rem;
            font-weight: 600;
            color: var(--text-primary);
        }

        .status-strip__sep {
            width: 1px;
            height: 24px;
            background: var(--border);
        }

        /* ─── Route ─── */
        .route-bar {
            display: flex;
            align-items: center;
            gap: 1rem;
            background: var(--text-primary);
            color: #fff;
            border-radius: 8px;
            padding: 1rem 1.25rem;
            margin-bottom: 1.5rem;
        }

        .route-city {
            text-align: center;
            flex: 1;
        }

        .route-city__label {
            font-size: 0.6rem;
            font-weight: 600;
            text-transform: uppercase;
            letter-spacing: 0.1em;
            opacity: 0.6;
            margin-bottom: 3px;
        }

        .route-city__name {
            font-size: 1rem;
            font-weight: 600;
        }

        .route-arrow {
            display: flex;
            align-items: center;
            gap: 0.4rem;
            opacity: 0.5;
            flex-shrink: 0;
        }

        .route-arrow__line {
            width: 30px;
            height: 1px;
            background: #fff;
        }

        /* ─── Section ─── */
        .section {
            margin-bottom: 1.5rem;
        }

        .section-title {
            font-size: 0.65rem;
            font-weight: 600;
            text-transform: uppercase;
            letter-spacing: 0.1em;
            color: var(--text-muted);
            padding-bottom: 0.5rem;
            border-bottom: 1px solid var(--border);
            margin-bottom: 0.9rem;
        }

        /* ─── Info grid ─── */
        .info-grid {
            display: grid;
            grid-template-columns: 1fr 1fr 1fr;
            gap: 1rem;
        }

        .info-grid--2 { grid-template-columns: 1fr 1fr; }

        .info-item { display: flex; flex-direction: column; gap: 2px; }
        .info-item--full { grid-column: 1 / -1; }

        .info-label {
            font-size: 0.62rem;
            font-weight: 600;
            text-transform: uppercase;
            letter-spacing: 0.09em;
            color: var(--text-muted);
        }

        .info-value {
            font-size: 0.82rem;
            color: var(--text-primary);
            font-weight: 500;
        }

        .info-value--mono {
            font-family: var(--font-mono);
            font-size: 0.78rem;
        }

        /* ─── Timeline ─── */
        .timeline { display: flex; flex-direction: column; gap: 0; }

        .tl-item {
            display: flex;
            gap: 0.75rem;
            padding-bottom: 0.9rem;
        }

        .tl-item:last-child { padding-bottom: 0; }

        .tl-left {
            display: flex;
            flex-direction: column;
            align-items: center;
            flex-shrink: 0;
        }

        .tl-dot {
            width: 22px; height: 22px;
            border-radius: 50%;
            border: 1.5px solid var(--border);
            background: #fff;
            display: flex; align-items: center; justify-content: center;
            flex-shrink: 0;
        }

        .tl-dot--done {
            background: #edfaf3;
            border-color: #bbf7d0;
        }

        .tl-dot--active {
            background: var(--text-primary);
            border-color: var(--text-primary);
        }

        .tl-dot svg {
            width: 10px; height: 10px;
            stroke: var(--text-muted); fill: none;
            stroke-width: 2.5; stroke-linecap: round; stroke-linejoin: round;
        }

        .tl-dot--done svg { stroke: #166534; }
        .tl-dot--active svg { stroke: #fff; }

        .tl-line {
            width: 1px;
            flex: 1;
            background: var(--border);
            margin: 3px 0;
            min-height: 14px;
        }

        .tl-item:last-child .tl-line { display: none; }

        .tl-content { padding-top: 2px; }

        .tl-status {
            font-size: 0.8rem;
            font-weight: 600;
            color: var(--text-primary);
        }

        .tl-meta {
            font-size: 0.7rem;
            color: var(--text-muted);
            font-family: var(--font-mono);
            margin-top: 2px;
        }

        .tl-location {
            font-size: 0.7rem;
            color: var(--text-secondary);
            margin-top: 1px;
        }

        .tl-remarks {
            font-size: 0.72rem;
            color: var(--text-secondary);
            margin-top: 3px;
            padding: 0.3rem 0.5rem;
            background: var(--muted-bg);
            border-radius: 4px;
        }

        /* ─── Parties ─── */
        .parties-grid {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 1rem;
        }

        .party-box {
            border: 1px solid var(--border);
            border-radius: 8px;
            padding: 0.85rem 1rem;
        }

        .party-box__label {
            font-size: 0.6rem;
            font-weight: 600;
            text-transform: uppercase;
            letter-spacing: 0.09em;
            color: var(--text-muted);
            margin-bottom: 0.4rem;
        }

        .party-box__name {
            font-size: 0.875rem;
            font-weight: 600;
            color: var(--text-primary);
            margin-bottom: 2px;
        }

        .party-box__phone {
            font-family: var(--font-mono);
            font-size: 0.78rem;
            color: var(--text-secondary);
        }

        .party-box__address {
            font-size: 0.75rem;
            color: var(--text-muted);
            margin-top: 3px;
        }

        /* ─── Footer ─── */
        .receipt-footer {
            margin-top: 2rem;
            padding-top: 1rem;
            border-top: 1px solid var(--border);
            display: flex;
            justify-content: space-between;
            align-items: center;
            flex-wrap: wrap;
            gap: 0.5rem;
        }

        .receipt-footer__left {
            font-size: 0.72rem;
            color: var(--text-muted);
        }

        .receipt-footer__right {
            font-size: 0.72rem;
            color: var(--text-muted);
            font-family: var(--font-mono);
        }

        /* ─── Print button (screen only) ─── */
        .print-bar {
            display: flex;
            justify-content: flex-end;
            gap: 0.5rem;
            margin-bottom: 1.5rem;
        }

        .print-btn {
            display: inline-flex;
            align-items: center;
            gap: 0.4rem;
            padding: 0.5rem 1rem;
            border-radius: 8px;
            font-size: 0.8rem;
            font-weight: 500;
            font-family: var(--font);
            cursor: pointer;
            border: 1px solid #e6e5df;
            background: #fff;
            color: #6b6a65;
            transition: all 0.15s;
        }

        .print-btn svg { width: 13px; height: 13px; stroke: currentColor; fill: none; stroke-width: 2; stroke-linecap: round; stroke-linejoin: round; }
        .print-btn:hover { background: #f7f6f2; color: #111110; }

        .close-btn {
            background: #111110;
            color: #fff;
            border-color: #111110;
        }

        .close-btn:hover { background: #2a2a28; }

        @media print {
            .print-bar { display: none !important; }
            body { padding: 1rem 1.5rem; }
        }
    </style>
</head>
<body>

    {{-- ── Print / Close bar (screen only) ── --}}
    <div class="print-bar">
        <a href="{{ route('user.track.search') }}" style="text-decoration:none;">
            <button class="print-btn">
                <svg viewBox="0 0 24 24"><polyline points="15 18 9 12 15 6"/></svg>
                Back
            </button>
        </a>
        <button class="print-btn close-btn" onclick="window.print()">
            <svg viewBox="0 0 24 24"><polyline points="6 9 6 2 18 2 18 9"/><path d="M6 18H4a2 2 0 0 1-2-2v-5a2 2 0 0 1 2-2h16a2 2 0 0 1 2 2v5a2 2 0 0 1-2 2h-2"/><rect x="6" y="14" width="12" height="8"/></svg>
            Print
        </button>
    </div>

    {{-- ── Header ── --}}
    <div class="receipt-top">
        <div>
            <div class="company-name">CourierMS</div>
            <div class="company-sub">Tracking Receipt</div>
        </div>
        <div class="receipt-title">
            <div class="receipt-title__label">Consignment No</div>
            <div class="receipt-title__no">{{ $shipment->consignment_no }}</div>
        </div>
    </div>

    {{-- ── Status Strip ── --}}
    <div class="status-strip">
        <div>
            <div class="status-strip__label">Current Status</div>
            <div class="status-strip__value">{{ ucfirst(str_replace('_', ' ', $shipment->status)) }}</div>
        </div>
        <div class="status-strip__sep"></div>
        <div>
            <div class="status-strip__label">Booked On</div>
            <div class="status-strip__value">{{ $shipment->created_at->format('d M Y') }}</div>
        </div>
        <div class="status-strip__sep"></div>
        <div>
            <div class="status-strip__label">Last Updated</div>
            <div class="status-strip__value">{{ $shipment->updated_at->format('d M Y, h:i A') }}</div>
        </div>
        @if($shipment->expected_delivery)
        <div class="status-strip__sep"></div>
        <div>
            <div class="status-strip__label">Expected Delivery</div>
            <div class="status-strip__value">{{ \Carbon\Carbon::parse($shipment->expected_delivery)->format('d M Y') }}</div>
        </div>
        @endif
    </div>

    {{-- ── Route ── --}}
    <div class="route-bar">
        <div class="route-city">
            <div class="route-city__label">From</div>
            <div class="route-city__name">{{ $shipment->origin_city }}</div>
        </div>
        <div class="route-arrow">
            <div class="route-arrow__line"></div>
            <svg viewBox="0 0 24 24" width="16" height="16" fill="none" stroke="white" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><line x1="5" y1="12" x2="19" y2="12"/><polyline points="12 5 19 12 12 19"/></svg>
            <div class="route-arrow__line"></div>
        </div>
        <div class="route-city">
            <div class="route-city__label">To</div>
            <div class="route-city__name">{{ $shipment->destination_city }}</div>
        </div>
    </div>

    {{-- ── Shipment Details ── --}}
    <div class="section">
        <div class="section-title">Shipment Details</div>
        <div class="info-grid">
            <div class="info-item">
                <span class="info-label">Type</span>
                <span class="info-value">{{ ucfirst($shipment->shipment_type) }}</span>
            </div>
            <div class="info-item">
                <span class="info-label">Weight</span>
                <span class="info-value info-value--mono">{{ $shipment->weight }} {{ $shipment->weight_unit }}</span>
            </div>
            <div class="info-item">
                <span class="info-label">Pieces</span>
                <span class="info-value info-value--mono">{{ $shipment->pieces }}</span>
            </div>
            <div class="info-item">
                <span class="info-label">Charges</span>
                <span class="info-value info-value--mono">Rs {{ number_format($shipment->charges) }}</span>
            </div>
            <div class="info-item">
                <span class="info-label">Payment Type</span>
                <span class="info-value info-value--mono">{{ strtoupper($shipment->payment_type) }}</span>
            </div>
            @if($shipment->cod_amount)
            <div class="info-item">
                <span class="info-label">COD Amount</span>
                <span class="info-value info-value--mono">Rs {{ number_format($shipment->cod_amount) }}</span>
            </div>
            @endif
            @if($shipment->description)
            <div class="info-item info-item--full">
                <span class="info-label">Description</span>
                <span class="info-value">{{ $shipment->description }}</span>
            </div>
            @endif
        </div>
    </div>

    {{-- ── Sender & Receiver ── --}}
    <div class="section">
        <div class="section-title">Sender &amp; Receiver</div>
        <div class="parties-grid">
            <div class="party-box">
                <div class="party-box__label">Sender</div>
                <div class="party-box__name">{{ $shipment->sender?->name ?? '—' }}</div>
                <div class="party-box__phone">{{ $shipment->sender?->phone }}</div>
                @if($shipment->origin_address)
                <div class="party-box__address">{{ $shipment->origin_address }}</div>
                @endif
            </div>
            <div class="party-box">
                <div class="party-box__label">Receiver</div>
                <div class="party-box__name">{{ $shipment->receiver?->name ?? '—' }}</div>
                <div class="party-box__phone">{{ $shipment->receiver?->phone }}</div>
                @if($shipment->destination_address)
                <div class="party-box__address">{{ $shipment->destination_address }}</div>
                @endif
            </div>
        </div>
    </div>

    {{-- ── Tracking History ── --}}
    @if($shipment->statuses && $shipment->statuses->count())
    <div class="section">
        <div class="section-title">Tracking History</div>
        <div class="timeline">
            @foreach($shipment->statuses->sortByDesc('created_at') as $i => $status)
            <div class="tl-item">
                <div class="tl-left">
                    <div class="tl-dot {{ $i === 0 ? 'tl-dot--active' : 'tl-dot--done' }}">
                        @if($i === 0)
                            <svg viewBox="0 0 24 24"><circle cx="12" cy="12" r="3" fill="white" stroke="white"/></svg>
                        @else
                            <svg viewBox="0 0 24 24"><polyline points="20 6 9 17 4 12"/></svg>
                        @endif
                    </div>
                    <div class="tl-line"></div>
                </div>
                <div class="tl-content">
                    <div class="tl-status">{{ ucfirst(str_replace('_', ' ', $status->status)) }}</div>
                    @if($status->location)
                    <div class="tl-location"> {{ $status->location }}</div>
                    @endif
                    @if($status->remarks)
                    <div class="tl-remarks">{{ $status->remarks }}</div>
                    @endif
                    <div class="tl-meta">
                        {{ $status->created_at->format('d M Y, h:i A') }}
                        @if($status->updatedBy) · {{ $status->updatedBy->name }} @endif
                    </div>
                </div>
            </div>
            @endforeach
        </div>
    </div>
    @endif

    {{-- ── Agent ── --}}
    @if($shipment->agent)
    <div class="section">
        <div class="section-title">Handling Agent</div>
        <div class="info-grid info-grid--2">
            <div class="info-item">
                <span class="info-label">Branch</span>
                <span class="info-value">{{ $shipment->agent->branch_name }}</span>
            </div>
            <div class="info-item">
                <span class="info-label">City</span>
                <span class="info-value">{{ $shipment->agent->city }}{{ $shipment->agent->region ? ', ' . $shipment->agent->region : '' }}</span>
            </div>
            @if($shipment->agent->phone)
            <div class="info-item">
                <span class="info-label">Phone</span>
                <span class="info-value info-value--mono">{{ $shipment->agent->phone }}</span>
            </div>
            @endif
        </div>
    </div>
    @endif

    {{-- ── Footer ── --}}
    <div class="receipt-footer">
        <div class="receipt-footer__left">
            Printed on {{ now()->format('d M Y, h:i A') }} · This is a system-generated receipt.
        </div>
        <div class="receipt-footer__right">{{ $shipment->consignment_no }}</div>
    </div>

</body>
</html>