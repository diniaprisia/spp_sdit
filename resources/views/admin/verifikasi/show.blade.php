@extends('layouts.admin')

@section('title', 'Detail Pembayaran')

@section('content')
<div class="container-fluid">
    <div class="row justify-content-center">
        <div class="col-lg-8">

            {{-- Header --}}
            <div class="d-flex align-items-center gap-3 mb-4">
                <a href="{{ route('admin.verifikasi.index') }}" class="btn btn-light btn-sm">
                    <i class="bi bi-arrow-left"></i>
                </a>
                <div>
                    <h4 class="fw-bold mb-0">Detail Pembayaran</h4>
                    <p class="text-muted mb-0 small">Kode: <code>{{ $payment->payment_code }}</code></p>
                </div>
                <div class="ms-auto">
                    @if($payment->status == 'menunggu')
                        <span class="badge bg-warning text-dark fs-6">Menunggu Verifikasi</span>
                    @elseif($payment->status == 'diverifikasi')
                        <span class="badge bg-success fs-6">Diverifikasi</span>
                    @else
                        <span class="badge bg-danger fs-6">Ditolak</span>
                    @endif
                </div>
            </div>

            {{-- Alert --}}
            @if(session('success'))
                <div class="alert alert-success alert-dismissible fade show">
                    <i class="bi bi-check-circle me-2"></i>{{ session('success') }}
                    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                </div>
            @endif
            @if(session('error'))
                <div class="alert alert-danger alert-dismissible fade show">
                    <i class="bi bi-x-circle me-2"></i>{{ session('error') }}
                    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                </div>
            @endif

            {{-- Info Siswa --}}
            <div class="card border-0 shadow-sm mb-3">
                <div class="card-header bg-white fw-semibold">
                    <i class="bi bi-person-circle me-2 text-primary"></i>Informasi Siswa
                </div>
                <div class="card-body">
                    <div class="row g-3">
                        <div class="col-md-6">
                            <div class="text-muted small">Nama Siswa</div>
                            <div class="fw-semibold">{{ $payment->student->name }}</div>
                        </div>
                        <div class="col-md-3">
                            <div class="text-muted small">NIS</div>
                            <div class="fw-semibold">{{ $payment->student->nis }}</div>
                        </div>
                        <div class="col-md-3">
                            <div class="text-muted small">Kelas</div>
                            <div class="fw-semibold">{{ $payment->student->studentClass->name ?? '-' }}</div>
                        </div>
                        <div class="col-md-6">
                            <div class="text-muted small">Nama Orang Tua</div>
                            <div class="fw-semibold">{{ $payment->student->parent_name }}</div>
                        </div>
                        <div class="col-md-6">
                            <div class="text-muted small">No. HP</div>
                            <div class="fw-semibold">{{ $payment->student->phone ?? '-' }}</div>
                        </div>
                    </div>
                </div>
            </div>

            {{-- Detail Transfer --}}
            <div class="card border-0 shadow-sm mb-3">
                <div class="card-header bg-white fw-semibold">
                    <i class="bi bi-bank me-2 text-success"></i>Detail Transfer
                </div>
                <div class="card-body">
                    <div class="row g-3">
                        <div class="col-md-4">
                            <div class="text-muted small">Bank Tujuan</div>
                            <div class="fw-semibold">
                                <span class="badge fs-6
                                    @if($payment->bank == 'BNI') bg-primary
                                    @elseif($payment->bank == 'BRI') bg-danger
                                    @else bg-warning text-dark
                                    @endif">
                                    {{ $payment->bank }}
                                </span>
                            </div>
                        </div>
                        <div class="col-md-4">
                            <div class="text-muted small">No. Rekening</div>
                            <div class="fw-semibold font-monospace">{{ $payment->account_number }}</div>
                        </div>
                        <div class="col-md-4">
                            <div class="text-muted small">Jenis Pembayaran</div>
                            <div class="fw-semibold text-capitalize">{{ $payment->payment_type }}</div>
                        </div>
                        <div class="col-md-4">
                            <div class="text-muted small">Nama Pengirim</div>
                            <div class="fw-semibold">{{ $payment->sender_name ?? '-' }}</div>
                        </div>
                        <div class="col-md-4">
                            <div class="text-muted small">Tanggal Transfer</div>
                            <div class="fw-semibold">{{ $payment->transfer_date?->format('d/m/Y') ?? '-' }}</div>
                        </div>
                        <div class="col-md-4">
                            <div class="text-muted small">Total Pembayaran</div>
                            <div class="fw-bold fs-5 text-success">
                                Rp {{ number_format($payment->total_amount, 0, ',', '.') }}
                            </div>
                        </div>
                        @if($payment->notes)
                        <div class="col-12">
                            <div class="text-muted small">Catatan</div>
                            <div>{{ $payment->notes }}</div>
                        </div>
                        @endif
                    </div>
                </div>
            </div>

            {{-- Bukti Transfer --}}
            <div class="card border-0 shadow-sm mb-3">
                <div class="card-header bg-white fw-semibold">
                    <i class="bi bi-image me-2 text-warning"></i>Bukti Transfer
                </div>
                <div class="card-body text-center">
                    @if($payment->transfer_proof)
                        <img src="{{ Storage::url($payment->transfer_proof) }}"
                             alt="Bukti Transfer"
                             class="img-fluid rounded border"
                             style="max-height: 450px; cursor: zoom-in;"
                             onclick="window.open(this.src)">
                        <div class="mt-2">
                            <a href="{{ Storage::url($payment->transfer_proof) }}"
                               target="_blank" class="btn btn-sm btn-outline-secondary">
                                <i class="bi bi-box-arrow-up-right me-1"></i>Buka di tab baru
                            </a>
                        </div>
                    @else
                        <div class="text-muted py-4">
                            <i class="bi bi-image fs-2 d-block mb-2"></i>
                            Belum ada bukti transfer
                        </div>
                    @endif
                </div>
            </div>

            {{-- Tagihan yang dibayar --}}
            @if($payment->sppBills->count() > 0)
            <div class="card border-0 shadow-sm mb-3">
                <div class="card-header bg-white fw-semibold">
                    <i class="bi bi-calendar3 me-2 text-primary"></i>Tagihan SPP yang Dibayar
                </div>
                <div class="card-body p-0">
                    <table class="table table-sm mb-0">
                        <thead class="table-light">
                            <tr>
                                <th class="ps-3">Bulan</th>
                                <th>Tahun</th>
                                <th>Jumlah</th>
                                <th class="pe-3">Status</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($payment->sppBills as $spp)
                            <tr>
                                <td class="ps-3">{{ $spp->month_name }}</td>
                                <td>{{ $spp->year }}</td>
                                <td>Rp {{ number_format($spp->amount, 0, ',', '.') }}</td>
                                <td class="pe-3">
                                    @if($spp->status == 'lunas')
                                        <span class="badge bg-success">Lunas</span>
                                    @elseif($spp->status == 'menunggu_verifikasi')
                                        <span class="badge bg-warning text-dark">Menunggu</span>
                                    @else
                                        <span class="badge bg-danger">Belum Bayar</span>
                                    @endif
                                </td>
                            </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            </div>
            @endif

            {{-- Tagihan Ekskul yang dibayar --}}
            @if($payment->ekskulBills->count() > 0)
            <div class="card border-0 shadow-sm mb-3">
                <div class="card-header bg-white fw-semibold">
                    <i class="bi bi-award me-2 text-success"></i>Tagihan Ekskul yang Dibayar
                </div>
                <div class="card-body p-0">
                    <table class="table table-sm mb-0">
                        <thead class="table-light">
                            <tr>
                                <th class="ps-3">Ekskul</th>
                                <th>Bulan</th>
                                <th>Jumlah</th>
                                <th class="pe-3">Status</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($payment->ekskulBills as $ekskul)
                            <tr>
                                <td class="ps-3">{{ $ekskul->extracurricular->name ?? '-' }}</td>
                                <td>{{ $ekskul->month_name }} {{ $ekskul->year }}</td>
                                <td>Rp {{ number_format($ekskul->amount, 0, ',', '.') }}</td>
                                <td class="pe-3">
                                    @if($ekskul->status == 'lunas')
                                        <span class="badge bg-success">Lunas</span>
                                    @elseif($ekskul->status == 'menunggu_verifikasi')
                                        <span class="badge bg-warning text-dark">Menunggu</span>
                                    @else
                                        <span class="badge bg-danger">Belum Bayar</span>
                                    @endif
                                </td>
                            </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            </div>
            @endif

            {{-- Info verifikasi jika sudah diproses --}}
            @if($payment->status !== 'menunggu' && $payment->verifiedBy)
            <div class="card border-0 shadow-sm mb-3">
                <div class="card-header bg-white fw-semibold">
                    <i class="bi bi-person-check me-2"></i>Info Verifikasi
                </div>
                <div class="card-body">
                    <div class="row g-3">
                        <div class="col-md-4">
                            <div class="text-muted small">Diverifikasi Oleh</div>
                            <div class="fw-semibold">{{ $payment->verifiedBy->name }}</div>
                        </div>
                        <div class="col-md-4">
                            <div class="text-muted small">Waktu Verifikasi</div>
                            <div class="fw-semibold">{{ $payment->verified_at?->format('d/m/Y H:i') }}</div>
                        </div>
                        @if($payment->rejection_reason)
                        <div class="col-12">
                            <div class="text-muted small">Alasan Penolakan</div>
                            <div class="alert alert-danger mb-0 mt-1">{{ $payment->rejection_reason }}</div>
                        </div>
                        @endif
                    </div>
                </div>
            </div>
            @endif

            {{-- Tombol Aksi (hanya tampil jika masih menunggu) --}}
            @if($payment->status === 'menunggu')
            <div class="card border-0 shadow-sm mb-4">
                <div class="card-body">
                    <h6 class="fw-semibold mb-3">Tindakan Admin</h6>
                    <div class="d-flex gap-3 flex-wrap">

                        {{-- Tombol Verifikasi --}}
                        <form action="{{ route('admin.verifikasi.verify', $payment) }}" method="POST">
                            @csrf
                            <button type="submit" class="btn btn-success px-4"
                                onclick="return confirm('Konfirmasi pembayaran ini sebagai LUNAS?')">
                                <i class="bi bi-check2-circle me-2"></i>Verifikasi — Tandai Lunas
                            </button>
                        </form>

                        {{-- Tombol Tolak --}}
                        <button type="button" class="btn btn-danger px-4"
                            data-bs-toggle="collapse" data-bs-target="#formTolak">
                            <i class="bi bi-x-circle me-2"></i>Tolak Pembayaran
                        </button>
                    </div>

                    {{-- Form alasan penolakan --}}
                    <div class="collapse mt-3" id="formTolak">
                        <form action="{{ route('admin.verifikasi.reject', $payment) }}" method="POST">
                            @csrf
                            <div class="mb-3">
                                <label class="form-label fw-semibold text-danger">
                                    Alasan Penolakan <span class="text-danger">*</span>
                                </label>
                                <textarea name="rejection_reason" rows="3"
                                    class="form-control @error('rejection_reason') is-invalid @enderror"
                                    placeholder="Contoh: Nominal transfer tidak sesuai, bukti transfer tidak jelas, dsb...">{{ old('rejection_reason') }}</textarea>
                                @error('rejection_reason')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                            <button type="submit" class="btn btn-danger"
                                onclick="return confirm('Yakin ingin menolak pembayaran ini?')">
                                <i class="bi bi-x-circle me-1"></i>Konfirmasi Tolak
                            </button>
                        </form>
                    </div>
                </div>
            </div>
            @endif

        </div>
    </div>
</div>
@endsection
