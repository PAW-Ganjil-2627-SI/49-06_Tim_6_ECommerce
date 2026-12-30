@extends('layouts.admin')

@section('title', 'Tambah Pelanggan')
@section('breadcrumb', 'Tambah Pelanggan')

@section('content')

{{-- Heading --}}
<div class="page-heading">
    <h1>Tambah Pelanggan</h1>
    <p>Tambahkan akun pelanggan baru ke dalam sistem toko online.</p>
</div>

{{-- Form Tambah Pelanggan --}}
<div style="max-width:800px; background:white; border:1px solid #E8EBF0; border-radius:12px; overflow:hidden;">

    {{-- Header Form --}}
    <div style="padding:22px 25px; border-bottom:1px solid #E8EBF0;">
        <h3 style="font-size:16px; font-weight:600; color:#292D45;">
            Informasi Pelanggan
        </h3>

        <p style="font-size:13px; color:#858DA0; margin-top:5px;">
            Lengkapi informasi berikut untuk membuat akun pelanggan baru.
        </p>
    </div>

    <form action="{{ route('admin.customers.store') }}" method="POST">
        @csrf

        <div style="padding:25px;">

            {{-- Notifikasi Error --}}
            @if($errors->any())
                <div style="background:#FCEAEA; color:#C0392B; padding:13px 16px; border-radius:8px; margin-bottom:22px;">
                    <strong style="font-size:13px;">Periksa kembali data yang dimasukkan.</strong>
                    <ul style="margin:8px 0 0; padding-left:20px; font-size:12px;">
                        @foreach($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            {{-- Nama Lengkap --}}
            <div style="margin-bottom:22px;">
                <label for="name" style="display:block; font-size:13px; font-weight:600; color:#292D45; margin-bottom:9px;">
                    Nama Lengkap <span style="color:#DC3545;">*</span>
                </label>

                <input
                    type="text"
                    id="name"
                    name="name"
                    value="{{ old('name') }}"
                    placeholder="Masukkan nama lengkap pelanggan"
                    required
                    maxlength="255"
                    style="width:100%; box-sizing:border-box; padding:12px 14px; border:1px solid #DCE1E8; border-radius:8px; font-size:13px; outline:none;">

                @error('name')
                    <small style="display:block; color:#DC3545; margin-top:7px;">
                        {{ $message }}
                    </small>
                @enderror
            </div>

            {{-- Email --}}
            <div style="margin-bottom:22px;">
                <label for="email" style="display:block; font-size:13px; font-weight:600; color:#292D45; margin-bottom:9px;">
                    Alamat Email <span style="color:#DC3545;">*</span>
                </label>

                <input
                    type="email"
                    id="email"
                    name="email"
                    value="{{ old('email') }}"
                    placeholder="contoh@email.com"
                    required
                    maxlength="255"
                    style="width:100%; box-sizing:border-box; padding:12px 14px; border:1px solid #DCE1E8; border-radius:8px; font-size:13px; outline:none;">

                @error('email')
                    <small style="display:block; color:#DC3545; margin-top:7px;">
                        {{ $message }}
                    </small>
                @enderror
            </div>

            {{-- Jenis Kelamin --}}
            <div style="margin-bottom:22px;">
                <label for="jenis_kelamin" style="display:block; font-size:13px; font-weight:600; color:#292D45; margin-bottom:9px;">
                    Jenis Kelamin <span style="color:#DC3545;">*</span>
                </label>

                <select
                    id="jenis_kelamin"
                    name="jenis_kelamin"
                    required
                    style="width:100%; box-sizing:border-box; padding:12px 14px; border:1px solid #DCE1E8; border-radius:8px; font-size:13px; outline:none; background:white; color:#292D45;">

                    <option value="">-- Pilih Jenis Kelamin --</option>
                    <option value="Laki-laki" {{ old('jenis_kelamin') == 'Laki-laki' ? 'selected' : '' }}>Laki-laki</option>
                    <option value="Perempuan" {{ old('jenis_kelamin') == 'Perempuan' ? 'selected' : '' }}>Perempuan</option>

                </select>

                @error('jenis_kelamin')
                    <small style="display:block; color:#DC3545; margin-top:7px;">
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
                    style="width:100%; box-sizing:border-box; padding:12px 14px; border:1px solid #DCE1E8; border-radius:8px; font-size:13px; outline:none; background:white; color:#292D45;">

                    <option value="">-- Pilih Admin Verifikator --</option>

                    @foreach($admins as $admin)
                        <option value="{{ $admin->id }}" {{ old('user_id') == $admin->id ? 'selected' : '' }}>
                            {{ $admin->name }}
                        </option>
                    @endforeach

                </select>

                @error('user_id')
                    <small style="display:block; color:#DC3545; margin-top:7px;">
                        {{ $message }}
                    </small>
                @enderror

                <small style="display:block; color:#858DA0; margin-top:8px; font-size:12px;">
                    Pilih admin yang bertanggung jawab memverifikasi pelanggan.
                </small>
            </div>

            {{-- Password --}}
            <div style="margin-bottom:22px;">
                <label for="password" style="display:block; font-size:13px; font-weight:600; color:#292D45; margin-bottom:9px;">
                    Password <span style="color:#DC3545;">*</span>
                </label>

                <input
                    type="password"
                    id="password"
                    name="password"
                    placeholder="Minimal 8 karakter"
                    required
                    minlength="8"
                    autocomplete="new-password"
                    style="width:100%; box-sizing:border-box; padding:12px 14px; border:1px solid #DCE1E8; border-radius:8px; font-size:13px; outline:none;">

                @error('password')
                    <small style="display:block; color:#DC3545; margin-top:7px;">
                        {{ $message }}
                    </small>
                @enderror
            </div>

            {{-- Konfirmasi Password --}}
            <div style="margin-bottom:22px;">
                <label for="password_confirmation" style="display:block; font-size:13px; font-weight:600; color:#292D45; margin-bottom:9px;">
                    Konfirmasi Password <span style="color:#DC3545;">*</span>
                </label>

                <input
                    type="password"
                    id="password_confirmation"
                    name="password_confirmation"
                    placeholder="Masukkan kembali password"
                    required
                    minlength="8"
                    autocomplete="new-password"
                    style="width:100%; box-sizing:border-box; padding:12px 14px; border:1px solid #DCE1E8; border-radius:8px; font-size:13px; outline:none;">

                @error('password_confirmation')
                    <small style="display:block; color:#DC3545; margin-top:7px;">
                        {{ $message }}
                    </small>
                @enderror
            </div>

            {{-- Role --}}
            <div style="margin-bottom:10px;">
                <label style="display:block; font-size:13px; font-weight:600; color:#292D45; margin-bottom:9px;">
                    Role Akun
                </label>

                <div style="display:flex; align-items:center; gap:9px; padding:12px 14px; background:#EAF1F8; border:1px solid #DCE7F3; border-radius:8px;">
                    <span style="font-size:13px; font-weight:600; color:#365A87;">
                        Pelanggan
                    </span>
                </div>

                <small style="display:block; color:#858DA0; margin-top:8px; font-size:12px;">
                    Role akun otomatis diatur sebagai pelanggan.
                </small>
            </div>

        </div>

        {{-- Footer Form --}}
        <div style="display:flex; justify-content:flex-end; gap:10px; padding:18px 25px; background:#FAFBFC; border-top:1px solid #E8EBF0;">

            <a href="{{ route('admin.customers.index') }}"
                style="display:inline-block; padding:11px 18px; background:#F0F2F5; color:#687386; border-radius:8px; text-decoration:none; font-size:13px; font-weight:600;">
                Batal
            </a>

            <button type="submit"
                style="padding:11px 20px; background:#292D45; color:white; border:none; border-radius:8px; font-size:13px; font-weight:600; cursor:pointer;">
                Simpan Pelanggan
            </button>

        </div>

    </form>
</div>

@endsection