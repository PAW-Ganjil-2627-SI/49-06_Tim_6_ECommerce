@extends('layouts.admin')

@section('title', 'Edit Voucher')
@section('breadcrumb', 'Edit Voucher')

@section('content')
<style>
    .voucher-page {
        max-width: 1100px;
        margin: 0 auto;
    }

    .voucher-heading {
        display: flex;
        justify-content: space-between;
        align-items: center;
        gap: 16px;
        margin-bottom: 25px;
        flex-wrap: wrap;
    }

    .voucher-heading h1 {
        color: #292D45;
        font-size: 25px;
        font-weight: 700;
        margin: 0 0 6px;
    }

    .voucher-heading p {
        color: #858DA0;
        font-size: 14px;
        margin: 0;
    }

    .voucher-card {
        background: #fff;
        border: 1px solid #E8EBF0;
        border-radius: 14px;
        padding: 28px;
        box-shadow: 0 4px 18px rgba(41, 45, 69, .04);
        margin-bottom: 22px;
    }

    .voucher-section-title {
        display: flex;
        align-items: center;
        gap: 12px;
        margin-bottom: 22px;
    }

    .voucher-section-icon {
        width: 40px;
        height: 40px;
        display: flex;
        align-items: center;
        justify-content: center;
        background: #EAF1F8;
        color: #456B9A;
        border-radius: 10px;
        font-size: 18px;
        flex-shrink: 0;
    }

    .voucher-section-title h3 {
        color: #292D45;
        font-size: 16px;
        font-weight: 700;
        margin: 0 0 4px;
    }

    .voucher-section-title p {
        color: #858DA0;
        font-size: 12px;
        margin: 0;
    }

    .voucher-grid {
        display: grid;
        grid-template-columns: repeat(2, minmax(0, 1fr));
        gap: 20px;
    }

    .voucher-field {
        min-width: 0;
    }

    .voucher-field.full {
        grid-column: 1 / -1;
    }

    .voucher-field label {
        display: block;
        color: #292D45;
        font-size: 13px;
        font-weight: 600;
        margin-bottom: 8px;
    }

    .voucher-field label span {
        color: #DC5555;
    }

    .voucher-field input,
    .voucher-field select,
    .voucher-field textarea {
        width: 100%;
        box-sizing: border-box;
        padding: 12px 14px;
        border: 1px solid #DCE1E8;
        border-radius: 9px;
        background: #fff;
        color: #292D45;
        font-family: inherit;
        font-size: 13px;
        outline: none;
        transition: .2s ease;
    }

    .voucher-field input:focus,
    .voucher-field select:focus,
    .voucher-field textarea:focus {
        border-color: #456B9A;
        box-shadow: 0 0 0 3px rgba(69, 107, 154, .10);
    }

    .voucher-field textarea {
        resize: vertical;
        min-height: 95px;
    }

    .voucher-field small {
        display: block;
        color: #C62828;
        font-size: 12px;
        margin-top: 6px;
    }

    .voucher-field .hint {
        color: #858DA0;
        font-size: 11px;
        margin-top: 6px;
    }

    .voucher-actions {
        display: flex;
        justify-content: flex-end;
        gap: 10px;
        flex-wrap: wrap;
        margin-top: 25px;
    }

    .voucher-btn {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        padding: 11px 19px;
        border-radius: 9px;
        font-family: inherit;
        font-size: 13px;
        font-weight: 600;
        text-decoration: none;
        cursor: pointer;
        border: none;
        transition: .2s ease;
    }

    .voucher-btn-primary {
        color: #fff;
        background: #456B9A;
    }

    .voucher-btn-primary:hover {
        background: #365A87;
    }

    .voucher-btn-secondary {
        color: #555E70;
        background: #F1F3F6;
    }

    .voucher-btn-secondary:hover {
        background: #E5E9EF;
    }

    @media (max-width: 650px) {
        .voucher-card {
            padding: 20px;
        }

        .voucher-grid {
            grid-template-columns: 1fr;
            gap: 16px;
        }

        .voucher-field.full {
            grid-column: auto;
        }

        .voucher-heading h1 {
            font-size: 21px;
        }
    }
</style>

<div class="voucher-page">

    <div class="voucher-heading">
        <div>
            <h1>Edit Voucher</h1>
            <p>Perbarui informasi dan ketentuan voucher promo toko.</p>
        </div>

        <a href="{{ route('admin.vouchers.index') }}" class="voucher-btn voucher-btn-secondary">
            ← Kembali
        </a>
    </div>

    <form action="{{ route('admin.vouchers.update', $voucher->id) }}" method="POST">
        @csrf
        @method('PUT')

        {{-- INFORMASI VOUCHER --}}
        <div class="voucher-card">
            <div class="voucher-section-title">
                <div class="voucher-section-icon">🎟️</div>
                <div>
                    <h3>Informasi Voucher</h3>
                    <p>Identitas dan deskripsi voucher promo.</p>
                </div>
            </div>

            <div class="voucher-grid">
                <div class="voucher-field">
                    <label for="name">Nama Voucher <span>*</span></label>
                    <input type="text" id="name" name="name"
                        value="{{ old('name', $voucher->name) }}"
                        placeholder="Contoh: Promo Awal Bulan" required>
                    @error('name') <small>{{ $message }}</small> @enderror
                </div>

                <div class="voucher-field">
                    <label for="code">Kode Voucher <span>*</span></label>
                    <input type="text" id="code" name="code"
                        value="{{ old('code', $voucher->code) }}"
                        placeholder="Contoh: HEMAT10" maxlength="50" required>
                    @error('code') <small>{{ $message }}</small> @enderror
                </div>

                <div class="voucher-field full">
                    <label for="description">Deskripsi Promo</label>
                    <textarea id="description" name="description"
                        placeholder="Jelaskan ketentuan dan manfaat promo...">{{ old('description', $voucher->description) }}</textarea>
                    @error('description') <small>{{ $message }}</small> @enderror
                </div>
            </div>
        </div>

        {{-- PENGATURAN DISKON --}}
        <div class="voucher-card">
            <div class="voucher-section-title">
                <div class="voucher-section-icon">💰</div>
                <div>
                    <h3>Pengaturan Diskon</h3>
                    <p>Tentukan nilai potongan dan minimal transaksi.</p>
                </div>
            </div>

            <div class="voucher-grid">
                <div class="voucher-field">
                    <label for="discount_type">Jenis Diskon <span>*</span></label>
                    <select id="discount_type" name="discount_type" required>
                        <option value="percentage" {{ old('discount_type', $voucher->discount_type) === 'percentage' ? 'selected' : '' }}>
                            Persentase (%)
                        </option>
                        <option value="fixed" {{ old('discount_type', $voucher->discount_type) === 'fixed' ? 'selected' : '' }}>
                            Potongan Tetap (Rp)
                        </option>
                    </select>
                    @error('discount_type') <small>{{ $message }}</small> @enderror
                </div>

                <div class="voucher-field">
                    <label for="discount_value">Nilai Diskon <span>*</span></label>
                    <input type="number" id="discount_value" name="discount_value"
                        value="{{ old('discount_value', $voucher->discount_value) }}"
                        min="0.01" step="0.01" placeholder="Contoh: 10" required>
                    @error('discount_value') <small>{{ $message }}</small> @enderror
                </div>

                <div class="voucher-field">
                    <label for="min_purchase">Minimal Pembelian (Rp) <span>*</span></label>
                    <input type="number" id="min_purchase" name="min_purchase"
                        value="{{ old('min_purchase', $voucher->min_purchase) }}"
                        min="0" step="0.01" placeholder="Contoh: 100000" required>
                    @error('min_purchase') <small>{{ $message }}</small> @enderror
                </div>

                <div class="voucher-field" id="maxDiscountGroup">
                    <label for="max_discount">Maksimal Potongan (Rp) <span>*</span></label>
                    <input type="number" id="max_discount" name="max_discount"
                        value="{{ old('max_discount', $voucher->max_discount) }}"
                        min="0.01" step="0.01" placeholder="Contoh: 25000">
                    <div class="hint">Wajib diisi untuk diskon persentase.</div>
                    @error('max_discount') <small>{{ $message }}</small> @enderror
                </div>
            </div>
        </div>

        {{-- PERIODE VOUCHER --}}
        <div class="voucher-card">
            <div class="voucher-section-title">
                <div class="voucher-section-icon">📅</div>
                <div>
                    <h3>Periode dan Penggunaan</h3>
                    <p>Atur masa berlaku serta batas pemakaian voucher.</p>
                </div>
            </div>

            <div class="voucher-grid">
                <div class="voucher-field">
                    <label for="starts_at">Tanggal Mulai <span>*</span></label>
                    <input type="datetime-local" id="starts_at" name="starts_at"
                        value="{{ old('starts_at', $voucher->starts_at->format('Y-m-d\TH:i')) }}"
                        required>
                    @error('starts_at') <small>{{ $message }}</small> @enderror
                </div>

                <div class="voucher-field">
                    <label for="ends_at">Tanggal Berakhir <span>*</span></label>
                    <input type="datetime-local" id="ends_at" name="ends_at"
                        value="{{ old('ends_at', $voucher->ends_at->format('Y-m-d\TH:i')) }}"
                        required>
                    @error('ends_at') <small>{{ $message }}</small> @enderror
                </div>

                <div class="voucher-field">
                    <label for="usage_limit">Batas Penggunaan</label>
                    <input type="number" id="usage_limit" name="usage_limit"
                        value="{{ old('usage_limit', $voucher->usage_limit) }}"
                        min="1" placeholder="Kosongkan jika tidak terbatas">
                    <div class="hint">Jumlah penggunaan saat ini: {{ $voucher->usage_count }} kali.</div>
                    @error('usage_limit') <small>{{ $message }}</small> @enderror
                </div>

                <div class="voucher-field">
                    <label for="is_active">Status Voucher <span>*</span></label>
                    <select id="is_active" name="is_active" required>
                        <option value="1" {{ (string) old('is_active', (int) $voucher->is_active) === '1' ? 'selected' : '' }}>
                            Aktif
                        </option>
                        <option value="0" {{ (string) old('is_active', (int) $voucher->is_active) === '0' ? 'selected' : '' }}>
                            Nonaktif
                        </option>
                    </select>
                    @error('is_active') <small>{{ $message }}</small> @enderror
                </div>
            </div>
        </div>

        <div class="voucher-actions">
            <a href="{{ route('admin.vouchers.index') }}" class="voucher-btn voucher-btn-secondary">
                Batal
            </a>

            <button type="submit" class="voucher-btn voucher-btn-primary">
                Simpan Perubahan
            </button>
        </div>
    </form>
</div>

<script>
    const discountType = document.getElementById('discount_type');
    const maxDiscountGroup = document.getElementById('maxDiscountGroup');
    const maxDiscountInput = document.getElementById('max_discount');

    function toggleMaxDiscount() {
        const isPercentage = discountType.value === 'percentage';

        maxDiscountGroup.style.display = isPercentage ? 'block' : 'none';
        maxDiscountInput.required = isPercentage;

        if (!isPercentage) {
            maxDiscountInput.value = '';
        }
    }

    discountType.addEventListener('change', toggleMaxDiscount);
    toggleMaxDiscount();
</script>
@endsection