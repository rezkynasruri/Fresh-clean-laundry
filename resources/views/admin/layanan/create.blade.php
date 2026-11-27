<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Tambah Layanan</title>
</head>
<body>
    <h1>Tambah Data Layanan</h1>

    @if ($errors->any())
        <ul>
            @foreach ($errors->all() as $error)
                <li>{{ $error }}</li>
            @endforeach
        </ul>
    @endif

    <form action="{{ url('/admin/layanan') }}" method="POST">
        @csrf

        <label>Nama Layanan</label>
        <input type="text" name="nama_layanan"
               value="{{ old('nama_layanan') }}" required>

        <br><br>

        <label>Jenis Harga</label>
        <select name="jenis_harga" required>
            <option value="per_kg">Per Kg</option>
            <option value="paket">Paket</option>
            <option value="per_item">Per Item</option>
        </select>

        <br><br>

        <label>Harga</label>
        <input type="number" name="harga" min="0" required>

        <br><br>

        <label>Kuota Kg</label>
        <input type="number" name="kuota_kg" min="0" step="0.01">

        <br><br>

        <label>Estimasi Hari</label>
        <input type="number" name="estimasi_hari" min="0">

        <br><br>

        <label>Harga Tambahan Per Kg</label>
        <input type="number" name="harga_tambahan_per_kg" min="0">

        <br><br>

        <label>Aturan Berat</label>
        <select name="aturan_berat" required>
            <option value="bebas">Bebas</option>
            <option value="tetap">Tetap</option>
            <option value="minimum">Minimum</option>
        </select>

        <br><br>

        <label>Sifat Layanan</label>
        <select name="sifat_layanan" required>
            <option value="utama">Utama</option>
            <option value="opsional">Opsional</option>
        </select>

        <br><br>

        <button type="submit">Simpan</button>
    </form>

    <br>

    <a href="{{ url('/admin/layanan') }}">Kembali</a>
</body>
</html>
