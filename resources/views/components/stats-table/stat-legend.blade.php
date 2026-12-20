{{--
    <x-strux::stats-table.stat-legend> — A legend entry with its number: a
    swatch and label above the value, so a reader can match the number to
    its share of an <x-strux::stats-table.split-bar>.

    Two usually sit side by side in a stat card
    (`grid grid-cols-2 gap-2`), the second with align="end".

    Props
        value     string|int — the number                                     required
        label     string — what it counts                                     required
        swatch    string — a bg-* utility for the swatch, or 'striped' for    'bg-chart-primary'
                  the hatched fill of a striped split-bar segment
        align     'start' | 'end'                                             'start'

    Notes
        Like <x-strux::stat>, the label sits above a mono, tabular number;
        unlike it, the label is a plain word beside a colour swatch rather
        than an eyebrow. The swatch is decorative.

        The striped swatch matches a striped split-bar segment, and takes
        the same --strux-stripe-color, set here or on any ancestor, e.g.
        style="--strux-stripe-color: var(--chart-5)".

    Examples
        <x-strux::stats-table.stat-legend value="1,301" label="Free" />
        <x-strux::stats-table.stat-legend value="509" label="Paid" swatch="striped" align="end" />
        <x-strux::stats-table.stat-legend value="89" label="Sent" swatch="bg-primary" />
--}}
@props([
    'value',
    'label',
    'swatch' => 'bg-chart-primary',
    'align' => 'start',
])

<div {{ $attributes->class(['flex flex-col gap-0.5', 'items-end text-end' => $align === 'end']) }}>
    <span class="flex items-center gap-1.5 text-sm font-normal text-subtle">
        <span @class([
            'size-2.5 shrink-0 rounded-sm',
            // The hatched fill of a striped split-bar segment.
            'bg-[image:repeating-linear-gradient(-45deg,var(--strux-stripe-color,var(--chart-3))_0_2px,transparent_2px_4px)]' => $swatch === 'striped',
            $swatch => $swatch !== 'striped',
        ]) aria-hidden="true"></span>
        {{ $label }}
    </span>
    <span class="font-mono text-xl font-semibold tabular-nums text-default">{{ $value }}</span>
</div>
