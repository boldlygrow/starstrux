<div class="flex flex-col gap-6">
    {{-- A rail item: its label is its name and a right-hand tooltip --}}
    <nav aria-label="Sections" class="w-14 overflow-hidden border border-base bg-subtle p-2">
        <x-strux::app-sidebar.rail-item href="#tenants" icon="phosphor-buildings" label="Tenants" id="rail-tenants" />
    </nav>

    <div class="flex items-center gap-2">
        <x-strux::button id="export" text="Export" variant="secondary-outline" tooltip="Download a CSV of the current view" />
        <x-strux::button id="invite" icon="phosphor-user-plus" variant="secondary" size="sm" tooltip="Invite People" aria-label="Invite People" />
        <form action="/submitted" method="get">
            <x-strux::button id="save" type="submit" text="Save" disabled disabled-tooltip="Fill in all required fields" />
        </form>
    </div>

    {{-- A card whose "…" names its menu in a tooltip, inside a card header (an @container) --}}
    <x-strux::card class="max-w-md">
        <x-strux::card.header>
            <x-strux::card.title>Members</x-strux::card.title>
            <x-strux::card.menu title="Members" :copy-link="false">
                <x-strux::dropdown.item href="#members" icon="phosphor-users">View All Members</x-strux::dropdown.item>
            </x-strux::card.menu>
        </x-strux::card.header>
    </x-strux::card>

    {{-- Near the window's right edge: the bubble shifts to stay inside --}}
    <div class="flex justify-end">
        <x-strux::tooltip text="Connect a station before you invite people, so their workspaces have somewhere to run">
            <button type="button" id="edge" class="btn btn-secondary-outline btn-sm">Edge</button>
        </x-strux::tooltip>
    </div>
</div>
