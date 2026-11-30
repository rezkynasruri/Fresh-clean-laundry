@extends('layouts.admin')

@section('title', 'Tambah Pembayaran')
@section('page-heading', 'Data Pembayaran')

@section('content')

<div class="container-fluid">

    {{-- Judul Halaman --}}
    <div class="mb-4">
        <h1 class="admin-page-title mb-1">Tambah Pembayaran</h1>
        <p class="text-muted mb-0">
            Catat pembayaran transaksi Fresh Clean Laundry.
        </p>
    </div>

    {{-- Validasi --}}
    @if ($errors->any())
        <div class="alert alert-danger">
            <strong>Terjadi kesalahan:</strong>
            <ul class="mb-0">
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    {{-- Form Pembayaran --}}
    <div class="card border-0 shadow-sm">
        <div class="card-body">

            <form action="{{ url('/admin/pembayaran') }}" method="POST">
                @csrf

                {{-- Pilih Transaksi --}}
                <div class="mb-3">
                    <label for="id_transaksi" class="form-label">
                        Transaksi
                    </label>

                    <select
                        name="id_transaksi"
                        id="id_transaksi"
                        class="form-select"
                        required
                    >
                        <option value="">-- Pilih Transaksi --</option>

                        @foreach ($transaksi as $data)
                            <option
                                value="{{ $data->id_transaksi }}"
                                {{ old('id_transaksi') == $data->id_transaksi ? 'selected' : '' }}
                            >
                                {{ $data->kode_transaksi }}
                                - Tagihan Rp{{ number_format($data->total_tagihan, 0, ',', '.') }}
                            </option>
                        @endforeach
                    </select>
                </div>

                {{-- Jumlah Pembayaran --}}
                <div class="mb-3">
                    <label for="total_bayar" class="form-label">
                        Jumlah Pembayaran
                    </label>

                    <input
                        type="number"
                        name="total_bayar"
                        id="total_bayar"
                        class="form-control"
                        min="1"
                        step="0.01"
                        value="{{ old('total_bayar') }}"
                        required
                    >
                </div>

                {{-- Metode Pembayaran --}}
                <div class="mb-4">
                    <label for="metode_pembayaran" class="form-label">
                        Metode Pembayaran
                    </label>

                    <select
                        name="metode_pembayaran"
                        id="metode_pembayaran"
                        class="form-select"
                        required
                    >
                        <option value="">-- Pilih Metode --</option>

                        <option value="tunai"
                            {{ old('metode_pembayaran') == 'tunai' ? 'selected' : '' }}>
                            Tunai
                        </option>

                        <option value="transfer"
                            {{ old('metode_pembayaran') == 'transfer' ? 'selected' : '' }}>
                            Transfer
                        </option>

                        <option value="qris"
                            {{ old('metode_pembayaran') == 'qris' ? 'selected' : '' }}>
                            QRIS
                        </option>
                    </select>
                </div>

                {{-- Tombol --}}
                <div class="d-flex gap-2">

                    <button type="submit" class="btn btn-admin-primary">
                        Simpan Pembayaran
                    </button>

                    <a href="{{ url('/admin/pembayaran') }}"
                       class="btn btn-outline-secondary">
                        Kembali
                    </a>

                </div>

            </form>

        </div>
    </div>

</div>

@endsection
