<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Laporan Proses Laundry</title>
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
    <p>LAPORAN PROSES LAUNDRY</p>

    <button class="no-print" onclick="window.print()">Cetak Laporan</button>

    <table>
        <thead>
            <tr>
                <th>No</th>
                <th>Kode Transaksi</th>
                <th>Nama Pelanggan</th>
                <th>Status Proses</th>
                <th>Petugas</th>
                <th>Keterangan</th>
                <th>Waktu Update</th>
            </tr>
        </thead>
        <tbody>
            @forelse ($data as $proses)
                <tr>
                    <td>{{ $loop->iteration }}</td>
                    <td>{{ $proses->kode_transaksi }}</td>
                    <td>{{ $proses->nama_pelanggan }}</td>
                    <td>{{ ucfirst(str_replace('_', ' ', $proses->status_proses)) }}</td>
                    <td>{{ $proses->username ?? '-' }}</td>
                    <td>{{ $proses->keterangan ?? '-' }}</td>
                    <td>{{ $proses->waktu_update }}</td>
                </tr>
            @empty
                <tr>
                    <td colspan="7">Belum ada data proses laundry.</td>
                </tr>
            @endforelse
        </tbody>
    </table>
</body>
</html>
