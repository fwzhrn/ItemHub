<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1" />
    <title>@yield('title', 'ItemHub')</title>

    <link rel="stylesheet" href="{{ asset('assets/bootstrap/css/bootstrap.min.css') }}" />
    <link rel="stylesheet" href="{{ asset('assets/fontawesome/css/all.min.css') }}" />
    <link rel="stylesheet" href="{{ asset('assets/styles.css') }}" />

    <style>
        body {
            font-family: 'Segoe UI', sans-serif;
            background-color: #0f172a;
            color: #e6eef8;
        }

        .navbar-darkblue {
            background: linear-gradient(to top, #0F172A 0%, #1E3A8A 100%);
        }

        .navbar-brand {
            font-weight: 700;
            letter-spacing: 1.2px;
            font-size: 24px;
            color: #e6eef8 !important;
        }

        .nav-link {
            color: rgba(230,238,248,0.92) !important;
            font-weight: 500;
        }

        .nav-link:hover {
            color: #93C5FD !important;
        }

        .nav-icon {
            font-size: 20.8px;
            color: rgba(230,238,248,0.95);
        }

        .dropdown-menu {
            min-width: 192px;
            border-radius: 8px;
            background: linear-gradient(180deg, rgba(15,23,42,0.98), rgba(30,58,138,0.98));
            border: 1px solid rgba(255,255,255,0.04);
            box-shadow: 0 10px 30px rgba(2,6,23,0.6);
        }

        .dropdown-item { color: #e6eef8; }
        .dropdown-item:hover { background-color: rgba(59,130,246,0.12); color: #fff !important; }

        main.container { padding-top: 32px; padding-bottom: 32px; }

        main .content-card {
            background: linear-gradient(180deg, rgba(255,255,255,0.02), rgba(255,255,255,0.01));
            border-radius: 10px;
            padding: 32px;
            box-shadow: 0 8px 24px rgba(2,6,23,0.6);
            border: 1px solid rgba(255,255,255,0.03);
            color: #e6eef8;
        }

        .btn-primary {
            background-color: #1E3A8A;
            border-color: #1E3A8A;
        }
        .btn-primary:hover {
            background-color: #3B82F6;
            border-color: #3B82F6;
        }

        .form-control {
            background-color: rgba(255,255,255,0.02);
            border: 1px solid rgba(255,255,255,0.06);
            color: #e6eef8;
        }

        footer {
            background: linear-gradient(to bottom, #0F172A 0%, #1E3A8A 100%);
            border-top: 1px solid rgba(255,255,255,0.03);
        }
    </style>
</head>

<body>
<nav class="navbar navbar-expand-sm navbar-darkblue shadow-sm">
    <div class="container">
        <a class="navbar-brand" href="/">ItemHub</a>

        <button class="navbar-toggler" type="button" data-bs-toggle="collapse"
                data-bs-target="#mynavbar" aria-controls="mynavbar"
                aria-expanded="false" aria-label="Toggle navigation">
            <span class="navbar-toggler-icon"></span>
        </button>

        <div class="collapse navbar-collapse justify-content-end" id="mynavbar">
            <ul class="navbar-nav align-items-center mb-2 mb-sm-0">

                <li class="nav-item"><a class="nav-link" href="/home">Home</a></li>
                <li class="nav-item"><a class="nav-link" href="/about">About</a></li>
                <li class="nav-item"><a class="nav-link" href="/product">Product</a></li>

                <li class="nav-item mx-2">
                    <a href="/cart" class="nav-link" title="Cart">
                        <i class="fas fa-cart-shopping nav-icon"></i>
                    </a>
                </li>

                @if (Auth::check())
                    @php
                        $store = Auth::user()->store ?? null;
                    @endphp

                    <li class="nav-item dropdown">
                        <a href="#" class="nav-link dropdown-toggle d-flex align-items-center"
                           id="userDropdown" role="button" data-bs-toggle="dropdown">
                            <i class="fas fa-circle-user nav-icon"></i>
                        </a>

                        <ul class="dropdown-menu dropdown-menu-end">

                            <li><a class="dropdown-item" href="/profile">Profile</a></li>
                            <li><a class="dropdown-item" href="/invoices">Invoices</a></li>

                            @if ($store)
                                <li><hr class="dropdown-divider" /></li>

                                <li>
                                    <a class="dropdown-item" href="{{ route('stores.show', $store->id) }}">
                                        🏬 Lihat Toko Saya
                                    </a>
                                </li>

                                <li>
                                    <a class="dropdown-item" href="{{ route('stores.edit', $store->id) }}">
                                        ⚙️ Kelola Toko
                                    </a>
                                </li>

                                <li>
                                    <a class="dropdown-item" href="{{ route('stores.product.add', $store->id) }}">
                                        ➕ Tambah Produk
                                    </a>
                                </li>

                            @else
                                <li><hr class="dropdown-divider" /></li>

                                <li>
                                    <a class="dropdown-item" href="{{ route('stores.create') }}">
                                        ➕ Buat Toko
                                    </a>
                                </li>
                            @endif

                            <li><hr class="dropdown-divider" /></li>

                            <li>
                                <a class="dropdown-item d-flex align-items-center" href="/member/logout">
                                    <i class="fas fa-right-from-bracket me-2"></i> Logout
                                </a>
                            </li>

                        </ul>
                    </li>

                @else
                    <li class="nav-item">
                        <a href="/member/login" class="nav-link" title="Login">
                            <i class="fas fa-circle-user nav-icon"></i>
                        </a>
                    </li>
                @endif
            </ul>
        </div>
    </div>
</nav>

<main class="container">
    <div class="content-card">
        @yield('content')
    </div>
</main>

<script src="{{ asset('assets/bootstrap/js/bootstrap.bundle.min.js') }}"></script>
</body>

<footer class="mt-5 text-center text-md-start">
    <div class="container py-4">
        <div class="row d-flex justify-content-center text-center">

            <div class="col-lg-3 col-md-6 mb-3">
                <h5>ItemHub</h5>
                <p class="mb-0">
                    Marketplace modern untuk berbagai kebutuhanmu.
                </p>
            </div>

            <div class="col-lg-3 col-md-6 mb-3">
                <h5>Kontak Kami</h5>
                <ul class="list-unstyled">
                    <li><i class="fa fa-envelope me-2"></i> fwzhrn@gmail.com</li>
                    <li><i class="fa fa-phone me-2"></i> +62 888-9410-765</li>
                    <li><i class="fa fa-map-marker-alt me-2"></i> Tasikmalaya</li>
                </ul>
            </div>

            <div class="col-lg-3 col-md-6 mb-3">
                <h5>Ikuti Kami</h5>
                <a href="#" class="text-white me-3"><i class="fab fa-instagram"></i></a>
                <a href="#" class="text-white me-3"><i class="fab fa-facebook-f"></i></a>
                <a href="#" class="text-white me-3"><i class="fab fa-twitter"></i></a>
            </div>

        </div>

        <hr class="border-top border-white opacity-10">
        <p class="text-center mb-0">
            © {{ date('Y') }} ItemHub. All rights reserved. fwz.
        </p>
    </div>
</footer>

</html>
