@extends('layouts.app')
@section('title', 'SMS / Email Logs')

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
    }
    .page { font-family: var(--font); background: var(--page-bg); min-height: 100vh; padding: 2.25rem 2.5rem 4rem; color: var(--text-primary); }

    /* Header */
    .page-header { display: flex; align-items: flex-start; justify-content: space-between; gap: 1rem; margin-bottom: 1.75rem; flex-wrap: wrap; animation: fadeUp 0.4s ease both; }
    .page-header__title { font-size: 1.6rem; font-weight: 600; letter-spacing: -0.035em; line-height: 1.15; }
    .page-header__sub { margin-top: 0.3rem; font-size: 0.875rem; color: var(--text-secondary); }

    /* Stats row */
    .stats-row { display: grid; grid-template-columns: repeat(3, 1fr); gap: 0.875rem; margin-bottom: 1.5rem; animation: fadeUp 0.4s ease 0.05s both; }
    .stat-mini { background: var(--card-bg); border: 1px solid var(--border); border-radius: var(--radius-lg); padding: 1.1rem 1.25rem; box-shadow: var(--shadow-sm); position: relative; overflow: hidden; }
    .stat-mini::after { content: ''; position: absolute; inset: 0 0 auto 0; height: 2.5px; background: var(--accent, #d0cfc9); border-radius: var(--radius-lg) var(--radius-lg) 0 0; }
    .stat-mini__num { font-family: var(--font-mono); font-size: 1.8rem; font-weight: 500; letter-spacing: -0.04em; line-height: 1; }
    .stat-mini__label { font-size: 0.7rem; text-transform: uppercase; letter-spacing: 0.07em; color: var(--text-muted); font-weight: 600; margin-top: 0.35rem; }

    /* Filter bar */
    .filter-bar { background: var(--card-bg); border: 1px solid var(--border); border-radius: var(--radius-lg); padding: 1rem 1.25rem; margin-bottom: 1.25rem; display: flex; gap: 0.75rem; flex-wrap: wrap; align-items: center; box-shadow: var(--shadow-sm); animation: fadeUp 0.4s ease 0.08s both; }
    .filter-bar form { display: flex; gap: 0.75rem; flex-wrap: wrap; width: 100%; align-items: center; }
    .search-wrap { position: relative; flex: 1; min-width: 200px; }
    .search-wrap svg { position: absolute; left: 0.85rem; top: 50%; transform: translateY(-50%); width: 13px; height: 13px; stroke: var(--text-muted); fill: none; stroke-width: 1.9; stroke-linecap: round; stroke-linejoin: round; pointer-events: none; }
    .search-wrap input { width: 100%; padding: 0.6rem 0.9rem 0.6rem 2.3rem; border: 1px solid var(--border); border-radius: var(--radius-md); background: var(--muted-bg); font-family: var(--font); font-size: 0.845rem; color: var(--text-primary); outline: none; transition: border-color 0.15s, box-shadow 0.15s; }
    .search-wrap input:focus { border-color: var(--border-strong); background: var(--card-bg); box-shadow: 0 0 0 3px rgba(0,0,0,0.05); }
    .search-wrap input::placeholder { color: var(--text-muted); }
    .filter-select { padding: 0.6rem 0.9rem; border: 1px solid var(--border); border-radius: var(--radius-md); background: var(--muted-bg); font-family: var(--font); font-size: 0.845rem; color: var(--text-primary); outline: none; cursor: pointer; -webkit-appearance: none; min-width: 130px; }
    .filter-select:focus { border-color: var(--border-strong); background: var(--card-bg); }
    .filter-btn { padding: 0.6rem 1.1rem; border-radius: var(--radius-md); font-size: 0.835rem; font-weight: 500; font-family: var(--font); border: 1px solid var(--border); background: var(--text-primary); color: #fff; cursor: pointer; transition: all 0.16s; white-space: nowrap; }
    .filter-btn:hover { background: #2a2a28; }
    .filter-reset { font-size: 0.8rem; color: var(--text-muted); text-decoration: none; font-family: var(--font); transition: color 0.15s; white-space: nowrap; }
    .filter-reset:hover { color: var(--text-secondary); }

    /* Table card */
    .table-card { background: var(--card-bg); border: 1px solid var(--border); border-radius: var(--radius-lg); overflow: hidden; box-shadow: var(--shadow-sm); animation: fadeUp 0.5s ease 0.12s both; }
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
    .cell-subject { font-size: 0.845rem; font-weight: 500; color: var(--text-primary); }
    .cell-sub { font-size: 0.74rem; color: var(--text-muted); font-family: var(--font-mono); margin-top: 2px; }

    /* Type badge */
    .type-badge { display: inline-flex; align-items: center; gap: 0.3rem; padding: 0.22rem 0.65rem; border-radius: var(--radius-sm); font-size: 0.7rem; font-weight: 600; letter-spacing: 0.05em; text-transform: uppercase; border: 1px solid transparent; }
    .type-badge svg { width: 10px; height: 10px; stroke: currentColor; fill: none; stroke-width: 2; stroke-linecap: round; stroke-linejoin: round; }
    .type-sms   { background: #f5f3ff; color: #6d28d9; border-color: #ddd6fe; }
    .type-email { background: #eef1fd; color: #3b5bdb; border-color: #d0d8f8; }

    /* Status badge */
    .status-badge { display: inline-flex; align-items: center; gap: 0.35rem; padding: 0.28rem 0.72rem; border-radius: 999px; font-size: 0.71rem; font-weight: 600; letter-spacing: 0.04em; white-space: nowrap; border: 1px solid transparent; }
    .status-badge::before { content: ''; width: 5px; height: 5px; border-radius: 50%; background: currentColor; flex-shrink: 0; }
    .status-sent   { background: #edfaf3; color: #166534; border-color: #bbf7d0; }
    .status-failed { background: #fef2f2; color: #b91c1c; border-color: #fecaca; }
    .status-pending { background: #fef9ec; color: #b45309; border-color: #fde68a; }

    /* Expand row */
    .expand-btn { display: inline-flex; align-items: center; gap: 0.3rem; font-size: 0.76rem; font-weight: 500; padding: 0.32rem 0.7rem; border-radius: var(--radius-sm); background: var(--muted-bg); color: var(--text-secondary); border: 1px solid var(--border); cursor: pointer; transition: all 0.16s; font-family: var(--font); }
    .expand-btn svg { width: 11px; height: 11px; stroke: currentColor; fill: none; stroke-width: 2.2; stroke-linecap: round; stroke-linejoin: round; transition: transform 0.2s; }
    .expand-btn:hover { background: var(--text-primary); color: #fff; border-color: var(--text-primary); }
    .expand-btn.open svg { transform: rotate(180deg); }
    .message-row { display: none; background: var(--muted-bg); }
    .message-row.open { display: table-row; }
    .message-row td { padding: 0.85rem 1.25rem 0.85rem 2.5rem; }
    .message-body { font-size: 0.82rem; color: var(--text-secondary); line-height: 1.6; font-family: var(--font-mono); background: var(--card-bg); border: 1px solid var(--border); border-radius: var(--radius-md); padding: 0.75rem 1rem; max-width: 600px; }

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
    @media (max-width: 768px) { .page { padding: 1.5rem 1.25rem 3rem; } .stats-row { grid-template-columns: repeat(3, 1fr); } .col-type, .col-recipient { display: none; } }
    @media (max-width: 540px) { .page { padding: 1.25rem 1rem 3rem; } .page-header__title { font-size: 1.35rem; } .stats-row { grid-template-columns: repeat(3, 1fr); gap: 0.5rem; } }
</style>

<div class="page">

    {{-- Header --}}
    <div class="page-header">
        <div>
            <h1 class="page-header__title">SMS / Email Logs</h1>
            <p class="page-header__sub">Notification history for your shipments</p>
        </div>
    </div>

    {{-- Stats --}}
    <div class="stats-row">
        <div class="stat-mini" style="--accent:#888884;">
            <div class="stat-mini__num">{{ $logs->total() }}</div>
            <div class="stat-mini__label">Total Sent</div>
        </div>
        <div class="stat-mini" style="--accent:#16a34a;">
            <div class="stat-mini__num">{{ $sentCount ?? 0 }}</div>
            <div class="stat-mini__label">Delivered</div>
        </div>
        <div class="stat-mini" style="--accent:#dc2626;">
            <div class="stat-mini__num">{{ $failedCount ?? 0 }}</div>
            <div class="stat-mini__label">Failed</div>
        </div>
    </div>

    {{-- Filter --}}
    <div class="filter-bar">
        <form method="GET" action="{{ route('agent.emails.index') }}">
            <div class="search-wrap">
                <svg viewBox="0 0 24 24"><circle cx="11" cy="11" r="8"/><line x1="21" y1="21" x2="16.65" y2="16.65"/></svg>
                <input type="text" name="search" value="{{ request('search') }}" placeholder="Search subject or tracking no…">
            </div>
            <select name="status" class="filter-select">
                <option value="">All Statuses</option>
                <option value="sent"    {{ request('status') === 'sent'    ? 'selected' : '' }}>Sent</option>
                <option value="failed"  {{ request('status') === 'failed'  ? 'selected' : '' }}>Failed</option>
                <option value="pending" {{ request('status') === 'pending' ? 'selected' : '' }}>Pending</option>
            </select>
            
            <button type="submit" class="filter-btn">Filter</button>
            @if(request('search') || request('status') || request('type'))
                <a href="{{ route('agent.emails.index') }}" class="filter-reset">Clear</a>
            @endif
        </form>
    </div>

    {{-- Table --}}
    <div class="table-card">
        <div class="table-card__head">
            <div style="display:flex; align-items:center; gap:0.6rem;">
                <span class="table-card__title">Notification Logs</span>
                <span class="table-card__count-badge">{{ $logs->total() }} total</span>
            </div>
        </div>

        <div class="table-scroll">
            <table class="dash-table">
                <thead>
                    <tr>
                        <th class="col-type">Type</th>
                        <th>Subject / Message</th>
                        <th class="col-recipient">Recipient</th>
                        <th>Shipment</th>
                        <th>Status</th>
                        <th>Sent At</th>
                        <th></th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($logs as $log)
                    <tr>
                        <td class="col-type">
                            @php $logType = str_starts_with($log->subject, 'EMAIL:') ? 'email' : 'sms'; @endphp
                                <span class="type-badge type-{{ $logType }}">
                                 @if($logType === 'email')
                                        <svg viewBox="0 0 24 24"><path d="M4 4h16c1.1 0 2 .9 2 2v12c0 1.1-.9 2-2 2H4c-1.1 0-2-.9-2-2V6c0-1.1.9-2 2-2z"/><polyline points="22,6 12,13 2,6"/></svg>
                                    @else
                                        <svg viewBox="0 0 24 24"><path d="M21 15a2 2 0 0 1-2 2H7l-4 4V5a2 2 0 0 1 2-2h14a2 2 0 0 1 2 2z"/></svg>
                                 @endif
                                    {{ strtoupper($logType) }}
                                </span>
                        </td>
                        <td>
                            <div class="cell-subject">{{ Str::limit($log->subject ?? $log->message, 45) }}</div>
                        </td>
                        <td class="col-recipient">
                                <div class="cell-subject">{{ $log->recipient_name }}</div>
                                <div class="cell-sub">{{ $log->recipient_email }}</div>
                            </td>
                        <td>
                            @if($log->shipment)
                                <a href="{{ route('agent.shipments.show', $log->shipment) }}" style="font-family:var(--font-mono);font-size:0.8rem;color:var(--text-primary);text-decoration:none;font-weight:500;border-bottom:1px dashed var(--border);">
                                    {{ $log->shipment->consignment_no }}
                                </a>
                            @else
                                <span class="cell-mono" style="color:var(--text-muted);">—</span>
                            @endif
                        </td>
                        <td>
                            <span class="status-badge status-{{ $log->status ?? 'sent' }}">
                                {{ ucfirst($log->status ?? 'sent') }}
                            </span>
                        </td>
                        <td>
                            <span class="cell-mono" style="color:var(--text-muted);font-size:0.77rem;">
                                {{ $log->created_at->format('d M Y') }}<br>
                                <span style="font-size:0.72rem;">{{ $log->created_at->format('h:i A') }}</span>
                            </span>
                        </td>
                        <td>
                            @if(!empty($log->message) || !empty($log->body))
                            <button class="expand-btn" onclick="toggleMessage(this, 'msg-{{ $log->id }}')">
                                <svg viewBox="0 0 24 24"><polyline points="6 9 12 15 18 9"/></svg>
                                View
                            </button>
                            @endif
                        </td>
                    </tr>
                    @if(!empty($log->message) || !empty($log->body))
                    <tr class="message-row" id="msg-{{ $log->id }}">
                        <td colspan="7">
                            <div class="message-body">{{ $log->message ?? $log->body }}</div>
                        </td>
                    </tr>
                    @endif
                    @empty
                    <tr>
                        <td colspan="7">
                            <div class="empty-state">
                                <div class="empty-state__icon">
                                    <svg viewBox="0 0 24 24"><path d="M21 15a2 2 0 0 1-2 2H7l-4 4V5a2 2 0 0 1 2-2h14a2 2 0 0 1 2 2z"/></svg>
                                </div>
                                <p>No notification logs found</p>
                            </div>
                        </td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <div class="table-card__foot">
            <span class="table-card__foot-count">
                @if($logs->total() > 0)
                    Showing {{ $logs->firstItem() }}–{{ $logs->lastItem() }} of {{ $logs->total() }}
                @else
                    No records found
                @endif
            </span>
            @if($logs->hasPages())
            <div class="pagination">
                @if($logs->onFirstPage())
                    <span class="disabled">&larr;</span>
                @else
                    <a href="{{ $logs->previousPageUrl() }}">&larr;</a>
                @endif
                @foreach($logs->getUrlRange(1, $logs->lastPage()) as $page => $url)
                    @if($page == $logs->currentPage())
                        <span class="active">{{ $page }}</span>
                    @else
                        <a href="{{ $url }}">{{ $page }}</a>
                    @endif
                @endforeach
                @if($logs->hasMorePages())
                    <a href="{{ $logs->nextPageUrl() }}">&rarr;</a>
                @else
                    <span class="disabled">&rarr;</span>
                @endif
            </div>
            @endif
        </div>
    </div>

</div>

<script>
function toggleMessage(btn, id) {
    const row = document.getElementById(id);
    const isOpen = row.classList.contains('open');
    row.classList.toggle('open', !isOpen);
    btn.classList.toggle('open', !isOpen);
}
</script>

@endsection