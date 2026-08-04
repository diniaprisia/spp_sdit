<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Laporan Gaji {{ $namaBulan }} {{ $tahun }}</title>
    <style>
        * { box-sizing: border-box; margin: 0; padding: 0; }
        body { font-family: Arial, sans-serif; font-size: 12px; color: #000; background: #fff; }
        .no-print { background: #1a6b3a; padding: 12px 20px; display: flex; align-items: center; gap: 10px; flex-wrap:wrap; }
        .no-print select { padding: 6px 10px; border-radius: 6px; border: none; font-size: 13px; }
        .no-print button { padding: 8px 20px; background: #fff; color: #1a6b3a; border: none; border-radius: 6px; font-size: 13px; font-weight: 700; cursor: pointer; }
        .no-print a { color: rgba(255,255,255,0.8); text-decoration: none; font-size: 13px; }
        .container { padding: 20px 30px; max-width: 1000px; margin: 0 auto; }
        .header { text-align: center; margin-bottom: 20px; padding-bottom: 14px; border-bottom: 2px solid #1a6b3a; }
        .header img { width: 60px; height: 60px; object-fit: contain; margin-bottom: 8px; }
        .header h1 { font-size: 16px; font-weight: 700; color: #1a6b3a; }
        .header h2 { font-size: 13px; font-weight: 600; margin-top: 4px; }
        .header p  { font-size: 11px; color: #555; margin-top: 2px; }
        .summary { display: grid; grid-template-columns: repeat(3,1fr); gap: 10px; margin-bottom: 20px; }
        .summary-card { border: 1px solid #dee2e6; border-radius: 8px; padding: 12px; text-align: center; }
        .summary-card .label { font-size: 10px; color: #6c757d; text-transform: uppercase; font-weight: 600; }
        .summary-card .value { font-size: 14px; font-weight: 800; margin: 4px 0; }
        .c-green { color: #1a6b3a; } .c-red { color: #842029; } .c-amber { color: #856404; }
        table { width: 100%; border-collapse: collapse; margin-bottom: 20px; }
        th { background: #1a6b3a; color: #fff; padding: 8px 10px; text-align: left; font-size: 10px; font-weight: 700; }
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
    <a href="{{ route('admin.gaji.index') }}">← Kembali</a>
    <form method="GET" style="display:flex;gap:8px;margin-left:auto;flex-wrap:wrap;">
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
        <select name="unit">
            <option value="">Semua Unit</option>
            @foreach($unitList as $u)
            <option value="{{ $u }}" {{ $unit==$u ? 'selected':'' }}>{{ $u }}</option>
            @endforeach
        </select>
        <button type="submit">Tampilkan</button>
    </form>
    <button onclick="window.print()" style="background:#fff3cd;color:#856404;">🖨️ Cetak / Save PDF</button>
</div>

<div class="container">
    <div class="header">
        <img src="{{ asset('images/logo.jpeg') }}" alt="Logo">
        <h1>PERGURUAN ISLAM JUARA PADANG PANJANG</h1>
        <h2>LAPORAN GAJI PEGAWAI</h2>
        <p>Bulan {{ $namaBulan }} {{ $tahun }} {{ $unit ? '| Unit: '.$unit : '' }} | Dicetak: {{ now()->format('d/m/Y H:i') }}</p>
    </div>

    <div class="summary">
        <div class="summary-card">
            <div class="label">Total Gaji Kotor</div>
            <div class="value c-amber">Rp {{ number_format($totalGajiKotor,0,',','.') }}</div>
        </div>
        <div class="summary-card">
            <div class="label">Total Potongan</div>
            <div class="value c-red">Rp {{ number_format($totalPotongan,0,',','.') }}</div>
        </div>
        <div class="summary-card">
            <div class="label">Total Gaji Bersih</div>
            <div class="value c-green">Rp {{ number_format($totalGajiBersih,0,',','.') }}</div>
        </div>
    </div>

    <table>
        <thead>
            <tr>
                <th>No</th>
                <th>Nama Pegawai</th>
                <th>Jabatan</th>
                <th>Unit</th>
                <th>No Rekening</th>
                <th>Gaji Kotor</th>
                <th>Potongan</th>
                <th>Gaji Bersih</th>
            </tr>
        </thead>
        <tbody>
            @forelse($slipGajis as $i => $s)
            <tr>
                <td>{{ $i+1 }}</td>
                <td><strong>{{ $s->nama_pegawai }}</strong></td>
                <td style="font-size:10px;">{{ $s->jabatan ?? '-' }}</td>
                <td>{{ $s->unit }}</td>
                <td style="font-family:monospace;font-size:10px;">{{ $s->no_rekening ?? '-' }}</td>
                <td>Rp {{ number_format($s->total_pendapatan,0,',','.') }}</td>
                <td style="color:#842029;">Rp {{ number_format($s->total_potongan,0,',','.') }}</td>
                <td><strong style="color:#1a6b3a;">Rp {{ number_format($s->gaji_bersih,0,',','.') }}</strong></td>
            </tr>
            @empty
            <tr><td colspan="8" style="text-align:center;padding:20px;">Belum ada data gaji.</td></tr>
            @endforelse
        </tbody>
        <tfoot>
            <tr>
                <td colspan="5" style="font-weight:700;text-align:right;background:#f8f9fa;">Total:</td>
                <td style="font-weight:700;background:#f8f9fa;">Rp {{ number_format($totalGajiKotor,0,',','.') }}</td>
                <td style="font-weight:700;color:#842029;background:#f8f9fa;">Rp {{ number_format($totalPotongan,0,',','.') }}</td>
                <td style="font-weight:800;color:#1a6b3a;background:#f8f9fa;">Rp {{ number_format($totalGajiBersih,0,',','.') }}</td>
            </tr>
        </tfoot>
    </table>

    <div class="footer">
        <div class="footer-box">
            <div class="title">Mengetahui,<br>Pimpinan Perguruan</div>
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
