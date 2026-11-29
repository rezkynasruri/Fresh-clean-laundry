@extends('layouts.admin')

@section('title', 'Laporan Proses Laundry')
@section('page-heading', 'Laporan Proses Laundry')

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
        <p>LAPORAN PROSES LAUNDRY</p>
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
                            <th>Status Proses</th>
                            <th>Petugas</th>
                            <th>Keterangan</th>
                            <th>Waktu Update</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse ($data as $proses)
                            <tr>
                                <td>{{ $loop->iteration }}</td>
                                <td>{{ $proses->kode_transaksi }}</td>
                                <td>{{ $proses->nama_pelanggan }}</td>
                                <td>{{ ucfirst(str_replace('_', ' ', $proses->status_proses)) }}</td>
                                <td>{{ $proses->username ?? '-' }}</td>
                                <td>{{ $proses->keterangan ?? '-' }}</td>
                                <td>{{ $proses->waktu_update }}</td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="7" class="text-center text-muted py-4">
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