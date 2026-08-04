@extends('layouts.admin')
@section('title', 'Edit Tagihan SPP')
@section('content')
<div style="max-width:620px;">
    <div style="display:flex;align-items:center;gap:12px;margin-bottom:22px;">
        <a href="{{ route('admin.spp.index') }}"
           style="width:34px;height:34px;border:1px solid rgba(0,0,0,0.08);border-radius:8px;display:flex;align-items:center;justify-content:center;color:#6c757d;text-decoration:none;">
            <i class="bi bi-arrow-left"></i>
        </a>
        <div>
            <h4 style="font-weight:700;margin:0;">Edit Tagihan</h4>
            <p style="font-size:12px;color:#6c757d;margin:0;">{{ $spp->siswa->nama ?? '-' }} — {{ $spp->bulan }} {{ $spp->tahun }}</p>
        </div>
    </div>

    {{-- Info Siswa --}}
    <div style="background:#e8f5ee;border-radius:10px;padding:14px 16px;margin-bottom:20px;display:flex;align-items:center;gap:12px;">
        <i class="bi bi-person-fill" style="font-size:24px;color:#1a6b3a;"></i>
        <div>
            <div style="font-weight:700;font-size:14px;">{{ $spp->siswa->nama ?? '-' }}</div>
            <div style="font-size:12px;color:#6c757d;">
                {{ $spp->siswa->jenjang ?? '-' }} — Kelas {{ $spp->siswa->kelas ?? '-' }} | NISN: {{ $spp->siswa->nisn ?? '-' }}
            </div>
        </div>
    </div>

    <form action="{{ route('admin.spp.update', $spp) }}" method="POST">
        @csrf @method('PUT')

        {{-- SPP Pokok --}}
        <div class="section-card" style="margin-bottom:16px;">
            <div class="card-head">
                <h2><i class="bi bi-cash-coin"></i> SPP Pokok</h2>
            </div>
            <div class="card-body-p">
                <div style="display:grid;grid-template-columns:1fr 1fr;gap:16px;">
                    <div>
                        <label class="form-label">Periode</label>
                        <input type="text" class="form-input" value="{{ $spp->bulan }} {{ $spp->tahun }}" disabled
                            style="background:#f8f9fa;color:#6c757d;">
                    </div>
                    <div>
                        <label class="form-label">Status <span style="color:#dc3545;">*</span></label>
                        <select name="status" class="form-input">
                            <option value="belum_bayar"         {{ $spp->status=='belum_bayar'         ? 'selected':'' }}>Belum Bayar</option>
                            <option value="menunggu_verifikasi" {{ $spp->status=='menunggu_verifikasi' ? 'selected':'' }}>Menunggu Verifikasi</option>
                            <option value="lunas"               {{ $spp->status=='lunas'               ? 'selected':'' }}>Lunas</option>
                        </select>
                        @error('status')<div style="color:#dc3545;font-size:11px;margin-top:4px;">{{ $message }}</div>@enderror
                    </div>
                    <div style="grid-column:span 2;">
                        <label class="form-label">Jumlah SPP (Rp) <span style="color:#dc3545;">*</span></label>
                        <div style="position:relative;">
                            <span style="position:absolute;left:14px;top:50%;transform:translateY(-50%);font-size:13px;color:#6c757d;font-weight:600;">Rp</span>
                            <input type="number" name="jumlah" value="{{ old('jumlah',$spp->jumlah) }}"
                                class="form-input" style="padding-left:36px;" min="0" id="jumlahSpp">
                        </div>
                        @error('jumlah')<div style="color:#dc3545;font-size:11px;margin-top:4px;">{{ $message }}</div>@enderror
                    </div>
                </div>
            </div>
        </div>

        {{-- Tagihan Tambahan --}}
        <div class="section-card" style="margin-bottom:16px;">
            <div class="card-head">
                <h2><i class="bi bi-plus-square"></i> Tagihan Tambahan</h2>
                <button type="button" onclick="tambahItem()"
                    style="padding:6px 14px;background:#1a6b3a;color:#fff;border:none;border-radius:8px;font-size:12px;font-weight:600;cursor:pointer;">
                    <i class="bi bi-plus-lg"></i> Tambah Item
                </button>
            </div>
            <div class="card-body-p">
                <div id="itemContainer">
                    @forelse($spp->details as $d)
                    <div class="item-row" style="display:grid;grid-template-columns:1fr 140px 36px;gap:10px;margin-bottom:10px;align-items:center;">
                        <input type="text" name="item_nama[]" value="{{ $d->nama_item }}"
                            class="form-input" placeholder="Nama tagihan (contoh: Seragam, Buku)">
                        <div style="position:relative;">
                            <span style="position:absolute;left:10px;top:50%;transform:translateY(-50%);font-size:12px;color:#6c757d;font-weight:600;">Rp</span>
                            <input type="number" name="item_jumlah[]" value="{{ $d->jumlah }}"
                                class="form-input item-jumlah" style="padding-left:30px;" min="0" onchange="hitungTotal()">
                        </div>
                        <button type="button" onclick="hapusItem(this)"
                            style="width:36px;height:40px;border:1px solid #dee2e6;border-radius:8px;background:none;color:#842029;cursor:pointer;display:flex;align-items:center;justify-content:center;">
                            <i class="bi bi-trash"></i>
                        </button>
                    </div>
                    @empty
                    <div style="text-align:center;padding:20px;color:#6c757d;font-size:13px;" id="emptyMsg">
                        Belum ada tagihan tambahan. Klik <strong>Tambah Item</strong> untuk menambahkan.
                    </div>
                    @endforelse
                </div>

                {{-- Total --}}
                <div style="border-top:1px solid #f0f2f5;margin-top:14px;padding-top:14px;">
                    <div style="display:flex;justify-content:space-between;align-items:center;padding:6px 0;">
                        <span style="font-size:13px;color:#6c757d;">SPP Pokok</span>
                        <span style="font-weight:600;" id="totalSpp">Rp {{ number_format($spp->jumlah,0,',','.') }}</span>
                    </div>
                    <div style="display:flex;justify-content:space-between;align-items:center;padding:6px 0;">
                        <span style="font-size:13px;color:#6c757d;">Tagihan Tambahan</span>
                        <span style="font-weight:600;" id="totalTambahan">Rp 0</span>
                    </div>
                    <div style="display:flex;justify-content:space-between;align-items:center;padding:10px 0;border-top:2px solid #e5e7eb;margin-top:6px;">
                        <span style="font-size:14px;font-weight:800;color:#1a6b3a;">Total Tagihan</span>
                        <span style="font-size:16px;font-weight:800;color:#1a6b3a;" id="grandTotal">Rp {{ number_format($spp->jumlah + $spp->details->sum('jumlah'),0,',','.') }}</span>
                    </div>
                </div>
            </div>
        </div>

        <div style="background:#fff3cd;border-radius:8px;padding:12px 14px;margin-bottom:16px;font-size:12px;color:#856404;display:flex;gap:8px;">
            <i class="bi bi-exclamation-triangle-fill" style="flex-shrink:0;margin-top:1px;"></i>
            <div>Perubahan tagihan akan langsung terlihat oleh wali murid di portal mereka.</div>
        </div>

        <div style="display:flex;gap:10px;justify-content:flex-end;">
            <a href="{{ route('admin.spp.index') }}"
               style="padding:8px 20px;border:1px solid #dee2e6;border-radius:8px;font-size:13px;color:#6c757d;text-decoration:none;font-weight:600;">
                Batal
            </a>
            <button type="submit" class="btn-generate">
                <i class="bi bi-save"></i> Simpan Perubahan
            </button>
        </div>
    </form>
</div>

@push('scripts')
<script>
const sppPokok = {{ $spp->jumlah }};

function tambahItem() {
    const container = document.getElementById('itemContainer');
    const empty = document.getElementById('emptyMsg');
    if (empty) empty.remove();

    const div = document.createElement('div');
    div.className = 'item-row';
    div.style.cssText = 'display:grid;grid-template-columns:1fr 140px 36px;gap:10px;margin-bottom:10px;align-items:center;';
    div.innerHTML = `
        <input type="text" name="item_nama[]" class="form-input" placeholder="Nama tagihan (contoh: Seragam, Buku)">
        <div style="position:relative;">
            <span style="position:absolute;left:10px;top:50%;transform:translateY(-50%);font-size:12px;color:#6c757d;font-weight:600;">Rp</span>
            <input type="number" name="item_jumlah[]" class="form-input item-jumlah" style="padding-left:30px;" min="0" onchange="hitungTotal()" oninput="hitungTotal()">
        </div>
        <button type="button" onclick="hapusItem(this)"
            style="width:36px;height:40px;border:1px solid #dee2e6;border-radius:8px;background:none;color:#842029;cursor:pointer;display:flex;align-items:center;justify-content:center;">
            <i class="bi bi-trash"></i>
        </button>
    `;
    container.appendChild(div);
    hitungTotal();
}

function hapusItem(btn) {
    btn.closest('.item-row').remove();
    hitungTotal();
}

function hitungTotal() {
    const inputs = document.querySelectorAll('.item-jumlah');
    let total = 0;
    inputs.forEach(i => total += parseFloat(i.value || 0));

    const sppVal = parseFloat(document.getElementById('jumlahSpp').value || 0);
    const grand  = sppVal + total;

    document.getElementById('totalSpp').textContent      = 'Rp ' + sppVal.toLocaleString('id-ID');
    document.getElementById('totalTambahan').textContent  = 'Rp ' + total.toLocaleString('id-ID');
    document.getElementById('grandTotal').textContent     = 'Rp ' + grand.toLocaleString('id-ID');
}

document.getElementById('jumlahSpp').addEventListener('input', hitungTotal);
window.onload = hitungTotal;
</script>
@endpush
@endsection
