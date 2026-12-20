{{--
    <x-strux::recipient-detail.detail-list> — A <dl> of label and value rows:
    stacked on small screens, labels in one column and values in a wider one
    from sm up.

    Props
        none — class, id and wire:* go on the <dl>

    Slots
        default  <x-strux::recipient-detail.detail-row> rows                 required

    Notes
        Layout only, so it works outside a section card too (a recipient
        summary in a modal). Each row is a subgrid of the list, so every
        label and every value lines up whatever their length.

    Examples
        <x-strux::recipient-detail.detail-list>
            <x-strux::recipient-detail.detail-row label="Account Holder" value="Isabella Cruz" />
            <x-strux::recipient-detail.detail-row label="Bank" value="Northwind Bank" />
        </x-strux::recipient-detail.detail-list>

        // Narrower, in a modal body
        <x-strux::recipient-detail.detail-list class="max-w-md">
            <x-strux::recipient-detail.detail-row label="IBAN" value="GB29 NWBK 6016 1331 9268 19" />
        </x-strux::recipient-detail.detail-list>
--}}

<dl data-slot="recipient-detail-list" {{ $attributes->class(['grid grid-cols-1 gap-y-3 sm:grid-cols-[minmax(0,1fr)_minmax(0,2fr)] sm:gap-x-6 sm:gap-y-0']) }}>
    {{ $slot }}
</dl>
