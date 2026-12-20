@props(['name' => null, 'tone' => 'lilac', 'user' => null])
@php
    $name = $name ?? $user?->name ?? '';
    $photo = $user?->avatar_url;
    $initials = collect(preg_split('/\s+/u', trim($name)))->filter()->take(2)->map(fn ($part) => mb_strtoupper(mb_substr($part, 0, 1)))->join('');
    $tone = in_array($tone, ['mint', 'sky', 'peach', 'lilac', 'yellow', 'butter', 'blush']) ? $tone : 'lilac';
@endphp
<span {{ $attributes->class(['ss-avatar', 'ss-tone-'.$tone]) }} title="{{ $name }}" aria-label="{{ $name }}">@if ($photo)<img src="{{ $photo }}" alt="" loading="lazy">@else{{ $initials ?: '?' }}@endif</span>
