<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;

class ProsesLaundryController extends Controller
{
    private $tahapan = [
        'diterima',
        'pencucian',
        'pengeringan',
        'penyetrikaan',
        'pengemasan',
        'siap_diambil',
    ];

    public function index()
    {
        $proses = DB::table('proses_laundry')
            ->join('transaksi', 'proses_laundry.id_transaksi', '=', 'transaksi.id_transaksi')
            ->leftJoin('users', 'proses_laundry.id_user', '=', 'users.id_user')
            ->select(
                'proses_laundry.*',
                'transaksi.kode_transaksi',
                'users.username'
            )
            ->orderByDesc('proses_laundry.waktu_update')
            ->get();

        return view('admin.proses_laundry.index', compact('proses'));
    }

    public function create()
    {
        $transaksi = DB::table('transaksi')
            ->join('detail_transaksi', 'transaksi.id_transaksi', '=', 'detail_transaksi.id_transaksi')
            ->select(
                'transaksi.id_transaksi',
                'transaksi.kode_transaksi'
            )
            ->where('transaksi.status_transaksi', '!=', 'dibatalkan')
            ->groupBy('transaksi.id_transaksi', 'transaksi.kode_transaksi')
            ->get();

        $admin = DB::table('users')
            ->where('role', 'admin')
            ->get();

        return view('admin.proses_laundry.create', compact('transaksi', 'admin'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'id_transaksi' => 'required|integer|exists:transaksi,id_transaksi',
            'id_user' => 'required|integer|exists:users,id_user',
            'keterangan' => 'nullable|string',
        ]);

        $adminValid = DB::table('users')
            ->where('id_user', $validated['id_user'])
            ->where('role', 'admin')
            ->exists();

        if (!$adminValid) {
            throw ValidationException::withMessages([
                'id_user' => 'Petugas harus memiliki role admin.',
            ]);
        }

        DB::transaction(function () use ($validated) {
            $transaksi = DB::table('transaksi')
                ->where('id_transaksi', $validated['id_transaksi'])
                ->lockForUpdate()
                ->first();

            if ($transaksi->status_transaksi === 'dibatalkan') {
                throw ValidationException::withMessages([
                    'id_transaksi' => 'Transaksi yang dibatalkan tidak dapat diproses.',
                ]);
            }

            $terakhir = DB::table('proses_laundry')
                ->where('id_transaksi', $transaksi->id_transaksi)
                ->orderByDesc('id_proses')
                ->first();

            if (!$terakhir) {
                $statusBerikutnya = 'diterima';
            } else {
                $posisi = array_search($terakhir->status_proses, $this->tahapan);

                if ($posisi === false || $posisi === count($this->tahapan) - 1) {
                    throw ValidationException::withMessages([
                        'id_transaksi' => 'Tahapan proses laundry sudah selesai.',
                    ]);
                }

                $statusBerikutnya = $this->tahapan[$posisi + 1];
            }

            DB::table('proses_laundry')->insert([
                'id_transaksi' => $transaksi->id_transaksi,
                'id_user' => $validated['id_user'],
                'status_proses' => $statusBerikutnya,
                'keterangan' => $validated['keterangan'] ?? null,
            ]);

            if ($statusBerikutnya === 'siap_diambil') {
                DB::table('transaksi')
                    ->where('id_transaksi', $transaksi->id_transaksi)
                    ->update(['status_transaksi' => 'selesai']);
            } elseif ($statusBerikutnya !== 'diterima') {
                DB::table('transaksi')
                    ->where('id_transaksi', $transaksi->id_transaksi)
                    ->update(['status_transaksi' => 'diproses']);
            }
        });

        return redirect('/admin/proses-laundry');
    }
}
