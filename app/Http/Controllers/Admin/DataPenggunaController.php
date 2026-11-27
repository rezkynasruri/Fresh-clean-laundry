<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\DB;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;

class DataPenggunaController extends Controller
{
    public function index()
    {
        $pengguna = DB::table('users')
            ->select('id_user', 'username', 'role', 'created_at')
            ->get();

        return view('admin.pengguna.index', compact('pengguna'));
    }
        public function create()
    {   
        return view('admin.pengguna.create');
    }
    public function store(Request $request)
    {
    $validated = $request->validate([
        'username' => 'required|string|max:50|unique:users,username',
        'password' => 'required|string|min:8',
        'role' => 'required|in:admin,pelanggan',
    ]);

    DB::table('users')->insert([
        'username' => $validated['username'],
        'password' => Hash::make($validated['password']),
        'role' => $validated['role'],
    ]);

    return redirect('/admin/pengguna');
    }
}
