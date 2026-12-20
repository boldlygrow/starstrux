{{--
    <x-strux::stats-table.split-bar> — A slim bar for a stat card, in one of
    two shapes.

    segments    side-by-side shares of a whole (free and paid, say), each as
                wide as its percentage
    dots        a row of equal ticks, the first `filled` of `count` lit
                (emails opened of emails sent)

    Props
        variant     'segments' | 'dots'                                       'segments'
        segments    array — for segments, one entry per share:                []
                    ['percent' => int, 'label' => string,
                     'color' => a bg-* utility (default bg-primary),
                     'striped' => bool (the hatched fill)]
        count       int — for dots, how many ticks                            0
        filled      int — for dots, how many are lit, from the start          0
        label       string — what the bar says, for screen readers; built     null
                    from the segments ("Free 72%, Paid 28%") or as
                    "12 of 19" when omitted

    Notes
        The bar is one role="img" named by `label`; its pieces are
        presentational, so a screen reader hears one sentence instead of a
        run of shapes. Pass a `label` that says what's counted ("12 of 19
        emails opened").

        Segment widths are percentages computed per render, so they're set
        with an inline width. A striped segment is drawn in chart-3 with
        transparent gaps; recolour it by setting --strux-stripe-color on the
        bar or any ancestor, e.g. style="--strux-stripe-color: var(--chart-5)".

    Examples
        <x-strux::stats-table.split-bar :segments="[
            ['percent' => 72, 'label' => 'Free'],
            ['percent' => 28, 'label' => 'Paid', 'striped' => true],
        ]" />

        <x-strux::stats-table.split-bar variant="dots" :count="19" :filled="12" label="12 of 19 emails opened" />

        <x-strux::stats-table.split-bar :segments="[
            ['percent' => 55, 'label' => 'Direct', 'color' => 'bg-chart-2'],
            ['percent' => 45, 'label' => 'Referral', 'color' => 'bg-chart-4'],
        ]" />
--}}
@props([
    'variant' => 'segments',
    'segments' => [],
    'count' => 0,
    'filled' => 0,
    'label' => null,
])

@php
    $dots = $variant === 'dots';

    // The hatched fill: 2px diagonal stripes, recoloured by --strux-stripe-color.
    $stripes = 'bg-[image:repeating-linear-gradient(-45deg,var(--strux-stripe-color,var(--chart-3))_0_2px,transparent_2px_4px)]';

    $label ??= $dots
        ? "{$filled} of {$count}"
        : collect($segments)
            ->map(fn (array $segment) => trim(($segment['label'] ?? '') . ' ' . ($segment['percent'] ?? 0) . '%'))
            ->implode(', ');
@endphp

<div role="img" aria-label="{{ $label }}" {{ $attributes->class(['flex h-2 w-full gap-1']) }}>
    @if ($dots)
        @for ($tick = 1; $tick <= $count; $tick++)
            <span @class(['h-full flex-1 rounded-full', $tick <= $filled ? 'bg-primary' : 'bg-surface-1'])></span>
        @endfor
    @else
        @foreach ($segments as $segment)
            {{-- The width is the segment's share, computed per render: no utility for it. --}}
            <span
                @class([
                    'h-full rounded-full',
                    $stripes => $segment['striped'] ?? false,
                    ($segment['color'] ?? 'bg-primary') => ! ($segment['striped'] ?? false),
                ])
                style="width: {{ $segment['percent'] ?? 0 }}%"
            ></span>
        @endforeach
    @endif
</div>
