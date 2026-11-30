@extends('layouts.admin')

@section('title', 'Tambah Pelanggan')
@section('page-heading', 'Data Pelanggan')

@section('content')

<div class="container-fluid">

    {{-- Judul Halaman --}}
    <div class="mb-4">
        <h1 class="admin-page-title mb-1">Tambah Pelanggan</h1>
        <p class="text-muted mb-0">
            Tambahkan data pelanggan Fresh Clean Laundry.
        </p>
    </div>

    {{-- Pesan Validasi --}}
    @if ($errors->any())
        <div class="alert alert-danger">
            <ul class="mb-0">
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    {{-- Form Tambah Pelanggan --}}
    <div class="card border-0 shadow-sm">
        <div class="card-body">

            <form action="{{ url('/admin/pelanggan') }}" method="POST">
                @csrf

                <div class="mb-3">
                    <label for="nama_pelanggan" class="form-label">
                        Nama Pelanggan
                    </label>
                    <input
                        type="text"
                        id="nama_pelanggan"
                        name="nama_pelanggan"
                        class="form-control"
                        value="{{ old('nama_pelanggan') }}"
                        required
                    >
                </div>

                <div class="mb-3">
                    <label for="no_hp" class="form-label">
                        Nomor HP
                    </label>
                    <input
                        type="text"
                        id="no_hp"
                        name="no_hp"
                        class="form-control"
                        value="{{ old('no_hp') }}"
                    >
                </div>

                <div class="mb-3">
                    <label for="alamat" class="form-label">
                        Alamat
                    </label>
                    <textarea
                        id="alamat"
                        name="alamat"
                        class="form-control"
                        rows="3"
                    >{{ old('alamat') }}</textarea>
                </div>

                <div class="mb-4">
                    <label for="id_user" class="form-label">
                        Akun Pengguna
                    </label>
                    <select
                        id="id_user"
                        name="id_user"
                        class="form-select"
                    >
                        <option value="">Tidak ditautkan</option>

                        @foreach ($users as $user)
                            <option
                                value="{{ $user->id_user }}"
                                {{ old('id_user') == $user->id_user ? 'selected' : '' }}
                            >
                                {{ $user->username }}
                            </option>
                        @endforeach
                    </select>
                </div>

                <div class="d-flex gap-2">
                    <button type="submit" class="btn btn-admin-primary">
                        Simpan
                    </button>

                    <a href="{{ url('/admin/pelanggan') }}"
                       class="btn btn-outline-secondary">
                        Kembali
                    </a>
                </div>
            </form>

        </div>
    </div>

</div>

@endsection