@extends('layouts.frontend')

@section('title', 'DreamNet Indonesia | Internet Fiber Unlimited Makassar')
@section('meta_description', 'Layanan internet fiber optik tanpa FUP dari DreamNet Indonesia (CV Laju Bersama Makmur) di Makassar. Cek tagihan dan pilih paket 10 hingga 30 Mbps.')

@section('content')
    {{-- BAND 1: ASYMMETRIC HERO + INTEGRATED LIVE BILL CHECK --}}
    <section class="dn-hero" aria-labelledby="hero-heading">
        {{-- Identity motif extracted from DreamNet "D" emblem: signal arcs and fiber circuit nodes --}}
        <div class="dn-hero-motif" aria-hidden="true">
            <svg viewBox="0 0 640 520" fill="none" xmlns="http://www.w3.org/2000/svg">
                <path d="M120 96C260 44 430 96 512 224" stroke="#38BDF8" stroke-width="2" stroke-linecap="round"/>
                <path d="M168 156C282 114 416 154 476 254" stroke="#38BDF8" stroke-width="2" stroke-linecap="round"/>
                <path d="M40 440L264 282" stroke="#38BDF8" stroke-width="2.5" stroke-linecap="round"/>
                <circle cx="264" cy="282" r="10" fill="#38BDF8"/>
                <path d="M88 472L338 296" stroke="#004CC7" stroke-width="2.5" stroke-linecap="round"/>
                <circle cx="338" cy="296" r="11" fill="#38BDF8"/>
                <path d="M164 486L320 374" stroke="#38BDF8" stroke-width="2" stroke-linecap="round"/>
                <circle cx="320" cy="374" r="8" fill="#FFFFFF"/>
                <path d="M210 508C390 486 544 378 584 198" stroke="#004CC7" stroke-width="3" stroke-linecap="round"/>
            </svg>
        </div>

        <div class="dn-container dn-hero-grid">
            <div>
                <h1 id="hero-heading">Internet Fiber Tanpa Kuota untuk Rumah dan Bisnis di Makassar.</h1>
                <p class="dn-hero-lead">
                    DreamNet Indonesia bersama CV Laju Bersama Makmur menghadirkan koneksi fiber optik stabil tanpa batasan FUP, dengan tarif bulanan tetap dan pembayaran tagihan otomatis.
                </p>

                <div class="dn-hero-actions">
                    <a href="#section-pricing1" class="dn-btn dn-btn-cyan">Pilih Paket Internet</a>
                    <a href="https://wa.me/6285256486282?text=Halo%20Admin%20DreamNet,%20saya%20ingin%20menanyakan%20ketersediaan%20jaringan%20di%20lokasi%20saya" target="_blank" rel="noopener noreferrer" class="dn-btn dn-btn-outline-light">
                        Tanya Jangkauan via WhatsApp
                    </a>
                </div>

                <div class="dn-hero-facts">
                    <div>
                        <span class="dn-hero-fact-label">Kebijakan Kuota</span>
                        <span class="dn-hero-fact-value">Unlimited Tanpa FUP</span>
                    </div>
                    <div>
                        <span class="dn-hero-fact-label">Pilihan Paket</span>
                        <span class="dn-hero-fact-value dn-tabular">10 sampai 30 Mbps</span>
                    </div>
                    <div>
                        <span class="dn-hero-fact-label">Kanal Pembayaran</span>
                        <span class="dn-hero-fact-value">VA Bank &amp; QRIS</span>
                    </div>
                </div>
            </div>

            {{-- Live Bill Check Card directly reachable above the fold --}}
            <div id="section-cek-tagihan" class="dn-bill-panel">
                <div class="dn-bill-panel-head">
                    <h2>Cek Tagihan Pelanggan</h2>
                    <p>Masukkan email atau nomor WhatsApp terdaftar untuk melihat rincian dan membayar tagihan tanpa login.</p>
                </div>

                @if(session('error'))
                    <div class="dn-alert dn-alert-danger" role="alert">
                        <svg aria-hidden="true" width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" style="flex-shrink:0;margin-top:2px;">
                            <circle cx="12" cy="12" r="10"></circle>
                            <line x1="12" y1="8" x2="12" y2="12"></line>
                            <line x1="12" y1="16" x2="12.01" y2="16"></line>
                        </svg>
                        <span>{{ session('error') }}</span>
                    </div>
                @endif

                <form action="{{ route('public.check-bill.post') }}" method="POST">
                    @csrf
                    <div class="dn-field">
                        <label for="identifier" class="dn-label">Email atau Nomor Telepon (WhatsApp)</label>
                        <input
                            type="text"
                            id="identifier"
                            name="identifier"
                            class="dn-input"
                            value="{{ old('identifier') }}"
                            placeholder="nama@email.com atau 0812xxxxxxxx"
                            autocomplete="username"
                            required
                        >
                        @error('identifier')
                            <p class="dn-error-text" role="alert">{{ $message }}</p>
                        @enderror
                        <p class="dn-field-hint">Gunakan data kontak yang tercatat saat pendaftaran pemasangan.</p>
                    </div>

                    <button type="submit" class="dn-btn dn-btn-primary dn-btn-block">
                        Periksa Tagihan Saya
                    </button>
                </form>

                <div class="dn-bill-panel-foot">
                    <span>Sudah punya akun portal?</span>
                    <a href="{{ route('login') }}" class="dn-link-inline">Masuk ke Portal Pelanggan</a>
                </div>
            </div>
        </div>
    </section>

    {{-- BAND 2: ASYMMETRIC EDITORIAL MANIFESTO (RHYTHM 3, Variable Hierarchy R-14) --}}
    <section id="section-features1" class="dn-section-manifesto" aria-labelledby="manifesto-heading">
        <div class="dn-container dn-manifesto-grid">
            <div class="dn-manifesto-intro dn-reveal">
                <span class="dn-kicker">Keunggulan Layanan</span>
                <h2 id="manifesto-heading">Koneksi harian yang tetap stabil hingga akhir bulan.</h2>
                <p>
                    Banyak layanan internet melambat setelah melewati batas pemakaian tertentu. DreamNet merancang paket rumahan dan usaha dengan struktur tarif jelas serta dukungan teknisi lapangan di Makassar.
                </p>
                <a href="{{ route('about') }}" class="dn-btn dn-btn-outline">Kenali DreamNet Indonesia</a>
            </div>

            <div>
                {{-- Flagship wide feature (dominant hierarchy) --}}
                <article class="dn-pillar-flagship dn-reveal">
                    <div class="dn-pillar-num" aria-hidden="true">01</div>
                    <div>
                        <h3>Unlimited Murni Tanpa Batasan FUP</h3>
                        <p>
                            Tidak ada penurunan kecepatan otomatis di pertengahan bulan akibat Fair Usage Policy. Seluruh anggota keluarga atau tim kantor dapat melakukan rapat video, belajar daring, dan streaming setiap hari tanpa memantau sisa kuota.
                        </p>
                    </div>
                </article>

                {{-- Three structured architectural rows (distinct from copy-paste icon cards) --}}
                <div class="dn-pillar-list">
                    <article class="dn-pillar-row dn-reveal" data-delay="1">
                        <div class="dn-pillar-row-head">
                            <span class="dn-pillar-idx" aria-hidden="true">02</span>
                            <h3>Jaringan Serat Optik Stabil</h3>
                        </div>
                        <p>
                            Infrastruktur fiber optik menjaga latensi tetap rendah untuk panggilan video, aktivitas kerja jarak jauh, dan hiburan resolusi tinggi.
                        </p>
                    </article>

                    <article class="dn-pillar-row dn-reveal" data-delay="2">
                        <div class="dn-pillar-row-head">
                            <span class="dn-pillar-idx" aria-hidden="true">03</span>
                            <h3>Tim Teknisi Lapangan Siaga</h3>
                        </div>
                        <p>
                            Pelanggan dapat melaporkan kendala langsung dari portal akun atau WhatsApp admin agar teknisi area segera menjadwalkan pengecekan.
                        </p>
                    </article>

                    <article class="dn-pillar-row dn-pillar-wide dn-reveal" data-delay="3">
                        <div class="dn-pillar-row-head">
                            <span class="dn-pillar-idx" aria-hidden="true">04</span>
                            <h3>Tagihan Transparan dan Pembayaran Otomatis</h3>
                        </div>
                        <p>
                            Rincian tagihan bulanan dikirim tepat waktu dan dapat dibayar langsung menggunakan Virtual Account bank maupun QRIS melalui sistem pembayaran terintegrasi, tanpa biaya tersembunyi.
                        </p>
                    </article>
                </div>
            </div>
        </div>
    </section>

    {{-- BAND 3: REAL 4-TIER PACKAGES (1 -> 2 -> 4 responsive grid) --}}
    <section id="section-pricing1" class="dn-section-pricing" aria-labelledby="pricing-heading">
        <div class="dn-container">
            <div class="dn-section-head-split dn-reveal">
                <div>
                    <span class="dn-kicker">Pilihan Paket</span>
                    <h2 id="pricing-heading">Empat paket kecepatan dengan tarif bulanan tetap.</h2>
                </div>
                <p class="dn-section-head-note">
                    Pilih kapasitas sesuai jumlah perangkat di rumah atau kantor Anda. Semua paket sudah termasuk akses unlimited tanpa FUP.
                </p>
            </div>

            <div class="dn-pricing-grid">
                {{-- 10 Mbps --}}
                <article class="dn-plan-card dn-reveal">
                    <span class="dn-plan-tier">HEMAT</span>
                    <h3 class="dn-plan-speed">10 Mbps</h3>
                    <div class="dn-plan-price">
                        <span class="dn-plan-amount">Rp 150.000</span>
                        <span class="dn-plan-unit">/bulan</span>
                    </div>
                    <ul class="dn-plan-features">
                        <li>
                            <svg class="dn-plan-check" aria-hidden="true" viewBox="0 0 20 20" fill="currentColor"><path fill-rule="evenodd" d="M16.707 5.293a1 1 0 010 1.414l-8 8a1 1 0 01-1.414 0l-4-4a1 1 0 011.414-1.414L8 12.586l7.293-7.293a1 1 0 011.414 0z" clip-rule="evenodd"/></svg>
                            <span>Internet unlimited tanpa FUP</span>
                        </li>
                        <li>
                            <svg class="dn-plan-check" aria-hidden="true" viewBox="0 0 20 20" fill="currentColor"><path fill-rule="evenodd" d="M16.707 5.293a1 1 0 010 1.414l-8 8a1 1 0 01-1.414 0l-4-4a1 1 0 011.414-1.414L8 12.586l7.293-7.293a1 1 0 011.414 0z" clip-rule="evenodd"/></svg>
                            <span>Cocok untuk 2 hingga 3 perangkat</span>
                        </li>
                        <li>
                            <svg class="dn-plan-check" aria-hidden="true" viewBox="0 0 20 20" fill="currentColor"><path fill-rule="evenodd" d="M16.707 5.293a1 1 0 010 1.414l-8 8a1 1 0 01-1.414 0l-4-4a1 1 0 011.414-1.414L8 12.586l7.293-7.293a1 1 0 011.414 0z" clip-rule="evenodd"/></svg>
                            <span>Browsing dan media sosial harian</span>
                        </li>
                        <li>
                            <svg class="dn-plan-check" aria-hidden="true" viewBox="0 0 20 20" fill="currentColor"><path fill-rule="evenodd" d="M16.707 5.293a1 1 0 010 1.414l-8 8a1 1 0 01-1.414 0l-4-4a1 1 0 011.414-1.414L8 12.586l7.293-7.293a1 1 0 011.414 0z" clip-rule="evenodd"/></svg>
                            <span>Dukungan bantuan teknis 24/7</span>
                        </li>
                    </ul>
                    <a href="https://wa.me/6285256486282?text=Halo%20Admin%20DreamNet,%20saya%20tertarik%20berlangganan%20paket%2010%20Mbps" target="_blank" rel="noopener noreferrer" class="dn-btn dn-btn-outline dn-btn-block">
                        Daftar Paket 10 Mbps
                    </a>
                </article>

                {{-- 15 Mbps (Highlighted for household ratio of speed to cost) --}}
                <article class="dn-plan-card is-featured dn-reveal" data-delay="1">
                    <span class="dn-plan-tier">TERLARIS UNTUK RUMAH</span>
                    <h3 class="dn-plan-speed">15 Mbps</h3>
                    <div class="dn-plan-price">
                        <span class="dn-plan-amount">Rp 180.000</span>
                        <span class="dn-plan-unit">/bulan</span>
                    </div>
                    <ul class="dn-plan-features">
                        <li>
                            <svg class="dn-plan-check" aria-hidden="true" viewBox="0 0 20 20" fill="currentColor"><path fill-rule="evenodd" d="M16.707 5.293a1 1 0 010 1.414l-8 8a1 1 0 01-1.414 0l-4-4a1 1 0 011.414-1.414L8 12.586l7.293-7.293a1 1 0 011.414 0z" clip-rule="evenodd"/></svg>
                            <span>Internet unlimited tanpa FUP</span>
                        </li>
                        <li>
                            <svg class="dn-plan-check" aria-hidden="true" viewBox="0 0 20 20" fill="currentColor"><path fill-rule="evenodd" d="M16.707 5.293a1 1 0 010 1.414l-8 8a1 1 0 01-1.414 0l-4-4a1 1 0 011.414-1.414L8 12.586l7.293-7.293a1 1 0 011.414 0z" clip-rule="evenodd"/></svg>
                            <span>Ideal untuk 4 hingga 5 perangkat</span>
                        </li>
                        <li>
                            <svg class="dn-plan-check" aria-hidden="true" viewBox="0 0 20 20" fill="currentColor"><path fill-rule="evenodd" d="M16.707 5.293a1 1 0 010 1.414l-8 8a1 1 0 01-1.414 0l-4-4a1 1 0 011.414-1.414L8 12.586l7.293-7.293a1 1 0 011.414 0z" clip-rule="evenodd"/></svg>
                            <span>Streaming HD dan rapat kerja daring</span>
                        </li>
                        <li>
                            <svg class="dn-plan-check" aria-hidden="true" viewBox="0 0 20 20" fill="currentColor"><path fill-rule="evenodd" d="M16.707 5.293a1 1 0 010 1.414l-8 8a1 1 0 01-1.414 0l-4-4a1 1 0 011.414-1.414L8 12.586l7.293-7.293a1 1 0 011.414 0z" clip-rule="evenodd"/></svg>
                            <span>Dukungan bantuan teknis 24/7</span>
                        </li>
                    </ul>
                    <a href="https://wa.me/6285256486282?text=Halo%20Admin%20DreamNet,%20saya%20tertarik%20berlangganan%20paket%2015%20Mbps" target="_blank" rel="noopener noreferrer" class="dn-btn dn-btn-cyan dn-btn-block">
                        Daftar Paket 15 Mbps
                    </a>
                </article>

                {{-- 20 Mbps --}}
                <article class="dn-plan-card dn-reveal" data-delay="2">
                    <span class="dn-plan-tier">KELUARGA</span>
                    <h3 class="dn-plan-speed">20 Mbps</h3>
                    <div class="dn-plan-price">
                        <span class="dn-plan-amount">Rp 230.000</span>
                        <span class="dn-plan-unit">/bulan</span>
                    </div>
                    <ul class="dn-plan-features">
                        <li>
                            <svg class="dn-plan-check" aria-hidden="true" viewBox="0 0 20 20" fill="currentColor"><path fill-rule="evenodd" d="M16.707 5.293a1 1 0 010 1.414l-8 8a1 1 0 01-1.414 0l-4-4a1 1 0 011.414-1.414L8 12.586l7.293-7.293a1 1 0 011.414 0z" clip-rule="evenodd"/></svg>
                            <span>Internet unlimited tanpa FUP</span>
                        </li>
                        <li>
                            <svg class="dn-plan-check" aria-hidden="true" viewBox="0 0 20 20" fill="currentColor"><path fill-rule="evenodd" d="M16.707 5.293a1 1 0 010 1.414l-8 8a1 1 0 01-1.414 0l-4-4a1 1 0 011.414-1.414L8 12.586l7.293-7.293a1 1 0 011.414 0z" clip-rule="evenodd"/></svg>
                            <span>Kapasitas untuk keluarga besar</span>
                        </li>
                        <li>
                            <svg class="dn-plan-check" aria-hidden="true" viewBox="0 0 20 20" fill="currentColor"><path fill-rule="evenodd" d="M16.707 5.293a1 1 0 010 1.414l-8 8a1 1 0 01-1.414 0l-4-4a1 1 0 011.414-1.414L8 12.586l7.293-7.293a1 1 0 011.414 0z" clip-rule="evenodd"/></svg>
                            <span>Mendukung Smart TV dan perangkat aktif bersamaan</span>
                        </li>
                        <li>
                            <svg class="dn-plan-check" aria-hidden="true" viewBox="0 0 20 20" fill="currentColor"><path fill-rule="evenodd" d="M16.707 5.293a1 1 0 010 1.414l-8 8a1 1 0 01-1.414 0l-4-4a1 1 0 011.414-1.414L8 12.586l7.293-7.293a1 1 0 011.414 0z" clip-rule="evenodd"/></svg>
                            <span>Dukungan bantuan teknis 24/7</span>
                        </li>
                    </ul>
                    <a href="https://wa.me/6285256486282?text=Halo%20Admin%20DreamNet,%20saya%20tertarik%20berlangganan%20paket%2020%20Mbps" target="_blank" rel="noopener noreferrer" class="dn-btn dn-btn-outline dn-btn-block">
                        Daftar Paket 20 Mbps
                    </a>
                </article>

                {{-- 30 Mbps --}}
                <article class="dn-plan-card dn-reveal" data-delay="3">
                    <span class="dn-plan-tier">PREMIUM</span>
                    <h3 class="dn-plan-speed">30 Mbps</h3>
                    <div class="dn-plan-price">
                        <span class="dn-plan-amount">Rp 250.000</span>
                        <span class="dn-plan-unit">/bulan</span>
                    </div>
                    <ul class="dn-plan-features">
                        <li>
                            <svg class="dn-plan-check" aria-hidden="true" viewBox="0 0 20 20" fill="currentColor"><path fill-rule="evenodd" d="M16.707 5.293a1 1 0 010 1.414l-8 8a1 1 0 01-1.414 0l-4-4a1 1 0 011.414-1.414L8 12.586l7.293-7.293a1 1 0 011.414 0z" clip-rule="evenodd"/></svg>
                            <span>Internet unlimited tanpa FUP</span>
                        </li>
                        <li>
                            <svg class="dn-plan-check" aria-hidden="true" viewBox="0 0 20 20" fill="currentColor"><path fill-rule="evenodd" d="M16.707 5.293a1 1 0 010 1.414l-8 8a1 1 0 01-1.414 0l-4-4a1 1 0 011.414-1.414L8 12.586l7.293-7.293a1 1 0 011.414 0z" clip-rule="evenodd"/></svg>
                            <span>Untuk banyak perangkat dan usaha kecil</span>
                        </li>
                        <li>
                            <svg class="dn-plan-check" aria-hidden="true" viewBox="0 0 20 20" fill="currentColor"><path fill-rule="evenodd" d="M16.707 5.293a1 1 0 010 1.414l-8 8a1 1 0 01-1.414 0l-4-4a1 1 0 011.414-1.414L8 12.586l7.293-7.293a1 1 0 011.414 0z" clip-rule="evenodd"/></svg>
                            <span>Streaming 4K dan unggah file besar lebih cepat</span>
                        </li>
                        <li>
                            <svg class="dn-plan-check" aria-hidden="true" viewBox="0 0 20 20" fill="currentColor"><path fill-rule="evenodd" d="M16.707 5.293a1 1 0 010 1.414l-8 8a1 1 0 01-1.414 0l-4-4a1 1 0 011.414-1.414L8 12.586l7.293-7.293a1 1 0 011.414 0z" clip-rule="evenodd"/></svg>
                            <span>Penanganan bantuan prioritas</span>
                        </li>
                    </ul>
                    <a href="https://wa.me/6285256486282?text=Halo%20Admin%20DreamNet,%20saya%20tertarik%20berlangganan%20paket%2030%20Mbps" target="_blank" rel="noopener noreferrer" class="dn-btn dn-btn-outline dn-btn-block">
                        Daftar Paket 30 Mbps
                    </a>
                </article>
            </div>

            <div class="dn-pricing-footnote dn-reveal">
                <span>Pembayaran tagihan bulanan mendukung Virtual Account bank dan QRIS melalui Tripay.</span>
                <a href="#section-cek-tagihan" class="dn-link-inline">Sudah berlangganan? Cek tagihan Anda</a>
            </div>
        </div>
    </section>

    {{-- BAND 4: ASYMMETRIC DIRECT SUPPORT & COVERAGE BAND --}}
    <section class="dn-section-contact" aria-labelledby="contact-heading">
        <div class="dn-container">
            <div class="dn-contact-band dn-reveal">
                <div>
                    <h2 id="contact-heading">Perlu cek jangkauan kabel fiber atau konsultasi pemasangan?</h2>
                    <p>
                        Kirim alamat lokasi Anda di Makassar ke admin DreamNet Indonesia. Tim kami akan memeriksa titik jaringan terdekat dan menjadwalkan instalasi langsung ke rumah atau kantor Anda.
                    </p>
                </div>
                <div class="dn-contact-actions">
                    <a href="https://wa.me/6285256486282?text=Halo%20Admin%20DreamNet,%20saya%20ingin%20bertanya%20informasi%20pemasangan%20internet" target="_blank" rel="noopener noreferrer" class="dn-btn dn-btn-cyan dn-btn-block">
                        Chat WhatsApp Admin
                    </a>
                    <a href="mailto:support@dreamnetindonesia.com" class="dn-btn dn-btn-outline-light dn-btn-block">
                        Kirim Email ke Support
                    </a>
                </div>
            </div>
        </div>
    </section>
@endsection
