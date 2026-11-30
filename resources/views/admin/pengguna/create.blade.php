@extends('layouts.admin')

@section('title', 'Tambah Pengguna')
@section('page-heading', 'Data Pengguna')

@section('content')

<div class="container-fluid">

    {{-- Judul Halaman --}}
    <div class="mb-4">
        <h1 class="admin-page-title mb-1">Tambah Pengguna</h1>
        <p class="text-muted mb-0">
            Buat akun pengguna baru Fresh Clean Laundry.
        </p>
    </div>

    {{-- Form Tambah Pengguna --}}
    <div class="card border-0 shadow-sm">
        <div class="card-body">

            <form action="{{ url('/admin/pengguna') }}" method="POST">
                @csrf

                {{-- Username --}}
                <div class="mb-3">
                    <label for="username" class="form-label">
                        Username
                    </label>

                    <input
                        type="text"
                        id="username"
                        name="username"
                        class="form-control"
                        value="{{ old('username') }}"
                        required
                    >
                </div>

                {{-- Password --}}
                <div class="mb-3">
                    <label for="password" class="form-label">
                        Password
                    </label>

                    <input
                        type="password"
                        id="password"
                        name="password"
                        class="form-control"
                        required
                    >
                </div>

                {{-- Role --}}
                <div class="mb-4">
                    <label for="role" class="form-label">
                        Role Pengguna
                    </label>

                    <select
                        id="role"
                        name="role"
                        class="form-select"
                        required
                    >
                        <option value="admin"
                            {{ old('role') == 'admin' ? 'selected' : '' }}>
                            Admin
                        </option>

                        <option value="pelanggan"
                            {{ old('role') == 'pelanggan' ? 'selected' : '' }}>
                            Pelanggan
                        </option>
                    </select>
                </div>

                {{-- Tombol --}}
                <div class="d-flex gap-2">
                    <button type="submit" class="btn btn-admin-primary">
                        Simpan
                    </button>

                    <a href="{{ url('/admin/pengguna') }}"
                       class="btn btn-outline-secondary">
                        Kembali
                    </a>
                </div>

            </form>

        </div>
    </div>

</div>

@endsection
