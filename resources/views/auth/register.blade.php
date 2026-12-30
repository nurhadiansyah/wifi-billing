<x-guest-layout>
    <h1 style="font-size: 1.5rem; font-weight: 800; margin-bottom: 6px;">Daftar Akun Pelanggan</h1>
    <p style="color: var(--dn-ink-muted); font-size: 0.92rem; margin: 0 0 20px 0;">
        Buat akun untuk memantau paket, riwayat tagihan, dan laporan layanan DreamNet Indonesia.
    </p>

    <form method="POST" action="{{ route('register') }}">
        @csrf

        <div class="dn-field">
            <x-input-label for="name" value="Nama Lengkap" />
            <x-text-input id="name" type="text" name="name" :value="old('name')" required autofocus autocomplete="name" placeholder="Nama lengkap Anda" />
            <x-input-error :messages="$errors->get('name')" class="dn-error-text" />
        </div>

        <div class="dn-field">
            <x-input-label for="email" value="Email" />
            <x-text-input id="email" type="email" name="email" :value="old('email')" required autocomplete="username" placeholder="nama@email.com" />
            <x-input-error :messages="$errors->get('email')" class="dn-error-text" />
        </div>

        <div class="dn-field">
            <x-input-label for="password" value="Password" />
            <x-text-input id="password" type="password" name="password" required autocomplete="new-password" placeholder="Minimal 8 karakter" />
            <x-input-error :messages="$errors->get('password')" class="dn-error-text" />
        </div>

        <div class="dn-field">
            <x-input-label for="password_confirmation" value="Konfirmasi Password" />
            <x-text-input id="password_confirmation" type="password" name="password_confirmation" required autocomplete="new-password" placeholder="Ulangi password" />
            <x-input-error :messages="$errors->get('password_confirmation')" class="dn-error-text" />
        </div>

        <div style="display: flex; flex-wrap: wrap; align-items: center; justify-content: space-between; gap: 12px; margin-top: 20px;">
            <a class="dn-link-inline" href="{{ route('login') }}">Sudah punya akun? Masuk</a>
            <x-primary-button>Daftar Akun</x-primary-button>
        </div>
    </form>
</x-guest-layout>
