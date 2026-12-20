{{--
    <x-strux::kanban.field> — One row in .fields: an icon and label on the left,
    the value on the right.

    Props
        label  string                                                   required
        icon   icon name|null — before the label                        null
        value  string|null — used when the slot is empty                null
        mono   bool — the value in the mono face (IDs, dates)           false

    Slots
        default  the value, when it needs markup (an avatar and a name)  optional

    Notes
        A <dt> and a <dd> in a row; long values wrap anywhere rather than
        push the label out. Attributes merge onto the <dd>.

    Examples
        <x-strux::kanban.field label="Role" icon="phosphor-shield" value="Okta Admin" />
        <x-strux::kanban.field label="Request" icon="phosphor-hash" value="REQ-1842" mono />
        <x-strux::kanban.field label="Owner"><x-strux::avatar shape="circle" size="xs" initials="DR" /> Dana Ruiz</x-strux::kanban.field>
--}}
@props([
    'label',
    'icon' => null,
    'value' => null,
    'mono' => false,
])

<div class="flex items-start justify-between gap-4">
    <dt class="flex shrink-0 items-center gap-1.5 text-xs font-normal text-subtle">
        @if (filled($icon))
            <x-icon :name="$icon" class="size-3.5 shrink-0" aria-hidden="true" />
        @endif
        {{ $label }}
    </dt>
    <dd {{ $attributes->class(['flex min-w-0 items-center justify-end gap-1.5 text-end text-xs font-medium [overflow-wrap:anywhere]', 'font-mono' => $mono]) }}>{{ $slot->isNotEmpty() ? $slot : $value }}</dd>
</div>
