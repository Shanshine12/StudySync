@props(['value' => 0])
@php($number = is_numeric($value) ? max(0, (int) $value) : 0)
<span {{ $attributes->class('ss-counter') }}>
    <span class="sr-only">{{ $number }}</span><span aria-hidden="true" data-count-to="{{ $number }}" style="--ss-count-width: {{ strlen((string) $number) }}ch">{{ $number }}</span>
</span>
