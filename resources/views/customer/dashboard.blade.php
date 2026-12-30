@extends('layouts.customer')

@section('title', 'Beranda')

@section('content')

<style>
    .hero-section {
        background: linear-gradient(115deg, #292D45, #456B9A);
        border-radius: 18px;
        padding: 42px;
        color: white;
        display: flex;
        justify-content: space-between;
        align-items: center;
        gap: 25px;
        margin-bottom: 35px;
    }

    .hero-content {
        max-width: 560px;
    }

    .hero-label {
        display: inline-block;
        font-size: 11px;
        font-weight: 700;
        letter-spacing: 1px;
        background: rgba(255, 255, 255, .14);
        padding: 8px 12px;
        border-radius: 20px;
        margin-bottom: 18px;
    }

    .hero-section h1 {
        font-size: 30px;
        line-height: 1.4;
        margin-bottom: 14px;
    }

    .hero-section p {
        font-size: 13px;
        color: #E0E7F1;
        line-height: 1.8;
        margin-bottom: 22px;
    }

    .hero-button {
        display: inline-block;
        background: white;
        color: #292D45;
        padding: 12px 19px;
        border-radius: 8px;
        font-size: 12px;
        font-weight: 700;
        text-decoration: none;
    }

    .hero-visual {
        font-size: 85px;
    }

    .section-header {
        display: flex;
        justify-content: space-between;
        align-items: center;
        gap: 15px;
        margin-bottom: 18px;
    }

    .section-header h2 {
        font-size: 19px;
        font-weight: 800;
    }

    .section-subtitle {
        color: #858DA0;
        font-size: 12px;
        margin-top: 5px;
    }

    .brand-list {
        display: flex;
        flex-wrap: wrap;
        gap: 10px;
        margin-bottom: 35px;
    }

    .brand-item {
        background: white;
        border: 1px solid #E8EBF0;
        border-radius: 9px;
        padding: 11px 16px;
        color: #456B9A;
        font-size: 12px;
        font-weight: 700;
    }

    /* VOUCHER */
    .voucher-section {
        margin: 35px 0;
    }

    .voucher-preview {
        display: grid;
        grid-template-columns: repeat(3, minmax(0, 1fr));
        gap: 15px;
    }

    .voucher-card {
        background: white;
        border: 1px solid #E8EBF0;
        border-radius: 12px;
        padding: 17px;
    }

    .voucher-card strong {
        display: block;
        color: #456B9A;
        font-size: 21px;
        margin-bottom: 7px;
    }

    .voucher-card h3 {
        font-size: 13px;
        color: #292D45;
        margin-bottom: 8px;
    }

    .voucher-code {
        display: inline-block;
        background: #EAF1F8;
        color: #456B9A;
        padding: 6px 9px;
        border-radius: 5px;
        font-size: 11px;
        font-weight: 800;
        letter-spacing: .5px;
    }

    .voucher-card p {
        color: #858DA0;
        font-size: 11px;
        line-height: 1.7;
        margin-top: 9px;
    }

    .voucher-link {
        display: inline-block;
        color: #456B9A;
        font-size: 12px;
        font-weight: 700;
        margin-top: 15px;
        text-decoration: none;
    }

    .voucher-empty,
    .empty-products {
        background: white;
        border: 1px dashed #DDE2EA;
        border-radius: 13px;
        padding: 35px 20px;
        text-align: center;
        color: #858DA0;
        grid-column: 1 / -1;
    }

    /* EKSPEDISI */
    .shipping-section {
        margin: 35px 0;
    }

    .shipping-grid {
        display: grid;
        grid-template-columns: repeat(3, minmax(0, 1fr));
        gap: 15px;
    }

    .shipping-card {
        background: white;
        border: 1px solid #E8EBF0;
        border-radius: 12px;
        padding: 18px;
        transition: .2s ease;
    }

    .shipping-card:hover {
        transform: translateY(-3px);
        box-shadow: 0 7px 18px rgba(41, 45, 69, .06);
    }

    .shipping-card-top {
        display: flex;
        align-items: center;
        gap: 12px;
        margin-bottom: 15px;
    }

    .shipping-icon {
        width: 45px;
        height: 45px;
        display: flex;
        align-items: center;
        justify-content: center;
        background: #EAF1F8;
        border-radius: 10px;
        font-size: 22px;
        flex-shrink: 0;
    }

    .shipping-name {
        color: #292D45;
        font-size: 14px;
        font-weight: 800;
    }

    .shipping-code {
        color: #858DA0;
        font-size: 11px;
        margin-top: 4px;
    }

    .shipping-status {
        display: inline-block;
        background: #E6F5EC;
        color: #27834B;
        padding: 5px 9px;
        border-radius: 5px;
        font-size: 10px;
        font-weight: 700;
    }

    .shipping-services {
        border-top: 1px solid #E8EBF0;
        padding-top: 12px;
    }

    .shipping-services-title {
        color: #858DA0;
        font-size: 10px;
        font-weight: 700;
        margin-bottom: 9px;
        text-transform: uppercase;
    }

    .shipping-service-item {
        display: flex;
        justify-content: space-between;
        align-items: center;
        gap: 8px;
        padding: 7px 0;
        color: #4B5264;
        font-size: 11px;
        border-bottom: 1px solid #F1F3F6;
    }

    .shipping-service-item:last-child {
        border-bottom: none;
    }

    .shipping-empty {
        background: white;
        border: 1px dashed #DDE2EA;
        border-radius: 12px;
        padding: 30px 20px;
        text-align: center;
        color: #858DA0;
        grid-column: 1 / -1;
    }

    /* PRODUK */
    .product-grid {
        display: grid;
        grid-template-columns: repeat(4, minmax(0, 1fr));
        gap: 17px;
    }

    .product-card {
        background: white;
        border: 1px solid #E8EBF0;
        border-radius: 13px;
        overflow: hidden;
        transition: .2s ease;
    }

    .product-card:hover {
        transform: translateY(-4px);
        box-shadow: 0 8px 20px rgba(41, 45, 69, .07);
    }

    .product-image {
        height: 185px;
        background: #EDF1F6;
        display: flex;
        align-items: center;
        justify-content: center;
        overflow: hidden;
    }

    .product-image img {
        width: 100%;
        height: 100%;
        object-fit: contain;
        padding: 10px;
    }

    .image-placeholder {
        font-size: 45px;
        color: #AAB5C5;
    }

    .product-info {
        padding: 15px;
    }

    .product-brand {
        color: #456B9A;
        font-size: 10px;
        font-weight: 700;
        margin-bottom: 7px;
        text-transform: uppercase;
    }

    .product-name {
        color: #292D45;
        font-size: 13px;
        font-weight: 700;
        line-height: 1.5;
        min-height: 39px;
    }

    .product-price {
        color: #456B9A;
        font-size: 15px;
        font-weight: 800;
        margin-top: 8px;
    }

    /* VOUCHER PADA PRODUK */
    .product-voucher {
        margin-top: 10px;
        padding: 9px;
        background: #EAF1F8;
        border: 1px dashed #A9BED8;
        border-radius: 7px;
    }

    .product-voucher-label {
        display: block;
        color: #456B9A;
        font-size: 9px;
        font-weight: 800;
        margin-bottom: 5px;
        text-transform: uppercase;
    }

    .product-voucher-code {
        display: inline-block;
        background: white;
        color: #456B9A;
        padding: 4px 7px;
        border-radius: 4px;
        font-size: 10px;
        font-weight: 800;
        letter-spacing: .4px;
    }

    .product-voucher-discount {
        color: #292D45;
        font-size: 11px;
        font-weight: 700;
        margin-top: 5px;
    }

    .product-voucher-minimum {
        color: #858DA0;
        font-size: 10px;
        margin-top: 4px;
    }

    .product-variant {
        color: #858DA0;
        font-size: 10px;
        margin-top: 7px;
    }

    .product-detail-button {
        display: block;
        text-align: center;
        background: #EAF1F8;
        color: #456B9A;
        padding: 10px;
        border-radius: 7px;
        font-size: 11px;
        font-weight: 700;
        margin-top: 13px;
        text-decoration: none;
    }

    .product-detail-button:hover {
        background: #456B9A;
        color: white;
    }

    /* ALAMAT */
    .account-section {
        margin-top: 35px;
        margin-bottom: 25px;
    }

    .account-card {
        background: white;
        border: 1px solid #E8EBF0;
        border-radius: 13px;
        padding: 22px;
    }

    .account-card-header {
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 15px;
        margin-bottom: 20px;
    }

    .account-card-header h3 {
        font-size: 14px;
        color: #292D45;
        margin-bottom: 6px;
    }

    .account-card-header p {
        font-size: 12px;
        color: #858DA0;
    }

    .account-button {
        display: inline-block;
        background: #EAF1F8;
        color: #456B9A;
        padding: 10px 15px;
        border-radius: 8px;
        font-size: 11px;
        font-weight: 700;
        white-space: nowrap;
        text-decoration: none;
    }

    .account-button:hover {
        background: #456B9A;
        color: white;
    }

    .address-content {
        background: #F8FAFC;
        border: 1px solid #E8EBF0;
        border-radius: 10px;
        padding: 17px;
    }

    .address-top {
        display: flex;
        align-items: center;
        flex-wrap: wrap;
        gap: 9px;
        margin-bottom: 12px;
    }

    .address-label {
        display: inline-block;
        background: #EAF1F8;
        color: #456B9A;
        padding: 5px 10px;
        border-radius: 5px;
        font-size: 10px;
        font-weight: 800;
    }

    .default-badge {
        display: inline-block;
        background: #E6F5EC;
        color: #27834B;
        padding: 5px 10px;
        border-radius: 5px;
        font-size: 10px;
        font-weight: 700;
    }

    .recipient-name {
        color: #292D45;
        font-size: 13px;
        font-weight: 800;
        margin-bottom: 5px;
    }

    .recipient-phone {
        color: #858DA0;
        font-size: 11px;
        margin-bottom: 12px;
    }

    .address-line {
        color: #4B5264;
        font-size: 12px;
        line-height: 1.8;
        margin-bottom: 5px;
    }

    .address-location {
        color: #858DA0;
        font-size: 11px;
        line-height: 1.8;
    }

    .address-empty {
        background: #F8FAFC;
        border: 1px dashed #DDE2EA;
        border-radius: 10px;
        padding: 25px 17px;
        text-align: center;
    }

    .address-empty-icon {
        font-size: 30px;
        margin-bottom: 10px;
    }

    .address-empty h4 {
        color: #292D45;
        font-size: 13px;
        margin-bottom: 7px;
    }

    .address-empty p {
        color: #858DA0;
        font-size: 11px;
        line-height: 1.7;
        margin-bottom: 13px;
    }

    @media (max-width: 950px) {
        .product-grid {
            grid-template-columns: repeat(3, minmax(0, 1fr));
        }

        .voucher-preview {
            grid-template-columns: repeat(2, minmax(0, 1fr));
        }

        .shipping-grid {
            grid-template-columns: repeat(2, minmax(0, 1fr));
        }
    }

    @media (max-width: 650px) {
        .hero-section {
            padding: 28px 22px;
        }

        .hero-section h1 {
            font-size: 24px;
        }

        .hero-visual {
            display: none;
        }

        .product-grid {
            grid-template-columns: repeat(2, minmax(0, 1fr));
            gap: 12px;
        }

        .product-image {
            height: 145px;
        }

        .voucher-preview,
        .shipping-grid {
            grid-template-columns: 1fr;
        }

        .account-card-header {
            align-items: flex-start;
            flex-direction: column;
        }

        .account-button {
            text-align: center;
        }
    }
</style>

{{-- HERO --}}
<section class="hero-section">
    <div class="hero-content">
        <span class="hero-label">SELAMAT DATANG DI TOKO ONLINE</span>

        <h1>
            Halo, {{ auth()->user()->name }}!
            Temukan produk favoritmu.
        </h1>

        <p>
            Jelajahi berbagai pilihan produk berkualitas dari toko kami.
            Temukan produk yang sesuai dengan kebutuhanmu.
        </p>

        <a href="#katalog" class="hero-button">
            Jelajahi Produk →
        </a>
    </div>

    <div class="hero-visual">🛍️</div>
</section>

{{-- BRAND --}}
<section>
    <div class="section-header">
        <div>
            <h2>Brand Pilihan</h2>
            <p class="section-subtitle">Temukan produk dari berbagai merek.</p>
        </div>
    </div>

    <div class="brand-list">
        @forelse($brands as $brand)
        <div class="brand-item">{{ $brand->name }}</div>
        @empty
        <p class="section-subtitle">Belum ada brand tersedia.</p>
        @endforelse
    </div>
</section>

{{-- VOUCHER --}}
<section class="voucher-section">
    <div class="section-header">
        <div>
            <h2>Voucher & Promo</h2>
            <p class="section-subtitle">Temukan penawaran menarik untuk belanja.</p>
        </div>

        <a href="{{ route('customer.vouchers.index') }}" class="voucher-link">
            Lihat Semua Voucher →
        </a>
    </div>

    <div class="voucher-preview">
        @forelse($vouchers->take(3) as $voucher)
        <div class="voucher-card">
            <strong>
                @if($voucher->discount_type === 'percentage')
                {{ number_format($voucher->discount_value, 0) }}%
                @else
                Rp{{ number_format($voucher->discount_value, 0, ',', '.') }}
                @endif
            </strong>

            <h3>{{ $voucher->name }}</h3>

            <span class="voucher-code">{{ $voucher->code }}</span>

            <p>
                Minimal belanja:
                Rp{{ number_format($voucher->min_purchase, 0, ',', '.') }}
            </p>
        </div>
        @empty
        <div class="voucher-empty">
            <div style="font-size:30px;">🎟️</div>
            <h3>Belum Ada Voucher</h3>
            <p class="section-subtitle">
                Cek halaman voucher untuk melihat promo lainnya.
            </p>
        </div>
        @endforelse
    </div>
</section>

{{-- EKSPEDISI --}}
<section class="shipping-section">
    <div class="section-header">
        <div>
            <h2>Ekspedisi Pengiriman</h2>
            <p class="section-subtitle">
                Pilihan kurir dan layanan pengiriman yang tersedia di toko kami.
            </p>
        </div>
    </div>

    <div class="shipping-grid">
        @forelse($couriers as $courier)
        <div class="shipping-card">

            <div class="shipping-card-top">
                <div class="shipping-icon">🚚</div>

                <div>
                    <div class="shipping-name">
                        {{ $courier->name }}
                    </div>

                    @if(!empty($courier->code))
                    <div class="shipping-code">
                        Kode: {{ $courier->code }}
                    </div>
                    @endif
                </div>
            </div>

            <span class="shipping-status">Tersedia</span>

            <div class="shipping-services" style="margin-top:15px;">
                <div class="shipping-services-title">
                    Layanan Pengiriman
                </div>

                @forelse($courier->services as $service)
                <div class="shipping-service-item">
                    <span>{{ $service->name }}</span>

                    @if(!empty($service->estimated_days))
                    <span>
                        {{ $service->estimated_days }} hari
                    </span>
                    @endif
                </div>
                @empty
                <div style="font-size:11px; color:#858DA0;">
                    Belum ada layanan aktif.
                </div>
                @endforelse
            </div>

        </div>
        @empty
        <div class="shipping-empty">
            <div style="font-size:32px; margin-bottom:10px;">🚚</div>
            <h3 style="font-size:14px; color:#292D45; margin-bottom:7px;">
                Belum Ada Ekspedisi
            </h3>
            <p style="font-size:11px;">
                Pilihan ekspedisi akan ditampilkan setelah tersedia.
            </p>
        </div>
        @endforelse
    </div>
</section>

{{-- PRODUK --}}
<section id="katalog">
    <div class="section-header">
        <div>
            <h2>Produk Terbaru</h2>
            <p class="section-subtitle">
                Pilihan produk yang tersedia di toko kami.
            </p>
        </div>
    </div>

    <div class="product-grid">
        @forelse($products as $product)
        @php
        $imagePath = $product->image;

        $imageUrl = $imagePath
        ? (\Illuminate\Support\Str::startsWith($imagePath, ['http://', 'https://'])
        ? $imagePath
        : asset('storage/' . ltrim($imagePath, '/')))
        : null;

        $lowestPrice = $product->variants->min('price');
        $productVoucher = $product->voucher;
        @endphp

        <div class="product-card">
            <div class="product-image">
                @if($imageUrl)
                <img
                    src="{{ $imageUrl }}"
                    alt="{{ $product->name }}"
                    loading="lazy"
                    onerror="this.onerror=null; this.style.display='none'; this.nextElementSibling.style.display='block';">

                <div class="image-placeholder" style="display:none;">📦</div>
                @else
                <div class="image-placeholder">📦</div>
                @endif
            </div>

            <div class="product-info">
                <div class="product-brand">
                    {{ $product->brand->name ?? 'Tanpa Brand' }}
                </div>

                <div class="product-name">{{ $product->name }}</div>

                <div class="product-price">
                    @if($lowestPrice !== null)
                    Mulai Rp{{ number_format((float) $lowestPrice, 0, ',', '.') }}
                    @else
                    Harga belum tersedia
                    @endif
                </div>

                {{-- VOUCHER PRODUK --}}
                @if($productVoucher && $productVoucher->isAvailable())
                <div class="product-voucher">
                    <span class="product-voucher-label">
                        🎟️ Voucher Produk
                    </span>

                    <span class="product-voucher-code">
                        {{ $productVoucher->code }}
                    </span>

                    <div class="product-voucher-discount">
                        @if($productVoucher->discount_type === 'percentage')
                        Diskon {{ number_format($productVoucher->discount_value, 0) }}%
                        @else
                        Diskon Rp{{ number_format($productVoucher->discount_value, 0, ',', '.') }}
                        @endif
                    </div>

                    <div class="product-voucher-minimum">
                        Minimal belanja:
                        Rp{{ number_format($productVoucher->min_purchase, 0, ',', '.') }}
                    </div>
                </div>
                @endif

                <div class="product-variant">
                    {{ $product->variants->count() }} varian tersedia
                </div>

                <a href="{{ route('customer.products.show', $product->id) }}"
                    class="product-detail-button">
                    Lihat Detail Produk →
                </a>
            </div>
        </div>
        @empty
        <div class="empty-products">
            <div style="font-size:35px;">📦</div>
            <h3>Belum Ada Produk</h3>
            <p>Produk toko akan ditampilkan di sini.</p>
        </div>
        @endforelse
    </div>
</section>

{{-- PENGATURAN AKUN DAN ALAMAT --}}
<section class="account-section">
    <div class="section-header">
        <div>
            <h2>Pengaturan Akun</h2>
            <p class="section-subtitle">
                Kelola informasi akun dan alamat pengirimanmu.
            </p>
        </div>
    </div>

    <div class="account-card">
        <div class="account-card-header">
            <div>
                <h3>📍 Alamat Pengiriman</h3>
                <p>
                    Alamat utama yang digunakan untuk tujuan pengiriman barang.
                </p>
            </div>

            <a href="{{ route('customer.addresses.index') }}" class="account-button">
                Kelola Alamat →
            </a>
        </div>

        @if($defaultAddress)
        <div class="address-content">
            <div class="address-top">
                <span class="address-label">
                    {{ $defaultAddress->label }}
                </span>

                <span class="default-badge">
                    Alamat Default
                </span>
            </div>

            <div class="recipient-name">
                {{ $defaultAddress->recipient_name }}
            </div>

            <div class="recipient-phone">
                {{ $defaultAddress->phone }}
            </div>

            <p class="address-line">
                {{ $defaultAddress->address }}
            </p>

            <p class="address-location">
                {{ $defaultAddress->district }},
                {{ $defaultAddress->city }},
                {{ $defaultAddress->province }}
                {{ $defaultAddress->postal_code }}
            </p>
        </div>
        @else
        <div class="address-empty">
            <div class="address-empty-icon">📍</div>

            <h4>Belum Ada Alamat Utama</h4>

            <p>
                Kamu belum memiliki alamat pengiriman default.
                Tambahkan alamat dan atur sebagai alamat utama agar lebih mudah digunakan.
            </p>

            <a href="{{ route('customer.addresses.index') }}" class="account-button">
                Tambah Alamat →
            </a>
        </div>
        @endif
    </div>
</section>

@endsection