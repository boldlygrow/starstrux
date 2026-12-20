{{--
    Older (0.2.4): use <x-strux::app-sidebar.tabs>, a strip of tabs that
    swap the panel (its Actions and Search tabs).

    <x-strux::app-sidebar.quick-actions> — A section's quick actions, in the nav
    panel's 44px bar under its header: a full-width "Quick Actions" button whose
    menu holds the section's most-used actions (Provision Server, New Workspace).

    Props
        label  string — the button's text and the menu's name     'Quick Actions'
        icon   icon name — before the label                        'phosphor-lightning'
        id     string — the button's id (stable across renders)    'quick-actions'

    Slots
        default  <x-strux::dropdown.item>s

    Example
        <x-strux::app-sidebar.quick-actions>
            <x-strux::dropdown.item href="/workspaces/create" icon="phosphor-plus">New Workspace</x-strux::dropdown.item>
            <x-strux::dropdown.item as="button" icon="phosphor-play" wire:click="provision">Provision Server</x-strux::dropdown.item>
        </x-strux::app-sidebar.quick-actions>
--}}
@props([
    'label' => 'Quick Actions',
    'icon' => 'phosphor-lightning',
    'id' => 'quick-actions',
])

<x-strux::app-sidebar.bar>
    {{-- The dropdown's secondary-button trigger, stretched across the row --}}
    <x-strux::dropdown
        nav
        :trigger-label="$label"
        :prefix-icon="$icon"
        :label="$label"
        :id="$id"
        align="start"
        menu-class="min-w-56"
        class="w-full [&>[data-dropdown-trigger]]:w-full"
    >
        {{ $slot }}
    </x-strux::dropdown>
</x-strux::app-sidebar.bar>
