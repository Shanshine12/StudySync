<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>@include('partials.head')</head>
<body class="ss-body">
    <a class="ss-skip-link" href="#main-content">{{ __('Lewati ke konten') }}</a>
    @include('layouts.navigation')
    <main id="main-content" class="ss-main" tabindex="-1">
        @isset($header)<header class="ss-page-heading">{{ $header }}</header>@endisset
        @if(session('status') && ! in_array(session('status'), ['profile-updated', 'password-updated', 'verification-link-sent']))
            <div class="ss-notice ss-tone-mint" role="status"><x-ui.icon name="check" />{{ session('status') }}</div>
        @endif
        {{ $slot }}
    </main>
    @include('partials.footer')
    @stack('scripts')
    <x-confirm-dialog />
</body>
</html>
