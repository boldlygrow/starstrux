{{--
    <x-strux::nav-link.alt> — Older: the nav link from before the 2026-11 design. Use <x-strux::app-sidebar.item>.

    A row in a side nav: an icon, the label and an optional count, with a blue tint when `active`.

    Props
        href    string — where the link goes                             '#'
        icon    icon name — 20px, before the label                       null
        active  bool — the tint for the current page (no aria-current)   false
        badge   string|int — a count at the end, shown unless null       null

    Slots
        default  the label

    Notes
        Kept for old pages only. The design lint reports any use of it as an error ("Legacy .alt component"). New
        code uses <x-strux::app-sidebar.item>. It marks the current page with aria-current="page".
--}}
@props([
    'href' => '#',
    'icon' => null,
    'active' => false,
    'badge' => null,
])

@php
    $base = 'flex items-center gap-x-3 py-2 px-3 rounded-lg text-sm transition';
    $stateClass = $active
        ? 'bg-blue-50 text-blue-700 font-medium'
        : 'text-gray-700 hover:bg-gray-100';
@endphp

<a href="{{ $href }}" {{ $attributes->class("$base $stateClass") }}>
    @if ($icon)
        <x-dynamic-component :component="$icon" class="size-5 shrink-0" />
    @endif
    <span class="min-w-0 flex-1 truncate">{{ $slot }}</span>
    @if ($badge !== null)
        <x-strux::badge variant="primary" class="text-[0.625rem]">{{ $badge }}</x-strux::badge>
    @endif
</a>
