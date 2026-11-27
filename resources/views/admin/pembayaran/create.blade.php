<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Tambah Pembayaran</title>
</head>
<body>
    <h1>Tambah Pembayaran</h1>

    <a href="/admin/pembayaran">Kembali</a>

    @if ($errors->any())
        <div>
            <strong>Terjadi kesalahan:</strong>
            <ul>
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <form action="/admin/pembayaran" method="POST">
        @csrf

        <label>Transaksi</label><br>
        <select name="id_transaksi" required>
            <option value="">-- Pilih Transaksi --</option>

            @foreach ($transaksi as $data)
                <option value="{{ $data->id_transaksi }}"
                    {{ old('id_transaksi') == $data->id_transaksi ? 'selected' : '' }}>
                    {{ $data->kode_transaksi }}
                    - Tagihan Rp{{ number_format($data->total_tagihan, 0, ',', '.') }}
                </option>
            @endforeach
        </select>

        <br><br>

        <label>Jumlah Pembayaran</label><br>
        <input
            type="number"
            name="total_bayar"
            min="1"
            step="0.01"
            value="{{ old('total_bayar') }}"
            required
        >

        <br><br>

        <label>Metode Pembayaran</label><br>
        <select name="metode_pembayaran" required>
            <option value="">-- Pilih Metode --</option>
            <option value="tunai">Tunai</option>
            <option value="transfer">Transfer</option>
            <option value="qris">QRIS</option>
        </select>

        <br><br>

        <button type="submit">Simpan Pembayaran</button>
    </form>
</body>
</html>
