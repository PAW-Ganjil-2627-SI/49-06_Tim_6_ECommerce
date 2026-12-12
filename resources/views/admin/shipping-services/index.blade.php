@extends('layouts.admin')

@section('title', 'Layanan Pengiriman')
@section('breadcrumb', 'Layanan Pengiriman')

@section('content')

<div class="page-heading" style="display:flex; justify-content:space-between; align-items:center; gap:15px; flex-wrap:wrap;">
    <div>
        <h1>Layanan Pengiriman</h1>
        <p>Kelola jenis layanan pengiriman dari setiap jasa ekspedisi.</p>
    </div>

    <a href="{{ route('admin.shipping-services.create') }}"
        style="background:#456B9A; color:white; padding:11px 17px; border-radius:8px; text-decoration:none; font-size:13px; font-weight:700;">
        + Tambah Layanan
    </a>
</div>

@if (session('success'))
<div style="background:#EAF5ED; color:#287344; padding:13px 16px; border-radius:8px; margin-bottom:20px; font-size:13px;">
    {{ session('success') }}
</div>
@endif

<div style="display:grid; grid-template-columns:repeat(auto-fit,minmax(180px,1fr)); gap:15px; margin-bottom:22px;">

    <div style="background:white; padding:20px; border:1px solid #E8EBF0; border-radius:12px;">
        <p style="font-size:12px; color:#858DA0; margin-bottom:8px;">Total Layanan</p>
        <h2 style="font-size:25px;">{{ $services->count() }}</h2>
    </div>

    <div style="background:white; padding:20px; border:1px solid #E8EBF0; border-radius:12px;">
        <p style="font-size:12px; color:#858DA0; margin-bottom:8px;">Layanan Aktif</p>
        <h2 style="font-size:25px;">{{ $services->where('is_active', true)->count() }}</h2>
    </div>

    <div style="background:white; padding:20px; border:1px solid #E8EBF0; border-radius:12px;">
        <p style="font-size:12px; color:#858DA0; margin-bottom:8px;">Total Tarif</p>
        <h2 style="font-size:25px;">{{ $services->sum('rates_count') }}</h2>
    </div>

</div>

<div style="background:white; border:1px solid #E8EBF0; border-radius:12px; overflow:hidden;">

    <div style="padding:20px; border-bottom:1px solid #EEF0F3;">
        <h3 style="font-size:15px;">Daftar Layanan Pengiriman</h3>
        <p style="font-size:12px; color:#858DA0; margin-top:5px;">
            Seluruh jenis layanan dari kurir yang terdaftar.
        </p>
    </div>

    <div style="overflow-x:auto;">
        <table style="width:100%; border-collapse:collapse; min-width:850px;">

            <thead>
                <tr style="background:#F8F9FB; text-align:left;">
                    <th style="padding:14px 18px; font-size:11px; color:#858DA0;">NO</th>
                    <th style="padding:14px 18px; font-size:11px; color:#858DA0;">KURIR</th>
                    <th style="padding:14px 18px; font-size:11px; color:#858DA0;">NAMA LAYANAN</th>
                    <th style="padding:14px 18px; font-size:11px; color:#858DA0;">KODE</th>
                    <th style="padding:14px 18px; font-size:11px; color:#858DA0;">ESTIMASI</th>
                    <th style="padding:14px 18px; font-size:11px; color:#858DA0;">TARIF</th>
                    <th style="padding:14px 18px; font-size:11px; color:#858DA0;">STATUS</th>
                    <th style="padding:14px 18px; font-size:11px; color:#858DA0;">AKSI</th>
                </tr>
            </thead>

            <tbody>
                @forelse ($services as $index => $service)
                <tr style="border-top:1px solid #EEF0F3;">

                    <td style="padding:15px 18px; font-size:12px;">
                        {{ $index + 1 }}
                    </td>

                    <td style="padding:15px 18px; font-size:12px; font-weight:700;">
                        {{ $service->courier->name ?? '-' }}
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

                    <td style="padding:15px 18px; font-size:12px;">
                        {{ $service->rates_count }} tarif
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

                    <td style="padding:15px 18px;">
                        <div style="display:flex; gap:7px; align-items:center;">

                            <a href="{{ route('admin.shipping-services.show', $service->id) }}"
                                style="background:#EAF1F8; color:#456B9A; padding:7px 10px; border-radius:6px; text-decoration:none; font-size:11px; font-weight:700;">
                                Detail
                            </a>

                            <a href="{{ route('admin.shipping-services.edit', $service->id) }}"
                                style="background:#F0F2F5; color:#525D70; padding:7px 10px; border-radius:6px; text-decoration:none; font-size:11px; font-weight:700;">
                                Edit
                            </a>

                            <form action="{{ route('admin.shipping-services.destroy', $service->id) }}"
                                method="POST"
                                onsubmit="return confirm('Yakin ingin menghapus layanan ini?')">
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
                        <h3 style="font-size:14px; margin-bottom:7px;">Belum Ada Layanan Pengiriman</h3>
                        <p style="font-size:12px; color:#858DA0;">
                            Silakan tambahkan layanan pengiriman terlebih dahulu.
                        </p>
                    </td>
                </tr>
                @endforelse
            </tbody>

        </table>
    </div>
</div>

@endsection