{{--
    <x-strux::choice-list> — Groups of on/off choices: notification
    preferences, permissions, feature switches. Without `columns` each choice
    is one checkbox or switch. With `columns` it's a matrix: one row per
    choice, one control per column (Email, Desktop, Mobile).

    Props
        columns        array — the matrix's columns, 1 to 4. Each a label,     []
                       or ['label' => …, 'description' => …,
                       'icon' => a Phosphor name]. Empty for a plain list
        heading        string — the title over the choices' column, matrix     null
                       only ("Notify me about")
        sticky         bool — keep the column headers in view while the        false
                       choices scroll
        offset         string — the sticky headers' top offset class, e.g.     'top-0'
                       'top-14' under a fixed navbar

    Slots
        default        <x-strux::choice-list.group> children

    Subcomponents
        <x-strux::choice-list.group>    A titled group of choices, with Toggle All
                                        buttons when it has `toggle-all`.
        <x-strux::choice-list.item>     One choice: a checkbox or switch, or a row
                                        of them in a matrix.
        <x-strux::choice-list.script>   The Toggle All buttons' Alpine component.

    Notes
        Matrix columns are 7rem wide and the choices' column takes the rest,
        so headers, Toggle All buttons and controls line up down the list.
        Under the md breakpoint the column headers hide and each control
        shows its column's name beside it instead.

        Sticky headers paint the card surface (bg-base) so rows scroll
        under them cleanly; put the list on a card.

        Every matrix control is named "{choice} — {column}" (aria-label), so
        a screen reader user hears both without the visual grid. Column
        headers are labels, not headings; groups are headings (h3) under the
        list's heading (h2).

    Examples
        // Notification matrix
        <x-strux::choice-list
            heading="Notify Me About"
            sticky
            offset="top-14"
            :columns="[
                ['label' => 'Email', 'icon' => 'phosphor-envelope-simple'],
                ['label' => 'Desktop', 'description' => 'Push notification', 'icon' => 'phosphor-monitor'],
                ['label' => 'Mobile', 'description' => 'Push notification', 'icon' => 'phosphor-device-mobile'],
            ]"
        >
            <x-strux::choice-list.group heading="Deploys" toggle-all>
                <x-strux::choice-list.item
                    label="Deploy Failed"
                    description="A release didn't reach every tenant in a station."
                    :controls="[
                        ['name' => 'deploy_failed_email', 'checked' => true],
                        ['name' => 'deploy_failed_desktop', 'checked' => true],
                        ['name' => 'deploy_failed_mobile'],
                    ]"
                />
            </x-strux::choice-list.group>

            <x-strux::choice-list.group heading="Tenants" toggle-all>
                <x-strux::choice-list.item
                    label="Trial Expiring"
                    description="A tenant's trial ends in 7 days."
                    :controls="['trial_email', 'trial_desktop', 'trial_mobile']"
                />
            </x-strux::choice-list.group>
        </x-strux::choice-list>

        // Feature switches
        <x-strux::choice-list>
            <x-strux::choice-list.group heading="Product Email" description="What Redshirt sends to your inbox.">
                <x-strux::choice-list.item control="switch" name="weekly_summary" checked
                    label="Weekly Summary"
                    description="Deploys, new tenants and spend for the week. Sent on Mondays." />
                <x-strux::choice-list.item control="switch" name="release_notes"
                    label="Release Notes"
                    description="What changed in each release. Sent at most once a month." />
            </x-strux::choice-list.group>
        </x-strux::choice-list>

        // Permissions, with Toggle All
        <x-strux::choice-list>
            <x-strux::choice-list.group heading="Billing" toggle-all>
                <x-strux::choice-list.item name="perm_view_invoices" label="View Invoices" checked />
                <x-strux::choice-list.item name="perm_manage_plan" label="Manage Plan" description="Upgrade, downgrade or cancel the subscription." />
            </x-strux::choice-list.group>
        </x-strux::choice-list>
--}}
@props([
    'columns' => [],
    'heading' => null,
    'sticky' => false,
    'offset' => 'top-0',
])

@php
    $cols = collect($columns)->map(fn ($col) => is_array($col) ? $col : ['label' => $col])->values()->all();

    // Choices' column takes the rest; each control column is 7rem. Literal
    // classes, so Tailwind finds them.
    $template = match (count($cols)) {
        1 => 'md:grid-cols-[minmax(0,1fr)_7rem]',
        2 => 'md:grid-cols-[minmax(0,1fr)_repeat(2,7rem)]',
        3 => 'md:grid-cols-[minmax(0,1fr)_repeat(3,7rem)]',
        4 => 'md:grid-cols-[minmax(0,1fr)_repeat(4,7rem)]',
        default => '',
    };
@endphp

<div {{ $attributes->class(['flex flex-col gap-6']) }}>
    @if (count($cols) > 0)
        <div @class([
            'hidden items-start gap-x-4 border-b border-base pb-3 md:grid',
            $template,
            'sticky z-10 bg-base pt-3' => $sticky,
            $offset => $sticky,
        ])>
            <div class="min-w-0 self-end">
                @if (filled($heading))
                    <h2 class="text-title text-default">{{ $heading }}</h2>
                @endif
            </div>

            @foreach ($cols as $col)
                <div class="flex flex-col items-center gap-0.5 text-center">
                    @if (! empty($col['icon']))
                        <x-icon :name="$col['icon']" class="mb-1 size-5 shrink-0 text-icon-subtle" aria-hidden="true" />
                    @endif
                    <span class="text-sm font-medium text-default">{{ $col['label'] ?? '' }}</span>
                    @if (! empty($col['description']))
                        <span class="text-xs font-normal text-subtle">{{ $col['description'] }}</span>
                    @endif
                </div>
            @endforeach
        </div>
    @endif

    {{ $slot }}
</div>
