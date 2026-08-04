<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\TagihanSpp;
use App\Models\Pembayaran;
use App\Models\SlipGaji;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class LaporanController extends Controller
{
    private array $bulanList = [
        1=>'Januari',2=>'Februari',3=>'Maret',4=>'April',
        5=>'Mei',6=>'Juni',7=>'Juli',8=>'Agustus',
        9=>'September',10=>'Oktober',11=>'November',12=>'Desember'
    ];

    public function spp(Request $request)
    {
        $bulan     = $request->bulan ?? now()->month;
        $tahun     = $request->tahun ?? now()->year;
        $namaBulan = $this->bulanList[$bulan];
        $bulanList = $this->bulanList;

        $tagihans = TagihanSpp::with('siswa')
            ->where('bulan', $namaBulan)
            ->where('tahun', $tahun)
            ->orderBy('siswa_id')
            ->get();

        $totalLunas     = $tagihans->where('status','lunas')->count();
        $totalPending   = $tagihans->where('status','menunggu_verifikasi')->count();
        $totalBelum     = $tagihans->where('status','belum_bayar')->count();
        $totalTerkumpul = $tagihans->where('status','lunas')->sum('jumlah');
        $totalTagihan   = $tagihans->sum('jumlah');

        return view('admin.laporan.spp', compact(
            'tagihans','bulan','tahun','namaBulan','bulanList',
            'totalLunas','totalPending','totalBelum','totalTerkumpul','totalTagihan'
        ));
    }

    public function keuangan(Request $request)
    {
        $bulan     = $request->bulan ?? now()->month;
        $tahun     = $request->tahun ?? now()->year;
        $namaBulan = $this->bulanList[$bulan];
        $bulanList = $this->bulanList;

        $pemasukans = Pembayaran::where('status','berhasil')
            ->whereMonth('created_at', $bulan)
            ->whereYear('created_at', $tahun)
            ->get();

        $pengeluarans = DB::table('pengeluarans')
            ->whereMonth('tanggal', $bulan)
            ->whereYear('tanggal', $tahun)
            ->orderBy('tanggal')
            ->get();

        $totalPemasukan   = $pemasukans->sum('jumlah_bayar');
        $totalPengeluaran = $pengeluarans->sum('jumlah');
        $saldo            = $totalPemasukan - $totalPengeluaran;

        return view('admin.laporan.keuangan', compact(
            'pemasukans','pengeluarans','bulan','tahun','namaBulan','bulanList',
            'totalPemasukan','totalPengeluaran','saldo'
        ));
    }

    public function gaji(Request $request)
    {
        $bulan     = $request->bulan ?? now()->month;
        $tahun     = $request->tahun ?? now()->year;
        $namaBulan = $this->bulanList[$bulan];
        $bulanList = $this->bulanList;
        $unit      = $request->unit ?? '';

        $query = SlipGaji::with('details')
            ->where('bulan', $bulan)
            ->where('tahun', $tahun);

        if ($unit) $query->where('unit', $unit);

        $slipGajis        = $query->orderBy('unit')->orderBy('nama_pegawai')->get();
        $totalGajiBersih  = $slipGajis->sum('gaji_bersih');
        $totalGajiKotor   = $slipGajis->sum('total_pendapatan');
        $totalPotongan    = $slipGajis->sum('total_potongan');
        $unitList         = SlipGaji::distinct()->pluck('unit')->filter()->values();

        return view('admin.laporan.gaji', compact(
            'slipGajis','bulan','tahun','namaBulan','bulanList',
            'totalGajiBersih','totalGajiKotor','totalPotongan',
            'unit','unitList'
        ));
    }
}
