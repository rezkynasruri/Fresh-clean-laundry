<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Auth\LoginController;
use App\Http\Controllers\Admin\DataPenggunaController;
use App\Http\Controllers\Admin\DataPelangganController;
use App\Http\Controllers\Admin\DataLayananController;
use App\Http\Controllers\Admin\TransaksiController;
use App\Http\Controllers\Admin\PembayaranController;
use App\Http\Controllers\Admin\ProsesLaundryController;
use App\Http\Controllers\Admin\LaporanController;

Route::get('/', function () {
    return view('welcome');
});

// AUTENTIKASI
Route::get('/login', [LoginController::class, 'showLogin'])->name('login');
Route::post('/login', [LoginController::class, 'login'])->name('login.process');
Route::post('/logout', [LoginController::class, 'logout'])->name('logout');

// ROUTE ADMIN
Route::middleware(['auth', 'admin'])->prefix('admin')->group(function () {

    // Dashboard
    Route::get('/dashboard', function () {
    return view('admin.dashboard');
    })->name('admin.dashboard');

    // Data Pengguna
    Route::get('/pengguna', [DataPenggunaController::class, 'index']);
    Route::get('/pengguna/tambah', [DataPenggunaController::class, 'create']);
    Route::post('/pengguna', [DataPenggunaController::class, 'store']);

    // Data Pelanggan
    Route::get('/pelanggan', [DataPelangganController::class, 'index']);
    Route::get('/pelanggan/tambah', [DataPelangganController::class, 'create']);
    Route::post('/pelanggan', [DataPelangganController::class, 'store']);

    // Data Layanan
    Route::get('/layanan', [DataLayananController::class, 'index']);
    Route::get('/layanan/tambah', [DataLayananController::class, 'create']);
    Route::post('/layanan', [DataLayananController::class, 'store']);

    // Transaksi
    Route::get('/transaksi', [TransaksiController::class, 'index']);
    Route::get('/transaksi/tambah', [TransaksiController::class, 'create']);
    Route::post('/transaksi', [TransaksiController::class, 'store']);
    Route::get('/transaksi/{id}', [TransaksiController::class, 'show']);

    // Pembayaran
    Route::get('/pembayaran', [PembayaranController::class, 'index']);
    Route::get('/pembayaran/tambah', [PembayaranController::class, 'create']);
    Route::post('/pembayaran', [PembayaranController::class, 'store']);

    // Proses Laundry
    Route::get('/proses-laundry', [ProsesLaundryController::class, 'index']);
    Route::get('/proses-laundry/tambah', [ProsesLaundryController::class, 'create']);
    Route::post('/proses-laundry', [ProsesLaundryController::class, 'store']);

    // Laporan
    Route::get('/laporan', function () {
    return view('admin.laporan.index');
    });
    Route::get('/laporan/pelanggan', [LaporanController::class, 'pelanggan']);
    Route::get('/laporan/layanan', [LaporanController::class, 'layanan']);
    Route::get('/laporan/transaksi', [LaporanController::class, 'transaksi']);
    Route::get('/laporan/pembayaran', [LaporanController::class, 'pembayaran']);
    Route::get('/laporan/proses-laundry', [LaporanController::class, 'prosesLaundry']);

});
