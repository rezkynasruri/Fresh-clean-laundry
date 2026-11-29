
@extends('layouts.pelanggan')

@section('title', 'Profil Pelanggan')

@push('styles')
    <link rel="stylesheet" href="{{ asset('css/pelanggan.css') }}">
@endpush

@section('content')
<div class="dashboard-pelanggan">

    <header class="pelanggan-header">
        <h1>Profil Saya</h1>
        <p>Informasi akun dan data pribadi kamu.</p>
    </header>

    <section class="kartu-dashboard">

        <h2>Informasi Pelanggan</h2>

        <div class="profil-info">

            <div class="profil-item">
                <label>Username</label>
                <p>{{ auth()->user()->username }}</p>
            </div>

            <div class="profil-item">
                <label>Nama Lengkap</label>
                <p>{{ $pelanggan->nama_pelanggan ?? '-' }}</p>
            </div>

            <div class="profil-item">
                <label>Nomor HP</label>
                <p>{{ $pelanggan->no_hp ?? '-' }}</p>
            </div>

            <div class="profil-item">
                <label>Alamat</label>
                <p>{{ $pelanggan->alamat ?? '-' }}</p>
            </div>

        </div>

    </section>
</div>
@endsection
