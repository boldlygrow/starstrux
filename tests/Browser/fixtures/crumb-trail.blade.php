{{-- Page headers titled by their trail, for crumb-trail.spec.js: three levels with a description, the sync time and
     the main action beside them; two levels; a nearest parent long enough to shorten on a wide page; and a form's. --}}
<div class="flex flex-col gap-6">
    <x-strux::page-header id="trail-three" title="Platform Team" :crumbs="[['label' => 'Customers', 'href' => '/customers'], ['label' => 'Northwind Traders', 'href' => '/customers/northwind']]" description="Northwind's engineering platform group">
        <x-slot:meta><span>Synced 2026-12-19 09:24 UTC</span></x-slot:meta>
        <x-slot:primary>
            <x-strux::button variant="secondary-outline" prefix-icon="phosphor-arrows-clockwise" text="Sync Now" />
        </x-slot:primary>
        <x-slot:menu>
            <x-strux::dropdown.item href="#">Rename</x-strux::dropdown.item>
        </x-slot:menu>
    </x-strux::page-header>

    <x-strux::page-header id="trail-two" title="Northwind Traders" :crumbs="[['label' => 'Customers', 'href' => '/customers']]" />

    <x-strux::page-header id="trail-long" title="Platform Team" :crumbs="[['label' => 'Customers', 'href' => '/customers'], ['label' => 'Northwind Traders International Holdings of Copenhagen', 'href' => '/customers/northwind']]" />

    <x-strux::page-header id="trail-form" title="New Team" :crumbs="[['label' => 'Teams', 'href' => '/teams']]" form="new-team" cancel-href="/teams" submit-text="Create Team" />
</div>
