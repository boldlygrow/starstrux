{{--
    <x-strux::dropdown.divider> — Horizontal rule between groups inside an <x-strux::dropdown>.

    Renders a 1px line using the dropdown-divider token. Has small vertical
    margin so it visually separates groups without crowding adjacent items.

    Examples
        <x-strux::dropdown triggerLabel="Actions">
            <x-strux::dropdown.item href="/profile">Profile</x-strux::dropdown.item>
            <x-strux::dropdown.divider />
            <x-strux::dropdown.item as="button" wire:click="logout">Sign out</x-strux::dropdown.item>
        </x-strux::dropdown>
--}}
<div role="separator" {{ $attributes->class(['my-1 h-px bg-dropdown-divider']) }}></div>
