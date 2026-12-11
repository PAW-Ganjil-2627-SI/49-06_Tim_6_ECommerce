@extends('layouts.admin')

@section('title', 'Tambah Merek')
@section('breadcrumb', 'Manajemen Merek / Tambah')

@section('content')

<div class="page-heading">
    <h1>Tambah Merek</h1>
    <p>Masukkan informasi merek produk baru.</p>
</div>

<div style="background:white;padding:25px;border-radius:12px;border:1px solid #E8EBF0;max-width:750px;">

    <form action="{{ route('admin.brands.store') }}" method="POST">
        @csrf

        <div style="margin-bottom:20px;">
            <label style="display:block;font-size:13px;font-weight:600;margin-bottom:8px;">
                Nama Merek
            </label>

            <input type="text" name="name" value="{{ old('name') }}"
                placeholder="Contoh: Samsung"
                required
                style="width:100%;padding:12px;border:1px solid #DDE2EA;border-radius:8px;">

            @error('name')
            <small style="color:#D04444;">{{ $message }}</small>
            @enderror
        </div>

        <div style="margin-bottom:22px;">
            <label style="display:block;font-size:13px;font-weight:600;margin-bottom:8px;">
                Deskripsi
            </label>

            <textarea name="description" rows="4"
                placeholder="Deskripsi singkat mengenai merek..."
                style="width:100%;padding:12px;border:1px solid #DDE2EA;border-radius:8px;resize:vertical;">{{ old('description') }}</textarea>

            @error('description')
            <small style="color:#D04444;">{{ $message }}</small>
            @enderror
        </div>

        <div style="display:flex;gap:10px;">
            <button type="submit"
                style="background:#456B9A;color:white;border:0;padding:12px 20px;border-radius:8px;cursor:pointer;">
                Simpan Merek
            </button>

            <a href="{{ route('admin.brands.index') }}"
                style="background:#F0F2F5;color:#475467;padding:12px 20px;border-radius:8px;text-decoration:none;">
                Kembali
            </a>
        </div>
    </form>
</div>

@endsection