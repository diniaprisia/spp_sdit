@extends('layouts.admin')
@section('title', 'Detail Guru')
@section('content')
<div style="max-width:640px;">
    <div style="display:flex;align-items:center;gap:12px;margin-bottom:22px;">
        <a href="{{ route('admin.guru.index') }}"
           style="width:34px;height:34px;border:1px solid rgba(0,0,0,0.08);border-radius:8px;display:flex;align-items:center;justify-content:center;color:#6c757d;text-decoration:none;">
            <i class="bi bi-arrow-left"></i>
        </a>
        <div style="flex:1;">
            <h4 style="font-weight:700;margin:0;">Detail Guru</h4>
            <p style="font-size:12px;color:#6c757d;margin:0;">{{ $guru->nama }}</p>
        </div>
        <a href="{{ route('admin.guru.edit', $guru) }}" class="btn-generate">
            <i class="bi bi-pencil"></i> Edit
        </a>
    </div>

    <div class="section-card">
        <div class="card-head">
            <h2><i class="bi bi-person-badge"></i> Data Guru / Karyawan</h2>
            <span class="pill {{ $guru->status=='aktif' ? 'pill-lunas' : 'pill-tlmbat' }}">
                {{ $guru->status == 'aktif' ? 'Aktif' : 'Nonaktif' }}
            </span>
        </div>
        <div class="card-body-p">
            <div style="display:grid;grid-template-columns:1fr 1fr;gap:20px;">
                <div>
                    <div style="font-size:11px;color:#6c757d;margin-bottom:3px;text-transform:uppercase;font-weight:600;">Nama Lengkap</div>
                    <div style="font-weight:700;font-size:15px;">{{ $guru->nama }}</div>
                </div>
                <div>
                    <div style="font-size:11px;color:#6c757d;margin-bottom:3px;text-transform:uppercase;font-weight:600;">NIP</div>
                    <div style="font-weight:600;font-family:monospace;">{{ $guru->nip ?? '-' }}</div>
                </div>
                <div>
                    <div style="font-size:11px;color:#6c757d;margin-bottom:3px;text-transform:uppercase;font-weight:600;">Jabatan</div>
                    <div style="font-weight:600;">{{ $guru->jabatan }}</div>
                </div>
                <div>
                    <div style="font-size:11px;color:#6c757d;margin-bottom:3px;text-transform:uppercase;font-weight:600;">Unit</div>
                    <div>
                        <span style="padding:3px 10px;border-radius:99px;font-size:12px;font-weight:700;
                            background:{{ $guru->unit=='TKIT' ? '#fce8ff' : ($guru->unit=='SMPIT' ? '#e8f5ee' : ($guru->unit=='SDIT' ? '#e8f1fb' : '#f0f2f5')) }};
                            color:{{ $guru->unit=='TKIT' ? '#6b21a8' : ($guru->unit=='SMPIT' ? '#1a6b3a' : ($guru->unit=='SDIT' ? '#1a6fc4' : '#374151')) }};">
                            {{ $guru->unit }}
                        </span>
                    </div>
                </div>
                <div>
                    <div style="font-size:11px;color:#6c757d;margin-bottom:3px;text-transform:uppercase;font-weight:600;">Jenis Kelamin</div>
                    <div style="font-weight:600;">{{ $guru->jenis_kelamin == 'L' ? 'Laki-laki' : 'Perempuan' }}</div>
                </div>
                <div>
                    <div style="font-size:11px;color:#6c757d;margin-bottom:3px;text-transform:uppercase;font-weight:600;">No HP</div>
                    <div style="font-weight:600;">{{ $guru->no_hp ?? '-' }}</div>
                </div>
                <div>
                    <div style="font-size:11px;color:#6c757d;margin-bottom:3px;text-transform:uppercase;font-weight:600;">Pendidikan Terakhir</div>
                    <div style="font-weight:600;">{{ $guru->pendidikan_terakhir ?? '-' }}</div>
                </div>
                <div>
                    <div style="font-size:11px;color:#6c757d;margin-bottom:3px;text-transform:uppercase;font-weight:600;">Tanggal Masuk</div>
                    <div style="font-weight:600;">{{ $guru->tanggal_masuk ? $guru->tanggal_masuk->format('d/m/Y') : '-' }}</div>
                </div>
                <div style="grid-column:span 2;">
                    <div style="font-size:11px;color:#6c757d;margin-bottom:3px;text-transform:uppercase;font-weight:600;">Alamat</div>
                    <div style="font-weight:600;">{{ $guru->alamat ?? '-' }}</div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
