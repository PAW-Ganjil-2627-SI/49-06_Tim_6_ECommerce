@extends('layouts.admin')

@section('title', 'Dashboard')
@section('breadcrumb', 'Dashboard')

@section('content')

<style>
    .dashboard-page {
        max-width: 1200px;
    }

    .dashboard-heading {
        margin-bottom: 24px;
    }

    .dashboard-heading h1 {
        font-size: 26px;
        font-weight: 700;
        color: #292D45;
        margin-bottom: 6px;
    }

    .dashboard-heading p {
        color: #858DA0;
        font-size: 13px;
    }

    .welcome-card {
        background: linear-gradient(120deg, #292D45, #456B9A);
        color: white;
        padding: 28px;
        border-radius: 16px;
        margin-bottom: 28px;
        display: flex;
        justify-content: space-between;
        align-items: center;
        gap: 20px;
    }

    .welcome-card h2 {
        font-size: 21px;
        font-weight: 700;
        margin-bottom: 8px;
    }

    .welcome-card p {
        font-size: 13px;
        color: #E1E8F2;
        line-height: 1.6;
    }

    .welcome-icon {
        font-size: 48px;
        opacity: .9;
    }

    .section-title {
        font-size: 17px;
        font-weight: 700;
        color: #292D45;
        margin-bottom: 16px;
    }

    .stats-grid {
        display: grid;
        grid-template-columns: repeat(4, minmax(0, 1fr));
        gap: 16px;
        margin-bottom: 30px;
    }

    .stat-card {
        background: #FFFFFF;
        border: 1px solid #E8EBF0;
        border-radius: 14px;
        padding: 20px;
        transition: .2s ease;
    }

    .stat-card:hover {
        transform: translateY(-3px);
        box-shadow: 0 8px 22px rgba(41, 45, 69, .07);
    }

    .stat-top {
        display: flex;
        justify-content: space-between;
        align-items: center;
        margin-bottom: 18px;
    }

    .stat-icon {
        width: 42px;
        height: 42px;
        border-radius: 12px;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 20px;
    }

    .icon-blue {
        background: #EAF1F8;
    }

    .icon-green {
        background: #E8F5EE;
    }

    .icon-orange {
        background: #FFF2E5;
    }

    .icon-purple {
        background: #F0ECF8;
    }

    .stat-label {
        color: #858DA0;
        font-size: 12px;
        margin-bottom: 7px;
    }

    .stat-number {
        color: #292D45;
        font-size: 27px;
        font-weight: 700;
    }

    .quick-grid {
        display: grid;
        grid-template-columns: repeat(4, minmax(0, 1fr));
        gap: 16px;
    }

    .quick-card {
        display: block;
        text-decoration: none;
        background: #FFFFFF;
        border: 1px solid #E8EBF0;
        border-radius: 14px;
        padding: 20px;
        transition: .2s ease;
    }

    .quick-card:hover {
        transform: translateY(-3px);
        border-color: #456B9A;
        box-shadow: 0 8px 22px rgba(41, 45, 69, .06);
    }

    .quick-icon {
        font-size: 25px;
        margin-bottom: 14px;
    }

    .quick-card h3 {
        color: #292D45;
        font-size: 14px;
        font-weight: 700;
        margin-bottom: 6px;
    }

    .quick-card p {
        color: #858DA0;
        font-size: 12px;
        line-height: 1.5;
    }

    .quick-arrow {
        display: flex;
        justify-content: flex-end;
        color: #456B9A;
        margin-top: 14px;
        font-size: 18px;
    }

    @media (max-width: 1000px) {

        .stats-grid,
        .quick-grid {
            grid-template-columns: repeat(2, minmax(0, 1fr));
        }
    }

    @media (max-width: 600px) {

        .stats-grid,
        .quick-grid {
            grid-template-columns: 1fr;
        }

        .welcome-card {
            padding: 22px;
        }

        .welcome-icon {
            display: none;
        }
    }
</style>

<div class="dashboard-page">

    {{-- JUDUL DASHBOARD --}}
    <div class="dashboard-heading">
        <h1>Dashboard</h1>
        <p>Ringkasan dan pusat pengelolaan toko online.</p>
    </div>

    {{-- KARTU SAMBUTAN --}}
    <div class="welcome-card">
        <div>
            <h2>Halo, {{ auth()->user()->name }}! 👋</h2>
            <p>
                Selamat datang di panel administrasi toko online.
                Kelola produk, pelanggan, pengiriman, serta promo
                toko melalui dashboard ini.
            </p>
        </div>

        <div class="welcome-icon">📊</div>
    </div>

    {{-- STATISTIK --}}
    <h2 class="section-title">Statistik Toko</h2>

    <div class="stats-grid">

        <div class="stat-card">
            <div class="stat-top">
                <div class="stat-icon icon-blue">📦</div>
            </div>
            <div class="stat-label">Total Produk</div>
            <div class="stat-number">
                {{ number_format($productCount) }}
            </div>
        </div>

        <div class="stat-card">
            <div class="stat-top">
                <div class="stat-icon icon-green">🏷️</div>
            </div>
            <div class="stat-label">Total Brand</div>
            <div class="stat-number">
                {{ number_format($brandCount) }}
            </div>
        </div>

        <div class="stat-card">
            <div class="stat-top">
                <div class="stat-icon icon-orange">👥</div>
            </div>
            <div class="stat-label">Total Pelanggan</div>
            <div class="stat-number">
                {{ number_format($customerCount) }}
            </div>
        </div>

        <div class="stat-card">
            <div class="stat-top">
                <div class="stat-icon icon-purple">🎟️</div>
            </div>
            <div class="stat-label">Total Voucher</div>
            <div class="stat-number">
                {{ number_format($voucherCount) }}
            </div>
        </div>

    </div>

    {{-- MENU PENGELOLAAN --}}
    <h2 class="section-title">Menu Pengelolaan</h2>

    <div class="quick-grid">

        <a href="{{ route('admin.products.index') }}" class="quick-card">
            <div class="quick-icon">📦</div>
            <h3>Katalog Produk</h3>
            <p>Kelola data produk dan varian produk toko.</p>
            <div class="quick-arrow">→</div>
        </a>

        <a href="{{ route('admin.brands.index') }}" class="quick-card">
            <div class="quick-icon">🏷️</div>
            <h3>Data Brand</h3>
            <p>Kelola merek yang tersedia dalam katalog.</p>
            <div class="quick-arrow">→</div>
        </a>

        <a href="{{ route('admin.customers.index') }}" class="quick-card">
            <div class="quick-icon">👥</div>
            <h3>Data Pelanggan</h3>
            <p>Lihat informasi dan data pelanggan terdaftar.</p>
            <div class="quick-arrow">→</div>
        </a>

        <a href="{{ route('admin.couriers.index') }}" class="quick-card">
            <div class="quick-icon">🚚</div>
            <h3>Data Kurir</h3>
            <p>Kelola perusahaan ekspedisi pengiriman.</p>
            <div class="quick-arrow">→</div>
        </a>

        <a href="{{ route('admin.shipping-services.index') }}" class="quick-card">
            <div class="quick-icon">🛵</div>
            <h3>Layanan Pengiriman</h3>
            <p>Atur jenis layanan pengiriman yang tersedia.</p>
            <div class="quick-arrow">→</div>
        </a>

        <a href="{{ route('admin.shipping-zones.index') }}" class="quick-card">
            <div class="quick-icon">📍</div>
            <h3>Zona Pengiriman</h3>
            <p>Kelola wilayah tujuan pengiriman barang.</p>
            <div class="quick-arrow">→</div>
        </a>

        <a href="{{ route('admin.shipping-rates.index') }}" class="quick-card">
            <div class="quick-icon">💰</div>
            <h3>Tarif Pengiriman</h3>
            <p>Atur biaya dan estimasi pengiriman.</p>
            <div class="quick-arrow">→</div>
        </a>

        <a href="{{ route('admin.vouchers.index') }}" class="quick-card">
            <div class="quick-icon">🎟️</div>
            <h3>Voucher & Promo</h3>
            <p>Kelola kode voucher dan potongan harga.</p>
            <div class="quick-arrow">→</div>
        </a>

    </div>

</div>

@endsection