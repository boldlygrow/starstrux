<x-strux::sidebar id="app-sidebar" variant="push-mini" ariaLabel="Workspace Navigation">
    <x-strux::sidebar.group label="Workspace">
        <x-strux::sidebar.item id="nav-home" href="#home" icon="phosphor-house" active>Home</x-strux::sidebar.item>
        <x-strux::sidebar.item id="nav-billing" href="#billing" icon="phosphor-credit-card" badge="2">Billing</x-strux::sidebar.item>
    </x-strux::sidebar.group>
    <x-strux::sidebar.group label="Settings" collapsible>
        <x-strux::sidebar.item id="nav-members" href="#members" icon="phosphor-users">Members</x-strux::sidebar.item>
    </x-strux::sidebar.group>
</x-strux::sidebar>
