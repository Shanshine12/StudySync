@php
    $locale = app()->getLocale();
    $size = auth()->user()?->font_size ?? session('font_size', 'normal');
@endphp
<form method="POST" action="{{ route('preferences.update') }}" class="ss-row" aria-label="{{ __('Preferensi tampilan') }}">
    @csrf
    <div class="ss-row" role="group" aria-label="{{ __('Bahasa') }}">
        @foreach (['id' => 'ID', 'en' => 'EN'] as $code => $label)
            <button type="submit" name="locale" value="{{ $code }}" lang="{{ $code }}" aria-pressed="{{ $locale === $code ? 'true' : 'false' }}" @class(['ss-chip', 'is-active' => $locale === $code])>{{ $label }}</button>
        @endforeach
    </div>
</form>