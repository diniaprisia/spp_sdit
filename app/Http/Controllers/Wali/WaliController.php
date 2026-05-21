<?php

namespace App\Http\Controllers\Wali;

use App\Http\Controllers\Controller;
use App\Models\Pembayaran;
use App\Models\Siswa;
use App\Models\Ekskul;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class WaliController extends Controller
{
    // Dashboard wali murid
    public function dashboard()
    {
        $user = Auth::user();

        // Ambil data siswa berdasarkan nama_orang_tua atau no_hp
        $siswa = Siswa::where('nama_orang_tua', $user->name)
                    ->orWhere('no_hp_orang_tua', $user->username)
                    ->get();

        // Jika tidak ada siswa terhubung, ambil berdasarkan semua (untuk testing)
        // Hapus baris ini setelah data siswa sudah diinput dengan benar
        if ($siswa->isEmpty()) {
            $siswa = collect();
        }

        $bulanList = [
            1 => 'Januari', 2 => 'Februari', 3 => 'Maret',
            4 => 'April', 5 => 'Mei', 6 => 'Juni',
            7 => 'Juli', 8 => 'Agustus', 9 => 'September',
            10 => 'Oktober', 11 => 'November', 12 => 'Desember',
        ];

        $bulanSekarang = $bulanList[now()->month];

        // Riwayat pembayaran siswa
        $riwayat = collect();
        foreach ($siswa as $s) {
            $bayar = Pembayaran::where('nama_siswa', $s->nama)->latest()->get();
            $riwayat = $riwayat->merge($bayar);
        }

        $ekskuls = Ekskul::all();

        return view('wali.dashboard', compact('user', 'siswa', 'bulanList', 'bulanSekarang', 'riwayat', 'ekskuls'));
    }

    // Form upload bukti transfer SPP
    public function formSpp()
    {
        $bulanList = [
            1 => 'Januari', 2 => 'Februari', 3 => 'Maret',
            4 => 'April', 5 => 'Mei', 6 => 'Juni',
            7 => 'Juli', 8 => 'Agustus', 9 => 'September',
            10 => 'Oktober', 11 => 'November', 12 => 'Desember',
        ];

        $user  = Auth::user();
        $siswa = Siswa::where('nama_orang_tua', $user->name)
                    ->orWhere('no_hp_orang_tua', $user->username)
                    ->get();

        return view('wali.bayar-spp', compact('bulanList', 'siswa'));
    }

    // Simpan pembayaran SPP
    public function storeSpp(Request $request)
    {
        $request->validate([
            'nama_siswa'     => 'required|string',
            'kelas'          => 'required|string',
            'bulan'          => 'required|string',
            'jumlah_bayar'   => 'required|numeric|min:1000',
            'bukti_transfer' => 'required|image|mimes:jpg,jpeg,png|max:2048',
        ], [
            'nama_siswa.required'     => 'Nama siswa wajib diisi.',
            'bulan.required'          => 'Bulan wajib dipilih.',
            'jumlah_bayar.required'   => 'Jumlah bayar wajib diisi.',
            'bukti_transfer.required' => 'Bukti transfer wajib diupload.',
            'bukti_transfer.image'    => 'File harus berupa gambar.',
            'bukti_transfer.max'      => 'Ukuran file maksimal 2MB.',
        ]);

        // Cek apakah sudah bayar bulan ini
        $sudahBayar = Pembayaran::where('nama_siswa', $request->nama_siswa)
            ->where('bulan', $request->bulan)
            ->whereIn('status', ['pending', 'berhasil'])
            ->exists();

        if ($sudahBayar) {
            return back()->with('error', "Pembayaran SPP bulan {$request->bulan} untuk {$request->nama_siswa} sudah ada dan sedang diproses atau sudah lunas.");
        }

        // Upload bukti transfer
        $file      = $request->file('bukti_transfer');
        $namaFile  = time() . '_' . $file->getClientOriginalName();
        $file->move(public_path('bukti_pembayaran'), $namaFile);

        Pembayaran::create([
            'nama_siswa'     => $request->nama_siswa,
            'kelas'          => $request->kelas,
            'bulan'          => $request->bulan,
            'jumlah_bayar'   => $request->jumlah_bayar,
            'bukti_transfer' => $namaFile,
            'status'         => 'pending',
        ]);

        return redirect()->route('wali.dashboard')
            ->with('success', 'Bukti transfer SPP berhasil dikirim! Menunggu verifikasi admin.');
    }

    // Riwayat pembayaran
    public function riwayat()
    {
        $user  = Auth::user();
        $siswa = Siswa::where('nama_orang_tua', $user->name)
                    ->orWhere('no_hp_orang_tua', $user->username)
                    ->get();

        $riwayat = collect();
        foreach ($siswa as $s) {
            $bayar = Pembayaran::where('nama_siswa', $s->nama)->latest()->get();
            $riwayat = $riwayat->merge($bayar);
        }

        $riwayat = $riwayat->sortByDesc('created_at');

        return view('wali.riwayat', compact('riwayat', 'siswa'));
    }
}
