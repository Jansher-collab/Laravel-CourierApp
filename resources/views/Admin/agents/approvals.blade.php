@extends('layouts.admin')
@section('title', 'Agent Approvals')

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


    /* ── Reset layout globals for this page ── */
table { background: transparent; }
th, td { padding: unset; border-bottom: unset; }
th { background: unset; font-size: unset; text-transform: unset; letter-spacing: unset; color: unset; font-weight: unset; border-bottom: unset; }
td { color: unset; }
tbody tr:hover td { background: unset; }
    /* ─── Header ─── */
    .page-header { display: flex; align-items: flex-start; justify-content: space-between; margin-bottom: 2rem; gap: 1rem; flex-wrap: wrap; animation: fadeUp 0.4s ease both; }
    .page-header__title { font-size: 1.6rem; font-weight: 600; letter-spacing: -0.035em; line-height: 1.15; }
    .page-header__sub { margin-top: 0.3rem; font-size: 0.875rem; color: var(--text-secondary); }

    /* ─── Stat strip ─── */
    .stats-strip { display: flex; gap: 0.75rem; margin-bottom: 1.5rem; flex-wrap: wrap; animation: fadeUp 0.4s ease 0.06s both; }

    .strip-stat { background: var(--card-bg); border: 1px solid var(--border); border-radius: var(--radius-md); padding: 0.9rem 1.25rem; display: flex; align-items: center; gap: 0.75rem; box-shadow: var(--shadow-sm); flex: 1; min-width: 120px; text-decoration: none; cursor: pointer; transition: box-shadow 0.15s, transform 0.15s; position: relative; overflow: hidden; }
    .strip-stat::after { content: ''; position: absolute; inset: 0 0 auto 0; height: 2.5px; background: var(--accent, #d0cfc9); border-radius: var(--radius-md) var(--radius-md) 0 0; }
    .strip-stat:hover { box-shadow: var(--shadow-md); transform: translateY(-1px); }
.strip-stat.active-filter { box-shadow: 0 0 0 2px var(--border-strong); background: var(--muted-bg); }
    .strip-stat__icon { width: 30px; height: 30px; border-radius: var(--radius-sm); background: var(--icon-bg, #f0efe9); border: 1px solid var(--border); display: flex; align-items: center; justify-content: center; flex-shrink: 0; }
    .strip-stat__icon svg { width: 13px; height: 13px; stroke: var(--icon-clr, #888); fill: none; stroke-width: 1.9; stroke-linecap: round; stroke-linejoin: round; }
    .strip-stat__num { font-family: var(--font-mono); font-size: 1.35rem; font-weight: 500; letter-spacing: -0.04em; line-height: 1; color: var(--text-primary); }
    .strip-stat__lbl { font-size: 0.7rem; color: var(--text-muted); text-transform: uppercase; letter-spacing: 0.07em; font-weight: 500; margin-top: 2px; }

    /* ─── Filter tabs ─── */
    .filter-tabs { display: flex; gap: 0.4rem; margin-bottom: 1.5rem; flex-wrap: wrap; animation: fadeUp 0.4s ease 0.1s both; }
    .filter-tab { display: inline-flex; align-items: center; gap: 0.4rem; padding: 0.45rem 1rem; border-radius: var(--radius-md); font-size: 0.82rem; font-weight: 500; font-family: var(--font); text-decoration: none; border: 1px solid var(--border); background: var(--card-bg); color: var(--text-secondary); transition: all 0.15s; box-shadow: var(--shadow-sm); }
    .filter-tab:hover { background: var(--muted-bg); color: var(--text-primary); }
    .filter-tab.active { background: var(--text-primary); color: #fff; border-color: var(--text-primary); }
    .filter-tab__count { font-family: var(--font-mono); font-size: 0.72rem; background: rgba(255,255,255,0.2); padding: 0.1rem 0.4rem; border-radius: 999px; }
    .filter-tab:not(.active) .filter-tab__count { background: var(--muted-bg); color: var(--text-muted); }

    /* ─── Table card ─── */
    .table-card { background: var(--card-bg); border: 1px solid var(--border); border-radius: var(--radius-lg); overflow: hidden; box-shadow: var(--shadow-sm); animation: fadeUp 0.5s ease 0.14s both; }
    .table-card__head { display: flex; align-items: center; justify-content: space-between; padding: 1.3rem 1.6rem 1.15rem; border-bottom: 1px solid var(--border); gap: 1rem; flex-wrap: wrap; }
    .table-card__title { font-size: 0.95rem; font-weight: 600; letter-spacing: -0.02em; }
    .table-scroll { overflow-x: auto; -webkit-overflow-scrolling: touch; }

    .dash-table { width: 100%; border-collapse: collapse; font-size: 0.845rem; }
    .dash-table thead tr { background: var(--muted-bg); border-bottom: 1px solid var(--border); }
    .dash-table thead th { padding: 0.7rem 1.4rem; text-align: left; font-size: 0.68rem; text-transform: uppercase; letter-spacing: 0.09em; color: var(--text-muted); font-weight: 600; white-space: nowrap; }
    .dash-table tbody tr { border-bottom: 1px solid var(--border); transition: background 0.12s; }
    .dash-table tbody tr:last-child { border-bottom: none; }
    .dash-table tbody tr:hover { background: var(--muted-bg); }
    .dash-table td { padding: 1rem 1.4rem; vertical-align: middle; }

    /* ─── Agent cell ─── */
    .agent-cell { display: flex; align-items: center; gap: 0.75rem; }
    .agent-avatar { width: 36px; height: 36px; border-radius: 50%; background: var(--muted-bg); border: 1px solid var(--border); display: flex; align-items: center; justify-content: center; font-size: 0.72rem; font-weight: 600; color: var(--text-secondary); flex-shrink: 0; }
    .agent-name { font-weight: 500; color: var(--text-primary); font-size: 0.845rem; }
    .agent-email { font-size: 0.74rem; color: var(--text-muted); font-family: var(--font-mono); margin-top: 1px; }

    .cell-mono { font-family: var(--font-mono); font-size: 0.8rem; color: var(--text-secondary); }
    .cell-muted { font-size: 0.82rem; color: var(--text-secondary); }
    .cell-date { font-size: 0.78rem; color: var(--text-muted); font-family: var(--font-mono); white-space: nowrap; }

    /* ─── Badges ─── */
    .badge { display: inline-flex; align-items: center; gap: 0.35rem; padding: 0.28rem 0.72rem; border-radius: 999px; font-size: 0.71rem; font-weight: 600; letter-spacing: 0.04em; white-space: nowrap; border: 1px solid transparent; }
    .badge::before { content: ''; width: 5px; height: 5px; border-radius: 50%; background: currentColor; flex-shrink: 0; }
    .badge-pending  { background: #fef9ec; color: #b45309; border-color: #fde68a; }
    .badge-approved { background: #edfaf3; color: #166534; border-color: #bbf7d0; }
    .badge-rejected { background: #fef2f2; color: #b91c1c; border-color: #fecaca; }

    /* ─── Action buttons ─── */
    .row-actions { display: flex; align-items: center; gap: 0.4rem; }

    .btn-approve {
        display: inline-flex; align-items: center; gap: 0.35rem;
        font-size: 0.78rem; font-weight: 500; padding: 0.4rem 0.9rem;
        border-radius: var(--radius-sm); border: 1px solid #bbf7d0;
        background: #edfaf3; color: #166534; cursor: pointer;
        font-family: var(--font); transition: all 0.15s; white-space: nowrap;
    }
    .btn-approve svg { width: 11px; height: 11px; stroke: currentColor; fill: none; stroke-width: 2.2; stroke-linecap: round; stroke-linejoin: round; }
    .btn-approve:hover { background: #166534; color: #fff; border-color: #166534; }

    .btn-reject {
        display: inline-flex; align-items: center; gap: 0.35rem;
        font-size: 0.78rem; font-weight: 500; padding: 0.4rem 0.9rem;
        border-radius: var(--radius-sm); border: 1px solid #fecaca;
        background: #fef2f2; color: #b91c1c; cursor: pointer;
        font-family: var(--font); transition: all 0.15s; white-space: nowrap;
    }
    .btn-reject svg { width: 11px; height: 11px; stroke: currentColor; fill: none; stroke-width: 2.2; stroke-linecap: round; stroke-linejoin: round; }
    .btn-reject:hover { background: #b91c1c; color: #fff; border-color: #b91c1c; }

    .btn-view { display: inline-flex; align-items: center; gap: 0.35rem; font-size: 0.78rem; font-weight: 500; padding: 0.4rem 0.85rem; border-radius: var(--radius-sm); background: var(--muted-bg); color: var(--text-secondary); text-decoration: none; border: 1px solid var(--border); transition: all 0.16s; white-space: nowrap; font-family: var(--font); }
    .btn-view svg { width: 11px; height: 11px; stroke: currentColor; fill: none; stroke-width: 2.2; stroke-linecap: round; stroke-linejoin: round; transition: transform 0.16s; }
    .btn-view:hover { background: var(--text-primary); color: #fff; border-color: var(--text-primary); }
    .btn-view:hover svg { transform: translateX(1px); }

    /* ─── Empty state ─── */
    .empty-state { padding: 3.5rem 2rem; text-align: center; }
    .empty-state__icon { width: 44px; height: 44px; border: 1px solid var(--border); border-radius: var(--radius-md); display: flex; align-items: center; justify-content: center; margin: 0 auto 0.9rem; background: var(--muted-bg); }
    .empty-state__icon svg { width: 20px; height: 20px; stroke: var(--text-muted); fill: none; stroke-width: 1.6; stroke-linecap: round; stroke-linejoin: round; }
    .empty-state p { font-size: 0.875rem; color: var(--text-muted); }

    /* ─── Table footer ─── */
    .table-card__foot { padding: 0.95rem 1.6rem; border-top: 1px solid var(--border); background: var(--muted-bg); display: flex; align-items: center; justify-content: space-between; flex-wrap: wrap; gap: 0.5rem; }
    .table-card__count { font-size: 0.775rem; color: var(--text-muted); font-family: var(--font-mono); }

    .pagination { display: flex; align-items: center; gap: 0.3rem; }
    .page-btn { display: inline-flex; align-items: center; justify-content: center; width: 30px; height: 30px; border-radius: var(--radius-sm); font-size: 0.78rem; font-weight: 500; font-family: var(--font-mono); background: var(--card-bg); color: var(--text-secondary); border: 1px solid var(--border); text-decoration: none; transition: all 0.15s; }
    .page-btn svg { width: 12px; height: 12px; stroke: currentColor; fill: none; stroke-width: 2.2; stroke-linecap: round; stroke-linejoin: round; }
    .page-btn:hover, .page-btn--active { background: var(--text-primary); color: #fff; border-color: var(--text-primary); }

    @keyframes fadeUp { from { opacity: 0; transform: translateY(12px); } to { opacity: 1; transform: translateY(0); } }

    @media (max-width: 1100px) { .page { padding: 2rem 2rem 4rem; } }
    @media (max-width: 768px) { .page { padding: 1.5rem 1.25rem 3rem; } .dash-table thead th, .dash-table td { padding: 0.85rem 1rem; } .col-date, .col-city { display: none; } }
    @media (max-width: 540px) { .col-code { display: none; } }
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
       <a href="{{ route('admin.agents.approvals') }}" 
   style="display:inline-flex;align-items:center;gap:0.5rem;padding:0.58rem 1.15rem;border-radius:12px;font-size:0.835rem;font-weight:500;font-family:var(--font);text-decoration:none;border:1px solid var(--border);background:var(--card-bg);color:var(--text-secondary);box-shadow:var(--shadow-sm);transition:all 0.18s;">
    All Approvals
</a>

<a href="{{ route('admin.agents.create') }}" 
   style="display:inline-flex;align-items:center;gap:0.5rem;padding:0.58rem 1.15rem;border-radius:12px;font-size:0.835rem;font-weight:500;font-family:var(--font);text-decoration:none;border:1px solid var(--text-primary);background:var(--text-primary);color:#fff;box-shadow:var(--shadow-sm);transition:all 0.18s;">
    <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><line x1="12" y1="5" x2="12" y2="19"/><line x1="5" y1="12" x2="19" y2="12"/></svg>
    New Agent
</a>
    </div>
</div>

    {{-- Stats Strip --}}
    <div class="stats-strip">
        <a href="{{ route('admin.agents.approvals', ['filter' => 'pending']) }}" class="strip-stat {{ $filter === 'pending' ? 'active-filter' : '' }}" style="--accent:#d97706;">
            <div class="strip-stat__icon" style="--icon-bg:#fef9ec;--icon-clr:#b45309;">
                <svg viewBox="0 0 24 24"><circle cx="12" cy="12" r="10"/><polyline points="12 6 12 12 16 14"/></svg>
            </div>
            <div>
                <div class="strip-stat__num">{{ $counts['pending'] }}</div>
                <div class="strip-stat__lbl">Pending</div>
            </div>
        </a>

        <a href="{{ route('admin.agents.approvals', ['filter' => 'approved']) }}" class="strip-stat {{ $filter === 'approved' ? 'active-filter' : '' }}" style="--accent:#16a34a;">
            <div class="strip-stat__icon" style="--icon-bg:#edfaf3;--icon-clr:#166534;">
                <svg viewBox="0 0 24 24"><polyline points="20 6 9 17 4 12"/></svg>
            </div>
            <div>
                <div class="strip-stat__num">{{ $counts['approved'] }}</div>
                <div class="strip-stat__lbl">Approved</div>
            </div>
        </a>

        <a href="{{ route('admin.agents.approvals', ['filter' => 'rejected']) }}" class="strip-stat {{ $filter === 'rejected' ? 'active-filter' : '' }}" style="--accent:#dc2626;">
            <div class="strip-stat__icon" style="--icon-bg:#fef2f2;--icon-clr:#b91c1c;">
                <svg viewBox="0 0 24 24"><circle cx="12" cy="12" r="10"/><line x1="15" y1="9" x2="9" y2="15"/><line x1="9" y1="9" x2="15" y2="15"/></svg>
            </div>
            <div>
                <div class="strip-stat__num">{{ $counts['rejected'] }}</div>
                <div class="strip-stat__lbl">Rejected</div>
            </div>
        </a>

        <a href="{{ route('admin.agents.approvals', ['filter' => 'all']) }}" class="strip-stat {{ $filter === 'all' ? 'active-filter' : '' }}" style="--accent:#888884;">
            <div class="strip-stat__icon" style="--icon-bg:#f0efe9;--icon-clr:#6b6a65;">
                <svg viewBox="0 0 24 24"><path d="M17 21v-2a4 4 0 0 0-4-4H5a4 4 0 0 0-4 4v2"/><circle cx="9" cy="7" r="4"/><path d="M23 21v-2a4 4 0 0 0-3-3.87"/><path d="M16 3.13a4 4 0 0 1 0 7.75"/></svg>
            </div>
            <div>
                <div class="strip-stat__num">{{ $counts['all'] }}</div>
                <div class="strip-stat__lbl">Total</div>
            </div>
        </a>
    </div>

    {{-- Table --}}
    <div class="table-card">
        <div class="table-card__head">
            <div class="table-card__title">
                {{ ucfirst($filter) }} Applications
            </div>
            <span style="font-size:0.78rem;color:var(--text-muted);font-family:var(--font-mono);">
                {{ $agents->total() }} records
            </span>
        </div>

        <div class="table-scroll">
            <table class="dash-table">
                <thead>
                    <tr>
                        <th>Agent</th>
                        <th class="col-code">Code</th>
                        <th>Branch</th>
                        <th class="col-city">City</th>
                        <th>Status</th>
                        <th class="col-date">Applied</th>
                        <th></th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($agents as $agent)
                    <tr>
                        <td>
                            <div class="agent-cell">
                                <div class="agent-avatar">{{ strtoupper(substr($agent->user?->name ?? $agent->branch_name, 0, 2)) }}</div>
                                <div>
                                    <div class="agent-name">{{ $agent->user?->name ?? '—' }}</div>
                                    <div class="agent-email">{{ $agent->user?->email ?? '—' }}</div>
                                </div>
                            </div>
                        </td>
                        <td class="col-code"><span class="cell-mono">{{ $agent->agent_code ?? '—' }}</span></td>
                        <td><span class="cell-muted">{{ $agent->branch_name }}</span></td>
                        <td class="col-city"><span class="cell-muted">{{ $agent->city }}{{ $agent->region ? ', ' . $agent->region : '' }}</span></td>
                        <td><span class="badge badge-{{ $agent->status }}">{{ ucfirst($agent->status) }}</span></td>
                        <td class="col-date"><span class="cell-date">{{ $agent->created_at->format('d M Y') }}</span></td>
                        <td>
                            <div class="row-actions">
                                {{-- Approve --}}
                                @if($agent->status !== 'approved')
                                <form method="POST" action="{{ route('admin.agents.approve', $agent) }}">
                                    @csrf @method('PATCH')
                                    <button type="submit" class="btn-approve" onclick="return confirm('Approve {{ addslashes($agent->branch_name) }}?')">
                                        <svg viewBox="0 0 24 24"><polyline points="20 6 9 17 4 12"/></svg>
                                        Approve
                                    </button>
                                </form>
                                @endif

                                {{-- Reject --}}
                                @if($agent->status !== 'rejected')
                                <form method="POST" action="{{ route('admin.agents.reject', $agent) }}">
                                    @csrf @method('PATCH')
                                    <button type="submit" class="btn-reject" onclick="return confirm('Reject {{ addslashes($agent->branch_name) }}?')">
                                        <svg viewBox="0 0 24 24"><line x1="18" y1="6" x2="6" y2="18"/><line x1="6" y1="6" x2="18" y2="18"/></svg>
                                        Reject
                                    </button>
                                </form>
                                @endif

                                {{-- View --}}
                                <a href="{{ route('admin.agents.show', $agent) }}" class="btn-view">
                                    View
                                    <svg viewBox="0 0 24 24"><line x1="5" y1="12" x2="19" y2="12"/><polyline points="12 5 19 12 12 19"/></svg>
                                </a>
                            </div>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="7">
                            <div class="empty-state">
                                <div class="empty-state__icon">
                                    <svg viewBox="0 0 24 24"><path d="M17 21v-2a4 4 0 0 0-4-4H5a4 4 0 0 0-4 4v2"/><circle cx="9" cy="7" r="4"/></svg>
                                </div>
                                <p>No {{ $filter === 'all' ? '' : $filter }} applications found</p>
                            </div>
                        </td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <div class="table-card__foot">
            <span class="table-card__count">
                @if($agents->total())
                    Showing {{ $agents->firstItem() }}–{{ $agents->lastItem() }} of {{ $agents->total() }}
                @else
                    No records
                @endif
            </span>
            @if($agents->hasPages())
            <div class="pagination">
                @if($agents->onFirstPage())
                    <span class="page-btn" style="opacity:0.35;cursor:default;"><svg viewBox="0 0 24 24"><polyline points="15 18 9 12 15 6"/></svg></span>
                @else
                    <a href="{{ $agents->previousPageUrl() }}" class="page-btn"><svg viewBox="0 0 24 24"><polyline points="15 18 9 12 15 6"/></svg></a>
                @endif
                @foreach($agents->getUrlRange(1, $agents->lastPage()) as $page => $url)
                    <a href="{{ $url }}" class="page-btn {{ $agents->currentPage() === $page ? 'page-btn--active' : '' }}">{{ $page }}</a>
                @endforeach
                @if($agents->hasMorePages())
                    <a href="{{ $agents->nextPageUrl() }}" class="page-btn"><svg viewBox="0 0 24 24"><polyline points="9 18 15 12 9 6"/></svg></a>
                @else
                    <span class="page-btn" style="opacity:0.35;cursor:default;"><svg viewBox="0 0 24 24"><polyline points="9 18 15 12 9 6"/></svg></span>
                @endif
            </div>
            @endif
        </div>
    </div>

</div>
@endsection