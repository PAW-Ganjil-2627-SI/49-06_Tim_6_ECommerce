<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>@yield('title', 'Dashboard') - Toko Online</title>
    <link rel="icon" type="image/jpeg"
        href="https://img.magnific.com/free-vector/shopping-web-icon-design-element_460848-8737.jpg?semt=ais_hybrid&w=740&q=80">

    <link href="https://fonts.googleapis.com/css2?family=DM+Sans:wght@400;500;600;700&family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">

    <style>
        :root {
            --navy: #292D45;
            --navy-light: #373D59;
            --blue: #456B9A;
            --blue-hover: #365A87;
            --blue-light: #EAF1F8;
            --background: #F6F7F9;
            --white: #FFFFFF;
            --text: #292D45;
            --muted: #858DA0;
            --border: #E8EBF0;
        }

        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: 'DM Sans', sans-serif;
            background: var(--background);
            color: var(--text);
        }

        /* SIDEBAR */

        .sidebar {
            position: fixed;
            top: 0;
            left: 0;
            bottom: 0;
            width: 255px;
            background: var(--navy);
            color: var(--white);
            padding: 28px 18px;
            display: flex;
            flex-direction: column;
            z-index: 100;
            transition: transform 0.3s ease;
            overflow-y: auto;
        }

        .brand {
            font-family: 'Plus Jakarta Sans', sans-serif;
            font-size: 21px;
            font-weight: 800;
            letter-spacing: -1px;
            padding: 0 12px;
            margin-bottom: 42px;
        }

        .brand span {
            color: #78A9DF;
        }

        .menu-label {
            color: #929BB0;
            font-size: 10px;
            font-weight: 700;
            letter-spacing: 1.2px;
            padding: 0 12px;
            margin-bottom: 13px;
        }

        .nav-menu {
            display: flex;
            flex-direction: column;
            gap: 6px;
        }

        .nav-link {
            display: flex;
            align-items: center;
            gap: 13px;
            padding: 12px;
            border-radius: 8px;
            color: #C5CCDA;
            text-decoration: none;
            font-size: 13px;
            font-weight: 500;
            transition: 0.2s;
        }

        .nav-link:hover {
            background: var(--navy-light);
            color: white;
        }

        .nav-link.active {
            background: var(--blue);
            color: white;
        }

        .nav-icon {
            width: 20px;
            text-align: center;
            font-size: 16px;
        }

        .sidebar-bottom {
            margin-top: auto;
        }

        .admin-info {
            display: flex;
            align-items: center;
            gap: 11px;
            padding: 17px 10px;
            border-top: 1px solid rgba(255, 255, 255, 0.12);
        }

        .avatar {
            width: 38px;
            height: 38px;
            background: #DCEAF8;
            color: var(--navy);
            display: flex;
            justify-content: center;
            align-items: center;
            border-radius: 50%;
            font-weight: 700;
            font-size: 13px;
            flex-shrink: 0;
        }

        .admin-name {
            font-size: 12px;
            font-weight: 700;
        }

        .admin-role {
            font-size: 10px;
            color: #AEB7C8;
            margin-top: 3px;
        }

        /* MAIN CONTENT */

        .main {
            margin-left: 255px;
            min-height: 100vh;
        }

        .topbar {
            height: 76px;
            background: var(--white);
            border-bottom: 1px solid var(--border);
            display: flex;
            justify-content: space-between;
            align-items: center;
            padding: 0 34px;
        }

        .breadcrumb {
            font-size: 13px;
            color: var(--muted);
        }

        .breadcrumb strong {
            color: var(--text);
        }

        .topbar-right {
            display: flex;
            align-items: center;
            gap: 18px;
        }

        .admin-greeting {
            font-size: 12px;
            color: var(--muted);
        }

        .logout-button {
            border: 1px solid var(--border);
            background: white;
            color: var(--text);
            padding: 9px 14px;
            border-radius: 7px;
            font-family: inherit;
            font-size: 12px;
            font-weight: 600;
            cursor: pointer;
            transition: 0.2s;
        }

        .logout-button:hover {
            background: #FFF0F0;
            border-color: #F2CACA;
            color: #B83232;
        }

        .content {
            padding: 34px;
            max-width: 1500px;
            margin: auto;
        }

        .page-heading {
            margin-bottom: 28px;
        }

        .page-heading h1 {
            font-family: 'Plus Jakarta Sans', sans-serif;
            font-size: 25px;
            font-weight: 800;
            letter-spacing: -0.7px;
        }

        .page-heading p {
            color: var(--muted);
            font-size: 13px;
            margin-top: 7px;
        }

        /* MOBILE */

        .mobile-menu {
            display: none;
            border: none;
            background: none;
            font-size: 23px;
            cursor: pointer;
            color: var(--navy);
        }

        .sidebar-overlay {
            display: none;
        }

        @media (max-width: 850px) {
            .sidebar {
                transform: translateX(-100%);
            }

            .sidebar.show {
                transform: translateX(0);
            }

            .main {
                margin-left: 0;
            }

            .mobile-menu {
                display: block;
            }

            .topbar {
                padding: 0 20px;
                gap: 12px;
            }

            .content {
                padding: 25px 20px;
            }

            .sidebar-overlay.show {
                display: block;
                position: fixed;
                inset: 0;
                background: rgba(0, 0, 0, 0.4);
                z-index: 90;
            }
        }

        @media (max-width: 480px) {
            .admin-greeting {
                display: none;
            }

            .content {
                padding: 22px 16px;
            }

            .page-heading h1 {
                font-size: 22px;
            }
        }
    </style>
</head>

<body>

    <div class="app">

        <!-- SIDEBAR -->
        <aside class="sidebar" id="sidebar">

            <div class="brand">
                TOKO<span>ONLINE.</span>
            </div>

            <div class="menu-label">MENU UTAMA</div>

            <nav class="nav-menu">

                <!-- Dashboard -->
                <a href="{{ route('admin.dashboard') }}"
                    class="nav-link {{ request()->routeIs('admin.dashboard') ? 'active' : '' }}">
                    <span class="nav-icon">▦</span>
                    Dashboard
                </a>

                <!-- Katalog Produk -->
                <a href="{{ route('admin.products.index') }}"
                    class="nav-link {{ request()->routeIs('admin.products.*') ? 'active' : '' }}">
                    <span class="nav-icon">▤</span>
                    Katalog Produk
                </a>

                <!-- Manajemen Merek -->
                <a href="{{ route('admin.brands.index') }}"
                    class="nav-link {{ request()->routeIs('admin.brands.*') ? 'active' : '' }}">
                    <span class="nav-icon">◇</span>
                    Manajemen Merek
                </a>


                <!-- Pelanggan -->
                <a href="{{ route('admin.customers.index') }}"
                    class="nav-link {{ request()->routeIs('admin.customers.*') ? 'active' : '' }}">
                    <span class="nav-icon">♙</span>
                    Pelanggan
                </a>

                <!-- Ekspedisi -->
                <a href="{{ route('admin.couriers.index') }}"
                    class="nav-link {{ request()->routeIs('admin.couriers.*') ? 'active' : '' }}">
                    <span class="nav-icon">🚚</span>
                    Ekspedisi
                </a>

                <a href="{{ route('admin.shipping-services.index') }}"
                    class="nav-link {{ request()->routeIs('admin.shipping-services.*') ? 'active' : '' }}">
                    <span class="nav-icon">📦</span>
                    Layanan Pengiriman
                </a>

                <a href="{{ route('admin.shipping-zones.index') }}"
                    class="nav-link {{ request()->routeIs('admin.shipping-zones.*') ? 'active' : '' }}">
                    <span class="nav-icon">📍</span>
                    Zona Pengiriman
                </a>

                <a href="{{ route('admin.shipping-rates.index') }}"
                    class="nav-link {{ request()->routeIs('admin.shipping-rates.*') ? 'active' : '' }}">
                    <span class="nav-icon">💰</span>
                    Tarif Pengiriman
                </a>

                <!-- Voucher & Promo -->
                <a href="{{ route('admin.vouchers.index') }}"
                    class="nav-link {{ request()->routeIs('admin.vouchers.*') ? 'active' : '' }}">
                    <span class="nav-icon">🎟️</span>
                    Voucher & Promo
                </a>

            </nav>

            <div class="sidebar-bottom">

                <div class="admin-info">

                    <div class="avatar">
                        {{ strtoupper(substr(auth()->user()->name, 0, 1)) }}
                    </div>

                    <div>
                        <div class="admin-name">
                            {{ auth()->user()->name }}
                        </div>

                        <div class="admin-role">
                            Administrator
                        </div>
                    </div>

                </div>

            </div>

        </aside>

        <div class="sidebar-overlay" id="sidebarOverlay"></div>

        <!-- MAIN -->
        <main class="main">

            <!-- TOPBAR -->
            <header class="topbar">

                <div style="display:flex; align-items:center; gap:15px;">

                    <button class="mobile-menu"
                        id="mobileMenu"
                        type="button">
                        ☰
                    </button>

                    <div class="breadcrumb">
                        Admin Panel / <strong>@yield('breadcrumb', 'Dashboard')</strong>
                    </div>

                </div>

                <div class="topbar-right">

                    <span class="admin-greeting">
                        Halo, {{ auth()->user()->name }}
                    </span>

                    <form action="{{ route('logout') }}" method="POST">
                        @csrf

                        <button type="submit" class="logout-button">
                            Logout
                        </button>
                    </form>

                </div>

            </header>

            <!-- PAGE CONTENT -->
            <section class="content">

                @yield('content')

            </section>

        </main>

    </div>

    <script>
        const mobileMenu = document.getElementById('mobileMenu');
        const sidebar = document.getElementById('sidebar');
        const overlay = document.getElementById('sidebarOverlay');

        function toggleSidebar() {
            sidebar.classList.toggle('show');
            overlay.classList.toggle('show');
        }

        if (mobileMenu && sidebar && overlay) {
            mobileMenu.addEventListener('click', toggleSidebar);
            overlay.addEventListener('click', toggleSidebar);
        }
    </script>

</body>

</html>