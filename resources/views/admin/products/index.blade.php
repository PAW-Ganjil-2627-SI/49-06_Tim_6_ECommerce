@extends('layouts.admin')

@section('title', 'Katalog Produk')
@section('breadcrumb', 'Katalog Produk')

@section('content')
<div class="page-heading" style="display:flex; justify-content:space-between; align-items:center; gap:15px; flex-wrap:wrap;">
    <div>
        <h1>Katalog Produk</h1>
        <p>Kelola seluruh produk yang tersedia di toko online.</p>
    </div>

    <a href="{{ route('admin.products.create') }}"
        style="background:#456B9A; color:white; padding:11px 18px; border-radius:8px; text-decoration:none; font-size:13px; font-weight:600;">
        + Tambah Produk
    </a>
</div>

@if (session('success'))
<div style="background:#EAF5EE; color:#287747; padding:13px 16px; border-radius:8px; margin-bottom:18px; font-size:13px;">
    {{ session('success') }}
</div>
@endif

@if ($errors->any())
<div style="background:#FCEAEA; color:#B42318; padding:13px 16px; border-radius:8px; margin-bottom:18px; font-size:13px;">
    Terjadi kesalahan. Silakan periksa kembali data yang dimasukkan.
</div>
@endif

<div style="background:white; border:1px solid #E8EBF0; border-radius:12px; overflow:hidden;">

    <div style="padding:20px 22px; border-bottom:1px solid #E8EBF0;">
        <h3 style="font-size:16px; color:#292D45; margin:0;">
            Daftar Produk
        </h3>
        <p style="font-size:12px; color:#858DA0; margin:6px 0 0;">
            Total {{ $products->count() }} produk terdaftar
        </p>
    </div>

    <div style="overflow-x:auto;">
        <table style="width:100%; border-collapse:collapse; min-width:1050px;">

            <thead>
                <tr style="background:#F6F7F9; text-align:left;">
                    <th style="padding:14px 18px; font-size:12px; color:#687186;">No.</th>
                    <th style="padding:14px 18px; font-size:12px; color:#687186;">Gambar</th>
                    <th style="padding:14px 18px; font-size:12px; color:#687186;">Nama Produk</th>
                    <th style="padding:14px 18px; font-size:12px; color:#687186;">Kategori</th>
                    <th style="padding:14px 18px; font-size:12px; color:#687186;">Merek</th>
                    <th style="padding:14px 18px; font-size:12px; color:#687186;">Voucher</th>
                    <th style="padding:14px 18px; font-size:12px; color:#687186;">Varian</th>
                    <th style="padding:14px 18px; font-size:12px; color:#687186;">Berat</th>
                    <th style="padding:14px 18px; font-size:12px; color:#687186;">Aksi</th>
                </tr>
            </thead>

            <tbody>
                @forelse ($products as $product)
                <tr style="border-top:1px solid #EEF0F4;">

                    <td style="padding:15px 18px; font-size:13px; color:#687186;">
                        {{ $loop->iteration }}
                    </td>

                    <td style="padding:12px 18px;">
                        @if ($product->image)
                        <img src="{{ $product->image }}"
                            alt="{{ $product->name }}"
                            loading="lazy"
                            style="width:55px; height:55px; object-fit:cover; border-radius:8px; border:1px solid #E8EBF0;"
                            onerror="this.style.display='none'; this.nextElementSibling.style.display='flex';">

                        <div style="display:none; width:55px; height:55px; background:#F6F7F9; border:1px solid #E8EBF0; border-radius:8px; align-items:center; justify-content:center; color:#858DA0; font-size:10px;">
                            Error
                        </div>
                        @else
                        <div style="width:55px; height:55px; background:#F6F7F9; border:1px solid #E8EBF0; border-radius:8px; display:flex; align-items:center; justify-content:center; color:#858DA0; font-size:11px;">
                            No Image
                        </div>
                        @endif
                    </td>

                    <td style="padding:15px 18px; font-size:13px; color:#292D45; font-weight:600;">
                        {{ $product->name }}
                    </td>

                    <td style="padding:15px 18px; font-size:13px; color:#687186;">
                        {{ $product->category }}
                    </td>

                    <td style="padding:15px 18px; font-size:13px; color:#687186;">
                        {{ $product->brand->name ?? '-' }}
                    </td>

                    <td style="padding:15px 18px; font-size:13px; color:#687186;">
                        @if ($product->voucher)
                        <span style="background:#EAF1F8; color:#456B9A; padding:5px 8px; border-radius:5px; font-size:11px; font-weight:600;">
                            {{ $product->voucher->code }}
                        </span>
                        <div style="font-size:11px; color:#858DA0; margin-top:5px;">
                            {{ $product->voucher->name }}
                        </div>
                        @else
                        <span style="color:#A0A6B2; font-size:12px;">
                            Tanpa Voucher
                        </span>
                        @endif
                    </td>

                    <td style="padding:15px 18px; font-size:13px; color:#687186;">
                        {{ $product->variants->count() }} varian
                    </td>

                    <td style="padding:15px 18px; font-size:13px; color:#687186;">
                        {{ number_format($product->weight_gram, 0, ',', '.') }} gr
                    </td>

                    <td style="padding:15px 18px;">
                        <div style="display:flex; align-items:center; gap:7px;">

                            <a href="{{ route('admin.products.show', $product->id) }}"
                                style="background:#F1F3F6; color:#687186; padding:7px 10px; border-radius:6px; text-decoration:none; font-size:12px; font-weight:600;">
                                Detail
                            </a>

                            <a href="{{ route('admin.products.edit', $product->id) }}"
                                style="background:#EAF1F8; color:#456B9A; padding:7px 10px; border-radius:6px; text-decoration:none; font-size:12px; font-weight:600;">
                                Edit
                            </a>

                            <form action="{{ route('admin.products.destroy', $product->id) }}"
                                method="POST"
                                onsubmit="return confirm('Yakin ingin menghapus produk ini?')">
                                @csrf
                                @method('DELETE')

                                <button type="submit"
                                    style="background:#FCEAEA; color:#C03939; padding:7px 10px; border:0; border-radius:6px; font-size:12px; font-weight:600; cursor:pointer;">
                                    Hapus
                                </button>
                            </form>

                        </div>
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="9" style="padding:45px 20px; text-align:center;">
                        <div style="font-size:14px; color:#292D45; font-weight:600;">
                            Belum ada produk
                        </div>
                        <p style="font-size:12px; color:#858DA0; margin:7px 0 15px;">
                            Silakan tambahkan produk pertama ke katalog toko.
                        </p>
                        <a href="{{ route('admin.products.create') }}"
                            style="color:#456B9A; font-size:13px; font-weight:600; text-decoration:none;">
                            + Tambah Produk
                        </a>
                    </td>
                </tr>
                @endforelse
            </tbody>

        </table>
    </div>
</div>
@endsection