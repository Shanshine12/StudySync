@props(['variant' => 'primary', 'size' => 'md', 'href' => null, 'type' => 'button', 'disabled' => false])
@php
    $variant = in_array($variant, ['primary', 'secondary', 'dark', 'ghost', 'danger']) ? $variant : 'primary';
    $size = in_array($size, ['sm', 'md', 'lg']) ? $size : 'md';
    $classes = 'ss-button ss-button--'.$variant.' ss-button--'.$size;
@endphp
@if ($href && ! $disabled)
    <a href="{{ $href }}" {{ $attributes->class($classes) }}>{{ $slot }}</a>
@elseif ($href)
    <span role="link" aria-disabled="true" {{ $attributes->except(['onclick', 'tabindex'])->class($classes) }}>{{ $slot }}</span>
@else
    <button type="{{ $type }}" @disabled($disabled) {{ $attributes->class($classes) }}>{{ $slot }}</button>
@endif
