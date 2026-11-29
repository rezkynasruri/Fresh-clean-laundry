
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>@yield('title', 'Dashboard Admin') - Fresh Clean Laundry</title>

    {{-- Bootstrap --}}
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

    {{-- CSS Global --}}
    <link rel="stylesheet" href="{{ asset('css/style.css') }}">

    {{-- CSS Admin --}}
    <link rel="stylesheet" href="{{ asset('css/admin.css') }}">

    {{-- CSS Responsive --}}
    <link rel="stylesheet" href="{{ asset('css/responsive.css') }}">

    {{-- CSS Khusus Halaman --}}
    @stack('styles')
</head>
<body>

    <div class="admin-container">

        {{-- Sidebar --}}
        @include('admin.partials.sidebar')

        {{-- Area Utama --}}
        <div class="admin-main">

            {{-- Navbar --}}
            @include('admin.partials.navbar')

            {{-- Konten Halaman --}}
            <main class="admin-content">
            @yield('content')
            </main>
        </div>
    </div>

    {{-- Bootstrap JS --}}
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

    {{-- JavaScript Khusus Halaman --}}
    @stack('scripts')

</body>
</html>
