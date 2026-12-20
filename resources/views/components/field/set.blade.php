{{--
    <x-strux::field.set> — <fieldset> grouping related fields under a legend.

    Examples
        <x-strux::field.set>
            <x-strux::field.legend>Billing address</x-strux::field.legend>
            <x-strux::field.description>Printed on invoices.</x-strux::field.description>
            <x-strux::field.group>
                <x-strux::field>...</x-strux::field>
            </x-strux::field.group>
        </x-strux::field.set>
--}}

<fieldset data-slot="field-set" {{ $attributes->class(['flex flex-col gap-5']) }}>
    {{ $slot }}
</fieldset>
