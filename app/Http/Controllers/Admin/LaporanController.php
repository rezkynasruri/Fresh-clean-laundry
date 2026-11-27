<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\DB;

class LaporanController extends Controller
{
    // 1. Laporan Data Pelanggan
    public function pelanggan()
    {
        $data = DB::table('pelanggan')
            ->orderBy('id_pelanggan')
            ->get();

        return view('admin.laporan.pelanggan', compact('data'));
    }

    // 2. Laporan Data Layanan
    public function layanan()
    {
        $data = DB::table('layanan')
            ->orderBy('id_layanan')
            ->get();

        return view('admin.laporan.layanan', compact('data'));
    }

    // 3. Laporan Transaksi
    public function transaksi()
    {
        $data = DB::table('transaksi')
            ->join('pelanggan', 'transaksi.id_pelanggan', '=', 'pelanggan.id_pelanggan')
            ->leftJoin('detail_transaksi', 'transaksi.id_transaksi', '=', 'detail_transaksi.id_transaksi')
            ->select(
                'transaksi.*',
                'pelanggan.nama_pelanggan',
                DB::raw('COUNT(detail_transaksi.id_detail) as jumlah_detail'),
                DB::raw('COALESCE(SUM(detail_transaksi.subtotal), 0) as total_tagihan')
            )
            ->groupBy(
                'transaksi.id_transaksi',
                'pelanggan.nama_pelanggan'
            )
            ->orderByDesc('transaksi.id_transaksi')
            ->get();

        return view('admin.laporan.transaksi', compact('data'));
    }

    // 4. Laporan Pembayaran
    public function pembayaran()
    {
        $data = DB::table('pembayaran')
            ->join('transaksi', 'pembayaran.id_transaksi', '=', 'transaksi.id_transaksi')
            ->orderByDesc('pembayaran.id_pembayaran')
            ->get();

        return view('admin.laporan.pembayaran', compact('data'));
    }

    // 5. Laporan Proses Laundry
    public function prosesLaundry()
    {
        $data = DB::table('proses_laundry')
            ->join('transaksi', 'proses_laundry.id_transaksi', '=', 'transaksi.id_transaksi')
            ->join('pelanggan', 'transaksi.id_pelanggan', '=', 'pelanggan.id_pelanggan')
            ->leftJoin('users', 'proses_laundry.id_user', '=', 'users.id_user')
            ->select(
                'proses_laundry.*',
                'transaksi.kode_transaksi',
                'pelanggan.nama_pelanggan',
                'users.username'
            )
            ->orderByDesc('proses_laundry.waktu_update')
            ->get();

        return view('admin.laporan.proses_laundry', compact('data'));
    }
}
