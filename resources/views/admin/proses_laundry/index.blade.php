@extends('layouts.admin')

@section('title', 'Data Proses Laundry')
@section('page-heading', 'Data Proses Laundry')

@section('content')

<div class="container-fluid">

    {{-- Judul Halaman --}}
    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h1 class="admin-page-title mb-1">Data Proses Laundry</h1>
            <p class="text-muted mb-0">
                Pantau dan kelola proses laundry Fresh Clean Laundry.
            </p>
        </div>

        <a href="{{ url('/admin/proses-laundry/tambah') }}"
           class="btn btn-admin-primary">
            + Tambah Proses Laundry
        </a>
    </div>

    {{-- Tabel Proses Laundry --}}
    <div class="card border-0 shadow-sm">
        <div class="card-body">

            <div class="table-responsive">
                <table class="table table-hover align-middle admin-table mb-0">

                    <thead>
                        <tr>
                            <th>No</th>
                            <th>Kode Transaksi</th>
                            <th>Status Proses</th>
                            <th>Petugas</th>
                            <th>Keterangan</th>
                            <th>Waktu Update</th>
                        </tr>
                    </thead>

                    <tbody>
                        @forelse ($proses as $data)
                            <tr>
                                <td>{{ $loop->iteration }}</td>

                                <td class="fw-semibold">
                                    {{ $data->kode_transaksi }}
                                </td>

                                <td>
                                    <span class="badge bg-primary">
                                        {{ ucfirst(str_replace('_', ' ', $data->status_proses)) }}
                                    </span>
                                </td>

                                <td>{{ $data->username ?? '-' }}</td>

                                <td>{{ $data->keterangan ?? '-' }}</td>

                                <td>{{ $data->waktu_update }}</td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="6" class="text-center text-muted py-4">
                                    Belum ada data proses laundry.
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
