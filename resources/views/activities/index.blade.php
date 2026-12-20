<x-app-layout>
    <x-slot name="header"><a class="ss-link text-xs mb-6" href="{{ route('calendar') }}">← {{ __('Kalender') }}</a><span class="ss-eyebrow">BEYOND THE TASKS</span><h1>{{ __('Kegiatan di luar tugas.') }}</h1><p>{{ __('Catat kepanitiaan, lomba, atau kegiatan lain supaya bentrok deadline bisa terdeteksi.') }}</p></x-slot>

    <x-ui.card class="mb-6">
        <form method="POST" action="{{ route('activities.store') }}" class="grid gap-4 sm:grid-cols-2">
            @csrf
            <div class="sm:col-span-2">
                <x-input-label for="title" value="{{ __('Nama kegiatan') }}" />
                <x-text-input id="title" name="title" type="text" class="mt-1 block w-full" :value="old('title')" maxlength="255" required placeholder="{{ __('Contoh: Kepanitiaan Orientasi') }}" />
                <x-input-error class="mt-2" :messages="$errors->get('title')" />
            </div>
            <div>
                <x-input-label for="start_date" value="{{ __('Tanggal mulai') }}" />
                <x-text-input id="start_date" name="start_date" type="date" class="mt-1 block w-full" :value="old('start_date')" required />
                <x-input-error class="mt-2" :messages="$errors->get('start_date')" />
            </div>
            <div>
                <x-input-label for="end_date" value="{{ __('Tanggal selesai') }}" />
                <x-text-input id="end_date" name="end_date" type="date" class="mt-1 block w-full" :value="old('end_date')" required />
                <x-input-error class="mt-2" :messages="$errors->get('end_date')" />
            </div>
            <div>
                <x-input-label for="hours_per_day" value="{{ __('Jam per hari') }}" />
                <x-text-input id="hours_per_day" name="hours_per_day" type="number" step="0.25" min="0.25" max="24" class="mt-1 block w-full" :value="old('hours_per_day', 2)" required />
                <x-input-error class="mt-2" :messages="$errors->get('hours_per_day')" />
            </div>
            <div class="sm:col-span-2"><x-ui.button type="submit">{{ __('Tambah kegiatan') }}</x-ui.button></div>
        </form>
    </x-ui.card>

    <x-ui.card>
        @forelse ($activities as $activity)
            <div style="display:flex;justify-content:space-between;align-items:center;gap:12px;padding:12px 0;border-bottom:1px dashed #ccc">
                <div>
                    <strong>{{ $activity->title }}</strong>
                    <p class="ss-form-help">{{ $activity->start_date->locale(app()->getLocale())->translatedFormat('j M Y') }} – {{ $activity->end_date->locale(app()->getLocale())->translatedFormat('j M Y') }} · {{ (float) $activity->hours_per_day }} {{ __('jam/hari') }}</p>
                </div>
                <form method="POST" action="{{ route('activities.destroy', $activity) }}" onsubmit="return confirm(@js(__('Hapus kegiatan ini?')))">
                    @csrf
                    @method('DELETE')
                    <x-ui.button type="submit" variant="secondary" size="sm">{{ __('Hapus') }}</x-ui.button>
                </form>
            </div>
        @empty
            <x-ui.empty-state title="{{ __('Belum ada kegiatan.') }}" icon="book">{{ __('Tambahkan kegiatan di atas, nanti muncul di kalender.') }}</x-ui.empty-state>
        @endforelse
    </x-ui.card>
</x-app-layout>