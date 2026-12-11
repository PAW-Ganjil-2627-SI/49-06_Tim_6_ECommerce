@extends('layouts.admin')

@section('title', 'Detail Produk')
@section('breadcrumb', 'Katalog Produk / Detail Produk')

@section('content')

{{-- HEADER HALAMAN --}}
<div class="page-heading" style="display:flex; justify-content:space-between; align-items:center; gap:15px; flex-wrap:wrap;">
    <div>
        <h1>Detail Produk</h1>
        <p>Informasi lengkap produk dan daftar variannya.</p>
    </div>

    <a href="{{ route('admin.products.index') }}"
        style="padding:10px 16px; background:#EAF1F8; color:#456B9A; border-radius:7px; text-decoration:none; font-size:13px; font-weight:600;">
        Kembali ke Katalog
    </a>
</div>

{{-- NOTIFIKASI --}}
@if (session('success'))
<div style="background:#EAF5EE; color:#287747; padding:13px 16px; border-radius:8px; margin-bottom:18px; font-size:13px;">
    {{ session('success') }}
</div>
@endif

@if ($errors->any())
<div style="background:#FCEAEA; color:#B42318; padding:13px 16px; border-radius:8px; margin-bottom:18px; font-size:13px;">
    <strong>Terjadi kesalahan:</strong>
    <ul style="margin:8px 0 0 18px;">
        @foreach ($errors->all() as $error)
        <li>{{ $error }}</li>
        @endforeach
    </ul>
</div>
@endif

{{-- INFORMASI PRODUK --}}
<div style="background:white; border:1px solid #E8EBF0; border-radius:12px; padding:24px; margin-bottom:22px;">

    <div style="display:grid; grid-template-columns:200px minmax(0, 1fr); gap:25px; align-items:start;">

        {{-- GAMBAR PRODUK --}}
        <div>
            @if ($product->image)
            <img src="{{ $product->image }}"
                alt="{{ $product->name }}"
                style="width:100%; aspect-ratio:1/1; object-fit:cover; border-radius:10px; border:1px solid #E8EBF0;"
                onerror="this.style.display='none'; this.nextElementSibling.style.display='flex';">

            <div style="display:none; width:100%; aspect-ratio:1/1; background:#F6F7F9; border-radius:10px; align-items:center; justify-content:center; color:#858DA0; font-size:12px;">
                Gambar tidak tersedia
            </div>
            @else
            <div style="width:100%; aspect-ratio:1/1; background:#F6F7F9; border:1px solid #E8EBF0; border-radius:10px; display:flex; align-items:center; justify-content:center; color:#858DA0; font-size:12px;">
                Belum ada gambar
            </div>
            @endif
        </div>

        {{-- DATA PRODUK --}}
        <div>
            <div style="display:flex; justify-content:space-between; align-items:flex-start; gap:15px; flex-wrap:wrap;">
                <div>
                    <span style="font-size:12px; color:#456B9A; font-weight:600;">
                        {{ $product->category }}
                    </span>

                    <h2 style="font-size:22px; color:#292D45; margin:7px 0;">
                        {{ $product->name }}
                    </h2>

                    <p style="font-size:13px; color:#858DA0; margin:0;">
                        Merek: {{ $product->brand->name ?? 'Tanpa Merek' }}
                    </p>
                </div>

                <a href="{{ route('admin.products.edit', $product->id) }}"
                    style="background:#456B9A; color:white; padding:9px 15px; border-radius:7px; text-decoration:none; font-size:12px; font-weight:600;">
                    Edit Produk
                </a>
            </div>

            <hr style="border:0; border-top:1px solid #E8EBF0; margin:20px 0;">

            <h3 style="font-size:14px; color:#292D45; margin-bottom:9px;">
                Deskripsi Produk
            </h3>

            <p style="font-size:13px; line-height:1.7; color:#687186; margin:0;">
                {{ $product->description ?: 'Belum ada deskripsi produk.' }}
            </p>

            {{-- INFORMASI TAMBAHAN --}}
            <div style="display:grid; grid-template-columns:repeat(3, minmax(0, 1fr)); gap:12px; margin-top:22px;">

                <div style="background:#F6F7F9; padding:13px; border-radius:8px;">
                    <p style="font-size:11px; color:#858DA0; margin:0 0 6px;">Berat</p>
                    <strong style="font-size:14px; color:#292D45;">
                        {{ number_format($product->weight_gram, 0, ',', '.') }} gr
                    </strong>
                </div>

                <div style="background:#F6F7F9; padding:13px; border-radius:8px;">
                    <p style="font-size:11px; color:#858DA0; margin:0 0 6px;">Dimensi</p>
                    <strong style="font-size:13px; color:#292D45;">
                        {{ $product->length_cm ?? '-' }} × {{ $product->width_cm ?? '-' }} × {{ $product->height_cm ?? '-' }} cm
                    </strong>
                </div>

                <div style="background:#F6F7F9; padding:13px; border-radius:8px;">
                    <p style="font-size:11px; color:#858DA0; margin:0 0 6px;">Jumlah Varian</p>
                    <strong style="font-size:14px; color:#292D45;">
                        {{ $product->variants->count() }} varian
                    </strong>
                </div>

            </div>
        </div>
    </div>
</div>

{{-- FORM TAMBAH VARIAN --}}
<div style="background:white; border:1px solid #E8EBF0; border-radius:12px; padding:22px; margin-bottom:22px;">

    <h3 style="font-size:16px; color:#292D45; margin:0 0 6px;">
        Tambah Varian Produk
    </h3>

    <p style="font-size:12px; color:#858DA0; margin:0 0 20px;">
        Masukkan informasi warna, ukuran, harga, dan stok produk.
    </p>

    <form action="{{ route('admin.products.variants.store', $product->id) }}" method="POST">
        @csrf

        <div style="display:grid; grid-template-columns:repeat(2, minmax(0, 1fr)); gap:16px;">

            <div>
                <label style="display:block; font-size:12px; font-weight:600; color:#687186; margin-bottom:7px;">
                    SKU
                </label>
                <input type="text" name="sku" value="{{ old('sku') }}" required
                    placeholder="Contoh: BJK-001-M"
                    style="width:100%; box-sizing:border-box; padding:11px; border:1px solid #DDE2EA; border-radius:7px; font-size:13px;">
            </div>

            <div>
                <label style="display:block; font-size:12px; font-weight:600; color:#687186; margin-bottom:7px;">
                    Warna
                </label>
                <input type="text" name="color" value="{{ old('color') }}"
                    placeholder="Contoh: Hitam"
                    style="width:100%; box-sizing:border-box; padding:11px; border:1px solid #DDE2EA; border-radius:7px; font-size:13px;">
            </div>

            <div>
                <label style="display:block; font-size:12px; font-weight:600; color:#687186; margin-bottom:7px;">
                    Ukuran
                </label>
                <input type="text" name="size" value="{{ old('size') }}"
                    placeholder="Contoh: M, L, XL"
                    style="width:100%; box-sizing:border-box; padding:11px; border:1px solid #DDE2EA; border-radius:7px; font-size:13px;">
            </div>

            <div>
                <label style="display:block; font-size:12px; font-weight:600; color:#687186; margin-bottom:7px;">
                    Harga (Rp)
                </label>
                <input type="number" name="price" value="{{ old('price') }}" min="0" step="1" required
                    placeholder="Contoh: 150000"
                    style="width:100%; box-sizing:border-box; padding:11px; border:1px solid #DDE2EA; border-radius:7px; font-size:13px;">
            </div>

            <div>
                <label style="display:block; font-size:12px; font-weight:600; color:#687186; margin-bottom:7px;">
                    Stok
                </label>
                <input type="number" name="stock" value="{{ old('stock', 0) }}" min="0" required
                    placeholder="Contoh: 20"
                    style="width:100%; box-sizing:border-box; padding:11px; border:1px solid #DDE2EA; border-radius:7px; font-size:13px;">
            </div>

        </div>

        <button type="submit"
            style="margin-top:20px; background:#456B9A; color:white; border:0; padding:11px 18px; border-radius:7px; font-size:13px; font-weight:600; cursor:pointer;">
            + Simpan Varian
        </button>
    </form>
</div>

{{-- DAFTAR VARIAN --}}
<div style="background:white; border:1px solid #E8EBF0; border-radius:12px; overflow:hidden;">

    <div style="padding:20px 22px; border-bottom:1px solid #E8EBF0;">
        <h3 style="font-size:16px; color:#292D45; margin:0;">
            Varian Produk
        </h3>

        <p style="font-size:12px; color:#858DA0; margin:6px 0 0;">
            Daftar warna, ukuran, harga, dan stok produk.
        </p>
    </div>

    <div style="overflow-x:auto;">
        <table style="width:100%; border-collapse:collapse; min-width:850px;">

            <thead>
                <tr style="background:#F6F7F9; text-align:left;">
                    <th style="padding:14px 18px; font-size:12px; color:#687186;">No.</th>
                    <th style="padding:14px 18px; font-size:12px; color:#687186;">SKU</th>
                    <th style="padding:14px 18px; font-size:12px; color:#687186;">Warna</th>
                    <th style="padding:14px 18px; font-size:12px; color:#687186;">Ukuran</th>
                    <th style="padding:14px 18px; font-size:12px; color:#687186;">Harga</th>
                    <th style="padding:14px 18px; font-size:12px; color:#687186;">Stok</th>
                    <th style="padding:14px 18px; font-size:12px; color:#687186;">Aksi</th>
                </tr>
            </thead>

            <tbody>
                @forelse ($product->variants as $variant)
                <tr style="border-top:1px solid #EEF0F4;">

                    <td style="padding:14px 18px; font-size:13px; color:#687186;">
                        {{ $loop->iteration }}
                    </td>

                    <td style="padding:14px 18px; font-size:13px; color:#292D45; font-weight:600;">
                        {{ $variant->sku }}
                    </td>

                    <td style="padding:14px 18px; font-size:13px; color:#687186;">
                        {{ $variant->color ?: '-' }}
                    </td>

                    <td style="padding:14px 18px; font-size:13px; color:#687186;">
                        {{ $variant->size ?: '-' }}
                    </td>

                    <td style="padding:14px 18px; font-size:13px; color:#456B9A; font-weight:600;">
                        Rp{{ number_format($variant->price, 0, ',', '.') }}
                    </td>

                    <td style="padding:14px 18px; font-size:13px; color:#687186;">
                        {{ $variant->stock }} unit
                    </td>

                    {{-- AKSI --}}
                    <td style="padding:14px 18px;">
                        <div style="display:flex; align-items:center; gap:7px;">

                            {{-- EDIT VARIAN --}}
                            <details style="position:relative;">
                                <summary style="list-style:none; cursor:pointer; background:#EAF1F8; color:#456B9A; padding:8px 11px; border-radius:6px; font-size:12px; font-weight:600;">
                                    Edit
                                </summary>

                                <div style="position:absolute; right:0; top:35px; z-index:10; width:260px; background:white; border:1px solid #E8EBF0; border-radius:9px; padding:16px; box-shadow:0 5px 18px rgba(0,0,0,0.10);">

                                    <form action="{{ route('admin.products.variants.update', [$product->id, $variant->id]) }}" method="POST">
                                        @csrf
                                        @method('PUT')

                                        <div style="margin-bottom:12px;">
                                            <label style="display:block; font-size:12px; color:#687186; margin-bottom:5px;">SKU</label>
                                            <input type="text" name="sku" value="{{ $variant->sku }}" required
                                                style="width:100%; box-sizing:border-box; padding:9px; border:1px solid #DDE2EA; border-radius:6px;">
                                        </div>

                                        <div style="margin-bottom:12px;">
                                            <label style="display:block; font-size:12px; color:#687186; margin-bottom:5px;">Warna</label>
                                            <input type="text" name="color" value="{{ $variant->color }}"
                                                style="width:100%; box-sizing:border-box; padding:9px; border:1px solid #DDE2EA; border-radius:6px;">
                                        </div>

                                        <div style="margin-bottom:12px;">
                                            <label style="display:block; font-size:12px; color:#687186; margin-bottom:5px;">Ukuran</label>
                                            <input type="text" name="size" value="{{ $variant->size }}"
                                                style="width:100%; box-sizing:border-box; padding:9px; border:1px solid #DDE2EA; border-radius:6px;">
                                        </div>

                                        <div style="margin-bottom:12px;">
                                            <label style="display:block; font-size:12px; color:#687186; margin-bottom:5px;">Harga (Rp)</label>
                                            <input type="number" name="price" value="{{ $variant->price }}" min="0" step="1" required
                                                style="width:100%; box-sizing:border-box; padding:9px; border:1px solid #DDE2EA; border-radius:6px;">
                                        </div>

                                        <div style="margin-bottom:14px;">
                                            <label style="display:block; font-size:12px; color:#687186; margin-bottom:5px;">Stok</label>
                                            <input type="number" name="stock" value="{{ $variant->stock }}" min="0" required
                                                style="width:100%; box-sizing:border-box; padding:9px; border:1px solid #DDE2EA; border-radius:6px;">
                                        </div>

                                        <button type="submit"
                                            style="width:100%; background:#456B9A; color:white; border:0; padding:10px; border-radius:6px; font-size:12px; font-weight:600; cursor:pointer;">
                                            Simpan Perubahan
                                        </button>
                                    </form>
                                </div>
                            </details>

                            {{-- HAPUS VARIAN --}}
                            <form action="{{ route('admin.products.variants.destroy', [$product->id, $variant->id]) }}"
                                method="POST"
                                onsubmit="return confirm('Yakin ingin menghapus varian ini?')">

                                @csrf
                                @method('DELETE')

                                <button type="submit"
                                    style="background:#FCEAEA; color:#C03939; border:0; padding:8px 11px; border-radius:6px; font-size:12px; font-weight:600; cursor:pointer;">
                                    Hapus
                                </button>
                            </form>

                        </div>
                    </td>

                </tr>
                @empty
                <tr>
                    <td colspan="7" style="padding:40px 20px; text-align:center;">
                        <strong style="font-size:14px; color:#292D45;">
                            Belum ada varian produk
                        </strong>

                        <p style="font-size:12px; color:#858DA0; margin:7px 0 0;">
                            Silakan tambahkan varian produk menggunakan formulir di atas.
                        </p>
                    </td>
                </tr>
                @endforelse
            </tbody>

        </table>
    </div>
</div>

@endsection