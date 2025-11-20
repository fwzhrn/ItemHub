<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>ItemHub — Admin Login</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css" rel="stylesheet">

    <style>
        body {
            background-color: #0f172a;
            font-family: 'Segoe UI', sans-serif;
        }

        .login-card {
            border-radius: 18px;
            padding: 30px;
            background-color: #0f172a;
            border: 1px solid rgba(255, 255, 255, 0.15);
            box-shadow: 0 8px 25px rgba(13, 71, 161, 0.3);
            color: white;
            width: 100%;
            max-width: 400px;
            animation: fadeIn 0.4s ease;
        }

        .brand-title {
            font-weight: 700;
            font-size: 28px;
            background: linear-gradient(to right, #64b5f6, #bbdefb);
            -webkit-background-clip: text;
            color: transparent;
        }

        .login-card h5 {
            color: #e3f2fd;
            font-weight: 600;
        }

        .form-label {
            color: #e3f2fd;
            font-weight: 500;
        }

        .form-control {
            background: #ffffff;
            border: 1px solid #bbdefb;
            color: #0d47a1;
        }

        .form-control:focus {
            border-color: #64b5f6;
            box-shadow: 0 0 8px rgba(100, 181, 246, 0.6);
        }

        .btn-login {
            background: linear-gradient(to bottom, #64b5f6, #0d47a1);
            color: #fff;
            font-weight: 600;
            border: none;
            transition: 0.2s;
        }

        .btn-login:hover {
            background: linear-gradient(to bottom, #90caf9, #0b3c91);
            color: #fff;
        }

        @keyframes fadeIn {
            from { opacity: 0; transform: translateY(8px); }
            to   { opacity: 1; transform: translateY(0); }
        }
    </style>
</head>
<body>

<div class="d-flex justify-content-center align-items-center" style="min-height: 100vh;">
    <div class="login-card text-center">
        <div class="mb-4">
            <div class="brand-title">ItemHub</div>
            <h5 class="mt-2">Login Administrator</h5>
        </div>

        <!-- Session messages -->
        <div id="message-container">
            <!-- Example: <div class="alert alert-danger">Invalid credentials</div> -->
        </div>

        <form action="/administrator/auth" method="POST">
            <input type="hidden" name="_token" value="{{ csrf_token() }}">
            <div class="mb-3 text-start">
                <label for="email" class="form-label">Email:</label>
                <input type="email" class="form-control" id="email" placeholder="Enter email" name="email" required>
            </div>
            <div class="mb-3 text-start">
                <label for="password" class="form-label">Password:</label>
                <input type="password" class="form-control" id="password" placeholder="Enter password" name="password" required>
            </div>
            <button type="submit" class="btn btn-login w-100 mt-2">Login</button>
        </form>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
