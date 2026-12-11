@extends('layouts.admin')

@section('title', 'Detail Voucher')
@section('breadcrumb', 'Detail Voucher')

@section('content')
<style>
    .voucher-detail-page {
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

    .voucher-actions {
        display: flex;
        gap: 10px;
        flex-wrap: wrap;
    }

    .voucher-btn {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        padding: 11px 18px;
        border-radius: 9px;
        font-size: 13px;
        font-weight: 600;
        text-decoration: none;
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

    .voucher-card {
        background: #fff;
        border: 1px solid #E8EBF0;
        border-radius: 14px;
        padding: 26px;
        margin-bottom: 22px;
        box-shadow: 0 4px 18px rgba(41, 45, 69, .04);
    }

    .voucher-main {
        display: flex;
        justify-content: space-between;
        align-items: flex-start;
        gap: 20px;
        flex-wrap: wrap;
    }

    .voucher-name {
        color: #292D45;
        font-size: 23px;
        font-weight: 700;
        margin: 0 0 10px;
    }

    .voucher-code {
        display: inline-flex;
        align-items: center;
        gap: 8px;
        background: #EAF1F8;
        color: #456B9A;
        padding: 8px 13px;
        border-radius: 8px;
        font-size: 13px;
        font-weight: 700;
        letter-spacing: .5px;
    }

    .voucher-status {
        display: inline-flex;
        align-items: center;
        gap: 7px;
        padding: 8px 14px;
        border-radius: 30px;
        font-size: 12px;
        font-weight: 700;
    }

    .status-available {
        background: #E8F5E9;
        color: #2E7D32;
    }

    .status-unavailable {
        background: #FDECEC;
        color: #C62828;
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

    .voucher-info {
        padding: 16px;
        background: #F8F9FB;
        border: 1px solid #EDF0F4;
        border-radius: 10px;
        min-width: 0;
    }

    .voucher-info-label {
        display: block;
        color: #858DA0;
        font-size: 12px;
        margin-bottom: 8px;
    }

    .voucher-info-value {
        color: #292D45;
        font-size: 14px;
        font-weight: 700;
        overflow-wrap: anywhere;
    }

    .voucher-info-value.highlight {
        color: #456B9A;
        font-size: 19px;
    }

    .voucher-description {
        background: #F8F9FB;
        border: 1px solid #EDF0F4;
        border-radius: 10px;
        padding: 18px;
        color: #555E70;
        font-size: 13px;
        line-height: 1.8;
        white-space: pre-line;
    }

    @media (max-width: 650px) {
        .voucher-heading h1 {
            font-size: 21px;
        }

        .voucher-card {
            padding: 20px;
        }

        .voucher-grid {
            grid-template-columns: 1fr;
            gap: 13px;
        }

        .voucher-actions {
            width: 100%;
        }

        .voucher-actions a {
            flex: 1;
        }
    }
</style>

<div class="voucher-detail-page">

    {{-- HEADER --}}
    <div class="voucher-heading">
        <div>
            <h1>Detail Voucher</h1>
            <p>Informasi lengkap voucher dan promo toko.</p>
        </div>

        <div class="voucher-actions">
            <a href="{{ route('admin.vouchers.index') }}" class="voucher-btn voucher-btn-secondary">
                ← Kembali
            </a>

            <a href="{{ route('admin.vouchers.edit', $voucher->id) }}" class="voucher-btn voucher-btn-primary">
                ✎ Edit Voucher
            </a>
        </div>
    </div>

    {{-- INFORMASI UTAMA --}}
    <div class="voucher-card">
        <div class="voucher-main">
            <div>
                <h2 class="voucher-name">{{ $voucher->name }}</h2>

                <div class="voucher-code">
                    🎟️ {{ $voucher->code }}
                </div>
            </div>

            @if($voucher->isAvailable())
            <span class="voucher-status status-available">
                ● Tersedia
            </span>
            @else
            <span class="voucher-status status-unavailable">
                ● Tidak Tersedia
            </span>
            @endif
        </div>
    </div>

    {{-- INFORMASI DISKON --}}
    <div class="voucher-card">
        <div class="voucher-section-title">
            <div class="voucher-section-icon">💰</div>
            <div>
                <h3>Informasi Diskon</h3>
                <p>Rincian potongan harga dan ketentuan pembelian.</p>
            </div>
        </div>

        <div class="voucher-grid">
            <div class="voucher-info">
                <span class="voucher-info-label">Jenis Diskon</span>
                <span class="voucher-info-value">
                    {{ $voucher->discount_type === 'percentage' ? 'Persentase' : 'Potongan Tetap' }}
                </span>
            </div>

            <div class="voucher-info">
                <span class="voucher-info-label">Nilai Diskon</span>
                <span class="voucher-info-value highlight">
                    @if($voucher->discount_type === 'percentage')
                    {{ number_format((float) $voucher->discount_value, 0, ',', '.') }}%
                    @else
                    Rp{{ number_format((float) $voucher->discount_value, 0, ',', '.') }}
                    @endif
                </span>
            </div>

            <div class="voucher-info">
                <span class="voucher-info-label">Minimal Pembelian</span>
                <span class="voucher-info-value">
                    Rp{{ number_format((float) $voucher->min_purchase, 0, ',', '.') }}
                </span>
            </div>

            <div class="voucher-info">
                <span class="voucher-info-label">Maksimal Potongan</span>
                <span class="voucher-info-value">
                    {{ $voucher->max_discount !== null
                        ? 'Rp' . number_format((float) $voucher->max_discount, 0, ',', '.')
                        : 'Tidak dibatasi' }}
                </span>
            </div>
        </div>
    </div>

    {{-- PERIODE DAN PENGGUNAAN --}}
    <div class="voucher-card">
        <div class="voucher-section-title">
            <div class="voucher-section-icon">📅</div>
            <div>
                <h3>Periode dan Penggunaan</h3>
                <p>Masa berlaku dan informasi penggunaan voucher.</p>
            </div>
        </div>

        <div class="voucher-grid">
            <div class="voucher-info">
                <span class="voucher-info-label">Tanggal Mulai</span>
                <span class="voucher-info-value">
                    {{ $voucher->starts_at->format('d/m/Y H:i') }}
                </span>
            </div>

            <div class="voucher-info">
                <span class="voucher-info-label">Tanggal Berakhir</span>
                <span class="voucher-info-value">
                    {{ $voucher->ends_at->format('d/m/Y H:i') }}
                </span>
            </div>

            <div class="voucher-info">
                <span class="voucher-info-label">Batas Penggunaan</span>
                <span class="voucher-info-value">
                    {{ $voucher->usage_limit ?? 'Tidak terbatas' }}
                </span>
            </div>

            <div class="voucher-info">
                <span class="voucher-info-label">Sudah Digunakan</span>
                <span class="voucher-info-value">
                    {{ $voucher->usage_count }} kali
                </span>
            </div>

            <div class="voucher-info">
                <span class="voucher-info-label">Status Aktivasi</span>
                <span class="voucher-info-value">
                    {{ $voucher->is_active ? 'Aktif' : 'Nonaktif' }}
                </span>
            </div>
        </div>
    </div>

    {{-- DESKRIPSI --}}
    <div class="voucher-card">
        <div class="voucher-section-title">
            <div class="voucher-section-icon">📝</div>
            <div>
                <h3>Deskripsi Promo</h3>
                <p>Informasi tambahan mengenai ketentuan voucher.</p>
            </div>
        </div>

        <div class="voucher-description">
            {{ $voucher->description ?: 'Tidak ada deskripsi promo.' }}
        </div>
    </div>

</div>
@endsection