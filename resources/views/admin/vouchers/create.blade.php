@extends('layouts.admin')

@section('title', 'Tambah Voucher')
@section('breadcrumb', 'Tambah Voucher')

@section('content')

<div class="page-heading">
    <h1>Tambah Voucher</h1>
    <p>Buat kode promo baru untuk memberikan potongan harga kepada pelanggan.</p>
</div>

<form action="{{ route('admin.vouchers.store') }}" method="POST">
    @csrf

    <div style="display:grid; grid-template-columns:minmax(0, 2fr) minmax(260px, 1fr); gap:20px; align-items:start;">

        {{-- INFORMASI VOUCHER --}}
        <div style="background:white; border:1px solid #E8EBF0; border-radius:12px; padding:24px;">

            <h3 style="font-size:16px; color:#292D45; margin-bottom:20px;">
                Informasi Voucher
            </h3>

            <div style="margin-bottom:18px;">
                <label style="display:block; font-size:13px; font-weight:600; margin-bottom:8px;">
                    Nama Voucher <span style="color:#C0392B;">*</span>
                </label>

                <input type="text" name="name" value="{{ old('name') }}"
                    placeholder="Contoh: Promo Awal Bulan"
                    required
                    style="width:100%; padding:11px 13px; border:1px solid #DCE1E8; border-radius:8px; font-family:inherit; font-size:13px;">

                @error('name')
                <small style="color:#C0392B;">{{ $message }}</small>
                @enderror
            </div>

            <div style="margin-bottom:18px;">
                <label style="display:block; font-size:13px; font-weight:600; margin-bottom:8px;">
                    Kode Voucher <span style="color:#C0392B;">*</span>
                </label>

                <input type="text" name="code" value="{{ old('code') }}"
                    placeholder="Contoh: HEMAT10"
                    maxlength="50"
                    required
                    style="width:100%; padding:11px 13px; border:1px solid #DCE1E8; border-radius:8px; font-family:inherit; font-size:13px; text-transform:uppercase;">

                @error('code')
                <small style="color:#C0392B;">{{ $message }}</small>
                @enderror

                <small style="display:block; color:#858DA0; margin-top:6px; font-size:11px;">
                    Gunakan huruf, angka, tanda hubung, atau garis bawah.
                </small>
            </div>

            <div style="margin-bottom:18px;">
                <label for="brand_id" style="display:block; font-size:13px; font-weight:600; margin-bottom:8px;">
                    Brand (Opsional)
                </label>

                <select id="brand_id" name="brand_id"
                    style="width:100%; padding:11px 13px; border:1px solid #DCE1E8; border-radius:8px; font-family:inherit; font-size:13px; background:white;">
                    <option value="">-- Belum ditentukan --</option>
                    @foreach(($brands ?? collect()) as $brand)
    <option value="{{ data_get($brand, 'id') }}"
        {{ (string) old('brand_id') === (string) data_get($brand, 'id') ? 'selected' : '' }}>
        {{ data_get($brand, 'name') }}
    </option>
@endforeach
                
                </select>

                @error('brand_id')
                <small style="color:#C0392B;">{{ $message }}</small>
                @enderror
            </div>

            <div style="margin-bottom:18px;">
                <label style="display:block; font-size:13px; font-weight:600; margin-bottom:8px;">
                    Deskripsi
                </label>

                <textarea name="description" rows="3"
                    placeholder="Jelaskan informasi singkat mengenai voucher..."
                    style="width:100%; padding:11px 13px; border:1px solid #DCE1E8; border-radius:8px; font-family:inherit; font-size:13px; resize:vertical;">{{ old('description') }}</textarea>

                @error('description')
                <small style="color:#C0392B;">{{ $message }}</small>
                @enderror
            </div>

            <hr style="border:none; border-top:1px solid #EEF0F4; margin:24px 0;">

            <h3 style="font-size:16px; color:#292D45; margin-bottom:20px;">
                Pengaturan Diskon
            </h3>

            <div style="display:grid; grid-template-columns:repeat(auto-fit, minmax(200px, 1fr)); gap:16px;">

                <div>
                    <label style="display:block; font-size:13px; font-weight:600; margin-bottom:8px;">
                        Jenis Diskon <span style="color:#C0392B;">*</span>
                    </label>

                    <select name="discount_type" id="discountType" required
                        style="width:100%; padding:11px 13px; border:1px solid #DCE1E8; border-radius:8px; font-family:inherit; font-size:13px; background:white;">

                        <option value="percentage" {{ old('discount_type', 'percentage') === 'percentage' ? 'selected' : '' }}>
                            Persentase (%)
                        </option>

                        <option value="fixed" {{ old('discount_type') === 'fixed' ? 'selected' : '' }}>
                            Nominal (Rp)
                        </option>
                    </select>

                    @error('discount_type')
                    <small style="color:#C0392B;">{{ $message }}</small>
                    @enderror
                </div>

                <div>
                    <label style="display:block; font-size:13px; font-weight:600; margin-bottom:8px;">
                        Nilai Diskon <span style="color:#C0392B;">*</span>
                    </label>

                    <input type="number" name="discount_value" value="{{ old('discount_value') }}"
                        placeholder="Contoh: 10"
                        min="0.01" step="0.01" required
                        style="width:100%; padding:11px 13px; border:1px solid #DCE1E8; border-radius:8px; font-family:inherit; font-size:13px;">

                    @error('discount_value')
                    <small style="color:#C0392B;">{{ $message }}</small>
                    @enderror
                </div>

                <div>
                    <label style="display:block; font-size:13px; font-weight:600; margin-bottom:8px;">
                        Minimal Pembelian (Rp) <span style="color:#C0392B;">*</span>
                    </label>

                    <input type="number" name="min_purchase" value="{{ old('min_purchase', 0) }}"
                        min="0" step="0.01" required
                        style="width:100%; padding:11px 13px; border:1px solid #DCE1E8; border-radius:8px; font-family:inherit; font-size:13px;">

                    @error('min_purchase')
                    <small style="color:#C0392B;">{{ $message }}</small>
                    @enderror
                </div>

                <div id="maxDiscountField">
                    <label style="display:block; font-size:13px; font-weight:600; margin-bottom:8px;">
                        Maksimal Diskon (Rp) <span style="color:#C0392B;">*</span>
                    </label>

                    <input type="number" name="max_discount" value="{{ old('max_discount') }}"
                        min="0.01" step="0.01"
                        style="width:100%; padding:11px 13px; border:1px solid #DCE1E8; border-radius:8px; font-family:inherit; font-size:13px;">

                    @error('max_discount')
                    <small style="color:#C0392B;">{{ $message }}</small>
                    @enderror
                </div>

            </div>

            <hr style="border:none; border-top:1px solid #EEF0F4; margin:24px 0;">

            <h3 style="font-size:16px; color:#292D45; margin-bottom:20px;">
                Periode & Batas Penggunaan
            </h3>

            <div style="display:grid; grid-template-columns:repeat(auto-fit, minmax(200px, 1fr)); gap:16px;">

                <div>
                    <label style="display:block; font-size:13px; font-weight:600; margin-bottom:8px;">
                        Mulai Berlaku <span style="color:#C0392B;">*</span>
                    </label>

                    <input type="datetime-local" name="starts_at"
                        value="{{ old('starts_at') }}"
                        required
                        style="width:100%; padding:11px 10px; border:1px solid #DCE1E8; border-radius:8px; font-family:inherit; font-size:12px;">

                    @error('starts_at')
                    <small style="color:#C0392B;">{{ $message }}</small>
                    @enderror
                </div>

                <div>
                    <label style="display:block; font-size:13px; font-weight:600; margin-bottom:8px;">
                        Berakhir <span style="color:#C0392B;">*</span>
                    </label>

                    <input type="datetime-local" name="ends_at"
                        value="{{ old('ends_at') }}"
                        required
                        style="width:100%; padding:11px 10px; border:1px solid #DCE1E8; border-radius:8px; font-family:inherit; font-size:12px;">

                    @error('ends_at')
                    <small style="color:#C0392B;">{{ $message }}</small>
                    @enderror
                </div>

                <div>
                    <label style="display:block; font-size:13px; font-weight:600; margin-bottom:8px;">
                        Batas Penggunaan
                    </label>

                    <input type="number" name="usage_limit"
                        value="{{ old('usage_limit') }}"
                        min="1"
                        placeholder="Kosongkan jika tidak terbatas"
                        style="width:100%; padding:11px 13px; border:1px solid #DCE1E8; border-radius:8px; font-family:inherit; font-size:13px;">

                    @error('usage_limit')
                    <small style="color:#C0392B;">{{ $message }}</small>
                    @enderror
                </div>

            </div>

        </div>

        {{-- STATUS VOUCHER --}}
        <div style="background:white; border:1px solid #E8EBF0; border-radius:12px; padding:22px;">

            <h3 style="font-size:15px; color:#292D45; margin-bottom:17px;">
                Status Voucher
            </h3>

            <label style="display:flex; align-items:flex-start; gap:10px; cursor:pointer;">
                <input type="checkbox" id="activeCheckbox"
                    style="width:16px; height:16px; margin-top:2px;"
                    {{ old('is_active', '1') == '1' ? 'checked' : '' }}>

                <span>
                    <strong style="display:block; font-size:13px; color:#292D45;">
                        Aktifkan Voucher
                    </strong>

                    <small style="display:block; font-size:11px; color:#858DA0; margin-top:5px; line-height:1.5;">
                        Voucher dapat digunakan ketika status aktif dan periode berlakunya sudah dimulai.
                    </small>
                </span>
            </label>

            <input type="hidden" name="is_active" id="activeValue"
                value="{{ old('is_active', '1') == '1' ? '1' : '0' }}">

            <hr style="border:none; border-top:1px solid #EEF0F4; margin:22px 0;">

            <h4 style="font-size:13px; color:#292D45; margin-bottom:10px;">
                Informasi
            </h4>

            <p style="font-size:12px; color:#858DA0; line-height:1.7;">
                Pastikan kode voucher mudah diingat dan periode penggunaannya sesuai dengan promo yang direncanakan.
            </p>

            <div style="display:flex; flex-direction:column; gap:10px; margin-top:25px;">

                <button type="submit"
                    style="background:#456B9A; color:white; border:none; padding:12px; border-radius:8px; font-family:inherit; font-size:13px; font-weight:600; cursor:pointer;">
                    Simpan Voucher
                </button>

                <a href="{{ route('admin.vouchers.index') }}"
                    style="text-align:center; background:#F6F7F9; color:#687086; padding:12px; border-radius:8px; text-decoration:none; font-size:13px; font-weight:600;">
                    Batal
                </a>

            </div>

        </div>

    </div>

</form>

<script>
    const discountType = document.getElementById('discountType');
    const maxDiscountField = document.getElementById('maxDiscountField');
    const maxDiscountInput = maxDiscountField.querySelector('input');

    function updateDiscountField() {
        const isPercentage = discountType.value === 'percentage';

        maxDiscountField.style.display = isPercentage ? 'block' : 'none';
        maxDiscountInput.required = isPercentage;

        if (!isPercentage) {
            maxDiscountInput.value = '';
        }
    }

    discountType.addEventListener('change', updateDiscountField);
    updateDiscountField();

    const activeCheckbox = document.getElementById('activeCheckbox');
    const activeValue = document.getElementById('activeValue');

    activeCheckbox.addEventListener('change', function() {
        activeValue.value = this.checked ? '1' : '0';
    });
</script>

@endsection