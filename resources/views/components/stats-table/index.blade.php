{{--
    <x-strux::stats-table> — A full-height panel pairing a table with a column
    of summary stats: a toolbar on top, the table on the left, the stats on
    the right.

    One bordered surface that fills its height and scrolls inside. Below lg
    the stats sit above the table, full width; from lg they dock to the
    right at `asideWidth`, behind a hairline.

    Props
        height        string — height utilities for the panel. The default    'h-[calc(100dvh-62px)] lg:h-full'
                      fills the viewport under a 62px top bar, and its
                      parent from lg
        asideWidth    string — width utility for the stats column from lg     'lg:w-80'

    Slots
        header      an <x-strux::stats-table.header> toolbar               optional
        aside       the stats: <x-strux::stats-table.stat-card> blocks,     optional
                    usually inside an <x-strux::stats-table.stat-group>
        default     the table: an <x-strux::stats-table.table>

    Subcomponents
        <x-strux::stats-table.header>        Title, count, actions, search and filters.
        <x-strux::stats-table.table>         The table, scrolling sideways, with head and footer slots.
        <x-strux::stats-table.th>            A column header.
        <x-strux::stats-table.cell>          A plain cell, optionally with a leading icon.
        <x-strux::stats-table.person-cell>   Avatar, linked name and a meta line.
        <x-strux::stats-table.status-cell>   A coloured dot, a status word, an optional detail.
        <x-strux::stats-table.action-cell>   The row's link at its end ("Details").
        <x-strux::stats-table.stat-group>    Lays stat cards out in the stats column.
        <x-strux::stats-table.stat-card>     One stat block: title, change, action, body.
        <x-strux::stats-table.stat-legend>   A number under a swatch and label.
        <x-strux::stats-table.split-bar>     A bar split into shares, or a row of ticks.
        <x-strux::stats-table.bar-list>      Labelled values, each with a bar for its share.

    Notes
        Fill the slots with the library's own parts: <x-strux::input> with
        a search icon in the header's `search` slot, <x-strux::select> in
        `filters`, <x-strux::button size="sm"> in `actions`,
        <x-strux::pagination> in the table's `footer`, and <x-strux::stat>
        or <x-strux::stat-cluster> inside a stat card for plain numbers.

        The stats column is a plain <div>, not an <aside> landmark: it
        usually sits inside <main>, where a complementary landmark would be
        out of place.

    Examples
        <x-strux::stats-table>
            <x-slot:header>
                <x-strux::stats-table.header title="Subscribers" count="1,810">
                    <x-slot:actions>
                        <x-strux::button size="sm" prefixIcon="phosphor-plus" text="Add Subscriber" />
                    </x-slot:actions>
                    <x-slot:search>
                        <x-strux::input name="q" type="search" placeholder="Search subscribers" aria-label="Search subscribers" icon="phosphor-magnifying-glass" />
                    </x-slot:search>
                    <x-slot:filters>
                        <x-strux::select name="plan" placeholder="All plans" :options="['free' => 'Free', 'paid' => 'Paid']" />
                    </x-slot:filters>
                </x-strux::stats-table.header>
            </x-slot:header>

            <x-slot:aside>
                <x-strux::stats-table.stat-group>
                    <x-strux::stats-table.stat-card title="Plans" subtitle="Last 7 days"
                        delta="12.9%" trend="down" actionLabel="View All" actionHref="/reports/plans">
                        <div class="grid grid-cols-2 gap-2">
                            <x-strux::stats-table.stat-legend value="1,301" label="Free" />
                            <x-strux::stats-table.stat-legend value="509" label="Paid" swatch="striped" align="end" />
                        </div>
                        <x-strux::stats-table.split-bar :segments="[
                            ['percent' => 72, 'label' => 'Free'],
                            ['percent' => 28, 'label' => 'Paid', 'striped' => true],
                        ]" />
                    </x-strux::stats-table.stat-card>

                    <x-strux::stats-table.stat-card title="Tiers">
                        <x-strux::stats-table.bar-list :items="[
                            ['label' => 'Free', 'value' => '1,301', 'percent' => 100],
                            ['label' => 'Team', 'value' => '289', 'percent' => 22],
                            ['label' => 'Enterprise', 'value' => '120', 'percent' => 9],
                        ]" />
                    </x-strux::stats-table.stat-card>
                </x-strux::stats-table.stat-group>
            </x-slot:aside>

            <x-strux::stats-table.table caption="Subscribers">
                <x-slot:head>
                    <x-strux::stats-table.th class="min-w-72">Subscriber</x-strux::stats-table.th>
                    <x-strux::stats-table.th class="min-w-40">Plan</x-strux::stats-table.th>
                    <x-strux::stats-table.th class="min-w-30" align="end">Emails Opened</x-strux::stats-table.th>
                    <x-strux::stats-table.th><span class="sr-only">Actions</span></x-strux::stats-table.th>
                </x-slot:head>

                <tr>
                    <x-strux::stats-table.person-cell name="Dana Whitfield" href="/subscribers/1"
                        avatar="/img/people/dana.jpg"
                        :meta="['dana@northwind.example', 'Since 2025-03-11']" />
                    <x-strux::stats-table.status-cell label="Free" color="bg-chart-1" />
                    <x-strux::stats-table.cell class="text-end">94</x-strux::stats-table.cell>
                    <x-strux::stats-table.action-cell href="/subscribers/1">Details<span class="sr-only"> for Dana Whitfield</span></x-strux::stats-table.action-cell>
                </tr>
            </x-strux::stats-table.table>
        </x-strux::stats-table>
--}}
@props([
    'height' => 'h-[calc(100dvh-62px)] lg:h-full',
    'asideWidth' => 'lg:w-80',
])

<div {{ $attributes->class([$height, 'flex flex-col overflow-hidden rounded-xl border border-base bg-base shadow-2xs']) }}>
    @isset($header)
        {{ $header }}
    @endisset

    <div class="flex min-h-0 flex-1 flex-col overflow-y-auto">
        <div class="flex flex-1 flex-col lg:flex-row">
            <div class="order-2 flex min-w-0 flex-1 flex-col gap-4 p-4 lg:order-1">
                {{ $slot }}
            </div>

            @isset($aside)
                <div class="order-1 shrink-0 border-b border-base lg:order-2 lg:border-b-0 lg:border-s">
                    <div class="{{ $asideWidth }}">
                        {{ $aside }}
                    </div>
                </div>
            @endisset
        </div>
    </div>
</div>
