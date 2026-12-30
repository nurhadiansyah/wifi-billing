@extends('layouts.frontend')

@section('title', 'Pembayaran Invoice ' . $bill->invoice_number . ' | DreamNet Indonesia')

@section('content')
    <section class="dn-page-banner">
        <div class="dn-container">
            <h1>Pembayaran Tagihan Internet</h1>
            <p class="dn-tabular">Nomor Invoice: <strong>{{ $bill->invoice_number }}</strong></p>
        </div>
    </section>

    <section class="dn-prose-section">
        <div class="dn-container" style="max-width: 920px;">
            @if(empty($channels) && $bill->status !== 'paid')
                <div class="dn-alert dn-alert-danger" role="alert">
                    <div>
                        <strong>Sistem pembayaran sementara tidak tersedia.</strong>
                        <p style="margin: 4px 0 0 0;">
                            Daftar metode pembayaran tidak dapat dimuat saat ini. Silakan coba beberapa saat lagi atau hubungi admin DreamNet di
                            <a href="https://wa.me/6285256486282" target="_blank" rel="noopener noreferrer" class="dn-link-inline" style="color: inherit;">0852-5648-6282</a>.
                        </p>
                    </div>
                </div>
            @endif

            @if(session('error'))
                <div class="dn-alert dn-alert-danger" role="alert">
                    <span>{{ session('error') }}</span>
                </div>
            @endif

            <div class="dn-checkout-grid">
                <div class="dn-card">
                    <div class="dn-card-head">
                        <h2>Ringkasan Tagihan</h2>
                        @if($bill->status == 'paid')
                            <span class="dn-badge dn-badge-success">Lunas</span>
                        @else
                            <span class="dn-badge dn-badge-warning">Belum Bayar</span>
                        @endif
                    </div>
                    <div class="dn-card-body">
                        <dl class="dn-meta-dl">
                            <div>
                                <dt>Nama Pelanggan</dt>
                                <dd>{{ $bill->user ? $bill->user->name : 'Pelanggan DreamNet' }}</dd>
                            </div>
                            <div>
                                <dt>Tanggal Jatuh Tempo</dt>
                                <dd class="dn-tabular">{{ \Carbon\Carbon::parse($bill->due_date)->format('d F Y') }}</dd>
                            </div>
                            <div>
                                <dt>Total Tagihan</dt>
                                <dd class="dn-tabular" style="font-family: var(--dn-font-display); font-size: 1.65rem; color: var(--dn-primary);">
                                    Rp {{ number_format($bill->amount ?? 0, 0, ',', '.') }}
                                </dd>
                            </div>
                        </dl>
                    </div>
                </div>

                <div class="dn-card">
                    <div class="dn-card-head">
                        <h2>Pilih Metode Pembayaran</h2>
                    </div>
                    <div class="dn-card-body">
                        @if($bill->status == 'paid')
                            <div class="dn-alert dn-alert-success" role="status" style="margin-bottom: 20px;">
                                <div>
                                    <strong>Tagihan ini sudah lunas.</strong>
                                    <p style="margin: 4px 0 0 0;">Terima kasih telah menyelesaikan pembayaran tagihan internet DreamNet Anda.</p>
                                </div>
                            </div>
                            <a href="{{ url('/') }}" class="dn-btn dn-btn-outline dn-btn-block">Kembali ke Beranda</a>
                        @else
                            <form action="{{ route('public.payment.store', $bill->invoice_number) }}" method="POST">
                                @csrf
                                <div class="dn-field">
                                    <label for="payment-method" class="dn-label">Metode Pembayaran (Virtual Account / QRIS)</label>
                                    <select id="payment-method" name="method" class="dn-select" required {{ empty($channels) ? 'disabled' : '' }}>
                                        <option value="">Pilih metode pembayaran</option>
                                        @if(!empty($channels))
                                            @foreach($channels as $channel)
                                                @if(isset($channel['active']) && $channel['active'] == true)
                                                    <option value="{{ $channel['code'] }}">{{ $channel['name'] }}</option>
                                                @endif
                                            @endforeach
                                        @endif
                                    </select>
                                    <p class="dn-field-hint">Setelah klik lanjutkan, Anda akan diarahkan ke halaman instruksi pembayaran resmi Tripay.</p>
                                </div>

                                <button type="submit" class="dn-btn dn-btn-primary dn-btn-block" {{ empty($channels) ? 'disabled' : '' }}>
                                    Lanjutkan ke Pembayaran
                                </button>
                            </form>
                        @endif
                    </div>
                </div>
            </div>

            <div style="margin-top: 20px;">
                <a href="{{ url('/') }}" class="dn-btn dn-btn-outline">Kembali ke Beranda</a>
            </div>
        </div>
    </section>
@endsection
