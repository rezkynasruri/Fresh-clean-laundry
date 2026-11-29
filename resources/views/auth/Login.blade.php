<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Login - Fresh Clean Laundry</title>

    <!-- Bootstrap CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

    <!-- Custom CSS -->
    <link rel="stylesheet" href="{{ asset('css/login.css') }}">
</head>

<body>

    <!-- Header -->
    <header class="login-header">
        <div>
            <h1>FRESH CLEAN</h1>
            <p>LAUNDRY MANAGEMENT</p>
        </div>
    </header>

    <!-- Login Container -->
    <main class="login-card">

        <h2 class="login-title">Selamat Datang</h2>
        <p class="login-description">Silahkan masuk ke akun anda</p>

        <!-- Pesan Error -->
        @if ($errors->any())
            <div class="alert alert-danger">
                {{ $errors->first() }}
            </div>
        @endif

        <!-- Form Login -->
        <form action="{{ route('login.process') }}" method="POST">
            @csrf

            <!-- Username -->
            <div class="mb-4">
                <label for="username" class="form-label">
                    Username
                </label>

                <input
                    type="text"
                    class="form-control"
                    id="username"
                    name="username"
                    placeholder="Username"
                    autocomplete="off"
                    required
                >
            </div>

            <!-- Password -->
            <div class="mb-4">
                <label for="password" class="form-label">
                    Password
                </label>

                <div class="password-wrapper">
                    <input
                        type="password"
                        class="form-control"
                        id="password"
                        name="password"
                        placeholder="Password"
                        autocomplete="current-password"
                        required
                    >

                    <button
                        type="button"
                        class="toggle-password"
                        onclick="togglePassword()"
                        aria-label="Tampilkan password"
                    >
                        Lihat
                    </button>
                </div>
            </div>

            <!-- Tombol Login -->
            <button type="submit" class="btn-login">
                LOGIN
            </button>

        </form>

    </main>

    <!--js-->
    <script src="{{ asset('js/login.js') }}"></script>
    
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

</body>
</html>
