{{--
    <x-strux::modal> — A modal dialog: a native <dialog>, centred near the top
    of the window over a dimmed page, sized by `size`.

    Props
        id      string                              required
        size    'sm' | 'md' | 'lg' | 'xl'           'md'

    Subcomponents
        <x-strux::modal.header>  Top section with title slot. Optional border-bottom.
        <x-strux::modal.body>    Scrollable content area.
        <x-strux::modal.footer>  Action row, right-aligned by default.

    Opening and closing
        data-strux-open="{id}"   on any element (a button): a click opens it
        data-strux-close         on a button inside it: a click closes it
        Events, for Livewire and Alpine: `strux-open-dialog` and
        `strux-close-dialog` with the id, e.g. after a save
        $this->dispatch('strux-close-dialog', id: 'change-plan'), or from
        Alpine $dispatch('strux-open-dialog', { id: 'change-plan' }).
        <form method="dialog"> inside it closes it too.
        Deprecated: the older `data-hs-overlay="#{id}"` trigger still toggles it (the
        old triggers and Cancel buttons keep working) and logs a warning
        once; it goes in the next major release.

    Behaviour (struxDialog, <x-strux::overlay.script>)
        Opens with showModal(): the rest of the page is inert and doesn't
        scroll. Focus moves to the element with `autofocus`, else the first
        control. Tab and Shift+Tab wrap inside; Escape, the close button and
        a click on the dimmed page close it, and focus goes back to the
        button that opened it. It fires `strux-dialog-opened` and
        `strux-dialog-closed` (they bubble) for anything that should react.

    Notes
        ARIA: a <dialog> is a dialog, modal while open. `aria-labelledby`
        points at `{id}-label`, the ID <x-strux::modal.header title="…">
        gives its heading; a caller's own `aria-labelledby` replaces it, and
        `role="alertdialog"` makes it an alert dialog (a destructive
        confirmation).

        Livewire: the dialog is wire:ignore.self, so a server update never
        drops the `open` state; its content updates as usual. Keep its `id`
        stable across renders.

        Sizes map to `sm:max-w-{token}` on the inner container:
            sm → max-w-sm   md → max-w-lg   lg → max-w-2xl   xl → max-w-4xl

    Examples
        // Trigger button + basic modal
        <x-strux::button data-strux-open="confirm-delete" aria-haspopup="dialog" text="Delete" variant="danger" />

        <x-strux::modal id="confirm-delete" role="alertdialog">
            <x-strux::modal.header title="Delete Workspace?" />
            <x-strux::modal.body>
                <p class="text-muted-foreground">This action cannot be undone.</p>
            </x-strux::modal.body>
            <x-strux::modal.footer>
                <x-strux::button data-strux-close text="Cancel" variant="secondary" />
                <x-strux::button text="Delete" variant="danger" wire:click="delete" />
            </x-strux::modal.footer>
        </x-strux::modal>

        // Larger modal with divided header/footer and a close button
        <x-strux::modal id="edit-profile" size="lg">
            <x-strux::modal.header divider title="Edit Profile">
                <x-strux::button variant="ghost" size="sm" icon="phosphor-x" aria-label="Close" data-strux-close />
            </x-strux::modal.header>
            <x-strux::modal.body>...form fields...</x-strux::modal.body>
            <x-strux::modal.footer divider>
                <x-strux::button text="Save" wire:click="save" />
            </x-strux::modal.footer>
        </x-strux::modal>
--}}
@props([
    'id',
    'size' => 'md',
])

@php
    $maxWidth = match ($size) {
        'sm' => 'sm:max-w-sm',
        'lg' => 'sm:max-w-2xl',
        'xl' => 'sm:max-w-4xl',
        default => 'sm:max-w-lg',
    };
@endphp

{{-- The dialog is the full-window frame (it scrolls a tall modal, and a click on it, outside the panel, is a click on
     the dimmed page); the panel inside it is the modal's box. --}}
<dialog
    id="{{ $id }}"
    data-slot="modal"
    data-strux-dialog
    data-backdrop="self"
    x-data="struxDialog"
    x-on:close="closed"
    x-on:keydown="keydown"
    x-on:pointerdown="press"
    x-on:click="release"
    {{-- showModal() owns the `open` attribute: a morph must not take it away --}}
    wire:ignore.self
    {{ $attributes->merge([
        'tabindex' => '-1',
        'aria-labelledby' => $id . '-label',
    ])->class([
        'overlay-dialog overlay-modal z-80 m-0 size-full max-h-none max-w-none overflow-y-auto overflow-x-hidden overscroll-contain bg-transparent p-0 text-default outline-hidden',
    ]) }}
>
    <div class="m-3 sm:mx-auto sm:w-full {{ $maxWidth }}">
        <div class="bg-overlay border-overlay-line flex flex-col rounded-xl border shadow-2xs">
            {{ $slot }}
        </div>
    </div>
</dialog>

@once
    <x-strux::overlay.script />
@endonce
