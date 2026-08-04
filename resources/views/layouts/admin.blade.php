<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Dashboard') — Perguruan Islam Juara</title>
    <link rel="icon" type="image/jpeg" href="{{ asset('images/logo.jpeg') }}">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700&display=swap" rel="stylesheet">
    <style>
        :root {
            --sidebar-w:  250px;
            --sidebar-bg: #1a6b3a;
            --sidebar-dk: #114d29;
            --sidebar-hover: rgba(255,255,255,0.08);
            --sidebar-active: rgba(255,255,255,0.15);
            --sidebar-text: rgba(255,255,255,0.7);
            --sidebar-text-active: #ffffff;
            --sidebar-border: rgba(255,255,255,0.08);
            --blue:     #1a6b3a;
            --blue-lt:  #e8f1fb;
            --blue-dk:  #0d4f94;
            --green:    #1e7e34;
            --green-lt: #d4edda;
            --amber:    #856404;
            --amber-lt: #fff3cd;
            --red:      #842029;
            --red-lt:   #f8d7da;
            --surface:  #ffffff;
            --bg:       #f0f2f5;
            --border:   rgba(0,0,0,0.08);
            --text:     #212529;
            --muted:    #6c757d;
            --radius:   12px;
        }
        * { box-sizing: border-box; }
        body { font-family: 'Plus Jakarta Sans','Segoe UI',sans-serif; background: var(--bg); color: var(--text); margin: 0; }

        /* ── LAYOUT ── */
        .app-wrapper { display: flex; min-height: 100vh; }

        /* ── SIDEBAR ── */
        .sidebar {
            width: var(--sidebar-w);
            background: var(--sidebar-bg);
            position: fixed; top: 0; left: 0; height: 100vh;
            display: flex; flex-direction: column;
            z-index: 200; overflow-y: auto;
        }

        .sb-brand {
            padding: 22px 20px 18px;
            border-bottom: 1px solid var(--sidebar-border);
            display: flex; align-items: center; gap: 12px;
        }
        .sb-brand-icon {
            width: 56px; height: 56px;
            background: rgba(255,255,255,0.15);
            border-radius: 12px;
            display: flex; align-items: center; justify-content: center;
            color: #fff; font-size: 22px; flex-shrink: 0;
        }
        .sb-brand-name { font-size: 14px; font-weight: 700; color: #fff; line-height: 1.3; }
        .sb-brand-sub  { font-size: 10px; color: rgba(255,255,255,0.55); margin-top: 2px; }

        .sb-section {
            padding: 20px 20px 6px;
            font-size: 10px; font-weight: 700;
            text-transform: uppercase; letter-spacing: 1px;
            color: rgba(255,255,255,0.4);
        }

        .sb-link {
            display: flex; align-items: center; gap: 12px;
            padding: 10px 16px; margin: 2px 10px; border-radius: 10px;
            color: var(--sidebar-text);
            font-size: 13.5px; font-weight: 500;
            text-decoration: none; transition: all .18s;
        }
        .sb-link:hover  { background: var(--sidebar-hover); color: #fff; }
        .sb-link.active { background: var(--sidebar-active); color: #fff; font-weight: 700; }
        .sb-link i { font-size: 17px; width: 20px; text-align: center; opacity: .85; }
        .sb-link.active i { opacity: 1; }

        .sb-badge {
            margin-left: auto; font-size: 10px; font-weight: 700;
            padding: 2px 8px; border-radius: 99px;
            background: #f59e0b; color: #fff;
        }
        .sb-badge.red { background: #dc3545; }

        .sb-footer {
            margin-top: auto;
            padding: 14px 16px;
            border-top: 1px solid var(--sidebar-border);
            background: var(--sidebar-dk);
        }
        .sb-user {
            display: flex; align-items: center; gap: 10px;
            padding: 8px 10px; border-radius: 10px;
            background: rgba(255,255,255,0.07);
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
            background: none; border: 1px solid rgba(255,255,255,0.15);
            color: rgba(255,255,255,0.7); font-size: 13px; font-weight: 600;
            cursor: pointer; transition: all .18s;
        }
        .btn-logout:hover { background: rgba(255,255,255,0.1); color: #fff; }

        /* ── MAIN ── */
        .main-area { margin-left: var(--sidebar-w); flex: 1; display: flex; flex-direction: column; min-width: 0; }

        /* ── TOPBAR ── */
        .topbar {
            position: sticky; top: 0; z-index: 100;
            background: var(--surface); border-bottom: 1px solid var(--border);
            padding: 0 28px; height: 64px;
            display: flex; align-items: center; justify-content: space-between;
        }
        .topbar-title { font-size: 17px; font-weight: 700; }
        .topbar-date  { font-size: 12px; color: var(--muted); margin-top: 1px; }
        .topbar-right { display: flex; align-items: center; gap: 10px; }

        .btn-generate {
            display: inline-flex; align-items: center; gap: 7px;
            background: linear-gradient(135deg, var(--sidebar-bg), var(--sidebar-dk));
            color: #fff; border: none; border-radius: 10px;
            padding: 9px 18px; font-size: 13px; font-weight: 600;
            cursor: pointer; box-shadow: 0 3px 10px rgba(26,58,92,.3);
            transition: opacity .18s;
        }
        .btn-generate:hover { opacity: .88; color: #fff; }

        .icon-btn {
            width: 38px; height: 38px; border: 1px solid var(--border); border-radius: 10px;
            display: flex; align-items: center; justify-content: center;
            color: var(--muted); cursor: pointer; background: var(--surface);
            position: relative; transition: all .18s; text-decoration: none;
        }
        .icon-btn:hover { background: #f1f3f5; color: var(--blue); }
        .notif-dot {
            width: 9px; height: 9px; background: #dc3545;
            border: 2px solid #fff; border-radius: 50%;
            position: absolute; top: 6px; right: 6px;
        }

        /* ── PAGE CONTENT ── */
        .page-content { padding: 24px 28px; flex: 1; }

        /* ── METRIC CARDS ── */
        .metrics-grid { display: grid; grid-template-columns: repeat(4,1fr); gap: 16px; margin-bottom: 22px; }
        .metric-card {
            background: var(--surface); border-radius: var(--radius);
            padding: 20px; border: 1px solid var(--border);
            position: relative; overflow: hidden;
            transition: transform .18s, box-shadow .18s;
        }
        .metric-card:hover { transform: translateY(-2px); box-shadow: 0 8px 24px rgba(0,0,0,.08); }
        .metric-card::before {
            content: ''; position: absolute;
            top: 0; left: 0; right: 0; height: 3px;
        }
        .metric-card.c-blue::before  { background: linear-gradient(90deg,var(--blue),#5ba3e0); }
        .metric-card.c-green::before { background: linear-gradient(90deg,var(--green),#28a745); }
        .metric-card.c-amber::before { background: linear-gradient(90deg,#f59e0b,#fbbf24); }
        .metric-card.c-red::before   { background: linear-gradient(90deg,#dc3545,#f87171); }

        .metric-icon {
            width: 44px; height: 44px; border-radius: 11px;
            display: flex; align-items: center; justify-content: center;
            font-size: 21px; margin-bottom: 14px;
        }
        .metric-icon.c-blue  { background: var(--blue-lt); color: var(--blue); }
        .metric-icon.c-green { background: var(--green-lt); color: var(--green); }
        .metric-icon.c-amber { background: var(--amber-lt); color: var(--amber); }
        .metric-icon.c-red   { background: var(--red-lt); color: var(--red); }

        .metric-label { font-size: 12px; color: var(--muted); font-weight: 500; margin-bottom: 4px; }
        .metric-value { font-size: 24px; font-weight: 800; line-height: 1; margin-bottom: 4px; }
        .metric-value.c-blue  { color: var(--blue); }
        .metric-value.c-green { color: var(--green); }
        .metric-value.c-amber { color: var(--amber); }
        .metric-value.c-red   { color: var(--red); }
        .metric-sub { font-size: 11px; color: var(--muted); }
        .metric-trend {
            display: inline-flex; align-items: center; gap: 3px;
            font-size: 11px; font-weight: 600; margin-top: 8px;
        }
        .trend-up   { color: var(--green); }
        .trend-warn { color: var(--amber); }
        .trend-down { color: var(--red); }

        /* ── SECTION CARD ── */
        .section-card { background: var(--surface); border-radius: var(--radius); border: 1px solid var(--border); overflow: hidden; }
        .card-head {
            display: flex; align-items: center; justify-content: space-between;
            padding: 15px 20px; border-bottom: 1px solid var(--border);
        }
        .card-head h2 { font-size: 14px; font-weight: 700; margin: 0; display: flex; align-items: center; gap: 8px; }
        .card-head h2 i { color: var(--blue); }
        .card-head a { font-size: 12px; color: var(--blue); text-decoration: none; font-weight: 600; }
        .card-body-p { padding: 18px 20px; }

        /* ── CHART ── */
        .chart-wrap { position: relative; height: 215px; }

        /* ── TABLE ── */
        .data-table { width: 100%; border-collapse: collapse; font-size: 13px; }
        .data-table th {
            text-align: left; padding: 10px 16px;
            font-size: 10px; font-weight: 700; color: var(--muted);
            text-transform: uppercase; letter-spacing: .5px;
            background: #f8f9fa; border-bottom: 1px solid var(--border);
        }
        .data-table td {
            padding: 11px 16px; border-bottom: 1px solid #f0f2f5;
            color: var(--text); vertical-align: middle;
        }
        .data-table tr:last-child td { border-bottom: none; }
        .data-table tr:hover td { background: #fafbfc; }

        /* ── PILLS ── */
        .pill { display: inline-block; padding: 3px 10px; border-radius: 99px; font-size: 11px; font-weight: 700; }
        .pill-lunas  { background: var(--green-lt); color: var(--green); }
        .pill-tunggu { background: var(--amber-lt); color: var(--amber); }
        .pill-tlmbat { background: var(--red-lt);   color: var(--red); }
        .pill-spp    { background: var(--blue-lt);  color: var(--blue); }
        .pill-ekskul { background: #e8f5e9; color: #1b5e20; }
        .pill-gabung { background: #f3f4f6; color: #374151; }
        .pill-tkit   { background: #fce8ff; color: #6b21a8; }
        .pill-sdit   { background: var(--blue-lt);  color: var(--blue); }
        .pill-smpit  { background: #e8f5e9; color: #1b5e20; }

        /* ── EKSKUL ── */
        .ekskul-item { display: flex; align-items: center; gap: 12px; padding: 10px 0; border-bottom: 1px solid #f0f2f5; }
        .ekskul-item:last-child { border-bottom: none; }
        .ek-dot  { width: 10px; height: 10px; border-radius: 50%; flex-shrink: 0; }
        .ek-info { flex: 1; min-width: 0; }
        .ek-name { font-size: 13px; font-weight: 600; overflow: hidden; text-overflow: ellipsis; white-space: nowrap; }
        .ek-count { font-size: 12px; color: var(--muted); font-weight: 600; flex-shrink: 0; }
        .prog-bar  { height: 5px; background: #f0f2f5; border-radius: 99px; margin-top: 5px; overflow: hidden; }
        .prog-fill { height: 100%; border-radius: 99px; }

        /* ── BANK ── */
        .bank-item { display: flex; align-items: center; gap: 12px; padding: 12px 0; border-bottom: 1px solid #f0f2f5; }
        .bank-item:last-child { border-bottom: none; }
        .bank-logo { width: 40px; height: 40px; border-radius: 10px; display: flex; align-items: center; justify-content: center; font-size: 11px; font-weight: 800; flex-shrink: 0; }
        .bni { background: #e8f1fb; color: #0d4f94; }
        .bri { background: #fde8e8; color: #842029; }
        .mdr { background: #fff3cd; color: #856404; }
        .bank-name { font-size: 13px; font-weight: 700; }
        .bank-no   { font-size: 11px; color: var(--muted); font-family: monospace; margin-top: 2px; }
        .bank-atas { margin-left: auto; font-size: 11px; color: var(--muted); text-align: right; }

        /* ── NOTIF ── */
        .notif-item { display: flex; align-items: flex-start; gap: 12px; padding: 11px 0; border-bottom: 1px solid #f0f2f5; }
        .notif-item:last-child { border-bottom: none; }
        .notif-dot-sm { width: 10px; height: 10px; border-radius: 50%; flex-shrink: 0; margin-top: 3px; }
        .notif-title { font-size: 13px; font-weight: 600; }
        .notif-sub   { font-size: 11px; color: var(--muted); margin-top: 2px; }

        /* ── GRIDS ── */
        .row-chart  { display: grid; grid-template-columns: 1.6fr 1fr; gap: 16px; margin-bottom: 16px; }
        .row-bottom { display: grid; grid-template-columns: 1fr 1fr 1fr; gap: 16px; }
        .col-stack  { display: flex; flex-direction: column; gap: 16px; }

        /* ── DONUT ── */
        .donut-wrap { position: relative; width: 180px; height: 180px; margin: 0 auto 16px; }
        .donut-center { position: absolute; inset: 0; display: flex; flex-direction: column; align-items: center; justify-content: center; pointer-events: none; }
        .donut-pct { font-size: 28px; font-weight: 800; color: var(--green); }
        .donut-lbl { font-size: 11px; color: var(--muted); }

        /* ── FLASH ── */
        .flash { margin: 16px 28px 0; padding: 12px 18px; border-radius: 10px; font-size: 13px; display: flex; align-items: center; gap: 10px; font-weight: 500; }
        .flash-ok  { background: var(--green-lt); color: var(--green); border: 1px solid #b2dfdb; }
        .flash-err { background: var(--red-lt);   color: var(--red);   border: 1px solid #f5c6cb; }

        /* ── JENJANG CARDS ── */
        .jenjang-grid { display: grid; grid-template-columns: repeat(3,1fr); gap: 14px; margin-bottom: 22px; }
        .jenjang-card {
            background: var(--surface); border-radius: var(--radius);
            padding: 18px 20px; border: 1px solid var(--border);
            display: flex; align-items: center; gap: 14px;
            transition: transform .18s, box-shadow .18s;
        }
        .jenjang-card:hover { transform: translateY(-2px); box-shadow: 0 6px 20px rgba(0,0,0,.07); }
        .jenjang-badge {
            width: 48px; height: 48px; border-radius: 12px;
            display: flex; align-items: center; justify-content: center;
            font-size: 13px; font-weight: 800; flex-shrink: 0;
        }
        .jenjang-tkit  { background: #fce8ff; color: #6b21a8; }
        .jenjang-sdit  { background: var(--blue-lt); color: var(--blue); }
        .jenjang-smpit { background: var(--green-lt); color: var(--green); }
        .jenjang-label { font-size: 12px; color: var(--muted); }
        .jenjang-count { font-size: 22px; font-weight: 800; color: var(--text); }

        @media (max-width: 1100px) {
            .metrics-grid { grid-template-columns: repeat(2,1fr); }
            .jenjang-grid { grid-template-columns: repeat(3,1fr); }
            .row-chart    { grid-template-columns: 1fr; }
            .row-bottom   { grid-template-columns: 1fr 1fr; }
        }
    </style>
</head>
<body>
<div class="app-wrapper">

    {{-- ═══════════ SIDEBAR ═══════════ --}}
    <aside class="sidebar">
        <div class="sb-brand">
            <div class="sb-brand-icon" style="padding:0px;">
              <img src="{{ asset('images/logo.jpeg') }}" alt="Logo" style="width:100%;height:100%;object-fit:contain;border-radius:8px;">
            </div>
            <div>
                <div class="sb-brand-name">Perguruan Islam Juara</div>
                <div class="sb-brand-sub">TK - SD - SMP Padang Panjang</div>
            </div>
        </div>

        <div class="sb-section">Menu Utama</div>
        <a href="{{ route('admin.dashboard') }}" class="sb-link {{ request()->routeIs('admin.dashboard') ? 'active' : '' }}">
            <i class="bi bi-speedometer2"></i> Dashboard
        </a>
        <a href="{{ route('admin.siswa.index') }}" class="sb-link {{ request()->routeIs('admin.siswa.*') ? 'active' : '' }}">
            <i class="bi bi-people-fill"></i> Data Siswa
        </a>

        <a href="{{ route('admin.guru.index') }}" class="sb-link {{ request()->routeIs('admin.guru.*') ? 'active' : '' }}">
            <i class="bi bi-person-badge-fill"></i> Data Guru
        </a>
        <a href="{{ route('admin.spp.index') }}" class="sb-link {{ request()->routeIs('admin.spp.*') ? 'active' : '' }}">
            <i class="bi bi-calendar-check-fill"></i> Tagihan SPP
        </a>
        <a href="{{ route('admin.ekskul.index') }}" class="sb-link {{ request()->routeIs('admin.ekskul.*') ? 'active' : '' }}">
            <i class="bi bi-award-fill"></i> Ekskul
        </a>
        <a href="{{ route('admin.verifikasi.index') }}" class="sb-link {{ request()->routeIs('admin.verifikasi.*') ? 'active' : '' }}">
            <i class="bi bi-patch-check-fill"></i> Verifikasi
            <a href="{{ route('admin.pengeluaran.index') }}" class="sb-link {{ request()->routeIs('admin.pengeluaran.*') ? 'active' : '' }}">
            <i class="bi bi-receipt"></i> Pengeluaran
        </a>
            @php
                $pendingCount = 0;
                try { $pendingCount = \App\Models\Payment::where('status','menunggu')->count(); } catch(\Exception $e) {}
            @endphp
            @if($pendingCount > 0)
                <span class="sb-badge">{{ $pendingCount }}</span>
            @endif
        </a>

        <a href="{{ route('admin.gaji.index') }}" class="sb-link {{ request()->routeIs('admin.gaji.*') ? 'active' : '' }}">
          <i class="bi bi-person-badge-fill"></i> Slip Gaji
        </a>

        <div class="sb-section">Laporan</div>
        <a href="{{ route('admin.laporan.spp') }}" class="sb-link {{ request()->routeIs('admin.laporan.spp') ? 'active' : '' }}">
            <i class="bi bi-file-earmark-text-fill"></i> Laporan SPP
        </a>
        <a href="{{ route('admin.laporan.keuangan') }}" class="sb-link {{ request()->routeIs('admin.laporan.keuangan') ? 'active' : '' }}">
            <i class="bi bi-file-earmark-bar-graph-fill"></i> Laporan Keuangan
        </a>
        <a href="{{ route('admin.laporan.gaji') }}" class="sb-link {{ request()->routeIs('admin.laporan.gaji') ? 'active' : '' }}">
            <i class="bi bi-file-earmark-person-fill"></i> Laporan Gaji
        </a>
        <a href="#" class="sb-link">
          <i class="bi bi-file-earmark-arrow-down-fill"></i> Export Data
        </a>

        <div class="sb-footer">
            <div class="sb-user">
                @auth
                <div class="sb-avatar">{{ strtoupper(substr(auth()->user()->name, 0, 2)) }}</div>
                <div>
                    <div class="sb-uname">{{ Str::limit(auth()->user()->name, 18) }}</div>
                    <div class="sb-urole">Administrator</div>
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

    {{-- ═══════════ MAIN AREA ═══════════ --}}
    <div class="main-area">
        <header class="topbar">
            <div>
                <div class="topbar-title">@yield('title', 'Dashboard')</div>
                <div class="topbar-date">{{ \Carbon\Carbon::now()->locale('id')->translatedFormat('l, d F Y') }}</div>
            </div>
            <div class="topbar-right">
                @yield('topbar-actions')
                <a href="{{ route('admin.verifikasi.index') }}" class="icon-btn">
                    <i class="bi bi-bell-fill" style="font-size:16px;"></i>
                    @if(($pendingCount ?? 0) > 0)<div class="notif-dot"></div>@endif
                </a>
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
<script src="https://cdn.jsdelivr.net/npm/chart.js@4.4.1/dist/chart.umd.min.js"></script>
@stack('scripts')
</body>
</html>
