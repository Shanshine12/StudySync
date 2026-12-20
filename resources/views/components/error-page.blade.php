@props(['code', 'title', 'message'])
<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>@include('partials.head', ['title' => $code.' — StudySync'])</head>
<body class="ss-body">
    <main id="main-content" class="ss-main" style="min-height:100vh;display:grid;place-items:center;text-align:center">
        <div>
            <span class="ss-micro">ERROR {{ $code }}</span>
            <h1>{{ $title }}</h1>
            <p class="ss-muted" style="margin:12px auto 24px;max-width:420px">{{ $message }}</p>
            <x-ui.button :href="url('/dashboard')">{{ __('Kembali ke Beranda') }}</x-ui.button>
        </div>
    </main>
</body>
</html>