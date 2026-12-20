{{--
    <x-strux::mega-menu.column> — One column inside an <x-strux::mega-menu> panel.

    A vertical stack of items. Use <x-strux::mega-menu.title> inside to add one
    or more eyebrow-style headings; the parent grid handles column sizing.

    Props
        borderLeft   bool — render a left divider using the mega-menu panel's     false
                            border color. Useful for separating adjacent columns.
        borderRight  bool — render a right divider using the mega-menu panel's    false
                            border color.

    Slots
        Default slot — typically <x-strux::mega-menu.item> rows, optionally
                       grouped with <x-strux::mega-menu.title> headings.

    Examples
        <x-strux::mega-menu.column>
            <x-strux::mega-menu.title>Build</x-strux::mega-menu.title>
            <x-strux::mega-menu.item href="/runtimes" icon="phosphor-cube">Runtimes</x-strux::mega-menu.item>
            <x-strux::mega-menu.item href="/fleets" icon="phosphor-stack">Fleets</x-strux::mega-menu.item>
        </x-strux::mega-menu.column>

        <x-strux::mega-menu.column border-left>
            <x-strux::mega-menu.item href="/changelog">Changelog</x-strux::mega-menu.item>
        </x-strux::mega-menu.column>
--}}
@props([
    'borderLeft' => false,
    'borderRight' => false,
])

<div {{ $attributes->class([
    'flex flex-col',
    'sm:border-l sm:border-dropdown-line sm:pl-4' => $borderLeft,
    'sm:border-r sm:border-dropdown-line sm:pr-4' => $borderRight,
]) }}>
    {{ $slot }}
</div>
