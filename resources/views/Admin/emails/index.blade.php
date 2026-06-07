@extends('layouts.admin')
@section('title', 'SMS Logs')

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

    /* ─── Header ─── */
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
    }

    .dash-pill {
        display: inline-flex;
        align-items: center;
        gap: 0.45rem;
        font-size: 0.78rem;
        color: var(--text-muted);
        background: var(--card-bg);
        border: 1px solid var(--border);
        padding: 0.45rem 1rem;
        border-radius: 999px;
        font-family: var(--font-mono);
        letter-spacing: 0.01em;
        white-space: nowrap;
        box-shadow: var(--shadow-sm);
    }

    .dash-pill svg {
        width: 13px; height: 13px;
        stroke: var(--text-muted); fill: none;
        stroke-width: 1.8; stroke-linecap: round; stroke-linejoin: round;
    }

    /* ─── Stat Cards ─── */
    .stats-grid {
        display: grid;
        grid-template-columns: repeat(auto-fill, minmax(165px, 1fr));
        gap: 0.875rem;
        margin-bottom: 1.75rem;
    }

    .stat-card {
        background: var(--card-bg);
        border: 1px solid var(--border);
        border-radius: var(--radius-lg);
        padding: 1.3rem 1.4rem 1.2rem;
        position: relative;
        overflow: hidden;
        cursor: default;
        transition: transform 0.22s ease, box-shadow 0.22s ease;
        box-shadow: var(--shadow-sm);
        animation: fadeUp 0.5s ease both;
    }

    .stat-card:hover {
        transform: translateY(-3px);
        box-shadow: var(--shadow-md);
    }

    .stat-card::after {
        content: '';
        position: absolute;
        inset: 0 0 auto 0;
        height: 2.5px;
        background: var(--accent, #d0cfc9);
        border-radius: var(--radius-lg) var(--radius-lg) 0 0;
    }

    .stat-card:nth-child(1) { animation-delay: 0.04s; }
    .stat-card:nth-child(2) { animation-delay: 0.08s; }
    .stat-card:nth-child(3) { animation-delay: 0.12s; }

    .stat-card__icon {
        width: 32px; height: 32px;
        border-radius: var(--radius-sm);
        background: var(--icon-bg, #f0efe9);
        display: flex; align-items: center; justify-content: center;
        margin-bottom: 1rem;
    }

    .stat-card__icon svg {
        width: 15px; height: 15px;
        stroke: var(--icon-clr, #888);
        fill: none; stroke-width: 1.9;
        stroke-linecap: round; stroke-linejoin: round;
    }

    .stat-card__number {
        font-family: var(--font-mono);
        font-size: 2rem;
        font-weight: 500;
        letter-spacing: -0.04em;
        color: var(--text-primary);
        line-height: 1;
    }

    .stat-card__label {
        margin-top: 0.4rem;
        font-size: 0.71rem;
        color: var(--text-muted);
        font-weight: 500;
        text-transform: uppercase;
        letter-spacing: 0.07em;
    }

    /* ─── Filter Card ─── */
    .filter-card {
        background: var(--card-bg);
        border: 1px solid var(--border);
        border-radius: var(--radius-lg);
        padding: 1.25rem 1.5rem;
        margin-bottom: 1.5rem;
        box-shadow: var(--shadow-sm);
        animation: fadeUp 0.45s ease 0.12s both;
    }

    .filter-card__label {
        font-size: 0.72rem;
        font-weight: 600;
        color: var(--text-muted);
        text-transform: uppercase;
        letter-spacing: 0.08em;
        margin-bottom: 0.875rem;
        display: flex;
        align-items: center;
        gap: 0.4rem;
    }

    .filter-card__label svg {
        width: 12px; height: 12px;
        stroke: var(--text-muted); fill: none;
        stroke-width: 2; stroke-linecap: round; stroke-linejoin: round;
    }

    .filter-row {
        display: flex;
        gap: 0.75rem;
        align-items: flex-end;
        flex-wrap: wrap;
    }

    .filter-field {
        display: flex;
        flex-direction: column;
        gap: 0.35rem;
        flex: 1;
        min-width: 150px;
    }

    .filter-field label {
        font-size: 0.72rem;
        font-weight: 600;
        color: var(--text-secondary);
        text-transform: uppercase;
        letter-spacing: 0.07em;
    }

    .filter-field input,
    .filter-field select {
        padding: 0.55rem 0.9rem;
        border: 1px solid var(--border);
        border-radius: var(--radius-md);
        background: var(--muted-bg);
        font-family: var(--font);
        font-size: 0.835rem;
        color: var(--text-primary);
        outline: none;
        transition: border-color 0.15s, box-shadow 0.15s, background 0.15s;
        -webkit-appearance: none;
    }

    .filter-field input:focus,
    .filter-field select:focus {
        border-color: var(--border-strong);
        background: var(--card-bg);
        box-shadow: 0 0 0 3px rgba(0,0,0,0.05);
    }

    .filter-field input::placeholder { color: var(--text-muted); }

    .filter-field--search { max-width: 300px; }

    .search-wrap {
        position: relative;
    }

    .search-wrap svg {
        position: absolute;
        left: 0.8rem;
        top: 50%;
        transform: translateY(-50%);
        width: 13px; height: 13px;
        stroke: var(--text-muted); fill: none;
        stroke-width: 2; stroke-linecap: round; stroke-linejoin: round;
        pointer-events: none;
    }

    .search-wrap input {
        padding-left: 2.2rem !important;
    }

    .filter-actions {
        display: flex;
        gap: 0.5rem;
        align-items: center;
        padding-bottom: 1px;
    }

    /* ─── Buttons ─── */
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

    .btn--primary {
        background: var(--text-primary);
        color: #fff;
        border-color: var(--text-primary);
    }
    .btn--primary:hover { background: #2a2a28; }

    .btn--ghost {
        background: var(--card-bg);
        color: var(--text-secondary);
        border-color: var(--border);
        box-shadow: var(--shadow-sm);
    }
    .btn--ghost:hover {
        background: var(--muted-bg);
        border-color: var(--border-strong);
        color: var(--text-primary);
    }

    /* ─── Table Card ─── */
    .table-card {
        background: var(--card-bg);
        border: 1px solid var(--border);
        border-radius: var(--radius-lg);
        overflow: hidden;
        box-shadow: var(--shadow-sm);
        animation: fadeUp 0.5s ease 0.2s both;
    }

    .table-card__head {
        display: flex;
        align-items: center;
        justify-content: space-between;
        padding: 1.3rem 1.6rem 1.15rem;
        border-bottom: 1px solid var(--border);
        gap: 1rem;
        flex-wrap: wrap;
    }

    .table-card__title {
        font-size: 0.95rem;
        font-weight: 600;
        letter-spacing: -0.02em;
    }

    .table-scroll { overflow-x: auto; -webkit-overflow-scrolling: touch; }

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

    /* ─── Cell Styles ─── */
    .cell-consignment {
        font-family: var(--font-mono);
        font-size: 0.8rem;
        font-weight: 500;
        color: var(--text-primary);
        text-decoration: none;
        white-space: nowrap;
        display: inline-flex;
        align-items: center;
        gap: 0.3rem;
        transition: color 0.14s;
    }

    .cell-consignment:hover { color: #3b5bdb; }

    .cell-consignment svg {
        width: 10px; height: 10px;
        stroke: currentColor; fill: none;
        stroke-width: 2.2; stroke-linecap: round; stroke-linejoin: round;
        opacity: 0.6;
    }

    .cell-dash { color: var(--text-muted); font-family: var(--font-mono); font-size: 0.8rem; }

    .cell-recipient { font-weight: 500; font-size: 0.845rem; color: var(--text-primary); }
    .cell-sub { font-size: 0.74rem; color: var(--text-muted); font-family: var(--font-mono); margin-top: 2px; }

    .cell-mono {
        font-family: var(--font-mono);
        font-size: 0.8rem;
        color: var(--text-secondary);
        white-space: nowrap;
    }

    /* ─── Type chip ─── */
    .type-chip {
        display: inline-flex;
        align-items: center;
        gap: 0.3rem;
        padding: 0.22rem 0.65rem;
        border-radius: var(--radius-sm);
        font-size: 0.7rem;
        font-weight: 600;
        letter-spacing: 0.04em;
        background: var(--muted-bg);
        color: var(--text-secondary);
        border: 1px solid var(--border);
        white-space: nowrap;
        text-transform: uppercase;
    }

    /* ─── Message preview ─── */
    .cell-message {
        font-size: 0.8rem;
        color: var(--text-secondary);
        max-width: 240px;
        line-height: 1.45;
        white-space: nowrap;
        overflow: hidden;
        text-overflow: ellipsis;
    }

    /* ─── Status badges ─── */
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

    .badge-sent   { background: #edfaf3; color: #166534; border-color: #bbf7d0; }
    .badge-failed { background: #fef2f2; color: #b91c1c; border-color: #fecaca; }

    .cell-date { font-size: 0.78rem; color: var(--text-muted); font-family: var(--font-mono); white-space: nowrap; }

    /* ─── Empty state ─── */
    .empty-state { padding: 3.5rem 2rem; text-align: center; }

    .empty-state__icon {
        width: 42px; height: 42px;
        border: 1px solid var(--border);
        border-radius: var(--radius-md);
        display: flex; align-items: center; justify-content: center;
        margin: 0 auto 0.9rem;
        background: var(--muted-bg);
    }

    .empty-state__icon svg {
        width: 18px; height: 18px;
        stroke: var(--text-muted); fill: none;
        stroke-width: 1.6; stroke-linecap: round; stroke-linejoin: round;
    }

    .empty-state p { font-size: 0.875rem; color: var(--text-muted); }

    /* ─── Table footer / Pagination ─── */
    .table-card__foot {
        padding: 0.95rem 1.6rem;
        border-top: 1px solid var(--border);
        background: var(--muted-bg);
        display: flex;
        align-items: center;
        justify-content: space-between;
        flex-wrap: wrap;
        gap: 0.5rem;
    }

    .table-card__count {
        font-size: 0.775rem;
        color: var(--text-muted);
        font-family: var(--font-mono);
    }

    .pagination { display: flex; align-items: center; gap: 0.3rem; }

    .page-btn {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        width: 30px; height: 30px;
        border-radius: var(--radius-sm);
        font-size: 0.78rem;
        font-weight: 500;
        font-family: var(--font-mono);
        background: var(--card-bg);
        color: var(--text-secondary);
        border: 1px solid var(--border);
        text-decoration: none;
        transition: all 0.15s;
    }

    .page-btn:hover, .page-btn--active {
        background: var(--text-primary);
        color: #fff;
        border-color: var(--text-primary);
    }

    .page-btn svg {
        width: 12px; height: 12px;
        stroke: currentColor; fill: none;
        stroke-width: 2.2; stroke-linecap: round; stroke-linejoin: round;
    }

    /* ─── Keyframes ─── */
    @keyframes fadeUp {
        from { opacity: 0; transform: translateY(12px); }
        to   { opacity: 1; transform: translateY(0); }
    }

    /* ─── Responsive ─── */
    @media (max-width: 1100px) { .page { padding: 2rem 2rem 4rem; } }
    @media (max-width: 768px) {
        .page { padding: 1.5rem 1.25rem 3rem; }
        .dash-table thead th, .dash-table td { padding: 0.85rem 1rem; }
        .col-message, .col-date { display: none; }
        .filter-field { min-width: 120px; }
    }
    @media (max-width: 540px) {
        .page { padding: 1.25rem 1rem 3rem; }
        .col-type { display: none; }
        .stats-grid { grid-template-columns: repeat(3, 1fr); }
        .stat-card__number { font-size: 1.5rem; }
    }
</style>

<div class="page">

    {{-- ── Header ── --}}
    <div class="page-header">
        <div>
            <h1 class="page-header__title">SMS &amp; Notification Logs</h1>
            <p class="page-header__sub">All outbound messages and delivery statuses</p>
        </div>
        <div class="dash-pill">
            <svg viewBox="0 0 24 24"><path d="M21 15a2 2 0 0 1-2 2H7l-4 4V5a2 2 0 0 1 2-2h14a2 2 0 0 1 2 2z"/></svg>
            <span id="live-date"></span>
        </div>
    </div>

    {{-- ── Stat Cards ── --}}
    <div class="stats-grid">

        <div class="stat-card" style="--accent:#888884;">
            <div class="stat-card__icon" style="--icon-bg:#f0efe9;--icon-clr:#6b6a65;">
                <svg viewBox="0 0 24 24"><path d="M21 15a2 2 0 0 1-2 2H7l-4 4V5a2 2 0 0 1 2-2h14a2 2 0 0 1 2 2z"/></svg>
            </div>
            <div class="stat-card__number" data-target="{{ $stats['total'] }}">0</div>
            <div class="stat-card__label">Total Sent</div>
        </div>

        <div class="stat-card" style="--accent:#16a34a;">
            <div class="stat-card__icon" style="--icon-bg:#edfaf3;--icon-clr:#166534;">
                <svg viewBox="0 0 24 24"><polyline points="20 6 9 17 4 12"/></svg>
            </div>
            <div class="stat-card__number" data-target="{{ $stats['sent'] }}">0</div>
            <div class="stat-card__label">Successful</div>
        </div>

        <div class="stat-card" style="--accent:#dc2626;">
            <div class="stat-card__icon" style="--icon-bg:#fef2f2;--icon-clr:#b91c1c;">
                <svg viewBox="0 0 24 24"><circle cx="12" cy="12" r="10"/><line x1="15" y1="9" x2="9" y2="15"/><line x1="9" y1="9" x2="15" y2="15"/></svg>
            </div>
            <div class="stat-card__number" data-target="{{ $stats['failed'] }}">0</div>
            <div class="stat-card__label">Failed</div>
        </div>

    </div>

    {{-- ── Filters ── --}}
    <div class="filter-card">
        <div class="filter-card__label">
            <svg viewBox="0 0 24 24"><polygon points="22 3 2 3 10 12.46 10 19 14 21 14 12.46 22 3"/></svg>
            Filter Logs
        </div>
        <form method="GET" action="{{ route('admin.emails.index') }}">
            <div class="filter-row">

                <div class="filter-field filter-field--search">
                    <label>Search</label>
                    <div class="search-wrap">
                        <svg viewBox="0 0 24 24"><circle cx="11" cy="11" r="8"/><line x1="21" y1="21" x2="16.65" y2="16.65"/></svg>
                        <input
                            type="text"
                            name="search"
                            value="{{ request('search') }}"
                            placeholder="Phone / Name / Consignment"
                        >
                    </div>
                </div>

                <div class="filter-field" style="max-width:140px;">
                    <label>Status</label>
                    <select name="status">
                        <option value="">All Statuses</option>
                        <option value="sent"   {{ request('status') === 'sent'   ? 'selected' : '' }}>Sent</option>
                        <option value="failed" {{ request('status') === 'failed' ? 'selected' : '' }}>Failed</option>
                    </select>
                </div>

                <div class="filter-field" style="max-width:160px;">
                    <label>From Date</label>
                    <input type="date" name="date_from" value="{{ request('date_from') }}">
                </div>

                <div class="filter-field" style="max-width:160px;">
                    <label>To Date</label>
                    <input type="date" name="date_to" value="{{ request('date_to') }}">
                </div>

                <div class="filter-actions">
                    <button type="submit" class="action-btn btn--primary">
                        <svg viewBox="0 0 24 24"><circle cx="11" cy="11" r="8"/><line x1="21" y1="21" x2="16.65" y2="16.65"/></svg>
                        Filter
                    </button>
                    <a href="{{ route('admin.emails.index') }}" class="action-btn btn--ghost">
                        <svg viewBox="0 0 24 24"><polyline points="1 4 1 10 7 10"/><path d="M3.51 15a9 9 0 1 0 .49-3.51"/></svg>
                        Reset
                    </a>
                </div>

            </div>
        </form>
    </div>

    {{-- ── Logs Table ── --}}
    <div class="table-card">

        <div class="table-card__head">
            <div class="table-card__title">Log Entries</div>
            <span style="font-size:0.78rem;color:var(--text-muted);font-family:var(--font-mono);">
                {{ $logs->total() }} records
            </span>
        </div>

        <div class="table-scroll">
            <table class="dash-table">
                <thead>
                    <tr>
                        <th>Shipment</th>
                        <th>Recipient</th>
                        <th>Phone</th>
                        <th class="col-type">Type</th>
                        <th class="col-message">Message</th>
                        <th>Status</th>
                        <th class="col-date">Sent At</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($logs as $log)
                    <tr>
                        <td>
                            @if($log->shipment)
                                <a href="{{ route('admin.shipments.show', $log->shipment) }}" class="cell-consignment">
                                    {{ $log->shipment->consignment_no }}
                                    <svg viewBox="0 0 24 24"><line x1="7" y1="17" x2="17" y2="7"/><polyline points="7 7 17 7 17 17"/></svg>
                                </a>
                            @else
                                <span class="cell-dash">—</span>
                            @endif
                        </td>
                        <td>
                            <div class="cell-recipient">{{ $log->recipient_name ?? '—' }}</div>
                        </td>
                        <td>
                            <span class="cell-mono">{{ $log->recipient_email }}</span>
                        </td>
                        <td class="col-type">
                            <span class="type-chip">{{ $log->subject }}</span>
                        </td>
                        <td class="col-message">
                            <div class="cell-message" title="{{ $log->message }}">
                                {{ Str::limit($log->message, 80) }}
                            </div>
                        </td>
                        <td>
                            <span class="badge badge-{{ $log->status }}">
                                {{ ucfirst($log->status) }}
                            </span>
                        </td>
                        <td class="col-date">
                            <span class="cell-date">{{ $log->created_at->format('d M Y') }}</span>
                            <div class="cell-sub">{{ $log->created_at->format('H:i') }}</div>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="7">
                            <div class="empty-state">
                                <div class="empty-state__icon">
                                    <svg viewBox="0 0 24 24"><path d="M21 15a2 2 0 0 1-2 2H7l-4 4V5a2 2 0 0 1 2-2h14a2 2 0 0 1 2 2z"/></svg>
                                </div>
                                <p>No log entries found</p>
                            </div>
                        </td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <div class="table-card__foot">
            <span class="table-card__count">
                @if($logs->total())
                    Showing {{ $logs->firstItem() }}–{{ $logs->lastItem() }} of {{ $logs->total() }}
                @else
                    No records
                @endif
            </span>

            @if($logs->hasPages())
            <div class="pagination">
                @if($logs->onFirstPage())
                    <span class="page-btn" style="opacity:0.35;cursor:default;">
                        <svg viewBox="0 0 24 24"><polyline points="15 18 9 12 15 6"/></svg>
                    </span>
                @else
                    <a href="{{ $logs->previousPageUrl() }}" class="page-btn">
                        <svg viewBox="0 0 24 24"><polyline points="15 18 9 12 15 6"/></svg>
                    </a>
                @endif

                @foreach($logs->getUrlRange(1, $logs->lastPage()) as $page => $url)
                    <a href="{{ $url }}" class="page-btn {{ $logs->currentPage() === $page ? 'page-btn--active' : '' }}">
                        {{ $page }}
                    </a>
                @endforeach

                @if($logs->hasMorePages())
                    <a href="{{ $logs->nextPageUrl() }}" class="page-btn">
                        <svg viewBox="0 0 24 24"><polyline points="9 18 15 12 9 6"/></svg>
                    </a>
                @else
                    <span class="page-btn" style="opacity:0.35;cursor:default;">
                        <svg viewBox="0 0 24 24"><polyline points="9 18 15 12 9 6"/></svg>
                    </span>
                @endif
            </div>
            @endif
        </div>

    </div>

</div>

<script>
(function () {

    /* ── Live date ── */
    const dateEl = document.getElementById('live-date');
    if (dateEl) {
        dateEl.textContent = new Date().toLocaleDateString('en-GB', {
            weekday: 'short', day: 'numeric', month: 'short', year: 'numeric'
        });
    }

    /* ── Animated counters ── */
    const counters  = document.querySelectorAll('.stat-card__number[data-target]');
    const DURATION  = 850;
    const easeOut   = t => 1 - Math.pow(1 - t, 3);

    function runCounter(el) {
        const target = parseInt(el.dataset.target, 10);
        if (!target) { el.textContent = '0'; return; }
        const start = performance.now();
        const tick  = now => {
            const p = Math.min((now - start) / DURATION, 1);
            el.textContent = Math.round(easeOut(p) * target).toLocaleString();
            if (p < 1) requestAnimationFrame(tick);
        };
        requestAnimationFrame(tick);
    }

    const io = new IntersectionObserver(entries => {
        entries.forEach(e => {
            if (e.isIntersecting) { runCounter(e.target); io.unobserve(e.target); }
        });
    }, { threshold: 0.25 });

    counters.forEach(el => io.observe(el));

})();
</script>

@endsection