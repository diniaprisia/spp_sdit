<?php

namespace App\Http\Controllers\Pimpinan;

use App\Http\Controllers\Controller;
use App\Models\TagihanSpp;
use App\Models\Pembayaran;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Carbon\Carbon;

class PimpinanController extends Controller
{
    private function getPeriodeData($periode, $tahun, $bulan)
    {
        $pemasukanQuery   = DB::table('pembayarans')->where('status','berhasil');
        $pengeluaranQuery = DB::table('pengeluarans');
        $tagihanQuery     = DB::table('tagihan_spp');

        if ($periode == 'harian') {
            $pemasukanQuery   = $pemasukanQuery->whereDate('created_at', today());
            $pengeluaranQuery = $pengeluaranQuery->whereDate('tanggal', today());
            $tagihanQuery     = $tagihanQuery->whereDate('created_at', today());
        } elseif ($periode == 'bulanan') {
            $pemasukanQuery   = $pemasukanQuery->whereMonth('created_at', $bulan)->whereYear('created_at', $tahun);
            $pengeluaranQuery = $pengeluaranQuery->whereMonth('tanggal', $bulan)->whereYear('tanggal', $tahun);
            $tagihanQuery     = $tagihanQuery->where('tahun', $tahun)->where('bulan', $this->bulanName($bulan));
        } else {
            $pemasukanQuery   = $pemasukanQuery->whereYear('created_at', $tahun);
            $pengeluaranQuery = $pengeluaranQuery->whereYear('tanggal', $tahun);
            $tagihanQuery     = $tagihanQuery->where('tahun', $tahun);
        }

        return [
            'totalPemasukan'   => $pemasukanQuery->sum('jumlah_bayar'),
            'totalPengeluaran' => $pengeluaranQuery->sum('jumlah'),
            'totalTagihan'     => $tagihanQuery->sum('jumlah'),
            'tagihanLunas'     => (clone $tagihanQuery)->where('status','lunas')->count(),
            'tagihanBelum'     => (clone $tagihanQuery)->where('status','belum_bayar')->count(),
            'tagihanPending'   => (clone $tagihanQuery)->where('status','menunggu_verifikasi')->count(),
        ];
    }

    private function bulanName($num)
    {
        $list = [1=>'Januari',2=>'Februari',3=>'Maret',4=>'April',5=>'Mei',6=>'Juni',
                 7=>'Juli',8=>'Agustus',9=>'September',10=>'Oktober',11=>'November',12=>'Desember'];
        return $list[$num] ?? '';
    }

    public function dashboard(Request $request)
    {
        $periode = $request->get('periode', 'bulanan');
        $tahun   = $request->get('tahun', now()->year);
        $bulan   = $request->get('bulan', now()->month);

        $data = $this->getPeriodeData($periode, $tahun, $bulan);

        $grafikPemasukan   = [];
        $grafikPengeluaran = [];
        $grafikLabels      = [];
        for ($i = 11; $i >= 0; $i--) {
            $date = Carbon::now()->subMonths($i);
            $grafikLabels[]      = $date->locale('id')->translatedFormat('M Y');
            $grafikPemasukan[]   = DB::table('pembayarans')->where('status','berhasil')
                ->whereMonth('created_at', $date->month)->whereYear('created_at', $date->year)
                ->sum('jumlah_bayar');
            $grafikPengeluaran[] = DB::table('pengeluarans')
                ->whereMonth('tanggal', $date->month)->whereYear('tanggal', $date->year)
                ->sum('jumlah');
        }

        $tagihanPerJenjang = DB::table('tagihan_spp')
            ->join('siswa', 'tagihan_spp.siswa_id', '=', 'siswa.id')
            ->select('siswa.jenjang', DB::raw('SUM(jumlah) as total'), DB::raw('COUNT(*) as jumlah_siswa'))
            ->where('tagihan_spp.tahun', $tahun)
            ->groupBy('siswa.jenjang')
            ->get();

        return view('pimpinan.dashboard', compact(
            'data','periode','tahun','bulan',
            'grafikLabels','grafikPemasukan','grafikPengeluaran',
            'tagihanPerJenjang'
        ));
    }

    public function pemasukan(Request $request)
    {
        $periode = $request->get('periode', 'bulanan');
        $tahun   = $request->get('tahun', now()->year);
        $bulan   = $request->get('bulan', now()->month);

        $query = DB::table('pembayarans')->where('status','berhasil');
        if ($periode == 'harian')      $query->whereDate('created_at', today());
        elseif ($periode == 'bulanan') $query->whereMonth('created_at', $bulan)->whereYear('created_at', $tahun);
        else                           $query->whereYear('created_at', $tahun);

        $pemasukans = $query->orderByDesc('created_at')->paginate(20)->withQueryString();
        $total      = $query->sum('jumlah_bayar');

        return view('pimpinan.pemasukan', compact('pemasukans','total','periode','tahun','bulan'));
    }

    public function pengeluaran(Request $request)
    {
        $periode = $request->get('periode', 'bulanan');
        $tahun   = $request->get('tahun', now()->year);
        $bulan   = $request->get('bulan', now()->month);

        $query = DB::table('pengeluarans');
        if ($periode == 'harian')      $query->whereDate('tanggal', today());
        elseif ($periode == 'bulanan') $query->whereMonth('tanggal', $bulan)->whereYear('tanggal', $tahun);
        else                           $query->whereYear('tanggal', $tahun);

        $pengeluarans = $query->orderByDesc('tanggal')->paginate(20)->withQueryString();
        $total        = DB::table('pengeluarans')
            ->when($periode=='harian',  fn($q) => $q->whereDate('tanggal', today()))
            ->when($periode=='bulanan', fn($q) => $q->whereMonth('tanggal', $bulan)->whereYear('tanggal', $tahun))
            ->when($periode=='tahunan', fn($q) => $q->whereYear('tanggal', $tahun))
            ->sum('jumlah');

        return view('pimpinan.pengeluaran', compact('pengeluarans','total','periode','tahun','bulan'));
    }

    public function tagihan(Request $request)
    {
        $periode = $request->get('periode', 'bulanan');
        $tahun   = $request->get('tahun', now()->year);
        $bulan   = $request->get('bulan', now()->month);

        $query = TagihanSpp::with('siswa')->where('tahun', $tahun);
        if ($periode == 'bulanan') $query->where('bulan', $this->bulanName($bulan));

        $tagihans     = $query->latest()->paginate(20)->withQueryString();

        // Query terpisah agar tidak menumpuk kondisi
        $baseQuery = TagihanSpp::where('tahun', $tahun);
        if ($periode == 'bulanan') $baseQuery->where('bulan', $this->bulanName($bulan));

        $totalTagihan = (clone $baseQuery)->sum('jumlah');
        $totalLunas   = (clone $baseQuery)->where('status','lunas')->count();
        $totalBelum   = (clone $baseQuery)->where('status','belum_bayar')->count();
        $totalPending = (clone $baseQuery)->where('status','menunggu_verifikasi')->count();

        return view('pimpinan.tagihan', compact(
            'tagihans','totalTagihan','totalLunas','totalBelum','totalPending',
            'periode','tahun','bulan'
        ));
    }
}
