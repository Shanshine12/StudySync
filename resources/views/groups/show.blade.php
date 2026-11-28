<x-app-layout>
    <x-slot name="header">
        <div>
            <div class="text-xs font-bold uppercase tracking-wider text-gray-500">{{ $group->course_name ?? 'Kelompok' }}</div>
            <h2 class="text-xl font-bold text-[#1F1F2E]">{{ $group->name }}</h2>
        </div>
    </x-slot>

    <div class="py-8">
        <div class="mx-auto max-w-4xl space-y-6 px-4 sm:px-6 lg:px-8">
            @if (session('status'))
                <div class="rounded-xl border-2 border-[#1F1F2E] bg-[#CBEBD6] px-4 py-3 text-sm font-semibold">
                    {{ session('status') }}
                </div>
            @endif

            <div class="rounded-2xl border-2 border-[#1F1F2E] bg-[#FFF0A6] p-5 shadow-[4px_4px_0_0_#1F1F2E]" x-data="{ copied: false }">
                <div class="text-xs font-bold uppercase tracking-wider">Kode undangan</div>
                <div class="mt-2 flex flex-wrap items-center gap-4">
                    <span class="font-mono text-3xl font-bold tracking-widest">{{ $group->invite_code }}</span>
                    <button type="button" class="inline-flex items-center rounded-xl border-2 border-[#1F1F2E] bg-[#FFE93A] px-4 py-2 text-sm font-bold text-[#1F1F2E] shadow-[3px_3px_0_0_#1F1F2E] hover:brightness-95"
                        @click="navigator.clipboard.writeText('{{ $group->invite_code }}'); copied = true; setTimeout(() => copied = false, 1500)">
                        <span x-text="copied ? 'Tersalin' : 'Salin kode'"></span>
                    </button>
                </div>
                <p class="mt-3 text-sm">Bagikan kode ini ke teman satu kelompok. Mereka memasukkannya di halaman Kelompok.</p>
            </div>

            <div class="rounded-2xl border-2 border-[#1F1F2E] bg-white p-5 shadow-[4px_4px_0_0_#1F1F2E]">
                <h3 class="text-lg font-bold">Anggota ({{ $group->members->count() }})</h3>
                <ul class="mt-3 divide-y divide-gray-200">
                    @foreach ($group->members as $member)
                        <li class="flex items-center justify-between py-3">
                            <div>
                                <div class="font-semibold">{{ $member->name }}</div>
                                <div class="text-xs text-gray-500">
                                    @if ($member->pivot->joined_at)
                                        Bergabung {{ \Illuminate\Support\Carbon::parse($member->pivot->joined_at)->format('d M Y') }}
                                    @endif
                                </div>
                            </div>
                            <span class="rounded-full border-2 border-[#1F1F2E] px-3 py-0.5 text-xs font-bold {{ $member->pivot->role === 'owner' ? 'bg-[#FFE93A]' : 'bg-white' }}">
                                {{ $member->pivot->role === 'owner' ? 'Ketua' : 'Anggota' }}
                            </span>
                        </li>
                    @endforeach
                </ul>
            </div>

            <a href="{{ route('groups.index') }}" class="inline-block text-sm font-semibold underline">Kembali ke daftar kelompok</a>
        </div>
    </div>
</x-app-layout>
