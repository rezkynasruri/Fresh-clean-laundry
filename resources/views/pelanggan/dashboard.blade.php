
@extends('layouts.pelanggan')

@section('title', 'Dashboard Pelanggan')

@push('styles')
    <link rel="stylesheet" href="{{ asset('css/pelanggan.css') }}">
@endpush

@section('content')
<div class="dashboard-pelanggan">

    {{-- Header --}}
    <header class="pelanggan-header">
        <h1>Halo, {{ auth()->user()->username }}!</h1>
        <p>Selamat datang kembali. Berikut informasi laundry kamu.</p>
    </header>

    {{-- Ringkasan transaksi --}}
    <div class="ringkasan-pelanggan">

        <div class="kartu-ringkasan">
            <h2>{{ $jumlahAktif }}</h2>
            <p>Laundry Aktif</p>
        </div>

        <div class="kartu-ringkasan selesai">
            <h2>{{ $jumlahSelesai }}</h2>
            <p>Transaksi Selesai</p>
        </div>

    </div>

    <div class="dashboard-grid">

        {{-- Status laundry terbaru --}}
        <section class="kartu-dashboard">

            <h2>Status Laundry Terbaru</h2>

            @if ($transaksiTerbaru)

                <div class="judul-status">
                    <h3>{{ $transaksiTerbaru->kode_transaksi }}</h3>

                    <span class="badge-status">
                        {{ ucfirst($transaksiTerbaru->status) }}
                    </span>
                </div>

                <p>
                    Tanggal transaksi:
                    {{ date('d-m-Y', strtotime($transaksiTerbaru->tanggal_transaksi)) }}
                </p>

            @else

                <p>Belum ada transaksi laundry.</p>

            @endif

        </section>

        {{-- Riwayat transaksi terbaru --}}
        <section class="kartu-dashboard">

            <h2>Riwayat Transaksi</h2>

            <div class="table-responsive">
                <table class="table tabel-riwayat">

                    <thead>
                        <tr>
                            <th>Kode</th>
                            <th>Tanggal</th>
                            <th>Status</th>
                        </tr>
                    </thead>

                    <tbody>

                        @forelse ($transaksi->take(5) as $item)

                            <tr>
                                <td>{{ $item->kode_transaksi }}</td>

                                <td>
                                    {{ date('d-m-Y', strtotime($item->tanggal_transaksi)) }}
                                </td>

                                <td>
                                    <span class="badge-status">
                                        {{ ucfirst($item->status) }}
                                    </span>
                                </td>
                            </tr>

                        @empty

                            <tr>
                                <td colspan="3" class="text-center py-4">
                                    Belum ada riwayat transaksi.
                                </td>
                            </tr>

                        @endforelse

                    </tbody>

                </table>
            </div>

        </section>

    </div>
</div>
@endsection
