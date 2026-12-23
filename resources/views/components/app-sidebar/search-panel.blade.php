{{--
    <x-strux::app-sidebar.search-panel> — The Search tab of a section panel
    (<x-strux::app-sidebar.tabs>): a field, and live results grouped under
    it in the panel's item style. ⌘K or Ctrl+K opens the tab and focuses the
    field. Never a modal, and never a search field in the nav's row.

    Props
        url           string — the product's search endpoint (below)         required
        placeholder   string — the field's placeholder                      'Search'
        label         string — the field's accessible name                  'Search'
        hint          string — what the panel says before a search           'Search pages and records.'
        icons         array — the Phosphor icons results may name, rendered  []
                      once here so results can show them
        id            string — the start of the field's and results' ids    the tabs' id

    Notes
        The endpoint takes `?q=` and returns JSON:

            {"groups": [{"label": "Workspaces", "items": [
                {"title": "Nordhavn Shipping", "subtitle": "nordhavn-shipping", "url": "/workspaces/12", "icon": "phosphor-buildings"}
            ]}]}

        Typing waits 200ms, then fetches (an earlier request still running is
        cancelled). The status line under the field, a polite live region,
        says what's happening: the hint, "Searching…", the number of results,
        "No results for …" or that search failed. Down and Up move through
        the results (the field stays focused, `aria-activedescendant` names
        the result), Enter follows it, Escape clears the search. A result's
        `url` must be http(s) or relative; others are skipped. An icon is a
        clone of one rendered here from `icons`.

        Results carry text the product's customers wrote (a thread's
        subject, a project's name), so they're text, never markup: the panel
        builds them with textContent, never HTML from the response. A
        product that renders results of its own, or highlights the part of a
        title that matched, does the same: x-text, never x-html, and a
        highlight built from text nodes, never from markup.

        The struxNavSearch Alpine component (<x-strux::app-sidebar.script>,
        loaded by the app layout and by <x-strux::app-sidebar.tabs>) runs
        under the strict CSP.

    Example
        <x-strux::app-sidebar.search-panel url="/search" placeholder="Search Workspaces"
            :icons="['phosphor-buildings', 'phosphor-user', 'phosphor-file-text']" />
--}}
@aware([
    'id' => 'nav',
])

@props([
    'id' => null,
    'url',
    'placeholder' => 'Search',
    'label' => 'Search',
    'hint' => 'Search pages and records.',
    'icons' => [],
])

<div x-data="struxNavSearch" data-url="{{ $url }}" data-hint="{{ $hint }}" {{ $attributes->class(['flex flex-col gap-3 p-3']) }}>
    <x-strux::input
        type="search"
        icon="phosphor-magnifying-glass"
        :placeholder="$placeholder"
        :id="$id . '-search'"
        :aria-label="$label"
        role="combobox"
        aria-expanded="false"
        aria-autocomplete="list"
        :aria-controls="$id . '-search-results'"
        autocomplete="off"
        spellcheck="false"
        data-nav-search-input
        x-on:input="navSearchQuery"
        x-on:keydown="navSearchNavigate"
    />
    <p data-nav-search-status role="status" class="text-subtle px-1 text-sm">{{ $hint }}</p>
    <div id="{{ $id }}-search-results" role="listbox" aria-label="Results" data-nav-search-results class="flex flex-col"></div>
    @foreach ($icons as $name)
        <template data-nav-search-icon="{{ $name }}"><x-icon :name="$name" class="size-5 shrink-0" aria-hidden="true" /></template>
    @endforeach
</div>
