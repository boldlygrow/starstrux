{{--
    <x-strux::dropdown.title> — Section heading inside an <x-strux::dropdown> menu.

    Eyebrow-style label (uppercase, muted) used to group items. Sits above
    a cluster of <x-strux::dropdown.item> rows, optionally with <x-strux::dropdown.divider>
    separating groups.

    Examples
        <x-strux::dropdown triggerLabel="Actions">
            <x-strux::dropdown.title>Settings</x-strux::dropdown.title>
            <x-strux::dropdown.item href="/profile">Profile</x-strux::dropdown.item>
            <x-strux::dropdown.item href="/billing">Billing</x-strux::dropdown.item>

            <x-strux::dropdown.divider />

            <x-strux::dropdown.title>Workspace</x-strux::dropdown.title>
            <x-strux::dropdown.item href="/members">Members</x-strux::dropdown.item>
        </x-strux::dropdown>
--}}
<span {{ $attributes->class(['block pt-2.5 pb-1.5 px-3 text-xs text-primary']) }}>
    {{ $slot }}
</span>
