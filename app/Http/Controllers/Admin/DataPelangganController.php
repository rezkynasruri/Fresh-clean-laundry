<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class DataPelangganController extends Controller
{
    public function index()
    {
        $pelanggan = DB::table('pelanggan')
            ->leftJoin('users', 'pelanggan.id_user', '=', 'users.id_user')
            ->select(
                'pelanggan.id_pelanggan',
                'pelanggan.nama_pelanggan',
                'pelanggan.no_hp',
                'pelanggan.alamat',
                'users.username'
            )
            ->get();

        return view('admin.partials.pelanggan.index', compact('pelanggan'));
    }

    public function create()
    {
        $users = DB::table('users')
            ->where('role', 'pelanggan')
            ->select('id_user', 'username')
            ->get();

        return view('admin.partials.pelanggan.create', compact('users'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'nama_pelanggan' => 'required|string|max:100',
            'no_hp' => 'nullable|string|max:20',
            'alamat' => 'nullable|string',
            'id_user' => 'nullable|integer|exists:users,id_user|unique:pelanggan,id_user',
        ]);

        DB::table('pelanggan')->insert([
            'nama_pelanggan' => $validated['nama_pelanggan'],
            'no_hp' => $validated['no_hp'] ?? null,
            'alamat' => $validated['alamat'] ?? null,
            'id_user' => $validated['id_user'] ?: null,
        ]);

        return redirect('/admin/pelanggan');
    }
}
