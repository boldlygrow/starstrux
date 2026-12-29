{{-- Page headers titled by their trail, for crumb-trail.spec.js: three levels with the actions beside them, two
     levels, and a nearest parent long enough to shorten on a wide page. --}}
<div class="flex flex-col gap-6">
    <x-strux::page-header id="trail-three" title="Platform Team" :crumbs="[['label' => 'Customers', 'href' => '/customers'], ['label' => 'Northwind Traders', 'href' => '/customers/northwind']]" description="Northwind's engineering platform group">
        <x-slot:primary>
            <x-strux::button variant="secondary-outline" prefix-icon="phosphor-arrows-clockwise" text="Sync Now" />
        </x-slot:primary>
        <x-slot:menu>
            <x-strux::dropdown.item href="#">Rename</x-strux::dropdown.item>
        </x-slot:menu>
    </x-strux::page-header>

    <x-strux::page-header id="trail-two" title="Northwind Traders" :crumbs="[['label' => 'Customers', 'href' => '/customers']]" />

    <x-strux::page-header id="trail-long" title="Platform Team" :crumbs="[['label' => 'Customers', 'href' => '/customers'], ['label' => 'Northwind Traders International Holdings of Copenhagen', 'href' => '/customers/northwind']]" />
</div>
