<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Auth\LoginController;
use App\Http\Controllers\Admin\DashboardController;
use App\Http\Controllers\Admin\SiswaController;
use App\Http\Controllers\Admin\SppController;
use App\Http\Controllers\Admin\EkskulController;
use App\Http\Controllers\Admin\PaymentVerificationController;
use App\Http\Controllers\PembayaranController;
use App\Http\Controllers\Wali\WaliController;
use App\Http\Controllers\Admin\PengeluaranController;


// 1. Landing Page
Route::get('/', function () {
    return view('welcome');
});

// 2. Auth
Route::get('/login', [LoginController::class, 'showLoginForm'])->name('login');
Route::post('/login', [LoginController::class, 'login']);
Route::post('/logout', [LoginController::class, 'logout'])->name('logout');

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
});

// Wali Murid
Route::middleware(['auth'])->prefix('wali')->name('wali.')->group(function () {
    Route::get('/', [WaliController::class, 'dashboard'])->name('dashboard');
    Route::get('/bayar-spp', [WaliController::class, 'formSpp'])->name('bayar-spp');
    Route::post('/bayar-spp', [WaliController::class, 'storeSpp'])->name('store-spp');
    Route::get('/riwayat', [WaliController::class, 'riwayat'])->name('riwayat');
});

// 4. Pembayaran Wali Murid
Route::get('/pembayaran-spp', [PembayaranController::class, 'index'])->name('pembayaran.index');
Route::post('/pembayaran-spp', [PembayaranController::class, 'store'])->name('pembayaran.store');



