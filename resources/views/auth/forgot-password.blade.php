<x-guest-layout>
    <h1 style="font-size: 1.5rem; font-weight: 800; margin-bottom: 8px;">Reset Password</h1>
    <p style="color: var(--dn-ink-muted); font-size: 0.92rem; margin: 0 0 20px 0;">
        Masukkan alamat email akun Anda untuk menerima tautan pengaturan ulang password.
    </p>

    @if (session('status'))
        <div class="dn-alert dn-alert-success" role="status">
            <span>{{ session('status') }}</span>
        </div>
    @endif

    <form method="POST" action="{{ route('password.email') }}">
        @csrf

        <div class="dn-field">
            <x-input-label for="email" value="Email Terdaftar" />
            <x-text-input id="email" type="email" name="email" :value="old('email')" required autofocus placeholder="nama@email.com" />
            <x-input-error :messages="$errors->get('email')" class="dn-error-text" />
        </div>

        <div style="display: flex; flex-wrap: wrap; align-items: center; justify-content: space-between; gap: 12px; margin-top: 20px;">
            <a class="dn-link-inline" href="{{ route('login') }}">Kembali ke Login</a>
            <x-primary-button>Kirim Tautan Reset</x-primary-button>
        </div>
    </form>
</x-guest-layout>
