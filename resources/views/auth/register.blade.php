<x-guest-layout>
    <nav class="ss-auth-tabs" aria-label="{{ __('Akses akun') }}"><a href="{{ route('login') }}">{{ __('Masuk') }}</a><a href="{{ route('register') }}" class="is-active" aria-current="page">{{ __('Daftar') }}</a></nav>
    <span class="ss-eyebrow">{{ __('YOUR NEXT CHAPTER STARTS HERE ✦') }}</span>
    <h2>Hello, new era.</h2><p class="ss-auth-subtitle">{{ __('Buat akun dan temukan ritme belajarmu.') }}</p>
    <form method="POST" action="{{ route('register') }}" class="ss-form-stack">
        @csrf
        <div><x-input-label for="name" value="{{ __('Nama lengkap') }}" /><x-text-input id="name" type="text" name="name" :value="old('name')" required autofocus autocomplete="name" maxlength="255" placeholder="{{ __('Mau dipanggil siapa?') }}" /><x-input-error :messages="$errors->get('name')" class="mt-2" /></div>
        <div><x-input-label for="email" value="Email" /><x-text-input id="email" type="email" name="email" :value="old('email')" required autocomplete="username" placeholder="nama@email.com" /><x-input-error :messages="$errors->get('email')" class="mt-2" /></div>
        <div><x-input-label for="password" value="{{ __('Kata sandi') }}" /><x-text-input id="password" type="password" name="password" required autocomplete="new-password" minlength="8" placeholder="{{ __('Minimal 8 karakter') }}" /><x-input-error :messages="$errors->get('password')" class="mt-2" /></div>
        <div><x-input-label for="password_confirmation" value="{{ __('Konfirmasi kata sandi') }}" /><x-text-input id="password_confirmation" type="password" name="password_confirmation" required autocomplete="new-password" minlength="8" placeholder="{{ __('Ulangi kata sandimu') }}" /><x-input-error :messages="$errors->get('password_confirmation')" class="mt-2" /></div>
        <x-primary-button>{{ __('Buat akun StudySync') }} <x-ui.icon name="arrow" /></x-primary-button>
    </form>
    <p class="ss-auth-bottom">{{ __('Sudah punya akun?') }} <a class="ss-link" href="{{ route('login') }}">{{ __('Masuk di sini.') }}</a></p>
    <p class="ss-auth-footnote">{{ __('LITTLE STEPS. BIG PROGRESS. TOGETHER.') }}</p>
</x-guest-layout>
