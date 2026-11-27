<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Laporan Transaksi</title>
    <style>
        body { font-family: Arial, sans-serif; margin: 30px; }
        h2, p { text-align: center; }
        table { width: 100%; border-collapse: collapse; margin-top: 25px; }
        th, td { border: 1px solid black; padding: 8px; text-align: left; }
        th { background: #eeeeee; }
        @media print { .no-print { display: none; } }
    </style>
</head>
<body>
    <h2>FRESH CLEAN LAUNDRY</h2>
    <p>LAPORAN DATA TRANSAKSI</p>

    <button class="no-print" onclick="window.print()">Cetak Laporan</button>

    <table>
        <thead>
            <tr>
                <th>No</th>
                <th>Kode Transaksi</th>
                <th>Nama Pelanggan</th>
                <th>Tanggal</th>
                <th>Jumlah Detail</th>
                <th>Total Tagihan</th>
                <th>Status</th>
            </tr>
        </thead>
        <tbody>
            @forelse ($data as $transaksi)
                <tr>
                    <td>{{ $loop->iteration }}</td>
                    <td>{{ $transaksi->kode_transaksi }}</td>
                    <td>{{ $transaksi->nama_pelanggan }}</td>
                    <td>{{ $transaksi->tanggal_transaksi }}</td>
                    <td>{{ $transaksi->jumlah_detail }}</td>
                    <td>Rp{{ number_format($transaksi->total_tagihan, 0, ',', '.') }}</td>
                    <td>{{ $transaksi->status_transaksi }}</td>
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
