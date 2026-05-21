@extends('layouts.admin')

@section('title', 'Tambah Ekskul')

@section('content')
<div style="max-width:620px;">

    <div style="display:flex;align-items:center;gap:12px;margin-bottom:22px;">
        <a href="{{ route('admin.ekskul.index') }}"
           style="width:34px;height:34px;border:1px solid rgba(0,0,0,0.08);border-radius:8px;display:flex;align-items:center;justify-content:center;color:#6c757d;text-decoration:none;">
            <i class="bi bi-arrow-left"></i>
        </a>
        <div>
            <h4 style="font-weight:700;margin:0;">Tambah Ekskul Baru</h4>
            <p style="font-size:12px;color:#6c757d;margin:0;">Perguruan Islam Juara Padang Panjang</p>
        </div>
    </div>

    <div class="section-card">
        <div class="card-head">
            <h2><i class="bi bi-award-fill"></i> Data Ekskul</h2>
        </div>
        <div class="card-body-p">
            <form action="{{ route('admin.ekskul.store') }}" method="POST">
                @csrf

                <div style="display:grid;grid-template-columns:1fr 1fr;gap:16px;">

                    {{-- Nama Ekskul --}}
                    <div style="grid-column:span 2;">
                        <label style="font-size:13px;font-weight:600;display:block;margin-bottom:5px;">
                            Nama Ekskul <span style="color:#dc3545;">*</span>
                        </label>
                        <input type="text" name="nama_ekskul" value="{{ old('nama_ekskul') }}"
                            style="width:100%;border:1px solid {{ $errors->has('nama_ekskul') ? '#dc3545' : '#dee2e6' }};border-radius:8px;padding:8px 12px;font-size:13px;outline:none;"
                            placeholder="contoh: Pramuka, Futsal, Tahfidz, Robotik...">
                        @error('nama_ekskul')<div style="color:#dc3545;font-size:11px;margin-top:4px;">{{ $message }}</div>@enderror
                    </div>

                    {{-- Biaya --}}
                    <div>
                        <label style="font-size:13px;font-weight:600;display:block;margin-bottom:5px;">
                            Biaya Per Bulan (Rp) <span style="color:#dc3545;">*</span>
                        </label>
                        <div style="position:relative;">
                            <span style="position:absolute;left:12px;top:50%;transform:translateY(-50%);font-size:13px;color:#6c757d;font-weight:600;">Rp</span>
                            <input type="number" name="biaya" value="{{ old('biaya', 0) }}" min="0" step="1000"
                                style="width:100%;border:1px solid {{ $errors->has('biaya') ? '#dc3545' : '#dee2e6' }};border-radius:8px;padding:8px 12px 8px 36px;font-size:13px;outline:none;"
                                placeholder="50000">
                        </div>
                        @error('biaya')<div style="color:#dc3545;font-size:11px;margin-top:4px;">{{ $message }}</div>@enderror
                        <div style="font-size:11px;color:#6c757d;margin-top:3px;">Isi 0 jika gratis</div>
                    </div>

                    {{-- Jadwal --}}
                    <div>
                        <label style="font-size:13px;font-weight:600;display:block;margin-bottom:5px;">Jadwal Latihan</label>
                        <input type="text" name="jadwal" value="{{ old('jadwal') }}"
                            style="width:100%;border:1px solid #dee2e6;border-radius:8px;padding:8px 12px;font-size:13px;outline:none;"
                            placeholder="contoh: Jumat, 14:00 - 16:00">
                    </div>

                    {{-- Pelatih --}}
                    <div style="grid-column:span 2;">
                        <label style="font-size:13px;font-weight:600;display:block;margin-bottom:5px;">Nama Pelatih / Pembina</label>
                        <input type="text" name="pelatih" value="{{ old('pelatih') }}"
                            style="width:100%;border:1px solid #dee2e6;border-radius:8px;padding:8px 12px;font-size:13px;outline:none;"
                            placeholder="contoh: Ustadz Ahmad">
                    </div>

                </div>

                {{-- Info --}}
                <div style="background:#e8f1fb;border-radius:8px;padding:12px 14px;margin-top:16px;font-size:12px;color:#1a3a5c;display:flex;gap:8px;align-items:flex-start;">
                    <i class="bi bi-info-circle-fill" style="margin-top:1px;flex-shrink:0;"></i>
                    <div>Setelah ekskul ditambahkan, kamu bisa mendaftarkan siswa dan generate tagihan bulanan dari halaman daftar ekskul.</div>
                </div>

                <div style="display:flex;gap:10px;justify-content:flex-end;margin-top:20px;padding-top:16px;border-top:1px solid rgba(0,0,0,0.06);">
                    <a href="{{ route('admin.ekskul.index') }}"
                       style="padding:8px 20px;border:1px solid #dee2e6;border-radius:8px;font-size:13px;color:#6c757d;text-decoration:none;font-weight:600;">
                        Batal
                    </a>
                    <button type="submit" class="btn-generate">
                        <i class="bi bi-check-lg"></i> Simpan Ekskul
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection
