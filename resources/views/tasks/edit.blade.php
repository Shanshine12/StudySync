<x-app-layout>
    <x-slot name="header"><a class="ss-link text-xs mb-6" href="{{ route('dashboard') }}">{{ __('← Kembali ke beranda') }}</a><span class="ss-eyebrow">{{ __('TUGAS PRIBADI') }}</span><h1>{{ __('Edit tugas') }}</h1><p>{{ $task->title }}</p></x-slot>

    <x-ui.card>
        @include('tasks._form', ['action' => route('tasks.update', $task), 'submit' => __('Simpan perubahan'), 'courses' => $courses, 'task' => $task])

        <form method="POST" action="{{ route('tasks.destroy', $task) }}" class="mt-6" onsubmit="return confirm(@js(__('Hapus tugas ini?')))">
            @csrf @method('DELETE')
            <x-danger-button>{{ __('Hapus tugas') }}</x-danger-button>
        </form>
    </x-ui.card>
</x-app-layout>