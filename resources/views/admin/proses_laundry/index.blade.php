<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Data Proses Laundry</title>
</head>
<body>
    <h1>Data Proses Laundry</h1>

    <a href="/admin/proses-laundry/tambah">Tambah Proses Laundry</a>

    <br><br>

    <table border="1" cellpadding="8" cellspacing="0">
        <thead>
            <tr>
                <th>No</th>
                <th>Kode Transaksi</th>
                <th>Status Proses</th>
                <th>Petugas</th>
                <th>Keterangan</th>
                <th>Waktu Update</th>
            </tr>
        </thead>

        <tbody>
            @forelse ($proses as $data)
                <tr>
                    <td>{{ $loop->iteration }}</td>
                    <td>{{ $data->kode_transaksi }}</td>
                    <td>{{ ucfirst(str_replace('_', ' ', $data->status_proses)) }}</td>
                    <td>{{ $data->username ?? '-' }}</td>
                    <td>{{ $data->keterangan ?? '-' }}</td>
                    <td>{{ $data->waktu_update }}</td>
                </tr>
            @empty
                <tr>
                    <td colspan="6">Belum ada data proses laundry.</td>
                </tr>
            @endforelse
        </tbody>
    </table>
</body>
</html>
