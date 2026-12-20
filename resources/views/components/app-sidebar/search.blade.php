{{--
    Older (0.2.4): use <x-strux::app-sidebar.tabs>, a strip of tabs that
    swap the panel (its Actions and Search tabs).

    <x-strux::app-sidebar.search> — A search of the section's records, in the
    nav panel's 44px bar under its header: a field that submits a GET to the
    section's list ("Search Workspaces").

    Props
        action       string — the URL the search goes to (the section's      ''
                     list); empty searches the current page
        name         string — the query parameter                                'search'
        placeholder  string — also the field's accessible name                   'Search'
        value        string|null — the current query, to show it again           null

    Notes
        Attributes go on the <input>, so a Livewire list can bind it instead:
        <x-strux::app-sidebar.search placeholder="Search Workspaces" wire:model.live.debounce.300ms="search" />

    Example
        <x-strux::app-sidebar.search action="/workspaces" placeholder="Search Workspaces" :value="request('search')" />
--}}
@props([
    'action' => '',
    'name' => 'search',
    'placeholder' => 'Search',
    'value' => null,
])

<x-strux::app-sidebar.bar>
    <form method="GET" action="{{ $action }}" role="search" class="w-full">
        <label class="relative block w-full">
            <span class="sr-only">{{ $placeholder }}</span>
            <x-icon name="phosphor-magnifying-glass" class="text-icon-subtle pointer-events-none absolute start-2.5 top-1/2 size-4 -translate-y-1/2" aria-hidden="true" />
            {{-- The recipe book's search field, at the small control height (32px) --}}
            <input
                type="search"
                name="{{ $name }}"
                value="{{ $value }}"
                placeholder="{{ $placeholder }}"
                {{ $attributes->class(['block h-8 w-full rounded-lg border border-control bg-base ps-8 pe-2 text-sm text-default placeholder:text-placeholder hover:border-control-hover focus:border-control focus:ring-1 focus:ring-control focus:outline-none']) }}
            >
        </label>
    </form>
</x-strux::app-sidebar.bar>
