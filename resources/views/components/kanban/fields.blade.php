{{--
    <x-strux::kanban.fields> — Label/value rows inside a card (the access review
    layout): a description list of .field rows, labels on the left and
    values right-aligned.

    Slots
        default  <x-strux::kanban.field> rows

    Notes
        Attributes merge onto the <dl>.

    Examples
        <x-strux::kanban.fields>
            <x-strux::kanban.field label="Role" icon="phosphor-shield" value="Okta Admin" />
            <x-strux::kanban.field label="Last Used" icon="phosphor-clock" value="2026-07-02" mono />
        </x-strux::kanban.fields>
--}}
<dl {{ $attributes->class(['flex flex-col gap-2']) }}>
    {{ $slot }}
</dl>
