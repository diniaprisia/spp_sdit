@extends('layouts.admin')
@section('title', 'Edit Slip Gaji')
@section('content')
<div style="max-width:720px;">
    <div style="display:flex;align-items:center;gap:12px;margin-bottom:22px;">
        <a href="{{ route('admin.gaji.show', $gaji) }}"
           style="width:34px;height:34px;border:1px solid rgba(0,0,0,0.08);border-radius:8px;display:flex;align-items:center;justify-content:center;color:#6c757d;text-decoration:none;">
            <i class="bi bi-arrow-left"></i>
        </a>
        <div>
            <h4 style="font-weight:700;margin:0;">Edit Slip Gaji</h4>
            <p style="font-size:12px;color:#6c757d;margin:0;">{{ $gaji->nama_pegawai }} — {{ $bulanList[$gaji->bulan] }} {{ $gaji->tahun }}</p>
        </div>
    </div>

    <form action="{{ route('admin.gaji.update', $gaji) }}" method="POST">
        @csrf @method('PUT')

        {{-- Info Pegawai --}}
        <div class="section-card" style="margin-bottom:16px;">
            <div class="card-head"><h2><i class="bi bi-person-badge"></i> Info Pegawai</h2></div>
            <div class="card-body-p">
                <div style="display:grid;grid-template-columns:1fr 1fr;gap:16px;">
                    <div style="grid-column:span 2;">
                        <label class="form-label">Nama Pegawai <span style="color:#dc3545;">*</span></label>
                        <input type="text" name="nama_pegawai" value="{{ old('nama_pegawai',$gaji->nama_pegawai) }}" class="form-input">
                        @error('nama_pegawai')<div style="color:#dc3545;font-size:11px;margin-top:4px;">{{ $message }}</div>@enderror
                    </div>
                    <div>
                        <label class="form-label">Jabatan</label>
                        <input type="text" name="jabatan" value="{{ old('jabatan',$gaji->jabatan) }}" class="form-input">
                    </div>
                    <div>
                        <label class="form-label">No Rekening</label>
                        <input type="text" name="no_rekening" value="{{ old('no_rekening',$gaji->no_rekening) }}" class="form-input" style="font-family:monospace;">
                    </div>
                    <div>
                        <label class="form-label">Unit</label>
                        <input type="text" class="form-input" value="{{ $gaji->unit }}" disabled style="background:#f8f9fa;color:#6c757d;">
                    </div>
                    <div>
                        <label class="form-label">Periode</label>
                        <input type="text" class="form-input" value="{{ $bulanList[$gaji->bulan] }} {{ $gaji->tahun }}" disabled style="background:#f8f9fa;color:#6c757d;">
                    </div>
                </div>
            </div>
        </div>

        {{-- Gaji Pokok --}}
        <div class="section-card" style="margin-bottom:16px;">
            <div class="card-head"><h2><i class="bi bi-cash-coin"></i> Gaji Pokok</h2></div>
            <div class="card-body-p">
                <div style="position:relative;">
                    <span style="position:absolute;left:14px;top:50%;transform:translateY(-50%);font-size:13px;color:#6c757d;font-weight:600;">Rp</span>
                    <input type="number" name="gaji_pokok" id="gajiPokok"
                        value="{{ old('gaji_pokok',$gaji->gaji_pokok) }}"
                        class="form-input" style="padding-left:36px;" min="0"
                        oninput="hitungTotal()">
                </div>
            </div>
        </div>

        {{-- Komponen Gaji --}}
        <div class="section-card" style="margin-bottom:16px;">
            <div class="card-head">
                <h2><i class="bi bi-list-ul"></i> Komponen Gaji</h2>
                <div style="display:flex;gap:8px;">
                    <button type="button" onclick="tambahKomponen('pendapatan')"
                        style="padding:6px 12px;background:#1a6b3a;color:#fff;border:none;border-radius:8px;font-size:12px;font-weight:600;cursor:pointer;">
                        <i class="bi bi-plus-lg"></i> Pendapatan
                    </button>
                    <button type="button" onclick="tambahKomponen('potongan')"
                        style="padding:6px 12px;background:#842029;color:#fff;border:none;border-radius:8px;font-size:12px;font-weight:600;cursor:pointer;">
                        <i class="bi bi-dash-lg"></i> Potongan
                    </button>
                </div>
            </div>
            <div class="card-body-p">

                {{-- Header --}}
                <div style="display:grid;grid-template-columns:2fr 1fr 120px 40px;gap:10px;margin-bottom:8px;padding-bottom:8px;border-bottom:1px solid #f0f2f5;">
                    <div style="font-size:11px;font-weight:700;color:#6c757d;text-transform:uppercase;">Nama Komponen</div>
                    <div style="font-size:11px;font-weight:700;color:#6c757d;text-transform:uppercase;">Nominal</div>
                    <div style="font-size:11px;font-weight:700;color:#6c757d;text-transform:uppercase;">Tipe</div>
                    <div></div>
                </div>

                <div id="komponenContainer">
                    @forelse($gaji->details as $d)
                    @php
                        $komponenPotonganList = ['sosial','sispen','voucher','apresiasi','pulsa','sanksi','tidak hadir','sop','pinjaman','potongan'];
                        $tipe = collect($komponenPotonganList)->contains(fn($k) => str_contains(strtolower($d->nama_komponen), $k)) ? 'potongan' : 'pendapatan';
                    @endphp
                    <div class="komponen-row" style="display:grid;grid-template-columns:2fr 1fr 120px 40px;gap:10px;margin-bottom:8px;align-items:center;">
                        <input type="text" name="komponen_nama[]" value="{{ $d->nama_komponen }}"
                            class="form-input" placeholder="Nama komponen" style="font-size:13px;">
                        <div style="position:relative;">
                            <span style="position:absolute;left:10px;top:50%;transform:translateY(-50%);font-size:11px;color:#6c757d;font-weight:600;">Rp</span>
                            <input type="number" name="komponen_nominal[]" value="{{ $d->nominal }}"
                                class="form-input komponen-nominal" style="padding-left:28px;font-size:13px;" min="0"
                                oninput="hitungTotal()">
                        </div>
                        <select name="komponen_tipe[]" class="form-input komponen-tipe" style="font-size:12px;padding:8px 8px;" onchange="hitungTotal()">
                            <option value="pendapatan" {{ $tipe=='pendapatan' ? 'selected':'' }}>+ Pendapatan</option>
                            <option value="potongan"   {{ $tipe=='potongan'   ? 'selected':'' }}>- Potongan</option>
                        </select>
                        <button type="button" onclick="hapusKomponen(this)"
                            style="width:36px;height:38px;border:1px solid #dee2e6;border-radius:8px;background:none;color:#842029;cursor:pointer;display:flex;align-items:center;justify-content:center;flex-shrink:0;">
                            <i class="bi bi-trash" style="font-size:13px;"></i>
                        </button>
                    </div>
                    @empty
                    <div style="text-align:center;padding:20px;color:#6c757d;font-size:13px;" id="emptyKomponen">
                        Belum ada komponen. Klik tombol di atas untuk menambah.
                    </div>
                    @endforelse
                </div>

                {{-- Ringkasan --}}
                <div style="border-top:1px solid #f0f2f5;margin-top:16px;padding-top:14px;">
                    <div style="display:flex;justify-content:space-between;padding:6px 0;font-size:13px;">
                        <span style="color:#6c757d;">Gaji Pokok</span>
                        <span id="summaryPokok" style="font-weight:600;">Rp {{ number_format($gaji->gaji_pokok,0,',','.') }}</span>
                    </div>
                    <div style="display:flex;justify-content:space-between;padding:6px 0;font-size:13px;">
                        <span style="color:#6c757d;">Total Pendapatan Tambahan</span>
                        <span id="summaryPendapatan" style="font-weight:600;color:#1a6b3a;">Rp 0</span>
                    </div>
                    <div style="display:flex;justify-content:space-between;padding:6px 0;font-size:13px;">
                        <span style="color:#842029;">Total Potongan</span>
                        <span id="summaryPotongan" style="font-weight:600;color:#842029;">Rp 0</span>
                    </div>
                    <div style="display:flex;justify-content:space-between;padding:12px 0;border-top:2px solid #e5e7eb;margin-top:8px;">
                        <span style="font-size:15px;font-weight:800;color:#1a6b3a;">Gaji Bersih</span>
                        <span id="summaryBersih" style="font-size:17px;font-weight:800;color:#1a6b3a;">Rp {{ number_format($gaji->gaji_bersih,0,',','.') }}</span>
                    </div>
                </div>
            </div>
        </div>

        <div style="display:flex;gap:10px;justify-content:flex-end;padding-bottom:20px;">
            <a href="{{ route('admin.gaji.show', $gaji) }}"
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
function tambahKomponen(tipe) {
    const container = document.getElementById('komponenContainer');
    const empty = document.getElementById('emptyKomponen');
    if (empty) empty.remove();

    const div = document.createElement('div');
    div.className = 'komponen-row';
    div.style.cssText = 'display:grid;grid-template-columns:2fr 1fr 120px 40px;gap:10px;margin-bottom:8px;align-items:center;';
    div.innerHTML = `
        <input type="text" name="komponen_nama[]" class="form-input" placeholder="Nama komponen" style="font-size:13px;">
        <div style="position:relative;">
            <span style="position:absolute;left:10px;top:50%;transform:translateY(-50%);font-size:11px;color:#6c757d;font-weight:600;">Rp</span>
            <input type="number" name="komponen_nominal[]" class="form-input komponen-nominal" style="padding-left:28px;font-size:13px;" min="0" oninput="hitungTotal()">
        </div>
        <select name="komponen_tipe[]" class="form-input komponen-tipe" style="font-size:12px;padding:8px 8px;" onchange="hitungTotal()">
            <option value="pendapatan" ${tipe=='pendapatan'?'selected':''}>+ Pendapatan</option>
            <option value="potongan"   ${tipe=='potongan'  ?'selected':''}>- Potongan</option>
        </select>
        <button type="button" onclick="hapusKomponen(this)"
            style="width:36px;height:38px;border:1px solid #dee2e6;border-radius:8px;background:none;color:#842029;cursor:pointer;display:flex;align-items:center;justify-content:center;flex-shrink:0;">
            <i class="bi bi-trash" style="font-size:13px;"></i>
        </button>
    `;
    container.appendChild(div);
    hitungTotal();
}

function hapusKomponen(btn) {
    btn.closest('.komponen-row').remove();
    hitungTotal();
}

function hitungTotal() {
    const pokok    = parseFloat(document.getElementById('gajiPokok').value || 0);
    let pendapatan = 0;
    let potongan   = 0;

    document.querySelectorAll('.komponen-row').forEach(row => {
        const nominal = parseFloat(row.querySelector('.komponen-nominal')?.value || 0);
        const tipe    = row.querySelector('.komponen-tipe')?.value;
        if (tipe == 'potongan') potongan += nominal;
        else pendapatan += nominal;
    });

    const kotor  = pokok + pendapatan;
    const bersih = kotor - potongan;

    document.getElementById('summaryPokok').textContent     = 'Rp ' + pokok.toLocaleString('id-ID');
    document.getElementById('summaryPendapatan').textContent = 'Rp ' + pendapatan.toLocaleString('id-ID');
    document.getElementById('summaryPotongan').textContent   = 'Rp ' + potongan.toLocaleString('id-ID');
    document.getElementById('summaryBersih').textContent     = 'Rp ' + bersih.toLocaleString('id-ID');
}

window.onload = hitungTotal;
</script>
@endpush
@endsection
