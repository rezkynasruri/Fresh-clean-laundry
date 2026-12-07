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
// HALAMAN UTAMA & AUTENTIKASI (DILINDUNGI RATE LIMITER)
// ==================================================

// Perisai halaman publik (maksimal 30 request per menit)
Route::middleware('throttle:publik')->group(function () {
    Route::get('/', function () {
        return view('welcome');
    });

    Route::get('/login', [LoginController::class, 'showLogin'])
        ->middleware('guest')
        ->name('login');
});



// Perisai ketat khusus proses login (maksimal 5x percobaan per menit)
Route::post('/login', [LoginController::class, 'login'])
    ->middleware('throttle:login-ketat')
    ->name('login.process');

// Mengakhiri sesi login
Route::post('/logout', [LoginController::class, 'logout'])
    ->name('logout');


// ==================================================
// ROUTE ADMIN
// ==================================================

Route::middleware(['auth', 'admin'])->prefix('admin')->group(function () {

    // DASHBOARD ADMIN
    Route::get('/dashboard', function () {
        $totalPelanggan = DB::table('pelanggan')->count();
        $totalLayanan = DB::table('layanan')->count();
        $totalTransaksi = DB::table('transaksi')->count();

        $transaksiBerjalan = DB::table('transaksi')
            ->whereIn('status_transaksi', ['baru', 'diproses'])
            ->count();

        $transaksiTerbaru = DB::table('transaksi')
            ->join('pelanggan', 'transaksi.id_pelanggan', '=', 'pelanggan.id_pelanggan')
            ->select(
                'transaksi.kode_transaksi',
                'transaksi.status_transaksi',
                'pelanggan.nama_pelanggan'
            )
            ->orderByDesc('transaksi.id_transaksi')
            ->limit(5)
            ->get();

        return view('admin.dashboard', compact(
            'totalPelanggan',
            'totalLayanan',
            'totalTransaksi',
            'transaksiBerjalan',
            'transaksiTerbaru'
        ));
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

Route::middleware(['auth', 'pelanggan'])->prefix('pelanggan')->group(function () {

    // DASHBOARD PELANGGAN
    Route::get('/dashboard', function () {

        $pelanggan = DB::table('pelanggan')
            ->where('id_user', Auth::id())
            ->first();

        $transaksi = $pelanggan
            ? DB::table('transaksi')
            ->where('id_pelanggan', $pelanggan->id_pelanggan)
            ->orderByDesc('tanggal_transaksi')
            ->get()
            : collect();

        $jumlahAktif = $transaksi
            ->whereIn('status_transaksi', ['baru', 'diproses'])
            ->count();

        $jumlahSelesai = $transaksi
            ->where('status_transaksi', 'selesai')
            ->count();

        $transaksiTerbaru = $transaksi->first();

        return view('pelanggan.dashboard', compact(
            'transaksi',
            'jumlahAktif',
            'jumlahSelesai',
            'transaksiTerbaru'
        ));
    })->name('pelanggan.dashboard');


    // LAUNDRY SAYA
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
    Route::get('/profil', function () {

        $pelanggan = DB::table('pelanggan')
            ->where('id_user', Auth::id())
            ->first();

        return view('pelanggan.profil', compact('pelanggan'));
    })->name('pelanggan.profil');
});
