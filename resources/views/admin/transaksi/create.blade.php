@extends('layouts.admin')

@section('title', 'Tambah Transaksi')
@section('page-heading', 'Data Transaksi')

@section('content')

<div class="container-fluid">

    {{-- Judul Halaman --}}
    <div class="mb-4">
        <h1 class="admin-page-title mb-1">Tambah Transaksi</h1>
        <p class="text-muted mb-0">
            Buat transaksi laundry baru Fresh Clean Laundry.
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

    <form action="{{ url('/admin/transaksi') }}" method="POST">
        @csrf

        {{-- Data Transaksi --}}
        <div class="card border-0 shadow-sm mb-4">
            <div class="card-body">

                <h5 class="mb-4">Data Transaksi</h5>

                <div class="mb-3">
                    <label for="id_pelanggan" class="form-label">
                        Pelanggan
                    </label>

                    <select
                        name="id_pelanggan"
                        id="id_pelanggan"
                        class="form-select"
                        required
                    >
                        <option value="">-- Pilih Pelanggan --</option>

                        @foreach ($pelanggan as $data)
                            <option
                                value="{{ $data->id_pelanggan }}"
                                {{ old('id_pelanggan') == $data->id_pelanggan ? 'selected' : '' }}
                            >
                                {{ $data->nama_pelanggan }}
                            </option>
                        @endforeach
                    </select>
                </div>

                <div class="mb-3">
                    <label for="id_user" class="form-label">
                        Admin yang Menangani
                    </label>

                    <select
                        name="id_user"
                        id="id_user"
                        class="form-select"
                        required
                    >
                        <option value="">-- Pilih Admin --</option>

                        @foreach ($users as $data)
                            <option
                                value="{{ $data->id_user }}"
                                {{ old('id_user') == $data->id_user ? 'selected' : '' }}
                            >
                                {{ $data->username }}
                            </option>
                        @endforeach
                    </select>
                </div>

            </div>
        </div>

        {{-- Detail Layanan --}}
        <div class="card border-0 shadow-sm mb-4">
            <div class="card-body">

                <h5 class="mb-2">Detail Layanan</h5>
                <p class="text-muted small mb-4">
                    Pilih layanan yang ingin dimasukkan ke transaksi.
                </p>

                @forelse ($layanan as $index => $data)

                    <div class="border rounded p-3 mb-3">

                        <div class="form-check mb-3">
                            <input
                                type="checkbox"
                                name="layanan_id[]"
                                value="{{ $data->id_layanan }}"
                                id="layanan{{ $index }}"
                                class="form-check-input"
                                {{ in_array($data->id_layanan, old('layanan_id', [])) ? 'checked' : '' }}
                            >

                            <label
                                for="layanan{{ $index }}"
                                class="form-check-label fw-semibold"
                            >
                                {{ $data->nama_layanan }}
                                ({{ $data->jenis_harga }})
                                - Rp{{ number_format($data->harga, 0, ',', '.') }}
                            </label>
                        </div>

                        @if ($data->jenis_harga === 'per_kg' || $data->jenis_harga === 'paket')

                            <label class="form-label">
                                Berat (kg)
                            </label>

                            <input
                                type="number"
                                name="berat_kg[{{ $data->id_layanan }}]"
                                class="form-control"
                                step="0.01"
                                min="0.01"
                                value="{{ old('berat_kg.' . $data->id_layanan) }}"
                            >

                        @elseif ($data->jenis_harga === 'per_item')

                            <label class="form-label">
                                Jumlah Item
                            </label>

                            <input
                                type="number"
                                name="jumlah_item[{{ $data->id_layanan }}]"
                                class="form-control"
                                min="1"
                                value="{{ old('jumlah_item.' . $data->id_layanan) }}"
                            >

                        @endif

                    </div>

                @empty

                    <div class="alert alert-warning mb-0">
                        Belum ada layanan aktif. Tambahkan layanan terlebih dahulu.
                    </div>

                @endforelse

            </div>
        </div>

        {{-- Catatan --}}
        <div class="card border-0 shadow-sm mb-4">
            <div class="card-body">

                <h5 class="mb-3">Catatan</h5>

                <textarea
                    name="catatan"
                    class="form-control"
                    rows="4"
                    placeholder="Catatan tambahan (opsional)"
                >{{ old('catatan') }}</textarea>

            </div>
        </div>

        {{-- Tombol --}}
        <div class="d-flex gap-2 mb-4">

            <button type="submit" class="btn btn-admin-primary">
                Simpan Transaksi
            </button>

            <a href="{{ url('/admin/transaksi') }}"
               class="btn btn-outline-secondary">
                Kembali
            </a>

        </div>

    </form>

</div>

@endsection
