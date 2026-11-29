<x-app-layout>
    @php
        $card = 'rounded-2xl border-2 border-ink bg-white shadow-[4px_4px_0_0_#1F1F2E]';
        $label = 'font-mono text-xs font-bold uppercase tracking-wider text-gray-600';
        $priorityBg = ['high' => 'bg-blush', 'medium' => 'bg-butter', 'low' => 'bg-mint'];
        $courseBg = ['bg-mint', 'bg-butter', 'bg-peach', 'bg-sky'];
        $focus = $upcoming->first();
        $due = function ($task) {
            $d = $task->deadline;
            return match (true) {
                $d->isPast() => 'Terlambat',
                $d->isToday() => 'Hari ini',
                $d->isTomorrow() => 'Besok',
                default => $d->locale('id')->translatedFormat('j M'),
            };
        };
        $maxWeekly = max(1, $weekly->max());
    @endphp

    <div class="min-h-screen bg-cream py-8">
        <div class="mx-auto max-w-6xl space-y-6 px-4 sm:px-6 lg:px-8">

            {{-- Sapaan --}}
            <div class="{{ $card }} flex flex-col gap-4 !bg-sky p-6 sm:flex-row sm:items-center sm:justify-between">
                <div>
                    <h2 class="text-3xl font-bold text-ink">Hey, {{ Auth::user()->name }}!</h2>
                    <p class="mt-1 font-medium">
                        {{ now()->locale('id')->translatedFormat('l, j M Y') }}.
                        {{ $week['open'] > 0 ? "Ada {$week['open']} deadline dalam 7 hari ke depan." : 'Tidak ada deadline dalam 7 hari ke depan.' }}
                    </p>
                </div>
                @if ($focus)
                    <p class="max-w-xs rounded-2xl border-2 border-ink bg-white px-4 py-3 text-sm font-medium">
                        Kerjakan {{ $focus->title }} 30 menit dulu yuk, sisanya jadi lebih ringan!
                    </p>
                @endif
            </div>

            {{-- Ringkasan minggu ini --}}
            <div class="{{ $card }} grid gap-6 p-6 md:grid-cols-3 md:divide-x-2 md:divide-dashed md:divide-ink">
                <div>
                    <div class="{{ $label }}">Tugas minggu ini</div>
                    <div class="mt-2 text-6xl font-bold">{{ $week['done'] }}/{{ $week['total'] }}</div>
                    <div class="{{ $label }} mt-1">Tugas selesai</div>
                    <div class="mt-4 h-4 overflow-hidden rounded-full border-2 border-ink bg-white"
                         role="img" aria-label="{{ $week['done'] }} dari {{ $week['total'] }} tugas minggu ini selesai">
                        <div class="h-full bg-brand" style="width: {{ $week['total'] ? round($week['done'] / $week['total'] * 100) : 0 }}%"></div>
                    </div>
                    <div class="mt-3 flex gap-2 font-mono text-xs font-bold">
                        <span class="rounded-full border-2 border-ink bg-mint px-2">{{ $week['allDone'] }} selesai</span>
                        <span class="rounded-full border-2 border-ink bg-blush px-2">{{ $week['open'] }} deadline</span>
                    </div>
                </div>

                <div class="md:pl-6">
                    <div class="{{ $label }}">Deadline terdekat</div>
                    <ul class="mt-2 divide-y divide-dashed divide-gray-400">
                        @forelse ($upcoming as $task)
                            <li class="flex items-center justify-between gap-2 py-2">
                                <div class="min-w-0">
                                    <div class="truncate font-semibold">{{ $task->title }}</div>
                                    <div class="font-mono text-xs text-gray-600">
                                        {{ $task->group ? 'Kelompok' : collect([$task->course_name, 'pribadi'])->filter()->join(', ') }}
                                    </div>
                                </div>
                                <span class="shrink-0 rounded-full border-2 border-ink px-2 font-mono text-xs font-bold {{ $priorityBg[$task->priority] ?? 'bg-white' }}">{{ $due($task) }}</span>
                            </li>
                        @empty
                            <li class="py-2 text-sm text-gray-600">Tidak ada deadline. Santai dulu!</li>
                        @endforelse
                    </ul>
                </div>

                <div class="md:pl-6">
                    <div class="{{ $label }}">Fokus hari ini</div>
                    @if ($focus)
                        <div class="mt-2 text-2xl font-bold">{{ $focus->title }}</div>
                        <p class="mt-1 text-sm text-gray-700">
                            Deadline {{ Str::lower($due($focus)) }} pukul {{ $focus->deadline->format('H.i') }}.
                            Status: {{ ['todo' => 'belum mulai', 'in_progress' => 'sedang dikerjakan'][$focus->status] ?? $focus->status }}.
                        </p>
                        <a href="{{ route('calendar') }}" class="mt-4 inline-block rounded-xl border-2 border-ink bg-brand px-4 py-2 font-mono text-xs font-bold uppercase shadow-[3px_3px_0_0_#1F1F2E] hover:translate-y-px">Lihat kalender</a>
                    @else
                        <p class="mt-2 text-sm text-gray-600">Semua tugas beres. Mantap!</p>
                    @endif
                </div>
            </div>

            {{-- Progres per mata kuliah + grafik mingguan --}}
            <div class="{{ $card }} grid gap-6 p-6 lg:grid-cols-2 lg:divide-x-2 lg:divide-dashed lg:divide-ink">
                <div>
                    <div class="{{ $label }}">Progres per mata kuliah</div>
                    <div class="mt-3 grid gap-4 sm:grid-cols-2">
                        @forelse ($courses as $name => $c)
                            <div class="rounded-2xl border-2 border-ink p-4 shadow-[3px_3px_0_0_#1F1F2E] {{ $courseBg[$loop->index % 4] }}">
                                <div class="font-bold">{{ $name }}</div>
                                <div class="{{ $label }} mt-1 !text-ink">{{ $c['active'] }} tugas aktif</div>
                                <div class="mt-3 h-3 overflow-hidden rounded-full border-2 border-ink bg-white"
                                     role="img" aria-label="{{ $c['progress'] }}% selesai">
                                    <div class="h-full bg-ink" style="width: {{ $c['progress'] }}%"></div>
                                </div>
                            </div>
                        @empty
                            <p class="text-sm text-gray-600">Belum ada tugas.</p>
                        @endforelse
                    </div>
                </div>

                <div class="lg:pl-6">
                    <div class="{{ $label }}">Tugas selesai per minggu</div>
                    <div class="mt-3 flex h-44 items-end gap-4 border-b-2 border-ink">
                        @foreach ($weekly as $weekLabel => $count)
                            <div class="flex flex-1 flex-col items-center justify-end gap-1 self-stretch">
                                <span class="font-mono text-xs font-bold">{{ $count }}</span>
                                <div class="w-full max-w-12 rounded-t-lg border-2 border-b-0 border-ink bg-brand"
                                     style="height: {{ max(4, round($count / $maxWeekly * 100)) }}%"
                                     title="{{ $count }} tugas selesai minggu {{ $weekLabel }}"></div>
                            </div>
                        @endforeach
                    </div>
                    <div class="mt-1 flex gap-4">
                        @foreach ($weekly as $weekLabel => $count)
                            <span class="flex-1 text-center font-mono text-xs">{{ $weekLabel }}</span>
                        @endforeach
                    </div>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
