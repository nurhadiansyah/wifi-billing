@extends('layouts.admin_master')

@section('title', 'Dashboard Admin | DreamNet Indonesia')

@section('content')
    <div class="dn-ops-hero">
        <div>
            <h1>Ringkasan Operasional, {{ Auth::user()->name }}</h1>
            <p>Pantau pendapatan bulan berjalan, tagihan tertunggak, dan laporan gangguan yang menunggu tindak lanjut teknisi.</p>
        </div>
        <div class="dn-ops-actions">
            <a href="{{ route('admin.tagihan.index', ['status' => 'unpaid']) }}" class="btn btn-primary">
                <i class="bx bx-receipt" aria-hidden="true"></i> Kelola Tagihan
            </a>
            <a href="{{ route('admin.laporan.index') }}" class="btn btn-outline-light">
                <i class="bx bx-support" aria-hidden="true"></i> Antrean Laporan
            </a>
        </div>
    </div>

    {{-- Asymmetric KPI hierarchy: financial priority first, operational counts beside --}}
    <div class="dn-kpi-grid">
        <section class="dn-kpi-card is-priority" aria-label="Pendapatan bulan ini">
            <div class="dn-kpi-label">
                <span>Pendapatan Bulan Ini</span>
                <i class="bx bx-wallet fs-5" aria-hidden="true"></i>
            </div>
            <div class="dn-kpi-value dn-tabular">Rp {{ number_format($monthlyRevenue, 0, ',', '.') }}</div>
            <div class="dn-kpi-meta">Total tagihan berstatus lunas pada bulan berjalan</div>
        </section>

        <section class="dn-kpi-card {{ $unpaidInvoices > 0 ? 'is-alert' : '' }}" aria-label="Tagihan tertunggak">
            <div class="dn-kpi-label">
                <span>Tagihan Tertunggak</span>
                <i class="bx bx-error-circle fs-5" aria-hidden="true"></i>
            </div>
            <div class="dn-kpi-value dn-tabular">Rp {{ number_format($unpaidInvoices, 0, ',', '.') }}</div>
            <div class="dn-kpi-meta">
                @if($unpaidInvoices > 0)
                    <a href="{{ route('admin.tagihan.index', ['status' => 'unpaid']) }}" class="fw-semibold text-primary text-decoration-underline">
                        Tinjau daftar belum lunas
                    </a>
                @else
                    Semua tagihan tercatat sudah lunas
                @endif
            </div>
        </section>

        <section class="dn-kpi-card" aria-label="Pelanggan aktif">
            <div class="dn-kpi-label">
                <span>Pelanggan Aktif</span>
                <i class="bx bx-group fs-5" aria-hidden="true"></i>
            </div>
            <div class="dn-kpi-value dn-tabular">{{ number_format($activeCustomers) }} / {{ number_format($totalCustomers) }}</div>
            <div class="dn-kpi-meta">
                @if(($isolatedCustomers ?? 0) > 0)
                    <span class="badge bg-label-danger">{{ number_format($isolatedCustomers) }} Diisolir</span>
                @else
                    Tidak ada pelanggan diisolir
                @endif
            </div>
        </section>

        <section class="dn-kpi-card {{ $openTicketsCount > 0 ? 'is-alert' : '' }}" aria-label="Tiket laporan terbuka">
            <div class="dn-kpi-label">
                <span>Laporan Terbuka</span>
                <i class="bx bx-support fs-5" aria-hidden="true"></i>
            </div>
            <div class="dn-kpi-value dn-tabular">{{ number_format($openTicketsCount) }}</div>
            <div class="dn-kpi-meta">
                @if($openTicketsCount > 0)
                    <span class="badge bg-label-danger">Perlu penanganan</span>
                @else
                    <span class="badge bg-label-success">Antrean bersih</span>
                @endif
            </div>
        </section>
    </div>

    <div class="row g-4">
        <div class="col-lg-7">
            <section class="card h-100" aria-labelledby="recent-invoices-heading">
                <div class="card-header d-flex justify-content-between align-items-center flex-wrap gap-2">
                    <h2 id="recent-invoices-heading" class="h5 mb-0">5 Tagihan Terbaru</h2>
                    <a href="{{ route('admin.tagihan.index') }}" class="btn btn-sm btn-outline-secondary">Lihat Semua</a>
                </div>
                <div class="table-responsive">
                    <table class="table table-hover mb-0">
                        <thead>
                            <tr>
                                <th>Pelanggan</th>
                                <th>Nominal</th>
                                <th>Jatuh Tempo</th>
                                <th>Status</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($recentInvoices as $invoice)
                                <tr>
                                    <td>
                                        <strong>{{ $invoice->user ? $invoice->user->name : 'Pelanggan Dihapus' }}</strong><br>
                                        <small class="text-muted dn-tabular">{{ $invoice->invoice_number }}</small>
                                    </td>
                                    <td class="dn-tabular fw-semibold">Rp {{ number_format($invoice->amount, 0, ',', '.') }}</td>
                                    <td class="dn-tabular">{{ \Carbon\Carbon::parse($invoice->due_date)->format('d M Y') }}</td>
                                    <td>
                                        @if($invoice->status == 'paid')
                                            <span class="badge bg-label-success">Lunas</span>
                                        @else
                                            <span class="badge bg-label-danger">Belum Lunas</span>
                                        @endif
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="4">
                                        <div class="dn-empty-state">
                                            <p>Belum ada tagihan tercatat di sistem.</p>
                                            <a href="{{ route('admin.tagihan.index') }}" class="btn btn-sm btn-primary">Buat Tagihan Pertama</a>
                                        </div>
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </section>
        </div>

        <div class="col-lg-5">
            <section class="card h-100" aria-labelledby="recent-tickets-heading">
                <div class="card-header d-flex justify-content-between align-items-center flex-wrap gap-2">
                    <h2 id="recent-tickets-heading" class="h5 mb-0">Laporan Gangguan Terbaru</h2>
                    <a href="{{ route('admin.laporan.index') }}" class="btn btn-sm btn-outline-secondary">Semua Laporan</a>
                </div>
                <div class="table-responsive">
                    <table class="table table-hover mb-0">
                        <thead>
                            <tr>
                                <th>Pelapor &amp; Kendala</th>
                                <th>Status</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($recentTickets as $ticket)
                                <tr>
                                    <td>
                                        <strong>{{ $ticket->user ? $ticket->user->name : 'Pelanggan Dihapus' }}</strong><br>
                                        <small class="text-muted text-truncate d-inline-block" style="max-width: 220px;">
                                            {{ $ticket->subject }}
                                        </small>
                                    </td>
                                    <td>
                                        @if(in_array($ticket->status, ['open', 'pending']))
                                            <span class="badge bg-label-warning">Menunggu</span>
                                        @elseif(in_array($ticket->status, ['in_progress', 'proses']))
                                            <span class="badge bg-label-info">Diproses</span>
                                        @else
                                            <span class="badge bg-label-success">Selesai</span>
                                        @endif
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="2">
                                        <div class="dn-empty-state">
                                            <p>Tidak ada laporan gangguan pelanggan saat ini.</p>
                                            <a href="{{ route('admin.broadcast.index') }}" class="btn btn-sm btn-outline-secondary">Kirim Pengumuman Jaringan</a>
                                        </div>
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </section>
        </div>
    </div>
@endsection
