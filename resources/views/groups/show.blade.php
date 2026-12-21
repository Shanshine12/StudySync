<x-app-layout>
    @php
        $me = auth()->id();
        $myMember = $group->members->firstWhere('id', $me);
        $isOwner = (int) $group->owner_id === (int) $me || $myMember?->pivot->role === 'owner';
        $field = 'ss-input mt-1 block w-full';
        $statusOptions = ['todo' => 'To do', 'in_progress' => 'In progress', 'done' => __('Selesai')];
        $priorityOptions = ['low' => __('Rendah'), 'medium' => __('Sedang'), 'high' => __('Tinggi')];
    @endphp

    <x-slot name="header"><a class="ss-link text-xs mb-6" href="{{ route('groups.index') }}">{{ __('← Semua kelompok') }}</a><span class="ss-eyebrow">{{ $group->course_name ?: __('YOUR STUDY CIRCLE') }}</span><h1>{{ $group->name }}</h1><p>{{ __(':count orang, satu tujuan.', ['count' => $group->members->count()]) }} {{ __('Let\'s make it happen.') }}</p></x-slot>
      @if ($errors->any())
        <div class="ss-notice ss-tone-blush mb-6" role="alert">
            <ul>@foreach ($errors->all() as $error)<li>{{ $error }}</li>@endforeach</ul>
        </div>
    @endif

    <div class="ss-group-summary"><x-ui.card tone="lilac"><span class="ss-eyebrow">{{ __('LITTLE WINS, TOGETHER') }}</span><h2>{{ __('Every step counts.') }} <span aria-hidden="true">✦</span></h2><x-ui.progress :value="$group->tasks->where('status', 'done')->count()" :max="max(1, $group->tasks->count())" label="{{ __('Progres kelompok') }}" /><p class="ss-form-help mt-4">{{ __(':done dari :total tugas selesai.', ['done' => $group->tasks->where('status', 'done')->count(), 'total' => $group->tasks->count()]) }} {{ $group->tasks->isEmpty() ? __('Awal yang baik dimulai di sini.') : __('Sedikit demi sedikit, sampai tujuan.') }}</p></x-ui.card><x-ui.card tone="butter" x-data="copyCode({ idle: @js(__('Bagikan kode ini ke teman kelompokmu.')), copied: @js(__('Kode undangan berhasil disalin.')), failed: @js(__('Belum bisa menyalin otomatis. Pilih kode di atas, lalu salin secara manual.')) })"><span class="ss-eyebrow">{{ __('INVITE YOUR PEOPLE') }}</span><div class="ss-invite" x-ref="code">{{ $group->invite_code }}</div><x-ui.button variant="secondary" size="sm" @click="copy()"><x-ui.icon name="copy" /><span x-text="copied ? @js(__('Tersalin!')) : @js(__('Salin kode'))">{{ __('Salin kode') }}</span></x-ui.button><p class="ss-form-help mt-3" role="status" x-text="message">{{ __('Bagikan kode ini ke teman kelompokmu.') }}</p></x-ui.card></div>
    <div class="mb-6" style="display:flex;gap:10px;flex-wrap:wrap"><x-ui.button :href="route('groups.workload', $group)" variant="secondary" size="sm">{{ __('Lihat beban kerja') }}</x-ui.button><x-ui.button :href="route('groups.rescue', $group)" variant="secondary" size="sm">Rescue Mode</x-ui.button></div>
    <div class="ss-section-heading"><h2>The group game plan.</h2><x-ui.badge tone="cream">{{ $group->tasks->count() }} {{ __('tugas') }}</x-ui.badge></div>

    {{-- Form tugas kelompok baru (hanya ketua) --}}
    @if ($isOwner)
        <div class="mb-6" x-data="{ open: {{ $errors->any() ? 'true' : 'false' }} }">
            <x-secondary-button type="button" @click="open = !open" x-text="open ? @js(__('Tutup form')) : @js(__('+ Tugas kelompok'))">{{ __('+ Tugas kelompok') }}</x-secondary-button>
            <x-ui.card class="mt-4" x-cloak x-show="open">
                <form method="POST" action="{{ route('groups.tasks.store', $group) }}" class="grid gap-4 sm:grid-cols-2">
                    @csrf
                    <div class="sm:col-span-2">
                        <x-input-label for="title" value="{{ __('Judul tugas') }}" />
                        <x-text-input id="title" name="title" type="text" class="mt-1 block w-full" :value="old('title')" maxlength="255" required placeholder="{{ __('Contoh: Rancang ERD') }}" />
                    </div>
                    <div class="sm:col-span-2">
                        <x-input-label for="description" value="{{ __('Deskripsi (opsional)') }}" />
                        <textarea id="description" name="description" rows="3" class="{{ $field }}">{{ old('description') }}</textarea>
                    </div>
                    <div>
                        <x-input-label for="course_name" value="{{ __('Mata kuliah') }}" />
                        <x-text-input id="course_name" name="course_name" type="text" class="mt-1 block w-full" :value="old('course_name', $group->course_name)" maxlength="255" />
                    </div>
                    <div>
                        <x-input-label for="priority" value="{{ __('Prioritas') }}" />
                        <select id="priority" name="priority" class="{{ $field }}" required>
                            @foreach ($priorityOptions as $optValue => $optLabel)
                                <option value="{{ $optValue }}" @selected(old('priority', 'medium') === $optValue)>{{ $optLabel }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div>
                        <x-input-label for="assigned_to" value="{{ __('Ditugaskan ke') }}" />
                        <select id="assigned_to" name="assigned_to" class="{{ $field }}">
                            <option value="">{{ __('Belum ditugaskan') }}</option>
                            @foreach ($group->members as $member)
                                <option value="{{ $member->id }}" @selected((string) old('assigned_to') === (string) $member->id)>{{ $member->name }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div>
                        <x-input-label for="estimated_hours" value="{{ __('Estimasi (jam)') }}" />
                        <x-text-input id="estimated_hours" name="estimated_hours" type="number" step="0.5" min="0" max="999.99" class="mt-1 block w-full" :value="old('estimated_hours')" />
                    </div>
                    <div class="sm:col-span-2">
                        <x-input-label for="deadline" value="Deadline" />
                        <x-text-input id="deadline" name="deadline" type="datetime-local" class="mt-1 block w-full" :value="old('deadline')" />
                    </div>
                    <div class="sm:col-span-2">
                        <x-primary-button>{{ __('Simpan tugas') }}</x-primary-button>
                    </div>
                </form>
            </x-ui.card>
        </div>
    @endif

    <div class="ss-board-layout"><section class="ss-board" aria-label="{{ __('Papan tugas kelompok') }}">
        @foreach(['todo' => ['TO DO', 'butter'], 'in_progress' => ['IN PROGRESS', 'lilac'], 'done' => [__('SELESAI'), 'mint']] as $status => [$label, $tone])
            <div class="ss-board-column"><h3 class="ss-tone-{{ $tone }}">{{ $label }}<span>{{ $group->tasks->where('status', $status)->count() }}</span></h3><div class="ss-board-column-body">@forelse($group->tasks->where('status', $status) as $task)
                @php $canChangeStatus = $isOwner || (int) $task->assigned_to === (int) $me; @endphp
                <article class="ss-board-task">
                    <h4>{{ $task->title }}</h4>
                    <div class="ss-row"><x-ui.badge :tone="['high' => 'blush', 'medium' => 'butter', 'low' => 'mint'][$task->priority] ?? 'butter'">{{ ['high' => __('Tinggi'), 'medium' => __('Sedang'), 'low' => __('Rendah')][$task->priority] ?? $task->priority }}</x-ui.badge>@if($task->deadline)<time datetime="{{ $task->deadline->toIso8601String() }}">{{ $task->deadline->locale(app()->getLocale())->translatedFormat('d M') }}</time>@endif</div>
                    <div class="ss-board-assignee">@if($task->assignee)<x-ui.avatar :user="$task->assignee" tone="sky" /><span>{{ $task->assignee->name }}</span>@else<span>{{ __('Belum ditugaskan') }}</span>@endif</div>

                    @if ($canChangeStatus)
                        <form method="POST" action="{{ route('groups.tasks.status', [$group, $task]) }}" class="mt-3">
                            @csrf @method('PATCH')
                            <label class="sr-only" for="status-{{ $task->id }}">{{ __('Ubah status :title', ['title' => $task->title]) }}</label>
                            <select id="status-{{ $task->id }}" name="status" class="{{ $field }} text-sm" onchange="this.form.submit()">
                                @foreach ($statusOptions as $optValue => $optLabel)
                                    <option value="{{ $optValue }}" @selected($task->status === $optValue)>{{ $optLabel }}</option>
                                @endforeach
                            </select>
                        </form>
                    @endif

                    @if ($isOwner)
                        <form method="POST" action="{{ route('groups.tasks.assign', [$group, $task]) }}" class="mt-2">
                            @csrf @method('PATCH')
                            <label class="sr-only" for="assign-{{ $task->id }}">{{ __('Tugaskan :title ke', ['title' => $task->title]) }}</label>
                            <select id="assign-{{ $task->id }}" name="assigned_to" class="{{ $field }} text-sm" onchange="this.form.submit()">
                                <option value="">{{ __('Belum ditugaskan') }}</option>
                                @foreach ($group->members as $member)
                                    <option value="{{ $member->id }}" @selected((int) $task->assigned_to === (int) $member->id)>{{ $member->name }}</option>
                                @endforeach
                            </select>
                        </form>
                        <form method="POST" action="{{ route('groups.tasks.destroy', [$group, $task]) }}" class="mt-2" data-confirm="{{ __('Hapus tugas ini?') }}">
                            @csrf @method('DELETE')
                            <x-danger-button>{{ __('Hapus') }}</x-danger-button>
                        </form>
                    @endif

                    <details class="mt-3">
                        <summary class="cursor-pointer font-mono text-xs font-bold uppercase">{{ __('Komentar') }} ({{ $task->comments->count() }})</summary>
                        <ul class="mt-2 space-y-2">
                            @forelse ($task->comments as $comment)
                                <li class="rounded-xl border-2 border-ink bg-white px-3 py-2 text-sm">
                                    <strong>{{ $comment->user?->name ?? __('Anggota') }}</strong>
                                    <span class="ss-form-help">· {{ $comment->created_at->locale(app()->getLocale())->diffForHumans() }}</span>
                                    <p class="mt-1">{{ $comment->body }}</p>
                                </li>
                            @empty
                                <li class="ss-form-help">{{ __('Belum ada komentar.') }}</li>
                            @endforelse
                        </ul>
                        <form method="POST" action="{{ route('groups.tasks.comments.store', [$group, $task]) }}" class="mt-2">
                            @csrf
                            <label class="sr-only" for="comment-{{ $task->id }}">{{ __('Komentar untuk :title', ['title' => $task->title]) }}</label>
                            <textarea id="comment-{{ $task->id }}" name="body" rows="2" maxlength="2000" required class="{{ $field }} text-sm" placeholder="{{ __('Tulis komentar...') }}"></textarea>
                            <x-primary-button class="mt-2">{{ __('Kirim') }}</x-primary-button>
                        </form>
                    </details>
                </article>
            @empty<p class="ss-form-help py-5 text-center">{{ $status === 'done' ? __('Little wins akan muncul di sini.') : __('Belum ada tugas.') }}</p>@endforelse</div></div>
        @endforeach
    </section><aside>
        <x-ui.card><h3 class="mb-6">{{ __('Meet your circle.') }}</h3><ul class="ss-member-list">@foreach($group->members as $member)<li><x-ui.avatar :user="$member" :tone="['lilac','peach','mint','sky'][$loop->index % 4]" /><div class="ss-member-info"><strong>{{ $member->name }}</strong><small>{{ $group->tasks->where('assigned_to', $member->id)->where('status', 'done')->count() }} {{ __('tugas selesai') }}</small></div><x-ui.badge :tone="$member->pivot->role === 'owner' ? 'yellow' : 'cream'">{{ $member->pivot->role === 'owner' ? __('Ketua') : __('Anggota') }}</x-ui.badge></li>@endforeach</ul></x-ui.card>

        <x-ui.card class="mt-6">
            <h3 class="mb-6">{{ __('Riwayat aktivitas.') }}</h3>
            <ul class="space-y-3 text-sm">
                @forelse ($group->activityLogs->take(10) as $log)
                    <li><p>{{ $log->localized_description }}</p><small class="ss-form-help">{{ $log->created_at->locale(app()->getLocale())->diffForHumans() }}</small></li>
                @empty
                    <li class="ss-form-help">{{ __('Belum ada aktivitas.') }}</li>
                @endforelse
            </ul>
        </x-ui.card>
    </aside></div>
</x-app-layout>