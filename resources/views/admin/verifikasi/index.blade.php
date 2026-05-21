@extends('layouts.admin')

@section('title', 'Verifikasi Pembayaran')

@section('content')

{{-- Header Stats --}}
<div class="metrics-grid" style="grid-template-columns:repeat(3,1fr);margin-bottom:22px;">
    <div class="metric-card c-amber">
        <div class="metric-icon c-amber"><i class="bi bi-hourglass-split"></i></div>
        <div class="metric-label">Menunggu Verifikasi</div>
        <div class="metric-value c-amber">{{ $pendingCount }}</div>
        <div class="metric-sub">Perlu tindakan segera</div>
    </div>
    <div class="metric-card c-green">
        <div class="metric-icon c-green"><i class="bi bi-check2-circle"></i></div>
        <div class="metric-label">Sudah Diverifikasi</div>
        <div class="metric-value c-green">{{ $payments->where('status','berhasil')->count() }}</div>
        <div class="metric-sub">Pembayaran lunas</div>
    </div>
    <div class="metric-card c-red">
        <div class="metric-icon c-red"><i class="bi bi-x-circle"></i></div>
        <div class="metric-label">Ditolak</div>
        <div class="metric-value c-red">{{ $payments->where('status','ditolak')->count() }}</div>
        <div class="metric-sub">Perlu upload ulang</div>
    </div>
</div>

{{-- Tabel --}}
<div class="section-card">
    <div class="card-head">
        <h2><i class="bi bi-patch-check-fill"></i> Daftar Pembayaran Masuk</h2>
        <span style="font-size:12px;color:#6c757d;">{{ $payments->total() }} data</span>
    </div>

    {{-- Filter --}}
    <div style="padding:14px 20px;border-bottom:1px solid rgba(0,0,0,0.08);background:#f8f9fa;">
        <form method="GET" style="display:flex;gap:10px;flex-wrap:wrap;align-items:center;">
            <input type="text" name="search" value="{{ request('search') }}"
                placeholder="Cari nama siswa..."
                style="border:1px solid #dee2e6;border-radius:8px;padding:7px 12px;font-size:13px;width:220px;outline:none;">
            <select name="status" style="border:1px solid #dee2e6;border-radius:8px;padding:7px 12px;font-size:13px;outline:none;">
                <option value="">Semua Status</option>
                <option value="pending"   {{ request('status') == 'pending'   ? 'selected' : '' }}>Menunggu</option>
                <option value="berhasil"  {{ request('status') == 'berhasil'  ? 'selected' : '' }}>Lunas</option>
                <option value="ditolak"   {{ request('status') == 'ditolak'   ? 'selected' : '' }}>Ditolak</option>
            </select>
            <button type="submit" style="background:#1a6b3a;color:#fff;border:none;border-radius:8px;padding:7px 16px;font-size:13px;font-weight:600;cursor:pointer;">
                <i class="bi bi-search"></i> Cari
            </button>
            @if(request('search') || request('status'))
                <a href="{{ route('admin.verifikasi.index') }}" style="color:#6c757d;font-size:13px;text-decoration:none;">
                    <i class="bi bi-x-circle"></i> Reset
                </a>
            @endif
        </form>
    </div>

    <table class="data-table">
        <thead>
            <tr>
                <th style="width:40px;">No</th>
                <th>Nama Siswa</th>
                <th>Kelas</th>
                <th>Bulan</th>
                <th>Jumlah</th>
                <th>Bukti Transfer</th>
                <th>Tanggal</th>
                <th>Status</th>
                <th>Aksi</th>
            </tr>
        </thead>
        <tbody>
            @forelse($payments as $i => $payment)
            <tr>
                <td style="text-align:center;color:#6c757d;">{{ $payments->firstItem() + $i }}</td>
                <td><strong>{{ $payment->nama_siswa }}</strong></td>
                <td>{{ $payment->kelas }}</td>
                <td>{{ $payment->bulan }}</td>
                <td><strong style="color:#1e7e34;">Rp {{ number_format($payment->jumlah_bayar, 0, ',', '.') }}</strong></td>
                <td>
                    @if($payment->bukti_transfer)
                        <a href="{{ asset('bukti_pembayaran/' . $payment->bukti_transfer) }}" target="_blank"
                           style="color:#1a6b3a;font-size:12px;text-decoration:none;display:inline-flex;align-items:center;gap:4px;padding:4px 10px;border:1px solid #dee2e6;border-radius:6px;">
                            <i class="bi bi-image"></i> Lihat Bukti
                        </a>
                    @else
                        <span style="color:#6c757d;font-size:12px;">-</span>
                    @endif
                </td>
                <td style="font-size:12px;color:#6c757d;">{{ $payment->created_at->format('d/m/Y H:i') }}</td>
                <td>
                    @if($payment->status == 'pending')
                        <span class="pill pill-tunggu">Menunggu</span>
                    @elseif($payment->status == 'berhasil')
                        <span class="pill pill-lunas">Lunas</span>
                    @else
                        <span class="pill pill-tlmbat">Ditolak</span>
                    @endif
                </td>
                <td>
                    @if($payment->status == 'pending')
                    <div style="display:flex;flex-direction:column;gap:6px;">
                        <div style="display:flex;gap:6px;">
                            {{-- Verifikasi --}}
                            <form action="{{ route('admin.verifikasi.verify', $payment) }}" method="POST">
                                @csrf
                                <button type="submit"
                                    style="display:inline-flex;align-items:center;gap:4px;padding:5px 10px;background:#d4edda;color:#1e7e34;border:1px solid #b2dfdb;border-radius:7px;font-size:12px;font-weight:600;cursor:pointer;"
                                    onclick="return confirm('Verifikasi pembayaran ini sebagai LUNAS?')">
                                    <i class="bi bi-check-lg"></i> Lunas
                                </button>
                            </form>
                            {{-- Tombol Tolak --}}
                            <button type="button"
                                style="display:inline-flex;align-items:center;gap:4px;padding:5px 10px;background:#f8d7da;color:#842029;border:1px solid #f5c6cb;border-radius:7px;font-size:12px;font-weight:600;cursor:pointer;"
                                onclick="toggleTolak({{ $payment->id }})">
                                <i class="bi bi-x-lg"></i> Tolak
                            </button>
                        </div>
                        {{-- Form Alasan Tolak --}}
                        <div id="tolak-{{ $payment->id }}" style="display:none;">
                            <form action="{{ route('admin.verifikasi.reject', $payment) }}" method="POST">
                                @csrf
                                <textarea name="rejection_reason" rows="2"
                                    style="width:100%;border:1px solid #dee2e6;border-radius:6px;padding:6px 8px;font-size:12px;outline:none;resize:none;"
                                    placeholder="Alasan penolakan..." required></textarea>
                                <button type="submit"
                                    style="margin-top:4px;background:#842029;color:#fff;border:none;border-radius:6px;padding:5px 12px;font-size:12px;font-weight:600;cursor:pointer;width:100%;">
                                    Konfirmasi Tolak
                                </button>
                            </form>
                        </div>
                    </div>
                    @else
                        <span style="font-size:12px;color:#6c757d;font-style:italic;">Sudah diproses</span>
                    @endif
                </td>
            </tr>
            @empty
            <tr>
                <td colspan="9" style="text-align:center;padding:40px;color:#6c757d;">
                    <i class="bi bi-inbox" style="font-size:32px;display:block;margin-bottom:8px;opacity:.4;"></i>
                    Tidak ada data pembayaran.
                </td>
            </tr>
            @endforelse
        </tbody>
    </table>

    @if($payments->hasPages())
        <div style="padding:14px 20px;border-top:1px solid rgba(0,0,0,0.06);">
            {{ $payments->links() }}
        </div>
    @endif
</div>

@push('scripts')
<script>
function toggleTolak(id) {
    const el = document.getElementById('tolak-' + id);
    el.style.display = el.style.display === 'none' ? 'block' : 'none';
}
</script>
@endpush

@endsection
