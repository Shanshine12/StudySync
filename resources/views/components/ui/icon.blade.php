@props(['name' => 'sparkle'])
<svg {{ $attributes->class('ss-icon') }} viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.7" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true" focusable="false">
    @switch($name)
        @case('arrow')<path d="M5 12h14m-6-6 6 6-6 6"/>@break
        @case('arrow-up')<path d="M6 18 18 6M6 6h12v12"/>@break
        @case('plus')<path d="M12 5v14M5 12h14"/>@break
        @case('check')<path d="m5 12 4 4L19 6"/>@break
        @case('clock')<circle cx="12" cy="12" r="9"/><path d="M12 7v5l3 2"/>@break
        @case('book')<path d="M12 5v15M3 4c4-1 6 0 9 1 3-1 5-2 9-1v15c-4-1-6 0-9 1-3-1-5-2-9-1Z"/>@break
        @case('grid')<rect x="3" y="3" width="7" height="7" rx="2"/><rect x="14" y="3" width="7" height="7" rx="2"/><rect x="3" y="14" width="7" height="7" rx="2"/><rect x="14" y="14" width="7" height="7" rx="2"/>@break
        @case('users')<circle cx="9" cy="8" r="3"/><path d="M3 21v-3a6 6 0 0 1 12 0v3m2-16a3 3 0 0 1 0 6m1 3a5 5 0 0 1 3 4v3"/>@break
        @case('list')<path d="m3 6 1 1 2-2m-3 7 1 1 2-2m-3 7 1 1 2-2M10 6h11M10 12h11M10 18h11"/>@break
        @case('search')<circle cx="10.5" cy="10.5" r="6.5"/><path d="m16 16 5 5"/>@break
        @case('copy')<rect x="8" y="8" width="12" height="13" rx="2"/><path d="M16 8V4a1 1 0 0 0-1-1H4a1 1 0 0 0-1 1v11a1 1 0 0 0 1 1h4"/>@break
        @case('menu')<path d="M4 7h16M4 12h16M4 17h16"/>@break
        @case('chevron')<path d="m6 9 6 6 6-6"/>@break
        @case('logout')<path d="M9 4H4v16h5m0-8h12m-4-4 4 4-4 4"/>@break
        @case('user')<circle cx="12" cy="8" r="4"/><path d="M4 21a8 8 0 0 1 16 0"/>@break
        @case('play')<path d="m8 5 11 7-11 7Z"/>@break
        @case('pause')<path d="M8 5v14M16 5v14"/>@break
        @case('reset')<path d="M3 10a9 9 0 1 1 1 7M3 4v6h6"/>@break
        @case('bolt')<path d="m13 2-9 12h7l-1 8 10-12h-8Z"/>@break
        @case('calendar')<rect x="3" y="5" width="18" height="16" rx="3"/><path d="M7 3v4M17 3v4M3 11h18m-13 4h2m4 0h2"/>@break
        @case('heart')<path d="M20.5 5.5a5 5 0 0 0-7 0L12 7l-1.5-1.5a5 5 0 0 0-7 7L12 21l8.5-8.5a5 5 0 0 0 0-7Z"/>@break
        @default<path d="m12 2 3 7 7 3-7 3-3 7-3-7-7-3 7-3Z"/>
    @endswitch
</svg>
