<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Manajemen Lapangan - Sistem Venues</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        body {
            background-color: #FAF6F0;
            color: #2B1E1A;
        }
        .navbar-venue {
            background-color: #2B1E1A;
        }
        .panel-box {
            background-color: #FFFFFF;
            border: 1px solid #E6DDD2;
            border-radius: 14px;
            padding: 20px;
        }
        .btn-venue {
            background-color: #2B1E1A;
            color: #FAF6F0;
            border: none;
        }
        .btn-venue:hover {
            background-color: #412F29;
            color: #FAF6F0;
        }
    </style>
</head>
<body>
    <nav class="navbar navbar-venue px-4 py-3 mb-4">
        <div class="container d-flex justify-content-between align-items-center">
            <span class="navbar-brand text-white fw-bold mb-0">Sistem Manajemen Venues</span>

            <div class="d-flex align-items-center gap-3">
                <span class="text-light small">{{ auth()->user()->name ?? 'User' }}</span>
                <span class="badge bg-secondary text-uppercase">{{ auth()->user()->role ?? 'staff' }}</span>
                <form action="{{ route('logout') }}" method="POST" class="d-inline m-0">
                    @csrf
                    <button type="submit" class="btn btn-outline-light btn-sm">Logout</button>
                </form>
            </div>
        </div>
    </nav>

    <div class="container pb-5">
        @if (session('success'))
            <div class="alert alert-success alert-dismissible fade show" role="alert">
                {{ session('success') }}
                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
            </div>
        @endif

        @if ($errors->any())
            <div class="alert alert-danger">
                <ul class="mb-0 small">
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <div class="row g-3 mb-4">
            <div class="col-md-4">
                <div class="panel-box">
                    <div class="text-muted small">Total Lapangan</div>
                    <div class="fs-3 fw-bold">{{ $lapangans->count() }}</div>
                </div>
            </div>
            <div class="col-md-4">
                <div class="panel-box">
                    <div class="text-muted small">Tersedia</div>
                    <div class="fs-3 fw-bold text-success">{{ $lapangans->where('status', 'Tersedia')->count() }}</div>
                </div>
            </div>
            <div class="col-md-4">
                <div class="panel-box">
                    <div class="text-muted small">Perbaikan / Tidak Aktif</div>
                    <div class="fs-3 fw-bold text-warning">{{ $lapangans->where('status', '!=', 'Tersedia')->count() }}</div>
                </div>
            </div>
        </div>

        @if (auth()->user()?->isAdmin())
            <div class="panel-box mb-4">
                <h5 class="fw-bold mb-3">+ Tambah Data Lapangan Baru</h5>

                <form action="{{ route('lapangan.store') }}" method="POST">
                    @csrf
                    <div class="row g-3">
                        <div class="col-md-4">
                            <label for="nama" class="form-label small fw-semibold">Nama Lapangan</label>
                            <input id="nama" type="text" name="nama" value="{{ old('nama') }}" class="form-control" required>
                        </div>

                        <div class="col-md-4">
                            <label for="kategori" class="form-label small fw-semibold">Kategori</label>
                            <select id="kategori" name="kategori" class="form-select" required>
                                <option value="Indoor" {{ old('kategori') === 'Indoor' ? 'selected' : '' }}>Indoor</option>
                                <option value="Outdoor" {{ old('kategori') === 'Outdoor' ? 'selected' : '' }}>Outdoor</option>
                            </select>
                        </div>

                        <div class="col-md-4">
                            <label for="jenis" class="form-label small fw-semibold">Jenis Lapangan</label>
                            <input id="jenis" type="text" name="jenis" value="{{ old('jenis') }}" class="form-control" required>
                        </div>

                        <div class="col-md-4">
                            <label for="panjang" class="form-label small fw-semibold">Panjang (m)</label>
                            <input id="panjang" type="number" step="0.01" name="panjang" value="{{ old('panjang') }}" class="form-control" required>
                        </div>

                        <div class="col-md-4">
                            <label for="lebar" class="form-label small fw-semibold">Lebar (m)</label>
                            <input id="lebar" type="number" step="0.01" name="lebar" value="{{ old('lebar') }}" class="form-control" required>
                        </div>

                        <div class="col-md-4">
                            <label for="status" class="form-label small fw-semibold">Status</label>
                            <select id="status" name="status" class="form-select" required>
                                <option value="Tersedia" {{ old('status') === 'Tersedia' ? 'selected' : '' }}>Tersedia</option>
                                <option value="Perbaikan" {{ old('status') === 'Perbaikan' ? 'selected' : '' }}>Perbaikan</option>
                                <option value="Tidak Aktif" {{ old('status') === 'Tidak Aktif' ? 'selected' : '' }}>Tidak Aktif</option>
                            </select>
                        </div>

                        <div class="col-12">
                            <button type="submit" class="btn btn-venue w-100 py-2 fw-semibold">Simpan Lapangan</button>
                        </div>
                    </div>
                </form>
            </div>
        @endif

        <div class="panel-box">
            <h5 class="fw-bold mb-3">Daftar Lapangan</h5>
            <div class="table-responsive">
                <table class="table align-middle mb-0">
                    <thead>
                        <tr class="text-muted small">
                            <th>Nama</th>
                            <th>Kategori</th>
                            <th>Jenis</th>
                            <th>Ukuran (P x L)</th>
                            <th>Status</th>
                            <th class="text-end">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($lapangans as $item)
                            <tr>
                                <td class="fw-semibold">{{ $item->nama }}</td>
                                <td>{{ $item->kategori }}</td>
                                <td>{{ $item->jenis }}</td>
                                <td>{{ $item->panjang }} m x {{ $item->lebar }} m</td>
                                <td>
                                    <span class="badge {{ $item->status === 'Tersedia' ? 'bg-success' : 'bg-warning text-dark' }}">
                                        {{ $item->status }}
                                    </span>
                                </td>
                                <td class="text-end">
                                    <a href="{{ route('lapangan.edit', $item->id) }}" class="btn btn-sm btn-outline-dark">Edit</a>

                                    @if (auth()->user()?->isAdmin())
                                        <form action="{{ route('lapangan.destroy', $item->id) }}" method="POST" class="d-inline" onsubmit="return confirm('Hapus data lapangan ini?')">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="btn btn-sm btn-outline-danger">Hapus</button>
                                        </form>
                                    @endif
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>