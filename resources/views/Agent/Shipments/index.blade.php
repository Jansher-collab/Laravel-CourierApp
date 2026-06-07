@extends('layouts.app')
@section('title', 'My Shipments')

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
    .page-header { display: flex; align-items: flex-start; justify-content: space-between; gap: 1rem; margin-bottom: 1.75rem; flex-wrap: wrap; animation: fadeUp 0.4s ease both; }
    .page-header__title { font-size: 1.6rem; font-weight: 600; letter-spacing: -0.035em; line-height: 1.15; }
    .page-header__sub { margin-top: 0.3rem; font-size: 0.875rem; color: var(--text-secondary); }

    /* Buttons */
    .action-btn { display: inline-flex; align-items: center; gap: 0.5rem; padding: 0.58rem 1.15rem; border-radius: var(--radius-md); font-size: 0.835rem; font-weight: 500; font-family: var(--font); text-decoration: none; border: 1px solid transparent; transition: all 0.18s ease; cursor: pointer; white-space: nowrap; line-height: 1; }
    .action-btn svg { width: 14px; height: 14px; stroke: currentColor; fill: none; stroke-width: 2; stroke-linecap: round; stroke-linejoin: round; flex-shrink: 0; }
    .action-btn:active { transform: scale(0.975); }
    .btn--primary { background: var(--text-primary); color: #fff; border-color: var(--text-primary); }
    .btn--primary:hover { background: #2a2a28; }
    .btn--ghost { background: var(--card-bg); color: var(--text-secondary); border-color: var(--border); box-shadow: var(--shadow-sm); }
    .btn--ghost:hover { background: var(--muted-bg); border-color: var(--border-strong); color: var(--text-primary); }

    /* Filter bar */
    .filter-bar { background: var(--card-bg); border: 1px solid var(--border); border-radius: var(--radius-lg); padding: 1rem 1.25rem; margin-bottom: 1.25rem; display: flex; gap: 0.75rem; flex-wrap: wrap; align-items: center; box-shadow: var(--shadow-sm); animation: fadeUp 0.4s ease 0.05s both; }
    .filter-bar form { display: flex; gap: 0.75rem; flex-wrap: wrap; width: 100%; align-items: center; }
    .search-wrap { position: relative; flex: 1; min-width: 200px; }
    .search-wrap svg { position: absolute; left: 0.85rem; top: 50%; transform: translateY(-50%); width: 13px; height: 13px; stroke: var(--text-muted); fill: none; stroke-width: 1.9; stroke-linecap: round; stroke-linejoin: round; pointer-events: none; }
    .search-wrap input { width: 100%; padding: 0.6rem 0.9rem 0.6rem 2.3rem; border: 1px solid var(--border); border-radius: var(--radius-md); background: var(--muted-bg); font-family: var(--font); font-size: 0.845rem; color: var(--text-primary); outline: none; transition: border-color 0.15s, box-shadow 0.15s; }
    .search-wrap input:focus { border-color: var(--border-strong); background: var(--card-bg); box-shadow: 0 0 0 3px rgba(0,0,0,0.05); }
    .search-wrap input::placeholder { color: var(--text-muted); }
    .filter-select { padding: 0.6rem 0.9rem; border: 1px solid var(--border); border-radius: var(--radius-md); background: var(--muted-bg); font-family: var(--font); font-size: 0.845rem; color: var(--text-primary); outline: none; cursor: pointer; transition: border-color 0.15s; -webkit-appearance: none; min-width: 140px; }
    .filter-select:focus { border-color: var(--border-strong); background: var(--card-bg); }
    .filter-btn { padding: 0.6rem 1.1rem; border-radius: var(--radius-md); font-size: 0.835rem; font-weight: 500; font-family: var(--font); border: 1px solid var(--border); background: var(--text-primary); color: #fff; cursor: pointer; transition: all 0.16s; white-space: nowrap; }
    .filter-btn:hover { background: #2a2a28; }
    .filter-reset { font-size: 0.8rem; color: var(--text-muted); text-decoration: none; font-family: var(--font); transition: color 0.15s; white-space: nowrap; }
    .filter-reset:hover { color: var(--text-secondary); }

    /* Table card */
    .table-card { background: var(--card-bg); border: 1px solid var(--border); border-radius: var(--radius-lg); overflow: hidden; box-shadow: var(--shadow-sm); animation: fadeUp 0.5s ease 0.1s both; }
    .table-card__head { display: flex; align-items: center; justify-content: space-between; padding: 1.3rem 1.6rem 1.15rem; border-bottom: 1px solid var(--border); gap: 1rem; flex-wrap: wrap; }
    .table-card__title { font-size: 0.95rem; font-weight: 600; letter-spacing: -0.02em; }
    .table-card__count-badge { font-size: 0.72rem; font-family: var(--font-mono); color: var(--text-muted); background: var(--muted-bg); border: 1px solid var(--border); padding: 0.22rem 0.65rem; border-radius: 999px; }
    .table-scroll { overflow-x: auto; -webkit-overflow-scrolling: touch; }
    .dash-table { width: 100%; border-collapse: collapse; font-size: 0.845rem; }
    .dash-table thead tr { background: var(--muted-bg); border-bottom: 1px solid var(--border); }
    .dash-table thead th { padding: 0.7rem 1.25rem; text-align: left; font-size: 0.68rem; text-transform: uppercase; letter-spacing: 0.09em; color: var(--text-muted); font-weight: 600; white-space: nowrap; }
    .dash-table tbody tr { border-bottom: 1px solid var(--border); transition: background 0.12s; }
    .dash-table tbody tr:last-child { border-bottom: none; }
    .dash-table tbody tr:hover { background: var(--muted-bg); }
    .dash-table td { padding: 0.95rem 1.25rem; vertical-align: middle; }
    .cell-mono { font-family: var(--font-mono); font-size: 0.8rem; font-weight: 500; color: var(--text-primary); white-space: nowrap; }
    .cell-name { font-size: 0.845rem; font-weight: 500; color: var(--text-primary); }
    .cell-sub { font-size: 0.74rem; color: var(--text-muted); font-family: var(--font-mono); margin-top: 2px; }
    .cell-route { display: inline-flex; align-items: center; gap: 0.4rem; white-space: nowrap; font-size: 0.82rem; color: var(--text-secondary); }
    .cell-route svg { width: 11px; height: 11px; stroke: var(--text-muted); fill: none; stroke-width: 2; stroke-linecap: round; stroke-linejoin: round; }

   /* Badges */
.badge { display: inline-flex; align-items: center; gap: 0.35rem; padding: 0.28rem 0.72rem; border-radius: 999px; font-size: 0.71rem; font-weight: 600; letter-spacing: 0.04em; white-space: nowrap; border: 1px solid transparent; }
.badge::before { content: ''; width: 5px; height: 5px; border-radius: 50%; background: currentColor; flex-shrink: 0; }
.badge-booked           { background: #eef1fd; color: #3b5bdb; border-color: #d0d8f8; }
.badge-out_for_delivery { background: #fff3ed; color: #c2410c; border-color: #fdd0b3; }
.badge-delivered        { background: #edfaf3; color: #166534; border-color: #bbf7d0; }
.badge-returned         { background: #fef2f2; color: #b91c1c; border-color: #fecaca; }
    /* Row actions */
    .row-actions { display: flex; align-items: center; gap: 0.4rem; }
    .btn-row { display: inline-flex; align-items: center; gap: 0.3rem; font-size: 0.76rem; font-weight: 500; padding: 0.35rem 0.75rem; border-radius: var(--radius-sm); background: var(--muted-bg); color: var(--text-secondary); text-decoration: none; border: 1px solid var(--border); transition: all 0.16s ease; white-space: nowrap; font-family: var(--font); cursor: pointer; }
    .btn-row svg { width: 11px; height: 11px; stroke: currentColor; fill: none; stroke-width: 2.2; stroke-linecap: round; stroke-linejoin: round; }
    .btn-row:hover { background: var(--text-primary); color: #fff; border-color: var(--text-primary); }

    /* Empty state */
    .empty-state { padding: 3.5rem 2rem; text-align: center; }
    .empty-state__icon { width: 42px; height: 42px; border: 1px solid var(--border); border-radius: var(--radius-md); display: flex; align-items: center; justify-content: center; margin: 0 auto 0.9rem; background: var(--muted-bg); }
    .empty-state__icon svg { width: 18px; height: 18px; stroke: var(--text-muted); fill: none; stroke-width: 1.6; stroke-linecap: round; stroke-linejoin: round; }
    .empty-state p { font-size: 0.875rem; color: var(--text-muted); }

    /* Footer */
    .table-card__foot { padding: 0.95rem 1.6rem; border-top: 1px solid var(--border); background: var(--muted-bg); display: flex; align-items: center; justify-content: space-between; flex-wrap: wrap; gap: 0.5rem; }
    .table-card__foot-count { font-size: 0.775rem; color: var(--text-muted); font-family: var(--font-mono); }

    /* Pagination */
    .pagination { display: flex; gap: 0.3rem; align-items: center; }
    .pagination a, .pagination span { display: inline-flex; align-items: center; justify-content: center; min-width: 30px; height: 30px; padding: 0 0.5rem; border-radius: var(--radius-sm); font-size: 0.8rem; font-family: var(--font-mono); border: 1px solid var(--border); background: var(--card-bg); color: var(--text-secondary); text-decoration: none; transition: all 0.15s; }
    .pagination a:hover { background: var(--muted-bg); color: var(--text-primary); }
    .pagination .active { background: var(--text-primary); color: #fff; border-color: var(--text-primary); }
    .pagination .disabled { opacity: 0.4; pointer-events: none; }

    @keyframes fadeUp { from { opacity: 0; transform: translateY(12px); } to { opacity: 1; transform: translateY(0); } }
    @media (max-width: 1100px) { .page { padding: 2rem 2rem 4rem; } }
    @media (max-width: 768px) { .page { padding: 1.5rem 1.25rem 3rem; } .col-route, .col-weight { display: none; } }
    @media (max-width: 540px) { .page { padding: 1.25rem 1rem 3rem; } .page-header__title { font-size: 1.35rem; } .col-payment { display: none; } }
</style>

<div class="page">

    {{-- Header --}}
    <div class="page-header">
        <div>
            <h1 class="page-header__title">My Shipments</h1>
            <p class="page-header__sub">All shipments assigned to your account</p>
        </div>
    </div>

    {{-- Filter Bar --}}
    <div class="filter-bar">
        <form method="GET" action="{{ route('agent.shipments.index') }}">
            <div class="search-wrap">
                <svg viewBox="0 0 24 24"><circle cx="11" cy="11" r="8"/><line x1="21" y1="21" x2="16.65" y2="16.65"/></svg>
                <input
                    type="text"
                    name="search"
                    value="{{ request('search') }}"
                    placeholder="Search tracking no. or receiver…"
                >
            </div>
            <select name="status" class="filter-select">
    <option value="">All Statuses</option>
    <option value="booked"           {{ request('status') === 'booked'           ? 'selected' : '' }}>Booked</option>
    <option value="out_for_delivery" {{ request('status') === 'out_for_delivery' ? 'selected' : '' }}>Out for Delivery</option>
    <option value="delivered"        {{ request('status') === 'delivered'        ? 'selected' : '' }}>Delivered</option>
    <option value="returned"         {{ request('status') === 'returned'         ? 'selected' : '' }}>Returned</option>
</select>
            <button type="submit" class="filter-btn">Filter</button>
            @if(request('search') || request('status'))
                <a href="{{ route('agent.shipments.index') }}" class="filter-reset">Clear</a>
            @endif
        </form>
    </div>

    {{-- Table --}}
    <div class="table-card">
        <div class="table-card__head">
            <div style="display:flex; align-items:center; gap:0.6rem;">
                <span class="table-card__title">Shipments</span>
                <span class="table-card__count-badge">{{ $shipments->total() }} total</span>
            </div>
        </div>

        <div class="table-scroll">
            <table class="dash-table">
                <thead>
                    <tr>
                        <th>Tracking #</th>
                        <th>Receiver</th>
                        <th class="col-route">Route</th>
                        <th class="col-weight">Weight</th>
                        <th>Amount</th>
                        <th class="col-payment">Payment</th>
                        <th>Status</th>
                        <th></th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($shipments as $s)
                    <tr>
                        <td><span class="cell-mono">{{ $s->consignment_no }}</span></td>
                        <td>
                            <div class="cell-name">{{ $s->receiver?->name }}</div>
                            <div class="cell-sub">{{ $s->receiver?->phone }}</div>
                        </td>
                        <td class="col-route">
                            <div class="cell-route">
                                {{ $s->origin_city }}
                                <svg viewBox="0 0 24 24"><line x1="5" y1="12" x2="19" y2="12"/><polyline points="12 5 19 12 12 19"/></svg>
                                {{ $s->destination_city }}
                            </div>
                        </td>
                        <td class="col-weight"><span class="cell-mono">{{ $s->weight }} {{ $s->weight_unit ?? 'kg' }}</span></td>
                        <td><span class="cell-mono">Rs {{ number_format($s->charges) }}</span></td>
                        <td class="col-payment">
                            <span class="badge" style="{{ $s->payment_type === 'cod' ? 'background:#fef9ec;color:#b45309;border-color:#fde68a;' : 'background:#edfaf3;color:#166534;border-color:#bbf7d0;' }}">
                                {{ strtoupper($s->payment_type) }}
                            </span>
                        </td>
                        <td>
                            <span class="badge badge-{{ $s->status }}">
                                {{ ucfirst(str_replace('_', ' ', $s->status)) }}
                            </span>
                        </td>
                        <td>
                            <div class="row-actions">
                                <a href="{{ route('agent.shipments.show', $s) }}" class="btn-row">
                                    <svg viewBox="0 0 24 24"><path d="M1 12s4-8 11-8 11 8 11 8-4 8-11 8-11-8-11-8z"/><circle cx="12" cy="12" r="3"/></svg>
                                    View
                                </a>
                                <a href="{{ route('agent.shipments.edit', $s) }}" class="btn-row">
                                    <svg viewBox="0 0 24 24"><path d="M11 4H4a2 2 0 0 0-2 2v14a2 2 0 0 0 2 2h14a2 2 0 0 0 2-2v-7"/><path d="M18.5 2.5a2.121 2.121 0 0 1 3 3L12 15l-4 1 1-4 9.5-9.5z"/></svg>
                                    Edit
                                </a>
                                <a href="{{ route('agent.shipments.print', $s) }}" class="btn-row" target="_blank">
                                    <svg viewBox="0 0 24 24"><polyline points="6 9 6 2 18 2 18 9"/><path d="M6 18H4a2 2 0 0 1-2-2v-5a2 2 0 0 1 2-2h16a2 2 0 0 1 2 2v5a2 2 0 0 1-2 2h-2"/><rect x="6" y="14" width="12" height="8"/></svg>
                                    Print
                                </a>
                            </div>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="8">
                            <div class="empty-state">
                                <div class="empty-state__icon">
                                    <svg viewBox="0 0 24 24"><path d="M21 10V8a2 2 0 0 0-2-2H5a2 2 0 0 0-2 2v10a2 2 0 0 0 2 2h14"/><polyline points="16 2 16 8 22 8"/><line x1="9" y1="15" x2="15" y2="15"/></svg>
                                </div>
                                <p>No shipments found{{ request('search') || request('status') ? ' for your current filters' : '' }}</p>
                            </div>
                        </td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        @if($shipments->total() > 0)
        <div class="table-card__foot">
            <span class="table-card__foot-count">
                Showing {{ $shipments->firstItem() }}–{{ $shipments->lastItem() }} of {{ $shipments->total() }}
            </span>
            <div class="pagination">
                @if($shipments->onFirstPage())
                    <span class="disabled">&larr;</span>
                @else
                    <a href="{{ $shipments->previousPageUrl() }}">&larr;</a>
                @endif
                @foreach($shipments->getUrlRange(1, $shipments->lastPage()) as $page => $url)
                    @if($page == $shipments->currentPage())
                        <span class="active">{{ $page }}</span>
                    @else
                        <a href="{{ $url }}">{{ $page }}</a>
                    @endif
                @endforeach
                @if($shipments->hasMorePages())
                    <a href="{{ $shipments->nextPageUrl() }}">&rarr;</a>
                @else
                    <span class="disabled">&rarr;</span>
                @endif
            </div>
        </div>
        @endif
    </div>

</div>
@endsection