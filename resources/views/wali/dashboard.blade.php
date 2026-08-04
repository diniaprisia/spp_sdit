@extends('layouts.wali')
@section('title', 'Dashboard Wali Murid')
@section('content')

{{-- Sambutan --}}
<div style="background:linear-gradient(135deg,#1a6b3a,#114d29);border-radius:12px;padding:20px 24px;margin-bottom:22px;display:flex;align-items:center;justify-content:space-between;">
    <div>
        <div style="font-size:13px;color:rgba(255,255,255,0.7);margin-bottom:4px;">Selamat datang,</div>
        <div style="font-size:22px;font-weight:800;color:#fff;">{{ auth()->user()->name }}</div>
        <div style="font-size:12px;color:rgba(255,255,255,0.6);margin-top:4px;">Portal Wali Murid - Perguruan Islam Juara Padang Panjang</div>
    </div>
    <div style="font-size:48px;color:rgba(255,255,255,0.15);"><i class="bi bi-person-circle"></i></div>
</div>

@if($siswa)

{{-- Data Anak --}}
<div class="section-card" style="margin-bottom:22px;">
    <div class="card-head">
        <h2><i class="bi bi-person-fill"></i> Data Anak</h2>
    </div>
    <div class="card-body-p">
        <div style="border:1px solid rgba(0,0,0,0.08);border-radius:10px;padding:16px;display:flex;align-items:center;gap:14px;">
            <div style="width:48px;height:48px;border-radius:10px;background:#e8f5ee;display:flex;align-items:center;justify-content:center;font-size:22px;color:#1a6b3a;flex-shrink:0;">
                <i class="bi bi-person-fill"></i>
            </div>
            <div style="flex:1;">
                <div style="font-weight:700;font-size:15px;">{{ $siswa->nama }}</div>
                <div style="font-size:12px;color:#6c757d;">{{ $siswa->jenjang }} — Kelas {{ $siswa->kelas }}</div>
                <div style="font-size:11px;color:#6c757d;margin-top:2px;">NISN: {{ $siswa->nisn }}</div>
            </div>
            <a href="{{ route('wali.bayar-spp') }}" class="btn-bayar">
                <i class="bi bi-plus-lg"></i> Bayar SPP
            </a>
        </div>
    </div>
</div>

{{-- Statistik --}}
<div style="display:grid;grid-template-columns:repeat(3,1fr);gap:16px;margin-bottom:22px;">
    <div class="metric-card c-green">
        <div class="metric-icon c-green"><i class="bi bi-check2-circle"></i></div>
        <div class="metric-label">Lunas</div>
        <div class="metric-value c-green">{{ $totalLunas }}</div>
        <div class="metric-sub">Tagihan lunas</div>
    </div>
    <div class="metric-card c-amber">
        <div class="metric-icon c-amber"><i class="bi bi-hourglass-split"></i></div>
        <div class="metric-label">Menunggu Verifikasi</div>
        <div class="metric-value c-amber">{{ $totalPending }}</div>
        <div class="metric-sub">Sedang diproses admin</div>
    </div>
    <div class="metric-card c-red">
        <div class="metric-icon c-red"><i class="bi bi-x-circle"></i></div>
        <div class="metric-label">Belum Bayar</div>
        <div class="metric-value c-red">{{ $totalBelum }}</div>
        <div class="metric-sub">Perlu segera dibayar</div>
    </div>
</div>

{{-- Daftar Tagihan SPP --}}
<div class="section-card" style="margin-bottom:22px;">
    <div class="card-head">
        <h2><i class="bi bi-file-earmark-text"></i> Tagihan SPP</h2>
    </div>
    <table class="data-table">
        <thead>
            <tr>
                <th>Bulan</th>
                <th>Tahun</th>
                <th>Nominal</th>
                <th>Status</th>
                <th>Aksi</th>
            </tr>
        </thead>
        <tbody>
            @forelse($tagihans as $t)
            <tr>
                <td><strong>{{ $t->bulan }}</strong></td>
                <td>{{ $t->tahun }}</td>
            <td style="font-weight:700;color:#1a6b3a;">
                Rp {{ number_format($t->jumlah + $t->details->sum('jumlah'), 0, ',', '.') }}
                @if($t->details->count() > 0)
                <div style="font-size:11px;color:#6c757d;margin-top:2px;">
                    SPP: Rp {{ number_format($t->jumlah, 0, ',', '.') }}
                    @foreach($t->details as $d)
                    + {{ $d->nama_item }}: Rp {{ number_format($d->jumlah, 0, ',', '.') }}
                    @endforeach
                </div>
                @endif
            </td>                <td>
                    @if($t->status == 'lunas')
                        <span class="pill pill-lunas">Lunas</span>
                    @elseif($t->status == 'menunggu_verifikasi')
                        <span class="pill pill-tunggu">Menunggu Verifikasi</span>
                    @else
                        <span class="pill pill-tlmbat">Belum Bayar</span>
                    @endif
                </td>
                <td>
                    @if($t->status == 'belum_bayar')
                        <a href="{{ route('wali.bayar-spp') }}" style="font-size:12px;color:#1a6b3a;font-weight:600;">Bayar</a>
                    @else
                        <span style="font-size:12px;color:#6c757d;">-</span>
                    @endif
                </td>
            </tr>
            @empty
            <tr>
                <td colspan="5" style="text-align:center;padding:30px;color:#6c757d;">
                    Belum ada tagihan SPP.
                </td>
            </tr>
            @endforelse
        </tbody>
    </table>
</div>

{{-- Riwayat Pembayaran --}}
<div class="section-card">
    <div class="card-head">
        <h2><i class="bi bi-clock-history"></i> Riwayat Pembayaran</h2>
    </div>
    <table class="data-table">
        <thead>
            <tr>
                <th>Bulan</th>
                <th>Jumlah</th>
                <th>Status</th>
                <th>Tanggal</th>
            </tr>
        </thead>
        <tbody>
            @forelse($riwayat->take(5) as $r)
            <tr>
                <td><strong>{{ $r->bulan }} {{ $r->tahun }}</strong></td>
                <td style="font-weight:700;color:#1a6b3a;">Rp {{ number_format($r->jumlah_bayar, 0, ',', '.') }}</td>
                <td>
                    @if($r->status == 'berhasil')
                        <span class="pill pill-lunas">Lunas</span>
                    @elseif($r->status == 'pending')
                        <span class="pill pill-tunggu">Menunggu</span>
                    @else
                        <span class="pill pill-tlmbat">Ditolak</span>
                    @endif
                </td>
                <td style="font-size:12px;color:#6c757d;">{{ $r->created_at->format('d/m/Y') }}</td>
            </tr>
            @empty
            <tr>
                <td colspan="4" style="text-align:center;padding:30px;color:#6c757d;">
                    Belum ada riwayat pembayaran.
                </td>
            </tr>
            @endforelse
        </tbody>
    </table>
</div>

@else
{{-- Tidak ada siswa terhubung --}}
<div style="background:#fff;border-radius:12px;border:1px solid rgba(0,0,0,0.08);padding:48px;text-align:center;">
    <i class="bi bi-person-x" style="font-size:48px;color:#dee2e6;display:block;margin-bottom:16px;"></i>
    <h5 style="font-weight:700;color:#212529;margin-bottom:8px;">Data Siswa Belum Terhubung</h5>
    <p style="color:#6c757d;font-size:14px;margin-bottom:0;">
        Hubungi admin sekolah untuk menghubungkan akun ini dengan data siswa.
    </p>
</div>
@endif

@endsection
