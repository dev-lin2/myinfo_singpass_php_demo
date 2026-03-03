<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'MyInfo Demo')</title>
    <style>
        /* ── Reset ── */
        *, *::before, *::after { box-sizing: border-box; margin: 0; padding: 0; }

        /* ── Design tokens ── */
        :root {
            --red:       #C0272D;
            --red-dark:  #9E1F24;
            --red-soft:  #FEF2F2;
            --dark:      #111827;
            --body:      #374151;
            --muted:     #6B7280;
            --border:    #E5E7EB;
            --surface:   #F9FAFB;
            --white:     #FFFFFF;
            --green:     #16A34A;
            --green-soft:#F0FDF4;
            --green-bd:  #BBF7D0;
            --radius:    12px;
            --shadow:    0 1px 3px rgba(0,0,0,.07), 0 4px 12px rgba(0,0,0,.05);
        }

        /* ── Base ── */
        body {
            font-family: -apple-system, BlinkMacSystemFont, 'Segoe UI', Roboto, Arial, sans-serif;
            background: var(--surface);
            color: var(--body);
            min-height: 100vh;
            display: flex;
            flex-direction: column;
            font-size: 15px;
            line-height: 1.65;
        }

        /* ── Header ── */
        header {
            background: var(--white);
            border-bottom: 3px solid var(--red);
            position: sticky;
            top: 0;
            z-index: 100;
            box-shadow: 0 1px 4px rgba(0,0,0,.06);
        }
        .header-inner {
            max-width: 900px;
            margin: 0 auto;
            padding: 0 24px;
            height: 60px;
            display: flex;
            align-items: center;
            justify-content: space-between;
        }
        .brand {
            display: flex;
            align-items: center;
            gap: 10px;
            text-decoration: none;
        }
        .brand-pill {
            background: var(--red);
            color: var(--white);
            font-size: 11px;
            font-weight: 700;
            padding: 3px 9px;
            border-radius: 20px;
            letter-spacing: .5px;
            text-transform: uppercase;
        }
        .brand-name {
            font-weight: 700;
            font-size: 15px;
            color: var(--dark);
        }
        nav a {
            padding: 6px 12px;
            border-radius: 6px;
            font-size: 13px;
            font-weight: 500;
            color: var(--muted);
            text-decoration: none;
            transition: background .15s, color .15s;
        }
        nav a:hover { background: var(--red-soft); color: var(--red); }

        /* ── Main ── */
        main {
            flex: 1;
            max-width: 900px;
            margin: 0 auto;
            width: 100%;
            padding: 40px 24px 60px;
        }

        /* ── Footer ── */
        footer {
            text-align: center;
            padding: 18px;
            font-size: 12px;
            color: var(--muted);
            border-top: 1px solid var(--border);
            background: var(--white);
        }
        footer code {
            background: var(--surface);
            padding: 1px 5px;
            border-radius: 4px;
            font-size: 11px;
        }

        /* ── Card ── */
        .card {
            background: var(--white);
            border: 1px solid var(--border);
            border-radius: var(--radius);
            box-shadow: var(--shadow);
            padding: 32px;
            margin-bottom: 20px;
        }

        /* ── Alerts ── */
        .alert {
            display: flex;
            align-items: flex-start;
            gap: 10px;
            padding: 14px 18px;
            border-radius: 8px;
            margin-bottom: 20px;
            font-size: 14px;
        }
        .alert-error   { background: var(--red-soft);   border: 1px solid #FECACA; color: #7F1D1D; }
        .alert-success { background: var(--green-soft);  border: 1px solid var(--green-bd); color: #14532D; }

        /* ── Buttons ── */
        .btn {
            display: inline-flex;
            align-items: center;
            gap: 8px;
            padding: 10px 20px;
            border-radius: 8px;
            font-size: 14px;
            font-weight: 600;
            text-decoration: none;
            border: none;
            cursor: pointer;
            transition: transform .15s, box-shadow .15s, background .15s;
            font-family: inherit;
            line-height: 1;
            white-space: nowrap;
        }
        .btn:active { transform: scale(.98) !important; }
        .btn-ghost {
            background: var(--surface);
            color: var(--muted);
            border: 1px solid var(--border);
        }
        .btn-ghost:hover { background: var(--border); color: var(--body); }
        .btn-outline {
            background: transparent;
            color: var(--red);
            border: 1.5px solid var(--red);
        }
        .btn-outline:hover { background: var(--red-soft); }

        @media (max-width: 600px) {
            .header-inner { padding: 0 16px; }
            main { padding: 24px 16px 48px; }
            .card { padding: 22px 18px; }
        }
    </style>
    @yield('head')
</head>
<body>

<header>
    <div class="header-inner">
        <a href="{{ route('myinfo.index') }}" class="brand">
            <span class="brand-pill">MyInfo</span>
            <span class="brand-name">Singpass Demo</span>
        </a>
        <nav>
            <a href="{{ route('myinfo.index') }}">Home</a>
            @if(session('myinfo_person'))
                <a href="{{ route('myinfo.profile') }}">Profile</a>
            @endif
        </nav>
    </div>
</header>

<main>
    @if($errors->any())
        <div class="alert alert-error">
            <span>⚠</span> {{ $errors->first() }}
        </div>
    @endif
    @if(session('status'))
        <div class="alert alert-success">
            <span>✓</span> {{ session('status') }}
        </div>
    @endif

    @yield('content')
</main>

<footer>
    Demo app for <code>devlin/myinfo-singpass-laravel</code> &mdash; not affiliated with GovTech or Singpass.
</footer>

</body>
</html>
