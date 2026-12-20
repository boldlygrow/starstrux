<div class="flex max-w-2xl flex-col gap-6">
    <x-strux::card-alert severity="success" title="Saved" dismissible>Your settings were saved.</x-strux::card-alert>
    <button type="button" id="after-alert" class="btn btn-secondary-outline btn-sm">Next Control</button>

    <p class="flex items-center gap-2">
        <x-strux::badge tone="warning" dismissible dismiss-label="Dismiss Pending Review">Pending review</x-strux::badge>
        <a href="#later" id="after-badge" class="text-sm text-accent underline">A Link</a>
    </p>

    <x-strux::alert.alt variant="info" dismissible>The sync is running late.</x-strux::alert.alt>
</div>
