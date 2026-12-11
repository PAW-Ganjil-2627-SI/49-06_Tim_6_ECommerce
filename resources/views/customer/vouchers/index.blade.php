@extends('layouts.customer')

@section('title', 'Voucher & Promo')

@section('content')

<style>
    .voucher-heading {
        background: linear-gradient(115deg, #292D45, #456B9A);
        color: white;
        padding: 30px;
        border-radius: 15px;
        margin-bottom: 30px;
    }

    .voucher-heading h1 {
        font-size: 25px;
        margin-bottom: 9px;
    }

    .voucher-heading p {
        color: #E0E7F1;
        font-size: 12px;
        line-height: 1.7;
    }

    .voucher-section-title {
        font-size: 18px;
        font-weight: 800;
        color: #292D45;
        margin-bottom: 16px;
    }

    .voucher-list {
        display: grid;
        grid-template-columns: repeat(2, minmax(0, 1fr));
        gap: 17px;
    }

    .voucher-item {
        display: flex;
        background: white;
        border: 1px solid #E8EBF0;
        border-radius: 13px;
        overflow: hidden;
        min-height: 165px;
    }

    .voucher-left {
        width: 125px;
        flex-shrink: 0;
        background: #EAF1F8;
        color: #456B9A;
        display: flex;
        flex-direction: column;
        align-items: center;
        justify-content: center;
        text-align: center;
        padding: 12px;
        border-right: 2px dashed #C7D5E5;
    }

    .voucher-left strong {
        font-size: 23px;
        font-weight: 800;
        line-height: 1.3;
    }

    .voucher-left span {
        font-size: 10px;
        font-weight: 700;
        margin-top: 5px;
    }

    .voucher-content {
        padding: 17px;
        flex: 1;
        min-width: 0;
    }

    .voucher-content h3 {
        color: #292D45;
        font-size: 14px;
        margin-bottom: 8px;
    }

    .voucher-description {
        color: #858DA0;
        font-size: 11px;
        line-height: 1.7;
        margin-bottom: 10px;
    }

    .voucher-code-row {
        display: flex;
        align-items: center;
        gap: 8px;
        flex-wrap: wrap;
    }

    .voucher-code {
        display: inline-block;
        background: #F1F4F8;
        color: #456B9A;
        border: 1px dashed #AABDD3;
        padding: 7px 10px;
        border-radius: 6px;
        font-size: 12px;
        font-weight: 800;
        letter-spacing: .5px;
    }

    .copy-button {
        border: none;
        background: #456B9A;
        color: white;
        padding: 7px 10px;
        border-radius: 6px;
        font-size: 10px;
        font-weight: 700;
        cursor: pointer;
    }

    .voucher-rules {
        color: #858DA0;
        font-size: 10px;
        line-height: 1.8;
        margin-top: 11px;
    }

    .voucher-status {
        display: inline-block;
        font-size: 10px;
        font-weight: 700;
        padding: 5px 8px;
        border-radius: 5px;
        margin-bottom: 9px;
    }

    .status-available {
        background: #E6F5EC;
        color: #25845B;
    }

    .status-upcoming {
        background: #FFF4DB;
        color: #9A6B13;
    }

    .status-expired {
        background: #FCEAEA;
        color: #C44B4B;
    }

    .status-full {
        background: #F1F1F1;
        color: #777;
    }

    .voucher-empty {
        background: white;
        border: 1px dashed #DDE2EA;
        border-radius: 13px;
        padding: 45px 20px;
        text-align: center;
        color: #858DA0;
        grid-column: 1 / -1;
    }

    @media(max-width: 800px) {
        .voucher-list {
            grid-template-columns: 1fr;
        }
    }

    @media(max-width: 500px) {
        .voucher-item {
            flex-direction: column;
        }

        .voucher-left {
            width: 100%;
            min-height: 90px;
            border-right: none;
            border-bottom: 2px dashed #C7D5E5;
        }
    }
</style>

<div class="voucher-heading">
    <h1>Voucher & Promo</h1>
    <p>
        Temukan promo menarik dan gunakan kode voucher
        untuk mendapatkan potongan harga saat berbelanja.
    </p>
</div>

<h2 class="voucher-section-title">Daftar Voucher</h2>

<div class="voucher-list">

    @forelse($vouchers as $voucher)

    @php
    $startDate = \Carbon\Carbon::parse($voucher->starts_at);
    $endDate = \Carbon\Carbon::parse($voucher->ends_at);

    if ($voucher->usage_limit !== null &&
    $voucher->usage_count >= $voucher->usage_limit) {
    $status = 'full';
    $statusText = 'Kuota Habis';
    } elseif (now()->lt($startDate)) {
    $status = 'upcoming';
    $statusText = 'Segera Hadir';
    } elseif (now()->gt($endDate)) {
    $status = 'expired';
    $statusText = 'Telah Berakhir';
    } else {
    $status = 'available';
    $statusText = 'Sedang Berlaku';
    }
    @endphp

    <div class="voucher-item">

        <div class="voucher-left">
            <strong>
                @if($voucher->discount_type === 'percentage')
                {{ number_format($voucher->discount_value, 0) }}%
                @else
                Rp{{ number_format($voucher->discount_value, 0, ',', '.') }}
                @endif
            </strong>

            <span>
                {{ $voucher->discount_type === 'percentage' ? 'DISKON' : 'POTONGAN HARGA' }}
            </span>
        </div>

        <div class="voucher-content">

            <span class="voucher-status status-{{ $status }}">
                {{ $statusText }}
            </span>

            <h3>{{ $voucher->name }}</h3>

            @if($voucher->description)
            <p class="voucher-description">
                {{ $voucher->description }}
            </p>
            @endif

            <div class="voucher-code-row">
                <span class="voucher-code" id="voucher-{{ $voucher->id }}">
                    {{ $voucher->code }}
                </span>

                @if($status === 'available')
                <button
                    type="button"
                    class="copy-button"
                    onclick="copyVoucher('{{ $voucher->code }}')">
                    Salin Kode
                </button>
                @endif
            </div>

            <div class="voucher-rules">
                Minimal belanja:
                Rp{{ number_format($voucher->min_purchase, 0, ',', '.') }}
                <br>

                @if($voucher->discount_type === 'percentage' && $voucher->max_discount)
                Maksimal diskon:
                Rp{{ number_format($voucher->max_discount, 0, ',', '.') }}
                <br>
                @endif

                Periode:
                {{ $startDate->format('d M Y H:i') }}
                -
                {{ $endDate->format('d M Y H:i') }}
                <br>

                @if($voucher->usage_limit !== null)
                Sisa kuota:
                {{ max(0, $voucher->usage_limit - $voucher->usage_count) }}
                @else
                Kuota tidak terbatas
                @endif
            </div>

        </div>

    </div>

    @empty

    <div class="voucher-empty">
        <div style="font-size: 40px; margin-bottom: 12px;">🎟️</div>
        <h3>Belum Ada Voucher</h3>
        <p class="section-subtitle">
            Saat ini belum ada voucher yang tersedia.
            Silakan cek kembali nanti.
        </p>
    </div>

    @endforelse

</div>

<script>
    function copyVoucher(code) {
        if (navigator.clipboard && window.isSecureContext) {
            navigator.clipboard.writeText(code).then(function() {
                alert('Kode voucher ' + code + ' berhasil disalin.');
            }).catch(function() {
                alert('Gagal menyalin kode voucher.');
            });
        } else {
            const input = document.createElement('textarea');
            input.value = code;
            input.style.position = 'fixed';
            input.style.opacity = '0';
            document.body.appendChild(input);
            input.select();

            try {
                document.execCommand('copy');
                alert('Kode voucher ' + code + ' berhasil disalin.');
            } catch (error) {
                alert('Gagal menyalin kode voucher.');
            }

            document.body.removeChild(input);
        }
    }
</script>

@endsection