@extends('layouts.admin')

@section('title', 'Detail Layanan Pengiriman')
@section('breadcrumb', 'Detail Layanan')

@section('content')

<div class="page-heading" style="display:flex; justify-content:space-between; align-items:center; gap:15px; flex-wrap:wrap;">
    <div>
        <h1>Detail Layanan Pengiriman</h1>
        <p>Informasi lengkap layanan dan tarif pengirimannya.</p>
    </div>

    <a href="{{ route('admin.shipping-services.index') }}"
        style="background:#F0F2F5; color:#525D70; padding:11px 17px; border-radius:8px; text-decoration:none; font-size:13px; font-weight:700;">
        Kembali
    </a>
</div>

@if (session('success'))
<div style="background:#EAF5ED; color:#287344; padding:13px 16px; border-radius:8px; margin-bottom:20px;">
    {{ session('success') }}
</div>
@endif

<div style="background:white; border:1px solid #E8EBF0; border-radius:12px; padding:24px; margin-bottom:22px;">

    <div style="display:flex; justify-content:space-between; align-items:flex-start; gap:15px; flex-wrap:wrap;">
        <div>
            <p style="font-size:12px; color:#858DA0; margin-bottom:7px;">Nama Layanan</p>
            <h2 style="font-size:24px; color:#292D45;">
                {{ $shippingService->name }}
            </h2>
            <p style="font-size:12px; color:#858DA0; margin-top:7px;">
                Kurir: {{ $shippingService->courier->name ?? '-' }}
            </p>
        </div>

        @if ($shippingService->is_active)
        <span style="background:#EAF5ED; color:#287344; padding:7px 12px; border-radius:20px; font-size:11px; font-weight:700;">
            Aktif
        </span>
        @else
        <span style="background:#F0F2F5; color:#737D90; padding:7px 12px; border-radius:20px; font-size:11px; font-weight:700;">
            Nonaktif
        </span>
        @endif
    </div>

    <div style="border-top:1px solid #EEF0F3; margin:20px 0;"></div>

    <div style="display:grid; grid-template-columns:repeat(auto-fit,minmax(150px,1fr)); gap:15px;">
        <div>
            <p style="font-size:11px; color:#858DA0;">Kode Layanan</p>
            <p style="font-size:13px; font-weight:700; margin-top:6px;">
                {{ $shippingService->code }}
            </p>
        </div>

        <div>
            <p style="font-size:11px; color:#858DA0;">Estimasi Pengiriman</p>
            <p style="font-size:13px; font-weight:700; margin-top:6px;">
                {{ $shippingService->estimated_days }} hari
            </p>
        </div>

        <div>
            <p style="font-size:11px; color:#858DA0;">Total Tarif Terdaftar</p>
            <p style="font-size:13px; font-weight:700; margin-top:6px;">
                {{ $shippingService->rates->count() }} tarif
            </p>
        </div>
    </div>

    <div style="margin-top:20px;">
        <p style="font-size:11px; color:#858DA0; margin-bottom:7px;">Deskripsi</p>
        <p style="font-size:13px; color:#525D70; line-height:1.7;">
            {{ $shippingService->description ?: 'Belum ada deskripsi.' }}
        </p>
    </div>

    <div style="margin-top:20px;">
        <a href="{{ route('admin.shipping-services.edit', $shippingService->id) }}"
            style="display:inline-block; background:#456B9A; color:white; padding:10px 16px; border-radius:7px; text-decoration:none; font-size:12px; font-weight:700;">
            Edit Layanan
        </a>
    </div>

</div>

<div style="background:white; border:1px solid #E8EBF0; border-radius:12px; overflow:hidden;">

    <div style="padding:20px; border-bottom:1px solid #EEF0F3;">
        <h3 style="font-size:15px;">Daftar Tarif Pengiriman</h3>
        <p style="font-size:12px; color:#858DA0; margin-top:5px;">
            Tarif berdasarkan zona tujuan pengiriman.
        </p>
    </div>

    <div style="overflow-x:auto;">
        <table style="width:100%; border-collapse:collapse; min-width:750px;">
            <thead>
                <tr style="background:#F8F9FB; text-align:left;">
                    <th style="padding:14px 18px; font-size:11px; color:#858DA0;">NO</th>
                    <th style="padding:14px 18px; font-size:11px; color:#858DA0;">ZONA</th>
                    <th style="padding:14px 18px; font-size:11px; color:#858DA0;">PROVINSI</th>
                    <th style="padding:14px 18px; font-size:11px; color:#858DA0;">KOTA</th>
                    <th style="padding:14px 18px; font-size:11px; color:#858DA0;">VOUCHER</th>
                    <th style="padding:14px 18px; font-size:11px; color:#858DA0;">TARIF</th>
                    <th style="padding:14px 18px; font-size:11px; color:#858DA0;">ESTIMASI</th>
                </tr>
            </thead>

            <tbody>
                @forelse ($shippingService->rates as $index => $rate)
                <tr style="border-top:1px solid #EEF0F3;">
                    <td style="padding:15px 18px; font-size:12px;">
                        {{ $index + 1 }}
                    </td>

                    <td style="padding:15px 18px; font-size:12px; font-weight:700;">
                        {{ $rate->zone->name ?? '-' }}
                    </td>

                    <td style="padding:15px 18px; font-size:12px;">
                        {{ $rate->zone->province ?? '-' }}
                    </td>

                    <td style="padding:15px 18px; font-size:12px;">
                        {{ $rate->zone->city ?? '-' }}
                    </td>

                    <td style="padding:15px 18px; font-size:12px;">
                        @if ($rate->voucher)
                            <span style="background:#EAF1F8; color:#456B9A; padding:4px 9px; border-radius:6px; font-size:11px; font-weight:700;">
                                {{ $rate->voucher->code }}
                            </span>
                        @else
                            <span style="color:#8A6300; background:#FFF8E6; padding:4px 9px; border-radius:6px; font-size:11px; font-weight:600;">
                                Belum ditentukan
                            </span>
                        @endif
                    </td>

                    <td style="padding:15px 18px; font-size:12px; font-weight:700;">
                        Rp{{ number_format((float) $rate->price, 0, ',', '.') }}
                    </td>

                    <td style="padding:15px 18px; font-size:12px;">
                        {{ $rate->estimated_days ?? $shippingService->estimated_days }} hari
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="7" style="padding:35px 20px; text-align:center;">
                        <p style="font-size:13px; font-weight:700;">
                            Belum Ada Tarif Pengiriman
                        </p>
                        <p style="font-size:12px; color:#858DA0; margin-top:6px;">
                            Tarif akan muncul setelah ditambahkan.
                        </p>
                    </td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>

</div>

@endsection