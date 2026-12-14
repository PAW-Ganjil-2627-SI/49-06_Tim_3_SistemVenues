@extends('layouts.app')

@section('title', 'Dashboard - Wakanda Olahraga')

@section('content')

<section class="dashboard-hero">
    <h1>Sistem Manajemen Venue &amp; Olahraga</h1>
    <p>Kelola lapangan, sewa alat, pelanggan, dan pelatih Wakanda Olahraga</p>
</section>

<section class="kpi-grid">
    <a href="{{ route('lapangan.index') }}" class="kpi-card">
        <span class="kpi-icon" aria-hidden="true">
            <svg width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round">
                <rect x="2" y="5" width="20" height="14" rx="2"></rect>
                <line x1="12" y1="5" x2="12" y2="19"></line>
                <circle cx="12" cy="12" r="2.5"></circle>
                <path d="M2 9h3v6H2"></path>
                <path d="M22 9h-3v6h3"></path>
            </svg>
        </span>
        <div class="kpi-body">
            <div class="kpi-label">Total Lapangan</div>
            <div class="kpi-value">{{ $totalLapangan }} Lapangan</div>
        </div>
    </a>

    <a href="{{ route('perlengkapan.index') }}" class="kpi-card">
        <span class="kpi-icon" aria-hidden="true">
            <svg width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round">
                <circle cx="9" cy="8" r="4.5"></circle>
                <path d="M9 12.5V21"></path>
                <circle cx="17.5" cy="16.5" r="3.5"></circle>
                <path d="M15.2 14.2a5 5 0 0 1 4.6 4.6"></path>
            </svg>
        </span>
        <div class="kpi-body">
            <div class="kpi-label">Alat Olahraga</div>
            <div class="kpi-value">{{ $totalUnitAlat }} Unit</div>
            <div class="kpi-sub">Tersedia</div>
        </div>
    </a>

    <a href="{{ route('member.index') }}" class="kpi-card">
        <span class="kpi-icon" aria-hidden="true">
            <svg width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round">
                <path d="M16 21v-2a4 4 0 0 0-4-4H6a4 4 0 0 0-4 4v2"></path>
                <circle cx="9" cy="7" r="3.5"></circle>
                <path d="M22 21v-2a4 4 0 0 0-3-3.87"></path>
                <path d="M16 3.13a3.5 3.5 0 0 1 0 6.74"></path>
            </svg>
        </span>
        <div class="kpi-body">
            <div class="kpi-label">Member Aktif</div>
            <div class="kpi-value">{{ $totalMemberAktif }} Pelanggan</div>
            <div class="kpi-sub">Basic/Gold/VIP</div>
        </div>
    </a>

    <a href="{{ route('instruktur.index') }}" class="kpi-card">
        <span class="kpi-icon" aria-hidden="true">
            <svg width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round">
                <path d="M16 21v-2a4 4 0 0 0-4-4H5a4 4 0 0 0-4 4v2"></path>
                <circle cx="8.5" cy="7" r="3.5"></circle>
                <polyline points="17 11 19 13 23 9"></polyline>
            </svg>
        </span>
        <div class="kpi-body">
            <div class="kpi-label">Instruktur Aktif</div>
            <div class="kpi-value">{{ $totalInstrukturAktif }} Pelatih</div>
        </div>
    </a>
</section>

<section class="modules-grid">
    {{-- Card 1: Status Lapangan & Area --}}
    <article class="module-card">
        <div class="module-card-header">
            <div class="module-card-title">
                <span class="module-card-icon" aria-hidden="true">
                    <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round">
                        <rect x="2" y="5" width="20" height="14" rx="2"></rect>
                        <line x1="12" y1="5" x2="12" y2="19"></line>
                        <circle cx="12" cy="12" r="2.5"></circle>
                    </svg>
                </span>
                <span>Status Lapangan &amp; Area</span>
            </div>
            <a href="{{ route('lapangan.index') }}" class="module-card-link">Kelola</a>
        </div>

        <div class="module-list">
            @forelse ($lapanganTerkini as $lapangan)
                @php
                    $lapanganPill = match ($lapangan->status) {
                        'Tersedia' => 'pill-green',
                        'Perawatan' => 'pill-gold',
                        default => 'pill-peach',
                    };
                @endphp
                <div class="module-row">
                    <div class="module-row-left">
                        <div>
                            <div class="row-title">{{ $lapangan->nama }}</div>
                            <div class="row-sub">{{ $lapangan->jenis_permukaan }} | {{ $lapangan->ukuran }}</div>
                        </div>
                    </div>
                    <span class="pill {{ $lapanganPill }}">{{ $lapangan->status }}</span>
                </div>
            @empty
                <div class="module-row">
                    <div class="row-sub">Belum ada data lapangan.</div>
                </div>
            @endforelse
        </div>
    </article>

    {{-- Card 2: Rental Alat Terkini --}}
    <article class="module-card">
        <div class="module-card-header">
            <div class="module-card-title">
                <span class="module-card-icon" aria-hidden="true">
                    <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round">
                        <circle cx="9" cy="8" r="4.5"></circle>
                        <path d="M9 12.5V21"></path>
                        <circle cx="17.5" cy="16.5" r="3.5"></circle>
                    </svg>
                </span>
                <span>Rental Alat Terkini</span>
            </div>
            <a href="{{ route('perlengkapan.index') }}" class="module-card-link">Kelola</a>
        </div>

        <div class="module-list">
            @forelse ($alatTerkini as $alat)
                @php
                    $statusLabel = $alat->stok_disewa > 0
                        ? $alat->stok_disewa . ' Disewa'
                        : $alat->stok_tersedia . ' Tersedia';
                @endphp
                <div class="module-row">
                    <div class="module-row-left">
                        <div>
                            <div class="row-title">{{ $alat->nama }}</div>
                            <div class="row-sub">
                                {{ $alat->merek ? 'Merek ' . $alat->merek : $alat->kategori }} | Kondisi {{ $alat->kondisi }}
                            </div>
                        </div>
                    </div>
                    <span class="pill pill-peach">{{ $statusLabel }}</span>
                </div>
            @empty
                <div class="module-row">
                    <div class="row-sub">Belum ada data alat olahraga.</div>
                </div>
            @endforelse
        </div>
    </article>

    {{-- Card 3: Modul Pelanggan & Member --}}
    <article class="module-card">
        <div class="module-card-header">
            <div class="module-card-title">
                <span class="module-card-icon" aria-hidden="true">
                    <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round">
                        <path d="M16 21v-2a4 4 0 0 0-4-4H6a4 4 0 0 0-4 4v2"></path>
                        <circle cx="9" cy="7" r="3.5"></circle>
                        <path d="M22 21v-2a4 4 0 0 0-3-3.87"></path>
                        <path d="M16 3.13a3.5 3.5 0 0 1 0 6.74"></path>
                    </svg>
                </span>
                <span>Modul Pelanggan &amp; Member</span>
            </div>
            <a href="{{ route('member.index') }}" class="module-card-link">Kelola</a>
        </div>

        <div class="module-list">
            @forelse ($memberTerkini as $member)
                @php
                    $memberPill = match ($member->tingkat) {
                        'VIP' => 'pill-peach',
                        'Gold' => 'pill-gold',
                        default => 'pill-neutral',
                    };
                @endphp
                <div class="module-row">
                    <div class="module-row-left">
                        <span class="row-avatar" aria-hidden="true">
                            <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round">
                                <path d="M20 21v-2a4 4 0 0 0-4-4H8a4 4 0 0 0-4 4v2"></path>
                                <circle cx="12" cy="7" r="4"></circle>
                            </svg>
                        </span>
                        <div>
                            <div class="row-title">{{ $member->nama }}</div>
                            <div class="row-sub">Tingkat: {{ $member->tingkat }} | Aktif sejak {{ $member->aktif_sejak }}</div>
                        </div>
                    </div>
                    <span class="pill {{ $memberPill }}">{{ $member->tingkat }}</span>
                </div>
            @empty
                <div class="module-row">
                    <div class="row-sub">Belum ada data member.</div>
                </div>
            @endforelse
        </div>
    </article>

    {{-- Card 4: Modul Instruktur & Coach --}}
    <article class="module-card">
        <div class="module-card-header">
            <div class="module-card-title">
                <span class="module-card-icon" aria-hidden="true">
                    <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round">
                        <path d="M16 21v-2a4 4 0 0 0-4-4H6a4 4 0 0 0-4 4v2"></path>
                        <circle cx="9" cy="7" r="3.5"></circle>
                        <path d="M22 21v-2a4 4 0 0 0-3-3.87"></path>
                        <path d="M16 3.13a3.5 3.5 0 0 1 0 6.74"></path>
                    </svg>
                </span>
                <span>Modul Instruktur &amp; Coach</span>
            </div>
            <a href="{{ route('instruktur.index') }}" class="module-card-link">Kelola</a>
        </div>

        <div class="module-list">
            @forelse ($instrukturTerkini as $instruktur)
                @php
                    $infoDepan = ($loop->first && $instruktur->lisensi)
                        ? 'Lisensi: ' . $instruktur->lisensi
                        : ($instruktur->jadwal ?: ($instruktur->lisensi ? 'Lisensi: ' . $instruktur->lisensi : 'Tersedia'));
                    $instrukturPill = $instruktur->status === 'Aktif' ? 'pill-green' : 'pill-neutral';
                @endphp
                <div class="module-row">
                    <div class="module-row-left">
                        <span class="row-avatar" aria-hidden="true">
                            <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round">
                                <path d="M20 21v-2a4 4 0 0 0-4-4H8a4 4 0 0 0-4 4v2"></path>
                                <circle cx="12" cy="7" r="4"></circle>
                            </svg>
                        </span>
                        <div>
                            <div class="row-title">{{ $instruktur->nama }}</div>
                            <div class="row-sub">{{ $infoDepan }} | {{ $instruktur->spesialisasi }}</div>
                        </div>
                    </div>
                    <span class="pill {{ $instrukturPill }}">{{ $instruktur->status }}</span>
                </div>
            @empty
                <div class="module-row">
                    <div class="row-sub">Belum ada data instruktur.</div>
                </div>
            @endforelse
        </div>
    </article>
</section>

@endsection
