{{-- An app with a phone drawer of its own, from its `topbar`: the rail is on the page twice, in the shell and in that
     drawer. --}}
<x-strux::layouts.app title="Dana Ruiz">
    <x-slot:head></x-slot:head>
    <x-slot:rail>
        <x-strux::app-sidebar.rail>
            <x-strux::app-sidebar.rail-item href="#directory" icon="phosphor-users-three" label="Directory" active />
        </x-strux::app-sidebar.rail>
    </x-slot:rail>
    <x-slot:nav>
        <x-strux::app-sidebar.panel aria-label="Directory"><a href="#users">Users</a></x-strux::app-sidebar.panel>
    </x-slot:nav>
    <x-slot:topbar>
        <header class="flex h-14 items-center px-3">
            <x-strux::button variant="ghost" icon="phosphor-list" aria-label="Menu" aria-haspopup="dialog" data-strux-open="own-drawer" />
        </header>
        <x-strux::sidebar id="own-drawer" variant="drawer" aria-label="Menu">
            <x-strux::app-sidebar.rail>
                <x-strux::app-sidebar.rail-item href="#directory" icon="phosphor-users-three" label="Directory" data-drawer />
            </x-strux::app-sidebar.rail>
        </x-strux::sidebar>
    </x-slot:topbar>

    <x-strux::page-header title="Dana Ruiz" :crumbs="[]" />
    <x-strux::page-body><p>Staff Engineer, Platform</p></x-strux::page-body>
</x-strux::layouts.app>
