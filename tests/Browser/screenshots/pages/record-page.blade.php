{{-- A record page in the app shell: one of Redshirt Systems' users, with the trail, ID, state and tabs in the header,
     metric cards and a table card. The docs home page's picture, light and dark, and Page Body's screenshot. --}}
<x-strux::layouts.app title="Dana Ruiz">
    <x-slot:rail><x-nav.global /></x-slot:rail>
    <x-slot:nav><x-nav.directory /></x-slot:nav>

    <x-strux::page-header title="Dana Ruiz" :crumbs="[['label' => 'Directory', 'href' => '/directory'], ['label' => 'Users', 'href' => '/directory/users']]"
        description="Staff Engineer, Platform" status="success" status-label="Active">
        <x-slot:meta><span>Synced 2026-12-19 09:24 UTC</span></x-slot:meta>
        <x-slot:ids><x-strux::code-chip value="rsusr_01jfz8q2w7xk4m9d3t6c5vbn0a" prefix="id" /></x-slot:ids>
        <x-slot:primary>
            <x-strux::button variant="secondary-outline" prefix-icon="phosphor-arrows-clockwise" text="Sync Now" />
        </x-slot:primary>
        <x-slot:menu>
            <x-strux::dropdown.item href="#">Reset MFA</x-strux::dropdown.item>
            <x-strux::dropdown.item href="#">Export as JSON</x-strux::dropdown.item>
            <x-strux::dropdown.item href="#" class="text-destructive">Suspend User</x-strux::dropdown.item>
        </x-slot:menu>
        <x-slot:tabs>
            <x-strux::page-header.tab href="#" active>Overview</x-strux::page-header.tab>
            <x-strux::page-header.tab href="#" :badge="14">Apps</x-strux::page-header.tab>
            <x-strux::page-header.tab href="#" :badge="6">Groups</x-strux::page-header.tab>
            <x-strux::page-header.tab href="#">Activity</x-strux::page-header.tab>
        </x-slot:tabs>
    </x-strux::page-header>

    <x-strux::page-body>
        <div class="grid grid-cols-3 gap-4">
            <x-strux::card>
                <x-strux::card.body><x-strux::stat value="14" label="Apps" description="2 added this month" /></x-strux::card.body>
            </x-strux::card>
            <x-strux::card>
                <x-strux::card.body><x-strux::stat value="6" label="Groups" description="All from Okta" /></x-strux::card.body>
            </x-strux::card>
            <x-strux::card>
                <x-strux::card.body><x-strux::stat value="98%" label="Access Match" tone="positive" description="1 app outside policy" /></x-strux::card.body>
            </x-strux::card>
        </div>

        <x-strux::card>
            <x-strux::card.header divider>
                <x-strux::card.title>App Access</x-strux::card.title>
                <x-strux::card.description>Granted by her Okta groups, and one by hand.</x-strux::card.description>
            </x-strux::card.header>
            <x-strux::card.body flush>
                <x-strux::data-table :card="false" caption="App access">
                    <x-slot:head>
                        <x-strux::data-table.header-cell label="App" />
                        <x-strux::data-table.header-cell label="Granted By" />
                        <x-strux::data-table.header-cell label="Status" />
                        <x-strux::data-table.header-cell label="Last Used" />
                    </x-slot:head>
                    <tr>
                        <x-strux::data-table.cell-person name="GitHub" description="Engineering org" initials="GH" />
                        <x-strux::data-table.cell-text>eng-all</x-strux::data-table.cell-text>
                        <x-strux::data-table.cell-status color="green" icon="phosphor-check">Active</x-strux::data-table.cell-status>
                        <x-strux::data-table.cell-date datetime="2026-12-19">2026-12-19</x-strux::data-table.cell-date>
                    </tr>
                    <tr>
                        <x-strux::data-table.cell-person name="Slack" description="Redshirt workspace" initials="SL" />
                        <x-strux::data-table.cell-text>everyone</x-strux::data-table.cell-text>
                        <x-strux::data-table.cell-status color="green" icon="phosphor-check">Active</x-strux::data-table.cell-status>
                        <x-strux::data-table.cell-date datetime="2026-12-19">2026-12-19</x-strux::data-table.cell-date>
                    </tr>
                    <tr>
                        <x-strux::data-table.cell-person name="Datadog" description="Production" initials="DD" />
                        <x-strux::data-table.cell-text>Granted by hand</x-strux::data-table.cell-text>
                        <x-strux::data-table.cell-status color="yellow" icon="phosphor-warning">Outside Policy</x-strux::data-table.cell-status>
                        <x-strux::data-table.cell-date datetime="2026-12-02">2026-12-02</x-strux::data-table.cell-date>
                    </tr>
                    <tr>
                        <x-strux::data-table.cell-person name="Figma" description="Design team" initials="FG" />
                        <x-strux::data-table.cell-text>platform-leads</x-strux::data-table.cell-text>
                        <x-strux::data-table.cell-status color="green" icon="phosphor-check">Active</x-strux::data-table.cell-status>
                        <x-strux::data-table.cell-date datetime="2026-12-15">2026-12-15</x-strux::data-table.cell-date>
                    </tr>
                </x-strux::data-table>
            </x-strux::card.body>
        </x-strux::card>
    </x-strux::page-body>
</x-strux::layouts.app>
