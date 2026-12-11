<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Tambah Alamat - Toko Online</title>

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
            max-width: 760px;
            margin: auto;
        }

        .brand {
            font-size: 21px;
            font-weight: 800;
            margin-bottom: 30px;
        }

        .brand span {
            color: #456B9A;
        }

        .back-link {
            display: inline-block;
            color: #456B9A;
            text-decoration: none;
            font-size: 13px;
            font-weight: 600;
            margin-bottom: 20px;
        }

        .card {
            background: white;
            border: 1px solid #E8EBF0;
            border-radius: 13px;
            padding: 28px;
        }

        h1 {
            font-size: 23px;
            margin-bottom: 7px;
        }

        .subtitle {
            color: #858DA0;
            font-size: 13px;
            margin-bottom: 25px;
        }

        .form-grid {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 18px;
        }

        .form-group {
            margin-bottom: 18px;
        }

        .full {
            grid-column: 1 / -1;
        }

        label {
            display: block;
            font-size: 12px;
            font-weight: 700;
            margin-bottom: 8px;
        }

        input,
        textarea {
            width: 100%;
            border: 1px solid #DDE2EA;
            border-radius: 8px;
            padding: 12px 13px;
            font-family: inherit;
            font-size: 12px;
            color: #292D45;
            outline: none;
        }

        input:focus,
        textarea:focus {
            border-color: #456B9A;
            box-shadow: 0 0 0 3px #EAF1F8;
        }

        textarea {
            min-height: 105px;
            resize: vertical;
        }

        .error {
            color: #C44747;
            font-size: 11px;
            margin-top: 6px;
        }

        .actions {
            display: flex;
            justify-content: flex-end;
            gap: 10px;
            margin-top: 10px;
            flex-wrap: wrap;
        }

        .btn {
            border: none;
            border-radius: 8px;
            padding: 12px 18px;
            font-family: inherit;
            font-size: 12px;
            font-weight: 700;
            cursor: pointer;
            text-decoration: none;
        }

        .btn-primary {
            background: #456B9A;
            color: white;
        }

        .btn-primary:hover {
            background: #365A87;
        }

        .btn-secondary {
            background: #F0F2F5;
            color: #525D70;
        }

        @media (max-width: 600px) {
            body {
                padding: 22px 14px;
            }

            .card {
                padding: 20px;
            }

            .form-grid {
                grid-template-columns: 1fr;
                gap: 0;
            }

            .full {
                grid-column: auto;
            }
        }
    </style>
</head>

<body>
    <div class="container">

        <div class="brand">TOKO<span>ONLINE.</span></div>

        <a href="{{ route('customer.addresses.index') }}" class="back-link">
            ← Kembali ke Daftar Alamat
        </a>

        <div class="card">
            <h1>Tambah Alamat Baru</h1>
            <p class="subtitle">
                Lengkapi informasi penerima dan alamat pengiriman Anda.
            </p>

            <form action="{{ route('customer.addresses.store') }}" method="POST">
                @csrf

                <div class="form-grid">

                    <div class="form-group">
                        <label for="label">Label Alamat</label>
                        <input
                            type="text"
                            id="label"
                            name="label"
                            value="{{ old('label') }}"
                            placeholder="Contoh: Rumah, Kantor"
                            required>
                        @error('label')
                        <div class="error">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="form-group">
                        <label for="recipient_name">Nama Penerima</label>
                        <input
                            type="text"
                            id="recipient_name"
                            name="recipient_name"
                            value="{{ old('recipient_name') }}"
                            placeholder="Nama lengkap penerima"
                            required>
                        @error('recipient_name')
                        <div class="error">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="form-group full">
                        <label for="phone">Nomor Telepon</label>
                        <input
                            type="text"
                            id="phone"
                            name="phone"
                            value="{{ old('phone') }}"
                            placeholder="Contoh: 081234567890"
                            required>
                        @error('phone')
                        <div class="error">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="form-group full">
                        <label for="address">Alamat Lengkap</label>
                        <textarea
                            id="address"
                            name="address"
                            placeholder="Nama jalan, nomor rumah, RT/RW, patokan, dan sebagainya"
                            required>{{ old('address') }}</textarea>
                        @error('address')
                        <div class="error">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="form-group">
                        <label for="province">Provinsi</label>
                        <input
                            type="text"
                            id="province"
                            name="province"
                            value="{{ old('province') }}"
                            placeholder="Contoh: Jawa Barat"
                            required>
                        @error('province')
                        <div class="error">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="form-group">
                        <label for="city">Kota / Kabupaten</label>
                        <input
                            type="text"
                            id="city"
                            name="city"
                            value="{{ old('city') }}"
                            placeholder="Contoh: Bandung"
                            required>
                        @error('city')
                        <div class="error">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="form-group">
                        <label for="district">Kecamatan</label>
                        <input
                            type="text"
                            id="district"
                            name="district"
                            value="{{ old('district') }}"
                            placeholder="Nama kecamatan"
                            required>
                        @error('district')
                        <div class="error">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="form-group">
                        <label for="postal_code">Kode Pos</label>
                        <input
                            type="text"
                            id="postal_code"
                            name="postal_code"
                            value="{{ old('postal_code') }}"
                            placeholder="Contoh: 40257"
                            required>
                        @error('postal_code')
                        <div class="error">{{ $message }}</div>
                        @enderror
                    </div>

                </div>

                <div class="actions">
                    <a href="{{ route('customer.addresses.index') }}"
                        class="btn btn-secondary">
                        Batal
                    </a>

                    <button type="submit" class="btn btn-primary">
                        Simpan Alamat
                    </button>
                </div>
            </form>
        </div>
    </div>
</body>

</html>