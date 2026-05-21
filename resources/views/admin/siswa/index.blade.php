@extends('layouts.admin')

@section('title', 'Data Siswa')

@section('topbar-actions')
<a href="{{ route('admin.siswa.create') }}" class="btn-generate">
    <i class="bi bi-plus-lg"></i> Tambah Siswa
</a>
@endsection

@section('content')

{{-- Kartu Jenjang --}}
<div class="jenjang-grid" style="display:grid;grid-template-columns:repeat(3,1fr);gap:16px;margin-bottom:22px;">
    <div class="jenjang-card" style="background:#fff;border-radius:12px;padding:18px 20px;border:1px solid rgba(0,0,0,0.08);display:flex;align-items:center;gap:14px;transition:transform .18s,box-shadow .18s;">
        <div class="jenjang-badge jenjang-tkit" style="width:48px;height:48px;border-radius:12px;display:flex;align-items:center;justify-content:center;font-size:13px;font-weight:800;background:#fce8ff;color:#6b21a8;">TK</div>
        <div>
            <div style="font-size:12px;color:#6c757d;">TKIT Juara</div>
            <div style="font-size:24px;font-weight:800;">{{ $totalTkit }}</div>
            <div style="font-size:11px;color:#6c757d;">siswa aktif</div>
        </div>
    </div>
    <div class="jenjang-card" style="background:#fff;border-radius:12px;padding:18px 20px;border:1px solid rgba(0,0,0,0.08);display:flex;align-items:center;gap:14px;">
        <div class="jenjang-badge jenjang-sdit" style="width:48px;height:48px;border-radius:12px;display:flex;align-items:center;justify-content:center;font-size:13px;font-weight:800;background:#e8f1fb;color:#1a6fc4;">SD</div>
        <div>
            <div style="font-size:12px;color:#6c757d;">SDIT Juara</div>
            <div style="font-size:24px;font-weight:800;">{{ $totalSdit }}</div>
            <div style="font-size:11px;color:#6c757d;">siswa aktif</div>
        </div>
    </div>
    <div class="jenjang-card" style="background:#fff;border-radius:12px;padding:18px 20px;border:1px solid rgba(0,0,0,0.08);display:flex;align-items:center;gap:14px;">
        <div class="jenjang-badge jenjang-smpit" style="width:48px;height:48px;border-radius:12px;display:flex;align-items:center;justify-content:center;font-size:13px;font-weight:800;background:#d4edda;color:#1e7e34;">SMP</div>
        <div>
            <div style="font-size:12px;color:#6c757d;">SMPIT Juara</div>
            <div style="font-size:24px;font-weight:800;">{{ $totalSmpit }}</div>
            <div style="font-size:11px;color:#6c757d;">siswa aktif</div>
        </div>
    </div>
</div>

{{-- Tabel Siswa --}}
<div class="section-card">
    <div class="card-head">
        <h2><i class="bi bi-people-fill"></i> Daftar Siswa</h2>
        <span style="font-size:12px;color:#6c757d;">Total: {{ $siswa->total() }} siswa</span>
    </div>

    {{-- Filter & Search --}}
    <div style="padding:14px 20px;border-bottom:1px solid rgba(0,0,0,0.08);background:#f8f9fa;">
        <form method="GET" style="display:flex;gap:10px;flex-wrap:wrap;align-items:center;">
            <input type="text" name="search" value="{{ request('search') }}"
                placeholder="Cari nama atau NISN..."
                style="border:1px solid #dee2e6;border-radius:8px;padding:7px 12px;font-size:13px;width:220px;outline:none;">

            <select name="jenjang" style="border:1px solid #dee2e6;border-radius:8px;padding:7px 12px;font-size:13px;outline:none;">
                <option value="">Semua Jenjang</option>
                <option value="TKIT"  {{ request('jenjang') == 'TKIT'  ? 'selected' : '' }}>TKIT</option>
                <option value="SDIT"  {{ request('jenjang') == 'SDIT'  ? 'selected' : '' }}>SDIT</option>
                <option value="SMPIT" {{ request('jenjang') == 'SMPIT' ? 'selected' : '' }}>SMPIT</option>
            </select>

            <input type="text" name="kelas" value="{{ request('kelas') }}"
                placeholder="Kelas (misal: 1A)"
                style="border:1px solid #dee2e6;border-radius:8px;padding:7px 12px;font-size:13px;width:140px;outline:none;">

            <button type="submit" style="background:#1a3a5c;color:#fff;border:none;border-radius:8px;padding:7px 16px;font-size:13px;font-weight:600;cursor:pointer;">
                <i class="bi bi-search"></i> Cari
            </button>
            @if(request('search') || request('jenjang') || request('kelas'))
            <a href="{{ route('admin.siswa.index') }}" style="color:#6c757d;font-size:13px;text-decoration:none;">
                <i class="bi bi-x-circle"></i> Reset
            </a>
            @endif
        </form>
    </div>

    <table class="data-table">
        <thead>
            <tr>
                <th style="width:40px;">No</th>
                <th>NISN</th>
                <th>Nama Siswa</th>
                <th>Jenjang</th>
                <th>Kelas</th>
                <th>L/P</th>
                <th>No. HP Ortu</th>
                <th>Aksi</th>
            </tr>
        </thead>
        <tbody>
            @forelse($siswa as $i => $s)
            <tr>
                <td style="text-align:center;color:#6c757d;">{{ $siswa->firstItem() + $i }}</td>
                <td><code style="font-size:12px;">{{ $s->nisn }}</code></td>
                <td>
                    <div style="font-weight:600;">{{ $s->nama }}</div>
                    @if($s->nama_orang_tua)
                        <div style="font-size:11px;color:#6c757d;">Ortu: {{ $s->nama_orang_tua }}</div>
                    @endif
                </td>
                <td>
                    @if($s->jenjang == 'TKIT')
                        <span class="pill" style="background:#fce8ff;color:#6b21a8;">TKIT</span>
                    @elseif($s->jenjang == 'SDIT')
                        <span class="pill pill-spp">SDIT</span>
                    @else
                        <span class="pill pill-ekskul">SMPIT</span>
                    @endif
                </td>
                <td><strong>{{ $s->kelas }}</strong></td>
                <td>
                    @if($s->jenis_kelamin == 'L')
                        <span style="color:#1a6fc4;font-weight:600;"><i class="bi bi-gender-male"></i> L</span>
                    @else
                        <span style="color:#d4537e;font-weight:600;"><i class="bi bi-gender-female"></i> P</span>
                    @endif
                </td>
                <td style="font-size:13px;">{{ $s->no_hp_orang_tua ?? '-' }}</td>
                <td>
                    <div style="display:flex;gap:6px;">
                        <a href="{{ route('admin.siswa.edit', $s) }}"
                           style="width:30px;height:30px;border:1px solid #dee2e6;border-radius:7px;display:flex;align-items:center;justify-content:center;color:#856404;text-decoration:none;font-size:13px;"
                           title="Edit">
                            <i class="bi bi-pencil"></i>
                        </a>
                        <form action="{{ route('admin.siswa.destroy', $s) }}" method="POST" style="display:inline;">
                            @csrf @method('DELETE')
                            <button type="submit"
                                style="width:30px;height:30px;border:1px solid #dee2e6;border-radius:7px;display:flex;align-items:center;justify-content:center;color:#842029;background:none;cursor:pointer;font-size:13px;"
                                title="Hapus"
                                onclick="return confirm('Hapus siswa {{ $s->nama }}?')">
                                <i class="bi bi-trash"></i>
                            </button>
                        </form>
                    </div>
                </td>
            </tr>
            @empty
            <tr>
                <td colspan="8" style="text-align:center;padding:40px;color:#6c757d;">
                    <i class="bi bi-people" style="font-size:32px;display:block;margin-bottom:8px;opacity:.4;"></i>
                    Data siswa masih kosong.
                    <a href="{{ route('admin.siswa.create') }}" style="color:#1a6fc4;">Tambah sekarang</a>
                </td>
            </tr>
            @endforelse
        </tbody>
    </table>

    @if($siswa->hasPages())
    <div style="padding:14px 20px;border-top:1px solid rgba(0,0,0,0.06);">
        {{ $siswa->links() }}
    </div>
    @endif
</div>

@endsection
