{{--
    <x-strux::button.alt> — Older: the button from before the 2026-11 design. Use <x-strux::button>.

    A button in raw colours: a <button>, or an <a> when `href` is set. No loading state, icons or tooltip.

    Props
        variant  'primary' | 'secondary' | 'success' | 'danger' | 'warning' | 'ghost' |     'primary'
                 'outline-primary' | 'outline-danger' | 'outline-success' | 'outline-secondary' |
                 'outline-info' — any other value is primary
        size     'sm' | 'md' | 'lg'                                                         'md'
        href     string — renders an <a> instead of a <button>                              null
        type     'button' | 'submit' | 'reset' — the <button>'s type; ignored with `href`   'button'

    Slots
        default  the label

    Notes
        Kept for old pages only. The design lint reports any use of it as an error ("Legacy .alt component"). New
        code uses <x-strux::button>. Its `outline-*` variants are the new component's `*-outline` ones.
--}}
@props([
    'variant' => 'primary',
    'size' => 'md',
    'href' => null,
    'type' => 'button',
])

@php
    $variants = [
        'primary' => 'border-transparent bg-blue-600 text-white hover:bg-blue-700',
        'secondary' => 'border-gray-200 bg-white text-gray-800 hover:bg-gray-50',
        'success' => 'border-transparent bg-teal-600 text-white hover:bg-teal-700',
        'danger' => 'border-transparent bg-red-600 text-white hover:bg-red-700',
        'warning' => 'border-transparent bg-yellow-500 text-white hover:bg-yellow-600',
        'ghost' => 'border-transparent text-gray-700 hover:bg-gray-100',
        'outline-primary' => 'border-blue-600 text-blue-600 hover:bg-blue-50',
        'outline-danger' => 'border-red-600 text-red-600 hover:bg-red-50',
        'outline-success' => 'border-teal-600 text-teal-600 hover:bg-teal-50',
        'outline-secondary' => 'border-gray-300 text-gray-700 hover:bg-gray-50',
        'outline-info' => 'border-sky-500 text-sky-600 hover:bg-sky-50',
    ];
    $sizes = [
        'sm' => 'py-2 px-3 text-xs',
        'md' => 'py-2.5 px-4 text-sm',
        'lg' => 'py-3 px-5 text-base',
    ];
    $classes = 'inline-flex items-center gap-x-2 font-medium rounded-lg border shadow-sm focus:outline-hidden focus:ring-2 focus:ring-blue-500 disabled:opacity-50 disabled:pointer-events-none transition '
        . ($variants[$variant] ?? $variants['primary']) . ' '
        . ($sizes[$size] ?? $sizes['md']);
@endphp

@if ($href)
    <a href="{{ $href }}" {{ $attributes->class($classes) }}>
        {{ $slot }}
    </a>
@else
    <button type="{{ $type }}" {{ $attributes->class($classes) }}>
        {{ $slot }}
    </button>
@endif
