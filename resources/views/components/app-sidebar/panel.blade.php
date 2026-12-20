{{--
    <x-strux::app-sidebar.panel> — The 260px section panel, the shell's second
    level of navigation, and the `nav` slot of <x-strux::layouts.app>. On the
    bg-subtle shell with a hairline on its right edge, scrolling on its own;
    its 60px header row starts at the window's top edge, level with the
    rail's logomark row and the page header's title row. Under the header comes the section's 44px bar, an
    <x-strux::app-sidebar.quick-actions> or <x-strux::app-sidebar.search>,
    level with the page header's bar. <x-strux::app-sidebar> wraps its
    default slot in one.

    Props
        ariaLabel  string — accessible name of the <aside>                   'Secondary'
        width      string — Tailwind width class                             'w-65'

    Slots
        default    <x-strux::app-sidebar.header>, .nav and .footer, in that order

    Notes
        Its content is a full-height column, so an <x-strux::app-sidebar.footer>
        sits at the bottom of the window when the nav is short.

    Examples
        <x-strux::app-sidebar.panel aria-label="Tenants">
            <x-strux::app-sidebar.header>…</x-strux::app-sidebar.header>
            <x-strux::app-sidebar.nav aria-label="Tenants">…</x-strux::app-sidebar.nav>
        </x-strux::app-sidebar.panel>
--}}
@props([
    'ariaLabel' => 'Secondary',
    'width' => 'w-65',
])

<aside aria-label="{{ $ariaLabel }}" {{ $attributes->class([$width, 'shrink-0 overflow-y-auto border-e border-base']) }}>
    <div class="flex min-h-full flex-col">{{ $slot }}</div>
</aside>
