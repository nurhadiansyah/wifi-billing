<!DOCTYPE html>
<html lang="id" data-theme="light">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Masuk Akun | DreamNet Indonesia</title>
    <meta name="description" content="Masuk ke portal pelanggan dan manajemen billing WiFi DreamNet Indonesia.">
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
</head>
<body class="dn-body">
    <a href="#main-content" class="dn-skip-link">Lewati ke formulir login</a>

    <div class="dn-auth-shell">
        <aside class="dn-auth-aside" aria-label="Informasi portal DreamNet Indonesia">
            <div class="dn-hero-motif" aria-hidden="true">
                <svg viewBox="0 0 640 520" fill="none" xmlns="http://www.w3.org/2000/svg">
                    <path d="M120 96C260 44 430 96 512 224" stroke="#38BDF8" stroke-width="2" stroke-linecap="round"/>
                    <path d="M40 440L264 282" stroke="#38BDF8" stroke-width="2.5" stroke-linecap="round"/>
                    <circle cx="264" cy="282" r="10" fill="#38BDF8"/>
                    <path d="M88 472L338 296" stroke="#004CC7" stroke-width="2.5" stroke-linecap="round"/>
                    <circle cx="338" cy="296" r="11" fill="#38BDF8"/>
                </svg>
            </div>

            <div style="position: relative; z-index: 1;">
                <a class="dn-brand" href="{{ url('/') }}" style="color: #FFFFFF;">
                    <img
                        src="{{ asset('assets1/images/favicon.png') }}?v=2"
                        alt="Logo DreamNet Indonesia"
                        width="40"
                        height="40"
                        class="dn-brand-mark"
                        fetchpriority="high"
                    >
                    <span class="dn-brand-text">
                        <span class="dn-brand-name" style="color: #FFFFFF;">DreamNet Indonesia</span>
                        <span class="dn-brand-sub" style="color: #CBD8EA;">Portal Pelanggan &amp; Billing</span>
                    </span>
                </a>
            </div>

            <div style="position: relative; z-index: 1;">
                <h1>Kelola tagihan dan status koneksi Anda dalam satu portal.</h1>
                <p>
                    Masuk menggunakan email atau nomor WhatsApp yang terdaftar untuk memantau status layanan, membayar tagihan, dan membuat laporan gangguan ke tim teknisi.
                </p>
            </div>

            <div style="position: relative; z-index: 1; font-size: 0.875rem; color: #CBD8EA;">
                Ingin bayar cepat tanpa login?
                <a href="{{ url('/#section-cek-tagihan') }}" style="color: #38BDF8; font-weight: 700; text-decoration: underline; margin-left: 4px;">
                    Gunakan Cek Tagihan Cepat
                </a>
            </div>
        </aside>

        <main id="main-content" class="dn-auth-main" tabindex="-1">
            <div class="dn-auth-topbar">
                <a href="{{ url('/') }}" class="dn-link-inline">Kembali ke Beranda</a>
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
            </div>

            <div class="dn-auth-card">
                <h2 style="font-size: 1.6rem; font-weight: 800; margin-bottom: 6px;">Masuk ke Akun Anda</h2>
                <p style="color: var(--dn-ink-muted); font-size: 0.94rem; margin: 0 0 22px 0;">
                    Masukkan email atau nomor WhatsApp dan password akun DreamNet Anda.
                </p>

                @if (session('status'))
                    <div class="dn-alert dn-alert-success" role="status">
                        <span>{{ session('status') }}</span>
                    </div>
                @endif

                <form id="formAuthentication" action="{{ route('login') }}" method="POST">
                    @csrf

                    <div class="dn-field">
                        <label for="email" class="dn-label">Email atau No. HP / WhatsApp</label>
                        <input
                            type="text"
                            id="email"
                            name="email"
                            class="dn-input"
                            value="{{ old('email') }}"
                            placeholder="nama@email.com atau 0812xxxxxxxx"
                            autocomplete="username"
                            autofocus
                            required
                            @error('email') aria-invalid="true" aria-describedby="email-error" @enderror
                        >
                        @error('email')
                            <p id="email-error" class="dn-error-text" role="alert">{{ $message }}</p>
                        @enderror
                    </div>

                    <div class="dn-field">
                        <div style="display: flex; justify-content: space-between; align-items: baseline; gap: 10px; margin-bottom: 8px;">
                            <label for="password" class="dn-label" style="margin-bottom: 0;">Password</label>
                            <a
                                href="https://wa.me/6285256486282?text=Halo%20Admin%2C%20saya%20lupa%20password%20akun%20WiFi%20saya.%20Mohon%20bantuannya%20untuk%20mereset%20password%20saya."
                                target="_blank"
                                rel="noopener noreferrer"
                                class="dn-link-inline"
                                style="font-size: 0.84rem;"
                            >
                                Lupa password?
                            </a>
                        </div>
                        <div class="dn-input-wrap">
                            <input
                                type="password"
                                id="password"
                                name="password"
                                class="dn-input"
                                placeholder="Masukkan password Anda"
                                autocomplete="current-password"
                                required
                                @error('password') aria-invalid="true" aria-describedby="password-error" @enderror
                            >
                            <button
                                type="button"
                                class="dn-pass-toggle"
                                data-dn-pass-toggle="password"
                                aria-pressed="false"
                                aria-label="Tampilkan password"
                            >
                                <svg data-eye="open" aria-hidden="true" width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                    <path d="M1 12s4-8 11-8 11 8 11 8-4 8-11 8-11-8-11-8z"></path>
                                    <circle cx="12" cy="12" r="3"></circle>
                                </svg>
                                <svg data-eye="closed" aria-hidden="true" style="display:none;" width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                    <path d="M17.94 17.94A10.07 10.07 0 0 1 12 20c-7 0-11-8-11-8a18.45 18.45 0 0 1 5.06-5.94M9.9 4.24A9.12 9.12 0 0 1 12 4c7 0 11 8 11 8a18.5 18.5 0 0 1-2.16 3.19m-6.72-1.07a3 3 0 1 1-4.24-4.24"></path>
                                    <line x1="1" y1="1" x2="23" y2="23"></line>
                                </svg>
                            </button>
                        </div>
                        @error('password')
                            <p id="password-error" class="dn-error-text" role="alert">{{ $message }}</p>
                        @enderror
                    </div>

                    <div class="dn-field">
                        <label class="dn-checkbox-row" for="remember-me">
                            <input type="checkbox" id="remember-me" name="remember">
                            <span>Ingat sesi login saya di perangkat ini</span>
                        </label>
                    </div>

                    <button type="submit" class="dn-btn dn-btn-primary dn-btn-block">
                        Masuk ke Portal
                    </button>
                </form>
            </div>
        </main>
    </div>

    <script src="{{ asset('js/dreamnet-ui.js') }}?v={{ filemtime(public_path('js/dreamnet-ui.js')) }}" defer></script>
</body>
</html>
