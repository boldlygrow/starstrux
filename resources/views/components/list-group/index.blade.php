{{--
    <x-strux::list-group> — A list group container.

    A vertical (or horizontal) list of related links. Defaults to a bordered,
    rounded card-like appearance. Variants strip the outer border/rounding
    (`flush`), drop horizontal padding on items (`gutters=false`), or lay
    items out in a row on small screens and up (`horizontal`).

    Renders a <div> wrapping <a> children, the pattern for link-based
    list groups. For a non-interactive semantic <ul>/<li> list, use the
    existing <x-strux::lists> component instead.

    Props
        flush         bool — drop bordered/rounded card; show dividers only        false
        gutters       bool — horizontal padding on items (set false for compact)   true
        horizontal    bool — lay items out in a row on sm+; bordered card style    false

    Subcomponents
        <x-strux::list-group.item>      Anchor item. Optional icon + right-aligned badge.
        <x-strux::list-group.download>  Right-aligned download link, lives inside an item.

    Notes
        Item visual style varies by parent variant. Items use Blade's @aware
        to read the parent's `flush`, `gutters`, and `horizontal` props so
        callers don't repeat them on every <x-strux::list-group.item>.

    Examples
        <x-strux::list-group>
            <x-strux::list-group.item href="/inbox" icon="phosphor-tray" :badge="14">Inbox</x-strux::list-group.item>
            <x-strux::list-group.item href="/sent" icon="phosphor-paper-plane-tilt">Sent</x-strux::list-group.item>
        </x-strux::list-group>

        <x-strux::list-group flush>
            <x-strux::list-group.item href="/profile">Profile</x-strux::list-group.item>
            <x-strux::list-group.item href="/billing">Billing</x-strux::list-group.item>
        </x-strux::list-group>

        <x-strux::list-group horizontal>
            <x-strux::list-group.item href="/step-1">Step 1</x-strux::list-group.item>
            <x-strux::list-group.item href="/step-2">Step 2</x-strux::list-group.item>
            <x-strux::list-group.item href="/step-3">Step 3</x-strux::list-group.item>
        </x-strux::list-group>

        // Right-aligned download link inside a non-link item
        // (item omits href because nesting <a> inside <a> is invalid HTML)
        <x-strux::list-group flush :gutters="false">
            <x-strux::list-group.item icon="phosphor-file-pdf">
                Invoice 2026-04
                <x-strux::list-group.download href="/invoices/2026-04.pdf" />
            </x-strux::list-group.item>
        </x-strux::list-group>
--}}
@props([
    'flush' => false,
    'gutters' => true,
    'horizontal' => false,
])

<!-- List Group -->
<div {{ $attributes->class([
    'w-full flex',
    'flex-col' => ! $horizontal,
    'flex-col sm:flex-row' => $horizontal,
    'divide-y divide-line-2' => $flush && ! $horizontal,
]) }}>
    {{ $slot }}
</div>
<!-- End List Group -->
