@extends('layouts.frontend')

@section('title', 'Syarat & Ketentuan | DreamNet Indonesia')
@section('meta_description', 'Syarat dan ketentuan berlangganan layanan internet fiber DreamNet Indonesia (CV Laju Bersama Makmur).')

@section('content')
    <section class="dn-page-banner">
        <div class="dn-container">
            <h1>Syarat &amp; Ketentuan</h1>
            <p>Terakhir diperbarui: {{ date('d M Y') }}</p>
        </div>
    </section>

    <section class="dn-prose-section">
        <div class="dn-container">
            <article class="dn-prose-card">
                <h2>1. Penerimaan Syarat</h2>
                <p>
                    Dengan mendaftar dan menggunakan layanan internet DreamNet Indonesia (CV Laju Bersama Makmur), Anda menyetujui untuk terikat oleh syarat dan ketentuan di halaman ini. Apabila Anda tidak menyetujui ketentuan ini, mohon untuk tidak menggunakan layanan kami.
                </p>

                <h2>2. Kewajiban Pelanggan</h2>
                <ul>
                    <li>Membayar tagihan layanan bulanan tepat waktu sebelum tanggal jatuh tempo yang tercantum pada invoice.</li>
                    <li>Tidak menggunakan koneksi internet untuk aktivitas ilegal, penipuan, atau distribusi perangkat lunak berbahaya.</li>
                    <li>Tidak menjual kembali (resell) layanan internet DreamNet Indonesia kepada pihak lain tanpa izin tertulis.</li>
                </ul>

                <h2>3. Pembayaran dan Isolasi Layanan</h2>
                <p>
                    Tagihan diterbitkan sesuai siklus bulanan masing-masing pelanggan. Keterlambatan pembayaran melewati tanggal jatuh tempo dapat menyebabkan isolasi sementara atau pemutusan layanan secara otomatis hingga pembayaran diselesaikan. Reaktivasi layanan tertentu dapat dikenakan biaya administrasi sesuai ketentuan berlaku.
                </p>

                <h2>4. Perubahan Layanan</h2>
                <p>
                    DreamNet Indonesia berhak menyesuaikan struktur tarif atau spesifikasi teknis layanan dengan menyampaikan pemberitahuan terlebih dahulu kepada pelanggan melalui email atau WhatsApp terdaftar.
                </p>

                <h2>5. Batasan Tanggung Jawab</h2>
                <p>
                    DreamNet Indonesia tidak bertanggung jawab atas kerugian tidak langsung atau kehilangan data yang disebabkan oleh gangguan jaringan di luar kendali kami (force majeure).
                </p>
            </article>
        </div>
    </section>
@endsection
