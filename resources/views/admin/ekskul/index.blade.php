@extends('layouts.admin')

@section('title', 'Manajemen Ekskul')

@section('topbar-actions')
<a href="{{ route('admin.ekskul.create') }}" class="btn-generate">
    <i class="bi bi-plus-lg"></i> Tambah Ekskul
</a>
@endsection

@section('content')

{{-- Alert --}}
@if(session('error'))
    <div class="flash flash-err mb-3"><i class="bi bi-x-circle-fill"></i> {{ session('error') }}</div>
@endif

{{-- Tabel Ekskul --}}
<div class="section-card">
    <div class="card-head">
        <h2><i class="bi bi-award-fill"></i> Daftar Ekskul</h2>
        <span style="font-size:12px;color:#6c757d;">Total: {{ count($ekskul) }} ekskul</span>
    </div>

    <table class="data-table">
        <thead>
            <tr>
                <th style="width:40px;">No</th>
                <th>Nama Ekskul</th>
                <th>Biaya/Bulan</th>
                <th>Jadwal</th>
                <th>Pelatih</th>
                <th>Status</th>
                <th>Aksi</th>
            </tr>
        </thead>
        <tbody>
            @forelse($ekskul as $i => $item)
            <tr>
                <td style="text-align:center;color:#6c757d;">{{ $i + 1 }}</td>
                <td>
                    <div style="font-weight:600;">{{ $item->nama_ekskul }}</div>
                    @if(isset($item->description) && $item->description)
                        <div style="font-size:11px;color:#6c757d;">{{ Str::limit($item->description, 50) }}</div>
                    @endif
                </td>
                <td>
                    <span style="font-weight:700;color:#1e7e34;">
                        Rp {{ number_format($item->biaya, 0, ',', '.') }}
                    </span>
                </td>
                <td style="font-size:13px;">{{ $item->jadwal ?? '-' }}</td>
                <td style="font-size:13px;">{{ $item->pelatih ?? '-' }}</td>
                <td>
                    <span class="pill pill-lunas">Aktif</span>
                </td>
                <td>
                    <div style="display:flex;gap:6px;">
                        <a href="{{ route('admin.ekskul.edit', $item) }}"
                           style="width:30px;height:30px;border:1px solid #dee2e6;border-radius:7px;display:flex;align-items:center;justify-content:center;color:#856404;text-decoration:none;font-size:13px;"
                           title="Edit">
                            <i class="bi bi-pencil"></i>
                        </a>
                        <form action="{{ route('admin.ekskul.destroy', $item) }}" method="POST">
                            @csrf @method('DELETE')
                            <button type="submit"
                                style="width:30px;height:30px;border:1px solid #dee2e6;border-radius:7px;display:flex;align-items:center;justify-content:center;color:#842029;background:none;cursor:pointer;font-size:13px;"
                                title="Hapus"
                                onclick="return confirm('Hapus ekskul {{ $item->nama_ekskul }}?')">
                                <i class="bi bi-trash"></i>
                            </button>
                        </form>
                    </div>
                </td>
            </tr>
            @empty
            <tr>
                <td colspan="7" style="text-align:center;padding:40px;color:#6c757d;">
                    <i class="bi bi-award" style="font-size:32px;display:block;margin-bottom:8px;opacity:.4;"></i>
                    Belum ada ekskul.
                    <a href="{{ route('admin.ekskul.create') }}" style="color:#1a6fc4;">Tambah sekarang</a>
                </td>
            </tr>
            @endforelse
        </tbody>
    </table>
</div>

@endsection
