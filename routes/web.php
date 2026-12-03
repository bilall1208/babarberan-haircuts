<?php

use App\Http\Controllers\Admin\AuthController;
use App\Http\Controllers\Admin\DashboardController;
use App\Http\Controllers\Admin\KatalogController;
use App\Http\Controllers\Admin\LaporanController;
use App\Http\Controllers\Admin\LayananController;
use App\Http\Controllers\Admin\ProfilController;
use App\Http\Controllers\Admin\TransaksiController;
use App\Http\Controllers\PublicController;
use App\Http\Controllers\Admin\AntrianController;
use Illuminate\Support\Facades\Route;

Route::get('/', [PublicController::class, 'home'])->name('home');
Route::get('/antrian', [PublicController::class, 'antrian'])->name('antrian');
Route::get('/antrian/status', [PublicController::class, 'antrianStatus'])->middleware('throttle:120,1')->name('antrian.status');

Route::prefix('admin')->group(function () {

    Route::middleware(['guest', \App\Http\Middleware\NoCache::class])->group(function () {
        Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
        Route::post('/login', [AuthController::class, 'login'])->name('login.post');
    });

    Route::middleware(['auth', \App\Http\Middleware\NoCache::class])->group(function () {
        Route::post('/logout', [AuthController::class, 'logout'])->name('admin.logout');

        // ---- Admin + Kasir ----
        Route::get('/transaksi', [TransaksiController::class, 'index'])->name('admin.transaksi.index');
        Route::post('/transaksi', [TransaksiController::class, 'store'])->name('admin.transaksi.store');
        Route::get('/transaksi/{transaksi}', [TransaksiController::class, 'show'])->name('admin.transaksi.show');
        Route::get('/transaksi/{transaksi}/struk', [TransaksiController::class, 'struk'])->name('admin.transaksi.struk');
        Route::get('/antrian', [AntrianController::class, 'index'])->name('admin.antrian.index');
        Route::get('/antrian/data', [AntrianController::class, 'data'])->name('admin.antrian.data');
        Route::post('/antrian', [AntrianController::class, 'tambah'])->name('admin.antrian.tambah');
        Route::post('/antrian/panggil', [AntrianController::class, 'panggil'])->name('admin.antrian.panggil');
        Route::post('/antrian/{antrian}/selesai', [AntrianController::class, 'selesai'])->name('admin.antrian.selesai');
        Route::post('/antrian/{antrian}/lewati', [AntrianController::class, 'lewati'])->name('admin.antrian.lewati');
        Route::post('/antrian/{antrian}/ulang', [AntrianController::class, 'ulang'])->name('admin.antrian.ulang');

        // ---- Khusus Admin ----
        Route::middleware('role:admin')->group(function () {
            Route::get('/dashboard', [DashboardController::class, 'index'])->name('admin.dashboard');

            // tidak ada edit/hapus transaksi: kesalahan dikoreksi lewat transaksi baru (jumlah negatif)
            Route::get('/transaksi/{transaksi}/koreksi', [TransaksiController::class, 'koreksi'])->name('admin.transaksi.koreksi');

            Route::get('/layanan', [LayananController::class, 'index'])->name('admin.layanan.index');
            Route::get('/layanan/tambah', [LayananController::class, 'create'])->name('admin.layanan.create');
            Route::post('/layanan', [LayananController::class, 'store'])->name('admin.layanan.store');
            Route::get('/layanan/{layanan}/ubah', [LayananController::class, 'edit'])->name('admin.layanan.edit');
            Route::put('/layanan/{layanan}', [LayananController::class, 'update'])->name('admin.layanan.update');
            Route::delete('/layanan/{layanan}', [LayananController::class, 'destroy'])->name('admin.layanan.destroy');

            Route::get('/katalog', [KatalogController::class, 'index'])->name('admin.katalog.index');
            Route::get('/katalog/tambah', [KatalogController::class, 'create'])->name('admin.katalog.create');
            Route::post('/katalog', [KatalogController::class, 'store'])->name('admin.katalog.store');
            Route::get('/katalog/{katalog}/ubah', [KatalogController::class, 'edit'])->name('admin.katalog.edit');
            Route::put('/katalog/{katalog}', [KatalogController::class, 'update'])->name('admin.katalog.update');
            Route::delete('/katalog/{katalog}', [KatalogController::class, 'destroy'])->name('admin.katalog.destroy');

            Route::get('/profil', [ProfilController::class, 'edit'])->name('admin.profil.edit');
            Route::put('/profil', [ProfilController::class, 'update'])->name('admin.profil.update');

            Route::get('/laporan', [LaporanController::class, 'index'])->name('admin.laporan.index');
            Route::get('/laporan/cetak', [LaporanController::class, 'cetak'])->name('admin.laporan.cetak');
            Route::get('/laporan/pdf', [LaporanController::class, 'pdf'])->name('admin.laporan.pdf');
            Route::get('/laporan/excel', [LaporanController::class, 'excel'])->name('admin.laporan.excel');
        });
    });
});