<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Portal Wali Murid') — Perguruan Islam Juara</title>
        <link rel="icon" type="image/jpeg" href="{{ asset('images/logo.jpeg') }}">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700&display=swap" rel="stylesheet">
    <style>
        :root {
            --sidebar-w:  250px;
            --green:      #1a6b3a;
            --green-dk:   #114d29;
            --green-lt:   #e8f5ee;
            --blue:       #1a6fc4;
            --blue-lt:    #e8f1fb;
            --amber:      #856404;
            --amber-lt:   #fff3cd;
            --red:        #842029;
            --red-lt:     #f8d7da;
            --surface:    #ffffff;
            --bg:         #f0f2f5;
            --border:     rgba(0,0,0,0.08);
            --text:       #212529;
            --muted:      #6c757d;
            --radius:     12px;
        }
        * { box-sizing: border-box; }
        body { font-family: 'Plus Jakarta Sans','Segoe UI',sans-serif; background: var(--bg); color: var(--text); margin: 0; }

        .app-wrapper { display: flex; min-height: 100vh; }

        /* ── SIDEBAR ── */
        .sidebar {
            width: var(--sidebar-w);
            background: var(--green);
            position: fixed; top: 0; left: 0; height: 100vh;
            display: flex; flex-direction: column;
            z-index: 200; overflow-y: auto;
        }
        .sb-brand {
            padding: 20px 18px 16px;
            border-bottom: 1px solid rgba(255,255,255,0.1);
            display: flex; align-items: center; gap: 12px;
        }
        .sb-brand-icon {
            width: 44px; height: 44px;
            background: rgba(255,255,255,0.15);
            border-radius: 12px;
            display: flex; align-items: center; justify-content: center;
            flex-shrink: 0; overflow: hidden;
        }
        .sb-brand-icon img { width: 100%; height: 100%; object-fit: contain; border-radius: 8px; }
        .sb-brand-name { font-size: 13px; font-weight: 700; color: #fff; line-height: 1.3; }
        .sb-brand-sub  { font-size: 10px; color: rgba(255,255,255,0.6); margin-top: 2px; }

        .sb-section {
            padding: 18px 18px 6px;
            font-size: 10px; font-weight: 700;
            text-transform: uppercase; letter-spacing: 1px;
            color: rgba(255,255,255,0.4);
        }
        .sb-link {
            display: flex; align-items: center; gap: 12px;
            padding: 10px 16px; margin: 2px 10px; border-radius: 10px;
            color: rgba(255,255,255,0.75);
            font-size: 13.5px; font-weight: 500;
            text-decoration: none; transition: all .18s;
        }
        .sb-link:hover  { background: rgba(255,255,255,0.1); color: #fff; }
        .sb-link.active { background: rgba(255,255,255,0.18); color: #fff; font-weight: 700; }
        .sb-link i { font-size: 17px; width: 20px; text-align: center; }

        .sb-footer {
            margin-top: auto;
            padding: 14px 16px;
            border-top: 1px solid rgba(255,255,255,0.1);
            background: var(--green-dk);
        }
        .sb-user {
            display: flex; align-items: center; gap: 10px;
            padding: 8px 10px; border-radius: 10px;
            background: rgba(255,255,255,0.08);
            margin-bottom: 10px;
        }
        .sb-avatar {
            width: 36px; height: 36px;
            background: rgba(255,255,255,0.2);
            color: #fff; border-radius: 10px;
            font-size: 13px; font-weight: 700;
            display: flex; align-items: center; justify-content: center; flex-shrink: 0;
        }
        .sb-uname { font-size: 13px; font-weight: 600; color: #fff; line-height: 1.2; }
        .sb-urole { font-size: 11px; color: rgba(255,255,255,0.5); }
        .btn-logout {
            display: flex; align-items: center; gap: 8px;
            width: 100%; padding: 8px 12px; border-radius: 8px;
            background: none; border: 1px solid rgba(255,255,255,0.2);
            color: rgba(255,255,255,0.75); font-size: 13px; font-weight: 600;
            cursor: pointer; transition: all .18s;
        }
        .btn-logout:hover { background: rgba(255,255,255,0.1); color: #fff; }

        /* ── MAIN ── */
        .main-area { margin-left: var(--sidebar-w); flex: 1; display: flex; flex-direction: column; min-width: 0; }

        .topbar {
            position: sticky; top: 0; z-index: 100;
            background: var(--surface); border-bottom: 1px solid var(--border);
            padding: 0 28px; height: 64px;
            display: flex; align-items: center; justify-content: space-between;
        }
        .topbar-title { font-size: 17px; font-weight: 700; }
        .topbar-date  { font-size: 12px; color: var(--muted); margin-top: 1px; }

        .page-content { padding: 24px 28px; flex: 1; }

        /* Cards */
        .metric-card {
            background: var(--surface); border-radius: var(--radius);
            padding: 20px; border: 1px solid var(--border);
            position: relative; overflow: hidden;
            transition: transform .18s, box-shadow .18s;
        }
        .metric-card:hover { transform: translateY(-2px); box-shadow: 0 8px 24px rgba(0,0,0,.08); }
        .metric-card::before { content: ''; position: absolute; top: 0; left: 0; right: 0; height: 3px; }
        .metric-card.c-green::before { background: linear-gradient(90deg,var(--green),#28a745); }
        .metric-card.c-amber::before { background: linear-gradient(90deg,#f59e0b,#fbbf24); }
        .metric-card.c-red::before   { background: linear-gradient(90deg,#dc3545,#f87171); }
        .metric-card.c-blue::before  { background: linear-gradient(90deg,var(--blue),#5ba3e0); }

        .metric-icon { width: 44px; height: 44px; border-radius: 11px; display: flex; align-items: center; justify-content: center; font-size: 21px; margin-bottom: 14px; }
        .metric-icon.c-green { background: var(--green-lt); color: var(--green); }
        .metric-icon.c-amber { background: var(--amber-lt); color: var(--amber); }
        .metric-icon.c-red   { background: var(--red-lt);   color: var(--red); }
        .metric-icon.c-blue  { background: var(--blue-lt);  color: var(--blue); }

        .metric-label { font-size: 12px; color: var(--muted); font-weight: 500; margin-bottom: 4px; }
        .metric-value { font-size: 24px; font-weight: 800; line-height: 1; margin-bottom: 4px; }
        .metric-value.c-green { color: var(--green); }
        .metric-value.c-amber { color: var(--amber); }
        .metric-value.c-red   { color: var(--red); }
        .metric-value.c-blue  { color: var(--blue); }
        .metric-sub { font-size: 11px; color: var(--muted); }

        .section-card { background: var(--surface); border-radius: var(--radius); border: 1px solid var(--border); overflow: hidden; }
        .card-head { display: flex; align-items: center; justify-content: space-between; padding: 15px 20px; border-bottom: 1px solid var(--border); }
        .card-head h2 { font-size: 14px; font-weight: 700; margin: 0; display: flex; align-items: center; gap: 8px; }
        .card-head h2 i { color: var(--green); }
        .card-head a { font-size: 12px; color: var(--green); text-decoration: none; font-weight: 600; }
        .card-body-p { padding: 18px 20px; }

        .pill { display: inline-block; padding: 3px 10px; border-radius: 99px; font-size: 11px; font-weight: 700; }
        .pill-lunas  { background: #d4edda; color: var(--green); }
        .pill-tunggu { background: var(--amber-lt); color: var(--amber); }
        .pill-tlmbat { background: var(--red-lt);   color: var(--red); }

        .btn-bayar {
            display: inline-flex; align-items: center; gap: 7px;
            background: linear-gradient(135deg, var(--green), var(--green-dk));
            color: #fff; border: none; border-radius: 10px;
            padding: 9px 18px; font-size: 13px; font-weight: 600;
            cursor: pointer; text-decoration: none;
            box-shadow: 0 3px 10px rgba(26,107,58,.25);
            transition: opacity .18s;
        }
        .btn-bayar:hover { opacity: .88; color: #fff; }

        .data-table { width: 100%; border-collapse: collapse; font-size: 13px; }
        .data-table th { text-align: left; padding: 10px 16px; font-size: 10px; font-weight: 700; color: var(--muted); text-transform: uppercase; letter-spacing: .5px; background: #f8f9fa; border-bottom: 1px solid var(--border); }
        .data-table td { padding: 11px 16px; border-bottom: 1px solid #f0f2f5; color: var(--text); vertical-align: middle; }
        .data-table tr:last-child td { border-bottom: none; }
        .data-table tr:hover td { background: #fafbfc; }

        .flash { margin: 16px 28px 0; padding: 12px 18px; border-radius: 10px; font-size: 13px; display: flex; align-items: center; gap: 10px; font-weight: 500; }
        .flash-ok  { background: #d4edda; color: var(--green); border: 1px solid #b2dfdb; }
        .flash-err { background: var(--red-lt); color: var(--red); border: 1px solid #f5c6cb; }

        .form-input {
            width: 100%; padding: 10px 14px;
            border: 1.5px solid #e5e7eb; border-radius: 10px;
            font-size: 14px; font-family: inherit; color: var(--text);
            background: #fff; outline: none; transition: border-color .18s;
        }
        .form-input:focus { border-color: var(--green); box-shadow: 0 0 0 3px rgba(26,107,58,.1); }
        .form-label { font-size: 13px; font-weight: 600; display: block; margin-bottom: 5px; }
    </style>
</head>
<body>
<div class="app-wrapper">

    <aside class="sidebar">
        <div class="sb-brand">
            <div class="sb-brand-icon">
                <img src="{{ asset('images/logo.jpeg') }}" alt="Logo">
            </div>
            <div>
                <div class="sb-brand-name">Portal Wali Murid</div>
                <div class="sb-brand-sub">Perguruan Islam Juara</div>
            </div>
        </div>

        <div class="sb-section">Menu</div>
        <a href="{{ route('wali.dashboard') }}" class="sb-link {{ request()->routeIs('wali.dashboard') ? 'active' : '' }}">
            <i class="bi bi-house-fill"></i> Dashboard
        </a>
        <a href="{{ route('wali.bayar-spp') }}" class="sb-link {{ request()->routeIs('wali.bayar-spp') ? 'active' : '' }}">
            <i class="bi bi-cash-coin"></i> Bayar SPP
        </a>
        <a href="{{ route('wali.riwayat') }}" class="sb-link {{ request()->routeIs('wali.riwayat') ? 'active' : '' }}">
            <i class="bi bi-clock-history"></i> Riwayat Pembayaran
        </a>
        <a href="{{ route('wali.bayar-awal') }}" class="sb-link {{ request()->routeIs('wali.bayar-awal') ? 'active' : '' }}">
            <i class="bi bi-calendar-plus"></i> Bayar Lebih Awal
        </a>

        <div class="sb-footer">
            <div class="sb-user">
                @auth
                <div class="sb-avatar">{{ strtoupper(substr(auth()->user()->name, 0, 2)) }}</div>
                <div>
                    <div class="sb-uname">{{ Str::limit(auth()->user()->name, 16) }}</div>
                    <div class="sb-urole">Wali Murid</div>
                </div>
                @endauth
            </div>
            <form action="{{ route('logout') }}" method="POST">
                @csrf
                <button type="submit" class="btn-logout">
                    <i class="bi bi-box-arrow-right"></i> Keluar
                </button>
            </form>
        </div>
    </aside>

    <div class="main-area">
        <header class="topbar">
            <div>
                <div class="topbar-title">@yield('title', 'Dashboard')</div>
                <div class="topbar-date">{{ \Carbon\Carbon::now()->locale('id')->translatedFormat('l, d F Y') }}</div>
            </div>
        </header>

        @if(session('success'))
            <div class="flash flash-ok"><i class="bi bi-check-circle-fill"></i> {{ session('success') }}</div>
        @endif
        @if(session('error'))
            <div class="flash flash-err"><i class="bi bi-x-circle-fill"></i> {{ session('error') }}</div>
        @endif

        <div class="page-content">
            @yield('content')
        </div>
    </div>
</div>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
@stack('scripts')
</body>
</html>
