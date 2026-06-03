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

    {{-- Info Rekening dari Settings --}}
    <div style="background:linear-gradient(135deg,#1a6b3a,#114d29);border-radius:12px;padding:18px 20px;margin-bottom:20px;color:#fff;">
        <div style="font-size:12px;color:rgba(255,255,255,0.7);margin-bottom:10px;font-weight:600;">REKENING TUJUAN TRANSFER</div>
        <div style="display:flex;flex-direction:column;gap:8px;">
            @foreach(['bank_bni'=>'Bank BNI','bank_bri'=>'Bank BRI','bank_mandiri'=>'Bank Mandiri'] as $key=>$label)
            @if(isset($bankSettings[$key]))
            <div style="display:flex;justify-content:space-between;align-items:center;background:rgba(255,255,255,0.1);border-radius:8px;padding:10px 14px;">
                <div>
                    <div style="font-size:11px;color:rgba(255,255,255,0.6);">{{ $label }}</div>
                    <div style="font-weight:700;font-family:monospace;font-size:15px;">{{ $bankSettings[$key]->value }}</div>
                </div>
                <div style="font-size:11px;color:rgba(255,255,255,0.7);">a/n Yayasan Juara</div>
            </div>
            @endif
            @endforeach
        </div>
    </div>

    {{-- Info Siswa --}}
    <div style="background:#e8f5ee;border-radius:10px;padding:14px 16px;margin-bottom:20px;display:flex;align-items:center;gap:12px;">
        <i class="bi bi-person-fill" style="font-size:24px;color:#1a6b3a;"></i>
        <div>
            <div style="font-weight:700;font-size:14px;">{{ $siswa->nama }}</div>
            <div style="font-size:12px;color:#6c757d;">{{ $siswa->jenjang }} — Kelas {{ $siswa->kelas }} | NISN: {{ $siswa->nisn }}</div>
        </div>
    </div>

    @if($tagihans->isEmpty())
    <div style="background:#fff;border-radius:12px;border:1px solid rgba(0,0,0,0.08);padding:40px;text-align:center;">
        <i class="bi bi-check-circle" style="font-size:40px;color:#1a6b3a;display:block;margin-bottom:12px;"></i>
        <h6 style="font-weight:700;">Semua tagihan sudah lunas!</h6>
        <p style="color:#6c757d;font-size:13px;">Tidak ada tagihan yang perlu dibayar saat ini.</p>
        <a href="{{ route('wali.dashboard') }}" style="color:#1a6b3a;font-size:13px;">Kembali ke dashboard</a>
    </div>
    @else

    <div class="section-card">
        <div class="card-head">
            <h2><i class="bi bi-cash-coin"></i> Pilih Tagihan</h2>
        </div>
        <div class="card-body-p">
            <form action="{{ route('wali.store-spp') }}" method="POST" enctype="multipart/form-data">
                @csrf

                {{-- Pilih Tagihan --}}
                <div style="margin-bottom:16px;">
                    <label class="form-label">Tagihan Bulan <span style="color:#dc3545;">*</span></label>
                    <div style="display:flex;flex-direction:column;gap:8px;">
                        @foreach($tagihans as $t)
                        <label style="display:flex;align-items:center;justify-content:space-between;border:2px solid {{ old('tagihan_id')==$t->id ? '#1a6b3a' : 'rgba(0,0,0,0.1)' }};border-radius:10px;padding:14px 16px;cursor:pointer;" id="label_{{ $t->id }}">
                            <div style="display:flex;align-items:center;gap:12px;">
                                <input type="radio" name="tagihan_id" value="{{ $t->id }}"
                                    {{ old('tagihan_id')==$t->id ? 'checked' : '' }}
                                    style="accent-color:#1a6b3a;"
                                    onchange="selectTagihan('{{ $t->id }}', '{{ $t->jumlah }}')">
                                <div>
                                    <div style="font-weight:700;font-size:14px;">{{ $t->bulan }} {{ $t->tahun }}</div>
                                    <div style="font-size:12px;color:#6c757d;">{{ $siswa->jenjang }}</div>
                                </div>
                            </div>
                            <div style="font-weight:800;font-size:15px;color:#1a6b3a;">
                                Rp {{ number_format($t->jumlah, 0, ',', '.') }}
                            </div>
                        </label>
                        @endforeach
                    </div>
                    @error('tagihan_id')<div style="color:#dc3545;font-size:11px;margin-top:4px;">{{ $message }}</div>@enderror
                </div>

                {{-- Nominal Otomatis --}}
                <div style="margin-bottom:16px;">
                    <label class="form-label">Jumlah yang Harus Ditransfer</label>
                    <div style="background:#f8f9fa;border:1px solid #dee2e6;border-radius:8px;padding:12px 16px;font-weight:800;font-size:16px;color:#1a6b3a;" id="nominalDisplay">
                        Pilih tagihan di atas
                    </div>
                    <div style="font-size:11px;color:#6c757d;margin-top:4px;">Nominal ditentukan oleh sekolah, tidak dapat diubah.</div>
                </div>

                {{-- Bukti Transfer --}}
                <div style="margin-bottom:16px;">
                    <label class="form-label">Foto Bukti Transfer <span style="color:#dc3545;">*</span></label>
                    <input type="file" name="bukti_transfer" accept="image/*" class="form-input" onchange="previewImage(this)">
                    <div style="font-size:11px;color:#6c757d;margin-top:4px;">Format JPG/PNG, maksimal 2MB</div>
                    @error('bukti_transfer')<div style="color:#dc3545;font-size:11px;margin-top:4px;">{{ $message }}</div>@enderror
                    <div id="previewWrap" style="display:none;margin-top:10px;">
                        <img id="previewImg" src="" style="max-height:200px;border-radius:8px;border:1px solid #dee2e6;">
                    </div>
                </div>

                <div style="background:#e8f5ee;border-radius:8px;padding:12px 14px;margin-bottom:16px;font-size:12px;color:#1a6b3a;display:flex;gap:8px;">
                    <i class="bi bi-info-circle-fill" style="margin-top:1px;flex-shrink:0;"></i>
                    <div>Setelah upload, pembayaran akan diverifikasi admin. Status berubah <strong>Lunas</strong> setelah diverifikasi.</div>
                </div>

                <div style="display:flex;gap:10px;justify-content:flex-end;padding-top:16px;border-top:1px solid rgba(0,0,0,0.06);">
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
    @endif
</div>

@push('scripts')
<script>
function selectTagihan(id, jumlah) {
    document.querySelectorAll('label[id^="label_"]').forEach(l => {
        l.style.borderColor = 'rgba(0,0,0,0.1)';
    });
    document.getElementById('label_' + id).style.borderColor = '#1a6b3a';
    const nominal = parseInt(jumlah).toLocaleString('id-ID');
    document.getElementById('nominalDisplay').textContent = 'Rp ' + nominal;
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
</script>
@endpush
@endsection
