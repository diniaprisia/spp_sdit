@extends('layouts.admin')

@section('title', 'Laporan Keuangan')

@section('content')

{{-- Header --}}
<div style="display:flex;align-items:center;justify-content:space-between;margin-bottom:22px;">
    <div>
        <h4 style="font-weight:700;margin:0;">Laporan Keuangan {{ $tahun }}</h4>
        <p style="font-size:12px;color:#6c757d;margin:0;">Ringkasan pemasukan dan pengeluaran</p>
    </div>
    <div style="display:flex;gap:10px;align-items:center;">
        <form method="GET" style="display:flex;gap:8px;">
            <select name="tahun" style="border:1px solid #dee2e6;border-radius:8px;padding:7px 12px;font-size:13px;outline:none;">
                @for($y = now()->year; $y >= now()->year - 4; $y--)
                    <option value="{{ $y }}" {{ $tahun == $y ? 'selected' : '' }}>{{ $y }}</option>
                @endfor
            </select>
            <button type="submit" style="background:#1a6b3a;color:#fff;border:none;border-radius:8px;padding:7px 16px;font-size:13px;font-weight:600;cursor:pointer;">
                Tampilkan
            </button>
        </form>
        <a href="{{ route('admin.pengeluaran.index') }}"
           style="padding:7px 16px;border:1px solid rgba(0,0,0,0.1);border-radius:8px;font-size:13px;color:#6c757d;text-decoration:none;">
            <i class="bi bi-arrow-left"></i> Kembali
        </a>
    </div>
</div>

{{-- Ringkasan Tahun --}}
<div class="metrics-grid" style="grid-template-columns:repeat(3,1fr);margin-bottom:22px;">
    <div class="metric-card c-green">
        <div class="metric-icon c-green"><i class="bi bi-arrow-up-circle-fill"></i></div>
        <div class="metric-label">Total Pemasukan {{ $tahun }}</div>
        <div class="metric-value c-green">Rp {{ number_format($totalPemasukanTahun, 0, ',', '.') }}</div>
        <div class="metric-sub">Dari pembayaran SPP</div>
    </div>
    <div class="metric-card c-red">
        <div class="metric-icon c-red"><i class="bi bi-arrow-down-circle-fill"></i></div>
        <div class="metric-label">Total Pengeluaran {{ $tahun }}</div>
        <div class="metric-value c-red">Rp {{ number_format($totalPengeluaranTahun, 0, ',', '.') }}</div>
        <div class="metric-sub">Semua kategori</div>
    </div>
    @php $saldoTahun = $totalPemasukanTahun - $totalPengeluaranTahun; @endphp
    <div class="metric-card {{ $saldoTahun >= 0 ? 'c-blue' : 'c-amber' }}">
        <div class="metric-icon {{ $saldoTahun >= 0 ? 'c-blue' : 'c-amber' }}"><i class="bi bi-wallet2"></i></div>
        <div class="metric-label">Saldo Bersih {{ $tahun }}</div>
        <div class="metric-value {{ $saldoTahun >= 0 ? 'c-blue' : 'c-amber' }}">Rp {{ number_format(abs($saldoTahun), 0, ',', '.') }}</div>
        <div class="metric-sub">{{ $saldoTahun >= 0 ? '✅ Surplus' : '⚠️ Defisit' }}</div>
    </div>
</div>

{{-- Chart Pemasukan vs Pengeluaran --}}
<div class="row-chart" style="margin-bottom:16px;">
    <div class="section-card">
        <div class="card-head">
            <h2><i class="bi bi-bar-chart-line-fill"></i> Pemasukan vs Pengeluaran per Bulan</h2>
        </div>
        <div class="card-body-p">
            <div style="position:relative;height:250px;">
                <canvas id="chartBulanan"></canvas>
            </div>
        </div>
    </div>

    <div class="section-card">
        <div class="card-head">
            <h2><i class="bi bi-pie-chart-fill"></i> Pengeluaran per Kategori</h2>
        </div>
        <div class="card-body-p">
            @forelse($perKategori as $kat)
            <div style="display:flex;align-items:center;justify-content:space-between;padding:8px 0;border-bottom:1px solid #f0f2f5;">
                <div style="display:flex;align-items:center;gap:8px;">
                    <div style="width:10px;height:10px;border-radius:50%;background:#1a6b3a;"></div>
                    <span style="font-size:13px;font-weight:500;">{{ $kat->kategori }}</span>
                </div>
                <span style="font-size:13px;font-weight:700;color:#842029;">
                    Rp {{ number_format($kat->total, 0, ',', '.') }}
                </span>
            </div>
            @empty
            <div style="text-align:center;padding:20px;color:#6c757d;font-size:13px;">
                Belum ada data pengeluaran tahun ini.
            </div>
            @endforelse
        </div>
    </div>
</div>

{{-- Tabel per bulan --}}
<div class="section-card">
    <div class="card-head">
        <h2><i class="bi bi-table"></i> Rekap Per Bulan</h2>
    </div>
    <table class="data-table">
        <thead>
            <tr>
                <th>Bulan</th>
                <th>Pemasukan SPP</th>
                <th>Pengeluaran</th>
                <th>Saldo</th>
                <th>Status</th>
            </tr>
        </thead>
        <tbody>
            @foreach($dataPerBulan as $num => $data)
            @php $saldo = $data['pemasukan'] - $data['pengeluaran']; @endphp
            <tr>
                <td><strong>{{ $data['bulan'] }}</strong></td>
                <td style="color:#1e7e34;font-weight:600;">Rp {{ number_format($data['pemasukan'], 0, ',', '.') }}</td>
                <td style="color:#842029;font-weight:600;">Rp {{ number_format($data['pengeluaran'], 0, ',', '.') }}</td>
                <td style="font-weight:700;color:{{ $saldo >= 0 ? '#1a6fc4' : '#856404' }};">
                    Rp {{ number_format(abs($saldo), 0, ',', '.') }}
                </td>
                <td>
                    @if($data['pemasukan'] == 0 && $data['pengeluaran'] == 0)
                        <span style="font-size:11px;color:#6c757d;">-</span>
                    @elseif($saldo >= 0)
                        <span class="pill pill-lunas">Surplus</span>
                    @else
                        <span class="pill pill-tunggu">Defisit</span>
                    @endif
                </td>
            </tr>
            @endforeach
        </tbody>
    </table>
</div>

@endsection

@push('scripts')
<script>
const labels   = @json(array_column($dataPerBulan, 'bulan'));
const masuk    = @json(array_map(fn($d) => $d['pemasukan'] / 1000000, $dataPerBulan));
const keluar   = @json(array_map(fn($d) => $d['pengeluaran'] / 1000000, $dataPerBulan));

new Chart(document.getElementById('chartBulanan').getContext('2d'), {
    type: 'bar',
    data: {
        labels,
        datasets: [
            {
                label: 'Pemasukan (juta)',
                data: masuk,
                backgroundColor: 'rgba(26,107,58,0.2)',
                borderColor: '#1a6b3a',
                borderWidth: 2,
                borderRadius: 6,
                barPercentage: 0.5,
                categoryPercentage: 0.75,
            },
            {
                label: 'Pengeluaran (juta)',
                data: keluar,
                backgroundColor: 'rgba(132,32,41,0.15)',
                borderColor: '#842029',
                borderWidth: 2,
                borderRadius: 6,
                barPercentage: 0.5,
                categoryPercentage: 0.75,
            }
        ]
    },
    options: {
        responsive: true,
        maintainAspectRatio: false,
        plugins: {
            legend: { position: 'bottom', labels: { font: { size: 12 } } },
            tooltip: { callbacks: { label: ctx => ' Rp ' + ctx.parsed.y.toFixed(2) + ' juta' } }
        },
        scales: {
            x: { grid: { display: false }, border: { display: false }, ticks: { color: '#9ca3af', font: { size: 11 } } },
            y: { grid: { color: 'rgba(0,0,0,0.05)' }, border: { display: false }, ticks: { color: '#9ca3af', font: { size: 11 }, callback: v => 'Rp ' + v + ' jt' } }
        }
    }
});
</script>
@endpush
