{{--
    <x-strux::modal.header> — Top section of a modal.

    Props
        divider    bool — adds bottom border (border-overlay-divider)    false
        title      string: the dialog's title, rendered as an <h2> with    null
                   the ID the modal's `aria-labelledby` points at
                   (`{modal id}-label`), before the slot

    Notes
        With `title`, the dialog is named for you, in the title size
        (`text-title`, 20px at 600, like a card's). A header that writes its
        own heading in the slot gives it `class="text-title"` to match, and
        `id="{modalId}-label"` to satisfy the modal's `aria-labelledby`; if
        it doesn't, the dialog is named by its first heading when it opens.

        A close button in the slot is any button with `data-strux-close`.

    Examples
        <x-strux::modal.header title="Delete Workspace?" />

        <x-strux::modal.header divider title="Edit Profile">
            <x-strux::button variant="ghost" size="sm" icon="phosphor-x" aria-label="Close" data-strux-close />
        </x-strux::modal.header>
--}}
@aware(['id' => null])
@props([
    'id' => null,
    'divider' => false,
    'title' => null,
])

<header {{ $attributes->class([
    'flex items-center justify-between px-4 py-3',
    'border-overlay-divider border-b' => $divider,
]) }}>
    @if (filled($title))
        <h2 @if (filled($id)) id="{{ $id }}-label" @endif class="text-foreground text-title">{{ $title }}</h2>
    @endif
    {{ $slot }}
</header>
