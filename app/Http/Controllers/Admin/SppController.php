<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Siswa;
use App\Models\TagihanSpp;
use App\Models\Pembayaran;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class SppController extends Controller
{
    private array $bulanList = [
        1=>'Januari',2=>'Februari',3=>'Maret',4=>'April',
        5=>'Mei',6=>'Juni',7=>'Juli',8=>'Agustus',
        9=>'September',10=>'Oktober',11=>'November',12=>'Desember'
    ];

    public function index(Request $request)
    {
        $bulanDipilih   = $request->bulan   ?? now()->month;
        $tahunDipilih   = $request->tahun   ?? now()->year;
        $jenjangDipilih = $request->jenjang ?? '';
        $search         = $request->search  ?? '';
        $bulanList      = $this->bulanList;

        $query = TagihanSpp::with('siswa')
            ->where('bulan', $this->bulanList[$bulanDipilih])
            ->where('tahun', $tahunDipilih);

        if ($jenjangDipilih) {
            $query->whereHas('siswa', fn($q) => $q->where('jenjang', $jenjangDipilih));
        }
        if ($search) {
            $query->whereHas('siswa', fn($q) => $q->where('nama', 'like', "%{$search}%")->orWhere('nisn', 'like', "%{$search}%"));
        }

        $tagihans       = $query->latest()->paginate(20)->withQueryString();
        $namaBulan      = $this->bulanList[$bulanDipilih];
        $totalLunas     = TagihanSpp::where('bulan', $namaBulan)->where('tahun', $tahunDipilih)->where('status', 'lunas')->count();
        $totalPending   = TagihanSpp::where('bulan', $namaBulan)->where('tahun', $tahunDipilih)->where('status', 'menunggu_verifikasi')->count();
        $totalBelum     = TagihanSpp::where('bulan', $namaBulan)->where('tahun', $tahunDipilih)->where('status', 'belum_bayar')->count();
        $totalTerkumpul = TagihanSpp::where('bulan', $namaBulan)->where('tahun', $tahunDipilih)->where('status', 'lunas')->sum('jumlah');
        $sudahGenerate  = TagihanSpp::where('bulan', $namaBulan)->where('tahun', $tahunDipilih)->exists();

        return view('admin.spp.index', compact(
            'tagihans', 'bulanDipilih', 'tahunDipilih', 'jenjangDipilih', 'search',
            'totalLunas', 'totalPending', 'totalBelum', 'totalTerkumpul',
            'sudahGenerate', 'bulanList'
        ));
    }

    public function generate(Request $request)
    {
        $request->validate([
            'month' => 'required|integer|between:1,12',
            'year'  => 'required|integer|min:2020',
        ]);

        $bulan = $this->bulanList[$request->month];
        $tahun = $request->year;

        if (TagihanSpp::where('bulan', $bulan)->where('tahun', $tahun)->exists()) {
            return back()->with('error', "Tagihan {$bulan} {$tahun} sudah pernah di-generate!");
        }

        $siswaList = Siswa::where('status', 'aktif')->get();
        if ($siswaList->isEmpty()) {
            return back()->with('error', 'Belum ada data siswa aktif!');
        }

        $count = 0;
        DB::transaction(function () use ($siswaList, $bulan, $tahun, &$count) {
            foreach ($siswaList as $siswa) {
                $biaya = TagihanSpp::getBiayaByJenjang($siswa->jenjang);
                TagihanSpp::firstOrCreate(
                    ['siswa_id' => $siswa->id, 'bulan' => $bulan, 'tahun' => $tahun],
                    ['jumlah' => $biaya, 'status' => 'belum_bayar']
                );
                $count++;
            }
        });

        return redirect()->route('admin.spp.index', ['bulan' => $request->month, 'tahun' => $tahun])
            ->with('success', "Berhasil generate {$count} tagihan SPP bulan {$bulan} {$tahun}!");
    }

    public function edit(TagihanSpp $spp)
    {
        $spp->load('siswa', 'details');
        return view('admin.spp.edit', compact('spp'));
    }

    public function update(Request $request, TagihanSpp $spp)
    {
        $request->validate([
            'jumlah'          => 'required|numeric|min:0',
            'status'          => 'required|in:belum_bayar,menunggu_verifikasi,lunas',
            'item_nama.*'     => 'nullable|string|max:100',
            'item_jumlah.*'   => 'nullable|numeric|min:0',
        ]);

        // Update tagihan utama
        $spp->update([
            'jumlah' => $request->jumlah,
            'status' => $request->status,
        ]);

        // Hapus detail lama lalu simpan yang baru
        $spp->details()->delete();

        if ($request->item_nama) {
            foreach ($request->item_nama as $i => $nama) {
                if (empty(trim($nama))) continue;
                $jumlahItem = $request->item_jumlah[$i] ?? 0;
                if ($jumlahItem <= 0) continue;

                \App\Models\TagihanDetail::create([
                    'tagihan_spp_id' => $spp->id,
                    'nama_item'      => trim($nama),
                    'jumlah'         => $jumlahItem,
                ]);
            }
        }

        return redirect()->route('admin.spp.index', [
            'bulan' => array_search($spp->bulan, $this->bulanList),
            'tahun' => $spp->tahun,
        ])->with('success', "Tagihan SPP {$spp->siswa->nama} berhasil diperbarui!");
    }

    public function pengaturan()
    {
        $settings = DB::table('settings')
            ->whereIn('key', ['spp_tkit', 'spp_sdit', 'spp_smpit', 'bank_bni', 'bank_bri', 'bank_mandiri'])
            ->get()->keyBy('key');
        return view('admin.spp.pengaturan', compact('settings'));
    }

    public function updatePengaturan(Request $request)
    {
        $request->validate([
            'spp_tkit'    => 'required|numeric|min:0',
            'spp_sdit'    => 'required|numeric|min:0',
            'spp_smpit'   => 'required|numeric|min:0',
            'bank_bni'    => 'required|string',
            'bank_bri'    => 'required|string',
            'bank_mandiri'=> 'required|string',
        ]);

        foreach (['spp_tkit','spp_sdit','spp_smpit','bank_bni','bank_bri','bank_mandiri'] as $key) {
            DB::table('settings')->updateOrInsert(['key' => $key], ['value' => $request->$key, 'updated_at' => now()]);
        }

        return back()->with('success', 'Pengaturan SPP berhasil disimpan!');
    }

    public function tandaiLunas(Request $request, TagihanSpp $spp)
    {
        $request->validate([
            'catatan' => 'nullable|string|max:200',
        ]);

        $spp->update(['status' => 'lunas']);

        // Catat di pembayaran
        \App\Models\Pembayaran::create([
            'siswa_id'       => $spp->siswa_id,
            'nama_siswa'     => $spp->siswa->nama,
            'kelas'          => $spp->siswa->kelas,
            'bulan'          => $spp->bulan,
            'tahun'          => $spp->tahun,
            'jumlah_bayar'   => $spp->jumlah + $spp->details->sum('jumlah'),
            'bukti_transfer' => null,
            'status'         => 'berhasil',
        ]);

        return back()->with('success', "Tagihan {$spp->siswa->nama} bulan {$spp->bulan} berhasil ditandai lunas!");
    }
}
