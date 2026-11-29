@props(['title' => 'Belum ada data', 'icon' => 'sparkle'])
<div {{ $attributes->class('ss-empty') }}>
    <span class="ss-empty__icon"><x-ui.icon :name="$icon" /></span>
    <h3>{{ $title }}</h3><div class="ss-muted">{{ $slot }}</div>
</div>
