@extends('layouts.user')
@section('title', 'Dashboard')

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
    .page-header__title { font-size: 1.6rem; font-weight: 600; letter-spacing: -0.035em; line-height: 1.15; }
    .page-header__sub { margin-top: 0.3rem; font-size: 0.875rem; color: var(--text-secondary); }
    .page-header__sub strong { color: var(--text-primary); font-weight: 500; }
    .dash-pill { display: inline-flex; align-items: center; gap: 0.45rem; font-size: 0.78rem; color: var(--text-muted); background: var(--card-bg); border: 1px solid var(--border); padding: 0.45rem 1rem; border-radius: 999px; font-family: var(--font-mono); white-space: nowrap; box-shadow: var(--shadow-sm); }
    .dash-pill svg { width: 13px; height: 13px; stroke: var(--text-muted); fill: none; stroke-width: 1.8; stroke-linecap: round; stroke-linejoin: round; }

    /* Stats */
    .stats-grid { display: grid; grid-template-columns: repeat(auto-fill, minmax(160px, 1fr)); gap: 0.875rem; margin-bottom: 1.75rem; }
    .stat-card { background: var(--card-bg); border: 1px solid var(--border); border-radius: var(--radius-lg); padding: 1.3rem 1.4rem 1.2rem; position: relative; overflow: hidden; transition: transform 0.22s ease, box-shadow 0.22s ease; animation: fadeUp 0.5s ease both; box-shadow: var(--shadow-sm); cursor: default; }
    .stat-card:hover { transform: translateY(-3px); box-shadow: var(--shadow-md); }
    .stat-card::after { content: ''; position: absolute; inset: 0 0 auto 0; height: 2.5px; background: var(--accent, #d0cfc9); border-radius: var(--radius-lg) var(--radius-lg) 0 0; }
    .stat-card:nth-child(1) { animation-delay: 0.06s; }
    .stat-card:nth-child(2) { animation-delay: 0.10s; }
    .stat-card:nth-child(3) { animation-delay: 0.14s; }
    .stat-card:nth-child(4) { animation-delay: 0.18s; }
    .stat-card__icon { width: 32px; height: 32px; border-radius: var(--radius-sm); background: var(--icon-bg, #f0efe9); display: flex; align-items: center; justify-content: center; margin-bottom: 1rem; }
    .stat-card__icon svg { width: 15px; height: 15px; stroke: var(--icon-clr, #888); fill: none; stroke-width: 1.9; stroke-linecap: round; stroke-linejoin: round; }
    .stat-card__number { font-family: var(--font-mono); font-size: 2rem; font-weight: 500; letter-spacing: -0.04em; color: var(--text-primary); line-height: 1; }
    .stat-card__label { margin-top: 0.4rem; font-size: 0.71rem; color: var(--text-muted); font-weight: 500; text-transform: uppercase; letter-spacing: 0.07em; }

    /* Track bar */
    .track-bar { background: var(--card-bg); border: 1px solid var(--border); border-radius: var(--radius-lg); padding: 1.25rem 1.5rem; margin-bottom: 1.75rem; box-shadow: var(--shadow-sm); animation: fadeUp 0.4s ease 0.1s both; }
    .track-bar__title { font-size: 0.78rem; font-weight: 600; text-transform: uppercase; letter-spacing: 0.07em; color: var(--text-muted); margin-bottom: 0.75rem; }
    .track-bar__form { display: flex; gap: 0.6rem; }
    .track-bar__input-wrap { position: relative; flex: 1; }
    .track-bar__input-wrap svg { position: absolute; left: 0.85rem; top: 50%; transform: translateY(-50%); width: 13px; height: 13px; stroke: var(--text-muted); fill: none; stroke-width: 1.9; stroke-linecap: round; stroke-linejoin: round; pointer-events: none; }
    .track-bar__input { width: 100%; padding: 0.65rem 0.9rem 0.65rem 2.3rem; border: 1px solid var(--border); border-radius: var(--radius-md); background: var(--muted-bg); font-family: var(--font-mono); font-size: 0.845rem; color: var(--text-primary); outline: none; transition: border-color 0.15s, box-shadow 0.15s; }
    .track-bar__input:focus { border-color: var(--border-strong); background: var(--card-bg); box-shadow: 0 0 0 3px rgba(0,0,0,0.05); }
    .track-bar__input::placeholder { color: var(--text-muted); font-family: var(--font); }
    .track-bar__btn { display: inline-flex; align-items: center; gap: 0.5rem; padding: 0.65rem 1.25rem; border-radius: var(--radius-md); font-size: 0.845rem; font-weight: 500; font-family: var(--font); background: var(--text-primary); color: #fff; border: none; cursor: pointer; transition: background 0.16s; white-space: nowrap; }
    .track-bar__btn svg { width: 14px; height: 14px; stroke: currentColor; fill: none; stroke-width: 2; stroke-linecap: round; stroke-linejoin: round; }
    .track-bar__btn:hover { background: #2a2a28; }

    /* Action bar */
    .action-bar { display: flex; gap: 0.6rem; margin-bottom: 1.75rem; flex-wrap: wrap; animation: fadeUp 0.5s ease 0.15s both; }
    .action-btn { display: inline-flex; align-items: center; gap: 0.5rem; padding: 0.58rem 1.15rem; border-radius: var(--radius-md); font-size: 0.835rem; font-weight: 500; font-family: var(--font); text-decoration: none; border: 1px solid transparent; transition: all 0.18s ease; cursor: pointer; white-space: nowrap; line-height: 1; }
    .action-btn svg { width: 14px; height: 14px; stroke: currentColor; fill: none; stroke-width: 2; stroke-linecap: round; stroke-linejoin: round; flex-shrink: 0; }
    .action-btn:active { transform: scale(0.975); }
    .btn--primary { background: var(--text-primary); color: #fff; border-color: var(--text-primary); }
    .btn--primary:hover { background: #2a2a28; }
    .btn--ghost { background: var(--card-bg); color: var(--text-secondary); border-color: var(--border); box-shadow: var(--shadow-sm); }
    .btn--ghost:hover { background: var(--muted-bg); border-color: var(--border-strong); color: var(--text-primary); }

    /* Table card */
    .table-card { background: var(--card-bg); border: 1px solid var(--border); border-radius: var(--radius-lg); overflow: hidden; box-shadow: var(--shadow-sm); animation: fadeUp 0.5s ease 0.2s both; }
    .table-card__head { display: flex; align-items: center; justify-content: space-between; padding: 1.3rem 1.6rem 1.15rem; border-bottom: 1px solid var(--border); gap: 1rem; flex-wrap: wrap; }
    .table-card__title { font-size: 0.95rem; font-weight: 600; letter-spacing: -0.02em; }
    .link-subtle { display: inline-flex; align-items: center; gap: 0.3rem; font-size: 0.8rem; color: var(--text-secondary); text-decoration: none; font-weight: 500; transition: color 0.15s; }
    .link-subtle svg { width: 12px; height: 12px; stroke: currentColor; fill: none; stroke-width: 2.2; stroke-linecap: round; stroke-linejoin: round; transition: transform 0.15s; }
    .link-subtle:hover { color: var(--text-primary); }
    .link-subtle:hover svg { transform: translateX(2px); }
    .table-scroll { overflow-x: auto; -webkit-overflow-scrolling: touch; }
    .dash-table { width: 100%; border-collapse: collapse; font-size: 0.845rem; }
    .dash-table thead tr { background: var(--muted-bg); border-bottom: 1px solid var(--border); }
    .dash-table thead th { padding: 0.7rem 1.4rem; text-align: left; font-size: 0.68rem; text-transform: uppercase; letter-spacing: 0.09em; color: var(--text-muted); font-weight: 600; white-space: nowrap; }
    .dash-table tbody tr { border-bottom: 1px solid var(--border); transition: background 0.12s; }
    .dash-table tbody tr:last-child { border-bottom: none; }
    .dash-table tbody tr:hover { background: var(--muted-bg); }
    .dash-table td { padding: 0.95rem 1.4rem; vertical-align: middle; }
    .cell-mono { font-family: var(--font-mono); font-size: 0.8rem; font-weight: 500; color: var(--text-primary); white-space: nowrap; }
    .cell-sub { font-size: 0.74rem; color: var(--text-muted); font-family: var(--font-mono); margin-top: 2px; }
    .cell-route { display: inline-flex; align-items: center; gap: 0.4rem; white-space: nowrap; font-size: 0.82rem; color: var(--text-secondary); }
    .cell-route svg { width: 11px; height: 11px; stroke: var(--text-muted); fill: none; stroke-width: 2; stroke-linecap: round; stroke-linejoin: round; }

    /* Badges */
    .badge { display: inline-flex; align-items: center; gap: 0.35rem; padding: 0.28rem 0.72rem; border-radius: 999px; font-size: 0.71rem; font-weight: 600; letter-spacing: 0.04em; white-space: nowrap; border: 1px solid transparent; }
    .badge::before { content: ''; width: 5px; height: 5px; border-radius: 50%; background: currentColor; flex-shrink: 0; }
    .badge-pending          { background: #f5f3ff; color: #6d28d9; border-color: #ddd6fe; }
    .badge-picked_up        { background: #eef1fd; color: #3b5bdb; border-color: #d0d8f8; }
    .badge-in_transit       { background: #fef9ec; color: #b45309; border-color: #fde68a; }
    .badge-out_for_delivery { background: #fff3ed; color: #c2410c; border-color: #fdd0b3; }
    .badge-delivered        { background: #edfaf3; color: #166534; border-color: #bbf7d0; }
    .badge-failed           { background: #fef2f2; color: #b91c1c; border-color: #fecaca; }

    /* Row btn */
    .btn-row { display: inline-flex; align-items: center; gap: 0.35rem; font-size: 0.78rem; font-weight: 500; padding: 0.38rem 0.85rem; border-radius: var(--radius-sm); background: var(--muted-bg); color: var(--text-secondary); text-decoration: none; border: 1px solid var(--border); transition: all 0.16s ease; white-space: nowrap; font-family: var(--font); }
    .btn-row svg { width: 11px; height: 11px; stroke: currentColor; fill: none; stroke-width: 2.2; stroke-linecap: round; stroke-linejoin: round; }
    .btn-row:hover { background: var(--text-primary); color: #fff; border-color: var(--text-primary); }

    /* Empty */
    .empty-state { padding: 3.5rem 2rem; text-align: center; }
    .empty-state__icon { width: 42px; height: 42px; border: 1px solid var(--border); border-radius: var(--radius-md); display: flex; align-items: center; justify-content: center; margin: 0 auto 0.9rem; background: var(--muted-bg); }
    .empty-state__icon svg { width: 18px; height: 18px; stroke: var(--text-muted); fill: none; stroke-width: 1.6; stroke-linecap: round; stroke-linejoin: round; }
    .empty-state p { font-size: 0.875rem; color: var(--text-muted); }

    /* Table footer */
    .table-card__foot { padding: 0.95rem 1.6rem; border-top: 1px solid var(--border); background: var(--muted-bg); display: flex; align-items: center; justify-content: space-between; flex-wrap: wrap; gap: 0.5rem; }
    .table-card__count { font-size: 0.775rem; color: var(--text-muted); font-family: var(--font-mono); }

    @keyframes fadeUp { from { opacity: 0; transform: translateY(12px); } to { opacity: 1; transform: translateY(0); } }
    @media (max-width: 1100px) { .page { padding: 2rem 2rem 4rem; } }
    @media (max-width: 768px) { .page { padding: 1.5rem 1.25rem 3rem; } .col-route, .col-date { display: none; } .stats-grid { grid-template-columns: repeat(2, 1fr); } }
    @media (max-width: 540px) { .page { padding: 1.25rem 1rem 3rem; } .page-header__title { font-size: 1.35rem; } .track-bar__form { flex-direction: column; } }
</style>

<div class="page">

    {{-- Header --}}
    <div class="page-header">
        <div>
            <h1 class="page-header__title">Dashboard</h1>
            <p class="page-header__sub">Welcome back, <strong>{{ auth()->user()->name }}</strong></p>
        </div>
        <div class="dash-pill">
            <svg viewBox="0 0 24 24"><rect x="3" y="4" width="18" height="18" rx="2"/><line x1="16" y1="2" x2="16" y2="6"/><line x1="8" y1="2" x2="8" y2="6"/><line x1="3" y1="10" x2="21" y2="10"/></svg>
            <span id="live-date"></span>
        </div>
    </div>

    {{-- Stats --}}
    @php
        $total      = $shipments->count();
        $delivered  = $shipments->where('status', 'delivered')->count();
        $inTransit  = $shipments->whereIn('status', ['in_transit','out_for_delivery','picked_up'])->count();
        $pending    = $shipments->where('status', 'pending')->count();
    @endphp
    <div class="stats-grid">
        <div class="stat-card" style="--accent:#888884;">
            <div class="stat-card__icon" style="--icon-bg:#f0efe9;--icon-clr:#6b6a65;">
                <svg viewBox="0 0 24 24"><rect x="1" y="3" width="15" height="13" rx="1"/><path d="M16 8h4l3 3v5h-7V8z"/><circle cx="5.5" cy="18.5" r="2.5"/><circle cx="18.5" cy="18.5" r="2.5"/></svg>
            </div>
            <div class="stat-card__number" data-target="{{ $total }}">0</div>
            <div class="stat-card__label">Total Shipments</div>
        </div>
        <div class="stat-card" style="--accent:#16a34a;">
            <div class="stat-card__icon" style="--icon-bg:#edfaf3;--icon-clr:#166534;">
                <svg viewBox="0 0 24 24"><polyline points="20 6 9 17 4 12"/></svg>
            </div>
            <div class="stat-card__number" data-target="{{ $delivered }}">0</div>
            <div class="stat-card__label">Delivered</div>
        </div>
        <div class="stat-card" style="--accent:#d97706;">
            <div class="stat-card__icon" style="--icon-bg:#fef9ec;--icon-clr:#b45309;">
                <svg viewBox="0 0 24 24"><rect x="1" y="3" width="15" height="13" rx="1"/><path d="M16 8h4l3 3v5h-7V8z"/><circle cx="5.5" cy="18.5" r="2.5"/><circle cx="18.5" cy="18.5" r="2.5"/></svg>
            </div>
            <div class="stat-card__number" data-target="{{ $inTransit }}">0</div>
            <div class="stat-card__label">In Transit</div>
        </div>
        <div class="stat-card" style="--accent:#6d28d9;">
            <div class="stat-card__icon" style="--icon-bg:#f5f3ff;--icon-clr:#6d28d9;">
                <svg viewBox="0 0 24 24"><circle cx="12" cy="12" r="10"/><polyline points="12 6 12 12 16 14"/></svg>
            </div>
            <div class="stat-card__number" data-target="{{ $pending }}">0</div>
            <div class="stat-card__label">Pending</div>
        </div>
    </div>

    {{-- Track bar --}}
    <div class="track-bar">
        <div class="track-bar__title">Quick Track</div>
        <form method="GET" action="{{ route('user.track') }}" class="track-bar__form">
            <div class="track-bar__input-wrap">
                <svg viewBox="0 0 24 24"><circle cx="11" cy="11" r="8"/><line x1="21" y1="21" x2="16.65" y2="16.65"/></svg>
                <input type="text" name="tracking_number" class="track-bar__input" placeholder="Enter tracking number…">
            </div>
            <button type="submit" class="track-bar__btn">
                <svg viewBox="0 0 24 24"><circle cx="11" cy="11" r="8"/><line x1="21" y1="21" x2="16.65" y2="16.65"/></svg>
                Track
            </button>
        </form>
    </div>

    {{-- Actions --}}
    <div class="action-bar">
        <a href="{{ route('user.shipments') }}" class="action-btn btn--ghost">
            <svg viewBox="0 0 24 24"><rect x="1" y="3" width="15" height="13" rx="1"/><path d="M16 8h4l3 3v5h-7V8z"/><circle cx="5.5" cy="18.5" r="2.5"/><circle cx="18.5" cy="18.5" r="2.5"/></svg>
            All Shipments
        </a>
        <a href="{{ route('user.profile') }}" class="action-btn btn--ghost">
            <svg viewBox="0 0 24 24"><path d="M20 21v-2a4 4 0 0 0-4-4H8a4 4 0 0 0-4 4v2"/><circle cx="12" cy="7" r="4"/></svg>
            My Profile
        </a>
    </div>

    {{-- Recent Shipments --}}
    <div class="table-card">
        <div class="table-card__head">
            <div class="table-card__title">Recent Shipments</div>
            <a href="{{ route('user.shipments') }}" class="link-subtle">
                View all
                <svg viewBox="0 0 24 24"><line x1="5" y1="12" x2="19" y2="12"/><polyline points="12 5 19 12 12 19"/></svg>
            </a>
        </div>
        <div class="table-scroll">
            <table class="dash-table">
                <thead>
                    <tr>
                        <th>Tracking #</th>
                        <th class="col-route">Route</th>
                        <th>Status</th>
                        <th class="col-date">Date</th>
                        <th></th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($shipments->take(8) as $s)
                    <tr>
                        <td><span class="cell-mono">{{ $s->consignment_no }}</span></td>
                        <td class="col-route">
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
                        <td class="col-date"><span class="cell-mono" style="color:var(--text-muted);">{{ $s->created_at->format('d M Y') }}</span></td>
                        <td>
                            <a href="{{ route('user.track.search', ['consignment_no' => $s->consignment_no]) }}" class="btn-row">
                                Track
                                <svg viewBox="0 0 24 24"><line x1="5" y1="12" x2="19" y2="12"/><polyline points="12 5 19 12 12 19"/></svg>
                            </a>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="5">
                            <div class="empty-state">
                                <div class="empty-state__icon">
                                    <svg viewBox="0 0 24 24"><rect x="1" y="3" width="15" height="13" rx="1"/><path d="M16 8h4l3 3v5h-7V8z"/></svg>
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
            <span class="table-card__count">Showing {{ min($shipments->count(), 8) }} recent records</span>
            <a href="{{ route('user.shipments') }}" class="link-subtle">
                All shipments
                <svg viewBox="0 0 24 24"><line x1="5" y1="12" x2="19" y2="12"/><polyline points="12 5 19 12 12 19"/></svg>
            </a>
        </div>
    </div>

</div>

<script>
(function () {
    const dateEl = document.getElementById('live-date');
    if (dateEl) dateEl.textContent = new Date().toLocaleDateString('en-GB', { weekday: 'short', day: 'numeric', month: 'short', year: 'numeric' });

    const counters = document.querySelectorAll('.stat-card__number[data-target]');
    const DURATION = 850;
    const easeOut = t => 1 - Math.pow(1 - t, 3);
    function runCounter(el) {
        const target = parseInt(el.dataset.target, 10);
        if (!target) { el.textContent = '0'; return; }
        const start = performance.now();
        const tick = now => {
            const p = Math.min((now - start) / DURATION, 1);
            el.textContent = Math.round(easeOut(p) * target).toLocaleString();
            if (p < 1) requestAnimationFrame(tick);
        };
        requestAnimationFrame(tick);
    }
    const io = new IntersectionObserver(entries => {
        entries.forEach(e => { if (e.isIntersecting) { runCounter(e.target); io.unobserve(e.target); } });
    }, { threshold: 0.25 });
    counters.forEach(el => io.observe(el));
})();
</script>
@endsection