<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <title>@yield('title', 'Dashboard Pelanggan') - Fresh Clean Laundry</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="{{ asset('css/style.css') }}">
    @stack('styles')
</head>

<body>

    <div class="pelanggan-container">
        <aside class="pelanggan-sidebar">
            <h4>FRESH CLEAN</h4>

            <nav>
                <a href="{{ route('pelanggan.dashboard') }}"
                    class="{{ request()->routeIs('pelanggan.dashboard') ? 'active' : '' }}">
                    Dashboard
                </a>

                <a href="{{ route('pelanggan.laundry') }}"
                    class="{{ request()->routeIs('pelanggan.laundry') ? 'active' : '' }}">
                    Laundry Saya
                </a>

                <a href="{{ route('pelanggan.riwayat') }}"
                    class="{{ request()->routeIs('pelanggan.riwayat') ? 'active' : '' }}">
                    Riwayat Transaksi
                </a>

                <a href="{{ route('pelanggan.profil') }}"
                    class="{{ request()->routeIs('pelanggan.profil') ? 'active' : '' }}">
                    Profil
                </a>
            </nav>
            <form action="{{ route('logout') }}" method="POST">
                @csrf
                <button type="submit">Logout</button>
            </form>
        </aside>

        <main class="pelanggan-main">
            @yield('content')
        </main>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>

</html>
