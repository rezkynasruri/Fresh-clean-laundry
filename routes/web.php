<?php

use Illuminate\Support\Facades\Route;
//data pengguna
use App\Http\Controllers\Admin\DataPenggunaController;
//data pelanggan
use App\Http\Controllers\Admin\DataPelangganController;
//data layanan
use App\Http\Controllers\Admin\DataLayananController;
//transaksi
use App\Http\Controllers\Admin\TransaksiController;
//pembayaran
use App\Http\Controllers\Admin\PembayaranController;
//proses pembayaran
use App\Http\Controllers\Admin\ProsesLaundryController;
//laporan
use App\Http\Controllers\Admin\LaporanController;

Route::get('/', function () {
    return view('welcome');
});

//data pengguna
Route::get('/admin/pengguna', [DataPenggunaController::class, 'index']);
Route::get('/admin/pengguna/tambah', [DataPenggunaController::class, 'create']);
Route::post('/admin/pengguna', [DataPenggunaController::class, 'store']);
//data pelanggan
Route::get('/admin/pelanggan', [DataPelangganController::class, 'index']);
Route::get('/admin/pelanggan/tambah', [DataPelangganController::class, 'create']);
Route::post('/admin/pelanggan', [DataPelangganController::class, 'store']);
//data layanan
Route::get('/admin/layanan', [DataLayananController::class, 'index']);
Route::get('/admin/layanan/tambah', [DataLayananController::class, 'create']);
Route::post('/admin/layanan', [DataLayananController::class, 'store']);
//transaksi
Route::get('/admin/transaksi', [TransaksiController::class, 'index']);
Route::get('/admin/transaksi/tambah', [TransaksiController::class, 'create']);
Route::post('/admin/transaksi', [TransaksiController::class, 'store']);
Route::get('/admin/transaksi/{id}', [TransaksiController::class, 'show']);
//pembayaran
Route::get('/admin/pembayaran', [PembayaranController::class, 'index']);
Route::get('/admin/pembayaran/tambah', [PembayaranController::class, 'create']);
Route::post('/admin/pembayaran', [PembayaranController::class, 'store']);
//proses pembayaran
Route::get('/admin/proses-laundry', [ProsesLaundryController::class, 'index']);
Route::get('/admin/proses-laundry/tambah', [ProsesLaundryController::class, 'create']);
Route::post('/admin/proses-laundry', [ProsesLaundryController::class, 'store']);
//laporan
Route::get('/admin/laporan/pelanggan', [LaporanController::class, 'pelanggan']);
Route::get('/admin/laporan/layanan', [LaporanController::class, 'layanan']);
Route::get('/admin/laporan/transaksi', [LaporanController::class, 'transaksi']);
Route::get('/admin/laporan/pembayaran', [LaporanController::class, 'pembayaran']);
Route::get('/admin/laporan/proses-laundry', [LaporanController::class, 'prosesLaundry']);