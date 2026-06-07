@extends('layouts.admin')
@section('title', 'Reports')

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
   /* ── Reset layout globals for this page ── */
table { background: transparent; }
th, td { padding: unset; border-bottom: unset; }
th { background: unset; font-size: unset; text-transform: unset; letter-spacing: unset; color: unset; font-weight: unset; border-bottom: unset; }
td { color: unset; }
tbody tr:hover td { background: unset; }
.filter-inline input, .filter-inline select { width: auto; }

    .page {
        font-family: var(--font);
        background: var(--page-bg);
        min-height: 100vh;
        padding: 2.25rem 2.5rem 4rem;
        color: var(--text-primary);
    }

    /* ── Header ── */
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

    /* ── Stat Grid ── */
    .stats-grid {
        display: grid;
        grid-template-columns: repeat(auto-fill, minmax(155px, 1fr));
        gap: 0.875rem;
        margin-bottom: 1.75rem;
        animation: fadeUp 0.45s ease 0.04s both;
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
    }

    .stat-card:hover { transform: translateY(-3px); box-shadow: var(--shadow-md); }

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
    .stat-card:nth-child(4) { animation-delay: 0.16s; }
    .stat-card:nth-child(5) { animation-delay: 0.20s; }
    .stat-card:nth-child(6) { animation-delay: 0.24s; }
    .stat-card:nth-child(7) { animation-delay: 0.28s; }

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
        font-size: 1.75rem;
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

    /* ── Section Card ── */
    .section-card {
        background: var(--card-bg);
        border: 1px solid var(--border);
        border-radius: var(--radius-lg);
        overflow: hidden;
        box-shadow: var(--shadow-sm);
        margin-bottom: 1.25rem;
    }

    .section-card__head {
        display: flex;
        align-items: center;
        gap: 0.65rem;
        padding: 1.1rem 1.5rem;
        border-bottom: 1px solid var(--border);
        background: var(--muted-bg);
        flex-wrap: wrap;
        justify-content: space-between;
    }

    .section-card__head-left { display: flex; align-items: center; gap: 0.65rem; }

    .section-card__icon {
        width: 30px; height: 30px;
        border-radius: var(--radius-sm);
        background: var(--card-bg);
        border: 1px solid var(--border);
        display: flex; align-items: center; justify-content: center;
        flex-shrink: 0;
    }

    .section-card__icon svg {
        width: 14px; height: 14px;
        stroke: var(--text-secondary); fill: none;
        stroke-width: 1.9; stroke-linecap: round; stroke-linejoin: round;
    }

    .section-card__title {
        font-size: 0.875rem;
        font-weight: 600;
        letter-spacing: -0.01em;
    }

    .section-card__body { padding: 1.35rem 1.5rem; }

    /* ── Export form ── */
    .export-grid {
        display: grid;
        grid-template-columns: repeat(auto-fill, minmax(160px, 1fr));
        gap: 0.75rem;
        align-items: end;
    }

    .form-group { display: flex; flex-direction: column; gap: 0.35rem; }

    .form-group label {
        font-size: 0.7rem;
        font-weight: 600;
        text-transform: uppercase;
        letter-spacing: 0.07em;
        color: var(--text-muted);
    }

    .form-group input,
    .form-group select {
        font-family: var(--font);
        font-size: 0.845rem;
        color: var(--text-primary);
        background: var(--muted-bg);
        border: 1px solid var(--border);
        border-radius: var(--radius-sm);
        padding: 0.55rem 0.85rem;
        outline: none;
        transition: border-color 0.15s, box-shadow 0.15s, background 0.15s;
        width: 100%;
        appearance: none;
        -webkit-appearance: none;
    }

    .form-group input:focus,
    .form-group select:focus {
        border-color: var(--border-strong);
        box-shadow: 0 0 0 3px rgba(0,0,0,0.05);
        background: var(--card-bg);
    }

    .form-group select {
        background-image: url("data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' width='12' height='12' viewBox='0 0 24 24' fill='none' stroke='%23b0aea8' stroke-width='2' stroke-linecap='round' stroke-linejoin='round'%3E%3Cpolyline points='6 9 12 15 18 9'/%3E%3C/svg%3E");
        background-repeat: no-repeat;
        background-position: right 0.75rem center;
        padding-right: 2.25rem;
        cursor: pointer;
    }

    /* ── Buttons ── */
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

    .btn--primary  { background: var(--text-primary); color: #fff; border-color: var(--text-primary); }
    .btn--primary:hover { background: #2a2a28; }

    .btn--success  { background: #edfaf3; color: #166534; border-color: #bbf7d0; }
    .btn--success:hover { background: #166534; color: #fff; border-color: #166534; }

    .btn--ghost {
        background: var(--card-bg);
        color: var(--text-secondary);
        border-color: var(--border);
        box-shadow: var(--shadow-sm);
    }
    .btn--ghost:hover { background: var(--muted-bg); border-color: var(--border-strong); color: var(--text-primary); }

    /* ── Filter bar inside table head ── */
    .filter-inline {
    display: flex;
    flex-direction: row;
    align-items: center;
    gap: 0.5rem;
    flex-wrap: wrap;
}

    .filter-inline input,
    .filter-inline select {
        font-family: var(--font);
        font-size: 0.8rem;
        color: var(--text-primary);
        background: var(--card-bg);
        border: 1px solid var(--border);
        border-radius: var(--radius-sm);
        padding: 0.45rem 0.75rem;
        outline: none;
        transition: border-color 0.15s;
        appearance: none;
        -webkit-appearance: none;
    }

    .filter-inline input:focus,
    .filter-inline select:focus {
        border-color: var(--border-strong);
    }

    .filter-inline select {
        background-image: url("data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' width='12' height='12' viewBox='0 0 24 24' fill='none' stroke='%23b0aea8' stroke-width='2' stroke-linecap='round' stroke-linejoin='round'%3E%3Cpolyline points='6 9 12 15 18 9'/%3E%3C/svg%3E");
        background-repeat: no-repeat;
        background-position: right 0.6rem center;
        padding-right: 1.9rem;
        cursor: pointer;
    }

    /* ── Table ── */
    .table-card {
        background: var(--card-bg);
        border: 1px solid var(--border);
        border-radius: var(--radius-lg);
        overflow: hidden;
        box-shadow: var(--shadow-sm);
        animation: fadeUp 0.5s ease 0.15s both;
    }

    .table-card__head {
        display: flex;
        align-items: center;
        justify-content: space-between;
        padding: 1.1rem 1.5rem;
        border-bottom: 1px solid var(--border);
        background: var(--muted-bg);
        gap: 1rem;
        flex-wrap: wrap;
    }

    .table-card__title {
        font-size: 0.875rem;
        font-weight: 600;
        letter-spacing: -0.01em;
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
    }

    .cell-consignment {
        font-family: var(--font-mono);
        font-size: 0.8rem;
        font-weight: 500;
        color: var(--text-primary);
        white-space: nowrap;
    }

    .cell-name { font-size: 0.835rem; font-weight: 500; color: var(--text-primary); }
    .cell-muted { font-size: 0.82rem; color: var(--text-secondary); }
    .cell-mono  { font-family: var(--font-mono); font-size: 0.78rem; color: var(--text-muted); }

    /* ── Badges ── */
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

    .badge-booked           { background: #eef1fd; color: #3b5bdb; border-color: #d0d8f8; }
    .badge-in_transit       { background: #fef9ec; color: #b45309; border-color: #fde68a; }
    .badge-out_for_delivery { background: #fff3ed; color: #c2410c; border-color: #fdd0b3; }
    .badge-delivered        { background: #edfaf3; color: #166534; border-color: #bbf7d0; }
    .badge-returned         { background: #f5f5f3; color: #57534e; border-color: #e0ddd8; }
    .badge-cancelled        { background: #fef2f2; color: #b91c1c; border-color: #fecaca; }
    .badge-pending          { background: #f5f3ff; color: #6d28d9; border-color: #ddd6fe; }

    /* ── Empty state ── */
    .empty-state {
        padding: 3.5rem 2rem;
        text-align: center;
    }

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

    /* ── Table footer ── */
    .table-card__foot {
        padding: 0.95rem 1.5rem;
        border-top: 1px solid var(--border);
        background: var(--muted-bg);
        display: flex;
        align-items: center;
        justify-content: space-between;
        flex-wrap: wrap;
        gap: 0.5rem;
    }

    .table-card__foot-count {
        font-size: 0.775rem;
        color: var(--text-muted);
        font-family: var(--font-mono);
    }

    .pagination-wrap nav { font-family: var(--font); font-size: 0.835rem; }

    /* ── Keyframes ── */
    @keyframes fadeUp {
        from { opacity: 0; transform: translateY(12px); }
        to   { opacity: 1; transform: translateY(0); }
    }

    /* ── Animations ── */
    .section-card { animation: fadeUp 0.5s ease 0.08s both; }

    /* ── Responsive ── */
    @media (max-width: 1100px) {
        .page { padding: 2rem 2rem 4rem; }
        .stats-grid { grid-template-columns: repeat(auto-fill, minmax(140px, 1fr)); }
    }

    @media (max-width: 768px) {
        .page { padding: 1.5rem 1.25rem 3rem; }
        .stats-grid { grid-template-columns: repeat(3, 1fr); }
        .export-grid { grid-template-columns: 1fr 1fr; }
        .col-type, .col-weight { display: none; }
        .filter-inline { gap: 0.4rem; }
    }

    @media (max-width: 540px) {
        .page { padding: 1.25rem 1rem 3rem; }
        .stats-grid { grid-template-columns: repeat(2, 1fr); }
        .page-header__title { font-size: 1.35rem; }
        .export-grid { grid-template-columns: 1fr; }
        .col-receiver, .col-origin { display: none; }
        .btn-label { display: none; }
        .action-btn { padding: 0.58rem 0.85rem; }
    }
</style>

<div class="page">

    {{-- ── Header ── --}}
    <div class="page-header">
        <div>
            <h1 class="page-header__title">Reports</h1>
            <p class="page-header__sub">Overview and exports for all shipment data</p>
        </div>
    </div>

    {{-- ── Stat Cards ── --}}
    <div class="stats-grid">

        <div class="stat-card" style="--accent:#888884;">
            <div class="stat-card__icon" style="--icon-bg:#f0efe9;--icon-clr:#6b6a65;">
                <svg viewBox="0 0 24 24"><path d="M21 10V8a2 2 0 0 0-2-2H5a2 2 0 0 0-2 2v10a2 2 0 0 0 2 2h14a2 2 0 0 0 2-2v-2"/><polyline points="7 8 12 13 17 8"/><line x1="12" y1="13" x2="12" y2="21"/></svg>
            </div>
            <div class="stat-card__number" data-target="{{ $summary['total'] }}">0</div>
            <div class="stat-card__label">Total</div>
        </div>

        <div class="stat-card" style="--accent:#16a34a;">
            <div class="stat-card__icon" style="--icon-bg:#edfaf3;--icon-clr:#166534;">
                <svg viewBox="0 0 24 24"><polyline points="20 6 9 17 4 12"/></svg>
            </div>
            <div class="stat-card__number" data-target="{{ $summary['delivered'] }}">0</div>
            <div class="stat-card__label">Delivered</div>
        </div>

        <div class="stat-card" style="--accent:#d97706;">
            <div class="stat-card__icon" style="--icon-bg:#fef9ec;--icon-clr:#b45309;">
                <svg viewBox="0 0 24 24"><rect x="1" y="3" width="15" height="13" rx="1"/><path d="M16 8h4l3 3v5h-7V8z"/><circle cx="5.5" cy="18.5" r="2.5"/><circle cx="18.5" cy="18.5" r="2.5"/></svg>
            </div>
            <div class="stat-card__number" data-target="{{ $summary['in_transit'] }}">0</div>
            <div class="stat-card__label">In Transit</div>
        </div>

        <div class="stat-card" style="--accent:#a8a29e;">
            <div class="stat-card__icon" style="--icon-bg:#f5f5f3;--icon-clr:#78716c;">
                <svg viewBox="0 0 24 24"><polyline points="1 4 1 10 7 10"/><path d="M3.51 15a9 9 0 1 0 .49-3.51"/></svg>
            </div>
            <div class="stat-card__number" data-target="{{ $summary['returned'] }}">0</div>
            <div class="stat-card__label">Returned</div>
        </div>

        <div class="stat-card" style="--accent:#dc2626;">
            <div class="stat-card__icon" style="--icon-bg:#fef2f2;--icon-clr:#b91c1c;">
                <svg viewBox="0 0 24 24"><circle cx="12" cy="12" r="10"/><line x1="15" y1="9" x2="9" y2="15"/><line x1="9" y1="9" x2="15" y2="15"/></svg>
            </div>
            <div class="stat-card__number" data-target="{{ $summary['cancelled'] }}">0</div>
            <div class="stat-card__label">Cancelled</div>
        </div>

        <div class="stat-card" style="--accent:#0d9488;">
            <div class="stat-card__icon" style="--icon-bg:#f0fdf9;--icon-clr:#0f766e;">
                <svg viewBox="0 0 24 24"><rect x="2" y="5" width="20" height="14" rx="2"/><line x1="2" y1="10" x2="22" y2="10"/></svg>
            </div>
            <div class="stat-card__number">Rs. {{ number_format($summary['total_charges'], 0) }}</div>
            <div class="stat-card__label">Total Charges</div>
        </div>

        <div class="stat-card" style="--accent:#7c3aed;">
            <div class="stat-card__icon" style="--icon-bg:#f5f3ff;--icon-clr:#6d28d9;">
                <svg viewBox="0 0 24 24"><line x1="12" y1="1" x2="12" y2="23"/><path d="M17 5H9.5a3.5 3.5 0 0 0 0 7h5a3.5 3.5 0 0 1 0 7H6"/></svg>
            </div>
            <div class="stat-card__number">Rs. {{ number_format($summary['total_cod'], 0) }}</div>
            <div class="stat-card__label">Total COD</div>
        </div>

    </div>

    {{-- ── Export Card ── --}}
    <div class="section-card">
        <div class="section-card__head">
            <div class="section-card__head-left">
                <div class="section-card__icon">
                    <svg viewBox="0 0 24 24"><path d="M21 15v4a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2v-4"/><polyline points="7 10 12 15 17 10"/><line x1="12" y1="15" x2="12" y2="3"/></svg>
                </div>
                <span class="section-card__title">Export Report</span>
            </div>
        </div>
        <div class="section-card__body">
            <form method="POST" action="{{ route('admin.reports.export') }}">
                @csrf
                <div class="export-grid">
                    <div class="form-group">
                        <label>Export Type</label>
                        <select name="export_type" required>
                            <option value="shipments">Shipments</option>
                            <option value="revenue">Revenue</option>
                            <option value="agents">Agent Performance</option>
                            <option value="delayed">Delayed</option>
                        </select>
                    </div>
                    <div class="form-group">
                        <label>From Date</label>
                        <input type="date" name="date_from" value="{{ $filters['date_from'] ?? '' }}">
                    </div>
                    <div class="form-group">
                        <label>To Date</label>
                        <input type="date" name="date_to" value="{{ $filters['date_to'] ?? '' }}">
                    </div>
                    <div class="form-group">
                        <label>Agent</label>
                        <select name="agent_id">
                            <option value="">All Agents</option>
                            @foreach($agents as $a)
                            <option value="{{ $a->id }}">{{ $a->branch_name }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div class="form-group">
                        <label>Status</label>
                        <select name="status">
                            <option value="">All Statuses</option>
                            @foreach(['booked','out_for_delivery','delivered','returned'] as $s)
                            <option value="{{ $s }}">{{ ucfirst(str_replace('_', ' ', $s)) }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div class="form-group" style="justify-content:flex-end;">
                        <label>&nbsp;</label>
                        <button type="submit" class="action-btn btn--success">
                            <svg viewBox="0 0 24 24"><path d="M21 15v4a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2v-4"/><polyline points="7 10 12 15 17 10"/><line x1="12" y1="15" x2="12" y2="3"/></svg>
                            <span class="btn-label">Download CSV</span>
                        </button>
                    </div>
                </div>
            </form>
        </div>
    </div>

    {{-- ── Shipments Preview Table ── --}}
    <div class="table-card">

        <div class="table-card__head">
            <span class="table-card__title">Shipments Preview</span>
            <form method="GET" class="filter-inline" style="display:flex;flex-direction:row;align-items:center;gap:0.5rem;flex-wrap:wrap;">
                <select name="status">
                    <option value="">All Statuses</option>
                    @foreach(['booked','out_for_delivery','delivered','returned'] as $s)
                    <option value="{{ $s }}" {{ ($filters['status'] ?? '') == $s ? 'selected' : '' }}>
                        {{ ucfirst(str_replace('_', ' ', $s)) }}
                    </option>
                    @endforeach
                </select>
                <button type="submit" class="action-btn btn--primary">
                    <svg viewBox="0 0 24 24"><circle cx="11" cy="11" r="8"/><line x1="21" y1="21" x2="16.65" y2="16.65"/></svg>
                    <span class="btn-label">Filter</span>
                </button>
            </form>
        </div>

        <div class="table-scroll">
            <table class="dash-table">
                <thead>
                    <tr>
                        <th>Consignment</th>
                        <th>Sender</th>
                        <th class="col-receiver">Receiver</th>
                        <th class="col-origin">Origin</th>
                        <th>Destination</th>
                        <th class="col-type">Type</th>
                        <th class="col-weight">Weight</th>
                        <th>Charges</th>
                        <th>Status</th>
                        <th>Date</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($shipments as $s)
                    <tr>
                        <td><span class="cell-consignment">{{ $s->consignment_no }}</span></td>
                        <td><span class="cell-name">{{ $s->sender?->name }}</span></td>
                        <td class="col-receiver"><span class="cell-muted">{{ $s->receiver?->name }}</span></td>
                        <td class="col-origin"><span class="cell-muted">{{ $s->origin_city }}</span></td>
                        <td><span class="cell-muted">{{ $s->destination_city }}</span></td>
                        <td class="col-type"><span class="cell-muted">{{ ucfirst($s->shipment_type) }}</span></td>
                        <td class="col-weight"><span class="cell-mono">{{ $s->weight }} {{ $s->weight_unit }}</span></td>
                        <td><span class="cell-mono">Rs. {{ number_format($s->charges, 2) }}</span></td>
                        <td>
                            <span class="badge badge-{{ $s->status }}">
                                {{ ucfirst(str_replace('_', ' ', $s->status)) }}
                            </span>
                        </td>
                        <td><span class="cell-mono">{{ $s->created_at->format('d M Y') }}</span></td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="10">
                            <div class="empty-state">
                                <div class="empty-state__icon">
                                    <svg viewBox="0 0 24 24"><line x1="18" y1="20" x2="18" y2="10"/><line x1="12" y1="20" x2="12" y2="4"/><line x1="6" y1="20" x2="6" y2="14"/></svg>
                                </div>
                                <p>No shipments found for the selected filters</p>
                            </div>
                        </td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <div class="table-card__foot">
            <span class="table-card__foot-count">
                Showing {{ $shipments->firstItem() }}–{{ $shipments->lastItem() }} of {{ $shipments->total() }}
            </span>
            <div class="pagination-wrap">
                {{ $shipments->withQueryString()->links() }}
            </div>
        </div>

    </div>

</div>

<script>
(function () {
    const counters = document.querySelectorAll('.stat-card__number[data-target]');
    const DURATION = 850;
    const easeOut  = t => 1 - Math.pow(1 - t, 3);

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