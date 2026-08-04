<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Guru;
use Illuminate\Http\Request;

class GuruController extends Controller
{
    public function index(Request $request)
    {
        $query = Guru::latest();

        if ($request->unit)   $query->where('unit', $request->unit);
        if ($request->status) $query->where('status', $request->status);
        if ($request->search) {
            $query->where(function($q) use ($request) {
                $q->where('nama', 'like', "%{$request->search}%")
                  ->orWhere('jabatan', 'like', "%{$request->search}%")
                  ->orWhere('nip', 'like', "%{$request->search}%");
            });
        }

        $gurus        = $query->paginate(15)->withQueryString();
        $totalAktif   = Guru::where('status','aktif')->count();
        $totalTkit    = Guru::where('unit','TKIT')->where('status','aktif')->count();
        $totalSdit    = Guru::where('unit','SDIT')->where('status','aktif')->count();
        $totalSmpit   = Guru::where('unit','SMPIT')->where('status','aktif')->count();

        return view('admin.guru.index', compact(
            'gurus','totalAktif','totalTkit','totalSdit','totalSmpit'
        ));
    }

    public function create()
    {
        return view('admin.guru.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'nama'                => 'required|string|max:200',
            'nip'                 => 'nullable|string|unique:gurus,nip',
            'jabatan'             => 'required|string|max:100',
            'unit'                => 'required|in:TKIT,SDIT,SMPIT,Umum',
            'jenis_kelamin'       => 'required|in:L,P',
            'no_hp'               => 'nullable|string|max:20',
            'alamat'              => 'nullable|string',
            'pendidikan_terakhir' => 'nullable|string|max:100',
            'tanggal_masuk'       => 'nullable|date',
            'status'              => 'required|in:aktif,nonaktif',
        ],[
            'nama.required'    => 'Nama wajib diisi.',
            'jabatan.required' => 'Jabatan wajib diisi.',
            'unit.required'    => 'Unit wajib dipilih.',
        ]);

        Guru::create($request->only([
            'nama','nip','jabatan','unit','jenis_kelamin',
            'no_hp','alamat','pendidikan_terakhir','tanggal_masuk','status'
        ]));

        return redirect()->route('admin.guru.index')
            ->with('success', 'Data guru berhasil ditambahkan!');
    }

    public function edit(Guru $guru)
    {
        return view('admin.guru.edit', compact('guru'));
    }

    public function update(Request $request, Guru $guru)
    {
        $request->validate([
            'nama'                => 'required|string|max:200',
            'nip'                 => 'nullable|string|unique:gurus,nip,'.$guru->id,
            'jabatan'             => 'required|string|max:100',
            'unit'                => 'required|in:TKIT,SDIT,SMPIT,Umum',
            'jenis_kelamin'       => 'required|in:L,P',
            'no_hp'               => 'nullable|string|max:20',
            'alamat'              => 'nullable|string',
            'pendidikan_terakhir' => 'nullable|string|max:100',
            'tanggal_masuk'       => 'nullable|date',
            'status'              => 'required|in:aktif,nonaktif',
        ]);

        $guru->update($request->only([
            'nama','nip','jabatan','unit','jenis_kelamin',
            'no_hp','alamat','pendidikan_terakhir','tanggal_masuk','status'
        ]));

        return redirect()->route('admin.guru.index')
            ->with('success', 'Data guru berhasil diperbarui!');
    }

    public function destroy(Guru $guru)
    {
        $nama = $guru->nama;
        $guru->delete();
        return redirect()->route('admin.guru.index')
            ->with('success', "Data guru \"{$nama}\" berhasil dihapus.");
    }

    public function show(Guru $guru)
    {
        return view('admin.guru.show', compact('guru'));
    }
}
