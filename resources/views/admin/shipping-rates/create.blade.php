@extends('layouts.admin')

@section('title', 'Tambah Tarif Pengiriman')
@section('breadcrumb', 'Tambah Tarif')

@section('content')

<div class="page-heading">
    <h1>Tambah Tarif Pengiriman</h1>
    <p>Tambahkan biaya pengiriman berdasarkan layanan kurir dan zona tujuan.</p>
</div>

<div style="background:white; border:1px solid #E8EBF0; border-radius:12px; padding:25px; max-width:850px;">

    <form action="{{ route('admin.shipping-rates.store') }}" method="POST">
        @csrf

        <div style="margin-bottom:20px;">
            <label style="display:block; font-size:12px; font-weight:700; margin-bottom:8px;">
                Layanan Pengiriman
            </label>

            <select name="shipping_service_id" required
                style="width:100%; padding:12px; border:1px solid #DDE1E8; border-radius:8px;">
                <option value="">-- Pilih Layanan Kurir --</option>

                @foreach ($services as $service)
                <option value="{{ $service->id }}"
                    {{ old('shipping_service_id') == $service->id ? 'selected' : '' }}>
                    {{ $service->courier->name ?? '-' }} - {{ $service->name }} ({{ $service->code }})
                </option>
                @endforeach
            </select>

            @error('shipping_service_id')
            <small style="color:#C44747;">{{ $message }}</small>
            @enderror

            @if ($services->isEmpty())
            <small style="color:#C44747;">Belum ada layanan kurir aktif. Tambahkan layanan terlebih dahulu.</small>
            @endif
        </div>

        <div style="margin-bottom:20px;">
            <label style="display:block; font-size:12px; font-weight:700; margin-bottom:8px;">
                Zona Tujuan
            </label>

            <select name="shipping_zone_id" required
                style="width:100%; padding:12px; border:1px solid #DDE1E8; border-radius:8px;">
                <option value="">-- Pilih Zona Tujuan --</option>

                @foreach ($zones as $zone)
                <option value="{{ $zone->id }}"
                    {{ old('shipping_zone_id') == $zone->id ? 'selected' : '' }}>
                    {{ $zone->name }} - {{ $zone->province }}{{ $zone->city ? ', '.$zone->city : '' }}
                </option>
                @endforeach
            </select>

            @error('shipping_zone_id')
            <small style="color:#C44747;">{{ $message }}</small>
            @enderror

            @if ($zones->isEmpty())
            <small style="color:#C44747;">Belum ada zona aktif. Tambahkan zona pengiriman terlebih dahulu.</small>
            @endif
        </div>

        {{-- Tambahan Dropdown Voucher (Opsional) --}}
        <div style="margin-bottom:20px;">
            <label style="display:block; font-size:12px; font-weight:700; margin-bottom:8px;">
                Voucher (Opsional)
            </label>

            <select name="voucher_id"
                style="width:100%; padding:12px; border:1px solid #DDE1E8; border-radius:8px;">
                <option value="">-- Tidak Menggunakan Voucher --</option>

                @foreach ($vouchers as $voucher)
                <option value="{{ $voucher->id }}"
                    {{ old('voucher_id') == $voucher->id ? 'selected' : '' }}>
                    {{ $voucher->code }}
                </option>
                @endforeach
            </select>

            <small style="display:block; color:#858DA0; margin-top:6px;">
                Kosongkan jika tarif ini belum terhubung dengan voucher mana pun.
            </small>

            @error('voucher_id')
            <small style="color:#C44747;">{{ $message }}</small>
            @enderror
        </div>

        <div style="display:grid; grid-template-columns:repeat(2,minmax(0,1fr)); gap:18px;">

            <div>
                <label style="display:block; font-size:12px; font-weight:700; margin-bottom:8px;">
                    Tarif Pengiriman (Rp)
                </label>

                <input type="number" name="price" value="{{ old('price') }}"
                    min="0" step="0.01" required
                    placeholder="Contoh: 12000"
                    style="width:100%; padding:12px; border:1px solid #DDE1E8; border-radius:8px;">

                @error('price')
                <small style="color:#C44747;">{{ $message }}</small>
                @enderror
            </div>

            <div>
                <label style="display:block; font-size:12px; font-weight:700; margin-bottom:8px;">
                    Estimasi Pengiriman (Hari)
                </label>

                <input type="number" name="estimated_days" value="{{ old('estimated_days') }}"
                    min="1"
                    placeholder="Contoh: 2"
                    style="width:100%; padding:12px; border:1px solid #DDE1E8; border-radius:8px;">

                <small style="display:block; color:#858DA0; margin-top:6px;">
                    Kosongkan jika ingin menggunakan estimasi dari layanan kurir.
                </small>

                @error('estimated_days')
                <small style="color:#C44747;">{{ $message }}</small>
                @enderror
            </div>

        </div>

        <div style="display:flex; gap:10px; margin-top:25px;">
            <button type="submit"
                @if ($services->isEmpty() || $zones->isEmpty()) disabled @endif
                style="background:#456B9A; color:white; border:0; padding:12px 20px; border-radius:8px; font-weight:700; cursor:pointer;">
                Simpan Tarif
            </button>

            <a href="{{ route('admin.shipping-rates.index') }}"
                style="background:#F0F2F5; color:#525D70; padding:12px 20px; border-radius:8px; text-decoration:none; font-weight:700;">
                Batal
            </a>
        </div>

    </form>

</div>

@endsection