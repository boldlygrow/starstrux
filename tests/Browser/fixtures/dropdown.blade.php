<div class="flex flex-col gap-6">
    <x-strux::page-header title="Okta Connection" :crumbs="[]">
        <x-slot:primary>
            <x-strux::button variant="secondary-outline" text="Sync Now" />
        </x-slot:primary>
        <x-slot:menu>
            <x-strux::dropdown.item as="button" id="ph-rename">Rename</x-strux::dropdown.item>
            <x-strux::dropdown.item as="button" id="ph-retire" class="text-destructive">Retire Connection</x-strux::dropdown.item>
        </x-slot:menu>
    </x-strux::page-header>

    <div class="flex items-center gap-4">
        <x-strux::dropdown id="actions" trigger-label="Actions">
            <x-strux::dropdown.item href="#archived" id="item-archive">Archive</x-strux::dropdown.item>
            <x-strux::dropdown.item as="button" id="item-billing" disabled>Billing</x-strux::dropdown.item>
            <x-strux::dropdown.item href="#copy" id="item-copy">Copy Link</x-strux::dropdown.item>
            <x-strux::dropdown.divider />
            <x-strux::dropdown.item as="button" id="item-delete">Delete</x-strux::dropdown.item>
        </x-strux::dropdown>
        <button type="button" id="after">After</button>
    </div>
</div>
