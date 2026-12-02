<?php

use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Auth;

use App\Http\Controllers\Auth\LoginController;
use App\Http\Controllers\Admin\DataPenggunaController;
use App\Http\Controllers\Admin\DataPelangganController;
use App\Http\Controllers\Admin\DataLayananController;
use App\Http\Controllers\Admin\TransaksiController;
use App\Http\Controllers\Admin\PembayaranController;
use App\Http\Controllers\Admin\ProsesLaundryController;
use App\Http\Controllers\Admin\LaporanController;

// ==================================================
// HALAMAN UTAMA
// ==================================================

Route::get('/', function () {
    return view('welcome');
});


// ==================================================
// AUTENTIKASI
// ==================================================

// Menampilkan halaman login
Route::get('/login', [LoginController::class, 'showLogin'])
    ->name('login');

// Memproses username dan password
Route::post('/login', [LoginController::class, 'login'])
    ->name('login.process');

// Mengakhiri sesi login
Route::post('/logout', [LoginController::class, 'logout'])
    ->name('logout');


// ==================================================
// ROUTE ADMIN
// ==================================================

// Semua route di dalam grup ini hanya bisa diakses admin.
// Prefix /admin membuat URL diawali dengan /admin.

Route::middleware(['auth', 'admin'])->prefix('admin')->group(function () {

    // DASHBOARD ADMIN
    Route::get('/dashboard', function () {
        return view('admin.dashboard');
    })->name('admin.dashboard');


    // DATA PENGGUNA
    Route::get('/pengguna', [DataPenggunaController::class, 'index']);
    Route::get('/pengguna/tambah', [DataPenggunaController::class, 'create']);
    Route::post('/pengguna', [DataPenggunaController::class, 'store']);


    // DATA PELANGGAN
    Route::get('/pelanggan', [DataPelangganController::class, 'index']);
    Route::get('/pelanggan/tambah', [DataPelangganController::class, 'create']);
    Route::post('/pelanggan', [DataPelangganController::class, 'store']);


    // DATA LAYANAN
    Route::get('/layanan', [DataLayananController::class, 'index']);
    Route::get('/layanan/tambah', [DataLayananController::class, 'create']);
    Route::post('/layanan', [DataLayananController::class, 'store']);


    // TRANSAKSI
    Route::get('/transaksi', [TransaksiController::class, 'index']);
    Route::get('/transaksi/tambah', [TransaksiController::class, 'create']);
    Route::post('/transaksi', [TransaksiController::class, 'store']);
    Route::get('/transaksi/{id}', [TransaksiController::class, 'show']);


    // PEMBAYARAN
    Route::get('/pembayaran', [PembayaranController::class, 'index']);
    Route::get('/pembayaran/tambah', [PembayaranController::class, 'create']);
    Route::post('/pembayaran', [PembayaranController::class, 'store']);


    // PROSES LAUNDRY
    Route::get('/proses-laundry', [ProsesLaundryController::class, 'index']);
    Route::get('/proses-laundry/tambah', [ProsesLaundryController::class, 'create']);
    Route::post('/proses-laundry', [ProsesLaundryController::class, 'store']);


    // LAPORAN
    Route::get('/laporan', function () {
        return view('admin.laporan.index');
    });

    Route::get('/laporan/pelanggan', [LaporanController::class, 'pelanggan']);
    Route::get('/laporan/layanan', [LaporanController::class, 'layanan']);
    Route::get('/laporan/transaksi', [LaporanController::class, 'transaksi']);
    Route::get('/laporan/pembayaran', [LaporanController::class, 'pembayaran']);
    Route::get('/laporan/proses-laundry', [LaporanController::class, 'prosesLaundry']);
});


// ==================================================
// ROUTE PELANGGAN
// ==================================================

// Hanya pengguna yang sudah login DAN memiliki role pelanggan
// yang dapat mengakses seluruh halaman di dalam grup ini.
//
// Prefix /pelanggan membuat URL diawali dengan /pelanggan.

Route::middleware(['auth', 'pelanggan'])->prefix('pelanggan')->group(function () {

    // DASHBOARD PELANGGAN
    Route::get('/dashboard', function () {

        // Cari data pelanggan berdasarkan akun yang sedang login
        $pelanggan = DB::table('pelanggan')
            ->where('id_user', Auth::id())
            ->first();

        // Ambil transaksi milik pelanggan tersebut
        $transaksi = $pelanggan
            ? DB::table('transaksi')
            ->where('id_pelanggan', $pelanggan->id_pelanggan)
            ->orderByDesc('tanggal_transaksi')
            ->get()
            : collect();

        // Hitung laundry yang masih aktif
        $jumlahAktif = $transaksi
            ->whereIn('status_transaksi', ['baru', 'diproses'])
            ->count();

        // Hitung transaksi selesai
        $jumlahSelesai = $transaksi
            ->where('status', 'selesai')
            ->count();

        // Ambil transaksi terbaru
        $transaksiTerbaru = $transaksi->first();

        return view('pelanggan.dashboard', compact(
            'transaksi',
            'jumlahAktif',
            'jumlahSelesai',
            'transaksiTerbaru'
        ));
    })->name('pelanggan.dashboard');


    // LAUNDRY SAYA
    // Mengambil data pelanggan berdasarkan akun yang sedang login.
    // Setelah itu, mengambil transaksi milik pelanggan tersebut.

    Route::get('/laundry', function () {

        $pelanggan = DB::table('pelanggan')
            ->where('id_user', Auth::id())
            ->first();

        $transaksi = $pelanggan
            ? DB::table('transaksi')
            ->where('id_pelanggan', $pelanggan->id_pelanggan)
            ->whereIn('status_transaksi', ['baru', 'diproses', 'selesai'])
            ->get()
            : collect();

        return view('pelanggan.laundry', compact('transaksi'));
    })->name('pelanggan.laundry');


    // RIWAYAT TRANSAKSI
    // Mengambil seluruh transaksi milik pelanggan.
    // Data diurutkan dari transaksi terbaru.

    Route::get('/riwayat', function () {

        $pelanggan = DB::table('pelanggan')
            ->where('id_user', Auth::id())
            ->first();

        $transaksi = $pelanggan
            ? DB::table('transaksi')
            ->where('id_pelanggan', $pelanggan->id_pelanggan)
            ->orderByDesc('tanggal_transaksi')
            ->get()
            : collect();

        return view('pelanggan.riwayat', compact('transaksi'));
    })->name('pelanggan.riwayat');


    // PROFIL PELANGGAN
    // Mengambil informasi profil yang terhubung dengan akun login.

    Route::get('/profil', function () {

        $pelanggan = DB::table('pelanggan')
            ->where('id_user', Auth::id())
            ->first();

        return view('pelanggan.profil', compact('pelanggan'));
    })->name('pelanggan.profil');
});
