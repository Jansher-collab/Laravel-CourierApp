@extends('layouts.admin')
@section('title', 'Shipments')

@section('content')

<style>
    .page-wrap {
        font-family: var(--font);
        padding: 2.25rem 2.5rem 4rem;
        min-height: 100vh;
    }

    .pg-header {
        display: flex;
        align-items: center;
        justify-content: space-between;
        margin-bottom: 1.75rem;
        flex-wrap: wrap;
        gap: 0.75rem;
        animation: fadeUp 0.4s ease both;
    }

    .pg-header__left h1 {
        font-size: 1.6rem;
        font-weight: 600;
        letter-spacing: -0.035em;
        color: var(--text-primary);
        line-height: 1.15;
    }

    .pg-header__left p {
        margin-top: 0.3rem;
        font-size: 0.875rem;
        color: var(--text-secondary);
    }

    /* ─── Filter Card ─── */
    .filter-card {
        background: var(--card-bg);
        border: 1px solid var(--border);
        border-radius: var(--radius-lg);
        padding: 1.25rem 1.5rem;
        margin-bottom: 1.25rem;
        box-shadow: var(--shadow-sm);
        animation: fadeUp 0.4s ease 0.05s both;
    }

    .filter-grid {
        display: grid;
        grid-template-columns: 2fr 1fr 1fr 1fr 1fr auto;
        gap: 0.85rem;
        align-items: end;
    }

    .filter-field label {
        font-size: 0.7rem;
        font-weight: 600;
        color: var(--text-muted);
        text-transform: uppercase;
        letter-spacing: 0.07em;
        display: block;
        margin-bottom: 0.4rem;
    }

    .filter-field input,
    .filter-field select {
        padding: 0.58rem 0.85rem;
        border: 1px solid var(--border);
        border-radius: var(--radius-sm);
        font-size: 0.845rem;
        font-family: var(--font);
        width: 100%;
        background: var(--muted-bg);
        color: var(--text-primary);
        transition: border-color 0.15s, box-shadow 0.15s, background 0.15s;
        outline: none;
        -webkit-appearance: none;
        appearance: none;
    }

    .filter-field input:focus,
    .filter-field select:focus {
        border-color: var(--border-strong);
        background: var(--card-bg);
        box-shadow: 0 0 0 3px rgba(0,0,0,0.05);
    }

    .filter-field .select-wrap {
        position: relative;
    }

    .filter-field .select-wrap::after {
        content: '';
        position: absolute;
        right: 0.75rem;
        top: 50%;
        transform: translateY(-50%);
        width: 0; height: 0;
        border-left: 4px solid transparent;
        border-right: 4px solid transparent;
        border-top: 5px solid var(--text-muted);
        pointer-events: none;
    }

    .filter-actions {
        display: flex;
        gap: 0.5rem;
        align-items: flex-end;
        padding-bottom: 1px;
    }

    /* ─── Table Card ─── */
    .table-card {
        background: var(--card-bg);
        border: 1px solid var(--border);
        border-radius: var(--radius-lg);
        overflow: hidden;
        box-shadow: var(--shadow-sm);
        animation: fadeUp 0.4s ease 0.1s both;
    }

    .table-card__head {
        display: flex;
        align-items: center;
        justify-content: space-between;
        padding: 1.15rem 1.6rem;
        border-bottom: 1px solid var(--border);
        flex-wrap: wrap;
        gap: 0.5rem;
    }

    .table-card__title {
        font-size: 0.9rem;
        font-weight: 600;
        color: var(--text-primary);
        letter-spacing: -0.02em;
    }

    .table-card__count {
        font-size: 0.775rem;
        color: var(--text-muted);
        font-family: var(--font-mono);
        background: var(--muted-bg);
        border: 1px solid var(--border);
        padding: 0.25rem 0.7rem;
        border-radius: 999px;
    }

    .table-scroll {
        overflow-x: auto;
        -webkit-overflow-scrolling: touch;
    }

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
        padding: 0.7rem 1.25rem;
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
        padding: 0.9rem 1.25rem;
        vertical-align: middle;
        color: var(--text-secondary);
    }

    .cell-consignment {
        font-family: var(--font-mono);
        font-size: 0.8rem;
        font-weight: 500;
        color: var(--text-primary);
        white-space: nowrap;
    }

    .cell-name {
        font-size: 0.845rem;
        font-weight: 500;
        color: var(--text-primary);
    }

    .cell-sub {
        font-size: 0.74rem;
        color: var(--text-muted);
        font-family: var(--font-mono);
        margin-top: 2px;
    }

    .cell-route {
        display: inline-flex;
        align-items: center;
        gap: 0.4rem;
        white-space: nowrap;
        font-size: 0.82rem;
        color: var(--text-secondary);
    }

    .cell-route svg {
        width: 11px; height: 11px;
        stroke: var(--text-muted); fill: none;
        stroke-width: 2; stroke-linecap: round; stroke-linejoin: round;
        flex-shrink: 0;
    }

    .cell-amount {
        font-family: var(--font-mono);
        font-size: 0.82rem;
        color: var(--text-primary);
        font-weight: 500;
        white-space: nowrap;
    }

    .cell-type {
        font-size: 0.78rem;
        color: var(--text-secondary);
        background: var(--muted-bg);
        border: 1px solid var(--border);
        padding: 0.2rem 0.6rem;
        border-radius: 999px;
        white-space: nowrap;
        display: inline-block;
    }

    .cell-date {
        font-size: 0.78rem;
        color: var(--text-muted);
        font-family: var(--font-mono);
        white-space: nowrap;
    }

    /* ─── Row actions ─── */
    .row-actions {
        display: flex;
        align-items: center;
        gap: 0.35rem;
        flex-wrap: nowrap;
    }

    .btn-row {
        display: inline-flex;
        align-items: center;
        gap: 0.3rem;
        font-size: 0.75rem;
        font-weight: 500;
        padding: 0.35rem 0.75rem;
        border-radius: var(--radius-sm);
        text-decoration: none;
        border: 1px solid transparent;
        cursor: pointer;
        font-family: var(--font);
        transition: all 0.15s ease;
        white-space: nowrap;
        line-height: 1;
    }

    .btn-row svg {
        width: 11px; height: 11px;
        stroke: currentColor; fill: none;
        stroke-width: 2; stroke-linecap: round; stroke-linejoin: round;
    }

    .btn-row:active { transform: scale(0.97); }

    .btn-row--view {
        background: var(--muted-bg);
        color: var(--text-secondary);
        border-color: var(--border);
    }
    .btn-row--view:hover {
        background: var(--text-primary);
        color: #fff;
        border-color: var(--text-primary);
    }

    .btn-row--edit {
        background: #fef9ec;
        color: #b45309;
        border-color: #fde68a;
    }
    .btn-row--edit:hover {
        background: #fef3c7;
        border-color: #fcd34d;
    }

    .btn-row--print {
        background: var(--muted-bg);
        color: var(--text-secondary);
        border-color: var(--border);
    }
    .btn-row--print:hover {
        background: #f0f9ff;
        color: #0369a1;
        border-color: #bae6fd;
    }

    .btn-row--delete {
        background: #fef2f2;
        color: #b91c1c;
        border-color: #fecaca;
    }
    .btn-row--delete:hover {
        background: #fee2e2;
        border-color: #fca5a5;
    }

    /* ─── Empty state ─── */
    .empty-state {
        padding: 4rem 2rem;
        text-align: center;
    }

    .empty-state__icon {
        width: 44px; height: 44px;
        border: 1px solid var(--border);
        border-radius: var(--radius-md);
        display: flex; align-items: center; justify-content: center;
        margin: 0 auto 0.9rem;
        background: var(--muted-bg);
    }

    .empty-state__icon svg {
        width: 20px; height: 20px;
        stroke: var(--text-muted); fill: none;
        stroke-width: 1.6; stroke-linecap: round; stroke-linejoin: round;
    }

    .empty-state p {
        font-size: 0.875rem;
        color: var(--text-muted);
    }

    /* ─── Pagination ─── */
    .pagination-wrap {
        padding: 1rem 1.6rem;
        border-top: 1px solid var(--border);
        background: var(--muted-bg);
        display: flex;
        align-items: center;
        justify-content: flex-end;
    }

    .pagination-wrap nav { display: flex; align-items: center; gap: 0.25rem; }

    .pagination-wrap .pagination {
        display: flex; align-items: center; gap: 0.25rem;
        list-style: none; padding: 0; margin: 0;
    }

    .pagination-wrap .page-item .page-link,
    .pagination-wrap [aria-label] {
        display: inline-flex; align-items: center; justify-content: center;
        min-width: 32px; height: 32px;
        padding: 0 0.6rem;
        border: 1px solid var(--border);
        border-radius: var(--radius-sm);
        font-size: 0.8rem;
        font-family: var(--font);
        color: var(--text-secondary);
        background: var(--card-bg);
        text-decoration: none;
        transition: all 0.15s;
    }

    .pagination-wrap .page-item.active .page-link,
    .pagination-wrap [aria-current="page"] span {
        background: var(--text-primary);
        color: #fff;
        border-color: var(--text-primary);
        font-weight: 600;
    }

    .pagination-wrap .page-item .page-link:hover {
        background: var(--muted-bg);
        border-color: var(--border-strong);
        color: var(--text-primary);
    }

    .pagination-wrap .page-item.disabled .page-link {
        opacity: 0.4;
        cursor: not-allowed;
    }

    /* ─── Responsive ─── */
    @media (max-width: 1100px) {
        .page-wrap { padding: 2rem 2rem 4rem; }
        .filter-grid { grid-template-columns: 1fr 1fr 1fr; }
        .filter-actions { grid-column: span 3; justify-content: flex-start; }
    }

    @media (max-width: 768px) {
        .page-wrap { padding: 1.5rem 1.25rem 3rem; }
        .filter-grid { grid-template-columns: 1fr 1fr; }
        .filter-actions { grid-column: span 2; }
        .dash-table thead th,
        .dash-table td { padding: 0.8rem 1rem; }
        .col-type, .col-agent { display: none; }
    }

    @media (max-width: 540px) {
        .page-wrap { padding: 1.25rem 1rem 3rem; }
        .filter-grid { grid-template-columns: 1fr; }
        .filter-actions { grid-column: span 1; }
        .col-date { display: none; }
        .pg-header__left h1 { font-size: 1.35rem; }
    }
</style>

<div class="page-wrap">

    {{-- ── Page Header ── --}}
    <div class="pg-header">
        <div class="pg-header__left">
            <h1>Shipments</h1>
            <p>Manage and track all courier shipments</p>
        </div>
        <a href="{{ route('admin.shipments.create') }}" class="btn btn-primary">
            <svg width="13" height="13" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round"><line x1="12" y1="5" x2="12" y2="19"/><line x1="5" y1="12" x2="19" y2="12"/></svg>
            New Shipment
        </a>
    </div>

    {{-- ── Filters ── --}}
    <div class="filter-card">
        <form method="GET" action="{{ route('admin.shipments.index') }}">
            <div class="filter-grid">

                <div class="filter-field">
                    <label>Search</label>
                    <input type="text" name="search" value="{{ request('search') }}" placeholder="Consignment / Name / Phone">
                </div>

                <div class="filter-field">
                    <label>Status</label>
                    <div class="select-wrap">
                        <select name="status">
                            <option value="">All Status</option>
                            @foreach(['booked','in_transit','out_for_delivery','delivered','returned','cancelled'] as $st)
                                <option value="{{ $st }}" {{ request('status') == $st ? 'selected' : '' }}>
                                    {{ ucfirst(str_replace('_', ' ', $st)) }}
                                </option>
                            @endforeach
                        </select>
                    </div>
                </div>

                <div class="filter-field">
                    <label>Agent</label>
                    <div class="select-wrap">
                        <select name="agent_id">
                            <option value="">All Agents</option>
                            @foreach($agents as $agent)
                                <option value="{{ $agent->id }}" {{ request('agent_id') == $agent->id ? 'selected' : '' }}>
                                    {{ $agent->branch_name }}
                                </option>
                            @endforeach
                        </select>
                    </div>
                </div>

                <div class="filter-field">
                    <label>From Date</label>
                    <input type="date" name="from" value="{{ request('from') }}">
                </div>

                <div class="filter-field">
                    <label>To Date</label>
                    <input type="date" name="to" value="{{ request('to') }}">
                </div>

                <div class="filter-actions">
                    <button type="submit" class="btn btn-primary">
                        <svg width="13" height="13" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round"><circle cx="11" cy="11" r="8"/><line x1="21" y1="21" x2="16.65" y2="16.65"/></svg>
                        Filter
                    </button>
                    <a href="{{ route('admin.shipments.index') }}" class="btn btn-secondary">Reset</a>
                </div>

            </div>
        </form>
    </div>

    {{-- ── Table ── --}}
    <div class="table-card">
        <div class="table-card__head">
            <span class="table-card__title">All Shipments</span>
            <span class="table-card__count">{{ $shipments->total() }} records</span>
        </div>

        <div class="table-scroll">
            <table class="dash-table">
                <thead>
                    <tr>
                        <th>Consignment</th>
                        <th>Sender</th>
                        <th>Receiver</th>
                        <th>Route</th>
                        <th class="col-type">Type</th>
                        <th>Charges</th>
                        <th>Status</th>
                        <th class="col-agent">Agent</th>
                        <th class="col-date">Date</th>
                        <th></th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($shipments as $s)
                    <tr>
                        <td><span class="cell-consignment">{{ $s->consignment_no }}</span></td>
                        <td>
                            <div class="cell-name">{{ $s->sender?->name }}</div>
                            <div class="cell-sub">{{ $s->sender?->phone }}</div>
                        </td>
                        <td>
                            <div class="cell-name">{{ $s->receiver?->name }}</div>
                            <div class="cell-sub">{{ $s->receiver?->phone }}</div>
                        </td>
                        <td>
                            <div class="cell-route">
                                {{ $s->origin_city }}
                                <svg viewBox="0 0 24 24"><line x1="5" y1="12" x2="19" y2="12"/><polyline points="12 5 19 12 12 19"/></svg>
                                {{ $s->destination_city }}
                            </div>
                        </td>
                        <td class="col-type">
                            <span class="cell-type">{{ ucfirst($s->shipment_type) }}</span>
                        </td>
                        <td>
                            <span class="cell-amount">Rs. {{ number_format($s->charges, 2) }}</span>
                        </td>
                        <td>
                            <span class="badge badge-{{ $s->status }}">
                                {{ ucfirst(str_replace('_', ' ', $s->status)) }}
                            </span>
                        </td>
                        <td class="col-agent" style="font-size:0.82rem; color:var(--text-secondary);">
                            {{ $s->agent?->branch_name ?? '—' }}
                        </td>
                        <td class="col-date">
                            <span class="cell-date">{{ $s->created_at->format('d M Y') }}</span>
                        </td>
                        <td>
                            <div class="row-actions">
                                <a href="{{ route('admin.shipments.show', $s) }}" class="btn-row btn-row--view">
                                    <svg viewBox="0 0 24 24"><path d="M1 12s4-8 11-8 11 8 11 8-4 8-11 8-11-8-11-8z"/><circle cx="12" cy="12" r="3"/></svg>
                                    View
                                </a>
                                <a href="{{ route('admin.shipments.edit', $s) }}" class="btn-row btn-row--edit">
                                    <svg viewBox="0 0 24 24"><path d="M11 4H4a2 2 0 0 0-2 2v14a2 2 0 0 0 2 2h14a2 2 0 0 0 2-2v-7"/><path d="M18.5 2.5a2.121 2.121 0 0 1 3 3L12 15l-4 1 1-4 9.5-9.5z"/></svg>
                                    Edit
                                </a>
                                <a href="{{ route('admin.shipments.print', $s) }}" class="btn-row btn-row--print" target="_blank">
                                    <svg viewBox="0 0 24 24"><polyline points="6 9 6 2 18 2 18 9"/><path d="M6 18H4a2 2 0 0 1-2-2v-5a2 2 0 0 1 2-2h16a2 2 0 0 1 2 2v5a2 2 0 0 1-2 2h-2"/><rect x="6" y="14" width="12" height="8"/></svg>
                                    Print
                                </a>
                                <form method="POST" action="{{ route('admin.shipments.destroy', $s) }}" style="display:inline;" onsubmit="return confirm('Delete this shipment?')">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="btn-row btn-row--delete">
                                        <svg viewBox="0 0 24 24"><polyline points="3 6 5 6 21 6"/><path d="M19 6l-1 14a2 2 0 0 1-2 2H8a2 2 0 0 1-2-2L5 6"/><path d="M10 11v6"/><path d="M14 11v6"/><path d="M9 6V4a1 1 0 0 1 1-1h4a1 1 0 0 1 1 1v2"/></svg>
                                        Delete
                                    </button>
                                </form>
                            </div>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="10">
                            <div class="empty-state">
                                <div class="empty-state__icon">
                                    <svg viewBox="0 0 24 24"><path d="M21 10V8a2 2 0 0 0-2-2H5a2 2 0 0 0-2 2v10a2 2 0 0 0 2 2h14a2 2 0 0 0 2-2v-2"/><polyline points="7 8 12 13 17 8"/><line x1="12" y1="13" x2="12" y2="21"/></svg>
                                </div>
                                <p>No shipments found</p>
                            </div>
                        </td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        {{-- Pagination --}}
        @if($shipments->hasPages())
        <div class="pagination-wrap">
            {{ $shipments->appends(request()->query())->links() }}
        </div>
        @endif

    </div>

</div>

@endsection