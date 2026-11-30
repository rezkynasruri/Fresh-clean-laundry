@extends('layouts.admin')

@section('title', 'Detail Transaksi')
@section('page-heading', 'Data Transaksi')

@section('content')

<div class="container-fluid">

    {{-- Judul Halaman --}}
    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h1 class="admin-page-title mb-1">Detail Transaksi</h1>
            <p class="text-muted mb-0">
                Informasi lengkap transaksi Fresh Clean Laundry.
            </p>
        </div>

        <a href="{{ url('/admin/transaksi') }}"
           class="btn btn-outline-secondary">
            Kembali
        </a>
    </div>

    {{-- Informasi Transaksi --}}
    <div class="card border-0 shadow-sm mb-4">
        <div class="card-body">

            <h5 class="mb-4">Informasi Transaksi</h5>

            <div class="table-responsive">
                <table class="table table-borderless align-middle mb-0">

                    <tr>
                        <th width="200">Kode Transaksi</th>
                        <td>: {{ $transaksi->kode_transaksi }}</td>
                    </tr>

                    <tr>
                        <th>Nama Pelanggan</th>
                        <td>: {{ $transaksi->nama_pelanggan }}</td>
                    </tr>

                    <tr>
                        <th>Admin</th>
                        <td>: {{ $transaksi->username }}</td>
                    </tr>

                    <tr>
                        <th>Tanggal Transaksi</th>
                        <td>: {{ $transaksi->tanggal_transaksi }}</td>
                    </tr>

                    <tr>
                        <th>Status</th>
                        <td>: {{ $transaksi->status_transaksi }}</td>
                    </tr>

                    <tr>
                        <th>Catatan</th>
                        <td>: {{ $transaksi->catatan ?? '-' }}</td>
                    </tr>

                </table>
            </div>

        </div>
    </div>

    {{-- Rincian Layanan --}}
    <div class="card border-0 shadow-sm">
        <div class="card-body">

            <h5 class="mb-4">Rincian Layanan</h5>

            <div class="table-responsive">

                <table class="table table-hover align-middle admin-table mb-0">

                    <thead>
                        <tr>
                            <th>Nama Layanan</th>
                            <th>Jenis Harga</th>
                            <th>Berat (kg)</th>
                            <th>Jumlah Item</th>
                            <th>Kuota Paket</th>
                            <th>Berat Tambahan</th>
                            <th>Harga Satuan</th>
                            <th>Subtotal</th>
                        </tr>
                    </thead>

                    <tbody>

                        @php
                            $total = 0;
                        @endphp

                        @forelse ($detail as $data)

                            <tr>
                                <td>{{ $data->nama_layanan }}</td>
                                <td>{{ $data->jenis_harga }}</td>
                                <td>{{ $data->berat_kg ?? '-' }}</td>
                                <td>{{ $data->jumlah_item ?? '-' }}</td>
                                <td>{{ $data->kuota_kg ?? '-' }}</td>
                                <td>{{ $data->berat_tambahan_kg ?? '-' }}</td>

                                <td>
                                    Rp{{ number_format($data->harga_satuan, 0, ',', '.') }}
                                </td>

                                <td>
                                    Rp{{ number_format($data->subtotal, 0, ',', '.') }}
                                </td>
                            </tr>

                            @php
                                $total += $data->subtotal;
                            @endphp

                        @empty

                            <tr>
                                <td colspan="8" class="text-center text-muted py-4">
                                    Belum ada rincian layanan.
                                </td>
                            </tr>

                        @endforelse

                    </tbody>

                    <tfoot>
                        <tr>
                            <th colspan="7" class="text-end">
                                Total Transaksi
                            </th>

                            <th>
                                Rp{{ number_format($total, 0, ',', '.') }}
                            </th>
                        </tr>
                    </tfoot>

                </table>

            </div>

        </div>
    </div>

</div>

@endsection
