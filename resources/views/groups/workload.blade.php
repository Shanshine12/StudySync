<x-app-layout>
    <x-slot name="header"><a class="ss-link text-xs mb-6" href="{{ route('groups.show', $group) }}">← {{ $group->name }}</a><span class="ss-eyebrow">{{ __('KEEP IT BALANCED') }}</span><h1>{{ __('Beban kerja.') }}</h1><p>{{ __('Perkiraan 7 hari ke depan: jam tugas aktif + kegiatan lain, dibanding kapasitas mingguan.') }}</p></x-slot>

    @php
        $tones = ['aman' => 'mint', 'waspada' => 'yellow', 'overload' => 'blush'];
        $labels = ['aman' => __('Aman'), 'waspada' => __('Waspada'), 'overload' => __('Overload')];
    @endphp

    <x-ui.card>
        @foreach ($members as $m)
            <div class="mb-6">
                <div style="display:flex;justify-content:space-between;gap:12px;margin-bottom:8px">
                    <strong>{{ $m['name'] }}</strong>
                    <span class="ss-micro">{{ $m['percent'] }}% · {{ $labels[$m['zone']] }}</span>
                </div>
                <x-ui.progress :value="min($m['percent'], 100)" :max="100" :label="$m['name']" :tone="$tones[$m['zone']]" :show-value="false" />
                <p class="ss-form-help mt-2">{{ __(':tasks jam tugas + :acts jam kegiatan lain, dari kapasitas :cap jam/minggu.', ['tasks' => round($m['task_hours'], 1), 'acts' => round($m['activity_hours'], 1), 'cap' => $m['capacity']]) }}</p>
            </div>
        @endforeach
    </x-ui.card>

    @if ($lightest && count($members) > 1)
        <p class="ss-form-help mt-4">{!! __('Anggota dengan beban paling ringan minggu ini: :name.', ['name' => '<strong>'.e($lightest).'</strong>']) !!}</p>
    @endif
</x-app-layout>