{{--
    <x-strux::detail-layout.address> — A postal address in a detail-layout
    section (shipping, billing, a registered office), as an <address>.

    Slots
        default  the address, one line per <br>                            required

    Notes
        <address> is the element for contact details; the browser's italics
        are turned off. Attributes merge onto it.

    Examples
        <x-strux::detail-layout.address>
            Northwind Labs<br>
            12 Harbour Street<br>
            Leith, EH6 6QB, United Kingdom
        </x-strux::detail-layout.address>

        <x-strux::detail-layout.address class="max-w-xs">
            400 Market Street, Suite 12<br>
            San Francisco, CA 94111, United States
        </x-strux::detail-layout.address>
--}}
<address data-slot="detail-layout-address" {{ $attributes->class(['text-sm/6 not-italic text-default']) }}>
    {{ $slot }}
</address>
