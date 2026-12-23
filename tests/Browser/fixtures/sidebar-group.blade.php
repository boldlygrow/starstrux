<x-strux::sidebar id="app-sidebar" ariaLabel="Workspace Navigation">
    <x-strux::sidebar.group label="Workspace" collapsible>
        <x-strux::sidebar.item id="nav-home" href="#home" icon="phosphor-house" active>Home</x-strux::sidebar.item>
        <x-strux::sidebar.item id="nav-members" href="#members" icon="phosphor-users">Members</x-strux::sidebar.item>
    </x-strux::sidebar.group>
    <x-strux::sidebar.group label="Archive" collapsible :open="false">
        <x-strux::sidebar.item id="nav-retired" href="#retired" icon="phosphor-archive">Retired Workspaces</x-strux::sidebar.item>
    </x-strux::sidebar.group>
</x-strux::sidebar>
