<div class="flex flex-wrap items-center gap-3">
    <button id="before" type="button" class="btn btn-secondary-outline">Before</button>
    <x-strux::button id="open-modal" data-strux-open="confirm-delete" aria-haspopup="dialog" text="Delete Workspace" variant="secondary-outline" />
    <x-strux::button id="legacy-open" data-hs-overlay="#confirm-delete" aria-haspopup="dialog" text="Legacy Trigger" variant="secondary-outline" />
    <div x-data>
        <x-strux::button id="event-open" x-on:click="$dispatch('strux-open-dialog', { id: 'confirm-delete' })" aria-haspopup="dialog" text="Open by Event" variant="secondary-outline" />
    </div>
    <x-strux::button id="open-drawer" data-strux-open="mobile-nav" aria-haspopup="dialog" aria-controls="mobile-nav" icon="phosphor-list" aria-label="Menu" variant="ghost" />
</div>

<x-strux::modal id="confirm-delete" role="alertdialog">
    <x-strux::modal.header title="Delete Workspace?">
        <x-strux::button id="modal-x" variant="ghost" size="sm" icon="phosphor-x" aria-label="Close" data-strux-close />
    </x-strux::modal.header>
    <x-strux::modal.body>
        <p>This deletes the workspace and its data.</p>
        <label for="modal-name" class="mt-3 block text-sm">Workspace Name</label>
        <input id="modal-name" type="text" class="mt-1 w-full rounded-md border border-control bg-field px-3 py-2 text-sm" />
    </x-strux::modal.body>
    <x-strux::modal.footer>
        <x-strux::button id="modal-cancel" data-strux-close text="Cancel" variant="secondary" />
        <x-strux::button id="modal-confirm" text="Delete" variant="danger" />
    </x-strux::modal.footer>
</x-strux::modal>

<x-strux::sidebar id="mobile-nav" variant="drawer" ariaLabel="Menu">
    <x-strux::sidebar.group label="Workspace" collapsible>
        <x-strux::sidebar.item id="nav-home" href="#home" icon="phosphor-house">Home</x-strux::sidebar.item>
        <x-strux::sidebar.item id="nav-billing" href="#billing" icon="phosphor-credit-card">Billing</x-strux::sidebar.item>
    </x-strux::sidebar.group>
</x-strux::sidebar>
