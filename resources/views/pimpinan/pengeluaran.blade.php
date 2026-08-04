@extends('layouts.pimpinan')

@section('title', 'Laporan Pengeluaran')

@section('content')
<div class="section-card">
    <div class="card-head">
        <h2><i class="bi bi-graph-down-arrow"></i> Laporan Pengeluaran Sekolah</h2>
    </div>

    <div style="padding: 20px;">

        {{-- Filter --}}
        <form method="GET" action="{{ route('pimpinan.pengeluaran') }}" style="display:flex;gap:10px;flex-wrap:wrap;margin-bottom:20px;">
            <select name="periode" class="form-input" style="width:auto;" onchange="this.form.submit()">
                <option value="harian"  {{ $periode=='harian'  ? 'selected' : '' }}>Harian</option>
                <option value="bulanan" {{ $periode=='bulanan' ? 'selected' : '' }}>Bulanan</option>
                <option value="tahunan" {{ $periode=='tahunan' ? 'selected' : '' }}>Tahunan</option>
            </select>

            @if($periode == 'bulanan')
            <select name="bulan" class="form-input" style="width:auto;">
                @foreach([1=>'Januari',2=>'Februari',3=>'Maret',4=>'April',5=>'Mei',6=>'Juni',7=>'Juli',8=>'Agustus',9=>'September',10=>'Oktober',11=>'November',12=>'Desember'] as $num => $nama)
                <option value="{{ $num }}" {{ $bulan==$num ? 'selected' : '' }}>{{ $nama }}</option>
                @endforeach
            </select>
            @endif

            @if(in_array($periode, ['bulanan','tahunan']))
            <select name="tahun" class="form-input" style="width:auto;">
                @for($y = now()->year; $y >= 2023; $y--)
                <option value="{{ $y }}" {{ $tahun==$y ? 'selected' : '' }}>{{ $y }}</option>
                @endfor
            </select>
            @endif

            <button type="submit" class="btn-bayar" style="padding:8px 18px;">
                <i class="bi bi-search"></i> Tampilkan
            </button>
        </form>

        {{-- Total --}}
        <div style="background:#fde8e8;border-radius:10px;padding:16px 20px;margin-bottom:20px;display:flex;justify-content:space-between;align-items:center;">
            <div style="font-size:13px;color:#842029;font-weight:600;">Total Pengeluaran</div>
            <div style="font-size:20px;font-weight:800;color:#842029;">Rp {{ number_format($total, 0, ',', '.') }}</div>
        </div>

        {{-- Tabel --}}
        @if($pengeluarans->count() > 0)
        <div style="overflow-x:auto;">
            <table style="width:100%;border-collapse:collapse;font-size:13px;">
                <thead>
                    <tr style="background:#f8f9fa;border-bottom:2px solid #dee2e6;">
                        <th style="padding:10px 12px;text-align:left;">#</th>
                        <th style="padding:10px 12px;text-align:left;">Judul</th>
                        <th style="padding:10px 12px;text-align:left;">Kategori</th>
                        <th style="padding:10px 12px;text-align:left;">Tanggal</th>
                        <th style="padding:10px 12px;text-align:left;">Keterangan</th>
                        <th style="padding:10px 12px;text-align:right;">Jumlah</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($pengeluarans as $i => $p)
                    <tr style="border-bottom:1px solid #f0f0f0;">
                        <td style="padding:10px 12px;color:#6c757d;">{{ $pengeluarans->firstItem() + $i }}</td>
                        <td style="padding:10px 12px;font-weight:600;">{{ $p->judul }}</td>
                        <td style="padding:10px 12px;">
                            <span style="background:#f8f9fa;border:1px solid #dee2e6;border-radius:6px;padding:2px 8px;font-size:11px;">
                                {{ $p->kategori }}
                            </span>
                        </td>
                        <td style="padding:10px 12px;color:#6c757d;">
                            {{ \Carbon\Carbon::parse($p->tanggal)->format('d M Y') }}
                        </td>
                        <td style="padding:10px 12px;color:#6c757d;">{{ $p->keterangan ?? '-' }}</td>
                        <td style="padding:10px 12px;text-align:right;font-weight:700;color:#842029;">
                            Rp {{ number_format($p->jumlah, 0, ',', '.') }}
                        </td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
        </div>

        <div style="margin-top:16px;">
            {{ $pengeluarans->withQueryString()->links() }}
        </div>

        @else
        <div style="text-align:center;padding:40px;color:#6c757d;">
            <i class="bi bi-inbox" style="font-size:40px;display:block;margin-bottom:12px;"></i>
            <p>Tidak ada data pengeluaran untuk periode ini.</p>
        </div>
        @endif

    </div>
</div>
@endsection
