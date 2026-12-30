@extends('layouts.admin')

@section('title', 'Ekspedisi')
@section('breadcrumb', 'Ekspedisi')

@section('content')

<div class="page-heading" style="display:flex; justify-content:space-between; align-items:center; gap:15px; flex-wrap:wrap;">
    <div>
        <h1>Ekspedisi</h1>
        <p>Kelola jasa ekspedisi dan admin penghubung pengiriman.</p>
    </div>

    <a href="{{ route('admin.couriers.create') }}"
        style="background:#456B9A; color:white; padding:11px 17px; border-radius:8px; text-decoration:none; font-size:13px; font-weight:700;">
        + Tambah Kurir
    </a>
</div>

@if (session('success'))
<div style="background:#EAF5ED; color:#287344; padding:13px 16px; border-radius:8px; margin-bottom:20px; font-size:13px;">
    {{ session('success') }}
</div>
@endif

<div style="background:white; border:1px solid #E8EBF0; border-radius:12px; overflow:hidden;">

    <div style="padding:20px; border-bottom:1px solid #EEF0F3;">
        <h3 style="font-size:15px;">Daftar Ekspedisi</h3>
        <p style="font-size:12px; color:#858DA0; margin-top:5px;">
            Ekspedisi yang belum memiliki admin penghubung ditampilkan paling atas.
        </p>
    </div>

    <div style="overflow-x:auto;">
        <table style="width:100%; border-collapse:collapse; min-width:900px;">

            <thead>
                <tr style="background:#F8F9FB; text-align:left;">
                    <th style="padding:14px 18px; font-size:11px; color:#858DA0;">NO</th>
                    <th style="padding:14px 18px; font-size:11px; color:#858DA0;">NAMA KURIR</th>
                    <th style="padding:14px 18px; font-size:11px; color:#858DA0;">KODE</th>
                    <th style="padding:14px 18px; font-size:11px; color:#858DA0;">ADMIN PENGHUBUNG</th>
                    <th style="padding:14px 18px; font-size:11px; color:#858DA0;">LAYANAN</th>
                    <th style="padding:14px 18px; font-size:11px; color:#858DA0;">STATUS</th>
                    <th style="padding:14px 18px; font-size:11px; color:#858DA0;">AKSI</th>
                </tr>
            </thead>

            <tbody>
                @forelse ($couriers as $index => $courier)
                <tr style="border-top:1px solid #EEF0F3;">

                    <td style="padding:15px 18px; font-size:12px;">
                        {{ $index + 1 }}
                    </td>

                    <td style="padding:15px 18px; font-size:13px; font-weight:700;">
                        {{ $courier->name }}
                    </td>

                    <td style="padding:15px 18px; font-size:12px;">
                        {{ $courier->code }}
                    </td>

                    <td style="padding:15px 18px; font-size:12px;">
                        @if ($courier->admin)
                            <span style="background:#EAF1F8; color:#456B9A; padding:5px 10px; border-radius:6px; font-size:11px; font-weight:700;">
                                {{ $courier->admin->name }}
                            </span>
                        @else
                            <span style="background:#FFF8E6; color:#8A6300; padding:5px 10px; border-radius:6px; font-size:11px; font-weight:600;">
                                Belum ditentukan
                            </span>
                        @endif
                    </td>

                    <td style="padding:15px 18px; font-size:12px;">
                        {{ $courier->services_count }} layanan
                    </td>

                    <td style="padding:15px 18px;">
                        @if ($courier->is_active)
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

                            <a href="{{ route('admin.couriers.show', $courier->id) }}"
                                style="background:#EAF1F8; color:#456B9A; padding:7px 10px; border-radius:6px; text-decoration:none; font-size:11px; font-weight:700;">
                                Detail
                            </a>

                            <a href="{{ route('admin.couriers.edit', $courier->id) }}"
                                style="background:#F0F2F5; color:#525D70; padding:7px 10px; border-radius:6px; text-decoration:none; font-size:11px; font-weight:700;">
                                Edit
                            </a>

                            <form action="{{ route('admin.couriers.destroy', $courier->id) }}"
                                method="POST"
                                onsubmit="return confirm('Yakin ingin menghapus kurir ini?')">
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
                    <td colspan="7" style="padding:40px 20px; text-align:center;">
                        <h3 style="font-size:14px; margin-bottom:7px;">Belum Ada Ekspedisi</h3>
                        <p style="font-size:12px; color:#858DA0;">
                            Silakan tambahkan jasa ekspedisi terlebih dahulu.
                        </p>
                    </td>
                </tr>
                @endforelse
            </tbody>

        </table>
    </div>
</div>

@endsection