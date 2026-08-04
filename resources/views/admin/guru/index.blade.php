@extends('layouts.admin')
@section('title', 'Data Guru & Karyawan')

@section('topbar-actions')
<a href="{{ route('admin.guru.create') }}" class="btn-generate">
    <i class="bi bi-plus-lg"></i> Tambah Guru
</a>
@endsection

@section('content')

<div class="metrics-grid" style="grid-template-columns:repeat(4,1fr);margin-bottom:22px;">
    <div class="metric-card c-blue">
        <div class="metric-icon c-blue"><i class="bi bi-people-fill"></i></div>
        <div class="metric-label">Total Guru Aktif</div>
        <div class="metric-value c-blue">{{ $totalAktif }}</div>
        <div class="metric-sub">Semua unit</div>
    </div>
    <div class="metric-card c-green">
        <div class="metric-icon c-green"><i class="bi bi-building"></i></div>
        <div class="metric-label">TKIT</div>
        <div class="metric-value c-green">{{ $totalTkit }}</div>
        <div class="metric-sub">Guru aktif</div>
    </div>
    <div class="metric-card c-amber">
        <div class="metric-icon c-amber"><i class="bi bi-building"></i></div>
        <div class="metric-label">SDIT</div>
        <div class="metric-value c-amber">{{ $totalSdit }}</div>
        <div class="metric-sub">Guru aktif</div>
    </div>
    <div class="metric-card c-red">
        <div class="metric-icon c-red"><i class="bi bi-building"></i></div>
        <div class="metric-label">SMPIT</div>
        <div class="metric-value c-red">{{ $totalSmpit }}</div>
        <div class="metric-sub">Guru aktif</div>
    </div>
</div>

<div class="section-card">
    <div class="card-head">
        <h2><i class="bi bi-person-badge"></i> Daftar Guru & Karyawan</h2>
        <span style="font-size:12px;color:#6c757d;">{{ $gurus->total() }} data</span>
    </div>

    <div style="padding:14px 20px;border-bottom:1px solid rgba(0,0,0,0.08);background:#f8f9fa;">
        <form method="GET" style="display:flex;gap:10px;flex-wrap:wrap;align-items:center;">
            <select name="unit" style="border:1px solid #dee2e6;border-radius:8px;padding:7px 12px;font-size:13px;">
                <option value="">Semua Unit</option>
                @foreach(['TKIT','SDIT','SMPIT','Umum'] as $u)
                <option value="{{ $u }}" {{ request('unit')==$u ? 'selected' : '' }}>{{ $u }}</option>
                @endforeach
            </select>
            <select name="status" style="border:1px solid #dee2e6;border-radius:8px;padding:7px 12px;font-size:13px;">
                <option value="">Semua Status</option>
                <option value="aktif"    {{ request('status')=='aktif'    ? 'selected' : '' }}>Aktif</option>
                <option value="nonaktif" {{ request('status')=='nonaktif' ? 'selected' : '' }}>Nonaktif</option>
            </select>
            <input type="text" name="search" value="{{ request('search') }}"
                placeholder="Cari nama / jabatan / NIP..."
                style="border:1px solid #dee2e6;border-radius:8px;padding:7px 12px;font-size:13px;width:220px;">
            <button type="submit" style="background:#1a6b3a;color:#fff;border:none;border-radius:8px;padding:7px 16px;font-size:13px;font-weight:600;cursor:pointer;">
                <i class="bi bi-search"></i> Cari
            </button>
            @if(request('search') || request('unit') || request('status'))
            <a href="{{ route('admin.guru.index') }}" style="color:#6c757d;font-size:13px;text-decoration:none;">
                <i class="bi bi-x-circle"></i> Reset
            </a>
            @endif
        </form>
    </div>

    <table class="data-table">
        <thead>
            <tr>
                <th>No</th>
                <th>Nama</th>
                <th>NIP</th>
                <th>Jabatan</th>
                <th>Unit</th>
                <th>Jenis Kelamin</th>
                <th>No HP</th>
                <th>Status</th>
                <th>Aksi</th>
            </tr>
        </thead>
        <tbody>
            @forelse($gurus as $i => $g)
            <tr>
                <td style="color:#6c757d;">{{ $gurus->firstItem() + $i }}</td>
                <td>
                    <a href="{{ route('admin.guru.show', $g) }}" style="font-weight:700;color:#212529;text-decoration:none;">
                        {{ $g->nama }}
                    </a>
                    @if($g->pendidikan_terakhir)
                    <div style="font-size:11px;color:#6c757d;">{{ $g->pendidikan_terakhir }}</div>
                    @endif
                </td>
                <td style="font-size:12px;font-family:monospace;">{{ $g->nip ?? '-' }}</td>
                <td style="font-size:13px;">{{ $g->jabatan }}</td>
                <td>
                    <span style="padding:3px 10px;border-radius:99px;font-size:11px;font-weight:700;
                        background:{{ $g->unit=='TKIT' ? '#fce8ff' : ($g->unit=='SDIT' ? '#e8f1fb' : ($g->unit=='SMPIT' ? '#e8f5ee' : '#f0f2f5')) }};
                        color:{{ $g->unit=='TKIT' ? '#6b21a8' : ($g->unit=='SDIT' ? '#1a6fc4' : ($g->unit=='SMPIT' ? '#1a6b3a' : '#374151')) }};">
                        {{ $g->unit }}
                    </span>
                </td>
                <td style="font-size:13px;">{{ $g->jenis_kelamin == 'L' ? 'Laki-laki' : 'Perempuan' }}</td>
                <td style="font-size:13px;">{{ $g->no_hp ?? '-' }}</td>
                <td>
                    @if($g->status == 'aktif')
                        <span class="pill pill-lunas">Aktif</span>
                    @else
                        <span class="pill pill-tlmbat">Nonaktif</span>
                    @endif
                </td>
                <td>
                    <div style="display:flex;gap:6px;">
                        <a href="{{ route('admin.guru.edit', $g) }}"
                           style="width:30px;height:30px;border:1px solid #dee2e6;border-radius:7px;display:flex;align-items:center;justify-content:center;color:#856404;text-decoration:none;font-size:13px;">
                            <i class="bi bi-pencil"></i>
                        </a>
                        <form action="{{ route('admin.guru.destroy', $g) }}" method="POST">
                            @csrf @method('DELETE')
                            <button type="submit"
                                style="width:30px;height:30px;border:1px solid #dee2e6;border-radius:7px;display:flex;align-items:center;justify-content:center;color:#842029;background:none;cursor:pointer;font-size:13px;"
                                onclick="return confirm('Hapus data guru {{ $g->nama }}?')">
                                <i class="bi bi-trash"></i>
                            </button>
                        </form>
                    </div>
                </td>
            </tr>
            @empty
            <tr>
                <td colspan="9" style="text-align:center;padding:40px;color:#6c757d;">
                    <i class="bi bi-person-badge" style="font-size:32px;display:block;margin-bottom:8px;opacity:.4;"></i>
                    Belum ada data guru.
                    <a href="{{ route('admin.guru.create') }}" style="color:#1a6b3a;">Tambah sekarang</a>
                </td>
            </tr>
            @endforelse
        </tbody>
    </table>

    @if($gurus->hasPages())
    <div style="padding:14px 20px;border-top:1px solid rgba(0,0,0,0.06);">
        {{ $gurus->links() }}
    </div>
    @endif
</div>
@endsection
