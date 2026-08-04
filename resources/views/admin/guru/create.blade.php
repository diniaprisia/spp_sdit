@extends('layouts.admin')
@section('title', 'Tambah Guru')
@section('content')
<div style="max-width:640px;">
    <div style="display:flex;align-items:center;gap:12px;margin-bottom:22px;">
        <a href="{{ route('admin.guru.index') }}"
           style="width:34px;height:34px;border:1px solid rgba(0,0,0,0.08);border-radius:8px;display:flex;align-items:center;justify-content:center;color:#6c757d;text-decoration:none;">
            <i class="bi bi-arrow-left"></i>
        </a>
        <div>
            <h4 style="font-weight:700;margin:0;">Tambah Guru / Karyawan</h4>
            <p style="font-size:12px;color:#6c757d;margin:0;">Isi form berikut untuk menambah data guru</p>
        </div>
    </div>

    <div class="section-card">
        <div class="card-head"><h2><i class="bi bi-person-plus"></i> Form Data Guru</h2></div>
        <div class="card-body-p">
            <form action="{{ route('admin.guru.store') }}" method="POST">
                @csrf
                <div style="display:grid;grid-template-columns:1fr 1fr;gap:16px;">

                    <div style="grid-column:span 2;">
                        <label class="form-label">Nama Lengkap <span style="color:#dc3545;">*</span></label>
                        <input type="text" name="nama" value="{{ old('nama') }}" class="form-input" placeholder="Nama lengkap guru">
                        @error('nama')<div style="color:#dc3545;font-size:11px;margin-top:4px;">{{ $message }}</div>@enderror
                    </div>

                    <div>
                        <label class="form-label">NIP</label>
                        <input type="text" name="nip" value="{{ old('nip') }}" class="form-input" placeholder="Nomor Induk Pegawai">
                        @error('nip')<div style="color:#dc3545;font-size:11px;margin-top:4px;">{{ $message }}</div>@enderror
                    </div>

                    <div>
                        <label class="form-label">Jabatan <span style="color:#dc3545;">*</span></label>
                        <input type="text" name="jabatan" value="{{ old('jabatan') }}" class="form-input" placeholder="Guru Kelas / Kepala Sekolah">
                        @error('jabatan')<div style="color:#dc3545;font-size:11px;margin-top:4px;">{{ $message }}</div>@enderror
                    </div>

                    <div>
                        <label class="form-label">Unit <span style="color:#dc3545;">*</span></label>
                        <select name="unit" class="form-input">
                            <option value="">-- Pilih Unit --</option>
                            @foreach(['TKIT','SDIT','SMPIT','Umum'] as $u)
                            <option value="{{ $u }}" {{ old('unit')==$u ? 'selected' : '' }}>{{ $u }}</option>
                            @endforeach
                        </select>
                        @error('unit')<div style="color:#dc3545;font-size:11px;margin-top:4px;">{{ $message }}</div>@enderror
                    </div>

                    <div>
                        <label class="form-label">Jenis Kelamin <span style="color:#dc3545;">*</span></label>
                        <select name="jenis_kelamin" class="form-input">
                            <option value="">-- Pilih --</option>
                            <option value="L" {{ old('jenis_kelamin')=='L' ? 'selected' : '' }}>Laki-laki</option>
                            <option value="P" {{ old('jenis_kelamin')=='P' ? 'selected' : '' }}>Perempuan</option>
                        </select>
                        @error('jenis_kelamin')<div style="color:#dc3545;font-size:11px;margin-top:4px;">{{ $message }}</div>@enderror
                    </div>

                    <div>
                        <label class="form-label">No HP</label>
                        <input type="text" name="no_hp" value="{{ old('no_hp') }}" class="form-input" placeholder="08xxxxxxxxxx">
                        @error('no_hp')<div style="color:#dc3545;font-size:11px;margin-top:4px;">{{ $message }}</div>@enderror
                    </div>

                    <div>
                        <label class="form-label">Pendidikan Terakhir</label>
                        <input type="text" name="pendidikan_terakhir" value="{{ old('pendidikan_terakhir') }}" class="form-input" placeholder="S1 / S2 / D3">
                        @error('pendidikan_terakhir')<div style="color:#dc3545;font-size:11px;margin-top:4px;">{{ $message }}</div>@enderror
                    </div>

                    <div>
                        <label class="form-label">Tanggal Masuk</label>
                        <input type="date" name="tanggal_masuk" value="{{ old('tanggal_masuk') }}" class="form-input">
                        @error('tanggal_masuk')<div style="color:#dc3545;font-size:11px;margin-top:4px;">{{ $message }}</div>@enderror
                    </div>

                    <div>
                        <label class="form-label">Status <span style="color:#dc3545;">*</span></label>
                        <select name="status" class="form-input">
                            <option value="aktif"    {{ old('status','aktif')=='aktif'    ? 'selected' : '' }}>Aktif</option>
                            <option value="nonaktif" {{ old('status')=='nonaktif' ? 'selected' : '' }}>Nonaktif</option>
                        </select>
                        @error('status')<div style="color:#dc3545;font-size:11px;margin-top:4px;">{{ $message }}</div>@enderror
                    </div>

                    <div style="grid-column:span 2;">
                        <label class="form-label">Alamat</label>
                        <textarea name="alamat" class="form-input" rows="3" placeholder="Alamat lengkap">{{ old('alamat') }}</textarea>
                        @error('alamat')<div style="color:#dc3545;font-size:11px;margin-top:4px;">{{ $message }}</div>@enderror
                    </div>

                </div>

                <div style="display:flex;gap:10px;justify-content:flex-end;padding-top:16px;margin-top:8px;border-top:1px solid rgba(0,0,0,0.06);">
                    <a href="{{ route('admin.guru.index') }}"
                       style="padding:8px 20px;border:1px solid #dee2e6;border-radius:8px;font-size:13px;color:#6c757d;text-decoration:none;font-weight:600;">
                        Batal
                    </a>
                    <button type="submit" class="btn-generate">
                        <i class="bi bi-save"></i> Simpan
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection
