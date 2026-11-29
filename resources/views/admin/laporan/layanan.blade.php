@extends('layouts.admin')

@section('title', 'Laporan Data Layanan')
@section('page-heading', 'Laporan Data Layanan')
@push('styles')
<link rel="stylesheet" href="{{ asset('css/laporan.css') }}">
@endpush
@push('styles')

@endpush

@section('content')

<div class="container-fluid">

    {{-- Tombol Cetak --}}
    <div class="d-flex justify-content-end mb-3 no-print">
        <button type="button"
                class="btn btn-admin-primary"
                onclick="window.print()">
            Cetak Laporan
        </button>
    </div>

    {{-- Header Laporan --}}
    <div class="report-header">
        <h2>FRESH CLEAN LAUNDRY</h2>
        <p>LAPORAN DATA LAYANAN</p>
    </div>

    {{-- Tabel Laporan --}}
    <div class="card border-0 shadow-sm">
        <div class="card-body">

            <div class="table-responsive">
                <table class="table table-bordered align-middle admin-table mb-0">

                    <thead>
                        <tr>
                            <th>No</th>
                            <th>Nama Layanan</th>
                            <th>Jenis Harga</th>
                            <th>Harga</th>
                            <th>Estimasi Hari</th>
                            <th>Status</th>
                        </tr>
                    </thead>

                    <tbody>
                        @forelse ($data as $layanan)
                            <tr>
                                <td>{{ $loop->iteration }}</td>
                                <td>{{ $layanan->nama_layanan }}</td>
                                <td>{{ $layanan->jenis_harga }}</td>
                                <td>
                                    Rp{{ number_format($layanan->harga, 0, ',', '.') }}
                                </td>
                                <td>{{ $layanan->estimasi_hari ?? '-' }}</td>
                                <td>
                                    @if ($layanan->status_aktif)
                                        <span class="badge bg-success">Aktif</span>
                                    @else
                                        <span class="badge bg-secondary">Tidak Aktif</span>
                                    @endif
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="6" class="text-center text-muted py-4">
                                    Belum ada data layanan.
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
