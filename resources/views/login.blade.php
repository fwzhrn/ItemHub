<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>ItemHub — Login</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">

    <style>
        /* Brand Title */
        .brand-title {
            font-weight: 700;
            font-size: 26px;
            background: linear-gradient(to right, #64b5f6, #bbdefb);
            -webkit-background-clip: text;
            color: transparent;
        }

        /* Links */
        a {
            color: #bbdefb;
            text-decoration: none;
            font-weight: 500;
        }
        a:hover {
            color: #e3f2fd;
            text-decoration: underline;
        }

        /* Button */
        .btn-brand {
            background: linear-gradient(to bottom, #64b5f6, #0d47a1);
            color: #fff;
            font-weight: 600;
            border: none;
            transition: 0.2s;
        }
        .btn-brand:hover {
            background: linear-gradient(to bottom, #90caf9, #0b3c91);
            color: #fff;
        }

        /* Card with gradient background */
        .login-card {
            border-radius: 18px;
            padding: 25px;
            background-color: #0f172a;
            border: 1px solid rgba(255, 255, 255, 0.15);
            box-shadow: 0 8px 25px rgba(13, 71, 161, 0.3);
            color: white;
            animation: fadeIn 0.4s ease;
        }

        /* Form labels */
        .form-label {
            color: #e3f2fd !important;
            font-weight: 500;
        }

        /* Input fields */
        .form-control {
            background: #ffffff;
            border: 1px solid #bbdefb;
            color: #0d47a1;
        }
        .form-control:focus {
            border-color: #64b5f6;
            box-shadow: 0 0 8px rgba(100, 181, 246, 0.6);
        }

        /* Smooth animation */
        @keyframes fadeIn {
            from { opacity: 0; transform: translateY(8px); }
            to   { opacity: 1; transform: translateY(0); }
        }
    </style>
</head>
<body style="background-color: #0f172a;">

<div class="d-flex justify-content-center align-items-center" style="min-height: 100vh;">
    <div class="login-card" style="width: 100%; max-width: 400px;">

        <div class="text-center mb-4">
            <div class="brand-title">ItemHub</div>
            <h5 class="mt-2 fw-semibold" style="color: #e3f2fd;">Welcome Back</h5>
        </div>

        <!-- Session messages -->
        <div id="message-container"></div>

        <form action="/member/auth" method="POST">
            <input type="hidden" name="_token" value="{{ csrf_token() }}">

            <div class="mb-3">
                <label for="email" class="form-label">Email</label>
                <input type="email" class="form-control" id="email" placeholder="Masukkan email" name="email" required>
            </div>

            <div class="mb-3">
                <label for="password" class="form-label">Password</label>
                <input type="password" class="form-control" id="password" placeholder="Masukkan password" name="password" required>
            </div>

            <button type="submit" class="btn btn-brand w-100 mt-2">Login</button>
        </form>

        <div class="text-center mt-3" style="color: #e3f2fd;">
            <small>
                Belum punya akun? 
                <a href="/register" class="fw-semibold">Daftar sekarang</a>
            </small>
        </div>

    </div>
</div>

</body>
</html>
