{{--
    <x-strux::describe-sidebar.item> — One label/value row inside a
    .section: the label on the left, the value right-aligned. Values wrap
    rather than truncate; `stacked` puts the label above the value, in the
    light weight, for long text (a note, an address).

    Props
        label    string                                                 required
        value    string|null — used when the slot is empty              null
        mono     bool — IDs, dates and times in the mono face, at the
                 same text-sm as other values                           false
        stacked  bool — label above value, both left-aligned            false

    Slot
        The value: text, or inline pieces (an avatar and a name, a badge,
        a copy button) — they line up on one row.
--}}
@props([
    'label',
    'value' => null,
    'mono' => false,
    'stacked' => false,
])

<div {{ $attributes->class(['flex', 'items-center justify-between gap-4' => ! $stacked, 'flex-col gap-1' => $stacked]) }}>
    <dt class="shrink-0 text-sm font-normal text-subtle">{{ $label }}</dt>
    <dd @class([
        'flex min-w-0 items-center gap-2 text-sm [overflow-wrap:anywhere]',
        'justify-end text-end font-medium' => ! $stacked,
        'font-normal' => $stacked && ! $mono,
        'font-mono' => $mono,
    ])>{{ $slot->isNotEmpty() ? $slot : $value }}</dd>
</div>
