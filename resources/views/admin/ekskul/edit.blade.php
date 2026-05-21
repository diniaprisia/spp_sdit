@extends('layouts.admin')

@section('title', 'Edit Ekskul')

@section('content')
<div style="max-width:620px;">

    <div style="display:flex;align-items:center;gap:12px;margin-bottom:22px;">
        <a href="{{ route('admin.ekskul.index') }}"
           style="width:34px;height:34px;border:1px solid rgba(0,0,0,0.08);border-radius:8px;display:flex;align-items:center;justify-content:center;color:#6c757d;text-decoration:none;">
            <i class="bi bi-arrow-left"></i>
        </a>
        <div>
            <h4 style="font-weight:700;margin:0;">Edit Ekskul</h4>
            <p style="font-size:12px;color:#6c757d;margin:0;">{{ $ekskul->nama_ekskul }}</p>
        </div>
    </div>

    <div class="section-card">
        <div class="card-head">
            <h2><i class="bi bi-pencil-fill"></i> Ubah Data Ekskul</h2>
        </div>
        <div class="card-body-p">
            <form action="{{ route('admin.ekskul.update', $ekskul) }}" method="POST">
                @csrf @method('PUT')

                <div style="display:grid;grid-template-columns:1fr 1fr;gap:16px;">

                    <div style="grid-column:span 2;">
                        <label style="font-size:13px;font-weight:600;display:block;margin-bottom:5px;">
                            Nama Ekskul <span style="color:#dc3545;">*</span>
                        </label>
                        <input type="text" name="nama_ekskul" value="{{ old('nama_ekskul', $ekskul->nama_ekskul) }}"
                            style="width:100%;border:1px solid #dee2e6;border-radius:8px;padding:8px 12px;font-size:13px;outline:none;">
                        @error('nama_ekskul')<div style="color:#dc3545;font-size:11px;margin-top:4px;">{{ $message }}</div>@enderror
                    </div>

                    <div>
                        <label style="font-size:13px;font-weight:600;display:block;margin-bottom:5px;">
                            Biaya Per Bulan (Rp) <span style="color:#dc3545;">*</span>
                        </label>
                        <div style="position:relative;">
                            <span style="position:absolute;left:12px;top:50%;transform:translateY(-50%);font-size:13px;color:#6c757d;font-weight:600;">Rp</span>
                            <input type="number" name="biaya" value="{{ old('biaya', $ekskul->biaya) }}" min="0" step="1000"
                                style="width:100%;border:1px solid #dee2e6;border-radius:8px;padding:8px 12px 8px 36px;font-size:13px;outline:none;">
                        </div>
                        @error('biaya')<div style="color:#dc3545;font-size:11px;margin-top:4px;">{{ $message }}</div>@enderror
                    </div>

                    <div>
                        <label style="font-size:13px;font-weight:600;display:block;margin-bottom:5px;">Jadwal Latihan</label>
                        <input type="text" name="jadwal" value="{{ old('jadwal', $ekskul->jadwal ?? '') }}"
                            style="width:100%;border:1px solid #dee2e6;border-radius:8px;padding:8px 12px;font-size:13px;outline:none;"
                            placeholder="contoh: Jumat, 14:00 - 16:00">
                    </div>

                    <div style="grid-column:span 2;">
                        <label style="font-size:13px;font-weight:600;display:block;margin-bottom:5px;">Nama Pelatih / Pembina</label>
                        <input type="text" name="pelatih" value="{{ old('pelatih', $ekskul->pelatih ?? '') }}"
                            style="width:100%;border:1px solid #dee2e6;border-radius:8px;padding:8px 12px;font-size:13px;outline:none;">
                    </div>

                </div>

                <div style="display:flex;gap:10px;justify-content:flex-end;margin-top:20px;padding-top:16px;border-top:1px solid rgba(0,0,0,0.06);">
                    <a href="{{ route('admin.ekskul.index') }}"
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
@endsection
