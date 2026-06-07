@extends('layouts.user')
@section('title', 'Tracking Result — ' . $shipment->consignment_no)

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
        --shadow-md: 0 2px 8px rgba(0,0,0,0.06), 0 8px 24px rgba(0,0,0,0.05);
    }

    .page { font-family: var(--font); background: var(--page-bg); min-height: 100vh; padding: 2.25rem 2.5rem 4rem; color: var(--text-primary); }

    /* ─── Header ─── */
    .page-header { display: flex; align-items: center; justify-content: space-between; gap: 1rem; margin-bottom: 2rem; animation: fadeUp 0.4s ease both; flex-wrap: wrap; }
    .page-header__left { display: flex; align-items: center; gap: 1rem; }
    .back-btn { display: inline-flex; align-items: center; justify-content: center; width: 34px; height: 34px; border-radius: var(--radius-md); background: var(--card-bg); border: 1px solid var(--border); color: var(--text-secondary); text-decoration: none; transition: all 0.16s ease; box-shadow: var(--shadow-sm); flex-shrink: 0; }
    .back-btn svg { width: 15px; height: 15px; stroke: currentColor; fill: none; stroke-width: 2; stroke-linecap: round; stroke-linejoin: round; }
    .back-btn:hover { background: var(--muted-bg); border-color: var(--border-strong); transform: translateX(-2px); }
    .page-header__title { font-size: 1.6rem; font-weight: 600; letter-spacing: -0.035em; line-height: 1.15; }
    .page-header__sub { margin-top: 0.3rem; font-size: 0.875rem; color: var(--text-secondary); display: flex; align-items: center; gap: 0.5rem; flex-wrap: wrap; }
    .consignment-pill { font-family: var(--font-mono); font-size: 0.78rem; color: var(--text-muted); background: var(--muted-bg); border: 1px solid var(--border); padding: 0.2rem 0.6rem; border-radius: 999px; }

    /* ─── Action buttons ─── */
    .header-actions { display: flex; gap: 0.5rem; flex-wrap: wrap; }
    .action-btn { display: inline-flex; align-items: center; gap: 0.5rem; padding: 0.58rem 1.15rem; border-radius: var(--radius-md); font-size: 0.835rem; font-weight: 500; font-family: var(--font); text-decoration: none; border: 1px solid transparent; transition: all 0.18s ease; cursor: pointer; white-space: nowrap; line-height: 1; }
    .action-btn svg { width: 14px; height: 14px; stroke: currentColor; fill: none; stroke-width: 2; stroke-linecap: round; stroke-linejoin: round; flex-shrink: 0; }
    .action-btn:active { transform: scale(0.975); }
    .btn--primary { background: var(--text-primary); color: #fff; border-color: var(--text-primary); }
    .btn--primary:hover { background: #2a2a28; }
    .btn--ghost { background: var(--card-bg); color: var(--text-secondary); border-color: var(--border); box-shadow: var(--shadow-sm); }
    .btn--ghost:hover { background: var(--muted-bg); border-color: var(--border-strong); color: var(--text-primary); }

    /* ─── Status banner ─── */
    .status-banner { border-radius: var(--radius-lg); padding: 1.25rem 1.5rem; margin-bottom: 1.5rem; display: flex; align-items: center; gap: 1rem; border: 1px solid transparent; animation: fadeUp 0.4s ease 0.05s both; flex-wrap: wrap; }
    .status-banner__icon { width: 44px; height: 44px; border-radius: 50%; display: flex; align-items: center; justify-content: center; flex-shrink: 0; }
    .status-banner__icon svg { width: 20px; height: 20px; stroke: currentColor; fill: none; stroke-width: 2; stroke-linecap: round; stroke-linejoin: round; }
    .status-banner__label { font-size: 0.7rem; font-weight: 600; text-transform: uppercase; letter-spacing: 0.08em; margin-bottom: 3px; }
    .status-banner__status { font-size: 1.1rem; font-weight: 600; letter-spacing: -0.02em; }
    .status-banner__time { font-size: 0.78rem; font-family: var(--font-mono); margin-top: 2px; opacity: 0.75; }

    .banner-delivered  { background: #edfaf3; border-color: #bbf7d0; color: #166534; }
    .banner-in_transit { background: #fef9ec; border-color: #fde68a; color: #b45309; }
    .banner-out_for_delivery { background: #fff3ed; border-color: #fdd0b3; color: #c2410c; }
    .banner-booked     { background: #eef1fd; border-color: #d0d8f8; color: #3b5bdb; }
    .banner-returned   { background: #f5f5f3; border-color: #e0ddd8; color: #57534e; }
    .banner-cancelled  { background: #fef2f2; border-color: #fecaca; color: #b91c1c; }
    .banner-pending    { background: #f5f3ff; border-color: #ddd6fe; color: #6d28d9; }

    /* ─── Main layout ─── */
    .result-layout { display: grid; grid-template-columns: 1fr 300px; gap: 1.25rem; align-items: start; animation: fadeUp 0.4s ease 0.08s both; }

    /* ─── Cards ─── */
    .detail-card { background: var(--card-bg); border: 1px solid var(--border); border-radius: var(--radius-lg); overflow: hidden; box-shadow: var(--shadow-sm); margin-bottom: 1.25rem; }
    .detail-card:last-child { margin-bottom: 0; }
    .detail-card__head { padding: 1.15rem 1.6rem; border-bottom: 1px solid var(--border); display: flex; align-items: center; gap: 0.55rem; }
    .detail-card__icon { width: 28px; height: 28px; border-radius: var(--radius-sm); background: var(--muted-bg); border: 1px solid var(--border); display: flex; align-items: center; justify-content: center; flex-shrink: 0; }
    .detail-card__icon svg { width: 13px; height: 13px; stroke: var(--text-muted); fill: none; stroke-width: 1.9; stroke-linecap: round; stroke-linejoin: round; }
    .detail-card__title { font-size: 0.875rem; font-weight: 600; letter-spacing: -0.02em; }
    .detail-card__body { padding: 1.4rem 1.6rem; }

    /* ─── Detail grid ─── */
    .detail-grid { display: grid; grid-template-columns: 1fr 1fr; gap: 1.25rem; }
    .detail-grid--3 { grid-template-columns: 1fr 1fr 1fr; }
    .detail-item { display: flex; flex-direction: column; gap: 0.3rem; }
    .detail-item--full { grid-column: 1 / -1; }
    .detail-label { font-size: 0.68rem; font-weight: 600; text-transform: uppercase; letter-spacing: 0.09em; color: var(--text-muted); }
    .detail-value { font-size: 0.875rem; color: var(--text-primary); font-weight: 500; line-height: 1.4; }
    .detail-value--mono { font-family: var(--font-mono); font-size: 0.845rem; }
    .detail-value--large { font-family: var(--font-mono); font-size: 1.4rem; font-weight: 600; letter-spacing: -0.03em; }

    /* ─── Route visual ─── */
    .route-visual { display: flex; align-items: center; gap: 1rem; padding: 1.1rem 1.6rem; background: var(--muted-bg); border-top: 1px solid var(--border); }
    .route-city { text-align: center; }
    .route-city__label { font-size: 0.65rem; font-weight: 600; text-transform: uppercase; letter-spacing: 0.09em; color: var(--text-muted); margin-bottom: 3px; }
    .route-city__name { font-size: 0.9rem; font-weight: 600; color: var(--text-primary); }
    .route-arrow { flex: 1; display: flex; align-items: center; gap: 0.3rem; }
    .route-arrow__line { flex: 1; height: 1px; background: var(--border-strong); }
    .route-arrow svg { width: 14px; height: 14px; stroke: var(--text-muted); fill: none; stroke-width: 2; stroke-linecap: round; stroke-linejoin: round; flex-shrink: 0; }

    /* ─── Badges ─── */
    .badge { display: inline-flex; align-items: center; gap: 0.35rem; padding: 0.28rem 0.72rem; border-radius: 999px; font-size: 0.71rem; font-weight: 600; letter-spacing: 0.04em; white-space: nowrap; border: 1px solid transparent; }
    .badge::before { content: ''; width: 5px; height: 5px; border-radius: 50%; background: currentColor; flex-shrink: 0; }
    .badge-booked           { background: #eef1fd; color: #3b5bdb; border-color: #d0d8f8; }
    .badge-in_transit       { background: #fef9ec; color: #b45309; border-color: #fde68a; }
    .badge-out_for_delivery { background: #fff3ed; color: #c2410c; border-color: #fdd0b3; }
    .badge-delivered        { background: #edfaf3; color: #166534; border-color: #bbf7d0; }
    .badge-returned         { background: #f5f5f3; color: #57534e; border-color: #e0ddd8; }
    .badge-cancelled        { background: #fef2f2; color: #b91c1c; border-color: #fecaca; }
    .badge-pending          { background: #f5f3ff; color: #6d28d9; border-color: #ddd6fe; }

    /* ─── Timeline ─── */
    .timeline { display: flex; flex-direction: column; }
    .timeline-item { display: flex; gap: 1rem; position: relative; padding-bottom: 1.25rem; }
    .timeline-item:last-child { padding-bottom: 0; }
    .timeline-item__left { display: flex; flex-direction: column; align-items: center; flex-shrink: 0; }
    .timeline-dot { width: 32px; height: 32px; border-radius: 50%; border: 2px solid var(--border); background: var(--card-bg); display: flex; align-items: center; justify-content: center; flex-shrink: 0; z-index: 1; }
    .timeline-dot svg { width: 13px; height: 13px; stroke: var(--text-muted); fill: none; stroke-width: 2; stroke-linecap: round; stroke-linejoin: round; }
    .timeline-dot--done { background: #edfaf3; border-color: #bbf7d0; }
    .timeline-dot--done svg { stroke: #166534; }
    .timeline-dot--active { background: var(--text-primary); border-color: var(--text-primary); }
    .timeline-dot--active svg { stroke: #fff; }
    .timeline-line { width: 2px; flex: 1; background: var(--border); margin-top: 4px; min-height: 20px; }
    .timeline-item:last-child .timeline-line { display: none; }
    .timeline-item__content { padding-top: 6px; flex: 1; }
    .timeline-item__label { font-size: 0.875rem; font-weight: 600; color: var(--text-primary); }
    .timeline-item__label--muted { color: var(--text-muted); font-weight: 500; }
    .timeline-item__date { font-size: 0.74rem; color: var(--text-muted); font-family: var(--font-mono); margin-top: 3px; }
    .timeline-item__location { font-size: 0.74rem; color: var(--text-secondary); margin-top: 2px; display: flex; align-items: center; gap: 0.3rem; }
    .timeline-item__location svg { width: 10px; height: 10px; stroke: var(--text-muted); fill: none; stroke-width: 2; stroke-linecap: round; stroke-linejoin: round; }
    .timeline-item__remarks { font-size: 0.78rem; color: var(--text-secondary); margin-top: 4px; background: var(--muted-bg); border: 1px solid var(--border); border-radius: var(--radius-sm); padding: 0.4rem 0.7rem; line-height: 1.4; }

    /* ─── Side summary ─── */
    .summary-card { background: var(--card-bg); border: 1px solid var(--border); border-radius: var(--radius-lg); overflow: hidden; box-shadow: var(--shadow-sm); margin-bottom: 1rem; }
    .summary-card:last-child { margin-bottom: 0; }
    .summary-card__head { padding: 1rem 1.25rem 0.9rem; border-bottom: 1px solid var(--border); font-size: 0.78rem; font-weight: 600; color: var(--text-secondary); text-transform: uppercase; letter-spacing: 0.07em; display: flex; align-items: center; gap: 0.4rem; }
    .summary-card__head svg { width: 13px; height: 13px; stroke: var(--text-muted); fill: none; stroke-width: 2; stroke-linecap: round; stroke-linejoin: round; }
    .summary-card__body { padding: 1.1rem 1.25rem; }
    .meta-row { display: flex; justify-content: space-between; align-items: flex-start; padding: 0.5rem 0; border-bottom: 1px solid var(--border); font-size: 0.82rem; gap: 0.5rem; }
    .meta-row:last-child { border-bottom: none; padding-bottom: 0; }
    .meta-row:first-child { padding-top: 0; }
    .meta-key { color: var(--text-muted); font-size: 0.78rem; flex-shrink: 0; }
    .meta-val { color: var(--text-primary); font-weight: 500; font-family: var(--font-mono); font-size: 0.8rem; text-align: right; }

    /* ─── Agent card ─── */
    .agent-row { display: flex; align-items: center; gap: 0.75rem; padding: 0.6rem 0; border-bottom: 1px solid var(--border); }
    .agent-row:last-child { border-bottom: none; padding-bottom: 0; }
    .agent-row:first-child { padding-top: 0; }
    .agent-avatar { width: 32px; height: 32px; border-radius: 50%; background: var(--muted-bg); border: 1px solid var(--border); display: flex; align-items: center; justify-content: center; font-size: 0.72rem; font-weight: 600; color: var(--text-secondary); flex-shrink: 0; }
    .agent-name { font-size: 0.845rem; font-weight: 500; color: var(--text-primary); }
    .agent-branch { font-size: 0.74rem; color: var(--text-muted); font-family: var(--font-mono); margin-top: 1px; }

    @keyframes fadeUp { from { opacity: 0; transform: translateY(12px); } to { opacity: 1; transform: translateY(0); } }

    @media (max-width: 1100px) { .page { padding: 2rem 2rem 4rem; } .result-layout { grid-template-columns: 1fr; } }
    @media (max-width: 768px) { .page { padding: 1.5rem 1.25rem 3rem; } .detail-grid { grid-template-columns: 1fr; } .detail-grid--3 { grid-template-columns: 1fr 1fr; } }
    @media (max-width: 540px) { .page { padding: 1.25rem 1rem 3rem; } .page-header__title { font-size: 1.35rem; } .detail-grid--3 { grid-template-columns: 1fr; } .header-actions .btn-label { display: none; } }
</style>

<div class="page">

    {{-- ── Header ── --}}
    <div class="page-header">
        <div class="page-header__left">
            <a href="{{ route('user.track') }}" class="back-btn">
                <svg viewBox="0 0 24 24"><polyline points="15 18 9 12 15 6"/></svg>
            </a>
            <div>
                <h1 class="page-header__title">Tracking Result</h1>
                <p class="page-header__sub">
                    <span class="consignment-pill">{{ $shipment->consignment_no }}</span>
                </p>
            </div>
        </div>
        <div class="header-actions">
            <a href="{{ route('user.track.print', $shipment) }}" target="_blank" class="action-btn btn--ghost">
                <svg viewBox="0 0 24 24"><polyline points="6 9 6 2 18 2 18 9"/><path d="M6 18H4a2 2 0 0 1-2-2v-5a2 2 0 0 1 2-2h16a2 2 0 0 1 2 2v5a2 2 0 0 1-2 2h-2"/><rect x="6" y="14" width="12" height="8"/></svg>
                <span class="btn-label">Print</span>
            </a>
            <a href="{{ route('user.track') }}" class="action-btn btn--primary">
                <svg viewBox="0 0 24 24"><circle cx="11" cy="11" r="8"/><line x1="21" y1="21" x2="16.65" y2="16.65"/></svg>
                <span class="btn-label">Track Another</span>
            </a>
        </div>
    </div>

    {{-- ── Status Banner ── --}}
    @php
        $bannerClass = 'banner-' . $shipment->status;
    @endphp
    <div class="status-banner {{ $bannerClass }}">
        <div class="status-banner__icon">
            @if($shipment->status === 'delivered')
                <svg viewBox="0 0 24 24"><polyline points="20 6 9 17 4 12"/></svg>
            @elseif($shipment->status === 'in_transit')
                <svg viewBox="0 0 24 24"><rect x="1" y="3" width="15" height="13" rx="1"/><path d="M16 8h4l3 3v5h-7V8z"/><circle cx="5.5" cy="18.5" r="2.5"/><circle cx="18.5" cy="18.5" r="2.5"/></svg>
            @elseif($shipment->status === 'out_for_delivery')
                <svg viewBox="0 0 24 24"><circle cx="12" cy="12" r="10"/><polyline points="12 6 12 12 16 14"/></svg>
            @elseif($shipment->status === 'cancelled')
                <svg viewBox="0 0 24 24"><circle cx="12" cy="12" r="10"/><line x1="15" y1="9" x2="9" y2="15"/><line x1="9" y1="9" x2="15" y2="15"/></svg>
            @elseif($shipment->status === 'returned')
                <svg viewBox="0 0 24 24"><polyline points="1 4 1 10 7 10"/><path d="M3.51 15a9 9 0 1 0 .49-3.51"/></svg>
            @else
                <svg viewBox="0 0 24 24"><rect x="3" y="4" width="18" height="18" rx="2"/><line x1="16" y1="2" x2="16" y2="6"/><line x1="8" y1="2" x2="8" y2="6"/><line x1="3" y1="10" x2="21" y2="10"/></svg>
            @endif
        </div>
        <div>
            <div class="status-banner__label">Current Status</div>
            <div class="status-banner__status">{{ ucfirst(str_replace('_', ' ', $shipment->status)) }}</div>
            <div class="status-banner__time">Last updated {{ $shipment->updated_at->diffForHumans() }}</div>
        </div>
    </div>

    {{-- ── Main Layout ── --}}
    <div class="result-layout">

        {{-- Left Column --}}
        <div>

            {{-- Shipment Info --}}
            <div class="detail-card">
                <div class="detail-card__head">
                    <div class="detail-card__icon">
                        <svg viewBox="0 0 24 24"><rect x="1" y="3" width="15" height="13" rx="1"/><path d="M16 8h4l3 3v5h-7V8z"/><circle cx="5.5" cy="18.5" r="2.5"/><circle cx="18.5" cy="18.5" r="2.5"/></svg>
                    </div>
                    <span class="detail-card__title">Shipment Details</span>
                </div>
                <div class="detail-card__body">
                    <div class="detail-grid detail-grid--3">
                        <div class="detail-item">
                            <span class="detail-label">Consignment No</span>
                            <span class="detail-value detail-value--large">{{ $shipment->consignment_no }}</span>
                        </div>
                        <div class="detail-item">
                            <span class="detail-label">Status</span>
                            <span class="badge badge-{{ $shipment->status }}" style="margin-top:4px;">
                                {{ ucfirst(str_replace('_', ' ', $shipment->status)) }}
                            </span>
                        </div>
                        <div class="detail-item">
                            <span class="detail-label">Booked On</span>
                            <span class="detail-value detail-value--mono">{{ $shipment->created_at->format('d M Y') }}</span>
                        </div>
                        <div class="detail-item">
                            <span class="detail-label">Type</span>
                            <span class="detail-value">{{ ucfirst($shipment->shipment_type) }}</span>
                        </div>
                        <div class="detail-item">
                            <span class="detail-label">Weight</span>
                            <span class="detail-value detail-value--mono">{{ $shipment->weight }} {{ $shipment->weight_unit }}</span>
                        </div>
                        <div class="detail-item">
                            <span class="detail-label">Pieces</span>
                            <span class="detail-value detail-value--mono">{{ $shipment->pieces }}</span>
                        </div>
                        <div class="detail-item">
                            <span class="detail-label">Charges</span>
                            <span class="detail-value detail-value--mono">Rs {{ number_format($shipment->charges) }}</span>
                        </div>
                        <div class="detail-item">
                            <span class="detail-label">Payment</span>
                            <span class="detail-value detail-value--mono">{{ strtoupper($shipment->payment_type) }}</span>
                        </div>
                        @if($shipment->cod_amount)
                        <div class="detail-item">
                            <span class="detail-label">COD Amount</span>
                            <span class="detail-value detail-value--mono">Rs {{ number_format($shipment->cod_amount) }}</span>
                        </div>
                        @endif
                        @if($shipment->expected_delivery)
                        <div class="detail-item">
                            <span class="detail-label">Expected Delivery</span>
                            <span class="detail-value detail-value--mono">{{ \Carbon\Carbon::parse($shipment->expected_delivery)->format('d M Y') }}</span>
                        </div>
                        @endif
                        @if($shipment->description)
                        <div class="detail-item detail-item--full">
                            <span class="detail-label">Description</span>
                            <span class="detail-value">{{ $shipment->description }}</span>
                        </div>
                        @endif
                    </div>
                </div>
                {{-- Route visual --}}
                <div class="route-visual">
                    <div class="route-city">
                        <div class="route-city__label">Origin</div>
                        <div class="route-city__name">{{ $shipment->origin_city }}</div>
                    </div>
                    <div class="route-arrow">
                        <div class="route-arrow__line"></div>
                        <svg viewBox="0 0 24 24"><line x1="5" y1="12" x2="19" y2="12"/><polyline points="12 5 19 12 12 19"/></svg>
                        <div class="route-arrow__line"></div>
                    </div>
                    <div class="route-city">
                        <div class="route-city__label">Destination</div>
                        <div class="route-city__name">{{ $shipment->destination_city }}</div>
                    </div>
                </div>
            </div>

            {{-- Sender & Receiver --}}
            <div class="detail-card">
                <div class="detail-card__head">
                    <div class="detail-card__icon">
                        <svg viewBox="0 0 24 24"><path d="M17 21v-2a4 4 0 0 0-4-4H5a4 4 0 0 0-4 4v2"/><circle cx="9" cy="7" r="4"/><path d="M23 21v-2a4 4 0 0 0-3-3.87"/><path d="M16 3.13a4 4 0 0 1 0 7.75"/></svg>
                    </div>
                    <span class="detail-card__title">Sender &amp; Receiver</span>
                </div>
                <div class="detail-card__body">
                    <div class="detail-grid">
                        <div class="detail-item">
                            <span class="detail-label">Sender</span>
                            <span class="detail-value">{{ $shipment->sender?->name ?? '—' }}</span>
                            <span class="detail-value detail-value--mono" style="font-size:0.78rem;color:var(--text-muted);">{{ $shipment->sender?->phone }}</span>
                        </div>
                        <div class="detail-item">
                            <span class="detail-label">Receiver</span>
                            <span class="detail-value">{{ $shipment->receiver?->name ?? '—' }}</span>
                            <span class="detail-value detail-value--mono" style="font-size:0.78rem;color:var(--text-muted);">{{ $shipment->receiver?->phone }}</span>
                        </div>
                        @if($shipment->origin_address)
                        <div class="detail-item">
                            <span class="detail-label">Pickup Address</span>
                            <span class="detail-value">{{ $shipment->origin_address }}</span>
                        </div>
                        @endif
                        @if($shipment->destination_address)
                        <div class="detail-item">
                            <span class="detail-label">Delivery Address</span>
                            <span class="detail-value">{{ $shipment->destination_address }}</span>
                        </div>
                        @endif
                    </div>
                </div>
            </div>

            {{-- Tracking Timeline --}}
            <div class="detail-card">
                <div class="detail-card__head">
                    <div class="detail-card__icon">
                        <svg viewBox="0 0 24 24"><polyline points="22 12 18 12 15 21 9 3 6 12 2 12"/></svg>
                    </div>
                    <span class="detail-card__title">Tracking History</span>
                </div>
                <div class="detail-card__body">
                    @if($shipment->statuses && $shipment->statuses->count())
                    <div class="timeline">
                        @foreach($shipment->statuses->sortByDesc('created_at') as $i => $status)
                        <div class="timeline-item">
                            <div class="timeline-item__left">
                                <div class="timeline-dot {{ $i === 0 ? 'timeline-dot--active' : 'timeline-dot--done' }}">
                                    @if($i === 0)
                                        <svg viewBox="0 0 24 24"><circle cx="12" cy="12" r="4" fill="white" stroke="white"/></svg>
                                    @else
                                        <svg viewBox="0 0 24 24"><polyline points="20 6 9 17 4 12"/></svg>
                                    @endif
                                </div>
                                <div class="timeline-line"></div>
                            </div>
                            <div class="timeline-item__content">
                                <div class="timeline-item__label">
                                    {{ ucfirst(str_replace('_', ' ', $status->status)) }}
                                </div>
                                @if($status->location)
                                <div class="timeline-item__location">
                                    <svg viewBox="0 0 24 24"><path d="M21 10c0 7-9 13-9 13s-9-6-9-13a9 9 0 0 1 18 0z"/><circle cx="12" cy="10" r="3"/></svg>
                                    {{ $status->location }}
                                </div>
                                @endif
                                @if($status->remarks)
                                <div class="timeline-item__remarks">{{ $status->remarks }}</div>
                                @endif
                                <div class="timeline-item__date">
                                    {{ $status->created_at->format('d M Y, h:i A') }}
                                    @if($status->updatedBy)
                                        · by {{ $status->updatedBy->name }}
                                    @endif
                                </div>
                            </div>
                        </div>
                        @endforeach
                    </div>
                    @else
                    <p style="font-size:0.845rem;color:var(--text-muted);">No tracking updates yet.</p>
                    @endif
                </div>
            </div>

        </div>

        {{-- Right Column --}}
        <div>

            {{-- Summary --}}
            <div class="summary-card">
                <div class="summary-card__head">
                    <svg viewBox="0 0 24 24"><circle cx="12" cy="12" r="10"/><line x1="12" y1="8" x2="12" y2="12"/><line x1="12" y1="16" x2="12.01" y2="16"/></svg>
                    Summary
                </div>
                <div class="summary-card__body">
                    <div class="meta-row"><span class="meta-key">Consignment</span><span class="meta-val">{{ $shipment->consignment_no }}</span></div>
                    <div class="meta-row"><span class="meta-key">From</span><span class="meta-val">{{ $shipment->origin_city }}</span></div>
                    <div class="meta-row"><span class="meta-key">To</span><span class="meta-val">{{ $shipment->destination_city }}</span></div>
                    <div class="meta-row"><span class="meta-key">Weight</span><span class="meta-val">{{ $shipment->weight }} {{ $shipment->weight_unit }}</span></div>
                    <div class="meta-row"><span class="meta-key">Pieces</span><span class="meta-val">{{ $shipment->pieces }}</span></div>
                    <div class="meta-row"><span class="meta-key">Charges</span><span class="meta-val">Rs {{ number_format($shipment->charges) }}</span></div>
                    <div class="meta-row"><span class="meta-key">Payment</span><span class="meta-val">{{ strtoupper($shipment->payment_type) }}</span></div>
                    <div class="meta-row"><span class="meta-key">Booked</span><span class="meta-val">{{ $shipment->created_at->format('d M Y') }}</span></div>
                    @if($shipment->expected_delivery)
                    <div class="meta-row"><span class="meta-key">Expected</span><span class="meta-val">{{ \Carbon\Carbon::parse($shipment->expected_delivery)->format('d M Y') }}</span></div>
                    @endif
                    <div class="meta-row"><span class="meta-key">Updated</span><span class="meta-val">{{ $shipment->updated_at->diffForHumans() }}</span></div>
                </div>
            </div>

            {{-- Agent Info --}}
            @if($shipment->agent)
            <div class="summary-card">
                <div class="summary-card__head">
                    <svg viewBox="0 0 24 24"><path d="M17 21v-2a4 4 0 0 0-4-4H5a4 4 0 0 0-4 4v2"/><circle cx="9" cy="7" r="4"/></svg>
                    Handling Agent
                </div>
                <div class="summary-card__body">
                    <div class="agent-row">
                        <div class="agent-avatar">{{ strtoupper(substr($shipment->agent->branch_name, 0, 2)) }}</div>
                        <div>
                            <div class="agent-name">{{ $shipment->agent->branch_name }}</div>
                            <div class="agent-branch">{{ $shipment->agent->city }}{{ $shipment->agent->region ? ' · ' . $shipment->agent->region : '' }}</div>
                        </div>
                    </div>
                    @if($shipment->agent->phone)
                    <div class="meta-row" style="margin-top:0.5rem;">
                        <span class="meta-key">Phone</span>
                        <span class="meta-val">{{ $shipment->agent->phone }}</span>
                    </div>
                    @endif
                </div>
            </div>
            @endif

            {{-- Print button --}}
            <a href="{{ route('user.track.print', $shipment) }}" target="_blank" class="action-btn btn--ghost" style="width:100%;justify-content:center;margin-top:0.5rem;">
                <svg viewBox="0 0 24 24"><polyline points="6 9 6 2 18 2 18 9"/><path d="M6 18H4a2 2 0 0 1-2-2v-5a2 2 0 0 1 2-2h16a2 2 0 0 1 2 2v5a2 2 0 0 1-2 2h-2"/><rect x="6" y="14" width="12" height="8"/></svg>
                Print Tracking Receipt
            </a>

        </div>
    </div>

</div>
@endsection