<x-guest-layout>
    <nav class="ss-auth-tabs" aria-label="Akses akun"><a href="{{ route('login') }}" class="is-active" aria-current="page">Masuk</a><a href="{{ route('register') }}">Daftar</a></nav>
    <span class="ss-eyebrow">GOOD TO HAVE YOU BACK ✦</span>
    <h2>Back in sync.</h2><p class="ss-auth-subtitle">Masuk dulu, lalu lanjutkan langkah kecilmu.</p>
    <x-auth-session-status class="mb-4" :status="session('status')" />
    <form method="POST" action="{{ route('login') }}">
        @csrf
        <div class="ss-form-stack">
            <div><x-input-label for="email" value="Email" /><x-text-input id="email" type="email" name="email" :value="old('email')" required autofocus autocomplete="username" placeholder="nama@email.com" /><x-input-error :messages="$errors->get('email')" class="mt-2" /></div>
            <div><x-input-label for="password" value="Kata sandi" /><x-text-input id="password" type="password" name="password" required autocomplete="current-password" placeholder="Masukkan kata sandimu" /><x-input-error :messages="$errors->get('password')" class="mt-2" /></div>
        </div>
        <div class="ss-auth-meta"><label class="ss-row" for="remember_me" style="gap:7px"><input id="remember_me" type="checkbox" class="ss-checkbox" name="remember" @checked(old('remember'))><span>Ingat saya</span></label><a class="ss-link" href="{{ route('password.request') }}">Lupa kata sandi?</a></div>
        <x-primary-button>Masuk ke StudySync <x-ui.icon name="arrow" /></x-primary-button>
    </form>
    <p class="ss-auth-bottom">Baru di sini? <a class="ss-link" href="{{ route('register') }}">Yuk, buat akun.</a></p>
    <p class="ss-auth-footnote">ONE STEP CLOSER TO YOUR NEXT LITTLE WIN.</p>
</x-guest-layout>
