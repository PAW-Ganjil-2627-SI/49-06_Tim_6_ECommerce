<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Daftar - Toko Online</title>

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

        .register-container {
            width: 100%;
            max-width: 460px;
            background: #ffffff;
            padding: 38px 42px;
            border-radius: 18px;
            box-shadow: 0 12px 40px rgba(35, 40, 70, 0.07);
        }

        .brand {
            font-family: 'Plus Jakarta Sans', sans-serif;
            font-size: 23px;
            font-weight: 800;
            margin-bottom: 28px;
            letter-spacing: -1px;
        }

        .brand span {
            color: #8b78c5;
        }

        .heading {
            margin-bottom: 25px;
        }

        .heading h1 {
            font-family: 'Plus Jakarta Sans', sans-serif;
            font-size: 26px;
            margin-bottom: 8px;
        }

        .heading p {
            color: #85889b;
            font-size: 14px;
        }

        .form-group {
            margin-bottom: 17px;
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
        }

        input:focus {
            border-color: #8b78c5;
            box-shadow: 0 0 0 3px rgba(139, 120, 197, 0.10);
        }

        .btn-register {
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

        .btn-register:hover {
            background: #414765;
        }

        .footer {
            text-align: center;
            font-size: 13px;
            color: #85889b;
            margin-top: 23px;
        }

        .footer a {
            color: #7863b4;
            font-weight: 700;
            text-decoration: none;
        }

        .alert-error {
            padding: 12px 14px;
            border-radius: 8px;
            background: #fff0f0;
            color: #b83232;
            font-size: 13px;
            margin-bottom: 18px;
        }

        .error-text {
            color: #c0392b;
            font-size: 12px;
            margin-top: 6px;
        }

        @media (max-width: 480px) {
            .register-container {
                padding: 30px 24px;
            }
        }
    </style>
</head>

<body>

    <div class="register-container">

        <div class="brand">
            TOKO<span>ONLINE.</span>
        </div>

        <div class="heading">
            <h1>Buat akun baru</h1>
            <p>Daftar untuk mulai menggunakan layanan kami.</p>
        </div>

        @if ($errors->any())
        <div class="alert-error">
            @foreach ($errors->all() as $error)
            <div>{{ $error }}</div>
            @endforeach
        </div>
        @endif

        <form action="{{ route('register.process') }}" method="POST">
            @csrf

            <div class="form-group">
                <label for="name">Nama lengkap</label>
                <input
                    type="text"
                    id="name"
                    name="name"
                    value="{{ old('name') }}"
                    placeholder="Masukkan nama lengkap"
                    required>
            </div>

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
                    placeholder="Minimal 8 karakter"
                    required>
            </div>

            <div class="form-group">
                <label for="password_confirmation">Konfirmasi password</label>
                <input
                    type="password"
                    id="password_confirmation"
                    name="password_confirmation"
                    placeholder="Ulangi password"
                    required>
            </div>

            <button type="submit" class="btn-register">
                Buat Akun
            </button>
        </form>

        <div class="footer">
            Sudah memiliki akun?
            <a href="{{ route('login') }}">Masuk sekarang</a>
        </div>

    </div>

</body>

</html>