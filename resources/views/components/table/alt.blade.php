{{--
    <x-strux::table.alt> — Older: the table from before the 2026-11 design. Use <x-strux::tables>.

    A plain <table> in a horizontally scrolling wrapper, with the `head` slot in a grey <thead> and the rows in a
    <tbody> divided by lines.

    Props
        striped  bool — adds a `table-striped` class, which no Starstrux CSS styles   false
        hover    bool — rows tint on hover                                            true

    Slots
        head     the header rows (<tr> with <th>s)
        default  the body rows

    Notes
        Kept for old pages only. The design lint reports any use of it as an error ("Legacy .alt component"). New
        code uses <x-strux::tables>. A table that filters, sorts or searches is a Filament table.
--}}
@props([
    'striped' => false,
    'hover' => true,
])

<div class="overflow-x-auto">
    <table {{ $attributes->class([
        'min-w-full divide-y divide-gray-200',
        'table-striped' => $striped,
    ]) }}>
        @isset($head)
            <thead class="bg-gray-50">
                {{ $head }}
            </thead>
        @endisset
        <tbody @class([
            'divide-y divide-gray-200',
            'hover:[&_tr]:bg-gray-50' => $hover,
        ])>
            {{ $slot }}
        </tbody>
    </table>
</div>
