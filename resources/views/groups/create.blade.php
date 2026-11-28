<x-app-layout>
    <x-slot name="header">
        <h2 class="text-xl font-bold text-[#1F1F2E]">Buat kelompok</h2>
    </x-slot>

    <div class="py-8">
        <div class="mx-auto max-w-xl px-4 sm:px-6 lg:px-8">
            <form method="POST" action="{{ route('groups.store') }}" class="rounded-2xl border-2 border-[#1F1F2E] bg-white p-5 shadow-[4px_4px_0_0_#1F1F2E] space-y-5">
                @csrf

                <div>
                    <x-input-label for="name" value="Nama kelompok" />
                    <x-text-input id="name" name="name" class="mt-1 block w-full" :value="old('name')" required autofocus />
                    <x-input-error class="mt-2" :messages="$errors->get('name')" />
                </div>

                <div>
                    <x-input-label for="course_name" value="Mata kuliah (opsional)" />
                    <x-text-input id="course_name" name="course_name" class="mt-1 block w-full" :value="old('course_name')" />
                    <x-input-error class="mt-2" :messages="$errors->get('course_name')" />
                </div>

                <div class="flex justify-end gap-3">
                    <a href="{{ route('groups.index') }}" class="rounded-xl border-2 border-[#1F1F2E] bg-white px-4 py-2 text-sm font-bold">Batal</a>
                    <button type="submit" class="inline-flex items-center rounded-xl border-2 border-[#1F1F2E] bg-[#FFE93A] px-4 py-2 text-sm font-bold text-[#1F1F2E] shadow-[3px_3px_0_0_#1F1F2E] hover:brightness-95">Buat kelompok</button>
                </div>
            </form>
        </div>
    </div>
</x-app-layout>
