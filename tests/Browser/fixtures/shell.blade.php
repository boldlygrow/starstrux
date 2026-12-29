{{-- The app shell on a tablet and on a desktop: the nav panel docked, hidden and as a drawer, the header that gives way in a
     short window, and compact density. Long enough to scroll. --}}
<x-strux::layouts.app title="Dana Ruiz">
    <x-slot:head></x-slot:head>
    <x-slot:rail>
        <x-strux::app-sidebar.rail>
            <x-slot:header><a href="#home" aria-label="Home"><x-strux::logomark size="size-8" /></a></x-slot:header>
            <x-strux::app-sidebar.rail-item href="#directory" icon="phosphor-users-three" label="Directory" active />
        </x-strux::app-sidebar.rail>
    </x-slot:rail>
    <x-slot:nav>
        <x-strux::app-sidebar.panel aria-label="Directory">
            <x-strux::app-sidebar.header><span class="text-title">Directory</span></x-strux::app-sidebar.header>
            <x-strux::app-sidebar.tabs id="directory" label="Directory Tools">
                <x-slot:tabs>
                    <x-strux::app-sidebar.tab name="navigate" icon="phosphor-compass" label="Navigate" />
                    <x-strux::app-sidebar.tab name="search" icon="phosphor-magnifying-glass" label="Search" />
                </x-slot:tabs>
                <x-strux::app-sidebar.tab-panel name="navigate">
                    <x-strux::app-sidebar.nav aria-label="Directory Pages">
                        <x-strux::app-sidebar.group>
                        <x-strux::app-sidebar.item id="nav-users" href="#users" icon="phosphor-user" active>Users</x-strux::app-sidebar.item>
                        <x-strux::app-sidebar.item id="nav-groups" href="#groups" icon="phosphor-users-three">Groups</x-strux::app-sidebar.item>
                        </x-strux::app-sidebar.group>
                    </x-strux::app-sidebar.nav>
                </x-strux::app-sidebar.tab-panel>
                <x-strux::app-sidebar.tab-panel name="search">
                    <x-strux::app-sidebar.search-panel url="/tests/Browser/fixtures/nav-search.json" placeholder="Search Directory" />
                </x-strux::app-sidebar.tab-panel>
            </x-strux::app-sidebar.tabs>
        </x-strux::app-sidebar.panel>
    </x-slot:nav>

    <x-strux::page-header title="Dana Ruiz" :crumbs="[]" description="Staff Engineer, Platform" status="success" status-label="Active">
        <x-slot:primary><x-strux::button variant="secondary-outline" text="Sync Now" /></x-slot:primary>
        <x-slot:menu><x-strux::dropdown.item href="#">Reset MFA</x-strux::dropdown.item></x-slot:menu>
        <x-slot:tabs>
            <x-strux::page-header.tab href="#overview" active>Overview</x-strux::page-header.tab>
            <x-strux::page-header.tab href="#apps" :badge="14">Apps</x-strux::page-header.tab>
        </x-slot:tabs>
    </x-strux::page-header>
    <x-strux::page-body>
        @foreach (range(1, 12) as $i)
            <x-strux::card>
                <x-strux::card.header divider>
                    <x-strux::card.title>Card {{ $i }}</x-strux::card.title>
                    <x-strux::card.description>What this card holds.</x-strux::card.description>
                </x-strux::card.header>
                <x-strux::card.body><x-strux::text-link href="#card-{{ $i }}">View Card {{ $i }}</x-strux::text-link></x-strux::card.body>
            </x-strux::card>
        @endforeach
    </x-strux::page-body>
</x-strux::layouts.app>
