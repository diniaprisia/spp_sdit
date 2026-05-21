<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Pengeluaran;
use App\Models\Pembayaran;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;

class PengeluaranController extends Controller
{
    public function index(Request $request)
    {
        $query = Pengeluaran::with('createdBy')->latest();

        // Filter bulan & tahun
        $bulan = $request->bulan ?? now()->month;
        $tahun = $request->tahun ?? now()->year;

        $query->whereMonth('tanggal', $bulan)->whereYear('tanggal', $tahun);

        // Filter kategori
        if ($request->kategori) {
            $query->where('kategori', $request->kategori);
        }

        // Search
        if ($request->search) {
            $query->where(function($q) use ($request) {
                $q->where('judul', 'like', "%{$request->search}%")
                  ->orWhere('kategori', 'like', "%{$request->search}%")
                  ->orWhere('keterangan', 'like', "%{$request->search}%");
            });
        }

        $pengeluarans = $query->paginate(15)->withQueryString();

        // Total pengeluaran bulan ini
        $totalBulanIni = Pengeluaran::whereMonth('tanggal', $bulan)
                            ->whereYear('tanggal', $tahun)
                            ->sum('jumlah');

        // Total pemasukan bulan ini (dari pembayaran)
        $bulanList = [
            1=>'Januari',2=>'Februari',3=>'Maret',4=>'April',
            5=>'Mei',6=>'Juni',7=>'Juli',8=>'Agustus',
            9=>'September',10=>'Oktober',11=>'November',12=>'Desember'
        ];
        $totalPemasukan = Pembayaran::where('bulan', $bulanList[$bulan])
                            ->where('status', 'berhasil')
                            ->sum('jumlah_bayar');

        $saldo = $totalPemasukan - $totalBulanIni;

        // Daftar kategori yang sudah pernah dipakai
        $kategoriList = Pengeluaran::distinct()->pluck('kategori')->sort()->values();

        return view('admin.pengeluaran.index', compact(
            'pengeluarans', 'bulan', 'tahun', 'bulanList',
            'totalBulanIni', 'totalPemasukan', 'saldo', 'kategoriList'
        ));
    }

    public function create()
    {
        $kategoriList = Pengeluaran::distinct()->pluck('kategori')->sort()->values();
        return view('admin.pengeluaran.create', compact('kategoriList'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'judul'      => 'required|string|max:200',
            'kategori'   => 'required|string|max:100',
            'jumlah'     => 'required|numeric|min:1000',
            'tanggal'    => 'required|date',
            'keterangan' => 'nullable|string',
            'bukti'      => 'nullable|image|mimes:jpg,jpeg,png|max:2048',
        ], [
            'judul.required'    => 'Judul pengeluaran wajib diisi.',
            'kategori.required' => 'Kategori wajib diisi.',
            'jumlah.required'   => 'Jumlah wajib diisi.',
            'jumlah.numeric'    => 'Jumlah harus berupa angka.',
            'tanggal.required'  => 'Tanggal wajib diisi.',
            'bukti.image'       => 'Bukti harus berupa gambar.',
            'bukti.max'         => 'Ukuran foto maksimal 2MB.',
        ]);

        $buktiPath = null;
        if ($request->hasFile('bukti')) {
            $file      = $request->file('bukti');
            $namaFile  = time() . '_' . $file->getClientOriginalName();
            $file->move(public_path('bukti_pengeluaran'), $namaFile);
            $buktiPath = $namaFile;
        }

        Pengeluaran::create([
            'judul'      => $validated['judul'],
            'kategori'   => $validated['kategori'],
            'jumlah'     => $validated['jumlah'],
            'tanggal'    => $validated['tanggal'],
            'keterangan' => $validated['keterangan'] ?? null,
            'bukti'      => $buktiPath,
            'created_by' => Auth::id(),
        ]);

        return redirect()->route('admin.pengeluaran.index')
            ->with('success', 'Pengeluaran berhasil ditambahkan!');
    }

    public function edit(Pengeluaran $pengeluaran)
    {
        $kategoriList = Pengeluaran::distinct()->pluck('kategori')->sort()->values();
        return view('admin.pengeluaran.edit', compact('pengeluaran', 'kategoriList'));
    }

    public function update(Request $request, Pengeluaran $pengeluaran)
    {
        $validated = $request->validate([
            'judul'      => 'required|string|max:200',
            'kategori'   => 'required|string|max:100',
            'jumlah'     => 'required|numeric|min:1000',
            'tanggal'    => 'required|date',
            'keterangan' => 'nullable|string',
            'bukti'      => 'nullable|image|mimes:jpg,jpeg,png|max:2048',
        ]);

        $buktiPath = $pengeluaran->bukti;
        if ($request->hasFile('bukti')) {
            // Hapus bukti lama
            if ($buktiPath && file_exists(public_path('bukti_pengeluaran/' . $buktiPath))) {
                unlink(public_path('bukti_pengeluaran/' . $buktiPath));
            }
            $file     = $request->file('bukti');
            $namaFile = time() . '_' . $file->getClientOriginalName();
            $file->move(public_path('bukti_pengeluaran'), $namaFile);
            $buktiPath = $namaFile;
        }

        $pengeluaran->update([
            'judul'      => $validated['judul'],
            'kategori'   => $validated['kategori'],
            'jumlah'     => $validated['jumlah'],
            'tanggal'    => $validated['tanggal'],
            'keterangan' => $validated['keterangan'] ?? null,
            'bukti'      => $buktiPath,
        ]);

        return redirect()->route('admin.pengeluaran.index')
            ->with('success', 'Pengeluaran berhasil diperbarui!');
    }

    public function destroy(Pengeluaran $pengeluaran)
    {
        if ($pengeluaran->bukti && file_exists(public_path('bukti_pengeluaran/' . $pengeluaran->bukti))) {
            unlink(public_path('bukti_pengeluaran/' . $pengeluaran->bukti));
        }
        $judul = $pengeluaran->judul;
        $pengeluaran->delete();

        return redirect()->route('admin.pengeluaran.index')
            ->with('success', "Pengeluaran \"{$judul}\" berhasil dihapus.");
    }

    // Laporan pengeluaran
    public function laporan(Request $request)
    {
        $bulanList = [
            1=>'Januari',2=>'Februari',3=>'Maret',4=>'April',
            5=>'Mei',6=>'Juni',7=>'Juli',8=>'Agustus',
            9=>'September',10=>'Oktober',11=>'November',12=>'Desember'
        ];

        $tahun = $request->tahun ?? now()->year;

        // Data per bulan untuk chart
        $dataPerBulan = [];
        for ($i = 1; $i <= 12; $i++) {
            $dataPerBulan[$i] = [
                'bulan'       => $bulanList[$i],
                'pengeluaran' => Pengeluaran::whereMonth('tanggal', $i)
                                    ->whereYear('tanggal', $tahun)
                                    ->sum('jumlah'),
                'pemasukan'   => Pembayaran::where('bulan', $bulanList[$i])
                                    ->where('status', 'berhasil')
                                    ->sum('jumlah_bayar'),
            ];
        }

        // Per kategori tahun ini
        $perKategori = Pengeluaran::whereYear('tanggal', $tahun)
                        ->selectRaw('kategori, SUM(jumlah) as total')
                        ->groupBy('kategori')
                        ->orderByDesc('total')
                        ->get();

        $totalPengeluaranTahun = Pengeluaran::whereYear('tanggal', $tahun)->sum('jumlah');
        $totalPemasukanTahun   = Pembayaran::where('status', 'berhasil')->sum('jumlah_bayar');

        return view('admin.pengeluaran.laporan', compact(
            'dataPerBulan', 'perKategori', 'tahun', 'bulanList',
            'totalPengeluaranTahun', 'totalPemasukanTahun'
        ));
    }
}
