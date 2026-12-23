{{-- An app's section nav, as <x-strux::layouts.app>'s examples pass one (<x-nav.directory />): Redshirt Systems'
     Directory. --}}
<x-strux::app-sidebar.panel aria-label="Directory">
    <x-strux::app-sidebar.header>
        <span class="text-title font-semibold">Directory</span>
    </x-strux::app-sidebar.header>
    <x-strux::app-sidebar.nav aria-label="Directory">
        <x-strux::app-sidebar.group label="People">
            <x-strux::app-sidebar.item href="/directory/users" icon="phosphor-user" active :badge="248">Users</x-strux::app-sidebar.item>
            <x-strux::app-sidebar.item href="/directory/groups" icon="phosphor-users-three" :badge="36">Groups</x-strux::app-sidebar.item>
            <x-strux::app-sidebar.item href="/directory/joiners" icon="phosphor-user-plus" :badge="4">Joiners</x-strux::app-sidebar.item>
            <x-strux::app-sidebar.item href="/directory/leavers" icon="phosphor-user-minus">Leavers</x-strux::app-sidebar.item>
        </x-strux::app-sidebar.group>
        <x-strux::app-sidebar.group label="Sources">
            <x-strux::app-sidebar.item href="/directory/okta" icon="phosphor-plugs-connected">Okta</x-strux::app-sidebar.item>
            <x-strux::app-sidebar.item href="/directory/workday" icon="phosphor-briefcase">Workday</x-strux::app-sidebar.item>
        </x-strux::app-sidebar.group>
    </x-strux::app-sidebar.nav>
</x-strux::app-sidebar.panel>
