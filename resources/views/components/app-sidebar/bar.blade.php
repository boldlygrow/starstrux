{{--
    <x-strux::app-sidebar.bar> — The nav panel's second row, under its header:
    44px with a hairline under it, level with the page header's bar (the tabs,
    or the record's IDs and state), so their lines meet across the screen.
    A section's tabs (<x-strux::app-sidebar.tabs>) draw their own strip at
    this height instead; the older quick actions
    (<x-strux::app-sidebar.quick-actions>) and search
    (<x-strux::app-sidebar.search>) draw this row. Use it directly only for
    something else of the same kind.

    Slots
        default  the row's one control, full width

    Example
        <x-strux::app-sidebar.bar>…</x-strux::app-sidebar.bar>
--}}
<div data-slot="sidebar-bar" {{ $attributes->class(['flex h-11 w-full shrink-0 items-center border-b border-base px-3']) }}>
    {{ $slot }}
</div>
