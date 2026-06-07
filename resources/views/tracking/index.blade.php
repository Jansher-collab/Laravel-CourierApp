<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Track Shipment — Courier Management</title>
    <style>
        * { box-sizing: border-box; margin: 0; padding: 0; }
        body { font-family: system-ui, sans-serif; background: #f0efe9; min-height: 100vh; display: flex; align-items: center; justify-content: center; padding: 2rem; }
        .card { background: #fff; border-radius: 16px; border: 1px solid #e6e5df; padding: 2.5rem; width: 100%; max-width: 480px; box-shadow: 0 2px 8px rgba(0,0,0,0.06); }
        .logo { font-size: 1rem; font-weight: 600; color: #111; margin-bottom: 2rem; }
        h1 { font-size: 1.5rem; font-weight: 600; color: #111; margin-bottom: 0.5rem; }
        p { color: #6b6a65; font-size: 0.9rem; margin-bottom: 1.5rem; }
        input { width: 100%; padding: 0.75rem 1rem; border: 1px solid #e6e5df; border-radius: 10px; font-size: 0.9rem; outline: none; background: #f7f6f2; margin-bottom: 1rem; }
        input:focus { border-color: #111; background: #fff; }
        button { width: 100%; padding: 0.75rem; background: #111; color: #fff; border: none; border-radius: 10px; font-size: 0.9rem; font-weight: 500; cursor: pointer; }
        button:hover { background: #2a2a28; }
        .error { background: #fef2f2; border: 1px solid #fecaca; color: #b91c1c; padding: 0.75rem 1rem; border-radius: 8px; font-size: 0.85rem; margin-bottom: 1rem; }
    </style>
</head>
<body>
    <div class="card">
        <div class="logo"> Courier Management System</div>
        <h1>Track Your Shipment</h1>
        <p>Enter your consignment number to get real-time updates.</p>

        @if(session('error'))
            <div class="error">{{ session('error') }}</div>
        @endif

        <form method="POST" action="{{ url('/track') }}">
            @csrf
            <input type="text" name="consignment_no" placeholder="e.g. CMS-2026-XXXXXXXX" value="{{ old('consignment_no', request('consignment_no')) }}" required autofocus>
            @error('consignment_no') <div class="error">{{ $message }}</div> @enderror
            <button type="submit">Track Shipment</button>
        </form>
    </div>
</body>
</html>