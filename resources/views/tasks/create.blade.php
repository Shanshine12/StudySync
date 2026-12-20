<x-app-layout>
    <x-slot name="header"><a class="ss-link text-xs mb-6" href="{{ route('dashboard') }}">{{ __('← Kembali ke beranda') }}</a><span class="ss-eyebrow">{{ __('TUGAS PRIBADI') }}</span><h1>{{ __('Tugas baru') }}</h1><p>{{ __('Isi detailnya, lalu simpan. Satu langkah kecil dulu.') }}</p></x-slot>

    <x-ui.card>
        @include('tasks._form', ['action' => route('tasks.store'), 'submit' => __('Simpan tugas'), 'courses' => $courses])
    </x-ui.card>
</x-app-layout>