<x-app-layout>
    <x-slot name="header"><div class="ss-between"><div><span class="ss-eyebrow">{{ __('BETTER WHEN WE\'RE TOGETHER') }}</span><h1>{{ __('Your study circle.') }}</h1><p>{{ __('Tempat ide bertemu dan tugas diselesaikan bersama.') }}</p></div><x-ui.button :href="route('groups.create')"><x-ui.icon name="plus" />{{ __('Buat kelompok') }}</x-ui.button></div></x-slot>
    <div class="ss-groups-grid">
        @foreach($groups as $group)
            <a href="{{ route('groups.show', $group) }}" class="ss-group-card ss-card ss-tone-{{ ['lilac','mint','peach','sky'][$loop->index % 4] }}">
                <div class="ss-card__body"><div class="ss-between"><span class="ss-micro">{{ __('STUDY CIRCLE') }} / {{ str_pad($loop->iteration, 2, '0', STR_PAD_LEFT) }}</span><x-ui.badge tone="cream">{{ $group->pivot->role === 'owner' ? __('Ketua') : __('Anggota') }}</x-ui.badge></div><h2>{{ $group->name }}</h2><p>{{ $group->course_name ?: __('Belajar bareng, tumbuh bareng.') }}</p>
                    <x-ui.progress :value="$group->completed_tasks_count" :max="max(1, $group->tasks_count)" :label="__(':done dari :total tugas selesai', ['done' => $group->completed_tasks_count, 'total' => $group->tasks_count])" tone="ink" />
                    <div class="ss-group-card-bottom"><div class="ss-row"><div class="ss-avatar-stack">@foreach($group->members->take(3) as $member)<x-ui.avatar :name="$member->name" :tone="['butter','sky','blush'][$loop->index]" />@endforeach</div><span>{{ $group->members_count }} {{ __('anggota') }}</span></div><x-ui.icon name="arrow-up" /></div>
                </div>
            </a>
        @endforeach
    </div>
    @if($groups->isEmpty())<x-ui.card><x-ui.empty-state title="{{ __('Your people are out there.') }}" icon="users">{{ __('Kamu belum punya kelompok. Buat kelompok pertama atau gabung dengan kode undangan dari temanmu.') }}</x-ui.empty-state></x-ui.card>@endif
    <section class="ss-join-panel" id="gabung"><div><span class="ss-eyebrow">{{ __('GOT AN INVITE?') }}</span><h2>{{ __('You\'re invited.') }}</h2><p>{{ __('Punya kode dari teman? Masukkan di sini dan langsung gabung ke study circle-mu.') }}</p></div><form method="POST" action="{{ route('groups.join') }}" class="ss-join-form">@csrf<div><x-input-label for="invite_code" value="{{ __('Kode undangan') }}" class="sr-only" /><x-text-input id="invite_code" name="invite_code" class="uppercase font-mono" placeholder="SYNC-XXXX" :value="old('invite_code')" required maxlength="9" autocomplete="off" /><x-input-error class="mt-2" :messages="$errors->get('invite_code')" /></div><x-ui.button type="submit" variant="dark">{{ __('Gabung') }} <x-ui.icon name="arrow" /></x-ui.button></form></section>
</x-app-layout>
