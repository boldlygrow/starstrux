{{--
    <x-strux::editor-layout.form> — The left pane of <x-strux::editor-layout>:
    an optional meta row, an optional row of tabs, then the form. From lg
    it's a fixed-width column with a line on its right and the form scrolls
    on its own; below lg it spans the card above the preview, with a line
    under it.

    Props
        id           string — prefix that pairs the tabs with their panels;   'editor'
                     the tabs and panels read it with @aware
        width        string — width utility for the column from lg           'lg:w-120'
        tabsLabel    string — accessible name of the tab list                'Editor sections'

    Slots
        header     optional — a row above the tabs, e.g.
                   <x-strux::editor-layout.meta label="Created" ... />
        tabs       optional — <x-strux::editor-layout.tab> buttons, rendered
                   in a `role="tablist"` row (its id is `id`)
        default    the pane's body: <x-strux::editor-layout.panel>s when
                   there are tabs, otherwise the form itself

    Notes
        Tabs and panels pair up the way <x-strux::tabs> does: each reads `id`
        through @aware and renders `{id}-tab-{name}` and `{id}-panel-{name}`.
        The pane is the `struxTabs` Alpine component (<x-strux::tabs.script>,
        CSP-safe): clicking a tab shows its panel, Left and Right move to the
        next tab and show it, Home and End go to the ends, and only the
        selected tab is in the tab order. The choice survives a Livewire
        morph. Mark one tab and one panel `active`.

        @aware only sees props that were passed. Without an `id` the tabs and
        panels share the prefix 'editor', which pairs them but collides when
        a page has two editors, so pass an `id` whenever there can be more
        than one.

    Examples
        <x-strux::editor-layout.form id="release-notes">
            <x-slot:header>
                <x-strux::editor-layout.meta label="Created" value="2026-11-18 09:40 UTC" />
            </x-slot:header>

            <x-slot:tabs>
                <x-strux::editor-layout.tab name="content" active>Content</x-strux::editor-layout.tab>
                <x-strux::editor-layout.tab name="settings">Settings</x-strux::editor-layout.tab>
            </x-slot:tabs>

            <x-strux::editor-layout.panel name="content" active>...</x-strux::editor-layout.panel>
            <x-strux::editor-layout.panel name="settings">...</x-strux::editor-layout.panel>
        </x-strux::editor-layout.form>

        // No tabs: one form that scrolls
        <x-strux::editor-layout.form width="lg:w-96">
            <form class="flex flex-col gap-y-5">
                <x-strux::input name="title" label="Title" />
            </form>
        </x-strux::editor-layout.form>
--}}
@props([
    'id' => null,
    'width' => 'lg:w-120',
    'tabsLabel' => 'Editor sections',
])

@php
    // The tab list's own id. Tabs and panels get the passed `id` through @aware, or fall back to 'editor' too.
    $listId = filled($id) ? $id : 'editor';
@endphp

<div @isset($tabs) x-data="struxTabs" data-strux-tabs @endisset {{ $attributes->class([
    $width,
    'flex shrink-0 flex-col border-b border-base lg:min-h-0 lg:border-e lg:border-b-0',
]) }}>
    @isset($header)
        <div class="flex flex-wrap items-center justify-between gap-2 border-b border-base px-4 py-3">
            {{ $header }}
        </div>
    @endisset

    @isset($tabs)
        <div class="border-b border-base px-4">
            <div
                id="{{ $listId }}"
                role="tablist"
                aria-label="{{ $tabsLabel }}"
                aria-orientation="horizontal"
                x-on:keydown="tabsMove"
                class="-mb-px flex flex-wrap gap-x-5"
            >
                {{ $tabs }}
            </div>
        </div>
    @endisset

    <div class="flex-1 p-4 pb-8 lg:min-h-0 lg:overflow-y-auto">
        {{ $slot }}
    </div>
</div>
@isset($tabs)
    @once
        <x-strux::tabs.script />
    @endonce
@endisset
