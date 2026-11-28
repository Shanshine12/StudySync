<x-app-layout>
    <x-slot name="header">
        <div class="flex items-center justify-between">
            <h2 class="text-xl font-bold text-[#1F1F2E]">Kelompok</h2>
            <a href="{{ route('groups.create') }}" class="inline-flex items-center rounded-xl border-2 border-[#1F1F2E] bg-[#FFE93A] px-4 py-2 text-sm font-bold text-[#1F1F2E] shadow-[3px_3px_0_0_#1F1F2E] hover:brightness-95">+ Buat kelompok</a>
        </div>
    </x-slot>

    <div class="py-8">
        <div class="mx-auto max-w-5xl space-y-6 px-4 sm:px-6 lg:px-8">
            @if (session('status'))
                <div class="rounded-xl border-2 border-[#1F1F2E] bg-[#CBEBD6] px-4 py-3 text-sm font-semibold">
                    {{ session('status') }}
                </div>
            @endif

            <div class="grid gap-5 sm:grid-cols-2">
                @forelse ($groups as $group)
                    <a href="{{ route('groups.show', $group) }}" class="rounded-2xl border-2 border-[#1F1F2E] bg-white p-5 shadow-[4px_4px_0_0_#1F1F2E] block transition hover:-translate-y-0.5">
                        <div class="text-lg font-bold">{{ $group->name }}</div>
                        <div class="mt-1 text-sm text-gray-600">{{ $group->course_name ?? 'Tanpa mata kuliah' }}</div>
                        <div class="mt-4 flex items-center justify-between text-sm">
                            <span class="font-semibold">{{ $group->members_count }} anggota</span>
                            <span class="rounded-full border-2 border-[#1F1F2E] bg-[#FFF0A6] px-3 py-0.5 text-xs font-bold">
                                {{ $group->pivot->role === 'owner' ? 'Ketua' : 'Anggota' }}
                            </span>
                        </div>
                    </a>
                @empty
                    <div class="rounded-2xl border-2 border-[#1F1F2E] bg-white p-5 shadow-[4px_4px_0_0_#1F1F2E] sm:col-span-2 text-sm text-gray-600">
                        Kamu belum bergabung ke kelompok mana pun. Buat kelompok baru atau gabung dengan kode undangan di bawah.
                    </div>
                @endforelse
            </div>

            <div class="rounded-2xl border-2 border-[#1F1F2E] bg-white p-5 shadow-[4px_4px_0_0_#1F1F2E]">
                <h3 class="text-lg font-bold">Gabung dengan kode undangan</h3>
                <p class="mt-1 text-sm text-gray-600">Minta kode dari ketua kelompok, lalu masukkan di sini.</p>

                <form method="POST" action="{{ route('groups.join') }}" class="mt-4 flex max-w-lg gap-3">
                    @csrf
                    <div class="flex-1">
                        <x-text-input name="invite_code" class="block w-full uppercase" placeholder="Contoh: SYNC-4K7P"
                            :value="old('invite_code')" aria-label="Kode undangan" required />
                        <x-input-error class="mt-2" :messages="$errors->get('invite_code')" />
                    </div>
                    <button type="submit" class="inline-flex items-center rounded-xl border-2 border-[#1F1F2E] bg-[#FFE93A] px-4 py-2 text-sm font-bold text-[#1F1F2E] shadow-[3px_3px_0_0_#1F1F2E] hover:brightness-95 h-fit">Gabung</button>
                </form>
            </div>
        </div>
    </div>
</x-app-layout>
