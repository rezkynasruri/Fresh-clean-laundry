@extends('layouts.admin')

@section('title', 'Laporan Data Pelanggan')
@section('page-heading', 'Laporan Data Pelanggan')

@push('styles')
<link rel="stylesheet" href="{{ asset('css/laporan.css') }}">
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
        <p>LAPORAN DATA PELANGGAN</p>
    </div>

    {{-- Tabel Laporan --}}
    <div class="card border-0 shadow-sm">
        <div class="card-body">

            <div class="table-responsive">
                <table class="table table-bordered align-middle admin-table mb-0">

                    <thead>
                        <tr>
                            <th>No</th>
                            <th>Nama Pelanggan</th>
                            <th>No. HP</th>
                            <th>Alamat</th>
                        </tr>
                    </thead>

                    <tbody>
                        @forelse ($data as $pelanggan)
                            <tr>
                                <td>{{ $loop->iteration }}</td>
                                <td>{{ $pelanggan->nama_pelanggan }}</td>
                                <td>{{ $pelanggan->no_hp ?? '-' }}</td>
                                <td>{{ $pelanggan->alamat ?? '-' }}</td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="4" class="text-center text-muted py-4">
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
