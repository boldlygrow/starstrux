{{--
    <x-strux::action-links> — A group of large action rows, each an icon tile,
    a label, an optional description and a trailing caret or switch, under
    an optional section title. For the actions column of a record page or
    the body of a settings card.

    Props
        heading    string — section title above the rows                    null
        as         string — the title's tag                                 'h3'
        columns    1 | 2 | 3 — rows per line: 1 is always one column; 2     1
                   and 3 go to two columns from `sm`, and 3 to three
                   from `md`
        bleed      bool — pull the rows out by their own side padding       true
                   (-mx-3), so their text lines up with the title and the
                   hover tint reaches past it. Turn it off where the
                   container has no room on its sides

    Slots
        default    <x-strux::action-links.item> and
                   <x-strux::action-links.toggle> rows

    Subcomponents
        <x-strux::action-links.item>    A link (with `href`) or a button: icon tile,
                                        label, description, caret.
        <x-strux::action-links.toggle>  A row with an <x-strux::switch> at its end.

    Notes
        The title is an <x-strux::divider-hr-labeled variant="section">.
        With a title, the rows are a role="group" labelled by it, so a screen
        reader names the group on the way in. The title's id comes from the
        root's `id` when there is one, otherwise from the title text.

    Examples
        <x-strux::action-links heading="Tenant Actions">
            <x-strux::action-links.item label="Restart Tenant" icon="phosphor-arrow-clockwise" data-strux-open="restart-tenant" aria-haspopup="dialog" />
            <x-strux::action-links.item label="Rotate Credentials" icon="phosphor-key" href="/tenants/acme-prod/credentials" />
        </x-strux::action-links>

        // Descriptions and a destructive row
        <x-strux::action-links heading="Danger Zone">
            <x-strux::action-links.item
                label="Suspend Tenant"
                description="Stops the tenant's services. Data is kept."
                icon="phosphor-pause"
                href="/tenants/acme-prod/suspend"
            />
            <x-strux::action-links.item
                label="Delete Tenant"
                description="Deletes the tenant's database after a final backup."
                icon="phosphor-trash"
                variant="destructive"
                data-strux-open="delete-tenant" aria-haspopup="dialog"
            />
        </x-strux::action-links>

        // Three across, no title
        <x-strux::action-links :columns="3">
            <x-strux::action-links.item label="View Logs" icon="phosphor-list" href="/tenants/acme-prod/logs" />
            <x-strux::action-links.item label="Open Console" icon="phosphor-code" href="/tenants/acme-prod/console" />
            <x-strux::action-links.item label="Deploy Release" icon="phosphor-rocket-launch" data-strux-open="deploy-release" aria-haspopup="dialog" />
        </x-strux::action-links>

        // A switch row
        <x-strux::action-links heading="Notifications">
            <x-strux::action-links.toggle
                name="notify_failed_deploys"
                label="Failed Deploys"
                description="Email the organization's owners when a deploy fails."
                icon="phosphor-bell"
                checked
            />
        </x-strux::action-links>
--}}
@props([
    'heading' => null,
    'as' => 'h3',
    'columns' => 1,
    'bleed' => true,
])

@php
    $headingId = filled($heading)
        ? (filled($attributes->get('id')) ? $attributes->get('id') : 'action-links-' . \Illuminate\Support\Str::slug((string) $heading)) . '-heading'
        : null;

    $grid = match ((int) $columns) {
        2 => 'sm:grid-cols-2',
        3 => 'sm:grid-cols-2 md:grid-cols-3',
        default => null,
    };
@endphp

<div {{ $attributes }}>
    @if ($headingId)
        <x-strux::divider-hr-labeled variant="section" spacing="sm" :as="$as" :id="$headingId">{{ $heading }}</x-strux::divider-hr-labeled>
    @endif

    <div
        @if ($headingId) role="group" aria-labelledby="{{ $headingId }}" @endif
        @class(['grid grid-cols-1 gap-1', $grid, '-mx-3' => $bleed])
    >
        {{ $slot }}
    </div>
</div>
