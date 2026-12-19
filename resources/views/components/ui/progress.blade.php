@props(['value' => 0, 'max' => 100, 'label' => 'Progres', 'tone' => 'yellow', 'showValue' => true, 'size' => 'md'])
@php
    $maximum = is_numeric($max) && (float) $max > 0 ? (float) $max : 100;
    $current = is_numeric($value) ? min($maximum, max(0, (float) $value)) : 0;
    $percentage = (int) round($current / $maximum * 100);
    $tone = in_array($tone, ['yellow', 'mint', 'sky', 'peach', 'lilac', 'ink', 'blush']) ? $tone : 'yellow';
@endphp
<div {{ $attributes->class(['ss-progress', 'ss-progress--sm' => $size === 'sm']) }}>
    @if ($showValue)<div class="ss-progress__label"><span>{{ $label }}</span><span>{{ $percentage }}%</span></div>@endif
    <div class="ss-progress__track" role="progressbar" aria-label="{{ $label }}" aria-valuemin="0" aria-valuemax="{{ $maximum }}" aria-valuenow="{{ $current }}" aria-valuetext="{{ $percentage }}%">
        <span class="ss-progress__fill ss-tone-{{ $tone }}" data-grow="x" style="width: {{ $percentage }}%"></span>
    </div>
</div>
