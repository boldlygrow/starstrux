{{--
    <x-strux::marketshare-card.legend-item> — One series in the legend of
    <x-strux::marketshare-card>: a colour dot and the series' name.

    Props
        color    'primary' | '1'..'10' — the chart token for the dot          'primary'
                 (bg-chart-primary, bg-chart-1 … bg-chart-10). Follow
                 the series order of the chart's config.

    Slots
        default    the series' name                                         required

    Notes
        Renders an <li>; the card puts the legend in a list. The dot is
        decorative (`aria-hidden`), so the name has to say which series it
        is. The token classes are written out in full so Tailwind's scanner
        finds them.

    Examples
        <x-strux::marketshare-card.legend-item color="primary">Scale</x-strux::marketshare-card.legend-item>
        <x-strux::marketshare-card.legend-item color="6">Growth</x-strux::marketshare-card.legend-item>
        <x-strux::marketshare-card.legend-item color="9">Starter</x-strux::marketshare-card.legend-item>
--}}
@props([
    'color' => 'primary',
])

@php
    $dot = [
        '1' => 'bg-chart-1',
        '2' => 'bg-chart-2',
        '3' => 'bg-chart-3',
        '4' => 'bg-chart-4',
        '5' => 'bg-chart-5',
        '6' => 'bg-chart-6',
        '7' => 'bg-chart-7',
        '8' => 'bg-chart-8',
        '9' => 'bg-chart-9',
        '10' => 'bg-chart-10',
    ][(string) $color] ?? 'bg-chart-primary';
@endphp

<li {{ $attributes->class(['inline-flex items-center gap-x-2 text-sm text-default']) }}>
    <span class="size-2.5 shrink-0 rounded-full {{ $dot }}" aria-hidden="true"></span>
    {{ $slot }}
</li>
