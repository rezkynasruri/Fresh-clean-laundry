<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use Illuminate\Validation\ValidationException;

class TransaksiController extends Controller
{
    public function index()
    {
        $transaksi = DB::table('transaksi')
            ->join('pelanggan', 'transaksi.id_pelanggan', '=', 'pelanggan.id_pelanggan')
            ->join('users', 'transaksi.id_user', '=', 'users.id_user')
            ->select(
                'transaksi.*',
                'pelanggan.nama_pelanggan',
                'users.username'
            )
            ->orderByDesc('id_transaksi')
            ->get();

        return view('admin.transaksi.index', compact('transaksi'));
    }

    public function create()
    {
        $pelanggan = DB::table('pelanggan')->get();

        $users = DB::table('users')
            ->where('role', 'admin')
            ->get();

        $layanan = DB::table('layanan')
            ->where('status_aktif', 1)
            ->get();

        return view('admin.transaksi.create', compact(
            'pelanggan',
            'users',
            'layanan'
        ));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'id_pelanggan' => 'required|exists:pelanggan,id_pelanggan',
            'id_user' => [
                'required',
                'integer',
                'exists:users,id_user',
            ],
            'layanan_id' => 'required|array|min:1',
            'layanan_id.*' => 'required|exists:layanan,id_layanan',
            'berat_kg' => 'nullable|array',
            'berat_kg.*' => 'nullable|numeric|min:0.01',
            'jumlah_item' => 'nullable|array',
            'jumlah_item.*' => 'nullable|integer|min:1',
            'catatan' => 'nullable|string',
        ]);

        $adminValid = DB::table('users')
            ->where('id_user', $validated['id_user'])
            ->where('role', 'admin')
            ->exists();

        if (!$adminValid) {
            throw ValidationException::withMessages([
                'id_user' => 'Petugas transaksi harus memiliki role admin.',
            ]);
        }

        $detail = [];
        $total = 0;

        foreach ($validated['layanan_id'] as $index => $idLayanan) {
            $layanan = DB::table('layanan')
                ->where('id_layanan', $idLayanan)
                ->where('status_aktif', 1)
                ->first();

            if (!$layanan) {
                throw ValidationException::withMessages([
                    'layanan_id' => 'Layanan tidak tersedia atau tidak aktif.',
                ]);
            }

            $berat = $request->input("berat_kg.$idLayanan");
            $jumlah = $request->input("jumlah_item.$idLayanan");

            $beratKg = null;
            $jumlahItem = null;
            $beratTambahan = 0;
            $subtotal = 0;
            $kuota = $layanan->kuota_kg;

            if ($layanan->jenis_harga === 'per_kg') {
                if (!$berat || $berat <= 0) {
                    throw ValidationException::withMessages([
                        'berat_kg' => 'Berat layanan per kg harus lebih dari 0.',
                    ]);
                }

                $beratKg = $berat;
                $subtotal = $beratKg * $layanan->harga;
            } elseif ($layanan->jenis_harga === 'paket') {
                if (!$berat || $berat <= 0 || !$kuota || $kuota <= 0) {
                    throw ValidationException::withMessages([
                        'berat_kg' => 'Berat dan kuota paket harus valid.',
                    ]);
                }

                if ($layanan->aturan_berat === 'tetap' && $berat != $kuota) {
                    throw ValidationException::withMessages([
                        'berat_kg' => 'Berat paket harus sesuai kuota.',
                    ]);
                }

                if ($layanan->aturan_berat === 'minimum' && $berat < $kuota) {
                    throw ValidationException::withMessages([
                        'berat_kg' => 'Berat paket tidak boleh kurang dari kuota minimum.',
                    ]);
                }

                $beratKg = $berat;

                if ($berat > $kuota) {
                    $beratTambahan = $berat - $kuota;

                    if (($layanan->harga_tambahan_per_kg ?? 0) <= 0) {
                        throw ValidationException::withMessages([
                            'berat_kg' => 'Paket ini tidak menerima berat tambahan.',
                        ]);
                    }
                }

                $subtotal = $layanan->harga
                    + ($beratTambahan * $layanan->harga_tambahan_per_kg);
            } elseif ($layanan->jenis_harga === 'per_item') {
                if (!$jumlah || $jumlah < 1) {
                    throw ValidationException::withMessages([
                        'jumlah_item' => 'Jumlah barang minimal 1.',
                    ]);
                }

                $jumlahItem = $jumlah;
                $subtotal = $jumlahItem * $layanan->harga;
            }

            $detail[] = [
                'id_layanan' => $layanan->id_layanan,
                'berat_kg' => $beratKg,
                'harga_satuan' => $layanan->harga,
                'harga_tambahan_per_kg' => $layanan->harga_tambahan_per_kg ?? 0,
                'subtotal' => $subtotal,
                'kuota_kg' => $kuota,
                'berat_tambahan_kg' => $beratTambahan,
                'jumlah_item' => $jumlahItem,
                'jenis_harga' => $layanan->jenis_harga,
            ];

            $total += $subtotal;
        }

        DB::transaction(function () use ($validated, $detail) {
            $idTransaksi = DB::table('transaksi')->insertGetId([
                'kode_transaksi' => 'TRX-' . strtoupper(Str::random(8)),
                'id_pelanggan' => $validated['id_pelanggan'],
                'id_user' => $validated['id_user'],
                'status_transaksi' => 'baru',
                'catatan' => $validated['catatan'] ?? null,
            ]);

            foreach ($detail as $data) {
                $data['id_transaksi'] = $idTransaksi;

                DB::table('detail_transaksi')->insert($data);
            }
        });

        return redirect('/admin/transaksi');
    }

    public function show($id)
    {
        $transaksi = DB::table('transaksi')
            ->join('pelanggan', 'transaksi.id_pelanggan', '=', 'pelanggan.id_pelanggan')
            ->join('users', 'transaksi.id_user', '=', 'users.id_user')
            ->where('transaksi.id_transaksi', $id)
            ->select(
                'transaksi.*',
                'pelanggan.nama_pelanggan',
                'users.username'
            )
            ->first();

        abort_if(!$transaksi, 404);

        $detail = DB::table('detail_transaksi')
            ->join('layanan', 'detail_transaksi.id_layanan', '=', 'layanan.id_layanan')
            ->where('detail_transaksi.id_transaksi', $id)
            ->select('detail_transaksi.*', 'layanan.nama_layanan')
            ->get();

        return view('admin.transaksi.show', compact(
            'transaksi',
            'detail'
        ));
    }
}
