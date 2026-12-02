<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>@yield('title', 'Aplikasi Toko')</title>

    <!-- Bootstrap 5 CSS -->
    <link href="https://cdnjs.cloudflare.com/ajax/libs/bootstrap/5.3.3/css/bootstrap.min.css" rel="stylesheet">
    <style>
        :root {
            --toko-surface: #F7F6F2;
            --toko-card: #FFFFFF;
            --toko-border: #E2DFD7;
            --toko-brand: #1B4332;
            --toko-brand-hover: #143326;
            --toko-text: #1F2421;
            --toko-muted: #5F6368;
        }

        body {
            background-color: var(--toko-surface);
            color: var(--toko-text);
        }

        .navbar-toko {
            background-color: var(--toko-brand);
        }

        .card {
            background-color: var(--toko-card);
            border-color: var(--toko-border) !important;
        }

        .btn-brand {
            background-color: var(--toko-brand);
            border-color: var(--toko-brand);
            color: #FFFFFF;
        }

        .btn-brand:hover,
        .btn-brand:focus-visible {
            background-color: var(--toko-brand-hover);
            border-color: var(--toko-brand-hover);
            color: #FFFFFF;
        }

        .form-control:focus,
        .form-select:focus {
            border-color: var(--toko-brand);
            box-shadow: 0 0 0 0.2rem rgba(27, 67, 50, 0.15);
        }

        .table > :not(caption) > * > * {
            border-bottom-color: var(--toko-border);
        }

        .text-muted {
            color: var(--toko-muted) !important;
        }
    </style>
</head>
<body class="d-flex flex-column min-vh-100">

    <!-- Navbar -->
    <nav class="navbar navbar-expand-lg navbar-dark navbar-toko">
        <div class="container">
            <a class="navbar-brand fw-semibold" href="{{ auth()->check() ? route('products.index') : route('login') }}">Toko</a>
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#menuUtama" aria-controls="menuUtama" aria-expanded="false" aria-label="Toggle navigation">
                <span class="navbar-toggler-icon"></span>
            </button>
            <div class="collapse navbar-collapse" id="menuUtama">
                @auth
                    <ul class="navbar-nav me-auto">
                        <li class="nav-item">
                            <a class="nav-link {{ request()->is('/') || request()->routeIs('products.index') ? 'active' : '' }}" href="{{ route('products.index') }}">Daftar Produk</a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link {{ request()->routeIs('products.create') ? 'active' : '' }}" href="{{ route('products.create') }}">Tambah Produk</a>
                        </li>
                    </ul>
                    <ul class="navbar-nav ms-auto align-items-lg-center gap-lg-2">
                        <li class="nav-item">
                            <span class="nav-link disabled text-white-50">{{ auth()->user()->name }}</span>
                        </li>
                        <li class="nav-item">
                            <form action="{{ route('logout') }}" method="POST" class="d-inline">
                                @csrf
                                <button type="submit" class="btn btn-outline-light btn-sm">Logout</button>
                            </form>
                        </li>
                    </ul>
                @endauth

                @guest
                    <ul class="navbar-nav ms-auto">
                        <li class="nav-item">
                            <a class="nav-link {{ request()->routeIs('login') ? 'active' : '' }}" href="{{ route('login') }}">Login</a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link {{ request()->routeIs('register') ? 'active' : '' }}" href="{{ route('register') }}">Register</a>
                        </li>
                    </ul>
                @endguest
            </div>
        </div>
    </nav>

    <!-- Area pesan -->
    <div class="container mt-3">
        @if (session('success'))
            <div class="alert alert-success alert-dismissible fade show border-0 shadow-sm mb-0" role="alert">
                {{ session('success') }}
                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Tutup"></button>
            </div>
        @endif
    </div>

    <!-- Area konten halaman -->
    <main class="container py-4 flex-grow-1">
        @yield('content')
    </main>

    <!-- Footer -->
    <footer class="bg-white border-top py-3 mt-auto">
        <div class="container">
            <small class="text-muted">&copy; 2026 SMK Bina Mandiri Multimedia</small>
        </div>
    </footer>

    <!-- Bootstrap 5 JS -->
    <script src="https://cdnjs.cloudflare.com/ajax/libs/bootstrap/5.3.3/js/bootstrap.bundle.min.js"></script>
</body>
</html>
