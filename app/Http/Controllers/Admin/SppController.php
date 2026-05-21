<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Siswa;
use App\Models\Pembayaran;
use Illuminate\Http\Request;
use Carbon\Carbon;

class SppController extends Controller
{
    public function index(Request $request)
    {
        $bulanList = [
            1 => 'Januari', 2 => 'Februari', 3 => 'Maret',
            4 => 'April', 5 => 'Mei', 6 => 'Juni',
            7 => 'Juli', 8 => 'Agustus', 9 => 'September',
            10 => 'Oktober', 11 => 'November', 12 => 'Desember',
        ];

        $bulanDipilih  = $request->bulan  ?? now()->month;
        $jenjangDipilih = $request->jenjang ?? '';
        $search        = $request->search  ?? '';

        // Ambil semua siswa
        $query = Siswa::query();

        if ($jenjangDipilih) {
            $query->where('jenjang', $jenjangDipilih);
        }

        if ($search) {
            $query->where(function($q) use ($search) {
                $q->where('nama', 'like', "%{$search}%")
                  ->orWhere('nisn', 'like', "%{$search}%");
            });
        }

        $siswa = $query->orderBy('jenjang')->orderBy('kelas')->orderBy('nama')->get();

        // Ambil pembayaran bulan ini
        $pembayaranBulanIni = Pembayaran::where('bulan', $bulanList[$bulanDipilih])
            ->get()
            ->keyBy('nama_siswa');

        // Hitung statistik
        $totalSiswa  = $siswa->count();
        $totalLunas  = Pembayaran::where('bulan', $bulanList[$bulanDipilih])
                        ->where('status', 'berhasil')->count();
        $totalPending = Pembayaran::where('bulan', $bulanList[$bulanDipilih])
                        ->where('status', 'pending')->count();
        $totalBelum  = max(0, $totalSiswa - $totalLunas - $totalPending);

        // Total uang terkumpul bulan ini
        $totalTerkumpul = Pembayaran::where('bulan', $bulanList[$bulanDipilih])
                            ->where('status', 'berhasil')
                            ->sum('jumlah_bayar');

        return view('admin.spp.index', compact(
            'siswa', 'bulanList', 'bulanDipilih', 'jenjangDipilih', 'search',
            'pembayaranBulanIni', 'totalSiswa', 'totalLunas',
            'totalPending', 'totalBelum', 'totalTerkumpul'
        ));
    }

    public function generate(Request $request)
    {
        return back()->with('success', 'Fitur generate tagihan SPP berhasil!');
    }

    public function updateStatus(Request $request, Pembayaran $pembayaran)
    {
        $request->validate([
            'status' => 'required|in:pending,berhasil,ditolak',
        ]);

        $pembayaran->update(['status' => $request->status]);

        return back()->with('success', 'Status pembayaran berhasil diubah!');
    }
}
