@extends('layouts.app')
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

    /* Header */
    .page-header { display: flex; align-items: flex-start; justify-content: space-between; gap: 1rem; margin-bottom: 2rem; flex-wrap: wrap; animation: fadeUp 0.4s ease both; }
    .page-header__left { display: flex; align-items: center; gap: 1rem; }
    .back-btn { display: inline-flex; align-items: center; justify-content: center; width: 34px; height: 34px; border-radius: var(--radius-md); background: var(--card-bg); border: 1px solid var(--border); color: var(--text-secondary); text-decoration: none; transition: all 0.16s ease; box-shadow: var(--shadow-sm); flex-shrink: 0; }
    .back-btn svg { width: 15px; height: 15px; stroke: currentColor; fill: none; stroke-width: 2; stroke-linecap: round; stroke-linejoin: round; }
    .back-btn:hover { background: var(--muted-bg); border-color: var(--border-strong); transform: translateX(-2px); }
    .page-header__title { font-size: 1.6rem; font-weight: 600; letter-spacing: -0.035em; line-height: 1.15; }
    .page-header__sub { margin-top: 0.3rem; font-size: 0.875rem; color: var(--text-secondary); font-family: var(--font-mono); }
    .header-actions { display: flex; gap: 0.6rem; flex-wrap: wrap; align-items: center; }
    .action-btn { display: inline-flex; align-items: center; gap: 0.5rem; padding: 0.58rem 1.15rem; border-radius: var(--radius-md); font-size: 0.835rem; font-weight: 500; font-family: var(--font); text-decoration: none; border: 1px solid transparent; transition: all 0.18s ease; cursor: pointer; white-space: nowrap; line-height: 1; }
    .action-btn svg { width: 14px; height: 14px; stroke: currentColor; fill: none; stroke-width: 2; stroke-linecap: round; stroke-linejoin: round; flex-shrink: 0; }
    .action-btn:active { transform: scale(0.975); }
    .btn--ghost { background: var(--card-bg); color: var(--text-secondary); border-color: var(--border); box-shadow: var(--shadow-sm); }
    .btn--ghost:hover { background: var(--muted-bg); border-color: var(--border-strong); color: var(--text-primary); }

    /* Layout */
    .result-layout { display: grid; grid-template-columns: 1fr 290px; gap: 1.25rem; align-items: start; animation: fadeUp 0.45s ease 0.08s both; }

    /* Cards */
    .detail-card { background: var(--card-bg); border: 1px solid var(--border); border-radius: var(--radius-lg); overflow: hidden; box-shadow: var(--shadow-sm); margin-bottom: 1.25rem; }
    .detail-card:last-child { margin-bottom: 0; }
    .detail-card__head { padding: 1.15rem 1.6rem; border-bottom: 1px solid var(--border); display: flex; align-items: center; gap: 0.55rem; }
    .detail-card__icon { width: 28px; height: 28px; border-radius: var(--radius-sm); background: var(--muted-bg); border: 1px solid var(--border); display: flex; align-items: center; justify-content: center; flex-shrink: 0; }
    .detail-card__icon svg { width: 13px; height: 13px; stroke: var(--text-muted); fill: none; stroke-width: 1.9; stroke-linecap: round; stroke-linejoin: round; }
    .detail-card__title { font-size: 0.875rem; font-weight: 600; letter-spacing: -0.02em; }
    .detail-card__body { padding: 1.4rem 1.6rem; }

    /* Detail grid */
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
    .badge-booked           { background: #eef1fd; color: #3b5bdb; border-color: #d0d8f8; }
    .badge-returned         { background: #f5f5f3; color: #57534e; border-color: #e0ddd8; }
    .badge-cancelled        { background: #fef2f2; color: #b91c1c; border-color: #fecaca; }

    /* Timeline */
    .timeline { display: flex; flex-direction: column; }
    .timeline-item { display: flex; gap: 1rem; padding-bottom: 1.25rem; }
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
    .timeline-item__note { font-size: 0.78rem; color: var(--text-secondary); margin-top: 4px; padding: 0.5rem 0.75rem; background: var(--muted-bg); border-radius: var(--radius-sm); border: 1px solid var(--border); margin-top: 6px; }

    /* Side summary */
    .summary-card { background: var(--card-bg); border: 1px solid var(--border); border-radius: var(--radius-lg); overflow: hidden; box-shadow: var(--shadow-sm); margin-bottom: 1rem; }
    .summary-card:last-child { margin-bottom: 0; }
    .summary-card__head { padding: 1rem 1.25rem 0.9rem; border-bottom: 1px solid var(--border); font-size: 0.78rem; font-weight: 600; color: var(--text-secondary); text-transform: uppercase; letter-spacing: 0.07em; display: flex; align-items: center; gap: 0.4rem; }
    .summary-card__head svg { width: 13px; height: 13px; stroke: var(--text-muted); fill: none; stroke-width: 2; stroke-linecap: round; stroke-linejoin: round; }
    .summary-card__body { padding: 1.1rem 1.25rem; }
    .meta-row { display: flex; justify-content: space-between; align-items: center; padding: 0.5rem 0; border-bottom: 1px solid var(--border); font-size: 0.82rem; gap: 0.5rem; }
    .meta-row:last-child { border-bottom: none; padding-bottom: 0; }
    .meta-row:first-child { padding-top: 0; }
    .meta-key { color: var(--text-muted); font-size: 0.78rem; }
    .meta-val { color: var(--text-primary); font-weight: 500; font-family: var(--font-mono); font-size: 0.8rem; text-align: right; }

    /* Track another */
    .track-again { background: var(--card-bg); border: 1px solid var(--border); border-radius: var(--radius-lg); padding: 1.1rem 1.25rem; box-shadow: var(--shadow-sm); }
    .track-again form { display: flex; gap: 0.5rem; }
    .track-again input { flex: 1; padding: 0.6rem 0.85rem; border: 1px solid var(--border); border-radius: var(--radius-md); background: var(--muted-bg); font-family: var(--font-mono); font-size: 0.82rem; color: var(--text-primary); outline: none; transition: border-color 0.15s; }
    .track-again input:focus { border-color: var(--border-strong); background: var(--card-bg); }
    .track-again input::placeholder { color: var(--text-muted); font-family: var(--font); }
    .track-again button { padding: 0.6rem 1rem; border-radius: var(--radius-md); font-size: 0.82rem; font-weight: 500; font-family: var(--font); background: var(--text-primary); color: #fff; border: none; cursor: pointer; transition: background 0.16s; white-space: nowrap; }
    .track-again button:hover { background: #2a2a28; }

    @keyframes fadeUp { from { opacity: 0; transform: translateY(12px); } to { opacity: 1; transform: translateY(0); } }
    @media (max-width: 1100px) { .page { padding: 2rem 2rem 4rem; } .result-layout { grid-template-columns: 1fr; } }
    @media (max-width: 768px) { .page { padding: 1.5rem 1.25rem 3rem; } .detail-grid { grid-template-columns: 1fr; } .detail-grid--3 { grid-template-columns: 1fr 1fr; } }
    @media (max-width: 540px) { .page { padding: 1.25rem 1rem 3rem; } .page-header__title { font-size: 1.35rem; } .detail-grid--3 { grid-template-columns: 1fr; } }
</style>

<div class="page">

    <div class="page-header">
        <div class="page-header__left">
            <a href="{{ route('user.track') }}" class="back-btn">
                <svg viewBox="0 0 24 24"><polyline points="15 18 9 12 15 6"/></svg>
            </a>
            <div>
                <h1 class="page-header__title">Tracking Result</h1>
                <p class="page-header__sub">{{ $shipment->consignment_no }}</p>
            </div>
        </div>
        <div class="header-actions">
            <a href="{{ route('user.track.print', $shipment) }}" target="_blank" class="action-btn btn--ghost">
                <svg viewBox="0 0 24 24"><polyline points="6 9 6 2 18 2 18 9"/><path d="M6 18H4a2 2 0 0 1-2-2v-5a2 2 0 0 1 2-2h16a2 2 0 0 1 2 2v5a2 2 0 0 1-2 2h-2"/><rect x="6" y="14" width="12" height="8"/></svg>
                Print
            </a>
        </div>
    </div>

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
                            <span class="detail-label">Consignment No.</span>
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
                        <div class="detail-item">
                            <span class="detail-label">Weight</span>
                            <span class="detail-value detail-value--mono">{{ $shipment->weight }} {{ $shipment->weight_unit ?? 'kg' }}</span>
                        </div>
                        <div class="detail-item">
                            <span class="detail-label">Charges</span>
                            <span class="detail-value detail-value--mono">Rs {{ number_format($shipment->charges) }}</span>
                        </div>
                        @if($shipment->cod_amount)
                        <div class="detail-item">
                            <span class="detail-label">COD Amount</span>
                            <span class="detail-value detail-value--mono">Rs {{ number_format($shipment->cod_amount) }}</span>
                        </div>
                        @endif
                    </div>
                    @if($shipment->notes)
                    <div style="margin-top:1.25rem;padding-top:1.25rem;border-top:1px solid var(--border);">
                        <div class="detail-label" style="margin-bottom:0.4rem;">Notes</div>
                        <div class="detail-value" style="color:var(--text-secondary);">{{ $shipment->notes }}</div>
                    </div>
                    @endif
                </div>
            </div>

            {{-- Status Timeline --}}
            <div class="detail-card">
                <div class="detail-card__head">
                    <div class="detail-card__icon">
                        <svg viewBox="0 0 24 24"><polyline points="22 12 18 12 15 21 9 3 6 12 2 12"/></svg>
                    </div>
                    <span class="detail-card__title">Delivery Timeline</span>
                </div>
                <div class="detail-card__body">
                    @if($shipment->statuses->count())
                        <div class="timeline">
                            @foreach($shipment->statuses as $status)
                            <div class="timeline-item">
                                <div class="timeline-item__left">
                                    <div class="timeline-dot {{ $loop->last ? 'timeline-dot--active' : 'timeline-dot--done' }}">
                                        @if($loop->last)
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
                                    <div class="timeline-item__date">
                                        {{ \Carbon\Carbon::parse($status->status_time)->format('d M Y, h:i A') }}
                                        @if($status->updatedBy)
                                            · {{ $status->updatedBy->name }}
                                        @endif
                                    </div>
                                    @if($status->remarks)
                                    <div class="timeline-item__note">{{ $status->remarks }}</div>
                                    @endif
                                </div>
                            </div>
                            @endforeach
                        </div>
                    @else
                        <p style="font-size:0.845rem;color:var(--text-muted);">No status updates yet.</p>
                    @endif
                </div>
            </div>

        </div>

        {{-- Side Panel --}}
        <div>
            <div class="summary-card">
                <div class="summary-card__head">
                    <svg viewBox="0 0 24 24"><circle cx="12" cy="12" r="10"/><line x1="12" y1="8" x2="12" y2="12"/><line x1="12" y1="16" x2="12.01" y2="16"/></svg>
                    Summary
                </div>
                <div class="summary-card__body">
                    <div class="meta-row"><span class="meta-key">Consignment</span><span class="meta-val">{{ $shipment->consignment_no }}</span></div>
                    <div class="meta-row"><span class="meta-key">From</span><span class="meta-val">{{ $shipment->origin_city }}</span></div>
                    <div class="meta-row"><span class="meta-key">To</span><span class="meta-val">{{ $shipment->destination_city }}</span></div>
                    <div class="meta-row"><span class="meta-key">Weight</span><span class="meta-val">{{ $shipment->weight }} {{ $shipment->weight_unit ?? 'kg' }}</span></div>
                    <div class="meta-row"><span class="meta-key">Charges</span><span class="meta-val">Rs {{ number_format($shipment->charges) }}</span></div>
                    <div class="meta-row"><span class="meta-key">Payment</span><span class="meta-val">{{ strtoupper($shipment->payment_type) }}</span></div>
                    <div class="meta-row"><span class="meta-key">Booked</span><span class="meta-val">{{ $shipment->created_at->format('d M Y') }}</span></div>
                    @if($shipment->expected_delivery)
                    <div class="meta-row"><span class="meta-key">Expected</span><span class="meta-val">{{ $shipment->expected_delivery->format('d M Y') }}</span></div>
                    @endif
                </div>
            </div>

            {{-- Track another --}}
            <div class="track-again">
                <div style="font-size:0.72rem;font-weight:600;text-transform:uppercase;letter-spacing:0.07em;color:var(--text-muted);margin-bottom:0.6rem;">Track Another</div>
                <form method="POST" action="{{ route('user.track.search') }}">
                    @csrf
                    <input type="text" name="consignment_no" placeholder="Consignment no…">
                    <button type="submit">Track</button>
                </form>
            </div>
        </div>
    </div>

</div>
@endsection