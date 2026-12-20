@auth
    @php
        $reminderCount = auth()->user()->unreadReminders()->count();
        $latestReminders = auth()->user()->unreadReminders()->latest()->limit(5)->get();
        $stageLabels = ['h24' => __('Kurang dari 24 jam'), 'h3' => __('Kurang dari 3 jam'), 'overdue' => __('Terlewat')];
    @endphp
    <div class="ss-account" x-data="{ open: false }" @click.outside="open = false" @keydown.escape.window="open = false">
        <button type="button" class="ss-account-trigger" @click="open = !open" :aria-expanded="open" aria-controls="reminder-menu" aria-label="{{ __('Pengingat deadline') }}">
            <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M6 8a6 6 0 0 1 12 0c0 7 3 9 3 9H3s3-2 3-9"/><path d="M10.3 21a1.94 1.94 0 0 0 3.4 0"/></svg>
            @if ($reminderCount > 0)<span class="ss-bell-count">{{ $reminderCount > 9 ? '9+' : $reminderCount }}</span>@endif
        </button>
        <div class="ss-account-menu" id="reminder-menu" x-cloak x-show="open" x-transition style="min-width:320px">
            <span class="ss-micro">{{ __('PENGINGAT DEADLINE') }}</span>
            @forelse ($latestReminders as $reminder)
                @php
                    $d = $reminder->data;
                    $url = ! empty($d['group_id']) ? route('groups.show', $d['group_id']) : route('tasks.edit', $d['task_id']);
                @endphp
                <a href="{{ $url }}">
                    <span>
                        <strong>{{ $d['title'] }}</strong><br>
                        <small>{{ $stageLabels[$d['stage'] ?? 'h24'] }} · {{ \Illuminate\Support\Carbon::parse($d['deadline'])->translatedFormat('j M, H:i') }}</small>
                    </span>
                </a>
            @empty
                <p class="ss-form-help" style="margin:8px 0">{{ __('Belum ada pengingat baru.') }}</p>
            @endforelse
            <a href="{{ route('reminders.index') }}">{{ __('Lihat semua') }}</a>
            @if ($reminderCount > 0)
                <form method="POST" action="{{ route('reminders.read') }}">@csrf<button type="submit">{{ __('Tandai semua dibaca') }}</button></form>
            @endif
        </div>
    </div>
@endauth
