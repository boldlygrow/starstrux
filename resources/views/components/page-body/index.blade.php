{{--
    <x-strux::page-body> — Everything under a page's header band: the page
    gutter (16px on every side) and the default gap-4 between sections. In
    <x-strux::layouts.app>, from `md` up, it fills the rest of the window
    under the shell's page header and scrolls on its own. It draws no
    surface of its own: the cards in it sit on the shell, each with its own
    edge, so there is one surface, not a card on a panel. A Filament table
    in it is a card of its own, toolbar and all. A `flush` body is the
    exception: it is the white surface itself, edge to edge under the page
    header, meeting the header's line and the nav panel's edge, and its
    table is square inside it. Put the page header first in the page, then
    this; a Livewire page puts both in its component's root.

    Every page starts at the top, 16px under the header. A light page,
    with only a little on it (a confirmation, one card of settings, a short
    form), passes `narrow` for a 42rem column in the middle of the width,
    still starting at the top.

    A page with a <x-strux::page-header> puts the rest of its content in here,
    so every page has the same gutter and rhythm without padding utilities.
    A list page's table runs edge to edge in a `flush` one, under the page
    header and its tabs. A page that is only a Filament table, whose own
    header band is the page's header, can skip it: <main> is then the inset.

    Props
        level    2 to 6: the heading level of the card titles inside it     2
                 that don't set their own `as`. Other attributes (class,
                 wire:*, x-data…) merge onto the root.
        flush    bool — no gutter: the body is one white surface, edge to     false
                 edge, for a table or list (a list page's table, under its
                 tabs)
        narrow   bool — a light page: the content is a 42rem column in the    false
                 middle of the width, and a layout grid straight inside it
                 is one column. The product decides which pages are light

    Notes
        The page header holds the page's `h1`, so the cards straight under
        it are `h2`, which is <x-strux::card.title>'s own default. Set
        `level="3"` when the whole body sits under another `h2`, such as a
        record tab whose panel already has a section heading, rather than
        `as="h3"` on every card. A title's own `as` still wins.

        The level reaches card titles written in this body's Blade, not
        cards inside a Livewire component in it (that component re-renders
        on its own); give those titles an explicit `as`.

    Examples
        <x-strux::layouts.app title="Ada Lovelace">
            <x-strux::page-header title="Ada Lovelace" eyebrow="Directory User" />
            <x-strux::page-body>
                <x-strux::card>…</x-strux::card>
                <x-strux::detail-layout>…</x-strux::detail-layout>
            </x-strux::page-body>
        </x-strux::layouts.app>

        // Every card title in here is an h3
        <x-strux::page-body level="3">…</x-strux::page-body>

        // A light page: one card, in the middle of the window
        <x-strux::page-body narrow>
            <x-strux::card>…</x-strux::card>
        </x-strux::page-body>
--}}
@props([
    'level' => null,
    'flush' => false,
    'narrow' => false,
])
{{-- In a layouts.app page (`shell-page:`, from md up) the body fills the rest of the window under the shell's header and
     scrolls on its own, from the top. It draws no surface: its cards sit on the shell, each with its own edge. A flush body
     is the one surface its table needs, edge to edge (`data-flush` squares the table inside it, filament.css). A narrow
     body is a 42rem column, centred across, its layout grids one column. --}}
<div data-slot="page-body" {!! $flush ? 'data-flush ' : '' !!}{!! $narrow ? 'data-narrow ' : '' !!}{{ $attributes->class([
    'flex flex-col',
    'gap-4 p-4' => ! $flush,
    'shell-page:min-h-0 shell-page:flex-1 shell-page:overflow-y-auto',
    'shell-page:bg-base' => $flush,
    'items-center *:w-full *:max-w-2xl [&>.grid]:grid-cols-1' => $narrow && ! $flush,
]) }}>{{ $slot }}</div>
