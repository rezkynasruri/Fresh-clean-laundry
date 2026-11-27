<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Data Layanan</title>
</head>
<body>
    <h1>Data Layanan</h1>

    <a href="{{ url('/admin/layanan/tambah') }}">
        + Tambah Layanan
    </a>

    <br><br>

    <table border="1" cellpadding="8">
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
                    <td>{{ $data->status_aktif ? 'Aktif' : 'Tidak Aktif' }}</td>
                </tr>
            @empty
                <tr>
                    <td colspan="9">Belum ada data layanan.</td>
                </tr>
            @endforelse
        </tbody>
    </table>
</body>
</html>
