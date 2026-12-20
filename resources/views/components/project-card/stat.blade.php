{{--
    <x-strux::project-card.stat> — One cell of a
    <x-strux::project-card.stats> strip: a count over its label, centred.

    Props
        value    string | int — the count; the slot is used when it's       null
                 empty
        label    string — what the count is                                 null

    Slots
        default    the value as markup, when `value` isn't set              optional

    Examples
        <x-strux::project-card.stat value="34" label="Tasks" />

        <x-strux::project-card.stat label="Budget Left">
            $12.4k
        </x-strux::project-card.stat>
--}}
@props([
    'value' => null,
    'label' => null,
])

<div {{ $attributes->class(['flex min-w-0 flex-col items-center gap-0.5 px-2 text-center']) }}>
    <span class="font-mono text-sm font-semibold tabular-nums text-default">{{ filled($value) ? $value : $slot }}</span>

    @if (filled($label))
        <span class="max-w-full truncate text-xs font-normal text-subtle">{{ $label }}</span>
    @endif
</div>
