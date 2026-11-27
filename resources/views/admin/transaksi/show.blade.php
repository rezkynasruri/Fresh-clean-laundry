<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Detail Transaksi</title>
</head>
<body>
    <h1>Detail Transaksi</h1>

    <a href="/admin/transaksi">Kembali ke Daftar Transaksi</a>

    <hr>

    <h3>Informasi Transaksi</h3>

    <table cellpadding="8">
        <tr>
            <td>Kode Transaksi</td>
            <td>: {{ $transaksi->kode_transaksi }}</td>
        </tr>
        <tr>
            <td>Nama Pelanggan</td>
            <td>: {{ $transaksi->nama_pelanggan }}</td>
        </tr>
        <tr>
            <td>Admin</td>
            <td>: {{ $transaksi->username }}</td>
        </tr>
        <tr>
            <td>Tanggal Transaksi</td>
            <td>: {{ $transaksi->tanggal_transaksi }}</td>
        </tr>
        <tr>
            <td>Status</td>
            <td>: {{ $transaksi->status_transaksi }}</td>
        </tr>
        <tr>
            <td>Catatan</td>
            <td>: {{ $transaksi->catatan ?? '-' }}</td>
        </tr>
    </table>

    <hr>

    <h3>Rincian Layanan</h3>

    <table border="1" cellpadding="10">
        <thead>
            <tr>
                <th>Nama Layanan</th>
                <th>Jenis Harga</th>
                <th>Berat (kg)</th>
                <th>Jumlah Item</th>
                <th>Kuota Paket</th>
                <th>Berat Tambahan</th>
                <th>Harga Satuan</th>
                <th>Subtotal</th>
            </tr>
        </thead>

        <tbody>
            @php
                $total = 0;
            @endphp

            @forelse ($detail as $data)
                <tr>
                    <td>{{ $data->nama_layanan }}</td>
                    <td>{{ $data->jenis_harga }}</td>
                    <td>{{ $data->berat_kg ?? '-' }}</td>
                    <td>{{ $data->jumlah_item ?? '-' }}</td>
                    <td>{{ $data->kuota_kg ?? '-' }}</td>
                    <td>{{ $data->berat_tambahan_kg }}</td>
                    <td>
                        Rp{{ number_format($data->harga_satuan, 0, ',', '.') }}
                    </td>
                    <td>
                        Rp{{ number_format($data->subtotal, 0, ',', '.') }}
                    </td>
                </tr>

                @php
                    $total += $data->subtotal;
                @endphp
            @empty
                <tr>
                    <td colspan="8">Belum ada rincian layanan.</td>
                </tr>
            @endforelse
        </tbody>

        <tfoot>
            <tr>
                <th colspan="7">Total Transaksi</th>
                <th>
                    Rp{{ number_format($total, 0, ',', '.') }}
                </th>
            </tr>
        </tfoot>
    </table>
</body>
</html>