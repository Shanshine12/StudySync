<!DOCTYPE html>
<html lang="id">
<head>@include('partials.head')</head>
<body class="ss-body">
    <a class="ss-skip-link" href="#main-content">Lewati ke konten</a>
    <header class="ss-header"><div class="ss-nav-wrap"><a class="ss-brand" href="{{ url('/') }}"><x-application-logo /></a><a class="ss-nav-link" href="{{ url('/') }}">Kembali ke beranda <x-ui.icon name="arrow-up" /></a></div></header>
    <main id="main-content" class="ss-auth" tabindex="-1">
        <aside class="ss-auth-story">
            <span class="ss-eyebrow">WELCOME TO YOUR STUDY ERA</span>
            <h1>Big dreams.<br>Small steps.<br><span class="ss-text-outline">Your pace.</span></h1>
            <p>Ruang kecil untuk ide besar, tugas yang lebih rapi, dan kerja kelompok yang lebih kompak.</p>
            <x-ui.artwork />
            <span class="ss-micro">A LITTLE FOCUS GOES A LONG WAY. ✦</span>
        </aside>
        <section class="ss-auth-form"><div class="ss-auth-form__inner">{{ $slot }}</div></section>
    </main>
    @stack('scripts')
</body>
</html>
