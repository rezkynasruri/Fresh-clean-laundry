<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Data Transaksi</title>
</head>
<body>
    <h1>Data Transaksi</h1>

    <a href="/admin/transaksi/tambah">+ Tambah Transaksi</a>

    <br><br>

    <table border="1" cellpadding="10">
        <thead>
            <tr>
                <th>ID</th>
                <th>Kode Transaksi</th>
                <th>Nama Pelanggan</th>
                <th>Admin</th>
                <th>Tanggal</th>
                <th>Status</th>
                <th>Aksi</th>
            </tr>
        </thead>

        <tbody>
            @forelse ($transaksi as $data)
                <tr>
                    <td>{{ $data->id_transaksi }}</td>
                    <td>{{ $data->kode_transaksi }}</td>
                    <td>{{ $data->nama_pelanggan }}</td>
                    <td>{{ $data->username }}</td>
                    <td>{{ $data->tanggal_transaksi }}</td>
                    <td>{{ $data->status_transaksi }}</td>
                    <td>
                        <a href="/admin/transaksi/{{ $data->id_transaksi }}">
                            Detail
                        </a>
                    </td>
                </tr>
            @empty
                <tr>
                    <td colspan="7">Belum ada data transaksi.</td>
                </tr>
            @endforelse
        </tbody>
    </table>
</body>
</html> 