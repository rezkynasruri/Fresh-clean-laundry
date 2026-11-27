<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Laporan Pembayaran</title>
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
    <p>LAPORAN DATA PEMBAYARAN</p>

    <button class="no-print" onclick="window.print()">Cetak Laporan</button>

    <table>
        <thead>
            <tr>
                <th>No</th>
                <th>Kode Transaksi</th>
                <th>Tanggal Pembayaran</th>
                <th>Total Bayar</th>
                <th>Metode Pembayaran</th>
            </tr>
        </thead>
        <tbody>
            @forelse ($data as $pembayaran)
                <tr>
                    <td>{{ $loop->iteration }}</td>
                    <td>{{ $pembayaran->kode_transaksi }}</td>
                    <td>{{ $pembayaran->tanggal_pembayaran }}</td>
                    <td>Rp{{ number_format($pembayaran->total_bayar, 0, ',', '.') }}</td>
                    <td>{{ strtoupper($pembayaran->metode_pembayaran) }}</td>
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
