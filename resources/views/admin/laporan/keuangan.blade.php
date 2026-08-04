<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Laporan Keuangan {{ $namaBulan }} {{ $tahun }}</title>
    <style>
        * { box-sizing: border-box; margin: 0; padding: 0; }
        body { font-family: Arial, sans-serif; font-size: 12px; color: #000; background: #fff; }
        .no-print { background: #1a6b3a; padding: 12px 20px; display: flex; align-items: center; gap: 10px; }
        .no-print select { padding: 6px 10px; border-radius: 6px; border: none; font-size: 13px; }
        .no-print button { padding: 8px 20px; background: #fff; color: #1a6b3a; border: none; border-radius: 6px; font-size: 13px; font-weight: 700; cursor: pointer; }
        .no-print a { color: rgba(255,255,255,0.8); text-decoration: none; font-size: 13px; }
        .container { padding: 20px 30px; max-width: 900px; margin: 0 auto; }
        .header { text-align: center; margin-bottom: 20px; padding-bottom: 14px; border-bottom: 2px solid #1a6b3a; }
        .header img { width: 60px; height: 60px; object-fit: contain; margin-bottom: 8px; }
        .header h1 { font-size: 16px; font-weight: 700; color: #1a6b3a; }
        .header h2 { font-size: 13px; font-weight: 600; margin-top: 4px; }
        .header p  { font-size: 11px; color: #555; margin-top: 2px; }
        .summary { display: grid; grid-template-columns: repeat(3,1fr); gap: 10px; margin-bottom: 20px; }
        .summary-card { border: 1px solid #dee2e6; border-radius: 8px; padding: 12px; text-align: center; }
        .summary-card .label { font-size: 10px; color: #6c757d; text-transform: uppercase; font-weight: 600; }
        .summary-card .value { font-size: 16px; font-weight: 800; margin: 4px 0; }
        .c-green { color: #1a6b3a; } .c-red { color: #842029; } .c-blue { color: #1a6fc4; }
        .section-title { font-size: 13px; font-weight: 700; margin: 16px 0 8px; padding: 6px 10px; background: #f8f9fa; border-left: 3px solid #1a6b3a; }
        table { width: 100%; border-collapse: collapse; margin-bottom: 16px; }
        th { background: #1a6b3a; color: #fff; padding: 8px 10px; text-align: left; font-size: 11px; font-weight: 700; }
        td { padding: 7px 10px; border-bottom: 1px solid #f0f2f5; font-size: 11px; }
        tr:nth-child(even) td { background: #f8f9fa; }
        .footer { margin-top: 30px; display: grid; grid-template-columns: 1fr 1fr; gap: 20px; }
        .footer-box { text-align: center; }
        .footer-box .title { font-size: 11px; font-weight: 600; margin-bottom: 60px; }
        .footer-box .name  { font-size: 11px; font-weight: 700; border-top: 1px solid #000; padding-top: 4px; display: inline-block; min-width: 150px; }
        @media print { .no-print { display: none !important; } }
    </style>
</head>
<body>
<div class="no-print">
    <a href="{{ route('admin.pengeluaran.index') }}">← Kembali</a>
    <form method="GET" style="display:flex;gap:8px;margin-left:auto;">
        <select name="bulan">
            @foreach($bulanList as $num => $nama)
            <option value="{{ $num }}" {{ $bulan==$num ? 'selected':'' }}>{{ $nama }}</option>
            @endforeach
        </select>
        <select name="tahun">
            @for($y=now()->year;$y>=now()->year-2;$y--)
            <option value="{{ $y }}" {{ $tahun==$y ? 'selected':'' }}>{{ $y }}</option>
            @endfor
        </select>
        <button type="submit">Tampilkan</button>
    </form>
    <button onclick="window.print()" style="background:#fff3cd;color:#856404;">🖨️ Cetak / Save PDF</button>
</div>

<div class="container">
    <div class="header">
        <img src="{{ asset('images/logo.jpeg') }}" alt="Logo">
        <h1>PERGURUAN ISLAM JUARA PADANG PANJANG</h1>
        <h2>LAPORAN KEUANGAN</h2>
        <p>Bulan {{ $namaBulan }} {{ $tahun }} | Dicetak: {{ now()->format('d/m/Y H:i') }}</p>
    </div>

    <div class="summary">
        <div class="summary-card">
            <div class="label">Total Pemasukan</div>
            <div class="value c-green">Rp {{ number_format($totalPemasukan,0,',','.') }}</div>
        </div>
        <div class="summary-card">
            <div class="label">Total Pengeluaran</div>
            <div class="value c-red">Rp {{ number_format($totalPengeluaran,0,',','.') }}</div>
        </div>
        <div class="summary-card">
            <div class="label">Saldo</div>
            <div class="value {{ $saldo >= 0 ? 'c-blue' : 'c-red' }}">Rp {{ number_format(abs($saldo),0,',','.') }}</div>
            <div style="font-size:10px;color:#6c757d;">{{ $saldo >= 0 ? 'Surplus' : 'Defisit' }}</div>
        </div>
    </div>

    <div class="section-title">📥 Pemasukan</div>
    <table>
        <thead>
            <tr><th>No</th><th>Nama Siswa</th><th>Bulan</th><th>Jumlah</th><th>Tanggal</th></tr>
        </thead>
        <tbody>
            @forelse($pemasukans as $i => $p)
            <tr>
                <td>{{ $i+1 }}</td>
                <td><strong>{{ $p->nama_siswa }}</strong></td>
                <td>{{ $p->bulan }}</td>
                <td>Rp {{ number_format($p->jumlah_bayar,0,',','.') }}</td>
                <td>{{ \Carbon\Carbon::parse($p->created_at)->format('d/m/Y') }}</td>
            </tr>
            @empty
            <tr><td colspan="5" style="text-align:center;padding:16px;">Belum ada pemasukan.</td></tr>
            @endforelse
        </tbody>
        <tfoot>
            <tr>
                <td colspan="3" style="font-weight:700;text-align:right;background:#f8f9fa;">Total:</td>
                <td colspan="2" style="font-weight:800;color:#1a6b3a;background:#f8f9fa;">Rp {{ number_format($totalPemasukan,0,',','.') }}</td>
            </tr>
        </tfoot>
    </table>

    <div class="section-title">📤 Pengeluaran</div>
    <table>
        <thead>
            <tr><th>No</th><th>Judul</th><th>Kategori</th><th>Jumlah</th><th>Tanggal</th></tr>
        </thead>
        <tbody>
            @forelse($pengeluarans as $i => $p)
            <tr>
                <td>{{ $i+1 }}</td>
                <td><strong>{{ $p->judul }}</strong></td>
                <td>{{ $p->kategori }}</td>
                <td>Rp {{ number_format($p->jumlah,0,',','.') }}</td>
                <td>{{ \Carbon\Carbon::parse($p->tanggal)->format('d/m/Y') }}</td>
            </tr>
            @empty
            <tr><td colspan="5" style="text-align:center;padding:16px;">Belum ada pengeluaran.</td></tr>
            @endforelse
        </tbody>
        <tfoot>
            <tr>
                <td colspan="3" style="font-weight:700;text-align:right;background:#f8f9fa;">Total:</td>
                <td colspan="2" style="font-weight:800;color:#842029;background:#f8f9fa;">Rp {{ number_format($totalPengeluaran,0,',','.') }}</td>
            </tr>
        </tfoot>
    </table>

    <div class="footer">
        <div class="footer-box">
            <div class="title">Mengetahui,<br>Kepala Sekolah</div>
            <div class="name">( ________________________ )</div>
        </div>
        <div class="footer-box">
            <div class="title">Padang Panjang, {{ now()->format('d') }} {{ $namaBulan }} {{ $tahun }}<br>Bendahara</div>
            <div class="name">( ________________________ )</div>
        </div>
    </div>
</div>
</body>
</html>
