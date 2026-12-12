@extends('layouts.admin')

@section('title', 'Edit Layanan Pengiriman')
@section('breadcrumb', 'Edit Layanan')

@section('content')

<div class="page-heading">
    <h1>Edit Layanan Pengiriman</h1>
    <p>Perbarui informasi layanan pengiriman yang tersedia.</p>
</div>

<div style="background:white; border:1px solid #E8EBF0; border-radius:12px; padding:25px; max-width:800px;">

    <form action="{{ route('admin.shipping-services.update', $shippingService->id) }}" method="POST">
        @csrf
        @method('PUT')

        <div style="margin-bottom:20px;">
            <label style="display:block; font-size:13px; font-weight:700; margin-bottom:8px;">
                Pilih Kurir *
            </label>

            <select name="courier_id" required
                style="width:100%; padding:12px; border:1px solid #DDE2E9; border-radius:8px; font-size:13px; background:white;">

                @foreach ($couriers as $courier)
                <option value="{{ $courier->id }}"
                    {{ old('courier_id', $shippingService->courier_id) == $courier->id ? 'selected' : '' }}>
                    {{ $courier->name }} ({{ $courier->code }})
                </option>
                @endforeach

            </select>

            @error('courier_id')
            <small style="color:#D9534F;">{{ $message }}</small>
            @enderror
        </div>

        <div style="margin-bottom:20px;">
            <label style="display:block; font-size:13px; font-weight:700; margin-bottom:8px;">
                Nama Layanan *
            </label>

            <input type="text" name="name"
                value="{{ old('name', $shippingService->name) }}"
                required
                placeholder="Contoh: Reguler"
                style="width:100%; padding:12px; border:1px solid #DDE2E9; border-radius:8px; font-size:13px; box-sizing:border-box;">

            @error('name')
            <small style="color:#D9534F;">{{ $message }}</small>
            @enderror
        </div>

        <div style="margin-bottom:20px;">
            <label style="display:block; font-size:13px; font-weight:700; margin-bottom:8px;">
                Kode Layanan *
            </label>

            <input type="text" name="code"
                value="{{ old('code', $shippingService->code) }}"
                maxlength="30"
                required
                placeholder="Contoh: REG"
                style="width:100%; padding:12px; border:1px solid #DDE2E9; border-radius:8px; font-size:13px; box-sizing:border-box;">

            @error('code')
            <small style="color:#D9534F;">{{ $message }}</small>
            @enderror
        </div>

        <div style="margin-bottom:20px;">
            <label style="display:block; font-size:13px; font-weight:700; margin-bottom:8px;">
                Deskripsi
            </label>

            <textarea name="description" rows="4"
                placeholder="Informasi mengenai layanan pengiriman..."
                style="width:100%; padding:12px; border:1px solid #DDE2E9; border-radius:8px; font-size:13px; box-sizing:border-box; resize:vertical;">{{ old('description', $shippingService->description) }}</textarea>

            @error('description')
            <small style="color:#D9534F;">{{ $message }}</small>
            @enderror
        </div>

        <div style="margin-bottom:20px;">
            <label style="display:block; font-size:13px; font-weight:700; margin-bottom:8px;">
                Estimasi Pengiriman *
            </label>

            <div style="display:flex; align-items:center; gap:10px;">
                <input type="number" name="estimated_days"
                    value="{{ old('estimated_days', $shippingService->estimated_days) }}"
                    min="1" required
                    style="width:150px; padding:12px; border:1px solid #DDE2E9; border-radius:8px; font-size:13px;">

                <span style="font-size:13px; color:#858DA0;">Hari</span>
            </div>

            @error('estimated_days')
            <small style="color:#D9534F;">{{ $message }}</small>
            @enderror
        </div>

        <div style="margin-bottom:25px;">
            <label style="display:block; font-size:13px; font-weight:700; margin-bottom:8px;">
                Status Layanan *
            </label>

            <select name="is_active" required
                style="width:100%; padding:12px; border:1px solid #DDE2E9; border-radius:8px; font-size:13px; background:white;">

                <option value="1" {{ old('is_active', (string) (int) $shippingService->is_active) == '1' ? 'selected' : '' }}>
                    Aktif
                </option>

                <option value="0" {{ old('is_active', (string) (int) $shippingService->is_active) == '0' ? 'selected' : '' }}>
                    Nonaktif
                </option>

            </select>

            @error('is_active')
            <small style="color:#D9534F;">{{ $message }}</small>
            @enderror
        </div>

        <div style="display:flex; justify-content:space-between; align-items:center; gap:10px; flex-wrap:wrap; border-top:1px solid #EEF0F3; padding-top:20px;">

            <a href="{{ route('admin.shipping-services.index') }}"
                style="padding:11px 18px; border:1px solid #DDE2E9; color:#525D70; border-radius:8px; text-decoration:none; font-size:13px; font-weight:700;">
                Kembali
            </a>

            <button type="submit"
                style="padding:11px 18px; background:#456B9A; color:white; border:0; border-radius:8px; font-size:13px; font-weight:700; cursor:pointer;">
                Simpan Perubahan
            </button>

        </div>

    </form>

</div>

@endsection