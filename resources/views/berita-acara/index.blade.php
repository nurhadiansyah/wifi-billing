<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>iForte - Generator Berita Acara Digital & PDF</title>
    <!-- Modern Typography -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <!-- Lucide Icons -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <!-- App Styles -->
    <link rel="stylesheet" href="{{ asset('css/style.css') }}">
</head>
<body>

    <!-- Header / Navbar -->
    <header class="app-header">
        <div class="header-container">
            <div class="brand-wrapper">
                <img src="{{ asset('images/iforte-logo.png') }}" alt="iForte Logo" class="brand-logo-img">
                <div class="brand-text-col">
                    <div class="brand-title">
                        Berita Acara Generator
                        <span class="badge-tag">iForte System</span>
                    </div>
                    <div class="brand-sub">PT. iFORTE GLOBAL INTERNET &bull; Official Document Generator</div>
                </div>
            </div>

            <div class="header-actions">
                <a href="{{ auth()->check() ? (auth()->user()->role === 'admin' ? route('admin.dashboard') : route('client.dashboard')) : url('/') }}" class="btn btn-secondary btn-sm" title="Kembali ke Aplikasi Utama">
                    <i class="fa-solid fa-arrow-left"></i> Menu Utama
                </a>
                <button type="button" id="btn-demo-fill" class="btn btn-secondary btn-sm" title="Isi form otomatis dengan data contoh">
                    <i class="fa-solid fa-wand-magic-sparkles" style="color: #60a5fa;"></i> Isi Contoh Data
                </button>
                <a href="#riwayat-dokumen" class="btn btn-secondary btn-sm">
                    <i class="fa-solid fa-clock-rotate-left"></i> Riwayat Arsip
                </a>
                <button type="button" id="btn-reset-form" class="btn btn-outline-danger btn-sm" title="Kosongkan formulir">
                    <i class="fa-solid fa-arrow-rotate-left"></i> Reset
                </button>
            </div>
        </div>
    </header>

    <!-- Main Container -->
    <main class="main-wrapper">

        @if(session('success'))
            <div class="alert-banner alert-success">
                <i class="fa-solid fa-circle-check"></i>
                <span>{{ session('success') }}</span>
            </div>
        @endif

        <div class="split-layout">

            <!-- LEFT PANEL: FORM INPUTS -->
            <div class="glass-panel">
                <div class="panel-header">
                    <h2 class="panel-title">
                        <i class="fa-solid fa-file-pen"></i> Form Pengisian Berita Acara
                    </h2>
                    <span style="font-size: 0.8rem; color: var(--text-muted);">Format Resmi Sesuai Template</span>
                </div>

                <form id="form-berita-acara" action="{{ route('berita-acara.generate') }}" method="POST">
                    @csrf
                    <input type="hidden" name="action_type" id="action_type" value="download">

                    <!-- Section 1: Tipe Pekerjaan -->
                    <div class="form-section">
                        <div class="section-label">
                            <i class="fa-solid fa-list-check"></i> 1. Kategori Pekerjaan
                        </div>
                        <div class="job-types-grid">
                            <label class="job-card">
                                <input type="checkbox" name="tipe_pekerjaan[]" value="installation" id="chk_installation" checked>
                                <div class="job-card-inner">
                                    <div class="job-check-box"><i class="fa-solid fa-check"></i></div>
                                    <span class="job-card-title">Installation</span>
                                </div>
                            </label>
                            <label class="job-card">
                                <input type="checkbox" name="tipe_pekerjaan[]" value="maintenance" id="chk_maintenance">
                                <div class="job-card-inner">
                                    <div class="job-check-box"><i class="fa-solid fa-check"></i></div>
                                    <span class="job-card-title">Maintenance</span>
                                </div>
                            </label>
                            <label class="job-card">
                                <input type="checkbox" name="tipe_pekerjaan[]" value="technical_visit" id="chk_technical_visit">
                                <div class="job-card-inner">
                                    <div class="job-check-box"><i class="fa-solid fa-check"></i></div>
                                    <span class="job-card-title">Technical Visit</span>
                                </div>
                            </label>
                        </div>
                    </div>

                    <!-- Section 2: Waktu Pelaksanaan -->
                    <div class="form-section">
                        <div class="section-label">
                            <i class="fa-regular fa-calendar-days"></i> 2. Waktu Pelaksanaan Berita Acara
                        </div>
                        <div class="form-group" style="margin-bottom: 12px;">
                            <label class="form-label">Pilih Tanggal Cepat (Otomatis mengisi Hari, Tanggal, Bulan, Tahun):</label>
                            <input type="date" id="date_picker" class="form-control" value="{{ date('Y-m-d') }}">
                        </div>

                        <div class="form-grid-4">
                            <div class="form-group">
                                <label class="form-label" for="hari">Hari</label>
                                <input type="text" name="hari" id="hari" class="form-control" value="{{ $currentDay }}" placeholder="Senin">
                            </div>
                            <div class="form-group">
                                <label class="form-label" for="tanggal">Tanggal</label>
                                <input type="text" name="tanggal" id="tanggal" class="form-control" value="{{ $currentDate }}" placeholder="16">
                            </div>
                            <div class="form-group">
                                <label class="form-label" for="bulan">Bulan</label>
                                <input type="text" name="bulan" id="bulan" class="form-control" value="{{ $currentMonth }}" placeholder="Oktober">
                            </div>
                            <div class="form-group">
                                <label class="form-label" for="tahun">Tahun</label>
                                <input type="text" name="tahun" id="tahun" class="form-control" value="{{ $currentYear }}" placeholder="2026">
                            </div>
                        </div>
                    </div>

                    <!-- Section 3: Pihak Pertama (Pelanggan) -->
                    <div class="form-section">
                        <div class="section-label">
                            <i class="fa-solid fa-building-user"></i> 3. Pihak Pertama (Pelanggan)
                        </div>
                        <div class="form-group">
                            <label class="form-label" for="pelanggan_instansi">I. Nama Pelanggan / Perusahaan</label>
                            <input type="text" name="pelanggan_instansi" id="pelanggan_instansi" class="form-control" placeholder="Contoh: PT. BANK CENTRAL ASIA TBK" value="PT. BANK CENTRAL ASIA TBK">
                        </div>

                        <div class="form-grid-2">
                            <div class="form-group">
                                <label class="form-label" for="pelanggan_diwakili">Yang diwakili oleh</label>
                                <input type="text" name="pelanggan_diwakili" id="pelanggan_diwakili" class="form-control" placeholder="Nama Perwakilan" value="Bpk. Hendra Gunawan">
                            </div>
                            <div class="form-group">
                                <label class="form-label" for="pelanggan_nama">Nama Lengkap</label>
                                <input type="text" name="pelanggan_nama" id="pelanggan_nama" class="form-control" placeholder="Nama PIC Pelanggan" value="Hendra Gunawan">
                            </div>
                        </div>

                        <div class="form-group">
                            <label class="form-label" for="pelanggan_jabatan">Jabatan</label>
                            <input type="text" name="pelanggan_jabatan" id="pelanggan_jabatan" class="form-control" placeholder="Contoh: IT Infrastructure Manager" value="Head of IT Infrastructure & Network">
                        </div>

                        <div class="form-group">
                            <label class="form-label" for="pelanggan_alamat">Alamat Lengkap</label>
                            <textarea name="pelanggan_alamat" id="pelanggan_alamat" class="form-control" rows="2" placeholder="Alamat kantor pelanggan (Maks. 2 baris)">Menara BCA Lt. 28, Jl. M.H. Thamrin No. 1&#10;Jakarta Pusat, DKI Jakarta 10310</textarea>
                        </div>
                    </div>

                    <!-- Section 4: Pihak Kedua (PT. iForte Global Internet) -->
                    <div class="form-section">
                        <div class="section-label">
                            <i class="fa-solid fa-network-wired"></i> 4. Pihak Kedua (PT. iFORTE GLOBAL INTERNET)
                        </div>
                        <div class="form-grid-2">
                            <div class="form-group">
                                <label class="form-label" for="iforte_nama">Nama Petugas / Engineer</label>
                                <input type="text" name="iforte_nama" id="iforte_nama" class="form-control" placeholder="Nama Petugas iForte" value="Rian Pratama, S.T.">
                            </div>
                            <div class="form-group">
                                <label class="form-label" for="iforte_jabatan">Jabatan Petugas</label>
                                <input type="text" name="iforte_jabatan" id="iforte_jabatan" class="form-control" placeholder="Contoh: Field Project Engineer" value="Field Project Engineer iForte">
                            </div>
                        </div>
                    </div>

                    <!-- Section 5: Keterangan Pekerjaan -->
                    <div class="form-section">
                        <div class="section-label">
                            <i class="fa-solid fa-list-ol"></i> 5. Uraian Pekerjaan / Keterangan
                        </div>
                        <div class="form-group">
                            <label class="form-label" for="keterangan">Keterangan Aktivasi / Maintenance / Visit (Masing-masing baris mewakili 1 baris titik-titik pada surat):</label>
                            <textarea name="keterangan" id="keterangan" class="form-control" rows="5" placeholder="Tuliskan hingga 5 poin keterangan pekerjaan...">Aktivasi link Metro-E Dedicated 500 Mbps CID: IF-BCA-2026-9081
Pemasangan & konfigurasi Router Cisco ISR 4331 + SFP 10G di Rack Room 3B
Hasil pengetesan latency 1.8ms ke Core iForte, Packet Loss 0%, Jitter 0.2ms
Uji coba throughput stabil 500 Mbps download & 500 Mbps upload (1:1)
Koneksi telah diserahterimakan dan berjalan normal operasional.</textarea>
                        </div>

                        <!-- Snippets -->
                        <div style="font-size: 0.78rem; color: var(--text-muted); margin-top: 6px;">💡 Klik contoh keterangan cepat di bawah ini untuk menambahkan:</div>
                        <div class="snippets-bar">
                            <span class="snippet-pill" data-text="Pemasangan dan konfigurasi Optical Network Terminal (ONT) Fiber Optic">+ Pasang ONT</span>
                            <span class="snippet-pill" data-text="Penggantian kabel patch cord FO dan SFP transceiver 10G">+ Patch Cord & SFP</span>
                            <span class="snippet-pill" data-text="Pengukuran redaman kabel FO RX: -18.2 dBm (Standar Baik)">+ Ukur Redaman FO</span>
                            <span class="snippet-pill" data-text="Pengetesan Quality of Service: Latency < 2ms, Jitter 0.1ms, Packet Loss 0%">+ QoS Testing</span>
                            <span class="snippet-pill" data-text="Serah terima pekerjaan dan dinyatakan beroperasi normal lancar">+ Serah Terima OK</span>
                        </div>
                    </div>

                    <!-- Section 6: Tanda Tangan Digital -->
                    <div class="form-section">
                        <div class="section-label">
                            <i class="fa-solid fa-signature"></i> 6. Tanda Tangan Digital (Opsional)
                        </div>
                        <p style="font-size: 0.8rem; color: var(--text-muted); margin-bottom: 12px;">
                            Tanda tangani langsung di bawah ini menggunakan mouse atau touchscreen. Jika dikosongkan, dokumen PDF akan menyediakan ruang kosong untuk tanda tangan basah fisik.
                        </p>

                        <div class="signature-grid">
                            <!-- Pelanggan Signature -->
                            <div class="signature-box">
                                <div class="signature-box-header">
                                    <span class="signature-box-title">Tanda Tangan Pelanggan</span>
                                    <button type="button" class="btn btn-secondary btn-sm btn-clear-sig">
                                        <i class="fa-solid fa-eraser"></i> Hapus
                                    </button>
                                </div>
                                <div class="canvas-wrapper">
                                    <canvas id="canvas-pelanggan" class="signature-canvas"></canvas>
                                    <div class="canvas-hint">Tanda tangan di sini (Pelanggan)</div>
                                </div>
                                <input type="hidden" name="ttd_pelanggan" id="input-ttd-pelanggan">
                            </div>

                            <!-- iForte Signature -->
                            <div class="signature-box">
                                <div class="signature-box-header">
                                    <span class="signature-box-title">Tanda Tangan iForte</span>
                                    <button type="button" class="btn btn-secondary btn-sm btn-clear-sig">
                                        <i class="fa-solid fa-eraser"></i> Hapus
                                    </button>
                                </div>
                                <div class="canvas-wrapper">
                                    <canvas id="canvas-iforte" class="signature-canvas"></canvas>
                                    <div class="canvas-hint">Tanda tangan di sini (iForte)</div>
                                </div>
                                <input type="hidden" name="ttd_iforte" id="input-ttd-iforte">
                            </div>
                        </div>
                    </div>

                    <!-- Action Bar -->
                    <div class="action-card">
                        <label class="action-checkbox-label">
                            <input type="checkbox" name="save_to_db" value="1" checked style="width: 18px; height: 18px; accent-color: var(--brand-primary);">
                            <span>Simpan otomatis ke riwayat arsip</span>
                        </label>

                        <div class="action-buttons-group">
                            <button type="button" id="btn-live-preview" class="btn btn-secondary">
                                <i class="fa-solid fa-eye"></i> Live Preview PDF
                            </button>
                            <button type="submit" class="btn btn-primary">
                                <i class="fa-solid fa-file-arrow-down"></i> Download PDF Sekarang
                            </button>
                        </div>
                    </div>

                </form>
            </div>

            <!-- RIGHT PANEL: LIVE DOCUMENT VISUALIZER -->
            <div class="preview-sticky">
                <div class="glass-panel" style="padding: 18px;">
                    <div class="panel-header" style="margin-bottom: 12px; padding-bottom: 10px;">
                        <h3 class="panel-title" style="font-size: 1.05rem;">
                            <i class="fa-solid fa-magnifying-glass-chart"></i> Real-time Paper Preview
                        </h3>
                        <div class="preview-controls">
                            <span id="zoom-level-label" style="font-size: 0.75rem; color: var(--text-muted);">100%</span>
                            <button type="button" id="btn-zoom-out" class="btn btn-secondary btn-sm" style="padding: 4px 8px;"><i class="fa-solid fa-minus"></i></button>
                            <button type="button" id="btn-zoom-reset" class="btn btn-secondary btn-sm" style="padding: 4px 8px;"><i class="fa-solid fa-expand"></i></button>
                            <button type="button" id="btn-zoom-in" class="btn btn-secondary btn-sm" style="padding: 4px 8px;"><i class="fa-solid fa-plus"></i></button>
                        </div>
                    </div>

                    <!-- Paper Container -->
                    <div class="a4-paper-wrapper">
                        <div class="a4-paper" id="a4-paper-element">
                            
                            <!-- Header Table -->
                            <table class="pv-header-table">
                                <tr>
                                    <td style="width: 45%;">
                                        <img src="{{ asset('images/iforte-logo.png') }}" class="pv-logo" alt="iForte">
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

                            <!-- Title -->
                            <div class="pv-title">BERITA ACARA</div>

                            <!-- Checkboxes -->
                            <div class="pv-checkbox-row">
                                <div>
                                    <span class="pv-chk-box" id="pv-chk-installation">&#10003;</span>
                                    <span>Installaltion</span>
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

                            <!-- Date Intro -->
                            <div class="pv-body-text">
                                Pada hari ini <span class="pv-dots" id="pv-hari">Rabu</span>,
                                tanggal <span class="pv-dots" id="pv-tanggal">16</span>,
                                bulan <span class="pv-dots" id="pv-bulan">Oktober</span>,
                                tahun <span class="pv-dots" id="pv-tahun">2026</span> .<br>
                                Yang bertanda tangan dibawah ini:
                            </div>

                            <!-- Party I -->
                            <table class="pv-table">
                                <tr>
                                    <td style="width: 18px;">I.</td>
                                    <td style="width: 125px;">Pelanggan</td>
                                    <td style="width: 10px;">:</td>
                                    <td class="pv-val" id="pv-pelanggan-instansi">PT. BANK CENTRAL ASIA TBK</td>
                                </tr>
                                <tr>
                                    <td></td>
                                    <td>Yang diwakili oleh</td>
                                    <td>:</td>
                                    <td class="pv-val" id="pv-pelanggan-diwakili">Bpk. Hendra Gunawan</td>
                                </tr>
                                <tr>
                                    <td></td>
                                    <td>Nama</td>
                                    <td>:</td>
                                    <td class="pv-val" id="pv-pelanggan-nama">Hendra Gunawan</td>
                                </tr>
                                <tr>
                                    <td></td>
                                    <td>Jabatan</td>
                                    <td>:</td>
                                    <td class="pv-val" id="pv-pelanggan-jabatan">Head of IT Infrastructure & Network</td>
                                </tr>
                                <tr>
                                    <td></td>
                                    <td>Alamat</td>
                                    <td>:</td>
                                    <td class="pv-val" id="pv-pelanggan-alamat-1">Menara BCA Lt. 28, Jl. M.H. Thamrin No. 1</td>
                                </tr>
                                <tr>
                                    <td></td>
                                    <td></td>
                                    <td></td>
                                    <td class="pv-val" id="pv-pelanggan-alamat-2">Jakarta Pusat, DKI Jakarta 10310</td>
                                </tr>
                            </table>
                            <div style="font-size: 8.5pt; margin-left: 18px; margin-bottom: 6px;">
                                Dalam hal ini disebut <strong>PIHAK PERTAMA</strong>
                            </div>

                            <!-- Party II -->
                            <table class="pv-table" style="margin-top: 4px;">
                                <tr>
                                    <td style="width: 18px;">II.</td>
                                    <td colspan="3" style="font-weight: bold;">PT.iFORTE GLOBAL INTERNET</td>
                                </tr>
                                <tr>
                                    <td></td>
                                    <td style="width: 125px;">Nama</td>
                                    <td style="width: 10px;">:</td>
                                    <td class="pv-val" id="pv-iforte-nama">Rian Pratama, S.T.</td>
                                </tr>
                                <tr>
                                    <td></td>
                                    <td>Jabatan</td>
                                    <td>:</td>
                                    <td class="pv-val" id="pv-iforte-jabatan">Field Project Engineer iForte</td>
                                </tr>
                            </table>
                            <div style="font-size: 8.5pt; margin-left: 18px; margin-bottom: 6px;">
                                Dalam hal ini disebut <strong>PIHAK KEDUA</strong>
                            </div>

                            <!-- Statement of work -->
                            <div class="pv-statement">
                                Dengan ini menyatakan bahwa PIHAK KEDUA telah melakukan instalasi & aktifasi / maintenance / technical visit jaringan dengan keterangan sebagai berikut :
                            </div>

                            <div class="pv-statement-lines">
                                <div class="pv-sline" id="pv-keterangan-0">Aktivasi link Metro-E Dedicated 500 Mbps CID: IF-BCA-2026-9081</div>
                                <div class="pv-sline" id="pv-keterangan-1">Pemasangan & konfigurasi Router Cisco ISR 4331 + SFP 10G di Rack Room 3B</div>
                                <div class="pv-sline" id="pv-keterangan-2">Hasil pengetesan latency 1.8ms ke Core iForte, Packet Loss 0%, Jitter 0.2ms</div>
                                <div class="pv-sline" id="pv-keterangan-3">Uji coba throughput stabil 500 Mbps download & 500 Mbps upload (1:1)</div>
                                <div class="pv-sline" id="pv-keterangan-4">Koneksi telah diserahterimakan dan berjalan normal operasional.</div>
                            </div>

                            <!-- Closing -->
                            <div class="pv-body-text" style="margin-bottom: 8px;">
                                Dan telah dinyatakan dapat beroperasi dengan baik pada tanggal tersebut diatas. Demikianlah berita acara ini dibuat dan ditanda tangani bersama untuk dipergunakan sebagaimana semestinya.
                            </div>

                            <!-- Signatures -->
                            <table class="pv-signatures">
                                <tr>
                                    <td>
                                        <div class="pv-sig-title">Pelanggan</div>
                                        <div class="pv-sig-box">
                                            <img id="pv-sig-img-pelanggan" class="pv-sig-img" style="display: none;" alt="TTD">
                                        </div>
                                        <table class="pv-sig-meta-table">
                                            <tr>
                                                <td class="pv-sig-meta-label">Nama &nbsp;&nbsp;&nbsp;:</td>
                                                <td class="pv-sig-meta-val" id="pv-sig-nama-pelanggan">Hendra Gunawan</td>
                                            </tr>
                                            <tr>
                                                <td class="pv-sig-meta-label">Jabatan :</td>
                                                <td class="pv-sig-meta-val" id="pv-sig-jabatan-pelanggan">Head of IT Infrastructure & Network</td>
                                            </tr>
                                        </table>
                                    </td>
                                    <td>
                                        <div class="pv-sig-title">PT. iForte Global Internet</div>
                                        <div class="pv-sig-box">
                                            <img id="pv-sig-img-iforte" class="pv-sig-img" style="display: none;" alt="TTD">
                                        </div>
                                        <table class="pv-sig-meta-table">
                                            <tr>
                                                <td class="pv-sig-meta-label">Nama &nbsp;&nbsp;&nbsp;:</td>
                                                <td class="pv-sig-meta-val" id="pv-sig-nama-iforte">Rian Pratama, S.T.</td>
                                            </tr>
                                            <tr>
                                                <td class="pv-sig-meta-label">Jabatan :</td>
                                                <td class="pv-sig-meta-val" id="pv-sig-jabatan-iforte">Field Project Engineer iForte</td>
                                            </tr>
                                        </table>
                                    </td>
                                </tr>
                            </table>

                        </div>
                    </div>
                </div>
            </div>

        </div>

        <!-- HISTORY SECTION -->
        <div class="glass-panel history-section" id="riwayat-dokumen">
            <div class="panel-header">
                <h3 class="panel-title">
                    <i class="fa-solid fa-clock-rotate-left"></i> Riwayat Arsip Berita Acara yang Disimpan
                </h3>
                <span class="badge-tag">{{ count($recentDocs) }} Dokumen Tersimpan</span>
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
                                <th style="text-align: right;">Aksi Cepat</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($recentDocs as $doc)
                                <tr>
                                    <td>
                                        <div style="font-weight: 600;">{{ $doc->hari }}, {{ $doc->tanggal }} {{ $doc->bulan }} {{ $doc->tahun }}</div>
                                        <div style="font-size: 0.75rem; color: var(--text-muted);">{{ $doc->created_at->format('d/m/Y H:i') }} WIB</div>
                                    </td>
                                    <td>
                                        <div style="font-weight: 700; color: #fff;">{{ $doc->pelanggan_instansi ?: 'Tanpa Nama Pelanggan' }}</div>
                                        <div style="font-size: 0.8rem; color: var(--text-secondary);">PIC: {{ $doc->pelanggan_nama ?: '-' }} ({{ $doc->pelanggan_jabatan ?: '-' }})</div>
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
                                        <div style="font-size: 0.78rem; color: var(--text-muted);">{{ $doc->iforte_jabatan ?: '-' }}</div>
                                    </td>
                                    <td style="text-align: right;">
                                        <div style="display: inline-flex; gap: 8px;">
                                            <a href="{{ route('berita-acara.preview', $doc->id) }}" target="_blank" class="btn btn-secondary btn-sm" title="Preview PDF di tab baru">
                                                <i class="fa-solid fa-eye"></i> Preview
                                            </a>
                                            <a href="{{ route('berita-acara.download', $doc->id) }}" class="btn btn-primary btn-sm" title="Download PDF">
                                                <i class="fa-solid fa-download"></i> Unduh
                                            </a>
                                            <form action="{{ route('berita-acara.destroy', $doc->id) }}" method="POST" onsubmit="return confirm('Apakah Anda yakin ingin menghapus Berita Acara ini dari riwayat?');" style="display: inline;">
                                                @csrf
                                                @method('DELETE')
                                                <button type="submit" class="btn btn-outline-danger btn-sm" title="Hapus">
                                                    <i class="fa-solid fa-trash"></i>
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
                <div style="text-align: center; padding: 36px 20px; color: var(--text-muted);">
                    <i class="fa-regular fa-folder-open" style="font-size: 2.5rem; margin-bottom: 12px; display: block; opacity: 0.5;"></i>
                    <p style="font-size: 0.95rem;">Belum ada arsip Berita Acara tersimpan.</p>
                    <p style="font-size: 0.8rem; margin-top: 4px;">Isi form di atas dan klik <strong>"Download PDF Sekarang"</strong> untuk menyimpan otomatis.</p>
                </div>
            @endif
        </div>

    </main>

    <!-- PDF PREVIEW MODAL -->
    <div class="modal-overlay" id="modal-pdf-preview">
        <div class="modal-box">
            <div class="modal-header">
                <div class="modal-title">
                    <i class="fa-solid fa-file-pdf" style="color: #ef4444; margin-right: 8px;"></i>
                    Live PDF Document Preview
                </div>
                <button type="button" class="btn btn-secondary btn-sm" id="modal-close-btn">
                    <i class="fa-solid fa-xmark"></i> Tutup
                </button>
            </div>
            <div class="modal-body">
                <iframe name="modal-pdf-iframe" id="modal-pdf-iframe" class="modal-iframe"></iframe>
            </div>
        </div>
    </div>

    <!-- Scripts -->
    <script src="{{ asset('js/app.js') }}"></script>
</body>
</html>
