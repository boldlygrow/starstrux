{{--
    <x-strux::stats-table.status-cell> — A status in an
    <x-strux::stats-table.table> row: a coloured dot and the status word,
    with an optional detail line under it ("Team plan").

    Props
        label     string — the status word                                    required
        color     string — a bg-* utility for the dot. Chart tokens           'bg-chart-1'
                  (bg-chart-1 to bg-chart-10, bg-chart-primary) follow the
                  theme and match the stats column's legends
        detail    string — a supporting line under the status                 null

    Notes
        The dot is decorative and matches a legend swatch; the word
        carries the status. Attributes go on the <td>.

    Examples
        <x-strux::stats-table.status-cell label="Free" color="bg-chart-1" />
        <x-strux::stats-table.status-cell label="Paid" color="bg-chart-3" detail="Team plan" />
        <x-strux::stats-table.status-cell label="Paid" color="bg-chart-3" detail="Enterprise plan" />
--}}
@props([
    'label',
    'color' => 'bg-chart-1',
    'detail' => null,
])

<td {{ $attributes->class(['whitespace-nowrap px-3 py-2 first:ps-0 last:pe-0']) }}>
    <span class="flex items-center gap-2 text-sm text-default">
        <span class="size-2 shrink-0 rounded-full {{ $color }}" aria-hidden="true"></span>
        {{ $label }}
    </span>
    @if (filled($detail))
        <span class="block ps-4 text-xs font-normal text-subtle">{{ $detail }}</span>
    @endif
</td>
