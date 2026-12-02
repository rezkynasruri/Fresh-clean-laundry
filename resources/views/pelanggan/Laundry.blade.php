@extends('layouts.pelanggan')

@section('title', 'Laundry Saya')

@push('styles')
    <link rel="stylesheet" href="{{ asset('css/pelanggan.css') }}">
@endpush

@section('content')
    <div class="dashboard-pelanggan">

        {{-- Judul halaman --}}
        <header class="pelanggan-header">
            <h1>Laundry Saya</h1>
            <p>Pantau status pesanan laundry kamu di sini.</p>
        </header>

        {{-- Daftar transaksi pelanggan --}}
        <section class="kartu-dashboard">

            <h2>Daftar Laundry</h2>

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

                                <td>
                                    <strong>{{ $item->kode_transaksi }}</strong>
                                </td>

                                <td>
                                    {{ date('d-m-Y', strtotime($item->tanggal_transaksi)) }}
                                </td>

                                <td>
                                    @php
                                        $statusClass = match ($item->status_transaksi) {
                                            'baru' => 'baru',
                                            'diproses' => 'diproses',
                                            'selesai' => 'selesai',
                                            default => 'lainnya',
                                        };
                                    @endphp

                                    <span class="badge-status {{ $statusClass }}">
                                        {{ ucfirst($item->status_transaksi) }}
                                    </span>
                                </td>
                            </tr>

                        @empty
                            <tr>
                                <td colspan="4" class="text-center py-4">
                                    Belum ada laundry yang sedang berjalan.
                                </td>
                            </tr>
                        @endforelse
                    </tbody>

                </table>
            </div>

        </section>

    </div>
@endsection
