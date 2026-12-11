<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>@yield('title', 'Toko Online') - Toko Online</title>

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link rel="icon" type="image/jpeg"
        href="https://img.magnific.com/free-vector/shopping-web-icon-design-element_460848-8737.jpg?semt=ais_hybrid&w=740&q=80">
    <link href="https://fonts.googleapis.com/css2?family=DM+Sans:wght@400;500;600;700&family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">

    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: 'DM Sans', sans-serif;
            background: #F6F7F9;
            color: #292D45;
            min-height: 100vh;
            display: flex;
            flex-direction: column;
        }

        a {
            text-decoration: none;
        }

        .customer-navbar {
            background: #FFFFFF;
            border-bottom: 1px solid #E8EBF0;
            position: sticky;
            top: 0;
            z-index: 100;
        }

        .navbar-container {
            max-width: 1200px;
            margin: auto;
            padding: 0 24px;
            min-height: 76px;
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 25px;
        }

        .brand-logo {
            font-family: 'Plus Jakarta Sans', sans-serif;
            font-size: 21px;
            font-weight: 800;
            color: #292D45;
            white-space: nowrap;
        }

        .brand-logo span {
            color: #456B9A;
        }

        .navbar-menu {
            display: flex;
            align-items: center;
            gap: 28px;
        }

        .nav-link {
            color: #687084;
            font-size: 13px;
            font-weight: 600;
            transition: .2s;
            white-space: nowrap;
        }

        .nav-link:hover,
        .nav-link.active {
            color: #456B9A;
        }

        .navbar-actions {
            display: flex;
            align-items: center;
            gap: 15px;
        }

        .customer-name {
            color: #292D45;
            font-size: 13px;
            font-weight: 600;
        }

        .logout-button {
            border: 1px solid #E0E5EC;
            background: #FFFFFF;
            color: #456B9A;
            padding: 9px 15px;
            border-radius: 8px;
            font-family: inherit;
            font-size: 12px;
            font-weight: 700;
            cursor: pointer;
            transition: .2s;
        }

        .logout-button:hover {
            background: #EAF1F8;
            border-color: #456B9A;
        }

        .customer-main {
            width: 100%;
            max-width: 1200px;
            margin: 0 auto;
            padding: 32px 24px 50px;
            flex: 1;
        }

        .customer-footer {
            background: #FFFFFF;
            border-top: 1px solid #E8EBF0;
            padding: 25px 24px;
            margin-top: auto;
        }

        .footer-container {
            max-width: 1200px;
            margin: auto;
            display: flex;
            justify-content: space-between;
            align-items: center;
            gap: 15px;
            flex-wrap: wrap;
        }

        .footer-brand {
            font-family: 'Plus Jakarta Sans', sans-serif;
            font-size: 15px;
            font-weight: 800;
            color: #292D45;
        }

        .footer-brand span {
            color: #456B9A;
        }

        .footer-text {
            font-size: 12px;
            color: #858DA0;
        }

        @media (max-width: 768px) {
            .navbar-container {
                padding: 15px 18px;
                flex-wrap: wrap;
                gap: 15px;
            }

            .navbar-menu {
                order: 3;
                width: 100%;
                overflow-x: auto;
                gap: 22px;
                padding: 5px 0;
            }

            .navbar-actions {
                margin-left: auto;
            }

            .customer-name {
                display: none;
            }

            .customer-main {
                padding: 25px 18px 40px;
            }

            .footer-container {
                flex-direction: column;
                align-items: flex-start;
            }
        }
    </style>

    @stack('styles')
</head>

<body>

    {{-- NAVBAR --}}
    <header class="customer-navbar">
        <div class="navbar-container">

            <a href="{{ route('customer.dashboard') }}" class="brand-logo">
                Toko<span>Online.</span>
            </a>

            <nav class="navbar-menu">

                {{-- BERANDA --}}
                <a href="{{ route('customer.dashboard') }}"
                    class="nav-link {{ request()->routeIs('customer.dashboard') ? 'active' : '' }}">
                    Beranda
                </a>

                {{-- VOUCHER --}}
                <a href="{{ route('customer.vouchers.index') }}"
                    class="nav-link {{ request()->routeIs('customer.vouchers.*') ? 'active' : '' }}">
                    Voucher & Promo
                </a>

                {{-- ALAMAT --}}
                <a href="{{ route('customer.addresses.index') }}"
                    class="nav-link {{ request()->routeIs('customer.addresses.*') ? 'active' : '' }}">
                    Alamat Saya
                </a>

            </nav>

            <div class="navbar-actions">
                @auth
                <span class="customer-name">
                    Halo, {{ auth()->user()->name }}
                </span>

                <form action="{{ route('logout') }}" method="POST">
                    @csrf
                    <button type="submit" class="logout-button">
                        Keluar
                    </button>
                </form>
                @endauth
            </div>

        </div>
    </header>

    {{-- KONTEN HALAMAN --}}
    <main class="customer-main">
        @yield('content')
    </main>

    {{-- FOOTER --}}
    <footer class="customer-footer">
        <div class="footer-container">

            <div class="footer-brand">
                Toko<span>Online.</span>
            </div>

            <p class="footer-text">
                © {{ date('Y') }} Toko Online. Semua hak dilindungi.
            </p>

        </div>
    </footer>

    @stack('scripts')

</body>

</html>