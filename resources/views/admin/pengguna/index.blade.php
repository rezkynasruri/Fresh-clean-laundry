<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Data Pengguna - Fresh Clean Laundry</title>
</head>
<body>

    <h1>Data Pengguna</h1>
    <a href="{{ url('/admin/pengguna/tambah') }}">
    + Tambah Pengguna
</a>
    <p>Manajemen akun pengguna Fresh Clean Laundry.</p>

    <table border="1" cellpadding="10" cellspacing="0">
        <thead>
            <tr>
                <th>ID</th>
                <th>Username</th>
                <th>Role</th>
                <th>Tanggal Dibuat</th>
            </tr>
        </thead>

        <tbody>
            @forelse ($pengguna as $user)
                <tr>
                    <td>{{ $user->id_user }}</td>
                    <td>{{ $user->username }}</td>
                    <td>{{ $user->role }}</td>
                    <td>{{ $user->created_at }}</td>
                </tr>
            @empty
                <tr>
                    <td colspan="4">Belum ada data pengguna.</td>
                </tr>
            @endforelse
        </tbody>
    </table>

</body>
</html>
