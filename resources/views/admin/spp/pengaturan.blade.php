@extends('layouts.admin')
@section('title', 'Pengaturan Biaya SPP')
@section('content')

<div class="section-card">
    <div class="card-head">
        <h2><i class="bi bi-gear-fill"></i> Pengaturan Biaya SPP & Rekening Bank</h2>
    </div>

    <div class="card-body-p">

        @if(session('success'))
        <div style="background:#d1e7dd;border:1px solid #badbcc;border-radius:8px;padding:12px 16px;margin-bottom:16px;color:#0f5132;font-size:13px;display:flex;align-items:center;gap:8px;">
            <i class="bi bi-check-circle-fill"></i> {{ session('success') }}
        </div>
        @endif

        <form action="{{ route('admin.spp.pengaturan.update') }}" method="POST">
            @csrf
            @method('PUT')

            {{-- BIAYA SPP PER JENJANG --}}
            <div style="margin-bottom:28px;">
                <div style="font-weight:700;font-size:14px;color:#1a6b3a;margin-bottom:12px;padding-bottom:8px;border-bottom:2px solid #e8f5ee;">
                    <i class="bi bi-cash-stack"></i> Biaya SPP Per Jenjang
                </div>

                <div style="display:grid;grid-template-columns:repeat(auto-fit,minmax(200px,1fr));gap:12px;">

                    {{-- TKIT --}}
                    <div>
                        <label style="font-size:12px;font-weight:600;color:#374151;display:block;margin-bottom:4px;">
                            Biaya SPP TKIT <span style="color:#dc3545;">*</span>
                        </label>
                        <div style="position:relative;">
                            <span style="position:absolute;left:10px;top:50%;transform:translateY(-50%);font-size:13px;color:#6c757d;">Rp</span>
                            <input type="number" name="spp_tkit" min="0" step="1000"
                                value="{{ old('spp_tkit', $settings['spp_tkit']->value ?? '') }}"
                                style="width:100%;padding:8px 10px 8px 30px;border:1px solid #dee2e6;border-radius:8px;font-size:13px;box-sizing:border-box;"
                                placeholder="0">
                        </div>
                        @error('spp_tkit')<div style="color:#dc3545;font-size:11px;margin-top:3px;">{{ $message }}</div>@enderror
                    </div>

                    {{-- SDIT --}}
                    <div>
                        <label style="font-size:12px;font-weight:600;color:#374151;display:block;margin-bottom:4px;">
                            Biaya SPP SDIT <span style="color:#dc3545;">*</span>
                        </label>
                        <div style="position:relative;">
                            <span style="position:absolute;left:10px;top:50%;transform:translateY(-50%);font-size:13px;color:#6c757d;">Rp</span>
                            <input type="number" name="spp_sdit" min="0" step="1000"
                                value="{{ old('spp_sdit', $settings['spp_sdit']->value ?? '') }}"
                                style="width:100%;padding:8px 10px 8px 30px;border:1px solid #dee2e6;border-radius:8px;font-size:13px;box-sizing:border-box;"
                                placeholder="0">
                        </div>
                        @error('spp_sdit')<div style="color:#dc3545;font-size:11px;margin-top:3px;">{{ $message }}</div>@enderror
                    </div>

                    {{-- SMPIT --}}
                    <div>
                        <label style="font-size:12px;font-weight:600;color:#374151;display:block;margin-bottom:4px;">
                            Biaya SPP SMPIT <span style="color:#dc3545;">*</span>
                        </label>
                        <div style="position:relative;">
                            <span style="position:absolute;left:10px;top:50%;transform:translateY(-50%);font-size:13px;color:#6c757d;">Rp</span>
                            <input type="number" name="spp_smpit" min="0" step="1000"
                                value="{{ old('spp_smpit', $settings['spp_smpit']->value ?? '') }}"
                                style="width:100%;padding:8px 10px 8px 30px;border:1px solid #dee2e6;border-radius:8px;font-size:13px;box-sizing:border-box;"
                                placeholder="0">
                        </div>
                        @error('spp_smpit')<div style="color:#dc3545;font-size:11px;margin-top:3px;">{{ $message }}</div>@enderror
                    </div>

                </div>
            </div>

            {{-- REKENING BANK --}}
            <div style="margin-bottom:28px;">
                <div style="font-weight:700;font-size:14px;color:#1a6b3a;margin-bottom:12px;padding-bottom:8px;border-bottom:2px solid #e8f5ee;">
                    <i class="bi bi-bank"></i> Nomor Rekening Tujuan Transfer
                </div>

                <div style="display:flex;flex-direction:column;gap:12px;">

                    {{-- BNI --}}
                    <div style="display:grid;grid-template-columns:120px 1fr;align-items:center;gap:12px;">
                        <label style="font-size:12px;font-weight:600;color:#374151;">
                            Bank BNI
                        </label>
                        <input type="text" name="bank_bni"
                            value="{{ old('bank_bni', $settings['bank_bni']->value ?? '') }}"
                            style="padding:8px 12px;border:1px solid #dee2e6;border-radius:8px;font-size:13px;font-family:monospace;"
                            placeholder="Nomor rekening BNI">
                        @error('bank_bni')<div style="color:#dc3545;font-size:11px;grid-column:2;">{{ $message }}</div>@enderror
                    </div>

                    {{-- BRI --}}
                    <div style="display:grid;grid-template-columns:120px 1fr;align-items:center;gap:12px;">
                        <label style="font-size:12px;font-weight:600;color:#374151;">
                            Bank BRI
                        </label>
                        <input type="text" name="bank_bri"
                            value="{{ old('bank_bri', $settings['bank_bri']->value ?? '') }}"
                            style="padding:8px 12px;border:1px solid #dee2e6;border-radius:8px;font-size:13px;font-family:monospace;"
                            placeholder="Nomor rekening BRI">
                        @error('bank_bri')<div style="color:#dc3545;font-size:11px;grid-column:2;">{{ $message }}</div>@enderror
                    </div>

                    {{-- Mandiri --}}
                    <div style="display:grid;grid-template-columns:120px 1fr;align-items:center;gap:12px;">
                        <label style="font-size:12px;font-weight:600;color:#374151;">
                            Bank Mandiri
                        </label>
                        <input type="text" name="bank_mandiri"
                            value="{{ old('bank_mandiri', $settings['bank_mandiri']->value ?? '') }}"
                            style="padding:8px 12px;border:1px solid #dee2e6;border-radius:8px;font-size:13px;font-family:monospace;"
                            placeholder="Nomor rekening Mandiri">
                        @error('bank_mandiri')<div style="color:#dc3545;font-size:11px;grid-column:2;">{{ $message }}</div>@enderror
                    </div>

                </div>
            </div>

            {{-- INFO --}}
            <div style="background:#fff3cd;border-radius:8px;padding:12px 14px;margin-bottom:20px;font-size:12px;color:#856404;display:flex;gap:8px;">
                <i class="bi bi-exclamation-triangle-fill" style="margin-top:1px;flex-shrink:0;"></i>
                <div>Perubahan biaya SPP hanya berlaku untuk tagihan yang di-generate setelah perubahan ini disimpan. Tagihan yang sudah ada tidak akan berubah.</div>
            </div>

            {{-- TOMBOL --}}
            <div style="display:flex;gap:10px;justify-content:flex-end;padding-top:16px;border-top:1px solid rgba(0,0,0,0.06);">
                <a href="{{ route('admin.spp.index') }}"
                   style="padding:8px 20px;border:1px solid #dee2e6;border-radius:8px;font-size:13px;color:#6c757d;text-decoration:none;font-weight:600;">
                    Batal
                </a>
                <button type="submit"
                    style="padding:8px 24px;background:#1a6b3a;color:#fff;border:none;border-radius:8px;font-size:13px;font-weight:600;cursor:pointer;">
                    <i class="bi bi-save-fill"></i> Simpan Pengaturan
                </button>
            </div>

        </form>
    </div>
</div>

@endsection
