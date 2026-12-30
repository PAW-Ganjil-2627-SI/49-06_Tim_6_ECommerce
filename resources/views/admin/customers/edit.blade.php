@extends('layouts.admin')

@section('title', 'Edit Pelanggan')
@section('breadcrumb', 'Edit Pelanggan')

@section('content')

<div style="max-width:850px; margin:0 auto;">

    {{-- Heading --}}
    <div class="page-heading" style="margin-bottom:25px;">
        <h1>Edit Pelanggan</h1>
        <p>Perbarui informasi akun pelanggan yang terdaftar.</p>
    </div>

    {{-- Notifikasi Error --}}
    @if ($errors->any())
    <div style="background:#FCEAEA; color:#C0392B; padding:15px 18px; border-radius:9px; margin-bottom:20px; border:1px solid #F5D0D0;">
        <strong style="font-size:13px;">Terjadi kesalahan:</strong>

        <ul style="margin:8px 0 0 18px; font-size:13px;">
            @foreach ($errors->all() as $error)
                <li>{{ $error }}</li>
            @endforeach
        </ul>
    </div>
    @endif

    {{-- Form Edit Pelanggan --}}
    <div style="background:white; border:1px solid #E8EBF0; border-radius:12px; overflow:hidden;">

        {{-- Header Form --}}
        <div style="padding:20px 25px; border-bottom:1px solid #E8EBF0;">
            <h3 style="font-size:16px; font-weight:600; color:#292D45; margin:0;">
                Informasi Akun Pelanggan
            </h3>

            <p style="font-size:13px; color:#858DA0; margin-top:6px;">
                Ubah data pelanggan sesuai informasi terbaru.
            </p>
        </div>

        <form action="{{ route('admin.customers.update', $customer->id) }}"
            method="POST"
            style="padding:25px;">

            @csrf
            @method('PUT')

            {{-- Nama Pelanggan --}}
            <div style="margin-bottom:22px;">
                <label for="name" style="display:block; font-size:13px; font-weight:600; color:#292D45; margin-bottom:9px;">
                    Nama Pelanggan <span style="color:#C0392B;">*</span>
                </label>

                <input
                    type="text"
                    id="name"
                    name="name"
                    value="{{ old('name', $customer->name) }}"
                    placeholder="Masukkan nama pelanggan"
                    maxlength="255"
                    required
                    style="width:100%; box-sizing:border-box; padding:12px 14px; border:1px solid #D8DFE9; border-radius:8px; font-size:13px; color:#292D45; outline:none;">

                @error('name')
                    <small style="display:block; color:#C0392B; margin-top:7px;">
                        {{ $message }}
                    </small>
                @enderror
            </div>

            {{-- Email --}}
            <div style="margin-bottom:22px;">
                <label for="email" style="display:block; font-size:13px; font-weight:600; color:#292D45; margin-bottom:9px;">
                    Email <span style="color:#C0392B;">*</span>
                </label>

                <input
                    type="email"
                    id="email"
                    name="email"
                    value="{{ old('email', $customer->email) }}"
                    placeholder="Masukkan email pelanggan"
                    maxlength="255"
                    required
                    style="width:100%; box-sizing:border-box; padding:12px 14px; border:1px solid #D8DFE9; border-radius:8px; font-size:13px; color:#292D45; outline:none;">

                @error('email')
                    <small style="display:block; color:#C0392B; margin-top:7px;">
                        {{ $message }}
                    </small>
                @enderror
            </div>

            {{-- Admin Verifikator --}}
            <div style="margin-bottom:22px;">
                <label for="user_id" style="display:block; font-size:13px; font-weight:600; color:#292D45; margin-bottom:9px;">
                    Admin Verifikator
                </label>

                <select
                    id="user_id"
                    name="user_id"
                    style="width:100%; box-sizing:border-box; padding:12px 14px; border:1px solid #D8DFE9; border-radius:8px; font-size:13px; color:#292D45; outline:none; background:white;">

                    <option value="">-- Tidak Ada Admin Verifikator --</option>

                    @foreach($admins as $admin)
                        <option value="{{ $admin->id }}"
                            {{ old('user_id', $customer->user_id) == $admin->id ? 'selected' : '' }}>
                            {{ $admin->name }}
                        </option>
                    @endforeach

                </select>

                @error('user_id')
                    <small style="display:block; color:#C0392B; margin-top:7px;">
                        {{ $message }}
                    </small>
                @enderror

                <small style="display:block; color:#858DA0; font-size:12px; margin-top:8px;">
                    Pilih atau ubah admin yang bertanggung jawab memverifikasi pelanggan.
                </small>
            </div>

            {{-- Password Baru --}}
            <div style="margin-bottom:22px;">
                <label for="password" style="display:block; font-size:13px; font-weight:600; color:#292D45; margin-bottom:9px;">
                    Password Baru
                </label>

                <input
                    type="password"
                    id="password"
                    name="password"
                    placeholder="Masukkan password baru"
                    minlength="8"
                    autocomplete="new-password"
                    style="width:100%; box-sizing:border-box; padding:12px 14px; border:1px solid #D8DFE9; border-radius:8px; font-size:13px; color:#292D45; outline:none;">

                @error('password')
                    <small style="display:block; color:#C0392B; margin-top:7px;">
                        {{ $message }}
                    </small>
                @enderror

                <small style="display:block; color:#858DA0; font-size:12px; margin-top:8px;">
                    Kosongkan jika tidak ingin mengubah password. Password baru minimal 8 karakter.
                </small>
            </div>

            {{-- Konfirmasi Password --}}
            <div style="margin-bottom:25px;">
                <label for="password_confirmation" style="display:block; font-size:13px; font-weight:600; color:#292D45; margin-bottom:9px;">
                    Konfirmasi Password Baru
                </label>

                <input
                    type="password"
                    id="password_confirmation"
                    name="password_confirmation"
                    placeholder="Ulangi password baru"
                    minlength="8"
                    autocomplete="new-password"
                    style="width:100%; box-sizing:border-box; padding:12px 14px; border:1px solid #D8DFE9; border-radius:8px; font-size:13px; color:#292D45; outline:none;">
            </div>

            {{-- Informasi --}}
            <div style="background:#EAF1F8; padding:13px 16px; border-radius:8px; margin-bottom:25px;">
                <p style="font-size:12px; color:#365A87; margin:0; line-height:1.6;">
                    <strong>Informasi:</strong> Perubahan data akan langsung disimpan ke akun pelanggan setelah tombol Simpan Perubahan diklik.
                </p>
            </div>

            {{-- Tombol --}}
            <div style="display:flex; justify-content:flex-end; align-items:center; gap:10px; border-top:1px solid #E8EBF0; padding-top:22px;">

                <a href="{{ route('admin.customers.index') }}"
                    style="display:inline-block; padding:11px 18px; background:#F0F2F6; color:#687386; border-radius:8px; text-decoration:none; font-size:13px; font-weight:600;">
                    Batal
                </a>

                <button
                    type="submit"
                    style="padding:11px 18px; background:#292D45; color:white; border:none; border-radius:8px; font-size:13px; font-weight:600; cursor:pointer;">
                    Simpan Perubahan
                </button>

            </div>

        </form>
    </div>

</div>

@endsection