@extends('layouts.frontend')

@section('title', 'Daftar Tagihan ' . $user->name . ' | DreamNet Indonesia')

@section('content')
    <section class="dn-page-banner">
        <div class="dn-container">
            <h1>Daftar Tagihan Pelanggan</h1>
            <p>Akun terdaftar atas nama <strong>{{ $user->name }}</strong>.</p>
        </div>
    </section>

    <section class="dn-prose-section">
        <div class="dn-container" style="max-width: 900px;">
            @if(session('success'))
                <div class="dn-alert dn-alert-success" role="status">
                    <span>{{ session('success') }}</span>
                </div>
            @endif

            @php
                $unpaidInvoices = $user->invoices->where('status', 'unpaid');
            @endphp

            <div class="dn-card">
                <div class="dn-card-head">
                    <h2>Tagihan Belum Dibayar</h2>
                    @if($unpaidInvoices->isNotEmpty())
                        <span class="dn-badge dn-badge-warning dn-tabular">{{ $unpaidInvoices->count() }} Tagihan</span>
                    @else
                        <span class="dn-badge dn-badge-success">Lunas</span>
                    @endif
                </div>

                <div class="dn-card-body">
                    @if($unpaidInvoices->isEmpty())
                        <div style="text-align: center; padding: 24px 12px;">
                            <h3 style="margin-bottom: 8px; font-size: 1.2rem;">Tidak ada tagihan tertunggak</h3>
                            <p style="color: var(--dn-ink-muted); margin: 0 0 20px 0;">
                                Seluruh tagihan internet untuk akun {{ $user->name }} telah lunas. Anda dapat masuk ke portal pelanggan untuk melihat riwayat pembayaran lengkap.
                            </p>
                            <div style="display: inline-flex; flex-wrap: wrap; gap: 10px; justify-content: center;">
                                <a href="{{ route('login') }}" class="dn-btn dn-btn-primary">Masuk Portal Pelanggan</a>
                                <a href="{{ url('/') }}" class="dn-btn dn-btn-outline">Kembali ke Beranda</a>
                            </div>
                        </div>
                    @else
                        <div class="dn-table-wrap">
                            <table class="dn-table">
                                <thead>
                                    <tr>
                                        <th>No. Invoice</th>
                                        <th>Periode</th>
                                        <th>Jatuh Tempo</th>
                                        <th>Nominal</th>
                                        <th>Tindakan</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach($unpaidInvoices as $invoice)
                                        @php
                                            $due = \Carbon\Carbon::parse($invoice->due_date);
                                            $overdue = $due->isPast();
                                        @endphp
                                        <tr>
                                            <td class="dn-tabular"><strong>{{ $invoice->invoice_number }}</strong></td>
                                            <td>{{ $due->translatedFormat('F Y') }}</td>
                                            <td class="dn-tabular">
                                                @if($overdue)
                                                    <span class="dn-badge dn-badge-danger">Lewat tempo: {{ $due->format('d/m/Y') }}</span>
                                                @else
                                                    {{ $due->format('d/m/Y') }}
                                                @endif
                                            </td>
                                            <td class="dn-tabular"><strong>Rp {{ number_format($invoice->amount, 0, ',', '.') }}</strong></td>
                                            <td>
                                                <a href="{{ route('public.payment.checkout', $invoice->invoice_number) }}" class="dn-btn dn-btn-primary" style="min-height: 38px; padding: 8px 14px; font-size: 0.875rem;">
                                                    Bayar Tagihan
                                                </a>
                                            </td>
                                        </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        </div>
                    @endif
                </div>
            </div>

            <div style="margin-top: 20px; display: flex; flex-wrap: wrap; justify-content: space-between; align-items: center; gap: 12px;">
                <a href="{{ url('/#section-cek-tagihan') }}" class="dn-btn dn-btn-outline">Periksa Akun Lain</a>
                <a href="https://wa.me/6285256486282" target="_blank" rel="noopener noreferrer" class="dn-link-inline">Butuh bantuan pembayaran? Hubungi Admin</a>
            </div>
        </div>
    </section>
@endsection
