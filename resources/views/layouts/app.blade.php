<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'PPDB') - Perguruan Islam Juara</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.0/font/bootstrap-icons.css">

    <style>
        :root {
            --primary: #1a6b3a;
            --secondary: #148f77;
            --accent: #f39c12;
            --bg-light: #f0f4f8;
        }

        body {
            background: var(--bg-light);
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            overflow-x: hidden;
        }

        /* Sidebar Styling */
        .sidebar {
            background: var(--primary);
            min-height: 100vh;
            padding-top: 1rem;
            position: fixed;
            width: inherit;
        }

        .sidebar a {
            color: rgba(255,255,255,0.85);
            text-decoration: none;
            display: block;
            padding: 12px 20px;
            border-radius: 8px;
            margin: 4px 12px;
            transition: all .2s;
        }

        .sidebar a:hover, .sidebar a.active {
            background: rgba(255,255,255,0.15);
            color: #fff;
        }

        .sidebar .brand {
            color: #fff;
            font-weight: 700;
            font-size: 1.2rem;
            padding: 15px 20px;
            margin-bottom: 1rem;
            border-bottom: 1px solid rgba(255,255,255,0.2);
            line-height: 1.2;
        }

        /* Content Area */
        .main-content {
            margin-left: 16.666667%; /* Menyesuaikan col-md-2 */
            padding: 2.5rem;
            min-height: 100vh;
        }

        .card {
            border: none;
            border-radius: 12px;
            box-shadow: 0 4px 20px rgba(0,0,0,.05);
        }

        .card-header {
            background: linear-gradient(135deg, var(--primary), var(--secondary));
            color: #fff;
            border-radius: 12px 12px 0 0 !important;
            padding: 1rem 1.5rem;
            font-weight: 600;
        }

        .btn-primary { background: var(--primary); border-color: var(--primary); }
        .btn-success { background: var(--secondary); border-color: var(--secondary); }

        .user-panel {
            position: absolute;
            bottom: 0;
            width: 100%;
            padding: 15px;
            background: rgba(0,0,0,0.1);
        }
    </style>
    @stack('styles')
</head>
<body>

<div class="container-fluid">
    <div class="row">
        <div class="col-md-2 sidebar p-0 d-none d-md-block">
            <div class="brand">
                <i class="bi bi-mortarboard-fill me-2"></i>PPDB Juara
                <small class="d-block mt-1" style="font-size:.7rem; font-weight:400; opacity:.7">
                    {{ auth()->user()->isAdmin() ? 'Administrator' : 'Dashboard Pendaftar' }}
                </small>
            </div>

            <nav>
                @if(auth()->user()->isAdmin())
                    <a href="{{ route('admin.dashboard') }}" class="{{ request()->routeIs('admin.dashboard') ? 'active' : '' }}">
                        <i class="bi bi-speedometer2 me-2"></i> Dashboard
                    </a>
                    <a href="{{ route('admin.pendaftaran.index') }}" class="{{ request()->routeIs('admin.pendaftaran.*') ? 'active' : '' }}">
                        <i class="bi bi-people me-2"></i> Data Pendaftar
                    </a>
                    <a href="{{ route('admin.notifikasi.index') }}">
                        <i class="bi bi-bell me-2"></i> Notifikasi
                    </a>
                    <a href="{{ route('admin.pengaturan.index') }}">
                        <i class="bi bi-gear me-2"></i> Pengaturan
                    </a>
                @else
                    <a href="{{ route('user.dashboard') }}" class="{{ request()->routeIs('user.dashboard') ? 'active' : '' }}">
                        <i class="bi bi-house me-2"></i> Dashboard
                    </a>
                    <a href="{{ route('user.pendaftaran.index') }}">
                        <i class="bi bi-file-earmark-text me-2"></i> Pendaftaran Saya
                    </a>
                @endif
            </nav>

            <div class="user-panel">
                <div style="color:rgba(255,255,255,.8); font-size:.85rem; margin-bottom: 10px;">
                    <i class="bi bi-person-circle me-2"></i>{{ auth()->user()->name }}
                </div>
                <form action="{{ route('logout') }}" method="POST">
                    @csrf
                    <button type="submit" class="btn btn-sm w-100 btn-light opacity-75 text-start">
                        <i class="bi bi-box-arrow-left me-2"></i> Logout
                    </button>
                </form>
            </div>
        </div>

        <main class="col-md-10 main-content">
            @if(session('success'))
                <div class="alert alert-success alert-dismissible fade show" role="alert">
                    {{ session('success') }}
                    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                </div>
            @endif

            @if(session('error'))
                <div class="alert alert-danger alert-dismissible fade show" role="alert">
                    {{ session('error') }}
                    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                </div>
            @endif

            @yield('content')
        </main>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
@stack('scripts')
</body>
</html>
