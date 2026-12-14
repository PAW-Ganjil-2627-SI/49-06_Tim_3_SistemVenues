<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login - Wakanda Olahraga</title>
    <style>
        @import url('https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap');

        * {
            box-sizing: border-box;
            margin: 0;
            padding: 0;
        }

        body {
            font-family: 'Plus Jakarta Sans', 'Inter', sans-serif;
            background: #f6f2e9;
            color: #1f1916;
            display: flex;
            justify-content: center;
            align-items: center;
            min-height: 100vh;
            padding: 20px;
        }

        .login-box {
            background: #fcfbf7;
            border: 1px solid #e4ddd0;
            padding: 36px;
            width: 100%;
            max-width: 410px;
            border-radius: 16px;
            box-shadow: 0 10px 30px rgba(35, 20, 14, 0.08);
        }

        .brand-pill {
            display: inline-block;
            padding: 5px 12px;
            border-radius: 999px;
            background: #23140e;
            color: #ffffff;
            font-size: 11px;
            font-weight: 700;
            letter-spacing: 0.6px;
            margin-bottom: 14px;
        }

        .login-box h2 {
            color: #1f1916;
            font-size: 26px;
            font-weight: 800;
            letter-spacing: -0.5px;
            margin-bottom: 6px;
        }

        .login-box p.subtitle {
            color: #6e655f;
            font-size: 13.5px;
            margin-bottom: 22px;
        }

        .form-group {
            margin-bottom: 16px;
        }

        label {
            display: block;
            font-size: 13px;
            font-weight: 600;
            margin-bottom: 7px;
            color: #1f1916;
        }

        input {
            width: 100%;
            padding: 12px 14px;
            border: 1px solid #e4ddd0;
            border-radius: 10px;
            background: #ffffff;
            font-family: inherit;
            font-size: 14px;
            outline: none;
            transition: border-color 0.2s ease;
        }

        input:focus {
            border-color: #23140e;
        }

        button {
            width: 100%;
            padding: 13px;
            border: none;
            border-radius: 10px;
            background: #23140e;
            color: #ffffff;
            font-family: inherit;
            font-size: 14px;
            font-weight: 700;
            cursor: pointer;
            margin-top: 6px;
            transition: background 0.2s ease;
        }

        button:hover {
            background: #3a2319;
        }

        .error-message {
            background: #fde8e8;
            color: #b42318;
            border: 1px solid #f5c2c0;
            padding: 12px;
            border-radius: 10px;
            font-size: 13.5px;
            margin-bottom: 18px;
        }

        .footer {
            text-align: center;
            font-size: 12px;
            color: #6e655f;
            margin-top: 22px;
            padding-top: 16px;
            border-top: 1px solid #efeae0;
        }
    </style>
</head>
<body>

    <div class="login-box">
        <span class="brand-pill">WAKANDA OLAHRAGA</span>
        <h2>Masuk ke Sistem</h2>
        <p class="subtitle">Sistem Manajemen Venue &amp; Olahraga</p>

        @if ($errors->any())
            <div class="error-message">
                {{ $errors->first() }}
            </div>
        @endif

        <form action="{{ route('login.process') }}" method="POST">
            @csrf

            <div class="form-group">
                <label for="email">Email</label>
                <input
                    type="email"
                    id="email"
                    name="email"
                    value="{{ old('email') }}"
                    placeholder="user01@wakanda.id"
                    autocomplete="username"
                    required
                >
            </div>

            <div class="form-group">
                <label for="password">Password</label>
                <input
                    type="password"
                    id="password"
                    name="password"
                    placeholder="Masukkan Password"
                    autocomplete="current-password"
                    required
                >
            </div>

            <button type="submit">Login</button>
        </form>

        <div class="footer">
            Wakanda Olahraga &middot; Sistem Manajemen Venue &amp; Olahraga
        </div>
    </div>

</body>
</html>
