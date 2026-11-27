<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Data Pelanggan</title>
</head>
<body>
    <h1>Data Pelanggan</h1>

    <a href="{{ url('/admin/pelanggan/tambah') }}">
        + Tambah Pelanggan
    </a>

    <br><br>

    <table border="1" cellpadding="8">
        <thead>
            <tr>
                <th>ID</th>
                <th>Nama Pelanggan</th>
                <th>No. HP</th>
                <th>Alamat</th>
                <th>Username</th>
            </tr>
        </thead>

        <tbody>
            @forelse ($pelanggan as $data)
                <tr>
                    <td>{{ $data->id_pelanggan }}</td>
                    <td>{{ $data->nama_pelanggan }}</td>
                    <td>{{ $data->no_hp ?? '-' }}</td>
                    <td>{{ $data->alamat ?? '-' }}</td>
                    <td>{{ $data->username ?? '-' }}</td>
                </tr>
            @empty
                <tr>
                    <td colspan="5">Belum ada data pelanggan.</td>
                </tr>
            @endforelse
        </tbody>
    </table>
</body>
</html>
