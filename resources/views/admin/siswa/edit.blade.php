@extends('layouts.admin')

@section('title', 'Edit Siswa')

@section('content')
<div style="max-width:680px;">

    <div style="display:flex;align-items:center;gap:12px;margin-bottom:22px;">
        <a href="{{ route('admin.siswa.index') }}"
           style="width:34px;height:34px;border:1px solid rgba(0,0,0,0.08);border-radius:8px;display:flex;align-items:center;justify-content:center;color:#6c757d;text-decoration:none;">
            <i class="bi bi-arrow-left"></i>
        </a>
        <div>
            <h4 style="font-weight:700;margin:0;">Edit Data Siswa</h4>
            <p style="font-size:12px;color:#6c757d;margin:0;">{{ $siswa->nama }}</p>
        </div>
    </div>

    <div class="section-card">
        <div class="card-head">
            <h2><i class="bi bi-pencil-fill"></i> Ubah Data</h2>
        </div>
        <div class="card-body-p">
            <form action="{{ route('admin.siswa.update', $siswa) }}" method="POST">
                @csrf @method('PUT')

                <div style="display:grid;grid-template-columns:1fr 1fr;gap:16px;">

                    <div>
                        <label style="font-size:13px;font-weight:600;display:block;margin-bottom:5px;">NISN <span style="color:#dc3545;">*</span></label>
                        <input type="text" name="nisn" value="{{ old('nisn', $siswa->nisn) }}"
                            style="width:100%;border:1px solid {{ $errors->has('nisn') ? '#dc3545' : '#dee2e6' }};border-radius:8px;padding:8px 12px;font-size:13px;outline:none;">
                        @error('nisn')<div style="color:#dc3545;font-size:11px;margin-top:4px;">{{ $message }}</div>@enderror
                    </div>

                    <div>
                        <label style="font-size:13px;font-weight:600;display:block;margin-bottom:5px;">Nama Lengkap <span style="color:#dc3545;">*</span></label>
                        <input type="text" name="nama" value="{{ old('nama', $siswa->nama) }}"
                            style="width:100%;border:1px solid {{ $errors->has('nama') ? '#dc3545' : '#dee2e6' }};border-radius:8px;padding:8px 12px;font-size:13px;outline:none;">
                        @error('nama')<div style="color:#dc3545;font-size:11px;margin-top:4px;">{{ $message }}</div>@enderror
                    </div>

                    <div>
                        <label style="font-size:13px;font-weight:600;display:block;margin-bottom:5px;">Jenjang <span style="color:#dc3545;">*</span></label>
                        <select name="jenjang" id="jenjang"
                            style="width:100%;border:1px solid #dee2e6;border-radius:8px;padding:8px 12px;font-size:13px;outline:none;"
                            onchange="updateKelas()">
                            <option value="TKIT"  {{ old('jenjang', $siswa->jenjang) == 'TKIT'  ? 'selected' : '' }}>TKIT</option>
                            <option value="SDIT"  {{ old('jenjang', $siswa->jenjang) == 'SDIT'  ? 'selected' : '' }}>SDIT</option>
                            <option value="SMPIT" {{ old('jenjang', $siswa->jenjang) == 'SMPIT' ? 'selected' : '' }}>SMPIT</option>
                        </select>
                    </div>

                    <div>
                        <label style="font-size:13px;font-weight:600;display:block;margin-bottom:5px;">Kelas <span style="color:#dc3545;">*</span></label>
                        <select name="kelas" id="kelas"
                            style="width:100%;border:1px solid #dee2e6;border-radius:8px;padding:8px 12px;font-size:13px;outline:none;">
                        </select>
                        @error('kelas')<div style="color:#dc3545;font-size:11px;margin-top:4px;">{{ $message }}</div>@enderror
                    </div>

                    <div>
                        <label style="font-size:13px;font-weight:600;display:block;margin-bottom:5px;">Jenis Kelamin <span style="color:#dc3545;">*</span></label>
                        <select name="jenis_kelamin"
                            style="width:100%;border:1px solid #dee2e6;border-radius:8px;padding:8px 12px;font-size:13px;outline:none;">
                            <option value="L" {{ old('jenis_kelamin', $siswa->jenis_kelamin) == 'L' ? 'selected' : '' }}>Laki-laki</option>
                            <option value="P" {{ old('jenis_kelamin', $siswa->jenis_kelamin) == 'P' ? 'selected' : '' }}>Perempuan</option>
                        </select>
                    </div>

                    <div>
                        <label style="font-size:13px;font-weight:600;display:block;margin-bottom:5px;">Nama Orang Tua</label>
                        <input type="text" name="nama_orang_tua" value="{{ old('nama_orang_tua', $siswa->nama_orang_tua) }}"
                            style="width:100%;border:1px solid #dee2e6;border-radius:8px;padding:8px 12px;font-size:13px;outline:none;">
                    </div>

                    <div>
                        <label style="font-size:13px;font-weight:600;display:block;margin-bottom:5px;">No. HP Orang Tua</label>
                        <input type="text" name="no_hp_orang_tua" value="{{ old('no_hp_orang_tua', $siswa->no_hp_orang_tua) }}"
                            style="width:100%;border:1px solid #dee2e6;border-radius:8px;padding:8px 12px;font-size:13px;outline:none;">
                    </div>

                    <div style="grid-column:span 2;">
                        <label style="font-size:13px;font-weight:600;display:block;margin-bottom:5px;">Alamat</label>
                        <textarea name="alamat" rows="2"
                            style="width:100%;border:1px solid #dee2e6;border-radius:8px;padding:8px 12px;font-size:13px;outline:none;resize:vertical;">{{ old('alamat', $siswa->alamat) }}</textarea>
                    </div>

                </div>

                <div style="display:flex;gap:10px;justify-content:flex-end;margin-top:20px;padding-top:16px;border-top:1px solid rgba(0,0,0,0.06);">
                    <a href="{{ route('admin.siswa.index') }}"
                       style="padding:8px 20px;border:1px solid #dee2e6;border-radius:8px;font-size:13px;color:#6c757d;text-decoration:none;font-weight:600;">
                        Batal
                    </a>
                    <button type="submit" class="btn-generate">
                        <i class="bi bi-save"></i> Simpan Perubahan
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

function updateKelas(selectedKelas = null) {
    const jenjang = document.getElementById('jenjang').value;
    const kelasEl = document.getElementById('kelas');
    const current = selectedKelas || kelasEl.value;
    kelasEl.innerHTML = '';
    if (kelasByJenjang[jenjang]) {
        kelasByJenjang[jenjang].forEach(k => {
            kelasEl.innerHTML += `<option value="${k}" ${k === current ? 'selected' : ''}>${k}</option>`;
        });
    }
}

// Load kelas sesuai jenjang siswa saat ini
updateKelas("{{ old('kelas', $siswa->kelas) }}");
</script>
@endpush
@endsection
