@php
    $field = 'ss-input mt-1 block w-full';
    $current = $task ?? null;
    $priorityOptions = ['low' => __('Rendah'), 'medium' => __('Sedang'), 'high' => __('Tinggi')];
    $statusOptions = ['todo' => 'To do', 'in_progress' => 'In progress', 'done' => __('Selesai')];
@endphp

<form method="POST" action="{{ $action }}" class="grid gap-4 sm:grid-cols-2">
    @csrf
    @if ($current) @method('PUT') @endif

    <div class="sm:col-span-2">
        <x-input-label for="title" value="{{ __('Judul tugas') }}" />
        <x-text-input id="title" name="title" type="text" class="mt-1 block w-full" :value="old('title', $current?->title)" maxlength="255" required placeholder="{{ __('Contoh: Laporan Basis Data') }}" />
        <x-input-error :messages="$errors->get('title')" class="mt-2" />
    </div>

    <div class="sm:col-span-2">
        <x-input-label for="description" value="{{ __('Deskripsi (opsional)') }}" />
        <textarea id="description" name="description" rows="3" class="{{ $field }}">{{ old('description', $current?->description) }}</textarea>
        <x-input-error :messages="$errors->get('description')" class="mt-2" />
    </div>

    <div>
        <x-input-label for="course_name" value="{{ __('Mata kuliah') }}" />
        <x-text-input id="course_name" name="course_name" type="text" list="course-options" class="mt-1 block w-full" :value="old('course_name', $current?->course_name)" maxlength="255" />
        <datalist id="course-options">@foreach ($courses as $course)<option value="{{ $course }}">@endforeach</datalist>
        <x-input-error :messages="$errors->get('course_name')" class="mt-2" />
    </div>

    <div>
        <x-input-label for="deadline" value="Deadline" />
        <x-text-input id="deadline" name="deadline" type="datetime-local" class="mt-1 block w-full" :value="old('deadline', $current?->deadline?->format('Y-m-d\TH:i'))" />
        <x-input-error :messages="$errors->get('deadline')" class="mt-2" />
    </div>

    <div>
        <x-input-label for="priority" value="{{ __('Prioritas') }}" />
        <select id="priority" name="priority" class="{{ $field }}" required>
            @foreach ($priorityOptions as $value => $label)
                <option value="{{ $value }}" @selected(old('priority', $current?->priority ?? 'medium') === $value)>{{ $label }}</option>
            @endforeach
        </select>
        <x-input-error :messages="$errors->get('priority')" class="mt-2" />
    </div>

    <div>
        <x-input-label for="status" value="Status" />
        <select id="status" name="status" class="{{ $field }}">
            @foreach ($statusOptions as $value => $label)
                <option value="{{ $value }}" @selected(old('status', $current?->status ?? 'todo') === $value)>{{ $label }}</option>
            @endforeach
        </select>
        <x-input-error :messages="$errors->get('status')" class="mt-2" />
    </div>

    <div>
        <x-input-label for="estimated_hours" value="{{ __('Estimasi (jam)') }}" />
        <x-text-input id="estimated_hours" name="estimated_hours" type="number" step="0.5" min="0" max="999.99" class="mt-1 block w-full" :value="old('estimated_hours', $current?->estimated_hours)" />
        <x-input-error :messages="$errors->get('estimated_hours')" class="mt-2" />
    </div>

    <div class="flex gap-3 sm:col-span-2">
        <x-primary-button>{{ $submit }}</x-primary-button>
        <x-ui.button :href="route('dashboard')" variant="secondary">{{ __('Batal') }}</x-ui.button>
    </div>
</form>