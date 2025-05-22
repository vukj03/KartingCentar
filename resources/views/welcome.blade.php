<!DOCTYPE html>
<html lang="sr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Karting Centar Cunha</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css">
    <style>
        body {
            font-family: 'Montserrat', sans-serif;
        }
        .navbar-brand img {
            height: 40px;
        }
        .card-img-top {
            height: 200px;
            object-fit: cover;
        }
    </style>
</head>
<body>

<nav class="navbar navbar-expand-lg navbar-light bg-light shadow-sm">
    <div class="container">
        <a class="navbar-brand" href="{{ url('/') }}">
            <img src="{{ asset('images/logo.jpg') }}" alt="Logo">
            Karting Cunha
        </a>
        <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#mainNavbar">
            <span class="navbar-toggler-icon"></span>
        </button>
        <div class="collapse navbar-collapse" id="mainNavbar">
            <ul class="navbar-nav me-auto mb-2 mb-lg-0">
                <li class="nav-item"><a class="nav-link" href="{{ route('home') }}">Početna</a></li>
                <li class="nav-item"><a class="nav-link" href="{{ route('product-list') }}">Sve usluge</a></li>
                <li class="nav-item"><a class="nav-link" href="/kontakt">Kontakt</a></li>
            </ul>
            <ul class="navbar-nav mb-2 mb-lg-0">
                @auth
                    <li class="nav-item">
                        <a class="nav-link" href="{{ route('dashboard') }}">Dashboard</a>
                    </li>
                @else
                    <li class="nav-item">
                        <a class="nav-link" href="{{ route('login') }}">Login</a>
                    </li>
                    @if (Route::has('register'))
                        <li class="nav-item">
                            <a class="nav-link" href="{{ route('register') }}">Register</a>
                        </li>
                    @endif
                @endauth
            </ul>
        </div>
    </div>
</nav>

<header class="bg-dark text-white text-center py-5">
    <div class="container">
        <h1 class="display-4">Dobrodošli u Karting Centar Cunha</h1>
        <p class="lead">Iskusite brzinu, adrenalin i zabavu! Rezervišite svoju vožnju već sada.</p>
        <a href="{{ route('product-list') }}" class="btn btn-warning btn-lg">Pogledaj usluge</a>
    </div>
</header>

<main class="py-5">
    <div class="container">
        <h2 class="mb-4 text-center">Naše karting usluge</h2>
        @if($products->isEmpty())
            <p class="text-center text-muted">Trenutno nema dostupnih usluga.</p>
        @else
            <div class="row row-cols-1 row-cols-md-6 g-4 justify-content-center">
                @foreach ($products as $product)
                    <div class="col">
                        <div class="card h-100 shadow-sm">
                            <img src="{{ asset('storage/' . $product->image) }}" class="card-img-top" alt="{{ $product->name }}">
                            <div class="card-body d-flex flex-column">
                                <h5 class="card-title">{{ $product->name }}</h5>
                                <p class="card-text text-muted">
                                    {{ $product->category->name ?? 'Bez kategorije' }}
                                </p>
                                <p class="card-text mt-auto"><strong>Cena:</strong> {{ $product->price }} RSD</p>
                            </div>
                            
                        </div>
                    </div>
                @endforeach
            </div>
        @endif
    </div>
</main>

<footer class="bg-light text-center py-4 mt-5">
    <p class="mb-0">© {{ date('Y') }} Karting Cunha | Vuk Jovanovic 48/23IT</p>
</footer>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
