
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login - Wakanda Olahraga</title>

    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: Arial, sans-serif;
            background: #f5f1e8;
            min-height: 100vh;
            color: #352820;
        }

        header {
            background: #2b1711;
            color: white;
            padding: 20px 7%;
        }

        header h1 {
            font-size: 22px;
            letter-spacing: 0.3px;
        }

        .container {
            display: flex;
            justify-content: center;
            align-items: center;
            min-height: calc(100vh - 66px);
            padding: 30px 20px;
        }

        .login-box {
            background: #ffffff;
            width: 100%;
            max-width: 420px;
            padding: 38px;
            border: 1px solid #ded2c2;
            border-radius: 15px;
            box-shadow: 0 4px 15px rgba(60, 40, 25, 0.07);
        }

        .login-icon {
            width: 55px;
            height: 55px;
            margin: 0 auto 18px;
            background: #f1dcd8;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 25px;
        }

        h2 {
            text-align: center;
            font-size: 24px;
            margin-bottom: 9px;
            color: #352820;
        }

        .deskripsi {
            text-align: center;
            color: #89796d;
            font-size: 13px;
            margin-bottom: 28px;
        }

        label {
            display: block;
            font-size: 14px;
            font-weight: bold;
            margin-bottom: 8px;
            color: #49372d;
        }

        input {
            width: 100%;
            padding: 12px 14px;
            margin-bottom: 20px;
            border: 1px solid #ded2c2;
            border-radius: 8px;
            background: #fffdf9;
            color: #352820;
            font-size: 14px;
            outline: none;
        }

        input:focus {
            border-color: #a77b68;
            box-shadow: 0 0 0 3px rgba(167, 123, 104, 0.12);
        }

        input::placeholder {
            color: #b3a69a;
        }

        button {
            width: 100%;
            padding: 13px;
            margin-top: 5px;
            background: #704638;
            color: white;
            border: none;
            border-radius: 8px;
            font-size: 15px;
            font-weight: bold;
            cursor: pointer;
            transition: 0.2s;
        }

        button:hover {
            background: #523126;
        }

        .error {
            background: #f8e4e1;
            color: #963f37;
            padding: 11px;
            border-radius: 7px;
            font-size: 13px;
            margin-bottom: 18px;
        }

        footer {
            text-align: center;
            color: #958578;
            font-size: 12px;
            padding: 15px;
        }

        @media (max-width: 480px) {
            .login-box {
                padding: 27px 22px;
            }
        }
    </style>
</head>

<body>

    <header>
        <h1>Wakanda Olahraga</h1>
    </header>

    <div class="container">

        <div class="login-box">

            <div class="login-icon">⚽</div>

            <h2>Selamat Datang</h2>

            <p class="deskripsi">
                Silakan login untuk mengakses Sistem Manajemen Venue & Olahraga.
            </p>

            @if ($errors->any())
                <p class="error">{{ $errors->first() }}</p>
            @endif

            <form action="/login" method="POST">
                @csrf

                <label>Email</label>
                <input
                    type="email"
                    name="email"
                    placeholder="Masukkan email"
                    value="{{ old('email') }}"
                    required
                >

                <label>Password</label>
                <input
                    type="password"
                    name="password"
                    placeholder="Masukkan password"
                    required
                >

                <button type="submit">Login</button>
            </form>

        </div>

    </div>

    <footer>
        Wakanda Olahraga © {{ date('Y') }}
    </footer>

</body>
</html>
