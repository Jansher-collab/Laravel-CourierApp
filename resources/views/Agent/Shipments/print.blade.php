<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Shipment Label — {{ $shipment->tracking_number }}</title>
    <style>
        @import url('https://fonts.googleapis.com/css2?family=Geist:wght@300;400;500;600&family=Geist+Mono:wght@400;500;600&display=swap');

        *, *::before, *::after { box-sizing: border-box; margin: 0; padding: 0; }

        :root {
            --text-primary: #111110; --text-secondary: #6b6a65; --text-muted: #b0aea8;
            --border: #e6e5df; --muted-bg: #f7f6f2;
            --font: 'Geist', system-ui, sans-serif;
            --font-mono: 'Geist Mono', monospace;
            --radius-sm: 6px; --radius-md: 10px; --radius-lg: 14px;
        }

        body { font-family: var(--font); background: #f0efe9; color: var(--text-primary); padding: 2rem; display: flex; justify-content: center; }

        .label-wrap { width: 100%; max-width: 720px; background: #fff; border: 1px solid var(--border); border-radius: var(--radius-lg); overflow: hidden; }

        /* Top bar */
        .label-topbar { background: var(--text-primary); color: #fff; padding: 1rem 1.5rem; display: flex; align-items: center; justify-content: space-between; gap: 1rem; }
        .label-topbar__brand { font-size: 1.1rem; font-weight: 600; letter-spacing: -0.03em; }
        .label-topbar__meta { font-family: var(--font-mono); font-size: 0.75rem; opacity: 0.6; text-align: right; }

        /* Tracking hero */
        .tracking-hero { padding: 1.5rem; border-bottom: 2px dashed var(--border); text-align: center; background: var(--muted-bg); }
        .tracking-hero__label { font-size: 0.68rem; font-weight: 600; text-transform: uppercase; letter-spacing: 0.1em; color: var(--text-muted); margin-bottom: 0.4rem; }
        .tracking-hero__number { font-family: var(--font-mono); font-size: 2.2rem; font-weight: 600; letter-spacing: -0.03em; color: var(--text-primary); }
        .tracking-hero__barcode { margin-top: 0.75rem; display: flex; justify-content: center; }
        .barcode-visual { display: flex; align-items: flex-end; gap: 2px; height: 50px; }
        .barcode-visual span { background: var(--text-primary); border-radius: 1px; width: 3px; }

        /* Route banner */
        .route-banner { display: flex; align-items: center; padding: 1rem 1.5rem; border-bottom: 1px solid var(--border); gap: 1rem; }
        .route-city { flex: 1; }
        .route-city__label { font-size: 0.65rem; font-weight: 600; text-transform: uppercase; letter-spacing: 0.1em; color: var(--text-muted); margin-bottom: 0.25rem; }
        .route-city__name { font-size: 1.3rem; font-weight: 600; letter-spacing: -0.03em; }
        .route-arrow { display: flex; flex-direction: column; align-items: center; gap: 0.2rem; color: var(--text-muted); flex-shrink: 0; }
        .route-arrow svg { width: 22px; height: 22px; stroke: currentColor; fill: none; stroke-width: 1.8; stroke-linecap: round; stroke-linejoin: round; }
        .route-arrow span { font-size: 0.6rem; text-transform: uppercase; letter-spacing: 0.08em; font-weight: 600; }

        /* Body grid */
        .label-body { display: grid; grid-template-columns: 1fr 1fr; }
        .label-section { padding: 1.25rem 1.5rem; border-bottom: 1px solid var(--border); }
        .label-section:nth-child(odd) { border-right: 1px solid var(--border); }
        .label-section--full { grid-column: 1 / -1; }
        .label-section__title { font-size: 0.65rem; font-weight: 700; text-transform: uppercase; letter-spacing: 0.1em; color: var(--text-muted); margin-bottom: 0.75rem; display: flex; align-items: center; gap: 0.35rem; }
        .label-section__title svg { width: 10px; height: 10px; stroke: var(--text-muted); fill: none; stroke-width: 2; stroke-linecap: round; stroke-linejoin: round; }
        .label-field { margin-bottom: 0.6rem; }
        .label-field:last-child { margin-bottom: 0; }
        .label-field__key { font-size: 0.65rem; text-transform: uppercase; letter-spacing: 0.07em; color: var(--text-muted); font-weight: 600; margin-bottom: 0.2rem; }
        .label-field__val { font-size: 0.875rem; font-weight: 500; color: var(--text-primary); line-height: 1.4; }
        .label-field__val--mono { font-family: var(--font-mono); }
        .label-field__val--lg { font-family: var(--font-mono); font-size: 1.2rem; font-weight: 600; }

        /* Status badge */
        .status-badge { display: inline-flex; align-items: center; gap: 0.35rem; padding: 0.3rem 0.8rem; border-radius: 999px; font-size: 0.75rem; font-weight: 700; letter-spacing: 0.05em; text-transform: uppercase; border: 1.5px solid currentColor; }
        .status-badge::before { content: ''; width: 6px; height: 6px; border-radius: 50%; background: currentColor; }
        .status-pending          { color: #6d28d9; }
        .status-picked_up        { color: #3b5bdb; }
        .status-in_transit       { color: #b45309; }
        .status-out_for_delivery { color: #c2410c; }
        .status-delivered        { color: #166534; }
        .status-failed           { color: #b91c1c; }

        /* Payment badge */
        .payment-badge { display: inline-flex; align-items: center; gap: 0.3rem; padding: 0.25rem 0.7rem; border-radius: var(--radius-sm); font-size: 0.75rem; font-weight: 700; letter-spacing: 0.06em; }
        .payment-cod     { background: #fef9ec; color: #b45309; border: 1px solid #fde68a; }
        .payment-prepaid { background: #edfaf3; color: #166534; border: 1px solid #bbf7d0; }

        /* Footer */
        .label-footer { padding: 0.9rem 1.5rem; background: var(--muted-bg); display: flex; align-items: center; justify-content: space-between; gap: 1rem; }
        .label-footer__left { font-size: 0.75rem; color: var(--text-muted); font-family: var(--font-mono); }
        .label-footer__right { font-size: 0.72rem; color: var(--text-muted); text-align: right; }

        /* Print button (screen only) */
        .print-bar { max-width: 720px; width: 100%; margin: 0 auto 1.25rem; display: flex; gap: 0.6rem; }
        .print-btn { display: inline-flex; align-items: center; gap: 0.5rem; padding: 0.6rem 1.2rem; border-radius: var(--radius-md); font-size: 0.845rem; font-weight: 500; font-family: var(--font); border: 1px solid transparent; cursor: pointer; transition: all 0.16s; text-decoration: none; }
        .print-btn svg { width: 14px; height: 14px; stroke: currentColor; fill: none; stroke-width: 2; stroke-linecap: round; stroke-linejoin: round; }
        .btn-print { background: #111110; color: #fff; border-color: #111110; }
        .btn-print:hover { background: #2a2a28; }
        .btn-back { background: #fff; color: #6b6a65; border-color: #e6e5df; }
        .btn-back:hover { background: #f7f6f2; }

        /* ── PRINT STYLES ── */
        @media print {
            body { background: #fff; padding: 0; }
            .print-bar { display: none; }
            .label-wrap { border: none; border-radius: 0; max-width: 100%; box-shadow: none; }
            .label-topbar { -webkit-print-color-adjust: exact; print-color-adjust: exact; }
            @page { margin: 1cm; size: A5 landscape; }
        }
    </style>
</head>
<body>

    <div style="width:100%; max-width:720px; margin:0 auto;">

        {{-- Print / Back buttons (hidden on print) --}}
        <div class="print-bar">
            <a href="{{ route('agent.shipments.show', $shipment) }}" class="print-btn btn-back">
                <svg viewBox="0 0 24 24"><polyline points="15 18 9 12 15 6"/></svg>
                Back
            </a>
            <button id="printBtn" type="button" class="print-btn btn-print" onclick="triggerPrint()">
    <svg viewBox="0 0 24 24"><polyline points="6 9 6 2 18 2 18 9"/><path d="M6 18H4a2 2 0 0 1-2-2v-5a2 2 0 0 1 2-2h16a2 2 0 0 1 2 2v5a2 2 0 0 1-2 2h-2"/><rect x="6" y="14" width="12" height="8"/></svg>
    Print Label
</button>
        </div>

        <div class="label-wrap">

            {{-- Top bar --}}
            <div class="label-topbar">
                <div class="label-topbar__brand">Delivery Management System</div>
                <div class="label-topbar__meta">
                    Printed: {{ now()->format('d M Y, h:i A') }}<br>
                    Agent: {{ auth()->user()->name }}
                </div>
            </div>

            {{-- Tracking hero --}}
            <div class="tracking-hero">
                <div class="tracking-hero__label">Tracking Number</div>
                <div class="tracking-hero__number">{{ $shipment->tracking_number }}</div>
                {{-- Simple decorative barcode --}}
                <div class="tracking-hero__barcode">
                    <div class="barcode-visual">
                        @php
                            $heights = [40,28,48,32,50,22,44,36,50,28,42,30,48,26,50,34,46,24,50,38,44,28,50,32,46,20,50,36,42,30];
                        @endphp
                        @foreach($heights as $h)
                            <span style="height:{{ $h }}px;"></span>
                        @endforeach
                    </div>
                </div>
            </div>

            {{-- Route --}}
            <div class="route-banner">
                <div class="route-city">
                    <div class="route-city__label">From</div>
                    <div class="route-city__name">{{ $shipment->origin_city }}</div>
                </div>
                <div class="route-arrow">
                    <svg viewBox="0 0 24 24"><line x1="5" y1="12" x2="19" y2="12"/><polyline points="12 5 19 12 12 19"/></svg>
                    <span>Route</span>
                </div>
                <div class="route-city" style="text-align:right;">
                    <div class="route-city__label">To</div>
                    <div class="route-city__name">{{ $shipment->destination_city }}</div>
                </div>
            </div>

            {{-- Body --}}
            <div class="label-body">

                {{-- Receiver --}}
                <div class="label-section">
                    <div class="label-section__title">
                        <svg viewBox="0 0 24 24"><path d="M20 21v-2a4 4 0 0 0-4-4H8a4 4 0 0 0-4 4v2"/><circle cx="12" cy="7" r="4"/></svg>
                        Receiver
                    </div>
                    <div class="label-field">
                        <div class="label-field__key">Name</div>
                        <div class="label-field__val">{{ $shipment->receiver_name }}</div>
                    </div>
                    <div class="label-field">
                        <div class="label-field__key">Phone</div>
                        <div class="label-field__val label-field__val--mono">{{ $shipment->receiver_phone }}</div>
                    </div>
                    <div class="label-field">
                        <div class="label-field__key">Address</div>
                        <div class="label-field__val">{{ $shipment->receiver_address }}</div>
                    </div>
                </div>

                {{-- Parcel --}}
                <div class="label-section">
                    <div class="label-section__title">
                        <svg viewBox="0 0 24 24"><path d="M21 16V8a2 2 0 0 0-1-1.73l-7-4a2 2 0 0 0-2 0l-7 4A2 2 0 0 0 3 8v8a2 2 0 0 0 1 1.73l7 4a2 2 0 0 0 2 0l7-4A2 2 0 0 0 21 16z"/></svg>
                        Parcel
                    </div>
                    <div class="label-field">
                        <div class="label-field__key">Weight</div>
                        <div class="label-field__val label-field__val--mono">{{ $shipment->weight }} kg</div>
                    </div>
                    <div class="label-field">
                        <div class="label-field__key">Amount</div>
                        <div class="label-field__val label-field__val--lg">Rs {{ number_format($shipment->amount) }}</div>
                    </div>
                    <div class="label-field">
                        <div class="label-field__key">Payment</div>
                        <span class="payment-badge payment-{{ $shipment->payment_method }}">
                            {{ strtoupper($shipment->payment_method) }}
                        </span>
                    </div>
                    <div class="label-field" style="margin-top:0.75rem;">
                        <div class="label-field__key">Status</div>
                        <span class="status-badge status-{{ $shipment->status }}">
                            {{ ucfirst(str_replace('_',' ',$shipment->status)) }}
                        </span>
                    </div>
                </div>

                {{-- Agent / Branch --}}
                <div class="label-section label-section--full">
                    <div class="label-section__title">
                        <svg viewBox="0 0 24 24"><rect x="2" y="7" width="20" height="14" rx="2"/><path d="M16 21V5a2 2 0 0 0-2-2h-4a2 2 0 0 0-2 2v16"/></svg>
                        Agent & Branch
                    </div>
                    <div style="display:grid; grid-template-columns:1fr 1fr 1fr; gap:1rem;">
                        <div class="label-field">
                            <div class="label-field__key">Agent</div>
                            <div class="label-field__val">{{ auth()->user()->name }}</div>
                        </div>
                        @if(isset($agentRecord))
                        <div class="label-field">
                            <div class="label-field__key">Branch</div>
                            <div class="label-field__val">{{ $agentRecord->branch_name }}</div>
                        </div>
                        <div class="label-field">
                            <div class="label-field__key">Agent Code</div>
                            <div class="label-field__val label-field__val--mono">{{ $agentRecord->agent_code }}</div>
                        </div>
                        @endif
                        <div class="label-field">
                            <div class="label-field__key">Date</div>
                            <div class="label-field__val label-field__val--mono">{{ $shipment->created_at->format('d M Y') }}</div>
                        </div>
                    </div>
                    @if($shipment->notes)
                    <div class="label-field" style="margin-top:0.75rem; padding-top:0.75rem; border-top:1px solid var(--border);">
                        <div class="label-field__key">Notes</div>
                        <div class="label-field__val" style="color:#6b6a65;">{{ $shipment->notes }}</div>
                    </div>
                    @endif
                </div>

            </div>

            {{-- Footer --}}
            <div class="label-footer">
                <div class="label-footer__left">{{ $shipment->tracking_number }}</div>
                <div class="label-footer__right">
                    This label was generated on {{ now()->format('d M Y') }}<br>
                    Keep this label until delivery is confirmed
                </div>
            </div>

        </div>
    </div>

<script>
    window.addEventListener('load', function () {
        setTimeout(function () {
            window.print();
        }, 500);
    });

    function triggerPrint() {
        window.print();
    }
</script>
</body>
</html>