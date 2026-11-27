<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Tambah Transaksi</title>
</head>
<body>
    <h1>Tambah Transaksi</h1>

    <a href="/admin/transaksi">Kembali</a>

    @if ($errors->any())
        <div>
            <strong>Terjadi kesalahan:</strong>
            <ul>
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <form action="/admin/transaksi" method="POST">
        @csrf

        <h3>Data Transaksi</h3>

        <label>Pelanggan</label><br>
        <select name="id_pelanggan" required>
            <option value="">-- Pilih Pelanggan --</option>
            @foreach ($pelanggan as $data)
                <option value="{{ $data->id_pelanggan }}">
                    {{ $data->nama_pelanggan }}
                </option>
            @endforeach
        </select>

        <br><br>

        <label>Admin yang menangani</label><br>
        <select name="id_user" required>
            <option value="">-- Pilih Admin --</option>
            @foreach ($users as $data)
                <option value="{{ $data->id_user }}">
                    {{ $data->username }}
                </option>
            @endforeach
        </select>

        <hr>

        <h3>Detail Layanan</h3>

        @foreach ($layanan as $index => $data)
            <div>
                <input
                    type="checkbox"
                    name="layanan_id[]"
                    value="{{ $data->id_layanan }}"
                    id="layanan{{ $index }}"
                >

                <label for="layanan{{ $index }}">
                    {{ $data->nama_layanan }}
                    ({{ $data->jenis_harga }})
                    - Rp{{ number_format($data->harga, 0, ',', '.') }}
                </label>

                <br>

                @if ($data->jenis_harga === 'per_kg' || $data->jenis_harga === 'paket')
                    <label>Berat (kg)</label>
                    <input
                        type="number"
                        name="berat_kg[{{ $data->id_layanan }}]"
                        step="0.01"
                        min="0.01"
                    >
                @elseif ($data->jenis_harga === 'per_item')
                    <label>Jumlah item</label>
                    <input
                        type="number"
                        name="jumlah_item[{{ $data->id_layanan }}]"
                        min="1"
                    >
                @endif

                <br><br>
            </div>
        @endforeach

        <hr>

        <h3>Catatan</h3>

        <textarea
            name="catatan"
            rows="4"
            cols="40"
            placeholder="Catatan tambahan (opsional)"
        ></textarea>

        <br><br>

        <button type="submit">Simpan Transaksi</button>
    </form>
</body>
</html>