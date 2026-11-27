<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class DataLayananController extends Controller
{
    public function index()
    {
        $layanan = DB::table('layanan')->get();

        return view('admin.layanan.index', compact('layanan'));
    }

    public function create()
    {
        return view('admin.layanan.create');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'nama_layanan' => 'required|string|max:100',
            'jenis_harga' => 'required|in:per_kg,paket,per_item',
            'harga' => 'required|numeric|min:0',
            'kuota_kg' => 'nullable|numeric|min:0',
            'estimasi_hari' => 'nullable|integer|min:0',
            'harga_tambahan_per_kg' => 'nullable|numeric|min:0',
            'aturan_berat' => 'required|in:bebas,tetap,minimum',
            'sifat_layanan' => 'required|in:utama,opsional',
        ]);

        DB::table('layanan')->insert([
            'nama_layanan' => $validated['nama_layanan'],
            'jenis_harga' => $validated['jenis_harga'],
            'harga' => $validated['harga'],
            'kuota_kg' => $validated['kuota_kg'] ?? null,
            'estimasi_hari' => $validated['estimasi_hari'] ?? null,
            'harga_tambahan_per_kg' => $validated['harga_tambahan_per_kg'] ?? 0,
            'aturan_berat' => $validated['aturan_berat'],
            'sifat_layanan' => $validated['sifat_layanan'],
            'status_aktif' => 1,
        ]);

        return redirect('/admin/layanan');
    }
}
