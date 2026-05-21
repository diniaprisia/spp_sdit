@extends('layouts.admin')

@section('title', 'Tambah Pengeluaran')

@section('content')
<div style="max-width:680px;">

    <div style="display:flex;align-items:center;gap:12px;margin-bottom:22px;">
        <a href="{{ route('admin.pengeluaran.index') }}"
           style="width:34px;height:34px;border:1px solid rgba(0,0,0,0.08);border-radius:8px;display:flex;align-items:center;justify-content:center;color:#6c757d;text-decoration:none;">
            <i class="bi bi-arrow-left"></i>
        </a>
        <div>
            <h4 style="font-weight:700;margin:0;">Tambah Pengeluaran</h4>
            <p style="font-size:12px;color:#6c757d;margin:0;">Catat pengeluaran sekolah</p>
        </div>
    </div>

    <div class="section-card">
        <div class="card-head">
            <h2><i class="bi bi-receipt"></i> Data Pengeluaran</h2>
        </div>
        <div class="card-body-p">
            <form action="{{ route('admin.pengeluaran.store') }}" method="POST" enctype="multipart/form-data">
                @csrf

                <div style="display:grid;grid-template-columns:1fr 1fr;gap:16px;">

                    {{-- Judul --}}
                    <div style="grid-column:span 2;">
                        <label style="font-size:13px;font-weight:600;display:block;margin-bottom:5px;">
                            Judul Pengeluaran <span style="color:#dc3545;">*</span>
                        </label>
                        <input type="text" name="judul" value="{{ old('judul') }}"
                            style="width:100%;border:1px solid {{ $errors->has('judul') ? '#dc3545' : '#dee2e6' }};border-radius:8px;padding:8px 12px;font-size:13px;outline:none;"
                            placeholder="contoh: Pembelian ATK, Bayar Listrik, Gaji Pegawai...">
                        @error('judul')<div style="color:#dc3545;font-size:11px;margin-top:4px;">{{ $message }}</div>@enderror
                    </div>

                    {{-- Kategori --}}
                    <div>
                        <label style="font-size:13px;font-weight:600;display:block;margin-bottom:5px;">
                            Kategori <span style="color:#dc3545;">*</span>
                        </label>
                        <input type="text" name="kategori" value="{{ old('kategori') }}"
                            list="kategoriOptions"
                            style="width:100%;border:1px solid {{ $errors->has('kategori') ? '#dc3545' : '#dee2e6' }};border-radius:8px;padding:8px 12px;font-size:13px;outline:none;"
                            placeholder="Ketik atau pilih kategori...">
                        <datalist id="kategoriOptions">
                            @foreach($kategoriList as $kat)
                                <option value="{{ $kat }}">
                            @endforeach
                            <option value="Operasional">
                            <option value="Gaji Pegawai">
                            <option value="ATK">
                            <option value="Listrik & Air">
                            <option value="Pemeliharaan">
                            <option value="Kegiatan Siswa">
                            <option value="Perlengkapan">
                            <option value="Lain-lain">
                        </datalist>
                        @error('kategori')<div style="color:#dc3545;font-size:11px;margin-top:4px;">{{ $message }}</div>@enderror
                        <div style="font-size:11px;color:#6c757d;margin-top:3px;">Bisa ketik kategori baru atau pilih yang sudah ada</div>
                    </div>

                    {{-- Tanggal --}}
                    <div>
                        <label style="font-size:13px;font-weight:600;display:block;margin-bottom:5px;">
                            Tanggal <span style="color:#dc3545;">*</span>
                        </label>
                        <input type="date" name="tanggal" value="{{ old('tanggal', now()->toDateString()) }}"
                            style="width:100%;border:1px solid {{ $errors->has('tanggal') ? '#dc3545' : '#dee2e6' }};border-radius:8px;padding:8px 12px;font-size:13px;outline:none;">
                        @error('tanggal')<div style="color:#dc3545;font-size:11px;margin-top:4px;">{{ $message }}</div>@enderror
                    </div>

                    {{-- Jumlah --}}
                    <div style="grid-column:span 2;">
                        <label style="font-size:13px;font-weight:600;display:block;margin-bottom:5px;">
                            Jumlah (Rp) <span style="color:#dc3545;">*</span>
                        </label>
                        <div style="position:relative;">
                            <span style="position:absolute;left:12px;top:50%;transform:translateY(-50%);font-size:13px;color:#6c757d;font-weight:600;">Rp</span>
                            <input type="number" name="jumlah" value="{{ old('jumlah') }}" min="0" step="1000"
                                style="width:100%;border:1px solid {{ $errors->has('jumlah') ? '#dc3545' : '#dee2e6' }};border-radius:8px;padding:8px 12px 8px 36px;font-size:13px;outline:none;"
                                placeholder="0">
                        </div>
                        @error('jumlah')<div style="color:#dc3545;font-size:11px;margin-top:4px;">{{ $message }}</div>@enderror
                    </div>

                    {{-- Keterangan --}}
                    <div style="grid-column:span 2;">
                        <label style="font-size:13px;font-weight:600;display:block;margin-bottom:5px;">Keterangan</label>
                        <textarea name="keterangan" rows="3"
                            style="width:100%;border:1px solid #dee2e6;border-radius:8px;padding:8px 12px;font-size:13px;outline:none;resize:vertical;"
                            placeholder="Keterangan tambahan (opsional)">{{ old('keterangan') }}</textarea>
                    </div>

                    {{-- Bukti --}}
                    <div style="grid-column:span 2;">
                        <label style="font-size:13px;font-weight:600;display:block;margin-bottom:5px;">Foto Bukti / Nota / Kwitansi</label>
                        <input type="file" name="bukti" accept="image/*"
                            style="width:100%;border:1px solid #dee2e6;border-radius:8px;padding:8px 12px;font-size:13px;outline:none;"
                            id="inputBukti" onchange="previewBukti(this)">
                        <div style="font-size:11px;color:#6c757d;margin-top:3px;">Format JPG/PNG, maksimal 2MB (opsional)</div>
                        @error('bukti')<div style="color:#dc3545;font-size:11px;margin-top:4px;">{{ $message }}</div>@enderror
                        <div id="previewWrap" style="display:none;margin-top:10px;">
                            <img id="previewImg" src="" alt="Preview" style="max-height:200px;border-radius:8px;border:1px solid #dee2e6;">
                        </div>
                    </div>

                </div>

                <div style="display:flex;gap:10px;justify-content:flex-end;margin-top:20px;padding-top:16px;border-top:1px solid rgba(0,0,0,0.06);">
                    <a href="{{ route('admin.pengeluaran.index') }}"
                       style="padding:8px 20px;border:1px solid #dee2e6;border-radius:8px;font-size:13px;color:#6c757d;text-decoration:none;font-weight:600;">
                        Batal
                    </a>
                    <button type="submit" class="btn-generate">
                        <i class="bi bi-check-lg"></i> Simpan Pengeluaran
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>

@push('scripts')
<script>
function previewBukti(input) {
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
