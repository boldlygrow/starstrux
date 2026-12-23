{{-- An app's icon rail, as <x-strux::layouts.app>'s examples pass one (<x-nav.global />): Redshirt Systems'. --}}
<x-strux::app-sidebar.rail>
    <x-slot:header>
        <a href="/" aria-label="Home"><x-strux::logomark size="size-8" /></a>
    </x-slot:header>
    <x-strux::app-sidebar.rail-item href="/" icon="phosphor-house" label="Home" />
    <x-strux::app-sidebar.rail-item href="/directory" icon="phosphor-users-three" label="Directory" active />
    <x-strux::app-sidebar.rail-item href="/apps" icon="phosphor-squares-four" label="Apps" />
    <x-strux::app-sidebar.rail-item href="/reviews" icon="phosphor-seal-check" label="Access Reviews" />
    <x-strux::app-sidebar.rail-item href="/audit" icon="phosphor-clock-counter-clockwise" label="Audit Log" />
    <x-slot:footer>
        <x-strux::app-sidebar.rail-item href="/support" icon="phosphor-question" label="Support" />
        <x-strux::app-sidebar.rail-item href="/settings" icon="phosphor-gear-six" label="Settings" />
    </x-slot:footer>
</x-strux::app-sidebar.rail>
