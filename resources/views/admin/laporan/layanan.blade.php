<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Laporan Data Layanan</title>

    <style>
        body {
            font-family: Arial, sans-serif;
            margin: 30px;
        }

        h2, p {
            text-align: center;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 25px;
        }

        th, td {
            border: 1px solid black;
            padding: 8px;
            text-align: left;
        }

        th {
            background: #eeeeee;
        }

        @media print {
            .no-print {
                display: none;
            }
        }
    </style>
</head>
<body>

    <h2>FRESH CLEAN LAUNDRY</h2>
    <p>LAPORAN DATA LAYANAN</p>

    <button class="no-print" onclick="window.print()">
        Cetak Laporan
    </button>

    <table>
        <thead>
            <tr>
                <th>No</th>
                <th>Nama Layanan</th>
                <th>Jenis Harga</th>
                <th>Harga</th>
                <th>Estimasi Hari</th>
                <th>Status</th>
            </tr>
        </thead>

        <tbody>
            @forelse ($data as $layanan)
                <tr>
                    <td>{{ $loop->iteration }}</td>
                    <td>{{ $layanan->nama_layanan }}</td>
                    <td>{{ $layanan->jenis_harga }}</td>
                    <td>Rp{{ number_format($layanan->harga, 0, ',', '.') }}</td>
                    <td>{{ $layanan->estimasi_hari ?? '-' }}</td>
                    <td>{{ $layanan->status_aktif ? 'Aktif' : 'Tidak Aktif' }}</td>
                </tr>
            @empty
                <tr>
                    <td colspan="6">Belum ada data layanan.</td>
                </tr>
            @endforelse
        </tbody>
    </table>

</body>
</html>
