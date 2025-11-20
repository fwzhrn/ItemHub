<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1" />
    <title>@yield('title', 'Admin Dashboard - ItemHub')</title>

    <link rel="stylesheet" href="{{ asset('assets/bootstrap/css/bootstrap.min.css') }}" />
    <link rel="stylesheet" href="{{ asset('assets/fontawesome/css/all.min.css') }}" />

    <style>
        /* ==== ITEMHUB DARK ADMIN THEME ==== */
        body {
            font-family: 'Segoe UI', sans-serif;
            background-color: #0f172a;
            color: #e6eef8;
        }

        /* Navbar */
        .navbar-itemhub {
            background: linear-gradient(to right, #0F172A, #1E3A8A);
        }
        .navbar-itemhub .navbar-brand {
            font-weight: 700;
            font-size: 24px;
            color: #e6eef8 !important;
        }
        .navbar-itemhub .nav-link {
            color: rgba(230,238,248,0.92) !important;
            font-weight: 500;
        }
        .navbar-itemhub .nav-link:hover,
        .navbar-itemhub .nav-link:focus {
            color: #93C5FD !important;
        }
        .navbar-itemhub .dropdown-menu {
            min-width: 180px;
            border-radius: 8px;
            background: linear-gradient(180deg, rgba(15,23,42,0.98), rgba(30,58,138,0.98));
            border: 1px solid rgba(255,255,255,0.04);
            box-shadow: 0 10px 30px rgba(2,6,23,0.6);
        }
        .navbar-itemhub .dropdown-item {
            color: #e6eef8;
        }
        .navbar-itemhub .dropdown-item:hover,
        .navbar-itemhub .dropdown-item:focus {
            background-color: rgba(59,130,246,0.12);
            color: #fff !important;
        }

        .navbar-toggler {
            border: 1px solid rgba(255,255,255,0.06);
        }
        .navbar-toggler-icon {
            filter: invert(100%);
            opacity: 0.9;
        }

        /* Main content card */
        main .content-card {
            background: linear-gradient(180deg, rgba(255,255,255,0.02), rgba(255,255,255,0.01));
            border-radius: 10px;
            padding: 32px;
            box-shadow: 0 8px 24px rgba(2,6,23,0.6);
            border: 1px solid rgba(255,255,255,0.03);
            color: #e6eef8;
        }

        /* Links & Buttons */
        a {
            color: #93C5FD;
        }
        a:hover {
            color: #3B82F6;
            text-decoration: underline;
        }
        .btn-primary {
            background-color: #1E3A8A;
            border-color: #1E3A8A;
            color: #fff;
        }
        .btn-primary:hover {
            background-color: #3B82F6;
            border-color: #3B82F6;
            color: #fff;
        }

        /* Forms */
        .form-control {
            background-color: rgba(255,255,255,0.02);
            border: 1px solid rgba(255,255,255,0.06);
            color: #e6eef8;
        }
        .form-control:focus {
            border-color: #3B82F6;
            box-shadow: 0 0 0 0.15rem rgba(59,130,246,0.12);
            background-color: rgba(255,255,255,0.02);
            color: #e6eef8;
        }

        /* Small responsive tweaks */
        @media (max-width: 576px) {
            .navbar-brand { font-size: 20px; }
            main .content-card { padding: 20px; }
        }
    </style>
</head>

<body>
    <nav class="navbar navbar-expand-lg navbar-itemhub shadow-sm">
        <div class="container">
            <a class="navbar-brand fw-bold" href="/administrator">
                <i class="fas fa-seedling me-1"></i> ItemHub Admin
            </a>

            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#adminNavbar">
                <span class="navbar-toggler-icon"></span>
            </button>

            @if (!Route::is('admin.login'))
            <div class="collapse navbar-collapse" id="adminNavbar">
                <ul class="navbar-nav me-auto mb-2 mb-lg-0">
                    <li class="nav-item">
                        <a class="nav-link" href="/administrator/member"><i class="fas fa-users me-1"></i> Member</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="/administrator/category"><i class="fas fa-tags me-1"></i> Category</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="/administrator/product"><i class="fas fa-boxes me-1"></i> Product</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="/administrator/invoices"><i class="fas fa-file-invoice me-1"></i> Invoice</a>
                    </li>
                </ul>

                <ul class="navbar-nav ms-auto">
                    <li class="nav-item dropdown">
                        <a class="nav-link dropdown-toggle d-flex align-items-center" href="#" role="button" data-bs-toggle="dropdown">
                            <i class="fas fa-user-circle me-1 fs-5"></i>
                        </a>
                        <ul class="dropdown-menu dropdown-menu-end">
                            <li><a class="dropdown-item" href="#"><i class="fas fa-user me-2"></i> Profile</a></li>
                            <li><hr class="dropdown-divider" /></li>
                            <li>
                                <a class="dropdown-item" href="/administrator/logout">
                                    <i class="fas fa-sign-out-alt me-2"></i> Logout
                                </a>
                            </li>
                        </ul>
                    </li>
                </ul>
            </div>
            @endif
        </div>
    </nav>

    <main class="container py-4">
        <div class="content-card">
            @yield('content')
        </div>
    </main>

    <script src="{{ asset('assets/bootstrap/js/bootstrap.bundle.min.js') }}"></script>
</body>
</html>
