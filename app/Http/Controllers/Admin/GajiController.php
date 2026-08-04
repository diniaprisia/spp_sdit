<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\SlipGaji;
use App\Models\SlipGajiDetail;
use App\Models\Pengeluaran;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Auth;

class GajiController extends Controller
{
    private array $bulanList = [
        1=>'Januari',2=>'Februari',3=>'Maret',4=>'April',
        5=>'Mei',6=>'Juni',7=>'Juli',8=>'Agustus',
        9=>'September',10=>'Oktober',11=>'November',12=>'Desember'
    ];

    public function index(Request $request)
    {
        $bulan = $request->bulan ?? now()->month;
        $tahun = $request->tahun ?? now()->year;

        $slipGajis = SlipGaji::where('bulan', $bulan)
            ->where('tahun', $tahun)
            ->when($request->unit, fn($q) => $q->where('unit', $request->unit))
            ->when($request->search, fn($q) => $q->where('nama_pegawai', 'like', "%{$request->search}%"))
            ->latest()
            ->paginate(20)
            ->withQueryString();

        $totalGajiBersih    = SlipGaji::where('bulan',$bulan)->where('tahun',$tahun)->sum('gaji_bersih');
        $totalGajiKotor     = SlipGaji::where('bulan',$bulan)->where('tahun',$tahun)->sum('total_pendapatan');
        $totalPotongan      = SlipGaji::where('bulan',$bulan)->where('tahun',$tahun)->sum('total_potongan');
        $jumlahPegawai      = SlipGaji::where('bulan',$bulan)->where('tahun',$tahun)->count();
        $unitList           = SlipGaji::distinct()->pluck('unit')->filter()->values();
        $bulanList          = $this->bulanList;
        $sudahImport        = SlipGaji::where('bulan',$bulan)->where('tahun',$tahun)->exists();

        return view('admin.gaji.index', compact(
            'slipGajis','bulan','tahun','bulanList','unitList',
            'totalGajiBersih','totalGajiKotor','totalPotongan',
            'jumlahPegawai','sudahImport'
        ));
    }

    public function importForm()
    {
        return view('admin.gaji.import', ['bulanList' => $this->bulanList]);
    }

    public function importCsv(Request $request)
   {
        $request->validate([
            'file_csv' => 'required|file|mimes:csv,txt|max:2048',
            'bulan'    => 'required|integer|between:1,12',
            'tahun'    => 'required|integer|min:2020',
            'unit'     => 'required|string',
        ]);

        $bulan = (int) $request->bulan;
        $tahun = (int) $request->tahun;
        $unit  = $request->unit;

        $file   = $request->file('file_csv');
        $path   = $file->getRealPath();
        $handle = fopen($path, 'r');

        // Helper: bersihkan nominal Rp1,000,000 → 1000000
        $cleanNum = function($val) {
            $val = trim($val);
            $val = ltrim($val, "\xEF\xBB\xBF"); // strip BOM
            $val = str_replace(['Rp', 'rp', ' ', ','], '', $val);
            $val = str_replace('.', '', $val);
            $val = str_replace('-', '0', $val);
            return is_numeric($val) ? (int) $val : 0;
        };

        $headers   = null;
        $count     = 0;
        $totalGaji = 0;

        // Index kolom penting
        $idxGajiKotor  = null;
        $idxTotalPot   = null;
        $idxGajiBersih = null;

        DB::transaction(function () use (
            $handle, $bulan, $tahun, $unit,
            &$headers, &$count, &$totalGaji,
            &$idxGajiKotor, &$idxTotalPot, &$idxGajiBersih,
            $cleanNum
        ) {
            while (($row = fgetcsv($handle, 0, ',')) !== false) {

                // Bersihkan BOM dari kolom pertama
                if (isset($row[0])) {
                    $row[0] = ltrim($row[0], "\xEF\xBB\xBF");
                }

                $col0 = trim($row[0] ?? '');

                // Cari baris header (baris yang kolom pertamanya = "No")
                if (!$headers) {
                    if ($col0 === 'No') {
                        $headers = [];
                        foreach ($row as $i => $h) {
                            $h = trim($h);
                            $headers[$i] = $h;
                            $hLower = strtolower($h);
                            if (str_contains($hLower, 'gaji kotor'))     $idxGajiKotor  = $i;
                            if (str_contains($hLower, 'total potongan')) $idxTotalPot   = $i;
                            if (str_contains($hLower, 'gaji bersih'))    $idxGajiBersih = $i;
                        }
                    }
                    continue;
                }

                // Skip baris kosong, TOTAL, atau non-numerik di kolom No
                if (empty($col0) || strtoupper($col0) === 'TOTAL') continue;
                if (!is_numeric($col0)) continue;

                $nama       = trim($row[1] ?? '');
                $jabatan    = trim($row[2] ?? '');
                $noRek      = trim($row[3] ?? '');
                $gajiPokok  = $cleanNum($row[4] ?? '0');
                $gajiKotor  = $idxGajiKotor  !== null ? $cleanNum($row[$idxGajiKotor]  ?? '0') : 0;
                $totalPot   = $idxTotalPot   !== null ? $cleanNum($row[$idxTotalPot]   ?? '0') : 0;
                $gajiBersih = $idxGajiBersih !== null ? $cleanNum($row[$idxGajiBersih] ?? '0') : 0;

                if (empty($nama)) continue;

                $slip = SlipGaji::create([
                    'nama_pegawai'     => $nama,
                    'jabatan'          => $jabatan,
                    'unit'             => $unit,
                    'no_rekening'      => $noRek,
                    'id_pegawai'       => 0,
                    'bulan'            => $bulan,
                    'tahun'            => $tahun,
                    'gaji_pokok'       => $gajiPokok,
                    'total_pendapatan' => $gajiKotor,
                    'total_potongan'   => $totalPot,
                    'gaji_bersih'      => $gajiBersih,
                ]);

                // Simpan detail komponen — skip kolom non-nominal
                $skipKolom = ['no','nama','jabatan','no rekening','kehadiran','sop','sisa pinjaman','dll',''];
                foreach ($headers as $i => $h) {
                    if (in_array(strtolower($h), $skipKolom)) continue;
                    if ($i === $idxGajiKotor || $i === $idxTotalPot || $i === $idxGajiBersih) continue;
                    $nominal = $cleanNum($row[$i] ?? '0');
                    if ($nominal <= 0 || empty($h)) continue;

                    SlipGajiDetail::create([
                        'id_slip_gaji'     => $slip->id,
                        'id_komponen_gaji' => null,
                        'nama_komponen'    => $h,
                        'nominal'          => $nominal,
                    ]);
                }

                $totalGaji += $gajiBersih;
                $count++;
            }
        });

        fclose($handle);

        if ($count > 0) {
            // Hapus data duplikat lama kalau ada
            Pengeluaran::where('judul', "Gaji Pegawai {$unit} - {$this->bulanList[$bulan]} {$tahun}")->delete();

            Pengeluaran::create([
                'judul'      => "Gaji Pegawai {$unit} - {$this->bulanList[$bulan]} {$tahun}",
                'kategori'   => 'Gaji',
                'jumlah'     => $totalGaji,
                'tanggal'    => now()->format('Y') . '-' . str_pad($bulan, 2, '0', STR_PAD_LEFT) . '-25',
                'keterangan' => "Import dari CSV. Total {$count} pegawai unit {$unit}.",
                'created_by' => Auth::id(),
            ]);
        }

        // Hapus baris debug log
        return redirect()->route('admin.gaji.index', ['bulan' => $bulan, 'tahun' => $tahun])
            ->with('success', "Berhasil import {$count} data gaji unit {$unit} dan otomatis tercatat sebagai pengeluaran!");
  }

    public function show(SlipGaji $gaji)
    {
        $gaji->load('details');
        $bulanList = $this->bulanList;
        return view('admin.gaji.show', compact('gaji','bulanList'));
    }

    public function destroy(SlipGaji $gaji)
    {
        $gaji->delete();
        return back()->with('success', 'Data gaji berhasil dihapus.');
    }

    public function edit(SlipGaji $gaji)
    {
        $gaji->load('details');
        $bulanList = $this->bulanList;
        return view('admin.gaji.edit', compact('gaji','bulanList'));
    }

    public function update(Request $request, SlipGaji $gaji)
    {
        $request->validate([
            'nama_pegawai'     => 'required|string',
            'jabatan'          => 'nullable|string',
            'no_rekening'      => 'nullable|string',
            'gaji_pokok'       => 'required|numeric|min:0',
            'komponen_nama.*'  => 'nullable|string',
            'komponen_nominal.*' => 'nullable|numeric|min:0',
        ]);

        // Hitung total dari komponen
        $totalPendapatan = 0;
        $totalPotongan   = 0;

        $komponenPotongan = ['sosial','sispen','voucher','apresiasi','pulsa','sanksi','tidak hadir','sop','pinjaman','potongan'];

        if ($request->komponen_nama) {
            foreach ($request->komponen_nama as $i => $nama) {
                if (empty(trim($nama ?? ''))) continue;
                $nominal = $request->komponen_nominal[$i] ?? 0;
                $tipe    = $request->komponen_tipe[$i] ?? 'pendapatan';
                if ($tipe == 'potongan') {
                    $totalPotongan += $nominal;
                } else {
                    $totalPendapatan += $nominal;
                }
            }
        }

        $totalPendapatan += $request->gaji_pokok;
        $gajiBersih       = $totalPendapatan - $totalPotongan;

        $gaji->update([
            'nama_pegawai'     => $request->nama_pegawai,
            'jabatan'          => $request->jabatan,
            'no_rekening'      => $request->no_rekening,
            'gaji_pokok'       => $request->gaji_pokok,
            'total_pendapatan' => $totalPendapatan,
            'total_potongan'   => $totalPotongan,
            'gaji_bersih'      => $gajiBersih,
        ]);

        // Hapus detail lama lalu simpan yang baru
        $gaji->details()->delete();

        if ($request->komponen_nama) {
            foreach ($request->komponen_nama as $i => $nama) {
                if (empty(trim($nama ?? ''))) continue;
                $nominal = $request->komponen_nominal[$i] ?? 0;
                if ($nominal <= 0) continue;

                SlipGajiDetail::create([
                    'id_slip_gaji'     => $gaji->id,
                    'id_komponen_gaji' => null,
                    'nama_komponen'    => trim($nama),
                    'nominal'          => $nominal,
                ]);
            }
        }

        return redirect()->route('admin.gaji.show', $gaji)
            ->with('success', "Data gaji {$gaji->nama_pegawai} berhasil diperbarui!");
    }

    public function create()
    {
        $bulanList = $this->bulanList;
        return view('admin.gaji.create', compact('bulanList'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'nama_pegawai' => 'required|string',
            'jabatan'      => 'nullable|string',
            'unit'         => 'required|in:TKIT,SDIT KOPAJA,SDIT ZUAMA,SMPIT',
            'no_rekening'  => 'nullable|string',
            'bulan'        => 'required|integer|between:1,12',
            'tahun'        => 'required|integer|min:2020',
            'gaji_pokok'   => 'required|numeric|min:0',
            'komponen_nama.*'    => 'nullable|string',
            'komponen_nominal.*' => 'nullable|numeric|min:0',
            'komponen_tipe.*'    => 'nullable|in:pendapatan,potongan',
        ]);

        $totalPendapatan = (int) $request->gaji_pokok;
        $totalPotongan   = 0;

        if ($request->komponen_nama) {
            foreach ($request->komponen_nama as $i => $nama) {
                if (empty(trim($nama ?? ''))) continue;
                $nominal = (int) ($request->komponen_nominal[$i] ?? 0);
                $tipe    = $request->komponen_tipe[$i] ?? 'pendapatan';
                if ($tipe == 'potongan') $totalPotongan   += $nominal;
                else                     $totalPendapatan += $nominal;
            }
        }

        $gajiBersih = $totalPendapatan - $totalPotongan;

        $gaji = SlipGaji::create([
            'nama_pegawai'     => $request->nama_pegawai,
            'jabatan'          => $request->jabatan,
            'unit'             => $request->unit,
            'no_rekening'      => $request->no_rekening,
            'id_pegawai'       => 0,
            'bulan'            => (int) $request->bulan,
            'tahun'            => (int) $request->tahun,
            'gaji_pokok'       => (int) $request->gaji_pokok,
            'total_pendapatan' => $totalPendapatan,
            'total_potongan'   => $totalPotongan,
            'gaji_bersih'      => $gajiBersih,
        ]);

        if ($request->komponen_nama) {
            foreach ($request->komponen_nama as $i => $nama) {
                if (empty(trim($nama ?? ''))) continue;
                $nominal = (int) ($request->komponen_nominal[$i] ?? 0);
                if ($nominal <= 0) continue;

                SlipGajiDetail::create([
                    'id_slip_gaji'     => $gaji->id,
                    'id_komponen_gaji' => null,
                    'nama_komponen'    => trim($nama),
                    'nominal'          => $nominal,
                ]);
            }
        }

        return redirect()->route('admin.gaji.show', $gaji)
            ->with('success', "Slip gaji {$gaji->nama_pegawai} berhasil ditambahkan!");
    }
}
