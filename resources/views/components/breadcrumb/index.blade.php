{{--
    <x-strux::breadcrumb> — Breadcrumb navigation.

    Renders a semantic <nav aria-label="Breadcrumb"> wrapping an ordered list
    of <x-strux::breadcrumb.item> children. A chevron separator is auto-inserted
    between items via the item subcomponent (no manual <x-strux::breadcrumb.separator>
    required, though it's exposed for hand-rolled markup).

    Props
        bordered    bool — wraps the breadcrumb in a bordered container    false

    Subcomponents
        <x-strux::breadcrumb.item>      Single crumb with optional `href`, `icon`, `current`.
        <x-strux::breadcrumb.separator> Standalone chevron — only needed if you bypass
                                 <x-strux::breadcrumb.item> and hand-roll <li>s.

    Notes
        Use <ol> rather than <ul> because crumbs are ordered. The outer <nav>
        carries `aria-label="Breadcrumb"` per the WAI-ARIA breadcrumb pattern.

        The current page item should pass `current` (omit `href`) — it renders
        with `aria-current="page"` and distinct (non-link) styling.

    Examples
        <x-strux::breadcrumb>
            <x-strux::breadcrumb.item href="/">Home</x-strux::breadcrumb.item>
            <x-strux::breadcrumb.item href="/projects">Projects</x-strux::breadcrumb.item>
            <x-strux::breadcrumb.item current>Acme Site</x-strux::breadcrumb.item>
        </x-strux::breadcrumb>

        // Bordered variant
        <x-strux::breadcrumb bordered>
            <x-strux::breadcrumb.item href="/" icon="phosphor-house">Home</x-strux::breadcrumb.item>
            <x-strux::breadcrumb.item href="/settings" icon="phosphor-gear">Settings</x-strux::breadcrumb.item>
            <x-strux::breadcrumb.item current icon="phosphor-user">Profile</x-strux::breadcrumb.item>
        </x-strux::breadcrumb>

        // With icons per item
        <x-strux::breadcrumb>
            <x-strux::breadcrumb.item href="/" icon="phosphor-house">Home</x-strux::breadcrumb.item>
            <x-strux::breadcrumb.item current>Dashboard</x-strux::breadcrumb.item>
        </x-strux::breadcrumb>
--}}
@props([
    'bordered' => false,
])

<nav
    {{ $attributes->class([
        'flex',
        'py-2 px-4 bg-card border border-card-line rounded-lg' => $bordered,
    ]) }}
    aria-label="Breadcrumb"
>
    <ol class="inline-flex items-center flex-wrap gap-x-1 text-xs">
        {{ $slot }}
    </ol>
</nav>
