<x-app-layout>
    <x-slot name="header"><a class="ss-link text-xs mb-6" href="{{ route('groups.show', $group) }}">← {{ $group->name }}</a><span class="ss-eyebrow">{{ __('WHEN LIFE HAPPENS') }}</span><h1>Rescue Mode.</h1><p>{{ __('Tandai anggota yang berhalangan, lalu sistem mengusulkan siapa yang paling longgar untuk mengambil alih tugasnya. Tidak ada yang dipindahkan tanpa persetujuan ketua.') }}</p></x-slot>

    @php
        $field = 'ss-input mt-1 block w-full';
        $priorityLabels = ['high' => __('Prioritas tinggi'), 'medium' => __('Prioritas sedang'), 'low' => __('Prioritas rendah')];
        $formMembers = $isOwner ? $members : $members->where('id', auth()->id());
    @endphp

    @if ($errors->any())
        <x-input-error class="mb-4" :messages="$errors->all()" />
    @endif

    <x-ui.card class="mb-6">
        <h3 class="mb-4">{{ __('Tandai berhalangan') }}</h3>
        <form method="POST" action="{{ route('groups.unavailabilities.store', $group) }}" class="grid gap-4 sm:grid-cols-3">
            @csrf
            <div>
                <x-input-label for="user_id" :value="__('Siapa yang berhalangan?')" />
                <select id="user_id" name="user_id" class="{{ $field }}" required>
                    @foreach ($formMembers as $m)
                        <option value="{{ $m->id }}" @selected((int) old('user_id', auth()->id()) === $m->id)>{{ $m->name }}</option>
                    @endforeach
                </select>
            </div>
            <div>
                <x-input-label for="start_date" :value="__('Tanggal mulai')" />
                <x-text-input id="start_date" name="start_date" type="date" class="mt-1 block w-full" :value="old('start_date', today()->toDateString())" required />
            </div>
            <div>
                <x-input-label for="end_date" :value="__('Tanggal selesai')" />
                <x-text-input id="end_date" name="end_date" type="date" class="mt-1 block w-full" :value="old('end_date')" required />
            </div>
            <div class="sm:col-span-3"><x-ui.button type="submit">{{ __('Tandai berhalangan') }}</x-ui.button></div>
        </form>
    </x-ui.card>

    @forelse ($absences as $absence)
        <x-ui.card class="mb-6">
            <div style="display:flex;justify-content:space-between;gap:12px;align-items:center">
                <div>
                    <strong>{{ $absence->user->name }}</strong>
                    <p class="ss-form-help">{{ $absence->start_date->locale(app()->getLocale())->translatedFormat('j M Y') }} – {{ $absence->end_date->locale(app()->getLocale())->translatedFormat('j M Y') }}</p>
                </div>
                @if ($isOwner || (int) $absence->user_id === auth()->id())
                    <form method="POST" action="{{ route('groups.unavailabilities.destroy', [$group, $absence]) }}" data-confirm="{{ __('Hapus penandaan berhalangan ini?') }}">
                        @csrf
                        @method('DELETE')
                        <x-ui.button type="submit" variant="secondary" size="sm">{{ __('Hapus') }}</x-ui.button>
                    </form>
                @endif
            </div>

            @if ($isOwner)
                <h4 class="mt-4 mb-2">{{ __('Usulan pembagian ulang') }}</h4>
                @forelse ($plans[$absence->id] as $row)
                    <form method="POST" action="{{ route('groups.unavailabilities.accept', [$group, $absence]) }}" style="display:flex;flex-wrap:wrap;gap:12px;align-items:center;justify-content:space-between;padding:12px 0;border-bottom:1px dashed #ccc">
                        @csrf
                        <input type="hidden" name="task_id" value="{{ $row['task']->id }}">
                        <div style="min-width:220px">
                            <strong>{{ $row['task']->title }}</strong>
                            <p class="ss-form-help">{{ $priorityLabels[$row['task']->priority] ?? '' }} · {{ $row['task']->deadline->locale(app()->getLocale())->translatedFormat('j M, H:i') }} · {{ round((float) $row['task']->estimated_hours, 1) }} {{ __('jam') }}</p>
                            <p class="ss-form-help">
                                @if ($row['to'])
                                    {{ __('Usulan: :name (beban :before% → :after%)', ['name' => $row['to']->name, 'before' => $row['before'], 'after' => $row['after']]) }}
                                @else
                                    {{ __('Belum ada anggota yang cukup longgar (beban akan melebihi 85%). Pilih anggota secara manual.') }}
                                @endif
                            </p>
                        </div>
                        <div style="display:flex;flex-wrap:wrap;gap:8px;align-items:center">
                            <select name="to_user_id" class="ss-input" style="width:auto;min-width:10rem;margin-top:0" aria-label="{{ __('Pindahkan ke') }}" required>
                                @unless ($row['to'])<option value="">{{ __('Pilih anggota') }}</option>@endunless
                                @foreach ($members->where('id', '!=', $absence->user_id) as $m)
                                    <option value="{{ $m->id }}" @selected($row['to']?->id === $m->id)>{{ $m->name }}</option>
                                @endforeach
                            </select>
                            <span style="flex-shrink:0;white-space:nowrap">
                                <x-ui.button type="submit" size="sm">{{ __('Terima') }}</x-ui.button>
                            </span>
                        </div>
                    </form>
                @empty
                    <p class="ss-form-help">{{ __('Tidak ada tugas aktif yang jatuh tempo pada rentang ini.') }}</p>
                @endforelse
            @else
                <p class="ss-form-help mt-3">{{ __('Usulan pembagian ulang hanya tampil untuk ketua.') }}</p>
            @endif
        </x-ui.card>
    @empty
        <x-ui.empty-state title="{{ __('Belum ada anggota yang ditandai berhalangan.') }}" icon="users">{{ __('Semua anggota tersedia. Tandai anggota di atas kalau ada yang berhalangan.') }}</x-ui.empty-state>
    @endforelse
</x-app-layout>
