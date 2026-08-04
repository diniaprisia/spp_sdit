@extends('layouts.pimpinan')

@section('title', 'Laporan Tagihan SPP')

@section('content')
<div class="section-card">
    <div class="card-head">
        <h2><i class="bi bi-receipt"></i> Laporan Tagihan SPP</h2>
    </div>

    <div style="padding: 20px;">

        {{-- Filter --}}
        <form method="GET" action="{{ route('pimpinan.tagihan') }}" style="display:flex;gap:10px;flex-wrap:wrap;margin-bottom:20px;">
            <select name="periode" class="form-input" style="width:auto;" onchange="this.form.submit()">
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

            <select name="tahun" class="form-input" style="width:auto;">
                @for($y = now()->year; $y >= 2023; $y--)
                <option value="{{ $y }}" {{ $tahun==$y ? 'selected' : '' }}>{{ $y }}</option>
                @endfor
            </select>

            <button type="submit" class="btn-bayar" style="padding:8px 18px;">
                <i class="bi bi-search"></i> Tampilkan
            </button>
        </form>

        {{-- Summary Cards --}}
        <div style="display:grid;grid-template-columns:repeat(auto-fit,minmax(160px,1fr));gap:12px;margin-bottom:20px;">
            <div style="background:#e8f5ee;border-radius:10px;padding:14px 16px;">
                <div style="font-size:11px;color:#6c757d;margin-bottom:4px;">Total Tagihan</div>
                <div style="font-weight:800;font-size:15px;color:#1a6b3a;">Rp {{ number_format($totalTagihan, 0, ',', '.') }}</div>
            </div>
            <div style="background:#d1e7dd;border-radius:10px;padding:14px 16px;">
                <div style="font-size:11px;color:#6c757d;margin-bottom:4px;">Lunas</div>
                <div style="font-weight:800;font-size:15px;color:#1a6b3a;">{{ $totalLunas }} tagihan</div>
            </div>
            <div style="background:#fff3cd;border-radius:10px;padding:14px 16px;">
                <div style="font-size:11px;color:#6c757d;margin-bottom:4px;">Menunggu Verifikasi</div>
                <div style="font-weight:800;font-size:15px;color:#856404;">{{ $totalPending }} tagihan</div>
            </div>
            <div style="background:#fde8e8;border-radius:10px;padding:14px 16px;">
                <div style="font-size:11px;color:#6c757d;margin-bottom:4px;">Belum Bayar</div>
                <div style="font-weight:800;font-size:15px;color:#842029;">{{ $totalBelum }} tagihan</div>
            </div>
        </div>

        {{-- Tabel --}}
        @if($tagihans->count() > 0)
        <div style="overflow-x:auto;">
            <table style="width:100%;border-collapse:collapse;font-size:13px;">
                <thead>
                    <tr style="background:#f8f9fa;border-bottom:2px solid #dee2e6;">
                        <th style="padding:10px 12px;text-align:left;">#</th>
                        <th style="padding:10px 12px;text-align:left;">Nama Siswa</th>
                        <th style="padding:10px 12px;text-align:left;">Kelas</th>
                        <th style="padding:10px 12px;text-align:left;">Jenjang</th>
                        <th style="padding:10px 12px;text-align:left;">Bulan / Tahun</th>
                        <th style="padding:10px 12px;text-align:left;">Status</th>
                        <th style="padding:10px 12px;text-align:right;">Jumlah</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($tagihans as $i => $t)
                    <tr style="border-bottom:1px solid #f0f0f0;">
                        <td style="padding:10px 12px;color:#6c757d;">{{ $tagihans->firstItem() + $i }}</td>
                        <td style="padding:10px 12px;font-weight:600;">{{ $t->siswa->nama ?? '-' }}</td>
                        <td style="padding:10px 12px;">{{ $t->siswa->kelas ?? '-' }}</td>
                        <td style="padding:10px 12px;">{{ $t->siswa->jenjang ?? '-' }}</td>
                        <td style="padding:10px 12px;">{{ $t->bulan }} {{ $t->tahun }}</td>
                        <td style="padding:10px 12px;">
                            @if($t->status == 'lunas')
                                <span style="background:#d1e7dd;color:#1a6b3a;padding:3px 10px;border-radius:20px;font-size:11px;font-weight:600;">Lunas</span>
                            @elseif($t->status == 'menunggu_verifikasi')
                                <span style="background:#fff3cd;color:#856404;padding:3px 10px;border-radius:20px;font-size:11px;font-weight:600;">Menunggu Verifikasi</span>
                            @else
                                <span style="background:#fde8e8;color:#842029;padding:3px 10px;border-radius:20px;font-size:11px;font-weight:600;">Belum Bayar</span>
                            @endif
                        </td>
                        <td style="padding:10px 12px;text-align:right;font-weight:700;color:#1a6b3a;">
                            Rp {{ number_format($t->jumlah, 0, ',', '.') }}
                        </td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
        </div>

        <div style="margin-top:16px;">
            {{ $tagihans->withQueryString()->links() }}
        </div>

        @else
        <div style="text-align:center;padding:40px;color:#6c757d;">
            <i class="bi bi-inbox" style="font-size:40px;display:block;margin-bottom:12px;"></i>
            <p>Tidak ada data tagihan untuk periode ini.</p>
        </div>
        @endif

    </div>
</div>
@endsection
