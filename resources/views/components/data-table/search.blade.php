{{--
    <x-strux::data-table.search> — The search field of a data table's
    toolbar, with a clear button that shows once there's text.

    Props
        name           string — the field's name                               'search'
        placeholder    string — an example of what to type                     'Search'
        value          string — the starting text                              null
        label          string — the accessible name (there's no visible        'Search table'
                       label)
        id             string — the input's id                                 'data-table-search-{name}'

    Notes
        38px tall, the table search size, with the text-field edge and focus
        ring.

        The clear button empties the field, sends an `input` event so
        Livewire and Alpine see the change, and puts focus back in the field.
        The field is never bound with x-model, so wire:model.live on it keeps
        working.

        The behaviour is the `struxTableSearch` Alpine component in
        <x-strux::data-table.script>, which this includes once per page.

        $attributes merge onto the <input>: wire:model, autofocus and the like
        go straight on. For a search with a results panel, use
        <x-strux::searchbox>.

    Examples
        <x-strux::data-table.search name="q" placeholder="Search tenants" />

        // Live filtering
        <x-strux::data-table.search name="q" placeholder="Search tenants" wire:model.live.debounce.300ms="search" />

        // Filled from the query string
        <x-strux::data-table.search name="q" :value="request('q')" />
--}}
@props([
    'name' => 'search',
    'placeholder' => 'Search',
    'value' => null,
    'label' => 'Search table',
    'id' => null,
])

@php
    $inputId = $id ?? 'data-table-search-' . \Illuminate\Support\Str::slug((string) $name);
@endphp

<div class="relative" x-data="struxTableSearch">
    <x-icon name="phosphor-magnifying-glass" class="pointer-events-none absolute start-3 top-1/2 size-4 -translate-y-1/2 text-icon-subtle" aria-hidden="true" />

    <input
        type="search"
        id="{{ $inputId }}"
        name="{{ $name }}"
        value="{{ $value }}"
        placeholder="{{ $placeholder }}"
        aria-label="{{ $label }}"
        autocomplete="off"
        x-ref="input"
        x-on:input="sync()"
        {{ $attributes->class([
            'block h-9.5 w-full rounded-lg ps-9 pe-9 text-sm bg-field text-default placeholder:text-inactive',
            'border border-input-line hover:border-input-line-hover focus:border-control focus:outline-none focus:ring-1 focus:ring-control',
            'disabled:pointer-events-none disabled:opacity-50 [&::-webkit-search-cancel-button]:appearance-none',
        ]) }}
    >

    <button
        type="button"
        class="absolute end-1.5 top-1/2 inline-flex size-6 -translate-y-1/2 items-center justify-center rounded-md text-icon-subtle hover:bg-muted hover:text-default focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-control"
        aria-label="Clear search"
        x-show="filled"
        x-on:click="clear()"
        x-cloak
    >
        <x-icon name="phosphor-x" class="size-4" aria-hidden="true" />
    </button>
</div>

@once
    <x-strux::data-table.script />
@endonce
