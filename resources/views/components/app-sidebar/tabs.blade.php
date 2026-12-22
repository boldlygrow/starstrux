{{--
    <x-strux::app-sidebar.tabs> — A section panel's tabs, under its header:
    a strip of icon tabs that swap the panel's contents. Navigate (the
    section's nav, the default), Actions, Search, Docs, CLI and AI, each
    tab's panel in the panel's own item style. Never dropdown menus, and
    never a search field in the row: search is a tab.

    The strip fills the 44px bar edge to edge, level with the page header's
    bar: equal cells with 1px dividers, a tint on hover, and the selected tab
    the current nav item's tint with a 2px accent underline (its own recipe,
    `.nav-tabs` in components/nav-tabs.css). The panel remembers the tab for
    the browser session (sessionStorage, keyed by `id`). ⌘K or Ctrl+K opens
    the Search tab, if there is one, and focuses its field.

    Props
        id       string — names the tabs' ids and the remembered tab;        'nav'
                 unique on the page
        default  string — the tab shown first: a tab's `name`                'navigate'
        label    string — the strip's accessible name ("Workspace Tools")    'Panel'

    Slots
        tabs     <x-strux::app-sidebar.tab>s, in order: Navigate, Actions,
                 Search, Docs, CLI, AI
        default  one <x-strux::app-sidebar.tab-panel> per tab, by `name`

    Notes
        ARIA: the strip is a `tablist`, each tab a `tab` with
        `aria-selected` and `aria-controls`, each panel a `tabpanel` labelled
        by its tab. Left and Right move between tabs (and show them), Home
        and End go to the ends; only the selected tab is in the tab order.
        The struxNavTabs Alpine component (<x-strux::app-sidebar.script>,
        which the app layout loads) runs under the strict CSP. The server
        renders the default tab selected, so the panel shows without
        JavaScript.

    Example
        <x-strux::app-sidebar.tabs id="workspace" label="Workspace Tools">
            <x-slot:tabs>
                <x-strux::app-sidebar.tab name="navigate" icon="phosphor-compass" label="Navigate" />
                <x-strux::app-sidebar.tab name="actions" icon="phosphor-lightning-fill" label="Actions" accent />
                <x-strux::app-sidebar.tab name="search" icon="phosphor-magnifying-glass" label="Search" />
                <x-strux::app-sidebar.tab name="docs" icon="phosphor-book-open-text" label="Docs" />
                <x-strux::app-sidebar.tab name="cli" icon="phosphor-terminal-window" label="CLI" />
                <x-strux::app-sidebar.tab name="ai" icon="phosphor-robot" label="AI" />
            </x-slot:tabs>
            <x-strux::app-sidebar.tab-panel name="navigate">
                <x-strux::app-sidebar.nav aria-label="Workspace Pages">…</x-strux::app-sidebar.nav>
            </x-strux::app-sidebar.tab-panel>
            <x-strux::app-sidebar.tab-panel name="actions">
                <x-strux::app-sidebar.nav aria-label="Workspace Actions">
                    <x-strux::app-sidebar.item as="button" icon="phosphor-play" wire:click="provision">Provision Server</x-strux::app-sidebar.item>
                </x-strux::app-sidebar.nav>
            </x-strux::app-sidebar.tab-panel>
            <x-strux::app-sidebar.tab-panel name="search">
                <x-strux::app-sidebar.search-panel url="/search" placeholder="Search Workspaces" />
            </x-strux::app-sidebar.tab-panel>
        </x-strux::app-sidebar.tabs>
--}}
@props([
    'id' => 'nav',
    'default' => 'navigate',
    'label' => 'Panel',
])

<div x-data="struxNavTabs" x-on:keydown.window="navTabsShortcut" data-nav-tabs="{{ $id }}" {{ $attributes->class(['flex min-h-0 flex-1 flex-col']) }}>
    <div role="tablist" aria-label="{{ $label }}" class="nav-tabs" x-on:keydown="navTabsMove">{{ $tabs ?? '' }}</div>
    {{ $slot }}
</div>
@once
    <x-strux::app-sidebar.script />
@endonce
