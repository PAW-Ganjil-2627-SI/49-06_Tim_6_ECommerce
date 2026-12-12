<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login - Toko Online</title>

    <link href="https://fonts.googleapis.com/css2?family=DM+Sans:wght@400;500;600;700&family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">

    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: 'DM Sans', sans-serif;
            background: #f5f6fa;
            color: #292d45;
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 24px;
        }

        .login-container {
            width: 100%;
            max-width: 440px;
            background: #ffffff;
            padding: 42px;
            border-radius: 18px;
            box-shadow: 0 12px 40px rgba(35, 40, 70, 0.07);
        }

        .brand {
            font-family: 'Plus Jakarta Sans', sans-serif;
            font-size: 23px;
            font-weight: 800;
            margin-bottom: 35px;
            letter-spacing: -1px;
        }

        .brand span {
            color: #8b78c5;
        }

        .heading {
            margin-bottom: 28px;
        }

        .heading h1 {
            font-family: 'Plus Jakarta Sans', sans-serif;
            font-size: 27px;
            margin-bottom: 8px;
        }

        .heading p {
            color: #85889b;
            font-size: 14px;
        }

        .form-group {
            margin-bottom: 19px;
        }

        label {
            display: block;
            font-size: 13px;
            font-weight: 600;
            margin-bottom: 8px;
        }

        input {
            width: 100%;
            padding: 13px 14px;
            border: 1px solid #e4e5ed;
            border-radius: 9px;
            outline: none;
            font-family: inherit;
            font-size: 14px;
            transition: 0.2s;
        }

        input:focus {
            border-color: #8b78c5;
            box-shadow: 0 0 0 3px rgba(139, 120, 197, 0.10);
        }

        .btn-login {
            width: 100%;
            padding: 14px;
            border: none;
            border-radius: 9px;
            background: #292d45;
            color: white;
            font-size: 14px;
            font-weight: 700;
            cursor: pointer;
            margin-top: 8px;
            transition: 0.2s;
        }

        .btn-login:hover {
            background: #414765;
        }

        .footer {
            text-align: center;
            font-size: 13px;
            color: #85889b;
            margin-top: 25px;
        }

        .footer a {
            color: #7863b4;
            font-weight: 700;
            text-decoration: none;
        }

        .alert {
            padding: 12px 14px;
            border-radius: 8px;
            font-size: 13px;
            margin-bottom: 18px;
        }

        .alert-success {
            background: #eaf7ef;
            color: #287346;
        }

        .alert-error {
            background: #fff0f0;
            color: #b83232;
        }

        .error-text {
            color: #c0392b;
            font-size: 12px;
            margin-top: 6px;
        }

        @media (max-width: 480px) {
            .login-container {
                padding: 30px 24px;
            }
        }
    </style>
</head>

<body>

    <div class="login-container">

        <div class="brand">
            TOKO<span>ONLINE.</span>
        </div>

        <div class="heading">
            <h1>Selamat datang!</h1>
            <p>Masuk ke akun Anda untuk melanjutkan.</p>
        </div>

        @if (session('success'))
        <div class="alert alert-success">
            {{ session('success') }}
        </div>
        @endif

        @if ($errors->any())
        <div class="alert alert-error">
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
                    placeholder="nama@email.com"
                    required>
            </div>

            <div class="form-group">
                <label for="password">Password</label>
                <input
                    type="password"
                    id="password"
                    name="password"
                    placeholder="Masukkan password"
                    required>
            </div>

            <button type="submit" class="btn-login">
                Masuk ke Akun
            </button>
        </form>

        <div class="footer">
            Belum memiliki akun?
            <a href="{{ route('register') }}">Daftar sekarang</a>
        </div>

    </div>

</body>

</html>