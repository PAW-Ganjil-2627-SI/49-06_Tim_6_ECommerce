@extends('layouts.admin')

@section('title', 'Voucher & Promo')
@section('breadcrumb', 'Voucher & Promo')

@section('content')

<div class="page-heading" style="display:flex; justify-content:space-between; align-items:center; gap:15px; flex-wrap:wrap;">
    <div>
        <h1>Voucher & Promo</h1>
        <p>Kelola kode voucher dan potongan harga untuk pelanggan.</p>
    </div>

    <a href="{{ route('admin.vouchers.create') }}"
        style="background:#456B9A; color:white; padding:11px 18px; border-radius:8px; text-decoration:none; font-size:13px; font-weight:600;">
        + Tambah Voucher
    </a>
</div>

@if(session('success'))
<div style="background:#EAF7EF; color:#267344; padding:13px 16px; border-radius:8px; margin-bottom:18px; font-size:13px;">
    {{ session('success') }}
</div>
@endif

@if($errors->any())
<div style="background:#FDECEC; color:#B42318; padding:13px 16px; border-radius:8px; margin-bottom:18px; font-size:13px;">
    Terdapat kesalahan pada data yang dikirim.
</div>
@endif

@php
$totalVouchers = $vouchers->count();
$activeVouchers = $vouchers->filter(fn($voucher) => $voucher->isAvailable())->count();
$inactiveVouchers = $totalVouchers - $activeVouchers;
@endphp

<div style="display:grid; grid-template-columns:repeat(auto-fit, minmax(180px, 1fr)); gap:16px; margin-bottom:22px;">

    <div style="background:white; padding:20px; border:1px solid #E8EBF0; border-radius:12px;">
        <p style="font-size:12px; color:#858DA0; margin-bottom:8px;">Total Voucher</p>
        <h2 style="font-size:25px; color:#292D45;">{{ $totalVouchers }}</h2>
    </div>

    <div style="background:white; padding:20px; border:1px solid #E8EBF0; border-radius:12px;">
        <p style="font-size:12px; color:#858DA0; margin-bottom:8px;">Voucher Tersedia</p>
        <h2 style="font-size:25px; color:#267344;">{{ $activeVouchers }}</h2>
    </div>

    <div style="background:white; padding:20px; border:1px solid #E8EBF0; border-radius:12px;">
        <p style="font-size:12px; color:#858DA0; margin-bottom:8px;">Tidak Tersedia</p>
        <h2 style="font-size:25px; color:#B42318;">{{ $inactiveVouchers }}</h2>
    </div>

</div>

<div style="background:white; border:1px solid #E8EBF0; border-radius:12px; overflow:hidden;">

    <div style="padding:20px; border-bottom:1px solid #E8EBF0;">
        <h3 style="font-size:16px; color:#292D45; margin:0;">Daftar Voucher</h3>
        <p style="font-size:12px; color:#858DA0; margin-top:5px;">
            Seluruh voucher yang terdaftar di toko.
        </p>
    </div>

    <div style="overflow-x:auto;">
        <table style="width:100%; border-collapse:collapse; min-width:850px;">

            <thead>
                <tr style="background:#F6F7F9; text-align:left;">
                    <th style="padding:14px 18px; font-size:12px; color:#687086;">Voucher</th>
                    <th style="padding:14px 18px; font-size:12px; color:#687086;">Kode</th>
                    <th style="padding:14px 18px; font-size:12px; color:#687086;">Diskon</th>
                    <th style="padding:14px 18px; font-size:12px; color:#687086;">Periode</th>
                    <th style="padding:14px 18px; font-size:12px; color:#687086;">Penggunaan</th>
                    <th style="padding:14px 18px; font-size:12px; color:#687086;">Status</th>
                    <th style="padding:14px 18px; font-size:12px; color:#687086;">Aksi</th>
                </tr>
            </thead>

            <tbody>

                @forelse($vouchers as $voucher)

                <tr style="border-top:1px solid #EEF0F4;">

                    <td style="padding:15px 18px;">
                        <div style="font-size:13px; font-weight:600; color:#292D45;">
                            {{ $voucher->name }}
                        </div>
                        <div style="font-size:11px; color:#858DA0; margin-top:4px;">
                            {{ $voucher->description ?: 'Tidak ada deskripsi' }}
                        </div>
                    </td>

                    <td style="padding:15px 18px;">
                        <span style="background:#EAF1F8; color:#456B9A; padding:6px 9px; border-radius:6px; font-size:12px; font-weight:700;">
                            {{ $voucher->code }}
                        </span>
                    </td>

                    <td style="padding:15px 18px; font-size:12px; color:#292D45; font-weight:600;">
                        @if($voucher->discount_type === 'percentage')
                        {{ rtrim(rtrim(number_format((float) $voucher->discount_value, 2, ',', '.'), '0'), ',') }}%
                        @else
                        Rp{{ number_format((float) $voucher->discount_value, 0, ',', '.') }}
                        @endif
                    </td>

                    <td style="padding:15px 18px; font-size:11px; color:#687086;">
                        {{ $voucher->starts_at->format('d/m/Y') }}
                        <div style="margin-top:4px;">
                            s.d. {{ $voucher->ends_at->format('d/m/Y') }}
                        </div>
                    </td>

                    <td style="padding:15px 18px; font-size:12px; color:#292D45;">
                        {{ $voucher->usage_count }}
                        /
                        {{ $voucher->usage_limit ?? '∞' }}
                    </td>

                    <td style="padding:15px 18px;">
                        @if($voucher->isAvailable())
                        <span style="background:#EAF7EF; color:#267344; padding:6px 9px; border-radius:20px; font-size:11px; font-weight:600;">
                            Tersedia
                        </span>
                        @else
                        <span style="background:#FDECEC; color:#B42318; padding:6px 9px; border-radius:20px; font-size:11px; font-weight:600;">
                            Tidak Tersedia
                        </span>
                        @endif
                    </td>

                    <td style="padding:15px 18px;">
                        <div style="display:flex; gap:7px; align-items:center;">

                            <a href="{{ route('admin.vouchers.show', $voucher) }}"
                                style="color:#456B9A; text-decoration:none; font-size:12px; font-weight:600;">
                                Detail
                            </a>

                            <a href="{{ route('admin.vouchers.edit', $voucher) }}"
                                style="color:#B7791F; text-decoration:none; font-size:12px; font-weight:600;">
                                Edit
                            </a>

                            <form action="{{ route('admin.vouchers.destroy', $voucher) }}"
                                method="POST"
                                onsubmit="return confirm('Yakin ingin menghapus voucher ini?')">
                                @csrf
                                @method('DELETE')

                                <button type="submit"
                                    style="border:none; background:none; color:#C0392B; font-size:12px; font-weight:600; cursor:pointer;">
                                    Hapus
                                </button>
                            </form>

                        </div>
                    </td>

                </tr>

                @empty

                <tr>
                    <td colspan="7" style="padding:45px 20px; text-align:center;">
                        <div style="font-size:14px; font-weight:600; color:#292D45;">
                            Belum Ada Voucher
                        </div>
                        <p style="font-size:12px; color:#858DA0; margin-top:6px;">
                            Silakan tambahkan voucher pertama untuk toko kamu.
                        </p>
                    </td>
                </tr>

                @endforelse

            </tbody>
        </table>
    </div>

</div>

@endsection