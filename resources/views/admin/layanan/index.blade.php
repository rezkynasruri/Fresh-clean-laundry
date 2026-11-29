@extends('layouts.admin')

@section('title', 'Data Layanan')
@section('page-heading', 'Data Layanan')

@section('content')

<div class="container-fluid">

    {{-- Judul Halaman --}}
    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h1 class="admin-page-title mb-1">Data Layanan</h1>
            <p class="text-muted mb-0">
                Kelola layanan Fresh Clean Laundry.
            </p>
        </div>

        <a href="{{ url('/admin/layanan/tambah') }}"
           class="btn btn-admin-primary">
            + Tambah Layanan
        </a>
    </div>

    {{-- Tabel Layanan --}}
    <div class="card border-0 shadow-sm">
        <div class="card-body">

            <div class="table-responsive">
                <table class="table table-hover align-middle admin-table mb-0">

                    <thead>
                        <tr>
                            <th>ID</th>
                            <th>Nama Layanan</th>
                            <th>Jenis Harga</th>
                            <th>Harga</th>
                            <th>Kuota Kg</th>
                            <th>Estimasi Hari</th>
                            <th>Aturan Berat</th>
                            <th>Sifat Layanan</th>
                            <th>Status</th>
                        </tr>
                    </thead>

                    <tbody>
                        @forelse ($layanan as $data)
                            <tr>
                                <td>{{ $data->id_layanan }}</td>
                                <td>{{ $data->nama_layanan }}</td>
                                <td>{{ $data->jenis_harga }}</td>
                                <td>Rp{{ number_format($data->harga, 0, ',', '.') }}</td>
                                <td>{{ $data->kuota_kg ?? '-' }}</td>
                                <td>{{ $data->estimasi_hari ?? '-' }}</td>
                                <td>{{ $data->aturan_berat }}</td>
                                <td>{{ $data->sifat_layanan }}</td>
                                <td>
                                    @if ($data->status_aktif)
                                        <span class="badge bg-success">Aktif</span>
                                    @else
                                        <span class="badge bg-secondary">Tidak Aktif</span>
                                    @endif
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="9" class="text-center text-muted py-4">
                                    Belum ada data layanan.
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
