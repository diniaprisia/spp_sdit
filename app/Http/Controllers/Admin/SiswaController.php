<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Siswa;
use Illuminate\Http\Request;

class SiswaController extends Controller
{
    public function index(Request $request)
    {
        $query = Siswa::query();

        // Filter jenjang
        if ($request->jenjang) {
            $query->where('jenjang', $request->jenjang);
        }

        // Filter kelas
        if ($request->kelas) {
            $query->where('kelas', $request->kelas);
        }

        // Search
        if ($request->search) {
            $query->where(function($q) use ($request) {
                $q->where('nama', 'like', "%{$request->search}%")
                  ->orWhere('nisn', 'like', "%{$request->search}%");
            });
        }

        $siswa = $query->orderBy('jenjang')->orderBy('kelas')->orderBy('nama')->paginate(15)->withQueryString();

        // Hitung per jenjang
        $totalTkit  = Siswa::where('jenjang', 'TKIT')->count();
        $totalSdit  = Siswa::where('jenjang', 'SDIT')->count();
        $totalSmpit = Siswa::where('jenjang', 'SMPIT')->count();

        return view('admin.siswa.index', compact('siswa', 'totalTkit', 'totalSdit', 'totalSmpit'));
    }

    public function create()
    {
        return view('admin.siswa.create');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'nisn'            => 'required|string|max:20|unique:siswa,nisn',
            'nama'            => 'required|string|max:100',
            'jenjang'         => 'required|in:TKIT,SDIT,SMPIT',
            'kelas'           => 'required|string|max:10',
            'jenis_kelamin'   => 'required|in:L,P',
            'alamat'          => 'nullable|string',
            'no_hp_orang_tua' => 'nullable|string|max:20',
            'nama_orang_tua'  => 'nullable|string|max:100',
        ], [
            'nisn.required'   => 'NISN wajib diisi.',
            'nisn.unique'     => 'NISN sudah terdaftar.',
            'nama.required'   => 'Nama siswa wajib diisi.',
            'jenjang.required'=> 'Jenjang wajib dipilih.',
            'kelas.required'  => 'Kelas wajib diisi.',
        ]);

        Siswa::create($validated);

        return redirect()->route('admin.siswa.index')
            ->with('success', "Siswa \"{$validated['nama']}\" berhasil ditambahkan!");
    }

    public function show(Siswa $siswa)
    {
        return view('admin.siswa.show', compact('siswa'));
    }

    public function edit(Siswa $siswa)
    {
        return view('admin.siswa.edit', compact('siswa'));
    }

    public function update(Request $request, Siswa $siswa)
    {
        $validated = $request->validate([
            'nisn'            => 'required|string|max:20|unique:siswa,nisn,' . $siswa->id,
            'nama'            => 'required|string|max:100',
            'jenjang'         => 'required|in:TKIT,SDIT,SMPIT',
            'kelas'           => 'required|string|max:10',
            'jenis_kelamin'   => 'required|in:L,P',
            'alamat'          => 'nullable|string',
            'no_hp_orang_tua' => 'nullable|string|max:20',
            'nama_orang_tua'  => 'nullable|string|max:100',
        ]);

        $siswa->update($validated);

        return redirect()->route('admin.siswa.index')
            ->with('success', "Data siswa \"{$siswa->nama}\" berhasil diperbarui!");
    }

    public function destroy(Siswa $siswa)
    {
        $nama = $siswa->nama;
        $siswa->delete();

        return redirect()->route('admin.siswa.index')
            ->with('success', "Siswa \"{$nama}\" berhasil dihapus.");
    }
}
