<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Daftar Akun Wali Murid</title>
    <link rel="icon" type="image/jpeg" href="{{ asset('images/logo.jpeg') }}">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <style>
        body { font-family: 'Plus Jakarta Sans', sans-serif; background: #f0f2f5; min-height: 100vh; display: flex; align-items: center; justify-content: center; padding: 20px; }
        .card-login { background: #fff; border-radius: 16px; padding: 36px 32px; width: 100%; max-width: 460px; box-shadow: 0 8px 32px rgba(0,0,0,0.08); }
        .form-control { border-radius: 10px; padding: 10px 14px; font-size: 14px; border: 1.5px solid #e5e7eb; font-family: inherit; }
        .form-control:focus { border-color: #1a6b3a; box-shadow: 0 0 0 3px rgba(26,107,58,.1); }
        .btn-primary { background: linear-gradient(135deg,#1a6b3a,#114d29); border: none; border-radius: 10px; padding: 11px; font-size: 14px; font-weight: 700; width: 100%; }
        .btn-primary:hover { opacity: .88; background: linear-gradient(135deg,#1a6b3a,#114d29); }
        .form-label { font-size: 13px; font-weight: 600; margin-bottom: 5px; }
        .alert { border-radius: 10px; font-size: 13px; }
        .siswa-card { background: #e8f5ee; border-radius: 12px; padding: 16px; margin-bottom: 20px; display: flex; align-items: center; gap: 14px; }
        .siswa-avatar { width: 48px; height: 48px; border-radius: 12px; background: #1a6b3a; color: #fff; display: flex; align-items: center; justify-content: center; font-size: 20px; flex-shrink: 0; }
    </style>
</head>
<body>
<div class="card-login">
    {{-- Logo --}}
    <div style="text-align:center;margin-bottom:24px;">
        <img src="{{ asset('images/logo.jpeg') }}" alt="Logo" style="width:60px;height:60px;border-radius:14px;object-fit:contain;margin-bottom:12px;">
        <div style="font-size:18px;font-weight:800;color:#1a6b3a;">Daftar Akun Wali Murid</div>
        <div style="font-size:12px;color:#6c757d;margin-top:4px;">Perguruan Islam Juara Padang Panjang</div>
    </div>

    @if(session('error'))
        <div class="alert alert-danger"><i class="bi bi-x-circle-fill me-2"></i>{{ session('error') }}</div>
    @endif
    @if(session('success'))
        <div class="alert alert-success"><i class="bi bi-check-circle-fill me-2"></i>{{ session('success') }}</div>
    @endif

    @if(!isset($siswa))
    {{-- Step 1: Cari siswa dengan NISN --}}
    <div style="background:#fff3cd;border-radius:10px;padding:12px 14px;margin-bottom:20px;font-size:13px;color:#856404;">
        <i class="bi bi-info-circle-fill me-2"></i>
        Masukkan NISN anak Anda untuk memulai pendaftaran akun.
    </div>

    <form action="{{ route('register.cari') }}" method="POST">
        @csrf
        <div class="mb-3">
            <label class="form-label">NISN Anak <span style="color:#dc3545;">*</span></label>
            <input type="text" name="nisn" value="{{ old('nisn') }}"
                class="form-control @error('nisn') is-invalid @enderror"
                placeholder="Masukkan NISN anak" autofocus>
            @error('nisn')<div class="invalid-feedback">{{ $message }}</div>@enderror
        </div>
        <button type="submit" class="btn btn-primary">
            <i class="bi bi-search me-2"></i> Cari Data Siswa
        </button>
    </form>

    @else
    {{-- Step 2: Isi form akun --}}
    <div class="siswa-card">
        <div class="siswa-avatar"><i class="bi bi-person-fill"></i></div>
        <div>
            <div style="font-weight:700;font-size:14px;">{{ $siswa->nama }}</div>
            <div style="font-size:12px;color:#1a6b3a;">{{ $siswa->jenjang }} — Kelas {{ $siswa->kelas }}</div>
            <div style="font-size:11px;color:#6c757d;">NISN: {{ $siswa->nisn }}</div>
        </div>
        <i class="bi bi-check-circle-fill ms-auto" style="color:#1a6b3a;font-size:20px;"></i>
    </div>

    <form action="{{ route('register.store') }}" method="POST">
        @csrf
        <input type="hidden" name="siswa_id" value="{{ $siswa->id }}">

        <div class="mb-3">
            <label class="form-label">Nama Anda (Orang Tua/Wali) <span style="color:#dc3545;">*</span></label>
            <input type="text" name="name" value="{{ old('name') }}"
                class="form-control @error('name') is-invalid @enderror"
                placeholder="Nama lengkap orang tua/wali">
            @error('name')<div class="invalid-feedback">{{ $message }}</div>@enderror
        </div>

        <div class="mb-3">
            <label class="form-label">Username <span style="color:#dc3545;">*</span></label>
            <input type="text" name="username" value="{{ old('username') }}"
                class="form-control @error('username') is-invalid @enderror"
                placeholder="Buat username untuk login">
            <div style="font-size:11px;color:#6c757d;margin-top:4px;">Minimal 4 karakter, tanpa spasi</div>
            @error('username')<div class="invalid-feedback">{{ $message }}</div>@enderror
        </div>

        <div class="mb-3">
            <label class="form-label">Password <span style="color:#dc3545;">*</span></label>
            <input type="password" name="password"
                class="form-control @error('password') is-invalid @enderror"
                placeholder="Minimal 6 karakter">
            @error('password')<div class="invalid-feedback">{{ $message }}</div>@enderror
        </div>

        <div class="mb-4">
            <label class="form-label">Konfirmasi Password <span style="color:#dc3545;">*</span></label>
            <input type="password" name="password_confirmation"
                class="form-control"
                placeholder="Ulangi password">
        </div>

        <button type="submit" class="btn btn-primary">
            <i class="bi bi-person-plus-fill me-2"></i> Buat Akun
        </button>
    </form>
    @endif

    <div style="text-align:center;margin-top:20px;font-size:13px;color:#6c757d;">
        Sudah punya akun?
        <a href="{{ route('login') }}" style="color:#1a6b3a;font-weight:600;">Login di sini</a>
    </div>
</div>
</body>
</html>
