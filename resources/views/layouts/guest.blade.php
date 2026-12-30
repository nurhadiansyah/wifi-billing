<!DOCTYPE html>
<html lang="id" data-theme="light">
<head>
    <meta charset="utf-8">
    <meta name="facebook-domain-verification" content="al381mqe2w3cz7li3fjf6pmltk8xi5">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>{{ config('app.name', 'DreamNet Indonesia') }}</title>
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

    @vite(['resources/css/app.css', 'resources/js/app.js'])
    <link rel="stylesheet" href="{{ asset('css/dreamnet-design.css') }}?v={{ filemtime(public_path('css/dreamnet-design.css')) }}">
</head>
<body class="dn-body">
    <a href="#main-content" class="dn-skip-link">Lewati ke konten utama</a>

    <main id="main-content" class="dn-auth-main" style="min-height: 100vh;" tabindex="-1">
        <div class="dn-auth-topbar">
            <a href="{{ url('/') }}" class="dn-brand">
                <img
                    src="{{ asset('assets1/images/favicon.png') }}?v=2"
                    alt="Logo DreamNet Indonesia"
                    width="34"
                    height="34"
                    class="dn-brand-mark"
                >
                <span class="dn-brand-name">DreamNet Indonesia</span>
            </a>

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
            {{ $slot }}
        </div>
    </main>

    <script src="{{ asset('js/dreamnet-ui.js') }}?v={{ filemtime(public_path('js/dreamnet-ui.js')) }}" defer></script>
</body>
</html>
