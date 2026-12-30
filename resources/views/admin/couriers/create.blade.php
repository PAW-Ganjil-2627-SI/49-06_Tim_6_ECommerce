@extends('layouts.admin')

@section('title', 'Tambah Kurir')
@section('breadcrumb', 'Tambah Kurir')

@section('content')

<div class="page-heading">
    <h1>Tambah Kurir</h1>
    <p>Tambahkan jasa ekspedisi baru ke dalam sistem toko online.</p>
</div>

<div style="background:white; border:1px solid #E8EBF0; border-radius:12px; padding:25px; max-width:800px;">

    <form action="{{ route('admin.couriers.store') }}" method="POST">
        @csrf

        <div style="margin-bottom:20px;">
            <label style="display:block; font-size:13px; font-weight:700; margin-bottom:8px;">
                Nama Kurir *
            </label>
            <input type="text" name="name" value="{{ old('name') }}"
                placeholder="Contoh: JNE, J&T Express, SiCepat"
                required
                style="width:100%; padding:12px; border:1px solid #DDE2E9; border-radius:8px; font-size:13px; box-sizing:border-box;">
            @error('name')
            <small style="color:#D9534F;">{{ $message }}</small>
            @enderror
        </div>

        <div style="margin-bottom:20px;">
            <label style="display:block; font-size:13px; font-weight:700; margin-bottom:8px;">
                Kode Kurir *
            </label>
            <input type="text" name="code" value="{{ old('code') }}"
                placeholder="Contoh: JNE, JNT, SICEPAT"
                maxlength="20"
                required
                style="width:100%; padding:12px; border:1px solid #DDE2E9; border-radius:8px; font-size:13px; box-sizing:border-box;">
            <small style="display:block; color:#858DA0; margin-top:6px;">
                Kode harus unik dan maksimal 20 karakter.
            </small>
            @error('code')
            <small style="color:#D9534F;">{{ $message }}</small>
            @enderror
        </div>

        <div style="margin-bottom:20px;">
            <label style="display:block; font-size:13px; font-weight:700; margin-bottom:8px;">
                Admin Penghubung (Opsional)
            </label>
            <select name="user_id"
                style="width:100%; padding:12px; border:1px solid #DDE2E9; border-radius:8px; font-size:13px; background:white;">
                <option value="">-- Pilih Admin Penghubung --</option>
                @foreach ($admins as $admin)
                <option value="{{ $admin->id }}"
                    {{ old('user_id') == $admin->id ? 'selected' : '' }}>
                    {{ $admin->name }}
                </option>
                @endforeach
            </select>
            <small style="display:block; color:#858DA0; margin-top:6px;">
                Kosongkan jika admin penghubung belum ditentukan.
            </small>
            @error('user_id')
            <small style="color:#D9534F;">{{ $message }}</small>
            @enderror
        </div>

        <div style="margin-bottom:20px;">
            <label style="display:block; font-size:13px; font-weight:700; margin-bottom:8px;">
                Deskripsi
            </label>
            <textarea name="description" rows="4"
                placeholder="Tuliskan informasi singkat mengenai kurir..."
                style="width:100%; padding:12px; border:1px solid #DDE2E9; border-radius:8px; font-size:13px; box-sizing:border-box; resize:vertical;">{{ old('description') }}</textarea>
            @error('description')
            <small style="color:#D9534F;">{{ $message }}</small>
            @enderror
        </div>

        <div style="margin-bottom:25px;">
            <label style="display:block; font-size:13px; font-weight:700; margin-bottom:8px;">
                Status Kurir *
            </label>
            <select name="is_active" required
                style="width:100%; padding:12px; border:1px solid #DDE2E9; border-radius:8px; font-size:13px; background:white;">
                <option value="1" {{ old('is_active', '1') == '1' ? 'selected' : '' }}>Aktif</option>
                <option value="0" {{ old('is_active') == '0' ? 'selected' : '' }}>Nonaktif</option>
            </select>
            @error('is_active')
            <small style="color:#D9534F;">{{ $message }}</small>
            @enderror
        </div>

        <div style="display:flex; justify-content:flex-end; gap:10px; flex-wrap:wrap; border-top:1px solid #EEF0F3; padding-top:20px;">
            <a href="{{ route('admin.couriers.index') }}"
                style="padding:11px 18px; border:1px solid #DDE2E9; color:#525D70; border-radius:8px; text-decoration:none; font-size:13px; font-weight:700;">
                Batal
            </a>

            <button type="submit"
                style="padding:11px 18px; background:#456B9A; color:white; border:0; border-radius:8px; font-size:13px; font-weight:700; cursor:pointer;">
                Simpan Kurir
            </button>
        </div>

    </form>

</div>

@endsection