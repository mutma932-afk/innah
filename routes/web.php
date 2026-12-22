<?php

use App\Http\Controllers\AdminController;
use App\Http\Controllers\DampakDashboardController;
use App\Http\Controllers\LaporanMasalahController;
use App\Http\Controllers\PemesananController;
use App\Http\Controllers\PenilaianController;
use App\Http\Controllers\PenjualDashboardController;
use App\Http\Controllers\TawaranController;
use Illuminate\Support\Facades\Route;

// Beranda = Daftar tawaran surplus aktif + notifikasi promo pasif
Route::get('/', [TawaranController::class, 'index'])->name('home');

// Tawaran Makanan Surplus
Route::prefix('tawaran')->name('tawaran.')->group(function () {
    Route::get('/', [TawaranController::class, 'index'])->name('index');
    Route::get('/buat', [TawaranController::class, 'create'])->name('create');
    Route::post('/', [TawaranController::class, 'store'])->name('store');
    Route::get('/{tawaran}', [TawaranController::class, 'show'])->whereNumber('tawaran')->name('show');
    Route::get('/{tawaran}/edit', [TawaranController::class, 'edit'])->whereNumber('tawaran')->name('edit');
    Route::put('/{tawaran}', [TawaranController::class, 'update'])->whereNumber('tawaran')->name('update');
    Route::patch('/{tawaran}/kedaluwarsa', [TawaranController::class, 'tandaiKedaluwarsa'])->whereNumber('tawaran')->name('kedaluwarsa');
    Route::delete('/{tawaran}', [TawaranController::class, 'destroy'])->whereNumber('tawaran')->name('destroy');

    // Pemesanan langsung dari halaman tawaran (stok berkurang otomatis)
    Route::post('/{tawaran}/pesan', [PemesananController::class, 'store'])->whereNumber('tawaran')->name('pesan');
});

// Pemesanan & Kode Pengambilan (tanpa login)
Route::prefix('pesanan')->name('pemesanan.')->group(function () {
    Route::get('/cek', [PemesananController::class, 'cekForm'])->name('cek');
    Route::post('/cek', [PemesananController::class, 'cekSubmit'])->name('cek.submit');
    Route::get('/{kode}', [PemesananController::class, 'show'])->name('show');
    Route::patch('/{pemesanan}/diambil', [PemesananController::class, 'tandaiDiambil'])->whereNumber('pemesanan')->name('diambil');
    Route::patch('/{pemesanan}/batalkan', [PemesananController::class, 'batalkan'])->whereNumber('pemesanan')->name('batalkan');

    // Penilaian (maks. 1 per pemesanan) & Laporan Masalah
    Route::post('/{pemesanan}/penilaian', [PenilaianController::class, 'store'])->whereNumber('pemesanan')->name('penilaian.store');
    Route::post('/{pemesanan}/laporan', [LaporanMasalahController::class, 'store'])->whereNumber('pemesanan')->name('laporan.store');
});

// Dasbor Penjual
Route::get('/dasbor/penjual', [PenjualDashboardController::class, 'index'])->name('dashboard.penjual');

// Dasbor Dampak Kampus & Ekspor CSV
Route::get('/dasbor/dampak', [DampakDashboardController::class, 'index'])->name('dashboard.dampak');
Route::get('/dasbor/dampak/ekspor-csv', [DampakDashboardController::class, 'exportCsv'])->name('dashboard.dampak.csv');

// Panel Admin (tindak lanjut laporan masalah & keamanan pangan)
Route::prefix('admin')->name('admin.')->group(function () {
    Route::get('/', [AdminController::class, 'index'])->name('index');
    Route::patch('/laporan/{laporan}/status', [AdminController::class, 'updateStatusLaporan'])->whereNumber('laporan')->name('laporan.status');
    Route::patch('/tawaran/{tawaran}/nonaktifkan', [AdminController::class, 'nonaktifkanTawaran'])->whereNumber('tawaran')->name('tawaran.nonaktifkan');
});
