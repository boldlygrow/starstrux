{{--
    <x-strux::projects-card.actions> — The icon buttons at the end of a
    <x-strux::projects-card.row>, side by side.

    Slots
        default    <x-strux::projects-card.action> children                  required

    Notes
        Two or three actions fit. For more, put a <x-strux::dropdown> in the
        row instead (see <x-strux::projects-card.row>). Other attributes
        (aria-label, class) merge onto the group.

    Examples
        <x-strux::projects-card.actions>
            <x-strux::projects-card.action icon="phosphor-copy" label="Duplicate Project" />
            <x-strux::projects-card.action icon="phosphor-archive" label="Close Project" />
        </x-strux::projects-card.actions>
--}}
<div {{ $attributes->class(['flex items-center gap-1']) }}>
    {{ $slot }}
</div>
