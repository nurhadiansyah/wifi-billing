@extends('layouts.admin_master')

@section('title', 'Pengaturan WhatsApp Meta Cloud API | DreamNet Indonesia')

@section('content')
    <div class="d-flex justify-content-between align-items-center flex-wrap gap-2 py-3 mb-4">
        <h1 class="h4 fw-bold mb-0"><span class="text-muted fw-light">Sistem /</span> Pengaturan Meta WhatsApp Cloud API</h1>
        @if(!empty($setting->whatsapp_phone_number_id) && !empty($setting->whatsapp_api_token))
            <span class="badge bg-label-success">Kredensial Meta Terisi</span>
        @else
            <span class="badge bg-label-warning">Kredensial Meta Belum Lengkap</span>
        @endif
    </div>

    @if(session('success'))
        <div class="alert alert-success alert-dismissible" role="status">
            {{ session('success') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Tutup notifikasi"></button>
        </div>
    @endif

    @if(session('error'))
        <div class="alert alert-danger alert-dismissible" role="alert">
            {{ session('error') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Tutup notifikasi"></button>
        </div>
    @endif

    @if($errors->any())
        <div class="alert alert-danger alert-dismissible" role="alert">
            <ul class="mb-0">
                @foreach($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Tutup notifikasi"></button>
        </div>
    @endif

    <div class="row g-4">
        {{-- KOLOM KIRI: KONFIGURASI UTAMA META CLOUD API --}}
        <div class="col-lg-7">
            <section class="card mb-4" aria-labelledby="meta-config-heading">
                <div class="card-header">
                    <h2 id="meta-config-heading" class="h5 mb-0">Kredensial &amp; Otomatisasi Meta Cloud API</h2>
                </div>
                <div class="card-body pt-4">
                    <form action="{{ route('admin.pengaturan.store') }}" method="POST">
                        @csrf

                        <div class="row g-3 mb-3">
                            <div class="col-md-7">
                                <label class="form-label" for="whatsapp_phone_number_id">Phone Number ID (Meta)</label>
                                <input
                                    type="text"
                                    class="form-control dn-tabular"
                                    id="whatsapp_phone_number_id"
                                    name="whatsapp_phone_number_id"
                                    value="{{ old('whatsapp_phone_number_id', $setting->whatsapp_phone_number_id) }}"
                                    placeholder="Contoh: 123456789012345"
                                >
                                <div class="form-text">Ambil dari Meta for Developers &gt; WhatsApp &gt; API Setup.</div>
                            </div>

                            <div class="col-md-5">
                                <label class="form-label" for="whatsapp_api_version">Versi Graph API</label>
                                <select class="form-select" id="whatsapp_api_version" name="whatsapp_api_version">
                                    @php $ver = old('whatsapp_api_version', $setting->whatsapp_api_version ?: 'v21.0'); @endphp
                                    <option value="v22.0" {{ $ver === 'v22.0' ? 'selected' : '' }}>v22.0</option>
                                    <option value="v21.0" {{ $ver === 'v21.0' ? 'selected' : '' }}>v21.0 (Standar)</option>
                                    <option value="v20.0" {{ $ver === 'v20.0' ? 'selected' : '' }}>v20.0</option>
                                </select>
                            </div>
                        </div>

                        <div class="mb-3">
                            <label class="form-label" for="whatsapp_api_token">Permanent Access Token (System User Meta)</label>
                            <div class="input-group">
                                <input
                                    type="password"
                                    class="form-control"
                                    id="whatsapp_api_token"
                                    name="whatsapp_api_token"
                                    value="{{ old('whatsapp_api_token', $setting->whatsapp_api_token) }}"
                                    placeholder="Tempel token EAA... dari Meta Business Settings"
                                    autocomplete="off"
                                >
                                <button
                                    type="button"
                                    class="btn btn-outline-secondary"
                                    data-dn-pass-toggle="whatsapp_api_token"
                                    aria-pressed="false"
                                    aria-label="Tampilkan atau sembunyikan access token"
                                >
                                    <i class="bx bx-show" data-eye="open" aria-hidden="true"></i>
                                    <i class="bx bx-hide" data-eye="closed" style="display:none;" aria-hidden="true"></i>
                                </button>
                            </div>
                            <div class="form-text">Gunakan Permanent Token dari System User di Meta Business Settings agar tidak kedaluwarsa tiap 24 jam.</div>
                        </div>

                        <hr class="my-4">
                        <h3 class="h6 fw-bold mb-3">Jadwal Penagihan Otomatis</h3>

                        <div class="mb-3 form-check form-switch">
                            <input
                                class="form-check-input"
                                type="checkbox"
                                id="auto_reminder"
                                name="auto_reminder"
                                value="1"
                                {{ old('auto_reminder', $setting->auto_reminder) ? 'checked' : '' }}
                            >
                            <label class="form-check-label" for="auto_reminder">Aktifkan Pengiriman Tagihan WhatsApp Otomatis</label>
                            <div class="form-text">Jika aktif, perintah harian pukul 08:00 otomatis menerbitkan invoice dan mengirim pengingat ke pelanggan.</div>
                        </div>

                        <div class="mb-4">
                            <label class="form-label" for="reminder_days_before">Waktu Pengiriman Tagihan (H-X)</label>
                            <select class="form-select" id="reminder_days_before" name="reminder_days_before">
                                @php $days = (int) old('reminder_days_before', $setting->reminder_days_before ?? 0); @endphp
                                <option value="0" {{ $days === 0 ? 'selected' : '' }}>Hari H (Tepat saat jatuh tempo)</option>
                                <option value="1" {{ $days === 1 ? 'selected' : '' }}>H-1 (1 hari sebelum jatuh tempo)</option>
                                <option value="2" {{ $days === 2 ? 'selected' : '' }}>H-2 (2 hari sebelum jatuh tempo)</option>
                                <option value="3" {{ $days === 3 ? 'selected' : '' }}>H-3 (3 hari sebelum jatuh tempo)</option>
                                <option value="7" {{ $days === 7 ? 'selected' : '' }}>H-7 (7 hari sebelum jatuh tempo)</option>
                            </select>
                        </div>

                        <hr class="my-4">
                        <h3 class="h6 fw-bold mb-2">Message Template Meta (Untuk Broadcast &amp; Pengingat Proaktif)</h3>
                        <p class="small text-muted mb-3">
                            Isi nama template yang sudah disetujui (Approved) di WhatsApp Manager. Jika dikosongkan, sistem mengirim pesan teks biasa (hanya terkirim dalam jendela 24 jam setelah pelanggan mengirim chat).
                        </p>

                        <div class="row g-3 mb-3">
                            <div class="col-md-4">
                                <label class="form-label" for="whatsapp_template_language">Kode Bahasa Template</label>
                                <select class="form-select" id="whatsapp_template_language" name="whatsapp_template_language">
                                    @php $lang = old('whatsapp_template_language', $setting->whatsapp_template_language ?: 'id'); @endphp
                                    <option value="id" {{ $lang === 'id' ? 'selected' : '' }}>id (Bahasa Indonesia)</option>
                                    <option value="en_US" {{ $lang === 'en_US' ? 'selected' : '' }}>en_US (English US)</option>
                                    <option value="en" {{ $lang === 'en' ? 'selected' : '' }}>en (English)</option>
                                </select>
                            </div>
                            <div class="col-md-8">
                                <label class="form-label" for="whatsapp_template_invoice">Template Pengingat Tagihan</label>
                                <input
                                    type="text"
                                    class="form-control"
                                    id="whatsapp_template_invoice"
                                    name="whatsapp_template_invoice"
                                    value="{{ old('whatsapp_template_invoice', $setting->whatsapp_template_invoice) }}"
                                    placeholder="Contoh: tagihan_internet"
                                >
                                <div class="form-text">Urutan variabel: <code>&#123;&#123;1&#125;&#125;</code> Nama, <code>&#123;&#123;2&#125;&#125;</code> No Invoice, <code>&#123;&#123;3&#125;&#125;</code> Nominal, <code>&#123;&#123;4&#125;&#125;</code> Jatuh Tempo, <code>&#123;&#123;5&#125;&#125;</code> Nama Paket.</div>
                            </div>
                        </div>

                        <div class="row g-3 mb-3">
                            <div class="col-md-6">
                                <label class="form-label" for="whatsapp_template_paid">Template Bukti Lunas</label>
                                <input
                                    type="text"
                                    class="form-control"
                                    id="whatsapp_template_paid"
                                    name="whatsapp_template_paid"
                                    value="{{ old('whatsapp_template_paid', $setting->whatsapp_template_paid) }}"
                                    placeholder="Contoh: pembayaran_lunas"
                                >
                                <div class="form-text">Urutan variabel: <code>&#123;&#123;1&#125;&#125;</code> Nama, <code>&#123;&#123;2&#125;&#125;</code> No Invoice, <code>&#123;&#123;3&#125;&#125;</code> Nominal, <code>&#123;&#123;4&#125;&#125;</code> Waktu Bayar.</div>
                            </div>

                            <div class="col-md-6">
                                <label class="form-label" for="whatsapp_template_broadcast">Template Broadcast Gangguan</label>
                                <input
                                    type="text"
                                    class="form-control"
                                    id="whatsapp_template_broadcast"
                                    name="whatsapp_template_broadcast"
                                    value="{{ old('whatsapp_template_broadcast', $setting->whatsapp_template_broadcast) }}"
                                    placeholder="Contoh: info_gangguan"
                                >
                                <div class="form-text">Urutan variabel: <code>&#123;&#123;1&#125;&#125;</code> Isi pesan broadcast dari admin.</div>
                            </div>
                        </div>

                        <div class="mb-4">
                            <label class="form-label" for="whatsapp_webhook_verify_token">Webhook Verify Token (Opsional)</label>
                            <input
                                type="text"
                                class="form-control"
                                id="whatsapp_webhook_verify_token"
                                name="whatsapp_webhook_verify_token"
                                value="{{ old('whatsapp_webhook_verify_token', $setting->whatsapp_webhook_verify_token) }}"
                                placeholder="Buat string acak untuk verifikasi Webhook Meta"
                            >
                            <div class="form-text">Callback URL di Meta Developer: <code>{{ url('/whatsapp/webhook') }}</code></div>
                        </div>

                        <button type="submit" class="btn btn-primary">
                            <i class="bx bx-save" aria-hidden="true"></i> Simpan Pengaturan Meta API
                        </button>
                    </form>
                </div>
            </section>
        </div>

        {{-- KOLOM KANAN: TES KIRIM WA + PANDUAN CRON HOSTINGER --}}
        <div class="col-lg-5">
            <section class="card mb-4" aria-labelledby="test-wa-heading">
                <div class="card-header">
                    <h2 id="test-wa-heading" class="h5 mb-0">Tes Koneksi Kirim WhatsApp</h2>
                </div>
                <div class="card-body pt-4">
                    <p class="small text-muted mb-3">
                        Simpan Phone Number ID dan Permanent Access Token terlebih dahulu, lalu kirim pesan uji ke nomor Anda untuk memastikan koneksi Meta Cloud API aktif.
                    </p>

                    <form action="{{ route('admin.pengaturan.testWa') }}" method="POST">
                        @csrf
                        <div class="mb-3">
                            <label class="form-label" for="test_phone">Nomor WhatsApp Tujuan</label>
                            <input
                                type="text"
                                class="form-control dn-tabular"
                                id="test_phone"
                                name="test_phone"
                                value="{{ old('test_phone') }}"
                                placeholder="Contoh: 085256486282"
                                required
                            >
                        </div>

                        <div class="mb-3">
                            <label class="form-label" for="test_mode">Jenis Pesan Uji</label>
                            <select class="form-select" id="test_mode" name="test_mode" required>
                                <option value="hello_world" {{ old('test_mode') === 'hello_world' ? 'selected' : '' }}>Template bawaan Meta (hello_world / en_US)</option>
                                <option value="template" {{ old('test_mode') === 'template' ? 'selected' : '' }}>Template kustom yang sudah Approved</option>
                                <option value="text" {{ old('test_mode') === 'text' ? 'selected' : '' }}>Pesan teks bebas (butuh sesi chat 24 jam)</option>
                            </select>
                        </div>

                        <div class="mb-3">
                            <label class="form-label" for="test_template_name">Nama Template Kustom (bila pilih mode Template)</label>
                            <input
                                type="text"
                                class="form-control"
                                id="test_template_name"
                                name="test_template_name"
                                value="{{ old('test_template_name') }}"
                                placeholder="Kosongkan bila memakai hello_world"
                            >
                        </div>

                        <div class="mb-3">
                            <label class="form-label" for="test_message">Isi Pesan / Parameter &#123;&#123;1&#125;&#125; (Opsional)</label>
                            <textarea
                                class="form-control"
                                id="test_message"
                                name="test_message"
                                rows="2"
                                placeholder="Pesan uji koneksi Meta WhatsApp Cloud API DreamNet."
                            >{{ old('test_message') }}</textarea>
                        </div>

                        <button type="submit" class="btn btn-outline-secondary w-100">
                            <i class="bx bx-send" aria-hidden="true"></i> Kirim Pesan Uji Sekarang
                        </button>
                    </form>
                </div>
            </section>

            <section class="card" aria-labelledby="cron-guide-heading">
                <div class="card-header">
                    <h2 id="cron-guide-heading" class="h5 mb-0">Aktifkan Jadwal Otomatis di Hostinger</h2>
                </div>
                <div class="card-body pt-4">
                    <p class="small text-muted mb-2">
                        Agar penagihan dan pengingat WA harian berjalan otomatis setiap pukul <strong>08:00</strong> tanpa klik manual, pasang 1 Cron Job di hPanel Hostinger (<code>Advanced &gt; Cron Jobs</code>, jalankan tiap menit <code>* * * * *</code>):
                    </p>
                    <pre class="p-3 rounded border small mb-0" style="white-space: pre-wrap; word-break: break-all;">/usr/bin/php {{ base_path('artisan') }} schedule:run &gt;/dev/null 2&gt;&amp;1</pre>
                </div>
            </section>
        </div>
    </div>
@endsection
