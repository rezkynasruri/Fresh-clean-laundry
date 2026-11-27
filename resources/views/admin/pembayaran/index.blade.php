<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Data Pembayaran</title>
</head>
<body>
    <h1>Data Pembayaran</h1>

    <a href="/admin/pembayaran/tambah">+ Tambah Pembayaran</a>
    <br><br>
    <a href="/admin/transaksi">Kembali ke Transaksi</a>

    <br><br>

    <table border="1" cellpadding="10">
        <thead>
            <tr>
                <th>ID Pembayaran</th>
                <th>Kode Transaksi</th>
                <th>Tanggal</th>
                <th>Total Bayar</th>
                <th>Metode</th>
            </tr>
        </thead>

        <tbody>
            @forelse ($pembayaran as $data)
                <tr>
                    <td>{{ $data->id_pembayaran }}</td>
                    <td>{{ $data->kode_transaksi }}</td>
                    <td>{{ $data->tanggal_pembayaran }}</td>
                    <td>Rp{{ number_format($data->total_bayar, 0, ',', '.') }}</td>
                    <td>{{ strtoupper($data->metode_pembayaran) }}</td>
                </tr>
            @empty
                <tr>
                    <td colspan="5">Belum ada data pembayaran.</td>
                </tr>
            @endforelse
        </tbody>
    </table>
</body>
</html>
