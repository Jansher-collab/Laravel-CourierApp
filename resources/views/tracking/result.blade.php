<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{ $shipment->consignment_no }} — Tracking</title>
    <style>
        * { box-sizing: border-box; margin: 0; padding: 0; }
        body { font-family: system-ui, sans-serif; background: #f0efe9; min-height: 100vh; padding: 2rem; }
        .container { max-width: 640px; margin: 0 auto; }
        .logo { font-size: 1rem; font-weight: 600; color: #111; margin-bottom: 1.5rem; }
        .card { background: #fff; border-radius: 16px; border: 1px solid #e6e5df; padding: 1.75rem; margin-bottom: 1.25rem; box-shadow: 0 2px 8px rgba(0,0,0,0.06); }
        .card-title { font-size: 0.7rem; font-weight: 600; text-transform: uppercase; letter-spacing: 0.07em; color: #b0aea8; margin-bottom: 1rem; }
        .consignment { font-size: 1.4rem; font-weight: 600; color: #111; margin-bottom: 0.25rem; }
        .badge { display: inline-block; padding: 0.3rem 0.75rem; border-radius: 999px; font-size: 0.78rem; font-weight: 600; }
        .badge-booked { background: #eff6ff; color: #1d4ed8; }
        .badge-in_transit { background: #fefce8; color: #a16207; }
        .badge-out_for_delivery { background: #fff7ed; color: #c2410c; }
        .badge-delivered { background: #f0fdf4; color: #15803d; }
        .badge-returned { background: #fef2f2; color: #b91c1c; }
        .badge-cancelled { background: #f9fafb; color: #6b7280; }
        .info-grid { display: grid; grid-template-columns: 1fr 1fr; gap: 1rem; }
        .info-item label { font-size: 0.7rem; text-transform: uppercase; letter-spacing: 0.06em; color: #b0aea8; display: block; margin-bottom: 0.2rem; }
        .info-item span { font-size: 0.875rem; color: #111; font-weight: 500; }
        .timeline { list-style: none; position: relative; padding-left: 1.5rem; }
        .timeline::before { content: ''; position: absolute; left: 0.4rem; top: 0; bottom: 0; width: 2px; background: #e6e5df; }
        .timeline li { position: relative; padding-bottom: 1.25rem; }
        .timeline li:last-child { padding-bottom: 0; }
        .timeline li::before { content: ''; position: absolute; left: -1.1rem; top: 4px; width: 10px; height: 10px; border-radius: 50%; background: #111; border: 2px solid #fff; box-shadow: 0 0 0 2px #111; }
        .timeline li:not(:first-child)::before { background: #e6e5df; box-shadow: 0 0 0 2px #e6e5df; }
        .tl-status { font-size: 0.835rem; font-weight: 600; color: #111; }
        .tl-meta { font-size: 0.78rem; color: #6b6a65; margin-top: 0.15rem; }
        .back-link { display: inline-block; margin-bottom: 1.25rem; font-size: 0.85rem; color: #6b6a65; text-decoration: none; }
        .back-link:hover { color: #111; }
    </style>
</head>
<body>
    <div class="container">
        <div class="logo"> Courier Management System</div>
        <a href="{{ url('/track') }}" class="back-link">← Track another shipment</a>

        <div class="card">
            <div class="card-title">Shipment</div>
            <div class="consignment">{{ $shipment->consignment_no }}</div>
            <div style="margin-top:0.5rem;">
                <span class="badge badge-{{ $shipment->status }}">
                    {{ ucwords(str_replace('_', ' ', $shipment->status)) }}
                </span>
            </div>
        </div>

        <div class="card">
            <div class="card-title">Details</div>
            <div class="info-grid">
                <div class="info-item">
                    <label>From</label>
                    <span>{{ $shipment->origin_city }}</span>
                </div>
                <div class="info-item">
                    <label>To</label>
                    <span>{{ $shipment->destination_city }}</span>
                </div>
                <div class="info-item">
                    <label>Type</label>
                    <span>{{ ucfirst($shipment->shipment_type) }}</span>
                </div>
                <div class="info-item">
                    <label>Expected Delivery</label>
                    <span>{{ optional($shipment->expected_delivery)->format('d M Y') ?? '—' }}</span>
                </div>
            </div>
        </div>

        <div class="card">
            <div class="card-title">Tracking Timeline</div>
            <ul class="timeline">
                @foreach($shipment->statuses->sortByDesc('created_at') as $status)
                <li>
                    <div class="tl-status">{{ ucwords(str_replace('_', ' ', $status->status)) }}</div>
                    <div class="tl-meta">
                        {{ $status->location ? $status->location . ' · ' : '' }}
                        {{ $status->created_at->format('d M Y H:i') }}
                        @if($status->remarks) · {{ $status->remarks }} @endif
                    </div>
                </li>
                @endforeach
            </ul>
        </div>
    </div>
</body>
</html>