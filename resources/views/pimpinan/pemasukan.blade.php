@extends('layouts.pimpinan')

@section('title', 'Laporan Pemasukan')

@section('content')

{{-- Filter --}}
<form method="GET" style="margin-bottom:20px;">
    <input type="hidden" name="periode" value="{{ $periode }}">
    <div class="filter-bar">
        @if($periode == 'bulanan')
        <select name="bulan">
            @foreach(['Januari','Februari','Maret','April','Mei','Juni','Juli','Agustus','September','Oktober','November','Desember'] as $i => $b)
                <option value="{{ $i+1 }}" {{ $bulan == $i+1 ? 'selected' : '' }}>{{ $b }}</option>
            @endforeach
        </select>
        @endif
        <select name="tahun">
            @for($y = now()->year; $y >= now()->year-3; $y--)
                <option value="{{ $y }}" {{ $tahun == $y ? 'selected' : '' }}>{{ $y }}</option>
            @endfor
        </select>
        <button type="submit" class="btn-filter"><i class="bi bi-search"></i> Tampilkan</button>
    </div>
</form>

{{-- Kartu Total --}}
<div style="display:grid;grid-template-columns:repeat(3,1fr);gap:16px;margin-bottom:22px;">
    <div class="metric-card c-green">
        <div class="metric-icon c-green"><i class="bi bi-arrow-down-circle-fill"></i></div>
        <div class="metric-label">Total Pemasukan</div>
        <div class="metric-value c-green">Rp {{ number_format($total,0,',','.') }}</div>
        <div class="metric-sub">{{ $periode == 'harian' ? 'Hari ini' : ($periode == 'bulanan' ? 'Bulan ini' : 'Tahun ini') }}</div>
    </div>
    <div class="metric-card c-blue">
        <div class="metric-icon c-blue"><i class="bi bi-people-fill"></i></div>
        <div class="metric-label">Jumlah Transaksi</div>
        <div class="metric-value c-blue">{{ $pemasukans->total() }}</div>
        <div class="metric-sub">pembayaran terverifikasi</div>
    </div>
    <div class="metric-card c-amber">
        <div class="metric-icon c-amber"><i class="bi bi-calculator"></i></div>
        <div class="metric-label">Rata-rata per Transaksi</div>
        <div class="metric-value c-amber">
            Rp {{ $pemasukans->total() > 0 ? number_format($total/$pemasukans->total(),0,',','.') : '0' }}
        </div>
        <div class="metric-sub">per pembayaran</div>
    </div>
</div>

{{-- Tabel --}}
<div class="section-card">
    <div class="card-head">
        <h2><i class="bi bi-graph-up-arrow"></i> Detail Pemasukan SPP</h2>
        <span style="font-size:12px;color:var(--muted);">{{ $pemasukans->total() }} transaksi</span>
    </div>
    <table class="data-table">
        <thead>
            <tr>
                <th>No</th>
                <th>Nama Siswa</th>
                <th>Kelas</th>
                <th>Bulan</th>
                <th>Jumlah</th>
                <th>Tanggal</th>
                <th>Status</th>
            </tr>
        </thead>
        <tbody>
            @forelse($pemasukans as $i => $p)
            <tr>
                <td style="color:var(--muted);">{{ $pemasukans->firstItem() + $i }}</td>
                <td><strong>{{ $p->nama_siswa }}</strong></td>
                <td>{{ $p->kelas }}</td>
                <td>{{ $p->bulan }}</td>
                <td><strong style="color:var(--green);">Rp {{ number_format($p->jumlah_bayar,0,',','.') }}</strong></td>
                <td style="font-size:12px;color:var(--muted);">{{ \Carbon\Carbon::parse($p->created_at)->format('d/m/Y H:i') }}</td>
                <td><span class="pill pill-lunas">Lunas</span></td>
            </tr>
            @empty
            <tr>
                <td colspan="7" style="text-align:center;padding:40px;color:var(--muted);">
                    <i class="bi bi-inbox" style="font-size:32px;display:block;margin-bottom:8px;opacity:.4;"></i>
                    Tidak ada data pemasukan.
                </td>
            </tr>
            @endforelse
        </tbody>
    </table>
    @if($pemasukans->hasPages())
        <div style="padding:14px 20px;border-top:1px solid rgba(0,0,0,0.06);">
            {{ $pemasukans->links() }}
        </div>
    @endif
</div>

@endsection
