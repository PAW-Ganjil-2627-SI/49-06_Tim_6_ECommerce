@extends('layouts.admin')

@section('title', 'Edit Produk')
@section('breadcrumb', 'Edit Produk')

@section('content')

<div class="page-heading">
    <h1>Edit Produk</h1>
    <p>Perbarui informasi produk dan voucher promo.</p>
</div>

@if ($errors->any())
<div style="background:#FCEAEA; color:#B42318; padding:13px 16px; border-radius:8px; margin-bottom:18px; font-size:13px;">
    <strong>Terjadi kesalahan.</strong>
    Silakan periksa kembali data yang dimasukkan.
</div>
@endif

<div style="background:white; border:1px solid #E8EBF0; border-radius:12px; padding:25px;">

    <form action="{{ route('admin.products.update', $product->id) }}" method="POST">
        @csrf
        @method('PUT')

        {{-- Nama Produk --}}
        <div>
            <label>Nama Produk</label>
            <input type="text" name="name"
                value="{{ old('name', $product->name) }}"
                required
                style="width:100%; padding:11px; margin-top:7px; border:1px solid #DCE1E8; border-radius:7px;">
        </div>

        {{-- Kategori --}}
        <div style="margin-top:18px;">
            <label>Kategori</label>
            <input type="text" name="category"
                value="{{ old('category', $product->category) }}"
                required
                style="width:100%; padding:11px; margin-top:7px; border:1px solid #DCE1E8; border-radius:7px;">
        </div>

        {{-- Merek --}}
        <div style="margin-top:18px;">
            <label>Merek</label>
            <select name="brand_id"
                style="width:100%; padding:11px; margin-top:7px; border:1px solid #DCE1E8; border-radius:7px; background:white;">

                <option value="">Tanpa Merek</option>

                @foreach ($brands as $brand)
                <option value="{{ $brand->id }}"
                    @selected(old('brand_id', $product->brand_id) == $brand->id)>
                    {{ $brand->name }}
                </option>
                @endforeach
            </select>
        </div>

        {{-- Voucher Promo --}}
        <div style="margin-top:18px;">
            <label>Voucher Promo</label>
            <select name="voucher_id"
                style="width:100%; padding:11px; margin-top:7px; border:1px solid #DCE1E8; border-radius:7px; background:white;">

                <option value="">Tanpa Voucher</option>

                @foreach ($vouchers as $voucher)
                <option value="{{ $voucher->id }}"
                    @selected(old('voucher_id', $product->voucher_id) == $voucher->id)>
                    {{ $voucher->name }} ({{ $voucher->code }})
                </option>
                @endforeach
            </select>

            <small style="display:block; color:#858DA0; margin-top:7px;">
                Pilih voucher promo yang ingin dikaitkan dengan produk.
            </small>
        </div>

        {{-- Deskripsi --}}
        <div style="margin-top:18px;">
            <label>Deskripsi</label>
            <textarea name="description" rows="4"
                style="width:100%; padding:11px; margin-top:7px; border:1px solid #DCE1E8; border-radius:7px;">{{ old('description', $product->description) }}</textarea>
        </div>

        {{-- Gambar --}}
        <div style="margin-top:18px;">
            <label>URL Gambar</label>
            <input type="url" name="image"
                value="{{ old('image', $product->image) }}"
                style="width:100%; padding:11px; margin-top:7px; border:1px solid #DCE1E8; border-radius:7px;">
        </div>

        {{-- Berat --}}
        <div style="margin-top:18px;">
            <label>Berat (gram)</label>
            <input type="number" name="weight_gram"
                value="{{ old('weight_gram', $product->weight_gram) }}"
                min="0" required
                style="width:100%; padding:11px; margin-top:7px; border:1px solid #DCE1E8; border-radius:7px;">
        </div>

        {{-- Dimensi --}}
        <div style="display:grid; grid-template-columns:repeat(3, 1fr); gap:15px; margin-top:18px;">

            <div>
                <label>Panjang (cm)</label>
                <input type="number" step="0.01" name="length_cm"
                    value="{{ old('length_cm', $product->length_cm) }}"
                    min="0"
                    style="width:100%; padding:11px; margin-top:7px; border:1px solid #DCE1E8; border-radius:7px;">
            </div>

            <div>
                <label>Lebar (cm)</label>
                <input type="number" step="0.01" name="width_cm"
                    value="{{ old('width_cm', $product->width_cm) }}"
                    min="0"
                    style="width:100%; padding:11px; margin-top:7px; border:1px solid #DCE1E8; border-radius:7px;">
            </div>

            <div>
                <label>Tinggi (cm)</label>
                <input type="number" step="0.01" name="height_cm"
                    value="{{ old('height_cm', $product->height_cm) }}"
                    min="0"
                    style="width:100%; padding:11px; margin-top:7px; border:1px solid #DCE1E8; border-radius:7px;">
            </div>

        </div>

        {{-- Tombol --}}
        <div style="display:flex; justify-content:flex-end; gap:10px; margin-top:28px;">

            <a href="{{ route('admin.products.index') }}"
                style="background:#F1F3F6; color:#687186; padding:11px 18px; border-radius:7px; text-decoration:none; font-size:13px; font-weight:600;">
                Kembali
            </a>

            <button type="submit"
                style="background:#456B9A; color:white; padding:11px 20px; border:0; border-radius:7px; font-size:13px; font-weight:600; cursor:pointer;">
                Simpan Perubahan
            </button>

        </div>

    </form>

</div>

@endsection