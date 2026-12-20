{{--
    <x-strux::descriptor-card.group> — Lays out a set of
    <x-strux::descriptor-card>s: one column by default, or a grid of two or
    three that drops to one column on small screens.

    Props
        columns    1 | 2 | 3 — columns from sm (3 from lg)                    1
        narrow     bool — a centred column, at most max-w-3xl wide            false

    Examples
        // A welcome page: one centred column
        <x-strux::descriptor-card.group narrow>
            <x-strux::descriptor-card title="Set Up Your First Blueprint" ... />
            <x-strux::descriptor-card title="Documentation" ... />
        </x-strux::descriptor-card.group>

        // Three across
        <x-strux::descriptor-card.group :columns="3">
            <x-strux::descriptor-card title="Stations" icon="phosphor-hard-drives" ... />
            <x-strux::descriptor-card title="Releases" icon="phosphor-rocket-launch" ... />
            <x-strux::descriptor-card title="Plans" icon="phosphor-receipt" ... />
        </x-strux::descriptor-card.group>
--}}
@props([
    'columns' => 1,
    'narrow' => false,
])

@php
    $columns = (int) $columns;
@endphp

<div {{ $attributes->class([
    'grid grid-cols-1 gap-4',
    'sm:grid-cols-2' => $columns === 2 || $columns === 3,
    'lg:grid-cols-3' => $columns === 3,
    'mx-auto w-full max-w-3xl' => $narrow,
]) }}>
    {{ $slot }}
</div>
