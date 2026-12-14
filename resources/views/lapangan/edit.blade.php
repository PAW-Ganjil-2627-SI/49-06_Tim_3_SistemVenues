<<<<<<< HEAD
@extends('layouts.app')

@section('title', 'Edit Lapangan - Wakanda Olahraga')

@section('content')
<section class="page-header">
    <div>
        <span class="badge">MODUL LAPANGAN</span>
        <h1>Edit Lapangan</h1>
    </div>
    <a href="{{ route('lapangan.index') }}" class="back-button">&larr; Kembali</a>
</section>

<section class="content-card">
    <form action="{{ route('lapangan.update', $lapangan->id) }}" method="POST">
        @csrf
        @method('PUT')
        @include('lapangan._form', ['lapangan' => $lapangan])
        <button type="submit" class="primary-button">Update Data</button>
    </form>
</section>
@endsection
=======
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Lapangan - Sistem Venues</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js" rel="stylesheet">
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
            padding: 24px;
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
            <a href="{{ route('lapangan.index') }}" class="navbar-brand text-white fw-bold mb-0 text-decoration-none">
                Sistem Manajemen Venues
            </a>
            <form action="{{ route('logout') }}" method="POST" class="d-inline m-0">
                @csrf
                <button type="submit" class="btn btn-outline-light btn-sm">Logout</button>
            </form>
        </div>
    </nav>

    <div class="container pb-5">
        <div class="panel-box mx-auto" style="max-width: 720px;">
            <h5 class="fw-bold mb-3">Edit Data Lapangan</h5>

            @if ($errors->any())
                <div class="alert alert-danger">
                    <ul class="mb-0 small">
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            <form action="{{ route('lapangan.update', $lapangan->id) }}" method="POST">
                @csrf
                @method('PUT')
                <div class="row g-3">
                    <div class="col-md-6">
                        <label for="nama" class="form-label small fw-semibold">Nama Lapangan</label>
                        <input id="nama" type="text" name="nama" value="{{ old('nama', $lapangan->nama) }}" class="form-control" required>
                    </div>

                    <div class="col-md-6">
                        <label for="kategori" class="form-label small fw-semibold">Kategori</label>
                        <select id="kategori" name="kategori" class="form-select" required>
                            <option value="Indoor" {{ old('kategori', $lapangan->kategori) === 'Indoor' ? 'selected' : '' }}>Indoor</option>
                            <option value="Outdoor" {{ old('kategori', $lapangan->kategori) === 'Outdoor' ? 'selected' : '' }}>Outdoor</option>
                        </select>
                    </div>

                    <div class="col-md-6">
                        <label for="jenis" class="form-label small fw-semibold">Jenis Lapangan</label>
                        <input id="jenis" type="text" name="jenis" value="{{ old('jenis', $lapangan->jenis) }}" class="form-control" required>
                    </div>

                    <div class="col-md-6">
                        <label for="status" class="form-label small fw-semibold">Status</label>
                        <select id="status" name="status" class="form-select" required>
                            <option value="Tersedia" {{ old('status', $lapangan->status) === 'Tersedia' ? 'selected' : '' }}>Tersedia</option>
                            <option value="Perbaikan" {{ old('status', $lapangan->status) === 'Perbaikan' ? 'selected' : '' }}>Perbaikan</option>
                            <option value="Tidak Aktif" {{ old('status', $lapangan->status) === 'Tidak Aktif' ? 'selected' : '' }}>Tidak Aktif</option>
                        </select>
                    </div>

                    <div class="col-md-6">
                        <label for="panjang" class="form-label small fw-semibold">Panjang (m)</label>
                        <input id="panjang" type="number" step="0.01" name="panjang" value="{{ old('panjang', $lapangan->panjang) }}" class="form-control" required>
                    </div>

                    <div class="col-md-6">
                        <label for="lebar" class="form-label small fw-semibold">Lebar (m)</label>
                        <input id="lebar" type="number" step="0.01" name="lebar" value="{{ old('lebar', $lapangan->lebar) }}" class="form-control" required>
                    </div>

                    <div class="col-12 d-flex gap-2 mt-2">
                        <button type="submit" class="btn btn-venue px-4 py-2 fw-semibold">Simpan Perubahan</button>
                        <a href="{{ route('lapangan.index') }}" class="btn btn-outline-secondary px-4 py-2">Batal</a>
                    </div>
                </div>
            </form>
        </div>
    </div>
</body>
</html>
>>>>>>> 7604f517acbcf226082e6a943330c5a7170696d0
