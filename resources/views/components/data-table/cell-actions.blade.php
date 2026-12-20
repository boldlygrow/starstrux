{{--
    <x-strux::data-table.cell-actions> — The row's actions, at its end: one
    visible action and a menu of the rest behind a "more" button.

    Props
        actionLabel    string — label of the built-in action button. It has    null
                       no handler of its own: for one, use the `action` slot
        menuLabel      string — the menu button's accessible name              'More actions'
        id             string — the menu button's id                           from the menu

    Slots
        action         replaces the built-in button, e.g.                      optional
                       <x-strux::button variant="secondary-outline" size="sm" text="Reply" wire:click="reply(4)" />
        default        the menu: <x-strux::dropdown.item> and                  optional
                       <x-strux::dropdown.divider>. No items, no menu button

    Notes
        Both buttons are small (32px) <x-strux::button>s: the action
        `secondary-outline`, the menu button a ghost icon button. The menu is
        <x-strux::dropdown> aligned to the row's end; it opens in the top layer,
        so the table's scrolling never clips it, and flips upward when the
        row is near the bottom of the window.

        $attributes merge onto the <td>.

    Examples
        <x-strux::data-table.cell-actions action-label="Open">
            <x-strux::dropdown.item as="button" wire:click="suspend({{ $tenant->id }})">Suspend</x-strux::dropdown.item>
            <x-strux::dropdown.divider />
            <x-strux::dropdown.item as="button" wire:click="delete({{ $tenant->id }})">Delete</x-strux::dropdown.item>
        </x-strux::data-table.cell-actions>

        // Your own action, with a handler
        <x-strux::data-table.cell-actions menu-label="More actions for Acme Corp">
            <x-slot:action>
                <x-strux::button variant="secondary-outline" size="sm" text="Reply" wire:click="reply({{ $entry->id }})" />
            </x-slot:action>
            <x-strux::dropdown.item as="button" wire:click="delete({{ $entry->id }})">Delete</x-strux::dropdown.item>
        </x-strux::data-table.cell-actions>
--}}
@props([
    'actionLabel' => null,
    'menuLabel' => 'More actions',
    'id' => null,
])

@php
    // Stable across renders: from the menu's name and items (a row's items name the row's record)
    $triggerId = $id ?? 'data-table-actions-' . substr(md5($menuLabel . '|' . $slot), 0, 10);
@endphp

<td {{ $attributes->class(['w-px whitespace-nowrap px-4 py-1.5 align-top']) }}>
    <div class="flex items-center justify-end gap-1">
        @isset($action)
            {{ $action }}
        @elseif (filled($actionLabel))
            <x-strux::button variant="secondary-outline" size="sm" :text="$actionLabel" />
        @endisset

        @if ($slot->isNotEmpty())
            <x-strux::dropdown :id="$triggerId" align="end" menu-class="min-w-40">
                <x-slot:trigger>
                    <x-strux::button
                        variant="ghost"
                        size="sm"
                        icon="phosphor-dots-three-vertical"
                        data-dropdown-trigger
                        :id="$triggerId"
                        :aria-label="$menuLabel"
                        aria-haspopup="menu"
                        aria-expanded="false"
                        :aria-controls="$triggerId . '-menu'"
                    />
                </x-slot:trigger>

                {{ $slot }}
            </x-strux::dropdown>
        @endif
    </div>
</td>
