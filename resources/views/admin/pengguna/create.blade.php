<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Tambah Pengguna</title>
</head>
<body>
    <h1>Tambah Pengguna</h1>

    <form action="{{ url('/admin/pengguna') }}" method="POST">
        @csrf

        <label>Username</label>
        <input type="text" name="username">

        <br><br>

        <label>Password</label>
        <input type="password" name="password">

        <br><br>

        <label>Role</label>
        <select name="role">
            <option value="admin">Admin</option>
            <option value="pelanggan">Pelanggan</option>
        </select>

        <br><br>

        <button type="submit">Simpan</button>
    </form>

    <a href="{{ url('/admin/pengguna') }}">Kembali</a>
    
</body>
</html>
