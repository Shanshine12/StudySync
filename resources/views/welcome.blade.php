<!DOCTYPE html>
<html lang="id">
<head>@include('partials.head')</head>
<body class="ss-body">
    <a class="ss-skip-link" href="#main-content">Lewati ke konten</a>
    <header class="ss-header"><div class="ss-nav-wrap">
        <a class="ss-brand" href="{{ url('/') }}"><x-application-logo /></a>
        <nav class="ss-desktop-nav" aria-label="Navigasi utama"><a class="ss-nav-link" href="#how-it-works">Kenalan dulu</a><a class="ss-nav-link" href="#your-study-era">Your study era <x-ui.icon name="sparkle" /></a></nav>
        <div class="ss-row">@auth<x-ui.button :href="route('dashboard')" size="sm">Ke dashboard <x-ui.icon name="arrow-up" /></x-ui.button>@else<a class="ss-nav-link" href="{{ route('login') }}">Masuk</a><x-ui.button :href="route('register')" size="sm">Mulai yuk <x-ui.icon name="arrow-up" /></x-ui.button>@endauth</div>
    </div></header>
    <x-ui.marquee tone="yellow" :duration="38" label="Welcome to your study era" :items="['LESS OVERWHELM. MORE LITTLE WINS.', 'WELCOME TO YOUR STUDY ERA.', 'ONE TASK AT A TIME.']" />
    <main id="main-content" tabindex="-1">
        <section class="ss-landing-hero">
            <div class="ss-landing-copy"><span class="ss-eyebrow">A LITTLE SPACE FOR YOUR BIG IDEAS</span><h1>Study better.<br>Stress less.<br>Stay <span class="ss-highlight">in sync.</span></h1><p>Kerjain tugas, atur waktu belajar, dan jadi lebih produktif bareng teman teman kamu.</p><div class="ss-row"><x-ui.button :href="auth()->check() ? route('dashboard') : route('register')" variant="dark" size="lg">Let's get started <x-ui.icon name="arrow-up" /></x-ui.button><a class="ss-link text-xs" href="#how-it-works">Kenalan dulu</a></div></div>
            <div class="ss-landing-visual"><x-ui.artwork /><span class="ss-handnote">made for your next little win ↗</span></div>
        </section>
        <x-ui.marquee :duration="28" :reverse="true" label="Your study essentials" :items="['find your focus', 'meet your people', 'make little wins', 'repeat']" />
        <section class="ss-features" id="how-it-works">
            <div class="ss-centered-heading"><span class="ss-eyebrow">YOUR STUDY ESSENTIALS</span><h2>A good day starts here.</h2><p>a little more organized, a little better every day</p></div>
            <div class="ss-feature-grid">
                <x-ui.card tone="lilac" class="ss-feature-card"><span class="ss-feature-number">01 / GET CLEAR</span><div class="ss-feature-icon"><x-ui.icon name="list" /></div><h3>Less chaos.<br>More clarity.</h3><p>Lihat tugas, prioritas, dan deadline dalam satu tempat. Tahu apa yang perlu kamu fokuskan hari ini.</p></x-ui.card>
                <x-ui.card tone="mint" class="ss-feature-card"><span class="ss-feature-number">02 / GET TOGETHER</span><div class="ss-feature-icon"><x-ui.icon name="users" /></div><h3>Your people.<br>Your progress.</h3><p>Buat kelompok, bagikan kode undangan, dan lihat progres tugas bersama. Karena belajar lebih seru bareng.</p></x-ui.card>
                <x-ui.card tone="peach" class="ss-feature-card"><span class="ss-feature-number">03 / GET FOCUSED</span><div class="ss-feature-icon"><x-ui.icon name="clock" /></div><h3>One little<br>focus session.</h3><p>Ambil 25 menit untuk satu langkah kecil. Mulai timer, jauhkan distraksi, lalu beri dirimu waktu istirahat.</p></x-ui.card>
            </div>
        </section>
        <section class="ss-landing-cta" id="your-study-era"><span class="ss-eyebrow mb-4">BIG DREAMS. YOUR PACE.</span><h2>Enter your <span class="ss-highlight">study era.</span></h2><p>Udah siap buat sesi belajar hari ini? Yuk, mulai!</p><x-ui.button :href="auth()->check() ? route('dashboard') : route('register')" variant="dark" size="lg">{{ auth()->check() ? 'Buka dashboard' : 'Buat akun StudySync' }} <x-ui.icon name="arrow" /></x-ui.button></section>
    </main>
    @include('partials.footer')
</body>
</html>
