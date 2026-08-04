@extends('layouts.admin')
@section('title', 'Import CSV Gaji')
@section('content')
<div style="max-width:600px;">
    <div style="display:flex;align-items:center;gap:12px;margin-bottom:22px;">
        <a href="{{ route('admin.gaji.index') }}"
           style="width:34px;height:34px;border:1px solid rgba(0,0,0,0.08);border-radius:8px;display:flex;align-items:center;justify-content:center;color:#6c757d;text-decoration:none;">
            <i class="bi bi-arrow-left"></i>
        </a>
        <div>
            <h4 style="font-weight:700;margin:0;">Import CSV Gaji</h4>
            <p style="font-size:12px;color:#6c757d;margin:0;">Upload file CSV dari Excel untuk import data gaji</p>
        </div>
    </div>

    {{-- Panduan --}}
    <div style="background:#fff3cd;border:1px solid #ffc107;border-radius:10px;padding:14px 16px;margin-bottom:20px;font-size:13px;">
        <div style="font-weight:700;margin-bottom:8px;color:#856404;"><i class="bi bi-info-circle"></i> Cara Export CSV dari Excel:</div>
        <ol style="margin:0;padding-left:18px;color:#856404;line-height:1.8;">
            <li>Buka file Excel gaji</li>
            <li>Pilih sheet yang ingin diimport (TKIT / SDIT KOPAJA / SDIT ZUAMA / SMPIT)</li>
            <li>Klik <strong>File → Save As → CSV UTF-8 (Comma delimited)</strong></li>
            <li>Upload file CSV di form ini</li>
            <li>Ulangi untuk setiap unit/sheet</li>
        </ol>
    </div>

    <div class="section-card">
        <div class="card-head">
            <h2><i class="bi bi-upload"></i> Form Import</h2>
        </div>
        <div class="card-body-p">
            <form action="{{ route('admin.gaji.import.csv') }}" method="POST" enctype="multipart/form-data">
                @csrf

                <div style="display:grid;grid-template-columns:1fr 1fr;gap:16px;margin-bottom:16px;">
                    <div>
                        <label class="form-label">Bulan <span style="color:#dc3545;">*</span></label>
                        <select name="bulan" class="form-input">
                            @foreach($bulanList as $num => $nama)
                            <option value="{{ $num }}" {{ now()->month == $num ? 'selected' : '' }}>{{ $nama }}</option>
                            @endforeach
                        </select>
                        @error('bulan')<div style="color:#dc3545;font-size:11px;margin-top:4px;">{{ $message }}</div>@enderror
                    </div>
                    <div>
                        <label class="form-label">Tahun <span style="color:#dc3545;">*</span></label>
                        <select name="tahun" class="form-input">
                            @for($y = now()->year; $y >= now()->year - 3; $y--)
                            <option value="{{ $y }}" {{ now()->year == $y ? 'selected' : '' }}>{{ $y }}</option>
                            @endfor
                        </select>
                        @error('tahun')<div style="color:#dc3545;font-size:11px;margin-top:4px;">{{ $message }}</div>@enderror
                    </div>
                </div>

                <div style="margin-bottom:16px;">
                    <label class="form-label">Unit <span style="color:#dc3545;">*</span></label>
                    <select name="unit" class="form-input">
                        <option value="">-- Pilih Unit --</option>
                        <option value="TKIT">TKIT</option>
                        <option value="SDIT KOPAJA">SDIT KOPAJA</option>
                        <option value="SDIT ZUAMA">SDIT ZUAMA</option>
                        <option value="SMPIT">SMPIT</option>
                    </select>
                    @error('unit')<div style="color:#dc3545;font-size:11px;margin-top:4px;">{{ $message }}</div>@enderror
                </div>

                <div style="margin-bottom:16px;">
                    <label class="form-label">File CSV <span style="color:#dc3545;">*</span></label>
                    <input type="file" name="file_csv" accept=".csv,.txt" class="form-input">
                    <div style="font-size:11px;color:#6c757d;margin-top:4px;">Format CSV, maksimal 2MB</div>
                    @error('file_csv')<div style="color:#dc3545;font-size:11px;margin-top:4px;">{{ $message }}</div>@enderror
                </div>

                <div style="background:#e8f5ee;border-radius:8px;padding:12px 14px;margin-bottom:16px;font-size:12px;color:#1a6b3a;display:flex;gap:8px;">
                    <i class="bi bi-info-circle-fill" style="flex-shrink:0;margin-top:1px;"></i>
                    <div>Setelah import berhasil, data gaji akan otomatis tercatat sebagai <strong>Pengeluaran</strong> dengan kategori <strong>Gaji</strong>.</div>
                </div>

                <div style="display:flex;gap:10px;justify-content:flex-end;padding-top:16px;border-top:1px solid rgba(0,0,0,0.06);">
                    <a href="{{ route('admin.gaji.index') }}"
                       style="padding:8px 20px;border:1px solid #dee2e6;border-radius:8px;font-size:13px;color:#6c757d;text-decoration:none;font-weight:600;">
                        Batal
                    </a>
                    <button type="submit" class="btn-generate">
                        <i class="bi bi-upload"></i> Import Sekarang
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection
