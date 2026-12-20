{{--
    <x-strux::team-table.filter> — One option in a
    <x-strux::team-table.filters> group: a <button>, or an <a> with `href`.
    The current option is raised onto the card surface.

    Props
        active   bool — this is the current filter                            false
        href     string — renders a link instead of a button                  null
        count    int | string — a number after the label                      null

    Slots
        default  the label

    Notes
        A button reports its state with aria-pressed; a link gets
        aria-current="page" when it's the current option.

        The component only draws the option: attach wire:click, x-on:click
        or href to make it filter.

    Examples
        <x-strux::team-table.filter active>All</x-strux::team-table.filter>
        <x-strux::team-table.filter wire:click="filter('archived')">Archived</x-strux::team-table.filter>
        <x-strux::team-table.filter href="?state=open" :count="12">Open</x-strux::team-table.filter>
--}}
@props([
    'active' => false,
    'href' => null,
    'count' => null,
])

@php
    $isLink = filled($href);
    $hasCount = $count !== null && $count !== '';
@endphp

<{{ $isLink ? 'a' : 'button' }}
    data-slot="team-table-filter"
    @if ($isLink)
        href="{{ $href }}"
        @if ($active) aria-current="page" @endif
    @else
        type="button"
        aria-pressed="{{ $active ? 'true' : 'false' }}"
    @endif
    {{ $attributes->class([
        'inline-flex h-7 items-center gap-1.5 rounded-md px-3 text-sm whitespace-nowrap transition-colors duration-[120ms]',
        'focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-control',
        'disabled:pointer-events-none disabled:opacity-50',
        'bg-base font-medium text-default shadow-2xs' => $active,
        'font-normal text-subtle hover:text-default' => ! $active,
    ]) }}
>
    {{ $slot }}
    @if ($hasCount)
        <span class="text-xs font-normal text-subtle tabular-nums">{{ $count }}</span>
    @endif
</{{ $isLink ? 'a' : 'button' }}>
