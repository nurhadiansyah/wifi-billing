<!DOCTYPE html>
<html lang="id" data-theme="light">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Generator Berita Acara Digital | PT. iForte Global Internet</title>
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
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link rel="stylesheet" href="{{ asset('css/style.css') }}?v={{ filemtime(public_path('css/style.css')) }}">
</head>
<body @if(auth()->check() && auth()->user()->isReadOnly()) data-dn-readonly="true" @endif>
    <a href="#main-content" class="dn-skip-link">Lewati ke formulir berita acara</a>

    <header class="app-header">
        <div class="header-container">
            <div class="brand-wrapper">
                <img
                    src="{{ asset('images/iforte-logo.png') }}"
                    alt="Logo PT. iForte Global Internet"
                    width="112"
                    height="36"
                    class="brand-logo-img"
                    fetchpriority="high"
                >
                <div class="brand-text-col">
                    <h1 class="brand-title">Generator Berita Acara Digital</h1>
                    <div class="brand-sub">PT. iForte Global Internet &bull; Penyusunan &amp; Arsip PDF Resmi</div>
                </div>
            </div>

            <nav class="header-actions" aria-label="Tindakan cepat dokumen">
                <a href="{{ auth()->check() ? (in_array(auth()->user()->role, ['admin', 'viewer'], true) ? route('admin.dashboard') : route('client.dashboard')) : url('/') }}" class="btn btn-secondary btn-sm">
                    <i class="fa-solid fa-arrow-left" aria-hidden="true"></i> Menu Utama
                </a>
                <button type="button" id="btn-demo-fill" class="btn btn-secondary btn-sm">
                    <i class="fa-regular fa-file-lines" aria-hidden="true"></i> Muat Placeholder Uji
                </button>
                <a href="#riwayat-dokumen" class="btn btn-secondary btn-sm">
                    <i class="fa-solid fa-clock-rotate-left" aria-hidden="true"></i> Riwayat Arsip
                </a>
                <button type="button" id="btn-reset-form" class="btn btn-outline-danger btn-sm">
                    <i class="fa-solid fa-arrow-rotate-left" aria-hidden="true"></i> Reset
                </button>
                <button
                    type="button"
                    class="btn btn-secondary btn-sm"
                    data-dn-theme-toggle
                    aria-pressed="false"
                    aria-label="Ganti ke mode gelap"
                >
                    <svg data-dn-icon="moon" aria-hidden="true" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                        <path d="M21 12.79A9 9 0 1 1 11.21 3 7 7 0 0 0 21 12.79z"></path>
                    </svg>
                    <svg data-dn-icon="sun" aria-hidden="true" style="display:none;" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                        <circle cx="12" cy="12" r="4"></circle>
                        <path d="M12 2v2M12 20v2M4.93 4.93l1.41 1.41M17.66 17.66l1.41 1.41M2 12h2M20 12h2M6.34 17.66l-1.41 1.41M19.07 4.93l-1.41 1.41"></path>
                    </svg>
                    <span data-dn-theme-label>Gelap</span>
                </button>
            </nav>
        </div>
    </header>

    <main id="main-content" class="main-wrapper" tabindex="-1">
        @if(auth()->check() && auth()->user()->isReadOnly())
            <div class="alert-banner" style="background-color: var(--ba-info-bg); color: var(--ba-info-ink);" role="status">
                <i class="fa-solid fa-eye" aria-hidden="true"></i>
                <span><strong>Mode Lihat Saja (Read-Only):</strong> Anda dapat meninjau pratinjau dan riwayat arsip, namun penyimpanan atau penghapusan dokumen dinonaktifkan.</span>
            </div>
        @endif
        @if(session('success'))
            <div class="alert-banner alert-success" role="status">
                <i class="fa-solid fa-circle-check" aria-hidden="true"></i>
                <span>{{ session('success') }}</span>
            </div>
        @endif

        <div class="split-layout">
            {{-- LEFT PANEL: FORM INPUTS --}}
            <section class="work-panel" aria-labelledby="form-heading">
                <div class="panel-header">
                    <h2 id="form-heading" class="panel-title">Form Pengisian Berita Acara</h2>
                    <span class="panel-meta">Format A4 Resmi</span>
                </div>

                <form id="form-berita-acara" action="{{ route('berita-acara.generate') }}" method="POST">
                    @csrf
                    <input type="hidden" name="action_type" id="action_type" value="download">

                    <fieldset class="form-section" style="border: 1px solid var(--ba-border);">
                        <legend class="section-label">
                            <span class="section-num" aria-hidden="true">1</span> Kategori Pekerjaan
                        </legend>
                        <div class="job-types-grid">
                            <label class="job-card" for="chk_installation">
                                <input type="checkbox" name="tipe_pekerjaan[]" value="installation" id="chk_installation" checked>
                                <span class="job-card-inner">
                                    <span class="job-check-box" aria-hidden="true"><i class="fa-solid fa-check"></i></span>
                                    <span class="job-card-title">Installation</span>
                                </span>
                            </label>
                            <label class="job-card" for="chk_maintenance">
                                <input type="checkbox" name="tipe_pekerjaan[]" value="maintenance" id="chk_maintenance">
                                <span class="job-card-inner">
                                    <span class="job-check-box" aria-hidden="true"><i class="fa-solid fa-check"></i></span>
                                    <span class="job-card-title">Maintenance</span>
                                </span>
                            </label>
                            <label class="job-card" for="chk_technical_visit">
                                <input type="checkbox" name="tipe_pekerjaan[]" value="technical_visit" id="chk_technical_visit">
                                <span class="job-card-inner">
                                    <span class="job-check-box" aria-hidden="true"><i class="fa-solid fa-check"></i></span>
                                    <span class="job-card-title">Technical Visit</span>
                                </span>
                            </label>
                        </div>
                    </fieldset>

                    <div class="form-section">
                        <div class="section-label">
                            <span class="section-num" aria-hidden="true">2</span> Waktu Pelaksanaan
                        </div>
                        <div class="form-group">
                            <label class="form-label" for="date_picker">Pilih Tanggal (mengisi Hari, Tanggal, Bulan, dan Tahun otomatis)</label>
                            <input type="date" id="date_picker" class="form-control" value="{{ date('Y-m-d') }}">
                        </div>

                        <div class="form-grid-4">
                            <div class="form-group">
                                <label class="form-label" for="hari">Hari</label>
                                <input type="text" name="hari" id="hari" class="form-control" value="{{ $currentDay }}" placeholder="Senin">
                            </div>
                            <div class="form-group">
                                <label class="form-label" for="tanggal">Tanggal</label>
                                <input type="text" name="tanggal" id="tanggal" class="form-control" value="{{ $currentDate }}" placeholder="01">
                            </div>
                            <div class="form-group">
                                <label class="form-label" for="bulan">Bulan</label>
                                <input type="text" name="bulan" id="bulan" class="form-control" value="{{ $currentMonth }}" placeholder="Januari">
                            </div>
                            <div class="form-group">
                                <label class="form-label" for="tahun">Tahun</label>
                                <input type="text" name="tahun" id="tahun" class="form-control" value="{{ $currentYear }}" placeholder="{{ date('Y') }}">
                            </div>
                        </div>
                    </div>

                    <div class="form-section">
                        <div class="section-label">
                            <span class="section-num" aria-hidden="true">3</span> Pihak Pertama (Pelanggan)
                        </div>
                        <div class="form-group">
                            <label class="form-label" for="pelanggan_instansi">Nama Pelanggan / Perusahaan</label>
                            <input type="text" name="pelanggan_instansi" id="pelanggan_instansi" class="form-control" placeholder="Masukkan nama perusahaan atau instansi pelanggan">
                        </div>

                        <div class="form-grid-2">
                            <div class="form-group">
                                <label class="form-label" for="pelanggan_diwakili">Yang diwakili oleh</label>
                                <input type="text" name="pelanggan_diwakili" id="pelanggan_diwakili" class="form-control" placeholder="Nama perwakilan pelanggan">
                            </div>
                            <div class="form-group">
                                <label class="form-label" for="pelanggan_nama">Nama Lengkap PIC</label>
                                <input type="text" name="pelanggan_nama" id="pelanggan_nama" class="form-control" placeholder="Nama lengkap penanggung jawab">
                            </div>
                        </div>

                        <div class="form-group">
                            <label class="form-label" for="pelanggan_jabatan">Jabatan</label>
                            <input type="text" name="pelanggan_jabatan" id="pelanggan_jabatan" class="form-control" placeholder="Jabatan perwakilan pelanggan">
                        </div>

                        <div class="form-group">
                            <label class="form-label" for="pelanggan_alamat">Alamat Lengkap (maksimal 2 baris untuk format surat)</label>
                            <textarea name="pelanggan_alamat" id="pelanggan_alamat" class="form-control" rows="2" placeholder="Baris 1: Nama gedung dan jalan&#10;Baris 2: Kota dan kode pos"></textarea>
                        </div>
                    </div>

                    <div class="form-section">
                        <div class="section-label">
                            <span class="section-num" aria-hidden="true">4</span> Pihak Kedua (PT. iForte Global Internet)
                        </div>
                        <div class="form-grid-2">
                            <div class="form-group">
                                <label class="form-label" for="iforte_nama">Nama Petugas / Engineer</label>
                                <input type="text" name="iforte_nama" id="iforte_nama" class="form-control" placeholder="Nama petugas lapangan">
                            </div>
                            <div class="form-group">
                                <label class="form-label" for="iforte_jabatan">Jabatan Petugas</label>
                                <input type="text" name="iforte_jabatan" id="iforte_jabatan" class="form-control" placeholder="Contoh: Field Project Engineer">
                            </div>
                        </div>
                    </div>

                    <div class="form-section">
                        <div class="section-label">
                            <span class="section-num" aria-hidden="true">5</span> Uraian Pekerjaan / Keterangan
                        </div>
                        <div class="form-group">
                            <label class="form-label" for="keterangan">Keterangan Aktivasi / Maintenance / Visit (1 baris = 1 baris titik pada surat, maksimal 5 baris)</label>
                            <textarea name="keterangan" id="keterangan" class="form-control" rows="5" placeholder="Tuliskan uraian pekerjaan, nomor CID, perangkat terpasang, dan hasil pengukuran jaringan..."></textarea>
                        </div>

                        <div class="snippets-hint">Tambahkan template kalimat teknis cepat:</div>
                        <div class="snippets-bar">
                            <button type="button" class="snippet-pill" data-text="Pemasangan dan konfigurasi Optical Network Terminal (ONT) Fiber Optic">+ Pasang ONT</button>
                            <button type="button" class="snippet-pill" data-text="Penggantian kabel patch cord FO dan SFP transceiver 10G">+ Patch Cord &amp; SFP</button>
                            <button type="button" class="snippet-pill" data-text="Pengukuran redaman kabel FO RX sesuai standar operasional">+ Ukur Redaman FO</button>
                            <button type="button" class="snippet-pill" data-text="Pengetesan Quality of Service (Latency, Jitter, Packet Loss) normal">+ QoS Testing</button>
                            <button type="button" class="snippet-pill" data-text="Serah terima pekerjaan dan layanan dinyatakan beroperasi normal">+ Serah Terima OK</button>
                        </div>
                    </div>

                    <div class="form-section">
                        <div class="section-label">
                            <span class="section-num" aria-hidden="true">6</span> Tanda Tangan Digital (Opsional)
                        </div>
                        <p class="panel-meta" style="margin-bottom: 12px; font-weight: 500;">
                            Tanda tangani menggunakan mouse atau layar sentuh. Bila dikosongkan, dokumen PDF menyediakan ruang kosong untuk tanda tangan basah.
                        </p>

                        <div class="signature-grid">
                            <div class="signature-box">
                                <div class="signature-box-header">
                                    <span class="signature-box-title">Tanda Tangan Pelanggan</span>
                                    <button type="button" class="btn btn-secondary btn-sm btn-clear-sig" aria-label="Hapus tanda tangan pelanggan">
                                        <i class="fa-solid fa-eraser" aria-hidden="true"></i> Hapus
                                    </button>
                                </div>
                                <div class="canvas-wrapper">
                                    <canvas id="canvas-pelanggan" class="signature-canvas" aria-label="Kanvas tanda tangan pelanggan"></canvas>
                                    <div class="canvas-hint">Tanda tangan di sini (Pelanggan)</div>
                                </div>
                                <input type="hidden" name="ttd_pelanggan" id="input-ttd-pelanggan">
                            </div>

                            <div class="signature-box">
                                <div class="signature-box-header">
                                    <span class="signature-box-title">Tanda Tangan iForte</span>
                                    <button type="button" class="btn btn-secondary btn-sm btn-clear-sig" aria-label="Hapus tanda tangan iForte">
                                        <i class="fa-solid fa-eraser" aria-hidden="true"></i> Hapus
                                    </button>
                                </div>
                                <div class="canvas-wrapper">
                                    <canvas id="canvas-iforte" class="signature-canvas" aria-label="Kanvas tanda tangan petugas iForte"></canvas>
                                    <div class="canvas-hint">Tanda tangan di sini (iForte)</div>
                                </div>
                                <input type="hidden" name="ttd_iforte" id="input-ttd-iforte">
                            </div>
                        </div>
                    </div>

                    <div class="action-card">
                        <label class="action-checkbox-label" for="save_to_db">
                            <input type="checkbox" id="save_to_db" name="save_to_db" value="1" checked>
                            <span>Simpan otomatis ke riwayat arsip</span>
                        </label>

                        <div class="action-buttons-group">
                            <button type="button" id="btn-live-preview" class="btn btn-secondary">
                                <i class="fa-regular fa-eye" aria-hidden="true"></i> Pratinjau PDF
                            </button>
                            <button type="submit" class="btn btn-primary">
                                <i class="fa-solid fa-file-arrow-down" aria-hidden="true"></i> Unduh PDF
                            </button>
                        </div>
                    </div>
                </form>
            </section>

            {{-- RIGHT PANEL: REAL-TIME PAPER PREVIEW --}}
            <aside class="preview-sticky" aria-labelledby="preview-heading">
                <div class="work-panel" style="padding: 18px;">
                    <div class="panel-header" style="margin-bottom: 12px; padding-bottom: 10px;">
                        <h2 id="preview-heading" class="panel-title" style="font-size: 1.05rem;">Pratinjau Kertas A4</h2>
                        <div class="preview-controls">
                            <span id="zoom-level-label" class="panel-meta" aria-live="polite">100%</span>
                            <button type="button" id="btn-zoom-out" class="btn btn-secondary btn-sm" aria-label="Perkecil pratinjau kertas" style="padding: 6px 10px;">
                                <i class="fa-solid fa-minus" aria-hidden="true"></i>
                            </button>
                            <button type="button" id="btn-zoom-reset" class="btn btn-secondary btn-sm" aria-label="Kembalikan pratinjau ke 100 persen" style="padding: 6px 10px;">
                                <i class="fa-solid fa-expand" aria-hidden="true"></i>
                            </button>
                            <button type="button" id="btn-zoom-in" class="btn btn-secondary btn-sm" aria-label="Perbesar pratinjau kertas" style="padding: 6px 10px;">
                                <i class="fa-solid fa-plus" aria-hidden="true"></i>
                            </button>
                        </div>
                    </div>

                    <div class="a4-paper-wrapper">
                        <div class="a4-paper" id="a4-paper-element">
                            <table class="pv-header-table">
                                <tr>
                                    <td style="width: 45%;">
                                        <img src="{{ asset('images/iforte-logo.png') }}" width="120" height="38" class="pv-logo" alt="iForte">
                                    </td>
                                    <td class="pv-company-info">
                                        <div class="pv-company-name">PT. iFORTE GLOBAL INTERNET</div>
                                        <div>MENARA BCA - 41<sup>st</sup> Floor</div>
                                        <div>Jl. MH. Thamrin No. 1</div>
                                        <div>Jakarta 10310</div>
                                        <div>Tel. (021) 2358 6320</div>
                                        <div>Fax. (021) 2358 6321</div>
                                    </td>
                                </tr>
                            </table>

                            <div class="pv-title">BERITA ACARA</div>

                            <div class="pv-checkbox-row">
                                <div>
                                    <span class="pv-chk-box" id="pv-chk-installation">&#10003;</span>
                                    <span>Installation</span>
                                </div>
                                <div>
                                    <span class="pv-chk-box" id="pv-chk-maintenance">&nbsp;</span>
                                    <span>Maintenance</span>
                                </div>
                                <div>
                                    <span class="pv-chk-box" id="pv-chk-technical_visit">&nbsp;</span>
                                    <span>Technical Visit</span>
                                </div>
                            </div>

                            <div class="pv-body-text">
                                Pada hari ini <span class="pv-dots" id="pv-hari">{{ $currentDay }}</span>,
                                tanggal <span class="pv-dots" id="pv-tanggal">{{ $currentDate }}</span>,
                                bulan <span class="pv-dots" id="pv-bulan">{{ $currentMonth }}</span>,
                                tahun <span class="pv-dots" id="pv-tahun">{{ $currentYear }}</span>.<br>
                                Yang bertanda tangan di bawah ini:
                            </div>

                            <table class="pv-table">
                                <tr>
                                    <td style="width: 18px;">I.</td>
                                    <td style="width: 125px;">Pelanggan</td>
                                    <td style="width: 10px;">:</td>
                                    <td class="pv-val" id="pv-pelanggan-instansi"></td>
                                </tr>
                                <tr>
                                    <td></td>
                                    <td>Yang diwakili oleh</td>
                                    <td>:</td>
                                    <td class="pv-val" id="pv-pelanggan-diwakili"></td>
                                </tr>
                                <tr>
                                    <td></td>
                                    <td>Nama</td>
                                    <td>:</td>
                                    <td class="pv-val" id="pv-pelanggan-nama"></td>
                                </tr>
                                <tr>
                                    <td></td>
                                    <td>Jabatan</td>
                                    <td>:</td>
                                    <td class="pv-val" id="pv-pelanggan-jabatan"></td>
                                </tr>
                                <tr>
                                    <td></td>
                                    <td>Alamat</td>
                                    <td>:</td>
                                    <td class="pv-val" id="pv-pelanggan-alamat-1"></td>
                                </tr>
                                <tr>
                                    <td></td>
                                    <td></td>
                                    <td></td>
                                    <td class="pv-val" id="pv-pelanggan-alamat-2"></td>
                                </tr>
                            </table>
                            <div style="font-size: 8.5pt; margin-left: 18px; margin-bottom: 6px;">
                                Dalam hal ini disebut <strong>PIHAK PERTAMA</strong>
                            </div>

                            <table class="pv-table" style="margin-top: 4px;">
                                <tr>
                                    <td style="width: 18px;">II.</td>
                                    <td colspan="3" style="font-weight: bold;">PT. iFORTE GLOBAL INTERNET</td>
                                </tr>
                                <tr>
                                    <td></td>
                                    <td style="width: 125px;">Nama</td>
                                    <td style="width: 10px;">:</td>
                                    <td class="pv-val" id="pv-iforte-nama"></td>
                                </tr>
                                <tr>
                                    <td></td>
                                    <td>Jabatan</td>
                                    <td>:</td>
                                    <td class="pv-val" id="pv-iforte-jabatan"></td>
                                </tr>
                            </table>
                            <div style="font-size: 8.5pt; margin-left: 18px; margin-bottom: 6px;">
                                Dalam hal ini disebut <strong>PIHAK KEDUA</strong>
                            </div>

                            <div class="pv-statement">
                                Dengan ini menyatakan bahwa PIHAK KEDUA telah melakukan instalasi &amp; aktivasi / maintenance / technical visit jaringan dengan keterangan sebagai berikut:
                            </div>

                            <div class="pv-statement-lines">
                                <div class="pv-sline" id="pv-keterangan-0"></div>
                                <div class="pv-sline" id="pv-keterangan-1"></div>
                                <div class="pv-sline" id="pv-keterangan-2"></div>
                                <div class="pv-sline" id="pv-keterangan-3"></div>
                                <div class="pv-sline" id="pv-keterangan-4"></div>
                            </div>

                            <div class="pv-body-text" style="margin-bottom: 8px;">
                                Dan telah dinyatakan dapat beroperasi dengan baik pada tanggal tersebut di atas. Demikianlah berita acara ini dibuat dan ditandatangani bersama untuk dipergunakan sebagaimana semestinya.
                            </div>

                            <table class="pv-signatures">
                                <tr>
                                    <td>
                                        <div class="pv-sig-title">Pelanggan</div>
                                        <div class="pv-sig-box">
                                            <img id="pv-sig-img-pelanggan" class="pv-sig-img" style="display: none;" alt="Tanda tangan pelanggan">
                                        </div>
                                        <table class="pv-sig-meta-table">
                                            <tr>
                                                <td class="pv-sig-meta-label">Nama &nbsp;&nbsp;&nbsp;:</td>
                                                <td class="pv-sig-meta-val" id="pv-sig-nama-pelanggan"></td>
                                            </tr>
                                            <tr>
                                                <td class="pv-sig-meta-label">Jabatan :</td>
                                                <td class="pv-sig-meta-val" id="pv-sig-jabatan-pelanggan"></td>
                                            </tr>
                                        </table>
                                    </td>
                                    <td>
                                        <div class="pv-sig-title">PT. iForte Global Internet</div>
                                        <div class="pv-sig-box">
                                            <img id="pv-sig-img-iforte" class="pv-sig-img" style="display: none;" alt="Tanda tangan PT iForte Global Internet">
                                        </div>
                                        <table class="pv-sig-meta-table">
                                            <tr>
                                                <td class="pv-sig-meta-label">Nama &nbsp;&nbsp;&nbsp;:</td>
                                                <td class="pv-sig-meta-val" id="pv-sig-nama-iforte"></td>
                                            </tr>
                                            <tr>
                                                <td class="pv-sig-meta-label">Jabatan :</td>
                                                <td class="pv-sig-meta-val" id="pv-sig-jabatan-iforte"></td>
                                            </tr>
                                        </table>
                                    </td>
                                </tr>
                            </table>
                        </div>
                    </div>
                </div>
            </aside>
        </div>

        {{-- ARCHIVE HISTORY --}}
        <section class="work-panel history-section" id="riwayat-dokumen" aria-labelledby="history-heading">
            <div class="panel-header">
                <h2 id="history-heading" class="panel-title">Riwayat Arsip Berita Acara</h2>
                <span class="tag-badge">{{ count($recentDocs) }} Dokumen Tersimpan</span>
            </div>

            @if(count($recentDocs) > 0)
                <div class="history-table-wrapper">
                    <table class="history-table">
                        <thead>
                            <tr>
                                <th>Tanggal Dibuat</th>
                                <th>Instansi Pelanggan</th>
                                <th>Kategori Pekerjaan</th>
                                <th>Petugas iForte</th>
                                <th style="text-align: right;">Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($recentDocs as $doc)
                                <tr>
                                    <td>
                                        <div style="font-weight: 700;">{{ $doc->hari }}, {{ $doc->tanggal }} {{ $doc->bulan }} {{ $doc->tahun }}</div>
                                        <div style="font-size: 0.78rem; color: var(--ba-ink-muted);">{{ $doc->created_at->format('d/m/Y H:i') }} WIB</div>
                                    </td>
                                    <td>
                                        <div style="font-weight: 700;">{{ $doc->pelanggan_instansi ?: 'Tanpa Nama Pelanggan' }}</div>
                                        <div style="font-size: 0.82rem; color: var(--ba-ink-muted);">PIC: {{ $doc->pelanggan_nama ?: '-' }} ({{ $doc->pelanggan_jabatan ?: '-' }})</div>
                                    </td>
                                    <td>
                                        @if(is_array($doc->tipe_pekerjaan))
                                            @foreach($doc->tipe_pekerjaan as $tipe)
                                                <span class="tag-badge">{{ ucfirst(str_replace('_', ' ', $tipe)) }}</span>
                                            @endforeach
                                        @else
                                            <span class="tag-badge">General</span>
                                        @endif
                                    </td>
                                    <td>
                                        <div style="font-weight: 600;">{{ $doc->iforte_nama ?: '-' }}</div>
                                        <div style="font-size: 0.8rem; color: var(--ba-ink-muted);">{{ $doc->iforte_jabatan ?: '-' }}</div>
                                    </td>
                                    <td style="text-align: right;">
                                        <div style="display: inline-flex; gap: 6px; flex-wrap: wrap; justify-content: flex-end;">
                                            <a href="{{ route('berita-acara.preview', $doc->id) }}" target="_blank" rel="noopener noreferrer" class="btn btn-secondary btn-sm">
                                                <i class="fa-regular fa-eye" aria-hidden="true"></i> Pratinjau
                                            </a>
                                            <a href="{{ route('berita-acara.download', $doc->id) }}" class="btn btn-primary btn-sm">
                                                <i class="fa-solid fa-download" aria-hidden="true"></i> Unduh
                                            </a>
                                            <form action="{{ route('berita-acara.destroy', $doc->id) }}" method="POST" onsubmit="return confirm('Hapus Berita Acara ini dari riwayat arsip?');" style="display: inline;">
                                                @csrf
                                                @method('DELETE')
                                                <button type="submit" class="btn btn-outline-danger btn-sm" aria-label="Hapus arsip berita acara {{ $doc->pelanggan_instansi ?: $doc->id }}">
                                                    <i class="fa-solid fa-trash" aria-hidden="true"></i>
                                                </button>
                                            </form>
                                        </div>
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            @else
                <div style="text-align: center; padding: 36px 20px; color: var(--ba-ink-muted);">
                    <p style="font-size: 1rem; font-weight: 700; color: var(--ba-ink); margin-bottom: 6px;">Belum ada arsip Berita Acara tersimpan</p>
                    <p style="font-size: 0.88rem;">Lengkapi formulir di atas lalu klik <strong>Unduh PDF</strong> dengan opsi simpan arsip aktif untuk menyimpan dokumen pertama Anda.</p>
                </div>
            @endif
        </section>
    </main>

    {{-- PDF PREVIEW MODAL (Escape closable + accessible focus return) --}}
    <div class="modal-overlay" id="modal-pdf-preview" role="dialog" aria-modal="true" aria-labelledby="modal-pdf-title" aria-hidden="true">
        <div class="modal-box">
            <div class="modal-header">
                <h2 class="modal-title" id="modal-pdf-title">Pratinjau Dokumen PDF</h2>
                <button type="button" class="btn btn-secondary btn-sm" id="modal-close-btn">
                    <i class="fa-solid fa-xmark" aria-hidden="true"></i> Tutup
                </button>
            </div>
            <div class="modal-body">
                <iframe name="modal-pdf-iframe" id="modal-pdf-iframe" title="Pratinjau PDF Berita Acara" class="modal-iframe"></iframe>
            </div>
        </div>
    </div>

    <div id="ba-live-status" role="status" aria-live="polite" style="position:fixed;bottom:20px;right:20px;z-index:1100;pointer-events:none;"></div>

    <script src="{{ asset('js/dreamnet-ui.js') }}?v={{ filemtime(public_path('js/dreamnet-ui.js')) }}" defer></script>
    <script src="{{ asset('js/app.js') }}?v={{ filemtime(public_path('js/app.js')) }}" defer></script>
</body>
</html>
