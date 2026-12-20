{{--
    <x-strux::stats-table.action-cell> — The link at the end of an
    <x-strux::stats-table.table> row ("Details"), aligned to the row's end.
    Make it the row's last cell.

    Props
        href    string — where the link goes                                  required
        icon    string — a trailing Phosphor icon, decorative                 'phosphor-caret-right'

    Slots
        default    the link text

    Notes
        A generic label like "Details" needs the row's subject for screen
        readers: add it in a visually hidden span, e.g.
        `Details<span class="sr-only"> for Dana Whitfield</span>`.

    Examples
        <x-strux::stats-table.action-cell href="/subscribers/1">Details</x-strux::stats-table.action-cell>

        <x-strux::stats-table.action-cell href="/subscribers/1">
            Details<span class="sr-only"> for Dana Whitfield</span>
        </x-strux::stats-table.action-cell>

        <x-strux::stats-table.action-cell href="/posts/9/edit" icon="phosphor-arrow-up-right">Edit</x-strux::stats-table.action-cell>
--}}
@props([
    'href',
    'icon' => 'phosphor-caret-right',
])

<td {{ $attributes->class(['whitespace-nowrap px-3 py-2 text-end first:ps-0 last:pe-0']) }}>
    <a href="{{ $href }}" class="inline-flex items-center gap-1 rounded-sm text-sm font-medium text-primary underline-offset-3 hover:text-primary-hover hover:underline focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-control">
        {{ $slot }}
        <x-icon :name="$icon" class="size-4 shrink-0" aria-hidden="true" />
    </a>
</td>
