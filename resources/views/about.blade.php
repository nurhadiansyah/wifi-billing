@extends('layouts.frontend')

@section('title', 'Tentang Kami | DreamNet Indonesia')
@section('meta_description', 'Profil DreamNet Indonesia (CV Laju Bersama Makmur), penyedia layanan internet fiber optik di Makassar.')

@section('content')
    <section class="dn-page-banner">
        <div class="dn-container">
            <h1>Tentang DreamNet Indonesia</h1>
            <p>
                Dikelola oleh CV Laju Bersama Makmur di Makassar, kami menyediakan layanan internet fiber optik dengan tarif jelas untuk rumah tangga dan bisnis.
            </p>
        </div>
    </section>

    <section class="dn-prose-section">
        <div class="dn-container">
            <div class="dn-prose-card">
                <h2>Fokus Layanan Kami</h2>
                <p>
                    DreamNet Indonesia berfokus pada keandalan koneksi harian: pemasangan yang rapi, kecepatan yang konsisten tanpa pembatasan FUP, serta kemudahan pengelolaan tagihan bulanan secara daring.
                </p>

                <h2>Misi</h2>
                <p>
                    Menghadirkan akses internet fiber yang stabil dan terjangkau untuk mendukung pekerjaan, pendidikan, dan aktivitas digital masyarakat hingga ke area pemukiman dan usaha di Makassar.
                </p>

                <h2>Visi</h2>
                <p>
                    Menjadi penyedia layanan internet lokal yang dipercaya karena ketepatan respon teknisi, transparansi tagihan, dan kestabilan jaringan jangka panjang.
                </p>

                <h2>Tiga Pilar Operasional</h2>
                <ul>
                    <li><strong>Infrastruktur Fiber Optik:</strong> Menggunakan jalur serat optik untuk menjaga kestabilan ping dan kecepatan unduh harian.</li>
                    <li><strong>Dukungan Teknisi Lokal:</strong> Pelanggan dapat membuat laporan gangguan lewat portal akun atau langsung menghubungi admin via WhatsApp.</li>
                    <li><strong>Penagihan Terintegrasi:</strong> Tagihan bulanan dapat diperiksa secara terbuka dan dibayar melalui Virtual Account maupun QRIS.</li>
                </ul>

                <div style="margin-top: 28px; display: flex; flex-wrap: wrap; gap: 12px;">
                    <a href="{{ url('/#section-pricing1') }}" class="dn-btn dn-btn-primary">Lihat Pilihan Paket</a>
                    <a href="https://wa.me/6285256486282" target="_blank" rel="noopener noreferrer" class="dn-btn dn-btn-outline">Hubungi Admin</a>
                </div>
            </div>
        </div>
    </section>
@endsection
