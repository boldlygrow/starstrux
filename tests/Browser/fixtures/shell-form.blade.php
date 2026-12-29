{{-- A form page in the shell, with no nav panel: its Save sits in the header's title row, which stays put at every height. --}}
<x-strux::layouts.app title="New Workspace">
    <x-slot:head></x-slot:head>
    <x-slot:rail>
        <x-strux::app-sidebar.rail>
            <x-strux::app-sidebar.rail-item href="#workspaces" icon="phosphor-buildings" label="Workspaces" active />
        </x-strux::app-sidebar.rail>
    </x-slot:rail>
    <x-strux::page-header title="New Workspace" :crumbs="[]" form="new-workspace" submit-text="Create Workspace" cancel-href="#cancel" />
    <x-strux::page-body narrow>
        <form id="new-workspace" class="flex flex-col gap-4">
            @foreach (['details' => 'Details', 'access' => 'Access'] as $key => $heading)
                <x-strux::card>
                    <x-strux::card.header divider><x-strux::card.title>{{ $heading }}</x-strux::card.title></x-strux::card.header>
                    <x-strux::card.body class="flex flex-col gap-4">
                        <x-strux::form-grid>
                            <x-strux::input id="{{ $key }}-name" name="{{ $key }}_name" label="Name" placeholder="Redshirt Systems" />
                            <x-strux::select id="{{ $key }}-region" name="{{ $key }}_region" label="Region" :options="['us' => 'United States', 'eu' => 'European Union']" />
                        </x-strux::form-grid>
                        <x-strux::textarea id="{{ $key }}-notes" name="{{ $key }}_notes" label="Notes" />
                        <x-strux::checkbox id="{{ $key }}-invite" name="{{ $key }}_invite" label="Invite the team" checked />
                        <x-strux::radio id="{{ $key }}-plan" name="{{ $key }}_plan" value="team" label="Team plan" checked />
                        <x-strux::switch id="{{ $key }}-sync" name="{{ $key }}_sync" label="Sync every 15 minutes" checked />
                    </x-strux::card.body>
                </x-strux::card>
            @endforeach
        </form>
    </x-strux::page-body>
</x-strux::layouts.app>
