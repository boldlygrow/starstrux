<div class="flex items-start gap-6">
    <x-strux::popover id="sync-help" placement="bottom">
        <x-slot:trigger>
            <x-strux::button id="sync-trigger" text="About Sync" variant="secondary-outline" />
        </x-slot:trigger>

        <x-strux::popover.title>How Sync Works</x-strux::popover.title>
        <x-strux::popover.body>
            Groups sync from Okta every 15 minutes. <a id="sync-docs" href="#docs" class="text-accent underline">Read the docs</a>
        </x-strux::popover.body>
    </x-strux::popover>

    <x-strux::popover id="members-help" placement="right" label="About Members">
        <x-slot:trigger>
            <x-icon name="phosphor-info" class="size-4" aria-hidden="true" />
        </x-slot:trigger>

        <x-strux::popover.body>Members see the projects shared with them.</x-strux::popover.body>
    </x-strux::popover>

    <button type="button" id="elsewhere" class="btn btn-secondary-outline">Elsewhere</button>
</div>
