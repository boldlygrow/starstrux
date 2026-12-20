{{--
    <x-strux::talent-card.details> — The facts in a talent card: a <dl> with
    the labels in a column on the start side and the values on the end.

    Slots
        default  <x-strux::talent-card.detail> rows

    Examples
        <x-strux::talent-card.details>
            <x-strux::talent-card.detail label="Role" value="Site Reliability Engineer" />
            <x-strux::talent-card.detail label="Email" value="priya@example.com" />
        </x-strux::talent-card.details>
--}}
<dl {{ $attributes->class(['grid grid-cols-[auto_1fr] gap-x-4 gap-y-1.5']) }}>
    {{ $slot }}
</dl>
