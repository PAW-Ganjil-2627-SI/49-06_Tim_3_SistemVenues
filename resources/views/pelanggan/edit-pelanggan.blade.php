
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Pelanggan - Wakanda Olahraga</title>

    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: Arial, sans-serif;
            background: #f5f1e8;
            color: #352820;
            min-height: 100vh;
        }

        header {
            background: #2b1711;
            color: white;
            padding: 20px 7%;
        }

        header h1 {
            font-size: 22px;
        }

        main {
            max-width: 850px;
            margin: 45px auto;
            padding: 0 20px;
        }

        .judul {
            margin-bottom: 25px;
        }

        .judul h2 {
            font-size: 27px;
            margin-bottom: 8px;
            color: #352820;
        }

        .judul p {
            font-size: 14px;
            color: #89796d;
        }

        .form-container {
            background: white;
            border: 1px solid #ded2c2;
            border-radius: 14px;
            padding: 32px;
            box-shadow: 0 4px 15px rgba(60, 40, 25, 0.06);
        }

        .form-group {
            margin-bottom: 20px;
        }

        .form-group label {
            display: block;
            font-size: 14px;
            font-weight: bold;
            margin-bottom: 9px;
            color: #49372d;
        }

        .form-group input,
        .form-group select {
            width: 100%;
            padding: 13px 14px;
            border: 1px solid #ded2c2;
            border-radius: 8px;
            background: #fffdf9;
            color: #352820;
            font-size: 14px;
            outline: none;
        }

        .form-group input:focus,
        .form-group select:focus {
            border-color: #a77b68;
            box-shadow: 0 0 0 3px rgba(167, 123, 104, 0.12);
        }

        .button-group {
            display: flex;
            gap: 10px;
            margin-top: 28px;
            flex-wrap: wrap;
        }

        .simpan,
        .reset {
            padding: 11px 23px;
            border: none;
            border-radius: 8px;
            font-size: 14px;
            cursor: pointer;
            font-weight: bold;
            text-decoration: none;
        }

        .simpan {
            background: #704638;
            color: white;
        }

        .simpan:hover {
            background: #523126;
        }

        .reset {
            background: #f1dcd8;
            color: #854b45;
        }

        .reset:hover {
            background: #e8c7c1;
        }

        .pesan {
            background: #f8e4e1;
            color: #963f37;
            padding: 13px 16px;
            border-radius: 8px;
            margin-top: 20px;
            font-size: 13px;
        }

        .pesan p {
            margin: 4px 0;
        }

        .kembali {
            display: inline-block;
            margin-top: 22px;
            color: #704638;
            text-decoration: none;
            font-size: 14px;
            font-weight: bold;
        }

        .kembali:hover {
            text-decoration: underline;
        }

        footer {
            text-align: center;
            color: #958578;
            font-size: 12px;
            padding: 20px;
        }

        @media (max-width: 600px) {
            .form-container {
                padding: 23px;
            }

            .judul h2 {
                font-size: 23px;
            }
        }
    </style>
</head>

<body>

    <header>
        <h1>Wakanda Olahraga</h1>
    </header>

    <main>

        <div class="judul">
            <h2>Edit Pelanggan</h2>
            <p>Perbarui data pelanggan dan level keanggotaannya.</p>
        </div>

        <div class="form-container">

            <form action="{{ url('/pelanggan/update/' . $pelanggan->id) }}" method="POST">
                @csrf

                <div class="form-group">
                    <label>Nama</label>
                    <input
                        type="text"
                        name="nama"
                        value="{{ old('nama', $pelanggan->nama) }}"
                        placeholder="Masukkan nama pelanggan"
                        required
                    >
                </div>

                <div class="form-group">
                    <label>Email</label>
                    <input
                        type="email"
                        name="email"
                        value="{{ old('email', $pelanggan->email) }}"
                        placeholder="Masukkan email"
                        required
                    >
                </div>

                <div class="form-group">
                    <label>Telepon</label>
                    <input
                        type="text"
                        name="telepon"
                        value="{{ old('telepon', $pelanggan->telepon) }}"
                        placeholder="Masukkan nomor telepon"
                        required
                    >
                </div>

                <div class="form-group">
                    <label>Alamat</label>
                    <input
                        type="text"
                        name="alamat"
                        value="{{ old('alamat', $pelanggan->alamat) }}"
                        placeholder="Masukkan alamat"
                        required
                    >
                </div>

                <div class="form-group">
                    <label>Level Member</label>
                    <select name="level_member" required>
                        <option value="">Pilih level member</option>
                        <option value="Basic" {{ old('level_member', $pelanggan->level_member) == 'Basic' ? 'selected' : '' }}>Basic</option>
                        <option value="Gold" {{ old('level_member', $pelanggan->level_member) == 'Gold' ? 'selected' : '' }}>Gold</option>
                        <option value="VIP" {{ old('level_member', $pelanggan->level_member) == 'VIP' ? 'selected' : '' }}>VIP</option>
                    </select>
                </div>

                <!-- Dropdown Pelatih Pribadi -->
                <div class="form-group">
                    <label>Pelatih Pribadi</label>
                    <select name="pelatih_id">
                        <option value="">Pilih Pelatih</option>

                        @foreach ($pelatihs as $pelatih)
                            <option value="{{ $pelatih->id }}"
                                {{ old('pelatih_id', $pelanggan->pelatih_id) == $pelatih->id ? 'selected' : '' }}>
                                {{ $pelatih->nama }}
                            </option>
                        @endforeach
                    </select>
                </div>

                <div class="button-group">
                    <button type="submit" class="simpan">
                        Simpan Perubahan
                    </button>

                    <a href="{{ url('/') }}" class="reset">
                        Batal
                    </a>
                </div>

            </form>

            @if ($errors->any())
                <div class="pesan">
                    @foreach ($errors->all() as $error)
                        <p>{{ $error }}</p>
                    @endforeach
                </div>
            @endif

            <a href="{{ url('/') }}" class="kembali">
                ← Kembali ke daftar pelanggan
            </a>

        </div>

    </main>

    <footer>
        Wakanda Olahraga © {{ date('Y') }}
    </footer>

</body>
</html>
