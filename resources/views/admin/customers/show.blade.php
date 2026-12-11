@extends('layouts.admin')

@section('title', 'Detail Pelanggan')
@section('breadcrumb', 'Detail Pelanggan')

@section('content')
<div class="page-heading" style="display:flex; justify-content:space-between; align-items:center; gap:15px; flex-wrap:wrap;">
    <div>
        <h1>Detail Pelanggan</h1>
        <p>Informasi akun dan alamat pengiriman pelanggan.</p>
    </div>

    <a href="{{ route('admin.customers.index') }}"
        style="padding:10px 16px; background:#EAF1F8; color:#365A87; border-radius:7px; text-decoration:none; font-size:13px; font-weight:600;">
        Kembali
    </a>
</div>

{{-- Informasi akun --}}
<div style="background:white; border:1px solid #E8EBF0; border-radius:12px; padding:24px; margin-bottom:25px;">
    <h3 style="font-size:16px; color:#292D45; margin-bottom:20px;">
        Informasi Akun
    </h3>

    <div style="display:grid; grid-template-columns:repeat(auto-fit, minmax(220px, 1fr)); gap:20px;">
        <div>
            <div style="font-size:12px; color:#858DA0; margin-bottom:7px;">Nama Pelanggan</div>
            <div style="font-size:14px; font-weight:600; color:#292D45;">
                {{ $customer->name }}
            </div>
        </div>

        <div>
            <div style="font-size:12px; color:#858DA0; margin-bottom:7px;">Email</div>
            <div style="font-size:14px; font-weight:600; color:#292D45;">
                {{ $customer->email }}
            </div>
        </div>

        <div>
            <div style="font-size:12px; color:#858DA0; margin-bottom:7px;">Tanggal Bergabung</div>
            <div style="font-size:14px; font-weight:600; color:#292D45;">
                {{ $customer->created_at->format('d M Y') }}
            </div>
        </div>
    </div>
</div>

{{-- Daftar alamat --}}
<div style="background:white; border:1px solid #E8EBF0; border-radius:12px; padding:24px;">
    <div style="margin-bottom:20px;">
        <h3 style="font-size:16px; color:#292D45;">
            Alamat Pengiriman
        </h3>
        <p style="font-size:13px; color:#858DA0; margin-top:5px;">
            Daftar alamat yang tersimpan pada akun pelanggan.
        </p>
    </div>

    @forelse($customer->addresses as $address)
    <div style="padding:18px; border:1px solid #E8EBF0; border-radius:9px; margin-bottom:15px;">
        <div style="display:flex; justify-content:space-between; align-items:center; gap:10px; flex-wrap:wrap; margin-bottom:12px;">
            <strong style="font-size:14px; color:#292D45;">
                {{ $address->label }}
            </strong>

            @if($address->is_default)
            <span style="padding:5px 9px; background:#EAF1F8; color:#365A87; border-radius:5px; font-size:11px; font-weight:600;">
                Alamat Utama
            </span>
            @endif
        </div>

        <div style="font-size:13px; color:#292D45; font-weight:600; margin-bottom:5px;">
            {{ $address->recipient_name }}
        </div>

        <div style="font-size:13px; color:#687386; margin-bottom:10px;">
            {{ $address->phone }}
        </div>

        <div style="font-size:13px; color:#687386; line-height:1.7;">
            {{ $address->address }}<br>
            {{ $address->district }}, {{ $address->city }}<br>
            {{ $address->province }} {{ $address->postal_code }}
        </div>
    </div>
    @empty
    <div style="padding:30px 15px; text-align:center; color:#858DA0; font-size:13px; background:#F6F7F9; border-radius:8px;">
        Pelanggan ini belum memiliki alamat pengiriman.
    </div>
    @endforelse
</div>
@endsection