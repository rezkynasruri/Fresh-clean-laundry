@extends('layouts.admin')

@section('title', 'Data Transaksi')
@section('page-heading', 'Data Transaksi')

@section('content')

<div class="container-fluid">

    {{-- Judul Halaman --}}
    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h1 class="admin-page-title mb-1">Data Transaksi</h1>
            <p class="text-muted mb-0">
                Kelola transaksi Fresh Clean Laundry.
            </p>
        </div>

        <a href="{{ url('/admin/transaksi/tambah') }}"
           class="btn btn-admin-primary">
            + Tambah Transaksi
        </a>
    </div>

    {{-- Tabel Transaksi --}}
    <div class="card border-0 shadow-sm">
        <div class="card-body">

            <div class="table-responsive">
                <table class="table table-hover align-middle admin-table mb-0">

                    <thead>
                        <tr>
                            <th>ID</th>
                            <th>Kode Transaksi</th>
                            <th>Nama Pelanggan</th>
                            <th>Admin</th>
                            <th>Tanggal</th>
                            <th>Status</th>
                            <th>Aksi</th>
                        </tr>
                    </thead>

                    <tbody>
                        @forelse ($transaksi as $data)
                            <tr>
                                <td>{{ $data->id_transaksi }}</td>
                                <td class="fw-semibold">
                                    {{ $data->kode_transaksi }}
                                </td>
                                <td>{{ $data->nama_pelanggan }}</td>
                                <td>{{ $data->username }}</td>
                                <td>{{ $data->tanggal_transaksi }}</td>

                                <td>
                                    @if ($data->status_transaksi === 'selesai')
                                        <span class="badge bg-success">
                                            Selesai
                                        </span>
                                    @elseif ($data->status_transaksi === 'diproses')
                                        <span class="badge bg-warning text-dark">
                                            Diproses
                                        </span>
                                    @elseif ($data->status_transaksi === 'dibatalkan')
                                        <span class="badge bg-danger">
                                            Dibatalkan
                                        </span>
                                    @else
                                        <span class="badge bg-secondary">
                                            {{ ucfirst($data->status_transaksi) }}
                                        </span>
                                    @endif
                                </td>

                                <td>
                                    <a href="{{ url('/admin/transaksi/' . $data->id_transaksi) }}"
                                       class="btn btn-sm btn-outline-primary">
                                        Detail
                                    </a>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="7" class="text-center text-muted py-4">
                                    Belum ada data transaksi.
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