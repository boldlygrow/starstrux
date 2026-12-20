{{--
    <x-strux::stats-table.th> — A column header in an
    <x-strux::stats-table.table>: an uppercase eyebrow label on a
    <th scope="col">.

    Props
        align    'start' | 'center' | 'end' — match the column's cells        'start'
                 (end for numbers)

    Slots
        default    the column's name; wrap it in <span class="sr-only"> for a
                   column with no visible header, such as the row actions

    Notes
        Attributes go on the <th>. Give columns a min-w-* class so they
        keep their width when the table scrolls sideways.

    Examples
        <x-strux::stats-table.th class="min-w-72">Subscriber</x-strux::stats-table.th>
        <x-strux::stats-table.th class="min-w-30" align="end">Emails Opened</x-strux::stats-table.th>
        <x-strux::stats-table.th><span class="sr-only">Actions</span></x-strux::stats-table.th>
--}}
@props([
    'align' => 'start',
])

<th scope="col" {{ $attributes->class([
    'eyebrow whitespace-nowrap px-3 py-2 text-xs first:ps-0 last:pe-0',
    match ($align) {
        'center' => 'text-center',
        'end' => 'text-end',
        default => 'text-start',
    },
]) }}>{{ $slot }}</th>
