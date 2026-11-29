@extends('layouts.admin')

@section('title', 'Pusat Laporan')
@section('page-heading', 'Pusat Laporan')

@section('content')

<div class="container-fluid">

    <div class="mb-4">
        <h1 class="admin-page-title mb-1">Pusat Laporan</h1>
        <p class="text-muted mb-0">
            Pilih jenis laporan yang ingin dilihat atau dicetak.
        </p>
    </div>

    <div class="row g-4">

        {{-- Laporan Pelanggan --}}
        <div class="col-12 col-md-6 col-xl-4">
            <div class="card border-0 shadow-sm h-100">
                <div class="card-body">
                    <h5 class="fw-bold">Laporan Pelanggan</h5>
                    <p class="text-muted">
                        Melihat seluruh data pelanggan.
                    </p>
                    <a href="{{ url('/admin/laporan/pelanggan') }}"
                       class="btn btn-admin-primary">
                        Lihat Laporan
                    </a>
                </div>
            </div>
        </div>

        {{-- Laporan Layanan --}}
        <div class="col-12 col-md-6 col-xl-4">
            <div class="card border-0 shadow-sm h-100">
                <div class="card-body">
                    <h5 class="fw-bold">Laporan Layanan</h5>
                    <p class="text-muted">
                        Melihat data layanan dan harga.
                    </p>
                    <a href="{{ url('/admin/laporan/layanan') }}"
                       class="btn btn-admin-primary">
                        Lihat Laporan
                    </a>
                </div>
            </div>
        </div>

        {{-- Laporan Pembayaran --}}
        <div class="col-12 col-md-6 col-xl-4">
            <div class="card border-0 shadow-sm h-100">
                <div class="card-body">
                    <h5 class="fw-bold">Laporan Pembayaran</h5>
                    <p class="text-muted">
                        Melihat riwayat pembayaran transaksi.
                    </p>
                    <a href="{{ url('/admin/laporan/pembayaran') }}"
                       class="btn btn-admin-primary">
                        Lihat Laporan
                    </a>
                </div>
            </div>
        </div>

        {{-- Laporan Proses Laundry --}}
        <div class="col-12 col-md-6 col-xl-4">
            <div class="card border-0 shadow-sm h-100">
                <div class="card-body">
                    <h5 class="fw-bold">Laporan Proses Laundry</h5>
                    <p class="text-muted">
                        Melihat riwayat proses pengerjaan laundry.
                    </p>
                    <a href="{{ url('/admin/laporan/proses-laundry') }}"
                       class="btn btn-admin-primary">
                        Lihat Laporan
                    </a>
                </div>
            </div>
        </div>

        {{-- Laporan Transaksi --}}
        <div class="col-12 col-md-6 col-xl-4">
            <div class="card border-0 shadow-sm h-100">
                <div class="card-body">
                    <h5 class="fw-bold">Laporan Transaksi</h5>
                    <p class="text-muted">
                        Melihat seluruh data transaksi.
                    </p>
                    <a href="{{ url('/admin/laporan/transaksi') }}"
                       class="btn btn-admin-primary">
                        Lihat Laporan
                    </a>
                </div>
            </div>
        </div>

    </div>

</div>

@endsection
