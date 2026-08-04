<!DOCTYPE html>
<html>
<head>
    <style>
        body { font-family: Arial, sans-serif; background:#f4f4f4; padding:20px; }
        .card { background:#fff; border-radius:10px; padding:30px; max-width:500px; margin:auto; }
        .header { background:#1a6b3a; color:#fff; padding:15px 20px; border-radius:8px; margin-bottom:20px; }
        .header h2 { margin:0; font-size:18px; }
        .info-row { display:flex; justify-content:space-between; padding:8px 0; border-bottom:1px solid #eee; }
        .label { color:#666; font-size:13px; }
        .value { font-weight:bold; font-size:13px; }
        .nominal { font-size:22px; font-weight:bold; color:#1a6b3a; text-align:center; padding:15px; background:#e8f5ee; border-radius:8px; margin:16px 0; }
        .btn { display:inline-block; padding:12px 28px; background:#1a6b3a; color:#fff; text-decoration:none; border-radius:8px; font-weight:bold; margin:5px; }
        .btn-red { background:#842029; }
        .footer { text-align:center; color:#999; font-size:12px; margin-top:20px; }
    </style>
</head>
<body>
<div class="card">
    <div class="header">
        <h2>🔔 Notifikasi Pembayaran SPP</h2>
        <p style="margin:4px 0 0;font-size:13px;opacity:.85;">Perguruan Islam Juara Kota Padang Panjang</p>
    </div>

    <p>Yth. Admin/Bendahara,<br>
    Wali murid telah mengkonfirmasi pembayaran SPP dengan detail berikut:</p>

    <div class="info-row">
        <span class="label">Nama Siswa</span>
        <span class="value">{{ $data['nama_siswa'] }}</span>
    </div>
    <div class="info-row">
        <span class="label">Jenjang & Kelas</span>
        <span class="value">{{ $data['jenjang'] }} — Kelas {{ $data['kelas'] }}</span>
    </div>
    <div class="info-row">
        <span class="label">Bulan Tagihan</span>
        <span class="value">{{ $data['bulan'] }}</span>
    </div>
    <div class="info-row">
        <span class="label">Nama Wali Murid</span>
        <span class="value">{{ $data['nama_wali'] }}</span>
    </div>
    <div class="info-row">
        <span class="label">Waktu Konfirmasi</span>
        <span class="value">{{ $data['waktu'] }}</span>
    </div>

    <div class="nominal">
        Rp {{ number_format($data['jumlah'], 0, ',', '.') }}
    </div>

    <p style="text-align:center;color:#666;font-size:13px;">
        Silakan verifikasi pembayaran ini melalui dashboard:
    </p>

    <div style="text-align:center;">
        <a href="{{ $data['url_verifikasi'] }}" class="btn">✅ Buka Dashboard Verifikasi</a>
    </div>

    <div class="footer">
        Email ini dikirim otomatis oleh Sistem SPP Perguruan Islam Juara.<br>
        Jangan balas email ini.
    </div>
</div>
</body>
</html>
