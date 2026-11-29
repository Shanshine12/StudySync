@props(['tone' => 'white', 'shadow' => false])
@php($tone = in_array($tone, ['white', 'cream', 'yellow', 'sky', 'mint', 'peach', 'butter', 'blush', 'lilac', 'ink']) ? $tone : 'white')
<div {{ $attributes->class(['ss-card', 'ss-tone-'.$tone, 'ss-card--shadow' => $shadow]) }}>
    @isset($header)<div class="ss-card__header">{{ $header }}</div>@endisset
    <div class="ss-card__body">{{ $slot }}</div>
    @isset($footer)<div class="ss-card__footer">{{ $footer }}</div>@endisset
</div>
