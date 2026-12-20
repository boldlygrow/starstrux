{{--
    <x-strux::app-sidebar.nav> — The panel's stack of groups, in a labelled
    <nav>. Groups are 12px in from the panel's edges, a hairline and an
    eyebrow label between them.

    Props
        ariaLabel  string — accessible name of the <nav>                     'Sidebar navigation'

    Slots
        default    <x-strux::app-sidebar.group> blocks

    Notes
        Collapsible groups open and close on their own: opening one leaves
        the others as they are.

    Examples
        <x-strux::app-sidebar.nav aria-label="Tenants">
            <x-strux::app-sidebar.group label="Tenants">…</x-strux::app-sidebar.group>
            <x-strux::app-sidebar.group label="Billing" collapsible>…</x-strux::app-sidebar.group>
        </x-strux::app-sidebar.nav>
--}}
@props([
    'ariaLabel' => 'Sidebar navigation',
])

<nav aria-label="{{ $ariaLabel }}" {{ $attributes->class(['space-y-1 p-3']) }}>
    {{ $slot }}
</nav>
