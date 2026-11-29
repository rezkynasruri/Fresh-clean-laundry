<aside class="admin-sidebar">
    <h4>Fresh Clean Laundry</h4>

    <nav>
        <a href="{{ url('/admin/dashboard') }}"
           class="{{ request()->is('admin/dashboard') ? 'active' : '' }}">
            Dashboard
        </a>

        <a href="{{ url('/admin/pelanggan') }}"
           class="{{ request()->is('admin/pelanggan*') ? 'active' : '' }}">
            Data Pelanggan
        </a>

        <a href="{{ url('/admin/layanan') }}"
           class="{{ request()->is('admin/layanan*') ? 'active' : '' }}">
            Data Layanan
        </a>

        <a href="{{ url('/admin/pengguna') }}"
           class="{{ request()->is('admin/pengguna*') ? 'active' : '' }}">
            Manajemen Pengguna
        </a>

        <a href="{{ url('/admin/transaksi') }}"
           class="{{ request()->is('admin/transaksi*') ? 'active' : '' }}">
            Data Transaksi
        </a>

        <a href="{{ url('/admin/pembayaran') }}"
           class="{{ request()->is('admin/pembayaran*') ? 'active' : '' }}">
            Pembayaran
        </a>

        <a href="{{ url('/admin/proses-laundry') }}"
           class="{{ request()->is('admin/proses-laundry*') ? 'active' : '' }}">
            Proses Laundry
        </a>

        <a href="{{ url('/admin/laporan') }}"
            class="{{ request()->is('admin/laporan*') ? 'active' : '' }}">
            Laporan
        </a>

        <form action="{{ route('logout') }}" method="POST">
            @csrf
            <button type="submit" class="btn btn-danger w-100 mt-3">
                Logout
            </button>
        </form>
    </nav>
</aside>
