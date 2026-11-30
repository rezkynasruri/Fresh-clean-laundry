@extends('layouts.admin')

@section('title', 'Tambah Layanan')
@section('page-heading', 'Data Layanan')

@section('content')

<div class="container-fluid">

    {{-- Judul Halaman --}}
    <div class="mb-4">
        <h1 class="admin-page-title mb-1">Tambah Layanan</h1>
        <p class="text-muted mb-0">
            Tambahkan jenis layanan baru Fresh Clean Laundry.
        </p>
    </div>

    {{-- Validasi --}}
    @if ($errors->any())
        <div class="alert alert-danger">
            <ul class="mb-0">
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    {{-- Form Tambah Layanan --}}
    <div class="card border-0 shadow-sm">
        <div class="card-body">

            <form action="{{ url('/admin/layanan') }}" method="POST">
                @csrf

                <div class="mb-3">
                    <label class="form-label" for="nama_layanan">
                        Nama Layanan
                    </label>
                    <input
                        type="text"
                        id="nama_layanan"
                        name="nama_layanan"
                        class="form-control"
                        value="{{ old('nama_layanan') }}"
                        required
                    >
                </div>

                <div class="mb-3">
                    <label class="form-label" for="jenis_harga">
                        Jenis Harga
                    </label>
                    <select
                        name="jenis_harga"
                        id="jenis_harga"
                        class="form-select"
                        required
                    >
                        <option value="per_kg" {{ old('jenis_harga') == 'per_kg' ? 'selected' : '' }}>Per Kg</option>
                        <option value="paket" {{ old('jenis_harga') == 'paket' ? 'selected' : '' }}>Paket</option>
                        <option value="per_item" {{ old('jenis_harga') == 'per_item' ? 'selected' : '' }}>Per Item</option>
                    </select>
                </div>

                <div class="mb-3">
                    <label class="form-label" for="harga">
                        Harga
                    </label>
                    <input
                        type="number"
                        id="harga"
                        name="harga"
                        class="form-control"
                        min="0"
                        value="{{ old('harga') }}"
                        required
                    >
                </div>

                <div class="mb-3">
                    <label class="form-label" for="kuota_kg">
                        Kuota Kg
                    </label>
                    <input
                        type="number"
                        id="kuota_kg"
                        name="kuota_kg"
                        class="form-control"
                        min="0"
                        step="0.01"
                        value="{{ old('kuota_kg') }}"
                    >
                </div>

                <div class="mb-3">
                    <label class="form-label" for="estimasi_hari">
                        Estimasi Hari
                    </label>
                    <input
                        type="number"
                        id="estimasi_hari"
                        name="estimasi_hari"
                        class="form-control"
                        min="0"
                        value="{{ old('estimasi_hari') }}"
                    >
                </div>

                <div class="mb-3">
                    <label class="form-label" for="harga_tambahan_per_kg">
                        Harga Tambahan Per Kg
                    </label>
                    <input
                        type="number"
                        id="harga_tambahan_per_kg"
                        name="harga_tambahan_per_kg"
                        class="form-control"
                        min="0"
                        value="{{ old('harga_tambahan_per_kg') }}"
                    >
                </div>

                <div class="mb-3">
                    <label class="form-label" for="aturan_berat">
                        Aturan Berat
                    </label>
                    <select
                        name="aturan_berat"
                        id="aturan_berat"
                        class="form-select"
                        required
                    >
                        <option value="bebas" {{ old('aturan_berat') == 'bebas' ? 'selected' : '' }}>Bebas</option>
                        <option value="tetap" {{ old('aturan_berat') == 'tetap' ? 'selected' : '' }}>Tetap</option>
                        <option value="minimum" {{ old('aturan_berat') == 'minimum' ? 'selected' : '' }}>Minimum</option>
                    </select>
                </div>

                <div class="mb-4">
                    <label class="form-label" for="sifat_layanan">
                        Sifat Layanan
                    </label>
                    <select
                        name="sifat_layanan"
                        id="sifat_layanan"
                        class="form-select"
                        required
                    >
                        <option value="utama" {{ old('sifat_layanan') == 'utama' ? 'selected' : '' }}>Utama</option>
                        <option value="opsional" {{ old('sifat_layanan') == 'opsional' ? 'selected' : '' }}>Opsional</option>
                    </select>
                </div>

                <div class="d-flex gap-2">
                    <button type="submit" class="btn btn-admin-primary">
                        Simpan
                    </button>

                    <a href="{{ url('/admin/layanan') }}"
                       class="btn btn-outline-secondary">
                        Kembali
                    </a>
                </div>

            </form>

        </div>
    </div>

</div>

@endsection