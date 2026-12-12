@extends('layouts.admin')

@section('title', 'Edit Zona Pengiriman')
@section('breadcrumb', 'Edit Zona')

@section('content')

<div class="page-heading">
    <h1>Edit Zona Pengiriman</h1>
    <p>Perbarui informasi wilayah tujuan pengiriman.</p>
</div>

<div style="background:white; border:1px solid #E8EBF0; border-radius:12px; padding:25px; max-width:850px;">

    <form action="{{ route('admin.shipping-zones.update', $shippingZone->id) }}" method="POST">
        @csrf
        @method('PUT')

        <div style="display:grid; grid-template-columns:repeat(2,minmax(0,1fr)); gap:18px;">

            <div>
                <label style="display:block; font-size:12px; font-weight:700; margin-bottom:8px;">Nama Zona</label>
                <input type="text" name="name" value="{{ old('name', $shippingZone->name) }}"
                    required
                    style="width:100%; padding:12px; border:1px solid #DDE1E8; border-radius:8px;">
                @error('name')
                <small style="color:#C44747;">{{ $message }}</small>
                @enderror
            </div>

            <div>
                <label style="display:block; font-size:12px; font-weight:700; margin-bottom:8px;">Provinsi</label>
                <input type="text" name="province" value="{{ old('province', $shippingZone->province) }}"
                    required
                    style="width:100%; padding:12px; border:1px solid #DDE1E8; border-radius:8px;">
                @error('province')
                <small style="color:#C44747;">{{ $message }}</small>
                @enderror
            </div>

            <div>
                <label style="display:block; font-size:12px; font-weight:700; margin-bottom:8px;">Kota / Kabupaten</label>
                <input type="text" name="city" value="{{ old('city', $shippingZone->city) }}"
                    style="width:100%; padding:12px; border:1px solid #DDE1E8; border-radius:8px;">
                @error('city')
                <small style="color:#C44747;">{{ $message }}</small>
                @enderror
            </div>

            <div>
                <label style="display:block; font-size:12px; font-weight:700; margin-bottom:8px;">Kode Pos</label>
                <input type="text" name="postal_code" value="{{ old('postal_code', $shippingZone->postal_code) }}"
                    maxlength="10"
                    style="width:100%; padding:12px; border:1px solid #DDE1E8; border-radius:8px;">
                @error('postal_code')
                <small style="color:#C44747;">{{ $message }}</small>
                @enderror
            </div>

        </div>

        <div style="margin-top:18px;">
            <label style="display:block; font-size:12px; font-weight:700; margin-bottom:8px;">Deskripsi</label>
            <textarea name="description" rows="4"
                style="width:100%; padding:12px; border:1px solid #DDE1E8; border-radius:8px; resize:vertical;">{{ old('description', $shippingZone->description) }}</textarea>
            @error('description')
            <small style="color:#C44747;">{{ $message }}</small>
            @enderror
        </div>

        <div style="margin-top:18px;">
            <label style="display:block; font-size:12px; font-weight:700; margin-bottom:8px;">Status Zona</label>
            <select name="is_active" required
                style="width:100%; max-width:300px; padding:12px; border:1px solid #DDE1E8; border-radius:8px;">
                <option value="1" {{ old('is_active', (string) $shippingZone->is_active) == '1' ? 'selected' : '' }}>Aktif</option>
                <option value="0" {{ old('is_active', (string) $shippingZone->is_active) == '0' ? 'selected' : '' }}>Nonaktif</option>
            </select>
            @error('is_active')
            <small style="color:#C44747;">{{ $message }}</small>
            @enderror
        </div>

        <div style="display:flex; gap:10px; margin-top:25px;">
            <button type="submit"
                style="background:#456B9A; color:white; border:0; padding:12px 20px; border-radius:8px; font-weight:700; cursor:pointer;">
                Simpan Perubahan
            </button>

            <a href="{{ route('admin.shipping-zones.index') }}"
                style="background:#F0F2F5; color:#525D70; padding:12px 20px; border-radius:8px; text-decoration:none; font-weight:700;">
                Batal
            </a>
        </div>

    </form>
</div>

@endsection