@extends('layouts.app')
@section('title', 'Shipment #' . $shipment->tracking_number)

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
    .back-btn:hover { background: var(--muted-bg); border-color: var(--border-strong); color: var(--text-primary); transform: translateX(-2px); }
    .page-header__title { font-size: 1.6rem; font-weight: 600; letter-spacing: -0.035em; line-height: 1.15; }
    .page-header__sub { margin-top: 0.3rem; font-size: 0.875rem; color: var(--text-secondary); font-family: var(--font-mono); }
    .header-actions { display: flex; gap: 0.6rem; flex-wrap: wrap; align-items: center; }

    /* Buttons */
    .action-btn { display: inline-flex; align-items: center; gap: 0.5rem; padding: 0.58rem 1.15rem; border-radius: var(--radius-md); font-size: 0.835rem; font-weight: 500; font-family: var(--font); text-decoration: none; border: 1px solid transparent; transition: all 0.18s ease; cursor: pointer; white-space: nowrap; line-height: 1; }
    .action-btn svg { width: 14px; height: 14px; stroke: currentColor; fill: none; stroke-width: 2; stroke-linecap: round; stroke-linejoin: round; flex-shrink: 0; }
    .action-btn:active { transform: scale(0.975); }
    .btn--primary { background: var(--text-primary); color: #fff; border-color: var(--text-primary); }
    .btn--primary:hover { background: #2a2a28; }
    .btn--ghost { background: var(--card-bg); color: var(--text-secondary); border-color: var(--border); box-shadow: var(--shadow-sm); }
    .btn--ghost:hover { background: var(--muted-bg); border-color: var(--border-strong); color: var(--text-primary); }

    /* Layout */
    .detail-layout { display: grid; grid-template-columns: 1fr 300px; gap: 1.25rem; align-items: start; animation: fadeUp 0.45s ease 0.08s both; }

    /* Detail card */
    .detail-card { background: var(--card-bg); border: 1px solid var(--border); border-radius: var(--radius-lg); overflow: hidden; box-shadow: var(--shadow-sm); margin-bottom: 1.25rem; }
    .detail-card:last-child { margin-bottom: 0; }
    .detail-card__head { padding: 1.15rem 1.6rem; border-bottom: 1px solid var(--border); display: flex; align-items: center; gap: 0.55rem; }
    .detail-card__title { font-size: 0.875rem; font-weight: 600; letter-spacing: -0.02em; }
    .detail-card__title-icon { width: 28px; height: 28px; border-radius: var(--radius-sm); background: var(--muted-bg); border: 1px solid var(--border); display: flex; align-items: center; justify-content: center; flex-shrink: 0; }
    .detail-card__title-icon svg { width: 13px; height: 13px; stroke: var(--text-muted); fill: none; stroke-width: 1.9; stroke-linecap: round; stroke-linejoin: round; }
    .detail-card__body { padding: 1.4rem 1.6rem; }

    /* Detail grid */
    .detail-grid { display: grid; grid-template-columns: 1fr 1fr; gap: 1.25rem; }
    .detail-grid--3 { grid-template-columns: 1fr 1fr 1fr; }
    .detail-item { display: flex; flex-direction: column; gap: 0.3rem; }
    .detail-item--full { grid-column: 1 / -1; }
    .detail-label { font-size: 0.68rem; font-weight: 600; text-transform: uppercase; letter-spacing: 0.09em; color: var(--text-muted); }
    .detail-value { font-size: 0.875rem; color: var(--text-primary); font-weight: 500; line-height: 1.4; }
    .detail-value--mono { font-family: var(--font-mono); font-size: 0.845rem; }
    .detail-value--large { font-family: var(--font-mono); font-size: 1.4rem; font-weight: 600; letter-spacing: -0.03em; }

    /* Badges */
    .badge { display: inline-flex; align-items: center; gap: 0.35rem; padding: 0.28rem 0.72rem; border-radius: 999px; font-size: 0.71rem; font-weight: 600; letter-spacing: 0.04em; white-space: nowrap; border: 1px solid transparent; }
    .badge::before { content: ''; width: 5px; height: 5px; border-radius: 50%; background: currentColor; flex-shrink: 0; }
    .badge-pending          { background: #f5f3ff; color: #6d28d9; border-color: #ddd6fe; }
    .badge-picked_up        { background: #eef1fd; color: #3b5bdb; border-color: #d0d8f8; }
    .badge-in_transit       { background: #fef9ec; color: #b45309; border-color: #fde68a; }
    .badge-out_for_delivery { background: #fff3ed; color: #c2410c; border-color: #fdd0b3; }
    .badge-delivered        { background: #edfaf3; color: #166534; border-color: #bbf7d0; }
    .badge-failed           { background: #fef2f2; color: #b91c1c; border-color: #fecaca; }

    /* Status timeline */
    .timeline { display: flex; flex-direction: column; gap: 0; }
    .timeline-item { display: flex; gap: 1rem; position: relative; padding-bottom: 1.25rem; }
    .timeline-item:last-child { padding-bottom: 0; }
    .timeline-item__left { display: flex; flex-direction: column; align-items: center; flex-shrink: 0; }
    .timeline-dot { width: 28px; height: 28px; border-radius: 50%; border: 2px solid var(--border); background: var(--card-bg); display: flex; align-items: center; justify-content: center; flex-shrink: 0; z-index: 1; }
    .timeline-dot svg { width: 12px; height: 12px; stroke: var(--text-muted); fill: none; stroke-width: 2; stroke-linecap: round; stroke-linejoin: round; }
    .timeline-dot--done { background: #edfaf3; border-color: #bbf7d0; }
    .timeline-dot--done svg { stroke: #166534; }
    .timeline-dot--active { background: var(--text-primary); border-color: var(--text-primary); }
    .timeline-dot--active svg { stroke: #fff; }
    .timeline-line { width: 2px; flex: 1; background: var(--border); margin-top: 4px; min-height: 20px; }
    .timeline-item:last-child .timeline-line { display: none; }
    .timeline-item__content { padding-top: 4px; }
    .timeline-item__label { font-size: 0.845rem; font-weight: 600; color: var(--text-primary); }
    .timeline-item__label--muted { color: var(--text-muted); font-weight: 500; }
    .timeline-item__date { font-size: 0.74rem; color: var(--text-muted); font-family: var(--font-mono); margin-top: 2px; }

    /* Side panel */
    .side-panel { display: flex; flex-direction: column; gap: 1rem; }
    .info-card { background: var(--card-bg); border: 1px solid var(--border); border-radius: var(--radius-lg); overflow: hidden; box-shadow: var(--shadow-sm); }
    .info-card__head { padding: 1rem 1.25rem 0.9rem; border-bottom: 1px solid var(--border); font-size: 0.78rem; font-weight: 600; color: var(--text-secondary); text-transform: uppercase; letter-spacing: 0.07em; display: flex; align-items: center; gap: 0.4rem; }
    .info-card__head svg { width: 13px; height: 13px; stroke: var(--text-muted); fill: none; stroke-width: 2; stroke-linecap: round; stroke-linejoin: round; }
    .info-card__body { padding: 1.1rem 1.25rem; }
    .meta-row { display: flex; justify-content: space-between; align-items: center; padding: 0.5rem 0; border-bottom: 1px solid var(--border); font-size: 0.82rem; gap: 0.5rem; }
    .meta-row:last-child { border-bottom: none; padding-bottom: 0; }
    .meta-row:first-child { padding-top: 0; }
    .meta-key { color: var(--text-muted); font-size: 0.78rem; }
    .meta-val { color: var(--text-primary); font-weight: 500; font-family: var(--font-mono); font-size: 0.8rem; text-align: right; }

    /* Update status form */
    .status-form { display: flex; flex-direction: column; gap: 0.75rem; }
    .status-select { padding: 0.62rem 0.9rem; border: 1px solid var(--border); border-radius: var(--radius-md); background: var(--muted-bg); font-family: var(--font); font-size: 0.845rem; color: var(--text-primary); outline: none; width: 100%; -webkit-appearance: none; cursor: pointer; transition: border-color 0.15s; }
    .status-select:focus { border-color: var(--border-strong); background: var(--card-bg); }
    .notes-input { padding: 0.62rem 0.9rem; border: 1px solid var(--border); border-radius: var(--radius-md); background: var(--muted-bg); font-family: var(--font); font-size: 0.845rem; color: var(--text-primary); outline: none; width: 100%; resize: vertical; min-height: 70px; transition: border-color 0.15s; }
    .notes-input:focus { border-color: var(--border-strong); background: var(--card-bg); }
    .notes-input::placeholder { color: var(--text-muted); }
    .status-label { font-size: 0.72rem; font-weight: 600; color: var(--text-secondary); text-transform: uppercase; letter-spacing: 0.07em; }

    /* Success alert */
    .alert-success { background: #edfaf3; border: 1px solid #bbf7d0; border-radius: var(--radius-md); padding: 0.8rem 1rem; margin-bottom: 1.25rem; font-size: 0.845rem; color: #166534; display: flex; align-items: center; gap: 0.5rem; animation: fadeUp 0.3s ease both; }
    .alert-success svg { width: 14px; height: 14px; stroke: #166534; fill: none; stroke-width: 2; stroke-linecap: round; stroke-linejoin: round; flex-shrink: 0; }

    @keyframes fadeUp { from { opacity: 0; transform: translateY(12px); } to { opacity: 1; transform: translateY(0); } }
    @media (max-width: 1100px) { .page { padding: 2rem 2rem 4rem; } .detail-layout { grid-template-columns: 1fr; } }
    @media (max-width: 768px) { .page { padding: 1.5rem 1.25rem 3rem; } .detail-grid { grid-template-columns: 1fr; } .detail-grid--3 { grid-template-columns: 1fr 1fr; } }
    @media (max-width: 540px) { .page { padding: 1.25rem 1rem 3rem; } .page-header__title { font-size: 1.35rem; } .detail-grid--3 { grid-template-columns: 1fr; } }
</style>

<div class="page">

    {{-- Header --}}
    <div class="page-header">
        <div class="page-header__left">
            <a href="{{ route('agent.shipments.index') }}" class="back-btn">
                <svg viewBox="0 0 24 24"><polyline points="15 18 9 12 15 6"/></svg>
            </a>
            <div>
                <h1 class="page-header__title">Shipment Detail</h1>
               <p class="page-header__sub">{{ $shipment->consignment_no }}</p>
            </div>
        </div>
        <div class="header-actions">
            <a href="{{ route('agent.shipments.print', $shipment) }}" target="_blank" class="action-btn btn--ghost">
                <svg viewBox="0 0 24 24"><polyline points="6 9 6 2 18 2 18 9"/><path d="M6 18H4a2 2 0 0 1-2-2v-5a2 2 0 0 1 2-2h16a2 2 0 0 1 2 2v5a2 2 0 0 1-2 2h-2"/><rect x="6" y="14" width="12" height="8"/></svg>
                Print
            </a>
            <a href="{{ route('agent.shipments.edit', $shipment) }}" class="action-btn btn--primary">
                <svg viewBox="0 0 24 24"><path d="M11 4H4a2 2 0 0 0-2 2v14a2 2 0 0 0 2 2h14a2 2 0 0 0 2-2v-7"/><path d="M18.5 2.5a2.121 2.121 0 0 1 3 3L12 15l-4 1 1-4 9.5-9.5z"/></svg>
                Edit
            </a>
        </div>
    </div>

    <div class="detail-layout">
        <div>
            {{-- Shipment Info --}}
            <div class="detail-card">
                <div class="detail-card__head">
                    <div class="detail-card__title-icon">
                        <svg viewBox="0 0 24 24"><rect x="1" y="3" width="15" height="13" rx="1"/><path d="M16 8h4l3 3v5h-7V8z"/><circle cx="5.5" cy="18.5" r="2.5"/><circle cx="18.5" cy="18.5" r="2.5"/></svg>
                    </div>
                    <span class="detail-card__title">Shipment Information</span>
                </div>
                <div class="detail-card__body">
                    <div class="detail-grid detail-grid--3">
                        <div class="detail-item">
                            <span class="detail-label">Consignment Number</span>
                           <span class="detail-value detail-value--large">{{ $shipment->consignment_no }}</span>
                        </div>
                        <div class="detail-item">
                            <span class="detail-label">Status</span>
                            <span class="badge badge-{{ $shipment->status }}" style="margin-top:4px;">
                                {{ ucfirst(str_replace('_', ' ', $shipment->status)) }}
                            </span>
                        </div>
                        <div class="detail-item">
                            <span class="detail-label">Created</span>
                            <span class="detail-value detail-value--mono">{{ $shipment->created_at->format('d M Y, h:i A') }}</span>
                        </div>
                        <div class="detail-item">
                            <span class="detail-label">Origin City</span>
                            <span class="detail-value">{{ $shipment->origin_city }}</span>
                        </div>
                        <div class="detail-item">
                            <span class="detail-label">Destination City</span>
                            <span class="detail-value">{{ $shipment->destination_city }}</span>
                        </div>

                        <div class="detail-item">
                         <span class="detail-label">Payment</span>
                             <span class="detail-value detail-value--mono">{{ strtoupper($shipment->payment_type) }}</span>
                                </div>

                        <div class="detail-item">
                            <span class="detail-label">Weight</span>
                            <span class="detail-value detail-value--mono">{{ $shipment->weight }} kg</span>
                        </div>
                        <div class="detail-item">
                            <span class="detail-label">Amount</span>
                           <span class="detail-value detail-value--mono">Rs {{ number_format($shipment->charges) }}</span>
                        </div>
                    </div>
                    @if($shipment->notes)
                    <div style="margin-top:1.25rem; padding-top:1.25rem; border-top:1px solid var(--border);">
                        <div class="detail-label" style="margin-bottom:0.4rem;">Notes</div>
                        <div class="detail-value" style="color:var(--text-secondary);">{{ $shipment->notes }}</div>
                    </div>
                    @endif
                </div>
            </div>

            {{-- Receiver Info --}}
            <div class="detail-card">
                <div class="detail-card__head">
                    <div class="detail-card__title-icon">
                        <svg viewBox="0 0 24 24"><path d="M20 21v-2a4 4 0 0 0-4-4H8a4 4 0 0 0-4 4v2"/><circle cx="12" cy="7" r="4"/></svg>
                    </div>
                    <span class="detail-card__title">Receiver Information</span>
                </div>
                <div class="detail-card__body">
                    <div class="detail-grid">
                        <div class="detail-item">
                            <span class="detail-label">Full Name</span>
                            <span class="detail-value">{{ $shipment->receiver?->name }}</span>
                        </div>
                        <div class="detail-item">
                            <span class="detail-label">Phone</span>
                            <span class="detail-value detail-value--mono">{{ $shipment->receiver?->phone }}</span><span class="detail-value detail-value--mono">{{ $shipment->receiver_phone }}</span>
                        </div>
                        <div class="detail-item detail-item--full">
                            <span class="detail-label">Address</span>
                            <span class="detail-value">{{ $shipment->receiver?->address }}</span>
                        </div>
                    </div>
                </div>
            </div>

            {{-- Status Timeline --}}
            <div class="detail-card">
                <div class="detail-card__head">
                    <div class="detail-card__title-icon">
                        <svg viewBox="0 0 24 24"><polyline points="22 12 18 12 15 21 9 3 6 12 2 12"/></svg>
                    </div>
                    <span class="detail-card__title">Status Timeline</span>
                </div>
                <div class="detail-card__body">
                    @php
                        $statuses = ['pending','picked_up','in_transit','out_for_delivery','delivered'];
                        $currentIndex = array_search($shipment->status, $statuses);
                        if ($shipment->status === 'failed') $currentIndex = -1;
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
                                <div class="timeline-dot timeline-dot--active" style="background:#fef2f2;border-color:#fecaca;">
                                    <svg viewBox="0 0 24 24" style="stroke:#b91c1c;"><line x1="18" y1="6" x2="6" y2="18"/><line x1="6" y1="6" x2="18" y2="18"/></svg>
                                </div>
                                <div class="timeline-line"></div>
                            </div>
                            <div class="timeline-item__content">
                                <div class="timeline-item__label" style="color:#b91c1c;">Failed</div>
                                <div class="timeline-item__date">{{ $shipment->updated_at->format('d M Y, h:i A') }}</div>
                            </div>
                        </div>
                        @endif
                    </div>
                </div>
            </div>
        </div>

        {{-- Side Panel --}}
        <div class="side-panel">

            {{-- Quick Meta --}}
            <div class="info-card">
    <div class="info-card__head">
        <svg viewBox="0 0 24 24"><circle cx="12" cy="12" r="10"/><line x1="12" y1="8" x2="12" y2="12"/><line x1="12" y1="16" x2="12.01" y2="16"/></svg>
        Summary
    </div>
    <div class="info-card__body">
        <div class="meta-row"><span class="meta-key">Tracking</span><span class="meta-val">{{ $shipment->consignment_no }}</span></div>
        <div class="meta-row"><span class="meta-key">Weight</span><span class="meta-val">{{ $shipment->weight }} kg</span></div>
        <div class="meta-row"><span class="meta-key">Amount</span><span class="meta-val">Rs {{ number_format($shipment->charges) }}</span></div>
        <div class="meta-row"><span class="meta-key">Payment</span><span class="meta-val">{{ strtoupper($shipment->payment_type) }}</span></div>
        <div class="meta-row"><span class="meta-key">Created</span><span class="meta-val">{{ $shipment->created_at->format('d M Y') }}</span></div>
    </div>
</div>

{{-- Update Status --}}
<div class="info-card">
    <div class="info-card__head">
        <svg viewBox="0 0 24 24"><polyline points="23 4 23 10 17 10"/><path d="M20.49 15a9 9 0 1 1-.08-7.07"/></svg>
        Update Status
    </div>
    <div class="info-card__body">
        @if(count($allowedStatuses) > 0)
        <form method="POST" action="{{ route('agent.shipments.updateStatus', $shipment) }}" class="status-form">
            @csrf
            <div>
                <div class="status-label" style="margin-bottom:0.4rem;">New Status</div>
                <select name="status" class="status-select">
                    @foreach($allowedStatuses as $s)
                    <option value="{{ $s }}">{{ ucfirst(str_replace('_', ' ', $s)) }}</option>
                    @endforeach
                </select>
            </div>
            <div>
                <div class="status-label" style="margin-bottom:0.4rem;">Location</div>
                <input type="text" name="location" class="notes-input" style="min-height:unset;" placeholder="e.g. Lahore Hub">
            </div>
            <div>
                <div class="status-label" style="margin-bottom:0.4rem;">Remarks (optional)</div>
                <textarea name="remarks" class="notes-input" placeholder="Add a note…"></textarea>
            </div>
            <button type="submit" class="action-btn btn--primary" style="width:100%;justify-content:center;">
                <svg viewBox="0 0 24 24"><polyline points="23 4 23 10 17 10"/><path d="M20.49 15a9 9 0 1 1-.08-7.07"/></svg>
                Update Status
            </button>
        </form>
        @else
        <p style="font-size:0.845rem; color:var(--text-muted); text-align:center; padding:1rem 0;">
            No further updates allowed.<br>
            <span style="margin-top:0.5rem; display:inline-block;">
                <span class="badge badge-{{ $shipment->status }}">
                    {{ ucfirst(str_replace('_', ' ', $shipment->status)) }}
                </span>
            </span>
        </p>
        @endif
    </div>
</div>

    </div>
</div>

</div>
@endsection