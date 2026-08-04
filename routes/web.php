<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Auth\LoginController;
use App\Http\Controllers\Auth\RegisterController;
use App\Http\Controllers\Admin\DashboardController;
use App\Http\Controllers\Admin\SiswaController;
use App\Http\Controllers\Admin\SppController;
use App\Http\Controllers\Admin\EkskulController;
use App\Http\Controllers\Admin\PaymentVerificationController;
use App\Http\Controllers\PembayaranController;
use App\Http\Controllers\Wali\WaliController;
use App\Http\Controllers\Admin\PengeluaranController;
use App\Http\Controllers\Pimpinan\PimpinanController;
use App\Http\Controllers\Admin\GajiController;
use App\Http\Controllers\Admin\GuruController;

Route::resource('guru', GuruController::class);



// 1. Landing Page
Route::get('/', function () {
    return view('welcome');
});

// 2. Auth
Route::get('/login', [LoginController::class, 'showLoginForm'])->name('login');
Route::post('/login', [LoginController::class, 'login']);
Route::post('/logout', [LoginController::class, 'logout'])->name('logout');

Route::get('/register',       [RegisterController::class, 'showForm'])->name('register');
Route::post('/register/cari', [RegisterController::class, 'cariSiswa'])->name('register.cari');
Route::post('/register',      [RegisterController::class, 'store'])->name('register.store');


// 3. Admin Group
Route::middleware(['auth'])->prefix('admin')->name('admin.')->group(function () {

    // Dashboard
    Route::get('/', [DashboardController::class, 'index'])->name('dashboard');

    // Data Siswa (CRUD lengkap)
    Route::resource('siswa', SiswaController::class);

    // SPP
    Route::get('/spp', [SppController::class, 'index'])->name('spp.index');
    Route::post('/spp/generate', [SppController::class, 'generate'])->name('spp.generate');
    Route::get('/spp/pengaturan', [SppController::class, 'pengaturan'])->name('spp.pengaturan');
    Route::put('/spp/pengaturan', [SppController::class, 'updatePengaturan'])->name('spp.pengaturan.update');
    Route::get('/spp/{spp}/edit',    [SppController::class, 'edit'])->name('spp.edit');
    Route::put('/spp/{spp}',         [SppController::class, 'update'])->name('spp.update');
    Route::post('/spp/{spp}/lunas', [SppController::class, 'tandaiLunas'])->name('spp.lunas');

    // Ekskul
    Route::get('/ekskul', [EkskulController::class, 'index'])->name('ekskul.index');
    Route::post('/ekskul', [EkskulController::class, 'store'])->name('ekskul.store');
    Route::get('/ekskul/create', [EkskulController::class, 'create'])->name('ekskul.create');
    Route::get('/ekskul/{ekskul}/edit', [EkskulController::class, 'edit'])->name('ekskul.edit');
    Route::put('/ekskul/{ekskul}', [EkskulController::class, 'update'])->name('ekskul.update');
    Route::delete('/ekskul/{ekskul}', [EkskulController::class, 'destroy'])->name('ekskul.destroy');

    // Verifikasi Pembayaran
    Route::get('/verifikasi', [PaymentVerificationController::class, 'index'])->name('verifikasi.index');
    Route::post('/verifikasi/{payment}/verify', [PaymentVerificationController::class, 'verify'])->name('verifikasi.verify');
    Route::post('/verifikasi/{payment}/reject', [PaymentVerificationController::class, 'reject'])->name('verifikasi.reject');

    // Laporan
    Route::get('/laporan', [DashboardController::class, 'index'])->name('laporan.index');

    // Pengeluaran
    Route::resource('pengeluaran', PengeluaranController::class);
    Route::get('pengeluaran-laporan', [PengeluaranController::class, 'laporan'])->name('pengeluaran.laporan');

    //guru
    Route::resource('guru', GuruController::class);

    // Gaji
    Route::get('/gaji',           [GajiController::class, 'index'])->name('gaji.index');
    Route::get('/gaji/import',    [GajiController::class, 'importForm'])->name('gaji.import');
    Route::post('/gaji/import',   [GajiController::class, 'importCsv'])->name('gaji.import.csv');
    Route::get('/gaji/create',  [GajiController::class, 'create'])->name('gaji.create');
    Route::post('/gaji',        [GajiController::class, 'store'])->name('gaji.store');
    Route::get('/gaji/{gaji}',    [GajiController::class, 'show'])->name('gaji.show');
    Route::delete('/gaji/{gaji}', [GajiController::class, 'destroy'])->name('gaji.destroy');
    Route::get('/gaji/{gaji}/edit',  [GajiController::class, 'edit'])->name('gaji.edit');
    Route::put('/gaji/{gaji}',       [GajiController::class, 'update'])->name('gaji.update');

        // Laporan PDF
    Route::get('/laporan/spp',   [App\Http\Controllers\Admin\LaporanController::class, 'spp'])->name('laporan.spp');
    Route::get('/laporan/keuangan', [App\Http\Controllers\Admin\LaporanController::class, 'keuangan'])->name('laporan.keuangan');
    Route::get('/laporan/gaji',  [App\Http\Controllers\Admin\LaporanController::class, 'gaji'])->name('laporan.gaji');





});



// Wali Murid
Route::middleware(['auth'])->prefix('wali')->name('wali.')->group(function () {
    Route::get('/', [WaliController::class, 'dashboard'])->name('dashboard');
    Route::get('/bayar-spp', [WaliController::class, 'formSpp'])->name('bayar-spp');
    Route::post('/bayar-spp', [WaliController::class, 'storeSpp'])->name('store-spp');
    Route::get('/riwayat', [WaliController::class, 'riwayat'])->name('riwayat');
    Route::get('/bayar-awal',  [WaliController::class, 'formBayarAwal'])->name('bayar-awal');
    Route::post('/bayar-awal', [WaliController::class, 'storeBayarAwal'])->name('store-bayar-awal');
});


Route::middleware(['auth'])->prefix('pimpinan')->name('pimpinan.')->group(function () {
    Route::get('/',            [PimpinanController::class, 'dashboard'])->name('dashboard');
    Route::get('/pemasukan',   [PimpinanController::class, 'pemasukan'])->name('pemasukan');
    Route::get('/pengeluaran', [PimpinanController::class, 'pengeluaran'])->name('pengeluaran');
    Route::get('/tagihan',     [PimpinanController::class, 'tagihan'])->name('tagihan');
});
// 4. Pembayaran Wali Murid
Route::get('/pembayaran-spp', [PembayaranController::class, 'index'])->name('pembayaran.index');
Route::post('/pembayaran-spp', [PembayaranController::class, 'store'])->name('pembayaran.store');



