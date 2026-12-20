{{--
    <x-strux::projects-card.toolbar> — The controls in a
    <x-strux::projects-card>'s header: an optional search field, then the
    action buttons (slot). Goes in the card's `toolbar` slot; from sm up it
    sits at the end of the title row, below that it stacks under the title.

    Props
        searchName           string — shows the search field and names it   null
                             in the form; leave it out for no search
        searchPlaceholder    string — the field's placeholder               'Search'
        searchLabel          string — the field's accessible name           'Search'

    Slots
        default    action buttons ("New Project")                           optional

    Notes
        The search field is an <x-strux::input type="search"> with a
        magnifier icon; its id is `input-{searchName}`. Other attributes
        merge onto the toolbar, not the field, so a field bound to Livewire
        is the caller's own: leave out `searchName` and put the
        <x-strux::input> first in the slot (third example).

    Examples
        <x-strux::projects-card.toolbar search-name="q">
            <x-strux::button size="sm" prefixIcon="phosphor-plus" text="New Project" />
        </x-strux::projects-card.toolbar>

        // Actions only
        <x-strux::projects-card.toolbar>
            <x-strux::dropdown icon="phosphor-dots-three-vertical" align="end">
                <x-strux::dropdown.item href="/projects/export">Export CSV</x-strux::dropdown.item>
            </x-strux::dropdown>
        </x-strux::projects-card.toolbar>

        // A search field bound to Livewire
        <x-strux::projects-card.toolbar>
            <div class="w-full sm:w-48">
                <x-strux::input name="q" type="search" placeholder="Search projects" icon="phosphor-magnifying-glass" wire:model.live.debounce.300ms="query" aria-label="Search projects" />
            </div>
            <x-strux::button size="sm" prefixIcon="phosphor-plus" text="New Project" />
        </x-strux::projects-card.toolbar>
--}}
@props([
    'searchName' => null,
    'searchPlaceholder' => 'Search',
    'searchLabel' => 'Search',
])

<div {{ $attributes->class(['flex items-center gap-2 sm:ms-auto']) }}>
    @if (filled($searchName))
        <div class="min-w-0 flex-1 sm:w-48 sm:flex-none">
            <x-strux::input
                :name="$searchName"
                type="search"
                :placeholder="$searchPlaceholder"
                icon="phosphor-magnifying-glass"
                :aria-label="$searchLabel"
            />
        </div>
    @endif

    {{ $slot }}
</div>
