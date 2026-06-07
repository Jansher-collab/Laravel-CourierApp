@extends('layouts.admin')
@section('title', 'Dashboard')

@section('content')

<style>
    @import url('https://fonts.googleapis.com/css2?family=Geist:wght@300;400;500;600&family=Geist+Mono:wght@400;500&display=swap');

    /* ─── Reset ─── */
    *, *::before, *::after { box-sizing: border-box; margin: 0; padding: 0; }

    /* ─── Design Tokens ─── */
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

    /* ─── Page Wrapper ─── */
    .dash {
        font-family: var(--font);
        background: var(--page-bg);
        min-height: 100vh;
        padding: 2.25rem 2.5rem 4rem;
        color: var(--text-primary);
    }

    /* ─────────────────────────────────────────
       HEADER
    ───────────────────────────────────────── */
    .dash-header {
        display: flex;
        align-items: flex-start;
        justify-content: space-between;
        margin-bottom: 2.25rem;
        gap: 1rem;
        flex-wrap: wrap;
        animation: fadeUp 0.4s ease both;
    }

    .dash-header__title {
        font-size: 1.6rem;
        font-weight: 600;
        letter-spacing: -0.035em;
        color: var(--text-primary);
        line-height: 1.15;
    }

    .dash-header__sub {
        margin-top: 0.3rem;
        font-size: 0.875rem;
        color: var(--text-secondary);
    }

    .dash-header__sub strong {
        color: var(--text-primary);
        font-weight: 500;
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

    /* ─────────────────────────────────────────
       STAT GRID
    ───────────────────────────────────────── */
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
        animation: fadeUp 0.5s ease both;
        box-shadow: var(--shadow-sm);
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
    .stat-card:nth-child(4) { animation-delay: 0.16s; }
    .stat-card:nth-child(5) { animation-delay: 0.20s; }
    .stat-card:nth-child(6) { animation-delay: 0.24s; }
    .stat-card:nth-child(7) { animation-delay: 0.28s; }
    .stat-card:nth-child(8) { animation-delay: 0.32s; }
    .stat-card:nth-child(9) { animation-delay: 0.36s; }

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

    /* ─────────────────────────────────────────
       ACTION BAR
    ───────────────────────────────────────── */
    .action-bar {
        display: flex;
        gap: 0.6rem;
        margin-bottom: 1.75rem;
        flex-wrap: wrap;
        animation: fadeUp 0.5s ease 0.15s both;
    }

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

    /* ─────────────────────────────────────────
       TABLE CARD
    ───────────────────────────────────────── */
    .table-card {
        background: var(--card-bg);
        border: 1px solid var(--border);
        border-radius: var(--radius-lg);
        overflow: hidden;
        box-shadow: var(--shadow-sm);
        animation: fadeUp 0.5s ease 0.22s both;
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
        color: var(--text-primary);
        letter-spacing: -0.02em;
    }

    .link-subtle {
        display: inline-flex;
        align-items: center;
        gap: 0.3rem;
        font-size: 0.8rem;
        color: var(--text-secondary);
        text-decoration: none;
        font-weight: 500;
        transition: color 0.15s;
    }

    .link-subtle svg {
        width: 12px; height: 12px;
        stroke: currentColor; fill: none;
        stroke-width: 2.2; stroke-linecap: round; stroke-linejoin: round;
        transition: transform 0.15s;
    }

    .link-subtle:hover { color: var(--text-primary); }
    .link-subtle:hover svg { transform: translateX(2px); }

    /* ─── Scroll wrapper ─── */
    .table-scroll { overflow-x: auto; -webkit-overflow-scrolling: touch; }

    /* ─── Table ─── */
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
        padding: 0.7rem 1.6rem;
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
        padding: 0.95rem 1.6rem;
        vertical-align: middle;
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
        line-height: 1.3;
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

    .cell-agent { font-size: 0.82rem; color: var(--text-secondary); }
    .cell-date  { font-size: 0.78rem; color: var(--text-muted); font-family: var(--font-mono); white-space: nowrap; }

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

    .badge-booked            { background: #eef1fd; color: #3b5bdb; border-color: #d0d8f8; }
    .badge-in_transit        { background: #fef9ec; color: #b45309; border-color: #fde68a; }
    .badge-out_for_delivery  { background: #fff3ed; color: #c2410c; border-color: #fdd0b3; }
    .badge-delivered         { background: #edfaf3; color: #166534; border-color: #bbf7d0; }
    .badge-returned          { background: #f5f5f3; color: #57534e; border-color: #e0ddd8; }
    .badge-cancelled         { background: #fef2f2; color: #b91c1c; border-color: #fecaca; }
    .badge-pending           { background: #f5f3ff; color: #6d28d9; border-color: #ddd6fe; }

    /* ─── Row action button ─── */
    .btn-row {
        display: inline-flex;
        align-items: center;
        gap: 0.35rem;
        font-size: 0.78rem;
        font-weight: 500;
        padding: 0.38rem 0.85rem;
        border-radius: var(--radius-sm);
        background: var(--muted-bg);
        color: var(--text-secondary);
        text-decoration: none;
        border: 1px solid var(--border);
        transition: all 0.16s ease;
        white-space: nowrap;
        font-family: var(--font);
    }

    .btn-row svg {
        width: 11px; height: 11px;
        stroke: currentColor; fill: none;
        stroke-width: 2.2; stroke-linecap: round; stroke-linejoin: round;
        transition: transform 0.16s;
    }

    .btn-row:hover {
        background: var(--text-primary);
        color: #fff;
        border-color: var(--text-primary);
    }

    .btn-row:hover svg { transform: translateX(1px); }

    /* ─── Empty state ─── */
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

    .empty-state p {
        font-size: 0.875rem;
        color: var(--text-muted);
    }

    /* ─── Table footer ─── */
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

    /* ─────────────────────────────────────────
       KEYFRAMES
    ───────────────────────────────────────── */
    @keyframes fadeUp {
        from { opacity: 0; transform: translateY(12px); }
        to   { opacity: 1; transform: translateY(0); }
    }

    /* ─────────────────────────────────────────
       RESPONSIVE
    ───────────────────────────────────────── */
    @media (max-width: 1100px) {
        .dash { padding: 2rem 2rem 4rem; }
        .stats-grid { grid-template-columns: repeat(auto-fill, minmax(148px, 1fr)); }
    }

    @media (max-width: 768px) {
        .dash { padding: 1.5rem 1.25rem 3rem; }
        .stats-grid { grid-template-columns: repeat(3, 1fr); gap: 0.7rem; }
        .stat-card { padding: 1.05rem 1.1rem 1rem; }
        .stat-card__number { font-size: 1.6rem; }
        .dash-table thead th,
        .dash-table td { padding: 0.85rem 1.1rem; }
        .table-card__head,
        .table-card__foot { padding: 1.1rem 1.25rem; }
        .col-agent, .col-date { display: none; }
    }

    @media (max-width: 540px) {
        .dash { padding: 1.25rem 1rem 3rem; }
        .stats-grid { grid-template-columns: repeat(2, 1fr); gap: 0.6rem; }
        .stat-card__number { font-size: 1.45rem; }
        .dash-header__title { font-size: 1.35rem; }
        .btn-label { display: none; }
        .action-btn { padding: 0.58rem 0.85rem; }
        .col-receiver { display: none; }
    }

    @media (max-width: 400px) {
        .dash { padding: 1rem 0.875rem 3rem; }
        .stats-grid { grid-template-columns: repeat(2, 1fr); }
        .stat-card__number { font-size: 1.35rem; }
    }
</style>

<div class="dash">

    {{-- ── Header ── --}}
    <div class="dash-header">
        <div>
            <h1 class="dash-header__title">Dashboard</h1>
            <p class="dash-header__sub">Welcome back, <strong>{{ auth()->user()->name }}</strong></p>
        </div>
        <div class="dash-pill">
            <svg viewBox="0 0 24 24"><rect x="3" y="4" width="18" height="18" rx="2"/><line x1="16" y1="2" x2="16" y2="6"/><line x1="8" y1="2" x2="8" y2="6"/><line x1="3" y1="10" x2="21" y2="10"/></svg>
            <span id="live-date"></span>
        </div>
    </div>

    {{-- ── Stat Cards ── --}}
    <div class="stats-grid">

        <div class="stat-card" style="--accent:#888884;">
            <div class="stat-card__icon" style="--icon-bg:#f0efe9;--icon-clr:#6b6a65;">
                <svg viewBox="0 0 24 24"><path d="M21 10V8a2 2 0 0 0-2-2H5a2 2 0 0 0-2 2v10a2 2 0 0 0 2 2h14a2 2 0 0 0 2-2v-2"/><polyline points="7 8 12 13 17 8"/><line x1="12" y1="13" x2="12" y2="21"/></svg>
            </div>
            <div class="stat-card__number" data-target="{{ $stats['total_shipments'] }}">0</div>
            <div class="stat-card__label">Total Shipments</div>
        </div>

        <div class="stat-card" style="--accent:#3b5bdb;">
            <div class="stat-card__icon" style="--icon-bg:#eef1fd;--icon-clr:#3b5bdb;">
                <svg viewBox="0 0 24 24"><rect x="3" y="4" width="18" height="18" rx="2"/><line x1="16" y1="2" x2="16" y2="6"/><line x1="8" y1="2" x2="8" y2="6"/><line x1="3" y1="10" x2="21" y2="10"/></svg>
            </div>
            <div class="stat-card__number" data-target="{{ $stats['booked'] }}">0</div>
            <div class="stat-card__label">Booked</div>
        </div>

        <div class="stat-card" style="--accent:#d97706;">
            <div class="stat-card__icon" style="--icon-bg:#fef9ec;--icon-clr:#b45309;">
                <svg viewBox="0 0 24 24"><rect x="1" y="3" width="15" height="13" rx="1"/><path d="M16 8h4l3 3v5h-7V8z"/><circle cx="5.5" cy="18.5" r="2.5"/><circle cx="18.5" cy="18.5" r="2.5"/></svg>
            </div>
            <div class="stat-card__number" data-target="{{ $stats['in_transit'] }}">0</div>
            <div class="stat-card__label">In Transit</div>
        </div>

        <div class="stat-card" style="--accent:#ea580c;">
            <div class="stat-card__icon" style="--icon-bg:#fff3ed;--icon-clr:#c2410c;">
                <svg viewBox="0 0 24 24"><circle cx="12" cy="12" r="10"/><polyline points="12 6 12 12 16 14"/></svg>
            </div>
            <div class="stat-card__number" data-target="{{ $stats['out_for_delivery'] }}">0</div>
            <div class="stat-card__label">Out for Delivery</div>
        </div>

        <div class="stat-card" style="--accent:#16a34a;">
            <div class="stat-card__icon" style="--icon-bg:#edfaf3;--icon-clr:#166534;">
                <svg viewBox="0 0 24 24"><polyline points="20 6 9 17 4 12"/></svg>
            </div>
            <div class="stat-card__number" data-target="{{ $stats['delivered'] }}">0</div>
            <div class="stat-card__label">Delivered</div>
        </div>

        <div class="stat-card" style="--accent:#a8a29e;">
            <div class="stat-card__icon" style="--icon-bg:#f5f5f3;--icon-clr:#78716c;">
                <svg viewBox="0 0 24 24"><polyline points="1 4 1 10 7 10"/><path d="M3.51 15a9 9 0 1 0 .49-3.51"/></svg>
            </div>
            <div class="stat-card__number" data-target="{{ $stats['returned'] }}">0</div>
            <div class="stat-card__label">Returned</div>
        </div>

        <div class="stat-card" style="--accent:#dc2626;">
            <div class="stat-card__icon" style="--icon-bg:#fef2f2;--icon-clr:#b91c1c;">
                <svg viewBox="0 0 24 24"><circle cx="12" cy="12" r="10"/><line x1="15" y1="9" x2="9" y2="15"/><line x1="9" y1="9" x2="15" y2="15"/></svg>
            </div>
            <div class="stat-card__number" data-target="{{ $stats['cancelled'] }}">0</div>
            <div class="stat-card__label">Cancelled</div>
        </div>

        <div class="stat-card" style="--accent:#7c3aed;">
            <div class="stat-card__icon" style="--icon-bg:#f5f3ff;--icon-clr:#6d28d9;">
                <svg viewBox="0 0 24 24"><path d="M17 21v-2a4 4 0 0 0-4-4H5a4 4 0 0 0-4 4v2"/><circle cx="9" cy="7" r="4"/><path d="M23 21v-2a4 4 0 0 0-3-3.87"/><path d="M16 3.13a4 4 0 0 1 0 7.75"/></svg>
            </div>
            <div class="stat-card__number" data-target="{{ $stats['total_agents'] }}">0</div>
            <div class="stat-card__label">Agents</div>
        </div>

        <div class="stat-card" style="--accent:#0d9488;">
            <div class="stat-card__icon" style="--icon-bg:#f0fdf9;--icon-clr:#0f766e;">
                <svg viewBox="0 0 24 24"><path d="M20 21v-2a4 4 0 0 0-4-4H8a4 4 0 0 0-4 4v2"/><circle cx="12" cy="7" r="4"/></svg>
            </div>
            <div class="stat-card__number" data-target="{{ $stats['total_customers'] }}">0</div>
            <div class="stat-card__label">Customers</div>
        </div>

    </div>

    {{-- ── Action Bar ── --}}
    <div class="action-bar">
        <a href="{{ route('admin.shipments.create') }}" class="action-btn btn--primary">
            <svg viewBox="0 0 24 24"><line x1="12" y1="5" x2="12" y2="19"/><line x1="5" y1="12" x2="19" y2="12"/></svg>
            <span class="btn-label">New Shipment</span>
        </a>
        <a href="{{ route('admin.agents.create') }}" class="action-btn btn--ghost">
            <svg viewBox="0 0 24 24"><line x1="12" y1="5" x2="12" y2="19"/><line x1="5" y1="12" x2="19" y2="12"/></svg>
            <span class="btn-label">Add Agent</span>
        </a>
        <a href="{{ route('admin.customers.create') }}" class="action-btn btn--ghost">
            <svg viewBox="0 0 24 24"><line x1="12" y1="5" x2="12" y2="19"/><line x1="5" y1="12" x2="19" y2="12"/></svg>
            <span class="btn-label">Add Customer</span>
        </a>
        <a href="{{ route('admin.reports.index') }}" class="action-btn btn--ghost">
            <svg viewBox="0 0 24 24"><line x1="18" y1="20" x2="18" y2="10"/><line x1="12" y1="20" x2="12" y2="4"/><line x1="6" y1="20" x2="6" y2="14"/></svg>
            <span class="btn-label">Reports</span>
        </a>
    </div>

    {{-- ── Recent Shipments ── --}}
    <div class="table-card">

        <div class="table-card__head">
            <div class="table-card__title">Recent Shipments</div>
            <a href="{{ route('admin.shipments.index') }}" class="link-subtle">
                View all
                <svg viewBox="0 0 24 24"><line x1="5" y1="12" x2="19" y2="12"/><polyline points="12 5 19 12 12 19"/></svg>
            </a>
        </div>

        <div class="table-scroll">
            <table class="dash-table">
                <thead>
                    <tr>
                        <th>Consignment</th>
                        <th>Sender</th>
                        <th class="col-receiver">Receiver</th>
                        <th>Route</th>
                        <th>Status</th>
                        <th class="col-agent">Agent</th>
                        <th class="col-date">Date</th>
                        <th></th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($recentShipments as $s)
                    <tr>
                        <td><span class="cell-consignment">{{ $s->consignment_no }}</span></td>
                        <td>
                            <div class="cell-name">{{ $s->sender?->name }}</div>
                            <div class="cell-sub">{{ $s->sender?->phone }}</div>
                        </td>
                        <td class="col-receiver">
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
                        <td>
                            <span class="badge badge-{{ $s->status }}">
                                {{ ucfirst(str_replace('_', ' ', $s->status)) }}
                            </span>
                        </td>
                        <td class="col-agent"><span class="cell-agent">{{ $s->agent?->branch_name ?? '—' }}</span></td>
                        <td class="col-date"><span class="cell-date">{{ $s->created_at->format('d M Y') }}</span></td>
                        <td>
                            <a href="{{ route('admin.shipments.show', $s) }}" class="btn-row">
                                View
                                <svg viewBox="0 0 24 24"><line x1="5" y1="12" x2="19" y2="12"/><polyline points="12 5 19 12 12 19"/></svg>
                            </a>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="8">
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

        <div class="table-card__foot">
            <span class="table-card__count">Showing {{ $recentShipments->count() }} recent records</span>
            <a href="{{ route('admin.shipments.index') }}" class="link-subtle">
                All shipments
                <svg viewBox="0 0 24 24"><line x1="5" y1="12" x2="19" y2="12"/><polyline points="12 5 19 12 12 19"/></svg>
            </a>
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

    /* ── Animated counters (easeOutCubic, IntersectionObserver) ── */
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