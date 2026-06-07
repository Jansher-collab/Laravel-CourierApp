@extends('layouts.user')
@section('title', 'Track Shipment')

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

    /* Header */
    .page-header { display: flex; align-items: center; gap: 1rem; margin-bottom: 2rem; animation: fadeUp 0.4s ease both; }
    .back-btn { display: inline-flex; align-items: center; justify-content: center; width: 34px; height: 34px; border-radius: var(--radius-md); background: var(--card-bg); border: 1px solid var(--border); color: var(--text-secondary); text-decoration: none; transition: all 0.16s ease; box-shadow: var(--shadow-sm); flex-shrink: 0; }
    .back-btn svg { width: 15px; height: 15px; stroke: currentColor; fill: none; stroke-width: 2; stroke-linecap: round; stroke-linejoin: round; }
    .back-btn:hover { background: var(--muted-bg); border-color: var(--border-strong); transform: translateX(-2px); }
    .page-header__title { font-size: 1.6rem; font-weight: 600; letter-spacing: -0.035em; line-height: 1.15; }
    .page-header__sub { margin-top: 0.3rem; font-size: 0.875rem; color: var(--text-secondary); }

    /* Search card */
    .search-card { background: var(--card-bg); border: 1px solid var(--border); border-radius: var(--radius-lg); padding: 1.75rem 2rem; margin-bottom: 1.5rem; box-shadow: var(--shadow-sm); animation: fadeUp 0.4s ease 0.05s both; }
    .search-card__title { font-size: 0.78rem; font-weight: 600; text-transform: uppercase; letter-spacing: 0.07em; color: var(--text-muted); margin-bottom: 1rem; }
    .search-form { display: flex; gap: 0.6rem; }
    .search-wrap { position: relative; flex: 1; }
    .search-wrap svg { position: absolute; left: 0.85rem; top: 50%; transform: translateY(-50%); width: 13px; height: 13px; stroke: var(--text-muted); fill: none; stroke-width: 1.9; stroke-linecap: round; stroke-linejoin: round; pointer-events: none; }
    .search-input { width: 100%; padding: 0.72rem 0.9rem 0.72rem 2.3rem; border: 1px solid var(--border); border-radius: var(--radius-md); background: var(--muted-bg); font-family: var(--font-mono); font-size: 0.9rem; color: var(--text-primary); outline: none; transition: border-color 0.15s, box-shadow 0.15s; letter-spacing: 0.02em; }
    .search-input:focus { border-color: var(--border-strong); background: var(--card-bg); box-shadow: 0 0 0 3px rgba(0,0,0,0.05); }
    .search-input::placeholder { color: var(--text-muted); font-family: var(--font); letter-spacing: 0; }
    .search-btn { display: inline-flex; align-items: center; gap: 0.5rem; padding: 0.72rem 1.4rem; border-radius: var(--radius-md); font-size: 0.845rem; font-weight: 500; font-family: var(--font); background: var(--text-primary); color: #fff; border: none; cursor: pointer; transition: background 0.16s; white-space: nowrap; }
    .search-btn svg { width: 14px; height: 14px; stroke: currentColor; fill: none; stroke-width: 2; stroke-linecap: round; stroke-linejoin: round; }
    .search-btn:hover { background: #2a2a28; }

    /* Not found */
    .not-found { background: var(--card-bg); border: 1px solid var(--border); border-radius: var(--radius-lg); padding: 3rem 2rem; text-align: center; box-shadow: var(--shadow-sm); animation: fadeUp 0.4s ease both; }
    .not-found__icon { width: 48px; height: 48px; border: 1px solid #fecaca; border-radius: var(--radius-md); display: flex; align-items: center; justify-content: center; margin: 0 auto 1rem; background: #fef2f2; }
    .not-found__icon svg { width: 20px; height: 20px; stroke: #dc2626; fill: none; stroke-width: 1.6; stroke-linecap: round; stroke-linejoin: round; }
    .not-found__title { font-size: 1rem; font-weight: 600; color: var(--text-primary); margin-bottom: 0.4rem; }
    .not-found__sub { font-size: 0.845rem; color: var(--text-muted); }

    /* Result layout */
    .result-layout { display: grid; grid-template-columns: 1fr 300px; gap: 1.25rem; align-items: start; animation: fadeUp 0.4s ease both; }

    /* Detail card */
    .detail-card { background: var(--card-bg); border: 1px solid var(--border); border-radius: var(--radius-lg); overflow: hidden; box-shadow: var(--shadow-sm); margin-bottom: 1.25rem; }
    .detail-card:last-child { margin-bottom: 0; }
    .detail-card__head { padding: 1.15rem 1.6rem; border-bottom: 1px solid var(--border); display: flex; align-items: center; gap: 0.55rem; }
    .detail-card__icon { width: 28px; height: 28px; border-radius: var(--radius-sm); background: var(--muted-bg); border: 1px solid var(--border); display: flex; align-items: center; justify-content: center; flex-shrink: 0; }
    .detail-card__icon svg { width: 13px; height: 13px; stroke: var(--text-muted); fill: none; stroke-width: 1.9; stroke-linecap: round; stroke-linejoin: round; }
    .detail-card__title { font-size: 0.875rem; font-weight: 600; letter-spacing: -0.02em; }
    .detail-card__body { padding: 1.4rem 1.6rem; }
    .detail-grid { display: grid; grid-template-columns: 1fr 1fr; gap: 1.25rem; }
    .detail-grid--3 { grid-template-columns: 1fr 1fr 1fr; }
    .detail-item { display: flex; flex-direction: column; gap: 0.3rem; }
    .detail-item--full { grid-column: 1 / -1; }
    .detail-label { font-size: 0.68rem; font-weight: 600; text-transform: uppercase; letter-spacing: 0.09em; color: var(--text-muted); }
    .detail-value { font-size: 0.875rem; color: var(--text-primary); font-weight: 500; line-height: 1.4; }
    .detail-value--mono { font-family: var(--font-mono); font-size: 0.845rem; }
    .detail-value--large { font-family: var(--font-mono); font-size: 1.5rem; font-weight: 600; letter-spacing: -0.03em; }

    /* Badges */
    .badge { display: inline-flex; align-items: center; gap: 0.35rem; padding: 0.28rem 0.72rem; border-radius: 999px; font-size: 0.71rem; font-weight: 600; letter-spacing: 0.04em; white-space: nowrap; border: 1px solid transparent; }
    .badge::before { content: ''; width: 5px; height: 5px; border-radius: 50%; background: currentColor; flex-shrink: 0; }
    .badge-pending          { background: #f5f3ff; color: #6d28d9; border-color: #ddd6fe; }
    .badge-picked_up        { background: #eef1fd; color: #3b5bdb; border-color: #d0d8f8; }
    .badge-in_transit       { background: #fef9ec; color: #b45309; border-color: #fde68a; }
    .badge-out_for_delivery { background: #fff3ed; color: #c2410c; border-color: #fdd0b3; }
    .badge-delivered        { background: #edfaf3; color: #166534; border-color: #bbf7d0; }
    .badge-failed           { background: #fef2f2; color: #b91c1c; border-color: #fecaca; }

    /* Timeline */
    .timeline { display: flex; flex-direction: column; }
    .timeline-item { display: flex; gap: 1rem; position: relative; padding-bottom: 1.25rem; }
    .timeline-item:last-child { padding-bottom: 0; }
    .timeline-item__left { display: flex; flex-direction: column; align-items: center; flex-shrink: 0; }
    .timeline-dot { width: 30px; height: 30px; border-radius: 50%; border: 2px solid var(--border); background: var(--card-bg); display: flex; align-items: center; justify-content: center; flex-shrink: 0; z-index: 1; }
    .timeline-dot svg { width: 12px; height: 12px; stroke: var(--text-muted); fill: none; stroke-width: 2; stroke-linecap: round; stroke-linejoin: round; }
    .timeline-dot--done { background: #edfaf3; border-color: #bbf7d0; }
    .timeline-dot--done svg { stroke: #166534; }
    .timeline-dot--active { background: var(--text-primary); border-color: var(--text-primary); }
    .timeline-dot--active svg { stroke: #fff; }
    .timeline-line { width: 2px; flex: 1; background: var(--border); margin-top: 4px; min-height: 20px; }
    .timeline-item:last-child .timeline-line { display: none; }
    .timeline-item__content { padding-top: 5px; }
    .timeline-item__label { font-size: 0.875rem; font-weight: 600; color: var(--text-primary); }
    .timeline-item__label--muted { color: var(--text-muted); font-weight: 500; }
    .timeline-item__date { font-size: 0.74rem; color: var(--text-muted); font-family: var(--font-mono); margin-top: 3px; }

    /* Side summary */
    .summary-card { background: var(--card-bg); border: 1px solid var(--border); border-radius: var(--radius-lg); overflow: hidden; box-shadow: var(--shadow-sm); }
    .summary-card__head { padding: 1rem 1.25rem 0.9rem; border-bottom: 1px solid var(--border); font-size: 0.78rem; font-weight: 600; color: var(--text-secondary); text-transform: uppercase; letter-spacing: 0.07em; display: flex; align-items: center; gap: 0.4rem; }
    .summary-card__head svg { width: 13px; height: 13px; stroke: var(--text-muted); fill: none; stroke-width: 2; stroke-linecap: round; stroke-linejoin: round; }
    .summary-card__body { padding: 1.1rem 1.25rem; }
    .meta-row { display: flex; justify-content: space-between; align-items: center; padding: 0.5rem 0; border-bottom: 1px solid var(--border); font-size: 0.82rem; gap: 0.5rem; }
    .meta-row:last-child { border-bottom: none; padding-bottom: 0; }
    .meta-row:first-child { padding-top: 0; }
    .meta-key { color: var(--text-muted); font-size: 0.78rem; }
    .meta-val { color: var(--text-primary); font-weight: 500; font-family: var(--font-mono); font-size: 0.8rem; text-align: right; }

    @keyframes fadeUp { from { opacity: 0; transform: translateY(12px); } to { opacity: 1; transform: translateY(0); } }
    @media (max-width: 1100px) { .page { padding: 2rem 2rem 4rem; } .result-layout { grid-template-columns: 1fr; } }
    @media (max-width: 768px) { .page { padding: 1.5rem 1.25rem 3rem; } .detail-grid { grid-template-columns: 1fr; } .detail-grid--3 { grid-template-columns: 1fr 1fr; } .search-form { flex-direction: column; } }
    @media (max-width: 540px) { .page { padding: 1.25rem 1rem 3rem; } .page-header__title { font-size: 1.35rem; } .detail-grid--3 { grid-template-columns: 1fr; } }
</style>

<div class="page">

    <div class="page-header">
        <a href="{{ route('user.dashboard') }}" class="back-btn">
            <svg viewBox="0 0 24 24"><polyline points="15 18 9 12 15 6"/></svg>
        </a>
        <div>
            <h1 class="page-header__title">Track Shipment</h1>
            <p class="page-header__sub">Enter your tracking number to see live status</p>
        </div>
    </div>

    {{-- Search --}}
    <div class="search-card">
        <div class="search-card__title">Tracking Number</div>
        <form method="GET" action="{{ route('user.track.search') }}" class="search-form">
            <div class="search-wrap">
                <svg viewBox="0 0 24 24"><circle cx="11" cy="11" r="8"/><line x1="21" y1="21" x2="16.65" y2="16.65"/></svg>
                <input
                    type="text"
                    name="consignment_no"
                    value="{{ request('consignment_no') }}"
                    class="search-input"
                    placeholder="e.g. CMS-2026-XXXXXXXX"
                    autofocus
                >
            </div>
            <button type="submit" class="search-btn">
                <svg viewBox="0 0 24 24"><circle cx="11" cy="11" r="8"/><line x1="21" y1="21" x2="16.65" y2="16.65"/></svg>
                Track
            </button>
        </form>
    </div>

    {{-- Result --}}
    @if(isset($shipment))
        <div class="result-layout">
            <div>
                {{-- Shipment Info --}}
                <div class="detail-card">
                    <div class="detail-card__head">
                        <div class="detail-card__icon">
                            <svg viewBox="0 0 24 24"><rect x="1" y="3" width="15" height="13" rx="1"/><path d="M16 8h4l3 3v5h-7V8z"/><circle cx="5.5" cy="18.5" r="2.5"/><circle cx="18.5" cy="18.5" r="2.5"/></svg>
                        </div>
                        <span class="detail-card__title">Shipment Information</span>
                    </div>
                    <div class="detail-card__body">
                        <div class="detail-grid detail-grid--3">
                            <div class="detail-item">
                                <span class="detail-label">Tracking Number</span>
                                <span class="detail-value detail-value--large">{{ $shipment->consignment_no }}</span>
                            </div>
                            <div class="detail-item">
                                <span class="detail-label">Status</span>
                                <span class="badge badge-{{ $shipment->status }}" style="margin-top:4px;">
                                    {{ ucfirst(str_replace('_', ' ', $shipment->status)) }}
                                </span>
                            </div>
                            <div class="detail-item">
                                <span class="detail-label">Date</span>
                                <span class="detail-value detail-value--mono">{{ $shipment->created_at->format('d M Y') }}</span>
                            </div>
                            <div class="detail-item">
                                <span class="detail-label">From</span>
                                <span class="detail-value">{{ $shipment->origin_city }}</span>
                            </div>
                            <div class="detail-item">
                                <span class="detail-label">To</span>
                                <span class="detail-value">{{ $shipment->destination_city }}</span>
                            </div>
                            <div class="detail-item">
                                <span class="detail-label">Payment</span>
                                <span class="detail-value detail-value--mono">{{ strtoupper($shipment->payment_type) }}</span>
                            </div>
                        </div>
                    </div>
                </div>

                {{-- Timeline --}}
                <div class="detail-card">
                    <div class="detail-card__head">
                        <div class="detail-card__icon">
                            <svg viewBox="0 0 24 24"><polyline points="22 12 18 12 15 21 9 3 6 12 2 12"/></svg>
                        </div>
                        <span class="detail-card__title">Delivery Progress</span>
                    </div>
                    <div class="detail-card__body">
                        @php
                            $statuses = ['pending','picked_up','in_transit','out_for_delivery','delivered'];
                            $currentIndex = array_search($shipment->status, $statuses);
                        @endphp
                        <div class="timeline">
                            @foreach($statuses as $i => $st)
                            @php
                                $done   = $currentIndex !== false && $currentIndex !== -1 && $i < $currentIndex;
                                $active = $currentIndex !== false && $i === $currentIndex;
                            @endphp
                            <div class="timeline-item">
                                <div class="timeline-item__left">
                                    <div class="timeline-dot {{ $done ? 'timeline-dot--done' : ($active ? 'timeline-dot--active' : '') }}">
                                        @if($done)
                                            <svg viewBox="0 0 24 24"><polyline points="20 6 9 17 4 12"/></svg>
                                        @elseif($active)
                                            <svg viewBox="0 0 24 24"><circle cx="12" cy="12" r="4" fill="white" stroke="white"/></svg>
                                        @else
                                            <svg viewBox="0 0 24 24"><circle cx="12" cy="12" r="3"/></svg>
                                        @endif
                                    </div>
                                    <div class="timeline-line"></div>
                                </div>
                                <div class="timeline-item__content">
                                    <div class="timeline-item__label {{ !$done && !$active ? 'timeline-item__label--muted' : '' }}">
                                        {{ ucfirst(str_replace('_', ' ', $st)) }}
                                    </div>
                                    @if($active)
                                    <div class="timeline-item__date">{{ $shipment->updated_at->format('d M Y, h:i A') }}</div>
                                    @endif
                                </div>
                            </div>
                            @endforeach
                            @if($shipment->status === 'failed')
                            <div class="timeline-item">
                                <div class="timeline-item__left">
                                    <div class="timeline-dot" style="background:#fef2f2;border-color:#fecaca;">
                                        <svg viewBox="0 0 24 24" style="stroke:#b91c1c;"><line x1="18" y1="6" x2="6" y2="18"/><line x1="6" y1="6" x2="18" y2="18"/></svg>
                                    </div>
                                    <div class="timeline-line"></div>
                                </div>
                                <div class="timeline-item__content">
                                    <div class="timeline-item__label" style="color:#b91c1c;">Delivery Failed</div>
                                    <div class="timeline-item__date">{{ $shipment->updated_at->format('d M Y, h:i A') }}</div>
                                </div>
                            </div>
                            @endif
                        </div>
                    </div>
                </div>
            </div>

            {{-- Side --}}
            <div>
                <div class="summary-card">
                    <div class="summary-card__head">
                        <svg viewBox="0 0 24 24"><circle cx="12" cy="12" r="10"/><line x1="12" y1="8" x2="12" y2="12"/><line x1="12" y1="16" x2="12.01" y2="16"/></svg>
                        Summary
                    </div>
                    <div class="summary-card__body">
                        <div class="meta-row"><span class="meta-key">Tracking #</span><span class="meta-val">{{ $shipment->tracking_number }}</span></div>
                        <div class="meta-row"><span class="meta-key">From</span><span class="meta-val">{{ $shipment->origin_city }}</span></div>
                        <div class="meta-row"><span class="meta-key">To</span><span class="meta-val">{{ $shipment->destination_city }}</span></div>
                        <div class="meta-row"><span class="meta-key">Weight</span><span class="meta-val">{{ $shipment->weight }} kg</span></div>
                        <div class="meta-row"><span class="meta-key">Amount</span><span class="meta-val">Rs {{ number_format($shipment->amount) }}</span></div>
                        <div class="meta-row"><span class="meta-key">Payment</span><span class="meta-val">{{ strtoupper($shipment->payment_method) }}</span></div>
                        <div class="meta-row"><span class="meta-key">Created</span><span class="meta-val">{{ $shipment->created_at->format('d M Y') }}</span></div>
                        <div class="meta-row"><span class="meta-key">Last Update</span><span class="meta-val">{{ $shipment->updated_at->diffForHumans() }}</span></div>
                    </div>
                </div>
            </div>
        </div>

    @elseif(request('consignment_no'))
        <div class="not-found">
            <div class="not-found__icon">
                <svg viewBox="0 0 24 24"><circle cx="11" cy="11" r="8"/><line x1="21" y1="21" x2="16.65" y2="16.65"/></svg>
            </div>
            <div class="not-found__title">No shipment found</div>
            <div class="not-found__sub">No results for <strong style="font-family:var(--font-mono);">{ request('consignment_no') }}</strong> — check the number and try again.</div>
        </div>
    @endif

</div>
@endsection
