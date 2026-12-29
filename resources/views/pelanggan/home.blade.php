<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Sports Venue - Pelanggan</title>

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
        }

        header {
            background: #2b1711;
            color: white;
            padding: 17px 6%;
            display: flex;
            justify-content: space-between;
            align-items: center;
            flex-wrap: wrap;
            gap: 15px;
        }

        header h1 {
            font-size: 21px;
            letter-spacing: 0.3px;
        }

        .header-kanan {
            display: flex;
            align-items: center;
            gap: 18px;
        }

        .header-kanan span {
            font-size: 14px;
        }

        .logout {
            background: #f5eee5;
            color: #352820;
            border: none;
            padding: 9px 16px;
            border-radius: 8px;
            cursor: pointer;
        }

        main {
            max-width: 1150px;
            margin: 35px auto;
            padding: 0 25px;
        }

        .judul {
            margin-bottom: 25px;
        }

        .judul h2 {
            font-size: 27px;
            margin-bottom: 8px;
        }

        .judul p {
            color: #76685e;
            font-size: 14px;
        }

        .statistik {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(210px, 1fr));
            gap: 18px;
            margin-bottom: 28px;
        }

        .stat-card {
            background: white;
            border: 1px solid #ded2c2;
            border-radius: 13px;
            padding: 22px;
            box-shadow: 0 2px 6px rgba(60, 40, 25, 0.05);
        }

        .stat-card p {
            color: #76685e;
            font-size: 13px;
            margin-bottom: 8px;
        }

        .stat-card h3 {
            font-size: 25px;
            color: #352820;
        }

        .bagian-atas {
            display: flex;
            justify-content: space-between;
            align-items: center;
            gap: 15px;
            margin-bottom: 20px;
            flex-wrap: wrap;
        }

        .bagian-atas h3 {
            font-size: 19px;
        }

        .tombol {
            display: inline-block;
            background: #704638;
            color: white;
            text-decoration: none;
            padding: 11px 17px;
            border-radius: 8px;
            font-size: 13px;
            border: none;
            cursor: pointer;
        }

        .tombol:hover {
            background: #523126;
        }

        .pesan {
            background: #e1efdf;
            color: #315b35;
            padding: 13px 16px;
            border-radius: 9px;
            margin-bottom: 20px;
        }

        .daftar-pelanggan {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(260px, 1fr));
            gap: 18px;
        }

        .pelanggan {
            background: white;
            border: 1px solid #ded2c2;
            border-radius: 13px;
            padding: 21px;
            box-shadow: 0 2px 6px rgba(60, 40, 25, 0.05);
        }

        .pelanggan h3 {
            font-size: 17px;
            margin-bottom: 15px;
        }

        .pelanggan p {
            font-size: 13px;
            color: #76685e;
            margin-bottom: 10px;
            line-height: 1.5;
        }

        .level {
            display: inline-block;
            padding: 5px 11px;
            border-radius: 20px;
            font-size: 11px;
            font-weight: bold;
        }

        .basic {
            background: #eee9df;
            color: #685b4d;
        }

        .gold {
            background: #f8edc9;
            color: #80631c;
        }

        .vip {
            background: #f1dcd8;
            color: #854b45;
        }

        .aksi {
            display: flex;
            gap: 9px;
            margin-top: 18px;
            align-items: center;
        }

        .edit {
            background: #eee5d9;
            color: #543a2d;
            text-decoration: none;
            padding: 8px 15px;
            border-radius: 7px;
            font-size: 12px;
        }

        .hapus {
            background: #f2dada;
            color: #8a3838;
            border: none;
            padding: 8px 15px;
            border-radius: 7px;
            font-size: 12px;
            cursor: pointer;
        }

        .hapus:hover {
            background: #e8c3c3;
        }

        .kosong {
            background: white;
            padding: 25px;
            border-radius: 12px;
            color: #76685e;
            border: 1px solid #ded2c2;
        }

        footer {
            text-align: center;
            padding: 25px;
            color: #87796e;
            font-size: 12px;
        }

        @media (max-width: 600px) {
            header {
                padding: 16px 20px;
            }

            .header-kanan {
                flex-wrap: wrap;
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

        <div class="header-kanan">
            <span>
                {{ Auth::user()->name }} |
                {{ ucfirst(Auth::user()->role) }}
            </span>

            <form action="{{ url('/logout') }}" method="POST">
                @csrf
                <button type="submit" class="logout">Logout</button>
            </form>
        </div>
    </header>

    <main>

        <div class="judul">
            <h2>Sistem Manajemen Venue & Olahraga</h2>
            <p>Kelola pelanggan, member, dan kebutuhan olahraga Wakanda Olahraga.</p>
        </div>

        <div class="statistik">
            <div class="stat-card">
                <p>Total Pelanggan</p>
                <h3>{{ count($pelanggan) }} Member</h3>
            </div>

            <div class="stat-card">
                <p>Jenis Keanggotaan</p>
                <h3>3 Level</h3>
            </div>

            <div class="stat-card">
                <p>Akun yang Login</p>
                <h3>{{ ucfirst(Auth::user()->role) }}</h3>
            </div>
        </div>

        @if (session('success'))
            <div class="pesan">
                {{ session('success') }}
            </div>
        @endif

        <div class="bagian-atas">
            <h3>Modul Pelanggan & Member</h3>

            <a href="{{ url('/pelanggan/tambah') }}" class="tombol">
                + Tambah Pelanggan
            </a>
        </div>

        <div class="daftar-pelanggan">

            @forelse ($pelanggan as $data)

                <div class="pelanggan">

                    <h3>{{ $data->nama }}</h3>

                    <p>Email: {{ $data->email }}</p>
                    <p>Telepon: {{ $data->telepon }}</p>
                    <p>Alamat: {{ $data->alamat }}</p>

                    <p>
                        Tingkat Member:
                        <span class="level {{ strtolower($data->level_member) }}">
                            {{ $data->level_member }}
                        </span>
                    </p>

                    <div class="aksi">

                        <a href="{{ url('/pelanggan/edit/' . $data->id) }}"
                           class="edit">
                            Edit
                        </a>

                        @if (Auth::user()->role == 'admin')

                            <form action="{{ url('/pelanggan/hapus/' . $data->id) }}"
                                  method="POST"
                                  onsubmit="return confirm('Yakin ingin menghapus pelanggan ini?')">

                                @csrf
                                @method('DELETE')

                                <button type="submit" class="hapus">
                                    Hapus
                                </button>

                            </form>

                        @endif

                    </div>
                </div>

            @empty

                <div class="kosong">
                    Belum ada data pelanggan.
                </div>

            @endforelse

        </div>

    </main>

    <footer>
        Sports Venue © {{ date('Y') }} - Sistem Manajemen Venue & Olahraga
    </footer>

</body>
</html>