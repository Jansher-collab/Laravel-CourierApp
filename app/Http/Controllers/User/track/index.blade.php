@extends('layouts.app')
@section('title', 'Track Shipment')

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

    .page-header { display: flex; align-items: center; gap: 1rem; margin-bottom: 2rem; animation: fadeUp 0.4s ease both; }
    .back-btn { display: inline-flex; align-items: center; justify-content: center; width: 34px; height: 34px; border-radius: var(--radius-md); background: var(--card-bg); border: 1px solid var(--border); color: var(--text-secondary); text-decoration: none; transition: all 0.16s ease; box-shadow: var(--shadow-sm); flex-shrink: 0; }
    .back-btn svg { width: 15px; height: 15px; stroke: currentColor; fill: none; stroke-width: 2; stroke-linecap: round; stroke-linejoin: round; }
    .back-btn:hover { background: var(--muted-bg); border-color: var(--border-strong); transform: translateX(-2px); }
    .page-header__title { font-size: 1.6rem; font-weight: 600; letter-spacing: -0.035em; line-height: 1.15; }
    .page-header__sub { margin-top: 0.3rem; font-size: 0.875rem; color: var(--text-secondary); }

    /* Search card */
    .search-card { background: var(--card-bg); border: 1px solid var(--border); border-radius: var(--radius-lg); padding: 2.5rem 2rem; max-width: 560px; margin: 0 auto; box-shadow: var(--shadow-sm); animation: fadeUp 0.4s ease 0.05s both; text-align: center; }
    .search-card__icon { width: 52px; height: 52px; border-radius: var(--radius-lg); background: var(--muted-bg); border: 1px solid var(--border); display: flex; align-items: center; justify-content: center; margin: 0 auto 1.25rem; }
    .search-card__icon svg { width: 22px; height: 22px; stroke: var(--text-muted); fill: none; stroke-width: 1.7; stroke-linecap: round; stroke-linejoin: round; }
    .search-card__title { font-size: 1.2rem; font-weight: 600; letter-spacing: -0.025em; margin-bottom: 0.4rem; }
    .search-card__sub { font-size: 0.845rem; color: var(--text-muted); margin-bottom: 1.75rem; }
    .search-form { display: flex; gap: 0.6rem; }
    .search-wrap { position: relative; flex: 1; }
    .search-wrap svg { position: absolute; left: 0.85rem; top: 50%; transform: translateY(-50%); width: 13px; height: 13px; stroke: var(--text-muted); fill: none; stroke-width: 1.9; stroke-linecap: round; stroke-linejoin: round; pointer-events: none; }
    .search-input { width: 100%; padding: 0.72rem 0.9rem 0.72rem 2.3rem; border: 1px solid var(--border); border-radius: var(--radius-md); background: var(--muted-bg); font-family: var(--font-mono); font-size: 0.9rem; color: var(--text-primary); outline: none; transition: border-color 0.15s, box-shadow 0.15s; letter-spacing: 0.02em; }
    .search-input:focus { border-color: var(--border-strong); background: var(--card-bg); box-shadow: 0 0 0 3px rgba(0,0,0,0.05); }
    .search-input::placeholder { color: var(--text-muted); font-family: var(--font); letter-spacing: 0; }
    .search-btn { display: inline-flex; align-items: center; gap: 0.5rem; padding: 0.72rem 1.4rem; border-radius: var(--radius-md); font-size: 0.845rem; font-weight: 500; font-family: var(--font); background: var(--text-primary); color: #fff; border: none; cursor: pointer; transition: background 0.16s; white-space: nowrap; }
    .search-btn svg { width: 14px; height: 14px; stroke: currentColor; fill: none; stroke-width: 2; stroke-linecap: round; stroke-linejoin: round; }
    .search-btn:hover { background: #2a2a28; }

    /* Error / info alerts */
    .alert { border-radius: var(--radius-md); padding: 0.8rem 1rem; margin-bottom: 1.5rem; font-size: 0.845rem; display: flex; align-items: center; gap: 0.5rem; animation: fadeUp 0.3s ease both; max-width: 560px; margin-left: auto; margin-right: auto; }
    .alert svg { width: 14px; height: 14px; stroke: currentColor; fill: none; stroke-width: 2; stroke-linecap: round; stroke-linejoin: round; flex-shrink: 0; }
    .alert-error { background: #fef2f2; border: 1px solid #fecaca; color: #b91c1c; }

    /* Recent shipments */
    .recent-section { margin-top: 2.5rem; animation: fadeUp 0.5s ease 0.1s both; }
    .recent-title { font-size: 0.78rem; font-weight: 600; text-transform: uppercase; letter-spacing: 0.07em; color: var(--text-muted); margin-bottom: 0.75rem; }
    .recent-list { display: flex; flex-direction: column; gap: 0.5rem; }
    .recent-item { background: var(--card-bg); border: 1px solid var(--border); border-radius: var(--radius-md); padding: 0.85rem 1.1rem; display: flex; align-items: center; justify-content: space-between; gap: 1rem; transition: box-shadow 0.15s; }
    .recent-item:hover { box-shadow: var(--shadow-sm); }
    .recent-item__no { font-family: var(--font-mono); font-size: 0.845rem; font-weight: 500; color: var(--text-primary); }
    .recent-item__route { font-size: 0.78rem; color: var(--text-muted); margin-top: 2px; display: flex; align-items: center; gap: 0.35rem; }
    .recent-item__route svg { width: 10px; height: 10px; stroke: var(--text-muted); fill: none; stroke-width: 2; stroke-linecap: round; stroke-linejoin: round; }
    .badge { display: inline-flex; align-items: center; gap: 0.35rem; padding: 0.28rem 0.72rem; border-radius: 999px; font-size: 0.71rem; font-weight: 600; letter-spacing: 0.04em; white-space: nowrap; border: 1px solid transparent; }
    .badge::before { content: ''; width: 5px; height: 5px; border-radius: 50%; background: currentColor; flex-shrink: 0; }
    .badge-pending          { background: #f5f3ff; color: #6d28d9; border-color: #ddd6fe; }
    .badge-picked_up        { background: #eef1fd; color: #3b5bdb; border-color: #d0d8f8; }
    .badge-in_transit       { background: #fef9ec; color: #b45309; border-color: #fde68a; }
    .badge-out_for_delivery { background: #fff3ed; color: #c2410c; border-color: #fdd0b3; }
    .badge-delivered        { background: #edfaf3; color: #166534; border-color: #bbf7d0; }
    .badge-failed           { background: #fef2f2; color: #b91c1c; border-color: #fecaca; }
    .badge-booked           { background: #eef1fd; color: #3b5bdb; border-color: #d0d8f8; }
    .btn-track { display: inline-flex; align-items: center; gap: 0.3rem; font-size: 0.76rem; font-weight: 500; padding: 0.35rem 0.75rem; border-radius: var(--radius-sm); background: var(--muted-bg); color: var(--text-secondary); text-decoration: none; border: 1px solid var(--border); transition: all 0.16s; font-family: var(--font); white-space: nowrap; }
    .btn-track svg { width: 10px; height: 10px; stroke: currentColor; fill: none; stroke-width: 2.2; stroke-linecap: round; stroke-linejoin: round; }
    .btn-track:hover { background: var(--text-primary); color: #fff; border-color: var(--text-primary); }

    @keyframes fadeUp { from { opacity: 0; transform: translateY(12px); } to { opacity: 1; transform: translateY(0); } }
    @media (max-width: 768px) { .page { padding: 1.5rem 1.25rem 3rem; } .search-form { flex-direction: column; } }
    @media (max-width: 540px) { .page { padding: 1.25rem 1rem 3rem; } }
</style>

<div class="page">

    <div class="page-header">
        <a href="{{ route('user.dashboard') }}" class="back-btn">
            <svg viewBox="0 0 24 24"><polyline points="15 18 9 12 15 6"/></svg>
        </a>
        <div>
            <h1 class="page-header__title">Track Shipment</h1>
            <p class="page-header__sub">Enter your consignment number to see live status</p>
        </div>
    </div>

    {{-- Error --}}
    @if(session('error'))
    <div class="alert alert-error">
        <svg viewBox="0 0 24 24"><circle cx="12" cy="12" r="10"/><line x1="12" y1="8" x2="12" y2="12"/><line x1="12" y1="16" x2="12.01" y2="16"/></svg>
        {{ session('error') }}
    </div>
    @endif

    {{-- Search --}}
    <div class="search-card">
        <div class="search-card__icon">
            <svg viewBox="0 0 24 24"><circle cx="11" cy="11" r="8"/><line x1="21" y1="21" x2="16.65" y2="16.65"/></svg>
        </div>
        <div class="search-card__title">Track your shipment</div>
        <div class="search-card__sub">Enter your consignment number to get real-time updates</div>
        <form method="POST" action="{{ route('user.track.search') }}" class="search-form">
            @csrf
            <div class="search-wrap">
                <svg viewBox="0 0 24 24"><circle cx="11" cy="11" r="8"/><line x1="21" y1="21" x2="16.65" y2="16.65"/></svg>
                <input
                    type="text"
                    name="consignment_no"
                    value="{{ old('consignment_no') }}"
                    class="search-input"
                    placeholder="e.g. CN-20240001"
                    autofocus
                >
            </div>
            <button type="submit" class="search-btn">
                <svg viewBox="0 0 24 24"><circle cx="11" cy="11" r="8"/><line x1="21" y1="21" x2="16.65" y2="16.65"/></svg>
                Track
            </button>
        </form>
    </div>

    {{-- Recent shipments --}}
    @if(isset($recentShipments) && $recentShipments->count())
    <div class="recent-section">
        <div class="recent-title">Your Recent Shipments</div>
        <div class="recent-list">
            @foreach($recentShipments as $s)
            <div class="recent-item">
                <div>
                    <div class="recent-item__no">{{ $s->consignment_no }}</div>
                    <div class="recent-item__route">
                        {{ $s->origin_city }}
                        <svg viewBox="0 0 24 24"><line x1="5" y1="12" x2="19" y2="12"/><polyline points="12 5 19 12 12 19"/></svg>
                        {{ $s->destination_city }}
                    </div>
                </div>
                <div style="display:flex;align-items:center;gap:0.75rem;">
                    <span class="badge badge-{{ $s->status }}">
                        {{ ucfirst(str_replace('_', ' ', $s->status)) }}
                    </span>
                    <form method="POST" action="{{ route('user.track.search') }}" style="margin:0;">
                        @csrf
                        <input type="hidden" name="consignment_no" value="{{ $s->consignment_no }}">
                        <button type="submit" class="btn-track">
                            Track
                            <svg viewBox="0 0 24 24"><line x1="5" y1="12" x2="19" y2="12"/><polyline points="12 5 19 12 12 19"/></svg>
                        </button>
                    </form>
                </div>
            </div>
            @endforeach
        </div>
    </div>
    @endif

</div>
@endsection