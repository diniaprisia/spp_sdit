@extends('layouts.wali')

@section('title', 'Bayar SPP')

@section('content')
<div style="max-width:620px;">

    <div style="display:flex;align-items:center;gap:12px;margin-bottom:22px;">
        <a href="{{ route('wali.dashboard') }}"
           style="width:34px;height:34px;border:1px solid rgba(0,0,0,0.08);border-radius:8px;display:flex;align-items:center;justify-content:center;color:#6c757d;text-decoration:none;">
            <i class="bi bi-arrow-left"></i>
        </a>
        <div>
            <h4 style="font-weight:700;margin:0;">Bayar SPP</h4>
            <p style="font-size:12px;color:#6c757d;margin:0;">Upload bukti transfer pembayaran SPP</p>
        </div>
    </div>

    {{-- Info Rekening --}}
    <div style="background:linear-gradient(135deg,#1a6b3a,#114d29);border-radius:12px;padding:18px 20px;margin-bottom:20px;color:#fff;">
        <div style="font-size:12px;color:rgba(255,255,255,0.7);margin-bottom:10px;font-weight:600;">REKENING TUJUAN TRANSFER</div>
        <div style="display:flex;flex-direction:column;gap:8px;">
            <div style="display:flex;justify-content:space-between;align-items:center;background:rgba(255,255,255,0.1);border-radius:8px;padding:10px 14px;">
                <div>
                    <div style="font-size:11px;color:rgba(255,255,255,0.6);">Bank BNI</div>
                    <div style="font-weight:700;font-family:monospace;font-size:15px;">1234 5678 90</div>
                </div>
                <div style="font-size:11px;color:rgba(255,255,255,0.7);">a/n Yayasan Juara</div>
            </div>
            <div style="display:flex;justify-content:space-between;align-items:center;background:rgba(255,255,255,0.1);border-radius:8px;padding:10px 14px;">
                <div>
                    <div style="font-size:11px;color:rgba(255,255,255,0.6);">Bank BRI</div>
                    <div style="font-weight:700;font-family:monospace;font-size:15px;">9876 5432 10</div>
                </div>
                <div style="font-size:11px;color:rgba(255,255,255,0.7);">a/n Yayasan Juara</div>
            </div>
            <div style="display:flex;justify-content:space-between;align-items:center;background:rgba(255,255,255,0.1);border-radius:8px;padding:10px 14px;">
                <div>
                    <div style="font-size:11px;color:rgba(255,255,255,0.6);">Bank Mandiri</div>
                    <div style="font-weight:700;font-family:monospace;font-size:15px;">1122 3344 55</div>
                </div>
                <div style="font-size:11px;color:rgba(255,255,255,0.7);">a/n Yayasan Juara</div>
            </div>
        </div>
    </div>

    <div class="section-card">
        <div class="card-head">
            <h2><i class="bi bi-cash-coin"></i> Form Pembayaran SPP</h2>
        </div>
        <div class="card-body-p">
            <form action="{{ route('wali.store-spp') }}" method="POST" enctype="multipart/form-data">
                @csrf

                <div style="display:grid;grid-template-columns:1fr 1fr;gap:16px;">

                    {{-- Nama Siswa --}}
                    <div style="grid-column:span 2;">
                        <label class="form-label">Nama Siswa <span style="color:#dc3545;">*</span></label>
                        @if($siswa->count() > 0)
                        <select name="nama_siswa" class="form-input" id="selectSiswa" onchange="updateKelas()">
                            <option value="">-- Pilih Siswa --</option>
                            @foreach($siswa as $s)
                            <option value="{{ $s->nama }}" data-kelas="{{ $s->kelas }}"
                                {{ old('nama_siswa') == $s->nama ? 'selected' : '' }}>
                                {{ $s->nama }} ({{ $s->jenjang }} - {{ $s->kelas }})
                            </option>
                            @endforeach
                        </select>
                        @else
                        <input type="text" name="nama_siswa" value="{{ old('nama_siswa') }}"
                            class="form-input" placeholder="Nama lengkap siswa">
                        @endif
                        @error('nama_siswa')<div style="color:#dc3545;font-size:11px;margin-top:4px;">{{ $message }}</div>@enderror
                    </div>

                    {{-- Kelas --}}
                    <div>
                        <label class="form-label">Kelas <span style="color:#dc3545;">*</span></label>
                        <input type="text" name="kelas" id="inputKelas" value="{{ old('kelas') }}"
                            class="form-input" placeholder="contoh: 4A">
                        @error('kelas')<div style="color:#dc3545;font-size:11px;margin-top:4px;">{{ $message }}</div>@enderror
                    </div>

                    {{-- Bulan --}}
                    <div>
                        <label class="form-label">Bulan Pembayaran <span style="color:#dc3545;">*</span></label>
                        <select name="bulan" class="form-input">
                            <option value="">-- Pilih Bulan --</option>
                            @foreach($bulanList as $num => $nama)
                            <option value="{{ $nama }}" {{ old('bulan') == $nama || now()->month == $num ? 'selected' : '' }}>
                                {{ $nama }}
                            </option>
                            @endforeach
                        </select>
                        @error('bulan')<div style="color:#dc3545;font-size:11px;margin-top:4px;">{{ $message }}</div>@enderror
                    </div>

                    {{-- Jumlah Bayar --}}
                    <div style="grid-column:span 2;">
                        <label class="form-label">Jumlah Transfer (Rp) <span style="color:#dc3545;">*</span></label>
                        <div style="position:relative;">
                            <span style="position:absolute;left:14px;top:50%;transform:translateY(-50%);font-size:13px;color:#6c757d;font-weight:600;">Rp</span>
                            <input type="number" name="jumlah_bayar" value="{{ old('jumlah_bayar') }}"
                                class="form-input" style="padding-left:36px;"
                                placeholder="Masukkan jumlah yang ditransfer" min="0">
                        </div>
                        @error('jumlah_bayar')<div style="color:#dc3545;font-size:11px;margin-top:4px;">{{ $message }}</div>@enderror
                    </div>

                    {{-- Bukti Transfer --}}
                    <div style="grid-column:span 2;">
                        <label class="form-label">Foto Bukti Transfer <span style="color:#dc3545;">*</span></label>
                        <input type="file" name="bukti_transfer" accept="image/*"
                            class="form-input" id="inputBukti" onchange="previewImage(this)">
                        <div style="font-size:11px;color:#6c757d;margin-top:4px;">Format JPG/PNG, maksimal 2MB</div>
                        @error('bukti_transfer')<div style="color:#dc3545;font-size:11px;margin-top:4px;">{{ $message }}</div>@enderror
                        <div id="previewWrap" style="display:none;margin-top:10px;">
                            <img id="previewImg" src="" alt="Preview" style="max-height:200px;border-radius:8px;border:1px solid #dee2e6;">
                        </div>
                    </div>

                </div>

                {{-- Info --}}
                <div style="background:#e8f5ee;border-radius:8px;padding:12px 14px;margin-top:16px;font-size:12px;color:#1a6b3a;display:flex;gap:8px;">
                    <i class="bi bi-info-circle-fill" style="margin-top:1px;flex-shrink:0;"></i>
                    <div>Setelah upload, pembayaran akan diverifikasi oleh admin. Status akan berubah menjadi <strong>Lunas</strong> setelah diverifikasi.</div>
                </div>

                <div style="display:flex;gap:10px;justify-content:flex-end;margin-top:20px;padding-top:16px;border-top:1px solid rgba(0,0,0,0.06);">
                    <a href="{{ route('wali.dashboard') }}"
                       style="padding:8px 20px;border:1px solid #dee2e6;border-radius:8px;font-size:13px;color:#6c757d;text-decoration:none;font-weight:600;">
                        Batal
                    </a>
                    <button type="submit" class="btn-bayar">
                        <i class="bi bi-send-fill"></i> Kirim Bukti Transfer
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>

@push('scripts')
<script>
function updateKelas() {
    const select = document.getElementById('selectSiswa');
    const option = select.options[select.selectedIndex];
    const kelas  = option ? option.getAttribute('data-kelas') : '';
    document.getElementById('inputKelas').value = kelas || '';
}

function previewImage(input) {
    if (input.files && input.files[0]) {
        const reader = new FileReader();
        reader.onload = e => {
            document.getElementById('previewImg').src = e.target.result;
            document.getElementById('previewWrap').style.display = 'block';
        };
        reader.readAsDataURL(input.files[0]);
    }
}

// Auto fill kelas jika ada siswa dipilih
window.onload = () => {
    const sel = document.getElementById('selectSiswa');
    if (sel) updateKelas();
};
</script>
@endpush
@endsection
