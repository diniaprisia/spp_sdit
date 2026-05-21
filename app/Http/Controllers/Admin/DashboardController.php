<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Payment;
use App\Models\SppBill;
use App\Models\EkskulBill;
use App\Models\Student;
use App\Models\Extracurricular;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\DB;
use App\Models\Ekskul;

class DashboardController extends Controller
{


    public function index()
    {
        $now   = Carbon::now();
        $month = $now->month;
        $year  = $now->year;

        // ── Tagihan bulan ini ──────────────────────────
        $totalSppBulanIni    = SppBill::where('month', $month)->where('year', $year)->sum('amount');
        $totalEkskulBulanIni = EkskulBill::where('month', $month)->where('year', $year)->sum('amount');
        $totalTagihan        = $totalSppBulanIni + $totalEkskulBulanIni;

        // Bulan lalu
        $prevMonth = $now->copy()->subMonth();
        $totalTagihanLalu = SppBill::where('month', $prevMonth->month)->where('year', $prevMonth->year)->sum('amount')
                          + EkskulBill::where('month', $prevMonth->month)->where('year', $prevMonth->year)->sum('amount');

        $trendTagihan = $totalTagihanLalu > 0
            ? round((($totalTagihan - $totalTagihanLalu) / $totalTagihanLalu) * 100, 1)
            : 0;

        // ── Status pembayaran ──────────────────────────
        $sppBulanIni = SppBill::where('month', $month)->where('year', $year);
        $jmlLunas       = (clone $sppBulanIni)->where('status', 'lunas')->count();
        $jmlMenunggu    = Payment::where('status', 'menunggu')->count();
        $jmlBelumBayar  = (clone $sppBulanIni)->where('status', 'belum_bayar')->count();
        $jmlTerlambat   = SppBill::where('status', 'belum_bayar')
                            ->where('due_date', '<', $now->toDateString())
                            ->count();

        $totalSiswa = $jmlLunas + $jmlMenunggu + $jmlBelumBayar;
        $persenLunas   = $totalSiswa > 0 ? round($jmlLunas / $totalSiswa * 100) : 0;
        $persenMenunggu= $totalSiswa > 0 ? round($jmlMenunggu / $totalSiswa * 100) : 0;
        $persenBelum   = $totalSiswa > 0 ? 100 - $persenLunas - $persenMenunggu : 0;

        // ── Total terbayar bulan ini ───────────────────
        $totalTerbayar = Payment::where('status', 'diverifikasi')
            ->whereMonth('verified_at', $month)
            ->whereYear('verified_at', $year)
            ->sum('total_amount');

        // ── Hari jatuh tempo ──────────────────────────
        $hariJatuhTempo = max(0, $now->copy()->endOfMonth()->diffInDays($now));

        // ── Tren 6 bulan ──────────────────────────────
        $trenLabels  = [];
        $trenSpp     = [];
        $trenEkskul  = [];
        $bulanNames  = ['Jan','Feb','Mar','Apr','Mei','Jun','Jul','Agu','Sep','Okt','Nov','Des'];

        for ($i = 5; $i >= 0; $i--) {
            $dt = $now->copy()->subMonths($i);
            $m  = $dt->month;
            $y  = $dt->year;

            $trenLabels[]  = $bulanNames[$m - 1];
            $trenSpp[]     = round(SppBill::where('month', $m)->where('year', $y)->where('status', 'lunas')->sum('amount') / 1000000, 1);
            $trenEkskul[]  = round(EkskulBill::where('month', $m)->where('year', $y)->where('status', 'lunas')->sum('amount') / 1000000, 1);
        }

        // ── Transaksi terbaru ─────────────────────────
        $recentPayments = Payment::with(['student.studentClass'])
            ->latest()
            ->take(8)
            ->get();

        // ── Ekskul aktif (dengan jumlah siswa) ────────
        $ekskulAktif = Ekskul::withCount(['students' => function ($q) {
                $q->where('student_extracurriculars.status', 'aktif');
            }])
            ->orderByDesc('students_count')
            ->take(6)
            ->get();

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
