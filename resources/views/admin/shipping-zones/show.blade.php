@extends('layouts.admin')

@section('title', 'Detail Zona Pengiriman')
@section('breadcrumb', 'Detail Zona')

@section('content')

<div class="page-heading" style="display:flex; justify-content:space-between; align-items:center; gap:15px; flex-wrap:wrap;">
    <div>
        <h1>Detail Zona Pengiriman</h1>
        <p>Informasi wilayah dan daftar tarif pengiriman yang terhubung.</p>
    </div>

    <a href="{{ route('admin.shipping-zones.index') }}"
        style="background:#F0F2F5; color:#525D70; padding:11px 17px; border-radius:8px; text-decoration:none; font-size:13px; font-weight:700;">
        Kembali
    </a>
</div>

<div style="background:white; border:1px solid #E8EBF0; border-radius:12px; padding:24px; margin-bottom:22px;">

    <div style="display:flex; justify-content:space-between; align-items:flex-start; gap:15px; flex-wrap:wrap;">
        <div>
            <p style="font-size:12px; color:#858DA0; margin-bottom:7px;">Nama Zona</p>
            <h2 style="font-size:24px; color:#292D45;">
                {{ $shippingZone->name }}
            </h2>
        </div>

        @if ($shippingZone->is_active)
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

    <div style="display:grid; grid-template-columns:repeat(auto-fit,minmax(150px,1fr)); gap:18px;">

        <div>
            <p style="font-size:11px; color:#858DA0;">Provinsi</p>
            <p style="font-size:13px; font-weight:700; margin-top:6px;">
                {{ $shippingZone->province }}
            </p>
        </div>

        <div>
            <p style="font-size:11px; color:#858DA0;">Kota / Kabupaten</p>
            <p style="font-size:13px; font-weight:700; margin-top:6px;">
                {{ $shippingZone->city ?: '-' }}
            </p>
        </div>

        <div>
            <p style="font-size:11px; color:#858DA0;">Kode Pos</p>
            <p style="font-size:13px; font-weight:700; margin-top:6px;">
                {{ $shippingZone->postal_code ?: '-' }}
            </p>
        </div>

        <div>
            <p style="font-size:11px; color:#858DA0;">Total Tarif Terdaftar</p>
            <p style="font-size:13px; font-weight:700; margin-top:6px;">
                {{ $shippingZone->rates->count() }} tarif
            </p>
        </div>

    </div>

    <div style="margin-top:20px;">
        <p style="font-size:11px; color:#858DA0; margin-bottom:7px;">Deskripsi</p>
        <p style="font-size:13px; color:#525D70; line-height:1.7;">
            {{ $shippingZone->description ?: 'Belum ada deskripsi.' }}
        </p>
    </div>

    <div style="margin-top:20px;">
        <a href="{{ route('admin.shipping-zones.edit', $shippingZone->id) }}"
            style="display:inline-block; background:#456B9A; color:white; padding:10px 16px; border-radius:7px; text-decoration:none; font-size:12px; font-weight:700;">
            Edit Zona
        </a>
    </div>

</div>

<div style="background:white; border:1px solid #E8EBF0; border-radius:12px; overflow:hidden;">

    <div style="padding:20px; border-bottom:1px solid #EEF0F3;">
        <h3 style="font-size:15px;">Daftar Tarif Pengiriman</h3>
        <p style="font-size:12px; color:#858DA0; margin-top:5px;">
            Layanan kurir yang menyediakan pengiriman ke zona ini.
        </p>
    </div>

    <div style="overflow-x:auto;">
        <table style="width:100%; border-collapse:collapse; min-width:750px;">

            <thead>
                <tr style="background:#F8F9FB; text-align:left;">
                    <th style="padding:14px 18px; font-size:11px; color:#858DA0;">NO</th>
                    <th style="padding:14px 18px; font-size:11px; color:#858DA0;">KURIR</th>
                    <th style="padding:14px 18px; font-size:11px; color:#858DA0;">LAYANAN</th>
                    <th style="padding:14px 18px; font-size:11px; color:#858DA0;">KODE</th>
                    <th style="padding:14px 18px; font-size:11px; color:#858DA0;">VOUCHER</th>
                    <th style="padding:14px 18px; font-size:11px; color:#858DA0;">TARIF</th>
                    <th style="padding:14px 18px; font-size:11px; color:#858DA0;">ESTIMASI</th>
                </tr>
            </thead>

            <tbody>
                @forelse ($shippingZone->rates as $index => $rate)
                <tr style="border-top:1px solid #EEF0F3;">

                    <td style="padding:15px 18px; font-size:12px;">
                        {{ $index + 1 }}
                    </td>

                    <td style="padding:15px 18px; font-size:12px;">
                        {{ $rate->service->courier->name ?? '-' }}
                    </td>

                    <td style="padding:15px 18px; font-size:12px; font-weight:700;">
                        {{ $rate->service->name ?? '-' }}
                    </td>

                    <td style="padding:15px 18px; font-size:12px;">
                        {{ $rate->service->code ?? '-' }}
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
                        {{ $rate->estimated_days ?? $rate->service->estimated_days ?? '-' }} hari
                    </td>

                </tr>
                @empty
                <tr>
                    <td colspan="7" style="padding:35px 20px; text-align:center;">
                        <p style="font-size:13px; font-weight:700;">
                            Belum Ada Tarif Pengiriman
                        </p>
                        <p style="font-size:12px; color:#858DA0; margin-top:6px;">
                            Tarif akan muncul setelah layanan pengiriman dihubungkan ke zona ini.
                        </p>
                    </td>
                </tr>
                @endforelse
            </tbody>

        </table>
    </div>

</div>

@endsection