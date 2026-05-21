@extends('layouts.wali')

@section('title', 'Buat Pembayaran - ' . $student->name)

@section('content')
<div class="container">
    <div class="row justify-content-center">
        <div class="col-lg-8">

            <div class="d-flex align-items-center gap-3 mb-4">
                <a href="{{ route('wali.dashboard') }}" class="btn btn-light btn-sm">
                    <i class="bi bi-arrow-left"></i>
                </a>
                <div>
                    <h4 class="fw-bold mb-0">Buat Pembayaran</h4>
                    <p class="text-muted mb-0 small">{{ $student->name }} — {{ $student->studentClass->name }}</p>
                </div>
            </div>

            @if(session('error'))
                <div class="alert alert-danger">{{ session('error') }}</div>
            @endif

            <form action="{{ route('wali.payment.store', $student) }}" method="POST" enctype="multipart/form-data">
                @csrf

                {{-- STEP 1: Pilih Tagihan --}}
                <div class="card border-0 shadow-sm mb-3">
                    <div class="card-header bg-primary text-white">
                        <h6 class="mb-0"><i class="bi bi-1-circle me-2"></i>Pilih Tagihan yang Akan Dibayar</h6>
                    </div>
                    <div class="card-body">

                        {{-- Tagihan SPP --}}
                        @if($unpaidSpp->count() > 0)
                        <p class="fw-semibold text-muted small mb-2">TAGIHAN SPP</p>
                        @foreach($unpaidSpp as $spp)
                        <div class="form-check border rounded p-3 mb-2 @error('spp_bill_ids') border-danger @enderror">
                            <input class="form-check-input bill-check" type="checkbox"
                                name="spp_bill_ids[]" value="{{ $spp->id }}"
                                id="spp_{{ $spp->id }}"
                                data-amount="{{ $spp->amount }}"
                                {{ in_array($spp->id, old('spp_bill_ids', [])) ? 'checked' : '' }}>
                            <label class="form-check-label d-flex justify-content-between w-100" for="spp_{{ $spp->id }}">
                                <span>
                                    <span class="badge bg-primary me-2">SPP</span>
                                    {{ $spp->month_name }} {{ $spp->year }}
                                    @if($spp->due_date < now())
                                        <span class="badge bg-danger ms-1">Terlambat</span>
                                    @endif
                                </span>
                                <strong>Rp {{ number_format($spp->amount, 0, ',', '.') }}</strong>
                            </label>
                        </div>
                        @endforeach
                        @endif

                        {{-- Tagihan Ekskul --}}
                        @if($unpaidEkskul->count() > 0)
                        <p class="fw-semibold text-muted small mb-2 mt-3">TAGIHAN EKSKUL</p>
                        @foreach($unpaidEkskul as $ekskul)
                        <div class="form-check border rounded p-3 mb-2">
                            <input class="form-check-input bill-check" type="checkbox"
                                name="ekskul_bill_ids[]" value="{{ $ekskul->id }}"
                                id="ekskul_{{ $ekskul->id }}"
                                data-amount="{{ $ekskul->amount }}"
                                {{ in_array($ekskul->id, old('ekskul_bill_ids', [])) ? 'checked' : '' }}>
                            <label class="form-check-label d-flex justify-content-between w-100" for="ekskul_{{ $ekskul->id }}">
                                <span>
                                    <span class="badge bg-success me-2">Ekskul</span>
                                    {{ $ekskul->extracurricular->name }} —
                                    {{ $ekskul->month_name }} {{ $ekskul->year }}
                                </span>
                                <strong>Rp {{ number_format($ekskul->amount, 0, ',', '.') }}</strong>
                            </label>
                        </div>
                        @endforeach
                        @endif

                        @if($unpaidSpp->count() == 0 && $unpaidEkskul->count() == 0)
                            <div class="text-center py-4 text-muted">
                                <i class="bi bi-check-circle fs-2 text-success d-block mb-2"></i>
                                Tidak ada tagihan yang perlu dibayar. Semua sudah lunas!
                            </div>
                        @endif

                        {{-- Total --}}
                        <div class="bg-light rounded p-3 mt-3 d-flex justify-content-between align-items-center">
                            <span class="fw-semibold">Total yang akan dibayar:</span>
                            <span class="fs-5 fw-bold text-primary" id="total-display">Rp 0</span>
                        </div>
                    </div>
                </div>

                {{-- STEP 2: Pilih Bank --}}
                <div class="card border-0 shadow-sm mb-3">
                    <div class="card-header bg-success text-white">
                        <h6 class="mb-0"><i class="bi bi-2-circle me-2"></i>Transfer ke Rekening Sekolah</h6>
                    </div>
                    <div class="card-body">
                        <p class="text-muted small mb-3">Pilih bank untuk transfer, lalu transfer ke rekening yang tertera:</p>

                        <div class="row g-3">
                            @foreach($bankAccounts as $bankName => $info)
                            <div class="col-md-4">
                                <input type="radio" class="btn-check" name="bank"
                                    id="bank_{{ $bankName }}" value="{{ $bankName }}"
                                    {{ old('bank') == $bankName ? 'checked' : '' }} required>
                                <label class="btn btn-outline-secondary w-100 h-100 p-3 text-start bank-label" for="bank_{{ $bankName }}">
                                    <div class="fw-bold mb-1">{{ $bankName }}</div>
                                    <div class="font-monospace small">{{ $info['number'] }}</div>
                                    <div class="text-muted" style="font-size:11px">a/n {{ $info['name'] }}</div>
                                </label>
                            </div>
                            @endforeach
                        </div>
                        @error('bank')
                            <div class="text-danger small mt-2">{{ $message }}</div>
                        @enderror
                    </div>
                </div>

                {{-- STEP 3: Upload Bukti --}}
                <div class="card border-0 shadow-sm mb-4">
                    <div class="card-header bg-warning text-dark">
                        <h6 class="mb-0"><i class="bi bi-3-circle me-2"></i>Upload Bukti Transfer</h6>
                    </div>
                    <div class="card-body">
                        <div class="row g-3">
                            <div class="col-md-6">
                                <label class="form-label fw-semibold">Nama Pengirim di Struk <span class="text-danger">*</span></label>
                                <input type="text" name="sender_name" value="{{ old('sender_name') }}"
                                    class="form-control @error('sender_name') is-invalid @enderror"
                                    placeholder="Sesuai yang tertera di bukti transfer">
                                @error('sender_name')<div class="invalid-feedback">{{ $message }}</div>@enderror
                            </div>
                            <div class="col-md-6">
                                <label class="form-label fw-semibold">Tanggal Transfer <span class="text-danger">*</span></label>
                                <input type="date" name="transfer_date" value="{{ old('transfer_date', now()->toDateString()) }}"
                                    max="{{ now()->toDateString() }}"
                                    class="form-control @error('transfer_date') is-invalid @enderror">
                                @error('transfer_date')<div class="invalid-feedback">{{ $message }}</div>@enderror
                            </div>
                            <div class="col-12">
                                <label class="form-label fw-semibold">Foto/Screenshot Bukti Transfer <span class="text-danger">*</span></label>
                                <input type="file" name="transfer_proof" accept="image/*"
                                    class="form-control @error('transfer_proof') is-invalid @enderror"
                                    id="proofInput" onchange="previewImage(this)">
                                @error('transfer_proof')<div class="invalid-feedback">{{ $message }}</div>@enderror
                                <small class="text-muted">Format JPG/PNG, maksimal 2MB</small>
                                <div id="imagePreview" class="mt-2 d-none">
                                    <img id="previewImg" src="" alt="Preview" class="img-thumbnail" style="max-height: 200px">
                                </div>
                            </div>
                            <div class="col-12">
                                <label class="form-label fw-semibold">Catatan (opsional)</label>
                                <textarea name="notes" rows="2" class="form-control"
                                    placeholder="Catatan tambahan jika perlu...">{{ old('notes') }}</textarea>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="d-flex gap-2 justify-content-end">
                    <a href="{{ route('wali.dashboard') }}" class="btn btn-light">Batal</a>
                    <button type="submit" class="btn btn-primary px-4">
                        <i class="bi bi-send me-1"></i> Kirim Bukti Transfer
                    </button>
                </div>
            </form>

        </div>
    </div>
</div>

@push('scripts')
<script>
const checkboxes = document.querySelectorAll('.bill-check');
const totalDisplay = document.getElementById('total-display');

function updateTotal() {
    let total = 0;
    checkboxes.forEach(cb => {
        if (cb.checked) total += parseFloat(cb.dataset.amount);
    });
    totalDisplay.textContent = 'Rp ' + total.toLocaleString('id-ID');
}

checkboxes.forEach(cb => cb.addEventListener('change', updateTotal));
updateTotal();

function previewImage(input) {
    if (input.files && input.files[0]) {
        const reader = new FileReader();
        reader.onload = function(e) {
            document.getElementById('previewImg').src = e.target.result;
            document.getElementById('imagePreview').classList.remove('d-none');
        };
        reader.readAsDataURL(input.files[0]);
    }
}
</script>
@endpush
@endsection
