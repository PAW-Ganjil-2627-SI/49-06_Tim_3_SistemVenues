<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Wakanda Olahraga - Sistem Manajemen Venue & Olahraga')</title>
    <link rel="stylesheet" href="{{ asset('css/style.css') }}">
</head>
<body>

<header class="navbar">
    <div class="nav-content">
        <a href="{{ route('dashboard') }}" class="brand">
            <span class="brand-title">Wakanda Olahraga</span>
        </a>

        @auth
            <div class="nav-right">
                <nav class="nav-links" aria-label="Navigasi Utama">
                    <a href="{{ route('dashboard') }}"
                       class="{{ request()->routeIs('dashboard') ? 'active' : '' }}">
                        Dashboard
                    </a>
                    <a href="{{ route('lapangan.index') }}"
                       class="{{ request()->routeIs('lapangan.*') ? 'active' : '' }}">
                        Lapangan
                    </a>
                    <a href="{{ route('perlengkapan.index') }}"
                       class="{{ request()->routeIs('perlengkapan.*') ? 'active' : '' }}">
                        Alat &amp; Rental
                    </a>
                    <a href="{{ route('member.index') }}"
                       class="{{ request()->routeIs('member.*') ? 'active' : '' }}">
                        Member
                    </a>
                    <a href="{{ route('instruktur.index') }}"
                       class="{{ request()->routeIs('instruktur.*') ? 'active' : '' }}">
                        Instruktur
                    </a>
                </nav>

                <div class="user-menu" id="userMenu">
                    <button type="button"
                            class="user-trigger"
                            id="userMenuButton"
                            aria-expanded="false"
                            aria-haspopup="true">
                        <span>{{ auth()->user()->name }}</span>
                        <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                            <polyline points="6 9 12 15 18 9"></polyline>
                        </svg>
                    </button>

                    <div class="user-dropdown" id="userDropdown">
                        <div class="user-dropdown-header">
                            <div class="user-dropdown-name">{{ auth()->user()->name }}</div>
                            <div class="user-dropdown-meta">
                                {{ auth()->user()->email }} &middot; {{ ucfirst(auth()->user()->role) }}
                            </div>
                        </div>

                        <form action="{{ route('logout') }}" method="POST">
                            @csrf
                            <button type="submit" class="logout-btn">Logout</button>
                        </form>
                    </div>
                </div>
            </div>
        @endauth
    </div>
</header>

<main class="container">
    @if (session('success'))
        <div class="alert-success">
            {{ session('success') }}
        </div>
    @endif

    @if ($errors->any())
        <div class="alert-error">
            <ul>
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    @yield('content')
</main>

<footer>
    <span>Wakanda Olahraga &middot; Sistem Manajemen Venue &amp; Olahraga</span>
    <strong>ERLANGGA PRASETYA</strong>
</footer>

<script>
    (function () {
        const menu = document.getElementById('userMenu');
        const button = document.getElementById('userMenuButton');
        if (!menu || !button) return;

        button.addEventListener('click', function (event) {
            event.stopPropagation();
            const isOpen = menu.classList.toggle('open');
            button.setAttribute('aria-expanded', isOpen ? 'true' : 'false');
        });

        document.addEventListener('click', function (event) {
            if (!menu.contains(event.target)) {
                menu.classList.remove('open');
                button.setAttribute('aria-expanded', 'false');
            }
        });
    })();
</script>

</body>
</html>
