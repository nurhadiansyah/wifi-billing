@extends('layouts.admin_master')

@section('title', 'Dashboard Pelanggan | DreamNet Indonesia')

@section('content')
    @php
        $unpaidBills = $user->invoices->filter(fn($inv) => strtolower($inv->status ?? '') !== 'paid');
        $firstUnpaid = $unpaidBills->first();
    @endphp

    <div class="dn-ops-hero">
        <div>
            <div class="mb-2">
                @if($user->status == 'aktif')
                    <span class="badge bg-label-success">Status Layanan: AKTIF</span>
                @else
                    <span class="badge bg-label-danger">Status Layanan: DIISOLIR</span>
                @endif
            </div>
            <h1>Halo, {{ $user->name }}</h1>
            <p>
                @if($firstUnpaid)
                    Anda memiliki {{ $unpaidBills->count() }} tagihan belum dibayar dengan nominal terbaru Rp {{ number_format($firstUnpaid->amount, 0, ',', '.') }}.
                @else
                    Seluruh tagihan internet Anda saat ini sudah lunas.
                @endif
            </p>
        </div>
        <div class="dn-ops-actions">
            @if($firstUnpaid)
                <a href="{{ route('client.payment.checkout', $firstUnpaid->id) }}" class="btn btn-primary">
                    <i class="bx bx-credit-card" aria-hidden="true"></i> Bayar Tagihan Sekarang
                </a>
            @endif
            <a href="{{ route('client.bantuan.index') }}" class="btn btn-outline-light">
                <i class="bx bx-support" aria-hidden="true"></i> Lapor Gangguan
            </a>
        </div>
    </div>

    <div class="row g-4 mb-4">
        <div class="col-md-6">
            <section class="card h-100" aria-labelledby="pkg-heading">
                <div class="card-header">
                    <h2 id="pkg-heading" class="h5 mb-0">Layanan &amp; Paket Anda</h2>
                </div>
                <div class="card-body pt-4">
                    @if($user->package)
                        <div class="mb-3">
                            <small class="text-muted d-block">Nama Paket</small>
                            <span class="fw-bold fs-5">{{ $user->package->name }}</span>
                        </div>
                        <div class="row g-3">
                            <div class="col-6">
                                <small class="text-muted d-block mb-1">Kecepatan</small>
                                <span class="badge bg-label-info dn-tabular">{{ $user->package->speed }}</span>
                            </div>
                            <div class="col-6">
                                <small class="text-muted d-block mb-1">Biaya Bulanan</small>
                                <span class="fw-bold text-primary dn-tabular">Rp {{ number_format($user->package->price, 0, ',', '.') }}</span>
                            </div>
                        </div>
                    @else
                        <div class="dn-empty-state py-3">
                            <p>Akun Anda belum terhubung dengan paket internet aktif.</p>
                            <a href="https://wa.me/6285256486282" target="_blank" rel="noopener noreferrer" class="btn btn-sm btn-primary">Hubungi Admin DreamNet</a>
                        </div>
                    @endif
                </div>
            </section>
        </div>

        <div class="col-md-6">
            <section class="card h-100" aria-labelledby="contact-info-heading">
                <div class="card-header d-flex justify-content-between align-items-center">
                    <h2 id="contact-info-heading" class="h5 mb-0">Informasi Kontak Terdaftar</h2>
                    <a href="{{ route('profile.edit') }}" class="btn btn-sm btn-outline-secondary">Ubah Profil</a>
                </div>
                <div class="card-body pt-4">
                    <dl class="mb-0">
                        <div class="mb-3">
                            <dt class="small text-muted fw-semibold">Email</dt>
                            <dd class="mb-0 fw-semibold">{{ $user->email }}</dd>
                        </div>
                        <div class="mb-3">
                            <dt class="small text-muted fw-semibold">No. HP / WhatsApp</dt>
                            <dd class="mb-0 fw-semibold dn-tabular">{{ $user->phone ?? 'Belum diisi' }}</dd>
                        </div>
                        <div>
                            <dt class="small text-muted fw-semibold">Alamat Pemasangan</dt>
                            <dd class="mb-0 fw-semibold">{{ $user->address ?? 'Belum ada alamat terdaftar' }}</dd>
                        </div>
                    </dl>
                </div>
            </section>
        </div>
    </div>

    <section class="card" aria-labelledby="invoice-history-heading">
        <div class="card-header d-flex justify-content-between align-items-center flex-wrap gap-2">
            <h2 id="invoice-history-heading" class="h5 mb-0">Riwayat Tagihan Bulanan</h2>
            <a href="{{ route('client.tagihan') }}" class="btn btn-sm btn-outline-secondary">Buka Halaman Tagihan</a>
        </div>
        <div class="table-responsive">
            <table class="table table-hover mb-0">
                <thead>
                    <tr>
                        <th>No. Tagihan</th>
                        <th>Jatuh Tempo</th>
                        <th>Total Tagihan</th>
                        <th>Status Pembayaran</th>
                        <th>Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($user->invoices as $invoice)
                        <tr>
                            <td class="dn-tabular"><strong>{{ $invoice->invoice_number }}</strong></td>
                            <td class="dn-tabular">{{ \Carbon\Carbon::parse($invoice->due_date)->translatedFormat('d F Y') }}</td>
                            <td class="dn-tabular fw-semibold">Rp {{ number_format($invoice->amount, 0, ',', '.') }}</td>
                            <td>
                                @if($invoice->status == 'paid')
                                    <span class="badge bg-label-success">Lunas</span>
                                @else
                                    <span class="badge bg-label-danger">Belum Lunas</span>
                                @endif
                            </td>
                            <td>
                                @if($invoice->status != 'paid')
                                    <a href="{{ route('client.payment.checkout', $invoice->id) }}" class="btn btn-sm btn-primary">Bayar Tagihan</a>
                                @else
                                    <span class="text-muted">Selesai</span>
                                @endif
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="5">
                                <div class="dn-empty-state">
                                    <p>Belum ada riwayat tagihan untuk akun Anda saat ini.</p>
                                    <a href="{{ route('client.bantuan.index') }}" class="btn btn-sm btn-outline-secondary">Butuh Bantuan? Hubungi Kami</a>
                                </div>
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </section>
@endsection
