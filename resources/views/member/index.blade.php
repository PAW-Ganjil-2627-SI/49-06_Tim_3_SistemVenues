@extends('layouts.app')

@section('title', 'Member - Wakanda Olahraga')

@section('content')

<section class="page-header">
    <div>
        <span class="badge">MODUL PELANGGAN &amp; MEMBER</span>
        <h1>Data Pelanggan &amp; Member</h1>
        <p>Kelola keanggotaan pelanggan Basic, Gold, dan VIP di Wakanda Olahraga.</p>
    </div>

    @if(in_array(auth()->user()->role, ['admin', 'petugas']))
        <a href="{{ route('member.create') }}" class="primary-button">
            + Tambah Member
        </a>
    @endif
</section>

<section class="content-card">
    <div class="toolbar">
        <form action="{{ route('member.index') }}" method="GET" class="filter-form">
            <input type="text" name="q" value="{{ request('q') }}" placeholder="Cari nama member...">
            <select name="tingkat">
                <option value="">Semua Tingkat</option>
                <option value="Basic" {{ request('tingkat') === 'Basic' ? 'selected' : '' }}>Basic</option>
                <option value="Gold" {{ request('tingkat') === 'Gold' ? 'selected' : '' }}>Gold</option>
                <option value="VIP" {{ request('tingkat') === 'VIP' ? 'selected' : '' }}>VIP</option>
            </select>
            <button type="submit" class="secondary-button">Filter</button>
            @if(request()->filled('q') || request()->filled('tingkat'))
                <a href="{{ route('member.index') }}" class="secondary-button">Reset</a>
            @endif
        </form>
    </div>

    <div class="table-wrapper">
        <table>
            <thead>
                <tr>
                    <th>Nama Member</th>
                    <th>Kontak</th>
                    <th>Tingkat</th>
                    <th>Aktif Sejak</th>
                    <th>Status</th>
                    <th>Aksi</th>
                </tr>
            </thead>
            <tbody>
                @forelse($data as $row)
                    @php
                        $tierPill = match ($row->tingkat) {
                            'VIP' => 'pill-peach',
                            'Gold' => 'pill-gold',
                            default => 'pill-neutral',
                        };
                    @endphp
                    <tr>
                        <td><strong>{{ $row->nama }}</strong></td>
                        <td>
                            <div>{{ $row->email ?: '-' }}</div>
                            <small style="color: var(--muted);">{{ $row->telepon ?: '' }}</small>
                        </td>
                        <td><span class="pill {{ $tierPill }}">{{ $row->tingkat }}</span></td>
                        <td>{{ $row->aktif_sejak }}</td>
                        <td>
                            <span class="pill {{ $row->status === 'Aktif' ? 'pill-green' : 'pill-neutral' }}">
                                {{ $row->status }}
                            </span>
                        </td>
                        <td>
                            <div class="table-actions">
                                @if(in_array(auth()->user()->role, ['admin', 'petugas']))
                                    <a href="{{ route('member.edit', $row->id) }}" class="secondary-button">
                                        Edit
                                    </a>
                                @endif

                                @if(auth()->user()->role === 'admin')
                                    <form action="{{ route('member.destroy', $row->id) }}"
                                          method="POST"
                                          onsubmit="return confirm('Hapus member ini?')">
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
                            Belum ada data member.
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    @include('partials.pagination', ['paginator' => $data])
</section>

@endsection
