<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Pembayaran;
use Illuminate\Http\Request;

class PaymentVerificationController extends Controller
{
    public function index(Request $request)
    {
        $query = Pembayaran::latest();

        if ($request->status) {
            $query->where('status', $request->status);
        }

        if ($request->search) {
            $query->where(function ($q) use ($request) {
                $q->where('nama_siswa', 'like', "%{$request->search}%")
                  ->orWhere('kelas', 'like', "%{$request->search}%");
            });
        }

        $payments     = $query->paginate(15);
        $pendingCount = Pembayaran::where('status', 'pending')->count();

        return view('admin.verifikasi.index', compact('payments', 'pendingCount'));
    }

    public function verify(Request $request, Pembayaran $payment)
    {
        if ($payment->status !== 'pending') {
            return back()->with('error', 'Pembayaran ini sudah diproses sebelumnya.');
    }

        $payment->update(['status' => 'berhasil']);

    // Sinkron update tagihan_spp
    if ($payment->siswa_id) {
        \App\Models\TagihanSpp::where('siswa_id', $payment->siswa_id)
            ->where('bulan', $payment->bulan)
            ->where('tahun', $payment->tahun)
            ->update(['status' => 'lunas']);
    }

        return redirect()
            ->route('admin.verifikasi.index')
            ->with('success', "Pembayaran {$payment->nama_siswa} bulan {$payment->bulan} berhasil diverifikasi!");
    }

        public function reject(Request $request, Pembayaran $payment)
    {
        $request->validate([
            'rejection_reason' => 'required|string|min:5',
        ],[
            'rejection_reason.required' => 'Alasan penolakan wajib diisi.',
            'rejection_reason.min'      => 'Alasan penolakan minimal 5 karakter.',
        ]);

        if ($payment->status !== 'pending') {
            return back()->with('error', 'Pembayaran ini sudah diproses sebelumnya.');
    }

    $payment->update(['status' => 'ditolak']);

    // Kembalikan status tagihan_spp ke belum_bayar
    if ($payment->siswa_id) {
        \App\Models\TagihanSpp::where('siswa_id', $payment->siswa_id)
            ->where('bulan', $payment->bulan)
            ->where('tahun', $payment->tahun)
            ->update(['status' => 'belum_bayar', 'pembayaran_id' => null]);
    }

    return redirect()
        ->route('admin.verifikasi.index')
        ->with('success', "Pembayaran {$payment->nama_siswa} telah ditolak.");
}
}
