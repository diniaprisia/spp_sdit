@extends('layouts.admin')

@section('title', 'Tambah Siswa')

@section('content')
<div style="max-width:680px;">

    <div style="display:flex;align-items:center;gap:12px;margin-bottom:22px;">
        <a href="{{ route('admin.siswa.index') }}"
           style="width:34px;height:34px;border:1px solid rgba(0,0,0,0.08);border-radius:8px;display:flex;align-items:center;justify-content:center;color:#6c757d;text-decoration:none;">
            <i class="bi bi-arrow-left"></i>
        </a>
        <div>
            <h4 style="font-weight:700;margin:0;">Tambah Siswa Baru</h4>
            <p style="font-size:12px;color:#6c757d;margin:0;">Perguruan Islam Juara Padang Panjang</p>
        </div>
    </div>

    <div class="section-card">
        <div class="card-head">
            <h2><i class="bi bi-person-plus-fill"></i> Data Siswa</h2>
        </div>
        <div class="card-body-p">
            <form action="{{ route('admin.siswa.store') }}" method="POST">
                @csrf

                <div style="display:grid;grid-template-columns:1fr 1fr;gap:16px;">

                    {{-- NISN --}}
                    <div>
                        <label style="font-size:13px;font-weight:600;display:block;margin-bottom:5px;">
                            NISN <span style="color:#dc3545;">*</span>
                        </label>
                        <input type="text" name="nisn" value="{{ old('nisn') }}"
                            style="width:100%;border:1px solid {{ $errors->has('nisn') ? '#dc3545' : '#dee2e6' }};border-radius:8px;padding:8px 12px;font-size:13px;outline:none;"
                            placeholder="Nomor Induk Siswa Nasional">
                        @error('nisn')<div style="color:#dc3545;font-size:11px;margin-top:4px;">{{ $message }}</div>@enderror
                    </div>

                    {{-- Nama --}}
                    <div>
                        <label style="font-size:13px;font-weight:600;display:block;margin-bottom:5px;">
                            Nama Lengkap <span style="color:#dc3545;">*</span>
                        </label>
                        <input type="text" name="nama" value="{{ old('nama') }}"
                            style="width:100%;border:1px solid {{ $errors->has('nama') ? '#dc3545' : '#dee2e6' }};border-radius:8px;padding:8px 12px;font-size:13px;outline:none;"
                            placeholder="Nama lengkap siswa">
                        @error('nama')<div style="color:#dc3545;font-size:11px;margin-top:4px;">{{ $message }}</div>@enderror
                    </div>

                    {{-- Jenjang --}}
                    <div>
                        <label style="font-size:13px;font-weight:600;display:block;margin-bottom:5px;">
                            Jenjang <span style="color:#dc3545;">*</span>
                        </label>
                        <select name="jenjang" id="jenjang"
                            style="width:100%;border:1px solid #dee2e6;border-radius:8px;padding:8px 12px;font-size:13px;outline:none;"
                            onchange="updateKelas()">
                            <option value="">-- Pilih Jenjang --</option>
                            <option value="TKIT"  {{ old('jenjang') == 'TKIT'  ? 'selected' : '' }}>TKIT (Taman Kanak-kanak)</option>
                            <option value="SDIT"  {{ old('jenjang') == 'SDIT'  ? 'selected' : '' }}>SDIT (Sekolah Dasar)</option>
                            <option value="SMPIT" {{ old('jenjang') == 'SMPIT' ? 'selected' : '' }}>SMPIT (Sekolah Menengah Pertama)</option>
                        </select>
                        @error('jenjang')<div style="color:#dc3545;font-size:11px;margin-top:4px;">{{ $message }}</div>@enderror
                    </div>

                    {{-- Kelas --}}
                    <div>
                        <label style="font-size:13px;font-weight:600;display:block;margin-bottom:5px;">
                            Kelas <span style="color:#dc3545;">*</span>
                        </label>
                        <select name="kelas" id="kelas"
                            style="width:100%;border:1px solid #dee2e6;border-radius:8px;padding:8px 12px;font-size:13px;outline:none;">
                            <option value="">-- Pilih kelas dulu --</option>
                        </select>
                        @error('kelas')<div style="color:#dc3545;font-size:11px;margin-top:4px;">{{ $message }}</div>@enderror
                    </div>

                    {{-- Jenis Kelamin --}}
                    <div>
                        <label style="font-size:13px;font-weight:600;display:block;margin-bottom:5px;">
                            Jenis Kelamin <span style="color:#dc3545;">*</span>
                        </label>
                        <select name="jenis_kelamin"
                            style="width:100%;border:1px solid #dee2e6;border-radius:8px;padding:8px 12px;font-size:13px;outline:none;">
                            <option value="">-- Pilih --</option>
                            <option value="L" {{ old('jenis_kelamin') == 'L' ? 'selected' : '' }}>Laki-laki</option>
                            <option value="P" {{ old('jenis_kelamin') == 'P' ? 'selected' : '' }}>Perempuan</option>
                        </select>
                        @error('jenis_kelamin')<div style="color:#dc3545;font-size:11px;margin-top:4px;">{{ $message }}</div>@enderror
                    </div>

                    {{-- Nama Orang Tua --}}
                    <div>
                        <label style="font-size:13px;font-weight:600;display:block;margin-bottom:5px;">Nama Orang Tua</label>
                        <input type="text" name="nama_orang_tua" value="{{ old('nama_orang_tua') }}"
                            style="width:100%;border:1px solid #dee2e6;border-radius:8px;padding:8px 12px;font-size:13px;outline:none;"
                            placeholder="Nama ayah/ibu">
                    </div>

                    {{-- No HP --}}
                    <div>
                        <label style="font-size:13px;font-weight:600;display:block;margin-bottom:5px;">No. HP Orang Tua</label>
                        <input type="text" name="no_hp_orang_tua" value="{{ old('no_hp_orang_tua') }}"
                            style="width:100%;border:1px solid #dee2e6;border-radius:8px;padding:8px 12px;font-size:13px;outline:none;"
                            placeholder="08xxxxxxxxxx">
                    </div>

                    {{-- Alamat --}}
                    <div style="grid-column:span 2;">
                        <label style="font-size:13px;font-weight:600;display:block;margin-bottom:5px;">Alamat</label>
                        <textarea name="alamat" rows="2"
                            style="width:100%;border:1px solid #dee2e6;border-radius:8px;padding:8px 12px;font-size:13px;outline:none;resize:vertical;"
                            placeholder="Alamat lengkap siswa">{{ old('alamat') }}</textarea>
                    </div>

                </div>

                <div style="display:flex;gap:10px;justify-content:flex-end;margin-top:20px;padding-top:16px;border-top:1px solid rgba(0,0,0,0.06);">
                    <a href="{{ route('admin.siswa.index') }}"
                       style="padding:8px 20px;border:1px solid #dee2e6;border-radius:8px;font-size:13px;color:#6c757d;text-decoration:none;font-weight:600;">
                        Batal
                    </a>
                    <button type="submit" class="btn-generate">
                        <i class="bi bi-check-lg"></i> Simpan Siswa
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>

@push('scripts')
<script>
const kelasByJenjang = {
    TKIT:  ['A', 'B'],
    SDIT:  ['1A','1B','2A','2B','3A','3B','4A','4B','5A','5B','6A','6B'],
    SMPIT: ['7A','7B','7C','8A','8B','8C','9A','9B','9C'],
};

function updateKelas() {
    const jenjang = document.getElementById('jenjang').value;
    const kelasEl = document.getElementById('kelas');
    kelasEl.innerHTML = '<option value="">-- Pilih Kelas --</option>';
    if (kelasByJenjang[jenjang]) {
        kelasByJenjang[jenjang].forEach(k => {
            kelasEl.innerHTML += `<option value="${k}">${k}</option>`;
        });
    }
}

// Jika ada old value
const oldJenjang = "{{ old('jenjang') }}";
const oldKelas   = "{{ old('kelas') }}";
if (oldJenjang) {
    document.getElementById('jenjang').value = oldJenjang;
    updateKelas();
    if (oldKelas) document.getElementById('kelas').value = oldKelas;
}
</script>
@endpush
@endsection
