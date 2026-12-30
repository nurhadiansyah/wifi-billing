<!DOCTYPE html>
<html lang="id" class="light-style layout-menu-fixed" dir="ltr" data-theme="light">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Portal Billing | DreamNet Indonesia')</title>
    <meta name="description" content="Sistem Manajemen Billing Internet DreamNet Indonesia">

    <link rel="icon" type="image/png" href="{{ asset('assets1/images/favicon.png') }}?v=2">

    <script>
        (function () {
            try {
                var saved = localStorage.getItem('dn_theme');
                if (saved === 'dark' || saved === 'light') {
                    document.documentElement.setAttribute('data-theme', saved);
                }
                if (localStorage.getItem('dn_rail_collapsed') === '1') {
                    document.documentElement.classList.add('dn-rail-collapsed');
                }
            } catch (e) {}
        })();
    </script>

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Bricolage+Grotesque:wght@600;700;800&family=Plus+Jakarta+Sans:wght@400;500;600;700&display=swap" rel="stylesheet">

    <link href="https://unpkg.com/boxicons@2.1.4/css/boxicons.min.css" rel="stylesheet">

    <link rel="stylesheet" href="{{ asset('assets/vendor/css/core.css') }}" class="template-customizer-core-css">
    <link rel="stylesheet" href="{{ asset('assets/css/demo.css') }}">
    <link rel="stylesheet" href="{{ asset('assets/vendor/libs/perfect-scrollbar/perfect-scrollbar.css') }}">
    <link rel="stylesheet" href="{{ asset('css/dreamnet-portal.css') }}?v={{ filemtime(public_path('css/dreamnet-portal.css')) }}">

    <script src="{{ asset('assets/vendor/js/helpers.js') }}"></script>
    <script src="{{ asset('assets/js/config.js') }}"></script>
</head>

<body class="dn-portal" @if(auth()->check() && auth()->user()->isReadOnly()) data-dn-readonly="true" @endif>
    <a href="#main-content" class="dn-skip-link">Lewati ke konten utama</a>

    @php
        $userName = auth()->user()->name ?? 'Pengguna';
        $userRole = auth()->check() ? auth()->user()->role : 'guest';
        $isViewer = $userRole === 'viewer';
        $roleLabel = match ($userRole) {
            'admin' => 'Panel Admin',
            'viewer' => 'Mode Lihat Saja',
            default => 'Portal Pelanggan',
        };
        $initials = collect(explode(' ', trim($userName)))
            ->filter()
            ->take(2)
            ->map(fn($part) => strtoupper(substr($part, 0, 1)))
            ->implode('') ?: 'DN';
        $homeRoute = in_array($userRole, ['admin', 'viewer'], true) ? route('admin.dashboard') : route('client.dashboard');
    @endphp

    <div class="layout-wrapper layout-content-navbar">
        <div class="layout-container">
            <aside id="layout-menu" class="layout-menu menu-vertical menu bg-menu-theme" aria-label="Navigasi panel">
                <div class="app-brand demo">
                    <a href="{{ $homeRoute }}" class="app-brand-link" aria-label="DreamNet Indonesia Beranda Panel">
                        <img
                            src="{{ asset('assets1/images/favicon.png') }}?v=2"
                            alt="Logo DreamNet Indonesia"
                            width="34"
                            height="34"
                            style="object-fit: contain; flex-shrink: 0;"
                        >
                        <span class="dn-portal-brand-text">
                            <span class="dn-portal-brand-name">DreamNet</span>
                            <span class="dn-portal-brand-role">{{ $roleLabel }}</span>
                        </span>
                    </a>

                    <button
                        type="button"
                        class="layout-menu-toggle dn-sidebar-close-btn ms-auto d-xl-none"
                        aria-label="Tutup menu navigasi"
                    >
                        <i class="bx bx-x bx-sm" aria-hidden="true"></i>
                    </button>
                </div>

                <div class="menu-inner-shadow"></div>

                <nav aria-label="Daftar menu panel">
                    <ul class="menu-inner py-2">
                        @if(auth()->check() && in_array(auth()->user()->role, ['client', 'viewer'], true))
                            <li class="menu-header small text-uppercase">
                                <span class="menu-header-text">{{ $isViewer ? 'Pelanggan: Layanan' : 'Layanan' }}</span>
                            </li>

                            <li class="menu-item {{ request()->routeIs('client.dashboard') ? 'active' : '' }}">
                                <a href="{{ route('client.dashboard') }}" class="menu-link" title="Dashboard" aria-label="Dashboard" @if(request()->routeIs('client.dashboard')) aria-current="page" @endif>
                                    <i class="menu-icon tf-icons bx bx-home-alt" aria-hidden="true"></i>
                                    <span class="menu-link-label">Dashboard</span>
                                </a>
                            </li>

                            <li class="menu-item {{ request()->routeIs('client.tagihan') || request()->routeIs('client.payment.*') ? 'active' : '' }}">
                                <a href="{{ route('client.tagihan') }}" class="menu-link" title="Tagihan Saya" aria-label="Tagihan Saya" @if(request()->routeIs('client.tagihan') || request()->routeIs('client.payment.*')) aria-current="page" @endif>
                                    <i class="menu-icon tf-icons bx bx-receipt" aria-hidden="true"></i>
                                    <span class="menu-link-label">Tagihan Saya</span>
                                </a>
                            </li>

                            <li class="menu-item {{ request()->routeIs('client.bantuan.*') ? 'active' : '' }}">
                                <a href="{{ route('client.bantuan.index') }}" class="menu-link" title="Bantuan dan Laporan" aria-label="Bantuan dan Laporan" @if(request()->routeIs('client.bantuan.*')) aria-current="page" @endif>
                                    <i class="menu-icon tf-icons bx bx-support" aria-hidden="true"></i>
                                    <span class="menu-link-label">Bantuan &amp; Laporan</span>
                                </a>
                            </li>

                            <li class="menu-header small text-uppercase">
                                <span class="menu-header-text">Akun</span>
                            </li>

                            <li class="menu-item {{ request()->routeIs('profile.edit') ? 'active' : '' }}">
                                <a href="{{ route('profile.edit') }}" class="menu-link" title="Profil Saya" aria-label="Profil Saya" @if(request()->routeIs('profile.edit')) aria-current="page" @endif>
                                    <i class="menu-icon tf-icons bx bx-user" aria-hidden="true"></i>
                                    <span class="menu-link-label">Profil Saya</span>
                                </a>
                            </li>
                        @endif

                        @if(auth()->check() && in_array(auth()->user()->role, ['admin', 'viewer'], true))
                            <li class="menu-header small text-uppercase">
                                <span class="menu-header-text">{{ $isViewer ? 'Admin: Operasional' : 'Operasional' }}</span>
                            </li>

                            <li class="menu-item {{ request()->routeIs('admin.dashboard') || request()->routeIs('dashboard') ? 'active' : '' }}">
                                <a href="{{ route('admin.dashboard') }}" class="menu-link" title="Dashboard" aria-label="Dashboard" @if(request()->routeIs('admin.dashboard') || request()->routeIs('dashboard')) aria-current="page" @endif>
                                    <i class="menu-icon tf-icons bx bx-grid-alt" aria-hidden="true"></i>
                                    <span class="menu-link-label">Dashboard</span>
                                </a>
                            </li>

                            <li class="menu-item {{ request()->routeIs('admin.pelanggan.*') ? 'active' : '' }}">
                                <a href="{{ route('admin.pelanggan.index') }}" class="menu-link" title="Data Pelanggan" aria-label="Data Pelanggan" @if(request()->routeIs('admin.pelanggan.*')) aria-current="page" @endif>
                                    <i class="menu-icon tf-icons bx bx-group" aria-hidden="true"></i>
                                    <span class="menu-link-label">Data Pelanggan</span>
                                </a>
                            </li>

                            <li class="menu-item {{ request()->routeIs('admin.tagihan.*') ? 'active' : '' }}">
                                <a href="{{ route('admin.tagihan.index') }}" class="menu-link" title="Data Tagihan" aria-label="Data Tagihan" @if(request()->routeIs('admin.tagihan.*')) aria-current="page" @endif>
                                    <i class="menu-icon tf-icons bx bx-credit-card" aria-hidden="true"></i>
                                    <span class="menu-link-label">Data Tagihan</span>
                                </a>
                            </li>

                            <li class="menu-item {{ request()->routeIs('admin.laporan.*') ? 'active' : '' }}">
                                <a href="{{ route('admin.laporan.index') }}" class="menu-link" title="Data Laporan" aria-label="Data Laporan" @if(request()->routeIs('admin.laporan.*')) aria-current="page" @endif>
                                    <i class="menu-icon tf-icons bx bx-support" aria-hidden="true"></i>
                                    <span class="menu-link-label">Data Laporan</span>
                                </a>
                            </li>

                            <li class="menu-header small text-uppercase">
                                <span class="menu-header-text">Jaringan &amp; Lapangan</span>
                            </li>

                            <li class="menu-item {{ request()->routeIs('admin.paket.*') ? 'active' : '' }}">
                                <a href="{{ route('admin.paket.index') }}" class="menu-link" title="Paket WiFi" aria-label="Paket WiFi" @if(request()->routeIs('admin.paket.*')) aria-current="page" @endif>
                                    <i class="menu-icon tf-icons bx bx-wifi" aria-hidden="true"></i>
                                    <span class="menu-link-label">Paket WiFi</span>
                                </a>
                            </li>

                            <li class="menu-item {{ request()->routeIs('admin.broadcast.*') ? 'active' : '' }}">
                                <a href="{{ route('admin.broadcast.index') }}" class="menu-link" title="Broadcast Gangguan" aria-label="Broadcast Gangguan" @if(request()->routeIs('admin.broadcast.*')) aria-current="page" @endif>
                                    <i class="menu-icon tf-icons bx bx-broadcast" aria-hidden="true"></i>
                                    <span class="menu-link-label">Broadcast Gangguan</span>
                                </a>
                            </li>

                            <li class="menu-item {{ request()->routeIs('*.teknisi.*') || request()->routeIs('teknisi.*') ? 'active' : '' }}">
                                <a href="{{ Route::has('admin.teknisi.index') ? route('admin.teknisi.index') : route('teknisi.index') }}" class="menu-link" title="Data Teknisi" aria-label="Data Teknisi" @if(request()->routeIs('*.teknisi.*') || request()->routeIs('teknisi.*')) aria-current="page" @endif>
                                    <i class="menu-icon tf-icons bx bx-wrench" aria-hidden="true"></i>
                                    <span class="menu-link-label">Data Teknisi</span>
                                </a>
                            </li>

                            <li class="menu-item {{ request()->routeIs('berita-acara.*') ? 'active' : '' }}">
                                <a href="{{ route('berita-acara.index') }}" class="menu-link" title="Berita Acara" aria-label="Berita Acara" @if(request()->routeIs('berita-acara.*')) aria-current="page" @endif>
                                    <i class="menu-icon tf-icons bx bx-file" aria-hidden="true"></i>
                                    <span class="menu-link-label">Berita Acara</span>
                                </a>
                            </li>

                            <li class="menu-header small text-uppercase">
                                <span class="menu-header-text">Sistem</span>
                            </li>

                            <li class="menu-item {{ request()->routeIs('admin.pengaturan.*') ? 'active' : '' }}">
                                <a href="{{ route('admin.pengaturan.index') }}" class="menu-link" title="Pengaturan" aria-label="Pengaturan" @if(request()->routeIs('admin.pengaturan.*')) aria-current="page" @endif>
                                    <i class="menu-icon tf-icons bx bx-cog" aria-hidden="true"></i>
                                    <span class="menu-link-label">Pengaturan</span>
                                </a>
                            </li>
                        @endif
                    </ul>
                </nav>
            </aside>

            <div class="layout-page">
                <header class="layout-navbar container-xxl navbar navbar-expand-xl navbar-detached align-items-center bg-navbar-theme" id="layout-navbar">
                    <div class="d-flex align-items-center justify-content-between w-100 gap-2">
                        <div class="d-flex align-items-center gap-2">
                            <button
                                type="button"
                                class="dn-topbar-btn layout-menu-toggle d-xl-none"
                                data-dn-mobile-menu-trigger
                                aria-controls="layout-menu"
                                aria-expanded="false"
                                aria-label="Buka menu navigasi"
                            >
                                <i class="bx bx-menu bx-sm" aria-hidden="true"></i>
                                <span>Menu</span>
                            </button>

                            <button
                                type="button"
                                class="dn-topbar-btn d-none d-xl-inline-flex"
                                data-dn-rail-toggle
                                aria-expanded="true"
                                aria-label="Ciutkan atau bentangkan sidebar"
                            >
                                <svg aria-hidden="true" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                    <rect x="3" y="3" width="18" height="18" rx="2"></rect>
                                    <line x1="9" y1="3" x2="9" y2="21"></line>
                                </svg>
                            </button>

                            <a href="{{ url('/') }}" class="dn-topbar-btn d-none d-sm-inline-flex text-decoration-none">
                                <i class="bx bx-globe" aria-hidden="true"></i>
                                <span>Halaman Publik</span>
                            </a>
                        </div>

                        <div class="d-flex align-items-center gap-2" id="navbar-collapse">
                        <button
                            type="button"
                            class="dn-topbar-btn"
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
                            <span data-dn-theme-label class="d-none d-sm-inline">Gelap</span>
                        </button>

                        <div class="dropdown">
                            <button
                                type="button"
                                class="dn-topbar-btn dropdown-toggle"
                                data-bs-toggle="dropdown"
                                aria-expanded="false"
                                aria-label="Menu akun {{ $userName }}"
                                style="padding: 4px 10px 4px 4px;"
                            >
                                <span class="dn-avatar-initials" aria-hidden="true">{{ $initials }}</span>
                                <span class="d-none d-md-inline text-truncate" style="max-width: 140px;">{{ $userName }}</span>
                            </button>

                            <ul class="dropdown-menu dropdown-menu-end">
                                <li>
                                    <div class="px-3 py-2">
                                        <div class="fw-bold">{{ $userName }}</div>
                                        <small class="text-muted">{{ ucfirst($userRole) }}</small>
                                    </div>
                                </li>
                                <li><hr class="dropdown-divider"></li>
                                <li>
                                    <a class="dropdown-item" href="{{ route('profile.edit') }}">
                                        <i class="bx bx-user me-2" aria-hidden="true"></i>
                                        <span>Profil Saya</span>
                                    </a>
                                </li>
                                <li>
                                    <form method="POST" action="{{ route('logout') }}">
                                        @csrf
                                        <button type="submit" class="dropdown-item text-danger">
                                            <i class="bx bx-power-off me-2" aria-hidden="true"></i>
                                            <span>Keluar</span>
                                        </button>
                                    </form>
                                </li>
                            </ul>
                        </div>
                    </div>
                    </div>
                </header>

                <div class="content-wrapper">
                    <main id="main-content" class="container-xxl flex-grow-1 container-p-y" tabindex="-1">
                        @if($isViewer)
                            <div class="alert alert-info d-flex align-items-center justify-content-between flex-wrap gap-2 mb-4" role="status">
                                <div>
                                    <strong>Mode Lihat Saja (Read-Only):</strong>
                                    Anda dapat meninjau seluruh halaman Admin dan Pelanggan, namun aksi tambah, ubah, hapus, dan kirim dinonaktifkan.
                                </div>
                                <span class="badge bg-label-info">Akses Viewer</span>
                            </div>
                        @endif
                        @yield('content')
                    </main>
                    <div class="content-backdrop fade"></div>
                </div>
            </div>
        </div>

        <div class="layout-overlay layout-menu-toggle" aria-hidden="true"></div>
    </div>

    <script src="{{ asset('assets/vendor/libs/jquery/jquery.js') }}"></script>
    <script src="{{ asset('assets/vendor/libs/popper/popper.js') }}"></script>
    <script src="{{ asset('assets/vendor/js/bootstrap.js') }}"></script>
    <script src="{{ asset('assets/vendor/libs/perfect-scrollbar/perfect-scrollbar.js') }}"></script>
    <script src="{{ asset('assets/vendor/js/menu.js') }}"></script>
    <script src="{{ asset('assets/js/main.js') }}"></script>
    <script src="{{ asset('js/dreamnet-ui.js') }}?v={{ filemtime(public_path('js/dreamnet-ui.js')) }}" defer></script>
    @yield('scripts')
</body>
</html>
