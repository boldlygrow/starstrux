{{--
    <x-strux::mega-menu.title> — Section heading inside an <x-strux::mega-menu.column>.

    Eyebrow-style label (uppercase, muted) used to group items within a
    column. Place one or more above clusters of <x-strux::mega-menu.item> rows
    when a single column needs multiple labelled groups.

    Props
        as    string — heading tag.    'h3'

    Examples
        <x-strux::mega-menu label="Directory">
            <x-strux::mega-menu.column>
                <x-strux::mega-menu.title>Build</x-strux::mega-menu.title>
                <x-strux::mega-menu.item href="/runtimes" icon="phosphor-cube">Runtimes</x-strux::mega-menu.item>
                <x-strux::mega-menu.item href="/fleets" icon="phosphor-stack">Fleets</x-strux::mega-menu.item>

                <x-strux::mega-menu.title>Operate</x-strux::mega-menu.title>
                <x-strux::mega-menu.item href="/observability" icon="phosphor-chart-line">Observability</x-strux::mega-menu.item>
            </x-strux::mega-menu.column>
        </x-strux::mega-menu>
--}}
@props(['as' => 'h3'])

<{{ $as }} {{ $attributes->class(['text-primary mb-2 px-2.5 pt-2 text-xs font-mono']) }}>
    {{ $slot }}
</{{ $as }}>
