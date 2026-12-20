{{--
    <x-strux::project-card.stats> — A strip of counts in a
    <x-strux::project-card>: equal columns on a quiet fill, with a hairline
    between them.

    Props
        columns    2 | 3 | 4 — how many columns; anything else is 3         3

    Slots
        default    <x-strux::project-card.stat> cells, one per column        required

    Notes
        The column count is a prop rather than counted from the slot so the
        grid-cols-* class is a literal Tailwind can see. Other attributes
        merge onto the strip.

    Examples
        <x-strux::project-card.stats>
            <x-strux::project-card.stat value="34" label="Tasks" />
            <x-strux::project-card.stat value="19" label="In Progress" />
            <x-strux::project-card.stat value="14" label="Done" />
        </x-strux::project-card.stats>

        <x-strux::project-card.stats :columns="2">
            <x-strux::project-card.stat value="8" label="Open" />
            <x-strux::project-card.stat value="12" label="Closed" />
        </x-strux::project-card.stats>
--}}
@props([
    'columns' => 3,
])

@php
    $grid = match ((int) $columns) {
        2 => 'grid-cols-2',
        4 => 'grid-cols-4',
        default => 'grid-cols-3',
    };
@endphp

<div data-slot="project-card-stats" {{ $attributes->class(['mx-4 grid divide-x divide-base rounded-lg bg-muted py-2.5', $grid]) }}>
    {{ $slot }}
</div>
