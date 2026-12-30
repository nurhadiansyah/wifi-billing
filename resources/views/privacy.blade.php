@extends('layouts.frontend')

@section('title', 'Kebijakan Privasi | DreamNet Indonesia')
@section('meta_description', 'Kebijakan privasi pengelolaan data pelanggan DreamNet Indonesia (CV Laju Bersama Makmur).')

@section('content')
    <section class="dn-page-banner">
        <div class="dn-container">
            <h1>Kebijakan Privasi</h1>
            <p>Terakhir diperbarui: {{ date('d M Y') }}</p>
        </div>
    </section>

    <section class="dn-prose-section">
        <div class="dn-container">
            <article class="dn-prose-card">
                <h2>1. Pendahuluan</h2>
                <p>
                    DreamNet Indonesia (CV Laju Bersama Makmur) menghargai privasi setiap pelanggan dan berkomitmen melindungi data pribadi yang Anda berikan saat mendaftar dan menggunakan layanan internet kami.
                </p>

                <h2>2. Data yang Kami Kumpulkan</h2>
                <p>
                    Kami mengumpulkan informasi yang Anda berikan secara langsung saat pendaftaran layanan, meliputi nama lengkap, alamat email, nomor telepon atau WhatsApp, dan alamat pemasangan. Kami juga mencatat riwayat tagihan serta transaksi pembayaran yang dilakukan pada sistem.
                </p>

                <h2>3. Penggunaan Data</h2>
                <p>Data pelanggan digunakan secara eksklusif untuk keperluan berikut:</p>
                <ul>
                    <li>Memproses pendaftaran, pemasangan perangkat, dan aktivasi layanan internet Anda.</li>
                    <li>Memproses pembayaran tagihan bulanan melalui payment gateway Tripay.</li>
                    <li>Mengirimkan informasi tagihan, jadwal pemeliharaan jaringan, serta tindak lanjut laporan gangguan teknis.</li>
                </ul>

                <h2>4. Perlindungan Data</h2>
                <p>
                    Kami menerapkan langkah-langkah keamanan teknis dan operasional untuk mencegah akses, pengungkapan, atau perubahan data pribadi yang tidak sah.
                </p>

                <h2>5. Hubungi Kami</h2>
                <p>
                    Apabila Anda memiliki pertanyaan mengenai pengelolaan data pribadi, silakan hubungi layanan dukungan kami melalui email <a href="mailto:support@dreamnetindonesia.com" class="dn-link-inline">support@dreamnetindonesia.com</a> atau WhatsApp <a href="https://wa.me/6285256486282" target="_blank" rel="noopener noreferrer" class="dn-link-inline">0852-5648-6282</a>.
                </p>
            </article>
        </div>
    </section>
@endsection
