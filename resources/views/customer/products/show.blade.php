@extends('layouts.customer')

@section('title', 'Detail Produk')

@section('content')

<style>
    .detail-wrapper {
        background: white;
        border: 1px solid #E8EBF0;
        border-radius: 16px;
        padding: 25px;
    }

    .back-link {
        display: inline-block;
        color: #456B9A;
        font-size: 12px;
        font-weight: 700;
        margin-bottom: 22px;
        text-decoration: none;
    }

    .detail-grid {
        display: grid;
        grid-template-columns: 1fr 1.2fr;
        gap: 35px;
    }

    .detail-image {
        background: #F1F4F8;
        border-radius: 13px;
        min-height: 350px;
        display: flex;
        align-items: center;
        justify-content: center;
        overflow: hidden;
    }

    .detail-image img {
        width: 100%;
        height: 350px;
        object-fit: contain;
        padding: 20px;
    }

    .detail-placeholder {
        font-size: 65px;
        color: #AAB5C5;
    }

    .detail-brand {
        color: #456B9A;
        font-size: 11px;
        font-weight: 800;
        text-transform: uppercase;
        margin-bottom: 9px;
    }

    .detail-title {
        color: #292D45;
        font-size: 27px;
        font-weight: 800;
        line-height: 1.4;
        margin-bottom: 12px;
    }

    .detail-category {
        color: #858DA0;
        font-size: 12px;
        margin-bottom: 18px;
    }

    .detail-description {
        color: #687184;
        font-size: 13px;
        line-height: 1.8;
        margin-bottom: 22px;
        white-space: pre-line;
    }

    .detail-price {
        color: #456B9A;
        font-size: 22px;
        font-weight: 800;
        margin-bottom: 20px;
    }

    /* VOUCHER PRODUK */
    .detail-voucher {
        background: #EAF1F8;
        border: 1px dashed #A9BED8;
        border-radius: 10px;
        padding: 14px;
        margin-bottom: 22px;
    }

    .detail-voucher-label {
        display: block;
        color: #456B9A;
        font-size: 10px;
        font-weight: 800;
        text-transform: uppercase;
        margin-bottom: 9px;
    }

    .detail-voucher-code {
        display: inline-block;
        background: white;
        color: #456B9A;
        padding: 7px 11px;
        border-radius: 5px;
        font-size: 12px;
        font-weight: 800;
        letter-spacing: .5px;
    }

    .detail-voucher-discount {
        color: #292D45;
        font-size: 14px;
        font-weight: 800;
        margin-top: 9px;
    }

    .detail-voucher-minimum {
        color: #858DA0;
        font-size: 11px;
        margin-top: 5px;
    }

    .detail-voucher-expiry {
        color: #858DA0;
        font-size: 10px;
        margin-top: 5px;
    }

    .detail-section-title {
        font-size: 15px;
        font-weight: 800;
        color: #292D45;
        margin-bottom: 13px;
    }

    .variant-table {
        width: 100%;
        border-collapse: collapse;
        font-size: 12px;
    }

    .variant-table th,
    .variant-table td {
        padding: 12px 9px;
        border-bottom: 1px solid #E8EBF0;
        text-align: left;
    }

    .variant-table th {
        color: #858DA0;
        font-size: 10px;
        text-transform: uppercase;
    }

    .variant-price {
        color: #456B9A;
        font-weight: 800;
        white-space: nowrap;
    }

    .stock-available {
        color: #25845B;
        font-weight: 700;
    }

    .stock-empty {
        color: #D14B4B;
        font-weight: 700;
    }

    .specification {
        display: grid;
        grid-template-columns: repeat(2, 1fr);
        gap: 12px;
        margin-top: 25px;
    }

    .specification-item {
        background: #F6F7F9;
        padding: 13px;
        border-radius: 9px;
    }

    .specification-item span {
        display: block;
        color: #858DA0;
        font-size: 10px;
        margin-bottom: 5px;
    }

    .specification-item strong {
        color: #292D45;
        font-size: 12px;
    }

    .empty-variants {
        background: #F6F7F9;
        padding: 18px;
        border-radius: 9px;
        color: #858DA0;
        font-size: 12px;
    }

    @media(max-width: 750px) {
        .detail-grid {
            grid-template-columns: 1fr;
            gap: 22px;
        }

        .detail-image,
        .detail-image img {
            min-height: 250px;
            height: 250px;
        }

        .detail-title {
            font-size: 22px;
        }

        .detail-wrapper {
            padding: 17px;
        }

        .variant-table {
            font-size: 10px;
        }
    }
</style>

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

<div class="detail-wrapper">

    <a href="{{ route('customer.dashboard') }}#katalog" class="back-link">
        ← Kembali ke Katalog
    </a>

    <div class="detail-grid">

        {{-- GAMBAR PRODUK --}}
        <div class="detail-image">
            @if($imageUrl)
            <img
                src="{{ $imageUrl }}"
                alt="{{ $product->name }}"
                onerror="this.onerror=null; this.style.display='none'; this.nextElementSibling.style.display='block';">

            <div class="detail-placeholder" style="display:none;">📦</div>
            @else
            <div class="detail-placeholder">📦</div>
            @endif
        </div>

        {{-- INFORMASI PRODUK --}}
        <div>

            <div class="detail-brand">
                {{ $product->brand->name ?? 'Tanpa Brand' }}
            </div>

            <h1 class="detail-title">
                {{ $product->name }}
            </h1>

            <div class="detail-category">
                Kategori: {{ $product->category ?: 'Tidak dikategorikan' }}
            </div>

            {{-- HARGA PRODUK --}}
            <div class="detail-price">
                @if($lowestPrice !== null)
                Mulai Rp{{ number_format((float) $lowestPrice, 0, ',', '.') }}
                @else
                Harga belum tersedia
                @endif
            </div>

            {{-- VOUCHER PRODUK --}}
            @if($productVoucher && $productVoucher->isAvailable())
            <div class="detail-voucher">

                <span class="detail-voucher-label">
                    🎟️ Voucher Khusus Produk
                </span>

                <span class="detail-voucher-code">
                    {{ $productVoucher->code }}
                </span>

                <div class="detail-voucher-discount">
                    @if($productVoucher->discount_type === 'percentage')
                    Diskon {{ number_format($productVoucher->discount_value, 0) }}%
                    @else
                    Diskon Rp{{ number_format($productVoucher->discount_value, 0, ',', '.') }}
                    @endif
                </div>

                <div class="detail-voucher-minimum">
                    Minimal belanja:
                    Rp{{ number_format($productVoucher->min_purchase, 0, ',', '.') }}
                </div>

                @if($productVoucher->ends_at)
                <div class="detail-voucher-expiry">
                    Berlaku sampai:
                    {{ \Carbon\Carbon::parse($productVoucher->ends_at)->format('d M Y') }}
                </div>
                @endif

            </div>
            @endif

            {{-- DESKRIPSI --}}
            <h3 class="detail-section-title">
                Deskripsi Produk
            </h3>

            <p class="detail-description">
                {{ $product->description ?: 'Belum ada deskripsi untuk produk ini.' }}
            </p>

            {{-- VARIAN --}}
            <h3 class="detail-section-title">
                Pilihan Varian
            </h3>

            @if($product->variants->count())
            <div style="overflow-x:auto;">
                <table class="variant-table">
                    <thead>
                        <tr>
                            <th>SKU</th>
                            <th>Warna</th>
                            <th>Ukuran</th>
                            <th>Harga</th>
                            <th>Stok</th>
                        </tr>
                    </thead>

                    <tbody>
                        @foreach($product->variants as $variant)
                        <tr>
                            <td>{{ $variant->sku ?: '-' }}</td>
                            <td>{{ $variant->color ?: '-' }}</td>
                            <td>{{ $variant->size ?: '-' }}</td>

                            <td class="variant-price">
                                Rp{{ number_format((float) $variant->price, 0, ',', '.') }}
                            </td>

                            <td>
                                @if($variant->stock > 0)
                                <span class="stock-available">
                                    {{ $variant->stock }} tersedia
                                </span>
                                @else
                                <span class="stock-empty">
                                    Habis
                                </span>
                                @endif
                            </td>
                        </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
            @else
            <div class="empty-variants">
                Belum ada varian untuk produk ini.
            </div>
            @endif

            {{-- SPESIFIKASI --}}
            <div class="specification">

                <div class="specification-item">
                    <span>Berat</span>
                    <strong>
                        {{ $product->weight_gram ? number_format($product->weight_gram, 0, ',', '.') . ' gram' : '-' }}
                    </strong>
                </div>

                <div class="specification-item">
                    <span>Panjang</span>
                    <strong>{{ $product->length_cm ?? '-' }} cm</strong>
                </div>

                <div class="specification-item">
                    <span>Lebar</span>
                    <strong>{{ $product->width_cm ?? '-' }} cm</strong>
                </div>

                <div class="specification-item">
                    <span>Tinggi</span>
                    <strong>{{ $product->height_cm ?? '-' }} cm</strong>
                </div>

            </div>

        </div>
    </div>
</div>

@endsection