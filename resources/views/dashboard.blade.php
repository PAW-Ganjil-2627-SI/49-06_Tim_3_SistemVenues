@extends('layouts.app')

<<<<<<< HEAD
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

=======
@section('header', 'Sistem Pengelolaan Gym OrangHebat')
@section('description', 'Kelola SDM pelatih yang tersedia di GYM')

@section('content')
    <div class="grid grid-cols-1 md:grid-cols-3 gap-6 mb-8">
        <div class="bg-white rounded-xl shadow-sm border border-linen-200 p-5 flex items-center gap-4">
            <div class="w-12 h-12 bg-golden-chestnut-100 rounded-full flex items-center justify-center text-golden-chestnut-700">
                <i data-lucide="users"></i>
            </div>
            <div>
                <p class="text-sm text-toffee-brown-600 font-semibold">Total Instruktur</p>
                <p class="text-2xl font-bold text-espresso-900">{{ $totalPelatih }} Pelatih</p>
            </div>
        </div>
        <div class="bg-white rounded-xl shadow-sm border border-linen-200 p-5 flex items-center gap-4">
            <div class="w-12 h-12 bg-desert-sand-100 rounded-full flex items-center justify-center text-desert-sand-700">
                <i data-lucide="award"></i>
            </div>
            <div>
                <p class="text-sm text-toffee-brown-600 font-semibold">Keahlian Tersertifikasi</p>
                <p class="text-2xl font-bold text-espresso-900">12 Cabang</p>
            </div>
        </div>
        <div class="bg-white rounded-xl shadow-sm border border-linen-200 p-5 flex items-center gap-4">
            <div class="w-12 h-12 bg-espresso-100 rounded-full flex items-center justify-center text-espresso-600">
                <i data-lucide="user-check"></i>
            </div>
            <div>
                <p class="text-sm text-toffee-brown-600 font-semibold">Tersedia Saat Ini</p>
                <p class="text-2xl font-bold text-espresso-900">{{ $totalPelatihAktif }} Pelatih</p>
            </div>
        </div>
    </div>

    <div class="grid md:grid-cols-2 gap-8">
        <div class="bg-white rounded-2xl shadow-sm border border-linen-200 p-4">
            <h3 class="text-lg font-bold mb-5 flex items-center gap-2 text-espresso-900">
                <i data-lucide="users" class="text-golden-chestnut-600"></i> Pelatih Tersedia di Venue
            </h3>
            <div class="space-y-4">
                @foreach ( $pelatihAktif as $pelatih)
                <div class="flex items-center gap-4 p-4 rounded-lg bg-linen-50 border border-linen-200">
                    <div class="w-12 h-12 bg-golden-chestnut-100 rounded-full flex items-center justify-center text-golden-chestnut-700">
                        <i data-lucide="user"></i>
                    </div>
                    <div>
                        <h4 class="font-bold text-espresso-900">{{ htmlspecialchars($pelatih->nama_pelatih) }}</h4>
                        <p class="text-sm text-toffee-brown-600">Lisensi: <span class="font-mono text-golden-chestnut-600">{{ htmlspecialchars($pelatih->lisensi) }}</span> | {{ htmlspecialchars($pelatih->cabang_olahraga) }}</p>
                    </div>
                </div>
                @endforeach
            </div>
        </div>

        <div class="bg-white rounded-2xl shadow-sm border border-linen-200 p-4">
            <h3 class="text-lg font-bold mb-5 flex items-center gap-2 text-espresso-900">
                <i data-lucide="clipboard-list" class="text-toffee-brown-600"></i> Sedang Disewa
            </h3>
            <ul class="divide-y divide-linen-200">
                <li class="py-4 flex justify-between items-center">
                    <div>
                        <p class="font-bold text-espresso-900">Rian Hidayat</p>
                        <p class="text-sm text-toffee-brown-600 flex items-center gap-1 mt-1">
                            <i data-lucide="clock" class="w-3 h-3"></i> 10:00 - 11:30 | Personal Training
                        </p>
                    </div>
                    <span class="bg-toffee-brown-100 text-toffee-brown-900 text-xs px-3 py-1 rounded-full font-semibold">Aktif</span>
                </li>
                <li class="py-4 flex justify-between items-center">
                    <div>
                        <p class="font-bold text-espresso-900">Deni Setiawan</p>
                        <p class="text-sm text-toffee-brown-600 flex items-center gap-1 mt-1">
                            <i data-lucide="clock" class="w-3 h-3"></i> 13:00 - 14:00 | Personal Training
                        </p>
                    </div>
                    <span class="bg-toffee-brown-100 text-toffee-brown-900 text-xs px-3 py-1 rounded-full font-semibold">Aktif</span>
                </li>
            </ul>
        </div>
    </div>
>>>>>>> 7604f517acbcf226082e6a943330c5a7170696d0
@endsection
