<header class="ss-header" x-data="{ mobileOpen: false, accountOpen: false }" @keydown.escape.window="mobileOpen = false; accountOpen = false">
    <div class="ss-nav-wrap">
        <a class="ss-brand" href="{{ route('dashboard') }}" aria-label="{{ __('StudySync, beranda') }}"><x-application-logo /></a>
        <nav class="ss-desktop-nav" aria-label="{{ __('Navigasi utama') }}">
            <a href="{{ route('dashboard') }}" @class(['ss-nav-link', 'is-active' => request()->routeIs('dashboard')]) @if(request()->routeIs('dashboard')) aria-current="page" @endif><x-ui.icon name="grid" />{{ __('Beranda') }}</a>
            <a href="{{ route('dashboard') }}#tugas" class="ss-nav-link"><x-ui.icon name="list" />{{ __('Tugas saya') }}</a>
            <a href="{{ route('groups.index') }}" @class(['ss-nav-link', 'is-active' => request()->routeIs('groups.*')]) @if(request()->routeIs('groups.*')) aria-current="page" @endif><x-ui.icon name="users" />{{ __('Kelompok') }}</a>
            <a href="{{ route('calendar') }}" @class(['ss-nav-link', 'is-active' => request()->routeIs('calendar')]) @if(request()->routeIs('calendar')) aria-current="page" @endif><x-ui.icon name="clock" />{{ __('Kalender') }}</a>
        </nav>
        <div class="ss-nav-actions">
            @include('partials.reminder-bell')
            <x-ui.preferences />
            <div class="ss-account" @click.outside="accountOpen = false">
                <button type="button" class="ss-account-trigger" @click="accountOpen = !accountOpen" :aria-expanded="accountOpen" aria-controls="account-menu">
                    <x-ui.avatar :name="auth()->user()->name" tone="butter" />
                    <span class="ss-account-name">{{ auth()->user()->name }}</span><x-ui.icon name="chevron" />
                </button>
                <div class="ss-account-menu" id="account-menu" x-cloak x-show="accountOpen" x-transition>
                    <span class="ss-micro">{{ __('AKUN STUDYSYNC') }}</span>
                    <a href="{{ route('profile.edit') }}"><x-ui.icon name="user" /> {{ __('Profil & pengaturan') }}</a>
                    <form method="POST" action="{{ route('logout') }}">@csrf<button type="submit"><x-ui.icon name="logout" /> {{ __('Keluar') }}</button></form>
                </div>
            </div>
            <button type="button" class="ss-menu-toggle" @click="mobileOpen = !mobileOpen" :aria-expanded="mobileOpen" aria-controls="mobile-nav" aria-label="{{ __('Buka atau tutup navigasi') }}"><x-ui.icon name="menu" /></button>
        </div>
    </div>
    <nav id="mobile-nav" class="ss-mobile-nav" x-cloak x-show="mobileOpen" x-transition.opacity.duration.180ms aria-label="{{ __('Navigasi seluler') }}">
        <a href="{{ route('dashboard') }}" @click="mobileOpen = false">{{ __('Beranda') }}</a>
        <a href="{{ route('dashboard') }}#tugas" @click="mobileOpen = false">{{ __('Tugas saya') }}</a>
        <a href="{{ route('groups.index') }}">{{ __('Kelompok') }}</a>
        <a href="{{ route('calendar') }}" @click="mobileOpen = false">{{ __('Kalender') }}</a>
        <a href="{{ route('profile.edit') }}">{{ __('Profil & pengaturan') }}</a>
    </nav>
</header>