<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Pembayaran;
use App\Models\Siswa;
use App\Models\Ekskul;
use Illuminate\Support\Carbon;

class DashboardController extends Controller
{
    public function index()
    {
        $now   = Carbon::now();
        $month = $now->month;
        $year  = $now->year;

        $bulanNames = [
            1=>'Januari',2=>'Februari',3=>'Maret',4=>'April',
            5=>'Mei',6=>'Juni',7=>'Juli',8=>'Agustus',
            9=>'September',10=>'Oktober',11=>'November',12=>'Desember'
        ];
        $bulanSekarang = $bulanNames[$month];

        $totalSiswa    = Siswa::count();
        $totalTerbayar = Pembayaran::where('bulan', $bulanSekarang)->where('status', 'berhasil')->sum('jumlah_bayar');

        $prevBulan         = $bulanNames[$now->copy()->subMonth()->month];
        $totalTerbayarLalu = Pembayaran::where('bulan', $prevBulan)->where('status', 'berhasil')->sum('jumlah_bayar');

        $trendTagihan = $totalTerbayarLalu > 0
            ? round((($totalTerbayar - $totalTerbayarLalu) / $totalTerbayarLalu) * 100, 1)
            : 0;

        $totalTagihan  = Pembayaran::where('bulan', $bulanSekarang)->sum('jumlah_bayar');

        $jmlLunas      = Pembayaran::where('bulan', $bulanSekarang)->where('status', 'berhasil')->count();
        $jmlMenunggu   = Pembayaran::where('status', 'pending')->count();
        $jmlBelumBayar = max(0, $totalSiswa - $jmlLunas - $jmlMenunggu);
        $jmlTerlambat  = 0;

        $totalStatus   = $jmlLunas + $jmlMenunggu + $jmlBelumBayar;
        $persenLunas   = $totalStatus > 0 ? round($jmlLunas / $totalStatus * 100) : 0;
        $persenMenunggu= $totalStatus > 0 ? round($jmlMenunggu / $totalStatus * 100) : 0;
        $persenBelum   = $totalStatus > 0 ? 100 - $persenLunas - $persenMenunggu : 0;

        $hariJatuhTempo = max(0, $now->copy()->endOfMonth()->diffInDays($now));

        $trenLabels = [];
        $trenSpp    = [];
        $trenEkskul = [];
        $bulanShort = ['Jan','Feb','Mar','Apr','Mei','Jun','Jul','Agu','Sep','Okt','Nov','Des'];

        for ($i = 5; $i >= 0; $i--) {
            $dt        = $now->copy()->subMonths($i);
            $namaBulan = $bulanNames[$dt->month];
            $trenLabels[] = $bulanShort[$dt->month - 1];
            $trenSpp[]    = round(Pembayaran::where('bulan', $namaBulan)->where('status', 'berhasil')->sum('jumlah_bayar') / 1000000, 1);
            $trenEkskul[] = 0;
        }

        $recentPayments = Pembayaran::latest()->take(8)->get();
        $ekskulAktif    = Ekskul::all()->take(6);

        return view('admin.dashboard', compact(
            'totalTagihan', 'trendTagihan',
            'totalTerbayar',
            'jmlLunas', 'jmlMenunggu', 'jmlBelumBayar', 'jmlTerlambat',
            'persenLunas', 'persenMenunggu', 'persenBelum',
            'hariJatuhTempo',
            'trenLabels', 'trenSpp', 'trenEkskul',
            'recentPayments',
            'ekskulAktif',
        ));
    }
}
