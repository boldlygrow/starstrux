{{--
    <x-strux::dropdown-item.alt> — Older: the dropdown item from before the 2026-11 design. Use <x-strux::dropdown.item>.

    One row in an <x-strux::dropdown.alt> menu: an <a> when `href` is set, otherwise a full-width <button>.

    Props
        href     string — renders an <a>; without it, a <button type="button">   null
        icon     icon name — before the label                                    null
        variant  'default' | 'danger' — red text for a destructive row           'default'

    Slots
        default  the label

    Notes
        Kept for old pages only. The design lint reports any use of it as an error ("Legacy .alt component"). New
        code uses <x-strux::dropdown.item>. Rows there go in an <x-strux::dropdown>.
--}}
@props([
    'href' => null,
    'icon' => null,
    'variant' => 'default',
])

@php
    $variants = [
        'default' => 'text-gray-700 hover:bg-gray-100',
        'danger' => 'text-red-700 hover:bg-red-50',
    ];
    $classes = 'flex items-center gap-x-3 py-2 px-3 rounded-lg text-sm focus:outline-hidden focus:bg-gray-100 '
        . ($variants[$variant] ?? $variants['default']);
@endphp

@if ($href)
    <a href="{{ $href }}" {{ $attributes->class($classes) }}>
        @if ($icon)
            <x-dynamic-component :component="$icon" class="size-4 shrink-0" />
        @endif
        <span class="min-w-0 flex-1">{{ $slot }}</span>
    </a>
@else
    <button type="button" {{ $attributes->class($classes . ' w-full text-left') }}>
        @if ($icon)
            <x-dynamic-component :component="$icon" class="size-4 shrink-0" />
        @endif
        <span class="min-w-0 flex-1">{{ $slot }}</span>
    </button>
@endif
