{{--
    <x-strux::location-card> — A card that breaks a total down by share: one
    row per item (a country, a region, a browser), each with its name, a bar
    and its share. Shows an empty state when there are no rows.

    Props
        title             string — the card's title                        'Location'
        emptyTitle        string — the built-in empty state's heading      'Nothing to Show Yet'
        emptyDescription  string — the built-in empty state's text         'The breakdown appears once there is data for it.'

    Slots
        default  <x-strux::location-card.row>s, listed in a <ul>           optional
        actions  controls at the end of the header (a menu)                optional
        empty    replaces the built-in empty state when there are no rows  optional
        footer   a strip under a divider (a link to the full report)       optional

    Subcomponents
        <x-strux::location-card.row label="…" :percent="…" value="…" />
            One row: name, bar, share.

    Notes
        What the body shows: the rows when the default slot has any; else
        the `empty` slot when given; else <x-strux::empty-data
        variant="donut"> with `emptyTitle` and `emptyDescription`.

        A <x-strux::card size="sm">. The title is a <x-strux::card.title>,
        so it's an h2 by default and follows a <x-strux::page-body level>.

        Despite the name it fits any "name, bar, share" breakdown (regions,
        plans, referrers): set `title`. For placeholder rows while data
        loads, pass rows with an em dash label and a zero share.

    Examples
        <x-strux::location-card title="Tenants by Region">
            <x-strux::location-card.row label="Europe" :percent="100" value="41%" />
            <x-strux::location-card.row label="North America" :percent="68" value="28%" />
            <x-strux::location-card.row label="Asia Pacific" :percent="44" value="18%" />
            <x-strux::location-card.row label="Other" :percent="7" value="3%" />

            <x-slot:footer>
                <x-strux::text-link :href="route('reports.regions')">View Full Report</x-strux::text-link>
            </x-slot:footer>
        </x-strux::location-card>

        // No rows: the built-in empty state, with a header menu
        <x-strux::location-card>
            <x-slot:actions>
                <x-strux::dropdown icon="phosphor-dots-three-vertical" align="end">
                    <x-strux::dropdown.item icon="phosphor-share-network">Share Report</x-strux::dropdown.item>
                </x-strux::dropdown>
            </x-slot:actions>
        </x-strux::location-card>

        // Placeholder rows while the data loads
        <x-strux::location-card>
            @foreach ($placeholders as $row)
                <x-strux::location-card.row label="—" :percent="0" value="0%" />
            @endforeach
        </x-strux::location-card>
--}}
@props([
    'title' => 'Location',
    'emptyTitle' => 'Nothing to Show Yet',
    'emptyDescription' => 'The breakdown appears once there is data for it.',
])

<x-strux::card size="sm" :attributes="$attributes">
    <x-strux::card.header>
        <x-strux::card.title>{{ $title }}</x-strux::card.title>

        @isset($actions)
            <x-strux::card.action class="flex items-center gap-1">
                {{ $actions }}
            </x-strux::card.action>
        @endisset
    </x-strux::card.header>

    <x-strux::card.body class="flex grow flex-col">
        @if ($slot->isNotEmpty())
            <ul class="flex flex-col gap-3">
                {{ $slot }}
            </ul>
        @elseif (isset($empty))
            {{ $empty }}
        @else
            <x-strux::empty-data variant="donut" class="grow" :title="$emptyTitle" :description="$emptyDescription" />
        @endif
    </x-strux::card.body>

    @isset($footer)
        <x-strux::card.footer divider class="justify-center text-sm">
            {{ $footer }}
        </x-strux::card.footer>
    @endisset
</x-strux::card>
