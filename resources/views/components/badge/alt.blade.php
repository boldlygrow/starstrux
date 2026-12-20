{{--
    <x-strux::badge.alt> — Older: the badge from before the 2026-11 design. Use <x-strux::badge>.

    A rounded-full pill with a tinted background, in raw palette colours that ignore dark mode.

    Props
        variant  'gray' | 'primary' | 'success' | 'danger' | 'warning' | 'info' | 'secondary' — the colour;   'gray'
                 any other value is gray

    Slots
        default  the label

    Notes
        Kept for old pages only. The design lint reports any use of it as an error ("Legacy .alt component"). New
        code uses <x-strux::badge>. A status there is a `tone` (neutral, primary, info, success, warning, danger).
--}}
@props([
    'variant' => 'gray',
])

@php
    $variants = [
        'gray' => 'bg-gray-100 text-gray-800',
        'primary' => 'bg-blue-100 text-blue-800',
        'success' => 'bg-teal-100 text-teal-800',
        'danger' => 'bg-red-100 text-red-800',
        'warning' => 'bg-yellow-100 text-yellow-800',
        'info' => 'bg-sky-100 text-sky-800',
        'secondary' => 'bg-gray-100 text-gray-600',
    ];
    $classes = 'inline-flex items-center gap-x-1 py-1 px-2.5 rounded-full text-xs font-medium '
        . ($variants[$variant] ?? $variants['gray']);
@endphp

<span {{ $attributes->class($classes) }}>{{ $slot }}</span>
