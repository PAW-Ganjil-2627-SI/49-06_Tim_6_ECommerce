@extends('layouts.admin')

@section('title', 'Edit Produk')
@section('breadcrumb', 'Katalog Produk / Edit Produk')

@section('content')
<div class="page-heading">
    <h1>Edit Produk</h1>
    <p>Perbarui informasi produk yang sudah terdaftar.</p>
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

    <form action="{{ route('admin.products.update', $product->id) }}" method="POST">
        @csrf
        @method('PUT')

        <h3 style="font-size:15px; color:#292D45; margin-bottom:20px;">Informasi Produk</h3>

        <div style="margin-bottom:18px;">
            <label>Nama Produk</label>
            <input type="text" name="name" value="{{ old('name', $product->name) }}" required
                style="width:100%; padding:11px; margin-top:7px; border:1px solid #DCE1E8; border-radius:7px; box-sizing:border-box;">
        </div>

        <div style="display:grid; grid-template-columns:1fr 1fr; gap:18px;">
            <div>
                <label>Kategori</label>
                <input type="text" name="category" value="{{ old('category', $product->category) }}" required
                    style="width:100%; padding:11px; margin-top:7px; border:1px solid #DCE1E8; border-radius:7px; box-sizing:border-box;">
            </div>

            <div>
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
        </div>

        <div style="margin-top:18px;">
            <label>Deskripsi Produk</label>
            <textarea name="description" rows="4"
                style="width:100%; padding:11px; margin-top:7px; border:1px solid #DCE1E8; border-radius:7px; box-sizing:border-box; resize:vertical;">{{ old('description', $product->description) }}</textarea>
        </div>

        <div style="margin-top:18px;">
            <label>URL Gambar Produk</label>
            <input type="url" name="image"
                value="{{ old('image', $product->image) }}"
                placeholder="https://example.com/gambar-produk.jpg"
                style="width:100%; padding:11px; margin-top:7px; border:1px solid #DCE1E8; border-radius:7px; box-sizing:border-box;">

            <small style="display:block; color:#858DA0; margin-top:7px;">
                Masukkan tautan langsung gambar produk. Kosongkan jika ingin menghapus gambar.
            </small>

            @if ($product->image)
            <div style="margin-top:15px;">
                <p style="font-size:12px; color:#687186; margin-bottom:8px;">
                    Gambar saat ini:
                </p>

                <img src="{{ $product->image }}"
                    alt="{{ $product->name }}"
                    style="width:150px; height:150px; object-fit:cover; border-radius:9px; border:1px solid #E8EBF0;"
                    onerror="this.style.display='none'; this.nextElementSibling.style.display='block';">

                <p style="display:none; font-size:12px; color:#C03939;">
                    Gambar tidak dapat dimuat. Periksa kembali URL gambar.
                </p>
            </div>
            @endif
        </div>

        <hr style="border:0; border-top:1px solid #E8EBF0; margin:25px 0;">

        <h3 style="font-size:15px; color:#292D45; margin-bottom:18px;">Berat dan Dimensi</h3>

        <div style="margin-bottom:18px;">
            <label>Berat Produk (gram)</label>
            <input type="number" name="weight_gram"
                value="{{ old('weight_gram', $product->weight_gram) }}" min="0" required
                style="width:100%; padding:11px; margin-top:7px; border:1px solid #DCE1E8; border-radius:7px; box-sizing:border-box;">
        </div>

        <div style="display:grid; grid-template-columns:repeat(3, 1fr); gap:15px;">
            <div>
                <label>Panjang (cm)</label>
                <input type="number" step="0.01" min="0" name="length_cm"
                    value="{{ old('length_cm', $product->length_cm) }}"
                    style="width:100%; padding:11px; margin-top:7px; border:1px solid #DCE1E8; border-radius:7px; box-sizing:border-box;">
            </div>

            <div>
                <label>Lebar (cm)</label>
                <input type="number" step="0.01" min="0" name="width_cm"
                    value="{{ old('width_cm', $product->width_cm) }}"
                    style="width:100%; padding:11px; margin-top:7px; border:1px solid #DCE1E8; border-radius:7px; box-sizing:border-box;">
            </div>

            <div>
                <label>Tinggi (cm)</label>
                <input type="number" step="0.01" min="0" name="height_cm"
                    value="{{ old('height_cm', $product->height_cm) }}"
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
                Simpan Perubahan
            </button>
        </div>
    </form>
</div>
@endsection