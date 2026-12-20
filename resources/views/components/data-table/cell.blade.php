{{--
    <x-strux::data-table.cell> — A body cell of a <x-strux::data-table>. The
    other cell parts are built on it; use it directly for anything they don't
    cover.

    Props
        nowrap      bool — keep the content on one line and shrink the column    true
                    to fit it. false lets the text wrap and the column take
                    the room the others leave

    Notes
        Content sits at the top of the cell, so a row of mixed one- and
        multi-line cells reads from one baseline. $attributes merge onto the
        <td>.

    Examples
        <x-strux::data-table.cell>
            <span class="font-mono tabular-nums">$126.00</span>
        </x-strux::data-table.cell>

        // Wrapping text
        <x-strux::data-table.cell :nowrap="false">
            The export finished, but 3 of the 40 files were empty.
        </x-strux::data-table.cell>
--}}
@props([
    'nowrap' => true,
])

<td {{ $attributes->class([
    'px-4 py-3 align-top text-sm text-default',
    'w-px whitespace-nowrap' => $nowrap,
]) }}>{{ $slot }}</td>
