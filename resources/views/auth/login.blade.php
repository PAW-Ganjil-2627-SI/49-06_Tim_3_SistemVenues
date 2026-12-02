<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login - Sistem Manajemen Venues</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        body {
            background-color: #FAF6F0;
            color: #2B1E1A;
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 16px;
        }
        .login-card {
            width: 100%;
            max-width: 400px;
            background-color: #FFFFFF;
            border: 1px solid #E6DDD2;
            border-radius: 14px;
            padding: 28px;
        }
        .btn-venue {
            background-color: #2B1E1A;
            color: #FAF6F0;
            border: none;
        }
        .btn-venue:hover {
            background-color: #412F29;
            color: #FAF6F0;
        }
    </style>
</head>
<body>
    <div class="login-card">
        <h4 class="fw-bold mb-1">Sistem Venues</h4>
        <p class="text-muted small mb-4">Masuk untuk mengelola data lapangan</p>

        @if (session('success'))
            <div class="alert alert-success py-2 small">
                {{ session('success') }}
            </div>
        @endif

        @if ($errors->any())
            <div class="alert alert-danger py-2 small">
                {{ $errors->first() }}
            </div>
        @endif

        <form action="{{ route('login.post') }}" method="POST">
            @csrf
            <div class="mb-3">
                <label for="email" class="form-label small fw-semibold">Email</label>
                <input id="email" type="email" name="email" value="{{ old('email') }}" class="form-control" required autofocus>
            </div>
            <div class="mb-4">
                <label for="password" class="form-label small fw-semibold">Password</label>
                <input id="password" type="password" name="password" class="form-control" required>
            </div>
            <button type="submit" class="btn btn-venue w-100 py-2 fw-semibold">Masuk</button>
        </form>
    </div>
</body>
</html>