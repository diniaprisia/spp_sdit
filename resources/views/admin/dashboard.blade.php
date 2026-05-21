@extends('layouts.admin')

@section('title', 'Dashboard')

@section('topbar-actions')
<form action="{{ route('admin.spp.generate') }}" method="POST" style="display:inline;">
    @csrf
    <input type="hidden" name="month" value="{{ now()->month }}">
    <input type="hidden" name="year"  value="{{ now()->year }}">
    <button type="submit" class="btn-generate">
        <i class="bi bi-lightning-charge-fill"></i> Generate Tagihan
    </button>
</form>
@endsection

@section('content')

{{-- ══ METRIC CARDS ══ --}}
<div class="metrics-grid">
    <div class="metric-card c-blue">
        <div class="metric-icon c-blue"><i class="bi bi-wallet2"></i></div>
        <div class="metric-label">Total Tagihan Bulan Ini</div>
        <div class="metric-value c-blue">Rp {{ number_format($totalTagihan / 1000000, 1) }} jt</div>
        <div class="metric-sub">SPP + Ekskul gabungan</div>
        <div class="metric-trend trend-up">
            <i class="bi bi-arrow-up"></i> {{ $trendTagihan }}% dari bulan lalu
        </div>
    </div>

    <div class="metric-card c-green">
        <div class="metric-icon c-green"><i class="bi bi-check2-circle"></i></div>
        <div class="metric-label">Sudah Terbayar</div>
        <div class="metric-value c-green">Rp {{ number_format($totalTerbayar / 1000000, 1) }} jt</div>
        <div class="metric-sub">{{ $jmlLunas }} siswa — {{ $persenLunas }}%</div>
        <div class="metric-trend trend-up">
            <i class="bi bi-arrow-up"></i> Lebih baik dari bulan lalu
        </div>
    </div>

    <div class="metric-card c-amber">
        <div class="metric-icon c-amber"><i class="bi bi-hourglass-split"></i></div>
        <div class="metric-label">Menunggu Verifikasi</div>
        <div class="metric-value c-amber">{{ $jmlMenunggu }}</div>
        <div class="metric-sub">Bukti transfer masuk</div>
        <div class="metric-trend trend-warn">
            <i class="bi bi-clock"></i> Perlu tindakan segera
        </div>
    </div>

    <div class="metric-card c-red">
        <div class="metric-icon c-red"><i class="bi bi-exclamation-triangle"></i></div>
        <div class="metric-label">Belum Bayar</div>
        <div class="metric-value c-red">{{ $jmlBelumBayar }}</div>
        <div class="metric-sub">Jatuh tempo {{ $hariJatuhTempo }} hari lagi</div>
        <div class="metric-trend trend-down">
            <i class="bi bi-arrow-down"></i> Turun dari bulan lalu
        </div>
    </div>
</div>

{{-- ══ CHART ROW ══ --}}
<div class="row-chart">

    <div class="section-card">
        <div class="card-head">
            <h2><i class="bi bi-bar-chart-line-fill"></i> Tren Pembayaran 6 Bulan</h2>
            <div style="display:flex;gap:14px;font-size:12px;color:#6c757d;">
                <span style="display:flex;align-items:center;gap:5px;">
                    <span style="width:12px;height:4px;background:#1a6fc4;border-radius:99px;display:inline-block;"></span>SPP
                </span>
                <span style="display:flex;align-items:center;gap:5px;">
                    <span style="width:12px;height:4px;background:#1e7e34;border-radius:99px;display:inline-block;"></span>Ekskul
                </span>
            </div>
        </div>
        <div class="card-body-p">
            <div class="chart-wrap"><canvas id="chartTren"></canvas></div>
        </div>
    </div>

    <div class="section-card">
        <div class="card-head">
            <h2><i class="bi bi-pie-chart-fill"></i> Status Pembayaran</h2>
        </div>
        <div class="card-body-p" style="display:flex;flex-direction:column;align-items:center;">
            <div class="donut-wrap">
                <canvas id="chartDonut"></canvas>
                <div class="donut-center">
                    <div class="donut-pct">{{ $persenLunas }}%</div>
                    <div class="donut-lbl">lunas</div>
                </div>
            </div>
            <div style="display:flex;flex-wrap:wrap;gap:12px;justify-content:center;font-size:12px;">
                <span style="display:flex;align-items:center;gap:6px;color:#6c757d;">
                    <span style="width:10px;height:10px;background:#1e7e34;border-radius:50%;display:inline-block;"></span>
                    Lunas ({{ $jmlLunas }})
                </span>
                <span style="display:flex;align-items:center;gap:6px;color:#6c757d;">
                    <span style="width:10px;height:10px;background:#f59e0b;border-radius:50%;display:inline-block;"></span>
                    Verifikasi ({{ $jmlMenunggu }})
                </span>
                <span style="display:flex;align-items:center;gap:6px;color:#6c757d;">
                    <span style="width:10px;height:10px;background:#dc3545;border-radius:50%;display:inline-block;"></span>
                    Belum Bayar ({{ $jmlBelumBayar }})
                </span>
            </div>
        </div>
    </div>

</div>

{{-- ══ BOTTOM ROW ══ --}}
<div class="row-bottom">

    {{-- Transaksi Terbaru --}}
    <div class="section-card">
        <div class="card-head">
            <h2><i class="bi bi-clock-history"></i> Transaksi Terbaru</h2>
            <a href="{{ route('admin.verifikasi.index') }}">Lihat semua</a>
        </div>
        <table class="data-table">
            <thead>
                <tr>
                    <th>Siswa</th>
                    <th>Jenis</th>
                    <th>Status</th>
                </tr>
            </thead>
            <tbody>
                @forelse($recentPayments as $pay)
                <tr>
                    <td>
                        <div style="font-weight:600;font-size:13px;">{{ Str::limit($pay->student->name, 14) }}</div>
                        <div style="font-size:11px;color:#6c757d;">{{ $pay->student->studentClass->name ?? '' }}</div>
                    </td>
                    <td>
                        @if($pay->payment_type == 'spp')
                            <span class="pill pill-spp">SPP</span>
                        @elseif($pay->payment_type == 'ekskul')
                            <span class="pill pill-ekskul">Ekskul</span>
                        @else
                            <span class="pill pill-gabung">Gabungan</span>
                        @endif
                    </td>
                    <td>
                        @if($pay->status == 'diverifikasi')
                            <span class="pill pill-lunas">Lunas</span>
                        @elseif($pay->status == 'menunggu')
                            <span class="pill pill-tunggu">Verifikasi</span>
                        @else
                            <span class="pill pill-tlmbat">Ditolak</span>
                        @endif
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="3" style="text-align:center;color:#6c757d;padding:24px;font-size:13px;">
                        Belum ada transaksi
                    </td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    {{-- Ekskul Aktif --}}
    <div class="section-card">
        <div class="card-head">
            <h2><i class="bi bi-award-fill"></i> Ekskul Aktif</h2>
            <a href="{{ route('admin.ekskul.index') }}">Kelola</a>
        </div>
        <div class="card-body-p">
            @php
                $colors = ['#1a6fc4','#1e7e34','#f59e0b','#d4537e','#7f77dd','#dc3545'];
                $maxSiswa = $ekskulAktif->max('students_count') ?: 1;
            @endphp
            @forelse($ekskulAktif as $i => $ekskul)
            <div class="ekskul-item">
                <div class="ek-dot" style="background:{{ $colors[$i % count($colors)] }};"></div>
                <div class="ek-info">
                    <div class="ek-name">{{ $ekskul->name }}</div>
                    <div class="prog-bar">
                        <div class="prog-fill"
                             style="width:{{ round($ekskul->students_count / $maxSiswa * 100) }}%;
                                    background:{{ $colors[$i % count($colors)] }};"></div>
                    </div>
                </div>
                <div class="ek-count">{{ $ekskul->students_count }} siswa</div>
            </div>
            @empty
            <div style="text-align:center;color:#6c757d;padding:20px;font-size:13px;">
                Belum ada ekskul. <a href="{{ route('admin.ekskul.create') }}">Tambah</a>
            </div>
            @endforelse
        </div>
    </div>

    {{-- Bank + Notifikasi --}}
    <div class="col-stack">
        <div class="section-card">
            <div class="card-head">
                <h2><i class="bi bi-bank2"></i> Rekening Bank Sekolah</h2>
            </div>
            <div class="card-body-p">
                @php
                    $banks = \App\Models\Payment::$bankAccounts;
                    $bankClass = ['BNI' => 'bni', 'BRI' => 'bri', 'Mandiri' => 'mdr'];
                    $bankShort = ['BNI' => 'BNI', 'BRI' => 'BRI', 'Mandiri' => 'MDR'];
                @endphp
                @foreach($banks as $bankName => $info)
                <div class="bank-item">
                    <div class="bank-logo {{ $bankClass[$bankName] }}">{{ $bankShort[$bankName] }}</div>
                    <div>
                        <div class="bank-name">Bank {{ $bankName }}</div>
                        <div class="bank-no">{{ $info['number'] }}</div>
                    </div>
                    <div class="bank-atas">a/n Yayasan<br>Juara</div>
                </div>
                @endforeach
            </div>
        </div>

        <div class="section-card">
            <div class="card-head">
                <h2><i class="bi bi-bell-fill"></i> Notifikasi</h2>
                <a href="{{ route('admin.verifikasi.index') }}">Semua</a>
            </div>
            <div class="card-body-p">
                @if($jmlMenunggu > 0)
                <div class="notif-item">
                    <div class="notif-dot-sm" style="background:#f59e0b;"></div>
                    <div>
                        <div class="notif-title">{{ $jmlMenunggu }} bukti transfer menunggu</div>
                        <div class="notif-sub">Segera periksa dan konfirmasi</div>
                    </div>
                </div>
                @endif
                @if($jmlTerlambat > 0)
                <div class="notif-item">
                    <div class="notif-dot-sm" style="background:#dc3545;"></div>
                    <div>
                        <div class="notif-title">{{ $jmlTerlambat }} siswa terlambat bayar</div>
                        <div class="notif-sub">SPP sudah lewat jatuh tempo</div>
                    </div>
                </div>
                @endif
                <div class="notif-item">
                    <div class="notif-dot-sm" style="background:#1e7e34;"></div>
                    <div>
                        <div class="notif-title">Generate tagihan {{ \Carbon\Carbon::now()->addMonth()->locale('id')->translatedFormat('F Y') }}</div>
                        <div class="notif-sub">Klik tombol "Generate Tagihan" di atas</div>
                    </div>
                </div>
            </div>
        </div>
    </div>

</div>

@endsection

@push('scripts')
<script>
const trenLabels = @json($trenLabels);
const trenSpp    = @json($trenSpp);
const trenEkskul = @json($trenEkskul);

new Chart(document.getElementById('chartTren').getContext('2d'), {
    type: 'bar',
    data: {
        labels: trenLabels,
        datasets: [
            {
                label: 'SPP (juta)',
                data: trenSpp,
                backgroundColor: 'rgba(26,111,196,0.15)',
                borderColor: '#1a6fc4',
                borderWidth: 2,
                borderRadius: 6,
                barPercentage: 0.55,
                categoryPercentage: 0.75,
            },
            {
                label: 'Ekskul (juta)',
                data: trenEkskul,
                backgroundColor: 'rgba(30,126,52,0.15)',
                borderColor: '#1e7e34',
                borderWidth: 2,
                borderRadius: 6,
                barPercentage: 0.55,
                categoryPercentage: 0.75,
            }
        ]
    },
    options: {
        responsive: true,
        maintainAspectRatio: false,
        plugins: {
            legend: { display: false },
            tooltip: { callbacks: { label: ctx => ' Rp ' + ctx.parsed.y.toFixed(1) + ' juta' } }
        },
        scales: {
            x: { grid: { display: false }, border: { display: false }, ticks: { color: '#9ca3af', font: { size: 11 } } },
            y: {
                grid: { color: 'rgba(0,0,0,0.05)' }, border: { display: false },
                ticks: { color: '#9ca3af', font: { size: 11 }, callback: v => 'Rp ' + v + ' jt' }
            }
        }
    }
});

new Chart(document.getElementById('chartDonut').getContext('2d'), {
    type: 'doughnut',
    data: {
        labels: ['Lunas','Menunggu Verifikasi','Belum Bayar'],
        datasets: [{
            data: [{{ $persenLunas }}, {{ $persenMenunggu }}, {{ $persenBelum }}],
            backgroundColor: ['#1e7e34','#f59e0b','#dc3545'],
            borderColor: ['#d4edda','#fff3cd','#f8d7da'],
            borderWidth: 3,
            hoverOffset: 6
        }]
    },
    options: {
        responsive: true,
        maintainAspectRatio: false,
        cutout: '72%',
        plugins: {
            legend: { display: false },
            tooltip: { callbacks: { label: ctx => ' ' + ctx.label + ': ' + ctx.parsed + '%' } }
        }
    }
});
</script>
@endpush
