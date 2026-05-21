@extends('layouts.wali')

@section('title', 'Dashboard Wali Murid')

@section('content')

{{-- Sambutan --}}
<div style="background:linear-gradient(135deg,#1a6b3a,#114d29);border-radius:12px;padding:20px 24px;margin-bottom:22px;display:flex;align-items:center;justify-content:space-between;">
    <div>
        <div style="font-size:13px;color:rgba(255,255,255,0.7);margin-bottom:4px;">Selamat datang,</div>
        <div style="font-size:22px;font-weight:800;color:#fff;">{{ auth()->user()->name }}</div>
        <div style="font-size:12px;color:rgba(255,255,255,0.6);margin-top:4px;">Portal Wali Murid — Perguruan Islam Juara Padang Panjang</div>
    </div>
    <div style="font-size:48px;color:rgba(255,255,255,0.15);"><i class="bi bi-person-circle"></i></div>
</div>

{{-- Data Siswa --}}
@if($siswa->count() > 0)
<div class="section-card" style="margin-bottom:22px;">
    <div class="card-head">
        <h2><i class="bi bi-person-fill"></i> Data Anak</h2>
    </div>
    <div class="card-body-p">
        <div style="display:grid;grid-template-columns:repeat(auto-fill,minmax(280px,1fr));gap:14px;">
            @foreach($siswa as $s)
            <div style="border:1px solid rgba(0,0,0,0.08);border-radius:10px;padding:16px;display:flex;align-items:center;gap:14px;">
                <div style="width:44px;height:44px;border-radius:10px;background:#e8f5ee;display:flex;align-items:center;justify-content:center;font-size:20px;color:#1a6b3a;flex-shrink:0;">
                    <i class="bi bi-person-fill"></i>
                </div>
                <div>
                    <div style="font-weight:700;font-size:14px;">{{ $s->nama }}</div>
                    <div style="font-size:12px;color:#6c757d;">{{ $s->jenjang }} — Kelas {{ $s->kelas }}</div>
                    <div style="font-size:11px;color:#6c757d;margin-top:2px;">NISN: {{ $s->nisn }}</div>
                </div>
            </div>
            @endforeach
        </div>
    </div>
</div>

{{-- Statistik --}}
<div style="display:grid;grid-template-columns:repeat(3,1fr);gap:16px;margin-bottom:22px;">
    @php
        $totalLunas   = $riwayat->where('status','berhasil')->count();
        $totalPending = $riwayat->where('status','pending')->count();
        $totalDitolak = $riwayat->where('status','ditolak')->count();
    @endphp
    <div class="metric-card c-green">
        <div class="metric-icon c-green"><i class="bi bi-check2-circle"></i></div>
        <div class="metric-label">Pembayaran Lunas</div>
        <div class="metric-value c-green">{{ $totalLunas }}</div>
        <div class="metric-sub">Total transaksi berhasil</div>
    </div>
    <div class="metric-card c-amber">
        <div class="metric-icon c-amber"><i class="bi bi-hourglass-split"></i></div>
        <div class="metric-label">Menunggu Verifikasi</div>
        <div class="metric-value c-amber">{{ $totalPending }}</div>
        <div class="metric-sub">Sedang diproses admin</div>
    </div>
    <div class="metric-card c-red">
        <div class="metric-icon c-red"><i class="bi bi-x-circle"></i></div>
        <div class="metric-label">Ditolak</div>
        <div class="metric-value c-red">{{ $totalDitolak }}</div>
        <div class="metric-sub">Perlu upload ulang</div>
    </div>
</div>

{{-- Riwayat Terbaru --}}
<div class="section-card">
    <div class="card-head">
        <h2><i class="bi bi-clock-history"></i> Riwayat Pembayaran Terbaru</h2>
        <a href="{{ route('wali.bayar-spp') }}" class="btn-bayar">
            <i class="bi bi-plus-lg"></i> Bayar SPP
        </a>
    </div>
    <table class="data-table">
        <thead>
            <tr>
                <th>Nama Siswa</th>
                <th>Bulan</th>
                <th>Jumlah</th>
                <th>Status</th>
                <th>Tanggal</th>
            </tr>
        </thead>
        <tbody>
            @forelse($riwayat->take(5) as $r)
            <tr>
                <td><strong>{{ $r->nama_siswa }}</strong></td>
                <td>{{ $r->bulan }}</td>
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
                <td colspan="5" style="text-align:center;padding:30px;color:#6c757d;">
                    Belum ada riwayat pembayaran.
                    <a href="{{ route('wali.bayar-spp') }}" style="color:#1a6b3a;">Bayar sekarang</a>
                </td>
            </tr>
            @endforelse
        </tbody>
    </table>
</div>

@else
{{-- Jika tidak ada siswa terhubung --}}
<div style="background:#fff;border-radius:12px;border:1px solid rgba(0,0,0,0.08);padding:48px;text-align:center;">
    <i class="bi bi-person-x" style="font-size:48px;color:#dee2e6;display:block;margin-bottom:16px;"></i>
    <h5 style="font-weight:700;color:#212529;margin-bottom:8px;">Data Siswa Belum Terhubung</h5>
    <p style="color:#6c757d;font-size:14px;margin-bottom:0;">
        Hubungi admin sekolah untuk menghubungkan akun ini dengan data siswa.<br>
        Pastikan nama atau nomor HP kamu sudah terdaftar di data siswa.
    </p>
</div>
@endif

@endsection
