
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Tambah Pelanggan</title>
</head>
<body>
    <h1>Tambah Data Pelanggan</h1>

    @if ($errors->any())
        <ul>
            @foreach ($errors->all() as $error)
                <li>{{ $error }}</li>
            @endforeach
        </ul>
    @endif

    <form action="{{ url('/admin/pelanggan') }}" method="POST">
        @csrf

        <label>Nama Pelanggan</label>
        <input
            type="text"
            name="nama_pelanggan"
            value="{{ old('nama_pelanggan') }}"
            required
        >

        <br><br>

        <label>Nomor HP</label>
        <input
            type="text"
            name="no_hp"
            value="{{ old('no_hp') }}"
        >

        <br><br>

        <label>Alamat</label>
        <textarea name="alamat">{{ old('alamat') }}</textarea>

        <br><br>

        <label>Akun Pengguna</label>
        <select name="id_user">
            <option value="">Tidak ditautkan</option>

            @foreach ($users as $user)
                <option
                    value="{{ $user->id_user }}"
                    {{ old('id_user') == $user->id_user ? 'selected' : '' }}
                >
                    {{ $user->username }}
                </option>
            @endforeach
        </select>

        <br><br>

        <button type="submit">Simpan</button>
    </form>

    <br>

    <a href="{{ url('/admin/pelanggan') }}">Kembali</a>
</body>
</html>
