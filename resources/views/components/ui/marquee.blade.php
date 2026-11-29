@props(['items' => [], 'tone' => 'ink', 'duration' => 32, 'reverse' => false, 'label' => 'Pesan StudySync'])
@php
    $tone = in_array($tone, ['ink', 'yellow', 'lilac']) ? $tone : 'ink';
    $duration = is_numeric($duration) ? max(15, min(120, (float) $duration)) : 32;
@endphp
<section {{ $attributes->class(['ss-marquee', 'ss-marquee--'.$tone, 'ss-marquee--reverse' => $reverse]) }}
    data-marquee style="--ss-marquee-duration: {{ $duration }}s" aria-label="{{ $label }}">
    <p class="sr-only">{{ implode(' · ', $items) }}</p>
    <div class="ss-marquee-window" aria-hidden="true">
        <div class="ss-marquee-track">
            @for($copy = 0; $copy < 2; $copy++)
                <div class="ss-marquee-group" @if($copy) data-marquee-copy @endif>
                    @foreach($items as $item)<span>{{ $item }}</span><span class="ss-marquee-star">✦</span>@endforeach
                </div>
            @endfor
        </div>
    </div>
</section>
