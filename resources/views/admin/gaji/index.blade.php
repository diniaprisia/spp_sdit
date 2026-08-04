@extends('layouts.admin')
@section('title', 'Data Gaji Pegawai')

@section('topbar-actions')
<a href="{{ route('admin.gaji.create') }}"
   style="padding:9px 16px;border:1px solid rgba(0,0,0,0.1);border-radius:10px;font-size:13px;font-weight:600;color:#1a6b3a;text-decoration:none;display:inline-flex;align-items:center;gap:6px;background:#fff;margin-right:8px;">
    <i class="bi bi-plus-lg"></i> Tambah Manual
</a>
<a href="{{ route('admin.gaji.import') }}" class="btn-generate">
    <i class="bi bi-upload"></i> Import CSV Gaji
</a>
@endsection

@section('content')

<div class="metrics-grid" style="grid-template-columns:repeat(4,1fr);margin-bottom:22px;">
    <div class="metric-card c-blue">
        <div class="metric-icon c-blue"><i class="bi bi-people-fill"></i></div>
        <div class="metric-label">Jumlah Pegawai</div>
        <div class="metric-value c-blue">{{ $jumlahPegawai }}</div>
        <div class="metric-sub">{{ $bulanList[$bulan] }} {{ $tahun }}</div>
    </div>
    <div class="metric-card c-green">
        <div class="metric-icon c-green"><i class="bi bi-cash-stack"></i></div>
        <div class="metric-label">Total Gaji Kotor</div>
        <div class="metric-value c-green" style="font-size:16px;">Rp {{ number_format($totalGajiKotor,0,',','.') }}</div>
        <div class="metric-sub">{{ $bulanList[$bulan] }} {{ $tahun }}</div>
    </div>
    <div class="metric-card c-red">
        <div class="metric-icon c-red"><i class="bi bi-dash-circle"></i></div>
        <div class="metric-label">Total Potongan</div>
        <div class="metric-value c-red" style="font-size:16px;">Rp {{ number_format($totalPotongan,0,',','.') }}</div>
        <div class="metric-sub">{{ $bulanList[$bulan] }} {{ $tahun }}</div>
    </div>
    <div class="metric-card c-amber">
        <div class="metric-icon c-amber"><i class="bi bi-wallet2"></i></div>
        <div class="metric-label">Total Gaji Bersih</div>
        <div class="metric-value c-amber" style="font-size:16px;">Rp {{ number_format($totalGajiBersih,0,',','.') }}</div>
        <div class="metric-sub">{{ $bulanList[$bulan] }} {{ $tahun }}</div>
    </div>
</div>

<div class="section-card">
    <div class="card-head">
        <h2><i class="bi bi-person-badge"></i> Daftar Slip Gaji</h2>
        <span style="font-size:12px;color:#6c757d;">{{ $slipGajis->total() }} data</span>
    </div>

    <div style="padding:14px 20px;border-bottom:1px solid rgba(0,0,0,0.08);background:#f8f9fa;">
        <form method="GET" style="display:flex;gap:10px;flex-wrap:wrap;align-items:center;">
            <select name="bulan" style="border:1px solid #dee2e6;border-radius:8px;padding:7px 12px;font-size:13px;">
                @foreach($bulanList as $num => $nama)
                    <option value="{{ $num }}" {{ $bulan == $num ? 'selected' : '' }}>{{ $nama }}</option>
                @endforeach
            </select>
            <select name="tahun" style="border:1px solid #dee2e6;border-radius:8px;padding:7px 12px;font-size:13px;">
                @for($y = now()->year; $y >= now()->year - 3; $y--)
                    <option value="{{ $y }}" {{ $tahun == $y ? 'selected' : '' }}>{{ $y }}</option>
                @endfor
            </select>
            <select name="unit" style="border:1px solid #dee2e6;border-radius:8px;padding:7px 12px;font-size:13px;">
                <option value="">Semua Unit</option>
                @foreach($unitList as $u)
                    <option value="{{ $u }}" {{ request('unit') == $u ? 'selected' : '' }}>{{ $u }}</option>
                @endforeach
            </select>
            <input type="text" name="search" value="{{ request('search') }}" placeholder="Cari nama pegawai..."
                style="border:1px solid #dee2e6;border-radius:8px;padding:7px 12px;font-size:13px;width:200px;">
            <button type="submit" style="background:#1a6b3a;color:#fff;border:none;border-radius:8px;padding:7px 16px;font-size:13px;font-weight:600;cursor:pointer;">
                <i class="bi bi-search"></i> Cari
            </button>
        </form>
    </div>

    <div style="overflow-x:auto;">
        <table class="data-table" style="min-width:900px;">
            <thead>
                <tr>
                    <th style="width:50px;">No</th>
                    <th style="width:220px;">Nama Pegawai</th>
                    <th style="width:180px;">Jabatan</th>
                    <th style="width:120px;">Unit</th>
                    <th style="width:130px;">Gaji Kotor</th>
                    <th style="width:120px;">Potongan</th>
                    <th style="width:130px;">Gaji Bersih</th>
                    <th style="width:80px;">Aksi</th>
                </tr>
            </thead>
            <tbody>
                @forelse($slipGajis as $i => $s)
                <tr>
                    <td style="color:#6c757d;text-align:center;">{{ $slipGajis->firstItem() + $i }}</td>
                    <td><strong>{{ $s->nama_pegawai }}</strong></td>
                    <td style="font-size:12px;color:#6c757d;">{{ $s->jabatan }}</td>
                    <td>
                        <span style="padding:3px 10px;border-radius:99px;font-size:11px;font-weight:700;
                            background:{{ $s->unit=='TKIT' ? '#fce8ff' : ($s->unit=='SMPIT' ? '#e8f5ee' : '#e8f1fb') }};
                            color:{{ $s->unit=='TKIT' ? '#6b21a8' : ($s->unit=='SMPIT' ? '#1a6b3a' : '#1a6fc4') }};">
                            {{ $s->unit }}
                        </span>
                    </td>
                    <td style="font-size:13px;">Rp {{ number_format($s->total_pendapatan,0,',','.') }}</td>
                    <td style="color:#842029;font-size:13px;">Rp {{ number_format($s->total_potongan,0,',','.') }}</td>
                    <td><strong style="color:#1a6b3a;">Rp {{ number_format($s->gaji_bersih,0,',','.') }}</strong></td>
                    <td>
                        <div style="display:flex;gap:6px;">
                            <a href="{{ route('admin.gaji.show', $s) }}"
                               style="width:30px;height:30px;border:1px solid #dee2e6;border-radius:7px;display:flex;align-items:center;justify-content:center;color:#1a6b3a;text-decoration:none;font-size:13px;">
                                <i class="bi bi-eye"></i>
                            </a>
                            <form action="{{ route('admin.gaji.destroy', $s) }}" method="POST">
                                @csrf @method('DELETE')
                                <button type="submit"
                                    style="width:30px;height:30px;border:1px solid #dee2e6;border-radius:7px;display:flex;align-items:center;justify-content:center;color:#842029;background:none;cursor:pointer;font-size:13px;"
                                    onclick="return confirm('Hapus data gaji ini?')">
                                    <i class="bi bi-trash"></i>
                                </button>
                            </form>
                        </div>
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="8" style="text-align:center;padding:40px;color:#6c757d;">
                        <i class="bi bi-person-badge" style="font-size:32px;display:block;margin-bottom:8px;opacity:.4;"></i>
                        Belum ada data gaji bulan ini.
                        <a href="{{ route('admin.gaji.import') }}" style="color:#1a6b3a;">Import sekarang</a>
                    </td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    @if($slipGajis->hasPages())
        <div style="padding:14px 20px;border-top:1px solid rgba(0,0,0,0.06);">
            {{ $slipGajis->links() }}
        </div>
    @endif
</div>
@endsection
