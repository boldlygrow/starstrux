{{--
    <x-strux::navs.item> — Single link inside a <x-strux::navs>. Renders as <a>.

    Visual style adapts to the parent <x-strux::navs variant="…">, inherited
    via Blade @aware:
      • default        — pill (rounded). Active = filled primary bg.
      • bar-underline  — flat link on a bar. Active = primary-colored
                         underline that visually overlaps the parent's
                         bottom border (no double line).
      • sidebar-icon   — borrows the level-1 rail's .sidebar-icon recipe
                         (muted glyph → primary on hover, soft tint when
                         active). Implicitly icon-only; label becomes the
                         hover tooltip + aria-label, like <x-strux::sidebar-icon.item>
                         but on a horizontal row.

    Props
        href     string                              required
        icon     string — leading phosphor icon      null
        badge    int|string — trailing counter chip  null
        active   bool — marks this item current      false
        external bool — open in a new tab/window,     false
                 adds rel="noopener noreferrer"
        iconOnly bool — hide the label, render a      false
                 square icon button, and surface the
                 label as a top-placed hover tooltip
        tooltip  string — overrides the slot as the   null
                 tooltip / aria-label text (icon-only
                 mode). Use when the accessible name
                 should differ from the slot.
        tooltipPlacement                              'top'
                 string — the placement of the
                 icon-only tooltip (top, top-start,
                 top-end, bottom, left, right…). Use
                 an *-start/*-end anchor for edge items
                 whose centered tooltip would otherwise
                 spill over an adjacent rail.

    Notes
        When `active`, the item sets `aria-current="page"` for
        screen-reader users. Slot holds the label; pass plain text or
        inline markup. Caller can add `wire:navigate`, `target`, etc.
        via $attributes.

        With `iconOnly`, the slot (or `tooltip`) is not rendered as
        visible text — it becomes the hover tooltip and the `aria-label`,
        mirroring <x-strux::sidebar-icon.item> but for a horizontal bar. An
        `icon` is expected in this mode; `badge` is ignored.

        For in-page tab switching with content panels, use <x-strux::tabs>
        instead — it has the tabs behaviour, tablist ARIA, and
        coordinated panel ids.

    Examples
        <x-strux::navs.item href="/dash" icon="phosphor-house" active>Dashboard</x-strux::navs.item>
        <x-strux::navs.item href="/inbox" :badge="12">Inbox</x-strux::navs.item>
        <x-strux::navs.item href="/settings" icon="phosphor-gear" :badge="$pendingCount" active>Settings</x-strux::navs.item>

        // Icon-only with hover tooltip
        <x-strux::navs.item href="/docs" icon="phosphor-book-open-text" iconOnly>Read the Docs</x-strux::navs.item>
--}}
@aware(['variant' => 'default'])
@props(['variant' => null, 'href', 'icon' => null, 'badge' => null, 'active' => false, 'external' => false, 'iconOnly' => false, 'tooltip' => null, 'tooltipPlacement' => 'top'])

@php
    $isUnderline = $variant === 'bar-underline';
    $isSidebarIcon = $variant === 'sidebar-icon';
    // The sidebar-icon variant is icon-only by nature — force the mode so
    // callers don't have to repeat `iconOnly` on every item.
$iconOnly = $iconOnly || $isSidebarIcon;
$hasBadge = !$iconOnly && $badge !== null && $badge !== '';
// Accessible name / tooltip text: the explicit prop wins, else the slot.
$label = filled($tooltip) ? $tooltip : trim((string) $slot);

if ($isSidebarIcon) {
    // Borrow the level-1 rail's icon-button recipe (.sidebar-icon,
        // resources/css/components/sidebar-item.css): muted glyph at rest,
        // primary on hover, soft primary tint when active — so a horizontal
        // help row reads as the same family as the vertical rail.
        $itemClasses = ['sidebar-icon'];
    } elseif ($isUnderline) {
        // Bar-underline: flat link with a 2px bottom border. -mb-px lets
        // the active border sit on top of the parent <nav>'s bottom border.
    // Icon-only trades the leading gap for symmetric horizontal padding.
    $itemClasses = ['group relative inline-flex items-center p-3 -mb-px text-sm font-medium border-b-2 transition-colors whitespace-nowrap focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-control focus:text-primary-focus disabled:opacity-50 disabled:pointer-events-none', 'gap-x-2 px-1' => !$iconOnly, 'justify-center px-2' => $iconOnly, 'border-transparent text-muted-foreground-1 hover:text-primary-hover' => !$active, 'border-primary-active text-primary-active font-semibold' => $active];
} else {
    // Default: pill. Active = filled primary, idle = quiet text.
    // Icon-only collapses to a square so the pill reads as an icon button.
    $itemClasses = ['group inline-flex items-center rounded-lg text-sm font-medium transition-colors focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-control disabled:opacity-50 disabled:pointer-events-none', 'gap-x-2 px-3 py-2' => !$iconOnly, 'justify-center p-2' => $iconOnly, 'text-muted-foreground hover:bg-muted-hover hover:text-foreground' => !$active, 'bg-primary text-primary-foreground hover:bg-primary-hover' => $active];
}

// Badge styling differs per variant + active state so the chip
// reads correctly on each background.
if ($isUnderline) {
    $badgeClasses = $active ? 'bg-primary-100 text-primary-700' : 'bg-surface text-surface-foreground';
} else {
    // On the filled active pill: a solid chip in the pill's text colour with
    // accent text (the primary button's pair turned round, 5.2:1 light and
    // 4.8:1 dark), not white text on a 20% white tint, which failed contrast.
    $badgeClasses = $active ? 'bg-primary-foreground text-primary' : 'bg-muted text-foreground';
    }
@endphp

{{-- Icon-only wraps the link in a top-placed tooltip; the label lives in the
     tooltip + aria-label rather than as visible text. --}}
<x-strux::tooltip :text="$iconOnly ? $label : null" :placement="$tooltipPlacement">
    <a href="{{ $href }}" @if ($active) aria-current="page" @endif @if ($external) target="_blank" rel="noopener noreferrer" @endif @if ($iconOnly) aria-label="{{ $label }}" @endif {{ $attributes->class($itemClasses) }}>
        @if (filled($icon))
            <x-icon class="{{ $iconOnly ? 'size-5' : 'size-4' }} shrink-0" :name="$icon" />
        @endif

        @unless ($iconOnly)
            <span>{{ $slot }}</span>
        @endunless

        @if ($hasBadge)
            <span class="{{ $badgeClasses }} ms-1 inline-flex h-5 min-w-5 items-center justify-center rounded-full px-1.5 text-xs font-semibold">
                {{ $badge }}
            </span>
        @endif
    </a>
</x-strux::tooltip>
