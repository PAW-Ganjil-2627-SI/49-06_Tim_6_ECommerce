<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Daftar Alamat - Toko Online</title>

    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">

    <style>
        * {
            box-sizing: border-box;
            margin: 0;
            padding: 0;
        }

        body {
            font-family: 'Plus Jakarta Sans', sans-serif;
            background: #F6F7F9;
            color: #292D45;
            padding: 35px 20px;
        }

        .container {
            max-width: 1000px;
            margin: auto;
        }

        .topbar {
            display: flex;
            justify-content: space-between;
            align-items: center;
            gap: 15px;
            margin-bottom: 35px;
            flex-wrap: wrap;
        }

        .brand {
            font-size: 21px;
            font-weight: 800;
            color: #292D45;
        }

        .brand span {
            color: #456B9A;
        }

        .back-link {
            color: #456B9A;
            text-decoration: none;
            font-size: 13px;
            font-weight: 600;
        }

        .heading {
            display: flex;
            justify-content: space-between;
            align-items: center;
            gap: 15px;
            flex-wrap: wrap;
            margin-bottom: 25px;
        }

        h1 {
            font-size: 25px;
            margin-bottom: 7px;
        }

        .subtitle {
            color: #858DA0;
            font-size: 13px;
        }

        .btn {
            display: inline-block;
            border: none;
            border-radius: 8px;
            padding: 11px 16px;
            font-family: inherit;
            font-size: 12px;
            font-weight: 700;
            text-decoration: none;
            cursor: pointer;
        }

        .btn-primary {
            background: #456B9A;
            color: white;
        }

        .btn-primary:hover {
            background: #365A87;
        }

        .address-card {
            background: white;
            border: 1px solid #E8EBF0;
            border-radius: 12px;
            padding: 22px;
            margin-bottom: 15px;
        }

        .address-top {
            display: flex;
            justify-content: space-between;
            align-items: center;
            gap: 12px;
            margin-bottom: 15px;
            flex-wrap: wrap;
        }

        .address-label {
            font-size: 15px;
            font-weight: 800;
        }

        .badge-default {
            background: #EAF1F8;
            color: #456B9A;
            padding: 6px 10px;
            border-radius: 20px;
            font-size: 10px;
            font-weight: 700;
        }

        .recipient {
            font-size: 13px;
            font-weight: 700;
            margin-bottom: 5px;
        }

        .phone,
        .address-text {
            color: #737D90;
            font-size: 12px;
            line-height: 1.8;
        }

        .address-actions {
            display: flex;
            gap: 8px;
            flex-wrap: wrap;
            border-top: 1px solid #EEF0F3;
            margin-top: 17px;
            padding-top: 15px;
        }

        .btn-edit {
            background: #EAF1F8;
            color: #456B9A;
        }

        .btn-delete {
            background: #FCECEC;
            color: #C44747;
        }

        .btn-default {
            background: #F0F2F5;
            color: #525D70;
        }

        .inline-form {
            display: inline;
        }

        .alert {
            padding: 13px 16px;
            border-radius: 8px;
            margin-bottom: 18px;
            font-size: 13px;
        }

        .alert-success {
            background: #EAF5ED;
            color: #287344;
        }

        .empty {
            background: white;
            border: 1px solid #E8EBF0;
            border-radius: 12px;
            padding: 50px 20px;
            text-align: center;
        }

        .empty h3 {
            font-size: 16px;
            margin-bottom: 8px;
        }

        .empty p {
            font-size: 12px;
            color: #858DA0;
            margin-bottom: 18px;
        }

        @media (max-width: 600px) {
            body {
                padding: 22px 14px;
            }

            h1 {
                font-size: 21px;
            }

            .address-card {
                padding: 17px;
            }
        }
    </style>
</head>

<body>
    <div class="container">

        <div class="topbar">
            <div class="brand">TOKO<span>ONLINE.</span></div>
            <a href="{{ route('customer.dashboard') }}" class="back-link">
                ← Kembali ke Dashboard
            </a>
        </div>

        <div class="heading">
            <div>
                <h1>Daftar Alamat</h1>
                <p class="subtitle">Kelola alamat pengiriman untuk akun Anda.</p>
            </div>

            <a href="{{ route('customer.addresses.create') }}" class="btn btn-primary">
                + Tambah Alamat
            </a>
        </div>

        @if (session('success'))
        <div class="alert alert-success">
            {{ session('success') }}
        </div>
        @endif

        @if ($errors->any())
        <div class="alert" style="background:#FCECEC; color:#C44747;">
            Terdapat kesalahan pada data yang dikirim. Silakan periksa kembali.
        </div>
        @endif

        @forelse ($addresses as $address)
        <div class="address-card">

            <div class="address-top">
                <div class="address-label">
                    {{ $address->label }}
                </div>

                @if ($address->is_default)
                <span class="badge-default">ALAMAT UTAMA</span>
                @endif
            </div>

            <div class="recipient">
                {{ $address->recipient_name }}
            </div>

            <div class="phone">
                {{ $address->phone }}
            </div>

            <div class="address-text">
                {{ $address->address }}<br>
                {{ $address->district }}, {{ $address->city }},
                {{ $address->province }} {{ $address->postal_code }}
            </div>

            <div class="address-actions">

                <a href="{{ route('customer.addresses.edit', $address->id) }}"
                    class="btn btn-edit">
                    Edit
                </a>

                @if (!$address->is_default)
                <form action="{{ route('customer.addresses.default', $address->id) }}"
                    method="POST"
                    class="inline-form">
                    @csrf
                    @method('PATCH')

                    <button type="submit" class="btn btn-default">
                        Jadikan Alamat Utama
                    </button>
                </form>
                @endif

                <form action="{{ route('customer.addresses.destroy', $address->id) }}"
                    method="POST"
                    class="inline-form"
                    onsubmit="return confirm('Yakin ingin menghapus alamat ini?')">
                    @csrf
                    @method('DELETE')

                    <button type="submit" class="btn btn-delete">
                        Hapus
                    </button>
                </form>

            </div>
        </div>
        @empty
        <div class="empty">
            <h3>Belum Ada Alamat</h3>
            <p>Anda belum menambahkan alamat pengiriman.</p>

            <a href="{{ route('customer.addresses.create') }}"
                class="btn btn-primary">
                Tambahkan Alamat
            </a>
        </div>
        @endforelse

    </div>
</body>

</html>