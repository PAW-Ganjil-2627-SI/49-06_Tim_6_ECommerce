@extends('layouts.admin')

@section('title', 'Detail Tarif Pengiriman')
@section('breadcrumb', 'Detail Tarif')

@section('content')

<div class="page-heading" style="display:flex; justify-content:space-between; align-items:center; gap:15px; flex-wrap:wrap;">
    <div>
        <h1>Detail Tarif Pengiriman</h1>
        <p>Informasi lengkap biaya pengiriman berdasarkan layanan dan zona tujuan.</p>
    </div>

    <a href="{{ route('admin.shipping-rates.index') }}"
        style="background:#F0F2F5; color:#525D70; padding:11px 17px; border-radius:8px; text-decoration:none; font-size:13px; font-weight:700;">
        Kembali
    </a>
</div>

<div style="background:white; border:1px solid #E8EBF0; border-radius:12px; padding:25px; max-width:900px;">

    <div style="display:flex; justify-content:space-between; align-items:flex-start; gap:15px; flex-wrap:wrap;">
        <div>
            <p style="font-size:12px; color:#858DA0; margin-bottom:7px;">Biaya Pengiriman</p>
            <h2 style="font-size:30px; color:#292D45;">
                Rp{{ number_format((float) $shippingRate->price, 0, ',', '.') }}
            </h2>
        </div>

        <span style="background:#EAF1F8; color:#456B9A; padding:7px 12px; border-radius:20px; font-size:11px; font-weight:700;">
            Tarif Pengiriman
        </span>
    </div>

    <div style="border-top:1px solid #EEF0F3; margin:22px 0;"></div>

    <h3 style="font-size:15px; margin-bottom:17px;">Informasi Layanan Kurir</h3>

    <div style="display:grid; grid-template-columns:repeat(auto-fit,minmax(180px,1fr)); gap:18px;">

        <div>
            <p style="font-size:11px; color:#858DA0;">Nama Kurir</p>
            <p style="font-size:13px; font-weight:700; margin-top:6px;">
                {{ $shippingRate->service->courier->name ?? '-' }}
            </p>
        </div>

        <div>
            <p style="font-size:11px; color:#858DA0;">Nama Layanan</p>
            <p style="font-size:13px; font-weight:700; margin-top:6px;">
                {{ $shippingRate->service->name ?? '-' }}
            </p>
        </div>

        <div>
            <p style="font-size:11px; color:#858DA0;">Kode Layanan</p>
            <p style="font-size:13px; font-weight:700; margin-top:6px;">
                {{ $shippingRate->service->code ?? '-' }}
            </p>
        </div>

    </div>

    <div style="border-top:1px solid #EEF0F3; margin:22px 0;"></div>

    <h3 style="font-size:15px; margin-bottom:17px;">Informasi Zona Tujuan</h3>

    <div style="display:grid; grid-template-columns:repeat(auto-fit,minmax(180px,1fr)); gap:18px;">

        <div>
            <p style="font-size:11px; color:#858DA0;">Nama Zona</p>
            <p style="font-size:13px; font-weight:700; margin-top:6px;">
                {{ $shippingRate->zone->name ?? '-' }}
            </p>
        </div>

        <div>
            <p style="font-size:11px; color:#858DA0;">Provinsi</p>
            <p style="font-size:13px; font-weight:700; margin-top:6px;">
                {{ $shippingRate->zone->province ?? '-' }}
            </p>
        </div>

        <div>
            <p style="font-size:11px; color:#858DA0;">Kota / Kabupaten</p>
            <p style="font-size:13px; font-weight:700; margin-top:6px;">
                {{ $shippingRate->zone->city ?? '-' }}
            </p>
        </div>

        <div>
            <p style="font-size:11px; color:#858DA0;">Kode Pos</p>
            <p style="font-size:13px; font-weight:700; margin-top:6px;">
                {{ $shippingRate->zone->postal_code ?? '-' }}
            </p>
        </div>

    </div>

    <div style="border-top:1px solid #EEF0F3; margin:22px 0;"></div>

    <h3 style="font-size:15px; margin-bottom:17px;">Informasi Pengiriman</h3>

    <div style="display:grid; grid-template-columns:repeat(auto-fit,minmax(180px,1fr)); gap:18px;">

        <div>
            <p style="font-size:11px; color:#858DA0;">Voucher</p>
            <div style="margin-top:6px;">
                @if ($shippingRate->voucher)
                    <span style="background:#EAF1F8; color:#456B9A; padding:4px 10px; border-radius:6px; font-size:12px; font-weight:700; display:inline-block;">
                        {{ $shippingRate->voucher->code }}
                    </span>
                @else
                    <span style="background:#FFF8E6; color:#8A6300; padding:4px 10px; border-radius:6px; font-size:12px; font-weight:600; display:inline-block;">
                        Belum ditentukan
                    </span>
                @endif
            </div>
        </div>

        <div>
            <p style="font-size:11px; color:#858DA0;">Estimasi Pengiriman</p>
            <p style="font-size:13px; font-weight:700; margin-top:6px;">
                {{ $shippingRate->estimated_days ?? $shippingRate->service->estimated_days ?? '-' }} hari
            </p>
        </div>

        <div>
            <p style="font-size:11px; color:#858DA0;">Tanggal Dibuat</p>
            <p style="font-size:13px; font-weight:700; margin-top:6px;">
                {{ $shippingRate->created_at->format('d M Y') }}
            </p>
        </div>

        <div>
            <p style="font-size:11px; color:#858DA0;">Terakhir Diperbarui</p>
            <p style="font-size:13px; font-weight:700; margin-top:6px;">
                {{ $shippingRate->updated_at->format('d M Y') }}
            </p>
        </div>

    </div>

    <div style="margin-top:25px;">
        <a href="{{ route('admin.shipping-rates.edit', $shippingRate->id) }}"
            style="display:inline-block; background:#456B9A; color:white; padding:11px 18px; border-radius:7px; text-decoration:none; font-size:12px; font-weight:700;">
            Edit Tarif
        </a>
    </div>

</div>

@endsection