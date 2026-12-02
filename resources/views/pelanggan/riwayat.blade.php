@extends('layouts.pelanggan')

@section('title', 'Riwayat Transaksi')

@push('styles')
    <link rel="stylesheet" href="{{ asset('css/pelanggan.css') }}">
@endpush

@section('content')
    <div class="dashboard-pelanggan">

        <header class="pelanggan-header">
            <h1>Riwayat Transaksi</h1>
            <p>Semua catatan transaksi laundry kamu.</p>
        </header>

        <section class="kartu-dashboard">

            <h2>Semua Transaksi</h2>

            <div class="table-responsive">
                <table class="table tabel-riwayat align-middle">

                    <thead>
                        <tr>
                            <th>No.</th>
                            <th>Kode Transaksi</th>
                            <th>Tanggal</th>
                            <th>Status</th>
                        </tr>
                    </thead>

                    <tbody>
                        @forelse ($transaksi as $item)
                            <tr>
                                <td>{{ $loop->iteration }}</td>
                                <td><strong>{{ $item->kode_transaksi }}</strong></td>
                                <td>
                                    {{ date('d-m-Y', strtotime($item->tanggal_transaksi)) }}
                                </td>
                                <span class="badge-status {{ $item->status_transaksi }}">
                                    {{ ucfirst($item->status_transaksi) }}
                                </span>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="4" class="text-center py-4">
                                    Belum ada riwayat transaksi.
                                </td>
                            </tr>
                        @endforelse
                    </tbody>

                </table>
            </div>

        </section>
    </div>
@endsection
