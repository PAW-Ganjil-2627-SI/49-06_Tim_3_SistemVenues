@extends('layouts.app')

@section('title', 'Instruktur - Wakanda Olahraga')

@section('content')

<section class="page-header">
    <div>
        <span class="badge">MODUL INSTRUKTUR &amp; COACH</span>
        <h1>Data Instruktur &amp; Coach</h1>
        <p>Kelola daftar pelatih, lisensi sertifikasi, jadwal sesi, dan spesialisasi olahraga.</p>
    </div>

    @if(in_array(auth()->user()->role, ['admin', 'petugas']))
        <a href="{{ route('instruktur.create') }}" class="primary-button">
            + Tambah Instruktur
        </a>
    @endif
</section>

<section class="content-card">
    <div class="table-wrapper">
        <table>
            <thead>
                <tr>
                    <th>Nama Instruktur</th>
                    <th>Lisensi</th>
                    <th>Spesialisasi</th>
                    <th>Jadwal</th>
                    <th>Status</th>
                    <th>Aksi</th>
                </tr>
            </thead>
            <tbody>
                @forelse($data as $row)
                    <tr>
                        <td><strong>{{ $row->nama }}</strong></td>
                        <td>{{ $row->lisensi ?: '-' }}</td>
                        <td>{{ $row->spesialisasi }}</td>
                        <td>{{ $row->jadwal ?: '-' }}</td>
                        <td>
                            <span class="pill {{ $row->status === 'Aktif' ? 'pill-green' : 'pill-neutral' }}">
                                {{ $row->status }}
                            </span>
                        </td>
                        <td>
                            <div class="table-actions">
                                @if(in_array(auth()->user()->role, ['admin', 'petugas']))
                                    <a href="{{ route('instruktur.edit', $row->id) }}" class="secondary-button">
                                        Edit
                                    </a>
                                @endif

                                @if(auth()->user()->role === 'admin')
                                    <form action="{{ route('instruktur.destroy', $row->id) }}"
                                          method="POST"
                                          onsubmit="return confirm('Hapus instruktur ini?')">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="delete-button">Hapus</button>
                                    </form>
                                @endif
                            </div>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="6" style="text-align:center; padding:28px;">
                            Belum ada data instruktur.
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    @include('partials.pagination', ['paginator' => $data])
</section>

@endsection
