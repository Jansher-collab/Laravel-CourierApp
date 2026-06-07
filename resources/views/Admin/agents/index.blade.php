@extends('layouts.admin')
@section('title', 'Agents')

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

    /* ── Reset layout globals for this page ── */
table { background: transparent; }
th, td { padding: unset; border-bottom: unset; }
th { background: unset; font-size: unset; text-transform: unset; letter-spacing: unset; color: unset; font-weight: unset; border-bottom: unset; }
td { color: unset; }
tbody tr:hover td { background: unset; }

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

    /* ── Filter Card ── */
    .filter-card {
        background: var(--card-bg);
        border: 1px solid var(--border);
        border-radius: var(--radius-lg);
        padding: 1.25rem 1.5rem;
        margin-bottom: 1.25rem;
        box-shadow: var(--shadow-sm);
        animation: fadeUp 0.45s ease 0.05s both;
    }

    .filter-grid {
        display: grid;
        grid-template-columns: 2fr 1fr 1fr auto;
        gap: 0.75rem;
        align-items: end;
    }

    .filter-field { display: flex; flex-direction: column; gap: 0.35rem; }

    .filter-field label {
        font-size: 0.7rem;
        font-weight: 600;
        text-transform: uppercase;
        letter-spacing: 0.07em;
        color: var(--text-muted);
    }

    .filter-field input,
    .filter-field select {
        font-family: var(--font);
        font-size: 0.845rem;
        color: var(--text-primary);
        background: var(--muted-bg);
        border: 1px solid var(--border);
        border-radius: var(--radius-sm);
        padding: 0.55rem 0.85rem;
        outline: none;
        transition: border-color 0.15s, box-shadow 0.15s;
        width: 100%;
        appearance: none;
        -webkit-appearance: none;
    }

    .filter-field input:focus,
    .filter-field select:focus {
        border-color: var(--border-strong);
        box-shadow: 0 0 0 3px rgba(0,0,0,0.05);
        background: var(--card-bg);
    }

    .filter-actions { display: flex; gap: 0.5rem; align-items: flex-end; }

    /* ── Table Card ── */
    .table-card {
        background: var(--card-bg);
        border: 1px solid var(--border);
        border-radius: var(--radius-lg);
        overflow: hidden;
        box-shadow: var(--shadow-sm);
        animation: fadeUp 0.5s ease 0.1s both;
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

    .table-card__count-pill {
        font-size: 0.75rem;
        font-family: var(--font-mono);
        color: var(--text-muted);
        background: var(--muted-bg);
        border: 1px solid var(--border);
        padding: 0.25rem 0.7rem;
        border-radius: 999px;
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
        padding: 0.95rem 1.4rem;
        vertical-align: middle;
    }

    .cell-code {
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

    .cell-muted {
        font-size: 0.82rem;
        color: var(--text-secondary);
    }

    .cell-mono {
        font-family: var(--font-mono);
        font-size: 0.78rem;
        color: var(--text-muted);
    }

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

    .badge-active   { background: #edfaf3; color: #166534; border-color: #bbf7d0; }
    .badge-inactive { background: #f5f5f3; color: #57534e; border-color: #e0ddd8; }

    /* ── Row actions ── */
    .row-actions { display: flex; align-items: center; gap: 0.4rem; flex-wrap: nowrap; }

    .btn-row {
        display: inline-flex;
        align-items: center;
        gap: 0.35rem;
        font-size: 0.775rem;
        font-weight: 500;
        padding: 0.35rem 0.8rem;
        border-radius: var(--radius-sm);
        background: var(--muted-bg);
        color: var(--text-secondary);
        text-decoration: none;
        border: 1px solid var(--border);
        transition: all 0.16s ease;
        white-space: nowrap;
        font-family: var(--font);
        cursor: pointer;
        line-height: 1;
    }

    .btn-row svg {
        width: 11px; height: 11px;
        stroke: currentColor; fill: none;
        stroke-width: 2.2; stroke-linecap: round; stroke-linejoin: round;
    }

    .btn-row:hover {
        background: var(--text-primary);
        color: #fff;
        border-color: var(--text-primary);
    }

    .btn-row--warn:hover  { background: #b45309; border-color: #b45309; color: #fff; }
    .btn-row--success:hover { background: #166534; border-color: #166534; color: #fff; }
    .btn-row--danger:hover  { background: #b91c1c; border-color: #b91c1c; color: #fff; }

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
        padding: 0.95rem 1.6rem;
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

    /* ── Pagination override ── */
    .pagination-wrap {
        display: flex;
        justify-content: flex-end;
    }

    .pagination-wrap nav { font-family: var(--font); font-size: 0.835rem; }

    /* ── Keyframes ── */
    @keyframes fadeUp {
        from { opacity: 0; transform: translateY(12px); }
        to   { opacity: 1; transform: translateY(0); }
    }

    /* ── Responsive ── */
    @media (max-width: 1100px) {
        .page { padding: 2rem 2rem 4rem; }
        .filter-grid { grid-template-columns: 1fr 1fr; }
        .filter-actions { grid-column: span 2; }
    }

    @media (max-width: 768px) {
        .page { padding: 1.5rem 1.25rem 3rem; }
        .filter-grid { grid-template-columns: 1fr 1fr; }
        .dash-table thead th,
        .dash-table td { padding: 0.85rem 1rem; }
        .col-region, .col-email { display: none; }
    }

    @media (max-width: 540px) {
        .page { padding: 1.25rem 1rem 3rem; }
        .filter-grid { grid-template-columns: 1fr; }
        .filter-actions { grid-column: span 1; }
        .page-header__title { font-size: 1.35rem; }
        .col-phone { display: none; }
        .btn-label { display: none; }
        .action-btn { padding: 0.58rem 0.85rem; }
    }
</style>

<div class="page">

   {{-- ── Header ── --}}
<div class="page-header">
    <div>
        <h1 class="page-header__title">Agents</h1>
        <p class="page-header__sub">{{ $agents->total() }} agent{{ $agents->total() !== 1 ? 's' : '' }} registered</p>
    </div>
    <div style="display:flex;align-items:center;gap:0.6rem;flex-wrap:wrap;">
        @if(($counts['pending'] ?? 0) > 0)
        <a href="{{ route('admin.agents.approvals', ['filter' => 'pending']) }}"
           style="display:inline-flex;align-items:center;gap:0.5rem;padding:0.58rem 1.15rem;border-radius:12px;font-size:0.835rem;font-weight:500;font-family:var(--font);text-decoration:none;border:1px solid #fde68a;background:#fef9ec;color:#b45309;transition:all 0.18s;white-space:nowrap;">
            <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><circle cx="12" cy="12" r="10"/><polyline points="12 6 12 12 16 14"/></svg>
            {{ $counts['pending'] }} Pending Approval{{ $counts['pending'] !== 1 ? 's' : '' }}
        </a>
        @endif
        <a href="{{ route('admin.agents.approvals') }}" class="action-btn btn--ghost">
            All Approvals
        </a>
        <a href="{{ route('admin.agents.create') }}" class="action-btn btn--primary">
            <svg viewBox="0 0 24 24"><line x1="12" y1="5" x2="12" y2="19"/><line x1="5" y1="12" x2="19" y2="12"/></svg>
            <span class="btn-label">New Agent</span>
        </a>
    </div>
</div>

    {{-- ── Filters ── --}}
    <div class="filter-card">
        <form method="GET" action="{{ route('admin.agents.index') }}">
            <div class="filter-grid">
                <div class="filter-field">
                    <label>Search</label>
                    <input type="text" name="search" value="{{ request('search') }}"
                           placeholder="Name / Code / Phone / City">
                </div>
                <div class="filter-field">
                    <label>City</label>
                    <select name="city">
                        <option value="">All Cities</option>
                        @foreach($cities as $city)
                        <option value="{{ $city }}" {{ request('city') == $city ? 'selected' : '' }}>{{ $city }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="filter-field">
                    <label>Status</label>
                    <select name="status">
                        <option value="">All Statuses</option>
                        <option value="active"   {{ request('status') == 'active'   ? 'selected' : '' }}>Active</option>
                        <option value="inactive" {{ request('status') == 'inactive' ? 'selected' : '' }}>Inactive</option>
                    </select>
                </div>
                <div class="filter-actions">
                    <button type="submit" class="action-btn btn--primary">
                        <svg viewBox="0 0 24 24"><circle cx="11" cy="11" r="8"/><line x1="21" y1="21" x2="16.65" y2="16.65"/></svg>
                        <span class="btn-label">Filter</span>
                    </button>
                    <a href="{{ route('admin.agents.index') }}" class="action-btn btn--ghost">
                        <svg viewBox="0 0 24 24"><polyline points="1 4 1 10 7 10"/><path d="M3.51 15a9 9 0 1 0 .49-3.51"/></svg>
                        <span class="btn-label">Reset</span>
                    </a>
                </div>
            </div>
        </form>
    </div>

    {{-- ── Table ── --}}
    <div class="table-card">

        <div class="table-card__head">
            <div class="table-card__title">All Agents</div>
            <span class="table-card__count-pill">{{ $agents->total() }} total</span>
        </div>

        <div class="table-scroll">
            <table class="dash-table">
                <thead>
                    <tr>
                        <th>Agent Code</th>
                        <th>Branch Name</th>
                        <th>City</th>
                        <th class="col-region">Region</th>
                        <th class="col-phone">Phone</th>
                        <th class="col-email">Login Email</th>
                        <th>Status</th>
                        <th></th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($agents as $agent)
                    <tr>
                        <td><span class="cell-code">{{ $agent->agent_code }}</span></td>
                        <td>
                            <div class="cell-name">{{ $agent->branch_name }}</div>
                        </td>
                        <td><span class="cell-muted">{{ $agent->city }}</span></td>
                        <td class="col-region"><span class="cell-muted">{{ $agent->region ?? '—' }}</span></td>
                        <td class="col-phone"><span class="cell-mono">{{ $agent->phone }}</span></td>
                        <td class="col-email"><span class="cell-mono">{{ $agent->user?->email }}</span></td>
                        <td>
                            <span class="badge {{ $agent->is_active ? 'badge-active' : 'badge-inactive' }}">
                                {{ $agent->is_active ? 'Active' : 'Inactive' }}
                            </span>
                        </td>
                        <td>
                            <div class="row-actions">
                                <a href="{{ route('admin.agents.show', $agent) }}" class="btn-row">
                                    View
                                    <svg viewBox="0 0 24 24"><line x1="5" y1="12" x2="19" y2="12"/><polyline points="12 5 19 12 12 19"/></svg>
                                </a>
                                <a href="{{ route('admin.agents.edit', $agent) }}" class="btn-row btn-row--warn">
                                    <svg viewBox="0 0 24 24"><path d="M11 4H4a2 2 0 0 0-2 2v14a2 2 0 0 0 2 2h14a2 2 0 0 0 2-2v-7"/><path d="M18.5 2.5a2.121 2.121 0 0 1 3 3L12 15l-4 1 1-4 9.5-9.5z"/></svg>
                                    Edit
                                </a>
                                <form method="POST" action="{{ route('admin.agents.toggleStatus', $agent) }}" style="display:contents;">
                                    @csrf @method('PATCH')
                                    <button type="submit" class="btn-row {{ $agent->is_active ? '' : 'btn-row--success' }}">
                                        @if($agent->is_active)
                                            <svg viewBox="0 0 24 24"><circle cx="12" cy="12" r="10"/><line x1="8" y1="12" x2="16" y2="12"/></svg>
                                            Deactivate
                                        @else
                                            <svg viewBox="0 0 24 24"><circle cx="12" cy="12" r="10"/><line x1="12" y1="8" x2="12" y2="16"/><line x1="8" y1="12" x2="16" y2="12"/></svg>
                                            Activate
                                        @endif
                                    </button>
                                </form>
                                <form method="POST" action="{{ route('admin.agents.destroy', $agent) }}" style="display:contents;"
                                      onsubmit="return confirm('Delete this agent?')">
                                    @csrf @method('DELETE')
                                    <button type="submit" class="btn-row btn-row--danger">
                                        <svg viewBox="0 0 24 24"><polyline points="3 6 5 6 21 6"/><path d="M19 6l-1 14a2 2 0 0 1-2 2H8a2 2 0 0 1-2-2L5 6"/><path d="M10 11v6"/><path d="M14 11v6"/><path d="M9 6V4h6v2"/></svg>
                                        Delete
                                    </button>
                                </form>
                            </div>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="8">
                            <div class="empty-state">
                                <div class="empty-state__icon">
                                    <svg viewBox="0 0 24 24"><path d="M17 21v-2a4 4 0 0 0-4-4H5a4 4 0 0 0-4 4v2"/><circle cx="9" cy="7" r="4"/><path d="M23 21v-2a4 4 0 0 0-3-3.87"/><path d="M16 3.13a4 4 0 0 1 0 7.75"/></svg>
                                </div>
                                <p>No agents found</p>
                            </div>
                        </td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <div class="table-card__foot">
            <span class="table-card__foot-count">
                Showing {{ $agents->firstItem() }}–{{ $agents->lastItem() }} of {{ $agents->total() }}
            </span>
            <div class="pagination-wrap">
                {{ $agents->withQueryString()->links() }}
            </div>
        </div>

    </div>

</div>

@endsection