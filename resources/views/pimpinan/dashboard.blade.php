@extends('layouts.pimpinan')
@section('title', 'Dashboard Pimpinan')
@section('content')

{{-- Ringkasan --}}
<div style="display:grid;grid-template-columns:repeat(4,1fr);gap:16px;margin-bottom:24px;">
    <div class="metric-card c-green">
        <div class="metric-icon c-green"><i class="bi bi-arrow-down-circle"></i></div>
        <div class="metric-label">Total Pemasukan</div>
        <div class="metric-value c-green" style="font-size:18px;">Rp {{ number_format($data['totalPemasukan'],0,',','.') }}</div>
        <div class="metric-sub">{{ ucfirst($periode) }}</div>
    </div>
    <div class="metric-card c-red">
        <div class="metric-icon c-red"><i class="bi bi-arrow-up-circle"></i></div>
        <div class="metric-label">Total Pengeluaran</div>
        <div class="metric-value c-red" style="font-size:18px;">Rp {{ number_format($data['totalPengeluaran'],0,',','.') }}</div>
        <div class="metric-sub">{{ ucfirst($periode) }}</div>
    </div>
    <div class="metric-card c-blue">
        <div class="metric-icon c-blue"><i class="bi bi-receipt"></i></div>
        <div class="metric-label">Total Tagihan SPP</div>
        <div class="metric-value c-blue" style="font-size:18px;">Rp {{ number_format($data['totalTagihan'],0,',','.') }}</div>
        <div class="metric-sub">{{ ucfirst($periode) }}</div>
    </div>
    <div class="metric-card c-amber">
        <div class="metric-icon c-amber"><i class="bi bi-wallet2"></i></div>
        <div class="metric-label">Saldo Bersih</div>
        <div class="metric-value c-amber" style="font-size:18px;">Rp {{ number_format($data['totalPemasukan']-$data['totalPengeluaran'],0,',','.') }}</div>
        <div class="metric-sub">Pemasukan - Pengeluaran</div>
    </div>
</div>

{{-- Status Tagihan --}}
<div style="display:grid;grid-template-columns:repeat(3,1fr);gap:16px;margin-bottom:24px;">
    <div class="metric-card c-green">
        <div class="metric-icon c-green"><i class="bi bi-check2-circle"></i></div>
        <div class="metric-label">Tagihan Lunas</div>
        <div class="metric-value c-green">{{ $data['tagihanLunas'] }}</div>
        <div class="metric-sub">Siswa</div>
    </div>
    <div class="metric-card c-amber">
        <div class="metric-icon c-amber"><i class="bi bi-hourglass-split"></i></div>
        <div class="metric-label">Menunggu Verifikasi</div>
        <div class="metric-value c-amber">{{ $data['tagihanPending'] }}</div>
        <div class="metric-sub">Siswa</div>
    </div>
    <div class="metric-card c-red">
        <div class="metric-icon c-red"><i class="bi bi-x-circle"></i></div>
        <div class="metric-label">Belum Bayar</div>
        <div class="metric-value c-red">{{ $data['tagihanBelum'] }}</div>
        <div class="metric-sub">Siswa</div>
    </div>
</div>

{{-- Grafik --}}
<div style="display:grid;grid-template-columns:2fr 1fr;gap:20px;margin-bottom:24px;">
    <div class="section-card">
        <div class="card-head">
            <h2><i class="bi bi-bar-chart-line"></i> Grafik Pemasukan & Pengeluaran (12 Bulan)</h2>
        </div>
        <div class="card-body-p">
            <canvas id="chartPemasukan" height="100"></canvas>
        </div>
    </div>
    <div class="section-card">
        <div class="card-head">
            <h2><i class="bi bi-pie-chart"></i> Tagihan per Jenjang</h2>
        </div>
        <div class="card-body-p">
            <canvas id="chartJenjang" height="200"></canvas>
            <div style="margin-top:14px;">
                @foreach($tagihanPerJenjang as $tj)
                <div style="display:flex;justify-content:space-between;font-size:12px;padding:6px 0;border-bottom:1px solid #f0f2f5;">
                    <span style="font-weight:600;">{{ $tj->jenjang }}</span>
                    <span style="color:var(--green);font-weight:700;">Rp {{ number_format($tj->total,0,',','.') }}</span>
                </div>
                @endforeach
            </div>
        </div>
    </div>
</div>

@push('scripts')
<script>
// Grafik pemasukan vs pengeluaran
new Chart(document.getElementById('chartPemasukan'), {
    type: 'bar',
    data: {
        labels: @json($grafikLabels),
        datasets: [
            {
                label: 'Pemasukan',
                data: @json($grafikPemasukan),
                backgroundColor: 'rgba(26,107,58,0.7)',
                borderRadius: 6,
            },
            {
                label: 'Pengeluaran',
                data: @json($grafikPengeluaran),
                backgroundColor: 'rgba(220,53,69,0.7)',
                borderRadius: 6,
            }
        ]
    },
    options: {
        responsive: true,
        plugins: { legend: { position: 'top' } },
        scales: {
            y: { ticks: { callback: v => 'Rp ' + Number(v).toLocaleString('id-ID') } }
        }
    }
});

// Grafik pie jenjang
new Chart(document.getElementById('chartJenjang'), {
    type: 'doughnut',
    data: {
        labels: @json($tagihanPerJenjang->pluck('jenjang')),
        datasets: [{
            data: @json($tagihanPerJenjang->pluck('total')),
            backgroundColor: ['#1a6b3a','#1a6fc4','#f59e0b','#dc3545'],
        }]
    },
    options: {
        responsive: true,
        plugins: { legend: { position: 'bottom' } }
    }
});
</script>
@endpush
@endsection
