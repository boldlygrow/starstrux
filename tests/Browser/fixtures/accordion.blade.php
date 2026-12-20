<div class="flex max-w-2xl flex-col gap-8">
    <x-strux::accordion id="faq">
        <x-strux::accordion.item title="Can I cancel at any time?" active>
            Yes. Month-to-month plans end with the current billing period.
        </x-strux::accordion.item>
        <x-strux::accordion.item title="Do you offer discounts?">
            Annual billing includes two months free.
        </x-strux::accordion.item>
        <x-strux::accordion.item title="Where is my data stored?">
            In the region you pick when you sign up.
        </x-strux::accordion.item>
    </x-strux::accordion>

    <x-strux::accordion id="independent" always-open>
        <x-strux::accordion.item title="First Question">First answer.</x-strux::accordion.item>
        <x-strux::accordion.item title="Second Question">Second answer.</x-strux::accordion.item>
    </x-strux::accordion>

    <header class="flex items-center justify-between">
        <span class="text-sm font-semibold">Workspace</span>
        <x-strux::subnav.toggle for="workspace-subnav" />
    </header>
    <x-strux::subnav id="workspace-subnav" label="Workspace">
        <x-strux::subnav.item href="#tenants" active>Tenants</x-strux::subnav.item>
        <x-strux::subnav.item href="#plans">Plans</x-strux::subnav.item>
    </x-strux::subnav>

    <div class="w-72">
        <x-strux::meta-panel.show-more label="2 more teammates" id="more-teammates">
            <a href="#bob" class="text-sm">Bob Dean</a>
            <a href="#ella" class="text-sm">Ella Laudrup</a>
        </x-strux::meta-panel.show-more>
    </div>
</div>
