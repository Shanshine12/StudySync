<x-app-layout>
    <div class="ss-greeting">
        <div>
            <span class="ss-micro">{{ mb_strtoupper(now()->locale(app()->getLocale())->translatedFormat('l, d F Y')) }}</span>
            <h1>{{ __('Hey, :name', ['name' => \Illuminate\Support\Str::before(auth()->user()->name, ' ')]) }} <span aria-hidden="true">✦</span></h1>
            <p>{{ __('Selamat datang di ruang belajarmu.') }} {{ __('Let\'s get in sync.') }}</p>
        </div>
        <div class="ss-row"><x-ui.button :href="route('tasks.create')" size="sm">+ {{ __('Tugas baru') }}</x-ui.button><x-ui.button :href="route('groups.index')" variant="secondary" size="sm">{{ __('Kelompok saya') }} <x-ui.icon name="arrow-up" /></x-ui.button></div>
    </div>

    <div class="ss-dashboard-top">
        <section class="ss-welcome-banner" aria-labelledby="welcome-title">
            <div class="ss-welcome-copy">
                <span class="ss-eyebrow">{{ __('YOUR DAILY DOSE OF FOCUS') }}</span>
                <h2 id="welcome-title">{{ __('Small steps.') }}<br>{{ __('Big') }} <span class="ss-highlight">{{ __('progress.') }}</span></h2>
                <p>{{ __('Satu tugas, satu langkah. Rayakan setiap progres kecilmu hari ini.') }}</p>
            </div>
            <x-ui.artwork />
        </section>
        <section class="ss-focus" x-data="focusTimer('studysync-focus-{{ auth()->id() }}')" aria-labelledby="focus-title" :class="{ 'is-running': running, 'is-finished': finished }">
            <div class="ss-focus-top"><h2 id="focus-title" class="ss-eyebrow">{{ __('LET\'S FOCUS') }}</h2><span class="ss-focus-tools"><button type="button" class="ss-timer-mute" @click="toggleMute()" :aria-pressed="muted" :aria-label="muted ? @js(__('Nyalakan bunyi timer')) : @js(__('Matikan bunyi timer'))" :title="muted ? @js(__('Nyalakan bunyi timer')) : @js(__('Matikan bunyi timer'))"><svg x-show="!muted" xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M11 5 6 9H2v6h4l5 4V5Z"/><path d="M15.54 8.46a5 5 0 0 1 0 7.07"/><path d="M19.07 4.93a10 10 0 0 1 0 14.14"/></svg><svg x-cloak x-show="muted" xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M11 5 6 9H2v6h4l5 4V5Z"/><line x1="22" x2="16" y1="9" y2="15"/><line x1="16" x2="22" y1="9" y2="15"/></svg></button><x-ui.icon name="bolt" /></span></div>
            <div class="ss-timer" role="timer" aria-label="{{ __('Sisa waktu fokus') }}" x-text="display">25:00</div>
            <p class="ss-focus-desc" role="status" x-text="finished ? @js(__('Sesi selesai. Saatnya istirahat!')) : @js(__('25 menit untuk satu langkah kecil.'))">{{ __('25 menit untuk satu langkah kecil.') }}</p>
            <div class="ss-timer-controls">
                <x-ui.button @click="toggle()" ::aria-pressed="running"><span x-show="!running"><x-ui.icon name="play" /></span><span x-cloak x-show="running"><x-ui.icon name="pause" /></span><span x-text="running ? @js(__('Jeda fokus')) : (finished ? @js(__('Mulai lagi')) : @js(__('Mulai fokus')))">{{ __('Mulai fokus') }}</span></x-ui.button>
                <button type="button" class="ss-timer-reset" @click="reset()" aria-label="{{ __('Reset timer ke 25 menit') }}"><x-ui.icon name="reset" /></button>
            </div>
        </section>
    </div>

    <div class="ss-stat-grid">
        <x-ui.card tone="butter" class="ss-stat"><div class="ss-stat-top"><span class="ss-micro">{{ __('TUGAS AKTIF') }}</span><x-ui.icon name="list" /></div><div class="ss-stat-value"><x-ui.animated-number :value="$active->count()" /><small>{{ __('tugas') }}</small></div><span class="ss-stat-note">{{ __('Satu per satu, kamu bisa.') }}</span></x-ui.card>
        <x-ui.card tone="mint" class="ss-stat"><div class="ss-stat-top"><span class="ss-micro">{{ __('SUDAH SELESAI') }}</span><x-ui.icon name="check" /></div><div class="ss-stat-value"><x-ui.animated-number :value="$completed" /><small>/ {{ $tasks->count() }}</small></div><span class="ss-stat-note">{{ __('Small wins, big energy.') }}</span></x-ui.card>
        <x-ui.card tone="peach" class="ss-stat"><div class="ss-stat-top"><span class="ss-micro">{{ __('DEADLINE DEKAT') }}</span><x-ui.icon name="clock" /></div><div class="ss-stat-value"><x-ui.animated-number :value="$dueSoon" /><small>{{ __('tugas') }}</small></div><span class="ss-stat-note">{{ __('7 hari ke depan') }}{{ $overdue ? ' · '.$overdue.' '.__('terlewat') : '' }}</span></x-ui.card>
        <x-ui.card tone="sky" class="ss-stat"><div class="ss-stat-top"><span class="ss-micro">{{ __('STUDY CIRCLE') }}</span><x-ui.icon name="users" /></div><div class="ss-stat-value"><x-ui.animated-number :value="$groups->count()" /><small>{{ __('kelompok') }}</small></div><span class="ss-stat-note">{{ __('Better when we\'re together.') }}</span></x-ui.card>
    </div>

    <div class="ss-dashboard-body">
        <div>
            <section id="tugas" class="ss-task-panel" aria-labelledby="tasks-title" x-data="liveTasks()" @click="intercept($event)">
                <div class="ss-section-heading"><h2 id="tasks-title">{{ __('On your list.') }}</h2><span class="ss-micro" data-task-count>{{ $taskList->total() }} {{ __('TUGAS') }}</span></div>
               @php $status = request('status'); @endphp
                <div class="ss-task-toolbar">
                    <div class="ss-task-filters" data-task-filters aria-label="{{ __('Filter status tugas') }}">
                        <x-ui.chip :href="route('dashboard', ['q' => request('q')]).'#tugas'" :active="! in_array($status, ['active', 'done'])">{{ __('Semua') }}</x-ui.chip>
                        <x-ui.chip :href="route('dashboard', ['status' => 'active', 'q' => request('q')]).'#tugas'" :active="$status === 'active'">{{ __('Aktif') }}</x-ui.chip>
                        <x-ui.chip :href="route('dashboard', ['status' => 'done', 'q' => request('q')]).'#tugas'" :active="$status === 'done'">{{ __('Selesai') }}</x-ui.chip>
                    </div>
                    <form method="GET" action="{{ route('dashboard') }}#tugas" @submit.prevent="search(true)">
                        <label class="ss-search"><span class="sr-only">{{ __('Cari tugas atau mata kuliah') }}</span><x-ui.icon name="search" /><input type="search" name="q" x-ref="q" @input="search()" value="{{ request('q') }}" placeholder="{{ __('Cari tugas...') }}" autocomplete="off"></label>
                    </form>
                </div>
                <div data-task-results>
                    <div class="ss-task-list" x-ref="items">
                        @foreach($taskList as $task)
                            <article class="ss-task-item" data-task>
                            <span @class(['ss-task-state', 'is-done' => $task->status === 'done', 'is-progress' => $task->status === 'in_progress'])><x-ui.icon :name="$task->status === 'done' ? 'check' : ($task->status === 'in_progress' ? 'bolt' : 'book')" /></span>
                            <div class="ss-task-info"><h3>{{ $task->title }}</h3><p>{{ $task->course_name ?: __('Tanpa mata kuliah') }} · {{ $task->group ? __('Tugas kelompok') : __('Tugas pribadi') }}</p><span class="ss-task-status">{{ ['todo' => __('Belum mulai'), 'in_progress' => __('Dikerjakan'), 'done' => __('Selesai')][$task->status] ?? $task->status }}</span></div>
                            <div class="ss-task-tags">
                                <x-ui.badge :tone="['high' => 'blush', 'medium' => 'butter', 'low' => 'mint'][$task->priority] ?? 'butter'">{{ ['high' => __('Prioritas tinggi'), 'medium' => __('Prioritas sedang'), 'low' => __('Prioritas rendah')][$task->priority] ?? $task->priority }}</x-ui.badge>
                                @if($task->deadline)<time datetime="{{ $task->deadline->toIso8601String() }}">{{ $task->deadline->locale(app()->getLocale())->translatedFormat('d M, H:i') }}{{ $task->status !== 'done' && $task->deadline->isPast() ? ' · '.__('Terlewat') : '' }}</time>@else<span class="ss-micro">{{ __('Tanpa deadline') }}</span>@endif
                            @if($task->group_id === null && (int) $task->created_by === (int) auth()->id())
                                <div class="ss-row">
                                     <x-ui.button :href="route('tasks.edit', $task)" variant="secondary" size="sm">Edit</x-ui.button>
                                    @if($task->status !== 'done')
                                    <form method="POST" action="{{ route('tasks.status', $task) }}">@csrf @method('PATCH')<input type="hidden" name="status" value="done"><x-ui.button type="submit" size="sm">{{ __('Selesai') }}</x-ui.button></form>
                                    @endif
                                </div>
                            @endif
                            </div>
                        </article>
                    @endforeach
                </div>
                @if($taskList->isEmpty())
                    @if($tasks->isEmpty())
                        <x-ui.card><x-ui.empty-state title="{{ __('A fresh start.') }}" icon="book">{{ __('Belum ada tugas untukmu. Kelompok dan tugas yang ditugaskan kepadamu akan muncul di sini.') }}</x-ui.empty-state></x-ui.card>
                    @else
                        <x-ui.empty-state title="{{ __('Tugasnya belum ketemu.') }}" icon="search">{{ __('Coba kata kunci lain atau pilih filter Semua.') }}</x-ui.empty-state>
                    @endif
                @endif
                @if($taskList->hasPages())
                    <div class="ss-row" style="justify-content:space-between;margin-top:16px">
                        <span class="ss-micro">{{ __('HAL.') }} {{ $taskList->currentPage() }} / {{ $taskList->lastPage() }}</span>
                        <div class="ss-row">
                            @unless($taskList->onFirstPage())<x-ui.button :href="$taskList->previousPageUrl()" variant="secondary" size="sm">{{ __('← Sebelumnya') }}</x-ui.button>@endunless
                            @if($taskList->hasMorePages())<x-ui.button :href="$taskList->nextPageUrl()" variant="secondary" size="sm">{{ __('Berikutnya →') }}</x-ui.button>@endif
                        </div>
                    </div>
                @endif
                </div>
            </section>
            <section class="ss-section-gap" aria-labelledby="circle-title">
                <div class="ss-section-heading"><h2 id="circle-title">{{ __('Your study circle.') }}</h2><a class="ss-link" href="{{ route('groups.index') }}">{{ __('Lihat semua') }} <x-ui.icon name="arrow-up" /></a></div>
                @forelse($groups->take(3) as $group)
                    <a href="{{ route('groups.show', $group) }}" class="ss-mini-group"><div><h3>{{ $group->name }}</h3><p>{{ $group->members_count }} {{ __('anggota') }} · {{ __(':done dari :total tugas selesai', ['done' => $group->completed_tasks_count, 'total' => $group->tasks_count]) }}</p></div><div class="ss-row"><div class="ss-avatar-stack">@foreach($group->members->take(3) as $member)<x-ui.avatar :name="$member->name" :tone="['lilac','peach','mint'][$loop->index]" />@endforeach</div><x-ui.icon name="arrow-up" /></div></a>
                @empty
                    <x-ui.card tone="lilac"><h3>{{ __('Find your people.') }}</h3><p class="ss-form-help mt-3 mb-5">{{ __('Mulai kelompok belajarmu atau gabung menggunakan kode undangan.') }}</p><x-ui.button :href="route('groups.index')" variant="dark">{{ __('Temukan kelompokmu') }} <x-ui.icon name="arrow" /></x-ui.button></x-ui.card>
                @endforelse
            </section>
        </div>
        <aside class="ss-stack ss-dashboard-sidebar">
            <x-ui.card>
                <div class="ss-section-heading"><h2 style="font-size:21px">{{ __('A little better.') }}</h2><x-ui.icon name="sparkle" /></div>
                <p class="ss-form-help mb-6">{{ __('Progres per mata kuliah') }}</p>
                <div class="ss-course-list">
                    @forelse($courseProgress as $course)
                        <div class="ss-course"><h3>{{ __($course['name']) }}</h3><div class="ss-course-meta"><span>{{ __(':count tugas aktif', ['count' => $course['active']]) }}</span><span>{{ $course['completed'] }}/{{ $course['total'] }} {{ __('selesai') }}</span></div><x-ui.progress :value="$course['completed']" :max="$course['total']" :label="__('Progres').' '.__($course['name'])" :show-value="false" :tone="['lilac','mint','peach','sky'][$loop->index % 4]" size="sm" /></div>
                    @empty<p class="ss-form-help">{{ __('Progres mata kuliah akan muncul setelah kamu punya tugas.') }}</p>@endforelse
                </div>
            </x-ui.card>
            <x-ui.card tone="mint">
                <div class="ss-between"><h3 style="font-size:20px">{{ __('Keep it going.') }}</h3><x-ui.icon name="bolt" /></div>
                <p class="ss-form-help mt-2">{{ __('Tugas selesai · 7 hari terakhir') }}</p>
                @php $maxDay = max(1, $days->max('count')); @endphp
                <div class="ss-week-bars" role="img" aria-label="{{ $days->map(fn ($day) => __(':date: :count tugas selesai', ['date' => $day['date'], 'count' => $day['count']]))->join('; ') }}">
                    @foreach($days as $day)
                        <div class="ss-week-bar {{ $day['today'] ? 'is-today' : '' }}" title="{{ __(':date: :count tugas selesai', ['date' => $day['date'], 'count' => $day['count']]) }}">
                            <span class="ss-week-bar__value">{{ $day['count'] }}</span>
                            <span class="ss-week-bar__fill" data-grow="y" style="height: {{ max(2, $day['count'] / $maxDay * 78) }}px"></span>
                            <time>{{ $day['label'] }}</time>
                        </div>
                    @endforeach
                </div>
            </x-ui.card>
            <div class="ss-note-card"><x-ui.icon name="heart" /><h3>{{ __('Progress, not') }}<br>{{ __('perfection.') }}</h3><p>{{ __('Istirahat juga bagian dari proses.') }} <span aria-hidden="true">✦</span></p></div>
        </aside>
    </div>
</x-app-layout>
