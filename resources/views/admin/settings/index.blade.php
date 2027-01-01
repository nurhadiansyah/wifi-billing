@extends('layouts.admin_master')

@section('title', 'Pengaturan WhatsApp Fonnte | DreamNet Indonesia')

@section('content')
    <div class="d-flex justify-content-between align-items-center flex-wrap gap-2 py-3 mb-4">
        <h1 class="h4 fw-bold mb-0"><span class="text-muted fw-light">Sistem /</span> Pengaturan WhatsApp Fonnte</h1>
        @if(!empty($setting->whatsapp_api_token))
            <span class="badge bg-label-success">Token Fonnte Terisi</span>
        @else
            <span class="badge bg-label-warning">Token Fonnte Belum Diisi</span>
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
        {{-- KOLOM KIRI: KONFIGURASI TOKEN FONNTE & JADWAL PENAGIHAN --}}
        <div class="col-lg-7">
            <section class="card mb-4" aria-labelledby="fonnte-config-heading">
                <div class="card-header">
                    <h2 id="fonnte-config-heading" class="h5 mb-0">Koneksi Fonnte &amp; Otomatisasi Tagihan</h2>
                </div>
                <div class="card-body pt-4">
                    <form action="{{ route('admin.pengaturan.store') }}" method="POST">
                        @csrf

                        <div class="mb-3">
                            <label class="form-label" for="whatsapp_api_token">Token Device Fonnte</label>
                            <div class="input-group">
                                <input
                                    type="password"
                                    class="form-control"
                                    id="whatsapp_api_token"
                                    name="whatsapp_api_token"
                                    value="{{ old('whatsapp_api_token', $setting->whatsapp_api_token) }}"
                                    placeholder="Tempel Token Device dari dashboard Fonnte"
                                    autocomplete="off"
                                >
                                <button
                                    type="button"
                                    class="btn btn-outline-secondary"
                                    data-dn-pass-toggle="whatsapp_api_token"
                                    aria-pressed="false"
                                    aria-label="Tampilkan atau sembunyikan token Fonnte"
                                >
                                    <i class="bx bx-show" data-eye="open" aria-hidden="true"></i>
                                    <i class="bx bx-hide" data-eye="closed" style="display:none;" aria-hidden="true"></i>
                                </button>
                            </div>
                            <div class="form-text">Ambil dari dashboard Fonnte (Menu Device &gt; Token). Pastikan status device di Fonnte sudah <strong>Connected</strong> via scan QR WhatsApp.</div>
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
                            <div class="form-text">Jika aktif, jadwal harian pukul 08:00 WITA otomatis menerbitkan invoice pelanggan aktif dan mengirim pengingat WA lewat Fonnte.</div>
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

                        <button type="submit" class="btn btn-primary">
                            <i class="bx bx-save" aria-hidden="true"></i> Simpan Pengaturan Fonnte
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
                        Simpan Token Device Fonnte terlebih dahulu, lalu kirim pesan uji ke nomor Anda untuk memastikan koneksi Fonnte aktif.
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
                            <label class="form-label" for="test_message">Isi Pesan Uji (Opsional)</label>
                            <textarea
                                class="form-control"
                                id="test_message"
                                name="test_message"
                                rows="3"
                                placeholder="Pesan uji koneksi WhatsApp Fonnte dari panel DreamNet Indonesia."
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
                    <h2 id="cron-guide-heading" class="h5 mb-0">Jadwal Otomatis (Cron Job Hostinger)</h2>
                </div>
                <div class="card-body pt-4">
                    <p class="small text-muted mb-2">
                        Agar penagihan dan pengingat WA harian berjalan otomatis setiap pukul <strong>08:00 WITA</strong> tanpa klik manual, pasang 1 Cron Job di hPanel Hostinger (<code>Advanced &gt; Cron Jobs</code>, jadwal <code>* * * * *</code>):
                    </p>
                    <pre class="p-3 rounded border small mb-0" style="white-space: pre-wrap; word-break: break-all;">cd {{ base_path() }} &amp;&amp; /usr/bin/php artisan schedule:run</pre>
                </div>
            </section>
        </div>
    </div>
@endsection
