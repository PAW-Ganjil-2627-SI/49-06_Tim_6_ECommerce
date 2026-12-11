@extends('layouts.admin')

@section('title', 'Detail Kurir')
@section('breadcrumb', 'Detail Kurir')

@section('content')

<div class="page-heading" style="display:flex; justify-content:space-between; align-items:center; gap:15px; flex-wrap:wrap;">
    <div>
        <h1>Detail Kurir</h1>
        <p>Informasi lengkap jasa ekspedisi dan layanan pengirimannya.</p>
    </div>

    <a href="{{ route('admin.couriers.index') }}"
        style="background:#F0F2F5; color:#525D70; padding:11px 17px; border-radius:8px; text-decoration:none; font-size:13px; font-weight:700;">
        Kembali
    </a>
</div>

@if (session('success'))
<div style="background:#EAF5ED; color:#287344; padding:13px 16px; border-radius:8px; margin-bottom:20px; font-size:13px;">
    {{ session('success') }}
</div>
@endif

{{-- INFORMASI KURIR --}}
<div style="background:white; border:1px solid #E8EBF0; border-radius:12px; padding:24px; margin-bottom:22px;">

    <div style="display:flex; justify-content:space-between; align-items:flex-start; gap:15px; flex-wrap:wrap;">

        <div>
            <p style="font-size:12px; color:#858DA0; margin-bottom:7px;">Nama Kurir</p>
            <h2 style="font-size:24px; color:#292D45;">
                {{ $courier->name }}
            </h2>
            <p style="font-size:12px; color:#858DA0; margin-top:7px;">
                Kode: {{ $courier->code }}
            </p>
        </div>

        @if ($courier->is_active)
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

    <p style="font-size:12px; color:#858DA0; margin-bottom:7px;">Deskripsi</p>

    <p style="font-size:13px; color:#525D70; line-height:1.7;">
        {{ $courier->description ?: 'Belum ada deskripsi untuk kurir ini.' }}
    </p>

    <div style="display:flex; gap:12px; flex-wrap:wrap; margin-top:22px;">

        <div style="background:#F6F7F9; padding:14px 18px; border-radius:9px; min-width:130px;">
            <p style="font-size:11px; color:#858DA0;">Total Layanan</p>
            <h3 style="font-size:21px; margin-top:5px;">
                {{ $courier->services->count() }}
            </h3>
        </div>

        <div style="background:#F6F7F9; padding:14px 18px; border-radius:9px; min-width:130px;">
            <p style="font-size:11px; color:#858DA0;">Layanan Aktif</p>
            <h3 style="font-size:21px; margin-top:5px;">
                {{ $courier->services->where('is_active', true)->count() }}
            </h3>
        </div>

    </div>

    <div style="margin-top:20px;">
        <a href="{{ route('admin.couriers.edit', $courier->id) }}"
            style="display:inline-block; background:#456B9A; color:white; padding:10px 16px; border-radius:7px; text-decoration:none; font-size:12px; font-weight:700;">
            Edit Informasi Kurir
        </a>
    </div>

</div>

{{-- DAFTAR LAYANAN --}}
<div style="background:white; border:1px solid #E8EBF0; border-radius:12px; overflow:hidden;">

    <div style="padding:20px; border-bottom:1px solid #EEF0F3;">
        <h3 style="font-size:15px;">Layanan Pengiriman</h3>
        <p style="font-size:12px; color:#858DA0; margin-top:5px;">
            Daftar layanan yang tersedia dari kurir {{ $courier->name }}.
        </p>
    </div>

    <div style="overflow-x:auto;">
        <table style="width:100%; border-collapse:collapse; min-width:600px;">

            <thead>
                <tr style="background:#F8F9FB; text-align:left;">
                    <th style="padding:14px 18px; font-size:11px; color:#858DA0;">NO</th>
                    <th style="padding:14px 18px; font-size:11px; color:#858DA0;">NAMA LAYANAN</th>
                    <th style="padding:14px 18px; font-size:11px; color:#858DA0;">KODE</th>
                    <th style="padding:14px 18px; font-size:11px; color:#858DA0;">ESTIMASI</th>
                    <th style="padding:14px 18px; font-size:11px; color:#858DA0;">STATUS</th>
                </tr>
            </thead>

            <tbody>
                @forelse ($courier->services as $index => $service)
                <tr style="border-top:1px solid #EEF0F3;">

                    <td style="padding:15px 18px; font-size:12px;">
                        {{ $index + 1 }}
                    </td>

                    <td style="padding:15px 18px; font-size:13px; font-weight:700;">
                        {{ $service->name }}
                    </td>

                    <td style="padding:15px 18px; font-size:12px;">
                        {{ $service->code }}
                    </td>

                    <td style="padding:15px 18px; font-size:12px;">
                        {{ $service->estimated_days }} hari
                    </td>

                    <td style="padding:15px 18px;">
                        @if ($service->is_active)
                        <span style="background:#EAF5ED; color:#287344; padding:6px 10px; border-radius:20px; font-size:10px; font-weight:700;">
                            Aktif
                        </span>
                        @else
                        <span style="background:#F0F2F5; color:#737D90; padding:6px 10px; border-radius:20px; font-size:10px; font-weight:700;">
                            Nonaktif
                        </span>
                        @endif
                    </td>

                </tr>
                @empty
                <tr>
                    <td colspan="5" style="padding:35px 20px; text-align:center;">
                        <p style="font-size:13px; font-weight:700;">
                            Belum Ada Layanan Pengiriman
                        </p>
                        <p style="font-size:12px; color:#858DA0; margin-top:6px;">
                            Layanan kurir akan muncul setelah ditambahkan.
                        </p>
                    </td>
                </tr>
                @endforelse
            </tbody>

        </table>
    </div>

</div>

@endsection