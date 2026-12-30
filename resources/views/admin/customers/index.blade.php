@extends('layouts.admin')

@section('title', 'Data Pelanggan')
@section('breadcrumb', 'Data Pelanggan')

@section('content')

{{-- Heading --}}
<div class="page-heading" style="display:flex; justify-content:space-between; align-items:center; gap:15px; flex-wrap:wrap;">
    <div>
        <h1>Data Pelanggan</h1>
        <p>Kelola dan lihat informasi seluruh pelanggan yang terdaftar.</p>
    </div>

    <a href="{{ route('admin.customers.create') }}"
        style="display:inline-flex; align-items:center; gap:8px; padding:11px 18px; background:#292D45; color:white; border-radius:8px; text-decoration:none; font-size:13px; font-weight:600;">
        <span style="font-size:17px;">+</span>
        Tambah Pelanggan
    </a>
</div>

{{-- Ringkasan pelanggan --}}
<div style="background:white; padding:22px 25px; border:1px solid #E8EBF0; border-radius:12px; margin-bottom:25px;">
    <div style="font-size:13px; color:#858DA0; margin-bottom:8px;">
        Total Pelanggan Terdaftar
    </div>

    <div style="font-size:28px; font-weight:700; color:#292D45;">
        {{ $customers->total() }}
    </div>
</div>

{{-- Notifikasi sukses --}}
@if(session('success'))
<div style="background:#EAF1F8; color:#365A87; padding:13px 16px; border-radius:8px; margin-bottom:20px;">
    {{ session('success') }}
</div>
@endif

{{-- Notifikasi error --}}
@if($errors->any())
<div style="background:#FCEAEA; color:#C0392B; padding:13px 16px; border-radius:8px; margin-bottom:20px;">
    <ul style="margin:0; padding-left:20px;">
        @foreach($errors->all() as $error)
            <li>{{ $error }}</li>
        @endforeach
    </ul>
</div>
@endif

{{-- Tabel pelanggan --}}
<div style="background:white; border:1px solid #E8EBF0; border-radius:12px; overflow:hidden;">

    <div style="padding:20px 22px; border-bottom:1px solid #E8EBF0;">
        <h3 style="font-size:16px; font-weight:600; color:#292D45;">
            Daftar Pelanggan
        </h3>

        <p style="font-size:13px; color:#858DA0; margin-top:5px;">
            Informasi akun pelanggan yang telah melakukan registrasi.
        </p>
    </div>

    <div style="overflow-x:auto;">
        <table style="width:100%; border-collapse:collapse; min-width:950px;">

            <thead>
                <tr style="background:#F6F7F9; text-align:left;">
                    <th style="padding:14px 18px; font-size:12px; color:#687386;">No.</th>
                    <th style="padding:14px 18px; font-size:12px; color:#687386;">Nama Pelanggan</th>
                    <th style="padding:14px 18px; font-size:12px; color:#687386;">Email</th>
                    <th style="padding:14px 18px; font-size:12px; color:#687386;">Jenis Kelamin</th>
                    <th style="padding:14px 18px; font-size:12px; color:#687386;">Jumlah Alamat</th>
                    <th style="padding:14px 18px; font-size:12px; color:#687386;">Tanggal Bergabung</th>
                    <th style="padding:14px 18px; font-size:12px; color:#687386;">Aksi</th>
                </tr>
            </thead>

            <tbody>
                @forelse($customers as $customer)
                <tr style="border-top:1px solid #E8EBF0;">

                    {{-- Nomor --}}
                    <td style="padding:15px 18px; font-size:13px; color:#687386;">
                        {{ $customers->firstItem() + $loop->index }}
                    </td>

                    {{-- Nama --}}
                    <td style="padding:15px 18px; font-size:13px; font-weight:600; color:#292D45;">
                        {{ $customer->name }}
                    </td>

                    {{-- Email --}}
                    <td style="padding:15px 18px; font-size:13px; color:#687386;">
                        {{ $customer->email }}
                    </td>

                    {{-- Jenis Kelamin --}}
                    <td style="padding:15px 18px;">
                        @if($customer->jenis_kelamin === 'Laki-laki')
                            <span style="display:inline-block; padding:5px 10px; background:#EAF1F8; color:#365A87; border-radius:5px; font-size:11px; font-weight:600;">
                                Laki-laki
                            </span>
                        @elseif($customer->jenis_kelamin === 'Perempuan')
                            <span style="display:inline-block; padding:5px 10px; background:#FCEAF2; color:#B04475; border-radius:5px; font-size:11px; font-weight:600;">
                                Perempuan
                            </span>
                        @else
                            <span style="font-size:12px; color:#858DA0;">
                                -
                            </span>
                        @endif
                    </td>

                    {{-- Jumlah alamat --}}
                    <td style="padding:15px 18px; font-size:13px; color:#687386;">
                        {{ $customer->addresses_count }} alamat
                    </td>

                    {{-- Tanggal bergabung --}}
                    <td style="padding:15px 18px; font-size:13px; color:#687386;">
                        {{ $customer->created_at?->format('d M Y') ?? '-' }}
                    </td>

                    {{-- Aksi --}}
                    <td style="padding:15px 18px;">
                        <div style="display:flex; align-items:center; gap:7px;">

                            {{-- Detail --}}
                            <a href="{{ route('admin.customers.show', $customer->id) }}"
                                style="display:inline-block; padding:8px 13px; background:#EAF1F8; color:#365A87; border-radius:6px; text-decoration:none; font-size:12px; font-weight:600;">
                                Detail
                            </a>

                            {{-- Edit --}}
                            <a href="{{ route('admin.customers.edit', $customer->id) }}"
                                style="display:inline-block; padding:8px 13px; background:#E8F5EC; color:#287A45; border-radius:6px; text-decoration:none; font-size:12px; font-weight:600;">
                                Edit
                            </a>

                            {{-- Hapus --}}
                            <form action="{{ route('admin.customers.destroy', $customer->id) }}"
                                method="POST"
                                onsubmit="return confirm('Apakah kamu yakin ingin menghapus pelanggan ini? Data pelanggan yang dihapus tidak dapat dikembalikan.');">

                                @csrf
                                @method('DELETE')

                                <button type="submit"
                                    style="padding:8px 13px; background:#FCEAEA; color:#C0392B; border:none; border-radius:6px; font-size:12px; font-weight:600; cursor:pointer;">
                                    Hapus
                                </button>
                            </form>

                        </div>
                    </td>
                </tr>

                @empty
                <tr>
                    <td colspan="7" style="padding:35px 18px; text-align:center; color:#858DA0; font-size:13px;">
                        Belum ada pelanggan yang terdaftar.
                    </td>
                </tr>
                @endforelse
            </tbody>

        </table>
    </div>

    {{-- Pagination --}}
    @if($customers->hasPages())
    <div style="padding:18px 22px; border-top:1px solid #E8EBF0;">
        {{ $customers->links() }}
    </div>
    @endif

</div>

@endsection