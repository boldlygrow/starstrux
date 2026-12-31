{{--
    <x-strux::app-sidebar.rail> — The 64px icon rail, the shell's first level
    of navigation, and the `rail` slot of <x-strux::layouts.app>. Top to
    bottom: a 60px row for the logomark (level with the page header's band),
    the nav panel's toggle, the destinations, which scroll when the window is short, and a footer
    pinned to the bottom for support, theme and account controls.

    Props
        label      string — accessible name of the rail <aside>              'Primary'
        ariaLabel  string — accessible name of the destinations <nav>        'Sections'

    Slots
        header     usually a linked <x-strux::logomark size="size-8" />      optional
        default    <x-strux::app-sidebar.rail-item> links
        footer     utility links, the theme switch, the account menu         optional

    Notes
        On the bg-subtle shell with a hairline on its right edge, from the
        window's top edge, like the panel and the page header. Beside a
        page with no nav panel, its logomark row draws the page header's
        line too (the layout adds it), so the line runs across the screen.

        On a page with a nav panel, the first button under the logomark
        shows and hides that panel (<x-strux::layouts.app.nav-toggle>).

    Examples
        <x-strux::app-sidebar.rail>
            <x-slot:header>
                <a href="/" aria-label="Home"><x-strux::logomark size="size-8" /></a>
            </x-slot:header>
            <x-strux::app-sidebar.rail-item href="/tenants" icon="phosphor-buildings" label="Tenants" active />
            <x-strux::app-sidebar.rail-item href="/stations" icon="phosphor-hard-drives" label="Stations" />
            <x-slot:footer>
                <x-strux::app-sidebar.rail-item href="/support" icon="phosphor-question" label="Support" />
            </x-slot:footer>
        </x-strux::app-sidebar.rail>
--}}
@props([
    'label' => 'Primary',
    'ariaLabel' => 'Sections',
])

<aside aria-label="{{ $label }}" {{ $attributes->class(['flex w-16 shrink-0 flex-col border-e border-base']) }}>
    @isset($header)
        <div data-rail-header class="grid h-15 shrink-0 place-items-center">{{ $header }}</div>
    @endisset

    {{-- Shows and hides the section's nav panel, on a page that has one (the layout says so). In the drawer on a phone it
         closes the drawer, on every page. A rail an app draws somewhere else, in a drawer of its own, has none: the
         button works the layout's drawer, not that one. --}}
    <div class="hidden shrink-0 justify-center pt-3 in-[[data-shell-has-nav]_[data-shell-nav]]:flex max-md:in-data-shell-nav:flex">
        <x-strux::layouts.app.nav-toggle />
    </div>

    <nav aria-label="{{ $ariaLabel }}" class="flex min-h-0 flex-1 flex-col items-center gap-1 overflow-y-auto p-3">
        {{ $slot }}
    </nav>

    @isset($footer)
        <div class="flex shrink-0 flex-col items-center gap-1 p-3">{{ $footer }}</div>
    @endisset
</aside>
