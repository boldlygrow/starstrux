{{--
    <x-strux::list-group.item> — Item inside <x-strux::list-group>.

    Renders an <a> (when `href` is set) or a <div> (when omitted) with an
    optional leading icon, label content (slot), and an optional right-
    aligned numeric badge. Visual style adapts to the parent's `flush`,
    `gutters`, and `horizontal` props via @aware — callers don't repeat
    those flags here.

    Use the <div> form when the row contains its own nested interactive
    element (e.g. <x-strux::list-group.download>) — nesting an <a> inside an <a>
    is invalid HTML.

    Props
        href          string — link target; omit for a non-interactive row        null
        icon          string — Blade icon name (e.g. 'phosphor-tray')              null
        badge         int|string — right-aligned badge value                       null
        count         alias of `badge` for callers that prefer that name           null

    Notes
        $attributes are merged onto the root so callers can pass
        `wire:navigate`, `target`, `rel`, `aria-current`, etc. on link
        items, or `wire:click` etc. on non-link rows.

        The badge renders only when `badge` (or `count`) is non-null. Pass
        null to omit it conditionally without wrapping the tag in @if.

        Extra slot content beyond plain text — e.g. a nested
        <x-strux::list-group.download> — renders inside the row after the icon
        and the label. Right-aligned trailing children should set `ms-auto`
        themselves; <x-strux::list-group.download> already does.

    Examples
        <x-strux::list-group.item href="/inbox" icon="phosphor-tray" :badge="14">Inbox</x-strux::list-group.item>

        <x-strux::list-group.item href="/profile">Profile</x-strux::list-group.item>

        // Non-link row hosting a nested download link
        <x-strux::list-group.item icon="phosphor-file-pdf">
            Invoice 2026-04
            <x-strux::list-group.download href="/invoices/2026-04.pdf" />
        </x-strux::list-group.item>
--}}
@aware([
    'flush' => false,
    'gutters' => true,
    'horizontal' => false,
])

@props([
    'flush' => null,
    'gutters' => null,
    'horizontal' => null,
    'href' => null,
    'icon' => null,
    'badge' => null,
    'count' => null,
])

@php
    $effectiveBadge = $badge ?? $count;
    $tag = $href !== null ? 'a' : 'div';

    // Three visual modes:
    //  - default (vertical bordered card): bg-layer + border + -mt-px overlap, rounded ends
    //  - horizontal: same card style with sm+ horizontal joining via -ms-px / rounded sides
    //  - flush: transparent, no border; parent's divide-y supplies separators
    $itemClasses = [
        'flex items-center gap-x-3.5 py-3 text-sm font-medium',
        'px-4' => $gutters,
        // Default vertical bordered card
        'bg-layer border border-layer-line -mt-px first:rounded-t-lg first:mt-0 last:rounded-b-lg focus:z-10 focus:outline-hidden focus:ring-2 focus:ring-primary' => ! $flush && ! $horizontal,
        // Horizontal bordered card (joins on sm+)
        'bg-layer border border-layer-line -mt-px first:rounded-t-lg first:mt-0 last:rounded-b-lg sm:-ms-px sm:mt-0 sm:first:rounded-se-none sm:first:rounded-es-lg sm:last:rounded-es-none sm:last:rounded-se-lg focus:z-10 focus:outline-hidden focus:ring-2 focus:ring-primary' => $horizontal,
        // Link color: primary on bordered variants, foreground on flush
        'text-primary hover:text-primary-hover' => $href !== null && ! $flush,
        'text-foreground hover:text-primary-hover focus:outline-hidden focus:text-primary-focus' => $href !== null && $flush && ! $horizontal,
        // Non-link row: layer-foreground for default/horizontal, foreground for flush
        'text-layer-foreground' => $href === null && ! $flush,
        'text-foreground' => $href === null && $flush && ! $horizontal,
    ];
@endphp

<{{ $tag }}
    @if ($href !== null) href="{{ $href }}" @endif
    {{ $attributes->class($itemClasses) }}
>
    @if ($icon)
        <x-icon name="{{ $icon }}" class="shrink-0 size-4" />
    @endif

    {{ $slot }}

    @if (! is_null($effectiveBadge))
        <span class="ms-auto inline-flex items-center py-1 px-2 rounded-full text-xs font-medium bg-primary text-primary-foreground">
            {{ $effectiveBadge }}
        </span>
    @endif
</{{ $tag }}>
