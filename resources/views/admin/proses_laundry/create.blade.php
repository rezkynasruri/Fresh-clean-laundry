@extends('layouts.admin')

@section('title', 'Tambah Proses Laundry')
@section('page-heading', 'Proses Laundry')

@section('content')

<div class="container-fluid">

    {{-- Judul Halaman --}}
    <div class="mb-4">
        <h1 class="admin-page-title mb-1">Tambah Proses Laundry</h1>
        <p class="text-muted mb-0">
            Catat proses pengerjaan laundry Fresh Clean Laundry.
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

    {{-- Form Proses Laundry --}}
    <div class="card border-0 shadow-sm">
        <div class="card-body">

            <form action="{{ url('/admin/proses-laundry') }}" method="POST">
                @csrf

                {{-- Transaksi --}}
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
                            </option>
                        @endforeach
                    </select>
                </div>

                {{-- Petugas Admin --}}
                <div class="mb-3">
                    <label for="id_user" class="form-label">
                        Petugas Admin
                    </label>

                    <select
                        name="id_user"
                        id="id_user"
                        class="form-select"
                        required
                    >
                        <option value="">-- Pilih Petugas --</option>

                        @foreach ($admin as $data)
                            <option
                                value="{{ $data->id_user }}"
                                {{ old('id_user') == $data->id_user ? 'selected' : '' }}
                            >
                                {{ $data->username }}
                            </option>
                        @endforeach
                    </select>
                </div>

                {{-- Keterangan --}}
                <div class="mb-4">
                    <label for="keterangan" class="form-label">
                        Keterangan
                    </label>

                    <textarea
                        name="keterangan"
                        id="keterangan"
                        class="form-control"
                        rows="4"
                        placeholder="Masukkan keterangan proses laundry..."
                    >{{ old('keterangan') }}</textarea>
                </div>

                {{-- Tombol --}}
                <div class="d-flex gap-2">

                    <button type="submit" class="btn btn-admin-primary">
                        Simpan Proses
                    </button>

                    <a href="{{ url('/admin/proses-laundry') }}"
                       class="btn btn-outline-secondary">
                        Kembali
                    </a>

                </div>

            </form>

        </div>
    </div>

</div>

@endsection
