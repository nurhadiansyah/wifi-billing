<!DOCTYPE html>
<html lang="id" data-theme="light">
<head>
    <meta charset="utf-8">
    <meta name="facebook-domain-verification" content="al381mqe2w3cz7li3fjf6pmltk8xi5">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="description" content="@yield('meta_description', 'DreamNet Indonesia (CV Laju Bersama Makmur) menyediakan layanan internet fiber tanpa kuota di Makassar dengan pembayaran tagihan otomatis.')">
    <meta name="author" content="DreamNet Indonesia">
    <title>@yield('title', 'DreamNet Indonesia | Layanan Internet Fiber Makassar')</title>

    <link rel="icon" type="image/png" href="{{ asset('assets1/images/favicon.png') }}?v=2">

    <script>
        (function () {
            try {
                var saved = localStorage.getItem('dn_theme');
                if (saved === 'dark' || saved === 'light') {
                    document.documentElement.setAttribute('data-theme', saved);
                }
            } catch (e) {}
        })();
    </script>

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Bricolage+Grotesque:wght@600;700;800&family=Plus+Jakarta+Sans:wght@400;500;600;700&display=swap" rel="stylesheet">

    <link rel="stylesheet" href="{{ asset('css/dreamnet-design.css') }}?v={{ filemtime(public_path('css/dreamnet-design.css')) }}">
    @stack('styles')
</head>
<body class="dn-body">
    <a href="#main-content" class="dn-skip-link">Lewati ke konten utama</a>

    <header class="dn-header">
        <div class="dn-container dn-header-inner">
            <a class="dn-brand" href="{{ url('/') }}">
                <img
                    src="{{ asset('assets1/images/favicon.png') }}?v=2"
                    alt="Logo DreamNet Indonesia"
                    width="38"
                    height="38"
                    class="dn-brand-mark"
                    fetchpriority="high"
                >
                <span class="dn-brand-text">
                    <span class="dn-brand-name">DreamNet Indonesia</span>
                    <span class="dn-brand-sub">Bebaskan Mimpimu</span>
                </span>
            </a>

            <nav class="dn-nav-desktop" aria-label="Navigasi utama">
                <a href="{{ url('/') }}" class="dn-nav-link" @if(request()->is('/')) aria-current="page" @endif>Beranda</a>
                <a href="{{ url('/#section-cek-tagihan') }}" class="dn-nav-link">Cek Tagihan</a>
                <a href="{{ url('/#section-pricing1') }}" class="dn-nav-link">Paket Internet</a>
                <a href="{{ route('about') }}" class="dn-nav-link" @if(request()->routeIs('about')) aria-current="page" @endif>Tentang Kami</a>
                <a href="{{ url('/#section-footer') }}" class="dn-nav-link">Kontak</a>
            </nav>

            <div class="dn-header-actions">
                <button
                    type="button"
                    class="dn-icon-btn"
                    data-dn-theme-toggle
                    aria-pressed="false"
                    aria-label="Ganti ke mode gelap"
                >
                    <svg data-dn-icon="moon" aria-hidden="true" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                        <path d="M21 12.79A9 9 0 1 1 11.21 3 7 7 0 0 0 21 12.79z"></path>
                    </svg>
                    <svg data-dn-icon="sun" aria-hidden="true" style="display:none;" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                        <circle cx="12" cy="12" r="4"></circle>
                        <path d="M12 2v2M12 20v2M4.93 4.93l1.41 1.41M17.66 17.66l1.41 1.41M2 12h2M20 12h2M6.34 17.66l-1.41 1.41M19.07 4.93l-1.41 1.41"></path>
                    </svg>
                    <span data-dn-theme-label>Gelap</span>
                </button>

                @auth
                    <a href="{{ route('dashboard') }}" class="dn-btn dn-btn-primary dn-header-login-desktop">Dashboard</a>
                @else
                    <a href="{{ route('login') }}" class="dn-btn dn-btn-primary dn-header-login-desktop">Masuk Akun</a>
                @endauth

                <button
                    type="button"
                    class="dn-icon-btn dn-menu-trigger"
                    data-dn-drawer-open
                    aria-controls="dn-mobile-drawer"
                    aria-expanded="false"
                    aria-label="Buka menu navigasi"
                >
                    <svg aria-hidden="true" width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round">
                        <path d="M4 7h16M4 12h16M4 17h16"></path>
                    </svg>
                    <span>Menu</span>
                </button>
            </div>
        </div>
    </header>

    <div id="dn-drawer-backdrop" class="dn-drawer-backdrop" aria-hidden="true"></div>
    <aside id="dn-mobile-drawer" class="dn-drawer" aria-label="Menu navigasi seluler" aria-hidden="true">
        <div class="dn-drawer-head">
            <span class="dn-brand-name">Menu DreamNet</span>
            <button type="button" class="dn-icon-btn" data-dn-drawer-close aria-label="Tutup menu navigasi">
                <svg aria-hidden="true" width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round">
                    <path d="M18 6L6 18M6 6l12 12"></path>
                </svg>
            </button>
        </div>

        <nav class="dn-drawer-nav" aria-label="Navigasi seluler">
            <a href="{{ url('/') }}" class="dn-nav-link" @if(request()->is('/')) aria-current="page" @endif>Beranda</a>
            <a href="{{ url('/#section-cek-tagihan') }}" class="dn-nav-link">Cek Tagihan</a>
            <a href="{{ url('/#section-pricing1') }}" class="dn-nav-link">Paket Internet</a>
            <a href="{{ route('about') }}" class="dn-nav-link" @if(request()->routeIs('about')) aria-current="page" @endif>Tentang Kami</a>
            <a href="{{ url('/#section-footer') }}" class="dn-nav-link">Kontak</a>
        </nav>

        <div class="dn-drawer-footer">
            @auth
                <a href="{{ route('dashboard') }}" class="dn-btn dn-btn-primary dn-btn-block">Buka Dashboard</a>
            @else
                <a href="{{ route('login') }}" class="dn-btn dn-btn-primary dn-btn-block">Masuk Akun Pelanggan</a>
            @endauth
            <a href="https://wa.me/6285256486282" target="_blank" rel="noopener noreferrer" class="dn-btn dn-btn-outline dn-btn-block">WhatsApp Admin</a>
        </div>
    </aside>

    <main id="main-content" class="dn-main" tabindex="-1">
        @yield('content')
    </main>

    <footer id="section-footer" class="dn-footer">
        <div class="dn-container">
            <div class="dn-footer-grid">
                <div>
                    <a class="dn-brand" href="{{ url('/') }}" style="color: #FFFFFF;">
                        <img
                            src="{{ asset('assets1/images/favicon.png') }}?v=2"
                            alt="Logo DreamNet Indonesia"
                            width="36"
                            height="36"
                            class="dn-brand-mark"
                        >
                        <span class="dn-brand-text">
                            <span class="dn-brand-name" style="color: #FFFFFF;">DreamNet Indonesia</span>
                            <span class="dn-brand-sub" style="color: #CBD8EA;">CV Laju Bersama Makmur</span>
                        </span>
                    </a>
                    <p>
                        Penyedia layanan internet fiber optik tanpa kuota untuk rumah tangga dan kebutuhan usaha di Makassar, Indonesia.
                    </p>
                </div>

                <div>
                    <h3>Navigasi</h3>
                    <ul class="dn-footer-list">
                        <li><a href="{{ url('/') }}">Beranda</a></li>
                        <li><a href="{{ url('/#section-cek-tagihan') }}">Cek &amp; Bayar Tagihan</a></li>
                        <li><a href="{{ url('/#section-pricing1') }}">Daftar Paket Internet</a></li>
                        <li><a href="{{ route('about') }}">Tentang DreamNet</a></li>
                        <li><a href="{{ route('login') }}">Masuk Portal Pelanggan</a></li>
                    </ul>
                </div>

                <div>
                    <h3>Kontak Layanan</h3>
                    <ul class="dn-footer-list">
                        <li>
                            <a href="https://wa.me/6285256486282" target="_blank" rel="noopener noreferrer">
                                WhatsApp Admin: 0852-5648-6282
                            </a>
                        </li>
                        <li>
                            <a href="mailto:support@dreamnetindonesia.com">
                                Email: support@dreamnetindonesia.com
                            </a>
                        </li>
                        <li class="dn-footer-meta">Area Layanan: Makassar, Indonesia</li>
                    </ul>
                </div>
            </div>

            <div class="dn-footer-bottom">
                <span>&copy; {{ date('Y') }} DreamNet Indonesia (CV Laju Bersama Makmur). Seluruh hak cipta dilindungi.</span>
                <div class="dn-footer-legal">
                    <a href="{{ route('privacy') }}">Kebijakan Privasi</a>
                    <a href="{{ route('terms') }}">Syarat &amp; Ketentuan</a>
                </div>
            </div>
        </div>
    </footer>

    <script src="{{ asset('js/dreamnet-ui.js') }}?v={{ filemtime(public_path('js/dreamnet-ui.js')) }}" defer></script>
    @stack('scripts')
</body>
</html>
