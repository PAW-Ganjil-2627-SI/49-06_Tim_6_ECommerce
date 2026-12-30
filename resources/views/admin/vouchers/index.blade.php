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

{{-- Tantangan C: Ringkasan jumlah voucher per brand (termasuk 0) --}}
<div style="background:white; border:1px solid #E8EBF0; border-radius:12px; padding:14px 18px; margin-bottom:18px; display:flex; gap:8px; flex-wrap:wrap; align-items:center;">
    <span style="font-size:12px; font-weight:600; color:#687086; margin-right:4px;">Jumlah Voucher per Brand:</span>
    @foreach($brandCounts ?? collect() as $brand)
        <span style="background:#F6F7F9; color:#292D45; padding:6px 10px; border-radius:8px; font-size:12px;">
            {{ $brand->name }}: <strong>{{ $brand->vouchers_count }}</strong>
        </span>
    @endforeach
</div>

<div style="background:white; border:1px solid #E8EBF0; border-radius:12px; overflow:hidden;">

    <div style="padding:20px; border-bottom:1px solid #E8EBF0; display:flex; justify-content:space-between; align-items:center; gap:12px; flex-wrap:wrap;">
        <div>
            <h3 style="font-size:16px; color:#292D45; margin:0;">Daftar Voucher</h3>
            <p style="font-size:12px; color:#858DA0; margin-top:5px;">
                Seluruh voucher yang terdaftar di toko.
            </p>
        </div>

        {{-- Mode cepat latihan A / B / C --}}
        <div style="display:flex; gap:6px; flex-wrap:wrap;">
            @foreach(['a' => 'Mode A (Null Atas)', 'b' => 'Mode B (Filter)', 'c' => 'Mode C (Hitung)'] as $m => $label)
                <a href="{{ route('admin.vouchers.index', ['mode' => $m, 'brand_id' => $brandId ?? null]) }}"
                    style="padding:6px 10px; border-radius:7px; font-size:12px; text-decoration:none; font-weight:600; {{ ($mode ?? 'a') === $m ? 'background:#456B9A; color:#fff;' : 'background:#F6F7F9; color:#687086;' }}">
                    {{ $label }}
                </a>
            @endforeach
        </div>
    </div>

    {{-- Tantangan B: Filter dropdown + reset --}}
    <form method="GET" action="{{ route('admin.vouchers.index') }}"
        style="display:flex; gap:10px; align-items:center; flex-wrap:wrap; padding:14px 20px; border-bottom:1px solid #E8EBF0; background:#FAFBFC;">
        <input type="hidden" name="mode" value="{{ $mode ?? 'b' }}">

        <select name="brand_id" style="padding:8px 12px; border:1px solid #D5DAE2; border-radius:8px; font-size:13px; background:white;">
            <option value="">Semua Brand</option>
            @foreach($brands ?? collect() as $brand)
                <option value="{{ $brand->id }}" {{ (string) ($brandId ?? '') === (string) $brand->id ? 'selected' : '' }}>
                    {{ $brand->name }}
                </option>
            @endforeach
        </select>

        <button type="submit" style="background:#456B9A; color:#fff; border:none; padding:8px 14px; border-radius:8px; font-size:13px; font-weight:600; cursor:pointer;">
            Saring
        </button>

        <a href="{{ route('admin.vouchers.index', ['mode' => $mode ?? 'b']) }}" style="font-size:13px; color:#687086; text-decoration:none;">
            Tampilkan semua
        </a>
    </form>

    <div style="overflow-x:auto;">
        <table style="width:100%; border-collapse:collapse; min-width:940px;">

            <thead>
                <tr style="background:#F6F7F9; text-align:left;">
                    <th style="padding:14px 18px; font-size:12px; color:#687086;">Voucher</th>
                    <th style="padding:14px 18px; font-size:12px; color:#687086;">Kode</th>
                    <th style="padding:14px 18px; font-size:12px; color:#687086;">Brand</th>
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

                    {{-- Tantangan A: Tampilkan brand + fallback kosong --}}
                    <td style="padding:15px 18px; font-size:12px; color:#292D45;">
                        {{ $voucher->brand?->name ?? 'Belum ditentukan' }}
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
                    <td colspan="8" style="padding:45px 20px; text-align:center;">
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