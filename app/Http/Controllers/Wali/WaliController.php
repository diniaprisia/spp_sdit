<?php

namespace App\Http\Controllers\Wali;

use App\Http\Controllers\Controller;
use App\Models\Pembayaran;
use App\Models\Siswa;
use App\Models\TagihanSpp;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\Storage;
use App\Mail\NotifikasiPembayaran;
use Illuminate\Support\Facades\Log;

class WaliController extends Controller
{
    public function dashboard()
    {
        $user = Auth::user();
        if ($user->role !== 'wali') {
            return redirect('/')->with('error', 'Akses ditolak.');
        }

        $siswa = $user->siswa_id ? Siswa::find($user->siswa_id) : null;

        $tagihans = $siswa
            ? TagihanSpp::with('details')->where('siswa_id', $siswa->id)
                ->orderByDesc('tahun')
                ->orderByRaw("FIELD(bulan,'Januari','Februari','Maret','April','Mei','Juni','Juli','Agustus','September','Oktober','November','Desember')")
                ->get()
            : collect();

        $riwayat = $siswa
            ? Pembayaran::where('siswa_id', $user->siswa_id)
                ->latest()
                ->get()
                ->map(function($p) {
                    $tagihan = TagihanSpp::where('siswa_id', $p->siswa_id)
                        ->where('bulan', $p->bulan)
                        ->where('tahun', $p->tahun)
                        ->first();
                    if ($tagihan && $tagihan->status == 'lunas') {
                        $p->status = 'berhasil';
                    }
                    return $p;
                })
            : collect();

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

        $tagihans = TagihanSpp::with('details')->where('siswa_id', $siswa->id)
            ->where(function($q) {
                $q->where('status', 'belum_bayar')
                  ->orWhere(function($q2) {
                      $q2->whereIn('status', ['menunggu_verifikasi','lunas'])
                         ->whereHas('details');
                  });
            })
            ->get();

        $sudahBayarItems = [];

        $bankSettings = DB::table('settings')
            ->whereIn('key',['bank_bni','bank_bri','bank_mandiri'])
            ->get()->keyBy('key');

        return view('wali.bayar-spp', compact('siswa','tagihans','bankSettings','sudahBayarItems'));
    }

    public function storeSpp(Request $request)
    {
        $request->validate([
            'tagihan_id'     => 'required|exists:tagihan_spp,id',
            'bukti_transfer' => 'required|image|mimes:jpg,jpeg,png|max:2048',
        ],[
            'tagihan_id.required'     => 'Pilih tagihan yang ingin dibayar.',
            'bukti_transfer.required' => 'Foto bukti transfer wajib diupload.',
            'bukti_transfer.image'    => 'File harus berupa gambar.',
            'bukti_transfer.mimes'    => 'Format file harus JPG atau PNG.',
            'bukti_transfer.max'      => 'Ukuran file maksimal 2MB.',
        ]);

        $tagihan = TagihanSpp::with('siswa','details')->findOrFail($request->tagihan_id);
        $user    = Auth::user();

        if ($tagihan->siswa_id !== $user->siswa_id) {
            abort(403);
        }

        if (in_array($tagihan->status, ['menunggu_verifikasi','lunas'])) {
            return back()->with('error','Tagihan ini sudah dibayar atau sedang diverifikasi.');
        }

        // Simpan file bukti transfer
        $buktiPath = $request->file('bukti_transfer')->store('bukti_transfer', 'public');

        $totalItem   = $tagihan->details->sum('jumlah');
        $jumlahBayar = $tagihan->jumlah + $totalItem;

        $pembayaran = Pembayaran::create([
            'siswa_id'       => $tagihan->siswa_id,
            'nama_siswa'     => $tagihan->siswa->nama,
            'kelas'          => $tagihan->siswa->kelas,
            'bulan'          => $tagihan->bulan,
            'tahun'          => $tagihan->tahun,
            'jumlah_bayar'   => $jumlahBayar,
            'bukti_transfer' => $buktiPath,
            'status'         => 'pending',
        ]);

        $tagihan->update([
            'status'        => 'menunggu_verifikasi',
            'pembayaran_id' => $pembayaran->id,
        ]);

        try {
            $admin = \App\Models\User::where('role','admin')->first();
            if ($admin && $admin->email) {
                Mail::to($admin->email)
                    ->send(new NotifikasiPembayaran(
                        $pembayaran,
                        $tagihan->siswa,
                        $tagihan
                    ));
            }
        } catch (\Exception $e) {
            Log::error('Gagal kirim email: ' . $e->getMessage());
        }

        return redirect()->route('wali.dashboard')
            ->with('success','Bukti transfer berhasil dikirim! Admin akan segera memverifikasi.');
    }

    public function riwayat()
    {
        $user    = Auth::user();
        $siswa   = $user->siswa_id ? Siswa::find($user->siswa_id) : null;
        $riwayat = $siswa
            ? Pembayaran::where('siswa_id', $user->siswa_id)->latest()->get()
            : collect();

        return view('wali.riwayat', compact('riwayat','siswa'));
    }

    public function formBayarAwal()
    {
        $user  = Auth::user();
        $siswa = $user->siswa_id ? Siswa::find($user->siswa_id) : null;

        if (!$siswa) {
            return redirect()->route('wali.dashboard')
                ->with('error','Data siswa belum terhubung. Hubungi admin.');
        }

        $bulanList = [
            1=>'Januari',2=>'Februari',3=>'Maret',4=>'April',
            5=>'Mei',6=>'Juni',7=>'Juli',8=>'Agustus',
            9=>'September',10=>'Oktober',11=>'November',12=>'Desember'
        ];

        $sudahAda = TagihanSpp::where('siswa_id', $siswa->id)->pluck('bulan')->toArray();
        $biaya    = TagihanSpp::getBiayaByJenjang($siswa->jenjang);

        $bankSettings = DB::table('settings')
            ->whereIn('key',['bank_bni','bank_bri','bank_mandiri'])
            ->get()->keyBy('key');

        return view('wali.bayar-awal', compact('siswa','bulanList','sudahAda','biaya','bankSettings'));
    }

    public function storeBayarAwal(Request $request)
    {
        $request->validate([
            'bulan'          => 'required|integer|between:1,12',
            'tahun'          => 'required|integer|min:2020',
            'bukti_transfer' => 'required|image|mimes:jpg,jpeg,png|max:2048',
        ],[
            'bulan.required'          => 'Bulan wajib dipilih.',
            'tahun.required'          => 'Tahun wajib dipilih.',
            'bukti_transfer.required' => 'Foto bukti transfer wajib diupload.',
            'bukti_transfer.image'    => 'File harus berupa gambar.',
            'bukti_transfer.mimes'    => 'Format file harus JPG atau PNG.',
            'bukti_transfer.max'      => 'Ukuran file maksimal 2MB.',
        ]);

        $user  = Auth::user();
        $siswa = Siswa::findOrFail($user->siswa_id);

        $bulanList = [
            1=>'Januari',2=>'Februari',3=>'Maret',4=>'April',
            5=>'Mei',6=>'Juni',7=>'Juli',8=>'Agustus',
            9=>'September',10=>'Oktober',11=>'November',12=>'Desember'
        ];

        $namaBulan = $bulanList[$request->bulan];
        $tahun     = $request->tahun;

        $tagihan = TagihanSpp::where('siswa_id', $siswa->id)
            ->where('bulan', $namaBulan)
            ->where('tahun', $tahun)
            ->first();

        if (!$tagihan) {
            $biaya   = TagihanSpp::getBiayaByJenjang($siswa->jenjang);
            $tagihan = TagihanSpp::create([
                'siswa_id' => $siswa->id,
                'bulan'    => $namaBulan,
                'tahun'    => $tahun,
                'jumlah'   => $biaya,
                'status'   => 'belum_bayar',
            ]);
        }

        if (in_array($tagihan->status, ['menunggu_verifikasi','lunas'])) {
            return back()->with('error',"Tagihan bulan {$namaBulan} {$tahun} sudah dibayar atau sedang diverifikasi.");
        }

        // Simpan file bukti transfer
        $buktiPath = $request->file('bukti_transfer')->store('bukti_transfer', 'public');

        $pembayaran = Pembayaran::create([
            'siswa_id'       => $siswa->id,
            'nama_siswa'     => $siswa->nama,
            'kelas'          => $siswa->kelas,
            'bulan'          => $namaBulan,
            'tahun'          => $tahun,
            'jumlah_bayar'   => $tagihan->jumlah,
            'bukti_transfer' => $buktiPath,
            'status'         => 'pending',
        ]);

        $tagihan->update([
            'status'        => 'menunggu_verifikasi',
            'pembayaran_id' => $pembayaran->id,
        ]);

        try {
            $admin = \App\Models\User::where('role','admin')->first();
            if ($admin && $admin->email) {
                Mail::to($admin->email)
                    ->send(new NotifikasiPembayaran(
                        $pembayaran,
                        $siswa,
                        $tagihan
                    ));
            }
        } catch (\Exception $e) {
            Log::error('Gagal kirim email bayar awal: ' . $e->getMessage());
        }

        return redirect()->route('wali.dashboard')
            ->with('success',"Bukti transfer bulan {$namaBulan} {$tahun} berhasil dikirim! Admin akan segera memverifikasi.");
    }
}
