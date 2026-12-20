{{--
    <x-strux::file-upload-progress> — List of progress rows for syncing/uploading
    operations, as a multi-file
    variant, generalized to represent any sync target (not just file uploads).

    Each child row is rendered via <x-strux::file-upload-progress.item> and shows a
    name, optional icon/avatar, optional secondary text, a progress bar, and a
    status (pending / uploading / done / error).

    Slot
        Pass <x-strux::file-upload-progress.item> children. Raw markup also works —
        the wrapper is a styled card body — but you'll lose the row layout.

    Subcomponents
        <x-strux::file-upload-progress.item> — single sync/upload row.

    Notes
        Caller can attach class/id/wire:*/x-data via attributes — merged onto
        the root <div>. Semantic tokens only; status colors map to:
            uploading → text-primary / bg-primary
            done      → green palette (no semantic success token in theme yet)
            error     → text-destructive / bg-destructive
        The green palette is a documented exception per the badge component.

    Examples
        <x-strux::file-upload-progress>
            <x-strux::file-upload-progress.item name="users" :percent="100" status="done" />
            <x-strux::file-upload-progress.item name="orders" :percent="42" status="uploading" description="2.1k of 5k records" />
            <x-strux::file-upload-progress.item name="invoices" status="pending" description="Waiting" />
            <x-strux::file-upload-progress.item name="webhooks" status="error" description="Auth failed" />
        </x-strux::file-upload-progress>

        <x-strux::file-upload-progress class="max-w-xl">
            <x-strux::file-upload-progress.item
                name="GitHub"
                icon="phosphor-github-logo"
                :percent="65"
                status="uploading"
                description="Syncing repositories"
            />
        </x-strux::file-upload-progress>
--}}

<!-- File Upload Progress -->
<div {{ $attributes->class(['flex flex-col bg-card border border-card-line shadow-2xs rounded-xl']) }}>
    <div class="p-4 md:p-5 space-y-5">
        {{ $slot }}
    </div>
</div>
<!-- End File Upload Progress -->
