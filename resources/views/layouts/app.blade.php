<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'SisaBagi') — Penyelamatan Makanan Surplus Kampus</title>
    <link rel="stylesheet" href="{{ asset('css/sisabagi.css') }}">
</head>
<body>
    <header class="site-header">
        <div class="container">
            <nav class="navbar" aria-label="Navigasi utama">
                <a class="brand" href="{{ route('home') }}">
                    <span class="brand-mark" aria-hidden="true">
                        <svg width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round">
                            <path d="M11 20A7 7 0 0 1 9.8 6.1C15.5 5 17 4.48 19 2c1 2 2 4.18 2 8 0 5.5-4.78 10-10 10Z"/>
                            <path d="M2 21c0-3 1.85-5.36 5.08-6C9.5 14.52 12 13 13 12"/>
                        </svg>
                    </span>
                    <span>
                        SisaBagi
                        <small>{{ config('app.sisabagi.kampus') }}</small>
                    </span>
                </a>

                <button class="nav-toggle" type="button" data-nav-toggle aria-label="Buka menu">☰ Menu</button>

                <div class="nav-links" data-nav-links>
                    <a href="{{ route('tawaran.index') }}" class="{{ request()->routeIs('home', 'tawaran.index', 'tawaran.show') ? 'active' : '' }}">Tawaran</a>
                    <a href="{{ route('pemesanan.cek') }}" class="{{ request()->routeIs('pemesanan.*') ? 'active' : '' }}">Cek Pesanan</a>
                    <a href="{{ route('dashboard.penjual') }}" class="{{ request()->routeIs('dashboard.penjual', 'tawaran.edit') ? 'active' : '' }}">Dasbor Penjual</a>
                    <a href="{{ route('dashboard.dampak') }}" class="{{ request()->routeIs('dashboard.dampak') ? 'active' : '' }}">Dampak</a>
                    <a href="{{ route('admin.index') }}" class="{{ request()->routeIs('admin.*') ? 'active' : '' }}">Admin</a>
                    <a href="{{ route('tawaran.create') }}" class="nav-cta">+ Unggah Surplus</a>
                </div>
            </nav>
        </div>
    </header>

    <main class="page-main">
        <div class="container">
            @include('partials.flash')
            @yield('content')
        </div>
    </main>

    <footer class="site-footer">
        <div class="container footer-inner">
            <div>
                <strong>SisaBagi</strong> — Platform Penyelamatan Makanan Surplus Kantin &amp; Warung Sekitar Kampus.<br>
                Disusun oleh Kelompok 9 (Mutmainnah, Muhammad Taufiq, Muhammad Fadhil Saharuddin) · Teknik Informatika FST UIN Alauddin Makassar (2026).
            </div>
            <div class="text-small">
                Pengambilan langsung di lokasi (<em>self pickup</em>) · Pembayaran tunai/transfer di tempat · Tanpa akun.
            </div>
        </div>
    </footer>

    <script src="{{ asset('js/sisabagi.js') }}"></script>
</body>
</html>
