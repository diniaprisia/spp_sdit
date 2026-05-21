<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Ekskul;
use Illuminate\Http\Request;

class EkskulController extends Controller
{
    public function index()
    {
        $ekskul = Ekskul::all();
        return view('admin.ekskul.index', compact('ekskul'));
    }

    public function create()
    {
        return view('admin.ekskul.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'nama_ekskul' => 'required|string|max:100',
            'biaya'       => 'required|numeric|min:0',
            'jadwal'      => 'nullable|string|max:100',
            'pelatih'     => 'nullable|string|max:100',
        ], [
            'nama_ekskul.required' => 'Nama ekskul wajib diisi.',
            'biaya.required'       => 'Biaya wajib diisi.',
            'biaya.numeric'        => 'Biaya harus berupa angka.',
        ]);

        Ekskul::create($request->only('nama_ekskul', 'biaya', 'jadwal', 'pelatih'));

        return redirect()->route('admin.ekskul.index')
            ->with('success', "Ekskul \"{$request->nama_ekskul}\" berhasil ditambahkan!");
    }

    public function edit(Ekskul $ekskul)
    {
        return view('admin.ekskul.edit', compact('ekskul'));
    }

    public function update(Request $request, Ekskul $ekskul)
    {
        $request->validate([
            'nama_ekskul' => 'required|string|max:100',
            'biaya'       => 'required|numeric|min:0',
            'jadwal'      => 'nullable|string|max:100',
            'pelatih'     => 'nullable|string|max:100',
        ]);

        $ekskul->update($request->only('nama_ekskul', 'biaya', 'jadwal', 'pelatih'));

        return redirect()->route('admin.ekskul.index')
            ->with('success', "Ekskul \"{$ekskul->nama_ekskul}\" berhasil diperbarui!");
    }

    public function destroy(Ekskul $ekskul)
    {
        $nama = $ekskul->nama_ekskul;
        $ekskul->delete();

        return redirect()->route('admin.ekskul.index')
            ->with('success', "Ekskul \"{$nama}\" berhasil dihapus.");
    }
}
