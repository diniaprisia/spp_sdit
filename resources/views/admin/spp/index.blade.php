@extends('layouts.admin')

@section('title', 'Tagihan SPP')

@section('topbar-actions')
<form action="{{ route('admin.spp.generate') }}" method="POST" style="display:inline;">
    @csrf
    <input type="hidden" name="bulan" value="{{ $bulanDipilih }}">
    <button type="submit" class="btn-generate">
        <i class="bi bi-lightning-charge-fill"></i> Generate Tagihan
    </button>
</form>
@endsection

@section('content')

{{-- Statistik Cards --}}
<div class="metrics-grid" style="grid-template-columns:repeat(4,1fr);">
    <div class="metric-card c-blue">
        <div class="metric-icon c-blue"><i class="bi bi-people-fill"></i></div>
        <div class="metric-label">Total Siswa</div>
        <div class="metric-value c-blue">{{ $totalSiswa }}</div>
        <div class="metric-sub">Semua jenjang</div>
    </div>
    <div class="metric-card c-green">
        <div class="metric-icon c-green"><i class="bi bi-check2-circle"></i></div>
        <div class="metric-label">Sudah Lunas</div>
        <div class="metric-value c-green">{{ $totalLunas }}</div>
        <div class="metric-sub">{{ $bulanList[$bulanDipilih] }}</div>
    </div>
    <div class="metric-card c-amber">
        <div class="metric-icon c-amber"><i class="bi bi-hourglass-split"></i></div>
        <div class="metric-label">Menunggu Verifikasi</div>
        <div class="metric-value c-amber">{{ $totalPending }}</div>
        <div class="metric-sub">Bukti transfer masuk</div>
    </div>
    <div class="metric-card c-red">
        <div class="metric-icon c-red"><i class="bi bi-x-circle"></i></div>
        <div class="metric-label">Belum Bayar</div>
        <div class="metric-value c-red">{{ $totalBelum }}</div>
        <div class="metric-sub">{{ $bulanList[$bulanDipilih] }}</div>
    </div>
</div>

{{-- Total Terkumpul --}}
<div style="background:linear-gradient(135deg,#1a6b3a,#114d29);border-radius:12px;padding:18px 24px;margin-bottom:22px;display:flex;align-items:center;justify-content:space-between;">
    <div>
        <div style="font-size:12px;color:rgba(255,255,255,0.7);margin-bottom:4px;">Total SPP Terkumpul — {{ $bulanList[$bulanDipilih] }}</div>
        <div style="font-size:28px;font-weight:800;color:#fff;">Rp {{ number_format($totalTerkumpul, 0, ',', '.') }}</div>
    </div>
    <div style="font-size:40px;color:rgba(255,255,255,0.2);">
        <i class="bi bi-cash-coin"></i>
    </div>
</div>

{{-- Tabel Siswa & Status SPP --}}
<div class="section-card">
    <div class="card-head">
        <h2><i class="bi bi-calendar-check-fill"></i> Status Pembayaran SPP</h2>
    </div>

    {{-- Filter --}}
    <div style="padding:14px 20px;border-bottom:1px solid rgba(0,0,0,0.08);background:#f8f9fa;">
        <form method="GET" style="display:flex;gap:10px;flex-wrap:wrap;align-items:center;">
            {{-- Pilih Bulan --}}
            <select name="bulan" style="border:1px solid #dee2e6;border-radius:8px;padding:7px 12px;font-size:13px;outline:none;">
                @foreach($bulanList as $num => $nama)
                    <option value="{{ $num }}" {{ $bulanDipilih == $num ? 'selected' : '' }}>{{ $nama }}</option>
                @endforeach
            </select>

            {{-- Filter Jenjang --}}
            <select name="jenjang" style="border:1px solid #dee2e6;border-radius:8px;padding:7px 12px;font-size:13px;outline:none;">
                <option value="">Semua Jenjang</option>
                <option value="TKIT"  {{ $jenjangDipilih == 'TKIT'  ? 'selected' : '' }}>TKIT</option>
                <option value="SDIT"  {{ $jenjangDipilih == 'SDIT'  ? 'selected' : '' }}>SDIT</option>
                <option value="SMPIT" {{ $jenjangDipilih == 'SMPIT' ? 'selected' : '' }}>SMPIT</option>
            </select>

            {{-- Search --}}
            <input type="text" name="search" value="{{ $search }}"
                placeholder="Cari nama / NISN..."
                style="border:1px solid #dee2e6;border-radius:8px;padding:7px 12px;font-size:13px;width:200px;outline:none;">

            <button type="submit" style="background:#1a3a5c;color:#fff;border:none;border-radius:8px;padding:7px 16px;font-size:13px;font-weight:600;cursor:pointer;">
                <i class="bi bi-search"></i> Cari
            </button>
            @if($search || $jenjangDipilih)
                <a href="{{ route('admin.spp.index') }}" style="color:#6c757d;font-size:13px;text-decoration:none;">
                    <i class="bi bi-x-circle"></i> Reset
                </a>
            @endif
        </form>
    </div>

    <table class="data-table">
        <thead>
            <tr>
                <th style="width:40px;">No</th>
                <th>Nama Siswa</th>
                <th>Jenjang</th>
                <th>Kelas</th>
                <th>Bulan</th>
                <th>Jumlah Bayar</th>
                <th>Status</th>
            </tr>
        </thead>
        <tbody>
            @forelse($siswa as $i => $s)
            @php
                $bayar = $pembayaranBulanIni[$s->nama] ?? null;
            @endphp
            <tr>
                <td style="text-align:center;color:#6c757d;">{{ $i + 1 }}</td>
                <td>
                    <div style="font-weight:600;">{{ $s->nama }}</div>
                    <div style="font-size:11px;color:#6c757d;">{{ $s->nisn }}</div>
                </td>
                <td>
                    @if($s->jenjang == 'TKIT')
                        <span class="pill" style="background:#fce8ff;color:#6b21a8;">TKIT</span>
                    @elseif($s->jenjang == 'SDIT')
                        <span class="pill pill-spp">SDIT</span>
                    @else
                        <span class="pill pill-ekskul">SMPIT</span>
                    @endif
                </td>
                <td><strong>{{ $s->kelas }}</strong></td>
                <td>{{ $bulanList[$bulanDipilih] }}</td>
                <td>
                    @if($bayar)
                        <span style="font-weight:700;color:#1e7e34;">
                            Rp {{ number_format($bayar->jumlah_bayar, 0, ',', '.') }}
                        </span>
                    @else
                        <span style="color:#6c757d;">-</span>
                    @endif
                </td>
                <td>
                    @if($bayar)
                        @if($bayar->status == 'berhasil')
                            <span class="pill pill-lunas">Lunas</span>
                        @elseif($bayar->status == 'pending')
                            <span class="pill pill-tunggu">Menunggu</span>
                        @else
                            <span class="pill pill-tlmbat">Ditolak</span>
                        @endif
                    @else
                        <span class="pill pill-tlmbat">Belum Bayar</span>
                    @endif
                </td>
            </tr>
            @empty
            <tr>
                <td colspan="7" style="text-align:center;padding:40px;color:#6c757d;">
                    <i class="bi bi-people" style="font-size:32px;display:block;margin-bottom:8px;opacity:.4;"></i>
                    Tidak ada data siswa.
                </td>
            </tr>
            @endforelse
        </tbody>
    </table>
</div>

@endsection
