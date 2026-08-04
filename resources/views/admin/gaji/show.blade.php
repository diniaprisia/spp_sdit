@extends('layouts.admin')
@section('title', 'Detail Slip Gaji')
@section('content')
<div style="max-width:700px;">

    {{-- Header --}}
    <div style="display:flex;align-items:center;gap:12px;margin-bottom:22px;">
        <a href="{{ route('admin.gaji.index') }}"
           style="width:34px;height:34px;border:1px solid rgba(0,0,0,0.08);border-radius:8px;display:flex;align-items:center;justify-content:center;color:#6c757d;text-decoration:none;">
            <i class="bi bi-arrow-left"></i>
        </a>
        <div style="flex:1;">
            <h4 style="font-weight:700;margin:0;">Detail Slip Gaji</h4>
            <p style="font-size:12px;color:#6c757d;margin:0;">{{ $gaji->nama_pegawai }} — {{ $bulanList[$gaji->bulan] }} {{ $gaji->tahun }}</p>
        </div>
        <a href="{{ route('admin.gaji.edit', $gaji) }}" class="btn-generate">
            <i class="bi bi-pencil"></i> Edit
        </a>
    </div>

    {{-- Info Pegawai --}}
    <div class="section-card" style="margin-bottom:20px;">
        <div class="card-head">
            <h2><i class="bi bi-person-badge"></i> Info Pegawai</h2>
        </div>
        <div class="card-body-p">
            <div style="display:grid;grid-template-columns:1fr 1fr;gap:16px;">
                <div>
                    <div style="font-size:11px;color:#6c757d;margin-bottom:2px;">Nama Pegawai</div>
                    <div style="font-weight:700;">{{ $gaji->nama_pegawai }}</div>
                </div>
                <div>
                    <div style="font-size:11px;color:#6c757d;margin-bottom:2px;">Jabatan</div>
                    <div style="font-weight:600;">{{ $gaji->jabatan ?? '-' }}</div>
                </div>
                <div>
                    <div style="font-size:11px;color:#6c757d;margin-bottom:2px;">Unit</div>
                    <div>
                        <span style="padding:3px 10px;border-radius:99px;font-size:12px;font-weight:700;
                            background:{{ $gaji->unit=='TKIT' ? '#fce8ff' : ($gaji->unit=='SMPIT' ? '#e8f5ee' : '#e8f1fb') }};
                            color:{{ $gaji->unit=='TKIT' ? '#6b21a8' : ($gaji->unit=='SMPIT' ? '#1a6b3a' : '#1a6fc4') }};">
                            {{ $gaji->unit }}
                        </span>
                    </div>
                </div>
                <div>
                    <div style="font-size:11px;color:#6c757d;margin-bottom:2px;">No Rekening</div>
                    <div style="font-family:monospace;font-weight:600;">{{ $gaji->no_rekening ?? '-' }}</div>
                </div>
                <div>
                    <div style="font-size:11px;color:#6c757d;margin-bottom:2px;">Periode</div>
                    <div style="font-weight:600;">{{ $bulanList[$gaji->bulan] }} {{ $gaji->tahun }}</div>
                </div>
            </div>
        </div>
    </div>

    {{-- Komponen Gaji --}}
    <div class="section-card" style="margin-bottom:20px;">
        <div class="card-head">
            <h2><i class="bi bi-list-ul"></i> Komponen Gaji</h2>
        </div>
        <table class="data-table">
            <thead>
                <tr>
                    <th>Komponen</th>
                    <th style="text-align:right;">Nominal</th>
                </tr>
            </thead>
            <tbody>
                <tr>
                    <td style="font-weight:600;">Gaji Pokok</td>
                    <td style="text-align:right;font-weight:600;">Rp {{ number_format($gaji->gaji_pokok,0,',','.') }}</td>
                </tr>
                @foreach($gaji->details as $d)
                <tr>
                    <td>{{ $d->nama_komponen }}</td>
                    <td style="text-align:right;font-weight:600;">Rp {{ number_format($d->nominal,0,',','.') }}</td>
                </tr>
                @endforeach
            </tbody>
        </table>
    </div>

    {{-- Ringkasan --}}
    <div class="section-card">
        <div class="card-body-p">
            <div style="display:flex;justify-content:space-between;padding:10px 0;border-bottom:1px solid #f0f2f5;">
                <span style="font-size:13px;color:#6c757d;">Gaji Kotor</span>
                <span style="font-weight:700;">Rp {{ number_format($gaji->total_pendapatan,0,',','.') }}</span>
            </div>
            <div style="display:flex;justify-content:space-between;padding:10px 0;border-bottom:1px solid #f0f2f5;">
                <span style="font-size:13px;color:#842029;">Total Potongan</span>
                <span style="font-weight:700;color:#842029;">- Rp {{ number_format($gaji->total_potongan,0,',','.') }}</span>
            </div>
            <div style="display:flex;justify-content:space-between;padding:14px 0;">
                <span style="font-size:15px;font-weight:800;color:#1a6b3a;">Gaji Bersih</span>
                <span style="font-size:18px;font-weight:800;color:#1a6b3a;">Rp {{ number_format($gaji->gaji_bersih,0,',','.') }}</span>
            </div>
        </div>
    </div>

</div>
@endsection
