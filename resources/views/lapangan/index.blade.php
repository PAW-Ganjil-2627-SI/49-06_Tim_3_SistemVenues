@extends('layouts.app')

@section('title', 'Lapangan - Wakanda Olahraga')

@section('content')

<section class="page-header">
    <div>
        <span class="badge">MODUL LAPANGAN</span>
        <h1>Status Lapangan &amp; Area</h1>
        <p>Kelola daftar venue, jenis permukaan, ukuran, tarif sewa, dan ketersediaan lapangan.</p>
    </div>

    @if(in_array(auth()->user()->role, ['admin', 'petugas']))
        <a href="{{ route('lapangan.create') }}" class="primary-button">
            + Tambah Lapangan
        </a>
    @endif
</section>

<section class="content-card">
    <div class="table-wrapper">
        <table>
            <thead>
                <tr>
                    <th>Nama Lapangan</th>
                    <th>Jenis Permukaan</th>
                    <th>Ukuran</th>
                    <th>Status</th>
                    <th>Tarif / Jam</th>
                    <th>Aksi</th>
                </tr>
            </thead>
            <tbody>
                @forelse($data as $row)
                    @php
                        $pillClass = match ($row->status) {
                            'Tersedia' => 'pill-green',
                            'Perawatan' => 'pill-gold',
                            default => 'pill-peach',
                        };
                    @endphp
                    <tr>
                        <td><strong>{{ $row->nama }}</strong></td>
                        <td>{{ $row->jenis_permukaan }}</td>
                        <td>{{ $row->ukuran }}</td>
                        <td><span class="pill {{ $pillClass }}">{{ $row->status }}</span></td>
                        <td>Rp{{ number_format($row->tarif_per_jam, 0, ',', '.') }}</td>
                        <td>
                            <div class="table-actions">
                                @if(in_array(auth()->user()->role, ['admin', 'petugas']))
                                    <a href="{{ route('lapangan.edit', $row->id) }}" class="secondary-button">
                                        Edit
                                    </a>
                                @endif

                                @if(auth()->user()->role === 'admin')
                                    <form action="{{ route('lapangan.destroy', $row->id) }}"
                                          method="POST"
                                          onsubmit="return confirm('Hapus lapangan ini?')">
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
                            Belum ada data lapangan.
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    @include('partials.pagination', ['paginator' => $data])
</section>

@endsection
