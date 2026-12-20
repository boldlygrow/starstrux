{{--
    <x-strux::modal.footer> — Bottom action row of a modal. Right-aligned by default.
    A Cancel button closes the modal with `data-strux-close`.

    Props
        divider    bool — adds top border (border-overlay-divider)    false

    Examples
        <x-strux::modal.footer>
            <x-strux::button data-strux-close text="Cancel" variant="secondary" />
            <x-strux::button text="Delete" variant="danger" wire:click="delete" />
        </x-strux::modal.footer>

        <x-strux::modal.footer divider>
            <x-strux::button text="Save" wire:click="save" />
        </x-strux::modal.footer>
--}}
@props([
    'divider' => false,
])

<footer data-button-size="auto" {{ $attributes->class([
    'flex items-center justify-end gap-x-2 px-4 py-3',
    'border-overlay-divider border-t' => $divider,
]) }}>
    {{ $slot }}
</footer>
