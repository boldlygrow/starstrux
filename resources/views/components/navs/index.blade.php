{{--
    <x-strux::navs> — A horizontal list of links, used for
    secondary navigation rows (page-level subnav, section switchers).

    Three visual variants:
      • default        — pill-style links; active item gets a filled
                         primary background. Used for "with icons" and
                         "with badges" variants.
      • bar-underline  — links sit on a bottom-bordered bar; active item
                         gets a colored underline indicator that aligns
                         with the bar.
      • sidebar-icon   — icon-only row that borrows the level-1 rail's
                         .sidebar-icon button recipe (muted → primary on
                         hover, soft tint when active). For compact help /
                         utility rows that should echo the icon rail.

    Props
        variant    'default' | 'bar-underline' | 'sidebar-icon'    'default'

    Subcomponents
        <x-strux::navs.item> — single link (href required, optional icon / badge / active).

    Notes
        Children inherit `variant` via Blade @aware so callers only set
        it once on the root.

        Pure presentational, with no script. The underline
        variant is for static page-to-page navigation; for in-page tab
        switching with content panels, use the existing <x-strux::tabs> wrapper
        (it owns the tabs behaviour and the ARIA tablist roles).

        For a11y the active item carries `aria-current="page"` (set by
        <x-strux::navs.item> when `active` is true). The root is a <nav>; pass
        `aria-label="…"` via $attributes to label it for screen readers.

    Examples
        // With icons (default variant, pill-style)
        <x-strux::navs aria-label="Workspace sections">
            <x-strux::navs.item href="/dash" icon="phosphor-house" active>Dashboard</x-strux::navs.item>
            <x-strux::navs.item href="/users" icon="phosphor-users">Users</x-strux::navs.item>
            <x-strux::navs.item href="/settings" icon="phosphor-gear">Settings</x-strux::navs.item>
        </x-strux::navs>

        // With badges
        <x-strux::navs>
            <x-strux::navs.item href="/inbox" :badge="12" active>Inbox</x-strux::navs.item>
            <x-strux::navs.item href="/drafts" :badge="3">Drafts</x-strux::navs.item>
            <x-strux::navs.item href="/sent">Sent</x-strux::navs.item>
        </x-strux::navs>

        // Bar with underline
        <x-strux::navs variant="bar-underline" aria-label="Organization">
            <x-strux::navs.item href="/overview" active>Overview</x-strux::navs.item>
            <x-strux::navs.item href="/activity">Activity</x-strux::navs.item>
            <x-strux::navs.item href="/members">Members</x-strux::navs.item>
        </x-strux::navs>
--}}
@props([
    'variant' => 'default',
])

@php
    $isUnderline = $variant === 'bar-underline';

    $rootClasses = $isUnderline
        ? 'flex flex-wrap gap-x-1 border-b border-line-2'
        : 'flex flex-wrap gap-2';
@endphp

<nav {{ $attributes->class([$rootClasses]) }}>
    {{ $slot }}
</nav>
