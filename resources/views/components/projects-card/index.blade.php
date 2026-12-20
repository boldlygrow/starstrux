{{--
    <x-strux::projects-card> — A card listing projects: a title with a
    toolbar (search, actions), an optional row of tabs that splits the list
    (open and closed, say), and the rows themselves, each with a title link,
    a line of metadata and its own actions.

    Each <x-strux::projects-card.tab name="X"> pairs with one
    <x-strux::projects-card.panel name="X">; the card's `id` is the prefix
    of their ids, as in <x-strux::tabs>.

    Props
        id       string — prefix for the tab and panel ids; also the        null
                 tablist's own id
        title    string — the card's heading                                null

    Slots
        toolbar    header controls: <x-strux::projects-card.toolbar>         optional
        tabs       <x-strux::projects-card.tab> children                     optional
        default    <x-strux::projects-card.panel> children, or a list        required
                   when the card has no tabs

    Subcomponents
        <x-strux::projects-card.toolbar>   Search field and action buttons for the header.
        <x-strux::projects-card.tab>       One tab: icon, label (slot), count.
        <x-strux::projects-card.panel>     The panel for the tab with the same name.
        <x-strux::projects-card.list>      The rows, inset to the card's gutter.
        <x-strux::projects-card.row>       One project: icon tile, title link, meta, actions.
        <x-strux::projects-card.actions>   A row's icon buttons.
        <x-strux::projects-card.action>    One icon button with a tooltip.
        <x-strux::projects-card.footer>    A "View all" link under the rows.

    Notes
        The title is a <x-strux::card.title>: an h2, or the level a
        surrounding <x-strux::page-body level="…"> sets.

        Tabs: the `struxTabs` Alpine component (<x-strux::tabs.script>,
        CSP-safe), with the same @aware `id` pairing as <x-strux::tabs>. A
        tab's `aria-controls` points at `{id}-panel-{name}`, the panel's
        `aria-labelledby` at `{id}-tab-{name}`. Without an `id` the
        children fall back to the `projects-card` prefix, so give each card
        an id when a page has more than one. Clicking a tab shows its panel;
        Left and Right move to the next tab and show it, Home and End go to
        the ends, and only the selected tab is in the tab order. The choice
        survives a Livewire morph.

        Set `active` on exactly one tab and on its panel. A card with one
        list and no tabs leaves out the `tabs` slot and puts a
        <x-strux::projects-card.list> straight in the default slot.

        Other attributes (class, wire:*) merge onto the card root, which is
        the struxTabs component when there are tabs (so not x-data).

    Examples
        <x-strux::projects-card id="team-projects" title="Projects">
            <x-slot:toolbar>
                <x-strux::projects-card.toolbar search-name="q" search-placeholder="Search projects">
                    <x-strux::button size="sm" prefixIcon="phosphor-plus" text="New Project" />
                </x-strux::projects-card.toolbar>
            </x-slot:toolbar>

            <x-slot:tabs>
                <x-strux::projects-card.tab name="open" active icon="phosphor-folder-open" :count="2">Open</x-strux::projects-card.tab>
                <x-strux::projects-card.tab name="closed" icon="phosphor-archive" :count="0">Closed</x-strux::projects-card.tab>
            </x-slot:tabs>

            <x-strux::projects-card.panel name="open" active>
                <x-strux::projects-card.list>
                    <x-strux::projects-card.row title="Billing Migration" href="/projects/1" meta="Updated 2026-12-03" icon="phosphor-credit-card">
                        <x-strux::projects-card.actions>
                            <x-strux::projects-card.action icon="phosphor-copy" label="Duplicate Project" />
                            <x-strux::projects-card.action icon="phosphor-archive" label="Close Project" />
                        </x-strux::projects-card.actions>
                    </x-strux::projects-card.row>
                    <x-strux::projects-card.row title="Station Rollout" href="/projects/2" meta="Updated 2026-11-28" icon="phosphor-hard-drives" />
                </x-strux::projects-card.list>
                <x-strux::projects-card.footer href="/projects">View All Projects</x-strux::projects-card.footer>
            </x-strux::projects-card.panel>

            <x-strux::projects-card.panel name="closed">
                <x-strux::empty-state heading="No Closed Projects" description="Projects move here when you close them." size="sm" />
            </x-strux::projects-card.panel>
        </x-strux::projects-card>

        // One list, no tabs
        <x-strux::projects-card title="Recent Projects">
            <x-strux::projects-card.list>
                <x-strux::projects-card.row title="Billing Migration" href="/projects/1" meta="Updated 2026-12-03" icon="phosphor-credit-card" />
            </x-strux::projects-card.list>
        </x-strux::projects-card>
--}}
@props([
    'id' => null,
    'title' => null,
])

<x-strux::card :x-data="isset($tabs) ? 'struxTabs' : null" :data-strux-tabs="isset($tabs)" {{ $attributes }}>
    @if (filled($title) || isset($toolbar))
        <div data-slot="projects-card-header" class="flex flex-col gap-3 px-6 sm:flex-row sm:items-center sm:justify-between">
            @if (filled($title))
                <x-strux::card.title>{{ $title }}</x-strux::card.title>
            @endif

            @isset($toolbar)
                {{ $toolbar }}
            @endisset
        </div>
    @endif

    @isset($tabs)
        <div data-slot="projects-card-tabs" class="border-b border-base px-6">
            <div
                @if (filled($id)) id="{{ $id }}" @endif
                role="tablist"
                aria-label="{{ filled($title) ? $title : 'Tabs' }}"
                aria-orientation="horizontal"
                x-on:keydown="tabsMove"
                class="flex flex-wrap gap-x-6"
            >
                {{ $tabs }}
            </div>
        </div>
    @endisset

    <div data-slot="projects-card-panels">
        {{ $slot }}
    </div>
</x-strux::card>
@isset($tabs)
    @once
        <x-strux::tabs.script />
    @endonce
@endisset
