{{--
    <x-strux::team-table.toolbar> — The bar above a team table: filters and
    search at the start, actions at the end.

    Props
        none

    Slots
        filters     a segmented filter group: <x-strux::team-table.filters>
        search      a search field: <x-strux::searchbox>
        default     actions at the end: buttons, a sort menu

    Notes
        The bar wraps on narrow screens; the actions keep to the end of
        whichever line they land on.

    Examples
        <x-strux::team-table.toolbar>
            <x-slot:filters>
                <x-strux::team-table.filters label="Filter Teams">
                    <x-strux::team-table.filter active>All</x-strux::team-table.filter>
                    <x-strux::team-table.filter>Archived</x-strux::team-table.filter>
                </x-strux::team-table.filters>
            </x-slot:filters>

            <x-strux::button text="Add Team" size="sm" prefixIcon="phosphor-plus" data-strux-open="add-team-modal" aria-haspopup="dialog" />
        </x-strux::team-table.toolbar>

        <x-strux::team-table.toolbar>
            <x-slot:search>
                <x-strux::searchbox name="q" placeholder="e.g. platform" wire:model.live.debounce.200ms="query" />
            </x-slot:search>

            <x-strux::dropdown triggerLabel="Sort" prefixIcon="phosphor-sort-ascending" align="end">
                <x-strux::dropdown.item as="button" wire:click="sortBy('name')">Name</x-strux::dropdown.item>
                <x-strux::dropdown.item as="button" wire:click="sortBy('members')">Members</x-strux::dropdown.item>
            </x-strux::dropdown>
        </x-strux::team-table.toolbar>
--}}
@props([])

<div data-slot="team-table-toolbar" {{ $attributes->class(['flex flex-wrap items-center gap-3']) }}>
    @if (isset($filters) || isset($search))
        <div class="flex min-w-0 flex-wrap items-center gap-3">
            @isset($filters)
                {{ $filters }}
            @endisset

            @isset($search)
                {{ $search }}
            @endisset
        </div>
    @endif

    @if ($slot->isNotEmpty())
        <div class="ms-auto flex shrink-0 items-center gap-2">
            {{ $slot }}
        </div>
    @endif
</div>
