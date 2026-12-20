<x-app-layout>
    @php
        $card = 'rounded-2xl border-2 border-ink shadow-[4px_4px_0_0_#1F1F2E]';
        $caption = 'font-mono text-xs font-bold uppercase tracking-wider';
        $pill = 'block truncate rounded-full border-2 border-ink px-2 font-mono text-[11px] font-bold';
        $priorityBg = ['high' => 'bg-blush text-red-800', 'medium' => 'bg-butter', 'low' => 'bg-mint'];
        $btn = 'rounded-xl border-2 border-ink bg-white px-3 py-1 font-bold shadow-[3px_3px_0_0_#1F1F2E] hover:bg-butter';
    @endphp

    <div class="min-h-screen bg-cream py-8">
        <div class="mx-auto max-w-6xl px-4 sm:px-6 lg:px-8">
            <div class="flex items-end justify-between gap-4">
                <div>
                    <div class="{{ $caption }} text-gray-600">{{ __('Deadline dan kegiatan di luar tugas') }}</div>
                    <h2 class="text-3xl font-bold text-ink">{{ $label }}</h2>
                </div>
                
                <div class="flex gap-2">
                    <a href="{{ route('activities.index') }}" class="{{ $btn }} font-mono text-xs leading-6">{{ __('Kegiatan luar') }}</a>
                    <a href="{{ route('calendar', ['month' => $prev]) }}" class="{{ $btn }}" aria-label="{{ __('Bulan sebelumnya') }}">&lsaquo;</a>
                    <a href="{{ route('calendar') }}" class="{{ $btn }} font-mono text-xs leading-6">{{ __('Hari ini') }}</a>
                    <a href="{{ route('calendar', ['month' => $next]) }}" class="{{ $btn }}" aria-label="{{ __('Bulan berikutnya') }}">&rsaquo;</a>
                </div>
            </div>

            <div class="mt-6 grid gap-6 lg:grid-cols-4">
                {{-- Kalender --}}
                <div class="{{ $card }} overflow-x-auto bg-white p-4 lg:col-span-3">
                    <div class="grid min-w-[560px] grid-cols-7">
                        @foreach ([__('Sen'), __('Sel'), __('Rab'), __('Kam'), __('Jum'), __('Sab'), __('Min')] as $d)
                            <div class="px-2 pb-2 font-mono text-xs font-bold text-gray-600">{{ $d }}</div>
                        @endforeach
                        @foreach ($weeks as $week)
                            @foreach ($week as $day)
                                <div class="min-h-24 space-y-1 border border-dashed border-gray-300 p-1.5
                                    {{ $day['clash'] ? '!border-2 !border-solid !border-red-500 bg-blush/40' : '' }}
                                    {{ $day['isToday'] ? 'ss-today-cell' : '' }}">
                                    <div class="text-sm font-bold {{ $day['inMonth'] ? '' : 'text-gray-400' }}">@if ($day['isToday'])<span class="ss-today-dot" aria-label="{{ __('Hari ini') }}">{{ $day['date']->day }}</span>@else{{ $day['date']->day }}@endif</div>
                                    @foreach ($day['tasks'] as $task)
                                        <span class="{{ $pill }} {{ $task->status === 'done' ? 'bg-gray-100 text-gray-500 line-through' : ($priorityBg[$task->priority] ?? 'bg-white') }}"
                                              title="{{ $task->title }} &middot; {{ $task->deadline->format('H:i') }}">{{ $task->title }}</span>
                                    @endforeach
                                    @foreach ($day['activities'] as $activity)
                                        <span class="{{ $pill }} bg-sky text-sky-900" title="{{ $activity->title }} &middot; {{ (float) $activity->hours_per_day }} {{ __('jam') }}">{{ $activity->title }}</span>
                                    @endforeach
                                    @if ($day['clash'])
                                        <span class="{{ $pill }} bg-blush text-red-800">{{ __('Bentrok') }}</span>
                                    @endif
                                </div>
                            @endforeach
                        @endforeach
                    </div>
                </div>

                <div class="space-y-6">
                    @if ($clash)
                        <div class="{{ $card }} bg-blush p-5">
                            <div class="{{ $caption }} text-red-800">{{ __('Bentrok terdeteksi') }}</div>
                            <h3 class="mt-2 text-lg font-bold">
                                {{ $clash['date']->locale(app()->getLocale())->translatedFormat('j M') }}:
                                {{ $clash['tasks']->pluck('title')->join(', ') }} {{ __('dan') }} {{ $clash['activities']->pluck('title')->join(', ') }}
                            </h3>
                           <p class="mt-2 text-sm">
                                {{ __('Dalam 3 hari sejak tanggal itu kamu punya :tasks jam tugas dan :acts jam kegiatan lain, melebihi kapasitas :cap jam.', ['tasks' => $clash['taskHours'], 'acts' => $clash['activityHours'], 'cap' => $clash['capacity']]) }}
                                {{ __('Saran: geser deadline internal tugasnya lebih awal, atau minta anggota lain mengambil satu tugas.') }}
                            </p>
                        </div>
                    @endif

                    <div class="{{ $card }} bg-white p-5">
                        <div class="{{ $caption }} text-gray-600">{{ __('Keterangan') }}</div>
                        <div class="mt-3 space-y-2">
                            <span class="{{ $pill }} bg-blush text-red-800">{{ __('Prioritas tinggi') }}</span>
                            <span class="{{ $pill }} bg-butter">{{ __('Prioritas sedang') }}</span>
                            <span class="{{ $pill }} bg-mint">{{ __('Prioritas rendah') }}</span>
                            <span class="{{ $pill }} bg-sky text-sky-900">{{ __('Kegiatan lain') }}</span>
                            <span class="{{ $pill }} bg-gray-100 text-gray-500 line-through">{{ __('Selesai') }}</span>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
