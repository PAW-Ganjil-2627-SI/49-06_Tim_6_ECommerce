@extends('layouts.admin')

@section('title', 'Tambah Produk')
@section('breadcrumb', 'Katalog Produk / Tambah Produk')

@section('content')
<div class="page-heading">
    <h1>Tambah Produk</h1>
    <p>Masukkan informasi produk baru ke dalam katalog toko.</p>
</div>

<div style="background:white; border:1px solid #E8EBF0; border-radius:12px; padding:25px; max-width:900px;">

    @if ($errors->any())
    <div style="background:#FCEAEA; color:#B42318; padding:13px 16px; border-radius:8px; margin-bottom:20px; font-size:13px;">
        <strong>Periksa kembali data berikut:</strong>
        <ul style="margin:8px 0 0 18px;">
            @foreach ($errors->all() as $error)
            <li>{{ $error }}</li>
            @endforeach
        </ul>
    </div>
    @endif

    <form action="{{ route('admin.products.store') }}" method="POST">
        @csrf

        <h3 style="font-size:15px; color:#292D45; margin-bottom:20px;">Informasi Produk</h3>

        <div style="margin-bottom:18px;">
            <label>Nama Produk</label>
            <input type="text" name="name" value="{{ old('name') }}" required
                placeholder="Contoh: Kaos Polos Premium"
                style="width:100%; padding:11px; margin-top:7px; border:1px solid #DCE1E8; border-radius:7px; box-sizing:border-box;">
        </div>

        <div style="display:grid; grid-template-columns:1fr 1fr; gap:18px;">
            <div>
                <label>Kategori</label>
                <input type="text" name="category" value="{{ old('category') }}" required
                    placeholder="Contoh: Pakaian"
                    style="width:100%; padding:11px; margin-top:7px; border:1px solid #DCE1E8; border-radius:7px; box-sizing:border-box;">
            </div>

            <div>
                <label>Merek</label>
                <select name="brand_id"
                    style="width:100%; padding:11px; margin-top:7px; border:1px solid #DCE1E8; border-radius:7px; background:white;">
                    <option value="">Tanpa Merek</option>

                    @foreach ($brands as $brand)
                    <option value="{{ $brand->id }}" @selected(old('brand_id')==$brand->id)>
                        {{ $brand->name }}
                    </option>
                    @endforeach
                </select>
            </div>
        </div>

        {{-- Voucher Promo --}}
        <div style="margin-top:18px;">
            <label>Voucher Promo</label>
            <select name="voucher_id"
                style="width:100%; padding:11px; margin-top:7px; border:1px solid #DCE1E8; border-radius:7px; background:white;">

                <option value="">Tanpa Voucher</option>

                @foreach ($vouchers as $voucher)
                <option value="{{ $voucher->id }}" @selected(old('voucher_id')==$voucher->id)>
                    {{ $voucher->name }} ({{ $voucher->code }})
                </option>
                @endforeach
            </select>

            <small style="display:block; color:#858DA0; margin-top:7px;">
                Pilih voucher promo yang ingin dikaitkan dengan produk.
            </small>
        </div>

        <div style="margin-top:18px;">
            <label>Deskripsi Produk</label>
            <textarea name="description" rows="4"
                placeholder="Tuliskan deskripsi produk..."
                style="width:100%; padding:11px; margin-top:7px; border:1px solid #DCE1E8; border-radius:7px; box-sizing:border-box; resize:vertical;">{{ old('description') }}</textarea>
        </div>

        <div style="margin-top:18px;">
            <label>URL Gambar Produk</label>
            <input type="url" name="image" value="{{ old('image') }}"
                placeholder="https://example.com/gambar-produk.jpg"
                style="width:100%; padding:11px; margin-top:7px; border:1px solid #DCE1E8; border-radius:7px; box-sizing:border-box;">

            <small style="display:block; color:#858DA0; margin-top:7px;">
                Masukkan tautan langsung menuju gambar produk. Contoh: URL gambar berformat JPG, PNG, atau WEBP.
            </small>
        </div>

        <hr style="border:0; border-top:1px solid #E8EBF0; margin:25px 0;">

        <h3 style="font-size:15px; color:#292D45; margin-bottom:18px;">Berat dan Dimensi</h3>

        <div style="margin-bottom:18px;">
            <label>Berat Produk (gram)</label>
            <input type="number" name="weight_gram" value="{{ old('weight_gram', 0) }}" min="0" required
                placeholder="Contoh: 500"
                style="width:100%; padding:11px; margin-top:7px; border:1px solid #DCE1E8; border-radius:7px; box-sizing:border-box;">
        </div>

        <div style="display:grid; grid-template-columns:repeat(3, 1fr); gap:15px;">
            <div>
                <label>Panjang (cm)</label>
                <input type="number" step="0.01" min="0" name="length_cm" value="{{ old('length_cm') }}"
                    placeholder="Panjang"
                    style="width:100%; padding:11px; margin-top:7px; border:1px solid #DCE1E8; border-radius:7px; box-sizing:border-box;">
            </div>

            <div>
                <label>Lebar (cm)</label>
                <input type="number" step="0.01" min="0" name="width_cm" value="{{ old('width_cm') }}"
                    placeholder="Lebar"
                    style="width:100%; padding:11px; margin-top:7px; border:1px solid #DCE1E8; border-radius:7px; box-sizing:border-box;">
            </div>

            <div>
                <label>Tinggi (cm)</label>
                <input type="number" step="0.01" min="0" name="height_cm" value="{{ old('height_cm') }}"
                    placeholder="Tinggi"
                    style="width:100%; padding:11px; margin-top:7px; border:1px solid #DCE1E8; border-radius:7px; box-sizing:border-box;">
            </div>
        </div>

        <div style="display:flex; justify-content:flex-end; gap:10px; margin-top:30px;">
            <a href="{{ route('admin.products.index') }}"
                style="padding:11px 18px; border:1px solid #DCE1E8; border-radius:7px; color:#687186; text-decoration:none; font-size:13px;">
                Batal
            </a>

            <button type="submit"
                style="padding:11px 20px; background:#456B9A; color:white; border:0; border-radius:7px; font-size:13px; font-weight:600; cursor:pointer;">
                Simpan Produk
            </button>
        </div>
    </form>
</div>
@endsection