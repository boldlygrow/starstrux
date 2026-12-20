{{--
    <x-strux::data-table.filter-dropdown> — A filter button for a data table's
    toolbar. It opens a panel of checkboxes and shows how many filters are on.

    Props
        label       string — the button's text                                 'Filter'
        icon        icon name — leads the button                               'phosphor-faders-horizontal'
        count       int|string|null — filters on, shown in a count pill.       null
                    Hidden when null; 0 shows a zero
        align       'start' | 'end' — the menu's edge against the button       'end'
        id          string — the button's id                                   from the label

    Slots
        default     the options: <x-strux::checkbox> rows. Each row gets
                    padding and a hover tint from the menu

    Notes
        The button is a small `secondary-outline` <x-strux::button>; the panel
        is <x-strux::dropdown> with autoClose="inside", so ticking an option
        leaves it open and a click outside closes it. It holds checkboxes,
        not menu items, so it's a disclosure (`:menu="false"`): the button
        has aria-expanded and aria-controls, the panel is a group labelled
        by the button, Tab moves through the options, and Escape closes it
        and returns to the button.

        The count pill is hidden from screen readers; the button's name says
        it instead ("Plan, 1 active"). Extra classes merge onto the
        dropdown's root.

    Examples
        <x-strux::data-table.filter-dropdown :count="1">
            <x-strux::checkbox name="status[]" value="active" label="Active" checked />
            <x-strux::checkbox name="status[]" value="trial" label="Trial" />
            <x-strux::checkbox name="status[]" value="suspended" label="Suspended" />
        </x-strux::data-table.filter-dropdown>

        // Livewire filters, menu on the start edge
        <x-strux::data-table.filter-dropdown label="Plan" align="start" :count="count($plans)">
            <x-strux::checkbox name="plan[]" value="team" label="Team" wire:model.live="plans" />
            <x-strux::checkbox name="plan[]" value="enterprise" label="Enterprise" wire:model.live="plans" />
        </x-strux::data-table.filter-dropdown>
--}}
@props([
    'label' => 'Filter',
    'icon' => 'phosphor-faders-horizontal',
    'count' => null,
    'align' => 'end',
    'id' => null,
])

@php
    // Stable across renders: from the button's label
    $triggerId = $id ?? 'data-table-filter-' . \Illuminate\Support\Str::slug((string) $label);
@endphp

<x-strux::dropdown :id="$triggerId" :align="$align" auto-close="inside" :menu="false" menu-class="min-w-56" {{ $attributes }}>
    <x-slot:trigger>
        <x-strux::button
            variant="secondary-outline"
            size="sm"
            :prefix-icon="$icon"
            data-dropdown-trigger
            :id="$triggerId"
            aria-expanded="false"
            :aria-controls="$triggerId . '-menu'"
        >
            {{ $label }}
            @if (! is_null($count))
                <span class="sr-only">, {{ $count }} active</span>
                <span class="inline-flex h-5 min-w-5 items-center justify-center rounded-full bg-muted px-1.5 text-xs font-semibold tabular-nums text-default" aria-hidden="true">{{ $count }}</span>
            @endif
        </x-strux::button>
    </x-slot:trigger>

    <div class="flex flex-col [&>*]:rounded-md [&>*]:px-2 [&>*]:py-1.5 [&>*:hover]:bg-dropdown-item-hover">
        {{ $slot }}
    </div>
</x-strux::dropdown>
