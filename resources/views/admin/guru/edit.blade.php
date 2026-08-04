@extends('layouts.admin')
@section('title', 'Edit Guru')
@section('content')
<div style="max-width:640px;">
    <div style="display:flex;align-items:center;gap:12px;margin-bottom:22px;">
        <a href="{{ route('admin.guru.index') }}"
           style="width:34px;height:34px;border:1px solid rgba(0,0,0,0.08);border-radius:8px;display:flex;align-items:center;justify-content:center;color:#6c757d;text-decoration:none;">
            <i class="bi bi-arrow-left"></i>
        </a>
        <div>
            <h4 style="font-weight:700;margin:0;">Edit Data Guru</h4>
            <p style="font-size:12px;color:#6c757d;margin:0;">{{ $guru->nama }}</p>
        </div>
    </div>

    <div class="section-card">
        <div class="card-head"><h2><i class="bi bi-pencil-square"></i> Form Edit Guru</h2></div>
        <div class="card-body-p">
            <form action="{{ route('admin.guru.update', $guru) }}" method="POST">
                @csrf @method('PUT')
                <div style="display:grid;grid-template-columns:1fr 1fr;gap:16px;">

                    <div style="grid-column:span 2;">
                        <label class="form-label">Nama Lengkap <span style="color:#dc3545;">*</span></label>
                        <input type="text" name="nama" value="{{ old('nama',$guru->nama) }}" class="form-input">
                        @error('nama')<div style="color:#dc3545;font-size:11px;margin-top:4px;">{{ $message }}</div>@enderror
                    </div>

                    <div>
                        <label class="form-label">NIP</label>
                        <input type="text" name="nip" value="{{ old('nip',$guru->nip) }}" class="form-input">
                        @error('nip')<div style="color:#dc3545;font-size:11px;margin-top:4px;">{{ $message }}</div>@enderror
                    </div>

                    <div>
                        <label class="form-label">Jabatan <span style="color:#dc3545;">*</span></label>
                        <input type="text" name="jabatan" value="{{ old('jabatan',$guru->jabatan) }}" class="form-input">
                        @error('jabatan')<div style="color:#dc3545;font-size:11px;margin-top:4px;">{{ $message }}</div>@enderror
                    </div>

                    <div>
                        <label class="form-label">Unit <span style="color:#dc3545;">*</span></label>
                        <select name="unit" class="form-input">
                            @foreach(['TKIT','SDIT','SMPIT','Umum'] as $u)
                            <option value="{{ $u }}" {{ old('unit',$guru->unit)==$u ? 'selected' : '' }}>{{ $u }}</option>
                            @endforeach
                        </select>
                        @error('unit')<div style="color:#dc3545;font-size:11px;margin-top:4px;">{{ $message }}</div>@enderror
                    </div>

                    <div>
                        <label class="form-label">Jenis Kelamin <span style="color:#dc3545;">*</span></label>
                        <select name="jenis_kelamin" class="form-input">
                            <option value="L" {{ old('jenis_kelamin',$guru->jenis_kelamin)=='L' ? 'selected' : '' }}>Laki-laki</option>
                            <option value="P" {{ old('jenis_kelamin',$guru->jenis_kelamin)=='P' ? 'selected' : '' }}>Perempuan</option>
                        </select>
                        @error('jenis_kelamin')<div style="color:#dc3545;font-size:11px;margin-top:4px;">{{ $message }}</div>@enderror
                    </div>

                    <div>
                        <label class="form-label">No HP</label>
                        <input type="text" name="no_hp" value="{{ old('no_hp',$guru->no_hp) }}" class="form-input">
                        @error('no_hp')<div style="color:#dc3545;font-size:11px;margin-top:4px;">{{ $message }}</div>@enderror
                    </div>

                    <div>
                        <label class="form-label">Pendidikan Terakhir</label>
                        <input type="text" name="pendidikan_terakhir" value="{{ old('pendidikan_terakhir',$guru->pendidikan_terakhir) }}" class="form-input">
                        @error('pendidikan_terakhir')<div style="color:#dc3545;font-size:11px;margin-top:4px;">{{ $message }}</div>@enderror
                    </div>

                    <div>
                        <label class="form-label">Tanggal Masuk</label>
                        <input type="date" name="tanggal_masuk" value="{{ old('tanggal_masuk', $guru->tanggal_masuk?->format('Y-m-d')) }}" class="form-input">
                        @error('tanggal_masuk')<div style="color:#dc3545;font-size:11px;margin-top:4px;">{{ $message }}</div>@enderror
                    </div>

                    <div>
                        <label class="form-label">Status <span style="color:#dc3545;">*</span></label>
                        <select name="status" class="form-input">
                            <option value="aktif"    {{ old('status',$guru->status)=='aktif'    ? 'selected' : '' }}>Aktif</option>
                            <option value="nonaktif" {{ old('status',$guru->status)=='nonaktif' ? 'selected' : '' }}>Nonaktif</option>
                        </select>
                        @error('status')<div style="color:#dc3545;font-size:11px;margin-top:4px;">{{ $message }}</div>@enderror
                    </div>

                    <div style="grid-column:span 2;">
                        <label class="form-label">Alamat</label>
                        <textarea name="alamat" class="form-input" rows="3">{{ old('alamat',$guru->alamat) }}</textarea>
                        @error('alamat')<div style="color:#dc3545;font-size:11px;margin-top:4px;">{{ $message }}</div>@enderror
                    </div>

                </div>

                <div style="display:flex;gap:10px;justify-content:flex-end;padding-top:16px;margin-top:8px;border-top:1px solid rgba(0,0,0,0.06);">
                    <a href="{{ route('admin.guru.index') }}"
                       style="padding:8px 20px;border:1px solid #dee2e6;border-radius:8px;font-size:13px;color:#6c757d;text-decoration:none;font-weight:600;">
                        Batal
                    </a>
                    <button type="submit" class="btn-generate">
                        <i class="bi bi-save"></i> Update
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection
