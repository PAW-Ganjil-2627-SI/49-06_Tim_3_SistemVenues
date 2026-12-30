@extends('layouts.app')

@section('title', 'Alat & Rental - Wakanda Olahraga')

@section('content')

<section class="page-header">
    <div>
        <span class="badge">MODUL ALAT &amp; RENTAL</span>
        <h1>Master Perlengkapan Olahraga</h1>
        <p>Kelola stok alat olahraga, merek, kondisi, dan tarif sewa harian.</p>
    </div>

    @if(in_array(auth()->user()->role, ['admin', 'petugas']))
        <a href="{{ route('perlengkapan.create') }}" class="primary-button">
            + Tambah Perlengkapan
        </a>
    @endif
</section>

<section class="content-card">
    <div class="table-wrapper">
        <table>
            <thead>
                <tr>
                    <th>Perlengkapan</th>
                    <th>Merek</th>
                    <th>Kategori</th>
                    <th>Lapangan Peruntukan</th>
                    <th>Kondisi</th>
                    <th>Stok</th>
                    <th>Tarif / Hari</th>
                    <th>Aksi</th>
                </tr>
            </thead>
            <tbody>
                @forelse($data as $row)
                    <tr>
                        <td><strong>{{ $row->nama }}</strong></td>
                        <td>{{ $row->merek ?: '-' }}</td>
                        <td>{{ $row->kategori }}</td>
                        <td>
                            @if($row->lapangan)
                                {{ $row->lapangan->nama }}
                            @else
                                <span class="pill pill-neutral">Alat umum</span>
                            @endif
                        </td>
                        <td>
                            <span class="pill {{ $row->kondisi === 'Baik' ? 'pill-green' : 'pill-gold' }}">
                                {{ $row->kondisi }}
                            </span>
                        </td>
                        <td>
                            <span class="pill pill-peach">{{ $row->stok_tersedia }} Tersedia</span>
                            @if($row->stok_disewa > 0)
                                <span class="pill pill-neutral">{{ $row->stok_disewa }} Disewa</span>
                            @endif
                        </td>
                        <td>Rp{{ number_format($row->tarif, 0, ',', '.') }}</td>
                        <td>
                            <div class="table-actions">
                                @if(in_array(auth()->user()->role, ['admin', 'petugas']))
                                    <a href="{{ route('perlengkapan.edit', $row->id) }}" class="secondary-button">
                                        Edit
                                    </a>
                                @endif

                                @if(auth()->user()->role === 'admin')
                                    <form action="{{ route('perlengkapan.destroy', $row->id) }}"
                                          method="POST"
                                          onsubmit="return confirm('Hapus perlengkapan ini?')">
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
                        <td colspan="7" style="text-align:center; padding:28px;">
                            Belum ada data perlengkapan.
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    @include('partials.pagination', ['paginator' => $data])
</section>

@endsection
