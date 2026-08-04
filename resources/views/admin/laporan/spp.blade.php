<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Laporan SPP {{ $namaBulan }} {{ $tahun }}</title>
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

        .summary { display: grid; grid-template-columns: repeat(4,1fr); gap: 10px; margin-bottom: 20px; }
        .summary-card { border: 1px solid #dee2e6; border-radius: 8px; padding: 12px; text-align: center; }
        .summary-card .label { font-size: 10px; color: #6c757d; text-transform: uppercase; font-weight: 600; }
        .summary-card .value { font-size: 18px; font-weight: 800; margin: 4px 0; }
        .summary-card .sub   { font-size: 11px; color: #6c757d; }
        .c-green { color: #1a6b3a; }
        .c-amber { color: #856404; }
        .c-red   { color: #842029; }
        .c-blue  { color: #1a6fc4; }

        table { width: 100%; border-collapse: collapse; margin-bottom: 20px; }
        th { background: #1a6b3a; color: #fff; padding: 8px 10px; text-align: left; font-size: 11px; font-weight: 700; }
        td { padding: 7px 10px; border-bottom: 1px solid #f0f2f5; font-size: 11px; }
        tr:nth-child(even) td { background: #f8f9fa; }
        .pill { display: inline-block; padding: 2px 8px; border-radius: 99px; font-size: 10px; font-weight: 700; }
        .pill-lunas  { background: #d4edda; color: #1a6b3a; }
        .pill-tunggu { background: #fff3cd; color: #856404; }
        .pill-belum  { background: #f8d7da; color: #842029; }

        .footer { margin-top: 30px; display: grid; grid-template-columns: 1fr 1fr; gap: 20px; }
        .footer-box { text-align: center; }
        .footer-box .title { font-size: 11px; font-weight: 600; margin-bottom: 60px; }
        .footer-box .name  { font-size: 11px; font-weight: 700; border-top: 1px solid #000; padding-top: 4px; display: inline-block; min-width: 150px; }

        @media print {
            .no-print { display: none !important; }
            body { padding: 0; }
            .container { padding: 15px; }
        }
    </style>
</head>
<body>

{{-- Toolbar (tidak ikut print) --}}
<div class="no-print">
    <a href="{{ route('admin.spp.index') }}">← Kembali</a>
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
    {{-- Header --}}
    <div class="header">
        <img src="{{ asset('images/logo.jpeg') }}" alt="Logo">
        <h1>PERGURUAN ISLAM JUARA PADANG PANJANG</h1>
        <h2>LAPORAN PEMBAYARAN SPP</h2>
        <p>Bulan {{ $namaBulan }} {{ $tahun }} | Dicetak: {{ now()->format('d/m/Y H:i') }}</p>
    </div>

    {{-- Ringkasan --}}
    <div class="summary">
        <div class="summary-card">
            <div class="label">Total Tagihan</div>
            <div class="value c-blue">{{ $tagihans->count() }}</div>
            <div class="sub">siswa</div>
        </div>
        <div class="summary-card">
            <div class="label">Sudah Lunas</div>
            <div class="value c-green">{{ $totalLunas }}</div>
            <div class="sub">siswa</div>
        </div>
        <div class="summary-card">
            <div class="label">Menunggu</div>
            <div class="value c-amber">{{ $totalPending }}</div>
            <div class="sub">siswa</div>
        </div>
        <div class="summary-card">
            <div class="label">Belum Bayar</div>
            <div class="value c-red">{{ $totalBelum }}</div>
            <div class="sub">siswa</div>
        </div>
    </div>

    <div style="display:flex;justify-content:space-between;margin-bottom:10px;font-size:12px;">
        <div>Total Terkumpul: <strong class="c-green">Rp {{ number_format($totalTerkumpul,0,',','.') }}</strong></div>
        <div>Total Tagihan: <strong>Rp {{ number_format($totalTagihan,0,',','.') }}</strong></div>
    </div>

    {{-- Tabel --}}
    <table>
        <thead>
            <tr>
                <th>No</th>
                <th>Nama Siswa</th>
                <th>NISN</th>
                <th>Jenjang</th>
                <th>Kelas</th>
                <th>Jumlah</th>
                <th>Status</th>
            </tr>
        </thead>
        <tbody>
            @forelse($tagihans as $i => $t)
            <tr>
                <td>{{ $i+1 }}</td>
                <td><strong>{{ $t->siswa->nama ?? '-' }}</strong></td>
                <td style="font-family:monospace;">{{ $t->siswa->nisn ?? '-' }}</td>
                <td>{{ $t->siswa->jenjang ?? '-' }}</td>
                <td>{{ $t->siswa->kelas ?? '-' }}</td>
                <td>Rp {{ number_format($t->jumlah,0,',','.') }}</td>
                <td>
                    @if($t->status=='lunas')
                        <span class="pill pill-lunas">Lunas</span>
                    @elseif($t->status=='menunggu_verifikasi')
                        <span class="pill pill-tunggu">Menunggu</span>
                    @else
                        <span class="pill pill-belum">Belum Bayar</span>
                    @endif
                </td>
            </tr>
            @empty
            <tr><td colspan="7" style="text-align:center;padding:20px;">Belum ada data tagihan.</td></tr>
            @endforelse
        </tbody>
        <tfoot>
            <tr>
                <td colspan="5" style="font-weight:700;text-align:right;background:#f8f9fa;">Total Terkumpul:</td>
                <td colspan="2" style="font-weight:800;color:#1a6b3a;background:#f8f9fa;">Rp {{ number_format($totalTerkumpul,0,',','.') }}</td>
            </tr>
        </tfoot>
    </table>

    {{-- TTD --}}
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
