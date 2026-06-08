<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Auth\AuthController;
use App\Http\Controllers\Admin\DashboardController;
use App\Http\Controllers\Admin\KategoriController;
use App\Http\Controllers\Admin\ProdukController;
use App\Http\Controllers\Admin\PesananController;
use App\Http\Controllers\Admin\RequestModelController;

/*
|--------------------------------------------------------------------------
| Web Routes — UD. Barokah Admin
|--------------------------------------------------------------------------
| Semua route admin dilindungi oleh middleware 'auth' dan 'AdminMiddleware'.
| Konvensi prefix: admin.*
*/

// ── Root Redirect ────────────────────────────────────────────────────────
Route::get('/', fn () => redirect()->route('login'));

// ── Autentikasi (hanya untuk tamu / belum login) ─────────────────────────
Route::middleware('guest')->group(function () {
    Route::get('/login',  [AuthController::class, 'showLogin'])->name('login');
    Route::post('/login', [AuthController::class, 'login'])->name('login.post');
});

Route::post('/logout', [AuthController::class, 'logout'])
    ->name('logout')
    ->middleware('auth');

// ── Admin Panel (Auth + Role Admin) ──────────────────────────────────────
Route::prefix('admin')
    ->name('admin.')
    ->middleware(['auth', \App\Http\Middleware\AdminMiddleware::class])
    ->group(function () {

        // ── Dashboard ────────────────────────────────────────────────────
        Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');

        // ── Master Data: Kategori ────────────────────────────────────────
        Route::get('/kategori',              [KategoriController::class, 'index'])->name('kategori.index');
        Route::post('/kategori',             [KategoriController::class, 'store'])->name('kategori.store');
        Route::put('/kategori/{kategori}',   [KategoriController::class, 'update'])->name('kategori.update');
        Route::delete('/kategori/{kategori}',[KategoriController::class, 'destroy'])->name('kategori.destroy');

        // ── Master Data: Produk ──────────────────────────────────────────
        Route::get('/produk',             [ProdukController::class, 'index'])->name('produk.index');
        Route::post('/produk',            [ProdukController::class, 'store'])->name('produk.store');
        Route::put('/produk/{produk}',    [ProdukController::class, 'update'])->name('produk.update');
        Route::delete('/produk/{produk}', [ProdukController::class, 'destroy'])->name('produk.destroy');

        // ── Transaksi: Pesanan ───────────────────────────────────────────
        // PENTING: route 'export' harus sebelum '{pesanan}' agar tidak bertabrakan
        Route::get('/pesanan/export',                      [PesananController::class, 'exportCsv'])->name('pesanan.export');
        Route::get('/pesanan',                             [PesananController::class, 'index'])->name('pesanan.index');
        Route::get('/pesanan/{pesanan}', [PesananController::class, 'show'])->name('pesanan.show');
        Route::patch('/pesanan/{pesanan}/status', [PesananController::class, 'updateStatus'])->name('pesanan.updateStatus');
        Route::patch('/pesanan/{pesanan}/ongkir', [PesananController::class, 'updateOngkir'])->name('pesanan.updateOngkir');
        Route::patch('/pesanan/{pesanan}/pembayaran', [PesananController::class, 'konfirmasiPembayaran'])->name('pesanan.konfirmasiPembayaran');
        Route::post('/pesanan/{pesanan}/pembayaran-manual', [PesananController::class, 'inputPembayaranManual'])->name('pesanan.inputPembayaranManual');
        Route::patch('/pembayaran/{pembayaran}/verifikasi', [PesananController::class, 'verifikasiPembayaran'])->name('pembayaran.verifikasi');

        // ── Transaksi: Request Custom Model ──────────────────────────────
        Route::get('/request-custom',                          [RequestModelController::class, 'index'])->name('request-custom.index');
        Route::get('/request-custom/{requestModel}',           [RequestModelController::class, 'show'])->name('request-custom.show');
        Route::patch('/request-custom/{requestModel}/status',  [RequestModelController::class, 'updateStatus'])->name('request-custom.updateStatus');
        Route::patch('/request-custom/{requestModel}/produksi', [RequestModelController::class, 'updateProduksi'])->name('request-custom.updateProduksi');

        // ── Pengguna (Soft Deletes) ──────────────────────────────────────
        Route::get('/pengguna', [\App\Http\Controllers\Admin\PenggunaController::class, 'index'])->name('pengguna.index');
        Route::delete('/pengguna/{id_user}', [\App\Http\Controllers\Admin\PenggunaController::class, 'destroy'])->name('pengguna.destroy');
        Route::post('/pengguna/{id_user}/restore', [\App\Http\Controllers\Admin\PenggunaController::class, 'restore'])->name('pengguna.restore');
        Route::delete('/pengguna/{id_user}/force', [\App\Http\Controllers\Admin\PenggunaController::class, 'forceDelete'])->name('pengguna.forceDelete');

        // 1. Dashboard & Profile
        Route::get('/dashboard', [\App\Http\Controllers\Admin\DashboardController::class, 'index'])->name('dashboard');
        
        Route::get('/profile', [\App\Http\Controllers\Admin\ProfileController::class, 'index'])->name('profile.index');
        Route::patch('/profile', [\App\Http\Controllers\Admin\ProfileController::class, 'update'])->name('profile.update');
        Route::patch('/profile/password', [\App\Http\Controllers\Admin\ProfileController::class, 'updatePassword'])->name('profile.updatePassword');

        // 5. Laporan (Dashboard)
        Route::get('/laporan', [\App\Http\Controllers\Admin\LaporanController::class, 'index'])->name('laporan.index');
        Route::get('/laporan/pdf', [\App\Http\Controllers\Admin\LaporanController::class, 'exportPdf'])->name('laporan.pdf');
        
        // 6. Stok Riwayat
        Route::get('/stok', [\App\Http\Controllers\Admin\StokController::class, 'index'])->name('stok.index');
        Route::post('/stok', [\App\Http\Controllers\Admin\StokController::class, 'store'])->name('stok.store');
    });
