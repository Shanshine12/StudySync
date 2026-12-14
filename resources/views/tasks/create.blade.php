<x-app-layout>
    <x-slot name="header"><a class="ss-link text-xs mb-6" href="{{ route('dashboard') }}">← Kembali ke beranda</a><span class="ss-eyebrow">TUGAS PRIBADI</span><h1>Tugas baru</h1><p>Isi detailnya, lalu simpan. Satu langkah kecil dulu.</p></x-slot>

    <x-ui.card>
        @include('tasks._form', ['action' => route('tasks.store'), 'submit' => 'Simpan tugas', 'courses' => $courses])
    </x-ui.card>
</x-app-layout>