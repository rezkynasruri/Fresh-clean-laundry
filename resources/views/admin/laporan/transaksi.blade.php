@extends('layouts.admin')

@section('title', 'Laporan Data Transaksi')
@section('page-heading', 'Laporan Data Transaksi')

@push('styles')
<link rel="stylesheet" href="{{ asset('css/laporan.css') }}">
@endpush

@section('content')
<div class="container-fluid">

    <div class="d-flex justify-content-end mb-3 no-print">
        <button type="button" class="btn btn-admin-primary" onclick="window.print()">
            Cetak Laporan
        </button>
    </div>

    <div class="report-header">
        <h2>FRESH CLEAN LAUNDRY</h2>
        <p>LAPORAN DATA TRANSAKSI</p>
    </div>

    <div class="card border-0 shadow-sm">
        <div class="card-body">
            <div class="table-responsive">
                <table class="table table-bordered align-middle admin-table mb-0">
                    <thead>
                        <tr>
                            <th>No</th>
                            <th>Kode Transaksi</th>
                            <th>Nama Pelanggan</th>
                            <th>Tanggal</th>
                            <th>Jumlah Detail</th>
                            <th>Total Tagihan</th>
                            <th>Status</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse ($data as $transaksi)
                            <tr>
                                <td>{{ $loop->iteration }}</td>
                                <td>{{ $transaksi->kode_transaksi }}</td>
                                <td>{{ $transaksi->nama_pelanggan }}</td>
                                <td>{{ $transaksi->tanggal_transaksi }}</td>
                                <td>{{ $transaksi->jumlah_detail }}</td>
                                <td>Rp{{ number_format($transaksi->total_tagihan, 0, ',', '.') }}</td>
                                <td>{{ $transaksi->status_transaksi }}</td>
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