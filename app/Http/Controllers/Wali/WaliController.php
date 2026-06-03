<?php

namespace App\Http\Controllers\Wali;

use App\Http\Controllers\Controller;
use App\Models\Pembayaran;
use App\Models\Siswa;
use App\Models\TagihanSpp;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class WaliController extends Controller
{
    public function dashboard()
    {
        $user  = Auth::user();
        $siswa = $user->siswa_id ? Siswa::find($user->siswa_id) : null;

        $tagihans = $siswa
            ? TagihanSpp::where('siswa_id', $siswa->id)
                ->orderByDesc('tahun')
                ->orderByRaw("FIELD(bulan,'Januari','Februari','Maret','April','Mei','Juni','Juli','Agustus','September','Oktober','November','Desember')")
                ->get()
            : collect();

        $riwayat      = $siswa ? Pembayaran::where('siswa_id', $siswa->id)->latest()->get() : collect();
        $totalLunas   = $tagihans->where('status','lunas')->count();
        $totalPending = $tagihans->where('status','menunggu_verifikasi')->count();
        $totalBelum   = $tagihans->where('status','belum_bayar')->count();

        return view('wali.dashboard', compact(
            'user','siswa','tagihans','riwayat',
            'totalLunas','totalPending','totalBelum'
        ));
    }

    public function formSpp()
    {
        $user  = Auth::user();
        $siswa = $user->siswa_id ? Siswa::find($user->siswa_id) : null;

        if (!$siswa) {
            return redirect()->route('wali.dashboard')
                ->with('error','Data siswa belum terhubung. Hubungi admin.');
        }

        $tagihans = TagihanSpp::where('siswa_id', $siswa->id)
            ->where('status','belum_bayar')
            ->get();

        $bankSettings = DB::table('settings')
            ->whereIn('key',['bank_bni','bank_bri','bank_mandiri'])
            ->get()->keyBy('key');

        return view('wali.bayar-spp', compact('siswa','tagihans','bankSettings'));
    }

    public function storeSpp(Request $request)
    {
        $request->validate([
            'tagihan_id'     => 'required|exists:tagihan_spp,id',
            'bukti_transfer' => 'required|image|mimes:jpg,jpeg,png|max:2048',
        ],[
            'tagihan_id.required'     => 'Pilih tagihan yang ingin dibayar.',
            'bukti_transfer.required' => 'Bukti transfer wajib diupload.',
            'bukti_transfer.image'    => 'File harus berupa gambar.',
            'bukti_transfer.max'      => 'Ukuran file maksimal 2MB.',
        ]);

        $tagihan = TagihanSpp::with('siswa')->findOrFail($request->tagihan_id);

        if (in_array($tagihan->status, ['menunggu_verifikasi','lunas'])) {
            return back()->with('error','Tagihan ini sudah dibayar atau sedang diverifikasi.');
        }

        $file     = $request->file('bukti_transfer');
        $namaFile = time() . '_' . $file->getClientOriginalName();
        $file->move(public_path('bukti_pembayaran'), $namaFile);

        $pembayaran = Pembayaran::create([
            'siswa_id'       => $tagihan->siswa_id,
            'nama_siswa'     => $tagihan->siswa->nama,
            'kelas'          => $tagihan->siswa->kelas,
            'bulan'          => $tagihan->bulan,
            'tahun'          => $tagihan->tahun,
            'jumlah_bayar'   => $tagihan->jumlah,
            'bukti_transfer' => $namaFile,
            'status'         => 'pending',
        ]);

        $tagihan->update([
            'status'        => 'menunggu_verifikasi',
            'pembayaran_id' => $pembayaran->id,
        ]);

        return redirect()->route('wali.dashboard')
            ->with('success','Bukti transfer berhasil dikirim! Menunggu verifikasi admin.');
    }

    public function riwayat()
    {
        $user    = Auth::user();
        $siswa   = $user->siswa_id ? Siswa::find($user->siswa_id) : null;
        $riwayat = $siswa ? Pembayaran::where('siswa_id', $user->siswa_id)->latest()->get() : collect();

        return view('wali.riwayat', compact('riwayat','siswa'));
    }
}
