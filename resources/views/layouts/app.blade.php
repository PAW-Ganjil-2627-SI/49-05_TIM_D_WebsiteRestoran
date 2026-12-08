<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Restoran Kelompok 4')</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="{{ asset('style.css') }}">
    @stack('styles')
</head>
<body>
    <nav class="navbar navbar-expand-lg navbar-dark bg-dark shadow-sm">
        <div class="container">
            <a class="navbar-brand fw-bold" href="{{ route('supplier.daftar') }}">Restoran Kelompok 4</a>

            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#mainNavbar">
                <span class="navbar-toggler-icon"></span>
            </button>

            <div class="collapse navbar-collapse" id="mainNavbar">
                <ul class="navbar-nav me-auto mb-2 mb-lg-0">
                    <li class="nav-item">
                        <a class="nav-link {{ request()->routeIs('supplier.*') ? 'active fw-semibold' : '' }}" href="{{ route('supplier.daftar') }}">Supplier</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link {{ request()->routeIs('menu.*') ? 'active fw-semibold' : '' }}"
                           href="{{ route('menu.daftar') }}">Buku Menu</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link {{ request()->routeIs('meja.index', 'meja.create', 'meja.edit') ? 'active fw-semibold' : '' }}"
                           href="{{ route('meja.index') }}">Master Meja</a>
                    </li>
                    @auth
                        <li class="nav-item">
                            <a class="nav-link {{ request()->routeIs('tambah.*') ? 'active fw-semibold' : '' }}"
                               href="{{ route('tambah.index') }}">Pegawai</a>
                        </li>
                    @endauth

                    <li class="nav-item dropdown">
                        <a class="nav-link dropdown-toggle {{ request()->routeIs('meja.cuaca', 'wilayah.*') ? 'active fw-semibold' : '' }}"
                           href="#" role="button" data-bs-toggle="dropdown">
                            Info API
                        </a>
                        <ul class="dropdown-menu">
                            <li>
                                <a class="dropdown-item" href="{{ route('meja.cuaca') }}">Cuaca Area Meja (BMKG)</a>
                            </li>
                            <li>
                                <a class="dropdown-item" href="{{ route('wilayah.index') }}">Data Wilayah Indonesia</a>
                            </li>
                            <li>
                                <a class="dropdown-item" href="{{ route('wilayah.supplier') }}">Wilayah Supplier</a>
                            </li>
                        </ul>
                    </li>
                </ul>

                <div class="d-flex align-items-center gap-2">
                    @auth
                        <span class="text-light small me-2">
                            Halo, <strong>{{ Auth::user()->username }}</strong> ({{ Auth::user()->role }})
                        </span>
                        <form action="{{ route('logout') }}" method="POST" class="d-inline m-0">
                            @csrf
                            <button type="submit" class="btn btn-outline-light btn-sm">Logout</button>
                        </form>
                    @else
                        <a href="{{ route('login') }}" class="btn btn-warning btn-sm fw-semibold">Login</a>
                    @endauth
                </div>
            </div>
        </div>
    </nav>

    <main class="container py-4">
        @if (session('success'))
            <div class="alert alert-success alert-dismissible fade show" role="alert">
                {{ session('success') }}
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>
        @endif

        @if (session('error'))
            <div class="alert alert-danger alert-dismissible fade show" role="alert">
                {{ session('error') }}
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>
        @endif

        @yield('content')
    </main>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
    @stack('scripts')
</body>
</html>