<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>MyInfo Demo</title>
    <style>
        body{font-family:system-ui,-apple-system,Segoe UI,Roboto,Helvetica,Arial,sans-serif;margin:0;background:#f7fafc;color:#1a202c}
        header{background:#2d3748;color:#fff;padding:16px}
        main{max-width:900px;margin:24px auto;padding:0 16px}
        .card{background:#fff;border:1px solid #e2e8f0;border-radius:8px;padding:16px;margin-bottom:16px}
        .btn{display:inline-block;background:#2b6cb0;color:#fff;padding:10px 14px;border-radius:6px;text-decoration:none;border:none;cursor:pointer}
        .btn.secondary{background:#4a5568}
        .row{display:flex;gap:12px;flex-wrap:wrap}
        .col{flex:1 1 280px}
        table{width:100%;border-collapse:collapse}
        th,td{padding:8px;border-bottom:1px solid #e2e8f0;text-align:left}
        .alert{background:#fed7d7;color:#742a2a;padding:10px;border-radius:6px;margin-bottom:12px}
        .note{font-size:0.9em;color:#4a5568}
        nav a{color:#cbd5e0;margin-right:12px;text-decoration:none}
        nav a:hover{color:#fff;text-decoration:underline}
    </style>
    @vite(["resources/css/app.css","resources/js/app.js"])
</head>
<body>
    <header>
        <nav>
            <a href="{{ route('myinfo.index') }}">Home</a>
            <a href="{{ route('myinfo.profile') }}">Profile</a>
            @if(app()->isLocal() || config('myinfo.enable_raw', false))
                <a href="{{ route('myinfo.raw') }}">Raw JSON</a>
            @endif
        </nav>
    </header>
    <main>
        @if ($errors->any())
            <div class="alert">
                {{ $errors->first() }}
            </div>
        @endif
        @if (session('status'))
            <div class="card">{{ session('status') }}</div>
        @endif
        @yield('content')
    </main>
</body>
</html>

