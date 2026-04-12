<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\Admin\DashboardController as AdminDashboardController;
use App\Http\Controllers\Admin\AnggotaController as AdminAnggotaController;
use App\Http\Controllers\Admin\ResortController as AdminResortController;
use App\Http\Controllers\Admin\PinjamanController as AdminPinjamanController;
use App\Http\Controllers\Admin\SimpananController as AdminSimpananController;
use App\Http\Controllers\Admin\LaporanController as AdminLaporanController;
use App\Http\Controllers\Admin\TransaksiController as AdminTransaksiController;
use App\Http\Controllers\Anggota\DashboardController as AnggotaDashboardController;
use App\Http\Controllers\Anggota\PinjamanController as AnggotaPinjamanController;
use App\Http\Controllers\Anggota\SimpananController as AnggotaSimpananController;
use App\Http\Controllers\Anggota\TransaksiController as AnggotaTransaksiController;
use App\Http\Controllers\Anggota\ProfileController as AnggotaProfileController;

// ========== PUBLIC ROUTES ==========
Route::get('/', function () {
    return view('welcome');
})->name('home');

// ========== AUTHENTICATION ROUTES ==========
Route::middleware('guest')->group(function () {
    Route::get('/login', [AuthController::class, 'showLoginForm'])->name('login');
    Route::post('/login', [AuthController::class, 'login']);
    Route::get('/register', [AuthController::class, 'showRegisterForm'])->name('register');
    Route::post('/register', [AuthController::class, 'register']);
    Route::get('/forgot-password', [AuthController::class, 'showForgotForm'])->name('password.request');
    Route::post('/forgot-password', [AuthController::class, 'sendResetLink'])->name('password.email');
    Route::get('/reset-password/{token}', [AuthController::class, 'showResetForm'])->name('password.reset');
    Route::post('/reset-password', [AuthController::class, 'resetPassword'])->name('password.update');
});

Route::post('/logout', [AuthController::class, 'logout'])->name('logout')->middleware('auth');

// ========== PROFILE ROUTES ==========
Route::middleware(['auth'])->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::put('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::put('/profile/password', [ProfileController::class, 'password'])->name('profile.password');
});

// ========== ADMIN ROUTES ==========
Route::middleware(['auth', 'admin'])->prefix('admin')->name('admin.')->group(function () {

    // DASHBOARD
    Route::get('/dashboard', [AdminDashboardController::class, 'index'])->name('dashboard');

    // ANGGOTA
    Route::post('/anggota/import', [AdminAnggotaController::class, 'import'])->name('anggota.import');
    Route::get('/anggota/export', [AdminAnggotaController::class, 'export'])->name('anggota.export');
    Route::get('/anggota/template', [AdminAnggotaController::class, 'downloadTemplate'])->name('anggota.template');
    Route::resource('anggota', AdminAnggotaController::class)->parameters([
        'anggota' => 'anggota'
    ]);
    Route::put('/anggota/{id}/reset-password', [AdminAnggotaController::class, 'resetPassword'])->name('anggota.reset-password');
    Route::get('/anggota/{id}/detail', [AdminAnggotaController::class, 'getDetail'])->name('anggota.detail');
    Route::put('/anggota/{id}/toggle-status', [AdminAnggotaController::class, 'toggleStatus'])->name('anggota.toggle-status');

    // RESORT
    Route::resource('resort', AdminResortController::class)->parameters(['resort' => 'resort']);
    Route::get('/resort-list', [AdminResortController::class, 'listAktif'])->name('resort.list-aktif');

    // PINJAMAN — route spesifik HARUS di atas {id}
    Route::get('/pinjaman', [AdminPinjamanController::class, 'index'])->name('pinjaman.index');
    Route::get('/pinjaman/export/pdf', [AdminPinjamanController::class, 'exportPdf'])->name('pinjaman.export-pdf');
    Route::get('/pinjaman/export/excel', [AdminPinjamanController::class, 'exportExcel'])->name('pinjaman.export-excel');
    Route::get('/pinjaman/{id}', [AdminPinjamanController::class, 'show'])->name('pinjaman.show');
    Route::post('/pinjaman/{id}/verifikasi', [AdminPinjamanController::class, 'verifikasi'])->name('pinjaman.verifikasi');
    Route::post('/pinjaman/{id}/angsuran', [AdminPinjamanController::class, 'inputAngsuran'])->name('pinjaman.angsuran');
    Route::post('/pinjaman/{id}/gagal-bayar', [AdminPinjamanController::class, 'tandaiGagalBayar'])->name('pinjaman.gagal-bayar');

    // SIMPANAN — route spesifik HARUS di atas {id}
    Route::get('/simpanan', [AdminSimpananController::class, 'index'])->name('simpanan.index');
    Route::get('/simpanan/create', [AdminSimpananController::class, 'create'])->name('simpanan.create');
    Route::post('/simpanan', [AdminSimpananController::class, 'store'])->name('simpanan.store');
    Route::get('/simpanan/export/pdf', [AdminSimpananController::class, 'exportPdf'])->name('simpanan.export-pdf');
    Route::get('/simpanan/export/excel', [AdminSimpananController::class, 'exportExcel'])->name('simpanan.export-excel');
    Route::get('/simpanan/{id}', [AdminSimpananController::class, 'show'])->name('simpanan.show');
    Route::put('/simpanan/{id}', [AdminSimpananController::class, 'update'])->name('simpanan.update');
    Route::delete('/simpanan/{id}', [AdminSimpananController::class, 'destroy'])->name('simpanan.destroy');

    // TRANSAKSI — route spesifik HARUS di atas {id}
    Route::get('/transaksi', [AdminTransaksiController::class, 'index'])->name('transaksi.index');
    Route::get('/transaksi/statistik', [AdminTransaksiController::class, 'statistik'])->name('transaksi.statistik');
    Route::get('/transaksi/export/pdf', [AdminTransaksiController::class, 'exportPdf'])->name('transaksi.export-pdf');
    Route::get('/transaksi/export/excel', [AdminTransaksiController::class, 'exportExcel'])->name('transaksi.export-excel');
    Route::get('/transaksi/{id}', [AdminTransaksiController::class, 'show'])->name('transaksi.show');
});

// ========== ANGGOTA ROUTES ==========
Route::middleware(['auth', 'anggota'])->prefix('anggota')->name('anggota.')->group(function () {

    // DASHBOARD
    Route::get('/dashboard', [AnggotaDashboardController::class, 'index'])->name('dashboard');

    // PROFILE
    Route::prefix('profile')->name('profile.')->group(function () {
        Route::get('/', [AnggotaProfileController::class, 'edit'])->name('edit');
        Route::put('/', [AnggotaProfileController::class, 'update'])->name('update');
        Route::put('/password', [AnggotaProfileController::class, 'password'])->name('password');
        Route::post('/foto', [AnggotaProfileController::class, 'uploadFoto'])->name('upload-foto');
    });

    // PINJAMAN — route spesifik HARUS di atas {id}
    Route::prefix('pinjaman')->name('pinjaman.')->group(function () {
        Route::get('/', [AnggotaPinjamanController::class, 'index'])->name('index');
        Route::get('/create', [AnggotaPinjamanController::class, 'create'])->name('create');
        Route::post('/', [AnggotaPinjamanController::class, 'store'])->name('store');
        Route::get('/{id}', [AnggotaPinjamanController::class, 'show'])->name('show');
        Route::get('/{id}/cetak', [AnggotaPinjamanController::class, 'cetak'])->name('cetak');
        Route::get('/{id}/angsuran', [AnggotaPinjamanController::class, 'angsuran'])->name('angsuran');
    });

    // SIMPANAN — route spesifik HARUS di atas {id}
    Route::prefix('simpanan')->name('simpanan.')->group(function () {
        Route::get('/', [AnggotaSimpananController::class, 'index'])->name('index');
        Route::get('/create', [AnggotaSimpananController::class, 'create'])->name('create');
        Route::post('/', [AnggotaSimpananController::class, 'store'])->name('store');
        Route::get('/{id}', [AnggotaSimpananController::class, 'show'])->name('show');
        Route::get('/{id}/cetak', [AnggotaSimpananController::class, 'cetak'])->name('cetak');
    });

    // TRANSAKSI — route spesifik HARUS di atas {id}
    Route::prefix('transaksi')->name('transaksi.')->group(function () {
        Route::get('/', [AnggotaTransaksiController::class, 'index'])->name('index');
        Route::get('/export/pdf', [AnggotaTransaksiController::class, 'exportPdf'])->name('export-pdf');
        Route::get('/{id}', [AnggotaTransaksiController::class, 'show'])->name('show');
    });
});

// ========== API ROUTES ==========
Route::prefix('api')->middleware('auth')->group(function () {
    Route::prefix('admin')->middleware('admin')->name('api.admin.')->group(function () {
        Route::get('/statistik', [AdminDashboardController::class, 'getStatistik'])->name('statistik');
        Route::get('/anggota/search', [AdminAnggotaController::class, 'search'])->name('anggota.search');
        Route::get('/pinjaman/terbaru', [AdminPinjamanController::class, 'getTerbaru'])->name('pinjaman.terbaru');
    });

    Route::prefix('anggota')->middleware('anggota')->name('api.anggota.')->group(function () {
        Route::get('/statistik', [AnggotaDashboardController::class, 'getStatistik'])->name('statistik');
        Route::get('/simpanan/chart', [AnggotaSimpananController::class, 'getChartData'])->name('simpanan.chart');
        Route::get('/pinjaman/chart', [AnggotaPinjamanController::class, 'getChartData'])->name('pinjaman.chart');
    });
});

// TRANSAKSI — route spesifik HARUS di atas {id}
Route::prefix('transaksi')->name('transaksi.')->group(function () {
    Route::get('/', [AnggotaTransaksiController::class, 'index'])->name('index');
    Route::get('/export/pdf', [AnggotaTransaksiController::class, 'exportPdf'])->name('export-pdf');
    Route::get('/{id}', [AnggotaTransaksiController::class, 'show'])->name('show');
});


// ========== FALLBACK ==========
Route::fallback(function () {
    return redirect()->route('home')->with('error', 'Halaman yang Anda cari tidak ditemukan.');
});