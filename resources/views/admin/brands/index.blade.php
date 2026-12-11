@extends('layouts.admin')

@section('title', 'Manajemen Merek')
@section('breadcrumb', 'Manajemen Merek')

@section('content')

<div class="page-heading">
    <h1>Manajemen Merek</h1>
    <p>Kelola merek yang digunakan pada produk toko online.</p>
</div>

@if(session('success'))
<div style="background:#EAF1F8;color:#315D8A;padding:13px 16px;border-radius:8px;margin-bottom:20px;">
    {{ session('success') }}
</div>
@endif

<div style="background:white;padding:22px;border-radius:12px;border:1px solid #E8EBF0;">

    <div style="display:flex;justify-content:space-between;align-items:center;margin-bottom:22px;gap:12px;flex-wrap:wrap;">
        <div>
            <h3 style="font-size:17px;margin-bottom:5px;">Daftar Merek</h3>
            <p style="font-size:13px;color:#858DA0;">Total {{ $brands->count() }} merek terdaftar</p>
        </div>

        <a href="{{ route('admin.brands.create') }}"
            style="background:#456B9A;color:white;padding:11px 17px;border-radius:8px;text-decoration:none;font-size:13px;">
            + Tambah Merek
        </a>
    </div>

    <div style="overflow-x:auto;">
        <table style="width:100%;border-collapse:collapse;text-align:left;">
            <thead>
                <tr style="background:#F6F7F9;color:#667085;font-size:12px;">
                    <th style="padding:14px;">No.</th>
                    <th style="padding:14px;">Nama Merek</th>
                    <th style="padding:14px;">Deskripsi</th>
                    <th style="padding:14px;">Jumlah Produk</th>
                    <th style="padding:14px;">Aksi</th>
                </tr>
            </thead>

            <tbody>
                @forelse($brands as $brand)
                <tr style="border-bottom:1px solid #E8EBF0;font-size:13px;">
                    <td style="padding:15px;">{{ $loop->iteration }}</td>
                    <td style="padding:15px;font-weight:600;">{{ $brand->name }}</td>
                    <td style="padding:15px;color:#858DA0;">
                        {{ $brand->description ?: '-' }}
                    </td>
                    <td style="padding:15px;">{{ $brand->products_count }} produk</td>
                    <td style="padding:15px;white-space:nowrap;">
                        <a href="{{ route('admin.brands.edit', $brand->id) }}"
                            style="color:#456B9A;text-decoration:none;margin-right:10px;">
                            Edit
                        </a>

                        <form action="{{ route('admin.brands.destroy', $brand->id) }}"
                            method="POST" style="display:inline;"
                            onsubmit="return confirm('Yakin ingin menghapus merek ini?')">
                            @csrf
                            @method('DELETE')

                            <button type="submit"
                                style="border:0;background:none;color:#D04444;cursor:pointer;font-size:13px;">
                                Hapus
                            </button>
                        </form>
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="5" style="padding:35px;text-align:center;color:#858DA0;">
                        Belum ada merek yang ditambahkan.
                    </td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>

@endsection