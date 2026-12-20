<x-app-layout>
    <x-slot name="header"><span class="ss-eyebrow">STAY ON TRACK</span><h1>{{ __('Pengingat deadline.') }}</h1><p>{{ __('Semua pengingat tugasmu, dari yang terbaru.') }}</p></x-slot>

    @php $stageLabels = ['h24' => __('Kurang dari 24 jam'), 'h3' => __('Kurang dari 3 jam'), 'overdue' => __('Terlewat')]; @endphp

    <x-ui.card>
        @if (auth()->user()->unreadReminders()->exists())
            <form method="POST" action="{{ route('reminders.read') }}" class="mb-4">
                @csrf
                <x-ui.button type="submit" variant="secondary" size="sm">{{ __('Tandai semua sudah dibaca') }}</x-ui.button>
            </form>
        @endif

        @forelse ($reminders as $reminder)
            @php
                $d = $reminder->data;
                $url = ! empty($d['group_id']) ? route('groups.show', $d['group_id']) : route('tasks.edit', $d['task_id']);
            @endphp
            <a href="{{ $url }}" style="display:block;padding:12px 0;border-bottom:1px dashed #ccc;text-decoration:none;color:inherit">
                <strong>{{ $d['title'] }}</strong>
                @if ($reminder->read_at === null)<span class="ss-micro"> · {{ __('BARU') }}</span>@endif
                <p class="ss-form-help">
                    {{ $stageLabels[$d['stage'] ?? 'h24'] }} · {{ \Illuminate\Support\Carbon::parse($d['deadline'])->translatedFormat('j M, H:i') }}
                    @if (! empty($d['group'])) · {{ $d['group'] }}@endif
                </p>
            </a>
        @empty
            <x-ui.empty-state title="{{ __('Belum ada pengingat.') }}" icon="clock">{{ __('Pengingat muncul otomatis saat deadline tugasmu mendekat.') }}</x-ui.empty-state>
        @endforelse

        @if ($reminders->hasPages())
            <div style="display:flex;justify-content:space-between;gap:12px;margin-top:16px">
                <span class="ss-micro">{{ __('HAL.') }} {{ $reminders->currentPage() }} / {{ $reminders->lastPage() }}</span>
                <div style="display:flex;gap:8px">
                    @unless ($reminders->onFirstPage())<x-ui.button :href="$reminders->previousPageUrl()" variant="secondary" size="sm">{{ __('← Sebelumnya') }}</x-ui.button>@endunless
                    @if ($reminders->hasMorePages())<x-ui.button :href="$reminders->nextPageUrl()" variant="secondary" size="sm">{{ __('Berikutnya →') }}</x-ui.button>@endif
                </div>
            </div>
        @endif
    </x-ui.card>
</x-app-layout>
