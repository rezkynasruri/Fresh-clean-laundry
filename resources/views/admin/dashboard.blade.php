
@extends('layouts.admin')

@section('title', 'Dashboard Admin')
@section('page-heading', 'Dashboard Admin')

@section('content')

<div class="container-fluid">

    {{-- Judul Dashboard --}}
    <div class="mb-4">
        <h1 class="admin-page-title">Dashboard</h1>
        <p>Selamat datang di Fresh Clean Laundry.</p>
    </div>

    {{-- Statistik --}}
    <div class="row g-3 mb-4">

        <div class="col-12 col-sm-6 col-xl-3">
            <div class="card shadow-sm border-0 h-100">
                <div class="card-body">
                    <h6 class="text-muted">Total Pelanggan</h6>
                    <h3>{{ $totalPelanggan }}</h3>
                </div>
            </div>
        </div>

        <div class="col-12 col-sm-6 col-xl-3">
            <div class="card shadow-sm border-0 h-100">
                <div class="card-body">
                    <h6 class="text-muted">Total Layanan</h6>
                    <h3>{{ $totalLayanan }}</h3>
                </div>
            </div>
        </div>

        <div class="col-12 col-sm-6 col-xl-3">
            <div class="card shadow-sm border-0 h-100">
                <div class="card-body">
                    <h6 class="text-muted">Total Transaksi</h6>
                    <h3>{{ $totalTransaksi }}</h3>
                </div>
            </div>
        </div>

        <div class="col-12 col-sm-6 col-xl-3">
            <div class="card shadow-sm border-0 h-100">
                <div class="card-body">
                    <h6 class="text-muted">Transaksi Berjalan</h6>
                    <h3>{{ $transaksiBerjalan }}</h3>
                </div>
            </div>
        </div>

    </div>

    {{-- Transaksi Terbaru --}}
    <div class="card shadow-sm border-0">

        <div class="card-header bg-white py-3">
            <h5 class="mb-0">Transaksi Terbaru</h5>
        </div>

        <div class="card-body">

            <div class="table-responsive">
                <table class="table table-hover align-middle mb-0">

                    <thead>
                        <tr>
                            <th>Kode Transaksi</th>
                            <th>Nama Pelanggan</th>
                            <th>Status</th>
                        </tr>
                    </thead>

                    <tbody>
                        @forelse ($transaksiTerbaru as $item)
                            <tr>
                                <td>
                                    {{ $item->kode_transaksi }}
                                </td>

                                <td>
                                    {{ $item->nama_pelanggan }}
                                </td>

                                <td>
                                    @if ($item->status_transaksi === 'selesai')
                                        <span class="badge bg-success">
                                            Selesai
                                        </span>
                                    @elseif ($item->status_transaksi === 'dibatalkan')
                                        <span class="badge bg-danger">
                                            Dibatalkan
                                        </span>
                                    @elseif ($item->status_transaksi === 'baru')
                                        <span class="badge bg-secondary">
                                            Baru
                                        </span>
                                    @else
                                        <span class="badge bg-warning text-dark">
                                            {{ ucfirst($item->status_transaksi) }}
                                        </span>
                                    @endif
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="3" class="text-center text-muted">
                                    Belum ada transaksi.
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
