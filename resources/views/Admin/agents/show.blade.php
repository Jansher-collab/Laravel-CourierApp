@extends('layouts.admin')
@section('title', 'Agent Details')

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
        align-items: center;
        justify-content: space-between;
        margin-bottom: 2rem;
        gap: 1rem;
        flex-wrap: wrap;
        animation: fadeUp 0.4s ease both;
    }

    .page-header__left {
        display: flex;
        align-items: center;
        gap: 1rem;
    }

    .back-btn {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        width: 34px; height: 34px;
        border-radius: var(--radius-md);
        background: var(--card-bg);
        border: 1px solid var(--border);
        color: var(--text-secondary);
        text-decoration: none;
        transition: all 0.16s ease;
        box-shadow: var(--shadow-sm);
        flex-shrink: 0;
    }

    .back-btn svg {
        width: 15px; height: 15px;
        stroke: currentColor; fill: none;
        stroke-width: 2; stroke-linecap: round; stroke-linejoin: round;
    }

    .back-btn:hover {
        background: var(--muted-bg);
        border-color: var(--border-strong);
        color: var(--text-primary);
        transform: translateX(-2px);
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
        display: flex;
        align-items: center;
        gap: 0.5rem;
        flex-wrap: wrap;
    }

    .header-actions {
        display: flex;
        align-items: center;
        gap: 0.5rem;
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

    .btn--primary { background: var(--text-primary); color: #fff; border-color: var(--text-primary); }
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

    /* ─── Top Grid: profile + stats ─── */
    .top-grid {
        display: grid;
        grid-template-columns: 340px 1fr;
        gap: 1.25rem;
        margin-bottom: 1.25rem;
        animation: fadeUp 0.45s ease 0.07s both;
    }

    /* ─── Profile Card ─── */
    .profile-card {
        background: var(--card-bg);
        border: 1px solid var(--border);
        border-radius: var(--radius-lg);
        overflow: hidden;
        box-shadow: var(--shadow-sm);
    }

    /* top accent strip */
    .profile-card__strip {
        height: 4px;
        background: linear-gradient(90deg, #7c3aed 0%, #3b5bdb 100%);
    }

    .profile-card__body {
        padding: 1.5rem 1.5rem 0.5rem;
    }

    /* avatar + name block */
    .profile-hero {
        display: flex;
        align-items: center;
        gap: 1rem;
        margin-bottom: 1.35rem;
        padding-bottom: 1.25rem;
        border-bottom: 1px solid var(--border);
    }

    .profile-avatar {
        width: 54px; height: 54px;
        border-radius: 50%;
        background: var(--muted-bg);
        border: 2px solid var(--border);
        display: flex; align-items: center; justify-content: center;
        font-size: 1.1rem;
        font-weight: 600;
        color: var(--text-secondary);
        letter-spacing: 0.02em;
        flex-shrink: 0;
    }

    .profile-name {
        font-size: 1rem;
        font-weight: 600;
        color: var(--text-primary);
        letter-spacing: -0.02em;
        line-height: 1.2;
    }

    .profile-branch {
        font-size: 0.78rem;
        color: var(--text-muted);
        font-family: var(--font-mono);
        margin-top: 3px;
    }

    /* info rows */
    .info-rows { display: flex; flex-direction: column; }

    .info-row {
        display: flex;
        align-items: flex-start;
        gap: 0.75rem;
        padding: 0.72rem 0;
        border-bottom: 1px solid var(--border);
    }

    .info-row:last-child { border-bottom: none; }

    .info-row__icon {
        width: 28px; height: 28px;
        border-radius: var(--radius-sm);
        background: var(--muted-bg);
        border: 1px solid var(--border);
        display: flex; align-items: center; justify-content: center;
        flex-shrink: 0;
        margin-top: 1px;
    }

    .info-row__icon svg {
        width: 12px; height: 12px;
        stroke: var(--text-muted); fill: none;
        stroke-width: 2; stroke-linecap: round; stroke-linejoin: round;
    }

    .info-row__label {
        font-size: 0.68rem;
        font-weight: 600;
        text-transform: uppercase;
        letter-spacing: 0.07em;
        color: var(--text-muted);
        margin-bottom: 2px;
    }

    .info-row__value {
        font-size: 0.835rem;
        color: var(--text-primary);
        font-weight: 500;
        word-break: break-all;
    }

    .info-row__value--mono {
        font-family: var(--font-mono);
        font-size: 0.8rem;
    }

    /* status badge inline */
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

    .badge-active            { background: #edfaf3; color: #166534; border-color: #bbf7d0; }
    .badge-inactive          { background: #f5f5f3; color: #57534e; border-color: #e0ddd8; }
    .badge-booked            { background: #eef1fd; color: #3b5bdb; border-color: #d0d8f8; }
    .badge-in_transit        { background: #fef9ec; color: #b45309; border-color: #fde68a; }
    .badge-out_for_delivery  { background: #fff3ed; color: #c2410c; border-color: #fdd0b3; }
    .badge-delivered         { background: #edfaf3; color: #166534; border-color: #bbf7d0; }
    .badge-returned          { background: #f5f5f3; color: #57534e; border-color: #e0ddd8; }
    .badge-cancelled         { background: #fef2f2; color: #b91c1c; border-color: #fecaca; }
    .badge-pending           { background: #f5f3ff; color: #6d28d9; border-color: #ddd6fe; }

    .profile-card__foot {
        padding: 1rem 1.5rem;
        border-top: 1px solid var(--border);
        background: var(--muted-bg);
        display: flex;
        gap: 0.5rem;
    }

    /* ─── Performance / Stats Card ─── */
    .stats-card {
        background: var(--card-bg);
        border: 1px solid var(--border);
        border-radius: var(--radius-lg);
        overflow: hidden;
        box-shadow: var(--shadow-sm);
        display: flex;
        flex-direction: column;
    }

    .stats-card__head {
        padding: 1.3rem 1.6rem 1.15rem;
        border-bottom: 1px solid var(--border);
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 1rem;
    }

    .stats-card__title {
        font-size: 0.95rem;
        font-weight: 600;
        letter-spacing: -0.02em;
        display: flex;
        align-items: center;
        gap: 0.55rem;
    }

    .stats-card__title svg {
        width: 15px; height: 15px;
        stroke: var(--text-muted); fill: none;
        stroke-width: 1.9; stroke-linecap: round; stroke-linejoin: round;
    }

    .stats-card__body {
        padding: 1.35rem 1.6rem;
        flex: 1;
    }

    .perf-grid {
        display: grid;
        grid-template-columns: repeat(3, 1fr);
        gap: 0.75rem;
    }

    .perf-stat {
        background: var(--muted-bg);
        border: 1px solid var(--border);
        border-radius: var(--radius-md);
        padding: 1rem 1.1rem;
        position: relative;
        overflow: hidden;
        cursor: default;
        transition: transform 0.2s ease, box-shadow 0.2s ease;
    }

    .perf-stat:hover {
        transform: translateY(-2px);
        box-shadow: var(--shadow-md);
    }

    .perf-stat::after {
        content: '';
        position: absolute;
        inset: 0 0 auto 0;
        height: 2px;
        background: var(--accent, #d0cfc9);
        border-radius: var(--radius-md) var(--radius-md) 0 0;
    }

    .perf-stat:nth-child(1) { animation-delay: 0.10s; }
    .perf-stat:nth-child(2) { animation-delay: 0.14s; }
    .perf-stat:nth-child(3) { animation-delay: 0.18s; }
    .perf-stat:nth-child(4) { animation-delay: 0.22s; }
    .perf-stat:nth-child(5) { animation-delay: 0.26s; }
    .perf-stat:nth-child(6) { animation-delay: 0.30s; }

    .perf-stat__num {
        font-family: var(--font-mono);
        font-size: 1.65rem;
        font-weight: 500;
        letter-spacing: -0.04em;
        line-height: 1;
        color: var(--text-primary);
    }

    .perf-stat__lbl {
        font-size: 0.68rem;
        color: var(--text-muted);
        font-weight: 500;
        text-transform: uppercase;
        letter-spacing: 0.07em;
        margin-top: 0.35rem;
    }

    /* ─── Delivery rate bar ─── */
    .rate-bar-wrap {
        margin-top: 1.25rem;
        padding-top: 1.1rem;
        border-top: 1px solid var(--border);
    }

    .rate-bar-label {
        display: flex;
        justify-content: space-between;
        font-size: 0.75rem;
        color: var(--text-secondary);
        margin-bottom: 0.5rem;
        font-weight: 500;
    }

    .rate-bar-label strong {
        color: var(--text-primary);
        font-family: var(--font-mono);
    }

    .rate-bar-track {
        height: 6px;
        background: var(--muted-bg);
        border-radius: 99px;
        overflow: hidden;
        border: 1px solid var(--border);
    }

    .rate-bar-fill {
        height: 100%;
        border-radius: 99px;
        background: linear-gradient(90deg, #16a34a, #4ade80);
        transition: width 1s ease;
        width: 0;
    }

    /* ─── Shipments Table Card ─── */
    .table-card {
        background: var(--card-bg);
        border: 1px solid var(--border);
        border-radius: var(--radius-lg);
        overflow: hidden;
        box-shadow: var(--shadow-sm);
        animation: fadeUp 0.5s ease 0.18s both;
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
        display: flex;
        align-items: center;
        gap: 0.55rem;
    }

    .table-card__title svg {
        width: 15px; height: 15px;
        stroke: var(--text-muted); fill: none;
        stroke-width: 1.9; stroke-linecap: round; stroke-linejoin: round;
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

    .cell-consignment {
        font-family: var(--font-mono);
        font-size: 0.8rem;
        font-weight: 500;
        color: var(--text-primary);
        white-space: nowrap;
    }

    .cell-name { font-weight: 500; font-size: 0.845rem; color: var(--text-primary); }
    .cell-sub  { font-size: 0.74rem; color: var(--text-muted); font-family: var(--font-mono); margin-top: 2px; }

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

    .cell-date { font-size: 0.78rem; color: var(--text-muted); font-family: var(--font-mono); white-space: nowrap; }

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

    .btn-row:hover { background: var(--text-primary); color: #fff; border-color: var(--text-primary); }
    .btn-row:hover svg { transform: translateX(1px); }

    /* ─── Empty state ─── */
    .empty-state { padding: 3rem 2rem; text-align: center; }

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

    /* ─── Keyframes ─── */
    @keyframes fadeUp {
        from { opacity: 0; transform: translateY(12px); }
        to   { opacity: 1; transform: translateY(0); }
    }

    /* ─── Responsive ─── */
    @media (max-width: 1100px) {
        .page { padding: 2rem 2rem 4rem; }
        .top-grid { grid-template-columns: 1fr; }
        .perf-grid { grid-template-columns: repeat(3, 1fr); }
    }

    @media (max-width: 768px) {
        .page { padding: 1.5rem 1.25rem 3rem; }
        .perf-grid { grid-template-columns: repeat(2, 1fr); }
        .dash-table thead th, .dash-table td { padding: 0.85rem 1rem; }
        .col-sender, .col-date { display: none; }
    }

    @media (max-width: 540px) {
        .page { padding: 1.25rem 1rem 3rem; }
        .page-header__title { font-size: 1.35rem; }
        .perf-grid { grid-template-columns: repeat(2, 1fr); }
        .col-receiver { display: none; }
    }
</style>

<div class="page">

    {{-- ── Header ── --}}
    <div class="page-header">
        <div class="page-header__left">
            <a href="{{ route('admin.agents.index') }}" class="back-btn">
                <svg viewBox="0 0 24 24"><polyline points="15 18 9 12 15 6"/></svg>
            </a>
            <div>
                <h1 class="page-header__title">{{ $agent->branch_name }}</h1>
                <p class="page-header__sub">
                    Agent profile &amp; performance
                    @if($agent->agent_code)
                        <span style="font-family:var(--font-mono);font-size:0.78rem;color:var(--text-muted);background:var(--muted-bg);border:1px solid var(--border);padding:0.18rem 0.55rem;border-radius:999px;">
                            {{ $agent->agent_code }}
                        </span>
                    @endif
                </p>
            </div>
        </div>
        <div class="header-actions">
            <a href="{{ route('admin.agents.edit', $agent) }}" class="action-btn btn--ghost">
                <svg viewBox="0 0 24 24"><path d="M11 4H4a2 2 0 0 0-2 2v14a2 2 0 0 0 2 2h14a2 2 0 0 0 2-2v-7"/><path d="M18.5 2.5a2.121 2.121 0 0 1 3 3L12 15l-4 1 1-4 9.5-9.5z"/></svg>
                Edit Agent
            </a>
            <a href="{{ route('admin.agents.index') }}" class="action-btn btn--primary">
                <svg viewBox="0 0 24 24"><line x1="8" y1="6" x2="21" y2="6"/><line x1="8" y1="12" x2="21" y2="12"/><line x1="8" y1="18" x2="21" y2="18"/><line x1="3" y1="6" x2="3.01" y2="6"/><line x1="3" y1="12" x2="3.01" y2="12"/><line x1="3" y1="18" x2="3.01" y2="18"/></svg>
                All Agents
            </a>
        </div>
    </div>

    {{-- ── Top Grid ── --}}
    <div class="top-grid">

        {{-- Profile Card --}}
        <div class="profile-card">
            <div class="profile-card__strip"></div>
            <div class="profile-card__body">

                <div class="profile-hero">
                    <div class="profile-avatar">
                        {{ strtoupper(substr($agent->user?->name ?? $agent->branch_name, 0, 2)) }}
                    </div>
                    <div>
                        <div class="profile-name">{{ $agent->user?->name ?? '—' }}</div>
                        <div class="profile-branch">{{ $agent->branch_name }}</div>
                    </div>
                </div>

                <div class="info-rows">
                    <div class="info-row">
                        <div class="info-row__icon">
                            <svg viewBox="0 0 24 24"><rect x="5" y="2" width="14" height="20" rx="2"/><line x1="9" y1="7" x2="15" y2="7"/></svg>
                        </div>
                        <div>
                            <div class="info-row__label">Agent Code</div>
                            <div class="info-row__value info-row__value--mono">{{ $agent->agent_code ?? '—' }}</div>
                        </div>
                    </div>
                    <div class="info-row">
                        <div class="info-row__icon">
                            <svg viewBox="0 0 24 24"><path d="M4 4h16c1.1 0 2 .9 2 2v12c0 1.1-.9 2-2 2H4c-1.1 0-2-.9-2-2V6c0-1.1.9-2 2-2z"/><polyline points="22,6 12,13 2,6"/></svg>
                        </div>
                        <div>
                            <div class="info-row__label">Login Email</div>
                            <div class="info-row__value info-row__value--mono">{{ $agent->user?->email ?? '—' }}</div>
                        </div>
                    </div>
                    <div class="info-row">
                        <div class="info-row__icon">
                            <svg viewBox="0 0 24 24"><path d="M22 16.92v3a2 2 0 0 1-2.18 2 19.79 19.79 0 0 1-8.63-3.07A19.5 19.5 0 0 1 4.69 12 19.79 19.79 0 0 1 1.62 3.38 2 2 0 0 1 3.59 1h3a2 2 0 0 1 2 1.72c.127.96.361 1.903.7 2.81a2 2 0 0 1-.45 2.11L7.91 8.54a16 16 0 0 0 6.09 6.09l.95-.95a2 2 0 0 1 2.11-.45c.907.339 1.85.573 2.81.7A2 2 0 0 1 22 16.92z"/></svg>
                        </div>
                        <div>
                            <div class="info-row__label">Phone</div>
                            <div class="info-row__value info-row__value--mono">{{ $agent->phone ?? '—' }}</div>
                        </div>
                    </div>
                    <div class="info-row">
                        <div class="info-row__icon">
                            <svg viewBox="0 0 24 24"><path d="M21 10c0 7-9 13-9 13s-9-6-9-13a9 9 0 0 1 18 0z"/><circle cx="12" cy="10" r="3"/></svg>
                        </div>
                        <div>
                            <div class="info-row__label">City / Region</div>
                            <div class="info-row__value">
                                {{ $agent->city ?? '—' }}{{ $agent->region ? ', ' . $agent->region : '' }}
                            </div>
                        </div>
                    </div>
                    @if($agent->address)
                    <div class="info-row">
                        <div class="info-row__icon">
                            <svg viewBox="0 0 24 24"><path d="M3 9l9-7 9 7v11a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2z"/><polyline points="9 22 9 12 15 12 15 22"/></svg>
                        </div>
                        <div>
                            <div class="info-row__label">Address</div>
                            <div class="info-row__value">{{ $agent->address }}</div>
                        </div>
                    </div>
                    @endif
                    <div class="info-row">
                        <div class="info-row__icon">
                            <svg viewBox="0 0 24 24"><circle cx="12" cy="12" r="10"/><polyline points="12 6 12 12 16 14"/></svg>
                        </div>
                        <div>
                            <div class="info-row__label">Member Since</div>
                            <div class="info-row__value info-row__value--mono">
                                {{ $agent->created_at->format('d M Y') }}
                            </div>
                        </div>
                    </div>
                    <div class="info-row">
                        <div class="info-row__icon">
                            <svg viewBox="0 0 24 24"><polyline points="22 11 12 2 2 11"/><rect x="7" y="11" width="10" height="11" rx="1"/></svg>
                        </div>
                        <div>
                            <div class="info-row__label">Status</div>
                            <div class="info-row__value" style="margin-top:2px;">
                                <span class="badge {{ $agent->is_active ? 'badge-active' : 'badge-inactive' }}">
                                    {{ $agent->is_active ? 'Active' : 'Inactive' }}
                                </span>
                            </div>
                        </div>
                    </div>
                </div>

            </div>
            <div class="profile-card__foot">
                <a href="{{ route('admin.agents.edit', $agent) }}" class="action-btn btn--ghost" style="flex:1;justify-content:center;">
                    <svg viewBox="0 0 24 24"><path d="M11 4H4a2 2 0 0 0-2 2v14a2 2 0 0 0 2 2h14a2 2 0 0 0 2-2v-7"/><path d="M18.5 2.5a2.121 2.121 0 0 1 3 3L12 15l-4 1 1-4 9.5-9.5z"/></svg>
                    Edit
                </a>
            </div>
        </div>

        {{-- Performance Card --}}
        <div class="stats-card">
            <div class="stats-card__head">
                <div class="stats-card__title">
                    <svg viewBox="0 0 24 24"><line x1="18" y1="20" x2="18" y2="10"/><line x1="12" y1="20" x2="12" y2="4"/><line x1="6" y1="20" x2="6" y2="14"/></svg>
                    Performance
                </div>
                <span style="font-size:0.78rem;color:var(--text-muted);font-family:var(--font-mono);">
                    {{ $stats['total'] }} total
                </span>
            </div>
            <div class="stats-card__body">
                <div class="perf-grid">

                    <div class="perf-stat" style="--accent:#888884;">
                        <div class="perf-stat__num" data-target="{{ $stats['total'] }}">0</div>
                        <div class="perf-stat__lbl">Total</div>
                    </div>

                    <div class="perf-stat" style="--accent:#16a34a;">
                        <div class="perf-stat__num" data-target="{{ $stats['delivered'] }}">0</div>
                        <div class="perf-stat__lbl">Delivered</div>
                    </div>

                    <div class="perf-stat" style="--accent:#d97706;">
                        <div class="perf-stat__num" data-target="{{ $stats['in_transit'] }}">0</div>
                        <div class="perf-stat__lbl">In Transit</div>
                    </div>

                    <div class="perf-stat" style="--accent:#7c3aed;">
                        <div class="perf-stat__num" data-target="{{ $stats['pending'] }}">0</div>
                        <div class="perf-stat__lbl">Pending</div>
                    </div>

                    <div class="perf-stat" style="--accent:#a8a29e;">
                        <div class="perf-stat__num" data-target="{{ $stats['returned'] }}">0</div>
                        <div class="perf-stat__lbl">Returned</div>
                    </div>

                    <div class="perf-stat" style="--accent:#dc2626;">
                        <div class="perf-stat__num" data-target="{{ $stats['cancelled'] }}">0</div>
                        <div class="perf-stat__lbl">Cancelled</div>
                    </div>

                </div>

                {{-- Delivery rate bar --}}
                @php
                    $rate = $stats['total'] > 0
                        ? round(($stats['delivered'] / $stats['total']) * 100)
                        : 0;
                @endphp
                <div class="rate-bar-wrap">
                    <div class="rate-bar-label">
                        <span>Delivery Success Rate</span>
                        <strong id="rate-pct">0%</strong>
                    </div>
                    <div class="rate-bar-track">
                        <div class="rate-bar-fill" id="rate-fill"></div>
                    </div>
                </div>
            </div>
        </div>

    </div>

    {{-- ── Recent Shipments ── --}}
    <div class="table-card">

        <div class="table-card__head">
            <div class="table-card__title">
                <svg viewBox="0 0 24 24"><path d="M21 10V8a2 2 0 0 0-2-2H5a2 2 0 0 0-2 2v10a2 2 0 0 0 2 2h14a2 2 0 0 0 2-2v-2"/><polyline points="7 8 12 13 17 8"/><line x1="12" y1="13" x2="12" y2="21"/></svg>
                Recent Shipments
            </div>
            <a href="{{ route('admin.shipments.index', ['agent' => $agent->id]) }}" class="link-subtle">
                View all
                <svg viewBox="0 0 24 24"><line x1="5" y1="12" x2="19" y2="12"/><polyline points="12 5 19 12 12 19"/></svg>
            </a>
        </div>

        <div class="table-scroll">
            <table class="dash-table">
                <thead>
                    <tr>
                        <th>Consignment</th>
                        <th class="col-sender">Sender</th>
                        <th class="col-receiver">Receiver</th>
                        <th>Route</th>
                        <th>Status</th>
                        <th class="col-date">Date</th>
                        <th></th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($recentShipments as $s)
                    <tr>
                        <td><span class="cell-consignment">{{ $s->consignment_no }}</span></td>
                        <td class="col-sender">
                            <div class="cell-name">{{ $s->sender?->name ?? '—' }}</div>
                        </td>
                        <td class="col-receiver">
                            <div class="cell-name">{{ $s->receiver?->name ?? '—' }}</div>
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
                        <td class="col-date">
                            <span class="cell-date">{{ $s->created_at->format('d M Y') }}</span>
                        </td>
                        <td>
                            <a href="{{ route('admin.shipments.show', $s) }}" class="btn-row">
                                View
                                <svg viewBox="0 0 24 24"><line x1="5" y1="12" x2="19" y2="12"/><polyline points="12 5 19 12 12 19"/></svg>
                            </a>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="7">
                            <div class="empty-state">
                                <div class="empty-state__icon">
                                    <svg viewBox="0 0 24 24"><path d="M21 10V8a2 2 0 0 0-2-2H5a2 2 0 0 0-2 2v10a2 2 0 0 0 2 2h14"/></svg>
                                </div>
                                <p>No shipments assigned to this agent yet</p>
                            </div>
                        </td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <div class="table-card__foot">
            <span class="table-card__count">
                Showing {{ count($recentShipments) }} recent records
            </span>
            <a href="{{ route('admin.shipments.index', ['agent' => $agent->id]) }}" class="link-subtle">
                All shipments
                <svg viewBox="0 0 24 24"><line x1="5" y1="12" x2="19" y2="12"/><polyline points="12 5 19 12 12 19"/></svg>
            </a>
        </div>

    </div>

</div>

<script>
(function () {

    /* ── Animated counters ── */
    const nums     = document.querySelectorAll('.perf-stat__num[data-target]');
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

    /* ── Delivery rate bar ── */
    const rate    = {{ $rate }};
    const fill    = document.getElementById('rate-fill');
    const ratePct = document.getElementById('rate-pct');

    function animateRate() {
        const start = performance.now();
        const tick  = now => {
            const p = Math.min((now - start) / 1000, 1);
            const v = Math.round(easeOut(p) * rate);
            if (fill)    fill.style.width = v + '%';
            if (ratePct) ratePct.textContent = v + '%';
            if (p < 1) requestAnimationFrame(tick);
        };
        requestAnimationFrame(tick);
    }

    /* ── IntersectionObserver ── */
    let rateAnimated = false;

    const io = new IntersectionObserver(entries => {
        entries.forEach(e => {
            if (!e.isIntersecting) return;

            if (e.target.classList.contains('perf-stat__num')) {
                runCounter(e.target);
                io.unobserve(e.target);
            }

            if (e.target.classList.contains('rate-bar-fill') && !rateAnimated) {
                rateAnimated = true;
                animateRate();
                io.unobserve(e.target);
            }
        });
    }, { threshold: 0.25 });

    nums.forEach(el => io.observe(el));
    if (fill) io.observe(fill);

})();
</script>

@endsection