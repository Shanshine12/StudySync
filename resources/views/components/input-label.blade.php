@props(['value'])
<label {{ $attributes->class('ss-label') }}>{{ $value ?? $slot }}</label>
