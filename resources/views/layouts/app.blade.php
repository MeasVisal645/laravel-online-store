<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'Online Store')</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">
<nav class="navbar navbar-expand-lg navbar-dark bg-dark mb-4">
    <div class="container">
        <a class="navbar-brand" href="{{ route('shop.index') }}">🛍️ Online Store</a>
        <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#nav">
            <span class="navbar-toggler-icon"></span>
        </button>
        <div class="collapse navbar-collapse" id="nav">
            <form class="d-flex my-2 my-lg-0 mx-lg-auto" action="{{ route('shop.index') }}" method="GET">
                <input class="form-control form-control-sm me-2" type="search" name="q"
                       value="{{ request('q') }}" placeholder="Search products">
                <button class="btn btn-outline-light btn-sm">Search</button>
            </form>
            <ul class="navbar-nav align-items-lg-center gap-lg-2">
                @auth
                    @if (auth()->user()->isAdmin())
                        <li class="nav-item"><a class="nav-link" href="{{ route('admin.products.index') }}">Admin</a></li>
                    @endif
                    <li class="nav-item"><a class="nav-link" href="{{ route('orders.index') }}">My orders</a></li>
                    <li class="nav-item">
                        <form method="POST" action="{{ route('logout') }}">
                            @csrf
                            <button class="btn btn-link nav-link">Logout ({{ auth()->user()->name }})</button>
                        </form>
                    </li>
                @else
                    <li class="nav-item"><a class="nav-link" href="{{ route('login') }}">Login</a></li>
                    <li class="nav-item"><a class="nav-link" href="{{ route('register') }}">Register</a></li>
                @endauth
                <li class="nav-item">
                    <a class="btn btn-warning btn-sm" href="{{ route('cart.index') }}">
                        Cart <span id="cart-count" class="badge bg-dark">{{ \App\Support\Cart::count() }}</span>
                    </a>
                </li>
            </ul>
        </div>
    </div>
</nav>

<div id="flash" class="position-fixed top-0 end-0 p-3" style="z-index:1080"></div>

<main class="container pb-5">
    @if (session('success')) <div class="alert alert-success">{{ session('success') }}</div> @endif
    @if (session('error'))   <div class="alert alert-danger">{{ session('error') }}</div> @endif
    @if ($errors->has('cart')) <div class="alert alert-danger">{{ $errors->first('cart') }}</div> @endif

    @yield('content')
</main>

<footer class="text-center text-muted py-4 border-top">&copy; {{ date('Y') }} Online Store</footer>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
<script src="{{ asset('js/store.js') }}"></script>
</body>
</html>
