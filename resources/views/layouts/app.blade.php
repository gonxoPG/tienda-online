<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>@yield('title', 'Atelier Sonoro — Material para Músicos')</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-QWTKZyjpPEjISv5WaRU9OFeRpok6YctnYmDr5pNlyT2bRjXh0JMhjY6hW+ALEwIH" crossorigin="anonymous">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">
    <style>
        .product-card {
            transition: transform 0.15s ease, box-shadow 0.15s ease;
        }
        .product-card:hover {
            transform: translateY(-2px);
            box-shadow: 0 .5rem 1rem rgba(0, 0, 0, .08) !important;
        }
        .product-card-img {
            height: 210px;
            object-fit: cover;
        }
    </style>
    @stack('styles')
</head>
<body class="d-flex flex-column min-vh-100 bg-light">
    <header>
        <nav class="navbar navbar-expand-lg navbar-dark bg-dark shadow-sm">
            <div class="container">
                <a class="navbar-brand fw-semibold d-flex align-items-center gap-2" href="{{ route('products.index') }}">
                    <i class="bi bi-music-note-beamed text-warning"></i>
                    <span>Atelier Sonoro</span>
                </a>
                <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#mainNavbar" aria-controls="mainNavbar" aria-expanded="false" aria-label="Mostrar navegación">
                    <span class="navbar-toggler-icon"></span>
                </button>
                <div class="collapse navbar-collapse" id="mainNavbar">
                    <ul class="navbar-nav me-auto mb-2 mb-lg-0">
                        <li class="nav-item">
                            <a class="nav-link {{ request()->routeIs('home', 'products.index') && ! request()->filled('category') ? 'active' : '' }}" href="{{ route('products.index') }}">
                                Catálogo
                            </a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link {{ request('category') === 'canas' ? 'active' : '' }}" href="{{ route('products.index', ['category' => 'canas']) }}">
                                Cañas
                            </a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link {{ request('category') === 'boquillas' ? 'active' : '' }}" href="{{ route('products.index', ['category' => 'boquillas']) }}">
                                Boquillas
                            </a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link {{ request('category') === 'partituras' ? 'active' : '' }}" href="{{ route('products.index', ['category' => 'partituras']) }}">
                                Partituras
                            </a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link {{ request('category') === 'accesorios' ? 'active' : '' }}" href="{{ route('products.index', ['category' => 'accesorios']) }}">
                                Accesorios
                            </a>
                        </li>
                    </ul>
                    <form class="d-flex me-lg-3 my-2 my-lg-0" role="search" action="{{ route('products.index') }}" method="GET">
                        @if (request()->filled('category'))
                            <input type="hidden" name="category" value="{{ request('category') }}">
                        @endif
                        <div class="input-group input-group-sm">
                            <input class="form-control" type="search" name="search" value="{{ request('search') }}" placeholder="Buscar producto..." aria-label="Buscar producto">
                            <button class="btn btn-warning" type="submit" aria-label="Buscar">
                                <i class="bi bi-search"></i>
                            </button>
                        </div>
                    </form>

                    <ul class="navbar-nav align-items-lg-center gap-lg-2">
                        <li class="nav-item">
                            <a class="nav-link position-relative d-inline-flex align-items-center gap-1 {{ request()->routeIs('cart.*') ? 'active' : '' }}" href="{{ route('cart.index') }}">
                                <i class="bi bi-cart3"></i>
                                <span>Carrito</span>
                                <span class="badge rounded-pill text-bg-warning text-dark">
                                    {{ $navbarCartCount ?? 0 }}
                                </span>
                            </a>
                        </li>

                        @guest
                            <li class="nav-item">
                                <a class="nav-link {{ request()->routeIs('login') ? 'active' : '' }}" href="{{ route('login') }}">
                                    Iniciar sesión
                                </a>
                            </li>
                            <li class="nav-item">
                                <a class="btn btn-outline-warning btn-sm" href="{{ route('register') }}">
                                    Registrarse
                                </a>
                            </li>
                        @endguest

                        @auth
                            @if (auth()->user()->isAdmin())
                                <li class="nav-item">
                                    <a class="nav-link text-warning fw-semibold {{ request()->routeIs('admin.*') ? 'active' : '' }}" href="{{ route('admin.index') }}">
                                        <i class="bi bi-shield-lock me-1"></i>Admin
                                    </a>
                                </li>
                            @endif

                            <li class="nav-item dropdown">
                                <a class="nav-link dropdown-toggle d-flex align-items-center gap-1" href="#" role="button" data-bs-toggle="dropdown" aria-expanded="false">
                                    <i class="bi bi-person-circle"></i>
                                    <span>{{ auth()->user()->name }}</span>
                                </a>
                                <ul class="dropdown-menu dropdown-menu-end">
                                    <li>
                                        <a class="dropdown-item" href="{{ route('account.show') }}">
                                            <i class="bi bi-person me-2"></i>Mi cuenta
                                        </a>
                                    </li>
                                    <li>
                                        <a class="dropdown-item" href="{{ route('orders.index') }}">
                                            <i class="bi bi-receipt me-2"></i>Mis pedidos
                                        </a>
                                    </li>
                                    <li><hr class="dropdown-divider"></li>
                                    <li>
                                        <form method="POST" action="{{ route('logout') }}">
                                            @csrf
                                            <button type="submit" class="dropdown-item text-danger">
                                                <i class="bi bi-box-arrow-right me-2"></i>Cerrar sesión
                                            </button>
                                        </form>
                                    </li>
                                </ul>
                            </li>
                        @endauth
                    </ul>
                </div>
            </div>
        </nav>
    </header>

    <main class="flex-grow-1 py-4">
        <div class="container">
            @if (session('status'))
                <div class="alert alert-success alert-dismissible fade show" role="alert">
                    {{ session('status') }}
                    <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Cerrar"></button>
                </div>
            @endif

            @if ($errors->any())
                <div class="alert alert-warning alert-dismissible fade show" role="alert">
                    <strong>Revisa los datos enviados:</strong>
                    <ul class="mb-0 mt-1">
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                    <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Cerrar"></button>
                </div>
            @endif

            @yield('content')
        </div>
    </main>

    <footer class="bg-dark text-light py-4 mt-auto">
        <div class="container d-flex flex-column flex-md-row justify-content-between align-items-center gap-2 small">
            <div>
                <i class="bi bi-music-note-beamed text-warning me-1"></i>
                <strong>Atelier Sonoro</strong> — Material especializado para músicos
            </div>
            <div class="text-secondary">
                &copy; {{ date('Y') }} Proyecto portfolio · Laravel {{ app()->version() }} &amp; Bootstrap 5
            </div>
        </div>
    </footer>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js" integrity="sha384-YvpcrYf0tY3lHB60NNkmXc5s9fDVZLESaAA55NDzOxhy9GkcIdslK1eN7N6jIeHz" crossorigin="anonymous"></script>
    @stack('scripts')
</body>
</html>
