{{--
    <x-strux::kanban.search> — The board's search field. Attributes merge onto
    the <input>, so wire:model.live="search" filters the cards as you type.

    Props
        name         string                                             'search'
        placeholder  string — also the field's accessible name          'Search cards'

    Notes
        A 32px type="search" field on the field surface with the control
        edge (3:1) and the 2px accent focus of every form control, level
        with .filter and .view-switch. Its accessible name is the
        placeholder, as an aria-label you can override.

    Examples
        <x-strux::kanban.search wire:model.live.debounce.250ms="search" />
        <x-strux::kanban.search name="q" placeholder="Search requests" class="w-72" />
--}}
@props([
    'name' => 'search',
    'placeholder' => 'Search cards',
])

<div class="relative inline-flex items-center">
    <x-icon name="phosphor-magnifying-glass" class="pointer-events-none absolute start-2.5 size-4 text-icon-subtle" aria-hidden="true" />
    <input type="search" name="{{ $name }}" placeholder="{{ $placeholder }}"
        {{ $attributes->merge(['aria-label' => $placeholder])->class(['h-8 w-60 rounded-lg border border-control bg-field ps-8 pe-2.5 text-sm text-default placeholder:text-inactive hover:border-control-hover focus:border-control focus:outline-none focus:ring-1 focus:ring-control']) }} />
</div>
