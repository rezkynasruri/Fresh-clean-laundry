<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;

class PembayaranController extends Controller
{
    public function index()
    {
        $pembayaran = DB::table('pembayaran')
            ->join('transaksi', 'pembayaran.id_transaksi', '=', 'transaksi.id_transaksi')
            ->select(
                'pembayaran.*',
                'transaksi.kode_transaksi'
            )
            ->orderByDesc('id_pembayaran')
            ->get();

        return view('admin.pembayaran.index', compact('pembayaran'));
    }

    public function create()
    {
        $transaksi = DB::table('transaksi')
            ->join('detail_transaksi', 'transaksi.id_transaksi', '=', 'detail_transaksi.id_transaksi')
            ->select(
                'transaksi.id_transaksi',
                'transaksi.kode_transaksi',
                DB::raw('SUM(detail_transaksi.subtotal) as total_tagihan')
            )
            ->groupBy(
                'transaksi.id_transaksi',
                'transaksi.kode_transaksi'
            )
            ->get();

        return view('admin.pembayaran.create', compact('transaksi'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'id_transaksi' => 'required|integer|exists:transaksi,id_transaksi',
            'total_bayar' => 'required|numeric|min:1',
            'metode_pembayaran' => 'required|in:tunai,transfer,qris',
        ]);

        DB::transaction(function () use ($validated) {
            $transaksi = DB::table('transaksi')
                ->where('id_transaksi', $validated['id_transaksi'])
                ->lockForUpdate()
                ->first();

            $totalTagihan = DB::table('detail_transaksi')
                ->where('id_transaksi', $transaksi->id_transaksi)
                ->sum('subtotal');

            $totalDibayar = DB::table('pembayaran')
                ->where('id_transaksi', $transaksi->id_transaksi)
                ->sum('total_bayar');

            $sisaTagihan = $totalTagihan - $totalDibayar;

            if ($validated['total_bayar'] > $sisaTagihan) {
                throw ValidationException::withMessages([
                    'total_bayar' => 'Pembayaran melebihi sisa tagihan.',
                ]);
            }

            DB::table('pembayaran')->insert([
                'id_transaksi' => $transaksi->id_transaksi,
                'total_bayar' => $validated['total_bayar'],
                'metode_pembayaran' => $validated['metode_pembayaran'],
            ]);
        });

        return redirect('/admin/pembayaran');
    }
}
