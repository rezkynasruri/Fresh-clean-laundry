@extends('layouts.admin')

@section('title', 'Data Pembayaran')
@section('page-heading', 'Data Pembayaran')

@section('content')

<div class="container-fluid">

    {{-- Judul Halaman --}}
    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h1 class="admin-page-title mb-1">Data Pembayaran</h1>
            <p class="text-muted mb-0">
                Kelola pembayaran Fresh Clean Laundry.
            </p>
        </div>

        <a href="{{ url('/admin/pembayaran/tambah') }}"
           class="btn btn-admin-primary">
            + Tambah Pembayaran
        </a>
    </div>

    {{-- Tombol Kembali --}}
    <div class="mb-3">
        <a href="{{ url('/admin/transaksi') }}"
           class="btn btn-outline-secondary">
            ← Kembali ke Transaksi
        </a>
    </div>

    {{-- Tabel Pembayaran --}}
    <div class="card border-0 shadow-sm">
        <div class="card-body">

            <div class="table-responsive">
                <table class="table table-hover align-middle admin-table mb-0">

                    <thead>
                        <tr>
                            <th>ID Pembayaran</th>
                            <th>Kode Transaksi</th>
                            <th>Tanggal</th>
                            <th>Total Bayar</th>
                            <th>Metode</th>
                        </tr>
                    </thead>

                    <tbody>
                        @forelse ($pembayaran as $data)
                            <tr>
                                <td>{{ $data->id_pembayaran }}</td>

                                <td class="fw-semibold">
                                    {{ $data->kode_transaksi }}
                                </td>

                                <td>{{ $data->tanggal_pembayaran }}</td>

                                <td>
                                    Rp{{ number_format($data->total_bayar, 0, ',', '.') }}
                                </td>

                                <td>
                                    <span class="badge bg-primary">
                                        {{ strtoupper($data->metode_pembayaran) }}
                                    </span>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="5" class="text-center text-muted py-4">
                                    Belum ada data pembayaran.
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
