@extends('layouts.admin')
@section('title', 'Tagihan SPP')
@section('topbar-actions')
<a href="{{ route('admin.spp.pengaturan') }}" style="padding:9px 14px;border:1px solid rgba(0,0,0,0.1);border-radius:10px;font-size:13px;font-weight:600;color:#1a6b3a;text-decoration:none;display:inline-flex;align-items:center;gap:6px;background:#fff;margin-right:8px;">
    <i class="bi bi-gear-fill"></i> Pengaturan Biaya
</a>
<form action="{{ route('admin.spp.generate') }}" method="POST" style="display:inline;">
    @csrf
    <input type="hidden" name="month" value="{{ $bulanDipilih }}">
    <input type="hidden" name="year"  value="{{ $tahunDipilih }}">
    <button type="submit" class="btn-generate">
        <i class="bi bi-lightning-charge-fill"></i> {{ $sudahGenerate ? 'Generate Ulang' : 'Generate Tagihan' }}
    </button>
</form>
@endsection
@section('content')
<div class="metrics-grid" style="grid-template-columns:repeat(4,1fr);margin-bottom:22px;">
    <div class="metric-card c-blue">
        <div class="metric-icon c-blue"><i class="bi bi-receipt"></i></div>
        <div class="metric-label">Total Terkumpul</div>
        <div class="metric-value c-blue">Rp {{ number_format($totalTerkumpul/1000000,1) }} jt</div>
        <div class="metric-sub">{{ $bulanList[$bulanDipilih] }} {{ $tahunDipilih }}</div>
    </div>
    <div class="metric-card c-green">
        <div class="metric-icon c-green"><i class="bi bi-check2-circle"></i></div>
        <div class="metric-label">Sudah Lunas</div>
        <div class="metric-value c-green">{{ $totalLunas }}</div>
        <div class="metric-sub">siswa</div>
    </div>
    <div class="metric-card c-amber">
        <div class="metric-icon c-amber"><i class="bi bi-hourglass-split"></i></div>
        <div class="metric-label">Menunggu Verifikasi</div>
        <div class="metric-value c-amber">{{ $totalPending }}</div>
        <div class="metric-sub">bukti masuk</div>
    </div>
    <div class="metric-card c-red">
        <div class="metric-icon c-red"><i class="bi bi-x-circle"></i></div>
        <div class="metric-label">Belum Bayar</div>
        <div class="metric-value c-red">{{ $totalBelum }}</div>
        <div class="metric-sub">siswa</div>
    </div>
</div>

<div class="section-card">
    <div class="card-head">
        <h2><i class="bi bi-calendar-check-fill"></i> Tagihan SPP — {{ $bulanList[$bulanDipilih] }} {{ $tahunDipilih }}</h2>
        <span style="font-size:12px;color:#6c757d;">{{ $tagihans->total() }} tagihan</span>
    </div>
    <div style="padding:14px 20px;border-bottom:1px solid rgba(0,0,0,0.08);background:#f8f9fa;">
        <form method="GET" style="display:flex;gap:10px;flex-wrap:wrap;align-items:center;">
            <select name="bulan" style="border:1px solid #dee2e6;border-radius:8px;padding:7px 12px;font-size:13px;outline:none;">
                @foreach($bulanList as $num => $nama)
                    <option value="{{ $num }}" {{ $bulanDipilih == $num ? 'selected' : '' }}>{{ $nama }}</option>
                @endforeach
            </select>
            <select name="tahun" style="border:1px solid #dee2e6;border-radius:8px;padding:7px 12px;font-size:13px;outline:none;">
                @for($y = now()->year; $y >= now()->year-2; $y--)
                    <option value="{{ $y }}" {{ $tahunDipilih == $y ? 'selected' : '' }}>{{ $y }}</option>
                @endfor
            </select>
            <select name="jenjang" style="border:1px solid #dee2e6;border-radius:8px;padding:7px 12px;font-size:13px;outline:none;">
                <option value="">Semua Jenjang</option>
                <option value="TKIT"  {{ $jenjangDipilih=='TKIT'  ? 'selected':'' }}>TKIT</option>
                <option value="SDIT"  {{ $jenjangDipilih=='SDIT'  ? 'selected':'' }}>SDIT</option>
                <option value="SMPIT" {{ $jenjangDipilih=='SMPIT' ? 'selected':'' }}>SMPIT</option>
            </select>
            <input type="text" name="search" value="{{ $search }}" placeholder="Cari nama / NISN..."
                style="border:1px solid #dee2e6;border-radius:8px;padding:7px 12px;font-size:13px;width:180px;outline:none;">
            <button type="submit" style="background:#1a6b3a;color:#fff;border:none;border-radius:8px;padding:7px 16px;font-size:13px;font-weight:600;cursor:pointer;">
                <i class="bi bi-search"></i> Cari
            </button>
        </form>
    </div>
    @if(!$sudahGenerate)
    <div style="background:#fff3cd;padding:12px 20px;font-size:13px;color:#856404;display:flex;align-items:center;gap:8px;">
        <i class="bi bi-exclamation-triangle-fill"></i>
        Tagihan bulan <strong>{{ $bulanList[$bulanDipilih] }} {{ $tahunDipilih }}</strong> belum di-generate. Klik <strong>"Generate Tagihan"</strong> di atas.
    </div>
    @endif
    <table class="data-table">
        <thead>
            <tr>
                <th style="width:40px;">No</th>
                <th>Nama Siswa</th>
                <th>Jenjang</th>
                <th>Kelas</th>
                <th>Bulan</th>
                <th>Jumlah</th>
                <th>Status</th>
                 <th>Aksi</th>
            </tr>
        </thead>
        <tbody>
            @forelse($tagihans as $i => $tagihan)
            <tr>
                <td style="text-align:center;color:#6c757d;">{{ $tagihans->firstItem() + $i }}</td>
                <td>
                    <div style="font-weight:600;">{{ $tagihan->siswa->nama ?? '-' }}</div>
                    <div style="font-size:11px;color:#6c757d;">{{ $tagihan->siswa->nisn ?? '' }}</div>
                </td>
                <td>
                    @php $jenjang = $tagihan->siswa->jenjang ?? '-'; @endphp
                    @if($jenjang=='TKIT') <span class="pill" style="background:#fce8ff;color:#6b21a8;">TKIT</span>
                    @elseif($jenjang=='SDIT') <span class="pill pill-spp">SDIT</span>
                    @else <span class="pill pill-ekskul">SMPIT</span>
                    @endif
                </td>
                <td><strong>{{ $tagihan->siswa->kelas ?? '-' }}</strong></td>
                <td style="font-size:13px;">{{ $tagihan->bulan }} {{ $tagihan->tahun }}</td>
                <td><strong style="color:#1e7e34;">Rp {{ number_format($tagihan->jumlah,0,',','.') }}</strong></td>
                <td>
                    @if($tagihan->status=='lunas') <span class="pill pill-lunas">Lunas</span>
                    @elseif($tagihan->status=='menunggu_verifikasi') <span class="pill pill-tunggu">Menunggu</span>
                    @else <span class="pill pill-tlmbat">Belum Bayar</span>
                    @endif
                </td>
                <td>
            <div style="display:flex;gap:6px;">
                <a href="{{ route('admin.spp.edit', $tagihan) }}"
                style="width:30px;height:30px;border:1px solid #dee2e6;border-radius:7px;display:inline-flex;align-items:center;justify-content:center;color:#856404;text-decoration:none;font-size:13px;"
                title="Edit">
                    <i class="bi bi-pencil"></i>
                </a>
                @if($tagihan->status != 'lunas')
                <form action="{{ route('admin.spp.lunas', $tagihan) }}" method="POST">
                    @csrf
                    <button type="submit"
                        style="width:30px;height:30px;border:1px solid #dee2e6;border-radius:7px;display:flex;align-items:center;justify-content:center;color:#1a6b3a;background:none;cursor:pointer;font-size:13px;"
                        title="Tandai Lunas"
                        onclick="return confirm('Tandai tagihan {{ $tagihan->siswa->nama }} bulan {{ $tagihan->bulan }} sebagai LUNAS (bayar langsung)?')">
                        <i class="bi bi-check-circle"></i>
                    </button>
                </form>
                @endif
            </div>
        </td>
            </tr>
            @empty
            <tr>
                <td colspan="8" style="text-align:center;padding:40px;color:#6c757d;">
                    <i class="bi bi-receipt" style="font-size:32px;display:block;margin-bottom:8px;opacity:.4;"></i>
                    Belum ada tagihan. Klik "Generate Tagihan" untuk membuat tagihan.
                </td>
            </tr>
            @endforelse
        </tbody>
    </table>
    @if($tagihans->hasPages())
        <div style="padding:14px 20px;border-top:1px solid rgba(0,0,0,0.06);">{{ $tagihans->links() }}</div>
    @endif
</div>
@endsection
