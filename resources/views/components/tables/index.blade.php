{{--
    <x-strux::tables> — A table wrapper. Caller writes raw <thead>, <tbody>,
    <tr>, <th>, <td> markup inside the slot — rows aren't modeled as
    subcomponents because tables vary too widely (colspans, row actions,
    sticky cells, etc.) for that to pay off.

    Props
        hoverable  bool                                   default false
        bordered   bool                                   default false
        label      string — names the scroll area and     default null
                   makes it focusable, so keyboard users
                   can scroll a table wider than the
                   screen. Give it the table's caption

    Notes
        Wraps the <table> in an overflow-x scroll container so wide tables
        don't blow out the page on small viewports. $attributes merge onto
        the <table> element itself, not the wrapper — pass `class`, `id`,
        `wire:*`, etc., as you would to a bare <table>.

        A table that can scroll sideways needs `label`: the scroll area then
        takes `tabindex="0"`, `role="region"` and the label (axe's
        scrollable-region-focusable). Without one, Chromium still makes a
        scrolling area a Tab stop, just an unnamed one, so label every table
        that can scroll on a phone. The scroll area is `relative`, so
        screen-reader-only text inside the table stays inside it instead of
        widening the page.

        `bordered` adds a full ring around every cell. `hoverable` adds a
        subtle row hover. They compose.

        Use semantic tokens for any custom cell styling (`text-foreground`,
        `text-muted-foreground`, `bg-card`, etc.). Borders/dividers should
        use `border-table-line`.

    Examples
        <x-strux::tables>
            <thead>
                <tr>
                    <th class="eyebrow px-6 py-2 text-start text-xs">Name</th>
                    <th class="eyebrow px-6 py-2 text-start text-xs">Email</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-table-line">
                <tr>
                    <td class="px-6 py-2 text-sm text-foreground">Jane Doe</td>
                    <td class="px-6 py-2 text-sm text-muted-foreground">jane@example.com</td>
                </tr>
            </tbody>
        </x-strux::tables>

        <x-strux::tables hoverable>
            <tbody class="divide-y divide-table-line">
                <tr>
                    <td class="px-6 py-2 text-sm text-foreground">Row hovers highlight</td>
                </tr>
            </tbody>
        </x-strux::tables>

        <x-strux::tables bordered hoverable class="text-sm">
            <thead>
                <tr>
                    <th class="eyebrow px-6 py-2 text-start">Header</th>
                </tr>
            </thead>
            <tbody>
                <tr>
                    <td class="px-6 py-2 text-foreground">Cells get borders, rows highlight on hover</td>
                </tr>
            </tbody>
        </x-strux::tables>
--}}
@props([
    'hoverable' => false,
    'bordered' => false,
    'label' => null,
])

<!-- Table -->
{{-- With a label the scroll area takes focus: the kit's 2px accent ring, drawn
     inside its edge so a card or other clipping parent can't cut it off. --}}
<div @class([
    'relative overflow-x-auto',
    'focus-visible:outline-2 focus-visible:-outline-offset-2 focus-visible:outline-control' => filled($label),
]) @if (filled($label)) tabindex="0" role="region" aria-label="{{ $label }}" @endif>
    <table {{ $attributes->class([
        'min-w-full divide-y divide-table-line',
        '[&_tbody_tr:hover]:bg-muted/50' => $hoverable,
        '[&_th]:border [&_td]:border [&_th]:border-table-line [&_td]:border-table-line' => $bordered,
    ]) }}>
        {{ $slot }}
    </table>
</div>
<!-- End Table -->
