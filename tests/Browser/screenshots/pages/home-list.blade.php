{{-- A list page in the app shell: Redshirt Systems' directory of users, its views as tabs with counts, and a Filament
     table edge to edge. The docs' home page option B, and the App Layout's screenshot. --}}
<x-strux::layouts.app title="Users">
    <x-slot:rail><x-nav.global /></x-slot:rail>
    <x-slot:nav><x-nav.directory /></x-slot:nav>

    <x-strux::page-header title="Users" :crumbs="[['label' => 'Directory', 'href' => '/directory']]" description="Everyone Okta and Workday know about.">
        <x-slot:meta><span>Synced 2026-12-19 09:24 UTC</span></x-slot:meta>
        <x-slot:primary>
            <x-strux::button variant="secondary-outline" prefix-icon="phosphor-user-plus" text="Invite User" />
        </x-slot:primary>
        <x-slot:menu>
            <x-strux::dropdown.item href="#">Sync Now</x-strux::dropdown.item>
            <x-strux::dropdown.item href="#">Export as CSV</x-strux::dropdown.item>
        </x-slot:menu>
        <x-slot:tabs>
            <x-strux::page-header.tab href="#" active :badge="248">All</x-strux::page-header.tab>
            <x-strux::page-header.tab href="#" :badge="231">Active</x-strux::page-header.tab>
            <x-strux::page-header.tab href="#" :badge="4">Joining</x-strux::page-header.tab>
            <x-strux::page-header.tab href="#" :badge="9">Suspended</x-strux::page-header.tab>
        </x-slot:tabs>
    </x-strux::page-header>

    <x-strux::page-body flush>
        {{ $usersTable() }}
    </x-strux::page-body>
</x-strux::layouts.app>
