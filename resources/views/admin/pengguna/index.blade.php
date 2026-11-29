@extends('layouts.admin')

@section('title', 'Manajemen Pengguna')
@section('page-heading', 'Manajemen Pengguna')

@section('content')

<div class="container-fluid">

    {{-- Judul Halaman --}}
    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h1 class="admin-page-title mb-1">Manajemen Pengguna</h1>
            <p class="text-muted mb-0">
                Manajemen akun pengguna Fresh Clean Laundry.
            </p>
        </div>

        <a href="{{ url('/admin/pengguna/tambah') }}"
           class="btn btn-admin-primary">
            + Tambah Pengguna
        </a>
    </div>

    {{-- Daftar Pengguna --}}
    <div class="card border-0 shadow-sm">
        <div class="card-body">

            <div class="mb-4">
                <h5 class="fw-bold">Daftar Pengguna</h5>
                <p class="text-muted mb-0">
                    Manajemen akun pengguna Fresh Clean Laundry.
                </p>
            </div>

            <div class="table-responsive">
                <table class="table table-hover align-middle admin-table mb-0">

                    <thead>
                        <tr>
                            <th>ID</th>
                            <th>Username</th>
                            <th>Peran</th>
                            <th>Tanggal Dibuat</th>
                        </tr>
                    </thead>

                    <tbody>
                        @forelse ($pengguna as $user)
                            <tr>
                                <td>{{ $user->id_user }}</td>

                                <td class="fw-semibold">
                                    {{ $user->username }}
                                </td>

                                <td>
                                    <span class="badge {{ $user->role === 'admin' ? 'bg-primary' : 'bg-success' }}">
                                        {{ ucfirst($user->role) }}
                                    </span>
                                </td>

                                <td>
                                    {{ $user->created_at }}
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="4" class="text-center py-4 text-muted">
                                    Belum ada data pengguna.
                                </td>
                            </tr>
                        @endforelse
                    </tbody>

                </table>
            </div>

        </div>
    </div>

</div>

@endsection
