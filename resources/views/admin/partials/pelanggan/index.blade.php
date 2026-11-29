@extends('layouts.admin')

@section('title', 'Data Pelanggan')
@section('page-heading', 'Data Pelanggan')

@section('content')

<div class="container-fluid">

    {{-- Judul Halaman --}}
    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h1 class="admin-page-title mb-1">Data Pelanggan</h1>
            <p class="text-muted mb-0">Kelola data pelanggan Fresh Clean Laundry.</p>
        </div>

        <a href="{{ url('/admin/pelanggan/tambah') }}"
           class="btn btn-admin-primary">
            + Tambah Pelanggan
        </a>
    </div>

    {{-- Tabel Pelanggan --}}
    <div class="card border-0 shadow-sm">
        <div class="card-body">

            <div class="table-responsive">
                <table class="table table-hover align-middle admin-table mb-0">

                    <thead>
                        <tr>
                            <th>ID</th>
                            <th>Nama Pelanggan</th>
                            <th>No. HP</th>
                            <th>Alamat</th>
                            <th>Username</th>
                        </tr>
                    </thead>

                    <tbody>
                        @forelse ($pelanggan as $data)
                            <tr>
                                <td>{{ $data->id_pelanggan }}</td>
                                <td>{{ $data->nama_pelanggan }}</td>
                                <td>{{ $data->no_hp ?? '-' }}</td>
                                <td>{{ $data->alamat ?? '-' }}</td>
                                <td>{{ $data->username ?? '-' }}</td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="5" class="text-center text-muted py-4">
                                    Belum ada data pelanggan.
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
