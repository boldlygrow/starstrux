{{--
    <x-strux::stats-table.cell> — A plain cell in an
    <x-strux::stats-table.table>, at body size, optionally led by an icon
    (an event column: "Signed up", "Subscribed").

    Props
        icon     string — a leading Phosphor icon, decorative                 null
        muted    bool — supporting text: text-subtle                          false

    Slots
        default    the cell's content

    Notes
        Attributes go on the <td> (class="text-end" for a number column).
        The icon is hidden from screen readers; the text says what it is.

    Examples
        <x-strux::stats-table.cell class="text-end">94</x-strux::stats-table.cell>
        <x-strux::stats-table.cell icon="phosphor-user-plus">Signed up</x-strux::stats-table.cell>
        <x-strux::stats-table.cell icon="phosphor-envelope-simple">Subscribed to the newsletter</x-strux::stats-table.cell>
        <x-strux::stats-table.cell muted>—</x-strux::stats-table.cell>
--}}
@props([
    'icon' => null,
    'muted' => false,
])

<td {{ $attributes->class([
    'whitespace-nowrap px-3 py-2 text-sm first:ps-0 last:pe-0',
    'font-normal text-subtle' => $muted,
    'text-default' => ! $muted,
]) }}>
    @if (filled($icon))
        <span class="inline-flex items-center gap-1.5">
            <x-icon :name="$icon" class="size-4 shrink-0 text-icon-subtle" aria-hidden="true" />
            {{ $slot }}
        </span>
    @else
        {{ $slot }}
    @endif
</td>
