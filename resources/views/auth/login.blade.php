<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login — Perguruan Islam Juara</title>
    <link rel="icon" type="image/jpeg" href="{{ asset('images/logo.jpeg') }}">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <style>
        * { box-sizing: border-box; margin: 0; padding: 0; }

        body {
            font-family: 'Plus Jakarta Sans', 'Segoe UI', sans-serif;
            min-height: 100vh;
            display: flex;
            background: #f0f2f5;
        }

        /* ── KIRI: Panel Biru ── */
        .left-panel {
            width: 45%;
            background: linear-gradient(145deg, #114d29 0%, #1a6b3a 50%, #28a745 100%);
            display: flex;
            flex-direction: column;
            align-items: center;
            justify-content: center;
            padding: 48px;
            position: relative;
            overflow: hidden;
        }

        .left-panel::before {
            content: '';
            position: absolute;
            width: 400px; height: 400px;
            background: rgba(255,255,255,0.04);
            border-radius: 50%;
            top: -100px; right: -100px;
        }
        .left-panel::after {
            content: '';
            position: absolute;
            width: 300px; height: 300px;
            background: rgba(255,255,255,0.04);
            border-radius: 50%;
            bottom: -80px; left: -80px;
        }

        .left-logo {
           width: 120px; height: 120px;
           background: rgba(255,255,255,0.15);
           border-radius: 24px;
           display: flex; align-items: center; justify-content: center;
           margin-bottom: 28px;
           backdrop-filter: blur(10px);
           border: 1px solid rgba(255,255,255,0.2);
           overflow: hidden;
        }

         .left-logo img {
           width: 100%;
           height: 100%;
           object-fit: cover;
           padding: 0;
           border-radius: 20px;
        }
        .left-logo-placeholder {
            font-size: 48px;
            color: rgba(255,255,255,0.9);
        }

        .left-school {
            text-align: center;
            color: #fff;
            position: relative;
            z-index: 1;
        }
        .left-school h1 {
            font-size: 26px;
            font-weight: 800;
            margin-bottom: 8px;
            line-height: 1.2;
        }
        .left-school p {
            font-size: 14px;
            color: rgba(255,255,255,0.7);
            margin-bottom: 32px;
        }

        .jenjang-badges {
            display: flex;
            gap: 10px;
            margin-top: 8px;
        }
        .jenjang-badge {
            padding: 6px 16px;
            border-radius: 99px;
            font-size: 12px;
            font-weight: 700;
            border: 1.5px solid rgba(255,255,255,0.3);
            color: #fff;
            background: rgba(255,255,255,0.1);
        }

        .left-divider {
            width: 60px; height: 3px;
            background: rgba(255,255,255,0.3);
            border-radius: 99px;
            margin: 24px auto;
        }

        .left-tagline {
            font-size: 13px;
            color: rgba(255,255,255,0.6);
            text-align: center;
            line-height: 1.6;
        }

        /* ── KANAN: Form Login ── */
        .right-panel {
            flex: 1;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 48px;
        }

        .login-box {
            width: 100%;
            max-width: 400px;
        }

        .login-title {
            font-size: 24px;
            font-weight: 800;
            color: #1a3a5c;
            margin-bottom: 6px;
        }
        .login-sub {
            font-size: 13px;
            color: #6c757d;
            margin-bottom: 36px;
        }

        .form-label {
            font-size: 13px;
            font-weight: 600;
            color: #374151;
            margin-bottom: 6px;
        }

        .input-group-custom {
            position: relative;
            margin-bottom: 20px;
        }
        .input-icon {
            position: absolute;
            left: 14px; top: 50%;
            transform: translateY(-50%);
            color: #9ca3af;
            font-size: 16px;
            z-index: 2;
        }
        .form-input {
            width: 100%;
            padding: 11px 14px 11px 42px;
            border: 1.5px solid #e5e7eb;
            border-radius: 10px;
            font-size: 14px;
            font-family: inherit;
            color: #1f2937;
            background: #fff;
            transition: border-color .18s, box-shadow .18s;
            outline: none;
        }
        .form-input:focus {
            border-color: #1a6fc4;
            box-shadow: 0 0 0 3px rgba(26,111,196,0.12);
        }
        .form-input.is-invalid {
            border-color: #dc3545;
        }
        .toggle-password {
            position: absolute;
            right: 14px; top: 50%;
            transform: translateY(-50%);
            color: #9ca3af;
            cursor: pointer;
            font-size: 16px;
            z-index: 2;
        }
        .toggle-password:hover { color: #374151; }

        .invalid-msg {
            font-size: 12px;
            color: #dc3545;
            margin-top: 5px;
            display: flex;
            align-items: center;
            gap: 4px;
        }

        .alert-error {
            background: #fef2f2;
            border: 1px solid #fecaca;
            border-radius: 10px;
            padding: 12px 16px;
            font-size: 13px;
            color: #dc2626;
            margin-bottom: 20px;
            display: flex;
            align-items: center;
            gap: 8px;
        }

        .btn-login {
            width: 100%;
            padding: 12px;
            background: linear-gradient(135deg, #1a6b3a, #114d29);
            color: #fff;
            border: none;
            border-radius: 10px;
            font-size: 15px;
            font-weight: 700;
            font-family: inherit;
            cursor: pointer;
            transition: opacity .18s, transform .1s;
            box-shadow: 0 4px 14px rgba(26, 107, 58, 0.3);
            margin-top: 8px;
        }
        .btn-login:hover   { opacity: .9; }
        .btn-login:active  { transform: scale(.98); }

        .login-footer {
            text-align: center;
            margin-top: 24px;
            font-size: 12px;
            color: #9ca3af;
        }

        @media (max-width: 768px) {
            .left-panel { display: none; }
            .right-panel { padding: 32px 24px; }
        }
    </style>
</head>
<body>

    {{-- KIRI --}}
    <div class="left-panel">
        <div class="left-logo">
            {{-- Jika sudah punya logo, ganti dengan: --}}
            <img src="{{ asset('images/logo.jpeg') }}" alt="Logo">
        </div>

        <div class="left-school">
            <h1>Perguruan Islam Juara</h1>
            <p>Kota Padang Panjang</p>
            <div class="jenjang-badges">
                <span class="jenjang-badge">TKIT</span>
                <span class="jenjang-badge">SDIT</span>
                <span class="jenjang-badge">SMPIT</span>
            </div>
        </div>

        <div class="left-divider"></div>

        <p class="left-tagline">
            Sistem Informasi Keuangan<br>
            Pembayaran SPP & Ekskul
        </p>
    </div>

    {{-- KANAN --}}
    <div class="right-panel">
        <div class="login-box">

            <div class="login-title">Selamat Datang 👋</div>
            <div class="login-sub">Masuk ke sistem informasi keuangan sekolah</div>

            {{-- Alert error --}}
            @if($errors->has('username') || $errors->has('password') || session('error'))
            <div class="alert-error">
                <i class="bi bi-exclamation-circle-fill"></i>
                {{ $errors->first('username') ?? $errors->first('password') ?? session('error') ?? 'Username atau password salah.' }}
            </div>
            @endif

            <form method="POST" action="{{ route('login') }}">
                @csrf

                {{-- Username --}}
                <div>
                    <label class="form-label">Username</label>
                    <div class="input-group-custom">
                        <i class="bi bi-person-fill input-icon"></i>
                        <input type="text" name="username"
                            class="form-input {{ $errors->has('username') ? 'is-invalid' : '' }}"
                            placeholder="Masukkan username"
                            value="{{ old('username') }}"
                            required autofocus>
                    </div>
                </div>

                {{-- Password --}}
                <div>
                    <label class="form-label">Password</label>
                    <div class="input-group-custom" style="margin-bottom:8px;">
                        <i class="bi bi-lock-fill input-icon"></i>
                        <input type="password" name="password" id="passwordInput"
                            class="form-input {{ $errors->has('password') ? 'is-invalid' : '' }}"
                            placeholder="Masukkan password"
                            required>
                        <span class="toggle-password" onclick="togglePassword()">
                            <i class="bi bi-eye" id="eyeIcon"></i>
                        </span>
                    </div>
                </div>

                <button type="submit" class="btn-login">
                    <i class="bi bi-box-arrow-in-right me-2"></i> MASUK
                </button>

                <div style="text-align:center;margin-top:16px;font-size:13px;color:#6c757d;">
                    Belum punya akun?
                    <a href="{{ route('register') }}" style="color:#1a6b3a;font-weight:600;">Daftar di sini</a>
                </div>
            </form>
        </div>
    </div>
<script>
function togglePassword() {
    const input = document.getElementById('passwordInput');
    const icon  = document.getElementById('eyeIcon');
    if (input.type === 'password') {
        input.type = 'text';
        icon.className = 'bi bi-eye-slash';
    } else {
        input.type = 'password';
        icon.className = 'bi bi-eye';
    }
}
</script>
</body>
</html>
