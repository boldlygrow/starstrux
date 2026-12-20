{{--
    <x-strux::stats-table.table> — The table in an <x-strux::stats-table>,
    scrolling sideways within its region when the columns are wider than
    it, with a footer for pagination underneath.

    Built on <x-strux::tables>; attributes go on the <table>.

    Props
        caption    string — a visually hidden <caption> naming the table      null
                   for screen readers (recommended)

    Slots
        head       <x-strux::stats-table.th> cells, one header row          optional
        default    <tr> rows built from the stats-table cells, with a
                   hairline between rows
        footer     shown under the table and pushed to the bottom of the    optional
                   region: <x-strux::pagination> or a result count

    Notes
        Cells have 12px of side padding, except the first and last cell of
        a row, which line up with the toolbar and the region's edges.

    Examples
        <x-strux::stats-table.table caption="Subscribers">
            <x-slot:head>
                <x-strux::stats-table.th class="min-w-72">Subscriber</x-strux::stats-table.th>
                <x-strux::stats-table.th class="min-w-40">Plan</x-strux::stats-table.th>
                <x-strux::stats-table.th><span class="sr-only">Actions</span></x-strux::stats-table.th>
            </x-slot:head>

            <tr>
                <x-strux::stats-table.person-cell name="Dana Whitfield" href="/subscribers/1"
                    :meta="['dana@northwind.example', 'Since 2025-03-11']" />
                <x-strux::stats-table.status-cell label="Free" />
                <x-strux::stats-table.action-cell href="/subscribers/1">Details</x-strux::stats-table.action-cell>
            </tr>

            <x-slot:footer>
                <x-strux::pagination :current-page="1" :total-pages="73" url-pattern="?page={page}" />
            </x-slot:footer>
        </x-strux::stats-table.table>
--}}
@props([
    'caption' => null,
])

<x-strux::tables :attributes="$attributes">
    @if (filled($caption))
        <caption class="sr-only">{{ $caption }}</caption>
    @endif

    @isset($head)
        <thead>
            <tr>
                {{ $head }}
            </tr>
        </thead>
    @endisset

    <tbody class="divide-y divide-subtle">
        {{ $slot }}
    </tbody>
</x-strux::tables>

@isset($footer)
    <div class="mt-auto">
        {{ $footer }}
    </div>
@endisset
