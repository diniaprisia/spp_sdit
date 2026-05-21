@extends('layouts.wali')

@section('title', 'Riwayat Pembayaran')

@section('content')

<div class="section-card">
    <div class="card-head">
        <h2><i class="bi bi-clock-history"></i> Riwayat Pembayaran</h2>
        <a href="{{ route('wali.bayar-spp') }}" class="btn-bayar">
            <i class="bi bi-plus-lg"></i> Bayar SPP
        </a>
    </div>

    <table class="data-table">
        <thead>
            <tr>
                <th>No</th>
                <th>Nama Siswa</th>
                <th>Kelas</th>
                <th>Bulan</th>
                <th>Jumlah</th>
                <th>Bukti</th>
                <th>Status</th>
                <th>Tanggal</th>
            </tr>
        </thead>
        <tbody>
            @forelse($riwayat as $i => $r)
            <tr>
                <td style="text-align:center;color:#6c757d;">{{ $i + 1 }}</td>
                <td><strong>{{ $r->nama_siswa }}</strong></td>
                <td>{{ $r->kelas }}</td>
                <td>{{ $r->bulan }}</td>
                <td style="font-weight:700;color:#1a6b3a;">Rp {{ number_format($r->jumlah_bayar, 0, ',', '.') }}</td>
                <td>
                    @if($r->bukti_transfer)
                    <a href="{{ asset('bukti_pembayaran/' . $r->bukti_transfer) }}" target="_blank"
                       style="color:#1a6b3a;font-size:12px;text-decoration:none;display:flex;align-items:center;gap:4px;">
                        <i class="bi bi-image"></i> Lihat
                    </a>
                    @else
                    <span style="color:#6c757d;font-size:12px;">-</span>
                    @endif
                </td>
                <td>
                    @if($r->status == 'berhasil')
                        <span class="pill pill-lunas">Lunas</span>
                    @elseif($r->status == 'pending')
                        <span class="pill pill-tunggu">Menunggu</span>
                    @else
                        <span class="pill pill-tlmbat">Ditolak</span>
                    @endif
                </td>
                <td style="font-size:12px;color:#6c757d;">{{ $r->created_at->format('d/m/Y H:i') }}</td>
            </tr>
            @empty
            <tr>
                <td colspan="8" style="text-align:center;padding:40px;color:#6c757d;">
                    <i class="bi bi-inbox" style="font-size:32px;display:block;margin-bottom:8px;opacity:.4;"></i>
                    Belum ada riwayat pembayaran.
                    <a href="{{ route('wali.bayar-spp') }}" style="color:#1a6b3a;">Bayar sekarang</a>
                </td>
            </tr>
            @endforelse
        </tbody>
    </table>
</div>

@endsection
