<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Models\Siswa;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;

class RegisterController extends Controller
{
    public function showForm()
    {
        return view('auth.register');
    }

    public function cariSiswa(Request $request)
    {
        $request->validate([
            'nisn' => 'required|string',
        ],[
            'nisn.required' => 'NISN wajib diisi.',
        ]);

        $siswa = Siswa::where('nisn', $request->nisn)
            ->where('status', 'aktif')
            ->first();

        if (!$siswa) {
            return back()->with('error', 'NISN tidak ditemukan atau siswa tidak aktif. Hubungi admin sekolah.');
        }

        // Cek apakah sudah ada akun untuk siswa ini
        $sudahAda = User::where('siswa_id', $siswa->id)->exists();
        if ($sudahAda) {
            return back()->with('error', 'Akun untuk siswa ini sudah terdaftar. Silakan login atau hubungi admin.');
        }

        return view('auth.register', compact('siswa'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'siswa_id' => 'required|exists:siswa,id',
            'name'     => 'required|string|max:100',
            'username' => 'required|string|unique:users,username|min:4|max:30',
            'password' => 'required|string|min:6|confirmed',
        ],[
            'name.required'      => 'Nama wajib diisi.',
            'username.required'  => 'Username wajib diisi.',
            'username.unique'    => 'Username sudah dipakai, pilih yang lain.',
            'username.min'       => 'Username minimal 4 karakter.',
            'password.required'  => 'Password wajib diisi.',
            'password.min'       => 'Password minimal 6 karakter.',
            'password.confirmed' => 'Konfirmasi password tidak cocok.',
        ]);

        // Double check siswa belum punya akun
        $sudahAda = User::where('siswa_id', $request->siswa_id)->exists();
        if ($sudahAda) {
            return back()->with('error', 'Akun untuk siswa ini sudah terdaftar.');
        }

        $siswa = Siswa::findOrFail($request->siswa_id);

        $user = User::create([
            'name'     => $request->name,
            'username' => $request->username,
            'email'    => $request->username . '@wali.sditjuara.sch.id',
            'password' => Hash::make($request->password),
            'role'     => 'wali',
            'siswa_id' => $siswa->id,
        ]);

        Auth::login($user);

        return redirect()->route('wali.dashboard')
            ->with('success', 'Akun berhasil dibuat! Selamat datang, ' . $user->name . '!');
    }
}
