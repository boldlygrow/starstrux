{{--
    <x-strux::marketshare-card> — A card for one share breakdown drawn as a
    donut: a title with optional actions, the chart, a legend under it and an
    optional footer. With no chart it shows an empty state instead.

    Props
        title               string — the card's heading                       'Market Share'
        emptyTitle          string — heading of the built-in empty state      'Nothing to Show Yet'
        emptyDescription    string — text of the built-in empty state        'The breakdown appears once there is data for it.'

    Slots
        default    the chart's mount point, usually an empty element with     optional
                   an id that the app's chart renderer draws into (see Notes)
        legend     the legend under the chart:                                optional
                   <x-strux::marketshare-card.legend-item>s
        actions    the header's end, e.g. a <x-strux::dropdown>                optional
        empty      shown instead of the built-in empty state when the         optional
                   default slot is empty
        footer     a row under a line at the bottom, e.g. a                   optional
                   <x-strux::card.link>

    Subcomponents
        <x-strux::marketshare-card.legend-item color="primary|1..10">
            One series: a colour dot and its name; the colours are the chart-* tokens.

    Notes
        The card draws no chart and ships no script or chart config. The
        default slot is rendered exactly as passed, so the app's renderer
        (ApexCharts or another) finds its element by the id and data
        attributes the page gives it. Its wrapper is a full-width block, so
        an empty mount element gets the card's width.

        What shows: with the default slot, the chart and the legend; without
        it, the `empty` slot if given, else <x-strux::empty-data
        variant="donut"> with emptyTitle and emptyDescription. The legend and
        footer render whenever they're passed.

        Built on <x-strux::card>: the title is a <x-strux::card.title>
        (`h2` unless the page body sets another level) and the legend is a
        list.

    Examples
        <x-strux::marketshare-card title="Tenants by Plan">
            <div id="tenants-by-plan-chart"></div>

            <x-slot:legend>
                <x-strux::marketshare-card.legend-item color="primary">Scale</x-strux::marketshare-card.legend-item>
                <x-strux::marketshare-card.legend-item color="6">Growth</x-strux::marketshare-card.legend-item>
                <x-strux::marketshare-card.legend-item color="9">Starter</x-strux::marketshare-card.legend-item>
            </x-slot:legend>

            <x-slot:footer>
                <x-strux::card.link href="/reports/plans">View Full Report</x-strux::card.link>
            </x-slot:footer>
        </x-strux::marketshare-card>

        // No chart yet: the built-in empty state
        <x-strux::marketshare-card />

        // Another breakdown, with its own empty state
        <x-strux::marketshare-card title="Tenants by Region">
            <x-slot:empty>
                <x-strux::empty-data variant="donut" class="h-full" title="No Region Data" description="Regions appear once a tenant's first deploy finishes." />
            </x-slot:empty>
        </x-strux::marketshare-card>
--}}
@props([
    'title' => 'Market Share',
    'emptyTitle' => 'Nothing to Show Yet',
    'emptyDescription' => 'The breakdown appears once there is data for it.',
])

<x-strux::card {{ $attributes }}>
    <x-strux::card.header>
        <x-strux::card.title>{{ $title }}</x-strux::card.title>
        @isset($actions)
            <x-strux::card.action class="flex items-center gap-x-1">
                {{ $actions }}
            </x-strux::card.action>
        @endisset
    </x-strux::card.header>

    <x-strux::card.body class="flex flex-1 flex-col gap-y-5">
        <div class="w-full flex-1">
            @if ($slot->isNotEmpty())
                {{ $slot }}
            @elseif (isset($empty))
                {{ $empty }}
            @else
                <x-strux::empty-data
                    variant="donut"
                    class="h-full"
                    :title="$emptyTitle"
                    :description="$emptyDescription"
                />
            @endif
        </div>

        @isset($legend)
            <ul role="list" class="flex flex-wrap items-center justify-center gap-x-5 gap-y-2">
                {{ $legend }}
            </ul>
        @endisset
    </x-strux::card.body>

    @isset($footer)
        <x-strux::card.footer divider class="justify-center">
            {{ $footer }}
        </x-strux::card.footer>
    @endisset
</x-strux::card>
