@props(['tone' => 'butter', 'dot' => false])
@php($tone = in_array($tone, ['white', 'cream', 'yellow', 'sky', 'mint', 'peach', 'butter', 'blush', 'lilac', 'ink']) ? $tone : 'butter')
<span {{ $attributes->class(['ss-badge', 'ss-tone-'.$tone]) }}>
    @if ($dot)<span class="ss-badge__dot" aria-hidden="true"></span>@endif
    {{ $slot }}
</span>
