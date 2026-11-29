@props(['active' => false, 'href' => null])
@if ($href)
    <a href="{{ $href }}" @if($active) aria-current="page" @endif {{ $attributes->class(['ss-chip', 'is-active' => $active]) }}>{{ $slot }}</a>
@else
    <button type="button" aria-pressed="{{ $active ? 'true' : 'false' }}" {{ $attributes->class(['ss-chip', 'is-active' => $active]) }}>{{ $slot }}</button>
@endif
