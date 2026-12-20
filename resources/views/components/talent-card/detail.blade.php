{{--
    <x-strux::talent-card.detail> — One fact in <x-strux::talent-card.details>:
    the label (<dt>) in the secondary grey, the value (<dd>) at the end of
    the row. The value can be rich markup (a link, a badge) in the default
    slot; `value` wins when both are given.

    Props
        label    string — the term                                          required
        value    string — the value as plain text                           null

    Slots
        default  rich value content, when `value` is empty

    Notes
        It renders a <dt> and a <dd> side by side, with no wrapper, for the
        list's two columns. Other attributes go to the <dd>. Long values,
        such as an email address, wrap anywhere.

    Examples
        <x-strux::talent-card.detail label="Role" value="Site Reliability Engineer" />

        <x-strux::talent-card.detail label="Email">
            <x-strux::text-link href="mailto:priya@example.com">priya@example.com</x-strux::text-link>
        </x-strux::talent-card.detail>
--}}
@props([
    'label',
    'value' => null,
])

<dt class="text-sm font-normal text-subtle">{{ $label }}</dt>
<dd {{ $attributes->class(['flex min-w-0 items-center justify-end gap-2 text-end text-sm font-medium text-default [overflow-wrap:anywhere]']) }}>
    {{ filled($value) ? $value : $slot }}
</dd>
