<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1" />
    <title>ItemHub — Register</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet" />

    <style>
        body {
            background: #0F172A;
            font-family: 'Segoe UI', sans-serif;
            color: #e6eef8;
        }

        .brand-title {
            font-weight: 700;
            font-size: 32px;
            background: linear-gradient(to right, #93C5FD, #3B82F6);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
        }

        .sub-title {
            font-size: 18px;
            color: #cbd5e1;
        }

        /* Card */
        .form-card {
            background: rgba(255,255,255,0.03);
            border: 1px solid rgba(255,255,255,0.06);
            border-radius: 12px;
            padding: 32px;
            box-shadow: 0 8px 24px rgba(2,6,23,0.6);
        }

        /* Inputs */
        .form-control {
            background-color: rgba(255,255,255,0.04);
            border: 1px solid rgba(255,255,255,0.08);
            color: #e6eef8;
        }

        .form-control:focus {
            border-color: #3B82F6;
            box-shadow: 0 0 0 0.15rem rgba(59,130,246,0.25);
            background-color: rgba(255,255,255,0.06);
            color: #e6eef8;
        }

        /* Button */
        .btn-brand {
            background: linear-gradient(to right, #1E3A8A, #3B82F6);
            border: none;
            color: #fff;
            font-weight: 600;
            padding: 10px;
            border-radius: 6px;
        }

        .btn-brand:hover {
            background: linear-gradient(to right, #3B82F6, #60A5FA);
            color: #fff;
        }

        /* Link */
        a {
            color: #93C5FD;
            text-decoration: none;
        }

        a:hover {
            color: #3B82F6;
            text-decoration: underline;
        }

        /* Error alert dark mode */
        .alert-dark {
            background: rgba(255,255,255,0.05);
            border-color: rgba(255,255,255,0.1);
            color: #fca5a5;
        }
    </style>
</head>

<body>

<div class="container mt-5 d-flex justify-content-center">
    <div style="width: 100%; max-width: 600px;">

        <h4 class="mb-4 text-center">
            <span class="brand-title">ItemHub</span>
            <div class="sub-title fw-semibold mt-1">Create Your Account</div>
        </h4>

        @if($errors->any())
            <div class="alert alert-dark">
                <ul class="mb-0">
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        @if(session('success'))
            <div class="alert alert-success">{{ session('success') }}</div>
        @endif

        <div class="form-card mt-3">

            <form action="{{ route('member.submit') }}" method="post">
                @csrf

                <div class="mb-3">
                    <label for="name" class="form-label">Your Name</label>
                    <input type="text" class="form-control" id="name" name="name" value="{{ old('name') }}" required autofocus />
                </div>

                <div class="mb-3">
                    <label for="email" class="form-label">Email Address</label>
                    <input type="email" class="form-control" id="email" name="email" value="{{ old('email') }}" required />
                </div>

                <div class="mb-3">
                    <label for="nohp" class="form-label">Phone Number</label>
                    <input type="tel" class="form-control" id="nohp" name="nohp" value="{{ old('nohp') }}" required />
                </div>

                <div class="mb-3">
                    <label for="address" class="form-label">Home Address</label>
                    <input type="text" class="form-control" id="address" name="address" value="{{ old('address') }}" required />
                </div>

                <div class="mb-3">
                    <label for="password" class="form-label">Password</label>
                    <input type="password" class="form-control" id="password" name="password" required />
                </div>

                <div class="mb-3">
                    <label for="password_confirmation" class="form-label">Confirm Password</label>
                    <input type="password" class="form-control" id="password_confirmation" name="password_confirmation" required />
                </div>

                <button type="submit" class="btn btn-brand w-100">Create Account</button>
            </form>

        </div>

        <p class="mt-3 text-center">
            Sudah punya akun? <a href="{{ route('member.login') }}">Login di sini</a>
        </p>
    </div>
</div>

</body>
</html>
