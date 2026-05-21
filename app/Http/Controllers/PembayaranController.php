<?php

namespace App\Http\Controllers;

use App\Models\Pembayaran;
use Illuminate\Http\Request;

class PembayaranController extends Controller
{
    public function index() {
        return view('pembayaran.index');
    }

    public function store(Request $request) {
        $request->validate([
            'nama_siswa' => 'required',
            'bukti_transfer' => 'required|image|mimes:jpg,png,jpeg|max:2048',
        ]);

        $file = $request->file('bukti_transfer');
        $nama_file = time() . "_" . $file->getClientOriginalName();
        $file->move(public_path('bukti_pembayaran'), $nama_file);

        Pembayaran::create([
            'nama_siswa' => $request->nama_siswa,
            'kelas' => $request->kelas,
            'bulan' => $request->bulan,
            'jumlah_bayar' => $request->jumlah_bayar,
            'bukti_transfer' => $nama_file,
            'status' => 'pending',
        ]);

        return redirect()->back()->with('success', 'Bukti transfer berhasil dikirim. Menunggu verifikasi admin.');
    }
}
