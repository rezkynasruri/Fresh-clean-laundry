 @extends('layouts.admin')

@section('title', 'Laporan Data Pembayaran')
@section('page-heading', 'Laporan Data Pembayaran')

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
        <p>LAPORAN DATA PEMBAYARAN</p>
    </div>

    <div class="card border-0 shadow-sm">
        <div class="card-body">
            <div class="table-responsive">
                <table class="table table-bordered align-middle admin-table mb-0">
                    <thead>
                        <tr>
                            <th>No</th>
                            <th>Kode Transaksi</th>
                            <th>Tanggal Pembayaran</th>
                            <th>Total Bayar</th>
                            <th>Metode Pembayaran</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse ($data as $pembayaran)
                            <tr>
                                <td>{{ $loop->iteration }}</td>
                                <td>{{ $pembayaran->kode_transaksi }}</td>
                                <td>{{ $pembayaran->tanggal_pembayaran }}</td>
                                <td>Rp{{ number_format($pembayaran->total_bayar, 0, ',', '.') }}</td>
                                <td>{{ strtoupper($pembayaran->metode_pembayaran) }}</td>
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