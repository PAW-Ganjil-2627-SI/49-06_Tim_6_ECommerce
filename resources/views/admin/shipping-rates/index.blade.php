@extends('layouts.admin')

@section('title', 'Tarif Pengiriman')
@section('breadcrumb', 'Tarif Pengiriman')

@section('content')

<div class="page-heading" style="display:flex; justify-content:space-between; align-items:center; gap:15px; flex-wrap:wrap;">
    <div>
        <h1>Tarif Pengiriman</h1>
        <p>Kelola biaya pengiriman berdasarkan layanan kurir dan zona tujuan.</p>
    </div>

    <a href="{{ route('admin.shipping-rates.create') }}"
        style="background:#456B9A; color:white; padding:11px 17px; border-radius:8px; text-decoration:none; font-size:13px; font-weight:700;">
        + Tambah Tarif
    </a>
</div>

@if (session('success'))
<div style="background:#EAF5ED; color:#287344; padding:13px 16px; border-radius:8px; margin-bottom:20px; font-size:13px;">
    {{ session('success') }}
</div>
@endif

<div style="display:grid; grid-template-columns:repeat(auto-fit,minmax(180px,1fr)); gap:15px; margin-bottom:22px;">

    <div style="background:white; padding:20px; border:1px solid #E8EBF0; border-radius:12px;">
        <p style="font-size:12px; color:#858DA0; margin-bottom:8px;">Total Tarif</p>
        <h2 style="font-size:25px;">{{ $rates->count() }}</h2>
    </div>

    <div style="background:white; padding:20px; border:1px solid #E8EBF0; border-radius:12px;">
        <p style="font-size:12px; color:#858DA0; margin-bottom:8px;">Total Layanan Kurir</p>
        <h2 style="font-size:25px;">{{ $rates->pluck('shipping_service_id')->unique()->count() }}</h2>
    </div>

    <div style="background:white; padding:20px; border:1px solid #E8EBF0; border-radius:12px;">
        <p style="font-size:12px; color:#858DA0; margin-bottom:8px;">Total Zona Tujuan</p>
        <h2 style="font-size:25px;">{{ $rates->pluck('shipping_zone_id')->unique()->count() }}</h2>
    </div>

</div>

<div style="background:white; border:1px solid #E8EBF0; border-radius:12px; overflow:hidden;">

    <div style="padding:20px; border-bottom:1px solid #EEF0F3;">
        <h3 style="font-size:15px;">Daftar Tarif Pengiriman</h3>
        <p style="font-size:12px; color:#858DA0; margin-top:5px;">
            Daftar biaya pengiriman untuk setiap layanan dan wilayah tujuan.
        </p>
    </div>

    <div style="overflow-x:auto;">
        <table style="width:100%; border-collapse:collapse; min-width:950px;">

            <thead>
                <tr style="background:#F8F9FB; text-align:left;">
                    <th style="padding:14px 18px; font-size:11px; color:#858DA0;">NO</th>
                    <th style="padding:14px 18px; font-size:11px; color:#858DA0;">KURIR</th>
                    <th style="padding:14px 18px; font-size:11px; color:#858DA0;">LAYANAN</th>
                    <th style="padding:14px 18px; font-size:11px; color:#858DA0;">ZONA TUJUAN</th>
                    <th style="padding:14px 18px; font-size:11px; color:#858DA0;">KOTA</th>
                    <th style="padding:14px 18px; font-size:11px; color:#858DA0;">TARIF</th>
                    <th style="padding:14px 18px; font-size:11px; color:#858DA0;">ESTIMASI</th>
                    <th style="padding:14px 18px; font-size:11px; color:#858DA0;">AKSI</th>
                </tr>
            </thead>

            <tbody>
                @forelse ($rates as $index => $rate)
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
                        {{ $rate->zone->name ?? '-' }}
                    </td>

                    <td style="padding:15px 18px; font-size:12px;">
                        {{ $rate->zone->city ?? '-' }}
                    </td>

                    <td style="padding:15px 18px; font-size:12px; font-weight:700;">
                        Rp{{ number_format((float) $rate->price, 0, ',', '.') }}
                    </td>

                    <td style="padding:15px 18px; font-size:12px;">
                        {{ $rate->estimated_days ?? $rate->service->estimated_days ?? '-' }} hari
                    </td>

                    <td style="padding:15px 18px;">
                        <div style="display:flex; gap:7px; align-items:center;">

                            <a href="{{ route('admin.shipping-rates.show', $rate->id) }}"
                                style="background:#EAF1F8; color:#456B9A; padding:7px 10px; border-radius:6px; text-decoration:none; font-size:11px; font-weight:700;">
                                Detail
                            </a>

                            <a href="{{ route('admin.shipping-rates.edit', $rate->id) }}"
                                style="background:#F0F2F5; color:#525D70; padding:7px 10px; border-radius:6px; text-decoration:none; font-size:11px; font-weight:700;">
                                Edit
                            </a>

                            <form action="{{ route('admin.shipping-rates.destroy', $rate->id) }}"
                                method="POST"
                                onsubmit="return confirm('Yakin ingin menghapus tarif ini?')">
                                @csrf
                                @method('DELETE')

                                <button type="submit"
                                    style="background:#FCECEC; color:#C44747; padding:7px 10px; border:0; border-radius:6px; font-size:11px; font-weight:700; cursor:pointer;">
                                    Hapus
                                </button>
                            </form>

                        </div>
                    </td>

                </tr>
                @empty
                <tr>
                    <td colspan="8" style="padding:40px 20px; text-align:center;">
                        <h3 style="font-size:14px; margin-bottom:7px;">Belum Ada Tarif Pengiriman</h3>
                        <p style="font-size:12px; color:#858DA0;">
                            Silakan tambahkan tarif pengiriman terlebih dahulu.
                        </p>
                    </td>
                </tr>
                @endforelse
            </tbody>

        </table>
    </div>
</div>

@endsection