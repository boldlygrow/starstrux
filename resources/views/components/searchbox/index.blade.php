{{--
    <x-strux::searchbox> — A search field whose results come from the
    server: the field, with a magnifier, and, when the page has results to
    show, a panel of them under it. Drive it with Livewire
    (`wire:model.live.debounce.200ms="query"`) and render the matches in
    the slot; nothing is filtered in the browser.

    Props
        name         string — the field's name                               required
        placeholder  string — an example of what to search for              'Search…'
        value        string — the field's starting value                    null
        id           string — the field's id                                'search-{name}'
        label        string — the field's accessible name, when no visible   the placeholder
                     label names it

    Slots
        default      the results: links or rows, rendered by the server.     optional
                     The panel only shows when the slot has something in it

    Notes
        The field is <x-strux::input type="search">, so it looks and
        behaves like every other field (its error state too), and the
        browser's own clear button works. Its other attributes (wire:model,
        autofocus, aria-*) merge onto the <input>.

        The results panel is a labelled region under the field, not a
        combobox: Tab moves into its links. A product that needs arrow-key
        navigation through the results builds it on the nav panel's search
        (<x-strux::app-sidebar.search-panel>), which has it.

    Examples
        <x-strux::searchbox name="q" placeholder="e.g. billing" wire:model.live.debounce.200ms="query">
            @foreach ($results as $team)
                <a href="{{ route('teams.show', $team) }}" class="block rounded-md px-3 py-2 text-sm hover:bg-muted">{{ $team->name }}</a>
            @endforeach
        </x-strux::searchbox>
--}}
@props([
    'name',
    'placeholder' => 'Search…',
    'value' => null,
    'id' => null,
    'label' => null,
])

@php
    $id ??= 'search-' . \Illuminate\Support\Str::slug($name);
    $hasResults = trim((string) $slot) !== '';
@endphp

<div data-slot="searchbox" class="relative flex flex-col gap-2">
    <x-strux::input
        type="search"
        :name="$name"
        :id="$id"
        :value="$value"
        :placeholder="$placeholder"
        icon="phosphor-magnifying-glass"
        autocomplete="off"
        aria-label="{{ $label ?? $placeholder }}"
        {{ $attributes }}
    />

    @if ($hasResults)
        <div id="{{ $id }}-results" role="region" aria-label="Search Results"
            class="max-h-72 overflow-y-auto rounded-lg border border-base bg-raised p-1 shadow-xl">
            {{ $slot }}
        </div>
    @endif
</div>
