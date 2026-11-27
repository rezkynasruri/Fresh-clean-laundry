<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Laporan Data Pelanggan</title>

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
    <p>LAPORAN DATA PELANGGAN</p>

    <button class="no-print" onclick="window.print()">
        Cetak Laporan
    </button>

    <table>
        <thead>
            <tr>
                <th>No</th>
                <th>Nama Pelanggan</th>
                <th>No. HP</th>
                <th>Alamat</th>
            </tr>
        </thead>

        <tbody>
            @forelse ($data as $pelanggan)
                <tr>
                    <td>{{ $loop->iteration }}</td>
                    <td>{{ $pelanggan->nama_pelanggan }}</td>
                    <td>{{ $pelanggan->no_hp ?? '-' }}</td>
                    <td>{{ $pelanggan->alamat ?? '-' }}</td>
                </tr>
            @empty
                <tr>
                    <td colspan="4">Belum ada data pelanggan.</td>
                </tr>
            @endforelse
        </tbody>
    </table>

</body>
</html>
