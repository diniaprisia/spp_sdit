@extends('layouts.admin')

@section('title', 'Pengeluaran')

@section('topbar-actions')
<a href="{{ route('admin.pengeluaran.laporan') }}" style="padding:9px 16px;border:1px solid rgba(0,0,0,0.1);border-radius:10px;font-size:13px;font-weight:600;color:#1a6b3a;text-decoration:none;display:inline-flex;align-items:center;gap:6px;background:#fff;margin-right:8px;">
    <i class="bi bi-bar-chart-line-fill"></i> Laporan
</a>
<a href="{{ route('admin.pengeluaran.create') }}" class="btn-generate">
    <i class="bi bi-plus-lg"></i> Tambah Pengeluaran
</a>
@endsection

@section('content')

{{-- Statistik --}}
<div class="metrics-grid" style="grid-template-columns:repeat(3,1fr);margin-bottom:22px;">
    <div class="metric-card c-red">
        <div class="metric-icon c-red"><i class="bi bi-arrow-down-circle-fill"></i></div>
        <div class="metric-label">Total Pengeluaran Bulan Ini</div>
        <div class="metric-value c-red">Rp {{ number_format($totalBulanIni, 0, ',', '.') }}</div>
        <div class="metric-sub">{{ $bulanList[$bulan] }} {{ $tahun }}</div>
    </div>
    <div class="metric-card c-green">
        <div class="metric-icon c-green"><i class="bi bi-arrow-up-circle-fill"></i></div>
        <div class="metric-label">Total Pemasukan SPP</div>
        <div class="metric-value c-green">Rp {{ number_format($totalPemasukan, 0, ',', '.') }}</div>
        <div class="metric-sub">{{ $bulanList[$bulan] }} {{ $tahun }}</div>
    </div>
    <div class="metric-card {{ $saldo >= 0 ? 'c-blue' : 'c-amber' }}">
        <div class="metric-icon {{ $saldo >= 0 ? 'c-blue' : 'c-amber' }}"><i class="bi bi-wallet2"></i></div>
        <div class="metric-label">Saldo Bulan Ini</div>
        <div class="metric-value {{ $saldo >= 0 ? 'c-blue' : 'c-amber' }}">Rp {{ number_format(abs($saldo), 0, ',', '.') }}</div>
        <div class="metric-sub">{{ $saldo >= 0 ? 'Surplus' : 'Defisit' }}</div>
    </div>
</div>

{{-- Tabel --}}
<div class="section-card">
    <div class="card-head">
        <h2><i class="bi bi-receipt"></i> Daftar Pengeluaran</h2>
        <span style="font-size:12px;color:#6c757d;">{{ $pengeluarans->total() }} data</span>
    </div>

    {{-- Filter --}}
    <div style="padding:14px 20px;border-bottom:1px solid rgba(0,0,0,0.08);background:#f8f9fa;">
        <form method="GET" style="display:flex;gap:10px;flex-wrap:wrap;align-items:center;">
            <select name="bulan" style="border:1px solid #dee2e6;border-radius:8px;padding:7px 12px;font-size:13px;outline:none;">
                @foreach($bulanList as $num => $nama)
                    <option value="{{ $num }}" {{ $bulan == $num ? 'selected' : '' }}>{{ $nama }}</option>
                @endforeach
            </select>
            <select name="tahun" style="border:1px solid #dee2e6;border-radius:8px;padding:7px 12px;font-size:13px;outline:none;">
                @for($y = now()->year; $y >= now()->year - 3; $y--)
                    <option value="{{ $y }}" {{ $tahun == $y ? 'selected' : '' }}>{{ $y }}</option>
                @endfor
            </select>
            <select name="kategori" style="border:1px solid #dee2e6;border-radius:8px;padding:7px 12px;font-size:13px;outline:none;">
                <option value="">Semua Kategori</option>
                @foreach($kategoriList as $kat)
                    <option value="{{ $kat }}" {{ request('kategori') == $kat ? 'selected' : '' }}>{{ $kat }}</option>
                @endforeach
            </select>
            <input type="text" name="search" value="{{ request('search') }}"
                placeholder="Cari judul / keterangan..."
                style="border:1px solid #dee2e6;border-radius:8px;padding:7px 12px;font-size:13px;width:200px;outline:none;">
            <button type="submit" style="background:#1a6b3a;color:#fff;border:none;border-radius:8px;padding:7px 16px;font-size:13px;font-weight:600;cursor:pointer;">
                <i class="bi bi-search"></i> Cari
            </button>
            @if(request('search') || request('kategori'))
                <a href="{{ route('admin.pengeluaran.index') }}" style="color:#6c757d;font-size:13px;text-decoration:none;">
                    <i class="bi bi-x-circle"></i> Reset
                </a>
            @endif
        </form>
    </div>

    <table class="data-table">
        <thead>
            <tr>
                <th style="width:40px;">No</th>
                <th>Judul</th>
                <th>Kategori</th>
                <th>Tanggal</th>
                <th>Jumlah</th>
                <th>Bukti</th>
                <th>Dicatat Oleh</th>
                <th>Aksi</th>
            </tr>
        </thead>
        <tbody>
            @forelse($pengeluarans as $i => $p)
            <tr>
                <td style="text-align:center;color:#6c757d;">{{ $pengeluarans->firstItem() + $i }}</td>
                <td>
                    <div style="font-weight:600;">{{ $p->judul }}</div>
                    @if($p->keterangan)
                        <div style="font-size:11px;color:#6c757d;">{{ Str::limit($p->keterangan, 50) }}</div>
                    @endif
                </td>
                <td>
                    <span style="background:#f0f2f5;color:#374151;padding:3px 10px;border-radius:99px;font-size:11px;font-weight:600;">
                        {{ $p->kategori }}
                    </span>
                </td>
                <td style="font-size:13px;">{{ $p->tanggal->format('d/m/Y') }}</td>
                <td><strong style="color:#842029;">Rp {{ number_format($p->jumlah, 0, ',', '.') }}</strong></td>
                <td>
                    @if($p->bukti)
                        <a href="{{ asset('bukti_pengeluaran/' . $p->bukti) }}" target="_blank"
                           style="color:#1a6b3a;font-size:12px;text-decoration:none;display:flex;align-items:center;gap:4px;">
                            <i class="bi bi-image"></i> Lihat
                        </a>
                    @else
                        <span style="color:#6c757d;font-size:12px;">-</span>
                    @endif
                </td>
                <td style="font-size:12px;color:#6c757d;">{{ $p->createdBy->name ?? '-' }}</td>
                <td>
                    <div style="display:flex;gap:6px;">
                        <a href="{{ route('admin.pengeluaran.edit', $p) }}"
                           style="width:30px;height:30px;border:1px solid #dee2e6;border-radius:7px;display:flex;align-items:center;justify-content:center;color:#856404;text-decoration:none;font-size:13px;">
                            <i class="bi bi-pencil"></i>
                        </a>
                        <form action="{{ route('admin.pengeluaran.destroy', $p) }}" method="POST">
                            @csrf @method('DELETE')
                            <button type="submit"
                                style="width:30px;height:30px;border:1px solid #dee2e6;border-radius:7px;display:flex;align-items:center;justify-content:center;color:#842029;background:none;cursor:pointer;font-size:13px;"
                                onclick="return confirm('Hapus pengeluaran ini?')">
                                <i class="bi bi-trash"></i>
                            </button>
                        </form>
                    </div>
                </td>
            </tr>
            @empty
            <tr>
                <td colspan="8" style="text-align:center;padding:40px;color:#6c757d;">
                    <i class="bi bi-receipt" style="font-size:32px;display:block;margin-bottom:8px;opacity:.4;"></i>
                    Belum ada pengeluaran bulan ini.
                    <a href="{{ route('admin.pengeluaran.create') }}" style="color:#1a6b3a;">Tambah sekarang</a>
                </td>
            </tr>
            @endforelse
        </tbody>
    </table>

    @if($pengeluarans->hasPages())
        <div style="padding:14px 20px;border-top:1px solid rgba(0,0,0,0.06);">
            {{ $pengeluarans->links() }}
        </div>
    @endif
</div>

@endsection
