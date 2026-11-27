<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Tambah Proses Laundry</title>
</head>
<body>
    <h1>Tambah Proses Laundry</h1>

    <a href="/admin/proses-laundry">Kembali</a>

    <br><br>

    @if ($errors->any())
        <div style="color: red;">
            <ul>
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <form action="/admin/proses-laundry" method="POST">
        @csrf

        <label>Transaksi</label>
        <br>
        <select name="id_transaksi" required>
            <option value="">-- Pilih Transaksi --</option>
            @foreach ($transaksi as $data)
                <option value="{{ $data->id_transaksi }}">
                    {{ $data->kode_transaksi }}
                </option>
            @endforeach
        </select>

        <br><br>

        <label>Petugas Admin</label>
        <br>
        <select name="id_user" required>
            <option value="">-- Pilih Petugas --</option>
            @foreach ($admin as $data)
                <option value="{{ $data->id_user }}">
                    {{ $data->username }}
                </option>
            @endforeach
        </select>

        <br><br>

        <label>Keterangan</label>
        <br>
        <textarea name="keterangan" rows="4" cols="40"></textarea>

        <br><br>

        <button type="submit">Simpan Proses</button>
    </form>
</body>
</html>
